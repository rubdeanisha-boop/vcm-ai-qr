<?php

namespace App\Core;

class Schema
{
    public static function migrateAndSeed(): void
    {
        $pdo = Database::connect();
        $driver = Database::driver();
        $isMysql = $driver === 'mysql';
        $isPgsql = $driver === 'pgsql';
        $idCol = $isMysql
            ? 'id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY'
            : ($isPgsql ? 'id SERIAL PRIMARY KEY' : 'id INTEGER PRIMARY KEY AUTOINCREMENT');
        $textCol = 'TEXT';
        $suffix = $isMysql ? ' ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci' : '';

        $tables = [
            "CREATE TABLE IF NOT EXISTS settings (
                {$idCol},
                setting_key VARCHAR(100) NOT NULL UNIQUE,
                setting_value {$textCol},
                updated_at VARCHAR(30)
            ){$suffix}",

            "CREATE TABLE IF NOT EXISTS plans (
                {$idCol},
                name VARCHAR(100) NOT NULL,
                slug VARCHAR(100) NOT NULL UNIQUE,
                price_monthly DECIMAL(10,2) DEFAULT 0,
                price_yearly DECIMAL(10,2) DEFAULT 0,
                features_json {$textCol},
                max_businesses INT DEFAULT 1,
                is_popular INT DEFAULT 0,
                created_at VARCHAR(30)
            ){$suffix}",

