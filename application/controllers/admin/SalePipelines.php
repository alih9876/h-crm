<?php

use app\services\imap\Imap;
use app\services\LeadProfileBadges;
use app\services\leads\LeadsKanban;
use app\services\imap\ConnectionErrorException;
use Ddeboer\Imap\Exception\MailboxDoesNotExistException;

header('Content-Type: text/html; charset=utf-8');
defined('BASEPATH') or exit('No direct script access allowed');

class SalePipelines extends AdminController
{
    public function __construct()
    {
        parent::__construct();
        check_current_fiscal_year_id();
        $this->load->model('sale_pipelines_model');
        $this->load->model('departments_model');
        $this->load->model('products_model');
        $this->load->model('quarters_model');
 
        $this->load->helper('date');
    }

    public function index($id = '')
    {
    
        // $current_year_id = get_current_fiscal_year_id();
        // $current_year = get_current_fiscal_year();
        close_setup_menu();

        if (!is_staff_member()) {
            access_denied('SalePipelines');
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

        $data['sales_pipelines']  = $this->sale_pipelines_model->get_pipelines('',[],$current_year_id);
        $data['title']    = _l('Sale Pipelines');
        $data['table'] = App_table::find('sales_pipelines');

        $data['sale_pipeline_id']   = $id;
        $data['isKanBan'] = $this->session->has_userdata('leads_kanban_view') &&
            $this->session->userdata('leads_kanban_view') == 'true';
      
            $departments                = $this->departments_model->get();
            $data['departments'] = $departments;
            $products                = $this->products_model->get_products();
            $data['products'] = $products;
            $quarters                = $this->quarters_model->get_quarters();
            $data['quarters'] = $quarters;

        $this->load->view('admin/sale_pipelines/manage_pipelines', $data);
    }

    public function table()
    {
        if (!is_staff_member()) {
            ajax_access_denied();
        }

        App_table::find('sale_pipelines')->output();
    }

    public function sale_pipeline($id = '')
    {
        if (staff_cant('edit', 'sale_pipelines') && staff_cant('create', 'sale_pipelines')) {
            access_denied('SalePipelines');
        }

        $current_year_id = get_current_fiscal_year_id();
        if($current_year_id == null){
            set_alert('warning', _l('Current Financial Year Not Set'));
            redirect(admin_url('settings'));
        }
        
        if ($this->input->post()) {
            $data                = $this->input->post();
            if ($id == '') {    // CREATE CASE
                if (staff_cant('create', 'sale_pipelines')) {
                    access_denied('SalePipelines');
                }
             
               
                $data['fiscal_year_id'] = $current_year_id;
                $id = $this->sale_pipelines_model->add_pipeline($data);
                if ($id) {
                    set_alert('success', _l('added_successfully', _l('Sale Pipeline')));
                    redirect(admin_url('SalePipelines'));
                }
            } 
            else {      // EDIT CASE
              
                if (staff_cant('edit', 'sale_pipelines')) {
                    access_denied('SalePipelines');
                }
            
              
                $success = $this->sale_pipelines_model->update_pipeline($data, $id);
             
                if ($success) {
                    set_alert('success', _l('updated_successfully', _l('Sale Pipeline')));
                }
                redirect(admin_url('SalePipelines'));
            }
        }


        if ($id == '') {
            $title                            = _l('add_new', _l('Sale Pipeline'));
        } 
        else 
        {
            $data['sale_pipeline']  = $this->sale_pipelines_model->get_pipelines($id);
            $title                   = _l('edit', _l('Sale Pipeline'));
           
        }

        if ($this->input->get('customer_id')) {
            $data['customer_id'] = $this->input->get('customer_id');
        }
        $data['staff']    = $this->staff_model->get('', ['active' => 1]);
        $data['title'] = $title;
        $departments                = $this->departments_model->get();
        $data['departments'] = $departments;
        $products                = $this->products_model->get_products();
        $data['products'] = $products;
        $quarters                = $this->quarters_model->get_quarters();
        $data['quarters'] = $quarters;
      
        $this->load->view('admin/sale_pipelines/sale_pipeline', $data);
    }

 


    public function member($id = '')
    {
        if (staff_cant('view', 'staff')) {
            access_denied('SalePipelines');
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
                  
                
            } 
          
            die;
        }
    }
}



    public function delete_sale_pipeline($pipeline_id)
    {
        if (staff_can('delete', 'sale_pipelines')) {
            $success = $this->sale_pipelines_model->delete_pipeline($pipeline_id);
          
            if ($success) {
                set_alert('success', _l('deleted', _l('Sale Pipeline')));
                // redirect(previous_url() ?: $_SERVER['HTTP_REFERER']);
                redirect(admin_url('SalePipelines'));
            } 
            else {
                set_alert('warning', _l('problem_deleting', _l('Sale Pipeline')));
                // redirect(admin_url('projects/view/' . $project_id));
                redirect(admin_url('SalePipelines'));
            }
        }
    }


 
}
