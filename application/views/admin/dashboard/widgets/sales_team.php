<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<div class="widget" id="widget-<?php echo create_widget_id(); ?>" data-name="<?php echo _l('user_widget'); ?>">
    <div class="panel_s user-data">
        <div class="panel-body">
            <div class="widget-dragger"></div>
            <div class="horizontal-scrollable-tabs panel-full-width-tabs">
                <div class="scroller scroller-left arrow-left"><i class="fa fa-angle-left"></i></div>
                <div class="scroller scroller-right arrow-right"><i class="fa fa-angle-right"></i></div>
                <h4 class="tw-text-center">Sales Team</h4>
            </div>
            <div class="tab-content tw-mt-5">
                <?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
                    <table class="table dt-table table-ticket-reports">
                        <thead>
                        <tr>
                            <th><?php echo _l('#'); ?></th>
                            <th><?php echo _l('Name'); ?></th>
                            <th><?php echo _l('Designation'); ?></th>
                            <th><?php echo _l('Sector'); ?></th>
                            <th><?php echo _l('Email'); ?></th>
                            <th><?php echo _l('Picture'); ?></th>
                        </tr>
                        </thead>
                        <tbody>
                        <tr>
                            <td>1.</td>
                            <td>Name</td>
                            <td>Director</td>
                            <td>Marketing</td>
                            <td>name@email.com</td>
                            <td>
                                <img class="tw-w-10 tw-h-10 tw-rounded-full" src="https://freesvg.org/img/1459344336.png" alt="">
                            </td>
                        </tr>
                        </tbody>
                    </table>
            </div>
        </div>
    </div>
</div>