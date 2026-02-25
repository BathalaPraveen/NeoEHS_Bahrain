<?php $__env->startSection('title', 'Visitor Registration'); ?>
<?php $__env->startSection('pageurl', admin_url('learning-management/learning-form/visitors-registration/list')); ?>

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
                            <li class="breadcrumb-item active" aria-current="page">Quiz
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
                                    action="<?php echo e(admin_url('learning-management/learning-form/visitors-registration/add/submit')); ?>"
                                    enctype="multipart/form-data" autocomplete="off">

                                    <div class="p-4 border rounded">
                                        <div class="row g-3">
                                            <?php echo csrf_field(); ?>

                                            <div class="col-12"
                                                style="background-color:rgb(82, 101, 211); padding: 12px; color:white; margin:5px;">
                                                <h5 class="mb-0">Registration of Visitor</h5>
                                            </div>

                                            <div class="col-md-4 form-input">
                                                <label for="visitor_auto_id" class="form-label require">Visitor
                                                    Id</label>
                                                <input type="text" name="visitor_auto_id" class="form-control"
                                                    id="visitor_auto_id" value="<?php echo e(getsequence('visitorId')); ?>" readonly
                                                    required>
                                            </div>


                                            <div class="col-md-4 form-input">
                                                <label for="visitor_company_name" class="form-label require">Company
                                                    Name</label>
                                                <input type="text" name="visitor_company_name" class="form-control"
                                                    id="visitor_company_name" value="">
                                            </div>

                                            <div class="col-md-4 form-input">
                                                <label for="visitor_fname" class="form-label require">Visitor First Name</label>
                                                <input type="text" name="visitor_fname" class="form-control"
                                                    id="visitor_fname" value="">
                                            </div>

                                            <div class="col-md-4 form-input">
                                                <label for="visitor_lname" class="form-label require">Visitor Last Name</label>
                                                <input type="text" name="visitor_lname" class="form-control"
                                                    id="visitor_lname" value="">
                                            </div>

                                            <div class="col-md-4 form-input">
                                                <label for="email_id" class="form-label require">Email ID</label>
                                                <input type="text" name="email_id" class="form-control" id="email_id"
                                                    value="">
                                            </div>

                                            <div class="col-md-4 form-input">
                                                <label for="phone_number" class="form-label require">Phone Number</label>
                                                <input type="text" name="phone_number" class="form-control"
                                                    id="phone_number" value="">
                                            </div>

                                            <div class="col-md-4 form-input">
                                                <label for="bu_id" class="form-label require">Business Unit</label>
                                                <select name="bu_id" class="form-control select2" id="bu_id" required>
                                                    <option value="" selected>Select Business Unit</option>
                                                    <option value="<?php echo e(encryptId(1)); ?>">Rapid Rail</option>
                                                    <option value="<?php echo e(encryptId(2)); ?>">Rapid Bus</option>
                                                    <option value="<?php echo e(encryptId(3)); ?>">Prasarana Malaysia Berhad</option>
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
                                                <label for="line_id" class="form-label require">Line</label>
                                                <select name="line_id" class="form-control select2" id="line_id"
                                                    required>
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

                                            <div class="col-md-4 mb-3 form-input" id="locationContainer">
                                                <label for="location" class="form-label require">Location</label>
                                                <select name="location" id="location" style="width: 100%"
                                                    class="form-control select2">
                                                    <option value="">Select Location</option>
                                                </select>
                                            </div>

                                            <div class="col-md-4 form-input">
                                                <label for="purpose_of_visit" class="form-label require">Purpose of
                                                    Visit</label>
                                                <input type="text" name="purpose_of_visit" class="form-control"
                                                    id="purpose_of_visit" value="">
                                            </div>

                                            <div class="col-md-12 form-input">
                                                <label class="form-label require d-block">ID Type</label>
                                                <div class="form-check form-check-inline">
                                                    <input class="form-check-input id_type" type="radio"
                                                        value="<?php echo e(encryptId(1)); ?>" id="id_type_ic" name="id_type">
                                                    <label class="form-check-label" for="id_type_ic">IC</label>
                                                </div>
                                                <div class="form-check form-check-inline">
                                                    <input class="form-check-input id_type" type="radio"
                                                        value="<?php echo e(encryptId(2)); ?>" id="id_type_passport"
                                                        name="id_type">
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
                                                    id="ic_number" value="">
                                            </div>

                                            <div class="col-md-4 d-none form-input" id="passport_num">
                                                <label for="passport_number" class="form-label require">Passport
                                                    Number</label>
                                                <input type="text" name="passport_number" class="form-control"
                                                    id="passport_number" value="">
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
                                id: function(){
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
                                id: function(){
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

            $("input[name='id_type']").on('change', function() {
                let selectedValue = $(this).val();
                $("#ic_num, #passport_num").addClass("d-none");

                if (selectedValue === "<?php echo e(encryptId(1)); ?>") {
                    $("#ic_num").removeClass("d-none");
                } else if (selectedValue === "<?php echo e(encryptId(2)); ?>") {
                    $("#passport_num").removeClass("d-none");
                    x
                }
            });

            $(document).ready(function() {

                $("#bu_id").on("change", function() {
                    let selectedValue = $(this).val();
                    if (selectedValue === "<?php echo e(encryptId(1)); ?>") {
                        $("#locationContainer").addClass("d-none");
                        $("#location").removeAttr("required")
                        $("#lineContainer, #typeContainer, #subLocationContainer")
                            .removeClass("d-none");
                    } else {
                        $("#locationContainer").removeClass("d-none");
                        $("#lineContainer, #typeContainer, #subLocationContainer")
                            .addClass("d-none");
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
                                console.log(response);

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
                                        '<option value="' + value
                                        .id + '">' +
                                        value.sub_location_name +
                                        '</option>');
                                });
                            }
                        });
                    } else {
                        $('#sub_location_name').empty().append(
                            '<option value="">Select Sub Location Name</option>');
                    }
                });
            });

        });
    </script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('admin.layouts.layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp8.2\htdocs\NeoEHS_Laravel_Complete_Pack\resources\views\admin\learning_management\learning_form\visitor_registration\add.blade.php ENDPATH**/ ?>