<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<?php $isRTL = (is_rtl() ? 'true' : 'false'); ?>

<!DOCTYPE html>
<html lang="<?php echo e($locale); ?>" dir="<?php echo ($isRTL == 'true') ? 'rtl' : 'ltr' ?>">

<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />

    <style>
.update-cell {
    padding: 8px;
    vertical-align: top;
}

.update-item {
    border: 1px solid #ddd;
    margin-bottom: 4px;
    padding: 6px;
    border-radius: 4px;
    background-color: #f9f9f9;
}

.update-item:last-child {
    margin-bottom: 0;
}









.modal-xl {
    max-width: 95%;
    margin: 1.75rem auto;
}

.tam-row {
    margin-bottom: 15px;
}

.row.flex-nowrap {
    margin-right: 0;
    margin-left: 0;
}

.row.flex-nowrap > [class*="col-"] {
    padding-right: 5px;
    padding-left: 5px;
}

.modal-body-tam {
    /* overflow-x: auto; Enables horizontal scrolling */
    /* white-space: nowrap; Prevents content from wrapping */
    padding: 1rem;
}


.wide-content {
    min-width: 1200px; /* Adjust as needed */
}


.form-group-tam {
    margin-bottom: 1rem;
}

/* Custom scrollbar for better UX */
.overflow-auto::-webkit-scrollbar {
    height: 6px;
}

.overflow-auto::-webkit-scrollbar-track {
    background: #f1f1f1;
}

.overflow-auto::-webkit-scrollbar-thumb {
    background: #888;
    border-radius: 3px;
}

.overflow-auto::-webkit-scrollbar-thumb:hover {
    background: #555;
}


</style>


    <title><?php echo isset($title) ? $title : get_option('companyname'); ?></title>

    <?php echo app_compile_css(); ?>
    <?php render_admin_js_variables(); ?>

    <script>
    var totalUnreadNotifications = <?php echo e($current_user->total_unread_notifications); ?>,
        proposalsTemplates = <?php echo json_encode(get_proposal_templates()); ?>,
        contractsTemplates = <?php echo json_encode(get_contract_templates()); ?>,
        billingAndShippingFields = ['billing_street', 'billing_city', 'billing_state', 'billing_zip', 'billing_country',
            'shipping_street', 'shipping_city', 'shipping_state', 'shipping_zip', 'shipping_country'
        ],
        isRTL = '<?php echo e($isRTL); ?>',
        taskid, taskTrackingStatsData, taskAttachmentDropzone, taskCommentAttachmentDropzone, newsFeedDropzone,
        expensePreviewDropzone, taskTrackingChart, cfh_popover_templates = {},
        _table_api;
    </script>
    <?php app_admin_head(); ?>
</head>

<body <?php echo admin_body_class(isset($bodyclass) ? $bodyclass : ''); ?>>
    <?php hooks()->do_action('after_body_start'); ?>