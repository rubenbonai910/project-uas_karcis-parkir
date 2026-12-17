<?php

namespace App\Controllers;

use App\Models\UserModel;

class Auth extends BaseController
{
    public function register(): string
    {
        return view('auth/register', ['title' => 'Buat akun petugas']);
    }

    public function store()
    {
        $rules = [
            'nama' => 'required|min_length[3]|max_length[100]',
            'email' => 'required|valid_email|max_length[100]|is_unique[users.email]',
            'password' => 'required|min_length[6]|max_length[72]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $model = new UserModel();
        $inserted = $model->insert([
            'nama' => trim((string) $this->request->getPost('nama')),
            'email' => strtolower(trim((string) $this->request->getPost('email'))),
            'password' => password_hash((string) $this->request->getPost('password'), PASSWORD_DEFAULT),
            'role' => 'user',
        ]);

        if ($inserted === false) {
            log_message('error', 'Gagal membuat akun petugas untuk email ' . $this->request->getPost('email'));

            return redirect()->back()->withInput()->with('error', 'Akun gagal dibuat. Periksa log aplikasi.');
        }

        return redirect()->to('/login')->with('success', 'Akun berhasil dibuat. Silakan masuk.');
    }

    public function login(): string
    {
        return view('auth/login', ['title' => 'Masuk']);
    }

    public function attempt()
    {
        if (! $this->validate([
            'email' => 'required|valid_email',
            'password' => 'required',
        ])) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $model = new UserModel();
        $user = $model->where('email', strtolower(trim((string) $this->request->getPost('email'))))->first();
        $password = (string) $this->request->getPost('password');

        if (! $user || ! password_verify($password, $user['password'])) {
            return redirect()->back()->withInput()->with('error', 'Email atau kata sandi tidak sesuai.');
        }

        session()->regenerate(true);
        session()->set([
            'user_id' => $user['id'],
            'nama' => $user['nama'],
            'role' => $user['role'],
            'isLoggedIn' => true,
        ]);

        return redirect()->to('/karcis')->with('success', 'Selamat datang, ' . $user['nama'] . '.');
    }

    public function logout()
    {
        session()->destroy();

        return redirect()->to('/login')->with('success', 'Anda telah keluar.');
    }
}
