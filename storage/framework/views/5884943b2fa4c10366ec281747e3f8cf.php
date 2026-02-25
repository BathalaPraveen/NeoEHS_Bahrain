<?php $__env->startSection('title', 'Visitor Induction PDF'); ?>

<style>
    @page { margin-bottom: 80px; }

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

    .value-cell { width: 25%; }
    .full-value-cell { width: 75%; }
</style>

<?php $__env->startSection('pdf'); ?>
<div style="width:100%;">


<table style="width:100%;margin-bottom:20px;">
    <tr>
        <td class="section-header">
            VISITOR INDUCTION DETAILS - <?php echo e($visitorData->vst_uni_id ?? '-'); ?>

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
        <td class="value-cell"><?php echo e(getCompanyname($visitorData->vst_comp_id ?? '-')); ?></td>

        <td class="label-cell">Location</td>
        <td class="value-cell"><?php echo e(getLocationname($visitorData->vst_area_id ?? '-')); ?></td>
    </tr>

    <tr>
        <td class="label-cell">Unit</td>
        <td class="value-cell"><?php echo e(getUnitname($visitorData->vst_unit_id ?? '-')); ?></td>

        <td class="label-cell">Department</td>
        <td class="value-cell"><?php echo e(getDepartment($visitorData->vst_dept_id ?? '-')); ?></td>
    </tr>
</table>


<table class="info-table">
    <tr>
        <td colspan="4" class="section-header">Induction Details</td>
    </tr>

    <tr>
        <td class="label-cell">Venue Description</td>
        <td class="full-value-cell" colspan="3">
            <?php echo e($visitorData->vst_venue_desc ?? '-'); ?>

        </td>
    </tr>

    <tr>
        <td class="label-cell">Induction Description</td>
        <td class="full-value-cell" colspan="3">
            <?php echo e($visitorData->vst_induction_desc ?? '-'); ?>

        </td>
    </tr>

    <tr>
        <td class="label-cell">Conducted By</td>
        <td class="value-cell"><?php echo e($visitorData->vst_conducted_by ?? '-'); ?></td>

        <td class="label-cell">Start Date</td>
        <td class="value-cell">
            <?php echo e($visitorData->vst_start_date ? Displaydateformat($visitorData->vst_start_date) : '-'); ?>

        </td>
    </tr>

    <tr>
        <td class="label-cell">End Date</td>
        <td class="value-cell">
            <?php echo e($visitorData->vst_end_date ? Displaydateformat($visitorData->vst_end_date) : '-'); ?>

        </td>

        <td class="label-cell">Start Time</td>
        <td class="value-cell"><?php echo e($visitorData->vst_start_time ?? '-'); ?></td>
    </tr>

    <tr>
        <td class="label-cell">End Time</td>
        <td class="value-cell"><?php echo e($visitorData->vst_end_time ?? '-'); ?></td>
        <td colspan="2"></td>
    </tr>
</table>


<table class="info-table">
    <tr>
        <td colspan="5" class="section-header">
            Visitor Details (<?php echo e(count($visitorDetails)); ?>)
        </td>
    </tr>

    <tr>
        <td class="label-cell">Visitor Name</td>
        <td class="label-cell">Signature</td>
        <td class="label-cell">PPE</td>
        <td class="label-cell">Status</td>
        <td class="label-cell">Remarks</td>
    </tr>

    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $visitorDetails; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $visitor): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
    <tr>
        <td><?php echo e($visitor->name); ?></td>

        <td>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($visitor->signature_uploaded): ?>
                <img src="<?php echo e(public_path('storage/'.$visitor->signature_uploaded)); ?>" width="100">
            <?php else: ?>
                -
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </td>

        <td><?php echo e(getPpe($visitor->extra_ppe)); ?></td>

        <td><?php echo e($visitor_allowance[$visitor->is_allowed] ?? '-'); ?></td>

        <td><?php echo e($visitor->remarks ?? '-'); ?></td>
    </tr>
    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
    <tr>
        <td colspan="5" style="text-align:center;">No Visitors Found</td>
    </tr>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
</table>

</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.layouts.pdf-layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp8.2\htdocs\NeoEHS_Laravel_Complete_Pack\resources\views\trng\visitor\pdf.blade.php ENDPATH**/ ?>