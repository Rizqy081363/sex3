<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Kos_model extends CI_Model
{
    private $table = 'kos';

    // 🔹 Ambil semua data kos beserta nama admin dan super_admin
    public function get_all()
    {
        $this->db->select('kos.*, admin.nama AS nama_admin, super_admin.nama AS nama_super_admin');
        $this->db->from($this->table);
        $this->db->join('admin', 'admin.id = kos.id_admin', 'left');
        $this->db->join('super_admin', 'super_admin.id_super_admin = kos.id_super_admin', 'left');
        return $this->db->get()->result();
    }

    // 🔹 Ambil satu data kos berdasarkan ID
    public function get($id)
    {
        return $this->db->get_where($this->table, ['id_kos' => $id])->row();
    }

    // 🔹 Tambah data kos baru dan kembalikan ID-nya
    public function insert($data)
    {
        $this->db->insert($this->table, $data);
        return $this->db->insert_id(); // ✅ Tambahan: biar bisa dihubungkan ke admin langsung setelah insert
    }

    // 🔹 Update data kos berdasarkan ID
    public function update($id, $data)
    {
        return $this->db->where('id_kos', $id)->update($this->table, $data);
    }

    // 🔹 Hapus data kos
    public function delete($id)
    {
        return $this->db->where('id_kos', $id)->delete($this->table);
    }

    // 🔹 Hitung total kos
    public function count_all()
    {
        return $this->db->count_all($this->table);
    }
}
