<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<div class="modal fade" id="tam-item-modal" tabindex="-1" role="dialog">
    <div class="modal-dialog">
        <?php echo form_open(admin_url('tams/item'), ['id' => 'tam-item-form']); ?>
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                <h4 class="modal-title">
                    <span class="edit-title"><?php echo _l('Item Edit'); ?></span>
                    <span class="add-title"><?php echo _l('New Item'); ?></span>
                </h4>
            </div>
            <div class="modal-body">
                <div class="row">
                    <div class="col-md-12">
                        <div id="additional"></div>
                        <?php echo render_input('description', 'Description',); ?>
                    </div>

                    <div class="col-md-12">
                        <div id="additional2"></div>
                        <?php echo render_input('rate', 'Rate','','number'); ?>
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
        appValidateForm($('#tam-item-form'),{
            description:'required',
            rate:'required'
        
        },manage_tam_items);
        $('#tam-item-modal').on('hidden.bs.modal', function(event) {
            $('#additional').html('');
            $('#additional2').html('');
            $('#tam-item-modal input[name="description"]').val('');
            $('#tam-item-modal input[name="rate"]').val('');
            $('.add-title').removeClass('hide');
            $('.edit-title').removeClass('hide');
        });
    });
    function manage_tam_items(form) {
        var data = $(form).serialize();
        var url = form.action;
     
        $.post(url, data).done(function(response) {
            // if(ticketArea) {
               response = JSON.parse(response);
               if(response.success == true && typeof(response.id) != 'undefined'){
                var group = $('select#item_id');
                group.find('option:first').after('<option value="'+response.id+'">'+response.description+'</option>');
                group.selectpicker('val',response.id);
                group.selectpicker('refresh');
                $('#tam-item-modal').modal('hide');
                $('#additional').html('');
                $('#additional2').html('');
                $('#tam-item-modal input[name="description"]').val('');
                $('#tam-item-modal input[name="rate"]').val('');
                $('.add-title').removeClass('hide');
                $('.edit-title').removeClass('hide');
            // }
            // $('#tam-item-modal').modal('hide');
        } else {
            window.location.reload();
        }
    });
        return false;
    }
    function new_item(){
        $('#tam-item-modal').modal('show');
        $('.edit-title').addClass('hide');
    }
    function edit_item(invoker,id){
        var description = $(invoker).data('description');
        var rate = $(invoker).data('rate');
        $('#additional').append(hidden_input('id',id));
        $('#additional2').append(hidden_input('id',id));
        $('#tam-item-modal input[name="description"]').val(description);
        $('#tam-item-modal input[name="rate"]').val(rate);
        $('#tam-item-modal').modal('show');
        $('.add-title').addClass('hide');
    }
</script>
