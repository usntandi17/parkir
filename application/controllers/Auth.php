<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Auth extends CI_Controller {
    
    public function __construct() {
        parent::__construct();
        $this->load->model('Auth_model');
    }
    
    public function index() {
        $this->load->view('auth/login');
    }
    
    public function login() {
        $this->form_validation->set_rules('username', 'Username', 'required');
        $this->form_validation->set_rules('password', 'Password', 'required');
        $this->form_validation->set_rules('role', 'Role', 'required');
        
        if($this->form_validation->run() == FALSE) {
            $this->load->view('auth/login');
        } else {
            $username = $this->input->post('username');
            $password = $this->input->post('password');
            $role = $this->input->post('role');
            
            if($role == 'admin') {
                $user = $this->Auth_model->login_admin($username, $password);
                if($user) {
                    $this->session->set_userdata(array(
                        'id' => $user->id_admin,
                        'username' => $user->username,
                        'role' => 'admin',
                        'logged_in' => TRUE
                    ));
                    redirect('admin/dashboard');
                } else {
                    $this->session->set_flashdata('error', 'Username atau password salah!');
                    redirect('auth');
                }
            } else {
                $user = $this->Auth_model->login_petugas($username, $password);
                if($user) {
                    $this->session->set_userdata(array(
                        'id' => $user->id_petugas,
                        'nama' => $user->nama_petugas,
                        'username' => $user->username,
                        'role' => 'petugas',
                        'logged_in' => TRUE
                    ));
                    redirect('petugas/dashboard');
                } else {
                    $this->session->set_flashdata('error', 'Username atau password salah!');
                    redirect('auth');
                }
            }
        }
    }
    
    public function logout() {
        $this->session->sess_destroy();
        redirect('auth');
    }
}