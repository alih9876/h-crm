<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<?php init_head(); ?>
<div id="wrapper">
    <div class="content">
        <div class="row">
            <?php echo form_open($this->uri->uri_string(), ['id' => 'sale_review_meeting_form']); ?>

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
                                <div class="col-md-12">
                                <p class="bold"><?php echo _l('Action'); ?></p>
                                <?php echo render_textarea('action', '', (isset($sale_review_meeting) ? $sale_review_meeting->action : ''), ['rows' => 6, 'placeholder' => _l('Action'),'data-task-ae-editor' => true, !is_mobile() ? 'onclick' : 'onfocus' => (!isset($sale_review_meeting) || isset($sale_review_meeting) && $sale_review_meeting->action == '' ? 'init_editor(\'.tinymce-task\', {height:200, auto_focus: true});' : '')] ,[], '', 'tinymce'); ?>
                                        <!-- <?php echo render_input('action', 'Action', isset($sale_review_meeting) ? $sale_review_meeting->action : '', 'text'); ?> -->
                                </div>
                        </div>

                    <!-- <div class="row">
                            <div class="col-md-6">
                                <?php
                                 $selected = (isset($sale_review_meeting) ? $sale_review_meeting->staff_id : '');
                                 echo render_select_with_input_group('staff_id', $staff, ['staffid', ['firstname', 'lastname']], 'Meeting Attendees', $selected, '<div class="input-group-btn"><a href="#" class="btn btn-default" onclick="new_officer();return false;"><i class="fa fa-plus"></i></a></div>',['data-actions-box' => true],[], '', '',false);
                                // echo render_select('staff_id', $staff, ['staffid', ['firstname', 'lastname']], 'Officer Concerned', $selected, ['data-actions-box' => true], [], '', '', false);
                                ?>
                            </div>

                            <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="attendee_status"><?php echo _l('Attendees Status'); ?></label>
                                            <div class="clearfix"></div>
                                            <select name="attendee_status" id="attendee_status" class="selectpicker" data-live-search="true" data-width="100%"
                                                data-none-selected-text="<?php echo _l('dropdown_non_selected_tex'); ?>">
                                            
                                                <option value="<?php echo e('Present'); ?>">
                                <?php echo e("Present"); ?>
                                </option>
                                  <option value="<?php echo e('Absent'); ?>">
                                <?php echo e("Absent"); ?>
                                </option>
                                  <option value="<?php echo e('Leave'); ?>">
                                <?php echo e("Leave"); ?>
                                </option>
                                <option value="<?php echo e('Official Duty'); ?>">
                                <?php echo e("Official Duty"); ?>
                                </option>
                          
                                          
                                            </select>
                                        </div>
                                    </div>
                                </div>
                            </div>


                          
                    </div> -->
                       

                    <div class="row">
    <div class="col-md-12">
        <div class="attendees-wrapper">
            <div class="attendees-list">
            <?php if (isset($attendees) && !empty($attendees)): ?>
                    <!-- Populate rows dynamically for edit -->
                    <?php foreach ($attendees as $key => $attendee): ?>
                        <div class="attendee-row" data-row="<?php echo $key; ?>">
                            <div class="row">
                                <div class="col-md-5">
                                    <div class="form-group">
                                        <?php
                                        $selected_staff = $attendee['staff_id'];
                                        echo render_select(
                                            'staff_id[]', // Name of the field
                                            $staff,       // Staff list options
                                            ['staffid', ['firstname', 'lastname']], // Field keys for value and display text
                                            'Meeting Attendees', // Label
                                            $selected_staff, // Selected value
                                            ['data-actions-box' => true], // Extra attributes
                                            [], // Extra class or custom options
                                            '', '', false
                                        );
                                        ?>
                                    </div>
                                </div>
                                <div class="col-md-5">
                                    <div class="form-group">
                                        <label for="attendee_status"><?php echo _l('Attendees Status'); ?></label>
                                        <select name="attendee_status[]" class="selectpicker" data-live-search="true" data-width="100%">
                                            <option value="Present" <?php echo $attendee['status'] == 'Present' ? 'selected' : ''; ?>>Present</option>
                                            <option value="Absent" <?php echo $attendee['status'] == 'Absent' ? 'selected' : ''; ?>>Absent</option>
                                            <option value="Leave" <?php echo $attendee['status'] == 'Leave' ? 'selected' : ''; ?>>Leave</option>
                                            <option value="Official Duty" <?php echo $attendee['status'] == 'Official Duty' ? 'selected' : ''; ?>>Official Duty</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="form-group">
                                        <label class="control-label">&nbsp;</label><br/>
                                        <button type="button" class="btn btn-danger remove-attendee">
                                            <i class="fa fa-trash"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
                <!-- Template row that will be cloned -->
                <div class="attendee-row" data-row="0">
                    <div class="row">
                        <div class="col-md-5">
                            <div class="form-group">
                                <?php
                                $selected = (isset($sale_review_meeting) ? $sale_review_meeting->staff_id : '');
                                echo render_select('staff_id[]', $staff, ['staffid', ['firstname', 'lastname']], 'Meeting Attendees', $selected, ['data-actions-box' => true], [], '', '', false);
                                ?>
                            </div>
                        </div>
                        <div class="col-md-5">
                            <div class="form-group">
                                <label for="attendee_status"><?php echo _l('Attendees Status'); ?></label>
                                <select name="attendee_status[]" class="selectpicker" data-live-search="true" data-width="100%">
                                    <option value="Present"><?php echo e("Present"); ?></option>
                                    <option value="Absent"><?php echo e("Absent"); ?></option>
                                    <option value="Leave"><?php echo e("Leave"); ?></option>
                                    <option value="Official Duty"><?php echo e("Official Duty"); ?></option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="form-group">
                                <label class="control-label">&nbsp;</label><br/>
                                <button type="button" class="btn btn-success add-attendee">
                                    <i class="fa fa-plus"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

                      
                        <div class="row">
                            <div class="col-md-12">
                                        <?php $value = (isset($sale_review_meeting) ? _d($sale_review_meeting->date) : _d(date('Y-m-d'))); ?>
                                        <?php echo render_date_input('date', 'Date', $value); ?>
                            </div>    
                        </div>

                        <?php if ((isset($sale_review_meeting))){ ?>
                            <div class="row">
                                <div class="col-md-12">
                                <div class="form-group">
                                    
                                                        <label for="completion_status"><?php echo _l('Completion Status'); ?></label>
                                                        <div class="clearfix"></div>
                                    <select name="completion_status" id="completion_status" class="selectpicker" data-live-search="true" data-width="100%"
                                                data-none-selected-text="<?php echo _l('dropdown_non_selected_tex'); ?>">
                                  
                                                
                                <option value="<?php echo e('Open'); ?>" <?php if ((isset($sale_review_meeting) && $sale_review_meeting->completion_status == 'Open')) {
                                    echo 'selected';
                                } ?>>
                                <?php echo e("Open"); ?>
                                </option>

                                <option value="<?php echo e('Closed'); ?>" <?php if ((isset($sale_review_meeting) && $sale_review_meeting->completion_status == 'Closed')) {
                                    echo 'selected';
                                } ?>>
                                <?php echo e("Closed"); ?>
                                </option>
                                

                                <option value="<?php echo e('Overdue'); ?>" <?php if ((isset($sale_review_meeting) && $sale_review_meeting->completion_status == 'Overdue')) {
                                    echo 'selected';
                                } ?>>
                                <?php echo e("Overdue"); ?>
                                </option>

                             

                                          
                                    </select>
                                </div>
                                </div>             
                            </div>
                        <?php } ?>


                        
                           
                    <?php if ((isset($sale_review_meeting))){ ?>    
                        <div class="row">
                                <div class="col-md-6">
                                        <?php $value = (isset($sale_review_meeting) ? _d($sale_review_meeting->deadline) : null); ?>
                                        <?php echo render_date_input('deadline', 'Deadline', $value); ?>
                                </div>

                                <div class="col-md-6">
                                        <?php $value = (isset($sale_review_meeting) ? _d($sale_review_meeting->rev_deadline) : null); ?>
                                        <?php echo render_date_input('rev_deadline', 'Revision Deadline', $value); ?>
                                </div>
                        </div>
                    <?php } ?>

                    

                                      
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
<?php $this->load->view('admin/sale_review_meetings/members/member'); ?>
<?php init_tail(); ?>
<script>
<?php if (isset($project)) { ?>
var original_project_status = '<?php echo e($project->status); ?>';
<?php } ?>

