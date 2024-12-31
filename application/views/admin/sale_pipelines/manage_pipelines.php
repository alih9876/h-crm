<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<?php init_head(); ?>
<div id="wrapper">
    <div class="content">
        <div class="row">
            <div class="col-md-12">
                <div class="_buttons tw-mb-2 sm:tw-mb-4">
                
                    <?php if (staff_can('create',  'sale_pipelines')) { ?>
                        <a href="#sale_pipeline_modal" data-toggle="modal" class="btn btn-primary pull-left display-block mright5">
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
                                                        <?php echo _l('Quarter'); ?>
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
                                                            <?php echo e($pipeline['quarter']); ?>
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




                <!-- Product Category Modal -->
                    <div class="modal fade" id="sale_pipeline_modal" tabindex="-1" role="dialog" aria-labelledby="product_modal_label">
                        <div class="modal-dialog" role="document">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                        <span aria-hidden="true">&times;</span>
                                    </button>
                                    <h4 class="modal-title" id="sale_pipeline_modal_label"><?php echo _l('New SalePipeline'); ?></h4>
                                </div>
                                <?php echo form_open($this->uri->uri_string().'/sale_pipeline', ['id' => 'sale_pipeline_form']); ?>
                                <div class="modal-body">
                                <div class="form-group">
                                        <?php echo render_input('quarter', 'Quarter', isset($sale_pipeline) ? $sale_pipeline->quarter : '', 'text'); ?>
                                </div>


                                <div class="form-group">
                                    <?php echo render_input('budget_target', 'Budget Target', isset($sale_pipeline) ? $sale_pipeline->budget_target : '', 'number'); ?>
                                          

                                </div>


                                <div class="form-group">
                                    <?php echo render_input('achieved', 'Achieved', isset($sale_pipeline) ? $sale_pipeline->achieved : '', 'number'); ?>
                                          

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
        quarter: 'required',
        budget_target: 'required',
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