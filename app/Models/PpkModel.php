<?php

namespace App\Models;

use CodeIgniter\Model;

class PpkModel extends Model
{
    protected $table            = 'log_ppk';
    protected $primaryKey       = 'id_log_ppk';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';

    protected $allowedFields    = [
        'tgl_surat_ppk',
        'tahun_ppk',
        'bulan_ppk',
        'id_peg',
        'persentase_efektivitas_ppk',
        'lampiran_ppk',
        'created_by',
        'updated_by',
        'created_at',
        'updated_at'
    ];

    /**
     * Ambil semua data log PPK dengan join ke tabel pegawai
     * + join untuk created_by dan updated_by supaya tampil nama pegawai, bukan username.
     */
    public function getFiltered($bulan = null, $tahun = null, $pegawai = null, $jurusan = null)
    {
        $builder = $this->db->table($this->table)
            ->select('
            log_ppk.*,
            master_pegawai_duk.nip,
            master_pegawai_duk.nama_peg,
            master_pegawai_duk.id_jurusan,
            u.username,
            p.nama_peg AS dibuat_oleh,
            q.nama_peg AS diubah_oleh
        ')
            ->join('master_pegawai_duk', 'master_pegawai_duk.id_peg = log_ppk.id_peg', 'left')
            ->join('users u', 'u.id_user = log_ppk.created_by', 'left')
            ->join('master_pegawai_duk p', 'p.id_peg = u.id_peg', 'left')
            ->join('users v', 'v.id_user = log_ppk.updated_by', 'left')
            ->join('master_pegawai_duk q', 'q.id_peg = v.id_peg', 'left');
        if ($bulan) {
            $builder->where('bulan_ppk', $bulan);
        }

        if ($tahun) {
            $builder->where('tahun_ppk', $tahun);
        }

        if ($pegawai) {
            $builder->where('log_ppk.id_peg', $pegawai);
        }

        if ($jurusan) {
            $builder->where('master_pegawai_duk.id_jurusan', $jurusan);
        }
        log_message('debug', 'Filter Pegawai: ' . $pegawai);

        return $builder->orderBy('log_ppk.created_at', 'DESC')->get()->getResultArray();
    }
}
