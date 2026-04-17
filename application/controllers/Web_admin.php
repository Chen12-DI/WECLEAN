<?php
defined('BASEPATH') OR exit('No direct script access allowed');


use Dompdf\Dompdf;
use Dompdf\Options;

class Web_admin extends CI_Controller {

    public function __construct() {
        parent::__construct();
        
    
        date_default_timezone_set('Asia/Jakarta');
        
       
        $this->load->model('M_pesanan');
        
        if(!$this->session->userdata('logged_in')){
            $this->session->set_flashdata('error', 'Silakan login terlebih dahulu!'); 
            redirect('auth/login');
        }
    }

    public function index() {
        $data['judul'] = 'Dashboard Admin';
        $data['pesanan'] = $this->M_pesanan->get_all_pesanan();

        $this->load->view('tamplates/header', $data);
        $this->load->view('admin/dashboard', $data); 
        $this->load->view('tamplates/footer');
    }

   
    public function proses_hitung() {
        $id = $this->input->post('id');
        $berat_kg = $this->input->post('berat_kg'); 
        $status = $this->input->post('status');

      
        if ($berat_kg === '' || !is_numeric($berat_kg) || $berat_kg < 0) { 
            $this->session->set_flashdata('error', 'Gagal! Berat harus berupa angka valid (Contoh: 5 atau 5.5).');
            redirect('web_admin');
            return;
        }

       
        $harga_per_kg = 6000; 
        $total_bayar = $berat_kg * $harga_per_kg;

       
        $data_update = [
            'berat_kg' => $berat_kg,
            'total_bayar' => $total_bayar,
            'status' => $status, 
            'tgl_update' => date('Y-m-d H:i:s')
        ];

        $update = $this->M_pesanan->update_transaksi($id, $data_update);
        
        if($update) {
            $this->session->set_flashdata('pesan', 'Sukses! Berat: '.$berat_kg.' Kg. Total: Rp '.number_format($total_bayar,0,',','.').'. Status: '.$status);
            

            if($status == 'LUNAS' || $status == 'Diambil') {
                $this->_auto_jurnal_lunas($id, $total_bayar);
            }
        } else {
            $this->session->set_flashdata('error', 'Gagal update database.');
        }
        
        redirect('web_admin');
    }


    public function update_status() {
        $id = $this->input->post('id');
        $status = $this->input->post('status');
        
        $data_update = [
            'status' => $status,
            'tgl_update' => date('Y-m-d H:i:s')
        ];

        $this->M_pesanan->update_transaksi($id, $data_update);
        
    
        if($status == 'LUNAS' || $status == 'Diambil') {
            $pesanan = $this->M_pesanan->get_pesanan_by_id($id);
            if($pesanan && $pesanan->total_bayar > 0) {
                $this->_auto_jurnal_lunas($id, $pesanan->total_bayar);
                $this->session->set_flashdata('pesan', 'Status LUNAS. Jurnal Pendapatan otomatis dicatat!');
            } else {
                $this->session->set_flashdata('pesan', 'Status LUNAS, tapi Jurnal GAGAL (Harga belum dihitung).');
            }
        } else {
            $this->session->set_flashdata('pesan', 'Status berhasil diupdate menjadi: ' . $status);
        }

        redirect('web_admin');
    }
    
  
    public function send_for_payment($id) {
        $pesanan = $this->M_pesanan->get_pesanan_by_id($id);
        
        if($pesanan->total_bayar <= 0) {
            $this->session->set_flashdata('error', 'Hitung dulu total biayanya sebelum bayar!');
            redirect('web_admin');
            return;
        }

      
        redirect('payment/checkout/' . $id);
    }

    public function payment_success_callback($id) {
     
        $data_update = [
            'status' => 'LUNAS',
            'tgl_update' => date('Y-m-d H:i:s')
        ];
        $this->M_pesanan->update_transaksi($id, $data_update);

      
        $pesanan = $this->M_pesanan->get_pesanan_by_id($id);

        $this->_auto_jurnal_lunas($id, $pesanan->total_bayar);

        $this->session->set_flashdata('pesan', 'Pembayaran Diterima! Status LUNAS & Jurnal Tercatat.');
        redirect('web_admin');
    }

    
    private function _auto_jurnal_lunas($id_pesanan, $nominal) {
        if($nominal <= 0) return;

        $tgl = date('Y-m-d');
        $ket = "Pendapatan Laundry (Auto) - Order #" . $id_pesanan;

      
        $this->db->insert('t_jurnal', [
            'tanggal' => $tgl,
            'id_tipeakun' => '101', 
            'keterangan' => $ket,
            'debit' => $nominal,
            'kredit' => 0
        ]);

       
        $this->db->insert('t_jurnal', [
            'tanggal' => $tgl,
            'id_tipeakun' => '401', 
            'keterangan' => $ket,
            'debit' => 0,
            'kredit' => $nominal
        ]);
    }

    public function input_detail($id) {
        $this->session->set_flashdata('pesan', 'Silakan input Berat langsung di tabel dashboard.');
        redirect('web_admin');
    }

    public function hapus($id) {
        $this->M_pesanan->hapus_pesanan($id);
        $this->session->set_flashdata('pesan', 'Data pesanan berhasil dihapus.');
        redirect('web_admin');
    }

    public function cetak_nota($id) {
        $data['p'] = $this->M_pesanan->get_pesanan_by_id($id);
        
        if (!$data['p']) { show_404(); }

       
        $html = $this->load->view('admin/cetak_nota', $data, true);

   
        $options = new Options();
        $options->set('isRemoteEnabled', TRUE); 
        $options->set('defaultFont', 'Courier'); 

        $dompdf = new Dompdf($options);
        $dompdf->loadHtml($html);

      
        $customPaper = array(0, 0, 227, 500); 
        $dompdf->setPaper($customPaper, 'portrait'); 

        $dompdf->render();
        $dompdf->stream("Struk_Laundry_#".$id.".pdf", array("Attachment" => 0));
    }


    public function riwayat() {
        $data['judul'] = 'Riwayat Transaksi';
        
       
        $data['riwayat'] = $this->M_pesanan->get_riwayat_transaksi();

   
        $total_omset = 0;
        if(!empty($data['riwayat'])) {
            foreach($data['riwayat'] as $r) {
                if ($r->status != 'Dibatalkan') { 
                    $total_omset += $r->total_bayar;
                }
            }
        }
        $data['total_omset'] = $total_omset;

        $this->load->view('tamplates/header', $data);
        $this->load->view('admin/riwayat', $data); 
        $this->load->view('tamplates/footer');
    }

}