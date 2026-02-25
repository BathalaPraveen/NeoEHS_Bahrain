<?php $__env->startSection('title', 'Audit ATAR Approvals'); ?>
<?php $__env->startSection('pageurl', admin_url('audit/atar/list')); ?>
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
        <div class="container-fluid">
            <!--breadcrumb-->
            <div class="card page-breadcrumb d-none d-sm-flex p-2 mb-3">
                <div class="">
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb mb-0 p-0">
                            <li class="breadcrumb-item">
                                <a href="<?php echo e(admin_url('home')); ?>"><i class="bx bx-home-alt"></i></a>
                            </li>
                            <li class="breadcrumb-item">Audit Management</li>
                            <li class="breadcrumb-item"><a href="<?php echo e(admin_url('manage_document/list')); ?>"
                                    class="">Audit ATAR</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Audit ATAR View</li>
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
                                            <h5 class="card-title">View ATAR Report</h5>
                                        </div>
                                        <div class="ms-auto">
                                            <?php if (isset($component)) { $__componentOriginalac7f69088198ba705a69e62a8d0c30a0 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalac7f69088198ba705a69e62a8d0c30a0 = $attributes; } ?>
<?php $component = App\View\Components\ButtonBack::resolve(['href' => ''.e(admin_url('audit/atar/list')).''] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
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
                                    if (isset($AatarCaData)) {
                                        if (
                                            $AatarCaData->audit_app_status == 1 ||
                                            $AatarCaData->audit_app_status == 4
                                        ) {
                                            $url = 'audit/add/saveCaAProveDetails';
                                        } elseif ($AatarCaData->audit_app_status == 2) {
                                            $url = 'audit/add/Final_Approve';
                                        } elseif ($AatarCaData->audit_app_status == 5) {
                                            $url = 'audit/add/overdue_update';
                                        }
                                    }
                                    $AuditPermission = AUDITPERM;
                                ?>
                                <form method="POST" id="atarview" action="<?php echo e(admin_url($url)); ?>"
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
                                                                                    Name</b>
                                                                            </td>
                                                                            <td style="width: 5%; text-align: center;">:
                                                                            </td>
                                                                            <td style="width: 25%; text-align: left;">
                                                                                <?php echo e(getUsername($AuditMainData->audit_reporter_id)); ?>

                                                                            </td>
                                                                            <td style="width: 20%; text-align: left;">
                                                                                <b>Reporter's
                                                                                    Designation</b>
                                                                            </td>
                                                                            <td style="width: 5%; text-align: center;">:
                                                                            </td>
                                                                            <td style="width: 25%; text-align: left;">
                                                                                <?php echo e(getDesignationname($AuditMainData->audit_reporter_desg_id)); ?>

                                                                            </td>
                                                                        </tr>
                                                                        <tr>
                                                                            <td style="width: 20%; text-align: left;">
                                                                                <b>Reported Date
                                                                                    and Time</b>
                                                                            </td>
                                                                            <td style="width: 5%; text-align: center;">:
                                                                            </td>
                                                                            <td style="width: 25%; text-align: left;"
                                                                                colspan="4">
                                                                                <?php echo e(Displaydatetimeformat($AuditMainData->audit_report_datetime)); ?>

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
                                                                                <?php echo e(getCompanyname(isset($AuditMainData->audit_com_id) ? $AuditMainData->audit_com_id : '-')); ?>

                                                                            </td>
                                                                            <td style="width: 20%; text-align: left;">
                                                                                <b><?php echo e(__('common.loc_name')); ?></b>
                                                                            </td>
                                                                            <td style="width: 5%; text-align: center;">:
                                                                            </td>
                                                                            <td style="width: 25%; text-align: left;">
                                                                                <?php echo e(getLocationname(isset($AuditMainData->audit_spec_loc_id) ? $AuditMainData->audit_spec_loc_id : '-')); ?>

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
                                                                                <?php echo e(getUnitname(isset($AuditMainData->audit_loc_id) ? $AuditMainData->audit_loc_id : '-')); ?>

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
                                                                                <?php echo e($AuditMainData->audit_id ? $AuditMainData->audit_id : '-'); ?>

                                                                            </td>
                                                                            <td style="width: 20%; text-align: left;">
                                                                                <b>Audit Type</b>
                                                                            </td>
                                                                            <td style="width: 5%; text-align: center;">:
                                                                            </td>
                                                                            <td style="width: 25%; text-align: left;">
                                                                                <?php echo e(getAuditTypename(isset($AuditMainData->audit_type) ? $AuditMainData->audit_type : '-')); ?>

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
                                                                                <?php echo $AuditMainData->standards; ?>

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
                                                                                <?php echo $AuditMainData->scope; ?>

                                                                            </td>
                                                                        <tr>
                                                                            <td style="width: 20%; text-align: left;">
                                                                                <b>Criteria</b>
                                                                            </td>
                                                                            <td style="width: 5%; text-align: center;">:
                                                                            </td>
                                                                            <td style="width: 25%; text-align: left;"
                                                                                colspan="4">
                                                                                <?php echo $AuditMainData->criteria; ?>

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
                                                                                <?php echo $AuditMainData->objective; ?>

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
                                                                                <b>Auditor</b>
                                                                            </td>
                                                                            <td style="width: 5%; text-align: center;">:
                                                                            </td>
                                                                            <td style="width: 25%; text-align: left;">
                                                                                <?php echo e(implode(', ', array_map(fn($id) => getUsername($id), explode(',', $AuditReportData->auditor)))); ?>

                                                                            </td>
                                                                            <td style="width: 20%; text-align: left;">
                                                                                <b>Lead
                                                                                    Auditor</b>
                                                                            </td>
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

                                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($AatarCaData->audit_app_status > 1 && $log_data->count() > 0): ?>
                                                        <div class="card p-3">
                                                            <div class="container-bg p-9">
                                                                <b>Action Details</b>
                                                            </div>
                                                            <div class="card-body p-0">
                                                                <div class="table-responsive ">
                                                                    <table class="table">
                                                                        <thead>
                                                                            <tr>
                                                                                <th
                                                                                    style="text-align: center;border:solid 1px #ccc">
                                                                                    S.No</th>
                                                                                <th
                                                                                    style="text-align: center;border:solid 1px #ccc">
                                                                                    Action Description
                                                                                </th>
                                                                                <th
                                                                                    style="text-align: center;border:solid 1px #ccc">
                                                                                    Date/Time</th>
                                                                                <th
                                                                                    style="text-align: center;border:solid 1px #ccc">
                                                                                    Attachments</th>
                                                                            </tr>
                                                                        </thead>
                                                                        <tbody>
                                                                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $log_data; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $log): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                                                                                <?php
                                                                                    $matchingFiles = $image->where(
                                                                                        'fk_audit_main_id',
                                                                                        $log->ca_log_id,
                                                                                    );
                                                                                    $rowSpan = max(
                                                                                        1,
                                                                                        $matchingFiles->count(),
                                                                                    );
                                                                                ?>
                                                                                <tr>
                                                                                    <td rowspan="<?php echo e($rowSpan); ?>">
                                                                                        <?php echo e($index + 1); ?>

                                                                                    </td>
                                                                                    <td class="text-start"
                                                                                        rowspan="<?php echo e($rowSpan); ?>">
                                                                                        <?php echo e($log->fk_audit_ca_desc); ?></td>
                                                                                    <td rowspan="<?php echo e($rowSpan); ?>">
                                                                                        <?php echo e(Displaydateformat($log->fk_audit_ca_datetime)); ?>

                                                                                    </td>

                                                                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($matchingFiles->count() > 0): ?>
                                                                                        <?php
                                                                                            $firstFile = $matchingFiles->first();
                                                                                            $ext = strtolower(
                                                                                                pathinfo(
                                                                                                    $firstFile->audit_file_path,
                                                                                                    PATHINFO_EXTENSION,
                                                                                                ),
                                                                                            );
                                                                                        ?>
                                                                                        <td>
                                                                                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(in_array($ext, ['jpg', 'jpeg', 'png', 'gif', 'bmp'])): ?>
                                                                                                <img src="<?php echo e(asset($firstFile->audit_file_path)); ?>"
                                                                                                    class="img-thumbnail"
                                                                                                    style="max-width: 100px; max-height: 100px;">
                                                                                            <?php else: ?>
                                                                                                <a href="<?php echo e(asset($firstFile->audit_file_path)); ?>"
                                                                                                    target="_blank">
                                                                                                    📄 View Document
                                                                                                </a>
                                                                                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                                                                        </td>
                                                                                    <?php else: ?>
                                                                                        <td>No attachments</td>
                                                                                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                                                                </tr>

                                                                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $matchingFiles->slice(1); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $file): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                                                                                    <?php
                                                                                        $ext = strtolower(
                                                                                            pathinfo(
                                                                                                $file->audit_file_path,
                                                                                                PATHINFO_EXTENSION,
                                                                                            ),
                                                                                        );
                                                                                    ?>
                                                                                    <tr>
                                                                                        <td>
                                                                                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(in_array($ext, ['jpg', 'jpeg', 'png', 'gif', 'bmp'])): ?>
                                                                                                <img src="<?php echo e(asset($file->audit_file_path)); ?>"
                                                                                                    class="img-thumbnail"
                                                                                                    style="max-width: 100px; max-height: 100px;">
                                                                                            <?php else: ?>
                                                                                                <a href="<?php echo e(asset($file->audit_file_path)); ?>"
                                                                                                    target="_blank">
                                                                                                    📄 View Document
                                                                                                </a>
                                                                                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                                                                        </td>
                                                                                    </tr>
                                                                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                                                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                                                        </tbody>
                                                                    </table>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($PlantApprovalDetails->count() > 0): ?>
                                                        <div class="card p-3">
                                                            <div class="container-bg p-9">
                                                                <b>Plant Head Approve Details</b>
                                                            </div>
                                                            <div class="card-body p-0 ">
                                                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $PlantApprovalDetails; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $Plantdata): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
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
                                                                                        <?php echo e(Displaydatetimeformat($Plantdata->fk_uh_datetime) ?? '-'); ?>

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
                                                                                        <?php echo e(getUsername($Plantdata->fk_uh_login_id) ?? '-'); ?>

                                                                                    </td>
                                                                                    <td
                                                                                        style="width: 20%; text-align: left;">
                                                                                        <b>CA Assigned To</b>
                                                                                    </td>
                                                                                    <td
                                                                                        style="width: 5%; text-align: center;">
                                                                                        :</td>
                                                                                    <td
                                                                                        style="width: 25%; text-align: left;">
                                                                                        <?php echo e(getUsername($Plantdata->fk_assigner_role_id) ?? '-'); ?>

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
                                                                                            <?php echo e($Plantdata->fk_uh_app_desc); ?>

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
                                                                                            <?php echo e($Plantdata->fk_uh_app_desc); ?>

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
                                                        ((in_array((int) $user_type, $AuditPermission['view_ad']) ||
                                                            in_array((int) $user_type, $AuditPermission['view_supadmin']) ||
                                                            $AatarCaData->action_by == $user_id) &&
                                                            $AatarCaData->audit_app_status == 1) ||
                                                            $AatarCaData->audit_app_status == 4): ?>
                                                        <div class="card p-3">
                                                            <div class="container-bg p-9">
                                                                <b>Action Taken</b>
                                                            </div>
                                                            <div class="card-body">
                                                                <div class="row">
                                                                    <input type="hidden" id="user_id" name="user_id"
                                                                        value="<?php echo e($user_id); ?>">
                                                                    <input type="hidden" id="role_id" name="role_id"
                                                                        value="<?php echo e($user->role); ?>">
                                                                    <input type="hidden" id="ca_id" name="ca_id"
                                                                        value="<?php echo e($AatarCaData->nc_id); ?>">
                                                                    <input type="hidden" id="main_id" name="main_id"
                                                                        value="<?php echo e($AuditReportData->audit_fk_id); ?>">
                                                                    <input type="hidden" id="plan_id" name="plan_id"
                                                                        value="<?php echo e($AuditReportData->audit_plan_auto_id); ?>">
                                                                    <input type="hidden" id="designation_id"
                                                                        name="designation_id"
                                                                        value="<?php echo e($user->designation_id); ?>">
                                                                    <input type="hidden" name="datetime"
                                                                        value="<?php echo e(Displaydatetimeformat(now())); ?>" />
                                                                    <div class="col-md-12">
                                                                        <div class="form-group form-input">
                                                                            <label
                                                                                class="form-label require">Description</label>
                                                                            <textarea id="assigner_desc" class="form-control" placeholder="Enter Description" name='assigner_desc'
                                                                                rows="4" cols="4"></textarea>
                                                                            <span
                                                                                class="text-danger other_cert_start_date_error"
                                                                                style="font-size: 12px;"></span>
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-md-12 mt-2 float-end">
                                                                        <span
                                                                            class="btn btn-xs btn-success float-end addMorcerti"><i
                                                                                class="fa fa-plus-square"> Add
                                                                                More</i></span>
                                                                    </div>
                                                                    <div class="col-md-12 competency-details">
                                                                        <div class="row">
                                                                            <div class="col-md-4 mt-2">
                                                                                <label class="mb-2">Image Upload</label>
                                                                                <div class="form-group form-input">
                                                                                    <div class="fileinput fileinput-new"
                                                                                        data-provides="fileinput">
                                                                                        <div class="fileinput-preview img-thumbnail"
                                                                                            data-trigger="fileinput"
                                                                                            style="width: 200px; height: 150px;">
                                                                                            <img
                                                                                                src="<?php echo e(asset('assets/images/photo.png')); ?>" />
                                                                                        </div>
                                                                                        <div style="margin-right: 5px;">
                                                                                            <span class="btn-file"
                                                                                                style="display: inline-block;">
                                                                                                <span
                                                                                                    class="btn btn-sm btn-primary fileinput-new">Upload
                                                                                                    attachment</span>
                                                                                                <span
                                                                                                    class="btn btn-sm btn-warning fileinput-exists">Change</span>
                                                                                                <input type="file"
                                                                                                    name="useeafterfix[]"
                                                                                                    class="form-control other_competency_certi"
                                                                                                    accept="image/*,application/pdf"><br>
                                                                                        </div>
                                                                                    </div>
                                                                                    <span
                                                                                        class="error fileuploaderror"></span>
                                                                                </div><br>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="submit-button" style="text-align: right;">
                                                            <?php if (isset($component)) { $__componentOriginalb2263bb965631cc0b581535af1f1cd26 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalb2263bb965631cc0b581535af1f1cd26 = $attributes; } ?>
