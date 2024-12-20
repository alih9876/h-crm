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
        $this->db->select('*,' . db_prefix() . 'orders.id, ' . db_prefix() . 'orders.order_no, ' . db_prefix() . 'orders.sequence_no,'.db_prefix() . 'products.name as product_name,' . db_prefix() . 'leads.name as lead_name,' . db_prefix() . 'proposals.subject as proposal_subject,' . db_prefix() . 'contacts.firstname as client_first_name,' . db_prefix() . 'contacts.lastname as client_last_name,' . db_prefix() . 'projects.name as project_name');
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


    public function get_meeting_updates($id = '', $where = [])
    {
        $this->db->select(db_prefix() . 'staff.firstname as member_first_name,' . db_prefix() . 'staff.lastname as member_last_name,' . db_prefix() . 'sale_review_meeting_updates.date as meeting_update_date,' . db_prefix() . 'sale_review_meeting_updates.update_detail as meeting_update_detail');
        $this->db->join(db_prefix() . 'staff', db_prefix() . 'staff.staffid=' . db_prefix() . 'sale_review_meeting_updates.edit_by', 'left');

        $this->db->where($where);
     

        if (is_numeric($id)) {
            $this->db->where(db_prefix() . 'sale_review_meeting_updates.sale_review_meeting_id', $id);
            $visit_plans = $this->db->get(db_prefix() . 'sale_review_meeting_updates')->result_array();
            return $visit_plans;
        }

        return $this->db->get(db_prefix() . 'sale_review_meeting_updates')->result_array();
    }


    public function get_sale_meeting_updates($sale_meeting_id, $with_name = false)
    {
     
        $this->db->select('date,sale_review_meeting_id,update_detail');
        $this->db->join(db_prefix() . 'sale_review_meetings', db_prefix() . 'sale_review_meetings.id=' . db_prefix() . 'sale_review_meeting_updates.sale_review_meeting_id');
        $this->db->where('sale_review_meeting_id', $sale_meeting_id);
        return $this->db->get(db_prefix() . 'sale_review_meeting_updates')->result_array();
    }


    public function is_exists($sale_meeting_id)
    {
        $member = total_rows(db_prefix() . 'sale_review_meetings', [
            'id' => $sale_meeting_id,
        ]);
        if ($member > 0) {
            return true;
        }
        return false;
    }



    public function add_sale_review_meeting($data)
    {
      
        $data1['action'] = $data['action']; 
        $date = $data['date'];
        $dateTime = new DateTime($date);
        $data1['date'] = $dateTime->format('Y-m-d');
        $data1['staff_id'] = (int)$data['staff_id']; 

        if($data['deadline']){
            $deadline = $data['deadline'];
            $dateTimeDeadLine = new DateTime($deadline);
            $data1['deadline'] = $dateTimeDeadLine->format('Y-m-d');
        }
     
        $data1['completion_status'] = $data['completion_status']; 

        if($data['rev_deadline']){
            $rev_deadline = $data['rev_deadline'];
            $dateTimeRevDeadLine = new DateTime($rev_deadline);
            $data1['rev_deadline'] = $dateTimeRevDeadLine->format('Y-m-d');
        }
      
        $data1['fiscal_year_id'] = (int)$data['fiscal_year_id']; 
  
        $this->db->insert(db_prefix() . 'sale_review_meetings', $data1);
        $insert_id = $this->db->insert_id();
      
        if ($insert_id) {
            log_activity('New Sale Review Meeting Added [ID: ' . $insert_id . ']');
            hooks()->do_action('sale_review_meeting_created', $insert_id);
            // if((isset($data['meeting_update_dates']) && isset($data['meeting_update_details'])) && (!empty($data['meeting_update_dates']) && !empty($data['meeting_update_details']))){
            //     foreach ($data['meeting_update_dates'] as $key => $dataResult) {
            //         $data2['sale_review_meeting_id'] = $insert_id; 
            //         $data2['date'] = $dataResult;
            //         $data2['update_detail'] = $data['meeting_update_details'][$key];
            //         $this->db->insert(db_prefix() . 'sale_review_meeting_updates', $data2); 
            //     }
            // }
            return $insert_id;
        }
       
        return false;
    }



    public function update_sale_review_meeting($data,$id)
    {
      
      
        $data1['action'] = $data['action']; 
        $date = $data['date'];
        $dateTime = new DateTime($date);
        $data1['date'] = $dateTime->format('Y-m-d');
        $data1['staff_id'] = (int)$data['staff_id']; 

        if($data['deadline']){
            $deadline = $data['deadline'];
            $dateTimeDeadLine = new DateTime($deadline);
            $data1['deadline'] = $dateTimeDeadLine->format('Y-m-d');
        }
     
        $data1['completion_status'] = $data['completion_status']; 

        if($data['rev_deadline']){
            $rev_deadline = $data['rev_deadline'];
            $dateTimeRevDeadLine = new DateTime($rev_deadline);
            $data1['rev_deadline'] = $dateTimeRevDeadLine->format('Y-m-d');
        }
      
     
  

        $this->db->where('id', $id);
        $this->db->update(db_prefix() . 'sale_review_meetings', $data1);
        $update_id = $id;
      
        if ($update_id) {
            log_activity('New Sale Review Meeting Updated [ID: ' . $update_id . ']');
            hooks()->do_action('sale_review_meeting_updated', $update_id);
         
            return $update_id;
        }
       
        return false;
    }





    public function add_sale_review_meeting_update($data)
    {
      
        $this->db->insert(db_prefix() . 'sale_review_meeting_updates', $data);
        $insert_id = $this->db->insert_id();
      
        if ($insert_id) {
            log_activity('New Sale Review Meeting Update Added [ID: ' . $insert_id . ']');
            hooks()->do_action('sale_review_meeting_update_created', $insert_id);
         
            return $insert_id;
        }
       
        return false;
    }


  

    public function delete_sale_review_meeting($sale_meeting_id)
    {
        hooks()->do_action('before_sale_review_meeting_deleted', $sale_meeting_id);

        $sale_meeting = $this->get_sale_meetings($sale_meeting_id);

        $this->db->where('id', $sale_meeting_id);
        $this->db->delete(db_prefix() . 'sale_review_meetings');
        if ($this->db->affected_rows() > 0) {
            $this->db->where('sale_review_meeting_id', $sale_meeting_id);
            $this->db->delete(db_prefix() . 'sale_review_meeting_updates');

            log_activity('Sale Review Meeting Deleted [ID: ' . $sale_meeting_id . ', Action: ' . $sale_meeting->action . ']');

            hooks()->do_action('after_sale_review_meeting_deleted', $sale_meeting_id);

            return true;
        }

        return false;
    }

  
}
