<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Home extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->load->library('session');
        $this->load->helper('url');
        
        $this->load->database(); 
        
        $this->load->model('Product_model'); 
    }

    public function index()
    {
        if (!$this->session->userdata('username')) {
            redirect('login');
            return;
        }
        
        $data['products'] = $this->Product_model->get_recommended_products(); 

        $this->load->view('home_view', $data); 
    }
}