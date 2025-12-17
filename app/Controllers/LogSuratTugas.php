<?php

namespace App\Controllers;

use App\Models\SuratTugasModel;
use App\Models\LogSuratTugasPegawaiModel;
use App\Models\MasterPegawaiDukModel;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class LogSuratTugas extends BaseController
{
    /**
     * Halaman utama log surat tugas (dengan filter)
     */
    public function index(): string
    {
        $suratTugasModel = new SuratTugasModel();
        $pegawaiModel    = new MasterPegawaiDukModel();

        // Ambil filter dari GET
        $bulan      = $this->request->getGet('bulan') ?? date('n'); // pakai 'n' biar 1-12 (tanpa leading zero)
        $tahun      = $this->request->getGet('tahun') ?? date('Y');
        $pegawai    = $this->request->getGet('pegawai');
        $jurusan    = $this->request->getGet('jurusan');
        $nomorSurat = $this->request->getGet('nomorSurat');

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

        // Data utama
        $data['suratTugas'] = $suratTugasModel->getFiltered($bulan, $tahun, $pegawai, $jurusan, $nomorSurat);

        // Data tambahan untuk form filter
        $data['pegawai'] = $pegawaiModel->getPegawaiAktif();
        $data['filter']  = [
            'bulan'   => $bulan,
            'tahun'   => $tahun,
            'pegawai' => $pegawai,
            'jurusan' => $jurusan,
        ];
        $data['bulanList'] = $bulanList;
        $data['bulanNama'] = $bulanList[(int) $bulan] ?? '';

        return view('log-surat-tugas', $data);
    }


    /**
     * Select2 Ajax search pegawai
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

    /**
     * Simpan surat tugas baru
     */
    public function store()
    {
        $suratTugasModel = new SuratTugasModel();
        $logModel        = new LogSuratTugasPegawaiModel();

        $noSurat = $this->request->getPost('nomorSurat');

        // Cek nomor surat duplikat
        if ($suratTugasModel->where('no_surat_st', $noSurat)->countAllResults() > 0) {
            return redirect()->to('/log-surat-tugas')
                ->with('error', 'Nomor surat sudah terdaftar, gunakan nomor lain.')
                ->withInput();
        }

        // Validasi lampiran
        $lampiran     = $this->request->getFile('lampiran');
        $lampiranName = null;

        if ($lampiran && $lampiran->isValid() && !$lampiran->hasMoved()) {
            if ($lampiran->getClientMimeType() !== 'application/pdf') {
                return redirect()->to('/log-surat-tugas')
                    ->with('error', 'Lampiran harus berupa file PDF.')
                    ->withInput();
            }

            if ($lampiran->getSize() > 1024 * 1024) { // max 1 MB
                return redirect()->to('/log-surat-tugas')
                    ->with('error', 'Ukuran lampiran maksimal 1 MB.')
                    ->withInput();
            }

            $lampiranName = uniqid('lampiran_') . '.pdf';
            $lampiran->move(FCPATH . 'uploads/lampiran', $lampiranName);
        }

        // Data surat tugas
        $dataSurat = [
            'tgl_surat_st'            => $this->request->getPost('tglSurat'),
            'no_surat_st'             => $this->request->getPost('nomorSurat'),
            'tgl_pelaksanaan_st'      => $this->request->getPost('tglPelaksanaan'),
            'tgl_akhirpelaksanaan_st' => $this->request->getPost('tglAkhir'),
            'kota_st'                 => $this->request->getPost('kota'),
            'biaya_st'                => $this->request->getPost('sumberBiaya'),
            'kehadiran_st'            => $this->request->getPost('kehadiran'),
            'hal_st'                  => $this->request->getPost('hal'),
            'lampiran_st'             => $lampiranName,
            'keterangan_st'           => $this->request->getPost('keterangan'),
            'created_by'              => session()->get('id_user'), // ✅ tracking user pembuat
        ];

        // Simpan surat
        if (!$suratTugasModel->save($dataSurat)) {
            return redirect()->to('/log-surat-tugas')
                ->with('errors', $suratTugasModel->errors())
                ->withInput();
        }

        $id_st = $suratTugasModel->getInsertID();

        // Simpan relasi pegawai
        $pegawai = $this->request->getPost('pegawai');
        if (!empty($pegawai)) {
            $rows = array_map(fn($id_peg) => [
                'id_st'  => $id_st,
                'id_peg' => $id_peg,
            ], $pegawai);

            $logModel->insertBatchRelasi($rows);
        }

        return redirect()->to('/log-surat-tugas')->with('success', 'Surat Tugas berhasil disimpan.');
    }

    /**
     * Update surat tugas
     */
    public function update($id_st)
    {
        $validationRules = [
            'tglSurat'       => 'required|valid_date',
            'nomorSurat'     => 'required',
            'tglPelaksanaan' => 'required|valid_date',
            'tglAkhir'       => 'required|valid_date',
            'kota'           => 'required',
            'sumberBiaya'    => 'required',
            'kehadiran'      => 'required',
            'hal'            => 'permit_empty|max_length[300]',
            'keterangan'     => 'permit_empty',
            'pegawai'        => 'required',
            'lampiran'       => 'permit_empty|max_size[lampiran,1024]|mime_in[lampiran,application/pdf]'
        ];

        if (!$this->validate($validationRules)) {
            return redirect()->back()->with('errors', $this->validator->getErrors())->withInput();
        }

        $suratTugasModel = new SuratTugasModel();

        // Cek duplikat nomor surat
        $noSurat  = $this->request->getPost('nomorSurat');
        $existing = $suratTugasModel->where('no_surat_st', $noSurat)
            ->where('id_st !=', $id_st)
            ->countAllResults();
        if ($existing > 0) {
            return redirect()->back()->with('error', 'Nomor surat sudah terdaftar.')->withInput();
        }

        // Data surat
        $dataSurat = [
            'tgl_surat_st'            => $this->request->getPost('tglSurat'),
            'no_surat_st'             => $this->request->getPost('nomorSurat'),
            'tgl_pelaksanaan_st'      => $this->request->getPost('tglPelaksanaan'),
            'tgl_akhirpelaksanaan_st' => $this->request->getPost('tglAkhir'),
            'kota_st'                 => $this->request->getPost('kota'),
            'biaya_st'                => $this->request->getPost('sumberBiaya'),
            'kehadiran_st'            => $this->request->getPost('kehadiran'),
            'hal_st'                  => $this->request->getPost('hal'),
            'keterangan_st'           => $this->request->getPost('keterangan'),
            'updated_by'              => session()->get('id_user'), // ✅ tracking user terakhir edit
        ];

        // Lampiran baru (opsional)
        $lampiran = $this->request->getFile('lampiran');
        if ($lampiran && $lampiran->isValid() && !$lampiran->hasMoved()) {
            $lampiranName = uniqid('lampiran_') . '.pdf';
            $lampiran->move(FCPATH . 'uploads/lampiran', $lampiranName);
            $dataSurat['lampiran_st'] = $lampiranName;
        }

        // Update surat
        if (!$suratTugasModel->update($id_st, $dataSurat)) {
            log_message('error', 'Update gagal: ' . json_encode($suratTugasModel->errors()));
            return redirect()->back()->with('error', 'Gagal mengubah data surat tugas.')->withInput();
        }

        // Update relasi pegawai
        $pegawai = $this->request->getPost('pegawai');
        if ($pegawai) {
            $logSuratTugasPegawaiModel = new LogSuratTugasPegawaiModel();
            $logSuratTugasPegawaiModel->where('id_st', $id_st)->delete();

            $batch = [];
            foreach ($pegawai as $id_peg) {
                $batch[] = ['id_st' => $id_st, 'id_peg' => $id_peg];
            }
            $logSuratTugasPegawaiModel->insertBatch($batch);
        }

        return redirect()->to('/log-surat-tugas')->with('success', 'Data surat tugas berhasil diubah.');
    }

    /**
     * Hapus surat tugas
     */
    /**
     * Hapus surat tugas
     */
    public function delete($id_st = null)
    {
        if (!$this->request->isAJAX()) {
            return $this->response->setStatusCode(403)->setJSON(['message' => 'Forbidden']);
        }

        $model    = new SuratTugasModel();
        $logModel = new LogSuratTugasPegawaiModel();
        $data     = $model->find($id_st);

        if (!$data) {
            return $this->response->setStatusCode(404)->setJSON(['message' => 'Data tidak ditemukan']);
        }

        // Hapus file lampiran (kalau ada)
        if (!empty($data['lampiran'])) {
            $filePath = FCPATH . 'uploads/lampiran/' . $data['lampiran']; // sesuaikan folder upload
            if (file_exists($filePath)) {
                unlink($filePath);
            }
        }

        // Hapus log pegawai terkait surat tugas
        $logModel->where('id_st', $id_st)->delete();

        // Hapus record surat tugas
        $model->delete($id_st);

        return $this->response->setJSON(['message' => 'Data berhasil dihapus']);
    }


    /**
     * Export data ke Excel
     */
    public function export()
    {
        $suratTugasModel = new SuratTugasModel();

        $bulan      = $this->request->getGet('bulan') ?? date('m');
        $tahun      = $this->request->getGet('tahun') ?? date('Y');
        $pegawai    = $this->request->getGet('pegawai');
        $jurusan    = $this->request->getGet('jurusan');
        $nomorSurat = $this->request->getGet('nomorSurat');

        $suratTugas = $suratTugasModel->getFiltered($bulan, $tahun, $pegawai, $jurusan, $nomorSurat);

        $spreadsheet = new Spreadsheet();
        $sheet       = $spreadsheet->getActiveSheet();

        // Judul
        $sheet->mergeCells('A1:P1');
        $sheet->setCellValue('A1', 'Laporan Log Surat Tugas');
        $sheet->getStyle('A1')->getFont()->setBold(true)->setSize(14);
        $sheet->getRowDimension(1)->setRowHeight(25);

        // Header tabel
        $headers = [
            'No.',
            'Tanggal Surat',
            'Nomor Surat',
            'Tanggal Pelaksanaan',
            'Tanggal Akhir Pelaksanaan',
            'Kota',
            'Sumber Biaya',
            'Kehadiran',
            'NIP',
            'Nama Pegawai',
            'Jurusan',
            'Hal',
            'Keterangan',
            'Waktu Pembuatan',
            'Dibuat Oleh',
            'Lampiran'
        ];
        $col = 'A';
        foreach ($headers as $header) {
            $sheet->setCellValue($col . '3', $header);
            $sheet->getStyle($col . '3')->getFont()->setBold(true);
            $sheet->getStyle($col . '3')->getAlignment()->setHorizontal('center');
            $col++;
        }

        // Isi data
        $rowNum = 4;
        foreach ($suratTugas as $i => $row) {
            $nips     = explode('||', $row['daftar_nip']);
            $namas    = explode('||', $row['daftar_nama']);
            $jurusans = explode('||', $row['daftar_jurusan']);

            foreach ($nips as $idx => $nip) {
                $sheet->setCellValue('A' . $rowNum, $rowNum - 3);
                $sheet->setCellValue('B' . $rowNum, $row['tgl_surat_st']);
                $sheet->setCellValue('C' . $rowNum, $row['no_surat_st']);
                $sheet->setCellValue('D' . $rowNum, $row['tgl_pelaksanaan_st']);
                $sheet->setCellValue('E' . $rowNum, $row['tgl_akhirpelaksanaan_st']);
                $sheet->setCellValue('F' . $rowNum, $row['kota_st']);
                $sheet->setCellValue('G' . $rowNum, $row['biaya_st']);
                $sheet->setCellValue('H' . $rowNum, $row['kehadiran_st']);
                $sheet->setCellValue('I' . $rowNum, "'" . $nip);
                $sheet->setCellValue('J' . $rowNum, $namas[$idx] ?? '');
                $sheet->setCellValue('K' . $rowNum, $jurusans[$idx] ?? '');
                $sheet->setCellValue('L' . $rowNum, $row['hal_st']);
                $sheet->setCellValue('M' . $rowNum, $row['keterangan_st'] ?: '-');
                $sheet->setCellValue('N' . $rowNum, $row['created_at']);
                $sheet->setCellValue('O' . $rowNum, $row['dibuat_oleh'] ?: '-');
                $sheet->setCellValue('P' . $rowNum, $row['lampiran_st'] ?: '-');
                $rowNum++;
            }
        }

        // Auto size
        foreach (range('A', 'P') as $col) {
            $sheet->getColumnDimension($col)->setAutoSize(true);
        }

        // Border
        $sheet->getStyle('A3:P' . ($rowNum - 1))
            ->getBorders()
            ->getAllBorders()
            ->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);

        // Export file
        $filename = 'log_surat_tugas_' . date('Ymd_His') . '.xlsx';
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header("Content-Disposition: attachment;filename=\"$filename\"");
        header('Cache-Control: max-age=0');

        $writer = new Xlsx($spreadsheet);
        $writer->save('php://output');
        exit;
    }
}
