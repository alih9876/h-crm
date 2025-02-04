<?php

use app\services\imap\Imap;
use app\services\LeadProfileBadges;
use app\services\leads\LeadsKanban;
use app\services\imap\ConnectionErrorException;
use Ddeboer\Imap\Exception\MailboxDoesNotExistException;

header('Content-Type: text/html; charset=utf-8');
defined('BASEPATH') or exit('No direct script access allowed');

class ProductCategories extends AdminController
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('product_categories_model');
        $this->load->model('departments_model');
        $this->load->helper('date');
    }

    public function index($id = '')
    {
     
     
        // $current_year_id = get_current_fiscal_year_id();
        // $current_year = get_current_fiscal_year();
     
        close_setup_menu();

        if (!is_staff_member()) {
            access_denied('ProductCategories');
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
        $data['product_categories']  = $this->product_categories_model->get_categories();
        $data['title']    = _l('Product Types');
        $data['table'] = App_table::find('product_categories');
        // in case accesed the url leads/index/ directly with id - used in search
        $data['product_category_id']   = $id;
        $data['isKanBan'] = $this->session->has_userdata('leads_kanban_view') &&
            $this->session->userdata('leads_kanban_view') == 'true';
        
            $departments                = $this->departments_model->get();
            $data['departments'] = $departments;


        $this->load->view('admin/product_categories/manage_categories', $data);
    }

    public function table()
    {
        if (!is_staff_member()) {
            ajax_access_denied();
        }
        App_table::find('product_categories')->output();
    }

    public function productcategory($id = '')
    {
        if (staff_cant('edit', 'product_categories') && staff_cant('create', 'product_categories')) {
            access_denied('ProductCategories');
        }

      

        if ($this->input->post()) {
            $data                = $this->input->post();
            if ($id == '') {    // CREATE CASE
             
                if (staff_cant('create', 'product_categories')) {
                    access_denied('ProductCategories');
                }

                // $category_name = $data['name'];
                // $isExists = $this->product_categories_model->is_exists($category_name);
                // if($isExists){
                //     set_alert('warning', _l('Category With Given Name Already Exists'));
                //     redirect(admin_url('ProductCategories'));
                // }
                $segment_code = $data['code'];
                $isExists = $this->product_categories_model->is_exists($segment_code);
                if($isExists){
                    set_alert('warning', _l('Product Segment With Given Code Already Exists'));
                    redirect(admin_url('ProductCategories'));
                }

                $id = $this->product_categories_model->add_category($data);
                if ($id) {
                    set_alert('success', _l('added_successfully', _l('Product Segment')));
                    redirect(admin_url('ProductCategories'));
                }
            } 
            else {      // EDIT CASE
              
                if (staff_cant('edit', 'product_categories')) {
                    access_denied('ProductCategories');
                }
            
                $segment_code = $data['code'];
                $isExists = $this->product_categories_model->is_exists_with_edit($segment_code,$id);
             
                if($isExists){
                    set_alert('warning', _l('Product Segment With Given Code Already Exists'));
                    redirect(admin_url('ProductCategories'));
                }

                $success = $this->product_categories_model->update_category($data, $id);
             
                if ($success) {
                    set_alert('success', _l('updated_successfully', _l('Product Segment')));
                }
                redirect(admin_url('ProductCategories'));
            }
        }
        if ($id == '') {
            $title                            = _l('add_new', _l('Product Segment'));
            if ($this->input->get('via_estimate_id')) {
                $this->load->model('estimates_model');
            }
        } 
        else 
        {
            $data['product_category']  = $this->product_categories_model->get_categories($id);
            $title                   = _l('edit', _l('Product Segment'));
        }

        if ($this->input->get('customer_id')) {
            $data['customer_id'] = $this->input->get('customer_id');
        }
     
        $data['settings'] = $this->projects_model->get_settings();
        $data['staff']    = $this->staff_model->get('', ['active' => 1]);

        $departments                = $this->departments_model->get();
        $data['departments'] = $departments;

        $data['title'] = $title;
        $this->load->view('admin/product_categories/product_category', $data);
    }

 


    public function view($id)
    {
      
        if (staff_can('view', 'product_categories') || $this->product_categories_model->is_exists_with_id($id)) {
          

            close_setup_menu();
            $product_segment = $this->product_categories_model->get_categories($id);
         

            if (!$product_segment) {
                blank_page(_l('Product Segment Not Found'));
            }

            $data['product_segment']  = $product_segment;
            // $data['currency'] = $this->projects_model->get_currency($id);
            // $data['staff']   = $this->staff_model->get('', ['active' => 1]);
        

            $data['title']          = _l('Product Segment Code.').$data['product_segment']->code;
        
            $this->load->view('admin/product_categories/view', $data);
        } else {
            access_denied('ProductCategories');
        }
    }


    public function delete_category($product_category_id)
    {
        if (staff_can('delete', 'product_category')) {
            $success1 = $this->product_categories_model->has_products($product_category_id);
          
            if($success1){
                set_alert('warning', _l('Given Product Segment Has Its Related Products Present. Delete Them First'));
                redirect(admin_url('ProductCategories'));
            }
            $success2 = $this->product_categories_model->delete_category($product_category_id);
  
            if ($success2) {
                set_alert('success', _l('deleted', _l('Product Segment')));
                // redirect(previous_url() ?: $_SERVER['HTTP_REFERER']);
                redirect(admin_url('ProductCategories'));
            } 
            else {
                set_alert('warning', _l('problem_deleting', _l('Product Segment')));
                redirect(admin_url('ProductCategories'));
            }
        }
    }


 
}
