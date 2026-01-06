<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Produk extends CI_Controller
{
public function __construct()
{
    parent::__construct();
    $this->load->model('Produk_model');
    $this->load->helper(['form', 'url']);
    $this->load->library('form_validation');
    $this->load->library('uuid');
    $this->load->helper('text');
    if (!$this->session->userdata('logged_in')) {
        redirect(base_url('auth'));
    }
}


  public function index()
  {
    $data['role'] = $this->session->userdata('role');
    $data['produk'] = $this->Produk_model->get_all();
    $this->load->view('Produk/list', $data);
  }

  public function delete($id)
  {
    if ($this->session->userdata('role') !== 'operator') {
      redirect(base_url('produk'));
    }
    $this->Produk_model->delete($id);
    redirect(base_url('produk'));
  }

public function detail($id)
{
  $produk = $this->Produk_model->get_by_id($id);
  if (!$produk) show_404();

  $data['produk'] = $produk;
  $this->load->view('produk/detail', $data); // dipanggil via AJAX
}



public function tambah()
{
  if ($this->session->userdata('role') !== 'operator') {
    redirect('produk');
  }

  if ($this->input->post()) {
    $id = $this->uuid->v4(); // Pastikan sudah load library UUID
    $nama = $this->input->post('nama');
    $deskripsi = $this->input->post('deskripsi');
    $harga = $this->input->post('harga');
    $stok = $this->input->post('stok');
    $ditampilkan = $this->input->post('ditampilkan') ? 1 : 0;

    // Upload foto
    $foto = null;
    if ($_FILES['foto']['name']) {
      $config['upload_path']   = './uploads/produk/';
      $config['allowed_types'] = 'jpg|jpeg|png|webp';
      $config['file_name']     = $id;
      $this->load->library('upload', $config);
      if ($this->upload->do_upload('foto')) {
        $foto = 'uploads/produk/' . $this->upload->data('file_name');
      }
    }

    // Simpan ke DB
    $this->db->insert('produk', [
      'id'          => $id,
      'nama'        => $nama,
      'deskripsi'   => $deskripsi,
      'harga'       => (int)$harga,
      'stok'        => (int)$stok,
      'foto'        => $foto,
      'ditampilkan' => $ditampilkan,
      'dibuat_pada' => date('Y-m-d H:i:s')
    ]);

    redirect('produk');
  }

  $this->load->view('produk/tambah');
}

public function simpan()
{
  // Pastikan hanya operator yang bisa simpan produk
  if ($this->session->userdata('role') !== 'operator') {
    redirect('produk');
  }

  // Validasi form
  $this->form_validation->set_rules('nama', 'Nama Produk', 'required');
  $this->form_validation->set_rules('deskripsi', 'Deskripsi', 'required');

  if ($this->form_validation->run() === FALSE) {
    $this->load->view('produk/tambah');
    return;
  }

  // Tangkap input
  $nama      = $this->input->post('nama');
  $deskripsi = $this->input->post('deskripsi');
  $harga = $this->input->post('harga');
  $stok = $this->input->post('stok');


  // Upload foto jika ada
  $config['upload_path']   = './uploads/produk/';
  $config['allowed_types'] = 'jpg|jpeg|png|webp';
  $config['max_size']      = 2048;
  $config['encrypt_name']  = TRUE;

  $this->load->library('upload', $config);

  $foto = null;
  if ($this->upload->do_upload('foto')) {
    $foto = 'uploads/produk/' . $this->upload->data('file_name');
  }

  // Simpan ke database
$this->db->insert('produk', [
  'id'         => $this->uuid->v4(),
  'nama'       => $nama,
  'deskripsi'  => $deskripsi,
  'harga'      => (int) $harga,
  'stok'       => (int) $stok,
  'foto'       => $foto,
  'ditampilkan' => 1,
  'dibuat_pada' => date('Y-m-d H:i:s')
]);

  // Redirect ke list produk
  redirect('produk');
}

public function edit($id)
{
  if ($this->session->userdata('role') !== 'operator') {
    redirect('produk');
  }

  $data['produk'] = $this->Produk_model->get_by_id($id);

  if (!$data['produk']) {
    show_404();
  }

  $this->load->view('produk/edit', $data);
}

public function update($id)
{
  if ($this->session->userdata('role') !== 'operator') {
    redirect('produk');
  }

  $this->load->library('form_validation');
  $this->form_validation->set_rules('nama', 'Nama Produk', 'required');
  $this->form_validation->set_rules('deskripsi', 'Deskripsi', 'required');
  $this->form_validation->set_rules('harga', 'Harga', 'required|numeric');
  $this->form_validation->set_rules('stok', 'Stok', 'required|numeric');

  if ($this->form_validation->run() === FALSE) {
    $data['produk'] = $this->Produk_model->get_by_id($id);
    $this->load->view('produk/edit', $data);
    return;
  }

  $data = [
    'nama'       => $this->input->post('nama'),
    'deskripsi'  => $this->input->post('deskripsi'),
    'harga'      => $this->input->post('harga'),
    'stok'       => $this->input->post('stok'),
    'diperbarui_pada' => date('Y-m-d H:i:s')
  ];

  // Foto baru jika diupload
  if (!empty($_FILES['foto']['name'])) {
    $config['upload_path']   = './uploads/produk/';
    $config['allowed_types'] = 'jpg|jpeg|png|webp';
    $config['max_size']      = 2048;
    $config['encrypt_name']  = TRUE;

    $this->load->library('upload', $config);

    if ($this->upload->do_upload('foto')) {
      $file = $this->upload->data();
      $data['foto'] = 'uploads/produk/' . $file['file_name'];

      // Hapus foto lama
      $old = $this->Produk_model->get_by_id($id);
      if ($old && $old->foto && file_exists(FCPATH . $old->foto)) {
        unlink(FCPATH . $old->foto);
      }
    }
  }

  $this->db->where('id', $id)->update('produk', $data);
  redirect('produk');
}





}
