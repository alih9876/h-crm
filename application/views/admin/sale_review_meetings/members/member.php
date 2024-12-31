<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<div class="modal fade" id="salereview-officer-modal" tabindex="-1" role="dialog">
    <div class="modal-dialog">
        <?php echo form_open(admin_url('SaleReviewMeetings/member'), ['id' => 'salereview-officer-form']); ?>
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                <h4 class="modal-title">
                    <span class="edit-title"><?php echo _l('Officer Edit'); ?></span>
                    <span class="add-title"><?php echo _l('New Officer'); ?></span>
                </h4>
            </div>
            <div class="modal-body">
                <div class="row">
                    <div class="col-md-12">
                        <div id="additional"></div>
                                <?php $value = (isset($member) ? $member->firstname : ''); ?>
                                <?php $attrs = (isset($member) ? [] : ['autofocus' => true]); ?>
                                <?php echo render_input('firstname', 'staff_add_edit_firstname', $value, 'text', $attrs); ?>
                        </div>

                    <div class="col-md-12">
                        <div id="additional2"></div>
                        <?php $value = (isset($member) ? $member->lastname : ''); ?>
                        <?php echo render_input('lastname', 'staff_add_edit_lastname', $value); ?>
                    </div>

                    <div class="col-md-12">
                        <div id="additional3"></div>
                        <?php $value = (isset($member) ? $member->email : ''); ?>
                        <?php echo render_input('email', 'staff_add_edit_email', $value, 'email', ['autocomplete' => 'off']); ?>
                    </div>


                    <div class="col-md-12">
                        <div id="additional4"></div>
                        <?php if (!isset($member) || is_admin() || !is_admin() && $member->admin == 0) { ?>
                                <!-- fake fields are a workaround for chrome autofill getting the wrong fields -->
                                <input type="text" class="fake-autofill-field" name="fakeusernameremembered" value=''
                                    tabindex="-1" />
                                <input type="password" class="fake-autofill-field" name="fakepasswordremembered"
                                    value='' tabindex="-1" />
                                <div class="clearfix form-group"></div>
                                <label for="password"
                                    class="control-label"><?php echo _l('staff_add_edit_password'); ?></label>
                                <div class="input-group">
                                    <input type="password" class="form-control password" id="password" name="password"
                                        autocomplete="off">
                                    <span class="input-group-addon tw-border-l-0">
                                        <a href="#password" class="show_password"
                                            onclick="showPassword('password'); return false;"><i
                                                class="fa fa-eye"></i></a>
                                    </span>
                                    <span class="input-group-addon">
                                        <a href="#" class="generate_password"
                                            onclick="generatePassword(this);return false;"><i
                                                class="fa fa-refresh"></i></a>
                                    </span>
                                </div>
                                <?php if (isset($member)) { ?>
                                <p class="text-muted tw-mt-2"><?php echo _l('staff_add_edit_password_note'); ?></p>
                                <?php if ($member->last_password_change != null) { ?>
                                <?php echo _l('staff_add_edit_password_last_changed'); ?>:
                                <span class="text-has-action" data-toggle="tooltip"
                                    data-title="<?php echo e(_dt($member->last_password_change)); ?>">
                                    <?php echo e(time_ago($member->last_password_change)); ?>
                                </span>
                                <?php } } ?>
                                <?php } ?>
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
        appValidateForm($('#salereview-officer-form'),{
            firstname: 'required',
            lastname: 'required',
            email: 'required',
            password: 'required',
        
        },manage_salereview_officers);
        $('#salereview-officer-modal').on('hidden.bs.modal', function(event) {
            $('#additional').html('');
            $('#additional2').html('');
            $('#additional3').html('');
            $('#additional4').html('');
            $('#salereview-officer-modal input[name="firstname"]').val('');
            $('#salereview-officer-modal input[name="lastname"]').val('');
            $('#salereview-officer-modal input[name="email"]').val('');
            $('#salereview-officer-modal input[name="password"]').val('');
            $('.add-title').removeClass('hide');
            $('.edit-title').removeClass('hide');
        });
    });
    function manage_salereview_officers(form) {
        var data = $(form).serialize();
        var url = form.action;
     
        $.post(url, data).done(function(response) {
            // if(ticketArea) {
               response = JSON.parse(response);
               if(response.success == true && typeof(response.id) != 'undefined'){
                // window.location.reload();
                var group = $('select[name="staff_id"]');
            
                group.find('option:first').after('<option value="'+response.id+'">'+response.first_name+' '+response.last_name+'</option>');
                group.selectpicker('val',response.id);
                group.selectpicker('refresh');
            
                $('#salereview-officer-modal').modal('hide');
                $('#additional').html('');
                $('#additional2').html('');
                $('#additional3').html('');
                $('#additional4').html('');
                $('#salereview-officer-modal input[name="firstname"]').val('');
                $('#salereview-officer-modal input[name="lastname"]').val('');
                $('#salereview-officer-modal input[name="email"]').val('');
                $('#salereview-officer-modal input[name="password"]').val('');
                $('.add-title').removeClass('hide');
                $('.edit-title').removeClass('hide');
            // }
            // $('#salereview-officer-modal').modal('hide');
        } else {
            window.location.reload();
        }
    });
        return false;
    }
    function new_officer(){
        $('#salereview-officer-modal').modal('show');
        $('.edit-title').addClass('hide');
    }
    function edit_item(invoker,id){
        var description = $(invoker).data('description');
        var rate = $(invoker).data('rate');
        $('#additional').append(hidden_input('id',id));
        $('#additional2').append(hidden_input('id',id));
        $('#salereview-officer-modal input[name="description"]').val(description);
        $('#salereview-officer-modal input[name="rate"]').val(rate);
        $('#salereview-officer-modal').modal('show');
        $('.add-title').addClass('hide');
    }
</script>
