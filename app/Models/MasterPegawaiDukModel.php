<?php

namespace App\Models;

use CodeIgniter\Model;

class MasterPegawaiDukModel extends Model
{
    protected $table = 'master_pegawai_duk';
    protected $primaryKey = 'id_peg';
    protected $allowedFields = [
        'nama_peg',
        'nip',
        'tempat_lahir',
        'tanggal_lahir',
        'id_pangkat_gol',
        'tmt_pangkat',
        'jabatan',
        'kelas_jabatan',
        'tmt_jabatan',
        'eselon',
        'tmt_cpns',
        'id_jurusan',
        'id_status_peg',
        'status_aktif',
        'no_handphone',
        'email_pribadi',
        'email_satker',
        'created_by',
        'updated_by',
        'created_at',
        'updated_at'
    ];

    /**
     * 🔍 Fungsi pencarian pegawai
     */
    public function searchPegawai($keyword)
    {
        return $this->select('
                master_pegawai_duk.*,
                ref_pangkat_gol.nama_pangkat_gol,
                ref_status_peg.nama_status,
                ref_jurusan.nama_jurusan
            ')
            ->join('ref_pangkat_gol', 'ref_pangkat_gol.id_pangkat_gol = master_pegawai_duk.id_pangkat_gol', 'left')
            ->join('ref_status_peg', 'ref_status_peg.id_status_peg = master_pegawai_duk.id_status_peg', 'left')
            ->join('ref_jurusan', 'ref_jurusan.id_jurusan = master_pegawai_duk.id_jurusan', 'left')
            ->groupStart()
            ->like('master_pegawai_duk.nama_peg', $keyword)
            ->orLike('master_pegawai_duk.nip', $keyword)
            ->orLike('master_pegawai_duk.jabatan', $keyword)
            ->orLike('ref_pangkat_gol.nama_pangkat_gol', $keyword)
            ->orLike('ref_jurusan.nama_jurusan', $keyword)
            ->orLike('ref_status_peg.nama_status', $keyword)
            ->groupEnd();
    }

    /**
     * 👥 Ambil semua pegawai aktif
     */
    public function getPegawaiAktif()
    {
        return $this->select('
                master_pegawai_duk.*,
                ref_pangkat_gol.nama_pangkat_gol,
                ref_status_peg.nama_status,
                ref_jurusan.nama_jurusan
            ')
            ->join('ref_pangkat_gol', 'ref_pangkat_gol.id_pangkat_gol = master_pegawai_duk.id_pangkat_gol', 'left')
            ->join('ref_status_peg', 'ref_status_peg.id_status_peg = master_pegawai_duk.id_status_peg', 'left')
            ->join('ref_jurusan', 'ref_jurusan.id_jurusan = master_pegawai_duk.id_jurusan', 'left')
            ->where('master_pegawai_duk.status_aktif', 'Aktif')
            ->orderBy('master_pegawai_duk.nama_peg', 'ASC')
            ->findAll();
    }

    /**
     * 🔗 Query lengkap dengan relasi
     */
    public function withRelations()
    {
        return $this->select('
                master_pegawai_duk.*,
                ref_pangkat_gol.nama_pangkat_gol,
                ref_status_peg.nama_status,
                ref_jurusan.nama_jurusan
            ')
            ->join('ref_pangkat_gol', 'ref_pangkat_gol.id_pangkat_gol = master_pegawai_duk.id_pangkat_gol', 'left')
            ->join('ref_status_peg', 'ref_status_peg.id_status_peg = master_pegawai_duk.id_status_peg', 'left')
            ->join('ref_jurusan', 'ref_jurusan.id_jurusan = master_pegawai_duk.id_jurusan', 'left');
    }
}
