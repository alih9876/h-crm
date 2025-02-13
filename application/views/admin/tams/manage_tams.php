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
                                                        <?php echo _l('Segment'); ?>
                                                    </th>
                                                    <th>
                                                        <?php echo _l('Description'); ?>
                                                    </th>
                                                    <th>
                                                        <?php echo _l('Quantity'); ?>
                                                    </th>
                                                    <th>
                                                        <?php echo _l('TAM Mn (PKR)'); ?>
                                                    </th>
                                                    <th>
                                                        <?php echo _l('Materialization of Orders'); ?>
                                                    </th>
                                                    <th>
                                                        <?php echo _l('Success'); ?>
                                                    </th>
                                                    <th>
                                                        <?php echo _l('HMC Share (Mn) (PKR)'); ?>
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
                                                        <?php
                                                            if($tam['segment_code']){
                                                                echo e($tam['segment_name'].' ('.$tam['segment_code'].')'); 
                                                            }
                                                            else{
                                                                echo e($tam['segment_name']); 
                                                            }

                                                        
                                                         ?>
                                                    </span>
                                                    </td>

                                                    <td>
                                                    <span>
                                                    <?php echo e($tam['description']); ?>
                                                    </span>
                                                    </td>

                                                    <td>
                                                    <span>
                                                    <?php echo e($tam['quantity']); ?>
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
                        <div class="modal-dialog modal-xl" role="document">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                        <span aria-hidden="true">&times;</span>
                                    </button>
                                    <h4 class="modal-title" id="sale_pipeline_modal_label"><?php echo _l('New Total Available Market (TAM)'); ?></h4>
                                </div>
                                <?php echo form_open($this->uri->uri_string().'/tam', ['id' => 'tam_form']); ?>
                            <div class="modal-body-tam overflow-auto">
                                

                                <!-- <div class="f_client_id">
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
                                </div> -->



                        
                                <!-- <div class="form-group select-placeholder projects-wrapper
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
                                </div> -->

                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group-tam">
                                                <label for="customer_id"
                                                ><?php echo _l('Customer'); ?></label>
                                                <select id="customer_id" name="customer_id" data-live-search="true" data-width="100%"
                                                    class="selectpicker"
                                                    data-none-selected-text="<?php echo _l('dropdown_non_selected_tex'); ?>">
                                                    <?php $selected = (isset($tam) ? $tam->customer_id : '');
                                                     ?>
                                                     <option value=""><?php echo _l('----Select Customer----'); ?></option>
                                                     <?php 
                                                    foreach ($customers as $key => $cust) { ?>
                                                    <option value="<?php echo $cust['userid'] ?>"
                                                    <?php if ($selected == $cust['userid']) {
                                                        echo 'selected';
                                                    } ?>
                                                    ><?php echo $cust['company'] ?></option>
                                                        <?php  }  ?>
                                                    </select>
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="form-group-tam">
                                                <label for="product_segment_id"
                                                ><?php echo _l('Product Segment'); ?></label>
                                                <select id="product_segment_id" name="product_segment_id" data-live-search="true" data-width="100%"
                                                    class="selectpicker"
                                                    data-none-selected-text="<?php echo _l('dropdown_non_selected_tex'); ?>">
                                                    <?php $selected = (isset($tam) ? $tam->product_segment_id : '');
                                                     ?>
                                                     <option value=""><?php echo _l('----Select Segment----'); ?></option>
                                                     <?php 
                                                    foreach ($product_segments as $key => $segment) {
                                                        if($segment['code']){
                                                            $segmentName = $segment['name'].' ('.$segment['code'].')';
                                                        }
                                                        else{
                                                            $segmentName = $segment['name'];
                                                        }

                                                        ?>
                                                    <option value="<?php echo $segment['id'] ?>"
                                                    <?php if ($selected == $segment['id']) {
                                                        echo 'selected';
                                                    } ?>
                                                    ><?php echo $segmentName ?></option>
                                                        <?php  }  ?>
                                                </select>
                                        </div>
                                    </div>
                                </div>











