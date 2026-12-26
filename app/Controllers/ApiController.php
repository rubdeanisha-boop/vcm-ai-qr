<?php

namespace App\Controllers;

use App\Core\AIService;
use App\Core\Auth;
use App\Core\Database;
use App\Core\Request;
use App\Core\Response;

class ApiController
{
    public function testAi(): void
    {
        try {
            $check = AIService::testConnection();
            Response::json([
                'ok' => true,
                'status' => $check['status'],
                'label' => $check['label'],
                'provider' => $check['provider'],
                'model' => $check['model'],
                'message' => $check['message'],
            ]);
        } catch (\Throwable $e) {
            $code = (int) $e->getCode();
            $http = ($code >= 400 && $code < 600) ? $code : 400;
            $status = AIService::isConfigured() ? 'error' : 'disconnected';
            Response::json([
                'ok' => false,
                'status' => $status,
                'label' => $status === 'disconnected' ? 'Disconnected' : 'Error',
                'error' => $e->getMessage(),
            ], $http);
        }
    }

    public function generateReviews(): void
    {
        $slug = (string) Request::input('slug', '');
        $flowToken = (string) Request::input('flow_token', '');
        $rating = max(1, min(5, (int) Request::input('rating', 5)));
        $language = (string) Request::input('language', 'English');
        $branchId = Request::input('branch_id', null);
        $qrCodeId = Request::input('qr_code_id', null);
        $feedback = substr(trim((string) Request::input('customer_feedback', '')), 0, 1200);

        $selectedStatements = Request::input('selected_statements', []);
        if (!is_array($selectedStatements)) {
            $selectedStatements = [];
        }
        $selectedStatements = array_values(array_slice(array_filter(array_map(
            fn($s) => substr(trim((string) $s), 0, 160),
            $selectedStatements
        )), 0, 4));

        $selectedKeywords = Request::input('keywords', []);
        if (!is_array($selectedKeywords)) {
            $selectedKeywords = array_filter(array_map('trim', explode(',', (string) $selectedKeywords)));
        }

        if (empty($selectedStatements) && $feedback === '' && empty($selectedKeywords)) {
            Response::json([
                'ok' => false,
                'error' => 'Please select at least 1 feedback option before submitting.',
            ], 422);
        }

        $biz = Database::fetch('SELECT * FROM businesses WHERE slug = :s LIMIT 1', ['s' => $slug]);
        if (!$biz) {
            Response::json(['ok' => false, 'error' => 'Business not found'], 404);
        }

        $allKeywords = json_decode_array($biz['keywords_json']);
        $contextKeywords = !empty($selectedStatements)
            ? $selectedStatements
            : array_values($selectedKeywords);
        $storedFeedback = $feedback !== ''
            ? $feedback
            : implode('; ', $selectedStatements);

        // Persist the customer's selected feedback & metadata before calling AI
        $flow = null;
        if ($flowToken !== '') {
            $flow = Database::fetch('SELECT * FROM review_flows WHERE flow_token = :t AND business_id = :bid LIMIT 1', [
                't' => $flowToken,
                'bid' => $biz['id'],
            ]);
            if ($flow) {
                $preUpdate = [
                    'rating' => $rating,
                    'customer_feedback' => $storedFeedback,
                    'language' => $language,
                    'updated_at' => now(),
                ];
                if ($branchId !== null && trim((string) $branchId) !== '') {
                    $preUpdate['branch_id'] = substr(trim((string) $branchId), 0, 60);
                }
                if ($qrCodeId !== null && trim((string) $qrCodeId) !== '') {
                    $preUpdate['qr_code_id'] = substr(trim((string) $qrCodeId), 0, 80);
                }
                Database::update('review_flows', $preUpdate, 'id = :id', ['id' => $flow['id']]);
            }
        }

        try {
            $reviews = AIService::generateReviews(
                $biz['name'],
                $biz['category'] ?: 'Local Business',
                $rating,
                $contextKeywords,
                $language,
                (string) ($biz['description'] ?? ''),
                $storedFeedback
            );
            $source = 'live';

            if ($flow) {
                Database::update('review_flows', [
                    'ai_suggestions_json' => json_encode($reviews),
                    'ai_generated' => 1,
                    'status' => $flow['status'] === 'completed' ? 'completed' : 'ai_generated',
                    'updated_at' => now(),
                ], 'id = :id', ['id' => $flow['id']]);
            }

            Response::json([
                'ok' => true,
                'reviews' => $reviews,
                'source' => $source,
                'selected_statements' => $selectedStatements,
                'business_keywords_count' => count($allKeywords),
            ]);
        } catch (\Throwable $e) {
            $code = (int) $e->getCode();
            $http = ($code >= 400 && $code < 600) ? $code : 502;
            $isAdmin = \App\Core\Auth::isAdmin();
            Response::json([
                'ok' => false,
                'code' => $http === 503 ? 'ai_disconnected' : 'ai_error',
                'error' => $isAdmin
                    ? $e->getMessage()
                    : 'AI review helper is temporarily unavailable. Please write your own review below and continue to Google Reviews.',
                'status' => AIService::connectionStatus()['status'],
            ], $http);
        }
    }

