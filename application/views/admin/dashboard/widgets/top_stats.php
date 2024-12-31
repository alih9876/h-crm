<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<div class="widget relative" id="widget-<?php echo create_widget_id(); ?>" data-name="<?php echo _l('quick_stats'); ?>">
    <!-- <div class="widget-dragger"></div> -->
    <div class="row">
        <?php
        $initial_column = 'col-lg-3';
        if (
            !is_staff_member() && ((staff_cant('view', 'invoices') && staff_cant('view_own', 'invoices') && (get_option('allow_staff_view_invoices_assigned') == 0
                || (get_option('allow_staff_view_invoices_assigned') == 1 && !staff_has_assigned_invoices()))))
        ) {
            $initial_column = 'col-lg-6';
            } elseif (!is_staff_member() || (staff_cant('view', 'invoices') && staff_cant('view_own', 'invoices') && (get_option('allow_staff_view_invoices_assigned') == 1 && !staff_has_assigned_invoices()) || (get_option('allow_staff_view_invoices_assigned') == 0 && (staff_cant('view', 'invoices') && staff_cant('view_own', 'invoices'))))) {
            $initial_column = 'col-lg-4';
            }
        ?>
        <?php if (staff_can('view', 'invoices') || staff_can('view_own', 'invoices') || (get_option('allow_staff_view_invoices_assigned') == '1' && staff_has_assigned_invoices())) { ?>
            <div
                class="tw-p-2 quick-stats-invoices col-xs-12 col-md-6 col-sm-6 <?php echo e($initial_column); ?> tw-mb-2 sm:tw-mb-0">
                <div class="top_stats_wrapper tw-flex tw-items-center">
                    <?php
                    $total_invoices = total_rows(db_prefix() . 'invoices', 'status NOT IN (5,6)' . (staff_cant('view', 'invoices') ? ' AND ' . get_invoices_where_sql_for_staff(get_staff_user_id()) : ''));
                    $total_invoices_awaiting_payment = total_rows(db_prefix() . 'invoices', 'status NOT IN (2,5,6)' . (staff_cant('view', 'invoices') ? ' AND ' . get_invoices_where_sql_for_staff(get_staff_user_id()) : ''));
                    $percent_total_invoices_awaiting_payment = $total_invoices > 0 ? (($total_invoices_awaiting_payment * 100) / $total_invoices) : 0;
                    $percent_total_invoices_awaiting_payment = number_format($percent_total_invoices_awaiting_payment > 0 && $percent_total_invoices_awaiting_payment < 1 ? ceil($percent_total_invoices_awaiting_payment) : $percent_total_invoices_awaiting_payment, 2)
                        ?>
                    <div class="tw-text-neutral-800 mtop5 tw-flex tw-justify-between tw-items-start tw-flex-col w-65">
                        <div class="tw-font-medium tw-inline-flex tw-flex-col text-neutral-600 tw-items-center tw-truncate tw-p-1 tw-rounded-md tw-mb-2"
                            style="background: #A05AFF">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                                stroke="white" class="tw-w-6 tw-h-6 tw-text-neutral-600">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M2.25 18.75a60.07 60.07 0 0115.797 2.101c.727.198 1.453-.342 1.453-1.096V18.75M3.75 4.5v.75A.75.75 0 013 6h-.75m0 0v-.375c0-.621.504-1.125 1.125-1.125H20.25M2.25 6v9m18-10.5v.75c0 .414.336.75.75.75h.75m-1.5-1.5h.375c.621 0 1.125.504 1.125 1.125v9.75c0 .621-.504 1.125-1.125 1.125h-.375m1.5-1.5H21a.75.75 0 00-.75.75v.75m0 0H3.75m0 0h-.375a1.125 1.125 0 01-1.125-1.125V15m1.5 1.5v-.75A.75.75 0 003 15h-.75M15 10.5a3 3 0 11-6 0 3 3 0 016 0zm3 0h.008v.008H18V10.5zm-12 0h.008v.008H6V10.5z" />
                            </svg>
                        </div>
                        <div class="tw-font-medium tw-text-xs tw-mb-1">
                            <?php echo _l('invoices_awaiting_payment'); ?>
                        </div>
                        <div class="tw-font-semibold tw-text-neutral-600 tw-shrink-0">
                            <?php echo e($total_invoices_awaiting_payment); ?> / <?php echo e($total_invoices); ?>
                        </div>
                    </div>
                    <div class="circular-progress" data-percent="<?php echo e($total_invoices_awaiting_payment); ?>"
                        data-total="<?php echo e($total_invoices); ?>" data-color="#A05AFF" data-light-color="#D9BFFF">
                        <div class="inner-circle">
                            <?php echo e($percent_total_invoices_awaiting_payment); ?>%
                        </div>
                    </div>
                </div>
            </div>
        <?php } ?>
        <?php if (is_staff_member()) { ?>
            <div class="tw-p-2 quick-stats-leads col-xs-12 col-md-6 col-sm-6 <?php echo e($initial_column); ?> tw-mb-2 sm:tw-mb-0">
                <div class="top_stats_wrapper tw-flex tw-items-center">
                    <?php
                    $where = '';
                    if (!is_admin()) {
                        $where .= '(addedfrom = ' . get_staff_user_id() . ' OR assigned = ' . get_staff_user_id() . ')';
                        }
                    // Junk leads are excluded from total
                    $total_leads = total_rows(db_prefix() . 'leads', ($where == '' ? 'junk=0' : $where .= ' AND junk =0'));
                    if ($where == '') {
                        $where .= 'status=1';
                        } else {
                        $where .= ' AND status =1';
                        }
                    $total_leads_converted = total_rows(db_prefix() . 'leads', $where);
                    $percent_total_leads_converted = ($total_leads > 0 ? number_format(($total_leads_converted * 100) / $total_leads, 2) : 0);
                    ?>
                    <div class="tw-text-neutral-800 mtop5 tw-flex tw-justify-between tw-items-start tw-flex-col w-65">
                        <div class="tw-font-medium tw-inline-flex tw-flex-col text-neutral-600 tw-items-center tw-truncate tw-p-1 tw-rounded-md tw-mb-2"
                            style="background: #1bcfb4">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                                stroke="white" class="tw-w-6 tw-h-6 tw-text-neutral-600">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M2.25 18L9 11.25l4.306 4.307a11.95 11.95 0 015.814-5.519l2.74-1.22m0 0l-5.94-2.28m5.94 2.28l-2.28 5.941" />
                            </svg>
                        </div>
                        <div class="tw-font-medium tw-text-xs tw-mb-1">
                            <?php echo _l('leads_converted_to_client'); ?>
                        </div>
                        <div class="tw-font-semibold tw-text-neutral-600 tw-shrink-0">
                            <?php echo e($total_leads_converted); ?> / <?php echo e($total_leads); ?>
                        </div>
                    </div>
                    <div class="circular-progress" data-percent="<?php echo e($total_leads_converted); ?>"
                        data-total="<?php echo e($total_leads); ?>" data-color="#1bcfb4" data-light-color="#A8ECE2">
                        <div class="inner-circle">
                            <?php echo e($total_leads_converted); ?>%
                        </div>
                    </div>
                </div>
            </div>
        <?php } ?>
        <div
            class="tw-p-2 quick-stats-projects col-xs-12 col-md-6 col-sm-6 <?php echo e($initial_column); ?> tw-mb-2 sm:tw-mb-0">
            <div class="top_stats_wrapper tw-flex tw-items-center">
                <?php
                $_where = '';
                $project_status = get_project_status_by_id(2);
                if (staff_cant('view', 'projects')) {
                    $_where = 'id IN (SELECT project_id FROM ' . db_prefix() . 'project_members WHERE staff_id=' . get_staff_user_id() . ')';
                    }
                $total_projects = total_rows(db_prefix() . 'projects', $_where);
                $where = ($_where == '' ? '' : $_where . ' AND ') . 'status = 2';
                $total_projects_in_progress = total_rows(db_prefix() . 'projects', $where);
                $percent_in_progress_projects = ($total_projects > 0 ? number_format(($total_projects_in_progress * 100) / $total_projects, 2) : 0);
                ?>
                <div class="tw-text-neutral-800 mtop5 tw-flex tw-justify-between tw-items-start tw-flex-col w-65">
                    <div class="tw-font-medium tw-inline-flex tw-flex-col text-neutral-600 tw-items-center tw-truncate tw-p-1 tw-rounded-md tw-mb-2"
                        style="background: #4bcbeb">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                            stroke="white" class="tw-w-6 tw-h-6 tw-text-neutral-600">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M10.5 6h9.75M10.5 6a1.5 1.5 0 11-3 0m3 0a1.5 1.5 0 10-3 0M3.75 6H7.5m3 12h9.75m-9.75 0a1.5 1.5 0 01-3 0m3 0a1.5 1.5 0 00-3 0m-3.75 0H7.5m9-6h3.75m-3.75 0a1.5 1.5 0 01-3 0m3 0a1.5 1.5 0 00-3 0m-9.75 0h9.75" />
                        </svg>
                </div>
                <div class="tw-font-medium tw-text-xs tw-mb-1">
                    <?php echo e(_l('projects') . ' ' . $project_status['name']); ?>
                </div>
                <div class="tw-font-semibold tw-text-neutral-600 tw-shrink-0">
                    <?php echo e($total_projects_in_progress); ?> / <?php echo e($total_projects); ?>
                </div>
                </div>
                <div class="circular-progress" data-percent="<?php echo e($total_projects_in_progress); ?>"
                    data-total="<?php echo e($total_projects); ?>" data-color="#4bcbeb" data-light-color="#A4E3F4">
                    <div class="inner-circle">
                        <?php echo e($total_projects_in_progress); ?>%
                    </div>
                </div>
            </div>
        </div>
        <div class="tw-p-2 quick-stats-tasks col-xs-12 col-md-6 col-sm-6 <?php echo e($initial_column); ?>">
            <div class="top_stats_wrapper tw-flex tw-items-center">
                <?php
                $_where = '';
                if (staff_cant('view', 'tasks')) {
                    $_where = db_prefix() . 'tasks.id IN (SELECT taskid FROM ' . db_prefix() . 'task_assigned WHERE staffid = ' . get_staff_user_id() . ')';
                    }
                $total_tasks = total_rows(db_prefix() . 'tasks', $_where);
                $where = ($_where == '' ? '' : $_where . ' AND ') . 'status != ' . Tasks_model::STATUS_COMPLETE;
                $total_not_finished_tasks = total_rows(db_prefix() . 'tasks', $where);
                $percent_not_finished_tasks = ($total_tasks > 0 ? number_format(($total_not_finished_tasks * 100) / $total_tasks, 2) : 0);
                ?>
                <div class="tw-text-neutral-800 mtop5 tw-flex tw-justify-between tw-items-start tw-flex-col w-65">
                    <div class="tw-font-medium tw-inline-flex tw-flex-col text-neutral-600 tw-items-center tw-truncate tw-p-1 tw-rounded-md tw-mb-2"
                        style="background: #FF6F61">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                            stroke="white" class="tw-w-6 tw-h-6 tw-text-neutral-600">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M10.125 2.25h-4.5c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125v-9M10.125 2.25h.375a9 9 0 019 9v.375M10.125 2.25A3.375 3.375 0 0113.5 5.625v1.5c0 .621.504 1.125 1.125 1.125h1.5a3.375 3.375 0 013.375 3.375M9 15l2.25 2.25L15 12" />
                        </svg>
                    </div>
                    <div class="tw-font-medium tw-text-xs tw-mb-1">
                        <?php echo _l('tasks_not_finished'); ?>
                    </div>
                    <div class="tw-font-semibold tw-text-neutral-600 tw-shrink-0">
                        <?php echo e($total_not_finished_tasks); ?> / <?php echo e($total_tasks); ?>
                    </div>
                </div>
                <div class="circular-progress" data-percent="<?php echo e($total_not_finished_tasks); ?>"
                    data-total="<?php echo e($total_tasks); ?>" data-color="#FF6F61" data-light-color="#FF9F93">
                    <div class="inner-circle">
                        <?php echo e($total_not_finished_tasks); ?>%
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="row">
        <div
            class="tw-p-2 quick-stats-invoices col-xs-12 col-md-6 col-sm-6 <?php echo e($initial_column); ?> tw-mb-2 sm:tw-mb-0">
            <div class="top_stats_wrapper tw-flex tw-items-center">
                <div class="tw-text-neutral-800 mtop5 tw-flex tw-justify-between tw-items-start tw-flex-col w-65">
                    <div class="tw-font-medium tw-inline-flex tw-flex-col text-neutral-600 tw-items-center tw-truncate tw-p-1 tw-rounded-md tw-mb-2"
                        style="background: #6B8E23">
                        <svg viewBox="0 0 512 512" width="18" height="18" version="1.1"
                            class="tw-w-6 tw-h-6 tw-text-neutral-600" xmlns="http://www.w3.org/2000/svg"
                            xmlns:xlink="http://www.w3.org/1999/xlink" fill="white">
                            <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                            <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g>
                            <g id="SVGRepo_iconCarrier">
                                <title>Inquiry</title>
                                <g id="Page-1" stroke="none" stroke-width="0" fill="none" fill-rule="evenodd">
                                    <g id="Path" fill="white" transform="translate(64.000000, 85.333333)">
                                        <path
                                            d="M384,1.42108547e-14 L384,298.666667 L277.333333,298.666667 L277.333333,384 L147.2,298.666667 L1.42108547e-14,298.666667 L1.42108547e-14,1.42108547e-14 L384,1.42108547e-14 Z M341.333333,42.6666667 L42.6666667,42.6666667 L42.6666667,256 L159.941531,256 L234.666667,305.002667 L234.666667,256 L341.333333,256 L341.333333,42.6666667 Z M192.935,201.066667 C199.768368,201.066667 205.414144,203.316644 209.8725,207.816667 C214.330856,212.316689 216.56,217.983299 216.56,224.816667 C216.56,231.5667 214.330856,237.191644 209.8725,241.691667 C205.414144,246.191689 199.768368,248.441667 192.935,248.441667 C185.934965,248.441667 180.226689,246.191689 175.81,241.691667 C171.393311,237.191644 169.185,231.441702 169.185,224.441667 C169.185,217.774967 171.434978,212.212522 175.935,207.754167 C180.435023,203.295811 186.101632,201.066667 192.935,201.066667 Z M202.185,65.0666667 C221.185095,65.0666667 235.643284,69.5666217 245.56,78.5666667 C254.310044,86.6500404 258.685,97.1499354 258.685,110.066667 C258.685,118.81671 256.560021,126.295802 252.31,132.504167 C248.591231,137.936485 242.320454,143.767492 233.497515,149.997322 L229.56,152.691667 C221.226667,158.275028 216.101676,162.545819 214.185,165.504167 C212.268324,168.462515 211.31,173.733295 211.31,181.316667 L211.31,186.441667 L174.435,186.441667 L174.435,175.441667 C174.435,164.85828 175.518323,157.483354 177.685,153.316667 C178.935006,150.899988 180.601656,148.754176 182.685,146.879167 L185.011529,144.940391 C185.967309,144.18359 187.103359,143.316246 188.419684,142.338357 L201.829549,132.738531 C207.493614,128.58228 211.34124,125.316679 213.3725,122.941667 C216.080847,119.774984 217.435,116.066688 217.435,111.816667 C217.435,106.483307 215.539186,102.254182 211.7475,99.1291667 C207.955814,96.004151 202.810033,94.4416667 196.31,94.4416667 C185.64328,94.4416667 172.768409,98.7332904 157.685,107.316667 L146.56,79.5666667 C165.060093,69.8999517 183.601574,65.0666667 202.185,65.0666667 Z">
                                        </path>
                                    </g>
                                </g>
                            </g>
                        </svg>
                        
                    </div>
                    <div class="tw-font-medium tw-text-xs tw-mb-1">
                            <?php echo _l('Inquiries'); ?>
                        </div>
                    <div class="tw-font-semibold tw-text-neutral-600 tw-shrink-0"> 23 / 100 </div>
                </div>
                <div class="circular-progress" data-percent="23"
                    data-total="100" data-color="#6B8E23" data-light-color="#A4B97A">
                    <div class="inner-circle">
                        <?php echo e(23); ?>%
                    </div>
                </div>
            </div>
        </div>
        <div class="tw-p-2 quick-stats-leads col-xs-12 col-md-6 col-sm-6 <?php echo e($initial_column); ?> tw-mb-2 sm:tw-mb-0">
            <div class="top_stats_wrapper tw-flex tw-items-center">
                <div class="tw-text-neutral-800 mtop5 tw-flex tw-justify-between tw-items-start tw-flex-col w-65">
                    <div class="tw-font-medium tw-inline-flex tw-flex-col text-neutral-600 tw-items-center tw-truncate tw-p-1 tw-rounded-md tw-mb-2"
                        style="background:  #2E8B57">
                        <svg viewBox="0 0 24 24" class="tw-w-6 tw-h-6 tw-text-neutral-600" fill="none"
                            xmlns="http://www.w3.org/2000/svg">
                            <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                            <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g>
                            <g id="SVGRepo_iconCarrier">
                                <path d="M7 21V16H4V4H20V16H12L7 21Z" stroke="white" stroke-width="1.5"
                                    stroke-linecap="round" stroke-linejoin="round"></path>
                            </g>
                        </svg>
                    </div>
                    <div class="tw-font-medium tw-text-xs tw-mb-1">
                        <?php echo _l('Under Discussion'); ?>
                    </div>
                    <div class="tw-font-semibold tw-text-neutral-600 tw-shrink-0">
                        <?php echo e($total_leads_converted); ?> / <?php echo e($total_leads); ?>
                    </div>
                </div>
                <div class="circular-progress" data-percent="<?php echo e($total_leads_converted); ?>"
                    data-total="<?php echo e($total_leads); ?>" data-color=" #2E8B57" data-light-color="#68B58D">
                    <div class="inner-circle">
                        <?php echo e($total_leads_converted); ?>%
                    </div>
                </div>
            </div>
        </div>
        <div
            class="tw-p-2 quick-stats-projects col-xs-12 col-md-6 col-sm-6 <?php echo e($initial_column); ?> tw-mb-2 sm:tw-mb-0">
            <div class="top_stats_wrapper tw-flex tw-items-center">
                <div class="tw-text-neutral-800 mtop5 tw-flex tw-justify-between tw-items-start tw-flex-col w-65">
                    <div class="tw-font-medium tw-inline-flex tw-flex-col text-neutral-600 tw-items-center tw-truncate tw-p-1 tw-rounded-md tw-mb-2"
                        style="background:  #d2b303">
                        <svg fill="white" class="tw-w-6 tw-h-6 tw-text-neutral-600" viewBox="0 0 36 36"
                            version="1.1" preserveAspectRatio="xMidYMid meet" xmlns="http://www.w3.org/2000/svg"
                            xmlns:xlink="http://www.w3.org/1999/xlink">
                            <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                            <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g>
                            <g id="SVGRepo_iconCarrier">
                                <title>Technical Evaluation</title>
                                <path
                                    d="M31.25,7.4a43.79,43.79,0,0,1-6.62-2.35,45,45,0,0,1-6.08-3.21L18,1.5l-.54.35a45,45,0,0,1-6.08,3.21A43.79,43.79,0,0,1,4.75,7.4L4,7.59v8.34c0,13.39,13.53,18.4,13.66,18.45l.34.12.34-.12c.14,0,13.66-5.05,13.66-18.45V7.59ZM30,15.93c0,11-10,15.61-12,16.43-2-.82-12-5.44-12-16.43V9.14a47.54,47.54,0,0,0,6.18-2.25,48.23,48.23,0,0,0,5.82-3,48.23,48.23,0,0,0,5.82,3A47.54,47.54,0,0,0,30,9.14Z"
                                    class="clr-i-outline clr-i-outline-path-1"></path>
                                <path d="M10.88,16.87a1,1,0,0,0-1.41,1.41l6,6L26.4,13.77A1,1,0,0,0,25,12.33l-9.47,9.19Z"
                                    class="clr-i-outline clr-i-outline-path-2"></path>
                                <rect x="0" y="0" width="36" height="36" fill-opacity="0"></rect>
                            </g>
                        </svg>
                    </div>
                    <div class="tw-font-medium tw-text-xs tw-mb-1">
                        <?php echo e(_l('Technical Evaluation')); ?>
                    </div>
                    <div class="tw-font-semibold tw-text-neutral-600 tw-shrink-0">
                        <?php echo e($total_projects_in_progress); ?> / <?php echo e($total_projects); ?>
                    </div>
                </div>
                <div class="circular-progress" data-percent="<?php echo e($total_leads_converted); ?>"
                    data-total="<?php echo e($total_leads); ?>" data-color="#d2b303" data-light-color="#f1df79">
                    <div class="inner-circle">
                        <?php echo e($total_leads_converted); ?>%
                    </div>
                </div>
            </div>
        </div>
        <div class="tw-p-2 quick-stats-tasks col-xs-12 col-md-6 col-sm-6 <?php echo e($initial_column); ?>">
            <div class="top_stats_wrapper tw-flex tw-items-center">
                <div class="tw-text-neutral-800 mtop5 tw-flex tw-justify-between tw-items-start tw-flex-col w-65">
                    <div class="tw-font-medium tw-inline-flex tw-flex-col text-neutral-600 tw-items-center tw-truncate tw-p-1 tw-rounded-md tw-mb-2"
                        style="background: #D2691E ">
                        <svg fill="white" width="24" height="24" class="tw-w-6 tw-h-6 tw-text-neutral-600"
                            viewBox="0 0 270.92 270.92"
                            style="shape-rendering:geometricPrecision; text-rendering:geometricPrecision; image-rendering:optimizeQuality; fill-rule:evenodd; clip-rule:evenodd"
                            version="1.1" xml:space="preserve" xmlns="http://www.w3.org/2000/svg"
                            xmlns:xlink="http://www.w3.org/1999/xlink">
                            <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                            <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g>
                            <g id="SVGRepo_iconCarrier">
                                <defs>
                                    <style type="text/css">
                                        .fil0 {
                                            fill: white;
                                            fill-rule: nonzero
                                        }
                                    </style>
                                </defs>
                                <g id="Layer_x0020_1">
                                    <path class="fil0"
                                        d="M202.48 214.83c0,8.75 -7.11,15.85 -15.85,15.85l-102.33 0c-8.75,0 -15.85,-7.1 -15.85,-15.85l0 -158.75c0,-8.74 7.1,-15.85 15.85,-15.85l102.33 0c8.74,0 15.85,7.11 15.85,15.85l0 158.75zm-22.2 -104.84l-36.59 0c-1.95,0 -3.53,1.58 -3.53,3.53 0,1.95 1.58,3.52 3.53,3.52l36.59 0c1.94,0 3.53,-1.57 3.53,-3.52 0,-1.95 -1.59,-3.53 -3.53,-3.53zm0 -23.43l-36.59 0c-1.95,0 -3.53,1.57 -3.53,3.52 0,1.95 1.58,3.52 3.53,3.52l36.59 0c1.94,0 3.53,-1.57 3.53,-3.52 0,-1.95 -1.59,-3.52 -3.53,-3.52zm0 -23.18l-36.59 0c-1.95,0 -3.53,1.58 -3.53,3.53 0,1.93 1.58,3.51 3.53,3.51l36.59 0c1.94,0 3.53,-1.58 3.53,-3.51 0,-1.95 -1.59,-3.53 -3.53,-3.53zm-44.82 137.11l-44.81 0c-1.95,0 -3.53,1.58 -3.53,3.53 0,1.95 1.58,3.53 3.53,3.53l44.81 0c1.95,0 3.53,-1.58 3.53,-3.53 0,-1.95 -1.58,-3.53 -3.53,-3.53zm44.82 -21.37l-89.63 0c-1.95,0 -3.53,1.57 -3.53,3.52 0,1.95 1.58,3.52 3.53,3.52l89.63 0c1.94,0 3.53,-1.57 3.53,-3.52 0,-1.95 -1.59,-3.52 -3.53,-3.52zm0 -22.28l-89.63 0c-1.95,0 -3.53,1.58 -3.53,3.53 0,1.95 1.58,3.52 3.53,3.52l89.63 0c1.94,0 3.53,-1.57 3.53,-3.52 0,-1.95 -1.59,-3.53 -3.53,-3.53zm0 -22.93l-89.63 0c-1.95,0 -3.53,1.58 -3.53,3.54 0,1.94 1.58,3.53 3.53,3.53l89.63 0c1.94,0 3.53,-1.59 3.53,-3.53 0,-1.96 -1.59,-3.54 -3.53,-3.54zm-86.11 -63.49l28.33 0 0 39.57 -28.33 0 0 -39.57zm-3.52 46.62l35.38 0c1.95,0 3.52,-1.57 3.52,-3.52l0 -46.61c0,-1.95 -1.57,-3.53 -3.52,-3.53l-35.38 0c-1.95,0 -3.53,1.58 -3.53,3.53l0 46.61c0,1.95 1.58,3.52 3.53,3.52zm95.98 -83.86l-102.33 0c-12.64,0 -22.91,10.26 -22.91,22.9l0 158.75c0,12.64 10.27,22.91 22.91,22.91l102.33 0c12.61,0 22.9,-10.27 22.9,-22.91l0 -158.75c0,-12.64 -10.29,-22.9 -22.9,-22.9z">
                                    </path>
                                </g>
                            </g>
                        </svg>
                    </div>
                    <div class="tw-font-medium tw-text-xs tw-mb-1">
                        <?php echo _l('Proposal Submitted'); ?>
                    </div>
                    <div class="tw-font-semibold tw-text-neutral-600 tw-shrink-0">
                        <?php echo e($total_not_finished_tasks); ?> / <?php echo e($total_tasks); ?>
                    </div>
                </div>
                <div class="circular-progress" data-percent="<?php echo e($total_leads_converted); ?>"
                    data-total="<?php echo e($total_leads); ?>" data-color="#D2691E " data-light-color="#E4A370">
                    <div class="inner-circle">
                        <?php echo e($total_leads_converted); ?>%
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="row">
        <div
            class="tw-p-2 quick-stats-invoices col-xs-12 col-md-6 col-sm-6 <?php echo e($initial_column); ?> tw-mb-2 sm:tw-mb-0">
            <div class="top_stats_wrapper tw-flex tw-items-center">
                <div class="tw-text-neutral-800 mtop5 tw-flex tw-justify-between tw-items-start tw-flex-col w-65">
                    <div class="tw-font-medium tw-inline-flex tw-flex-col text-neutral-600 tw-items-center tw-truncate tw-p-1 tw-rounded-md tw-mb-2"
                        style="background: #c56666">
                        <svg fill="white" version="1.1" id="Layer_1" class="tw-w-6 tw-h-6 tw-text-neutral-600"
                            xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink"
                            viewBox="0 0 270 270" xml:space="preserve">
                            <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                            <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g>
                            <g id="SVGRepo_iconCarrier">
                                <g>
                                    <g>
                                        <g>
                                            <path
                                                d="M216.544,9.994H42.921c-25.535,0-45.436,22.21-42.662,47.579l12.258,112.159c2.385,21.808,20.726,38.253,42.662,38.253 c7.486,0,65.908,0,76.517,0l35.642,36.216c9.988,10.153,27.357,4.854,29.913-9.212l4.91-27.004 c25.999,0,42.539-17.686,44.788-38.253l12.258-112.159C261.981,32.189,242.064,9.994,216.544,9.994z M244.294,55.943 l-12.257,112.159c-1.552,14.186-13.481,24.883-27.751,24.883h-8.385c-3.625,0-6.73,2.592-7.379,6.158l-6.03,33.163 c-0.384,2.108-2.963,2.9-4.464,1.374l-25.831-26.248c7.594-3.084,5.391-14.448-2.818-14.448c-10.983,0-84.789,0-94.2,0 c-14.269,0-26.199-10.697-27.75-24.883L15.171,55.943c-1.806-16.511,11.149-30.949,27.75-30.949h173.623 C233.153,24.994,246.099,39.44,244.294,55.943z">
                                            </path>
                                            <circle cx="84.136" cy="113.734" r="12.193"></circle>
                                            <circle cx="129.732" cy="113.734" r="12.193"></circle>
                                            <circle cx="175.328" cy="113.734" r="12.193"></circle>
                                        </g>
                                    </g>
                                </g>
                            </g>
                        </svg>
                    </div>
                        <div class="tw-font-medium tw-text-xs tw-mb-1">
                            <?php echo _l('Negotiation'); ?>
                        </div>
                    <div class="tw-font-semibold tw-text-neutral-600 tw-shrink-0"> 23 / 100 </div>
                </div>
                <div class="circular-progress" data-percent="<?php echo e($total_leads_converted); ?>"
                    data-total="<?php echo e($total_leads); ?>" data-color="#c56666" data-light-color="#F2A1A1">
                    <div class="inner-circle">
                        <?php echo e($total_leads_converted); ?>%
                    </div>
                </div>
            </div>
        </div>
        <div class="tw-p-2 quick-stats-leads col-xs-12 col-md-6 col-sm-6 <?php echo e($initial_column); ?> tw-mb-2 sm:tw-mb-0">
            <div class="top_stats_wrapper tw-flex tw-items-center">
                <div class="tw-text-neutral-800 mtop5 tw-flex tw-justify-between tw-items-start tw-flex-col w-65">
                    <div class="tw-font-medium tw-inline-flex tw-flex-col text-neutral-600 tw-items-center tw-truncate tw-p-1 tw-rounded-md tw-mb-2"
                        style="background: #856167 ">
                        <svg viewBox="0 0 1024 1024" class="tw-w-6 tw-h-6 tw-text-neutral-600" version="1.1"
                            xmlns="http://www.w3.org/2000/svg" fill="white">
                            <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                            <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g>
                            <g id="SVGRepo_iconCarrier">
                                <path d="M182.99 146.2h585.14v402.28h73.15V73.06H109.85v877.71h402.16v-73.14H182.99z"
                                    fill="white"></path>
                                <path
                                    d="M256.13 219.34h438.86v73.14H256.13zM256.13 365.63h365.71v73.14H256.13zM256.13 511.91h219.43v73.14H256.13zM731.56 585.06c-100.99 0-182.86 81.87-182.86 182.86s81.87 182.86 182.86 182.86c100.99 0 182.86-81.87 182.86-182.86s-81.87-182.86-182.86-182.86z m0 292.57c-60.5 0-109.71-49.22-109.71-109.71 0-60.5 49.22-109.71 109.71-109.71 60.5 0 109.71 49.22 109.71 109.71 0 60.49-49.22 109.71-109.71 109.71z"
                                    fill="white"></path>
                                <path
                                    d="M754.16 744.17l-22.6-45.74-22.61 45.74-50.54 7.34 36.58 35.61-8.64 50.28 45.21-23.74 45.2 23.74-8.63-50.28 36.57-35.61z"
                                    fill="white"></path>
                            </g>
                        </svg>
                    </div>
                    <div class="tw-font-medium tw-text-xs tw-mb-1">
                        <?php echo _l('Contract Awarded'); ?>
                    </div>
                    <div class="tw-font-semibold tw-text-neutral-600 tw-shrink-0">
                        <?php echo e($total_leads_converted); ?> / <?php echo e($total_leads); ?>
                    </div>
                </div>
                <div class="circular-progress" data-percent="<?php echo e($total_leads_converted); ?>"
                    data-total="<?php echo e($total_leads); ?>" data-color="#856167" data-light-color="#baa3a6">
                    <div class="inner-circle">
                        <?php echo e($total_leads_converted); ?>%
                    </div>
                </div>
            </div>
        </div>
        <div
            class="tw-p-2 quick-stats-projects col-xs-12 col-md-6 col-sm-6 <?php echo e($initial_column); ?> tw-mb-2 sm:tw-mb-0">
            <div class="top_stats_wrapper tw-flex tw-items-center">
                <div class="tw-text-neutral-800 mtop5 tw-flex tw-justify-between tw-items-start tw-flex-col w-65">
                    <div class="tw-font-medium tw-inline-flex tw-flex-col text-neutral-600 tw-items-center tw-truncate tw-p-1 tw-rounded-md tw-mb-2"
                        style="background: #6060a7 ">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                            stroke="white" class="tw-w-6 tw-h-6 tw-text-neutral-600">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M2.25 18L9 11.25l4.306 4.307a11.95 11.95 0 015.814-5.519l2.74-1.22m0 0l-5.94-2.28m5.94 2.28l-2.28 5.941" />
                        </svg>
                    </div>
                    <div class="tw-font-medium tw-text-xs tw-mb-1">
                        <?php echo e(_l('Production in Progress')); ?>
                    </div>
                    <div class="tw-font-semibold tw-text-neutral-600 tw-shrink-0">
                        <?php echo e($total_projects_in_progress); ?> / <?php echo e($total_projects); ?>
                    </div>
                </div>
                <div class="circular-progress" data-percent="<?php echo e($total_leads_converted); ?>"
                    data-total="<?php echo e($total_leads); ?>" data-color="#6060a7 " data-light-color="#a9a9e2">
                    <div class="inner-circle">
                        <?php echo e($total_leads_converted); ?>%
                    </div>
                </div>
            </div>
        </div>
        <div class="tw-p-2 quick-stats-tasks col-xs-12 col-md-6 col-sm-6 <?php echo e($initial_column); ?>">
            <div class="top_stats_wrapper tw-flex tw-items-center">
                <div class="tw-text-neutral-800 mtop5 tw-flex tw-justify-between tw-items-start tw-flex-col w-65">
                    <div class="tw-font-medium tw-inline-flex tw-flex-col text-neutral-600 tw-items-center tw-truncate tw-p-1 tw-rounded-md tw-mb-2"
                        style="background: #6f7e92">
                        <svg viewBox="0 0 20 20" class="tw-w-6 tw-h-6 tw-text-neutral-600"
                            xmlns="http://www.w3.org/2000/svg" fill="none">
                            <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                            <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g>
                            <g id="SVGRepo_iconCarrier">
                                <path fill="white" fill-rule="evenodd"
                                    d="M3 10a7 7 0 019.307-6.611 1 1 0 00.658-1.889 9 9 0 105.98 7.501 1 1 0 00-1.988.22A7 7 0 113 10zm14.75-5.338a1 1 0 00-1.5-1.324l-6.435 7.28-3.183-2.593a1 1 0 00-1.264 1.55l3.929 3.2a1 1 0 001.38-.113l7.072-8z">
                                </path>
                            </g>
                        </svg>
                    </div>
                    <div class="tw-font-medium tw-text-xs tw-mb-1">
                        <?php echo _l('Product Delivered'); ?>
                    </div>
                    <div class="tw-font-semibold tw-text-neutral-600 tw-shrink-0">
                        <?php echo e($total_not_finished_tasks); ?> / <?php echo e($total_tasks); ?>
                    </div>
                </div>
                <div class="circular-progress" data-percent="<?php echo e($total_leads_converted); ?>"
                    data-total="<?php echo e($total_leads); ?>" data-color="#6f7e92" data-light-color="#c9d4e1">
                    <div class="inner-circle">
                        <?php echo e($total_leads_converted); ?>%
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="row">
        <div
            class="tw-p-2 quick-stats-invoices col-xs-12 col-md-6 col-sm-6 <?php echo e($initial_column); ?> tw-mb-2 sm:tw-mb-0">
            <div class="top_stats_wrapper tw-flex tw-items-center">
                <div class="tw-text-neutral-800 mtop5 tw-flex tw-justify-between tw-items-start tw-flex-col w-65">
                    <div class="tw-font-medium tw-inline-flex tw-flex-col text-neutral-600 tw-items-center tw-truncate tw-p-1 tw-rounded-md tw-mb-2"
                        style="background:  #408a40">
                        <svg viewBox="-0.5 0 25 25" fill="none" class="tw-w-6 tw-h-6 tw-text-neutral-600"
                            xmlns="http://www.w3.org/2000/svg">
                            <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                            <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g>
                            <g id="SVGRepo_iconCarrier">
                                <path
                                    d="M12.7003 17.1099V18.22C12.7003 18.308 12.6829 18.395 12.6492 18.4763C12.6156 18.5576 12.5662 18.6316 12.504 18.6938C12.4418 18.7561 12.3679 18.8052 12.2867 18.8389C12.2054 18.8725 12.1182 18.8899 12.0302 18.8899C11.9423 18.8899 11.8551 18.8725 11.7738 18.8389C11.6925 18.8052 11.6187 18.7561 11.5565 18.6938C11.4943 18.6316 11.4449 18.5576 11.4113 18.4763C11.3776 18.395 11.3602 18.308 11.3602 18.22V17.0801C10.9165 17.0072 10.4917 16.8468 10.1106 16.6082C9.72943 16.3695 9.39958 16.0573 9.14023 15.6899C9.04577 15.57 8.99311 15.4226 8.99023 15.27C8.99148 15.1842 9.00997 15.0995 9.04459 15.021C9.0792 14.9425 9.12927 14.8718 9.19177 14.813C9.25428 14.7542 9.32794 14.7087 9.40842 14.679C9.4889 14.6492 9.57455 14.6359 9.66025 14.6399C9.74504 14.6401 9.82883 14.6582 9.90631 14.6926C9.98379 14.7271 10.0532 14.7773 10.1102 14.8401C10.4326 15.2576 10.8657 15.5763 11.3602 15.76V13.21C10.0302 12.69 9.36023 11.9099 9.36023 10.8999C9.38027 10.3592 9.5928 9.84343 9.9595 9.44556C10.3262 9.04769 10.8229 8.79397 11.3602 8.72998V7.62988C11.3602 7.5419 11.3776 7.45482 11.4113 7.37354C11.4449 7.29225 11.4943 7.21847 11.5565 7.15625C11.6187 7.09403 11.6925 7.04466 11.7738 7.01099C11.8551 6.97732 11.9423 6.95996 12.0302 6.95996C12.1182 6.95996 12.2054 6.97732 12.2867 7.01099C12.3679 7.04466 12.4418 7.09403 12.504 7.15625C12.5662 7.21847 12.6156 7.29225 12.6492 7.37354C12.6829 7.45482 12.7003 7.5419 12.7003 7.62988V8.71997C13.0724 8.77828 13.4289 8.91103 13.7485 9.11035C14.0681 9.30967 14.3442 9.57137 14.5602 9.87988C14.6555 9.99235 14.7117 10.1329 14.7202 10.28C14.7229 10.3662 14.7084 10.4519 14.6776 10.5325C14.6467 10.613 14.6002 10.6867 14.5406 10.749C14.481 10.8114 14.4096 10.8613 14.3306 10.8958C14.2516 10.9303 14.1665 10.9487 14.0802 10.95C13.99 10.9475 13.9013 10.9257 13.8202 10.886C13.7391 10.8463 13.6675 10.7897 13.6102 10.72C13.3718 10.4221 13.0575 10.1942 12.7003 10.0601V12.3101L12.9503 12.4099C14.2203 12.9099 15.0103 13.63 15.0103 14.77C14.9954 15.3808 14.7481 15.9629 14.3189 16.3977C13.8897 16.8325 13.3108 17.0871 12.7003 17.1099ZM11.3602 11.73V10.0999C11.1988 10.1584 11.0599 10.2662 10.963 10.408C10.8662 10.5497 10.8162 10.7183 10.8203 10.8899C10.8173 11.0676 10.8669 11.2424 10.963 11.3918C11.0591 11.5413 11.1973 11.6589 11.3602 11.73ZM13.5502 14.8C13.5502 14.32 13.2203 14.03 12.7003 13.8V15.8C12.9387 15.7639 13.1561 15.6427 13.3123 15.459C13.4685 15.2752 13.553 15.0412 13.5502 14.8Z"
                                    fill="white"></path>
                                <path
                                    d="M18 3.96997H6C4.93913 3.96997 3.92172 4.39146 3.17157 5.1416C2.42142 5.89175 2 6.9091 2 7.96997V17.97C2 19.0308 2.42142 20.0482 3.17157 20.7983C3.92172 21.5485 4.93913 21.97 6 21.97H18C19.0609 21.97 20.0783 21.5485 20.8284 20.7983C21.5786 20.0482 22 19.0308 22 17.97V7.96997C22 6.9091 21.5786 5.89175 20.8284 5.1416C20.0783 4.39146 19.0609 3.96997 18 3.96997Z"
                                    stroke="white" stroke-width="1.5" stroke-linecap="round"
                                    stroke-linejoin="round"></path>
                            </g>
                        </svg>
                    </div>
                        <div class="tw-font-medium tw-text-xs tw-mb-1">
                            <?php echo _l('Payment Received'); ?>
                        </div>
                    <div class="tw-font-semibold tw-text-neutral-600 tw-shrink-0"> 23 / 100 </div>
                </div>
                <div class="circular-progress" data-percent="<?php echo e($total_leads_converted); ?>"
                    data-total="<?php echo e($total_leads); ?>" data-color=" #408a40" data-light-color="#7fcd7f">
                    <div class="inner-circle">
                        <?php echo e($total_leads_converted); ?>%
                    </div>
                </div>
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
                    ${ color } ${ percent }%, 
                    ${ lightColor } ${ percent }%
                )`;

                bar.style.background = gradient;

                bar.querySelector( ".inner-circle" ).textContent = `${ Math.round( percent ) }%`;
            } );
        } );

    </script>
</div>