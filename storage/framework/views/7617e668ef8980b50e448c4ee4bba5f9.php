<?php $__env->startSection('title', 'HSE Induction PDF'); ?>
<?php $__env->startSection('pdf'); ?>
<div style="width:100%;">
    <table class="table" style="width:100%;border: 0.5px solid;">
        <thead>
            <tr style="background-color: #f2f2f2;">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $header; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $value): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                <td style='padding: 7px;border: 0.5px solid;font-weight:bold;text-align:center;'>
                    <?php echo e($value); ?>

                </td>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
            </tr>
        </thead>
        <tbody>
            <?php
            $i = 1;
            ?>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $content; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $value): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
            <tr>
                <?php

                $trng_status_label = config('trng_status_label');

                            $current_date = now()->toDateString();
                            $start_date   = $value->tr_start_date;
                            $end_date     = $value->tr_end_date;

                            $stat = $value->tr_app_status;

                            if ($stat == 0) {
                                $status = $trng_status_label[0]; // Drafted
                            } elseif ($start_date && $start_date > $current_date) {
                                $status = $trng_status_label[1]; // Scheduled
                            } elseif ($start_date && $end_date && $current_date >= $start_date && $current_date <= $end_date) {
                                $status = $trng_status_label[4]; // In Progress
                            } elseif ($end_date && $current_date > $end_date) {
                                $status = $trng_status_label[3]; // Completed
                            } else {
                                $status = $trng_status_label[2]; // Irrelevant
                            }
                    ?>
                    <td style='padding: 7px;border: 0.5px solid;text-align:center'>
                        <?php echo e($i); ?>

                    </td>
                    <td style='padding: 7px;border: 0.5px solid'>
                        <?php echo e($value->tr_uni_id); ?>

                    </td>
                    <td style='padding: 7px;border: 0.5px solid'>
                        <?php echo e(getCompanyname($value->tr_comp_id)); ?>

                    </td>
                    <td style='padding: 7px;border: 0.5px solid'>
                        <?php echo e(getLocationname($value->tr_area_id)); ?>

                    </td>
                    <td style='padding: 7px;border: 0.5px solid'>
                        <?php echo e(getUnitname($value->tr_unit_id)); ?>

                    </td>
                    <td style='padding: 7px;border: 0.5px solid'>
                        <?php echo e(getDepartment($value->tr_dept_id)); ?>

                    </td>
                    <td style='padding: 7px;border: 0.5px solid'>
                        <?php echo e(Displaydateformat($value->tr_start_date)); ?>

                    </td>
                    <td style='padding: 7px;border: 0.5px solid'>
                        <?php echo e(Displaydateformat($value->tr_end_date)); ?>

                    </td>
                    <td style='padding: 7px;border: 0.5px solid'>
                        <?php echo e(Displaydatetimeformat($value->tr_report_datetime)); ?>

                    </td>
                    <td style='padding: 7px;border: 0.5px solid'>
                        <?php echo e(strip_tags($status)); ?>

                    </td>

            </tr>
            <?php
            $i++;
            ?>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
        </tbody>
    </table>
    <br>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('admin.layouts.pdf-layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp8.2\htdocs\NeoEHS_Laravel_Complete_Pack\resources\views\trng\induction\import_pdf.blade.php ENDPATH**/ ?>