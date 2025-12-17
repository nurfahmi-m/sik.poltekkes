<?php

namespace App\Controllers;

use App\Models\MasterPegawaiDukModel;
use App\Models\SuratCutiModel;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class LogSuratCuti extends BaseController
{
    /**
     * Halaman utama log surat cuti (dengan filter)
     */
    public function index(): string
    {
        $cutiModel      = new \App\Models\SuratCutiModel();
        $pegawaiModel   = new \App\Models\MasterPegawaiDukModel();
        $jenisCutiModel = new \App\Models\JenisCutiModel();

        // Ambil filter dari GET
        $jenisCuti = $this->request->getGet('jenisCuti');
        $bulan   = $this->request->getGet('bulan') ?? date('n');
        $tahun   = $this->request->getGet('tahun') ?? date('Y');
        $pegawai = $this->request->getGet('pegawai');
        $jurusan = $this->request->getGet('jurusan');
        $nomorsuratcuti = $this->request->getGet('nomorsuratcuti');


        $bulanList = [
            1  => 'Januari',
            2  => 'Februari',
            3  => 'Maret',
            4  => 'April',
            5  => 'Mei',
            6  => 'Juni',
            7  => 'Juli',
            8  => 'Agustus',
            9  => 'September',
            10 => 'Oktober',
            11 => 'November',
            12 => 'Desember'
        ];

        // Data utama cuti dengan filter
        $data['suratCuti'] = $cutiModel->getFiltered($jenisCuti, $bulan, $tahun, $pegawai, $jurusan, $nomorsuratcuti);

        // Hitung total cuti per jenis
        $builder = $cutiModel->select('surat_cuti.id_jenis_cuti, COUNT(*) as total')
            ->join('jenis_cuti', 'jenis_cuti.id_jenis_cuti = surat_cuti.id_jenis_cuti', 'left')
            ->join('master_pegawai_duk', 'master_pegawai_duk.id_peg = surat_cuti.id_peg', 'left') // join ke tabel pegawai
            ->groupBy('surat_cuti.id_jenis_cuti');

        // filter
        if ($jenisCuti) {
            $builder->where('surat_cuti.id_jenis_cuti', $jenisCuti);
        }

        if ($bulan) {
            $builder->where('MONTH(tgl_mulai_cuti)', $bulan);
        }
        if ($tahun) {
            $builder->where('YEAR(tgl_mulai_cuti)', $tahun);
        }
        if ($pegawai) {
            $builder->where('surat_cuti.id_peg', $pegawai);
        }
        if ($nomorsuratcuti) {
            $builder->where('surat_cuti.no_surat_cuti', $nomorsuratcuti);
        }
        if ($jurusan) {
            $builder->where('master_pegawai_duk.ref_jurusan', $jurusan); // kasih prefix tabel
        }

        $result = $builder->findAll();

        // bentuk array index by id_jenis_cuti
        $countCuti = [];
        foreach ($result as $row) {
            $countCuti[$row['id_jenis_cuti']] = $row['total'];
        }

        $singkatanCuti = [
            'Cuti Tahunan' => 'Tahunan',
            'Cuti Sakit' => 'Sakit',
            'Cuti Melahirkan' => 'Melahirkan',
            'Cuti Besar' => 'Besar',
            'Cuti Karena Alasan Penting' => 'Alasan Penting',
            'Cuti di Luar Tanggungan Negara' => 'LTN',
        ];

        $data['singkatanCuti'] = $singkatanCuti;

        // passing ke view
        $data['countCuti']  = $countCuti;
        $data['pegawai']    = $pegawaiModel->getPegawaiAktif();
        $data['jenisCuti']  = $jenisCutiModel->getAll();
        $data['filter']     = [
            'jeniscuti' => $jenisCuti,
            'bulan'   => $bulan,
            'tahun'   => $tahun,
            'pegawai' => $pegawai,
            'jurusan' => $jurusan,
            'nomorsuratcuti' => $nomorsuratcuti,
        ];
        $data['bulanList'] = $bulanList;
        $data['bulanNama'] = $bulanList[(int) $bulan] ?? '';

        return view('log-surat-cuti', $data);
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

    /**
     * Simpan cuti baru
     */
    public function store()
    {
        $cutiModel = new SuratCutiModel();

        $idPeg     = $this->request->getPost('pegawai');
        $idJenis   = $this->request->getPost('id_jenis_cuti');
        $lamaCuti  = (int) $this->request->getPost('lamaCuti');
        $satuan    = $this->request->getPost('satuanCuti');
        $tahun     = date('Y');
        $noSurat   = trim($this->request->getPost('nomorSuratCuti'));

        // validasi jatah cuti tahunan
        if ($idJenis == 1) { // cuti tahunan
            $jatah = 12;
            $used  = $cutiModel
                ->where('id_peg', $idPeg)
                ->where('id_jenis_cuti', $idJenis)
                ->where('YEAR(tgl_mulai_cuti)', $tahun, false)
                ->selectSum('lama_cuti')
                ->first()['lama_cuti'] ?? 0;

            $sisa = $jatah - $used;
            if ($lamaCuti > $sisa) {
                return redirect()->back()
                    ->with('error', "Sisa cuti tinggal {$sisa} hari, tidak bisa simpan {$lamaCuti} hari.")
                    ->withInput();
            }
        }

        // handle lampiran
        $lampiran     = $this->request->getFile('lampiran');
        $lampiranName = null;
        if ($lampiran && $lampiran->isValid() && !$lampiran->hasMoved()) {
            if ($lampiran->getClientMimeType() !== 'application/pdf') {
                return redirect()->back()->with('error', 'Lampiran harus PDF.')->withInput();
            }
            if ($lampiran->getSize() > 1024 * 1024) {
                return redirect()->back()->with('error', 'Lampiran maksimal 1 MB.')->withInput();
            }
            $lampiranName = uniqid('cuti_') . '.pdf';
            $lampiran->move(FCPATH . 'uploads/cuti', $lampiranName);
        }

        $dataCuti = [
            'tgl_surat_cuti'  => $this->request->getPost('tglSuratCuti'),
            'id_peg'          => $idPeg,
            'id_jenis_cuti'   => $idJenis,
            'lama_cuti'       => $lamaCuti,
            'satuan_cuti'     => $satuan,
            'tgl_mulai_cuti'  => $this->request->getPost('awalCuti'),
            'tgl_akhir_cuti'  => $this->request->getPost('akhirCuti'),
            'alamat_cuti'     => $this->request->getPost('alamatCuti'),
            'alasan_cuti'     => $this->request->getPost('alasanCuti'),
            'keterangan_cuti' => $this->request->getPost('keterangan'),
            'created_by'      => session()->get('id_user'),
        ];

        if ($lampiranName) {
            $dataCuti['lampiran_cuti'] = $lampiranName;
        }
        if ($noSurat !== '') {
            // cek unik
            $existing = $cutiModel->where('no_surat_cuti', $noSurat)->countAllResults();
            if ($existing > 0) {
                return redirect()->back()->with('error', 'Nomor surat cuti sudah terdaftar.')->withInput();
            }
            $dataCuti['no_surat_cuti'] = $noSurat;
        }

        if (!$cutiModel->insert($dataCuti)) {
            return redirect()->back()->with('errors', $cutiModel->errors())->withInput();
        }

        return redirect()->to('/log-surat-cuti')->with('success', 'Surat cuti berhasil ditambahkan.');
    }


    /**
     * Update cuti
     */
    public function update()
    {
        $cutiModel = new SuratCutiModel();

        $idCuti = $this->request->getPost('id_cuti');
        $dataLama = $cutiModel->find($idCuti);
        if (!$dataLama) {
            return redirect()->back()->with('error', 'Data cuti tidak ditemukan.');
        }

        $idPeg     = $this->request->getPost('pegawai');
        $idJenis   = $this->request->getPost('id_jenis_cuti');
        $lamaBaru  = (int) $this->request->getPost('lamaCuti');
        $lamaLama  = (int) $dataLama['lama_cuti'];
        $satuan    = $this->request->getPost('satuanCuti');
        $tahun     = date('Y');
        $noSurat   = trim($this->request->getPost('nomorSuratCuti'));

        // validasi jatah cuti tahunan
        if ($idJenis == 1) {
            $jatah = 12;
            $used  = $cutiModel
                ->where('id_peg', $idPeg)
                ->where('id_jenis_cuti', $idJenis)
                ->where('YEAR(tgl_mulai_cuti)', $tahun, false)
                ->selectSum('lama_cuti')
                ->first()['lama_cuti'] ?? 0;

            $sisa = $jatah - ($used - $lamaLama);
            if ($lamaBaru > $sisa) {
                return redirect()->back()
                    ->with('error', "Sisa cuti tinggal {$sisa} hari, tidak bisa ubah jadi {$lamaBaru} hari.")
                    ->withInput();
            }
        }

        // handle lampiran
        $lampiran     = $this->request->getFile('lampiran');
        $lampiranName = null;
        if ($lampiran && $lampiran->isValid() && !$lampiran->hasMoved()) {
            if ($lampiran->getClientMimeType() !== 'application/pdf') {
                return redirect()->back()->with('error', 'Lampiran harus PDF.')->withInput();
            }
            if ($lampiran->getSize() > 1024 * 1024) {
                return redirect()->back()->with('error', 'Lampiran maksimal 1 MB.')->withInput();
            }
            $lampiranName = uniqid('cuti_') . '.pdf';
            $lampiran->move(FCPATH . 'uploads/cuti', $lampiranName);

            // hapus file lama
            if (!empty($dataLama['lampiran_cuti']) && file_exists(FCPATH . 'uploads/cuti/' . $dataLama['lampiran_cuti'])) {
                unlink(FCPATH . 'uploads/cuti/' . $dataLama['lampiran_cuti']);
            }
        }

        $dataCuti = [
            'tgl_surat_cuti'  => $this->request->getPost('tglSuratCuti'),
            'id_peg'          => $idPeg,
            'id_jenis_cuti'   => $idJenis,
            'lama_cuti'       => $lamaBaru,
            'satuan_cuti'     => $satuan,
            'tgl_mulai_cuti'  => $this->request->getPost('awalCuti'),
            'tgl_akhir_cuti'  => $this->request->getPost('akhirCuti'),
            'alamat_cuti'     => $this->request->getPost('alamatCuti'),
            'alasan_cuti'     => $this->request->getPost('alasanCuti'),
            'keterangan_cuti' => $this->request->getPost('keterangan'),
            'updated_by'      => session()->get('id_user'),
        ];

        if ($lampiranName) {
            $dataCuti['lampiran_cuti'] = $lampiranName;
        }
        if ($noSurat !== '') {
            // cek unik
            $existing = $cutiModel
                ->where('no_surat_cuti', $noSurat)
                ->where('id_cuti !=', $idCuti)
                ->countAllResults();
            if ($existing > 0) {
                return redirect()->back()->with('error', 'Nomor surat cuti sudah terdaftar.')->withInput();
            }
            $dataCuti['no_surat_cuti'] = $noSurat;
        }

        if (!$cutiModel->update($idCuti, $dataCuti)) {
            return redirect()->back()->with('errors', $cutiModel->errors())->withInput();
        }

        return redirect()->to('/log-surat-cuti')->with('success', 'Surat cuti berhasil diubah.');
    }


    /**
     * Hapus cuti
     */
    public function delete($id_cuti = null)
    {
        if (!$this->request->isAJAX()) {
            return $this->response->setStatusCode(403)->setJSON(['message' => 'Forbidden']);
        }

        $cutiModel = new SuratCutiModel();
        $data      = $cutiModel->find($id_cuti);

        if (!$data) {
            return $this->response->setStatusCode(404)->setJSON(['message' => 'Data tidak ditemukan']);
        }

        // Hapus file lampiran (kalau ada)
        if (!empty($data['lampiran'])) {
            $filePath = FCPATH . 'uploads/cuti/' . $data['lampiran'];
            if (file_exists($filePath)) {
                unlink($filePath);
            }
        }

        // Hapus record dari DB
        $cutiModel->delete($id_cuti);

        return $this->response->setJSON(['message' => 'Data berhasil dihapus']);
    }

    /**
     * Export data ke Excel
     */
    public function export()
    {
        $cutiModel = new SuratCutiModel();

        // Ambil filter dari GET
        $bulan   = $this->request->getGet('bulan');
        $tahun   = $this->request->getGet('tahun');
        $pegawai = $this->request->getGet('pegawai');
        $jurusan = $this->request->getGet('jurusan');

        // Query dasar dengan join
        $builder = $cutiModel->select('surat_cuti.*, master_pegawai_duk.nama_peg, master_pegawai_duk.ref_jurusan, jenis_cuti.nama_jenis_cuti')
            ->join('master_pegawai_duk', 'master_pegawai_duk.id_peg = surat_cuti.id_peg', 'left')
            ->join('jenis_cuti', 'jenis_cuti.id_jenis_cuti = surat_cuti.id_jenis_cuti', 'left');

        // Filter sesuai index()
        if (!empty($bulan)) {
            $builder->where('MONTH(surat_cuti.tgl_mulai_cuti)', $bulan);
        }
        if (!empty($tahun)) {
            $builder->where('YEAR(surat_cuti.tgl_mulai_cuti)', $tahun);
        }
        if (!empty($pegawai)) {
            $builder->where('surat_cuti.id_peg', $pegawai);
        }
        if (!empty($jurusan)) {
            $builder->where('master_pegawai_duk.ref_jurusan', $jurusan);
        }

        $cuti = $builder->findAll();

        if (!$cuti) {
            return redirect()->back()->with('error', 'Data surat cuti tidak ditemukan.');
        }

        // Lanjut bikin Excel (pakai $cuti hasil filter)
        $spreadsheet = new Spreadsheet();
        $sheet       = $spreadsheet->getActiveSheet();

        // Judul
        $sheet->mergeCells('A1:K1');
        $sheet->setCellValue('A1', 'Laporan Surat Cuti');
        $sheet->getStyle('A1')->getFont()->setBold(true)->setSize(14);
        $sheet->getRowDimension(1)->setRowHeight(25);

        // Header tabel
        $headers = ['No.', 'Tanggal Surat', 'Nomor Surat', 'Nama Pegawai', 'Jenis Cuti', 'Lama', 'Periode', 'Alasan', 'Keterangan', 'Dibuat Pada', 'Dibuat Oleh'];
        $col = 'A';
        foreach ($headers as $header) {
            $sheet->setCellValue($col . '3', $header);
            $sheet->getStyle($col . '3')->getFont()->setBold(true);
            $sheet->getStyle($col . '3')->getAlignment()->setHorizontal('center');
            $col++;
        }

        // Isi data
        $rowNum = 4;
        foreach ($cuti as $i => $row) {
            $sheet->setCellValue('A' . $rowNum, $i + 1);
            $sheet->setCellValue('B' . $rowNum, $row['tgl_surat_cuti']);
            $sheet->setCellValue('C' . $rowNum, $row['no_surat_cuti']);
            $sheet->setCellValue('D' . $rowNum, $row['nama_peg']);
            $sheet->setCellValue('E' . $rowNum, $row['nama_jenis_cuti']);
            $sheet->setCellValue('F' . $rowNum, $row['lama_cuti'] . ' ' . $row['satuan_cuti']);
            $sheet->setCellValue('G' . $rowNum, $row['tgl_mulai_cuti'] . ' s/d ' . $row['tgl_akhir_cuti']);
            $sheet->setCellValue('H' . $rowNum, $row['alasan_cuti']);
            $sheet->setCellValue('I' . $rowNum, $row['keterangan_cuti']);
            $sheet->setCellValue('J' . $rowNum, $row['created_at']);
            $sheet->setCellValue('K' . $rowNum, $row['created_by']);



            $rowNum++;
        }

        // Auto size kolom
        foreach (range('A', 'K') as $col) {
            $sheet->getColumnDimension($col)->setAutoSize(true);
        }

        $filename = 'log_surat_cuti_' . date('Ymd_His') . '.xlsx';
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header("Content-Disposition: attachment;filename=\"$filename\"");
        header('Cache-Control: max-age=0');

        $writer = new Xlsx($spreadsheet);
        $writer->save('php://output');
        exit;
    }

    public function getSisaCuti()
    {
        $idPeg     = $this->request->getGet('idPeg');
        $idJenis   = $this->request->getGet('idJenis');
        $tahun     = $this->request->getGet('tahun');
        $jatahTahunan = 12;

        $jenisModel = new \App\Models\JenisCutiModel();
        $cutiModel  = new \App\Models\SuratCutiModel();

        // cek apakah jenis cuti valid & tahunan
        $jenis = $jenisModel->find($idJenis);
        if (!$jenis || strtolower($jenis['nama_jenis_cuti']) !== 'cuti tahunan') {
            return $this->response->setJSON(['sisa' => 0]);
        }

        // total cuti tahun yang dipilih
        $cutiTahun = $cutiModel->where('id_peg', $idPeg)
            ->where('id_jenis_cuti', $idJenis)
            ->where('YEAR(tgl_mulai_cuti)', $tahun, false) // false biar gak di-escape
            ->selectSum('lama_cuti')
            ->first();

        $dipakai = $cutiTahun && isset($cutiTahun['lama_cuti']) ? (int) $cutiTahun['lama_cuti'] : 0;

        // sisa cuti tahun yang dipilih
        $sisaCuti = max(0, $jatahTahunan - $dipakai);

        return $this->response->setJSON(['sisa' => $sisaCuti]);
    }
}
