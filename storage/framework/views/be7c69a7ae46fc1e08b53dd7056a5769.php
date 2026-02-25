<?php $__env->startSection('title', 'Manage Document Master Edit'); ?>
<?php $__env->startSection('pageurl', admin_url('assign_document/list')); ?>
<?php $__env->startSection('content'); ?>
     <style>
          .invalid-input {
        border: 1px solid red;
    }
    /* span#useeafterfix\[\]-error {
        padding: 86px;
    } */
    .btn-info {
        border-radius: 7px;
        color: white;
        background-color: rgb(10, 108, 255);
    }
    .btn-info:hover {
        color: white;
        background-color: rgb(10, 108, 255);
    }
    .btn-info:focus {
        color: white;
        background-color: rgb(10, 108, 255);
    }
    .fa {
        color: #fff !important;
        font-size: 13px;
    }
    </style>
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
                            <li class="breadcrumb-item" aria-current="page">Document Management</li>
                            <li class="breadcrumb-item" aria-current="page"><a href="<?php echo e(admin_url('assign_document/list')); ?>"
                                    class="">Assign Document</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Assign Document Add</li>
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
                                            <h5 class="card-title">Edit Assign Document</h5>
                                        </div>
                                        <div class="ms-auto">
                                          <?php if (isset($component)) { $__componentOriginalac7f69088198ba705a69e62a8d0c30a0 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalac7f69088198ba705a69e62a8d0c30a0 = $attributes; } ?>
