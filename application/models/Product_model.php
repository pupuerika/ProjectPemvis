<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Product_model extends CI_Model {
    
    public function get_recommended_products() {
        // Mengambil semua data dari tabel 'products'
        $query = $this->db->get('products'); 
        return $query->result(); // Mengembalikan data sebagai array of objects
    }
}