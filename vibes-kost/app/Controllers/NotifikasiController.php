<?php

namespace App\Controllers;

use App\Models\NotifikasiModel;
use CodeIgniter\API\ResponseTrait;

class NotifikasiController extends BaseController
{
    use ResponseTrait;

    protected $notifikasiModel;

    public function __construct()
    {
        $this->notifikasiModel = new NotifikasiModel();
    }

    public function index()
    {
        if (!session()->get('logged_in')) {
            return redirect()->to('/login');
        }

        $data = [
            'title' => 'Notifikasi - Vibes Kost',
            'notifikasis' => $this->notifikasiModel->getNotifikasiByUser(session()->get('user_id'))
        ];

        return view('notifikasi/index', $data);
    }

    public function markAsRead($notifikasi_id)
    {
        if ($this->notifikasiModel->markAsRead($notifikasi_id)) {
            return redirect()->back()->with('success', 'Notifikasi ditandai sudah dibaca');
        } else {
            return redirect()->back()->with('error', 'Gagal menandai notifikasi');
        }
    }

    public function markAllAsRead()
    {
        if ($this->notifikasiModel->markAllAsRead(session()->get('user_id'))) {
            return redirect()->back()->with('success', 'Semua notifikasi ditandai sudah dibaca');
        } else {
            return redirect()->back()->with('error', 'Gagal menandai notifikasi');
        }
    }
}