<?php $__env->startSection('title', 'ATAR PDF'); ?>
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
                <?php
                    if ($value->nc_type == 0) {
                        $text = "<span data-id='" . encryptId($value->nc_id) . "' data-type='1'>Critical</span>";
                    } elseif ($value->nc_type == 1) {
                        $text = "<span data-id='" . encryptId($value->nc_id) . "' data-type='0'>Major</span>";
                    } elseif ($value->nc_type == 2) {
                        $text = "<span data-id='" . encryptId($value->nc_id) . "' data-type='0'>Minor</span>";
                    } else {
                        $text = '';
                    }
                ?>
            <tr>
                <td style='padding: 7px;border: 0.5px solid;text-align:center'>
                    <?php echo e($i); ?>

                </td>
                <td style='padding: 7px;border: 0.5px solid'>
                    <?php echo e($value->ca_reference_no); ?>

                </td>
                <td style='padding: 7px;border: 0.5px solid'>
                    <?php echo e($value->audit_id); ?>

                </td>
                <td style='padding: 7px;border: 0.5px solid'>
                    <?php echo e(getUsername($value->action_by)); ?>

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
                    <?php echo e(strip_tags($text)); ?>

                </td>
                <td style='padding: 7px;border: 0.5px solid'>
                    <?php echo e(Displaydateformat($value->target_date)); ?>

                </td>
                <td style='padding: 7px;border: 0.5px solid'>
                    <?php echo e(Displaydatetimeformat($value->created_at)); ?>

                </td>
                <td style='padding: 7px;border: 0.5px solid'>
                    <?php echo e(strip_tags(getAuditAtarStatus($value->audit_app_status))); ?>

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

<?php echo $__env->make('admin.layouts.pdf-layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp8.2\htdocs\NeoEHS_Laravel_Complete_Pack\resources\views\audit_management\atar\pdf.blade.php ENDPATH**/ ?>