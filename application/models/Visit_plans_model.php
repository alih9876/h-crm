<?php

use app\services\AbstractKanban;

defined('BASEPATH') or exit('No direct script access allowed');

class Visit_plans_model extends App_Model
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
    public function get_plans($id = '', $where = [],$current_year_id = null)
    {
        $this->db->select('*,' . db_prefix() . 'visit_plans.month, ' . db_prefix() . 'visit_plans.id,' . db_prefix() . 'clients.company as customer_name,' . db_prefix() . 'departments.name as sector_name,' . db_prefix() . 'leads.name as lead_name');
        $this->db->join(db_prefix() . 'clients', db_prefix() . 'clients.userid=' . db_prefix() . 'visit_plans.customer_id', 'left');
        $this->db->join(db_prefix() . 'departments', db_prefix() . 'departments.departmentid=' . db_prefix() . 'visit_plans.department_id', 'left');
        $this->db->join(db_prefix() . 'leads', db_prefix() . 'leads.id=' . db_prefix() . 'visit_plans.lead_id', 'left');
        // $this->db->join(db_prefix() . 'visit_plan_attendees', db_prefix() . 'visit_plan_attendees.visit_plan_id=' . db_prefix() . 'visit_plans.id', 'left');
        // $this->db->join(db_prefix() . 'staff', db_prefix() . 'staff.staffid=' . db_prefix() . 'visit_plan_attendees.staff_id', 'left');

        $this->db->where($where);
        // if (is_numeric($id)) {
        //     $this->db->where(db_prefix() . 'visit_plans.id', $id);
        //     return $this->db->get()->row();
        // }
    
        if (is_numeric($id)) {
            $this->db->where(db_prefix() . 'visit_plans.id', $id);
            $visit_plan = $this->db->get(db_prefix() . 'visit_plans')->row();
            return $visit_plan;
        }
        $this->db->where(db_prefix() . 'visit_plans.fiscal_year_id', $current_year_id);
        return $this->db->get(db_prefix() . 'visit_plans')->result_array();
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


    public function get_visit_plan_members($visit_plan_id, $with_name = false)
    {
        if ($with_name) {
            $this->db->select('firstname,lastname,email,visit_plan_id,staff_id');
        } else {
            $this->db->select('email,visit_plan_id,staff_id');
        }
        $this->db->join(db_prefix() . 'staff', db_prefix() . 'staff.staffid=' . db_prefix() . 'visit_plan_attendees.staff_id');
        $this->db->where('visit_plan_id', $visit_plan_id);

        return $this->db->get(db_prefix() . 'visit_plan_attendees')->result_array();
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



    public function add_visit($data)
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
        $data1['fiscal_year_id'] = (int)$data['fiscal_year_id']; 
        
        $this->db->insert(db_prefix() . 'visit_plans', $data1);
        $insert_id = $this->db->insert_id();
      
        if ($insert_id) {
            log_activity('New Visit Plan Added [ID: ' . $insert_id . ']');
            // $this->log_visit_plan_activity($insert_id, 'visit_plan_activity_created');
            // hooks()->do_action('lead_created', $insert_id);
            hooks()->do_action('visit_plan_created', $insert_id);
            if(isset($data['members_visited']) && !empty($data['members_visited'])){
                foreach ($data['members_visited'] as $key => $staff_id) {
                    $data2['visit_plan_id'] = $insert_id; 
                    $data2['staff_id'] = (int)$staff_id;
                    $this->db->insert(db_prefix() . 'visit_plan_attendees', $data2); 
                }
            }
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
                // $this->log_visit_plan_activity($update_id, 'visit_plan_activity_updated');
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



    public function delete_visit($visit_plan_id)
    {
        hooks()->do_action('before_visit_plan_deleted', $visit_plan_id);

        $visit_plan = $this->get_plans($visit_plan_id);

        $this->db->where('id', $visit_plan_id);
        $this->db->delete(db_prefix() . 'visit_plans');
        if ($this->db->affected_rows() > 0) {
            $this->db->where('visit_plan_id', $visit_plan_id);
            $this->db->delete(db_prefix() . 'visit_plan_attendees');

            log_activity('Visit Plan Deleted [ID: ' . $visit_plan_id . ', Visit No: ' . $visit_plan->visit_no . ']');

            hooks()->do_action('after_visit_plan_deleted', $visit_plan_id);

            return true;
        }

        return false;
    }

  
}
