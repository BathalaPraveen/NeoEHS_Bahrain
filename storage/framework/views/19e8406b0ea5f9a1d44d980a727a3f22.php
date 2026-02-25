<?php $__env->startSection('title', 'Safety Briefing Material Add'); ?>
<?php $__env->startSection('pageurl', admin_url('learning-management/learning-form/contractor-registration-company/edit')); ?>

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
                            <li class="breadcrumb-item active" aria-current="page">Contractor Registration Company Edit</li>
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
                                            <h5 class="card-title">Contractor Registration Company Edit</h5>
                                        </div>
                                        <div class="ms-auto">

                                            <?php if (isset($component)) { $__componentOriginalac7f69088198ba705a69e62a8d0c30a0 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalac7f69088198ba705a69e62a8d0c30a0 = $attributes; } ?>
<?php $component = App\View\Components\ButtonBack::resolve(['href' => ''.e(admin_url('learning-management/learning-form/contractor-registration-company/list')).''] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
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
                                <form id="safety_brief_material_edit" novalidate method="POST"
                                    action="<?php echo e(admin_url('learning-management/learning-form/contractor-registration-company/edit/submit')); ?>"
                                    enctype="multipart/form-data">
                                    <?php echo csrf_field(); ?>
                                    <input type="hidden" name="id" id="id"
                                        value="<?php echo e(encryptId($contractorRegistration->id)); ?>">
                                    <div class="p-4 border rounded">
                                        <div class="row g-3">

                                            <div class="col-md-4 form-input">
                                                <label for="contractor_auto_id" class="form-label require">Contractor
                                                    Id</label>
                                                <input type="text" name="contractor_auto_id" class="form-control"
                                                    id="contractor_auto_id"
                                                    value="<?php echo e($contractorRegistration->contractor_auto_id); ?>" readonly
                                                    required>
                                            </div>

                                            <div class="col-md-4 form-input">
                                                <label for="ssm_number" class="form-label require">SSM Number</label>
                                                <input type="text" name="ssm_number" class="form-control" id="ssm_number"
                                                    value="<?php echo e($contractorRegistration->ssm_number); ?>">
                                            </div>

                                            <div class="col-md-4 form-input">
                                                <label for="company_name" class="form-label require">Company Name</label>
                                                <input type="text" name="company_name" class="form-control"
                                                    id="company_name" value="<?php echo e($contractorRegistration->company_name); ?>">
                                            </div>

                                            <div class="col-md-4 form-input">
                                                <label for="pic_first_name" class="form-label require">PIC First
                                                    Name</label>
                                                <input type="text" name="pic_first_name" class="form-control"
                                                    id="pic_first_name"
                                                    value="<?php echo e($contractorRegistration->pic_first_name); ?>">
                                            </div>

                                            <div class="col-md-4 form-input">
                                                <label for="pic_last_name" class="form-label require">PIC Last Name</label>
                                                <input type="text" name="pic_last_name" class="form-control"
                                                    id="pic_last_name" value="<?php echo e($contractorRegistration->pic_last_name); ?>">
                                            </div>


                                            <div class="col-md-4 form-input">
                                                <label for="email_id" class="form-label require">Email ID</label>
                                                <input type="text" name="email_id" class="form-control" id="email_id"
                                                    value="<?php echo e($contractorRegistration->email_id); ?>">
                                            </div>

                                            <div class="col-md-4 form-input">
                                                <label for="phone_number" class="form-label require">Phone Number</label>
                                                <input type="text" name="phone_number" class="form-control"
                                                    id="phone_number" value="<?php echo e($contractorRegistration->phone_number); ?>">
                                            </div>

                                            <div class="col-md-4 form-input">
                                                <label for="pdf_document" class="form-label">Change SSM Attachment (Max: 5MB
                                                    only)</label>
                                                <input type="file" name="pdf_document" id="pdf_document"
                                                    class="form-control" accept=".pdf,.doc,.docx,.xls,.xlsx"
                                                    data-msg-accept="Accepts PDF, Word, or Excel files only"
                                                    onchange="validateFileType(this)">
                                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!empty($contractorRegistrationDocumentUploads->file_path)): ?>
                                                    <a href="<?php echo e(asset('storage/' . $contractorRegistrationDocumentUploads->file_path)); ?>"
                                                        target="_blank" id="existing-file"
                                                        class="text-decoration-underline text-primary">
                                                        <?php echo e($contractorRegistrationDocumentUploads->file_original_name); ?>

                                                    </a>
                                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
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
            <!--end row-->
        </div>
    </div>

<?php $__env->stopSection(); ?>

