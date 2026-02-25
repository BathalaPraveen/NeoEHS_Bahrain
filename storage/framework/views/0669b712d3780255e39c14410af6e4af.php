<?php $__env->startSection('title', 'FeedBack Form'); ?>
<?php $__env->startSection('pageurl', admin_url('trng/training/list')); ?>

<?php $__env->startSection('style'); ?>
<style>

    label.error {
    color: #dc3545 !important;
}

form label.error {
    color: #dc3545 !important;
}

#attendenceView label.error {
    color: #dc3545 !important;
}
    .require::after {
        content: ' *';
        color: red;
    }



</style>

<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>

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
                        <li class="breadcrumb-item">Training Management</li>
                        <li class="breadcrumb-item">HSE Training</li>
                        <li class="breadcrumb-item active" aria-current="page">Feedback Details</li>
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
                                        <h5 class="card-title">Feedback Details</h5>
                                    </div>
                                    <div class="ms-auto">

                                        <?php if (isset($component)) { $__componentOriginalac7f69088198ba705a69e62a8d0c30a0 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalac7f69088198ba705a69e62a8d0c30a0 = $attributes; } ?>
<?php $component = App\View\Components\ButtonBack::resolve(['href' => ''.e(admin_url('trng/training/list')).''] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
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
                            <form method="POST" id="attendenceView" action="<?php echo e(admin_url('trng/training/savefeedbackform')); ?>" enctype="multipart/form-data">

                                <div class="row">
                                    <div class="col-12">
                                        <div class="card p-3">
                                            <div class="card-header m-0"
                                                style="background:#203669;padding:10px;color:#fff;">
                                                <b>Basic Details</b>
                                            </div>
                                            <input type="hidden" name="fk_tr_ev_id" value="<?php echo e($emptrngData->tr_ev_auto_id); ?>">
                                            <input type="hidden" name="employee_type" value="<?php echo e($emptrngData->employee_type); ?>">
                                            <input type="hidden" name="fk_tr_main_id" value="<?php echo e($emptrngData->fk_tr_main_auto_id); ?>">
                                            <input type="hidden" name="performed_by" value="<?php echo e($user_id); ?>">
                                            <div class="card-body p-0">
                                                <table class="table table-bordered mb-0">
                                                    <tbody>
                                                        <tr>
                                                            <td width="20%"><b>Reporter</b></td>
                                                            <td width="5%">:</td>
                                                            <td width="25%"><?php echo e($username); ?></td>

                                                            <td width="20%"><b><?php echo e(__('common.des_name')); ?></b></td>
                                                            <td width="5%">:</td>
                                                            <td width="25%"><?php echo e($Designation); ?></td>
                                                        </tr>

                                                        <tr>
                                                            <td><b>Reported Date & Time</b></td>
                                                            <td>:</td>
                                                            <td><?php echo e(Displaydatetimeformat($currentDateTime)); ?></td>
                                                            <td width="20%"><b>Induction Conducted By</b></td>
                                                            <td width="5%">:</td>
                                                            <td colspan="4">
                                                                <?php echo e($hseData->tr_conducted_by ?? '-'); ?>

                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td width="20%"><b class="require"><?php echo e(__('common.company_name')); ?></b></td>
                                                            <td width="5%">:</td>
                                                            <td width="25%">
                                                                <?php echo e(getCompanyname($hseData->tr_comp_id ?? '-')); ?>

                                                            </td>

                                                            <td width="20%"><b class="require"><?php echo e(__('common.loc_name')); ?></b></td>
                                                            <td width="5%">:</td>
                                                            <td width="25%">
                                                                <?php echo e(getLocationname($hseData->tr_area_id ?? '-')); ?>

                                                            </td>
                                                        </tr>

                                                        <tr>
                                                            <td><b class="require"><?php echo e(__('common.unit_name')); ?></b></td>
                                                            <td>:</td>
                                                            <td>
                                                                <?php echo e(getUnitname($hseData->tr_unit_id ?? '-')); ?>

                                                            </td>

                                                            <td><b class="require"><?php echo e(__('common.dept_name')); ?></b></td>
                                                            <td>:</td>
                                                            <td>
                                                                <?php echo e(getDepartment($hseData->tr_dept_id ?? '-')); ?>

                                                            </td>
                                                        </tr>


                                                        <tr>
                                                            <td><b>Start Date</b></td>
                                                            <td>:</td>
                                                            <td>
                                                                <?php echo e($hseData->tr_start_date
                                                        ? Displaydateformat($hseData->tr_start_date)
                                                        : '-'); ?>

                                                            </td>

                                                            <td><b>End Date</b></td>
                                                            <td>:</td>
                                                            <td>
                                                                <?php echo e($hseData->tr_end_date
                                                        ? Displaydateformat($hseData->tr_end_date)
                                                        : '-'); ?>

                                                            </td>

                                                        </tr>

                                                        <tr>
                                                            <td><b>Start Time</b></td>
                                                            <td>:</td>
                                                            <td>
                                                                <?php echo e($hseData->tr_start_time ?? '-'); ?>

                                                            </td>
                                                            <td><b>End Time</b></td>
                                                            <td>:</td>
                                                            <td colspan="4">
                                                                <?php echo e($hseData->tr_end_time ?? '-'); ?>

                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td><b>Faculty Name</b></td>
                                                            <td>:</td>
                                                            <td colspan="4">
                                                                <?php echo e($hseData->tr_venue_desc ?? '-'); ?>

                                                            </td>
                                                        </tr>

                                                    </tbody>
                                                </table>
                                            </div>


                                        </div>
                                    </div>

                                    <?php echo csrf_field(); ?>
                                    <div class="col-12 mt-4">
                                        <div class="card p-3">
                                            <div class="card-header m-0 text-white"
                                                style="background:#000;padding:12px 15px;border-radius:4px;">
                                                <b>FEEDBACK DETAILS</b>
                                            </div>

                                            <div class="card-body pt-3">

                                                
                                                <div class="table-responsive">
                                                    <table class="table table-bordered">
                                                        <thead class="table-dark">
                                                            <tr>
                                                                <th>S.No</th>
                                                                <th>Feedback Question</th>
                                                                <th>Strongly Agree</th>
                                                                <th>Agree</th>
                                                                <th>Neutral</th>
                                                                <th>Disagree</th>
                                                                <th>Strongly Disagree</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $feedbackquestions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $question): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                                                            <?php $row = $index + 1; ?>
                                                            <tr>
                                                                <td><?php echo e($row); ?></td>
                                                                <td><?php echo e($question->question); ?></td>

                                                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php for($i = 1; $i <= 5; $i++): ?>
                                                                    <td class="text-center">
                                                                    <input type="radio"
                                                                        name="feedback[<?php echo e($row); ?>][rating]"
                                                                        value="<?php echo e($i); ?>"
                                                                        <?php echo e((isset($feedbackMap[$question->id]) && $feedbackMap[$question->id] == $i) ? 'checked' : ''); ?>

                                                                        required>

                                                                    </td>
                                                                    <?php endfor; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                                                                    <input type="hidden"
                                                                        name="feedback[<?php echo e($row); ?>][question_id]"
                                                                        value="<?php echo e($question->id); ?>">
                                                            </tr>
                                                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                                            <tr>
                                                                <td colspan="7" class="text-center">No Feedback Questions Available</td>
                                                            </tr>
                                                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                                        </tbody>
                                                    </table>
                                                </div>

                                                
                                                <div class="form-group mt-4">
                                                    <label class="require"><b>Overall Training Rating</b></label><br>
                                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = ['Excellent','Good','Average','Poor','Very Poor']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                                                    <label class="me-3">
                                                        <input type="radio"
                                                            name="tr_overall_rating"
                                                            value="<?php echo e($key+1); ?>"
                                                            <?php echo e((isset($emptrngData->tr_overall_rating) && $emptrngData->tr_overall_rating == ($key+1)) ? 'checked' : ''); ?>

                                                            required>
                                                        <?php echo e($label); ?>

                                                    </label>
                                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                                    <div class="overall_error_message"></div>
                                                </div>

                                                
                                                <div class="form-group mt-3">
                                                    <label class="require"><b>Three main aspects you learned</b></label>
                                                    <textarea name="tr_learnings_desc"
                                                        class="form-control"
                                                        rows="3"
                                                        required><?php echo e(old('tr_learnings_desc', $emptrngData->tr_learnings_desc ?? '')); ?></textarea>

                                                </div>

                                                
                                                <div class="form-group mt-3">
                                                    <label class="require"><b>Other Comments</b></label>
                                                    <textarea name="other_comments"
                                                        class="form-control"
                                                        rows="3"
                                                        required><?php echo e(old('other_comments', $emptrngData->other_comments ?? '')); ?></textarea>

                                                </div>

                                            </div>
                                        </div>

                                    </div>





                                    <div class="btn-submit-section d-flex justify-content-end mt-3 pe-3">
                                        <?php if (isset($component)) { $__componentOriginalb2263bb965631cc0b581535af1f1cd26 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalb2263bb965631cc0b581535af1f1cd26 = $attributes; } ?>
