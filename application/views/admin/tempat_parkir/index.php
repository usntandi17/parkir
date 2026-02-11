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
        .stat-card { text-align: center; padding: 15px; color: white; border-radius: 8px; margin-bottom: 20px; }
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
                    <a href="<?php echo base_url('index.php/admin/dashboard'); ?>">
                        Dashboard
                    </a>
                    <a href="<?php echo base_url('index.php/admin/petugas'); ?>">
                        Data Petugas
                    </a>
                    <a href="<?php echo base_url('index.php/admin/tempat_parkir'); ?>" class="active">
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
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h4>Data Tempat Parkir</h4>
                        <a href="<?php echo base_url('index.php/admin/tambah_tempat_parkir'); ?>" class="btn btn-primary">
                            + Tambah Tempat Parkir
                        </a>
                    </div>

                    <!-- Statistik -->
                    <div class="row mb-4">
                        <div class="col-md-4">
                            <div class="stat-card" style="background-color: #007bff;">
                                <h5>Total Tempat</h5>
                                <h3>0</h3>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="stat-card" style="background-color: #28a745;">
                                <h5>Tersedia</h5>
                                <h3>0</h3>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="stat-card" style="background-color: #dc3545;">
                                <h5>Penuh</h5>
                                <h3>0</h3>
                            </div>
                        </div>
                    </div>

                    <!-- Tabel Data Tempat Parkir -->
                    <div class="card">
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-bordered table-hover">
                                    <thead class="table-light">
                                        <tr>
                                            <th>No</th>
                                            <th>Nama Area</th>
                                            <th>Kapasitas</th>
                                            <th>Status</th>
                                            <th>Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php if(isset($tempat_parkir) && !empty($tempat_parkir)): ?>
                                            <?php $no = 1; ?>
                                            <?php foreach($tempat_parkir as $tp): ?>
                                            <tr>
                                                <td><?php echo $no++; ?></td>
                                                <td><?php echo $tp->nama_area; ?></td>
                                                <td><?php echo $tp->kapasitas; ?> kendaraan</td>
                                                <td>
                                                    <?php if($tp->status_tempat == 'tersedia'): ?>
                                                        <span class="badge bg-success">Tersedia</span>
                                                    <?php else: ?>
                                                        <span class="badge bg-danger">Penuh</span>
                                                    <?php endif; ?>
                                                </td>
                                                <td>
                                                    <a href="<?php echo base_url('index.php/admin/edit_tempat_parkir/'.$tp->id_tempat); ?>" 
                                                       class="btn btn-warning btn-sm">
                                                        Edit
                                                    </a>
                                                    <a href="<?php echo base_url('index.php/admin/hapus_tempat_parkir/'.$tp->id_tempat); ?>" 
                                                       class="btn btn-danger btn-sm" 
                                                       onclick="return confirm('Yakin hapus tempat parkir ini?')">
                                                        Hapus
                                                    </a>
                                                </td>
                                            </tr>
                                            <?php endforeach; ?>
                                        <?php else: ?>
                                            <!-- Data Contoh (untuk rangka) -->
                                            <tr>
                                                <td>1</td>
                                                <td>Area A</td>
                                                <td>50 kendaraan</td>
                                                <td><span class="badge bg-success">Tersedia</span></td>
                                                <td>
                                                    <a href="<?php echo base_url('index.php/admin/edit_tempat_parkir/1'); ?>" 
                                                       class="btn btn-warning btn-sm">
                                                        Edit
                                                    </a>
                                                    <button class="btn btn-danger btn-sm">
                                                        Hapus
                                                    </button>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td>2</td>
                                                <td>Basement</td>
                                                <td>100 kendaraan</td>
                                                <td><span class="badge bg-danger">Penuh</span></td>
                                                <td>
                                                    <a href="<?php echo base_url('index.php/admin/edit_tempat_parkir/2'); ?>" 
                                                       class="btn btn-warning btn-sm">
                                                        Edit
                                                    </a>
                                                    <button class="btn btn-danger btn-sm">
                                                        Hapus
                                                    </button>
                                                </td>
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

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>