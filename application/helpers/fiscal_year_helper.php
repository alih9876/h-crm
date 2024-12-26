<?php

defined('BASEPATH') or exit('No direct script access allowed');


function get_current_fiscal_year_id()
{
 
    if (!class_exists('fiscal_year_model', false)) {
        get_instance()->load->model('fiscal_year_model');
    }

    return get_instance()->fiscal_year_model->get_fiscal_year_id();
}


function check_current_fiscal_year_id()
{
 
    if (!class_exists('fiscal_year_model', false)) {
        get_instance()->load->model('fiscal_year_model');
    }
    $result= get_instance()->fiscal_year_model->get_fiscal_year_id();
   
    if( $result == null){
        set_alert('warning', _l('Current Financial Year Not Set'));
        redirect(admin_url('settings'));
    }
    // return get_instance()->fiscal_year_model->get_fiscal_year_id();
}




function get_current_fiscal_year()
{
 
    if (!class_exists('fiscal_year_model', false)) {
        get_instance()->load->model('fiscal_year_model');
    }

    return get_instance()->fiscal_year_model->get_fiscal_year();
}
