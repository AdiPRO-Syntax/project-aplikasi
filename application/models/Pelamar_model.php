<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Pelamar_model extends CI_Model {

    public function get_all()
    {
        return $this->db->get('tb_pelamar')->result();
    }

    public function insert($data)
    {
        return $this->db->insert('tb_pelamar', $data);
    }
}
