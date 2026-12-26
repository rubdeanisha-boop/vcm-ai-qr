<?php

namespace App\Controllers;

use App\Core\AIService;
use App\Core\Auth;
use App\Core\Database;
use App\Core\Request;
use App\Core\Response;

class ReviewController
{
    public function index(): void
    {
        $isAdmin = Auth::isAdmin();
        $uid = (int) Auth::id();
        if ($isAdmin) {
            $businesses = Database::fetchAll(
                "SELECT b.*, u.name AS owner_name,
                        (SELECT COUNT(*) FROM private_feedback pf WHERE pf.business_id = b.id AND pf.status = 'new') AS unread_feedback
                 FROM businesses b JOIN users u ON u.id = b.user_id ORDER BY b.id DESC"
            );
        } else {
            $businesses = Database::fetchAll(
                "SELECT b.*, u.name AS owner_name,
                        (SELECT COUNT(*) FROM private_feedback pf WHERE pf.business_id = b.id AND pf.status = 'new') AS unread_feedback
                 FROM businesses b JOIN users u ON u.id = b.user_id WHERE b.user_id = :uid ORDER BY b.id DESC",
                ['uid' => $uid]
            );
        }
        Response::view('panel.reviews.index', compact('businesses'), 'panel');
    }

    public function store(): void
    {
        $name = (string) Request::input('name', '');
        $category = (string) Request::input('category', 'Local Business');
        $description = (string) Request::input('description', '');
        $branchId = (string) Request::input('branch_id', '');
        $phone = (string) Request::input('phone', '');
        $email = (string) Request::input('email', '');
        $address = (string) Request::input('address', '');
        $googleUrl = (string) Request::input('google_review_url', '');
        $brandColor = (string) Request::input('brand_color', '#5a3b7d');
        $keywordsRaw = (string) Request::input('keywords', '');

        if ($name === '') {
            flash('error', 'Business name is required.');
            Response::redirect('/panel/reviews');
        }

        $keywords = array_values(array_filter(array_map('trim', explode(',', $keywordsRaw))));
        if (empty($keywords)) {
            $keywords = ['friendly staff', 'great service', 'clean ambience', 'value for money'];
        }

        $logo = handle_upload('logo_file', 'uploads');
        $id = Database::insert('businesses', [
            'user_id' => Auth::id(),
            'branch_id' => $branchId !== '' ? $branchId : null,
            'name' => $name,
            'slug' => unique_slug('businesses', $name),
            'category' => $category,
            'description' => $description,
            'phone' => $phone,
            'email' => $email,
            'address' => $address,
            'google_review_url' => $googleUrl,
            'keywords_json' => json_encode($keywords),
            'brand_color' => $brandColor ?: '#5a3b7d',
            'logo_url' => $logo ?: '',
            'total_scans' => 0,
            'positive_clicks' => 0,
            'status' => 'active',
            'created_at' => now(),
        ]);

        flash('success', "AI Review QR created for {$name}!");
        Response::redirect("/panel/reviews/{$id}");
    }

    public function show(array $params): void
    {
        $id = (int) $params['id'];
        $biz = Database::fetch('SELECT * FROM businesses WHERE id = :id LIMIT 1', ['id' => $id]);
        if (!$biz || !Auth::canAccessBusiness((int) $biz['user_id'])) {
            Response::abort(404, 'Business not found.');
        }

        $keywords = json_decode_array($biz['keywords_json']);
        $qrPageUrl = base_url('r/' . $biz['slug']);
        $scans = Database::fetchAll('SELECT * FROM qr_scans WHERE business_id = :id ORDER BY id DESC LIMIT 20', ['id' => $id]);
        $feedbackCount = (int) Database::scalar('SELECT COUNT(*) FROM private_feedback WHERE business_id = :id', ['id' => $id]);
        $ratingBreakdown = [5 => 0, 4 => 0, 3 => 0, 2 => 0, 1 => 0];
        $rows = Database::fetchAll('SELECT rating, COUNT(*) AS cnt FROM qr_scans WHERE business_id = :id AND rating IS NOT NULL GROUP BY rating', ['id' => $id]);
        foreach ($rows as $r) {
            $rt = (int) $r['rating'];
            if (isset($ratingBreakdown[$rt])) {
                $ratingBreakdown[$rt] = (int) $r['cnt'];
            }
        }
        $flowStats = [
            'ai_generations' => (int) Database::scalar('SELECT COUNT(*) FROM review_flows WHERE business_id = :id AND ai_generated = 1', ['id' => $id]),
            'selections' => (int) Database::scalar('SELECT COUNT(*) FROM review_flows WHERE business_id = :id AND selected_index IS NOT NULL', ['id' => $id]),
            'copy_clicks' => (int) Database::scalar('SELECT COALESCE(SUM(copied_count), 0) FROM review_flows WHERE business_id = :id', ['id' => $id]),
            'google_clicks' => (int) Database::scalar('SELECT COUNT(*) FROM review_flows WHERE business_id = :id AND google_clicked = 1', ['id' => $id]),
            'completed' => (int) Database::scalar("SELECT COUNT(*) FROM review_flows WHERE business_id = :id AND status = 'completed'", ['id' => $id]),
        ];
        $recentFlows = Database::fetchAll('SELECT * FROM review_flows WHERE business_id = :id ORDER BY id DESC LIMIT 12', ['id' => $id]);
        Response::view('panel.reviews.show', compact('biz', 'keywords', 'qrPageUrl', 'scans', 'feedbackCount', 'ratingBreakdown', 'flowStats', 'recentFlows'), 'panel');
    }

