<?php $__env->startSection('pdf'); ?>
    <div style="width:100%;">

        <h3 class="container-bg"><?php echo e(getActname($legalregister->legal_register_act_id)); ?></h3>

        <table class="view-border w-100 gray-shade" style="border-collapse: collapse; width: 100%; border: 1px solid #000;">
            <thead>
                <tr style="background-color: #f2f2f2; text-align: center;">
                    <th style="border: 1px solid #000; padding: 5px; width: 5%;">Legal Auto Id</th>
                    <th style="border: 1px solid #000; padding: 5px; width: 5%;">PART</th>
                    <th style="border: 1px solid #000; padding: 5px; width: 15%;">SECTION/REGULATION</th>
                    <th style="border: 1px solid #000; padding: 5px; width: 35%;">SUMMARY ITEM</th>
                    <th style="border: 1px solid #000; padding: 5px; width: 35%;">Business Unit</th>
                    <?php
                        $buName = getBusinessname($legalregister->main_bu_id);
                    ?>

                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($buName === 'Rapid Rail'): ?>
                        <th style="border: 1px solid #000; padding: 5px; width: 35%;">Line</th>
                    <?php elseif($buName !== 'PMB'): ?>
                        <th style="border: 1px solid #000; padding: 5px; width: 35%;">Location</th>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                    <th style="border: 1px solid #000; padding: 5px; width: 10%;">APPLICATION</th>
                    <th style="border: 1px solid #000; padding: 5px; width: 10%;">COMPLIANCE<br>(YES/NO/NA)</th>
                    <th style="border: 1px solid #000; padding: 5px; width: 15%;">DOCUMENTS/<br>RECORDS</th>
                    <th style="border: 1px solid #000; padding: 5px; width: 10%;">REMARK</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td style="border: 1px solid #000; padding: 5px; text-align: center;">
                        <?php echo e($legalregister->act_form_auto_id); ?></td>
                    <td style="border: 1px solid #000; padding: 5px; text-align: center;"><?php echo e($legalregister->part); ?></td>
                    <td style="border: 1px solid #000; padding: 5px;"><?php echo e($legalregister->section); ?></td>
                    <td style="border: 1px solid #000; padding: 5px; text-align: justify;">
                        <?php echo e($legalregister->summery_item); ?></td>
                    <td style="border: 1px solid #000; padding: 5px; text-align: justify;">
                        <?php echo e(getBusinessname($legalregister->main_bu_id)); ?>

                    </td>

                    <?php
                        $buName = getBusinessname($legalregister->main_bu_id);
                    ?>

                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($buName === 'Rapid Rail'): ?>
                        <td style="border: 1px solid #000; padding: 5px; text-align: justify;">
                            <?php echo e(getLineNamebyId($legalregister->main_line_id)); ?>

                        </td>
                    <?php elseif($buName !== 'PMB'): ?>
                        <td style="border: 1px solid #000; padding: 5px; text-align: justify;">
                            <?php echo e(getLocationName($legalregister->main_location_id)); ?>

                        </td>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                    <td style="border: 1px solid #000; padding: 5px; text-align: center;">
                        <?php echo e(getApplicationName($legalregister->department)); ?></td>
                    <td style="border: 1px solid #000; padding: 5px; text-align: center;">
                        <?php echo e(DisplayCompliance($legalregister->compliances)); ?></td>
                    <td style="border: 1px solid #000; padding: 5px;">
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $legalregisterUploads; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $upload): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                            <div style="margin-bottom: 5px;">
                                <a href="<?php echo e(asset('storage/uploads/legal_register/' . $upload->file_name)); ?>"
                                    target="_blank">
                                    <?php echo e($upload->file_original_name); ?>

                                </a>
                            </div>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                    </td>
                    <td style="border: 1px solid #000; padding: 5px;"><?php echo e($legalregister->remarks); ?></td>
                </tr>
            </tbody>
        </table>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.layouts.pdf-layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp8.2\htdocs\NeoEHS_Laravel_Complete_Pack\resources\views\admin\legal_register\legal_form\single_pdf.blade.php ENDPATH**/ ?>