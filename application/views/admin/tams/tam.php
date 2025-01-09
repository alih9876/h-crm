<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<?php init_head(); ?>
<div id="wrapper">
    <div class="content">
        <div class="row">
            <?php echo form_open($this->uri->uri_string(), ['id' => 'tam_form']); ?>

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
                                    <div class="f_client_id">
                                    <div class="form-group select-placeholder">
                                                <label for="clientid"
                                                    class="control-label"><?php echo _l('estimate_select_customer'); ?></label>
                                                <select id="clientid" name="clientid" data-live-search="true" data-width="100%" class="ajax-search
                                                <?php if (isset($tam) && empty($tam->customer_id)) {
                                        echo ' customer-removed';
                                    } ?>" data-none-selected-text="<?php echo _l('dropdown_non_selected_tex'); ?>">
                                                    <?php $selected = (isset($tam) ? $tam->customer_id : '');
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

                        </div>




                        <div>
                                <div class="col-md-12">
                                      <div class="form-group select-placeholder projects-wrapper
                                <?php if ((!isset($tam)) || (isset($tam) && !customer_has_projects($tam->customer_id))) 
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
                                              if (isset($tam) && $tam->item_id) {
                                           
                                                  $project_id = $tam->item_id;
                                              }
                                              if ($project_id) {
                                                  echo '<option value="' . $project_id . '" selected>' . e(get_project_name_by_id($project_id)) . '</option>';
                                              }
                                            ?>
                                            </select>
                                    </div>
                                </div>
                                </div>

                        </div>


                    <div>
                        <div class="col-md-12">
                            <?php echo render_input('tam', 'TAM Mn (PKR)', isset($tam) ? $tam->tam : '', 'number'); ?>
                        </div>
                    </div>

                    <div>
                        <div class="col-md-12">
                            <?php echo render_input('chances_of_orders', 'Materialization of Orders (%) (Chances to be pop in market)', isset($tam) ? $tam->chances_of_orders : '', 'number'); ?>
                        </div>
                    </div>


                    <div>
                        <div class="col-md-12">
                            <?php echo render_input('success_chances_hmc', 'Success (%) (chances HMC may win)', isset($tam) ? $tam->success_chances_hmc : '', 'number'); ?>
                        </div>
                    </div>


                    <div>
                        <div class="col-md-12">
                            <?php echo render_input('hmc_share', 'HMC Share (Mn) (PKR) (if wins, how much)', isset($tam) ? $tam->hmc_share : '', 'number'); ?>
                        </div>
                    </div>


                    <div>
                        <div class="col-md-12">
                            <?php echo render_input('backup', 'Backup (Mn) (PKR)', isset($tam) ? $tam->backup : '', 'number'); ?>
                        </div>
                    </div>



                    <div>
                        <div class="col-md-12">
                            <?php echo render_input('lost', 'Lost (Mn) (PKR)', isset($tam) ? $tam->lost : '', 'number'); ?>
                        </div>
                    </div>



                    <div>
                        <div class="col-md-12">
                            <?php echo render_textarea('remarks', 'Remarks', isset($tam) ? $tam->remarks : ''); ?>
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
<?php $this->load->view('admin/tams/items/item'); ?>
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

  


    appValidateForm($('form'), {
        clientid: 'required',
        project_id: 'required',
        tam :'required',
        chances_of_orders :'required',
        success_chances_hmc :'required',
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
