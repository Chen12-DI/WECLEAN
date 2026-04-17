<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Jurnalumum_model extends CI_Model {

    private $table = 't_jurnal';
    private $table_akun = 't_tipeakun';
    private $primary_key = 'id_jurnal';
    private $id_perusahaan; 
    public function __construct()
    {
        parent::__construct();
        $this->id_perusahaan = $this->session->userdata('id_perusahaan');
    }

    private function catat_log($aksi, $ket) {
        $data_log = [
            'aksi' => $aksi,
            'keterangan' => $ket,
            'user_pelaku' => $this->session->userdata('nama_lengkap') ?? 'System' 
        ];
        $this->db->insert('t_riwayat', $data_log);
    }

    public function get_all()
    {
        $this->db->select('j.*, a.nama_tipeakun'); 
        $this->db->from($this->table . ' j');
        $this->db->join($this->table_akun . ' a', 'j.id_tipeakun = a.id_tipeakun', 'left');
        
        $this->db->where('j.id_perusahaan', $this->id_perusahaan);
        
        $this->db->order_by('j.tanggal', 'DESC'); 
        $this->db->order_by('j.id_jurnal', 'DESC');
        $query = $this->db->get();
        return $query->result();
    }

    public function get_by_id($id)
    {
        $this->db->from($this->table);
        $this->db->where($this->primary_key, $id);
        
        $this->db->where('id_perusahaan', $this->id_perusahaan);
        
        $query = $this->db->get();
        return $query->row();
    }

    public function get_by_date_range($start_date, $end_date)
    {
        $this->db->select('j.*, a.nama_tipeakun');
        $this->db->from($this->table . ' j');
        $this->db->join($this->table_akun . ' a', 'j.id_tipeakun = a.id_tipeakun', 'left');
        
        $this->db->where('j.id_perusahaan', $this->id_perusahaan);
        
        $this->db->where('j.tanggal >=', $start_date);
        $this->db->where('j.tanggal <=', $end_date);
        $this->db->order_by('j.tanggal', 'ASC');
        $query = $this->db->get();
        return $query->result();
    }

    public function get_by_no_transaksi($no_transaksi)
    {
        $this->db->select('t_jurnal.*, t_tipeakun.nama_tipeakun');
        $this->db->from('t_jurnal');
        $this->db->join('t_tipeakun', 't_jurnal.id_tipeakun = t_tipeakun.id_tipeakun', 'left');
        $this->db->where('no_transaksi', $no_transaksi);
        
        $this->db->where('t_jurnal.id_perusahaan', $this->id_perusahaan);
        
        $query = $this->db->get();
        return $query->result();
    }


    public function insert_data($data)
    {
        $data['id_perusahaan'] = $this->id_perusahaan;
        
        $result = $this->db->insert($this->table, $data);
        if ($result) {
            $this->catat_log('TAMBAH', 'Menambahkan transaksi: ' . $data['keterangan']);
        }
        return $result;
    }

    public function update_data($id, $data)
    {
        $this->db->where($this->primary_key, $id);
        
        $this->db->where('id_perusahaan', $this->id_perusahaan);

        $result = $this->db->update($this->table, $data);
        if ($result) {
            $this->catat_log('UPDATE', 'Mengubah transaksi ID ' . $id . ': ' . $data['keterangan']);
        }
        return $result;
    }

    public function delete_data($id)
    {
        $old_data = $this->get_by_id($id);
        
        if (!$old_data) {
            return false;
        }

        $this->db->where($this->primary_key, $id);
        
        $this->db->where('id_perusahaan', $this->id_perusahaan);
        $result = $this->db->delete($this->table);
        
        if ($result && $old_data) {
            $this->catat_log('HAPUS', 'Menghapus transaksi: ' . $old_data->keterangan);
        }
        return $result;
    }
    
    public function get_totals_by_date_range($start_date, $end_date)
    {
        $this->db->select('SUM(debit) as total_debet, SUM(kredit) as total_kredit');
        $this->db->from($this->table);
        
        $this->db->where('id_perusahaan', $this->id_perusahaan);
        
        $this->db->where('tanggal >=', $start_date);
        $this->db->where('tanggal <=', $end_date);
        $query = $this->db->get();
        return $query->row();
    }
}