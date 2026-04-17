<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Auth_model extends CI_Model {

    public function __construct() {
        parent::__construct();
        $this->load->database();
    }

    public function get_user_by_username($username)
    {
        $this->db->select('users.*, t_perusahaan.nama_perusahaan');
        $this->db->from('users');
        $this->db->join('t_perusahaan', 'users.id_perusahaan = t_perusahaan.id_perusahaan', 'left');
        $this->db->where('users.username', $username);
        
        return $this->db->get()->row();
    }

    public function register_new_company($data_perusahaan, $data_user)
    {
        $this->db->trans_start();

        $this->db->insert('t_perusahaan', $data_perusahaan);
        $id_perusahaan_baru = $this->db->insert_id();

        $data_user['id_perusahaan'] = $id_perusahaan_baru;
        
        $this->db->insert('users', $data_user);

        $this->db->trans_complete();

        return $this->db->trans_status();
    }
}