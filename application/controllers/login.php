<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Login extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('User_model');
        $this->load->library('session');
        $this->load->helper('url');
    }

    public function index() {
        // Jika sudah login, lempar ke home
        if ($this->session->userdata('logged_in')) {
            redirect('home');
        }
        $data['error'] = $this->session->flashdata('error') ?? '';
        $this->load->view('login_view', $data);
    }

    public function proses_login() {
        $username = $this->input->post('username');
        $password = $this->input->post('password');

        // Menggunakan method get_user_by_username dari User_model yang baru
        $user = $this->User_model->get_user_by_username($username);

        // Cek user ada DAN password cocok
        if ($user && password_verify($password, $user->password)) {
            
            // Simpan data lengkap ke SESSION (One Gateway Logic)
            $session_data = array(
                'id'       => $user->id,
                'username' => $user->username,
                'role'     => $user->role, // Penting untuk membedakan Admin/User
                'logged_in'=> TRUE
            );
            $this->session->set_userdata($session_data);

            redirect('home');

        } else {
            // Login Gagal
            $this->session->set_flashdata('error', 'Username atau Password salah!');
            redirect('login');
        }
    }

    public function logout() {
        $this->session->sess_destroy();
        redirect('login');
    }
}