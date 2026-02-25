<?php $__env->startSection('title', 'Atar Inspection Report PDF'); ?>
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
                        <td style='padding: 7px;border: 0.5px solid;text-align:center'>
                            <?php echo e($i); ?>

                        </td>
                        <td style='padding: 7px;border: 0.5px solid'>
                            <?php echo e($value->insp_atar_uni_id); ?>

                        </td>
                        <td style='padding: 7px;border: 0.5px solid'>
                            <?php echo e(getCompanyname($value->insp_comp_id)); ?>

                        </td>
                        <td style='padding: 7px;border: 0.5px solid'>
                            <?php echo e(getLocationname($value->insp_area_id)); ?>

                        </td>
                        <td style='padding: 7px;border: 0.5px solid'>
                            <?php echo e(getUnitname($value->insp_building_id)); ?>

                        </td>
                        <td style='padding: 7px;border: 0.5px solid'>
                            <?php echo e(getDepartment($value->insp_dept_id)); ?>

                        </td>
                        <td style='padding: 7px;border: 0.5px solid'>
                            <?php echo e(getProject($value->insp_project_id)); ?>

                        </td>
                        <td style='padding: 7px;border: 0.5px solid'>
                            <?php echo e($value->category); ?>

                        </td>
                        <td style='padding: 7px;border: 0.5px solid'>
                       <?php echo e(strip_tags(getInsRiskLevel(($value->insp_supervisor_risk_id))) ?? '-'); ?>


                        </td>
                        <td style='padding: 7px;border: 0.5px solid'>
                            <?php echo e(Displaydatetimeformat($value->insp_report_datetime)); ?>

                        </td>
                        <td style='padding: 7px;border: 0.5px solid'>
                            <?php echo e(strip_tags($value->status_text)); ?>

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

<?php echo $__env->make('admin.layouts.pdf-layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp8.2\htdocs\NeoEHS_Laravel_Complete_Pack\resources\views\inspection\monthly_inspection\atarpdf.blade.php ENDPATH**/ ?>