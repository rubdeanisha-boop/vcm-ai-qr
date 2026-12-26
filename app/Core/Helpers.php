<?php

use App\Core\Database;
use App\Core\Env;

function e(mixed $value): string
{
    return htmlspecialchars((string) ($value ?? ''), ENT_QUOTES, 'UTF-8');
}

function now(): string
{
    return date('Y-m-d H:i:s');
}

function base_url(string $path = ''): string
{
    $scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
    $host = $_SERVER['HTTP_HOST'] ?? '';
    if ($host !== '') {
        $base = $scheme . '://' . $host;
    } else {
        $base = rtrim((string) Env::get('APP_URL', 'http://localhost:8000'), '/');
    }
    return $base . ($path !== '' ? '/' . ltrim($path, '/') : '');
}

function slugify(string $text): string
{
    $text = strtolower(trim($text));
    $text = preg_replace('/[^a-z0-9]+/', '-', $text) ?? '';
    $text = trim($text, '-');
    return $text !== '' ? $text : 'item-' . substr(bin2hex(random_bytes(3)), 0, 6);
}

function unique_slug(string $table, string $text, ?int $ignoreId = null): string
{
    $base = slugify($text);
    $slug = $base;
    $i = 1;
    while (true) {
        if ($ignoreId !== null) {
            $exists = Database::scalar("SELECT id FROM {$table} WHERE slug = :slug AND id != :id LIMIT 1", ['slug' => $slug, 'id' => $ignoreId]);
        } else {
            $exists = Database::scalar("SELECT id FROM {$table} WHERE slug = :slug LIMIT 1", ['slug' => $slug]);
        }
        if (!$exists) {
            return $slug;
        }
        $i++;
        $slug = $base . '-' . $i;
    }
}

function flash(string $key, ?string $message = null): ?string
{
    if ($message !== null) {
        $_SESSION['_flash'][$key] = $message;
        return null;
    }
    if (isset($_SESSION['_flash'][$key])) {
        $msg = $_SESSION['_flash'][$key];
        unset($_SESSION['_flash'][$key]);
        return $msg;
    }
    return null;
}

function old(string $key, mixed $default = ''): mixed
{
    return $_POST[$key] ?? $default;
}

function setting(string $key, mixed $default = null): mixed
{
    static $cache = null;
    if ($cache === null) {
        try {
            $rows = Database::fetchAll('SELECT setting_key, setting_value FROM settings');
            $cache = [];
            foreach ($rows as $row) {
                $cache[$row['setting_key']] = $row['setting_value'];
            }
        } catch (\Throwable $e) {
            $cache = [];
        }
    }
    return array_key_exists($key, $cache) && $cache[$key] !== null && $cache[$key] !== ''
        ? $cache[$key]
        : $default;
}

function save_setting(string $key, string $value): void
{
    $exists = Database::scalar('SELECT id FROM settings WHERE setting_key = :k LIMIT 1', ['k' => $key]);
    if ($exists) {
        Database::update('settings', ['setting_value' => $value, 'updated_at' => now()], 'setting_key = :k', ['k' => $key]);
    } else {
        Database::insert('settings', ['setting_key' => $key, 'setting_value' => $value, 'updated_at' => now()]);
    }
}

function branding(): array
{
    return [
        'agency_name' => setting('agency_name', Env::get('APP_NAME', 'Vibe Create Media')),
        'tagline' => setting('agency_tagline', Env::get('APP_TAGLINE', 'The ultimate platform to build, manage, and scale your workspace seamlessly.')),
        'primary_color' => setting('primary_color', '#d4af37'),
        'secondary_color' => setting('secondary_color', '#9a7014'),
        'support_email' => setting('support_email', 'vibecreatemedia@gmail.com'),
        'support_phone' => setting('support_phone', '+91 98765 43210'),
        'logo_url' => setting('logo_url', ''),
        'custom_domain' => setting('custom_domain', 'vibecreatemedia.in'),
        'footer_text' => setting('footer_text', '© ' . date('Y') . ' Vibe Create Media. All rights reserved.'),
    ];
}

function active_nav(string $prefix): string
{
    $path = \App\Core\Request::path();
    if ($prefix === '/panel/dashboard') {
        return $path === '/panel/dashboard' ? 'bg-white/10 text-white border-white/15' : 'text-zinc-400 hover:text-white hover:bg-white/5 border-transparent';
    }
    return str_starts_with($path, $prefix)
        ? 'bg-white/10 text-white border-white/15'
        : 'text-zinc-400 hover:text-white hover:bg-white/5 border-transparent';
}

function money_inr(float|int|string $amount): string
{
    return '₹' . number_format((float) $amount, 0);
}

function time_ago(string $datetime): string
{
    $ts = strtotime($datetime);
    if (!$ts) {
        return $datetime;
    }
    $diff = time() - $ts;
    if ($diff < 60) return 'just now';
    if ($diff < 3600) return floor($diff / 60) . 'm ago';
    if ($diff < 86400) return floor($diff / 3600) . 'h ago';
    if ($diff < 604800) return floor($diff / 86400) . 'd ago';
    return date('M j, Y', $ts);
}

function hex_to_rgb_string(string $hex): string
{
    $hex = ltrim($hex, '#');
    if (strlen($hex) === 3) {
        $hex = $hex[0] . $hex[0] . $hex[1] . $hex[1] . $hex[2] . $hex[2];
    }
    if (strlen($hex) !== 6) {
        return '14, 165, 233';
    }
    return hexdec(substr($hex, 0, 2)) . ', ' . hexdec(substr($hex, 2, 2)) . ', ' . hexdec(substr($hex, 4, 2));
}

function handle_upload(string $fieldName, string $subdir = 'uploads'): ?string
{
    if (!isset($_FILES[$fieldName]) || $_FILES[$fieldName]['error'] !== UPLOAD_ERR_OK) {
        return null;
    }
    $file = $_FILES[$fieldName];
    if ($file['size'] > 3 * 1024 * 1024) {
        return null;
    }
    $allowed = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp', 'image/gif' => 'gif'];
    $finfo = new \finfo(FILEINFO_MIME_TYPE);
    $mime = $finfo->file($file['tmp_name']);
    if (!isset($allowed[$mime])) {
        return null;
    }
    $ext = $allowed[$mime];
    $dir = BASE_PATH . '/public/' . trim($subdir, '/');
    if (!is_dir($dir)) {
        mkdir($dir, 0775, true);
    }
    $filename = bin2hex(random_bytes(8)) . '.' . $ext;
    $dest = $dir . '/' . $filename;
    if (!move_uploaded_file($file['tmp_name'], $dest)) {
        return null;
    }
    return '/' . trim($subdir, '/') . '/' . $filename;
}

function json_decode_array(?string $json, array $default = []): array
{
    if (!$json) {
        return $default;
    }
    $data = json_decode($json, true);
    return is_array($data) ? $data : $default;
}

function render_qr_url(string $data, int $size = 300): string
{
    return 'https://api.qrserver.com/v1/create-qr-code/?size=' . $size . 'x' . $size . '&margin=10&data=' . urlencode($data);
}
