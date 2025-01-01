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
                    <?php echo _l('Exorbitant Costing vs Market'); ?>
                </h4>
                <div class="tab-content tw-mt-5 tw-bg-white tw-p-4 tw-rounded-md" style="overflow-x: scroll">
                    <table class="table dt-table">
                        <thead>
                            <tr>
                                <th><?php echo _l('#'); ?></th>
                                <th><?php echo _l('Customer'); ?></th>
                                <th><?php echo _l('Product'); ?></th>
                                <th><?php echo _l('Sector'); ?></th>
                                <th><?php echo _l('HMC Cost'); ?></th>
                                <th><?php echo _l('Market Price'); ?></th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php foreach ($challenges_1 as $key=> $ch) { ?>
                            <tr>
                                    <td>
                                         <?php echo e($key+1); ?>
                                    </td>
                                    <td> 
                                        <span>
                                            <?php echo e($ch['customer_name']); ?>
                                        </span>
                                    </td>
                                    <td> 
                                        <span>
                                            <?php echo e($ch['product_name']); ?>
                                        </span>
                                    </td>
                                    <td> 
                                        <span>
                                            <?php echo e($ch['sector_name']); ?>
                                        </span>
                                    </td>
                                    <td> 
                                        <span>
                                            <?php echo e($ch['hmc_cost'] ? $ch['hmc_cost'] : '-'); ?>
                                        </span>
                                    </td> 
                                    <td> 
                                        <span>
                                            <?php echo e($ch['market_price'] ? $ch['market_price'] : '-'); ?>
                                        </span>
                                    </td> 
                            </tr>
                        <?php } ?>    
                            <!-- <tr>
                                <td>1</td>
                                <td>SPD/ MWO</td>
                                <td>Piling/ Casing</td>
                                <td>Defense <br> Sector MW</td>
                                <td>4.55</td>
                                <td>2.4</td>
                            </tr> -->
                        </tbody>
                    </table>
                </div>
            </div>
            <br>
            <br>
            <div style="text-align:center" class="">
                <h4
                    class="tw-mt-0 tw-font-semibold tw-text-lg tw-text-neutral-700 tw-ml-2.5 tw-inline-flex tw-items-center">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                        stroke="currentColor" class="tw-w-5 tw-h-5 tw-mr-1.5 tw-ml-1">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25M9 16.5v.75m3-3v3M15 12v5.25m-4.5-15H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z" />
                    </svg>
                    <?php echo _l('Delayed Response			'); ?>
                </h4>
                <div class="tab-content tw-mt-5 tw-bg-white tw-p-4 tw-rounded-md" style="overflow-x: scroll">
                    <table class="table dt-table">
                        <thead>
                            <tr>
                                <th><?php echo _l('#'); ?></th>
                                <th><?php echo _l('Customer'); ?></th>
                                <th><?php echo _l('Product'); ?></th>
                                <th><?php echo _l('Sector'); ?></th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php foreach ($challenges_2 as $key=> $ch) { ?>
                            <tr>
                                    <td>
                                         <?php echo e($key+1); ?>
                                    </td>
                                    <td> 
                                        <span>
                                            <?php echo e($ch['customer_name']); ?>
                                        </span>
                                    </td>
                                    <td> 
                                        <span>
                                            <?php echo e($ch['product_name']); ?>
                                        </span>
                                    </td>
                                    <td> 
                                        <span>
                                            <?php echo e($ch['sector_name']); ?>
                                        </span>
                                    </td>
                            </tr>
                        <?php } ?>    
                            <!-- <tr>
                                <td>1</td>
                                <td>POF, JBH</td>
                                <td>C.I. Bottle for Acetone Material Cast Iron</td>
                                <td>Defense <br> Sector MW</td>
                            </tr> -->
                        </tbody>
                    </table>
                </div>
            </div>
            <br>
            <br>
            <div style="text-align:center" class="">
                <h4
                    class="tw-mt-0 tw-font-semibold tw-text-lg tw-text-neutral-700 tw-ml-2.5 tw-inline-flex tw-items-center">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                        stroke="currentColor" class="tw-w-5 tw-h-5 tw-mr-1.5 tw-ml-1">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25M9 16.5v.75m3-3v3M15 12v5.25m-4.5-15H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z" />
                    </svg>
                    <?php echo _l('Design Incapability/ Lack of Support					'); ?>
                </h4>
                <div class="tab-content tw-mt-5 tw-bg-white tw-p-4 tw-rounded-md" style="overflow-x: scroll">
                    <table class="table dt-table">
                        <thead>
                            <tr>
                                <th><?php echo _l('#'); ?></th>
                                <th><?php echo _l('Customer'); ?></th>
                                <th><?php echo _l('Product'); ?></th>
                                <th><?php echo _l('Sector'); ?></th>
                                <th><?php echo _l('Reason'); ?></th>
                                <th><?php echo _l('Outcome'); ?></th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php foreach ($challenges_3 as $key=> $ch) { ?>
                            <tr>
                                    <td>
                                         <?php echo e($key+1); ?>
                                    </td>
                                    <td> 
                                        <span>
                                            <?php echo e($ch['customer_name']); ?>
                                        </span>
                                    </td>
                                    <td> 
                                        <span>
                                            <?php echo e($ch['product_name']); ?>
                                        </span>
                                    </td>
                                    <td> 
                                        <span>
                                            <?php echo e($ch['sector_name']); ?>
                                        </span>
                                    </td>
                                    <td> 
                                        <span>
                                                <?php
                                                        if($ch['reason']){
                                                        $decodedString = html_entity_decode($ch['reason']);
                                                        $plainText = strip_tags($decodedString);
                                                        $formattedText = wordwrap($plainText, 120, "\n", true);
                                                            echo e($formattedText );
                                                        }
                                                        else{
                                                            echo e('-');
                                                        }
                                                ?>
                                        </span>
                                    </td> 
                                    <td> 
                                        <span>
                                            <?php
                                                        if($ch['outcome']){
                                                        $decodedString = html_entity_decode($ch['outcome']);
                                                        $plainText = strip_tags($decodedString);
                                                        $formattedText = wordwrap($plainText, 120, "\n", true);
                                                            echo e($formattedText );
                                                        }
                                                        else{
                                                            echo e('-');
                                                        }
                                            ?>
                                        </span>
                                    </td> 
                            </tr>
                        <?php } ?>    
                            <!-- <tr>
                                <td>1</td>
                                <td>OGDCL</td>
                                <td>HP Mud Circulation System</td>
                                <td>Gen Engg <br> Sector MW</td>
                                <td>Design Capabilities not available in house</td>
                                <td>Potential Business Loss</td>
                            </tr> -->
                        </tbody>
                    </table>
                </div>
            </div>
            <br>
            <br>
            
        </div>
    </div>
</div>
</div>
<?php init_tail(); ?>
</body>

</html>