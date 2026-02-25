<?php $__env->startSection('title', 'Safety Briefing Material Add'); ?>
<?php $__env->startSection('pageurl', admin_url('learning-management/safety-briefing-material/add')); ?>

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
                            <li class="breadcrumb-item" aria-current="page">Master</li>
                            <li class="breadcrumb-item" aria-current="page">Safety Briefing Material </li>
                            <li class="breadcrumb-item active" aria-current="page">Safety Briefing Material Add</li>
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
                                            <h5 class="card-title">Safety
                                                Briefing Material Add</h5>
                                        </div>
                                        <div class="ms-auto">

                                            <?php if (isset($component)) { $__componentOriginalac7f69088198ba705a69e62a8d0c30a0 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalac7f69088198ba705a69e62a8d0c30a0 = $attributes; } ?>
<?php $component = App\View\Components\ButtonBack::resolve(['href' => ''.e(admin_url('learning-management/safety-briefing-material/list')).''] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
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
                                <form id="safety_brief_material_add" novalidate method="POST"
                                    action="<?php echo e(admin_url('learning-management/safety-briefing-material/add/submit')); ?>"
                                    enctype="multipart/form-data" autocomplete="off">

                                    <div class="p-4 border rounded">
                                        <div class="row g-3">
                                            <?php echo csrf_field(); ?>

                                            <div class="col-md-4 form-input">
                                                <label for="safety_brief_id" class="form-label require">Safety
                                                    Briefing Material ID</label>
                                                <input type="text" name="safety_brief_id" class="form-control"
                                                    id="safety_brief_id" value="<?php echo e(getsequence('safetymaterial')); ?>"
                                                    readonly required>
                                            </div>


                                            <div class="col-md-4 mb-3 form-input">
                                                <label for="safety_brief_business_unit_id" class="form-label ">Business
                                                    Unit</label>
                                                <select name="safety_brief_business_unit_id"
                                                    id="safety_brief_business_unit_id" class=" form-control select2"
                                                    style="width: 100%">
                                                    <option value="">Select Business Unit</option>
                                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $business_units; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $business_unit): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                                                        <option value="<?php echo e(encryptId($business_unit->id)); ?>">
                                                            <?php echo e($business_unit->businees_unit_name); ?>

                                                        </option>
                                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                                </select>
                                            </div>

                                            <div class="col-md-4 form-input d-none" id="lineContainer">
                                                <label for="safety_brief_line_id" class="form-label require">Line</label>
                                                <select name="safety_brief_line_id" class="form-control select2"
                                                    id="safety_brief_line_id" required>
                                                    <option value="" selected>Select Line</option>
                                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $lines; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $line): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                                                        <option value="<?php echo e(encryptId($line->id)); ?>"><?php echo e($line->line_name); ?>

                                                        </option>
                                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                                </select>
                                            </div>

                                            <div class="col-md-4 form-input d-none" id="typeContainer">
                                                <label for="type_id" class="form-label require">Type Name</label>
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

                                            <div class="col-md-4 mb-3 form-input">
                                                <label for="safety_brief_type_id" class="form-label ">Safety Briefing
                                                    Material Type</label>
                                                <select name="safety_brief_type_id" id="safety_brief_type_id"
                                                    class=" form-control select2" style="width: 100%">
                                                    <option value="">Select Type</option>
                                                    <option value="<?php echo e(encryptId(1)); ?>">Visitor</option>
                                                    <option value="<?php echo e(encryptId(2)); ?>">Contractor</option>
                                                </select>
                                            </div>

                                            <div class="col-md-4 mb-3 form-input" id="locationContainer">
                                                <label for="safety_brief_location_id" class="form-label ">Location</label>
                                                <select name="safety_brief_location_id" id="safety_brief_location_id"
                                                    class=" form-control select2" style="width: 100%">
                                                    <option value="">Select Location</option>
                                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $locations; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $location): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                                                        <option value="<?php echo e(encryptId($location->id)); ?>">
                                                            <?php echo e($location->location_name); ?>

                                                        </option>
                                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                                </select>
                                            </div>

                                            <div class="col-md-4 form-input">
                                                <label for="safety_briefing_name" class="form-label require">Safety Briefing
                                                    Material Name</label>
                                                <input type="text" name="safety_briefing_name" class="form-control"
                                                    id="safety_briefing_name" value="">
                                            </div>

                                            <div class="col-md-4 form-input">
                                                <label for="safety_briefing_quiz_question_name"
                                                    class="form-label require">Quiz Question Name</label>
                                                <input type="text" name="safety_briefing_quiz_question_name"
                                                    class="form-control" id="safety_briefing_quiz_question_name"
                                                    value="">
                                            </div>

                                            <div class="col-md-4 form-input">
                                                <label for="video" class="form-label">Upload Video (Max: 20MB, MP4
                                                    only)</label>
                                                <input type="file" name="video" class="form-control" id="video"
                                                    accept="video/mp4,video/quicktime">
                                            </div>

                                            <div class="col-md-4 form-input">
                                                <label for="upload_questions" class="form-label">Upload Question</label>
                                                <input type="file" name="upload_questions" class="form-control"
                                                    id="upload_questions" accept=".xlsx">
                                            </div>

                                            <div class="col-md-4 mb-3 form-input">
                                                <label for="safety_brief_passing_score" class="form-label ">Passing
                                                    Score</label>
                                                <select name="safety_brief_passing_score" id="safety_brief_passing_score"
                                                    class=" form-control select2" style="width: 100%">
                                                    <option value="">Select Type</option>
                                                    <option value="5">5</option>
                                                    <option value="6">6</option>
                                                    <option value="7">7</option>
                                                    <option value="8">8</option>
                                                    <option value="9">9</option>
                                                    <option value="10">10</option>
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
            <!--end row-->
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


            $("#safety_brief_business_unit_id").on("change", function() {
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

        $(document).on('change', '#safety_brief_line_id', function() {
            var lineId = $(this).val();
            if (lineId) {
                $.ajax({
                    url: '<?php echo e(admin_url('learning-management/safety-briefing-material/type-list')); ?>/' +
                        lineId,
                    type: 'GET',
                    dataType: 'json',
                    success: function(data) {
                        $('#type_id').empty().append(
                            '<option value="">Select Type Name</option>');
                        $.each(data, function(key, value) {
                            $('#type_id').append('<option value="' + value.id +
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
                    url: '<?php echo e(admin_url('learning-management/safety-briefing-material/sub-location')); ?>/' +
                        type_id,
                    type: 'GET',
                    dataType: 'json',
                    success: function(data) {
                        $('#sub_location_name').empty().append(
                            '<option value="">Select Sub Location Name</option>');
                        $.each(data, function(key, value) {
                            $('#sub_location_name').append('<option value="' + value
                                .id + '">' +
                                value.sub_location_name + '</option>');
                        });
                    }
                });
            } else {
                $('#sub_location_name').empty().append(
                    '<option value="">Select Sub Location Name</option>');
            }
        });

        $.validator.addMethod("customRegex", function(value, element, regex) {
            return this.optional(element) || regex.test(value);
        }, "Only alphanumeric characters and - _ ‘ “ ( ) are allowed");


        $(function() {
            $('#safety_brief_material_add').validate({
                rules: {
                    safety_brief_business_unit_id: {
                        required: true
                    },
                    safety_brief_type_id: {
                        required: true
                    },
                    safety_brief_location_id: {
                        required: true
                    },
                    safety_briefing_quiz_question_name: {
                        required: true
                    },
                    upload_questions: {
                        required: true
                    },
                    video: {
                        required: true,
                        extension: "mp4",
                        filesize: 1536 * 1024 * 1024 // 1.5GB in bytes
                    },
                    safety_briefing_name: {
                        required: true,
                        minlength: 3,
                        maxlength: 100,
                        customRegex: /^[a-zA-Z0-9\-_'“”() ]+$/,
                        remote: {
                            url: '<?php echo e(admin_url('learning-management/safety-briefing-material/unique')); ?>',
                            type: 'POST',
                            headers: {
                                'X-CSRF-Token': $('meta[name="csrf-token"]').attr('content')
                            },
                            data: {
                                category_name: function() {
                                    return $('#safety_briefing_name').val();
                                },
                            }
                        }
                    },
                    safety_brief_passing_score: {
                        required: true
                    }
                },
                messages: {
                    safety_brief_business_unit_id: {
                        required: "Business Unit is Required"
                    },
                    safety_brief_type_id: {
                        required: "Type Name is Required"
                    },
                    safety_brief_location_id: {
                        required: "Location Name is Required"
                    },
                    safety_briefing_quiz_question_name: {
                        required: "Quiz Question Name is Required"
                    },
                    safety_briefing_name: {
                        required: "Safety Briefing Name is Required",
                        minlength: "Safety Briefing Name must be at least 3 characters long",
                        maxlength: "Safety Briefing Name must not exceed 100 characters",
                        remote: "Safety Briefing Name already exists"
                    },
                    upload_questions: {
                        remote: "Question Upload is required"
                    },
                    video: {
                        required: "Safety Briefing Video is Required",
                        extension: "Only MP4 format is allowed.",
                        filesize: "File size must be less than 1.5GB."
                    },
                    safety_brief_passing_score: {
                        required: "Passing Score is Required"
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
                    console.log('Form is valid, submitting...');
                    form.submit();
                },
                invalidHandler: function(event, validator) {
                    console.log("Validation failed", validator.errorList);
                }
            });

            $.validator.addMethod("filesize", function(value, element, param) {
                return this.optional(element) || (element.files[0] && element.files[0].size <= param);
            }, "File size must be less than 1.5GB.");
        });
    </script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('admin.layouts.layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp8.2\htdocs\NeoEHS_Laravel_Complete_Pack\resources\views\admin\learning_management\master\safety_briefing_material\add.blade.php ENDPATH**/ ?>