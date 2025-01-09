<?php

use app\services\AbstractKanban;

defined('BASEPATH') or exit('No direct script access allowed');

class Orders_model extends App_Model
{
    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Get lead
     * @param  string $id Optional - leadid
     * @return mixed
     */
    public function get_orders($id = '', $where = [],$current_year_id = null)
    {
        $this->db->select('*,' . db_prefix() . 'orders.id,' . db_prefix() . 'orders.client_id,' . db_prefix() . 'orders.project_id, ' . db_prefix() . 'orders.order_no, ' . db_prefix() . 'orders.sequence_no,'.db_prefix() . 'products.name as product_name,' . db_prefix() . 'leads.name as lead_name,' . db_prefix() . 'proposals.subject as proposal_subject,' . db_prefix() . 'contacts.firstname as client_first_name,' . db_prefix() . 'contacts.lastname as client_last_name,' . db_prefix() . 'projects.name as project_name');
        $this->db->join(db_prefix() . 'products', db_prefix() . 'products.id=' . db_prefix() . 'orders.product_id', 'left');
        $this->db->join(db_prefix() . 'leads', db_prefix() . 'leads.id=' . db_prefix() . 'orders.lead_id', 'left');
        $this->db->join(db_prefix() . 'proposals', db_prefix() . 'proposals.id=' . db_prefix() . 'orders.proposal_id', 'left');
        $this->db->join(db_prefix() . 'contacts', db_prefix() . 'contacts.userid=' . db_prefix() . 'orders.client_id', 'left');
        $this->db->join(db_prefix() . 'projects', db_prefix() . 'projects.id=' . db_prefix() . 'orders.project_id', 'left');
      
        $this->db->where($where);
       
        if (is_numeric($id)) {
            $this->db->where(db_prefix() . 'orders.id', $id);
            $sale_review_meeting = $this->db->get(db_prefix() . 'orders')->row();
            return $sale_review_meeting;
        }
        $this->db->where(db_prefix() . 'orders.fiscal_year_id', $current_year_id);
        return $this->db->get(db_prefix() . 'orders')->result_array();
    }


    public function get_next_sequence_no()
    {
        // Retrieve the maximum sequence_no from the leads table
        $this->db->select_max('sequence_no');
        $query = $this->db->get('orders');
        $row = $query->row();
        if (isset($row->sequence_no)) {
            $max_sequence = (int) $row->sequence_no;
            $next_sequence = $max_sequence + 1;
        } else {
            // If table is empty, start with 1
            $next_sequence = 1;
        }

        // Format the sequence number as a two-digit string with leading zeros
        $formatted_sequence = str_pad($next_sequence, 2, '0', STR_PAD_LEFT);

        return $formatted_sequence;
    }


    public function is_exists($order_id)
    {
        $member = total_rows(db_prefix() . 'orders', [
            'id' => $order_id,
        ]);
        if ($member > 0) {
            return true;
        }
        return false;
    }



    public function add_order($data)
    {
      
        $data1['fiscal_year_id'] = (int)$data['fiscal_year_id']; 
        $data1['order_no'] = $data['order_no']; 
        $data1['sequence_no'] = $data['sequence_no']; 
        $data1['product_id'] = $data['product_id']; 
        $data1['sector_id'] = $data['department_id']; 
        $data1['client_id'] = $data['clientid']; 
        $data1['project_id'] = $data['project_id']; 
        $data1['from_staff_id'] = $data['from_staff_id']; 
        $data1['to_staff_id'] = $data['to_staff_id']; 
        $data1['delivery_date'] = $data['delivery_date']; 
        $data1['terms_of_payment'] = $data['terms_of_payment']; 
        $data1['status'] = $data['status']; 
        $data1['remarks'] = $data['remarks'] ? $data['remarks'] : null; 
        $data1['lead_id'] = $data['lead_id'] ? $data['lead_id'] : null; 
        $data1['proposal_id'] = $data['proposal_id'] ? $data['proposal_id'] : null ; 
    
  
        $this->db->insert(db_prefix() . 'orders', $data1);
        $insert_id = $this->db->insert_id();
    
        if ($insert_id) {
            log_activity('New Order Added [ID: ' . $insert_id . ']');
            hooks()->do_action('order_created', $insert_id);
            return $insert_id;
        }
       
        return false;
    }



    public function update_order($data,$id)
    {
        // $data1['order_no'] = $data['order_no']; 
        // $data1['sequence_no'] = $data['sequence_no']; 
        // $data1['fiscal_year_id'] = (int)$data['fiscal_year_id']; 
        $data1['product_id'] = $data['product_id']; 
        $data1['sector_id'] = $data['department_id']; 
        $data1['client_id'] = $data['clientid']; 
        $data1['project_id'] = $data['project_id']; 
        $data1['from_staff_id'] = $data['from_staff_id']; 
        $data1['to_staff_id'] = $data['to_staff_id']; 
        $data1['delivery_date'] = $data['delivery_date']; 
        $data1['terms_of_payment'] = $data['terms_of_payment']; 
        $data1['status'] = $data['status']; 
        $data1['remarks'] = $data['remarks'] ? $data['remarks'] : null; 
        $data1['lead_id'] = $data['lead_id'] ? $data['lead_id'] : null; 
        $data1['proposal_id'] = $data['proposal_id'] ? $data['proposal_id'] : null ; 
   
      
    
        $this->db->where('id', $id);
        $this->db->update(db_prefix() . 'orders', $data1);
        $update_id = $id;
      
        if ($update_id) {
            log_activity('New Order Updated [ID: ' . $update_id . ']');
            hooks()->do_action('order_updated', $update_id);
         
            return $update_id;
        }
       
        return false;
    }




    public function delete_order($order_id)
    {
        hooks()->do_action('before_order_deleted', $order_id);

        $order = $this->get_orders($order_id);

        $this->db->where('id', $order_id);
        $this->db->delete(db_prefix() . 'orders');
        if ($this->db->affected_rows() > 0) {

            log_activity('Order Deleted [ID: ' . $order_id . ', Order No: ' . $order->order_no . ']');

            hooks()->do_action('after_order_deleted', $order_id);

            return true;
        }

        return false;
    }

  
}
