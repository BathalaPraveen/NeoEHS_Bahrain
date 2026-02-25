<?php $__env->startSection('title', 'Assign Task'); ?>
<?php $__env->startSection('pageurl', admin_url('project_management/project/list')); ?>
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
                            <li class="breadcrumb-item" aria-current="page">Project Management</li>
                            <li class="breadcrumb-item" aria-current="page">Project List</li>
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
<?php $component = App\View\Components\ButtonBack::resolve(['href' => ''.e(admin_url('project_management/project/list')).''] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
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
                                            <h5>Details</h5>
                                        </div>
                                        <div class="card-body p-0">
                                            <div class="table-responsive table-bordered">
                                                <div class="table-responsive">
                                                    <table class="table " style="width: 100%; margin-bottom: 0;">
                                                        <tbody>
                                                            <tr>
                                                                <td style="width: 20%; text-align: left;"><b>Project
                                                                        ID</b>
                                                                </td>
                                                                <td style="width: 5%; text-align: center;">:</td>
                                                                <td style="width: 25%; text-align: left;">
                                                                    <?php echo e($ProjectData->project_unique_id); ?>

                                                                </td>
                                                                <td style="width: 20%; text-align: left;"><b>Reporter
                                                                        Name</b>
                                                                </td>
                                                                <td style="width: 5%; text-align: center;">:</td>
                                                                <td style="width: 25%; text-align: left;">
                                                                    <?php echo e(getUsername($ProjectData->reporter_id)); ?>

                                                                </td>
                                                            </tr>
                                                            <tr>
                                                                <td style="width: 20%; text-align: left;"><b>Reporter's
                                                                        Designation</b>
                                                                </td>
                                                                <td style="width: 5%; text-align: center;">:</td>
                                                                <td style="width: 25%; text-align: left;">
                                                                    <?php echo e(getDesignationname($ProjectData->designation)); ?>

                                                                </td>
                                                                <td style="width: 20%; text-align: left;"><b>Created
                                                                        Date
                                                                        and Time
                                                                    </b></td>
                                                                <td style="width: 5%; text-align: center;">:</td>
                                                                <td style="width: 25%; text-align: left;">
                                                                    <?php echo e(Displaydatetimeformat($ProjectData->created_date_time)); ?>

                                                                </td>
                                                            </tr>
                                                            <tr>
                                                                <td style="width: 20%; text-align: left;">
                                                                    <b><?php echo e(__('common.company_name')); ?></b>
                                                                </td>
                                                                <td style="width: 5%; text-align: center;">:</td>
                                                                <td style="width: 25%; text-align: left;">
                                                                    <?php echo e(getCompanyname(isset($ProjectData->company_id) ? $ProjectData->company_id : '-')); ?>

                                                                </td>
                                                                <td style="width: 20%; text-align: left;">
                                                                    <b><?php echo e(__('common.loc_name')); ?></b>
                                                                </td>
                                                                <td style="width: 5%; text-align: center;">:</td>
                                                                <td style="width: 25%; text-align: left;">
                                                                    <?php echo e(getLocationname(isset($ProjectData->location_id) ? $ProjectData->location_id : '-')); ?>

                                                                </td>
                                                            </tr>
                                                            <tr>
                                                                <td style="width: 20%; text-align: left;">
                                                                    <b><?php echo e(__('common.unit_name')); ?></b>
                                                                </td>
                                                                <td style="width: 5%; text-align: center;">:</td>
                                                                <td style="width: 25%; text-align: left;">
                                                                    <?php echo e(getUnitname(isset($ProjectData->plant_id) ? $ProjectData->plant_id : '-')); ?>

                                                                </td>
                                                                <td style="width: 20%; text-align: left;">
                                                                    <b><?php echo e(__('common.dept_name')); ?></b>
                                                                </td>
                                                                <td style="width: 5%; text-align: center;">:</td>
                                                                <td style="width: 25%; text-align: left;">
                                                                    <?php echo e(getDepartment(isset($ProjectData->department) ? $ProjectData->department : '-')); ?>

                                                                </td>
                                                            </tr>
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div>

                                        </div>
                                    </div>
                                    <div class="card p-3">
                                        <div class="container-bg p-9">
                                            <h5>Project
                                                Details</h5>
                                        </div>
                                        <div class="card-body p-0">
                                            <div class="table-responsive table-bordered">
                                                <div class="table-responsive">
                                                    <table class="table " style="width: 100%; margin-bottom: 0;">
                                                        <tbody>
                                                            <tr>
                                                                <td style="width: 20%; text-align: left;"><b>Employee
                                                                        List</b>
                                                                </td>
                                                                <td style="width: 5%; text-align: center;">:</td>
                                                                <td style="width: 25%; text-align: left;">
                                                                    <?php echo e(implode(', ', array_map(fn($id) => getDepartment($id), explode(',', $ProjectData->department_groups)))); ?>

                                                                </td>
                                                                <td style="width: 20%; text-align: left;"><b>Employee
                                                                        List</b>
                                                                </td>
                                                                <td style="width: 5%; text-align: center;">:</td>
                                                                <td style="width: 25%; text-align: left;">
                                                                    <?php echo e(implode(', ', array_map(fn($id) => getUsername($id), explode(',', $ProjectData->team_members)))); ?>

                                                                </td>
                                                            </tr>
                                                            <tr>
                                                                <td style="width: 20%; text-align: left;"><b>Start
                                                                        Date</b>
                                                                </td>
                                                                <td style="width: 5%; text-align: center;">:</td>
                                                                <td style="width: 25%; text-align: left;">
                                                                    <?php echo e(Displaydateformat($ProjectData->sdate)); ?>

                                                                </td>
                                                                <td style="width: 20%; text-align: left;"><b>End
                                                                        Date</b>
                                                                </td>
                                                                <td style="width: 5%; text-align: center;">:</td>
                                                                <td style="width: 25%; text-align: left;">
                                                                    <?php echo e(Displaydateformat($ProjectData->edate)); ?>

                                                                </td>
                                                            </tr>
                                                            <tr>
                                                                <td style="width: 20%; text-align: left;"><b>Project
                                                                        Description</b>
                                                                </td>
                                                                <td style="width: 5%; text-align: center;">:</td>
                                                                <td colspan="4" style="width: 25%; text-align: left;">
                                                                    <?php echo $ProjectData->project_description; ?>

                                                                </td>
                                                            </tr>
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div>

                                        </div>

                                    </div>
                                    <form method="POST" id="event_data" enctype="multipart/form-data"
                                    action="<?php echo e(admin_url('project_management/assigntask/submit')); ?>">
                                    <?php echo csrf_field(); ?>
                                    <input type="hidden" name="project_id" value="<?php echo e($ProjectData->project_id); ?>">
                                    <input type="hidden" name="company" value="<?php echo e($ProjectData->company_id); ?>">
                                    <input type="hidden" name="location" value="<?php echo e($ProjectData->location_id); ?>">
                                    <input type="hidden" name="unit" value="<?php echo e($ProjectData->plant_id); ?>">
                                    <input type="hidden" name="department" value="<?php echo e($ProjectData->department); ?>">
                                    <input type="hidden" name="repoted_time"
                                        value="<?php echo e($ProjectData->created_date_time); ?>">
                                    <div class="col-12">
                                        <div class="card p-3">
                                            <div class="container-bg p-9 d-flex justify-content-between align-items-center">
                                                <h5 class="mb-0">Task Details</h5>

                                                <span class="btn btn-xs btn-success addMore">
                                                    <i class="fa fa-plus-square"></i> Add More
                                                </span>
                                            </div>
                                                <div class="row g-3 rounded p-2" id="stock-section">
                                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!empty($taskData) && count($taskData) > 0): ?>
                                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $taskData; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $task): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                                                    <div class="position-relative border p-3  rounded addmoreform1 task-box"
                                                        data-id="<?php echo e($task->task_id); ?>">
                                                        <input type="hidden" name="task_id[<?php echo e($index + 1); ?>]"
                                                            id="task_id" value="<?php echo e($task->task_id); ?>">
                                                        <button type="button"
                                                            class="btn btn-sm btn-danger position-absolute delete-task10"
                                                            style="top: 10px; right: 10px;">
                                                            <i class="fa fa-trash "></i>
                                                        </button>
                                                        <div class="row task-row">
                                                            <div class="col-md-3">
                                                                <div class="form-group form-input">
                                                                    <label class="form-label require">Title</label>
                                                                    <input type="text" name="title[<?php echo e($index + 1); ?>]"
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
                                                                    <select name="assigned_to[<?php echo e($index + 1); ?>]"
                                                                        class="form-control select2 assigned_to"
                                                                        style="width: 100%">
                                                                        <option value="">Select
                                                                            Employee</option>
                                                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $allemployee; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $value): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                                                                        <option value="<?php echo e($value->user_id); ?>" <?php echo e($task->
                                                                            assigned_to == $value->user_id ? 'selected' : ''); ?>>
                                                                            <?php echo e($value->emp_name); ?>

                                                                        </option>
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
                                                        class="position-relative border p-3  rounded addmoreform1 task-box">
                                                        <input type="hidden" name="task_id[1]" id="task_id" value="">
                                                        <button type="button"
                                                            class="btn btn-sm btn-danger position-absolute delete-task10"
                                                            style="top: 10px; right: 10px;">
                                                            <i class="fa fa-trash "></i>
                                                        </button>

                                                        <div class="row task-row">
                                                            <div class="col-md-3">
                                                                <div class="form-group form-input">
                                                                    <label class="form-label require">Title</label>
                                                                    <input type="text" name="title[1]" id="title"
                                                                        class="form-control" placeholder="Enter Title">
                                                                </div>
                                                            </div>
                                                            <div class="col-md-3 mt">
                                                                <div class="form-group form-input">
                                                                    <label class="form-label require">Task
                                                                        Description</label>
                                                                    <input type="text" name="task_details[1]"
                                                                        id="task_details" class="form-control"
                                                                        placeholder="Enter Task Description">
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
                        normalizer: function(value) {
                            return $.trim(value);
                        },
                        minlength: 3,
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
                        normalizer: function(value) {
                            return $.trim(value);
                        },
                        minlength: 3,
                    },
                },
                messages: {
                    'title[1]': {
                        required: "Task title is required",
                        minlength: "Minimum 3 characters required",
                        minlength: "Minimum 3 characters required",
                    },
                    'target_date[1]': {
                        required: "Target date is required",
                        uniqueEmployeeDate: "This employee already has a task on this date"
                    },
                    'task_details[1]': {
                        required: "Task description is required",
                        minlength: "Minimum 3 characters required",
                    },
                    'assigned_to[1]': {
                        required: "Please select an employee",
                    },
                },
                errorElement: 'span',
                errorPlacement: function(error, element) {
                    error.addClass('invalid-feedback');
                    console.log(element);
                    if (element.closest('.form-input').length) {
                        element.closest('.form-input').append(error);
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
                    if (!$('#event_data').valid()) {
                        return false;
                    }

                    form.submit();

                    return false;
                }
            });

            var rowCount = $('.addmoreform1').length;
            $('.addMore').click(function() {
                rowCount++;
                let inputGroup = `
                            <div class="position-relative border p-3  rounded addmoreform1 task-box" data-id="">
                                        <input type="hidden" name="task_id[${rowCount}]" value="">
                                    <button type="button"
                                        class="btn btn-sm btn-danger position-absolute delete-task10"
                                        style="top: 10px; right: 10px;">
                                        <i class="fa fa-trash "></i>
                                    </button>
                                    <div class="row">

                                    <div class="col-md-3">
                                <div class="form-group form-input">
                                    <label class="form-label require">
                                        Title </label>
                                    <input type="text" name="title[${rowCount}]" id='title'
                                        class="form-control" placeholder=" Enter Title">
                                </div>
                            </div>
                            <div class="col-md-3 mt">
                                <div class="form-group form-input">
                                    <label class="form-label require">Task Description</label>
                                    <input type="text" name="task_details[${rowCount}]"
                                        id='task_details' class="form-control"
                                        placeholder=" Enter Task Description">
                                </div>

                            </div>
                            <div class="col-md-3">
                                <div class="form-group form-input">
                                    <label class="form-label require">Assigned To</label>
                                    <select name="assigned_to[${rowCount}]"
                                        class="form-control select2 assigned_to"
                                        style="width: 100%">
                                        <option value="">Select Employee</option>
                                        <?php $__currentLoopData = $allemployee; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $value): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <option value="<?php echo e($value->user_id); ?>">
                                            <?php echo e($value->emp_name); ?></option>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    </select>
                                    <span class="text-danger cont_company_error"
                                        style="font-size: 12px;"></span>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group form-input">
                                    <label class="form-label require">Target Date</label>
                                    <input type="date" name="target_date[${rowCount}]"
                                        class="form-control target-date">
                                </div>
                            </div>
                            </div>

                            </div>
                        `;
                $('#stock-section').append(inputGroup);
                const startDate = "<?php echo e($ProjectData->sdate); ?>";
                const endDate = "<?php echo e($ProjectData->edate); ?>";
                $(".target-date").attr("min", startDate);
                $(".target-date").attr("max", endDate);
                $(".target-date").on("change", function(e) {
                    const selectedDate = $(this).val();
                });
                $('.select2').select2();
                $(`[name="title[${rowCount}]"]`).rules("add", {
                    required: true,
                    normalizer: function(value) {
                        return $.trim(value);
                    },
                    minlength: 3,
                    messages: {
                        required: "Task title is required",
                        minlength: "Minimum 3 characters required",
                    }
                });
                $(`[name="task_details[${rowCount}]"]`).rules("add", {
                    required: true,
                    normalizer: function(value) {
                        return $.trim(value);
                    },
                    minlength: 3,
                    messages: {
                        required: "Task description is required",
                        minlength: "Minimum 3 characters required",
                    }
                });
                $(`[name="assigned_to[${rowCount}]"]`).rules("add", {
                    required: true,
                    messages: {
                        required: "Please select an employee"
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
            const startDate = "<?php echo e($ProjectData->sdate); ?>";
            const endDate = "<?php echo e($ProjectData->edate); ?>";
            $(".target-date").attr("min", startDate);
            $(".target-date").attr("max", endDate);
            $(".target-date").on("change", function(e) {
                const selectedDate = $(this).val();
            });
        });
        $(document).on('click', '.delete-task10', function() {
            let taskBoxes = $('.task-box:visible');
            if (taskBoxes.length > 1) {
                let box = $(this).closest('.task-box');
                let taskId = box.data('id');

                Swal.fire({
                    title: 'Are you sure?',
                    text: "Do you really want to delete this Task Details?",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#3085d6',
                    cancelButtonColor: '#d33',
                    confirmButtonText: 'Yes, delete it!'
                }).then((result) => {
                    if (result.isConfirmed) {
                        if (taskId) {
                            $.ajax({
                                url: "<?php echo e(admin_url('project_management/taskdata/delete')); ?>",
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
    </script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('admin.layouts.layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp8.2\htdocs\NeoEHS_Laravel_Complete_Pack\resources\views\project_management\projectviews\task.blade.php ENDPATH**/ ?>