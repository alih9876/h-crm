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
     
        check_current_fiscal_year_id();
        $this->load->library('session'); // Ensure the session library is loaded
        $this->load->model('sale_review_meetings_model');
        $this->load->model('projects_model');
        $this->load->model('currencies_model');
        $this->load->model('departments_model');
        $this->load->helper('date');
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
             
                $id = $this->sale_review_meetings_model->add_sale_review_meeting($data);
                // $id = 7;
                if ($id) {
                    ///////////////////////////////////
                    if (staff_cant('edit', 'tasks') && staff_cant('create', 'tasks')) {
                        set_alert('success',  _l('Sale Review Meeting Added Successfully But Its Task Is Not Added Because User Has No Permission Of It'));
                        redirect(admin_url('SaleReviewMeetings'));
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
                    if (isset($data['staff_id'])) {
                        $assignees[] = $data['staff_id'];
                        unset($data['assignees']);
                    }
                    else{
                        $assignees = array();
                    }
                    $task_id      = $this->tasks_model->add_sale_review_task($task_data,$assignees);
                
                    if ($task_id) {
                        $data2['task_id'] = $task_id;
                        $update = $this->sale_review_meetings_model->update_sale_review_meeting_with_task_id($data2,$id);
                    
                        if($update){
                            set_alert('success', _l('Sale Review Meeting Added Successfully With Its Relevant Task'));
                            redirect(admin_url('SaleReviewMeetings'));
                        }
                        else{
                            set_alert('success', _l('Sale Review Meeting Added Successfully But Its Task Is Not Added Due To Some Issue'));
                            redirect(admin_url('SaleReviewMeetings'));
                        }
                    }
                    else{
                        set_alert('success', _l('Sale Review Meeting Added Successfully But Its Task Is Not Added Due To Some Issue'));
                        redirect(admin_url('SaleReviewMeetings'));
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
                $success = $this->sale_review_meetings_model->update_sale_review_meeting($data, $id);
                if ($success) {
                    ///////////////////////////////////////////////////////////
                    if (staff_cant('edit', 'tasks')) {
                        set_alert('success',  _l('Sale Review Meeting Updated Successfully But Its Task Is Not Updated Because User Has No Permission Of It'));
                        redirect(admin_url('SaleReviewMeetings'));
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
                    if (isset($data['staff_id'])) {
                        $assignees[] = $data['staff_id'];
                        unset($data['assignees']);
                    }
                    else{
                        $assignees = array();
                    }
                    $saleMeeting = $this->sale_review_meetings_model->get_sale_meetings($id);
                    
                    if($saleMeeting->task_id){
                        $task_id      = $this->tasks_model->update_sale_review_task($task_data,$saleMeeting->task_id,$assignees);
                        if ($task_id) {
                         
                            set_alert('success', _l('Sale Review Meeting Updated Successfully With Its Relevant Task'));
                            redirect(admin_url('SaleReviewMeetings'));
                          
                        }
                        else{
                            set_alert('success', _l('Sale Review Meeting Updated Successfully But Its Task Is Not Updated Due To Some Issue'));
                            redirect(admin_url('SaleReviewMeetings'));
                        }
                    }
                    else{
                        $task_id      = $this->tasks_model->add_sale_review_task($task_data,$assignees);
                        if ($task_id) {
                            $data2['task_id'] = $task_id;
                            $update = $this->sale_review_meetings_model->update_sale_review_meeting_with_task_id($data2,$id);
                            set_alert('success', _l('Sale Review Meeting Updated Successfully With Its Relevant Task'));
                            redirect(admin_url('SaleReviewMeetings'));
                            if($update){
                                set_alert('success', _l('Sale Review Meeting Updated Successfully With Its Relevant Task'));
                                redirect(admin_url('SaleReviewMeetings'));
                            }
                            else{
                                set_alert('success', _l('Sale Review Meeting Updated Successfully But Its Task Is Not Updated Due To Some Issue'));
                                redirect(admin_url('SaleReviewMeetings'));
                            }
                        }
                        else{
                            set_alert('success', _l('Sale Review Meeting Updated Successfully But Its Task Is Not Updated Due To Some Issue'));
                            redirect(admin_url('SaleReviewMeetings'));
                        }
                    }
                  
                  

                }
                // redirect(admin_url('visitplans/view/' . $id));
                redirect(admin_url('SaleReviewMeetings'));
            }
        }
        if ($id == '') {
            $title                            = _l('add_new', _l('Sale Review Meeting'));
        } 
        else 
        {
          

            $data['sale_review_meeting']  = $this->sale_review_meetings_model->get_sale_meetings($id);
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
                    redirect(admin_url('SaleReviewMeetings'));
                }
          
        }
     
    }



    public function view($id)
    {
      
        if (staff_can('view', 'sale_review_meeting_updates') || $this->sale_review_meetings_model->is_exists($id)) {
          

            close_setup_menu();
            $sale_meeting = $this->sale_review_meetings_model->get_sale_meetings($id);
         

            if (!$sale_meeting) {
                blank_page(_l('Sale Review Meeting Not Found'));
            }

            $saleMeetingUpdates = $this->sale_review_meetings_model->get_meeting_updates($sale_meeting->id);
      
            $data['sale_meeting_updates'] = $saleMeetingUpdates;
            $data['sale_meeting']  = $sale_meeting;
            $data['currency'] = $this->projects_model->get_currency($id);
            $data['staff']   = $this->staff_model->get('', ['active' => 1]);
        

            $data['title']          = _l('Sale Review Meeting No.').$data['sale_meeting']->id;
        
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
