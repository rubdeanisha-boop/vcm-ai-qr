<?php

namespace App\Controllers;

use App\Core\AIService;
use App\Core\Auth;
use App\Core\Database;
use App\Core\Request;
use App\Core\Response;
use App\Core\WebsiteTemplates;

class WebsiteController
{
    public function index(): void
    {
        $isAdmin = Auth::isAdmin();
        $uid = (int) Auth::id();
        $q = trim((string) Request::input('q', ''));
        $categoryFilter = trim((string) Request::input('category', ''));
        $layoutFilter = trim((string) Request::input('layout', ''));
        $perPage = (int) Request::input('per_page', 50);
        if (!in_array($perPage, [15, 25, 50], true)) {
            $perPage = 50;
        }
        $page = max(1, (int) Request::input('page', 1));

        $where = ['1=1'];
        $params = [];
        if (!$isAdmin) {
            $where[] = 'w.user_id = :uid';
            $params['uid'] = $uid;
        }
        if ($q !== '') {
            $where[] = '(LOWER(w.title) LIKE :q OR LOWER(w.slug) LIKE :q OR LOWER(w.theme) LIKE :q)';
            $params['q'] = '%' . strtolower($q) . '%';
        }
        $whereSql = implode(' AND ', $where);
        $allSites = Database::fetchAll(
            "SELECT w.*, u.name AS owner_name FROM websites w JOIN users u ON u.id = w.user_id WHERE {$whereSql} ORDER BY w.id ASC",
            $params
        );

        $templates = WebsiteTemplates::all();
        if ($categoryFilter !== '') {
            $allSites = array_values(array_filter($allSites, function ($s) use ($categoryFilter) {
                return WebsiteTemplates::get((string) $s['theme'])['category'] === $categoryFilter;
            }));
        }
        if ($layoutFilter !== '') {
            $allSites = array_values(array_filter($allSites, function ($s) use ($layoutFilter) {
                return WebsiteTemplates::get((string) $s['theme'])['layout'] === $layoutFilter;
            }));
        }

        $totalCount = (int) Database::scalar(
            $isAdmin ? 'SELECT COUNT(*) FROM websites' : 'SELECT COUNT(*) FROM websites WHERE user_id = :uid',
            $isAdmin ? [] : ['uid' => $uid]
        );
        $filteredTotal = count($allSites);
        $totalPages = max(1, (int) ceil($filteredTotal / $perPage));
        $page = min($page, $totalPages);
        $sites = array_slice($allSites, ($page - 1) * $perPage, $perPage);

        $uniqueLayouts = WebsiteTemplates::layouts();
        $categories = array_values(array_unique(array_merge(
            WebsiteTemplates::categories(),
            array_column($templates, 'category')
        )));
        sort($categories);
        Response::view('panel.websites.index', compact(
            'sites', 'templates', 'categories', 'uniqueLayouts',
            'q', 'categoryFilter', 'layoutFilter', 'perPage', 'page', 'totalPages', 'filteredTotal', 'totalCount'
        ), 'panel');
    }

    public function templates(): void
    {
        $q = trim((string) Request::input('q', ''));
        $categoryFilter = trim((string) Request::input('category', ''));

        $allTemplates = Database::fetchAll('SELECT * FROM website_templates ORDER BY category ASC, name ASC');
        $categoryCounts = [];
        foreach ($allTemplates as $row) {
            $cat = $row['category'] ?: 'Retail & Lifestyle';
            $categoryCounts[$cat] = ($categoryCounts[$cat] ?? 0) + 1;
        }
        ksort($categoryCounts);
        $totalTemplates = count($allTemplates);

        $rows = array_values(array_filter($allTemplates, function ($t) use ($q, $categoryFilter) {
            if ($categoryFilter !== '' && $t['category'] !== $categoryFilter) {
                return false;
            }
            if ($q !== '') {
                $hay = strtolower($t['name'] . ' ' . $t['niche'] . ' ' . $t['category'] . ' ' . $t['template_key'] . ' ' . $t['layout']);
                return str_contains($hay, strtolower($q));
            }
            return true;
        }));

        // Count how many user websites were cloned from each template
        $countsRaw = Database::fetchAll('SELECT theme, COUNT(*) AS cnt FROM websites GROUP BY theme');
        $usedCounts = [];
        foreach ($countsRaw as $cr) {
            $usedCounts[$cr['theme']] = (int) $cr['cnt'];
        }

        Response::view('panel.websites.templates', compact('rows', 'categoryCounts', 'totalTemplates', 'usedCounts', 'q', 'categoryFilter'), 'panel');
    }

