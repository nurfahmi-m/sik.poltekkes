<!-- ========== App Menu ========== -->
<div class="app-menu navbar-menu">
    <!-- LOGO -->
    <div class="navbar-brand-box">
        <!-- Dark Logo-->
        <a href="<?= base_url('/') ?>" class="logo logo-dark">
            <span class="logo-sm">
                <img src="<?= base_url('assets/images/logo-sm.png') ?>" alt="" height="22">
            </span>
            <span class="logo-lg">
                <img src="<?= base_url('assets/images/kmnks-dark.png') ?>" alt="" height="50">
            </span>
        </a>
        <!-- Light Logo-->
        <a href="<?= base_url('/') ?>" class="logo logo-light">
            <span class="logo-sm">
                <img src="<?= base_url('assets/images/logo-sm.png') ?>" alt="" height="22">
            </span>
            <span class="logo-lg">
                <img src="<?= base_url('assets/images/kmnks-light.png') ?>" alt="" height="50">
            </span>
        </a>
        <button type="button" class="btn btn-sm p-0 fs-20 header-item float-end btn-vertical-sm-hover" id="vertical-hover">
            <i class="ri-record-circle-line"></i>
        </button>
    </div>

    <div id="scrollbar">
        <div class="container-fluid">

            <div id="two-column-menu">
            </div>
            <ul class="navbar-nav" id="navbar-nav">
                <li class="menu-title"><span data-key="t-menu">Menu</span></li>
                <li class="nav-item">
                    <a class="nav-link menu-link" href="#sidebarDashboards" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="sidebarDashboards">
                        <i class="ri-dashboard-2-line"></i> <span data-key="t-dashboards">Dashboards</span>
                    </a>
                    <div class="collapse menu-dropdown" id="sidebarDashboards">
                        <ul class="nav nav-sm flex-column">
                            <!-- SIPTER NAV Dashboard Kepegawaian -->
                            <li class="nav-item">
                                <a href="dashboard-kepegawaian" class="nav-link" data-key="t-kepegawaian"> Kepegawaian </a>
                            </li>
                            <!-- Akhir SIPTER NAV Dashboard Kepegawaian -->
                        </ul>
                    </div>
                </li> <!-- end Dashboard Menu -->

                <li class="nav-item">
                    <a class="nav-link menu-link" href="#sidebarApps" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="sidebarApps">
                        <i class="ri-apps-2-line"></i> <span data-key="t-apps">Apps</span>
                    </a>
                    <div class="collapse menu-dropdown" id="sidebarApps">
                        <ul class="nav nav-sm flex-column">

                            <!-- SIPTER NAV Master Data Pegawai -->
                            <li class="nav-item">
                                <a href="#sidebarMasterData" class="nav-link" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="sidebarMasterData" data-key="t-masterdata"> Master Data
                                </a>
                                <div class="collapse menu-dropdown" id="sidebarMasterData">
                                    <ul class="nav nav-sm flex-column">
                                        <li class="nav-item">
                                            <a href="apps-master-pegawai" class="nav-link" data-key="t-pegawaiboard"> Pegawai </a>
                                        </li>
                                        <li class="nav-item">
                                            <a href="apps-master-pengguna" class="nav-link" data-key="t-penggunaboard"> Pengguna </a>
                                        </li>
                                    </ul>
                                </div>
                            </li>
                            <!--Akhir NAV Master Data Pegawai -->

                            <!-- NAVLog Kepegawaian -->
                            <li class="nav-item">
                                <a href="#sidebarLogKepegawaian" class="nav-link" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="sidebarLogKepegawaian" data-key="t-logkepegawaian"> Log Kepegawaian
                                </a>
                                <div class="collapse menu-dropdown" id="sidebarLogKepegawaian">
                                    <ul class="nav nav-sm flex-column">
                                        <li class="nav-item">
                                            <a href="log-surat-tugas" class="nav-link" data-key="t-logsurattugas"> Surat Tugas </a>
                                        </li>
                                        <li class="nav-item">
                                            <a href="log-surat-cuti" class="nav-link" data-key="t-logcuti"> Cuti </a>
                                        </li>
                                        <li class="nav-item">
                                            <a href="log-ppk" class="nav-link" data-key="t-logppk"> PPK </a>
                                        </li>
                                        <li class="nav-item">
                                            <a href="presensi-pegawai" class="nav-link" data-key="t-logpresensipegawai"> Presensi Pegawai </a>
                                        </li>
                                    </ul>
                                </div>
                            </li>
                            <!--Akhir NAV SIPTER Log Kepegawaian -->
                        </ul>
                    </div>
                </li>
            </ul>
        </div>
        <!-- Sidebar -->
    </div>

    <div class="sidebar-background"></div>
</div>
<!-- Left Sidebar End -->
<!-- Vertical Overlay-->
<div class="vertical-overlay"></div>