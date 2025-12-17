<?php

namespace App\Models;

use CodeIgniter\Model;

class SuratTugasModel extends Model
{
    protected $table            = 'surat_tugas';
    protected $primaryKey       = 'id_st';
    protected $useAutoIncrement = true;

    protected $allowedFields = [
        'tgl_surat_st',
        'no_surat_st',
        'tgl_pelaksanaan_st',
        'tgl_akhirpelaksanaan_st',
        'kota_st',
        'biaya_st',
        'kehadiran_st',
        'hal_st',
        'lampiran_st',
        'keterangan_st',
        'created_by',
    ];

    // timestamps
    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    // Validasi
    protected $validationRules = [
        'no_surat_st' => 'required|max_length[191]',
        'hal_st'      => 'permit_empty|max_length[300]'
    ];

    /**
     * Ambil semua surat + jumlah pegawai terkait
     */
    public function getAllWithPegawaiCount()
    {
        return $this->select('
                surat_tugas.*,
                COUNT(log_surattugas_pegawai.id_log_st) AS jumlah_pegawai,
                mp_user.nama_peg AS dibuat_oleh
            ')
            ->join('log_surattugas_pegawai', 'log_surattugas_pegawai.id_st = surat_tugas.id_st', 'left')
            ->join('users', 'users.id_user = surat_tugas.created_by', 'left')
            ->join('master_pegawai_duk mp_user', 'mp_user.id_peg = users.id_peg', 'left')
            ->groupBy('surat_tugas.id_st')
            ->orderBy('surat_tugas.created_at', 'DESC')
            ->get()
            ->getResultArray();
    }

    /**
     * Ambil surat tugas + pegawai dalam periode bulan/tahun tertentu
     */
    public function getSuratTugasWithPegawai($bulan = null, $tahun = null)
    {
        if ($bulan === null) {
            $bulan = date('m');
        }
        if ($tahun === null) {
            $tahun = date('Y');
        }

        return $this->select("
                surat_tugas.*,
                mp_user.nama_peg AS dibuat_oleh,
                GROUP_CONCAT(master_pegawai_duk.nip SEPARATOR '||') AS daftar_nip,
                GROUP_CONCAT(master_pegawai_duk.nama_peg SEPARATOR '||') AS daftar_nama,
                GROUP_CONCAT(ref_jurusan.nama_jurusan SEPARATOR '||') AS daftar_jurusan
            ")
            ->join('log_surattugas_pegawai', 'log_surattugas_pegawai.id_st = surat_tugas.id_st')
            ->join('master_pegawai_duk', 'master_pegawai_duk.id_peg = log_surattugas_pegawai.id_peg')
            ->join('ref_jurusan', 'ref_jurusan.id_jurusan = master_pegawai_duk.id_jurusan', 'left')
            ->join('users', 'users.id_user = surat_tugas.created_by', 'left')
            ->join('master_pegawai_duk mp_user', 'mp_user.id_peg = users.id_peg', 'left')
            ->where('MONTH(surat_tugas.tgl_surat_st)', $bulan)
            ->where('YEAR(surat_tugas.tgl_surat_st)', $tahun)
            ->groupBy('surat_tugas.id_st')
            ->orderBy('surat_tugas.created_at', 'DESC')
            ->get()
            ->getResultArray();
    }

    /**
     * Filter surat tugas berdasarkan bulan, tahun, pegawai, jurusan, nomor surat
     */
    public function getFiltered($bulan = null, $tahun = null, $pegawai = null, $jurusan = null, $nomorSurat = null)
    {
        $builder = $this->select("
                surat_tugas.*,
                mp_user.nama_peg AS dibuat_oleh,
                GROUP_CONCAT(master_pegawai_duk.id_peg SEPARATOR '||') AS daftar_idpeg,
                GROUP_CONCAT(master_pegawai_duk.nip SEPARATOR '||') AS daftar_nip,
                GROUP_CONCAT(master_pegawai_duk.nama_peg SEPARATOR '||') AS daftar_nama,
                GROUP_CONCAT(ref_jurusan.nama_jurusan SEPARATOR '||') AS daftar_jurusan
            ")
            ->join('log_surattugas_pegawai', 'log_surattugas_pegawai.id_st = surat_tugas.id_st')
            ->join('master_pegawai_duk', 'master_pegawai_duk.id_peg = log_surattugas_pegawai.id_peg')
            ->join('ref_jurusan', 'ref_jurusan.id_jurusan = master_pegawai_duk.id_jurusan', 'left')
            ->join('users', 'users.id_user = surat_tugas.created_by', 'left')
            ->join('master_pegawai_duk mp_user', 'mp_user.id_peg = users.id_peg', 'left')
            ->groupBy('surat_tugas.id_st')
            ->orderBy('surat_tugas.created_at', 'DESC');

        if (!empty($bulan)) {
            $builder->where('MONTH(surat_tugas.tgl_surat_st)', $bulan);
        }
        if (!empty($tahun)) {
            $builder->where('YEAR(surat_tugas.tgl_surat_st)', $tahun);
        }
        if (!empty($pegawai)) {
            $builder->where('master_pegawai_duk.id_peg', $pegawai);
        }
        if (!empty($jurusan)) {
            $builder->where('master_pegawai_duk.id_jurusan', $jurusan);
        }
        if (!empty($nomorSurat)) {
            $builder->like('surat_tugas.no_surat_st', $nomorSurat);
        }

        return $builder->get()->getResultArray();
    }
}
