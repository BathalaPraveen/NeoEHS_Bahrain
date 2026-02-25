<?php $__env->startSection('title', 'Quiz'); ?>
<?php $__env->startSection('pageurl', admin_url('learning-management/learning-form/quiz/quiz-emp-data')); ?>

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
<?php $component = App\View\Components\ButtonBack::resolve(['href' => ''.e(admin_url('learning-management/learning-form/quiz/list')).''] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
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
                                    action="<?php echo e(admin_url('learning-management/learning-form/quiz/quiz-videos')); ?>"
                                    enctype="multipart/form-data" autocomplete="off">

                                    <div class="row g-3">
                                        <input type="hidden" name="id" id="id"
                                            value="<?php echo e(encryptId($quiz_id)); ?>">

                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($pass_fail == 'Fail'): ?>
                                            <input type="hidden" name="pass_fail" id="pass_fail" value="<?php echo e($pass_fail); ?>">
                                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                                        <div class="p-4 border rounded">
                                            <div class="row g-3">
                                                <?php echo csrf_field(); ?>

                                                <input type="hidden" name="id" value="<?php echo e(encryptId($quiz_id)); ?>">

                                                <div class="col-12"
                                                    style="background-color:rgb(82, 101, 211); padding: 12px; color:white; margin:5px;">
                                                    <h5 class="mb-0">Employee Data</h5>
                                                </div>

                                                <div class="col-md-4 form-input">
                                                    <label for="emp_name" class="form-label require">Employee Name</label>
                                                    <input type="text" name="emp_name" class="form-control"
                                                        id="emp_name" value="">
                                                </div>

                                                <div class="col-md-6 mx-5 form-input">
                                                    <label class="form-label require d-block">ID Type</label>
                                                    <div class="form-check form-check-inline">
                                                        <input class="form-check-input id_type" type="radio"
                                                            value="<?php echo e(encryptId(1)); ?>" data-encrypt="<?php echo e(encryptId(1)); ?>"
                                                            id="id_type_ic" name="id_type">
                                                        <label class="form-check-label" for="id_type_ic">IC</label>
                                                    </div>
                                                    <div class="form-check form-check-inline">
                                                        <input class="form-check-input id_type" type="radio"
                                                            value="<?php echo e(encryptId(2)); ?>" data-encrypt="<?php echo e(encryptId(2)); ?>"
                                                            id="id_type_passport" name="id_type">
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
                                                <button class="btn btn-primary submit" type="submit"
                                                    data-bs-toggle="tooltip" title="Submit">Next</button>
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

            // Custom alphanumeric method for names
            $.validator.addMethod("customAlphaNum", function(value, element) {
                return this.optional(element) || /^[a-zA-Z0-9\-_'"() ]{3,100}$/.test(value);
            }, "Must be alphanumeric and accept ( -, _, ‘, “, () ). Min 3, Max 100 characters.");


            $('#quiz_emp_details').validate({
                rules: {
                    emp_name: {
                        required: true,
                        minlength: 3,
                        maxlength: 100,
                        customAlphaNum: true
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
                    }
                },
                messages: {
                    emp_name: {
                        required: "Employee Name is required.",
                        minlength: "Employee Name must be at least 3 characters.",
                        maxlength: "Employee Name cannot exceed 100 characters."
                    },
                    id_type: {
                        required: "Please select ID type"
                    },
                    ic_number: {
                        required: "Please enter IC number",
                        remote: "IC number already exists",
                    },
                    passport_number: {
                        required: "Please enter Passport number",
                        remote: "Passport number already exists",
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
                submitHandler: function(form) {
                    // Submit the form using the native submit
                    form.submit();
                }
            });

            // Handle form submission
            $('#quiz_emp_details').on('submit', function(e) {
                e.preventDefault();
                var $form = $(this);

                // Trigger validation
                if ($form.valid()) {
                    // If validation passes (including AJAX validation), the submitHandler will be called
                    $form[0].submit();
                }
            });

            const encryptedIC = $("input#id_type_ic").data("encrypt");
            const encryptedPassport = $("input#id_type_passport").data("encrypt");

            $("input[name='id_type']").on('change', function() {
                let selectedValue = $(this).val();
                $("#ic_num, #passport_num").addClass("d-none");

                if (selectedValue === encryptedIC) {
                    $("#ic_num").removeClass("d-none");
                } else if (selectedValue === encryptedPassport) {
                    $("#passport_num").removeClass("d-none");
                }
            });

        });
    </script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('admin.layouts.layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp8.2\htdocs\NeoEHS_Laravel_Complete_Pack\resources\views\admin\learning_management\learning_form\quiz_question\quiz_empdata.blade.php ENDPATH**/ ?>