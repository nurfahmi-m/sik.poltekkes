<?= $this->include('partials/main') ?>

<head>

    <?php echo view('partials/title-meta', array('title' => 'Log Surat Cuti')); ?>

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
                                    <h5 class="mb-0">LOG SURAT CUTI</h5>
                                </div>
                            </div>
                        </div>

                        <!-- Card Cuti -->
                        <div class="col-12 mb-6">
                            <div class="row g-3">
                                <?php foreach ($jenisCuti as $jc): ?>
                                    <?php
                                    $nama   = $jc['nama_jenis_cuti'];
                                    $short  = $singkatanCuti[$nama] ?? $nama;
                                    $jumlah = $countCuti[$jc['id_jenis_cuti']] ?? 0;
                                    ?>
                                    <div class="col-6 col-md-4 col-lg-2">
                                        <div class="card shadow-sm border-0 cuti-card h-90">
                                            <div class="card-body text-center">
                                                <h6 class="text-muted mb-1 text-truncate-2"><?= esc($short) ?></h6>
                                                <!-- tambahin class count-up + data-count -->
                                                <h3 class="fw-bold mb-0 count-up" data-count="<?= $jumlah ?>">0</h3>
                                            </div>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                        <!-- Akhir Card Cuti -->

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
                                                    <button type="button" class="btn btn-success" id="confirmExportCuti">
                                                        <i class="bi bi-check-circle"></i> Ya, Download
                                                    </button>
                                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                                                        <i class="bi bi-x-circle"></i> Batal
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- modal tambah + edit -->
                                    <div class="modal fade" id="modalLogSurat" tabindex="-1" aria-labelledby="modalLogSuratLabel" aria-hidden="true">
                                        <div class="modal-dialog modal-lg">
                                            <div class="modal-content">

                                                <!-- Header -->
                                                <div class="modal-header text-white">
                                                    <h5 class="modal-title" id="modalLogSuratLabel">Tambah Log Surat Cuti</h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                </div>

                                                <!-- Form -->
                                                <form id="formLogSurat" action="<?= base_url('/log-surat-cuti/store') ?>" method="post" enctype="multipart/form-data">
                                                    <div class="modal-body">
                                                        <div class="row g-3">

                                                            <!-- 🔹 Hidden ID untuk mode edit -->
                                                            <input type="hidden" id="id_cuti" name="id_cuti">

                                                            <!-- 1. Tanggal Surat -->
                                                            <div class="col-md-6">
                                                                <label for="tglSuratCuti" class="form-label">Tanggal Surat <span class="text-danger">*</span></label>
                                                                <input type="date" class="form-control" id="tglSuratCuti" name="tglSuratCuti" required>
                                                            </div>

                                                            <!-- 2. Nomor Surat -->
                                                            <div class="col-md-6">
                                                                <label for="nomorSuratCuti" class="form-label">Nomor Surat</label>
                                                                <input type="text" class="form-control" autocomplete="off" id="nomorSuratCuti" name="nomorSuratCuti">
                                                            </div>

                                                            <!-- 3. Lama cuti (jumlah) -->
                                                            <div class="col-md-3">
                                                                <label for="lamaCuti" class="form-label">Lama Cuti <span class="text-danger">*</span></label>
                                                                <input type="number" class="form-control" id="lamaCuti" name="lamaCuti" required>
                                                            </div>

                                                            <!-- 4. Satuan cuti -->
                                                            <div class="col-md-3">
                                                                <label for="satuanCuti" class="form-label">Satuan <span class="text-danger">*</span></label>
                                                                <select class="form-select" id="satuanCuti" name="satuanCuti" required>
                                                                    <option value="hari">Hari</option>
                                                                    <option value="bulan">Bulan</option>
                                                                    <option value="tahun">Tahun</option>
                                                                </select>
                                                            </div>

                                                            <!-- 5. Tanggal awal cuti -->
                                                            <div class="col-md-3">
                                                                <label for="awalCuti" class="form-label">Awal Cuti <span class="text-danger">*</span></label>
                                                                <input type="date" class="form-control" id="awalCuti" name="awalCuti" required>
                                                            </div>

                                                            <!-- 6. Tanggal akhir cuti -->
                                                            <div class="col-md-3">
                                                                <label for="akhirCuti" class="form-label">Akhir Cuti <span class="text-danger">*</span></label>
                                                                <input type="date" class="form-control" id="akhirCuti" name="akhirCuti" required>
                                                            </div>

                                                            <!-- 7. Jenis cuti -->
                                                            <div class="col-md-6">
                                                                <label for="jenisCuti" class="form-label">Jenis Cuti <span class="text-danger">*</span></label>
                                                                <select class="form-select" id="jenisCuti" name="id_jenis_cuti" required>
                                                                    <option value="">-- Pilih Jenis Cuti --</option>
                                                                    <?php foreach ($jenisCuti as $row): ?>
                                                                        <option value="<?= $row['id_jenis_cuti']; ?>"><?= esc($row['nama_jenis_cuti']); ?></option>
                                                                    <?php endforeach; ?>
                                                                </select>
                                                            </div>

                                                            <!-- 8. Alamat saat cuti -->
                                                            <div class="col-md-6">
                                                                <label for="alamatCuti" class="form-label">Alamat Saat Cuti <span class="text-danger">*</span></label>
                                                                <input type="text" class="form-control" autocomplete="off" id="alamatCuti" name="alamatCuti" required>
                                                            </div>

                                                            <!-- 9. Tahun cuti (hanya tampil jika satuan = tahun) -->
                                                            <div class="col-md-4 d-none" id="tahunCutiContainer">
                                                                <label for="tahunCuti" class="form-label">Tahun Cuti <span class="text-danger">*</span></label>
                                                                <select name="tahunCuti" id="tahunCuti" class="form-select">
                                                                    <?php
                                                                    $tahunSekarang = date('Y');
                                                                    for ($i = $tahunSekarang; $i >= $tahunSekarang - 1; $i--) {
                                                                        echo "<option value='$i'>$i</option>";
                                                                    }
                                                                    ?>
                                                                </select>
                                                            </div>

                                                            <!-- 10. Pegawai -->
                                                            <div class="col-md-12">
                                                                <label for="pegawai" class="form-label">
                                                                    Pegawai <span class="text-danger">*</span>
                                                                    <span id="infoSisaCuti" class="ms-2 text-primary fw-bold"></span>
                                                                </label>
                                                                <select class="form-select js-pegawai-search" id="pegawai" name="pegawai" style="width: 100%;" required></select>
                                                            </div>

                                                            <!-- 11. Alasan cuti -->
                                                            <div class="col-md-12">
                                                                <label for="alasanCuti" class="form-label">Alasan Cuti <span class="text-danger">*</span></label>
                                                                <textarea class="form-control" id="alasanCuti" name="alasanCuti" rows="3" maxlength="300"></textarea>
                                                                <small class="text-muted">Maksimal 300 karakter</small>
                                                            </div>

                                                            <!-- 12. Lampiran -->
                                                            <div class="col-md-12">
                                                                <label for="lampiran" class="form-label">Lampiran (PDF)</label>
                                                                <!-- Keterangan khusus saat edit -->
                                                                <span id="lampiranNote" class="text-danger d-none">
                                                                    (Upload ulang jika ingin mengganti file sebelumnya).
                                                                </span>
                                                                <input type="file" class="form-control" id="lampiran" name="lampiran" accept="application/pdf">
                                                                <small class="text-muted">Hanya file PDF maksimal 1 MB</small>
                                                            </div>

                                                            <!-- 13. Keterangan -->
                                                            <div class="col-md-12">
                                                                <label for="keterangan" class="form-label">Keterangan</label>
                                                                <textarea class="form-control" id="keterangan" name="keterangan" rows="3"></textarea>
                                                            </div>

                                                        </div>
                                                    </div>

                                                    <!-- Footer -->
                                                    <div class="modal-footer">
                                                        <button type="submit" id="btnSubmit" class="btn btn-success">Simpan</button>
                                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                                    </div>
                                                </form>

                                            </div>
                                        </div>
                                    </div>
                                    <!-- akhir modal tambah + edit -->

                                    <!-- Modal Detail Surat Cuti -->
                                    <div class="modal fade" id="modalDetailCuti" tabindex="-1" aria-labelledby="modalDetailCutiLabel" aria-hidden="true">
                                        <div class="modal-dialog modal-lg">
                                            <div class="modal-content">
                                                <div class="modal-header text-white">
                                                    <h5 class="modal-title" id="modalDetailCutiLabel">Detail Surat Cuti</h5>
                                                    <button type="button" class="btn-close btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                </div>
                                                <div class="modal-body">
                                                    <table class="table table-striped table-bordered">
                                                        <tbody>
                                                            <tr>
                                                                <th style="width: 30%">Nomor Surat</th>
                                                                <td id="detailNoSuratCuti"></td>
                                                            </tr>
                                                            <tr>
                                                                <th>Tanggal Surat</th>
                                                                <td id="detailTglSuratCuti"></td>
                                                            </tr>
                                                            <tr>
                                                                <th>NIP</th>
                                                                <td id="detailNip"></td>
                                                            </tr>
                                                            <tr>
                                                                <th>Nama Pegawai</th>
                                                                <td id="detailNama"></td>
                                                            </tr>
                                                            <tr>
                                                                <th>Jenis Cuti</th>
                                                                <td id="detailJenisCuti"></td>
                                                            </tr>
                                                            <tr>
                                                                <th>Lama Cuti</th>
                                                                <td id="detailLamaCuti"></td>
                                                            </tr>
                                                            <tr>
                                                                <th>Tanggal Mulai</th>
                                                                <td id="detailAwalCuti"></td>
                                                            </tr>
                                                            <tr>
                                                                <th>Tanggal Akhir</th>
                                                                <td id="detailAkhirCuti"></td>
                                                            </tr>
                                                            <tr>
                                                                <th>Alamat Selama Cuti</th>
                                                                <td id="detailAlamatCuti"></td>
                                                            </tr>
                                                            <tr>
                                                                <th>Alasan Cuti</th>
                                                                <td id="detailAlasanCuti"></td>
                                                            </tr>
                                                            <tr>
                                                                <th>Keterangan</th>
                                                                <td id="detailKeteranganCuti"></td>
                                                            </tr>
                                                            <tr>
                                                                <th>Dibuat Pada</th>
                                                                <td id="detailCreatedAt"></td>
                                                            </tr>
                                                            <tr>
                                                                <th>Dibuat Oleh</th>
                                                                <td id="detailCreatedBy"></td>
                                                            </tr>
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
                                    <!-- Akhir Modal Detail Surat Cuti -->

                                    <!-- Modal Filter -->
                                    <div class="modal fade" id="filterModal" tabindex="-1" aria-labelledby="filterModalLabel" aria-hidden="true">
                                        <div class="modal-dialog modal-lg modal-dialog-scrollable">
                                            <div class="modal-content rounded-3 shadow-lg">

                                                <form action="<?= base_url('/log-surat-cuti') ?>" method="get">
                                                    <div class="modal-header text-white rounded-top">
                                                        <h5 class="modal-title" id="filterModalLabel">
                                                            <i class="bi bi-funnel"></i> Filter Data Surat Cuti
                                                        </h5>
                                                        <button type="button" class="btn-close btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                                                    </div>

                                                    <div class="modal-body">
                                                        <div class="row g-3">

                                                            <!-- Jenis Cuti -->
                                                            <div class="col-md-4">
                                                                <label class="form-label fw-semibold">Jenis Cuti</label>
                                                                <select name="jenisCuti" class="form-select">
                                                                    <option value="">-- Jenis Cuti --</option>
                                                                    <?php foreach ($jenisCuti as $jc): ?>
                                                                        <option value="<?= $jc['id_jenis_cuti'] ?>"
                                                                            <?= ($_GET['jenisCuti'] ?? '') == $jc['id_jenis_cuti'] ? 'selected' : '' ?>>
                                                                            <?= esc($jc['nama_jenis_cuti']) ?>
                                                                        </option>
                                                                    <?php endforeach; ?>
                                                                </select>
                                                            </div>

                                                            <!-- Bulan -->
                                                            <div class="col-md-4">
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
                                                                        <option value="<?= $num ?>"
                                                                            <?= ($bulanSekarang == $num && empty($_GET['bulan'])) || ($_GET['bulan'] ?? '') == $num ? 'selected' : '' ?>>
                                                                            <?= $nama ?>
                                                                        </option>
                                                                    <?php endforeach; ?>
                                                                </select>
                                                            </div>

                                                            <!-- Tahun -->
                                                            <div class="col-md-4">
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
                                                                <input type="text" name="nomorsuratcuti" autocomplete="off"
                                                                    class="form-control"
                                                                    value="<?= esc($_GET['nomorsuratcuti'] ?? '') ?>">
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
                                <div class="card-body" id="logsuratcuti-list">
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
                                                        <th>Jenis Cuti</th>
                                                        <th>Lampiran</th>
                                                        <th>Aksi</th>
                                                    </tr>
                                                </thead>

                                                <tbody>
                                                    <?php if (!empty($suratCuti)): ?>
                                                        <?php foreach ($suratCuti as $i => $row): ?>
                                                            <tr class="align-middle">
                                                                <td class="text-center"><?= $i + 1 ?></td>
                                                                <td><?= esc($row['tgl_surat_cuti']) ?></td>
                                                                <td><?= esc($row['no_surat_cuti']) ?></td>
                                                                <td><?= esc($row['nip']) ?></td>
                                                                <td><?= esc($row['nama_peg']) ?></td>
                                                                <td><?= esc($row['nama_jurusan'] ?? '-') ?></td>
                                                                <td><?= esc($row['nama_jenis_cuti']) ?></td>
                                                                <td class="text-center">
                                                                    <?php if (!empty($row['lampiran_cuti'])): ?>
                                                                        <a href="<?= base_url('uploads/cuti/' . $row['lampiran_cuti']) ?>" target="_blank" class="text-danger"
                                                                            title="Lihat Lampiran">
                                                                            <i class="ri-file-pdf-2-line" style="font-size: 18px;"></i>
                                                                        </a>
                                                                    <?php else: ?>
                                                                        <i class="ri-close-circle-line text-muted" style="font-size: 18px;" title="Tidak Ada Lampiran"></i>
                                                                    <?php endif; ?>
                                                                </td>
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

                                                                            <!-- Button Detail -->
                                                                            <li>
                                                                                <a class="dropdown-item text-primary" href="#"
                                                                                    onclick="showDetailCuti(this)"
                                                                                    data-no="<?= esc($row['no_surat_cuti']) ?>"
                                                                                    data-tgl="<?= esc($row['tgl_surat_cuti']) ?>"
                                                                                    data-nip="<?= esc($row['nip']) ?>"
                                                                                    data-nama="<?= esc($row['nama_peg']) ?>"
                                                                                    data-jenis="<?= esc($row['nama_jenis_cuti']) ?>"
                                                                                    data-lama="<?= esc($row['lama_cuti']) . ' ' . esc($row['satuan_cuti']) ?>"
                                                                                    data-awal="<?= esc($row['tgl_mulai_cuti']) ?>"
                                                                                    data-akhir="<?= esc($row['tgl_akhir_cuti']) ?>"
                                                                                    data-alamat="<?= esc($row['alamat_cuti']) ?>"
                                                                                    data-alasan="<?= esc($row['alasan_cuti']) ?>"
                                                                                    data-keterangan="<?= esc($row['keterangan_cuti']) ?>"
                                                                                    data-created="<?= esc($row['created_at']) ?>"
                                                                                    data-createdby="<?= esc($row['dibuat_oleh'] ?? '-') ?>"
                                                                                    data-lampiran="<?= esc($row['lampiran_cuti']) ?>">
                                                                                    <i class="ri-search-eye-line me-2"></i> Detail
                                                                                </a>
                                                                            </li>

                                                                            <!-- Button Edit -->
                                                                            <li>
                                                                                <a class="dropdown-item text-warning" href="#"
                                                                                    onclick="editDataCuti(this)"
                                                                                    data-id="<?= $row['id_cuti'] ?>"
                                                                                    data-tglsurat="<?= $row['tgl_surat_cuti'] ?>"
                                                                                    data-nomorsurat="<?= $row['no_surat_cuti'] ?>"
                                                                                    data-lamacuti="<?= $row['lama_cuti'] ?>"
                                                                                    data-satuancuti="<?= $row['satuan_cuti'] ?>"
                                                                                    data-awalcuti="<?= $row['tgl_mulai_cuti'] ?>"
                                                                                    data-akhircuti="<?= $row['tgl_akhir_cuti'] ?>"
                                                                                    data-jeniscuti="<?= $row['id_jenis_cuti'] ?>"
                                                                                    data-alamatcuti="<?= $row['alamat_cuti'] ?>"
                                                                                    data-alasan="<?= $row['alasan_cuti'] ?>"
                                                                                    data-keterangan="<?= $row['keterangan_cuti'] ?>"
                                                                                    data-pegawai="<?= $row['id_peg'] ?>"
                                                                                    data-namapegawai="<?= $row['nama_peg'] ?>">
                                                                                    <i class="ri-edit-line me-2"></i> Ubah
                                                                                </a>
                                                                            </li>

                                                                            <!-- Divider -->
                                                                            <li>
                                                                                <hr class="dropdown-divider">
                                                                            </li>

                                                                            <!-- Button Hapus -->
                                                                            <li>
                                                                                <a class="dropdown-item text-danger" href="#"
                                                                                    onclick="hapusCuti(this)"
                                                                                    data-id="<?= $row['id_cuti'] ?>">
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
                                                            <td colspan="9" class="text-center text-muted">Tidak ada data surat cuti</td>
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

    <!-- Vendor Scripts -->
    <?= $this->include('partials/vendor-scripts') ?>
    <script src="<?= base_url('assets/libs/sweetalert2/sweetalert2.min.js') ?>"></script>
    <script src="<?= base_url('assets/js/app.js') ?>"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

    <!-- Flash Messages -->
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

    <script>
        // 🔹 Select2 Init (fungsi reusable)
        function initSelect2(selector, parentModal) {
            $(selector).select2({
                dropdownParent: $(parentModal),
                placeholder: "Cari pegawai...",
                allowClear: true,
                width: '100%',
                minimumInputLength: 2,
                ajax: {
                    url: '<?= base_url("log-surat-cuti/search") ?>',
                    dataType: 'json',
                    delay: 250,
                    data: params => ({
                        q: params.term
                    }),
                    processResults: data => ({
                        results: data
                    }),
                    cache: true
                }
            });
        }

        $(document).ready(function() {
            initSelect2('.js-pegawai-search', '#modalLogSurat');
            initSelect2('#filterpegawai', '#filterModal');
            initSelect2('#editPegawai', '#modalEditSurat');
        });

        // 🔹 Hapus Cuti
        function hapusCuti(el) {
            const id = el.getAttribute('data-id');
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
            }).then(result => {
                if (result.isConfirmed) {
                    fetch(`/log-surat-cuti/delete/${id}`, {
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
                            }).then(() => location.reload());
                        })
                        .catch(err => Swal.fire('Error', 'Terjadi kesalahan: ' + err.message, 'error'));
                }
            });
        }

        // 🔹 Detail Cuti
        function showDetailCuti(el) {
            // Set nilai
            document.getElementById('detailNoSuratCuti').textContent = el.dataset.no;
            document.getElementById('detailTglSuratCuti').textContent = el.dataset.tgl;
            document.getElementById('detailNip').textContent = el.dataset.nip;
            document.getElementById('detailNama').textContent = el.dataset.nama;
            document.getElementById('detailJenisCuti').textContent = el.dataset.jenis;
            document.getElementById('detailLamaCuti').textContent = el.dataset.lama;
            document.getElementById('detailAwalCuti').textContent = el.dataset.awal;
            document.getElementById('detailAkhirCuti').textContent = el.dataset.akhir;
            document.getElementById('detailAlamatCuti').textContent = el.dataset.alamat;
            document.getElementById('detailAlasanCuti').textContent = el.dataset.alasan;
            document.getElementById('detailKeteranganCuti').textContent = el.dataset.keterangan;

            // Format tanggal created_at
            if (el.dataset.created) {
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
            } else {
                document.getElementById('detailCreatedAt').textContent = '-';
            }
            document.getElementById('detailCreatedBy').textContent = el.dataset.createdby;

            // Lampiran
            if (el.dataset.lampiran) {
                document.getElementById('detailLampiranInfo').innerHTML = `
            <a href="/uploads/cuti/${el.dataset.lampiran}" target="_blank" class="btn btn-sm btn-outline-primary">
                <i class="ri-download-line"></i> Download
            </a>`;
                document.getElementById('detailLampiranPreview').innerHTML = `
            <div class="border rounded p-2" style="height:400px;">
                <iframe src="/uploads/cuti/${el.dataset.lampiran}" 
                        width="100%" height="100%" 
                        style="border:none;" type="application/pdf"></iframe>
            </div>`;
            } else {
                document.getElementById('detailLampiranInfo').innerHTML = `<span class="text-muted">Tidak ada</span>`;
                document.getElementById('detailLampiranPreview').innerHTML = ``;
            }

            // Show modal
            new bootstrap.Modal(document.getElementById('modalDetailCuti')).show();
        }

        // 🔹 Load Sisa Cuti

        function loadSisaCuti() {
            let idPeg = $('#pegawai').val();
            let idJenis = $('#jenisCuti').val();
            let tahun = $('#tahunCuti').val();

            if (idPeg && idJenis && tahun) {
                $.ajax({
                    url: "<?= base_url('/log-surat-cuti/get-sisa-cuti') ?>",
                    type: "GET",
                    data: {
                        idPeg: idPeg,
                        idJenis: idJenis,
                        tahun: tahun
                    },
                    success: function(res) {
                        if (res && res.sisa !== undefined) {
                            $('#infoSisaCuti').text("Sisa cuti tahunan: " + res.sisa + " hari");
                        } else {
                            $('#infoSisaCuti').text("Sisa cuti tahunan: -");
                        }
                    },
                    error: function() {
                        $('#infoSisaCuti').text("Gagal mengambil data sisa cuti.");
                    }
                });
            }
        }

        $('#pegawai, #jenisCuti, #tahunCuti').on('change', function() {
            loadSisaCuti();
        });
    </script>

    <!-- Hitung Tanggal Akhir Cuti Otomatis -->
    <script>
        $(document).ready(function() {
            function hitungTanggalAkhir() {
                let lama = parseInt($('#lamaCuti').val());
                let satuan = $('#satuanCuti').val();
                let awal = $('#awalCuti').val();

                if (!lama || !satuan || !awal) return;

                let startDate = new Date(awal);

                if (satuan === 'hari') {
                    startDate.setDate(startDate.getDate() + (lama - 1));
                } else if (satuan === 'bulan') {
                    startDate.setMonth(startDate.getMonth() + lama);
                    startDate.setDate(startDate.getDate() - 1);
                } else if (satuan === 'tahun') {
                    startDate.setFullYear(startDate.getFullYear() + lama);
                    startDate.setDate(startDate.getDate() - 1);
                }

                let yyyy = startDate.getFullYear();
                let mm = String(startDate.getMonth() + 1).padStart(2, '0');
                let dd = String(startDate.getDate()).padStart(2, '0');

                $('#akhirCuti').val(`${yyyy}-${mm}-${dd}`);
            }

            $('#lamaCuti, #satuanCuti, #awalCuti').on('input change', hitungTanggalAkhir);
        });
    </script>

    <!-- Konfirmasi Ekspor Cuti -->
    <script>
        document.getElementById('confirmExportCuti').addEventListener('click', function() {
            // Tutup modal
            let exportModal = bootstrap.Modal.getInstance(document.getElementById('exportModal'));
            exportModal.hide();

            // Setelah modal tertutup, mulai download
            setTimeout(() => {
                window.location.href = "<?= base_url('/log-surat-cuti/export?' . http_build_query($_GET)) ?>";
            }, 300); // delay kecil biar animasi close smooth
        });
    </script>

    <script>
        // Counter animasi angka
        document.querySelectorAll(".count-up").forEach(el => {
            let target = +el.getAttribute("data-count");
            let count = 0;
            let step = Math.ceil(target / 50); // jumlah step animasi
            let speed = 30; // kecepatan (ms)

            let update = setInterval(() => {
                count += step;
                if (count >= target) {
                    count = target;
                    clearInterval(update);
                }
                el.textContent = count;
            }, speed);
        });
    </script>

    <!-- Filter Tahun Cuti -->
    <script>
        $('#jenisCuti').on('change', function() {
            var jenis = $(this).val();
            if (jenis == '1') { // anggap id 1 = cuti tahunan
                $('#tahunCutiContainer').removeClass('d-none');
            } else {
                $('#tahunCutiContainer').addClass('d-none');
            }
        });
    </script>

    <script>
        // 🔹 Reset form saat modal ditutup (supaya tidak nyangkut data lama)
        const modalLogSurat = document.getElementById('modalLogSurat');
        modalLogSurat.addEventListener('hidden.bs.modal', function() {
            const form = document.getElementById('formLogSurat');
            form.reset();
            form.setAttribute("action", "<?= base_url('/log-surat-cuti/store') ?>");
            document.getElementById('modalLogSuratLabel').innerText = "Tambah Log Surat Cuti";
            document.querySelector("#formLogSurat button[type=submit]").innerText = "Simpan";
            $('#pegawai').val(null).trigger('change'); // reset select2
            document.getElementById('infoSisaCuti').innerText = "";
            document.getElementById('lampiranNote').classList.add('d-none');
        });

        function editDataCuti(el) {
            const data = el.dataset;

            // set judul
            document.getElementById("modalLogSuratLabel").innerText = "Edit Log Surat Cuti";

            // isi form
            document.getElementById("id_cuti").value = data.id;
            document.getElementById("tglSuratCuti").value = data.tglsurat;
            document.getElementById("nomorSuratCuti").value = data.nomorsurat;
            document.getElementById("lamaCuti").value = data.lamacuti;
            document.getElementById("satuanCuti").value = data.satuancuti;
            document.getElementById("awalCuti").value = data.awalcuti;
            document.getElementById("akhirCuti").value = data.akhircuti;
            document.getElementById("jenisCuti").value = data.jeniscuti;
            document.getElementById("alamatCuti").value = data.alamatcuti;
            document.getElementById("alasanCuti").value = data.alasan;
            document.getElementById("keterangan").value = data.keterangan;

            // tampilkan note lampiran
            document.getElementById('lampiranNote').classList.remove('d-none');


            // set pegawai (kalau pakai select2 biasanya butuh trigger)
            const pegawaiSelect = $("#pegawai");
            const option = new Option(data.namapegawai, data.pegawai, true, true);
            pegawaiSelect.append(option).trigger('change');

            // set action ke update
            document.getElementById("formLogSurat").action = "<?= base_url('/log-surat-cuti/update') ?>";

            // buka modal
            const modal = new bootstrap.Modal(document.getElementById("modalLogSurat"));
            modal.show();
        }

        function tambahDataCuti() {
            document.getElementById("modalLogSuratLabel").innerText = "Tambah Log Surat Cuti";
            document.getElementById("formLogSurat").reset();
            document.getElementById("id_cuti").value = "";

            // sembunyikan note lampiran
            document.getElementById('lampiranNote').classList.add('d-none');

            $("#pegawai").val(null).trigger('change');

            document.getElementById("formLogSurat").action = "<?= base_url('/log-surat-cuti/store') ?>";

            const modal = new bootstrap.Modal(document.getElementById("modalLogSurat"));
            modal.show();
        }
    </script>


</body>

</html>