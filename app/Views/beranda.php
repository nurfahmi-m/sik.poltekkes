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

        <div class="page-content">


            <div class="container">
                <div class="row">
                    <div class="col">
                        <div class="card border-0 shadow-lg rounded overflow-hidden">
                            <div class="card-body text-center">
                                <img src="<?= base_url('assets/images/poltekkesjkt2.png') ?>" alt="Kemenkes Poltekkes Jakarta II" class="img-fluid mb-3" style="max-height: 280px; object-fit: contain;">
                                <p class="card-text text-muted fs-5">Selamat datang di Sistem Informasi Internal Kepegawaian.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Akhir konten -->
            <?= $this->include('partials/footer') ?>

        </div>
    </div>




    <?= $this->include('partials/vendor-scripts') ?>

    <!-- list.js min js -->

    <!-- Sweet Alerts js -->
    <script src="<?= base_url('assets/libs/sweetalert2/sweetalert2.min.js') ?>"></script>

    <!-- App js -->
    <script src="<?= base_url('assets/js/app.js') ?>"></script>
</body>

</html>