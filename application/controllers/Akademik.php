<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Akademik extends CI_Controller {
    public function __construct() {
        parent::__construct();
        if (!$this->session->userdata('logged_in')) redirect('login');
    }

    private function tampilkan($halaman, $judul) {
        $data = array('title' => $judul, 'active_menu' => $halaman);
        $this->load->view('templates/header', $data);
        $this->load->view('templates/navbar', $data);
        $this->load->view('templates/sidebar', $data);
        $this->load->view('akademik/' . $halaman, $data);
        $this->load->view('templates/footer', $data);
        $this->load->view('templates/scripts', $data);
    }
    public function krs() { $this->tampilkan('krs', 'Kartu Rencana Studi'); }
    public function nilai() { $this->tampilkan('nilai', 'Nilai Mahasiswa'); }
    public function jadwal() { $this->tampilkan('jadwal', 'Jadwal Kuliah'); }
}
