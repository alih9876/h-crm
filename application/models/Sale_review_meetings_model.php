<?php

use app\services\AbstractKanban;

defined('BASEPATH') or exit('No direct script access allowed');

class Sale_review_meetings_model extends App_Model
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
    public function get_sale_meetings($id = '', $where = [],$current_year_id = null)
    {
        $this->db->select('*,' . db_prefix() . 'sale_review_meetings.action, ' . db_prefix() . 'sale_review_meetings.id,'.db_prefix() . 'staff.firstname as member_first_name,' . db_prefix() . 'staff.lastname as member_last_name');
        $this->db->join(db_prefix() . 'staff', db_prefix() . 'staff.staffid=' . db_prefix() . 'sale_review_meetings.staff_id', 'left');
      
        $this->db->where($where);
       
        if (is_numeric($id)) {
            $this->db->where(db_prefix() . 'sale_review_meetings.id', $id);
            $sale_review_meeting = $this->db->get(db_prefix() . 'sale_review_meetings')->row();
            return $sale_review_meeting;
        }
        $this->db->where(db_prefix() . 'sale_review_meetings.fiscal_year_id', $current_year_id);
        return $this->db->get(db_prefix() . 'sale_review_meetings')->result_array();
    }


    public function get_plan_members($id = '', $where = [])
    {
        $this->db->select(db_prefix() . 'staff.firstname as member_first_name,' . db_prefix() . 'staff.lastname as member_last_name');
        $this->db->join(db_prefix() . 'staff', db_prefix() . 'staff.staffid=' . db_prefix() . 'visit_plan_attendees.staff_id', 'left');

        $this->db->where($where);
     

        if (is_numeric($id)) {
            $this->db->where(db_prefix() . 'visit_plan_attendees.visit_plan_id', $id);
            $visit_plans = $this->db->get(db_prefix() . 'visit_plan_attendees')->result_array();
            return $visit_plans;
        }

        return $this->db->get(db_prefix() . 'visit_plan_attendees')->result_array();
    }


    public function get_sale_meeting_updates($sale_meeting_id, $with_name = false)
    {
     
        $this->db->select('date,sale_review_meeting_id,update_detail');
        $this->db->join(db_prefix() . 'sale_review_meetings', db_prefix() . 'sale_review_meetings.id=' . db_prefix() . 'sale_review_meeting_updates.sale_review_meeting_id');
        $this->db->where('sale_review_meeting_id', $sale_meeting_id);
        return $this->db->get(db_prefix() . 'sale_review_meeting_updates')->result_array();
    }


    public function is_exists($visit_plan_id)
    {
        if (!is_numeric($staff_id)) {
            $staff_id = get_staff_user_id();
        }
        $member = total_rows(db_prefix() . 'visit_plans', [
            'id' => $visit_plan_id,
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


    public function update_visit($data, $id)
    {
        $visit_date = $data['visit_date'];
        $dateTime = new DateTime($visit_date);

        $data1['month'] = $dateTime->format('F'); // Full month name
        $data1['week_no'] = $dateTime->format('W'); 
        $data1['date'] = $data['visit_date']; 
        $data1['customer_id'] = (int)$data['clientid']; 
        $data1['department_id'] = (int)$data['department_id']; 
        $data1['visit_no'] = $data['visit_no']; 
        if(isset($data['prev_visit_date']) && $data['prev_visit_date'] != ''){
            $dateTime = new DateTime($data['prev_visit_date']);
            $data1['previous_visit_week_no'] = $dateTime->format('W'); 
            $data1['previous_visit_date'] = $data['prev_visit_date']; 
        }
        $data1['time_from'] = $data['time_from']; 
        $data1['time_to'] = $data['time_to']; 
        $data1['meeting_minutes'] = $data['meeting_minutes']; 
        $data1['visit_type'] = $data['visit_type']; 
        $data1['lead_id'] = (int)$data['lead_id']; 
        
        $this->db->where('id', $id);
        $this->db->update(db_prefix() . 'visit_plans', $data1);

            $update_id = $id;
         
            if ($update_id) {
                log_activity('Visit Plan Updated [ID: ' . $update_id . ']');
                $this->log_visit_plan_activity($update_id, 'visit_plan_activity_updated');
                // hooks()->do_action('lead_created', $insert_id);
                hooks()->do_action('visit_plan_updated', $update_id);
                if(isset($data['members_visited']) && !empty($data['members_visited'])){
                    $this->db->where('visit_plan_id', $update_id);
                    $this->db->delete(db_prefix() . 'visit_plan_attendees');

                    foreach ($data['members_visited'] as $key => $staff_id) {
                        $data2['visit_plan_id'] = $update_id; 
                        $data2['staff_id'] = (int)$staff_id;
                        $this->db->insert(db_prefix() . 'visit_plan_attendees', $data2); 
                    }
                }
                return $update_id;
            }
        
        return true;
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
