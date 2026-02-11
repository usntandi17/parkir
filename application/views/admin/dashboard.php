<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Tempat Parkir</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f8f9fa; }
        .navbar { background-color: #007bff; padding: 10px 0; }
        .navbar-brand { color: white; font-weight: bold; }
        .sidebar { background-color: #fff; min-height: 100vh; box-shadow: 1px 0 5px rgba(0,0,0,0.1); }
        .sidebar-menu { padding: 15px 0; }
        .sidebar-menu a { display: block; padding: 12px 20px; color: #333; text-decoration: none; }
        .sidebar-menu a.active { background-color: #e3f2fd; color: #007bff; font-weight: bold; }
        .main-content { padding: 20px; }
        .card { border-radius: 8px; box-shadow: 0 2px 5px rgba(0,0,0,0.1); }
        .stat-card { text-align: center; padding: 15px; color: #007bf; border-radius: 8px; margin-bottom: 20px; }
    </style>
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar">
        <div class="container">
            <a class="navbar-brand" href="<?php echo base_url('index.php/admin/dashboard'); ?>">
                Sistem Parkir - Admin
            </a>
            <div class="d-flex align-items-center">
                <span class="text-white me-3">
                    <strong><?php echo $this->session->userdata('username'); ?></strong>
                </span>
                <a href="<?php echo site_url('auth/logout'); ?>" class="btn btn-light btn-sm">
                    Keluar
                </a>
            </div>
        </div>
    </nav>

    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <div class="col-md-3 col-lg-2 p-0 sidebar">
                <div class="sidebar-menu">
                    <a href="<?= base_url('index.php/admin/dashboard'); ?>" class="active">
                        Dashboard
                    </a>
                    <a href="<?php echo base_url('index.php/admin/petugas'); ?>">
                        Data Petugas
                    </a>
                    <a href="<?php echo base_url('index.php/admin/tempat_parkir'); ?>">
                        Tempat Parkir
                    </a>
                    <a href="#">
                        Laporan
                    </a>
                </div>
            </div>


            <!-- Main Content -->
            <div class="col-md-9 col-lg-10 p-0">
                <div class="main-content">
                    <!-- Welcome Card -->
                    <div class="welcome-card">
                        <h4>Selamat Datang, <?php echo $this->session->userdata('username'); ?>!</h4>
                        <p class="text-muted">Anda login sebagai Administrator Sistem Parkir.</p>
                    </div>

                    <!-- Stats -->
                    <div class="row">
                        <div class="col-md-4">
                            <div class="stat-card">
                                <div class="stat-number">
                                    <?php echo isset($statistik['total_petugas']) ? $statistik['total_petugas'] : '0'; ?>
                                </div>
                                <div class="stat-title">
                                    Petugas Aktif
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-md-4">
                            <div class="stat-card">
                                <div class="stat-number">
                                    <?php echo isset($statistik['total_parkir_hari_ini']) ? $statistik['total_parkir_hari_ini'] : '0'; ?>
                                </div>
                                <div class="stat-title">
                                    Parkir Hari Ini
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-md-4">
                            <div class="stat-card">
                                <div class="stat-number">
                                    <?php echo isset($statistik['parkir_aktif']) ? $statistik['parkir_aktif'] : '0'; ?>
                                </div>
                                <div class="stat-title">
                                    Parkir Aktif
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Recent Activity -->
                    <div class="row mt-4">
                        <div class="col-12">
                            <div class="card">
                                <div class="card-header">
                                    Informasi Sistem
                                </div>
                                <div class="card-body">
                                    <p class="text-muted">
                                        Sistem Manajemen Parkir<br>
                                        Status: <span class="text-success">System belum berjalan</span><br>
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>