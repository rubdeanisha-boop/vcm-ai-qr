<?php

namespace App\Controllers;

use App\Core\AIService;
use App\Core\Database;
use App\Core\Response;

class PublicPageController
{
    // Module 1: Smart 4-Step AI Review QR Page (/r/{slug})
    public function review(array $params): void
    {
        $biz = Database::fetch('SELECT * FROM businesses WHERE slug = :s LIMIT 1', ['s' => $params['slug']]);
        if (!$biz) {
            Response::abort(404, 'This AI Review QR page does not exist.');
        }

        $branchId = isset($_GET['branch']) ? substr(trim((string) $_GET['branch']), 0, 60) : ($biz['branch_id'] ?? null);
        $qrCodeId = isset($_GET['qr']) ? substr(trim((string) $_GET['qr']), 0, 80) : ('qr-' . $biz['slug']);
        $flowToken = bin2hex(random_bytes(16));
        $ts = now();

        Database::update('businesses', ['total_scans' => ((int) $biz['total_scans']) + 1], 'id = :id', ['id' => $biz['id']]);
        Database::insert('qr_scans', [
            'business_id' => $biz['id'],
            'module' => 'review',
            'action' => 'view',
            'user_agent' => substr($_SERVER['HTTP_USER_AGENT'] ?? '', 0, 240),
            'created_at' => $ts,
        ]);
        Database::insert('review_flows', [
            'flow_token' => $flowToken,
            'user_id' => $biz['user_id'],
            'business_id' => $biz['id'],
            'branch_id' => $branchId ?: null,
            'qr_code_id' => $qrCodeId,
            'rating' => null,
            'customer_feedback' => '',
            'language' => 'English',
            'ai_suggestions_json' => json_encode([]),
            'selected_index' => null,
            'final_review_text' => null,
            'consent_save_review' => 0,
            'ai_generated' => 0,
            'copied_count' => 0,
            'google_clicked' => 0,
            'status' => 'started',
            'user_agent' => substr($_SERVER['HTTP_USER_AGENT'] ?? '', 0, 240),
            'created_at' => $ts,
            'updated_at' => $ts,
        ]);

        $keywords = json_decode_array($biz['keywords_json']);
        $suggestedOptions = $this->buildSuggestedStatements($biz, $keywords);
        $aiConfigured = AIService::isConfigured();
        Response::view('customer.review', compact('biz', 'keywords', 'suggestedOptions', 'aiConfigured', 'flowToken', 'branchId', 'qrCodeId'));
    }

    /**
     * Builds up to 4 natural, business-specific feedback paragraphs
     * derived strictly from the business's own database name, keywords, category, and description.
     */
    private function buildSuggestedStatements(array $biz, array $keywords): array
    {
        $name = trim((string) ($biz['name'] ?? 'This business'));
        $cat = trim((string) ($biz['category'] ?? 'business'));
        $cleanKws = [];
        $seen = [];

        foreach ($keywords as $raw) {
            $clean = trim(preg_replace('/\s+/', ' ', (string) $raw) ?? '');
            $clean = ltrim($clean, "&,-• \t");
            $clean = rtrim($clean, ".,; \t");
            if (mb_strlen($clean) < 3) {
                continue;
            }
            $key = strtolower($clean);
            if (!isset($seen[$key])) {
                $seen[$key] = true;
                $cleanKws[] = $clean;
            }
        }

        $options = [];
        $kwCount = count($cleanKws);

        if ($kwCount >= 1) {
            $k1 = $cleanKws[0];
            $k2 = $cleanKws[1] ?? '';
            if ($k2 !== '') {
                $options[] = "I visited {$name} and really noticed the {$k1} along with the {$k2}. Sharing this honest feedback based on my experience.";
            } else {
                $options[] = "My experience at {$name} stood out especially for {$k1}. Overall it left a clear impression during my visit.";
            }
        }
        if ($kwCount >= 2) {
            $k = $cleanKws[1];
            $options[] = "When it comes to {$k}, {$name} delivered a memorable {$cat} visit. I'm glad to share how it went for me.";
        }
        if ($kwCount >= 3) {
            $k = $cleanKws[2];
            $options[] = "One thing I appreciated most during my visit to {$name} was the {$k}. It made my overall experience worth mentioning.";
        }
        if ($kwCount >= 4) {
            $k = $cleanKws[3];
            $options[] = "From my visit to {$name}, I would specifically highlight the {$k} as part of the overall {$cat} experience.";
        }

        // Fill remaining slots strictly from category / description if fewer than 4 keywords exist
        $desc = trim((string) ($biz['description'] ?? ''));
        if (count($options) < 4 && $desc !== '') {
            $trimmedDesc = rtrim($desc, ".! ");
            $options[] = "I recently visited {$name} ({$trimmedDesc}) and wanted to share feedback on my actual experience.";
        }
        if (count($options) < 4 && $cat !== '') {
            $options[] = "My recent {$cat} visit at {$name} gave me a clear sense of their service and approach, which I'm happy to share here.";
        }
        if (count($options) < 4) {
            $options[] = "Sharing honest feedback from my recent visit to {$name} regarding the overall service, communication, and experience.";
        }

        return array_slice($options, 0, 4);
    }