<?php $component = App\View\Components\ButtonSubmit::resolve(['class' => 'submit'] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('button-submit'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\ButtonSubmit::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>
 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalb2263bb965631cc0b581535af1f1cd26)): ?>
<?php $attributes = $__attributesOriginalb2263bb965631cc0b581535af1f1cd26; ?>
<?php unset($__attributesOriginalb2263bb965631cc0b581535af1f1cd26); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalb2263bb965631cc0b581535af1f1cd26)): ?>
<?php $component = $__componentOriginalb2263bb965631cc0b581535af1f1cd26; ?>
<?php unset($__componentOriginalb2263bb965631cc0b581535af1f1cd26); ?>
<?php endif; ?>
                                                        </div>
                                                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(
                                                        (in_array((int) $user_type, $AuditPermission['plant_head']) ||
                                                            in_array((int) $user_type, $AuditPermission['view_supadmin'])) &&
                                                            $AatarCaData->audit_app_status == 2): ?>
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
                                                                        <input type="hidden" id="role_id"
                                                                            name="role_id" value="<?php echo e($user->role); ?>">
                                                                        <input type="hidden" id="ca_id"
                                                                            name="ca_id"
                                                                            value="<?php echo e($AatarCaData->nc_id); ?>">
                                                                        <input type="hidden" id="main_id"
                                                                            name="main_id"
                                                                            value="<?php echo e($AuditReportData->audit_fk_id); ?>">
                                                                        <input type="hidden" id="plan_id"
                                                                            name="plan_id"
                                                                            value="<?php echo e($AuditReportData->audit_plan_auto_id); ?>">
                                                                        <input type="hidden" id="designation_id"
                                                                            name="designation_id"
                                                                            value="<?php echo e($user->designation_id); ?>">
                                                                        <input type="hidden" name="datetime"
                                                                            value="<?php echo e(Displaydatetimeformat(now())); ?>" />
                                                                        <input type="hidden" id="fk_assiner_login_id"
                                                                            name="fk_assiner_login_id"
                                                                            value="<?php echo e($AatarCaData->action_by); ?>">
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
                                                                    <div class="col-md-4">
                                                                        <div class="form-group form-input">
                                                                            <label class="form-label">Date and Time</label>
                                                                            <input type="text" id="planthd_so_datetime"
                                                                                name="planthd_so_datetime"
                                                                                value="<?php echo e(Displaydatetimeformat(now())); ?>"
                                                                                disabled class="form-control datepicker">
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-md-12 mt-2">
                                                                        <div class="form-group form-input">
                                                                            <label
                                                                                class="form-label require">Reason</label>
                                                                            <textarea id="atar_plant_hd_approve_res" class="form-control" name='atar_plant_hd_approve_res' rows="4"
                                                                                cols="4"></textarea>
                                                                            <span
                                                                                class="text-danger atar_plant_hd_approve_res"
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
                                                            in_array((int) $user_type, $AuditPermission['view_supadmin'])) &&
                                                            $AatarCaData->audit_app_status == 5): ?>
                                                        <div class="card p-3">
                                                            <div class="container-bg p-9">
                                                                <b>Action Details</b>
                                                            </div>
                                                            <input type="hidden" id="user_id" name="user_id"
                                                                value="<?php echo e($user_id); ?>">
                                                            <input type="hidden" id="role_id" name="role_id"
                                                                value="<?php echo e($user->role); ?>">
                                                            <div class="corract">
                                                                <div class="table-responsive">
                                                                    <table class="table table-bordered table-hover"
                                                                        id="capatab">
                                                                        <thead class="thead-light">
                                                                            <tr>
                                                                                <th style="width:10%;">Non Conformity</th>
                                                                                <th style="width:20%;">Description</th>
                                                                                <th style="width:15%;">Action By</th>
                                                                                <th style="width:10%;">Target Date</th>
                                                                            </tr>
                                                                        </thead>
                                                                        <tbody class="capa" id="capabody">
                                                                            <tr data-attr="" id="capa">
                                                                                <td>
                                                                                    <div class="form-group">
                                                                                        <div
                                                                                            class="custom-control custom-radio">
                                                                                            <input type="radio"
                                                                                                class="form-check-input"
                                                                                                id="critical"
                                                                                                name="non_con"
                                                                                                value="0"
                                                                                                <?php echo e($AatarCaData->nc_type == 0 ? 'checked' : ''); ?>>
                                                                                            <label
                                                                                                class="custom-control-label"
                                                                                                for="critical">Critical</label>
                                                                                        </div>
                                                                                        <div
                                                                                            class="custom-control custom-radio">
                                                                                            <input type="radio"
                                                                                                class="form-check-input"
                                                                                                id="major"
                                                                                                name="non_con"
                                                                                                value="1"
                                                                                                <?php echo e($AatarCaData->nc_type == 1 ? 'checked' : ''); ?>>
                                                                                            <label
                                                                                                class="custom-control-label"
                                                                                                for="major">Major</label>
                                                                                        </div>
                                                                                        <div
                                                                                            class="custom-control custom-radio">
                                                                                            <input type="radio"
                                                                                                class="form-check-input"
                                                                                                id="minor"
                                                                                                name="non_con"
                                                                                                value="2"
                                                                                                <?php echo e($AatarCaData->nc_type == 2 ? 'checked' : ''); ?>>
                                                                                            <label
                                                                                                class="custom-control-label"
                                                                                                for="mino">Minor</label>
                                                                                        </div>
                                                                                    </div>
                                                                                </td>
                                                                                <td>
                                                                                    <textarea name="desc" class="form-control descsr" rows="3"><?php echo e($AatarCaData->nc_description); ?></textarea>
                                                                                </td>
                                                                                <input type='hidden' name='nc_id'
                                                                                    value="<?php echo $AatarCaData->nc_id; ?>">
                                                                                <td>
                                                                                    <select
                                                                                        class="form-control select2 action_by"
                                                                                        id="action_by" name="action_by">
                                                                                        <option value="">Select
                                                                                        </option>
                                                                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $employee; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $emp_name): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                                                                                            <option
                                                                                                value="<?php echo e(encryptId($emp_name->id)); ?>"
                                                                                                data-name="<?php echo e($emp_name->emp_name); ?>"
                                                                                                <?php echo e($emp_name->id == $AatarCaData->action_by ? 'selected' : ''); ?>>
                                                                                                <?php echo e($emp_name->emp_name); ?>

                                                                                            </option>
                                                                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                                                                    </select>
                                                                                </td>
                                                                                <td>
                                                                                    <input type="text"
                                                                                        class="form-control datepicker target_date"
                                                                                        autocomplete="off"
                                                                                        name="target_date"
                                                                                        value="<?php echo e(Displaydateformat($AatarCaData->target_date)); ?>">
                                                                                </td>
                                                                            </tr>
                                                                        </tbody>
                                                                    </table>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="submit-button" style="text-align: right;">
                                                            <?php if (isset($component)) { $__componentOriginalb2263bb965631cc0b581535af1f1cd26 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalb2263bb965631cc0b581535af1f1cd26 = $attributes; } ?>
