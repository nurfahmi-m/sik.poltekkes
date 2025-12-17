<?php

namespace App\Models;

use CodeIgniter\Model;

class LogSuratTugasPegawaiModel extends Model
{
    protected $table = 'log_surattugas_pegawai';
    protected $primaryKey = 'id_log_st';
    protected $useAutoIncrement = true;

    protected $allowedFields = [
        'id_peg',
        'id_st'
    ];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    /**
     * Helper untuk insert banyak relasi sekaligus
     * @param array $rows array of ['id_peg'=>..., 'id_st'=>...]
     * @return bool|int
     */
    public function insertBatchRelasi(array $rows)
    {
        if (empty($rows)) return false;
        return $this->insertBatch($rows);
    }
}
