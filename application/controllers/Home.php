<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Home extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->library('session');
        $this->load->helper('url');
        $this->load->database(); 
        $this->load->model('Product_model'); 
    }

    public function index() {
        // Cek apakah user sudah login
        if (!$this->session->userdata('logged_in')) {
            redirect('login');
            return;
        }
        
        // Ambil semua produk untuk ditampilkan di katalog
        $data['products'] = $this->Product_model->get_all_products(); 

        $this->load->view('home_view', $data); 
    }
}