<?php $__env->startSection('title', 'Safety Meeting Details PDF'); ?>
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
                        $currentDateandTime = date('d-m-Y H:i:s');
                        $TRA_TH_START_DATE_TIME = Displaydatetimeformat($value->theorystartdttime);
                        $TRA_TH_END_DATE_TIME = Displaydatetimeformat($value->theoryenddttime);
                        $attendance_status = $value->attendance_status ?? null;

                        if (
                            $currentDateandTime >= $TRA_TH_START_DATE_TIME &&
                            $currentDateandTime <= $TRA_TH_END_DATE_TIME
                        ) {
                            $titileStat1 = 'In Progress';
                        } elseif ($TRA_TH_START_DATE_TIME > $currentDateandTime) {
                            $titileStat1 = 'Scheduled';
                        } elseif ($TRA_TH_END_DATE_TIME < $currentDateandTime && $attendance_status === null) {
                            $titileStat1 = 'Over Due';
                        } elseif (
                            $TRA_TH_START_DATE_TIME < $currentDateandTime &&
                            $TRA_TH_END_DATE_TIME < $currentDateandTime &&
                            $attendance_status !== null
                        ) {
                            $titileStat1 = 'Completed';
                        } else {
                            $titileStat1 = 'Unknown';
                    } ?> <tr>
                        <td style='padding: 7px;border: 0.5px solid;text-align:center'>
                            <?php echo e($i); ?>

                        </td>

                        <td style='padding: 7px;border: 0.5px solid'>
                            <?php echo e($value->meeting_unique_id); ?>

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
                            <?php echo e($value->meeting_title); ?>

                        </td>
                        <td style='padding: 7px;border: 0.5px solid'>
                            <?php echo e(Displaydateformat($value->sdate)); ?>

                        </td>
                        <td style='padding: 7px;border: 0.5px solid'>
                            <?php echo e(Displaydateformat($value->edate)); ?>

                        </td>
                        <td style='padding: 7px;border: 0.5px solid'>
                            <?php echo e($titileStat1); ?>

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

<?php echo $__env->make('admin.layouts.pdf-layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp8.2\htdocs\NeoEHS_Laravel_Complete_Pack\resources\views\safety_meeting\export_pdf.blade.php ENDPATH**/ ?>