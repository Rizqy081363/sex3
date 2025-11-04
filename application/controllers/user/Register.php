<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Register extends CI_Controller
{

    public function __construct()
    {
        parent::__construct();
        $this->load->model('user/Penghuni_model');
        $this->load->model('user/User_model'); // 🔥 Tambah model untuk ambil daftar kos
        $this->load->helper('url');
        $this->load->library('session');
    }

    /**
     * Tampilkan halaman registrasi
     */
    public function index()
    {
        $data['error'] = $this->session->flashdata('error');
        $data['list_kos'] = $this->User_model->get_all_kos(); // 🔥 Ambil data kos
        $this->load->view('user/register', $data);
    }

    /**
     * Check kamar availability (AJAX endpoint)
     * Return JSON if kamar is available or not
     */
    public function check_kamar()
    {
        header('Content-Type: application/json');

        $kamar = $this->input->post('kamar', true);

        if (empty($kamar)) {
            echo json_encode([
                'available' => false,
                'message' => 'Nomor kamar tidak boleh kosong'
            ]);
            return;
        }

        // Check if kamar exists in database
        $exists = $this->Penghuni_model->kamar_exists($kamar);

        echo json_encode([
            'available' => !$exists,
            'kamar' => $kamar,
            'message' => $exists ? 'Kamar sudah terisi' : 'Kamar tersedia'
        ]);
    }

    /**
     * Get available kamar (AJAX endpoint)
     * Return JSON list of kamar yang belum terisi
     */
    public function get_available_kamar()
    {
        header('Content-Type: application/json');

        // Ambil semua kamar yang sudah terisi dari database
        $occupied_kamar = $this->Penghuni_model->get_occupied_kamar();

        // Define semua kamar yang tersedia di kos (sesuaikan dengan kos Anda)
        $all_kamar = $this->generate_all_kamar();

        // Filter kamar yang masih kosong
        $available_kamar = array_diff($all_kamar, $occupied_kamar);
        sort($available_kamar);

        echo json_encode([
            'success' => true,
            'kamar' => array_values($available_kamar)
        ]);
    }

    /**
     * Generate semua nomor kamar yang ada
     */
    private function generate_all_kamar()
    {
        $kamar_list = [];
        $lantai = ['A', 'B', 'C'];
        $jumlah_per_lantai = 10;

        foreach ($lantai as $floor) {
            for ($i = 1; $i <= $jumlah_per_lantai; $i++) {
                $kamar_list[] = $floor . '-' . str_pad($i, 2, '0', STR_PAD_LEFT);
            }
        }
        return $kamar_list;
    }

    /**
     * Process registrasi penghuni baru
     */
    public function process()
    {
        $nama_penghuni = $this->input->post('nama_penghuni', true);
        $email = $this->input->post('email', true);
        $password = $this->input->post('password', true);
        $no_hp = $this->input->post('no_hp', true);
        $kamar = $this->input->post('kamar', true);
        $alamat = $this->input->post('alamat', true);
        $id_kos = $this->input->post('id_kos', true); // 🔥 Tambahan ambil id kos

        if (empty($nama_penghuni) || empty($email) || empty($password) || empty($kamar) || empty($id_kos)) {
            $this->session->set_flashdata('error', 'Nama, Email, Password, Kos, dan Kamar harus diisi!');
            redirect('user/register');
            return;
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $this->session->set_flashdata('error', 'Format email tidak valid!');
            redirect('user/register');
            return;
        }

        if ($this->Penghuni_model->email_exists($email)) {
            $this->session->set_flashdata('error', 'Email sudah terdaftar!');
            redirect('user/register');
            return;
        }

        if ($this->Penghuni_model->kamar_exists($kamar)) {
            $this->session->set_flashdata('error', 'Kamar ' . $kamar . ' sudah terisi!');
            redirect('user/register');
            return;
        }

        $hashed_password = password_hash($password, PASSWORD_BCRYPT);

        $data = [
            'nama_penghuni' => $nama_penghuni,
            'email' => $email,
            'password' => $hashed_password,
            'no_hp' => $no_hp,
            'kamar' => $kamar,
            'alamat' => $alamat,
            'id_kos' => $id_kos, // 🔥 Simpan id kos ke database
            'created_at' => date('Y-m-d H:i:s')
        ];

        $insert_id = $this->Penghuni_model->insert_penghuni($data);

        if ($insert_id) {
            $this->session->set_flashdata('success', 'Registrasi berhasil! Silakan login.');
            redirect('user/login');
        } else {
            $this->session->set_flashdata('error', 'Registrasi gagal! Silakan coba lagi.');
            redirect('user/register');
        }
    }
    /**
     * Ambil daftar kamar tersedia berdasarkan id_kos (AJAX)
     */
    public function check_kamar_per_kos()
    {
        header('Content-Type: application/json');
        $id_kos = $this->input->post('id_kos', true);
        $kamar = $this->input->post('kamar', true);

        if (empty($id_kos) || empty($kamar)) {
            echo json_encode(['available' => false, 'message' => 'Kos dan kamar harus dipilih']);
            return;
        }

        // Ambil jumlah kamar dari kos
        $kos = $this->db->get_where('kos', ['id_kos' => $id_kos])->row();
        if (!$kos) {
            echo json_encode(['available' => false, 'message' => 'Kos tidak ditemukan']);
            return;
        }

        // Validasi kamar tidak melebihi jumlah kamar kos
        $jumlah_kamar = (int)$kos->jumlah_kamar;
        $nomor_kamar = (int)filter_var($kamar, FILTER_SANITIZE_NUMBER_INT);

        if ($nomor_kamar < 1 || $nomor_kamar > $jumlah_kamar) {
            echo json_encode(['available' => false, 'message' => 'Nomor kamar tidak tersedia di kos ini']);
            return;
        }

        // Cek apakah kamar sudah ditempati
        $exists = $this->db->get_where('penghuni', [
            'id_kos' => $id_kos,
            'kamar' => $kamar
        ])->num_rows() > 0;

        echo json_encode([
            'available' => !$exists,
            'message' => $exists ? 'Kamar sudah terisi' : 'Kamar tersedia'
        ]);
    }
}
