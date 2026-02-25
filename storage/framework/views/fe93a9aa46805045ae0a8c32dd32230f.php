<?php $__env->startSection('title', 'Legal Compliance PDF'); ?>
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
<table class="info-table">
    <tr>
        <td colspan="4" class="section-header">
            LEGAL COMPLIANCE DETAILS - <?php echo e($LegalComplianceData->atar_id); ?>

        </td>
    </tr>
</table>
<table class="info-table">
    <tr><td colspan="4" class="section-header">Basic Details</td></tr>
    <tr>
        <td class="label-cell">Legal Compliance ID</td>
        <td class="value-cell"><?php echo e($LegalComplianceData->atar_id); ?></td>
        <td class="label-cell">Reporter Name</td>
        <td class="value-cell"><?php echo e(getUsername($LegalComplianceData->atar_reporter_id)); ?></td>
    </tr>
    <tr>
        <td class="label-cell">Reporter's Designation</td>
        <td class="value-cell"><?php echo e(getDesignationname($LegalComplianceData->atar_reporter_desg_id)); ?></td>
        <td class="label-cell">Reported Date & Time</td>
        <td class="value-cell"><?php echo e(Displaydatetimeformat($LegalComplianceData->atar_report_datetime)); ?></td>
    </tr>
    <tr>
        <td class="label-cell">Company Name</td>
        <td class="value-cell"><?php echo e(getCompanyname($LegalComplianceData->atar_comp_id ?? '-')); ?></td>
        <td class="label-cell">Location Name</td>
        <td class="value-cell"><?php echo e(getLocationname($LegalComplianceData->atar_spec_loc_id ?? '-')); ?></td>
    </tr>
    <tr>
        <td class="label-cell">Unit Name</td>
        <td class="value-cell"><?php echo e(getUnitname(isset($LegalComplianceData->atar_loc_id) ? $LegalComplianceData->atar_loc_id : '-')); ?></td>
        <td class="label-cell">Department Name</td>
        <td class="value-cell"><?php echo e(getDepartment($LegalComplianceData->atar_dept_id ?? '-')); ?></td>
    </tr>
    <tr>
         <td class="label-cell">Date of Legal Compliance</td>
        <td class="value-cell"><?php echo e(Displaydateformat($LegalComplianceData->atar_report_datetime)); ?></td>
        <td class="label-cell">Legal Compliance Description</td>
        <td class="full-value-cell" colspan="3"><?php echo e(strip_tags($LegalComplianceData->atar_imp_desc)); ?></td>
    </tr>
    <tr>
        <td class="label-cell">Uploaded Images</td>
        <td class="full-value-cell" colspan="3">
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($image->isNotEmpty()): ?>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $image; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $images): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!empty($images->atar_file_path)): ?>
                        <?php
                            $fileFullpath = asset('' . $images->atar_file_path);
                        ?>
                        <img src="<?php echo e($fileFullpath); ?>" style="width:20%;height:20%;" />
                    <?php else: ?>
                        <img src="<?php echo e(asset('assets/images/photo.png')); ?>" style="width:20%;height:20%;" />
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
            <?php else: ?>
                <p>No images uploaded.</p>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </td>
    </tr>
</table>
<?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($LegalComplianceData->atar_app_status > 2 && $LegalComplianceData->atar_app_status != 9): ?>
<table class="info-table">
    <tr><td colspan="4" class="section-header">Assign Details</td></tr>
    <tr>
        <td class="label-cell">Assigned By</td>
        <td class="value-cell"><?php echo e(getUsername($LegalComplianceData->atar_hsse_id)); ?></td>
        <td class="label-cell">Assigned Person's Role</td>
        <td class="value-cell"><?php echo e(getUserrole($LegalComplianceData->atar_assign_hod_type_id)); ?></td>
    </tr>
    <tr>
        <td class="label-cell">Assigned To</td>
        <td class="value-cell"><?php echo e(getEmployeename($LegalComplianceData->atar_assign_hod_id)); ?></td>
        <td class="label-cell">Target Date & Time</td>
        <td class="value-cell"><?php echo e($LegalComplianceData->atar_hsse_date); ?></td>
    </tr>
    <tr>
        <td class="label-cell">Reason for Assign</td>
        <td class="full-value-cell" colspan="3"><?php echo e(strip_tags($LegalComplianceData->atar_hsse_descr)); ?></td>
    </tr>
</table>
<?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
<?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(($LegalComplianceData->atar_app_status >= 5 || $LegalComplianceData->atar_app_status == 3)
    && $LegalComplianceData->atar_app_status != 9
    && $LegalComplianceData->atar_app_status != 10): ?>
<table class="info-table">
    <tr><td colspan="4" class="section-header">Action Taken Log Details</td></tr>
    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $atarcastatus; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $status): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
        <tr>
            <td class="label-cell">Assignee Name</td>
            <td class="value-cell"><?php echo e(getUsername($status->fk_atar_assigner_login_id)); ?></td>
            <td class="label-cell">Assignee Role</td>
            <td class="value-cell"><?php echo e(getUsername($status->fk_atar_assigner_role_id)); ?></td>
        </tr>
        <tr>
            <td class="label-cell">Submitted Date</td>
            <td class="value-cell"><?php echo e(Displaydateformat($status->fk_atar_ca_datetime)); ?></td>
            <td class="label-cell">Unit Name</td>
            <td class="value-cell"><?php echo e(getDepartment($LegalComplianceData->atar_dept_id ?? '-')); ?></td>
        </tr>
        <tr>
            <td class="label-cell">Description</td>
            <td class="full-value-cell" colspan="3"><?php echo e($status->fk_atar_ca_desc); ?></td>
        </tr>
    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
</table>
<?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
<?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($LegalComplianceData->atar_app_status == 3 || $LegalComplianceData->atar_app_status == 7): ?>
<table class="info-table">
    <tr><td colspan="4" class="section-header">Approval Log Details</td></tr>
   <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $getLegalfinalApproval; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $approval): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
    <tr>
        <td class="label-cell">Status</td>
        <td class="value-cell">
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($approval->approval_type_id == 1): ?>
                <span style="color:green;">Approved</span>
            <?php else: ?>
                <span style="color:red;">Rejected</span>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </td>
        <td class="label-cell">Approved / Rejected Date</td>
        <td class="value-cell"><?php echo e(Displaydatetimeformat($approval->exec_report_dt)); ?></td>
    </tr>
    <tr>
        <td class="label-cell">Approved / Rejected By</td>
        <td class="value-cell"><?php echo e(getUsername($approval->exec_login_id)); ?></td>
        <td class="label-cell">CA Completed By</td>
        <td class="value-cell"><?php echo e(getUsername($approval->fk_uh_login_id)); ?></td>
    </tr>
    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($approval->approval_type_id == 2): ?>
    <tr>
        <td class="label-cell">Rejected Reason</td>
        <td class="full-value-cell" colspan="3"><?php echo e($approval->fk_uh_rej_desc); ?></td>
    </tr>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($approval->approval_type_id == 1): ?>
    <tr>
        <td class="label-cell">Approved Reason</td>
        <td class="full-value-cell" colspan="3"><?php echo e($approval->fk_uh_app_desc); ?></td>
    </tr>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
</table>
<?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.layouts.pdf-layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp8.2\htdocs\NeoEHS_Laravel_Complete_Pack\resources\views\legal_compliance\action_pdf.blade.php ENDPATH**/ ?>