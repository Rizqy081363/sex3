<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title><?= $title ?> - KosCare</title>
    <link rel="stylesheet" href="<?= base_url('assets/css/bootstrap.min.css') ?>">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        :root {
            --primary: #4a90e2;
            --primary-dark: #357abd;
            --secondary: #64748b;
            --success: #28a745;
            --warning: #ffc107;
            --danger: #dc3545;
            --light: #f8fafc;
            --dark: #0f172a;
            --border: #e2e8f0;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f0f8ff;
            color: var(--dark);
            line-height: 1.6;
        }

        /* Topbar */
        .topbar {
            background: white;
            padding: 16px 0;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            z-index: 1030;
            border-bottom: 1px solid var(--border);
        }

        .topbar-content {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0 24px;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
            font-size: 1.25rem;
            font-weight: 700;
            color: var(--primary);
        }

        .brand i {
            font-size: 1.5rem;
        }

        .user-menu {
            display: flex;
            align-items: center;
            gap: 16px;
        }

        .user-info-badge {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 8px 16px;
            background: var(--light);
            border-radius: 8px;
            font-size: 0.9rem;
        }

        .user-avatar {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            background: var(--primary);
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 600;
        }

        .logout-btn {
            padding: 8px 16px;
            background: var(--danger);
            color: white;
            border: none;
            border-radius: 8px;
            text-decoration: none;
            transition: all 0.2s;
            font-size: 0.9rem;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .logout-btn:hover {
            background: #dc2626;
            color: white;
            transform: translateY(-1px);
        }

        /* Sidebar */
        .sidebar {
            background: white;
            width: 260px;
            height: calc(100vh - 65px);
            position: fixed;
            top: 65px;
            left: 0;
            padding: 24px 0;
            box-shadow: 1px 0 3px rgba(0, 0, 0, 0.05);
            overflow-y: auto;
            border-right: 1px solid var(--border);
        }

        .nav-section {
            padding: 0 16px;
            margin-bottom: 24px;
        }

        .nav-title {
            font-size: 0.75rem;
            font-weight: 600;
            text-transform: uppercase;
            color: var(--secondary);
            margin-bottom: 12px;
            letter-spacing: 0.5px;
        }

        .nav-item {
            margin-bottom: 4px;
        }

        .nav-link {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 16px;
            color: var(--secondary);
            text-decoration: none;
            border-radius: 8px;
            transition: all 0.2s;
            font-size: 0.95rem;
        }

        .nav-link:hover {
            background: var(--light);
            color: var(--primary);
        }

        .nav-link.active {
            background: var(--primary);
            color: white;
        }

        .nav-link i {
            width: 20px;
            text-align: center;
        }

        /* Main Content */
        .main-content {
            margin-left: 260px;
            margin-top: 65px;
            padding: 32px;
            min-height: calc(100vh - 65px);
        }

        /* Profile Header Card */
        .profile-header-card {
            background: white;
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
            border: 1px solid var(--border);
            margin-bottom: 32px;
        }

        .profile-banner {
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%);
            height: 180px;
            position: relative;
        }

        .profile-banner::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            height: 80px;
            background: linear-gradient(to bottom, transparent, rgba(0, 0, 0, 0.2));
        }

        .profile-avatar-large {
            width: 120px;
            height: 120px;
            border-radius: 50%;
            background: white;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: -60px auto 0;
            position: relative;
            z-index: 2;
            box-shadow: 0 4px 16px rgba(0, 0, 0, 0.15);
            border: 4px solid white;
        }

        .profile-avatar-large i {
            font-size: 60px;
            color: var(--primary);
        }

        .profile-info-section {
            padding: 1rem 2rem 2rem;
            text-align: center;
        }

        .profile-name {
            font-size: 1.75rem;
            font-weight: 700;
            color: var(--dark);
            margin: 1rem 0 0.5rem;
        }

        .profile-email {
            color: var(--secondary);
            font-size: 1rem;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }

        .profile-stats {
            display: flex;
            justify-content: center;
            gap: 3rem;
            margin-top: 2rem;
            padding-top: 2rem;
            border-top: 1px solid var(--border);
        }

        .stat-item {
            text-align: center;
        }

        .stat-icon {
            width: 50px;
            height: 50px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 0.5rem;
            font-size: 1.5rem;
        }

        .stat-icon.room {
            background: rgba(255, 193, 7, 0.1);
            color: var(--warning);
        }

        .stat-icon.calendar {
            background: rgba(74, 144, 226, 0.1);
            color: var(--primary);
        }

        .stat-icon.phone {
            background: rgba(40, 167, 69, 0.1);
            color: var(--success);
        }

        .stat-label {
            font-size: 0.8rem;
            color: var(--secondary);
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .stat-value {
            font-size: 1.1rem;
            font-weight: 700;
            color: var(--dark);
            margin-top: 0.3rem;
        }

        /* Content Card */
        .content-card {
            background: white;
            border-radius: 12px;
            padding: 24px;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
            border: 1px solid var(--border);
            margin-bottom: 24px;
        }

        .card-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 24px;
            padding-bottom: 16px;
            border-bottom: 1px solid var(--border);
        }

        .card-title {
            font-size: 1.125rem;
            font-weight: 600;
            color: var(--dark);
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .card-title i {
            width: 32px;
            height: 32px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 8px;
            font-size: 1rem;
        }

        .card-title .icon-info {
            background: rgba(74, 144, 226, 0.1);
            color: var(--primary);
        }

        .card-title .icon-edit {
            background: rgba(40, 167, 69, 0.1);
            color: var(--success);
        }

        /* Info Items */
        .info-item {
            background: var(--light);
            border-radius: 10px;
            padding: 16px;
            margin-bottom: 12px;
            border-left: 3px solid var(--primary);
            transition: all 0.2s;
        }

        .info-item:hover {
            transform: translateX(4px);
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
        }

        .info-label {
            font-size: 0.75rem;
            color: var(--secondary);
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 6px;
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .info-value {
            font-size: 1rem;
            color: var(--dark);
            font-weight: 500;
        }

        .room-badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 8px 16px;
            background: linear-gradient(135deg, #fbbf24 0%, #f59e0b 100%);
            color: white;
            border-radius: 20px;
            font-weight: 700;
            font-size: 1.1rem;
            box-shadow: 0 2px 8px rgba(251, 191, 36, 0.3);
        }

        /* Alerts */
        .alert {
            padding: 16px 20px;
            border-radius: 10px;
            margin-bottom: 24px;
            display: flex;
            align-items: center;
            gap: 12px;
            animation: slideDown 0.3s ease-out;
            border: none;
        }

        .alert-success {
            background: #d4edda;
            border-left: 4px solid var(--success);
            color: #155724;
        }

        .alert-danger {
            background: #f8d7da;
            border-left: 4px solid var(--danger);
            color: #721c24;
        }

        .alert-info {
            background: #d1ecf1;
            border-left: 4px solid #17a2b8;
            color: #0c5460;
        }

        @keyframes slideDown {
            from {
                opacity: 0;
                transform: translateY(-20px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Form Styles */
        .form-label {
            font-weight: 600;
            color: var(--dark);
            margin-bottom: 8px;
            font-size: 0.9rem;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .form-control {
            padding: 12px 16px;
            border: 2px solid var(--border);
            border-radius: 8px;
            font-size: 0.95rem;
            transition: all 0.2s;
        }

        .form-control:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(74, 144, 226, 0.1);
            outline: none;
        }

        .form-control:disabled {
            background: #f1f5f9;
            cursor: not-allowed;
        }

        textarea.form-control {
            resize: vertical;
            min-height: 100px;
        }

        /* Password Section */
        .password-section {
            background: var(--light);
            padding: 20px;
            border-radius: 12px;
            margin-top: 20px;
            border: 2px dashed var(--border);
        }

        .section-title {
            font-size: 1rem;
            font-weight: 700;
            color: var(--dark);
            margin-bottom: 12px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        /* Buttons */
        .btn-primary {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 12px 24px;
            background: var(--primary);
            color: white;
            border: none;
            border-radius: 8px;
            text-decoration: none;
            font-weight: 500;
            transition: all 0.2s;
            cursor: pointer;
            font-size: 1rem;
        }

        .btn-primary:hover {
            background: var(--primary-dark);
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 4px 6px rgba(37, 99, 235, 0.2);
        }

        .btn-secondary {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 12px 24px;
            background: white;
            color: var(--secondary);
            border: 2px solid var(--border);
            border-radius: 8px;
            text-decoration: none;
            font-weight: 500;
            transition: all 0.2s;
            cursor: pointer;
            font-size: 1rem;
        }

        .btn-secondary:hover {
            background: var(--light);
            color: var(--dark);
            border-color: var(--secondary);
        }

        .btn-warning {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 12px 24px;
            background: linear-gradient(135deg, #fbbf24 0%, #f59e0b 100%);
            color: white;
            border: none;
            border-radius: 8px;
            text-decoration: none;
            font-weight: 500;
            transition: all 0.2s;
            cursor: pointer;
            font-size: 1rem;
        }

        .btn-warning:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 6px rgba(251, 191, 36, 0.3);
        }

        /* Modal */
        .modal-content {
            border-radius: 16px;
            border: none;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.2);
        }

        .modal-header {
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%);
            color: white;
            border-radius: 16px 16px 0 0;
            padding: 20px 24px;
            border-bottom: none;
        }

        .modal-title {
            font-weight: 700;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .btn-close {
            filter: brightness(0) invert(1);
        }

        .modal-body {
            padding: 24px;
        }

        .modal-footer {
            padding: 16px 24px;
            border-top: 1px solid var(--border);
        }

        /* Responsive */
        @media (max-width: 768px) {
            .sidebar {
                transform: translateX(-100%);
            }

            .main-content {
                margin-left: 0;
                padding: 16px;
            }

            .topbar-content {
                padding: 0 16px;
            }

            .user-info-badge {
                display: none;
            }

            .profile-stats {
                flex-direction: column;
                gap: 1.5rem;
            }

            .profile-name {
                font-size: 1.5rem;
            }
        }

        /* Scrollbar */
        .sidebar::-webkit-scrollbar {
            width: 6px;
        }

        .sidebar::-webkit-scrollbar-track {
            background: transparent;
        }

        .sidebar::-webkit-scrollbar-thumb {
            background: var(--border);
            border-radius: 3px;
        }

        .sidebar::-webkit-scrollbar-thumb:hover {
            background: var(--secondary);
        }
    </style>
</head>

<body>
    <!-- Topbar -->
    <div class="topbar">
        <div class="topbar-content">
            <div class="brand">
                <i class="fas fa-building"></i>
                <span>KosCare</span>
            </div>
            <div class="user-menu">
                <div class="user-info-badge">
                    <div class="user-avatar">
                        <?= strtoupper(substr($user->nama_penghuni, 0, 1)) ?>
                    </div>
                    <div>
                        <div style="font-weight: 600; font-size: 0.9rem;"><?= $user->nama_penghuni ?></div>
                        <div style="font-size: 0.75rem; color: var(--secondary);">Penghuni</div>
                    </div>
                </div>
                <a href="<?= site_url('user/login/logout') ?>" class="logout-btn">
                    <i class="fas fa-sign-out-alt"></i>
                    <span>Logout</span>
                </a>
            </div>
        </div>
    </div>

    <!-- Sidebar -->
    <div class="sidebar">
        <nav class="nav-section">
            <div class="nav-title">Menu Utama</div>
            <div class="nav-item">
                <a href="<?= site_url('user/dashboard') ?>" class="nav-link">
                    <i class="fas fa-home"></i>
                    <span>Dashboard</span>
                </a>
            </div>
            <div class="nav-item">
                <a href="<?= site_url('user/dashboard/laporan') ?>" class="nav-link">
                    <i class="fas fa-clipboard-list"></i>
                    <span>Laporan Saya</span>
                </a>
            </div>
            <div class="nav-item">
                <a href="<?= site_url('user/dashboard/tambah') ?>" class="nav-link">
                    <i class="fas fa-plus-circle"></i>
                    <span>Buat Laporan</span>
                </a>
            </div>
        </nav>

        <nav class="nav-section">
            <div class="nav-title">Pengaturan</div>
            <div class="nav-item">
                <a href="<?= site_url('user/dashboard/profile') ?>" class="nav-link active">
                    <i class="fas fa-user"></i>
                    <span>Profil Saya</span>
                </a>
            </div>
        </nav>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        <!-- Alerts -->
        <?php if ($this->session->flashdata('success')): ?>
            <div class="alert alert-success">
                <i class="fas fa-check-circle"></i>
                <span><?= $this->session->flashdata('success') ?></span>
            </div>
        <?php endif; ?>

        <?php if ($this->session->flashdata('error')): ?>
            <div class="alert alert-danger">
                <i class="fas fa-exclamation-circle"></i>
                <span><?= $this->session->flashdata('error') ?></span>
            </div>
        <?php endif; ?>

        <!-- Profile Header Card -->
        <div class="profile-header-card">
            <div class="profile-banner"></div>
            <div class="profile-info-section">
                <div class="profile-avatar-large">
                    <i class="fas fa-user-circle"></i>
                </div>
                <h1 class="profile-name"><?= $user->nama_penghuni ?></h1>
                <div class="profile-email">
                    <i class="fas fa-envelope"></i>
                    <span><?= $user->email ?></span>
                </div>

                <div class="profile-stats">
                    <div class="stat-item">
                        <div class="stat-icon room">
                            <i class="fas fa-door-open"></i>
                        </div>
                        <div class="stat-label">Kamar</div>
                        <div class="stat-value"><?= $user->kamar ?: '-' ?></div>
                    </div>

                    <div class="stat-item">
                        <div class="stat-icon phone">
                            <i class="fas fa-phone"></i>
                        </div>
                        <div class="stat-label">No. HP</div>
                        <div class="stat-value"><?= $user->no_hp ?: '-' ?></div>
                    </div>

                    <div class="stat-item">
                        <div class="stat-icon calendar">
                            <i class="fas fa-calendar-alt"></i>
                        </div>
                        <div class="stat-label">Bergabung</div>
                        <div class="stat-value"><?= date('M Y', strtotime($user->created_at)) ?></div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <!-- Info Detail -->
            <div class="col-lg-4 mb-4">
                <div class="content-card">
                    <div class="card-header">
                        <h2 class="card-title">
                            <i class="fas fa-info-circle icon-info"></i>
                            <span>Detail Profil</span>
                        </h2>
                    </div>

                    <div class="info-item">
                        <div class="info-label"><i class="fas fa-user"></i> Nama Lengkap</div>
                        <div class="info-value"><?= $user->nama_penghuni ?></div>
                    </div>

                    <div class="info-item">
                        <div class="info-label"><i class="fas fa-envelope"></i> Email</div>
                        <div class="info-value"><?= $user->email ?></div>
                    </div>

                    <div class="info-item">
                        <div class="info-label"><i class="fas fa-phone"></i> Nomor HP</div>
                        <div class="info-value"><?= $user->no_hp ?: '-' ?></div>
                    </div>

                    <div class="info-item">
                        <div class="info-label"><i class="fas fa-map-marker-alt"></i> Alamat</div>
                        <div class="info-value"><?= $user->alamat ?: '-' ?></div>
                    </div>

                    <div class="info-item">
                        <div class="info-label"><i class="fas fa-door-open"></i> Kamar Saat Ini</div>
                        <div class="info-value">
                            <?php if ($user->kamar): ?>
                                <span class="room-badge">
                                    <i class="fas fa-home"></i>
                                    <?= $user->kamar ?>
                                </span>
                            <?php else: ?>
                                <span class="badge bg-secondary">Belum Ada Kamar</span>
                            <?php endif; ?>
                        </div>
                        <?php if ($user->kamar): ?>
                            <small class="text-muted d-block mt-2">
                                <i class="fas fa-info-circle"></i> Hubungi admin untuk mengubah kamar
                            </small>
                        <?php endif; ?>
                    </div>

                    <!-- Button Ajukan Pindah Kamar -->
                    <?php if (!empty($user->kamar)): ?>
                        <button type="button" class="btn-warning" style="width: 100%; margin-top: 12px;" data-bs-toggle="modal" data-bs-target="#pindahKamarModal">
                            <i class="fas fa-exchange-alt"></i>
                            <span>Ajukan Pindah Kamar</span>
                        </button>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Form Edit Profil -->
            <div class="col-lg-8 mb-4">
                <div class="content-card">
                    <div class="card-header">
                        <h2 class="card-title">
                            <i class="fas fa-edit icon-edit"></i>
                            <span>Edit Profil</span>
                        </h2>
                    </div>

                    <form action="<?= site_url('user/profile/update') ?>" method="post" id="formProfile">

                        <!-- Validation Errors -->
                        <?php if (validation_errors()): ?>
                            <div class="alert alert-danger">
                                <?= validation_errors() ?>
                            </div>
                        <?php endif; ?>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">
                                    <i class="fas fa-user" style="color: var(--primary);"></i>
                                    <span>Nama Lengkap <span class="text-danger">*</span></span>
                                </label>
                                <input type="text" class="form-control" name="nama_penghuni"
                                    value="<?= isset($_POST['nama_penghuni']) ? $_POST['nama_penghuni'] : $user->nama_penghuni ?>" required>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">
                                    <i class="fas fa-envelope" style="color: var(--primary);"></i>
                                    <span>Email <span class="text-danger">*</span></span>
                                </label>
                                <input type="email" class="form-control" name="email"
                                    value="<?= isset($_POST['email']) ? $_POST['email'] : $user->email ?>" required>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">
                                    <i class="fas fa-phone" style="color: var(--primary);"></i>
                                    <span>Nomor HP <span class="text-danger">*</span></span>
                                </label>
                                <input type="text" class="form-control" name="no_hp"
                                    value="<?= isset($_POST['no_hp']) ? $_POST['no_hp'] : $user->no_hp ?>" required>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">
                                    <i class="fas fa-door-open" style="color: var(--warning);"></i>
                                    <span>Kamar</span>
                                </label>
                                <input type="text" class="form-control" value="<?= $user->kamar ?: 'Belum Ada Kamar' ?>" disabled>
                                <small class="text-muted">Kamar tidak dapat diubah. Ajukan permintaan ke admin.</small>
                            </div>

                            <div class="col-md-12 mb-3">
                                <label class="form-label">
                                    <i class="fas fa-map-marker-alt" style="color: var(--primary);"></i>
                                    <span>Alamat <span class="text-danger">*</span></span>
                                </label>
                                <textarea class="form-control" name="alamat" rows="3" required><?= isset($_POST['alamat']) ? $_POST['alamat'] : $user->alamat ?></textarea>
                            </div>
                        </div>

                        <div class="password-section">
                            <div class="section-title">
                                <i class="fas fa-lock"></i>
                                <span>Ubah Password (Opsional)</span>
                            </div>
                            <small class="text-muted d-block mb-3">Kosongkan jika tidak ingin mengubah password</small>

                            <div class="row">
                                <div class="col-md-12 mb-3">
                                    <label class="form-label">Password Lama</label>
                                    <input type="password" class="form-control" name="password_lama" id="password_lama">
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Password Baru</label>
                                    <input type="password" class="form-control" name="password_baru" id="password_baru">
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Konfirmasi Password Baru</label>
                                    <input type="password" class="form-control" name="konfirmasi_password">
                                </div>
                            </div>
                        </div>

                        <div class="d-grid gap-2 d-md-flex justify-content-md-end mt-4">
                            <a href="<?= site_url('user/dashboard') ?>" class="btn-secondary">
                                <i class="fas fa-arrow-left"></i>
                                <span>Kembali</span>
                            </a>
                            <button type="submit" class="btn-primary">
                                <i class="fas fa-save"></i>
                                <span>Simpan Perubahan</span>
                            </button>
                        </div>

                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Ajukan Pindah Kamar -->
    <!-- <div class="modal fade" id="pindahKamarModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">
                        <i class="fas fa-exchange-alt"></i>
                        <span>Ajukan Pindah Kamar</span>
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form action="<?= site_url('user/profile/ajukan_pindah_kamar') ?>" method="post">
                    <div class="modal-body">
                        <div class="alert alert-info">
                            <i class="fas fa-info-circle"></i>
                            <span>Permintaan pindah kamar akan diproses oleh admin. Anda akan dihubungi jika ada kamar yang tersedia.</span>
                        </div>

                        <input type="hidden" name="kamar_sekarang" value="<?= $user->kamar ?>">

                        <div class="mb-3">
                            <label class="form-label">Kamar Saat Ini</label>
                            <input type="text" class="form-control" value="<?= $user->kamar ?>" disabled>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Alasan Pindah Kamar <span class="text-danger">*</span></label>
                            <textarea class="form-control" name="alasan" rows="4" required placeholder="Jelaskan alasan Anda ingin pindah kamar..."></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn-secondary" data-bs-dismiss="modal">
                            <span>Batal</span>
                        </button>
                        <button type="submit" class="btn-primary">
                            <i class="fas fa-paper-plane"></i>
                            <span>Ajukan</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div> -->

    <script src="<?= base_url('assets/js/jquery-3.6.0.min.js') ?>"></script>
    <script src="<?= base_url('assets/js/bootstrap.bundle.min.js') ?>"></script>

    <script>
        // Auto hide alerts
        document.addEventListener('DOMContentLoaded', function() {
            const alerts = document.querySelectorAll('.alert');
            alerts.forEach(alert => {
                setTimeout(() => {
                    alert.style.animation = 'slideUp 0.3s ease-out';
                    setTimeout(() => alert.remove(), 300);
                }, 5000);
            });

            const style = document.createElement('style');
            style.textContent = `
                @keyframes slideUp {
                    from { opacity: 1; transform: translateY(0); }
                    to { opacity: 0; transform: translateY(-20px); }
                }
            `;
            document.head.appendChild(style);
        });

        // Validation: If user fills password_baru, password_lama must be filled
        document.getElementById('formProfile').addEventListener('submit', function(e) {
            const passwordBaru = document.getElementById('password_baru').value;
            const passwordLama = document.getElementById('password_lama').value;

            if (passwordBaru && !passwordLama) {
                e.preventDefault();
                alert('Harap isi password lama jika ingin mengubah password!');
                document.getElementById('password_lama').focus();
            }
        });
    </script>

</body>

</html>