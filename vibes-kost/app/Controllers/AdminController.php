<?php

namespace App\Controllers;

use App\Models\UserModel;
use App\Models\KostModel;
use App\Models\PemesananModel;
use App\Models\PembayaranModel;
use CodeIgniter\Database\BaseConnection;

class AdminController extends BaseController
{
    protected $userModel;
    protected $kostModel;
    protected $pemesananModel;
    protected $pembayaranModel;
    protected $db;

    public function __construct()
    {
        $this->userModel = new UserModel();
        $this->kostModel = new KostModel();
        $this->pemesananModel = new PemesananModel();
        $this->pembayaranModel = new PembayaranModel();
        $this->db = \Config\Database::connect();
        
        helper(['form', 'number', 'filesystem']);
    }

    public function dashboard()
    {
        $data = [
            'title' => 'Dashboard Admin - Vibes Kost',
            'user' => [
                'nama' => session()->get('nama'),
                'role' => session()->get('role')
            ],
            'total_users' => $this->userModel->countAll(),
            'total_kosts' => $this->kostModel->countAll(),
            'total_pemesanans' => $this->pemesananModel->countAll(),
            'pembayarans' => $this->pembayaranModel->getPembayaranMenungguVerifikasi()
        ];

        return view('admin/dashboard', $data);
    }

    public function users()
    {
        $data = [
            'title' => 'Kelola User - Vibes Kost',
            'users' => $this->userModel->findAll()
        ];

        return view('admin/users', $data);
    }

    public function backup()
    {
        $data = [
            'title' => 'Backup & Restore - Vibes Kost',
            'backup_files' => $this->getBackupFiles()
        ];

        return view('admin/backup', $data);
    }

    public function createBackup()
    {
        try {
            $backup = $this->db->backup();

            $filename = 'backup-' . date('Y-m-d-H-i-s') . '.sql';
            $filepath = WRITEPATH . 'backups/' . $filename;

            // Ensure directory exists
            if (!is_dir(WRITEPATH . 'backups')) {
                mkdir(WRITEPATH . 'backups', 0755, true);
            }

            // Write backup to file
            if (write_file($filepath, $backup)) {
                return redirect()->back()->with('success', 'Backup berhasil dibuat: ' . $filename);
            } else {
                return redirect()->back()->with('error', 'Gagal membuat backup');
            }
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Error: ' . $e->getMessage());
        }
    }

    public function restoreBackup()
    {
        $backupFile = $this->request->getFile('backup_file');

        if ($backupFile && $backupFile->isValid()) {
            try {
                $backupContent = file_get_contents($backupFile->getTempName());
                
                // Split SQL statements
                $sqlStatements = array_filter(explode(';', $backupContent));
                
                foreach ($sqlStatements as $statement) {
                    if (!empty(trim($statement))) {
                        $this->db->query($statement);
                    }
                }

                return redirect()->back()->with('success', 'Backup berhasil direstore');
            } catch (\Exception $e) {
                return redirect()->back()->with('error', 'Error restoring backup: ' . $e->getMessage());
            }
        } else {
            return redirect()->back()->with('error', 'File backup tidak valid');
        }
    }

    private function getBackupFiles()
    {
        $backupPath = WRITEPATH . 'backups/';
        
        if (!is_dir($backupPath)) {
            return [];
        }

        $files = [];
        foreach (glob($backupPath . '*.sql') as $file) {
            $files[] = [
                'name' => basename($file),
                'size' => filesize($file),
                'modified' => filemtime($file)
            ];
        }

        // Sort by modification time (newest first)
        usort($files, function($a, $b) {
            return $b['modified'] - $a['modified'];
        });

        return $files;
    }
}