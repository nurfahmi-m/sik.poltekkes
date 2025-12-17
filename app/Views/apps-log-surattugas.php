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
                                    <button type="button" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#exportModal">
                                        <i class="bi bi-file-earmark-excel"></i> Export
                                    </button>

                                    <!-- Modal Export -->
                                    <div class="modal fade" id="exportModal" tabindex="-1" aria-labelledby="exportModalLabel" aria-hidden="true">
                                        <div class="modal-dialog">
                                            <div class="modal-content">
                                                <form id="formExport" action="<?= base_url('log-surat-tugas/export') ?>" method="get">
                                                    <div class="modal-header">
                                                        <h5 class="modal-title" id="exportModalLabel">Export Data Surat Tugas</h5>
                                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                    </div>

                                                    <div class="modal-body">
                                                        <div class="mb-3">
                                                            <label for="jurusan" class="form-label">Pilih Jurusan</label>
                                                            <select name="jurusan" id="jurusan" class="form-select">
                                                                <option value="">-- Semua Jurusan --</option>
                                                                <?php foreach ($jurusanList as $jur): ?>
                                                                    <option value="<?= esc($jur['jurusan']) ?>">
                                                                        <?= esc($jur['jurusan']) ?>
                                                                    </option>
                                                                <?php endforeach; ?>
                                                            </select>
                                                        </div>

                                                        <div class="mb-3">
                                                            <label for="bulan" class="form-label">Pilih Bulan</label>
                                                            <select name="bulan" id="bulan" class="form-select" required>
                                                                <option value="">-- Pilih Bulan --</option>
                                                                <?php for ($i = 1; $i <= 12; $i++): ?>
                                                                    <option value="<?= str_pad($i, 2, '0', STR_PAD_LEFT) ?>"><?= date('F', mktime(0, 0, 0, $i, 10)) ?></option>
                                                                <?php endfor; ?>
                                                            </select>
                                                        </div>

                                                        <div class="mb-3">
                                                            <label for="tahun" class="form-label">Pilih Tahun</label>
                                                            <select name="tahun" id="tahun" class="form-select" required>
                                                                <option value="">-- Pilih Tahun --</option>
                                                                <?php for ($y = 2024; $y <= date('Y'); $y++): ?>
                                                                    <option value="<?= $y ?>"><?= $y ?></option>
                                                                <?php endfor; ?>
                                                            </select>
                                                        </div>
                                                    </div>

                                                    <div class="modal-footer">
                                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                                        <button type="submit" class="btn btn-success"><i class="bi bi-file-earmark-excel"></i> Export</button>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- Akhir Modal Export -->
                                </div>
                            </div>
                        </div>


                        <div class="col-lg-12">
                            <div class="card">
                                <?php if (session()->has('errors')): ?>
                                    <div class="alert alert-danger">
                                        <ul>
                                            <?php foreach (session('errors') as $error): ?>
                                                <li><?= esc($error) ?></li>
                                            <?php endforeach ?>
                                        </ul>
                                    </div>
                                <?php endif; ?>
                                <div class="card-header d-flex justify-content-between align-items-center">
                                    <!-- Button tambah log -->
                                    <button class="btn btn-info add-btn" data-bs-toggle="modal" data-bs-target="#modalLogSurat"><i class="ri-add-fill me-1 align-bottom"></i> Tambah Log </button>

                                    <div class="modal fade" id="modalLogSurat" tabindex="-1" aria-labelledby="modalLogSuratLabel" aria-hidden="true">
                                        <div class="modal-dialog modal-lg">
                                            <div class="modal-content">
                                                <!-- Header -->
                                                <div class="modal-header">
                                                    <h5 class="modal-title" id="modalLogSuratLabel">Input Log Surat Tugas</h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                </div>

                                                <!-- Body -->
                                                <div class="modal-body">
                                                    <form id="formLogSurat" action="<?= base_url('/log-surat-tugas/simpan') ?>" method="post" enctype="multipart/form-data">
                                                        <div class="row">
                                                            <div class="col-md-6 mb-3">
                                                                <label for="tgl_surat_st" class="form-label">Tanggal Surat <span class="text-danger">*</span></label>
                                                                <input type="date" class="form-control" id="tgl_surat_st" name="tgl_surat_st" required>
                                                            </div>
                                                            <div class="col-md-6 mb-3">
                                                                <label for="no_surat_st" class="form-label">Nomor Surat <span class="text-danger">*</span></label>
                                                                <input type="text" class="form-control" autocomplete="off" id="no_surat_st" name="no_surat_st" required>
                                                            </div>
                                                        </div>
                                                        <div class="row">
                                                            <div class="col-md-6 mb-3">
                                                                <label for="tgl_pelaksanaan_st" class="form-label">Tanggal Pelaksanaan <span class="text-danger">*</span></label>
                                                                <input type="date" class="form-control" id="tgl_pelaksanaan_st" name="tgl_pelaksanaan_st" required>
                                                            </div>
                                                            <div class="col-md-6 mb-3">
                                                                <label for="tgl_akhirpelaksanaan_st" class="form-label">Tanggal Akhir Pelaksanaan <span class="text-danger">*</span></label>
                                                                <input type="date" class="form-control" id="tgl_akhirpelaksanaan_st" name="tgl_akhirpelaksanaan_st" required>
                                                            </div>
                                                        </div>
                                                        <div class="mb-3">
                                                            <label for="kota_st" class="form-label">Kota <span class="text-danger">*</span></label>
                                                            <input type="text" class="form-control" autocomplete="off" id="kota_st" name="kota_st" required>
                                                        </div>
                                                        <div class="mb-3">
                                                            <label for="biaya_st" class="form-label">
                                                                Biaya <span class="text-danger">*</span>
                                                            </label>
                                                            <select class="form-select" id="biaya_st" name="biaya_st" required>
                                                                <option value="" disabled selected>Pilih sumber biaya</option>
                                                                <option value="Dipa Poltekkes Jakarta 2 Tahun 2025">Dipa Poltekkes Jakarta 2 Tahun 2025</option>
                                                                <option value="Mandiri">Mandiri</option>
                                                                <option value="Lainnya (Isi pada Keterangan)">Lainnya (Isi pada Keterangan)</option>
                                                            </select>
                                                        </div>
                                                        <div class="mb-3">
                                                            <label for="kehadiran_st" class="form-label">
                                                                Kehadiran <span class="text-danger">*</span>
                                                            </label>
                                                            <select class="form-select" id="kehadiran_st" name="kehadiran_st" required>
                                                                <option value="" disabled selected>Pilih Kehadiran</option>
                                                                <option value="Tidak Absen">Tidak Absen</option>
                                                                <option value="Wajib Absen">Wajib Absen</option>
                                                                <option value="Lainnya (Isi pada Keterangan)">Lainnya (Isi pada Keterangan)</option>
                                                            </select>
                                                        </div>

                                                        <div class="mb-3">
                                                            <label for="hal_st" class="form-label">Hal <span class="text-danger">*</span>
                                                            </label>
                                                            <textarea type="text" class="form-control" id="hal_st" name="hal_st" rows="3" required></textarea>
                                                        </div>
                                                        <div class="mb-3 position-relative">
                                                            <label for="nama" class="form-label">Nama <span class="text-danger">*</span></label>
                                                            <input type="text" class="form-control" id="nama" name="nama" placeholder="Ketik nama pegawai..." autocomplete="off">
                                                            <div id="namaList" class="list-group position-absolute w-100" style="z-index: 1000;"></div>
                                                        </div>

                                                        <div class="mb-3">
                                                            <label for="nip" class="form-label">NIP</label>
                                                            <input type="text" class="form-control" id="nip" name="nip" readonly>
                                                        </div>
                                                        <div class="mb-3">
                                                            <label for="pangkat" class="form-label">Pangkat/Gol</label>
                                                            <input type="text" class="form-control" id="pangkat" name="pangkat" readonly>
                                                        </div>
                                                        <div class="mb-3">
                                                            <label for="jabatan" class="form-label">Jabatan</label>
                                                            <input type="text" class="form-control" id="jabatan" name="jabatan" readonly>
                                                        </div>
                                                        <div class="mb-3">
                                                            <label for="jurusan" class="form-label">Unit Kerja</label>
                                                            <input type="text" class="form-control" id="jurusan" name="jurusan" readonly>
                                                        </div>
                                                        <div class="mb-3">
                                                            <label for="lampiranSurat" class="form-label">Lampiran (.pdf maks 2 MB)</label>
                                                            <input type="file" class="form-control" id="lampiranSurat" name="lampiranSurat" accept=".pdf*">
                                                        </div>
                                                        <div class="mb-3">
                                                            <label for="keterangan_st" class="form-label">Keterangan</label>
                                                            <textarea type="text" class="form-control" id="keterangan_st" name="keterangan_st" rows="3" required></textarea>
                                                        </div>
                                                    </form>
                                                </div>

                                                <!-- Footer -->
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Batal</button>
                                                    <button type="submit" form="formLogSurat" class="btn btn-primary">Simpan</button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Filter -->
                                    <form id="filterForm" class="row g-3 align-items-end">
                                        <div class="col-md-4">
                                            <select class="form-select" id="filterBulan">
                                                <option value="">Semua Bulan</option>
                                                <?php
                                                $bulanList = array_unique(array_map(fn($row) => date('F', strtotime($row['tgl_surat_st'])), $logSurattugas));
                                                foreach ($bulanList as $bulan) {
                                                    echo "<option value=\"$bulan\">$bulan</option>";
                                                }
                                                ?>
                                            </select>
                                        </div>
                                        <div class="col-md-4">
                                            <select class="form-select" id="filterJurusan">
                                                <option value="">Semua Jurusan</option>
                                                <?php
                                                $jurusanList = array_unique(array_column($logSurattugas, 'jurusan'));
                                                foreach ($jurusanList as $jurusan) {
                                                    echo "<option value=\"$jurusan\">$jurusan</option>";
                                                }
                                                ?>
                                            </select>
                                        </div>

                                        <div class="col-md-4">
                                            <div class="input-group">
                                                <span class="input-group-text"><i class="ri-search-line"></i></span>
                                                <input id="searchBox" class="search form-control" placeholder="Cari surat..." />
                                            </div>
                                        </div>
                                    </form>
                                </div>
                                <!-- Akhir Button tambah log, filter, dan search -->

                                <!-- Tabel Log Surat -->
                                <div class="card-body" id="logsurattugas-list">
                                    <div class="table-responsive">
                                        <table class="table table-bordered table-striped mt-3" style="font-size: 13px;">
                                            <thead class=" table-light">
                                                <tr>
                                                    <th>No.</th>
                                                    <th>Tgl. Surat</th>
                                                    <th>No. Surat</th>
                                                    <th>NIP</th>
                                                    <th>Nama Pegawai</th>
                                                    <th>Jurusan</th>
                                                    <th>Hal.</th>
                                                    <th>Lampiran</th>
                                                    <th>Created_at</th>
                                                    <th>Aksi</th>
                                                </tr>
                                            </thead>
                                            <tbody class="list">
                                                <?php if (!empty($logSurattugas)) : ?>
                                                    <?php
                                                    $no = 1;
                                                    foreach ($logSurattugas as $row) : ?>
                                                        <tr>
                                                            <td><?= $no++ ?></td>
                                                            <td class="tgl_surat_st" style="min-width: 95px;"><?= date('d-m-Y', strtotime($row['tgl_surat_st'])) ?></td>
                                                            <td class="no_surat_st"><?= esc($row['no_surat_st']) ?></td>
                                                            <td class="nip"><?= esc($row['nip']) ?></td>
                                                            <td class="nama_peg"><?= esc($row['nama_peg']) ?></td>
                                                            <td class="jurusan"><?= esc($row['jurusan']) ?></td>
                                                            <td class="hal_st" style="max-width: 300px;">
                                                                <?php
                                                                $halPreview = substr($row['hal_st'], 0, 200);
                                                                $halFull = esc($row['hal_st']);
                                                                ?>
                                                                <span class="hal-preview"><?= esc($halPreview) ?><?= strlen($row['hal_st']) > 200 ? '...' : '' ?></span>
                                                                <span class="hal-full d-none"><?= $halFull ?></span>

                                                                <?php if (strlen($row['hal_st']) > 200): ?>
                                                                    <a href="#" class="see-more-link text-primary" style="font-size: 0.9em;">See more</a>
                                                                    <a href="#" class="see-less-link text-danger d-none" style="font-size: 0.9em;">See less</a>
                                                                <?php endif; ?>
                                                            </td>

                                                            <td>
                                                                <?php if (!empty($row['lampiran_st'])) : ?>
                                                                    <a href="<?= base_url('uploads/' . $row['lampiran_st']) ?>" target="_blank">Lihat</a>
                                                                <?php else : ?>
                                                                    <span class="text-muted">-</span>
                                                                <?php endif; ?>
                                                            </td>
                                                            <td class="created_at"><?= esc($row['created_at']) ?></td>
                                                            <td>
                                                                <ul class="list-inline hstack gap-2 mb-0">
                                                                    <li class="list-inline-item">
                                                                        <div class="dropdown">
                                                                            <button class="btn btn-soft-secondary btn-sm dropdown" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                                                                <i class="ri-more-fill align-middle"></i>
                                                                            </button>
                                                                            <ul class="dropdown-menu dropdown-menu-end">
                                                                                <li>
                                                                                    <a class="dropdown-item detail-item-btn" href="/log-surat-tugas/detail/<?= $row['id_log_st'] ?>">
                                                                                        <i class="ri-search-eye-line align-bottom me-2 text-muted"></i> Detail
                                                                                    </a>
                                                                                </li>
                                                                                <li>
                                                                                    <a class="dropdown-item edit-item-btn" href="#showModal" data-bs-toggle="modal">
                                                                                        <i class="ri-pencil-fill align-bottom me-2 text-muted"></i> Ubah
                                                                                    </a>
                                                                                </li>
                                                                                <li>
                                                                                    <a class="dropdown-item remove-item-btn" href="#" data-id="<?= $row['id_log_st'] ?>">
                                                                                        <i class="ri-delete-bin-fill align-bottom me-2 text-muted"></i> Hapus
                                                                                    </a>
                                                                                </li>
                                                                            </ul>
                                                                        </div>
                                                                    </li>
                                                                </ul>
                                                            </td>
                                                        </tr>
                                                    <?php endforeach ?>
                                                <?php else : ?>
                                                    <tr>
                                                        <td colspan="9" class="text-center">Tidak ada data</td>
                                                    </tr>
                                                <?php endif ?>
                                            </tbody>
                                        </table>

                                        <!-- Pagination Bootstrap -->

                                        <!-- End Pagination Bootstrap -->
                                    </div>
                                </div>
                                <!-- Akhir Tabel Log Surat -->
                            </div>
                            <div class="modal fade" id="detailModal" tabindex="-1" aria-labelledby="detailModalLabel" aria-hidden="true">
                                <div class="modal-dialog modal-lg">
                                    <div class="modal-content">

                                        <div class="modal-header">
                                            <h5 class="modal-title" id="detailModalLabel">Detail Surat Tugas</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                        </div>

                                        <div class="modal-body">
                                            <table class="table table-bordered">
                                                <tbody>
                                                    <tr>
                                                        <th>Tanggal Surat</th>
                                                        <td id="detail_tgl_surat_st"></td>
                                                    </tr>
                                                    <tr>
                                                        <th>No. Surat</th>
                                                        <td id="detail_no_surat_st"></td>
                                                    </tr>
                                                    <tr>
                                                        <th>Tgl Pelaksanaan</th>
                                                        <td id="detail_tgl_pelaksanaan_st"></td>
                                                    </tr>
                                                    <tr>
                                                        <th>Tgl Akhir Pelaksanaan</th>
                                                        <td id="detail_tgl_akhirpelaksanaan_st"></td>
                                                    </tr>
                                                    <tr>
                                                        <th>Kota</th>
                                                        <td id="detail_kota_st"></td>
                                                    </tr>
                                                    <tr>
                                                        <th>Biaya</th>
                                                        <td id="detail_biaya_st"></td>
                                                    </tr>
                                                    <tr>
                                                        <th>Kehadiran</th>
                                                        <td id="detail_kehadiran_st"></td>
                                                    </tr>
                                                    <tr>
                                                        <th>NIP</th>
                                                        <td id="detail_nip"></td>
                                                    </tr>
                                                    <tr>
                                                        <th>Nama Pegawai</th>
                                                        <td id="detail_nama_peg"></td>
                                                    </tr>
                                                    <tr>
                                                        <th>Jabatan</th>
                                                        <td id="detail_jabatan"></td>
                                                    </tr>
                                                    <tr>
                                                        <th>Pangkat/Gol</th>
                                                        <td id="detail_pangkat_gol"></td>
                                                    </tr>
                                                    <tr>
                                                        <th>Jurusan</th>
                                                        <td id="detail_jurusan"></td>
                                                    </tr>
                                                    <tr>
                                                        <th>Status Pegawai</th>
                                                        <td id="detail_status_peg"></td>
                                                    </tr>
                                                    <tr>
                                                        <th>Hal</th>
                                                        <td id="detail_hal_st" style="white-space: normal; word-wrap: break-word; word-break: break-word; vertical-align: top; max-width: 300px;"></td>
                                                    </tr>
                                                    <tr>
                                                        <th>Keterangan</th>
                                                        <td id="detail_keterangan_st" style="white-space: normal; word-wrap: break-word; word-break: break-word; vertical-align: top; max-width: 300px;"></td>
                                                    </tr>
                                                </tbody>
                                            </table>

                                            <div class="mt-3">
                                                <h6>Lampiran:</h6>
                                                <div id="detail_lampiran_st" class="text-center"></div>
                                            </div>

                                        </div>

                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                                        </div>

                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>
                    <?= $this->include('partials/footer') ?>
                </div>
                <!-- Akhir konten -->
            </div>
        </div>
    </div>

    <!-- Script -->
    <?= $this->include('partials/vendor-scripts') ?>

    <!-- list.js min js -->

    <!-- List.js -->
    <!-- List.js -> Pagination -->

    <!-- Akhir List.js -> Pagination -->

    <!-- List.js -> Search -->
    <script>
        document.querySelector('.search').addEventListener('keyup', function() {
            const keyword = this.value.toLowerCase();
            const rows = document.querySelectorAll('#logsurattugas-list tbody tr');

            rows.forEach(row => {
                const no_surat_st = row.querySelector('.no_surat_st')?.textContent.toLowerCase() || '';
                const tgl_surat_st = row.querySelector('.tgl_surat_st')?.textContent.toLowerCase() || '';
                const nip = row.querySelector('.nip')?.textContent.toLowerCase() || '';
                const nama = row.querySelector('.nama_peg')?.textContent.toLowerCase() || '';
                const jurusan = row.querySelector('.jurusan')?.textContent.toLowerCase() || '';
                const hal_st = row.querySelector('.hal_st')?.textContent.toLowerCase() || '';

                const match = no_surat_st.includes(keyword) || tgl_surat_st.includes(keyword) || nip.includes(keyword) || nama.includes(keyword) || jurusan.includes(keyword) || hal_st.includes(keyword);
                row.style.display = match ? '' : 'none';
            });
        });
    </script>
    <!--Akhir List.js -> Search -->

    <!-- JS Filter -->
    <script>
        function applyFilters() {
            const bulan = document.getElementById('filterBulan').value.toLowerCase();
            const jurusan = document.getElementById('filterJurusan').value.toLowerCase();
            const rows = document.querySelectorAll('#logsurattugas-list tbody tr');

            rows.forEach(row => {
                const tgl = row.querySelector('.tgl_surat_st')?.textContent || '';
                const jur = row.querySelector('.jurusan')?.textContent.toLowerCase() || '';

                // Ambil nama bulan dari tanggal (format: dd-mm-yyyy)
                const bulanSurat = new Date(tgl.split('-').reverse().join('-')).toLocaleString('default', {
                    month: 'long'
                }).toLowerCase();

                const matchBulan = !bulan || bulan === bulanSurat;
                const matchJurusan = !jurusan || jur === jurusan;

                row.style.display = (matchBulan && matchJurusan) ? '' : 'none';
            });
        }

        document.getElementById('filterBulan').addEventListener('change', applyFilters);
        document.getElementById('filterJurusan').addEventListener('change', applyFilters);
    </script>
    <!-- Akhir JS Filter -->

    <!-- JS Kolom Hal -->
    <script>
        document.querySelectorAll('.see-more-link').forEach(link => {
            link.addEventListener('click', function(e) {
                e.preventDefault();
                const td = this.closest('td');
                td.querySelector('.hal-preview').classList.add('d-none');
                td.querySelector('.hal-full').classList.remove('d-none');
                td.querySelector('.see-more-link').classList.add('d-none');
                td.querySelector('.see-less-link').classList.remove('d-none');
            });
        });

        document.querySelectorAll('.see-less-link').forEach(link => {
            link.addEventListener('click', function(e) {
                e.preventDefault();
                const td = this.closest('td');
                td.querySelector('.hal-preview').classList.remove('d-none');
                td.querySelector('.hal-full').classList.add('d-none');
                td.querySelector('.see-more-link').classList.remove('d-none');
                td.querySelector('.see-less-link').classList.add('d-none');
            });
        });
    </script>
    <!-- Akhir JS Kolom Hal -->



    <!-- Sweet Alerts js -->
    <script src="<?= base_url('assets/libs/sweetalert2/sweetalert2.min.js') ?>"></script>

    <!-- App js -->
    <script src="<?= base_url('assets/js/app.js') ?>"></script>

    <!-- Bootstrap JS -->


    <!-- Form Modal Buat Log Surat Baru -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const form = document.getElementById('formLogSurat');

            form.addEventListener('submit', function(e) {
                e.preventDefault(); // cegah reload

                let formData = new FormData(form);

                fetch(form.action, {
                        method: 'POST',
                        body: formData,
                        headers: {
                            'X-Requested-With': 'XMLHttpRequest' // penting biar CI4 tahu ini AJAX
                        }
                    })
                    .then(res => res.json())
                    .then(data => {
                        if (data.status === "success") {
                            // ✅ Tutup modal
                            const modal = bootstrap.Modal.getInstance(document.getElementById('modalLogSurat'));
                            modal.hide();

                            // ✅ Notifikasi sukses
                            Swal.fire({
                                icon: 'success',
                                title: 'Berhasil!',
                                text: data.message ?? "Data berhasil disimpan.",
                                timer: 2000,
                                showConfirmButton: false
                            }).then(() => {
                                location.reload(); // reload biar tabel update
                            });

                        } else if (data.status === "error") {
                            // tampilkan error dari validasi
                            Swal.fire({
                                icon: 'error',
                                title: 'Gagal!',
                                html: Object.values(data.errors).join("<br>")
                            });
                        }
                    })
                    .catch(err => {
                        console.error(err);
                        Swal.fire({
                            icon: 'error',
                            title: 'Oops!',
                            text: 'Terjadi kesalahan saat menyimpan data.'
                        });
                    });
            });
        });
    </script>

    <!-- Hapus Log surat -->
    <script>
        document.addEventListener('click', function(e) {
            if (e.target.closest('.remove-item-btn')) {
                e.preventDefault();

                let btn = e.target.closest('.remove-item-btn');
                let id = btn.getAttribute('data-id');

                Swal.fire({
                    title: 'Yakin hapus data?',
                    text: "Data ini tidak bisa dikembalikan lagi!",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#d33',
                    cancelButtonColor: '#6c757d',
                    confirmButtonText: 'Ya, hapus!',
                    cancelButtonText: 'Batal'
                }).then((result) => {
                    if (result.isConfirmed) {
                        fetch(`/log-surat-tugas/delete/${id}`, {
                                method: 'POST',
                                headers: {
                                    'Content-Type': 'application/json',
                                    'X-Requested-With': 'XMLHttpRequest'
                                },
                                body: JSON.stringify({
                                    _method: 'DELETE'
                                }) // untuk spoof method jika pakai CI4
                            })
                            .then(res => res.json())
                            .then(data => {
                                if (data.success) {
                                    Swal.fire('Terhapus!', data.message, 'success');
                                    // Hapus baris tabel langsung
                                    btn.closest('tr').remove();
                                } else {
                                    Swal.fire('Gagal!', data.message, 'error');
                                }
                            })
                            .catch(err => {
                                console.error(err);
                                Swal.fire('Error!', 'Terjadi kesalahan saat menghapus data.', 'error');
                            });
                    }
                });
            }
        });
    </script>

    <!-- pilih nama pada modal -->
    <script>
        document.getElementById('nama').addEventListener('change', function() {
            const selected = this.value.split('|');
            document.getElementById('nip').value = selected[1] || '';
            document.getElementById('pangkat').value = selected[2] || '';
            document.getElementById('jabatan').value = selected[3] || '';
            document.getElementById('jurusan').value = selected[4] || '';
        });
    </script>

    <script>
        document.getElementById('nama').addEventListener('keyup', function() {
            let keyword = this.value;
            if (keyword.length < 2) {
                document.getElementById('namaList').innerHTML = "";
                return;
            }

            fetch(`/log-surat-tugas/search?q=` + keyword)
                .then(res => res.json())
                .then(data => {
                    let html = "";
                    data.forEach(row => {
                        html += `<a href="#" class="list-group-item list-group-item-action" 
                            data-nip="${row.nip}" 
                            data-pangkat="${row.pangkat_gol}" 
                            data-jabatan="${row.jabatan}" 
                            data-jurusan="${row.jurusan}">
                            ${row.nama_peg}
                         </a>`;
                    });
                    document.getElementById('namaList').innerHTML = html;
                });
        });

        // saat klik salah satu hasil
        document.getElementById('namaList').addEventListener('click', function(e) {
            if (e.target && e.target.matches("a.list-group-item")) {
                const nama = e.target.textContent.trim().replace(/\s+/g, " ");
                // trim = hapus spasi depan/belakang
                // replace(/\s+/g," ") = ganti spasi beruntun jadi satu spasi

                document.getElementById('nama').value = nama;
                document.getElementById('nip').value = e.target.dataset.nip;
                document.getElementById('pangkat').value = e.target.dataset.pangkat;
                document.getElementById('jabatan').value = e.target.dataset.jabatan;
                document.getElementById('jurusan').value = e.target.dataset.jurusan;

                this.innerHTML = ""; // hapus daftar
                e.preventDefault();
            }
        });
    </script>

    <!-- <style>
        .pagination .page-link {
            border-radius: 6px;
            margin: 0 2px;
            transition: all 0.2s ease-in-out;
        }

        .pagination .page-item.active .page-link {
            background-color: #0d6efd;
            border-color: #0d6efd;
            color: #fff;
        }

        .pagination .page-link:hover {
            background-color: #e9ecef;
        }
    </style> -->

    <!-- Detail Modal -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            document.querySelectorAll('.detail-item-btn').forEach(btn => {
                btn.addEventListener('click', function(e) {
                    e.preventDefault();
                    const url = this.getAttribute('href');

                    fetch(url)
                        .then(res => res.json())
                        .then(data => {
                            // isi field
                            document.getElementById('detail_tgl_surat_st').innerText = data.tgl_surat_st;
                            document.getElementById('detail_no_surat_st').innerText = data.no_surat_st;
                            document.getElementById('detail_tgl_pelaksanaan_st').innerText = data.tgl_pelaksanaan_st;
                            document.getElementById('detail_tgl_akhirpelaksanaan_st').innerText = data.tgl_akhirpelaksanaan_st;
                            document.getElementById('detail_kota_st').innerText = data.kota_st;
                            document.getElementById('detail_biaya_st').innerText = data.biaya_st;
                            document.getElementById('detail_kehadiran_st').innerText = data.kehadiran_st;
                            document.getElementById('detail_nip').innerText = data.nip;
                            document.getElementById('detail_nama_peg').innerText = data.nama_peg ?? '-';
                            document.getElementById('detail_jabatan').innerText = data.jabatan ?? '-';
                            document.getElementById('detail_pangkat_gol').innerText = data.pangkat_gol ?? '-';
                            document.getElementById('detail_jurusan').innerText = data.jurusan ?? '-';
                            document.getElementById('detail_status_peg').innerText = data.status_peg ?? '-';
                            document.getElementById('detail_hal_st').innerText = data.hal_st;
                            document.getElementById('detail_keterangan_st').innerText = data.keterangan_st;

                            // lampiran
                            if (data.lampiran_st) {
                                const fileUrl = "<?= base_url('uploads') ?>/" + data.lampiran_st;
                                const ext = data.lampiran_st.split('.').pop().toLowerCase();

                                if (['jpg', 'jpeg', 'png', 'gif'].includes(ext)) {
                                    // kalau gambar tampilkan img
                                    document.getElementById('detail_lampiran_st').innerHTML = `
            <img src="${fileUrl}" alt="Lampiran" class="img-fluid rounded shadow-sm" style="max-height:400px; cursor: zoom-in;" onclick="this.requestFullscreen()" />
        `;
                                } else if (ext === 'pdf') {
                                    // kalau pdf pakai embed
                                    document.getElementById('detail_lampiran_st').innerHTML = `
            <embed src="${fileUrl}" type="application/pdf" width="100%" height="500px" />
        `;
                                } else {
                                    // selain itu kasih link download saja
                                    document.getElementById('detail_lampiran_st').innerHTML = `
            <a href="${fileUrl}" target="_blank" class="btn btn-primary">Download Lampiran</a>
        `;
                                }
                            } else {
                                document.getElementById('detail_lampiran_st').innerHTML =
                                    `<span class="text-muted">Tidak ada lampiran</span>`;
                            }



                            // tampilkan modal
                            const modal = new bootstrap.Modal(document.getElementById('detailModal'));
                            modal.show();
                        })
                        .catch(err => {
                            console.error(err);
                            alert('Gagal memuat data detail.');
                        });
                });
            });
        });
    </script>
    <!-- Akhir Detail Modal -->

</body>

</html>