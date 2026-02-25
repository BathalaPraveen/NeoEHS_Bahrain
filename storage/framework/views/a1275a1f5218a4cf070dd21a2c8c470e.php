<?php $__env->startSection('title', 'View ATAR'); ?>
<?php $__env->startSection('pageurl', admin_url('incident/atar/list')); ?>
<?php $__env->startPush('style'); ?>
    <style>
        .table td {
            border: 1px solid #ccc;
            padding: 8px;
            text-align: center;
        }

        #atar_final_tar_date_time:disabled,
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

        .btn.btn-success.btn-add-small {
            padding: 2px 6px !important;
            font-size: 11px !important;
            line-height: 2 !important;
            height: auto !important;
            min-height: unset !important;
        }

        .btn.btn-success.btn-add-small i {
            font-size: 11px !important;
            line-height: 1 !important;
        }
    </style>
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>
    <div class="main-content app-content">
        <div class="container-fluid">
            <div class="card page-breadcrumb d-none d-sm-flex p-2 mb-3">
                <div class="">
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb mb-0 p-0">
                            <li class="breadcrumb-item">
                                <a href="<?php echo e(admin_url('home')); ?>"><i class="bx bx-home-alt"></i></a>
                            </li>
                            <li class="breadcrumb-item" aria-current="page">Incident</li>
                            <li class="breadcrumb-item active" aria-current="page">Atar List</li>
                            <li class="breadcrumb-item" aria-current="page">Atar View</li>
                        </ol>
                    </nav>
                </div>
            </div>
            <!-- row -->
            <div class="row">
                <div class="col">
                    <div class="card mainCard">
                        <div class="card border-top border-0 border-4 border-primary">
                            <div class="card-body ">
                                <div class="card-header">
                                    <div class="d-lg-flex align-items-center gap-3">

                                        <div class="position-relative">
                                            <h5 class="card-title">View ATAR</h5>
                                        </div>
                                        <div class="ms-auto">
                                            <?php if (isset($component)) { $__componentOriginalac7f69088198ba705a69e62a8d0c30a0 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalac7f69088198ba705a69e62a8d0c30a0 = $attributes; } ?>
