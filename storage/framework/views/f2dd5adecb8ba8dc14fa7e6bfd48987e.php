<?php $__env->startSection('title', 'Mark Attendance'); ?>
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
                            <li class="breadcrumb-item active" aria-current="page">Mark Attendance</li>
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
                                            <h5 class="card-title">Mark Attendance</h5>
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
                                                                <td style="width: 20%; text-align: left;"><b>Created Date and Time</b></td>
                                                                <td style="width: 5%; text-align: center;">:</td>
                                                                <td style="width: 25%; text-align: left;">
                                                                    <?php echo e(Displaydatetimeformat($MeetingData->created_date_time)); ?>

                                                                </td>
                                                            </tr>
                                                            <tr>
                                                                <td style="width: 20%; text-align: left;"><b><?php echo e(__('common.company_name')); ?></b></td>
                                                                <td style="width: 5%; text-align: center;">:</td>
                                                                <td style="width: 25%; text-align: left;">
                                                                    <?php echo e(getCompanyname($MeetingData->company_id)); ?>

                                                                </td>
                                                                <td style="width: 20%; text-align: left;"><b><?php echo e(__('common.loc_name')); ?></b></td>
                                                                <td style="width: 5%; text-align: center;">:</td>
                                                                <td style="width: 25%; text-align: left;">
                                                                    <?php echo e(getLocationname($MeetingData->location_id)); ?>

                                                                </td>
                                                            </tr>
                                                            <tr>
                                                                <td style="width: 20%; text-align: left;"><b><?php echo e(__('common.unit_name')); ?>

                                                                    </b></td>
                                                                <td style="width: 5%; text-align: center;">:</td>
                                                                <td style="width: 25%; text-align: left;">
                                                                    <?php echo e(getUnitname($MeetingData->plant_id)); ?>

                                                                </td>
                                                                <td style="width: 20%; text-align: left;"><b><?php echo e(__('common.dept_name')); ?></b></td>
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
                                                                <td style="width: 20%; text-align: left;"><b><?php echo e(__('common.dept_name')); ?></b></td>
                                                                <td style="width: 5%; text-align: center;">:</td>
                                                                <td style="width: 25%; text-align: left;">
                                                                    <?php echo e(implode(', ', array_map(fn($id) => getDepartment($id), explode(',',
                                                                    $MeetingData->department_group)))); ?>

                                                                </td>
                                                                <td style="width: 20%; text-align: left;"><b>Employee List</b>
                                                                </td>
                                                                <td style="width: 5%; text-align: center;">:</td>
                                                                <td style="width: 25%; text-align: left;">
                                                                    <?php echo e(implode(', ', array_map(fn($id) => getUsername($id), explode(',',
                                                                    $MeetingData->emplist)))); ?>

                                                                </td>
                                                            </tr>
                                                            <tr>
                                                                <td style="width: 20%; text-align: left;"><b><?php echo e(__('common.start_date')); ?></b>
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
                                                                <td style="width: 20%; text-align: left;"><b><?php echo e(__('common.start_time')); ?></b>
                                                                </td>
                                                                <td style="width: 5%; text-align: center;">:</td>
                                                                <td style="width: 25%; text-align: left;">
                                                                    <?php echo e(Displaytimeformat($MeetingData->meetingstarttime)); ?>

                                                                </td>
                                                                <td style="width: 20%; text-align: left;"><b><?php echo e(__('common.end_time')); ?></b>
                                                                </td>
                                                                <td style="width: 5%; text-align: center;">:</td>
                                                                <td style="width: 25%; text-align: left;">
                                                                    <?php echo e(Displaytimeformat($MeetingData->meetingendtime)); ?>

                                                                </td>
                                                            </tr>
                                                            <tr>
                                                                <td style="width: 20%; text-align: left;"><b>Meeting Agenda</b>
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
                                    <form class="attendence" action="<?php echo e(admin_url('meeting/attendence/submit')); ?>"
                                        method="POST">
                                        <?php echo csrf_field(); ?>
                                        <div class="col-12">
                                            <div class="card p-3">
                                                <div class="container-bg p-9">
                                                    <h5>Attendance Details</b>
                                                </div>
                                                <div class="card-body">
                                                    <div class="row viewpage">
                                                        <div class="col-12 table-responsive table-bordered">
                                                            <table class="table "
                                                                style="width: 100%; margin-bottom: 0;">
                                                                <thead>
                                                                    <tr>
                                                                        <th>S.No</th>
                                                                        <th>Employee Id</th>
                                                                        <th>Employee Name</th>
                                                                        <th>Attendance (Present / Absent)</th>
                                                                    </tr>
                                                                </thead>
                                                                <tbody>
                                                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!empty($attendanceData['data']) && count($attendanceData['data']) > 0): ?>
                                                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $attendanceData['data']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $data): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                                                                            <tr>
                                                                                <td><?php echo e(intval($index) + 1); ?></td>
                                                                                <td><?php echo e($data->emp_id); ?></td>
                                                                                <td><?php echo e($data->emp_name); ?></td>

                                                                                <td style="width:25%">
                                                                                    <div class="d-flex flex-column">
                                                                                        <select name="attendances[]"
                                                                                            id="attendance_<?php echo e($index); ?>"
                                                                                            class="form-control select2"
                                                                                            required>
                                                                                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $ATTENDANCE_OPTIONS; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $value => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                                                                                                <option
                                                                                                    value="<?php echo e($value); ?>"
                                                                                                    <?php echo e($data->attendance_status == $value ? 'selected' : ''); ?>>
                                                                                                    <?php echo e($label); ?>

                                                                                                </option>
                                                                                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                                                                        </select>
                                                                                        <input type="hidden"
                                                                                            name="employee_ids[]"
                                                                                            value="<?php echo e($data->login_employee_id); ?>">
                                                                                        <input type="hidden"
                                                                                            name="employee_names[]"
                                                                                            value="<?php echo e($data->emp_name); ?>">
                                                                                        <input type="hidden"
                                                                                            name="meeting_id[]"
                                                                                            value="<?php echo e($data->fk_meeting_id); ?>">

                                                                                        <span class="error text-danger"
                                                                                            id="attendance_error_<?php echo e($index); ?>"></span>
                                                                                    </div>
                                                                                </td>
                                                                            </tr>
                                                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                                                    <?php else: ?>
                                                                        <tr>
                                                                            <td colspan="5" class="text-center">No
                                                                                records
                                                                                found.</td>
                                                                        </tr>
                                                                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                                                </tbody>
                                                            </table>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="submit-button" style="text-align:center;">
                                            <input type="hidden" name="action_type" id="action_type" value="1">
                                            <?php if (isset($component)) { $__componentOriginalb2263bb965631cc0b581535af1f1cd26 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalb2263bb965631cc0b581535af1f1cd26 = $attributes; } ?>
