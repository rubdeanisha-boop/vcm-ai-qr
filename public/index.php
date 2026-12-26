<?php

declare(strict_types=1);

define('BASE_PATH', dirname(__DIR__));

// Simple PSR-4-style autoloader for App\*
spl_autoload_register(function (string $class): void {
    $prefix = 'App\\';
    if (!str_starts_with($class, $prefix)) {
        return;
    }
    $relative = substr($class, strlen($prefix));
    $file = BASE_PATH . '/app/' . str_replace('\\', '/', $relative) . '.php';
    if (is_file($file)) {
        require $file;
    }
});

require BASE_PATH . '/app/Core/Helpers.php';

use App\Core\Env;
use App\Core\Router;
use App\Core\Schema;
use App\Controllers\AgencyController;
use App\Controllers\ApiController;
use App\Controllers\AuthController;
use App\Controllers\DashboardController;
use App\Controllers\HomeController;
use App\Controllers\LoyaltyController;
use App\Controllers\MenuController;
use App\Controllers\PublicPageController;
use App\Controllers\QrInventoryController;
use App\Controllers\ReviewController;
use App\Controllers\VCardController;
use App\Controllers\WebsiteController;

Env::load(BASE_PATH . '/.env');

if (Env::bool('APP_DEBUG', false)) {
    error_reporting(E_ALL);
    ini_set('display_errors', '1');
} else {
    error_reporting(0);
    ini_set('display_errors', '0');
}

date_default_timezone_set('Asia/Kolkata');

if (session_status() === PHP_SESSION_NONE) {
    session_name('vcm_ai_qr_session');
    session_set_cookie_params([
        'lifetime' => 86400 * 7,
        'path' => '/',
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    session_start();
}

// Auto-create tables & seed demo data on first run
Schema::migrateAndSeed();

$router = new Router();

// Public marketing pages
$router->get('/', [HomeController::class, 'index']);
$router->get('/forgot-password', [HomeController::class, 'resetPassword']);

// Auth (/panel matches vibecreatemedia.in/panel)
$router->get('/panel', [AuthController::class, 'showLogin'], ['guest']);
$router->post('/panel/login', [AuthController::class, 'login'], ['csrf']);
$router->get('/panel/register', [AuthController::class, 'showRegister'], ['guest']);
$router->post('/panel/register', [AuthController::class, 'register'], ['csrf']);
$router->post('/panel/logout', [AuthController::class, 'logout'], ['auth', 'csrf']);

// Dashboard
$router->get('/panel/dashboard', [DashboardController::class, 'index'], ['auth']);

// Agency Admin (white-label, clients, plans, AI settings)
$router->get('/panel/clients', [AgencyController::class, 'clients'], ['admin']);
$router->post('/panel/clients', [AgencyController::class, 'storeClient'], ['admin', 'csrf']);
$router->post('/panel/clients/{id}/toggle', [AgencyController::class, 'toggleClient'], ['admin', 'csrf']);
$router->get('/panel/settings', [AgencyController::class, 'settings'], ['admin']);
$router->post('/panel/settings', [AgencyController::class, 'saveSettings'], ['admin', 'csrf']);

// Module 1: AI Reviews & QR Reputation
$router->get('/panel/reviews', [ReviewController::class, 'index'], ['auth']);
$router->post('/panel/reviews', [ReviewController::class, 'store'], ['auth', 'csrf']);
$router->get('/panel/reviews/{id}', [ReviewController::class, 'show'], ['auth']);
$router->post('/panel/reviews/{id}', [ReviewController::class, 'update'], ['auth', 'csrf']);
$router->post('/panel/reviews/{id}/delete', [ReviewController::class, 'delete'], ['auth', 'csrf']);

// Module 2: Master Templates Gallery (read-only blueprints) & My Websites (editable copies)
$router->get('/panel/websites', [WebsiteController::class, 'index'], ['auth']);
$router->post('/panel/websites', [WebsiteController::class, 'store'], ['auth', 'csrf']);
$router->get('/panel/websites/templates', [WebsiteController::class, 'templates'], ['auth']);
$router->post('/panel/websites/templates/{key}/use', [WebsiteController::class, 'useTemplate'], ['auth', 'csrf']);
$router->get('/template-preview/{key}', [WebsiteController::class, 'previewTemplate']);
$router->get('/template-preview/{key}/{page}', [WebsiteController::class, 'previewTemplate']);
$router->get('/panel/websites/{id}', [WebsiteController::class, 'edit'], ['auth']);
$router->post('/panel/websites/{id}', [WebsiteController::class, 'update'], ['auth', 'csrf']);
$router->post('/panel/websites/{id}/delete', [WebsiteController::class, 'delete'], ['auth', 'csrf']);

// Module 3: Digital V-Card & NFC
$router->get('/panel/vcards', [VCardController::class, 'index'], ['auth']);
$router->post('/panel/vcards', [VCardController::class, 'store'], ['auth', 'csrf']);
$router->get('/panel/vcards/{id}', [VCardController::class, 'edit'], ['auth']);
$router->post('/panel/vcards/{id}', [VCardController::class, 'update'], ['auth', 'csrf']);
$router->post('/panel/vcards/{id}/delete', [VCardController::class, 'delete'], ['auth', 'csrf']);

// Dynamic QR Studio — 50-Slot Inventory (Super Admin / Agency Admin)
$router->get('/panel/qr-inventory', [QrInventoryController::class, 'index'], ['admin']);
$router->get('/panel/qr-inventory/history', [QrInventoryController::class, 'history'], ['admin']);
$router->post('/panel/qr-inventory/bulk-upload', [QrInventoryController::class, 'uploadBulk'], ['admin', 'csrf']);
$router->post('/panel/qr-inventory/{id}/upload', [QrInventoryController::class, 'uploadSingle'], ['admin', 'csrf']);
$router->post('/panel/qr-inventory/{id}/assign', [QrInventoryController::class, 'assign'], ['admin', 'csrf']);
$router->post('/panel/qr-inventory/{id}/unassign', [QrInventoryController::class, 'unassign'], ['admin', 'csrf']);
$router->post('/panel/qr-inventory/{id}/toggle', [QrInventoryController::class, 'toggleStatus'], ['admin', 'csrf']);

// Permanent Dynamic QR Redirect & Secure Stored QR Image Route
$router->get('/q/{code}', [QrInventoryController::class, 'redirectDynamic']);
$router->get('/qr-image/{code}', [QrInventoryController::class, 'serveImage'], ['admin']);

// Customer-facing QR Public Pages
$router->get('/r/{slug}', [PublicPageController::class, 'review']);
$router->get('/s/{slug}', [PublicPageController::class, 'website']);
$router->get('/s/{slug}/{page}', [PublicPageController::class, 'website']);
$router->get('/c/{slug}', [PublicPageController::class, 'vcard']);
$router->get('/c/{slug}/download', [PublicPageController::class, 'vcardDownload']);

// JSON API Endpoints
$router->post('/api/ai/test', [ApiController::class, 'testAi'], ['admin', 'csrf']);
$router->post('/api/ai/reviews', [ApiController::class, 'generateReviews']);
$router->post('/api/review-flow/rate', [ApiController::class, 'rateReviewFlow']);
$router->post('/api/review-flow/generate', [ApiController::class, 'generateReviews']);
$router->post('/api/review-flow/event', [ApiController::class, 'trackReviewFlowEvent']);
$router->post('/api/ai/website-copy', [ApiController::class, 'generateWebsiteCopy'], ['auth', 'csrf']);
$router->post('/api/reviews/click', [ApiController::class, 'trackReviewClick']);

$router->dispatch();
