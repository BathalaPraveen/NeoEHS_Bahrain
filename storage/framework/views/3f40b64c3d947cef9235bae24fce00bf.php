<?php $__env->startSection('title', 'View HSE Training'); ?>
<?php $__env->startSection('pageurl', admin_url('trng/training/view')); ?>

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
                        <li class="breadcrumb-item">HSE Training</li>
                        <li class="breadcrumb-item active" aria-current="page">HSE Training view</li>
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
                                        <h5 class="card-title">HSE Training</h5>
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
                                                        <td width="20%"><b class="require"><?php echo e(__('common.company_name')); ?></b></td>
                                                        <td width="5%">:</td>
                                                        <td width="25%">
                                                            <?php echo e(getCompanyname($trData->tr_comp_id ?? '-')); ?>

                                                        </td>

                                                        <td width="20%"><b class="require"><?php echo e(__('common.loc_name')); ?></b></td>
                                                        <td width="5%">:</td>
                                                        <td width="25%">
                                                            <?php echo e(getLocationname($trData->tr_area_id ?? '-')); ?>

                                                        </td>
                                                    </tr>

                                                    <tr>
                                                        <td><b class="require"><?php echo e(__('common.unit_name')); ?></b></td>
                                                        <td>:</td>
                                                        <td>
                                                            <?php echo e(getUnitname($trData->tr_unit_id ?? '-')); ?>

                                                        </td>

                                                        <td><b class="require"><?php echo e(__('common.dept_name')); ?></b></td>
                                                        <td>:</td>
                                                        <td>
                                                            <?php echo e(getDepartment($trData->tr_dept_id ?? '-')); ?>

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
                                            <b>Trainng Details</b>
                                        </div>

                                        <div class="card-body p-0">
                                            <table class="table table-bordered mb-0">
                                                <tbody>
                                                    <tr>
                                                        <td width="20%"><b>Training Title</b></td>
                                                        <td width="5%">:</td>
                                                        <td colspan="4">
                                                            <?php echo e($trData->tr_title ?? '-'); ?>

                                                        </td>
                                                    </tr>

                                                    <tr>
                                                        <td><b>Faculty Name</b></td>
                                                        <td>:</td>
                                                        <td colspan="4">
                                                            <?php echo e($trData->tr_conducted_by ?? '-'); ?>

                                                        </td>
                                                    </tr>

                                                    <tr>
                                                        <td><b>Start Date</b></td>
                                                        <td>:</td>
                                                        <td>
                                                            <?php echo e($trData->tr_start_date
                                                        ? Displaydateformat($trData->tr_start_date)
                                                        : '-'); ?>

                                                        </td>

                                                        <td><b>End Date</b></td>
                                                        <td>:</td>
                                                        <td>
                                                            <?php echo e($trData->tr_end_date
                                                        ? Displaydateformat($trData->tr_end_date)
                                                        : '-'); ?>

                                                        </td>

                                                    </tr>

                                                    <tr>
                                                        <td><b>Start Time</b></td>
                                                        <td>:</td>
                                                        <td>
                                                            <?php echo e($trData->tr_start_time ?? '-'); ?>

                                                        </td>
                                                        <td><b>End Time</b></td>
                                                        <td>:</td>
                                                        <td colspan="4">
                                                            <?php echo e($trData->tr_end_time ?? '-'); ?>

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
                                            <b>Employee Details</b>
                                        </div>

                                        <div class="card-body p-0">
                                            <table class="table table-bordered mb-0">
                                                <tbody>

                                                    <tr>
                                                        <td width="20%"><b>Unit</b></td>
                                                        <td width="5%">:</td>
                                                        <td>
                                                            <?php echo e(!empty($viewUnits) ? implode(', ', $viewUnits) : '-'); ?>

                                                        </td>
                                                    </tr>

                                                    <tr>
                                                        <td><b>Designation</b></td>
                                                        <td>:</td>
                                                        <td>
                                                            <?php echo e(!empty($viewDesignations) ? implode(', ', $viewDesignations) : '-'); ?>

                                                        </td>
                                                    </tr>

                                                    <tr>
                                                        <td><b>Employees</b></td>
                                                        <td>:</td>
                                                        <td>
                                                            <?php echo e(!empty($viewEmployees) ? implode(', ', $viewEmployees) : '-'); ?>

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
                                            <b>Other Employee Details</b>
                                        </div>

                                        <div class="card-body p-0">
                                            <table class="table table-bordered mb-0">
                                                <tbody>

                                                    <tr>
                                                        <td width="20%"><b>Name</b></td>
                                                        <td width="5%">:</td>
                                                        <td>
                                                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(isset($otherList) && $otherList->count()): ?>
                                                            <?php echo e($otherList->pluck('other_employee_name')->implode(', ')); ?>

                                                            <?php else: ?>
                                                            -
                                                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                                        </td>
                                                    </tr>

                                                    <tr>
                                                        <td><b>Phone Number</b></td>
                                                        <td>:</td>
                                                        <td>
                                                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(isset($otherList) && $otherList->count()): ?>
                                                            <?php echo e($otherList->pluck('other_phone_number')->implode(', ')); ?>

                                                            <?php else: ?>
                                                            -
                                                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                                        </td>
                                                    </tr>

                                                    <tr>
                                                        <td><b>Remarks</b></td>
                                                        <td>:</td>
                                                        <td>
                                                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(isset($otherList) && $otherList->count()): ?>
                                                            <?php echo e($otherList->pluck('other_remarks')->implode(', ')); ?>

                                                            <?php else: ?>
                                                            -
                                                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                                        </td>
                                                    </tr>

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
<?php echo $__env->make('admin.layouts.layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp8.2\htdocs\NeoEHS_Laravel_Complete_Pack\resources\views\trng\training\view.blade.php ENDPATH**/ ?>