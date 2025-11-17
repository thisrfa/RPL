<?php

namespace App\Controllers;

use App\Models\UserModel;
use CodeIgniter\API\ResponseTrait;

class AuthController extends BaseController
{
    use ResponseTrait;

    protected $userModel;

    public function __construct()
    {
        $this->userModel = new UserModel();
        helper(['form', 'url']);
    }

    public function login()
    {
        if ($this->request->getMethod() === 'POST') {
            $rules = [
                'email' => 'required|valid_email',
                'password' => 'required|min_length[8]'
            ];

            if ($this->validate($rules)) {
                $email = $this->request->getPost('email');
                $password = $this->request->getPost('password');

                $user = $this->userModel->login($email, $password);

                if ($user) {
                    // Set session
                    $sessionData = [
                        'user_id' => $user['id'],
                        'nama' => $user['nama_lengkap'],
                        'email' => $user['email'],
                        'role' => $user['role'],
                        'logged_in' => true
                    ];
                    session()->set($sessionData);

                    // Redirect berdasarkan role
                    return $this->redirectByRole($user['role']);
                } else {
                    return redirect()->back()->with('error', 'Email atau password salah');
                }
            } else {
                return redirect()->back()->with('errors', $this->validator->getErrors());
            }
        }

        return view('auth/login');
    }

    public function register()
    {
        if ($this->request->getMethod() === 'POST') {
            $rules = [
                'nama_lengkap' => 'required|min_length[3]|max_length[255]',
                'email' => 'required|valid_email|is_unique[users.email]',
                'password' => 'required|min_length[8]',
                'confirm_password' => 'required|matches[password]',
                'role' => 'required|in_list[penyewa,pemilik_kost]',
                'no_hp' => 'permit_empty|min_length[10]|max_length[15]'
            ];

            if ($this->validate($rules)) {
                $userData = [
                    'nama_lengkap' => $this->request->getPost('nama_lengkap'),
                    'email' => $this->request->getPost('email'),
                    'password' => $this->request->getPost('password'),
                    'role' => $this->request->getPost('role'),
                    'no_hp' => $this->request->getPost('no_hp'),
                    'alamat' => $this->request->getPost('alamat')
                ];

                if ($this->userModel->save($userData)) {
                    return redirect()->to('/login')->with('success', 'Registrasi berhasil! Silakan login.');
                } else {
                    return redirect()->back()->with('error', 'Terjadi kesalahan saat registrasi');
                }
            } else {
                return redirect()->back()->with('errors', $this->validator->getErrors());
            }
        }

        return view('auth/register');
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to('/login');
    }

    private function redirectByRole($role)
    {
        switch ($role) {
            case 'admin':
                return redirect()->to('/admin/dashboard');
            case 'pemilik_kost':
                return redirect()->to('/pemilik/dashboard');
            case 'penyewa':
            default:
                return redirect()->to('/dashboard');
        }
    }
}