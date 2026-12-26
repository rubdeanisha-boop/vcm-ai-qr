<?php

namespace App\Controllers;

use App\Core\AIService;
use App\Core\Auth;
use App\Core\Database;
use App\Core\Request;
use App\Core\Response;

class MenuController
{
    public function index(): void
    {
        $isAdmin = Auth::isAdmin();
        $uid = (int) Auth::id();
        $sql = "SELECT m.*,
                       (SELECT COUNT(*) FROM menu_items mi WHERE mi.menu_id = m.id) AS item_count,
                       (SELECT COUNT(*) FROM menu_orders mo WHERE mo.menu_id = m.id AND mo.status IN ('pending','preparing')) AS open_orders
                FROM menus m";
        $menus = $isAdmin
            ? Database::fetchAll($sql . ' ORDER BY m.id DESC')
            : Database::fetchAll($sql . ' WHERE m.user_id = :uid ORDER BY m.id DESC', ['uid' => $uid]);
        Response::view('panel.menus.index', compact('menus'), 'panel');
    }

    public function store(): void
    {
        $name = (string) Request::input('restaurant_name', '');
        if ($name === '') {
            flash('error', 'Restaurant name is required.');
            Response::redirect('/panel/menus');
        }
        $id = Database::insert('menus', [
            'user_id' => Auth::id(),
            'restaurant_name' => $name,
            'slug' => unique_slug('menus', $name . '-menu'),
            'tagline' => (string) Request::input('tagline', 'Scan • Browse • Order straight to your table'),
            'accent_color' => (string) Request::input('accent_color', '#f97316'),
            'currency' => (string) Request::input('currency', '₹'),
            'phone' => (string) Request::input('phone', ''),
            'views' => 0,
            'status' => 'active',
            'created_at' => now(),
        ]);
        Database::insert('menu_categories', ['menu_id' => $id, 'name' => 'Starters', 'sort_order' => 1]);
        Database::insert('menu_categories', ['menu_id' => $id, 'name' => 'Main Course', 'sort_order' => 2]);
        flash('success', "Digital QR Menu created for {$name}.");
        Response::redirect("/panel/menus/{$id}");
    }

    public function edit(array $params): void
    {
        $id = (int) $params['id'];
        $menu = Database::fetch('SELECT * FROM menus WHERE id = :id LIMIT 1', ['id' => $id]);
        if (!$menu || !Auth::canAccessBusiness((int) $menu['user_id'])) {
            Response::abort(404, 'Menu not found.');
        }
        $categories = Database::fetchAll('SELECT * FROM menu_categories WHERE menu_id = :mid ORDER BY sort_order ASC, id ASC', ['mid' => $id]);
        $items = Database::fetchAll(
            'SELECT mi.*, mc.name AS category_name FROM menu_items mi JOIN menu_categories mc ON mc.id = mi.category_id WHERE mi.menu_id = :mid ORDER BY mc.sort_order ASC, mi.id DESC',
            ['mid' => $id]
        );
        $aiConfigured = AIService::isConfigured();
        Response::view('panel.menus.edit', compact('menu', 'categories', 'items', 'aiConfigured'), 'panel');
    }

    public function storeCategory(array $params): void
    {
        $menuId = (int) $params['id'];
        $menu = Database::fetch('SELECT * FROM menus WHERE id = :id LIMIT 1', ['id' => $menuId]);
        if (!$menu || !Auth::canAccessBusiness((int) $menu['user_id'])) {
            Response::abort(403, 'Access denied.');
        }
        $name = (string) Request::input('name', '');
        if ($name !== '') {
            $maxOrder = (int) Database::scalar('SELECT COALESCE(MAX(sort_order), 0) FROM menu_categories WHERE menu_id = :mid', ['mid' => $menuId]);
            Database::insert('menu_categories', ['menu_id' => $menuId, 'name' => $name, 'sort_order' => $maxOrder + 1]);
            flash('success', "Category \"{$name}\" added.");
        }
        Response::redirect("/panel/menus/{$menuId}");
    }

