<?php

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Database;
use App\Core\Request;
use App\Core\Response;

class VCardController
{
    public function index(): void
    {
        $isAdmin = Auth::isAdmin();
        $uid = (int) Auth::id();
        $cards = $isAdmin
            ? Database::fetchAll('SELECT v.*, u.name AS owner_name FROM vcards v JOIN users u ON u.id = v.user_id ORDER BY v.id DESC')
            : Database::fetchAll('SELECT v.*, u.name AS owner_name FROM vcards v JOIN users u ON u.id = v.user_id WHERE v.user_id = :uid ORDER BY v.id DESC', ['uid' => $uid]);
        Response::view('panel.vcards.index', compact('cards'), 'panel');
    }

    public function store(): void
    {
        $fullName = (string) Request::input('full_name', '');
        if ($fullName === '') {
            flash('error', 'Full name is required.');
            Response::redirect('/panel/vcards');
        }
        $id = Database::insert('vcards', [
            'user_id' => Auth::id(),
            'full_name' => $fullName,
            'slug' => unique_slug('vcards', $fullName),
            'job_title' => (string) Request::input('job_title', ''),
            'company' => (string) Request::input('company', ''),
            'bio' => (string) Request::input('bio', ''),
            'phone' => (string) Request::input('phone', ''),
            'whatsapp' => preg_replace('/\D+/', '', (string) Request::input('phone', '')),
            'email' => (string) Request::input('email', ''),
            'website' => (string) Request::input('website', ''),
            'address' => (string) Request::input('address', ''),
            'theme_color' => (string) Request::input('theme_color', '#0ea5e9'),
            'socials_json' => json_encode([]),
            'views' => 0,
            'created_at' => now(),
        ]);
        flash('success', "Digital V-Card created for {$fullName}.");
        Response::redirect("/panel/vcards/{$id}");
    }

    public function edit(array $params): void
    {
        $id = (int) $params['id'];
        $card = Database::fetch('SELECT * FROM vcards WHERE id = :id LIMIT 1', ['id' => $id]);
        if (!$card || !Auth::canAccessBusiness((int) $card['user_id'])) {
            Response::abort(404, 'V-Card not found.');
        }
        $socials = json_decode_array($card['socials_json']);
        Response::view('panel.vcards.edit', compact('card', 'socials'), 'panel');
    }

    public function update(array $params): void
    {
        $id = (int) $params['id'];
        $card = Database::fetch('SELECT * FROM vcards WHERE id = :id LIMIT 1', ['id' => $id]);
        if (!$card || !Auth::canAccessBusiness((int) $card['user_id'])) {
            Response::abort(403, 'Access denied.');
        }

        $socials = array_filter([
            'instagram' => (string) Request::input('instagram', ''),
            'facebook' => (string) Request::input('facebook', ''),
            'linkedin' => (string) Request::input('linkedin', ''),
            'youtube' => (string) Request::input('youtube', ''),
            'maps' => (string) Request::input('maps', ''),
        ]);

        $data = [
            'full_name' => (string) Request::input('full_name', $card['full_name']),
            'job_title' => (string) Request::input('job_title', ''),
            'company' => (string) Request::input('company', ''),
            'bio' => (string) Request::input('bio', ''),
            'phone' => (string) Request::input('phone', ''),
            'whatsapp' => preg_replace('/\D+/', '', (string) Request::input('whatsapp', '')),
            'email' => (string) Request::input('email', ''),
            'website' => (string) Request::input('website', ''),
            'address' => (string) Request::input('address', ''),
            'theme_color' => (string) Request::input('theme_color', '#0ea5e9'),
            'socials_json' => json_encode($socials),
        ];

        $avatar = handle_upload('avatar_file', 'uploads');
        if ($avatar) {
            $data['avatar_url'] = $avatar;
        }

        Database::update('vcards', $data, 'id = :id', ['id' => $id]);
        flash('success', 'Digital V-Card updated!');
        Response::redirect("/panel/vcards/{$id}");
    }

    public function delete(array $params): void
    {
        $id = (int) $params['id'];
        $card = Database::fetch('SELECT * FROM vcards WHERE id = :id LIMIT 1', ['id' => $id]);
        if (!$card || !Auth::canAccessBusiness((int) $card['user_id'])) {
            Response::abort(403, 'Access denied.');
        }
        Database::delete('vcards', 'id = :id', ['id' => $id]);
        flash('success', 'Digital V-Card deleted.');
        Response::redirect('/panel/vcards');
    }
}
