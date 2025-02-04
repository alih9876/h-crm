<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<?php init_head(); ?>
<div id="wrapper">
    <div class="content">
        <div class="row">
            <div class="col-md-12">
                <div class="_buttons tw-mb-2 sm:tw-mb-4">
                
                    <?php if (staff_can('create',  'product_categories')) { ?>
                        <!-- <a href="<?php echo admin_url('ProductCategories/productcategory'); ?>"
                            class="btn btn-primary pull-left display-block mright5">
                            <i class="fa-regular fa-plus tw-mr-1"></i>
                            <?php echo _l('New Product Segment'); ?>
                        </a> -->

                        <a href="#product_category_modal" data-toggle="modal" class="btn btn-primary pull-left display-block mright5">
                        <i class="fa-regular fa-plus tw-mr-1"></i>
                        <?php echo _l('New Product Segment'); ?>
                        </a>
                    <?php } ?>
    
                    <div class="clearfix"></div>
                </div>
                <div class="<?php echo $isKanBan ? '' : 'panel_s' ; ?>">
                    <div class="<?php echo $isKanBan ? '' : 'panel-body' ; ?>">
                        <div class="tab-content">                 
                        <div class="row">
                            <div class="col-md-12">
                                <div class="panel_s">
                                    <div class="panel-body">
                                        <div class="table-responsive">
                                        <table class="table dt-table" data-order-type="asc" data-order-col="0">
                                            <thead>
                                                <tr>
                                                    <th>
                                                        <?php echo _l('#'); ?>
                                                    </th>
                                                    <th>
                                                        <?php echo _l('Name'); ?>
                                                    </th>
                                                    <th>
                                                        <?php echo _l('Code'); ?>
                                                    </th>
                                                    <th>
                                                        <?php echo _l('Sector'); ?>
                                                    </th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php foreach ($product_categories as $key=> $category) { ?>
                                                   <tr>
                                                        <td>
                                                            <?php echo e($key+1); ?>
                                                        </td>
                                                    <td>
                                                    
                                                            <span>
                                                            <?php echo e($category['name']); ?>
                                                            </span>
                                                     
                                                            <div class="row-options">
                                                                <?php if (staff_can('view',  'product_categories')) { ?>
                                                                <a href="<?php echo admin_url(); ?>ProductCategories/view/<?php echo e($category['id']); ?>" class="view-item-group">
                                                                    <?php echo _l('view'); ?>
                                                                </a>
                                                                <?php } ?>
                                                                <?php if (staff_can('edit',  'product_categories')) { ?>
                                                                | 
                                                                <a href="<?php echo admin_url(); ?>ProductCategories/productcategory/<?php echo e($category['id']); ?>" class="edit-item-group">
                                                                    <?php echo _l('edit'); ?>
                                                                </a>
                                                                <?php } ?>
                                                                <?php if (staff_can('delete',  'product_categories')) { ?>
                                                                | <a href="<?php echo admin_url(); ?>ProductCategories/delete_category/<?php echo e($category['id']); ?>"
                                                                    class="delete-item-group _delete text-danger">
                                                                    <?php echo _l('delete'); ?>
                                                                </a>
                                                                <?php } ?>
                                                            </div>
                                                    </td>
                                                     
                                                        

                                                    <td>
                                                    <span>
                                                    <?php echo e($category['code']); ?>
                                                    </span>
                                                    </td>

                                                    <td>
                                                    <span>
                                                    <?php echo e($category['sector_name']); ?>
                                                    </span>
                                                    </td>


                                                   </tr>
                                              <?php   
                                              }?>
                                            </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        </div>
                    </div>
                </div>




                <!-- Product Category Modal -->
                    <div class="modal fade" id="product_category_modal" tabindex="-1" role="dialog" aria-labelledby="product_category_modal_label">
                        <div class="modal-dialog" role="document">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                        <span aria-hidden="true">&times;</span>
                                    </button>
                                    <h4 class="modal-title" id="product_category_modal_label"><?php echo _l('New Product Segment'); ?></h4>
                                </div>
                                <?php echo form_open($this->uri->uri_string().'/productcategory', ['id' => 'product_category_form']); ?>
                                <div class="modal-body">
                                <div class="form-group">
                                        <label for="sector_id" class="control-label"><?php echo _l('Sector'); ?></label>
                                        <select name="sector_id" data-live-search="true" id="sector_id" class="form-control selectpicker" >
                                        <?php $selected = (isset($product_category) ? $product_category->sector_id : '');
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

                                    <div class="form-group">
                                        <?php echo render_input('name', 'Name', isset($product_category) ? $product_category->name : '', 'text', ['required' => 'required']); ?>
                                    </div>

                                    
                                <div class="form-group">
                                                    <?php echo render_input('code', 'Code', isset($product_category) ? $product_category->code : '', 'number'); ?>
                                          

                                </div>


                                <div class="form-group">
                                    <p class="bold"><?php echo _l('Description'); ?></p>
                                <?php
                                        // onclick and onfocus used for convert ticket to task too
                                    echo render_textarea('description', '', (isset($product_category) ? $product_category->description : ''), ['rows' => 6, 'placeholder' => _l('Add Description'), 'data-task-ae-editor' => true, !is_mobile() ? 'onclick' : 'onfocus' => (!isset($product_category) || isset($product_category) && $product_category->description == '' ? 'init_editor(\'.tinymce-task\', {height:200, auto_focus: true});' : '')], [], 'no-mbot', 'tinymce-task'); ?>
                                              
                                </div>


                                    <!-- Add any additional fields here -->
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-default" data-dismiss="modal"><?php echo _l('close'); ?></button>
                                    <button type="submit" class="btn btn-primary">
                                        <?php echo _l('submit'); ?>
                                    </button>
                                </div>
                                <?php echo form_close(); ?>
                            </div>
                        </div>
                    </div>
            </div>
        </div>
    </div>
</div>
<script id="hidden-columns-table-leads" type="text/json">

</script>

<?php init_tail(); ?>
<script>
var openProductCategoryID = '<?php echo e($product_category_id); ?>';
$(function() {
    leads_kanban();
    $('#leads_bulk_mark_lost').on('change', function() {
        $('#move_to_status_leads_bulk').prop('disabled', $(this).prop('checked') == true);
        $('#move_to_status_leads_bulk').selectpicker('refresh')
    });
    $('#move_to_status_leads_bulk').on('change', function() {
        if ($(this).selectpicker('val') != '') {
            $('#leads_bulk_mark_lost').prop('disabled', true);
            $('#leads_bulk_mark_lost').prop('checked', false);
        } else {
            $('#leads_bulk_mark_lost').prop('disabled', false);
        }
    });

    appValidateForm($('form'), {
        name: 'required',
        code: 'required',
        sector_id: 'required',
    });

    

});


$(document).ready(function() {
    $("#product_category_modal").find('input[type=text], textarea').val('');
    // Clear input fields when modal is closed
    $('#product_category_modal').on('hidden.bs.modal', function () {
        $(this).find('input[type=text], textarea').val('');
    });

 
});

</script>
</body>

</html>