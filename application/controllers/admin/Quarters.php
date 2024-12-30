<?php

use app\services\imap\Imap;
use app\services\LeadProfileBadges;
use app\services\leads\LeadsKanban;
use app\services\imap\ConnectionErrorException;
use Ddeboer\Imap\Exception\MailboxDoesNotExistException;

header('Content-Type: text/html; charset=utf-8');
defined('BASEPATH') or exit('No direct script access allowed');

class Quarters extends AdminController
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('quarters_model');
        $this->load->helper('date');
    }

    public function index($id = '')
    {
    
        close_setup_menu();

        if (!is_staff_member()) {
            access_denied('Quarters');
        }

        // $current_year_id = get_current_fiscal_year_id();
        // if($current_year_id == null){
        //     set_alert('warning', _l('Current Financial Year Not Set'));
        //     redirect(admin_url('settings'));
        // }

        $data['quarters']  = $this->quarters_model->get_quarters();
        $data['title']    = _l('Quarters');
        $data['table'] = App_table::find('quarters');

        $data['quarter_id']   = $id;
     
        $this->load->view('admin/quarters/manage_quarters', $data);
    }

    public function table()
    {
        if (!is_staff_member()) {
            ajax_access_denied();
        }

        App_table::find('quarters')->output();
    }

    public function quarter($id = '')
    {
        if (staff_cant('edit', 'quarters') && staff_cant('create', 'quarters')) {
            access_denied('SalePipelines');
        }

        if ($this->input->post()) {
            $data                = $this->input->post();
            if ($id == '') {    // CREATE CASE
                if (staff_cant('create', 'quarters')) {
                    access_denied('Quarters');
                }
                // if($data['year'] < 1900 || $data['year'] > 2100 || !is_numeric($data['year'])){
                //     set_alert('warning', _l('Please enter valid year'));
                //     redirect(admin_url('quarters'));
                // }
                $check = $this->quarters_model->check_unique($data);
                if($check){
                    set_alert('warning', _l('Quarter with given months and year already exists'));
                    redirect(admin_url('quarters'));
                }
                $from_month_name = DateTime::createFromFormat('!m', $data['month_from'])->format('M');
                if($data['month_to']){
                    $to_month_name = DateTime::createFromFormat('!m', $data['month_to'])->format('M');
                }
                else{
                    $to_month_name = null; 
                }
                // if($to_month_name != null){
                //     $data['quarter_name'] = "( ".$from_month_name.'-'.$to_month_name.' '. $data['year']." )";
                // }
                // else{
                //     $data['quarter_name'] = "( ".$from_month_name.' '. $data['year']." )";
                // }
              
                $id = $this->quarters_model->add_quarter($data);
                if ($id) {
                    set_alert('success', _l('added_successfully', _l('Quarter')));
                    redirect(admin_url('quarters'));
                }
                print_r($data);
                exit;
            } 
            else {      // EDIT CASE
              
                if (staff_cant('edit', 'quarters')) {
                    access_denied('Quarters');
                }
            
              
              

                // if($data['year'] < 1900 || $data['year'] > 2100 || !is_numeric($data['year'])){
                //     set_alert('warning', _l('Please enter valid year'));
                //     redirect(admin_url('quarters/quarter/'.$id));
                // }
             
                $check = $this->quarters_model->check_unique_with_edit($data,$id);
                if($check){
                    set_alert('warning', _l('Quarter with given months and year already exists'));
                    // redirect(admin_url('quarters'));
                    redirect(admin_url('quarters/quarter/'.$id));
                }
                $from_month_name = DateTime::createFromFormat('!m', $data['month_from'])->format('M');
                if($data['month_to']){
                    $to_month_name = DateTime::createFromFormat('!m', $data['month_to'])->format('M');
                }
                else{
                    $to_month_name = null; 
                }
                if($to_month_name != null){
                    $data['quarter_name'] = "( ".$from_month_name.'-'.$to_month_name.' '. $data['year']." )";
                }
                else{
                    $data['quarter_name'] = "( ".$from_month_name.' '. $data['year']." )";
                }

             
                $success = $this->quarters_model->update_quarter($data, $id);
             
                if ($success) {
                    set_alert('success', _l('updated_successfully', _l('Quarter')));
                }
                redirect(admin_url('quarters'));
            }
        }


        if ($id == '') {
            $title                            = _l('add_new', _l('Quarter'));
        } 
        else 
        {
            $data['quarter']  = $this->quarters_model->get_quarters($id);
            $title                   = _l('edit', _l('Quarter'));
           
        }

        if ($this->input->get('customer_id')) {
            $data['customer_id'] = $this->input->get('customer_id');
        }
        $data['staff']    = $this->staff_model->get('', ['active' => 1]);
        $data['title'] = $title;
      
        $this->load->view('admin/quarters/quarter', $data);
    }

 

    public function delete_quarter($id)
    {
        if (staff_can('delete', 'sale_pipelines')) {
            $success = $this->quarters_model->delete_quarter($id);
          
            if ($success) {
                set_alert('success', _l('deleted', _l('Quarter')));
                // redirect(previous_url() ?: $_SERVER['HTTP_REFERER']);
                redirect(admin_url('quarters'));
            } 
            else {
                set_alert('warning', _l('problem_deleting', _l('Quarter')));
                // redirect(admin_url('projects/view/' . $project_id));
                redirect(admin_url('quarters'));
            }
        }
    }


 
}
