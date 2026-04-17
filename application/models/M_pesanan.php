<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class M_pesanan extends CI_Model {
    
    private $table = 'pesanan';

    public function get_all_pesanan() {
        $id_perusahaan = $this->session->userdata('id_perusahaan');

        if($id_perusahaan) {
            $this->db->where('id_perusahaan', $id_perusahaan);
        }

        $this->db->order_by('id', 'DESC');
        return $this->db->get($this->table)->result();
    }

    public function get_riwayat_transaksi() {
        $id_perusahaan = $this->session->userdata('id_perusahaan');

        if($id_perusahaan) {
            $this->db->where('id_perusahaan', $id_perusahaan);
        }

      
        $this->db->where_in('status', ['LUNAS', 'Diambil', 'Selesai', 'Dibatalkan']);
        
      
        $this->db->order_by('tgl_update', 'DESC'); 
        return $this->db->get($this->table)->result();
    }

    // 3. Ambil Satu Data by ID
    public function get_pesanan_by_id($id) {
        $id_perusahaan = $this->session->userdata('id_perusahaan');

        if($id_perusahaan) {
            $this->db->where('id_perusahaan', $id_perusahaan);
        }
        $this->db->where('id', $id);

        return $this->db->get($this->table)->row();
    }

    // 4. Update Transaksi Lengkap (Berat + Harga + Status)
    public function update_transaksi($id, $data) {
        $id_perusahaan = $this->session->userdata('id_perusahaan');

        if($id_perusahaan) {
            $this->db->where('id_perusahaan', $id_perusahaan);
        }
        $this->db->where('id', $id);

        return $this->db->update($this->table, $data);
    }

  
    public function update_status($id, $status) {
        $id_perusahaan = $this->session->userdata('id_perusahaan');

        if($id_perusahaan) {
            $this->db->where('id_perusahaan', $id_perusahaan);
        }
        $this->db->where('id', $id);

        return $this->db->update($this->table, [
            'status' => $status,
            'tgl_update' => date('Y-m-d H:i:s')
        ]);
    }
    
   
    public function hapus_pesanan($id) {
        $id_perusahaan = $this->session->userdata('id_perusahaan');

      
        if($id_perusahaan) {
            $this->db->where('id_perusahaan', $id_perusahaan);
        }
       
        $this->db->where('id', $id);
        $cek = $this->db->get($this->table)->row();

        if ($cek) {
         
            $this->db->like('keterangan', 'Order #' . $id);
            if($id_perusahaan) {
                $this->db->where('id_perusahaan', $id_perusahaan);
            }
            $this->db->delete('t_jurnal');

         
            if ($this->db->table_exists('t_riwayat')) {
                $this->db->like('keterangan', 'Order #' . $id);
                $this->db->delete('t_riwayat');
            }

            if($id_perusahaan) {
                $this->db->where('id_perusahaan', $id_perusahaan);
            }
            $this->db->where('id', $id);
            return $this->db->delete($this->table);
        }
        
        return false;
    }

    public function get_total_omset() {
        $id_perusahaan = $this->session->userdata('id_perusahaan');
        if($id_perusahaan) {
            $this->db->where('id_perusahaan', $id_perusahaan);
        }

   
        $this->db->where_in('status', ['LUNAS', 'Diambil', 'Selesai']);
        
        $this->db->select_sum('total_bayar');
        $result = $this->db->get($this->table)->row();
        
        return $result->total_bayar ?? 0;
    }


    public function get_riwayat_aktivitas($limit = 5) {
      
        if (!$this->db->table_exists('t_riwayat')) {
            return [];
        }
  
        
        $this->db->order_by('id_riwayat', 'DESC');
        $this->db->limit($limit);
        return $this->db->get('t_riwayat')->result();
    }



    public function insert_pesanan($data) {
       
        return $this->db->insert($this->table, $data);
    }

    public function cari_resi($no_hp) {
        $this->db->where('no_hp', $no_hp);
        $this->db->order_by('id', 'DESC');
        return $this->db->get($this->table)->row();
    }
}