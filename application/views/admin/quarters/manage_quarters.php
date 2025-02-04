<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<?php init_head(); ?>
<div id="wrapper">
    <div class="content">
        <div class="row">
            <div class="col-md-12">
                <div class="_buttons tw-mb-2 sm:tw-mb-4">
                
                    <?php if (staff_can('create',  'quarters')) { ?>
                        <a href="#quarter_modal" data-toggle="modal" class="btn btn-primary pull-left display-block mright5">
                        <i class="fa-regular fa-plus tw-mr-1"></i>
                        <?php echo _l('New Quarter'); ?>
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
                                                        <?php echo _l('Quarter'); ?>
                                                    </th>
                                                    <th>
                                                        <?php echo _l('Starting Month'); ?>
                                                    </th>
                                                    <th>
                                                        <?php echo _l('Ending Month'); ?>
                                                    </th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php foreach ($quarters as $key=> $quarter) { ?>
                                                   <tr>
                                                        <td>
                                                            <?php echo e($key+1); ?>
                                                        </td>
                                                    <td>      
                                                            <span>
                                                            <?php echo e($quarter['quarter']); ?>
                                                            </span>
                                                     
                                                            <div class="row-options">
                                                             
                                                                <?php if (staff_can('edit',  'quarters')) { ?>
                                                                | 
                                                                <a href="<?php echo admin_url(); ?>quarters/quarter/<?php echo e($quarter['id']); ?>" class="edit-item-group">
                                                                    <?php echo _l('edit'); ?>
                                                                </a>
                                                                <?php } ?>
                                                                <?php if (staff_can('delete',  'quarters')) { ?>
                                                                | <a href="<?php echo admin_url(); ?>quarters/delete_quarter/<?php echo e($quarter['id']); ?>"
                                                                    class="delete-item-group _delete text-danger">
                                                                    <?php echo _l('delete'); ?>
                                                                </a>
                                                                <?php } ?>
                                                            </div>
                                                    </td>
                                                     
                                                    <td>
                                                            <?php
                                     
                                                                $Object = DateTime::createFromFormat('!m', $quarter['month_from'])->format('F');
                                                                echo $Object;
                                                            ?>
                                                        </td>



                                                        <td>
                                                            <?php
                                     
                                                                $Object = DateTime::createFromFormat('!m', $quarter['month_to'])->format('F');
                                                                echo $Object;
                                                            ?>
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
                    <div class="modal fade" id="quarter_modal" tabindex="-1" role="dialog" aria-labelledby="product_modal_label">
                        <div class="modal-dialog" role="document">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                        <span aria-hidden="true">&times;</span>
                                    </button>
                                    <h4 class="modal-title" id="quarter_modal_label"><?php echo _l('New Quarter'); ?></h4>
                                </div>
                                <?php echo form_open($this->uri->uri_string().'/quarter', ['id' => 'quarter_form']); ?>
                                <div class="modal-body">

                                <div class="form-group">

                                        <label for="month_from"><?php echo _l('Starting Month'); ?></label>
                                        <div class="clearfix"></div>
                                            <select name="month_from" id="month_from" class="selectpicker" data-live-search="true" data-width="100%"
                                                        data-none-selected-text="<?php echo _l('dropdown_non_selected_tex'); ?>">
                                        <option value="">
                                        <?php echo e("Select Month"); ?>
                                        </option>

                                     

                                        <option value="<?php echo e(7); ?>">
                                        <?php echo e("July"); ?>
                                        </option>


                                        <option value="<?php echo e(8); ?>">
                                        <?php echo e("August"); ?>
                                        </option>


                                        <option value="<?php echo e(9); ?>">
                                        <?php echo e("September"); ?>
                                        </option>


                                        <option value="<?php echo e(10); ?>">
                                        <?php echo e("October"); ?>
                                        </option>

                                        <option value="<?php echo e(11); ?>">
                                        <?php echo e("November"); ?>
                                        </option>

                                        <option value="<?php echo e(12); ?>">
                                        <?php echo e("December"); ?>
                                        </option>


                                        <option value="<?php echo e(1); ?>">
                                        <?php echo e("January"); ?>
                                        </option>

                                        <option value="<?php echo e(2); ?>">
                                        <?php echo e("February"); ?>
                                        </option>

                                        <option value="<?php echo e(3); ?>">
                                        <?php echo e("March"); ?>
                                        </option>

                                        <option value="<?php echo e(4); ?>">
                                        <?php echo e("April"); ?>
                                        </option>

                                        <option value="<?php echo e(5); ?>">
                                        <?php echo e("May"); ?>
                                        </option>

                                        <option value="<?php echo e(6); ?>">
                                        <?php echo e("June"); ?>
                                        </option>


                                            </select>
                               
                                </div>


                                 <div class="form-group">

                                        <label for="month_to"><?php echo _l('Ending Month'); ?></label>
                                        <div class="clearfix"></div>
                                            <select name="month_to" id="month_to" class="selectpicker" data-live-search="true" data-width="100%"
                                                        data-none-selected-text="<?php echo _l('dropdown_non_selected_tex'); ?>">

                                                        <option value="">
                                        <?php echo e("Select Month"); ?>
                                        </option>


                                        <option value="<?php echo e(7); ?>">
                                        <?php echo e("July"); ?>
                                        </option>


                                        <option value="<?php echo e(8); ?>">
                                        <?php echo e("August"); ?>
                                        </option>


                                        <option value="<?php echo e(9); ?>">
                                        <?php echo e("September"); ?>
                                        </option>


                                        <option value="<?php echo e(10); ?>">
                                        <?php echo e("October"); ?>
                                        </option>

                                        <option value="<?php echo e(11); ?>">
                                        <?php echo e("November"); ?>
                                        </option>

                                        <option value="<?php echo e(12); ?>">
                                        <?php echo e("December"); ?>
                                        </option>

                                        
                                        <option value="<?php echo e(1); ?>">
                                        <?php echo e("January"); ?>
                                        </option>

                                        <option value="<?php echo e(2); ?>">
                                        <?php echo e("February"); ?>
                                        </option>

                                        <option value="<?php echo e(3); ?>">
                                        <?php echo e("March"); ?>
                                        </option>

                                        <option value="<?php echo e(4); ?>">
                                        <?php echo e("April"); ?>
                                        </option>

                                        <option value="<?php echo e(5); ?>">
                                        <?php echo e("May"); ?>
                                        </option>

                                        <option value="<?php echo e(6); ?>">
                                        <?php echo e("June"); ?>
                                        </option>



                                            </select>
                               
                                </div>


                                 <!-- <div class="form-group">

                                        <?php echo render_input('year', 'Year', '', 'number'); ?>
                               
                                </div> -->


                                   <div class="form-group">

                                        <?php echo render_input('quarter', 'Quarter', '', 'text'); ?>
                               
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
        month_from: 'required',
        month_to: 'required',
        quarter: 'required',
    });

    

});


$(document).ready(function() {
    $("#quarter_modal").find('input[type=text],input[type=number], textarea,select').val('');
    // Clear input fields when modal is closed
    $('#quarter_modal').on('hidden.bs.modal', function () {
        $(this).find('input[type=text],input[type=number], textarea,select').val('');
    });

 
});

</script>
</body>

</html>