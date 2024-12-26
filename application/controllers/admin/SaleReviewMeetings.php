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
                if ($id) {
                    set_alert('success', _l('added_successfully', _l('Sale Review Meeting')));
                    redirect(admin_url('salereviewmeetings'));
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
                    set_alert('success', _l('updated_successfully', _l('Sale Review Meeting')));
                }
                // redirect(admin_url('visitplans/view/' . $id));
                redirect(admin_url('salereviewmeetings'));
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
                    redirect(admin_url('salereviewmeetings'));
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
                redirect(admin_url('salereviewmeetings'));
            } 
            else {
                set_alert('warning', _l('problem_deleting', _l('Sale Review Meeting')));
                redirect(admin_url('salereviewmeetings'));
            }
        }
    }


   
}
