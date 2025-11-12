<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Dashboard extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->load->library('session');
        if (!$this->session->userdata('logged_in')) {
            redirect('login');
        }
        $this->load->helper('url');
    }

    public function index()
    {
        // default admin view
        $data['nama'] = $this->session->userdata('nama');
        $data['role'] = $this->session->userdata('role');
        $this->load->view('dashboard_admin', $data);
    }

    public function muadibah()
    {
        $data['nama'] = $this->session->userdata('nama');
        $data['role'] = $this->session->userdata('role');
        $this->load->view('dashboard_muadibah', $data);
    }

    public function guru()
    {
        $data['nama'] = $this->session->userdata('nama');
        $data['role'] = $this->session->userdata('role');
        $this->load->view('dashboard_guru', $data);
    }

    public function kepala_sekolah()
    {
        $data['nama'] = $this->session->userdata('nama');
        $data['role'] = $this->session->userdata('role');
        $this->load->view('dashboard_kepala', $data);
    }
}
