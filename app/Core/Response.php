<?php

namespace App\Core;

class Response
{
    public static function view(string $template, array $data = [], ?string $layout = null): void
    {
        $__layout = $layout;
        $data['branding'] = $data['branding'] ?? branding();
        $data['authUser'] = $data['authUser'] ?? Auth::user();
        extract($data, EXTR_SKIP);

        $viewFile = BASE_PATH . '/app/Views/' . str_replace('.', '/', $template) . '.php';
        if (!is_file($viewFile)) {
            http_response_code(500);
            echo 'View not found: ' . htmlspecialchars($template);
            exit;
        }

        ob_start();
        require $viewFile;
        $content = ob_get_clean();

        if ($__layout !== null) {
            $layoutFile = BASE_PATH . '/app/Views/layouts/' . $__layout . '.php';
            if (!is_file($layoutFile)) {
                http_response_code(500);
                echo 'Layout not found: ' . htmlspecialchars($__layout);
                exit;
            }
            require $layoutFile;
        } else {
            echo $content;
        }
        exit;
    }

    public static function json(array $payload, int $status = 200): void
    {
        http_response_code($status);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        exit;
    }

    public static function redirect(string $url, int $status = 302): void
    {
        header('Location: ' . $url, true, $status);
        exit;
    }

    public static function abort(int $status = 404, string $message = 'Page Not Found'): void
    {
        http_response_code($status);
        $b = branding();
        echo '<!DOCTYPE html><html lang="en" class="dark"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">'
            . '<title>' . $status . ' — ' . e($b['agency_name']) . '</title>'
            . '<script src="https://cdn.tailwindcss.com"></script></head>'
            . '<body class="min-h-screen bg-[#05050a] text-zinc-100 flex items-center justify-center p-6">'
            . '<div class="max-w-md w-full text-center bg-white/5 border border-white/10 backdrop-blur-xl rounded-3xl p-10">'
            . '<div class="text-6xl font-black bg-gradient-to-r from-sky-400 to-indigo-400 bg-clip-text text-transparent mb-4">' . $status . '</div>'
            . '<p class="text-lg text-zinc-300 mb-6">' . e($message) . '</p>'
            . '<a href="/" class="inline-flex items-center px-6 py-2.5 rounded-xl bg-gradient-to-r from-sky-500 to-indigo-600 text-white font-semibold hover:opacity-90 transition">Back Home</a>'
            . '</div></body></html>';
        exit;
    }
}
