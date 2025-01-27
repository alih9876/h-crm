<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<?php init_head(); ?>
<div id="wrapper">
    <div class="content">
        <div class="row">
            <?php echo form_open($this->uri->uri_string(), ['id' => 'project_form']); ?>

            <div class="col-md-8 col-md-offset-2">
                <h4 class="tw-mt-0 tw-font-semibold tw-text-lg tw-text-neutral-700">
                    <?php echo e($title); ?>
                </h4>
                <div class="panel_s">
                    <div class="panel-body">
                        <div class="horizontal-scrollable-tabs panel-full-width-tabs">
                            <div class="scroller arrow-left"><i class="fa fa-angle-left"></i></div>
                            <div class="scroller arrow-right"><i class="fa fa-angle-right"></i></div>
                            <!-- <div class="horizontal-tabs">
                                <ul class="nav nav-tabs nav-tabs-horizontal" role="tablist">
                                    <li role="presentation" class="active">
                                        <a href="#tab_project" aria-controls="tab_project" role="tab" data-toggle="tab">
                                            <?php echo _l('plan'); ?>
                                        </a>
                                    </li>
                                    <li role="presentation">
                                        <a href="#tab_settings" aria-controls="tab_settings" role="tab"
                                            data-toggle="tab">
                                            <?php echo _l('project_settings'); ?>
                                        </a>
                                    </li>
                                </ul>
                            </div> -->
                        </div>
                        <div class="tab-content tw-mt-3">
                            <div role="tabpanel" class="tab-pane active" id="tab_project">


                        <!-- <?php
                        $disable_type_edit = '';
                        if (isset($project)) {
                            if ($project->billing_type != 1) {
                                if (total_rows(db_prefix() . 'tasks', ['rel_id' => $project->id, 'rel_type' => 'project', 'billable' => 1, 'billed' => 1]) > 0) {
                                    $disable_type_edit = 'disabled';
                                }
                            }
                        }
                        ?> -->
                            
                        <div class="form-group select-placeholder">
                                    <label for="clientid"
                                        class="control-label"><?php echo _l('project_customer'); ?></label>
                                    <select id="clientid" name="clientid" data-live-search="true" data-width="100%"
                                        class="ajax-search"
                                        data-none-selected-text="<?php echo _l('dropdown_non_selected_tex'); ?>">
                                        <?php $selected = (isset($visit_plan) ? $visit_plan->customer_id : '');
                             if ($selected == '') {
                                 $selected = (isset($customer_id) ? $customer_id: '');
                             }
                             if ($selected != '') {
                                 $rel_data = get_relation_data('customer', $selected);
                                 $rel_val  = get_relation_values($rel_data, 'customer');
                                 echo '<option value="' . $rel_val['id'] . '" selected>' . $rel_val['name'] . '</option>';
                             } ?>
                                    </select>
                        </div>
                   
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                        <label for="department_id"
                                        ><?php echo _l('Sector'); ?></label>
                                        <select id="department_id" name="department_id" data-live-search="true" data-width="100%"
                                            class="selectpicker"
                                            data-none-selected-text="<?php echo _l('dropdown_non_selected_tex'); ?>">
                                            <?php $selected = (isset($visit_plan) ? $visit_plan->department_id : '');
                                             ?>

                                             <?php 
                                            foreach ($departments as $key => $dept) { ?>
                                                <option value="<?php echo $dept['departmentid'] ?>"
                                    <?php if ($selected == $dept['departmentid']) {
                                        echo 'selected';
                                    } ?>
                                    ><?php echo $dept['name'] ?></option>
                                        <?php  }  ?>
                                        </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                        <?php $value = (isset($visit_plan) ? _d($visit_plan->date) : _d(date('Y-m-d'))); ?>
                                        <?php echo render_date_input('visit_date', 'Visit Date', $value); ?>
                            </div>
                        </div>
                       
                      
                           
                              
                        <div class="row">
                                <div class="col-md-6">
                                        <?php echo render_input('visit_no', 'Visit No', isset($visit_plan) ? $visit_plan->visit_no : '', 'number'); ?>
                                </div>
                        <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="visit_type"><?php echo _l('Visit Type'); ?></label>
                                            <div class="clearfix"></div>
                                            <select name="visit_type" id="visit_type" class="selectpicker" data-live-search="true" data-width="100%"
                                                data-none-selected-text="<?php echo _l('dropdown_non_selected_tex'); ?>">
                                            
                                                <option value="<?php echo e('1'); ?>" <?php if ((isset($visit_plan) && $visit_plan->visit_type == '1')) {
                                    echo 'selected';
                                } ?>>
                                <?php echo e("Follow Up"); ?>
                                </option>
                                  <option value="<?php echo e('2'); ?>" <?php if ((isset($visit_plan) && $visit_plan->visit_type == '2')) {
                                    echo 'selected';
                                } ?>>
                                <?php echo e("Negotiation"); ?>
                                </option>
                                  <option value="<?php echo e('3'); ?>" <?php if ((isset($visit_plan) && $visit_plan->visit_type == '3')) {
                                    echo 'selected';
                                } ?>>
                                <?php echo e("New"); ?>
                                </option>
                                <option value="<?php echo e('4'); ?>" <?php if ((isset($visit_plan) && $visit_plan->visit_type == '4')) {
                                    echo 'selected';
                                } ?>>
                                <?php echo e("Existing"); ?>
                                </option>
                                <option value="<?php echo e('5'); ?>" <?php if ((isset($visit_plan) && $visit_plan->visit_type == '5')) {
                                    echo 'selected';
                                } ?>>
                                <?php echo e("Order"); ?>
                                </option>
                                <option value="<?php echo e('6'); ?>" <?php if ((isset($visit_plan) && $visit_plan->visit_type == '6')) {
                                    echo 'selected';
                                } ?>>
                                <?php echo e("Complaint"); ?>
                                </option>
                                          
                                            </select>
                                        </div>
                                    </div>
                                </div>
                        </div>


                        <div class="row" id="follow_up_type_div">
                                <div class="col-md-12">
                                    <div class="form-group">
                                            <label for="previous_visit_plan_id"
                                            ><?php echo _l('Previous Visit Plan'); ?></label>
                                            <select id="previous_visit_plan_id" name="previous_visit_plan_id" data-live-search="true" data-width="100%"
                                                class="selectpicker"
                                                data-none-selected-text="<?php echo _l('dropdown_non_selected_tex'); ?>">
                                                <?php $selected = (isset($visit_plan) ? $visit_plan->previous_visit_plan_id : '');
                                                 ?>
                                                
                                                <option value=""><?php echo _l('Select Previous Visit Plan'); ?></option>
                                                 <?php 
                                                foreach ($previous_visit_plans as $key => $prev) {
                                                    $dateTime = new DateTime($prev['date']); 
                                                    ?>
                                                    <option value="<?php echo $prev['id'] ?>"
                                        <?php if ($selected == $prev['id']) {
                                            echo 'selected';
                                        } ?>
                                        ><?php echo 'Visit Plan No. '.$prev['visit_no'].'( Date: '.$dateTime->format('d.m.Y').' )' ?></option>
                                            <?php  }  ?>
                                            </select>
                                    </div>

                                        <!-- <?php $value = (isset($visit_plan) ? _d($visit_plan->previous_visit_date) : ''); ?>
                                        <?php echo render_date_input('prev_visit_date', 'Previous Visit Date', $value); ?> -->
                                </div>
                        </div>


                        <div class="row">
                            <div class="col-md-6">
                                <?php $value1 = isset($visit_plan) ? $visit_plan->time_from : '';
                                
                                ?>
                                <?php echo render_time_input('time_from', 'Time From', $value1); ?>
                            </div>
                            <div class="col-md-6">
                                <?php $value2 = isset($visit_plan) ? $visit_plan->time_to : ''; 
                                 
                                ?>
                                <?php echo render_time_input('time_to', 'Time To', $value2); ?>
                            </div>
                        </div>
                                <div class="row">
                                   
                                    <div class="col-md-6">
                                        <?php
                         $selected = [];
                         if (isset($visit_plan_members)) {
                             foreach ($visit_plan_members as $member) {
                                 array_push($selected, $member['staff_id']);
                             }
                         } else {
                             array_push($selected, get_staff_user_id());
                         }
                        echo render_select_with_input_group('members_visited[]', $staff, ['staffid', ['firstname', 'lastname']], 'Members Visited', $selected, '<div class="input-group-btn"><a href="#" class="btn btn-default" onclick="new_member();return false;"><i class="fa fa-plus"></i></a></div>',['multiple' => true, 'data-actions-box' => true],[], '', '',false);
                        // echo render_select('members_visited[]', $staff, ['staffid', ['firstname', 'lastname']], 'Members Visited', $selected, ['multiple' => true, 'data-actions-box' => true], [], '', '', false);
                        ?>
                                    </div>

                                    <div class="col-md-6">
                                    <label for="lead_id"
                                    ><?php echo _l('Enquiry'); ?></label>
                                    <select id="lead_id" name="lead_id" data-live-search="true" data-width="100%"
                                        class="selectpicker"
                                        data-none-selected-text="<?php echo _l('dropdown_non_selected_tex'); ?>">
                                        <?php $selected = (isset($visit_plan) ? $visit_plan->lead_id : '');
                                         ?>
                                    
                                         <?php 
                                        foreach ($leads as $key => $lead) { ?>
                                            <option value="<?php echo $lead['id'] ?>"
                                <?php if ($selected == $lead['id']) {
                                    echo 'selected';
                                } ?>
                                ><?php echo $lead['name'] ?></option>
                                    <?php  }  ?>
                                    </select>
                                    </div>
                                </div>
                          
                              
                        <div class="form-group">
                                <p class="bold"><?php echo _l('Meeting Minutes'); ?></p>
                                <?php echo render_textarea('meeting_minutes', '', (isset($visit_plan) ? $visit_plan->meeting_minutes : ''), ['rows' => 6, 'placeholder' => _l('Meeting Minutes'),'data-task-ae-editor' => true, !is_mobile() ? 'onclick' : 'onfocus' => (!isset($visit_plan) || isset($visit_plan) && $visit_plan->meeting_minutes == '' ? 'init_editor(\'.tinymce-task\', {height:200, auto_focus: true});' : '')] ,[], '', 'tinymce'); ?>
                              
                                
                        </div>

                            

                              
                                <hr class="hr-panel-separator" />
                            </div>
      
                    <div class="panel-footer text-right">
                        <button type="submit" data-form="#project_form" class="btn btn-primary" autocomplete="off"
                            data-loading-text="<?php echo _l('wait_text'); ?>">
                            <?php echo _l('submit'); ?>
                        </button>
                    </div>
                </div>
            </div>
            <?php echo form_close(); ?>
        </div>
    </div>