    public function storeItem(array $params): void
    {
        $menuId = (int) $params['id'];
        $menu = Database::fetch('SELECT * FROM menus WHERE id = :id LIMIT 1', ['id' => $menuId]);
        if (!$menu || !Auth::canAccessBusiness((int) $menu['user_id'])) {
            Response::abort(403, 'Access denied.');
        }
        $name = (string) Request::input('name', '');
        $catId = (int) Request::input('category_id', 0);
        $price = (float) Request::input('price', 0);
        if ($name === '' || $catId <= 0) {
            flash('error', 'Dish name and category are required.');
            Response::redirect("/panel/menus/{$menuId}");
        }
        $image = handle_upload('image_file', 'uploads');
        Database::insert('menu_items', [
            'menu_id' => $menuId,
            'category_id' => $catId,
            'name' => $name,
            'description' => (string) Request::input('description', ''),
            'price' => $price,
            'is_veg' => Request::input('is_veg', '1') === '1' ? 1 : 0,
            'is_available' => 1,
            'is_featured' => Request::input('is_featured') ? 1 : 0,
            'image_url' => $image ?: '',
            'created_at' => now(),
        ]);
        flash('success', "Dish \"{$name}\" added to menu.");
        Response::redirect("/panel/menus/{$menuId}");
    }

    public function deleteItem(array $params): void
    {
        $menuId = (int) $params['id'];
        $itemId = (int) $params['itemId'];
        $menu = Database::fetch('SELECT * FROM menus WHERE id = :id LIMIT 1', ['id' => $menuId]);
        if (!$menu || !Auth::canAccessBusiness((int) $menu['user_id'])) {
            Response::abort(403, 'Access denied.');
        }
        Database::delete('menu_items', 'id = :iid AND menu_id = :mid', ['iid' => $itemId, 'mid' => $menuId]);
        flash('success', 'Item removed.');
        Response::redirect("/panel/menus/{$menuId}");
    }

    public function orders(): void
    {
        $isAdmin = Auth::isAdmin();
        $uid = (int) Auth::id();
        $sql = 'SELECT mo.*, m.restaurant_name, m.currency FROM menu_orders mo JOIN menus m ON m.id = mo.menu_id';
        $orders = $isAdmin
            ? Database::fetchAll($sql . ' ORDER BY mo.id DESC LIMIT 50')
            : Database::fetchAll($sql . ' WHERE m.user_id = :uid ORDER BY mo.id DESC LIMIT 50', ['uid' => $uid]);
        Response::view('panel.menus.orders', compact('orders'), 'panel');
    }

    public function updateOrderStatus(array $params): void
    {
        $id = (int) $params['id'];
        $order = Database::fetch(
            'SELECT mo.*, m.user_id FROM menu_orders mo JOIN menus m ON m.id = mo.menu_id WHERE mo.id = :id LIMIT 1',
            ['id' => $id]
        );
        if (!$order || !Auth::canAccessBusiness((int) $order['user_id'])) {
            Response::abort(403, 'Access denied.');
        }
        $status = (string) Request::input('status', 'served');
        if (!in_array($status, ['pending', 'preparing', 'served', 'cancelled'], true)) {
            $status = 'served';
        }
        Database::update('menu_orders', ['status' => $status], 'id = :id', ['id' => $id]);
        flash('success', "Order #{$id} marked as {$status}.");
        Response::redirect('/panel/menus/orders');
    }

    public function delete(array $params): void
    {
        $id = (int) $params['id'];
        $menu = Database::fetch('SELECT * FROM menus WHERE id = :id LIMIT 1', ['id' => $id]);
        if (!$menu || !Auth::canAccessBusiness((int) $menu['user_id'])) {
            Response::abort(403, 'Access denied.');
        }
        Database::delete('menu_orders', 'menu_id = :id', ['id' => $id]);
        Database::delete('menu_items', 'menu_id = :id', ['id' => $id]);
        Database::delete('menu_categories', 'menu_id = :id', ['id' => $id]);
        Database::delete('menus', 'id = :id', ['id' => $id]);
        flash('success', 'Menu deleted.');
        Response::redirect('/panel/menus');
    }
}
