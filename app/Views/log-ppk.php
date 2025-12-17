<?= $this->include('partials/main') ?>

<head>

    <?php echo view('partials/title-meta', array('title' => 'Log PPK')); ?>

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
                                    <h5 class="mb-0">LOG PPK</h5>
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

                                    <!-- Modal Filter -->
                                    <div class="modal fade" id="filterModal" tabindex="-1" aria-labelledby="filterModalLabel" aria-hidden="true">
                                        <div class="modal-dialog modal-lg modal-dialog-scrollable">
                                            <div class="modal-content rounded-3 shadow-lg">

                                                <form action="<?= base_url('/log-surat-ppk') ?>" method="get">
                                                    <div class="modal-header text-white rounded-top">
                                                        <h5 class="modal-title" id="filterModalLabel">
                                                            <i class="bi bi-funnel"></i> Filter Data PPK
                                                        </h5>
                                                        <button type="button" class="btn-close btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                                                    </div>

                                                    <div class="modal-body">
                                                        <div class="row g-3">

                                                            <!-- Bulan -->
                                                            <div class="col-md-6">
                                                                <label class="form-label fw-semibold">Bulan</label>
                                                                <select name="bulan" class="form-select">
                                                                    <option value="">-- Pilih Bulan --</option>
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
                                                            <div class="col-md-6">
                                                                <label class="form-label fw-semibold">Tahun</label>
                                                                <select name="tahun" class="form-select">
                                                                    <option value="">-- Pilih Tahun --</option>
                                                                    <?php
                                                                    $tahunSekarang = date('Y');
                                                                    for ($t = $tahunSekarang; $t >= 2024; $t--): ?>
                                                                        <option value="<?= $t ?>" <?= ($_GET['tahun'] ?? $tahunSekarang) == $t ? 'selected' : '' ?>>
                                                                            <?= $t ?>
                                                                        </option>
                                                                    <?php endfor; ?>
                                                                </select>
                                                            </div>

                                                            <!-- Jurusan -->
                                                            <div class="col-md-6">
                                                                <label class="form-label fw-semibold">Jurusan</label>
                                                                <select name="jurusan" class="form-select">
                                                                    <option value="">-- Pilih Jurusan --</option>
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
                                                            <div class="col-md-6">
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

                                    <!-- modal tambah + edit -->
                                    <div class="modal fade" id="modalLogSurat" tabindex="-1" aria-labelledby="modalLogSuratLabel" aria-hidden="true">
                                        <div class="modal-dialog modal-lg">
                                            <div class="modal-content">

                                                <!-- Header -->
                                                <div class="modal-header text-white">
                                                    <h5 class="modal-title" id="modalLogSuratLabel">Tambah Log PPK</h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                </div>

                                                <!-- Form -->
                                                <form id="formLogSurat" action="<?= base_url('/log-ppk/store') ?>" method="post" enctype="multipart/form-data">
                                                    <div class="modal-body">
                                                        <div class="row g-3">

                                                            <!-- 🔹 Hidden ID untuk mode edit -->
                                                            <input type="hidden" id="id_log_ppk" name="id_log_ppk">

                                                            <!-- 🔹 Tanggal Surat, Tahun & Bulan -->
                                                            <div class="col-md-6">
                                                                <label for="tanggalSurat" class="form-label">Tanggal Surat <span class="text-danger">*</span></label>
                                                                <input type="date" class="form-control" id="tanggalSurat" name="tanggalSurat" required>
                                                            </div>

                                                            <div class="col-md-3">
                                                                <label for="tahunPpk" class="form-label">Tahun <span class="text-danger">*</span></label>
                                                                <select class="form-select" id="tahunPpk" name="tahunPpk" required>
                                                                    <option value="2025">2025</option>
                                                                    <option value="2026">2026</option>
                                                                </select>
                                                            </div>

                                                            <div class="col-md-3">
                                                                <label for="bulanPpk" class="form-label">Bulan <span class="text-danger">*</span></label>
                                                                <select class="form-select" id="bulanPpk" name="bulanPpk" required>
                                                                    <option value="1">Januari</option>
                                                                    <option value="2">Februari</option>
                                                                    <option value="3">Maret</option>
                                                                    <option value="4">April</option>
                                                                    <option value="5">Mei</option>
                                                                    <option value="6">Juni</option>
                                                                    <option value="7">Juli</option>
                                                                    <option value="8">Agustus</option>
                                                                    <option value="9">September</option>
                                                                    <option value="10">Oktober</option>
                                                                    <option value="11">November</option>
                                                                    <option value="12">Desember</option>
                                                                </select>
                                                            </div>

                                                            <!-- 🔹 Pegawai -->
                                                            <div class="col-md-12">
                                                                <label for="idPegawai" class="form-label">
                                                                    Pegawai <span class="text-danger">*</span>
                                                                </label>
                                                                <select class="form-select js-pegawai-search" id="idPegawai" name="idPegawai" style="width: 100%;" required></select>
                                                            </div>

                                                            <!-- 🔹 Presentase & Penilaian -->
                                                            <div class="col-md-4">
                                                                <label for="persentase" class="form-label">
                                                                    Presentase Efektifitas Kerja <span class="text-danger">*</span>
                                                                </label>
                                                                <div class="input-group">
                                                                    <input type="number" class="form-control" id="persentase"
                                                                        name="persentase"
                                                                        min="0" max="100" step="0.01" placeholder="0 - 100" required>
                                                                    <span class="input-group-text">%</span>
                                                                </div>
                                                            </div>

                                                            <div class="col-md-4">
                                                                <label for="penilaian" class="form-label">Penilaian</label>
                                                                <div id="penilaian" class="fw-bold text-center"></div>
                                                            </div>

                                                            <div class="col-md-4"><!-- kosong untuk keseimbangan --></div>

                                                            <!-- 🔹 Lampiran -->
                                                            <div class="col-md-12">
                                                                <label for="lampiran" class="form-label">Lampiran <span class="text-danger">*</span> (PDF PPK yang sudah ditandatangani)</label>
                                                                <!-- Keterangan khusus saat edit -->
                                                                <span id="lampiranNote" class="text-danger d-none">
                                                                    (Upload ulang jika ingin mengganti file sebelumnya).
                                                                </span>
                                                                <input type="file" class="form-control" id="lampiran" name="lampiran" accept="application/pdf" required>
                                                                <small class="text-muted">Maksimal 1 MB</small>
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

                                    <!-- Modal Detail PPK -->
                                    <div class="modal fade" id="modalDetailPpk" tabindex="-1" aria-labelledby="modalDetailPpkLabel" aria-hidden="true">
                                        <div class="modal-dialog modal-lg">
                                            <div class="modal-content">
                                                <div class="modal-header text-white">
                                                    <h5 class="modal-title" id="modalDetailPpkLabel">Detail PPK</h5>
                                                    <button type="button" class="btn-close btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                </div>
                                                <div class="modal-body">
                                                    <table class="table table-striped table-bordered">
                                                        <tbody>
                                                            <tr>
                                                                <th style="width: 30%">Tanggal Surat</th>
                                                                <td id="detailTglSuratPpk"></td>
                                                            </tr>
                                                            <tr>
                                                                <th>Periode</th>
                                                                <td id="detailPeriodePpk"></td>
                                                            </tr>
                                                            <tr>
                                                                <th>NIP</th>
                                                                <td id="detailNipPpk"></td>
                                                            </tr>
                                                            <tr>
                                                                <th>Nama Pegawai</th>
                                                                <td id="detailNamaPpk"></td>
                                                            </tr>
                                                            <tr>
                                                                <th>Persentase Efektivitas</th>
                                                                <td id="detailPersentasePpk"></td>
                                                            </tr>
                                                            <tr>
                                                                <th>Dibuat Pada</th>
                                                                <td id="detailCreatedAtPpk"></td>
                                                            </tr>
                                                            <tr>
                                                                <th>Dibuat Oleh</th>
                                                                <td id="detailCreatedByPpk"></td>
                                                            </tr>
                                                            <tr>
                                                                <th>Diubah Pada</th>
                                                                <td id="detailUpdatedAtPpk"></td>
                                                            </tr>
                                                            <tr>
                                                                <th>Diubah Oleh</th>
                                                                <td id="detailUpdatedByPpk"></td>
                                                            </tr>
                                                            <tr>
                                                                <th>Lampiran</th>
                                                                <td id="detailLampiranPpk"></td>
                                                            </tr>
                                                            <tr>
                                                                <td colspan="2" id="detailLampiranPreviewPpk" class="pt-3"></td>
                                                            </tr>
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- Akhir Modal Detail PPK -->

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
                                                    <button type="button" class="btn btn-success" id="confirmExportPPK">
                                                        <i class="bi bi-check-circle"></i> Ya, Download
                                                    </button>
                                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                                                        <i class="bi bi-x-circle"></i> Batal
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Modal Filter -->

                                    <!-- Akhir Modal Filter -->

                                </div>

                                <!-- Tabel Log PPK -->
                                <div class="card-body" id="logppk-list">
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
                                                        <th>Tahun</th>
                                                        <th>Bulan</th>
                                                        <th>NIP</th>
                                                        <th>Nama Pegawai</th>
                                                        <th>Unit / Jurusan</th>
                                                        <th>Presentase Efektifitas Kerja</th>
                                                        <th>Lampiran</th>
                                                        <th>Aksi</th>
                                                    </tr>
                                                </thead>

                                                <tbody>
                                                    <?php if (!empty($suratPpk)): ?>
                                                        <?php foreach ($suratPpk as $i => $row): ?>
                                                            <tr class="align-middle">
                                                                <td class="text-center"><?= $i + 1 ?></td>
                                                                <td><?= esc($row['tgl_surat_ppk']) ?></td>
                                                                <td><?= esc($row['tahun_ppk']) ?></td>
                                                                <td><?= esc($bulanList[(int)$row['bulan_ppk']] ?? '-') ?></td>
                                                                <td><?= esc($row['nip']) ?></td>
                                                                <td><?= esc($row['nama_peg']) ?></td>
                                                                <td><?= esc($row['jurusan'] ?? '-') ?></td>
                                                                <td>
                                                                    <?= esc($row['persentase_efektivitas_ppk']) ?> % &nbsp;
                                                                    <?php
                                                                    $val = (float)$row['persentase_efektivitas_ppk'];
                                                                    $badge = '';
                                                                    if ($val >= 91) {
                                                                        $badge = '<span class="badge bg-success ms-2 p-2">Sangat Baik</span>';
                                                                    } elseif ($val >= 76) {
                                                                        $badge = '<span class="badge bg-primary ms-2 p-2">Baik</span>';
                                                                    } elseif ($val >= 61) {
                                                                        $badge = '<span class="badge bg-warning text-dark ms-2 p-2">Cukup</span>';
                                                                    } elseif ($val >= 51) {
                                                                        $badge = '<span class="badge bg-orange bg-gradient text-dark ms-2 p-2">Kurang</span>';
                                                                    } elseif ($val >= 0) {
                                                                        $badge = '<span class="badge bg-danger ms-2 p-2">Buruk</span>';
                                                                    }
                                                                    echo $badge;
                                                                    ?>
                                                                </td>
                                                                <td class="text-center">
                                                                    <?php if (!empty($row['lampiran_ppk'])): ?>
                                                                        <a href="<?= base_url('uploads/ppk/' . $row['lampiran_ppk']) ?>" target="_blank" class="text-danger"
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
                                                                                    onclick="showDetailPpk(this)"
                                                                                    data-tgl="<?= esc($row['tgl_surat_ppk']) ?>"
                                                                                    data-periode="<?= esc($bulanList[$row['bulan_ppk']] ?? $row['bulan_ppk']) . ' ' . esc($row['tahun_ppk']) ?>"
                                                                                    data-nip="<?= esc($row['nip']) ?>"
                                                                                    data-nama="<?= esc($row['nama_peg']) ?>"
                                                                                    data-persentase="<?= esc($row['persentase_efektivitas_ppk']) ?>"
                                                                                    data-lampiran="<?= esc($row['lampiran_ppk']) ?>"
                                                                                    data-created="<?= esc($row['created_at']) ?>"
                                                                                    data-createdby="<?= esc($row['dibuat_oleh'] ?? '-') ?>"
                                                                                    data-updated="<?= esc($row['updated_at']) ?>"
                                                                                    data-updatedby="<?= esc($row['diubah_oleh'] ?? '-') ?>">
                                                                                    <i class="ri-search-eye-line me-2"></i> Detail
                                                                                </a>
                                                                            </li>

                                                                            <!-- Button Edit -->
                                                                            <li>
                                                                                <a class="dropdown-item text-warning" href="#"
                                                                                    onclick="editDataPpk(this)"
                                                                                    data-id="<?= $row['id_log_ppk'] ?>"
                                                                                    data-tglsurat="<?= $row['tgl_surat_ppk'] ?>"
                                                                                    data-bulan="<?= $row['bulan_ppk'] ?>"
                                                                                    data-tahun="<?= $row['tahun_ppk'] ?>"
                                                                                    data-pegawai="<?= $row['id_peg'] ?>"
                                                                                    data-namapegawai="<?= $row['nama_peg'] ?>"
                                                                                    data-nip="<?= $row['nip'] ?>"
                                                                                    data-persentase="<?= $row['persentase_efektivitas_ppk'] ?>"
                                                                                    data-lampiran="<?= $row['lampiran_ppk'] ?>">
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
                                                                                    onclick="hapusPpk(this)"
                                                                                    data-id="<?= $row['id_log_ppk'] ?>">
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
                                                            <td colspan="10" class="text-center text-muted">Tidak ada data PPK</td>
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
                    url: '<?= base_url("log-ppk/search") ?>',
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

        // 🔹 Hapus PPK
        function hapusPpk(el) {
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
                    fetch(`/log-ppk/delete/${id}`, {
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
    </script>

    <script>
        const presentaseInput = document.getElementById("persentase");
        const penilaianDiv = document.getElementById("penilaian");

        presentaseInput.addEventListener("input", function() {
            let val = parseFloat(this.value);
            let result = "";
            let colorClass = "";

            if (!isNaN(val)) {
                if (val > 10000) {
                    result = "Maksimal 100";
                    colorClass = "badge bg-secondary";
                } else if (val >= 91 && val <= 200) {
                    result = "Sangat Baik";
                    colorClass = "badge bg-success";
                } else if (val >= 76) {
                    result = "Baik";
                    colorClass = "badge bg-primary";
                } else if (val >= 61) {
                    result = "Cukup";
                    colorClass = "badge bg-warning text-dark";
                } else if (val >= 51) {
                    result = "Kurang";
                    colorClass = "badge bg-orange bg-gradient text-dark";
                } else if (val >= 0) {
                    result = "Buruk";
                    colorClass = "badge bg-danger";
                }
            }

            penilaianDiv.innerHTML = result ? `<span class="${colorClass} p-2">${result}</span>` : "";
        });
    </script>

    <!-- SweetAlert -->
    <script>
        <?php if (session()->getFlashdata('error')): ?>
            Swal.fire({
                icon: 'error',
                title: 'Oops...',
                text: '<?= session()->getFlashdata("error"); ?>'
            });
        <?php endif; ?>

        <?php if (session()->getFlashdata('success')): ?>
            Swal.fire({
                icon: 'success',
                title: 'Berhasil',
                text: '<?= session()->getFlashdata("success"); ?>',
                timer: 1500,
                showConfirmButton: false
            });
        <?php endif; ?>
    </script>

    <!-- Detail PPK -->
    <script>
        function showDetailPpk(el) {
            document.getElementById("detailTglSuratPpk").innerText = el.dataset.tgl || "-";
            document.getElementById("detailPeriodePpk").innerText = el.dataset.periode || "-";
            document.getElementById("detailNipPpk").innerText = el.dataset.nip || "-";
            document.getElementById("detailNamaPpk").innerText = el.dataset.nama || "-";
            document.getElementById("detailPersentasePpk").innerText = el.dataset.persentase + " %" || "-";
            document.getElementById("detailCreatedAtPpk").innerText = el.dataset.created || "-";
            document.getElementById("detailCreatedByPpk").innerText = el.dataset.createdby || "-";
            document.getElementById("detailUpdatedAtPpk").innerText = el.dataset.updated || "-";
            document.getElementById("detailUpdatedByPpk").innerText = el.dataset.updatedby || "-";

            // Lampiran
            const lampiranCell = document.getElementById("detailLampiranPpk");
            const lampiranPrev = document.getElementById("detailLampiranPreviewPpk");
            if (el.dataset.lampiran) {
                lampiranCell.innerHTML = `<a href="/uploads/ppk/${el.dataset.lampiran}" target="_blank" class="btn btn-sm btn-info">Lihat Lampiran</a>`;
                lampiranPrev.innerHTML = `<embed src="/uploads/ppk/${el.dataset.lampiran}" type="application/pdf" width="100%" height="400px">`;
            } else {
                lampiranCell.innerText = "-";
                lampiranPrev.innerHTML = "";
            }

            // Buka modal
            new bootstrap.Modal(document.getElementById("modalDetailPpk")).show();
        }
    </script>

    <script>
        function editDataPpk(el) {
            event.preventDefault();

            // Ubah judul modal
            document.getElementById("modalLogSuratLabel").innerText = "Edit Log PPK";

            // Ubah action form ke endpoint update
            const form = document.getElementById("formLogSurat");
            form.action = "<?= base_url('/log-ppk/update') ?>"; // pastikan route update sudah ada di Routes.php

            // Isi data dari atribut tombol
            document.getElementById("id_log_ppk").value = el.dataset.id;
            document.getElementById("tanggalSurat").value = el.dataset.tglsurat;
            document.getElementById("tahunPpk").value = el.dataset.tahun;
            document.getElementById("bulanPpk").value = el.dataset.bulan;
            document.getElementById("persentase").value = el.dataset.persentase;

            // --- Pegawai (handle Select2) ---
            const pegawaiSelect = $('#idPegawai');
            const idPeg = el.dataset.pegawai;
            const namaPeg = el.dataset.namapegawai + " (" + el.dataset.nip + ")";

            // Tambahkan option kalau belum ada
            if (pegawaiSelect.find("option[value='" + idPeg + "']").length === 0) {
                const newOption = new Option(namaPeg, idPeg, true, true);
                pegawaiSelect.append(newOption).trigger('change');
            } else {
                pegawaiSelect.val(idPeg).trigger('change');
            }

            // File lampiran opsional saat edit
            document.getElementById("lampiran").required = false;
            document.getElementById("lampiranNote").classList.remove("d-none");

            // Tombol submit ubah teks
            document.getElementById("btnSubmit").innerText = "Update";

            // Tampilkan modal
            new bootstrap.Modal(document.getElementById("modalLogSurat")).show();
        }
    </script>

    <script>
        document.getElementById('confirmExportPPK').addEventListener('click', function() {
            // Ambil nilai dari modal filter
            const bulan = document.getElementById('bulanFilter')?.value || '';
            const tahun = document.getElementById('tahunFilter')?.value || '';
            const pegawai = document.getElementById('pegawaiFilter')?.value || '';
            const jurusan = document.getElementById('jurusanFilter')?.value || '';

            // Bangun URL export dengan query string
            const url = `<?= base_url('/log-ppk/export') ?>?bulan=${bulan}&tahun=${tahun}&pegawai=${pegawai}&jurusan=${jurusan}`;

            // Tutup modal
            const exportModal = bootstrap.Modal.getInstance(document.getElementById('exportModal'));
            exportModal.hide();

            // Arahkan ke URL export (langsung download Excel)  
            window.location.href = url;
        });
    </script>


</body>

</html>