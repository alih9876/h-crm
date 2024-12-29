<?php

use app\services\AbstractKanban;

defined('BASEPATH') or exit('No direct script access allowed');

class Tams_model extends App_Model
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
 

    public function get_tams($id = '', $where = [],$current_year_id = null)
    {
        $this->db->select('*,' . db_prefix() . 'tams.id,' .db_prefix() . 'tams.tam,' .db_prefix() . 'items.description as item_description,' . db_prefix() . 'clients.company as customer_name');
        $this->db->join(db_prefix() . 'items', db_prefix() . 'items.id=' . db_prefix() . 'tams.item_id', 'left');
        $this->db->join(db_prefix() . 'clients', db_prefix() . 'clients.userid=' . db_prefix() . 'tams.customer_id', 'left');
        
        $this->db->where($where);

        if (is_numeric($id)) {
            $this->db->where(db_prefix() . 'tams.id', $id);
            $tams = $this->db->get(db_prefix() . 'tams')->row();
            return $tams;
        }
        $this->db->where(db_prefix() . 'tams.fiscal_year_id', $current_year_id);
        return $this->db->get(db_prefix() . 'tams')->result_array();
    }




    public function get_items($id = '')
    {
        if (is_numeric($id)) {
            $this->db->where('id', $id);

            return $this->db->get(db_prefix() . 'items')->row();
        }

        $this->db->order_by('id', 'asc');

        return $this->db->get(db_prefix() . 'items')->result_array();
    }


    public function add_item($data)
    {
        $this->db->insert(db_prefix() . 'items', $data);
        $insert_id = $this->db->insert_id();
        if ($insert_id) {
            log_activity('New TAM item added [ID: ' . $insert_id . '.' . $data['description'] . ']');
        }

        return $insert_id;
    }

    public function update_item($data, $id)
    {
        $this->db->where('id', $id);
        $this->db->update(db_prefix() . 'items', $data);
        if ($this->db->affected_rows() > 0) {
            log_activity('TAM item updated [ID: ' . $id . ' Description: ' . $data['description'] . ']');

            return true;
        }

        return false;
    }

    public function delete_item($id)
    {
       
        $this->db->where('id', $id);
        $this->db->delete(db_prefix() . 'items');
        if ($this->db->affected_rows() > 0) {
            log_activity('TAM item deleted [ID: ' . $id . ']');

            return true;
        }

        return false;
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




    public function add_pipeline($data)
    {
        $data1['fiscal_year_id'] = (int)$data['fiscal_year_id']; 
        $data1['quarter'] = $data['quarter']; 
        $data1['budget_target'] = $data['budget_target']; 
        if($data['achieved']){
            $data1['achieved'] = $data['achieved']; 
        }
    
      
        $this->db->insert(db_prefix() . 'sale_pipelines', $data1);
        $insert_id = $this->db->insert_id();
        if ($insert_id) {
           
            log_activity('New SalePipeline Added [ID: ' . $insert_id . ']');
            hooks()->do_action('sale_pipeline_created', $insert_id);
            return $insert_id;
        }
        return false;
    }


    public function update_pipeline($data, $id)
    {
        $data1['quarter'] = $data['quarter']; 
        $data1['budget_target'] = $data['budget_target']; 
        $data1['achieved'] = $data['achieved']; 

        $this->db->where('id', $id);
        $this->db->update(db_prefix() . 'sale_pipelines', $data1);
            $update_id = $id;
    
            if ($update_id) {
                log_activity('Sale Pipeline Updated [ID: ' . $update_id . ']');
                hooks()->do_action('sale_pipeline_updated', $update_id);
                return $update_id;
            }    
        return true;
    }



    public function delete_pipeline($pipeline_id)
    {
     
        $pipeline = $this->get_pipelines($pipeline_id);
        $this->db->where('id', $pipeline_id);
        $this->db->delete(db_prefix() . 'sale_pipelines');
        if ($this->db->affected_rows() > 0) {
            log_activity('Sale Pipeline Deleted [ID: ' . $pipeline->id . ', Quarter: ' . $pipeline->quarter . ']');

            return true;
        }

        return false;
    }

 
  
}
