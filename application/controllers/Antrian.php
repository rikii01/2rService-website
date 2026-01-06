<?php
defined('BASEPATH') OR exit('No direct script access allowed');
date_default_timezone_set('Asia/Jakarta');

class Antrian extends CI_Controller {

  public function __construct()
  {
    parent::__construct();
    $this->load->database();
    $this->load->helper(['url', 'date']);
    $this->load->library('session');
    $this->load->library(['session', 'uuid']);
  }

public function index()
{
  if (!$this->session->userdata('user_uuid')) {
    redirect('auth/login');
    return;
  }

  $role = $this->session->userdata('role');

  // Ambil semua antrian sebelum hari ini
  $this->db->from('antrian');
  $this->db->where('DATE(dibuat_pada) <', date('Y-m-d'));
  $antrian_lama = $this->db->get()->result_array();

  foreach ($antrian_lama as $a) {
    if (!empty($a['status']) && strtolower(trim($a['status'])) === 'selesai') {

      // Ambil pengguna berdasarkan UUID untuk mendapatkan ID yang sesuai dengan foreign key
      $pengguna = null;
      if (!empty($a['id_pengguna'])) {
        $pengguna = $this->db->get_where('pengguna', ['uuid' => $a['id_pengguna']])->row();
      }

      $insert = [
        'id_pengguna' => $pengguna ? $pengguna->id : null,
        'layanan'     => $a['jenis_layanan'],
        'tanggal'     => $a['dibuat_pada'],
        'status'      => 'selesai',
        'catatan'     => 'Antrian yang telah selesai'
      ];

      $this->db->insert('riwayat_servis', $insert);

      log_message('debug', '✅ Dipindah ke riwayat_servis: ' . $a['id']);
    } else {
      log_message('debug', '⛔ Dilewati (status bukan selesai): ' . $a['id']);
    }
  }

  // Baru hapus semua antrian yang dibuat sebelum hari ini
  $this->db->where('DATE(dibuat_pada) <', date('Y-m-d'));
  $this->db->delete('antrian');

  // Ambil antrian hari ini untuk ditampilkan
  $this->db->select('a.*, p.nama');
  $this->db->from('antrian a');
  $this->db->join('pengguna p', 'p.uuid = a.id_pengguna', 'left');
  $this->db->where('a.dibuat_pada >=', date('Y-m-d 00:00:00'));
  $this->db->where('a.dibuat_pada <=', date('Y-m-d 23:59:59'));
  $antrian = $this->db->get()->result();

  $data = ['antrian' => $antrian];

  if ($role === 'operator') {
    $this->load->view('antrian/operator_list', $data);
  } else {
    $this->load->view('antrian/user_list', $data);
  }
}



public function ubah_status($id)
{
  if ($this->session->userdata('role') != 'operator') {
    redirect('dashboard');
    return;
  }

  $status = $this->input->post('status');
  $allowed = ['menunggu', 'proses', 'selesai'];

  if (in_array($status, $allowed)) {
    $this->db->where('id', $id)->update('antrian', ['status' => $status]);
  }

  redirect('antrian');
}

public function daftar()
{
  if ($this->session->userdata('role') != 'user') {
    redirect('dashboard');
    return;
  }

  $id_pengguna = $this->session->userdata('user_uuid');
  $nama_user   = $this->session->userdata('username'); // untuk isi notif
  $jenis_layanan = $this->input->post('jenis_layanan');
  $today = date('Y-m-d');

  // ✅ Hitung nomor antrian hari ini
  $this->db->like('dibuat_pada', $today);
  $jumlah = $this->db->count_all_results('antrian');
  $nomor = str_pad($jumlah + 1, 3, '0', STR_PAD_LEFT);

  $id = $this->uuid->v4();

  $this->load->library('ciqrcode');

  $qr_file = 'assets/qr/' . $id . '.png';

  $params['data'] = base_url('antrian/detail/' . $id);
  $params['level'] = 'H';
  $params['size'] = 5;
  $params['savename'] = FCPATH . $qr_file;
  $this->ciqrcode->generate($params);

  // 🔽 Simpan ke tabel antrian
  $this->db->insert('antrian', [
    'id'             => $id,
    'id_pengguna'    => $id_pengguna,
    'jenis_layanan'  => $jenis_layanan,
    'nomor_antrian'  => $nomor,
    'status'         => 'menunggu',
    'qr_kode'        => $qr_file,
    'dibuat_pada'    => date('Y-m-d H:i:s')
  ]);

  // ✅ Insert notifikasi untuk operator
  $this->db->insert('notifikasi', [
    'role'      => 'operator',
    'pesan'     => "<strong>{$nama_user}</strong> mendaftar antrian baru untuk layanan <em>{$jenis_layanan}</em>",
    'status'    => 'baru',
    'dibuat_pada' => date('Y-m-d H:i:s')
  ]);

  redirect('antrian');
}



public function form()
{
  if ($this->session->userdata('role') !== 'operator') {
    redirect('dashboard');
    return;
  }

  $this->load->view('antrian/operator_form');
}

public function admin_tambah()
{
  if ($this->session->userdata('role') !== 'operator') {
    redirect('dashboard');
    return;
  }

  $id = $this->uuid->v4();
  $nama = $this->input->post('nama', true);
  $jenis_layanan = $this->input->post('jenis_layanan');
  $today = date('Y-m-d');

  // Hitung jumlah antrian hari ini
  $this->db->like('dibuat_pada', $today);
  $jumlah = $this->db->count_all_results('antrian');
  $nomor = str_pad($jumlah + 1, 3, '0', STR_PAD_LEFT);

  $this->db->insert('antrian', [
    'id' => $id,
    'jenis_layanan' => $jenis_layanan,
    'nomor_antrian' => $nomor,
    'status' => 'menunggu',
    'dibuat_pada' => date('Y-m-d H:i:s'),
    'qr_kode' => null,
    'id_pengguna' => null,
    'nama_manual' => $nama // 👉 kamu tambahkan kolom ini di DB ya
  ]);

  redirect('antrian');
}

public function hapus($id)
{
  if ($this->session->userdata('role') !== 'operator') {
    redirect('dashboard');
    return;
  }

  $this->db->delete('antrian', ['id' => $id]);
  redirect('antrian');
}

public function generate_qr($id)
{
  if (!$this->session->userdata('user_uuid')) {
    show_error('Harus login!', 401);
    return;
  }

  $user_uuid = $this->session->userdata('user_uuid');
  $antrian = $this->db->get_where('antrian', ['id' => $id])->row();

  if (!$antrian) {
    show_error('Data tidak ditemukan.', 404);
    return;
  }

  if ($antrian->id_pengguna !== $user_uuid) {
    show_error('Tidak diizinkan mengakses QR ini', 403);
    return;
  }

  $this->load->library('ciqrcode');

  $qr_file = 'assets/qr/' . $antrian->id . '.png';
  $params = [
    'data' => base_url('antrian/detail/' . $antrian->id),
    'level' => 'H',
    'size' => 5,
    'savename' => FCPATH . $qr_file
  ];

  if ($this->ciqrcode->generate($params)) {
    $this->db->where('id', $id)->update('antrian', ['qr_kode' => $qr_file]);
    redirect('antrian');
  } else {
    show_error('Gagal generate QR code');
  }
}

public function detail($id)
{
  if ($this->session->userdata('role') !== 'operator') {
    show_error('Hanya operator yang bisa mengakses halaman ini', 403);
    return;
  }

  $this->db->select('a.*, p.nama');
  $this->db->from('antrian a');
  $this->db->join('pengguna p', 'p.uuid = a.id_pengguna', 'left');
  $this->db->where('a.id', $id);
  $antrian = $this->db->get()->row();

  if (!$antrian) {
    show_404();
  }

  $data = ['antrian' => $antrian];
  $this->load->view('antrian/detail_operator', $data); // ✅ Buat view ini nanti
}

}
