<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<?php init_head(); ?>
<div id="wrapper">
    <div class="content">
        <div class="">
            <div style="text-align:center" class="">
                <h4
                    class="tw-mt-0 tw-font-semibold tw-text-lg tw-text-neutral-700 tw-ml-2.5 tw-inline-flex tw-items-center">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                        stroke="currentColor" class="tw-w-5 tw-h-5 tw-mr-1.5 tw-ml-1">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25M9 16.5v.75m3-3v3M15 12v5.25m-4.5-15H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z" />
                    </svg>
                    <?php echo _l('Lost Order Analysis- Feasible Report'); ?>
                </h4>
                <div class="tw-flex tw-pl-2 tw-mx-auto">
                    <div class="tw-w-28 tw-text-start tw-font-medium tw-mr-4">
                        <span class="tw-text-sm">Report Date:</span><br>
                    </div>
                    <div class="tw-w-28 tw-text-start">
                        <span class="tw-text-sm">10/22/2024</span><br>
                    </div>
                </div>
                <div class="tab-content tw-mt-5 tw-bg-white tw-p-4 tw-rounded-md" style="overflow-x: scroll">
                    <table class="table dt-table">
                        <thead>
                            <tr>
                                <th><?php echo _l('#'); ?></th>
                                <th><?php echo _l('Refernce Enquiry No'); ?></th>
                                <th><?php echo _l('Customer Name'); ?></th>
                                <th><?php echo _l('Product / Project Name'); ?></th>
                                <th><?php echo _l('Product/ Project Group'); ?></th>
                                <th><?php echo _l('Offer Value Exclusive of Taxes (PKR) Millions'); ?></th>
                                <th><?php echo _l('Lost To'); ?></th>
                                <th><?php echo _l('Competitor Value (PKR) Millions'); ?></th>
                                <th><?php echo _l('Reason of Order Lost'); ?></th>
                                <th><?php echo _l('Dealing Officer'); ?></th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>1</td>
                                <td>9424035</td>
                                <td>POF, JBH</td>
                                <td>C.I. Bottle for Acetone Material Cast Iron</td>
                                <td>Defense Sector MW</td>
                                <td>211</td>
                                <td></td>
                                <td></td>
                                <td>Only FFW data received on 25.07.2024 and the same date was the tender submission date.</td>
                                <td>Qaiser Naeem</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
</div>
<?php init_tail(); ?>
</body>

</html>