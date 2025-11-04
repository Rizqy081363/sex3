<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Login extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('admin/Admin_model');
        $this->load->library('session');
        $this->load->helper(array('url', 'form', 'security'));
    }

    public function index()
    {
        if ($this->session->userdata('admin_logged_in')) {
            redirect('admin/dashboard');
        }
        $this->load->view('admin/login');
    }

    public function process()
    {
        $email = $this->input->post('email', true);
        $password = $this->input->post('password', true);

        $admin = $this->Admin_model->get_by_email($email);

        if ($admin && password_verify($password, $admin->password)) {
            $this->session->set_userdata([
                'admin_logged_in' => true,
                'admin_id' => $admin->id,
                'admin_name' => $admin->nama,
                'id_kos' => $admin->id_kos  // ✅ simpan id_kos admin
            ]);
            redirect('admin/dashboard');
        } else {
            $this->session->set_flashdata('error', 'Email atau password salah.');
            redirect('admin/login');
        }
    }


    public function logout()
    {
        $this->session->sess_destroy();
        redirect('admin/login');
    }
}