            "CREATE TABLE IF NOT EXISTS users (
                {$idCol},
                name VARCHAR(120) NOT NULL,
                email VARCHAR(160) NOT NULL UNIQUE,
                password_hash VARCHAR(255) NOT NULL,
                role VARCHAR(30) NOT NULL DEFAULT 'business_user',
                phone VARCHAR(40),
                plan_id INT NULL,
                status VARCHAR(20) NOT NULL DEFAULT 'active',
                last_login_at VARCHAR(30),
                created_at VARCHAR(30)
            ){$suffix}",

            "CREATE TABLE IF NOT EXISTS businesses (
                {$idCol},
                user_id INT NOT NULL,
                name VARCHAR(150) NOT NULL,
                slug VARCHAR(160) NOT NULL UNIQUE,
                category VARCHAR(100) DEFAULT 'Local Business',
                phone VARCHAR(40),
                email VARCHAR(160),
                address VARCHAR(255),
                google_review_url VARCHAR(500),
                keywords_json {$textCol},
                brand_color VARCHAR(20) DEFAULT '#0ea5e9',
                logo_url VARCHAR(255),
                total_scans INT DEFAULT 0,
                positive_clicks INT DEFAULT 0,
                status VARCHAR(20) DEFAULT 'active',
                created_at VARCHAR(30)
            ){$suffix}",

            "CREATE TABLE IF NOT EXISTS qr_scans (
                {$idCol},
                business_id INT NOT NULL,
                module VARCHAR(40) NOT NULL DEFAULT 'review',
                rating INT NULL,
                action VARCHAR(40) DEFAULT 'view',
                user_agent VARCHAR(255),
                created_at VARCHAR(30)
            ){$suffix}",

            "CREATE TABLE IF NOT EXISTS private_feedback (
                {$idCol},
                business_id INT NOT NULL,
                customer_name VARCHAR(120),
                customer_phone VARCHAR(40),
                customer_email VARCHAR(160),
                rating INT NOT NULL,
                message {$textCol} NOT NULL,
                status VARCHAR(30) DEFAULT 'new',
                internal_note {$textCol},
                created_at VARCHAR(30)
            ){$suffix}",

            "CREATE TABLE IF NOT EXISTS review_replies (
                {$idCol},
                business_id INT NULL,
                user_id INT NOT NULL,
                reviewer_name VARCHAR(120),
                rating INT NOT NULL DEFAULT 5,
                review_text {$textCol} NOT NULL,
                ai_reply {$textCol} NOT NULL,
                tone VARCHAR(60) DEFAULT 'Warm & Professional',
                created_at VARCHAR(30)
            ){$suffix}",

            "CREATE TABLE IF NOT EXISTS websites (
                {$idCol},
                user_id INT NOT NULL,
                title VARCHAR(150) NOT NULL,
                slug VARCHAR(160) NOT NULL UNIQUE,
                theme VARCHAR(40) DEFAULT 'dark-tech',
                primary_color VARCHAR(20) DEFAULT '#0ea5e9',
                hero_title VARCHAR(255),
                hero_subtitle {$textCol},
                about_text {$textCol},
                services_json {$textCol},
                cta_text VARCHAR(80) DEFAULT 'Contact Us',
                cta_url VARCHAR(255),
                phone VARCHAR(40),
                email VARCHAR(160),
                address VARCHAR(255),
                whatsapp VARCHAR(40),
                views INT DEFAULT 0,
                status VARCHAR(20) DEFAULT 'published',
                created_at VARCHAR(30)
            ){$suffix}",

            "CREATE TABLE IF NOT EXISTS menus (
                {$idCol},
                user_id INT NOT NULL,
                restaurant_name VARCHAR(150) NOT NULL,
                slug VARCHAR(160) NOT NULL UNIQUE,
                tagline VARCHAR(255),
                accent_color VARCHAR(20) DEFAULT '#f97316',
                currency VARCHAR(10) DEFAULT '₹',
                phone VARCHAR(40),
                views INT DEFAULT 0,
                status VARCHAR(20) DEFAULT 'active',
                created_at VARCHAR(30)
            ){$suffix}",

            "CREATE TABLE IF NOT EXISTS menu_categories (
                {$idCol},
                menu_id INT NOT NULL,
                name VARCHAR(120) NOT NULL,
                sort_order INT DEFAULT 0
            ){$suffix}",

            "CREATE TABLE IF NOT EXISTS menu_items (
                {$idCol},
                menu_id INT NOT NULL,
                category_id INT NOT NULL,
                name VARCHAR(150) NOT NULL,
                description {$textCol},
                price DECIMAL(10,2) NOT NULL DEFAULT 0,
                is_veg INT DEFAULT 1,
                is_available INT DEFAULT 1,
                is_featured INT DEFAULT 0,
                image_url VARCHAR(255),
                created_at VARCHAR(30)
            ){$suffix}",

            "CREATE TABLE IF NOT EXISTS menu_orders (
                {$idCol},
                menu_id INT NOT NULL,
                table_number VARCHAR(40) NOT NULL,
                customer_name VARCHAR(120),
                customer_phone VARCHAR(40),
                items_json {$textCol} NOT NULL,
                total_amount DECIMAL(10,2) NOT NULL DEFAULT 0,
                notes {$textCol},
                status VARCHAR(30) DEFAULT 'pending',
                created_at VARCHAR(30)
            ){$suffix}",

            "CREATE TABLE IF NOT EXISTS vcards (
                {$idCol},
                user_id INT NOT NULL,
                full_name VARCHAR(150) NOT NULL,
                slug VARCHAR(160) NOT NULL UNIQUE,
                job_title VARCHAR(150),
                company VARCHAR(150),
                bio {$textCol},
                phone VARCHAR(40),
                whatsapp VARCHAR(40),
                email VARCHAR(160),
                website VARCHAR(255),
                address VARCHAR(255),
                theme_color VARCHAR(20) DEFAULT '#0ea5e9',
                avatar_url VARCHAR(255),
                socials_json {$textCol},
                views INT DEFAULT 0,
                created_at VARCHAR(30)
            ){$suffix}",

            "CREATE TABLE IF NOT EXISTS loyalty_programs (
                {$idCol},
                user_id INT NOT NULL,
                title VARCHAR(150) NOT NULL,
                slug VARCHAR(160) NOT NULL UNIQUE,
                business_name VARCHAR(150) NOT NULL,
                stamps_required INT DEFAULT 8,
                reward_title VARCHAR(180) NOT NULL,
                accent_color VARCHAR(20) DEFAULT '#6366f1',
                terms {$textCol},
                status VARCHAR(20) DEFAULT 'active',
                created_at VARCHAR(30)
            ){$suffix}",

            "CREATE TABLE IF NOT EXISTS loyalty_customers (
                {$idCol},
                program_id INT NOT NULL,
                name VARCHAR(120) NOT NULL,
                phone VARCHAR(40) NOT NULL,
                stamps INT DEFAULT 0,
                total_redeemed INT DEFAULT 0,
                last_visit_at VARCHAR(30),
                created_at VARCHAR(30)
            ){$suffix}",

            "CREATE TABLE IF NOT EXISTS review_flows (
                {$idCol},
                flow_token VARCHAR(80) NOT NULL UNIQUE,
                user_id INT NOT NULL,
                business_id INT NOT NULL,
                branch_id VARCHAR(60) NULL,
                qr_code_id VARCHAR(80) NULL,
                rating INT NULL,
                customer_feedback {$textCol},
                language VARCHAR(30) DEFAULT 'English',
                ai_suggestions_json {$textCol},
                selected_index INT NULL,
                final_review_text {$textCol},
                consent_save_review INT DEFAULT 0,
                ai_generated INT DEFAULT 0,
                copied_count INT DEFAULT 0,
                google_clicked INT DEFAULT 0,
                status VARCHAR(30) DEFAULT 'started',
                user_agent VARCHAR(255),
                created_at VARCHAR(30),
                updated_at VARCHAR(30)
            ){$suffix}",

            "CREATE TABLE IF NOT EXISTS qr_inventory (
                {$idCol},
                qr_code VARCHAR(20) NOT NULL UNIQUE,
                label VARCHAR(120) NULL,
                image_path VARCHAR(255) NULL,
                original_filename VARCHAR(255) NULL,
                mime_type VARCHAR(60) NULL,
                status VARCHAR(20) NOT NULL DEFAULT 'available',
                assigned_user_id INT NULL,
                assigned_business_id INT NULL,
                destination_slug VARCHAR(160) NULL,
                scan_count INT NOT NULL DEFAULT 0,
                assigned_at VARCHAR(30) NULL,
                created_at VARCHAR(30),
                updated_at VARCHAR(30)
            ){$suffix}",

            "CREATE TABLE IF NOT EXISTS qr_assignment_history (
                {$idCol},
                qr_id INT NOT NULL,
                qr_code VARCHAR(20) NOT NULL,
                action VARCHAR(30) NOT NULL,
                from_business_id INT NULL,
                from_business_name VARCHAR(160) NULL,
                to_business_id INT NULL,
                to_business_name VARCHAR(160) NULL,
                to_user_id INT NULL,
                performed_by_user_id INT NULL,
                performed_by_name VARCHAR(120) NULL,
                notes {$textCol},
                created_at VARCHAR(30)
            ){$suffix}",

            "CREATE TABLE IF NOT EXISTS website_templates (
                {$idCol},
                template_key VARCHAR(80) NOT NULL UNIQUE,
                name VARCHAR(120) NOT NULL,
                category VARCHAR(80) NOT NULL DEFAULT 'Retail & Lifestyle',
                niche VARCHAR(100) NOT NULL DEFAULT 'Local Business',
                layout VARCHAR(50) NOT NULL DEFAULT 'centered-hero',
                bg_color VARCHAR(20) DEFAULT '#070709',
                card_color VARCHAR(20) DEFAULT '#12100d',
                text_color VARCHAR(20) DEFAULT '#f8f2e4',
                muted_color VARCHAR(20) DEFAULT '#a89b7c',
                accent_color VARCHAR(20) DEFAULT '#d4af37',
                secondary_color VARCHAR(20) DEFAULT '#9a7014',
                font_family VARCHAR(60) DEFAULT 'Outfit',
                radius VARCHAR(20) DEFAULT '20px',
                is_light INT DEFAULT 0,
                updated_at VARCHAR(30),
                created_at VARCHAR(30)
            ){$suffix}",
        ];

        foreach ($tables as $sql) {
            $pdo->exec($sql);
        }

        // Safe incremental column migrations (preserves all existing records)
        self::ensureColumn('businesses', 'description', 'TEXT');
        self::ensureColumn('businesses', 'branch_id', 'VARCHAR(60)');
        self::ensureColumn('websites', 'hero_image', 'VARCHAR(500)');

        // Seed only if users table is empty
        $userCount = (int) Database::scalar('SELECT COUNT(*) FROM users');
        if ($userCount === 0) {
            self::seed();
        }

        // Ensure existing demo businesses have descriptions & initial review_flows analytics
        self::seedReviewFlowEnhancements();

        // Ensure EXACTLY 50 permanent QR inventory slots (QR001 - QR050)
        self::seedQrInventory50();

        // Ensure 50 editable website templates with categories are seeded in DB
        self::seedWebsiteTemplates50();

        // Ensure 50 unique single-page websites with 50 distinct templates
        self::seedWebsites50();
    }

    private static function seedWebsiteTemplates50(): void
    {
        $ts = now();
        $flagship = WebsiteTemplates::flagshipKeys();
        $defaults = WebsiteTemplates::defaults();

        // Keep ONLY the 10 curated multi-page templates in website_templates gallery
        $placeholders = implode(',', array_fill(0, count($flagship), '?'));
        Database::query("DELETE FROM website_templates WHERE template_key NOT IN ({$placeholders})", $flagship);

        $existing = [];
        foreach (Database::fetchAll('SELECT template_key FROM website_templates') as $r) {
            $existing[$r['template_key']] = true;
        }
        foreach ($flagship as $key) {
            if (!isset($defaults[$key]) || isset($existing[$key])) {
                continue;
            }
            $tpl = $defaults[$key];
            Database::insert('website_templates', [
                'template_key' => $key,
                'name' => $tpl['name'],
                'category' => $tpl['category'],
                'niche' => $tpl['niche'],
                'layout' => $tpl['layout'],
                'bg_color' => $tpl['bg'],
                'card_color' => $tpl['card'],
                'text_color' => $tpl['text'],
                'muted_color' => $tpl['muted'],
                'accent_color' => $tpl['accent'],
                'secondary_color' => $tpl['secondary'],
                'font_family' => $tpl['font'],
                'radius' => $tpl['radius'],
                'is_light' => $tpl['is_light'] ? 1 : 0,
                'updated_at' => $ts,
                'created_at' => $ts,
            ]);
        }
    }

    private static function seedWebsites50(): void
    {
        $existingThemes = [];
        $rows = Database::fetchAll('SELECT id, theme, slug FROM websites');
        foreach ($rows as $r) {
            $existingThemes[$r['theme']] = true;
        }
        $currentCount = count($rows);
        if ($currentCount >= 50) {
            return;
        }

        $ownerId = (int) (Database::scalar("SELECT id FROM users WHERE role = 'agency_admin' ORDER BY id ASC LIMIT 1")
            ?: Database::scalar('SELECT id FROM users ORDER BY id ASC LIMIT 1')
            ?: 1);

        $templates = WebsiteTemplates::all();
        $ts = now();
        $cities = ['Pune', 'Mumbai', 'Bengaluru', 'New Delhi', 'Hyderabad', 'Ahmedabad', 'Jaipur', 'Surat', 'Indore', 'Chennai'];
        $idx = 0;

        foreach ($templates as $key => $tpl) {
            $idx++;
            if ($currentCount >= 50) {
                break;
            }
            if (isset($existingThemes[$key])) {
                continue;
            }

            $city = $cities[$idx % count($cities)];
            $title = $tpl['name'];
            $niche = $tpl['niche'];
            $slug = unique_slug('websites', $title);
            $phone = '+91 98' . str_pad((string) (10000000 + $idx * 123456), 8, '0', STR_PAD_LEFT);
            $wa = preg_replace('/\D+/', '', $phone);

            Database::insert('websites', [
                'user_id' => $ownerId,
                'title' => $title,
                'slug' => $slug,
                'theme' => $key,
                'primary_color' => $tpl['accent'],
                'hero_title' => "{$niche} Crafted for {$city}",
                'hero_subtitle' => "Discover {$title} — modern {$niche} solutions tailored for quality, speed, and lasting trust.",
                'about_text' => "{$title} brings dedicated {$niche} expertise to {$city}. Our focus is transparent service, attention to detail, and a smooth experience from your first message to final delivery.",
                'services_json' => json_encode([
                    ['title' => "Signature {$niche}", 'description' => "Core solutions built around your exact goals with consistent quality."],
                    ['title' => 'Personal Consultation', 'description' => 'One-on-one guidance and clear recommendations before you commit.'],
                    ['title' => 'Priority Support', 'description' => 'Fast scheduling, updates, and easy WhatsApp coordination anytime.'],
                ]),
                'cta_text' => 'Book Now',
                'cta_url' => "https://wa.me/{$wa}",
                'phone' => $phone,
                'email' => "hello@{$slug}.in",
                'address' => "Central Avenue, {$city}",
                'whatsapp' => $wa,
                'views' => 18 + (($idx * 17) % 240),
                'status' => 'published',
                'created_at' => $ts,
            ]);
            $currentCount++;
        }
    }

    private static function seedQrInventory50(): void
    {
        $ts = now();
        $existingRows = Database::fetchAll('SELECT qr_code FROM qr_inventory');
        $existing = [];
        foreach ($existingRows as $r) {
            $existing[strtoupper((string) $r['qr_code'])] = true;
        }
        // Hard capacity cap: QR001 to QR050 (exactly 50 QR codes)
        for ($i = 1; $i <= 50; $i++) {
            $code = sprintf('QR%03d', $i);
            if (!isset($existing[$code])) {
                Database::insert('qr_inventory', [
                    'qr_code' => $code,
                    'label' => null,
                    'image_path' => null,
                    'original_filename' => null,
                    'mime_type' => null,
                    'status' => 'available',
                    'assigned_user_id' => null,
                    'assigned_business_id' => null,
                    'destination_slug' => null,
                    'scan_count' => 0,
                    'assigned_at' => null,
                    'created_at' => $ts,
                    'updated_at' => $ts,
                ]);
            }
        }
    }

    private static function ensureColumn(string $table, string $column, string $type): void
    {
        $pdo = Database::connect();
        $driver = Database::driver();
        try {
            if ($driver === 'sqlite') {
                $cols = $pdo->query("PRAGMA table_info({$table})")->fetchAll();
                foreach ($cols as $c) {
                    if (strcasecmp($c['name'] ?? '', $column) === 0) {
                        return;
                    }
                }
                $pdo->exec("ALTER TABLE {$table} ADD COLUMN {$column} {$type}");
            } elseif ($driver === 'pgsql') {
                $pdo->exec("ALTER TABLE {$table} ADD COLUMN IF NOT EXISTS {$column} {$type}");
            } else {
                $stmt = $pdo->prepare("SHOW COLUMNS FROM {$table} LIKE :col");
                $stmt->execute(['col' => $column]);
                if (!$stmt->fetch()) {
                    $pdo->exec("ALTER TABLE {$table} ADD COLUMN {$column} {$type}");
                }
            }
        } catch (\Throwable $e) {
            // Silently ignore if column already exists
        }
    }

    private static function seedReviewFlowEnhancements(): void
    {
        // Populate friendly description on existing demo businesses only if empty
        $descMap = [
            'spice-garden-bistro' => 'Authentic North Indian fine dining with warm hospitality in the heart of Connaught Place.',
            'glow-dental-studio' => 'Modern, gentle dental care focused on comfort, hygiene, and confident smiles.',
        ];
        foreach ($descMap as $slug => $desc) {
            $biz = Database::fetch('SELECT id, description FROM businesses WHERE slug = :s LIMIT 1', ['s' => $slug]);
            if ($biz && empty($biz['description'])) {
                Database::update('businesses', ['description' => $desc], 'id = :id', ['id' => $biz['id']]);
            }
        }

        // Seed sample review_flows once if empty so new analytics KPIs aren't all zeroes
        $rfCount = (int) Database::scalar('SELECT COUNT(*) FROM review_flows');
        if ($rfCount > 0) {
            return;
        }
        $bizRows = Database::fetchAll('SELECT id, user_id, slug, name FROM businesses ORDER BY id ASC LIMIT 2');
        if (empty($bizRows)) {
            return;
        }
        $samples = [
            ['rating' => 5, 'fb' => 'Warm staff and fast service during our family dinner.', 'sel' => 0, 'copied' => 1, 'gclick' => 1, 'status' => 'completed', 'days' => 1],
            ['rating' => 4, 'fb' => 'Really liked the clean ambience and polite team.', 'sel' => 1, 'copied' => 1, 'gclick' => 1, 'status' => 'completed', 'days' => 2],
            ['rating' => 5, 'fb' => 'Everything was smooth and well organized from start to finish.', 'sel' => 0, 'copied' => 1, 'gclick' => 0, 'status' => 'copied', 'days' => 3],
            ['rating' => 3, 'fb' => 'Good quality overall, wait time could be a little shorter.', 'sel' => 2, 'copied' => 0, 'gclick' => 0, 'status' => 'selected', 'days' => 4],
            ['rating' => 2, 'fb' => 'Service felt slow during rush hour, though staff stayed polite.', 'sel' => 0, 'copied' => 0, 'gclick' => 0, 'status' => 'ai_generated', 'days' => 5],
        ];
        foreach ($samples as $i => $s) {
            $b = $bizRows[$i % count($bizRows)];
            $dt = date('Y-m-d H:i:s', strtotime("-{$s['days']} days"));
            Database::insert('review_flows', [
                'flow_token' => 'seed-' . bin2hex(random_bytes(8)),
                'user_id' => $b['user_id'],
                'business_id' => $b['id'],
                'branch_id' => null,
                'qr_code_id' => 'qr-' . $b['slug'],
                'rating' => $s['rating'],
                'customer_feedback' => $s['fb'],
                'language' => 'English',
                'ai_suggestions_json' => json_encode([]),
                'selected_index' => $s['sel'],
                'final_review_text' => null,
                'consent_save_review' => 0,
                'ai_generated' => 1,
                'copied_count' => $s['copied'],
                'google_clicked' => $s['gclick'],
                'status' => $s['status'],
                'user_agent' => 'Mobile Safari',
                'created_at' => $dt,
                'updated_at' => $dt,
            ]);
        }
    }

    private static function seed(): void
    {
        $ts = now();

        // Agency default white-label settings
        $defaults = [
            'agency_name' => 'Vibe Create Media',
            'agency_tagline' => 'The ultimate platform to build, manage, and scale your workspace seamlessly.',
            'primary_color' => '#d4af37',
            'secondary_color' => '#9a7014',
            'support_email' => 'vibecreatemedia@gmail.com',
            'support_phone' => '+91 98765 43210',
            'custom_domain' => 'vibecreatemedia.in',
            'footer_text' => '© ' . date('Y') . ' Vibe Create Media. All rights reserved.',
            'ai_provider' => Env::get('AI_PROVIDER', 'gemini'),
            'gemini_model' => Env::get('GEMINI_MODEL', 'gemini-2.5-flash'),
            'openai_model' => Env::get('OPENAI_MODEL', 'gpt-4o-mini'),
        ];
        foreach ($defaults as $k => $v) {
            save_setting($k, (string) $v);
        }

        // Plans
        $starterId = Database::insert('plans', [
            'name' => 'Starter QR',
            'slug' => 'starter-qr',
            'price_monthly' => 499,
            'price_yearly' => 4999,
            'features_json' => json_encode(['1 Business Location', 'Smart AI Review QR', 'Private Feedback Inbox', 'Digital V-Card']),
            'max_businesses' => 1,
            'is_popular' => 0,
            'created_at' => $ts,
        ]);

        $growthId = Database::insert('plans', [
            'name' => 'Growth Suite',
            'slug' => 'growth-suite',
            'price_monthly' => 1499,
            'price_yearly' => 14999,
            'features_json' => json_encode(['5 Business Locations', 'All 5 SaaS Products', 'AI Review & Reply Studio', 'Restaurant QR Menu + Orders', 'Loyalty Stamp Cards']),
            'max_businesses' => 5,
            'is_popular' => 1,
            'created_at' => $ts,
        ]);

        Database::insert('plans', [
            'name' => 'Agency White-Label',
            'slug' => 'agency-white-label',
            'price_monthly' => 4999,
            'price_yearly' => 49999,
            'features_json' => json_encode(['Unlimited Clients', 'Custom Domain & Branding', 'Live Gemini / OpenAI Keys', 'Website Builder + AI Rewriter', 'Priority Support']),
            'max_businesses' => 999,
            'is_popular' => 0,
            'created_at' => $ts,
        ]);

        // Users
        $adminId = Database::insert('users', [
            'name' => 'Agency Admin',
            'email' => 'admin@vibecreatemedia.in',
            'password_hash' => password_hash('admin123', PASSWORD_DEFAULT),
            'role' => 'agency_admin',
            'phone' => '+91 98765 43210',
            'plan_id' => $growthId,
            'status' => 'active',
            'created_at' => $ts,
        ]);

        $demoId = Database::insert('users', [
            'name' => 'Rohan Sharma',
            'email' => 'demo@spicegarden.in',
            'password_hash' => password_hash('demo123', PASSWORD_DEFAULT),
            'role' => 'business_user',
            'phone' => '+91 98111 22334',
            'plan_id' => $growthId,
            'status' => 'active',
            'created_at' => $ts,
        ]);

        // Module 1: AI Reviews & QR Businesses
        $biz1 = Database::insert('businesses', [
            'user_id' => $demoId,
            'name' => 'Spice Garden Bistro',
            'slug' => 'spice-garden-bistro',
            'category' => 'Fine Dining Restaurant',
            'phone' => '+91 98111 22334',
            'email' => 'hello@spicegarden.in',
            'address' => 'Connaught Place, New Delhi',
            'google_review_url' => 'https://search.google.com/local/writereview?placeid=ChIJN1t_tDeuEmsRUsoyG83frY4',
            'keywords_json' => json_encode(['authentic North Indian food', 'warm ambience', 'fast service', 'butter chicken', 'family friendly']),
            'brand_color' => '#0ea5e9',
            'total_scans' => 148,
            'positive_clicks' => 112,
            'status' => 'active',
            'created_at' => $ts,
        ]);

        $biz2 = Database::insert('businesses', [
            'user_id' => $adminId,
            'name' => 'Glow Dental Studio',
            'slug' => 'glow-dental-studio',
            'category' => 'Dental Clinic',
            'phone' => '+91 98222 33445',
            'email' => 'care@glowdental.in',
            'address' => 'Indiranagar, Bengaluru',
            'google_review_url' => 'https://search.google.com/local/writereview?placeid=ChIJN1t_tDeuEmsRUsoyG83frY4',
            'keywords_json' => json_encode(['painless treatment', 'hygienic clinic', 'polite doctors', 'modern equipment']),
            'brand_color' => '#4f46e5',
            'total_scans' => 86,
            'positive_clicks' => 71,
            'status' => 'active',
            'created_at' => $ts,
        ]);

        // Seed 7 days of QR scans for analytics chart
        for ($d = 6; $d >= 0; $d--) {
            $date = date('Y-m-d H:i:s', strtotime("-{$d} days"));
            $count = [8, 12, 10, 18, 15, 22, 19][6 - $d];
            for ($i = 0; $i < $count; $i++) {
                $rating = ($i % 7 === 0) ? 3 : (($i % 3 === 0) ? 4 : 5);
                Database::insert('qr_scans', [
                    'business_id' => ($i % 3 === 0) ? $biz2 : $biz1,
                    'module' => 'review',
                    'rating' => $rating,
                    'action' => $rating >= 4 ? 'google_redirect' : 'private_feedback',
                    'user_agent' => 'Mobile Safari',
                    'created_at' => $date,
                ]);
            }
        }

        // Private feedback samples
        Database::insert('private_feedback', [
            'business_id' => $biz1,
            'customer_name' => 'Priya Mehta',
            'customer_phone' => '+91 99001 44556',
            'customer_email' => 'priya@example.com',
            'rating' => 2,
            'message' => 'Food tasted great, but the starter took around 35 minutes to arrive on Saturday night.',
            'status' => 'new',
            'created_at' => date('Y-m-d H:i:s', strtotime('-1 day')),
        ]);
        Database::insert('private_feedback', [
            'business_id' => $biz1,
            'customer_name' => 'Amit Verma',
            'customer_phone' => '+91 98100 55443',
            'customer_email' => '',
            'rating' => 3,
            'message' => 'AC near the corner table was a bit too warm. Staff was very polite when we asked to shift.',
            'status' => 'in_progress',
            'created_at' => date('Y-m-d H:i:s', strtotime('-3 days')),
        ]);

        // Sample AI reply history
        Database::insert('review_replies', [
            'business_id' => $biz1,
            'user_id' => $demoId,
            'reviewer_name' => 'Karan Malhotra',
            'rating' => 5,
            'review_text' => 'Amazing butter chicken and super attentive staff! Best family dinner place in Connaught Place.',
            'ai_reply' => 'Thank you so much, Karan! We are thrilled you and your family enjoyed the butter chicken and our team’s hospitality at Spice Garden Bistro. We look forward to welcoming you back to Connaught Place very soon!',
            'tone' => 'Warm & Professional',
            'created_at' => date('Y-m-d H:i:s', strtotime('-2 days')),
        ]);

        // Module 2: Website Builder
        Database::insert('websites', [
            'user_id' => $demoId,
            'title' => 'Spice Garden Bistro',
            'slug' => 'spice-garden-bistro',
            'theme' => 'warm-hospitality',
            'primary_color' => '#f97316',
            'hero_title' => 'Authentic Flavors, Unforgettable Evenings',
            'hero_subtitle' => 'Handcrafted North Indian cuisine served fresh in the heart of Connaught Place with warm family hospitality.',
            'about_text' => 'Since 2016, Spice Garden Bistro has blended timeless family recipes with fresh local spices. Whether it is a cozy dinner, birthday celebration, or corporate lunch, every plate is cooked to perfection.',
            'services_json' => json_encode([
                ['title' => 'Dine-In Experience', 'description' => 'Warm ambient seating for families, couples, and group celebrations up to 80 guests.'],
                ['title' => 'Event Catering', 'description' => 'Custom North Indian live counters and buffet spreads for weddings and corporate events.'],
                ['title' => 'Express Takeaway', 'description' => 'Freshly packed hot meals ready in 20 minutes with zero compromise on taste.'],
            ]),
            'cta_text' => 'Reserve a Table',
            'cta_url' => 'https://wa.me/919811122334',
            'phone' => '+91 98111 22334',
            'email' => 'hello@spicegarden.in',
            'address' => 'M-42, Outer Circle, Connaught Place, New Delhi',
            'whatsapp' => '919811122334',
            'views' => 312,
            'status' => 'published',
            'created_at' => $ts,
        ]);

        // Module 3: Restaurant QR Menu
        $menuId = Database::insert('menus', [
            'user_id' => $demoId,
            'restaurant_name' => 'Spice Garden Bistro',
            'slug' => 'spice-garden-menu',
            'tagline' => 'Scan • Browse • Order straight to your table',
            'accent_color' => '#f97316',
            'currency' => '₹',
            'phone' => '+91 98111 22334',
            'views' => 245,
            'status' => 'active',
            'created_at' => $ts,
        ]);

        $catStarters = Database::insert('menu_categories', ['menu_id' => $menuId, 'name' => 'Signature Starters', 'sort_order' => 1]);
        $catMains = Database::insert('menu_categories', ['menu_id' => $menuId, 'name' => 'Main Course', 'sort_order' => 2]);
        $catDrinks = Database::insert('menu_categories', ['menu_id' => $menuId, 'name' => 'Coolers & Drinks', 'sort_order' => 3]);

        Database::insert('menu_items', [
            'menu_id' => $menuId, 'category_id' => $catStarters,
            'name' => 'Smoked Paneer Tikka', 'description' => 'Char-grilled cottage cheese cubes marinated in hung curd, saffron, and Kashmiri chili.',
            'price' => 340, 'is_veg' => 1, 'is_available' => 1, 'is_featured' => 1, 'created_at' => $ts,
        ]);
        Database::insert('menu_items', [
            'menu_id' => $menuId, 'category_id' => $catStarters,
            'name' => 'Tandoori Chicken Wings', 'description' => 'Fiery clay-oven roasted wings tossed with lime butter and fresh coriander.',
            'price' => 420, 'is_veg' => 0, 'is_available' => 1, 'is_featured' => 1, 'created_at' => $ts,
        ]);
        Database::insert('menu_items', [
            'menu_id' => $menuId, 'category_id' => $catMains,
            'name' => 'Dal Makhani Royale', 'description' => 'Slow-simmered overnight black lentils finished with white butter and cream.',
            'price' => 390, 'is_veg' => 1, 'is_available' => 1, 'is_featured' => 1, 'created_at' => $ts,
        ]);
        Database::insert('menu_items', [
            'menu_id' => $menuId, 'category_id' => $catMains,
            'name' => 'Classic Butter Chicken', 'description' => 'Succulent tandoori chicken folded in velvety heirloom tomato-cashew gravy.',
            'price' => 480, 'is_veg' => 0, 'is_available' => 1, 'is_featured' => 1, 'created_at' => $ts,
        ]);
        Database::insert('menu_items', [
            'menu_id' => $menuId, 'category_id' => $catDrinks,
            'name' => 'Mango Mint Cooler', 'description' => 'Chilled Alphonso mango puree fizzed with crushed mint and lime.',
            'price' => 190, 'is_veg' => 1, 'is_available' => 1, 'is_featured' => 0, 'created_at' => $ts,
        ]);

        Database::insert('menu_orders', [
            'menu_id' => $menuId,
            'table_number' => 'T-04',
            'customer_name' => 'Neha Kapoor',
            'customer_phone' => '+91 98711 00998',
            'items_json' => json_encode([
                ['name' => 'Smoked Paneer Tikka', 'qty' => 1, 'price' => 340],
                ['name' => 'Dal Makhani Royale', 'qty' => 1, 'price' => 390],
                ['name' => 'Mango Mint Cooler', 'qty' => 2, 'price' => 190],
            ]),
            'total_amount' => 1110,
            'notes' => 'Medium spice please',
            'status' => 'preparing',
            'created_at' => date('Y-m-d H:i:s', strtotime('-15 minutes')),
        ]);

        // Module 4: Digital V-Card & NFC
        Database::insert('vcards', [
            'user_id' => $demoId,
            'full_name' => 'Rohan Sharma',
            'slug' => 'rohan-sharma',
            'job_title' => 'Founder & Head Chef',
            'company' => 'Spice Garden Bistro',
            'bio' => 'Passionate about authentic Indian flavors, memorable hospitality, and modern dining experiences in New Delhi.',
            'phone' => '+91 98111 22334',
            'whatsapp' => '919811122334',
            'email' => 'rohan@spicegarden.in',
            'website' => base_url('s/spice-garden-bistro'),
            'address' => 'Connaught Place, New Delhi',
            'theme_color' => '#0ea5e9',
            'socials_json' => json_encode([
                'instagram' => 'https://instagram.com/spicegardenbistro',
                'facebook' => 'https://facebook.com/spicegardenbistro',
                'linkedin' => 'https://linkedin.com/in/rohansharma',
                'maps' => 'https://maps.google.com/?q=Connaught+Place+New+Delhi',
            ]),
            'views' => 194,
            'created_at' => $ts,
        ]);

        // Module 5: Loyalty Program & Stamp Cards
        $progId = Database::insert('loyalty_programs', [
            'user_id' => $demoId,
            'title' => 'VIP Dining Club',
            'slug' => 'vip-dining-club',
            'business_name' => 'Spice Garden Bistro',
            'stamps_required' => 8,
            'reward_title' => 'Free Signature Main Course or Dessert Platter',
            'accent_color' => '#6366f1',
            'terms' => 'Earn 1 stamp on every dine-in or takeaway bill of ₹500+. Show your card at billing to stamp or redeem.',
            'status' => 'active',
            'created_at' => $ts,
        ]);

        Database::insert('loyalty_customers', [
            'program_id' => $progId,
            'name' => 'Ananya Gupta',
            'phone' => '9876543210',
            'stamps' => 6,
            'total_redeemed' => 1,
            'last_visit_at' => date('Y-m-d H:i:s', strtotime('-2 days')),
            'created_at' => $ts,
        ]);
        Database::insert('loyalty_customers', [
            'program_id' => $progId,
            'name' => 'Vikram Rao',
            'phone' => '9812345678',
            'stamps' => 8,
            'total_redeemed' => 0,
            'last_visit_at' => date('Y-m-d H:i:s', strtotime('-1 day')),
            'created_at' => $ts,
        ]);
    }
}