    public function update(array $params): void
    {
        $id = (int) $params['id'];
        $biz = Database::fetch('SELECT * FROM businesses WHERE id = :id LIMIT 1', ['id' => $id]);
        if (!$biz || !Auth::canAccessBusiness((int) $biz['user_id'])) {
            Response::abort(403, 'Access denied.');
        }

        $keywordsRaw = (string) Request::input('keywords', '');
        $keywords = array_values(array_filter(array_map('trim', explode(',', $keywordsRaw))));
        $data = [
            'name' => (string) Request::input('name', $biz['name']),
            'category' => (string) Request::input('category', $biz['category']),
            'description' => (string) Request::input('description', ''),
            'branch_id' => ((string) Request::input('branch_id', '')) !== '' ? (string) Request::input('branch_id', '') : null,
            'phone' => (string) Request::input('phone', ''),
            'email' => (string) Request::input('email', ''),
            'address' => (string) Request::input('address', ''),
            'google_review_url' => (string) Request::input('google_review_url', ''),
            'brand_color' => (string) Request::input('brand_color', '#5a3b7d'),
            'keywords_json' => json_encode($keywords),
        ];
        $logo = handle_upload('logo_file', 'uploads');
        if ($logo) {
            $data['logo_url'] = $logo;
        }
        Database::update('businesses', $data, 'id = :id', ['id' => $id]);
        flash('success', 'Business QR settings saved.');
        Response::redirect("/panel/reviews/{$id}");
    }

    public function delete(array $params): void
    {
        $id = (int) $params['id'];
        $biz = Database::fetch('SELECT * FROM businesses WHERE id = :id LIMIT 1', ['id' => $id]);
        if (!$biz || !Auth::canAccessBusiness((int) $biz['user_id'])) {
            Response::abort(403, 'Access denied.');
        }
        Database::delete('review_flows', 'business_id = :id', ['id' => $id]);
        Database::delete('qr_scans', 'business_id = :id', ['id' => $id]);
        Database::delete('private_feedback', 'business_id = :id', ['id' => $id]);
        Database::delete('businesses', 'id = :id', ['id' => $id]);
        flash('success', 'Business QR deleted.');
        Response::redirect('/panel/reviews');
    }

    public function feedback(): void
    {
        $isAdmin = Auth::isAdmin();
        $uid = (int) Auth::id();
        $statusFilter = (string) Request::input('status', '');

        $sql = 'SELECT pf.*, b.name AS business_name, b.slug AS business_slug
                FROM private_feedback pf JOIN businesses b ON b.id = pf.business_id WHERE 1=1';
        $params = [];
        if (!$isAdmin) {
            $sql .= ' AND b.user_id = :uid';
            $params['uid'] = $uid;
        }
        if (in_array($statusFilter, ['new', 'in_progress', 'resolved'], true)) {
            $sql .= ' AND pf.status = :st';
            $params['st'] = $statusFilter;
        }
        $sql .= ' ORDER BY pf.id DESC';
        $items = Database::fetchAll($sql, $params);
        Response::view('panel.reviews.feedback', compact('items', 'statusFilter'), 'panel');
    }

    public function updateFeedbackStatus(array $params): void
    {
        $id = (int) $params['id'];
        $fb = Database::fetch(
            'SELECT pf.*, b.user_id FROM private_feedback pf JOIN businesses b ON b.id = pf.business_id WHERE pf.id = :id LIMIT 1',
            ['id' => $id]
        );
        if (!$fb || !Auth::canAccessBusiness((int) $fb['user_id'])) {
            Response::abort(403, 'Access denied.');
        }
        $status = (string) Request::input('status', 'resolved');
        if (!in_array($status, ['new', 'in_progress', 'resolved'], true)) {
            $status = 'resolved';
        }
        $note = (string) Request::input('internal_note', $fb['internal_note'] ?? '');
        Database::update('private_feedback', ['status' => $status, 'internal_note' => $note], 'id = :id', ['id' => $id]);
        flash('success', 'Feedback status updated.');
        Response::redirect('/panel/reviews/feedback');
    }

    public function replies(): void
    {
        $isAdmin = Auth::isAdmin();
        $uid = (int) Auth::id();
        $businesses = $isAdmin
            ? Database::fetchAll('SELECT id, name FROM businesses ORDER BY name ASC')
            : Database::fetchAll('SELECT id, name FROM businesses WHERE user_id = :uid ORDER BY name ASC', ['uid' => $uid]);
        $history = $isAdmin
            ? Database::fetchAll('SELECT rr.*, b.name AS business_name FROM review_replies rr LEFT JOIN businesses b ON b.id = rr.business_id ORDER BY rr.id DESC LIMIT 15')
            : Database::fetchAll('SELECT rr.*, b.name AS business_name FROM review_replies rr LEFT JOIN businesses b ON b.id = rr.business_id WHERE rr.user_id = :uid ORDER BY rr.id DESC LIMIT 15', ['uid' => $uid]);
        $aiConfigured = AIService::isConfigured();
        $aiStatus = AIService::connectionStatus();
        Response::view('panel.reviews.replies', compact('businesses', 'history', 'aiConfigured', 'aiStatus'), 'panel');
    }
}
