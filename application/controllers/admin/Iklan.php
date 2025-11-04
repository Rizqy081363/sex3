<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Iklan extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        
        // Cek session login (PENTING!)
        if (!$this->session->userdata('admin_logged_in')) {
            redirect('admin/login');
        }
        
        $this->load->model('admin/Iklan_model');
        $this->load->helper(['form', 'url']);
        $this->load->library(['upload', 'session']);
    }

    public function index()
    {
        $data['title'] = 'Manajemen Iklan';
        $data['iklan'] = $this->Iklan_model->get_all();
        
        // Debug: cek apakah data ada
        // echo '<pre>'; print_r($data['iklan']); die();
        
        $this->load->view('admin/iklan/index', $data);
    }

    public function tambah()
    {
        if ($this->input->post()) {
            // Konfigurasi upload dengan path yang benar
            $config['upload_path'] = FCPATH . 'asset/iklan/'; // Gunakan FCPATH
            $config['allowed_types'] = 'jpg|jpeg|png|gif';
            $config['max_size'] = 2048; // 2MB
            $config['encrypt_name'] = TRUE;
            
            // Pastikan folder ada dan writable
            if (!is_dir($config['upload_path'])) {
                mkdir($config['upload_path'], 0777, TRUE);
            }
            
            $this->upload->initialize($config);

            if ($this->upload->do_upload('gambar')) {
                $upload_data = $this->upload->data();
                
                $data = [
                    'judul' => $this->input->post('judul'),
                    'deskripsi' => $this->input->post('deskripsi'),
                    'gambar' => $upload_data['file_name'],
                    'link' => $this->input->post('link'),
                    'urutan' => $this->input->post('urutan'),
                    'status' => $this->input->post('status'),
                ];
                
                if ($this->Iklan_model->insert($data)) {
                    $this->session->set_flashdata('success', 'Iklan berhasil ditambahkan!');
                    redirect('admin/iklan');
                } else {
                    $this->session->set_flashdata('error', 'Gagal menyimpan data ke database!');
                }
            } else {
                $data['error'] = $this->upload->display_errors();
                $this->session->set_flashdata('error', $this->upload->display_errors());
            }
        }

        $data['title'] = 'Tambah Iklan';
        $this->load->view('admin/iklan/tambah', $data);
    }

    public function edit($id)
    {
        $data['iklan'] = $this->Iklan_model->get_by_id($id);
        
        if (!$data['iklan']) {
            show_404();
        }

        if ($this->input->post()) {
            $update_data = [
                'judul' => $this->input->post('judul'),
                'deskripsi' => $this->input->post('deskripsi'),
                'link' => $this->input->post('link'),
                'urutan' => $this->input->post('urutan'),
                'status' => $this->input->post('status'),
            ];

            // Upload gambar baru jika ada
            if (!empty($_FILES['gambar']['name'])) {
                $config['upload_path'] = FCPATH . 'asset/iklan/';
                $config['allowed_types'] = 'jpg|jpeg|png|gif';
                $config['max_size'] = 2048;
                $config['encrypt_name'] = TRUE;
                
                $this->upload->initialize($config);

                if ($this->upload->do_upload('gambar')) {
                    $upload_data = $this->upload->data();
                    
                    // Hapus gambar lama jika ada
                    if (!empty($data['iklan']->gambar)) {
                        $old_file = FCPATH . 'asset/iklan/' . $data['iklan']->gambar;
                        if (file_exists($old_file)) {
                            unlink($old_file);
                        }
                    }
                    
                    $update_data['gambar'] = $upload_data['file_name'];
                } else {
                    $this->session->set_flashdata('error', $this->upload->display_errors());
                }
            }

            if ($this->Iklan_model->update($id, $update_data)) {
                $this->session->set_flashdata('success', 'Iklan berhasil diupdate!');
            } else {
                $this->session->set_flashdata('error', 'Gagal mengupdate data!');
            }
            
            redirect('admin/iklan');
        }

        $data['title'] = 'Edit Iklan';
        $this->load->view('admin/iklan/edit', $data);
    }

    public function hapus($id)
    {
        // Ambil data iklan untuk hapus file gambar
        $iklan = $this->Iklan_model->get_by_id($id);
        
        if ($iklan) {
            // Hapus file gambar jika ada
            if (!empty($iklan->gambar)) {
                $file_path = FCPATH . 'asset/iklan/' . $iklan->gambar;
                if (file_exists($file_path)) {
                    unlink($file_path);
                }
            }
            
            // Hapus data dari database
            if ($this->Iklan_model->delete($id)) {
                $this->session->set_flashdata('success', 'Iklan berhasil dihapus!');
            } else {
                $this->session->set_flashdata('error', 'Gagal menghapus iklan!');
            }
        }
        
        redirect('admin/iklan');
    }
    
    // Method untuk debugging
    public function test_upload()
    {
        $upload_path = FCPATH . 'asset/iklan/';
        echo "Upload path: " . $upload_path . "<br>";
        echo "Folder exists: " . (is_dir($upload_path) ? 'YES' : 'NO') . "<br>";
        echo "Folder writable: " . (is_writable($upload_path) ? 'YES' : 'NO') . "<br>";
        echo "FCPATH: " . FCPATH . "<br>";
        
        if (is_dir($upload_path)) {
            echo "<br>Files in folder:<br>";
            $files = scandir($upload_path);
            print_r($files);
        }
    }
}