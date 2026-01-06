    <?php
    defined('BASEPATH') OR exit('No direct script access allowed');

    class Riwayat extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->library('session');
        $this->load->helper(['url', 'form']);
        $this->load->database();
    }

public function index() {
    $id_pengguna = $this->session->userdata('user_uuid'); // sesuai dengan `pengguna`.`uuid`

    // Ambil parameter filter
    $bulan = $this->input->get('bulan');
    $tahun = $this->input->get('tahun');

    $this->db->where('id_pengguna', $id_pengguna);

    // Jika filter bulan dan tahun diisi
    if (!empty($bulan) && !empty($tahun)) {
        $this->db->where('MONTH(tanggal)', $bulan);
        $this->db->where('YEAR(tanggal)', $tahun);
    }

    $this->db->order_by('tanggal', 'DESC');
    $data['riwayat'] = $this->db->get('riwayat_servis')->result_array();

    // Kirim filter ke view juga
    $data['bulan'] = $bulan;
    $data['tahun'] = $tahun;

    $this->load->view('template/header');
    $this->load->view('Riwayat/Riwayat_user', $data);
    $this->load->view('template/footer');
}


public function export_pdf()
{
    $this->load->library('dompdf_gen');
    $this->dompdf = $this->dompdf_gen; // ⬅️ alias aman

    $id_user = $this->session->userdata('user_uuid');
    $this->db->where('id_pengguna', $id_user);
    $this->db->order_by('tanggal', 'DESC');
    $data['riwayat'] = $this->db->get('riwayat_servis')->result_array();

    $html = $this->load->view('Riwayat/riwayat_pdf', $data, true);

    $this->dompdf->loadHtml($html);
    $this->dompdf->setPaper('A4', 'portrait');
    $this->dompdf->render();
    $this->dompdf->stream("riwayat_servis_" . date('Ymd') . ".pdf", array("Attachment" => 1));
}



    }
