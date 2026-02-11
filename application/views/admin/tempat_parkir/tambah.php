<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Tempat Parkir</title>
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
        .card { border-radius: 8px; box-shadow: 0 2px 5px rgba(0,0,0,0.1); max-width: 600px; margin: 0 auto; }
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
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h4>Tambah Tempat Parkir Baru</h4>
                        <a href="<?php echo base_url('index.php/admin/tempat_parkir'); ?>" class="btn btn-secondary">
                            ← Kembali
                        </a>
                    </div>

                    <?php if(validation_errors()): ?>
                        <div class="alert alert-danger">
                            <?php echo validation_errors(); ?>
                        </div>
                    <?php endif; ?>

                    <div class="card">
                        <div class="card-body">
                            <form action="<?php echo site_url('admin/tambah_tempat_parkir'); ?>" method="post">
                                <div class="mb-3">
                                    <label for="nama_area" class="form-label">Nama Area *</label>
                                    <input type="text" class="form-control" id="nama_area" name="nama_area" 
                                           value="<?php echo set_value('nama_area'); ?>" 
                                           placeholder="Contoh: Area A, Basement, Lantai 1" required>
                                    <small class="text-muted">Nama area tempat parkir</small>
                                </div>
                                
                                <div class="mb-3">
                                    <label for="kapasitas" class="form-label">Kapasitas *</label>
                                    <input type="number" class="form-control" id="kapasitas" name="kapasitas" 
                                           value="<?php echo set_value('kapasitas'); ?>" 
                                           min="1" placeholder="Jumlah kendaraan" required>
                                    <small class="text-muted">Jumlah maksimal kendaraan yang bisa ditampung</small>
                                </div>
                                
                                <div class="d-grid gap-2">
                                    <button type="submit" class="btn btn-primary">Simpan</button>
                                    <a href="<?php echo base_url('index.php/admin/tempat_parkir'); ?>" class="btn btn-secondary">Batal</a>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>