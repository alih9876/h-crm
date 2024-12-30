<?php

use app\services\imap\Imap;
use app\services\LeadProfileBadges;
use app\services\leads\LeadsKanban;
use app\services\imap\ConnectionErrorException;
use Ddeboer\Imap\Exception\MailboxDoesNotExistException;

header('Content-Type: text/html; charset=utf-8');
defined('BASEPATH') or exit('No direct script access allowed');

class Challenges extends AdminController
{
    public function __construct()
    {
        parent::__construct();
        check_current_fiscal_year_id();
        $this->load->model('challenges_model');
        $this->load->model('products_model');
        $this->load->model('product_categories_model');
        $this->load->helper('date');
    }

    public function index($id = '')
    {
    
        close_setup_menu();

        if (!is_staff_member()) {
            access_denied('Challenges');
        }

       
        $data['staff'] = $this->staff_model->get('', ['active' => 1]);
      
        $current_year_id = get_current_fiscal_year_id();
        if($current_year_id == null){
            set_alert('warning', _l('Current Financial Year Not Set'));
            redirect(admin_url('settings'));
        }

        $data['challenges']  = $this->challenges_model->get_challenges('',[],$current_year_id);
        $data['title']    = _l('Challenges');
        $data['products']             = $this->challenges_model->get_products();
        $data['product_categories']  = $this->product_categories_model->get_categories();
        $data['sectors']             = $this->challenges_model->get_sectors();
      
        $data['table'] = App_table::find('challenges');

        $data['challenge_id']   = $id;
     
        $this->load->view('admin/challenges/manage_challenges', $data);
    }

    public function table()
    {
        if (!is_staff_member()) {
            ajax_access_denied();
        }

        App_table::find('challenges')->output();
    }

    public function challenge($id = '')
    {
        if (staff_cant('edit', 'challenges') && staff_cant('create', 'challenges')) {
            access_denied('Challenges');
        }

        $current_year_id = get_current_fiscal_year_id();
        if($current_year_id == null){
            set_alert('warning', _l('Current Financial Year Not Set'));
            redirect(admin_url('settings'));
        }
        
        if ($this->input->post()) {
            $data                = $this->input->post();
            if ($id == '') {    // CREATE CASE
                if (staff_cant('create', 'challenges')) {
                    access_denied('Challenges');
                }
             
               
                $data['fiscal_year_id'] = $current_year_id;
            
                $id = $this->challenges_model->add_challenge($data);
                if ($id) {
                    set_alert('success', _l('added_successfully', _l('Challenge')));
                    redirect(admin_url('challenges'));
                }
            } 
            else {      // EDIT CASE
              
                if (staff_cant('edit', 'challenges')) {
                    access_denied('Challenges');
                }
            
             
                $success = $this->challenges_model->update_challenge($data, $id);
             
                if ($success) {
                    set_alert('success', _l('updated_successfully', _l('Challenge')));
                }
                redirect(admin_url('challenges'));
            }
        }


        if ($id == '') {
            $title                            = _l('add_new', _l('Challenge'));
        } 
        else 
        {
            $data['challenge']  = $this->challenges_model->get_challenges($id);
            $title                   = _l('edit', _l('Challenge'));
           
        }

        if ($this->input->get('customer_id')) {
            $data['customer_id'] = $this->input->get('customer_id');
        }
        $data['staff']    = $this->staff_model->get('', ['active' => 1]);
        $data['title'] = $title;
        $data['products']             = $this->challenges_model->get_products();
        $data['product_categories']  = $this->product_categories_model->get_categories();
        $data['sectors']             = $this->challenges_model->get_sectors();
      
        $this->load->view('admin/challenges/challenge', $data);
    }

 

      /* Add new item od delete existing one */
      public function product($id = '')
      {
      
          if (!is_admin() && staff_cant('view', 'products')) {
            access_denied('Challenges');
          }
  
     
          if ($this->input->post()) {
              $post_data = $this->input->post();
              if (!$this->input->post('id')) {

                $product_code = $post_data['code'];
                $isExists = $this->products_model->is_exists($product_code);
                if($isExists){
                    set_alert('warning', _l('Product With Given Code Already Exists'));
                    echo json_encode(['success' => false, 'id' => 0, 'name' => $post_data['name']]);
                    // return redirect($_SERVER['HTTP_REFERER']);
                }
                else{
                    $id = $this->challenges_model->add_product($post_data);
                    echo json_encode(['success' => $id ? true : false, 'id' => $id, 'name' => $post_data['name']]);
                }
                 
              } 
              else {
                  $id = $post_data['id'];
                  unset($post_data['id']);
                  $product_code = $post_data['code'];
                  $isExists = $this->products_model->is_exists_with_edit($product_code,$id);
               
                  if($isExists){
                      set_alert('warning', _l('Product With Given Code Already Exists'));
                      echo json_encode(['success' => false, 'id' => 0, 'name' => $post_data['name']]);
                    //   return redirect($_SERVER['HTTP_REFERER']);
                  }
                  else{
                    $success = $this->challenge_model->update_product($post_data, $id);
                    if ($success) {
                        set_alert('success', _l('updated_successfully', _l('Product')));
                    }
                  }
                
              }
              die;
          }
      }


    public function delete_challenge($ch_id)
    {
        if (staff_can('delete', 'challenges')) {
            $success = $this->challenges_model->delete_challenge($ch_id);
          
            if ($success) {
                set_alert('success', _l('deleted', _l('Challange')));
                // redirect(previous_url() ?: $_SERVER['HTTP_REFERER']);
                redirect(admin_url('challenges'));
            } 
            else {
                set_alert('warning', _l('problem_deleting', _l('Challange')));
                // redirect(admin_url('projects/view/' . $project_id));
                redirect(admin_url('challenges'));
            }
        }
    }


 
}
