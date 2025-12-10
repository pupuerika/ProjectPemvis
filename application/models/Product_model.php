<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Product_model extends CI_Model {
    
    // Ambil semua data
    public function get_all_products() {
        return $this->db->get('products')->result();
    }

    // Ambil 1 data by ID (untuk Edit)
    public function get_product_by_id($id) {
        return $this->db->get_where('products', ['id' => $id])->row();
    }

    // Simpan data baru
    public function insert_product($data) {
        return $this->db->insert('products', $data);
    }

    // Update data
    public function update_product($id, $data) {
        $this->db->where('id', $id);
        return $this->db->update('products', $data);
    }

    // Hapus data
    public function delete_product($id) {
        $this->db->where('id', $id);
        return $this->db->delete('products');
    }
}