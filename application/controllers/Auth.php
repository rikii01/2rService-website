<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Auth extends CI_Controller { 

    public function __construct() {
        parent::__construct();
        $this->load->model('User_model');
        $this->load->helper(['url', 'form']);
        $this->load->library(['session', 'email', 'uuid']);
        $this->config->load('secrets');
        $client_id = $this->config->item('google_client_id');
        $client_secret = $this->config->item('google_client_secret');   
    }

public function login() {
    if ($this->session->userdata('logged_in')) {
        $this->session->set_flashdata('error', 'Sudah login. Silakan logout dulu.');
        redirect('dashboard');
        return;
    }

    if ($this->input->method() === 'post') {
        $email_or_username = $this->input->post('email-username', true);
        $password = $this->input->post('password', true);

        $user = $this->User_model->get_by_email($email_or_username);

        if (!$user) {
            $this->session->set_flashdata('error', 'Email tidak ditemukan.');
            redirect('auth/login');
            return;
        }

        if ($user['oauth_provider'] === 'google') {
        $this->session->set_flashdata('error', 'Akun ini hanya bisa login melalui Google.');
        redirect('auth/login');
        return;
        }


        if (!password_verify($password, $user['kata_sandi'])) {
            $this->session->set_flashdata('error', 'Password salah.');
            redirect('auth/login');
            return;
        }

        if (!$user['terverifikasi']) {
            $this->session->set_flashdata('error', 'Akun belum diverifikasi. Silakan cek email.');
            redirect('auth/login');
            return;
        }

        // Login berhasil
        $this->session->set_userdata([
            'user_uuid'   => $user['uuid'],
            'email'       => $user['email'],
            'username'    => $user['nama'],
            'role'        => $user['role'],
            'foto_profile' => is_array($user['foto_profile']) ? $user['foto_profile']['name'] : ($user['foto_profile'] ?? 'default.png'),
            'logged_in'   => true
        ]);

        redirect('dashboard');
    } else {
        $this->load->view('auth/login');
    }
}


    public function logout() {
        $this->session->sess_destroy();
        redirect('auth/login');
    }

public function register() {
    // Load helper dan library yang dibutuhkan
    $this->load->helper(['captcha', 'form', 'url']);
    $this->load->library(['session', 'uuid']);

    // Konfigurasi captcha
    $captcha_config = [
        'img_path'      => FCPATH . 'captcha/',           // Folder fisik captcha
        'img_url'       => base_url('captcha/'),          // URL untuk akses gambar
        'img_width'     => 150,
        'img_height'    => 50,
        'expiration'    => 300,                            // 5 menit
        'word_length'   => 5,
        'font_size'     => 20,
        'img_id'        => 'captcha-img',
        'pool'          => '0123456789abcdefghijklmnopqrstuvwxyz',
        'colors'        => [
            'background' => [255, 255, 255],
            'border'     => [255, 255, 255],
            'text'       => [0, 0, 0],
            'grid'       => [200, 200, 200],
        ]
    ];

    // Buat captcha
    $captcha = create_captcha($captcha_config);

    // Cek apakah berhasil membuat captcha
    if (!$captcha || !isset($captcha['image'])) {
        log_message('error', 'Gagal membuat CAPTCHA. Periksa folder captcha/ apakah writable.');
        show_error("Gagal membuat CAPTCHA. Pastikan folder 'captcha' dapat ditulis.");
        return;
    }

    // Simpan kata captcha ke session untuk nanti divalidasi
    $this->session->set_userdata('captcha_word', $captcha['word']);

    // Kirim image captcha ke view
    $data['captcha_image'] = $captcha['image'];
    $this->load->view('auth/register', $data);
}


public function regis() {
    // Ambil input dari form
    $user_input = $this->input->post('captcha');
    $captcha_session = $this->session->userdata('captcha_word');

    // Validasi captcha
    if (strtolower($user_input) !== strtolower($captcha_session)) {
        $this->session->set_flashdata('error', 'Captcha tidak cocok.');
        redirect('auth/register');
        return;
    }

    // Cek email sudah terdaftar?
    $email = $this->input->post('email', true);
    if ($this->User_model->email_registered($email)) {
        $this->session->set_flashdata('error', 'Email sudah digunakan.');
        redirect('auth/register');
        return;
    }

    // Simpan user ke tabel pengguna
    $uuid = $this->uuid->v4();
    $data = [
        'uuid'           => $uuid,
        'nama'           => $this->input->post('nama', true),
        'email'          => $email,
        'kata_sandi'     => password_hash($this->input->post('password'), PASSWORD_DEFAULT),
        'terverifikasi'  => 0,
        'role'          => 'user'  // default role
    ];
    $this->User_model->insert_pengguna($data);

    // Ambil ID user (untuk relasi ke verifikasi_email)
    $pengguna = $this->db->get_where('pengguna', ['email' => $email])->row_array();
    $id_pengguna = $pengguna['id'];

    // Buat token verifikasi
    $token = bin2hex(random_bytes(32));
    $kadaluarsa = date("Y-m-d H:i:s", strtotime('+1 day'));

    // Simpan ke tabel verifikasi_email
    $this->User_model->insert_verifikasi_email([
        'id_pengguna' => $id_pengguna,
        'token'       => $token,
        'kadaluarsa'  => $kadaluarsa
    ]);

    // Kirim email verifikasi
    $this->_send_verification_email($email, $token);
    $this->session->set_flashdata('success', 'Silakan cek email kamu untuk verifikasi.');
    redirect('auth/verify_email_waiting');
}


    public function verify_email() {
        $token = $this->input->get('token');
        $verifikasi = $this->User_model->get_verifikasi_email($token);
        if (!$verifikasi || strtotime($verifikasi['kadaluarsa']) < time()) {
            $this->session->set_flashdata('error', 'Token tidak valid atau sudah kedaluwarsa.');
            redirect('auth/login');
            return;
        }

        $this->User_model->verifikasi_akun($verifikasi['id_pengguna']);
        $this->User_model->hapus_token($token);
        $this->session->set_flashdata('success', 'Email berhasil diverifikasi. Silakan login.');
        redirect('auth/login');
    }

    public function verify_email_waiting() {
        $this->load->view('auth/verify_email_waiting');
    }

    private function _send_verification_email($email, $token) {
    $config = [
        'protocol'  => 'smtp',
        'smtp_host' => 'smtp.gmail.com',
        'smtp_port' => 587,
        'smtp_user' => 'rkiiandrian@gmail.com',
        'smtp_pass' => 'arhqmkrbdcubmjgf',
        'smtp_crypto' => 'tls', 
        'mailtype'  => 'html',
        'charset'   => 'utf-8',
        'newline'   => "\r\n"
    ];

    $this->email->initialize($config);
    $this->email->from('rkiiandrian@gmail.com', '2R Service');
    $this->email->to($email);

    $link = base_url("auth/verify_email?token=$token");

    $message = "
        <h2>Verifikasi Email</h2>
        <p>Klik tombol di bawah ini untuk verifikasi akun kamu:</p>
        <a href='$link' style='padding:10px 20px; background:#1c2e4a; color:#fff; border-radius:5px; text-decoration:none;'>Verifikasi Sekarang</a>
        <p>Link berlaku selama 24 jam.</p>
    ";

    $this->email->subject('Verifikasi Akun 2R Service');
    $this->email->message($message);

    // ✅ Cek jika gagal kirim
    if (!$this->email->send()) {
        log_message('error', 'Email gagal: ' . $this->email->print_debugger(['headers']));
    } else {
        log_message('debug', 'Email berhasil dikirim ke ' . $email);
    }
}

public function forgot_password() {
    // Jika GET: tampilkan form
    if ($this->input->method() !== 'post') {
        $this->load->view('auth/forgot_password');
        return;
    }

    // Jika POST: proses kirim OTP
    $email = $this->input->post('email', true);
    $user = $this->User_model->get_by_email($email);

    if (!$user) {
        $this->session->set_flashdata('error', 'Email tidak ditemukan.');
        redirect('auth/forgot_password');
        return;
    }

    // Generate OTP
    $otp = rand(100000, 999999);

    // Simpan OTP & email di session
    $this->session->set_userdata([
        'reset_email' => $email,
        'reset_otp'   => $otp
    ]);

    // Kirim email OTP
    $this->_send_otp_email($email, $otp);

    redirect('auth/verify_otp');
}

private function _send_otp_email($email, $otp) {
    $config = [
        'protocol'  => 'smtp',
        'smtp_host' => 'smtp.gmail.com',
        'smtp_port' => 587,
        'smtp_user' => 'rkiiandrian@gmail.com', // Ganti dengan email kamu
        'smtp_pass' => 'arhqmkrbdcubmjgf',      // Gunakan App Password, bukan password akun biasa
        'smtp_crypto' => 'tls',
        'mailtype'  => 'html',
        'charset'   => 'utf-8',
        'newline'   => "\r\n"
    ];

    $this->email->initialize($config);
    $this->email->from('rkiiandrian@gmail.com', '2R Service');
    $this->email->to($email);

    $message = "
        <h2>Reset Password</h2>
        <p>Kode OTP kamu adalah:</p>
        <h3>$otp</h3>
        <p>Gunakan kode ini untuk melanjutkan proses reset password.</p>
    ";

    $this->email->subject('Kode OTP Reset Password');
    $this->email->message($message);

    if (!$this->email->send()) {
        log_message('error', 'Gagal kirim OTP: ' . $this->email->print_debugger(['headers']));
    } else {
        log_message('debug', 'OTP dikirim ke ' . $email);
    }
}



public function verify_otp()
{
    // Cek apakah sesi tersedia
    if (!$this->session->userdata('reset_email') || !$this->session->userdata('reset_otp')) {
        redirect('auth/forgot_password');
        return;
    }

    // Jika request POST → proses OTP
    if ($this->input->method() === 'post') {
        $input_otp = $this->input->post('otp', true);
        $session_otp = $this->session->userdata('reset_otp');

        // Bandingkan OTP
        if (trim($input_otp) !== (string) $session_otp) {
            $this->session->set_flashdata('error', 'Kode OTP salah. Silakan coba lagi.');
            redirect('auth/verify_otp');
            return;
        }

        // ✅ OTP cocok → arahkan ke form reset password
        redirect('auth/reset_password');
    }

    // Jika GET → tampilkan form
    $this->load->view('auth/verify_otp');
}



public function reset_password() {
    if (!$this->session->userdata('reset_email')) {
        redirect('auth/forgot_password');
        return;
    }

    if ($this->input->method() === 'post') {
        $password = $this->input->post('password');
        $confirm = $this->input->post('confirm-password');

        if ($password !== $confirm) {
            $this->session->set_flashdata('error', 'Password tidak cocok.');
            redirect('auth/reset_password');
            return;
        }

        // Update password
        $email = $this->session->userdata('reset_email');
        $this->User_model->update_password($email, password_hash($password, PASSWORD_DEFAULT));

        // Hapus sesi
        $this->session->unset_userdata(['reset_email', 'reset_otp']);
        $this->session->set_flashdata('success', 'Password berhasil diubah. Silakan login.');
        redirect('auth/login');
    } else {
        $this->load->view('auth/reset_password');
    }
}

private function _get_google_client() {
    $client = new Google_Client();
    $client->setClientId('');
    $client->setClientSecret('');
    $client->setRedirectUri(base_url('auth/google_callback'));
    $client->addScope('email');
    $client->addScope('profile');
    return $client;
}

public function login_google() {
    $client = $this->_get_google_client();
    redirect($client->createAuthUrl());
}

public function google_callback() {
    $client = $this->_get_google_client();

    if ($this->input->get('code')) {
        $token = $client->fetchAccessTokenWithAuthCode($this->input->get('code'));

        if (!isset($token['error'])) {
            $client->setAccessToken($token['access_token']);
            $oauth = new Google_Service_Oauth2($client);
            $google_user = $oauth->userinfo->get();

            $email = $google_user->email;
            $name  = $google_user->name;

            $user = $this->User_model->get_user_by_email($email);

            // Jika user belum ada, maka buat otomatis
            if (!$user) {
                $uuid = $this->uuid->v4();
                $data = [
                    'uuid'           => $uuid,
                    'nama'           => $name,
                    'email'          => $email,
                    'kata_sandi'     => null,
                    'terverifikasi'  => 1,
                    'role'          => 'user',
                    'oauth_provider' => 'google'
                ];
                $this->User_model->insert_pengguna($data);
                $user = $this->User_model->get_user_by_email($email); // ambil ulang
            }

            // Set session langsung login
            $this->session->set_userdata([
                'user_uuid' => $user['uuid'],
                'email'     => $user['email'],
                'username'  => $user['nama'],
                'role'      => $user['role'],
                'foto_profile' => is_array($user['foto_profile']) ? $user['foto_profile']['name'] : ($user['foto_profile'] ?? 'default.png'),
                'logged_in' => true
            ]);

            redirect('dashboard');
        }
    }

    redirect('auth/login');
}





}
