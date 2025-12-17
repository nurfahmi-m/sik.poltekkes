<?php

namespace App\Controllers;

use App\Models\UserModel;

class Users extends BaseController
{
    public function index()
    {
        return view('auth/login');
    }

    public function loginProcess()
    {
        $session   = session();
        $userModel = new UserModel();

        $username = $this->request->getPost('username');
        $password = $this->request->getPost('password');

        // Cari user berdasarkan username
        $user = $userModel->getUserByUsername($username);

        if (!$user) {
            $session->setFlashdata('error', 'Username tidak ditemukan.');
            return redirect()->to('/login')->withInput();
        }

        // Verifikasi password
        if (!password_verify($password, $user['password'])) {
            $session->setFlashdata('error', 'Password salah.');
            return redirect()->to('/login')->withInput();
        }

        // Cek status user
        if ($user['status'] !== 'Aktif') {
            $session->setFlashdata('error', 'Akun Anda tidak aktif. Hubungi administrator.');
            return redirect()->to('/login')->withInput();
        }

        // Set session
        $this->setUserSession($user);

        return redirect()->to(base_url('/'));
    }

    private function setUserSession($user)
    {
        $data = [
            'id_user'   => $user['id_user'],
            'id_peg'    => $user['id_peg'],
            'username'  => $user['username'],
            'id_role'   => $user['id_role'],
            'role_name' => $user['nama_role'],
            'isLoggedIn' => true,
        ];
        session()->set($data);
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to('/login');
    }
}
