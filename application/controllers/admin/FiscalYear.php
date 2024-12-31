<?php

use app\services\imap\Imap;
use app\services\LeadProfileBadges;
use app\services\leads\LeadsKanban;
use app\services\imap\ConnectionErrorException;
use Ddeboer\Imap\Exception\MailboxDoesNotExistException;

header('Content-Type: text/html; charset=utf-8');
defined('BASEPATH') or exit('No direct script access allowed');

class FiscalYear extends AdminController
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('fiscal_year_model');
        $this->load->helper('date');
    }

    /* List all fiscal_years */
    public function index($id = '')
    {
     
        // $current_year_id = get_current_fiscal_year_id();
        // $current_year = get_current_fiscal_year();
        // print_r($current_year);
        // exit;
        close_setup_menu();

        if (!is_staff_member()) {
            access_denied('FiscalYear');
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
        $data['summary']  = get_leads_summary();
        $data['fiscal_years']  = $this->fiscal_year_model->get_fiscal_years();
        $data['title']    = _l('Financial Year');
        $data['table'] = App_table::find('fiscal_year');
        // in case accesed the url leads/index/ directly with id - used in search
        $data['fiscal_year_id']   = $id;
        $data['isKanBan'] = $this->session->has_userdata('leads_kanban_view') &&
            $this->session->userdata('leads_kanban_view') == 'true';
        
        $this->load->view('admin/fiscal_year/manage_fiscal_years', $data);
    }

    public function table()
    {
        if (!is_staff_member()) {
            ajax_access_denied();
        }

        App_table::find('fiscal_year')->output();
    }

    public function fiscalyear($id = '')
    {
        if (staff_cant('edit', 'fiscal_year') && staff_cant('create', 'fiscal_year')) {
            access_denied('FiscalYear');
        }

        if ($this->input->post()) {
            $data                = $this->input->post();
          
            if ($id == '') {    // CREATE CASE
             
                if (staff_cant('create', 'fiscal_year')) {
                    access_denied('FiscalYear');
                }

                $year = $data['year'];
                $isExists = $this->fiscal_year_model->is_exists($year);
                if($isExists){
                    set_alert('warning', _l('Financial Year Already Exists'));
                    redirect(admin_url('FiscalYear'));
                }

                $id = $this->fiscal_year_model->add_fiscal_year($data);
                if ($id) {
                    set_alert('success', _l('added_successfully', _l('Financial Year')));
                    redirect(admin_url('FiscalYear'));
                }
            } 
            else {      // EDIT CASE
              
                if (staff_cant('edit', 'fiscal_year')) {
                    access_denied('FiscalYear');
                }
            

                $year = $data['year'];
                $isExists = $this->fiscal_year_model->is_exists_with_edit($year,$id);
                if($isExists){
                    set_alert('warning', _l('Financial Year Already Exists'));
                    redirect(admin_url('FiscalYear'));
                }

                $success = $this->fiscal_year_model->update_fiscal_year($data, $id);
             
                if ($success) {
                    set_alert('success', _l('updated_successfully', _l('Financial Year')));
                }
                redirect(admin_url('FiscalYear'));
            }
        }
        if ($id == '') {
            $title                            = _l('add_new', _l('Financial Year'));
            // $data['auto_select_billing_type'] = $this->projects_model->get_most_used_billing_type();

            if ($this->input->get('via_estimate_id')) {
                $this->load->model('estimates_model');
                // $data['estimate'] = $this->estimates_model->get($this->input->get('via_estimate_id'));
            }
        } 
        else 
        {
        
            $data['fiscal_year']  = $this->fiscal_year_model->get_fiscal_years($id);
            $title                   = _l('edit', _l('Financial Year'));
        }

        if ($this->input->get('customer_id')) {
            $data['customer_id'] = $this->input->get('customer_id');
        }
     
        $data['settings'] = $this->projects_model->get_settings();
        $data['staff']    = $this->staff_model->get('', ['active' => 1]);

        $data['title'] = $title;
        $this->load->view('admin/fiscal_year/fiscal_year', $data);
    }

 

    public function delete_fiscal_year($fiscal_year_id)
    {
        if (staff_can('delete', 'fiscal_year')) {
            $can_be_deleted  = $this->fiscal_year_model->can_be_deleted($fiscal_year_id);
            if(!$can_be_deleted){
                set_alert('warning', _l('Last Financial Year Can Not Be Deleted'));
                redirect(admin_url('FiscalYear'));
            }
         
            $success = $this->fiscal_year_model->delete_fiscal_year($fiscal_year_id);
          
            if ($success) {
                set_alert('success', _l('deleted', _l('Financial Year')));
                // redirect(previous_url() ?: $_SERVER['HTTP_REFERER']);
                redirect(admin_url('FiscalYear'));
            } 
            else {
                set_alert('warning', _l('problem_deleting', _l('Financial Year')));
                // redirect(admin_url('projects/view/' . $project_id));
                redirect(admin_url('FiscalYear'));
            }
        }
    }


 
}
