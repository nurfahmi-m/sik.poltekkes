<?php

namespace App\Controllers;

use CodeIgniter\RESTful\ResourceController;

class PresensiApi extends ResourceController
{
    protected $format = 'json';

    // ✅ STANDAR BAKU: Terlambat jika tidak absen masuk
    const TERLAMBAT_TIDAK_MASUK = '01:31:00';

    /**
     * ========================================
     * 📍 ABSEN MASUK
     * ========================================
     * POST /api/absen-masuk
     * Headers: Authorization: Bearer {token}
     * Body: device_id, lokasi_masuk
     */
    public function absenMasuk()
    {
        // Validasi token
        $token = $this->request->getHeaderLine('Authorization');
        $token = str_replace('Bearer ', '', $token);

        if (empty($token)) {
            return $this->respond([
                'success' => false,
                'message' => 'Token tidak ditemukan'
            ], 401);
        }

        $userModel = new \App\Models\UserModel();
        $user = $userModel->getUserByToken($token);

        if (!$user) {
            return $this->respond([
                'success' => false,
                'message' => 'Token tidak valid'
            ], 401);
        }

        // Validasi input
        $rules = [
            'device_id' => [
                'rules' => 'required',
                'errors' => ['required' => 'Device ID tidak boleh kosong']
            ],
            'lokasi_masuk' => [
                'rules' => 'required',
                'errors' => ['required' => 'Lokasi tidak boleh kosong']
            ],
        ];

        if (!$this->validate($rules)) {
            return $this->respond([
                'success' => false,
                'message' => 'Validasi gagal',
                'errors' => $this->validator->getErrors()
            ], 200);
        }

        $db = \Config\Database::connect();
        $tanggalHariIni = date('Y-m-d');
        $jamMasuk = date('H:i:s');

        // Cek apakah sudah absen masuk hari ini
        $cekAbsen = $db->table('presensi_pegawai')
            ->where('id_peg', $user['id_peg'])
            ->where('tanggal', $tanggalHariIni)
            ->get()
            ->getRowArray();

        if ($cekAbsen && $cekAbsen['jam_masuk'] != null) {
            return $this->respond([
                'success' => false,
                'message' => 'Anda sudah absen masuk hari ini',
                'data' => [
                    'jam_masuk' => $cekAbsen['jam_masuk']
                ]
            ], 200);
        }

        // Tentukan awal_tugas dan akhir_tugas berdasarkan hari
        $hari = date('l'); // Nama hari dalam bahasa Inggris
        $awalTugas = '07:30:00';
        $akhirTugas = ($hari === 'Friday') ? '16:30:00' : '16:00:00';

        // Hitung terlambat
        $terlambat = null;
        if ($jamMasuk > $awalTugas) {
            $terlambat = $this->hitungSelisihWaktu($awalTugas, $jamMasuk);
        }

        // Data yang akan disimpan
        $dataPresensi = [
            'id_peg' => $user['id_peg'],
            'tanggal' => $tanggalHariIni,
            'hari' => $hari,
            'awal_tugas' => $awalTugas,
            'akhir_tugas' => $akhirTugas,
            'jam_masuk' => $jamMasuk,
            'terlambat' => $terlambat,
            'status' => 'Hadir',
            'device_id' => $this->request->getVar('device_id'),
            'lokasi_masuk' => $this->request->getVar('lokasi_masuk'),
            'created_at' => date('Y-m-d H:i:s'),
        ];

        // Simpan ke database
        if ($cekAbsen) {
            // Update jika sudah ada record (tapi belum absen masuk)
            $db->table('presensi_pegawai')
                ->where('id_presensi', $cekAbsen['id_presensi'])
                ->update($dataPresensi);
        } else {
            // Insert baru
            $db->table('presensi_pegawai')->insert($dataPresensi);
        }

        return $this->respond([
            'success' => true,
            'message' => 'Absen masuk berhasil',
            'data' => [
                'tanggal' => $tanggalHariIni,
                'hari' => $this->terjemahkanHari($hari),
                'jam_masuk' => $jamMasuk,
                'awal_tugas' => $awalTugas,
                'terlambat' => $terlambat ?? '00:00:00',
                'status_terlambat' => $terlambat ? true : false
            ]
        ], 200);
    }

