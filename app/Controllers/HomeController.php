<?php

namespace App\Controllers;

use App\Core\Database;
use App\Core\Response;

class HomeController
{
    public function index(): void
    {
        $plans = Database::fetchAll('SELECT * FROM plans ORDER BY price_monthly ASC');
        $stats = [
            'businesses' => (int) Database::scalar('SELECT COUNT(*) FROM businesses'),
            'scans' => (int) Database::scalar('SELECT COALESCE(SUM(total_scans), 0) FROM businesses'),
            'websites' => (int) Database::scalar('SELECT COUNT(*) FROM websites'),
            'menus' => (int) Database::scalar('SELECT COUNT(*) FROM menus'),
        ];
        Response::view('public.home', compact('plans', 'stats'), 'public');
    }

    public function resetPassword(): void
    {
        Response::view('public.reset-password', [], 'auth');
    }
}
