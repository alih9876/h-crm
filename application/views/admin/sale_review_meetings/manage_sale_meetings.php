<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<?php init_head(); ?>

<div id="wrapper">
    <div class="content">
        <div class="row">
            <div class="col-md-12">
                <div class="_buttons tw-mb-2 sm:tw-mb-4 ">
                    <?php if (staff_can('create', 'sale_review_meetings')) { ?>
                        <a href="<?php echo admin_url('SaleReviewMeetings/salereviewmeeting'); ?>"
                            class="btn btn-primary pull-left display-block mright5">
                            <i class="fa-regular fa-plus tw-mr-1"></i>
                            <?php echo _l('New Sale Review Meeting'); ?>
                        </a>
                    <?php } ?>


                    <form align="right" method="get" action="<?= admin_url('SaleReviewMeetings/filter_index') ?>">
                        <label for="completion_status">Completion Status:</label>
                        <select name="completion_status" id="completion_status" onchange="this.form.submit()">
                            <option value="">All</option>
                            <option value="Open" <?= (isset($_GET['completion_status']) && $_GET['completion_status'] == 'Open') ? 'selected' : '' ?>>Open</option>
                            <option value="Closed" <?= (isset($_GET['completion_status']) && $_GET['completion_status'] == 'Closed') ? 'selected' : '' ?>>Closed</option>
                            <option value="Overdue" <?= (isset($_GET['completion_status']) && $_GET['completion_status'] == 'Overdue') ? 'selected' : '' ?>>Overdue</option>
                        </select>
                    </form>
                    <div class="clearfix"></div>
                </div>

                   

                <div class="<?php echo $isKanBan ? '' : 'panel_s'; ?>">
                    <div class="<?php echo $isKanBan ? '' : 'panel-body'; ?>">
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
                                                            <th style="min-width:16rem; position:sticky; left:0;z-index:9;">
                                                                <?php echo _l('Action'); ?>
                                                            </th>
                                                            <th style="min-width:6rem; position:sticky; left:16rem;z-index:9;">
                                                                <?php echo _l('Date'); ?>
                                                            </th>
                                                            <!-- <th style="min-width:6rem; position:sticky; left:22rem;">
                                                                <?php echo _l('Officer Concerned'); ?>
                                                            </th> -->
                                                            <th style="min-width:6rem;">
                                                                <?php echo _l('Deadline'); ?>
                                                            </th>
                                                            <th style="min-width:6rem;">
                                                                <?php echo _l('Rev Deadline'); ?>
                                                            </th>
                                                            <th>
                                                                <?php echo _l('Completion Status'); ?>
                                                            </th>
                                                         
                                                                <?php
                                                                    if (!empty($sale_meeting_updates_data['dates'])) {
                                                                        foreach ($sale_meeting_updates_data['dates'] as $date) {
                                                                            $formatted_date = (new DateTime($date))->format('d/m/Y');
                                                                            ?>
                                                                            <th><?php echo _l('Update on ' . $formatted_date); ?></th>
                                                                            <?php
                                                                        }
                                                                    }
                                                                ?>      
                                                         
                                                            <!-- <th><?php echo _l('Update on 27/11/2024'); ?></th>
                                                            <th><?php echo _l('Update on 19/11/2024'); ?></th>
                                                            <th><?php echo _l('Update on 11/11/2024'); ?></th>
                                                            <th><?php echo _l('Update on 04/11/2024'); ?></th>
                                                            <th><?php echo _l('Update on 28/10/2024'); ?></th>
                                                            <th><?php echo _l('Update on 28/10/2024'); ?></th>
                                                            <th><?php echo _l('Update on 24/10/2024'); ?></th>
                                                            <th><?php echo _l('Update on 14/10/2024'); ?></th>
                                                            <th><?php echo _l('Update on 07/10/2024'); ?></th>
                                                            <th><?php echo _l('Update on 30/09/2024'); ?></th>
                                                            <th><?php echo _l('Update on 26/09/2024'); ?></th>
                                                            <th><?php echo _l('Update on 18/09/2024'); ?></th>
                                                            <th><?php echo _l('Update on 09/09/2024'); ?></th>
                                                            <th><?php echo _l('Update on 03/09/2024'); ?></th>
                                                            <th><?php echo _l('Update on 05/08/2024'); ?></th>
                                                            <th><?php echo _l('Update on 05/08/2025'); ?></th> -->
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <?php foreach ($sale_meetings as $key => $sale_meeting) { ?>
                                                            <tr>
                                                                <td>
                                                                    <?php echo e($key + 1); ?>
                                                                </td>
                                                                <td
                                                                    style="min-width:16rem; position:sticky; left:0; background: white !important;">
                                                                    <a
                                                                        href="<?php echo admin_url(); ?>SaleReviewMeetings/view/<?php echo e($sale_meeting['id']); ?>">
                                                                        <?php
                                                                        $decodedString = html_entity_decode($sale_meeting['action']);
                                                                        $plainText = strip_tags($decodedString);
                                                                        $formattedText = wordwrap($plainText, 120, "\n", true);
                                                                        ?>
                                                                        <?php echo e($formattedText); ?>
                                                                    </a>
                                                                    <div class="row-options">
                                                                        <?php if (staff_can('view', 'sale_review_meetings')) { ?>
                                                                            <a href="<?php echo admin_url(); ?>SaleReviewMeetings/view/<?php echo e($sale_meeting['id']); ?>"
                                                                                class="view-item-group">
                                                                                <?php echo _l('view'); ?>
                                                                            </a>
                                                                        <?php } ?>
                                                                        <?php if (staff_can('edit', 'sale_review_meetings')) { ?>
                                                                            | <a href="<?php echo admin_url(); ?>SaleReviewMeetings/salereviewmeeting/<?php echo e($sale_meeting['id']); ?>"
                                                                                class="edit-item-group">
                                                                                <?php echo _l('edit'); ?>
                                                                            </a>
                                                                        <?php } ?>
                                                                        <?php if (staff_can('delete', 'sale_review_meetings')) { ?>
                                                                            | <a href="<?php echo admin_url(); ?>SaleReviewMeetings/delete_sale_meeting/<?php echo e($sale_meeting['id']); ?>"
                                                                                class="delete-item-group _delete text-danger">
                                                                                <?php echo _l('delete'); ?>
                                                                            </a>
                                                                        <?php } ?>
                                                                        <?php if (staff_can('edit', 'sale_review_meeting_updates') || staff_can('create', 'sale_review_meeting_updates')) { ?>
                                                                        |   <a href="#sale_review_meeting_update_modal_<?php echo $sale_meeting['id'] ?>"
                                                                                data-toggle="modal" class="edit-item-group">
                                                                                <i class="fa-regular fa-plus tw-mr-1"></i>
                                                                                <?php echo _l('Add Update'); ?>
                                                                            </a>

                                                                            
                                                                        <?php } ?>
                                                                    </div>
                                                                </td>
                                                                <td style="min-width:6rem; position:sticky; left:16rem; background: white !important;">
                                                                    <?php
                                                                    $dateTime = new DateTime($sale_meeting['date']);
                                                                    ?>                                 
                                                                    <?php echo e($dateTime->format('d-M-Y')); ?>
                                                                </td>
                                                                <!-- <td style="min-width:6rem; position:sticky; left:22rem; background: white !important; ">
                                                                    <?php echo e($sale_meeting['member_first_name'] . ' ' . $sale_meeting['member_last_name']); ?>
                                                                </td> -->
                                                                <td>
                                                                    <?php
                                                                    if ($sale_meeting['deadline']) {
                                                                        $dateTime = new DateTime($sale_meeting['deadline']);
                                                                        echo e($dateTime->format('d-M-Y'));
                                                                        } else {
                                                                        echo e('');
                                                                        }
                                                                    ?>
                                                                </td>
                                                                <td>
                                                                    <?php
                                                                    if ($sale_meeting['rev_deadline']) {
                                                                        $dateTime = new DateTime($sale_meeting['rev_deadline']);
                                                                        echo e($dateTime->format('d-M-Y'));
                                                                        } else {
                                                                        echo e('');
                                                                        }
                                                                    ?>
                                                                </td>
                                                                <?php
                                                                $status = $sale_meeting['completion_status'];
                                                                $bgClass = "";
                                                                if ($status == "Closed") {
                                                                    $bgClass = "tw-bg-success-500";
                                                                    } elseif ($status == "Overdue") {
                                                                    $bgClass = "tw-bg-danger-500";
                                                                    } elseif ($status == "Open") {
                                                                    $bgClass = "tw-bg-warning-500";
                                                                    } else {
                                                                    $bgClass = "tw-bg-warning-500";
                                                                    }
                                                                ?>
                                                                <td style="color: white !important; display: flex;justify-content: center;align-items: center;"
                                                                    class="<?php echo $bgClass; ?>">
                                                                    <?php echo e($sale_meeting['completion_status']); ?>
                                                                </td>

                                                                <?php
                                                                    // Display updates for each date column
                                                                    if (!empty($sale_meeting_updates_data['dates'])) {
                                                                        foreach ($sale_meeting_updates_data['dates'] as $date) {
                                                                            ?>
                                                                          
                                                                            <td style="padding:8px; vertical-align:top">
                                                                            <?php
                                                                                if (isset($sale_meeting_updates_data['updates'][$sale_meeting['id']][$date])) {
                                                                                    $updates = $sale_meeting_updates_data['updates'][$sale_meeting['id']][$date];
                                                                                    foreach ($updates as $index => $update) {
                                                                                        $update_number = $index + 1;
                                                                                        ?>
                                                                                        <div style="border: 1px solid #ddd;margin-bottom: 4px;padding: 6px; border-radius: 4px;background-color: #f9f9f9;" >
                                                                                            <strong>Update <?php echo $update_number; ?>:</strong> 
                                                                                            <?php echo e($update); ?>
                                                                                        </div>
                                                                                        <?php
                                                                                    }
                                                                                }
                                                                            ?>
                                                                            </td>
                                                                            <?php
                                                                        }
                                                                    }
                                                                ?>


                                                                <!-- <?php
                                                                    // Display updates for each date column
                                                                    if (!empty($sale_meeting_updates_data['dates'])) {
                                                                        foreach ($sale_meeting_updates_data['dates'] as $date) {
                                                                            ?>
                                                                          
                                                                            <td >
                                                                                <?php
                                                                                if (isset($sale_meeting_updates_data['updates'][$sale_meeting['id']][$date])) {
                                                                                    foreach ($sale_meeting_updates_data['updates'][$sale_meeting['id']][$date] as $index => $update) {
                                                                                        echo e($update);
                                                                                        if ($index < count($sale_meeting_updates_data['updates'][$sale_meeting['id']][$date]) - 1) {
                                                                                            echo '<br>';
                                                                                        }
                                                                                    }
                                                                                }
                                                                                ?>
                                                                            </td>
                                                                            <?php
                                                                        }
                                                                    }
                                                                ?> -->

                                                                <!-- <td></td>
                                                                <td></td>
                                                                <td></td>
                                                                <td></td>
                                                                <td></td>
                                                                <td></td>
                                                                <td></td>
                                                                <td></td>
                                                                <td></td>
                                                                <td></td>
                                                                <td></td>
                                                                <td></td>
                                                                <td></td>
                                                                <td></td>
                                                                <td></td>
                                                                <td></td>                                   -->
                                                            </tr>
                                                            <!-- Sale Meeting Update Modal -->
                                                                            <div class="modal fade"
                                                                                class="sale_review_meeting_update_modal_class"
                                                                                id="sale_review_meeting_update_modal_<?php echo $sale_meeting['id'] ?>"
                                                                                tabindex="-1" role="dialog"
                                                                                aria-labelledby="sale_review_meeting_update_modal_label">
                                                                                <div class="modal-dialog" role="document">
                                                                                    <div class="modal-content">
                                                                                        <div class="modal-header">
                                                                                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                                                                <span aria-hidden="true">&times;</span>
                                                                                            </button>
                                                                                            <h4 class="modal-title" id="sale_review_meeting_update_modal_label">
                                                                                                <?php echo _l('New Meeting Update'); ?>
                                                                                            </h4>
                                                                                        </div>
                                                                                    <?php echo form_open($this->uri->uri_string() . '/sale_review_meeting_update', ['id' => 'sale_review_meeting_update_form_' . $sale_meeting['id'] , 'class' => 'sale_review_meeting_update_form']); ?>
                                                                                    <div class="modal-body">
                                                                                        <div class="form-group">
                                                                                            <?php echo render_input('sale_review_meeting_id', '', $sale_meeting['id'], 'hidden'); ?>
                                                                                        </div>
                                                                                        <div class="form-group">
                                                                                            <?php echo render_date_input('date', 'Date', _d(date('Y-m-d'))); ?>
                                                                                        </div>
                                                                                        <br>
                                                                                        <br>
                                                                                        <div class="form-group">
                                                                                            <?php echo render_textarea('update_detail', 'Update Detail', ''); ?>
                                                                                        </div>
                                                                                    </div>
                                                                                    <div class="modal-footer">
                                                                                        <button type="button" class="btn btn-default clear_data"
                                                                                            data-dismiss="modal">
                                                                                            <?php echo _l('close'); ?>
                                                                                        </button>
                                                                                        <button type="submit" class="btn btn-primary">
                                                                                            <?php echo _l('submit'); ?>
                                                                                        </button>
                                                                                    </div>
                                                                                    <?php echo form_close(); ?>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                            <!-- Sale Meeting Update Modal -->
                                                        <?php } ?>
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


    // appValidateForm($('form'), {
    //     date: 'required',
    //     update_detail: 'required',
    // });


    appValidateForm($('.sale_review_meeting_update_form'), {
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