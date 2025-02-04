<?php

use app\services\imap\Imap;
use app\services\LeadProfileBadges;
use app\services\leads\LeadsKanban;
use app\services\imap\ConnectionErrorException;
use Ddeboer\Imap\Exception\MailboxDoesNotExistException;

header('Content-Type: text/html; charset=utf-8');
defined('BASEPATH') or exit('No direct script access allowed');

class Targets extends AdminController
{
    public function __construct()
    {
        parent::__construct();
        check_current_fiscal_year_id();
        $this->load->library('session'); // Ensure the session library is loaded
        $this->load->model('targets_model');
        $this->load->model('product_categories_model');
        $this->load->model('products_model');
        $this->load->model('orders_model');
        $this->load->model('staff_model');
        $this->load->model('currencies_model');
        $this->load->model('quarters_model');
        $this->load->model('products_model');
        $this->load->model('leads_model');
        $this->load->model('proposals_model');
        $this->load->model('departments_model');
        $this->load->model('clients_model');
        $this->load->model('projects_model');
        $this->load->helper('date');
    }

    /* List all targets */
    public function index($id = '')
    {
        close_setup_menu();
        if (!is_staff_member()) {
            access_denied('Targets');
        }

        $current_year_id = get_current_fiscal_year_id();
        if($current_year_id == null){
            set_alert('warning', _l('Current Financial Year Not Set'));
            redirect(admin_url('settings'));
        }
      
        $data['targets']  = $this->targets_model->get_targets('',[],$current_year_id);
    
      
        $data['title']    = _l('Targets');
        $data['table'] = App_table::find('targets');
 
        $data['target_id']   = $id;
     
        $this->load->view('admin/targets/manage_targets', $data);
    }

    public function table()
    {
        if (!is_staff_member()) {
            ajax_access_denied();
        }

        App_table::find('targets')->output();
    }

 

    public function target($id = '')
    {
        if (staff_cant('edit', 'targets') && staff_cant('create', 'targets')) {
            access_denied('Targets');
        }
        $current_year_id = get_current_fiscal_year_id();
        if($current_year_id == null){
            set_alert('warning', _l('Current Financial Year Not Set'));
            redirect(admin_url('settings'));
        }

        if ($this->input->post()) {
            $data                = $this->input->post();
          
            if ($id == '') {    // CREATE CASE
             
                if (staff_cant('create', 'targets')) {
                    access_denied('Targets');
                }

                $data['fiscal_year_id'] = $current_year_id;

                $id = $this->targets_model->add_target($data);
                if ($id) {
                    set_alert('success', _l('added_successfully', _l('Budget Target')));
                    redirect(admin_url('targets'));
                }
            } 
            else {      // EDIT CASE
              
                if (staff_cant('edit', 'targets')) {
                    access_denied('Targets');
                }
    
                $success = $this->targets_model->update_target($data, $id);
             
                if ($success) {
                    set_alert('success', _l('updated_successfully', _l('Budget Target')));
                }
                // redirect(admin_url('visitplans/view/' . $id));
                redirect(admin_url('targets'));
            }
        }
        if ($id == '') {
            $title                            = _l('add_new', _l('Budget Target'));
        } 
        else 
        {
            $data['target']  = $this->targets_model->get_targets($id);
            $title                   = _l('edit', _l('Budget Target'));
        }
 
        if ($this->input->get('customer_id')) {
            $data['customer_id'] = $this->input->get('customer_id');
        }


        $data['settings'] = $this->projects_model->get_settings();
        $data['statuses'] = $this->projects_model->get_project_statuses();
        $data['staff']    = $this->staff_model->get('', ['active' => 1]);
        $products                = $this->products_model->get_products();
        $data['products'] = $products;

        $departments                = $this->departments_model->get();
        $data['departments'] = $departments;

        $data['product_segments']  = $this->product_categories_model->get_categories();
        $data['products']  = $this->products_model->get_products();
        $data['quarters']  = $this->quarters_model->get_quarters();
        $data['customers']  = $this->clients_model->get();

     
        // print_r($data['customers']);
        // exit;

        if ($this->input->get('customer_id')) {
            $data['customer_id'] = $this->input->get('customer_id');
        }
     
        $whereStaff                 = [];
        if (get_option('access_tickets_to_none_staff_members') == 0) {
            $whereStaff['is_not_staff'] = 0;
        }
        $data['staff']     = $this->staff_model->get('', $whereStaff);
        


        $data['title'] = $title;
        $this->load->view('admin/targets/target', $data);
    }