    /**
     * Clones a read-only master template into a BRAND-NEW independent editable website in My Websites.
     * Never modifies the master template itself.
     */
    public function useTemplate(array $params): void
    {
        $key = (string) ($params['key'] ?? '');
        $tplRow = Database::fetch('SELECT * FROM website_templates WHERE template_key = :k LIMIT 1', ['k' => $key]);
        if (!$tplRow) {
            flash('error', 'Template not found.');
            Response::redirect('/panel/websites/templates');
        }

        $title = trim((string) Request::input('title', ''));
        if ($title === '') {
            $title = $tplRow['name'] . ' Site';
        }
        $phone = trim((string) Request::input('phone', ''));
        $address = trim((string) Request::input('address', ''));
        $niche = $tplRow['niche'] ?: 'Local Business';
        $wa = preg_replace('/\D+/', '', $phone);

        $newId = Database::insert('websites', [
            'user_id' => Auth::id(),
            'title' => $title,
            'slug' => unique_slug('websites', $title),
            'theme' => $tplRow['template_key'],
            'primary_color' => $tplRow['accent_color'] ?: '#d4af37',
            'hero_image' => WebsiteTemplates::imageFor($niche, $tplRow['template_key']),
            'hero_title' => "{$title} — Trusted {$niche}",
            'hero_subtitle' => "Welcome to {$title}. Quality {$niche} solutions crafted for lasting trust and easy booking.",
            'about_text' => "{$title} delivers dependable {$niche} services with personal care, transparent pricing, and a seamless customer experience.",
            'services_json' => json_encode([
                ['title' => "Signature {$niche}", 'description' => 'Tailored solutions built around your exact goals and expectations.'],
                ['title' => 'Personal Consultation', 'description' => 'Clear guidance and honest recommendations before you get started.'],
                ['title' => 'Fast Support', 'description' => 'Easy scheduling and friendly assistance anytime you need us.'],
            ]),
            'cta_text' => 'Book Now',
            'cta_url' => $wa !== '' ? "https://wa.me/{$wa}" : '#contact',
            'phone' => $phone,
            'email' => '',
            'address' => $address,
            'whatsapp' => $wa,
            'views' => 0,
            'status' => 'draft',
            'created_at' => now(),
        ]);

        flash('success', "Copied \"{$tplRow['name']}\" into My Websites as \"{$title}\". Master template remains untouched!");
        Response::redirect("/panel/websites/{$newId}");
    }

    /**
     * Read-only live full-screen multi-page preview of a master template (/template-preview/{key}[/{page}]).
     * Never writes to the database.
     */
    public function previewTemplate(array $params): void
    {
        $key = (string) ($params['key'] ?? '');
        $tpl = WebsiteTemplates::get($key);
        $pages = WebsiteTemplates::pagesFor($tpl['key']);
        $activePage = strtolower((string) ($params['page'] ?? 'home'));
        if (!isset($pages[$activePage])) {
            $activePage = 'home';
        }
        $siteBaseUrl = '/template-preview/' . rawurlencode($tpl['key']);

        $site = [
            'title' => $tpl['name'],
            'slug' => 'preview-' . $tpl['key'],
            'theme' => $tpl['key'],
            'primary_color' => $tpl['accent'],
            'hero_image' => $tpl['image'],
            'hero_title' => "{$tpl['niche']} Experience, Elevated",
            'hero_subtitle' => "A live " . count($pages) . "-page read-only preview of the \"{$tpl['name']}\" template ({$tpl['category']}). Click Use Template to create your own editable copy in My Websites.",
            'about_text' => "This master template is designed specifically for {$tpl['niche']} businesses with dedicated Home, About, Services, Gallery, Testimonials, and Contact pages. When you click Use Template, a brand-new independent website is created in My Websites — this blueprint is never modified.",
            'cta_text' => 'Book Now',
            'cta_url' => $siteBaseUrl . '/contact',
            'phone' => '+91 98765 43210',
            'email' => 'hello@example.in',
            'address' => 'Central Business District',
            'whatsapp' => '',
            'status' => 'published',
        ];
        $services = [
            ['title' => "Core {$tpl['niche']}", 'description' => 'Professional service showcase tailored to convert local visitors into inquiries.'],
            ['title' => 'Expert Consultation', 'description' => 'Build trust with clear, structured offerings and straightforward communication.'],
            ['title' => 'Direct Support', 'description' => 'One-tap call, email, and WhatsApp integration built right into every page.'],
        ];
        Response::view('customer.site', compact('site', 'services', 'pages', 'activePage', 'siteBaseUrl'));
    }

