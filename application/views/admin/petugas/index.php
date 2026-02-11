<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Petugas</title>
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
                    <a href="<?php echo base_url('index.php/admin/petugas'); ?>" class="active">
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
                        <h4>Data Petugas</h4>
                        <a href="<?php echo base_url('index.php/admin/tambah_petugas'); ?>" class="btn btn-primary">
                            + Tambah Petugas
                        </a>
                    </div>

                    <?php if($this->session->flashdata('success')): ?>
                        <div class="alert alert-success alert-dismissible fade show">
                            <?php echo $this->session->flashdata('success'); ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    <?php endif; ?>
                    
                    <?php if($this->session->flashdata('error')): ?>
                        <div class="alert alert-danger alert-dismissible fade show">
                            <?php echo $this->session->flashdata('error'); ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    <?php endif; ?>

                    <!-- Tabel Data Petugas -->
                    <div class="card">
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-bordered table-hover">
                                    <thead class="table-light">
                                        <tr>
                                            <th>No</th>
                                            <th>Nama Petugas</th>
                                            <th>Username</th>
                                            <th>Status</th>
                                            <th>Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php if(!empty($petugas)): ?>
                                            <?php $no = 1; ?>
                                            <?php foreach($petugas as $p): ?>
                                            <tr>
                                                <td><?php echo $no++; ?></td>
                                                <td><?php echo $p->nama_petugas; ?></td>
                                                <td><?php echo $p->username; ?></td>
                                                <td>
                                                    <?php if($p->status_petugas == 'aktif'): ?>
                                                        <span class="badge bg-success">Aktif</span>
                                                    <?php else: ?>
                                                        <span class="badge bg-danger">Nonaktif</span>
                                                    <?php endif; ?>
                                                </td>
                                                <td>
                                                    <a href="<?php echo base_url('index.php/admin/edit_petugas/'.$p->id_petugas); ?>" 
                                                       class="btn btn-warning btn-sm">
                                                        Edit
                                                    </a>
                                                    <a href="<?php echo base_url('index.php/admin/hapus_petugas/'.$p->id_petugas); ?>" 
                                                       class="btn btn-danger btn-sm" 
                                                       onclick="return confirm('Yakin hapus petugas ini?')">
                                                        Hapus
                                                    </a>
                                                </td>
                                            </tr>
                                            <?php endforeach; ?>
                                        <?php else: ?>
                                            <tr>
                                                <td colspan="5" class="text-center text-muted">
                                                    Belum ada data petugas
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