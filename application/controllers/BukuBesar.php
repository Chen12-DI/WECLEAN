

<?php
defined('BASEPATH') OR exit('No direct script access allowed');

use Dompdf\Dompdf;
use Dompdf\Options;

class BukuBesar extends CI_Controller {

    public $akun;    public $bukubesar_model;
    public $jurnal;
    public $input;
    public $session;

    public function __construct()
    {
        parent::__construct();
        date_default_timezone_set('Asia/Jakarta');
        
        if (!$this->session->userdata('logged_in')) {
            $this->session->set_flashdata('error', '<div class="alert alert-danger" role="alert">Anda harus login.</div>');
            redirect('auth/login');
        }
        
        $this->load->model('Akun_model', 'akun');
        $this->load->model('BukuBesar_model', 'bukubesar_model');
        $this->load->library('session');
        $this->load->helper('url');
    }

    private function _cek_format_tanggal($date) {
        
        return (bool)preg_match("/^[0-9]{4}-(0[1-9]|1[0-2])-(0[1-9]|[1-2][0-9]|3[0-1])$/", $date);
    }

    public function index()
    {
        $data['judul'] = 'Buku Besar';
        $data['nama_perusahaan'] = $this->session->userdata('nama_perusahaan'); 
        $data['list_akun'] = $this->akun->get_all(); 

        $this->load->view('tamplates/header', $data); 
        $this->load->view('bukubesar/index', $data); 
        $this->load->view('tamplates/footer');
    }

    public function cetak()
    {
        $id_akun = $this->input->post('id_tipeakun');
        $tgl_awal = $this->input->post('tgl_awal');
        $tgl_akhir = $this->input->post('tgl_akhir');

        // Validasi Tanggal Kosong
        if (empty($tgl_awal)) $tgl_awal = date('Y-m-01');
        if (empty($tgl_akhir)) $tgl_akhir = date('Y-m-d');

        if ($id_akun == 'all') {
             $data['akun'] = (object)['id_tipeakun' => 'all', 'nama_tipeakun' => 'SEMUA AKUN']; 
             $data['judul'] = 'Buku Besar: SEMUA AKUN';
        } else {
            $data['akun'] = $this->akun->get_by_id($id_akun);
            if (!$data['akun']) { $data['akun'] = (object)['nama_tipeakun' => '-']; }
            $data['judul'] = 'Buku Besar: ' . $data['akun']->nama_tipeakun;
        }

        $data['tgl_awal'] = $tgl_awal;
        $data['tgl_akhir'] = $tgl_akhir;
        
        $data['laporan'] = $this->bukubesar_model->get_bukubesar($id_akun, $tgl_awal, $tgl_akhir);
        
        $this->load->view('tamplates/header', $data);
        $this->load->view('bukubesar/hasil', $data); 
        $this->load->view('tamplates/footer');
    }
    
    
    public function cetak_pdf($param1 = 'all', $param2 = null, $param3 = null)
    {
      

        if ($this->_cek_format_tanggal($param1)) {
      
            $tgl_awal = $param1;
            $tgl_akhir = $param2;
            $id_akun = urldecode($param3); 
        } else {
         
            $id_akun = urldecode($param1);
            $tgl_awal = $param2;
            $tgl_akhir = $param3;
        }

       
        if (empty($tgl_awal) || $tgl_awal == 'null' || !strtotime($tgl_awal)) $tgl_awal = date('Y-m-01');
        if (empty($tgl_akhir) || $tgl_akhir == 'null' || !strtotime($tgl_akhir)) $tgl_akhir = date('Y-m-d');

        // --- LOGIKA DATA ---
        if ($id_akun == 'all' || empty($id_akun) || $id_akun == 'null') {
            $data['akun'] = (object)['id_tipeakun' => 'all', 'nama_tipeakun' => 'SEMUA AKUN']; 
            $data['judul'] = 'Buku Besar: SEMUA AKUN';
            $id_akun = 'all';
        } else {
            $data['akun'] = $this->akun->get_by_id($id_akun);
            if (!$data['akun']) {
                $data['akun'] = (object)['nama_tipeakun' => 'Akun Tidak Ditemukan'];
            }
            $data['judul'] = 'Buku Besar: ' . $data['akun']->nama_tipeakun;
        }
        
        $data['tgl_awal'] = $tgl_awal;
        $data['tgl_akhir'] = $tgl_akhir;
        $data['nama_perusahaan'] = $this->session->userdata('nama_perusahaan'); 
 
        $data['laporan'] = $this->bukubesar_model->get_bukubesar($id_akun, $tgl_awal, $tgl_akhir);

        // --- GENERATE PDF ---
        $html = $this->load->view('bukubesar/bb_pdf', $data, TRUE); 
       
        $options = new Options();
        $options->set('isRemoteEnabled', TRUE); 
        $options->set('defaultFont', 'Arial');
        $options->set('isHtml5ParserEnabled', true);

        $dompdf = new Dompdf($options);
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'portrait'); 
        
        $dompdf->render();

        // Bersihkan Buffer agar file tidak corrupt
        if (ob_get_length() > 0) {
            ob_end_clean();
        }

        $filename = 'Buku_Besar_' . $tgl_awal . '.pdf';
        $dompdf->stream($filename, array('Attachment' => 0)); 
    }
}