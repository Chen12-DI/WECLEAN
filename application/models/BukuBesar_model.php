<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class BukuBesar_model extends CI_Model {

    private $table = 't_jurnal';
    private $id_perusahaan; 
    public function __construct()
    {
        parent::__construct();
        $this->id_perusahaan = $this->session->userdata('id_perusahaan');
    }

    public function get_bukubesar($id_akun, $tgl_awal, $tgl_akhir)
    {
        $this->db->select('j.*, a.nama_tipeakun, a.saldo_normal');
        $this->db->from($this->table . ' j');
        $this->db->join('t_tipeakun a', 'j.id_tipeakun = a.id_tipeakun', 'left');

        $this->db->where('j.id_perusahaan', $this->id_perusahaan);
        if ($id_akun != 'all') {
            $this->db->where('j.id_tipeakun', $id_akun);
        }
        $this->db->where('j.tanggal >=', $tgl_awal);
        $this->db->where('j.tanggal <=', $tgl_akhir);
        $this->db->order_by('j.id_tipeakun', 'ASC'); 
        $this->db->order_by('j.tanggal', 'ASC');
        
        $query = $this->db->get();
        return $query->result();
    }
}