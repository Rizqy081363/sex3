<!doctype html>
<html>

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Pengaturan Admin - SistemKOS</title>
    <link rel="stylesheet" href="<?php echo base_url('assets/css/bootstrap.min.css'); ?>">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f0f8ff;
            color: #333;
        }

        .topbar {
            background: linear-gradient(135deg, #4a90e2 0%, #357abd 100%);
            padding: 15px 0;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            z-index: 1030;
        }

        .topbar h4 {
            color: white;
            font-weight: 600;
            font-size: 1.3rem;
        }

        .topbar a {
            color: white;
            text-decoration: none;
            transition: opacity 0.3s;
        }

        .topbar a:hover {
            opacity: 0.8;
        }

        .topbar .user-info {
            color: white;
            font-size: 0.95rem;
        }

        .sidebar {
            background: white;
            min-height: calc(100vh - 60px);
            padding: 25px 15px;
            box-shadow: 2px 0 10px rgba(0, 0, 0, 0.05);
            position: fixed;
            top: 60px;
            left: 0;
            width: 16.666667%;
            height: calc(100vh - 60px);
            overflow-y: auto;
            z-index: 1020;
        }

        .sidebar h5 {
            color: #4a90e2;
            margin-bottom: 20px;
            font-weight: 600;
            padding-bottom: 10px;
            border-bottom: 2px solid #e3f2fd;
        }

        .sidebar ul {
            list-style: none;
        }

        .sidebar ul li {
            margin-bottom: 8px;
        }

        .sidebar ul li a {
            display: block;
            padding: 12px 15px;
            color: #555;
            text-decoration: none;
            border-radius: 8px;
            transition: all 0.3s;
            font-size: 0.95rem;
        }

        .sidebar ul li a:hover,
        .sidebar ul li a.active {
            background: linear-gradient(135deg, #4a90e2 0%, #357abd 100%);
            color: white;
            transform: translateX(5px);
        }

        .sidebar ul li a i {
            width: 20px;
            margin-right: 10px;
        }

        .main-content {
            margin-left: 16.666667%;
            margin-top: 60px;
            padding: 25px;
            background: #f0f8ff;
            min-height: calc(100vh - 60px);
        }

        .settings-card {
            background: white;
            border-radius: 12px;
            padding: 30px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
            margin-bottom: 20px;
        }

        .settings-card h5 {
            color: #4a90e2;
            margin-bottom: 20px;
            font-weight: 600;
            font-size: 1.2rem;
            padding-bottom: 15px;
            border-bottom: 2px solid #e3f2fd;
        }

        .form-label {
            font-weight: 500;
            color: #555;
            margin-bottom: 8px;
            font-size: 0.95rem;
        }

        .form-control {
            border: 2px solid #e3f2fd;
            border-radius: 8px;
            padding: 12px 15px;
            font-size: 0.95rem;
            transition: all 0.3s;
        }

        .form-control:focus {
            border-color: #4a90e2;
            box-shadow: 0 0 0 0.2rem rgba(74, 144, 226, 0.15);
        }

        .btn-save {
            background: linear-gradient(135deg, #4a90e2 0%, #357abd 100%);
            color: white;
            border: none;
            padding: 12px 30px;
            border-radius: 8px;
            font-weight: 500;
            transition: all 0.3s;
            font-size: 0.95rem;
        }

        .btn-save:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(74, 144, 226, 0.3);
            color: white;
        }

        .btn-cancel {
            background: white;
            color: #555;
            border: 2px solid #e3f2fd;
            padding: 12px 30px;
            border-radius: 8px;
            font-weight: 500;
            transition: all 0.3s;
            font-size: 0.95rem;
            text-decoration: none;
            display: inline-block;
        }

        .btn-cancel:hover {
            background: #f8f9fa;
            border-color: #4a90e2;
            color: #4a90e2;
        }

        .alert {
            border: none;
            border-radius: 8px;
            padding: 15px 20px;
            margin-bottom: 25px;
            border-left: 4px solid;
        }

        .alert-success {
            background: #d4edda;
            color: #155724;
            border-left-color: #28a745;
        }

        .alert-danger {
            background: #f8d7da;
            color: #721c24;
            border-left-color: #dc3545;
        }

        .alert i {
            margin-right: 10px;
        }

        .password-section {
            background: #f8fbff;
            padding: 20px;
            border-radius: 8px;
            border: 2px dashed #e3f2fd;
            margin-top: 20px;
        }

        .password-section h6 {
            color: #4a90e2;
            font-weight: 600;
            margin-bottom: 15px;
        }

        .info-text {
            color: #888;
            font-size: 0.85rem;
            margin-top: 5px;
        }

        .profile-icon {
            width: 80px;
            height: 80px;
            background: linear-gradient(135deg, #4a90e2 0%, #357abd 100%);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
            font-size: 2.5rem;
            color: white;
        }

        .section-divider {
            height: 2px;
            background: linear-gradient(90deg, transparent, #e3f2fd, transparent);
            margin: 30px 0;
        }

        .sidebar::-webkit-scrollbar {
            width: 6px;
        }

        .sidebar::-webkit-scrollbar-track {
            background: #f1f1f1;
        }

        .sidebar::-webkit-scrollbar-thumb {
            background: #4a90e2;
            border-radius: 3px;
        }

        .sidebar::-webkit-scrollbar-thumb:hover {
            background: #357abd;
        }

        @media (max-width: 768px) {
            .sidebar {
                position: relative;
                width: 100%;
                height: auto;
                min-height: auto;
                top: 0;
            }

            .main-content {
                margin-left: 0;
                padding: 15px;
            }

            .settings-card {
                padding: 20px;
            }
        }
    </style>
</head>

<body>
    <div class="topbar">
        <div class="container-fluid">
            <div class="d-flex justify-content-between align-items-center">
                <h4 class="m-0"><i class="fas fa-home"></i> SistemKOS - Dashboard Admin</h4>
                <div class="user-info">
                    <i class="fas fa-user-circle"></i> Halo,
                    <strong><?php echo $this->session->userdata('admin_name'); ?></strong> |
                    <a href="<?php echo site_url('admin/login/logout'); ?>"><i class="fas fa-sign-out-alt"></i>
                        Logout</a>
                </div>
            </div>
        </div>
    </div>

    <div class="sidebar" id="sidebar">
        <h5><i class="fas fa-bars"></i> Menu</h5>
        <ul>
            <li><a href="<?php echo site_url('admin/dashboard'); ?>"><i class="fas fa-tachometer-alt"></i> Dashboard</a>
            </li>
            <li><a href="<?php echo site_url('admin/laporan'); ?>"><i class="fas fa-clipboard-list"></i> Laporan</a>
            </li>
            <li><a href="<?php echo site_url('admin/penghuni'); ?>"><i class="fas fa-users"></i> Penghuni</a></li>
            <li><a href="<?php echo site_url('admin/iklan'); ?>"><i class="fas fa-bullhorn"></i> Iklan</a></li>
            <li><a href="<?php echo site_url('admin/pengaturan'); ?>" class="active"><i class="fas fa-cog"></i>
                    Pengaturan</a></li>
        </ul>
    </div>

    <div class="main-content">
        <div class="row">
            <div class="col-lg-8 mx-auto">
                <?php if ($this->session->flashdata('success')): ?>
                    <div class="alert alert-success">
                        <i class="fas fa-check-circle"></i>
                        <?php echo $this->session->flashdata('success'); ?>
                    </div>
                <?php elseif ($this->session->flashdata('error')): ?>
                    <div class="alert alert-danger">
                        <i class="fas fa-exclamation-circle"></i>
                        <?php echo $this->session->flashdata('error'); ?>
                    </div>
                <?php endif; ?>

                <div class="settings-card">
                    <div class="profile-icon">
                        <i class="fas fa-user-cog"></i>
                    </div>

                    <h5><i class="fas fa-user-edit"></i> Pengaturan Profil Admin</h5>

                    <form method="post" action="<?php echo site_url('admin/pengaturan/update'); ?>">
                        <div class="mb-4">
                            <label class="form-label">
                                <i class="fas fa-user"></i> Nama Lengkap
                            </label>
                            <input type="text" name="nama" class="form-control"
                                value="<?php echo isset($admin->nama) ? $admin->nama : ''; ?>"
                                placeholder="Masukkan nama lengkap Anda">
                            <div class="info-text">Nama akan ditampilkan di dashboard (opsional)</div>
                        </div>

                        <div class="mb-4">
                            <label class="form-label">
                                <i class="fas fa-envelope"></i> Email <span style="color: #dc3545;">*</span>
                            </label>
                            <input type="email" name="email" class="form-control"
                                value="<?php echo isset($admin->email) ? $admin->email : ''; ?>" required
                                placeholder="admin@sistemkos.com">
                            <div class="info-text">Email digunakan untuk login dan notifikasi penting</div>
                        </div>

                        <div class="section-divider"></div>

                        <div class="password-section">
                            <h6><i class="fas fa-lock"></i> Ubah Password</h6>
                            <div class="info-text mb-3">Kosongkan kedua field di bawah jika tidak ingin mengganti
                                password</div>

                            <div class="mb-3">
                                <label class="form-label">
                                    <i class="fas fa-key"></i> Password Lama
                                </label>
                                <input type="password" name="password_lama" class="form-control"
                                    placeholder="Password lama Anda">
                            </div>

                            <div class="mb-3">
                                <label class="form-label">
                                    <i class="fas fa-lock"></i> Password Baru
                                </label>
                                <input type="password" name="password_baru" class="form-control"
                                    placeholder="Password baru">
                                <div class="info-text">Password minimal 6 karakter untuk keamanan</div>
                            </div>
                        </div>

                        <div class="d-flex gap-2 mt-4">
                            <button type="submit" class="btn-save">
                                <i class="fas fa-save"></i> Simpan Perubahan
                            </button>
                            <a href="<?php echo site_url('admin/dashboard'); ?>" class="btn-cancel">
                                <i class="fas fa-times"></i> Batal
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script src="<?php echo base_url('assets/js/jquery-3.6.0.min.js'); ?>"></script>
    <script src="<?php echo base_url('assets/js/bootstrap.bundle.min.js'); ?>"></script>

    <script>
        // Active menu highlight
        const currentPath = window.location.pathname;
        document.querySelectorAll('.sidebar a').forEach(link => {
            const href = link.getAttribute('href');
            if (currentPath.includes(href) && href !== '<?php echo site_url('admin/dashboard'); ?>') {
                document.querySelectorAll('.sidebar a').forEach(l => l.classList.remove('active'));
                link.classList.add('active');
            }
        });

        // Form validation
        document.querySelector('form').addEventListener('submit', function (e) {
            const passwordLama = document.querySelector('input[name="password_lama"]').value;
            const passwordBaru = document.querySelector('input[name="password_baru"]').value;

            // Jika salah satu password field diisi, pastikan keduanya diisi
            if ((passwordLama && !passwordBaru) || (!passwordLama && passwordBaru)) {
                e.preventDefault();
                alert('Jika ingin mengganti password, harap isi kedua field password (lama dan baru)');
                return false;
            }

            // Validasi panjang password baru
            if (passwordBaru && passwordBaru.length < 6) {
                e.preventDefault();
                alert('Password baru minimal 6 karakter');
                return false;
            }
        });
    </script>
</body>

</html>