    /**
     * ========================================
     * 🚪 ABSEN PULANG (DENGAN STANDAR BAKU)
     * ========================================
     * POST /api/absen-pulang
     * Headers: Authorization: Bearer {token}
     * Body: device_id, lokasi_keluar
     */
    public function absenPulang()
    {
        // Validasi token
        $token = $this->request->getHeaderLine('Authorization');
        $token = str_replace('Bearer ', '', $token);

        if (empty($token)) {
            return $this->respond([
                'success' => false,
                'message' => 'Token tidak ditemukan'
            ], 401);
        }

        $userModel = new \App\Models\UserModel();
        $user = $userModel->getUserByToken($token);

        if (!$user) {
            return $this->respond([
                'success' => false,
                'message' => 'Token tidak valid'
            ], 401);
        }

        // Validasi input
        $rules = [
            'device_id' => [
                'rules' => 'required',
                'errors' => ['required' => 'Device ID tidak boleh kosong']
            ],
            'lokasi_keluar' => [
                'rules' => 'required',
                'errors' => ['required' => 'Lokasi tidak boleh kosong']
            ],
        ];

        if (!$this->validate($rules)) {
            return $this->respond([
                'success' => false,
                'message' => 'Validasi gagal',
                'errors' => $this->validator->getErrors()
            ], 200);
        }

        $db = \Config\Database::connect();
        $tanggalHariIni = date('Y-m-d');
        $jamKeluar = date('H:i:s');

        // Cek apakah sudah ada record hari ini
        $cekAbsen = $db->table('presensi_pegawai')
            ->where('id_peg', $user['id_peg'])
            ->where('tanggal', $tanggalHariIni)
            ->get()
            ->getRowArray();

        // ========================================
        // CASE 1: BELUM ADA RECORD SAMA SEKALI
        // ========================================
        if (!$cekAbsen) {
            $hari = date('l');
            $awalTugas = '07:30:00';
            $akhirTugas = ($hari === 'Friday') ? '16:30:00' : '16:00:00';

            // ✅ STANDAR BAKU: Terlambat FIXED = 01:31
            $terlambat = self::TERLAMBAT_TIDAK_MASUK;

            // ✅ Hitung Jam Masuk Asumsi = Awal Tugas + Terlambat
            $jamMasukAsumsi = $this->tambahWaktu($awalTugas, $terlambat);
            // Hasil: 07:30:00 + 01:31:00 = 09:01:00

            // ✅ Hitung Lama Hadir = Jam Keluar - Jam Masuk Asumsi
            $lamaHadir = $this->hitungSelisihWaktu($jamMasukAsumsi, $jamKeluar);

            // ✅ Hitung Pulang Awal (jika pulang sebelum akhir tugas)
            $pulangAwal = null;
            if ($jamKeluar < $akhirTugas) {
                $pulangAwal = $this->hitungSelisihWaktu($jamKeluar, $akhirTugas);
            }

            // ✅ Waktu Kerja = Lama Hadir (karena tidak ada jam masuk real)
            $waktuKerja = $lamaHadir;

            $dataPresensi = [
                'id_peg' => $user['id_peg'],
                'tanggal' => $tanggalHariIni,
                'hari' => $hari,
                'awal_tugas' => $awalTugas,
                'akhir_tugas' => $akhirTugas,
                'jam_masuk' => null,
                'jam_keluar' => $jamKeluar,
                'terlambat' => $terlambat,
                'pulang_awal' => $pulangAwal,
                'waktu_lembur' => null,
                'waktu_kerja' => $waktuKerja,
                'lama_hadir' => $lamaHadir,
                'status' => 'Pulang Tanpa Masuk',
                'device_id' => $this->request->getVar('device_id'),
                'lokasi_keluar' => $this->request->getVar('lokasi_keluar'),
                'created_at' => date('Y-m-d H:i:s'),
            ];

            $db->table('presensi_pegawai')->insert($dataPresensi);

            return $this->respond([
                'success' => true,
                'message' => 'Absen pulang berhasil (Tanpa absen masuk)',
                'data' => [
                    'tanggal' => $tanggalHariIni,
                    'hari' => $this->terjemahkanHari($hari),
                    'jam_keluar' => $jamKeluar,
                    'jam_masuk' => null,
                    'jam_masuk_asumsi' => $jamMasukAsumsi,
                    'akhir_tugas' => $akhirTugas,
                    'terlambat' => $terlambat,
                    'pulang_awal' => $pulangAwal ?? '00:00:00',
                    'waktu_lembur' => null,
                    'waktu_kerja' => $waktuKerja,
                    'lama_hadir' => $lamaHadir,
                    'status_terlambat' => true,
                    'status_pulang_awal' => $pulangAwal ? true : false,
                    'status_lembur' => false,
                    'catatan' => 'Terlambat 01:31 (Standar baku tidak absen masuk)'
                ]
            ], 200);
        }

        // ========================================
        // CASE 2: SUDAH ADA RECORD TAPI BELUM ABSEN MASUK
        // ========================================
        if ($cekAbsen['jam_masuk'] == null) {
            // ✅ STANDAR BAKU: Terlambat FIXED = 01:31
            $terlambat = self::TERLAMBAT_TIDAK_MASUK;

            // ✅ Hitung Jam Masuk Asumsi
            $jamMasukAsumsi = $this->tambahWaktu($cekAbsen['awal_tugas'], $terlambat);

            // ✅ Hitung Lama Hadir = Jam Keluar - Jam Masuk Asumsi
            $lamaHadir = $this->hitungSelisihWaktu($jamMasukAsumsi, $jamKeluar);

            // ✅ Hitung Pulang Awal
            $pulangAwal = null;
            if ($jamKeluar < $cekAbsen['akhir_tugas']) {
                $pulangAwal = $this->hitungSelisihWaktu($jamKeluar, $cekAbsen['akhir_tugas']);
            }

            // ✅ Waktu Kerja = Lama Hadir
            $waktuKerja = $lamaHadir;

            $dataUpdate = [
                'jam_keluar' => $jamKeluar,
                'terlambat' => $terlambat,
                'pulang_awal' => $pulangAwal,
                'waktu_kerja' => $waktuKerja,
                'lama_hadir' => $lamaHadir,
                'status' => 'Pulang Tanpa Masuk',
                'lokasi_keluar' => $this->request->getVar('lokasi_keluar'),
                'updated_at' => date('Y-m-d H:i:s'),
            ];

            $db->table('presensi_pegawai')
                ->where('id_presensi', $cekAbsen['id_presensi'])
                ->update($dataUpdate);

            return $this->respond([
                'success' => true,
                'message' => 'Absen pulang berhasil (Tanpa absen masuk)',
                'data' => [
                    'tanggal' => $tanggalHariIni,
                    'hari' => $this->terjemahkanHari($cekAbsen['hari']),
                    'jam_keluar' => $jamKeluar,
                    'jam_masuk' => null,
                    'jam_masuk_asumsi' => $jamMasukAsumsi,
                    'akhir_tugas' => $cekAbsen['akhir_tugas'],
                    'terlambat' => $terlambat,
                    'pulang_awal' => $pulangAwal ?? '00:00:00',
                    'waktu_lembur' => null,
                    'waktu_kerja' => $waktuKerja,
                    'lama_hadir' => $lamaHadir,
                    'status_terlambat' => true,
                    'status_pulang_awal' => $pulangAwal ? true : false,
                    'status_lembur' => false,
                    'catatan' => 'Terlambat 01:31 (Standar baku tidak absen masuk)'
                ]
            ], 200);
        }

        // ========================================
        // CASE 3: SUDAH ABSEN MASUK (PROSES NORMAL)
        // ========================================
        $isUpdate = false;
        $jamKeluarSebelumnya = null;
        if ($cekAbsen['jam_keluar'] != null) {
            $isUpdate = true;
            $jamKeluarSebelumnya = $cekAbsen['jam_keluar'];
        }

        // ✅ Hitung Lama Hadir = Jam Keluar - Jam Masuk (MURNI)
        $lamaHadir = $this->hitungSelisihWaktu(
            $cekAbsen['jam_masuk'],
            $jamKeluar
        );

        // ✅ Hitung Pulang Awal (jika pulang sebelum akhir tugas)
        $pulangAwal = null;
        if ($jamKeluar < $cekAbsen['akhir_tugas']) {
            $pulangAwal = $this->hitungSelisihWaktu($jamKeluar, $cekAbsen['akhir_tugas']);
        }

        // ✅ Hitung Waktu Kerja berdasarkan rumus: 08:30 - Terlambat - Pulang Awal
        // Durasi normal kerja (08:30 untuk Senin-Kamis, 09:00 untuk Jumat)
        $durasiNormalJam = ($cekAbsen['hari'] === 'Friday') ? 9 : 8.5;
        $waktuKerjaNormalDetik = $durasiNormalJam * 3600;

        // Kurangi dengan terlambat
        $terlambatDetik = 0;
        if ($cekAbsen['terlambat']) {
            $terlambatDetik = strtotime($cekAbsen['terlambat']) - strtotime('TODAY');
        }
        $waktuKerjaDetik = $waktuKerjaNormalDetik - $terlambatDetik;

        // Kurangi dengan pulang awal (jika ada)
        if ($pulangAwal) {
            $pulangAwalDetik = strtotime($pulangAwal) - strtotime('TODAY');
            $waktuKerjaDetik -= $pulangAwalDetik;
        }

        // Pastikan tidak negatif
        if ($waktuKerjaDetik < 0) {
            $waktuKerjaDetik = 0;
        }

        $waktuKerja = gmdate('H:i:s', $waktuKerjaDetik);

        // ✅ Hitung Waktu Lembur (jika ada)
        $waktuLembur = null;
        if ($jamKeluar > $cekAbsen['akhir_tugas']) {
            $waktuLembur = $this->hitungSelisihWaktu($cekAbsen['akhir_tugas'], $jamKeluar);
        }

        // Update data presensi
        $dataUpdate = [
            'jam_keluar' => $jamKeluar,
            'pulang_awal' => $pulangAwal,
            'waktu_lembur' => $waktuLembur,
            'waktu_kerja' => $waktuKerja,
            'lama_hadir' => $lamaHadir,
            'status' => 'Hadir',
            'lokasi_keluar' => $this->request->getVar('lokasi_keluar'),
            'updated_at' => date('Y-m-d H:i:s'),
        ];

        $db->table('presensi_pegawai')
            ->where('id_presensi', $cekAbsen['id_presensi'])
            ->update($dataUpdate);

        return $this->respond([
            'success' => true,
            'message' => $isUpdate ? 'Absen pulang berhasil diperbarui' : 'Absen pulang berhasil',
            'data' => [
                'tanggal' => $tanggalHariIni,
                'hari' => $this->terjemahkanHari($cekAbsen['hari']),
                'jam_keluar' => $jamKeluar,
                'jam_keluar_sebelumnya' => $jamKeluarSebelumnya,
                'akhir_tugas' => $cekAbsen['akhir_tugas'],
                'pulang_awal' => $pulangAwal ?? '00:00:00',
                'waktu_lembur' => $waktuLembur ?? '00:00:00',
                'waktu_kerja' => $waktuKerja,
                'lama_hadir' => $lamaHadir,
                'status_pulang_awal' => $pulangAwal ? true : false,
                'status_lembur' => $waktuLembur ? true : false,
                'is_update' => $isUpdate
            ]
        ], 200);
    }

