<!doctype html>
<html>

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title><?php echo isset($title) ? $title : 'Kelola Iklan'; ?> - SistemKOS</title>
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

        .page-header {
            background: white;
            border-radius: 12px;
            padding: 25px;
            margin-bottom: 25px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
        }

        .page-header h3 {
            color: #4a90e2;
            font-weight: 600;
            margin: 0;
        }

        .btn-add {
            background: linear-gradient(135deg, #4a90e2 0%, #357abd 100%);
            color: white;
            border: none;
            padding: 12px 25px;
            border-radius: 8px;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            font-weight: 500;
            transition: all 0.3s;
            font-size: 0.95rem;
        }

        .btn-add:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(74, 144, 226, 0.3);
            color: white;
        }

        .table-card {
            background: white;
            border-radius: 12px;
            padding: 25px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
            overflow-x: auto;
        }

        .table {
            margin-bottom: 0;
            font-size: 0.95rem;
        }

        .table thead th {
            background: linear-gradient(135deg, #4a90e2 0%, #357abd 100%);
            color: white;
            border: none;
            padding: 15px;
            font-weight: 600;
            text-align: center;
            white-space: nowrap;
        }

        .table tbody td {
            padding: 15px;
            vertical-align: middle;
            border-color: #e3f2fd;
            text-align: center;
        }

        .table tbody tr {
            transition: all 0.3s;
        }

        .table tbody tr:hover {
            background: #f8fbff;
            transform: scale(1.01);
        }

        .table img {
            border-radius: 8px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
            object-fit: cover;
        }

        .badge-status {
            display: inline-block;
            padding: 6px 15px;
            border-radius: 20px;
            font-size: 0.85rem;
            font-weight: 500;
        }

        .badge-aktif {
            background: #d4edda;
            color: #155724;
        }

        .badge-nonaktif {
            background: #f8d7da;
            color: #721c24;
        }

        .btn-action {
            padding: 8px 15px;
            border-radius: 6px;
            font-size: 0.85rem;
            font-weight: 500;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 5px;
            transition: all 0.3s;
            border: none;
            cursor: pointer;
        }

        .btn-edit {
            background: #ffc107;
            color: #856404;
        }

        .btn-edit:hover {
            background: #ffb300;
            color: #856404;
            transform: translateY(-2px);
        }

        .btn-delete {
            background: #dc3545;
            color: white;
        }

        .btn-delete:hover {
            background: #c82333;
            color: white;
            transform: translateY(-2px);
        }

        .empty-state {
            text-align: center;
            padding: 60px 20px;
            color: #888;
        }

        .empty-state i {
            font-size: 4rem;
            color: #ccc;
            margin-bottom: 20px;
        }

        .empty-state p {
            font-size: 1.1rem;
            margin-bottom: 20px;
        }

        .urutan-badge {
            background: #e3f2fd;
            color: #4a90e2;
            padding: 5px 12px;
            border-radius: 15px;
            font-weight: 600;
        }

        .link-preview {
            color: #4a90e2;
            text-decoration: none;
            font-size: 0.9rem;
            max-width: 200px;
            display: inline-block;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .link-preview:hover {
            text-decoration: underline;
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

            .page-header {
                padding: 20px;
            }

            .table-card {
                padding: 15px;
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
        <div class="page-header">
            <h3><i class="fas fa-bullhorn"></i> <?php echo isset($title) ? $title : 'Kelola Iklan'; ?></h3>
            <a href="<?php echo site_url('admin/iklan/tambah'); ?>" class="btn-add">
                <i class="fas fa-plus-circle"></i> Tambah Iklan Baru
            </a>
        </div>

        <div class="table-card">
            <?php if (!empty($iklan) && count($iklan) > 0): ?>
                <div style="overflow-x: auto;">
                    <table class="table">
                        <thead>
                            <tr>
                                <th><i class="fas fa-hashtag"></i> ID</th>
                                <th><i class="fas fa-heading"></i> Judul</th>
                                <th><i class="fas fa-image"></i> Gambar</th>
                                <th><i class="fas fa-link"></i> Link</th>
                                <th><i class="fas fa-toggle-on"></i> Status</th>
                                <th><i class="fas fa-sort-numeric-down"></i> Urutan</th>
                                <th><i class="fas fa-cogs"></i> Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($iklan as $i): ?>
                                <tr>
                                    <td><strong><?php echo $i->id_iklan; ?></strong></td>
                                    <td style="text-align: left;">
                                        <strong><?php echo htmlspecialchars($i->judul); ?></strong>
                                    </td>
                                    <td>
                                        <?php if (!empty($i->gambar)): ?>
                                            <img src="<?php echo base_url('asset
                                            /iklan/' . $i->gambar); ?>"
                                                width="150" height="70"
                                                alt="<?php echo htmlspecialchars($i->judul); ?>"
                                                onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                                            <div style="width: 100px; height: 70px; background: #e3f2fd; display: none; align-items: center; justify-content: center; border-radius: 8px; color: #4a90e2;">
                                                <i class="fas fa-image" style="font-size: 2rem;"></i>
                                            </div>
                                        <?php else: ?>
                                            <div style="width: 100px; height: 70px; background: #e3f2fd; display: flex; align-items: center; justify-content: center; border-radius: 8px; color: #4a90e2;">
                                                <i class="fas fa-image" style="font-size: 2rem;"></i>
                                            </div>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <a href="<?php echo htmlspecialchars($i->link); ?>" target="_blank" class="link-preview"
                                            title="<?php echo htmlspecialchars($i->link); ?>">
                                            <?php echo htmlspecialchars($i->link); ?>
                                        </a>
                                    </td>
                                    <td>
                                        <span
                                            class="badge-status <?php echo strtolower($i->status) == 'aktif' ? 'badge-aktif' : 'badge-nonaktif'; ?>">
                                            <?php echo $i->status; ?>
                                        </span>
                                    </td>
                                    <td>
                                        <span class="urutan-badge"><?php echo $i->urutan; ?></span>
                                    </td>
                                    <td>
                                        <div style="display: flex; gap: 5px; justify-content: center;">
                                            <a href="<?php echo site_url('admin/iklan/edit/' . $i->id_iklan); ?>"
                                                class="btn-action btn-edit" title="Edit Iklan">
                                                <i class="fas fa-edit"></i> Edit
                                            </a>
                                            <a href="<?php echo site_url('admin/iklan/hapus/' . $i->id_iklan); ?>"
                                                class="btn-action btn-delete"
                                                onclick="return confirm('Yakin ingin menghapus iklan ini?')"
                                                title="Hapus Iklan">
                                                <i class="fas fa-trash"></i> Hapus
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <div class="empty-state">
                    <i class="fas fa-bullhorn"></i>
                    <p>Belum ada iklan yang ditambahkan</p>
                    <a href="<?php echo site_url('admin/iklan/tambah'); ?>" class="btn-add">
                        <i class="fas fa-plus-circle"></i> Tambah Iklan Pertama
                    </a>
                </div>
            <?php endif; ?>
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
    </script>
</body>

</html>