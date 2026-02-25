<?php $__env->startSection('title', 'Audit Plan PDF'); ?>
<style>
    @page {
        margin-bottom: 80px;
        /* Reserve space for footer */
    }
    .section-header {
        background-color: #203669;
        color: white;
        text-align: center;
        padding: 8px 0;
        font-weight: bold;
        margin-bottom: 15px;
    }
    .sub-header {
        background-color: orange;
        color: white;
        text-align: center;
        padding: 6px 0;
        font-weight: bold;
        margin-bottom: 10px;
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
        word-wrap: break-word;
        word-break: break-word;
        white-space: pre-wrap;
    }
    .label-cell {
        width: 25%;
        background-color: #f2f2f2;
        font-weight: bold;
        text-align: left;
    }
    .value-cell {
        width: 25%;
        text-align: left;
    }
    .full-value-cell {
        width: 75%;
        text-align: left;
    }
    .image-gallery {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
        margin-top: 5px;
    }
    .image-container {
        width: 150px;
        height: 120px;
        border: 1px solid #ddd;
        overflow: hidden;
        display: flex;
        align-items: center !important;
        justify-content: center !important;
    }
    .status-badge {
        padding: 3px 8px;
        border-radius: 3px;
        font-size: 11px;
        font-weight: bold;
    }
    .status-approved {
        color: green;
        font-weight: bold;
    }
    .status-rejected {
        color: red;
        font-weight: bold;
    }