<?php $component = App\View\Components\ButtonSubmit::resolve(['class' => 'submit-buttons'] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('button-submit'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\ButtonSubmit::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['attr_sub' => '1']); ?>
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
                                            <button type="button" id="drafted" attr_drft="0" class="btn btn-info">
                                                <?php echo e(__('common.draft')); ?>

                                            </button>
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
        <script type="text/javascript">
            $(document).ready(function() {

                $("#drafted").on("click", function(e) {
                    e.preventDefault();
                    $("#action_type").val(0);
                    $(".attendence").submit();
                });

                $(".submit-buttons").on("click", function(e) {
                    e.preventDefault();

                    let isValid = true;
                    $("span.error").text('');

                    $("span.error").text('');

                    $("select[name='attendances[]']").each(function(index) {
                        let selectedValue = $(this).val();
                        if (selectedValue == 'P') {
                            isValid = false;
                            $("#attendance_error_" + index).text("Attendance is required");
                        }
                    });

                    if (isValid) {
                        $("#action_type").val(1);
                        $(".attendence").submit();
                    }
                });

            });
        </script>
    <?php $__env->stopPush(); ?>

<?php echo $__env->make('admin.layouts.layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp8.2\htdocs\NeoEHS_Laravel_Complete_Pack\resources\views\safety_meeting\attendance.blade.php ENDPATH**/ ?>