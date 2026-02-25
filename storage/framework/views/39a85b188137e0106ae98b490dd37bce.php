<?php $__env->startSection('title', 'Safety Briefing Material View'); ?>
<?php $__env->startSection('pageurl', admin_url('learning-management/safety-briefing-material/view')); ?>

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
                                            Briefing Material View</h5>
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
                            <form id="safety_brief_material_edit" novalidate method="POST" enctype="multipart/form-data">
                                <?php echo csrf_field(); ?>
                                <input type="hidden" name="id" value="<?php echo e(encryptId($safetyBriefing->id)); ?>">
                                <div class="p-4 border rounded">
                                    <div class="row g-3">
                                        <div class="col-md-4 form-input">
                                            <label for="safety_brief_id" class="form-label ">Safety
                                                Briefing Material ID</label>
                                            <p><?php echo e($safetyBriefing->safety_brefing_material_auto_id); ?></p>
                                        </div>

                                        <div class="col-md-4 mb-3 form-input">
                                            <label for="safety_brief_business_unit_name" class="form-label ">Business
                                                Unit</label>
                                            <p><?php echo e(getBusinessUnit($safetyBriefing->bu_id)); ?></p>
                                        </div>

                                        <div class="col-md-4 mb-3 form-input">
                                            <label for="safety_brief_type_name" class="form-label ">Safety Briefing Material
                                                Type</label>
                                            <p><?php echo e(getLearningManagementType($safetyBriefing->safety_brief_type_id)); ?></p>
                                        </div>

                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($safetyBriefing->bu_id != 1): ?>
                                            <div class="col-md-4 mb-3 form-input">
                                                <label for="safety_brief_location_name" class="form-label">Location</label>
                                                <p><?php echo e(getLocationName($safetyBriefing->location_id)); ?></p>
                                            </div>
                                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                                        <div class="col-md-4 form-input">
                                            <label for="safety_briefing_name" class="form-label ">Safety Briefing
                                                Material Name</label>
                                            <p><?php echo e($safetyBriefing->safety_brefing_material); ?></p>
                                        </div>

                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($safetyBriefing->line_id && $safetyBriefing->type_id && $safetyBriefing->sub_location_id): ?>
                                            <div class="col-md-4 form-input" id="lineContainer">
                                                <label for="safety_brief_line_id" class="form-label ">Line</label>
                                                <p><?php echo e(getLineNamebyId($safetyBriefing->line_id)); ?></p>
                                            </div>

                                            <div class="col-md-4 form-input" id="lineContainer">
                                                <label for="safety_brief_line_id" class="form-label ">Type</label>
                                                <p><?php echo e(getTypeNamebyId($safetyBriefing->type_id)); ?></p>
                                            </div>

                                            <div class="col-md-4 form-input" id="lineContainer">
                                                <label for="safety_brief_line_id" class="form-label ">Sub
                                                    Location</label>
                                                <p><?php echo e(getSubLocationName($safetyBriefing->sub_location_id)); ?></p>
                                            </div>
                                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                                        <div class="col-md-4 form-input">
                                            <label for="no_of_workers" class="form-label ">Passing Score</label>
                                            <p><?php echo e($safetyBriefing->passing_score); ?></p>
                                        </div>

                                        <div class="col-md-4 form-input">
                                            <label for="safety_briefing_name" class="form-label ">Quiz Question
                                                Name</label>
                                            <p><?php echo e($safetyBriefing->quiz_question_name); ?></p>
                                        </div>


                                        <div class="col-md-4">
                                            <label for="video" class="form-label">Upload Video</label>
                                            <div class="col-md-3 mb-3 d-flex flex-column">
                                                <video id="videoPreview" width="150" height="100" controls>
                                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!empty($safety_briefing_video)): ?>
                                                        <source
                                                            src="<?php echo e(asset('storage/' . $safety_briefing_video->file_path)); ?>"
                                                            type="video/mp4">
                                                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                                </video>
                                            </div>
                                        </div>

                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $safetyBriefingQuestions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $question): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                                            <input type="hidden" name="question_id[]" value="<?php echo e($question->id); ?>">
                                            <div class="col-md-12">
                                                <div class="card shadow-sm p-3 mb-4 bg-white rounded">
                                                    <div class="card-body">
                                                        <h5 class="card-title text-primary">Question <?php echo e($index + 1); ?>

                                                        </h5>

                                                        <div class="row">
                                                            <div class="col-md-6">
                                                                <label class="form-label fw-bold">Question (English)</label>
                                                                <input type="text"
                                                                    name="safety_briefing_quiz_questions_english[]"
                                                                    class="form-control"
                                                                    value="<?php echo e($question->quiz_question_name_eng); ?>"
                                                                    readonly>
                                                            </div>
                                                            <div class="col-md-6">
                                                                <label class="form-label fw-bold">Question (Malay)</label>
                                                                <input type="text"
                                                                    name="safety_briefing_quiz_questions_malay[]"
                                                                    class="form-control"
                                                                    value="<?php echo e($question->quiz_question_name_malay); ?>"
                                                                    readonly>
                                                            </div>
                                                        </div>

                                                        <div class="row mt-3">
                                                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php for($i = 1; $i <= 4; $i++): ?>
                                                                <div class="col-md-3">
                                                                    <label class="form-label">Option <?php echo e($i); ?>

                                                                        (English)</label>
                                                                    <input type="text"
                                                                        name="safety_briefing_quiz_que_eng_<?php echo e($i); ?>[]"
                                                                        class="form-control"
                                                                        value="<?php echo e($question['options_eng_' . $i]); ?>"
                                                                        readonly>
                                                                </div>
                                                                <div class="col-md-3">
                                                                    <label class="form-label">Option <?php echo e($i); ?>

                                                                        (Malay)</label>
                                                                    <input type="text"
                                                                        name="safety_briefing_quiz_que_malay_<?php echo e($i); ?>[]"
                                                                        class="form-control"
                                                                        value="<?php echo e($question['options_malay_' . $i]); ?>"
                                                                        readonly>
                                                                </div>
                                                            <?php endfor; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                                        </div>

                                                        <div class="row mt-3">
                                                            <div class="col-md-6">
                                                                <label class="form-label fw-bold">Correct Answer (English)
                                                                </label>
                                                                <input type="text"
                                                                    name="safety_briefing_correct_ans_eng[]"
                                                                    class="form-control"
                                                                    value="<?php echo e($question->correct_ans_eng); ?>" readonly>
                                                            </div>
                                                            <div class="col-md-6">
                                                                <label class="form-label fw-bold">Correct Answer (Malay)
                                                                </label>
                                                                <input type="text"
                                                                    name="safety_briefing_correct_ans_malay[]"
                                                                    class="form-control"
                                                                    value="<?php echo e($question->correct_ans_malay); ?>" readonly>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>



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

<?php echo $__env->make('admin.layouts.layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp8.2\htdocs\NeoEHS_Laravel_Complete_Pack\resources\views\admin\learning_management\master\safety_briefing_material\view.blade.php ENDPATH**/ ?>