<?php $__env->startPush('script'); ?>
    <script type="text/javascript" nonce="projectcab">
        function validateFileType(input) {
            const maxSize = 20 * 1024 * 1024; // 20 MB
            const parentDiv = input.closest(".fileinput");
            const errorMsg = parentDiv ? parentDiv.querySelector(".fileError") : null;
            const file = input.files[0];

            if (file) {
                const allowedTypes = [
                    'application/pdf',
                    'application/msword',
                    'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
                    'application/vnd.ms-excel',
                    'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet'
                ];

                const allowedExtensions = ['.pdf', '.doc', '.docx', '.xls', '.xlsx'];

                const isAllowedType = allowedTypes.includes(file.type);
                const hasAllowedExtension = allowedExtensions.some(ext => file.name.toLowerCase().endsWith(ext));
                const isTooLarge = file.size > maxSize;

                if (!(isAllowedType || hasAllowedExtension)) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Invalid File Type',
                        text: 'Please upload a PDF, Word, or Excel file!',
                        confirmButtonText: 'Okay'
                    });
                    input.value = "";
                    if (errorMsg) errorMsg.classList.remove("d-none");
                } else if (isTooLarge) {
                    Swal.fire({
                        icon: 'error',
                        title: 'File Too Large',
                        text: 'File must be less than 20 MB.',
                        confirmButtonText: 'Okay'
                    });
                    input.value = "";
                    if (errorMsg) errorMsg.classList.remove("d-none");
                } else {
                    if (errorMsg) errorMsg.classList.add("d-none");
                }
            }
        }


        $(document).ready(function() {
            $('#resetform').on('click', function(e) {
                e.preventDefault();
                location.reload();
            });

            $.validator.addMethod("lettersOnly", function(value, element) {
                return this.optional(element) || /^[A-Za-z\s]+$/.test(value);
            }, "Please enter letters only");

            $('#safety_brief_material_edit').validate({
                rules: {
                    ssm_number: {
                        required: true,
                        remote: {
                            url: '<?php echo e(admin_url('learning-management/learning-form/contractor-registration-company/uniquecheckssmno')); ?>',
                            type: 'post',
                            data: {
                                _token: "<?php echo e(csrf_token()); ?>",
                                ssm_number: function() {
                                    return $('#ssm_number').val();
                                },
                                id: function() {
                                    return $('#id').val();
                                }
                            }
                        }
                    },
                    company_name: {
                        required: true,
                        minlength: 3,
                        maxlength: 100,
                        lettersOnly: true
                    },
                    pic_first_name: {
                        required: true,
                        minlength: 3,
                        maxlength: 100,
                        lettersOnly: true
                    },
                    pic_last_name: {
                        required: true,
                        minlength: 1,
                        maxlength: 100,
                        lettersOnly: true
                    },
                    // email_id: {
                    //     required: true,
                    //     email: true,
                    //     remote: {
                    //         url: '<?php echo e(admin_url('learning-management/learning-form/contractor-registration-company/uniquecheckemailid')); ?>',
                    //         type: 'post',
                    //         data: {
                    //             _token: "<?php echo e(csrf_token()); ?>",
                    //             email_id: function() {
                    //                 return $('#email_id').val();
                    //             },
                    //             id: function() {
                    //                 return $('#id').val();
                    //             }
                    //         }
                    //     }
                    // },
                    phone_number: {
                        required: true,
                        digits: true,
                        minlength: 10,
                        maxlength: 15,
                        remote: {
                            url: '<?php echo e(admin_url('learning-management/learning-form/contractor-registration-company/uniquecheckphnno')); ?>',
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
                },
                messages: {
                    ssm_number: {
                        required: "SSM Number is required.",
                        remote: "SSM Number already exists."
                    },
                    company_name: {
                        required: "Company Name is required.",
                        minlength: "Company Name must be at least 3 characters.",
                        maxlength: "Company Name cannot exceed 100 characters."
                    },
                    pic_first_name: {
                        required: "PIC Name is required.",
                        minlength: "PIC Name must be at least 3 characters.",
                        maxlength: "PIC Name cannot exceed 100 characters.",
                        lettersOnly: "Only letters and spaces are allowed."
                    },
                    pic_last_name: {
                        required: "PIC Name is required.",
                        minlength: "PIC Name must be at least 1 characters.",
                        maxlength: "PIC Name cannot exceed 100 characters.",
                        lettersOnly: "Only letters and spaces are allowed."
                    },
                    email_id: {
                        required: "Email ID is required.",
                        email: "Enter a valid email address.",
                        remote: "Email is alredy exists"
                    },
                    phone_number: {
                        required: "Phone Number is required.",
                        digits: "Enter a valid phone number.",
                        minlength: "Phone Number must be at least 10 digits.",
                        maxlength: "Phone Number cannot exceed 15 digits.",
                        remote: "Phone number is alredy exists"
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
                    console.log('Form is valid, submitting...');
                    form.submit();
                },
                invalidHandler: function(event, validator) {
                    console.log("Validation failed", validator.errorList);
                }
            });
        });
    </script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('admin.layouts.layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp8.2\htdocs\NeoEHS_Laravel_Complete_Pack\resources\views\admin\learning_management\learning_form\contractor_registration\edit.blade.php ENDPATH**/ ?>