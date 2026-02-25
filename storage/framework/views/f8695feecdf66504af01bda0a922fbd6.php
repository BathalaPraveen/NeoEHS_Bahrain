<?php $__env->startSection('title', 'Audit Report Approvals'); ?>
<?php $__env->startSection('pageurl', admin_url('audit/audit_report/list')); ?>
<?php $__env->startPush('style'); ?>
    <style>
        .table td {
            border: 1px solid #ccc;
            padding: 8px;
            text-align: center;
        }


        .btn-info,
        .btn-success,
        .btn-danger {
            border-radius: 7px;
            color: white;
        }

        .btn-success {
            background-color: rgb(40, 167, 69);
        }

        .btn-success:hover,
        .btn-success:focus {
            background-color: rgb(40, 167, 69);
        }

        .btn-danger {
            background-color: rgb(220, 53, 69);
        }

        .btn-danger:hover,
        .btn-danger:focus {
            background-color: rgb(220, 53, 69);
        }
    </style>
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>
    <div class="main-content app-content">
        <div class="container-fluid main-content">
            <!--breadcrumb-->
            <div class="card page-breadcrumb d-none d-sm-flex p-2 mb-3">
                <div class="">
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb mb-0 p-0">
                            <li class="breadcrumb-item">
                                <a href="<?php echo e(admin_url('home')); ?>"><i class="bx bx-home-alt"></i></a>
                            </li>
                            <li class="breadcrumb-item" aria-current="page">Audit Management</li>
                            <li class="breadcrumb-item" aria-current="page"><a
                                    href="<?php echo e(admin_url('audit/audit_report/list')); ?>" class="">Audit Report</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Audit Report View</li>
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
                                            <h5 class="card-title">View Audit Report</h5>
                                        </div>
                                        <div class="ms-auto">
                                            <?php if (isset($component)) { $__componentOriginalac7f69088198ba705a69e62a8d0c30a0 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalac7f69088198ba705a69e62a8d0c30a0 = $attributes; } ?>
