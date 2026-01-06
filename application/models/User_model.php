<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class User_model extends CI_Model {

public function login($emailOrUsername, $password) {
    $this->db->where('email', $emailOrUsername);
    $this->db->or_where('nama', $emailOrUsername);
    $user = $this->db->get('pengguna')->row_array();

    if ($user && password_verify($password, $user['kata_sandi'])) {
        if ($user['terverifikasi'] == 1) {
            return $user;
        } else {
            return 'unverified';
        }
    }

    return false;
}


    public function email_registered($email) {
        return $this->db->where('email', $email)->get('pengguna')->num_rows() > 0;
    }

    public function insert_pengguna($data) {
        return $this->db->insert('pengguna', $data);
    }

    public function insert_verifikasi_email($data) {
        return $this->db->insert('verifikasi_email', $data);
    }

    public function get_verifikasi_email($token) {
        return $this->db->get_where('verifikasi_email', ['token' => $token])->row_array();
    }

public function verifikasi_akun($id_pengguna) {
    return $this->db->where('id', $id_pengguna)->update('pengguna', ['terverifikasi' => 1]);
}

    public function hapus_token($token) {
        return $this->db->where('token', $token)->delete('verifikasi_email');
    }

public function get_by_email($email) {
    return $this->db->get_where('pengguna', ['email' => $email])->row_array();
}

public function update_password($email, $hashed_password) {
    return $this->db->where('email', $email)->update('pengguna', ['kata_sandi' => $hashed_password]);
}

public function get_user_by_email($email) {
    return $this->db->get_where('pengguna', ['email' => $email])->row_array();
}



}
