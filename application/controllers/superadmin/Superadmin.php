<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Superadmin extends CI_Controller
{

    public function __construct()
    {
        parent::__construct();
        $this->load->model('superadmin/Superadmin_model');
        $this->load->model('admin/Admin_model');
        $this->load->model('superadmin/Kos_model');
        $this->load->library('session');
        $this->load->helper(['url', 'form']);
    }

    // --- Login Page ---
    public function index()
    {
        if ($this->session->userdata('super_admin_logged_in')) {
            redirect('superadmin/dashboard');
        }
        $this->load->view('superadmin/login');
    }

    // --- Proses Login ---
    public function action()
    {
        $email = $this->input->post('email');
        $password = $this->input->post('password');

        $super_admin = $this->Superadmin_model->get_by_email($email);

        if ($super_admin && password_verify($password, $super_admin->password)) {
            $this->session->set_userdata([
                'super_admin_logged_in' => true,
                'super_admin_id' => $super_admin->id_super_admin,
                'super_admin_name' => $super_admin->nama
            ]);
            redirect('superadmin/superadmin/dashboard');
        } else {
            $this->session->set_flashdata('error', 'Email atau password salah');
            redirect('superadmin/login');
        }
    }

    // --- Dashboard ---
    public function dashboard()
    {
        $this->check_login();
        $data['admin_count'] = $this->Admin_model->count_all();
        $data['kos_count'] = $this->Kos_model->count_all();
        $data['title'] = 'Dashboard Super Admin';
        $this->load->view('superadmin/dashboard', $data);
    }

    // --- Manajemen Admin ---
    public function admin_list()
    {
        $this->check_login();
        $data['admins'] = $this->Admin_model->get_all();
        $data['title'] = 'Kelola Admin';
        $this->load->view('superadmin/admin_list', $data);
    }

    public function admin_form($id = null)
    {
        $this->check_login();
        $data['title'] = $id ? 'Edit Admin' : 'Tambah Admin';
        $data['admin'] = $id ? $this->Admin_model->get($id) : null;
        $this->load->view('superadmin/admin_form', $data);
    }

    public function save_admin()
    {
        $this->check_login();
        $id = $this->input->post('id');
        $data = [
            'nama' => $this->input->post('nama'),
            'email' => $this->input->post('email'),
            'id_super_admin' => $this->session->userdata('super_admin_id') // ✅ Tambahan: catat siapa pembuat admin
        ];

        if ($this->input->post('password')) {
            $data['password'] = password_hash($this->input->post('password'), PASSWORD_BCRYPT);
        }

        if ($id) {
            $this->Admin_model->update($id, $data);
        } else {
            $this->Admin_model->insert($data);
        }
        redirect('superadmin/superadmin/admin_list');
    }

    public function delete_admin($id)
    {
        $this->check_login();
        $this->Admin_model->delete($id);
        redirect('superadmin/superadmin/admin_list');
    }

    // --- Manajemen Kos ---
    public function kos_list()
    {
        $this->check_login();
        $data['koss'] = $this->Kos_model->get_all();
        $data['title'] = 'Kelola Kos';
        $this->load->view('superadmin/kos_list', $data);
    }

    public function kos_form($id = null)
    {
        $this->check_login();
        $data['admins'] = $this->Admin_model->get_all();
        $data['kos'] = $id ? $this->Kos_model->get($id) : null;
        $data['title'] = $id ? 'Edit Kos' : 'Tambah Kos';
        $this->load->view('superadmin/kos_form', $data);
    }

    public function save_kos()
    {
        $this->check_login();
        $id = $this->input->post('id_kos');
        $id_admin = $this->input->post('id_admin');

        $data = [
            'id_admin'       => $id_admin,
            'id_super_admin' => $this->session->userdata('super_admin_id'), // ✅ Tambahan: catat super admin yang menambah kos
            'nama_kos'       => $this->input->post('nama_kos'),
            'alamat'         => $this->input->post('alamat'),
            'jumlah_kamar'   => $this->input->post('jumlah_kamar'),
            'deskripsi'      => $this->input->post('deskripsi'),
            'status'         => $this->input->post('status')
        ];

        if ($id) {
            // Update data kos
            $this->Kos_model->update($id, $data);
            $id_kos = $id;
        } else {
            // Tambah data kos baru
            $id_kos = $this->Kos_model->insert($data);
        }

        // ✅ Pastikan admin punya id_kos yang valid setelah kos dibuat
        if ($id_admin && $id_kos) {
            $this->Admin_model->update($id_admin, ['id_kos' => $id_kos]);
        }

        redirect('superadmin/superadmin/kos_list');
    }

    public function delete_kos($id)
    {
        $this->check_login();
        $this->Kos_model->delete($id);
        redirect('superadmin/superadmin/kos_list');
    }

    // --- Logout ---
    public function logout()
    {
        $this->session->sess_destroy();
        redirect('superadmin');
    }

    private function check_login()
    {
        if (!$this->session->userdata('super_admin_logged_in')) {
            redirect('superadmin');
        }
    }
}
