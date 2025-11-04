<?php
defined('BASEPATH') OR exit('No direct script access allowed');
class Iklan_model extends CI_Model {
    
    public function get_all()
    {
        $this->db->order_by('urutan', 'ASC');
        return $this->db->get('iklan')->result();
    }
    
    public function get_by_id($id)
    {
        return $this->db->get_where('iklan', ['id_iklan' => $id])->row();
    }
    
    public function insert($data)
    {
        return $this->db->insert('iklan', $data);
    }
    
    public function update($id, $data)
    {
        $this->db->where('id_iklan', $id);
        return $this->db->update('iklan', $data);
    }
    
    public function delete($id)
    {
        $this->db->where('id_iklan', $id);
        return $this->db->delete('iklan');
    }
}