<?php $component = App\View\Components\ButtonBack::resolve(['href' => ''.e(admin_url('audit/audit_report/list')).''] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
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
                                    if (isset($AuditReportData)) {
                                        if ($AuditReportData->audit_plan_app_status == 1) {
                                            $url = 'audit/add/saveStatus';
                                        } elseif ($AuditReportData->audit_plan_app_status == 3) {
                                            $url = 'audit/add/approve_rechedule';
                                        } elseif ($AuditReportData->audit_plan_app_status == 4) {
                                            $url = 'audit/recheduling_reject';
                                        } elseif (
                                            $AuditReportData->audit_plan_app_status == 8 ||
                                            $AuditReportData->audit_plan_app_status == 12 ||
                                            $AuditReportData->audit_plan_app_status == 10
                                        ) {
                                            $url = 'audit/add/saveDeptHeadDetails';
                                        } elseif ($AuditReportData->audit_plan_app_status == 9) {
                                            $url = 'audit/add/saveFinalApproveDetails';
                                        }
                                    }
                                    $AuditPermission = AUDITPERM;
                                ?>
                                <form method="POST" id="audit_report" action="<?php echo e(admin_url($url)); ?>"
                                    enctype="multipart/form-data">
                                    <?php echo csrf_field(); ?>
                                    <div class="card">
                                        <div class="card-body ">
                                            <div class="row">
                                                <!-- Personal Details Card -->
                                                <div class="col-12">
                                                    <div class="card p-3">
                                                        <div class="container-bg p-9">
                                                            <b>Reporter Details</b>
                                                        </div>
                                                        <div class="card-body p-0">
                                                            <div class="table-responsive table-bordered">
                                                                <table class="table"
                                                                    style="width: 100%; margin-bottom: 0;">
                                                                    <tbody>
                                                                        <tr>

                                                                            <td style="width: 20%; text-align: left;">
                                                                                <b>Reporter
                                                                                    Name</b></td>
                                                                            <td style="width: 5%; text-align: center;">:
                                                                            </td>
                                                                            <td style="width: 25%; text-align: left;">
                                                                                <?php echo e(getUsername($AuditPlanData->audit_reporter_id ?? '')); ?>

                                                                            </td>
                                                                            <td style="width: 20%; text-align: left;">
                                                                                <b>Reporter's
                                                                                    Designation</b></td>
                                                                            <td style="width: 5%; text-align: center;">:
                                                                            </td>
                                                                            <td style="width: 25%; text-align: left;">
                                                                                <?php echo e(getDesignationname($AuditPlanData->audit_reporter_desg_id ?? '')); ?>

                                                                            </td>
                                                                        </tr>
                                                                        <tr>
                                                                            <td style="width: 20%; text-align: left;">
                                                                                <b>Reported Date
                                                                                    and Time</b></td>
                                                                            <td style="width: 5%; text-align: center;">:
                                                                            </td>
                                                                            <td style="width: 25%; text-align: left;"
                                                                                colspan="4">
                                                                                <?php echo e(Displaydatetimeformat($AuditPlanData->audit_report_datetime ?? '')); ?>

                                                                            </td>
                                                                        </tr>
                                                                    </tbody>
                                                                </table>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="card p-3">
                                                        <div class="container-bg p-9">
                                                            <b>Operating Management Details</b>
                                                        </div>
                                                        <div class="card-body p-0">
                                                            <div class="table-responsive table-bordered">
                                                                <table class="table"
                                                                    style="width: 100%; margin-bottom: 0;">
                                                                    <tbody>
                                                                        <tr>
                                                                            <td style="width: 20%; text-align: left;">
                                                                                <b><?php echo e(__('common.company_name')); ?></b>
                                                                            </td>
                                                                            <td style="width: 5%; text-align: center;">:
                                                                            </td>
                                                                            <td style="width: 25%; text-align: left;">
                                                                                <?php echo e(getCompanyname(isset($AuditPlanData->audit_com_id) ? $AuditPlanData->audit_com_id : '-')); ?>

                                                                            </td>
                                                                            <td style="width: 20%; text-align: left;">
                                                                                <b><?php echo e(__('common.loc_name')); ?></b>
                                                                            </td>
                                                                            <td style="width: 5%; text-align: center;">:
                                                                            </td>
                                                                            <td style="width: 25%; text-align: left;">
                                                                                <?php echo e(getLocationname(isset($AuditPlanData->audit_spec_loc_id) ? $AuditPlanData->audit_spec_loc_id : '-')); ?>

                                                                            </td>
                                                                        </tr>
                                                                        <tr>
                                                                            <td style="width: 20%; text-align: left;">
                                                                                <b><?php echo e(__('common.unit_name')); ?></b>
                                                                            </td>
                                                                            <td style="width: 5%; text-align: center;">:
                                                                            </td>
                                                                            <td style="width: 25%; text-align: left;"
                                                                                colspan="4">
                                                                                <?php echo e(getUnitname(isset($AuditPlanData->audit_loc_id) ? $AuditPlanData->audit_loc_id : '-')); ?>

                                                                            </td>
                                                                        </tr>
                                                                    </tbody>
                                                                </table>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="card p-3">
                                                        <div class="container-bg p-9">
                                                            <b>Audit Details</b>
                                                        </div>
                                                        <div class="card-body p-0">
                                                            <div class="table-responsive table-bordered">
                                                                <table class="table"
                                                                    style="width: 100%; margin-bottom: 0;">
                                                                    <tbody>
                                                                        <tr>
                                                                            <td style="width: 20%; text-align: left;">
                                                                                <b>Audit ID</b>
                                                                            </td>
                                                                            <td style="width: 5%; text-align: center;">:
                                                                            </td>
                                                                            <td style="width: 25%; text-align: left;">
                                                                                <?php echo e($AuditPlanData->audit_id ? $AuditPlanData->audit_id : '-'); ?>

                                                                            </td>
                                                                            <td style="width: 20%; text-align: left;">
                                                                                <b>Audit Type</b>
                                                                            </td>
                                                                            <td style="width: 5%; text-align: center;">:
                                                                            </td>
                                                                            <td style="width: 25%; text-align: left;">
                                                                                <?php echo e(getAuditTypename(isset($AuditPlanData->audit_type) ? $AuditPlanData->audit_type : '-')); ?>

                                                                            </td>
                                                                        </tr>
                                                                        <tr>
                                                                            <td style="width: 20%; text-align: left;">
                                                                                <b>Standards</b>
                                                                            </td>
                                                                            <td style="width: 5%; text-align: center;">:
                                                                            </td>
                                                                            <td style="width: 25%; text-align: left;"
                                                                                colspan="4">
                                                                                <?php echo e($AuditPlanData->standards ? $AuditPlanData->standards : '-'); ?>

                                                                            </td>

                                                                        </tr>
                                                                        <tr>
                                                                            <td style="width: 20%; text-align: left;">
                                                                                <b>Scope</b>
                                                                            </td>
                                                                            <td style="width: 5%; text-align: center;">:
                                                                            </td>
                                                                            <td style="width: 25%; text-align: left;"
                                                                                colspan="4">

                                                                                <?php echo $AuditPlanData->scope; ?>

                                                                            </td>
                                                                        <tr>
                                                                            <td style="width: 20%; text-align: left;">
                                                                                <b>Criteria</b>
                                                                            </td>
                                                                            <td style="width: 5%; text-align: center;">:
                                                                            </td>
                                                                            <td style="width: 25%; text-align: left;"
                                                                                colspan="4">

                                                                                <?php echo $AuditPlanData->criteria; ?>

                                                                            </td>
                                                                        </tr>
                                                                        <tr>
                                                                            <td style="width: 20%; text-align: left;">
                                                                                <b>Objective</b>
                                                                            </td>
                                                                            <td style="width: 5%; text-align: center;">:
                                                                            </td>
                                                                            <td style="width: 25%; text-align: left;"
                                                                                colspan="4">
                                                                                <?php echo $AuditPlanData->objective; ?>

                                                                            </td>
                                                                        </tr>
                                                                    </tbody>
                                                                </table>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="card p-3">
                                                        <div class="container-bg p-9">
                                                            <b>Audit Operational Details</b>
                                                        </div>
                                                        <div class="card-body p-0 ">
                                                            <div class="table-responsive table-bordered">
                                                                <table class="table mt-2"
                                                                    style="width: 100%; margin-bottom: 0;">
                                                                    <tbody>
                                                                        <tr>
                                                                            <td style="width: 20%; text-align: left;">
                                                                                <b>Department</b>
                                                                            </td>
                                                                            <td style="width: 5%; text-align: center;">:
                                                                            </td>
                                                                            <td style="width: 25%; text-align: left;">
                                                                                <?php echo e(getDepartment($AuditReportData->audit_dept_id) ?? '-'); ?>

                                                                            </td>
                                                                            <td style="width: 20%; text-align: left;">
                                                                                <b>Start Date</b>
                                                                            </td>
                                                                            <td style="width: 5%; text-align: center;">:
                                                                            </td>
                                                                            <td style="width: 25%; text-align: left;">
                                                                                <?php echo e(Displaydateformat($AuditReportData->start_date) ?? '-'); ?>

                                                                            </td>
                                                                        </tr>
                                                                        <tr>
                                                                            <td style="width: 20%; text-align: left;">
                                                                                <b>End Date</b>
                                                                            </td>
                                                                            <td style="width: 5%; text-align: center;">:
                                                                            </td>
                                                                            <td style="width: 25%; text-align: left;">
                                                                                <?php echo e(Displaydateformat($AuditReportData->end_date) ?? '-'); ?>

                                                                            </td>
                                                                            <td style="width: 20%; text-align: left;">
                                                                                <b>Time</b>
                                                                            </td>
                                                                            <td style="width: 5%; text-align: center;">:
                                                                            </td>
                                                                            <td style="width: 25%; text-align: left;">
                                                                                <?php echo e(Displaytimeformat($AuditReportData->time) ?? '-'); ?>

                                                                            </td>
                                                                        </tr>
                                                                        <tr>
                                                                            <td style="width: 20%; text-align: left;">
                                                                                <b>Auditor</b></td>
                                                                            <td style="width: 5%; text-align: center;">:
                                                                            </td>
                                                                            <td style="width: 25%; text-align: left;">
                                                                                <?php echo e(implode(', ', array_map(fn($id) => getUsername($id), explode(',', $AuditReportData->auditor)))); ?>

                                                                            </td>
                                                                            <td style="width: 20%; text-align: left;">
                                                                                <b>Lead Auditor</b></td>
                                                                            <td style="width: 5%; text-align: center;">:
                                                                            </td>
                                                                            <td style="width: 25%; text-align: left;">
                                                                                <?php echo e($AuditReportData->lead_auditor ? getUsername($AuditReportData->lead_auditor) : '-'); ?>

                                                                            </td>
                                                                        </tr>
                                                                        <tr>
                                                                            <td style="width: 20%; text-align: left;">
                                                                                <b>Auditee</b>
                                                                            </td>
                                                                            <td style="width: 5%; text-align: center;">:
                                                                            </td>
                                                                            <td style="width: 25%; text-align: left;">
                                                                                <?php echo e(implode(', ', array_map(fn($id) => getUsername($id), explode(',', $AuditReportData->auditee)))); ?>

                                                                            </td>
                                                                            <td style="width: 20%; text-align: left;">
                                                                                <b>Lead Auditee</b>
                                                                            </td>
                                                                            <td style="width: 5%; text-align: center;">:
                                                                            </td>
                                                                            <td style="width: 25%; text-align: left;">
                                                                                <?php echo e($AuditReportData->lead_auditee ? getUsername($AuditReportData->lead_auditee) : '-'); ?>

                                                                            </td>
                                                                        </tr>
                                                                        <tr>
                                                                            <td style="width: 20%; text-align: left;">
                                                                                <b>Comment</b>
                                                                            </td>
                                                                            <td style="width: 5%; text-align: center;">:
                                                                            </td>
                                                                            <td style="width: 25%; text-align: left;"
                                                                                colspan="4">
                                                                                <?php echo e($AuditReportData->comments ? $AuditReportData->comments : '-'); ?>

                                                                            </td>
                                                                        </tr>
                                                                    </tbody>
                                                                </table>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($AuditReportData->audit_plan_app_status >= 7): ?>
                                                        <div class="card p-2">
                                                            <div class="container-bg p-9">
                                                                <b>Audit Report Form</b>
                                                            </div>
                                                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($audit_ca->count() > 0 && $AuditReportData->req_ca == 1): ?>
                                                                <div class="card p-2">
                                                                    <div class="card-header m-0 "
                                                                        style="background: #203669 !important;padding:10px;color:#ffffff;">
                                                                        <b>Required Corrective Action</b>
                                                                    </div>
                                                                    <div class="table-responsive table-bordered">
                                                                        <table class="table mt-2" style="width: 100%;">
                                                                            <thead>
                                                                                <tr>
                                                                                    <th
                                                                                        style="text-align: center;border:solid 1px #ccc">
                                                                                        S.No</th>
                                                                                    <th
                                                                                        style="text-align: center;border:solid 1px #ccc">
                                                                                        Non Conformity</th>
                                                                                    <th
                                                                                        style="text-align: center;border:solid 1px #ccc">
                                                                                        Description</th>
                                                                                    <th
                                                                                        style="text-align: center;border:solid 1px #ccc">
                                                                                        Image</th>
                                                                                    <th
                                                                                        style="text-align: center;border:solid 1px #ccc">
                                                                                        Send Atar</th>
                                                                                    <th
                                                                                        style="text-align: center;border:solid 1px #ccc">
                                                                                        Action By</th>
                                                                                    <th
                                                                                        style="text-align: center;border:solid 1px #ccc">
                                                                                        Target Date</th>
                                                                                </tr>
                                                                            </thead>
                                                                            <tbody>
                                                                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $audit_ca; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $capa): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                                                                                    <?php
                                                                                        $row = $index + 1;
                                                                                        $nc_types = [
                                                                                            'Critical',
                                                                                            'Major',
                                                                                            'Minor',
                                                                                        ];
                                                                                    ?>
                                                                                    <tr>
                                                                                        <td class="text-center">
                                                                                            <?php echo e($row); ?></td>
                                                                                        <td><?php echo e($nc_types[$capa->nc_type] ?? '-'); ?>

                                                                                        </td>
                                                                                        <td><?php echo e($capa->nc_description ?? '-'); ?>

                                                                                        </td>
                                                                                        <td class="text-center">
                                                                                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($capa->nc_image): ?>
                                                                                                <img src="<?php echo e(asset($capa->nc_image)); ?>"
                                                                                                    alt="Image"
                                                                                                    class="img-thumbnail"
                                                                                                    style="max-width: 100px;">
                                                                                            <?php else: ?>
                                                                                                -
                                                                                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                                                                        </td>
                                                                                        <td class="text-center">
                                                                                            <?php echo e($capa->send_atar == 1 ? 'Yes' : 'No'); ?>

                                                                                        </td>
                                                                                        <td>
                                                                                            <?php echo e(getUsername($capa->action_by) ?? '-'); ?>

                                                                                        </td>
                                                                                        <td><?php echo e(Displaydateformat($capa->target_date) ?? '-'); ?>

                                                                                        </td>
                                                                                    </tr>
                                                                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                                                            </tbody>
                                                                        </table>
                                                                    </div>
                                                                </div>
                                                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($audit_other_recom_rep->count() > 0): ?>
                                                                <div class="card p-2">
                                                                    <div class="container-bg p-9">
                                                                        <b>Recommendation For Continual Improvement</b>
                                                                    </div>
                                                                    <div class="table-responsive table-bordered">
                                                                        <table class="table mt-2" style="width: 100%;">
                                                                            <thead class="thead-light">
                                                                                <tr>
                                                                                    <th style="text-align: center;border:solid 1px #ccc"
                                                                                        style="width:5%;">S.No</th>
                                                                                    <th style="text-align: center;border:solid 1px #ccc"
                                                                                        style="width:60%;">Description</th>
                                                                                    <th style="text-align: center;border:solid 1px #ccc"
                                                                                        style="width:20%;">Action By</th>
                                                                                </tr>
                                                                            </thead>
                                                                            <tbody>
                                                                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $audit_other_recom_rep; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                                                                                    <?php
                                                                                        $row = $index + 1;
                                                                                    ?>
                                                                                    <tr>
                                                                                        <td class="text-center">
                                                                                            <?php echo e($row); ?></td>
                                                                                        <td class="text-start">
                                                                                            <?php echo e($item->nc_details_desc ?? '-'); ?>

                                                                                        </td>
                                                                                        <td>
                                                                                            <?php echo e(getUsername($item->action_by) ?? '-'); ?>

                                                                                        </td>
                                                                                    </tr>
                                                                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                                                            </tbody>
                                                                        </table>
                                                                    </div>
                                                                </div>
                                                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($audit_other_folow_rep->count() > 0): ?>
                                                                <div class="card p-2">
                                                                    <div class="container-bg p-9">
                                                                        <b>Follow Up Action</b>
                                                                    </div>
                                                                    <div class="table-responsive table-bordered">
                                                                        <table class="table mt-2" style="width: 100%;">
                                                                            <thead class="thead-light">
                                                                                <tr>
                                                                                    <th style="text-align: center;border:solid 1px #ccc"
                                                                                        style="width:5%;">S.No</th>
                                                                                    <th style="text-align: center;border:solid 1px #ccc"
                                                                                        style="width:60%;">Description</th>
                                                                                    <th style="text-align: center;border:solid 1px #ccc"
                                                                                        style="width:20%;">Action By</th>
                                                                                </tr>
                                                                            </thead>
                                                                            <tbody>
                                                                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $audit_other_folow_rep; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                                                                                    <?php
                                                                                        $row = $index + 1;
                                                                                    ?>
                                                                                    <tr>
                                                                                        <td class="text-center">
                                                                                            <?php echo e($row); ?></td>
                                                                                        <td class="text-start">
                                                                                            <?php echo e($item->nc_details_desc ?? '-'); ?>

                                                                                        </td>
                                                                                        <td>
                                                                                            <?php echo e(getUsername($item->action_by) ?? '-'); ?>

                                                                                        </td>
                                                                                    </tr>
                                                                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                                                            </tbody>
                                                                        </table>
                                                                    </div>
                                                                </div>
                                                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!empty($AuditReportData->nc_overall_cmd)): ?>
                                                                <div class="card p-2">
                                                                    <div class="container-bg p-9">
                                                                        <b>Overall Remark</b>
                                                                    </div>
                                                                    <div class="table-responsive table-bordered">
                                                                        <table class="table mt-2" style="width: 100%;">
                                                                            <thead class="thead-light">
                                                                                <tr>
                                                                                    <th style="text-align: center;border:solid 1px #ccc"
                                                                                        style="width:10%">S.No</th>
                                                                                    <th style="text-align: center;border:solid 1px #ccc"
                                                                                        style="width:60%">Description</th>
                                                                                    <th style="text-align: center;border:solid 1px #ccc"
                                                                                        style="width:30%">Attachments</th>
                                                                                </tr>
                                                                            </thead>
                                                                            <tbody>
                                                                                <tr>
                                                                                    <td
                                                                                        style="text-align: center;border:solid 1px #ccc">
                                                                                        1</td>
                                                                                    <td class="text-start align-middle">
                                                                                        <?php echo e($AuditReportData->nc_overall_cmd ?? '-'); ?>

                                                                                    </td>
                                                                                    <td>
                                                                                        <div class="row mt-2">
                                                                                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!empty($AuditReportData->nc_overall_image_upload)): ?>
                                                                                                <?php
                                                                                                    $imgpathex = explode(
                                                                                                        ',',
                                                                                                        $AuditReportData->nc_overall_image_upload,
                                                                                                    );
                                                                                                ?>
                                                                                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $imgpathex; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $imgpath): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                                                                                                    <?php
                                                                                                        $multiExt = pathinfo(
                                                                                                            $imgpath,
                                                                                                            PATHINFO_EXTENSION,
                                                                                                        );
                                                                                                    ?>
                                                                                                    <div
                                                                                                        class="col-md-6 mb-2">
                                                                                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(in_array(strtolower($multiExt), ['jpg', 'jpeg', 'png'])): ?>
                                                                                                            <img src="<?php echo e(asset($imgpath)); ?>"
                                                                                                                class="img-thumbnail"
                                                                                                                style="width: 100%; height: 100px; object-fit: cover;">
                                                                                                        <?php else: ?>
                                                                                                            <div
                                                                                                                class="border p-2 text-center">
                                                                                                                <i
                                                                                                                    class="fa fa-file fa-2x text-muted"></i>
                                                                                                                <div>
                                                                                                                    <?php echo e(strtoupper($multiExt)); ?>

                                                                                                                    File
                                                                                                                </div>
                                                                                                                <a href="<?php echo e(asset($imgpath)); ?>"
                                                                                                                    target="_blank"
                                                                                                                    class="d-block mt-1 small">Download</a>
                                                                                                            </div>
                                                                                                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                                                                                    </div>
                                                                                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                                                                            <?php else: ?>
                                                                                                <div
                                                                                                    class="col-12 text-muted">
                                                                                                    No attachments available
                                                                                                </div>
                                                                                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                                                                        </div>
                                                                                    </td>
                                                                                </tr>
                                                                            </tbody>
                                                                        </table>
                                                                    </div>
                                                                </div>
                                                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                                        </div>
                                                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                                                    
                                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!empty($DeptapprovalDetails) && count($DeptapprovalDetails) > 0): ?>
                                                        <div class="card p-3">
                                                            <div class="container-bg p-9">
                                                                <b>HOD Approve Details</b>
                                                            </div>
                                                            <div class="card-body p-0 ">
                                                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $DeptapprovalDetails; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $Deptdata): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                                                                    <div class="table-responsive table-bordered">
                                                                        <table class="table  mt-2"
                                                                            style="width: 100%; margin-bottom: 0;">
                                                                            <tbody>
                                                                                <tr>
                                                                                    <td
                                                                                        style="width: 20%; text-align: left;">
                                                                                        <b>Status</b>
                                                                                    </td>
                                                                                    <td
                                                                                        style="width: 5%; text-align: center;">
                                                                                        :</td>
                                                                                    <td
                                                                                        style="width: 25%; text-align: left;">
                                                                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($Deptdata->approval_type_id == 1): ?>
                                                                                            <span
                                                                                                class="badge bg-success">Approved</span>
                                                                                        <?php else: ?>
                                                                                            <span
                                                                                                class="badge bg-danger">Rejected</span>
                                                                                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                                                                    </td>
                                                                                    <td
                                                                                        style="width: 20%; text-align: left;">
                                                                                        <b>Approved/Rejected Date & Time</b>
                                                                                    </td>
                                                                                    <td
                                                                                        style="width: 5%; text-align: center;">
                                                                                        :</td>
                                                                                    <td
                                                                                        style="width: 25%; text-align: left;">
                                                                                        <?php echo e(Displaydatetimeformat($Deptdata->approver_report_dt) ?? '-'); ?>

                                                                                    </td>
                                                                                </tr>

                                                                                <tr>
                                                                                    <td
                                                                                        style="width: 20%; text-align: left;">
                                                                                        <b>Approved/Rejected By</b>
                                                                                    </td>
                                                                                    <td
                                                                                        style="width: 5%; text-align: center;">
                                                                                        :</td>
                                                                                    <td
                                                                                        style="width: 25%; text-align: left;">
                                                                                        <?php echo e(getUsername($Deptdata->approver_login_id) ?? '-'); ?>

                                                                                    </td>
                                                                                    <td
                                                                                        style="width: 20%; text-align: left;">
                                                                                        <b>Audit Report Completed By</b>
                                                                                    </td>
                                                                                    <td
                                                                                        style="width: 5%; text-align: center;">
                                                                                        :</td>
                                                                                    <td
                                                                                        style="width: 25%; text-align: left;">
                                                                                        <?php echo e(getUsername($Deptdata->fk_assigner_login_id) ?? '-'); ?>

                                                                                    </td>
                                                                                </tr>
                                                                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($Deptdata->approval_type_id == 2): ?>
                                                                                    <tr>
                                                                                        <td
                                                                                            style="width: 20%; text-align: left;">
                                                                                            <b>Rejected for Reason</b>
                                                                                        </td>
                                                                                        <td
                                                                                            style="width: 5%; text-align: center;">
                                                                                            :
                                                                                        </td>
                                                                                        <td style="width: 75%; text-align: left;"
                                                                                            colspan="5">
                                                                                            <?php echo e($Deptdata->fk_approver_rej_desc); ?>

                                                                                        </td>
                                                                                    </tr>
                                                                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                                                                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($Deptdata->approval_type_id == 1): ?>
                                                                                    <tr>
                                                                                        <td
                                                                                            style="width: 20%; text-align: left;">
                                                                                            <b>Approved Reason</b>
                                                                                        </td>
                                                                                        <td
                                                                                            style="width: 5%; text-align: center;">
                                                                                            :
                                                                                        </td>
                                                                                        <td style="width: 75%; text-align: left;"
                                                                                            colspan="5">
                                                                                            <?php echo e($Deptdata->fk_approver_app_desc); ?>

                                                                                        </td>
                                                                                    </tr>
                                                                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                                                                                </td>
                                                                            </tbody>
                                                                        </table>
                                                                    </div>
                                                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                                            </div>
                                                        </div>
                                                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!empty($PlantapprovalDetails) && count($PlantapprovalDetails) > 0): ?>

                                                        <div class="card p-3">
                                                            <div class="container-bg p-9">
                                                                <b>Plant Head Approve Details</b>
                                                            </div>
                                                            <div class="card-body p-0 ">
                                                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $PlantapprovalDetails; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $Plantdata): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                                                                    <div class="table-responsive table-bordered">
                                                                        <table class="table mt-2"
                                                                            style="width: 100%; margin-bottom: 0;">
                                                                            <tbody>
                                                                                <tr>
                                                                                    <td
                                                                                        style="width: 20%; text-align: left;">
                                                                                        <b>Status</b>
                                                                                    </td>
                                                                                    <td
                                                                                        style="width: 5%; text-align: center;">
                                                                                        :</td>
                                                                                    <td
                                                                                        style="width: 25%; text-align: left;">
                                                                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($Plantdata->approval_type_id == 3): ?>
                                                                                            <span
                                                                                                class="badge bg-success">Approved</span>
                                                                                        <?php else: ?>
                                                                                            <span
                                                                                                class="badge bg-danger">Rejected</span>
                                                                                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                                                                    </td>
                                                                                    <td
                                                                                        style="width: 20%; text-align: left;">
                                                                                        <b>Approved/Rejected Date & Time</b>
                                                                                    </td>
                                                                                    <td
                                                                                        style="width: 5%; text-align: center;">
                                                                                        :</td>
                                                                                    <td
                                                                                        style="width: 25%; text-align: left;">
                                                                                        <?php echo e(Displaydatetimeformat($Plantdata->approver_report_dt) ?? '-'); ?>

                                                                                    </td>
                                                                                </tr>

                                                                                <tr>
                                                                                    <td
                                                                                        style="width: 20%; text-align: left;">
                                                                                        <b>Approved/Rejected By</b>
                                                                                    </td>
                                                                                    <td
                                                                                        style="width: 5%; text-align: center;">
                                                                                        :</td>
                                                                                    <td
                                                                                        style="width: 25%; text-align: left;">
                                                                                        <?php echo e(getUsername($Plantdata->approver_login_id) ?? '-'); ?>

                                                                                    </td>
                                                                                    <td
                                                                                        style="width: 20%; text-align: left;">
                                                                                        <b>Audit Report Completed By</b>
                                                                                    </td>
                                                                                    <td
                                                                                        style="width: 5%; text-align: center;">
                                                                                        :</td>
                                                                                    <td
                                                                                        style="width: 25%; text-align: left;">
                                                                                        <?php echo e(getUsername($Plantdata->fk_assigner_login_id) ?? '-'); ?>

                                                                                    </td>
                                                                                </tr>
                                                                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($Plantdata->approval_type_id == 4): ?>
                                                                                    <tr>
                                                                                        <td
                                                                                            style="width: 20%; text-align: left;">
                                                                                            <b>Rejected for Reason</b>
                                                                                        </td>
                                                                                        <td
                                                                                            style="width: 5%; text-align: center;">
                                                                                            :
                                                                                        </td>
                                                                                        <td style="width: 75%; text-align: left;"
                                                                                            colspan="5">
                                                                                            <?php echo e($Plantdata->fk_approver_rej_desc); ?>

                                                                                        </td>
                                                                                    </tr>
                                                                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                                                                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($Plantdata->approval_type_id == 3): ?>
                                                                                    <tr>
                                                                                        <td
                                                                                            style="width: 20%; text-align: left;">
                                                                                            <b>Approved Reason</b>
                                                                                        </td>
                                                                                        <td
                                                                                            style="width: 5%; text-align: center;">
                                                                                            :
                                                                                        </td>
                                                                                        <td style="width: 75%; text-align: left;"
                                                                                            colspan="5">
                                                                                            <?php echo e($Plantdata->fk_approver_app_desc); ?>

                                                                                        </td>
                                                                                    </tr>
                                                                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                                                                                </td>
                                                                            </tbody>
                                                                        </table>
                                                                    </div>
                                                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                                            </div>
                                                        </div>
                                                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(
                                                        (in_array((int) $user_type, $AuditPermission['dept_head']) ||
                                                            in_array((int) $user_type, $AuditPermission['view_supadmin'])) &&
                                                            $AuditReportData->audit_plan_app_status == 1): ?>
                                                        <div class="card p-3">
                                                            <div class="container-bg p-9">
                                                                <b>Audit Plan Approve Details</b>
                                                            </div>
                                                            <div class="card-body">
                                                                <div class="row">
                                                                    <div class="col-md-4">
                                                                        <div class="form-group form-input">
                                                                            <label class="form-label">Name</label>
                                                                            <input type="text" readonly name="so_name"
                                                                                id='so_name' class="form-control"
                                                                                value="<?php echo e(getUsername($user_id)); ?>">
                                                                        </div>
                                                                        <input type="hidden" id="user_id"
                                                                            name="user_id" value="<?php echo e($user_id); ?>">
                                                                        <input type="hidden" id="audit_plan_auto_id"
                                                                            name="audit_plan_auto_id"
                                                                            value="<?php echo e($AuditReportData->audit_plan_auto_id); ?>">
                                                                        <input type="hidden" id="audit_fk_id"
                                                                            name="audit_fk_id"value="<?php echo e($AuditReportData->audit_fk_id); ?>">
                                                                        <input type="hidden" id="role_id"
                                                                            name="role_id"value="<?php echo e($user->role); ?>">
                                                                        <input type="hidden" id="reporter_id"
                                                                            name="reporter_id"value="<?php echo e($AuditPlanData->audit_reporter_id); ?>">
                                                                        <input type="hidden" id="audit_reporter_type_id"
                                                                            name="audit_reporter_type_id"
                                                                            value="<?php echo e(isset($AuditPlanData) ? $AuditPlanData->audit_reporter_type_id : ''); ?>">

                                                                        <input type="hidden" id="audit_com_id"
                                                                            name="audit_com_id"value="<?php echo e($AuditPlanData->audit_com_id); ?>">
                                                                        <input type="hidden" id="audit_spec_loc_id"
                                                                            name="audit_spec_loc_id"value="<?php echo e($AuditPlanData->audit_spec_loc_id); ?>">
                                                                        <input type="hidden" id="audit_loc_id"
                                                                            name="audit_loc_id"value="<?php echo e($AuditPlanData->audit_loc_id); ?>">
                                                                    </div>
                                                                    <div class="col-md-4">
                                                                        <div class="form-group form-input">
                                                                            <label class="form-label">Designation</label>
                                                                            <input type="text" readonly
                                                                                name="desg_name" id='desg_name'
                                                                                class="form-control"
                                                                                value="<?php echo e(getDesignationname($user->designation_id)); ?>">
                                                                        </div>
                                                                    </div>
                                                                    <input type="hidden" id="designation_id"
                                                                        name="designation_id"
                                                                        value="<?php echo e($user->designation_id); ?>">
                                                                    <div class="col-md-4">
                                                                        <div class="form-group form-input">
                                                                            <label class="form-label">Date and Time</label>
                                                                            <input type="text" id="fk_obs_so_datetime"
                                                                                name="fk_obs_so_datetime"
                                                                                value="<?php echo e(Displaydatetimeformat(now())); ?>"
                                                                                disabled class="form-control datepicker">
                                                                            <input type="hidden" name="datetime"
                                                                                value="<?php echo e(Displaydatetimeformat(now())); ?>" />
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-md-12 mt-2">
                                                                        <div class="form-group form-input">
                                                                            <label
                                                                                class="form-label require">Reason</label>
                                                                            <textarea id="audit_plan_approve_res" class="form-control" name='audit_plan_approve_res' rows="4"
                                                                                cols="4"></textarea>
                                                                            <span
                                                                                class="text-danger audit_plan_approve_res"
                                                                                style="font-size: 12px;"></span>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="form-group m-t-10" style="text-align: center;">
                                                                <div class="col-sm-offset-2 col-sm-12 submit-button">
                                                                    <input type="submit" class="btn btn-success"
                                                                        name="approve" value="Approve" />
                                                                    <input type="submit" class="btn btn-danger"
                                                                        name="reject" value="Reject" />
                                                                </div>
                                                            </div>
                                                        </div>
                                                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!empty($AuditorApprovalDetails) && count($AuditorApprovalDetails) > 0): ?>
                                                        <div class="card p-3">
                                                            <div class="container-bg p-9">
                                                                <b>Auditor Approved Details</b>
                                                            </div>
                                                            <div class="card-body p-0">
                                                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $AuditorApprovalDetails; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $approvdata): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                                                                    <div class="table-responsive table-bordered">
                                                                        <table class="table table-bordered"
                                                                            style="width: 100%; margin-bottom: 0;">
                                                                            <tbody>
                                                                                <tr>
                                                                                    <td
                                                                                        style="width: 20%; text-align: left;">
                                                                                        <b>Approved By</b></td>
                                                                                    <td
                                                                                        style="width: 5%; text-align: center;">
                                                                                        :</td>
                                                                                    <td
                                                                                        style="width: 25%; text-align: left;">
                                                                                        <?php echo e(getUsername($approvdata->fk_uh_login_id)); ?>

                                                                                    </td>
                                                                                    <td
                                                                                        style="width: 20%; text-align: left;">
                                                                                        <b>Approved Date</b></td>
                                                                                    <td
                                                                                        style="width: 5%; text-align: center;">
                                                                                        :</td>
                                                                                    <td
                                                                                        style="width: 25%; text-align: left;">
                                                                                        <?php echo e(Displaydatetimeformat($approvdata->fk_uh_datetime)); ?>

                                                                                    </td>
                                                                                </tr>
                                                                                <tr>
                                                                                    <td
                                                                                        style="width: 20%; text-align: left;">
                                                                                        <b>Reason For Approval</b></td>
                                                                                    <td
                                                                                        style="width: 5%; text-align: center;">
                                                                                        :</td>
                                                                                    <td style="width: 25%; text-align: left;"
                                                                                        colspan="4">
                                                                                        <?php echo e($approvdata->fk_uh_app_desc); ?>

                                                                                    </td>
                                                                                </tr>
                                                                            </tbody>
                                                                        </table>
                                                                    </div>
                                                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                                            </div>
                                                        </div>
                                                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                                    
                                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(
                                                        (in_array((string) $user_type, $getauditorRole) ||
                                                            in_array((string) $user_type, $getauditeeRole) ||
                                                            in_array((int) $user_type, $AuditPermission['view_supadmin'])) &&
                                                            $AuditReportData->audit_plan_app_status == 3): ?>
                                                        <div class="card p-3">
                                                            <div class="container-bg p-9">
                                                                <b>Auditor Approval / Reschedule Request</b>
                                                            </div>
                                                            <div class="card-body">
                                                                <div class="row">
                                                                    <div class="col-md-4">
                                                                        <div class="form-group form-input">
                                                                            <label class="form-label">Name</label>
                                                                            <input type="text" readonly
                                                                                name="user_name" id='user_name'
                                                                                class="form-control"
                                                                                value="<?php echo e(getUsername($user_id)); ?>">
                                                                        </div>
                                                                        <input type="hidden" id="user_id"
                                                                            name="user_id" value="<?php echo e($user_id); ?>">
                                                                        <input type="hidden" id="audit_plan_auto_id"
                                                                            name="audit_plan_auto_id"
                                                                            value="<?php echo e($AuditReportData->audit_plan_auto_id); ?>">
                                                                        <input type="hidden" id="audit_fk_id"
                                                                            name="audit_fk_id"
                                                                            value="<?php echo e($AuditReportData->audit_fk_id); ?>">
                                                                        <input type="hidden" id="role_id"
                                                                            name="role_id" value="<?php echo e($user->role); ?>">
                                                                        <input type="hidden" id="audit_plan_id"
                                                                            name="audit_plan_id"
                                                                            value="<?php echo e($AuditReportData->audit_plan_id); ?>">
                                                                    </div>
                                                                    <div class="col-md-4">
                                                                        <div class="form-group form-input">
                                                                            <label class="form-label">Designation</label>
                                                                            <input type="text" readonly
                                                                                name="sche_desg_name" id='sche_desg_name'
                                                                                class="form-control"
                                                                                value="<?php echo e(getDesignationname($user->designation_id)); ?>">
                                                                        </div>
                                                                    </div>
                                                                    <input type="hidden" id="designation_id"
                                                                        name="designation_id"
                                                                        value="<?php echo e($user->designation_id); ?>">
                                                                    <div class="col-md-4">
                                                                        <div class="form-group form-input">
                                                                            <label class="form-label">Date and Time</label>
                                                                            <input type="text" id="fk_sche_datetime"
                                                                                name="fk_sche_datetime"
                                                                                value="<?php echo e(Displaydatetimeformat(now())); ?>"
                                                                                disabled class="form-control datepicker">
                                                                            <input type="hidden" name="datetime"
                                                                                value="<?php echo e(Displaydatetimeformat(now())); ?>" />
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-md-12 mt-2">
                                                                        <div class="form-group form-input">
                                                                            <label
                                                                                class="form-label require">Reason</label>
                                                                            <textarea id="audit_sched_approve_res" class="form-control" name='audit_sched_approve_res' rows="4"
                                                                                cols="4"></textarea>
                                                                            <span
                                                                                class="text-danger audit_sched_approve_res"
                                                                                style="font-size: 12px;"></span>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="form-group m-t-10" style="text-align: center;">
                                                                <div class="col-sm-offset-2 col-sm-12 submit-button">
                                                                    <input type="submit" class="btn btn-success "
                                                                        name="audit[approve]" value="Approve" />
                                                                    <input type="submit" class="btn btn-primary "
                                                                        name="audit[reschedule]"
                                                                        value="Request Reschedule" />
                                                                </div>
                                                            </div>
                                                        </div>
                                                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(
                                                        (in_array((string) $user_type, $AuditPermission['view_supadmin']) ||
                                                            in_array((string) $user_type, $AuditPermission['view_ad'])) &&
                                                            $AuditReportData->audit_plan_app_status == 4): ?>
                                                        
                                                        <div class="card p-3">
                                                            <div class="container-bg p-9">
                                                                <b>Audit Plan Rescheduling</b>
                                                            </div>
                                                            <div class="card-body">
                                                                <div class="row">
                                                                    <div class="col-md-4">
                                                                        <div class="form-group form-input">
                                                                            <label class="form-label">Name</label>
                                                                            <input type="text" readonly
                                                                                name="user_name" id='user_name'
                                                                                class="form-control"
                                                                                value="<?php echo e(getUsername($user_id)); ?>">
                                                                        </div>
                                                                        <input type="hidden" id="user_id"
                                                                            name="user_id" value="<?php echo e($user_id); ?>">
                                                                        <input type="hidden" id="audit_plan_auto_id"
                                                                            name="audit_plan_auto_id"
                                                                            value="<?php echo e($AuditReportData->audit_plan_auto_id); ?>">
                                                                        <input type="hidden" id="audit_fk_id"
                                                                            name="audit_fk_id"
                                                                            value="<?php echo e($AuditReportData->audit_fk_id); ?>">
                                                                        <input type="hidden" id="role_id"
                                                                            name="role_id" value="<?php echo e($user->role); ?>">
                                                                        <input type="hidden" id="audit_plan_id"
                                                                            name="audit_plan_id"
                                                                            value="<?php echo e($AuditReportData->audit_plan_id); ?>">
                                                                    </div>
                                                                    <div class="col-md-4">
                                                                        <div class="form-group form-input">
                                                                            <label class="form-label">Designation</label>
                                                                            <input type="text" readonly
                                                                                name="sche_desg_name" id='sche_desg_name'
                                                                                class="form-control"
                                                                                value="<?php echo e(getDesignationname($user->designation_id)); ?>">
                                                                        </div>
                                                                    </div>
                                                                    <input type="hidden" id="designation_id"
                                                                        name="designation_id"
                                                                        value="<?php echo e($user->designation_id); ?>">
                                                                    <div class="col-md-4">
                                                                        <div class="form-group form-input">
                                                                            <label class="form-label">Date and Time</label>
                                                                            <input type="text" id="sche_datetime"
                                                                                name="sche_datetime"
                                                                                value="<?php echo e(Displaydatetimeformat(now())); ?>"
                                                                                disabled class="form-control datepicker">
                                                                            <input type="hidden" name="datetime"
                                                                                value="<?php echo e(Displaydatetimeformat(now())); ?>" />
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-md-4">
                                                                        <div class="form-group form-input">
                                                                            <label
                                                                                class="form-label require"><?php echo e(__('common.start_date')); ?></label>
                                                                            <input type="date" name="start_date"
                                                                                class="form-control"
                                                                                value="<?php echo e($AuditReportData->start_date); ?>">
                                                                        </div>
                                                                        <input type="hidden" id="pre_start_date"
                                                                            name="pre_start_date"
                                                                            value="<?php echo e($AuditReportData->start_date); ?>">
                                                                    </div>
                                                                    <div class="col-md-4">
                                                                        <div class="form-group form-input">
                                                                            <label
                                                                                class="form-label require"><?php echo e(__('common.end_date')); ?></label>
                                                                            <input type="date" name="end_date"
                                                                                class="form-control end_date"
                                                                                value="<?php echo e($AuditReportData->end_date); ?>">
                                                                            <span class="text-danger cert_end_date_error"
                                                                                style="font-size: 12px;"></span>
                                                                        </div>
                                                                        <input type="hidden" id="pre_end_date"
                                                                            name="pre_end_date"
                                                                            value="<?php echo e($AuditReportData->start_date); ?>">
                                                                    </div>
                                                                    <div class="col-md-12 mt-2">
                                                                        <div class="form-group form-input">
                                                                            <label
                                                                                class="form-label require">Reason</label>
                                                                            <textarea id="sched_approve_res" class="form-control" name='sched_approve_res' rows="4" cols="4"></textarea>
                                                                            <span class="text-danger sched_approve_res"
                                                                                style="font-size: 12px;"></span>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="form-group m-t-10" style="text-align: center;">
                                                                <div class="col-sm-offset-2 col-sm-12 submit-button">
                                                                    <input type="submit" class="btn btn-success"
                                                                        name="audit[reschedule]" value="Reschedule" />
                                                                    <input type="submit" class="btn btn-danger"
                                                                        name="audit[reject]" value="Reject" />
                                                                </div>
                                                            </div>
                                                        </div>
                                                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(
                                                        ((in_array((int) $user_type, $AuditPermission['dept_head']) ||
                                                            in_array((int) $user_type, $AuditPermission['view_supadmin'])) &&
                                                            $AuditReportData->audit_plan_app_status == 8) ||
                                                            $AuditReportData->audit_plan_app_status == 12): ?>
                                                        <div class="card p-3">
                                                            <div class="container-bg p-9">
                                                                <b>Department Head Approve Details</b>
                                                            </div>
                                                            <div class="card-body">
                                                                <div class="row">
                                                                    <div class="col-md-4">
                                                                        <div class="form-group form-input">
                                                                            <label class="form-label">Name</label>
                                                                            <input type="text" readonly name="so_name"
                                                                                id='so_name' class="form-control"
                                                                                value="<?php echo e(getUsername($user_id)); ?>">
                                                                        </div>
                                                                        <input type="hidden" id="user_id"
                                                                            name="user_id" value="<?php echo e($user_id); ?>">
                                                                        <input type="hidden" id="audit_plan_auto_id"
                                                                            name="audit_plan_auto_id"
                                                                            value="<?php echo e($AuditReportData->audit_plan_auto_id); ?>">
                                                                        <input type="hidden" id="audit_fk_id"
                                                                            name="audit_fk_id"
                                                                            value="<?php echo e($AuditReportData->audit_fk_id); ?>">
                                                                        <input type="hidden" id="role_id"
                                                                            name="role_id" value="<?php echo e($user->role); ?>">

                                                                    </div>
                                                                    <div class="col-md-4">
                                                                        <div class="form-group form-input">
                                                                            <label class="form-label">Designation</label>
                                                                            <input type="text" readonly
                                                                                name="desg_name" id='desg_name'
                                                                                class="form-control"
                                                                                value="<?php echo e(getDesignationname($user->designation_id)); ?>">
                                                                        </div>
                                                                    </div>
                                                                    <input type="hidden" id="designation_id"
                                                                        name="designation_id"
                                                                        value="<?php echo e($user->designation_id); ?>">
                                                                    <div class="col-md-4">
                                                                        <div class="form-group form-input">
                                                                            <label class="form-label">Date and Time</label>
                                                                            <input type="text" id="hod_so_datetime"
                                                                                name="hod_so_datetime"
                                                                                value="<?php echo e(Displaydatetimeformat(now())); ?>"
                                                                                disabled class="form-control datepicker">
                                                                            <input type="hidden" name="datetime"
                                                                                value="<?php echo e(Displaydatetimeformat(now())); ?>" />
                                                                        </div>
                                                                    </div>
                                                                    <?php
                                                                        $firstCa = optional($CaDetails?->first());
                                                                    ?>

                                                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($firstCa->target_date): ?>
                                                                        <input type="hidden" id="assi_target_date"
                                                                            name="assi_target_date"
                                                                            value="<?php echo e(Displaydatetimeformat($firstCa->target_date)); ?>">
                                                                        <input type="hidden" id="assi_role_id"
                                                                            name="assi_role_id"
                                                                            value="<?php echo e($firstCa->nc_created_role_by); ?>">
                                                                        <input type="hidden" id="assi_login_id"
                                                                            name="assi_login_id"
                                                                            value="<?php echo e($firstCa->created_by); ?>">
                                                                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                                                    <div class="col-md-12 mt-2">
                                                                        <div class="form-group form-input">
                                                                            <label
                                                                                class="form-label require">Reason</label>
                                                                            <textarea id="audit_hod_approve_res" class="form-control" name='audit_hod_approve_res' rows="4"
                                                                                cols="4"></textarea>
                                                                            <span class="text-danger audit_hod_approve_res"
                                                                                style="font-size: 12px;"></span>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="form-group m-t-10" style="text-align: center;">
                                                                <div class="col-sm-offset-2 col-sm-12 submit-button">
                                                                    <input type="submit" class="btn btn-success "
                                                                        name="approve" value="Approve" />
                                                                    <input type="submit" class="btn btn-danger "
                                                                        name="reject" value="Reject" />
                                                                </div>
                                                            </div>
                                                        </div>
                                                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(
                                                        (in_array((int) $user_type, $AuditPermission['plant_head']) ||
                                                            in_array((int) $user_type, $AuditPermission['view_ad']) ||
                                                            in_array((int) $user_type, $AuditPermission['view_supadmin'])) &&
                                                            $AuditReportData->audit_plan_app_status == 9): ?>
                                                        <div class="card p-3">
                                                            <div class="container-bg p-9">
                                                                <b>Plant Head Approve Details</b>
                                                            </div>
                                                            <div class="card-body">
                                                                <div class="row">
                                                                    <div class="col-md-4">
                                                                        <div class="form-group form-input">
                                                                            <label class="form-label">Name</label>
                                                                            <input type="text" readonly name="so_name"
                                                                                id='so_name' class="form-control"
                                                                                value="<?php echo e(getUsername($user_id)); ?>">
                                                                        </div>
                                                                        <input type="hidden" id="user_id"
                                                                            name="user_id" value="<?php echo e($user_id); ?>">
                                                                        <input type="hidden" id="audit_plan_auto_id"
                                                                            name="audit_plan_auto_id"
                                                                            value="<?php echo e($AuditReportData->audit_plan_auto_id); ?>">
                                                                        <input type="hidden" id="audit_fk_id"
                                                                            name="audit_fk_id"
                                                                            value="<?php echo e($AuditReportData->audit_fk_id); ?>">
                                                                        <input type="hidden" id="role_id"
                                                                            name="role_id" value="<?php echo e($user->role); ?>">

                                                                    </div>
                                                                    <div class="col-md-4">
                                                                        <div class="form-group form-input">
                                                                            <label class="form-label">Designation</label>
                                                                            <input type="text" readonly
                                                                                name="desg_name" id='desg_name'
                                                                                class="form-control"
                                                                                value="<?php echo e(getDesignationname($user->designation_id)); ?>">
                                                                        </div>
                                                                    </div>
                                                                    <input type="hidden" id="designation_id"
                                                                        name="designation_id"
                                                                        value="<?php echo e($user->designation_id); ?>">
                                                                    <div class="col-md-4">
                                                                        <div class="form-group form-input">
                                                                            <label class="form-label">Date and Time</label>
                                                                            <input type="text" id="hod_so_datetime"
                                                                                name="hod_so_datetime"
                                                                                value="<?php echo e(Displaydatetimeformat(now())); ?>"
                                                                                disabled class="form-control datepicker">
                                                                            <input type="hidden" name="datetime"
                                                                                value="<?php echo e(Displaydatetimeformat(now())); ?>" />
                                                                        </div>
                                                                    </div>

                                                                    <?php
                                                                        $firstCa = optional($CaDetails?->first());
                                                                    ?>
                                                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($firstCa->target_date): ?>
                                                                        <input type="hidden" id="assi_target_date"
                                                                            name="assi_target_date"
                                                                            value="<?php echo e(Displaydatetimeformat($firstCa->first()->target_date)); ?>">
                                                                        <input type="hidden" id="assi_role_id"
                                                                            name="assi_role_id"
                                                                            value="<?php echo e($firstCa->first()->nc_created_role_by); ?>">
                                                                        <input type="hidden" id="assi_login_id"
                                                                            name="assi_login_id"
                                                                            value="<?php echo e($firstCa->first()->created_by); ?>">
                                                                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                                                    <div class="col-md-12 mt-2">
                                                                        <div class="form-group form-input">
                                                                            <label
                                                                                class="form-label require">Reason</label>
                                                                            <textarea id="audit_plant_hd_approve_res" class="form-control" name='audit_plant_hd_approve_res' rows="4"
                                                                                cols="4"></textarea>
                                                                            <span
                                                                                class="text-danger audit_plant_hd_approve_res"
                                                                                style="font-size: 12px;"></span>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="form-group m-t-10" style="text-align: center;">
                                                                <div class="col-sm-offset-2 col-sm-12 submit-button">
                                                                    <input type="submit" class="btn btn-success "
                                                                        name="approve" value="Approve" />
                                                                    <input type="submit" class="btn btn-danger "
                                                                        name="reject" value="Reject" />
                                                                </div>
                                                            </div>
                                                        </div>
                                                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
