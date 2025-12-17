<?php

namespace App\Controllers;

use App\Models\MasterPegawaiDukModel;

class AppsMasterPegawai extends BaseController
{
    /**
     * Halaman utama daftar pegawai (DUK)
     */
    public function index()
    {
        $model = new MasterPegawaiDukModel();
        $keyword = $this->request->getGet('keyword');

        // Cek apakah ada keyword pencarian
        if ($keyword) {
            $model = $model->searchPegawai($keyword);
        } else {
            $model = $model->withRelations();
        }

        // Pagination 15 per halaman
        $data['pegawai'] = $model->paginate(15, 'master_pegawai_duk');
        $data['pager']   = $model->pager;
        $data['keyword'] = $keyword;

        return view('apps-master-pegawai', $data);
    }

    /**
     * Mengubah status pegawai menjadi Nonaktif
     */
    public function nonaktifkan()
    {
        $id_peg = $this->request->getPost('id_peg');
        log_message('debug', 'ID yg diterima di nonaktifkan(): ' . $id_peg);

        $model = new MasterPegawaiDukModel();

        if (!empty($id_peg)) {
            $updateResult = $model->update($id_peg, ['status_aktif' => 'Nonaktif']);

            if ($updateResult) {
                log_message('debug', 'Update berhasil utk ID: ' . $id_peg);
                return redirect()->back()->with('success', 'Status pegawai berhasil diubah menjadi Nonaktif');
            }
        }

        log_message('debug', 'Update gagal utk ID: ' . $id_peg);
        return redirect()->back()->with('error', 'Gagal mengubah status pegawai');
    }

    /**
     * (Opsional) Mengubah status pegawai menjadi Aktif kembali
     */
    public function aktifkan()
    {
        $id_peg = $this->request->getPost('id_peg');
        log_message('debug', 'ID yg diterima di aktifkan(): ' . $id_peg);

        $model = new MasterPegawaiDukModel();

        if (!empty($id_peg)) {
            $updateResult = $model->update($id_peg, ['status_aktif' => 'Aktif']);

            if ($updateResult) {
                log_message('debug', 'Update berhasil utk ID: ' . $id_peg);
                return redirect()->back()->with('success', 'Pegawai berhasil diaktifkan kembali');
            }
        }

        log_message('debug', 'Update gagal utk ID: ' . $id_peg);
        return redirect()->back()->with('error', 'Gagal mengaktifkan pegawai');
    }

    /**
     * Export data pegawai ke format Excel
     */
    public function export()
    {
        $model = new MasterPegawaiDukModel();
        $pegawaiData = $model->withRelations()->findAll();

        // Load library PhpSpreadsheet
        $spreadsheet = new \PhpOffice\PhpSpreadsheet\Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();

        // 🏷️ Judul besar
        $title = 'MASTER PEGAWAI POLTEKKES JAKARTA II';
        $sheet->mergeCells('A1:G1');
        $sheet->setCellValue('A1', $title);
        $sheet->getStyle('A1')->getFont()->setBold(true)->setSize(14);
        $sheet->getStyle('A1')->getAlignment()
            ->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);

        // 🔹 Header kolom (mulai dari baris 3)
        $headers = ['No', 'Nama', 'NIP', 'Pangkat', 'Jabatan', 'Unit Kerja', 'Status'];
        $col = 'A';
        $headerRow = 3;

        foreach ($headers as $header) {
            $sheet->setCellValue($col . $headerRow, $header);
            $col++;
        }

        // Styling header
        $sheet->getStyle("A{$headerRow}:G{$headerRow}")->getFont()->setBold(true);
        $sheet->getStyle("A{$headerRow}:G{$headerRow}")
            ->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)
            ->getStartColor()->setARGB('FFECECEC');
        $sheet->getStyle("A{$headerRow}:G{$headerRow}")
            ->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);

        // 🔹 Isi data pegawai (mulai dari baris 4)
        $row = 4;
        $no = 1;
        foreach ($pegawaiData as $pegawai) {
            $sheet->setCellValue('A' . $row, $no++);
            $sheet->setCellValue('B' . $row, $pegawai['nama_peg']);
            $sheet->setCellValueExplicit(
                'C' . $row,
                "'" . ($pegawai['nip'] ?? ''), // tanda kutip biar tetap string
                \PhpOffice\PhpSpreadsheet\Cell\DataType::TYPE_STRING
            );
            $sheet->setCellValue('D' . $row, $pegawai['nama_pangkat_gol']);
            $sheet->setCellValue('E' . $row, $pegawai['jabatan']);
            $sheet->setCellValue('F' . $row, $pegawai['nama_jurusan']);
            $sheet->setCellValue('G' . $row, $pegawai['nama_status']);
            $row++;
        }

        // 🔹 Auto width semua kolom
        foreach (range('A', 'G') as $columnID) {
            $sheet->getColumnDimension($columnID)->setAutoSize(true);
        }

        // 🔹 Border seluruh tabel
        $sheet->getStyle("A{$headerRow}:G" . ($row - 1))
            ->getBorders()->getAllBorders()
            ->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN)
            ->getColor()->setARGB('FFBFBFBF');

        // 🔹 Freeze header
        $sheet->freezePane('A4');

        // 🔹 Output Excel
        $filename = 'Master_Pegawai_' . date('Ymd_His') . '.xlsx';
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header("Content-Disposition: attachment;filename=\"{$filename}\"");
        header('Cache-Control: max-age=0');

        $writer = \PhpOffice\PhpSpreadsheet\IOFactory::createWriter($spreadsheet, 'Xlsx');
        $writer->save('php://output');
        exit;
    }
}