<?php $component = App\View\Components\ButtonBack::resolve(['href' => ''.e(admin_url('incident/atar/list')).''] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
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
                                <div class="row">
                                    <?php
                                        $atarPermission = INCPERM;
                                        $url = '';
                                        if (
                                            isset($AtarIncdata) &&
                                            ($AtarIncdata->atar_assign_unit_id == $user_type ||
                                                !empty($atarPermission['view_ad']))
                                        ) {
                                            if (
                                                $AtarIncdata->atar_app_status == 1 ||
                                                $AtarIncdata->atar_app_status == 8
                                            ) {
                                                $url = 'incident/atar/saveStatus';
                                            } elseif (
                                                $AtarIncdata->atar_app_status == 4 ||
                                                $AtarIncdata->atar_app_status == 7
                                            ) {
                                                $url = 'incident/atar/saveCADetails';
                                            } elseif (
                                                $AtarIncdata->atar_app_status == 3 ||
                                                $AtarIncdata->atar_app_status == 5
                                            ) {
                                                $url = 'incident/atar/saveApproveDetails';
                                            }
                                        }
                                    ?>
                                    <form method="POST" id="incidentAtarView" action="<?php echo e(admin_url($url)); ?>"
                                        enctype="multipart/form-data">
                                        <?php echo csrf_field(); ?>
                                        <div class="col-12">
                                            <div class="card p-3">
                                                <div class="container-bg p-9">
                                                    <h5>Incident Management - Basic Details</h5>
                                                </div>
                                                <div class="card-body p-0">
                                                    <div class="table-responsive table-bordered">
                                                        <table class="table " style="width: 100%; margin-bottom: 0;">
                                                            <tbody>
                                                                <tr>
                                                                    <td style="width: 20%; text-align: left;"><b>ATAR
                                                                            ID</b></td>
                                                                    <td style="width: 5%; text-align: center;">:</td>
                                                                    <td style="width: 25%; text-align: left;">
                                                                        <?php echo e($AtarIncdata->atar_id); ?>

                                                                    </td>
                                                                    <td style="width: 20%; text-align: left;"><b>Reporter
                                                                            Name</b></td>
                                                                    <td style="width: 5%; text-align: center;">:</td>
                                                                    <td style="width: 25%; text-align: left;">
                                                                        <?php echo e(getUsername($AtarIncdata->atar_reporter_id)); ?>

                                                                        <input type="hidden" id="supperviser_reporter_id"
                                                                            name="supperviser_reporter_id"
                                                                            value="<?php echo e($AtarIncdata->atar_reporter_id); ?>">
                                                                    </td>
                                                                </tr>
                                                                <tr>
                                                                    <td style="width: 20%; text-align: left;"><b>Reporter's
                                                                            Designation</b></td>
                                                                    <td style="width: 5%; text-align: center;">:</td>
                                                                    <td style="width: 25%; text-align: left;">
                                                                        <?php echo e(getDesignationname($AtarIncdata->atar_reporter_desig_id)); ?>

                                                                        <input type="hidden"
                                                                            id="fk_atar_hsse_assigner_des_id"
                                                                            name="fk_atar_hsse_assigner_des_id"
                                                                            value="<?php echo e($AtarIncdata->atar_reporter_desig_id); ?>">
                                                                    </td>
                                                                    <td style="width: 20%; text-align: left;"><b>Reported
                                                                            Date and Time</b></td>
                                                                    <td style="width: 5%; text-align: center;">:</td>
                                                                    <td style="width: 25%; text-align: left;">
                                                                        <?php echo e(Displaydatetimeformat($AtarIncdata->atar_report_datetime)); ?>

                                                                    </td>
                                                                </tr>
                                                                <tr>
                                                                    <td style="width: 20%; text-align: left;">
                                                                        <b><?php echo e(__('common.company_name')); ?></b>
                                                                    </td>
                                                                    <td style="width: 5%; text-align: center;">:</td>
                                                                    <td style="width: 25%; text-align: left;">
                                                                        <?php echo e(getCompanyname(isset($AtarIncdata->atar_com_id) ? $AtarIncdata->atar_com_id : '-')); ?>

                                                                    </td>
                                                                    <td style="width: 20%; text-align: left;">
                                                                        <b><?php echo e(__('common.loc_name')); ?></b>
                                                                    </td>
                                                                    <td style="width: 5%; text-align: center;">:</td>
                                                                    <td style="width: 25%; text-align: left;">
                                                                        <?php echo e(getLocationname(isset($AtarIncdata->atar_spec_loc_id) ? $AtarIncdata->atar_spec_loc_id : '-')); ?>

                                                                    </td>
                                                                </tr>
                                                                <tr>
                                                                    <td style="width: 20%; text-align: left;">
                                                                        <b><?php echo e(__('common.unit_name')); ?></b>
                                                                    </td>
                                                                    <td style="width: 5%; text-align: center;">:</td>
                                                                    <td style="width: 25%; text-align: left;">
                                                                        <?php echo e(getUnitname(isset($AtarIncdata->atar_loc_id) ? $AtarIncdata->atar_loc_id : '-')); ?>

                                                                    </td>
                                                                    <td style="width: 20%; text-align: left;">
                                                                        <b><?php echo e(__('common.dept_name')); ?></b>
                                                                    </td>
                                                                    <td style="width: 5%; text-align: center;">:</td>
                                                                    <td style="width: 25%; text-align: left;">
                                                                        <?php echo e(getDepartment(isset($AtarIncdata->atar_dept_id) ? $AtarIncdata->atar_dept_id : '-')); ?>

                                                                    </td>
                                                                </tr>
                                                                <tr>
                                                                    <td style="width: 20%; text-align: left;"><b>Event
                                                                            Description
                                                                        </b></td>
                                                                    <td style="width: 5%; text-align: center;">:</td>
                                                                    <td colspan="4"
                                                                        style="width: 25%; text-align: left;">
                                                                        <?php echo e(strip_tags($AtarIncdata->atar_inc_desc_finding)); ?>

                                                                    </td>
                                                                </tr>
                                                                <tr>
                                                                    <td style="width: 20%; text-align: left;"><b>Corrective
                                                                            /
                                                                            Preventive</b></td>
                                                                    <td style="width: 5%; text-align: center;">:</td>
                                                                    <td colspan="4"
                                                                        style="width: 25%; text-align: left;">
                                                                        <?php echo e(strip_tags($AtarIncdata->atar_usee_what_reccom)); ?>

                                                                    </td>
                                                                </tr>
                                                            </tbody>
                                                        </table>
                                                    </div>
                                                </div>
                                            </div>
                                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(count($details['activePlanAllDetails'] ?? []) > 0): ?>
                                                <div class="card p-3">
                                                    <div class="container-bg p-9">
                                                        <h5>ATAR details</h5>
                                                    </div>
                                                    <div class="card-body p-0">
                                                        <table class="table " style="width: 100%; margin-bottom: 0;">
                                                            <thead>
                                                                <tr>
                                                                    <th class="align-middle text-center"
                                                                        style="border: solid 1px #ccc">Corrective /
                                                                        Preventive</th>
                                                                    <th
                                                                        class="align-middle text-center"style="border: solid 1px #ccc">
                                                                        Responsible Person</th>
                                                                    <th
                                                                        class="align-middle text-center"style="border: solid 1px #ccc">
                                                                        Date by when</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody>
                                                                <?php $AtarInterviewdList = $details['activePlanAllDetails'] ?? []; ?>

                                                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $AtarInterviewdList; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $atarDetail): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                                                                    <tr class="align-middle">
                                                                        <td style="text-align:left">
                                                                            <?php echo e($atarDetail->ca_pa_desc ?? '-'); ?></td>
                                                                        <td style="text-align:left">
                                                                            <?php echo e(getUserName($atarDetail->resposibility_id) ?? '-'); ?>

                                                                        </td>
                                                                        <td style="text-align:left">
                                                                            <?php echo e(Displaydateformat($atarDetail->date_by_when) ?? '-'); ?>

                                                                        </td>
                                                                    </tr>
                                                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                                                    <tr>
                                                                        <td colspan="4" class="text-center">No
                                                                            interviewed persons available.</td>
                                                                    </tr>
                                                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                                            </tbody>
                                                        </table>
                                                    </div>
                                                </div>
                                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($esc_log_data->count() > 0): ?>
                                                <div class="card p-3">
                                                    <div class="container-bg p-9">
                                                        <h5>Assign Log Details</h5>
                                                    </div>
                                                    <div class="card-body p-0">
                                                        <div class="table-responsive table-bordered">
                                                            <table class="table " style="width: 100%; margin-bottom: 0;">
                                                                <tbody>
                                                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $esc_log_data; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                                                                        <tr>
                                                                            <td style="width: 20%; text-align: left;">
                                                                                <b><?php echo e(__('Assign By')); ?></b>
                                                                            </td>
                                                                            <td style="width: 5%; text-align: center;">
                                                                                :</td>
                                                                            <td style="width: 25%; text-align: left;">
                                                                                <?php echo e(getUsername($item->fk_atar_hsse_assigner_login_id)); ?>

                                                                            </td>
                                                                            <td style="width: 20%; text-align: left;">
                                                                                <b>Status</b>
                                                                            </td>
                                                                            <td style="width: 5%; text-align: center;">:
                                                                            </td>
                                                                            <td style="width: 25%; text-align: left;">
                                                                                <?php
                                                                                    $statusLabels = [
                                                                                        4 => 'Accept',
                                                                                        5 => 'Accept',
                                                                                        3 => 'Accept',
                                                                                        9 => 'Close',
                                                                                        2 => 'Irrelevant',
                                                                                    ];
                                                                                ?>
                                                                                <?php echo e($statusLabels[$AtarIncdata->atar_app_status] ?? 'N/A'); ?>

                                                                            </td>

                                                                        </tr>
                                                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($AtarIncdata->atar_app_status != 2 && $AtarIncdata->atar_app_status != 9): ?>
                                                                            <tr>
                                                                                <td style="width: 20%; text-align: left;">
                                                                                    <b>Department
                                                                                        Head
                                                                                    </b>
                                                                                </td>
                                                                                <td style="width: 5%; text-align: center;">
                                                                                    :</td>
                                                                                <td style="width: 25%; text-align: left;">
                                                                                    <?php echo e(getUsername($item->fk_new_assign_hod_id)); ?>

                                                                                </td>
                                                                                <td style="width: 20%; text-align: left;">
                                                                                    <b>Targeted
                                                                                        Date to complete CA
                                                                                    </b>
                                                                                </td>
                                                                                <td style="width: 5%; text-align: center;">
                                                                                    :</td>
                                                                                <td style="width: 25%; text-align: left;">
                                                                                    <?php echo e(Displaydateformat($item->fk_atar_new_target_date)); ?>

                                                                                </td>
                                                                            </tr>
                                                                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>


                                                                </tbody>
                                                            </table>
                                                        </div>
                                                    </div>
                                                </div>
                                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($actiontaken_log_data->count() > 0): ?>
                                                <div class="card p-3">
                                                    <div class="container-bg p-9">
                                                        <h5>Action Log Details</h5>
                                                    </div>
                                                    <div class="card-body p-0">
                                                        <div class="table-responsive table-bordered">
                                                            <table class="table ">
                                                                <thead>
                                                                    <tr>
                                                                        <th class="align-middle text-center"
                                                                            style=" border: solid 1px #ccc; ">S.No</th>
                                                                        <th
                                                                            class="align-middle text-center"style=" border: solid 1px #ccc; ">
                                                                            Action Description
                                                                        </th>
                                                                        <th
                                                                            class="align-middle text-center"style=" border: solid 1px #ccc; ">
                                                                            Date/Time</th>
                                                                        <th
                                                                            class="align-middle text-center"style=" border: solid 1px #ccc; ">
                                                                            Attachments</th>
                                                                    </tr>
                                                                </thead>
                                                                <tbody>
                                                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $actiontaken_log_data; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $log): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                                                                        <?php
                                                                            $matchingFiles = $image->where(
                                                                                'fk_atar_main_id',
                                                                                $log->ca_log_id,
                                                                            );
                                                                            $rowSpan = max(1, $matchingFiles->count());
                                                                        ?>
                                                                        <tr>
                                                                            <td rowspan="<?php echo e($rowSpan); ?>">
                                                                                <?php echo e($index + 1); ?>

                                                                            </td>
                                                                            <td class="text-start"
                                                                                rowspan="<?php echo e($rowSpan); ?>">
                                                                                <?php echo e($log->fk_atar_ca_desc); ?></td>
                                                                            <td rowspan="<?php echo e($rowSpan); ?>">
                                                                                <?php echo e(Displaydateformat($log->fk_atar_ca_datetime)); ?>

                                                                            </td>

                                                                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($matchingFiles->count() > 0): ?>
                                                                                <?php
                                                                                    $firstFile = $matchingFiles->first();
                                                                                    $ext = strtolower(
                                                                                        pathinfo(
                                                                                            $firstFile->atar_file_path,
                                                                                            PATHINFO_EXTENSION,
                                                                                        ),
                                                                                    );
                                                                                ?>
                                                                                <td>
                                                                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(in_array($ext, ['jpg', 'jpeg', 'png', 'gif', 'bmp'])): ?>
                                                                                        <img src="<?php echo e(asset($firstFile->atar_file_path)); ?>"
                                                                                            class="img-thumbnail"
                                                                                            style="max-width: 100px; max-height: 100px;">
                                                                                    <?php else: ?>
                                                                                        <a href="<?php echo e(asset('/' . $firstFile->atar_file_path)); ?>"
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
                                                                                        $file->atar_file_path,
                                                                                        PATHINFO_EXTENSION,
                                                                                    ),
                                                                                );
                                                                            ?>
                                                                            <tr>
                                                                                <td>
                                                                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(in_array($ext, ['jpg', 'jpeg', 'png', 'gif', 'bmp'])): ?>
                                                                                        <img src="<?php echo e(asset('/' . $file->atar_file_path)); ?>"
                                                                                            class="img-thumbnail"
                                                                                            style="max-width: 100px; max-height: 100px;">
                                                                                    <?php else: ?>
                                                                                        <a href="<?php echo e(asset('/' . $file->atar_file_path)); ?>"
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
                                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($approval_log_data->isNotEmpty()): ?>
                                                <div class="card p-3">
                                                    <div class="container-bg p-9">
                                                        <h5>Approval Log Details</h5>
                                                    </div>
                                                    <div class="card-body p-0">
                                                        <div class="table-responsive table-bordered">
                                                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $approval_log_data; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $approval): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                                                                <div
                                                                    class="card-body p-0 <?php echo e($loop->first ? '' : 'mt-2'); ?>">
                                                                    <div class="table-responsive table-bordered">
                                                                        <table class="table "
                                                                            style="width: 100%; margin-bottom: 0;">
                                                                            <tbody>
                                                                                <tr>
                                                                                    <td
                                                                                        style="width: 20%; text-align: left;">
                                                                                        <b><?php echo e(__('common.status')); ?></b>
                                                                                    </td>
                                                                                    <td
                                                                                        style="width: 5%; text-align: center;">
                                                                                        :</td>
                                                                                    <td
                                                                                        style="width: 25%; text-align: left;">
                                                                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($approval->approval_type_id == 3): ?>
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
                                                                                        <?php echo e(Displaydatetimeformat($approval->fk_uh_datetime)); ?>

                                                                                        <input type="hidden"
                                                                                            id="supperviser_reporter_id"
                                                                                            name="supperviser_reporter_id"
                                                                                            value="<?php echo e($AtarIncdata->atar_reporter_id); ?>">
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
                                                                                        <?php echo e(getUsername($approval->fk_uh_login_id)); ?>

                                                                                        <input type="hidden"
                                                                                            id="fk_insp_supervisor_des_id"
                                                                                            name="fk_insp_supervisor_des_id"
                                                                                            value="<?php echo e($AtarIncdata->atar_reporter_desg_id); ?>">
                                                                                    </td>
                                                                                    <td
                                                                                        style="width: 20%; text-align: left;">
                                                                                        <b>CA
                                                                                            Completed
                                                                                            By</b>
                                                                                    </td>
                                                                                    <td
                                                                                        style="width: 5%; text-align: center;">
                                                                                        :</td>
                                                                                    <td
                                                                                        style="width: 25%; text-align: left;">
                                                                                        <?php echo e(getUsername($approval->fk_uh_login_id)); ?>


                                                                                    </td>
                                                                                </tr>
                                                                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($approval->approval_type_id == 4): ?>
                                                                                    <tr>
                                                                                        <td
                                                                                            style="width: 20%; text-align: left;">
                                                                                            <b>Rejected
                                                                                                for Reason</b>
                                                                                        </td>
                                                                                        <td
                                                                                            style="width: 5%; text-align: center;">
                                                                                            :
                                                                                        </td>
                                                                                        <td style="width: 75%; text-align: left;"
                                                                                            colspan="5">
                                                                                            <?php echo e($approval->fk_uh_app_desc); ?>

                                                                                        </td>
                                                                                    </tr>
                                                                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                                                                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($approval->approval_type_id == 3): ?>
                                                                                    <tr>
                                                                                        <td
                                                                                            style="width: 20%; text-align: left;">
                                                                                            <b>Approved
                                                                                                Reason</b>
                                                                                        </td>
                                                                                        <td
                                                                                            style="width: 5%; text-align: center;">
                                                                                            :
                                                                                        </td>
                                                                                        <td style="width: 75%; text-align: left;"
                                                                                            colspan="5">
                                                                                            <?php echo e($approval->fk_uh_app_desc); ?>

                                                                                        </td>
                                                                                    </tr>
                                                                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                                                            </tbody>
                                                                        </table>
                                                                    </div>
                                                                </div>
                                                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                                        </div>
                                                    </div>
                                                </div>
                                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(
                                                ($AtarIncdata->atar_app_status == 1 || $AtarIncdata->atar_app_status == 8) &&
                                                    (in_array((int) $user_type, $atarPermission['view_ad']) ||
                                                        in_array((int) $user_type, $atarPermission['view_supadmin']) ||
                                                        in_array($user_id, explode(',', $details['activePlanAllDetails']->first()->resposibility_id)))): ?>

                                                <?php
                                                    $disabled = '';
                                                    $atar_app_status_data = $AtarIncdata->atar_app_status;

                                                    if ($AtarIncdata->atar_app_status != 1) {
                                                        if ($AtarIncdata->atar_app_status == 8) {
                                                            $atar_app_status_data = 4;
                                                        }
                                                        $disabled = $atar_app_status_data != 1 ? 'disabled' : '';
                                                    }
                                                ?>

                                                <div class="card p-3">
                                                    <div class="container-bg p-9">
                                                        <h5>Status Details</h5>
                                                    </div>

                                                    <div class="card-body">
                                                        <div class="row viewpage">
                                                            <input type="hidden" id="atar_auto_id" name="atar_auto_id"
                                                                value="<?php echo e($AtarIncdata->atar_auto_id); ?>">
                                                            <input type="hidden" id="atar_reporter_id"
                                                                name="atar_reporter_id"
                                                                value="<?php echo e($AtarIncdata->atar_reporter_id); ?>">
                                                            <input type="hidden" id="atar_loc_id" name="atar_loc_id"
                                                                value="<?php echo e($AtarIncdata->main_id); ?>">
                                                            <div class="col-md-4 mb-3">
                                                                <label class="form-label require">Status</label>

                                                                <select id="atar_app_statusS" name="atar_app_statusS"
                                                                    class="form-control select2"
                                                                    <?php echo e($AtarIncdata->atar_app_status == 8 ? 'disabled' : ''); ?>>
                                                                    <option value="">Select Status</option>
                                                                    <option value="4"
                                                                        <?php echo e($atar_app_status_data == 4 ? 'selected' : ''); ?>>
                                                                        Accept</option>
                                                                    <option value="9"
                                                                        <?php echo e($atar_app_status_data == 9 ? 'selected' : ''); ?>>
                                                                        Close</option>
                                                                    <option value="2"
                                                                        <?php echo e($atar_app_status_data == 2 ? 'selected' : ''); ?>>
                                                                        Irrelevant</option>
                                                                </select>
                                                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($AtarIncdata->atar_app_status == 8): ?>
                                                                    <input type="hidden" name="atar_app_statusS"
                                                                        value="<?php echo e($atar_app_status_data); ?>">
                                                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                                                                <input type="hidden" id="atar_sts_id" name="atar_sts_id"
                                                                    value="<?php echo e($AtarIncdata->atar_auto_id); ?>">
                                                                <input type="hidden" id="main_id" name="main_id"
                                                                    value="<?php echo e($AtarIncdata->atar_auto_id); ?>">

                                                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['atar_app_statusS'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                                                    <span class="text-danger"><?php echo e($message); ?></span>
                                                                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                                            </div>
                                                            <div class="col-md-4 mb-3 status_post">
                                                                <div class="form-group form-input">
                                                                    <label class="form-label require">Department
                                                                        Head</label>
                                                                    <select name="atar_assign_unit_id"
                                                                        id="atar_assign_unit_id"
                                                                        class="form-control select2" style="width: 100%">
                                                                        <option value="">Select Department Head
                                                                        </option>
                                                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $Empdepthead; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $employee): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                                                                            <option value="<?php echo e(encryptId($employee->user_id)); ?>"
                                                                                <?php if($employee->emp_name == $employee->user_id): ?> selected <?php endif; ?>>
                                                                                <?php echo e($employee->emp_name); ?>

                                                                            </option>
                                                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                                                    </select>
                                                                    <span class="text-danger"></span>
                                                                </div>
                                                                <input type="hidden" id="atar_hsse_type_id"
                                                                    name="atar_hsse_type_id"
                                                                    value="<?php echo e($employee->user_role); ?>">
                                                            </div>
                                                            <div class="col-md-4 mb-3 status_post">
                                                                <label class="form-label require">Target Date</label>
                                                                <input type="text" name="atar_hsse_date"
                                                                    id="atar_hsse_date" class="form-control datepicker"
                                                                    autocomplete="off" value="">
                                                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['atar_hsse_date'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                                                    <span class="text-danger"><?php echo e($message); ?></span>
                                                                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                                            </div>

                                                            <div class="col-md-12 mb-3">
                                                                <label class="form-label require">Remarks</label>
                                                                <textarea name="atar_hsse_descr" id="atar_hsse_descr" class="form-control" rows="4" cols="4"
                                                                    placeholder="Enter Remarks" autocomplete="off"><?php echo e(old('atar_hsse_descr')); ?></textarea>
                                                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['atar_hsse_descr'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                                                    <span class="text-danger"><?php echo e($message); ?></span>
                                                                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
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
                                                ((in_array((int) $user_type, $atarPermission['view_ad']) ||
                                                    in_array((int) $user_type, $atarPermission['view_supadmin']) ||
                                                    (int) $user_id === (int) $AtarIncdata->atar_assign_hod_id) &&
                                                    $AtarIncdata->atar_app_status == 7) ||
                                                    $AtarIncdata->atar_app_status == 4): ?>
                                                <div class="card p-3">
                                                    <div class="container-bg p-9">
                                                        <h5>Action Taken</h5>
                                                    </div>
                                                    <div class="card-body">
                                                        <div class="row">
                                                            <input type="hidden" id="atar_auto_id" name="atar_auto_id"
                                                                value="<?php echo e($AtarIncdata->atar_auto_id); ?>">
                                                            <input type="hidden" id="atar_reporter_id"
                                                                name="atar_reporter_id"
                                                                value="<?php echo e($AtarIncdata->atar_reporter_id); ?>">
                                                            <input type="hidden" id="user_id" name="user_id"
                                                                value="<?php echo e($user_id); ?>">
                                                            <input type="hidden" id="role_id" name="role_id"
                                                                value="<?php echo e($user->role); ?>">
                                                            <input type="hidden" id="atar_auto_id" name="atar_auto_id"
                                                                value="<?php echo e($AtarIncdata->atar_auto_id); ?>">
                                                            <input type="hidden" id="designation_id"
                                                                name="designation_id"
                                                                value="<?php echo e($user->designation_id); ?>">
                                                            <input type="hidden" name="datetime"
                                                                value="<?php echo e(Displaydatetimeformat(date: now())); ?>" />
                                                            <div class="col-md-12">
                                                                <div class="form-group form-input">
                                                                    <label class="form-label require">Description</label>
                                                                    <textarea id="assigner_desc" class="form-control" placeholder="Enter Description" name='assigner_desc'
                                                                        rows="4" cols="4"></textarea>
                                                                    <span class="text-danger assigner_desc_error"
                                                                        style="font-size: 12px;"></span>
                                                                </div>
                                                            </div>
                                                            <div class="col-md-12 mt-2 float-end">
                                                                <span
                                                                    class="btn btn-success float-end addMorcerti btn-add-small"><i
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
                                                                            <span class="error fileuploaderror"></span>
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
                                                $AtarIncdata->atar_app_status == 5 &&
                                                    (in_array((int) $user_type, $atarPermission['view_ad']) ||
                                                        in_array((int) $user_type, $atarPermission['view_supadmin']) ||
                                                        in_array((int) $user_type, $atarPermission['plant_head']))): ?>
                                                <div class="card p-3">
                                                    <div class="container-bg p-9">
                                                        <h5>Approve Details</h5>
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
                                                                <input type="hidden" id="user_id" name="user_id"
                                                                    value="<?php echo e($user_id); ?>">
                                                                <input type="hidden" id="role_id" name="role_id"
                                                                    value="<?php echo e($user->role); ?>">
                                                                <input type="hidden" id="atar_auto_id"
                                                                    name="atar_auto_id"
                                                                    value="<?php echo e($AtarIncdata->atar_auto_id); ?>">
                                                                <input type="hidden" id="designation_id"
                                                                    name="designation_id"
                                                                    value="<?php echo e($user->designation_id); ?>">
                                                                <input type="hidden" name="datetime"
                                                                    value="<?php echo e(Displaydatetimeformat(now())); ?>" />
                                                                <input type="hidden" id="fk_assiner_login_id"
                                                                    name="fk_assiner_login_id"
                                                                    value="<?php echo e($AtarIncdata->action_by); ?>">
                                                            </div>
                                                            <div class="col-md-4">
                                                                <div class="form-group form-input">
                                                                    <label class="form-label">Designation</label>
                                                                    <input type="text" readonly name="desg_name"
                                                                        id='desg_name' class="form-control"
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
                                                                    <label class="form-label require">Reason</label>
                                                                    <textarea id="atar_approve_res" class="form-control" name='atar_approve_res' rows="4" cols="4"></textarea>
                                                                    <span class="text-danger atar_approve_res"
                                                                        style="font-size: 12px;"></span>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="form-group m-t-10" style="text-align: center;">
                                                        <div class="col-sm-offset-2 col-sm-12 submit-button">
                                                            <input type="submit" class="btn btn-success " name="approve"
                                                                value="Approve" />
                                                            <input type="submit" class="btn btn-danger " name="reject"
                                                                value="Reject" />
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
        $(".select2").select2();
        $(document).on('click', '.addMorcerti', function(e) {
            e.preventDefault();
            let newFields = `
            <div class="col-sm-4 mt-3">
                <span class="float-right removeCertinew"><i class="fa-solid fa-trash"></i></span>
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
            $('#incidentAtarView').validate({
                ignore: [],
                rules: {
                    atar_app_statusS: {
                        required: true
                    },
                    atar_hsse_descr: {
                        required: true
                    },
                    assigner_desc: {
                        required: true
                    },
                    atar_approve_res: {
                        required: true
                    },
                },
                messages: {
                    atar_app_statusS: {
                        required: "<?php echo e(__('Status is required')); ?>"
                    },
                    atar_hsse_descr: {
                        required: "<?php echo e(__('Remarks is required')); ?>"
                    },
                    assigner_desc: {
                        required: "<?php echo e(__('Description is required')); ?>"
                    },
                    atar_approve_res: {
                        required: "<?php echo e(__('Reason is required')); ?>"
                    },
                },
                errorElement: 'span',
                errorPlacement: function(error, element) {
                    error.addClass('invalid-feedback');
                    element.closest('.form-input, .mb-3').append(
                        error);
                },
                highlight: function(element, errorClass, validClass) {
                    $(element).addClass('is-invalid');
                },
                unhighlight: function(element, errorClass, validClass) {
                    $(element).removeClass('is-invalid');
                },
                submitHandler: function(form) {
                    for (instance in CKEDITOR.instances) {
                        CKEDITOR.instances[instance].updateElement();
                    }
                    form.submit();
                }
            });
        });
    </script>
    <script type="text/javascript">
        $(document).ready(function() {
            $('#atar_hsse_date').datepicker({
                autoclose: true,
                startDate: new Date(),
                format: 'dd-mm-yyyy'
            });

            $('.status_post').hide();

            function toggleStatusFields(statusVal) {
                if (statusVal === '4') {
                    $('.status_post').slideDown();

                    if ($.validator && $('#atar_assign_unit_id').length) {
                        $('#atar_assign_unit_id').rules('add', {
                            required: true,
                            messages: {
                                required: "Department Head is required"
                            }
                        });
                        $('#atar_hsse_date').rules('add', {
                            required: true,
                            messages: {
                                required: "Target Date is required"
                            }
                        });
                    }

                } else {
                    $('.status_post').slideUp();
                    if ($.validator && $('#atar_assign_unit_id').length) {
                        $('#atar_assign_unit_id').rules('remove');
                        $('#atar_hsse_date').rules('remove');
                    }
                }
            }
            toggleStatusFields($('#atar_app_statusS').val());
            $('#atar_app_statusS').on('change', function() {
                toggleStatusFields($(this).val());
            });
        });
    </script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('admin.layouts.layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp8.2\htdocs\NeoEHS_Laravel_Complete_Pack\resources\views\admin\incident\atar\view.blade.php ENDPATH**/ ?>