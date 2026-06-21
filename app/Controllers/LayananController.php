<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\LayananModel;

class LayananController extends BaseController
{
    protected $layananModel;

    public function __construct()
    {
        $this->layananModel = new LayananModel();
    }

    // READ: Menampilkan semua data layanan
    public function index()
    {
        $data = [
            'title'   => 'Kelola Layanan Laundry',
            'layanan' => $this->layananModel->findAll()
        ];
        return view('v_layanan', $data);
    }

    // CREATE: Menyimpan data baru
    public function simpan()
    {
        $this->layananModel->save([
            'nama_layanan'   => $this->request->getPost('nama_layanan'),
            'harga_per_kg'   => $this->request->getPost('harga_per_kg'),
            'estimasi_waktu' => $this->request->getPost('estimasi_waktu')
        ]);
        return redirect()->to('/layanan');
    }

    // UPDATE: Mengubah data yang sudah ada
    public function ubah($id)
    {
        $this->layananModel->update($id, [
            'nama_layanan'   => $this->request->getPost('nama_layanan'),
            'harga_per_kg'   => $this->request->getPost('harga_per_kg'),
            'estimasi_waktu' => $this->request->getPost('estimasi_waktu')
        ]);
        return redirect()->to('/layanan');
    }

    // DELETE: Menghapus data
    public function hapus($id)
    {
        $this->layananModel->delete($id);
        return redirect()->to('/layanan');
    }
}