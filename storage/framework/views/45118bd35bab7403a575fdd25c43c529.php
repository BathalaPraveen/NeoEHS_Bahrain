<?php $__env->startSection('title', 'View Task'); ?>
<?php $__env->startSection('pageurl', admin_url('meeting/task_list')); ?>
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
            <div class="card page-breadcrumb d-none d-sm-flex p-2 mb-3">
                <div class="">
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb mb-0 p-0">
                            <li class="breadcrumb-item">
                                <a href="<?php echo e(admin_url('home')); ?>"><i class="bx bx-home-alt"></i></a>
                            </li>
                            <li class="breadcrumb-item" aria-current="page">Safety Meeting</li>
                            <li class="breadcrumb-item active" aria-current="page">Task List</li>
                            <li class="breadcrumb-item" aria-current="page">View Task</li>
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
                                            <h5 class="card-title">View Task</h5>
                                        </div>
                                        <div class="ms-auto">
                                            <?php if (isset($component)) { $__componentOriginalac7f69088198ba705a69e62a8d0c30a0 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalac7f69088198ba705a69e62a8d0c30a0 = $attributes; } ?>
<?php $component = App\View\Components\ButtonBack::resolve(['href' => ''.e(admin_url('meeting/task_list')).''] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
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
                                        if ($taskData->task_status == 4 || $taskData->task_status == 7) {
                                            $url = 'meeting/actionTaken/submit';
                                        } elseif ($taskData->task_status == 3) {
                                            $url = 'meeting/actionTaken/submit';
                                        } elseif ($taskData->task_status == 8) {
                                            $url = 'meeting/saveReassignDetails';
                                        } else {
                                            $url = 'meeting/task/saveApproveDetails';
                                        }
                                        $user_id = Auth::id();
                                        $user_type = $user->designation_id;
                                    ?>
                                    <form method="POST" id="actiom_form" action="<?php echo e(admin_url($url)); ?>"
                                        enctype="multipart/form-data">
                                        <div class="col-12">
                                            <div class="card p-3">
                                                <div class="container-bg p-9">
                                                    <h5>Safety Meeting - Basic Details</h5>
                                                </div>
                                                <div class="card-body p-0">
                                                    <div class="table-responsive table-bordered">
                                                        <table class="table " style="width: 100%; margin-bottom: 0;">
                                                            <tbody>
                                                                <tr>
                                                                    <td style="width: 20%; text-align: left;"><b>Meeting
                                                                            ID</b>
                                                                    </td>
                                                                    <td style="width: 5%; text-align: center;">:</td>
                                                                    <td style="width: 25%; text-align: left;">
                                                                        <?php echo e($MeetingData->meeting_unique_id); ?>

                                                                    </td>
                                                                    <td style="width: 20%; text-align: left;"><b>Reporter
                                                                            Name</b>
                                                                    </td>
                                                                    <td style="width: 5%; text-align: center;">:</td>
                                                                    <td style="width: 25%; text-align: left;">
                                                                        <?php echo e(getUsername($MeetingData->reporter_id)); ?>

                                                                    </td>
                                                                </tr>
                                                                <tr>
                                                                    <td style="width: 20%; text-align: left;"><b>Reporter's
                                                                            Designation</b>
                                                                    </td>
                                                                    <td style="width: 5%; text-align: center;">:</td>
                                                                    <td style="width: 25%; text-align: left;">
                                                                        <?php echo e(getDesignationname($MeetingData->designation)); ?>

                                                                    </td>
                                                                    <td style="width: 20%; text-align: left;"><b>Created
                                                                            Date and Time</b></td>
                                                                    <td style="width: 5%; text-align: center;">:</td>
                                                                    <td style="width: 25%; text-align: left;">
                                                                        <?php echo e(Displaydatetimeformat($MeetingData->created_date_time)); ?>

                                                                    </td>
                                                                </tr>
                                                                <tr>
                                                                    <td style="width: 20%; text-align: left;">
                                                                        <b><?php echo e(__('common.company_name')); ?></b></td>
                                                                    <td style="width: 5%; text-align: center;">:</td>
                                                                    <td style="width: 25%; text-align: left;">
                                                                        <?php echo e(getCompanyname($MeetingData->company_id)); ?>

                                                                    </td>
                                                                    <td style="width: 20%; text-align: left;">
                                                                        <b><?php echo e(__('common.loc_name')); ?></b></td>
                                                                    <td style="width: 5%; text-align: center;">:</td>
                                                                    <td style="width: 25%; text-align: left;">
                                                                        <?php echo e(getLocationname($MeetingData->location_id)); ?>

                                                                    </td>
                                                                </tr>
                                                                <tr>
                                                                    <td style="width: 20%; text-align: left;">
                                                                        <b><?php echo e(__('common.unit_name')); ?>

                                                                        </b></td>
                                                                    <td style="width: 5%; text-align: center;">:</td>
                                                                    <td style="width: 25%; text-align: left;">
                                                                        <?php echo e(getUnitname($MeetingData->plant_id)); ?>

                                                                    </td>
                                                                    <td style="width: 20%; text-align: left;">
                                                                        <b><?php echo e(__('common.dept_name')); ?></b></td>
                                                                    <td style="width: 5%; text-align: center;">:</td>
                                                                    <td style="width: 25%; text-align: left;">
                                                                        <?php echo e(getDepartment($MeetingData->department)); ?>

                                                                    </td>
                                                                </tr>
                                                            </tbody>
                                                        </table>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="card p-3">
                                                <div class="container-bg p-9">
                                                    <h5>Meeting Details</h5>
                                                </div>
                                                <div class="card-body p-0">
                                                    <div class="table-responsive table-bordered">
                                                        <table class="table" style="width: 100%; margin-bottom: 0;">
                                                            <tbody>
                                                                <tr>
                                                                    <td style="width: 20%; text-align: left;">
                                                                        <b><?php echo e(__('common.dept_name')); ?></b>
                                                                    </td>
                                                                    <td style="width: 5%; text-align: center;">:</td>
                                                                    <td style="width: 25%; text-align: left;">
                                                                        <?php echo e(implode(', ', array_map(fn($id) => getDepartment($id), explode(',', $MeetingData->department_group)))); ?>

                                                                    </td>
                                                                    <td style="width: 20%; text-align: left;"><b>Employee
                                                                            List</b>
                                                                    </td>
                                                                    <td style="width: 5%; text-align: center;">:</td>
                                                                    <td style="width: 25%; text-align: left;">
                                                                        <?php echo e(implode(', ', array_map(fn($id) => getUsername($id), explode(',', $MeetingData->emplist)))); ?>

                                                                    </td>
                                                                </tr>
                                                                <tr>
                                                                    <td style="width: 20%; text-align: left;">
                                                                        <b><?php echo e(__('common.start_date')); ?></b>
                                                                    </td>
                                                                    <td style="width: 5%; text-align: center;">:</td>
                                                                    <td style="width: 25%; text-align: left;">
                                                                        <?php echo e(Displaydateformat($MeetingData->sdate)); ?>

                                                                    </td>
                                                                    <td style="width: 20%; text-align: left;"><b>End
                                                                            Date</b>
                                                                    </td>
                                                                    <td style="width: 5%; text-align: center;">:</td>
                                                                    <td style="width: 25%; text-align: left;">
                                                                        <?php echo e(Displaydateformat($MeetingData->edate)); ?>

                                                                    </td>
                                                                </tr>
                                                                <tr>
                                                                    <td style="width: 20%; text-align: left;">
                                                                        <b><?php echo e(__('common.start_time')); ?></b>
                                                                    </td>
                                                                    <td style="width: 5%; text-align: center;">:</td>
                                                                    <td style="width: 25%; text-align: left;">
                                                                        <?php echo e(Displaytimeformat($MeetingData->meetingstarttime)); ?>

                                                                    </td>
                                                                    <td style="width: 20%; text-align: left;">
                                                                        <b><?php echo e(__('common.end_time')); ?></b>
                                                                    </td>
                                                                    <td style="width: 5%; text-align: center;">:</td>
                                                                    <td style="width: 25%; text-align: left;">
                                                                        <?php echo e(Displaytimeformat($MeetingData->meetingendtime)); ?>

                                                                    </td>
                                                                </tr>
                                                                <tr>
                                                                    <td style="width: 20%; text-align: left;"><b>Meeting
                                                                            Agenda</b>
                                                                    </td>
                                                                    <td style="width: 5%; text-align: center;">:</td>
                                                                    <td colspan="4"
                                                                        style="width: 25%; text-align: left;">
                                                                        <?php echo $MeetingData->meeting_agenda; ?>

                                                                    </td>
                                                                </tr>
                                                            </tbody>
                                                        </table>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="card p-3">
                                                <div class="container-bg p-9">
                                                    <h5>Task - Basic Details</h5>
                                                </div>
                                                <div class="card-body p-0">
                                                    <div class="table-responsive table-bordered">
                                                        <table class="table" style="width: 100%; margin-bottom: 0;">
                                                            <tbody>
                                                                <tr>
                                                                    <td style="width: 20%; text-align: left;"><b>Assigned
                                                                            By</b>
                                                                    </td>
                                                                    <td style="width: 5%; text-align: center;">:</td>
                                                                    <td style="width: 25%; text-align: left;">
                                                                        <?php echo e(getUsername($taskData->task_reporter_id)); ?>

                                                                    </td>
                                                                    <td style="width: 20%; text-align: left;"><b>Assign
                                                                            To</b>
                                                                    </td>
                                                                    <td style="width: 5%; text-align: center;">:</td>
                                                                    <td style="width: 25%; text-align: left;">
                                                                        <?php echo e(getUsername($taskData->assigned_to)); ?>

                                                                    </td>
                                                                </tr>
                                                                <tr>
                                                                    <td style="width: 20%; text-align: left;"><b>Target
                                                                            Date</b>
                                                                    </td>
                                                                    <td style="width: 5%; text-align: center;">:</td>
                                                                    <td style="width: 25%; text-align: left;">
                                                                        <?php echo e(Displaydateformat($taskData->target_date)); ?>

                                                                    </td>
                                                                    <td style="width: 20%; text-align: left;"><b> Title</b>
                                                                    </td>
                                                                    <td style="width: 5%; text-align: center;">:</td>
                                                                    <td style="width: 25%; text-align: left;">
                                                                        <?php echo e($taskData->task_title); ?>

                                                                    </td>
                                                                </tr>
                                                                <tr>
                                                                    <td style="width: 20%; text-align: left;"><b>Task
                                                                            Description</b>
                                                                    </td>
                                                                    <td style="width: 5%; text-align: center;">:</td>
                                                                    <td style="width: 75%; text-align: left;"
                                                                        colspan="4">
                                                                        <?php echo e($taskData->task_description); ?>

                                                                    </td>
                                                                </tr>
                                                            </tbody>
                                                        </table>
                                                    </div>
                                                </div>
                                            </div>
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
                                                                            style="border:1px solid #ccc">S.No</th>
                                                                        <th class="align-middle text-center"
                                                                            style="border:1px solid #ccc">Action
                                                                            Description
                                                                        </th>
                                                                        <th class="align-middle text-center"
                                                                            style="border:1px solid #ccc">Date</th>
                                                                        <th class="align-middle text-center"
                                                                            style="border:1px solid #ccc">Attachments
                                                                        </th>
                                                                    </tr>
                                                                </thead>
                                                                <tbody>
                                                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $actiontaken_log_data; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $log): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                                                                        <?php
                                                                            $matchingFiles = $image->where(
                                                                                'fk_task_main_id',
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
                                                                                <?php echo e($log->fk_task_ca_desc); ?></td>
                                                                            <td rowspan="<?php echo e($rowSpan); ?>">
                                                                                <?php echo e(Displaydateformat($log->fk_task_ca_datetime)); ?>

                                                                            </td>

                                                                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($matchingFiles->count() > 0): ?>
                                                                                <?php
                                                                                    $firstFile = $matchingFiles->first();
                                                                                    $ext = strtolower(
                                                                                        pathinfo(
                                                                                            $firstFile->task_file_path,
                                                                                            PATHINFO_EXTENSION,
                                                                                        ),
                                                                                    );
                                                                                ?>
                                                                                <td>
                                                                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(in_array($ext, ['jpg', 'jpeg', 'png', 'gif', 'bmp'])): ?>
                                                                                        <img src="<?php echo e(asset('/' . $firstFile->task_file_path)); ?>"
                                                                                            class="img-thumbnail"
                                                                                            style="max-width: 100px; max-height: 100px;">
                                                                                    <?php else: ?>
                                                                                        <a href="<?php echo e(asset('/' . $firstFile->task_file_path)); ?>"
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
                                                                                        $file->task_file_path,
                                                                                        PATHINFO_EXTENSION,
                                                                                    ),
                                                                                );
                                                                            ?>
                                                                            <tr>
                                                                                <td>
                                                                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(in_array($ext, ['jpg', 'jpeg', 'png', 'gif', 'bmp'])): ?>
                                                                                        <img src="<?php echo e(asset($file->task_file_path)); ?>"
                                                                                            class="img-thumbnail"
                                                                                            style="max-width: 100px; max-height: 100px;">
                                                                                    <?php else: ?>
                                                                                        <a href="<?php echo e(asset($file->task_file_path)); ?>"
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
                                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $approval_log_data; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $approval): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                                                        <div class="card-body p-0 <?php echo e($loop->first ? '' : 'mt-2'); ?>">
                                                            <div class="table-responsive table-bordered">
                                                                <table class="table "
                                                                    style="width: 100%; margin-bottom: 0;">
                                                                    <tbody>
                                                                        <tr>
                                                                            <td style="width: 20%; text-align: left;">
                                                                                <b><?php echo e(__('common.status')); ?></b>
                                                                            </td>
                                                                            <td style="width: 5%; text-align: center;">:
                                                                            </td>
                                                                            <td style="width: 25%; text-align: left;">
                                                                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($approval->approval_type_id == 1): ?>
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
                                                                            <td style="width: 5%; text-align: center;">:
                                                                            </td>
                                                                            <td style="width: 25%; text-align: left;">
                                                                                <?php echo e(Displaydatetimeformat($approval->fk_uh_datetime)); ?>

                                                                                <input type="hidden"
                                                                                    id="supperviser_reporter_id"
                                                                                    name="supperviser_reporter_id"
                                                                                    value="<?php echo e($taskData->task_reporter_id); ?>">
                                                                            </td>
                                                                        </tr>
                                                                        <tr>
                                                                            <td style="width: 20%; text-align: left;">
                                                                                <b>Approved/Rejected By</b>
                                                                            </td>
                                                                            <td style="width: 5%; text-align: center;">:
                                                                            </td>
                                                                            <td style="width: 25%; text-align: left;">
                                                                                <?php echo e(getUsername($approval->fk_uh_login_id)); ?>

                                                                                <input type="hidden"
                                                                                    id="fk_insp_supervisor_des_id"
                                                                                    name="fk_insp_supervisor_des_id"
                                                                                    value="<?php echo e($taskData->task_reporter_desg_id); ?>">
                                                                            </td>
                                                                            <td style="width: 20%; text-align: left;"><b>CA
                                                                                    Completed
                                                                                    By</b></td>
                                                                            <td style="width: 5%; text-align: center;">:
                                                                            </td>
                                                                            <td style="width: 25%; text-align: left;">
                                                                                <?php echo e(getUsername($approval->fk_uh_login_id)); ?>


                                                                            </td>
                                                                        </tr>
                                                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($approval->approval_type_id == 2): ?>
                                                                            <tr>
                                                                                <td style="width: 20%; text-align: left;">
                                                                                    <b>Rejected
                                                                                        for Reason</b>
                                                                                </td>
                                                                                <td style="width: 5%; text-align: center;">
                                                                                    :
                                                                                </td>
                                                                                <td style="width: 75%; text-align: left;"
                                                                                    colspan="5">
                                                                                    <?php echo e($approval->fk_uh_app_desc); ?>

                                                                                </td>
                                                                            </tr>
                                                                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                                                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($approval->approval_type_id == 1): ?>
                                                                            <tr>
                                                                                <td style="width: 20%; text-align: left;">
                                                                                    <b>Approved
                                                                                        Reason</b>
                                                                                </td>
                                                                                <td style="width: 5%; text-align: center;">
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
                                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                            <?php echo csrf_field(); ?>
                                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(
                                                ($taskData->task_status == 4 || $taskData->task_status == 7) &&
                                                    (in_array((int) $user_type, $atarPermission['view_supadmin']) || $taskData->assigned_to == $employeeId)): ?>
                                                <div class="card p-3">
                                                    <div class="container-bg p-9">
                                                        <h5>Action Taken</h5>
                                                    </div>
                                                    <div class="card-body">
                                                        <div class="row">
                                                            <input type="hidden" id="task_id" name="task_id"
                                                                value="<?php echo e($taskData->task_id); ?>">
                                                            <input type="hidden" id="task_reporter_id"
                                                                name="task_reporter_id"
                                                                value="<?php echo e($taskData->task_reporter_id); ?>">
                                                            <input type="hidden" id="user_id" name="user_id"
                                                                value="<?php echo e($user_id); ?>">
                                                            <input type="hidden" id="role_id" name="role_id"
                                                                value="<?php echo e($user->role); ?>">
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
                                                                        class="fa fa-plus-square"></i> Add
                                                                    More</span>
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
                                            <?php
                                                $user_id = Auth::id();
                                                $userRoleId = getUserRoleId($user_id);
                                            ?>
                                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if((array_intersect($userRoleId, $atarPermission['plant_head']) ||
                                                    array_intersect($userRoleId, $atarPermission['view_supadmin'])) && $taskData->task_status == 5): ?>
                                                <div class="card p-3">
                                                    <div class="container-bg p-9">
                                                        <h5>Approve Details</h5>
                                                    </div>
                                                    <div class="card-body">
                                                        <div class="row mb-2">
                                                            <input type="hidden" id="user_id" name="user_id"
                                                                value="<?php echo e($user_id); ?>">
                                                            <input type="hidden" id="fk_uh_role_id" name="fk_uh_role_id"
                                                                value="<?php echo e($user->role); ?>">
                                                            <input type="hidden" id="task_id" name="task_id"
                                                                value="<?php echo e($taskData->task_id); ?>">
                                                            <input type="hidden" id="designation_id"
                                                                name="designation_id"
                                                                value="<?php echo e($user->designation_id); ?>">
                                                            <input type="hidden" name="datetime"
                                                                value="<?php echo e($currentDateTime); ?>">
                                                            <input type="hidden" id="fk_uh_login_id"
                                                                name="fk_uh_login_id"
                                                                value="<?php echo e($taskData->created_by); ?>">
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
                                                                    <input type="text" readonly name="designation"
                                                                        id='designation' class="form-control"
                                                                        value="<?php echo e(getDesignationname($user->designation_id)); ?>">
                                                                </div>
                                                            </div>
                                                            <div class="col-md-4">
                                                                <div class="form-group form-input">
                                                                    <label class="form-label">Date and Time</label>
                                                                    <input type="text" id="datetime" name="datetime"
                                                                        value="<?php echo e(Displaydatetimeformat($currentDateTime)); ?>"
                                                                        disabled class="form-control datepicker">
                                                                </div>
                                                            </div>
                                                            <div class="col-md-12 mt-2">
                                                                <label class="form-label require">Reason</label>
                                                                <textarea name="reason" id="reason" class="form-control" rows="5" placeholder="Enter Reason"
                                                                    style="resize: none;"></textarea>
                                                            </div>
                                                        </div>

                                                        <div class="form-group mt-10" style="text-align: center;">
                                                            <div class="col-sm-offset-2 col-sm-12 submit-button">
                                                                <input type="submit" class="btn btn-success "
                                                                    name="approve" value="Approve" />
                                                                <input type="submit" class="btn btn-danger "
                                                                    name="reject" value="Reject" />
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(in_array((int) $user_type, $atarPermission['view_supadmin']) && $taskData->task_status == 8): ?>
                                                <div class="card p-3">
                                                    <div class="container-bg p-9">
                                                        <h5>Task Details</h5>
                                                    </div>
                                                    <div>
                                                        <div class="row g-3 rounded m-2 my-1 p-2 pb-4" id="stock-section">
                                                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!empty($taskEditData) && count($taskEditData) > 0): ?>
                                                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $taskEditData; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $task): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                                                                    <div class="position-relative border p-3 mb-3 rounded addmoreform1 task-box"
                                                                        data-id="<?php echo e($task->task_id); ?>">
                                                                        <input type="hidden"
                                                                            name="task_id[<?php echo e($index + 1); ?>]"
                                                                            id="task_id" value="<?php echo e($task->task_id); ?>">
                                                                        <div class="row task-row">
                                                                            <div class="col-md-3">
                                                                                <div class="form-group form-input">
                                                                                    <label
                                                                                        class="form-label require">Title</label>
                                                                                    <input type="text"
                                                                                        name="title[<?php echo e($index + 1); ?>]"
                                                                                        id="title"
                                                                                        class="form-control"
                                                                                        placeholder="Enter Title"
                                                                                        value="<?php echo e($task->task_title); ?>">
                                                                                </div>
                                                                            </div>
                                                                            <div class="col-md-3 mt">
                                                                                <div class="form-group form-input">
                                                                                    <label class="form-label require">Task
                                                                                        Details</label>
                                                                                    <input type="text"
                                                                                        name="task_details[<?php echo e($index + 1); ?>]"
                                                                                        id="task_details"
                                                                                        class="form-control"
                                                                                        placeholder="Enter Task Details"
                                                                                        value="<?php echo e($task->task_description); ?>">
                                                                                </div>
                                                                            </div>
                                                                            <div class="col-md-3">
                                                                                <div class="form-group form-input">
                                                                                    <label
                                                                                        class="form-label require">Assigned
                                                                                        To</label>
                                                                                    <select
                                                                                        name="assigned_to[<?php echo e($index + 1); ?>]"
                                                                                        class="form-control single-select assigned_to"
                                                                                        style="width: 100%">
                                                                                        <option value="">Select
                                                                                            Employee</option>
                                                                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $allemployee; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $value): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                                                                                            <option
                                                                                                value="<?php echo e($value->id); ?>"
                                                                                                <?php echo e($task->assigned_to == $value->id ? 'selected' : ''); ?>>
                                                                                                <?php echo e($value->emp_name); ?>

                                                                                            </option>
                                                                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                                                                    </select>
                                                                                    <span
                                                                                        class="text-danger cont_company_error"
                                                                                        style="font-size: 12px;"></span>
                                                                                </div>
                                                                            </div>
                                                                            <div class="col-md-3">
                                                                                <div class="form-group form-input">
                                                                                    <label
                                                                                        class="form-label require">Target
                                                                                        Date</label>
                                                                                    <input type="date"
                                                                                        name="target_date[<?php echo e($index + 1); ?>]"
                                                                                        class="form-control target-date"
                                                                                        value="<?php echo e($task->target_date); ?>">
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                                        </div>
                                                    </div>
                                                </div>
                                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!($taskData->task_status == 5) && !($taskData->task_status == 3)): ?>
                                                    <div class="submit-button mt-3" style="text-align:center;">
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
                                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                        </div>
                                    </form>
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
    $(document).ready(function() {
            $(document).on('submit', '#actiom_form', function(e) {
                e.preventDefault();
            });
            $('#actiom_form').validate({
                rules: {
                    assigner_desc: {
                        required: true,
                        pattern: /^[a-zA-Z0-9]{3}[a-zA-Z0-9\s\-_'"()]*$/,
                    },
                    reason: {
                        required: true,
                        pattern: /^[a-zA-Z0-9]{3}[a-zA-Z0-9\s\-_'"()]*$/,
                    },

                },
                messages: {
                    assigner_desc: {
                        required: "Description is required",
                        pattern: "The first three characters must be alphanumeric.",
                    },
                    reason: {
                        required: "Reason is required",
                        pattern: "The first three characters must be alphanumeric.",
                    },

                },
                errorElement: 'span',
                errorPlacement: function(error, element) {
                    error.addClass('invalid-feedback');
                    if (element.closest('.form-input').length) {
                        element.closest('.form-input').append(error);
                    } else {
                        element.after(error);
                    }
                },
                highlight: function(element) {
                    $(element).addClass('is-invalid');
                },
                unhighlight: function(element) {
                    $(element).removeClass('is-invalid');
                },
                submitHandler: function(form) {
                    let isValid = true;

                    if (isValid) {
                        form.submit();
                    }

                    return false;
                }

            });
            $(document).on('click', '.addMorcerti', function(e) {
                e.preventDefault();
                let newFields = `
                <div class="col-sm-4 mt-3">
                    <span class="float-right removeCertinew"><i class="fa fa-trash"></i></span>
                    <div class="form-group form-input">
                        <div class="fileinput fileinput-new" data-provides="fileinput">
                            <div class="fileinput-preview img-thumbnail" data-trigger="fileinput" style="width: 200px; height: 150px;">
                                <img src="<?php echo e(asset('public/assets/images/photo.png')); ?>" />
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
        });


        $(document).ready(function() {
            $(document).on('submit', '#actiom_form', function(e) {
                e.preventDefault();
            });

            $('#actiom_form').validate({
                ignore: [],
                rules: {
                },
                messages: {
                },
                errorElement: 'span',
                errorPlacement: function(error, element) {
                    error.addClass('invalid-feedback');
                    if (element.closest('.form-input').length) {
                        element.closest('.form-input').append(error);
                    } else {
                        element.after(error);
                    }
                },
                highlight: function(element, errorClass, validClass) {
                    $(element).addClass('is-invalid');
                },
                unhighlight: function(element, errorClass, validClass) {
                    $(element).removeClass('is-invalid');
                },
                submitHandler: function(form) {
                    form.submit();
                    return false;
                }
            });

            $('input[name^="title"]').each(function() {
                $(this).rules('add', {
                    required: true,
                    messages: {
                        required: "Task title is required",
                    }
                });
            });

            $('input[name^="task_details"]').each(function() {
                $(this).rules('add', {
                    required: true,
                    messages: {
                        required: "Task description is required",
                    }
                });
            });

            $('select[name^="assigned_to"]').each(function() {
                $(this).rules('add', {
                    required: true,
                    messages: {
                        required: "Please select an employee",
                    }
                });
            });

            $('input[name^="target_date"]').each(function() {
                $(this).rules('add', {
                    required: true,
                    messages: {
                        required: "Target date is required",
                    }
                });
            });

            const today = new Date().toISOString().split('T')[0];
            $(".target-date").attr('min', today);
        });

</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('admin.layouts.layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp8.2\htdocs\NeoEHS_Laravel_Complete_Pack\resources\views\meeting_task\view.blade.php ENDPATH**/ ?>