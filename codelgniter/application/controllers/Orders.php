<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Orders extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->load->model('Order_model');
        $this->load->library('session'); 
    }


    public function index()
    {
        $this->load->view('order_form'); 
    }

    
    public function create()
    {
       
        if ($this->input->server('REQUEST_METHOD') !== 'POST') {
            redirect('orders'); 
        }

        $data = array(
            'customer_name'     => $this->input->post('full_name'),
            'whatsapp_number'   => $this->input->post('whatsapp_number'),
            'address'           => $this->input->post('address'),
            'service_type'      => $this->input->post('service_type'),
   
            'estimated_weight'  => $this->input->post('estimated_weight') ?: NULL, 
            'order_status'      => 'MENUNGGU_JEMPUT' 
        );

     
        $insert_id = $this->Order_model->create_order($data);

    
        if ($insert_id) {
            $this->session->set_flashdata('success', 'Pesanan Anda telah berhasil dibuat dengan ID: #' . $this->db->insert_id());
            $this->load->view('order_success'); 
        } else {
            $this->session->set_flashdata('error', 'Gagal membuat pesanan. Silakan coba lagi.');
            redirect('orders');
        }
    }
    


}