    public function rateReviewFlow(): void
    {
        $slug = (string) Request::input('slug', '');
        $flowToken = (string) Request::input('flow_token', '');
        $rating = (int) Request::input('rating', 0);

        if ($rating < 1 || $rating > 5) {
            Response::json(['ok' => false, 'error' => 'Please choose a rating between 1 and 5 stars.'], 422);
        }

        $biz = Database::fetch('SELECT * FROM businesses WHERE slug = :s LIMIT 1', ['s' => $slug]);
        if (!$biz) {
            Response::json(['ok' => false, 'error' => 'Business not found'], 404);
        }

        $flow = $flowToken !== ''
            ? Database::fetch('SELECT * FROM review_flows WHERE flow_token = :t AND business_id = :bid LIMIT 1', ['t' => $flowToken, 'bid' => $biz['id']])
            : null;

        if ($flow) {
            $firstRate = $flow['rating'] === null;
            Database::update('review_flows', [
                'rating' => $rating,
                'status' => in_array($flow['status'], ['started', 'rated'], true) ? 'rated' : $flow['status'],
                'updated_at' => now(),
            ], 'id = :id', ['id' => $flow['id']]);

            if ($firstRate) {
                Database::insert('qr_scans', [
                    'business_id' => $biz['id'],
                    'module' => 'review',
                    'rating' => $rating,
                    'action' => 'rated',
                    'user_agent' => substr($_SERVER['HTTP_USER_AGENT'] ?? '', 0, 240),
                    'created_at' => now(),
                ]);
            }
        }

        Response::json(['ok' => true, 'rating' => $rating]);
    }

    public function trackReviewFlowEvent(): void
    {
        $slug = (string) Request::input('slug', '');
        $flowToken = (string) Request::input('flow_token', '');
        $event = (string) Request::input('event', '');

        if (!in_array($event, ['select', 'copy', 'google_open', 'complete'], true)) {
            Response::json(['ok' => false, 'error' => 'Invalid event type.'], 422);
        }

        $biz = Database::fetch('SELECT * FROM businesses WHERE slug = :s LIMIT 1', ['s' => $slug]);
        if (!$biz) {
            Response::json(['ok' => false, 'error' => 'Business not found'], 404);
        }

        $flow = $flowToken !== ''
            ? Database::fetch('SELECT * FROM review_flows WHERE flow_token = :t AND business_id = :bid LIMIT 1', ['t' => $flowToken, 'bid' => $biz['id']])
            : null;

        if (!$flow) {
            Response::json(['ok' => false, 'error' => 'Review session not found.'], 404);
        }

        $updates = ['updated_at' => now()];

        if ($event === 'select') {
            $idx = Request::input('selected_index', 0);
            $updates['selected_index'] = is_numeric($idx) ? max(0, min(2, (int) $idx)) : 0;
            if (in_array($flow['status'], ['started', 'rated', 'ai_generated'], true)) {
                $updates['status'] = 'selected';
            }
        } elseif ($event === 'copy') {
            $updates['copied_count'] = ((int) $flow['copied_count']) + 1;
            $consent = (bool) Request::input('consent_save_review', false);
            $updates['consent_save_review'] = $consent ? 1 : 0;
            if ($consent) {
                $finalText = substr(trim((string) Request::input('final_review_text', '')), 0, 2000);
                $updates['final_review_text'] = $finalText;
            } else {
                $updates['final_review_text'] = null;
            }
            if ($flow['status'] !== 'completed') {
                $updates['status'] = 'copied';
            }
        } elseif ($event === 'google_open') {
            $alreadyClicked = (int) $flow['google_clicked'] > 0;
            $updates['google_clicked'] = 1;
            if (!$alreadyClicked) {
                Database::update('businesses', [
                    'positive_clicks' => ((int) $biz['positive_clicks']) + 1,
                ], 'id = :id', ['id' => $biz['id']]);
                Database::insert('qr_scans', [
                    'business_id' => $biz['id'],
                    'module' => 'review',
                    'rating' => $flow['rating'] ?: null,
                    'action' => 'google_redirect',
                    'user_agent' => substr($_SERVER['HTTP_USER_AGENT'] ?? '', 0, 240),
                    'created_at' => now(),
                ]);
            }
        } elseif ($event === 'complete') {
            $consent = (bool) Request::input('consent_save_review', false);
            $updates['consent_save_review'] = $consent ? 1 : 0;
            if ($consent) {
                $finalText = substr(trim((string) Request::input('final_review_text', '')), 0, 2000);
                $updates['final_review_text'] = $finalText;
            }
            $updates['status'] = 'completed';
        }

        Database::update('review_flows', $updates, 'id = :id', ['id' => $flow['id']]);
        Response::json(['ok' => true, 'event' => $event, 'status' => $updates['status'] ?? $flow['status']]);
    }

