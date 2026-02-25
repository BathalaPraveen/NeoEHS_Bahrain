<?php $__env->startSection('title', 'Vendor Edit'); ?>
<?php $__env->startSection('pageurl', admin_url('waste_vendor/list')); ?>
<?php $__env->startSection('content'); ?>
    <style>
        .require::after {
            content: ' *';
            color: red;
        }

        .mb-3 {
            margin-bottom: 1.5rem !important;
        }

        .fa {
            color: #fff !important;
            font-size: 10px;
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
                            <li class="breadcrumb-item" aria-current="page">Waste Management</li>
                            <li class="breadcrumb-item" aria-current="page">Sub Catergory</li>
                            <li class="breadcrumb-item active" aria-current="page">Sub Catergory Add</li>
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
                                            <h5 class="card-title">Edit Vendor</h5>
                                        </div>
                                        <div class="ms-auto">
                                            <?php if (isset($component)) { $__componentOriginalac7f69088198ba705a69e62a8d0c30a0 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalac7f69088198ba705a69e62a8d0c30a0 = $attributes; } ?>
<?php $component = App\View\Components\ButtonBack::resolve(['href' => ''.e(admin_url('waste_vendor/list')).''] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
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
                                    <form method="POST" id="observationadd"
                                        action="<?php echo e(admin_url('waste_vendor/edit/submit')); ?>" enctype="multipart/form-data">
                                        <?php echo csrf_field(); ?>
                                        <div class="row">
                                            <div>
                                                <div class="row g-3 border rounded m-2 p-2 pb-4 ">
                                                    <label for="" class="fw-bold p-2 bg-primary"
                                                        style="color:white; font-size:18px;" id="card-header-box">Reporter
                                                        Details</label>
                                                    <div class="col-md-4">
                                                        <div class="form-group form-input">
                                                            <label class="form-label">Reporter Name</label>
                                                            <input type="text" readonly name="obs_reporter"
                                                                id='obs_reporter' class="form-control"
                                                                value="<?php echo e($username); ?>">
                                                        </div>
                                                        <input type="hidden" name="atar_report_id" id="atar_report_id"
                                                            value=<?php echo e($user_id); ?>>
                                                    </div>
                                                    <div class="col-md-4">
                                                        <div class="form-group form-input">
                                                            <label class="form-label"><?php echo e(__('common.des_name')); ?></label>
                                                            <input type="text" readonly name="DES_NAME" id='DES_NAME'
                                                                class="form-control" value="<?php echo e($Designation); ?>">
                                                        </div>
                                                    </div>
                                                    <input type="hidden" name="atar_desg_id" id="atar_desg_id"
                                                        value=<?php echo e($Desig_id); ?>>
                                                    <div class="col-md-4">
                                                        <div class="form-group form-input">
                                                            <label class="form-label">Reported Date and Time</label>
                                                            <input type="text" readonly name="atar_report_datetime"
                                                                id='obs_reporter' class="form-control"
                                                                value="<?php echo e(DisplayDatetimeformat($currentDateTime)); ?>">
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div>
                                                <div class="row g-3 border rounded m-2 p-2 pb-4 ">
                                                    <label for="" class="fw-bold p-2 bg-primary"
                                                        style=" color:white; font-size:18px;" id="card-header-box">Operating
                                                        Management Details</label>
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
                                                                        <?php if($vendorData->vendor_comp_id == $list->id): ?> selected <?php endif; ?>>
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
                                                <div class="row g-3 border rounded m-2 p-2 pb-4 ">
                                                    <label for="" class="fw-bold p-2 bg-primary"
                                                        style="color:white; font-size:18px;" id="card-header-box">
                                                        Vendor Details
                                                    </label>
                                                    <div class="col-md-4">
                                                        <div class="form-group form-input">
                                                            <label class="form-label require">Vendor Name</label>
                                                            <input type="text" class="form-control" id="vendorName"
                                                                value="<?php echo e($vendorData->vendor_name ?? '-'); ?>"
                                                                name="vendor_name" required>
                                                        </div>
                                                    </div>
                                                    <input type="hidden" name="vendor_auto_id" id="vendor_auto_id"
                                                        value=<?php echo e(encryptId($vendorData->vendor_auto_id) ?? '-'); ?>>
                                                    <div class="col-md-4">
                                                        <div class="form-group form-input">
                                                            <label class="form-label require">Vendor Category</label>
                                                            <select name="main_category_id" id="mainCategory"
                                                                class="form-control select2" style="width: 100%">
                                                                <option value="">Choose Category</option>
                                                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $mainCategories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                                                                    <option value="<?php echo e($category->was_main_cat_id); ?>"
                                                                        <?php if(!empty($vendorData) && encryptId($category->was_main_cat_id) == encryptId($vendorData->vendor_category_id)): ?> selected <?php endif; ?>>
                                                                        <?php echo e($category->was_main_cat_name); ?>

                                                                    </option>
                                                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                                            </select>
                                                            <span class="text-danger cont_company_error"
                                                                style="font-size: 12px;"></span>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-4">
                                                        <label for="contactPerson" class="form-label">Contact
                                                            Person</label>
                                                        <input type="text" class="form-control" id="contactPerson"
                                                            name="contact_person"
                                                            value="<?php echo e($vendorData->vendor_contact_person ?? '-'); ?>">
                                                    </div>
                                                    <div class="col-md-4">
                                                        <label for="telephone" class="form-label">Telephone Number</label>
                                                        <input type="tel" class="form-control" id="telephone"
                                                            name="telephone"
                                                            value="<?php echo e($vendorData->vendor_tel_num ?? '-'); ?>">
                                                    </div>
                                                    <div class="col-md-4">
                                                        <label for="address1" class="form-label">Address 1</label>
                                                        <input type="text" class="form-control" id="address1"
                                                            name="address_1"
                                                            value="<?php echo e($vendorData->vendor_addr1 ?? '-'); ?>">
                                                    </div>
                                                    <div class="col-md-4">
                                                        <label for="address2" class="form-label">Address 2</label>
                                                        <input type="text" class="form-control" id="address2"
                                                            name="address_2"
                                                            value="<?php echo e($vendorData->vendor_addr2 ?? '-'); ?>">
                                                    </div>
                                                    <div class="col-md-4">
                                                        <label for="city" class="form-label">City</label>
                                                        <input type="text" class="form-control" id="city"
                                                            name="city" value="<?php echo e($vendorData->vendor_city ?? '-'); ?>">
                                                    </div>
                                                    <div class="col-md-4">
                                                        <label for="state" class="form-label">State</label>
                                                        <input type="text" class="form-control" id="state"
                                                            name="state"
                                                            value="<?php echo e($vendorData->vendor_state ?? '-'); ?>">
                                                    </div>
                                                    <div class="col-md-4">
                                                        <label for="country" class="form-label">Country</label>
                                                        <input type="text" class="form-control" id="country"
                                                            name="country"
                                                            value="<?php echo e($vendorData->vendor_country ?? '-'); ?>">
                                                    </div>
                                                    <div class="col-md-4">
                                                        <label for="zipcode" class="form-label">Zipcode</label>
                                                        <input type="text" class="form-control" id="zipcode"
                                                            name="zipcode"
                                                            value="<?php echo e($vendorData->vendor_zipcode ?? '-'); ?>">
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
                                            </div>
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
        $(document).ready(function() {
            var initialCompanyId = $('#cont_company').val();
            var preselectedLocationId = "<?php echo e(encryptId($vendorData->vendor_spec_loc_id) ?? '0'); ?>";
            var preselectedUnitId = "<?php echo e(encryptId($vendorData->vendor_loc_id) ?? '0'); ?>";
            var preselectedDepartmentId = "<?php echo e(encryptId($vendorData->vendor_dept_id) ?? '0'); ?>";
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

            function fetchLocations(cont_company, preselectedLocationId, callback) {
                if (cont_company) {
                    $.ajax({
                        url: "<?php echo e(admin_url('location/ajax-list/')); ?>" + cont_company + '/' +
                            preselectedLocationId,
                        type: 'GET',
                        dataType: 'json',
                        success: function(data) {
                            console.log("Fetched Locations:", data);
                            console.log("Preselected Location ID:", preselectedLocationId);
                            $('#cont_location').empty().append(
                                '<option value="">Select Location</option>');
                            $.each(data, function(key, value) {
                                console.log("Comparing:", value.id, "with",
                                    preselectedLocationId);
                                var selected = (String(value.id).trim() === String(
                                    preselectedLocationId).trim()) ? 'selected' : '';
                                console.log("Result:", selected);
                                $('#cont_location').append('<option value="' + value.id + '" ' +
                                    selected + '>' + value.name + '</option>');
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
                        url: "<?php echo e(admin_url('unit/ajax-list/')); ?>" + cont_location + '/' +
                            preselectedUnitId,
                        type: 'GET',
                        dataType: 'json',
                        success: function(data) {
                            $('#cont_unit').empty().append('<option value="">Select Unit</option>');
                            $.each(data, function(key, value) {
                                var selected = (value.id == preselectedUnitId) ? 'selected' :
                                    '';
                                $('#cont_unit').append('<option value="' + value.id + '" ' +
                                    selected + '>' + value.name + '</option>');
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
                                var selected = (value.id == preselectedDepartmentId) ?
                                    'selected' : '';
                                $('#cont_dept').append('<option value="' + value.id + '" ' +
                                    selected + '>' + value.name + '</option>');
                            });
                            if (callback) callback();
                        }
                    });
                } else {
                    $('#cont_dept').empty().append('<option value="">Select Department</option>');
                }
            }
        });
        $.validator.setDefaults({
            ignore: []
        });
        $(document).ready(function() {
            function validateFieldGroup(selector, errorMessage) {
                let isValid = true;
                $(selector).each(function() {
                    let field = $(this);
                    let errorSpan = field.closest('.form-group').find('.useeafterfix_error');
                    errorSpan.text('');
                    field.removeClass('invalid-input');
                    if (!field.val()) {
                        errorSpan.text(errorMessage);
                        field.addClass('invalid-input');
                        isValid = false;
                    }
                });
                return isValid;
            }
            $(document).on('change', '.useeafterfix', function() {
                if ($("#action_type").val() == 1) {
                    validateFieldGroup('.useeafterfix', 'Image is required');
                }
            });

            function initializeValidation(isDraft) {
                $('#observationadd').validate({
                    ignore: [],
                    rules: {
                        legal_comp_title: {
                            required: !isDraft
                        },
                        legal_comp_freq: {
                            required: !isDraft
                        },
                        legal_comp_type: {
                            required: !isDraft
                        },
                        cont_company: {
                            required: true
                        },
                        cont_location: {
                            required: true
                        },
                        cont_unit: {
                            required: true
                        },
                        cont_dept: {
                            required: true
                        },
                        main_category_id: {
                            required: true
                        },
                        atar_desc: {
                            required: function() {
                                if (isDraft) return false;
                                return CKEDITOR.instances['atar_desc'].getData().trim() === '';
                            },
                            minlength: isDraft ? 0 : 5,
                            maxlength: 600,
                        },
                        "useeafterfix[]": {
                            required: !isDraft
                        }
                    },
                    messages: {
                        legal_comp_title: {
                            required: "Select Title"
                        },
                        cont_company: {
                            required: "Select Company"
                        },
                        cont_location: {
                            required: "Select Location"
                        },
                        cont_unit: {
                            required: "Select Unit"
                        },
                        cont_dept: {
                            required: "Select Department"
                        },
                        main_category_id: {
                            required: "Select Main Category"
                        },
                        atar_desc: {
                            required: "Compliance Description is Required",
                            minlength: "Minimum 5 characters required",
                            maxlength: "Maximum 600 characters allowed",
                        },
                        "useeafterfix[]": {
                            required: ""
                        }
                    },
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
                    invalidHandler: function() {
                        if (!isDraft) {
                            validateFieldGroup('.useeafterfix', 'Image is required');
                        }
                    },
                    submitHandler: function(form) {
                        if (!isDraft) { // Only validate images for submit
                            let fileValid = validateFieldGroup('.useeafterfix', 'Image is required');
                            if (!fileValid) return false;
                        }
                        for (instance in CKEDITOR.instances) {
                            CKEDITOR.instances[instance].updateElement();
                        }
                        form.submit();
                    },
                });
                CKEDITOR.instances['atar_desc'].on('change', function() {
                    $('#atar_desc').valid();
                });
            }
            initializeValidation(false);
            $("#drafted, .submit").on("click", function(e) {
                e.preventDefault();
                let actionType = $(this).attr("id") === "drafted" ? 0 : 1;
                $("#action_type").val(actionType);
                $('#observationadd').validate().destroy();
                initializeValidation(actionType === 0);
                let isValid = $("#observationadd").valid();
                if (actionType === 1) {
                    isValid = isValid && validateFieldGroup('.useeafterfix', 'Image is required');
                }
                if (isValid) {
                    $("#observationadd").submit();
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
                                        <input type="file" name="useeafterfix[]" class="form-control useeafterfix" accept="image/*,application/pdf"><br>
                                        <span class="text-danger useeafterfix_error" style="font-size: 12px;"></span>
                                    </span>
                                </div>
                            </div>
                            <span class="error fileuploaderror"></span>
                        </div>
                    </div>
                `;
                $('.competency-details .row').append(newFields);
                $(".useeafterfix").last().rules("add", {
                    required: true,
                    messages: {
                        required: ""
                    }
                });
            });
            $(document).on('click', '.removeCertinew', function() {
                $(this).closest('.col-sm-4').remove();
            });
        });
    </script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('admin.layouts.layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp8.2\htdocs\NeoEHS_Laravel_Complete_Pack\resources\views\waste_management\waste_vendor\edit.blade.php ENDPATH**/ ?>