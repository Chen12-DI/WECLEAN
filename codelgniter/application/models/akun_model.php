<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Akun_model extends CI_Model {
    private $table = 't_tipeakun';
    
    private $primary_key = 'id_tipeakun';
    public function __construct()
    {
        parent::__construct();
    }

    public function get_all()
    {
        $this->db->select('id_tipeakun, nama_tipeakun'); 
        $this->db->from($this->table);
        $this->db->order_by('id_tipeakun', 'ASC'); 
        
        $query = $this->db->get();
        return $query->result();
    }

    public function get_by_id($id) 
    {
        $this->db->from($this->table);
        $this->db->where($this->primary_key, $id);
        $query = $this->db->get();
        return $query->row();
    }
}