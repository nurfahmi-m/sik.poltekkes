<?= $this->include('partials/main') ?>

<head>

    <?php echo view('partials/title-meta', array('title' => 'Master Pegawai')); ?>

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
                                <div class="card-header">
                                    <div class="card-header d-flex justify-content-between align-items-center">
                                        <h5 class="mb-0">MASTER DATA PEGAWAI</h5>

                                        <!-- Search Box -->
                                        <form method="get" class="mb-4" action="">
                                            <div class="d-flex flex-wrap gap-2 align-items-center">
                                                <div class="flex-grow-1">
                                                    <div class="input-group">
                                                        <span class="input-group-text bg-white border-end-0">
                                                            <i class="ri-search-line text-muted"></i>
                                                        </span>
                                                        <input type="text" name="keyword" class="form-control border-start-0 ps-0"
                                                            placeholder="Cari pegawai..." autocomplete="off"
                                                            value="<?= esc($keyword ?? '') ?>">
                                                    </div>
                                                </div>

                                                <button type="submit" class="btn btn-primary">
                                                    <i class="ri-search-line me-1"></i> Cari
                                                </button>

                                                <!-- 🔹 Tombol Export langsung ke route export -->
                                                <a href="<?= base_url('apps-master-pegawai/export') ?>" class="btn btn-success">
                                                    <i class="ri-download-2-line me-1"></i> Export
                                                </a>
                                            </div>
                                        </form>

                                        <!-- Akhir Search Box -->

                                    </div>

                                    <div class="card-body" id="pegawai-list">
                                        <div class="table-responsive">
                                            <table class="table table-bordered table-striped mt-3">
                                                <thead class="table-light">
                                                    <tr>
                                                        <th>No.</th>
                                                        <th>NIP</th>
                                                        <th>Nama Pegawai</th>
                                                        <th>Jabatan</th>
                                                        <th>Pangkat - Gol.</th>
                                                        <th>Jurusan</th>
                                                        <th>Kepegawaian</th>
                                                        <th>Status</th>
                                                        <th>Aksi</th>
                                                    </tr>
                                                </thead>
                                                <tbody class="list">
                                                    <?php if (!empty($pegawai)) : ?>
                                                        <?php
                                                        $no = 1 + ($pager->getCurrentPage('master_pegawai_duk') - 1) * $pager->getPerPage('master_pegawai_duk');
                                                        ?>

                                                        <?php foreach ($pegawai as $row) : ?>
                                                            <tr>
                                                                <td><?= $no++ ?></td>
                                                                <td class="nip"><?= $row['nip']; ?></td>
                                                                <td class="nama_peg"><?= $row['nama_peg']; ?></td>
                                                                <td class="jabatan"><?= $row['jabatan']; ?></td>
                                                                <td class="pangkat_gol"><?= $row['nama_pangkat_gol']; ?></td>
                                                                <td class="jurusan"><?= $row['nama_jurusan'] ?? '-'; ?></td>
                                                                <td class="nama_status">
                                                                    <?php
                                                                    $statusText = $row['nama_status'] ?? '-';
                                                                    if ($statusText == 'CPNS') {
                                                                        $badgeClass = 'badge bg-primary';
                                                                    } elseif ($statusText == 'PNS') {
                                                                        $badgeClass = 'badge bg-success';
                                                                    } elseif ($statusText == 'PPPK') {
                                                                        $badgeClass = 'badge bg-info';
                                                                    } elseif ($statusText == 'Outsourcing') {
                                                                        $badgeClass = 'badge bg-dark';
                                                                    } else {
                                                                        $badgeClass = 'badge bg-secondary';
                                                                    }
                                                                    ?>
                                                                    <div class="text-center">
                                                                        <span class="<?= $badgeClass; ?>"><?= $statusText; ?></span>
                                                                    </div>
                                                                </td>
                                                                <td>
                                                                    <?php
                                                                    if ($row['status_aktif'] == 'Aktif') {
                                                                        $badgeClass = 'badge bg-warning';
                                                                    } elseif ($row['status_aktif'] == 'Nonaktif') {
                                                                        $badgeClass = 'badge bg-danger';
                                                                    }
                                                                    ?>
                                                                    <div class="text-center">
                                                                        <span class="<?= $badgeClass; ?>"><?= $row['status_aktif']; ?></span>
                                                                    </div>
                                                                </td>
                                                                <td>
                                                                    <ul class="list-inline hstack gap-2 mb-0">
                                                                        <li class="list-inline-item">
                                                                            <div class="dropdown">
                                                                                <button
                                                                                    class="btn btn-soft-secondary btn-sm dropdown"
                                                                                    type="button"
                                                                                    data-bs-toggle="dropdown"
                                                                                    aria-expanded="false">
                                                                                    <i class="ri-more-fill align-middle"></i>
                                                                                </button>

                                                                                <ul class="dropdown-menu dropdown-menu-end">
                                                                                    <!-- Tombol Detail -->
                                                                                    <li>
                                                                                        <a
                                                                                            href="#"
                                                                                            class="dropdown-item text-info"
                                                                                            data-bs-toggle="modal"
                                                                                            data-bs-target="#detailModal"
                                                                                            data-id="<?= $row['id_peg'] ?>"
                                                                                            data-nama="<?= esc($row['nama_peg']) ?>"
                                                                                            data-nip="<?= esc($row['nip']) ?>"
                                                                                            data-tempatlahir="<?= esc($row['tempat_lahir']) ?>"
                                                                                            data-tanggallahir="<?= esc($row['tanggal_lahir']) ?>"
                                                                                            data-pangkatgol="<?= esc($row['nama_pangkat_gol']) ?>"
                                                                                            data-tmtpangkat="<?= esc($row['tmt_pangkat']) ?>"
                                                                                            data-jabatan="<?= esc($row['jabatan']) ?>"
                                                                                            data-jurusan="<?= esc($row['nama_jurusan'] ?? '-') ?>"
                                                                                            data-kepegawaian="<?= esc($row['nama_status'] ?? '-') ?>"
                                                                                            data-status="<?= esc($row['status_aktif']) ?>">
                                                                                            <i class="ri-eye-fill align-bottom me-2 text-muted"></i>
                                                                                            Detail
                                                                                        </a>
                                                                                    </li>

                                                                                    <!-- Tombol Edit -->
                                                                                    <li>
                                                                                        <a
                                                                                            class="dropdown-item edit-item-btn"
                                                                                            href="#showModal"
                                                                                            data-bs-toggle="modal">
                                                                                            <i class="ri-pencil-fill align-bottom me-2 text-muted"></i>
                                                                                            Edit
                                                                                        </a>
                                                                                    </li>

                                                                                    <li>
                                                                                        <?php if ($row['status_aktif'] === 'Aktif'): ?>
                                                                                            <!-- Tombol Nonaktifkan -->
                                                                                            <form action="<?= base_url('apps-master-pegawai/nonaktifkan') ?>" method="post" style="display:inline;">
                                                                                                <?= csrf_field() ?>
                                                                                                <input type="hidden" name="id_peg" value="<?= $row['id_peg'] ?>">
                                                                                                <button type="submit" class="dropdown-item text-danger">
                                                                                                    <i class="ri-user-unfollow-line align-bottom me-2 text-muted"></i>
                                                                                                    Nonaktifkan
                                                                                                </button>
                                                                                            </form>
                                                                                        <?php else: ?>
                                                                                            <!-- Tombol Aktifkan -->
                                                                                            <form action="<?= base_url('apps-master-pegawai/aktifkan') ?>" method="post" style="display:inline;">
                                                                                                <?= csrf_field() ?>
                                                                                                <input type="hidden" name="id_peg" value="<?= $row['id_peg'] ?>">
                                                                                                <button type="submit" class="dropdown-item text-success">
                                                                                                    <i class="ri-user-follow-line align-bottom me-2 text-muted"></i>
                                                                                                    Aktifkan
                                                                                                </button>
                                                                                            </form>
                                                                                        <?php endif; ?>
                                                                                    </li>

                                                                                </ul>
                                                                            </div>
                                                                        </li>
                                                                    </ul>
                                                                </td>

                                                            </tr>
                                                        <?php endforeach; ?>
                                                    <?php else : ?>
                                                        <tr>
                                                            <td colspan="7" class="text-center">Tidak ada data</td>
                                                        </tr>
                                                    <?php endif; ?>
                                                </tbody>
                                            </table>
                                            <!-- Pagination Bootstrap -->
                                            <div class="d-flex justify-content-end mt-3">
                                                <?= $pager->links('master_pegawai_duk', 'bootstrap5') ?>
                                            </div>
                                            <!-- End Pagination Bootstrap -->
                                            </tbody>
                                            </table>

                                            <!-- Pagination Bootstrap -->


                                            <!-- End Pagination Bootstrap -->
                                        </div>
                                    </div>
                                </div>
                            </div>

                        </div>

                    </div>

                    <?= $this->include('partials/footer') ?>

                </div>
            </div>
        </div>
        <!-- Akhir konten -->
    </div>




    <?= $this->include('partials/vendor-scripts') ?>

    <!-- list.js min js -->

    <!-- List.js -->
    <!-- List.js -> Pagination -->

    <!-- Akhir List.js -> Pagination -->

    <!-- List.js -> Search -->
    <script>
        document.querySelector('.search').addEventListener('keyup', function() {
            const keyword = this.value.toLowerCase();
            const rows = document.querySelectorAll('#pegawai-list tbody tr');

            rows.forEach(row => {
                const nip = row.querySelector('.nip')?.textContent.toLowerCase() || '';
                const nama = row.querySelector('.nama_peg')?.textContent.toLowerCase() || '';
                const jabatan = row.querySelector('.jabatan')?.textContent.toLowerCase() || '';
                const jurusan = row.querySelector('.jurusan')?.textContent.toLowerCase() || '';
                const pangkat_gol = row.querySelector('.nama_pangkat_gol')?.textContent.toLowerCase() || '';
                const status = row.querySelector('.nama_status')?.textContent.toLowerCase() || '';

                const match = nip.includes(keyword) ||
                    nama.includes(keyword) ||
                    jabatan.includes(keyword) ||
                    jurusan.includes(keyword) ||
                    pangkat_gol.includes(keyword) ||
                    status.includes(keyword);

                row.style.display = match ? '' : 'none';
            });
        });
    </script>
    <!--Akhir List.js -> Search -->

    <!-- Sweet Alerts js -->
    <script src="<?= base_url('assets/libs/sweetalert2/sweetalert2.min.js') ?>"></script>

    <!-- App js -->
    <script src="<?= base_url('assets/js/app.js') ?>"></script>
</body>

</html>