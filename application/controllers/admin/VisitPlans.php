<?php

use app\services\imap\Imap;
use app\services\LeadProfileBadges;
use app\services\leads\LeadsKanban;
use app\services\imap\ConnectionErrorException;
use Ddeboer\Imap\Exception\MailboxDoesNotExistException;

header('Content-Type: text/html; charset=utf-8');
defined('BASEPATH') or exit('No direct script access allowed');

class VisitPlans extends AdminController
{
    public function __construct()
    {
        parent::__construct();

        check_current_fiscal_year_id();

        $this->load->model('visit_plans_model');
        $this->load->model('projects_model');
        $this->load->model('currencies_model');
        $this->load->model('departments_model');
        $this->load->helper('date');
    }

    /* List all leads */
    public function index($id = '')
    {
        close_setup_menu();

        if (!is_staff_member()) {
            access_denied('VisitPlans');
        }

        // if (!is_staff_member() || ($id != '' && !$this->leads_model->staff_can_access_visit_plans($id))) {
        //     access_denied('VisitPlans');
        // }

        $data['switch_kanban'] = true;

        if ($this->session->userdata('leads_kanban_view') == 'true') {
            $data['switch_kanban'] = false;
            $data['bodyclass']     = 'kan-ban-body';
        }

        $data['staff'] = $this->staff_model->get('', ['active' => 1]);
        if (is_gdpr() && get_option('gdpr_enable_consent_for_leads') == '1') {
            $this->load->model('gdpr_model');
            $data['consent_purposes'] = $this->gdpr_model->get_consent_purposes();
        }
        $data['summary']  = get_leads_summary();
        // $data['statuses'] = $this->leads_model->get_status();
        // $data['sources']  = $this->leads_model->get_source();
        $current_year_id = get_current_fiscal_year_id();
        if($current_year_id == null){
            set_alert('warning', _l('Current Financial Year Not Set'));
            redirect(admin_url('settings'));
        }
      
        $data['visit_plans']  = $this->visit_plans_model->get_plans('',[],$current_year_id);
        // print_r($data['visit_plans']);
        // exit;
        $data['title']    = _l('Visit Plans');
        // $data['table'] = App_table::find('leads');
        $data['table'] = App_table::find('visit_plans');
 
        // in case accesed the url leads/index/ directly with id - used in search
        $data['visit_plan_id']   = $id;
        $data['isKanBan'] = $this->session->has_userdata('leads_kanban_view') &&
            $this->session->userdata('leads_kanban_view') == 'true';
         
        $this->load->view('admin/visit_plans/manage_plans', $data);
    }

    public function table()
    {
        if (!is_staff_member()) {
            ajax_access_denied();
        }

        App_table::find('visit_plans')->output();
    }

    public function kanban()
    {
        if (!is_staff_member()) {
            ajax_access_denied();
        }

        $data['statuses']      = $this->visit_plans_model->get_status();
        $data['base_currency'] = get_base_currency();
        $data['summary']       = get_leads_summary();

        echo $this->load->view('admin/leads/kan-ban', $data, true);
    }


