<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class NeracaSaldo_model extends CI_Model {

    private $id_perusahaan; 
    public function __construct()
    {
        parent::__construct();
        $this->id_perusahaan = $this->session->userdata('id_perusahaan');
    }

    private function get_saldo_awal_akun($id_tipeakun, $tgl_awal)
    {
        $this->db->select('saldo_awal_debit, saldo_awal_kredit');
        $this->db->from('t_saldo_awal');
        $this->db->where('id_tipeakun', $id_tipeakun);
        $this->db->where('id_perusahaan', $this->id_perusahaan); 
        $query_sa = $this->db->get()->row();
        
        $sa_debit = $query_sa ? $query_sa->saldo_awal_debit : 0;
        $sa_kredit = $query_sa ? $query_sa->saldo_awal_kredit : 0;

        $this->db->select('SUM(debit) as mutasi_debit, SUM(kredit) as mutasi_kredit');
        $this->db->from('t_jurnal');
        $this->db->where('id_tipeakun', $id_tipeakun);
        $this->db->where('id_perusahaan', $this->id_perusahaan); 
        $this->db->where('tanggal <', $tgl_awal);
        $query_mutasi = $this->db->get()->row();

        $mutasi_debit = $query_mutasi ? $query_mutasi->mutasi_debit : 0;
        $mutasi_kredit = $query_mutasi ? $query_mutasi->mutasi_kredit : 0;

        return [
            'debit' => $sa_debit + $mutasi_debit,
            'kredit' => $sa_kredit + $mutasi_kredit
        ];
    }

    public function get_all_saldo($tgl_awal, $tgl_akhir)
    {
        $query_akun = $this->db->get('t_tipeakun')->result();
        $final_saldo = [];
        $total_debit_ns = 0;
        $total_kredit_ns = 0;

        foreach ($query_akun as $akun) {
            $saldo_awal = $this->get_saldo_awal_akun($akun->id_tipeakun, $tgl_awal);

            $this->db->select('SUM(debit) as debit, SUM(kredit) as kredit');
            $this->db->from('t_jurnal');
            $this->db->where('id_tipeakun', $akun->id_tipeakun);
            $this->db->where('id_perusahaan', $this->id_perusahaan); 
            $this->db->where('tanggal >=', $tgl_awal);
            $this->db->where('tanggal <=', $tgl_akhir);
            $transaksi = $this->db->get()->row();
            
            $periode_debit = $transaksi ? $transaksi->debit : 0;
            $periode_kredit = $transaksi ? $transaksi->kredit : 0;
            $total_debit_akun = $saldo_awal['debit'] + $periode_debit;
            $total_kredit_akun = $saldo_awal['kredit'] + $periode_kredit;
            $selisih = $total_debit_akun - $total_kredit_akun;
            $saldo_akhir_debit = 0;
            $saldo_akhir_kredit = 0;
            if ($akun->saldo_normal == 'D') { $saldo_akhir_debit = $selisih; } 
            else { $saldo_akhir_kredit = -$selisih; }
            if ($saldo_akhir_debit < 0) { $saldo_akhir_kredit += abs($saldo_akhir_debit); $saldo_akhir_debit = 0; } 
            elseif ($saldo_akhir_kredit < 0) { $saldo_akhir_debit += abs($saldo_akhir_kredit); $saldo_akhir_kredit = 0; }
            
            if ($saldo_akhir_debit != 0 || $saldo_akhir_kredit != 0) {
                $total_debit_ns += $saldo_akhir_debit;
                $total_kredit_ns += $saldo_akhir_kredit;
                $final_saldo[] = (object) [
                    'id_tipeakun' => $akun->id_tipeakun, 'nama_tipeakun' => $akun->nama_tipeakun,
                    'saldo_normal' => $akun->saldo_normal, 'debit_ns' => $saldo_akhir_debit, 'kredit_ns' => $saldo_akhir_kredit,
                ];
            }
        }
        return ['list' => $final_saldo, 'total_debit' => $total_debit_ns, 'total_kredit' => $total_kredit_ns];
    }
    public function get_laba_rugi($tgl_awal, $tgl_akhir)
    {
        $sql = "
            SELECT 
                a.id_tipeakun, a.nama_tipeakun, a.saldo_normal,
                COALESCE(SUM(j.debit), 0) AS total_debit,
                COALESCE(SUM(j.kredit), 0) AS total_kredit
            FROM t_tipeakun a
            LEFT JOIN t_jurnal j ON a.id_tipeakun = j.id_tipeakun 
                AND j.tanggal BETWEEN ? AND ?
                AND j.id_perusahaan = ? 
            WHERE a.id_tipeakun BETWEEN 400 AND 599
            GROUP BY a.id_tipeakun, a.nama_tipeakun, a.saldo_normal
            ORDER BY a.id_tipeakun ASC
        ";
        
        $query = $this->db->query($sql, array($tgl_awal, $tgl_akhir, $this->id_perusahaan)); 
        $results = $query->result();
        
        $pendapatan = 0; $beban = 0;
        foreach ($results as $row) {
            $selisih = $row->total_debit - $row->total_kredit;
            if ($row->saldo_normal == 'K') { $pendapatan += -$selisih; } 
            else { $beban += $selisih; }
        }
        return ['pendapatan' => $pendapatan, 'beban' => $beban, 'laba_bersih' => $pendapatan - $beban, 'list' => $results];
    }
    
    public function get_perubahan_modal($tgl_awal, $tgl_akhir)
    {
        $saldo_modal = $this->get_saldo_awal_akun('301', $tgl_awal);
        $modal_awal = $saldo_modal['kredit'] - $saldo_modal['debit'];

        $this->db->select('SUM(kredit) - SUM(debit) as setoran');
        $this->db->from('t_jurnal');
        $this->db->where('id_tipeakun', '301');
        $this->db->where('id_perusahaan', $this->id_perusahaan); 
        $this->db->where('tanggal >=', $tgl_awal);
        $this->db->where('tanggal <=', $tgl_akhir);
        $setoran_modal = $this->db->get()->row()->setoran ?? 0;


        $data_laba = $this->get_laba_rugi($tgl_awal, $tgl_akhir);
        $laba_bersih = $data_laba['laba_bersih'];

        $this->db->select('SUM(debit) - SUM(kredit) as prive');
        $this->db->from('t_jurnal');
        $this->db->where('id_tipeakun', '302');
        $this->db->where('id_perusahaan', $this->id_perusahaan); 
        $this->db->where('tanggal >=', $tgl_awal);
        $this->db->where('tanggal <=', $tgl_akhir);
        $prive = $this->db->get()->row()->prive ?? 0;

        $modal_akhir = $modal_awal + $setoran_modal + $laba_bersih - $prive;

        return [
            'modal_awal' => $modal_awal, 'setoran_modal' => $setoran_modal,
            'laba_bersih' => $laba_bersih, 'prive' => $prive, 'modal_akhir' => $modal_akhir
        ];
    }
}