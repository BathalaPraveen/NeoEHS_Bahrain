<?php $__env->startSection('title', 'Observation PDF'); ?>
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
        align-items: center!important;
        justify-content: center!important;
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
                OBSERVATION DETAILS - <?php echo e($observationData->obs_id); ?>

            </td>
        </tr>
    </table>

    
    <table class="info-table">
        <tr>
            <td colspan="4" class="section-header">
                Basic Details
            </td>
        </tr>

        <tr>
            <td class="label-cell">Observation ID</td>
            <td class="value-cell"><?php echo e($observationData->obs_id); ?></td>
            <td class="label-cell">Reporter Name</td>
            <td class="value-cell"><?php echo e(getUsername($observationData->obs_reporter_id)); ?></td>
        </tr>

        <tr>
            <td class="label-cell">Reporter's Designation</td>
            <td class="value-cell"><?php echo e(getUserdesignation($observationData->obs_reporter_desg_id)); ?></td>
            <td class="label-cell">Reported Date and Time</td>
            <td class="value-cell"><?php echo e(Displaydatetimeformat($observationData->obs_report_datetime)); ?></td>
        </tr>

        <tr>
            <td class="label-cell">Company</td>
            <td class="value-cell"><?php echo e(getCompanyname(isset($observationData->obs_comp_id) ? $observationData->obs_comp_id : '-')); ?></td>
            <td class="label-cell">Location Name</td>
            <td class="value-cell"><?php echo e(getLocationname(isset($observationData->obs_area_id) ? $observationData->obs_area_id : '-')); ?></td>
        </tr>

        <tr>
            <td class="label-cell">Unit Name</td>
            <td class="value-cell"><?php echo e(getUnitname(isset($observationData->obs_building_id) ? $observationData->obs_building_id : '-')); ?></td>
            <td class="label-cell">Department Name</td>
            <td class="value-cell"><?php echo e(getDepartment(isset($observationData->obs_dept_id) ? $observationData->obs_dept_id : '-')); ?></td>
        </tr>

        <tr>
            <td class="label-cell">Project</td>
            <td class="value-cell"><?php echo e($observationData->obs_project_id); ?></td>
            <td class="label-cell">HSE Category</td>
            <td class="value-cell"><?php echo e($observationcat); ?></td>
        </tr>

        <tr>
            <td class="label-cell">Observation Type</td>
            <td class="value-cell"><?php echo e($observationtype); ?></td>
            <td class="label-cell">Date of Observation</td>
            <td class="value-cell"><?php echo e($observationData->obs_date ? Displaydateformat($observationData->obs_date) : ''); ?></td>
        </tr>

        <tr>
            <td class="label-cell">Risk Rating</td>
            <td class="value-cell"><?php echo e($risk_rating); ?></td>
            <td class="label-cell">Observation Description</td>
            <td class="full-value-cell" colspan="3"><?php echo $observationData->obs_desc; ?></td>
        </tr>

       <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($image->isNotEmpty()): ?>
<tr>
    <td class="label-cell">Uploaded Files</td>
    <td class="full-value-cell" colspan="3">

        <div style="display:flex;flex-wrap:wrap;gap:15px;margin-top:5px;">

            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $image; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $images): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                <?php
                    $fileFullpath = asset('/' . $images->obs_file_path);
                    $fileExt = strtolower(pathinfo($images->obs_file_path, PATHINFO_EXTENSION));
                    $isImage = in_array($fileExt, ['jpg','jpeg','png','gif','webp']);
                ?>

                
                <div style="text-align:center;">

                    
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($isImage): ?>
                        <div style="width:150px;height:120px;border:1px solid #ddd;overflow:hidden;
                                display:flex;align-items:center;justify-content:center;margin-bottom:5px;">
                            <img src="<?php echo e($fileFullpath); ?>" style="max-width:140px;max-height:110px;object-fit:contain;">
                        </div>
                    <?php else: ?>
                        
                        <div style="width:150px;height:120px;border:1px solid #ddd;display:flex;
                                align-items:center;justify-content:center;font-size:14px;font-weight:bold;">
                           <a href="<?php echo e($fileFullpath); ?>" download style="
                        display:inline-block;
                        padding:6px 10px;
                        background:#007bff;
                        color:#fff;
                        border-radius:5px;
                        text-decoration:none;
                        font-size:12px;">
                     Document
                    </a>
                        </div>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                    

                </div>

            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>

        </div>
    </td>
