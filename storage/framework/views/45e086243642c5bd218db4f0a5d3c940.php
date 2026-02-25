<?php $__env->startSection('title', 'Assign Document PDF'); ?>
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
                            <?php echo e($value->doc_assign_id); ?>

                        </td>
                        <td style='padding: 7px;border: 0.5px solid'>
                            <?php echo e(getCompanyname($value->doc_assign_comp_id)); ?>

                        </td>
                        <td style='padding: 7px;border: 0.5px solid'>
                            <?php echo e(getUnitname($value->doc_assign_plant_id)); ?>

                        </td>
                        <td style='padding: 7px;border: 0.5px solid'>
                            <?php echo e(getLocationname($value->doc_assign_spec_loc_id)); ?>

                        </td>
                        <td style='padding: 7px;border: 0.5px solid'>
                            <?php echo e(getDepartment($value->doc_assign_dept_id)); ?>

                        </td>
                        <td style='padding: 7px;border: 0.5px solid'>
                            <?php echo e($value->emp_name); ?>

                        </td>
                        <td style='padding: 7px;border: 0.5px solid'>
                            <?php echo e(Displaydatetimeformat($value->doc_assign_report_datetime)); ?>

                        </td>
                        <td style='padding: 7px;border: 0.5px solid'>
                           <?php
                                $today = date('Y-m-d');
                            ?>

                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!empty($value->doc_assign_end_date) && strtotime($value->doc_assign_end_date) < strtotime($today) && $value->doc_assign_app_status == '1'): ?>
                                <label class="btn btn-xs btn-danger">Expired</label>
                            <?php else: ?>
                                <?php echo e(strip_tags(getAssStatus($value->doc_assign_app_status))); ?>

                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </td>
                        <td style='padding: 7px;border: 0.5px solid'>
                            <?php echo e(Displaydateformat($value->created_at)); ?>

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

<?php echo $__env->make('admin.layouts.pdf-layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp8.2\htdocs\NeoEHS_Laravel_Complete_Pack\resources\views\document_management\assign_document\pdf.blade.php ENDPATH**/ ?>