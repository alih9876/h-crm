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
    public function get_sale_meetings($id = '', $where = [],$current_year_id = null,$completion_status = '')
    {
        $this->db->select('*,' . db_prefix() . 'sale_review_meetings.action, ' . db_prefix() . 'sale_review_meetings.id,'.db_prefix() . 'staff.firstname as member_first_name,' . db_prefix() . 'staff.lastname as member_last_name');
        $this->db->join(db_prefix() . 'staff', db_prefix() . 'staff.staffid=' . db_prefix() . 'sale_review_meetings.staff_id', 'left');
      
        $this->db->where($where);
       
        if (is_numeric($id)) {
            $this->db->where(db_prefix() . 'sale_review_meetings.id', $id);
            $sale_review_meeting = $this->db->get(db_prefix() . 'sale_review_meetings')->row();
            return $sale_review_meeting;
        }
        if($completion_status != ''){
            $this->db->where(db_prefix() . 'sale_review_meetings.completion_status', $completion_status);
        }
        $this->db->where(db_prefix() . 'sale_review_meetings.fiscal_year_id', $current_year_id);
        return $this->db->get(db_prefix() . 'sale_review_meetings')->result_array();
    }



    public function get_due_sale_meetings($today_date, $current_year_id = null)
    {
        $this->db->select('*,' . db_prefix() . 'sale_review_meetings.action, ' . db_prefix() . 'sale_review_meetings.id,'.db_prefix() . 'staff.firstname as member_first_name,' . db_prefix() . 'staff.lastname as member_last_name');
        $this->db->join(db_prefix() . 'staff', db_prefix() . 'staff.staffid=' . db_prefix() . 'sale_review_meetings.staff_id', 'left');
      
      
        $this->db->where(db_prefix() . 'sale_review_meetings.deadline', $today_date);
        $this->db->where(db_prefix() . 'sale_review_meetings.fiscal_year_id', $current_year_id);
        return $this->db->get(db_prefix() . 'sale_review_meetings')->result_array();
    }

    public function update_due_sale_meeting_status($data,$id)
    {
      

        $this->db->where('id', $id);
        $this->db->update(db_prefix() . 'sale_review_meetings', $data);
        $update_id = $id;
      
        if ($update_id) {
         
            return $update_id;
        }
       
        return false;
    }




    public function get_prev_sale_meeting($current_id, $current_year_id = null)
    {
        $this->db->select('*,' . db_prefix() . 'sale_review_meetings.action, ' . db_prefix() . 'sale_review_meetings.id,'.db_prefix() . 'staff.firstname as member_first_name,' . db_prefix() . 'staff.lastname as member_last_name');
        $this->db->join(db_prefix() . 'staff', db_prefix() . 'staff.staffid=' . db_prefix() . 'sale_review_meetings.staff_id', 'left');
      
      
        if (is_numeric($current_id)) {
            $this->db->where(db_prefix() . 'sale_review_meetings.fiscal_year_id', $current_year_id);
            $this->db->where(db_prefix() . 'sale_review_meetings.id <', $current_id);
            $this->db->order_by(db_prefix() . 'sale_review_meetings.id', 'desc');
            $sale_review_meeting = $this->db->get(db_prefix() . 'sale_review_meetings')->row();
            return $sale_review_meeting;
        }

     
        // return $this->db->get(db_prefix() . 'sale_review_meetings')->result_array();
    }




    public function get_next_sale_meeting($current_id, $current_year_id = null)
    {
        $this->db->select('*,' . db_prefix() . 'sale_review_meetings.action, ' . db_prefix() . 'sale_review_meetings.id,'.db_prefix() . 'staff.firstname as member_first_name,' . db_prefix() . 'staff.lastname as member_last_name');
        $this->db->join(db_prefix() . 'staff', db_prefix() . 'staff.staffid=' . db_prefix() . 'sale_review_meetings.staff_id', 'left');
      
      
        if (is_numeric($current_id)) {
            $this->db->where(db_prefix() . 'sale_review_meetings.fiscal_year_id', $current_year_id);
            $this->db->where(db_prefix() . 'sale_review_meetings.id >', $current_id);
            $this->db->order_by(db_prefix() . 'sale_review_meetings.id', 'asc');
            $sale_review_meeting = $this->db->get(db_prefix() . 'sale_review_meetings')->row();
            return $sale_review_meeting;
        }

     
        // return $this->db->get(db_prefix() . 'sale_review_meetings')->result_array();
    }





    public function get_sale_meeting_updates_data($current_meeting_ids = [])
    {
        try {
             // First get all updates for current meetings
       $this->db->select('*')
       ->from('tblsale_review_meeting_updates')
       ->where_in('sale_review_meeting_id', $current_meeting_ids)
       ->order_by('date', 'ASC');
   
       $updates_query = $this->db->get();
       if ($updates_query === FALSE) {
            log_message('error', 'Failed to get updates: ' . $this->db->error()['message']);
            return [
                'dates' => [],
                'updates' => []
            ];
        }
        $updates = $updates_query->result_array();
        
        // Get only dates that have updates for current meetings
        $dates = array_unique(array_column($updates, 'date'));
        $dates = array_map(function($date) {
            return date('Y-m-d', strtotime($date));
        }, $dates);
        // rsort($dates); // Sort dates in descending order
        // Organize updates by meeting ID and date
        $organized_updates = [];
        foreach ($updates as $update) {
            $meeting_id = $update['sale_review_meeting_id'];
            $date = date('Y-m-d', strtotime($update['date']));
            
            if (!isset($organized_updates[$meeting_id])) {
                $organized_updates[$meeting_id] = array_fill_keys($dates, []);
            }
            
            $organized_updates[$meeting_id][$date][] = $update['update_detail'];
        }
        
        return [
            'dates' => $dates,
            'updates' => $organized_updates
        ];

        } catch (Exception $e) {
            log_message('error', 'Exception in get_meeting_updates_data: ' . $e->getMessage());
            return [
                'dates' => [],
                'updates' => []
            ];
        }
     





        // First get all unique dates in descending order
    // $this->db->distinct();
    // $this->db->select('DISTINCT(date) as update_date');
    // $this->db->from('tblsale_review_meeting_updates');
    // $this->db->order_by('date', 'ASC');
    // $dates_result = $this->db->get()->result_array();
    
    // $dates = array_column($dates_result, 'update_date');
    
    // // Get all updates
    // $this->db->select('*');
    // $this->db->from('tblsale_review_meeting_updates');
    // $this->db->order_by('date', 'ASC');
    // $updates = $this->db->get()->result_array();
    
    // // Create a structured array where updates are indexed by [meeting_id][exact_date]
    // $organized_updates = [];
    // foreach ($updates as $update) {
    //     $meeting_id = $update['sale_review_meeting_id'];
    //     $date = date('Y-m-d', strtotime($update['date']));
        
    //     if (!isset($organized_updates[$meeting_id])) {
    //         $organized_updates[$meeting_id] = array_fill_keys($dates, []);
    //     }
        
    //     $organized_updates[$meeting_id][$date][] = $update['update_detail'];
    // }
    
    // return [
    //     'dates' => $dates,
    //     'updates' => $organized_updates
    // ];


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
        // $data1['staff_id'] = (int)$data['staff_id']; 

        if($data['deadline']){
            $deadline = $data['deadline'];
            $dateTimeDeadLine = new DateTime($deadline);
            $data1['deadline'] = $dateTimeDeadLine->format('Y-m-d');
        }
     
        // $data1['completion_status'] = $data['completion_status']; 
        $data1['completion_status'] = 'Open'; 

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




    public function add_sale_review_meeting_attendees($data)
    {
      
  
        $this->db->insert(db_prefix() . 'sale_review_meeting_attendees', $data);
        $insert_id = $this->db->insert_id();
      
        if ($insert_id) {
            log_activity('New Sale Review Meeting Attendee Added [ID: ' . $insert_id . ']');
            hooks()->do_action('sale_review_meeting_attendee_created', $insert_id);
        
            return $insert_id;
        }
       
        return false;
    }


    public function get_sale_meeting_attendees($sale_meeting_id)
    {
     
        $this->db->select('staff_id,sale_review_meeting_id,status');
        $this->db->where('sale_review_meeting_attendees.sale_review_meeting_id', $sale_meeting_id);
        return $this->db->get(db_prefix() . 'sale_review_meeting_attendees')->result_array();
    }


    public function get_sale_meeting_dates_for_attendance_report() {
        // Select all meetings with their dates, including duplicates
        $this->db->select('id, date');
        $this->db->from('tblsale_review_meetings');
        $this->db->order_by('date', 'ASC');
        
        return $this->db->get()->result_array();
    }

    public function get_sale_meeting_attendance_data_for_report() {
        // First get all meetings
        $meetings = $this->get_sale_meeting_dates_for_attendance_report();

        $total_meetings = $this->db->count_all('tblsale_review_meetings');
        
           // Get staff summary with present count
        $this->db->select('DISTINCT(s.staffid), s.firstname, s.lastname, s.designation,
            COUNT(CASE WHEN a.status = "Present" THEN 1 END) as present_count,
            COUNT(CASE WHEN a.status = "Absent" THEN 1 END) as absent_count,
            COUNT(CASE WHEN a.status = "Leave" THEN 1 END) as leave_count,
            ' . $total_meetings . ' as total_meetings'); // Use total meetings count directly
        $this->db->from('tblstaff s');
        $this->db->join('tblsale_review_meeting_attendees a', 'a.staff_id = s.staffid', 'inner');
        $this->db->join('tblsale_review_meetings m', 'm.id = a.sale_review_meeting_id', 'left');
        $this->db->group_by('s.staffid');

        $staff_summary = $this->db->get()->result_array();
        
        // Get detailed attendance for each staff member
        foreach ($staff_summary as &$staff) {
            $staff['attendance_detail'] = $this->get_staff_attendance_detail($staff['staffid'], $meetings);
            $staff['participation'] = $staff['total_meetings'] > 0 
                ? round(($staff['present_count'] / $staff['total_meetings']) * 100) 
                : 0;
        }
        
        return $staff_summary;
    }





    private function get_staff_attendance_detail($staff_id, $meetings) {
        $attendance_detail = [];
        
        // Get all attendance records for this staff member
        $this->db->select('sale_review_meeting_id, status');
        $this->db->from('tblsale_review_meeting_attendees');
        $this->db->where('staff_id', $staff_id);
        $attendance_records = $this->db->get()->result_array();
     
        
        // Create a lookup array for quick access
        $attendance_lookup = [];
        foreach ($attendance_records as $record) {
            $attendance_lookup[$record['sale_review_meeting_id']] = $record['status'];
        }
        
        // Create attendance detail for each meeting
        foreach ($meetings as $meeting) {
            $attendance_detail[] = [
                'meeting_id' => $meeting['id'],
                'date' => $meeting['date'],
                'status' => isset($attendance_lookup[$meeting['id']]) 
                    ? $attendance_lookup[$meeting['id']] 
                    : null
            ];
        }
        
        return $attendance_detail;
    }



    public function get_sale_meeting_attendees_with_relations($sale_meeting_id)
    {
     
        $this->db->select(db_prefix() . 'staff.firstname as member_first_name,' . db_prefix() . 'staff.lastname as member_last_name
        ,' . db_prefix() . 'staff.staffid as member_id,' . db_prefix() . 'staff.designation as member_role
        ,' . db_prefix() . 'sale_review_meeting_attendees.id as meeting_attendee_id,' . db_prefix() . 'sale_review_meeting_attendees.status as member_status');
        $this->db->join(db_prefix() . 'staff', db_prefix() . 'staff.staffid=' . db_prefix() . 'sale_review_meeting_attendees.staff_id');
        $this->db->where('sale_review_meeting_attendees.sale_review_meeting_id', $sale_meeting_id);
        return $this->db->get(db_prefix() . 'sale_review_meeting_attendees')->result_array();
    }


    public function delete_sale_review_meeting_attendees($sale_meeting_id) {
        $this->db->where('sale_review_meeting_attendees.sale_review_meeting_id', $sale_meeting_id);
        $this->db->delete(db_prefix() . 'sale_review_meeting_attendees');

        log_activity('Sale Review Meeting Attendees Deleted [ID: ' . $sale_meeting_id);

        hooks()->do_action('after_sale_review_meeting_attendees_deleted', $sale_meeting_id);

        return true;
    }


    public function update_sale_review_meeting_with_task_id($data,$id)
    {
      
      
      
        $this->db->where('id', $id);
        $this->db->update(db_prefix() . 'sale_review_meetings', $data);
        $update_id = $id;
      
        if ($update_id) {
         
            return $update_id;
        }
       
        return false;
    }




    public function update_sale_review_meeting($data,$id)
    {
      
      
        $data1['action'] = $data['action']; 
        $date = $data['date'];
        $dateTime = new DateTime($date);
        $data1['date'] = $dateTime->format('Y-m-d');
        // $data1['staff_id'] = (int)$data['staff_id']; 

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
