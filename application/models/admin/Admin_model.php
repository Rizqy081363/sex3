<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Admin_model extends CI_Model {
    protected $table = 'admin';

    public function __construct() {
        parent::__construct();
    }

    // ✅ Ambil admin berdasarkan email (untuk login)
    public function get_by_email($email) {
        return $this->db->get_where($this->table, ['email' => $email])->row();
    }

    // ✅ Tambah admin baru
    public function insert_admin($data) {
        $this->db->insert($this->table, $data);
        return $this->db->insert_id();
    }

    // ✅ Alias biar kompatibel dengan controller yang pakai insert()
    public function insert($data) {
        return $this->insert_admin($data);
    }

    // ✅ Ambil semua data admin
    public function get_all() {
        return $this->db->get($this->table)->result();
    }

    // ✅ Ambil 1 admin berdasarkan ID
    public function get($id) {
        return $this->db->get_where($this->table, ['id' => $id])->row();
    }

    // ✅ Update data admin
    public function update($id, $data) {
        return $this->db->where('id', $id)->update($this->table, $data);
    }

    // ✅ Hapus admin
    public function delete($id) {
        return $this->db->where('id', $id)->delete($this->table);
    }

    // ✅ Hitung total admin (untuk dashboard)
    public function count_all() {
        return $this->db->count_all($this->table);
    }
}
