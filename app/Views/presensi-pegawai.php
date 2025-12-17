<?= $this->include('partials/main') ?>

<head>

    <?php echo view('partials/title-meta', array('title' => 'Presensi Pegawai')); ?>

    <!-- Sweet Alert css-->
    <link href="<?= base_url('assets/libs/sweetalert2/sweetalert2.min.css') ?>" rel="stylesheet" type="text/css" />
    <link rel="stylesheet" href="https://code.jquery.com/ui/1.13.2/themes/base/jquery-ui.css">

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
                                    <h5 class="mb-0">PRESENSI PEGAWAI</h5>
                                </div>
                            </div>
                        </div>

                        <div class="col-lg-12">
                            <div class="card">
                                <?php
                                // Ambil nilai yang dikirim dari controller
                                $nama = $nama ?? '';
                                $idPegawai = $idPegawai ?? '';
                                $bulan = $bulan ?? '';
                                $tahun = $tahun ?? '';
                                ?>

                                <div class="card-header d-flex justify-content-between align-items-center">
                                    <form class="d-flex flex-wrap gap-2 align-items-center" method="GET" action="">
                                        <!-- 🔹 Input Nama Pegawai -->
                                        <div class="form-group mb-0 flex-grow-1" style="min-width: 250px;">
                                            <input type="text"
                                                id="namaPegawai"
                                                name="nama"
                                                class="form-control"
                                                placeholder="Ketik nama pegawai..."
                                                autocomplete="off"
                                                value="<?= esc($nama) ?>">
                                            <input type="hidden" id="idPegawai" name="id_peg" value="<?= esc($idPegawai) ?>">
                                        </div>

                                        <!-- 🔹 Dropdown Bulan -->
                                        <div class="form-group mb-0">
                                            <select name="bulan" class="form-select">
                                                <option value="">-- Bulan --</option>
                                                <?php
                                                $months = [
                                                    '01' => 'Januari',
                                                    '02' => 'Februari',
                                                    '03' => 'Maret',
                                                    '04' => 'April',
                                                    '05' => 'Mei',
                                                    '06' => 'Juni',
                                                    '07' => 'Juli',
                                                    '08' => 'Agustus',
                                                    '09' => 'September',
                                                    '10' => 'Oktober',
                                                    '11' => 'November',
                                                    '12' => 'Desember'
                                                ];
                                                foreach ($months as $num => $name):
                                                    $selected = ($bulan == $num) ? 'selected' : '';
                                                ?>
                                                    <option value="<?= $num ?>" <?= $selected ?>><?= $name ?></option>
                                                <?php endforeach; ?>
                                            </select>
                                        </div>

                                        <!-- 🔹 Dropdown Tahun -->
                                        <div class="form-group mb-0">
                                            <select name="tahun" class="form-select">
                                                <option value="">-- Tahun --</option>
                                                <?php
                                                $currentYear = date('Y');
                                                for ($y = $currentYear - 2; $y <= $currentYear + 1; $y++):
                                                    $selected = ($tahun == $y) ? 'selected' : '';
                                                ?>
                                                    <option value="<?= $y ?>" <?= $selected ?>><?= $y ?></option>
                                                <?php endfor; ?>
                                            </select>
                                        </div>

                                        <!-- 🔹 Tombol Cari -->
                                        <button type="submit" class="btn btn-primary">
                                            <i class="bx bx-search"></i> Cari
                                        </button>
                                    </form>
                                </div>


                                <!-- Tabel Presensi -->
                                <div class="card-body" id="presensipegawai-list">
                                    <div id="alert-container">
                                        <div class="table-responsive">

                                            <!-- Alert Data Tabel -->
                                            <?php if (!empty($pegawaiInfo)): ?>
                                                <div class="alert alert-info d-flex align-items-center mb-3 py-2 px-3" style="border-radius: 8px;">
                                                    <i class="bi bi-person-circle me-2 fs-5"></i>
                                                    <div class="fw-semibold me-2"><?= esc($pegawaiInfo['nama_peg']) ?></div>
                                                    <small class="text-muted">
                                                        (NIP: <?= esc($pegawaiInfo['nip'] ?? '-') ?> | <?= esc($pegawaiInfo['nama_jurusan'] ?? '-') ?>)
                                                    </small>
                                                </div>
                                            <?php endif; ?>


                                            <table class="table table-bordered table-striped mt-3" style="font-size: 13px;">
                                                <thead class=" table-light">
                                                    <tr>
                                                        <th>No.</th>
                                                        <th>Hari</th>
                                                        <th>Tanggal</th>
                                                        <th>Awal Tugas</th>
                                                        <th>Akhir Tugas</th>
                                                        <th>Masuk</th>
                                                        <th>Keluar</th>
                                                        <th>Terlambat</th>
                                                        <th>Pulang Awal</th>
                                                        <th>Waktu Lembur</th>
                                                        <th>Waktu Kerja</th>
                                                        <th>Status</th>
                                                        <th>Lama Hadir</th>
                                                        <th>Keterangan</th>
                                                    </tr>
                                                </thead>

                                                <tbody>
                                                    <?php
                                                    function hariIndo($hariInggris)
                                                    {
                                                        $map = [
                                                            'Sunday'    => 'Minggu',
                                                            'Monday'    => 'Senin',
                                                            'Tuesday'   => 'Selasa',
                                                            'Wednesday' => 'Rabu',
                                                            'Thursday'  => 'Kamis',
                                                            'Friday'    => 'Jumat',
                                                            'Saturday'  => 'Sabtu'
                                                        ];
                                                        return $map[$hariInggris] ?? $hariInggris;
                                                    }
                                                    ?>
                                                    <?php if (!empty($presensiPegawai)): ?>
                                                        <?php foreach ($presensiPegawai as $i => $row): ?>
                                                            <?php
                                                            // Tentukan warna baris
                                                            switch ($row['status']) {
                                                                case 'Belum Absen':
                                                                    $warna = 'table-warning';
                                                                    break;
                                                                case 'Libur':
                                                                    $warna = 'table-secondary';
                                                                    break;
                                                                case 'Hadir':
                                                                    $warna = 'table-success';
                                                                    break;
                                                                case 'Izin':
                                                                    $warna = 'table-info';
                                                                    break;
                                                                case 'Sakit':
                                                                    $warna = 'table-danger';
                                                                    break;
                                                                default:
                                                                    $warna = '';
                                                                    break;
                                                            }

                                                            // Dapatkan hari dari tanggal
                                                            $hari = date('l', strtotime($row['tanggal']));

                                                            $awalRaw = $row['awal_tugas'] ?? '';
                                                            $akhirRaw = $row['akhir_tugas'] ?? '';

                                                            // Normalisasi ke default kalau kosong, null, atau 00:00:00 / 0000-00-00 00:00:00
                                                            if (empty($awalRaw) || $awalRaw === '00:00:00' || $awalRaw === '0000-00-00 00:00:00') {
                                                                $awalTugas = '07:30';
                                                            } else {
                                                                $awalTugas = date('H:i', strtotime($awalRaw));
                                                            }

                                                            if (empty($akhirRaw) || $akhirRaw === '00:00:00' || $akhirRaw === '0000-00-00 00:00:00') {
                                                                $akhirTugas = ($hari === 'Friday') ? '16:30' : '16:00';
                                                            } else {
                                                                $akhirTugas = date('H:i', strtotime($akhirRaw));
                                                            }

                                                            ?>
                                                            <tr class="<?= $warna ?>">
                                                                <td><?= $i + 1 ?></td>
                                                                <td><?= hariIndo($hari) ?></td>
                                                                <td class="nowrap"><?= date('d-m-Y', strtotime($row['tanggal'])) ?></td>
                                                                <td><?= $awalTugas ?></td>
                                                                <td><?= $akhirTugas ?></td>
                                                                <td><?= $row['jam_masuk'] ?></td>
                                                                <td><?= $row['jam_keluar'] ?></td>
                                                                <td><?= $row['terlambat'] ?></td>
                                                                <td><?= $row['pulang_awal'] ?></td>
                                                                <td><?= $row['waktu_lembur'] ?></td>
                                                                <td><?= $row['waktu_kerja'] ?></td>
                                                                <td><?= $row['status'] ?></td>
                                                                <td><?= $row['lama_hadir'] ?></td>
                                                                <td><?= $row['keterangan'] ?></td>
                                                            </tr>
                                                        <?php endforeach; ?>

                                                    <?php else: ?>
                                                        <tr>
                                                            <td colspan="17" class="text-center text-muted">Tidak ada data presensi pegawai</td>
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
    <script src="https://code.jquery.com/ui/1.13.2/jquery-ui.min.js"></script>

    <script>
        // 🔹 Reusable fungsi AJAX search pegawai
        const pegawaiSearchAjax = {
            url: '<?= base_url("presensi-pegawai/search") ?>',
            dataType: 'json',
            delay: 250,
            data: params => ({
                q: params.term || params.q
            }),
            processResults: data => ({
                results: data
            }),
            cache: true,
            error: (xhr, status, error) => console.error('Search Error:', error)
        };

        // 🔹 Init Select2
        function initSelect2(selector, parentModal = 'body') {
            $(selector).select2({
                dropdownParent: $(parentModal),
                placeholder: "Cari pegawai...",
                allowClear: true,
                width: '100%',
                minimumInputLength: 2,
                ajax: pegawaiSearchAjax
            });
        }

        // 🔹 Init Autocomplete
        function initAutocomplete(selector, hiddenInput) {
            $(selector).autocomplete({
                    source: function(request, response) {
                        $.ajax({
                            ...pegawaiSearchAjax,
                            data: {
                                q: request.term
                            },
                            success: data => {
                                response($.map(data, item => ({
                                    label: item.nama,
                                    value: item.nama,
                                    nip: item.nip,
                                    jabatan: item.jabatan,
                                    id: item.id
                                })));
                            }
                        });
                    },
                    minLength: 2,
                    delay: 250,
                    select: function(event, ui) {
                        $(hiddenInput).val(ui.item.id);
                    }
                })
                .autocomplete("instance")._renderItem = function(ul, item) {
                    return $("<li>")
                        .append(`
                    <div class="autocomplete-item px-3 py-2">
                        <div class="fw-semibold text-dark">${item.label}</div>
                        <div class="text-muted small">
                            NIP: ${item.nip || '-'} — ${item.jabatan || '-'}
                        </div>
                    </div>
                `)
                        .appendTo(ul);
                };
        }

        $(document).ready(function() {
            // 🔹 Select2 instances
            initSelect2('.js-pegawai-search', '#modalLogSurat');
            initSelect2('#filterpegawai', '#filterModal');
            initSelect2('#editPegawai', '#modalEditSurat');

            // 🔹 Autocomplete instance
            initAutocomplete('#namaPegawai', '#idPegawai');
        });
    </script>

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
                toast: true,
                position: 'top-end',
                icon: 'success',
                title: '<?= session()->getFlashdata("success"); ?>',
                timer: 1500,
                showConfirmButton: false
            });
        <?php endif; ?>
    </script>

    <style>
        /* Dropdown container */
        .ui-autocomplete {
            background: #fff;
            border: 1px solid #dee2e6;
            border-radius: 0.5rem;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            z-index: 1051 !important;
            padding: 0.25rem 0;
            font-size: 0.9rem;
            overflow-y: visible !important;
        }

        .ui-autocomplete {
            max-height: none !important;
        }

        .ui-menu-item>div.autocomplete-item {
            padding: 0.5rem 0.75rem;
            border-bottom: 1px solid #f1f3f5;
        }

        .ui-menu-item>div.autocomplete-item:hover,
        .ui-state-active {
            background-color: #f8f9fa !important;
            color: #212529 !important;
            border: none !important;
        }

        .ui-autocomplete li:nth-child(n+8) {
            display: none;
            /* tampilkan maksimal 7 item */
        }

        .ui-state-active,
        .ui-menu-item-wrapper.ui-state-active {
            background: #f8f9fa !important;
            border: none !important;
            color: inherit !important;
        }

        .nowrap {
            white-space: nowrap;
        }
    </style>

</body>

</html>