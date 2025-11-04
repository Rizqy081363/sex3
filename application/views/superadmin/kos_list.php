<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title><?php echo isset($title) ? $title : 'Kelola Kos'; ?></title>
  <link rel="stylesheet" href="<?php echo site_url('assets/css/bootstrap.min.css'); ?>">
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
      background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
      padding: 15px 0;
      box-shadow: 0 2px 10px rgba(0,0,0,0.1);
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
      box-shadow: 2px 0 10px rgba(0,0,0,0.05);
      position: fixed;
      top: 60px;
      left: 0;
      width: 16.666667%;
      height: calc(100vh - 60px);
      overflow-y: auto;
      z-index: 1020;
    }
    
    .sidebar h5 {
      color: #667eea;
      margin-bottom: 20px;
      font-weight: 600;
      padding-bottom: 10px;
      border-bottom: 2px solid #e8eaf6;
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
      background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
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
      box-shadow: 0 4px 15px rgba(0,0,0,0.08);
      display: flex;
      justify-content: space-between;
      align-items: center;
      flex-wrap: wrap;
      gap: 15px;
    }
    
    .page-header h3 {
      color: #667eea;
      font-weight: 600;
      margin: 0;
    }
    
    .page-header .actions {
      display: flex;
      gap: 10px;
    }
    
    .btn-back {
      background: white;
      border: 2px solid #6c757d;
      color: #6c757d;
      padding: 10px 20px;
      border-radius: 8px;
      text-decoration: none;
      transition: all 0.3s;
      font-size: 0.9rem;
      font-weight: 500;
      display: inline-flex;
      align-items: center;
      gap: 8px;
    }
    
    .btn-back:hover {
      background: #6c757d;
      color: white;
      transform: translateY(-2px);
    }
    
    .btn-add {
      background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
      border: none;
      color: white;
      padding: 10px 20px;
      border-radius: 8px;
      text-decoration: none;
      transition: all 0.3s;
      font-size: 0.9rem;
      font-weight: 500;
      display: inline-flex;
      align-items: center;
      gap: 8px;
    }
    
    .btn-add:hover {
      transform: translateY(-2px);
      box-shadow: 0 4px 12px rgba(102, 126, 234, 0.3);
      color: white;
    }
    
    .table-card {
      background: white;
      border-radius: 12px;
      padding: 25px;
      box-shadow: 0 4px 15px rgba(0,0,0,0.08);
      overflow-x: auto;
    }
    
    .table {
      margin-bottom: 0;
    }
    
    .table thead th {
      background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
      color: white;
      font-weight: 600;
      border: none;
      padding: 15px;
      font-size: 0.9rem;
      text-transform: uppercase;
      letter-spacing: 0.5px;
    }
    
    .table tbody tr {
      transition: all 0.3s;
    }
    
    .table tbody tr:hover {
      background: #f8f9ff;
      transform: scale(1.01);
    }
    
    .table tbody td {
      padding: 15px;
      vertical-align: middle;
      border-bottom: 1px solid #e9ecef;
    }
    
    .badge-status {
      padding: 6px 12px;
      border-radius: 20px;
      font-size: 0.8rem;
      font-weight: 500;
      display: inline-block;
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
      padding: 6px 12px;
      border-radius: 6px;
      font-size: 0.85rem;
      border: none;
      transition: all 0.3s;
      margin-right: 5px;
      text-decoration: none;
      display: inline-block;
    }
    
    .btn-edit {
      background: #ffc107;
      color: #333;
    }
    
    .btn-edit:hover {
      background: #e0a800;
      transform: scale(1.05);
      color: #333;
    }
    
    .btn-delete {
      background: #dc3545;
      color: white;
    }
    
    .btn-delete:hover {
      background: #c82333;
      transform: scale(1.05);
      color: white;
    }
    
    .empty-state {
      text-align: center;
      padding: 60px 20px;
      color: #888;
    }
    
    .empty-state i {
      font-size: 5rem;
      color: #ddd;
      margin-bottom: 20px;
    }
    
    .empty-state h5 {
      color: #666;
      margin-bottom: 10px;
    }
    
    .empty-state p {
      color: #999;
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
        flex-direction: column;
        align-items: flex-start;
      }
      
      .page-header .actions {
        width: 100%;
        flex-direction: column;
      }
      
      .btn-back, .btn-add {
        width: 100%;
        justify-content: center;
      }
      
      .table-card {
        padding: 15px;
      }
    }
    
    .sidebar::-webkit-scrollbar {
      width: 6px;
    }
    
    .sidebar::-webkit-scrollbar-track {
      background: #f1f1f1;
    }
    
    .sidebar::-webkit-scrollbar-thumb {
      background: #667eea;
      border-radius: 3px;
    }
    
    .sidebar::-webkit-scrollbar-thumb:hover {
      background: #764ba2;
    }
  </style>
