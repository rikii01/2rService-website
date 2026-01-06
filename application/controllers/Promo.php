<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Promo extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->database();
        $this->load->helper(['url', 'form']);
        $this->load->library('session');

        // Cek role hanya operator yang boleh akses
        if ($this->session->userdata('role') != 'operator') {
            redirect('dashboard');
        }
    }

    // Tampilkan form edit promo
    public function edit() {
        $promo = $this->db->get('promo')->row_array();

        $data['promo'] = $promo ?? ['judul' => '', 'deskripsi' => ''];

        $this->load->view('template/header');
        $this->load->view('promo/edit', $data); // 👈 Buat file views/promo/edit.php
        $this->load->view('template/footer');
    }

    // Update promo ke database
    public function update() {
        $judul = $this->input->post('judul', true);
        $deskripsi = $this->input->post('deskripsi', true);

        $cek = $this->db->get('promo')->num_rows();

        if ($cek > 0) {
            $this->db->update('promo', [
                'judul' => $judul,
                'deskripsi' => $deskripsi
            ]);
        } else {
            $this->db->insert('promo', [
                'judul' => $judul,
                'deskripsi' => $deskripsi
            ]);
        }

        $this->session->set_flashdata('success', 'Promo berhasil diperbarui.');
        redirect('promo/edit');
    }

public function edit_promo()
{
    if ($this->session->userdata('role') !== 'operator') {
        show_error('Hanya operator yang dapat mengakses halaman ini.', 403);
    }

    $data['title'] = 'Edit Promo';
    $data['promo'] = $this->db->get('promo')->row_array();

    $this->load->view('template/header', $data);
    $this->load->view('template/sidebar');
    $this->load->view('dashboardd/edit_promo', $data); // ⬅️ view form edit
    $this->load->view('template/footer');
}

public function simpan_promo()
{
    if ($this->session->userdata('role') !== 'operator') {
        show_error('Hanya operator yang dapat menyimpan promo.', 403);
    }

    $judul = $this->input->post('judul');
    $deskripsi = $this->input->post('deskripsi');

    // Jika sudah ada promo, update. Kalau belum, insert
    if ($this->db->count_all('promo') > 0) {
        $this->db->update('promo', [
            'judul' => $judul,
            'deskripsi' => $deskripsi
        ]);
    } else {
        $this->db->insert('promo', [
            'judul' => $judul,
            'deskripsi' => $deskripsi
        ]);
    }

    $this->session->set_flashdata('success', 'Promo berhasil disimpan!');
    redirect('dashboard');
}


}
