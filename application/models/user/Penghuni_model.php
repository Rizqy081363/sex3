<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Penghuni_model extends CI_Model {

    private $table = 'penghuni';

    public function __construct() {
        parent::__construct();
    }

    /**
     * Insert penghuni baru
     */
    public function insert_penghuni($data) {
        $this->db->insert($this->table, $data);
        return $this->db->insert_id();
    }

    /**
     * Cek apakah email sudah terdaftar
     */
    public function email_exists($email) {
        $this->db->where('email', $email);
        $query = $this->db->get($this->table);
        return $query->num_rows() > 0;
    }

    /**
     * Cek apakah kamar sudah terisi
     */
    public function kamar_exists($kamar) {
        $this->db->where('kamar', $kamar);
        $query = $this->db->get($this->table);
        return $query->num_rows() > 0;
    }

    /**
     * Get semua kamar yang sudah terisi
     * Return array of kamar numbers
     */
    public function get_occupied_kamar() {
        $this->db->select('kamar');
        $this->db->where('kamar IS NOT NULL');
        $this->db->where('kamar !=', '');
        $query = $this->db->get($this->table);
        
        $occupied = [];
        foreach ($query->result() as $row) {
            $occupied[] = $row->kamar;
        }
        
        return $occupied;
    }

    /**
     * Get penghuni by email (untuk login)
     */
    public function get_by_email($email) {
        $this->db->where('email', $email);
        $query = $this->db->get($this->table);
        return $query->row();
    }

    /**
     * Get penghuni by ID
     */
    public function get_by_id($id) {
        $this->db->where('id_penghuni', $id);
        $query = $this->db->get($this->table);
        return $query->row();
    }

    /**
     * Get all penghuni
     */
    public function get_all() {
        $this->db->order_by('created_at', 'DESC');
        $query = $this->db->get($this->table);
        return $query->result();
    }

    /**
     * Update penghuni data
     */
    public function update_penghuni($id, $data) {
        $this->db->where('id_penghuni', $id);
        return $this->db->update($this->table, $data);
    }

    /**
     * Delete penghuni
     */
    public function delete_penghuni($id) {
        $this->db->where('id_penghuni', $id);
        return $this->db->delete($this->table);
    }

    /**
     * Count total penghuni
     */
    public function count_all() {
        return $this->db->count_all($this->table);
    }

    /**
     * Get penghuni by kamar
     */
    public function get_by_kamar($kamar) {
        $this->db->where('kamar', $kamar);
        $query = $this->db->get($this->table);
        return $query->row();
    }

    /**
     * Search penghuni by name or kamar
     */
    public function search($keyword) {
        $this->db->like('nama_penghuni', $keyword);
        $this->db->or_like('kamar', $keyword);
        $this->db->or_like('email', $keyword);
        $query = $this->db->get($this->table);
        return $query->result();
    }

    /**
     * Get penghuni with pagination
     */
    public function get_paginated($limit, $offset) {
        $this->db->limit($limit, $offset);
        $this->db->order_by('created_at', 'DESC');
        $query = $this->db->get($this->table);
        return $query->result();
    }
}