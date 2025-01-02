<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<?php init_head(); ?>
<div id="wrapper">
    <div class="content">
        <div class="row">
            <div class="col-md-12">
                <div class="_buttons tw-mb-2 sm:tw-mb-4">
                
                    <?php if (staff_can('create',  'challenges')) { ?>
                        <a href="#challenge_modal" data-toggle="modal" class="btn btn-primary pull-left display-block mright5">
                        <i class="fa-regular fa-plus tw-mr-1"></i>
                        <?php echo _l('New Challenge'); ?>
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
                                                        <?php echo _l('Product'); ?>
                                                    </th>
                                                    <th>
                                                        <?php echo _l('Sector'); ?>
                                                    </th>
                                                    <th>
                                                        <?php echo _l('Challenge Type'); ?>
                                                    </th>
                                                    <th>
                                                        <?php echo _l('HMC Cost'); ?>
                                                    </th>
                                                    <th>
                                                        <?php echo _l('Market Price'); ?>
                                                    </th>
                                                    <th>
                                                        <?php echo _l('Reason'); ?>
                                                    </th>
                                                    <th>
                                                        <?php echo _l('Outcome'); ?>
                                                    </th>
                                                  
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php foreach ($challenges as $key=> $ch) { ?>
                                                   <tr>
                                                        <td>
                                                            <?php echo e($key+1); ?>
                                                        </td>
                                                    <td>      
                                                            <span>
                                                            <?php echo e($ch['customer_name']); ?>
                                                            </span>
                                                     
                                                            <div class="row-options">
                                                             
                                                                <?php if (staff_can('edit',  'challenges')) { ?>
                                                                | 
                                                                <a href="<?php echo admin_url(); ?>challenges/challenge/<?php echo e($ch['id']); ?>" class="edit-item-group">
                                                                    <?php echo _l('edit'); ?>
                                                                </a>
                                                                <?php } ?>
                                                                <?php if (staff_can('delete',  'challenges')) { ?>
                                                                | <a href="<?php echo admin_url(); ?>challenges/delete_challenge/<?php echo e($ch['id']); ?>"
                                                                    class="delete-item-group _delete text-danger">
                                                                    <?php echo _l('delete'); ?>
                                                                </a>
                                                                <?php } ?>
                                                            </div>
                                                    </td>
                                                     
                                                    <td>
                                                    <span>
                                                    <?php echo e($ch['product_name']); ?>
                                                    </span>
                                                    </td>

                                                    <td>
                                                    <span>
                                                    <?php echo e($ch['sector_name']); ?>
                                                    </span>
                                                    </td>



                                                    <td>
                                                    <span>
                                                    <?php
                                                        if($ch['type'] == 1){
                                                            $ch_type = _l('Exorbitant Costing vs Market');
                                                        }
                                                        else if($ch['type'] == 2){
                                                            $ch_type = _l('Delayed Response');
                                                        }
                                                        else if($ch['type'] == 3){
                                                            $ch_type = _l('Design Incapability/ Lack of Support');
                                                        }
                                                     echo e($ch_type); 
                                                     ?>
                                                    </span>
                                                    </td>



                                                    <td>
                                                    <span>
                                                    <?php echo e($ch['hmc_cost'] ? $ch['hmc_cost'] : '-'); ?>
                                                    </span>
                                                    </td>



                                                    <td>
                                                    <span>
                                                    <?php echo e($ch['market_price'] ? $ch['market_price'] : '-'); ?>
                                                    </span>
                                                    </td>


                                                    <td>
                                                    <span>
                                                    <?php
                                                        if($ch['reason']){
                                                        $decodedString = html_entity_decode($ch['reason']);
                                                        $plainText = strip_tags($decodedString);
                                                        $formattedText = wordwrap($plainText, 120, "\n", true);
                                                            echo e($formattedText );
                                                        }
                                                        else{
                                                            echo e('-');
                                                        }
                                                    ?>

                                                    <?php  ?>
                                                    </span>
                                                    </td>


                                                    <td>
                                                    <span>
                                                    <?php
                                                        if($ch['outcome']){
                                                        $decodedString = html_entity_decode($ch['outcome']);
                                                        $plainText = strip_tags($decodedString);
                                                        $formattedText = wordwrap($plainText, 120, "\n", true);
                                                            echo e($formattedText );
                                                        }
                                                        else{
                                                            echo e('-');
                                                        }
                                                    ?>

                                                    <?php  ?>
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
                    <div class="modal fade" id="challenge_modal" tabindex="-1" role="dialog" aria-labelledby="tam_modal_label">
                        <div class="modal-dialog" role="document">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                        <span aria-hidden="true">&times;</span>
                                    </button>
                                    <h4 class="modal-title" id="challenge_modal_label"><?php echo _l('New Challenge'); ?></h4>
                                </div>
                                <?php echo form_open($this->uri->uri_string().'/challenge', ['id' => 'challenge_form']); ?>
                                <div class="modal-body">
                        <div class="form-group select-placeholder">
                                    <label for="clientid"
                                        class="control-label"><?php echo _l('Customer'); ?></label>
                                    <select id="clientid" name="clientid" data-live-search="true" data-width="100%"
                                        class="ajax-search"
                                        data-none-selected-text="<?php echo _l('dropdown_non_selected_tex'); ?>">
                                        <?php $selected = (isset($tam) ? $tam->customer_id : '');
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


                                <div class="form-group">
                                    <?php echo render_select_with_input_group('product_id', $products, ['id', 'name'], 'Product', '', '<div class="input-group-btn"><a href="#" class="btn btn-default" onclick="new_product();return false;"><i class="fa fa-plus"></i></a></div>'); ?>
                                </div>


                                <div class="form-group">
                                    <!-- <?php echo render_select_with_input_group('item_id', $items, ['id', 'description'], 'Item', $tam->item_id, '<div class="input-group-btn"><a href="#" class="btn btn-default" onclick="new_item();return false;"><i class="fa fa-plus"></i></a></div>'); ?> -->
                                    <label for="department_id"
                                        ><?php echo _l('Sector'); ?></label>
                                        <select id="department_id" name="department_id" data-live-search="true" data-width="100%"
                                            class="selectpicker"
                                            data-none-selected-text="<?php echo _l('dropdown_non_selected_tex'); ?>">
                                            <?php $selected = (isset($challenge) ? $challenge->sector_id : '');
                                             ?>

                                                <option value=""><?php echo _l('Select Sector'); ?></option>
                                             <?php      
                                            foreach ($sectors as $key => $sec) { ?>
                                                <option value="<?php echo $sec['departmentid'] ?>"
                                    <?php if ($selected == $sec['departmentid']) {
                                        echo 'selected';
                                    } ?>
                                    ><?php echo $sec['name'] ?></option>
                                        <?php  }  ?>
                                        </select>
                                </div>

                     
                                <div class="form-group">
                                    <label for="ch_type"
                                        ><?php echo _l('Challenge Type'); ?></label>
                                        <select id="ch_type" name="ch_type" data-live-search="true" data-width="100%"
                                            class="selectpicker"
                                            data-none-selected-text="<?php echo _l('dropdown_non_selected_tex'); ?>">
                                            <?php $selected = (isset($challenge) ? $challenge->type : '');
                                             ?>

                                                <option value=""><?php echo _l('Select Type'); ?></option>
                                        
                                    <option value="<?php echo e(1) ?>"
                                    <?php if ($selected == 1) {
                                        echo 'selected';
                                    } ?>
                                    ><?php echo _l('Exorbitant Costing vs Market') ?>
                                    </option>

                                     <option value="<?php echo e(2) ?>"
                                    <?php if ($selected == 2) {
                                        echo 'selected';
                                    } ?>
                                    ><?php echo _l('Delayed Response') ?>
                                    </option>


                                    <option value="<?php echo e(3) ?>"
                                    <?php if ($selected == 3) {
                                        echo 'selected';
                                    } ?>
                                    ><?php echo _l('Design Incapability/ Lack of Support') ?>
                                    </option>


                                     
                                        </select>
                                </div>



                                <div id="type_1_div" class="hide">
                                    <div class="form-group">
                                        <?php echo render_input('hmc_cost', 'HMC Cost', isset($challenge) ? $challenge->hmc_cost : '', 'number'); ?>
                                    </div>

                                    
                                    <div class="form-group">
                                        <?php echo render_input('market_price', 'Market Price', isset($challenge) ? $challenge->market_price : '', 'number'); ?>
                                    </div>
                                </div>


                                <div id="type_3_div" class="hide">
                                    <div class="form-group">
                                        <p class="bold"><?php echo _l('Reason'); ?></p>
                                        <?php echo render_textarea('reason', '', (isset($challenge) ? $challenge->reason : ''), ['rows' => 6, 'placeholder' => _l('Reason'),'data-task-ae-editor' => true, !is_mobile() ? 'onclick' : 'onfocus' => (!isset($challenge) || isset($challenge) && $challenge->reason == '' ? 'init_editor(\'.tinymce-task\', {height:200, auto_focus: true});' : '')] ,[], '', 'tinymce'); ?>
                                    </div>


                                    <div class="form-group">
                                        <p class="bold"><?php echo _l('Outcome'); ?></p>
                                        <?php echo render_textarea('outcome', '', (isset($challenge) ? $challenge->outcome : ''), ['rows' => 6, 'placeholder' => _l('Outcome'),'data-task-ae-editor' => true, !is_mobile() ? 'onclick' : 'onfocus' => (!isset($challenge) || isset($challenge) && $challenge->outcome == '' ? 'init_editor(\'.tinymce-task\', {height:200, auto_focus: true});' : '')] ,[], '', 'tinymce'); ?>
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

<?php $this->load->view('admin/challenges/products/product'); ?>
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

    $('select[name="ch_type"]').on('change', function () {
        var type = $(this).val();
       
        if(type == 1){    
            $('#type_1_div').removeClass('hide');
            appValidateForm($('form'), {
                clientid: 'required',
                product_id: 'required',
                department_id: 'required',
                ch_type: 'required',
                hmc_cost: 'required',
                market_price: 'required',
        
            });
        }
        else if(type == 2){
            $('#type_1_div').addClass('hide');
            $('#type_3_div').addClass('hide');
            appValidateForm($('form'), {
                clientid: 'required',
                product_id: 'required',
                department_id: 'required',
                ch_type: 'required',
            });
        }
        else if(type == 3){
            $('#type_3_div').removeClass('hide');
            $('#type_1_div').addClass('hide');
            appValidateForm($('form'), {
                clientid: 'required',
                product_id: 'required',
                department_id: 'required',
                ch_type: 'required',
                reason: 'required',
                outcome: 'required',
        
            });
        }
    
    });


    appValidateForm($('form'), {
        clientid: 'required',
        product_id: 'required',
        department_id: 'required',
        ch_type: 'required',
    });

    

});


$(document).ready(function() {
    $('select[name="ch_type"]').trigger('change');

    $("#challenge_modal").find('input[type=text],input[type=number], textarea,select').val('');
    // Clear input fields when modal is closed
    $('#challenge_modal').on('hidden.bs.modal', function () {
        $(this).find('input[type=text],input[type=number], textarea,select').val('');
    });

 
});

</script>
</body>

</html>