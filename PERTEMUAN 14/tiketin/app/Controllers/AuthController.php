<?php

namespace App\Controllers;

use App\Models\UserModel;

class AuthController extends TiketController
{
    public function login()
    {
        return view('auth/login', ['title' => 'Login']);
    }

    public function processLogin()
    {
        $rules = ['email' => 'required|valid_email', 'password' => 'required'];
        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('error', 'Email dan password wajib diisi dengan benar.');
        }
        $user = db_connect()->table('users u')->select('u.*, r.role_name')->join('roles r', 'r.id = u.role_id')
            ->where('u.email', $this->request->getPost('email'))->get()->getRowArray();

        if (! $user || ! password_verify((string) $this->request->getPost('password'), $user['password'])) {
            return redirect()->back()->withInput()->with('error', 'Email atau password salah.');
        }
        if ($user['status'] !== 'active') {
            return redirect()->back()->withInput()->with('error', 'Akun Anda dinonaktifkan.');
        }

        session()->regenerate();
        session()->set(['user_id' => (int) $user['id'], 'name' => $user['name'], 'role' => $user['role_name']]);

        return match ($user['role_name']) {
            'admin', 'organizer' => redirect()->to('/admin/dashboard'),
            'officer'            => redirect()->to('/officer/checkin'),
            default              => redirect()->to('/customer/bookings'),
        };
    }

    public function register()
    {
        return view('auth/register', ['title' => 'Registrasi']);
    }

    public function processRegister()
    {
        $rules = [
            'name'             => 'required|min_length[3]|max_length[100]',
            'email'            => 'required|valid_email|is_unique[users.email]',
            'phone'            => 'permit_empty|max_length[30]',
            'password'         => 'required|min_length[8]',
            'password_confirm' => 'required|matches[password]',
        ];
        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }
        $role = db_connect()->table('roles')->where('role_name', 'customer')->get()->getRowArray();
        (new UserModel())->insert([
            'role_id' => $role['id'], 'name' => $this->request->getPost('name'), 'email' => $this->request->getPost('email'),
            'phone' => $this->request->getPost('phone'), 'status' => 'active',
            'password' => password_hash((string) $this->request->getPost('password'), PASSWORD_DEFAULT),
        ]);

        return redirect()->to('/login')->with('success', 'Registrasi berhasil. Silakan login.');
    }

    public function logout()
    {
        session()->destroy();

        return redirect()->to('/login')->with('success', 'Anda telah logout.');
    }
}
