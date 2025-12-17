<?php

namespace App\Controllers;

use App\Models\MasterPegawaiDukModel;

class PresensiPegawai extends BaseController
{
    public function index()
    {
        $id_peg = $this->request->getGet('id_peg');
        $bulan = $this->request->getGet('bulan') ?? date('m');
        $tahun = $this->request->getGet('tahun') ?? date('Y');

        $data['pegawaiInfo'] = [];
        $data['presensiPegawai'] = [];

        if ($id_peg) {
            $db = \Config\Database::connect();

            // 🔹 Ambil info pegawai
            $pegawai = $db->table('master_pegawai_duk m')
                ->select('m.id_peg, m.nama_peg, m.nip, j.nama_jurusan')
                ->join('ref_jurusan j', 'm.id_jurusan = j.id_jurusan', 'left')
                ->where('m.id_peg', $id_peg)
                ->get()
                ->getRowArray();

            $data['pegawaiInfo'] = $pegawai;

            // 🔹 Hitung jumlah hari dalam bulan
            $daysInMonth = cal_days_in_month(CAL_GREGORIAN, $bulan, $tahun);

            // 🔹 Buat array tanggal 1–30/31
            $tanggalLengkap = [];
            for ($i = 1; $i <= $daysInMonth; $i++) {
                $tanggalLengkap[] = sprintf('%04d-%02d-%02d', $tahun, $bulan, $i);
            }

            // 🔹 Ambil data presensi yang ada
            $presensi = $db->table('presensi_pegawai p')
                ->select('p.*, DAYNAME(p.tanggal) as hari')
                ->where('p.id_peg', $id_peg)
                ->where('MONTH(p.tanggal)', $bulan)
                ->where('YEAR(p.tanggal)', $tahun)
                ->get()
                ->getResultArray();

            // 🔹 Index berdasarkan tanggal
            $presensiIndexed = [];
            foreach ($presensi as $p) {
                $presensiIndexed[$p['tanggal']] = $p;
            }

            // 🔹 Gabungkan data presensi dengan tanggal kosong
            foreach ($tanggalLengkap as $tgl) {
                $hariInggris = date('l', strtotime($tgl));
                $hari = $hariInggris; // simpan hari aslinya (untuk terjemahan nanti)

                // Tentukan apakah hari ini weekend
                $isWeekend = in_array($hariInggris, ['Saturday', 'Sunday']);

                // Ambil data presensi (kalau ada)
                $presensi = $presensiIndexed[$tgl] ?? null;

                // Tentukan status
                if ($presensi) {
                    $status = $presensi['status'];
                } elseif ($isWeekend) {
                    $status = 'Libur';
                } else {
                    $status = 'Belum Absen';
                }

                $data['presensiPegawai'][] = [
                    'hari'         => $hari,
                    'tanggal'      => $tgl,
                    'awal_tugas'   => $presensi['awal_tugas'] ?? null,
                    'akhir_tugas'  => $presensi['akhir_tugas'] ?? null,
                    'jam_masuk'    => $presensi['jam_masuk'] ?? '-',
                    'jam_keluar'   => $presensi['jam_keluar'] ?? '-',
                    'terlambat'    => $presensi['terlambat'] ?? '-',
                    'pulang_awal'  => $presensi['pulang_awal'] ?? '-',
                    'waktu_lembur' => $presensi['waktu_lembur'] ?? '-',
                    'waktu_kerja'  => $presensi['waktu_kerja'] ?? '-',
                    'status'       => $status,
                    'lama_hadir'   => $presensi['lama_hadir'] ?? '-',
                    'keterangan'   => $presensi['keterangan'] ?? '-',
                ];
            }
        }

        // 🔹 Kirim juga filter biar form tetap terisi
        $data['id_peg'] = $id_peg;
        $data['bulan'] = $bulan;
        $data['tahun'] = $tahun;

        return view('presensi-pegawai', $data);
    }




    public function search()
    {
        $term = trim($this->request->getGet('q'));
        $results = [];

        if (!empty($term)) {
            $pegawaiModel = new \App\Models\MasterPegawaiDukModel();

            $pegawai = $pegawaiModel
                ->select('id_peg, nama_peg, nip, jabatan')
                ->groupStart()
                ->like('nama_peg', $term)
                ->orLike('nip', $term)
                ->groupEnd()
                ->orderBy('nama_peg', 'ASC')
                ->limit(20)
                ->findAll();

            foreach ($pegawai as $p) {
                $results[] = [
                    'id'       => $p['id_peg'],
                    'text'     => $p['nama_peg'],       // Select2 expects this key
                    'nama'     => $p['nama_peg'],
                    'nip'      => $p['nip'] ?? '-',
                    'jabatan'  => $p['jabatan'] ?? '-',
                ];
            }
        }

        return $this->response->setJSON($results);
    }
}
