<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Register extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->load->model('User_model');
        $this->load->helper('url');
        $this->load->library('session');
    }

    public function index()
    {
        $data['error'] = '';
        $this->load->view('register_view', $data);
    }

    public function proses_register()
    {
        $username = $this->input->post('username', TRUE);
        $password = $this->input->post('password', TRUE);

        $user = $this->User_model->get_user_by_username($username);

        if ($user) {
            $data['error'] = 'Username sudah terdaftar! Silakan login.';
            $this->load->view('register_view', $data);
        } else {
            $this->User_model->insert_user($username, $password);
            $this->session->set_flashdata('success', 'Registrasi berhasil! Silakan login.');
            redirect('login');
        }
    }
}