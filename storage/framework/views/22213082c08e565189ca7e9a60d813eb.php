<?php $__env->startSection('title', 'Edit Assign Policy'); ?>
<?php $__env->startSection('pageurl', admin_url('policy/assignpolicy')); ?>
<style>
    .version-row .btn {
        height: 38px;
    }
    .version-row .form-label {
        min-height: 18px;
        margin-bottom: 6px;
    }
    .file-box {
        border: 1px dashed #cfd4da;
        border-radius: 6px;
        padding: 10px 12px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        background: #fafafa;
    }
    .file-name {
        font-size: 13px;
        color: #495057;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
        max-width: 220px;
    }
    .file-actions button {
        margin-left: 4px;
    }
</style>
<?php $__env->startSection('content'); ?>
    <div class="main-content app-content">
        <div class="container-fluid main-content">
            <!--breadcrumb-->
            <div class="card page-breadcrumb d-none d-sm-flex p-2 mb-3">
                <div class="">
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb mb-0 p-0">
                            <li class="breadcrumb-item">
                                <a href="<?php echo e(admin_url('home')); ?>"><i class="bx bx-home-alt"></i></a>
                            </li>
                            <li class="breadcrumb-item" aria-current="page">Policy Management</li>
                            <li class="breadcrumb-item" aria-current="page"><a href="<?php echo e(admin_url('policy/assignpolicy')); ?>"
                                    class="">Assign Policy List</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Assign Policy Edit</li>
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
                                            <h5 class="card-title">Edit Assign Policy</h5>
                                        </div>
                                        <div class="ms-auto">
                                            <?php if (isset($component)) { $__componentOriginalac7f69088198ba705a69e62a8d0c30a0 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalac7f69088198ba705a69e62a8d0c30a0 = $attributes; } ?>
