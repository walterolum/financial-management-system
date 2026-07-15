<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Models\User;
use App\Core\Auth;
use App\Core\Session;
use App\Core\Helper;

class UserController extends Controller
{
    private $userModel;

    public function __construct()
    {
        Auth::requireAdmin();
        $this->userModel = new User();
    }

    public function index(): void
    {
        $page = max(1, (int)($_GET['page'] ?? 1));
        $perPage = 20;
        $search = trim($_GET['search'] ?? '');

        $result = $this->userModel->getPaginated($page, $perPage, $search);

        $users = $result['data'];
        $totalUsers = $result['total'];
        $totalPages = $result['totalPages'];

        $data = [
            'users' => $users,
            'currentPage' => $page,
            'totalPages' => $totalPages,
            'totalUsers' => $totalUsers,
            'search' => $search,
        ];

        $this->view('users/index', $data);
    }

    public function create(): void
    {
        $this->view('users/create');
    }

    public function store(): void
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $input = $this->getInput();

            $validation = $this->validate($input, [
                'name' => 'required|min:2',
                'email' => 'required|email|unique:users,email',
                'username' => 'required|min:2|unique:users,username',
                'password' => 'required|min:6',
                'password_confirm' => 'required|same:password',
                'role' => 'required|in:admin,attendant',
            ]);

            if ($validation !== true) {
                Session::flash('error', implode(' ', $validation));
                $this->redirect('/users/create');
                return;
            }

            $userData = [
                'full_name' => trim($input['name']),
                'email' => trim($input['email']),
                'username' => trim($input['username']),
                'employee_number' => trim($input['employee_number'] ?? ''),
                'password_hash' => password_hash($input['password'], PASSWORD_DEFAULT),
                'role' => $input['role'],
                'is_active' => 1,
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ];

            $userId = $this->userModel->create($userData);