<?php $component = App\View\Components\ButtonSubmit::resolve(['class' => 'submit'] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('button-submit'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\ButtonSubmit::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>
 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalb2263bb965631cc0b581535af1f1cd26)): ?>
<?php $attributes = $__attributesOriginalb2263bb965631cc0b581535af1f1cd26; ?>
<?php unset($__attributesOriginalb2263bb965631cc0b581535af1f1cd26); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalb2263bb965631cc0b581535af1f1cd26)): ?>
<?php $component = $__componentOriginalb2263bb965631cc0b581535af1f1cd26; ?>
<?php unset($__componentOriginalb2263bb965631cc0b581535af1f1cd26); ?>
<?php endif; ?>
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
    <script type="text/javascript">
        $(".select2").select2();
        $(".datepicker").datepicker({
            autoclose: true,
            startDate: new Date(),
            format: 'dd-mm-yyyy',
            todayHighlight: true
        }).on('changeDate', function(selected) {
            var minDate = new Date(selected.date.valueOf());
        });
        $(document).on('click', '.addMorcerti', function(e) {
            e.preventDefault();
            let newFields = `
            <div class="col-sm-4 mt-3">
                <span class="float-right removeCertinew "><i class="fa fa-trash text-danger" style="color:red!important;cursor:pointer;"></i></span>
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

        $(function() {
            $.validator.addMethod("dateNotPast", function(value, element) {
                if (value === '') return true;
                var parts = value.split('-');
                if (parts.length !== 3) return false;
                var inputDate = new Date(parts[2], parts[1] - 1, parts[0]);
                var today = new Date();
                today.setHours(0, 0, 0, 0);
                inputDate.setHours(0, 0, 0, 0);
                return inputDate >= today;
            }, "Target Date cannot be in the past");

            $('#atarview').validate({
                rules: {
                    assigner_desc: {
                        required: true
                    },
                    atar_plant_hd_approve_res: {
                        required: true
                    },
                    non_con: {
                        required: true
                    },
                    desc: {
                        required: true
                    },
                    action_by: {
                        required: true
                    },
                    target_date: {
                        required: true,
                        dateNotPast: true
                    }
                },
                messages: {
                    assigner_desc: {
                        required: "Description is Required"
                    },
                    atar_plant_hd_approve_res: {
                        required: "Reason is Required"
                    },
                    non_con: {
                        required: "Please select NC Type (Critical/Major/Minor)"
                    },
                    desc: {
                        required: "Description is required"
                    },
                    action_by: {
                        required: "Action By is required"
                    },
                    target_date: {
                        required: "Target Date is required",
                        dateNotPast: "Target Date cannot be in the past"
                    }
                },
                errorElement: 'span',
                errorPlacement: function(error, element) {
                    error.addClass('invalid-feedback');

                    if (element.is(':radio')) {
                        element.closest('.form-group').append(error);
                    } else if (element.closest('.form-group').length) {
                        element.closest('.form-group').append(error);
                    } else if (element.closest('td').length) {
                        element.closest('td').append(error);
                    } else {
                        element.parent().append(error);
                    }
                },
                highlight: function(element) {
                    $(element).addClass('is-invalid');
                },
                unhighlight: function(element) {
                    $(element).removeClass('is-invalid');
                },
                submitHandler: function(form) {
                    form.submit();
                }
            });
        });
    </script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('admin.layouts.layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp8.2\htdocs\NeoEHS_Laravel_Complete_Pack\resources\views\audit_management\atar\view.blade.php ENDPATH**/ ?>