<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Dashboard extends CI_Controller {

    public function __construct() {
        parent::__construct();

        // 🔹 Cek apakah admin sudah login
        if (!$this->session->userdata('admin_logged_in')) {
            redirect('admin/login');
        }
        
        // Load helper dan model
        $this->load->helper('url');
        $this->load->model('admin/Laporan_model');
    }

    public function index() {
        // 🔹 Ambil id_kos dari session admin login
        $id_kos = $this->session->userdata('id_kos');

        // 🔹 Ambil data statistik laporan dari database berdasarkan id_kos
        $data['total_laporan']    = $this->Laporan_model->count_all_by_kos($id_kos);
        $data['laporan_pending']  = $this->Laporan_model->count_by_status_kos('Diajukan', $id_kos);
        $data['laporan_proses']   = $this->Laporan_model->count_by_status_kos('Diproses', $id_kos);
        $data['laporan_selesai']  = $this->Laporan_model->count_by_status_kos('Selesai', $id_kos);

        // 🔹 Ambil aktivitas terbaru (10 laporan terakhir hanya dari kos admin ini)
        $data['recent_activities'] = $this->Laporan_model->get_recent_activities_kos($id_kos, 10);

        // Data untuk view
        $data['title'] = 'Dashboard Admin';
        
        // Load view
        $this->load->view('admin/dashboard', $data);
    }
}
