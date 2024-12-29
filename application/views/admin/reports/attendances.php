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
                    <?php echo _l('Attendance Report'); ?>
                </h4>
                <div class="tw-flex tw-pl-2 tw-mx-auto">
                    <div class="tw-w-28 tw-text-start tw-font-medium tw-mr-4">
                        <span class="tw-text-sm">Meeting</span><br>
                        <span class="tw-text-sm">Frequency</span><br>
                        <span class="tw-text-sm">Time</span><br>
                        <span class="tw-text-sm">Duration</span><br>
                    </div>
                    <div class="tw-w-28 tw-text-start">
                        <span class="tw-text-sm">HMC Sales Review Meeting</span><br>
                        <span class="tw-text-sm">Weekly</span><br>
                        <span class="tw-text-sm">1000</span><br>
                        <span class="tw-text-sm">01 Hour</span><br>
                    </div>
                </div>
                <div class="tab-content tw-mt-5 tw-bg-white tw-p-4 tw-rounded-md" style="overflow-x: scroll">
                    <table class="table dt-table" >
                        <thead>
                            <tr>
                                <th><?php echo _l('#'); ?></th>
                                <th><?php echo _l('Participant'); ?></th>
                                <th><?php echo _l('Role'); ?></th>
                                <th><?php echo _l('Participation'); ?></th>
                                <th><?php echo _l('5-Aug'); ?></th>
                                <th><?php echo _l('12-Aug'); ?></th>
                                <th><?php echo _l('19-Aug'); ?></th>
                                <th><?php echo _l('26-Aug'); ?></th>
                                <th><?php echo _l('2-Sep'); ?></th>
                                <th><?php echo _l('9-Sep'); ?></th>
                                <th><?php echo _l('18-Sep'); ?></th>
                                <th><?php echo _l('25-Sep'); ?></th>
                                <th><?php echo _l('30-Sep'); ?></th>
                                <th><?php echo _l('7-Oct'); ?></th>
                                <th><?php echo _l('14-Oct'); ?></th>
                                <th><?php echo _l('24-Oct'); ?></th>
                                <th><?php echo _l('28-Oct'); ?></th>
                                <th><?php echo _l('4-Nov'); ?></th>
                                <th><?php echo _l('11-Nov'); ?></th>
                                <th><?php echo _l('18-Nov'); ?></th>
                                <th><?php echo _l('25-Nov'); ?></th>
                                <th><?php echo _l('2-Dec'); ?></th>
                                <th><?php echo _l('9-Dec'); ?></th>
                                <th><?php echo _l('16-Dec'); ?></th>
                                <th><?php echo _l('23-Dec'); ?></th>
                                <th><?php echo _l('30-Dec'); ?></th>
                                <th><?php echo _l('6-Jan'); ?></th>
                                <th><?php echo _l('13-Jan'); ?></th>
                                <th><?php echo _l('20-Jan'); ?></th>
                                <th><?php echo _l('27-Jan'); ?></th>
                                <th><?php echo _l('3-Jan'); ?></th>
                                <th><?php echo _l('10-Feb'); ?></th>
                                <th><?php echo _l('17-Feb'); ?></th>
                                <th><?php echo _l('24-Feb'); ?></th>
                                <th><?php echo _l('3-Mar'); ?></th>
                                <th><?php echo _l('10-Mar'); ?></th>
                                <th><?php echo _l('17-Mar'); ?></th>
                                <th><?php echo _l('24-Mar'); ?></th>
                                <th><?php echo _l('31-Mar'); ?></th>
                                <th><?php echo _l('7-Apr'); ?></th>
                                <th><?php echo _l('14-Apr'); ?></th>
                                <th><?php echo _l('21-Apr'); ?></th>
                                <th><?php echo _l('28-Apr'); ?></th>
                                <th><?php echo _l('5-May'); ?></th>
                                <th><?php echo _l('12-May'); ?></th>
                                <th><?php echo _l('19-May'); ?></th>
                                <th><?php echo _l('26-May'); ?></th>
                                <th><?php echo _l('2-Jun'); ?></th>
                                <th><?php echo _l('9-Jun'); ?></th>
                                <th><?php echo _l('16-Jun'); ?></th>
                                <th><?php echo _l('23-Jun'); ?></th>
                                <th><?php echo _l('30-Jun'); ?></th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>1</td>
                                <td style="min-width: 10rem !important;">Syed Rizwan Ali</td>
                                <td style=min-width: 6rem !important;">Chair</td>
                                <td style="color: white !important;" class="tw-bg-success-500">100%</td>
                                <td style="color: white !important;" class="tw-bg-success-500">P</td>
                                <td style="color: white !important;"> </td>
                                <td style="color: white !important;"> </td>
                                <td style="color: white !important;"> </td>
                                <td style="color: white !important;" class="tw-bg-success-500">P</td>
                                <td style="color: white !important;" class="tw-bg-success-500">P</td>
                                <td style="color: white !important;" class="tw-bg-success-500">P</td>
                                <td style="color: white !important;" class="tw-bg-success-500">P</td>
                                <td style="color: white !important;" class="tw-bg-success-500">P</td>
                                <td style="color: white !important;" class="tw-bg-success-500">P</td>
                                <td style="color: white !important;" class="tw-bg-success-500">P</td>
                                <td style="color: white !important;" class="tw-bg-success-500">P</td>
                                <td style="color: white !important;" class="tw-bg-success-500">P</td>
                                <td style="color: white !important;" class="tw-bg-success-500">P</td>
                                <td style="color: white !important;" class="tw-bg-success-500">P</td>
                                <td style="color: white !important;"> </td>
                                <td style="color: white !important;"> </td>
                                <td style="color: white !important;"> </td>
                                <td style="color: white !important;"> </td>
                                <td style="color: white !important;"> </td>
                                <td style="color: white !important;"> </td>
                                <td style="color: white !important;"> </td>
                                <td style="color: white !important;"> </td>
                                <td style="color: white !important;"> </td>
                                <td style="color: white !important;"> </td>
                                <td style="color: white !important;"> </td>
                                <td style="color: white !important;"> </td>
                                <td style="color: white !important;"> </td>
                                <td style="color: white !important;"> </td>
                                <td style="color: white !important;"> </td>
                                <td style="color: white !important;"> </td>
                                <td style="color: white !important;"> </td>
                                <td style="color: white !important;"> </td>
                                <td style="color: white !important;"> </td>
                                <td style="color: white !important;"> </td>
                                <td style="color: white !important;"> </td>
                                <td style="color: white !important;"> </td>
                                <td style="color: white !important;"> </td>
                                <td style="color: white !important;"> </td>
                                <td style="color: white !important;"> </td>
                                <td style="color: white !important;"> </td>
                                <td style="color: white !important;"> </td>
                                <td style="color: white !important;"> </td>
                                <td style="color: white !important;"> </td>
                                <td style="color: white !important;"> </td>
                                <td style="color: white !important;"> </td>
                                <td style="color: white !important;"> </td>
                                <td style="color: white !important;"> </td>
                            </tr>
                            <tr>
                                <td>1</td>
                                <td style=" min-width: 10rem !important;">Maj Shahzad</td>
                                <td style="min-width: 6rem !important;">Head Def</td>
                                <td style="color: white !important;" class="tw-bg-danger-500">56%</td>
                                <td style="color: white !important;" class="tw-bg-success-500">P</td>
                                <td style="color: white !important;"> </td>
                                <td style="color: white !important;"> </td>
                                <td style="color: white !important;"> </td>
                                <td style="color: white !important;"></td>
                                <td style="color: white !important;"></td>
                                <td style="color: white !important;" class="tw-bg-success-500">P</td>
                                <td style="color: white !important;" class="tw-bg-success-500">P</td>
                                <td style="color: white !important;" class="tw-bg-danger-500">P</td>
                                <td style="color: white !important;" class="tw-bg-success-500">P</td>
                                <td style="color: white !important;" class="tw-bg-danger-500">P</td>
                                <td style="color: white !important;" class="tw-bg-danger-500">P</td>
                                <td style="color: white !important;" class="tw-bg-success-500">P</td>
                                <td style="color: white !important;" class="tw-bg-success-500">P</td>
                                <td style="color: white !important;" class="tw-bg-success-500">L</td>
                                <td style="color: white !important;"> </td>
                                <td style="color: white !important;"> </td>
                                <td style="color: white !important;"> </td>
                                <td style="color: white !important;"> </td>
                                <td style="color: white !important;"> </td>
                                <td style="color: white !important;"> </td>
                                <td style="color: white !important;"> </td>
                                <td style="color: white !important;"> </td>
                                <td style="color: white !important;"> </td>
                                <td style="color: white !important;"> </td>
                                <td style="color: white !important;"> </td>
                                <td style="color: white !important;"> </td>
                                <td style="color: white !important;"> </td>
                                <td style="color: white !important;"> </td>
                                <td style="color: white !important;"> </td>
                                <td style="color: white !important;"> </td>
                                <td style="color: white !important;"> </td>
                                <td style="color: white !important;"> </td>
                                <td style="color: white !important;"> </td>
                                <td style="color: white !important;"> </td>
                                <td style="color: white !important;"> </td>
                                <td style="color: white !important;"> </td>
                                <td style="color: white !important;"> </td>
                                <td style="color: white !important;"> </td>
                                <td style="color: white !important;"> </td>
                                <td style="color: white !important;"> </td>
                                <td style="color: white !important;"> </td>
                                <td style="color: white !important;"> </td>
                                <td style="color: white !important;"> </td>
                                <td style="color: white !important;"> </td>
                                <td style="color: white !important;"> </td>
                                <td style="color: white !important;"> </td>
                                <td style="color: white !important;"> </td>
                            </tr>
                            <tr>
                                <td>1</td>
                                <td style="min-width: 10rem !important;">Qasim Rehman</td>
                                <td style="min-width: 6rem !important;">Member</td>
                                <td style="color: white !important;" class="tw-bg-warning-500">75%</td>
                                <td style="color: white !important;" class="tw-bg-success-500">P</td>
                                <td style="color: white !important;"> </td>
                                <td style="color: white !important;"> </td>
                                <td style="color: white !important;"> </td>
                                <td style="color: white !important;" class="tw-bg-success-500">P</td>
                                <td style="color: white !important;" class="tw-bg-success-500">P</td>
                                <td style="color: white !important;" class="tw-bg-success-500">P</td>
                                <td style="color: white !important;" class="tw-bg-success-500">P</td>
                                <td style="color: white !important;" class="tw-bg-success-500">P</td>
                                <td>L</td>
                                <td style="color: white !important;" class="tw-bg-success-500">P</td>
                                <td style="color: white !important;" class="tw-bg-success-500">P</td>
                                <td>L</td>
                                <td>L</td>
                                <td style="color: white !important;" class="tw-bg-success-500">P</td>
                                <td style="color: white !important;"> </td>
                                <td style="color: white !important;"> </td>
                                <td style="color: white !important;"> </td>
                                <td style="color: white !important;"> </td>
                                <td style="color: white !important;"> </td>
                                <td style="color: white !important;"> </td>
                                <td style="color: white !important;"> </td>
                                <td style="color: white !important;"> </td>
                                <td style="color: white !important;"> </td>
                                <td style="color: white !important;"> </td>
                                <td style="color: white !important;"> </td>
                                <td style="color: white !important;"> </td>
                                <td style="color: white !important;"> </td>
                                <td style="color: white !important;"> </td>
                                <td style="color: white !important;"> </td>
                                <td style="color: white !important;"> </td>
                                <td style="color: white !important;"> </td>
                                <td style="color: white !important;"> </td>
                                <td style="color: white !important;"> </td>
                                <td style="color: white !important;"> </td>
                                <td style="color: white !important;"> </td>
                                <td style="color: white !important;"> </td>
                                <td style="color: white !important;"> </td>
                                <td style="color: white !important;"> </td>
                                <td style="color: white !important;"> </td>
                                <td style="color: white !important;"> </td>
                                <td style="color: white !important;"> </td>
                                <td style="color: white !important;"> </td>
                                <td style="color: white !important;"> </td>
                                <td style="color: white !important;"> </td>
                                <td style="color: white !important;"> </td>
                                <td style="color: white !important;"> </td>
                                <td style="color: white !important;" class="tw-bg-success-500">P</td>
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