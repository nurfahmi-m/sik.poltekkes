<?php

namespace App\Controllers;

use App\Models\MasterPegawaiDukModel;
use App\Models\PpkModel;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class LogPpk extends BaseController
{
    public function index(): string
    {
        $ppkModel     = new \App\Models\PpkModel();
        $pegawaiModel = new \App\Models\MasterPegawaiDukModel();

        $session  = session();
        $role     = $session->get('nama_role'); // pastikan ini di-set saat login
        $idPeg    = $session->get('id_peg');    // id pegawai dari users

        // Default bulan sebelumnya
        $bulanSekarang = date('n');
        $tahunSekarang = date('Y');

        if ($bulanSekarang == 1) {
            $defaultBulan = 12;
            $defaultTahun = $tahunSekarang - 1;
        } else {
            $defaultBulan = $bulanSekarang - 1;
            $defaultTahun = $tahunSekarang;
        }

        // Ambil filter dari GET
        $bulan   = $this->request->getGet('bulan') ?? $defaultBulan;
        $tahun   = $this->request->getGet('tahun') ?? $defaultTahun;
        $pegawai = $this->request->getGet('pegawai');
        $jurusan = $this->request->getGet('jurusan');

        // 🔹 Kondisi berdasarkan role
        if ($role === 'Pegawai') {
            $bulan   = null;
            $tahun   = null;
            $pegawai = $idPeg; // pastikan id_peg user aktif masuk sini
        } else {
            // Programmer, Admin, SDM_Jurusan → default bulan sebelumnya
            // (sudah ditangani di atas dengan defaultBulan/defaultTahun)
        }

        // Mapping bulan
        $bulanList = [
            1 => 'Januari',
            2 => 'Februari',
            3 => 'Maret',
            4 => 'April',
            5 => 'Mei',
            6 => 'Juni',
            7 => 'Juli',
            8 => 'Agustus',
            9 => 'September',
            10 => 'Oktober',
            11 => 'November',
            12 => 'Desember'
        ];

        $data['suratPpk']  = $ppkModel->getFiltered($bulan, $tahun, $pegawai, $jurusan);
        $data['pegawai']   = $pegawaiModel->findAll();
        $data['filter']    = [
            'bulan'   => $bulan,
            'tahun'   => $tahun,
            'pegawai' => $pegawai,
            'jurusan' => $jurusan,
        ];
        $data['bulanList'] = $bulanList;
        $data['bulanNama'] = $bulan ? ($bulanList[(int)$bulan] ?? '') : 'Semua Bulan';

        return view('log-ppk', $data);
    }

    public function update()
    {
        $request  = service('request');
        $ppkModel = new PpkModel();

        $id_log_ppk   = $request->getPost('id_log_ppk');
        $tanggalSurat = $request->getPost('tanggalSurat');
        $tahunPpk     = $request->getPost('tahunPpk');
        $bulanPpk     = $request->getPost('bulanPpk');
        $idPegawai    = $request->getPost('idPegawai');
        $persentase   = (float) $request->getPost('persentase');

        if ($persentase > 100) {
            $persentase = 100;
        }

        // Ambil data lama (buat handle lampiran lama)
        $oldData = $ppkModel->find($id_log_ppk);
        if (!$oldData) {
            return redirect()->back()->with('error', 'Data tidak ditemukan.');
        }

        // Handle lampiran baru
        $lampiranFile = $this->request->getFile('lampiran');
        $lampiranName = $oldData['lampiran_ppk'] ?? null;

        if ($lampiranFile && $lampiranFile->isValid() && !$lampiranFile->hasMoved()) {
            // Hapus lampiran lama kalau ada
            if (!empty($lampiranName) && file_exists(FCPATH . 'uploads/ppk/' . $lampiranName)) {
                unlink(FCPATH . 'uploads/ppk/' . $lampiranName);
            }

            // Upload baru
            $lampiranName = $lampiranFile->getRandomName();
            $lampiranFile->move(FCPATH . 'uploads/ppk', $lampiranName);
        }

        $data = [
            'tgl_surat_ppk'              => $tanggalSurat,
            'tahun_ppk'                  => $tahunPpk,
            'bulan_ppk'                  => $bulanPpk,
            'id_peg'                     => $idPegawai,
            'persentase_efektivitas_ppk' => $persentase,
            'lampiran_ppk'               => $lampiranName,
            'updated_by'                 => session()->get('id_user'),
        ];

        $success = $ppkModel->update($id_log_ppk, $data);

        if ($success) {
            return redirect()->back()->with('success', 'Data PPK berhasil diperbarui.');
        } else {
            $errors = $ppkModel->errors();
            return redirect()->back()->withInput()->with('error', 'Gagal memperbarui data: ' . json_encode($errors));
        }
    }

    /**
     * Autocomplete pegawai (AJAX)
     */
    public function search()
    {
        $term         = $this->request->getVar('q');
        $pegawaiModel = new MasterPegawaiDukModel();

        $result = $pegawaiModel
            ->like('nama_peg', $term)
            ->orLike('nip', $term)
            ->findAll(10);

        $data = [];
        foreach ($result as $row) {
            $data[] = [
                'id'   => $row['id_peg'],
                'text' => $row['nama_peg'] . ' (' . $row['nip'] . ')'
            ];
        }

        return $this->response->setJSON($data);
    }

    public function store()
    {
        $request    = service('request');
        $ppkModel   = new PpkModel();
        $id_log_ppk = $request->getPost('id_log_ppk');

        $tanggalSurat = $request->getPost('tanggalSurat');
        $tahunPpk     = $request->getPost('tahunPpk');
        $bulanPpk     = $request->getPost('bulanPpk');
        $idPegawai    = $request->getPost('idPegawai');
        $persentase   = (float) $request->getPost('persentase');

        if ($persentase > 100) {
            $persentase = 100;
        }

        $oldData = !empty($id_log_ppk) ? $ppkModel->find($id_log_ppk) : null;

        $lampiranFile = $this->request->getFile('lampiran');
        $lampiranName = $oldData['lampiran_ppk'] ?? null;

        if ($lampiranFile && $lampiranFile->isValid() && !$lampiranFile->hasMoved()) {
            if (!empty($lampiranName) && file_exists(FCPATH . 'uploads/ppk/' . $lampiranName)) {
                unlink(FCPATH . 'uploads/ppk/' . $lampiranName);
            }
            $lampiranName = $lampiranFile->getRandomName();
            $lampiranFile->move(FCPATH . 'uploads/ppk', $lampiranName);
        }

        $data = [
            'tgl_surat_ppk'              => $tanggalSurat,
            'tahun_ppk'                  => $tahunPpk,
            'bulan_ppk'                  => $bulanPpk,
            'id_peg'                     => $idPegawai,
            'persentase_efektivitas_ppk' => $persentase,
            'lampiran_ppk'               => $lampiranName,
        ];

        if (!empty($id_log_ppk)) {
            // 🔹 Update data lama
            $data['updated_by'] = session()->get('id_user');
            $success = $ppkModel->update($id_log_ppk, $data);
        } else {
            // 🔹 Cek apakah sudah ada PPK untuk pegawai, bulan, dan tahun ini
            $exists = $ppkModel
                ->where('id_peg', $idPegawai)
                ->where('bulan_ppk', $bulanPpk)
                ->where('tahun_ppk', $tahunPpk)
                ->first();

            if ($exists) {
                return redirect()->back()->withInput()->with('error', 'Pegawai ini sudah memiliki data PPK pada periode tersebut.');
            }

            // Simpan baru
            $data['created_by'] = session()->get('id_user');
            $success = $ppkModel->insert($data);
        }

        if ($success) {
            return redirect()->back()->with('success', 'Data PPK berhasil disimpan.');
        } else {
            $errors = $ppkModel->errors();
            return redirect()->back()->withInput()->with('error', 'Gagal simpan data: ' . json_encode($errors));
        }
    }

    public function delete($id_log_ppk = null)
    {
        if (!$this->request->isAJAX()) {
            return $this->response->setStatusCode(403)->setJSON(['message' => 'Forbidden']);
        }

        $ppkModel = new PpkModel();
        $data     = $ppkModel->find($id_log_ppk);

        if (!$data) {
            return $this->response->setStatusCode(404)->setJSON(['message' => 'Data tidak ditemukan']);
        }

        // Hapus file lampiran (kalau ada)
        if (!empty($data['lampiran_ppk'])) {
            $filePath = FCPATH . 'uploads/ppk/' . $data['lampiran_ppk'];
            if (file_exists($filePath)) {
                unlink($filePath);
            }
        }

        // Hapus record dari DB
        $ppkModel->delete($id_log_ppk);

        return $this->response->setJSON(['message' => 'Data berhasil dihapus']);
    }

    public function export()
    {
        $bulan   = $this->request->getGet('bulan');
        $tahun   = $this->request->getGet('tahun');
        $pegawai = $this->request->getGet('pegawai');
        $jurusan = $this->request->getGet('jurusan');

        $ppkModel = new \App\Models\PpkModel();
        $dataPPK  = $ppkModel->getFiltered($bulan, $tahun, $pegawai, $jurusan);

        if (empty($dataPPK)) {
            return redirect()->back()->with('error', 'Tidak ada data untuk diexport.');
        }

        $spreadsheet = new \PhpOffice\PhpSpreadsheet\Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setCellValue('A1', 'Tanggal Surat');
        $sheet->setCellValue('B1', 'Nama Pegawai');
        $sheet->setCellValue('C1', 'Jurusan');
        $sheet->setCellValue('D1', 'Persentase Efektivitas');
        $sheet->setCellValue('E1', 'Dibuat Oleh');
        $sheet->setCellValue('F1', 'Diubah Oleh');
        $sheet->setCellValue('G1', 'Lampiran');

        $row = 2;
        foreach ($dataPPK as $d) {
            $sheet->setCellValue('A' . $row, $d['tgl_surat_ppk']);
            $sheet->setCellValue('B' . $row, $d['nama_peg']);
            $sheet->setCellValue('C' . $row, $d['jurusan']);
            $sheet->setCellValue('D' . $row, $d['persentase_efektivitas_ppk']);
            $sheet->setCellValue('E' . $row, $d['dibuat_oleh']);
            $sheet->setCellValue('F' . $row, $d['diubah_oleh']);
            $sheet->setCellValue('G' . $row, $d['lampiran_ppk']);
            $row++;
        }

        $filename = 'Data_PPK_' . ($bulan ?: 'Semua') . '_' . ($tahun ?: 'Semua') . '.xlsx';
        $writer = new \PhpOffice\PhpSpreadsheet\Writer\Xlsx($spreadsheet);

        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        header('Cache-Control: max-age=0');

        $writer->save('php://output');
        exit;
    }
}
