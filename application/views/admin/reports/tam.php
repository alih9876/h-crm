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
                    <?php echo _l('Total Available Market (TAM) Report'); ?>
                </h4>
                <div class="tab-content tw-mt-5 tw-bg-white tw-p-4 tw-rounded-md" style="overflow-x: scroll">
                    <table class="table dt-table">
                        <thead>
                            <tr>
                                <th><?php echo _l('#'); ?></th>
                                <th><?php echo _l('Customer Name'); ?></th>
                                <th><?php echo _l('Description of Items'); ?></th>
                                <th><?php echo _l('TAM Mn (PKR)'); ?></th>
                                <th><?php echo _l('Materialization of Orders (%) (Chances to be pop in market)'); ?>
                                </th>
                                <th><?php echo _l('Success (%) (chances HMC may win)'); ?></th>
                                <th><?php echo _l('HMC Share (Mn) (PKR) (if wins, how much)'); ?></th>
                                <th><?php echo _l('Backup (Mn) (PKR)'); ?></th>
                                <th><?php echo _l('Lost (Mn) (PKR)'); ?></th>
                                <th><?php echo _l('Remarks'); ?></th>
                            </tr>
                        </thead>
                        <!-- Group 1-->
                        <!-- <thead>
                            <tr>
                                <th><?php echo _l('A'); ?></th>
                                <th><?php echo _l('Sugar'); ?></th>
                                <th></th>
                                <th></th>
                                <th></th>
                                <th></th>
                                <th></th>
                                <th></th>
                                <th></th>
                                <th></th>
                            </tr>
                        </thead> -->
                        <tbody>
                        <!-- <?php foreach ($tams as $key=> $tam) { ?>
                            <tr>
                                <td>
                                    <?php echo e($key+1); ?>
                                </td>
                                <td>      
                                    <span>
                                        <?php echo e($tam['customer_name']); ?>
                                    </span>
                                </td>
                                <td>
                                    <span>
                                        <?php echo e($tam['item_description']); ?>
                                    </span>
                                </td>
                                <td>
                                    <span>
                                        <?php echo e($tam['tam'].' Mn'); ?>
                                    </span>
                                </td>
                                <td>
                                    <span>
                                    <?php echo e($tam['chances_of_orders'].' %'); ?>
                                    </span>
                                </td>
                                <td>
                                    <span>
                                        <?php echo e($tam['success_chances_hmc'].' %'); ?>
                                    </span>
                                </td>
                                <td>
                                    <span>
                                        <?php echo e($tam['hmc_share'] ? $tam['hmc_share'].' Mn' : ''); ?>
                                    </span>
                                </td>
                                <td>
                                    <span>
                                        <?php echo e($tam['backup'] ? $tam['backup'].' Mn' : ''); ?>
                                    </span>
                                </td>
                                <td>
                                    <span>
                                        <?php echo e($tam['lost'] ? $tam['lost'].' Mn' : ''); ?>
                                    </span>
                                </td>
                                <td>
                                    <span>
                                        <?php echo e($tam['remarks'] ? $tam['remarks']: ''); ?>
                                    </span>
                                </td>
                            </tr>

                        <?php } ?> -->
                            <tr>
                                <td>1</td>
                                <td>Indus Sugar Mills</td>
                                <td>Crane 50 Ton</td>
                                <td>180</td>
                                <td>100.00%</td>
                                <td>50.00%</td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                            </tr>
                            <tr>
                                <td></td>
                                <td></td>
                                <td>Four Roller Mills 52"x104" (Qty: 02 Nos.)</td>
                                <td>180</td>
                                <td>100.00%</td>
                                <td>50.00%</td>
                                <td>0</td>
                                <td>360</td>
                                <td>360</td>
                                <td></td>
                            </tr>
                            <tr>
                                <td></td>
                                <td><?php echo _l('Sub Total Value of A (PKR)'); ?></td>
                                <td></td>
                                <td> 23,842 </td>
                                <td></td>
                                <td></td>
                                <td>659</td>
                                <td>1360</td>
                                <td>887</td>
                                <td></td>
                            </tr>
                        </tbody>

                      
                        <thead>
                            <tr>
                                <th><?php echo _l('B'); ?></th>
                                <th><?php echo _l('Sugar'); ?></th>
                                <th></th>
                                <th></th>
                                <th></th>
                                <th></th>
                                <th></th>
                                <th></th>
                                <th></th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>1</td>
                                <td>Indus Sugar Mills</td>
                                <td>Crane 50 Ton</td>
                                <td>180</td>
                                <td>100.00%</td>
                                <td>50.00%</td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                            </tr>
                            <tr>
                                <td></td>
                                <td></td>
                                <td>Four Roller Mills 52"x104" (Qty: 02 Nos.)</td>
                                <td>180</td>
                                <td>100.00%</td>
                                <td>50.00%</td>
                                <td>0</td>
                                <td>360</td>
                                <td>360</td>
                                <td></td>
                            </tr>
                            <tr>
                                <td></td>
                                <td><?php echo _l('Sub Total Value of A (PKR)		'); ?></td>
                                <td></td>
                                <td> 23,842 </td>
                                <td></td>
                                <td></td>
                                <td>659</td>
                                <td>1360</td>
                                <td>887</td>
                                <td></td>
                            </tr>
                        </tbody>
                        
                        <!-- <tfoot>
                            <tr>
                                <th colspan="3"><?php echo _l('Total Value of A to H (PKR)'); ?>
                                </th>
                                <th> 23,842 </th>
                                <th></th>
                                <th></th>
                                <th>659</th>
                                <th>1360</th>
                                <th>887</th>
                                <th></th>
                            </tr>
                        </tfoot> -->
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