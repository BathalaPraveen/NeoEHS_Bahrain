<?php $__env->startSection('title', ' Audit Plan Add'); ?>
<?php $__env->startSection('pageurl', admin_url('audit/audit_plan/list')); ?>
<?php $__env->startSection('content'); ?>
    <style>
        .invalid-input {
            border: 1px solid red;
        }

        span#useeafterfix\[\]-error {
            padding: 86px;
        }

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
                            <li class="breadcrumb-item" aria-current="page">Audit Management</li>
                            <li class="breadcrumb-item" aria-current="page"><a
                                    href="<?php echo e(admin_url('audit/audit_plan/list')); ?>" class="">Audit Plant</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Audit Plant Add</li>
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
                                            <h5 class="card-title">Add Audit Plan</h5>
                                        </div>
                                        <div class="ms-auto">
                                            <?php if (isset($component)) { $__componentOriginalac7f69088198ba705a69e62a8d0c30a0 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalac7f69088198ba705a69e62a8d0c30a0 = $attributes; } ?>
<?php $component = App\View\Components\ButtonBack::resolve(['href' => ''.e(admin_url('audit/audit_plan/list')).''] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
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
                                            <form method="POST" id="auditadd" action="<?php echo e(admin_url('audit/add/submit')); ?>"
                                                enctype="multipart/form-data">
                                                <?php echo csrf_field(); ?>
                                                <div class="row">
                                                    <div>
                                                        <div class="row g-3 border rounded m-2 p-2 pb-4">
                                                            <label for="" class="fw-bold p-2 bg-primary"
                                                                style="color:white; font-size:18px;"
                                                                id="card-header-box">Reporter Details</label>
                                                            <div class="col-md-4">
                                                                <div class="form-group form-input">
                                                                    <label class="form-label">Reporter Name</label>
                                                                    <input type="text" readonly name="obs_reporter"
                                                                        id='obs_reporter' class="form-control"
                                                                        value="<?php echo e($username); ?>">
                                                                </div>
                                                            </div>
                                                            <div class="col-md-4" style="display:none;">
                                                                <div class="form-group form-input">
                                                                    <label class="form-label">Reporter ID </label>
                                                                    <input type="text" readonly name="obs_reporter_id"
                                                                        id='obs_reporter_id' class="form-control"
                                                                        value="<?php echo e($user_id); ?>">
                                                                </div>
                                                            </div>
                                                            <div class="col-md-4" style="display:none;">
                                                                <div class="form-group form-input">
                                                                    <label class="form-label">Role ID </label>
                                                                    <input type="text" readonly
                                                                        name="obs_reporter_role_id" id='obs_reporter_id'
                                                                        class="form-control" value="<?php echo e($user->role); ?>">
                                                                </div>
                                                            </div>
                                                            <div class="col-md-4">
                                                                <div class="form-group form-input">
                                                                    <label
                                                                        class="form-label"><?php echo e(__('common.des_name')); ?></label>
                                                                    <input type="text" readonly name="DES_NAME"
                                                                        id='DES_NAME' class="form-control"
                                                                        value="<?php echo e($Designation); ?>">
                                                                </div>
                                                            </div>
                                                            <div class="col-md-4" style="display:none;">
                                                                <div class="form-group form-input">
                                                                    <label class="form-label">Position ID </label>
                                                                    <input type="text" readonly
                                                                        name="user_desgination_id" id='user_desgination_id'
                                                                        class="form-control"
                                                                        value="<?php echo e($user->designation_id); ?>">
                                                                </div>
                                                            </div>
                                                            <div class="col-md-4">
                                                                <div class="form-group form-input">
                                                                    <label class="form-label">Reported Date and Time</label>
                                                                    <input type="text" readonly
                                                                        name="obs_report_datetime" id='obs_reporter'
                                                                        class="form-control"
                                                                        value="<?php echo e($currentDateTime); ?>">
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
                                                                        <option value="">
                                                                            <?php echo e(__('common.select_comp')); ?>

                                                                        </option>
                                                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $companyList; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $company): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                                                                            <option value="<?php echo e(encryptId($company->id)); ?>">
                                                                                <?php echo e($company->company_name); ?></option>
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
                                                                        <option value="">
                                                                            <?php echo e(__('common.select_loc')); ?>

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
                                                                        <option value="">
                                                                            <?php echo e(__('common.select_unit')); ?>

                                                                        </option>
                                                                    </select>
                                                                    <span class="text-danger cont_unit_error"
                                                                        style="font-size: 12px;"></span>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div>
                                                    <div class="row g-3 border rounded m-2 my-1 p-2 pb-4">
                                                        <label for="" class="fw-bold p-2 bg-primary"
                                                            style="color:white; font-size:18px;"
                                                            id="card-header-box">Audit Details</label>
                                                        <div class="col-md-4">
                                                            <div class="form-group form-input">
                                                                <label class="form-label require">Audit Type</label>
                                                                <select name="audit_type" id="audit_type"
                                                                    class=" form-control select2" style="width: 100%">
                                                                    <option value="">Select Audit Type</option>
                                                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $audit_types; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $type): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                                                                        <option value="<?php echo e(encryptId($type->audit_id)); ?>">
                                                                            <?php echo e($type->audit_type); ?></option>
                                                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                                                </select>
                                                                <span class="text-danger audit_type_error"
                                                                    style="font-size: 12px;"></span>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-4">
                                                            <div class="form-group form-input">
                                                                <label class="form-label">Standards</label>
                                                                <input type="text" name="standards" id='standards'
                                                                    class="form-control" placeholder="Enter Standards">
                                                                <span class="text-danger standards_error"
                                                                    style="font-size: 12px;"></span>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-12">
                                                            <div class="form-group form-input">
                                                                <label class="form-label">Scope</label>
                                                                <textarea name="scope" id="scope" ckedit="ckeditor"></textarea>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-12">
                                                            <div class="form-group form-input">
                                                                <label class="form-label">Objective</label>
                                                                <textarea name="objective" id="objective" ckedit="ckeditor"></textarea>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-12">
                                                            <div class="form-group form-input">
                                                                <label class="form-label">Criteria</label>
                                                                <textarea name="criteria" id="criteria" ckedit="ckeditor"></textarea>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="row g-3 border rounded m-2 my-1 p-2 pb-4"
                                                        id="audit-operation-container">
                                                        <label for="" class="fw-bold p-2 bg-primary"
                                                            style="color:white; font-size:18px;" id="card-header-box">
                                                            Audit Operation Details
                                                            <span class="btn btn-xs btn-success float-end addMorcerti"
                                                                id="">
                                                                <i class="fa fa-plus-square"> Add More</i>
                                                            </span>
                                                        </label>
                                                        <div class="col-md-4 add-more-count">
                                                            <div class="form-group form-input">
                                                                <label
                                                                    class="form-label require"><?php echo e(__('common.dept_name')); ?></label>
                                                                <select name="auditplans[0][department]" id="cont_dept"
                                                                    class=" form-control select2" style="width: 100%">
                                                                    <option value=""><?php echo e(__('common.select_dept')); ?>

                                                                    </option>
                                                                </select>
                                                                <span class="text-danger cont_dept_error"
                                                                    style="font-size: 12px;"></span>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-4">
                                                            <div class="form-group form-input">
                                                                <label
                                                                    class="form-label require"><?php echo e(__('common.start_date')); ?></label>
                                                                <input type="date" id="cert_start_date"
                                                                    name="auditplans[0][start_date]" class="form-control">
                                                                <span class="text-danger cert_start_date_error"
                                                                    style="font-size: 12px;"></span>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-4">
                                                            <div class="form-group form-input">
                                                                <label
                                                                    class="form-label require"><?php echo e(__('common.end_date')); ?></label>
                                                                <input type="date" id="cert_end_date"
                                                                    name="auditplans[0][end_date]" class="form-control">
                                                                <span class="text-danger cert_end_date_error"
                                                                    style="font-size: 12px;"></span>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-4">
                                                            <div class="form-group clockpicker" data-autoclose="true">
                                                                <label class="form-label">Time</label>
                                                                <input type="text" class="form-control"
                                                                    name="auditplans[0][time]">
                                                                <span class="text-danger cert_end_date_error"
                                                                    style="font-size: 12px;"></span>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-4">
                                                            <div class="form-group form-input">
                                                                <label class="form-label require">Auditor</label>
                                                                <select name="auditplans[0][auditor][]" id="auditor"
                                                                    class="form-control select2" multiple
                                                                    style="width: 100%">
                                                                    <option value="">Select Auditor</option>
                                                                </select>
                                                                <span class="text-danger auditor_error"
                                                                    style="font-size: 12px;"></span>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-4">
                                                            <div class="form-group form-input">
                                                                <label class="form-label require">Lead Auditor</label>
                                                                <select name="auditplans[0][lead_auditor]"
                                                                    id="lead_auditor" class=" form-control select2"
                                                                    style="width: 100%">
                                                                    <option value="">Select Lead Auditor</option>
                                                                </select>
                                                                <span class="text-danger lead_auditor_error"
                                                                    style="font-size: 12px;"></span>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-4">
                                                            <div class="form-group form-input">
                                                                <label class="form-label require">Auditee</label>
                                                                <select name="auditplans[0][auditee][]" id="auditee"
                                                                    class="form-control select2" multiple
                                                                    style="width: 100%">
                                                                    <option value="">Select Auditee</option>
                                                                </select>
                                                                <span class="text-danger auditee_error"
                                                                    style="font-size: 12px;"></span>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-4">
                                                            <div class="form-group form-input">
                                                                <label class="form-label require">Lead Auditee</label>
                                                                <select name="auditplans[0][lead_auditee]"
                                                                    id="lead_auditee" class=" form-control select2"
                                                                    style="width: 100%">
                                                                    <option value="">Select Lead Auditee</option>
                                                                </select>
                                                                <span class="text-danger lead_auditee_error"
                                                                    style="font-size: 12px;"></span>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-12 m-b-5">
                                                            <label>Comment</label>
                                                            <textarea cols="5" rows="2" class="form-control comment" name="auditplans[0][comment]" id="comment"></textarea>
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
                                                    <button type="button" id="drafted" attr_drft="0"
                                                        class="btn btn-info"><?php echo e(__('common.draft')); ?></button>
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
    </div>
    </div>
    </div>
