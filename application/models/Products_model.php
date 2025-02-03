<?php

use app\services\AbstractKanban;

defined('BASEPATH') or exit('No direct script access allowed');

class Products_model extends App_Model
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
 

    public function get_products($id = '', $where = [])
    {
        $this->db->select('*,' . db_prefix() . 'products.id,' .db_prefix() . 'products.name,' .db_prefix() . 'product_categories.name as category_name,' .db_prefix() . 'departments.name as sector_name');
        $this->db->join(db_prefix() . 'product_categories', db_prefix() . 'product_categories.id=' . db_prefix() . 'products.product_category_id', 'left');
        $this->db->join(db_prefix() . 'departments', db_prefix() . 'departments.departmentid=' . db_prefix() . 'products.sector_id', 'left');
        
        $this->db->where($where);

        if (is_numeric($id)) {
            $this->db->where(db_prefix() . 'products.id', $id);
            $products = $this->db->get(db_prefix() . 'products')->row();
            return $products;
        }

        return $this->db->get(db_prefix() . 'products')->result_array();
    }


    public function get_attachments($id = '', $where = [])
    {
        $this->db->select(db_prefix() . 'products.name as product_name,' . db_prefix() . 'products.id as product_id,' . db_prefix() . 'product_attachments.id as attachment_id,' . db_prefix() . 'product_attachments.file_name as attachment_name,' . db_prefix() . 'product_attachments.filetype as attachment_type');
        $this->db->join(db_prefix() . 'products', db_prefix() . 'products.id=' . db_prefix() . 'product_attachments.product_id', 'left');

        $this->db->where($where);
     

        if (is_numeric($id)) {
            $this->db->where(db_prefix() . 'product_attachments.product_id', $id);
            $attachments = $this->db->get(db_prefix() . 'product_attachments')->result_array();
            return $attachments;
        }

        return $this->db->get(db_prefix() . 'product_attachments')->result_array();
    }



   



    public function is_exists_with_id($product_id)
    {
       
        $member = total_rows(db_prefix() . 'products', [
            'id' => $product_id,
        ]);
        if ($member > 0) {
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




    public function add_product($data)
    {
        $data1['name'] = $data['name']; 
        $data1['code'] = $data['code']; 
        $data1['product_category_id'] = $data['product_category_id']; 
        $data1['sector_id'] = $data['sector_id']; 
        // $data1['quantity'] = $data['quantity']?$data['quantity']:null; 
        // $data1['amount'] = $data['amount']?$data['amount']:null; 
        $data1['description'] = $data['description']; 
        // $data['description'] = html_purify($data['description'], false);
        // $data1['description'] = trim($data['description']) ?: null;
      

      
        $this->db->insert(db_prefix() . 'products', $data1);
        $insert_id = $this->db->insert_id();
        if ($insert_id) {
        
            $attachments = handle_product_attachments($insert_id);
            if ($attachments) {
                $this->insert_product_attachments_to_database($attachments, $insert_id);
            }
          

            log_activity('New Product Added [ID: ' . $insert_id . ']');
            hooks()->do_action('product_created', $insert_id);
            return $insert_id;
        }
        return false;
    }



     /**
     * Insert product attachments to database
     * @param  array  $attachments array of attachment
     * @param  mixed  $ticketid
     * @param  boolean $replyid If is from reply
     */
    public function insert_product_attachments_to_database($attachments, $product_id)
    {
        foreach ($attachments as $attachment) {
            $attachment['product_id']  = $product_id;
            $attachment['dateadded'] = date('Y-m-d H:i:s');
           
            $this->db->insert(db_prefix() . 'product_attachments', $attachment);
        }
    }


    public function update_product($data, $id,$old_attachments = array())
    {
        $data1['name'] = $data['name']; 
        $data1['code'] = $data['code']; 
        $data1['product_category_id'] = $data['product_category_id'];
        $data1['sector_id'] = $data['sector_id']; 
        // $data1['quantity'] = $data['quantity']?$data['quantity']:null; 
        // $data1['amount'] = $data['amount']?$data['amount']:null; 
        
        // $data1['description'] = trim($data['description']) ?: null;
        // $data['description'] = html_purify($data['description'], false);
        $data1['description'] = $data['description']; 
   
        $this->db->where('id', $id);
        $this->db->update(db_prefix() . 'products', $data1);
            $update_id = $id;
    
            if ($update_id) {
             
              
            
                $attachments = handle_product_attachments($update_id);
                if ($attachments) {
                    if(!empty($old_attachments)){
                        foreach ($old_attachments as $key => $attachment) {
                            $this->delete_product_attachment($attachment['attachment_id']);
                        }
                    }
                    $this->insert_product_attachments_to_database($attachments, $update_id);
                }

                log_activity('Product Updated [ID: ' . $update_id . ']');
                hooks()->do_action('product_updated', $update_id);
                return $update_id;
            }    
        return true;
    }



    public function delete_product_attachment($id)
    {
        $deleted = false;
        $this->db->where('id', $id);
        $attachment = $this->db->get(db_prefix() . 'product_attachments')->row();
        if ($attachment) {
            if (unlink(get_upload_path_by_type('product') . $attachment->product_id . '/' . $attachment->file_name)) {
                $this->db->where('id', $attachment->id);
                $this->db->delete(db_prefix() . 'product_attachments');
                $deleted = true;
            }
            // Check if no attachments left, so we can delete the folder also
            $other_attachments = list_files(get_upload_path_by_type('product') . $attachment->product_id);
            if (count($other_attachments) == 0) {
                delete_dir(get_upload_path_by_type('product') . $attachment->product_id);
            }
        }

        return $deleted;
    }



    public function delete_product($product_id,$old_attachments = array())
    {
     
        $product = $this->get_products($product_id);
        $this->db->where('id', $product_id);
        $this->db->delete(db_prefix() . 'products');
        if ($this->db->affected_rows() > 0) {
            if(!empty($old_attachments)){
                foreach ($old_attachments as $key => $attachment) {
                    $this->delete_product_attachment($attachment['attachment_id']);
                }
            }
            log_activity('Product Deleted [Product ID: ' . $product->id . ', Product Name: ' . $product->name . ']');

            return true;
        }

        return false;
    }

 
  
}
