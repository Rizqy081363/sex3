<!doctype html>
<html>

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Edit Iklan - SistemKOS</title>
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

        .form-card {
            background: white;
            border-radius: 12px;
            padding: 30px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
            margin-bottom: 20px;
        }

        .form-card h5 {
            color: #4a90e2;
            margin-bottom: 25px;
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

        .form-label i {
            margin-right: 8px;
            color: #4a90e2;
        }

        .required {
            color: #dc3545;
        }

        .form-control,
        .form-select {
            border: 2px solid #e3f2fd;
            border-radius: 8px;
            padding: 12px 15px;
            font-size: 0.95rem;
            transition: all 0.3s;
        }

        .form-control:focus,
        .form-select:focus {
            border-color: #4a90e2;
            box-shadow: 0 0 0 0.2rem rgba(74, 144, 226, 0.15);
        }

        textarea.form-control {
            min-height: 100px;
            resize: vertical;
        }

        .current-image {
            background: #f8fbff;
            padding: 20px;
            border-radius: 8px;
            border: 2px solid #e3f2fd;
            text-align: center;
            margin-bottom: 15px;
        }

        .current-image img {
            max-width: 100%;
            height: auto;
            border-radius: 8px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
        }

        .current-image-label {
            display: block;
            color: #4a90e2;
            font-weight: 600;
            margin-bottom: 15px;
            font-size: 0.9rem;
        }

        .preview-container {
            margin-top: 15px;
            padding: 15px;
            background: #fff3cd;
            border-radius: 8px;
            border: 2px dashed #ffc107;
            text-align: center;
        }

        .preview-container img {
            max-width: 100%;
            height: auto;
            border-radius: 8px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
        }

        .preview-label {
            color: #856404;
            font-weight: 600;
            margin-bottom: 10px;
            display: block;
            font-size: 0.9rem;
        }

        .btn-submit {
            background: linear-gradient(135deg, #28a745 0%, #20a03a 100%);
            color: white;
            border: none;
            padding: 12px 30px;
            border-radius: 8px;
            font-weight: 500;
            transition: all 0.3s;
            font-size: 0.95rem;
        }

        .btn-submit:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(40, 167, 69, 0.3);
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

        .info-text {
            color: #888;
            font-size: 0.85rem;
            margin-top: 5px;
        }

        .form-section {
            margin-bottom: 25px;
        }

        .image-section {
            background: #f8fbff;
            padding: 20px;
            border-radius: 12px;
            border: 2px dashed #e3f2fd;
            margin-bottom: 25px;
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

            .form-card {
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
            <li><a href="<?php echo site_url('admin/iklan'); ?>" class="active"><i class="fas fa-bullhorn"></i>
                    Iklan</a></li>
            <li><a href="<?php echo site_url('admin/pengaturan'); ?>"><i class="fas fa-cog"></i> Pengaturan</a></li>
        </ul>
    </div>

    <div class="main-content">
        <div class="row">
            <div class="col-lg-8 mx-auto">
                <div class="form-card">
                    <h5><i class="fas fa-edit"></i> Edit Iklan</h5>

                    <?php if (isset($error)): ?>
                        <div class="alert alert-danger">
                            <i class="fas fa-exclamation-circle"></i> <?php echo $error; ?>
                        </div>
                    <?php endif; ?>

                    <form method="post" enctype="multipart/form-data">
                        <div class="form-section">
                            <label class="form-label">
                                <i class="fas fa-heading"></i> Judul Iklan <span class="required">*</span>
                            </label>
                            <input type="text" name="judul" class="form-control"
                                value="<?php echo htmlspecialchars($iklan->judul); ?>"
                                placeholder="Masukkan judul iklan" required>
                            <div class="info-text">Judul akan ditampilkan sebagai nama iklan</div>
                        </div>

                        <div class="form-section">
                            <div class="image-section">
                                <label class="form-label mb-3">
                                    <i class="fas fa-image"></i> Kelola Gambar
                                </label>

                                <div class="current-image">
                                    <span class="current-image-label">
                                        <i class="fas fa-image"></i> Gambar Saat Ini
                                    </span>
                                    <?php
                                    $gambar_path = './asset/iklan/' . $iklan->gambar;
                                    if (file_exists($gambar_path) && !empty($iklan->gambar)):
                                        ?>
                                        <img src="<?php echo base_url('/asset/iklan/' . $iklan->gambar); ?>"
                                            alt="Current Image">
                                    <?php else: ?>
                                        <div style="padding: 40px; color: #888;">
                                            <i class="fas fa-image" style="font-size: 3rem; color: #ccc;"></i>
                                            <p>Gambar tidak ditemukan</p>
                                        </div>
                                    <?php endif; ?>
                                </div>

                                <div class="mt-3">
                                    <label class="form-label">
                                        <i class="fas fa-upload"></i> Ganti Gambar (Opsional)
                                    </label>
                                    <input type="file" name="gambar" class="form-control" accept="image/*"
                                        onchange="previewImage(event)">
                                    <div class="info-text">Kosongkan jika tidak ingin mengganti gambar. Format: JPG,
                                        PNG, GIF. Maksimal 2MB</div>
                                </div>

                                <div class="preview-container" id="previewContainer" style="display:none;">
                                    <span class="preview-label">
                                        <i class="fas fa-eye"></i> Preview Gambar Baru
                                    </span>
                                    <img id="preview">
                                </div>
                            </div>
                        </div>

                        <div class="form-section">
                            <label class="form-label">
                                <i class="fas fa-link"></i> Link/URL <span class="required">*</span>
                            </label>
                            <input type="url" name="link" class="form-control"
                                value="<?php echo htmlspecialchars($iklan->link); ?>" placeholder="https://example.com"
                                required>
                            <div class="info-text">Link yang akan dibuka saat iklan diklik</div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-section">
                                    <label class="form-label">
                                        <i class="fas fa-sort-numeric-down"></i> Urutan Tampil <span
                                            class="required">*</span>
                                    </label>
                                    <input type="number" name="urutan" class="form-control"
                                        value="<?php echo $iklan->urutan; ?>" min="1" required>
                                    <div class="info-text">Urutan tampilan iklan (angka kecil tampil lebih dulu)</div>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-section">
                                    <label class="form-label">
                                        <i class="fas fa-toggle-on"></i> Status <span class="required">*</span>
                                    </label>
                                    <select name="status" class="form-select form-control" required>
                                        <option value="Aktif" <?php echo $iklan->status == 'Aktif' ? 'selected' : ''; ?>>
                                            Aktif</option>
                                        <option value="Nonaktif" <?php echo $iklan->status == 'Nonaktif' ? 'selected' : ''; ?>>Nonaktif</option>
                                    </select>
                                    <div class="info-text">Status aktif akan menampilkan iklan</div>
                                </div>
                            </div>
                        </div>

                        <div class="d-flex gap-2 mt-4">
                            <button type="submit" class="btn-submit">
                                <i class="fas fa-save"></i> Update Iklan
                            </button>
                            <a href="<?php echo site_url('admin/iklan'); ?>" class="btn-cancel">
                                <i class="fas fa-arrow-left"></i> Kembali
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
        function previewImage(event) {
            const reader = new FileReader();
            const preview = document.getElementById('preview');
            const previewContainer = document.getElementById('previewContainer');

            reader.onload = function () {
                preview.src = reader.result;
                previewContainer.style.display = 'block';
            }

            if (event.target.files && event.target.files[0]) {
                reader.readAsDataURL(event.target.files[0]);
            }
        }

        // Active menu highlight
        const currentPath = window.location.pathname;
        document.querySelectorAll('.sidebar a').forEach(link => {
            const href = link.getAttribute('href');
            if (currentPath.includes(href) && href !== '<?php echo site_url('admin/dashboard'); ?>') {
                document.querySelectorAll('.sidebar a').forEach(l => l.classList.remove('active'));
                link.classList.add('active');
            }
        });
    </script>
</body>

</html>