    public function member($id = '')
    {
        if (staff_cant('view', 'staff')) {
            access_denied('VisitPlans');
        }
        $this->load->model('departments_model');
        $this->load->model('staff_model');
        if ($this->input->post()) {
            $post_data                = $this->input->post();
            if (!$this->input->post('id')) {
            $post_data['password'] = $this->input->post('password', false);
                if (staff_cant('create', 'staff')) {
                    access_denied('staff');
                }
                $id = $this->staff_model->add_with_visit($post_data);
                if ($id) {
                    if($id == 'non_unique_email'){
                        set_alert('warning', _l('Given Email Already Exists'));
                        echo json_encode(['success' => false, 'id' => 0, 'first_name' => $post_data['firstname'], 'last_name' => $post_data['lastname']]);
                    }
                    else{
                        handle_staff_profile_image_upload($id);
                        echo json_encode(['success' => $id ? true : false, 'id' => $id, 'first_name' => $post_data['firstname'], 'last_name' => $post_data['lastname']]);
                    }
                  
                    // set_alert('success', _l('added_successfully', _l('staff_member')));
                    // redirect(admin_url('staff/member/' . $id));
                }
            } 
          
            die;
        }
    }
    public function visitplan($id = '')
    {
        if (staff_cant('edit', 'visit_plans') && staff_cant('create', 'visit_plans')) {
            access_denied('VisitPlans');
        }
      
        $current_year_id = get_current_fiscal_year_id();
        if($current_year_id == null){
            set_alert('warning', _l('Current Financial Year Not Set'));
            redirect(admin_url('settings'));
        }

     
        if ($this->input->post()) {
            $data                = $this->input->post();
            if ($id == '') {    // CREATE CASE
             
                if (staff_cant('create', 'visit_plans')) {
                    access_denied('VisitPlans');
                }

                if(!isset($data['members_visited'])){
                    set_alert('warning', _l('Please Select At Least One Visit Member'));
                    redirect(admin_url('VisitPlans/visitplan'));
                }
             
              
                $visitNo = $data['visit_no'];
                $isExists = $this->visit_plans_model->is_exists_visit_no($visitNo);
                if($isExists){
                    set_alert('warning', _l('Visit No Already Exists'));
                    redirect(admin_url('VisitPlans/visitplan'));
                }


                $data['fiscal_year_id'] = $current_year_id;
                $id = $this->visit_plans_model->add_visit($data);
                if ($id) {
                    set_alert('success', _l('added_successfully', _l('Visit Plan')));
                    // redirect(admin_url('VisitPlans/view/' . $id));
                    redirect(admin_url('VisitPlans'));
                }
            } 
            else {      // EDIT CASE
              
                if (staff_cant('edit', 'visit_plans')) {
                    access_denied('VisitPlans');
                }
            
                if(!isset($data['members_visited'])){
                    set_alert('warning', _l('Please Select At Least One Visit Member'));
                    redirect(admin_url('VisitPlans/visitplan/'.$id));
                }

                $visitNo = $data['visit_no'];
                $isExists = $this->visit_plans_model->is_exists_visit_no_with_edit($visitNo,$id);
                if($isExists){
                    set_alert('warning', _l('Visit No Already Exists'));
                    redirect(admin_url('VisitPlans/visitplan/'.$id));
                }


                $success = $this->visit_plans_model->update_visit($data, $id);
             
                if ($success) {
                    set_alert('success', _l('updated_successfully', _l('Visit Plan')));
                }
                // redirect(admin_url('VisitPlans/view/' . $id));
                redirect(admin_url('VisitPlans'));
            }
        }
        if ($id == '') {
            $title                            = _l('add_new', _l('plan'));
            $data['auto_select_billing_type'] = $this->projects_model->get_most_used_billing_type();

            if ($this->input->get('via_estimate_id')) {
                $this->load->model('estimates_model');
                $data['estimate'] = $this->estimates_model->get($this->input->get('via_estimate_id'));
            }
            $data['previous_visit_plans']  = $this->visit_plans_model->get_previous_visit_plans(null,$current_year_id);
        } 
        else 
        {
            $data['previous_visit_plans']  = $this->visit_plans_model->get_previous_visit_plans($id,$current_year_id);
            $data['visit_plan']  = $this->visit_plans_model->get_plans($id);
            $data['visit_plan_members'] = $this->visit_plans_model->get_visit_plan_members($id,$current_year_id);
            $title                   = _l('edit', _l('plan'));
        }   
      
        if ($this->input->get('customer_id')) {
            $data['customer_id'] = $this->input->get('customer_id');
        }

        $departments                = $this->departments_model->get();
        $data['departments'] = $departments;

        $leads                = $this->leads_model->get('',[],$current_year_id);
        $data['leads'] = $leads;
     
     
        $data['last_project_settings'] = $this->projects_model->get_last_project_settings();

        if (count($data['last_project_settings'])) {
            $key                                          = array_search('available_features', array_column($data['last_project_settings'], 'name'));
            $data['last_project_settings'][$key]['value'] = unserialize($data['last_project_settings'][$key]['value']);
        }

     

        $data['settings'] = $this->projects_model->get_settings();
        $data['statuses'] = $this->projects_model->get_project_statuses();
        $data['staff']    = $this->staff_model->get('', ['active' => 1]);

        $data['title'] = $title;
        $this->load->view('admin/visit_plans/visit_plan', $data);
    }

