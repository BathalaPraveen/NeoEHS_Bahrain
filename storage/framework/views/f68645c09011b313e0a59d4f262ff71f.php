<?php $__env->startSection('title', 'Employee view'); ?>
<?php $__env->startSection('pageurl', admin_url('employee/list')); ?>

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
                        <li class="breadcrumb-item">Employee Management</li>
                        <li class="breadcrumb-item"><a href="<?php echo e(admin_url('employee/list')); ?>"
                                class="">Employee</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Employee view</li>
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
                                        <h5 class="card-title">Employee view</h5>
                                    </div>
                                    <div class="ms-auto">

                                        <?php if (isset($component)) { $__componentOriginalac7f69088198ba705a69e62a8d0c30a0 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalac7f69088198ba705a69e62a8d0c30a0 = $attributes; } ?>
<?php $component = App\View\Components\ButtonBack::resolve(['href' => ''.e(admin_url('employee/list')).''] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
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
                                <!-- Personal Details Card -->
                                <div class="col-12">
                                    <div class="card p-3">
                                        <div class="card-header m-0 "
                                            style="background: #203669 !important;padding:10px;color:#ffffff;">
                                            <b>Personal Details</b>
                                        </div>
                                        <div class="card-body p-0">
                                            <table class="table table-bordered" style="width: 100%; margin-bottom: 0;">
                                                <tbody>
                                                    <tr>
                                                        <td style="width: 20%; text-align: left;">
                                                            <b><?php echo e(__('common.emp_id')); ?></b>
                                                        </td>
                                                        <td style="width: 5%; text-align: center;">:</td>
                                                        <td style="width: 25%; text-align: left;">
                                                            <?php echo e(isset($employee->emp_id) ? $employee->emp_id : '-'); ?>

                                                        </td>
                                                        <td style="width: 20%; text-align: left;">
                                                            <b><?php echo e(__('common.emp_name')); ?></b>
                                                        </td>
                                                        <td style="width: 5%; text-align: center;">:</td>
                                                        <td style="width: 25%; text-align: left;">
                                                            <?php echo e(isset($employee->emp_name) ? $employee->emp_name : '-'); ?>

                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td style="width: 20%; text-align: left;"><b>Gender</b></td>
                                                        <td style="width: 5%; text-align: center;">:</td>
                                                        <td style="width: 25%; text-align: left;">
                                                            <?php echo e(isset($employee->gender) ? $employee->gender : '-'); ?>

                                                        </td>
                                                        <td style="width: 20%; text-align: left;"><b>Employee Email</b>
                                                        </td>
                                                        <td style="width: 5%; text-align: center;">:</td>
                                                        <td style="width: 25%; text-align: left;">
                                                            <?php echo e(isset($employee->email) ? $employee->email : '-'); ?>

                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td style="width: 20%; text-align: left;"><b>Joining Date</b>
                                                        </td>
                                                        <td style="width: 5%; text-align: center;">:</td>
                                                        <td style="width: 25%; text-align: left;">
                                                            <?php echo e($employee->joining_date ? Displaydateformat($employee->joining_date) : '-'); ?>

                                                        </td>
                                                        <td style="width: 20%; text-align: left;"><b>Employee Type</b>
                                                        </td>
                                                        <td style="width: 5%; text-align: center;">:</td>
                                                        <td style="width: 25%; text-align: left;">
                                                            <?php echo e(getEmployeetype(isset($employee->employee_type) ? $employee->employee_type : '-')); ?>

                                                        </td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                                <!-- Location Details Card -->
                                <div class="col-12">
                                    <div class="card p-3">
                                        <div class="card-header m-0 "
                                            style="background: #203669 !important;padding:10px;color:#ffffff;">
                                            <b>Location Details</b>
                                        </div>
                                        <div class="card-body p-0">
                                            <table class="table table-bordered" style="width: 100%; margin-bottom: 0;">
                                                <tbody>
                                                    <tr>
                                                        <td style="width: 20%; text-align: left;">
                                                            <b><?php echo e(__('common.company_name')); ?></b>
                                                        </td>
                                                        <td style="width: 5%; text-align: center;">:</td>
                                                        <td style="width: 25%; text-align: left;">
                                                            <?php echo e(getCompanyname(isset($employee->company) ? $employee->company : '-')); ?>

                                                        </td>
                                                        <td style="width: 20%; text-align: left;">
                                                            <b><?php echo e(__('common.loc_name')); ?></b>
                                                        </td>
                                                        <td style="width: 5%; text-align: center;">:</td>
                                                        <td style="width: 25%; text-align: left;">
                                                            <?php echo e(getLocationname(isset($employee->location) ? $employee->location : '-')); ?>

                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td style="width: 20%; text-align: left;">
                                                            <b><?php echo e(__('common.unit_name')); ?></b>
                                                        </td>
                                                        <td style="width: 5%; text-align: center;">:</td>
                                                        <td style="width: 25%; text-align: left;">
                                                            <?php echo e(getUnitname(isset($employee->unit) ? $employee->unit : '-')); ?>

                                                        </td>
                                                        <td style="width: 20%; text-align: left;">
                                                            <b><?php echo e(__('common.dept_name')); ?></b>
                                                        </td>
                                                        <td style="width: 5%; text-align: center;">:</td>
                                                        <td style="width: 25%; text-align: left;">
                                                            <?php echo e(getDepartment(isset($employee->department) ? $employee->department : '-')); ?>

                                                        </td>
                                                    </tr>
                                                    <tr >
                                                       <td style="width: 20%; text-align: left;">
                                                            <b><?php echo e(__('common.proj_name')); ?></b>
                                                        </td>
                                                        <td style="width: 5%; text-align: center;">:</td>
                                                        <td style="width: 25%; text-align: left;" colspan ="4">
                                                            <?php echo e(getProjectname(isset($employee->project) ? $employee->project : '-')); ?>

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
<?php echo $__env->make('admin.layouts.layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp8.2\htdocs\NeoEHS_Laravel_Complete_Pack\resources\views\admin\employee\view.blade.php ENDPATH**/ ?>