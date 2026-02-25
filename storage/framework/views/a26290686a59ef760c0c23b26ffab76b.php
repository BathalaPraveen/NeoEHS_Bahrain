<?php $__env->startSection('title', 'Employee Add'); ?>
<?php $__env->startSection('pageurl', admin_url('employee/list')); ?>

<?php $__env->startSection('content'); ?>
<?php $__env->startPush('style'); ?>
<style>
    .require::after {
        content: ' *';
        color: red;
    }

    .mb-3 {
        margin-bottom: 1.5rem !important;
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

                        <li class="breadcrumb-item" aria-current="page">Employee Management</li>
                        <li class="breadcrumb-item" aria-current="page">Employee</li>
                        <li class="breadcrumb-item active" aria-current="page">Employee Add</li>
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
                                        <h5 class="card-title">Employee Add</h5>
                                    </div>
                                    <div class="ms-auto">

                                        <?php if (isset($component)) { $__componentOriginalac7f69088198ba705a69e62a8d0c30a0 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalac7f69088198ba705a69e62a8d0c30a0 = $attributes; } ?>
<?php $component = App\View\Components\ButtonBack::resolve(['href' => ''.e(admin_url('employee/list')).''] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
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
                            <form id="employeeadd" novalidate method="POST"
                                action="<?php echo e(admin_url('employee/add/submit')); ?>">
                                <?php echo csrf_field(); ?>
                                <div class="row">
                                    <div>
                                        <div class="row g-3 border rounded m-2 p-2 pb-4">
                                            <label for="" class="fw-bold p-2"
                                                style="background-color:#262b66; color:white;"
                                                id="card-header-box">Personal
                                                Details</label>
                                            <div class="col-md-4">
                                                <div class="form-group form-input">
                                                    <label class="form-label require"><?php echo e(__('common.emp_id')); ?></label>
                                                    <input type="text" name="emp_id" id="emp_id"
                                                        class="form-control" placeholder="Employee ID">
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-group form-input">
                                                    <label class="form-label require"><?php echo e(__('common.emp_name')); ?></label>
                                                    <input type="text" name="emp_name" id='emp_name'
                                                        class="form-control" placeholder="Employee Name">
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-group form-input">
                                                    <label class="form-label require">Employee Type</label>
                                                    <select name="employee_type" id="employee_type"
                                                        class=" form-control select2" style="width: 100%">
                                                        <option value="">Employee Type</option>
                                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $employeetype; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $employee): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                                                        <option value="<?php echo e(encryptId($employee->id)); ?>">
                                                            <?php echo e($employee->employee_type); ?>

                                                        </option>
                                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-md-4 mb-2">
                                                <div class="form-group form-input">
                                                    <label class="form-label require">Gender</label>
                                                    <select name="gender" id="gender"
                                                        class="form-control select2" style="width: 100%;">
                                                        <option value="">Select Gender</option>
                                                        <option value="Male">Male</option>
                                                        <option value="Female">Female</option>
                                                        <option value="Other">Other </option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-group form-input">
                                                    <label class="form-label require"><?php echo e(__('common.email')); ?></label>
                                                    <input type="text" id='email' name="email" class="form-control"
                                                        placeholder="<?php echo e(__('common.email')); ?>">
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-group form-input">
                                                    <label class="form-label require"><?php echo e(__('common.dob')); ?></label>
                                                    <input type="date" id='dob' name="dob" class="form-control">
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-group form-input">
                                                    <label
                                                        class="form-label require"><?php echo e(__('administration.joining_date')); ?></label>
                                                    <input type="date" id='joining_date' name="joining_date"
                                                        class="form-control">
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-group form-input">
                                                    <label class="form-label require">Past Experience</label>
                                                    <input type="text" id="experience" name="experience"
                                                        class="form-control" placeholder="Enter Past Experience">
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-group form-input">
                                                    <label
                                                        class="form-label require"><?php echo e(__('common.ph_num')); ?></label>
                                                    <input type="text" id='phone_number' name="phone_number"
                                                        class="form-control" placeholder="Enter Phone Number">
                                                </div>
                                            </div>
                                            <div class="col-md-4 mb-2">
                                                <div class="form-group form-input">
                                                    <label class="form-label require">Nationality</label>
                                                    <select name="nationality" id="nationality"
                                                        class="form-control select2" style="width: 100%;">
                                                        <option value="">Select Nationality</option>
                                                        <option value="Indian">Indian</option>
                                                        <option value="Other">Other </option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-group form-input">
                                                    <label class="form-label require"><?php echo e(__('common.user_role')); ?></label>
                                                    <select name="role" id="role"
                                                        class=" form-control select2" style="width: 100%">
                                                        <option value=""><?php echo e(__('common.select_role')); ?></option>
                                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $roleList; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $role): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                                                        <option value="<?php echo e(encryptId($role->id)); ?>">
                                                            <?php echo e($role->role_name); ?>

                                                        </option>
                                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-group form-input">
                                                    <label class="form-label require"><?php echo e(__('common.des_name')); ?></label>
                                                    <select name="designation" id="designation"
                                                        class=" form-control select2" style="width: 100%">
                                                        <option value=""><?php echo e(__('common.select_des')); ?></option>
                                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $designationList; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $Designation): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                                                        <option value="<?php echo e(encryptId($Designation->id)); ?>">
                                                            <?php echo e($Designation->designation_name); ?>

                                                        </option>
                                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                                    </select>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div>
                                        <div class="row g-3 border rounded m-2 my-1 p-2 pb-4">
                                            <label for="" class="fw-bold p-2"
                                                style="background-color:#262b66; color:white;"
                                                id="card-header-box">Location
                                                Details</label>
                                            <div class="col-md-4">
                                                <div class="form-group form-input">
                                                    <label class="form-label require"><?php echo e(__('common.company_name')); ?></label>
                                                    <select name="company_id" id="company_id"
                                                        class=" form-control select2" style="width: 100%">
                                                        <option value=""><?php echo e(__('common.select_comp')); ?></option>
                                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $companyList; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $company): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                                                        <option value="<?php echo e(encryptId($company->id)); ?>">
                                                            <?php echo e($company->company_name); ?>

                                                        </option>
                                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-group form-input">
                                                    <label class="form-label require"><?php echo e(__('common.loc_name')); ?></label>
                                                    <select name="location_id" id="location_id"
                                                        class=" form-control select2" style="width: 100%">
                                                        <option value=""><?php echo e(__('common.select_loc')); ?></option>

                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-group form-input">
                                                    <label class="form-label require"><?php echo e(__('common.unit_name')); ?></label>
                                                    <select name="unit_id" id="unit_id"
                                                        class=" form-control select2" style="width: 100%">
                                                        <option value=""><?php echo e(__('common.select_unit')); ?></option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-group form-input">
                                                    <label class="form-label require"><?php echo e(__('common.dept_name')); ?></label>
                                                    <select name="department_name" id="department_name"
                                                        class=" form-control select2" style="width: 100%">
                                                        <option value=""><?php echo e(__('common.select_dept')); ?></option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-group form-input">
                                                    <label class="form-label require"><?php echo e(__('common.proj_name')); ?></label>
                                                    <select name="project_id" id="project_id"
                                                        class=" form-control select2" style="width: 100%">
                                                        <option value=""><?php echo e(__('common.select_proj')); ?></option>
                                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $projectList; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $project): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                                                        <option value="<?php echo e(encryptId($project->id)); ?>">
                                                            <?php echo e($project->project_name); ?>

                                                        </option>
                                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                                    </select>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="row card-bottom d-flex">
                                    <div class="col-12 mt-2 mb-3 text-end">
                                        <hr>
                                        <?php if (isset($component)) { $__componentOriginalb720666b224a65d75384b6acce3e14b7 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalb720666b224a65d75384b6acce3e14b7 = $attributes; } ?>