<div class="row">
    <div class="col-md-12">
        <div class="attendees-wrapper">
            <div class="tams-list">
   
                <!-- Template row that will be cloned -->
                <div class="tam-row" data-row="0">
                    <hr style="border: none;
    height: 2px;
    background-color: #007bff;
    box-shadow: 0 2px 4px rgba(0, 0, 0, 0.2);
    margin: 10px 0;">
    <br>
                    <div class="row">
                        <div class="col-md-3">
                            <div class="form-group-tam">
                                <label for="description"><?php echo _l('Description'); ?></label>
                                <input class="form-control" type="text" name="description[]" id="description" value="<?php echo isset($tam) ? $tam->description : '' ?>">
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="form-group-tam">
                                <label for="quantity"><?php echo _l('Quantity'); ?></label>
                                <input class="form-control" type="text" name="quantity[]" id="quantity" value="<?php echo isset($tam) ? $tam->quantity : '' ?>">
                            </div>
                        </div>

                        <div class="col-md-2">
                            <div class="form-group-tam">
                                <label for="tam" title="<?php echo _l('Mn Pkr'); ?>"><?php echo _l('TAM'); ?></label>
                                <input class="form-control" type="number" name="tam[]" id="tam" value="<?php echo isset($tam) ? $tam->tam : '' ?>">
                            </div>
                        </div>


                        <div class="col-md-2">
                            <div class="form-group-tam">
                                <label for="chances_of_orders" title="<?php echo _l('Chances to be pop in market'); ?>"><?php echo _l('Orders materialization'); ?></label>
                                <input class="form-control" type="number" name="chances_of_orders[]" id="chances_of_orders" value="<?php echo isset($tam) ? $tam->chances_of_orders : '' ?>">
                            </div>
                        </div>



                        <div class="col-md-2">
                            <div class="form-group-tam">
                                <label for="success_chances_hmc" title="<?php echo _l('Chances HMC may win'); ?>"><?php echo _l('Success'); ?></label>
                                <input class="form-control" type="number" name="success_chances_hmc[]" id="success_chances_hmc" value="<?php echo isset($tam) ? $tam->success_chances_hmc : '' ?>">
                            </div>
                        </div>



                       
                    </div>

                  

                    <div class="row">
                        <div class="col-md-2">
                            <div class="form-group-tam">
                                <label for="hmc_share" title="<?php echo _l('if wins, how much'); ?>"><?php echo _l('HMC Share'); ?></label>
                                <input class="form-control" type="number" name="hmc_share[]" id="hmc_share" value="<?php echo isset($tam) ? $tam->hmc_share : '' ?>">
                            </div>
                        </div>

                        <div class="col-md-2">
                            <div class="form-group-tam">
                                <label for="back_up" title="<?php echo _l('Mn Pkr'); ?>"><?php echo _l('Backup'); ?></label>
                                <input class="form-control" type="number" name="back_up[]" id="back_up" value="<?php echo isset($tam) ? $tam->back_up : '' ?>">
                            </div>
                        </div>


                        <div class="col-md-2">
                            <div class="form-group-tam">
                                <label for="lost" title="<?php echo _l('Mn Pkr'); ?>"><?php echo _l('Lost'); ?></label>
                                <input class="form-control" type="number" name="lost[]" id="lost" value="<?php echo isset($tam) ? $tam->lost : '' ?>">
                            </div>
                        </div>



                        <div class="col-md-3">
                            <div class="form-group-tam">
                                <label for="remarks" title=""><?php echo _l('Remarks'); ?></label>
                                <input class="form-control" type="text" name="remarks[]" id="remarks" value="<?php echo isset($tam) ? $tam->remarks : '' ?>">
                            </div>
                        </div>


                
                        <div class="col-md-2">
                            <div class="form-group-tam">
                                <label class="control-label">&nbsp;</label><br/>
                                <button type="button" class="btn btn-success add-tam">
                                    <i class="fa fa-plus"></i>
                                </button>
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


 $(document).ready(function () {
    $(document).on('click', '.add-tam', function() {
        var newGroup = $('<div class="attendee-group"></div>');
        var newRow = `
            <div class="row tam-row">
                <hr style= "border: none;
    height: 2px;
    background-color: #007bff;
    box-shadow: 0 2px 4px rgba(0, 0, 0, 0.2);
    margin: 10px 0;">
                
                <br>
                <div class="row">
                        <div class="col-md-3">
                            <div class="form-group-tam">
                                <label for="description"><?php echo _l('Description'); ?></label>
                                <input class="form-control" type="text" name="description[]" id="description" value="">
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="form-group-tam">
                                <label for="quantity"><?php echo _l('Quantity'); ?></label>
                                <input class="form-control" type="text" name="quantity[]" id="quantity" value="">
                            </div>
                        </div>

                        <div class="col-md-2">
                            <div class="form-group-tam">
                                <label for="tam" title="<?php echo _l('Mn Pkr'); ?>"><?php echo _l('TAM'); ?></label>
                                <input class="form-control" type="number" name="tam[]" id="tam" value="">
                            </div>
                        </div>


                        <div class="col-md-2">
                            <div class="form-group-tam">
                                <label for="chances_of_orders" title="<?php echo _l('Chances to be pop in market'); ?>"><?php echo _l('Orders materialization'); ?></label>
                                <input class="form-control" type="number" name="chances_of_orders[]" id="chances_of_orders" value="">
                            </div>
                        </div>



                        <div class="col-md-2">
                            <div class="form-group-tam">
                                <label for="success_chances_hmc" title="<?php echo _l('Chances HMC may win'); ?>"><?php echo _l('Success'); ?></label>
                                <input class="form-control" type="number" name="success_chances_hmc[]" id="success_chances_hmc" value="">
                            </div>
                        </div>              
                </div>




                <div class="row">
                        <div class="col-md-2">
                            <div class="form-group-tam">
                                <label for="hmc_share" title="<?php echo _l('if wins, how much'); ?>"><?php echo _l('HMC Share'); ?></label>
                                <input class="form-control" type="number" name="hmc_share[]" id="hmc_share" value="">
                            </div>
                        </div>

                        <div class="col-md-2">
                            <div class="form-group-tam">
                                <label for="back_up" title="<?php echo _l('Mn Pkr'); ?>"><?php echo _l('Backup'); ?></label>
                                <input class="form-control" type="number" name="back_up[]" id="back_up" value="">
                            </div>
                        </div>


                        <div class="col-md-2">
                            <div class="form-group-tam">
                                <label for="lost" title="<?php echo _l('Mn Pkr'); ?>"><?php echo _l('Lost'); ?></label>
                                <input class="form-control" type="number" name="lost[]" id="lost" value="">
                            </div>
                        </div>



                        <div class="col-md-3">
                            <div class="form-group-tam">
                                <label for="remarks" title=""><?php echo _l('Remarks'); ?></label>
                                <input class="form-control" type="text" name="remarks[]" id="remarks" value="">
                            </div>
                        </div>


                
                        <div class="col-md-2">
                            <div class="form-group-tam">
                                <label>&nbsp;</label><br>
                                <button type="button" class="btn btn-danger remove-tam me-2">
                                    <i class="fa fa-minus"></i>
                                </button>
                                <button type="button" class="btn btn-success add-tam">
                                    <i class="fa fa-plus"></i>
                                </button>
                            </div>
                        </div>
                </div>

            </div>
        `;
        
        newGroup.html(newRow);
        $('.tams-list').append(newGroup);
        
        // Initialize selectpicker for new row
        newGroup.find('.selectpicker').selectpicker();
    });

  
    $(document).on('click', '.remove-tam', function() {
        var totalRows = $('.tam-row').length;
        if(totalRows > 1) { // Only allow remove if there's more than one row
            $(this).closest('.tam-row').remove();
        }
    });



    // // Initialize Bootstrap Select
    // $('.selectpicker').selectpicker();


    //  // Add new row
    //  $(document).on('click', '.add-tam', function() {
    //     var template = $('.tam-row.template').clone();
    //     template.removeClass('template').show();
        
    //     // Update row number
    //     var newRowNum = $('.tam-row:visible').length;
    //     template.attr('data-row', newRowNum);
        
    //     // Add before the template
    //     $(this).closest('.row').before(template);
        
    //     // Reinitialize Bootstrap Select
    //     template.find('.selectpicker').selectpicker();
    // });


    //  // Remove row
    //  $(document).on('click', '.remove-tam', function() {
    //     $(this).closest('.tam-row').remove();
    // });




 




     // Form validation
     var form = $('form');
    var originalValidateFunction = form.validate().settings.submitHandler;

    form.validate({
        submitHandler: function(form) {
            var isValid = true;
            
            // Validate each tam row
            $('.tam-row').each(function() {
                // var staffId = $(this).find('select[name="staff_id[]"]').val();
                // var status = $(this).find('select[name="attendee_status[]"]').val();

                var description = $(this).find('input[name="description[]"]').val();
                var tam = $(this).find('input[name="tam[]"]').val();
                var chances_of_orders = $(this).find('input[name="chances_of_orders[]"]').val();
                var success_chances_hmc = $(this).find('input[name="success_chances_hmc[]"]').val();


                if (!description || !tam || !chances_of_orders || !success_chances_hmc) {
                    alert('Please fill in all required fields ');
                    isValid = false;
                    return false;
                }
            });

            if (isValid && typeof originalValidateFunction === 'function') {
                originalValidateFunction.call(this, form);
            }
        }
    });


});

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
        // clientid: 'required',
        // project_id: 'required',
        customer_id: 'required',
        description: 'required',
        product_segment_id: 'required',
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