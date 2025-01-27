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
                    <?php echo _l('Orderintakes Report'); ?>
                </h4>
                <div class="tw-w-48">
                    <div class="form-group" style="text-align: left;">
                        <label for="active_language" class="control-label tw-pl-1">Fiscal Year</label>
                        <div class="dropdown bootstrap-select form-control bs3">
                            <select name="current_fiscal_year_id"
                                data-live-search="true" id="current_fiscal_year_id" class="form-control selectpicker"
                                data-none-selected-text="Nothing selected" tabindex="-98">
                                <option value="">Select Fiscal Year</option>
                                <option value="1" selected="">2024</option>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="tab-content tw-mt-5 tw-bg-white tw-p-4 tw-rounded-md" style="overflow-x: scroll">
                    <table class="table dt-table order-intake">
                        <thead>
                            <tr>
                                <th><?php echo _l('#'); ?></th>
                                <th style="min-width:12rem; position: sticky; left: 0; z-index: 9;">
                                    <?php echo _l('Customer'); ?></th>
                                <th style="min-width:18rem; position: sticky; left: 12rem; z-index: 9;">
                                    <?php echo _l('Item Description'); ?></th>
                                <th><?php echo _l('1st Qtr'); ?></th>
                                <th></th>
                                <th></th>
                                <th></th>
                                <th><?php echo _l('2nd Qtr'); ?></th>
                                <th></th>
                                <th></th>
                                <th></th>
                                <th><?php echo _l('3rd Qtr'); ?></th>
                                <th></th>
                                <th></th>
                                <th></th>
                                <th><?php echo _l('4th Qtr'); ?></th>
                                <th></th>
                                <th></th>
                                <th></th>
                                <th><?php echo _l('Total'); ?></th>
                            </tr>
                            <tr>
                                <th></th>
                                <th style="width:12rem; position: sticky; left: 0; z-index: 9;"></th>
                                <th style="width:18rem; position: sticky; left: 12rem; z-index: 9;"></th>
                                <th><?php echo _l('Jul-24'); ?></th>
                                <th><?php echo _l('Aug-24'); ?></th>
                                <th><?php echo _l('Sep-24'); ?></th>
                                <th><?php echo _l('Total'); ?></th>
                                <th><?php echo _l(line: 'Oct-24'); ?></th>
                                <th><?php echo _l('Nov-24'); ?></th>
                                <th><?php echo _l('Dec-24'); ?></th>
                                <th><?php echo _l('Total'); ?></th>
                                <th><?php echo _l('Jan-24'); ?></th>
                                <th><?php echo _l('Feb-24'); ?></th>
                                <th><?php echo _l('Mar-24'); ?></th>
                                <th><?php echo _l('Total'); ?></th>
                                <th><?php echo _l('Apr-24'); ?></th>
                                <th><?php echo _l('May-24'); ?></th>
                                <th><?php echo _l('June-24'); ?></th>
                                <th><?php echo _l('Total'); ?></th>
                                <th></th>
                                </tbody>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td class="tw-bg-white">1</td>
                                <td class="tw-bg-white" style="min-width:12rem; position: sticky; left: 0; z-index: 9;"
                                    class="tw-font-bold">Sugar</td>
                                <td class="tw-bg-white"
                                    style="min-width:18rem; position: sticky; left: 12rem; z-index: 9;"></td>
                                <td class="tw-bg-white"></td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                            </tr>
                            <tr>
                                <td class="tw-bg-white">2</td>
                                <td class="tw-bg-white" style="min-width:12rem; position: sticky; left: 0; z-index: 9;">
                                    Macca Sugar Mills</td>
                                <td class="tw-bg-white"
                                    style="min-width:18rem; position: sticky; left: 12rem; z-index: 9;">Two Roller Mills
                                    28"x56" or 30"x60"</td>
                                <!-- 1st Quarter -->
                                <td class="tw-bg-white" class="tw-font-bold"></td>
                                <td class="tw-bg-white" class="tw-font-bold"></td>
                                <td class="tw-bg-white" class="tw-font-bold"></td>
                                <td class="tw-bg-white" class="tw-font-bold"></td>
                                <!-- 2nd Quarter -->
                                <td class="tw-bg-white" class="tw-font-bold"></td>
                                <td class="tw-bg-white" class="tw-font-bold"></td>
                                <td class="tw-bg-white" class="tw-font-bold"></td>
                                <td class="tw-bg-white" class="tw-font-bold"></td>
                                <!-- 3rd Quarter -->
                                <td class="tw-bg-white" class="tw-font-bold">75</td>
                                <td class="tw-bg-white" class="tw-font-bold"></td>
                                <td class="tw-bg-white" class="tw-font-bold"></td>
                                <td class="tw-bg-white" class="tw-font-bold">75.0</td>
                                <!-- 4th Quarter -->
                                <td class="tw-bg-white" class="tw-font-bold"></td>
                                <td class="tw-bg-white" class="tw-font-bold"></td>
                                <td class="tw-bg-white" class="tw-font-bold"></td>
                                <td class="tw-bg-white" class="tw-font-bold"></td>
                                <!-- Total -->
                                <td class="tw-bg-white" class="tw-font-bold">75.0</td>
                            </tr>
                            <tr>
                                <td class="tw-bg-white">3</td>
                                <td class="tw-bg-white" style="min-width:12rem; position: sticky; left: 0; z-index: 9;"
                                    class="tw-font-bold"> Sub-Total Sugar </td>
                                <td class="tw-bg-white"
                                    style="min-width:18rem; position: sticky; left: 12rem; z-index: 9;"></td>
                                <!-- 1st Quarter -->
                                <td class="tw-bg-white" class="tw-font-bold"></td>
                                <td class="tw-bg-white" class="tw-font-bold"></td>
                                <td class="tw-bg-white" class="tw-font-bold"></td>
                                <td class="tw-bg-white" class="tw-font-bold"></td>
                                <!-- 2nd Quarter -->
                                <td class="tw-bg-white" class="tw-font-bold"></td>
                                <td class="tw-bg-white" class="tw-font-bold"></td>
                                <td class="tw-bg-white" class="tw-font-bold"></td>
                                <td class="tw-bg-white" class="tw-font-bold"></td>
                                <!-- 3rd Quarter -->
                                <td class="tw-bg-white" class="tw-font-bold">75</td>
                                <td class="tw-bg-white" class="tw-font-bold"></td>
                                <td class="tw-bg-white" class="tw-font-bold"></td>
                                <td class="tw-bg-white" class="tw-font-bold">75.0</td>
                                <!-- 4th Quarter -->
                                <td class="tw-bg-white" class="tw-font-bold"></td>
                                <td class="tw-bg-white" class="tw-font-bold"></td>
                                <td class="tw-bg-white" class="tw-font-bold"></td>
                                <td class="tw-bg-white" class="tw-font-bold"></td>
                                <!-- Total Quarter -->
                                <td class="tw-bg-white" class="tw-font-bold">75.0</td>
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