            if ($userId) {
                Helper::logActivity('Created user: ' . $userData['email'] . ' (Role: ' . $userData['role'] . ')');
                Session::flash('success', 'User created successfully.');
                $this->redirect('/users');
            } else {
                Session::flash('error', 'Failed to create user. Please try again.');
                $this->redirect('/users/create');
            }
        }
    }

    public function edit(int $id): void
    {
        $user = $this->userModel->find($id);
        if (!$user) {
            Session::flash('error', 'User not found.');
            $this->redirect('/users');
            return;
        }

        $this->view('users/edit', ['user' => $user]);
    }

    public function update(int $id): void
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $user = $this->userModel->find($id);
            if (!$user) {
                Session::flash('error', 'User not found.');
                $this->redirect('/users');
                return;
            }

            $input = $this->getInput();

            $validation = $this->validate($input, [
                'name' => 'required|min:2',
                'email' => 'required|email|unique:users,email,' . $id,
                'role' => 'required|in:admin,attendant',
            ]);

            if ($validation !== true) {
                Session::flash('error', implode(' ', $validation));
                $this->redirect('/users/edit/' . $id);
                return;
            }

            $userData = [
                'full_name' => trim($input['name']),
                'email' => trim($input['email']),
                'employee_number' => trim($input['employee_number'] ?? ''),
                'role' => $input['role'],
                'updated_at' => date('Y-m-d H:i:s'),
            ];

            if (!empty($input['password'])) {
                if (strlen($input['password']) < 6) {
                    Session::flash('error', 'Password must be at least 6 characters.');
                    $this->redirect('/users/edit/' . $id);
                    return;
                }

                if (($input['password'] ?? '') !== ($input['password_confirm'] ?? '')) {
                    Session::flash('error', 'Passwords do not match.');
                    $this->redirect('/users/edit/' . $id);
                    return;
                }

                $userData['password_hash'] = password_hash($input['password'], PASSWORD_DEFAULT);
            }

            $result = $this->userModel->update($id, $userData);

            if ($result) {
                Helper::logActivity('Updated user: ' . $userData['email']);
                Session::flash('success', 'User updated successfully.');
                $this->redirect('/users');
            } else {
                Session::flash('error', 'Failed to update user.');
                $this->redirect('/users/edit/' . $id);
            }
        }
    }

    public function delete(int $id): void
    {
        $user = $this->userModel->find($id);
        if (!$user) {
            Session::flash('error', 'User not found.');
            $this->redirect('/users');
            return;
        }

        $currentUser = Auth::getUser();
        if ($currentUser && (int)$currentUser['id'] === $id) {
            Session::flash('error', 'You cannot deactivate your own account.');
            $this->redirect('/users');
            return;
        }

        $result = $this->userModel->update($id, [
            'is_active' => 0,
            'updated_at' => date('Y-m-d H:i:s'),
        ]);

        if ($result) {
            Helper::logActivity('Deactivated user: ' . $user['email']);
            Session::flash('success', 'User deactivated successfully.');
        } else {
            Session::flash('error', 'Failed to deactivate user.');
        }

        $this->redirect('/users');
    }

    public function toggleStatus(int $id): void
    {
        $user = $this->userModel->find($id);
        if (!$user) {
            Session::flash('error', 'User not found.');
            $this->redirect('/users');
            return;
        }

        $currentUser = Auth::getUser();
        if ($currentUser && (int)$currentUser['id'] === $id) {
            Session::flash('error', 'You cannot change your own account status.');
            $this->redirect('/users');
            return;
        }

        $newStatus = $user['is_active'] ? 0 : 1;
        $result = $this->userModel->update($id, [
            'is_active' => $newStatus,
            'updated_at' => date('Y-m-d H:i:s'),
        ]);

        if ($result) {
            $statusText = $newStatus ? 'activated' : 'deactivated';
            Helper::logActivity("{$statusText} user: " . $user['email']);
            Session::flash('success', "User {$statusText} successfully.");
        } else {
            Session::flash('error', 'Failed to update user status.');
        }

        $this->redirect('/users');
    }

    public function resetPassword(int $id): void
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $user = $this->userModel->find($id);
            if (!$user) {
                Session::flash('error', 'User not found.');
                $this->redirect('/users');
                return;
            }

            $input = $this->getInput();

            $validation = $this->validate($input, [
                'new_password' => 'required|min:6',
                'confirm_password' => 'required|same:new_password',
            ]);

            if ($validation !== true) {
                Session::flash('error', implode(' ', $validation));
                $this->redirect('/users');
                return;
            }

            $result = $this->userModel->update($id, [
                'password_hash' => password_hash($input['new_password'], PASSWORD_DEFAULT),
                'updated_at' => date('Y-m-d H:i:s'),
            ]);

            if ($result) {
                Helper::logActivity('Reset password for user: ' . $user['email']);
                Session::flash('success', 'Password reset successfully for ' . $user['name'] . '.');
            } else {
                Session::flash('error', 'Failed to reset password.');
            }

            $this->redirect('/users');
        }
    }

    public function profile(): void
    {
        $user = Auth::getUser();
        if (!$user) {
            Session::flash('error', 'Please log in first.');
            $this->redirect('/login');
            return;
        }

        $userModel = new \App\Models\User();
        $fullUser = $userModel->find($user['id']);

        $this->view('users/profile', ['user' => $fullUser]);
    }

    public function updateProfile(): void
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $currentUser = Auth::getUser();
            if (!$currentUser) {
                $this->redirect('/login');
                return;
            }

            $input = $this->getInput();
            $userModel = new \App\Models\User();

            $validation = $this->validate($input, [
                'full_name' => 'required|min:2',
                'email' => 'required|email|unique:users,email,' . $currentUser['id'],
            ]);

            if ($validation !== true) {
                Session::flash('error', implode(' ', $validation));
                $this->redirect('/profile');
                return;
            }

            $userData = [
                'full_name' => trim($input['full_name']),
                'email' => trim($input['email']),
            ];

            if (!empty($input['phone'])) {
                $userData['phone'] = trim($input['phone']);
            }

            if (!empty($input['new_password'])) {
                if (strlen($input['new_password']) < 6) {
                    Session::flash('error', 'Password must be at least 6 characters.');
                    $this->redirect('/profile');
                    return;
                }
                if (($input['new_password'] ?? '') !== ($input['confirm_password'] ?? '')) {
                    Session::flash('error', 'Passwords do not match.');
                    $this->redirect('/profile');
                    return;
                }
                $userData['password_hash'] = password_hash($input['new_password'], PASSWORD_DEFAULT);
            }

            $result = $userModel->update($currentUser['id'], $userData);

            if ($result) {
                Session::set('user_name', $userData['full_name']);
                Helper::logActivity('Updated own profile');
                Session::flash('success', 'Profile updated successfully.');
            } else {
                Session::flash('error', 'Failed to update profile.');
            }

            $this->redirect('/profile');
        }
    }
}
