<?php

namespace App\Core;

class Csrf
{
    public static function token(): string
    {
        if (empty($_SESSION['_csrf_token'])) {
            $_SESSION['_csrf_token'] = bin2hex(random_bytes(32));
        }
        return $_SESSION['_csrf_token'];
    }

    public static function field(): string
    {
        return '<input type="hidden" name="_csrf" value="' . e(self::token()) . '">';
    }

    public static function verify(?string $token = null): bool
    {
        if ($token === null) {
            $token = $_POST['_csrf'] ?? $_SERVER['HTTP_X_CSRF_TOKEN'] ?? null;
            if (!$token) {
                $raw = Request::json();
                $token = $raw['_csrf'] ?? null;
            }
        }
        if (empty($_SESSION['_csrf_token']) || empty($token)) {
            return false;
        }
        return hash_equals($_SESSION['_csrf_token'], (string) $token);
    }

    public static function enforce(bool $asJson = false): void
    {
        if (!self::verify()) {
            if ($asJson) {
                Response::json(['error' => 'Invalid or expired security token (CSRF). Refresh the page and try again.'], 419);
            }
            flash('error', 'Security token expired. Please try again.');
            Response::redirect($_SERVER['HTTP_REFERER'] ?? '/panel');
        }
    }
}
