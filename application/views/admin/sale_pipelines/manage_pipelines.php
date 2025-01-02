<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<?php init_head(); ?>
<div id="wrapper">
    <div class="content">
        <div class="row">
            <div class="col-md-12">
                <div class="_buttons tw-mb-2 sm:tw-mb-4">
                
                    <?php if (staff_can('create',  'sale_pipelines')) { ?>
                        <!-- <a href="#sale_pipeline_modal" data-toggle="modal" class="btn btn-primary pull-left display-block mright5">
                        <i class="fa-regular fa-plus tw-mr-1"></i>
                        <?php echo _l('New Sale Pipeline'); ?>
                        </a> -->

                        <a href="<?php echo admin_url('SalePipelines/sale_pipeline'); ?>"
                            class="btn btn-primary pull-left display-block mright5">
                            <i class="fa-regular fa-plus tw-mr-1"></i>
                            <?php echo _l('New Sale Pipeline'); ?>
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
                                                        <?php echo _l('Segment'); ?>
                                                    </th>
                                                    <th>
                                                        <?php echo _l('Sector'); ?>
                                                    </th>
                                                    <th>
                                                        <?php echo _l('Customer'); ?>
                                                    </th>
                                                    <th>
                                                        <?php echo _l('Remarks'); ?>
                                                    </th>
                                                    <th>
                                                        <?php echo _l('Enquiry Status'); ?>
                                                    </th>
                                                    <th>
                                                        <?php echo _l('Product'); ?>
                                                    </th>
                                                    <th>
                                                        <?php echo _l('Quantity'); ?>
                                                    </th>
                                                    <th>
                                                        <?php echo _l('Amount'); ?>
                                                    </th>
                                                    <th>
                                                        <?php echo _l('Plan Start Date'); ?>
                                                    </th>
                                                    <th>
                                                        <?php echo _l('Expected Realization'); ?>
                                                    </th>
                                                    <th>
                                                        <?php echo _l('Probability'); ?>
                                                    </th>
                                                    <th>
                                                        <?php echo _l('Sales Personnel'); ?>
                                                    </th>
                                                    <th>
                                                        <?php echo _l('Budget Target'); ?>
                                                    </th>
                                                    <th>
                                                        <?php echo _l('Achieved'); ?>
                                                    </th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php foreach ($sales_pipelines as $key=> $pipeline) { ?>
                                                   <tr>
                                                        <td>
                                                            <?php echo e($key+1); ?>
                                                        </td>
                                                    <td>      
                                                            <span>
                                                            <?php echo e($pipeline['segment']); ?>
                                                            </span>
                                                     
                                                            <div class="row-options">
                                                             
                                                                <?php if (staff_can('edit',  'sale_pipelines')) { ?>
                                                                | 
                                                                <a href="<?php echo admin_url(); ?>SalePipelines/sale_pipeline/<?php echo e($pipeline['id']); ?>" class="edit-item-group">
                                                                    <?php echo _l('edit'); ?>
                                                                </a>
                                                                <?php } ?>
                                                                <?php if (staff_can('delete',  'sale_pipelines')) { ?>
                                                                | <a href="<?php echo admin_url(); ?>SalePipelines/delete_sale_pipeline/<?php echo e($pipeline['id']); ?>"
                                                                    class="delete-item-group _delete text-danger">
                                                                    <?php echo _l('delete'); ?>
                                                                </a>
                                                                <?php } ?>
                                                            </div>
                                                    </td>
                                                     
                                                    <td>
                                                    <span>
                                                    <?php echo e($pipeline['sector_name']); ?>
                                                    </span>
                                                    </td>


                                                    <td>
                                                    <span>
                                                    <?php echo e($pipeline['customer_name']); ?>
                                                    </span>
                                                    </td>


                                                    <td>
                                                    <span>
                                                        <?php
                                                            $decodedString = html_entity_decode($pipeline['remarks']);
                                                            $plainText = strip_tags($decodedString);
                                                            $formattedText = wordwrap($plainText, 120, "\n", true);
                                                        ?>
                                                    <?php echo e($pipeline['remarks'] ? $formattedText : ''); ?>
                                                    </span>
                                                    </td>



                                                    <td>
                                                 
                                                    <div class="progress progress-bar-mini" style="position: relative; height: 20px;">
                                                        <div class="progress-bar progress-bar-success no-percent-text not-dynamic"
                                                            role="progressbar" aria-valuenow="<?php echo e($pipeline['enquiry_status']); ?>" aria-valuemin="0"
                                                            aria-valuemax="100" style="width: <?php echo e($pipeline['enquiry_status']); ?>;" data-percent="<?php echo e($pipeline['enquiry_status']); ?>">
                                                            <span class="progress-text">
                                                                <?php echo e($pipeline['enquiry_status']); ?>
                                                            </span>
                                                        </div>
                                                    </div>
                                               
                                                    </td>



                                                    <td>
                                                    <span>
                                                    <?php echo e($pipeline['product_name'] ? $pipeline['product_name'] : ''); ?>
                                                    </span>
                                                    </td>




                                                    <td>
                                                    <span>
                                                    <?php echo e($pipeline['quantity'] ? $pipeline['quantity'] : ''); ?>
                                                    </span>
                                                    </td>



                                                    <td>
                                                    <span>
                                                    <?php echo e($pipeline['amount'] ?$pipeline['amount'] : '' ); ?>
                                                    </span>
                                                    </td>


                                                    <td>
                                                    <span>
                                                    <?php echo e($pipeline['plan_start_date']); ?>
                                                    </span>
                                                    </td>


                                                    <td>
                                                    <span>
                                                    <?php echo e($pipeline['expected_realization']); ?>
                                                    </span>
                                                    </td>



                                                    <td>

                                                    <div class="progress progress-bar-mini" style="position: relative; height: 20px;">
                                                        <div class="progress-bar progress-bar-success no-percent-text not-dynamic"
                                                            role="progressbar" aria-valuenow="<?php echo e($pipeline['probability']); ?>" aria-valuemin="0"
                                                            aria-valuemax="100" style="width: <?php echo e($pipeline['probability']); ?>%;" data-percent="<?php echo e($pipeline['probability']); ?>">
                                                            <span class="progress-text">
                                                                <?php echo e($pipeline['probability']); ?>%
                                                            </span>
                                                        </div>
                                                    </div>

                                                    <!-- <span>
                                                    <?php echo e($pipeline['probability']); ?>
                                                    </span> -->
                                                    </td>


                                                    <td>
                                                    <span>
                                                    <?php echo e($pipeline['member_first_name'].' '.$pipeline['member_last_name']); ?>
                                                    </span>
                                                    </td>



                                                    <td>
                                                    <span>
                                                    <?php echo e($pipeline['budget_target'].' Mn'); ?>
                                                    </span>
                                                    </td>



                                                    <td>
                                                    <span>
                                                    <?php echo e($pipeline['achieved'] ? $pipeline['achieved'].' Mn' : ''); ?>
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




              
            </div>
        </div>
    </div>
</div>
<script id="hidden-columns-table-leads" type="text/json">

</script>

<?php init_tail(); ?>
<script>
var openProductID = '<?php echo e($product_id); ?>';

$(document).ready(function () {
        // Get progress bar and text elements
        var $progressBar = $('.progress-bar');
        var $progressText = $('.progress-text');
        console.log($progressBar)
        console.log($progressText)
        var progressPercent = parseInt($progressBar.attr('aria-valuenow'), 10);
          
        // Update text color based on progress percentage
        if (progressPercent > 50) {
            $progressText.css('color', '#fff'); // White text for higher percentages
        } else {
            $progressText.css('color', '#000'); // Black text for lower percentages
        }
    });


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

   
    

});


$(document).ready(function() {
    $("#sale_pipeline_modal").find('input[type=text],input[type=number], textarea,select').val('');
    // Clear input fields when modal is closed
    $('#sale_pipeline_modal').on('hidden.bs.modal', function () {
        $(this).find('input[type=text],input[type=number], textarea,select').val('');
    });

 
});

</script>
</body>

</html>