</tr>
<?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

    </table>

    
    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($observationData && $observationData->obs_app_status >= 2 && $obslogstatus && $obslogstatus->isNotEmpty()): ?>
    <table class="info-table">
        <tr>
            <td colspan="4" class="section-header">
                Assign / Re-Assign Log Details
            </td>
        </tr>

        <tr>
            <td colspan="4" class="sub-header">
                Assign Details
            </td>
        </tr>

        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $obslogstatus; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $log): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
        <tr>
            <td class="label-cell">Assigned By</td>
            <td class="value-cell"><?php echo e(getUsername($log->fk_obs_supervisor_login_id)); ?></td>
            <td class="label-cell">Assigned Person's Role</td>
            <td class="value-cell"><?php echo e(getUsername($log->fk_obs_supervisor_login_id)); ?></td>
        </tr>

        <tr>
            <td class="label-cell">Assigned Person's Designation</td>
            <td class="value-cell"><?php echo e(getUserdesignation($log->fk_obs_supervisor_des_id)); ?></td>
            <td class="label-cell">Assigned Date & Time</td>
            <td class="value-cell"><?php echo e(Displaydatetimeformat($log->created_at)); ?></td>
        </tr>

        <tr>
            <td class="label-cell">Assigned To</td>
            <td class="value-cell"><?php echo e(getEmployeename($log->fk_new_assigner_id)); ?></td>
            <td class="label-cell">Target Date for CA</td>
            <td class="value-cell"><?php echo e(Displaydateformat($log->fk_obs_new_target_date)); ?></td>
        </tr>

        <tr>
            <td class="label-cell">Reason for Assign</td>
            <td class="full-value-cell" colspan="3"><?php echo $log->fk_obs_supervisor_desc; ?></td>
        </tr>
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
    </table>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

    
    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($observationData->obs_app_status >= 5 || $observationData->obs_app_status == 3): ?>
    <table class="info-table">
        <tr>
            <td colspan="4" class="section-header">
                Action Taken Log Details
            </td>
        </tr>

        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $obscastatus; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $status): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!$loop->first): ?>
        <tr>
            <td colspan="4" style="border: none; height: 15px;"></td>
        </tr>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

        <tr>
            <td class="label-cell">Assignee Name</td>
            <td class="value-cell"><?php echo e(getUsername($status->fk_obs_assigner_login_id)); ?></td>
            <td class="label-cell">Assignee Role</td>
            <td class="value-cell"><?php echo e(getUsername($status->fk_obs_assigner_role_id)); ?></td>
        </tr>

        <tr>
            <td class="label-cell">Assignee Designation</td>
            <td class="value-cell"><?php echo e(getUserdesignation($status->fk_obs_assigner_des_id)); ?></td>
            <td class="label-cell">Submitted Date</td>
            <td class="value-cell"><?php echo e(Displaydateformat($status->fk_obs_ca_datetime)); ?></td>
        </tr>

        <tr>
            <td class="label-cell">Description entered by Assignee</td>
            <td class="full-value-cell" colspan="3"><?php echo e($status->fk_obs_ca_desc); ?></td>
        </tr>

        <?php
            $filteredImages = $actionimage->where('fk_ca_log_id', $status->ca_log_id);
        ?>

       <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($filteredImages->isNotEmpty()): ?>
<tr>
    <td class="label-cell">Uploaded Files</td>
    <td class="full-value-cell" colspan="3">

        <div class="image-gallery" style="display:flex;flex-wrap:wrap;gap:15px;margin-top:5px;">

            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $filteredImages; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $actimg): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>

                <?php
                    $filePath = $actimg->obs_file_path ?? '';
                    $fileFullpath = !empty($filePath)
                        ? asset('/' . $filePath)
                        : asset('assets/images/photo.png');

                    $ext = strtolower(pathinfo($filePath, PATHINFO_EXTENSION));
                    $isImage = in_array($ext, ['jpg','jpeg','png','gif','webp']);
                ?>

                <div class="text-center">

                    
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!empty($filePath)): ?>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($isImage): ?>
                            <div style="width:150px;height:120px;border:1px solid #ddd;overflow:hidden;
                                    display:flex;align-items:center;justify-content:center;margin-bottom:5px;">
                                <img src="<?php echo e($fileFullpath); ?>" alt="Action Image"
                                 style="max-width:140px;max-height:110px;object-fit:contain;">
                            </div>
                        <?php else: ?>
                            <div style="width:150px;height:120px;border:1px solid #ddd;display:flex;
                                    align-items:center;justify-content:center;font-size:14px;font-weight:bold;">
                                 <a href="<?php echo e($fileFullpath); ?>" download
                       style="display:inline-block;margin-top:6px;padding:6px 12px;
                              background:#007bff;color:#fff;text-decoration:none;
                              font-size:12px;border-radius:4px;">
                         Document
                    </a>
                            </div>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    <?php else: ?>
                        
                        <div style="width:150px;height:120px;border:1px solid #ddd;display:flex;
                                align-items:center;justify-content:center;">
                            <img src="<?php echo e($fileFullpath); ?>" alt="No Image"
                             style="max-width:130px; max-height:110px; object-fit:contain;">
                        </div>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                </div>

            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>

        </div>
    </td>
