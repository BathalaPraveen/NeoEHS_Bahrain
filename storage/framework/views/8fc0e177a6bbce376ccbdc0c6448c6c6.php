<?php $__env->startSection('title', 'Assign Task'); ?>
<?php $__env->startSection('pageurl', admin_url('meeting/list')); ?>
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
                            <li class="breadcrumb-item" aria-current="page">Safety Meeting</li>
                            <li class="breadcrumb-item" aria-current="page">Safety Meeting List</li>
                            <li class="breadcrumb-item active" aria-current="page">Assign Task</li>
                        </ol>
                    </nav>
                </div>

            </div>
            <div class="row">
                <div class="col">
                    <div class="card mainCard">
                        <div class="card border-top border-0 border-4 border-primary">

                            <div class="card-body">
                                <div class="card-header">
                                    <div class="d-lg-flex align-items-center gap-3">

                                        <div class="position-relative">
                                            <h5 class="card-title">Assign Task</h5>
                                        </div>
                                        <div class="ms-auto">
                                            <?php if (isset($component)) { $__componentOriginalac7f69088198ba705a69e62a8d0c30a0 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalac7f69088198ba705a69e62a8d0c30a0 = $attributes; } ?>
<?php $component = App\View\Components\ButtonBack::resolve(['href' => ''.e(admin_url('meeting/list')).''] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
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
                                <div class="col-12">
                                    <div class="card p-3">
                                        <div class="container-bg p-9">
                                            <h5>Basic
                                                    Details</h5>
                                        </div>
                                        <div class="card-body p-0">
                                            <div class="table-responsive table-bordered">
                                                <table class="table" style="width: 100%; margin-bottom: 0;">
                                                    <tbody>
                                                        <tr>
                                                            <td style="width: 20%; text-align: left;"><b>Meeting ID</b>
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
                                                            <td style="width: 20%; text-align: left;"><b>Created Date
                                                                    and Time</b></td>
                                                            <td style="width: 5%; text-align: center;">:</td>
                                                            <td style="width: 25%; text-align: left;">
                                                                <?php echo e(Displaydatetimeformat($MeetingData->created_date_time)); ?>

                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td style="width: 20%; text-align: left;">
                                                                <b><?php echo e(__('common.company_name')); ?></b>
                                                            </td>
                                                            <td style="width: 5%; text-align: center;">:</td>
                                                            <td style="width: 25%; text-align: left;">
                                                                <?php echo e(getCompanyname($MeetingData->company_id)); ?>

                                                            </td>
                                                            <td style="width: 20%; text-align: left;">
                                                                <b><?php echo e(__('common.loc_name')); ?></b>
                                                            </td>
                                                            <td style="width: 5%; text-align: center;">:</td>
                                                            <td style="width: 25%; text-align: left;">
                                                                <?php echo e(getLocationname($MeetingData->location_id)); ?>

                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td style="width: 20%; text-align: left;">
                                                                <b><?php echo e(__('common.unit_name')); ?>

                                                                </b>
                                                            </td>
                                                            <td style="width: 5%; text-align: center;">:</td>
                                                            <td style="width: 25%; text-align: left;">
                                                                <?php echo e(getUnitname($MeetingData->plant_id)); ?>

                                                            </td>
                                                            <td style="width: 20%; text-align: left;">
                                                                <b><?php echo e(__('common.dept_name')); ?></b>
                                                            </td>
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
                                            <h5>Meeting
                                                Details</h5>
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
                                                            <td style="width: 20%; text-align: left;"><b>End Date</b>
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
                                                            <td colspan="4" style="width: 25%; text-align: left;">
                                                                <?php echo $MeetingData->meeting_agenda; ?>

                                                            </td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>

                                    </div>
                                    <form method="POST" id="event_data" enctype="multipart/form-data"
                                        action="<?php echo e(admin_url('meeting/assigntask/submit')); ?>">
                                        <input type="hidden" name="meeting_id" value="<?php echo e($MeetingData->meeting_id); ?>">
                                        <input type="hidden" name="company" value="<?php echo e($MeetingData->company_id); ?>">
                                        <input type="hidden" name="location" value="<?php echo e($MeetingData->location_id); ?>">
                                        <input type="hidden" name="unit" value="<?php echo e($MeetingData->plant_id); ?>">
                                        <input type="hidden" name="department" value="<?php echo e($MeetingData->department); ?>">
                                        <input type="hidden" name="repoted_time"
                                            value="<?php echo e($MeetingData->created_date_time); ?>">
                                        <div class="col-12">
                                            <div class="card p-3">
                                                <div class="container-bg p-9 d-flex justify-content-between align-items-center">
                                                <h5 class="mb-0">Event Details</h5>
                                                    <span class="btn btn-xs btn-success float-end addMorcerti"
                                                        id="">
                                                        <i class="fa fa-plus-square"></i> Add More
                                                    </span>
                                                </div>
                                                <div class="card-body">
                                                    <?php echo csrf_field(); ?>
                                                    <div class="row viewpage">
                                                        <div class="container border rounded p-3" id="event_section">
                                                            <div class="row fw-bold text-dark border-bottom pb-2"
                                                                style="background-color: #f8f9fa;">
                                                                <div class="col-md-7">
                                                                    Event Title <span class="text-danger">*</span>
                                                                </div>
                                                                <div class="col-md-4">
                                                                    Image <span class="text-danger">*</span>
                                                                </div>
                                                                <div class="col-md-1">
                                                                    Action
                                                                </div>
                                                            </div>
                                                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!empty($eventData) && count($eventData) > 0): ?>
                                                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $eventData; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $event): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                                                                    <div class="row align-items-start border-bottom py-3 event-box"
                                                                        data-id="<?php echo e($event->event_id); ?>">
                                                                        <input type="hidden"
                                                                            value="<?php echo e($event->event_id); ?>"
                                                                            name="event_id[<?php echo e($key + 1); ?>]">
                                                                        <div class="col-md-7">
                                                                            <input type="text"
                                                                                name="event[<?php echo e($key + 1); ?>]"
                                                                                class="form-control"
                                                                                placeholder="Enter the Event Title"
                                                                                value="<?php echo e($event->event_title); ?>">
                                                                        </div>
                                                                        <div class="col-md-4">
                                                                            <div class="form-group form-input">
                                                                                <div class="fileinput fileinput-new"
                                                                                    data-provides="fileinput">
                                                                                    <div class="fileinput-preview img-thumbnail mb-2"
                                                                                        style="width: 100%; height: 150px; max-width: 200px;">
                                                                                        <img src="<?php echo e(asset($event->filepath)); ?>"
                                                                                            style="max-height: 100%; max-width: 100%;">
                                                                                    </div>
                                                                                    <span class="btn-file d-block">
                                                                                        <span
                                                                                            class="btn btn-sm btn-primary fileinput-new">Upload
                                                                                            attachment</span>
                                                                                        <span
                                                                                            class="btn btn-sm btn-warning fileinput-exists">Change</span>
                                                                                        <input type="file"
                                                                                            name="useeafterfix[<?php echo e($key + 1); ?>]"
                                                                                            class="form-control"
                                                                                            accept="image/png, image/jpeg, image/jpg">
                                                                                    </span>
                                                                                </div>
                                                                                <span class="fileuploaderror d-block mt-1"
                                                                                    style="display: none;"></span>
                                                                            </div>
                                                                        </div>
                                                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!empty($event->filepath)): ?>
                                                                            <input type="hidden"
                                                                                name="existing_image[<?php echo e($key + 1); ?>]"
                                                                                value="<?php echo e($event->filepath); ?>">
                                                                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                                                                        <div class="col-md-1 d-flex align-items-center">
                                                                            <button type="button"
                                                                                class="btn btn-danger delete-event">
                                                                                <i class="fa fa-trash"></i>
                                                                            </button>
                                                                        </div>
                                                                    </div>
                                                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                                            <?php else: ?>
                                                                
                                                                <div
                                                                    class="row align-items-start border-bottom py-3 event-box">
                                                                    <div class="col-md-7">
                                                                        <input type="text" name="event[1]"
                                                                            class="form-control"
                                                                            placeholder="Enter the Event Title">
                                                                    </div>

                                                                    <div class="col-md-4">
                                                                        <div class="form-group form-input">
                                                                            <div class="fileinput fileinput-new"
                                                                                data-provides="fileinput">
                                                                                <div class="fileinput-preview img-thumbnail mb-2"
                                                                                    style="width: 100%; height: 150px; max-width: 200px;">
                                                                                    <img src="<?php echo e(asset('assets/images/photo.png')); ?>"
                                                                                        style="max-height: 100%; max-width: 100%;">
                                                                                </div>
                                                                                <span class="btn-file d-block">
                                                                                    <span
                                                                                        class="btn btn-sm btn-primary fileinput-new">Upload
                                                                                        attachment</span>
                                                                                    <span
                                                                                        class="btn btn-sm btn-warning fileinput-exists">Change</span>
                                                                                    <input type="file"
                                                                                        name="useeafterfix[1]"
                                                                                        class="form-control"
                                                                                        accept="image/png, image/jpeg, image/jpg">
                                                                                </span>
                                                                            </div>
                                                                            <span class="fileuploaderror d-block mt-1"
                                                                                style="display: none;"></span>
                                                                        </div>
                                                                    </div>

                                                                    <div class="col-md-1 d-flex align-items-center">
                                                                        <button type="button"
                                                                            class="btn btn-danger delete-event">
                                                                            <i class="fa fa-trash"></i>
                                                                        </button>
                                                                    </div>
                                                                </div>
                                                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="card p-3">
                                                <div class="container-bg p-9 d-flex justify-content-between align-items-center">
                                                <h5 class="mb-0">Minitues Of Meeting (MOM)</h5>

                                                </div>
                                                <div class="card-body">
                                                    <div class="col-md-12">
                                                        <div class="form-group form-input">
                                                            <label class="form-label ">Create New MOM</label>
                                                            <textarea name="mintue_of_meet" id="mintue_of_meet"><?php echo e(old('mintue_of_meet', $mom ?? '')); ?></textarea>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="card p-3">
                                                <div class="container-bg p-9 d-flex justify-content-between align-items-center">
                                                    <h5 class="mb-0">Task Details</h5>
                                                    <span class="btn btn-xs btn-success float-end addMore" id="">
                                                        <i class="fa fa-plus-square"></i> Add More
                                                    </span>
                                                </div>
                                                <div>
                                                    <div class="row g-3 rounded m-2 my-1 p-2 pb-4" id="stock-section">
                                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!empty($taskData) && count($taskData) > 0): ?>
                                                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $taskData; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $task): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                                                                <div class="position-relative border p-3 mb-3 rounded addmoreform1 task-box"
                                                                    data-id="<?php echo e($task->task_id); ?>">
                                                                    <input type="hidden"
                                                                        name="task_id[<?php echo e($index + 1); ?>]"
                                                                        id="task_id" value="<?php echo e($task->task_id); ?>">
                                                                    <button type="button"
                                                                        class="btn btn-sm btn-danger position-absolute delete-task10"
                                                                        style="top: 10px; right: 10px;">
                                                                        <i class="fa fa-trash "></i>
                                                                    </button>
                                                                    <div class="row task-row">
                                                                        <div class="col-md-3">
                                                                            <div class="form-group form-input">
                                                                                <label
                                                                                    class="form-label require">Title</label>
                                                                                <input type="text"
                                                                                    name="title[<?php echo e($index + 1); ?>]"
                                                                                    id="title" class="form-control"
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
                                                                                    id="task_details" class="form-control"
                                                                                    placeholder="Enter Task Details"
                                                                                    value="<?php echo e($task->task_description); ?>">
                                                                            </div>
                                                                        </div>
                                                                        <div class="col-md-3">
                                                                            <div class="form-group form-input">
                                                                                <label class="form-label require">Assigned
                                                                                    To</label>
                                                                                <select
                                                                                    name="assigned_to[<?php echo e($index + 1); ?>]"
                                                                                    class="form-control select2 assigned_to"
                                                                                    style="width: 100%">
                                                                                    <option value="">Select Employee
                                                                                    </option>
                                                                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $allemployee; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $value): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                                                                                        <option
                                                                                            value="<?php echo e($value->id); ?>"
                                                                                            <?php echo e($task->assigned_to == $value->user_id ? 'selected' : ''); ?>>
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
                                                                                <label class="form-label require">Target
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
                                                        <?php else: ?>
                                                            <div
                                                                class="position-relative border p-3 mb-3 rounded addmoreform1 task-box">
                                                                <input type="hidden" name="task_id[1]" id="task_id"
                                                                    value="">
                                                                <button type="button"
                                                                    class="btn btn-sm btn-danger position-absolute delete-task10"
                                                                    style="top: 10px; right: 10px;">
                                                                    <i class="fa fa-trash "></i>
                                                                </button>
                                                                <div class="row task-row">
                                                                    <div class="col-md-3">
                                                                        <div class="form-group form-input">
                                                                            <label class="form-label require">Title</label>
                                                                            <input type="text" name="title[1]"
                                                                                id="title" class="form-control"
                                                                                placeholder="Enter Title">
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-md-3 mt">
                                                                        <div class="form-group form-input">
                                                                            <label class="form-label require">Task
                                                                                Details</label>
                                                                            <input type="text" name="task_details[1]"
                                                                                id="task_details" class="form-control"
                                                                                placeholder="Enter Task Details">
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-md-3">
                                                                        <div class="form-group form-input">
                                                                            <label class="form-label require">Assigned
                                                                                To</label>
                                                                            <select name="assigned_to[1]"
                                                                                class="form-control select2 assigned_to"
                                                                                style="width: 100%">
                                                                                <option value="">Select Employee
                                                                                </option>
                                                                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $allemployee; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $value): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                                                                                    <option value="<?php echo e($value->user_id); ?>">
                                                                                        <?php echo e($value->emp_name); ?></option>
                                                                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                                                            </select>
                                                                            <span class="text-danger cont_company_error"
                                                                                style="font-size: 12px;"></span>
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-md-3">
                                                                        <div class="form-group form-input">
                                                                            <label class="form-label require">Target
                                                                                Date</label>
                                                                            <input type="date" name="target_date[1]"
                                                                                class="form-control target-date">
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                                    </div>
                                                </div>
                                            </div>
                                            <hr>
                                        </div>
                                        <div class="submit-button" style="text-align:center;">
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
        $(".select2").select2();
        CKEDITOR.replace('mintue_of_meet', {
            toolbar: [{
                    name: 'basicstyles',
                    items: ['Bold', 'Italic', 'Underline', 'Strike', 'RemoveFormat']
                },
                {
                    name: 'paragraph',
                    items: ['NumberedList', 'BulletedList']
                },
                {
                    name: 'colors',
                    items: ['TextColor']
                }
            ]
        });
        CKEDITOR.instances['mintue_of_meet'].on('change', function() {
            $('#mintue_of_meet').valid();
        });

        console.log('CKEditor instance:', CKEDITOR.instances['mintue_of_meet']);
        $.validator.addMethod("uniqueEmployeeDate", function(value, element) {
            let isValid = true;
            let currentRow = $(element).closest(".task-box");
            let selectedEmp = currentRow.find(".assigned_to").val();
            let selectedDate = value;
            $(".task-box").not(currentRow).each(function() {
                let emp = $(this).find(".assigned_to").val();
                let date = $(this).find(".target-date").val();
                if (emp && date && emp === selectedEmp && date === selectedDate) {
                    isValid = false;
                    return false;
                }
            });

            return isValid;
        }, "This employee already has a task with the same target date.");
        $(document).ready(function() {
            $(document).on('submit', '#event_data', function(e) {
                e.preventDefault();
            });
            $('#event_data').validate({
                ignore: [],
                rules: {
                    'title[1]': {
                        required: true,
                    },
                    'target_date[1]': {
                        required: true,
                        uniqueEmployeeDate: true
                    },
                    'assigned_to[1]': {
                        required: true,
                    },
                    'task_details[1]': {
                        required: true,
                    },
                    'useeafterfix[1]': {
                        required: function(element) {
                            return $('input[name="existing_image[1]"]').length === 0;
                        }
                    },
                    'event[1]': {
                        required: true,
                        minlength: 3,
                        normalizer: function(value) {
                            return $.trim(value);
                        },
                        maxlength: 20,
                    },
                    mintue_of_meet: {
                        required: function() {
                            if (CKEDITOR.instances['mintue_of_meet']) {
                                const data = CKEDITOR.instances['mintue_of_meet'].getData();
                                const plainText = $('<div>').html(data).text().trim();
                                if (plainText.length == 0) {
                                    return true;
                                } else {
                                    return false;
                                }
                            }
                            return true;
                        },
                        minlength: 5,
                        maxlength: 600
                    },
                },
                messages: {
                    'title[1]': {
                        required: "Task title is required",
                    },
                    'target_date[1]': {
                        required: "Target date is required",
                        uniqueEmployeeDate: "This employee already has a task on this date"
                    },
                    'task_details[1]': {
                        required: "Task description is required",
                    },
                    'assigned_to[1]': {
                        required: "Please select an employee",
                    },
                    'useeafterfix[1]': {
                        required: "image is required",
                    },
                    'event[1]': {
                        required: "Event title is required",
                        minlength: "Minimum 3 characters",
                        maxlength: "Maximum 20 characters"
                    },
                    mintue_of_meet: {
                        required: "MOM is required",
                        minlength: "Minimum 5 characters required",
                        maxlength: "Maximum 600 characters allowed"
                    }
                },
                errorElement: 'span',
                errorPlacement: function(error, element) {

                    error.addClass('invalid-feedback');
                    console.log(element);
                    if (element.closest('.form-input').length) {
                        element.closest('.form-input').append(error);
                    } else if (element.attr('name') === 'mintue_of_meet') {
                        const editorDiv = $('#mintue_of_meet').nextAll('.cke').first();
                        error.addClass('text-danger');
                        error.insertAfter(editorDiv);
                    } else if (element.parent('.flex-grow-1').length) {
                        element.parent('.flex-grow-1').append(error);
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
                    for (let instance in CKEDITOR.instances) {
                        CKEDITOR.instances[instance].updateElement(); // Sync textarea content
                    }

                    if (!$('#event_data').valid()) {
                        return false;
                    }
                    form.submit();
                    return false;
                }
            });

            $('.addMorcerti').click(function() {
                let maxIndex = 0;
                $('input[name^="event["]').each(function() {
                    const name = $(this).attr('name');
                    const match = name.match(/event\[(\d+)\]/);
                    if (match) {
                        const index = parseInt(match[1]);
                        if (index > maxIndex) {
                            maxIndex = index;
                        }
                    }
                });
                let count = maxIndex + 1;
                let inputGroup = `
                        <div class="row align-items-start border-bottom py-3 event-box" data-id="">
                            <!-- Event Title -->
                            <div class="col-md-7">
                                <input type="text" name="event[${count}]" class="form-control" placeholder="Enter the Event Title">
                            </div>
                            <!-- Event Image -->
                            <div class="col-md-4">
                                <div class="form-group form-input">
                                    <div class="fileinput fileinput-new" data-provides="fileinput">
                                        <div class="fileinput-preview img-thumbnail mb-2" style="width: 100%; height: 150px; max-width: 200px;">
                                            <img src="<?php echo e(asset('assets/images/photo.png')); ?>" />
                                        </div>
                                        <span class="btn-file d-block">
                                            <span class="btn btn-sm btn-primary fileinput-new">Upload attachment</span>
                                            <span class="btn btn-sm btn-warning fileinput-exists">Change</span>
                                            <input type="file" name="useeafterfix[${count}]" class="form-control" accept="image/png, image/jpeg, image/jpg">
                                        </span>
                                    </div>
                                    <span class="fileuploaderror d-block mt-1" style="display: none;"></span>
                                </div>
                            </div>
                            <!-- Delete Button -->
                            <div class="col-md-1 d-flex align-items-center">
                                <button type="button" class="btn btn-danger delete-event">
                                    <i class="fa fa-trash"></i>
                                </button>
                            </div>
                        </div>
                    `;
                $('#event_section').append(inputGroup);

                $(`input[name="event[${count}]"]`).rules("add", {
                    required: true,
                    minlength: 3,
                    maxlength: 20,
                    normalizer: function(value) {
                        return $.trim(value);
                    },
                    messages: {
                        required: "Event title is required",
                        minlength: "Please enter at least 3 characters",
                        maxlength: "Maximum 20 characters"
                    }
                });

                $(`input[name="useeafterfix[${count}]"]`).rules("add", {
                    required: function() {
                        return $(`input[name="existing_image[${count}]"]`).length === 0;
                    },
                    messages: {
                        required: "Image is required",
                    }
                });


            });

            var rowCount = $('.addmoreform1').length;
            $('.addMore').click(function() {
                rowCount++;
                let inputGroup = `
            <div class="position-relative border p-3 mb-3 rounded addmoreform1 task-box" data-id="">
                <input type="hidden" name="task_id[${rowCount}]" value="">
                <button type="button" class="btn btn-sm btn-danger position-absolute delete-task10" style="top: 10px; right: 10px;">
                    <i class="fa fa-trash "></i>
                </button>
                <div class="row">
                    <div class="col-md-3">
                        <div class="form-group form-input">
                            <label class="form-label require">Title</label>
                            <input type="text" name="title[${rowCount}]" class="form-control" placeholder="Enter Title">
                        </div>
                    </div>
                    <div class="col-md-3 mt">
                        <div class="form-group form-input">
                            <label class="form-label require">Task Details</label>
                            <input type="text" name="task_details[${rowCount}]" class="form-control"
                                placeholder="Enter Task Details">
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group form-input">
                            <label class="form-label require">Assigned To</label>
                            <select name="assigned_to[${rowCount}]" class="form-control select3 assigned_to"
                                style="width: 100%">
                                <option value="">Select Employee</option>
                                <?php $__currentLoopData = $allemployee; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $value): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($value->user_id); ?>"><?php echo e($value->emp_name); ?></option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group form-input">
                            <label class="form-label require">Target Date</label>
                            <input type="date" name="target_date[${rowCount}]" class="form-control target-date">
                        </div>
                    </div>
                </div>
            </div>
            `;


                $('#stock-section').append(inputGroup);
                $(".select3").select2();
                const startDate = "<?php echo e($MeetingData->sdate); ?>";
                const endDate = "<?php echo e($MeetingData->edate); ?>";
                $(".target-date").attr("min", startDate);
                $(".target-date").attr("max", endDate);
                $(".target-date").on("change", function(e) {
                    const selectedDate = $(this).val();
                });

                // Validation rules
                $(`[name="title[${rowCount}]"]`).rules("add", {
                    required: true,
                    messages: {
                        required: "Task title is required"
                    }
                });

                $(`[name="task_details[${rowCount}]"]`).rules("add", {
                    required: true,
                    messages: {
                        required: "Task description is required"
                    }
                });

                $(`[name="assigned_to[${rowCount}]"]`).rules("add", {
                    required: true,
                    uniqueEmployeeDate: true,
                    messages: {
                        required: "Please select an employee",
                        uniqueEmployeeDate: "This employee already has a task on this date"
                    }
                });

                $(`[name="target_date[${rowCount}]"]`).rules("add", {
                    required: true,
                    uniqueEmployeeDate: true,
                    messages: {
                        required: "Target date is required",
                        uniqueEmployeeDate: "This employee already has a task on this date"
                    }
                });
            });
        });


        $(document).ready(function() {
            const startDate = "<?php echo e($MeetingData->sdate); ?>";
            const endDate = "<?php echo e($MeetingData->edate); ?>";
            $(".target-date").attr("min", startDate);
            $(".target-date").attr("max", endDate);
            $(".target-date").on("change", function(e) {
                const selectedDate = $(this).val();
            });
        });


        $(document).on('click', '.delete-event', function() {
            let equipBoxes = $('.event-box:visible');
            if (equipBoxes.length > 1) {
                let box = $(this).closest('.event-box');
                let equipId = box.data('id');

                Swal.fire({
                    title: 'Are you sure?',
                    text: "Do you really want to delete this  Event?",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#3085d6',
                    cancelButtonColor: '#d33',
                    confirmButtonText: 'Yes, delete it!'
                }).then((result) => {
                    if (result.isConfirmed) {
                        if (equipId) {
                            $.ajax({
                                url: "<?php echo e(admin_url('meeting/task_event/delete')); ?>",
                                type: 'POST',
                                headers: {
                                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr(
                                        'content')
                                },
                                data: {
                                    id: equipId
                                },
                                success: function(response) {
                                    if (response.status === 'success') {
                                        box.remove();
                                    } else {
                                        Swal.fire('Error',
                                            'Unable to delete Event.',
                                            'error');
                                    }
                                },
                                error: function() {
                                    Swal.fire('Error', 'Server error occurred.',
                                        'error');
                                }
                            });
                        } else {
                            box.remove();
                        }
                    }
                });
            } else {
                Swal.fire({
                    icon: 'warning',
                    title: 'Warning',
                    text: 'At least one Event is required.',
                    confirmButtonColor: '#d33'
                });
            }
        });

        $(document).on('click', '.delete-task10', function() {
            let taskBoxes = $('.task-box:visible');
            if (taskBoxes.length > 1) {
                let box = $(this).closest('.task-box');
                let taskId = box.data('id');
                Swal.fire({
                    title: 'Are you sure?',
                    text: "Do you really want to delete this  Task Details?",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#3085d6',
                    cancelButtonColor: '#d33',
                    confirmButtonText: 'Yes, delete it!'
                }).then((result) => {
                    if (result.isConfirmed) {
                        if (taskId) {
                            $.ajax({
                                url: "<?php echo e(admin_url('meeting/taskdata/delete')); ?>",
                                type: 'POST',
                                headers: {
                                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr(
                                        'content')
                                },
                                data: {
                                    id: taskId
                                },
                                success: function(response) {
                                    if (response.status === 'success') {
                                        box.remove();
                                    } else {
                                        Swal.fire('Error',
                                            'Unable to delete Task.',
                                            'error');
                                    }
                                },
                                error: function() {
                                    Swal.fire('Error', 'Server error occurred.',
                                        'error');
                                }
                            });
                        } else {
                            box.remove();
                        }
                    }
                });
            } else {
                Swal.fire({
                    icon: 'warning',
                    title: 'Warning',
                    text: 'At least one Task is required.',
                    confirmButtonColor: '#d33'
                });
            }
        });

        $(document).ready(function() {
            $(document).on('change', '#cat_id', function() {
                var catId = ($(this).val());
                $.ajax({
                    type: 'GET',
                    url: "<?php echo e(admin_url('safety/ppe/event/getsub')); ?>",
                    data: {
                        catId: catId
                    },
                    success: function(data) {
                        $('#subcat_id').empty();
                        $('#subcat_id').append(
                            '<option value="">Select Subcategory</option>');
                        $.each(data, function(index, item) {
                            $('#subcat_id').append($('<option>', {
                                value: item.id,
                                text: item.subcategory
                            }));
                        });
                    }
                });
            });
        });
    </script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('admin.layouts.layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp8.2\htdocs\NeoEHS_Laravel_Complete_Pack\resources\views\safety_meeting\task.blade.php ENDPATH**/ ?>