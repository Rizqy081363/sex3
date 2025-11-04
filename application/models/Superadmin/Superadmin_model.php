<?php
class Superadmin_model extends CI_Model {
    private $table = 'super_admin';

    public function get_by_email($email) {
        return $this->db->get_where($this->table, ['email' => $email])->row();
    }
}
