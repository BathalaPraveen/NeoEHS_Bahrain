<?php $__env->startSection('title', 'View Hira'); ?>
<?php $__env->startSection('pageurl', admin_url('hira/list')); ?>

<?php $__env->startSection('content'); ?>

<?php $__env->startPush('style'); ?>
<style>
    .container-bg {
        background-color: #c8dcf0;
        padding: 12px 15px;
        border-radius: 5px;
        margin-bottom: 20px;
        border-left: 4px solid #203669;
    }

    .container-bg h5 {
        margin: 0;
        color: #203669;
        font-weight: 600;
    }

    .view-data-card {
        border: 1px solid #dee2e6;
        border-radius: 8px;
        margin-bottom: 20px;
        overflow: hidden;
    }

    .view-data-header {
        background: #203669;
        color: white;
        padding: 12px 20px;
        font-weight: 600;
    }

    .view-data-body {
        padding: 20px;
    }

    .form-input {
        margin-bottom: 15px;
    }

    .form-input label {
        font-weight: 500;
        color: #495057;
        margin-bottom: 5px;
        display: block;
    }

    .form-input .view-data {
        padding: 8px 12px;
        background-color: #f8f9fa;
        border-radius: 4px;
        border: 1px solid #e9ecef;
        min-height: 38px;
        display: flex;
        align-items: center;
    }

    .image-gallery {
        display: flex;
        flex-wrap: wrap;
        gap: 15px;
        margin-top: 10px;
    }

    .image-thumbnail {
        width: 200px;
        height: 150px;
        border: 1px solid #dee2e6;
        border-radius: 5px;
        overflow: hidden;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .image-thumbnail img {
        max-width: 100%;
        max-height: 100%;
        object-fit: cover;
    }

    .badge {
        padding: 5px 10px;
        border-radius: 4px;
        font-size: 12px;
        font-weight: 500;
    }

    .table-responsive {
        margin-top: 10px;
    }

    .table-bordered {
        border: 1px solid #dee2e6;
    }

    .table-bordered th,
    .table-bordered td {
        border: 1px solid #dee2e6;
        padding: 10px;
        vertical-align: middle;
    }

    .btn-submit-section {
        background: #f8f9fa;
        padding: 20px;
        border-top: 1px solid #dee2e6;
        text-align: right;
        margin-top: 20px;
    }

    .log-section {
        background-color: #f8f9fa;
        padding: 15px;
        border-radius: 5px;
        margin-bottom: 15px;
    }

    .log-section:not(:first-child) {
        margin-top: 20px;
    }
</style>
<?php $__env->stopPush(); ?>
<div class="main-content app-content">
    <div class="container-fluid">
        <!--breadcrumb-->
        <div class="card page-breadcrumb d-none d-sm-flex p-2 mb-3">
            <div class="">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb mb-0 p-0">
                        <li class="breadcrumb-item">
                            <a href="<?php echo e(admin_url('home')); ?>"><i class="bx bx-home-alt"></i></a>
                        </li>
                        <li class="breadcrumb-item" aria-current="page">Hira Management</li>
                        <li class="breadcrumb-item active" aria-current="page">Hira View</li>
                    </ol>
                </nav>
            </div>
        </div>
        <!--end breadcrumb-->

        <div class="row">
            <div class="col">
                <div class="card mainCard">
                    <div class="card border-top border-0 border-4 border-primary">
                        <div class="card-body">
                            <div class="card-header">
                                <div class="d-lg-flex align-items-center gap-3">
                                    <div class="position-relative">
                                        <h5 class="card-title">Hira View</h5>
                                    </div>
                                    <div class="ms-auto">
                                        <?php if (isset($component)) { $__componentOriginalac7f69088198ba705a69e62a8d0c30a0 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalac7f69088198ba705a69e62a8d0c30a0 = $attributes; } ?>
<?php $component = App\View\Components\ButtonBack::resolve(['href' => ''.e(admin_url('hira/list')).''] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('button-back'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\ButtonBack::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>
 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalac7f69088198ba705a69e62a8d0c30a0)): ?>
<?php $attributes = $__attributesOriginalac7f69088198ba705a69e62a8d0c30a0; ?>
<?php unset($__attributesOriginalac7f69088198ba705a69e62a8d0c30a0); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalac7f69088198ba705a69e62a8d0c30a0)): ?>
<?php $component = $__componentOriginalac7f69088198ba705a69e62a8d0c30a0; ?>
<?php unset($__componentOriginalac7f69088198ba705a69e62a8d0c30a0); ?>
<?php endif; ?>
                                    </div>
                                </div>
                            </div>
                            <hr />

                            <?php

                                $url = '';

                                 if (
                                    (in_array((int) $user_type, $hira_permission['view_ad']) ||
                                        in_array((int) $user_type, $hira_permission['view_supadmin']) || $hiraData->review_by == Auth::user()->id) &&
                                        ($hiraData->hirarc_flow_status == 2)){
                                          $url = 'hira/add/saveApproveDetails';
                                        }

                                 if (
                                    (in_array((int) $user_type, $hira_permission['view_ad']) || in_array((int) $user_type, $hira_permission['view_supadmin']) || in_array((int) $user_type, $hira_permission['verifier'])) && ($hiraData->hirarc_flow_status == 3)){
                                          $url = 'hira/add/saveFinalApproveDetails';
                                        }
                            ?>
                            <form method="POST" id="HiraView" action="<?php echo e(admin_url($url)); ?>" enctype="multipart/form-data">
                                <?php echo csrf_field(); ?>
                                <input type="hidden" id="main_auto_id" name="main_auto_id" value="<?php echo e($hiraData->main_auto_id); ?>">
                                <input type="hidden" id="reporter_id" name="reporter_id" value="<?php echo e($hiraData->reporter_id); ?>">

                                <!-- Basic Details Section -->
                                <div class="p-4 border rounded" style="margin-bottom:20px;">
                                    <div class="container-bg">
                                        <h5>Basic Details</h5>
                                    </div>
                                    <div class="row g-3">
                                        <div class="col-md-4 form-input">
                                            <label class="form-label">Hira ID</label>
                                            <div class="view-data"><?php echo e($hiraData->hirarc_unique_id); ?></div>
                                        </div>
                                        <div class="col-md-4 form-input">
                                            <label class="form-label">Reporter Name</label>
                                            <div class="view-data"><?php echo e(getUsername($hiraData->reporter_id)); ?></div>
                                        </div>
                                        <div class="col-md-4 form-input">
                                            <label class="form-label">Reporter's Designation</label>
                                            <div class="view-data"><?php echo e(getUserdesignation($hiraData->reporter_designation)); ?></div>
                                        </div>
                                        <div class="col-md-4 form-input">
                                            <label class="form-label">Reported Date and Time</label>
                                            <div class="view-data"><?php echo e(Displaydatetimeformat($hiraData->reported_datetime)); ?></div>
                                        </div>
                                        <div class="col-md-4 form-input">
                                            <label class="form-label">Company Name</label>
                                            <div class="view-data"><?php echo e(getCompanyname(isset($hiraData->fk_company_id) ? $hiraData->fk_company_id : '-')); ?></div>
                                        </div>
                                        <div class="col-md-4 form-input">
                                            <label class="form-label">Location</label>
                                            <div class="view-data"><?php echo e(getLocationname(isset($hiraData->fk_location_id) ? $hiraData->fk_location_id : '-')); ?></div>
                                        </div>
                                        <div class="col-md-4 form-input">
                                            <label class="form-label">Unit Name</label>
                                            <div class="view-data"><?php echo e(getUnitname(isset($hiraData->fk_unit_id) ? $hiraData->fk_unit_id : '-')); ?></div>
                                        </div>
                                        <div class="col-md-4 form-input">
                                            <label class="form-label">Department</label>
                                            <div class="view-data"><?php echo e(getDepartment(isset($hiraData->fk_department_id) ? $hiraData->fk_department_id : '-')); ?></div>
                                        </div>
                                        <div class="col-md-4 form-input">
                                            <label class="form-label">Project</label>
                                            <div class="view-data"><?php echo e(getProjectname(isset($hiraData->fk_project_id) ? $hiraData->fk_project_id : '-')); ?></div>
                                        </div>
                                        <div class="col-md-4 form-input">
                                            <label class="form-label">Doc No</label>
                                            <div class="view-data"><?php echo e($hiraData->hira_no); ?></div>
                                        </div>
                                        <div class="col-md-4 form-input">
                                            <label class="form-label">Review By</label>
                                            <div class="view-data"><?php echo e(getUsername($hiraData->review_by)); ?></div>
                                        </div>
                                        <div class="col-md-12 form-input">
                                            <label class="form-label">Activity Details</label>
                                            <div class="view-data" style="min-height: 100px;"><?php echo $hiraData->activity_details; ?></div>
                                        </div>
                                         <div class="col-md-4 form-input">
                                            <label class="form-label">Issue No</label>
                                            <div class="view-data"><?php echo e($hiraData->hira_issue_no); ?></div>
                                        </div>
                                         <div class="col-md-4 form-input">
                                            <label class="form-label">Issue Date</label>
                                             <div class="view-data"><?php echo e($hiraData->hira_issue_date ? Displaydateformat($hiraData->hira_issue_date) : ''); ?></div>
                                        </div>
                                          <div class="col-md-4 form-input">
                                            <label class="form-label">Revision No</label>
                                            <div class="view-data"><?php echo e($hiraData->hira_issue_no); ?></div>
                                        </div>
                                          <div class="col-md-4 form-input">
                                            <label class="form-label">Revision Date</label>
                                             <div class="view-data"><?php echo e($hiraData->hira_revision_date ? Displaydateformat($hiraData->hira_revision_date) : ''); ?></div>
                                        </div>
                                    </div>


                                </div>
                                

                                <div class="p-2 border rounded" style="margin-bottom:20px;">

                                    <div class="table-responsive risk-table-wrapper mt-3">
                                        <table class="table table-bordered table-nowrap" id="risk_view_table">
                                            <thead class="table-light"  style="background-color: #c8dcf0;">
                                                <tr>
                                                    <th>HIRA No</th>
                                                    <th>Department</th>
                                                    <th>Activity</th>
                                                    <th>Hazard</th>
                                                    <th>S</th>
                                                    <th>L</th>
                                                    <th>RR</th>
                                                    <th>Risk Level</th>
                                                    <th>Latest Action</th>
                                                    <th>Required Action</th>
                                                    <th>Status</th>
                                                    <th>Recommendation (ATAR)</th>
                                                    <th>Send to ATAR</th>
                                                </tr>
                                            </thead>

                                            <tbody>
                                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $risks; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $risk): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                                                    <tr>
                                                        <td><?php echo e($risk->hira_sub_num ?? '-'); ?></td>

                                                        <td>
                                                            <?php echo e(getDepartment(isset($risk->fk_dept_id) ? $risk->fk_dept_id : '-')); ?>

                                                        </td>
                                                        <td><?php echo e($risk->aps_details ?? '-'); ?></td>

                                                        <td>
                                                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!empty($risk->hazards) && count($risk->hazards)): ?>
                                                                <ul class="mb-0 ps-3">
                                                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $risk->hazards; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $hz): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                                                                        <li><?php echo e($hz->hazard_name); ?></li>
                                                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                                                </ul>
                                                            <?php else: ?>
                                                                -
                                                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                                        </td>
                                                        <td><?php echo e($risk->severity ?? '-'); ?></td>
                                                        <td><?php echo e($risk->likelihood ?? '-'); ?></td>
                                                        <td><?php echo e($risk->fk_risk_rate ?? '-'); ?></td>
                                                        <td>
                                                            <div class="d-flex align-items-center gap-2">
                                                                <div style="width:35px;height:18px;border:1px solid #ddd;background:<?php echo e($risk->fk_risk_level_col_code ?? '#fff'); ?>"></div>
                                                                <span><?php echo e($risk->fk_risk_level_col_code ?? ''); ?></span>
                                                            </div>
                                                        </td>
                                                        <td>
                                                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!empty($risk->latestActions) && count($risk->latestActions)): ?>
                                                                <ul class="mb-0 ps-3">
                                                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $risk->latestActions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $la): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                                                                        <li><?php echo e($la->cause_name); ?></li>
                                                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                                                </ul>
                                                            <?php else: ?>
                                                                -
                                                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                                        </td>
                                                        <td>
                                                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!empty($risk->requiredActions) && count($risk->requiredActions)): ?>
                                                                <ul class="mb-0 ps-3">
                                                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $risk->requiredActions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $ra): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                                                                        <li><?php echo e($ra->control_name); ?></li>
                                                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                                                </ul>
                                                            <?php else: ?>
                                                                -
                                                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                                        </td>
                                                        <td>
                                                            
                                                            <?php echo e($statusDatas[$risk->fk_haz_type_id] ?? $risk->fk_haz_type_id ?? '-'); ?>

                                                        </td>

                                                        <td>
                                                            <?php echo e($RecoCntrlDatas[$risk->recommened_control] ?? '-'); ?>


                                                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if((int)($risk->recommened_control ?? 0) === 2 && !empty($risk->recommened_control_text)): ?>
                                                                <div class="mt-1">
                                                                    <strong><?php echo e($risk->recommened_control_text); ?></strong>
                                                                </div>
                                                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                                        </td>
                                                        <td>
                                                            
                                                            <?php echo e($atarStatus[$risk->risk_pro_end_status] ?? $risk->risk_pro_end_status ?? '-'); ?>

                                                        </td>
                                                    </tr>
                                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                                    <tr>
                                                        <td colspan="12" class="text-center">No risk records found.</td>
                                                    </tr>
                                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>


                                   <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($approvolData->isNotEmpty()): ?>
                                <div class="p-4 border rounded" style="margin-bottom:20px;">
                                    <div class="container-bg">
                                        <h5>Plant Head Approval</h5>
                                    </div>
                                    <div class="log-section">
                                        <div class="container-bg" style="background-color: #ffc107; border-left-color: #ff9800;">
                                            <h5>Approval Details</h5>
                                        </div>
                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $approvolData; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $log): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                                        <div class="row g-3">
                                            <div class="col-md-4 form-input">
                                                <label class="form-label">Approved/Reject By</label>
                                                <div class="view-data"><?php echo e(getUsername($log->exec_login_id)); ?></div>
                                            </div>
                                            <div class="col-md-4 form-input">
                                                <label class="form-label">Approved/Reject Role By</label>
                                                <div class="view-data"><?php echo e(getRoleName($log->exec_role_id)); ?></div>
                                            </div>
                                            <div class="col-md-4 form-input">
                                                <label class="form-label">Approved/Reject Designation By</label>
                                                <div class="view-data"><?php echo e(getUserdesignation($log->exec_des_id)); ?></div>
                                            </div>
                                            <div class="col-md-4 form-input">
                                                <label class="form-label">Approved/Rejected Date & Time</label>
                                                <div class="view-data"><?php echo e(Displaydatetimeformat($log->exec_report_dt)); ?></div>
                                            </div>
                                            <div class="col-md-4 form-input">
                                                <label class="form-label">Approved/Rejected Status</label>
                                                <div class="view-data"> <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($log->hir_type_id == 2): ?>
                                                    <span class="badge bg-success">Approved</span>
                                                <?php else: ?>
                                                    <span class="badge bg-danger">Rejected</span>
                                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?> </div>
                                            </div>
                                            <div class="col-md-12 form-input">
                                                <label class="form-label">Reason</label>
                                                <div class="view-data"><?php echo $log->reason; ?></div>
                                            </div>
                                        </div>
                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                    </div>
                                </div>
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                             <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($finalapprovaldata->isNotEmpty()): ?>
                                <div class="p-4 border rounded" style="margin-bottom:20px;">
                                    <div class="container-bg">
                                        <h5>Final Approval</h5>
                                    </div>
                                    <div class="log-section">
                                        <div class="container-bg" style="background-color: #ffc107; border-left-color: #ff9800;">
                                            <h5>Approval Details</h5>
                                        </div>
                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $finalapprovaldata; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $log): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                                        <div class="row g-3">
                                            <div class="col-md-4 form-input">
                                                <label class="form-label">Approved/Reject By</label>
                                                <div class="view-data"><?php echo e(getUsername($log->exec_login_id)); ?></div>
                                            </div>
                                            <div class="col-md-4 form-input">
                                                <label class="form-label">Approved/Reject Role By</label>
                                                <div class="view-data"><?php echo e(getRoleName($log->exec_role_id)); ?></div>
                                            </div>
                                            <div class="col-md-4 form-input">
                                                <label class="form-label">Approved/Reject Designation By</label>
                                                <div class="view-data"><?php echo e(getUserdesignation($log->exec_des_id)); ?></div>
                                            </div>
                                            <div class="col-md-4 form-input">
                                                <label class="form-label">Approved/Rejected Date & Time</label>
                                                <div class="view-data"><?php echo e(Displaydatetimeformat($log->exec_report_dt)); ?></div>
                                            </div>
                                             <div class="col-md-4 form-input">
                                                <label class="form-label">Approved/Rejected Status</label>
                                                <div class="view-data"> <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($log->hir_type_id == 4): ?>
                                                    <span class="badge bg-success">Approved</span>
                                                <?php else: ?>
                                                    <span class="badge bg-danger">Rejected</span>
                                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?> </div>
                                            </div>
                                            <div class="col-md-12 form-input">
                                                <label class="form-label">Reason</label>
                                                <div class="view-data"><?php echo $log->reason; ?></div>
                                            </div>
                                        </div>
                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                    </div>
                                </div>
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                                          <!-- Approve 1 -->
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(
                                    (in_array((int) $user_type, $hira_permission['view_ad']) ||
                                        in_array((int) $user_type, $hira_permission['view_supadmin']) || $hiraData->review_by == Auth::user()->id) &&
                                        ($hiraData->hirarc_flow_status == 2)): ?>

                                <div class="p-4 border rounded" style="margin-bottom:20px;">
                                    <div class="container-bg">
                                        <h5>Reviewer Approval</h5>
                                    </div>
                                    <div class="row g-3">
                                        <div class="col-md-4 form-input">
                                            <label class="form-label">Name</label>
                                            <input type="text" readonly name="so_name" id='so_name' class="form-control" value="<?php echo e(getUsername(Auth::user()->id)); ?>">
                                            <input type="hidden" id="fk_hira_so_login_id" name="fk_hira_so_login_id" value="<?php echo e(Auth::user()->id); ?>">
                                        </div>
                                        <div class="col-md-4 form-input">
                                            <label class="form-label">Designation</label>
                                            <input type="text" readonly name="so_desg_name" id='hira_by_des' class="form-control" value="<?php echo e(getUserdesignation(Auth::user()->designation_id)); ?>">
                                            <input type="hidden" id="fk_hira_des_id" name="fk_hira_des_id" value="<?php echo e(Auth::user()->designation_id); ?>">
                                        </div>
                                        <div class="col-md-4 form-input">
                                            <label class="form-label">Date and Time</label>
                                            <input type="text" id="fk_hira_so_datetime" name="fk_hira_so_datetime" value="<?php echo e(Displaydatetimeformat(now())); ?>" disabled class="form-control datepicker">
                                            <input type="hidden" id="fk_hira_so_role_id" name="fk_hira_so_role_id" value="<?php echo e(Auth::user()->role); ?>">
                                        </div>
                                        <div class="col-md-12 form-input">
                                            <label class="form-label require">Reason</label>
                                            <textarea id="hira_approval_reason" class="form-control" name='hira_approval_reason' rows="4" cols="4"></textarea>
                                            <span class="text-danger other_cert_start_date_error" style="font-size: 12px;"></span>
                                        </div>
                                    </div>

                                    <div class="btn-submit-section">
                                        <input type="submit" class="btn btn-success" name="approve" value="Approve" />
                                        <input type="submit" class="btn btn-danger" name="reject" value="Reject" />
                                    </div>
                                </div>
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                          <!-- Approve 2 -->
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(
                                    (in_array((int) $user_type, $hira_permission['view_ad']) ||
                                        in_array((int) $user_type, $hira_permission['view_supadmin']) || in_array((int) $user_type, $hira_permission['verifier'])) &&
                                        ($hiraData->hirarc_flow_status == 3)): ?>

                                <div class="p-4 border rounded" style="margin-bottom:20px;">
                                    <div class="container-bg">
                                        <h5>Verifier Approval</h5>
                                    </div>
                                    <div class="row g-3">
                                        <div class="col-md-4 form-input">
                                            <label class="form-label">Name</label>
                                            <input type="text" readonly name="so_name" id='so_name' class="form-control" value="<?php echo e(getUsername(Auth::user()->id)); ?>">
                                            <input type="hidden" id="fk_hira_so_login_id" name="fk_hira_so_login_id" value="<?php echo e(Auth::user()->id); ?>">
                                        </div>
                                        <div class="col-md-4 form-input">
                                            <label class="form-label">Designation</label>
                                            <input type="text" readonly name="so_desg_name" id='hira_by_des' class="form-control" value="<?php echo e(getUserdesignation(Auth::user()->designation_id)); ?>">
                                            <input type="hidden" id="fk_hira_des_id" name="fk_hira_des_id" value="<?php echo e(Auth::user()->designation_id); ?>">
                                        </div>
                                        <div class="col-md-4 form-input">
                                            <label class="form-label">Date and Time</label>
                                            <input type="text" id="fk_hira_so_datetime" name="fk_hira_so_datetime" value="<?php echo e(Displaydatetimeformat(now())); ?>" disabled class="form-control datepicker">
                                            <input type="hidden" id="fk_hira_so_role_id" name="fk_hira_so_role_id" value="<?php echo e(Auth::user()->role); ?>">
                                        </div>
                                        <div class="col-md-12 form-input">
                                            <label class="form-label require">Reason</label>
                                            <textarea id="hira_approval_reason" class="form-control" name='hira_approval_reason' rows="4" cols="4"></textarea>
                                            <span class="text-danger other_cert_start_date_error" style="font-size: 12px;"></span>
                                        </div>
                                    </div>

                                    <div class="btn-submit-section">
                                        <input type="submit" class="btn btn-success" name="approve" value="Approve" />
                                        <input type="submit" class="btn btn-danger" name="reject" value="Reject" />
                                    </div>
                                </div>
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!--end row-->
    </div>
