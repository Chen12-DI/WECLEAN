<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Dashboard_model extends CI_Model {

    private $id_perusahaan;

    public function __construct() {
        parent::__construct();

        // Pastikan id_perusahaan selalu terdefinisi
        $this->id_perusahaan = $this->session->userdata('id_perusahaan') ?? 0;
    }


    public function get_total_kas()
    {
        $this->db->select('SUM(debit) - SUM(kredit) as saldo_jurnal', FALSE);
        $this->db->where('id_tipeakun', '101');
        $this->db->where('id_perusahaan', $this->id_perusahaan);
        $query_jurnal = $this->db->get('t_jurnal')->row();
        $saldo_jurnal = $query_jurnal->saldo_jurnal ?? 0;

        $this->db->select('saldo_awal_debit - saldo_awal_kredit as saldo_awal', FALSE);
        $this->db->where('id_tipeakun', '101');
        $this->db->where('id_perusahaan', $this->id_perusahaan);
        $query_sa = $this->db->get('t_saldo_awal')->row();
        $saldo_awal = $query_sa->saldo_awal ?? 0;

        return $saldo_awal + $saldo_jurnal;
    }


    public function get_pendapatan_tahun_ini()
    {
        $tahun_ini = date('Y');
        $this->db->select('SUM(kredit) - SUM(debit) as total', FALSE);
        $this->db->where('id_tipeakun >=', '400');
        $this->db->where('id_tipeakun <', '500');
        $this->db->where('YEAR(tanggal)', $tahun_ini);
        $this->db->where('id_perusahaan', $this->id_perusahaan);
        $query = $this->db->get('t_jurnal')->row();
        return $query->total ?? 0;
    }


    public function get_beban_tahun_ini()
    {
        $tahun_ini = date('Y');
        $this->db->select('SUM(debit) - SUM(kredit) as total', FALSE);
        $this->db->where('id_tipeakun >=', '500');
        $this->db->where('id_tipeakun <', '600');
        $this->db->where('YEAR(tanggal)', $tahun_ini);
        $this->db->where('id_perusahaan', $this->id_perusahaan);
        $query = $this->db->get('t_jurnal')->row();
        return $query->total ?? 0;
    }

    public function get_riwayat_terbaru()
    {
        $this->db->select('nama_lengkap');
        $this->db->from('users');
        $this->db->where('id_perusahaan', $this->id_perusahaan);
        $users_perusahaan = $this->db->get()->result_array();

        $nama_users = array_column($users_perusahaan, 'nama_lengkap');

        $this->db->from('t_riwayat');

        // MENGGABUNGKAN FILTER: user_pelaku perusahaan ATAU aksi SYSTEM/PAYMENT
        $this->db->where_in('aksi', array('SYSTEM', 'PAYMENT'));
        if (!empty($nama_users)) {
            $this->db->or_where_in('user_pelaku', $nama_users);
        }

        $this->db->order_by('tanggal_jam', 'DESC');
        $this->db->limit(7);
        return $this->db->get()->result();
    }
}
