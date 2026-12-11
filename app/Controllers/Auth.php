<?php

namespace App\Controllers;

use App\Models\UserModel;
use CodeIgniter\HTTP\ResponseInterface;

class Auth extends BaseController
{
    public function login()
    {
        // Jika sudah login, arahkan langsung ke halaman beranda role yang sesuai
        if (session()->get('logged_in')) {
            return session()->get('role') === 'admin'
                ? $this->response->redirect('home')
                : $this->response->redirect('homeacc');
        }

        return view('auth/login');
    }

    // Memproses login
    public function processLogin()
    {
        $session = session();

        // Ambil data dari form login
        $username = $this->request->getPost('username');
        $password = $this->request->getPost('password');

        // Validasi input
        if (empty($username) || empty($password)) {
            return $this->redirectToLogin('Username dan password wajib diisi.');
        }

        // Panggil UserModel
        $userModel = new UserModel();

        // Cari user berdasarkan username
        $user = $userModel->findByUsername($username);

        // Jika username tidak ditemukan
        if (!$user) {
            return $this->redirectToLogin('Username atau password salah.');
        }

        // Verifikasi password
        if (!$userModel->verifyPassword($password, $user['password'])) {
            return $this->redirectToLogin('Username atau password salah.');
        }

        // Simpan data user ke session
        $sessionData = [
            'user_id'   => $user['id'],
            'username'  => $user['username'],
            'name'      => $user['name'],
            'role'      => $user['role'],
            'logged_in' => true
        ];

        $session->set($sessionData);

        // Arahkan berdasarkan role
        if ($user['role'] === 'admin') {
            return $this->response->redirect('home');
        }

        if ($user['role'] === 'accounting') {
            return $this->response->redirect('homeacc');
        }

        // Jika role tidak dikenali
        $session->destroy();

        return $this->redirectToLogin('Role pengguna tidak dikenali.');
    }

    private function redirectToLogin(string $message): ResponseInterface
    {
        session()->setFlashdata('error', $message);

        return $this->response->redirect('login');
    }

    // Logout
    public function logout()
    {
        session()->destroy();

        return $this->response->redirect('login');
    }
}