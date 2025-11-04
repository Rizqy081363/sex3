<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Profile extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('user/Profile_model');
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

        $data['user'] = $this->Profile_model->get_user_by_id($user_id);
        $data['title'] = 'Profil Saya';

        $this->load->view('user/dashboard/profile', $data);
    }

    public function update()
    {
        $user_id = $this->session->userdata('user_id');

        // Set validation rules
        $this->form_validation->set_rules('nama_penghuni', 'Nama Lengkap', 'required|trim|min_length[3]');
        $this->form_validation->set_rules('email', 'Email', 'required|trim|valid_email|callback_check_email_exists');
        $this->form_validation->set_rules('no_hp', 'Nomor HP', 'required|trim|numeric|min_length[10]|max_length[15]');
        $this->form_validation->set_rules('alamat', 'Alamat', 'required|trim');
        $this->form_validation->set_rules('password_lama', 'Password Lama', 'callback_check_old_password');
        $this->form_validation->set_rules('password_baru', 'Password Baru', 'min_length[6]');
        $this->form_validation->set_rules('konfirmasi_password', 'Konfirmasi Password', 'matches[password_baru]');

        if ($this->form_validation->run() == FALSE) {
            // Validation failed
            $data['user'] = $this->Profile_model->get_user_by_id($user_id);
            $data['title'] = 'Profil Saya';
            $this->load->view('user/dashboard/profile', $data);
        } else {
            // Prepare data to update
            $data = array(
                'nama_penghuni' => $this->input->post('nama_penghuni'),
                'email' => $this->input->post('email'),
                'no_hp' => $this->input->post('no_hp'),
                'alamat' => $this->input->post('alamat')
            );

            // Update password if provided
            if (!empty($this->input->post('password_baru'))) {
                $data['password'] = password_hash($this->input->post('password_baru'), PASSWORD_BCRYPT);
            }

            $result = $this->Profile_model->update_user($user_id, $data);

            if ($result) {
                // Update session data
                $this->session->set_userdata('user_name', $data['nama_penghuni']);
                $this->session->set_flashdata('success', 'Profil berhasil diperbarui!');
            } else {
                $this->session->set_flashdata('error', 'Gagal memperbarui profil!');
            }

            redirect('user/profile');
        }
    }

    // Custom validation: Check if email already exists (exclude current user)
    public function check_email_exists($email)
    {
        $user_id = $this->session->userdata('user_id');
        $exists = $this->Profile_model->check_email_exists($email, $user_id);
        
        if ($exists) {
            $this->form_validation->set_message('check_email_exists', 'Email sudah digunakan oleh pengguna lain');
            return FALSE;
        }
        return TRUE;
    }

    // Custom validation: Check old password if user wants to change password
    public function check_old_password($password_lama)
    {
        // Only validate if user is trying to change password
        if (!empty($this->input->post('password_baru'))) {
            $user_id = $this->session->userdata('user_id');
            $user = $this->Profile_model->get_user_by_id($user_id);
            
            if (!password_verify($password_lama, $user->password)) {
                $this->form_validation->set_message('check_old_password', 'Password lama tidak sesuai');
                return FALSE;
            }
        }
        return TRUE;
    }

    // Method untuk mengajukan permintaan pindah kamar
    public function ajukan_pindah_kamar()
    {
        $user_id = $this->session->userdata('user_id');

        $this->form_validation->set_rules('alasan', 'Alasan Pindah Kamar', 'required|trim');

        if ($this->form_validation->run() == FALSE) {
            $this->session->set_flashdata('error', strip_tags(validation_errors()));
            redirect('user/profile');
        } else {
            $data = array(
                'id_penghuni' => $user_id,
                'kamar_sekarang' => $this->input->post('kamar_sekarang'),
                'alasan' => $this->input->post('alasan'),
                'status' => 'Menunggu',
                'tanggal_pengajuan' => date('Y-m-d H:i:s')
            );

            $result = $this->Profile_model->insert_permintaan_pindah($data);

            if ($result) {
                $this->session->set_flashdata('success', 'Permintaan pindah kamar berhasil diajukan!');
            } else {
                $this->session->set_flashdata('error', 'Gagal mengajukan permintaan!');
            }

            redirect('user/profile');
        }
    }
}