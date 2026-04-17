<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Payment extends CI_Controller {

    public function __construct() {
        parent::__construct();
        date_default_timezone_set('Asia/Jakarta');
        $this->load->model('M_pesanan');

    }

    public function checkout($id) {
        $data['p'] = $this->M_pesanan->get_pesanan_by_id($id);

        if(!$data['p']) {
            show_404();
        }

        $qr_content = "Membayar Tagihan Laundry #" . $data['p']->id . " - Rp " . $data['p']->total_bayar;
        $qr_url = "https://api.qrserver.com/v1/create-qr-code/?size=200x200&data=" . urlencode($qr_content);

        echo '
        <div class="main-content" style="display:flex; justify-content:center; align-items:center; min-height:80vh; background:#f4f7f6;">
            <div style="background:white; padding:40px; border-radius:20px; box-shadow:0 15px 30px rgba(0,0,0,0.1); text-align:center; max-width:450px; width:100%;">

                <h3 style="color:#333; margin-bottom:5px; font-size:20px; font-weight:bold;">TAGIHAN LAUNDRY</h3>
                <p style="color:#666; font-size:14px;">Order #'.$data['p']->id.' - '.$data['p']->nama_pelanggan.'</p>

                <div style="margin: 25px 0;">
                    <div style="display:inline-block; padding:10px; border:2px dashed #2C7BE5; border-radius:10px;">
                        <img src="'.$qr_url.'" alt="QRIS Code" style="width:200px; height:200px;">
                    </div>
                    <p style="margin-top:10px; font-size:12px; color:#888;">Scan QRIS di atas untuk membayar</p>
                </div>

                <div style="background:#f0f9ff; padding:15px; border-radius:10px; margin-bottom:25px;">
                    <p style="font-size:12px; color:#555; margin-bottom:5px;">Total Pembayaran</p>
                    <h2 style="color:#2C7BE5; font-size:28px; margin:0; font-weight:bold;">Rp '.number_format($data['p']->total_bayar, 0, ',', '.').'</h2>
                </div>

                                <form action="'.base_url('payment/process_payment_via_csharp').'" method="POST" onsubmit="return confirm(\'Apakah Anda yakin sudah melakukan transfer?\');">
                    <input type="hidden" name="order_id" value="'.$data['p']->id.'">
                    <input type="hidden" name="amount" value="'.$data['p']->total_bayar.'">
                    <input type="hidden" name="customer_name" value="'.$data['p']->nama_pelanggan.'">

                    <button type="submit" style="background:#27ae60; color:white; padding:15px 0; border:none; border-radius:10px; font-size:16px; cursor:pointer; width:100%; font-weight:bold; transition:transform 0.2s; box-shadow:0 4px 10px rgba(39,174,96,0.3);">
                        <i class="fas fa-check-circle"></i> SAYA SUDAH BAYAR
                    </button>
                </form>

                <div style="margin-top:20px;">
                    <a href="'.base_url('web_cus/cek_status').'" style="color:#999; text-decoration:none; font-size:13px;">&larr; Kembali ke Cek Resi</a>
                </div>
            </div>
        </div>
        ';


    }

    public function process_payment_via_csharp() {
        $order_id = $this->input->post('order_id');
        $amount = $this->input->post('amount');
        $customer_name = $this->input->post('customer_name');

        $data_to_send = json_encode([
            "OrderId" => (int)$order_id,
            "Amount" => (float)$amount,
            "CustomerName" => $customer_name
        ]);

        $url_csharp = "http://127.0.0.1:9000/gateway/bayar";

        $ch = curl_init($url_csharp);
        curl_setopt($ch, CURLOPT_CUSTOMREQUEST, "POST");
        curl_setopt($ch, CURLOPT_POSTFIELDS, $data_to_send);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, array(
            'Content-Type: application/json',
            'Content-Length: ' . strlen($data_to_send))
        );

        $result = curl_exec($ch);
        $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $error_msg = curl_error($ch);
        curl_close($ch);

        if ($http_code == 200 || $http_code == 201) {
            $response = json_decode($result);
          $trx_id = $response->transaction_id ?? 'TRX-AUTO';

            $data_update = [
                'status' => 'LUNAS',
                'tgl_update' => date('Y-m-d H:i:s')
            ];
            $this->M_pesanan->update_transaksi($order_id, $data_update);

            $this->_catat_jurnal_otomatis($order_id, $amount);

            $this->_show_success_page($order_id, $trx_id);

        } else {

            echo '
            <div class="main-content" style="padding:50px; text-align:center;">
                <div style="background:#fff; padding:40px; border-radius:10px; max-width:600px; margin:0 auto; border-left:5px solid red; box-shadow:0 5px 15px rgba(0,0,0,0.05);">
                    <h2 style="color:red;">Gagal Menghubungi API Gateway</h2>
                    <p style="margin-top:10px; color:#555;">Pastikan <b>OCELOT (Port 9000)</b> dan <b>PaymentService (Port 5209)</b> berjalan.</p>

                    <div style="background:#f8d7da; color:#721c24; padding:15px; margin:20px 0; border-radius:5px; text-align:left; font-family:monospace; font-size:12px;">
                        <strong>Target URL:</strong> '.$url_csharp.'<br>
                        <strong>HTTP Code:</strong> '.$http_code.'<br>
                        <strong>Error:</strong> '.($error_msg ? $error_msg : 'Connection Refused').'<br>
                    </div>

                    <a href="'.base_url('payment/checkout/'.$order_id).'" class="btn btn-secondary" style="background:#6c757d; color:white; padding:10px 20px; text-decoration:none; border-radius:5px;">Coba Lagi</a>
                </div>
            </div>';

        }
    }

    private function _show_success_page($order_id, $trx_id) {

        echo '
        <div class="main-content" style="display:flex; justify-content:center; align-items:center; min-height:80vh; background:#f4f7f6;">
            <div style="background:white; padding:50px; border-radius:20px; box-shadow:0 15px 30px rgba(0,0,0,0.1); text-align:center; max-width:500px;">
                <div style="color:#27ae60; font-size:60px; margin-bottom:20px;">
                    <i class="fas fa-check-circle"></i>
                </div>
                <h2 style="color:#333; font-weight:bold;">PEMBAYARAN BERHASIL!</h2>
                <p style="color:#666; margin-top:10px;">Terima kasih, pembayaran Anda telah kami terima.</p>
                <p style="font-size:12px; color:#999;">Processed via API Gateway</p>

                <div style="background:#f9f9f9; padding:15px; margin:20px 0; border-radius:8px; font-family:monospace; font-size:14px; color:#555;">
                    Kode Transaksi: <strong>'.$trx_id.'</strong>
                </div>

                <a href="'.base_url('web_cus/cek_status').'" style="background:#2C7BE5; color:white; padding:12px 30px; border-radius:50px; text-decoration:none; font-weight:bold; display:inline-block;">
                    Lihat Status Pesanan
                </a>
            </div>
        </div>
        ';

    }

    private function _catat_jurnal_otomatis($order_id, $nominal) {
        if($nominal <= 0) return false;

        $tgl = date('Y-m-d');
        $waktu = date('Y-m-d H:i:s');
        $ket = "Pendapatan Laundry (Auto) - Order #" . $order_id;

        $pesanan = $this->db->get_where('pesanan', ['id' => $order_id])->row();

        $id_perusahaan = 1; 

        if ($pesanan && isset($pesanan->id_perusahaan)) {
            $id_perusahaan = $pesanan->id_perusahaan;
        } else {
            log_message('warning', "ID Perusahaan tidak ditemukan di data pesanan. Menggunakan ID Perusahaan default: 1.");
        }
        
        log_message('info', "Jurnal Otomatis: Order $order_id, Nominal $nominal, ID Perusahaan $id_perusahaan");

        if ($this->db->table_exists('t_jurnal')) {
            $insert_debit = $this->db->insert('t_jurnal', [
                'tanggal' => $tgl,
                'id_tipeakun' => '101',
                'keterangan' => $ket,
                'debit' => $nominal,
                'kredit' => 0,
                'id_perusahaan' => $id_perusahaan 
            ]);

            if (!$insert_debit) {
                log_message('error', 'Gagal insert debit jurnal: ' . $this->db->error()['message']);
            }

            $insert_kredit = $this->db->insert('t_jurnal', [
                'tanggal' => $tgl,
                'id_tipeakun' => '401',
                'keterangan' => $ket,
                'debit' => 0,
                'kredit' => $nominal,
                'id_perusahaan' => $id_perusahaan 
            ]);

            if (!$insert_kredit) {
                log_message('error', 'Gagal insert kredit jurnal: ' . $this->db->error()['message']);
            }

            log_message('info', "Jurnal berhasil dicatat untuk Order $order_id");
        } else {
            log_message('error', 'Tabel t_jurnal tidak ada');
        }

        if ($this->db->table_exists('t_riwayat')) {
            $data_riwayat = [
                'tanggal_jam' => $waktu,
                'aksi' => 'SYSTEM',
                'keterangan' => 'Jurnal Otomatis: ' . $ket,
                'user_pelaku' => 'System (Payment Gateway)'
            ];
            $insert_riwayat = $this->db->insert('t_riwayat', $data_riwayat);

            if (!$insert_riwayat) {
                log_message('error', 'Gagal insert riwayat: ' . $this->db->error()['message']);
            }
        } else {
            log_message('error', 'Tabel t_riwayat tidak ada');
        }

        return true;
    }
}
