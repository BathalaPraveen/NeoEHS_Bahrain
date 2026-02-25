<?php $__env->startSection('title', 'User Role view'); ?>
<?php $__env->startSection('pageurl', admin_url('administration/role/list')); ?>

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
                        <li class="breadcrumb-item " aria-current="page">Administrator</li>

                        <li class="breadcrumb-item"><a href="<?php echo e(admin_url('admininistration/role/list')); ?>"
                                class="">User Role</a></li>
                        <li class="breadcrumb-item active" aria-current="page">User Role view</li>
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

                            <div class="d-lg-flex align-items-center gap-3">

                                <div class="position-relative">
                                    <h5 class="card-title">User Role View</h5>
                                </div>
                                <div class="ms-auto">

                                    <a href="<?php echo e(admin_url('administration/role/list')); ?>" data-bs-toggle="tooltip" title="Back"
                                        class="btn btn-primary">
                                        Back
                                    </a>
                                </div>
                            </div>
                            <hr />
                            <div class="card-header card-header-inner">
                                <h5>User Role Details</h5>
                            </div>

                            <div class="p-4 border rounded">
                                <div class="row g-3">


                                    <div class="col-md-4 form-input">
                                        <label for="designation_id" class="form-label font-weight-bold">User Role ID</label>
                                        <div><?php echo e($role->role_id); ?></div>
                                    </div>
                                    <div class="col-md-4 form-input">
                                        <label for="designation_name" class="form-label font-weight-bold">User Role
                                            Name</label>
                                        <div><?php echo e($role->role_name); ?></div>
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

<?php echo $__env->make('admin.layouts.layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp8.2\htdocs\NeoEHS_Laravel_Complete_Pack\resources\views\master\role\view.blade.php ENDPATH**/ ?>