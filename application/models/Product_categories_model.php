<?php

use app\services\AbstractKanban;

defined('BASEPATH') or exit('No direct script access allowed');

class Product_categories_model extends App_Model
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
 

    public function get_categories($id = '', $where = [])
    {
        $this->db->select('*,' . db_prefix() . 'product_categories.name');
        $this->db->where($where);

        if (is_numeric($id)) {
            $this->db->where(db_prefix() . 'product_categories.id', $id);
            $product_categories = $this->db->get(db_prefix() . 'product_categories')->row();
            return $product_categories;
        }

        return $this->db->get(db_prefix() . 'product_categories')->result_array();
    }


    public function has_products($product_category_id)
    {
       
        $this->db->where('product_category_id', $product_category_id);
        $this->db->get(db_prefix() . 'products');
        if ($this->db->affected_rows() > 0) {
            return true;
        }

        return false;
    }




    public function is_exists($category_name)
    {
       
        $member = total_rows(db_prefix() . 'product_categories', [
            'name' => $category_name,
        ]);
        if ($member > 0) {
            return true;
        }

        return false;
    }



    public function add_category($data)
    {
        $data1['name'] = $data['name']; 
      
        $this->db->insert(db_prefix() . 'product_categories', $data1);
        $insert_id = $this->db->insert_id();
        if ($insert_id) {
           
            log_activity('New Product Category Added [ID: ' . $insert_id . ']');
            hooks()->do_action('product_category_created', $insert_id);
            return $insert_id;
        }
        return false;
    }


    public function update_category($data, $id)
    {
        $data1['name'] = $data['name']; 
        $this->db->where('id', $id);
        $this->db->update(db_prefix() . 'product_categories', $data1);
            $update_id = $id;
         
            if ($update_id) {
                log_activity('Product Category Updated [ID: ' . $update_id . ']');
                hooks()->do_action('product_category_updated', $update_id);
                return $update_id;
            }    
        return true;
    }


    public function delete_category_products($product_category_id)
    {
       
        $category = $this->get_categories($product_category_id);
        $this->db->where('product_category_id', $product_category_id);
        $this->db->delete(db_prefix() . 'products');
        if ($this->db->affected_rows() > 0) {
            log_activity('Category Products Deleted [Category ID: ' . $category->id . ', Category Name: ' . $category->name . ']');

            return true;
        }

        return false;
    }



    public function delete_category($product_category_id)
    {
     
        $category = $this->get_categories($product_category_id);
        $this->db->where('id', $product_category_id);
        $this->db->delete(db_prefix() . 'product_categories');
        if ($this->db->affected_rows() > 0) {
            log_activity('Product Category Deleted [Category ID: ' . $category->id . ', Category Name: ' . $category->name . ']');

            return true;
        }

        return false;
    }

 
  
}
