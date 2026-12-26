<?php

namespace App\Controllers;

use App\Core\AIService;
use App\Core\Database;
use App\Core\Request;
use App\Core\Response;

class AgencyController
{
    public function clients(): void
    {
        $clients = Database::fetchAll(
            'SELECT u.*, p.name AS plan_name,
                    (SELECT COUNT(*) FROM businesses b WHERE b.user_id = u.id) AS biz_count,
                    (SELECT COUNT(*) FROM websites w WHERE w.user_id = u.id) AS site_count,
                    (SELECT COUNT(*) FROM menus m WHERE m.user_id = u.id) AS menu_count
             FROM users u LEFT JOIN plans p ON p.id = u.plan_id
             ORDER BY u.id DESC'
        );
        $plans = Database::fetchAll('SELECT * FROM plans ORDER BY price_monthly ASC');
        Response::view('panel.clients', compact('clients', 'plans'), 'panel');
    }

    public function storeClient(): void
    {
        $name = (string) Request::input('name', '');
        $email = strtolower((string) Request::input('email', ''));
        $phone = (string) Request::input('phone', '');
        $password = (string) Request::input('password', '');
        $planId = (int) Request::input('plan_id', 0);
        $role = Request::input('role', 'business_user') === 'agency_admin' ? 'agency_admin' : 'business_user';

        if ($name === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($password) < 6) {
            flash('error', 'Valid name, email, and password (min 6 chars) are required.');
            Response::redirect('/panel/clients');
        }

        if (Database::scalar('SELECT id FROM users WHERE LOWER(email) = :e LIMIT 1', ['e' => $email])) {
            flash('error', 'Email already registered.');
            Response::redirect('/panel/clients');
        }

        Database::insert('users', [
            'name' => $name,
            'email' => $email,
            'phone' => $phone,
            'password_hash' => password_hash($password, PASSWORD_DEFAULT),
            'role' => $role,
            'plan_id' => $planId > 0 ? $planId : null,
            'status' => 'active',
            'created_at' => now(),
        ]);

        flash('success', "Client account created for {$name}.");
        Response::redirect('/panel/clients');
    }

    public function toggleClient(array $params): void
    {
        $id = (int) $params['id'];
        $user = Database::fetch('SELECT * FROM users WHERE id = :id LIMIT 1', ['id' => $id]);
        if ($user && (int) $user['id'] !== (int) \App\Core\Auth::id()) {
            $newStatus = $user['status'] === 'active' ? 'suspended' : 'active';
            Database::update('users', ['status' => $newStatus], 'id = :id', ['id' => $id]);
            flash('success', "Account status updated to {$newStatus}.");
        }
        Response::redirect('/panel/clients');
    }

    public function plans(): void
    {
        $plans = Database::fetchAll(
            'SELECT p.*, (SELECT COUNT(*) FROM users u WHERE u.plan_id = p.id) AS subscriber_count
             FROM plans p ORDER BY price_monthly ASC'
        );
        Response::view('panel.plans', compact('plans'), 'panel');
    }

    public function storePlan(): void
    {
        $name = (string) Request::input('name', '');
        $monthly = (float) Request::input('price_monthly', 0);
        $yearly = (float) Request::input('price_yearly', 0);
        $maxBiz = max(1, (int) Request::input('max_businesses', 1));
        $featuresRaw = (string) Request::input('features', '');
        $popular = Request::input('is_popular') ? 1 : 0;

        if ($name === '') {
            flash('error', 'Plan name is required.');
            Response::redirect('/panel/plans');
        }

        $features = array_values(array_filter(array_map('trim', preg_split('/\r\n|\r|\n/', $featuresRaw) ?: [])));
        Database::insert('plans', [
            'name' => $name,
            'slug' => unique_slug('plans', $name),
            'price_monthly' => $monthly,
            'price_yearly' => $yearly,
            'max_businesses' => $maxBiz,
            'features_json' => json_encode($features),
            'is_popular' => $popular,
            'created_at' => now(),
        ]);

        flash('success', "Plan \"{$name}\" created.");
        Response::redirect('/panel/plans');
    }

    public function deletePlan(array $params): void
    {
        $id = (int) $params['id'];
        Database::delete('plans', 'id = :id', ['id' => $id]);
        flash('success', 'Plan deleted.');
        Response::redirect('/panel/plans');
    }

    public function settings(): void
    {
        $ai = AIService::config();
        $aiStatus = AIService::connectionStatus();
        $maskedGemini = AIService::maskedKey('gemini');
        $maskedOpenai = AIService::maskedKey('openai');
        Response::view('panel.settings', compact('ai', 'aiStatus', 'maskedGemini', 'maskedOpenai'), 'panel');
    }

    public function saveSettings(): void
    {
        // White-label branding stays in database settings table
        $brandKeys = [
            'agency_name', 'agency_tagline', 'primary_color', 'secondary_color',
            'support_email', 'support_phone', 'custom_domain', 'footer_text',
        ];
        foreach ($brandKeys as $k) {
            $val = Request::input($k);
            if ($val !== null) {
                save_setting($k, (string) $val);
            }
        }

        $logo = handle_upload('logo_file', 'uploads');
        if ($logo) {
            save_setting('logo_url', $logo);
        }

        // AI provider & secret API keys are stored STRICTLY in backend .env (never in DB)
        $provider = strtolower((string) Request::input('ai_provider', 'gemini'));
        if (!in_array($provider, ['gemini', 'openai'], true)) {
            $provider = 'gemini';
        }
        $envUpdates = [
            'AI_PROVIDER' => $provider,
            'GEMINI_MODEL' => trim((string) Request::input('gemini_model', 'gemini-2.5-flash')) ?: 'gemini-2.5-flash',
            'OPENAI_MODEL' => trim((string) Request::input('openai_model', 'gpt-4o-mini')) ?: 'gpt-4o-mini',
        ];

        $gemKey = trim((string) Request::input('gemini_api_key', ''));
        if ($gemKey !== '') {
            $envUpdates['GEMINI_API_KEY'] = $gemKey;
        } elseif (Request::input('clear_gemini_key')) {
            $envUpdates['GEMINI_API_KEY'] = '';
        }

        $oaiKey = trim((string) Request::input('openai_api_key', ''));
        if ($oaiKey !== '') {
            $envUpdates['OPENAI_API_KEY'] = $oaiKey;
        } elseif (Request::input('clear_openai_key')) {
            $envUpdates['OPENAI_API_KEY'] = '';
        }

        try {
            \App\Core\Env::set($envUpdates);
            // Purge any legacy API keys from DB settings table so secrets stay exclusively in .env
            Database::delete('settings', "setting_key IN ('gemini_api_key', 'openai_api_key')");
        } catch (\Throwable $e) {
            flash('error', $e->getMessage());
            Response::redirect('/panel/settings#ai-settings');
        }

        // Immediately verify live connection state after saving AI settings
        if (!AIService::isConfigured()) {
            $envVar = $provider === 'openai' ? 'OPENAI_API_KEY' : 'GEMINI_API_KEY';
            AIService::recordStatus('disconnected', "{$envVar} is not set in .env.");
            flash('success', 'Settings saved. AI status: Disconnected (no API key set in .env).');
        } else {
            try {
                $check = AIService::testConnection();
                flash('success', 'Settings saved & Live AI Connected (' . strtoupper($check['provider']) . ' — ' . $check['model'] . ')!');
            } catch (\Throwable $e) {
                flash('error', 'Settings saved to .env, but Live AI check failed: ' . $e->getMessage());
            }
        }

        Response::redirect('/panel/settings#ai-settings');
    }
}