    public function storeTemplate(): void
    {
        $name = trim((string) Request::input('name', ''));
        $category = trim((string) Request::input('category', 'Retail & Lifestyle')) ?: 'Retail & Lifestyle';
        $niche = trim((string) Request::input('niche', 'Local Business')) ?: 'Local Business';
        $layout = (string) Request::input('layout', 'centered-hero');
        if (!in_array($layout, WebsiteTemplates::layouts(), true)) {
            $layout = 'centered-hero';
        }
        if ($name === '') {
            flash('error', 'Template name is required.');
            Response::redirect('/panel/websites/templates');
        }
        $key = slugify($name);
        $exists = Database::scalar('SELECT id FROM website_templates WHERE template_key = :k LIMIT 1', ['k' => $key]);
        if ($exists) {
            $key .= '-' . substr(bin2hex(random_bytes(2)), 0, 4);
        }
        $ts = now();
        Database::insert('website_templates', [
            'template_key' => $key,
            'name' => $name,
            'category' => $category,
            'niche' => $niche,
            'layout' => $layout,
            'bg_color' => (string) Request::input('bg_color', '#070709'),
            'card_color' => (string) Request::input('card_color', '#12100d'),
            'text_color' => (string) Request::input('text_color', '#f8f2e4'),
            'muted_color' => (string) Request::input('muted_color', '#a89b7c'),
            'accent_color' => (string) Request::input('accent_color', '#d4af37'),
            'secondary_color' => (string) Request::input('secondary_color', '#9a7014'),
            'font_family' => (string) Request::input('font_family', 'Outfit'),
            'radius' => (string) Request::input('radius', '20px'),
            'is_light' => Request::input('is_light') ? 1 : 0,
            'updated_at' => $ts,
            'created_at' => $ts,
        ]);
        flash('success', "Template \"{$name}\" added under {$category}.");
        Response::redirect('/panel/websites/templates');
    }

    public function updateTemplate(array $params): void
    {
        $id = (int) $params['id'];
        $tpl = Database::fetch('SELECT * FROM website_templates WHERE id = :id LIMIT 1', ['id' => $id]);
        if (!$tpl) {
            Response::abort(404, 'Template not found.');
        }
        $layout = (string) Request::input('layout', $tpl['layout']);
        if (!in_array($layout, WebsiteTemplates::layouts(), true)) {
            $layout = $tpl['layout'];
        }
        $name = trim((string) Request::input('name', $tpl['name'])) ?: $tpl['name'];
        $category = trim((string) Request::input('category', $tpl['category'])) ?: 'Retail & Lifestyle';
        Database::update('website_templates', [
            'name' => $name,
            'category' => $category,
            'niche' => trim((string) Request::input('niche', $tpl['niche'])) ?: 'Local Business',
            'layout' => $layout,
            'bg_color' => (string) Request::input('bg_color', $tpl['bg_color']),
            'card_color' => (string) Request::input('card_color', $tpl['card_color']),
            'text_color' => (string) Request::input('text_color', $tpl['text_color']),
            'muted_color' => (string) Request::input('muted_color', $tpl['muted_color']),
            'accent_color' => (string) Request::input('accent_color', $tpl['accent_color']),
            'secondary_color' => (string) Request::input('secondary_color', $tpl['secondary_color']),
            'font_family' => (string) Request::input('font_family', $tpl['font_family']),
            'radius' => trim((string) Request::input('radius', $tpl['radius'])) ?: '20px',
            'is_light' => Request::input('is_light') ? 1 : 0,
            'updated_at' => now(),
        ], 'id = :id', ['id' => $id]);
        flash('success', "Template \"{$name}\" updated — changes apply live to all websites using it!");
        Response::redirect('/panel/websites/templates');
    }

