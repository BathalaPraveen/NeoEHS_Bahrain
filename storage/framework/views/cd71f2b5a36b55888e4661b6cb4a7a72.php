<?php $__env->startSection('content'); ?>
    <!-- Auth wrapper starts -->
    <div class="auth-wrapper">

        <!-- Form starts -->
        <form id="quiz_emp_details" novalidate method="POST"
            action="<?php echo e(admin_url('learning-management/learning-form/visitors-registration/add/submit')); ?>"
            enctype="multipart/form-data" autocomplete="off">
            <?php echo csrf_field(); ?>

            <div class="auth-box">
                <h4 class="mb-4 text-center">Visitor Registration</h4>

                
                <div id="step1" class="form-step">
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label">Visitor Id</label>
                            <input type="text" name="visitor_auto_id" class="form-control"
                                value="<?php echo e(getsequence('visitorId')); ?>" readonly required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Company Name</label>
                            <input type="text" name="visitor_company_name" class="form-control" value="">
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label">Visitor First Name</label>
                            <input type="text" name="visitor_fname" class="form-control" value="">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Visitor Last Name</label>
                            <input type="text" name="visitor_lname" class="form-control" value="">
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label">Email ID</label>
                            <input type="text" name="email_id" class="form-control" value="">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Phone Number</label>
                            <input type="text" name="phone_number" class="form-control" value="">
                        </div>
                    </div>

                    <div class="text-end">
                        <button type="button" class="btn btn-primary" onclick="nextStep(2)">Next</button>
                    </div>
                </div>

                
                <div id="step2" class="form-step d-none">
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label">Business Unit</label>
                            <select name="bu_id" id="bu_id" style="height: 40px" class="form-control select2">
                                <option value="">Select Business Unit</option>
                                <option value="<?php echo e(encryptId(1)); ?>">Rapid Rail</option>
                                <option value="<?php echo e(encryptId(2)); ?>">Rapid Bus</option>
                                <option value="<?php echo e(encryptId(3)); ?>">PMB</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Purpose of Visit</label>
                            <input type="text" name="purpose_of_visit" class="form-control">
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6 form-input d-none" id="lineContainer">
                            <label for="line_id" class="form-label require">Line</label>
                            <select name="line_id" class="form-control select2" id="line_id" required>
                                <option value="" selected>Select Line</option>
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $lineData; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $line): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                                    <option value="<?php echo e(encryptId($line->id)); ?>"><?php echo e($line->line_name); ?>

                                    </option>
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                            </select>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['line_id'];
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

                        <div class="col-md-6 form-input d-none" id="typeContainer">
                            <label class="form-label require">Type Name</label>
                            <select name="type_id" id="type_id" class="form-control">
                                <option value="">Select Type Name</option>
                            </select>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6 form-input d-none" id="subLocationContainer">
                            <label class="form-label require">Sub Location Name</label>
                            <select name="sub_location_name" id="sub_location_name" class="form-control select2">
                                <option value="">Select Sub Location Name</option>
                            </select>
                        </div>

                        <div class="col-md-6 mb-3 form-input" id="locationContainer">
                            <label for="location" class="form-label require">Location</label>
                            <select name="location" id="location" style="width: 100%" class="form-control select2">
                                <option value="">Select Location</option>
                            </select>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label">ID Type</label><br>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input id_type" type="radio" name="id_type" id="id_type_ic"
                                    value="<?php echo e(encryptId(1)); ?>">
                                <label class="form-check-label" for="id_type_ic">IC</label>
                            </div>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input id_type" type="radio" name="id_type"
                                    id="id_type_passport" value="<?php echo e(encryptId(2)); ?>">
                                <label class="form-check-label" for="id_type_passport">Passport</label>
                            </div>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6 d-none" id="ic_num">
                            <label for="ic_number" class="form-label">IC Number</label>
                            <input type="text" name="ic_number" class="form-control">
                        </div>
                        <div class="col-md-6 d-none" id="passport_num">
                            <label for="passport_number" class="form-label">Passport Number</label>
                            <input type="text" name="passport_number" class="form-control">
                        </div>
                    </div>


                    <div class="d-flex justify-content-between">
                        <button type="button" class="btn btn-secondary" onclick="nextStep(1)">Back</button>

                        <button type="submit" class="btn"
                            style="background-color: #2A4D80; color:white">Submit</button>
                    </div>
                </div>
            </div>
        </form>
    </div>
