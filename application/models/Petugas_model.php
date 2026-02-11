<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Petugas_model extends CI_Model {
    
    public function get_parkir_aktif() {
        $this->db->select('p.*, tp.nama_area');
        $this->db->from('parkir p');
        $this->db->join('tempat_parkir tp', 'tp.id_tempat = p.id_tempat');
        $this->db->where('p.status_parkir', 'masuk');
        $this->db->order_by('p.tanggal DESC, p.jam_masuk DESC');
        return $this->db->get()->result();
    }
    
    public function catat_masuk($data) {
        return $this->db->insert('parkir', $data);
    }
    
    public function catat_keluar($id_parkir, $data) {
        $this->db->where('id_parkir', $id_parkir);
        return $this->db->update('parkir', $data);
    }
    
    public function get_parkir_by_id($id) {
        $this->db->where('id_parkir', $id);
        return $this->db->get('parkir')->row();
    }
    
    public function get_tempat_tersedia() {
        $this->db->where('status_tempat', 'tersedia');
        return $this->db->get('tempat_parkir')->result();
    }
    
    public function update_tempat_parkir($id_tempat, $status) {
        $this->db->where('id_tempat', $id_tempat);
        return $this->db->update('tempat_parkir', array('status_tempat' => $status));
    }
}