<?php

use app\services\AbstractKanban;

defined('BASEPATH') or exit('No direct script access allowed');

class Challenges_model extends App_Model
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
    public function get_challenges_with_type($id = '', $where = [],$current_year_id = null,$type = null)
    {
        $this->db->select('*,' . db_prefix() . 'challenges.id,' .db_prefix() . 'challenges.hmc_cost,' .db_prefix() . 'departments.name as sector_name,' . db_prefix() . 'clients.company as customer_name,' .db_prefix() . 'products.name as product_name');
        $this->db->join(db_prefix() . 'departments', db_prefix() . 'departments.departmentid=' . db_prefix() . 'challenges.sector_id', 'left');
        $this->db->join(db_prefix() . 'products', db_prefix() . 'products.id=' . db_prefix() . 'challenges.product_id', 'left');
        $this->db->join(db_prefix() . 'clients', db_prefix() . 'clients.userid=' . db_prefix() . 'challenges.customer_id', 'left');
        
        $this->db->where($where);

        if (is_numeric($id)) {
            $this->db->where(db_prefix() . 'challenges.id', $id);
            $challenges = $this->db->get(db_prefix() . 'challenges')->row();
            return $challenges;
        }
        $this->db->where(db_prefix() . 'challenges.fiscal_year_id', $current_year_id);
        if($type != null){
            $this->db->where(db_prefix() . 'challenges.type', $type);
        }
      
        return $this->db->get(db_prefix() . 'challenges')->result_array();
    }



    public function get_challenges($id = '', $where = [],$current_year_id = null)
    {
        $this->db->select('*,' . db_prefix() . 'challenges.id,' .db_prefix() . 'challenges.hmc_cost,' .db_prefix() . 'departments.name as sector_name,' . db_prefix() . 'clients.company as customer_name,' .db_prefix() . 'products.name as product_name');
        $this->db->join(db_prefix() . 'departments', db_prefix() . 'departments.departmentid=' . db_prefix() . 'challenges.sector_id', 'left');
        $this->db->join(db_prefix() . 'products', db_prefix() . 'products.id=' . db_prefix() . 'challenges.product_id', 'left');
        $this->db->join(db_prefix() . 'clients', db_prefix() . 'clients.userid=' . db_prefix() . 'challenges.customer_id', 'left');
        
        $this->db->where($where);

        if (is_numeric($id)) {
            $this->db->where(db_prefix() . 'challenges.id', $id);
            $challenges = $this->db->get(db_prefix() . 'challenges')->row();
            return $challenges;
        }
        $this->db->where(db_prefix() . 'challenges.fiscal_year_id', $current_year_id);
        return $this->db->get(db_prefix() . 'challenges')->result_array();
    }



    public function get_sectors($id = '')
    {
        if (is_numeric($id)) {
            $this->db->where('departmentid', $id);

            return $this->db->get(db_prefix() . 'departments')->row();
        }

        $this->db->order_by('departmentid', 'asc');

        return $this->db->get(db_prefix() . 'departments')->result_array();
    }




    public function get_products($id = '')
    {
        if (is_numeric($id)) {
            $this->db->where('id', $id);

            return $this->db->get(db_prefix() . 'products')->row();
        }

        $this->db->order_by('id', 'asc');

        return $this->db->get(db_prefix() . 'products')->result_array();
    }


    public function add_product($data)
    {
        $this->db->insert(db_prefix() . 'products', $data);
        $insert_id = $this->db->insert_id();
        if ($insert_id) {
            log_activity('New Product added [ID: ' . $insert_id . '.' . $data['name'] . ']');
        }

        return $insert_id;
    }

    public function update_product($data, $id)
    {
        $this->db->where('id', $id);
        $this->db->update(db_prefix() . 'products', $data);
        if ($this->db->affected_rows() > 0) {
            log_activity('Product updated [ID: ' . $id . ' Name: ' . $data['name'] . ']');

            return true;
        }

        return false;
    }

    public function delete_product($id)
    {
       
        $this->db->where('id', $id);
        $this->db->delete(db_prefix() . 'products');
        if ($this->db->affected_rows() > 0) {
            log_activity('Product deleted [ID: ' . $id . ']');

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




    public function add_challenge($data)
    {
        $data1['fiscal_year_id'] = (int)$data['fiscal_year_id']; 
        $data1['customer_id'] = $data['clientid']; 
        $data1['product_id'] = $data['product_id']; 
        $data1['sector_id'] = $data['department_id']; 
        $data1['type'] = $data['ch_type']; 
        $data1['hmc_cost'] = $data['hmc_cost'] ? $data['hmc_cost'] : null; 
        $data1['market_price'] = $data['market_price'] ? $data['market_price'] : null; 
        $data1['reason'] = $data['reason'] ? $data['reason'] : null; 
        $data1['outcome'] = $data['outcome'] ? $data['outcome'] : null; 
    
     
        $this->db->insert(db_prefix() . 'challenges', $data1);
        $insert_id = $this->db->insert_id();
        if ($insert_id) {
           
            log_activity('New Challenge Added [ID: ' . $insert_id . ']');
            hooks()->do_action('challenge_created', $insert_id);
            return $insert_id;
        }
        return false;
    }


    public function update_challenge($data, $id)
    {
        $data1['customer_id'] = $data['clientid']; 
        $data1['product_id'] = $data['product_id']; 
        $data1['sector_id'] = $data['department_id']; 
        $data1['type'] = $data['ch_type']; 
        $data1['hmc_cost'] = $data['hmc_cost'] ? $data['hmc_cost'] : null; 
        $data1['market_price'] = $data['market_price'] ? $data['market_price'] : null; 
        $data1['reason'] = $data['reason'] ? $data['reason'] : null; 
        $data1['outcome'] = $data['outcome'] ? $data['outcome'] : null; 

        $this->db->where('id', $id);
        $this->db->update(db_prefix() . 'challenges', $data1);
            $update_id = $id;
    
            if ($update_id) {
                log_activity('Challenge Updated [ID: ' . $update_id . ']');
                hooks()->do_action('challenge_updated', $update_id);
                return $update_id;
            }    
        return true;
    }



    public function delete_challenge($ch_id)
    {
     
        $ch = $this->get_challenges($ch_id);
        $this->db->where('id', $ch_id);
        $this->db->delete(db_prefix() . 'challenges');
        if ($this->db->affected_rows() > 0) {
            log_activity('Challenge Deleted [ID: ' . $ch->id . ', HMC Cost: ' . $ch->hmc_cost . ']');

            return true;
        }

        return false;
    }

 
  
}
