<div class="tw-bg-white panel_s tw-rounded-md" style="display: block;margin: 0;padding: 2rem; width: 100%;">
    <div class="horizontal-tabs">
        <ul class="nav nav-tabs nav-tabs-horizontal" role="tablist">
            <li role="presentation" class="active">
                <a href="#all_budget" aria-controls="all_budget" role="tab" data-toggle="tab">
                    <i class="fa fa-list menu-icon"></i> <?php echo _l('All'); ?>
                </a>
            </li>
            <li role="presentation">
                <a href="#product_wise_budget" onclick="init_table_staff_projects(true);"
                    aria-controls="product_wise_budget" role="tab" data-toggle="tab">
                    <i class="fa fa-box-open menu-icon"></i> <?php echo _l('Product'); ?>
                </a>
            </li>
            <li role="presentation">
                <a href="#team_wise_budget" onclick="init_table_staff_projects(true);" aria-controls="team_wise_budget"
                    role="tab" data-toggle="tab">
                    <i class="fa fa-users menu-icon"></i> <?php echo _l('Team Member'); ?>
                </a>
            </li>
        </ul>
    </div>
    <div class="tab-content tw-mt-5">
        <div role="tabpanel" class="tab-pane active" id="all_budget">
            <figure class="highcharts-figure">
                <div id="container_all_budget"></div>
            </figure>
        </div>
        <div role="tabpanel" class="tab-pane" id="product_wise_budget">
            <figure class="highcharts-figure">
                <div id="container_product_wise_budget"></div>
            </figure>
        </div>
        <div role="tabpanel" class="tab-pane" id="team_wise_budget">
            <figure class="highcharts-figure">
                <div id="container_team_wise_budget"></div>
            </figure>
        </div>
    </div>
    <script src="https://code.highcharts.com/highcharts.js"></script>
    <script src="https://code.highcharts.com/modules/exporting.js"></script>
    <script src="https://code.highcharts.com/modules/export-data.js"></script>
    <script src="https://code.highcharts.com/modules/accessibility.js"></script>
    <script>
        Highcharts.chart( 'container_all_budget', {
            chart: {
                type: 'column'
            },
            title: {
                text: 'Budget'
            },
            subtitle: {
                text: ''
            },
            xAxis: {
                categories: [ 'A', 'B', 'C', 'D', 'E' ],
                crosshair: true,
                accessibility: {
                    description: 'Categories'
                }
            },
            credits: {
                enabled: false
            },
            yAxis: {
                min: 0,
                title: {
                    text: ''
                }
            },
            tooltip: {
                valueSuffix: ''
            },
            plotOptions: {
                column: {
                    pointPadding: 0.2,
                    borderWidth: 0
                }
            },
            series: [
                {
                    name: 'Target',
                    data: [ 300, 500, 300, 200, 600 ]
                },
                {
                    name: 'Actual',
                    data: [ 200, 600, 200, 200, 300 ]
                }
            ]
        } );
    </script>
    <script>
        Highcharts.chart( 'container_product_wise_budget', {
            chart: {
                type: 'column'
            },
            title: {
                text: 'Product wise Budget'
            },
            subtitle: {
                text: ''
            },
            credits: {
                enabled: false
            },
            xAxis: {
                categories: [ '1', '2', '3', '4', '5' ],
                crosshair: true,
                accessibility: {
                    description: 'Categories'
                }
            },
            yAxis: {
                min: 0,
                title: {
                    text: ''
                }
            },
            tooltip: {
                valueSuffix: ''
            },
            plotOptions: {
                column: {
                    pointPadding: 0.2,
                    borderWidth: 0
                }
            },
            series: [
                {
                    name: 'Target',
                    data: [ 300, 500, 300, 200, 600 ]
                },
                {
                    name: 'Actual',
                    data: [ 200, 600, 200, 200, 300 ]
                }
            ]
        } );
    </script>
    <script>
        Highcharts.chart( 'container_team_wise_budget', {
            chart: {
                type: 'column'
            },
            title: {
                text: 'Team Member wise Budget'
            },
            xAxis: {
                categories: [ 'A', 'B', 'C', 'D', 'E' ],
                crosshair: true,
                accessibility: {
                    description: 'Team Members'
                }
            },
            yAxis: {
                min: 0,
                title: {
                    text: 'Budget'
                }
            },
            tooltip: {
                useHTML: true, 
                outside: true,
                pointFormat: '<b>{series.name}:</b> {point.y}<br>'
            },
            plotOptions: {
                column: {
                    pointPadding: 0.2,
                    borderWidth: 0,
                    dataLabels: {
                        enabled: true,
                        useHTML: true,
                        formatter: function ()
                        {
                            if ( this.series.name === 'Actual' )
                            {
                                return `<div style="text-align: center;">
                                    <img src="${ this.point.image }" style="width: 50px; height: 50px; border-radius: 50%; margin-bottom: 5px;" />
                                    <br>${ this.y }
                                </div>`;
                            } else
                            {
                                return `${ this.y }`;
                            }
                        }
                    }
                }
            },
            series: [
                {
                    name: 'Target',
                    data: [ 400, 600, 500, 300, 700 ] 
                },
                {
                    name: 'Actual',
                    data: [
                        { y: 300, image: 'https://www.gravatar.com/avatar/2c7d99fe281ecd3bcd65ab915bac6dd5?s=250' },
                        { y: 500, image: 'https://www.gravatar.com/avatar/2c7d99fe281ecd3bcd65ab915bac6dd5?s=250' },
                        { y: 400, image: 'https://www.gravatar.com/avatar/2c7d99fe281ecd3bcd65ab915bac6dd5?s=250' },
                        { y: 200, image: 'https://www.gravatar.com/avatar/2c7d99fe281ecd3bcd65ab915bac6dd5?s=250' },
                        { y: 600, image: 'https://www.gravatar.com/avatar/2c7d99fe281ecd3bcd65ab915bac6dd5?s=250' }
                    ]
                }
            ],
            credits: {
                enabled: false
            }
        } );

    </script>
</div>