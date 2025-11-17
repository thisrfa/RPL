<?php

namespace App\Controllers;

use App\Models\KostModel;
use App\Models\KamarModel;
use CodeIgniter\API\ResponseTrait;

class KostController extends BaseController
{
    use ResponseTrait;

    protected $kostModel;
    protected $kamarModel;

    public function __construct()
    {
        $this->kostModel = new KostModel();
        $this->kamarModel = new KamarModel();
        helper(['form', 'number']);
    }

    public function index()
    {
        $filters = [
            'kecamatan' => $this->request->getGet('kecamatan'),
            'max_harga' => $this->request->getGet('max_harga'),
            'fasilitas' => $this->request->getGet('fasilitas')
        ];

        $data = [
            'title' => 'Cari Kost - Vibes Kost',
            'kosts' => $this->kostModel->searchKost($filters),
            'filters' => $filters,
            'kecamatan_list' => ['Mendalo', 'Sungai Duren', 'Jambi City']
        ];

        return view('kost/index', $data);
    }

    public function show($id)
    {
        $kost = $this->kostModel->getKostWithPemilik($id);
        
        if (!$kost) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $data = [
            'title' => $kost['nama_kost'] . ' - Vibes Kost',
            'kost' => $kost,
            'kamars' => $this->kamarModel->getKamarTersediaByKost($id)
        ];

        return view('kost/detail', $data);
    }

    public function create()
    {
        // Hanya pemilik kost yang bisa membuat kost
        if (session()->get('role') !== 'pemilik_kost') {
            return redirect()->back()->with('error', 'Akses ditolak');
        }

        if ($this->request->getMethod() === 'POST') {
            $rules = [
                'nama_kost' => 'required|min_length[3]|max_length[255]',
                'alamat' => 'required',
                'kecamatan' => 'required',
                'deskripsi' => 'permit_empty'
            ];

            if ($this->validate($rules)) {
                $kostData = [
                    'pemilik_id' => session()->get('user_id'),
                    'nama_kost' => $this->request->getPost('nama_kost'),
                    'alamat' => $this->request->getPost('alamat'),
                    'kecamatan' => $this->request->getPost('kecamatan'),
                    'deskripsi' => $this->request->getPost('deskripsi'),
                    'peraturan' => $this->request->getPost('peraturan')
                ];

                if ($this->kostModel->save($kostData)) {
                    return redirect()->to('/pemilik/kost')->with('success', 'Kost berhasil ditambahkan');
                } else {
                    return redirect()->back()->with('error', 'Gagal menambahkan kost');
                }
            } else {
                return redirect()->back()->with('errors', $this->validator->getErrors());
            }
        }

        $data = [
            'title' => 'Tambah Kost - Vibes Kost',
            'kecamatan_list' => ['Mendalo', 'Sungai Duren', 'Jambi City']
        ];

        return view('kost/create', $data);
    }

    public function kamar($kost_id)
    {
        $kost = $this->kostModel->find($kost_id);
        
        if (!$kost || $kost['pemilik_id'] != session()->get('user_id')) {
            return redirect()->back()->with('error', 'Akses ditolak');
        }

        $data = [
            'title' => 'Kelola Kamar - ' . $kost['nama_kost'],
            'kost' => $kost,
            'kamars' => $this->kamarModel->where('kost_id', $kost_id)->findAll()
        ];

        return view('kost/kamar', $data);
    }

    public function addKamar($kost_id)
    {
        if ($this->request->getMethod() === 'POST') {
            $rules = [
                'nomor_kamar' => 'required',
                'harga_per_bulan' => 'required|numeric',
                'luas_kamar' => 'permit_empty',
                'fasilitas' => 'permit_empty'
            ];

            if ($this->validate($rules)) {
                $kamarData = [
                    'kost_id' => $kost_id,
                    'nomor_kamar' => $this->request->getPost('nomor_kamar'),
                    'harga_per_bulan' => $this->request->getPost('harga_per_bulan'),
                    'luas_kamar' => $this->request->getPost('luas_kamar'),
                    'fasilitas' => $this->request->getPost('fasilitas'),
                    'deskripsi' => $this->request->getPost('deskripsi')
                ];

                // Handle file upload
                $foto = $this->request->getFile('foto');
                if ($foto && $foto->isValid() && !$foto->hasMoved()) {
                    $newName = $foto->getRandomName();
                    $foto->move(ROOTPATH . 'public/uploads/kamar/', $newName);
                    $kamarData['foto'] = $newName;
                }

                if ($this->kamarModel->save($kamarData)) {
                    return redirect()->to("/pemilik/kost/{$kost_id}/kamar")->with('success', 'Kamar berhasil ditambahkan');
                } else {
                    return redirect()->back()->with('error', 'Gagal menambahkan kamar');
                }
            } else {
                return redirect()->back()->with('errors', $this->validator->getErrors());
            }
        }

        $kost = $this->kostModel->find($kost_id);
        $data = [
            'title' => 'Tambah Kamar - ' . $kost['nama_kost'],
            'kost' => $kost
        ];

        return view('kost/add_kamar', $data);
    }
}