    public function get_quarter_months() {
        // Check if it's an AJAX request
        if (!$this->input->is_ajax_request()) {
            show_404();
        }
    
        $quarter_id = $this->input->post('quarter_id');
      
        $quarter = $this->quarters_model->get_quarter_info_from_id($quarter_id);
        // Get quarter details from database
      
        
        if (!$quarter) {
            echo json_encode([]);
            return;
        }
        
        // Generate months array
        $months = [];
        $month_names = [
            1 => 'January', 2 => 'February', 3 => 'March', 
            4 => 'April', 5 => 'May', 6 => 'June',
            7 => 'July', 8 => 'August', 9 => 'September',
            10 => 'October', 11 => 'November', 12 => 'December'
        ];
        
       
      
        // Handle case where month_from is greater than month_to (crosses year boundary)
        if ($quarter->month_from > $quarter->month_to) {
            for ($i = $quarter->month_from; $i <= 12; $i++) {
                $months[] = ['id' => $i, 'name' => $month_names[$i]];
            }
            for ($i = 1; $i <= $quarter->month_to; $i++) {
                $months[] = ['id' => $i, 'name' => $month_names[$i]];
            }
        } else {
            for ($i = $quarter->month_from; $i <= $quarter->month_to; $i++) {
                $months[] = ['id' => $i, 'name' => $month_names[$i]];
            }
        }
        
    
        echo json_encode($months);
    }



    public function get_sector_segments() {
        // Check if it's an AJAX request
        if (!$this->input->is_ajax_request()) {
            show_404();
        }
    
        $sector_id = $this->input->post('sector_id');
      
        $segmentsData = $this->product_categories_model->get_segments_from_sector_id($sector_id);
        // Get quarter details from database
      
     
        if (empty($segmentsData)) {
            echo json_encode([]);
            return;
        }
        
        // Generate months array
        $segments = [];
      
        foreach ($segmentsData as $key => $segment) {
         
            if($segment['code']){
                $segmentName = $segment['name'].' ('.$segment['code'].')';
            }
            else{
                $segmentName = $segment['name'];
            }
            $segments[] = ['id' => $segment['id'], 'name' => $segmentName];
        }
    
    
        echo json_encode($segments);
    }

    
 

    // public function view($id)
    // {
      
    //     if (staff_can('view', 'orders') || $this->orders_model->is_exists($id)) {
    //         close_setup_menu();
    //         $order = $this->orders_model->get_orders($id);
         
    //         if (!$order) {
    //             blank_page(_l('Order Not Found'));
    //         }
    //         $data['order']  = $order;
    //         $data['currency'] = $this->projects_model->get_currency($id);
    //         $data['staff']   = $this->staff_model->get('', ['active' => 1]);
        
    //         $data['title']          = _l('#').$data['order']->order_no;
        
    //         $this->load->view('admin/orders/view', $data);
    //     } else {
    //         access_denied('Orders');
    //     }
    // }

    public function delete_target($target_id)
    {
        if (staff_can('delete', 'targets')) {
          
            $success = $this->targets_model->delete_target($target_id);
          
            if ($success) {
                set_alert('success', _l('deleted', _l('Budget Target')));
                // redirect(previous_url() ?: $_SERVER['HTTP_REFERER']);
                redirect(admin_url('targets'));
            } 
            else {
                set_alert('warning', _l('problem_deleting', _l('Budget Target')));
                redirect(admin_url('targets'));
            }
        }
    }


   
}
