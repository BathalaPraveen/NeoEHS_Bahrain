<?php $__env->startSection('title', 'View Attendance'); ?>
<?php $__env->startSection('pageurl', admin_url('trng/training/attendenceview')); ?>

<?php $__env->startSection('style'); ?>
<style>
    .require::after {
        content: ' *';
        color: red;
    }

    label.error {
        color: red;
        font-size: 13px;
        margin-top: 5px;
        display: block;
    }
</style>

<?php $__env->stopSection(); ?>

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
                        <li class="breadcrumb-item">Training Management</li>
                        <li class="breadcrumb-item">HSE Training</li>
                        <li class="breadcrumb-item active" aria-current="page">View Attendance</li>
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
                                        <h5 class="card-title">HSE Training</h5>
                                    </div>
                                    <div class="ms-auto">

                                        <?php if (isset($component)) { $__componentOriginalac7f69088198ba705a69e62a8d0c30a0 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalac7f69088198ba705a69e62a8d0c30a0 = $attributes; } ?>
<?php $component = App\View\Components\ButtonBack::resolve(['href' => ''.e(admin_url('trng/training/list')).''] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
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
                            <form method="POST" id="attendenceView" action="<?php echo e(admin_url('trng/training/saveattendence')); ?>" enctype="multipart/form-data">

                                <div class="row">
                                    <div class="col-12">
                                        <div class="card p-3">
                                            <div class="card-header m-0"
                                                style="background:#203669;padding:10px;color:#fff;">
                                                <b>Basic Details</b>
                                            </div>

                                            <div class="card-body p-0">
                                                <table class="table table-bordered mb-0">
                                                    <tbody>
                                                        <tr>
                                                            <td width="20%"><b>Reporter</b></td>
                                                            <td width="5%">:</td>
                                                            <td width="25%"><?php echo e($username); ?></td>

                                                            <td width="20%"><b><?php echo e(__('common.des_name')); ?></b></td>
                                                            <td width="5%">:</td>
                                                            <td width="25%"><?php echo e($Designation); ?></td>
                                                        </tr>

                                                        <tr>
                                                            <td><b>Reported Date & Time</b></td>
                                                            <td>:</td>
                                                            <td><?php echo e(Displaydatetimeformat($currentDateTime)); ?></td>
                                                            <td width="20%"><b>Induction Conducted By</b></td>
                                                            <td width="5%">:</td>
                                                            <td colspan="4">
                                                                <?php echo e($hseData->tr_conducted_by ?? '-'); ?>

                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td width="20%"><b class="require"><?php echo e(__('common.company_name')); ?></b></td>
                                                            <td width="5%">:</td>
                                                            <td width="25%">
                                                                <?php echo e(getCompanyname($hseData->tr_comp_id ?? '-')); ?>

                                                            </td>

                                                            <td width="20%"><b class="require"><?php echo e(__('common.loc_name')); ?></b></td>
                                                            <td width="5%">:</td>
                                                            <td width="25%">
                                                                <?php echo e(getLocationname($hseData->tr_area_id ?? '-')); ?>

                                                            </td>
                                                        </tr>

                                                        <tr>
                                                            <td><b class="require"><?php echo e(__('common.unit_name')); ?></b></td>
                                                            <td>:</td>
                                                            <td>
                                                                <?php echo e(getUnitname($hseData->tr_unit_id ?? '-')); ?>

                                                            </td>

                                                            <td><b class="require"><?php echo e(__('common.dept_name')); ?></b></td>
                                                            <td>:</td>
                                                            <td>
                                                                <?php echo e(getDepartment($hseData->tr_dept_id ?? '-')); ?>

                                                            </td>
                                                        </tr>


                                                        <tr>
                                                            <td><b>Start Date</b></td>
                                                            <td>:</td>
                                                            <td>
                                                                <?php echo e($hseData->tr_start_date
                                                        ? Displaydateformat($hseData->tr_start_date)
                                                        : '-'); ?>

                                                            </td>

                                                            <td><b>End Date</b></td>
                                                            <td>:</td>
                                                            <td>
                                                                <?php echo e($hseData->tr_end_date
                                                        ? Displaydateformat($hseData->tr_end_date)
                                                        : '-'); ?>

                                                            </td>

                                                        </tr>

                                                        <tr>
                                                            <td><b>Start Time</b></td>
                                                            <td>:</td>
                                                            <td>
                                                                <?php echo e($hseData->tr_start_time ?? '-'); ?>

                                                            </td>
                                                            <td><b>End Time</b></td>
                                                            <td>:</td>
                                                            <td colspan="4">
                                                                <?php echo e($hseData->tr_end_time ?? '-'); ?>

                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td><b>Faculty Name</b></td>
                                                            <td>:</td>
                                                            <td colspan="4">
                                                                <?php echo e($hseData->tr_venue_desc ?? '-'); ?>

                                                            </td>
                                                        </tr>

                                                    </tbody>
                                                </table>
                                            </div>


                                        </div>
                                    </div>
                                    <div class="col-12 mt-4">
                                        <div class="card p-3">
                                            <div class="card-header m-0"
                                                style="background:#203669;padding:10px;color:#fff;">
                                                <b>Attendance Method</b>
                                            </div>
                                            <input type="hidden" name="main_id" value="<?php echo e($hseData->tr_auto_id); ?>">
                                            <div class="card-body p-0 mt-3 ms-2">
                                                <div class="form-group">
                                                    <label>
                                                        <input type="radio" name="attendance_method" value="1"
                                                            <?php echo e($attendanceMethod == 1 ? 'checked' : ''); ?>>
                                                        By System
                                                    </label>

                                                    <label class="ms-3">
                                                        <input type="radio" name="attendance_method" value="2"
                                                            <?php echo e($attendanceMethod == 2 ? 'checked' : ''); ?>>
                                                        By Manual
                                                    </label>

                                                </div>

                                            </div>
                                        </div>
                                    </div>
                                    <?php echo csrf_field(); ?>
                                    <div class="col-12 mt-4">
                                        <div class="card p-3">

                                            <div class="card-header m-0 text-white"
                                                style="background:#000;padding:12px 15px;border-radius:4px;">
                                                <b>ATTENDANCE DETAILS</b>
                                            </div>

                                            <div class="card-body pt-3">

                                                <div id="by_system_section">
                                                    <div class="card mb-4" style="border:0;">
                                                        <div class="card-header text-white"
                                                            style="background:#000;padding:12px 15px;border-radius:4px;">
                                                            <b>EMPLOYEE DETAILS</b>
                                                        </div>

                                                        <div class="card-body">
                                                            <div style="border:1px solid #000;padding:15px;">
                                                                <table class="table table-bordered mb-0">
                                                                    <thead>
                                                                        <tr>
                                                                            <th><b>S.No</b></th>
                                                                            <th><b>Employee</b></th>
                                                                            <th><b>Designation</b></th>
                                                                            <th><b>Attendance (Present / Absent)</b></th>
                                                                        </tr>
                                                                    </thead>
                                                                    <tbody>
                                                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $empType1; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $emp): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                                                                        <?php $row = $key + 1; ?>
                                                                        <tr>
                                                                            <td>
                                                                                <?php echo e($row); ?>

                                                                                <input type="hidden" name="nom1[<?php echo e($row); ?>][fk_tr_emp_id]" value="<?php echo e($emp->fk_tr_emp_id); ?>">
                                                                                <input type="hidden" name="nom1[<?php echo e($row); ?>][employee_type]" value="1">
                                                                            </td>
                                                                            <td><?php echo e($emp->emp_name ?? '-'); ?></td>
                                                                            <td><?php echo e($emp->design_name ?? '-'); ?></td>
                                                                            <td>
                                                                                <select name="nom1[<?php echo e($row); ?>][attendance]" class="form-select select2" required>
                                                                                    <option value="1" <?php echo e($emp->tr_attendence_status == 1 ? 'selected' : ''); ?>>Present</option>
                                                                                    <option value="0" <?php echo e($emp->tr_attendence_status == 0 ? 'selected' : ''); ?>>Absent</option>
                                                                                </select>
                                                                                <span class="error"></span>
                                                                            </td>
                                                                        </tr>
                                                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                                                        <tr>
                                                                            <td colspan="4" class="text-center">No Employees Found</td>
                                                                        </tr>
                                                                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                                                    </tbody>
                                                                </table>
                                                            </div>
                                                        </div>
                                                    </div>


                                                    <div class="card" style="border:0;">
                                                        <div class="card-header text-white"
                                                            style="background:#000;padding:12px 15px;border-radius:4px;">
                                                            <b>OTHER EMPLOYEE DETAILS</b>
                                                        </div>

                                                        <div class="card-body">
                                                            <div style="border:1px solid #000;padding:15px;">
                                                                <table class="table table-bordered mb-0">
                                                                    <thead>
                                                                        <tr>
                                                                            <th><b>S.No</b></th>
                                                                            <th><b>Employee Name</b></th>
                                                                            <th><b>Phone Number</b></th>
                                                                            <th><b>Remarks</b></th>
                                                                            <th><b>Attendance (Present / Absent)</b></th>
                                                                        </tr>
                                                                    </thead>
                                                                    <tbody>
                                                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $empType2; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $emp): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                                                                        <?php $row = $key + 1; ?>
                                                                        <tr>
                                                                            <td>
                                                                                <?php echo e($row); ?>

                                                                                <input type="hidden" name="nom2[<?php echo e($row); ?>][tr_ev_auto_id]" value="<?php echo e($emp->tr_ev_auto_id ?? ''); ?>">
                                                                                <input type="hidden" name="nom2[<?php echo e($row); ?>][employee_type]" value="2">
                                                                            </td>
                                                                            <td><?php echo e($emp->other_employee_name ?? '-'); ?></td>
                                                                            <td><?php echo e($emp->other_phone_number ?? '-'); ?></td>
                                                                            <td><?php echo e($emp->other_remarks ?? '-'); ?></td>
                                                                            <td>
                                                                                <select name="nom2[<?php echo e($row); ?>][attendance]" class="form-select select2" required>
                                                                                    <option value="1" <?php echo e($emp->tr_attendence_status == 1 ? 'selected' : ''); ?>>Present</option>
                                                                                    <option value="0" <?php echo e($emp->tr_attendence_status == 0 ? 'selected' : ''); ?>>Absent</option>
                                                                                </select>
                                                                                <span class="error"></span>
                                                                            </td>
                                                                        </tr>
                                                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                                                        <tr>
                                                                            <td colspan="5" class="text-center">No Other Employees Found</td>
                                                                        </tr>
                                                                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                                                    </tbody>
                                                                </table>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>

                                                <div id="by_manual_section" style="display:none" class="mt-3 ms-2">
                                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($hseData->tr_file_path): ?>
                                                    <a href="<?php echo e(asset('storage/' . $hseData->tr_file_path)); ?>" target="_blank">
                                                        View Attendance Report
                                                    </a>
                                                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                                    <div class="form-group">
                                                        <div class="fileinput fileinput-new" data-provides="fileinput">
                                                            <div class="fileinput-preview img-thumbnail"
                                                                style="width: 200px; height: 150px;">
                                                                <img src="<?php echo e(asset('assets/images/photo.png')); ?>">
                                                            </div>

                                                            <div class="mt-1">
                                                                <span class="btn-file">
                                                                    <span class="btn btn-sm btn-primary fileinput-new">
                                                                        Upload Attendance Report
                                                                    </span>
                                                                    <span class="btn btn-sm btn-warning fileinput-exists">
                                                                        Change
                                                                    </span>
                                                                    <input type="file"
                                                                        name="attendance_file"
                                                                        accept="image/png,image/jpeg,image/jpg">
                                                                </span>
                                                            </div>
                                                        </div>
                                                    </div>


                                                </div>


                                            </div>


                                        </div>
                                    </div>





                                    <div class="btn-submit-section d-flex justify-content-end mt-3 pe-3">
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
<!--end row-->
</div>
</div>

