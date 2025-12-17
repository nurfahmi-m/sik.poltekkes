<?php

namespace App\Models;

use CodeIgniter\Model;

class SuratCutiModel extends Model
{
    protected $table            = 'surat_cuti';
    protected $primaryKey       = 'id_cuti';
    protected $useAutoIncrement = true;

    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;

    protected $allowedFields    = [
        'tgl_surat_cuti',
        'no_surat_cuti',
        'id_peg',
        'id_jenis_cuti',
        'lama_cuti',
        'satuan_cuti',
        'tgl_mulai_cuti',
        'tgl_akhir_cuti',
        'alamat_cuti',
        'alasan_cuti',
        'lampiran_cuti',
        'keterangan_cuti',
        'created_by',
        'updated_by',
    ];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    /**
     * Ambil data surat cuti dengan filter bulan, tahun, dan pegawai
     */
    public function getFiltered($jenisCuti = null, $bulan = null, $tahun = null, $pegawai = null, $jurusan = null, $nomorsuratcuti = null)
    {
        $builder = $this->db->table($this->table)
            ->select('
                surat_cuti.*,
                master_pegawai_duk.nama_peg,
                master_pegawai_duk.nip,
                ref_jurusan.nama_jurusan,
                jenis_cuti.id_jenis_cuti,
                jenis_cuti.nama_jenis_cuti,
                u.username,
                p.nama_peg AS dibuat_oleh
            ')
            ->join('master_pegawai_duk', 'master_pegawai_duk.id_peg = surat_cuti.id_peg', 'left')
            ->join('ref_jurusan', 'ref_jurusan.id_jurusan = master_pegawai_duk.id_jurusan', 'left')
            ->join('jenis_cuti', 'jenis_cuti.id_jenis_cuti = surat_cuti.id_jenis_cuti', 'left')
            ->join('users u', 'u.id_user = surat_cuti.created_by', 'left')
            ->join('master_pegawai_duk p', 'p.id_peg = u.id_peg', 'left');

        if ($jenisCuti) {
            $builder->where('surat_cuti.id_jenis_cuti', $jenisCuti);
        }

        if ($bulan) {
            $builder->where('MONTH(surat_cuti.tgl_surat_cuti)', $bulan);
        }

        if ($tahun) {
            $builder->where('YEAR(surat_cuti.tgl_surat_cuti)', $tahun);
        }

        if ($pegawai) {
            $builder->where('surat_cuti.id_peg', $pegawai);
        }

        if ($jurusan) {
            $builder->where('master_pegawai_duk.id_jurusan', $jurusan);
        }

        if ($nomorsuratcuti) {
            $builder->like('surat_cuti.no_surat_cuti', $nomorsuratcuti);
        }

        return $builder->orderBy('surat_cuti.tgl_surat_cuti', 'DESC')->get()->getResultArray();
    }
}
