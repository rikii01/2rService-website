<?php
class Produk_model extends CI_Model
{
  public function get_all()
  {
    return $this->db->get_where('produk', ['ditampilkan' => 1])->result();
  }

  public function get_by_id($id)
  {
    return $this->db->get_where('produk', ['id' => $id])->row();
  }

  public function delete($id)
  {
    return $this->db->delete('produk', ['id' => $id]);
  }
}
