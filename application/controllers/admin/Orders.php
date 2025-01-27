<?php

use app\services\imap\Imap;
use app\services\LeadProfileBadges;
use app\services\leads\LeadsKanban;
use app\services\imap\ConnectionErrorException;
use Ddeboer\Imap\Exception\MailboxDoesNotExistException;

header('Content-Type: text/html; charset=utf-8');
defined('BASEPATH') or exit('No direct script access allowed');

class Orders extends AdminController
{
    public function __construct()
    {
        parent::__construct();
        check_current_fiscal_year_id();
        $this->load->library('session'); // Ensure the session library is loaded
        $this->load->model('orders_model');
        $this->load->model('staff_model');
        $this->load->model('currencies_model');
        $this->load->model('products_model');
        $this->load->model('leads_model');
        $this->load->model('proposals_model');
        $this->load->model('departments_model');
        $this->load->model('clients_model');
        $this->load->model('projects_model');
        $this->load->helper('date');
    }

    /* List all orders */
    public function index($id = '')
    {
        close_setup_menu();
        if (!is_staff_member()) {
            access_denied('Orders');
        }

        $current_year_id = get_current_fiscal_year_id();
        if($current_year_id == null){
            set_alert('warning', _l('Current Financial Year Not Set'));
            redirect(admin_url('settings'));
        }
      
        $data['orders']  = $this->orders_model->get_orders('',[],$current_year_id);
    
        $data['title']    = _l('Orders');
        $data['table'] = App_table::find('orders');
 
        $data['order_id']   = $id;
     
        $this->load->view('admin/orders/manage_orders', $data);
    }

    public function table()
    {
        if (!is_staff_member()) {
            ajax_access_denied();
        }

        App_table::find('orders')->output();
    }

 

    public function order($id = '')
    {
        if (staff_cant('edit', 'orders') && staff_cant('create', 'orders')) {
            access_denied('Orders');
        }
        $current_year_id = get_current_fiscal_year_id();
        if($current_year_id == null){
            set_alert('warning', _l('Current Financial Year Not Set'));
            redirect(admin_url('settings'));
        }

        if ($this->input->post()) {
            $data                = $this->input->post();
          
            if ($id == '') {    // CREATE CASE
             
                if (staff_cant('create', 'orders')) {
                    access_denied('Orders');
                }

                $data['fiscal_year_id'] = $current_year_id;

                $product_id = $this->input->post()['product_id'];
                if($product_id){
                    $current_year = get_current_fiscal_year();
                    $getProduct =$this->products_model->get_products($product_id);
                    $productCode = $getProduct->code;
                    // Get the next sequence number
                    $next_sequence_no = $this->orders_model->get_next_sequence_no();
                    $lastTwoDigits = substr($current_year, -2); // Extract the last two digits
                    $order_no = $productCode.$lastTwoDigits.$next_sequence_no;
                    $data['order_no'] = $order_no;
                    $data['sequence_no'] = $next_sequence_no;
                }
                else{
                    set_alert('warning', _l('Product Is Required'));
                    redirect(admin_url('orders/order'));
                }
                $id = $this->orders_model->add_order($data);
                if ($id) {
                    set_alert('success', _l('added_successfully', _l('Order')));
                    redirect(admin_url('orders'));
                }
            } 
            else {      // EDIT CASE
              
                if (staff_cant('edit', 'orders')) {
                    access_denied('Orders');
                }
    
                $success = $this->orders_model->update_order($data, $id);
             
                if ($success) {
                    set_alert('success', _l('updated_successfully', _l('Order')));
                }
                // redirect(admin_url('visitplans/view/' . $id));
                redirect(admin_url('orders'));
            }
        }
        if ($id == '') {
            $title                            = _l('add_new', _l('Order'));
        } 
        else 
        {
            $data['order']  = $this->orders_model->get_orders($id);
            $title                   = _l('edit', _l('Order'));

            $clientProjects               = $this->clients_model->get_projects($data['order']->client_id);
            $data['clientProjects'] = $clientProjects;
        }
 
        if ($this->input->get('customer_id')) {
            $data['customer_id'] = $this->input->get('customer_id');
        }


        $data['settings'] = $this->projects_model->get_settings();
        $data['statuses'] = $this->projects_model->get_project_statuses();
        $data['staff']    = $this->staff_model->get('', ['active' => 1]);

        $products                = $this->products_model->get_products();
        $data['products'] = $products;

        $leads                = $this->leads_model->get('',[],$current_year_id);
        $data['leads'] = $leads;

        $proposals               = $this->proposals_model->get('',[],$current_year_id);
        $data['proposals'] = $proposals;

        $clients               = $this->clients_model->get_with_contacts('',[]);
        $data['clients'] = $clients;

     

        $projects               = $this->projects_model->get('',[],$current_year_id);
        $data['projects'] = $projects;
        
      
        if ($this->input->get('customer_id')) {
            $data['customer_id'] = $this->input->get('customer_id');
        }
        $departments                = $this->departments_model->get();
        $data['departments'] = $departments;

        $whereStaff                 = [];
        if (get_option('access_tickets_to_none_staff_members') == 0) {
            $whereStaff['is_not_staff'] = 0;
        }
        $data['staff']     = $this->staff_model->get('', $whereStaff);
        


        $data['title'] = $title;
        $this->load->view('admin/orders/order', $data);
    }




 

    public function view($id)
    {
      
        if (staff_can('view', 'orders') || $this->orders_model->is_exists($id)) {
            close_setup_menu();
            $order = $this->orders_model->get_orders($id);
         
            if (!$order) {
                blank_page(_l('Order Not Found'));
            }
            $data['order']  = $order;
            $data['currency'] = $this->projects_model->get_currency($id);
            $data['staff']   = $this->staff_model->get('', ['active' => 1]);
        
            $data['title']          = _l('#').$data['order']->order_no;
        
            $this->load->view('admin/orders/view', $data);
        } else {
            access_denied('Orders');
        }
    }

    public function delete_order($order_id)
    {
        if (staff_can('delete', 'orders')) {
          
            $success = $this->orders_model->delete_order($order_id);
          
            if ($success) {
                set_alert('success', _l('deleted', _l('Order')));
                // redirect(previous_url() ?: $_SERVER['HTTP_REFERER']);
                redirect(admin_url('orders'));
            } 
            else {
                set_alert('warning', _l('problem_deleting', _l('Order')));
                redirect(admin_url('orders'));
            }
        }
    }


   
}
