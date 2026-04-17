<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Order_model extends CI_Model {

    public function __construct()
    {
        parent::__construct();
        $this->load->database();
    }

    /**
     * @param array $data 
     * @return bool
     */
    public function create_order($data)
    {
        return $this->db->insert('orders', $data);
    }
    
    public function get_order_by_id($order_id)
    {
        $this->db->where('order_id', $order_id);
        return $this->db->get('orders')->row();
    }
    
    public function update_order($order_id, $data)
    {
        $this->db->where('order_id', $order_id);
        return $this->db->update('orders', $data);
    }
    
    public function get_all_orders()
    {
        $this->db->order_by('created_at', 'DESC');
        return $this->db->get('orders')->result();
    }
}