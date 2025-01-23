<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<div class="widget tw-mt-5" id="widget-<?php echo create_widget_id(); ?>" data-name="<?php echo _l('user_widget'); ?>">
    <div class="panel_s user-data">
        <div class="panel-body">
            <div class="widget-dragger"></div>
            <div class="horizontal-scrollable-tabs panel-full-width-tabs">
                <div class="scroller scroller-left arrow-left"><i class="fa fa-angle-left"></i></div>
                <div class="scroller scroller-right arrow-right"><i class="fa fa-angle-right"></i></div>
                <h4 class="tw-text-center">Inquiries</h4>
            </div>
            <div class="tab-content tw-mt-5">
                <?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
                    <table class="table dt-table table-ticket-reports">
                        <thead>
                        <tr>
                            <th><?php echo _l('#'); ?></th>
                            <th><?php echo _l('Name'); ?></th>
                            <th><?php echo _l('Segment'); ?></th>
                            <th><?php echo _l('Sector'); ?></th>
                            <th><?php echo _l('Member'); ?></th>
                            <th><?php echo _l('Remarks'); ?></th>
                            <th><?php echo _l('Enquiry Status'); ?></th>
                        </tr>
                        </thead>
                        <tbody>
                        <?php foreach ($inquiries as $key=> $inq) {
                                if($key + 1 > 5){
                                    break;
                                }
                            ?>
                            <tr>
                                <td>
                                    <?php echo e($key+1); ?>
                                </td>
                                <td>      
                                    <span>
                                        <?php echo e($inq['name']); ?>
                                    </span>
                                </td>
                                <td>      
                                    <span>
                                        <?php echo e($inq['segment']); ?>
                                    </span>
                                </td>
                                <td>
                                    <span>
                                        <?php echo e($inq['sector_name']); ?>
                                    </span>
                                </td>
                                <td>
                                    <span>
                                        <?php echo e($inq['member_first_name'].' '.$inq['member_last_name']); ?>
                                    </span>
                                </td>

                                <td>
                                    <span>
                                        <?php
                                            $decodedString = html_entity_decode($inq['remarks']);
                                            $plainText = strip_tags($decodedString);
                                            $formattedText = wordwrap($plainText, 120, "\n", true);
                                        ?>
                                        <?php echo e($inq['remarks'] ? $formattedText : ''); ?>
                                    </span>
                                </td>
                                <td>
                                <div class="circular-progress" data-percent="<?php echo $inq['enquiry_status'] ?>"
                                    data-total="100" data-color=" #6f7e92" data-light-color="#c9d4e1">
                                    <div class="inner-circle">
                                        <?php echo e($inq['enquiry_status']); ?>
                                    </div>
                                </div>
                                </td>
                            </tr>
                        <?php } ?>
                        <!-- <tr>
                            <td>1.</td>
                            <td>Commercial</td>
                            <td>Boilers</td>
                            <td>Indus Sugar Mills</td>
                            <td>Lorem ipsum, dolor sit amet consectetur adipisicing elit. Fuga, quidem dicta deserunt quae quo laboriosam illo explicabo? Aperiam facere fugit dignissimos harum tempora a, facilis, illum eveniet mollitia esse libero!</td>
                            <td>
                                <div class="circular-progress" data-percent="24"
                                    data-total="89" data-color=" #6f7e92" data-light-color="#c9d4e1">
                                    <div class="inner-circle">
                                        <?php echo e($total_leads_converted); ?>%
                                    </div>
                                </div>
                            </td>
                        </tr> -->
                        </tbody>
                    </table>
            </div>
        </div>
    </div>
    <style>
        .circular-progress {
            position: relative;
            width: 60px;
            height: 60px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            background: conic-gradient(#A8ECE2 0%, #e0e0e0 0%);
        }

        .inner-circle {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            background-color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 12px;
            font-weight: bold;
            color: #333;
        }

        .w-65 {
            width: 70%;
        }
    </style>
    <script>
        document.addEventListener( "DOMContentLoaded", () =>
        {
            const progressBars = document.querySelectorAll( ".circular-progress" );

            progressBars.forEach( bar =>
            {
                const currentValue = parseFloat( bar.dataset.percent ) || 0;
                const totalValue = parseFloat( bar.dataset.total ) || 1;

                const percent = ( currentValue / totalValue ) * 100;

                const color = bar.dataset.color || "#1bcfb4";
                const lightColor = bar.dataset.lightColor || "#A8ECE2";

                // const gradient = `conic-gradient(
                //     ${ color } ${ percent }%, 
                //     ${ lightColor } ${ percent }%
                // )`;
                const gradient = `conic-gradient(
                    ${ color } ${ percent }, 
                    ${ lightColor } ${ percent }
                )`;

                bar.style.background = gradient;

                // bar.querySelector( ".inner-circle" ).textContent = `${ Math.round( percent ) }%`;
                bar.querySelector( ".inner-circle" ).textContent = `${ Math.round( percent ) }`;
            } );
        } );

    </script>
</div>