<?php $__env->stopSection(); ?>
<?php $__env->startPush('script'); ?>
    <script type="text/javascript" nonce="projectcab">
        CKEDITOR.replace('scope', {
            toolbar: [{
                    name: 'basicstyles',
                    items: ['Bold', 'Italic', 'Underline', 'Strike', 'RemoveFormat', 'Subscript', 'Superscript']
                },
                {
                    name: 'paragraph',
                    items: ['NumberedList', 'BulletedList']
                },
                {
                    name: 'colors',
                    items: ['TextColor', ]
                }
            ]
        });
        CKEDITOR.replace('objective', {
            toolbar: [{
                    name: 'basicstyles',
                    items: ['Bold', 'Italic', 'Underline', 'Strike', 'RemoveFormat', 'Subscript', 'Superscript']
                },
                {
                    name: 'paragraph',
                    items: ['NumberedList', 'BulletedList']
                },
                {
                    name: 'colors',
                    items: ['TextColor', ]
                }
            ]
        });
        CKEDITOR.replace('criteria', {
            toolbar: [{
                    name: 'basicstyles',
                    items: ['Bold', 'Italic', 'Underline', 'Strike', 'RemoveFormat', 'Subscript', 'Superscript']
                },
                {
                    name: 'paragraph',
                    items: ['NumberedList', 'BulletedList']
                },
                {
                    name: 'colors',
                    items: ['TextColor', ]
                }
            ]
        });
        $(document).on('change', '#cont_company', function() {
            var companyId = $(this).val();
            if (companyId) {
                $.ajax({
                    url: "<?php echo e(admin_url('location/ajax-list')); ?>/" + companyId + "/0",
                    type: 'GET',
                    dataType: 'json',
                    success: function(data) {
                        $('#cont_location').empty().append('<option value="">Select Location</option>');
                        $.each(data, function(key, value) {
                            $('#cont_location').append('<option value="' + value.id + '">' +
                                value
                                .name + '</option>');
                        });
                        $('#cont_location').trigger('change.');
                    },
                    error: function(xhr) {
                        alert('Error fetching locations. Please try again.');
                    }
                });
            } else {
                $('#cont_location').empty().append('<option value="">Select Location</option>');
                $('#cont_location').trigger('change.');
            }
        });
        $(document).on('change', '#cont_location', function() {
            var locationId = $(this).val();
            if (locationId) {
                $.ajax({
                    url: "<?php echo e(admin_url('unit/ajax-list')); ?>/" + locationId + "/0",
                    type: 'GET',
                    dataType: 'json',
                    success: function(data) {
                        $('#cont_unit').empty().append('<option value="">Select Unit</option>');
                        $.each(data, function(key, value) {
                            $('#cont_unit').append('<option value="' + value.id + '">' + value
                                .name + '</option>');
                        });
                        $('#cont_unit').trigger('change.');
                    },
                    error: function(xhr) {
                        alert('Error fetching unit. Please try again.');
                    }
                });
            } else {
                $('#cont_unit').empty().append('<option value="">Select Unit</option>');
                $('#cont_unit').trigger('change.');
            }
        });
        $(document).on('change', '#cont_unit', function() {
            var departmentId = $(this).val();
            if (departmentId) {
                $.ajax({
                    url: "<?php echo e(admin_url('department/ajax-list')); ?>/" + departmentId + "/0",
                    type: 'GET',
                    dataType: 'json',
                    success: function(data) {
                        $('#cont_dept').empty().append(
                            '<option value="">Select Department</option>');
                        $.each(data, function(key, value) {
                            $('#cont_dept').append('<option value="' + value.id + '">' +
                                value
                                .name + '</option>');
                        });
                        $('#cont_dept').trigger('change.');
                    },
                    error: function(xhr) {
                        alert('Error fetching Department. Please try again.');
                    }
                });
            } else {
                $('#cont_dept').empty().append('<option value="">Select Department</option>');
                $('#cont_dept').trigger('change.');
            }
        });
        $('#cont_dept').on('change', function() {
            var selected = $(this).val();
            getEmployee(selected);
        });
        $('#cont_dept').on('change', function() {
            var selected = $(this).val();
            getEmployee(selected);
        });

        function getEmployee(deptIds) {
            var url = "<?php echo e(route('project_management.getmultemp')); ?>";

            $.ajax({
                type: 'GET',
                url: url,
                data: {
                    empIds: deptIds,
                    _token: '<?php echo e(csrf_token()); ?>'
                },
                traditional: true,
                success: function(response) {

                    var $auditorSelect = $('#auditor');
                    $auditorSelect.empty().append('<option value="">Select Auditor</option>');

                    $.each(response.result, function(index, employee) {
                        $auditorSelect.append($('<option>', {
                            value: employee.user_id,
                            text: employee.emp_name
                        }));
                    });

                    var $auditeeSelect = $('#auditee');
                    $auditeeSelect.empty().append('<option value="">Select Auditee</option>');

                    $.each(response.result, function(index, employee) {
                        $auditeeSelect.append($('<option>', {
                            value: employee.user_id,
                            text: employee.emp_name
                        }));
                    });

                    $auditorSelect.trigger('change');
                    $auditeeSelect.trigger('change');
                },
                error: function() {
                    console.log("Error fetching employee list");
                }
            });
        }

        document.addEventListener('DOMContentLoaded', function() {
            const startDateInput = document.getElementById('cert_start_date');
            const endDateInput = document.getElementById('cert_end_date');
            startDateInput.addEventListener('change', function() {
                const startDate = new Date(startDateInput.value);
                if (!isNaN(startDate)) {
                    startDate.setDate(startDate.getDate() + 1);
                    const nextDay = startDate.toISOString().split('T')[0];
                    endDateInput.setAttribute('min', nextDay);
                }
            });
        });
        $('.clockpicker').clockpicker({
            autoclose: true
        });
        $(document).ready(function() {
            $('#auditor').on('change', function() {
                let selectedOptions = $(this).find('option:selected');
                let $leadAuditor = $('#lead_auditor');
                $leadAuditor.empty().append('<option value="">Select Lead Auditor</option>');
                selectedOptions.each(function() {
                    let val = $(this).val();
                    let text = $(this).data('name') || $(this).text();
                    if (val) {
                        $leadAuditor.append(`<option value="${val}">${text}</option>`);
                    }
                });
            });
            $('#auditee').on('change', function() {
                let selectedOptions = $(this).find('option:selected');
                let $leadAuditee = $('#lead_auditee');
                $leadAuditee.empty().append('<option value="">Select Lead Auditee</option>');
                selectedOptions.each(function() {
                    let val = $(this).val();
                    let text = $(this).data('name') || $(this).text();
                    if (val) {
                        $leadAuditee.append(`<option value="${val}">${text}</option>`);
                    }
                });
            });
        });

        $(document).ready(function() {
            $.validator.addMethod("greaterThanStart", function(value, element, param) {
                let startDate = $(param).val();
                if (!value || !startDate) return true;
                return new Date(value) > new Date(startDate);
            }, "End date must be after start date");

            const baseConfig = {
                ignore: [],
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
                }
            };

            function initializeValidation(isDraft) {
                if ($('#auditadd').data('validator')) {
                    $('#auditadd').validate().destroy();
                    $('#auditadd').off('.validate');
                }
                const rules = {
                    cont_company: {
                        required: true
                    },
                    cont_unit: {
                        required: true
                    },
                    cont_location: {
                        required: true
                    }
                };

                const messages = {
                    cont_company: "Select Company",
                    cont_unit: "Select Unit",
                    cont_location: "Select Location"
                };

                if (!isDraft) {
                    rules["audit_type"] = {
                        required: true
                    };
                    rules["standards"] = {
                        required: true
                    };
                    messages["audit_type"] = "Please select an audit type";
                    messages["standards"] = "Please enter standards";
                    $('[name^="auditplans"]').each(function() {
                        const name = $(this).attr('name');

                        if (name.includes('[department]')) {
                            rules[name] = {
                                required: true
                            };
                            messages[name] = "Please select a department";
                        } else if (name.includes('[start_date]')) {
                            rules[name] = {
                                required: true
                            };
                            messages[name] = "Please enter a start date";
                        } else if (name.includes('[end_date]')) {
                            rules[name] = {
                                required: true
                            };
                            messages[name] = "Please enter an end date";
                        } else if (name.includes('[auditor]')) {
                            rules[name] = {
                                required: true
                            };
                            messages[name] = "Please select an auditor";
                        } else if (name.includes('[lead_auditor]')) {
                            rules[name] = {
                                required: true
                            };
                            messages[name] = "Please select a lead auditor";
                        } else if (name.includes('[auditee]')) {
                            rules[name] = {
                                required: true
                            };
                            messages[name] = "Please select an auditee";
                        } else if (name.includes('[lead_auditee]')) {
                            rules[name] = {
                                required: true
                            };
                            messages[name] = "Please select a lead auditee";
                        }
                    });
                }

                $('#auditadd').validate({
                    ...baseConfig,
                    ignore: [],
                    rules: rules,
                    messages: messages,
                    errorElement: 'div',
                    errorClass: 'invalid-feedback',
                    highlight: function(element) {
                        $(element).addClass('is-invalid');
                    },
                    unhighlight: function(element) {
                        $(element).removeClass('is-invalid');
                    },
                    errorPlacement: function(error, element) {
                        if (element.hasClass('select2-hidden-accessible')) {
                            error.insertAfter(element.next('span.select2'));
                        } else {
                            error.insertAfter(element);
                        }
                    }
                });
            }
            initializeValidation(false);

            $("#drafted").on("click", function(e) {
                e.preventDefault();
                clearValidationErrors();
                initializeValidation(true);
                if ($("#auditadd").valid()) {
                    $("#action_type").val(0);
                    $("#auditadd").submit();
                }
            });

            $(".submit-buttons").on("click", function(e) {
                e.preventDefault();
                clearValidationErrors();
                initializeValidation(false);
                if ($("#auditadd").valid()) {
                    $("#action_type").val(1);
                    $("#auditadd").submit();
                }
            });

            function clearValidationErrors() {
                $('.invalid-feedback').remove();
                $('.is-invalid').removeClass('is-invalid');
            }
        });



        $(document).ready(function() {
            $('.clockpicker').clockpicker({
                autoclose: true
            });
            $('.select2').select2();
            $(document).on('click', '.addMorcerti', function(e) {
                e.preventDefault();

                let locationId = $('#cont_location').val();
                if (!locationId) {
                    alert('Please select a location first');
                    return;
                }

                let i = $('.add-more-count').length;
                let uniqueId = Date.now();
                var departmentOptions = $('#cont_dept').html();

                let newFields = `
                    <div class="audit-operation-group">
                        <div class="row mt-2 competency-row">
                            <hr>
                            <div>
                                <a href="javascript:void(0);"
                                class="remove-btn btn-outline-danger float-end mr-2 shadow-sm d-flex align-items-center justify-content-center"
                                style="border-radius: 2px; padding: 5px 10px; cursor: pointer;">
                                    <i class="fa fa-minus"></i>
                                </a>
                                <span class="btn-outline-primary float-end mr-2 addMorcerti shadow-sm d-flex align-items-center justify-content-center"
                                    style="border-radius: 2px; padding: 5px 10px; cursor: pointer;">
                                    <i class="fa fa-plus"></i>
                                </span>
                            </div>

                            <!-- Department -->
                            <div class="col-md-4 mb-2 add-more-count">
                                <div class="form-group form-input">
                                    <label class="form-label"><?php echo e(__('common.dept_name')); ?></label>
                                    <select name="auditplans[${i}][department]"
                                            id="cont_dept_${uniqueId}"
                                            class="form-control select2 cont-dept" style="width: 100%">
                                        <option value="" selected disabled>Select Department</option>
                                        ${departmentOptions}
                                    </select>
                                    <span class="text-danger cont_dept_error" style="font-size: 12px;"></span>
                                </div>
                            </div>

                            <!-- Start Date -->
                            <div class="col-md-4 mb-2">
                                <div class="form-group form-input">
                                    <label class="form-label"><?php echo e(__('common.start_date')); ?></label>
                                    <input type="date" class="form-control cert_start_date"
                                        name="auditplans[${i}][start_date]"
                                        id="cert_start_date_${uniqueId}">
                                    <span class="text-danger cert_start_date_error" style="font-size: 12px;"></span>
                                </div>
                            </div>

                            <!-- End Date -->
                            <div class="col-md-4 mb-2">
                                <div class="form-group form-input">
                                    <label class="form-label"><?php echo e(__('common.end_date')); ?></label>
                                    <input type="date" class="form-control cert_end_date"
                                        name="auditplans[${i}][end_date]"
                                        id="cert_end_date_${uniqueId}">
                                    <span class="text-danger cert_end_date_error" style="font-size: 12px;"></span>
                                </div>
                            </div>

                            <!-- Time -->
                            <div class="col-md-4 mb-2">
                                <div class="form-group clockpicker" data-autoclose="true">
                                    <label class="form-label">Time</label>
                                    <input type="text" class="form-control" name="auditplans[${i}][time]">
                                    <span class="text-danger cert_end_date_error" style="font-size: 12px;"></span>
                                </div>
                            </div>

                            <!-- Auditor -->
                            <div class="col-md-4 mb-2">
                                <div class="form-group form-input">
                                    <label class="form-label">Auditor</label>
                                    <select name="auditplans[${i}][auditor][]"
                                            id="auditor_${uniqueId}"
                                            class="form-control select2 auditor-select"
                                            multiple style="width: 100%">
                                        <option value="">Select Auditor</option>
                                    </select>
                                    <span class="text-danger auditor_error" style="font-size: 12px;"></span>
                                </div>
                            </div>

                            <!-- Lead Auditor -->
                            <div class="col-md-4 mb-2">
                                <div class="form-group form-input">
                                    <label class="form-label">Lead Auditor</label>
                                    <select name="auditplans[${i}][lead_auditor]"
                                            class="form-control select2 lead-auditor-select" style="width: 100%">
                                        <option value="">Select Lead Auditor</option>
                                    </select>
                                    <span class="text-danger lead_auditor_error" style="font-size: 12px;"></span>
                                </div>
                            </div>

                            <!-- Auditee -->
                            <div class="col-md-4 mb-2">
                                <div class="form-group form-input">
                                    <label class="form-label">Auditee</label>
                                    <select name="auditplans[${i}][auditee][]"
                                            class="form-control select2 auditee-select" multiple style="width: 100%">
                                        <option value="">Select Auditee</option>
                                    </select>
                                    <span class="text-danger auditee_error" style="font-size: 12px;"></span>
                                </div>
                            </div>

                            <!-- Lead Auditee -->
                            <div class="col-md-4 mb-2">
                                <div class="form-group form-input">
                                    <label class="form-label">Lead Auditee</label>
                                    <select name="auditplans[${i}][lead_auditee]"
                                            class="form-control select2 lead-auditee-select" style="width: 100%">
                                        <option value="">Select Lead Auditee</option>
                                    </select>
                                    <span class="text-danger lead_auditee_error" style="font-size: 12px;"></span>
                                </div>
                            </div>

                            <!-- Comment -->
                            <div class="col-md-12 m-b-5">
                                <label>Comment</label>
                                <textarea cols="5" rows="2" class="form-control comment"
                                        name="auditplans[${i}][comment]"></textarea>
                            </div>
                        </div>
                    </div>`;

                $('#audit-operation-container').append(newFields);

                $('.select2').select2();
                $('.clockpicker').clockpicker({
                    autoclose: true
                });

                i++;
            });

            $(document).on('change', '.cont-dept', function() {
                var deptId = $(this).val();
                var $group = $(this).closest('.audit-operation-group');

                var $auditorSelect = $group.find('.auditor-select');
                var $auditeeSelect = $group.find('.auditee-select');
                var $leadAuditorSelect = $group.find('.lead-auditor-select');
                var $leadAuditeeSelect = $group.find('.lead-auditee-select');

                // Clear all first
                $auditorSelect.empty().append('<option value="">Select Auditor</option>').trigger('change');
                $auditeeSelect.empty().append('<option value="">Select Auditee</option>').trigger('change');
                $leadAuditorSelect.empty().append('<option value="">Select Lead Auditor</option>').trigger(
                    'change');
                $leadAuditeeSelect.empty().append('<option value="">Select Lead Auditee</option>').trigger(
                    'change');

                if (!deptId) return;

                // Fetch employees for selected department
                $.ajax({
                    type: 'GET',
                    url: "<?php echo e(route('project_management.getmultemp')); ?>",
                    data: {
                        empIds: deptId,
                        _token: '<?php echo e(csrf_token()); ?>'
                    },
                    success: function(response) {
                        // Populate Auditor
                        $.each(response.result, function(index, employee) {
                            $auditorSelect.append($('<option>', {
                                value: employee.user_id,
                                text: employee.emp_name
                            }));
                        });

                        // Populate Auditee
                        $.each(response.result, function(index, employee) {
                            $auditeeSelect.append($('<option>', {
                                value: employee.user_id,
                                text: employee.emp_name
                            }));
                        });

                        $auditorSelect.trigger('change');
                        $auditeeSelect.trigger('change');
                    },
                    error: function() {
                        console.log("Error fetching employee list");
                    }
                });
            });

            $(document).on('change', '.auditor-select', function() {
                var $group = $(this).closest('.audit-operation-group');
                var $leadAuditorSelect = $group.find('.lead-auditor-select');

                // Reset Lead Auditor
                $leadAuditorSelect.empty().append('<option value="">Select Lead Auditor</option>');

                // Populate only from selected Auditor(s)
                var selectedAuditors = $(this).val() || [];
                if (selectedAuditors.length === 0) return;

                $(this).find('option:selected').each(function() {
                    $leadAuditorSelect.append($('<option>', {
                        value: $(this).val(),
                        text: $(this).text()
                    }));
                });
            });

            $(document).on('change', '.auditee-select', function() {
                var $group = $(this).closest('.audit-operation-group');
                var $leadAuditeeSelect = $group.find('.lead-auditee-select');

                // Reset Lead Auditee
                $leadAuditeeSelect.empty().append('<option value="">Select Lead Auditee</option>');

                // Populate only from selected Auditee(s)
                var selectedAuditees = $(this).val() || [];
                if (selectedAuditees.length === 0) return;

                $(this).find('option:selected').each(function() {
                    $leadAuditeeSelect.append($('<option>', {
                        value: $(this).val(),
                        text: $(this).text()
                    }));
                });
            });

            $(document).on('click', '.removeCertinew', function() {
                if ($('.audit-operation-group').length > 1) {
                    $(this).closest('.audit-operation-group').remove();
                } else {
                    alert('You need to have at least one audit operation.');
                }
            });

            $(document).on('click', '.remove-btn', function(e) {
                e.preventDefault();
                $(this).closest('.competency-row').remove();
            });
        });

        function bindDateValidationForRow($row) {
            let $startDateInput = $row.find('.cert_start_date');
            let $endDateInput = $row.find('.cert_end_date');

            $startDateInput.on('change', function() {
                let startDate = new Date($startDateInput.val());

                if (!isNaN(startDate)) {
                    startDate.setDate(startDate.getDate() + 1);
                    let nextDay = startDate.toISOString().split('T')[0];
                    $endDateInput.attr('min', nextDay);
                    if ($endDateInput.val() && $endDateInput.val() < nextDay) {
                        $endDateInput.val('');
                    }
                }
            });
        }

        $(document).ready(function() {
            $(document).on('click', '.addMorcerti', function() {
                setTimeout(function() {
                    let $newRow = $('.audit-operation-group').last();
                    bindDateValidationForRow($newRow);
                }, 200);
            });
        });
    </script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('admin.layouts.layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp8.2\htdocs\NeoEHS_Laravel_Complete_Pack\resources\views\audit_management\audit\add.blade.php ENDPATH**/ ?>