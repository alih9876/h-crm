<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<?php init_head(); ?>
<div id="wrapper">
    <div class="content">
        <div class="row">
            <?php echo form_open($this->uri->uri_string(), ['id' => 'challenge_form']); ?>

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
                                    <div class="form-group select-placeholder">
                                            <label for="clientid"
                                                class="control-label"><?php echo _l('Customer'); ?></label>
                                            <select id="clientid" name="clientid" data-live-search="true" data-width="100%"
                                                class="ajax-search"
                                                data-none-selected-text="<?php echo _l('dropdown_non_selected_tex'); ?>">
                                                <?php $selected = (isset($challenge) ? $challenge->customer_id : '');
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

                        </div>


                        <div>
                                <div class="col-md-12">
                                <?php echo render_select_with_input_group('product_id', $products, ['id', 'name'], 'Product', (isset($challenge) ? $challenge->product_id : ''), '<div class="input-group-btn"><a href="#" class="btn btn-default" onclick="new_product();return false;"><i class="fa fa-plus"></i></a></div>'); ?>
                                </div>

                        </div>


                    <div>
                        <div class="col-md-12">
                        <label for="department_id"
                                        ><?php echo _l('Sector'); ?></label>
                                        <select id="department_id" name="department_id" data-live-search="true" data-width="100%"
                                            class="selectpicker"
                                            data-none-selected-text="<?php echo _l('dropdown_non_selected_tex'); ?>">
                                            <?php $selected = (isset($challenge) ? $challenge->sector_id : '');
                                             ?>

                                                <option value=""><?php echo _l('Select Sector'); ?></option>
                                             <?php      
                                            foreach ($sectors as $key => $sec) { ?>
                                                <option value="<?php echo $sec['departmentid'] ?>"
                                    <?php if ($selected == $sec['departmentid']) {
                                        echo 'selected';
                                    } ?>
                                    ><?php echo $sec['name'] ?></option>
                                        <?php  }  ?>
                                        </select>
                        </div>
                    </div>


                    <div>
                        <div class="col-md-12">
                                    <br>
                                    <label for="ch_type"
                                        ><?php echo _l('Challenge Type'); ?></label>
                                        <select id="ch_type" name="ch_type" data-live-search="true" data-width="100%"
                                            class="selectpicker"
                                            data-none-selected-text="<?php echo _l('dropdown_non_selected_tex'); ?>">
                                            <?php $selected = (isset($challenge) ? $challenge->type : '');
                                             ?>

                                                <option value=""><?php echo _l('Select Type'); ?></option>
                                        
                                    <option value="<?php echo e(1) ?>"
                                    <?php if ($selected == 1) {
                                        echo 'selected';
                                    } ?>
                                    ><?php echo _l('Exorbitant Costing vs Market') ?>
                                    </option>

                                     <option value="<?php echo e(2) ?>"
                                    <?php if ($selected == 2) {
                                        echo 'selected';
                                    } ?>
                                    ><?php echo _l('Delayed Response') ?>
                                    </option>


                                    <option value="<?php echo e(3) ?>"
                                    <?php if ($selected == 3) {
                                        echo 'selected';
                                    } ?>
                                    ><?php echo _l('Design Incapability/ Lack of Support') ?>
                                    </option>


                                     
                                        </select>
                        </div>
                    </div>


                <div id="type_1_div" class="hide">
                    <div>
                        <div class="col-md-12">
                            <br>
                            <?php echo render_input('hmc_cost', 'HMC Cost', isset($challenge) ? $challenge->hmc_cost : '', 'number'); ?>
                        </div>
                    </div>


                    <div>
                        <div class="col-md-12">
                        <?php echo render_input('market_price', 'Market Price', isset($challenge) ? $challenge->market_price : '', 'number'); ?>
                        </div>
                    </div>
                </div>


                <div id="type_3_div" class="hide">
                    <div>
                    <p class="bold"><?php echo _l('Reason'); ?></p>
                        <div class="col-md-12">
                        <?php echo render_textarea('reason', '', (isset($challenge) ? $challenge->reason : ''), ['rows' => 6, 'placeholder' => _l('Reason'),'data-task-ae-editor' => true, !is_mobile() ? 'onclick' : 'onfocus' => (!isset($challenge) || isset($challenge) && $challenge->reason == '' ? 'init_editor(\'.tinymce-task\', {height:200, auto_focus: true});' : '')] ,[], '', 'tinymce'); ?>
                        </div>
                    </div>


                    <div>
                        <div class="col-md-12">
                        <p class="bold"><?php echo _l('Outcome'); ?></p>
                        <?php echo render_textarea('outcome', '', (isset($challenge) ? $challenge->outcome : ''), ['rows' => 6, 'placeholder' => _l('Outcome'),'data-task-ae-editor' => true, !is_mobile() ? 'onclick' : 'onfocus' => (!isset($challenge) || isset($challenge) && $challenge->outcome == '' ? 'init_editor(\'.tinymce-task\', {height:200, auto_focus: true});' : '')] ,[], '', 'tinymce'); ?>
                        </div>
                    </div>
                </div>




                              
                </div>
                </div>
                </div>
      
                    <div class="panel-footer text-right">
                        <button type="submit" data-form="#tam_form" class="btn btn-primary" autocomplete="off"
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
<?php $this->load->view('admin/challenges/products/product'); ?>
<?php init_tail(); ?>
<script>
<?php if (isset($project)) { ?>
var original_project_status = '<?php echo e($project->status); ?>';
<?php } ?>

$(function() {

    $(document).ready(function () {
        $('select[name="ch_type"]').trigger('change');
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

  

    $('select[name="ch_type"]').on('change', function () {
        var type = $(this).val();
       
        if(type == 1){    
            $('#type_1_div').removeClass('hide');
            appValidateForm($('form'), {
                clientid: 'required',
                product_id: 'required',
                department_id: 'required',
                ch_type: 'required',
                hmc_cost: 'required',
                market_price: 'required',
        
            });
        }
        else if(type == 2){
            $('#type_1_div').addClass('hide');
            $('#type_3_div').addClass('hide');
            appValidateForm($('form'), {
                clientid: 'required',
                product_id: 'required',
                department_id: 'required',
                ch_type: 'required',
            });
        }
        else if(type == 3){
            $('#type_3_div').removeClass('hide');
            $('#type_1_div').addClass('hide');
            appValidateForm($('form'), {
                clientid: 'required',
                product_id: 'required',
                department_id: 'required',
                ch_type: 'required',
                reason: 'required',
                outcome: 'required',
        
            });
        }
    
    });




    appValidateForm($('form'), {
        clientid: 'required',
        product_id: 'required',
        department_id: 'required',
        ch_type: 'required',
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
