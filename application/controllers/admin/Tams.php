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
        $this->load->model('product_categories_model');
        $this->load->model('clients_model');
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
        $data['customers']  = $this->clients_model->get();
        $data['staff']    = $this->staff_model->get('', ['active' => 1]);
        $data['product_segments']  = $this->product_categories_model->get_categories();

        // foreach ($data['tams'] as $key => $value) {
        //      print_r($value);
        //     exit;
        // }
        // print_r($data['tams']);
        // exit;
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
             
               
                  // Check for null or empty values
                  $hasEmptyValuesTamDescription = in_array(null, $data['description'], true) || in_array('', $data['description'], true);

                  // Alternative: Using array_filter
                  $filteredTamDescription = array_filter($data['description'], function($value) {
                      return $value === null || $value === '';
                  });

                  $hasEmptyValuesTam = in_array(null, $data['tam'], true) || in_array('', $data['tam'], true);
                  $filteredTam = array_filter($data['tam'], function($value) {
                    return $value === null || $value === '';
                });

                
                $hasEmptyValuesTam2 = in_array(null, $data['chances_of_orders'], true) || in_array('', $data['chances_of_orders'], true);
                $filteredTam2 = array_filter($data['chances_of_orders'], function($value) {
                  return $value === null || $value === '';
              });



              $hasEmptyValuesTam3 = in_array(null, $data['success_chances_hmc'], true) || in_array('', $data['success_chances_hmc'], true);
              $filteredTam3 = array_filter($data['success_chances_hmc'], function($value) {
                return $value === null || $value === '';
            });


             
            if ($hasEmptyValuesTamDescription || !empty($filteredTamDescription) || $hasEmptyValuesTam || !empty($filteredTam) || $hasEmptyValuesTam2 || !empty($filteredTam2)
            || $hasEmptyValuesTam3 || !empty($filteredTam3)) {
                set_alert('warning', _l('Please Enter Required Data In Selected Rows'));
                redirect(admin_url('tams'));
            } 


             // Initialize an empty array to hold the final result
             $resultArray = [];
             for ($i = 0; $i < count($data['description']); $i++) {
                $resultArray[] = [
                    'fiscal_year_id'            => $current_year_id,
                    'customer_id'            => $data['customer_id'],
                    'product_segment_id'            => $data['product_segment_id'],
                    'description'        => $data['description'][$i], // Include description in the array
                    'quantity' => $data['quantity'][$i],
                    'tam' => $data['tam'][$i],
                    'chances_of_orders' => $data['chances_of_orders'][$i],
                    'success_chances_hmc' => $data['success_chances_hmc'][$i],
                    'hmc_share'            => $data['hmc_share'][$i] ?? null,
                    'back_up'            => $data['back_up'][$i] ?? null,
                    'lost'            => $data['lost'][$i] ?? null,
                    'remarks'            => $data['remarks'][$i] ?? null,
                 
                ];
             }

           
             if(!empty($resultArray)){
                foreach ($resultArray as $value) {
                    $data2 = [
                        'fiscal_year_id' => $value['fiscal_year_id'],
                        'customer_id' => $value['customer_id'],
                        'product_segment_id' => $value['product_segment_id'],
                        'description' => $value['description'],
                        'quantity' => $value['quantity'],
                        'tam' => $value['tam'],
                        'chances_of_orders' => $value['chances_of_orders'],
                        'success_chances_hmc' => $value['success_chances_hmc'],
                        'hmc_share' => $value['hmc_share'],
                        'back_up' => $value['back_up'],
                        'lost' => $value['lost'],
                        'remarks' => $value['remarks'],
                    ];
                   
                    $id = $this->tams_model->add_tam($data2);
                 
                }        
            }
            else{
                set_alert('warning', _l('Please Enter Required Data In Selected Rows'));
                redirect(admin_url('tams'));
            }

               
                // $data['fiscal_year_id'] = $current_year_id;
          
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


    public function delete_tam($tam_id)
    {
        if (staff_can('delete', 'tams')) {
            $success = $this->tams_model->delete_tam($tam_id);
          
            if ($success) {
                set_alert('success', _l('deleted', _l('Total Available Market (TAM)')));
                // redirect(previous_url() ?: $_SERVER['HTTP_REFERER']);
                redirect(admin_url('tams'));
            } 
            else {
                set_alert('warning', _l('problem_deleting', _l('Total Available Market (TAM)')));
                // redirect(admin_url('projects/view/' . $project_id));
                redirect(admin_url('tams'));
            }
        }
    }


 
}
