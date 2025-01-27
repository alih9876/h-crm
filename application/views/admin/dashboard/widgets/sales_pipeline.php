
<?php if($allEnquiries > 0){ ?>
<div class="tw-bg-white panel_s tw-rounded-md" style="display: block;margin: 0;padding: 0.5rem; width: 100%;">
    <div class="horizontal-tabs">
        <ul class="nav nav-tabs nav-tabs-horizontal" style="margin-bottom: 0 !important;" role="tablist">
            <li role="presentation" class="active">
                <a href="#all_enquiries" aria-controls="all_enquiries" role="tab" data-toggle="tab">
                    <i class="fa fa-list menu-icon"></i> <?php echo _l('All'); ?>
                </a>
            </li>
            <li role="presentation">
                <a href="#team_wise_enquiries" onclick="init_table_staff_projects(true);" aria-controls="team_wise_enquiries"
                    role="tab" data-toggle="tab">
                    <i class="fa fa-users menu-icon"></i> <?php echo _l('Member'); ?>
                </a>
            </li>
        </ul>
    </div>
    <div class="tab-content tw-mt-2">
        <div role="tabpanel" class="tab-pane active" id="all_enquiries">
            <figure class="highcharts-figure">
                <div id="container_all_enquiries"></div>
            </figure>
        </div>
        <div role="tabpanel" class="tab-pane" id="team_wise_enquiries">
            <figure class="highcharts-figure">
                <div id="container_team_wise_enquiries"></div>
            </figure>
        </div>
    </div>
  
<?php  }?>

    <script>
        // Highcharts.chart( 'container_all_enquiries', {
        //     chart: {
        //         type: 'column'
        //     },
        //     title: {
        //         text: 'Enquiries'
        //     },
        //     subtitle: {
        //         text: ''
        //     },
        //     xAxis: {
        //         categories: [ 'A'],
           
        //         crosshair: true,
        //         accessibility: {
        //             description: 'Categories'
        //         }
        //     },
        //     credits: {
        //         enabled: false
        //     },
        //     yAxis: {
        //         min: 0,
        //         title: {
        //             text: 'Budget (Mn)'
        //             // text: ''
        //         },
        //         labels: {
        //             formatter: function() {
        //                 return 'Rs. ' + this.value + ' Mn';
        //             }
        //         }
        //     },
        //     tooltip: {
        //         // valueSuffix: ''
        //         valueSuffix: ' Mn',
        //          valuePrefix: 'Rs. '
        //     },
        //     plotOptions: {
        //         column: {
        //             pointPadding: 0.2,
        //             borderWidth: 0
        //         }
        //     },
        //     series: [
        //         {
        //             name: 'Target',
        //             data: [<?= $allBudget ?>]
        //         },
        //         {
        //             name: 'Achieved',
        //             data: [<?= $allAchieved ?>]
        //         }
        //     ]
        // } );


        Highcharts.chart('container_all_enquiries', {
            chart: {
                type: 'bar'
            },
            title: {
                text: 'Enquiries'
            },
            xAxis: {
                categories: ['Enquiries']
            },
            yAxis: {
                min: 0,
                allowDecimals: false, // Ensures no decimals are shown
                tickInterval: 1, // Sets the interval to 1
                title: {
                    text: 'Number of Enquiries'
                }
            },
            credits: {
                enabled: false
            },
            series: [{
                name: 'Enquiries',
                data: [<?= $allEnquiries; ?>]
            }]
        });


    </script>

<script>
    Highcharts.chart( 'container_team_wise_enquiries', {
            chart: {
                type: 'column'
            },
            title: {
                text: 'Member wise Enquiries'
            },
            xAxis: {
                categories: [ <?= $enquiryMembersNames ?> ], // List of member names
                crosshair: true,
                accessibility: {
                    description: 'Members'
                }
            },
            yAxis: {
                min: 0,
                allowDecimals: false, // Ensure whole numbers
                title: {
                    text: 'Number of Enquiries'
                }
            },
        
            tooltip: {
                outside: false,
                formatter: function () {
                    return `<b>${this.key}</b><br>` +
                           `Number Of Enquiries: ${this.points[0].point.y}<br>`;
                },
                shared: true // Allows multiple series to be displayed in the tooltip
            },

        
            plotOptions: {
                column: {
                    pointPadding: 0.2,
                    borderWidth: 0,
                    dataLabels: {
                        useHTML: true,
                        enabled: true,
                        formatter: function () {
                            return `<div style="text-align: center;">
                                    <img src="${ this.point.image }" style="width: 50px; height: 50px; border-radius: 50%; margin-bottom: 5px;" />
                                    <br>${ this.y }
                            </div>`;

                            return `Total: ${this.y}`;
                        }
                    }
                }
            },


            series: [
                {
                    name: 'Enquiries',
                    data: <?= $enquiryMembersImages ?> // Pass combined data for each person
                }
            ],

            credits: {
                enabled: false
            }
        } );

     

</script>
</div>





















<!-- <?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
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

                const gradient = `conic-gradient(
                    ${ color } ${ percent }, 
                    ${ lightColor } ${ percent }
                )`;

                bar.style.background = gradient;

                bar.querySelector( ".inner-circle" ).textContent = `${ Math.round( percent ) }`;
            } );
        } );

    </script>
</div> -->