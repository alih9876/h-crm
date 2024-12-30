<?php

use app\services\AbstractKanban;

defined('BASEPATH') or exit('No direct script access allowed');

class Fiscal_year_model extends App_Model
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
 

    public function get_fiscal_years($id = '', $where = [])
    {
        $this->db->select('*,' . db_prefix() . 'fiscal_year.year, ' . db_prefix() . 'fiscal_year.id ,' . db_prefix() . 'fiscal_year.status');
        $this->db->where($where);

        if (is_numeric($id)) {
            $this->db->where(db_prefix() . 'fiscal_year.id', $id);
            $fiscal_year = $this->db->get(db_prefix() . 'fiscal_year')->row();
            return $fiscal_year;
        }

        return $this->db->get(db_prefix() . 'fiscal_year')->result_array();
    }

 public function get_fiscal_year_id(){
 
    $this->db->select(db_prefix() . 'fiscal_year.id');
    $this->db->where(db_prefix() . 'fiscal_year.status', 1);
    $fiscal_year = $this->db->get(db_prefix() . 'fiscal_year')->row();
   
    if($fiscal_year){
        return $fiscal_year->id;
    }
    else{
        return null;
    }
  
    // return $this->db->get(db_prefix() . 'fiscal_year')->result_array();
 }
 

 public function get_fiscal_year(){
    $this->db->select(db_prefix() . 'fiscal_year.year');
    $this->db->where(db_prefix() . 'fiscal_year.status', 1);
    $fiscal_year = $this->db->get(db_prefix() . 'fiscal_year')->row();
    if($fiscal_year){
        return $fiscal_year->year;
    }
    else{
        return null;
    }
  
    // return $this->db->get(db_prefix() . 'fiscal_year')->result_array();
 }
 



 public function is_exists($year)
 {
    
     $member = total_rows(db_prefix() . 'fiscal_year', [
         'year' => $year,
     ]);
     if ($member > 0) {
         return true;
     }
     return false;
 }




 public function is_exists_with_edit($year,$id)
 {
    
     $this->db->where('year', $year);
     $this->db->where('id !=', $id); // Ensures the ID is not equal to the specified value
     $query = $this->db->get(db_prefix() . 'fiscal_year');
     
     return $query->num_rows() > 0;
 }




 public function can_be_deleted()
 {
    
     $query = $this->db->get(db_prefix() . 'fiscal_year');
    if($query->num_rows() > 1){
        return true;
    }
    else{
        return false; 
    }
 }







    public function update_other_statuses($id)
    {
        $data1['status'] = 0;
        $this->db->where('id !=', $id);
        $this->db->update(db_prefix() . 'fiscal_year', $data1);
        
        return true;
    }


    public function update_fiscal_year_status_with_id($id)
    {
        $data1['status'] = 1; 
        $this->db->where('id', $id);
        $this->db->update(db_prefix() . 'fiscal_year', $data1);
            $update_id = $id;
         
            if ($update_id) {
                if($data1['status'] == 1){
                    $this->update_other_statuses($update_id);
                }
                return $update_id;
            }
        
        return $update_id;
    }


    public function add_fiscal_year($data)
    {
      
        // $data1['year'] = (int)$data['year']; 
        $data1['year'] = $data['year']; 
        $data1['status'] = (int)$data['status']; 
        $data1['start_from'] = $data['start_from']; 
        $data1['end_at'] = $data['end_at']; 
      
        $this->db->insert(db_prefix() . 'fiscal_year', $data1);
        $insert_id = $this->db->insert_id();
        if ($insert_id) {
            if($data1['status'] == 1){
                $this->update_other_statuses($insert_id);
            }
            log_activity('New Financial Year Added [ID: ' . $insert_id . ']');
            hooks()->do_action('fiscal_year_created', $insert_id);
            return $insert_id;
        }
       
        return false;
    }


    public function update_fiscal_year($data, $id)
    {
        // $data1['year'] = (int)$data['year']; 
        $data1['year'] = $data['year']; 
        $data1['status'] = (int)$data['status']; 
        $data1['start_from'] = $data['start_from']; 
        $data1['end_at'] = $data['end_at']; 
        $this->db->where('id', $id);
        $this->db->update(db_prefix() . 'fiscal_year', $data1);

            $update_id = $id;
         
            if ($update_id) {
                if($data1['status'] == 1){
                    $this->update_other_statuses($update_id);
                }
                log_activity('Financial Year Updated [ID: ' . $update_id . ']');
                hooks()->do_action('fiscal_year_updated', $update_id);
                return $update_id;
            }
        
        return true;
    }



    public function delete_fiscal_year($fiscal_year_id)
    {

        $fiscal_year = $this->get_fiscal_years($fiscal_year_id);

        $this->db->where('id', $fiscal_year_id);
        $this->db->delete(db_prefix() . 'fiscal_year');
        if ($this->db->affected_rows() > 0) {
          
            log_activity('Financial Year Deleted [ID: ' . $fiscal_year_id . ', Year: ' . $fiscal_year->year . ']');

            hooks()->do_action('after_fiscal_year_deleted', $fiscal_year_id);

            return true;
        }

        return false;
    }

 
  
}
