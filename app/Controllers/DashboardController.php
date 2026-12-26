<?php

namespace App\Controllers;

use App\Core\AIService;
use App\Core\Auth;
use App\Core\Database;
use App\Core\Response;

class DashboardController
{
    public function index(): void
    {
        $user = Auth::user();
        $isAdmin = Auth::isAdmin();
        $uid = (int) $user['id'];

        $where = $isAdmin ? '1=1' : 'user_id = :uid';
        $params = $isAdmin ? [] : ['uid' => $uid];

        $totalBusinesses = (int) Database::scalar("SELECT COUNT(*) FROM businesses WHERE {$where}", $params);
        $totalScans = (int) Database::scalar("SELECT COALESCE(SUM(total_scans), 0) FROM businesses WHERE {$where}", $params);
        $positiveClicks = (int) Database::scalar("SELECT COALESCE(SUM(positive_clicks), 0) FROM businesses WHERE {$where}", $params);
        $totalWebsites = (int) Database::scalar("SELECT COUNT(*) FROM websites WHERE {$where}", $params);
        $totalMenus = (int) Database::scalar("SELECT COUNT(*) FROM menus WHERE {$where}", $params);
        $totalVCards = (int) Database::scalar("SELECT COUNT(*) FROM vcards WHERE {$where}", $params);
        $totalLoyalty = (int) Database::scalar("SELECT COUNT(*) FROM loyalty_programs WHERE {$where}", $params);
        $totalClients = $isAdmin ? (int) Database::scalar("SELECT COUNT(*) FROM users WHERE role = 'business_user'") : 0;

        if ($isAdmin) {
            $newFeedback = (int) Database::scalar("SELECT COUNT(*) FROM private_feedback WHERE status = 'new'");
            $recentFeedback = Database::fetchAll(
                'SELECT pf.*, b.name AS business_name FROM private_feedback pf JOIN businesses b ON b.id = pf.business_id ORDER BY pf.id DESC LIMIT 5'
            );
            $recentOrders = Database::fetchAll(
                'SELECT mo.*, m.restaurant_name, m.currency FROM menu_orders mo JOIN menus m ON m.id = mo.menu_id ORDER BY mo.id DESC LIMIT 5'
            );
            $topBusinesses = Database::fetchAll('SELECT * FROM businesses ORDER BY total_scans DESC LIMIT 5');
            $scanRows = Database::fetchAll(
                "SELECT SUBSTR(created_at, 1, 10) AS day, COUNT(*) AS cnt,
                        SUM(CASE WHEN action = 'google_redirect' THEN 1 ELSE 0 END) AS positive
                 FROM qr_scans GROUP BY SUBSTR(created_at, 1, 10) ORDER BY day ASC"
            );
        } else {
            $newFeedback = (int) Database::scalar(
                "SELECT COUNT(*) FROM private_feedback pf JOIN businesses b ON b.id = pf.business_id WHERE b.user_id = :uid AND pf.status = 'new'",
                ['uid' => $uid]
            );
            $recentFeedback = Database::fetchAll(
                'SELECT pf.*, b.name AS business_name FROM private_feedback pf JOIN businesses b ON b.id = pf.business_id WHERE b.user_id = :uid ORDER BY pf.id DESC LIMIT 5',
                ['uid' => $uid]
            );
            $recentOrders = Database::fetchAll(
                'SELECT mo.*, m.restaurant_name, m.currency FROM menu_orders mo JOIN menus m ON m.id = mo.menu_id WHERE m.user_id = :uid ORDER BY mo.id DESC LIMIT 5',
                ['uid' => $uid]
            );
            $topBusinesses = Database::fetchAll('SELECT * FROM businesses WHERE user_id = :uid ORDER BY total_scans DESC LIMIT 5', ['uid' => $uid]);
            $scanRows = Database::fetchAll(
                "SELECT SUBSTR(qs.created_at, 1, 10) AS day, COUNT(*) AS cnt,
                        SUM(CASE WHEN qs.action = 'google_redirect' THEN 1 ELSE 0 END) AS positive
                 FROM qr_scans qs JOIN businesses b ON b.id = qs.business_id
                 WHERE b.user_id = :uid GROUP BY SUBSTR(qs.created_at, 1, 10) ORDER BY day ASC",
                ['uid' => $uid]
            );
        }

        // Build 7-day chart arrays
        $chartLabels = [];
        $chartTotal = [];
        $chartPositive = [];
        $map = [];
        foreach ($scanRows as $r) {
            $map[$r['day']] = $r;
        }
        for ($d = 6; $d >= 0; $d--) {
            $key = date('Y-m-d', strtotime("-{$d} days"));
            $chartLabels[] = date('M j', strtotime($key));
            $chartTotal[] = (int) ($map[$key]['cnt'] ?? 0);
            $chartPositive[] = (int) ($map[$key]['positive'] ?? 0);
        }

        $rfWhere = $isAdmin ? '1=1' : 'user_id = :uid';
        $flowAnalytics = [
            'ai_generations' => (int) Database::scalar("SELECT COUNT(*) FROM review_flows WHERE {$rfWhere} AND ai_generated = 1", $params),
            'selections' => (int) Database::scalar("SELECT COUNT(*) FROM review_flows WHERE {$rfWhere} AND selected_index IS NOT NULL", $params),
            'copy_clicks' => (int) Database::scalar("SELECT COALESCE(SUM(copied_count), 0) FROM review_flows WHERE {$rfWhere}", $params),
            'google_clicks' => (int) Database::scalar("SELECT COUNT(*) FROM review_flows WHERE {$rfWhere} AND google_clicked = 1", $params),
            'completed' => (int) Database::scalar("SELECT COUNT(*) FROM review_flows WHERE {$rfWhere} AND status = 'completed'", $params),
        ];
        $ratingBreakdown = [5 => 0, 4 => 0, 3 => 0, 2 => 0, 1 => 0];
        $rbSql = $isAdmin
            ? 'SELECT rating, COUNT(*) AS cnt FROM qr_scans WHERE rating IS NOT NULL GROUP BY rating'
            : 'SELECT qs.rating, COUNT(*) AS cnt FROM qr_scans qs JOIN businesses b ON b.id = qs.business_id WHERE b.user_id = :uid AND qs.rating IS NOT NULL GROUP BY qs.rating';
        foreach (Database::fetchAll($rbSql, $params) as $r) {
            $rt = (int) $r['rating'];
            if (isset($ratingBreakdown[$rt])) {
                $ratingBreakdown[$rt] = (int) $r['cnt'];
            }
        }

        $aiConfigured = AIService::isConfigured();
        $aiConfig = AIService::config();
        $aiStatus = AIService::connectionStatus();

        Response::view('panel.dashboard', compact(
            'user', 'isAdmin', 'totalBusinesses', 'totalScans', 'positiveClicks',
            'totalWebsites', 'totalMenus', 'totalVCards', 'totalLoyalty', 'totalClients',
            'newFeedback', 'recentFeedback', 'recentOrders', 'topBusinesses',
            'chartLabels', 'chartTotal', 'chartPositive', 'aiConfigured', 'aiConfig', 'aiStatus',
            'flowAnalytics', 'ratingBreakdown'
        ), 'panel');
    }
}
