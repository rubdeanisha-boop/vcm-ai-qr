<?php

namespace App\Core;

class Env
{
    private static array $vars = [];
    private static bool $loaded = false;
    private static string $filePath = '';

    public static function load(string $path): void
    {
        self::$filePath = $path;
        if (self::$loaded) {
            return;
        }
        self::$loaded = true;

        if (!is_file($path)) {
            return;
        }

        $lines = file($path, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
        if (!$lines) {
            return;
        }

        foreach ($lines as $line) {
            $trimmed = trim($line);
            if ($trimmed === '' || str_starts_with($trimmed, '#')) {
                continue;
            }
            $pos = strpos($trimmed, '=');
            if ($pos === false) {
                continue;
            }
            $key = trim(substr($trimmed, 0, $pos));
            $value = trim(substr($trimmed, $pos + 1));
            if (
                (str_starts_with($value, '"') && str_ends_with($value, '"')) ||
                (str_starts_with($value, "'") && str_ends_with($value, "'"))
            ) {
                $value = substr($value, 1, -1);
            }
            self::$vars[$key] = $value;
            if (!array_key_exists($key, $_ENV)) {
                $_ENV[$key] = $value;
            }
        }
    }

    public static function get(string $key, mixed $default = null): mixed
    {
        if (array_key_exists($key, self::$vars)) {
            return self::$vars[$key];
        }
        $val = getenv($key);
        return $val !== false ? $val : $default;
    }

    public static function bool(string $key, bool $default = false): bool
    {
        $val = strtolower((string) self::get($key, $default ? 'true' : 'false'));
        return in_array($val, ['1', 'true', 'yes', 'on'], true);
    }

    /**
     * Safely updates or appends key-value pairs in the backend .env file.
     *
     * @throws \RuntimeException
     */
    public static function set(array $updates): void
    {
        $path = self::$filePath !== '' ? self::$filePath : BASE_PATH . '/.env';
        if (!is_file($path)) {
            $example = BASE_PATH . '/.env.example';
            $raw = is_file($example) ? (string) file_get_contents($example) : '';
        } else {
            $raw = (string) file_get_contents($path);
        }

        $lines = preg_split('/\r\n|\r|\n/', $raw) ?: [];
        $remaining = $updates;

        foreach ($lines as $idx => $line) {
            $trimmed = trim($line);
            if ($trimmed === '' || str_starts_with($trimmed, '#') || !str_contains($trimmed, '=')) {
                continue;
            }
            $eqPos = strpos($trimmed, '=');
            $k = trim(substr($trimmed, 0, $eqPos));
            if (array_key_exists($k, $remaining)) {
                $lines[$idx] = $k . '=' . self::formatValue((string) $remaining[$k]);
                unset($remaining[$k]);
            }
        }

        foreach ($remaining as $k => $v) {
            $lines[] = $k . '=' . self::formatValue((string) $v);
        }

        $content = implode("\n", $lines);
        if (!str_ends_with($content, "\n")) {
            $content .= "\n";
        }

        if (@file_put_contents($path, $content, LOCK_EX) === false) {
            throw new \RuntimeException('Failed to write backend .env file. Check file permissions.');
        }

        foreach ($updates as $k => $v) {
            $strVal = (string) $v;
            self::$vars[$k] = $strVal;
            $_ENV[$k] = $strVal;
            putenv("{$k}={$strVal}");
        }
    }

    private static function formatValue(string $value): string
    {
        $value = str_replace(["\r", "\n"], '', $value);
        if ($value === '') {
            return '';
        }
        if (preg_match('/[\s#"\'=]/', $value)) {
            return '"' . str_replace(['\\', '"'], ['\\\\', '\\"'], $value) . '"';
        }
        return $value;
    }
}
