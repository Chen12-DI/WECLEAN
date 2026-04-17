<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class M_admin extends CI_Model {

    public function get_all_pesanan()
    {
        $this->db->select('p.id, p.id_layanan, p.id_pelanggan, p.tgl_pesan, p.tgl_ambil, 
                           p.berat AS berat_kg, 
                           p.berat_aktual, 
                           p.total_biaya, 
                           p.status_bayar, 
                           p.status_pengerjaan, 
                           p.nama_pelanggan, p.alamat, p.no_hp, 
                           l.nama_layanan, l.harga AS harga_per_kilo');
                           
        $this->db->from('pesanan p');
        $this->db->join('t_layanan l', 'l.id_layanan = p.id_layanan', 'left');
        $this->db->order_by('p.tgl_pesan', 'DESC');
        
        return $this->db->get()->result();
    }

    public function get_pesanan_by_id($id)
    {
        $this->db->select('p.*, l.nama_layanan, l.harga AS harga_per_kilo');
        $this->db->from('pesanan p');
        $this->db->join('t_layanan l', 'l.id_layanan = p.id_layanan', 'left');
        $this->db->where('p.id', $id);
        return $this->db->get()->row();
    }

    public function update_pesanan($id, $data)
    {
        $this->db->where('id', $id);
        $this->db->update('pesanan', $data);
        return $this->db->affected_rows(); 
    }

    public function hapus_pesanan($id)
    {
        $this->db->where('id', $id);
        $this->db->delete('pesanan');
        return $this->db->affected_rows(); 
    }
    
    public function get_all_layanan()
    {
        return $this->db->get('t_layanan')->result();
    }
    
    public function get_pesanan_for_resi($keyword)
    {
        $this->db->select('p.*, l.nama_layanan');
        $this->db->from('pesanan p');
        $this->db->join('t_layanan l', 'l.id_layanan = p.id_layanan', 'left');
        $this->db->where('p.id', $keyword);
        $this->db->or_where('p.no_hp', $keyword);
        return $this->db->get()->row();
    }

}

