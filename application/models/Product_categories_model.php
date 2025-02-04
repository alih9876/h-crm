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
        $this->db->select('*,' . db_prefix() . 'product_categories.name,' . db_prefix() . 'departments.name as sector_name');
        $this->db->join(db_prefix() . 'departments', db_prefix() . 'departments.departmentid=' . db_prefix() . 'product_categories.sector_id', 'left');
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




    // public function is_exists($category_name)
    // {
       
    //     $member = total_rows(db_prefix() . 'product_categories', [
    //         'name' => $category_name,
    //     ]);
    //     if ($member > 0) {
    //         return true;
    //     }

    //     return false;
    // }


    public function is_exists_with_id($product_segment_id)
    {
       
        $member = total_rows(db_prefix() . 'product_categories', [
            'id' => $product_segment_id,
        ]);
        if ($member > 0) {
            return true;
        }
        return false;
    }





    public function is_exists($segment_code)
    {
       
        $member = total_rows(db_prefix() . 'product_categories', [
            'code' => $segment_code,
        ]);
        if ($member > 0) {
            return true;
        }
        return false;
    }



    public function is_exists_with_edit($segment_code,$id)
    {
       
        $this->db->where('code', $segment_code);
        $this->db->where('id !=', $id); // Ensures the ID is not equal to the specified value
        $query = $this->db->get(db_prefix() . 'product_categories');
        
        return $query->num_rows() > 0;
    }





    public function add_category($data)
    {
        $data1['name'] = $data['name']; 
        $data1['code'] = $data['code']; 
        $data1['sector_id'] = $data['sector_id']; 
        $data1['description'] = $data['description']; 
      
        $this->db->insert(db_prefix() . 'product_categories', $data1);
        $insert_id = $this->db->insert_id();
        if ($insert_id) {
           
            log_activity('New Product Category Added [ID: ' . $insert_id . ']');
            hooks()->do_action('product_category_created', $insert_id);
            return $insert_id;
        }
        return false;
    }


    public function get_segments_from_sector_id($sector_id)
    {
       
        $this->db->select('*,' . db_prefix() . 'product_categories.name,' . db_prefix() . 'departments.name as sector_name');
        $this->db->join(db_prefix() . 'departments', db_prefix() . 'departments.departmentid=' . db_prefix() . 'product_categories.sector_id', 'left');

        $this->db->where(db_prefix() . 'product_categories.sector_id', $sector_id);
        $product_categories = $this->db->get(db_prefix() . 'product_categories')->result_array();
        return $product_categories;

     

        // return $this->db->get(db_prefix() . 'product_categories')->result_array();


    }

    public function update_category($data, $id)
    {
        $data1['name'] = $data['name']; 
        $data1['code'] = $data['code']; 
        $data1['sector_id'] = $data['sector_id']; 
        $data1['description'] = $data['description']; 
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