<?php $component = App\View\Components\ButtonBack::resolve(['href' => ''.e(admin_url('assign_document/list')).''] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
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
                                <div class="basic-form">
                                    <form method="POST" id="assigndocedit"
                                        action="<?php echo e(admin_url('assign_document/edit/submit')); ?>"
                                        enctype="multipart/form-data">
                                        <?php echo csrf_field(); ?>
                                        <div class="row">
                                            <input type="hidden" name="id" id="id"
                                                value="<?php echo e(encryptId($docassignData->doc_assign_auto_id)); ?>">
                                            <div>
                                                <div class="row g-3 border rounded m-2 p-2 pb-4">
                                                    <label for="" class="fw-bold p-2 bg-primary "
                                                        style=" color:white; font-size:18px;"
                                                        id="card-header-box">Reporter Details</label>
                                                    <div class="col-md-4">
                                                        <div class="form-group form-input">
                                                            <label class="form-label">Submitted By</label>
                                                            <input type="text" readonly name="doc_assign_reporter_id"
                                                                id='doc_assign_reporter_id' class="form-control"
                                                                value="<?php echo e(getUsername($docassignData->doc_assign_reporter_id)); ?>">
                                                        </div>
                                                        <input type="hidden" id="user_id" name="user_id" value="<?php echo e($user_id); ?>">
                                                    </div>
                                                   <div class="col-md-4">
                                                        <div class="form-group form-input">
                                                            <label class="form-label"><?php echo e(__('common.des_name')); ?></label>
                                                            <input type="text" readonly name="doc_assign_reporter_desg_id" id='doc_assign_reporter_desg_id' class="form-control"
                                                            value="<?php echo e(getDesignationname($docassignData->doc_assign_reporter_desg_id)); ?>">
                                                        </div>
                                                        <input type="hidden" id="designation_id"name="designation_id" value="<?php echo e($user->designation_id); ?>">
                                                    </div>
                                                    <div class="col-md-4">
                                                        <div class="form-group form-input">
                                                            <label class="form-label">Reported Date and Time</label>
                                                            <input type="text" readonly name="reported_date"
                                                                id='reported_date' class="form-control"
                                                                value="<?php echo e(Displaydatetimeformat($docassignData->doc_assign_report_datetime)); ?>">
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div>
                                                 <div class="row g-3 border rounded m-2 my-1 p-2 pb-4">
                                                    <label for="" class="fw-bold p-2 bg-primary"
                                                        style="color:white; font-size:18px;"
                                                        id="card-header-box">Operating Management Details</label>
                                                    <div class="col-md-4">
                                                        <div class="form-group form-input">
                                                            <label
                                                                class="form-label require"><?php echo e(__('common.company_name')); ?></label>
                                                            <select name="cont_company" id="cont_company"
                                                                class=" form-control select2" style="width: 100%">
                                                                <option value=""><?php echo e(__('common.select_comp')); ?>

                                                                </option>
                                                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $companyList; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $list): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                                                                    <option value="<?php echo e(encryptId($list->id)); ?>"
                                                                        <?php if($docassignData->doc_assign_comp_id == $list->id): ?> selected <?php endif; ?>>
                                                                        <?php echo e($list->company_name); ?>

                                                                    </option>
                                                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                                            </select>
                                                            <span class="text-danger cont_company_error"
                                                                style="font-size: 12px;"></span>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-4">
                                                        <div class="form-group form-input">
                                                            <label
                                                                class="form-label require"><?php echo e(__('common.loc_name')); ?></label>
                                                            <select name="cont_location" id="cont_location"
                                                                class=" form-control select2" style="width: 100%">
                                                                <option value=""><?php echo e(__('common.select_loc')); ?>

                                                                </option>
                                                            </select>
                                                            <span class="text-danger cont_location_error"
                                                                style="font-size: 12px;"></span>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-4">
                                                        <div class="form-group form-input">
                                                            <label
                                                                class="form-label require"><?php echo e(__('common.unit_name')); ?></label>
                                                            <select name="cont_unit" id="cont_unit"
                                                                class=" form-control select2" style="width: 100%">
                                                                <option value=""><?php echo e(__('common.select_unit')); ?>

                                                                </option>
                                                            </select>
                                                            <span class="text-danger cont_unit_error"
                                                                style="font-size: 12px;"></span>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-4">
                                                        <div class="form-group form-input">
                                                            <label
                                                                class="form-label require"><?php echo e(__('common.dept_name')); ?></label>
                                                            <select name="cont_dept" id="cont_dept"
                                                                class=" form-control select2" style="width: 100%">
                                                                <option value=""><?php echo e(__('common.select_dept')); ?>

                                                                </option>
                                                            </select>
                                                            <span class="text-danger cont_dept_error"
                                                                style="font-size: 12px;"></span>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div>
                                                <div class="row g-3 border rounded m-2 my-1 p-2 pb-4">
                                                    <label for="" class="fw-bold p-2 bg-primary"
                                                        style="color:white; font-size:18px;"
                                                        id="card-header-box">Document Assign Details</label>
                                                    <div class="col-md-4">
                                                        <div class="form-group form-input">
                                                            <label class="form-label require">Document Type</label>
                                                            <select name="doc_assign_doctype_id" id="doc_assign_doctype_id"
                                                                class=" form-control select2" style="width: 100%">
                                                                <option value="">Select Document Type</option>
                                                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $document_type; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                                                                    <option value="<?php echo e(encryptId($cat->doc_document_id)); ?>"
                                                                        <?php if($docassignData->doc_assign_doctype_id == $cat->doc_document_id): ?> selected <?php endif; ?>>
                                                                        <?php echo e($cat->doc_document_type); ?>

                                                                    </option>
                                                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                                            </select>
                                                            <span class="text-danger cont_company_error"
                                                                style="font-size: 12px;"></span>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-4">
                                                        <div class="form-group form-input">
                                                            <label class="form-label require">Document Name</label>
                                                            <select name="doc_assign_docname_id"
                                                                id="doc_assign_docname_id"
                                                                class=" form-control select2" style="width: 100%">
                                                                <option value="">Select Document Name</option>
                                                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $manage_document; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $doc_name): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                                                                    <option
                                                                        value="<?php echo e(encryptId($doc_name->document_auto_id)); ?>"
                                                                        <?php if($docassignData->doc_assign_docname_id == $doc_name->document_auto_id): ?> selected <?php endif; ?>>
                                                                        <?php echo e($doc_name->document_doc_name); ?>

                                                                    </option>
                                                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                                            </select>
                                                            <span class="text-danger cont_company_error"
                                                                style="font-size: 12px;"></span>
                                                        </div>
                                                    </div>
                                                    
                                                    
                                                    <div class="col-md-4">
                                                        <div class="form-group form-input">
                                                            <label class="form-label require">Employee</label>
                                                            <select name="employee[]" id="employee"
                                                                class="form-control select2" multiple
                                                                style="width: 100%">
                                                                <option value=""><?php echo e(__('common.select_dept')); ?>

                                                                </option>
                                                            </select>
                                                            <span class="text-danger employee_error"
                                                                style="font-size: 12px;"></span>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-4">
                                                        <div class="form-group form-input">
                                                            <label class="form-label require">Document Effective start
                                                                Date</label>
                                                            <input type="text" name="doc_assign_start_date"
                                                                id="doc_assign_start_date" class="form-control"
                                                                value="<?php echo e(Displaydateformat($docassignData->doc_assign_start_date)); ?>">
                                                            <span class="text-danger other_cert_start_date_error"
                                                                style="font-size: 12px;"></span>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-4">
                                                        <div class="form-group form-input">
                                                            <label class="form-label require">Document Effective End
                                                                Date</label>
                                                            <input type="text" name="doc_assign_end_date"
                                                                id="doc_assign_end_date" class="form-control"
                                                                value="<?php echo e(Displaydateformat($docassignData->doc_assign_end_date)); ?>">
                                                            <span class="text-danger other_cert_start_date_error"
                                                                style="font-size: 12px;"></span>
                                                        </div>
                                                    </div>
                                                </div>
                                                <hr>
                                                <div class="submit-button" style="text-align: right;">
                                                    <input type="hidden" name="action_type" id="action_type"
                                                        value="1">
                                                    <?php if (isset($component)) { $__componentOriginalb2263bb965631cc0b581535af1f1cd26 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalb2263bb965631cc0b581535af1f1cd26 = $attributes; } ?>