</tr>
<?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
    </table>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

    
    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($observationData->obs_app_status == 9 || $observationData->obs_app_status == 7 || $observationData->obs_app_status == 3): ?>
    <table class="info-table">
        <tr>
            <td colspan="4" class="section-header">
                EPC E&S Manager Approval Log Details
            </td>
        </tr>

        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $getObsApproval; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $approval): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!$loop->first): ?>
        <tr>
            <td colspan="4" style="border: none; height: 15px;"></td>
        </tr>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

        <tr>
            <td class="label-cell">Status</td>
            <td class="value-cell">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($approval->approval_type_id == 1): ?>
                    <span class="status-approved">Approved</span>
                <?php else: ?>
                    <span class="status-rejected">Rejected</span>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </td>
            <td class="label-cell">Approved/Rejected Date & Time</td>
            <td class="value-cell"><?php echo e(Displaydatetimeformat($approval->approver_report_dt)); ?></td>
        </tr>

        <tr>
            <td class="label-cell">Approved/Rejected By</td>
            <td class="value-cell"><?php echo e(getUsername($approval->approver_login_id)); ?></td>
            <td class="label-cell">CA Completed By</td>
            <td class="value-cell"><?php echo e(getUsername($approval->fk_assigner_login_id)); ?></td>
        </tr>

        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($approval->approval_type_id == 2): ?>
        <tr>
            <td class="label-cell">Rejected for Reason</td>
            <td class="full-value-cell" colspan="3"><?php echo e($approval->fk_approver_rej_desc); ?></td>
        </tr>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($approval->approval_type_id == 1): ?>
        <tr>
            <td class="label-cell">Approved Reason</td>
            <td class="full-value-cell" colspan="3"><?php echo e($approval->fk_approver_app_desc); ?></td>
        </tr>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
    </table>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

    
    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($observationData->obs_app_status == 3 || $observationData->obs_app_status == 10): ?>
    <table class="info-table">
        <tr>
            <td colspan="4" class="section-header">
                PC/OE - HSSE Manager Approval Log Details
            </td>
        </tr>

        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $getObsfinalApproval; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $finalapproval): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!$loop->first): ?>
        <tr>
            <td colspan="4" style="border: none; height: 15px;"></td>
        </tr>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

        <tr>
            <td class="label-cell">Status</td>
            <td class="value-cell">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($finalapproval->approval_type_id == 3): ?>
                    <span class="status-approved">Approved</span>
                <?php else: ?>
                    <span class="status-rejected">Rejected</span>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </td>
            <td class="label-cell">Approved/Rejected Date & Time</td>
            <td class="value-cell"><?php echo e(Displaydatetimeformat($finalapproval->approver_report_dt)); ?></td>
        </tr>

        <tr>
            <td class="label-cell">Approved/Rejected By</td>
            <td class="value-cell"><?php echo e(getUsername($finalapproval->approver_login_id)); ?></td>
            <td class="label-cell">CA Completed By</td>
            <td class="value-cell"><?php echo e(getUsername($finalapproval->fk_assigner_login_id)); ?></td>
        </tr>

        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($finalapproval->approval_type_id == 4): ?>
        <tr>
            <td class="label-cell">Rejected for Reason</td>
            <td class="full-value-cell" colspan="3"><?php echo e($finalapproval->fk_approver_rej_desc); ?></td>
        </tr>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($finalapproval->approval_type_id == 3): ?>
        <tr>
            <td class="label-cell">Approved Reason</td>
            <td class="full-value-cell" colspan="3"><?php echo e($finalapproval->fk_approver_app_desc); ?></td>
        </tr>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
    </table>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.layouts.pdf-layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp8.2\htdocs\NeoEHS_Laravel_Complete_Pack\resources\views\admin\observation\action_pdf.blade.php ENDPATH**/ ?>