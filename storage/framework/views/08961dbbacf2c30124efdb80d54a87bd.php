<?php $__env->startSection('title', 'HSE Induction Employee Test Report'); ?>

<style>
    * {
        font-family: calibri;
        color: #333;
        font-size: 11px;
        line-height: 15px;
    }

    .full-width {
        width: 100%;
    }

    .table {
        width: 100%;
        border: 1px solid #bfbebe;
        margin-bottom: 15px;
    }

    .table td {
        padding: 6px;
        vertical-align: top;
    }

    .thead {
        background-color: #004EA3;
        color: #fff;
        font-weight: bold;
    }
</style>

<?php $__env->startSection('pdf'); ?>

<?php
$employeeName = $testData[0]->employee_name ?? '-';
$trUniId = $getdata->tr_uni_id ?? '-';
?>



<table class="table full-width">
    <tr class="thead">
        <td colspan="3">Basic Details</td>
    </tr>
    <tr>
        <td><b>Employee Name</b></td>
        <td>:</td>
        <td><?php echo e($employeeName); ?></td>
    </tr>
    <tr>
        <td><b>HSE Induction ID</b></td>
        <td>:</td>
        <td><?php echo e($trUniId); ?></td>
    </tr>
    <tr>
        <td><b>Score</b></td>
        <td>:</td>
        <td><?php echo e($score); ?></td>
    </tr>
</table>


<table class="table full-width">
    <tr class="thead">
        <td colspan="4">Assessment Details</td>
    </tr>

    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!empty($testData) && count($testData) > 0): ?>

    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $testData; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $row): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>

    <?php
    $answerMap = [
    1 => $row->option_a,
    2 => $row->option_b,
    3 => $row->option_c,
    4 => $row->option_d,
    ];
    ?> <tr>
        <td colspan="4">
            <b>Question <?php echo e($index + 1); ?>:</b>
            <?php echo e($row->question); ?>


            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!empty($row->question_path)): ?>
            <br>
            <img src="<?php echo e(public_path($row->question_path)); ?>" width="60">
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </td>
    </tr>

    
    <tr>
        <td>
            <b>A:</b> <?php echo e($row->option_a); ?>

            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!empty($row->option_a_path)): ?>
            <br>
            <img src="<?php echo e(public_path($row->option_a_path)); ?>" width="50">
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </td>

        <td>
            <b>B:</b> <?php echo e($row->option_b); ?>

            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!empty($row->option_b_path)): ?>
            <br>
            <img src="<?php echo e(public_path($row->option_b_path)); ?>" width="50">
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </td>

        <td>
            <b>C:</b> <?php echo e($row->option_c); ?>

            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!empty($row->option_c_path)): ?>
            <br>
            <img src="<?php echo e(public_path($row->option_c_path)); ?>" width="50">
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </td>

        <td>
            <b>D:</b> <?php echo e($row->option_d); ?>

            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!empty($row->option_d_path)): ?>
            <br>
            <img src="<?php echo e(public_path($row->option_d_path)); ?>" width="50">
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </td>
    </tr>

    
    <tr>
        <td colspan="4">
            <b>Correct Answer:</b> <?php echo e($answerMap[$row->correct_ans] ?? '-'); ?>


        </td>
    </tr>

    
    <tr>
        <td colspan="4">
            <b>Your Answer:</b> <?php echo e($answerMap[$row->given_ans] ?? '-'); ?>


        </td>
    </tr>

    
    <tr>
        <td colspan="4">
            <hr>
        </td>
    </tr>

    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>

    <?php else: ?>
    <tr>
        <td colspan="4" align="center"><b>No Data Available</b></td>
    </tr>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
</table>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('admin.layouts.pdf-layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp8.2\htdocs\NeoEHS_Laravel_Complete_Pack\resources\views\trng\induction\assessmentpdf.blade.php ENDPATH**/ ?>