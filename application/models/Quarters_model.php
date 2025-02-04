<?php

use app\services\AbstractKanban;

defined('BASEPATH') or exit('No direct script access allowed');

class Quarters_model extends App_Model
{
    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Get lead
     * @param  string $id Optional - leadid
     * @return mixed
     */
 
     public function get_quarters_count($id = '', $where = [],$current_year_id = null)
     {
         $this->db->select('*,' . db_prefix() . 'quarters.id,' .db_prefix() . 'quarters.month_from,' .db_prefix() . 'quarters.month_to,' .db_prefix() . 'quarters.quarter');
         
         $this->db->where($where);
 
         if (is_numeric($id)) {
             $this->db->where(db_prefix() . 'quarters.id', $id);
             $quarters = $this->db->get(db_prefix() . 'quarters')->row();
             return ['total' => ($quarters ? 1 : 0), 'data' => $quarters];
            //  return $quarters;
         }

           // Get all records
         $query = $this->db->get(db_prefix() . 'quarters');
         $result = $query->result_array();
    

         return [
            'total' => $query->num_rows(), // Count of records
            'data' => $result
        ];

         // $this->db->where(db_prefix() . 'quarters.fiscal_year_id', $current_year_id);
        //  return $this->db->get(db_prefix() . 'quarters')->result_array();
     }



    public function get_quarters($id = '', $where = [],$current_year_id = null)
    {
        $this->db->select('*,' . db_prefix() . 'quarters.id,' .db_prefix() . 'quarters.month_from,' .db_prefix() . 'quarters.month_to,' .db_prefix() . 'quarters.quarter');
        
        $this->db->where($where);

        if (is_numeric($id)) {
            $this->db->where(db_prefix() . 'quarters.id', $id);
            $quarters = $this->db->get(db_prefix() . 'quarters')->row();
            return $quarters;
        }
        // $this->db->where(db_prefix() . 'quarters.fiscal_year_id', $current_year_id);
        return $this->db->get(db_prefix() . 'quarters')->result_array();
    }



    public function get_quarter_info_from_id($quarter_id)
    {
        $this->db->select('month_from, month_to');
        $this->db->where('id', $quarter_id);
        $quarter = $this->db->get('tblquarters')->row();
        return $quarter;
    }
    public function check_unique($data)
    {
       
        $exists = total_rows(db_prefix() . 'quarters', [
            'month_from' => $data['month_from'],
            'month_to' => $data['month_to'],
            // 'quarter' => $data['quarter'],
        ]);
        if ($exists > 0) {
            return true;
        }
        return false;
    }


    public function check_unique_with_edit($data,$id)
    {
       
        $this->db->where('month_from', $data['month_from']);
        $this->db->where('month_to', $data['month_to']);
        $this->db->where('quarter', $data['quarter']);
        $this->db->where('id !=', $id); // Ensures the ID is not equal to the specified value
        $query = $this->db->get(db_prefix() . 'quarters');
        
        return $query->num_rows() > 0;
    }


    public function is_exists($product_code)
    {
       
        $member = total_rows(db_prefix() . 'products', [
            'code' => $product_code,
        ]);
        if ($member > 0) {
            return true;
        }
        return false;
    }




    public function is_exists_with_edit($product_code,$id)
    {
       
        $this->db->where('code', $product_code);
        $this->db->where('id !=', $id); // Ensures the ID is not equal to the specified value
        $query = $this->db->get(db_prefix() . 'products');
        
        return $query->num_rows() > 0;
    }




    public function add_quarter($data)
    {
        $data1['quarter'] = $data['quarter']; 
        $data1['month_from'] = $data['month_from']; 
        $data1['month_to'] = $data['month_to']?$data['month_to']:null; 
        // $data1['year'] = $data['year']; 
        

        $this->db->insert(db_prefix() . 'quarters', $data1);
        $insert_id = $this->db->insert_id();
        if ($insert_id) {
            log_activity('New Quarter Added [ID: ' . $insert_id . ']');
            hooks()->do_action('quarter_created', $insert_id);
            return $insert_id;
        }
        return false;
    }


    public function update_quarter($data, $id)
    {
        $data1['quarter'] = $data['quarter']; 
        $data1['month_from'] = $data['month_from']; 
        $data1['month_to'] = $data['month_to']?$data['month_to']:null; 
        // $data1['year'] = $data['year']; 

        $this->db->where('id', $id);
        $this->db->update(db_prefix() . 'quarters', $data1);
            $update_id = $id;
    
            if ($update_id) {
                log_activity('Quarter Updated [ID: ' . $update_id . ']');
                hooks()->do_action('quarter_updated', $update_id);
                return $update_id;
            }    
        return true;
    }



    public function delete_quarter($id)
    {
     
        $quarter = $this->get_quarters($id);
        $this->db->where('id', $id);
        $this->db->delete(db_prefix() . 'quarters');
        if ($this->db->affected_rows() > 0) {
            log_activity('Quarter Deleted [ID: ' . $quarter->id . ', Quarter: ' . $quarter->quarter . ']');

            return true;
        }

        return false;
    }

 
  
}
