<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<?php init_head(); ?>
<div id="wrapper">
    <div class="content">
        <div class="row">
            <div class="col-md-12">
                <div class="_buttons tw-mb-2 sm:tw-mb-4">
               
                    <?php if (staff_can('create',  'orders')) { ?>
                        <a href="<?php echo admin_url('orders/order'); ?>"
                            class="btn btn-primary pull-left display-block mright5">
                            <i class="fa-regular fa-plus tw-mr-1"></i>
                            <?php echo _l('New Order'); ?>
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
                                                        <?php echo _l('Product'); ?>
                                                    </th>
                                                      
                                                    <th>
                                                        <?php echo _l('Enquiry'); ?>
                                                    </th>
                                                    <th>
                                                        <?php echo _l('Proposal'); ?>
                                                    </th>
                                                    <th>
                                                        <?php echo _l('Customer'); ?>
                                                    </th>
                                                    <th>
                                                        <?php echo _l('Project'); ?>
                                                    </th>
                                                
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php foreach ($orders as $key=> $order) { ?>
                                                   <tr>
                                                        <td>
                                                            <?php echo e($key+1); ?>
                                                        </td>
                                                    <td>
                                                       
                                                            <span><?php echo e($order['product_name']); ?></span>
                                                     
                                                            <div class="row-options">
                                                                <?php if (staff_can('view',  'orders')) { ?>
                                                                <a href="<?php echo admin_url(); ?>orders/view/<?php echo e($order['id']); ?>" class="view-item-group">
                                                                    <?php echo _l('view'); ?>
                                                                </a>
                                                                <?php } ?>
                                                                <?php if (staff_can('edit',  'orders')) { ?>
                                                                | <a href="<?php echo admin_url(); ?>orders/order/<?php echo e($order['id']); ?>" class="edit-item-group">
                                                                    <?php echo _l('edit'); ?>
                                                                </a>
                                                                <?php } ?>
                                                                <?php if (staff_can('delete',  'orders')) { ?>
                                                                | <a href="<?php echo admin_url(); ?>orders/delete_order/<?php echo e($order['id']); ?>"
                                                                    class="delete-item-group _delete text-danger">
                                                                    <?php echo _l('delete'); ?>
                                                                </a>
                                                                <?php } ?>
                                                            </div>
                                                    </td>

                                                    <td>
                                                        <?php echo e($order['lead_name']); ?>
                                                    </td>
                                                    <td>
                                                        <?php echo e($order['proposal_subject']); ?>
                                                    </td>
                                                    <td>
                                                        <?php echo e($order['client_first_name'].' '.$order['client_last_name']); ?>
                                                    </td>
                                                    <td>
                                                        <?php echo e($order['project_name']); ?>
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
var orderID = '<?php echo e($order_id); ?>';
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