</div>
<?php $this->load->view('admin/visit_plans/members/member'); ?>
<?php init_tail(); ?>
<script>
<?php if (isset($project)) { ?>
var original_project_status = '<?php echo e($project->status); ?>';
<?php } ?>

$(function() {

    $(document).ready(function () {
        $('select[name="visit_type"]').trigger('change');
    });
    $contacts_select = $('#notify_contacts'),
        $contacts_wrapper = $('#notify_contacts_wrapper'),
        $customerSelect = $('#clientid'),
        $contact_notification_select = $('#contact_notification');

    init_ajax_search('contacts', $contacts_select, {
        rel_id: $contacts_select.val(),
        type: 'contacts',
        extra: {
            client_id: function() {
                return $customerSelect.val();
            }
        }
    });

    if ($customerSelect.val() == '') {
        $contacts_select.prop('disabled', true);
        $contacts_select.selectpicker('refresh');
    } else {
        $contacts_select.siblings().find('input[type="search"]').val(' ').trigger('keyup');
    }

    $customerSelect.on('changed.bs.select', function() {
        if ($customerSelect.selectpicker('val') == '') {
            $contacts_select.prop('disabled', true);
        } else {
            $contacts_select.siblings().find('input[type="search"]').val(' ').trigger('keyup');
            $contacts_select.prop('disabled', false);
        }
        deselect_ajax_search($contacts_select[0]);
        $contacts_select.find('option').remove();
        $contacts_select.selectpicker('refresh');
    });

    $contact_notification_select.on('changed.bs.select', function() {
        if ($contact_notification_select.selectpicker('val') == 2) {
            $contacts_select.siblings().find('input[type="search"]').val(' ').trigger('keyup');
            $contacts_wrapper.removeClass('hide');
        } else {
            $contacts_wrapper.addClass('hide');
            deselect_ajax_search($contacts_select[0]);
        }
    });

  
    $('select[name="visit_type"]').on('change', function () {
        var type = $(this).val();
       
        if(type == '1'){    // FOLLOW UP
            $('#follow_up_type_div').removeClass('hide');
            appValidateForm($('form'), {
            clientid: 'required',
            department_id: 'required',
            visit_date: 'required',
            visit_no: 'required',
            visit_type: 'required',
            // prev_visit_date: 'required',
            previous_visit_plan_id: 'required',
            time_from: 'required',
            time_to: 'required',
            billing_type: 'required',
        
            });
        }
        else{
            $('#follow_up_type_div').addClass('hide');
            appValidateForm($('form'), {
            clientid: 'required',
            department_id: 'required',
            visit_date: 'required',
            visit_no: 'required',
            visit_type: 'required',
            // prev_visit_date: 'required',
            // previous_visit_plan_id: 'required',
            time_from: 'required',
            time_to: 'required',
            billing_type: 'required',
        
            });
        }
    
    });
    $('select[name="billing_type"]').on('change', function() {
        var type = $(this).val();
        if (type == 1) {
            $('#project_cost').removeClass('hide');
            $('#project_rate_per_hour').addClass('hide');
        } else if (type == 2) {
            $('#project_cost').addClass('hide');
            $('#project_rate_per_hour').removeClass('hide');
        } else {
            $('#project_cost').addClass('hide');
            $('#project_rate_per_hour').addClass('hide');
        }
    });


    appValidateForm($('form'), {
        // name: 'required',
        clientid: 'required',
        department_id: 'required',
        visit_date: 'required',
        visit_no: 'required',
        visit_type: 'required',
        // prev_visit_date: 'required',
        previous_visit_plan_id: 'required',
        time_from: 'required',
        time_to: 'required',
        billing_type: 'required',
        // 'notify_contacts[]': {
        //     required: {
        //         depends: function() {
        //             return !$contacts_wrapper.hasClass('hide');
        //         }
        //     }
        // },
    });



// Add custom validation rule for 'members_visited[]'
$.validator.addMethod(
    'checkArrayValues',
    function(value, element) {
        var isValid = true;
        $('[name="members_visited[]"]').each(function() {
            if ($(this).val().trim() === '') {
                isValid = false;
                return false; // Break out of loop if an empty value is found
            }
        });
        return isValid;
    },
    'All selected members must have valid values.' // Error message
);

    $('select[name="status"]').on('change', function() {
        var status = $(this).val();
        var mark_all_tasks_completed = $('.mark_all_tasks_as_completed');
        var notify_project_members_status_change = $('.notify_project_members_status_change');
        mark_all_tasks_completed.removeClass('hide');
        if (typeof(original_project_status) != 'undefined') {
            if (original_project_status != status) {

                mark_all_tasks_completed.removeClass('hide');
                notify_project_members_status_change.removeClass('hide');

                if (status == 4 || status == 5 || status == 3) {
                    $('.recurring-tasks-notice').removeClass('hide');
                    var notice = "<?php echo _l('project_changing_status_recurring_tasks_notice'); ?>";
                    notice = notice.replace('{0}', $(this).find('option[value="' + status + '"]').text()
                        .trim());
                    $('.recurring-tasks-notice').html(notice);
                    $('.recurring-tasks-notice').append(
                        '<input type="hidden" name="cancel_recurring_tasks" value="true">');
                    mark_all_tasks_completed.find('input').prop('checked', true);
                } else {
                    $('.recurring-tasks-notice').html('').addClass('hide');
                    mark_all_tasks_completed.find('input').prop('checked', false);
                }
            } else {
                mark_all_tasks_completed.addClass('hide');
                mark_all_tasks_completed.find('input').prop('checked', false);
                notify_project_members_status_change.addClass('hide');
                $('.recurring-tasks-notice').html('').addClass('hide');
            }
        }

        if (status == 4) {
            $('.project_marked_as_finished').removeClass('hide');
        } else {
            $('.project_marked_as_finished').addClass('hide');
            $('.project_marked_as_finished').prop('checked', false);
        }
    });

    $('form').on('submit', function() {
        $('select[name="billing_type"]').prop('disabled', false);
        $('#available_features,#available_features option').prop('disabled', false);
        $('input[name="project_rate_per_hour"]').prop('disabled', false);
    });

    var progress_input = $('input[name="progress"]');
    var progress_from_tasks = $('#progress_from_tasks');
    var progress = progress_input.val();

    $('.project_progress_slider').slider({
        min: 0,
        max: 100,
        value: progress,
        disabled: progress_from_tasks.prop('checked'),
        slide: function(event, ui) {
            progress_input.val(ui.value);
            $('.label_progress').html(ui.value + '%');
        }
    });

    progress_from_tasks.on('change', function() {
        var _checked = $(this).prop('checked');
        $('.project_progress_slider').slider({
            disabled: _checked
        });
    });

    $('#project-settings-area input').on('change', function() {
        if ($(this).attr('id') == 'view_tasks' && $(this).prop('checked') == false) {
            $('#create_tasks').prop('checked', false).prop('disabled', true);
            $('#edit_tasks').prop('checked', false).prop('disabled', true);
            $('#view_task_comments').prop('checked', false).prop('disabled', true);
            $('#comment_on_tasks').prop('checked', false).prop('disabled', true);
            $('#view_task_attachments').prop('checked', false).prop('disabled', true);
            $('#view_task_checklist_items').prop('checked', false).prop('disabled', true);
            $('#upload_on_tasks').prop('checked', false).prop('disabled', true);
            $('#view_task_total_logged_time').prop('checked', false).prop('disabled', true);
        } else if ($(this).attr('id') == 'view_tasks' && $(this).prop('checked') == true) {
            $('#create_tasks').prop('disabled', false);
            $('#edit_tasks').prop('disabled', false);
            $('#view_task_comments').prop('disabled', false);
            $('#comment_on_tasks').prop('disabled', false);
            $('#view_task_attachments').prop('disabled', false);
            $('#view_task_checklist_items').prop('disabled', false);
            $('#upload_on_tasks').prop('disabled', false);
            $('#view_task_total_logged_time').prop('disabled', false);
        }
    });

    // Auto adjust customer permissions based on selected project visible tabs
    // Eq Project creator disable TASKS tab, then this function will auto turn off customer project option Allow customer to view tasks

    $('#available_features').on('change', function() {
        $("#available_features option").each(function() {
            if ($(this).data('linked-customer-option') && !$(this).is(':selected')) {
                var opts = $(this).data('linked-customer-option').split(',');
                for (var i = 0; i < opts.length; i++) {
                    var project_option = $('#' + opts[i]);
                    project_option.prop('checked', false);
                    if (opts[i] == 'view_tasks') {
                        project_option.trigger('change');
                    }
                }
            }
        });
    });
    $("#view_tasks").trigger('change');
    <?php if (!isset($project)) { ?>
    $('#available_features').trigger('change');
    <?php } ?>
});
</script>
</body>

</html>
