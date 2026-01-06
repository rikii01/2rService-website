    <?php
    defined('BASEPATH') OR exit('No direct script access allowed');

    class Riwayat_operator extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->library('session');
        $this->load->database();
        $this->load->helper(['url', 'form']);
    }

   public function index() {
    if ($this->session->userdata('role') != 'operator') {
        redirect('dashboard');
        return;
    }

    // Ambil filter
    $bulan = $this->input->get('bulan');
    $tahun = $this->input->get('tahun');

    $this->db->select('r.*, p.nama');
    $this->db->from('riwayat_servis r');
    $this->db->join('pengguna p', 'p.id = r.id_pengguna', 'left'); // ✅ Perbaikan disini

    if (!empty($bulan) && !empty($tahun)) {
        $this->db->where('MONTH(r.tanggal)', $bulan);
        $this->db->where('YEAR(r.tanggal)', $tahun);
    }   

    $this->db->order_by('r.tanggal', 'DESC');
    $data['riwayat'] = $this->db->get()->result_array();

    $data['bulan'] = $bulan;
    $data['tahun'] = $tahun;

    $this->load->view('template/header');
    $this->load->view('Riwayat/riwayat_operator', $data);
    $this->load->view('template/footer');
}


    }
