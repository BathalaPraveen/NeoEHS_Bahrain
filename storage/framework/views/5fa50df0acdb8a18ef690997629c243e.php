<?php $__env->startSection('title', 'HSE Training PDF'); ?>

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
                HSE INDUCTION DETAILS - <?php echo e($trData->tr_uni_id ?? '-'); ?>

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
            <td class="value-cell"><?php echo e(getCompanyname($trData->tr_comp_id ?? '-')); ?></td>

            <td class="label-cell">Location</td>
            <td class="value-cell"><?php echo e(getLocationname($trData->tr_area_id ?? '-')); ?></td>
        </tr>

        <tr>
            <td class="label-cell">Unit</td>
            <td class="value-cell"><?php echo e(getUnitname($trData->tr_unit_id ?? '-')); ?></td>

            <td class="label-cell">Department</td>
            <td class="value-cell"><?php echo e(getDepartment($trData->tr_dept_id ?? '-')); ?></td>
        </tr>
    </table>

    
    <table class="info-table">
        <tr>
            <td colspan="4" class="section-header">Induction Details</td>
        </tr>

        <tr>
            <td class="label-cell">Training Title</td>
            <td class="value-cell"><?php echo e($trData->tr_title ?? '-'); ?></td>

            <td class="label-cell">Faculty Name</td>
            <td class="value-cell"><?php echo e($trData->tr_conducted_by ?? '-'); ?></td>
        </tr>

        <tr>
            <td class="label-cell">Start Date</td>
            <td class="value-cell">
                <?php echo e($trData->tr_start_date ? Displaydateformat($trData->tr_start_date) : '-'); ?>

            </td>

            <td class="label-cell">End Date</td>
            <td class="value-cell">
                <?php echo e($trData->tr_end_date ? Displaydateformat($trData->tr_end_date) : '-'); ?>

            </td>
        </tr>

        <tr>
            <td class="label-cell">Start Time</td>
            <td class="value-cell"><?php echo e($trData->tr_start_time ?? '-'); ?></td>

            <td class="label-cell">End Time</td>
            <td class="value-cell"><?php echo e($trData->tr_end_time ?? '-'); ?></td>
        </tr>
    </table>

    
    <table class="info-table">
        <tr>
            <td colspan="3" class="section-header">
                Employee Details
            </td>
        </tr>

        <tr>
            <td class="label-cell">Unit</td>
            <td colspan="2">
                <?php echo e(!empty($viewUnits) ? implode(', ', $viewUnits) : '-'); ?>

            </td>
        </tr>

        <tr>
            <td class="label-cell">Designation</td>
            <td colspan="2">
                <?php echo e(!empty($viewDesignations) ? implode(', ', $viewDesignations) : '-'); ?>

            </td>
        </tr>

        <tr>
            <td class="label-cell">Employees</td>
            <td colspan="2">
                <?php echo e(!empty($viewEmployees) ? implode(', ', $viewEmployees) : '-'); ?>

            </td>
        </tr>
    </table>

    
    <table class="info-table">
        <tr>
            <td colspan="3" class="section-header">
                Other Employee Details
            </td>
        </tr>

        <tr>
            <td class="label-cell">Name</td>
            <td colspan="2">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(isset($otherList) && $otherList->count()): ?>
                <?php echo e($otherList->pluck('other_employee_name')->filter()->implode(', ')); ?>

                <?php else: ?>
                -
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </td>
        </tr>

        <tr>
            <td class="label-cell">Phone Number</td>
            <td colspan="2">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(isset($otherList) && $otherList->count()): ?>
                <?php echo e($otherList->pluck('other_phone_number')->filter()->implode(', ')); ?>

                <?php else: ?>
                -
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </td>
        </tr>

        <tr>
            <td class="label-cell">Remarks</td>
            <td colspan="2">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(isset($otherList) && $otherList->count()): ?>
                <?php echo e($otherList->pluck('other_remarks')->filter()->implode(', ')); ?>

                <?php else: ?>
                -
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </td>
        </tr>
    </table>


</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('admin.layouts.pdf-layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp8.2\htdocs\NeoEHS_Laravel_Complete_Pack\resources\views\trng\training\pdf.blade.php ENDPATH**/ ?>