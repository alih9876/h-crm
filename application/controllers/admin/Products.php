<?php

use app\services\imap\Imap;
use app\services\LeadProfileBadges;
use app\services\leads\LeadsKanban;
use app\services\imap\ConnectionErrorException;
use Ddeboer\Imap\Exception\MailboxDoesNotExistException;

header('Content-Type: text/html; charset=utf-8');
defined('BASEPATH') or exit('No direct script access allowed');

class Products extends AdminController
{
    public function __construct()
    {
        // print_r("11");
        // exit;
        parent::__construct();
        $this->load->model('products_model');
        $this->load->model('product_categories_model');
        $this->load->model('departments_model');
        $this->load->helper('date');
    }

    public function get_product_segment_name()
{
    $result = array();
    if ($this->input->is_ajax_request()) {
        $segment_id = $this->input->get('segment_id');
        // Your logic here
        $data  = $this->product_categories_model->get_categories($segment_id);
        if($data){
            $result = [
                'segment_name' => $data->name,
            ];
        }
      
        echo json_encode($result);
    }
}


    public function index($id = '')
    {
     
      
        // $current_year_id = get_current_fiscal_year_id();
        // $current_year = get_current_fiscal_year();
        close_setup_menu();

        if (!is_staff_member()) {
            access_denied('Products');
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
        $data['products']  = $this->products_model->get_products();
        $data['product_categories']  = $this->product_categories_model->get_categories();
        $data['title']    = _l('Products');
        $data['table'] = App_table::find('products');
        // in case accesed the url leads/index/ directly with id - used in search
        $data['product_id']   = $id;
        $data['isKanBan'] = $this->session->has_userdata('leads_kanban_view') &&
            $this->session->userdata('leads_kanban_view') == 'true';
      
            $departments                = $this->departments_model->get();
            $data['departments'] = $departments;

        $this->load->view('admin/products/manage_products', $data);
    }

    public function table()
    {
        if (!is_staff_member()) {
            ajax_access_denied();
        }

        App_table::find('products')->output();
    }

    public function product($id = '')
    {
        if (staff_cant('edit', 'products') && staff_cant('create', 'products')) {
            access_denied('Products');
        }

        if ($this->input->post()) {
            $data                = $this->input->post();
          
            if ($id == '') {    // CREATE CASE
                if (staff_cant('create', 'products')) {
                    access_denied('Products');
                }

                $product_code = $data['code'];
                $isExists = $this->products_model->is_exists($product_code);
                if($isExists){
                    set_alert('warning', _l('Product With Given Code Already Exists'));
                    redirect(admin_url('products'));
                }

             
                $id = $this->products_model->add_product($data);
                if ($id) {
                    set_alert('success', _l('added_successfully', _l('Product')));
                    redirect(admin_url('products'));
                }
            } 
            else {      // EDIT CASE
              
                if (staff_cant('edit', 'products')) {
                    access_denied('Products');
                }
            
                $product_code = $data['code'];
                $isExists = $this->products_model->is_exists_with_edit($product_code,$id);
             
                if($isExists){
                    set_alert('warning', _l('Product With Given Code Already Exists'));
                    redirect(admin_url('products'));
                }

                $productAttachments = $this->products_model->get_attachments($id);
                $success = $this->products_model->update_product($data, $id,$productAttachments);
             
                if ($success) {
                    set_alert('success', _l('updated_successfully', _l('Product')));
                }
                redirect(admin_url('products'));
            }
        }
        if ($id == '') {
            $title                            = _l('add_new', _l('Product'));
            if ($this->input->get('via_estimate_id')) {
                $this->load->model('estimates_model');
            }
            $data['product_attachments'] = array();
        } 
        else 
        {
            $data['product']  = $this->products_model->get_products($id);
            $title                   = _l('edit', _l('Product'));
            $productAttachments = $this->products_model->get_attachments($data['product']->id);
            $data['product_attachments'] = $productAttachments;
           
        }

        if ($this->input->get('customer_id')) {
            $data['customer_id'] = $this->input->get('customer_id');
        }
   
        $data['settings'] = $this->projects_model->get_settings();
        $data['staff']    = $this->staff_model->get('', ['active' => 1]);
        $data['product_categories']  = $this->product_categories_model->get_categories();
      
        $departments                = $this->departments_model->get();
        $data['departments'] = $departments;

        $data['title'] = $title;
      
        $this->load->view('admin/products/product', $data);
    }

 


    public function delete_attachment($id)
    {
     
        if (is_admin() || (!is_admin() && get_option('allow_non_admin_staff_to_delete_product_attachments') == '1')) {
            if (get_option('staff_access_only_assigned_departments') == 1 && !is_admin()) {
                $attachment = $this->products_model->get_attachments($id);
                $product     = $this->products_model->get_products($attachment->product_id);

                $this->load->model('departments_model');
                $staff_departments = $this->departments_model->get_staff_departments(get_staff_user_id(), true);
                if (!in_array($product->department, $staff_departments)) {
                    set_alert('danger', _l('Product access by department denied'));
                    redirect(admin_url('access_denied'));
                }
            }
          
            $this->products_model->delete_product_attachment($id);
        }

        redirect(previous_url() ?: $_SERVER['HTTP_REFERER']);
    }



    public function view($id)
    {
      
        if (staff_can('view', 'products') || $this->products_model->is_exists_with_id($id)) {
          

            close_setup_menu();
            $product = $this->products_model->get_products($id);
         

            if (!$product) {
                blank_page(_l('Product Not Found'));
            }

            $productAttachments = $this->products_model->get_attachments($product->id);
      
            $data['product_attachments'] = $productAttachments;
            $data['product']  = $product;
            $data['currency'] = $this->projects_model->get_currency($id);
            $data['staff']   = $this->staff_model->get('', ['active' => 1]);
        

            $data['title']          = _l('Product Code.').$data['product']->code;
        
            $this->load->view('admin/products/view', $data);
        } else {
            access_denied('SaleReviewMeetings');
        }
    }




    public function delete_product($product_id)
    {
        if (staff_can('delete', 'products')) {
            $productAttachments = $this->products_model->get_attachments($product_id);
            $success = $this->products_model->delete_product($product_id,$productAttachments);
          
            if ($success) {
                set_alert('success', _l('deleted', _l('Product')));
                // redirect(previous_url() ?: $_SERVER['HTTP_REFERER']);
                redirect(admin_url('products'));
            } 
            else {
                set_alert('warning', _l('problem_deleting', _l('Product')));
                // redirect(admin_url('projects/view/' . $project_id));
                redirect(admin_url('products'));
            }
        }
    }


 
}
