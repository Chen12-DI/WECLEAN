<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Web_cus extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('M_pesanan');
    }

    public function index() {
        $data['judul'] = 'Beranda - WeClean';
        $this->load->view('hcus/header', $data);
        $this->load->view('pages/beranda');
        $this->load->view('hcus/footer');
    }

    public function tentang() {
        $data['judul'] = 'Tentang Kami - WeClean';
        $this->load->view('hcus/header', $data);
        $this->load->view('pages/tentang');
        $this->load->view('hcus/footer');
    }

    public function layanan() {
        $data['judul'] = 'Layanan & Harga - WeClean';
        $this->load->view('hcus/header', $data);
        $this->load->view('pages/layanan');
        $this->load->view('hcus/footer');
    }

    public function cek_status() {
        $data['judul'] = 'Cek Status Cucian';
        
        $nomor_hp = $this->input->post('kode_resi');
        
        if($nomor_hp) {
            $data['hasil_tracking'] = $this->M_pesanan->cari_resi($nomor_hp);
        } else {
            $data['hasil_tracking'] = null;
        }

        $this->load->view('hcus/header', $data);
        $this->load->view('pages/cek_status', $data); 
        $this->load->view('hcus/footer');
    }

    public function pesan() {
        $data['judul'] = 'Formulir Pemesanan';
        $this->load->view('hcus/header', $data);
        $this->load->view('pages/form_pesan'); 
        $this->load->view('hcus/footer');
    }

    public function proses_pesan() {
        $data = [
            'nama_pelanggan' => $this->input->post('nama', TRUE),
            'no_hp'          => $this->input->post('no_hp', TRUE),
            'alamat'         => $this->input->post('alamat', TRUE),
            'jenis_layanan'  => $this->input->post('layanan', TRUE),
            'berat_kg'       => $this->input->post('berat') ? $this->input->post('berat') : 0, 
            'status'         => 'Pending',
            'tanggal_pesan'  => date('Y-m-d H:i:s')
        ];

        if ($this->M_pesanan->insert_pesanan($data)) {
            $this->session->set_flashdata('pesan', 'sukses');
        } else {
            $this->session->set_flashdata('pesan', 'gagal');
        }

        redirect('web_cus/pesan');
    }
}