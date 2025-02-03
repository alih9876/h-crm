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
                                <?php foreach ($sale_meeting_dates as $date): ?>
                                    <th><?php echo date('d-M', strtotime($date['date'])); ?></th>
                                <?php endforeach; ?>
                            </tr>
                        </thead>
                        <tbody>

                        <?php foreach ($sale_meeting_attendance_data as $index => $staff): ?>
                                <tr>
                                    <td><?php echo $index + 1; ?></td>
                                    <td style="min-width: 10rem !important;">
                                        <?php echo $staff['firstname'] . ' ' . $staff['lastname']; ?>
                                    </td>
                                    <td style="min-width: 6rem !important;"><?php echo $staff['designation']; ?></td>
                                    <td style="color: white !important;" 
                                        class="<?php echo get_participation_class($staff['participation']); ?>">
                                        <?php echo $staff['participation']; ?>%
                                    </td>
                                    <?php foreach ($staff['attendance_detail'] as $attendance): ?>
                                        <td style="color: white !important;" 
                                            class="<?php echo get_status_class($attendance['status']); ?>">
                                            <?php echo $attendance['status'] ? substr($attendance['status'], 0, 1) : ''; ?>
                                        </td>
                                    <?php endforeach; ?>
                                </tr>
                        <?php endforeach; ?>
                            <!-- <tr>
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
                            </tr> -->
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