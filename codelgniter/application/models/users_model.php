<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Users_model extends CI_Model {

    private $table = 'users';
    private $id_perusahaan;

    public function __construct()
    {
        parent::__construct();
        $this->load->database();
        $this->id_perusahaan = $this->session->userdata('id_perusahaan');
    }

    public function get_users_by_perusahaan()
    {
        $this->db->from($this->table);
        $this->db->where('id_perusahaan', $this->id_perusahaan);
        $query = $this->db->get();
        return $query->result();
    }
    public function get_user_by_id($id_user)
    {
        $this->db->from($this->table);
        $this->db->where('id_user', $id_user);
        $this->db->where('id_perusahaan', $this->id_perusahaan); 
        $query = $this->db->get();
        return $query->row();
    }

    public function get_user_by_username($username)
    {
        $this->db->from($this->table);
        $this->db->where('username', $username);
        $this->db->limit(1);
        $query = $this->db->get();
        return $query->row();
    }

    public function insert_user($data)
    {
        $data['id_perusahaan'] = $this->id_perusahaan; 
        
        return $this->db->insert($this->table, $data);
    }

    public function update_user($id_user, $data)
    {
        if (empty($data['password'])) {
            unset($data['password']);
        }

        $this->db->where('id_user', $id_user);
        $this->db->where('id_perusahaan', $this->id_perusahaan); 
        return $this->db->update($this->table, $data);
    }

    public function delete_user($id_user)
    {
        $this->db->where('id_user', $id_user);
        $this->db->where('id_perusahaan', $this->id_perusahaan); 
        return $this->db->delete($this->table);
    }
}