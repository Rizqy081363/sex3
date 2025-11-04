<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Laporan extends CI_Controller
{

    public function __construct()
    {
        parent::__construct();
        $this->load->model('admin/Laporan_model');
        $this->load->library('session');
        $this->load->helper('url');

        // Pastikan admin login
        if (!$this->session->userdata('admin_logged_in')) {
            redirect('admin/login');
        }
    }

    // Tampilkan semua laporan
    public function index()
    {
        $data['title'] = 'Data Laporan - SistemKOS';

        // 🔥 Tambahan: filter laporan berdasarkan id_kos admin yang login
        $id_kos = $this->session->userdata('id_kos');
        if ($id_kos) {
            $data['laporan'] = $this->Laporan_model->get_by_kos($id_kos);
        } else {
            $data['laporan'] = $this->Laporan_model->get_all();
        }

        $this->load->view('admin/laporan/index', $data);
    }

    // Detail laporan
    public function detail($id)
    {
        $data['laporan'] = $this->Laporan_model->get_by_id($id);
        if (!$data['laporan']) {
            show_404();
        }

        // 🔥 Cek apakah laporan ini milik kos admin
        $id_kos = $this->session->userdata('id_kos');
        if ($id_kos && $data['laporan']->id_kos != $id_kos) {
            show_error('Anda tidak memiliki akses ke laporan ini.', 403);
        }

        $data['title'] = 'Detail Laporan - ' . $data['laporan']->judul;
        $this->load->view('admin/laporan/detail', $data);
    }

    // Tambah laporan baru
    public function tambah()
    {
        if ($this->input->post()) {
            $data = [
                'id_penghuni' => $this->input->post('id_penghuni'),
                'judul' => $this->input->post('judul'),
                'deskripsi' => $this->input->post('deskripsi'),
                'status' => $this->input->post('status')
            ];

            // 🔥 Tambahan otomatis id_kos berdasarkan admin login
            $id_kos = $this->session->userdata('id_kos');
            if ($id_kos) {
                $data['id_kos'] = $id_kos;
            }

            // Upload gambar jika ada
            if (!empty($_FILES['gambar']['name'])) {
                $upload_result = $this->_upload_gambar();
                if ($upload_result['status']) {
                    $data['gambar'] = $upload_result['file_name'];
                } else {
                    $this->session->set_flashdata('error', $upload_result['message']);
                    redirect('admin/laporan/tambah');
                }
            }

            if ($this->Laporan_model->insert($data)) {
                $this->session->set_flashdata('success', 'Laporan berhasil ditambahkan.');
                redirect('admin/laporan');
            } else {
                $this->session->set_flashdata('error', 'Gagal menambahkan laporan.');
                redirect('admin/laporan/tambah');
            }
        }

        $data['title'] = 'Tambah Laporan - SistemKOS';
        $this->load->view('admin/laporan/tambah', $data);
    }

    // Edit laporan
    public function edit($id)
    {
        $id_kos = $this->session->userdata('id_kos'); // ambil dari session admin yang login
        $laporan = $this->Laporan_model->get_by_id($id);

        if (!$laporan || ($id_kos && $laporan->id_kos != $id_kos)) {
            show_error('Anda tidak memiliki akses ke laporan ini.', 403);
        }

        $data['laporan'] = $laporan;

        if ($this->input->post()) {
            $update_data = [
                'id_penghuni' => $this->input->post('id_penghuni'),
                'judul' => $this->input->post('judul'),
                'deskripsi' => $this->input->post('deskripsi'),
                'status' => $this->input->post('status')
            ];

            // Upload gambar baru jika ada
            if (!empty($_FILES['gambar']['name'])) {
                // Hapus gambar lama jika ada
                if (!empty($laporan->gambar) && file_exists('./asset/laporan/' . $laporan->gambar)) {
                    unlink('./asset/laporan/' . $laporan->gambar);
                }

                $upload_result = $this->_upload_gambar();
                if ($upload_result['status']) {
                    $update_data['gambar'] = $upload_result['file_name'];
                } else {
                    $this->session->set_flashdata('error', $upload_result['message']);
                    redirect('admin/laporan/edit/' . $id);
                }
            }

            if ($this->Laporan_model->update($id, $update_data)) {
                $this->session->set_flashdata('success', 'Laporan berhasil diperbarui.');
                redirect('admin/laporan');
            } else {
                $this->session->set_flashdata('error', 'Gagal memperbarui laporan.');
                redirect('admin/laporan/edit/' . $id);
            }
        }

        $data['title'] = 'Edit Laporan - SistemKOS';
        $this->load->view('admin/laporan/edit', $data);
    }

    // Ubah status laporan
    public function ubah_status($id)
    {
        $status = $this->input->post('status');

        // 🔥 Pastikan laporan milik kos admin
        $id_kos = $this->session->userdata('id_kos');
        $laporan = $this->Laporan_model->get_by_id($id);
        if ($id_kos && $laporan->id_kos != $id_kos) {
            show_error('Anda tidak memiliki akses mengubah status laporan ini.', 403);
        }

        if ($this->Laporan_model->update_status($id, $status)) {
            $this->session->set_flashdata('success', 'Status laporan berhasil diperbarui.');
        } else {
            $this->session->set_flashdata('error', 'Gagal memperbarui status laporan.');
        }
        redirect('admin/laporan');
    }

    // Hapus laporan
    public function hapus($id)
    {
        // 🔥 Pastikan laporan milik kos admin
        $id_kos = $this->session->userdata('id_kos');
        $laporan = $this->Laporan_model->get_by_id($id);
        if ($id_kos && $laporan->id_kos != $id_kos) {
            show_error('Anda tidak memiliki akses menghapus laporan ini.', 403);
        }

        if ($laporan && !empty($laporan->gambar)) {
            $file_path = './asset/laporan/' . $laporan->gambar;
            if (file_exists($file_path)) {
                unlink($file_path);
            }
        }

        $this->Laporan_model->delete($id);
        $this->session->set_flashdata('success', 'Laporan berhasil dihapus.');
        redirect('admin/laporan');
    }

    // Hapus gambar saja
    public function hapus_gambar($id)
    {
        $laporan = $this->Laporan_model->get_by_id($id);

        if ($laporan && !empty($laporan->gambar)) {
            $file_path = './asset/laporan/' . $laporan->gambar;
            if (file_exists($file_path)) {
                unlink($file_path);
            }

            $this->Laporan_model->update($id, ['gambar' => NULL]);
            $this->session->set_flashdata('success', 'Gambar berhasil dihapus.');
        } else {
            $this->session->set_flashdata('error', 'Gambar tidak ditemukan.');
        }

        redirect('admin/laporan/edit/' . $id);
    }

    // Export Excel
    public function export()
    {
        $id_kos = $this->session->userdata('id_kos');
        $data_laporan = $this->Laporan_model->get_laporan_1_bulan_terakhir($id_kos);

        $filename = 'Laporan_1_Bulan_Terakhir_' . date('Ymd_His') . '.xls';
        header("Content-Type: application/vnd.ms-excel");
        header("Content-Disposition: attachment; filename=\"$filename\"");
        header("Pragma: no-cache");
        header("Expires: 0");
?>
        <!DOCTYPE html>
        <html>
        <head>
            <meta charset="UTF-8">
            <style>
                table { border-collapse: collapse; width: 100%; }
                th { background-color: #4CAF50; color: white; font-weight: bold; padding: 8px; text-align: left; border: 1px solid #ddd; }
                td { padding: 8px; text-align: left; border: 1px solid #ddd; }
                tr:nth-child(even) { background-color: #f2f2f2; }
            </style>
        </head>
        <body>
            <table>
                <thead>
                    <tr>
                        <th>ID Laporan</th>
                        <th>ID Penghuni</th>
                        <th>Nama Penghuni</th>
                        <th>Judul</th>
                        <th>Deskripsi</th>
                        <th>Gambar</th>
                        <th>Status</th>
                        <th>Tanggal Laporan</th>
                        <th>Tanggal Selesai</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($data_laporan as $data): ?>
                        <tr>
                            <td><?= $data['id_laporan'] ?></td>
                            <td><?= $data['id_penghuni'] ?></td>
                            <td><?= $data['nama_penghuni'] ?></td>
                            <td><?= $data['judul'] ?></td>
                            <td><?= $data['deskripsi'] ?></td>
                            <td><?= $data['gambar'] ?: '-' ?></td>
                            <td><?= $data['status'] ?></td>
                            <td><?= $data['tanggal_laporan'] ?></td>
                            <td><?= $data['tanggal_selesai'] ?: '-' ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </body>
        </html>
<?php
        exit;
    }

    // Private function untuk upload gambar
    private function _upload_gambar()
    {
        if (!is_dir('./asset/laporan')) {
            mkdir('./asset/laporan', 0755, true);
        }

        $config['upload_path']   = './asset/laporan/';
        $config['allowed_types'] = 'jpg|jpeg|png|gif';
        $config['max_size']      = 2048;
        $config['encrypt_name']  = TRUE;

        $this->load->library('upload', $config);

        if ($this->upload->do_upload('gambar')) {
            return [
                'status' => true,
                'file_name' => $this->upload->data('file_name')
            ];
        } else {
            return [
                'status' => false,
                'message' => $this->upload->display_errors()
            ];
        }
    }
}
