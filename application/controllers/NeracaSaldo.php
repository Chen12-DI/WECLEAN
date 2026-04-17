                    <?php
defined('BASEPATH') OR exit('No direct script access allowed');

use Dompdf\Dompdf;
use Dompdf\Options;

class NeracaSaldo extends CI_Controller {

    public $neracasaldo_model;
    public $session;
    public $input;

    public function __construct()
    {
        parent::__construct();
        if (!$this->session->userdata('logged_in')) {
            redirect('auth/login');
        }
        $this->load->model('NeracaSaldo_model', 'neracasaldo_model');
        $this->load->helper('url');
    }


    public function index() {
        $data['judul'] = 'Filter Neraca Saldo';
        $this->load->view('tamplates/header', $data); 
        $this->load->view('neracasaldo/index'); 
        $this->load->view('tamplates/footer'); 
    }

    public function cetak() {
        $tgl_awal = $this->input->post('tgl_awal');
        $tgl_akhir = $this->input->post('tgl_akhir');
        $data['judul'] = 'Neraca Saldo (Periode ' . date('d-m-Y', strtotime($tgl_awal)) . ' s/d ' . date('d-m-Y', strtotime($tgl_akhir)) . ')';
        $data['tgl_awal'] = $tgl_awal;
        $data['tgl_akhir'] = $tgl_akhir;
        $data['saldo'] = $this->neracasaldo_model->get_all_saldo($tgl_awal, $tgl_akhir);
        $this->load->view('tamplates/header', $data);
        $this->load->view('neracasaldo/hasil', $data);
        $this->load->view('tamplates/footer'); 
    }

