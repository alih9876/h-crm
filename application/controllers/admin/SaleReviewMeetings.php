<?php

use app\services\imap\Imap;
use app\services\LeadProfileBadges;
use app\services\leads\LeadsKanban;
use app\services\imap\ConnectionErrorException;
use Ddeboer\Imap\Exception\MailboxDoesNotExistException;

header('Content-Type: text/html; charset=utf-8');
defined('BASEPATH') or exit('No direct script access allowed');

class SaleReviewMeetings extends AdminController
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('sale_review_meetings_model');
        $this->check_sale_meetings_status();
        check_current_fiscal_year_id();
        $this->load->library('session'); // Ensure the session library is loaded
     
        $this->load->model('projects_model');
        $this->load->model('currencies_model');
        $this->load->model('departments_model');
        $this->load->helper('date');
    }


    public function check_sale_meetings_status(){
        $today_date = date('Y-m-d');
        $current_year_id = get_current_fiscal_year_id();
        if($current_year_id == null){
            set_alert('warning', _l('Current Financial Year Not Set'));
            redirect(admin_url('settings'));
        }
        $sale_meetings  = $this->sale_review_meetings_model->get_due_sale_meetings($today_date,$current_year_id);
        if(!empty($sale_meetings)){
            foreach ($sale_meetings as $key => $meeting) {
                if($meeting['rev_deadline']){ // Means deadline date comes but meeting still has revision deadline ahead so change its status to overdue
                    $completion_status = _l('Overdue');
                }
                else{
                    $completion_status = _l('Closed');
                }
                $data['completion_status'] = $completion_status;
                $update_sale_meeting_status  = $this->sale_review_meetings_model->update_due_sale_meeting_status($data,$meeting['id']);
             
            }
            return true;
        }
        else{
            return false;
        }
     
    }

    public function filter_index($id = '')
{
    close_setup_menu();

    if (!is_staff_member()) {
        access_denied('SaleReviewMeetings');
    }

    // Load your model
    $this->load->model('sale_review_meetings_model');

    $current_year_id = get_current_fiscal_year_id();
    if($current_year_id == null){
        set_alert('warning', _l('Current Financial Year Not Set'));
        redirect(admin_url('settings'));
    }
    
    // Get filter value from GET request
    $completion_status = $this->input->get('completion_status', true);

 

    // Pass filter value to the view to maintain selection
    $data['completion_status'] = $completion_status;

    $data['sale_meetings']  = $this->sale_review_meetings_model->get_sale_meetings('',[],$current_year_id,$completion_status);
    
    $data['title']    = _l('Sale Review Meetings');
    $data['table'] = App_table::find('sale_review_meetings');

    $data['sale_review_meeting_id']   = $id;
    $data['isKanBan'] = $this->session->has_userdata('leads_kanban_view') &&
     $this->session->userdata('leads_kanban_view') == 'true';
     
    $this->load->view('admin/sale_review_meetings/manage_sale_meetings', $data);
}


    /* List all leads */
    public function index($id = '')
    {
        close_setup_menu();

        if (!is_staff_member()) {
            access_denied('SaleReviewMeetings');
        }

        $data['switch_kanban'] = true;
        if ($this->session->userdata('leads_kanban_view') == 'true') {
            $data['switch_kanban'] = false;
            $data['bodyclass']     = 'kan-ban-body';
        }

        $data['staff'] = $this->staff_model->get('', ['active' => 1]);
        if (is_gdpr() && get_option('gdpr_enable_consent_for_leads') == '1') {
            $this->load->model('gdpr_model');
            $data['consent_purposes'] = $this->gdpr_model->get_consent_purposes();
        }
    
        $current_year_id = get_current_fiscal_year_id();
        if($current_year_id == null){
            set_alert('warning', _l('Current Financial Year Not Set'));
            redirect(admin_url('settings'));
        }
      
        $data['sale_meetings']  = $this->sale_review_meetings_model->get_sale_meetings('',[],$current_year_id);
    
        if(!empty($data['sale_meetings'])){
            foreach ($data['sale_meetings'] as $key => $value) {
                $current_meeting_ids[] = $value['id'];
            }
        }
        else{
            $current_meeting_ids = [];
        }
    
        $data['sale_meeting_updates_data']  = $this->sale_review_meetings_model->get_sale_meeting_updates_data($current_meeting_ids);
        // print_r($data['sale_meeting_updates_data']);
        // exit;

        $data['title']    = _l('Sale Review Meetings');
        $data['table'] = App_table::find('sale_review_meetings');
 
        $data['sale_review_meeting_id']   = $id;
        $data['isKanBan'] = $this->session->has_userdata('leads_kanban_view') &&
            $this->session->userdata('leads_kanban_view') == 'true';
         
        $this->load->view('admin/sale_review_meetings/manage_sale_meetings', $data);
    }

    public function table()
    {
        if (!is_staff_member()) {
            ajax_access_denied();
        }

        App_table::find('sale_review_meetings')->output();
    }

 
    public function member($id = '')
    {
        if (staff_cant('view', 'staff')) {
            access_denied('SaleReviewMeetings');
        }
        $this->load->model('departments_model');
        $this->load->model('staff_model');
        if ($this->input->post()) {
            $post_data                = $this->input->post();
            if (!$this->input->post('id')) {
            $post_data['password'] = $this->input->post('password', false);
                if (staff_cant('create', 'staff')) {
                    access_denied('staff');
                }
                $id = $this->staff_model->add_with_visit($post_data);
                if ($id) {
                    if($id == 'non_unique_email'){
                        set_alert('warning', _l('Given Email Already Exists'));
                        echo json_encode(['success' => false, 'id' => 0, 'first_name' => $post_data['firstname'], 'last_name' => $post_data['lastname']]);
                    }
                    else{
                        handle_staff_profile_image_upload($id);
                        echo json_encode(['success' => $id ? true : false, 'id' => $id, 'first_name' => $post_data['firstname'], 'last_name' => $post_data['lastname']]);
                    }
                  
                    // set_alert('success', _l('added_successfully', _l('staff_member')));
                    // redirect(admin_url('staff/member/' . $id));
                }
            } 
          
            die;
        }
    }



    public function salereviewmeeting($id = '')
    {
        if (staff_cant('edit', 'sale_review_meetings') && staff_cant('create', 'sale_review_meetings')) {
            access_denied('SaleReviewMeetings');
        }

        if ($this->input->post()) {
            $data                = $this->input->post();
          
            if ($id == '') {    // CREATE CASE
              
                if (staff_cant('create', 'sale_review_meetings')) {
                    access_denied('SaleReviewMeetings');
                }

          
                $current_year_id = get_current_fiscal_year_id();
                if($current_year_id == null){
                    set_alert('warning', _l('Current Financial Year Not Set'));
                    redirect(admin_url('settings'));
                }
                $data['fiscal_year_id'] = $current_year_id;
                $date = $data['date'];
                $deadline = $data['deadline'];
                $rev_deadline = $data['rev_deadline'];

                if($deadline){     
                    $datetimeDeadLine = new DateTime($deadline);
                    $datetimeDate = new DateTime($date);
                    if ($datetimeDeadLine <= $datetimeDate) {
                        set_alert('warning', _l('Deadline Date must be greater than due date'));
                        redirect(admin_url('SaleReviewMeetings/salereviewmeeting'));
                    } 
                    if($rev_deadline){
                        $datetimeRevDeadLine = new DateTime($rev_deadline);
                        if ($datetimeRevDeadLine <= $datetimeDeadLine) {
                            set_alert('warning', _l('Revision Deadline Date must be greater than deadline date'));
                            redirect(admin_url('SaleReviewMeetings/salereviewmeeting'));
                        } 
                    }
                }
                else{
                    if($rev_deadline){
                        set_alert('warning', _l('Revision Deadline Date can not be entered as deadline date is not mentioned'));
                        redirect(admin_url('SaleReviewMeetings/salereviewmeeting'));
                    }
                }
              
                // Check for null or empty values
                $hasEmptyValuesStaff = in_array(null, $data['staff_id'], true) || in_array('', $data['staff_id'], true);

                // Alternative: Using array_filter
                $filteredStaff = array_filter($data['staff_id'], function($value) {
                    return $value === null || $value === '';
                });

                if ($hasEmptyValuesStaff || !empty($filteredStaff)) {
                    set_alert('warning', _l('Please Select Required Meeting Attendees'));
                    redirect(admin_url('SaleReviewMeetings/salereviewmeeting'));
                } 

                // Initialize an empty array to hold the final result
                $resultArray = [];
                for ($i = 0; $i < count($data['staff_id']); $i++) {
                    // Use the staff_id as the key and attendee_status as the value
                    $resultArray[$data['staff_id'][$i]] = $data['attendee_status'][$i];
                }

            

                $id = $this->sale_review_meetings_model->add_sale_review_meeting($data);
                // $id = 7;
                if ($id) {
                    if(!empty($resultArray)){
                        foreach ($resultArray as $key => $value) {
                            $data2['sale_review_meeting_id'] = $id;
                            $data2['staff_id'] = $key;
                            $data2['status'] = $value;
                            $assignees[] = $key;
                            $this->sale_review_meetings_model->add_sale_review_meeting_attendees($data2);
                        }        
                    }
                    else{
                        $assignees = array();
                    }
                   
                    ///////////////////////////////////
                    if (staff_cant('edit', 'tasks') && staff_cant('create', 'tasks')) {
                        set_alert('success',  _l('Sale Review Meeting Added Successfully But Its Task Is Not Added Because User Has No Permission Of It'));
                        redirect(admin_url('SaleReviewMeetings/view/'.$id));
                        ajax_access_denied();
                    }
                    $task_data = [];
                   
                    if ($data['date']) {
                        $task_data['startdate'] = to_sql_date($data['date']);
                    }
                    if ($data['deadline']) {
                        $task_data['duedate'] = to_sql_date($data['deadline']);
                    }
                    $task_data['dateadded']             = date('Y-m-d H:i:s');
                    $task_data['name'] = _l('Sale Review Meeting No. '.$id.' Task');
                    $task_data['description'] = $data['action'];
                    $task_data['addedfrom']             = get_staff_user_id();
                    $task_data['is_added_from_contact'] = 0;
                    $defaultStatus = get_option('default_task_status');
                    if ($defaultStatus == 'auto') {
                        if (date('Y-m-d') >= $task_data['startdate']) {
                            $task_data['status'] = 4;
                        } else {
                            $task_data['status'] = 1;
                        }
                    } else {
                        $task_data['status'] = $defaultStatus;
                    }
                    $task_data['is_public'] = 1;
                    $task_data['priority'] = 2;
                    $task_data['recurring']    = 0;
                    $task_data['repeat_every'] = null;
                    $task_data['visible_to_client'] = 0;
                    $task_data['billable'] = 0;
                    $task_data['milestone'] = 0;
                    $task_data['sale_review_meeting_id'] = $id;
                    // if (isset($data['staff_id'])) {
                    //     $assignees[] = $data['staff_id'];
                    //     unset($data['assignees']);
                    // }
                    // else{
                    //     $assignees = array();
                    // }
                    $task_id      = $this->tasks_model->add_sale_review_task($task_data,$assignees);
                
                    if ($task_id) {
                        $data2['task_id'] = $task_id;
                        $update = $this->sale_review_meetings_model->update_sale_review_meeting_with_task_id($data2,$id);
                    
                        if($update){
                            set_alert('success', _l('Sale Review Meeting Added Successfully With Its Relevant Task'));
                            // redirect(admin_url('SaleReviewMeetings'));
                            redirect(admin_url('SaleReviewMeetings/view/'.$id));
                        }
                        else{
                            set_alert('success', _l('Sale Review Meeting Added Successfully But Its Task Is Not Added Due To Some Issue'));
                            // redirect(admin_url('SaleReviewMeetings'));
                            redirect(admin_url('SaleReviewMeetings/view/'.$id));
                        }
                    }
                    else{
                        set_alert('success', _l('Sale Review Meeting Added Successfully But Its Task Is Not Added Due To Some Issue'));
                        // redirect(admin_url('SaleReviewMeetings'));
                        redirect(admin_url('SaleReviewMeetings/view/'.$id));
                    }
                    ///////////////////////////////////
                 
                }
            } 
            else {      // EDIT CASE
                
                if (staff_cant('edit', 'sale_review_meetings')) {
                    access_denied('SaleReviewMeetings');
                }
            
                // if(!isset($data['members_visited'])){
                //     set_alert('warning', _l('Please Select At Least One Visit Member'));
                //     redirect(admin_url('visitplans/visitplan/'.$id));
                // }
                $date = $data['date'];
                $deadline = $data['deadline'];
                $rev_deadline = $data['rev_deadline'];
                if($deadline){     
                    $datetimeDeadLine = new DateTime($deadline);
                    $datetimeDate = new DateTime($date);
                    if ($datetimeDeadLine <= $datetimeDate) {
                        set_alert('warning', _l('Deadline Date must be greater than due date'));
                        redirect(admin_url('SaleReviewMeetings/salereviewmeeting/'.$id));
                    } 
                    if($rev_deadline){
                        $datetimeRevDeadLine = new DateTime($rev_deadline);
                        if ($datetimeRevDeadLine <= $datetimeDeadLine) {
                            set_alert('warning', _l('Revision Deadline Date must be greater than deadline date'));
                            redirect(admin_url('SaleReviewMeetings/salereviewmeeting/'.$id));
                        } 
                    }
                }
                else{
                    if($rev_deadline){
                        set_alert('warning', _l('Revision Deadline Date can not be entered as deadline date is not mentioned'));
                        redirect(admin_url('SaleReviewMeetings/salereviewmeeting/'.$id));
                    }
                }

                  // Check for null or empty values
                  $hasEmptyValuesStaff = in_array(null, $data['staff_id'], true) || in_array('', $data['staff_id'], true);

                  // Alternative: Using array_filter
                  $filteredStaff = array_filter($data['staff_id'], function($value) {
                      return $value === null || $value === '';
                  });
  
                  if ($hasEmptyValuesStaff || !empty($filteredStaff)) {
                      set_alert('warning', _l('Please Select Required Meeting Attendees'));
                      redirect(admin_url('SaleReviewMeetings/salereviewmeeting/'.$id));
                  } 
  
                  // Initialize an empty array to hold the final result
                  $resultArray = [];
                  for ($i = 0; $i < count($data['staff_id']); $i++) {
                      // Use the staff_id as the key and attendee_status as the value
                      $resultArray[$data['staff_id'][$i]] = $data['attendee_status'][$i];
                  }


                $success = $this->sale_review_meetings_model->update_sale_review_meeting($data, $id);
                if ($success) {
                    if(!empty($resultArray)){
                        $this->sale_review_meetings_model->delete_sale_review_meeting_attendees($success);
                        foreach ($resultArray as $key => $value) {
                            $data2['sale_review_meeting_id'] = $success;
                            $data2['staff_id'] = $key;
                            $data2['status'] = $value;
                            $assignees[] = $key;
                            $this->sale_review_meetings_model->add_sale_review_meeting_attendees($data2);
                        }        
                    }
                    else{
                        $assignees = array();
                    }

                    ///////////////////////////////////////////////////////////
                    if (staff_cant('edit', 'tasks')) {
                        set_alert('success',  _l('Sale Review Meeting Updated Successfully But Its Task Is Not Updated Because User Has No Permission Of It'));
                        // redirect(admin_url('SaleReviewMeetings'));
                        redirect(admin_url('SaleReviewMeetings/view/'.$id));
                        ajax_access_denied();

                    }
                    $task_data = [];
                   
                    if ($data['date']) {
                        $task_data['startdate'] = to_sql_date($data['date']);
                    }
                    if ($data['deadline']) {
                        $task_data['duedate'] = to_sql_date($data['deadline']);
                    }
                    $task_data['dateadded']             = date('Y-m-d H:i:s');
                    $task_data['name'] = _l('Sale Review Meeting No. '.$id.' Task');
                    $task_data['description'] = $data['action'];
                    $task_data['addedfrom']             = get_staff_user_id();
                    $task_data['is_added_from_contact'] = 0;
                    $defaultStatus = get_option('default_task_status');
                    if ($defaultStatus == 'auto') {
                        if (date('Y-m-d') >= $task_data['startdate']) {
                            $task_data['status'] = 4;
                        } else {
                            $task_data['status'] = 1;
                        }
                    } else {
                        $task_data['status'] = $defaultStatus;
                    }
                    $task_data['is_public'] = 1;
                    $task_data['priority'] = 2;
                    $task_data['recurring']    = 0;
                    $task_data['repeat_every'] = null;
                    $task_data['visible_to_client'] = 0;
                    $task_data['billable'] = 0;
                    $task_data['milestone'] = 0;
                    $task_data['sale_review_meeting_id'] = $id;
                    // if (isset($data['staff_id'])) {
                    //     $assignees[] = $data['staff_id'];
                    //     unset($data['assignees']);
                    // }
                    // else{
                    //     $assignees = array();
                    // }
                    $saleMeeting = $this->sale_review_meetings_model->get_sale_meetings($id);
                    
                    if($saleMeeting->task_id){
                        $task_id      = $this->tasks_model->update_sale_review_task($task_data,$saleMeeting->task_id,$assignees);
                        if ($task_id) {
                         
                            set_alert('success', _l('Sale Review Meeting Updated Successfully With Its Relevant Task'));
                            // redirect(admin_url('SaleReviewMeetings'));
                            redirect(admin_url('SaleReviewMeetings/view/'.$id));
                          
                        }
                        else{
                            set_alert('success', _l('Sale Review Meeting Updated Successfully But Its Task Is Not Updated Due To Some Issue'));
                            // redirect(admin_url('SaleReviewMeetings'));
                            redirect(admin_url('SaleReviewMeetings/view/'.$id));
                        }
                    }
                    else{
                        $task_id      = $this->tasks_model->add_sale_review_task($task_data,$assignees);
                        if ($task_id) {
                            $data2['task_id'] = $task_id;
                            $update = $this->sale_review_meetings_model->update_sale_review_meeting_with_task_id($data2,$id);
                            set_alert('success', _l('Sale Review Meeting Updated Successfully With Its Relevant Task'));
                            // redirect(admin_url('SaleReviewMeetings'));
                            redirect(admin_url('SaleReviewMeetings/view/'.$id));
                            if($update){
                                set_alert('success', _l('Sale Review Meeting Updated Successfully With Its Relevant Task'));
                                // redirect(admin_url('SaleReviewMeetings'));
                                redirect(admin_url('SaleReviewMeetings/view/'.$id));
                            }
                            else{
                                set_alert('success', _l('Sale Review Meeting Updated Successfully But Its Task Is Not Updated Due To Some Issue'));
                                // redirect(admin_url('SaleReviewMeetings'));
                                redirect(admin_url('SaleReviewMeetings/view/'.$id));
                            }
                        }
                        else{
                            set_alert('success', _l('Sale Review Meeting Updated Successfully But Its Task Is Not Updated Due To Some Issue'));
                            // redirect(admin_url('SaleReviewMeetings'));
                            redirect(admin_url('SaleReviewMeetings/view/'.$id));
                        }
                    }
                  
                  

                }
                // redirect(admin_url('visitplans/view/' . $id));
                // redirect(admin_url('SaleReviewMeetings'));
                redirect(admin_url('SaleReviewMeetings/view/'.$id));
            }
        }
        if ($id == '') {
            $title                            = _l('add_new', _l('Sale Review Meeting'));
        } 
        else 
        {
          

            $attendee_array = array();
            $data['sale_review_meeting']  = $this->sale_review_meetings_model->get_sale_meetings($id);
            $attendees  = $this->sale_review_meetings_model->get_sale_meeting_attendees($id);
            if(!empty($attendees)){
                foreach ($attendees as $key => $value) {
                    $attendee_array[] = [
                        'staff_id' => $value['staff_id'],
                        'status' => $value['status'],
                    ];
                }
            }
          $data['attendees'] = $attendee_array;
            // $data['sale_review_meeting_updates'] = $this->sale_review_meetings_model->get_sale_meeting_updates($id);
            $title                   = _l('edit', _l('Sale Review Meeting'));
        }

        if ($this->input->get('customer_id')) {
            $data['customer_id'] = $this->input->get('customer_id');
        }

    
        $data['settings'] = $this->projects_model->get_settings();
        $data['statuses'] = $this->projects_model->get_project_statuses();
        $data['staff']    = $this->staff_model->get('', ['active' => 1]);

        $data['title'] = $title;
        $this->load->view('admin/sale_review_meetings/sale_meeting', $data);
    }




    public function sale_review_meeting_update($id = '')
    {
        if (staff_cant('edit', 'sale_review_meeting_updates') && staff_cant('create', 'sale_review_meeting_updates')) {
            access_denied('SaleReviewMeetings');
        }

   
        if ($this->input->post()) {
            $data                = $this->input->post();
            if ($this->session->userdata('staff_logged_in')) {
                $user_id = $this->session->userdata('staff_user_id');
                $user_type = 'staff';
            } 
          
            elseif ($this->session->userdata('client_logged_in')) {
                $user_id = $this->session->userdata('client_user_id');
                $user_type = 'contact';
            } 
            else {
                $user_id = null;
                $user_type = null;
            }
         
                if (staff_cant('create', 'sale_review_meeting_updates')) {
                    access_denied('SaleReviewMeetings');
                }
                $data['edit_by'] = $user_id;
                $data['edit_by_type'] = $user_type;
            
                $id = $this->sale_review_meetings_model->add_sale_review_meeting_update($data);
                if ($id) {
                    set_alert('success', _l('added_successfully', _l('Sale Review Meeting Update')));
                    redirect(previous_url() ?: $_SERVER['HTTP_REFERER']);
                    // redirect(admin_url('SaleReviewMeetings'));
                }
          
        }
     
    }



    public function view($id)
    {
      
        if (staff_can('view', 'sale_review_meeting_updates') || $this->sale_review_meetings_model->is_exists($id)) {
          

            $current_year_id = get_current_fiscal_year_id();
            if($current_year_id == null){
                set_alert('warning', _l('Current Financial Year Not Set'));
                redirect(admin_url('settings'));
            }

            close_setup_menu();
            $sale_meeting = $this->sale_review_meetings_model->get_sale_meetings($id);
         
            $get_prev_sale_meeting = $this->sale_review_meetings_model->get_prev_sale_meeting($id,$current_year_id);
            $get_next_sale_meeting = $this->sale_review_meetings_model->get_next_sale_meeting($id,$current_year_id);

            if($get_prev_sale_meeting){
                $prev_sale_meeting_id = $get_prev_sale_meeting->id;
            }
            else{
                $prev_sale_meeting_id = null;
            }

            if($get_next_sale_meeting){
                $next_sale_meeting_id = $get_next_sale_meeting->id;
            }
            else{
                $next_sale_meeting_id = null;
            }

        
            if (!$sale_meeting) {
                blank_page(_l('Sale Review Meeting Not Found'));
            }

            $saleMeetingUpdates = $this->sale_review_meetings_model->get_meeting_updates($sale_meeting->id);
      
            $data['sale_meeting_updates'] = $saleMeetingUpdates;
            $data['sale_meeting']  = $sale_meeting;
            $data['prev_sale_meeting_id']  = $prev_sale_meeting_id;
            $data['next_sale_meeting_id']  = $next_sale_meeting_id;
            $data['currency'] = $this->projects_model->get_currency($id);
            $data['staff']   = $this->staff_model->get('', ['active' => 1]);
        

            $data['title']          = _l('Sale Review Meeting No.').$data['sale_meeting']->id;
        
            $attendee_array = array();
            $data['sale_review_meeting']  = $this->sale_review_meetings_model->get_sale_meetings($data['sale_meeting']->id);
            $attendees  = $this->sale_review_meetings_model->get_sale_meeting_attendees_with_relations($data['sale_meeting']->id);
         
            if(!empty($attendees)){
                foreach ($attendees as $key => $value) {
                    $attendee_array[] = [
                        'staff_id' => $value['member_id'],
                        'staff_name' => $value['member_first_name'].' '.$value['member_last_name'],
                        'staff_role' => $value['member_role'],
                        'status' => $value['member_status'],
                    ];
                }
            }
          $data['attendees'] = $attendee_array;
        
            $this->load->view('admin/sale_review_meetings/view', $data);
        } else {
            access_denied('SaleReviewMeetings');
        }
    }

    public function delete_sale_meeting($sale_meeting_id)
    {
        if (staff_can('delete', 'sale_review_meetings')) {
          
            $sale_review_meeting = $this->sale_review_meetings_model->get_sale_meetings($sale_meeting_id);
            $success = $this->sale_review_meetings_model->delete_sale_review_meeting($sale_meeting_id);
          
            if ($success) {
                set_alert('success', _l('deleted', _l('Sale Review Meeting')));
                // redirect(previous_url() ?: $_SERVER['HTTP_REFERER']);
                redirect(admin_url('SaleReviewMeetings'));
            } 
            else {
                set_alert('warning', _l('problem_deleting', _l('Sale Review Meeting')));
                redirect(admin_url('SaleReviewMeetings'));
            }
        }
    }


   
}
