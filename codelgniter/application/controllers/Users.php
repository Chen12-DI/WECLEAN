    <?php
    defined('BASEPATH') OR exit('No direct script access allowed');

    class Users extends CI_Controller {

        public $users_model;
        public $form_validation;
        public $session;
        public $input;

        public function __construct()
        {
            parent::__construct();
            if (!$this->session->userdata('logged_in')) {
                redirect('auth/login');
            }
            
            $this->load->model('Users_model', 'users_model');
            $this->load->library('form_validation');
            $this->load->helper('url');
            $this->load->helper('form');
        }
        public function index()
        {
            $data['judul'] = 'Manajemen User';
            $data['list_user'] = $this->users_model->get_users_by_perusahaan();
            
            $this->load->view('tamplates/header', $data);
            $this->load->view('users/index', $data);
            $this->load->view('tamplates/footer');
        }

        public function tambah()
        {
            if ($this->session->userdata('role_id') != 1) {
                redirect('users'); 
            }

            $data['judul'] = 'Tambah User Baru';
            
            $this->load->view('tamplates/header', $data);
            $this->load->view('users/form_tambah');
            $this->load->view('tamplates/footer');
        }

        public function aksi_tambah()
        {
            if ($this->session->userdata('role_id') != 1) {
                redirect('users');
            }

            $this->form_validation->set_rules('nama_lengkap', 'Nama Lengkap', 'required|trim');
            $this->form_validation->set_rules('username', 'Username', 'required|trim|is_unique[users.username]'); 
            $this->form_validation->set_rules('password', 'Password', 'required|trim|min_length[6]');
            $this->form_validation->set_rules('password_confirm', 'Konfirmasi Password', 'required|matches[password]');

            if ($this->form_validation->run() == FALSE) {
                $this->tambah(); 
            } else {
                
                $data = [
                    'id_perusahaan' => $this->session->userdata('id_perusahaan'),
                    
                    'nama_lengkap'  => $this->input->post('nama_lengkap', true),
                    'username'      => $this->input->post('username', true),
                    
                    'password'      => password_hash($this->input->post('password'), PASSWORD_DEFAULT), 
                    
                    'role_id'       => 2,                     
                ];

                if ($this->users_model->insert_user($data)) {
                    $this->session->set_flashdata('message', '<div class="alert alert-success">User baru berhasil ditambahkan sebagai Staff.</div>');
                } else {
                    $this->session->set_flashdata('error', '<div class="alert alert-danger">Gagal menambahkan user.</div>');
                }
                redirect('users');
            }
        }

        public function edit($id_user)
        {
            $is_owner = $this->session->userdata('role_id') == 1;
            $is_me    = $this->session->userdata('id_user') == $id_user;

            if (!$is_owner && !$is_me) {
                redirect('users'); 
            }

            $data['judul'] = 'Edit User';
            $data['user'] = $this->users_model->get_user_by_id($id_user);

            if (!$data['user']) {
                redirect('users');
            }
            
            $this->load->view('tamplates/header', $data);
            $this->load->view('users/form_edit', $data);
            $this->load->view('tamplates/footer');
        }

        public function aksi_update()
        {
            $id_user = $this->input->post('id_user');
            
            $user_asli = $this->users_model->get_user_by_id($id_user);
            if (!$user_asli) { redirect('users'); }

            $is_owner = $this->session->userdata('role_id') == 1;
            $is_me    = $this->session->userdata('id_user') == $id_user;
            
            if (!$is_owner && !$is_me) { redirect('users'); }

            $this->form_validation->set_rules('nama_lengkap', 'Nama Lengkap', 'required|trim');
            
            if ($this->input->post('username') != $user_asli->username) {
                $this->form_validation->set_rules('username', 'Username', 'required|trim|is_unique[users.username]'); 
            }

            if ($this->input->post('password')) {
                $this->form_validation->set_rules('password', 'Password', 'trim|min_length[6]');
                $this->form_validation->set_rules('password_confirm', 'Konfirmasi Password', 'matches[password]');
            }

            if ($this->form_validation->run() == FALSE) {
                $this->edit($id_user);
            } else {
                $data = [
                    'nama_lengkap' => $this->input->post('nama_lengkap', true),
                    'username'     => $this->input->post('username', true),
                ];

                if ($this->input->post('password')) {
                    $data['password'] = password_hash($this->input->post('password'), PASSWORD_DEFAULT);
                }

                if ($this->users_model->update_user($id_user, $data)) {
                    $this->session->set_flashdata('message', '<div class="alert alert-success">Data user berhasil diupdate.</div>');
                } else {
                    $this->session->set_flashdata('error', '<div class="alert alert-danger">Gagal mengupdate user.</div>');
                }
                redirect('users');
            }
        }

        public function hapus($id_user)
        {
            if ($this->session->userdata('role_id') != 1) {
                $this->session->set_flashdata('error', '<div class="alert alert-danger">Anda tidak memiliki akses menghapus user!</div>');
                redirect('users');
            }

            if ($id_user == $this->session->userdata('id_user')) {
                $this->session->set_flashdata('error', '<div class="alert alert-danger">Anda tidak bisa menghapus akun Anda sendiri.</div>');
                redirect('users');
            }

            $target_user = $this->users_model->get_user_by_id($id_user);
            
            if ($target_user) {
                if ($target_user->role_id == 1) {
                    $this->session->set_flashdata('error', '<div class="alert alert-danger">Tidak dapat menghapus akun Owner Utama.</div>');
                    redirect('users');
                }
            }

            if ($this->users_model->delete_user($id_user)) {
                $this->session->set_flashdata('message', '<div class="alert alert-success">User berhasil dihapus.</div>');
            } else {
                $this->session->set_flashdata('error', '<div class="alert alert-danger">Gagal menghapus user.</div>');
            }
            redirect('users');
        }
    }