</head>
<body>
  <div class="topbar">
    <div class="container-fluid">
      <div class="d-flex justify-content-between align-items-center">
        <h4 class="m-0"><i class="fas fa-crown"></i> SistemKOS - Super Admin Panel</h4>
        <div class="user-info">
          <i class="fas fa-user-shield"></i> Halo, <strong><?php echo $this->session->userdata('super_admin_name'); ?></strong> |
          <a href="<?php echo site_url('superadmin/logout'); ?>"><i class="fas fa-sign-out-alt"></i> Logout</a>
        </div>
      </div>
    </div>
  </div>
  
  <div class="sidebar" id="sidebar">
    <h5><i class="fas fa-bars"></i> Menu</h5>
    <ul>
      <li><a href="<?php echo site_url('superadmin/superadmin/dashboard'); ?>"><i class="fas fa-tachometer-alt"></i> Dashboard</a></li>
      <li><a href="<?php echo site_url('superadmin/superadmin/admin_list'); ?>"><i class="fas fa-user-tie"></i> Kelola Admin</a></li>
      <li><a href="<?php echo site_url('superadmin/superadmin/kos_list'); ?>" class="active"><i class="fas fa-building"></i> Kelola Kos</a></li>
    </ul>
  </div>
  
  <div class="main-content">
    <div class="page-header">
      <h3><i class="fas fa-building"></i> <?php echo $title; ?></h3>
      <div class="actions">
        <a href="<?php echo site_url('superadmin/superadmin/dashboard'); ?>" class="btn-back">
          <i class="fas fa-arrow-left"></i> Kembali
        </a>
        <a href="<?php echo site_url('superadmin/superadmin/kos_form'); ?>" class="btn-add">
          <i class="fas fa-plus-circle"></i> Tambah Kos
        </a>
      </div>
    </div>
    
    <div class="table-card">
      <?php if (!empty($koss)): ?>
        <table class="table">
          <thead>
            <tr>
              <th width="5%">No</th>
              <th width="20%">Nama Kos</th>
              <th width="20%">Admin Pengelola</th>
              <th width="15%">Jumlah Kamar</th>
              <th width="15%">Status</th>
              <th width="25%">Aksi</th>
            </tr>
          </thead>
          <tbody>
            <?php $no = 1; foreach($koss as $k): ?>
            <tr>
              <td><strong><?php echo $no++; ?></strong></td>
              <td><strong><?php echo $k->nama_kos; ?></strong></td>
              <td>
                <i class="fas fa-user-circle"></i> <?php echo $k->nama_admin; ?>
              </td>
              <td>
                <i class="fas fa-door-open"></i> <?php echo $k->jumlah_kamar; ?> Kamar
              </td>
              <td>
                <span class="badge-status <?php echo strtolower($k->status) == 'aktif' ? 'badge-aktif' : 'badge-nonaktif'; ?>">
                  <?php echo $k->status; ?>
                </span>
              </td>
              <td>
                <a href="<?php echo site_url('superadmin/superadmin/kos_form/'.$k->id_kos); ?>" class="btn-action btn-edit">
                  <i class="fas fa-edit"></i> Edit
                </a>
                <a href="<?php echo site_url('superadmin/superadmin/delete_kos/'.$k->id_kos); ?>" 
                   onclick="return confirm('Yakin ingin menghapus kos ini?')" 
                   class="btn-action btn-delete">
                  <i class="fas fa-trash"></i> Hapus
                </a>
              </td>
            </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      <?php else: ?>
        <div class="empty-state">
          <i class="fas fa-building"></i>
          <h5>Belum Ada Data Kos</h5>
          <p>Klik tombol "Tambah Kos" untuk menambahkan kos baru</p>
        </div>
      <?php endif; ?>
    </div>
  </div>

  <script src="<?php echo site_url('assets/js/jquery-3.6.0.min.js'); ?>"></script>
  <script src="<?php echo site_url('assets/js/bootstrap.bundle.min.js'); ?>"></script>
  
  <script>
    // Active menu highlight
    const currentPath = window.location.pathname;
    document.querySelectorAll('.sidebar a').forEach(link => {
      const href = link.getAttribute('href');
      if (currentPath.includes(href) && href !== '<?php echo site_url('superadmin/dashboard'); ?>') {
        document.querySelectorAll('.sidebar a').forEach(l => l.classList.remove('active'));
        link.classList.add('active');
      }
    });
  </script>
</body>
</html>