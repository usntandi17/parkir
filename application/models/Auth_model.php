<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Auth_model extends CI_Model {
    
    public function login_admin($username, $password) {
        $this->db->where('username', $username);
        $query = $this->db->get('admin');
        
        if($query->num_rows() == 1) {
            $admin = $query->row();
            if(password_verify($password, $admin->password)) {
                return $admin;
            }
        }
        return false;
    }
    
    public function login_petugas($username, $password) {
        $this->db->where('username', $username);
        $this->db->where('status_petugas', 'aktif');
        $query = $this->db->get('petugas');
        
        if($query->num_rows() == 1) {
            $petugas = $query->row();
            if(password_verify($password, $petugas->password)) {
                return $petugas;
            }
        }
        return false;
    }
}