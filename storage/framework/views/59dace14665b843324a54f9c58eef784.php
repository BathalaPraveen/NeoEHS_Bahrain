<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Employee Assessment</title>

    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Fancybox -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fancyapps/ui/dist/fancybox.css" />

    <style>
        body {
            background: #f4f6f9;
            font-family: 'Segoe UI', sans-serif;
        }

        .assessment-wrapper {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .assessment-card {
            width: 100%;
            max-width: 1100px;
            background: #fff;
            border-radius: 10px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, .1);
            overflow: hidden;
        }

        .assessment-header {
            background: #0d6efd;
            color: #fff;
            padding: 20px;
            text-align: center;
        }

        .assessment-header h3 {
            margin: 0;
            font-weight: 600;
            letter-spacing: 1px;
        }

        .assessment-body {
            padding: 25px;
        }

        .question-box {
            padding: 15px;
            border-radius: 8px;
            background: #f9fafb;
            margin-bottom: 20px;
        }

        .question-box strong {
            font-size: 18px;
        }

        .option-box {
            padding: 10px;
            border-radius: 6px;
            border: 1px solid #dee2e6;
            cursor: pointer;
            transition: .2s;
        }

        .option-box:hover {
            background: #e9f2ff;
            border-color: #0d6efd;
        }

        .option-box input {
            margin-right: 8px;
        }

        .option-box img,
        .question-box img {
            border-radius: 6px;
            margin-top: 5px;
            border: 1px solid #ddd;
        }

        .submit-btn {
            padding: 12px 40px;
            font-size: 16px;
            border-radius: 30px;
        }

        .score-box {
            background: #f1f8ff;
            padding: 25px;
            border-radius: 10px;
            text-align: center;
        }

        .score-box h4 {
            margin-bottom: 10px;
        }


        .submit-btn {
            display: block;
            margin: 0 auto;
        }

        .submit-divider {
            margin-left: auto;
            margin-right: auto;
        }

        .question-box .row {
            display: flex;
            flex-wrap: wrap;
            column-gap: 20px;
            row-gap: 12px;
        }

        .question-box .col-md-6 {
            flex: 0 0 calc(50% - 10px);
        }


        .option-box {
            border: none !important;
            background: transparent !important;
            padding: 6px 0;
            box-shadow: none;
        }

        .option-box:hover {
            background: transparent;
            border: none;
        }


        .option-box input[type="radio"] {
            margin-top: 0;
        }

        .option-box img {
            max-height: 40px;
        }

        .assessment-wrapper {
            min-height: auto;
        }
    </style>
</head>

<body>

    <div class="assessment-wrapper">
        <div class="assessment-card">

            <div class="assessment-header">
                <h3>EMPLOYEE ASSESSMENT</h3>
            </div>

            <div class="assessment-body">

                
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(session('success')): ?>
                <div class="alert alert-success"><?php echo e(session('success')); ?></div>
                <?php elseif(session('error')): ?>
                <div class="alert alert-danger"><?php echo e(session('error')); ?></div>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                <form method="POST" action="<?php echo e(admin_url('trng/hse/savetraining')); ?>">
                    <?php echo csrf_field(); ?>

                    <input type="hidden" name="main_mas[fk_training_id]" value="<?php echo e($editData->fk_training_id); ?>">
                    <input type="hidden" name="main_mas[fk_employee_id]" value="<?php echo e($editData->fk_employee_id); ?>">
                    <input type="hidden" name="main_mas[main_status]" value="<?php echo e($editData->main_status); ?>">

                    
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(in_array($editData->main_status, [2,4]) && $questions->count()): ?>
                    <div style="max-height:420px; overflow-y:auto;">

                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $questions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $question): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                        <div class="question-box">

                            <input type="hidden" name="Canswer[<?php echo e($question->id); ?>]" value="<?php echo e($question->correct_ans); ?>">

                            <strong><?php echo e($index + 1); ?>. <?php echo e($question->question); ?></strong>

                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($question->question_img): ?>
                            <div class="mt-2">
                                <a data-fancybox="question" href="<?php echo e(asset('storage/questions/'.$question->question_img)); ?>">
                                    <img src="<?php echo e(asset('storage/questions/'.$question->question_img)); ?>" width="120">
                                </a>
                            </div>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                            <div class="row mt-3">
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = ['a'=>1,'b'=>2,'c'=>3,'d'=>4]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $opt => $val): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                                <?php
                                $optText = 'option_'.$opt;
                                $optImg = 'option_'.$opt.'_img';
                                ?>

                                <div class="col-md-6 mb-2">
                                    <label class="option-box w-100">
                                        <input type="radio" name="answer[<?php echo e($question->id); ?>]" value="<?php echo e($val); ?>">
                                        <strong><?php echo e(strtoupper($opt)); ?>.</strong>
                                        <?php echo e($question->$optText); ?>


                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($question->$optImg): ?>
                                        <div class="mt-1">
                                            <a data-fancybox="opt<?php echo e($question->id); ?>" href="<?php echo e(asset('storage/questions/'.$question->$optImg)); ?>">
                                                <img src="<?php echo e(asset('storage/questions/'.$question->$optImg)); ?>" width="100">
                                            </a>
                                        </div>
                                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                                    </label>
                                </div>
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                            </div>

                        </div>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>

                    </div>
                    <hr class="submit-divider">

                    <div class="text-center mt-4">
                        <button type="submit" class="btn btn-success submit-btn">
                            SUBMIT ASSESSMENT
                        </button>
                    </div>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(in_array($editData->main_status, [3,5])): ?>
                    <div class="score-box">
                        <h4>Assessment Completed</h4>
                        <p>Your Score: <strong><?php echo e($score); ?></strong></p>

                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($percentage >= 70): ?>
                        <a href="<?php echo e(admin_url('trng/certificate/download/' . encryptId($editData->fk_employee_id) . '/' . encryptId($editData->fk_training_id))); ?>"
                            class="btn btn-danger mt-2">
                            Download Certificate
                        </a>
                        <?php else: ?>
                        <a href="<?php echo e(admin_url('trng/assessment/retest/' . encryptId($editData->fk_employee_id) . '/' . encryptId($editData->fk_training_id))); ?>"
                            class="btn btn-warning mt-2">
                            Retake Assessment
                        </a>
                        <p class="mt-2 text-danger">Score below 70%</p>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </div>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@fancyapps/ui/dist/fancybox.umd.js"></script>

</body>

</html><?php /**PATH C:\xampp8.2\htdocs\NeoEHS_Laravel_Complete_Pack\resources\views\trng\induction\training.blade.php ENDPATH**/ ?>