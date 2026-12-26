<?php

namespace App\Core;

class Auth
{
    private static ?array $userCache = null;

    public static function attempt(string $email, string $password): bool
    {
        $user = Database::fetch('SELECT * FROM users WHERE LOWER(email) = LOWER(:email) LIMIT 1', ['email' => trim($email)]);
        if (!$user || !password_verify($password, $user['password_hash'])) {
            return false;
        }
        if (($user['status'] ?? 'active') !== 'active') {
            return false;
        }

        session_regenerate_id(true);
        $_SESSION['user_id'] = (int) $user['id'];
        self::$userCache = $user;
        Database::update('users', ['last_login_at' => now()], 'id = :id', ['id' => $user['id']]);
        return true;
    }

    public static function loginById(int $userId): void
    {
        session_regenerate_id(true);
        $_SESSION['user_id'] = $userId;
        self::$userCache = null;
    }

    public static function logout(): void
    {
        $_SESSION = [];
        self::$userCache = null;
        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000, $params['path'], $params['domain'], $params['secure'], $params['httponly']);
        }
        session_destroy();
    }

    public static function id(): ?int
    {
        return isset($_SESSION['user_id']) ? (int) $_SESSION['user_id'] : null;
    }

    public static function check(): bool
    {
        return self::user() !== null;
    }

    public static function user(): ?array
    {
        $id = self::id();
        if (!$id) {
            return null;
        }
        if (self::$userCache !== null && (int) self::$userCache['id'] === $id) {
            return self::$userCache;
        }
        $user = Database::fetch('SELECT * FROM users WHERE id = :id LIMIT 1', ['id' => $id]);
        if (!$user) {
            unset($_SESSION['user_id']);
            return null;
        }
        self::$userCache = $user;
        return $user;
    }

    public static function isAdmin(): bool
    {
        $u = self::user();
        return $u && in_array($u['role'], ['super_admin', 'agency_admin'], true);
    }

    public static function canAccessBusiness(?int $businessUserId): bool
    {
        $u = self::user();
        if (!$u) {
            return false;
        }
        if (self::isAdmin()) {
            return true;
        }
        return (int) $u['id'] === (int) $businessUserId;
    }
}
