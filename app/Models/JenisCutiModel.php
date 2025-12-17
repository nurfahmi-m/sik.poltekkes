<?php

namespace App\Models;

use CodeIgniter\Model;

class JenisCutiModel extends Model
{
    protected $table            = 'jenis_cuti';
    protected $primaryKey       = 'id_jenis_cuti';
    protected $useAutoIncrement = true;

    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;

    protected $allowedFields    = ['nama_jenis_cuti', 'keterangan'];

    protected $useTimestamps = false; // kalau tabel ga ada created_at / updated_at

    /**
     * Ambil semua jenis cuti untuk dropdown
     */
    public function getAll()
    {
        return $this->orderBy('nama_jenis_cuti', 'ASC')->findAll();
    }
}
