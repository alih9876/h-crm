<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<?php init_head(); ?>
<div id="wrapper">
    <div class="content">
        <div class="row">
            <div class="col-md-12">
                <div class="_buttons tw-mb-2 sm:tw-mb-4">
                
                    <?php if (staff_can('create',  'products')) { ?>
                        <!-- <a href="<?php echo admin_url('products/product'); ?>"
                            class="btn btn-primary pull-left display-block mright5">
                            <i class="fa-regular fa-plus tw-mr-1"></i>
                            <?php echo _l('New Product'); ?>
                        </a> -->

                        <a href="#product_modal" data-toggle="modal" class="btn btn-primary pull-left display-block mright5">
                        <i class="fa-regular fa-plus tw-mr-1"></i>
                        <?php echo _l('New Product'); ?>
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
                                                    <th>
                                                        <?php echo _l('Segment'); ?>
                                                    </th>
                                                    <!-- <th>
                                                        <?php echo _l('Quantity'); ?>
                                                    </th>
                                                    <th>
                                                        <?php echo _l('Amount'); ?>
                                                    </th> -->
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php foreach ($products as $key=> $product) { ?>
                                                   <tr>
                                                        <td>
                                                            <?php echo e($key+1); ?>
                                                        </td>
                                                    <td>
                                                    
                                                        <a
                                                        href="<?php echo admin_url(); ?>products/view/<?php echo e($product['id']); ?>">
                                                            <?php echo e($product['name']); ?>
                                                        </a>
                                                     
                                                            <div class="row-options">
                                                                <?php if (staff_can('view',  'products')) { ?>
                                                                <a href="<?php echo admin_url(); ?>products/view/<?php echo e($product['id']); ?>" class="view-item-group">
                                                                    <?php echo _l('view'); ?>
                                                                </a>
                                                                <?php } ?>
                                                                <?php if (staff_can('edit',  'products')) { ?>
                                                                | 
                                                                <a href="<?php echo admin_url(); ?>products/product/<?php echo e($product['id']); ?>" class="edit-item-group">
                                                                    <?php echo _l('edit'); ?>
                                                                </a>
                                                                <?php } ?>
                                                                <?php if (staff_can('delete',  'products')) { ?>
                                                                | <a href="<?php echo admin_url(); ?>products/delete_product/<?php echo e($product['id']); ?>"
                                                                    class="delete-item-group _delete text-danger">
                                                                    <?php echo _l('delete'); ?>
                                                                </a>
                                                                <?php } ?>
                                                            </div>
                                                    </td>
                                                     
                                                    <td>
                                                    <span>
                                                    <?php echo e($product['code']); ?>
                                                    </span>
                                                    </td>

                                                    <td>
                                                    <span>
                                                    <?php echo e($product['sector_name']); ?>
                                                    </span>
                                                    </td>


                                                    <td>
                                                    <span>
                                                    <?php echo e($product['category_name']); ?>
                                                    </span>
                                                    </td>


                                                    <!-- <td>
                                                    <span>
                                                    <?php echo e($product['quantity']?$product['quantity'].' Nos':''); ?>
                                                    </span>
                                                    </td>


                                                    <td>
                                                    <span>
                                                    <?php echo e($product['amount']?$product['amount'].' Mil' : ''); ?>
                                                    </span>
                                                    </td> -->


                                                        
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
                    <div class="modal fade" id="product_modal" tabindex="-1" role="dialog" aria-labelledby="product_modal_label">
                        <div class="modal-dialog" role="document">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                        <span aria-hidden="true">&times;</span>
                                    </button>
                                    <h4 class="modal-title" id="product_category_modal_label"><?php echo _l('New Product'); ?></h4>
                                </div>
                                <?php echo form_open_multipart($this->uri->uri_string().'/product', ['id' => 'product_form']); ?>
                                <div class="modal-body">
                                <div class="form-group">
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

                                <div class="form-group">
                                        <label for="product_category_id" class="control-label"><?php echo _l('Segment'); ?></label>
                                        <select name="product_category_id" data-live-search="true" id="product_category_id" class="form-control selectpicker" >
                                        <option value=""><?php echo "Select Segment"; ?></option>
                                        <?php foreach($product_categories as $category){

                                            ?>
                                            <option value="<?php echo $category['id']; ?>"><?php echo ucfirst($category['name']); ?></option>
                                            <?php } ?>
                                        </select>
                                       
                                </div>

                                <div class="form-group">
                                    <label for="name" class="control-label"><?php echo _l('Name'); ?></label>
                                    <input type="text" name="name" id="name" class="form-control" value="<?php echo set_value('name',$product->name) ?>">
                                                    <!-- <?php echo render_input('name', 'Name', isset($product) ? $product->name : '', 'text'); ?> -->
                                         

                                </div>


                                <div class="form-group">
                                                    <?php echo render_input('code', 'Code', isset($product) ? $product->code : '', 'number'); ?>
                                          

                                </div>


                              

                     
                            

                                <!-- <div class="form-group">
                                                <?php echo render_input('quantity', 'Quantity', isset($product) ? $product->quantity : '', 'number'); ?>
                                          
                                </div>



                                <div class="form-group">
                                                <?php echo render_input('amount', 'Amount', isset($product) ? $product->amount : '', 'number'); ?>
                                          
                                </div> -->


                                <div class="form-group">
                                    <p class="bold"><?php echo _l('Description'); ?></p>
                                <?php
                                        // onclick and onfocus used for convert ticket to task too
                                    echo render_textarea('description', '', (isset($product) ? $product->description : ''), ['rows' => 6, 'placeholder' => _l('Add Description'), 'data-task-ae-editor' => true, !is_mobile() ? 'onclick' : 'onfocus' => (!isset($product) || isset($product) && $product->description == '' ? 'init_editor(\'.tinymce-task\', {height:200, auto_focus: true});' : '')], [], 'no-mbot', 'tinymce-task'); ?>
                                              
                                </div>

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
var openProductID = '<?php echo e($product_id); ?>';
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
        product_category_id: 'required',
    });

    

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
});


$(document).ready(function() {
    $("#product_modal").find('input[type=text],input[type=number], textarea,select').val('');
    // Clear input fields when modal is closed
    $('#product_modal').on('hidden.bs.modal', function () {
        $(this).find('input[type=text],input[type=number], textarea,select').val('');
    });

 
});

</script>
</body>

</html>