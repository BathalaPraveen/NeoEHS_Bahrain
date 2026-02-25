<?php $__env->startSection('title','Toolbox Talk Meeting PDF'); ?>

<style>
    @page {
        margin-bottom: 80px;
    }

    .section-header {
        background-color: #203669;
        color: white;
        text-align: center;
        padding: 8px 0;
        font-weight: bold;
        margin-bottom: 15px;
    }

    .info-table {
        width: 100%;
        border-collapse: collapse;
        margin-bottom: 20px;
    }

    .info-table td {
        border: 1px solid black;
        padding: 8px;
        vertical-align: top;
        word-break: break-word;
        white-space: pre-wrap;
    }

    .label-cell {
        width: 25%;
        background-color: #f2f2f2;
        font-weight: bold;
    }

    .value-cell {
        width: 25%;
    }

    .full-value-cell {
        width: 75%;
    }
</style>

<?php $__env->startSection('pdf'); ?>
<div style="width:100%;">

    
    <table style="width:100%;margin-bottom:20px;">
        <tr>
            <td class="section-header">
                Toolbox Talk Meeting DETAILS - <?php echo e($hseData->tr_uni_id ?? '-'); ?>

            </td>
        </tr>
    </table>

    
    <table class="info-table">
        <tr>
            <td colspan="4" class="section-header">Reporter Details</td>
        </tr>

        <tr>
            <td class="label-cell">Reporter</td>
            <td class="value-cell"><?php echo e($username); ?></td>

            <td class="label-cell">Designation</td>
            <td class="value-cell"><?php echo e($Designation); ?></td>
        </tr>

        <tr>
            <td class="label-cell">Reported Date & Time</td>
            <td colspan="3"><?php echo e(Displaydatetimeformat($currentDateTime)); ?></td>
        </tr>
    </table>

    
    <table class="info-table">
        <tr>
            <td colspan="4" class="section-header">Operating Management Details</td>
        </tr>

        <tr>
            <td class="label-cell">Company</td>
            <td class="value-cell"><?php echo e(getCompanyname($hseData->tr_comp_id ?? '-')); ?></td>

            <td class="label-cell">Location</td>
            <td class="value-cell"><?php echo e(getLocationname($hseData->tr_area_id ?? '-')); ?></td>
        </tr>

        <tr>
            <td class="label-cell">Unit</td>
            <td class="value-cell"><?php echo e(getUnitname($hseData->tr_unit_id ?? '-')); ?></td>

            <td class="label-cell">Department</td>
            <td class="value-cell"><?php echo e(getDepartment($hseData->tr_dept_id ?? '-')); ?></td>
        </tr>
    </table>

    
    <table class="info-table">
        <tr>
            <td colspan="4" class="section-header">Meeting Details</td>
        </tr>

        <tr>
            <td class="label-cell">Meeting Title</td>
            <td class="value-cell"><?php echo e($hseData->tr_title ?? '-'); ?></td>

            <td class="label-cell">Faculty Name</td>
            <td class="value-cell"><?php echo e($hseData->tr_conducted_by ?? '-'); ?></td>
        </tr>

        <tr>
            <td class="label-cell">Start Date</td>
            <td class="value-cell">
                <?php echo e($hseData->tr_start_date ? Displaydateformat($hseData->tr_start_date) : '-'); ?>

            </td>

            <td class="label-cell">End Date</td>
            <td class="value-cell">
                <?php echo e($hseData->tr_end_date ? Displaydateformat($hseData->tr_end_date) : '-'); ?>

            </td>
        </tr>

        <tr>
            <td class="label-cell">Start Time</td>
            <td class="value-cell"><?php echo e($hseData->tr_start_time ?? '-'); ?></td>

            <td class="label-cell">End Time</td>
            <td class="value-cell"><?php echo e($hseData->tr_end_time ?? '-'); ?></td>
        </tr>
    </table>
    
    <table class="info-table">
        <tr>
            <td colspan="4" class="section-header">Employee Details</td>
        </tr>

        <tr>
            <td class="label-cell">Employee Name</td>
            <td class="label-cell">Employee ID</td>
            <td class="label-cell">Designation</td>
            <td class="label-cell">Signature</td>
        </tr>

        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(isset($internalEmployees) && count($internalEmployees) > 0): ?>

        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $internalEmployees; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $emp): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>

        <?php
        $empData = getEmployeedata($emp->fk_employee_id);
        ?>

        <tr>
            <td class="value-cell">
                <?php echo e($empData->emp_name ?? '-'); ?>

            </td>

            <td class="value-cell">
                <?php echo e($empData->emp_id ?? '-'); ?>

            </td>

            <td class="value-cell">
                <?php echo e($empData->designation_name ?? '-'); ?>

            </td>

            <td class="value-cell" style="text-align:center;">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($emp->signature_uploaded): ?>
                <img src="<?php echo e(public_path('storage/'.$emp->signature_uploaded)); ?>"
                    style="width:100px;height:60px;">
                <?php else: ?>
                -
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </td>
        </tr>

        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>

        <?php else: ?>
        <tr>
            <td colspan="4" style="text-align:center;">No Employee Records Found</td>
        </tr>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
    </table>


    
    <table class="info-table">
        <tr>
            <td colspan="3" class="section-header">Other Employee Details</td>
        </tr>

        <tr>
            <td class="label-cell">Name</td>
            <td class="label-cell">Phone Number</td>
            <td class="label-cell">Remarks</td>
        </tr>

        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(isset($otherEmployees) && count($otherEmployees) > 0): ?>

        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $otherEmployees; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $other): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
        <tr>
            <td class="value-cell">
                <?php echo e($other->other_employee_name ?? '-'); ?>

            </td>

            <td class="value-cell">
                <?php echo e($other->other_phone_number ?? '-'); ?>

            </td>

            <td class="value-cell">
                <?php echo e($other->other_remarks ?? '-'); ?>

            </td>
        </tr>
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>

        <?php else: ?>
        <tr>
            <td colspan="3" style="text-align:center;">No Other Employee Records Found</td>
        </tr>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
    </table>

</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('admin.layouts.pdf-layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp8.2\htdocs\NeoEHS_Laravel_Complete_Pack\resources\views\trng\tool\pdf.blade.php ENDPATH**/ ?>