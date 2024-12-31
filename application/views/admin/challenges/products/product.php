<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<div class="modal fade" id="challenge-product-modal" tabindex="-1" role="dialog">
    <div class="modal-dialog">
        <?php echo form_open(admin_url('challenges/product'), ['id' => 'challenge-product-form']); ?>
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                <h4 class="modal-title">
                    <span class="edit-title"><?php echo _l('Product Edit'); ?></span>
                    <span class="add-title"><?php echo _l('New Product'); ?></span>
                </h4>
            </div>
            <div class="modal-body">
                <div class="row">
                    <div class="col-md-12">
                        <div id="additional"></div>
                            <?php echo render_input('name', 'Name','', 'text'); ?>
                    </div>

                    <div class="col-md-12">
                        <div id="additional2"></div>
                        <?php echo render_input('code', 'Code','', 'number'); ?>
                    </div>

                    <div class="col-md-12">
                        <div id="additional3"></div>
                        <label for="product_category_id" class=""><?php echo _l('Type'); ?></label>
                          

                          <select name="product_category_id" data-live-search="true" id="product_category_id" class="form-control selectpicker" >
                             
                          <?php
                           foreach($product_categories as $key=> $category){
                              ?>
                              <option value="<?php echo $category['id']; ?>"><?php echo ucfirst($category['name']); ?></option>
                              <?php } ?>
                          </select>
                    </div>

                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default" data-dismiss="modal"><?php echo _l('close'); ?></button>
                <button type="submit" class="btn btn-primary"><?php echo _l('submit'); ?></button>
            </div>
        </div><!-- /.modal-content -->
        <?php echo form_close(); ?>
    </div><!-- /.modal-dialog -->
</div><!-- /.modal -->
<script>
    window.addEventListener('load',function(){
        $('select#product_category_id').selectpicker();
        appValidateForm($('#challenge-product-form'),{
            name: 'required',
            code: 'required',
            product_category_id: 'required',
        
        },manage_challenge_products);
        $('#challenge-product-modal').on('hidden.bs.modal', function(event) {
            $('#additional').html('');
            $('#additional2').html('');
            $('#additional3').html('');
            $('#challenge-product-modal input[name="name"]').val('');
            $('#challenge-product-modal input[name="code"]').val('');
            $('#challenge-product-modal select[name="product_category_id"]').val('');
            $('.add-title').removeClass('hide');
            $('.edit-title').removeClass('hide');
        });
    });
    function manage_challenge_products(form) {
        var data = $(form).serialize();
        var url = form.action;
     
        $.post(url, data).done(function(response) {
            // if(ticketArea) {
               response = JSON.parse(response);
               if(response.success == true && typeof(response.id) != 'undefined'){
                // window.location.reload();
                var group = $('select#product_id');
            
                group.find('option:first').after('<option value="'+response.id+'">'+response.name+'</option>');
                group.selectpicker('val',response.id);
                group.selectpicker('refresh');
            
                $('#challenge-product-modal').modal('hide');
                $('#additional').html('');
                $('#additional2').html('');
                $('#additional3').html('');
                $('#challenge-product-modal input[name="name"]').val('');
                $('#challenge-product-modal input[name="code"]').val('');
                $('#challenge-product-modal select[name="product_category_id"]').val('');
                $('.add-title').removeClass('hide');
                $('.edit-title').removeClass('hide');
            // }
            // $('#challenge-product-modal').modal('hide');
        } else {
            window.location.reload();
        }
    });
        return false;
    }
    function new_product(){
        $('#challenge-product-modal').modal('show');
        $('.edit-title').addClass('hide');
    }
    function edit_item(invoker,id){
        var description = $(invoker).data('description');
        var rate = $(invoker).data('rate');
        $('#additional').append(hidden_input('id',id));
        $('#additional2').append(hidden_input('id',id));
        $('#challenge-product-modal input[name="description"]').val(description);
        $('#challenge-product-modal input[name="rate"]').val(rate);
        $('#challenge-product-modal').modal('show');
        $('.add-title').addClass('hide');
    }
</script>
