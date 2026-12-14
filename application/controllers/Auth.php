<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Auth extends CI_Controller {
    public function __construct() {
        parent::__construct();
    }

    public function index() {
        if ($this->session->userdata('logged_in')) redirect('dashboard');
        if ($this->input->method() === 'post') {
            $nim = trim($this->input->post('nim', TRUE));
            $password = (string) $this->input->post('password');

            // Akun demo untuk praktikum. Dapat diganti dengan verifikasi database.
            if ($nim === '20230001' && $password === '123456') {
                $this->session->set_userdata(array(
                    'logged_in' => TRUE,
                    'nim' => '20230001',
                    'nama' => 'Andi Saputra',
                    'status' => 'Mahasiswa Aktif'
                ));
                redirect('dashboard');
                return;
            }
            $data['error'] = 'NIM atau password tidak sesuai. Silakan coba lagi.';
        }
        $data['title'] = 'Login Mahasiswa';
        $this->load->view('auth/login', isset($data) ? $data : array('title' => 'Login Mahasiswa'));
    }

    public function logout() {
        $this->session->sess_destroy();
        redirect('login');
    }
}