$(function() {

    $(document).ready(function() {
    // Initialize the first row's selectpicker
    $('.selectpicker').selectpicker();

    // Handle adding new attendee row
    // $(document).on('click', '.add-attendee', function() {
    //     var attendeesList = $('.attendees-list');
    //     var newRow = $('.attendee-row').first().clone(); // Changed to false to prevent copying data
    //     var rowCount = $('.attendee-row').length;


    //     newRow.find('select').val('');
    //     newRow.attr('data-row', rowCount);
    //     newRow.attr('data-row', rowCount);
    //     // Reinitialize selectpicker for the cloned row
    //  newRow.find('.selectpicker').selectpicker('destroy').selectpicker();
    //  var btnGroup = newRow.find('.form-group:last');
    //     btnGroup.prepend(`
    //         <button type="button" class="btn btn-danger remove-attendee mr-2">
    //             <i class="fa fa-minus"></i>
    //         </button>
    //     `);

    //   // Append the new row
    //   attendeesList.append(newRow);
    //     // Reset the clone's select elements
    //     // newRow.find('select').each(function() {
    //     //     $(this).val('');
    //     //     $(this).find('option:selected').removeAttr('selected');
    //     // });

    //     // Clear any previously selected values in the bootstrap-select
    //     // newRow.find('.bootstrap-select').each(function() {
    //     //     $(this).remove();
    //     // });

    //     // newRow.attr('data-row', rowCount);

    //     // Add remove button for new rows
    //     // var btnGroup = newRow.find('.form-group:last');
    //     // btnGroup.prepend(`
    //     //     <button type="button" class="btn btn-danger remove-attendee mr-2">
    //     //         <i class="fa fa-minus"></i>
    //     //     </button>
    //     // `);

    //     // Reinitialize selectpicker for the new row
    //     // newRow.find('select').selectpicker();

    //     // Append the new row
    //     // attendeesList.append(newRow);
    // });
    $(document).on('click', '.add-attendee', function() {
        var newGroup = $('<div class="attendee-group"></div>');
        var newRow = `
            <div class="row attendee-row">
                <div class="col-md-5">
                    <?php
                    echo render_select('staff_id[]', $staff, ['staffid', ['firstname', 'lastname']], 'Meeting Attendees', '');
                    ?>
                </div>
                <div class="col-md-5">
                    <div class="form-group">
                        <label><?php echo _l('Attendees Status'); ?></label>
                        <select name="attendee_status[]" class="form-control selectpicker" data-live-search="true">
                            <option value="Present"><?php echo _l('Present'); ?></option>
                            <option value="Absent"><?php echo _l('Absent'); ?></option>
                            <option value="Leave"><?php echo _l('Leave'); ?></option>
                            <option value="Official Duty"><?php echo _l('Official Duty'); ?></option>
                        </select>
                    </div>
                </div>
                <div class="col-md-2">
                    <div class="form-group">
                        <label>&nbsp;</label><br>
                        <button type="button" class="btn btn-danger remove-attendee me-2">
                            <i class="fa fa-minus"></i>
                        </button>
                        <button type="button" class="btn btn-success add-attendee">
                            <i class="fa fa-plus"></i>
                        </button>
                    </div>
                </div>
            </div>
        `;
        
        newGroup.html(newRow);
        $('.attendees-list').append(newGroup);
        
        // Initialize selectpicker for new row
        newGroup.find('.selectpicker').selectpicker();
    });

    // Handle removing attendee row
    $(document).on('click', '.remove-attendee', function() {
        var totalRows = $('.attendee-row').length;
        if(totalRows > 1) { // Only allow remove if there's more than one row
            $(this).closest('.attendee-row').remove();
        }
    });

    // Form validation
    var form = $('form');
    var originalValidateFunction = form.validate().settings.submitHandler;

    form.validate({
        submitHandler: function(form) {
            var isValid = true;
            
            // Validate each attendee row
            $('.attendee-row').each(function() {
                var staffId = $(this).find('select[name="staff_id[]"]').val();
                var status = $(this).find('select[name="attendee_status[]"]').val();

                if (!staffId || !status) {
                    alert('Please fill in both Meeting Attendee and Status for all rows');
                    isValid = false;
                    return false;
                }
            });

            if (isValid && typeof originalValidateFunction === 'function') {
                originalValidateFunction.call(this, form);
            }
        }
    });
});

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
        action: 'required',
        date: 'required',
        staff_id: 'required',
        // completion_status: 'required',
  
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
