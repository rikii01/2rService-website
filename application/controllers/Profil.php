    <?php
    defined('BASEPATH') OR exit('No direct script access allowed');

    class Profil extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->helper(['form', 'url']);
        $this->load->library('session');
    }

    public function index() {
        $uuid = $this->session->userdata('user_uuid'); // dari session login
        $data['user'] = $this->db->get_where('pengguna', ['uuid' => $uuid])->row_array();

        $this->load->view('template/header');
        $this->load->view('profil/profil', $data);
        $this->load->view('template/footer');
    }

    public function update() {
        $uuid = $this->session->userdata('user_uuid');
        $nama = $this->input->post('nama');
        $foto_lama = $this->input->post('foto_lama');

        // Upload file
        if ($_FILES['foto_profile']['name']) {
        $config['upload_path']   = './assets/img/avatars/';
        $config['allowed_types'] = 'jpg|jpeg|png';
        $config['file_name']     = uniqid();
        $this->load->library('upload', $config);

        if ($this->upload->do_upload('foto_profile')) {
            $foto_baru = $this->upload->data('file_name');
            if ($foto_lama != 'default.png') {
            @unlink(FCPATH . 'assets/img/avatars/' . $foto_lama);
            }
        } else {
            $foto_baru = $foto_lama; // gagal upload → tetap pakai lama
        }
        } else {
        $foto_baru = $foto_lama; // tidak upload → tetap pakai lama
        }

        // Update ke DB
        $this->db->where('uuid', $uuid);
        $this->db->update('pengguna', [
        'nama' => $nama,
        'foto_profile' => $foto_baru
        ]);

        // Update ke session
        $this->session->set_userdata('nama', $nama);
        $this->session->set_userdata('foto_profile', $foto_baru);

        $this->session->set_flashdata('sukses', 'Profil berhasil diperbarui.');
        redirect('profil');
    }

    public function edit() {
    $uuid = $this->session->userdata('user_uuid');
    $data['user'] = $this->db->get_where('pengguna', ['uuid' => $uuid])->row_array();

    $this->load->view('template/header');
    $this->load->view('profil/edit', $data);
    $this->load->view('template/footer');
    }


    }