<?php $__env->stopSection(); ?>
<?php $__env->startPush('script'); ?>
    <script type="text/javascript" nonce="projectcab">
        $(function() {
            $('#audit_report').validate({
                rules: {
                    audit_hod_approve_res: {
                        required: true,
                    },
                    audit_plant_hd_approve_res: {
                        required: true,
                    },
                    audit_plan_approve_res: {
                        required: true,
                    },
                    audit_sched_approve_res: {
                        required: true,
                    },
                    sched_approve_res: {
                        required: true,
                    },
                },
                messages: {
                    audit_hod_approve_res: {
                        required: "<?php echo e(__('Reason is Required')); ?>",
                    },
                    audit_plant_hd_approve_res: {
                        required: "<?php echo e(__('Reason is Required')); ?>",
                    },
                    audit_plan_approve_res: {
                        required: "<?php echo e(__('Reason is Required')); ?>",
                    },
                    audit_sched_approve_res: {
                        required: "<?php echo e(__('Reason is Required')); ?>",
                    },
                    sched_approve_res: {
                        required: "<?php echo e(__('Reason is Required')); ?>",
                    },
                },
                errorElement: 'span',
                errorPlacement: function(error, element) {
                    error.addClass('invalid-feedback');
                    element.closest('.form-input').append(error);
                },
                highlight: function(element, errorClass, validClass) {
                    $(element).addClass('is-invalid');
                },
                unhighlight: function(element, errorClass, validClass) {
                    $(element).removeClass('is-invalid');
                },
                submitHandler: function(form) {
                    form.submit();
                },
                invalidHandler: function(event, validator) {}
            });
        });
    </script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('admin.layouts.layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp8.2\htdocs\NeoEHS_Laravel_Complete_Pack\resources\views\audit_management\audit_report\audit_report_approval.blade.php ENDPATH**/ ?>