<?php

namespace App\Models;

use CodeIgniter\Model;

class PresensiPegawaiModel extends Model
{
    protected $table            = 'presensi_pegawai';
    protected $primaryKey       = 'id_presensi';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';

    protected $allowedFields = [
        'id_peg',
        'tanggal',
        'hari',
        'awal_tugas',
        'akhir_tugas',
        'jam_masuk',
        'jam_keluar',
        'terlambat',
        'pulang_awal',
        'waktu_lembur',
        'waktu_kerja',
        'lama_hadir',
        'status',
        'keterangan',
        'device_id',
        'lokasi_masuk',
        'lokasi_keluar',
        'created_at',
        'updated_at'
    ];

    protected $useTimestamps = true; // otomatis isi created_at & updated_at

    /**
     * Ambil semua data presensi dengan data pegawai & jurusan
     */
    public function getAllPresensi()
    {
        return $this->select('
                presensi_pegawai.*,
                master_pegawai_duk.nip,
                master_pegawai_duk.nama_peg,
                ref_jurusan.nama_jurusan AS jurusan
            ')
            ->join('master_pegawai_duk', 'master_pegawai_duk.id_peg = presensi_pegawai.id_peg', 'left')
            ->join('ref_jurusan', 'ref_jurusan.id_jurusan = master_pegawai_duk.id_jurusan', 'left')
            ->orderBy('presensi_pegawai.tanggal', 'DESC')
            ->findAll();
    }

    /**
     * Ambil presensi berdasarkan id pegawai (riwayat pegawai)
     */
    public function getByPegawai($id_peg)
    {
        return $this->select('
                presensi_pegawai.*,
                master_pegawai_duk.nip,
                master_pegawai_duk.nama_peg,
                ref_jurusan.nama_jurusan AS jurusan
            ')
            ->join('master_pegawai_duk', 'master_pegawai_duk.id_peg = presensi_pegawai.id_peg', 'left')
            ->join('ref_jurusan', 'ref_jurusan.id_jurusan = master_pegawai_duk.id_jurusan', 'left')
            ->where('presensi_pegawai.id_peg', $id_peg)
            ->orderBy('presensi_pegawai.tanggal', 'DESC')
            ->findAll();
    }

    /**
     * Ambil presensi berdasarkan tanggal (misal untuk rekap harian)
     */
    public function getByTanggal($tanggal)
    {
        return $this->select('
                presensi_pegawai.*,
                master_pegawai_duk.nip,
                master_pegawai_duk.nama_peg,
                ref_jurusan.nama_jurusan AS jurusan
            ')
            ->join('master_pegawai_duk', 'master_pegawai_duk.id_peg = presensi_pegawai.id_peg', 'left')
            ->join('ref_jurusan', 'ref_jurusan.id_jurusan = master_pegawai_duk.id_jurusan', 'left')
            ->where('presensi_pegawai.tanggal', $tanggal)
            ->orderBy('master_pegawai_duk.nama_peg', 'ASC')
            ->findAll();
    }

    /**
     * Cek apakah pegawai sudah absen pada tanggal tertentu
     */
    public function checkPresensi($id_peg, $tanggal)
    {
        return $this->where([
            'id_peg' => $id_peg,
            'tanggal' => $tanggal
        ])
            ->first();
    }
}
