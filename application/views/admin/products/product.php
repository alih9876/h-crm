<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<?php init_head(); ?>
<div id="wrapper">
    <div class="content">
        <div class="row">
            <?php echo form_open_multipart($this->uri->uri_string(), ['id' => 'product_form']); ?>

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
                                    <label for="sector_id" class="control-label"><?php echo _l('Sector'); ?></label>
                                        <select name="sector_id" data-live-search="true" id="sector_id" class="form-control selectpicker" >
                                        <?php $selected = (isset($product) ? $product->sector_id : '');
                                         ?>

                                        <option value=""><?php echo "Select Sector"; ?></option>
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



                    <div>
                        <div class="col-md-12">
                            <br>
                            <label for="product_category_id" class=""><?php echo _l('Segment'); ?></label>
                          

                            <select name="product_category_id" data-live-search="true" id="product_category_id" class="form-control selectpicker" >
                                <?php $selected = (isset($product) ? $product->product_category_id : '');
                                         ?>

                            <?php
                             foreach($product_categories as $key=> $category){
                                ?>
                                <option value="<?php echo $category['id']; ?>"
                                <?php if ($selected == $category['id']) {
                                    echo 'selected';
                                } ?>
                                ><?php echo ucfirst($category['name']); ?></option>
                                <?php } ?>
                            </select>
                        </div>
                    </div>
                   
                        <div>
                           
                                <div class="col-md-12">
                                <br>
                                <label for="name" class="control-label"><?php echo _l('Name'); ?></label>
                                <input type="text" name="name" id="name" class="form-control" value="<?php echo set_value('name',$product->name) ?>">
                                <br>
                                        <!-- <?php echo render_input('name', 'Name', isset($product) ? $product->name : '', 'text'); ?> -->
                                </div>

                        </div>


                        <div>
                                <div class="col-md-12">
                                        <?php echo render_input('code', 'Code', isset($product) ? $product->code : '', 'number'); ?>
                                </div>

                        </div>


                


                    <div>
                    <div class="col-md-12">
                        <p class="bold"><?php echo _l('Description'); ?></p>
                    <div class="form-group">
                                
                            <?php echo render_textarea('description', '', (isset($product) ? $product->description : ''), ['rows' => 6, 'placeholder' => _l('Add Description'),'data-task-ae-editor' => true, !is_mobile() ? 'onclick' : 'onfocus' => (!isset($product) || isset($product) && $product->description == '' ? 'init_editor(\'.tinymce-task\', {height:200, auto_focus: true});' : '')] ,[], '', 'tinymce'); ?>
                              
                                


                    </div>
                    </div>
                    </div>
                              

                    <div>
                    <div class="col-md-12">
                    <div class="row attachments">
                                <div class="attachment">
                                    <div class="form-group">
                                                    <label for="attachment"
                                                        class="control-label"><?php echo _l('Attachments'); ?></label>
                                                    <div class="input-group">
                                                        <input type="file"
                                                            extension="<?php echo str_replace(['.', ' '], '', get_option('product_attachments_file_extensions')); ?>"
                                                            filesize="<?php echo file_upload_max_size(); ?>"
                                                            class="form-control" name="attachments[0]"
                                                            accept="<?php echo get_product_form_accepted_mimes(); ?>">
                                                        <span class="input-group-btn">
                                                            <button class="btn btn-default add_more_attachments"
                                                                data-max="<?php echo get_option('maximum_allowed_product_attachments'); ?>"
                                                                type="button"><i class="fa fa-plus"></i></button>
                                                        </span>
                                                    </div>
                                    </div>
                                </div>
                    </div>
                    </div>
                    <hr class="hr-panel-separator" />
        <?php if (count($product_attachments) > 0) {
                  echo '<br>';
                        echo '<div class="row">';
                        foreach ($product_attachments as $attachment) {
                           $path     = get_upload_path_by_type('product') . $product->id . '/' . $attachment['attachment_name'];
                           $is_image = is_image($path);

                           if ($is_image) {
                               echo '<div class="preview_image">';
                           } ?>
                                        <a href="<?php echo site_url('download/file/product/' . $attachment['attachment_id']); ?>"
                                            class="display-block mbot5" 
                                            <?php if ($is_image) 
                                        { ?>
                                            data-lightbox="attachment-product-<?php echo e($product->id); ?>" 
                                            <?php 
                                        } ?>
                                        >
                                            <i class="<?php echo get_mime_class($attachment['attachment_type']); ?>"></i>
                                            <?php echo e($attachment['attachment_name']); ?>
                                            <?php if ($is_image) { ?>
                                            <img class="mtop5"
                                                src="<?php echo site_url('download/preview_image?path=' . protected_file_url_by_path($path) . '&type=' . $attachment['attachment_type']); ?>"
                                                alt =<?php echo $attachment['attachment_name'] ?>>
                                            <?php } ?>
                                        </a>
                                        <?php if ($is_image) {
                               echo '</div>';
                           }
                           if (is_admin() || (!is_admin() && get_option('allow_non_admin_staff_to_delete_product_attachments') == '1')) {
                               echo '<a href="' . admin_url('products/delete_attachment/' . $attachment['attachment_id']) . '" class="text-danger _delete">' . _l('delete') . '</a>';
                           }
                           echo '<hr />';
                           echo '</div>'; 
                   
                   ?>
                <?php
               }
        } ?>

                    </div>


                </div>

                </div>
                </div>
      
                    <div class="panel-footer text-right">
                        <button type="submit" data-form="#product_form" class="btn btn-primary" autocomplete="off"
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

    $('#product_category_id').on('change', function () {
        var value = $(this).val();
        $.ajax({
            type: "GET",
            url: admin_url+'products/get_product_segment_name',
            data: {
                segment_id: value,
            },
            dataType: "JSON",
            success: function (response) {
                $('#name').val(response.segment_name)
            }
        });
       
    });

    $(document).ready(function () {
        $('select[name="visit_type"]').trigger('change');
        // $('select[id="product_category_id"]').trigger('change');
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
        name: 'required',
        code: 'required',
        sector_id: 'required',
        product_category_id: 'required',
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