    /**
     * ========================================
     * 📊 GET RIWAYAT ABSENSI
     * ========================================
     * GET /api/riwayat-absensi?bulan=12&tahun=2024
     * Headers: Authorization: Bearer {token}
     */
    public function riwayatAbsensi()
    {
        // Validasi token
        $token = $this->request->getHeaderLine('Authorization');
        $token = str_replace('Bearer ', '', $token);

        if (empty($token)) {
            return $this->respond([
                'success' => false,
                'message' => 'Token tidak ditemukan'
            ], 401);
        }

        $userModel = new \App\Models\UserModel();
        $user = $userModel->getUserByToken($token);

        if (!$user) {
            return $this->respond([
                'success' => false,
                'message' => 'Token tidak valid'
            ], 401);
        }

        $bulan = $this->request->getGet('bulan') ?? date('m');
        $tahun = $this->request->getGet('tahun') ?? date('Y');

        $db = \Config\Database::connect();

        // Ambil data presensi
        $presensi = $db->table('presensi_pegawai')
            ->where('id_peg', $user['id_peg'])
            ->where('MONTH(tanggal)', $bulan)
            ->where('YEAR(tanggal)', $tahun)
            ->orderBy('tanggal', 'DESC')
            ->get()
            ->getResultArray();

        // Format data untuk response
        $riwayat = [];
        foreach ($presensi as $p) {
            $riwayat[] = [
                'tanggal' => $p['tanggal'],
                'hari' => $this->terjemahkanHari($p['hari']),
                'awal_tugas' => $p['awal_tugas'] ?? '-',
                'akhir_tugas' => $p['akhir_tugas'] ?? '-',
                'jam_masuk' => $p['jam_masuk'] ?? '-',
                'jam_keluar' => $p['jam_keluar'] ?? '-',
                'terlambat' => $p['terlambat'] ?? '00:00:00',
                'pulang_awal' => $p['pulang_awal'] ?? '00:00:00',
                'waktu_lembur' => $p['waktu_lembur'] ?? '00:00:00',
                'waktu_kerja' => $p['waktu_kerja'] ?? '-',
                'lama_hadir' => $p['lama_hadir'] ?? '-',
                'status' => $p['status'],
                'keterangan' => $p['keterangan'] ?? '-',
            ];
        }

        return $this->respond([
            'success' => true,
            'message' => 'Data riwayat absensi berhasil diambil',
            'data' => [
                'bulan' => $bulan,
                'tahun' => $tahun,
                'total_data' => count($riwayat),
                'riwayat' => $riwayat
            ]
        ], 200);
    }

