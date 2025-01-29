<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<style>
    .lead-edit .row{
        margin: 0 !important;
    }
</style>
<div class="<?php if ($openEdit == true) {
    echo 'open-edit ';
    } ?>lead-wrapper" <?php if (isset($lead) && ($lead->junk == 1 || $lead->lost == 1)) {
         echo 'lead-is-junk-or-lost';
         } ?>>

    <?php if (isset($lead)) { ?>
        <div class="btn-group pull-right mleft5" id="lead-more-btn">
            <a href="#" class="btn btn-default dropdown-toggle lead-top-btn" data-toggle="dropdown" aria-haspopup="true"
                aria-expanded="false">
                <?php echo _l('more'); ?>
                <span class="caret"></span>
            </a>
            <ul class="dropdown-menu dropdown-menu-left" id="lead-more-dropdown">
                <?php if ($lead->junk == 0) {
                    if ($lead->lost == 0 && (total_rows(db_prefix() . 'clients', ['leadid' => $lead->id]) == 0)) { ?>
                        <li>
                            <a href="#" onclick="lead_mark_as_lost(<?php echo e($lead->id); ?>); return false;">
                                <i class="fa fa-mars"></i>
                                <?php echo _l('lead_mark_as_lost'); ?>
                            </a>
                        </li>
                    <?php } elseif ($lead->lost == 1) { ?>
                        <li>
                            <a href="#" onclick="lead_unmark_as_lost(<?php echo e($lead->id); ?>); return false;">
                                <i class="fa fa-smile-o"></i>
                                <?php echo _l('lead_unmark_as_lost'); ?>
                            </a>
                        </li>
                    <?php } ?>
                    <?php
                    } ?>
                <!-- mark as junk -->
                <?php if ($lead->lost == 0) {
                    if ($lead->junk == 0 && (total_rows(db_prefix() . 'clients', ['leadid' => $lead->id]) == 0)) { ?>
                        <li>
                            <a href="#" onclick="lead_mark_as_junk(<?php echo e($lead->id); ?>); return false;">
                                <i class="fa fa fa-times"></i>
                                <?php echo _l('lead_mark_as_junk'); ?>
                            </a>
                        </li>
                    <?php } elseif ($lead->junk == 1) { ?>
                        <li>
                            <a href="#" onclick="lead_unmark_as_junk(<?php echo e($lead->id); ?>); return false;">
                                <i class="fa fa-smile-o"></i>
                                <?php echo _l('lead_unmark_as_junk'); ?>
                            </a>
                        </li>
                    <?php } ?>
                <?php } ?>
                <?php if ((staff_can('delete', 'leads') && $lead_locked == false) || is_admin()) { ?>
                    <li>
                        <a href="<?php echo admin_url('leads/delete/' . $lead->id); ?>" class="text-danger delete-text _delete"
                            data-toggle="tooltip" title="">
                            <i class="fa fa-remove"></i>
                            <?php echo _l('lead_edit_delete_tooltip'); ?>
                        </a>
                    </li>
                <?php } ?>
            </ul>

        </div>

        <div class="pull-right mleft5">
            <a data-toggle="tooltip" class="btn btn-default lead-print-btn lead-top-btn lead-view"
               onclick="print_lead_information(); return false;" data-placement="top" title="<?php echo _l('print'); ?>"
               href="#">
                <i class="fa fa-print"></i>
            </a>
        </div>

        <div class="mleft5 pull-right<?php echo $lead_locked == true ? ' hide' : ''; ?>">
            <a href="#" lead-edit data-toggle="tooltip" data-title="<?php echo _l('edit'); ?>"
                class="btn btn-default lead-top-btn">

                <i class="fa-regular fa-pen-to-square"></i>
            </a>
        </div>

        <?php
        $client = false;
        $convert_to_client_tooltip_email_exists = '';
        if (total_rows(db_prefix() . 'contacts', ['email' => $lead->email]) > 0 && total_rows(db_prefix() . 'clients', ['leadid' => $lead->id]) == 0) {
            $convert_to_client_tooltip_email_exists = _l('lead_email_already_exists');
            $text = _l('lead_convert_to_client');
            } elseif (total_rows(db_prefix() . 'clients', ['leadid' => $lead->id])) {
            $client = true;
            } else {
            $text = _l('lead_convert_to_client');
            }
        ?>

        <?php if ($lead_locked == false) { ?>
            <div class="lead-edit<?php if (isset($lead)) {
                echo ' hide';
                } ?>">
                <button type="button" class="btn btn-primary pull-right lead-top-btn lead-save-btn"
                    onclick="document.getElementById('lead-form-submit').click();">
                    <?php echo _l('submit'); ?>
                </button>
            </div>
        <?php } ?>
        <?php if ($client && (staff_can('view', 'customers') || is_customer_admin(get_client_id_by_lead_id($lead->id)))) { ?>
            <a data-toggle="tooltip" class="btn btn-success pull-right lead-top-btn lead-view" data-placement="top"
                title="<?php echo _l('lead_converted_edit_client_profile'); ?>"
                href="<?php echo admin_url('clients/client/' . get_client_id_by_lead_id($lead->id)); ?>">
                <i class="fa-regular fa-user"></i>
            </a>
        <?php } ?>
        <?php if (total_rows(db_prefix() . 'clients', ['leadid' => $lead->id]) == 0) { ?>
            <a href="#" data-toggle="tooltip" data-title="<?php echo e($convert_to_client_tooltip_email_exists); ?>"
                class="btn btn-success pull-right lead-convert-to-customer lead-top-btn lead-view"
                onclick="convert_lead_to_customer(<?php echo e($lead->id); ?>); return false;">
                <i class="fa-regular fa-user"></i>
                <?php echo e($text); ?>
            </a>
        <?php } ?>

    <?php } ?>

    <div class="clearfix no-margin"></div>

    <?php if (isset($lead)) { ?>

        <div class="row mbot15" style="margin-top:12px;">
            <hr class="no-margin" />
        </div>

        <div class="alert alert-warning hide mtop20" role="alert" id="lead_proposal_warning">
            <?php echo _l('proposal_warning_email_change', [_l('lead_lowercase'), _l('lead_lowercase'), _l('lead_lowercase')]); ?>
            <hr />
            <a href="#" onclick="update_all_proposal_emails_linked_to_lead(<?php echo e($lead->id); ?>); return false;">
                <?php echo _l('update_proposal_email_yes'); ?>
            </a>
            <br />
            <a href="#" onclick="init_lead_modal_data(<?php echo e($lead->id); ?>); return false;">
                <?php echo _l('update_proposal_email_no'); ?>
            </a>
        </div>
    <?php } ?>
    <?php echo form_open((isset($lead) ? admin_url('leads/lead/' . $lead->id) : admin_url('leads/lead')), ['id' => 'lead_form']); ?>
    <div class="row">
        <div class="lead-view<?php if (!isset($lead)) {
            echo ' hide';
            } ?>" id="leadViewWrapper">

      <div align="center" class="col-md-12">
        <h4 class="tw-font-semibold tw-text-base tw-mb-5">
            <?php echo _l('SALES & MARKETING DEPARTMENT'); ?>
        </h4>
    </div>
    <div class="col-md-12">
        <div class="tw-w-full tw-flex">
            <div class="w-50 tw-flex">
                <div class="w-50 tw-font-bold">Format Code No:</div>
                <div class="w-50">FT-4-01/2</div>
            </div>
            <div class="w-50 tw-flex">
                <div class="w-50 tw-font-bold">Revision No:</div>
                <div class="w-50">1</div>
            </div>
        </div>
        <div class="tw-w-full tw-flex">
            <div class="w-50 tw-flex">
                <div class="w-50 tw-font-bold">Ref. No:</div>
                <div class="w-50">S&M/Conf-2024/602502/</div>
            </div>
            <div class="w-50 tw-flex">
                <div class="w-50 tw-font-bold">Dated:</div>
                <div class="w-50">05-12-2024</div>
            </div>
        </div>
        <div class="tw-w-full tw-flex">
            <div class="w-50 tw-flex">
                <div class="w-50 tw-font-bold">Enquiry No:</div>
                <div class="w-50">E4125007</div>
            </div>
            <div class="w-50 tw-flex">
                <div class="w-50 tw-font-bold">Customer:</div>
                <div class="w-50">Omni Group</div>
            </div>
        </div>
        <br>
        <h5 class="tw-font-semibold tw-text-sm">
            <?php echo _l('REQUISITION FOR COST ESTIMATE/BOM/BOQ/SPECIFICATIONS, LIST/ DETAILS AND PRICES OF IMPORTED/ LOCALLY PURCHASED ITEMS'); ?>
        </h5>
        <br>
        <div class="tw-w-full tw-flex">
            <div class="w-50 tw-flex">
                <div class="w-50 tw-font-bold">Address:</div>
                <div class="w-50">address</div>
            </div>
            <div class="w-50 tw-flex">
                <div class="w-50 tw-font-bold">Qty:</div>
                <div class="w-50">01 Nonclick</div>
            </div>
        </div>
        <div class="tw-w-full tw-flex">
            <div class="w-50 tw-flex">
                <div class="w-50 tw-font-bold">Description / Product:</div>
                <div class="w-50">0 TPH, 29 Bar(g) Boiler</div>
            </div>
            <div class="w-50 tw-flex">
                <div class="w-50 tw-font-bold">Capacity:</div>
                <div class="w-50">As mentioned above </div>
            </div>
        </div>
        <br>
        <div class="tw-w-full tw-font-bold">Nature of Enquiry:  </div>
        <div class="tw-w-full">
            <ol class="num-list">
                <li>Direct Enquiry</li>
                <li>Tender</li>
                <li>Enquiry through Mis</li>
            </ol>
        </div>
        <br>
        <div class="tw-w-full">
            <div class="w-full tw-flex">
                <div class="w-50 tw-font-bold">Due date of tender/offer submission:</div>
                <div class="w-50">Urgent</div>
            </div>
            <div class="w-full tw-flex">
                <div class="w-50 tw-font-bold">Date on which estimate/specs are required:</div>
                <div class="w-50">Urgent</div>
            </div>
        </div>
        <br>
        <div class="tw-w-full tw-font-bold">Attachment:  </div>
        <div class="tw-w-full">
            <ol class="num-list">
                <li>Technical Details</li>
                <li>Customer Enquiry</li>
                <li>Tender Documents</li>
                <li>Specifivation</li>
                <li>Drawings</li>
            </ol>
        </div>
        <br>
        <div class="tw-w-full tw-flex">
            <div class="w-50 tw-flex">
                <div class="w-50 tw-font-bold">Phone No:</div>
                <div class="w-50">123456789</div>
            </div>
            <div class="w-50 tw-flex">
                <div class="w-50 tw-font-bold">Dated:</div>
                <div class="w-50">21.11.2024</div>
            </div>
        </div>
        <br>
        <div class="tw-w-full tw-flex">
            <div class="w-50">
                <div class="w-50 tw-font-bold">Note:</div>
                <div class="w-full">Please arrange to provide specifications, Timeline & QD</div>
            </div>
        </div>
        <br>
        <div class="tw-w-full tw-flex">
            <div class="w-50">
                <div class="w-50 tw-font-bold">To:</div>
                <div class="w-50">HEAD(PPC)</div>
            </div>
        </div>
        <div class="tw-w-full bottom-right">
            <div class="tw-w-full tw-font-bold">Qasim Rehman Siddiqui</div>
            <div class="tw-w-full">Dy. Manager (S&M)</div>
        </div>
        <div class="tw-w-full">
            <div class="tw-w-full tw-font-bold">Director (S&M)</div>
        </div>
        <div class="tw-w-full tw-flex">
            <div class="w-50 tw-flex">
                <div class="tw-font-bold">C.C to: </div>
                <div class="ml-2">COO</div>
            </div>
        </div>
        <br>
        
    </div>
            <!-- <div class="col-md-4 col-xs-12 lead-information-col">
                <div class="lead-info-heading">
                    <h4>
                        <?php echo _l('Enquiry Information'); ?>
                    </h4>
                </div>
                <dl>
                    <dt class="lead-field-heading tw-font-medium tw-text-neutral-500">
                        <?php echo _l('lead_add_edit_name'); ?></dt>
                    <dd class="tw-text-neutral-900 tw-mt-1 lead-name">
                        <?php echo (isset($lead) && $lead->name != '' ? e($lead->name) : '-') ?></dd>
                    <dt class="lead-field-heading tw-font-medium tw-text-neutral-500"><?php echo _l('lead_title'); ?>
                    </dt>
                    <dd class="tw-text-neutral-900 tw-mt-1">
                        <?php echo (isset($lead) && $lead->title != '' ? e($lead->title) : '-') ?>
                    </dd>
                    <dt class="lead-field-heading tw-font-medium tw-text-neutral-500">
                        <?php echo _l('lead_add_edit_email'); ?></dt>
                    <dd class="tw-text-neutral-900 tw-mt-1">
                        <?php echo (isset($lead) && $lead->email != '' ? '<a href="mailto:' . e($lead->email) . '">' . e($lead->email) . '</a>' : '-') ?>
                    </dd>
                    <dt class="lead-field-heading tw-font-medium tw-text-neutral-500"><?php echo _l('lead_website'); ?>
                    </dt>
                    <dd class="tw-text-neutral-900 tw-mt-1">
                        <?php echo (isset($lead) && $lead->website != '' ? '<a href="' . e(maybe_add_http($lead->website)) . '" target="_blank">' . e($lead->website) . '</a>' : '-') ?>
                    </dd>
                    <dt class="lead-field-heading tw-font-medium tw-text-neutral-500">
                        <?php echo _l('lead_add_edit_phonenumber'); ?></dt>
                    <dd class="tw-text-neutral-900 tw-mt-1">
                        <?php echo (isset($lead) && $lead->phonenumber != '' ? '<a href="tel:' . e($lead->phonenumber) . '">' . e($lead->phonenumber) . '</a>' : '-') ?>
                    </dd>
                    <dt class="lead-field-heading tw-font-medium tw-text-neutral-500"><?php echo _l('Enquiry value'); ?>
                    </dt>
                    <dd class="tw-text-neutral-900 tw-mt-1">
                        <?php echo (isset($lead) && $lead->lead_value != 0 ? e(app_format_money($lead->lead_value, $base_currency->id)) : '-') ?>
                    </dd>
                    <dt class="lead-field-heading tw-font-medium tw-text-neutral-500"><?php echo _l('lead_company'); ?>
                    </dt>
                    <dd class="tw-text-neutral-900 tw-mt-1">
                        <?php echo (isset($lead) && $lead->company != '' ? e($lead->company) : '-') ?></dd>
                    <dt class="lead-field-heading tw-font-medium tw-text-neutral-500"><?php echo _l('lead_address'); ?>
                    </dt>
                    <dd class="tw-text-neutral-900 tw-mt-1">
                    <?php echo (isset($lead) && $lead->address != '' ? process_text_content_for_display($lead->address) : '-') ?></dd>
                    <dt class="lead-field-heading tw-font-medium tw-text-neutral-500"><?php echo _l('lead_city'); ?>
                    </dt>
                    <dd class="tw-text-neutral-900 tw-mt-1">
                        <?php echo (isset($lead) && $lead->city != '' ? e($lead->city) : '-') ?></dd>
                    <dt class="lead-field-heading tw-font-medium tw-text-neutral-500"><?php echo _l('lead_state'); ?>
                    </dt>
                    <dd class="tw-text-neutral-900 tw-mt-1">
                        <?php echo (isset($lead) && $lead->state != '' ? e($lead->state) : '-') ?>
                    </dd>
                    <dt class="lead-field-heading tw-font-medium tw-text-neutral-500"><?php echo _l('lead_country'); ?>
                    </dt>
                    <dd class="tw-text-neutral-900 tw-mt-1">
                        <?php echo (isset($lead) && $lead->country != 0 ? e(get_country($lead->country)->short_name) : '-') ?>
                    </dd>
                    <dt class="lead-field-heading tw-font-medium tw-text-neutral-500"><?php echo _l('lead_zip'); ?></dt>
                    <dd class="tw-text-neutral-900 tw-mt-1">
                        <?php echo (isset($lead) && $lead->zip != '' ? e($lead->zip) : '-') ?></dd>
                </dl>
            </div>
            <div class="col-md-4 col-xs-12 lead-information-col">
                <div class="lead-info-heading">
                    <h4>
                        <?php echo _l('lead_general_info'); ?>
                    </h4>
                </div>
                <dl>
                    <dt class="lead-field-heading tw-font-medium tw-text-neutral-500 no-mtop">
                        <?php echo _l('lead_add_edit_status'); ?>
                    </dt>
                    <dd class="tw-text-neutral-900 tw-mt-2 mbot15">
                        <?php
                        if (isset($lead)) {
                            echo $lead->status_name != '' ? ('<span class="lead-status-' . e($lead->status) . ' label' . (empty($lead->color) ? ' label-default' : '') . '" style="color:' . e($lead->color) . ';border:1px solid ' . adjust_hex_brightness($lead->color, 0.4) . ';background: ' . adjust_hex_brightness($lead->color, 0.04) . ';">' . e($lead->status_name) . '</span>') : '-';
                            } else {
                            echo '-';
                            }
                        ?>
                    </dd>

                    <dt class="lead-field-heading tw-font-medium tw-text-neutral-500">
                        <?php echo _l('lead_add_edit_source'); ?>
                    </dt>
                    <dd class="tw-text-neutral-900 tw-mt-1 mbot15">
                        <?php echo (isset($lead) && $lead->source_name != '' ? e($lead->source_name) : '-') ?>
                    </dd>


                    <dt class="lead-field-heading tw-font-medium tw-text-neutral-500">
                        <?php echo _l('Segment'); ?>
                    </dt>
                    <dd class="tw-text-neutral-900 tw-mt-1 mbot15">
                        <?php echo (isset($lead) && $lead->segment != '' ? e($lead->segment) : '-') ?>
                    </dd>




                    <dt class="lead-field-heading tw-font-medium tw-text-neutral-500">
                        <?php echo _l('Sector'); ?>
                    </dt>
                    <dd class="tw-text-neutral-900 tw-mt-1 mbot15">
                        <?php echo (isset($lead) && $lead->sector_name != '' ? e($lead->sector_name) : '-') ?>
                    </dd>



                    <dt class="lead-field-heading tw-font-medium tw-text-neutral-500">
                        <?php echo _l('Product'); ?>
                    </dt>
                    <dd class="tw-text-neutral-900 tw-mt-1 mbot15">
                        <?php echo (isset($lead) && $lead->product_name != '' ? e($lead->product_name) : '-') ?>
                    </dd>





                    <?php if (!is_language_disabled()) { ?>
                        <dt class="lead-field-heading tw-font-medium tw-text-neutral-500">
                            <?php echo _l('localization_default_language'); ?>
                        </dt>
                        <dd class="tw-text-neutral-900 tw-mt-1 mbot15">
                            <?php echo (isset($lead) && $lead->default_language != '' ? e(ucfirst($lead->default_language)) : _l('system_default_string')) ?>
                        </dd>
                    <?php } ?>
                    <dt class="lead-field-heading tw-font-medium tw-text-neutral-500">
                        <?php echo _l('lead_add_edit_assigned'); ?></dt>
                    <dd class="tw-text-neutral-900 tw-mt-1 mbot15">
                        <?php echo (isset($lead) && $lead->assigned != 0 ? e(get_staff_full_name($lead->assigned)) : '-') ?>
                    </dd>
                    <dt class="lead-field-heading tw-font-medium tw-text-neutral-500"><?php echo _l('tags'); ?></dt>
                    <dd class="tw-text-neutral-900 tw-mt-1 mbot10">
                        <?php
                        if (isset($lead)) {
                            $tags = get_tags_in($lead->id, 'lead');
                            if (count($tags) > 0) {
                                echo render_tags($tags);
                                echo '<div class="clearfix"></div>';
                                } else {
                                echo '-';
                                }
                            }
                        ?>
                    </dd>
                    <dt class="lead-field-heading tw-font-medium tw-text-neutral-500">
                        <?php echo _l('leads_dt_datecreated'); ?></dt>
                    <dd class="tw-text-neutral-900 tw-mt-1">
                        <?php echo (isset($lead) && $lead->dateadded != '' ? '<span class="text-has-action" data-toggle="tooltip" data-title="' . e(_dt($lead->dateadded)) . '">' . e(time_ago($lead->dateadded)) . '</span>' : '-') ?>
                    </dd>
                    <dt class="lead-field-heading tw-font-medium tw-text-neutral-500">
                        <?php echo _l('leads_dt_last_contact'); ?></dt>
                    <dd class="tw-text-neutral-900 tw-mt-1">
                        <?php echo (isset($lead) && $lead->lastcontact != '' ? '<span class="text-has-action" data-toggle="tooltip" data-title="' . e(_dt($lead->lastcontact)) . '">' . e(time_ago($lead->lastcontact)) . '</span>' : '-') ?>
                    </dd>
                    <dt class="lead-field-heading tw-font-medium tw-text-neutral-500"><?php echo _l('lead_public'); ?>
                    </dt>
                    <dd class="tw-text-neutral-900 tw-mt-1 mbot15">
                        <?php if (isset($lead)) {
                            if ($lead->is_public == 1) {
                                echo _l('lead_is_public_yes');
                                } else {
                                echo _l('lead_is_public_no');
                                }
                            } else {
                            echo '-';
                            }
                        ?>
                    </dd>
                    <?php if (isset($lead) && $lead->from_form_id != 0) { ?>
                        <dt class="lead-field-heading tw-font-medium tw-text-neutral-500">
                            <?php echo _l('web_to_lead_form'); ?></dt>
                        <dd class="tw-text-neutral-900 tw-mt-1 mbot15"><?php echo e($lead->form_data->name); ?></dd>
                    <?php } ?>
                </dl>
            </div>
            <div class="col-md-4 col-xs-12 lead-information-col">
                <?php if (total_rows(db_prefix() . 'customfields', ['fieldto' => 'leads', 'active' => 1]) > 0 && isset($lead)) { ?>
                    <div class="lead-info-heading">
                        <h4>
                            <?php echo _l('custom_fields'); ?>
                        </h4>
                    </div>
                    <dl>
                        <?php
                        $custom_fields = get_custom_fields('leads');
                        foreach ($custom_fields as $field) {
                            $value = get_custom_field_value($lead->id, $field['id'], 'leads'); ?>
                            <dt class="lead-field-heading tw-font-medium tw-text-neutral-500 no-mtop">
                                <?php echo e($field['name']); ?></dt>
                            <dd class="tw-text-neutral-900 tw-mt-1 tw-break-words"><?php echo ($value != '' ? $value : '-') ?>
                            </dd>
                            <?php
                            } ?>
                    <?php } ?>
                </dl>
            </div> -->
            <div class="clearfix"></div>
            <!-- <div class="col-md-12">
                <dl>
                    <dt class="lead-field-heading tw-font-medium tw-text-neutral-500">
                        <?php echo _l('lead_description'); ?></dt>
                    <dd class="tw-text-neutral-900 tw-mt-1">
                        <?php echo process_text_content_for_display((isset($lead) && $lead->description != '' ? $lead->description : '-')); ?></dd>
                </dl>
            </div>



            <div class="col-md-12">
                <dl>
                    <dt class="lead-field-heading tw-font-medium tw-text-neutral-500">
                        <?php echo _l('Remarks'); ?></dt>
                    <dd class="tw-text-neutral-900 tw-mt-1">
                        <?php echo process_text_content_for_display((isset($lead) && $lead->remarks != '' ? $lead->remarks : '-')); ?></dd>
                </dl>
            </div> -->


        </div>
        <div class="clearfix"></div>
        <div class="lead-edit<?php if (isset($lead)) {
            echo ' hide';
            } ?>">

        <div class = "row">
            <div class="col-md-4">
                <?php
                $selected = '';
                if (isset($lead)) {
                    $selected = $lead->status;
                    } elseif (isset($status_id)) {
                    $selected = $status_id;
                    }
                echo render_leads_status_select($statuses, $selected, 'lead_add_edit_status');
                ?>
            </div>
            
            <div class="col-md-4">
                <?php
                $selected = (isset($lead) ? $lead->source : get_option('leads_default_source'));
                echo render_leads_source_select($sources, $selected, 'lead_add_edit_source');
                ?>
            </div>



            <div class="col-md-4">
                <!-- <div class="form-group"> -->
                                <label for="product_id"
                                        ><?php echo _l('Product'); ?></label>
                                <select required id="product_id" name="product_id" data-live-search="true" data-width="100%"
                                            class="selectpicker"
                                            data-none-selected-text="<?php echo _l('dropdown_non_selected_tex'); ?>">
                                            <?php $selected = (isset($lead) ? $lead->product_id : '');
                                            ?>

                                             <?php
                                             foreach ($products as $key => $prod) { ?>
                                                    <option value="<?php echo $prod['id'] ?>"
                                        <?php if ($selected == $prod['id']) {
                                            echo 'selected';
                                            } ?>
                                        ><?php echo $prod['name'] ?></option>
                                        <?php } ?>
                                </select>
                <!-- </div> -->
            </div>
        </div>


    
        <div class = "row">
            <div class="col-md-4">
                <div class="form-group">
                                <label for="segment"
                                        ><?php echo _l('Segment'); ?></label>
                                <select id="segment" name="segment" data-live-search="true" data-width="100%"
                                            class="selectpicker"
                                            data-none-selected-text="<?php echo _l('dropdown_non_selected_tex'); ?>">
                                            <?php $selected = (isset($lead) ? $lead->segment : ''); ?>
                                <option value="<?php echo e('Commercial'); ?>" <?php if ($selected == 'Commercial') {
                                       echo 'selected';
                                       } ?>>
                                <?php echo e("Commercial"); ?>
                                </option>



                                <option value="<?php echo e('Govt'); ?>" <?php if ($selected == 'Govt') {
                                       echo 'selected';
                                       } ?>>
                                <?php echo e("Govt"); ?>
                                </option>




                                <option value="<?php echo e('Defense'); ?>" <?php if ($selected == 'Defense') {
                                       echo 'selected';
                                       } ?>>
                                <?php echo e("Defense"); ?>
                                </option>



                                </select>
                </div>
            </div>


            
            <div class="col-md-4">
                <?php
                $assigned_attrs = [];
                $selected = (isset($lead) ? $lead->assigned : get_staff_user_id());
                if (
                    isset($lead)
                    && $lead->assigned == get_staff_user_id()
                    && $lead->addedfrom != get_staff_user_id()
                    && !is_admin($lead->assigned)
                    && staff_cant('view', 'leads')
                ) {
                    $assigned_attrs['disabled'] = true;
                    }
                echo render_select('assigned', $members, ['staffid', ['firstname', 'lastname']], 'lead_add_edit_assigned', $selected, $assigned_attrs); ?>
            </div>



            <div class="col-md-4">
                <!-- <div class="form-group"> -->
                                <label for="department_id"
                                        ><?php echo _l('Sector'); ?></label>
                                <select id="department_id" name="department_id" data-live-search="true" data-width="100%"
                                            class="selectpicker"
                                            data-none-selected-text="<?php echo _l('dropdown_non_selected_tex'); ?>">
                                            <?php $selected = (isset($lead) ? $lead->department_id : '');
                                            ?>

                                             <?php
                                             foreach ($departments as $key => $dept) { ?>
                                                    <option value="<?php echo $dept['departmentid'] ?>"
                                        <?php if ($selected == $dept['departmentid']) {
                                            echo 'selected';
                                            } ?>
                                        ><?php echo $dept['name'] ?></option>
                                        <?php } ?>
                                </select>
                <!-- </div> -->
            </div>
        </div>


        <div class = "row">
            <div class="col-md-4">
                <?php $value = (isset($lead) ? $lead->quantity : ''); ?>
                <?php echo render_input('quantity', 'Quantity (Nos.)', $value); ?>
            </div>
            
            <!-- <div class="col-md-4">
                <?php $value = (isset($lead) ? $lead->amount : ''); ?>
                <?php echo render_input('amount', 'Amount Opp_Size (Mil)', $value,'number'); ?>
            </div> -->

            <div class="col-md-4">
                <?php $value = (isset($lead) ? _d($lead->plan_start_date) : _d(date('Y-m-d'))); ?>
                <?php echo render_date_input('plan_start_date', 'Plan Start Date', $value); ?>
            </div>

            <div class="col-md-4">
                <label for="quarter_id"
                                    ><?php echo _l('Expected Realization'); ?></label>
                    <select required id="quarter_id" name="quarter_id" data-live-search="true" data-width="100%"
                                    class="selectpicker"
                                    data-none-selected-text="<?php echo _l('dropdown_non_selected_tex'); ?>">
                                    <?php $selected = (isset($lead) ? $lead->quarter_id : '');
                                    ?>

                                <option value=""><?php echo _l('Select Quarter'); ?></option>
                                 <?php
                                 foreach ($quarters as $key => $quat) { ?>
                                        <option value="<?php echo $quat['id'] ?>"
                            <?php if ($selected == $quat['id']) {
                                echo 'selected';
                                } ?>
                            ><?php echo $quat['quarter'] ?></option>
                            <?php } ?>
                    </select>
            </div>
        </div>

        <!-- <div class = "row">
            <div class="col-md-12">
                 <label for="quarter_id"
                                    ><?php echo _l('Expected Realization'); ?></label>
                    <select required id="quarter_id" name="quarter_id" data-live-search="true" data-width="100%"
                                    class="selectpicker"
                                    data-none-selected-text="<?php echo _l('dropdown_non_selected_tex'); ?>">
                                    <?php $selected = (isset($lead) ? $lead->quarter_id : '');
                                    ?>

                                <option value=""><?php echo _l('Select Quarter'); ?></option>
                                 <?php
                                 foreach ($quarters as $key => $quat) { ?>
                                        <option value="<?php echo $quat['id'] ?>"
                            <?php if ($selected == $quat['id']) {
                                echo 'selected';
                                } ?>
                            ><?php echo $quat['quarter'] ?></option>
                            <?php } ?>
                    </select>
            </div>
        </div> -->

        <div class = "row">
            <div class="col-md-12">
                        <br>
                        <?php
                                    if (isset($lead) && isset($lead->probability)) {
                                        $value = $lead->probability;
                                    } else {
                                        $value = 0;
                                    }
                                ?>
                               
                                <label for=""><?php echo _l('Probability (Chance of Success)'); ?> <span
                                id="label_probability"  class="label_probability"><?php echo e($value); ?>%</span></label>
                                <?php echo form_hidden('probability', $value); ?>
                                <div id="probability_slider"  class="probability_slider project_progress_slider_horizontal mbot15"></div>
            </div>
        </div>


        <!-- <div class = "row">
            <div class="col-md-6">         
                    <?php $value = (isset($lead) ? $lead->budget_target : ''); ?>
                    <?php echo render_input('budget_target', 'Budget Target', $value,'number'); ?>
            </div>
            <div class="col-md-6">
                    <?php $value = (isset($lead) ? $lead->achieved : ''); ?>
                    <?php echo render_input('achieved', 'Achieved', $value,'number'); ?>
            </div>
        </div> -->

            <div class="clearfix"></div>
            <hr class="mtop5 mbot10" />
            <div class="col-md-12">
                <div class="form-group no-mbot" id="inputTagsWrapper">
                    <label for="tags" class="control-label"><i class="fa fa-tag" aria-hidden="true"></i>
                        <?php echo _l('tags'); ?></label>
                    <input type="text" class="tagsinput" id="tags" name="tags"
                        value="<?php echo (isset($lead) ? prep_tags_input(get_tags_in($lead->id, 'lead')) : ''); ?>"
                        data-role="tagsinput">
                </div>
            </div>
            <div class="clearfix"></div>
            <hr class="no-mtop mbot15" />
            <div class="col-md-6">
                <?php $value = (isset($lead) ? $lead->name : ''); ?>
                <?php echo render_input('name', 'lead_add_edit_name', $value); ?>
                <?php $value = (isset($lead) ? $lead->title : ''); ?>
                <?php echo render_input('title', 'lead_title', $value); ?>
                <?php $value = (isset($lead) ? $lead->email : ''); ?>
                <?php echo render_input('email', 'lead_add_edit_email', $value); ?>
                <?php if ((isset($lead) && empty($lead->website)) || !isset($lead)) {
                    $value = (isset($lead) ? $lead->website : '');
                    echo render_input('website', 'lead_website', $value);
                    } else { ?>
                    <div class="form-group">
                        <label for="website"><?php echo _l('lead_website'); ?></label>
                        <div class="input-group">
                            <input type="text" name="website" id="website" value="<?php echo e($lead->website); ?>"
                                class="form-control">
                            <div class="input-group-addon">
                                <span>
                                    <a href="<?php echo e(maybe_add_http($lead->website)); ?>" target="_blank" tabindex="-1">
                                        <i class="fa fa-globe"></i>
                                    </a>
                                </span>
                            </div>
                        </div>
                    </div>
                <?php }
                $value = (isset($lead) ? $lead->phonenumber : ''); ?>
                <?php echo render_input('phonenumber', 'lead_add_edit_phonenumber', $value); ?>
                <div class="form-group">
                    <label for="lead_value"><?php echo _l('Enquiry value'); ?></label>
                    <div class="input-group" data-toggle="tooltip" title="<?php echo _l('lead_value_tooltip'); ?>">
                        <input type="number" class="form-control" name="lead_value" value="<?php if (isset($lead)) {
                            echo $lead->lead_value;
                            } ?>">
                        <div class="input-group-addon">
                            <?php echo e($base_currency->symbol); ?>
                        </div>
                    </div>
                    </label>
                </div>
                <?php $value = (isset($lead) ? $lead->company : ''); ?>
                <?php echo render_input('company', 'lead_company', $value); ?>
            </div>
            <div class="col-md-6">
                <?php $value = (isset($lead) ? $lead->address : ''); ?>
                <?php echo render_textarea('address', 'lead_address', $value, ['rows' => 1, 'style' => 'height:36px;font-size:100%;']); ?>
                <?php $value = (isset($lead) ? $lead->city : ''); ?>
                <?php echo render_input('city', 'lead_city', $value); ?>
                <?php $value = (isset($lead) ? $lead->state : ''); ?>
                <?php echo render_input('state', 'lead_state', $value); ?>
                <?php
                $countries = get_all_countries();
                $customer_default_country = get_option('customer_default_country');
                $selected = (isset($lead) ? $lead->country : $customer_default_country);
                echo render_select('country', $countries, ['country_id', ['short_name']], 'lead_country', $selected, ['data-none-selected-text' => _l('dropdown_non_selected_tex')]);
                ?>
                <?php $value = (isset($lead) ? $lead->zip : ''); ?>
                <?php echo render_input('zip', 'lead_zip', $value); ?>
                <?php if (!is_language_disabled()) { ?>
                    <div class="form-group">
                        <label for="default_language"
                            class="control-label"><?php echo _l('localization_default_language'); ?></label>
                        <select name="default_language" data-live-search="true" id="default_language"
                            class="form-control selectpicker"
                            data-none-selected-text="<?php echo _l('dropdown_non_selected_tex'); ?>">
                            <option value=""><?php echo _l('system_default_string'); ?></option>
                            <?php foreach ($this->app->get_available_languages() as $availableLanguage) {
                                $selected = '';
                                if (isset($lead)) {
                                    if ($lead->default_language == $availableLanguage) {
                                        $selected = 'selected';
                                        }
                                    } ?>
                                <option value="<?php echo e($availableLanguage); ?>" <?php echo e($selected); ?>>
                                    <?php echo e(ucfirst($availableLanguage)); ?></option>
                                <?php
                                } ?>
                        </select>
                    </div>
                <?php } ?>
            </div>
            <div class="col-md-12">
                <?php $value = (isset($lead) ? $lead->description : ''); ?>
                <?php echo render_textarea('description', 'lead_description', $value); ?>

                <?php $value = (isset($lead) ? $lead->remarks : ''); ?>
                <?php echo render_textarea('remarks', 'Remarks', $value); ?>


                <div class="row">
                    <div class="col-md-12">
                        <?php if (!isset($lead)) { ?>
                            <div class="lead-select-date-contacted hide">
                                <?php echo render_datetime_input('custom_contact_date', 'lead_add_edit_datecontacted', '', ['data-date-end-date' => date('Y-m-d')]); ?>
                            </div>
                        <?php } else { ?>
                            <?php echo render_datetime_input('lastcontact', 'leads_dt_last_contact', _dt($lead->lastcontact), ['data-date-end-date' => date('Y-m-d')]); ?>
                        <?php } ?>
                        <div class="checkbox-inline checkbox checkbox-primary<?php if (isset($lead)) {
                            echo ' hide';
                            } ?><?php if (isset($lead) && (is_lead_creator($lead->id) || staff_can('edit', 'leads'))) {
                                 echo ' lead-edit';
                                 } ?>">
                            <input type="checkbox" name="is_public" <?php if (isset($lead)) {
                                if ($lead->is_public == 1) {
                                    echo 'checked';
                                    }
                                }
                            ; ?> id="lead_public">
                            <label for="lead_public"><?php echo _l('lead_public'); ?></label>
                        </div>
                        <?php if (!isset($lead)) { ?>
                            <div class="checkbox-inline checkbox checkbox-primary">
                                <input type="checkbox" name="contacted_today" id="contacted_today" checked>
                                <label for="contacted_today"><?php echo _l('lead_add_edit_contacted_today'); ?></label>
                            </div>
                        <?php } ?>
                    </div>
                </div>
            </div>
            <div class="col-md-12 mtop15">
                <?php $rel_id = (isset($lead) ? $lead->id : false); ?>
                <?php echo render_custom_fields('leads', $rel_id); ?>
            </div>
            <div class="clearfix"></div>
        </div>
    </div>
    <?php if (isset($lead)) { ?>
        <div class="lead-latest-activity tw-mb-3 lead-view">
            <div class="lead-info-heading">
                <h4><?php echo _l('lead_latest_activity'); ?></h4>
            </div>
            <div id="lead-latest-activity" class="pleft5"></div>
        </div>
    <?php } ?>
    <?php if ($lead_locked == false) { ?>
        <div class="lead-edit<?php echo isset($lead) ? ' hide' : ''; ?>">
            <hr class="-tw-mx-4 tw-border-neutral-200" />
            <button type="submit" class="btn btn-primary pull-right lead-save-btn" id="lead-form-submit">
                <?php echo _l('submit'); ?>
            </button>
            <button type=" button" class="btn btn-default pull-right mright5" data-dismiss="modal">
                <?php echo _l('close'); ?>
            </button>
        </div>
    <?php } ?>
    <div class="clearfix"></div>
    <?php echo form_close(); ?>
</div>
<style>
    .w-50 {
        width: 50%;
    }
    .upper-right {
        width: 26%;
        margin-left: auto;
    }
    .bottom-right {
        text-align: right;
        padding-right: 4rem !important;
    }
    .num-list{
        list-style: decimal;
        margin-left: 2rem;
    }
</style>
<?php if (isset($lead) && $lead_locked == true) { ?>
    <script>
    $(function() {
      
    


    
        // Set all fields to disabled if lead is locked
        $.each($('.lead-wrapper').find('input, select, textarea'), function() {
            $(this).attr('disabled', true);
            if ($(this).is('select')) {
                $(this).selectpicker('refresh');
            }
        });

  
    
  
    });
    </script>
<?php } ?>
