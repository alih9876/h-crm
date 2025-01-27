<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<?php init_head(); ?>
<div id="wrapper">
    <div class="content">
        <div class="row">
            <div class="col-md-12">
                <div class="_buttons tw-mb-2 sm:tw-mb-4">
                    <!-- <a href="#" onclick="init_lead(); return false;"
                        class="btn btn-primary mright5 pull-left display-block">
                        <i class="fa-regular fa-plus tw-mr-1"></i>
                        <?php echo _l('new_plan'); ?>
                    </a> -->

                    <?php if (staff_can('create',  'visit_plans')) { ?>
                        <a href="<?php echo admin_url('VisitPlans/visitplan'); ?>"
                            class="btn btn-primary pull-left display-block mright5">
                            <i class="fa-regular fa-plus tw-mr-1"></i>
                            <?php echo _l('New Visit Plan'); ?>
                        </a>
                    <?php } ?>
                    <!-- <?php if (is_admin() || get_option('allow_non_admin_members_to_import_leads') == '1') { ?>
                    <a href="<?php echo admin_url('leads/import'); ?>"
                        class="btn btn-primary pull-left display-block hidden-xs">
                        <i class="fa-solid fa-upload tw-mr-1"></i>
                        <?php echo _l('import_leads'); ?>
                    </a>
                    <?php } ?> -->
                    <div class="row">
                        <!-- <div class="col-sm-5 ">
                            <a href="#" class="btn btn-default btn-with-tooltip" data-toggle="tooltip"
                                data-title="<?php echo _l('leads_summary'); ?>" data-placement="top"
                                onclick="slideToggle('.leads-overview'); return false;"><i
                                    class="fa fa-bar-chart"></i></a>
                            <a href="<?php echo admin_url('leads/switch_kanban/' . $switch_kanban); ?>"
                                class="btn btn-default mleft5 hidden-xs" data-toggle="tooltip" data-placement="top"
                                data-title="<?php echo $switch_kanban == 1 ? _l('leads_switch_to_kanban') : _l('switch_to_list_view'); ?>">
                                <?php if ($switch_kanban == 1) { ?>
                                <i class="fa-solid fa-grip-vertical"></i>
                                <?php } else { ?>
                                <i class="fa-solid fa-table-list"></i>
                                <?php }; ?>
                            </a>
                        </div> -->
                        <!-- <div class="col-sm-4 col-xs-12 pull-right leads-search">
                            <?php if ($this->session->userdata('leads_kanban_view') == 'true') { ?>
                            <div data-toggle="tooltip" data-placement="top"
                                data-title="<?php echo _l('search_by_tags'); ?>">
                                <?php echo render_input('search', '', '', 'search', ['data-name' => 'search', 'onkeyup' => 'leads_kanban();', 'placeholder' => _l('leads_search')], [], 'no-margin') ?>
                            </div>
                            <?php } else { ?>
                            <div id="vueApp" class="tw-inline pull-right">
                                <app-filters
                                    id="<?php echo $table->id(); ?>"
                                    view="<?php echo $table->viewName(); ?>"
                                    :rules="<?php echo app\services\utilities\Js::from($this->input->get('status') ? $table->findRule('status')->setValue([$this->input->get('status')]) : []); ?>"
                                    :saved-filters="<?php echo $table->filtersJs(); ?>"
                                    :available-rules="<?php echo $table->rulesJs(); ?>">
                                </app-filters>
                            </div>
                            <?php } ?>
                            <?php echo form_hidden('sort_type'); ?>
                            <?php echo form_hidden('sort', (get_option('default_leads_kanban_sort') != '' ? get_option('default_leads_kanban_sort_type') : '')); ?>
                        </div> -->
                    </div>
                    <div class="clearfix"></div>
                    <!-- <div class="hide leads-overview tw-mt-2 sm:tw-mt-4 tw-mb-4 sm:tw-mb-0">
                        <h4 class="tw-mt-0 tw-font-semibold tw-text-lg">
                            <?php echo _l('leads_summary'); ?>
                        </h4>
                        <div class="tw-flex tw-flex-wrap tw-flex-col lg:tw-flex-row tw-w-full tw-gap-3 lg:tw-gap-6">
                            <?php
                           foreach ($summary as $status) { ?>
                            <div
                                class="lg:tw-border-r lg:tw-border-solid lg:tw-border-neutral-300 tw-flex-1 tw-flex tw-items-center last:tw-border-r-0">
                                <span class="tw-font-semibold tw-mr-3 rtl:tw-ml-3 tw-text-lg">
                                    <?php
                                          if (isset($status['percent'])) {
                                              echo '<span data-toggle="tooltip" data-title="' . $status['total'] . '">' . $status['percent'] . '%</span>';
                                          } else {
                                              // Is regular status
                                              echo $status['total'];
                                          }
                                       ?>
                                </span>
                                <span style="color:<?php echo e($status['color']); ?>"
                                    class="<?php echo isset($status['junk']) || isset($status['lost']) ? 'text-danger' : ''; ?>">
                                    <?php echo e($status['name']); ?>
                                </span>
                            </div>
                            <?php } ?>
                        </div>

                    </div> -->
                </div>
                <div class="<?php echo $isKanBan ? '' : 'panel_s' ; ?>">
                    <div class="<?php echo $isKanBan ? '' : 'panel-body' ; ?>">
                        <div class="tab-content">
                            <?php
                        if ($isKanBan) { ?>
                            <div class="active kan-ban-tab" id="kan-ban-tab" style="overflow:auto;">
                                <div class="kanban-leads-sort">
                                    <span class="bold"><?php echo _l('leads_sort_by'); ?>: </span>
                                    <a href="#" onclick="leads_kanban_sort('dateadded'); return false"
                                        class="dateadded">
                                        <?php if (get_option('default_leads_kanban_sort') == 'dateadded') {
                            echo '<i class="kanban-sort-icon fa fa-sort-amount-' . strtolower(get_option('default_leads_kanban_sort_type')) . '"></i> ';
                        } ?><?php echo _l('leads_sort_by_datecreated'); ?>
                                    </a>
                                    |
                                    <a href="#" onclick="leads_kanban_sort('leadorder');return false;"
                                        class="leadorder">
                                        <?php if (get_option('default_leads_kanban_sort') == 'leadorder') {
                            echo '<i class="kanban-sort-icon fa fa-sort-amount-' . strtolower(get_option('default_leads_kanban_sort_type')) . '"></i> ';
                        } ?><?php echo _l('leads_sort_by_kanban_order'); ?>
                                    </a>
                                    |
                                    <a href="#" onclick="leads_kanban_sort('lastcontact');return false;"
                                        class="lastcontact">
                                        <?php if (get_option('default_leads_kanban_sort') == 'lastcontact') {
                            echo '<i class="kanban-sort-icon fa fa-sort-amount-' . strtolower(get_option('default_leads_kanban_sort_type')) . '"></i> ';
                        } ?><?php echo _l('leads_sort_by_lastcontact'); ?>
                                    </a>
                                </div>
                                <div class="row">
                                    <div class="container-fluid leads-kan-ban">
                                        <div id="kan-ban"></div>
                                    </div>
                                </div>
                            </div>
                            <?php }
                             else { ?>
                    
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
                                                        <?php echo _l('Visit No'); ?>
                                                    </th>
                                                    <th>
                                                        <?php echo _l('Month'); ?>
                                                    </th>
                                                    <th>
                                                        <?php echo _l('Week No'); ?>
                                                    </th>
                                                    <th>
                                                        <?php echo _l('Customer'); ?>
                                                    </th>
                                                    <th>
                                                        <?php echo _l('Sector'); ?>
                                                    </th>
                                                    <th>
                                                        <?php echo _l('Time From'); ?>
                                                    </th>
                                                    <th>
                                                        <?php echo _l('Time To'); ?>
                                                    </th>
                                                    <th>
                                                        <?php echo _l('Visit Type'); ?>
                                                    </th>
                                                    <th>
                                                        <?php echo _l('Previous Visit No'); ?>
                                                    </th>
                                                    <th>
                                                        <?php echo _l('Date'); ?>
                                                    </th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php foreach ($visit_plans as $key=> $plan) { ?>
                                                   <tr>
                                                        <td>
                                                            <?php echo e($key+1); ?>
                                                        </td>
                                                    <td>
                                                        <a
                                                        href="<?php echo admin_url(); ?>VisitPlans/view/<?php echo e($plan['id']); ?>">
                                                            <?php echo e($plan['visit_no']); ?>
                                                        </a>
                                                            <div class="row-options">
                                                                <?php if (staff_can('view',  'visit_plans')) { ?>
                                                                <a href="<?php echo admin_url(); ?>VisitPlans/view/<?php echo e($plan['id']); ?>" class="view-item-group">
                                                                    <?php echo _l('view'); ?>
                                                                </a>
                                                                <?php } ?>
                                                                <?php if (staff_can('edit',  'visit_plans')) { ?>
                                                                | <a href="<?php echo admin_url(); ?>VisitPlans/visitplan/<?php echo e($plan['id']); ?>" class="edit-item-group">
                                                                    <?php echo _l('edit'); ?>
                                                                </a>
                                                                <?php } ?>
                                                                <?php if (staff_can('delete',  'visit_plans')) { ?>
                                                                | <a href="<?php echo admin_url(); ?>VisitPlans/delete_plan/<?php echo e($plan['id']); ?>"
                                                                    class="delete-item-group _delete text-danger">
                                                                    <?php echo _l('delete'); ?>
                                                                </a>
                                                                <?php } ?>
                                                            </div>
                                                    </td>
                                                        <td>
                                                            <?php echo e($plan['month']); ?>
                                                        </td>
                                                        <td>
                                                            <?php echo e($plan['week_no']); ?>
                                                        </td>
                                                        <td>
                                                             <a
                                                                href="<?php echo admin_url(); ?>clients/client/<?php echo e($plan['customer_id']); ?>">
                                                                <?php echo e($plan['customer_name']); ?>
                                                            </a>
                                                        </td>
                                                        <td>
                                                            <?php echo e($plan['sector_name']); ?>
                                                        </td>
                                                        <td>
                                                            <?php
                                     
                                                                $timeObject = new DateTime($plan['time_from']);
                                                                $timeFrom=$timeObject->format('h:i A');
                                                                echo $timeFrom;
                                                            ?>
                                                        </td>
                                                        <td>
                                                            <?php
                                     
                                                                $timeObject = new DateTime($plan['time_to']);
                                                                $timeTo=$timeObject->format('h:i A');
                                                                echo $timeTo;
                                                            ?>
                                                        </td>
                                                        <td>
                                                            <?php 
                                                                if($plan['visit_type'] == '1'){
                                                                    $visitType = "Follow Up";
                                                                }
                                                                else if($plan['visit_type'] == '2'){
                                                                    $visitType = "Negotiation";
                                                                }
                                                                else if($plan['visit_type'] == '3'){
                                                                    $visitType = "New";
                                                                }
                                                                else if($plan['visit_type'] == '4'){
                                                                    $visitType = "Existing";
                                                                }
                                                                else if($plan['visit_type'] == '5'){
                                                                    $visitType = "Order";
                                                                }
                                                                else if($plan['visit_type'] == '6'){
                                                                    $visitType = "Complaint";
                                                                }
                                                            ?>    
                                                            <?php echo e($visitType); ?>
                                                        </td>
                                                        <td>
                                                            <!-- <?php echo e($plan['previous_visit_no']); ?> -->
                                                             <?php if($plan['previous_visit_plan_id']){ 
                                                                ?>
                                                             <?php
                                                                    $dateTime = new DateTime($plan['previous_visit_date']); 
                                                             ?>
                                                                    <?php echo 'Visit Plan No. '.$plan['previous_visit_no'].' ( Date: '.$dateTime->format('d.m.Y').' )' ?>
                                                            <?php }
                                                            else{  ?>
                                                                 <?php echo '' ?>
                                                          <?php  } ?>
                                                        </td>
                                                        <td>
                                                              <?php
                                                                    $dateTime = new DateTime($plan['date']);
                                                               ?>                                 
                                                                <?php  echo e($dateTime->format('d.m.Y')); ?>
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


                            <?php } ?>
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
var openFiscalYearID = '<?php echo e($fiscal_year_id); ?>';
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