    // Module 2: Published Multi-Page Website (/s/{slug}[/{page}])
    public function website(array $params): void
    {
        $site = Database::fetch('SELECT * FROM websites WHERE slug = :s LIMIT 1', ['s' => $params['slug']]);
        if (!$site) {
            Response::abort(404, 'Website not found.');
        }
        $pages = \App\Core\WebsiteTemplates::pagesFor((string) $site['theme']);
        $activePage = strtolower((string) ($params['page'] ?? 'home'));
        if (!isset($pages[$activePage])) {
            $activePage = 'home';
        }
        $siteBaseUrl = '/s/' . rawurlencode($site['slug']);
        Database::update('websites', ['views' => ((int) $site['views']) + 1], 'id = :id', ['id' => $site['id']]);
        $services = json_decode_array($site['services_json']);
        Response::view('customer.site', compact('site', 'services', 'pages', 'activePage', 'siteBaseUrl'));
    }

    // Module 3: Restaurant QR Menu (/m/{slug})
    public function menu(array $params): void
    {
        $menu = Database::fetch('SELECT * FROM menus WHERE slug = :s LIMIT 1', ['s' => $params['slug']]);
        if (!$menu) {
            Response::abort(404, 'Restaurant menu not found.');
        }
        Database::update('menus', ['views' => ((int) $menu['views']) + 1], 'id = :id', ['id' => $menu['id']]);
        $categories = Database::fetchAll('SELECT * FROM menu_categories WHERE menu_id = :mid ORDER BY sort_order ASC, id ASC', ['mid' => $menu['id']]);
        $items = Database::fetchAll('SELECT * FROM menu_items WHERE menu_id = :mid AND is_available = 1 ORDER BY is_featured DESC, id ASC', ['mid' => $menu['id']]);
        Response::view('customer.menu', compact('menu', 'categories', 'items'), 'mobile');
    }

    // Module 4: Digital V-Card (/c/{slug})
    public function vcard(array $params): void
    {
        $card = Database::fetch('SELECT * FROM vcards WHERE slug = :s LIMIT 1', ['s' => $params['slug']]);
        if (!$card) {
            Response::abort(404, 'Digital V-Card not found.');
        }
        Database::update('vcards', ['views' => ((int) $card['views']) + 1], 'id = :id', ['id' => $card['id']]);
        $socials = json_decode_array($card['socials_json']);
        Response::view('customer.vcard', compact('card', 'socials'), 'mobile');
    }

    // Downloadable .vcf contact file
    public function vcardDownload(array $params): void
    {
        $card = Database::fetch('SELECT * FROM vcards WHERE slug = :s LIMIT 1', ['s' => $params['slug']]);
        if (!$card) {
            Response::abort(404, 'V-Card not found.');
        }

        $vcf = "BEGIN:VCARD\r\n"
            . "VERSION:3.0\r\n"
            . "FN:" . $card['full_name'] . "\r\n"
            . ($card['company'] ? "ORG:" . $card['company'] . "\r\n" : '')
            . ($card['job_title'] ? "TITLE:" . $card['job_title'] . "\r\n" : '')
            . ($card['phone'] ? "TEL;TYPE=CELL:" . $card['phone'] . "\r\n" : '')
            . ($card['email'] ? "EMAIL:" . $card['email'] . "\r\n" : '')
            . ($card['website'] ? "URL:" . $card['website'] . "\r\n" : '')
            . ($card['address'] ? "ADR;TYPE=WORK:;;" . $card['address'] . ";;;;\r\n" : '')
            . ($card['bio'] ? "NOTE:" . str_replace(["\r", "\n"], ' ', $card['bio']) . "\r\n" : '')
            . "END:VCARD\r\n";

        header('Content-Type: text/vcard; charset=utf-8');
        header('Content-Disposition: attachment; filename="' . preg_replace('/[^a-z0-9_-]/i', '-', $card['slug']) . '.vcf"');
        echo $vcf;
        exit;
    }

    // Module 5: Digital Loyalty Stamp Card (/l/{slug})
    public function loyalty(array $params): void
    {
        $program = Database::fetch('SELECT * FROM loyalty_programs WHERE slug = :s LIMIT 1', ['s' => $params['slug']]);
        if (!$program) {
            Response::abort(404, 'Loyalty program not found.');
        }
        Response::view('customer.loyalty', compact('program'), 'mobile');
    }
}