    /**
     * ========================================
     * 🕐 HELPER: Hitung Selisih Waktu
     * ========================================
     */
    private function hitungSelisihWaktu($waktuAwal, $waktuAkhir)
    {
        $awal = strtotime($waktuAwal);
        $akhir = strtotime($waktuAkhir);
        $selisih = abs($akhir - $awal);

        $jam = floor($selisih / 3600);
        $menit = floor(($selisih % 3600) / 60);
        $detik = $selisih % 60;

        return sprintf('%02d:%02d:%02d', $jam, $menit, $detik);
    }

    /**
     * ========================================
     * ➕ HELPER: Tambah Waktu
     * ========================================
     */
    private function tambahWaktu($waktu, $durasi)
    {
        $waktuTimestamp = strtotime($waktu);
        $durasiDetik = strtotime($durasi) - strtotime('TODAY');
        $hasil = $waktuTimestamp + $durasiDetik;
        
        return date('H:i:s', $hasil);
    }

    /**
     * ========================================
     * 🌍 HELPER: Terjemahkan Hari
     * ========================================
     */
    private function terjemahkanHari($hari)
    {
        $terjemahan = [
            'Monday' => 'Senin',
            'Tuesday' => 'Selasa',
            'Wednesday' => 'Rabu',
            'Thursday' => 'Kamis',
            'Friday' => 'Jumat',
            'Saturday' => 'Sabtu',
            'Sunday' => 'Minggu',
        ];

        return $terjemahan[$hari] ?? $hari;
    }
}