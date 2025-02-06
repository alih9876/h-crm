<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<?php init_head(); ?>
<div id="wrapper">
    <div class="content">
        <div class="row">
            <div class="col-md-12">
                <div class="_buttons tw-mb-2 sm:tw-mb-4">
               
                    <?php if (staff_can('create',  'targets')) { ?>
                        <a href="<?php echo admin_url('targets/target'); ?>"
                            class="btn btn-primary pull-left display-block mright5">
                            <i class="fa-regular fa-plus tw-mr-1"></i>
                            <?php echo _l('New Budget Target'); ?>
                        </a>
                    <?php } ?>
                
                    <div class="row">
                    </div>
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
                                                        <?php echo _l('Sector'); ?>
                                                    </th>
                                                    <th>
                                                        <?php echo _l('Product Segment'); ?>
                                                    </th>
                                                    <th>
                                                        <?php echo _l('Quarter'); ?>
                                                    </th>
                                                    <th>
                                                        <?php echo _l('Staff'); ?>
                                                    </th>
                                                  
                                                    <!-- <th>
                                                        <?php echo _l('Product'); ?>
                                                    </th> -->
                                                      
                                                    <th>
                                                        <?php echo _l('Customer'); ?>
                                                    </th>

                                                    <th>
                                                        <?php echo _l('Month'); ?>
                                                    </th>

                                                    <th>
                                                        <?php echo _l('Target (Rs in Mn)'); ?>
                                                    </th>
                                                  
                                                
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php foreach ($targets as $key=> $target) { ?>
                                                   <tr>
                                                        <td>
                                                            <?php echo e($key+1); ?>
                                                        </td>
                                                    <td>
                                                       
                                                            <span><?php echo e($target['sector_name']); ?></span>
                                                     
                                                            <div class="row-options">
                                                              
                                                                <?php if (staff_can('edit',  'targets')) { ?>
                                                                <a href="<?php echo admin_url(); ?>targets/target/<?php echo e($target['id']); ?>" class="edit-item-group">
                                                                    <?php echo _l('edit'); ?>
                                                                </a>
                                                                <?php } ?>
                                                                <?php if (staff_can('delete',  'targets')) { ?>
                                                                | <a href="<?php echo admin_url(); ?>targets/delete_target/<?php echo e($target['id']); ?>"
                                                                    class="delete-item-group _delete text-danger">
                                                                    <?php echo _l('delete'); ?>
                                                                </a>
                                                                <?php } ?>
                                                            </div>
                                                    </td>
                                                    <td>
                                                        <?php
                                                            if($target['product_segment_code']){
                                                                echo e($target['product_segment_name'].' ('.$target['product_segment_code'].')'); 
                                                            }
                                                            else{
                                                                echo e($target['product_segment_name']); 
                                                            }

                                                        
                                                         ?>
                                                    </td>
                                                    <td>
                                                        <?php echo e($target['quarter_name']); ?>
                                                    </td>

                                                    <td>
                                                        <?php echo e($target['member_first_name'].' '.$target['member_last_name']); ?>
                                                    </td>
                                                  
                                                    <!-- <td>
                                                        <?php echo e($target['product_name']); ?>
                                                    </td> -->
                                                    <td>
                                                        <?php echo e($target['customer_name']); ?>
                                                    </td>
                                                    <td>
                                                    <?php
                                     
                                     if($target['month']){
                                        $month_name = date("F", mktime(0, 0, 0, $target['month'], 1));
                                     }
                                     else{
                                        $month_name= '';
                                     }
                                     echo e($month_name);
                                     ?>
                                      

                                                      
                                                    </td>

                                                    <td>
                                                        <?php echo e($target['amount'].' Mn'); ?>
                                                    </td>
                                                                                             
                                               </tr>
                                              <?php   
                                              }?>
                                            </tbody>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>




                




</div>
<script id="hidden-columns-table-leads" type="text/json">
<?php echo get_staff_meta(get_staff_user_id(), 'hidden-columns-table-visit_plans'); ?>
</script>

<?php init_tail(); ?>
<script>
var targetID = '<?php echo e($target_id); ?>';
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
        date: 'required',
        update_detail: 'required',
    });



});


$(document).ready(function() {
    $(".sale_review_meeting_update_modal_class").find('input[type=text],input[type=number], textarea,select').val('');
 
    // $('.clear_data').on('click', function () {
    //     $('.sale_review_meeting_update_modal_class').find('input[type=text],input[type=number], textarea,select').val('');
    // });
    // // Clear input fields when modal is closed
    // $('.sale_review_meeting_update_modal_class').on('hidden.bs.modal', function () {
      
    //     $(this).find('input[type=text],input[type=number], textarea,select').val('');
    // });

 
});


</script>
</body>

</html>