    public function view($id)
    {
      
        if (staff_can('view', 'visit_plans') || $this->visit_plans_model->is_exists($id)) {
          

            close_setup_menu();
            $visit_plan = $this->visit_plans_model->get_plans($id);
         

            if (!$visit_plan) {
                blank_page(_l('Visit Plan Not Found'));
            }

            $visit_plan_members_string = '';
            $visitPlanMembers = $this->visit_plans_model->get_plan_members($visit_plan->id);
            if(!empty($visitPlanMembers)){
                foreach ($visitPlanMembers as $key => $value) {
                    $visit_plan_members_array[] = $value['member_first_name'].' '.$value['member_last_name']; 
                }
                $visit_plan_members_string = implode(', ',$visit_plan_members_array);
            }
            $data['visit_plan_members'] = $visit_plan_members_string;
         
            $data['statuses']                      = $this->projects_model->get_project_statuses();
            $group = !$this->input->get('group') ? 'project_overview' : $this->input->get('group');
            // Unable to load the requested file: admin/projects/project_tasks#.php - FIX
            if (strpos($group, '#') !== false) {
                $group = str_replace('#', '', $group);
            }

            $data['tabs'] = get_project_tabs_admin();
          
            $data['tab']  = $this->app_tabs->filter_tab($data['tabs'], $group);

           

            if (!$data['tab']) {
                show_404();
            }

            $this->load->model('payment_modes_model');
            $data['payment_modes'] = $this->payment_modes_model->get('', [], true);

            $data['project']  = $project;
            $data['visit_plan']  = $visit_plan;
            $data['currency'] = $this->projects_model->get_currency($id);

            $data['project_total_logged_time'] = $this->projects_model->total_logged_time($id);

            $data['staff']   = $this->staff_model->get('', ['active' => 1]);
            $percent         = $this->projects_model->calc_progress($id);
            $data['members'] = $this->projects_model->get_project_members($id);
            foreach ($data['members'] as $key => $member) {
                $data['members'][$key]['total_logged_time'] = 0;
                $member_timesheets                          = $this->tasks_model->get_unique_member_logged_task_ids($member['staff_id'], ' AND task_id IN (SELECT id FROM ' . db_prefix() . 'tasks WHERE rel_type="project" AND rel_id="' . $this->db->escape_str($id) . '")');

                foreach ($member_timesheets as $member_task) {
                    $data['members'][$key]['total_logged_time'] += $this->tasks_model->calc_task_total_time($member_task->task_id, ' AND staff_id=' . $member['staff_id']);
                }
            }
            $data['bodyclass'] = '';

            $this->app_scripts->add(
                'projects-js',
                base_url($this->app_scripts->core_file('assets/js', 'projects.js')) . '?v=' . $this->app_scripts->core_version(),
                'admin',
                ['app-js', 'jquery-comments-js', 'frappe-gantt-js', 'circle-progress-js']
            );

         

     
        

            // Discussions
            if ($this->input->get('discussion_id')) {
                $data['discussion_user_profile_image_url'] = staff_profile_image_url(get_staff_user_id());
                $data['discussion']                        = $this->projects_model->get_discussion($this->input->get('discussion_id'), $id);
                $data['current_user_is_admin']             = is_admin();
            }

            $data['percent'] = $percent;

            $this->app_scripts->add('circle-progress-js', 'assets/plugins/jquery-circle-progress/circle-progress.min.js');

            $other_projects       = [];
            $other_projects_where = 'id != ' . $id;

            $statuses = $this->projects_model->get_project_statuses();

            $other_projects_where .= ' AND (';
            foreach ($statuses as $status) {
                if (isset($status['filter_default']) && $status['filter_default']) {
                    $other_projects_where .= 'status = ' . $status['id'] . ' OR ';
                }
            }

            $other_projects_where = rtrim($other_projects_where, ' OR ');

            $other_projects_where .= ')';

            if (staff_cant('view', 'projects')) {
                $other_projects_where .= ' AND ' . db_prefix() . 'projects.id IN (SELECT project_id FROM ' . db_prefix() . 'project_members WHERE staff_id=' . get_staff_user_id() . ')';
            }
            $data['title']          = _l('Visit Plan No.').$data['visit_plan']->id;
            $data['bodyclass'] .= 'project invoices-total-manual estimates-total-manual';
            $data['project_status'] = get_project_status_by_id($project->status);

            $this->load->view('admin/visit_plans/view', $data);
        } else {
            access_denied('VisitPlans');
        }
    }

    public function delete_plan($visit_plan_id)
    {
        if (staff_can('delete', 'visit_plans')) {
          
            $visit_plan  = $this->visit_plans_model->get_plans($visit_plan_id);
            $success = $this->visit_plans_model->delete_visit($visit_plan_id);
          
            if ($success) {
                set_alert('success', _l('deleted', _l('Visit Plan')));
                // redirect(previous_url() ?: $_SERVER['HTTP_REFERER']);
                redirect(admin_url('VisitPlans'));
            } 
            else {
                set_alert('warning', _l('problem_deleting', _l('Visit Plan')));
                // redirect(admin_url('projects/view/' . $project_id));
                redirect(admin_url('VisitPlans'));
            }
        }
    }


   
}
