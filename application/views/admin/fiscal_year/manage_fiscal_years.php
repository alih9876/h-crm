<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<?php init_head(); ?>
<div id="wrapper">
    <div class="content">
        <div class="row">
            <div class="col-md-12">
                <div class="_buttons tw-mb-2 sm:tw-mb-4">
                
                    <?php if (staff_can('create',  'fiscal_year')) { ?>
                        <a href="<?php echo admin_url('FiscalYear/fiscalyear'); ?>"
                            class="btn btn-primary pull-left display-block mright5">
                            <i class="fa-regular fa-plus tw-mr-1"></i>
                            <?php echo _l('New Financial Year'); ?>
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
                                                        <?php echo _l('Year'); ?>
                                                    </th>
                                                    <th>
                                                        <?php echo _l('From'); ?>
                                                    </th>
                                                    <th>
                                                        <?php echo _l('To'); ?>
                                                    </th>
                                                    <th>
                                                        <?php echo _l('Status'); ?>
                                                    </th>
                                                 
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php foreach ($fiscal_years as $key=> $fiscal_year) { ?>
                                                   <tr>
                                                        <td>
                                                            <?php echo e($key+1); ?>
                                                        </td>
                                                    <td>
                                                    
                                                            <span>
                                                            <?php echo e($fiscal_year['year']); ?>
                                                            </span>
                                                     
                                                            <div class="row-options">
                                                             
                                                                <?php if (staff_can('edit',  'fiscal_year')) { ?>
                                                                | <a href="<?php echo admin_url(); ?>FiscalYear/fiscalyear/<?php echo e($fiscal_year['id']); ?>" class="edit-item-group">
                                                                    <?php echo _l('edit'); ?>
                                                                </a>
                                                                <?php } ?>
                                                                <?php if (staff_can('delete',  'fiscal_year')) { ?>
                                                                | <a href="<?php echo admin_url(); ?>FiscalYear/delete_fiscal_year/<?php echo e($fiscal_year['id']); ?>"
                                                                    class="delete-item-group _delete text-danger">
                                                                    <?php echo _l('delete'); ?>
                                                                </a>
                                                                <?php } ?>
                                                            </div>
                                                    </td>
                                                       <td>
                                                       <?php
                                                            $dateTime = new DateTime($fiscal_year['start_from']);
                                                        ?>                                 
                                                        <?php  echo e($dateTime->format('d.m.Y')); ?>
                                                       </td>
                                                       <td>
                                                       <?php
                                                            $dateTime = new DateTime($fiscal_year['start_to']);
                                                        ?>                                 
                                                        <?php  echo e($dateTime->format('d.m.Y')); ?>
                                                       </td>
                                                        <td>
                                                            <?php 
                                                                if($fiscal_year['status'] == 1){
                                                                    echo '<span class="label label-success tw-ml-4">' . _l('Active') . '</span>';;
                                                                }
                                                                else if($fiscal_year['status'] == 0){
                                                                    echo '<span class="label label-danger tw-ml-4">' . _l('Disabled') . '</span>';
                                                                }
                                                           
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
            </div>
        </div>
    </div>
</div>
<script id="hidden-columns-table-leads" type="text/json">

</script>

<?php init_tail(); ?>
<script>
var openVisitPlanID = '<?php echo e($visit_plan_id); ?>';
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