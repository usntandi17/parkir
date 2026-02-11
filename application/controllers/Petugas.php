<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Petugas extends CI_Controller {
    
    public function __construct() {
        parent::__construct();
        $this->load->model('Petugas_model');
        if(!$this->session->userdata('logged_in') || $this->session->userdata('role') != 'petugas') {
            redirect('auth');
        }
    }
    
    public function dashboard() {
        $data['parkir_aktif'] = $this->Petugas_model->get_parkir_aktif();
        $this->load->view('petugas/dashboard', $data);
    }
    
    public function parkir_masuk() {
        $data['tempat_parkir'] = $this->Petugas_model->get_tempat_tersedia();
        $this->load->view('petugas/parkir/masuk', $data);
    }
    
    public function simpan_masuk() {
        $this->form_validation->set_rules('no_plat', 'Nomor Plat', 'required');
        $this->form_validation->set_rules('jenis_kendaraan', 'Jenis Kendaraan', 'required');
        $this->form_validation->set_rules('id_tempat', 'Tempat Parkir', 'required');
        
        if($this->form_validation->run() == FALSE) {
            $data['tempat_parkir'] = $this->Petugas_model->get_tempat_tersedia();
            $this->load->view('petugas/parkir/masuk', $data);
        } else {
            $data = array(
                'tanggal' => date('Y-m-d'),
                'jam_masuk' => date('H:i:s'),
                'no_plat' => $this->input->post('no_plat'),
                'jenis_kendaraan' => $this->input->post('jenis_kendaraan'),
                'status_parkir' => 'masuk',
                'id_petugas' => $this->session->userdata('id'),
                'id_tempat' => $this->input->post('id_tempat')
            );
            
            // Tambahkan kolom no_plat dan jenis_kendaraan ke tabel parkir
            // ALTER TABLE parkir ADD COLUMN no_plat VARCHAR(20) AFTER jam_keluar;
            // ALTER TABLE parkir ADD COLUMN jenis_kendaraan VARCHAR(50) AFTER no_plat;
            
            if($this->Petugas_model->catat_masuk($data)) {
                // Update status tempat parkir
                $this->Petugas_model->update_tempat_parkir($this->input->post('id_tempat'), 'penuh');
                
                $this->session->set_flashdata('success', 'Parkir masuk berhasil dicatat!');
                redirect('petugas/dashboard');
            } else {
                $this->session->set_flashdata('error', 'Gagal mencatat parkir masuk!');
                redirect('petugas/parkir_masuk');
            }
        }
    }
    
    public function parkir_keluar($id_parkir) {
        $data['parkir'] = $this->Petugas_model->get_parkir_by_id($id_parkir);
        $this->load->view('petugas/parkir/keluar', $data);
    }
    
    public function simpan_keluar($id_parkir) {
        $parkir = $this->Petugas_model->get_parkir_by_id($id_parkir);
        
        if($parkir) {
            $data = array(
                'jam_keluar' => date('H:i:s'),
                'status_parkir' => 'keluar'
            );
            
            if($this->Petugas_model->catat_keluar($id_parkir, $data)) {
                // Update status tempat parkir menjadi tersedia
                $this->Petugas_model->update_tempat_parkir($parkir->id_tempat, 'tersedia');
                
                $this->session->set_flashdata('success', 'Parkir keluar berhasil dicatat!');
                redirect('petugas/dashboard');
            } else {
                $this->session->set_flashdata('error', 'Gagal mencatat parkir keluar!');
                redirect('petugas/parkir_keluar/'.$id_parkir);
            }
        } else {
            $this->session->set_flashdata('error', 'Data parkir tidak ditemukan!');
            redirect('petugas/dashboard');
        }
    }
}