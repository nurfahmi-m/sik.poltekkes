<?= $this->include('partials/main') ?>

<head>

    <?php echo view('partials/title-meta', array('title' => 'Log Surat Tugas')); ?>

    <!-- Sweet Alert css-->
    <link href="<?= base_url('assets/libs/sweetalert2/sweetalert2.min.css') ?>" rel="stylesheet" type="text/css" />

    <?= $this->include('partials/head-css') ?>

</head>

<body>
    <div id="layout-wrapper">
        <?= $this->include('partials/menu') ?>
        <!-- Start konten di sini -->

        <div class="main-content">

            <div class="page-content">
                <div class="container-fluid">
                    <div class="row">
                        <div class="col-lg-12">
                            <div class="card">
                                <div class="card-header d-flex justify-content-between align-items-center">
                                    <h5 class="mb-0">LOG SURAT TUGAS</h5>
                                </div>
                            </div>
                        </div>

                        <div class="col-lg-12">
                            <div class="card">
                                <div class="card-header d-flex justify-content-between align-items-center">
                                    <button class="btn btn-info add-btn" data-bs-toggle="modal" data-bs-target="#modalLogSurat">
                                        <i class="ri-add-fill me-1 align-bottom"></i> Tambah Log
                                    </button>
                                    <!-- Tombol buka modal filter -->
                                    <div>
                                        <!-- Filter -->
                                        <button type="button" class="btn btn-primary me-2" data-bs-toggle="modal" data-bs-target="#filterModal">
                                            <i class="bi bi-funnel"></i> Filter
                                        </button>

                                        <!-- Export -->
                                        <button type="button" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#exportModal">
                                            <i class="bi bi-file-earmark-excel"></i> Export
                                        </button>
                                    </div>

                                    <!-- Modal Konfirmasi Download -->
                                    <div class="modal fade" id="exportModal" tabindex="-1" aria-labelledby="exportModalLabel" aria-hidden="true">
                                        <div class="modal-dialog modal-dialog-centered modal-sm">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h6 class="modal-title" id="exportModalLabel">
                                                        <i class="bi bi-file-earmark-excel text-success"></i> Export Data Excel?
                                                    </h6>
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-success" id="confirmExport">
                                                        <i class="bi bi-check-circle"></i> Ya, Download
                                                    </button>
                                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                                                        <i class="bi bi-x-circle"></i> Batal
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>


                                    <!-- modal tambah -->
                                    <div class="modal fade" id="modalLogSurat" tabindex="-1" aria-labelledby="modalLogSuratLabel" aria-hidden="true">
                                        <div class="modal-dialog modal-lg">
                                            <div class="modal-content">
                                                <div class="modal-header text-white">
                                                    <h5 class="modal-title" id="modalLogSuratLabel">Tambah Log Surat Tugas</h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                </div>

                                                <form id="formLogSurat" action="<?= base_url('/log-surat-tugas/store') ?>" method="post" enctype="multipart/form-data">
                                                    <div class="modal-body">
                                                        <div class="row g-3">
                                                            <!-- 1. Tanggal Surat dan Nomor Surat sejajar -->
                                                            <div class="col-md-6">
                                                                <label for="tglSurat" class="form-label">Tanggal Surat <span class="text-danger">*</span></label>
                                                                <input type="date" class="form-control" id="tglSurat" name="tglSurat" required>
                                                            </div>
                                                            <div class="col-md-6">
                                                                <label for="nomorSurat" class="form-label">Nomor Surat <span class="text-danger">*</span></label>
                                                                <input type="text" class="form-control" autocomplete="off" id="nomorSurat" name="nomorSurat" required>
                                                            </div>

                                                            <!-- 2. Tanggal Pelaksanaan dan Tanggal Akhir Pelaksanaan sejajar -->
                                                            <div class="col-md-6">
                                                                <label for="tglPelaksanaan" class="form-label">Tanggal Pelaksanaan <span class="text-danger">*</span></label>
                                                                <input type="date" class="form-control" id="tglPelaksanaan" name="tglPelaksanaan" required>
                                                            </div>
                                                            <div class="col-md-6">
                                                                <label for="tglAkhir" class="form-label">Tanggal Akhir Pelaksanaan <span class="text-danger">*</span></label>
                                                                <input type="date" class="form-control" id="tglAkhir" name="tglAkhir" required>
                                                            </div>

                                                            <!-- 3. Kota, Sumber Biaya, dan Kehadiran sejajar -->
                                                            <div class="col-md-4">
                                                                <label for="kota" class="form-label">Kota <span class="text-danger">*</span></label>
                                                                <input type="text" class="form-control" autocomplete="off" id="kota" name="kota" required>
                                                            </div>
                                                            <div class="col-md-4">
                                                                <label for="sumberBiaya" class="form-label">Sumber Biaya <span class="text-danger">*</span></label>
                                                                <select class="form-select" id="sumberBiaya" name="sumberBiaya" required>
                                                                    <option value="">-- Pilih --</option>
                                                                    <option value="Dipa Poltekkes Jakarta 2 Tahun 2025">Dipa Poltekkes Jakarta 2 Tahun 2025</option>
                                                                    <option value="Mandiri">Mandiri</option>
                                                                </select>
                                                            </div>
                                                            <div class="col-md-4">
                                                                <label for="kehadiran" class="form-label">Kehadiran <span class="text-danger">*</span></label>
                                                                <select class="form-select" id="kehadiran" name="kehadiran" required>
                                                                    <option value="">-- Pilih --</option>
                                                                    <option value="Tidak Absen">Tidak Absen</option>
                                                                    <option value="Wajib Absen">Wajib Absen</option>
                                                                    <option value="Zoom/Daring">Zoom/Daring</option>
                                                                    <option value="Hybrid">Hybrid</option>
                                                                </select>
                                                            </div>

                                                            <!-- 4. Pegawai -->
                                                            <div class="col-md-12">
                                                                <label for="pegawai" class="form-label">Pegawai <span class="text-danger">*</span></label>
                                                                <select class="form-select js-pegawai-search"
                                                                    id="pegawai"
                                                                    name="pegawai[]"
                                                                    multiple="multiple"
                                                                    style="width: 100%;">
                                                                </select>
                                                            </div>

                                                            <!-- 5. Hal -->
                                                            <div class="col-md-12">
                                                                <label for="hal" class="form-label">Hal <span class="text-danger">*</span></label>
                                                                <textarea class="form-control" id="hal" name="hal" rows="3" maxlength="300"></textarea>
                                                                <small class="text-muted">Maksimal 300 karakter</small>
                                                            </div>

                                                            <!-- 6. Lampiran -->
                                                            <div class="col-md-12">
                                                                <label for="lampiran" class="form-label">Lampiran (PDF)</label>
                                                                <input type="file" class="form-control" id="lampiran" name="lampiran" accept="application/pdf">
                                                                <small class="text-muted">Hanya file PDF maksimal 1 MB</small>
                                                            </div>

                                                            <!-- 7. Keterangan -->
                                                            <div class="col-md-12">
                                                                <label for="keterangan" class="form-label">Keterangan</label>
                                                                <textarea class="form-control" id="keterangan" name="keterangan" rows="3"></textarea>
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <div class="modal-footer">
                                                        <button type="submit" class="btn btn-success">Simpan</button>
                                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                                    </div>
                                                </form>

                                            </div>
                                        </div>
                                    </div>
                                    <!-- akhir modal tambah -->

                                    <!-- modal detail -->
                                    <div class="modal fade" id="modalDetailSurat" tabindex="-1" aria-labelledby="modalDetailSuratLabel" aria-hidden="true">
                                        <div class="modal-dialog modal-lg">
                                            <div class="modal-content">
                                                <div class="modal-header text-white">
                                                    <h5 class="modal-title" id="modalDetailSuratLabel">Detail Log Surat Tugas</h5>
                                                    <button type="button" class="btn-close btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                </div>
                                                <div class="modal-body">
                                                    <table class="table table-striped table-bordered">
                                                        <tbody>
                                                            <tr>
                                                                <th style="width: 30%">Tanggal Surat</th>
                                                                <td id="detailTglSurat"></td>
                                                            </tr>
                                                            <tr>
                                                                <th>Nomor Surat</th>
                                                                <td id="detailNoSurat"></td>
                                                            </tr>
                                                            <tr>
                                                                <th>Tanggal Pelaksanaan</th>
                                                                <td id="detailTglPelaksanaan"></td>
                                                            </tr>
                                                            <tr>
                                                                <th>Tanggal Akhir Pelaksanaan</th>
                                                                <td id="detailTglAkhir"></td>
                                                            </tr>
                                                            <tr>
                                                                <th>Kota</th>
                                                                <td id="detailKota"></td>
                                                            </tr>
                                                            <tr>
                                                                <th>Sumber Biaya</th>
                                                                <td id="detailBiaya"></td>
                                                            </tr>
                                                            <tr>
                                                                <th>Kehadiran</th>
                                                                <td id="detailKehadiran"></td>
                                                            </tr>
                                                            <tr>
                                                                <th>Pegawai</th>
                                                                <td id="detailPegawai"></td>
                                                            </tr>
                                                            <tr>
                                                                <th>Hal</th>
                                                                <td id="detailHal"></td>
                                                            </tr>
                                                            <tr>
                                                                <th>Keterangan</th>
                                                                <td id="detailKeterangan"></td>
                                                            </tr>
                                                            <tr>
                                                                <th>Dibuat Pada</th>
                                                                <td id="detailCreatedAt"></td>
                                                            </tr>
                                                            <!-- ✅ Baris baru -->
                                                            <tr>
                                                                <th>Dibuat Oleh</th>
                                                                <td id="detailCreatedBy"></td>
                                                            </tr>
                                                            <!-- end -->
                                                            <tr>
                                                                <th>Lampiran</th>
                                                                <td id="detailLampiranInfo"></td>
                                                            </tr>
                                                            <tr>
                                                                <td colspan="2" id="detailLampiranPreview" class="pt-3"></td>
                                                            </tr>
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- akhir modal detail -->

                                    <!-- modal ubah/update -->
                                    <div class="modal fade" id="modalEditSurat" tabindex="-1" aria-labelledby="modalEditSuratLabel" aria-hidden="true">
                                        <div class="modal-dialog modal-lg">
                                            <div class="modal-content">
                                                <div class="modal-header text-white">
                                                    <h5 class="modal-title" id="modalEditSuratLabel">Ubah Log Surat Tugas</h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                </div>

                                                <form id="formEditSurat" method="post" enctype="multipart/form-data">
                                                    <div class="modal-body">
                                                        <div class="row g-3">
                                                            <!-- 1. Tanggal Surat dan Nomor Surat sejajar -->
                                                            <div class="col-md-6">
                                                                <label for="tglSurat" class="form-label">Tanggal Surat</label>
                                                                <input type="date" class="form-control" id="editTglSurat" name="tglSurat" required>
                                                            </div>
                                                            <div class="col-md-6">
                                                                <label for="nomorSurat" class="form-label">Nomor Surat</label>
                                                                <input type="text" class="form-control" autocomplete="off" id="editNomorSurat" name="nomorSurat" required>
                                                            </div>

                                                            <!-- 2. Tanggal Pelaksanaan dan Tanggal Akhir Pelaksanaan sejajar -->
                                                            <div class="col-md-6">
                                                                <label for="tglPelaksanaan" class="form-label">Tanggal Pelaksanaan</label>
                                                                <input type="date" class="form-control" id="editTglPelaksanaan" name="tglPelaksanaan" required>
                                                            </div>
                                                            <div class="col-md-6">
                                                                <label for="tglAkhir" class="form-label">Tanggal Akhir Pelaksanaan</label>
                                                                <input type="date" class="form-control" id="editTglAkhir" name="tglAkhir" required>
                                                            </div>

                                                            <!-- 3. Kota, Sumber Biaya, dan Kehadiran sejajar -->
                                                            <div class="col-md-4">
                                                                <label for="kota" class="form-label">Kota</label>
                                                                <input type="text" class="form-control" autocomplete="off" id="editKota" name="kota" required>
                                                            </div>
                                                            <div class="col-md-4">
                                                                <label for="sumberBiaya" class="form-label">Sumber Biaya</label>
                                                                <select class="form-select" id="editSumberBiaya" name="sumberBiaya" required>
                                                                    <option value="">-- Pilih --</option>
                                                                    <option value="Dipa Poltekkes Jakarta 2 Tahun 2025">Dipa Poltekkes Jakarta 2 Tahun 2025</option>
                                                                    <option value="Mandiri">Mandiri</option>
                                                                </select>
                                                            </div>
                                                            <div class="col-md-4">
                                                                <label for="kehadiran" class="form-label">Kehadiran</label>
                                                                <select class="form-select" id="editKehadiran" name="kehadiran" required>
                                                                    <option value="">-- Pilih --</option>
                                                                    <option value="Tidak Absen">Tidak Absen</option>
                                                                    <option value="Wajib Absen">Wajib Absen</option>
                                                                    <option value="Zoom/Daring">Zoom/Daring</option>
                                                                    <option value="Hybrid">Hybrid</option>
                                                                </select>
                                                            </div>

                                                            <!-- 4. Pegawai -->
                                                            <div class="col-md-12">
                                                                <label for="pegawai" class="form-label">Cari Pegawai</label>
                                                                <select class="form-select js-pegawai-search" id="editPegawai" name="pegawai[]" multiple="multiple" style="width: 100%;">
                                                                    <?php foreach ($pegawai as $row): ?>
                                                                        <option value="<?= esc($row['id_peg']) ?>">
                                                                            <?= esc($row['nama_peg']) ?> (<?= esc($row['nip']) ?>) - <?= esc($row['nama_jurusan']) ?>
                                                                        </option>
                                                                    <?php endforeach; ?>
                                                                </select>
                                                            </div>

                                                            <!-- 5. Hal -->
                                                            <div class="col-md-12">
                                                                <label for="hal" class="form-label">Hal</label>
                                                                <textarea class="form-control" id="editHal" name="hal" rows="3" maxlength="300"></textarea>
                                                                <small class="text-muted">Maksimal 300 karakter</small>
                                                            </div>

                                                            <!-- 6. Lampiran -->
                                                            <div class="col-md-12">
                                                                <label for="lampiran" class="form-label">
                                                                    Lampiran (PDF)
                                                                    <span class="text-danger">(Upload ulang jika ingin mengganti file sebelumnya).</span>
                                                                </label>
                                                                <input type="file" class="form-control" id="editLampiran" name="lampiran" accept="application/pdf">
                                                                <small class="text-muted">Hanya file PDF maksimal 1 MB</small>
                                                            </div>

                                                            <!-- 7. Keterangan -->
                                                            <div class="col-md-12">
                                                                <label for="keterangan" class="form-label">Keterangan</label>
                                                                <textarea class="form-control" id="editKeterangan" name="keterangan" rows="3"></textarea>
                                                            </div>
                                                        </div>
                                                        <!-- nanti field diisi via JavaScript -->
                                                    </div>
                                                    <div class="modal-footer">
                                                        <button type="submit" class="btn btn-warning">Ubah</button>
                                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- akhir modal ubah/update -->

                                    <!-- Modal Filter -->
                                    <div class="modal fade" id="filterModal" tabindex="-1" aria-labelledby="filterModalLabel" aria-hidden="true">
                                        <div class="modal-dialog modal-lg modal-dialog-scrollable">
                                            <div class="modal-content rounded-3 shadow-lg">

                                                <form action="<?= base_url('/log-surat-tugas') ?>" method="get">
                                                    <div class="modal-header text-white rounded-top">
                                                        <h5 class="modal-title" id="filterModalLabel">
                                                            <i class="bi bi-funnel"></i> Filter Data Surat Tugas
                                                        </h5>
                                                        <button type="button" class="btn-close btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                                                    </div>

                                                    <div class="modal-body">
                                                        <div class="row g-3">

                                                            <!-- Bulan -->
                                                            <div class="col-md-6">
                                                                <label class="form-label fw-semibold">Bulan</label>
                                                                <select name="bulan" class="form-select">
                                                                    <option value="">-- Bulan --</option>
                                                                    <?php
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
                                                                    $bulanSekarang = date('n');
                                                                    foreach ($bulanList as $num => $nama): ?>
                                                                        <option value="<?= $num ?>" <?= ($bulanSekarang == $num && empty($_GET['bulan'])) || ($_GET['bulan'] ?? '') == $num ? 'selected' : '' ?>>
                                                                            <?= $nama ?>
                                                                        </option>
                                                                    <?php endforeach; ?>
                                                                </select>
                                                            </div>

                                                            <!-- Tahun -->
                                                            <div class="col-md-6">
                                                                <label class="form-label fw-semibold">Tahun</label>
                                                                <select name="tahun" class="form-select">
                                                                    <option value="">-- Tahun --</option>
                                                                    <?php
                                                                    $tahunSekarang = date('Y');
                                                                    for ($t = $tahunSekarang; $t >= 2024; $t--): ?>
                                                                        <option value="<?= $t ?>" <?= ($_GET['tahun'] ?? $tahunSekarang) == $t ? 'selected' : '' ?>>
                                                                            <?= $t ?>
                                                                        </option>
                                                                    <?php endfor; ?>
                                                                </select>
                                                            </div>

                                                            <!-- Nomor Surat -->
                                                            <div class="col-md-6">
                                                                <label class="form-label fw-semibold">Nomor Surat</label>
                                                                <input type="text" name="nomorSurat" autocomplete="off"
                                                                    class="form-control"
                                                                    placeholder="Nomor Surat"
                                                                    value="<?= esc($_GET['nomorSurat'] ?? '') ?>">
                                                            </div>

                                                            <!-- Jurusan -->
                                                            <div class="col-md-6">
                                                                <label class="form-label fw-semibold">Jurusan</label>
                                                                <select name="jurusan" class="form-select">
                                                                    <option value="">-- Jurusan --</option>
                                                                    <?php
                                                                    $jurusanUnik = array_unique(array_column($pegawai, 'jurusan'));
                                                                    foreach ($jurusanUnik as $jur): ?>
                                                                        <option value="<?= esc($jur) ?>" <?= ($_GET['jurusan'] ?? '') == $jur ? 'selected' : '' ?>>
                                                                            <?= esc($jur) ?>
                                                                        </option>
                                                                    <?php endforeach; ?>
                                                                </select>
                                                            </div>

                                                            <!-- Pegawai -->
                                                            <div class="col-md-12">
                                                                <label class="form-label fw-semibold">Pegawai</label>
                                                                <select class="form-select js-pegawai-search"
                                                                    id="filterpegawai"
                                                                    name="pegawai[]"
                                                                    multiple="multiple"
                                                                    style="width: 100%;">
                                                                </select>
                                                                <small class="text-muted">Ketik nama/NIP minimal 2 huruf</small>
                                                            </div>

                                                        </div>
                                                    </div>

                                                    <div class="modal-footer d-flex justify-content-end">
                                                        <div>
                                                            <button type="submit" class="btn btn-primary">
                                                                <i class="bi bi-filter"></i> Terapkan Filter
                                                            </button>
                                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                                                                <i class="bi bi-x-circle"></i> Tutup
                                                            </button>
                                                        </div>
                                                    </div>
                                                </form>

                                            </div>
                                        </div>
                                    </div>
                                    <!-- Akhir Modal Filter -->

                                </div>

                                <!-- Tabel Log Surat -->
                                <div class="card-body" id="logsurattugas-list">
                                    <div id="alert-container">
                                        <div class="table-responsive">

                                            <!-- Alert Data Tabel -->
                                            <div class="d-flex justify-content-between align-items-center mb-2">
                                                <?php if (!empty($filter['bulan']) && !empty($filter['tahun'])): ?>
                                                    <small class="text-muted">
                                                        <i class="bi bi-calendar-event"></i>
                                                        Data bulan <strong><?= esc($bulanNama) ?> <?= esc($filter['tahun']) ?></strong>
                                                    </small>
                                                <?php endif; ?>
                                            </div>

                                            <table class="table table-bordered table-striped mt-3" style="font-size: 13px;">
                                                <thead class=" table-light">
                                                    <tr>
                                                        <th>No.</th>
                                                        <th>Tgl. Surat</th>
                                                        <th>No. Surat</th>
                                                        <th>NIP</th>
                                                        <th>Nama Pegawai</th>
                                                        <th>Unit / Jurusan</th>
                                                        <th>Hal.</th>
                                                        <th>Lampiran</th>
                                                        <th>Aksi</th>
                                                    </tr>
                                                </thead>

                                                <tbody>
                                                    <?php if (!empty($suratTugas)): ?>
                                                        <?php foreach ($suratTugas as $index => $row): ?>
                                                            <tr>
                                                                <td class="text-center"><?= $index + 1 ?></td>
                                                                <td class="text-nowrap"><?= esc($row['tgl_surat_st']) ?></td>
                                                                <td class="text-nowrap"><?= esc($row['no_surat_st']) ?></td>

                                                                <!-- NIP, Nama, Jurusan (bisa lebih dari 1) -->
                                                                <td class="text-nowrap">
                                                                    <?php
                                                                    $nips = explode('||', $row['daftar_nip']);
                                                                    foreach ($nips as $i => $nip): ?>
                                                                        <?= esc($nip) ?><br>
                                                                    <?php endforeach; ?>
                                                                </td>

                                                                <td class="text-nowrap">
                                                                    <?php
                                                                    $namas = explode('||', $row['daftar_nama']);
                                                                    foreach ($namas as $nama): ?>
                                                                        <?= esc($nama) ?><br>
                                                                    <?php endforeach; ?>
                                                                </td>

                                                                <td class="text-nowrap">
                                                                    <?php
                                                                    $jurusans = explode('||', $row['daftar_jurusan']);
                                                                    foreach ($jurusans as $jurusan): ?>
                                                                        <?= esc($jurusan) ?><br>
                                                                    <?php endforeach; ?>
                                                                </td>

                                                                <!-- hal -->
                                                                <td>
                                                                    <span class="hal-preview">
                                                                        <?= esc(substr($row['hal_st'], 0, 80)) ?>
                                                                        <?php if (strlen($row['hal_st']) > 80): ?>
                                                                            ... <a href="#" class="see-more" data-full="<?= esc($row['hal_st']) ?>">Lihat</a>
                                                                        <?php endif; ?>
                                                                    </span>
                                                                </td>

                                                                <!-- lampiran -->
                                                                <td class="text-center">
                                                                    <?php if (!empty($row['lampiran_st'])): ?>
                                                                        <a href="<?= base_url('uploads/lampiran/' . $row['lampiran_st']) ?>"
                                                                            target="_blank"
                                                                            class="text-danger"
                                                                            title="Lihat Lampiran">
                                                                            <i class="ri-file-pdf-2-line" style="font-size: 18px;"></i>
                                                                        </a>
                                                                    <?php else: ?>
                                                                        <i class="ri-close-circle-line text-muted" style="font-size: 18px;" title="Tidak Ada Lampiran"></i>
                                                                    <?php endif; ?>
                                                                </td>

                                                                <!-- aksi -->
                                                                <td class="text-center">
                                                                    <div class="dropdown">
                                                                        <button class="btn btn-sm btn-outline-secondary"
                                                                            type="button"
                                                                            data-bs-toggle="dropdown"
                                                                            aria-expanded="false"
                                                                            title="Aksi">
                                                                            <i class="ri-more-2-fill"></i>
                                                                        </button>
                                                                        <ul class="dropdown-menu dropdown-menu-end">
                                                                            <li>
                                                                                <a class="dropdown-item text-primary" href="#"
                                                                                    onclick="showDetail(this)"
                                                                                    data-no="<?= esc($row['no_surat_st']) ?>"
                                                                                    data-tgl="<?= esc($row['tgl_surat_st']) ?>"
                                                                                    data-pelaksanaan="<?= esc($row['tgl_pelaksanaan_st']) ?>"
                                                                                    data-akhir="<?= esc($row['tgl_akhirpelaksanaan_st']) ?>"
                                                                                    data-kota="<?= esc($row['kota_st']) ?>"
                                                                                    data-biaya="<?= esc($row['biaya_st']) ?>"
                                                                                    data-kehadiran="<?= esc($row['kehadiran_st']) ?>"
                                                                                    data-pegawai="<?= esc($row['daftar_nama']) ?>"
                                                                                    data-hal="<?= esc($row['hal_st']) ?>"
                                                                                    data-keterangan="<?= esc($row['keterangan_st']) ?>"
                                                                                    data-created="<?= esc($row['created_at']) ?>"
                                                                                    data-createdby="<?= esc($row['dibuat_oleh']) ?>"
                                                                                    data-lampiran="<?= esc($row['lampiran_st']) ?>">
                                                                                    <i class="ri-search-eye-line me-2"></i> Detail
                                                                                </a>
                                                                            </li>
                                                                            <li>
                                                                                <a class="dropdown-item text-success" href="#"
                                                                                    onclick="editData(this)"
                                                                                    data-id="<?= esc($row['id_st']) ?>"
                                                                                    data-no="<?= esc($row['no_surat_st']) ?>"
                                                                                    data-tgl="<?= esc($row['tgl_surat_st']) ?>"
                                                                                    data-pelaksanaan="<?= esc($row['tgl_pelaksanaan_st']) ?>"
                                                                                    data-akhir="<?= esc($row['tgl_akhirpelaksanaan_st']) ?>"
                                                                                    data-kota="<?= esc($row['kota_st']) ?>"
                                                                                    data-biaya="<?= esc($row['biaya_st']) ?>"
                                                                                    data-kehadiran="<?= esc($row['kehadiran_st']) ?>"
                                                                                    data-hal="<?= esc($row['hal_st']) ?>"
                                                                                    data-keterangan="<?= esc($row['keterangan_st']) ?>"
                                                                                    data-pegawai="<?= esc($row['daftar_idpeg']) ?>">
                                                                                    <i class=" ri-edit-line me-2"></i> Ubah
                                                                                </a>
                                                                            </li>
                                                                            <li>
                                                                                <hr class="dropdown-divider">
                                                                            </li>
                                                                            <li>
                                                                                <a class="dropdown-item text-danger" href="#" onclick="hapusData(this)" data-id_st="<?= $row['id_st'] ?>">
                                                                                    <i class="ri-delete-bin-6-line me-2"></i> Hapus
                                                                                </a>
                                                                            </li>
                                                                        </ul>
                                                                    </div>
                                                                </td>

                                                            </tr>
                                                        <?php endforeach; ?>
                                                    <?php else: ?>
                                                        <tr>
                                                            <td colspan="10" class="text-center">Belum ada data</td>
                                                        </tr>
                                                    <?php endif; ?>
                                                </tbody>

                                            </table>
                                        </div>
                                    </div>
                                </div>

                            </div>
                        </div>

                    </div>


                </div>
            </div>
        </div>

        <!-- Akhir konten di sini -->
    </div>
    <?= $this->include('partials/footer') ?>

    <!-- Script -->
    <?= $this->include('partials/vendor-scripts') ?>
    <!-- Sweet Alerts js -->
    <script src="<?= base_url('assets/libs/sweetalert2/sweetalert2.min.js') ?>"></script>

    <?php if (session()->getFlashdata('error')): ?>
        <script>
            Swal.fire({
                icon: 'error',
                title: 'Oops...',
                text: '<?= session()->getFlashdata('error') ?>'
            });
        </script>
    <?php endif; ?>

    <?php if (session()->getFlashdata('success')): ?>
        <script>
            Swal.fire({
                icon: 'success',
                title: 'Berhasil',
                text: '<?= session()->getFlashdata('success') ?>'
            });
        </script>
    <?php endif; ?>

    <!-- App js -->
    <script src="<?= base_url('assets/js/app.js') ?>"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <!-- JS Select2 -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

    <!-- Filter Pegawai modal -->
    <script>
        $(document).ready(function() {
            $('.js-pegawai-search').select2({
                dropdownParent: $('#modalLogSurat'), // supaya dropdown muncul di dalam modal
                placeholder: "Cari pegawai...",
                allowClear: true,
                width: '100%',
                minimumInputLength: 2,
                ajax: {
                    url: '<?= base_url("log-surat-tugas/search") ?>',
                    dataType: 'json',
                    delay: 250,
                    data: function(params) {
                        return {
                            q: params.term
                        };
                    },
                    processResults: function(data) {
                        return {
                            results: data
                        };
                    }
                }
            });
        });
    </script>

    <!-- Hapus -->
    <script>
        function hapusData(el) {
            const id = el.getAttribute('data-id_st');
            if (!id) return;

            Swal.fire({
                title: 'Yakin?',
                text: "Data ini akan dihapus dan tidak bisa dikembalikan!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Ya, hapus!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    fetch(`/log-surat-tugas/delete/${id}`, {
                            method: 'DELETE',
                            headers: {
                                'X-Requested-With': 'XMLHttpRequest'
                            }
                        })
                        .then(response => {
                            if (!response.ok) throw new Error('Gagal menghapus data');
                            return response.json();
                        })
                        .then(data => {
                            Swal.fire({
                                icon: 'success',
                                title: 'Berhasil',
                                text: data.message || 'Data berhasil dihapus',
                                timer: 1500,
                                showConfirmButton: false
                            }).then(() => {
                                location.reload();
                            });
                        })
                        .catch(err => {
                            Swal.fire('Error', 'Terjadi kesalahan: ' + err.message, 'error');
                        });
                }
            });
        }
    </script>

    <!-- see more di modal hal -->
    <script>
        document.addEventListener('click', function(e) {
            if (e.target.classList.contains('see-more')) {
                e.preventDefault();
                const fullText = e.target.getAttribute('data-full');
                const container = e.target.closest('.hal-preview');
                container.innerHTML = fullText +
                    ' <a href="#" class="see-less" data-full="' + fullText + '">Lihat kurang</a>';
            }

            if (e.target.classList.contains('see-less')) {
                e.preventDefault();
                const fullText = e.target.getAttribute('data-full');
                const trimText = fullText.substring(0, 80);
                const container = e.target.closest('.hal-preview');
                container.innerHTML = trimText +
                    '... <a href="#" class="see-more" data-full="' + fullText + '">Lihat</a>';
            }
        });
    </script>

    <!-- modal detail -->
    <script>
        function showDetail(el) {
            document.getElementById('detailTglSurat').textContent = el.dataset.tgl;
            document.getElementById('detailNoSurat').textContent = el.dataset.no;
            document.getElementById('detailTglPelaksanaan').textContent = el.dataset.pelaksanaan;
            document.getElementById('detailTglAkhir').textContent = el.dataset.akhir;
            document.getElementById('detailKota').textContent = el.dataset.kota;
            document.getElementById('detailBiaya').textContent = el.dataset.biaya;
            document.getElementById('detailKehadiran').textContent = el.dataset.kehadiran;
            const daftarPegawai = el.dataset.pegawai
                .split('||') // pisah berdasarkan koma
                .map(nama => `<li>${nama.trim()}</li>`) // bikin item bernomor
                .join('');
            document.getElementById('detailPegawai').innerHTML = `<ol>${daftarPegawai}</ol>`;
            document.getElementById('detailHal').textContent = el.dataset.hal;
            const rawDate = new Date(el.dataset.created);
            const formatted = rawDate.toLocaleString('id-ID', {
                weekday: 'long',
                year: 'numeric',
                month: 'long',
                day: 'numeric',
                hour: '2-digit',
                minute: '2-digit'
            });
            document.getElementById('detailCreatedAt').textContent = formatted;

            document.getElementById('detailCreatedBy').textContent = el.dataset.createdby;

            // ✅ Lampiran
            // Jika ada lampiran, tampilkan tombol download + preview PDF
            if (el.dataset.lampiran) {
                document.getElementById('detailLampiranInfo').innerHTML = `
        <a href="/uploads/lampiran/${el.dataset.lampiran}" target="_blank" class="btn btn-sm btn-outline-primary">
            <i class="ri-download-line"></i> Download
        </a>
    `;
                document.getElementById('detailLampiranPreview').innerHTML = `
        <div class="border rounded p-2" style="height:400px;">
            <iframe src="/uploads/lampiran/${el.dataset.lampiran}" 
                    width="100%" height="100%" 
                    style="border:none;" 
                    type="application/pdf"></iframe>
        </div>
    `;
            } else {
                document.getElementById('detailLampiranInfo').innerHTML = `<span class="text-muted">Tidak ada</span>`;
                document.getElementById('detailLampiranPreview').innerHTML = ``;
            }



            document.getElementById('detailKeterangan').textContent = el.dataset.keterangan;

            // Tampilkan modal
            new bootstrap.Modal(document.getElementById('modalDetailSurat')).show();
        }
    </script>

    <!-- ubah/edit -->
    <script>
        function editData(el) {
            const id = el.dataset.id;
            document.getElementById('formEditSurat').action = '/log-surat-tugas/update/' + id;

            $('#editNomorSurat').val(el.dataset.no);
            $('#editTglSurat').val(el.dataset.tgl);
            $('#editTglPelaksanaan').val(el.dataset.pelaksanaan);
            $('#editTglAkhir').val(el.dataset.akhir);
            $('#editKota').val(el.dataset.kota);
            $('#editSumberBiaya').val(el.dataset.biaya);
            $('#editKehadiran').val(el.dataset.kehadiran);
            $('#editHal').val(el.dataset.hal);
            $('#editKeterangan').val(el.dataset.keterangan);

            // Pegawai (jika multiple select pakai Select2)
            const selectedPegawai = el.dataset.pegawai?.split('||') || [];
            $('#editPegawai').val(selectedPegawai).trigger('change');

            new bootstrap.Modal(document.getElementById('modalEditSurat')).show();
        }
    </script>

    <!-- Inisialisasi Select2 untuk filter pegawai -->
    <script>
        $(document).ready(function() {
            $('#pegawaiSearch').select2({
                placeholder: 'Cari pegawai...',
                allowClear: true,
                minimumInputLength: 2,
                ajax: {
                    url: '<?= base_url("log-surat-tugas/search") ?>', // endpoint untuk search pegawai
                    dataType: 'json',
                    delay: 250,
                    data: function(params) {
                        return {
                            q: params.term // kata kunci search
                        };
                    },
                    processResults: function(data) {
                        return {
                            results: data
                        };
                    }
                }
            });
        });
    </script>

    <script>
        $(document).ready(function() {
            $('#filterpegawai').select2({
                placeholder: 'Cari pegawai...',
                allowClear: true,
                minimumInputLength: 2,
                ajax: {
                    url: '<?= base_url("log-surat-tugas/search") ?>',
                    dataType: 'json',
                    delay: 250,
                    data: function(params) {
                        return {
                            q: params.term
                        };
                    },
                    processResults: function(data) {
                        return {
                            results: data
                        };
                    },
                    cache: true
                },
                dropdownParent: $('#filterModal') // id form modal
            });
        });
    </script>

    <script>
        $(document).ready(function() {
            $('#editPegawai').select2({
                placeholder: 'Cari pegawai...',
                allowClear: true,
                minimumInputLength: 2,
                ajax: {
                    url: '<?= base_url("log-surat-tugas/search") ?>',
                    dataType: 'json',
                    delay: 250,
                    data: function(params) {
                        return {
                            q: params.term
                        };
                    },
                    processResults: function(data) {
                        return {
                            results: data
                        };
                    },
                    cache: true
                },
                dropdownParent: $('#formEditSurat') // id form modal
            });
        });
    </script>

    <!-- Konfirmasi Ekspor -->
    <script>
        document.getElementById('confirmExport').addEventListener('click', function() {
            // Tutup modal
            let exportModal = bootstrap.Modal.getInstance(document.getElementById('exportModal'));
            exportModal.hide();

            // Setelah modal tertutup, mulai download
            setTimeout(() => {
                window.location.href = "<?= base_url('/log-surat-tugas/export?' . http_build_query($_GET)) ?>";
            }, 300); // delay kecil biar animasi close smooth
        });
    </script>

</body>

</html>