    public function cetak_pdf($tgl_awal, $tgl_akhir) {
        $data['judul'] = 'Neraca Saldo (Periode ' . date('d-m-Y', strtotime($tgl_awal)) . ' s/d ' . date('d-m-Y', strtotime($tgl_akhir)) . ')';
        $data['tgl_awal'] = $tgl_awal;
        $data['tgl_akhir'] = $tgl_akhir;
        $data['saldo'] = $this->neracasaldo_model->get_all_saldo($tgl_awal, $tgl_akhir);

        $session_name = $this->session->userdata('nama_perusahaan');
        $data['nama_perusahaan'] = $session_name ? $session_name : config_item('nama_perusahaan');

        $html = $this->load->view('neracasaldo/hasil_pdf', $data, true); 
        $options = new Options();
        $options->set('isRemoteEnabled', TRUE); 
        $options->set('defaultFont', 'Arial');
        $dompdf = new Dompdf($options);
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'portrait'); 
        $dompdf->render();
        $filename = 'Neraca_Saldo_' . $tgl_awal . '.pdf';
        $dompdf->stream($filename, array('Attachment' => 0)); 
    }



    public function laba_rugi() {
        $data['judul'] = 'Filter Laporan Laba Rugi';
        $this->load->view('tamplates/header', $data);
        $this->load->view('neracasaldo/filter_laba_rugi'); 
        $this->load->view('tamplates/footer');
    }
    
    public function cetak_laba_rugi() {
        $tgl_awal = $this->input->post('tgl_awal');
        $tgl_akhir = $this->input->post('tgl_akhir');
        $data['judul'] = 'Laporan Laba Rugi (Periode ' . date('d-m-Y', strtotime($tgl_awal)) . ' s/d ' . date('d-m-Y', strtotime($tgl_akhir)) . ')';
        $data['tgl_awal'] = $tgl_awal;
        $data['tgl_akhir'] = $tgl_akhir; 
        $data['laba'] = $this->neracasaldo_model->get_laba_rugi($tgl_awal, $tgl_akhir);
        $this->load->view('tamplates/header', $data);
        $this->load->view('neracasaldo/laba_rugi', $data); 
        $this->load->view('tamplates/footer');
    }

    public function cetak_laba_rugi_pdf($tgl_awal, $tgl_akhir) {
        $data['judul'] = 'Laporan Laba Rugi (Periode ' . date('d-m-Y', strtotime($tgl_awal)) . ' s/d ' . date('d-m-Y', strtotime($tgl_akhir)) . ')';
        $data['tgl_awal'] = $tgl_awal;
        $data['tgl_akhir'] = $tgl_akhir;
        $data['laba'] = $this->neracasaldo_model->get_laba_rugi($tgl_awal, $tgl_akhir);
        
        $session_name = $this->session->userdata('nama_perusahaan');
        $data['nama_perusahaan'] = $session_name ? $session_name : config_item('nama_perusahaan');

        $html = $this->load->view('neracasaldo/laba_rugi_pdf', $data, true); 
        $options = new Options();
        $options->set('isRemoteEnabled', TRUE); 
        $options->set('defaultFont', 'Arial');
        $dompdf = new Dompdf($options);
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->render();
        $filename = 'Laba_Rugi_' . $tgl_awal . '.pdf';
        $dompdf->stream($filename, array('Attachment' => 0)); 
    }

    

    public function perubahan_modal() {
        $data['judul'] = 'Filter Perubahan Modal';
        $this->load->view('tamplates/header', $data);
        $this->load->view('neracasaldo/filter_perubahan_modal'); 
        $this->load->view('tamplates/footer');
    }

    public function cetak_perubahan_modal() {
        $tgl_awal = $this->input->post('tgl_awal');
        $tgl_akhir = $this->input->post('tgl_akhir');
        $data['judul'] = 'Laporan Perubahan Modal';
        $data['tgl_awal'] = $tgl_awal;
        $data['tgl_akhir'] = $tgl_akhir;
        $data['modal'] = $this->neracasaldo_model->get_perubahan_modal($tgl_awal, $tgl_akhir);
        $this->load->view('tamplates/header', $data);
        $this->load->view('neracasaldo/perubahan_modal', $data); 
        $this->load->view('tamplates/footer');
    }

    public function cetak_perubahan_modal_pdf($tgl_awal, $tgl_akhir) {
        $data['judul'] = 'Laporan Perubahan Modal';
        $data['tgl_awal'] = $tgl_awal;
        $data['tgl_akhir'] = $tgl_akhir;
        $data['modal'] = $this->neracasaldo_model->get_perubahan_modal($tgl_awal, $tgl_akhir);
        
        $session_name = $this->session->userdata('nama_perusahaan');
        $data['nama_perusahaan'] = $session_name ? $session_name : config_item('nama_perusahaan');

        $html = $this->load->view('neracasaldo/perubahan_modal_pdf', $data, true); 
        $options = new Options();
        $options->set('isRemoteEnabled', TRUE); 
        $options->set('defaultFont', 'Arial');
        $dompdf = new Dompdf($options);
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'portrait'); 
        $dompdf->render();
        $filename = 'Perubahan_Modal_' . $tgl_awal . '.pdf';
        $dompdf->stream($filename, array('Attachment' => 0)); 
    }

   

    public function neraca() {
        $data['judul'] = 'Filter Neraca (Posisi Keuangan)';
        $this->load->view('tamplates/header', $data);
        $this->load->view('neracasaldo/filter_neraca'); 
        $this->load->view('tamplates/footer');
    }

    public function cetak_neraca() {
        $tgl_awal = $this->input->post('tgl_awal');
        $tgl_akhir = $this->input->post('tgl_akhir');
        $data['judul'] = 'Laporan Neraca (Posisi Keuangan)';
        $data['tgl_awal'] = $tgl_awal;
        $data['tgl_akhir'] = $tgl_akhir;
        
        $data['semua_akun'] = $this->neracasaldo_model->get_all_saldo($tgl_awal, $tgl_akhir);
        $data_modal = $this->neracasaldo_model->get_perubahan_modal($tgl_awal, $tgl_akhir);
        $data['modal_akhir'] = $data_modal['modal_akhir'];
        
        $this->load->view('tamplates/header', $data);
        $this->load->view('neracasaldo/neraca', $data); 
        $this->load->view('tamplates/footer');
    }

    public function cetak_neraca_pdf($tgl_awal, $tgl_akhir) {
        $data['judul'] = 'Laporan Neraca (Posisi Keuangan)';
        $data['tgl_awal'] = $tgl_awal;
        $data['tgl_akhir'] = $tgl_akhir;
        
        $data['semua_akun'] = $this->neracasaldo_model->get_all_saldo($tgl_awal, $tgl_akhir);
        $data_modal = $this->neracasaldo_model->get_perubahan_modal($tgl_awal, $tgl_akhir);
        $data['modal_akhir'] = $data_modal['modal_akhir'];
        
        $session_name = $this->session->userdata('nama_perusahaan');
        $data['nama_perusahaan'] = $session_name ? $session_name : config_item('nama_perusahaan');

        $html = $this->load->view('neracasaldo/neraca_pdf', $data, true); 
        
        $options = new Options();
        $options->set('isRemoteEnabled', TRUE); 
        $options->set('defaultFont', 'Arial');
        $dompdf = new Dompdf($options);
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'portrait'); 
        $dompdf->render();
        $filename = 'Neraca_' . $tgl_awal . '.pdf';
        $dompdf->stream($filename, array('Attachment' => 0)); 
    }
}