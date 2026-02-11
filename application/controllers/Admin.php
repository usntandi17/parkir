<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Admin extends CI_Controller {
    
    public function __construct() {
        parent::__construct();
        $this->load->model('Admin_model');
        if(!$this->session->userdata('logged_in') || $this->session->userdata('role') != 'admin') {
            redirect('auth');
        }
    }
    
    public function dashboard() {
        // Load model
        $this->load->model('Admin_model');
        
        // Get statistik
        $data['statistik'] = $this->Admin_model->get_statistik();
        
        // Load view dengan data
        $this->load->view('admin/dashboard', $data);
    }
    
    public function petugas() {
        $data['petugas'] = $this->Admin_model->get_all_petugas();
        $this->load->view('admin/petugas/index', $data);
    }
    
    public function tambah_petugas() {
        $this->form_validation->set_rules('nama_petugas', 'Nama Petugas', 'required');
        $this->form_validation->set_rules('username', 'Username', 'required|is_unique[petugas.username]');
        $this->form_validation->set_rules('password', 'Password', 'required|min_length[6]');
        
        if($this->form_validation->run() == FALSE) {
            $this->load->view('admin/petugas/tambah');
        } else {
            $data = array(
                'nama_petugas' => $this->input->post('nama_petugas'),
                'username' => $this->input->post('username'),
                'password' => $this->input->post('password'),
                'status_petugas' => 'aktif'
            );
            
            if($this->Admin_model->tambah_petugas($data)) {
                $this->session->set_flashdata('success', 'Petugas berhasil ditambahkan!');
                redirect('admin/petugas');
            } else {
                $this->session->set_flashdata('error', 'Gagal menambah petugas!');
                redirect('admin/tambah_petugas');
            }
        }
    }
    
    public function edit_petugas($id) {
        $data['petugas'] = $this->Admin_model->get_petugas($id);
        
        $this->form_validation->set_rules('nama_petugas', 'Nama Petugas', 'required');
        $this->form_validation->set_rules('username', 'Username', 'required');
        $this->form_validation->set_rules('status_petugas', 'Status Petugas', 'required');
        
        if($this->form_validation->run() == FALSE) {
            $this->load->view('admin/petugas/edit', $data);
        } else {
            $update_data = array(
                'nama_petugas' => $this->input->post('nama_petugas'),
                'username' => $this->input->post('username'),
                'status_petugas' => $this->input->post('status_petugas')
            );
            
            if(!empty($this->input->post('password'))) {
                $update_data['password'] = $this->input->post('password');
            }
            
            if($this->Admin_model->update_petugas($id, $update_data)) {
                $this->session->set_flashdata('success', 'Petugas berhasil diupdate!');
                redirect('admin/petugas');
            } else {
                $this->session->set_flashdata('error', 'Gagal update petugas!');
                redirect('admin/edit_petugas/'.$id);
            }
        }
    }
    
    public function hapus_petugas($id) {
        if($this->Admin_model->hapus_petugas($id)) {
            $this->session->set_flashdata('success', 'Petugas berhasil dihapus!');
        } else {
            $this->session->set_flashdata('error', 'Gagal menghapus petugas!');
        }
        redirect('admin/petugas');
    }
    
    // ========== TEMPAT PARKIR (RANGKA SAJA) ==========
    
    public function tempat_parkir() {
        // Hanya load view tanpa data database
        $this->load->view('admin/tempat_parkir/index');
    }
    
    public function tambah_tempat_parkir() {
        // Hanya load view
        $this->load->view('admin/tempat_parkir/tambah');
    }
    
    public function edit_tempat_parkir($id = 1) {
        // Hanya load view dengan parameter id dummy
        $this->load->view('admin/tempat_parkir/edit');
    }
}