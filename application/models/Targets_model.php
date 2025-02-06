<?php

use app\services\AbstractKanban;

defined('BASEPATH') or exit('No direct script access allowed');

class Targets_model extends App_Model
{
    public function __construct()
    {
        parent::__construct();
    }

    public function get_all_budgets($current_year_id = null)
    {
        $this->db->select('SUM(' . db_prefix() . 'targets.amount) as total_amount');
        $this->db->where(db_prefix() . 'targets.fiscal_year_id', $current_year_id);
        $result = $this->db->get(db_prefix() . 'targets')->row_array();
        return $result['total_amount'] ?? 0; // Return 0 if no data found
        // return $this->db->get(db_prefix() . 'targets')->result_array();
    }


    public function get_all_budgets_by_product($current_year_id = null)
{
    $this->db->select(db_prefix() .'targets.product_id, SUM(' . db_prefix() . 'targets.amount) as total_amount,'.db_prefix() . 'products.name as product_name');
    $this->db->join(db_prefix() . 'products', db_prefix() . 'products.id=' . db_prefix() . 'targets.product_id', 'left');
    $this->db->where(db_prefix() . 'targets.fiscal_year_id', $current_year_id);
    $this->db->group_by(db_prefix() .'targets.product_id');
    $query = $this->db->get(db_prefix() . 'targets');
    return $query->result_array(); // Returns the result as an array
}


public function get_all_budgets_by_product_segment($current_year_id = null)
{
    $this->db->select(db_prefix() .'targets.product_segment_id, SUM(' . db_prefix() . 'targets.amount) as total_amount,'.db_prefix() . 'product_categories.name as product_segment_name');
    $this->db->join(db_prefix() . 'product_categories', db_prefix() . 'product_categories.id=' . db_prefix() . 'targets.product_segment_id', 'left');
    $this->db->where(db_prefix() . 'targets.fiscal_year_id', $current_year_id);
    $this->db->group_by(db_prefix() .'targets.product_segment_id');
    $query = $this->db->get(db_prefix() . 'targets');
    return $query->result_array(); // Returns the result as an array
}



public function get_all_budget_by_product_segment_id($current_year_id = null , $product_segment_id = null)
{
    $this->db->select(db_prefix() .'targets.product_segment_id, SUM(' . db_prefix() . 'targets.amount) as total_amount,'.db_prefix() . 'product_categories.name as product_segment_name');
    $this->db->join(db_prefix() . 'product_categories', db_prefix() . 'product_categories.id=' . db_prefix() . 'targets.product_segment_id', 'left');
    $this->db->where(db_prefix() . 'targets.fiscal_year_id', $current_year_id);
    $this->db->where(db_prefix() . 'targets.product_segment_id', $product_segment_id);
    $this->db->group_by(db_prefix() .'targets.product_segment_id');
    $query = $this->db->get(db_prefix() . 'targets');
    return $query->result_array(); // Returns the result as an array
}




public function get_all_budgets_by_sector($current_year_id = null)
{
    $this->db->select(db_prefix() .'targets.sector_id, SUM(' . db_prefix() . 'targets.amount) as total_amount,'.db_prefix() . 'departments.name as sector_name');
    $this->db->join(db_prefix() . 'departments', db_prefix() . 'departments.departmentid=' . db_prefix() . 'targets.sector_id', 'left');
    $this->db->where(db_prefix() . 'targets.fiscal_year_id', $current_year_id);
    $this->db->group_by(db_prefix() .'targets.sector_id');
    $query = $this->db->get(db_prefix() . 'targets');
    return $query->result_array(); // Returns the result as an array
}



public function get_all_budget_by_sector_id($current_year_id = null , $sector_id = null)
{
    $this->db->select(db_prefix() .'targets.sector_id, SUM(' . db_prefix() . 'targets.amount) as total_amount,'.db_prefix() . 'departments.name as sector_name');
    $this->db->join(db_prefix() . 'departments', db_prefix() . 'departments.departmentid=' . db_prefix() . 'targets.sector_id', 'left');
    $this->db->where(db_prefix() . 'targets.fiscal_year_id', $current_year_id);
    $this->db->where(db_prefix() . 'targets.sector_id', $sector_id);
    $this->db->group_by(db_prefix() .'targets.sector_id');
    $query = $this->db->get(db_prefix() . 'targets');
    return $query->result_array(); // Returns the result as an array
}



public function get_all_budgets_by_member($current_year_id = null)
{
    $this->db->select(db_prefix() .'targets.member_id, SUM(' . db_prefix() . 'targets.amount) as total_amount,'.db_prefix() . 'staff.firstname as member_first_name
    ,'.db_prefix() . 'staff.lastname as member_last_name');
    $this->db->join(db_prefix() . 'staff', db_prefix() . 'staff.staffid=' . db_prefix() . 'targets.member_id', 'left');
    $this->db->where(db_prefix() . 'targets.fiscal_year_id', $current_year_id);
    $this->db->group_by(db_prefix() .'targets.member_id');
    $query = $this->db->get(db_prefix() . 'targets');
    return $query->result_array(); // Returns the result as an array
}

    /**
     * Get lead
     * @param  string $id Optional - leadid
     * @return mixed
     */
    public function get_targets($id = '', $where = [],$current_year_id = null)
    {
        $this->db->select('*,' . db_prefix() . 'targets.id,' . db_prefix() . 'targets.sector_id,' . db_prefix() . 'targets.member_id, ' . db_prefix() . 'targets.amount, ' . db_prefix() . 'targets.month, ' . db_prefix() . 'targets.product_id,'.db_prefix() . 'products.name as product_name,'.db_prefix() . 'quarters.quarter as quarter_name,'.db_prefix() . 'product_categories.name as product_segment_name,'.db_prefix() . 'product_categories.code as product_segment_code,' . db_prefix() . 'clients.company as customer_name,' . db_prefix() . 'departments.name as sector_name,' .db_prefix() . 'staff.firstname as member_first_name,' . db_prefix() . 'staff.lastname as member_last_name');
        $this->db->join(db_prefix() . 'products', db_prefix() . 'products.id=' . db_prefix() . 'targets.product_id', 'left');
        $this->db->join(db_prefix() . 'quarters', db_prefix() . 'quarters.id=' . db_prefix() . 'targets.quarter_id', 'left');
        $this->db->join(db_prefix() . 'product_categories', db_prefix() . 'product_categories.id=' . db_prefix() . 'targets.product_segment_id', 'left');
        $this->db->join(db_prefix() . 'departments', db_prefix() . 'departments.departmentid=' . db_prefix() . 'targets.sector_id', 'left');
        $this->db->join(db_prefix() . 'staff', db_prefix() . 'staff.staffid=' . db_prefix() . 'targets.member_id', 'left');
        $this->db->join(db_prefix() . 'clients', db_prefix() . 'clients.userid=' . db_prefix() . 'targets.customer_id', 'left');
      
        $this->db->where($where);
       
        if (is_numeric($id)) {
            $this->db->where(db_prefix() . 'targets.id', $id);
            $target = $this->db->get(db_prefix() . 'targets')->row();
            return $target;
        }
        $this->db->where(db_prefix() . 'targets.fiscal_year_id', $current_year_id);
        return $this->db->get(db_prefix() . 'targets')->result_array();
    }


    public function is_exists($target_id)
    {
        $member = total_rows(db_prefix() . 'targets', [
            'id' => $target_id,
        ]);
        if ($member > 0) {
            return true;
        }
        return false;
    }



    public function add_target($data)
    {
      
        $data1['fiscal_year_id'] = (int)$data['fiscal_year_id']; 
        // $data1['product_id'] = $data['product_id']; 
        $data1['product'] = $data['product']; 
        $data1['product_segment_id'] = $data['product_segment_id']; 
        $data1['sector_id'] = $data['department_id']; 
        $data1['member_id'] = $data['member_id']; 
        $data1['amount'] = $data['amount']; 
        $data1['quarter_id'] = $data['quarter_id']; 
        $data1['month'] = $data['month']; 

        if($data['customer_id']){
            $data1['customer_id'] = $data['customer_id'];
        }
  
        $this->db->insert(db_prefix() . 'targets', $data1);
        $insert_id = $this->db->insert_id();
    
        if ($insert_id) {
            log_activity('New Budget Target Added [ID: ' . $insert_id . ']');
            hooks()->do_action('target_created', $insert_id);
            return $insert_id;
        }
       
        return false;
    }



    public function update_target($data,$id)
    {
        // $data1['product_id'] = $data['product_id']; 
        $data1['product'] = $data['product']; 
        $data1['product_segment_id'] = $data['product_segment_id']; 
        $data1['sector_id'] = $data['department_id']; 
        $data1['member_id'] = $data['member_id']; 
        $data1['amount'] = $data['amount']; 
        $data1['quarter_id'] = $data['quarter_id']; 
        $data1['month'] = $data['month']; 

        if($data['customer_id']){
            $data1['customer_id'] = $data['customer_id'];
        }
  

        $this->db->where('id', $id);
        $this->db->update(db_prefix() . 'targets', $data1);
        $update_id = $id;
      
        if ($update_id) {
            log_activity('New Budget Target Updated [ID: ' . $update_id . ']');
            hooks()->do_action('target_updated', $update_id);
         
            return $update_id;
        }
       
        return false;
    }




    public function delete_target($target_id)
    {
        hooks()->do_action('before_target_deleted', $target_id);

        $target = $this->get_targets($target_id);

        $this->db->where('id', $target_id);
        $this->db->delete(db_prefix() . 'targets');
        if ($this->db->affected_rows() > 0) {

            log_activity('Budget Target Deleted [ID: ' . $target_id . ', Target Amount: ' . $target->target . ']');

            hooks()->do_action('after_target_deleted', $target_id);

            return true;
        }

        return false;
    }

  
}
