<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<?php init_head(); ?>
<div id="wrapper">
    <div class="content">
        <div class="row">
            <div class="col-md-12">
                <div class="_buttons tw-mb-2 sm:tw-mb-4">
                
                    <?php if (staff_can('create',  'tams')) { ?>
                        <a href="#tam_modal" data-toggle="modal" class="btn btn-primary pull-left display-block mright5">
                        <i class="fa-regular fa-plus tw-mr-1"></i>
                        <?php echo _l('New TAM'); ?>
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
                                                        <?php echo _l('Customer'); ?>
                                                    </th>
                                                    <th>
                                                        <?php echo _l('Project'); ?>
                                                    </th>
                                                    <th>
                                                        <?php echo _l('TAM Mn (PKR)'); ?>
                                                    </th>
                                                    <th>
                                                        <?php echo _l('Materialization of Orders (%) (Chances to be pop in market)'); ?>
                                                    </th>
                                                    <th>
                                                        <?php echo _l('Success (%) (chances HMC may win)'); ?>
                                                    </th>
                                                    <th>
                                                        <?php echo _l('HMC Share (Mn) (PKR) (if wins, how much)'); ?>
                                                    </th>
                                                    <th>
                                                        <?php echo _l('Backup (Mn) (PKR)'); ?>
                                                    </th>
                                                    <th>
                                                        <?php echo _l('Lost (Mn) (PKR)'); ?>
                                                    </th>
                                                    <th>
                                                        <?php echo _l('Remarks'); ?>
                                                    </th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php foreach ($tams as $key=> $tam) { ?>
                                                   <tr>
                                                        <td>
                                                            <?php echo e($key+1); ?>
                                                        </td>
                                                    <td>      
                                                            <span>
                                                            <?php echo e($tam['customer_name']); ?>
                                                            </span>
                                                     
                                                            <div class="row-options">
                                                             
                                                                <?php if (staff_can('edit',  'tams')) { ?>
                                                                | 
                                                                <a href="<?php echo admin_url(); ?>tams/tam/<?php echo e($tam['id']); ?>" class="edit-item-group">
                                                                    <?php echo _l('edit'); ?>
                                                                </a>
                                                                <?php } ?>
                                                                <?php if (staff_can('delete',  'tams')) { ?>
                                                                | <a href="<?php echo admin_url(); ?>tams/delete_tam/<?php echo e($tam['id']); ?>"
                                                                    class="delete-item-group _delete text-danger">
                                                                    <?php echo _l('delete'); ?>
                                                                </a>
                                                                <?php } ?>
                                                            </div>
                                                    </td>
                                                     
                                                    <td>
                                                    <span>
                                                    <?php echo e($tam['project_name']); ?>
                                                    </span>
                                                    </td>

                                                    <td>
                                                    <span>
                                                    <?php echo e($tam['tam'].' Mn'); ?>
                                                    </span>
                                                    </td>



                                                    <td>
                                                    <span>
                                                    <?php echo e($tam['chances_of_orders'].' %'); ?>
                                                    </span>
                                                    </td>



                                                    <td>
                                                    <span>
                                                    <?php echo e($tam['success_chances_hmc'].' %'); ?>
                                                    </span>
                                                    </td>


                                                    <td>
                                                    <span>
                                                    <?php echo e($tam['hmc_share'] ? $tam['hmc_share'].' Mn' : ''); ?>
                                                    </span>
                                                    </td>


                                                    <td>
                                                    <span>
                                                    <?php echo e($tam['backup'] ? $tam['backup'].' Mn' : ''); ?>
                                                    </span>
                                                    </td>


                                                    <td>
                                                    <span>
                                                    <?php echo e($tam['lost'] ? $tam['lost'].' Mn' : ''); ?>
                                                    </span>
                                                    </td>

                                                        
                                                    <td>
                                                    <span>
                                                    <?php echo e($tam['remarks'] ? $tam['remarks']: ''); ?>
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
                    <div class="modal fade" id="tam_modal" tabindex="-1" role="dialog" aria-labelledby="tam_modal_label">
                        <div class="modal-dialog" role="document">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                        <span aria-hidden="true">&times;</span>
                                    </button>
                                    <h4 class="modal-title" id="sale_pipeline_modal_label"><?php echo _l('New Total Available Market (TAM)'); ?></h4>
                                </div>
                                <?php echo form_open($this->uri->uri_string().'/tam', ['id' => 'tam_form']); ?>
                                <div class="modal-body">


                                <div class="f_client_id">
                                    <div class="form-group select-placeholder">
                                                <label for="clientid"
                                                    class="control-label"><?php echo _l('estimate_select_customer'); ?></label>
                                                <select id="clientid" name="clientid" data-live-search="true" data-width="100%" class="ajax-search<?php if (isset($order) && empty($order->client_id)) {
                                        echo ' customer-removed';
                                    } ?>" data-none-selected-text="<?php echo _l('dropdown_non_selected_tex'); ?>">
                                                    <?php $selected = (isset($order) ? $order->client_id : '');
                                         if ($selected == '') {
                                             $selected = (isset($customer_id) ? $customer_id: '');
                                         }
                                         if ($selected != '') {
                                             $rel_data = get_relation_data('customer', $selected);
                                             $rel_val  = get_relation_values($rel_data, 'customer');
                                             echo '<option value="' . $rel_val['id'] . '" selected>' . $rel_val['name'] . '</option>';
                                         } ?>
                                                </select>
                                    </div>
                                </div>



                        
                                <div class="form-group select-placeholder projects-wrapper
                                <?php if ((!isset($tam)) || (isset($tam) && !customer_has_projects($tam->customer_id))) 
                                    {
                                     echo (isset($customer_id) && (!isset($project_id) || !$project_id)) ? ' hide' : '';
                                    } 
                                ?>"
                                    >
                                    <label for="project_id"><?php echo _l('project'); ?></label>
                                    <div id="project_ajax_search_wrapper">
                                            <select name="project_id" id="project_id" class="projects ajax-search" data-live-search="true"
                                                        data-width="100%" data-none-selected-text="<?php echo _l('dropdown_non_selected_tex'); ?>">
                                                        <?php
                                             if (!isset($project_id)) {
                                                 $project_id = '';
                                             }
                                              if (isset($tam) && $tam->project_id) {
                                                  $project_id = $tam->project_id;
                                              }
                                              if ($project_id) {
                                                  echo '<option value="' . $project_id . '" selected>' . e(get_project_name_by_id($project_id)) . '</option>';
                                              }
                                            ?>
                                            </select>
                                    </div>
                                </div>


                                <div class="form-group">
                                    <?php echo render_input('tam', 'TAM Mn (PKR)', isset($tam) ? $tam->tam : '', 'number'); ?>
                                </div>

                     

                                <div class="form-group">
                                    <?php echo render_input('chances_of_orders', 'Materialization of Orders (%) (Chances to be pop in market)', isset($tam) ? $tam->chances_of_orders : '', 'number'); ?>
                                </div>

                            


                                <div class="form-group">
                                    <?php echo render_input('success_chances_hmc', 'Success (%) (chances HMC may win)', isset($tam) ? $tam->success_chances_hmc : '', 'number'); ?>
                                </div>


                                <div class="form-group">
                                    <?php echo render_input('hmc_share', 'HMC Share (Mn) (PKR) (if wins, how much)', isset($tam) ? $tam->hmc_share : '', 'number'); ?>
                                </div>


                                <div class="form-group">
                                    <?php echo render_input('backup', 'Backup (Mn) (PKR)', isset($tam) ? $tam->backup : '', 'number'); ?>
                                </div>



                                <div class="form-group">
                                    <?php echo render_input('lost', 'Lost (Mn) (PKR)', isset($tam) ? $tam->lost : '', 'number'); ?>
                                </div>


                                <div class="form-group">
                                    <?php echo render_textarea('remarks', 'Remarks', isset($tam) ? $tam->remarks : ''); ?>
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

<?php $this->load->view('admin/tams/items/item'); ?>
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
        clientid: 'required',
        project_id: 'required',
        tam :'required',
        chances_of_orders :'required',
        success_chances_hmc :'required',
    });

    

});


$(document).ready(function() {
    $("#tam_modal").find('input[type=text],input[type=number], textarea,select').val('');
    // Clear input fields when modal is closed
    $('#tam_modal').on('hidden.bs.modal', function () {
        $(this).find('input[type=text],input[type=number], textarea,select').val('');
    });

 
});

</script>
</body>

</html>