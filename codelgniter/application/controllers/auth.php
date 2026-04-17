<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Auth extends CI_Controller {

    public $auth_model;
    public $form_validation;
    public $session;
    public $input;

    public function __construct()
    {
        parent::__construct();
        $this->load->model('Auth_model', 'auth_model'); 
        $this->load->library('form_validation');
        $this->load->library('session');
        $this->load->helper('url');
        $this->load->helper('form');
    }

   
    public function login()
    {
      
        if ($this->session->userdata('logged_in')) {
            redirect('dashboard');
        }
        $data['judul'] = 'Login Sistem Akuntansi';
        $this->load->view('auth/login', $data); 
    }


    public function aksi_login()
    {
        $this->form_validation->set_rules('username', 'Username', 'required|trim');
        $this->form_validation->set_rules('password', 'Password', 'required|trim');

        if ($this->form_validation->run() == FALSE) {
            $this->load->view('auth/login', ['judul' => 'Login']);
        } else {
            $username = $this->input->post('username');
            $password = $this->input->post('password');

           
            $user = $this->auth_model->get_user_by_username($username);

     
            if ($user && password_verify($password, $user->password)) {

                // Simpan data penting ke session
                $session_data = [
                    'id_user'       => $user->id_user,
                    'username'      => $user->username,
                    'nama_lengkap'  => $user->nama_lengkap,
                    'id_perusahaan' => $user->id_perusahaan,
                    'nama_perusahaan'=> $user->nama_perusahaan,
                    'role_id'       => $user->role_id,
                    'logged_in'     => TRUE
                ];
                $this->session->set_userdata($session_data);

              
                $this->session->set_flashdata('message', 'Selamat Datang Kembali, <strong>' . $user->nama_lengkap . '</strong>!');
            
                redirect('dashboard');

            } else {
              
                $this->session->set_flashdata(
                    'error',
                    '<div class="alert alert-danger">Username atau Password salah!</div>'
                );
                redirect('auth/login');
            }
        }
    }

  
    public function register()
    {
        if ($this->session->userdata('logged_in')) {
            redirect('dashboard');
        }
        $data['judul'] = 'Registrasi Perusahaan Baru';
        $this->load->view('auth/register', $data);
    }

 
    public function aksi_register()
    {
        $this->form_validation->set_rules('nama_perusahaan', 'Nama Perusahaan', 'required|trim|is_unique[t_perusahaan.nama_perusahaan]');
        $this->form_validation->set_rules('nama_lengkap', 'Nama Lengkap', 'required|trim');
        $this->form_validation->set_rules('username', 'Username', 'required|trim|is_unique[users.username]');
        $this->form_validation->set_rules('password', 'Password', 'required|trim|min_length[6]');
        $this->form_validation->set_rules('password_confirm', 'Konfirmasi Password', 'required|matches[password]');

        if ($this->form_validation->run() == FALSE) {
            $this->register(); 
        } else {
            
            $data_perusahaan = [
                'nama_perusahaan' => $this->input->post('nama_perusahaan')
            ];

            $data_user = [
                'nama_lengkap'  => $this->input->post('nama_lengkap'),
                'username'      => $this->input->post('username'),
            
                'password'      => password_hash($this->input->post('password'), PASSWORD_DEFAULT), 
              
                'role_id'       => 1 
            ];

            $sukses = $this->auth_model->register_new_company($data_perusahaan, $data_user);

            if ($sukses) {
                $this->session->set_flashdata('message', '<div class="alert alert-success">Registrasi berhasil! Silakan login.</div>');
                redirect('auth/login');
            } else {
                $this->session->set_flashdata('error', '<div class="alert alert-danger">Gagal mendaftar.</div>');
                $this->register();
            }
        }
    }

    public function logout()
    {
        $this->session->sess_destroy();
        redirect('auth/login');
    }
}