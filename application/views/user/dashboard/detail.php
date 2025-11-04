<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Detail Laporan - KosCare</title>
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
            --info: #17a2b8;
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

        /* Page Header */
        .page-header {
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%);
            padding: 32px;
            border-radius: 16px;
            margin-bottom: 32px;
            box-shadow: 0 4px 6px rgba(37, 99, 235, 0.1);
            color: white;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .page-header-content h1 {
            font-size: 1.875rem;
            font-weight: 700;
            margin-bottom: 8px;
        }

        .page-header-content p {
            font-size: 1rem;
            opacity: 0.9;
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
            margin-bottom: 32px;
            padding-bottom: 20px;
            border-bottom: 2px solid var(--border);
        }

        .card-title {
            font-size: 1.25rem;
            font-weight: 600;
            color: var(--dark);
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .card-id {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 4px 12px;
            background: rgba(74, 144, 226, 0.1);
            border-radius: 6px;
            font-size: 0.875rem;
            color: var(--primary);
            font-weight: 600;
        }

        /* Detail Section */
        .detail-section {
            max-width: 900px;
        }

        .detail-row {
            display: grid;
            grid-template-columns: 220px 1fr;
            gap: 24px;
            padding: 20px 0;
            border-bottom: 1px solid var(--border);
        }

        .detail-row:last-child {
            border-bottom: none;
        }

        .detail-label {
            font-weight: 600;
            color: var(--secondary);
            display: flex;
            align-items: flex-start;
            gap: 10px;
            font-size: 0.95rem;
        }

        .detail-label i {
            color: var(--primary);
            margin-top: 2px;
            font-size: 1.1rem;
        }

        .detail-value {
            color: var(--dark);
            line-height: 1.7;
            font-size: 0.95rem;
        }

        /* Status Badges */
        .status-badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 10px 18px;
            border-radius: 8px;
            font-size: 0.95rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .status-badge.diajukan {
            background: #fff3cd;
            color: #856404;
        }

        .status-badge.diproses {
            background: #cce5ff;
            color: #004085;
        }

        .status-badge.selesai {
            background: #d4edda;
            color: #155724;
        }

        .status-description {
            display: block;
            margin-top: 12px;
            color: var(--secondary);
            font-size: 0.875rem;
            font-weight: 400;
            font-style: italic;
        }

        /* Image Container */
        .image-container {
            max-width: 600px;
        }

        .image-container img {
            width: 100%;
            height: auto;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
            cursor: pointer;
            transition: all 0.3s;
            border: 3px solid var(--border);
        }

        .image-container img:hover {
            transform: scale(1.02);
            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.2);
        }

        .image-hint {
            margin-top: 12px;
            font-size: 0.875rem;
            color: var(--secondary);
            font-style: italic;
            display: flex;
            align-items: center;
            gap: 6px;
        }

        /* Info Box */
        .info-box {
            background: rgba(74, 144, 226, 0.1);
            border-left: 4px solid var(--primary);
            padding: 20px 24px;
            border-radius: 8px;
            margin-top: 32px;
            display: flex;
            gap: 16px;
            align-items: flex-start;
        }

        .info-box i {
            color: var(--primary);
            font-size: 1.5rem;
            margin-top: 2px;
        }

        .info-box strong {
            display: block;
            margin-bottom: 6px;
            color: var(--dark);
            font-size: 1rem;
        }

        .info-box p {
            margin: 0;
            color: var(--secondary);
            font-size: 0.9rem;
            line-height: 1.6;
        }

        /* Action Buttons */
        .action-buttons {
            margin-top: 32px;
            padding-top: 24px;
            border-top: 1px solid var(--border);
            display: flex;
            gap: 12px;
        }

        /* Buttons */
        .btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 12px 24px;
            border: none;
            border-radius: 8px;
            text-decoration: none;
            font-weight: 500;
            font-size: 0.95rem;
            transition: all 0.2s;
            cursor: pointer;
        }

        .btn-secondary {
            background: var(--secondary);
            color: white;
        }

        .btn-secondary:hover {
            background: #475569;
        }

        .btn-warning {
            background: var(--warning);
            color: var(--dark);
        }

        .btn-warning:hover {
            background: #e0a800;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(255, 193, 7, 0.3);
        }

        .btn-danger {
            background: var(--danger);
            color: white;
        }

        .btn-danger:hover {
            background: #c82333;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(220, 53, 69, 0.3);
        }

        .btn-outline {
            background: transparent;
            color: white;
            border: 2px solid white;
        }

        .btn-outline:hover {
            background: white;
            color: var(--primary);
        }

        /* Modal Image Styles */
        .modal-image {
            display: none;
            position: fixed;
            z-index: 9999;
            padding: 50px;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            overflow: auto;
            background-color: rgba(0, 0, 0, 0.95);
            animation: fadeIn 0.3s;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
            }
            to {
                opacity: 1;
            }
        }

        .modal-content-image {
            margin: auto;
            display: block;
            max-width: 90%;
            max-height: 85%;
            border-radius: 12px;
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.5);
            animation: zoomIn 0.3s;
        }

        @keyframes zoomIn {
            from {
                transform: scale(0.8);
                opacity: 0;
            }
            to {
                transform: scale(1);
                opacity: 1;
            }
        }

        .close-modal {
            position: absolute;
            top: 20px;
            right: 40px;
            color: #f1f1f1;
            font-size: 50px;
            font-weight: bold;
            transition: 0.3s;
            cursor: pointer;
            z-index: 10000;
        }

        .close-modal:hover,
        .close-modal:focus {
            color: #bbb;
            transform: rotate(90deg);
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

            .detail-row {
                grid-template-columns: 1fr;
                gap: 12px;
            }

            .action-buttons {
                flex-direction: column;
            }

            .btn {
                width: 100%;
                justify-content: center;
            }

            .image-container {
                max-width: 100%;
            }

            .modal-content-image {
                max-width: 95%;
            }

            .page-header {
                flex-direction: column;
                gap: 16px;
                align-items: flex-start;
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
                <a href="<?= site_url('user/dashboard/laporan') ?>" class="nav-link active">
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
                <a href="<?= site_url('user/dashboard/profile') ?>" class="nav-link">
                    <i class="fas fa-user"></i>
                    <span>Profil Saya</span>
                </a>
            </div>
        </nav>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        <!-- Page Header -->
        <div class="page-header">
            <div class="page-header-content">
                <h1>📄 Detail Laporan</h1>
                <p>Informasi lengkap dan status laporan Anda</p>
            </div>
            <a href="<?= site_url('user/dashboard/laporan') ?>" class="btn btn-outline">
                <i class="fas fa-arrow-left"></i>
                <span>Kembali</span>
            </a>
        </div>

        <!-- Content Card -->
        <div class="content-card">
            <div class="card-header">
                <h2 class="card-title">
                    <i class="fas fa-file-alt"></i>
                    <span>Laporan <span class="card-id">#<?= $laporan->id_laporan ?></span></span>
                </h2>
            </div>

            <div class="detail-section">
                <div class="detail-row">
                    <div class="detail-label">
                        <i class="fas fa-heading"></i>
                        <span>Judul</span>
                    </div>
                    <div class="detail-value">
                        <strong style="font-size: 1.05rem;"><?= htmlspecialchars($laporan->judul) ?></strong>
                    </div>
                </div>

                <div class="detail-row">
                    <div class="detail-label">
                        <i class="fas fa-align-left"></i>
                        <span>Deskripsi</span>
                    </div>
                    <div class="detail-value">
                        <?= nl2br(htmlspecialchars($laporan->deskripsi)) ?>
                    </div>
                </div>

                <?php if ($laporan->gambar): ?>
                    <div class="detail-row">
                        <div class="detail-label">
                            <i class="fas fa-image"></i>
                            <span>Gambar</span>
                        </div>
                        <div class="detail-value">
                            <div class="image-container">
                                <img src="<?= base_url('asset/laporan/' . $laporan->gambar) ?>"
                                    alt="Gambar Laporan"
                                    onclick="openImageModal(this.src)">
                                <p class="image-hint">
                                    <i class="fas fa-search-plus"></i> Klik gambar untuk memperbesar
                                </p>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>

                <div class="detail-row">
                    <div class="detail-label">
                        <i class="fas fa-info-circle"></i>
                        <span>Status</span>
                    </div>
                    <div class="detail-value">
                        <?php if ($laporan->status == 'Diajukan'): ?>
                            <span class="status-badge diajukan">
                                <i class="fas fa-clock"></i> Diajukan
                            </span>
                            <small class="status-description">Laporan Anda sedang menunggu untuk diproses oleh admin</small>
                        <?php elseif ($laporan->status == 'Diproses'): ?>
                            <span class="status-badge diproses">
                                <i class="fas fa-spinner fa-spin"></i> Diproses
                            </span>
                            <small class="status-description">Admin sedang menangani laporan Anda</small>
                        <?php else: ?>
                            <span class="status-badge selesai">
                                <i class="fas fa-check-circle"></i> Selesai
                            </span>
                            <small class="status-description">Laporan Anda telah selesai ditangani</small>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="detail-row">
                    <div class="detail-label">
                        <i class="fas fa-calendar-plus"></i>
                        <span>Tanggal Laporan</span>
                    </div>
                    <div class="detail-value">
                        <?= date('d F Y, H:i', strtotime($laporan->tanggal_laporan)) ?> WIB
                    </div>
                </div>

                <?php if ($laporan->tanggal_selesai): ?>
                    <div class="detail-row">
                        <div class="detail-label">
                            <i class="fas fa-check-circle"></i>
                            <span>Tanggal Selesai</span>
                        </div>
                        <div class="detail-value">
                            <?= date('d F Y, H:i', strtotime($laporan->tanggal_selesai)) ?> WIB
                        </div>
                    </div>
                <?php endif; ?>
            </div>

            <?php if ($laporan->status == 'Diajukan'): ?>
                <div class="action-buttons">
                    <a href="<?= site_url('user/dashboard/edit/' . $laporan->id_laporan) ?>" class="btn btn-warning">
                        <i class="fas fa-edit"></i> Edit Laporan
                    </a>
                    <a href="<?= site_url('user/dashboard/hapus/' . $laporan->id_laporan) ?>"
                        class="btn btn-danger"
                        onclick="return confirm('Yakin ingin menghapus laporan ini?')">
                        <i class="fas fa-trash"></i> Hapus Laporan
                    </a>
                </div>
            <?php else: ?>
                <div class="info-box">
                    <i class="fas fa-lock"></i>
                    <div>
                        <strong>Laporan tidak dapat diedit</strong>
                        <p>Laporan yang sudah diproses atau selesai tidak dapat diedit atau dihapus. Jika ada kendala, silakan hubungi admin.</p>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- Modal untuk zoom gambar -->
    <div id="imageModal" class="modal-image" onclick="closeImageModal()">
        <span class="close-modal">&times;</span>
        <img class="modal-content-image" id="modalImage">
    </div>

    <script src="<?= base_url('assets/js/jquery-3.6.0.min.js') ?>"></script>
    <script src="<?= base_url('assets/js/bootstrap.bundle.min.js') ?>"></script>

    <script>
        function openImageModal(src) {
            const modal = document.getElementById('imageModal');
            const modalImg = document.getElementById('modalImage');

            modal.style.display = 'block';
            modalImg.src = src;

            // Disable body scroll
            document.body.style.overflow = 'hidden';
        }

        function closeImageModal() {
            const modal = document.getElementById('imageModal');
            modal.style.display = 'none';

            // Enable body scroll
            document.body.style.overflow = 'auto';
        }

        // Close modal dengan ESC key
        document.addEventListener('keydown', function(event) {
            if (event.key === 'Escape') {
                closeImageModal();
            }
        });
    </script>
</body>

</html>