<?php

namespace App\Controllers\Api;

use App\Controllers\BaseController;
use App\Models\UserModel;
use CodeIgniter\API\ResponseTrait;

class AuthController extends BaseController
{
    use ResponseTrait;

    protected $userModel;

    public function __construct()
    {
        $this->userModel = new UserModel();
    }

    public function login()
    {
        $email = $this->request->getJsonVar('email');
        $password = $this->request->getJsonVar('password');

        if (!$email || !$password) {
            return $this->failValidationErrors('Email dan password harus diisi');
        }

        $user = $this->userModel->login($email, $password);

        if ($user) {
            // Generate token (simplified)
            $token = bin2hex(random_bytes(32));
            
            // Simpan token di database (dalam implementasi real, gunakan JWT)
            $this->userModel->update($user['id'], ['api_token' => $token]);

            return $this->respond([
                'status' => 'success',
                'message' => 'Login berhasil',
                'data' => [
                    'user' => [
                        'id' => $user['id'],
                        'nama' => $user['nama_lengkap'],
                        'email' => $user['email'],
                        'role' => $user['role']
                    ],
                    'token' => $token
                ]
            ]);
        } else {
            return $this->failUnauthorized('Email atau password salah');
        }
    }

    public function register()
    {
        $rules = [
            'nama_lengkap' => 'required|min_length[3]|max_length[255]',
            'email' => 'required|valid_email|is_unique[users.email]',
            'password' => 'required|min_length[8]',
            'role' => 'required|in_list[penyewa,pemilik_kost]'
        ];

        if (!$this->validate($rules)) {
            return $this->failValidationErrors($this->validator->getErrors());
        }

        $userData = [
            'nama_lengkap' => $this->request->getJsonVar('nama_lengkap'),
            'email' => $this->request->getJsonVar('email'),
            'password' => $this->request->getJsonVar('password'),
            'role' => $this->request->getJsonVar('role'),
            'no_hp' => $this->request->getJsonVar('no_hp'),
            'alamat' => $this->request->getJsonVar('alamat')
        ];

        if ($this->userModel->save($userData)) {
            return $this->respondCreated([
                'status' => 'success',
                'message' => 'Registrasi berhasil',
                'data' => [
                    'user_id' => $this->userModel->getInsertID()
                ]
            ]);
        } else {
            return $this->failServerError('Gagal melakukan registrasi');
        }
    }
}