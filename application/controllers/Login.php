<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Login extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->load->model('User_model');
        $this->load->library('session');
        $this->load->helper(['url', 'form']);
    }

    public function index()
    {
        if ($this->session->userdata('logged_in')) {
            redirect('dashboard');
        }
        $this->load->view('login');
    }

    public function auth()
    {
        $username = $this->input->post('username', TRUE);
        $password = $this->input->post('password', TRUE);

        if (!$username || !$password) {
            $this->session->set_flashdata('error', 'Isi username dan password.');
            redirect('login');
            return;
        }

        $user = $this->User_model->get_user($username);

        if ($user && password_verify($password, $user['password'])) {
            $session_data = [
                'id_user' => $user['id_user'],
                'nama' => $user['nama'],
                'username' => $user['username'],
                'role' => $user['role'],
                'logged_in' => TRUE
            ];
            $this->session->set_userdata($session_data);

            // redirect sesuai role
            switch ($user['role']) {
                case 'admin':
                    redirect('dashboard');
                    break;
                case 'kepala_sekolah':
                    redirect('dashboard/kepala_sekolah');
                    break;
                case 'muadibah':
                    redirect('dashboard/muadibah');
                    break;
                case 'guru':
                    redirect('dashboard/guru');
                    break;
                default:
                    redirect('dashboard');
            }
        } else {
            $this->session->set_flashdata('error', 'Username atau password salah!');
            redirect('login');
        }
    }

    public function logout()
    {
        $this->session->sess_destroy();
        redirect('login');
    }
}
