<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Api extends CI_Controller {
    public function __construct() {
        parent::__construct();
        $this->load->database();
        date_default_timezone_set('Asia/Jakarta');
    }

    public function antrian_status() {
        $today = date('Y-m-d');

        // 💡 Gunakan LIKE untuk filter hari ini
        $this->db->like('dibuat_pada', $today);
        $menunggu = $this->db->where('status', 'menunggu')->count_all_results('antrian');

        $this->db->like('dibuat_pada', $today);
        $proses = $this->db->where('status', 'proses')->count_all_results('antrian');

        $this->db->like('dibuat_pada', $today);
        $selesai = $this->db->where('status', 'selesai')->count_all_results('antrian');

        $data = [
            'menunggu' => $menunggu,
            'proses'   => $proses,
            'selesai'  => $selesai,
            'total'    => $menunggu + $proses + $selesai
        ];

        echo json_encode($data);
    }
}
