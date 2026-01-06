<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Dashboard extends CI_Controller {
    public function __construct() {
        parent::__construct();

        // Cek apakah sudah login
        if (!$this->session->userdata('logged_in')) {
            redirect('auth/login');
        }

        $this->load->database(); // ⬅️ Tambahan penting jika belum ada
    }

    public function index() {
        if (!$this->session->userdata('logged_in')) {
            redirect('auth/login');
            return;
        }

        $role = $this->session->userdata('role');
        $data['title'] = 'Dashboard';

        // ✅ Jika user, ambil promo
        if ($role === 'user') {
            $promo = $this->db->get('promo')->row_array();
            $data['judul_promo'] = $promo['judul'] ?? 'Promo Spesial!';
            $data['deskripsi_promo'] = $promo['deskripsi'] ?? 'Cek diskon dan penawaran menarik bulan ini!';
        }

        // Header dan Sidebar
        $this->load->view('template/header', $data);
        $this->load->view('template/sidebar');

        // Dashboard per role
        if ($role === 'user') {
            $this->load->view('dashboardd/user', $data);
        } elseif ($role === 'operator') {
            $this->load->view('dashboardd/operator', $data);
        } else {
            show_error('Role tidak dikenali atau belum diatur.', 403);
        }

        $this->load->view('template/footer');
    }
}
