<?php

namespace App\Models;

use CodeIgniter\Model;

class LayananModel extends Model // <-- Harus LayananModel
{
    protected $table            = 'jenis_layanan';
    protected $primaryKey       = 'id';
    protected $allowedFields    = ['nama_layanan', 'harga_per_kg', 'estimasi_waktu'];
}