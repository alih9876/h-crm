<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Dashboard extends AdminController
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('dashboard_model');
    }

    // This is admin dashboard view
    public function index()
    {
        close_setup_menu();
        $this->load->model('departments_model');
        $this->load->model('targets_model');
        $this->load->model('projects_model');
        $this->load->model('product_categories_model');
        $this->load->model('leads_model');
        $this->load->model('todo_model');
        $data['departments'] = $this->departments_model->get();

        $data['todos'] = $this->todo_model->get_todo_items(0);
        // Only show last 5 finished todo items
        $this->todo_model->setTodosLimit(5);
        $data['todos_finished']            = $this->todo_model->get_todo_items(1);
        $data['upcoming_events_next_week'] = $this->dashboard_model->get_upcoming_events_next_week();
        $data['upcoming_events']           = $this->dashboard_model->get_upcoming_events();
        $data['title']                     = _l('dashboard_string');

        $this->load->model('contracts_model');
        $data['expiringContracts'] = $this->contracts_model->get_contracts_about_to_expire(get_staff_user_id());

        $this->load->model('currencies_model');
        $data['currencies']    = $this->currencies_model->get();
        $data['base_currency'] = $this->currencies_model->get_base_currency();
        $data['activity_log']  = $this->misc_model->get_activity_log();
        // Tickets charts
        $tickets_awaiting_reply_by_status     = $this->dashboard_model->tickets_awaiting_reply_by_status();
        $tickets_awaiting_reply_by_department = $this->dashboard_model->tickets_awaiting_reply_by_department();

        $data['tickets_reply_by_status']              = json_encode($tickets_awaiting_reply_by_status);
        $data['tickets_awaiting_reply_by_department'] = json_encode($tickets_awaiting_reply_by_department);

        $data['tickets_reply_by_status_no_json']              = $tickets_awaiting_reply_by_status;
        $data['tickets_awaiting_reply_by_department_no_json'] = $tickets_awaiting_reply_by_department;

        $data['projects_status_stats'] = json_encode($this->dashboard_model->projects_status_stats());
        $data['leads_status_stats']    = json_encode($this->dashboard_model->leads_status_stats());
        $data['google_ids_calendars']  = $this->misc_model->get_google_calendar_ids();
        $data['bodyclass']             = 'dashboard invoices-total-manual';
        $this->load->model('announcements_model');
        $data['staff_announcements']             = $this->announcements_model->get();
        $data['total_undismissed_announcements'] = $this->announcements_model->get_total_undismissed_announcements();

        $this->load->model('projects_model');
        $data['projects_activity'] = $this->projects_model->get_activity('', hooks()->apply_filters('projects_activity_dashboard_limit', 20));
        add_calendar_assets();
        $this->load->model('utilities_model');
        $this->load->model('estimates_model');
        $this->load->model('sale_pipelines_model');
        $data['estimate_statuses'] = $this->estimates_model->get_statuses();

        $this->load->model('proposals_model');
        $this->load->model('staff_model');
        $data['proposal_statuses'] = $this->proposals_model->get_statuses();

        $wps_currency = 'undefined';
        if (is_using_multiple_currencies()) {
            $wps_currency = $data['base_currency']->id;
        }
        $data['weekly_payment_stats'] = json_encode($this->dashboard_model->get_weekly_payments_statistics($wps_currency));

        $data['dashboard'] = true;

        $data['user_dashboard_visibility'] = get_staff_meta(get_staff_user_id(), 'dashboard_widgets_visibility');

        if (! $data['user_dashboard_visibility']) {
            $data['user_dashboard_visibility'] = [];
        } else {
            $data['user_dashboard_visibility'] = unserialize($data['user_dashboard_visibility']);
        }
        $data['user_dashboard_visibility'] = json_encode($data['user_dashboard_visibility']);

        $data['tickets_report'] = [];
        if (is_admin()) {
            $data['tickets_report'] = (new app\services\TicketsReportByStaff())->filterBy('this_month');
        }
        $current_year_id = get_current_fiscal_year_id();
        if($current_year_id == null){
            set_alert('warning', _l('Current Financial Year Not Set'));
            redirect(admin_url('settings'));
        }

        $members_enquiries_string = null;
        $enquiry_members_names_string = null;

        $allEnquiries  = (int)$this->leads_model->get_all_enquiries_count($current_year_id);
      
        $allEnquiriesByMembers  = $this->leads_model->get_all_enquiries_by_member($current_year_id);
      
        if(!empty($allEnquiriesByMembers)){
            foreach ($allEnquiriesByMembers as $key => $value) {
                $enquiry_member_names[] = $value['member_first_name'].' '.$value['member_last_name'];
                $member_enquiries[] = (int)$value['total_records'];
                $enquiry_member_images[] = staff_profile_image_url($value['member_id'], 'thumb');
            }
          
            $quotedArray = array_map(function($item) {
                return "'$item'";
            }, $enquiry_member_names);

            $quotedArray3 = array_map(function($item) {
                return "'$item'";
            }, $enquiry_member_images);
        
            foreach ($member_enquiries as $key => $value) {
                $dataArray2[] = [
                'y' => $value,
                'image'=>"" . str_replace("\\/", "/", $enquiry_member_images[$key]) . "",
                // 'image' => $quotedArray2[$key] ?? null // Use null if the image key does not exist
                ];
                }
            $enquiryMemberImages=json_encode($dataArray2,JSON_PRETTY_PRINT);
            $enquiry_members_names_string = implode(',',$quotedArray);
            $members_enquiries_string = implode(',',$member_enquiries);

            $data['allEnquiries'] = $allEnquiries;
            $data['enquiryMembersNames'] = $enquiry_members_names_string;
            $data['enquiryMembersImages'] = $enquiryMemberImages;
            $data['membersEnquiries'] = $members_enquiries_string;
        
          
         
           

        }





        $sale_members = $this->staff_model->get();
        $data['sales_members'] = $sale_members;
        $data['sales_pipelines']  = $this->sale_pipelines_model->get_pipelines('',[],$current_year_id);
        $allBudget  = (int)$this->targets_model->get_all_budgets($current_year_id);
        // $data['allBudget'] = 'Rs. '.$allBudget.' Mn';
        // $data['allBudget'] = "'Rs. $allBudget Mn'";
        $data['allBudget'] = $allBudget;
     
        $allAchieved  = (int)$this->projects_model->get_all_achieved($current_year_id);
        $data['allAchieved'] = $allAchieved;

        $data['inquiries']  = $this->leads_model->get('',[],$current_year_id);
      
 //////////////////////////////////////////////////////////////////////////////       
        $product_segment_ids_achieved = array();
        $product_segment_ids_budgets = array();
        $net_product_segment_ids = array();
        $net_product_segment_array = array();

        $allBudgetByProductSegments  = $this->targets_model->get_all_budgets_by_product_segment($current_year_id);
        if(!empty($allBudgetByProductSegments)){
            foreach ($allBudgetByProductSegments as $key => $value) {
                $product_segment_ids_budgets[] = $value['product_segment_id'];
            }
        }

        $allAchievedByProductSegments  = $this->projects_model->get_all_achieved_by_product_segment($current_year_id);
        if(!empty($allAchievedByProductSegments)){
            foreach ($allAchievedByProductSegments as $key => $value) {
                $product_segment_ids_achieved[] = $value['product_segment_id'];
            }
        }
        // $data['productSegmentsAllAchieved'] = $product_segment_achieved_string;
        // $data['productSegmentsAllBudgets'] = $product_segment_budgets_string;
        // $data['productSegmentNames'] = $product_segment_names_string;

        $net_product_segment_ids = array_merge($product_segment_ids_budgets,$product_segment_ids_achieved);
        $net_product_segment_ids = array_unique($net_product_segment_ids);
        if(!empty( $net_product_segment_ids)){
            foreach ($net_product_segment_ids as $key => $segment_id) {
                $product_segment_info = $this->product_categories_model->get_categories($segment_id);
                $product_segment_names_1[] = $product_segment_info->name;

                $productSegmentAllBudget  = $this->targets_model->get_all_budget_by_product_segment_id($current_year_id,$segment_id);
                if(!empty($productSegmentAllBudget)){
                    foreach ($productSegmentAllBudget as $key => $value) {
                        $product_segment_budget = (int)$value['total_amount'];
                    }
                }
                else{
                    $product_segment_budget = 0;
                }
                $product_segment_budgets_1[] = $product_segment_budget;

                $productSegmentAllAchieved  = $this->projects_model->get_all_achieved_by_product_segment_id($current_year_id,$segment_id);
                if(!empty($productSegmentAllAchieved)){
                    foreach ($productSegmentAllAchieved as $key => $value) {
                        $product_segment_achieved = (int)$value['total_amount'];
                    }
                }
                else{
                    $product_segment_achieved = 0;
                }
                $product_segment_achieveds_1[] = $product_segment_achieved;
               
            }

            $quotedArray1 = array_map(function($item) {
                return "'$item'";
            }, $product_segment_names_1);

            $product_segment_names_1_string = implode(',',$quotedArray1);
            $product_segment_budgets_1_string = implode(',',$product_segment_budgets_1);
            $product_segment_achieveds_1_string = implode(',',$product_segment_achieveds_1);
        }
        else{
            $product_segment_names_1_string = '';
            $product_segment_budgets_1_string = '';
            $product_segment_achieveds_1_string = '';
        }
        $net_product_segment_array = [
            'productSegmentsAllAchieved' => $product_segment_achieveds_1_string,
            'productSegmentsAllBudgets' => $product_segment_budgets_1_string,
            'productSegmentNames' => $product_segment_names_1_string,
        ];
        $data['netProductSegmentsData'] = $net_product_segment_array;

 //////////////////////////////////////////////////////////////////////////////
  
    



//////////////////////////////////////////////////////////////////////////////////////      
        $sector_budgets_string = null;
        $sector_names_string = null;
        $sector_achieved_string = null;

        $sector_ids_achieved = array();
        $sector_ids_budgets = array();
        $net_sector_ids = array();
        $net_sector_array = array();

        $allBudgetBySectors  = $this->targets_model->get_all_budgets_by_sector($current_year_id);
        if(!empty($allBudgetBySectors)){
            foreach ($allBudgetBySectors as $key => $value) {
                $sector_ids_budgets[] = $value['sector_id'];
            }
        }

        $allAchievedBySectors  = $this->projects_model->get_all_achieved_by_sector($current_year_id);
     
        if(!empty($allAchievedBySectors)){
            foreach ($allAchievedBySectors as $key => $value) {
                $sector_ids_achieved[] = $value['sector_id'];
            }
        }
      
        // $data['sectorsAllAchieved'] = $sector_achieved_string;
        // $data['sectorsAllBudgets'] = $sector_budgets_string;
        // $data['sectorsNames'] = $sector_names_string;


        $net_sector_ids = array_merge($sector_ids_budgets,$sector_ids_achieved);
        $net_sector_ids = array_unique($net_sector_ids);
        if(!empty( $net_sector_ids)){
            foreach ($net_sector_ids as $key => $sector_id) {
                $sector_info = $this->departments_model->get($sector_id);
                $sector_names_1[] = $sector_info->name;

                $sectorAllBudget  = $this->targets_model->get_all_budget_by_sector_id($current_year_id,$sector_id);
                if(!empty($sectorAllBudget)){
                    foreach ($sectorAllBudget as $key => $value) {
                        $sector_budget = (int)$value['total_amount'];
                    }
                }
                else{
                    $sector_budget = 0;
                }
                $sector_budgets_1[] = $sector_budget;

                $sectorAllAchieved  = $this->projects_model->get_all_achieved_by_sector_id($current_year_id,$sector_id);
                if(!empty($sectorAllAchieved)){
                    foreach ($sectorAllAchieved as $key => $value) {
                        $sector_achieved = (int)$value['total_amount'];
                    }
                }
                else{
                    $sector_achieved = 0;
                }
                $sector_achieveds_1[] = $sector_achieved;
            }
            $quotedArray2 = array_map(function($item) {
                return "'$item'";
            }, $sector_names_1);

            $sector_names_1_string = implode(',',$quotedArray2);
            $sector_budgets_1_string = implode(',',$sector_budgets_1);
            $sector_achieveds_1_string = implode(',',$sector_achieveds_1);
        }
        else{
            $sector_names_1_string = '';
            $sector_budgets_1_string = '';
            $sector_achieveds_1_string = '';
        }
        $net_sector_array = [
            'sectorsAllAchieved' => $sector_achieveds_1_string,
            'sectorsAllBudgets' => $sector_budgets_1_string,
            'sectorsNames' => $sector_names_1_string,
        ];
        $data['netSectorsData'] = $net_sector_array;
        //////////////////////////////////////////////////////////////////////////////
 





        /////////////////////////////////////////////////////////////////////////////
        $members_budgets_string = null;
        $members_names_string = null;
        $members_achieved_string = null;
        $dataArray = []; // Initialize the final array
        $memberImages = null;

        $allBudgetByMembers  = $this->targets_model->get_all_budgets_by_member($current_year_id);
        if(!empty($allBudgetByMembers)){
            foreach ($allBudgetByMembers as $key => $value) {
                $member_names[] = $value['member_first_name'].' '.$value['member_last_name'];
                $member_budgets[] = (int)$value['total_amount'];
            }
          
            $quotedArray = array_map(function($item) {
                return "'$item'";
            }, $member_names);
            
        
          
          

            $members_names_string = implode(',',$quotedArray);
            $members_budgets_string = implode(',',$member_budgets);
        }
    

        $allAchievedByMembers  = $this->projects_model->get_all_achieved_by_member($current_year_id);
    
        if(!empty($allAchievedByMembers)){
            foreach ($allAchievedByMembers as $key => $value) {
                $member_achieved[] = (int)$value['total_amount'];
                $member_images[] = staff_profile_image_url($value['member_id'], 'thumb');
            }
            $quotedArray2 = array_map(function($item) {
                return "'$item'";
            }, $member_images);

          // Loop through the arrays and merge them into the desired structure
          foreach ($member_achieved as $key => $value) {
        $dataArray[] = [
        'y' => $value,
        'image'=>"" . str_replace("\\/", "/", $member_images[$key]) . "",
        // 'image' => $quotedArray2[$key] ?? null // Use null if the image key does not exist
        ];
        }
        $memberImages=json_encode($dataArray,JSON_PRETTY_PRINT);
            $members_achieved_string = implode(',',$member_achieved);
        }

        $data['membersAllAchieved'] = $members_achieved_string;
        $data['membersAllBudgets'] = $members_budgets_string;
    
        $data['membersNames'] = $members_names_string;
     
        $data['membersImages'] = $memberImages;
      
    
        //////////////////////////////////////////////////////////////////////////////
        $data = hooks()->apply_filters('before_dashboard_render', $data);
        $this->load->view('admin/dashboard/dashboard', $data);
    }

    // Chart weekly payments statistics on home page / ajax
    public function weekly_payments_statistics($currency)
    {
        if ($this->input->is_ajax_request()) {
            echo json_encode($this->dashboard_model->get_weekly_payments_statistics($currency));

            exit();
        }
    }

    // Chart monthly payments statistics on home page / ajax
    public function monthly_payments_statistics($currency)
    {
        if ($this->input->is_ajax_request()) {
            echo json_encode($this->dashboard_model->get_monthly_payments_statistics($currency));

            exit();
        }
    }

    public function ticket_widget($type)
    {
        $data['tickets_report'] = (new app\services\TicketsReportByStaff())->filterBy($type);
        $this->load->view('admin/dashboard/widgets/tickets_report_table', $data);
    }
}
