<?php

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Database;
use App\Core\Request;
use App\Core\Response;

class LoyaltyController
{
    public function index(): void
    {
        $isAdmin = Auth::isAdmin();
        $uid = (int) Auth::id();
        $sql = 'SELECT lp.*, (SELECT COUNT(*) FROM loyalty_customers lc WHERE lc.program_id = lp.id) AS member_count,
                       (SELECT COALESCE(SUM(lc.total_redeemed), 0) FROM loyalty_customers lc WHERE lc.program_id = lp.id) AS redeemed_count
                FROM loyalty_programs lp';
        $programs = $isAdmin
            ? Database::fetchAll($sql . ' ORDER BY lp.id DESC')
            : Database::fetchAll($sql . ' WHERE lp.user_id = :uid ORDER BY lp.id DESC', ['uid' => $uid]);
        Response::view('panel.loyalty.index', compact('programs'), 'panel');
    }

    public function store(): void
    {
        $title = (string) Request::input('title', '');
        $businessName = (string) Request::input('business_name', '');
        $rewardTitle = (string) Request::input('reward_title', '');
        $stampsRequired = max(2, min(20, (int) Request::input('stamps_required', 8)));

        if ($title === '' || $businessName === '' || $rewardTitle === '') {
            flash('error', 'Program title, business name, and reward description are required.');
            Response::redirect('/panel/loyalty');
        }

        $id = Database::insert('loyalty_programs', [
            'user_id' => Auth::id(),
            'title' => $title,
            'slug' => unique_slug('loyalty_programs', $title),
            'business_name' => $businessName,
            'stamps_required' => $stampsRequired,
            'reward_title' => $rewardTitle,
            'accent_color' => (string) Request::input('accent_color', '#6366f1'),
            'terms' => (string) Request::input('terms', 'Collect 1 stamp per qualifying visit. Redeem once card is full.'),
            'status' => 'active',
            'created_at' => now(),
        ]);

        flash('success', "Loyalty program \"{$title}\" created!");
        Response::redirect("/panel/loyalty/{$id}");
    }

    public function show(array $params): void
    {
        $id = (int) $params['id'];
        $program = Database::fetch('SELECT * FROM loyalty_programs WHERE id = :id LIMIT 1', ['id' => $id]);
        if (!$program || !Auth::canAccessBusiness((int) $program['user_id'])) {
            Response::abort(404, 'Loyalty program not found.');
        }
        $customers = Database::fetchAll('SELECT * FROM loyalty_customers WHERE program_id = :pid ORDER BY last_visit_at DESC, id DESC', ['pid' => $id]);
        Response::view('panel.loyalty.show', compact('program', 'customers'), 'panel');
    }

    public function stamp(array $params): void
    {
        $id = (int) $params['id'];
        $program = Database::fetch('SELECT * FROM loyalty_programs WHERE id = :id LIMIT 1', ['id' => $id]);
        if (!$program || !Auth::canAccessBusiness((int) $program['user_id'])) {
            Response::abort(403, 'Access denied.');
        }

        $phone = preg_replace('/\D+/', '', (string) Request::input('phone', ''));
        $name = (string) Request::input('name', '');
        $action = (string) Request::input('action', 'add');

        if (strlen($phone) < 7) {
            flash('error', 'Enter a valid customer phone number.');
            Response::redirect("/panel/loyalty/{$id}");
        }

        $customer = Database::fetch(
            'SELECT * FROM loyalty_customers WHERE program_id = :pid AND phone = :phone LIMIT 1',
            ['pid' => $id, 'phone' => $phone]
        );

        if (!$customer) {
            $cid = Database::insert('loyalty_customers', [
                'program_id' => $id,
                'name' => $name !== '' ? $name : 'Customer ' . substr($phone, -4),
                'phone' => $phone,
                'stamps' => $action === 'add' ? 1 : 0,
                'total_redeemed' => 0,
                'last_visit_at' => now(),
                'created_at' => now(),
            ]);
            flash('success', 'New member added and +1 stamp issued!');
            Response::redirect("/panel/loyalty/{$id}");
        }

        $req = (int) $program['stamps_required'];
        if ($action === 'redeem') {
            if ((int) $customer['stamps'] < $req) {
                flash('error', "Customer needs {$req} stamps to redeem (currently {$customer['stamps']}).");
            } else {
                Database::update('loyalty_customers', [
                    'stamps' => (int) $customer['stamps'] - $req,
                    'total_redeemed' => (int) $customer['total_redeemed'] + 1,
                    'last_visit_at' => now(),
                ], 'id = :id', ['id' => $customer['id']]);
                flash('success', "Reward redeemed for {$customer['name']}!");
            }
        } else {
            Database::update('loyalty_customers', [
                'stamps' => (int) $customer['stamps'] + 1,
                'last_visit_at' => now(),
            ], 'id = :id', ['id' => $customer['id']]);
            flash('success', "+1 stamp issued to {$customer['name']}!");
        }

        Response::redirect("/panel/loyalty/{$id}");
    }

    public function delete(array $params): void
    {
        $id = (int) $params['id'];
        $program = Database::fetch('SELECT * FROM loyalty_programs WHERE id = :id LIMIT 1', ['id' => $id]);
        if (!$program || !Auth::canAccessBusiness((int) $program['user_id'])) {
            Response::abort(403, 'Access denied.');
        }
        Database::delete('loyalty_customers', 'program_id = :id', ['id' => $id]);
        Database::delete('loyalty_programs', 'id = :id', ['id' => $id]);
        flash('success', 'Loyalty program deleted.');
        Response::redirect('/panel/loyalty');
    }
}