<?php $component = App\View\Components\ButtonSubmit::resolve(['class' => 'submit'] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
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
                                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($docassignData->doc_assign_app_status == 0): ?>
                                                        <button type="button" id="drafted" attr_drft="0"
                                                            class="btn btn-info"><?php echo e(__('common.draft')); ?></button>
                                                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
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
    </div>
<?php $__env->stopSection(); ?>
<?php $__env->startPush('script'); ?>
    <script type="text/javascript" nonce="projectcab">
        $(document).ready(function() {
            $('#resetform').on('click', function(e) {
                e.preventDefault();
                location.reload();
            });
        });
        // Location/Unit/Department cascading dropdowns
        var initialCompanyId = $('#cont_company').val();
        var preselectedLocationId = "<?php echo e(encryptId($docassignData->doc_assign_spec_loc_id) ?? '0'); ?>";
        var preselectedUnitId = "<?php echo e(encryptId($docassignData->doc_assign_plant_id) ?? '0'); ?>";
        var preselectedDepartmentId = "<?php echo e(encryptId($docassignData->doc_assign_dept_id) ?? '0'); ?>";
        if (initialCompanyId) {
            fetchLocations(initialCompanyId, preselectedLocationId, function() {
                var cont_location = preselectedLocationId;
                fetchUnits(cont_location, preselectedUnitId, function() {
                    var cont_unit = preselectedUnitId;
                    fetchDepartments(cont_unit, preselectedDepartmentId);
                });
            });
        }
        $('#cont_company').on('change', function() {
            var cont_company = $(this).val();
            fetchLocations(cont_company, preselectedLocationId, function() {
                $('#cont_location').trigger('change');
            });
            fetchUnits(cont_company, preselectedUnitId, function() {
                $('#cont_unit').trigger('change');
            });
            fetchDepartments(cont_company, preselectedDepartmentId, function() {
                $('#cont_dept').trigger('change');
            });
        });
        $('#cont_location').on('change', function() {
            var cont_location = $(this).val();
            fetchUnits(cont_location, preselectedUnitId, function() {
                $('#cont_unit').trigger('change');
            });
        });
        $('#cont_unit').on('change', function() {
            var cont_unit = $(this).val();
            fetchDepartments(cont_unit, preselectedDepartmentId, function() {
                $('#cont_dept').trigger('change');
            });
        });
        $('#cont_dept').on('change', function() {
            var empId = $(this).val();
            getEmployee(empId)
        });
        // AJAX functions for cascading dropdowns
        function fetchLocations(cont_company, preselectedLocationId, callback) {
            if (cont_company) {
                $.ajax({
                    url: "<?php echo e(admin_url('location/ajax-list/')); ?>" + cont_company + '/' + preselectedLocationId,
                    type: 'GET',
                    dataType: 'json',
                    success: function(data) {
                        $('#cont_location').empty().append('<option value="">Select Location</option>');
                        $.each(data, function(key, value) {
                            var selected = (String(value.id).trim() === String(preselectedLocationId).trim()) ? 'selected' : '';
                            $('#cont_location').append('<option value="' + value.id + '" ' + selected + '>' + value.name + '</option>');
                        });
                        $('#cont_location').val(preselectedLocationId).trigger('change');
                        if (callback) callback();
                    }
                });
            } else {
                $('#cont_location').empty().append('<option value="">Select Location</option>');
            }
        }
        function fetchUnits(cont_location, preselectedUnitId, callback) {
            if (cont_location) {
                $.ajax({
                    url: "<?php echo e(admin_url('unit/ajax-list/')); ?>" + cont_location + '/' + preselectedUnitId,
                    type: 'GET',
                    dataType: 'json',
                    success: function(data) {
                        $('#cont_unit').empty().append('<option value="">Select Unit</option>');
                        $.each(data, function(key, value) {
                            var selected = (value.id == preselectedUnitId) ? 'selected' : '';
                            $('#cont_unit').append('<option value="' + value.id + '" ' + selected + '>' + value.name + '</option>');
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
                    url: "<?php echo e(admin_url('department/ajax-list/')); ?>" + cont_unit + '/' + preselectedDepartmentId,
                    type: 'GET',
                    dataType: 'json',
                    success: function(data) {
                        $('#cont_dept').empty().append('<option value="">Select Department</option>');
                        $.each(data, function(key, value) {
                            var selected = (value.id == preselectedDepartmentId) ? 'selected' : '';
                            $('#cont_dept').append('<option value="' + value.id + '" ' + selected + '>' + value.name + '</option>');
                        });
                        if (callback) callback();
                    }
                });
            } else {
                $('#cont_dept').empty().append('<option value="">Select Department</option>');
            }
        }
        function getEmployee(empId) {
            var url = "<?php echo e(admin_url('assign_document/getEmployee')); ?>";
            var data = {
                empId: empId,
                _token: '<?php echo e(csrf_token()); ?>'
            };
            $.ajax({
                type: 'GET',
                url: url,
                data: data,
                cache: false,
                success: function(response) {
                    var employeeSelect = $('#employee');
                    employeeSelect.empty().append('<option value="">Select Employee Name</option>');
                    $.each(response, function(index, employee) {
                        employeeSelect.append(
                            $('<option>', {
                                value: employee.id,
                                text: employee.emp_name
                            })
                        );
                    });
                    var specificEmployee = <?php echo json_encode($selectedEmployee, 15, 512) ?>;
                    if (specificEmployee) {
                        employeeSelect.val(specificEmployee).prop('', true);
                    } else {
                        employeeSelect.prop('disabled', false);
                    }
                },
                error: function(xhr) {
                    console.log("Error fetching employee list", xhr);
                }
            });
        }
        // function getEmployee(empId) {
        //     var url = "<?php echo e(admin_url('assign_document/getEmployee')); ?>";
        //     $.ajax({
        //         type: 'GET',
        //         url: url,
        //         data: {
        //             empId: empId,
        //             _token: '<?php echo e(csrf_token()); ?>'
        //         },
        //         cache: false,
        //         success: function(response) {
        //             var employeeSelect = $('#employee');
        //             employeeSelect.empty().append('<option value="">Select Employee Name</option>');
        //             $.each(response, function(index, employee) {
        //                 employeeSelect.append(
        //                     $('<option>', {
        //                         value: employee.id,
        //                         text: employee.emp_name
        //                     })
        //                 );
        //             });
        //             // Preselect saved employee(s)
        //             var preselectedEmpId = "<?php echo e(encryptId($docassignData->doc_assign_emp_id) ?? ''); ?>";
        //             if (preselectedEmpId !== '') {
        //                 // if multiple employees are allowed (since you have multiple select)
        //                 var selectedIds = preselectedEmpId.split(',');
        //                 employeeSelect.val(selectedIds).trigger('change');
        //             }
        //         },
        //         error: function(xhr) {
        //             console.log("Error fetching employee list", xhr);
        //         }
        //     });
        // }
        // $(document).ready(function() {
        //     let today = new Date();
        //     let pastTwoDays = new Date();
        //     pastTwoDays.setDate(today.getDate() - 2);
        //     $("#doc_assign_start_date").datepicker({
        //         autoclose: true,
        //         format: 'dd-mm-yyyy',
        //         todayHighlight: true,
        //         startDate: pastTwoDays,
        //         endDate: today
        //     });
        //     let obsDate =
        //         "<?php echo e($docassignData->doc_assign_start_date ? Displaydateformat($docassignData->doc_assign_start_date) : ''); ?>";
        //     if (obsDate) {
        //         $("#doc_assign_start_date").val(obsDate);
        //     }
        //     $("#doc_assign_start_date").on('focus', function() {
        //         $(this).val('');
        //     });
        // });
        $.validator.addMethod("notPastDate", function(value, element) {
            if (!value) return true;
            var parts = value.split("-");
            var inputDate = new Date(parts[2], parts[1] - 1, parts[0]);
            var today = new Date();
            today.setHours(0, 0, 0, 0);
            return inputDate >= today;
        }, "Document End Date must be today or a future date");
       $("#doc_assign_start_date").datepicker({
            autoclose: true,
            format: 'dd-mm-yyyy',
            startDate: new Date()
        }).on('changeDate', function (e) {
            var startDate = e.date;
            $('#doc_assign_end_date').val('');
            $('#doc_assign_end_date').datepicker('setStartDate', startDate);
        });
        $("#doc_assign_end_date").datepicker({
            autoclose: true,
            format: 'dd-mm-yyyy',
            startDate: new Date()
        });
        $.validator.setDefaults({
            ignore: []
        });
        $(document).ready(function() {
            function initializeValidation(isDraft) {
                if ($('#assigndocedit').data('validator')) {
                    $('#assigndocedit').validate().destroy();
                }
                const rules = {
                    cont_location: {
                        required: true
                    },
                    cont_unit: {
                        required: true
                    },
                    cont_dept: {
                        required: true
                    },
                };
                const messages = {
                    cont_location: {
                        required: "Select Location"
                    },
                    cont_unit: {
                        required: "Select Unit"
                    },
                    cont_dept: {
                        required: "Select Department"
                    },
                };
                if (!isDraft) {
                    Object.assign(rules, {
                        doc_assign_doctype_id: {
                            required: true
                        },
                        doc_assign_docname_id: {
                            required: true
                        },
                        "doc_assign_emp_id[]": {
                            required: true
                        },
                        doc_assign_start_date: {
                            required: true
                        },
                        doc_assign_end_date: {
                            required: true,
                            notPastDate:true
                        }
                    });
                    Object.assign(messages, {
                        doc_assign_doctype_id: {
                            required: "Select Document Type"
                        },
                        doc_assign_docname_id: {
                            required: "Document Name is Required"
                        },
                        "doc_assign_emp_id[]": {
                            required: "Employee is Required"
                        },
                        doc_assign_start_date: {
                            required: "Document Effective start Date is required"
                        },
                        doc_assign_end_date: {
                            required: "Document Effective End Date is required",
                            notPastDate: "Document End Date must be today or a future date"
                        }
                    });
                }
                $('#assigndocedit').validate({
                    ignore: [],
                    rules: rules,
                    messages: messages,
                    errorElement: 'span',
                    errorPlacement: function(error, element) {
                        error.addClass('invalid-feedback');
                        element.closest('.form-input').append(error);
                    },
                    highlight: function(element) {
                        $(element).addClass('is-invalid');
                    },
                    unhighlight: function(element) {
                        $(element).removeClass('is-invalid');
                    },
                    submitHandler: function(form) {
                        form.submit();
                    },
                });
            }
            $("#drafted").on("click", function(e) {
                e.preventDefault();
                initializeValidation(true);
                if ($("#assigndocedit").valid()) {
                    $("#action_type").val(0);
                    $("#assigndocedit").submit();
                }
            });
            $(".submit-buttons").on("click", function(e) {
                e.preventDefault();
                initializeValidation(false);
                $("#action_type").val(1);
                $("#assigndocedit").submit();
            });
        });
    </script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('admin.layouts.layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp8.2\htdocs\NeoEHS_Laravel_Complete_Pack\resources\views\document_management\assign_document\edit.blade.php ENDPATH**/ ?>