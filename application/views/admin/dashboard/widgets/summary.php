<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<div class="widget tw-mt-5" id="widget-<?php echo create_widget_id(); ?>" data-name="<?php echo _l('user_widget'); ?>">
    <div class="panel_s user-data">
        <div class="panel-body">
            <div class="widget-dragger"></div>
            <div class="horizontal-scrollable-tabs panel-full-width-tabs">
                <div class="scroller scroller-left arrow-left"><i class="fa fa-angle-left"></i></div>
                <div class="scroller scroller-right arrow-right"><i class="fa fa-angle-right"></i></div>
                <h4 class="tw-text-center">SUMMARY - BUDGET</h4>
            </div>
            <div class="tab-content tw-mt-5 tw-bg-white tw-p-4 tw-rounded-md">
                <table class="table dt-table">
                    <thead>
                        <tr>
                            <th><?php echo _l('#'); ?></th>
                            <th><?php echo _l('Name'); ?></th>
                            <th><?php echo _l('Sector'); ?></th>
                            <th><?php echo _l('Designation'); ?></th>
                            <th><?php echo _l('Targets 2024-25'); ?></th>
                            <th><?php echo _l('Percentage'); ?></th>
                            <th><?php echo _l('Achieved'); ?></th>
                            <th><?php echo _l('Remaining'); ?></th>
                            <th><?php echo _l('Achieved %'); ?></th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>1.</td>
                            <td>Maj Shahzad</td>
                            <td>Defense</td>
                            <td>Head Def</td>
                            <td>1,420</td>
                            <td>31%</td>
                            <td> 405 </td>
                            <td> 1,016 </td>
                            <td>28%</td>
                        </tr>
                    </tbody>
                    <tfoot>
                        <th colspan="4">Total</th>
                        <th> 4,577 </th>
                        <th> </th>
                        <th> 602 </th>
                        <th> 3,975 </th>
                        <th>13%</th>
                    </tfoot>
                </table>
            </div>
            <div class="tab-content tw-mt-5 tw-bg-white tw-p-4 tw-rounded-md">
                <table class="table dt-table">
                    <thead>
                        <tr>
                            <th><?php echo _l('#'); ?></th>
                            <th><?php echo _l('Sales Person'); ?></th>
                            <th><?php echo _l('Sector'); ?></th>
                            <th><?php echo _l('Jul-24'); ?></th>
                            <th><?php echo _l('Aug-24'); ?></th>
                            <th><?php echo _l('Sep-24'); ?></th>
                            <th><?php echo _l('Total'); ?></th>
                            <th><?php echo _l('Oct-24'); ?></th>
                            <th><?php echo _l('Nov-24'); ?></th>
                            <th><?php echo _l('Dec-24'); ?></th>
                            <th><?php echo _l('Total'); ?></th>
                            <th><?php echo _l('Jan-25'); ?></th>
                            <th><?php echo _l('Feb-25'); ?></th>
                            <th><?php echo _l('Mar-25'); ?></th>
                            <th><?php echo _l('Total'); ?></th>
                            <th><?php echo _l('Apr-25'); ?></th>
                            <th><?php echo _l('May-25'); ?></th>
                            <th><?php echo _l('June-25'); ?></th>
                            <th><?php echo _l('Total'); ?></th>
                            <th><?php echo _l('Grand Total'); ?></th>
                            
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>1.</td>
                            <td>Shakeel Ahmad</td>
                            <td>Bridges, Structures</td>
                            <td></td>
                            <td></td>
                            <td>23</td>
                            <td>23</td>
                            <td>341</td>
                            <td></td>
                            <td></td>
                            <td>341</td>
                            <td></td>
                            <td>200</td>
                            <td></td>
                            <td>200</td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td>564</td>
                        </tr>
                    </tbody>
                    <tfoot>
                        <th colspan="3">Total</th>
                        <th>22 </th>
                        <th>20</th>
                        <th>532</th>
                        <th> 574 </th>
                        <th></th>
                        <th></th>
                        <th></th>
                        <th></th>
                        <th></th>
                        <th></th>
                        <th></th>
                        <th></th>
                        <th></th>
                        <th></th>
                        <th></th>
                        <th></th>
                        <th>452</th>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>
</div>