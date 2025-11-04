<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title><?php echo isset($title) ? $title : 'Dashboard'; ?></title>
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
    
    .stat-card {
      background: white;
      border-radius: 12px;
      padding: 25px;
      margin-bottom: 20px;
      box-shadow: 0 4px 15px rgba(0,0,0,0.08);
      transition: all 0.3s;
      border-left: 4px solid #4a90e2;
    }
    
    .stat-card:hover {
      transform: translateY(-5px);
      box-shadow: 0 8px 25px rgba(0,0,0,0.12);
    }
    
    .stat-card.card-blue {
      background: linear-gradient(135deg, #4a90e2 0%, #357abd 100%);
      color: white;
      border-left: none;
    }
    
    .stat-card.card-success {
      border-left-color: #28a745;
    }
    
    .stat-card.card-warning {
      border-left-color: #ffc107;
    }
    
    .stat-card.card-danger {
      border-left-color: #dc3545;
    }
    
    .stat-card h5 {
      font-size: 0.9rem;
      font-weight: 500;
      margin-bottom: 10px;
      opacity: 0.9;
    }
    
    .stat-card h2 {
      font-size: 2.5rem;
      font-weight: 700;
      margin-bottom: 5px;
    }
    
    .stat-card .icon {
      position: absolute;
      right: 20px;
      top: 20px;
      font-size: 3rem;
      opacity: 0.2;
    }
    
    .stat-card {
      position: relative;
      overflow: hidden;
    }
    
    .activity-card {
      background: white;
      border-radius: 12px;
      padding: 25px;
      box-shadow: 0 4px 15px rgba(0,0,0,0.08);
    }
    
    .activity-card h5 {
      color: #4a90e2;
      margin-bottom: 20px;
      font-weight: 600;
    }
    
    .activity-item {
      padding: 15px;
      border-left: 3px solid #4a90e2;
      margin-bottom: 15px;
      background: #f8fbff;
      border-radius: 8px;
      transition: all 0.3s;
    }
    
    .activity-item:hover {
      background: #e3f2fd;
      transform: translateX(5px);
    }
    
    .activity-item .time {
      color: #888;
      font-size: 0.85rem;
    }
    
    .activity-item .description {
      margin-top: 5px;
      color: #555;
    }
    
    .activity-item .badge {
      font-size: 0.75rem;
      padding: 4px 10px;
      border-radius: 12px;
      margin-left: 10px;
    }
    
    .quick-actions {
      display: flex;
      gap: 10px;
      margin-bottom: 25px;
      flex-wrap: wrap;
    }
    
    .quick-action-btn {
      background: white;
      border: 2px solid #4a90e2;
      color: #4a90e2;
      padding: 10px 20px;
      border-radius: 8px;
      text-decoration: none;
      transition: all 0.3s;
      font-size: 0.9rem;
      font-weight: 500;
    }
    
    .quick-action-btn:hover {
      background: #4a90e2;
      color: white;
      transform: translateY(-2px);
    }
    
    .quick-action-btn i {
      margin-right: 8px;
    }
    
    .empty-state {
      text-align: center;
      padding: 40px;
      color: #888;
    }
    
    .empty-state i {
      font-size: 4rem;
      color: #ccc;
      margin-bottom: 15px;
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
      
      .stat-card h2 {
        font-size: 2rem;
      }
    }
    
    .progress-bar-custom {
      height: 8px;
      background: rgba(255,255,255,0.3);
      border-radius: 10px;
      overflow: hidden;
      margin-top: 10px;
    }
    
    .progress-bar-fill {
      height: 100%;
      background: white;
      border-radius: 10px;
      transition: width 0.5s ease;
    }
    
    .badge-status {
      display: inline-block;
      padding: 5px 12px;
      border-radius: 20px;
      font-size: 0.8rem;
      font-weight: 500;
    }
    
    .badge-pending {
      background: #fff3cd;
      color: #856404;
    }
    
    .badge-process {
      background: #cce5ff;
      color: #004085;
    }
    
    .badge-done {
      background: #d4edda;
      color: #155724;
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
    
    .debug-box {
      background: #fff3cd;
      padding: 15px;
      margin-bottom: 20px;
      border-radius: 8px;
      border-left: 4px solid #ffc107;
    }
  </style>
</head>
<body>
  <div class="topbar">
    <div class="container-fluid">
      <div class="d-flex justify-content-between align-items-center">
        <h4 class="m-0"><i class="fas fa-home"></i> SistemKOS - Dashboard Admin</h4>
        <div class="user-info">
          <i class="fas fa-user-circle"></i> Halo, <strong><?php echo $this->session->userdata('admin_name'); ?></strong> |
          <a href="<?php echo site_url('admin/login/logout'); ?>"><i class="fas fa-sign-out-alt"></i> Logout</a>
        </div>
      </div>
    </div>
  </div>
  
  <div class="sidebar" id="sidebar">
    <h5><i class="fas fa-bars"></i> Menu</h5>
    <ul>
      <li><a href="<?php echo site_url('admin/dashboard'); ?>" class="active"><i class="fas fa-tachometer-alt"></i> Dashboard</a></li>
      <li><a href="<?php echo site_url('admin/laporan'); ?>"><i class="fas fa-clipboard-list"></i> Laporan</a></li>
      <li><a href="<?php echo site_url('admin/penghuni'); ?>"><i class="fas fa-users"></i> Penghuni</a></li>
      <li><a href="<?php echo site_url('admin/iklan'); ?>"><i class="fas fa-bullhorn"></i> Iklan</a></li>
      <li><a href="<?php echo site_url('admin/pengaturan'); ?>"><i class="fas fa-cog"></i> Pengaturan</a></li>
    </ul>
  </div>
  
  <div class="main-content">
    <!-- DEBUG BOX - Hapus setelah testing -->
    <div class="debug-box">
      <strong><i class="fas fa-bug"></i> DEBUG INFO:</strong><br>
      Total Laporan dari DB: <strong><?php echo $total_laporan; ?></strong> | 
      Diajukan: <strong><?php echo $laporan_pending; ?></strong> | 
      Diproses: <strong><?php echo $laporan_proses; ?></strong> | 
      Selesai: <strong><?php echo $laporan_selesai; ?></strong>
    </div>
    
    <div class="quick-actions">
      <a href="<?php echo site_url('admin/laporan/export'); ?>" class="quick-action-btn">
        <i class="fas fa-file-export"></i> Export Data
      </a>
    </div>
    
    <div class="row">
      <div class="col-md-3">
        <div class="stat-card card-blue">
          <i class="fas fa-clipboard-list icon"></i>
          <h5>Total Laporan</h5>
          <h2><?php echo $total_laporan; ?></h2>
          <small>Semua laporan</small>
          <div class="progress-bar-custom">
            <div class="progress-bar-fill" style="width: 100%"></div>
          </div>
        </div>
      </div>
      <div class="col-md-3">
        <div class="stat-card card-warning">
          <i class="fas fa-clock icon"></i>
          <h5>Laporan Diajukan</h5>
          <h2><?php echo $laporan_pending; ?></h2>
          <small>Menunggu tindakan</small>
        </div>
      </div>
      <div class="col-md-3">
        <div class="stat-card card-success">
          <i class="fas fa-spinner icon"></i>
          <h5>Laporan Diproses</h5>
          <h2><?php echo $laporan_proses; ?></h2>
          <small>Sedang ditangani</small>
        </div>
      </div>
      <div class="col-md-3">
        <div class="stat-card card-success">
          <i class="fas fa-check-circle icon"></i>
          <h5>Laporan Selesai</h5>
          <h2><?php echo $laporan_selesai; ?></h2>
          <small>Sudah ditangani</small>
        </div>
      </div>
    </div>

    <div class="row mt-4">
      <div class="col-md-8">
        <div class="activity-card">
          <h5><i class="fas fa-history"></i> Aktivitas Terbaru</h5>
          <div id="activityContainer">
            <?php if (!empty($recent_activities)): ?>
              <?php foreach ($recent_activities as $activity): ?>
                <?php
                  // Hitung waktu yang lalu
                  $tanggal = strtotime($activity->tanggal_laporan);
                  $sekarang = time();
                  $selisih = $sekarang - $tanggal;
                  
                  if ($selisih < 60) {
                    $waktu_lalu = $selisih . ' detik yang lalu';
                  } elseif ($selisih < 3600) {
                    $waktu_lalu = floor($selisih / 60) . ' menit yang lalu';
                  } elseif ($selisih < 86400) {
                    $waktu_lalu = floor($selisih / 3600) . ' jam yang lalu';
                  } else {
                    $waktu_lalu = floor($selisih / 86400) . ' hari yang lalu';
                  }
                  
                  // Tentukan warna border berdasarkan status
                  $status_color = '#4a90e2';
                  $badge_class = 'badge-process';
                  if ($activity->status == 'Diajukan') {
                    $status_color = '#ffc107';
                    $badge_class = 'badge-pending';
                  } elseif ($activity->status == 'Selesai') {
                    $status_color = '#28a745';
                    $badge_class = 'badge-done';
                  }
                ?>
                <div class="activity-item" style="border-left-color: <?php echo $status_color; ?>">
                  <div class="time">
                    <i class="far fa-clock"></i> <?php echo $waktu_lalu; ?>
                    <span class="badge <?php echo $badge_class; ?>"><?php echo $activity->status; ?></span>
                  </div>
                  <div class="description">
                    <strong><?php echo $activity->judul; ?></strong> - oleh <?php echo isset($activity->nama_penghuni) ? $activity->nama_penghuni : 'Unknown'; ?>
                  </div>
                </div>
              <?php endforeach; ?>
            <?php else: ?>
              <div class="empty-state">
                <i class="fas fa-inbox"></i>
                <p>Belum ada aktivitas terbaru</p>
              </div>
            <?php endif; ?>
          </div>
        </div>
      </div>
      
      <div class="col-md-4">
        <div class="activity-card">
          <h5><i class="fas fa-chart-pie"></i> Status Laporan</h5>
          <div style="padding: 20px 0;">
            <?php 
              $total = $total_laporan > 0 ? $total_laporan : 1;
              $pending_percent = round(($laporan_pending / $total) * 100);
              $proses_percent = round(($laporan_proses / $total) * 100);
              $selesai_percent = round(($laporan_selesai / $total) * 100);
            ?>
            <div style="margin-bottom: 20px;">
              <div class="d-flex justify-content-between mb-2">
                <span>Diajukan</span>
                <span class="badge-status badge-pending"><?php echo $pending_percent; ?>%</span>
              </div>
              <div style="background: #e9ecef; height: 8px; border-radius: 10px; overflow: hidden;">
                <div style="background: #ffc107; height: 100%; width: <?php echo $pending_percent; ?>%; transition: width 0.5s;"></div>
              </div>
            </div>
            <div style="margin-bottom: 20px;">
              <div class="d-flex justify-content-between mb-2">
                <span>Diproses</span>
                <span class="badge-status badge-process"><?php echo $proses_percent; ?>%</span>
              </div>
              <div style="background: #e9ecef; height: 8px; border-radius: 10px; overflow: hidden;">
                <div style="background: #4a90e2; height: 100%; width: <?php echo $proses_percent; ?>%; transition: width 0.5s;"></div>
              </div>
            </div>
            <div>
              <div class="d-flex justify-content-between mb-2">
                <span>Selesai</span>
                <span class="badge-status badge-done"><?php echo $selesai_percent; ?>%</span>
              </div>
              <div style="background: #e9ecef; height: 8px; border-radius: 10px; overflow: hidden;">
                <div style="background: #28a745; height: 100%; width: <?php echo $selesai_percent; ?>%; transition: width 0.5s;"></div>
              </div>
            </div>
          </div>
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
  </script>
</body>
</html>