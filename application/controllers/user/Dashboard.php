<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Dashboard extends CI_Controller
{

    public function __construct()
    {
        parent::__construct();
        $this->load->model('user/Dashboard_model');
        $this->load->library('session');
        $this->load->library('form_validation');
        $this->load->helper('text');

        // Check if user is logged in
        if (!$this->session->userdata('user_logged_in')) {
            redirect('user/login');
        }
    }

    public function index()
    {
        $user_id = $this->session->userdata('user_id');

        // Get user data
        $data['user'] = $this->Dashboard_model->get_user_by_id($user_id);

        // Get user statistics
        $data['stats'] = $this->Dashboard_model->get_user_statistics($user_id);

        // Get user reports/laporan
        $data['laporan'] = $this->Dashboard_model->get_user_laporan($user_id);

        // Get recent activities
        $data['activities'] = $this->Dashboard_model->get_recent_activities($user_id);

        // Get active advertisements (maksimal 3 iklan) - INI YANG DITAMBAHKAN
        $data['iklan'] = $this->Dashboard_model->get_active_iklan(3);

        // DEBUG: Cek data iklan
        // echo '<pre>';
        // print_r($data['iklan']);
        // echo '</pre>';
        // die();

        $data['title'] = 'Dashboard Penghuni';

        $this->load->view('user/dashboard/index', $data);
    }

    public function profile()
    {
        $user_id = $this->session->userdata('user_id');

        $data['user'] = $this->Dashboard_model->get_user_by_id($user_id);
        $data['title'] = 'Profil Saya';

        $this->load->view('user/dashboard/profile', $data);
    }

    public function update_profile()
    {
        $user_id = $this->session->userdata('user_id');

        $data = array(
            'nama_penghuni' => $this->input->post('nama_penghuni'),
            'no_hp' => $this->input->post('no_hp'),
            'alamat' => $this->input->post('alamat')
        );

        // Update password if provided
        if (!empty($this->input->post('password'))) {
            $data['password'] = password_hash($this->input->post('password'), PASSWORD_BCRYPT);
        }

        $result = $this->Dashboard_model->update_user($user_id, $data);

        if ($result) {
            // Update session data
            $this->session->set_userdata('user_name', $data['nama_penghuni']);
            $this->session->set_flashdata('success', 'Profil berhasil diperbarui!');
        } else {
            $this->session->set_flashdata('error', 'Gagal memperbarui profil!');
        }

        redirect('user/dashboard/profile');
    }

    public function laporan()
    {
        $user_id = $this->session->userdata('user_id');

        $data['user'] = $this->Dashboard_model->get_user_by_id($user_id);
        $data['laporan'] = $this->Dashboard_model->get_user_laporan($user_id);
        $data['title'] = 'Laporan Saya';

        $this->load->view('user/dashboard/laporan', $data);
    }

    public function tambah()
    {
        $user_id = $this->session->userdata('user_id');

        $data['user'] = $this->Dashboard_model->get_user_by_id($user_id);
        $data['title'] = 'Buat Laporan';

        $this->load->view('user/dashboard/tambah', $data);
    }

    public function simpan_laporan()
    {
        $user_id = $this->session->userdata('user_id');

        $data = array(
            'id_penghuni' => $user_id,
            'judul' => $this->input->post('judul'),
            'deskripsi' => $this->input->post('deskripsi'),
            'status' => 'Diajukan',
            'tanggal_laporan' => date('Y-m-d H:i:s')
        );

        $result = $this->Dashboard_model->insert_laporan($data);

        if ($result) {
            $this->session->set_flashdata('success', 'Laporan berhasil dibuat!');
            redirect('user/dashboard/laporan');
        } else {
            $this->session->set_flashdata('error', 'Gagal membuat laporan!');
            redirect('user/dashboard/tambah');
        }
    }

    public function edit($id_laporan)
    {
        $user_id = $this->session->userdata('user_id');

        // Get laporan
        $laporan = $this->Dashboard_model->get_laporan_by_id($id_laporan);

        // Validasi kepemilikan
        if (!$laporan || $laporan->id_penghuni != $user_id) {
            $this->session->set_flashdata('error', 'Laporan tidak ditemukan!');
            redirect('user/dashboard/laporan');
        }

        $data['user'] = $this->Dashboard_model->get_user_by_id($user_id);
        $data['laporan'] = $laporan;
        $data['title'] = 'Edit Laporan';

        $this->load->view('user/dashboard/edit', $data);
    }

    public function update_laporan()
    {
        $user_id = $this->session->userdata('user_id');
        $id_laporan = $this->input->post('id_laporan');

        // Validasi kepemilikan
        $laporan = $this->Dashboard_model->get_laporan_by_id($id_laporan);
        if (!$laporan || $laporan->id_penghuni != $user_id) {
            $this->session->set_flashdata('error', 'Laporan tidak ditemukan!');
            redirect('user/dashboard/laporan');
        }

        $data = array(
            'judul' => $this->input->post('judul'),
            'deskripsi' => $this->input->post('deskripsi')
        );

        $result = $this->Dashboard_model->update_laporan($id_laporan, $data);

        if ($result) {
            $this->session->set_flashdata('success', 'Laporan berhasil diperbarui!');
        } else {
            $this->session->set_flashdata('error', 'Gagal memperbarui laporan!');
        }

        redirect('user/dashboard/laporan');
    }

    public function hapus($id_laporan)
    {
        $user_id = $this->session->userdata('user_id');

        // Validasi kepemilikan
        $laporan = $this->Dashboard_model->get_laporan_by_id($id_laporan);
        if (!$laporan || $laporan->id_penghuni != $user_id) {
            $this->session->set_flashdata('error', 'Laporan tidak ditemukan!');
            redirect('user/dashboard/laporan');
        }

        $result = $this->Dashboard_model->delete_laporan($id_laporan);

        if ($result) {
            $this->session->set_flashdata('success', 'Laporan berhasil dihapus!');
        } else {
            $this->session->set_flashdata('error', 'Gagal menghapus laporan!');
        }

        redirect('user/dashboard/laporan');
    }

    public function detail($id_laporan)
    {
        $user_id = $this->session->userdata('user_id');

        // Get laporan
        $laporan = $this->Dashboard_model->get_laporan_by_id($id_laporan);

        // Validasi kepemilikan
        if (!$laporan || $laporan->id_penghuni != $user_id) {
            $this->session->set_flashdata('error', 'Laporan tidak ditemukan!');
            redirect('user/dashboard/laporan');
        }

        $data['user'] = $this->Dashboard_model->get_user_by_id($user_id);
        $data['laporan'] = $laporan;
        $data['title'] = 'Detail Laporan';

        $this->load->view('user/dashboard/detail', $data);
    }
}