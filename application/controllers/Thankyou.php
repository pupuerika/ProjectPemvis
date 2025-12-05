<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Thankyou extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->load->library('session');
        $this->load->helper('url');
    }

    public function index()
    {
        // Cek apakah user sudah login
        if (!$this->session->userdata('username')) {
            redirect('login');
            return;
        }

        // Tampilkan halaman thank you
        $this->load->view('thankyou_view');
    }
}