    public function trackReviewClick(): void
    {
        $slug = (string) Request::input('slug', '');
        $rating = max(1, min(5, (int) Request::input('rating', 5)));
        $biz = Database::fetch('SELECT * FROM businesses WHERE slug = :s LIMIT 1', ['s' => $slug]);
        if (!$biz) {
            Response::json(['error' => 'Business not found'], 404);
        }

        Database::update('businesses', [
            'positive_clicks' => ((int) $biz['positive_clicks']) + 1,
        ], 'id = :id', ['id' => $biz['id']]);

        Database::insert('qr_scans', [
            'business_id' => $biz['id'],
            'module' => 'review',
            'rating' => $rating,
            'action' => 'google_redirect',
            'user_agent' => substr($_SERVER['HTTP_USER_AGENT'] ?? '', 0, 240),
            'created_at' => now(),
        ]);

        Response::json(['ok' => true]);
    }

    public function submitFeedback(): void
    {
        $slug = (string) Request::input('slug', '');
        $rating = max(1, min(5, (int) Request::input('rating', 2)));
        $name = (string) Request::input('customer_name', '');
        $phone = (string) Request::input('customer_phone', '');
        $email = (string) Request::input('customer_email', '');
        $message = (string) Request::input('message', '');

        if ($message === '') {
            Response::json(['ok' => false, 'error' => 'Please share what we can improve.'], 422);
        }

        $biz = Database::fetch('SELECT * FROM businesses WHERE slug = :s LIMIT 1', ['s' => $slug]);
        if (!$biz) {
            Response::json(['ok' => false, 'error' => 'Business not found'], 404);
        }

        Database::insert('private_feedback', [
            'business_id' => $biz['id'],
            'customer_name' => $name !== '' ? $name : 'Anonymous Guest',
            'customer_phone' => $phone,
            'customer_email' => $email,
            'rating' => $rating,
            'message' => $message,
            'status' => 'new',
            'created_at' => now(),
        ]);

        Database::insert('qr_scans', [
            'business_id' => $biz['id'],
            'module' => 'review',
            'rating' => $rating,
            'action' => 'private_feedback',
            'user_agent' => substr($_SERVER['HTTP_USER_AGENT'] ?? '', 0, 240),
            'created_at' => now(),
        ]);

        Response::json(['ok' => true, 'message' => 'Thank you! Your private feedback has been sent directly to the manager.']);
    }

    public function generateReply(): void
    {
        $businessName = (string) Request::input('business_name', 'Our Business');
        $reviewerName = (string) Request::input('reviewer_name', '');
        $rating = max(1, min(5, (int) Request::input('rating', 5)));
        $reviewText = (string) Request::input('review_text', '');
        $tone = (string) Request::input('tone', 'Warm & Professional');
        $businessId = (int) Request::input('business_id', 0);

        if ($reviewText === '') {
            Response::json(['ok' => false, 'error' => 'Please paste the customer review text.'], 422);
        }

        if ($businessId > 0) {
            $biz = Database::fetch('SELECT * FROM businesses WHERE id = :id LIMIT 1', ['id' => $businessId]);
            if ($biz && Auth::canAccessBusiness((int) $biz['user_id'])) {
                $businessName = $biz['name'];
            } else {
                $businessId = 0;
            }
        }

        try {
            $reply = AIService::generateReply($businessName, $reviewerName, $rating, $reviewText, $tone);
            Database::insert('review_replies', [
                'business_id' => $businessId ?: null,
                'user_id' => Auth::id(),
                'reviewer_name' => $reviewerName,
                'rating' => $rating,
                'review_text' => $reviewText,
                'ai_reply' => $reply,
                'tone' => $tone,
                'created_at' => now(),
            ]);
            Response::json([
                'ok' => true,
                'reply' => $reply,
                'source' => 'live',
                'provider' => AIService::config()['provider'],
                'reviewer_name' => $reviewerName !== '' ? $reviewerName : 'Guest',
                'rating' => $rating,
                'review_text' => $reviewText,
            ]);
        } catch (\Throwable $e) {
            $code = (int) $e->getCode();
            $http = ($code >= 400 && $code < 600) ? $code : 502;
            Response::json([
                'ok' => false,
                'error' => $e->getMessage(),
                'status' => AIService::connectionStatus()['status'],
            ], $http);
        }
    }