    public function store(): void
    {
        $title = (string) Request::input('title', '');
        $theme = (string) Request::input('theme', 'obsidian-gold');
        $validKeys = WebsiteTemplates::keys();
        if (!in_array($theme, $validKeys, true)) {
            $theme = $validKeys[0];
        }
        $tpl = WebsiteTemplates::get($theme);
        if ($title === '') {
            flash('error', 'Website title is required.');
            Response::redirect('/panel/websites');
        }

        $id = Database::insert('websites', [
            'user_id' => Auth::id(),
            'title' => $title,
            'slug' => unique_slug('websites', $title),
            'theme' => $theme,
            'primary_color' => (string) Request::input('primary_color', $tpl['accent']),
            'hero_title' => "Welcome to {$title}",
            'hero_subtitle' => 'We deliver exceptional service tailored to your needs. Reach out today to get started.',
            'about_text' => "{$title} is committed to quality, reliability, and customer satisfaction.",
            'services_json' => json_encode([
                ['title' => 'Core Service One', 'description' => 'Fast, dependable solutions designed around your goals.'],
                ['title' => 'Core Service Two', 'description' => 'Transparent pricing and expert execution every time.'],
                ['title' => 'Customer Support', 'description' => 'Friendly assistance whenever you need us.'],
            ]),
            'cta_text' => 'Book Now',
            'cta_url' => '#contact',
            'phone' => (string) Request::input('phone', ''),
            'email' => (string) Request::input('email', ''),
            'address' => (string) Request::input('address', ''),
            'whatsapp' => preg_replace('/\D+/', '', (string) Request::input('phone', '')),
            'views' => 0,
            'status' => 'published',
            'created_at' => now(),
        ]);

        flash('success', "Website \"{$title}\" created! Customize it below or use AI Copy Rewriter.");
        Response::redirect("/panel/websites/{$id}");
    }

    public function edit(array $params): void
    {
        $id = (int) $params['id'];
        $site = Database::fetch('SELECT * FROM websites WHERE id = :id LIMIT 1', ['id' => $id]);
        if (!$site || !Auth::canAccessBusiness((int) $site['user_id'])) {
            Response::abort(404, 'Website not found.');
        }
        $services = json_decode_array($site['services_json']);
        $aiConfigured = AIService::isConfigured();
        $templates = WebsiteTemplates::all();
        Response::view('panel.websites.edit', compact('site', 'services', 'aiConfigured', 'templates'), 'panel');
    }

    public function update(array $params): void
    {
        $id = (int) $params['id'];
        $site = Database::fetch('SELECT * FROM websites WHERE id = :id LIMIT 1', ['id' => $id]);
        if (!$site || !Auth::canAccessBusiness((int) $site['user_id'])) {
            Response::abort(403, 'Access denied.');
        }

        $sTitles = $_POST['service_title'] ?? [];
        $sDescs = $_POST['service_desc'] ?? [];
        $services = [];
        for ($i = 0; $i < count($sTitles); $i++) {
            $t = trim((string) ($sTitles[$i] ?? ''));
            $d = trim((string) ($sDescs[$i] ?? ''));
            if ($t !== '') {
                $services[] = ['title' => $t, 'description' => $d];
            }
        }

        $heroImg = trim((string) Request::input('hero_image', $site['hero_image'] ?? ''));
        $uploadedHero = handle_upload('hero_image_file', 'uploads');
        if ($uploadedHero) {
            $heroImg = $uploadedHero;
        }

        Database::update('websites', [
            'title' => (string) Request::input('title', $site['title']),
            'theme' => (string) Request::input('theme', $site['theme']),
            'primary_color' => (string) Request::input('primary_color', '#0ea5e9'),
            'hero_image' => $heroImg,
            'hero_title' => (string) Request::input('hero_title', ''),
            'hero_subtitle' => (string) Request::input('hero_subtitle', ''),
            'about_text' => (string) Request::input('about_text', ''),
            'services_json' => json_encode($services),
            'cta_text' => (string) Request::input('cta_text', 'Contact Us'),
            'cta_url' => (string) Request::input('cta_url', '#contact'),
            'phone' => (string) Request::input('phone', ''),
            'email' => (string) Request::input('email', ''),
            'address' => (string) Request::input('address', ''),
            'whatsapp' => preg_replace('/\D+/', '', (string) Request::input('whatsapp', '')),
            'status' => Request::input('status', 'published') === 'draft' ? 'draft' : 'published',
        ], 'id = :id', ['id' => $id]);

        flash('success', 'Website saved and published!');
        Response::redirect("/panel/websites/{$id}");
    }

    public function delete(array $params): void
    {
        $id = (int) $params['id'];
        $site = Database::fetch('SELECT * FROM websites WHERE id = :id LIMIT 1', ['id' => $id]);
        if (!$site || !Auth::canAccessBusiness((int) $site['user_id'])) {
            Response::abort(403, 'Access denied.');
        }
        Database::delete('websites', 'id = :id', ['id' => $id]);
        flash('success', 'Website deleted.');
        Response::redirect('/panel/websites');
    }
}
