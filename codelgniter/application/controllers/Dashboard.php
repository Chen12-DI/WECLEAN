<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Dashboard extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        if (!$this->session->userdata('logged_in')) {
            redirect('auth/login');
        }
        $this->load->model('Dashboard_model');
    }

    public function index()
    {
        $data['judul'] = 'Dashboard Overview';
        
       
        $data['total_kas'] = $this->Dashboard_model->get_total_kas();
        
        
        $data['pendapatan_tahun_ini'] = $this->Dashboard_model->get_pendapatan_tahun_ini();
        $data['beban_tahun_ini'] = $this->Dashboard_model->get_beban_tahun_ini();
        $data['laba_tahun_ini'] = $data['pendapatan_tahun_ini'] - $data['beban_tahun_ini'];

   
        $data['riwayat_aktivitas'] = $this->Dashboard_model->get_riwayat_terbaru();

        $this->load->view('tamplates/header', $data);
        $this->load->view('dashboard/index', $data);
        $this->load->view('tamplates/footer');
    }
}