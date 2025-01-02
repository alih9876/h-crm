<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<?php init_head(); ?>
<div id="wrapper">
    <div class="content">
        <div class="row">
            <?php echo form_open($this->uri->uri_string(), ['id' => 'order_form']); ?>

            <div class="col-md-8 col-md-offset-2">
                <h4 class="tw-mt-0 tw-font-semibold tw-text-lg tw-text-neutral-700">
                    <?php echo e($title); ?>
                </h4>
                <div class="panel_s">
                    <div class="panel-body">
                        <div class="horizontal-scrollable-tabs panel-full-width-tabs">
                            <div class="scroller arrow-left"><i class="fa fa-angle-left"></i></div>
                            <div class="scroller arrow-right"><i class="fa fa-angle-right"></i></div>
                        
                        </div>
                        <div class="tab-content tw-mt-3">
                            <div role="tabpanel" class="tab-pane active" id="tab_project">
                     
                        <div class="row">
                            <div class="col-md-6">
                                <?php
                                 $selected = (isset($order) ? $order->product_id : '');
                                // echo render_select('product_id', $products, ['id', ['name']], 'Product', $selected, ['data-actions-box' => true], [], '', '', false);
                                echo render_select('product_id', $products, ['id', ['name']], 'Product', $selected, ['data-actions-box' => true], [], '', '', true);
                                ?>
                            </div>

                            <div class="col-md-6">
                                <label for="department_id"
                                    ><?php echo _l('Sector'); ?></label>
                                    <select id="department_id" name="department_id" data-live-search="true" data-width="100%"
                                        class="selectpicker"
                                        data-none-selected-text="<?php echo _l('dropdown_non_selected_tex'); ?>">
                                        <?php $selected = (isset($order) ? $order->sector_id : '');
                                         ?>
                                         <option value=""><?php echo _l('----Select Sector----'); ?></option>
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
                        <div class="row">
                        <div class="col-md-12">
                                <div class="f_client_id">
                                    <div class="form-group select-placeholder">
                                                <label for="clientid"
                                                    class="control-label"><?php echo _l('estimate_select_customer'); ?></label>
                                                <select id="clientid" name="clientid" data-live-search="true" data-width="100%" class="ajax-search<?php if (isset($order) && empty($order->client_id)) {
                                        echo ' customer-removed';
                                    } ?>" data-none-selected-text="<?php echo _l('dropdown_non_selected_tex'); ?>">
                                                    <?php $selected = (isset($order) ? $order->client_id : '');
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
                                </div>
                                <!-- <?php
                                 $selected = (isset($order) ? $order->client_id : '');
                                echo render_select('client_id', $clients, ['userid', ['firstname','lastname']], 'Customer', $selected, ['data-actions-box' => true], [], '', '', false);
                                ?> -->
                            </div>
                        </div>
                       
                      

                        <div class="row">
                            <div class="col-md-12">

                                <div class="form-group select-placeholder projects-wrapper
                                <?php if ((!isset($order)) || (isset($order) && !customer_has_projects($order->client_id))) 
                                    {
                                     echo (isset($customer_id) && (!isset($project_id) || !$project_id)) ? ' hide' : '';
                                    } 
                                ?>"
                                    >
                                    <label for="project_id"><?php echo _l('project'); ?></label>
                                    <div id="project_ajax_search_wrapper">
                                            <select name="project_id" id="project_id" class="projects ajax-search" data-live-search="true"
                                                        data-width="100%" data-none-selected-text="<?php echo _l('dropdown_non_selected_tex'); ?>">
                                                        <?php
                                             if (!isset($project_id)) {
                                                 $project_id = '';
                                             }
                                              if (isset($order) && $order->project_id) {
                                                  $project_id = $order->project_id;
                                              }
                                              if ($project_id) {
                                                  echo '<option value="' . $project_id . '" selected>' . e(get_project_name_by_id($project_id)) . '</option>';
                                              }
                                            ?>
                                            </select>
                                    </div>
                                </div>

                                <!-- <?php
                                    $selected = (isset($order) ? $order->project_id : '');
                                    echo render_select('project_id', $projects, ['id', ['name']], 'Project', $selected, ['data-actions-box' => true], [], '', '', false);
                                ?> -->
                            </div>           
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group select-placeholder">
                                    <label for="from_staff_id" class="control-label">
                                        <?php echo _l('From'); ?>
                                    </label>
                                    <select name="from_staff_id" id="from_staff_id" class="form-control selectpicker"
                                        data-live-search="true"
                                        data-none-selected-text="<?php echo _l('dropdown_non_selected_tex'); ?>"
                                        data-width="100%">
                                        <option value=""><?php echo _l('Nothing selected'); ?></option>
                                        <?php foreach ($staff as $member) { ?>
                                        <option value="<?php echo e($member['staffid']); ?>" 
                                        <?php 
                                            if ($member['staffid'] == get_staff_user_id()) {
                                                echo 'selected';
                                            }
                                            else if($member['staffid'] == (isset($order) ? $order->from_staff_id : null)){
                                                echo 'selected';
                                            } 
                                            ?>>
                                            <?php echo e($member['firstname'] . ' ' . $member['lastname']); ?>
                                        </option>
                                        <?php } ?>
                                    </select>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group select-placeholder">
                                    <label for="to_staff_id" class="control-label">
                                        <?php echo _l('To'); ?>
                                    </label>
                                    <select name="to_staff_id" id="to_staff_id" class="form-control selectpicker"
                                        data-live-search="true"
                                        data-none-selected-text="<?php echo _l('dropdown_non_selected_tex'); ?>"
                                        data-width="100%">
                                        <option value=""><?php echo _l('Nothing selected'); ?></option>
                                        <?php foreach ($staff as $member) { ?>
                                        <option value="<?php echo e($member['staffid']); ?>" 
                                        <?php if ($member['staffid'] == (isset($order) ? $order->to_staff_id : null)) {
                                                echo 'selected';
                                                } ?>>
                                            <?php echo e($member['firstname'] . ' ' . $member['lastname']); ?>
                                        </option>
                                        <?php } ?>
                                    </select>
                                </div>
                            </div>
                        </div>


                        <div class="row">
                            <div class="col-md-6">
                                <?php $value = (isset($order) ? _d($order->delivery_date) : ''); ?>
                                <?php echo render_date_input('delivery_date', 'Delivery Date', $value); ?>
                            </div>

                            <div class="col-md-6">
                        
                                    <div class="form-group">
                                                    <label for="status"><?php echo _l('Status'); ?></label>
                                                 
                                                    <select name="status" id="status" class="selectpicker" data-live-search="true" data-width="100%"
                                                        data-none-selected-text="<?php echo _l('dropdown_non_selected_tex'); ?>">

                                        <option value="<?php echo e(0); ?>" <?php if ((isset($order) && $order->status == 0)) {
                                            echo 'selected';
                                        } ?>>
                                        <?php echo e("Pending"); ?>
                                        </option>
                                        <option value="<?php echo e(1); ?>" <?php if ((isset($order) && $order->status == 1)) {
                                            echo 'selected';
                                        } ?>>
                                        <?php echo e("Delivered"); ?>
                                        </option>
                                        <option value="<?php echo e(2); ?>" <?php if ((isset($order) && $order->status == 2)) {
                                            echo 'selected';
                                        } ?>>
                                        <?php echo e("Expired"); ?>
                                        </option>
                                        <option value="<?php echo e(3); ?>" <?php if ((isset($order) && $order->status == 3)) {
                                            echo 'selected';
                                        } ?>>
                                        <?php echo e("Declined"); ?>
                                        </option>
                                        <option value="<?php echo e(4); ?>" <?php if ((isset($order) && $order->status == 4)) {
                                            echo 'selected';
                                        } ?>>
                                        <?php echo e("Accepted"); ?>
                                        </option>

                                                    </select>
                                                </div>




                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                <p class="bold"><?php echo _l('Terms of payment'); ?></p>
                                <?php echo render_textarea('terms_of_payment', '', (isset($order) ? $order->terms_of_payment : ''), ['rows' => 6, 'placeholder' => _l('Terms of payment'),'data-task-ae-editor' => true, !is_mobile() ? 'onclick' : 'onfocus' => (!isset($order) || isset($order) && $order->terms_of_payment == '' ? 'init_editor(\'.tinymce-task\', {height:200, auto_focus: true});' : '')] ,[], '', 'tinymce'); ?>
                              
                                
                                </div>
                            </div>
                        </div>


                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                <p class="bold"><?php echo _l('Remarks'); ?></p>
                                <?php echo render_textarea('remarks', '', (isset($order) ? $order->remarks : ''), ['rows' => 6, 'placeholder' => _l('Remarks'),'data-task-ae-editor' => true, !is_mobile() ? 'onclick' : 'onfocus' => (!isset($order) || isset($order) && $order->remarks == '' ? 'init_editor(\'.tinymce-task\', {height:200, auto_focus: true});' : '')] ,[], '', 'tinymce'); ?>
                              
                                
                                </div>
                            </div>
                        </div>


                        
                        <div  class="row">
                            <div class="col-md-6">
                                <?php
                                 $selected = (isset($order) ? $order->lead_id : '');
                                echo render_select('lead_id', $leads, ['id', ['name']], 'Enquiry', $selected, ['data-actions-box' => true], [], '', '', true);
                                ?>
                            </div>

                            <div class="col-md-6">
                                <?php
                                 $selected = (isset($order) ? $order->proposal_id : '');
                                echo render_select('proposal_id', $proposals, ['id', ['subject']], 'Proposal', $selected, ['data-actions-box' => true], [], '', '', true);
                                ?>
                            </div>
                        </div>
                           
                              
                    
                  
                                      
                                <hr class="hr-panel-separator" />
                            </div>
      
                    <div class="panel-footer text-right">
                        <button type="submit" data-form="#sale_review_meeting_form" class="btn btn-primary" autocomplete="off"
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
        product_id: 'required',
        department_id: 'required',
        clientid: 'required',
        project_id: 'required',
        from_staff_id: 'required',
        to_staff_id: 'required',
        delivery_date: 'required',
        status: 'required',
        terms_of_payment: 'required',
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
