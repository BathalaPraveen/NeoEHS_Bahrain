<?php $__env->startSection('title', ' Edit Employee'); ?>
<?php $__env->startSection('pageurl', url('employee/list')); ?>
<?php $__env->startSection('content'); ?>
<!-- Start::app-content -->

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
                        <li class="breadcrumb-item" aria-current="page">Employee </li>
                        <li class="breadcrumb-item active" aria-current="page">Employee Edit</li>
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
                                        <h5 class="card-title">Employee Edit</h5>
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
                            <form method="POST" id="employeeedit" action="<?php echo e(admin_url('employee/edit/submit')); ?>">
                                <?php echo csrf_field(); ?>
                                <input type="hidden" name="id" id="id"
                                    value="<?php echo e(encryptId($employee->user_id)); ?>">

                                    <div>
                                        <div class="row g-3 border rounded m-3 p-2 pb-4">
                                            <label for="" class="fw-bold p-2" style="background-color:#262b66; color:white;" id="card-header-box">Personal
                                                Details</label>
                                            <div class="col-md-4 mb-2">
                                                <div class="form-group form-input">
                                                    <label class="form-label require"><?php echo e(__('common.emp_id')); ?></label>
                                                    <input type="text" name="emp_id" class="form-control"
                                                        placeholder="Employee ID" value="<?php echo e($employee->emp_id); ?>" readonly>
                                                </div>
                                            </div>
                                            <div class="col-md-4 mb-2">
                                                <div class="form-group form-input">
                                                    <label class="form-label require"><?php echo e(__('common.emp_name')); ?></label>
                                                    <input type="text" name="emp_name" class="form-control"
                                                        placeholder="Employee Name" value="<?php echo e($employee->emp_name); ?>">
                                                </div>
                                            </div>
                                            <div class="col-md-4 mb-2">
                                                <div class="form-group form-input">
                                                    <label class="form-label require">Gender</label>
                                                    <select name="gender" id="gender" class="form-control select2"
                                                        style="width: 100%;">
                                                        <option value="">Select Gender</option>
                                                        <option value="Male"
                                                            <?php echo e($employee->gender === 'Male' ? 'selected' : ''); ?>>Male
                                                        </option>
                                                        <option value="Female"
                                                            <?php echo e($employee->gender === 'Female' ? 'selected' : ''); ?>>Female
                                                        </option>
                                                        <option value="Other"
                                                            <?php echo e($employee->gender === 'Other' ? 'selected' : ''); ?>>Other
                                                        </option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-group form-input">
                                                    <label class="form-label require">Employee Type</label>
                                                    <select name="employee_type" id="employee_type"
                                                        class=" form-control select2" style="width: 100%">
                                                        <option value="">Employee Type</option>
                                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $employeetype; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $emptype): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                                                        <option value="<?php echo e(encryptId($emptype->id)); ?>"
                                                            <?php if($employee->employee_type == $emptype->id): ?> selected <?php endif; ?>>
                                                            <?php echo e($emptype->employee_type); ?>

                                                        </option>
                                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-md-4 mb-2">
                                                <div class="form-group form-input">
                                                    <label class="form-label require"><?php echo e(__('common.email')); ?></label>
                                                    <input type="email" name="email" id="email" class="form-control"
                                                        placeholder="<?php echo e(__('common.email')); ?>" value="<?php echo e($employee->email); ?>">
                                                </div>
                                            </div>
                                            <div class="col-md-4 mb-2">
                                                <div class="form-group form-input">
                                                    <label class="form-label require"><?php echo e(__('common.dob')); ?></label>
                                                    <input type="date" name="dob"
                                                        id="dob" class="form-control"
                                                        value="<?php echo e(DBdateformat( $employee->dob)); ?>">
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-group form-input">
                                                    <label class="form-label require"><?php echo e(__('administration.joining_date')); ?></label>
                                                    <input type="date" id='joining_date' name="joining_date"
                                                        class="form-control" value="<?php echo e(DBdateformat($employee->joining_date)); ?>">
                                                </div>
                                            </div>
                                            <div class="col-md-4 mb-2">
                                                <div class="form-group form-input">
                                                    <label class="form-label require">Past Experience</label>
                                                    <input type="text" name="experience"
                                                        id="experience" class="form-control"
                                                        value="<?php echo e(($employee->experience)); ?>">
                                                </div>
                                            </div>
                                            <div class="col-md-4 mb-2">
                                                <div class="form-group form-input">
                                                    <label class="form-label require"><?php echo e(__('common.ph_num')); ?></label>
                                                    <input type="text" name="phone_number"
                                                        id="phone_number" class="form-control"
                                                        value="<?php echo e(($employee->mobile_no)); ?>">
                                                </div>
                                            </div>
                                            <div class="col-md-4 mb-2">
                                                <div class="form-group form-input">
                                                    <label class="form-label require">Nationality</label>
                                                    <select name="nationality" id="nationality" class="form-control select2"
                                                        style="width: 100%;">
                                                        <option value="">Select Nationality</option>
                                                        <option value="Indian"
                                                            <?php echo e($employee->nationality === 'Indian' ? 'selected' : ''); ?>>Indian
                                                        </option>
                                                        <option value="Other"
                                                            <?php echo e($employee->nationality === 'Other' ? 'selected' : ''); ?>>Other
                                                        </option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-md-4 mb-2">
                                                <div class="form-group form-input">
                                                    <label class="form-label require"><?php echo e(__('common.user_role')); ?></label>
                                                    <select name="role" id="role"
                                                        class="form-control select2" style="width: 100%">
                                                        <option value=""><?php echo e(__('common.select_role')); ?></option>
                                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $userrole; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $list): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                                                        <option value="<?php echo e(encryptId($list->id)); ?>"
                                                            <?php if($employee->user_role == $list->id): ?> selected <?php endif; ?>>
                                                            <?php echo e($list->role_name); ?>

                                                        </option>
                                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-md-4 mb-2">
                                                <div class="form-group form-input">
                                                    <label class="form-label require"><?php echo e(__('common.des_name')); ?></label>
                                                    <select name="designation" id="designation"
                                                        class="form-control select2" style="width: 100%">
                                                        <option value=""><?php echo e(__('common.select_des')); ?></option>
                                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $designation; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $desiglist): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                                                        <option value="<?php echo e(encryptId($desiglist->id)); ?>"
                                                            <?php if($employee->designation == $desiglist->id): ?> selected <?php endif; ?>>
                                                            <?php echo e($desiglist->designation_name); ?>

                                                        </option>
                                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                                    </select>
                                                </div>
                                            </div>
                                        </div>
                                        <div>
                                            <div class="row g-3 border rounded mx-3 my-1 p-2 pb-4">
                                                <label for="" class="fw-bold p-2" style="background-color:#262b66; color:white;" id="card-header-box">Location
                                                    Details</label>
                                                <div class="col-md-4 mb-2">
                                                    <div class="form-group form-input">
                                                        <label class="form-label require"><?php echo e(__('common.company_name')); ?></label>
                                                        <select name="company" id="company_id"
                                                            class="form-control select2" style="width: 100%">
                                                            <option value=""><?php echo e(__('common.select_comp')); ?></option>
                                                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $companyList; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $list): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                                                            <option value="<?php echo e(encryptId($list->id)); ?>"
                                                                <?php if($employee->company == $list->id): ?> selected <?php endif; ?>>
                                                                <?php echo e($list->company_name); ?>

                                                            </option>
                                                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-md-4 mb-2">
                                                    <div class="form-group form-input">
                                                        <label class="form-label require"><?php echo e(__('common.loc_name')); ?></label>
                                                        <select name="location" id="location_id"
                                                            class=" form-control select2" style="width: 100%">
                                                            <option value=""><?php echo e(__('common.select_loc')); ?></option>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-md-4 mb-2">
                                                    <div class="form-group form-input">
                                                        <label class="form-label require"><?php echo e(__('common.unit_name')); ?></label>
                                                        <select name="unit" id="unit_id"
                                                            class=" form-control select2" style="width: 100%">
                                                            <option value=""><?php echo e(__('common.select_unit')); ?></option>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-md-4 mb-2">
                                                    <div class="form-group form-input">
                                                        <label class="form-label require"><?php echo e(__('common.dept_name')); ?></label>
                                                        <select name="department" id="department_id"
                                                            class=" form-control select2" style="width: 100%">
                                                            <option value=""><?php echo e(__('common.select_dept')); ?></option>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-md-4 mb-2">
                                                    <div class="form-group form-input">
                                                        <label class="form-label require"><?php echo e(__('common.proj_name')); ?></label>
                                                        <select name="project" id="project_id"
                                                            class="form-control select2" style="width: 100%">
                                                            <option value=""><?php echo e(__('common.select_proj')); ?></option>
                                                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $projectList; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $list): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                                                            <option value="<?php echo e(encryptId($list->id)); ?>"
                                                                <?php if($employee->project == $list->id): ?> selected <?php endif; ?>>
                                                                <?php echo e($list->project_name); ?>

                                                            </option>
                                                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                                        </select>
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
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- End::app-content -->
<?php $__env->stopSection(); ?>
<?php $__env->startPush('script'); ?>
<script type="text/javascript" nonce="projectcab">
    $('#user_role').select2({
        placeholder: "Select Role",
        allowClear: true,
        closeOnSelect: true,
    });
    $(document).ready(function() {
        $('#resetform').on('click', function(e) {
            e.preventDefault();
            location.reload();
        });
    });
    $(document).ready(function() {
        var initialCompanyId = $('#company_id').val();
        var preselectedLocationId = "<?php echo e(encryptId($employee->location) ?? '0'); ?>";
        var preselectedUnitId = "<?php echo e(encryptId($employee->unit) ?? '0'); ?>";
        var preselectedDepartmentId = "<?php echo e(encryptId($employee->department) ?? '0'); ?>";
        if (initialCompanyId) {
            fetchLocations(initialCompanyId, preselectedLocationId, function() {
                var location_id = preselectedLocationId;
                fetchUnits(location_id, preselectedUnitId, function() {
                    var unit_id = preselectedUnitId;
                    fetchDepartments(unit_id, preselectedDepartmentId);
                });
            });
        }
        $('#company_id').on('change', function() {
            var company_id = $(this).val();
            fetchLocations(company_id, preselectedLocationId, function() {
                $('#location_id').trigger('change');
            });
        });
        $('#location_id').on('change', function() {
            var location_id = $(this).val();
            fetchUnits(location_id, preselectedUnitId, function() {
                $('#unit_id').trigger('change');
            });
        });
        $('#unit_id').on('change', function() {
            var unit_id = $(this).val();
            fetchDepartments(unit_id, preselectedDepartmentId, function() {
                $('#department_id').trigger('change');
            });
        });

        function fetchLocations(company_id, preselectedLocationId, callback) {
            if (company_id) {
                $.ajax({
                    url: "<?php echo e(admin_url('location/ajax-list/')); ?>" + company_id + '/' +
                        preselectedLocationId,
                    type: 'GET',
                    dataType: 'json',
                    success: function(data) {
                        $('#location_id').empty().append(
                            '<option value="">Select Location</option>');
                        $.each(data, function(key, value) {
                            var selected = (value.id == preselectedLocationId) ?
                                'selected' : '';
                            $('#location_id').append('<option value="' + value.id + '" ' +
                                selected + '>' + value.name + '</option>');
                        });
                        if (callback) callback();
                    }
                });
            } else {
                $('#location_id').empty().append('<option value="">Select Location</option>');
            }
        }

        function fetchUnits(location_id, preselectedUnitId, callback) {
            if (location_id) {
                $.ajax({
                    url: "<?php echo e(admin_url('unit/ajax-list/')); ?>" + location_id + '/' + preselectedUnitId,
                    type: 'GET',
                    dataType: 'json',
                    success: function(data) {
                        $('#unit_id').empty().append('<option value="">Select Unit</option>');
                        $.each(data, function(key, value) {
                            var selected = (value.id == preselectedUnitId) ? 'selected' :
                                '';
                            $('#unit_id').append('<option value="' + value.id + '" ' +
                                selected + '>' + value.name + '</option>');
                        });
                        if (callback) callback();
                    }
                });
            } else {
                $('#unit_id').empty().append('<option value="">Select Unit</option>');
            }
        }

        function fetchDepartments(unit_id, preselectedDepartmentId, callback) {
            if (unit_id) {
                $.ajax({
                    url: "<?php echo e(admin_url('department/ajax-list/')); ?>" + unit_id + '/' +
                        preselectedDepartmentId,
                    type: 'GET',
                    dataType: 'json',
                    success: function(data) {
                        $('#department_id').empty().append(
                            '<option value="">Select Department</option>');
                        $.each(data, function(key, value) {
                            var selected = (value.id == preselectedDepartmentId) ?
                                'selected' : '';
                            $('#department_id').append('<option value="' + value.id + '" ' +
                                selected + '>' + value.name + '</option>');
                        });
                        if (callback) callback();
                    }
                });
            } else {
                $('#department_id').empty().append('<option value="">Select Department</option>');
            }
        }
    });
    $.validator.addMethod(
        "pattern",
        function(value, element, regex) {
            if (this.optional(element)) {
                return true;
            }
            return regex.test(value);
        },
        "Invalid format"
    );

    jQuery.validator.addMethod("strictEmail", function(value, element) {
        return this.optional(element) || /^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/.test(value);
    }, "Please enter a valid email address");
    $(function() {
        var today = new Date().toISOString().split('T')[0];
        $('#joining_date').attr('min', today);
        var today = new Date();
        var minAgeDate = new Date(today.setFullYear(today.getFullYear() - 18)).toISOString().split('T')[0];
        $('#dob').attr('max', minAgeDate);
        $('#employeeedit').validate({
            rules: {
                emp_name: {
                    required: true,
                    minlength: 3,
                    maxlength: 100,
                    pattern: /^[a-zA-Z0-9]{3}[a-zA-Z0-9\s\-_'"()]*$/,
                },
                email: {
                    required: true,
                    strictEmail: true,
                    remote: {
                        url: "<?php echo e(admin_url('employee/unique')); ?>",
                        type: 'post',
                        data: {
                            email: function() {
                                return $('#email').val();
                            },
                            id: function() {
                                return $('#id').val();
                            },

                            _token: "<?php echo e(csrf_token()); ?>"

                        }
                    }
                },
                gender: {
                    required: true,
                },
                employee_type: {
                    required: true,
                },
                joining_date: {
                    required: true,
                },
                dob: {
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
                nationality: {
                    required: true,
                },
                role: {
                    required: true,
                },
                designation: {
                    required: true,
                },
                company: {
                    required: true,
                },
                location: {
                    required: true,
                },
                unit: {
                    required: true,
                },
                department: {
                    required: true,
                },
                project: {
                    required: true,
                },

            },
            messages: {
                emp_name: {
                    required: "<?php echo e(__('Employee Name is Required')); ?>",
                    minlength: "<?php echo e(__('common.validate_min_length')); ?>",
                    maxlength: "Maximum Characters should not exceed 100",
                    pattern: "The first three characters must be alphanumeric.",
                },
                email: {
                    required: "<?php echo e(__('Employee Email is Required')); ?>",
                    strictEmail: "Please enter a valid email address",
                    remote: "<?php echo e(__('Email should be unique')); ?>"
                },
                employee_type: {
                    required: "<?php echo e(__('Employee Type is Required')); ?>",
                },
                gender: {
                    required: "<?php echo e(__('Gender is Required')); ?>",
                },
                joining_date: {
                    required: "<?php echo e(__('Joining Date is Required')); ?>",

                },
                dob: {
                    required: "<?php echo e(__('Date Of Birth is Required')); ?>",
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
                company: {
                    required: "<?php echo e(__('Select Company')); ?>",
                },
                location: {
                    required: "<?php echo e(__('Select Location')); ?>",
                },
                unit: {
                    required: "<?php echo e(__('Select Unit')); ?>",
                },
                department: {
                    required: "<?php echo e(__('Select Department')); ?>",
                },
                project: {
                    required: "<?php echo e(__('Select Project')); ?>",
                },
            },
            errorElement: 'span',
            errorPlacement: function(error, element) {
                error.addClass('invalid-feedback');
                element.closest('.form-input').append(error);
            },
            highlight: function(element) {
                if ($(element).hasClass('select2-hidden-accessible')) {
                    $(element)
                        .next('.select2-container')
                        .find('.select2-selection')
                        .addClass('is-invalid');
                } else {
                    $(element).addClass('is-invalid');
                }
            },

            unhighlight: function(element) {
                if ($(element).hasClass('select2-hidden-accessible')) {
                    $(element)
                        .next('.select2-container')
                        .find('.select2-selection')
                        .removeClass('is-invalid');
                } else {
                    $(element).removeClass('is-invalid');
                }
            },

            submitHandler: function(form) {
                console.log('test');
                form.submit();

            },
            invalidHandler: function(event, validator) {
                var errors = validator.numberOfInvalids();
                console.log(errors + " field(s) are invalid");
                validator.errorList.forEach(function(error) {
                    console.log("Field: " + error.element.name + ", Error: " + error
                        .message);
                });
            }
        });
    });
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('admin.layouts.layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp8.2\htdocs\NeoEHS_Laravel_Complete_Pack\resources\views\admin\employee\edit.blade.php ENDPATH**/ ?>