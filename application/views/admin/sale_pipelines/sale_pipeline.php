<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<?php init_head(); ?>
<div id="wrapper">
    <div class="content">
        <div class="row">
            <?php echo form_open($this->uri->uri_string(), ['id' => 'sale_pipeline_form']); ?>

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
                            
                   
                        <div>
                                <div class="col-md-12">
                                    <label for="segment"
                                            ><?php echo _l('Segment'); ?></label>
                                    <select id="segment" name="segment" data-live-search="true" data-width="100%"
                                                class="selectpicker"
                                                data-none-selected-text="<?php echo _l('dropdown_non_selected_tex'); ?>">
                                                <?php $selected = (isset($sale_pipeline) ? $sale_pipeline->segment : ''); ?>
                                                <option value=""><?php echo _l('Select Segment'); ?></option>
                                    <option value="<?php echo e('Commercial'); ?>" <?php if ($selected == 'Commercial') {
                                           echo 'selected';
                                           } ?>>
                                    <?php echo e("Commercial"); ?>
                                    </option>



                                    <option value="<?php echo e('Govt'); ?>" <?php if ($selected == 'Govt') {
                                           echo 'selected';
                                           } ?>>
                                    <?php echo e("Govt"); ?>
                                    </option>




                                    <option value="<?php echo e('Defense'); ?>" <?php if ($selected == 'Defense') {
                                           echo 'selected';
                                           } ?>>
                                    <?php echo e("Defense"); ?>
                                    </option>



                                    </select>
                                </div>

                        </div>


                        <div>
                                <div class="col-md-12">
                                <br>
                                    <label for="department_id"
                                            ><?php echo _l('Sector'); ?></label>
                                    <select id="department_id" name="department_id" data-live-search="true" data-width="100%"
                                                class="selectpicker"
                                                data-none-selected-text="<?php echo _l('dropdown_non_selected_tex'); ?>">
                                                <?php $selected = (isset($sale_pipeline) ? $sale_pipeline->sector_id : '');
                                                ?>
                                                <option value=""><?php echo _l('Select Sector'); ?></option>
                                                 <?php
                                                 foreach ($departments as $key => $dept) { ?>
                                                        <option value="<?php echo $dept['departmentid'] ?>"
                                            <?php if ($selected == $dept['departmentid']) {
                                                echo 'selected';
                                                } ?>
                                            ><?php echo $dept['name'] ?></option>
                                            <?php } ?>
                                    </select>
                                </div>

                        </div>


                    <div>
                        <div class="col-md-12">
                            <br>
                                    <label for="clientid"
                                                class="control-label"><?php echo _l('Customer'); ?></label>
                                            <select id="clientid" name="clientid" data-live-search="true" data-width="100%"
                                                class="ajax-search"
                                                data-none-selected-text="<?php echo _l('dropdown_non_selected_tex'); ?>">
                                                <?php $selected = (isset($sale_pipeline) ? $sale_pipeline->customer_id : '');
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




                    <div>
                        <div class="col-md-12">
                            <br>
                                    <label for="product_id"
                                    ><?php echo _l('Product'); ?></label>
                                    <select id="product_id" name="product_id" data-live-search="true" data-width="100%"
                                                class="selectpicker"
                                                data-none-selected-text="<?php echo _l('dropdown_non_selected_tex'); ?>">
                                                <?php $selected = (isset($sale_pipeline) ? $sale_pipeline->product_id : '');
                                                ?>
                                                <option value=""><?php echo _l('Select Product'); ?></option>
                                                 <?php
                                                 foreach ($products as $key => $prod) { ?>
                                                        <option value="<?php echo $prod['id'] ?>"
                                            <?php if ($selected == $prod['id']) {
                                                echo 'selected';
                                                } ?>
                                            ><?php echo $prod['name'] ?></option>
                                            <?php } ?>
                                    </select>
                        </div>
                    </div>



                    <div>
                        <div class="col-md-12">
                            <br>
                                <?php $value = (isset($sale_pipeline) ? $sale_pipeline->quantity : ''); ?>
                                <?php echo render_input('quantity', 'Quantity (Nos.)', $value); ?>
                        </div>
                    </div>




                    <div>
                        <div class="col-md-12">
                            
                                <?php $value = (isset($sale_pipeline) ? $sale_pipeline->amount : ''); ?>
                                <?php echo render_input('amount', 'Amount Opp_Size (Mil)', $value,'number'); ?>
                        </div>
                    </div>



                    <div>
                        <div class="col-md-12">
                            
                            <?php $value = (isset($sale_pipeline) ? _d($sale_pipeline->plan_start_date) : _d(date('Y-m-d'))); ?>
                            <?php echo render_date_input('plan_start_date', 'Plan Start Date', $value); ?>
                        </div>
                    </div>

                    <div>
                        <div class="col-md-12">
                         

                                    <label for="quarter_id"
                                    ><?php echo _l('Expected Realization'); ?></label>
                                    <select required id="quarter_id" name="quarter_id" data-live-search="true" data-width="100%"
                                                class="selectpicker"
                                                data-none-selected-text="<?php echo _l('dropdown_non_selected_tex'); ?>">
                                                <?php $selected = (isset($sale_pipeline) ? $sale_pipeline->quarter_id : '');
                                                ?>

                                                <option value=""><?php echo _l('Select Quarter'); ?></option>
                                                 <?php
                                                 foreach ($quarters as $key => $quat) { ?>
                                                        <option value="<?php echo $quat['id'] ?>"
                                            <?php if ($selected == $quat['id']) {
                                                echo 'selected';
                                                } ?>
                                            ><?php echo $quat['quarter'] ?></option>
                                            <?php } ?>
                                    </select>
                        </div>
                    </div>

                    

                    <div>
                        <div class="col-md-12">
                                    <br>
                                    <?php
                                        if (isset($sale_pipeline) && isset($sale_pipeline->probability)) {
                                            $value = $sale_pipeline->probability;
                                        } else {
                                            $value = 0;
                                        }
                                    ?>
                                   


                                    <label for=""><?php echo _l('Probability (Chance of Success)'); ?> <span
                                    id="label_probability"  class="label_probability"><?php echo e($value); ?>%</span></label>
                                    <?php echo form_hidden('probability', $value); ?>
                                    <div id="probability_slider"  class="probability_slider project_progress_slider_horizontal mbot15"></div>
                        </div>
                    </div>




                    <div>
                        <div class="col-md-12">
                            
                                <?php
                                 $selected = (isset($sale_pipeline) ? $sale_pipeline->staff_id : '');
                                 echo render_select_with_input_group('staff_id', $staff, ['staffid', ['firstname', 'lastname']], 'Sales Personnel', $selected, '<div class="input-group-btn"><a href="#" class="btn btn-default" onclick="new_sale_person();return false;"><i class="fa fa-plus"></i></a></div>',['data-actions-box' => true],[], '', '',false);
                               
                                ?>
                        </div>
                    </div>




                    <div>
                        <div class="col-md-12">
                            
                            <p class="bold"><?php echo _l('Remarks'); ?></p>
                            <?php echo render_textarea('remarks', '', (isset($sale_pipeline) ? $sale_pipeline->remarks : ''), ['rows' => 6, 'placeholder' => _l('Remarks'),'data-task-ae-editor' => true, !is_mobile() ? 'onclick' : 'onfocus' => (!isset($sale_pipeline) || isset($sale_pipeline) && $sale_pipeline->remarks == '' ? 'init_editor(\'.tinymce-task\', {height:200, auto_focus: true});' : '')] ,[], '', 'tinymce'); ?>
                        </div>
                    </div>



                    <div>
                        <div class="col-md-12">
                                    <br>
                                    <?php
                                        if (isset($sale_pipeline) && isset($sale_pipeline->enquiry_status)) {
                                            $value = $sale_pipeline->enquiry_status;
                                        } else {
                                            $value = 0;
                                        }
                                    ?>
                                      <!-- <label for=""><?php echo _l('Enquiry Status'); ?> <span
                                           id="label_progress_enquiry" class="label_progress_enquiry"><?php echo e($value); ?>%</span></label>
                                    <?php echo form_hidden('enquiry_status', $value); ?>
                                    <div id="enquiry_status_slider" class="enquiry_status_slider project_progress_slider_horizontal mbot15"></div>
                                     -->
                                    <label for=""><?php echo _l('Enquiry Status'); ?> <span
                                           id="label_progress_enquiry" class="label_progress_enquiry"><?php echo e($value); ?></span></label>
                                    <?php echo form_hidden('enquiry_status', $value); ?>
                                    <div id="enquiry_status_slider" class="enquiry_status_slider project_progress_slider_horizontal mbot15"></div>
                        </div>
                    </div>




                    <div>
                        <div class="col-md-12">
                            
                                <?php $value = (isset($sale_pipeline) ? $sale_pipeline->budget_target : ''); ?>
                                <?php echo render_input('budget_target', 'Budget Target', $value,'number'); ?>
                        </div>
                    </div>




                    <div>
                        <div class="col-md-12">
                            
                                <?php $value = (isset($sale_pipeline) ? $sale_pipeline->achieved : ''); ?>
                                <?php echo render_input('achieved', 'Achieved', $value,'number'); ?>
                        </div>
                    </div>




                              
                </div>
                </div>
                </div>
      
                    <div class="panel-footer text-right">
                        <button type="submit" data-form="#sale_pipeline_form" class="btn btn-primary" autocomplete="off"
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
<?php $this->load->view('admin/sale_pipelines/members/member'); ?>
<?php init_tail(); ?>
<script>
<?php if (isset($project)) { ?>
var original_project_status = '<?php echo e($project->status); ?>';
<?php } ?>

$(function() {

    
   


    var progress_input2 = $('input[name="probability"]');
    var progress2 = progress_input2.val();

    $('.probability_slider').slider({
        min: 0,
        max: 100,
        value: progress2,
        slide: function(event, ui) {
        
            $('input[name="probability"]').val(ui.value);
            $('.label_probability').html(ui.value + '%');
        }
    });



    var progress_input = $('input[name="enquiry_status"]');
    var progress = progress_input.val();

    $('.enquiry_status_slider').slider({
        min: 0,
        max: 100,
        value: progress,
        step: 10,     // Increment by 10
        slide: function(event, ui) {
          
            $('input[name="enquiry_status"]').val(ui.value);
            $('.label_progress_enquiry').html(ui.value);
        }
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

  


    appValidateForm($('form'), {
        segment: 'required',
        department_id: 'required',
        clientid: 'required',
        plan_start_date: 'required',
        quarter_id: 'required',
        staff_id: 'required',
        budget_target: 'required',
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
