<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Admin_model extends CI_Model {
    
    public function get_all_petugas() {
        return $this->db->get('petugas')->result();
    }
    
    public function get_petugas($id) {
        $this->db->where('id_petugas', $id);
        return $this->db->get('petugas')->row();
    }
    
    public function tambah_petugas($data) {
        $data['password'] = password_hash($data['password'], PASSWORD_DEFAULT);
        return $this->db->insert('petugas', $data);
    }
    
    public function update_petugas($id, $data) {
        if(isset($data['password']) && !empty($data['password'])) {
            $data['password'] = password_hash($data['password'], PASSWORD_DEFAULT);
        } else {
            unset($data['password']);
        }
        
        $this->db->where('id_petugas', $id);
        return $this->db->update('petugas', $data);
    }
    
    public function hapus_petugas($id) {
        $this->db->where('id_petugas', $id);
        return $this->db->delete('petugas');
    }
    
    public function get_statistik() {
        $data = array();
        
        // Total petugas aktif
        $this->db->where('status_petugas', 'aktif');
        $data['total_petugas'] = $this->db->count_all_results('petugas');
        
        // Total parkir hari ini
        $this->db->where('tanggal', date('Y-m-d'));
        $data['total_parkir_hari_ini'] = $this->db->count_all_results('parkir');
        
        // Parkir aktif (status = 'masuk')
        $this->db->where('status_parkir', 'masuk');
        $data['parkir_aktif'] = $this->db->count_all_results('parkir');
        
        return $data;
    }
    
    // ========== FUNGSI TEMPAT PARKIR ==========
    
    // Ambil semua data tempat parkir
    public function get_all_tempat_parkir() {
        $this->db->order_by('nama_area', 'ASC');
        return $this->db->get('tempat_parkir')->result();
    }
    
    // Ambil satu data tempat parkir berdasarkan ID
    public function get_tempat_parkir($id) {
        $this->db->where('id_tempat', $id);
        return $this->db->get('tempat_parkir')->row();
    }
    
    // Tambah tempat parkir baru
    public function tambah_tempat_parkir($data) {
        return $this->db->insert('tempat_parkir', $data);
    }
    
    // Update data tempat parkir
    public function update_tempat_parkir($id, $data) {
        $this->db->where('id_tempat', $id);
        return $this->db->update('tempat_parkir', $data);
    }
    
    // Hapus tempat parkir
    public function hapus_tempat_parkir($id) {
        $this->db->where('id_tempat', $id);
        return $this->db->delete('tempat_parkir');
    }
    
    // Hitung statistik tempat parkir
    public function get_statistik_tempat_parkir() {
        $total = $this->db->count_all('tempat_parkir');
        
        $this->db->where('status_tempat', 'tersedia');
        $tersedia = $this->db->count_all_results('tempat_parkir');
        
        $this->db->where('status_tempat', 'penuh');
        $penuh = $this->db->count_all_results('tempat_parkir');
        
        return array(
            'total' => $total,
            'tersedia' => $tersedia,
            'penuh' => $penuh
        );
    }
}