<?php $component = App\View\Components\ButtonSubmit::resolve(['class' => 'submit'] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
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

                            </form>




                        </div>
                    </div>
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
<script type="text/javascript">
    $(document).ready(function() {

        function toggleAttendanceMethod() {
            let method = $('input[name="attendance_method"]:checked').val();

            if (method == '1') {
                $('#by_system_section').show();
                $('#by_manual_section').hide();
            } else {
                $('#by_system_section').hide();
                $('#by_manual_section').show();
            }
        }


        $('input[name="attendance_method"]').on('change', toggleAttendanceMethod);

        toggleAttendanceMethod();
        $("#attendenceView").validate({
            ignore: [],
            rules: {
                "tr_overall_rating": {
                    required: true
                },
                "tr_learnings_desc": {
                    required: true
                },
                "other_comments": {
                    required: true
                },
            },
            messages: {
                "tr_overall_rating": {
                    required: "Overall Rating is Required"
                },
                "tr_learnings_desc": {
                    required: "Three main aspects is Required"
                },
                "other_comments": {
                    required: "Other Comments is Required"
                },
            },
            errorPlacement: function(error, element) {

                if (element.hasClass('select2')) {
                    error.insertAfter(element.next('span'));
                } else if (element.attr('name') == 'nom[1][attendance]') {
                    error.appendTo('span#assetDetail_error');
                } else if (element.attr('name') == 'tr_overall_rating') {
                    error.appendTo('.overall_error_message');
                } else {
                    error.insertAfter(element);
                }

            },

            submitHandler: function(form) {
                form.submit();
            }
        });

    });
</script>


<?php $__env->stopPush(); ?>
<?php echo $__env->make('admin.layouts.layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp8.2\htdocs\NeoEHS_Laravel_Complete_Pack\resources\views\trng\training\feedbackfrom.blade.php ENDPATH**/ ?>