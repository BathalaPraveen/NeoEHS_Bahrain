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
            <div class="row">
                <div class="col">
                    <div class="card mainCard">
                        <div class="card-body">
                            <div class="card-header">
                                <div class="d-lg-flex align-items-center gap-3">
                                    <div class="position-relative">
                                        <h5 class="card-title">Safety
                                            Briefing Material Edit</h5>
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
                            <form id="safety_brief_material_edit" novalidate method="POST"
                                action="<?php echo e(admin_url('learning-management/safety-briefing-material/edit/submit')); ?>"
                                enctype="multipart/form-data">
                                <?php echo csrf_field(); ?>
                                <input type="hidden" name="id" value="<?php echo e(encryptId($safetyBriefing->id)); ?>">
                                <div class="p-4 border rounded">
                                    <div class="row g-3">
                                        <div class="col-md-4 form-input">
                                            <label for="safety_brief_id" class="form-label require">Safety
                                                Briefing Material ID</label>
                                            <input type="text" name="safety_brief_id" class="form-control"
                                                id="safety_brief_id"
                                                value="<?php echo e($safetyBriefing->safety_brefing_material_auto_id); ?>" readonly
                                                required>
                                        </div>

                                        <div class="col-md-4 mb-3 form-input">
                                            <label for="safety_brief_business_unit_id" class="form-label ">Business
                                                Unit</label>
                                            <select name="safety_brief_business_unit_id" id="safety_brief_business_unit_id"
                                                class=" form-control select2" style="width: 100%">
                                                <option value="">Select Business Unit</option>
                                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $business_units; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $business_unit): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                                                    <option value="<?php echo e(encryptId($business_unit->id)); ?>"
                                                        <?php if($business_unit->id == $safetyBriefing->bu_id): ?> selected <?php endif; ?>>
                                                        <?php echo e(getBusinessUnit($business_unit->id)); ?>

                                                    </option>
                                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                            </select>
                                        </div>

                                        <div class="col-md-4 mb-3 form-input">
                                            <label for="safety_brief_type_id" class="form-label ">Safety Briefing Material
                                                Type</label>
                                            <select name="safety_brief_type_id" id="safety_brief_type_id"
                                                class=" form-control select2" style="width: 100%">
                                                <option value="">Select Type</option>
                                                <option value="<?php echo e(encryptId(1)); ?>"
                                                    <?php echo e(SAFETY_BRIEF_MATERIAL_VISITOR == $safetyBriefing->safety_brief_type_id ? 'selected' : ''); ?>>
                                                    Visitor</option>
                                                <option value="<?php echo e(encryptId(2)); ?>"
                                                    <?php echo e(SAFETY_BRIEF_MATERIAL_CONTRACTOR == $safetyBriefing->safety_brief_type_id ? 'selected' : ''); ?>>
                                                    Contractor</option>
                                            </select>
                                        </div>

                                        <div class="col-md-4 mb-3 form-input">
                                            <label for="safety_brief_location_id" class="form-label">Location</label>
                                            <select name="safety_brief_location_id" id="safety_brief_location_id"
                                                class="form-control select2" style="width: 100%">
                                                <option value="">Select Location</option>
                                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $locations; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $location): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                                                    <option value="<?php echo e(encryptId($location->id)); ?>"
                                                        <?php if($location->id == $safetyBriefing->location_id): ?> selected <?php endif; ?>>
                                                        <?php echo e(getLocationName($location->id)); ?>

                                                    </option>
                                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                            </select>
                                        </div>

                                        <div class="col-md-4 form-input">
                                            <label for="safety_briefing_name" class="form-label require">Safety Briefing
                                                Material Name</label>
                                            <input type="text" name="safety_briefing_name" class="form-control"
                                                id="safety_briefing_name"
                                                value="<?php echo e($safetyBriefing->safety_brefing_material); ?>">
                                        </div>

                                        <div class="col-md-4 form-input">
                                            <label for="no_of_workers" class="form-label require">Passing Score</label>
                                            <select name="no_of_workers" class="form-control select2" id="no_of_workers">
                                                <option value="">Select Score</option>
                                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php for($i = 5; $i <= 10; $i++): ?>
                                                    <option value="<?php echo e(encryptId($i)); ?>"
                                                        <?php echo e($safetyBriefing->passing_score == $i ? 'selected' : ''); ?>>
                                                        <?php echo e($i); ?>

                                                    </option>
                                                <?php endfor; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                            </select>
                                        </div>

                                        <div class="col-md-4 form-input">
                                            <label for="safety_briefing_name" class="form-label require">Quiz Question
                                                Name</label>
                                            <input type="text" name="safety_briefing_name" class="form-control"
                                                id="safety_briefing_name"
                                                value="<?php echo e($safetyBriefing->quiz_question_name); ?>">
                                        </div>

                                        <div class="col-md-4 form-input d-none" id="lineContainer">
                                            <label for="safety_brief_line_id" class="form-label require">Line</label>
                                            <select name="safety_brief_line_id" class="form-control select2"
                                                id="safety_brief_line_id" required>
                                                <option value="" selected>Select Line</option>
                                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $lines; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $line): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                                                    <option value="<?php echo e(encryptId($line->id)); ?>"
                                                        <?php if($line->id == $safetyBriefing->line_id): ?> selected <?php endif; ?>>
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

                                        <div class="col-md-12">
                                            <div class="col-md-6">
                                                <label for="video" class="form-label">Upload Video</label>
                                                <div class="col-md-3 mb-3 d-flex flex-column">
                                                    <video id="videoPreview" width="250" height="150" controls>
                                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!empty($safety_briefing_video)): ?>
                                                            <source
                                                                src="<?php echo e(asset('storage/' . $safety_briefing_video->file_path)); ?>"
                                                                type="video/mp4">
                                                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                                    </video>
                                                    <input type="hidden" name="old_video"
                                                        value="<?php echo e($safety_briefing_video->file_original_name ?? null); ?>">
                                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['video'];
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
                                                <div class="col-md-6">
                                                    <label for="video" class="form-label">Change Video (Max: 20MB, MP4
                                                        only)</label>
                                                    <input type="file" name="video" class="form-control"
                                                        id="video" accept="video/mp4,video/quicktime">
                                                    <small class="text-danger d-none" id="videoError"></small>
                                                </div>
                                            </div>
                                        </div>


                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $safetyBriefingQuestions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $question): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                                            <input type="hidden" name="question_id[]" value="<?php echo e($question->id); ?>">
                                            <div class="col-md-12">
                                                <div class="shadow p-3 mb-5 bg-white rounded">
                                                    <div class="card-body">
                                                        <div class="d-flex gap-2">
                                                            <div class="col-md-6 form-input">
                                                                <label for="safety_briefing_quiz_questions"
                                                                    class="form-label require">Question
                                                                    <?php echo e($index + 1); ?> (English)</label>
                                                                <input type="text"
                                                                    name="safety_briefing_quiz_questions_english[]"
                                                                    class="form-control"
                                                                    value="<?php echo e($question->quiz_question_name_eng); ?>">
                                                            </div>

                                                            <div class="col-md-6 form-input">
                                                                <label for="safety_briefing_quiz_questions"
                                                                    class="form-label require">Question
                                                                    <?php echo e($index + 1); ?> (Malay)</label>
                                                                <input type="text"
                                                                    name="safety_briefing_quiz_questions_malay[]"
                                                                    class="form-control"
                                                                    value="<?php echo e($question->quiz_question_name_malay); ?>">
                                                            </div>
                                                        </div>

                                                        <div class="row mt-2">
                                                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php for($i = 1; $i <= 4; $i++): ?>
                                                                <div class="col-md-3 form-input">
                                                                    <label class="form-label require">Option
                                                                        <?php echo e($i); ?> (English)</label>
                                                                    <input type="text"
                                                                        name="safety_briefing_quiz_que_eng_<?php echo e($i); ?>[]"
                                                                        class="form-control"
                                                                        value="<?php echo e($question['options_eng_' . $i]); ?>">
                                                                </div>
                                                                <div class="col-md-3 form-input">
                                                                    <label class="form-label require">Option
                                                                        <?php echo e($i); ?> (Malay)</label>
                                                                    <input type="text"
                                                                        name="safety_briefing_quiz_que_malay_<?php echo e($i); ?>[]"
                                                                        class="form-control"
                                                                        value="<?php echo e($question['options_malay_' . $i]); ?>">
                                                                </div>
                                                            <?php endfor; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                                        </div>

                                                        <div class="row mt-3">
                                                            <div class="col-md-6 form-input">
                                                                <label class="form-label require">Correct Answer
                                                                    (English)</label>
                                                                <input type="text"
                                                                    name="safety_briefing_correct_ans_eng[]"
                                                                    class="form-control"
                                                                    value="<?php echo e($question->correct_ans_eng); ?>">
                                                            </div>
                                                            <div class="col-md-6 form-input">
                                                                <label class="form-label require">Correct Answer
                                                                    (Malay)</label>
                                                                <input type="text"
                                                                    name="safety_briefing_correct_ans_malay[]"
                                                                    class="form-control"
                                                                    value="<?php echo e($question->correct_ans_malay); ?>">
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>







                                    </div>
                                </div>
                                <div class="row card-bottom d-flex">
                                    <div class="col-12 mt-2 mb-3 text-end">
                                        <hr>
                                        <button type="reset" id="resetform" class="btn btn-danger "
                                            data-bs-toggle="tooltip" title="Reset">Reset</button>
                                        <button class="btn btn-primary " type="submit" data-bs-toggle="tooltip"
                                            title="Update">Update</button>
                                    </div>
                                </div>
                            </form>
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


            document.getElementById('video').addEventListener('change', function(event) {
                var videoPreview = document.getElementById('videoPreview');
                var file = event.target.files[0];

                if (file) {
                    var objectURL = URL.createObjectURL(file);

                    videoPreview.src = objectURL;
                    videoPreview.load();
                }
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

        $.validator.addMethod("customRegex", function(value, element, regex) {
            return this.optional(element) || regex.test(value);
        }, "Only alphanumeric characters and - _ ‘ “ ( ) are allowed");


        $(function() {
            $('#safety_brief_material_add').validate({
                rules: {
                    safety_briefing_name: {
                        required: true,
                        customRegex: /^[a-zA-Z0-9\-_'"()]+$/
                    },
                    safety_brief_business_unit_id: {
                        required: true
                    },
                    safety_brief_type_id: {
                        required: true
                    },
                    safety_brief_location_id: {
                        required: true
                    },

                },
                messages: {
                    safety_briefing_name: {
                        required: "<?php echo e(__('Safety Briefing Name is Required')); ?>",
                        customRegex: "<?php echo e(__('Only alphanumeric characters are allowed')); ?>"
                    },
                    safety_brief_business_unit_id: {
                        required: "<?php echo e(__('Business Unit is Required')); ?>"
                    },
                    safety_brief_type_id: {
                        required: "<?php echo e(__('Type Name is Required')); ?>"
                    },
                    safety_brief_location_id: {
                        required: "<?php echo e(__('Location Name is Required')); ?>"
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
                    validator.errorList.forEach(function(error) {});
                }
            });
        });
    </script>
    <script>
        $(document).ready(function() {
            let sub_loca_id = '<?php echo e(encryptId($safetyBriefing->sub_location_id)); ?>';
            let type_id = "<?php echo e(encryptId($safetyBriefing->type_id)); ?>";

            function loadTypeData() {
                let safety_brief_line_id = $("#safety_brief_line_id").val();
                let type_id = '<?php echo e(encryptId($safetyBriefing->type_id)); ?>';
                let type_dropdown_id = $("#type_id");

                if (safety_brief_line_id) {
                    $.ajax({
                        url: '<?php echo e(url('learning-management/safety-briefing-material/type-list')); ?>/' +
                            safety_brief_line_id,
                        type: 'GET',
                        dataType: 'json',
                        success: function(response) {
                            type_dropdown_id.empty().append(
                                '<option value="" selected>Select Type Name</option>');
                            if (response && response.length > 0) {
                                $.each(response, function(index, type) {
                                    let selected = type.id == type_id ? "selected" : "";
                                    type_dropdown_id.append(
                                        `<option value="${type.id}" ${selected}>${type.name}</option>`
                                    );
                                });
                            }
                            $("#typeContainer").removeClass('d-none');
                            $("#sub_location_name").empty().append(
                                '<option value="" selected>Select Sub Location Name</option>'
                            );
                        },
                        error: function(xhr) {
                            console.error("Error loading types:", xhr.responseText);
                        }
                    });
                }
            }


            function loadSubLocationData(type_id) {
                let sub_location_id = <?php echo json_encode($safetyBriefing->sub_location_id, 15, 512) ?>;

                if (type_id) {
                    $.ajax({
                        url: '<?php echo e(url('learning-management/safety-briefing-material/sub-location')); ?>/' +
                            type_id,
                        type: 'GET',
                        dataType: 'json',
                        success: function(response) {
                            let $subLocationDropdown = $("#sub_location_name");
                            $subLocationDropdown.empty().append(
                                '<option value=""  selected>Select Sub Location Name</option>'
                            );

                            if (response && response.length > 0) {
                                $.each(response, function(index, subLocation) {
                                    let selected = subLocation.id == sub_location_id ?
                                        "selected" : "";
                                    $subLocationDropdown.append(
                                        `<option value="${subLocation.id}" ${selected}>${subLocation.sub_location_name}</option>`
                                    );
                                });
                            }
                        },
                        error: function(xhr) {
                            console.error("Error loading sub locations:", xhr.responseText);
                        }
                    });
                }
            }

            $("#safety_brief_line_id").on("change", function() {
                loadTypeData();
                loadSubLocationData(type_id);
            });

            $("#type_id").on("change", function() {
                let type_id = $(this).val();
                if (type_id) {
                    loadSubLocationData(type_id);
                }
            });



            if ($('#safety_brief_line_id').val()) {
                $('#safety_brief_line_id').trigger('change');
            }

            if ($('#type_id').val()) {
                $('#type_id').trigger('change');
            }
        });
    </script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('admin.layouts.layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp8.2\htdocs\NeoEHS_Laravel_Complete_Pack\resources\views\admin\learning_management\master\safety_briefing_material\edit.blade.php ENDPATH**/ ?>