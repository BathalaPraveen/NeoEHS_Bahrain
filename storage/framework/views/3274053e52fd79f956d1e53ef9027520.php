<?php $__env->startSection('title', 'View Visitor Induction'); ?>
<?php $__env->startSection('pageurl', admin_url('trng/visitor/view')); ?>

<?php $__env->startSection('style'); ?>
<style>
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
                        <li class="breadcrumb-item">Visitor Induction</li>
                        <li class="breadcrumb-item active" aria-current="page">Visitor Induction view</li>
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
                                        <h5 class="card-title">Visitor Induction</h5>
                                    </div>
                                    <div class="ms-auto">

                                        <?php if (isset($component)) { $__componentOriginalac7f69088198ba705a69e62a8d0c30a0 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalac7f69088198ba705a69e62a8d0c30a0 = $attributes; } ?>
<?php $component = App\View\Components\ButtonBack::resolve(['href' => ''.e(admin_url('trng/visitor/list')).''] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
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

                            <div class="row">
                                <div class="col-12">
                                    <div class="card p-3">
                                        <div class="card-header m-0"
                                            style="background:#203669;padding:10px;color:#fff;">
                                            <b>Reporter Details</b>
                                        </div>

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
                                                        <td colspan="4"><?php echo e(Displaydatetimeformat($currentDateTime)); ?></td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-12 mt-4">
                                    <div class="card p-3">
                                        <div class="card-header m-0"
                                            style="background:#203669;padding:10px;color:#fff;">
                                            <b>Operating Management Details</b>
                                        </div>

                                        <div class="card-body p-0">
                                            <table class="table table-bordered mb-0">
                                                <tbody>
                                                    <tr>
                                                        <td width="20%"><b class=""><?php echo e(__('common.company_name')); ?></b></td>
                                                        <td width="5%">:</td>
                                                        <td width="25%">
                                                            <?php echo e(getCompanyname($visitorData->vst_comp_id ?? '-')); ?>

                                                        </td>

                                                        <td width="20%"><b class=""><?php echo e(__('common.loc_name')); ?></b></td>
                                                        <td width="5%">:</td>
                                                        <td width="25%">
                                                            <?php echo e(getLocationname($visitorData->vst_area_id ?? '-')); ?>

                                                        </td>
                                                    </tr>

                                                    <tr>
                                                        <td><b class=""><?php echo e(__('common.unit_name')); ?></b></td>
                                                        <td>:</td>
                                                        <td>
                                                            <?php echo e(getUnitname($visitorData->vst_unit_id ?? '-')); ?>

                                                        </td>

                                                        <td><b class=""><?php echo e(__('common.dept_name')); ?></b></td>
                                                        <td>:</td>
                                                        <td>
                                                            <?php echo e(getDepartment($visitorData->vst_dept_id ?? '-')); ?>

                                                        </td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </div>

                                    </div>
                                </div>

                                <div class="col-12 mt-4">
                                    <div class="card p-3">
                                        <div class="card-header m-0"
                                            style="background:#203669;padding:10px;color:#fff;">
                                            <b>Induction Details</b>
                                        </div>

                                        <div class="card-body p-0">
                                            <table class="table table-bordered mb-0">
                                                <tbody>
                                                    <tr>
                                                        <td width="20%"><b>Venue Description</b></td>
                                                        <td width="5%">:</td>
                                                        <td colspan="4">
                                                            <?php echo e($visitorData->vst_venue_desc ?? '-'); ?>

                                                        </td>
                                                    </tr>

                                                    <tr>
                                                        <td><b>Induction Description</b></td>
                                                        <td>:</td>
                                                        <td colspan="4">
                                                            <?php echo e($visitorData->vst_induction_desc ?? '-'); ?>

                                                        </td>
                                                    </tr>

                                                    <tr>
                                                        <td><b>Conducted By</b></td>
                                                        <td>:</td>
                                                        <td>
                                                            <?php echo e($visitorData->vst_conducted_by ?? '-'); ?>

                                                        </td>

                                                        <td><b>Start Date</b></td>
                                                        <td>:</td>
                                                        <td>
                                                            <?php echo e($visitorData->vst_start_date
                                ? Displaydateformat($visitorData->vst_start_date)
                                : '-'); ?>

                                                        </td>
                                                    </tr>

                                                    <tr>
                                                        <td><b>End Date</b></td>
                                                        <td>:</td>
                                                        <td>
                                                            <?php echo e($visitorData->vst_end_date
                                ? Displaydateformat($visitorData->vst_end_date)
                                : '-'); ?>

                                                        </td>

                                                        <td><b>Start Time</b></td>
                                                        <td>:</td>
                                                        <td>
                                                            <?php echo e($visitorData->vst_start_time ?? '-'); ?>

                                                        </td>
                                                    </tr>

                                                    <tr>
                                                        <td><b>End Time</b></td>
                                                        <td>:</td>
                                                        <td colspan="4">
                                                            <?php echo e($visitorData->vst_end_time ?? '-'); ?>

                                                        </td>
                                                    </tr>

                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-12 mt-5">
                                    <div class="card p-3">

                                        <div class="card-header m-0"
                                            style="background:#203669;padding:10px;color:#fff;">
                                            <b>Visitor Details (<?php echo e(count($visitorDetails)); ?>)</b>
                                        </div>

                                        <div class="card-body p-0">
                                            <table class="table table-bordered align-middle mb-0">
                                                <thead class="table-light">
                                                    <tr>
                                                        <th style="width:25%">Visitor Name</th>
                                                        <th style="width:25%">Signature</th>
                                                        <th style="width:20%">PPE</th>
                                                        <th style="width:20%">Status</th>
                                                        <th style="width:20%">Remarks</th>
                                                    </tr>
                                                </thead>

                                                <tbody>
                                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $visitorDetails; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $visitor): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                                                    <tr>
                                                        <td><?php echo e($visitor->name); ?></td>

                                                        <td>
                                                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($visitor->signature_uploaded): ?>
                                                            <img src="<?php echo e(asset('storage/'.$visitor->signature_uploaded)); ?>"
                                                                width="120" class="img-thumbnail">
                                                            <?php else: ?>
                                                            -
                                                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                                        </td>

                                                        <td>
                                                            <?php echo e(getPpe($visitor->extra_ppe)); ?>

                                                            </td>


                                                            <td>
                                                                <?php echo e($visitor_allowance[$visitor->is_allowed] ?? '-'); ?>

                                                            </td>

                                                            <td>
                                                                <?php echo e($visitor->remarks ?? '-'); ?>

                                                            </td>
                                                    </tr>
                                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                                    <tr>
                                                        <td colspan="5" class="text-center">No Visitors Found</td>
                                                    </tr>
                                                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                                </tbody>

                                            </table>
                                        </div>
                                    </div>
                                </div>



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
<script type="text/javascript"></script>
<?php $__env->stopPush(); ?>
<?php echo $__env->make('admin.layouts.layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp8.2\htdocs\NeoEHS_Laravel_Complete_Pack\resources\views\trng\visitor\view.blade.php ENDPATH**/ ?>