<?php $__env->stopSection(); ?>
<style>
    .select2-container--default .select2-selection--single {
        height: 38px !important;
        padding: 6px 12px;
        border: 1px solid #ced4da;
        border-radius: 4px;
        display: flex;
        align-items: center;
        box-sizing: border-box;
    }

    .select2-container--default .select2-selection--single .select2-selection__rendered {
        line-height: 24px;
        padding-left: 0;
    }

    .select2-container--default .select2-selection--single .select2-selection__arrow {
        height: 36px !important;
        right: 10px;
    }
</style>
<?php $__env->startPush('script'); ?>
    <script>
        function nextStep(step) {
            document.querySelectorAll('.form-step').forEach((el) => el.classList.add('d-none'));
            document.getElementById('step' + step).classList.remove('d-none');
        }

        $(document).ready(function() {
            $('.select2').select2({
                width: '100%'
            });
            // Custom method for Malaysian IC format
            $.validator.addMethod("malaysianIC", function(value, element) {
                return this.optional(element) || /^[0-9]{6}-[0-9]{2}-[0-9]{4}$/.test(value);
            }, "Enter valid Malaysian IC (e.g., 900101-01-1234)");

            // Custom method for passport format
            $.validator.addMethod("passportFormat", function(value, element) {
                return this.optional(element) || /^[A-Za-z0-9]{6,20}$/.test(value);
            }, "Enter valid passport number (6-20 alphanumeric characters)");

            $('#quiz_emp_details').validate({
                ignore: ".d-none :input, [type=hidden]",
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
                                    return $('[name="email_id"]').val();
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
                                    return $('[name="phone_number"]').val();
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
                        malaysianIC: true,
                        remote: {
                            url: '<?php echo e(admin_url('learning-management/learning-form/quiz/unique')); ?>',
                            type: 'POST',
                            headers: {
                                'X-CSRF-Token': $('meta[name="csrf-token"]').attr('content')
                            },
                            data: {
                                category_name: function() {
                                    return $('#ic_number').val();
                                },
                                id: function() {
                                    return $('#id').val();
                                }
                            }
                        }
                    },
                    passport_number: {
                        required: function() {
                            return $("input[name='id_type']:checked").val() === "<?php echo e(encryptId(2)); ?>";
                        },
                        passportFormat: true,
                        remote: {
                            url: '<?php echo e(admin_url('learning-management/learning-form/quiz/passport-unique')); ?>',
                            type: 'POST',
                            headers: {
                                'X-CSRF-Token': $('meta[name="csrf-token"]').attr('content')
                            },
                            data: {
                                category_name: function() {
                                    return $('#passport_number').val();
                                },
                                id: function() {
                                    return $('#id').val();
                                }
                            }
                        }
                    },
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
                    purpose_of_visit: {
                        required: true,
                        minlength: 3,
                        maxlength: 100,
                    },
                    email_id: {
                        required: "Email ID is required.",
                        email: "Enter a valid email address.",
                        remote: "Email is already exist"
                    },
                    phone_number: {
                        required: "Phone Number is required.",
                        digits: "Enter a valid phone number.",
                        minlength: "Phone Number must be at least 10 digits.",
                        maxlength: "Phone Number cannot exceed 15 digits.",
                        remote: "Phone number is already Exist"
                    },
                    id_type: {
                        required: "Please select ID type"
                    },
                    ic_number: {
                        required: "Please enter IC number",
                        remote: "Alredy Exist"
                    },
                    passport_number: {
                        required: "Please enter Passport number",
                        remote: "Alredy Exist"
                    },
                },
                errorElement: 'span',
                errorPlacement: function(error, element) {
                    error.addClass('invalid-feedback');
                    if (element.closest('.form-input').length) {
                        element.closest('.form-input').append(error);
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
                    console.log("Form is valid, submitting...");
                    form.submit();
                },
                invalidHandler: function(event, validator) {
                    var errors = validator.numberOfInvalids();
                    console.log("Invalid fields:", errors, validator.errorList);
                    if (errors) {
                        validator.errorList.forEach(function(error) {});
                    }
                }
            });

            $('#quiz_emp_details').on('submit', function(e) {
                e.preventDefault();
                console.log('Submit handler triggered');
                this.submit();
            });



            $("input[name='id_type']").on('change', function() {
                let selectedValue = $(this).val();
                $("#ic_num, #passport_num").addClass("d-none");

                if (selectedValue === "<?php echo e(encryptId(1)); ?>") {
                    $("#ic_num").removeClass("d-none");
                } else if (selectedValue === "<?php echo e(encryptId(2)); ?>") {
                    $("#passport_num").removeClass("d-none");
                }
            });

            $("#bu_id").on("change", function() {
                let selectedValue = $(this).val();
                if (selectedValue === "<?php echo e(encryptId(1)); ?>") {
                    $("#locationContainer").addClass("d-none");
                    $("#location").removeAttr("required");
                    $("#lineContainer, #typeContainer, #subLocationContainer").removeClass(
                        "d-none");
                } else {
                    $("#locationContainer").removeClass("d-none");
                    $("#lineContainer, #typeContainer, #subLocationContainer").addClass(
                        "d-none");
                }
            }).trigger("change");

            $("#bu_id").on("change", function() {
                let bu_id = $(this).val();
                if (bu_id) {
                    $.ajax({
                        url: '<?php echo e(admin_url('learning-management/learning-form/safety-briefing-by-contractor-pic/get-location')); ?>',
                        type: "GET",
                        data: {
                            bu_id: bu_id
                        },
                        success: function(response) {
                            $("#location").empty().append(
                                '<option value="">Select Location</option>'
                            );

                            if (response.locations && response.locations.length >
                                0) {
                                $.each(response.locations, function(index,
                                    location) {
                                    $("#location").append(
                                        `<option value="${location.id}">${location.location_name}</option>`
                                    );
                                });
                            }
                        },
                        error: function(xhr) {
                            console.error(xhr.responseText);
                        }
                    });
                } else {
                    $("#location").empty().append(
                        '<option value="">Select Location</option>');
                }
            });

            $(document).on('change', '#line_id', function() {
                var lineId = $(this).val();
                if (lineId) {
                    $.ajax({
                        url: '<?php echo e(admin_url('learning-management/learning-form/safety-briefing-by-contractor-pic/type-list')); ?>/' +
                            lineId,
                        type: 'GET',
                        dataType: 'json',
                        success: function(data) {

                            $('#type_id').empty().append(
                                '<option value="">Select Type Name</option>');
                            $.each(data, function(key, value) {
                                $('#type_id').append('<option value="' +
                                    value.id +
                                    '">' + value
                                    .name + '</option>');
                            });
                            $('#type_id').trigger('change.');
                        },
                    });
                } else {
                    $('#type_id').empty().append('<option value="">Select Type Name</option>');
                    $('#type_id').trigger('change.');
                }
            });

            $(document).on('change', '#type_id', function() {
                var type_id = $(this).val();

                if (type_id) {
                    $.ajax({
                        url: '<?php echo e(admin_url('learning-management/learning-form/safety-briefing-by-contractor-pic/sub-location')); ?>/' +
                            type_id,
                        type: 'GET',
                        dataType: 'json',
                        success: function(data) {
                            $('#sub_location_name').empty().append(
                                '<option value="">Select Sub Location Name</option>'
                            );
                            $.each(data, function(key, value) {
                                $('#sub_location_name').append(
                                    '<option value="' + value.id +
                                    '">' + value.sub_location_name +
                                    '</option>');
                            });

                            // Show and refresh select2
                            $('#subLocationContainer').removeClass('d-none');
                            $('#sub_location_name').val('').trigger(
                                'change.select2');
                        }
                    });
                } else {
                    $('#sub_location_name').empty().append(
                        '<option value="">Select Sub Location Name</option>');
                }
            });
        });
    </script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.login', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp8.2\htdocs\NeoEHS_Laravel_Complete_Pack\resources\views\auth\visitor.blade.php ENDPATH**/ ?>