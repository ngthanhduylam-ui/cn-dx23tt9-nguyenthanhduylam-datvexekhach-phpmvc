<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Core\Controller;
use App\Models\Admin;

class AuthController extends Controller
{
    public function login(): void
    {
        if (is_admin_logged_in()) {
            redirect('admin');
        }

        if (method_is('POST')) {
            $username = trim($_POST['username'] ?? '');
            $password = trim($_POST['password'] ?? '');

            $adminModel = new Admin();
            $admin = $adminModel->findByUsername($username);

            if ($admin && password_verify($password, $admin['password'])) {
                $_SESSION['admin_id'] = $admin['id'];
                $_SESSION['admin_user'] = [
                    'id' => $admin['id'],
                    'username' => $admin['username'],
                    'full_name' => $admin['full_name'],
                ];
                redirect('admin');
            }

            flash('error', 'Sai tài khoản hoặc mật khẩu.');
        }

        $this->view('admin/auth/login', [], 'layouts/admin_auth');
    }

    public function logout(): void
    {
        unset($_SESSION['admin_id'], $_SESSION['admin_user']);
        flash('success', 'Đăng xuất thành công.');
        redirect('admin/login');
    }
}
