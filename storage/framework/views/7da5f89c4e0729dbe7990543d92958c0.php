<?php $__env->startSection('title', 'Hira Management PDF'); ?>
<?php $__env->startSection('pdf'); ?>
<?php
   $hira_status = Hira_status;
?>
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
                <td style='padding: 7px;border: 0.5px solid;text-align:center'>
                    <?php echo e($i); ?>

                </td>
                <td style='padding: 7px;border: 0.5px solid'>
                    <?php echo e($value->hirarc_unique_id); ?>

                </td>
                <td style='padding: 7px;border: 0.5px solid'>
                    <?php echo e($value->company_name); ?>

                </td>
                <td style='padding: 7px;border: 0.5px solid'>
                    <?php echo e($value->location_name); ?>

                </td>
                <td style='padding: 7px;border: 0.5px solid'>
                    <?php echo e($value->unit_name); ?>

                </td>
                <td style='padding: 7px;border: 0.5px solid'>
                    <?php echo e($value->department_name); ?>

                </td>
                <td style='padding: 7px;border: 0.5px solid'>
                    <?php echo e($value->project_name); ?>

                </td>
                <td style='padding: 7px;border: 0.5px solid'>
                    <?php echo e($value->hira_no ?? '-'); ?>

                </td>
                <td style='padding: 7px;border: 0.5px solid'>
                    <?php echo e($value->activity_details ?? '-'); ?>

                </td>
                <td style='padding: 7px;border: 0.5px solid'>

                    <?php echo e(strip_tags($hira_status[$value->hirarc_flow_status]) ?? '-'); ?>

                </td>
                <td style='padding: 7px;border: 0.5px solid'>
                    <?php echo e(Displaydatetimeformat($value->reported_datetime)); ?>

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

<?php echo $__env->make('admin.layouts.pdf-layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp8.2\htdocs\NeoEHS_Laravel_Complete_Pack\resources\views\admin\hira_management\import_pdf.blade.php ENDPATH**/ ?>