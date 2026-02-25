<?php $__env->startSection('title', 'Inspection Atar Report PDF'); ?>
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

    /* Evidence Image Layout for PDF */
    .image-grid {
        width: 100%;
        border-collapse: collapse;
    }

    .evidence-img {
        width: 160px;
        height: 120px;
        object-fit: contain;
        border: 1px solid #999;
        padding: 3px;
    }

    /* ================= PDF IMAGE GRID (ACTION LOG) ================= */

    .image-table {
        width: 100%;
        border-collapse: collapse;
    }

    .image-cell {
        width: 33%;
        padding: 6px;
        text-align: center;
        vertical-align: top;
        page-break-inside: avoid;
    }

    .pdf-image {
        width: 160px;
        height: 120px;
        object-fit: contain;
        border: 1px solid #999;
        padding: 4px;
        background: #fff;
    }
</style>
<?php $__env->startSection('pdf'); ?>
    <div style="width:100%;">
        <table style="width: 100%; border-collapse: collapse; margin-bottom: 20px;">
            <tr>
                <td class="section-header">
                    <?php echo e($insAtarData->insp_atar_uni_id ?? ''); ?>

                </td>
            </tr>
        </table>
        <table class="info-table">
            <tr>
                <td colspan="6" class="section-header">Basic Details</td>
            </tr>

            <tr>
                <td class="label">Atar ID</td>
                <td class="colon">:</td>
                <td class="value"><?php echo e($insAtarData->insp_atar_uni_id); ?></td>

                <td class="label">Reporter Name</td>
                <td class="colon">:</td>
                <td class="value"><?php echo e(getUsername($insAtarData->insp_reporter_id)); ?></td>
            </tr>

            <tr>
                <td class="label">Reporter's Designation</td>
                <td class="colon">:</td>
                <td class="value"><?php echo e(getDesignationname($insAtarData->insp_reporter_desg_id)); ?></td>

                <td class="label">Reported Date & Time</td>
                <td class="colon">:</td>
                <td class="value"><?php echo e(Displaydatetimeformat($insAtarData->insp_report_datetime)); ?></td>
            </tr>

            <tr>
                <td class="label">Company</td>
                <td class="colon">:</td>
                <td class="value">
                    <?php echo e(isset($insAtarData->insp_comp_id) ? getCompanyname($insAtarData->insp_comp_id) : '-'); ?>

                </td>

                <td class="label">Location Name</td>
                <td class="colon">:</td>
                <td class="value">
                    <?php echo e(isset($insAtarData->insp_area_id) ? getLocationname($insAtarData->insp_area_id) : '-'); ?>

                </td>
            </tr>

            <tr>
                <td class="label">Unit Name</td>
                <td class="colon">:</td>
                <td class="value">
                    <?php echo e(isset($insAtarData->insp_building_id) ? getUnitname($insAtarData->insp_building_id) : '-'); ?>

                </td>

                <td class="label">Department Name</td>
                <td class="colon">:</td>
                <td class="value">
                    <?php echo e(isset($insAtarData->insp_dept_id) ? getDepartment($insAtarData->insp_dept_id) : '-'); ?>

                </td>
            </tr>

            <tr>
                <td class="label">Project</td>
                <td class="colon">:</td>
                <td class="value">
                    <?php echo e(isset($insAtarData->insp_project_id) ? getProject($insAtarData->insp_project_id) : '-'); ?>

                </td>

                <td class="label">Category</td>
                <td class="colon">:</td>
                <td class="value"><?php echo e($inspectioncat); ?></td>
            </tr>

            <tr>
                <td class="label">Date of Inspection</td>
                <td class="colon">:</td>
                <td class="value"><?php echo e(Displaydateformat($insAtarData->insp_date)); ?></td>

                <td class="label">Risk Rating</td>
                <td class="colon">:</td>
                <td class="value"><?php echo e($risk_rating); ?></td>
            </tr>
        </table>
        <table class="info-table">
            <tr>
                <td colspan="6" class="section-header">Inspection Details</td>
            </tr>

            <tr>
                <td class="label">Items to be checked</td>
                <td class="colon">:</td>
                <td colspan="4" class="value">
                    <?php echo e($sub_category_data_name); ?>

                </td>
            </tr>

            <tr>
                <td class="label">Outcome</td>
                <td class="colon">:</td>
                <td colspan="4" class="value">
                    <?php echo e($insAtarData->insp_item_condition != '' ? $item_condition[$insAtarData->insp_item_condition] ?? '-' : '-'); ?>

                </td>
            </tr>

            <tr>
                <td class="label">Description</td>
                <td class="colon">:</td>
                <td colspan="4" class="value">
                    <?php echo e($insAtarData->insp_desc ?? '-'); ?>

                </td>
            </tr>

            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!empty($evidenceimg)): ?>
                <tr>
                    <td class="label">Evidence Images</td>
                    <td class="colon">:</td>
                    <td colspan="4" class="value">

                        <table class="image-grid">
                            <tr>
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $evidenceimg; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $attachmnt): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                                    <?php
                                        $filepath = $attachmnt->insp_file_path ?? '';
                                        $fileFullpath = url($filepath);
                                    ?>

                                    <td class="image-cell">
                                        <img src="<?php echo e($fileFullpath); ?>" class="evidence-img">
                                    </td>

                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($loop->iteration % 3 == 0): ?>
                            </tr>
                            <tr>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
            </tr>
        </table>

        </td>
        </tr>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

        </table>
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($insAtarData->insp_app_status >= 2): ?>

            <table class="info-table">
                <tr>
                    <td colspan="6" class="section-header">
                        Assign / Re-Assign Log Details
                    </td>
                </tr>

                <tr>
                    <td colspan="6" class="sub-header">
                        Assign Details
                    </td>
                </tr>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $obslogstatus; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $esclog): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                    <tr>
                        <td class="label">Assign By</td>
                        <td class="colon">:</td>
                        <td class="value">
                            <?php echo e(getUsername($esclog->fk_insp_supervisor_login_id)); ?>

                        </td>

                        <td class="label">Assigned Person's Role</td>
                        <td class="colon">:</td>
                        <td class="value">
                            <?php echo e(getUserRoleName($esclog->fk_insp_supervisor_login_id)); ?>

                        </td>
                    </tr>

                    <tr>
                        <td class="label">Assigned Person's Designation</td>
                        <td class="colon">:</td>
                        <td class="value">
                            <?php echo e(getDesignationname($esclog->fk_insp_supervisor_des_id)); ?>

                        </td>

                        <td class="label">Assigned Date & Time</td>
                        <td class="colon">:</td>
                        <td class="value">
                            <?php echo e(Displaydatetimeformat($esclog->created_at)); ?>

                        </td>
                    </tr>

                    <tr>
                        <td class="label">Assign To</td>
                        <td class="colon">:</td>
                        <td class="value">
                            <?php echo e(getEmployeename($esclog->fk_new_assigner_id)); ?>

                        </td>

                        <td class="label">Target Date for CA</td>
                        <td class="colon">:</td>
                        <td class="value">
                            <?php echo e(Displaydateformat($esclog->fk_insp_new_target_date)); ?>

                        </td>
                    </tr>

                    <tr>
                        <td class="label">Reason for Assign</td>
                        <td class="colon">:</td>
                        <td colspan="4" class="value">
                            <?php echo e(strip_tags($esclog->fk_insp_supervisor_desc)); ?>

                        </td>
                    </tr>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
            </table>

        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>


        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($insAtarData->insp_app_status >= 5 || $insAtarData->insp_app_status == 3): ?>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($obscastatus->isNotEmpty()): ?>

                <table class="info-table">
                    <tr>
                        <td colspan="6" class="section-header">
                            Action Taken Log Details
                        </td>
                    </tr>
                </table>

                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $obscastatus; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $status): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                    <table class="info-table" style="margin-top: 8px;">
                        <tbody>

                            <tr>
                                <td class="label">Assignee Name</td>
                                <td class="colon">:</td>
                                <td class="value">
                                    <?php echo e(getUsername($status->fk_insp_assigner_login_id)); ?>

                                </td>

                                <td class="label">Assignee Role</td>
                                <td class="colon">:</td>
                                <td class="value">
                                    <?php echo e(getUserRoleName($status->fk_insp_assigner_login_id)); ?>

                                </td>
                            </tr>

                            <tr>
                                <td class="label">Assignee Designation</td>
                                <td class="colon">:</td>
                                <td class="value">
                                    <?php echo e(getDesignationname($status->fk_insp_assigner_des_id)); ?>

                                </td>

                                <td class="label">Submitted Date</td>
                                <td class="colon">:</td>
                                <td class="value">
                                    <?php echo e(Displaydateformat($status->fk_insp_ca_datetime)); ?>

                                </td>
                            </tr>

                            <tr>
                                <td class="label">Description entered by Assignee</td>
                                <td class="colon">:</td>
                                <td colspan="4" class="value">
                                    <?php echo e($status->fk_insp_ca_desc); ?>

                                </td>
                            </tr>

                            <tr>
                                <td class="label">Uploaded Images</td>
                                <td class="colon">:</td>
                                <td colspan="4" class="value">

                                  <?php
                                    $filteredActionImages = $actionimage->where('fk_ca_log_id', $status->ca_log_id);
                                ?>

                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($filteredActionImages->isNotEmpty()): ?>
                                    <table class="image-table">
                                        <tr>
                                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $filteredActionImages; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $actimg): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                                                <?php
                                                    $filePath = $actimg->insp_file_path
                                                        ? asset('storage/' . $actimg->insp_file_path)
                                                        : asset('assets/images/photo.png');

                                                    $extension = strtolower(pathinfo($actimg->insp_file_path, PATHINFO_EXTENSION));
                                                    $imageExtensions = ['jpg', 'jpeg', 'png', 'gif', 'bmp', 'webp'];
                                                ?>

                                                <td class="image-cell">
                                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(in_array($extension, $imageExtensions)): ?>
                                                        <img src="<?php echo e($filePath); ?>" class="pdf-image">
                                                    <?php else: ?>
                                                        <a href="<?php echo e($filePath); ?>" target="_blank">View Document</a>
                                                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                                </td>
                                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                        </tr>
                                    </table>
                                <?php else: ?>
                                    <span>No images uploaded.</span>
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>


                                </td>
                            </tr>

                        </tbody>
                    </table>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($getObsApproval->isNotEmpty()): ?>

            <table class="info-table">
                <tr>
                    <td colspan="6" class="section-header">
                        EPC E&S Manager Approval Log Details
                    </td>
                </tr>
            </table>

            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $getObsApproval; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $approval): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                <table class="info-table" style="margin-top:8px;">
                    <tbody>

                        <tr>
                            <td class="label"><?php echo e(__('common.status')); ?></td>
                            <td class="colon">:</td>
                            <td class="value">
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($approval->approval_type_id == 1): ?>
                                    Approved
                                <?php else: ?>
                                    Rejected
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            </td>

                            <td class="label">Approved / Rejected Date &amp; Time</td>
                            <td class="colon">:</td>
                            <td class="value">
                                <?php echo e(Displaydatetimeformat($approval->approver_report_dt)); ?>

                            </td>
                        </tr>

                        <tr>
                            <td class="label">Approved / Rejected By</td>
                            <td class="colon">:</td>
                            <td class="value">
                                <?php echo e(getUsername($approval->approver_login_id)); ?>

                            </td>

                            <td class="label">CA Completed By</td>
                            <td class="colon">:</td>
                            <td class="value">
                                <?php echo e(getUsername($approval->fk_assigner_login_id)); ?>

                            </td>
                        </tr>

                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($approval->approval_type_id == 2): ?>
                            <tr>
                                <td class="label">Rejected for Reason</td>
                                <td class="colon">:</td>
                                <td colspan="4" class="value">
                                    <?php echo e($approval->fk_approver_rej_desc); ?>

                                </td>
                            </tr>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($approval->approval_type_id == 1): ?>
                            <tr>
                                <td class="label">Approved Reason</td>
                                <td class="colon">:</td>
                                <td colspan="4" class="value">
                                    <?php echo e($approval->fk_approver_app_desc); ?>

                                </td>
                            </tr>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                    </tbody>
                </table>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>



    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.layouts.pdf-layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp8.2\htdocs\NeoEHS_Laravel_Complete_Pack\resources\views\inspection\monthly_inspection\action_atar_pdf.blade.php ENDPATH**/ ?>