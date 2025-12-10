<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Products extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->database(); 
        $this->load->model('Product_model');
        $this->load->helper(array('form', 'url'));
        $this->load->library('session');

        // KEAMANAN GATEWAY:
        // 1. Cek apakah sudah login?
        if (!$this->session->userdata('logged_in')) {
            redirect('login');
        }

        // 2. Cek apakah dia ADMIN?
        // Jika role BUKAN admin, tendang balik ke Home
        if ($this->session->userdata('role') !== 'admin') {
            redirect('home');
        }
    }

    // -- BAGIAN CRUD --

    public function index() {
        $data['products'] = $this->Product_model->get_all_products();
        $this->load->view('product_list_view', $data);
    }

    public function create() {
        $this->load->view('product_form_view');
    }

    public function store() {
        $upload_image = $this->_do_upload();

        $data = array(
            'name'        => $this->input->post('name'),
            'price'       => $this->input->post('price'),
            'shopee_url'  => $this->input->post('shopee_url'),
            'description' => $this->input->post('description'),
            'image'       => $upload_image
        );

        $this->Product_model->insert_product($data);
        redirect('products');
    }

    public function edit($id) {
        $data['product'] = $this->Product_model->get_product_by_id($id);
        $this->load->view('product_form_view', $data);
    }

    public function update($id) {
        $data = array(
            'name'        => $this->input->post('name'),
            'price'       => $this->input->post('price'),
            'shopee_url'  => $this->input->post('shopee_url'),
            'description' => $this->input->post('description'),
        );

        if (!empty($_FILES['image']['name'])) {
            $data['image'] = $this->_do_upload();
        }

        $this->Product_model->update_product($id, $data);
        redirect('products');
    }

    public function delete($id) {
        $this->Product_model->delete_product($id);
        redirect('products');
    }

    private function _do_upload() {
        $config['upload_path']   = './assets/uploads/';
        $config['allowed_types'] = 'gif|jpg|jpeg|png';
        $config['max_size']      = 4096; 
        $config['file_name']     = 'tumbler_' . time();

        $this->load->library('upload', $config);

        if (!$this->upload->do_upload('image')) {
            return 'default.jpg';
        } else {
            return $this->upload->data('file_name');
        }
    }
}