<?php $__env->stopSection(); ?>

<?php $__env->startPush('script'); ?>
<script type="text/javascript">
    $(document).ready(function() {

        function toggleAttendanceMethod() {
            let method = $('input[name="attendance_method"]:checked').val();

            if (method == '1') {
                $('#by_system_section').show();
                $('#by_manual_section').hide();
            } else {
                $('#by_system_section').hide();
                $('#by_manual_section').show();
            }
        }


        $('input[name="attendance_method"]').on('change', toggleAttendanceMethod);

        toggleAttendanceMethod();
        $("#attendenceView").validate({
            ignore: [],
            rules: {
                attendance_file: {
                    required: function() {
                        return $('input[name="attendance_method"]:checked').val() == '2';
                    }
                }
            },
            messages: {
                attendance_file: {
                    required: "Attendance Report is Required"
                }
            },
            errorPlacement: function(error, element) {
                error.insertAfter(element.closest('.form-group'));
            },
            submitHandler: function(form) {
                form.submit();
            }
        });

    });
</script>


<?php $__env->stopPush(); ?>
<?php echo $__env->make('admin.layouts.layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp8.2\htdocs\NeoEHS_Laravel_Complete_Pack\resources\views\trng\training\attenceview.blade.php ENDPATH**/ ?>