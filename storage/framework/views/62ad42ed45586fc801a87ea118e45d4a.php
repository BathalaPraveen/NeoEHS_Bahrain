<?php $__env->startSection('title', 'View Schedule Details'); ?>
<?php $__env->startSection('pageurl', admin_url('machinary/schedule')); ?>
<?php $__env->startPush('style'); ?>
    <style>
        .table td {
            border: 1px solid #ccc;
            padding: 8px;
            text-align: center;
        }

        #obs_assigner_target_date:disabled,
        #fk_obs_so_datetime:disabled {
            background-color: #e9ecef !important;
            color: #495057;
            opacity: 1;
        }

        span#useeafterfix\[\]-error {
            padding: 86px;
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
                            <li class="breadcrumb-item">Machinery Management</li>
                            <li class="breadcrumb-item"><a href="<?php echo e(admin_url('machinary/schedule')); ?>"
                                    class="">Schedule </a></li>
                            <li class="breadcrumb-item active" aria-current="page">Schedule View</li>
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
                                            <h5 class="card-title">View Schedule Details</h5>
                                        </div>
                                        <div class="ms-auto">
                                            <?php if (isset($component)) { $__componentOriginalac7f69088198ba705a69e62a8d0c30a0 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalac7f69088198ba705a69e62a8d0c30a0 = $attributes; } ?>