<?php $component = App\View\Components\ButtonBack::resolve(['href' => ''.e(admin_url('policy/assignpolicy')).''] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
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
                                    <div class="card-body">
                                        <div class="basic-form">
                                            <form method="POST" id="policy_form"
                                                action="<?php echo e(admin_url('policy/assignpolicy/update')); ?>"enctype="multipart/form-data">
                                                <?php echo csrf_field(); ?>
                                                <div>
                                                    <div class="row g-3 border rounded m-2 p-2 pb-4">
                                                        <label for="" class="fw-bold p-2 bg-primary"
                                                            style="color:white; font-size:18px;" id="card-header-box">Basic
                                                            Details</label>
                                                        <input type="hidden" name="reported_by" id="reported_by"
                                                            value="<?php echo e($user_id); ?>">
                                                        <input type="hidden" name="assignmainid" id="assignmainid"
                                                            value="<?php echo e($AssignPolicyData->assign_auto_id); ?>">
                                                        <div class="col-md-4">
                                                            <div class="form-group form-input">
                                                                <label class="form-label">Reported By</label>
                                                                <input type="text" readonly name="DES_NAME"
                                                                    id='DES_NAME' class="form-control"
                                                                    value="<?php echo e($username); ?>">
                                                            </div>
                                                        </div>
                                                        <div class="col-md-4">
                                                            <div class="form-group form-input">
                                                                <label class="form-label">Reported Date & Time</label>
                                                                <input type="text" readonly name="reported_date"
                                                                    id='reported_date' class="form-control"
                                                                    value="<?php echo e(Displaydatetimeformat($currentDateTime)); ?>">
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div>
                                                    <div class="row g-3 border rounded m-2 my-1 p-2 pb-4">
                                                        <label for="" class="fw-bold p-2 bg-primary"
                                                            style="color:white; font-size:18px;"
                                                            id="card-header-box">Operating Management Details</label>
                                                        <div class="col-md-3">
                                                            <div class="form-group form-input">
                                                                <label
                                                                    class="form-label require"><?php echo e(__('common.company_name')); ?></label>
                                                                <select name="cont_company" id="cont_company"
                                                                    class=" form-control select2" style="width: 100%">
                                                                    <option value="">
                                                                        <?php echo e(__('common.select_comp')); ?></option>
                                                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $companyList; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $list): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                                                                        <option value="<?php echo e(encryptId($list->id)); ?>"
                                                                            <?php if($AssignPolicyData->company_id == $list->id): ?> selected <?php endif; ?>>
                                                                            <?php echo e($list->company_name); ?>

                                                                        </option>
                                                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                                                </select>
                                                                <span class="text-danger cont_company_error"
                                                                    style="font-size: 12px;"></span>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-3">
                                                            <div class="form-group form-input">
                                                                <label
                                                                    class="form-label require"><?php echo e(__('common.loc_name')); ?></label>
                                                                <select name="cont_location" id="cont_location"
                                                                    class=" form-control select2" style="width: 100%">
                                                                    <option value="">
                                                                        <?php echo e(__('common.select_loc')); ?></option>
                                                                </select>
                                                                <span class="text-danger cont_location_error"
                                                                    style="font-size: 12px;"></span>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-3">
                                                            <div class="form-group form-input">
                                                                <label
                                                                    class="form-label require"><?php echo e(__('common.unit_name')); ?></label>
                                                                <select name="cont_unit" id="cont_unit"
                                                                    class=" form-control select2" style="width: 100%">
                                                                    <option value="">
                                                                        <?php echo e(__('common.select_unit')); ?></option>
                                                                </select>
                                                                <span class="text-danger cont_unit_error"
                                                                    style="font-size: 12px;"></span>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-3">
                                                            <div class="form-group form-input">
                                                                <label
                                                                    class="form-label require"><?php echo e(__('common.dept_name')); ?></label>
                                                                <select name="cont_dept" id="cont_dept"
                                                                    class=" form-control select2" style="width: 100%">
                                                                    <option value="">
                                                                        <?php echo e(__('common.select_dept')); ?></option>
                                                                </select>
                                                                <span class="text-danger cont_dept_error"
                                                                    style="font-size: 12px;"></span>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div>
                                                    <div class="row g-3 border rounded m-2 my-2 p-2 pb-4">
                                                        <label for="" class="fw-bold p-2 bg-primary"
                                                            style="color:white; font-size:18px;"
                                                            id="card-header-box">Policy List Detail</label>
                                                        
                                                        <div class="col-md-4">
                                                            <div class="form-group form-input">
                                                                <label class="form-label require">Policy Category</label>
                                                                <select name="category" id="category"
                                                                    class=" form-control select2" style="width: 100%">
                                                                    <option value="">
                                                                        Select Category</option>
                                                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $PolicyCat; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                                                                        <option value="<?php echo e(encryptId($cat->id)); ?>"
                                                                            <?php if($AssignPolicyData->policy_cat == $cat->id): ?> selected <?php endif; ?>>
                                                                            <?php echo e($cat->category); ?>

                                                                        </option>
                                                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                                                </select>
                                                                <span class="text-danger category_error"
                                                                    style="font-size: 12px;"></span>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-4">
                                                            <div class="form-group form-input">
                                                                <label class="form-label require">Policy Type</label>
                                                                <select name="policy_type" id="policy_type"
                                                                    class=" form-control select2" style="width: 100%">
                                                                    <option value="">
                                                                        Select Policy Type</option>
                                                                </select>
                                                                <span class="text-danger policy_type_error"
                                                                    style="font-size: 12px;"></span>
                                                            </div>
                                                        </div>
                                                        
                                                        <div class="col-md-4">
                                                            <div class="form-group form-input">
                                                                <label class="form-label require">Policy Name</label>
                                                                <select name="policyname" id="policyname"
                                                                    class=" form-control select2" style="width: 100%">
                                                                    <option value="">
                                                                        Select Policy Name</option>
                                                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $PolicyData; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $list): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                                                                        <option value="<?php echo e(encryptId($list->id)); ?>"
                                                                            <?php if($AssignPolicyData->policy_name == $list->id): ?> selected <?php endif; ?>>
                                                                            <?php echo e($list->policy_name); ?>

                                                                        </option>
                                                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                                                </select>
                                                                <span class="text-danger category_error"
                                                                    style="font-size: 12px;"></span>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-4 form-input">
                                                            <label class="form-label require">Start Date</label>
                                                            <input type="text" name="start_date" id="start_date"
                                                                class="form-control"
                                                                value="<?php echo e(Displaydateformat($AssignPolicyData->start_date)); ?>">
                                                            <span class="text-danger other_cert_start_date_error"
                                                                style="font-size: 12px;"></span>
                                                        </div>
                                                        <div class="col-md-4 form-input">
                                                            <label class="form-label require">End Date</label>
                                                            <input type="text" name="end_date" id="end_date"
                                                                class="form-control"
                                                                value="<?php echo e(Displaydateformat($AssignPolicyData->end_date)); ?>">
                                                            <span class="text-danger other_cert_start_date_error"
                                                                style="font-size: 12px;"></span>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="row g-3 border rounded m-2 my-2 p-2 pb-4">
                                                    <label for="" class="fw-bold p-2 bg-primary"
                                                        style="color:white; font-size:18px;" id="card-header-box">Employee
                                                        Details</label>
                                                    <div class="col-md-4">
                                                        <div class="form-group form-input">
                                                            <label
                                                                class="form-label require"><?php echo e(__('common.dept_name')); ?></label>
                                                            <select name="department[]" id="department"
                                                                class="form-control select2" multiple style="width: 100%">
                                                                <option value=""><?php echo e(__('common.select_dept')); ?>

                                                                </option>
                                                            </select>
                                                            <span class="text-danger department_error"
                                                                style="font-size: 12px;"></span>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-4">
                                                        <div class="form-group form-input">
                                                            <label class="form-label require">Employee</label>
                                                            <select name="employee[]" id="employee"
                                                                class="form-control select2" multiple style="width: 100%">
                                                                <option value=""><?php echo e(__('common.select_dept')); ?>

                                                                </option>
                                                            </select>
                                                            <span class="text-danger employee_error"
                                                                style="font-size: 12px;"></span>
                                                        </div>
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
<?php $__env->stopSection(); ?>
<?php $__env->startPush('script'); ?>
    <script type="text/javascript" nonce="projectcab">
        $(document).ready(function() {
            $("#start_date").datepicker({
                autoclose: true,
                format: 'dd-mm-yyyy',
                todayHighlight: true
            });
            $("#end_date").datepicker({
                autoclose: true,
                format: 'dd-mm-yyyy',
                todayHighlight: true
            });
        });
        $(document).ready(function() {
            var initialCompanyId = $('#cont_company').val();
            var preselectedLocationId = "<?php echo e(encryptId($AssignPolicyData->location_id) ?? '0'); ?>";
            var preselectedUnitId = "<?php echo e(encryptId($AssignPolicyData->unit_id) ?? '0'); ?>";
            var preselectedDepartmentId = "<?php echo e(encryptId($AssignPolicyData->department_id) ?? '0'); ?>";
            var decryptedDepartments = <?php echo json_encode($decryptedDepartments, 15, 512) ?>;
            if (initialCompanyId) {
                fetchLocations(initialCompanyId, preselectedLocationId, function() {
                    var cont_location = preselectedLocationId;
                    fetchUnits(cont_location, preselectedUnitId, function() {
                        var cont_unit = preselectedUnitId;
                        fetchDepartments(cont_unit, preselectedDepartmentId);
                        getmultidept(cont_unit);
                    });
                });
            }
            $('#cont_company').on('change', function() {
                var cont_company = $(this).val();
                $('#cont_unit').empty().append('<option value="">Select Unit</option>');
                $('#cont_dept').empty().append('<option value="">Select Department</option>');
                $('#department').empty().append('<option value="">Select Department</option>');
                $('#employee').empty().append('<option value="">Select Employee</option>');
                if (cont_company) {
                    fetchLocations(cont_company, preselectedLocationId, function() {
                        $('#cont_location').trigger('change');
                    });
                }
            });
            $('#cont_location').on('change', function() {
                var cont_location = $(this).val();
                $('#cont_unit').empty().append('<option value="">Select Unit</option>');
                $('#cont_dept').empty().append('<option value="">Select Department</option>');
                $('#department').empty().append('<option value="">Select Department</option>');
                $('#employee').empty().append('<option value="">Select Employee</option>');
                if (cont_location) {
                    fetchUnits(cont_location, preselectedUnitId, function() {
                        $('#cont_unit').trigger('change');
                    });
                }
            });
            $('#cont_unit').on('change', function() {
                var cont_unit = $(this).val();
                $('#cont_dept').empty().append('<option value="">Select Department</option>');
                $('#department').empty().append('<option value="">Select Department</option>');
                $('#employee').empty().append('<option value="">Select Employee</option>');
                if (cont_unit) {
                    fetchDepartments(cont_unit, preselectedDepartmentId);
                    getmultidept(cont_unit);
                }
            });
            $('#department').on('change', function() {
                var selectedDeptIds = $(this).val();
                getEmployee(selectedDeptIds);
            });
            function getEmployee(deptIds) {
                $.ajax({
                    type: 'GET',
                    url: "<?php echo e(route('project_management.getmultemp')); ?>",
                    data: {
                        'empIds[]': deptIds,
                        _token: '<?php echo e(csrf_token()); ?>'
                    },
                    success: function(response) {
                        var selectedEmployees = <?php echo json_encode($selectedEmployee, 15, 512) ?>;
                        var $employeeSelect = $('#employee');
                        $employeeSelect.empty();
                        $.each(response.result, function(index, employee) {
                            var isSelected = selectedEmployees.includes(employee.user_id
                                .toString());
                            $employeeSelect.append($('<option>', {
                                value: employee.user_id,
                                text: employee.emp_name,
                                selected: isSelected
                            }));
                        });
                        $employeeSelect.trigger('change');
                    },
                    error: function() {
                        console.log("Error fetching employee list");
                    }
                });
            }
            function getmultidept(cont_unit) {
                if (cont_unit) {
                    $.ajax({
                        url: "<?php echo e(admin_url('department/ajax-list')); ?>/" + cont_unit + "/0",
                        type: 'GET',
                        dataType: 'json',
                        success: function(data) {
                            var selectedDepartments = <?php echo json_encode($decryptedDepartments, 15, 512) ?>;
                            console.log('Preselected Departments:', selectedDepartments);
                            var $department = $('#department').empty();
                            $.each(data, function(index, dept) {
                                var isSelected = selectedDepartments.includes(dept
                                    .id.toString());
                                $department.append($('<option>', {
                                    value: dept.id,
                                    text: dept.name,
                                    selected: isSelected
                                }));
                            });
                            $department.trigger('change');
                        },
                        error: function() {
                            alert('Error fetching departments. Please try again.');
                        }
                    });
                } else {
                    $('#department').empty().append('<option value="">Select Department</option>')
                        .trigger('change');
                }
            }
            function fetchLocations(cont_company, preselectedLocationId, callback) {
                if (cont_company) {
                    $.ajax({
                        url: "<?php echo e(admin_url('location/ajax-list/')); ?>" + cont_company + '/' +
                            preselectedLocationId,
                        type: 'GET',
                        dataType: 'json',
                        success: function(data) {
                            $('#cont_location').empty().append(
                                '<option value="">Select Location</option>');
                            $.each(data, function(key, value) {
                                var selected = (value.id == preselectedLocationId) ?
                                    'selected' : '';
                                $('#cont_location').append('<option value="' + value
                                    .id + '" ' + selected + '>' + value.name +
                                    '</option>');
                            });
                            $('#cont_location').val(preselectedLocationId).trigger(
                                'change');
                            if (callback) callback();
                            $('#cont_location').append(
                                '<option value="">Select Location</option>');
                        }
                    });
                } else {
                    $('#cont_location').empty().append('<option value="">Select Location</option>');
                }
            }
            function fetchUnits(cont_location, preselectedUnitId, callback) {
                if (cont_location) {
                    $.ajax({
                        url: "<?php echo e(admin_url('unit/ajax-list/')); ?>" + cont_location + '/' +
                            preselectedUnitId,
                        type: 'GET',
                        dataType: 'json',
                        success: function(data) {
                            $('#cont_unit').empty().append(
                                '<option value="">Select Unit</option>');
                            $.each(data, function(key, value) {
                                var selected = (value.id == preselectedUnitId) ?
                                    'selected' : '';
                                $('#cont_unit').append('<option value="' + value
                                    .id + '" ' + selected + '>' + value.name +
                                    '</option>');
                            });
                            if (callback) callback();
                        }
                    });
                } else {
                    $('#cont_unit').empty().append('<option value="">Select Unit</option>');
                }
            }
            function fetchDepartments(cont_unit, preselectedDepartmentId, callback) {
                if (cont_unit) {
                    $.ajax({
                        url: "<?php echo e(admin_url('department/ajax-list/')); ?>" + cont_unit + '/' +
                            preselectedDepartmentId,
                        type: 'GET',
                        dataType: 'json',
                        success: function(data) {
                            $('#cont_dept').empty().append(
                                '<option value="">Select Department</option>');
                            $.each(data, function(key, value) {
                                var selected = (value.id ==
                                    preselectedDepartmentId) ? 'selected' : '';
                                $('#cont_dept').append('<option value="' + value
                                    .id + '" ' + selected + '>' + value.name +
                                    '</option>');
                            });
                            if (callback) callback();
                        }
                    });
                } else {
                    $('#cont_dept').empty().append('<option value="">Select Department</option>');
                }
            }
        });
        $(document).on('change', '#category', function() {
            var categoryId = $(this).val();
            if (categoryId) {
                $.ajax({
                    url: "<?php echo e(admin_url('policy/policylist/ajax-list')); ?>/" + categoryId + "/0",
                    type: 'GET',
                    dataType: 'json',
                    success: function(data) {
                        $('#policy_type').empty().append(
                            '<option value="">Select Policy Type</option>');
                        $.each(data, function(key, value) {
                            $('#policy_type').append('<option value="' + value.id + '">' +
                                value
                                .name + '</option>');
                        });
                        $('#policy_type').trigger('change.');
                    },
                    error: function(xhr) {
                        alert('Error fetching Policy Type. Please try again.');
                    }
                });
            } else {
                $('#policy_type').empty().append('<option value="">Select Policy Type</option>');
                $('#policy_type').trigger('change.');
            }
        });
        $(document).ready(function() {
            var initialCategoryId = $('#category').val();
            var preselectedCategoryId = "<?php echo e(encryptId($AssignPolicyData->policy_type)); ?>";
            if (initialCategoryId) {
                fetchPolicyType(initialCategoryId, preselectedCategoryId, function() {
                    var cont_location = preselectedCategoryId;
                });
            }
            $('#category').on('change', function() {
                var category = $(this).val();
                fetchPolicyType(category, preselectedCategoryId, function() {
                    $('#policy_type').trigger('change');
                });
            });
            function fetchPolicyType(category, preselectedCategoryId, callback) {
                if (category) {
                    $.ajax({
                        url: "<?php echo e(admin_url('policy/policylist/ajax-list/')); ?>" + category + '/' +
                            preselectedCategoryId,
                        type: 'GET',
                        dataType: 'json',
                        success: function(data) {
                            $('#policy_type').empty().append(
                                '<option value="">Select Policy Type</option>');
                            $.each(data, function(key, value) {
                                var selected = (value.id == preselectedCategoryId) ?
                                    'selected' : '';
                                $('#policy_type').append('<option value="' + value.id + '" ' +
                                    selected + '>' + value.name + '</option>');
                            });
                            if (callback) callback();
                        }
                    });
                } else {
                    $('#policy_type').empty().append('<option value="">Select Policy Type</option>');
                }
            }
        });
        $(document).ready(function() {
            $(document).on('submit', '#policy_form', function(e) {
                e.preventDefault();
            });
            $('#policy_form').validate({
                rules: {
                    cont_company: {
                        required: true,
                    },
                    cont_location: {
                        required: true,
                    },
                    cont_unit: {
                        required: true,
                    },
                    cont_dept: {
                        required: true,
                    },
                    category: {
                        required: true,
                    },
                    policy_type: {
                        required: true,
                    },
                    start_date: {
                        required: true,
                    },
                    end_date: {
                        required: true,
                    },
                    policyname: {
                        required: true,
                    },
                    "employee[]": {
                        required: true
                    },
                    "department[]": {
                        required: true
                    },
                },
                messages: {
                    cont_company: {
                        required: "Company Name is required",
                    },
                    cont_location: {
                        required: "Location Name is required",
                    },
                    cont_unit: {
                        required: "Unit Name is required",
                    },
                    cont_dept: {
                        required: "Location Name is required",
                    },
                    category: {
                        required: "Policy Category is required",
                    },
                    policy_type: {
                        required: "Policy Type is required",
                    },
                    start_date: {
                        required: "Start Date is required",
                    },
                    end_date: {
                        required: "End Date is required",
                    },
                    policyname: {
                        required: "Policy Name is required",
                    },
                    "employee[]": {
                        required: "Employee is required"
                    },
                    "department[]": {
                        required: "Department is required"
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

<?php echo $__env->make('admin.layouts.layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp8.2\htdocs\NeoEHS_Laravel_Complete_Pack\resources\views\policy_management\assign\edit.blade.php ENDPATH**/ ?>