</div>
<?php $__env->stopSection(); ?>
<?php $__env->startPush('script'); ?>
    <script type="text/javascript">
        function dateData() {
            $(".datepicker").datepicker({
                autoclose: true,
                startDate: new Date(),
                format: 'dd-mm-yyyy'
            }).on('changeDate', function(selected) {
                var minDate = new Date(selected.date.valueOf());
            });
        }
        $(document).on('click', '.addMorcerti', function(e) {
            e.preventDefault();
            let newFields = `
            <div class="col-sm-4 mt-3">
                <span class="float-right removeCertinew"><i class="fa fa-trash" style="color:red!important;"></i></span>
                <div class="form-group form-input">
                    <div class="fileinput fileinput-new" data-provides="fileinput">
                        <div class="fileinput-preview img-thumbnail" data-trigger="fileinput" style="width: 200px; height: 150px;">
                            <img src="<?php echo e(asset('assets/images/photo.png')); ?>" />
                        </div>
                        <div style="margin-right: 5px;">
                            <span class="btn-file" style="display: inline-block;">
                                <span class="btn btn-sm btn-primary fileinput-new">Upload attachment</span>
                                <span class="btn btn-sm btn-warning fileinput-exists">Change</span>
                                <input type="file" name="useeafterfix[]" class="form-control other_competency_certi" accept="image/*,application/pdf"><br>
                                <span class="text-danger other_competency_certi_error" style="font-size: 12px;"></span>
                            </span>
                        </div>
                    </div>
                    <span class="error fileuploaderror"></span>
                </div>
            </div>
        `;
            $('.competency-details .row').append(newFields);
        });
        $(document).on('click', '.removeCertinew', function() {
            $(this).closest('.col-sm-4').remove();
        });
        $(document).ready(function() {
            dateData();
            setTargetDate();

            function setTargetDate() {
                var riskRating = $('#obs_risk_id').val();
                console.log('Risk Rating:', riskRating);
                if (!riskRating) {
                    $('#obs_assigner_target_date').val('');
                    return;
                }
                var targetDate = new Date();
                if (riskRating == 1) {
                    targetDate.setDate(targetDate.getDate() + 10);
                } else if (riskRating == 2) {
                    targetDate.setDate(targetDate.getDate() + 5);
                } else if (riskRating == 3) {
                    targetDate.setHours(targetDate.getHours() + 48);
                } else {
                    $('#obs_assigner_target_date').val('');
                    return;
                }
                var formattedDate = ('0' + targetDate.getDate()).slice(-2) + '-' +
                    ('0' + (targetDate.getMonth() + 1)).slice(-2) + '-' +
                    targetDate.getFullYear();

                $('#obs_assigner_target_date').val(formattedDate);
                $('#obs_assigner_target_date').datepicker('update', formattedDate);
                $('#obs_assigner_target_date_hidden').val(formattedDate)
            }
            $('#obs_risk_id').on('change', function() {
                setTargetDate();
            });
        });


        $(document).ready(function() {
            $('#HiraView').validate({
                ignore: [],
                rules: {
                    hira_approval_reason: {
                        required: true
                    },
                },
                messages: {

                    hira_approval_reason: {
                        required: "<?php echo e(__('Reason required')); ?>"
                    },
                },
                errorElement: 'span',
                errorPlacement: function(error, element) {
                    error.addClass('invalid-feedback');
                    element.closest('.form-input').append(error);
                },
                submitHandler: function(form) {
                    for (instance in CKEDITOR.instances) {
                        CKEDITOR.instances[instance].updateElement();
                    }
                    form.submit();
                },
            });
        });
    </script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('admin.layouts.layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp8.2\htdocs\NeoEHS_Laravel_Complete_Pack\resources\views\admin\hira_management\view.blade.php ENDPATH**/ ?>