<?php $component = App\View\Components\ButtonBack::resolve(['href' => ''.e(admin_url('machinary/schedule')).''] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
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
                                <div class="card">
                                    <div class="card-body ">
                                        <div class="row">
                                            <div class="col-12">
                                                <div class="card p-3">
                                                    <div class="container-bg p-9">
                                                        <b>Schedule Details</b>
                                                    </div>
                                                    
                                                    <div class="card-body p-0">
                                                        <div class="table-responsive table-bordered">
                                                            <table class="table" style="width: 100%; margin-bottom: 0;">
                                                                <tbody>
                                                                    <tr>
                                                                        <td style="width: 20%; text-align: left;">
                                                                            <b>Schedule ID</b>
                                                                        </td>
                                                                        <td style="width: 5%; text-align: center;">:</td>
                                                                        <td style="width: 25%; text-align: left;">
                                                                            <?php echo e($listScheduledata->schedule_un_id); ?>

                                                                        </td>
                                                                        <td style="width: 20%; text-align: left;">
                                                                            <b>Machine Name</b>
                                                                        </td>
                                                                        <td style="width: 5%; text-align: center;">:</td>
                                                                        <td style="width: 25%; text-align: left;">
                                                                            <?php echo e(getMachinename($listScheduledata->machine_name) ?: '-'); ?>

                                                                        </td>
                                                                    </tr>
                                                                    <tr>
                                                                        <td style="width: 20%; text-align: left;">
                                                                            <b>Maintenance Type</b>
                                                                        </td>
                                                                        <td style="width: 5%; text-align: center;">:</td>
                                                                        <td style="width: 25%; text-align: left;">
                                                                            <?php echo e(getMachinetype($listScheduledata->maintenance_type) ?: '-'); ?>

                                                                        </td>
                                                                        <td style="width: 20%; text-align: left;">
                                                                            <b>Maintenance Date</b>
                                                                        </td>
                                                                        <td style="width: 5%; text-align: center;">:</td>
                                                                        <td style="width: 25%; text-align: left;">
                                                                            <?php echo e(Displaydateformat($listScheduledata->maintenance_date) ?: '-'); ?>

                                                                    </tr>
                                                                    <tr>
                                                                        <td style="width: 20%; text-align: left;">
                                                                            <b>Engineer Name </b>
                                                                        </td>
                                                                        <td style="width: 5%; text-align: center;">:</td>
                                                                        <td style="width: 25%; text-align: left;">
                                                                            <?php echo e(getUsername($listScheduledata->engineer_name) ?: '-'); ?>

                                                                        <td style="width: 20%; text-align: left;">
                                                                            <b>Alert Before</b>
                                                                        </td>
                                                                        <td style="width: 5%; text-align: center;">:</td>
                                                                        <td style="width: 25%; text-align: left;">
                                                                            <?php echo e($listScheduledata->alert_before ?: '-'); ?>

                                                                    </tr>
                                                                    <tr>
                                                                        <td style="width: 20%; text-align: left;">
                                                                            <b>Alert Before Type</b>
                                                                        </td>
                                                                        <td style="width: 5%; text-align: center;">:</td>
                                                                        <td style="width: 25%; text-align: left;">
                                                                            <?php echo e($warrantyTypes[$listScheduledata->alert_before_type] ?: '-'); ?>

                                                                        <td style="width: 20%; text-align: left;">
                                                                            <b>Alert Interval</b>
                                                                        </td>
                                                                        <td style="width: 5%; text-align: center;">:</td>
                                                                        <td style="width: 25%; text-align: left;">
                                                                            <?php echo e($listScheduledata->alert_interval ?: '-'); ?>

                                                                    </tr>
                                                                    <tr>
                                                                        <td style="width: 20%; text-align: left;">
                                                                            <b>Alert Interval Type</b>
                                                                        </td>
                                                                        <td style="width: 5%; text-align: center;">:</td>
                                                                        <td style="width: 25%; text-align: left;">
                                                                            <?php echo e($warrantyTypes[$listScheduledata->alert_interval_type] ?: '-'); ?>

                                                                        <td style="width: 20%; text-align: left;">
                                                                            <b>Alert Format</b>
                                                                        </td>
                                                                        <td style="width: 5%; text-align: center;">:</td>
                                                                        <td style="width: 25%; text-align: left;">
                                                                            <?php echo e($AlertFormate[$listScheduledata->alert_format] ?? '-'); ?>

                                                                        </td>
                                                                    </tr>
                                                                    <tr>
                                                                        <td style="width: 20%; text-align: left;">
                                                                            <b>Description</b>
                                                                        </td>
                                                                        <td style="width: 5%; text-align: center;">:</td>
                                                                        <td style="width: 25%; text-align: left;"
                                                                            colspan="4">
                                                                            <?php echo e(strip_tags($listScheduledata->schedule_desc) ?: '-'); ?>

                                                                    </tr>
                                                                </tbody>
                                                            </table>
                                                        </div>
                                                    </div>
                                                </div>

                                                
                                                <?php
                                                    $url = '';
                                                    if (isset($listScheduledata)) {
                                                        if ($listScheduledata->opertional_status == 1) {
                                                            $url = 'machinary/schedule/report/submit';
                                                        } elseif (
                                                            $listScheduledata->opertional_status == 2 ||
                                                            $listScheduledata->opertional_status == 6
                                                        ) {
                                                            $url = 'machinary/schedule/reportupdate';
                                                        } elseif ($listScheduledata->opertional_status == 3) {
                                                            $url = 'machinary/schedule/approve';
                                                        }
                                                    }
                                                    $Permission = PERMIS;
                                                ?>


                                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($ApprovalLogData->count() > 0): ?>
                                                    <div class="card p-3">
                                                        <div class="container-bg p-9">
                                                            <b>Approve Details</b>
                                                        </div>
                                                        <div class="card-body p-0 ">
                                                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $ApprovalLogData; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $approvdata): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                                                                <div class="table-responsive table-bordered">
                                                                    <table class="table mt-2"
                                                                        style="width: 100%; margin-bottom: 0;">
                                                                        <tbody>
                                                                            <tr>
                                                                                <td style="width: 20%; text-align: left;">
                                                                                    <b>Status</b>
                                                                                </td>
                                                                                <td style="width: 5%; text-align: center;">
                                                                                    :</td>
                                                                                <td style="width: 25%; text-align: left;">
                                                                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($approvdata->approval_type_id == 1): ?>
                                                                                        <span
                                                                                            class="badge bg-success">Approved</span>
                                                                                    <?php else: ?>
                                                                                        <span
                                                                                            class="badge bg-danger">Rejected</span>
                                                                                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                                                                </td>
                                                                                <td style="width: 20%; text-align: left;">
                                                                                    <b>Approved/Rejected Date & Time</b>
                                                                                </td>
                                                                                <td style="width: 5%; text-align: center;">
                                                                                    :</td>
                                                                                <td style="width: 25%; text-align: left;">
                                                                                    <?php echo e(Displaydatetimeformat($approvdata->fk_uh_datetime) ?? '-'); ?>

                                                                                </td>
                                                                            </tr>
                                                                            <tr>
                                                                                <td style="width: 20%; text-align: left;">
                                                                                    <b>Approved/Rejected By</b>
                                                                                </td>
                                                                                <td style="width: 5%; text-align: center;">
                                                                                    :</td>
                                                                                <td style="width: 25%; text-align: left;">
                                                                                    <?php echo e(getUsername($approvdata->fk_uh_login_id) ?? '-'); ?>

                                                                                </td>
                                                                                <td style="width: 20%; text-align: left;">
                                                                                    <b>Approver Designation</b>
                                                                                </td>
                                                                                <td style="width: 5%; text-align: center;">
                                                                                    :</td>
                                                                                <td style="width: 25%; text-align: left;">
                                                                                    <?php echo e(getDesignationname($approvdata->fk_uh_des_id) ?? '-'); ?>

                                                                                </td>
                                                                            </tr>
                                                                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($approvdata->approval_type_id == 2): ?>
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
                                                                                        <?php echo e($approvdata->fk_uh_rej_desc); ?>

                                                                                    </td>
                                                                                </tr>
                                                                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                                                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($approvdata->approval_type_id == 1): ?>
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
                                                                                        <?php echo e($approvdata->fk_uh_app_desc); ?>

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
                                                <div class="basic-form">
                                                    <form method="POST" id="schedule_form"
                                                        action="<?php echo e(admin_url($url)); ?>"enctype="multipart/form-data">
                                                        <?php echo csrf_field(); ?>
                                                        <input type="hidden" name="reported_by" id="reported_by"
                                                            value="<?php echo e($user_id); ?>">
                                                        <input type="hidden" name="scheduled_by" id="scheduled_by"
                                                            value="<?php echo e($listScheduledata->reported_by); ?>">
                                                        <input type="hidden" name="sche_main_id" id="sche_main_id"
                                                            value="<?php echo e($listScheduledata->id); ?>">
                                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!empty($ScheduleReportdata) && in_array($listScheduledata->opertional_status, [3, 4, 5, 6])): ?>
                                                            <div class="card p-3">
                                                                <div class="container-bg p-9">
                                                                    <b>Spare Parts Details</b>
                                                                </div>
                                                                <div class="card-body p-0">
                                                                    <div class="table-responsive table-bordered">
                                                                        <table class="table"
                                                                            style="width: 100%; margin-bottom: 0;">
                                                                            <tbody>
                                                                                <tr>
                                                                                    <td
                                                                                        style="width: 20%; text-align: left;">
                                                                                        <b>Spare Part</b>
                                                                                    </td>
                                                                                    <td
                                                                                        style="width: 5%; text-align: center;">
                                                                                        :</td>
                                                                                    <td
                                                                                        style="width: 25%; text-align: left;">
                                                                                        <?php echo e(getSparePart($ScheduleReportdata->spare_part)); ?>

                                                                                    </td>
                                                                                    <td
                                                                                        style="width: 20%; text-align: left;">
                                                                                        <b>Status</b>
                                                                                    </td>
                                                                                    <td
                                                                                        style="width: 5%; text-align: center;">
                                                                                        :</td>
                                                                                    <td
                                                                                        style="width: 25%; text-align: left;">
                                                                                        <?php echo e(strip_tags(getMachScheStatus($listScheduledata->opertional_status)) ?: '-'); ?>

                                                                                    </td>
                                                                                </tr>
                                                                                <tr>
                                                                                    <td
                                                                                        style="width: 20%; text-align: left;">
                                                                                        <b>Engineer Name </b>
                                                                                    </td>
                                                                                    <td
                                                                                        style="width: 5%; text-align: center;">
                                                                                        :</td>
                                                                                    <td style="width: 25%; text-align: left;"
                                                                                        colspan="4">
                                                                                        <?php echo e(strip_tags(getUsername($ScheduleReportdata->reported_by)) ?: '-'); ?>

                                                                                </tr>
                                                                                <tr>
                                                                                    <td
                                                                                        style="width: 20%; text-align: left;">
                                                                                        <b>Description</b>
                                                                                    </td>
                                                                                    <td
                                                                                        style="width: 5%; text-align: center;">
                                                                                        :</td>
                                                                                    <td style="width: 25%; text-align: left;"
                                                                                        colspan="4">
                                                                                        <?php echo e(strip_tags($ScheduleReportdata->description) ?: '-'); ?>

                                                                                </tr>
                                                                            </tbody>
                                                                        </table>
                                                                    </div>
                                                                </div>
                                                                </div>
                                                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(
                                                            ($listScheduledata->engineer_name == $user_id || $user_id == ROLE_SUPERADMIN) &&
                                                                in_array($listScheduledata->opertional_status, [1, 2, 6])): ?>

                                                                <div class="card p-3">
                                                                    <div class="container-bg p-9">
                                                                        <b>Spare Parts Details</b>
                                                                    </div>
                                                                    <div class="row">
                                                                        <div class="col-md-4 mt-2">
                                                                            <div class="form-group form-input ">
                                                                                <label class="form-label require">Spare
                                                                                    Part</label>
                                                                                <?php
                                                                                    $selectedSpares = [];
                                                                                    if (
                                                                                        !empty(
                                                                                            $ScheduleReportdata->spare_part
                                                                                        )
                                                                                    ) {
                                                                                        $selectedSpares = explode(
                                                                                            ',',
                                                                                            $ScheduleReportdata->spare_part,
                                                                                        );
                                                                                    }
                                                                                ?>
                                                                                <select name="spare_part[]"
                                                                                    id="spare_part"
                                                                                    class="form-control select2" multiple
                                                                                    style="width:100%">
                                                                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $SparepartList; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $spare): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                                                                                        <option
                                                                                            value="<?php echo e(encryptId($spare->id)); ?>"
                                                                                            <?php echo e(in_array($spare->id, $selectedSpares) ? 'selected' : ''); ?>>
                                                                                            <?php echo e($spare->sparepart_name); ?>

                                                                                        </option>
                                                                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                                                                </select>
                                                                            </div>
                                                                        </div>
                                                                        <div class="col-md-4 mt-2">
                                                                            <div class="form-group form-input">
                                                                                <label
                                                                                    class="form-label require">Status</label>
                                                                                <select name="status" id="status"
                                                                                    class="form-control select2">
                                                                                    <option value="">Select
                                                                                    </option>
                                                                                    <option value="2"
                                                                                        <?php echo e(isset($listScheduledata) && $listScheduledata->opertional_status == 2 ? 'selected' : ''); ?>>
                                                                                        In Progress
                                                                                    </option>
                                                                                    <option value="3"
                                                                                        <?php echo e(isset($listScheduledata) && $listScheduledata->opertional_status == 3 ? 'selected' : ''); ?>>
                                                                                        Completed
                                                                                    </option>
                                                                                </select>
                                                                                <span
                                                                                    class="text-danger alert_before_error"
                                                                                    style="font-size: 12px;"></span>
                                                                            </div>
                                                                        </div>
                                                                        <div class="col-md-12 form-input mt-2">
                                                                            <label class="form-label">Description</label>
                                                                            <textarea name="schedule_desc" id="schedule_desc" ckedit="ckeditor"><?php echo $ScheduleReportdata->description ?? ''; ?></textarea>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <hr>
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
                                                    (in_array((int) $user_type, $Permission['approve']) || in_array((int) $user_type, $Permission['view_supadmin'])) &&
                                                        $listScheduledata->opertional_status == 3): ?>
                                                    <div class="card p-3">
                                                        <div class="container-bg p-9">
                                                            <b> Approve Details</b>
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
                                                                </div>
                                                                <div class="col-md-4">
                                                                    <div class="form-group form-input">
                                                                        <label class="form-label">Designation</label>
                                                                        <input type="text" readonly name="desg_name"
                                                                            id='desg_name' class="form-control"
                                                                            value="<?php echo e(getDesignationname($user->designation_id)); ?>">
                                                                    </div>
                                                                    <input type="hidden" name="desg_id" id="desg_id"
                                                                        value="<?php echo e($user->designation_id); ?>">
                                                                    <input type="hidden" name="role" id="role"
                                                                        value="<?php echo e($user_type); ?>">
                                                                </div>
                                                                <div class="col-md-4">
                                                                    <div class="form-group form-input">
                                                                        <label class="form-label">Date and
                                                                            Time</label>
                                                                        <input type="text" id="planthd_so_datetime"
                                                                            name="planthd_so_datetime"
                                                                            value="<?php echo e(Displaydatetimeformat(now())); ?>"
                                                                            disabled class="form-control datepicker">
                                                                        <input type="hidden" name="datetime"
                                                                            id="datetime"
                                                                            value="<?php echo e(Displaydatetimeformat(now())); ?>">
                                                                    </div>
                                                                </div>
                                                                <div class="col-md-12 mt-2">
                                                                    <div class="form-group form-input">
                                                                        <label class="form-label require">Reason</label>
                                                                        <textarea id="approve_des" class="form-control" name='approve_des' rows="4" cols="4"></textarea>
                                                                        <span class="text-danger approve_des"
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
                                                


                                                </form>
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
    </div>
    </div>
    </div>
    </div>
