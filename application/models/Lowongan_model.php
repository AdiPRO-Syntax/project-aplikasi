<?php
class Lowongan_model extends CI_Model
{
    public function get_all()
    {
        return $this->db->get('tb_lowongan')->result();
    }

    public function insert($data)
    {
        return $this->db->insert('tb_lowongan', $data);
    }

    public function get_by_id($id)
    {
        return $this->db->get_where('tb_lowongan', ['id_lowongan' => $id])->row();
    }

    public function update($id, $data)
    {
        $this->db->where('id_lowongan', $id);
        return $this->db->update('tb_lowongan', $data);
    }

    public function delete($id)
    {
        $this->db->where('id_lowongan', $id);
        return $this->db->delete('tb_lowongan');
    }
}
