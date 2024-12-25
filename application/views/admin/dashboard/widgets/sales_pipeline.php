<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<div class="widget tw-mt-5" id="widget-<?php echo create_widget_id(); ?>" data-name="<?php echo _l('user_widget'); ?>">
    <div class="panel_s user-data">
        <div class="panel-body">
            <div class="widget-dragger"></div>
            <div class="horizontal-scrollable-tabs panel-full-width-tabs">
                <div class="scroller scroller-left arrow-left"><i class="fa fa-angle-left"></i></div>
                <div class="scroller scroller-right arrow-right"><i class="fa fa-angle-right"></i></div>
                <h4 class="tw-text-center">Sales Pipeline</h4>
            </div>
            <div class="tab-content tw-mt-5">
                <?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
                    <table class="table dt-table table-ticket-reports">
                        <thead>
                        <tr>
                            <th><?php echo _l('#'); ?></th>
                            <th><?php echo _l('Segment'); ?></th>
                            <th><?php echo _l('Lead Type'); ?></th>
                            <th><?php echo _l('Customers'); ?></th>
                            <th><?php echo _l('Remarks'); ?></th>
                            <th><?php echo _l('Lead Status'); ?></th>
                        </tr>
                        </thead>
                        <tbody>
                        <tr>
                            <td>1.</td>
                            <td>Commercial</td>
                            <td>Boilers</td>
                            <td>Indus Sugar Mills</td>
                            <td>Lorem ipsum, dolor sit amet consectetur adipisicing elit. Fuga, quidem dicta deserunt quae quo laboriosam illo explicabo? Aperiam facere fugit dignissimos harum tempora a, facilis, illum eveniet mollitia esse libero!</td>
                            <td>
                                <div class="progress tw-mb-0 tw-mt-4 progress-bar-mini">
                                    <div class="progress-bar progress-bar-danger no-percent-text not-dynamic" role="progressbar"
                                        aria-valuenow="34" aria-valuemin="0"
                                        aria-valuemax="100" style="width: 0%"
                                        data-percent="34">
                                    </div>
                                </div>
                            </td>
                        </tr>
                        </tbody>
                    </table>
            </div>
        </div>
    </div>
</div>