<?php $component = App\View\Components\ButtonReset::resolve(['class' => ''] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('button-reset'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\ButtonReset::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>
 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalb720666b224a65d75384b6acce3e14b7)): ?>
<?php $attributes = $__attributesOriginalb720666b224a65d75384b6acce3e14b7; ?>
<?php unset($__attributesOriginalb720666b224a65d75384b6acce3e14b7); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalb720666b224a65d75384b6acce3e14b7)): ?>
<?php $component = $__componentOriginalb720666b224a65d75384b6acce3e14b7; ?>
<?php unset($__componentOriginalb720666b224a65d75384b6acce3e14b7); ?>
<?php endif; ?>
                                        <?php if (isset($component)) { $__componentOriginalb2263bb965631cc0b581535af1f1cd26 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalb2263bb965631cc0b581535af1f1cd26 = $attributes; } ?>
<?php $component = App\View\Components\ButtonSubmit::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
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
                                </div>
                        </div>
                    </div>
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
<script type="text/javascript" nonce="projectcab">
    $.validator.addMethod(
        "pattern",
        function(value, element, param) {
            if (this.optional(element)) {
                return true;
            }
            if (typeof param === 'string') {
                param = new RegExp(param);
            }
            return param.test(value);
        },
        "Invalid format"
    );

    $(document).ready(function() {
        $('#resetform').on('click', function(e) {
            e.preventDefault();
            location.reload();
        });
    });


    $(document).on('change', '#company_id', function() {
        var companyId = $(this).val();
        if (companyId) {
            $.ajax({
                url: "<?php echo e(admin_url('location/ajax-list')); ?>/" + companyId + "/0",
                type: 'GET',
                dataType: 'json',
                success: function(data) {
                    $('#location_id').empty().append('<option value="">Select Location</option>');
                    $.each(data, function(key, value) {
                        $('#location_id').append('<option value="' + value.id + '">' + value
                            .name + '</option>');
                    });
                    $('#location_id').trigger('change.');
                },
                error: function(xhr) {
                    alert('Error fetching locations. Please try again.');
                }
            });
        } else {
            $('#location_id').empty().append('<option value="">Select Location</option>');
            $('#location_id').trigger('change.');
        }
    });
    $(document).on('change', '#location_id', function() {
        var locationId = $(this).val();
        if (locationId) {
            $.ajax({
                url: "<?php echo e(admin_url('unit/ajax-list')); ?>/" + locationId + "/0",
                type: 'GET',
                dataType: 'json',
                success: function(data) {
                    $('#unit_id').empty().append('<option value="">Select Unit</option>');
                    $.each(data, function(key, value) {
                        $('#unit_id').append('<option value="' + value.id + '">' + value
                            .name + '</option>');
                    });
                    $('#unit_id').trigger('change.');
                },
                error: function(xhr) {
                    alert('Error fetching unit. Please try again.');
                }
            });
        } else {
            $('#unit_id').empty().append('<option value="">Select Unit</option>');
            $('#unit_id').trigger('change.');
        }
    });
    $(document).on('change', '#unit_id', function() {
        var departmentId = $(this).val();
        if (departmentId) {
            $.ajax({
                url: "<?php echo e(admin_url('department/ajax-list')); ?>/" + departmentId + "/0",
                type: 'GET',
                dataType: 'json',
                success: function(data) {
                    $('#department_name').empty().append('<option value="">Select Department</option>');
                    $.each(data, function(key, value) {
                        $('#department_name').append('<option value="' + value.id + '">' + value
                            .name + '</option>');
                    });
                    $('#department_name').trigger('change.');
                },
                error: function(xhr) {
                    alert('Error fetching Department. Please try again.');
                }
            });
        } else {
            $('#department_name').empty().append('<option value="">Select Department</option>');
            $('#department_name').trigger('change.');
        }
    });
    $('#email, #emp_id').on('keyup change', function() {
        $(this).removeData('previousValue');
    });

    $(function() {
        var today = new Date().toISOString().split('T')[0];
        $('#joining_date').attr('min', today);
        var today = new Date();
        var minAgeDate = new Date(today.setFullYear(today.getFullYear() - 18)).toISOString().split('T')[0];
        $('#dob').attr('max', minAgeDate);
        $('#employeeadd').validate({
            rules: {
                emp_id: {
                    required: true,
                    minlength: 3,
                    maxlength: 100,
                    pattern: /^[0-9][a-zA-Z0-9\s\-_'\"()]*$/,
                    remote: {
                        url: "<?php echo e(admin_url('employee/unique')); ?>",
                        type: 'post',
                        data: {
                            emp_id: function() {
                                return $('#emp_id').val();
                            },
                            _token: '<?php echo e(csrf_token()); ?>'

                        }
                    }

                },
                employee_type: {
                    required: true,
                },
                emp_name: {
                    required: true,
                    minlength: 3,
                    maxlength: 100,
                    pattern: /^[a-zA-Z0-9]{3}[a-zA-Z0-9\s\-_'"()]*$/,
                },
                email: {
                    required: true,
                    email: true,
                    remote: {
                        url: "<?php echo e(admin_url('employee/unique')); ?>",
                        type: 'post',
                        data: {
                            email: function() {
                                return $('#email').val();
                            },
                            _token: '<?php echo e(csrf_token()); ?>'
                        }

                    }
                },
                dob: {
                    required: true,
                },
                joining_date: {
                    required: true,
                },
                experience: {
                    required: true,
                    pattern: /^[0-9][a-zA-Z0-9\s\-_'"()]*$/,
                },
                phone_number: {
                    required: true,
                    pattern: /^[0-9]{10}$/,
                },
                gender: {
                    required: true,
                },
                nationality: {
                    required: true,
                },
                role: {
                    required: true,
                },
                designation: {
                    required: true,
                },
                company_id: {
                    required: true,
                },
                project_id: {
                    required: true,
                },
                location_id: {
                    required: true,
                },
                unit_id: {
                    required: true,
                },
                department_name: {
                    required: true,
                },
            },
            messages: {
                emp_id: {
                    required: "<?php echo e(__('Employee Id is Required')); ?>",
                    minlength: "<?php echo e(__('common.validate_min_length')); ?>",
                    maxlength: "Maximum Characters should not exceed 100",
                    pattern: "Not alphanumeric characters.",
                    remote: "<?php echo e(__('Employee Id should be unique')); ?>"
                },
                employee_type: {
                    required: "<?php echo e(__('Employee Type is Required')); ?>",
                },
                emp_name: {
                    required: "<?php echo e(__('Employee Name is Required')); ?>",
                    minlength: "<?php echo e(__('common.validate_min_length')); ?>",
                    maxlength: "Maximum Characters should not exceed 100",
                    pattern: "The first three characters must be alphanumeric.",
                },
                email: {
                    required: "<?php echo e(__('Email is Required')); ?>",
                    email: "Please enter a valid email address.",
                    minlength: "<?php echo e(__('common.validate_min_length')); ?>",
                    remote: "<?php echo e(__('Email should be unique')); ?>"
                },
                gender: {
                    required: "<?php echo e(__('Select Gender')); ?>",
                },
                dob: {
                    required: "<?php echo e(__('Date Of Birth is Required')); ?>",
                },
                joining_date: {
                    required: "<?php echo e(__('Date Of Joining is Required')); ?>",
                },
                experience: {
                    required: "<?php echo e(__('Experience is Required')); ?>",
                    pattern: "Experience must a number",
                },
                phone_number: {
                    required: "<?php echo e(__('Phone Number is Required')); ?>",
                    pattern: "<?php echo e(__('Phone Number must be exactly 10 digits')); ?>",
                },
                nationality: {
                    required: "<?php echo e(__('Select Nationality')); ?>",
                },
                role: {
                    required: "<?php echo e(__('Select Role')); ?>",
                },
                designation: {
                    required: "<?php echo e(__('Select Designation')); ?>",
                },
                company_id: {
                    required: "<?php echo e(__('Select Company')); ?>",
                },
                project_id: {
                    required: "<?php echo e(__('Select Project')); ?>",
                },
                location_id: {
                    required: "<?php echo e(__('Select Location')); ?>",
                },
                unit_id: {
                    required: "<?php echo e(__('Select Unit')); ?>",
                },
                department_name: {
                    required: "<?php echo e(__('Select Department')); ?>",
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
            invalidHandler: function(event, validator) {
                var errors = validator.numberOfInvalids();
                validator.errorList.forEach(function(error) {});
            }
        });
    });
</script>
<?php $__env->stopPush(); ?>
<?php echo $__env->make('admin.layouts.layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp8.2\htdocs\NeoEHS_Laravel_Complete_Pack\resources\views\admin\employee\add.blade.php ENDPATH**/ ?>