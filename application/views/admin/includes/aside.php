<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<aside id="menu" class="sidebar sidebar" style="max-height: max-content;">
    <div class="sm:tw-mt-0 -tw-mx-2 tw-overflow-hidden" style="margin-top: 0.6rem;">
            <div id="logo" class="tw-py-2 tw-px-2 tw-h-[63px] tw-flex tw-items-center">
                <?php echo get_company_logo(get_admin_uri() . '/', '!tw-mt-0') ?>
        </div>
    </div>
    <ul class="nav metis-menu" id="side-menu" style="margin-top: 1rem">
        <?php
         hooks()->do_action('before_render_aside_menu');
         ?>
        <?php foreach ($sidebar_menu as $key => $item) {
             if ((isset($item['collapse']) && $item['collapse']) && count($item['children']) === 0) {
                 continue;
             } ?>
        <li class="menu-item menu-item-<?php echo e($item['slug']); ?>"
            <?php echo _attributes_to_string(isset($item['li_attributes']) ? $item['li_attributes'] : []); ?>>
            <a href="<?php echo count($item['children']) > 0 ? '#' : $item['href']; ?>" aria-expanded="false"
                <?php echo _attributes_to_string(isset($item['href_attributes']) ? $item['href_attributes'] : []); ?>>
                <i class="<?php echo e($item['icon']); ?> menu-icon"></i>
                <span class="menu-text">
                    <?php echo e(_l($item['name'], '', false)); ?>
                </span>
                <?php if (count($item['children']) > 0) { ?>
                <span class="fa arrow pleft5"></span>
                <?php } ?>
                <?php if (isset($item['badge'], $item['badge']['value']) && !empty($item['badge'])) {?>
                <span
                    class="badge pull-right
               <?=isset($item['badge']['type']) && $item['badge']['type'] != '' ? "bg-{$item['badge']['type']}" : 'bg-info' ?>" <?=(isset($item['badge']['type']) && $item['badge']['type'] == '') ||
                        isset($item['badge']['color']) ? "style='background-color: {$item['badge']['color']}'" : '' ?>>
                    <?= e($item['badge']['value']) ?>
                </span>
                <?php } ?>
            </a>
            <?php if (count($item['children']) > 0) { ?>
            <ul class="nav nav-second-level collapse" aria-expanded="false">
                <?php foreach ($item['children'] as $submenu) { ?>
                <li class="sub-menu-item sub-menu-item-<?php echo e($submenu['slug']); ?>"
                    <?php echo _attributes_to_string(isset($submenu['li_attributes']) ? $submenu['li_attributes'] : []); ?>>
                    <a href="<?php echo e($submenu['href']); ?>"
                        <?php echo _attributes_to_string(isset($submenu['href_attributes']) ? $submenu['href_attributes'] : []); ?>>
                        <?php if (!empty($submenu['icon'])) { ?>
                        <i class="<?php echo e($submenu['icon']); ?> menu-icon"></i>
                        <?php } ?>
                        <span class="sub-menu-text">
                            <?php echo _l($submenu['name'], '', false); ?>
                        </span>
                    </a>
                    <?php if (isset($submenu['badge'], $submenu['badge']['value']) && !empty($submenu['badge'])) {?>
                    <span
                        class="badge pull-right
               <?=isset($submenu['badge']['type']) && $submenu['badge']['type'] != '' ? "bg-{$submenu['badge']['type']}" : 'bg-info' ?>" <?=(isset($submenu['badge']['type']) && $submenu['badge']['type'] == '') ||
                isset($submenu['badge']['color']) ? "style='background-color: {$submenu['badge']['color']}'" : '' ?>>
                        <?= e($submenu['badge']['value']) ?>
                    </span>
                    <?php } ?>
                </li>
                <?php } ?>
            </ul>
            <?php } ?>
        </li>
        <?php hooks()->do_action('after_render_single_aside_menu', $item); ?>
        <?php
         } ?>
        <?php if ($this->app->show_setup_menu() == true && (is_staff_member() || is_admin())) { ?>
        <li<?php if (get_option('show_setup_menu_item_only_on_hover') == 1) {
             echo ' style="display:none;"';
         } ?> id="setup-menu-item">
            <a href="#" class="open-customizer"><i class="fa fa-cog menu-icon"></i>
                <span class="menu-text">
                    <?php echo _l('setting_bar_heading'); ?>
                    <?php
                if ($modulesNeedsUpgrade = $this->app_modules->number_of_modules_that_require_database_upgrade()) {
                    echo '<span class="badge menu-badge !tw-bg-warning-600">' . $modulesNeedsUpgrade . '</span>';
                }
            ?>
                </span>
            </a>
            <?php } ?>
            </li>
            <?php hooks()->do_action('after_render_aside_menu'); ?>
            <?php $this->load->view('admin/projects/pinned'); ?>
    </ul>

    <style>
        .sidebar{
            overflow: hidden !important;
        }

        .sidebar .nav>li>a:focus,
        .sidebar .nav>li>a:hover{
            background: none !important;
        }

        .sidebar li>a{
            background: rgb(30 41 59 / var(--tw-text-opacity)) !important;
        }

        .sidebar li.active>a,
        .sidebar li.active>a:focus,
        .sidebar li.active>a:hover,
        .sidebar li .nav-second-level li.active a {
            color: rgb(30 41 59 / var(--tw-text-opacity)) !important;
            background: #f1f5f9 !important;
            border-radius: 20px 0px 0px 20px !important;
        }

        .sidebar li .nav-second-level li.active a {
            width: 84% !important;
        }

        .sidebar li.menu-item.active::after {
            z-index: 14;
            content: " ";
            display: block;
            position: absolute;
            right: -2.4rem;
            top: 1.1rem;
            transform: translateY(-50%);
            font-size: 12px;
            width: 3.8rem;
            height: 5.9rem;
            background: radial-gradient(circle 30px at top left, #0000 98%, #f1f5f9) top left, radial-gradient(circle 30px at bottom left, #0000 98%, #f1f5f9) bottom left;
            background-size: 51% 51%;
            background-repeat: no-repeat;
        }

        .sidebar li.sub-menu-item.active::after {
            z-index: 14;
            content: " ";
            display: block;
            position: absolute;
            right: -2.4rem;
            top: 1.45rem;
            transform: translateY(-50%);
            font-size: 12px;
            width: 3.8rem;
            height: 5.6rem;
            background: radial-gradient(circle 30px at top left, #0000 98%, #f1f5f9) top left, radial-gradient(circle 30px at bottom left, #0000 98%, #f1f5f9) bottom left;
            background-size: 51% 51%;
            background-repeat: no-repeat;
        }

        .sidebar li.sub-menu-item.sub-menu-item-lost-order-analysis-feasible-reports.active::after,
        .sidebar li.sub-menu-item.sub-menu-item-lost-enquiry-analysis-not-feasible-reports.active::after {
            z-index: 14;
            content: " ";
            display: block;
            position: absolute;
            right: -2.4rem;
            top: 2.1rem;
            transform: translateY(-50%);
            font-size: 12px;
            width: 3.8rem;
            height: 6.8rem;
            background: radial-gradient(circle 30px at top left, #0000 98%, #f1f5f9) top left, radial-gradient(circle 30px at bottom left, #0000 98%, #f1f5f9) bottom left;
            background-size: 51% 51%;
            background-repeat: no-repeat;
        }

        .sidebar .arrow {
            position: relative;
            z-index: 15 !important;
        }
            
    </style>



</aside>