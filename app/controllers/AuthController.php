<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Models\User;
use App\Core\Auth;
use App\Core\Session;
use App\Core\Helper;

class AuthController extends Controller
{
    private $userModel;

    public function __construct()
    {
        $this->userModel = new User();
    }

    public function login(): void
    {
        if (Session::isLoggedIn()) {
            $this->redirect('/dashboard');
            return;
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $input = $this->getInput();
            $identifier = trim($input['email'] ?? '');
            $password = $input['password'] ?? '';

            if (empty($identifier) || empty($password)) {
                Session::flash('error', 'Please enter both username and password.');
                $this->redirect('/login');
                return;
            }

            $user = \App\Core\Auth::login($identifier, $password);

            if ($user === false) {
                $tempUser = $this->userModel->findByUsernameOrEmail($identifier);
                if ($tempUser && isset($tempUser['locked_until']) && $tempUser['locked_until'] !== null && strtotime($tempUser['locked_until']) > time()) {
                    $minutesLeft = ceil((strtotime($tempUser['locked_until']) - time()) / 60);
                    Session::flash('error', 'Account is locked due to too many failed attempts. Try again in ' . $minutesLeft . ' minutes.');
                } elseif ($tempUser && !$tempUser['is_active']) {
                    Session::flash('error', 'Your account has been deactivated. Contact the administrator.');
                } else {
                    Session::flash('error', 'Invalid username or password. Please try again.');
                }
                $this->redirect('/login');
                return;
            }

            $this->redirect('/dashboard');
            return;
        }

        $this->view('auth/login', ['layout' => 'layouts/auth', 'pageTitle' => 'Sign In']);
    }

    public function logout(): void
    {
        $userId = Session::get('user_id');
        $userName = Session::get('user_name');
        Helper::logActivity('User logged out: ' . ($userName ?? 'Unknown'));

        Session::destroy();
        $this->redirect('/login');
    }

    public function showRegister(): void
    {
        Auth::requireAdmin();

        $users = $this->userModel->all();
        $this->view('auth/register', ['users' => $users, 'layout' => 'layouts/auth', 'pageTitle' => 'Register User']);
    }

    public function register(): void
    {
        Auth::requireAdmin();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $input = $this->getInput();

            $validation = $this->validate($input, [
                'name' => 'required|min:2',
                'email' => 'required|email|unique:users,email',
                'password' => 'required|min:6',
                'password_confirm' => 'required|same:password',
                'role' => 'required|in:admin,attendant',
            ]);

            if (!empty($validation)) {
                Session::flash('error', implode(' ', array_map(function($errors) { return implode(' ', $errors); }, $validation)));
                $this->redirect('/users/create');
                return;
            }

            $userData = [
                'full_name' => trim($input['name']),
                'email' => trim($input['email']),
                'password_hash' => password_hash($input['password'], PASSWORD_DEFAULT),
                'role' => $input['role'],
                'is_active' => 1,
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ];

            $userId = $this->userModel->create($userData);

            if ($userId) {
                Helper::logActivity('Created user: ' . $userData['email']);
                Session::flash('success', 'User created successfully.');
                $this->redirect('/users');
            } else {
                Session::flash('error', 'Failed to create user. Please try again.');
                $this->redirect('/users/create');
            }
        }
    }
}
