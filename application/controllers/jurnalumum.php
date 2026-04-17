                                                                            <?php
defined('BASEPATH') OR exit('No direct script access allowed');


use Dompdf\Dompdf;
use Dompdf\Options;

class Jurnalumum extends CI_Controller {

    public $jurnal;
    public $akun;
    public $session;
    public $form_validation;
    public $input;

    public function __construct()
    {
        parent::__construct();
        
        if (!$this->session->userdata('logged_in')) {
            $this->session->set_flashdata('error', '<div class="alert alert-danger" role="alert">Anda harus login untuk mengakses halaman ini.</div>');
            redirect('auth/login');
        }

        $this->load->model('Jurnalumum_model', 'jurnal');
        $this->load->model('Akun_model', 'akun'); 
        $this->load->library('form_validation');
        $this->load->helper('url');
        $this->load->helper('form');
    }

   
    public function index()
    {
        $data['judul'] = 'Data Jurnal Umum';
        $data['list_jurnal'] = $this->jurnal->get_all(); 

        $this->load->view('tamplates/header', $data);
        $this->load->view('jurnal/index', $data);
        $this->load->view('tamplates/footer');
    }

    
    public function tambah()
    {
        $data['judul'] = 'Tambah Jurnal Umum (Double Entry)';
        $data['list_akun'] = $this->akun->get_all(); 

        $this->load->view('tamplates/header', $data);
        $this->load->view('jurnal/form_tambah', $data); 
        $this->load->view('tamplates/footer');
    }

   
    public function aksi_tambah()
    {
        $this->form_validation->set_rules('tanggal', 'Tanggal', 'required');
        $this->form_validation->set_rules('keterangan', 'Keterangan', 'required');
        $this->form_validation->set_rules('akun_debit', 'Akun Debit', 'required');
        $this->form_validation->set_rules('akun_kredit', 'Akun Kredit', 'required');
        $this->form_validation->set_rules('nominal', 'Nominal', 'required|numeric|greater_than[0]');

        if ($this->input->post('akun_debit') == $this->input->post('akun_kredit')) {
            $this->session->set_flashdata('error', '<div class="alert alert-danger" role="alert">Akun Debit dan Kredit tidak boleh sama!</div>');
            $this->tambah();
            return;
        }

        if ($this->form_validation->run() == FALSE) {
            $this->tambah(); 
        } else {
            $tanggal = $this->input->post('tanggal');
            $keterangan = $this->input->post('keterangan');
            $nominal = $this->input->post('nominal');
            $akun_debit = $this->input->post('akun_debit');
            $akun_kredit = $this->input->post('akun_kredit');

            $data_debit = [
                'tanggal' => $tanggal,
                'id_tipeakun' => $akun_debit,
                'keterangan' => $keterangan,
                'debit' => $nominal,
                'kredit' => 0,
            ];
            $data_kredit = [
                'tanggal' => $tanggal,
                'id_tipeakun' => $akun_kredit,
                'keterangan' => $keterangan,
                'debit' => 0,
                'kredit' => $nominal,
            ];

            $this->jurnal->insert_data($data_debit);
            $this->jurnal->insert_data($data_kredit);

            $this->session->set_flashdata('message', '<div class="alert alert-success" role="alert">Jurnal (2 baris) berhasil ditambahkan!</div>');
            redirect('jurnalumum');
        }
    }
    
    
    public function edit($id)
    {
        $data['judul'] = 'Edit Entri Jurnal';
        $data['jurnal'] = $this->jurnal->get_by_id($id);
        $data['list_akun'] = $this->akun->get_all(); 

        $this->load->view('tamplates/header', $data);
        $this->load->view('jurnal/form_edit', $data);
        $this->load->view('tamplates/footer');
    }
    
   
    public function aksi_update()
    {
        $id = $this->input->post('id_jurnal');
        $this->form_validation->set_rules('tanggal', 'Tanggal', 'required');
        $this->form_validation->set_rules('id_tipeakun', 'Akun', 'required');
        $this->form_validation->set_rules('keterangan', 'Keterangan', 'required');

        if ($this->form_validation->run() == FALSE) {
            $this->edit($id);
        } else {
            $data = [
                'tanggal' => $this->input->post('tanggal'),
                'id_tipeakun' => $this->input->post('id_tipeakun'),
                'keterangan' => $this->input->post('keterangan'),
                'debit' => $this->input->post('debit') ? $this->input->post('debit') : 0,
                'kredit' => $this->input->post('kredit') ? $this->input->post('kredit') : 0,
            ];

            $this->jurnal->update_data($id, $data);
            $this->session->set_flashdata('message', '<div class="alert alert-success" role="alert">Data berhasil diupdate!</div>');
            redirect('jurnalumum');
        }
    }

    
    public function hapus($id)
    {
        $this->jurnal->delete_data($id);
        $this->session->set_flashdata('message', '<div class="alert alert-success" role="alert">Data berhasil dihapus!</div>');
        redirect('jurnalumum');
    }

    public function laporan()
    {
        $data['judul'] = 'Laporan Jurnal Umum';
        $this->load->view('tamplates/header', $data);
        $this->load->view('laporan/form_laporan'); 
        $this->load->view('tamplates/footer');
    }

    public function cetak_laporan()
    {
        $tgl_awal = $this->input->post('tgl_awal');
        $tgl_akhir = $this->input->post('tgl_akhir');
        $data['judul'] = 'Laporan Jurnal Umum';
        $data['tgl_awal'] = $tgl_awal;
        $data['tgl_akhir'] = $tgl_akhir;
        $data['list_jurnal'] = $this->jurnal->get_by_date_range($tgl_awal, $tgl_akhir);
        $data['totals'] = $this->jurnal->get_totals_by_date_range($tgl_awal, $tgl_akhir);
        
        $this->load->view('tamplates/header', $data);
        $this->load->view('laporan/hasil_laporan', $data);
        $this->load->view('tamplates/footer');
    }

    public function cetak_pdf($tgl_awal, $tgl_akhir)
    {
        $data['judul'] = 'Laporan Jurnal Umum';
        $data['tgl_awal'] = $tgl_awal;
        $data['tgl_akhir'] = $tgl_akhir;
        $data['list_jurnal'] = $this->jurnal->get_by_date_range($tgl_awal, $tgl_akhir);
        $data['totals'] = $this->jurnal->get_totals_by_date_range($tgl_awal, $tgl_akhir);
        $data['nama_perusahaan'] = $this->session->userdata('nama_perusahaan');

        $html = $this->load->view('laporan/hasil_pdf', $data, true); 
        $options = new Options();
        $options->set('isRemoteEnabled', TRUE); 
        $options->set('defaultFont', 'Arial');
        $dompdf = new Dompdf($options);
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'portrait'); 
        $dompdf->render();
        $filename = 'Laporan_Jurnal_Umum_' . $tgl_awal . '_sd_' . $tgl_akhir . '.pdf';
        $dompdf->stream($filename, array('Attachment' => 0)); 
    }
}