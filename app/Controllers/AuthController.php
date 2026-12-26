<?php

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Database;
use App\Core\Request;
use App\Core\Response;

class AuthController
{
    public function showLogin(): void
    {
        Response::view('auth.login', ['title' => 'Sign In'], 'auth');
    }

    public function login(): void
    {
        $email = (string) Request::input('email', '');
        $password = (string) Request::input('password', '');

        if ($email === '' || $password === '') {
            flash('error', 'Please enter both email and password.');
            Response::redirect('/panel');
        }

        if (!Auth::attempt($email, $password)) {
            flash('error', 'Invalid email or password. Please try again.');
            Response::redirect('/panel');
        }

        flash('success', 'Welcome back, ' . Auth::user()['name'] . '!');
        Response::redirect('/panel/dashboard');
    }

    public function showRegister(): void
    {
        Response::view('auth.register', ['title' => 'Create Workspace'], 'auth');
    }

    public function register(): void
    {
        $name = (string) Request::input('name', '');
        $email = strtolower((string) Request::input('email', ''));
        $phone = (string) Request::input('phone', '');
        $password = (string) Request::input('password', '');

        if ($name === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($password) < 6) {
            flash('error', 'Provide a valid name, email address, and password (min 6 characters).');
            Response::redirect('/panel/register');
        }

        $exists = Database::scalar('SELECT id FROM users WHERE LOWER(email) = :email LIMIT 1', ['email' => $email]);
        if ($exists) {
            flash('error', 'An account with this email already exists.');
            Response::redirect('/panel/register');
        }

        $starterPlan = Database::scalar('SELECT id FROM plans ORDER BY price_monthly ASC LIMIT 1');
        $userId = Database::insert('users', [
            'name' => $name,
            'email' => $email,
            'password_hash' => password_hash($password, PASSWORD_DEFAULT),
            'role' => 'business_user',
            'phone' => $phone,
            'plan_id' => $starterPlan ?: null,
            'status' => 'active',
            'created_at' => now(),
        ]);

        Auth::loginById($userId);
        flash('success', 'Your workspace is ready! Start by adding your first AI Review QR.');
        Response::redirect('/panel/dashboard');
    }

    public function logout(): void
    {
        Auth::logout();
        session_start();
        flash('success', 'You have been signed out safely.');
        Response::redirect('/panel');
    }
}