    public function generateWebsiteCopy(): void
    {
        $name = (string) Request::input('business_name', '');
        $niche = (string) Request::input('niche', 'Local Business');
        $goal = (string) Request::input('goal', 'Increase bookings and inquiries');

        if ($name === '') {
            Response::json(['ok' => false, 'error' => 'Enter a business name first.'], 422);
        }

        try {
            $copy = AIService::generateWebsiteCopy($name, $niche, $goal);
            Response::json(['ok' => true, 'copy' => $copy]);
        } catch (\Throwable $e) {
            Response::json(['ok' => false, 'error' => $e->getMessage()], 400);
        }
    }

    public function generateMenuDescription(): void
    {
        $name = (string) Request::input('name', '');
        $category = (string) Request::input('category', 'Special');
        $isVeg = (bool) Request::input('is_veg', true);

        if ($name === '') {
            Response::json(['ok' => false, 'error' => 'Enter a dish name first.'], 422);
        }

        try {
            $desc = AIService::generateMenuDescription($name, $category, $isVeg);
            Response::json(['ok' => true, 'description' => $desc]);
        } catch (\Throwable $e) {
            Response::json(['ok' => false, 'error' => $e->getMessage()], 400);
        }
    }

    public function submitMenuOrder(): void
    {
        $slug = (string) Request::input('slug', '');
        $table = (string) Request::input('table_number', '');
        $name = (string) Request::input('customer_name', '');
        $phone = (string) Request::input('customer_phone', '');
        $notes = (string) Request::input('notes', '');
        $items = Request::input('items', []);

        if ($table === '' || !is_array($items) || empty($items)) {
            Response::json(['ok' => false, 'error' => 'Please enter your table number and add at least one item.'], 422);
        }

        $menu = Database::fetch('SELECT * FROM menus WHERE slug = :s LIMIT 1', ['s' => $slug]);
        if (!$menu) {
            Response::json(['ok' => false, 'error' => 'Menu not found'], 404);
        }

        // Recalculate total server-side for safety
        $verified = [];
        $total = 0;
        foreach ($items as $it) {
            $itemId = (int) ($it['id'] ?? 0);
            $qty = max(1, min(50, (int) ($it['qty'] ?? 1)));
            $row = Database::fetch('SELECT * FROM menu_items WHERE id = :id AND menu_id = :mid LIMIT 1', ['id' => $itemId, 'mid' => $menu['id']]);
            if ($row) {
                $price = (float) $row['price'];
                $total += $price * $qty;
                $verified[] = ['id' => $row['id'], 'name' => $row['name'], 'price' => $price, 'qty' => $qty];
            }
        }

        if (empty($verified)) {
            Response::json(['ok' => false, 'error' => 'No valid menu items selected.'], 422);
        }

        $orderId = Database::insert('menu_orders', [
            'menu_id' => $menu['id'],
            'table_number' => $table,
            'customer_name' => $name ?: 'Table Guest',
            'customer_phone' => $phone,
            'items_json' => json_encode($verified),
            'total_amount' => $total,
            'notes' => $notes,
            'status' => 'pending',
            'created_at' => now(),
        ]);

        Response::json(['ok' => true, 'order_id' => $orderId, 'total' => $total, 'currency' => $menu['currency']]);
    }

    public function lookupLoyalty(): void
    {
        $slug = (string) Request::input('slug', '');
        $phone = preg_replace('/\D+/', '', (string) Request::input('phone', ''));
        $name = (string) Request::input('name', '');

        if (strlen($phone) < 7) {
            Response::json(['ok' => false, 'error' => 'Please enter a valid phone number.'], 422);
        }

        $program = Database::fetch('SELECT * FROM loyalty_programs WHERE slug = :s LIMIT 1', ['s' => $slug]);
        if (!$program) {
            Response::json(['ok' => false, 'error' => 'Loyalty program not found'], 404);
        }

        $customer = Database::fetch(
            'SELECT * FROM loyalty_customers WHERE program_id = :pid AND phone = :phone LIMIT 1',
            ['pid' => $program['id'], 'phone' => $phone]
        );

        if (!$customer) {
            $id = Database::insert('loyalty_customers', [
                'program_id' => $program['id'],
                'name' => $name !== '' ? $name : 'Member ' . substr($phone, -4),
                'phone' => $phone,
                'stamps' => 0,
                'total_redeemed' => 0,
                'last_visit_at' => now(),
                'created_at' => now(),
            ]);
            $customer = Database::fetch('SELECT * FROM loyalty_customers WHERE id = :id', ['id' => $id]);
        }

        Response::json([
            'ok' => true,
            'customer' => $customer,
            'stamps_required' => (int) $program['stamps_required'],
            'reward_title' => $program['reward_title'],
        ]);
    }
}