</style>
<?php $__env->startSection('pdf'); ?>
    <div style="width:100%;">
        
        <table style="width: 100%; border-collapse: collapse; margin-bottom: 20px;">
            <tr>
                <td class="section-header">
                    AUDIT ATAR DETAILS - <?php echo e($AuditMainData->nc_id); ?>

                </td>
            </tr>
        </table>
        <table class="info-table">
            <tr>
                <td colspan="4" class="section-header">
                    Reporter Details
                </td>
            </tr>
            <tr>
                <td class="label-cell">Reporter Name</td>
                <td class="value-cell"> <?php echo e(getUsername($AuditMainData->audit_reporter_id)); ?></td>
                <td class="label-cell">Reporter's Designation</td>
                <td class="value-cell"> <?php echo e(getDesignationname($AuditMainData->audit_reporter_desg_id)); ?></td>
            </tr>
            <tr>
                <td class="label-cell">Reported Date and Time</td>
                <td class="full-value-cell" colspan="4">
                    <?php echo e(Displaydatetimeformat($AuditMainData->audit_report_datetime)); ?>

                </td>
            </tr>
        </table>
        <table class="info-table">
            <tr>
                <td colspan="4" class="section-header">
                    Operating Management Details
                </td>
            </tr>
            <tr>
                <td class="label-cell"><?php echo e(__('common.company_name')); ?></td>
                <td class="value-cell">
                    <?php echo e(getCompanyname(isset($AuditMainData->audit_com_id) ? $AuditMainData->audit_com_id : '-')); ?></td>
                <td class="label-cell"><?php echo e(__('common.loc_name')); ?></td>
                <td class="value-cell">
                    <?php echo e(getLocationname(isset($AuditMainData->audit_spec_loc_id) ? $AuditMainData->audit_spec_loc_id : '-')); ?>

                </td>
            </tr>
            <tr>
                <td class="label-cell"><?php echo e(__('common.unit_name')); ?></td>
                <td class="full-value-cell" colspan="4">
                    <?php echo e(getUnitname(isset($AuditMainData->audit_loc_id) ? $AuditMainData->audit_loc_id : '-')); ?></td>
            </tr>
        </table>
        <table class="info-table">
            <tr>
                <td colspan="4" class="section-header">
                    Audit Details
                </td>
            </tr>
            <tr>
                <td class="label-cell">Audit ID</td>
                <td class="value-cell"> <?php echo e($AuditMainData->audit_id ? $AuditMainData->audit_id : '-'); ?></td>
                <td class="label-cell">Audit Type</td>
                <td class="value-cell">
                    <?php echo e(getAuditTypename(isset($AuditMainData->audit_type) ? $AuditMainData->audit_type : '-')); ?></td>
            </tr>
            <tr>
                <td class="label-cell">Standards</td>
                <td class="full-value-cell" colspan="4"><?php echo $AuditMainData->standards; ?></td>
            </tr>
            <tr>
                <td class="label-cell">Scope</td>
                <td class="full-value-cell" colspan="4"> <?php echo $AuditMainData->scope; ?></td>
            </tr>
            <tr>
                <td class="label-cell">Criteria</td>
                <td class="full-value-cell" colspan="4"> <?php echo $AuditMainData->criteria; ?></td>
            </tr>
            <tr>
                <td class="label-cell">Objective</td>
                <td class="full-value-cell" colspan="4"> <?php echo $AuditMainData->objective; ?></td>
            </tr>
        </table>
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($AatarCaData->audit_app_status > 1): ?>
            <table class="info-table">
                <thead>
                    <tr>
                        <th class="label-cell">S.No</th>
                        <th class="label-cell">Action Description</th>
                        <th class="label-cell">Date/Time</th>
                        <th class="label-cell">Attachments</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $log_data; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $log): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                        <?php
                            $matchingFiles = $image->where('fk_audit_main_id', $log->ca_log_id);
                            $rowSpan = max(1, $matchingFiles->count());
                        ?>
                        <tr>
                            <td rowspan="<?php echo e($rowSpan); ?>"
                               class="value-cell">
                                <?php echo e($index + 1); ?>

                            </td>
                            <td class="value-cell" rowspan="<?php echo e($rowSpan); ?>">
                                <?php echo e($log->fk_audit_ca_desc); ?>

                            </td>
                            <td rowspan="<?php echo e($rowSpan); ?>"
                               class="value-cell">
                                <?php echo e(Displaydateformat($log->fk_audit_ca_datetime)); ?>

                            </td>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($matchingFiles->count() > 0): ?>
                                <?php
                                    $firstFile = $matchingFiles->first();
                                    $ext = strtolower(pathinfo($firstFile->audit_file_path, PATHINFO_EXTENSION));
                                ?>
                                <td class="value-cell">
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(in_array($ext, ['jpg', 'jpeg', 'png', 'gif', 'bmp'])): ?>
                                        <img src="<?php echo e(asset( $firstFile->audit_file_path)); ?>" class="img-thumbnail"
                                            style="max-width: 100px; max-height: 100px;">
                                    <?php else: ?>
                                        <a href="<?php echo e(asset( $firstFile->audit_file_path)); ?>" target="_blank">
                                            View Document
                                        </a>
                                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                </td>
                            <?php else: ?>
                                <td class="label-cell">
                                    No attachments
                                </td>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </tr>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $matchingFiles->slice(1); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $file): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                            <?php
                                $ext = strtolower(pathinfo($file->audit_file_path, PATHINFO_EXTENSION));
                            ?>
                            <tr>
                                <td class="label-cell">
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(in_array($ext, ['jpg', 'jpeg', 'png', 'gif', 'bmp'])): ?>
                                        <img src="<?php echo e(asset( $file->audit_file_path)); ?>" class="img-thumbnail"
                                            style="max-width: 100px; max-height: 100px;">
                                    <?php else: ?>
                                        <a href="<?php echo e(asset( $file->audit_file_path)); ?>" target="_blank">
                                            View Document
                                        </a>
                                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                </td>
                            </tr>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                </tbody>
            </table>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($AatarCaData->audit_app_status == 3 || $AatarCaData->audit_app_status == 4): ?>
            <table class="info-table">
                <tr>
                    <td colspan="4" class="section-header">
                        Plant Head Approve Details
                    </td>
                </tr>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $PlantApprovalDetails; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $Plantdata): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                    <tr>
                        <td class="label-cell">Status</td>
                        <td class="value-cell">
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($Plantdata->approval_type_id == 3): ?>
                                <span class="badge bg-success" style="color: green;">Approved</span>
                            <?php else: ?>
                                <span class="badge bg-danger" style="color: red;">Rejected</span>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </td>
                        <td class="label-cell">Approved/Rejected Date & Time</td>
                        <td class="value-cell">
                            <?php echo e(Displaydatetimeformat($Plantdata->fk_uh_datetime) ?? '-'); ?>

                        </td>
                    </tr>
                    <tr>
                        <td class="label-cell">Approved/Rejected By</td>
                        <td class="value-cell"><?php echo e(getUsername($Plantdata->fk_uh_login_id) ?? '-'); ?></td>
                        <td class="label-cell">CA Assigned To</td>
                        <td class="value-cell"> <?php echo e(getUsername($Plantdata->fk_assigner_role_id) ?? '-'); ?></td>
                    </tr>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($Plantdata->approval_type_id == 4): ?>
                        <tr>
                            <td class="label-cell">Rejected for Reason</td>
                            <td class="full-value-cell" colspan="4"> <?php echo e($Plantdata->fk_uh_app_desc); ?></td>
                        </tr>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($Plantdata->approval_type_id == 3): ?>
                        <tr>
                            <td class="label-cell">Approved Reason</td>
                            <td class="full-value-cell" colspan="4"> <?php echo e($Plantdata->fk_uh_app_desc); ?></td>
                        </tr>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
            </table>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.layouts.pdf-layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp8.2\htdocs\NeoEHS_Laravel_Complete_Pack\resources\views\audit_management\atar\atar_pdf.blade.php ENDPATH**/ ?>