<?php $__env->startSection('title', 'Visitor Registration'); ?>
<?php $__env->startSection('pageurl', admin_url('learning-management/learning-form/visitors-registration/edit')); ?>

<?php $__env->startSection('content'); ?>
    <?php $__env->startPush('style'); ?>
        <style>
            .require::after {
                content: ' *';
                color: red;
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
                            <li class="breadcrumb-item" aria-current="page">Learning Management</li>
                            <li class="breadcrumb-item" aria-current="page">Learning Form </li>
                            <li class="breadcrumb-item active" aria-current="page">Edit
                            </li>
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
                                            <h5 class="card-title">Quiz</h5>
                                        </div>
                                        <div class="ms-auto">

                                            <?php if (isset($component)) { $__componentOriginalac7f69088198ba705a69e62a8d0c30a0 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalac7f69088198ba705a69e62a8d0c30a0 = $attributes; } ?>
<?php $component = App\View\Components\ButtonBack::resolve(['href' => ''.e(admin_url('learning-management/learning-form/visitors-registration/list')).''] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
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
                                <form id="quiz_emp_details" novalidate method="POST"
                                    action="<?php echo e(admin_url('learning-management/learning-form/visitors-registration/edit/submit')); ?>"
                                    enctype="multipart/form-data" autocomplete="off">

                                    <div class="p-4 border rounded">
                                        <div class="row g-3">
                                            <?php echo csrf_field(); ?>
                                            <input type="hidden" name="id" id="id"
                                                value="<?php echo e(encryptId($visitor_details->id)); ?>">

                                            <div class="col-12"
                                                style="background-color:rgb(82, 101, 211); padding: 12px; color:white; margin:5px;">
                                                <h5 class="mb-0">Registration of Visitor</h5>
                                            </div>

                                            <div class="col-md-4 form-input">
                                                <label for="visitor_auto_id" class="form-label require">Visitor
                                                    Id</label>
                                                <input type="text" name="visitor_auto_id" class="form-control"
                                                    id="visitor_auto_id" value="<?php echo e($visitor_details->visitor_auto_id); ?>"
                                                    readonly required>
                                            </div>


                                            <div class="col-md-4 form-input">
                                                <label for="visitor_company_name" class="form-label require">Company
                                                    Name</label>
                                                <input type="text" name="visitor_company_name" class="form-control"
                                                    id="visitor_company_name" value="<?php echo e($visitor_details->company_name); ?>">
                                            </div>

                                            <div class="col-md-4 form-input">
                                                <label for="visitor_fname" class="form-label require">Visitor First
                                                    Name</label>
                                                <input type="text" name="visitor_fname" class="form-control"
                                                    id="visitor_fname" value="<?php echo e($users->first_name); ?>">
                                            </div>

                                            <div class="col-md-4 form-input">
                                                <label for="visitor_lname" class="form-label require">Visitor Last
                                                    Name</label>
                                                <input type="text" name="visitor_lname" class="form-control"
                                                    id="visitor_lname" value="<?php echo e($users->last_name); ?>">
                                            </div>

                                            <div class="col-md-4 form-input">
                                                <label for="email_id" class="form-label require">Email ID</label>
                                                <input type="text" name="email_id" class="form-control" id="email_id"
                                                    value="<?php echo e($visitor_details->email_id); ?>">
                                            </div>

                                            <div class="col-md-4 form-input">
                                                <label for="phone_number" class="form-label require">Phone Number</label>
                                                <input type="text" name="phone_number" class="form-control"
                                                    id="phone_number" value="<?php echo e($visitor_details->phone_number); ?>">
                                            </div>

                                            <div class="col-md-4 form-input">
                                                <label for="bu_id" class="form-label require">Business Unit</label>
                                                <select name="bu_id" class="form-control select2" id="bu_id" required>
                                                    <option value="" disabled>Select Business Unit</option>
                                                    <option value="<?php echo e(encryptId(1)); ?>"
                                                        <?php echo e(1 == old('business_unit', $visitor_details->business_unit ?? '') ? 'selected' : ''); ?>>
                                                        Rapid Rail
                                                    </option>
                                                    <option value="<?php echo e(encryptId(2)); ?>"
                                                        <?php echo e(2 == old('business_unit', $visitor_details->business_unit ?? '') ? 'selected' : ''); ?>>
                                                        Rapid Bus
                                                    </option>
                                                    <option value="<?php echo e(encryptId(3)); ?>"
                                                        <?php echo e(3 == old('business_unit', $visitor_details->business_unit ?? '') ? 'selected' : ''); ?>>
                                                        Prasarana Malaysia Berhad
                                                    </option>
                                                </select>
                                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['bu_id'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                                    <div class="text-danger"><?php echo e($message); ?></div>
                                                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                            </div>



                                            <div class="col-md-4 form-input d-none" id="lineContainer">
                                                <label for="safety_brief_line_id" class="form-label require">Line</label>
                                                <select name="safety_brief_line_id" class="form-control select2"
                                                    id="safety_brief_line_id" required>
                                                    <option value="" selected>Select Line</option>
                                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $lines; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $line): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                                                        <option value="<?php echo e(encryptId($line->id)); ?>"
                                                            <?php if($line->id == $visitor_details->line_id): ?> selected <?php endif; ?>>
                                                            <?php echo e(getLineNamebyId($line->id)); ?>

                                                        </option>
                                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                                </select>
                                            </div>

                                            <div class="col-md-4 form-input d-none" id="typeContainer">
                                                <label class="form-label require">Type Name</label>
                                                <select name="type_id" id="type_id" class="form-control select2">
                                                    <option value="">Select Type Name</option>
                                                </select>
                                            </div>

                                            <div class="col-md-4 form-input d-none" id="subLocationContainer">
                                                <label class="form-label require">Sub Location Name</label>
                                                <select name="sub_location_name" id="sub_location_name"
                                                    class="form-control select2">
                                                    <option value="">Select Sub Location Name</option>
                                                </select>
                                            </div>

                                            <div class="col-md-4 form-input">
                                                <label for="purpose_of_visit" class="form-label require">Purpose of
                                                    Visit</label>
                                                <input type="text" name="purpose_of_visit" class="form-control"
                                                    id="purpose_of_visit"
                                                    value="<?php echo e($visitor_details->purpose_of_visit); ?>">
                                            </div>

                                            <div class="col-md-12 form-input">
                                                <label class="form-label require d-block">ID Type</label>

                                                <div class="form-check form-check-inline">
                                                    <input class="form-check-input id_type" type="radio"
                                                        value="<?php echo e(encryptId(1)); ?>" id="id_type_ic" name="id_type"
                                                        <?php echo e(isset($visitor_details->ic_number) && $visitor_details->ic_number != null ? 'checked' : ''); ?>>
                                                    <label class="form-check-label" for="id_type_ic">IC</label>
                                                </div>

                                                <div class="form-check form-check-inline">
                                                    <input class="form-check-input id_type" type="radio"
                                                        value="<?php echo e(encryptId(2)); ?>" id="id_type_passport" name="id_type"
                                                        <?php echo e(isset($visitor_details->passport_number) && $visitor_details->passport_number != null ? 'checked' : ''); ?>>
                                                    <label class="form-check-label"
                                                        for="id_type_passport">Passport</label>
                                                </div>

                                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['id_type'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                                    <div class="text-danger"><?php echo e($message); ?></div>
                                                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                            </div>


                                            <div class="col-md-4 d-none form-input" id="ic_num">
                                                <label for="ic_number" class="form-label require">IC Number</label>
                                                <input type="text" name="ic_number" class="form-control"
                                                    id="ic_number" value="<?php echo e($visitor_details->ic_number); ?>">
                                            </div>

                                            <div class="col-md-4 d-none form-input" id="passport_num">
                                                <label for="passport_number" class="form-label require">Passport
                                                    Number</label>
                                                <input type="text" name="passport_number" class="form-control"
                                                    id="passport_number" value="<?php echo e($visitor_details->passport_number); ?>">
                                            </div>

                                        </div>
                                    </div>


                                    <div class="row card-bottom d-flex">
                                        <div class="col-12 mt-2 mb-3 text-end">
                                            <hr>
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
Register <?php echo $__env->renderComponent(); ?>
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
            <!--end row-->
        </div>
    </div>

<?php $__env->stopSection(); ?>

<?php $__env->startPush('script'); ?>
    <script type="text/javascript" nonce="projectcab">
        $(document).ready(function() {
            // Custom method for Malaysian IC format
            $.validator.addMethod("malaysianIC", function(value, element) {
                return this.optional(element) || /^[0-9]{6}-[0-9]{2}-[0-9]{4}$/.test(value);
            }, "Enter valid Malaysian IC (e.g., 900101-01-1234)");

            // Custom method for passport format
            $.validator.addMethod("passportFormat", function(value, element) {
                return this.optional(element) || /^[A-Za-z0-9]{6,20}$/.test(value);
            }, "Enter valid passport number (6-20 alphanumeric characters)");

            $('#quiz_emp_details').validate({
                rules: {
                    visitor_company_name: {
                        required: true,
                        minlength: 3,
                        maxlength: 100,
                    },
                    visitor_fname: {
                        required: true,
                        minlength: 3,
                        maxlength: 100,
                    },
                    visitor_lname: {
                        required: true,
                        minlength: 1,
                        maxlength: 100,
                    },
                    purpose_of_visit: {
                        required: true,
                        minlength: 3,
                        maxlength: 100,
                    },
                    email_id: {
                        required: true,
                        email: true,
                        remote: {
                            url: '<?php echo e(admin_url('learning-management/learning-form/visitors-registration/uniquecheckemailid')); ?>',
                            type: 'post',
                            data: {
                                _token: "<?php echo e(csrf_token()); ?>",
                                email_id: function() {
                                    return $('#email_id').val();
                                },
                                id: function() {
                                    return $('#id').val();
                                }
                            }
                        }
                    },
                    phone_number: {
                        required: true,
                        digits: true,
                        minlength: 10,
                        maxlength: 15,
                        remote: {
                            url: '<?php echo e(admin_url('learning-management/learning-form/visitors-registration/uniquecheckphnno')); ?>',
                            type: 'post',
                            data: {
                                _token: "<?php echo e(csrf_token()); ?>",
                                phone_number: function() {
                                    return $('#phone_number').val();
                                },
                                id: function() {
                                    return $('#id').val();
                                }
                            }
                        }
                    },
                    id_type: {
                        required: true
                    },
                    ic_number: {
                        required: function() {
                            return $("input[name='id_type']:checked").val() === "<?php echo e(encryptId(1)); ?>";
                        },
                        malaysianIC: true
                    },
                    passport_number: {
                        required: function() {
                            return $("input[name='id_type']:checked").val() === "<?php echo e(encryptId(2)); ?>";
                        },
                        passportFormat: true
                    }
                },
                messages: {
                    visitor_company_name: {
                        required: "Company Name is required.",
                        minlength: "Company Name must be at least 3 characters.",
                        maxlength: "Company Name cannot exceed 100 characters."
                    },
                    visitor_fname: {
                        required: "Visitors First Name is required.",
                        minlength: "Visitors First Name must be at least 3 characters.",
                        maxlength: "Visitors First Name cannot exceed 100 characters."
                    },
                    visitor_lname: {
                        required: "Visitors Last Name is required.",
                        minlength: "Visitors Last Name must be at least 1 characters.",
                        maxlength: "Visitors Last Name cannot exceed 100 characters."
                    },
                    email_id: {
                        required: "Email ID is required.",
                        email: "Enter a valid email address.",
                        remote: "Email is alredy exist"
                    },
                    phone_number: {
                        required: "Phone Number is required.",
                        digits: "Enter a valid phone number.",
                        minlength: "Phone Number must be at least 10 digits.",
                        maxlength: "Phone Number cannot exceed 15 digits.",
                        remote: "Phone number is alredy Exist"
                    },
                    id_type: {
                        required: "Please select ID type"
                    },
                    ic_number: {
                        required: "Please enter IC number"
                    },
                    passport_number: {
                        required: "Please enter Passport number"
                    }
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
                    if (errors) {
                        validator.errorList.forEach(function(error) {});
                    }
                }
            });

            const encryptedIC = "<?php echo e(encryptId(1)); ?>";
            const encryptedPassport = "<?php echo e(encryptId(2)); ?>";

            $("input[name='id_type']").on('change', function() {
                let selectedValue = $(this).val();
                $("#ic_num, #passport_num").addClass("d-none");

                if (selectedValue === encryptedIC) {
                    $("#ic_num").removeClass("d-none");
                } else if (selectedValue === encryptedPassport) {
                    $("#passport_num").removeClass("d-none");
                }
            });

            // Optional: trigger change on page load if one is selected
            $("input[name='id_type']:checked").trigger('change');
            $(document).ready(function() {
                $("#bu_id").on("change", function() {
                    let selectedValue = $(this).val();
                    if (selectedValue === "<?php echo e(encryptId(1)); ?>") {
                        $("#locationContainer").addClass("d-none");
                        $("#location_id").removeAttr("required")
                        $("#lineContainer, #typeContainer, #subLocationContainer")
                            .removeClass("d-none");
                    } else {
                        $("#locationContainer").removeClass("d-none");
                        $("#lineContainer, #typeContainer, #subLocationContainer")
                            .addClass("d-none");
                    }
                }).trigger("change");
            });

        });
    </script>

    <script>
        $(document).ready(function() {
            let type_id = '<?php echo e(encryptId($visitor_details->type_id)); ?>';
            let sub_location_id = <?php echo json_encode($visitor_details->sub_location, 15, 512) ?>;
            let bu_id = $("#bu_id").val();
            let locationId = <?php echo json_encode($visitor_details->location_id, 15, 512) ?>;

            function loadTypeData() {
                let line_id = $("#safety_brief_line_id").val();
                let $type_dropdown = $("#type_id");

                if (line_id) {
                    $.ajax({
                        url: '<?php echo e(url('learning-management/learning-form/safety-briefing-by-contractor-pic/type-list')); ?>/' +
                            line_id,
                        type: 'GET',
                        dataType: 'json',
                        success: function(response) {
                            $type_dropdown.empty().append(
                                '<option value="" selected>Select Type Name</option>');

                            if (response && response.length > 0) {

                                $.each(response, function(index, type) {
                                    let selected = type.id == type_id ? "selected" : "";
                                    $type_dropdown.append(
                                        `<option value="${type.id}" ${selected}>${type.name}</option>`
                                    );
                                });
                            }

                            $("#typeContainer").removeClass('d-none');
                            $("#sub_location_name").empty().append(
                                '<option value="" selected>Select Sub Location Name</option>');
                        },
                        error: function(xhr) {
                            console.error("Error loading types:", xhr.responseText);
                        }
                    });
                }
            }

            function loadSubLocationData(type_id_param) {
                if (type_id_param) {
                    $.ajax({
                        url: '<?php echo e(url('learning-management/safety-briefing-material/sub-location')); ?>/' +
                            type_id_param,
                        type: 'GET',
                        dataType: 'json',
                        success: function(response) {
                            let $subLocationDropdown = $("#sub_location_name");
                            $subLocationDropdown.empty().append(
                                '<option value="" selected>Select Sub Location Name</option>');

                            if (response && response.length > 0) {
                                $.each(response, function(index, subLocation) {
                                    let selected = subLocation.id == sub_location_id ?
                                        "selected" : "";
                                    $subLocationDropdown.append(
                                        `<option value="${subLocation.id}" ${selected}>${subLocation.sub_location_name}</option>`
                                    );
                                });
                            }

                            $("#subLocationContainer").removeClass('d-none');
                        },
                        error: function(xhr) {
                            console.error("Error loading sub locations:", xhr.responseText);
                        }
                    });
                }
            }

            function fetchLocations(selectedBuId, selectedLocationId = '') {
                if (selectedBuId) {
                    $.ajax({
                        url: '<?php echo e(admin_url('learning-management/learning-form/safety-briefing-by-contractor-pic/get-location')); ?>',
                        type: "GET",
                        data: {
                            bu_id: selectedBuId
                        },
                        success: function(response) {
                            $("#location_id").empty().append(
                                '<option value="" selected>Select Location</option>');

                            if (response.locations && response.locations.length > 0) {
                                $.each(response.locations, function(index, location) {
                                    let selected = location.id == selectedLocationId ?
                                        'selected' : '';
                                    $("#location_id").append(
                                        `<option value="${location.id}" ${selected}>${location.location_name}</option>`
                                    );
                                });
                            }
                        },
                        error: function(xhr) {
                            console.error(xhr.responseText);
                        }
                    });
                }
            }

            // Fetch locations if bu_id exists (edit mode)
            if (bu_id) {
                fetchLocations(bu_id, locationId);
            }

            // Triggers
            $("#bu_id").on("change", function() {
                let bu_id = $(this).val();
                fetchLocations(bu_id);
            });

            $("#safety_brief_line_id").on("change", function() {
                loadTypeData();
                loadSubLocationData(type_id);
            });

            $("#type_id").on("change", function() {
                let selectedTypeId = $(this).val();
                if (selectedTypeId) {
                    loadSubLocationData(selectedTypeId);
                }
            });

            // Trigger on load (edit mode)
            if ($('#safety_brief_line_id').val()) {
                $('#safety_brief_line_id').trigger('change');
            }

            if ($('#type_id').val()) {
                $('#type_id').trigger('change');
            }
        });
    </script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('admin.layouts.layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp8.2\htdocs\NeoEHS_Laravel_Complete_Pack\resources\views\admin\learning_management\learning_form\visitor_registration\edit.blade.php ENDPATH**/ ?>