<?php $__env->stopSection(); ?>
<?php $__env->startPush('script'); ?>
    <script type="text/javascript" nonce="projectcab">
        CKEDITOR.replace('schedule_desc', {
            toolbar: [{
                    name: 'basicstyles',
                    items: ['Bold', 'Italic', 'Underline', 'Strike', 'RemoveFormat', 'Subscript', 'Superscript']
                },
                {
                    name: 'paragraph',
                    items: ['NumberedList', 'BulletedList']
                },
                {
                    name: 'colors',
                    items: ['TextColor', ]
                }
            ]
        });
        $(document).ready(function() {
            $(document).on('submit', '#schedule_form', function(e) {
                e.preventDefault();
            });
            $('#schedule_form').validate({
                rules: {
                    spare_part: {
                        required: true,
                    },
                    status: {
                        required: true,
                    },
                    approve_des: {
                        required: true,
                    },
                },
                messages: {
                    spare_part: {
                        required: "Spare Part is required",
                    },
                    status: {
                        required: "Status is required",
                    },
                    approve_des: {
                        required: "Reason is required",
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
                    if ($(form).valid()) {
                        form
                            .submit();
                    }
                    return false;
                }
            });
        });
    </script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('admin.layouts.layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp8.2\htdocs\NeoEHS_Laravel_Complete_Pack\resources\views\machinery_management\schedule\view.blade.php ENDPATH**/ ?>