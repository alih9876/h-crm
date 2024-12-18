<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<?php init_head(); ?>
<div id="wrapper">
    <div class="content">
        <div class="row">
            <div class="col-md-12">
                <div class="_buttons tw-mb-2 sm:tw-mb-4">
               
                    <?php if (staff_can('create',  'sale_review_meetings')) { ?>
                        <a href="<?php echo admin_url('salereviewmeetings/salereviewmeeting'); ?>"
                            class="btn btn-primary pull-left display-block mright5">
                            <i class="fa-regular fa-plus tw-mr-1"></i>
                            <?php echo _l('New Sale Review Meeting'); ?>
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
                                                        <?php echo _l('Action'); ?>
                                                    </th>
                                                      
                                                    <th>
                                                        <?php echo _l('Date'); ?>
                                                    </th>
                                                    <th>
                                                        <?php echo _l('Officer Concerned'); ?>
                                                    </th>
                                                    <th>
                                                        <?php echo _l('Deadline'); ?>
                                                    </th>
                                                    <th>
                                                        <?php echo _l('Rev Deadline'); ?>
                                                    </th>
                                                    <th>
                                                        <?php echo _l('Completion Status'); ?>
                                                    </th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php foreach ($sale_meetings as $key=> $sale_meeting) { ?>
                                                   <tr>
                                                        <td>
                                                            <?php echo e($key+1); ?>
                                                        </td>
                                                    <td>
                                                        <a
                                                        href="<?php echo admin_url(); ?>salereviewmeetings/view/<?php echo e($sale_meeting['id']); ?>">
                                                            <?php echo e($sale_meeting['action']); ?>
                                                        </a>
                                                            <div class="row-options">
                                                                <?php if (staff_can('view',  'sale_review_meetings')) { ?>
                                                                <a href="<?php echo admin_url(); ?>salereviewmeetings/view/<?php echo e($sale_meeting['id']); ?>" class="view-item-group">
                                                                    <?php echo _l('view'); ?>
                                                                </a>
                                                                <?php } ?>
                                                                <?php if (staff_can('edit',  'sale_review_meetings')) { ?>
                                                                | <a href="<?php echo admin_url(); ?>salereviewmeetings/salereviewmeeting/<?php echo e($sale_meeting['id']); ?>" class="edit-item-group">
                                                                    <?php echo _l('edit'); ?>
                                                                </a>
                                                                <?php } ?>
                                                                <?php if (staff_can('delete',  'sale_review_meetings')) { ?>
                                                                | <a href="<?php echo admin_url(); ?>salereviewmeetings/delete_sale_meeting/<?php echo e($sale_meeting['id']); ?>"
                                                                    class="delete-item-group _delete text-danger">
                                                                    <?php echo _l('delete'); ?>
                                                                </a>
                                                                <?php } ?>
                                                            </div>
                                                    </td>

                                                    <td>
                                                        <?php
                                                              $dateTime = new DateTime($sale_meeting['date']);
                                                         ?>                                 
                                                        <?php  echo e($dateTime->format('d-M-Y')); ?>
                                                    </td>
                                                        <td>
                                                            <?php echo e($sale_meeting['member_first_name'].' '.$sale_meeting['member_last_name']); ?>
                                                        </td>
                                                    <td>

                                                        <?php
                                                            if($sale_meeting['deadline']){
                                                                $dateTime = new DateTime($sale_meeting['deadline']);
                                                                echo e($dateTime->format('d-M-Y'));
                                                            }
                                                            else{
                                                                echo e(''); 
                                                            }
                                                         ?>                                 
                                                    
                                                    </td>
                                                    <td>
                                                        <?php
                                                            if($sale_meeting['rev_deadline']){
                                                                $dateTime = new DateTime($sale_meeting['rev_deadline']);
                                                                echo e($dateTime->format('d-M-Y'));
                                                            }
                                                            else{
                                                                echo e(''); 
                                                            }
                                                         ?>                                 
                                                       
                                                    </td>

                                                    <td>
                                                    <?php echo e($sale_meeting['completion_status']); ?>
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
var openSaleReviewMeetingID = '<?php echo e($sale_review_meeting_id); ?>';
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
</script>
</body>

</html>