<?php

use app\services\imap\Imap;
use app\services\LeadProfileBadges;
use app\services\leads\LeadsKanban;
use app\services\imap\ConnectionErrorException;
use Ddeboer\Imap\Exception\MailboxDoesNotExistException;

header('Content-Type: text/html; charset=utf-8');
defined('BASEPATH') or exit('No direct script access allowed');

class Tams extends AdminController
{
    public function __construct()
    {
        parent::__construct();
        check_current_fiscal_year_id();
        $this->load->model('tams_model');
        $this->load->helper('date');
    }

    public function index($id = '')
    {
    
        close_setup_menu();

        if (!is_staff_member()) {
            access_denied('Tams');
        }

       
        $data['staff'] = $this->staff_model->get('', ['active' => 1]);
      
        $current_year_id = get_current_fiscal_year_id();
        if($current_year_id == null){
            set_alert('warning', _l('Current Financial Year Not Set'));
            redirect(admin_url('settings'));
        }

        $data['tams']  = $this->tams_model->get_tams('',[],$current_year_id);
        $data['title']    = _l('TAM');
        $data['items']             = $this->tams_model->get_items();
        $data['table'] = App_table::find('tams');

        $data['tam_id']   = $id;
     
        $this->load->view('admin/tams/manage_tams', $data);
    }

    public function table()
    {
        if (!is_staff_member()) {
            ajax_access_denied();
        }

        App_table::find('tams')->output();
    }

    public function tam($id = '')
    {
        if (staff_cant('edit', 'tams') && staff_cant('create', 'tams')) {
            access_denied('Tams');
        }

        $current_year_id = get_current_fiscal_year_id();
        if($current_year_id == null){
            set_alert('warning', _l('Current Financial Year Not Set'));
            redirect(admin_url('settings'));
        }
        
        if ($this->input->post()) {
            $data                = $this->input->post();
            if ($id == '') {    // CREATE CASE
                if (staff_cant('create', 'tams')) {
                    access_denied('Tams');
                }
             
               
                $data['fiscal_year_id'] = $current_year_id;
                $id = $this->tams_model->add_tam($data);
                if ($id) {
                    set_alert('success', _l('added_successfully', _l('Total Available Market (TAM)')));
                    redirect(admin_url('tams'));
                }
            } 
            else {      // EDIT CASE
              
                if (staff_cant('edit', 'tams')) {
                    access_denied('Tams');
                }
            
             
                $success = $this->tams_model->update_tam($data, $id);
             
                if ($success) {
                    set_alert('success', _l('updated_successfully', _l('Total Available Market (TAM)')));
                }
                redirect(admin_url('tams'));
            }
        }


        if ($id == '') {
            $title                            = _l('add_new', _l('Total Available Market (TAM)'));
        } 
        else 
        {
            $data['tam']  = $this->tams_model->get_tams($id);
            $title                   = _l('edit', _l('Total Available Market (TAM)'));
           
        }

        if ($this->input->get('customer_id')) {
            $data['customer_id'] = $this->input->get('customer_id');
        }
        $data['staff']    = $this->staff_model->get('', ['active' => 1]);
        $data['title'] = $title;
        $data['items']             = $this->tams_model->get_items();
      
        $this->load->view('admin/tams/tam', $data);
    }

 

      /* Add new item od delete existing one */
      public function item($id = '')
      {
      
          if (!is_admin() && staff_cant('view', 'items')) {
            access_denied('Tams');
          }
  
          $current_year_id = get_current_fiscal_year_id();
          if($current_year_id == null){
              set_alert('warning', _l('Current Financial Year Not Set'));
              redirect(admin_url('settings'));
          }

          if ($this->input->post()) {
              $post_data = $this->input->post();
              if (!$this->input->post('id')) {
                    $post_data['fiscal_year_id'] = $current_year_id;
                  $id = $this->tams_model->add_item($post_data);
                      echo json_encode(['success' => $id ? true : false, 'id' => $id, 'description' => $post_data['description']]);
              } else {
                  $id = $post_data['id'];
                  unset($post_data['id']);
                  $success = $this->tams_model->update_item($post_data, $id);
                  if ($success) {
                      set_alert('success', _l('updated_successfully', _l('Item')));
                  }
              }
              die;
          }
      }


    public function delete_sale_pipeline($pipeline_id)
    {
        if (staff_can('delete', 'sale_pipelines')) {
            $success = $this->sale_pipelines_model->delete_pipeline($pipeline_id);
          
            if ($success) {
                set_alert('success', _l('deleted', _l('Sale Pipeline')));
                // redirect(previous_url() ?: $_SERVER['HTTP_REFERER']);
                redirect(admin_url('salepipelines'));
            } 
            else {
                set_alert('warning', _l('problem_deleting', _l('Sale Pipeline')));
                // redirect(admin_url('projects/view/' . $project_id));
                redirect(admin_url('salepipelines'));
            }
        }
    }


 
}
