<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class User_model extends CI_Model {

    // Ambil data user beserta role-nya
    public function get_user_by_username($username) {
        $this->db->where('username', $username);
        $result = $this->db->get('users');
        return $result->row(); // Mengembalikan object user
    }

    /**
     * FUNGSI INI ADALAH YANG HILANG (TAMBAHKAN INI)
     * Bertanggung jawab untuk menyimpan data user baru ke database.
     * * @param string $username
     * @param string $password
     * @return bool
     */
    public function insert_user($username, $password) 
    {
        $data = array(
            'username' => $username,
            // GANTI baris md5 di bawah ini:
            // 'password' => md5($password) 
            
            // MENJADI password_hash seperti ini:
            'password' => password_hash($password, PASSWORD_DEFAULT) 
        );

        return $this->db->insert('users', $data);
    }
}