<?php $__env->startSection('title', 'Visitor PDF'); ?>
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
                $visitor_status = config('visitor_status');

                $current_date = now()->toDateString();
                $start_date = $value->vst_start_date;
                $end_date = $value->vst_end_date;

                $stat = $value->vst_app_status;

                if ($stat == 0) {
                $status = $visitor_status[0]; // Drafted
                } elseif ($start_date && $start_date > $current_date) {
                $status = $visitor_status[1]; // Scheduled
                } elseif ($start_date && $end_date && $current_date >= $start_date && $current_date <= $end_date) {
                    $status=$visitor_status[4]; // In Progress
                    } elseif ($end_date && $current_date> $end_date) {
                    $status = $visitor_status[3]; // Completed
                    } else {
                    $status = $visitor_status[2]; // Irrelevant
                    }

                    ?>
                    <td style='padding: 7px;border: 0.5px solid;text-align:center'>
                        <?php echo e($i); ?>

                    </td>
                    <td style='padding: 7px;border: 0.5px solid'>
                        <?php echo e($value->vst_uni_id); ?>

                    </td>
                    <td style='padding: 7px;border: 0.5px solid'>
                        <?php echo e(getCompanyname($value->vst_comp_id)); ?>

                    </td>
                    <td style='padding: 7px;border: 0.5px solid'>
                        <?php echo e(getLocationname($value->vst_area_id)); ?>

                    </td>
                    <td style='padding: 7px;border: 0.5px solid'>
                        <?php echo e(getUnitname($value->vst_unit_id)); ?>

                    </td>
                    <td style='padding: 7px;border: 0.5px solid'>
                        <?php echo e(getDepartment($value->vst_dept_id)); ?>

                    </td>
                    <td style='padding: 7px;border: 0.5px solid'>
                        <?php echo e(Displaydateformat($value->vst_start_date)); ?>

                    </td>
                    <td style='padding: 7px;border: 0.5px solid'>
                        <?php echo e(Displaydateformat($value->vst_end_date)); ?>

                    </td>
                    <td style='padding: 7px;border: 0.5px solid'>
                        <?php echo e(Displaydatetimeformat($value->vst_report_datetime)); ?>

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
<?php echo $__env->make('admin.layouts.pdf-layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp8.2\htdocs\NeoEHS_Laravel_Complete_Pack\resources\views\trng\visitor\import_pdf.blade.php ENDPATH**/ ?>