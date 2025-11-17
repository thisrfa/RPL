<?php

namespace App\Controllers;

use App\Models\KostModel;

class Home extends BaseController
{
    protected $kostModel;

    public function __construct()
    {
        $this->kostModel = new KostModel();
    }

    public function index()
    {
        if (session()->get('logged_in')) {
            return redirect()->to('/dashboard');
        }

        $data = [
            'title' => 'Vibes Kost - Sistem Informasi Kost-Kostan',
            'recent_kosts' => $this->kostModel->orderBy('created_at', 'DESC')->limit(6)->findAll()
        ];

        return view('home', $data);
    }
}