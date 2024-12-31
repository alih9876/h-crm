<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<div class="row">
    <div class="col-md-12 project-overview-left">
        <div class="panel_s">
            <div class="panel-body">
                <div class="row">
                    <div align="center" class="col-md-12">
                        <h4 class="tw-font-semibold tw-text-base">
                            <?php echo _l('SALES & MARKETING DEPARTMENT'); ?>
                        </h4>
                        <h5 class="tw-font-semibold tw-text-sm tw-mb-4">
                            <?php echo _l('ORDER PROCESSING ADVICE'); ?>
                        </h5>
                        <hr class="hr-panel-separator" />
                    </div>
                    <div class="col-md-12">
                        <div class="tw-w-full tw-flex">
                            <div class="w-50 tw-flex">
                                <div class="w-50 tw-font-bold">Format Code No:</div>
                                <div class="w-50">FT-4-01/2</div>
                            </div>
                            <div class="w-50 tw-flex">
                                <div class="w-50 tw-font-bold">Revision No:</div>
                                <div class="w-50">1</div>
                            </div>
                        </div>
                        <div class="tw-w-full tw-flex">
                            <div class="w-50 tw-flex">
                                <div class="w-50 tw-font-bold">Ref. No:</div>
                                <div class="w-50">S&M/Conf-2024/602502/</div>
                            </div>
                            <div class="w-50 tw-flex">
                                <div class="w-50 tw-font-bold">Dated:</div>
                                <div class="w-50">05-12-2024</div>
                            </div>
                        </div>
                        <div class="tw-w-full tw-flex">
                            <div class="w-50 tw-flex">
                                <div class="w-50 tw-font-bold">TO:</div>
                                <div class="w-50">COO</div>
                            </div>
                            <div class="w-50 tw-flex">
                                <div class="w-50 tw-font-bold">FROM:</div>
                                <div class="w-50">DIRECTOR (S&M)</div>
                            </div>
                        </div>
                        <br>
                        <div class="tw-w-full tw-font-bold">SALE ORDER # 602502</div>
                        <br>
                        <div class="tw-w-full tw-flex">
                            <div class="w-50 tw-flex">
                                <div class="w-50 tw-font-bold">Customer:</div>
                                <div class="w-50">Pakistan Railways, Lahore</div>
                            </div>
                        </div>
                        <div class="tw-w-full tw-flex">
                            <div class="w-50 tw-flex">
                                <div class="w-50 tw-font-bold">Contract Agreement :</div>
                                <div class="w-50">01/TMW/Lahore/Crane/2024-25</div>
                            </div>
                            <div class="w-50 tw-flex">
                                <div class="w-50 tw-font-bold">Dated:</div>
                                <div class="w-50">30-11-2024</div>
                            </div>
                        </div>
                        <br>
                        <div class="tw-w-full tw-font-bold">Product:</div>
                        <div class="tw-w-full">Supply Installation, Commissioning of Overhead Electric Travelling Crane having capacity (5) Ton at Track Machine Workshop, Lahore – Qty 01</div>
                        <br>
                        <div class="tw-w-full tw-flex">
                            <div class="w-50 tw-flex">
                                <div class="w-50 tw-font-bold">Order Value:</div>
                                <div class="w-50">
                                    <strong>Rs. 20,650,000/-</strong>
                                    <span>Inclusive of GST</span>
                                </div>
                            </div>
                        </div>
                        <div class="tw-w-full tw-flex">
                            <div class="w-50 tw-flex">
                                <div class="w-50 tw-font-bold">Terms of Payment:</div>
                                <div class="w-50">
                                    As per Contract Agreement (copy enclosed)   
                                </div>
                            </div>
                        </div>
                        <br>
                        <div class="tw-w-full tw-flex">
                            <div class="w-50 tw-flex">
                                <div class="w-50 tw-font-bold">Delivery Date:</div>
                                <div class="w-50">
                                31-07-2025
                                </div>
                            </div>
                        </div>
                        <br>
                        <div class="tw-w-full tw-font-bold">Remarks:</div>
                        <div class="tw-w-full">Cost Sheet along with Quotation of Chinese Manufacturer is enclosed. All Vendor Supplies / Subcontracting work should include 02 Years warranty along with other TORs as per enclosed contract agreement.</div>
                        <br>
                        <div class="tw-w-full bottom-right">
                            <div class="tw-w-full tw-font-bold">Qasim Rehman Siddiqui</div>
                            <div class="tw-w-full">CDy. Manager (S&M)</div>
                        </div>
                        <br>
                        <div class="tw-w-full bottom-left">
                            <div class="tw-w-full tw-font-bold">Syed Rizwan Ali</div>
                            <div class="tw-w-full">Director (S&M)</div>
                        </div>
                        <br>
                        <div class="tw-w-full">
                            Encl:  As above
                        </div>
                        <br>
                        <div class="tw-w-full">
                            C.C:-
                            <ol class="num-list">
                                <li>CFO</li>
                                <li>P.S to MD	 ~ For information please</li>
                            </ol>
                        </div>
                        <br>
                        <!-- <dl class="tw-grid tw-grid-cols-1 tw-gap-x-4 tw-gap-y-5 sm:tw-grid-cols-2">
                            <div class="sm:tw-col-span-1 project-overview-id">
                                <dt class="tw-text-sm tw-font-medium tw-text-neutral-500">
                                    <?php echo _l('Order No. '); ?>
                                </dt>
                                <dd class="tw-mt-1 tw-text-sm tw-text-neutral-900"><?php echo e($order->order_no); ?>
                                </dd>
                            </div>
                            <div class="sm:tw-col-span-1 project-overview-id">
                                <dt class="tw-text-sm tw-font-medium tw-text-neutral-500">
                                    <?php echo _l('Product'); ?>
                                </dt>
                                <dd class="tw-mt-1 tw-text-sm tw-text-neutral-900">
                                    <?php echo e($order->product_name ? $order->product_name : '-'); ?></dd>
                            </div>
                            <div class="sm:tw-col-span-1 project-overview-id">
                                <dt class="tw-text-sm tw-font-medium tw-text-neutral-500">
                                    <?php echo _l('Enquiry'); ?>
                                </dt>
                                <dd class="tw-mt-1 tw-text-sm tw-text-neutral-900">
                                    <?php echo e($order->lead_name ? $order->lead_name : '-'); ?></dd>
                            </div>
                            <div class="sm:tw-col-span-1 project-overview-id">
                                <dt class="tw-text-sm tw-font-medium tw-text-neutral-500">
                                    <?php echo _l('Proposal'); ?>
                                </dt>
                                <dd class="tw-mt-1 tw-text-sm tw-text-neutral-900">
                                    <?php echo e($order->proposal_subject ? $order->proposal_subject : '-'); ?></dd>
                            </div>
                            <div class="sm:tw-col-span-1 project-overview-id">
                                <dt class="tw-text-sm tw-font-medium tw-text-neutral-500">
                                    <?php echo _l('Customer'); ?>
                                </dt>
                                <dd class="tw-mt-1 tw-text-sm tw-text-neutral-900">
                                    <?php echo e($order->client_first_name ? $order->client_first_name . ' ' . $order->client_last_name : '-'); ?>
                                </dd>
                            </div>
                            <div class="sm:tw-col-span-1 project-overview-id">
                                <dt class="tw-text-sm tw-font-medium tw-text-neutral-500">
                                    <?php echo _l('Project'); ?>
                                </dt>
                                <dd class="tw-mt-1 tw-text-sm tw-text-neutral-900">
                                    <?php echo e($order->project_name ? $order->project_name : '-'); ?></dd>
                            </div>
                            <div class="clearfix"></div>
                        </dl> -->
                    </div>
                </div>
                <?php if (!empty($sale_meeting_updates)) { ?>
                    <div class="row">
                        <hr class="hr-panel-separator" />
                        <div align="center" class="col-md-12">
                            <h5 class="tw-font-semibold tw-text-base tw-mb-4">
                                <?php echo _l('Meeting Updates'); ?>
                            </h5>
                            <hr class="hr-panel-separator" />
                        </div>
                        <div class="col-md-12">
                            <table class="table table-bordered table-striped tw-text-sm">
                                <thead>
                                    <tr>
                                        <th class="tw-text-neutral-500"><?php echo _l('#'); ?></th>
                                        <th class="tw-text-neutral-500"><?php echo _l('Date'); ?></th>
                                        <th class="tw-text-neutral-500"><?php echo _l('Edit By'); ?></th>
                                        <th class="tw-text-neutral-500"><?php echo _l('Detail'); ?></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($sale_meeting_updates as $key => $update) { ?>
                                        <tr>
                                            <td class="tw-text-neutral-900"><?php echo e($key + 1); ?></td>
                                            <td class="tw-text-neutral-900">
                                                <?php
                                                $dateTime = new DateTime($update['meeting_update_date']);
                                                ?>
                                                <?php echo e($dateTime->format('d/m/Y')); ?>
                                            </td>
                                            <td class="tw-text-neutral-900">
                                                <?php echo e($update['member_first_name'] . ' ' . $update['member_last_name']); ?>
                                            </td>
                                            <td class="tw-text-neutral-900"><?php echo e($update['meeting_update_detail']); ?>
                                            </td>
                                        </tr>
                                    <?php } ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                <?php } ?>
            </div>
        </div>
        <?php hooks()->do_action('admin_project_overview_end_of_project_overview_left', $project) ?>
    </div>
    <!-- <div class="col-md-6 project-overview-right">
        <div class="row">
            <div class="col-md-<?php echo ($project->deadline ? 6 : 12); ?> project-progress-bars">
                <div class="project-overview-open-tasks">
                    <div class="panel_s">
                        <div class="panel-body !tw-px-5 !tw-py-4">
                            <div class="row">
                                <div class="col-md-9">
                                    <p class="bold text-dark tw-mb-2">
                                        <span dir="ltr"><?php echo e($tasks_not_completed); ?> /
                                            <?php echo e($total_tasks); ?></span>
                                        <?php echo _l('project_open_tasks'); ?>
                                    </p>
                                    <p class="text-muted bold tw-mb-0"><?php echo e($tasks_not_completed_progress); ?>%</p>
                                </div>
                                <div class="col-md-3 text-right">
                                    <i class="fa-regular fa-check-circle<?php echo $tasks_not_completed_progress >= 100 ? ' text-success' : ' text-muted'; ?>"
                                        aria-hidden="true"></i>
                                </div>
                                <div class="col-md-12 mtop5">
                                    <div class="progress no-margin progress-bar-mini">
                                        <div class="progress-bar progress-bar-success no-percent-text not-dynamic"
                                            role="progressbar"
                                            aria-valuenow="<?php echo e($tasks_not_completed_progress); ?>"
                                            aria-valuemin="0" aria-valuemax="100" style="width: 0%"
                                            data-percent="<?php echo e($tasks_not_completed_progress); ?>">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <?php if ($project->deadline) { ?>
            <div class="col-md-6 project-progress-bars project-overview-days-left">
                <div class="panel_s">
                    <div class="panel-body !tw-px-5 !tw-py-4">
                        <div class="row">
                            <div class="col-md-9">
                                <p class="bold text-dark tw-mb-2">
                                    <span dir="ltr"><?php echo e($project_days_left); ?> /
                                        <?php echo e($project_total_days); ?></span>
                                    <?php echo _l('project_days_left'); ?>
                                </p>
                                <p class="text-muted bold tw-mb-0"><?php echo e($project_time_left_percent); ?>%</p>
                            </div>
                            <div class="col-md-3 text-right">
                                <i class="fa-regular fa-calendar-check<?php echo $project_time_left_percent >= 100 ? ' text-success' : ' text-muted'; ?>"
                                    aria-hidden="true"></i>
                            </div>
                            <div class="col-md-12 mtop5">
                                <div class="progress no-margin progress-bar-mini">
                                    <div class="progress-bar no-percent-text not-dynamic <?php echo ($project_time_left_percent == 0) ? 'progress-bar-warning' : 'progress-bar-success'; ?>" role="progressbar" aria-valuenow="<?php echo e($project_time_left_percent); ?>"
                                        aria-valuemin="0" aria-valuemax="100" style="width: 0%"
                                        data-percent="<?php echo e($project_time_left_percent); ?>">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <?php } ?>
        </div>

        <?php if (staff_can('create', 'projects')) { ?>
        <div class="row">
            <?php if ($project->billing_type == 3 || $project->billing_type == 2) { ?>
            <div class="col-md-12 project-overview-logged-hours-finance">
                <div class="panel_s !tw-mb-3">
                    <div class="panel-body !tw-px-5 !tw-py-4">
                        <div class="row">
                            <div class="col-md-3">
                                <?php
                                $data = $this->projects_model->total_logged_time_by_billing_type($project->id);
                                ?>
                                <p class="tw-mb-0 text-muted"><?php echo _l('project_overview_logged_hours'); ?> <span
                                        class="bold"><?php echo e($data['logged_time']); ?></span></p>
                                <p class="bold font-medium tw-mb-0">
                                    <?php echo e(app_format_money($data['total_money'], $currency)); ?></p>
                            </div>
                            <div class="col-md-3">
                                <?php
                                $data = $this->projects_model->data_billable_time($project->id);
                                ?>
                                <p class="tw-mb-0 text-info"><?php echo _l('project_overview_billable_hours'); ?> <span
                                        class="bold"><?php echo e($data['logged_time']); ?></span></p>
                                <p class="bold font-medium tw-mb-0">
                                    <?php echo e(app_format_money($data['total_money'], $currency)); ?></p>
                            </div>
                            <div class="col-md-3">
                                <?php
                                $data = $this->projects_model->data_billed_time($project->id);
                                ?>
                                <p class="tw-mb-0 text-success"><?php echo _l('project_overview_billed_hours'); ?> <span
                                        class="bold"><?php echo e($data['logged_time']); ?></span></p>
                                <p class="bold font-medium tw-mb-0">
                                    <?php echo e(app_format_money($data['total_money'], $currency)); ?></p>
                            </div>
                            <div class="col-md-3">
                                <?php
                                $data = $this->projects_model->data_unbilled_time($project->id);
                                ?>
                                <p class="tw-mb-0 text-danger"><?php echo _l('project_overview_unbilled_hours'); ?>
                                    <span class="bold"><?php echo e($data['logged_time']); ?></span>
                                </p>
                                <p class="bold font-medium tw-mb-0">
                                    <?php echo e(app_format_money($data['total_money'], $currency)); ?></p>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
            <?php } ?>
        </div>
        <div class="row">
            <div class="col-md-12 project-overview-expenses-finance">
                <div class="panel_s">
                    <div class="panel-body !tw-px-5 !tw-py-4">
                        <div class="row">
                            <div class="col-md-3">
                                <p class="tw-mb-0 text-muted"><?php echo _l('project_overview_expenses'); ?></p>
                                <p class="bold font-medium tw-mb-0">
                                    <?php echo e(app_format_money(sum_from_table(db_prefix() . 'expenses', ['where' => ['project_id' => $project->id], 'field' => 'amount']), $currency)); ?>
                                </p>
                            </div>
                            <div class="col-md-3">
                                <p class="tw-mb-0 text-info"><?php echo _l('project_overview_expenses_billable'); ?></p>
                                <p class="bold font-medium tw-mb-0">
                                    <?php echo e(app_format_money(sum_from_table(db_prefix() . 'expenses', ['where' => ['project_id' => $project->id, 'billable' => 1], 'field' => 'amount']), $currency)); ?>
                                </p>
                            </div>
                            <div class="col-md-3">
                                <p class="tw-mb-0 text-success"><?php echo _l('project_overview_expenses_billed'); ?>
                                </p>
                                <p class="bold font-medium tw-mb-0">
                                    <?php echo e(app_format_money(sum_from_table(db_prefix() . 'expenses', ['where' => ['project_id' => $project->id, 'invoiceid !=' => 'NULL', 'billable' => 1], 'field' => 'amount']), $currency)); ?>
                                </p>
                            </div>
                            <div class="col-md-3">
                                <p class="tw-mb-0 text-danger"><?php echo _l('project_overview_expenses_unbilled'); ?>
                                </p>
                                <p class="bold font-medium tw-mb-0">
                                    <?php echo e(app_format_money(sum_from_table(db_prefix() . 'expenses', ['where' => ['project_id' => $project->id, 'invoiceid IS NULL', 'billable' => 1], 'field' => 'amount']), $currency)); ?>
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <?php } ?>
        <div class="project-overview-timesheets-chart">
            <div class="dropdown pull-right">
                <a href="#" class="dropdown-toggle" type="button" id="dropdownMenuProjectLoggedTime"
                    data-toggle="dropdown" aria-haspopup="true" aria-expanded="true">
                    <?php if (!$this->input->get('overview_chart')) {
                        echo _l('this_week');
                        } else {
                        echo _l($this->input->get('overview_chart'));
                        }
                    ?>
                    <span class="caret"></span>
                </a>
                <ul class="dropdown-menu" aria-labelledby="dropdownMenuProjectLoggedTime">
                    <li><a
                            href="<?php echo admin_url('projects/view/' . $project->id . '?group=project_overview&overview_chart=this_week'); ?>"><?php echo _l('this_week'); ?></a>
                    </li>
                    <li><a
                            href="<?php echo admin_url('projects/view/' . $project->id . '?group=project_overview&overview_chart=last_week'); ?>"><?php echo _l('last_week'); ?></a>
                    </li>
                    <li><a
                            href="<?php echo admin_url('projects/view/' . $project->id . '?group=project_overview&overview_chart=this_month'); ?>"><?php echo _l('this_month'); ?></a>
                    </li>
                    <li><a
                            href="<?php echo admin_url('projects/view/' . $project->id . '?group=project_overview&overview_chart=last_month'); ?>"><?php echo _l('last_month'); ?></a>
                    </li>
                </ul>
            </div>
            <div class="clearfix"></div>
            <div class="panel_s">
                <div class="panel-body !tw-px-5 !tw-py-4">
                    <canvas id="timesheetsChart" style="max-height:300px;" width="300" height="300"></canvas>
                </div>
            </div>
        </div>
        <?php hooks()->do_action('admin_project_overview_end_of_project_overview_right', $project) ?>
    </div> -->
</div>
<style>
    .w-50 {
        width: 50%;
    }
    .upper-right {
        width: 26%;
        margin-left: auto;
    }
    .bottom-right {
        text-align: right;
        padding-right: 4rem !important;
    }
    .num-list{
        list-style: decimal;
        margin-left: 1rem;
    }
</style>
<?php if (isset($project_overview_chart)) { ?>
    <script>
        var project_overview_chart = <?php echo json_encode($project_overview_chart); ?>;
    </script>
<?php } ?>