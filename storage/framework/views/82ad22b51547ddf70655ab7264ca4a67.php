<?php $__env->startSection('title', 'Dashboard'); ?>
<?php $__env->startSection('header', 'Dashboard'); ?>

<?php $__env->startSection('pageurl', admin_url('dashboard')); ?>

<?php $__env->startPush('style'); ?>
    <style>
        body {
            background-color: #f4f6f9;
        }

        .dashboard-header {
            background-color: #ffffff;
            box-shadow: 0px 2px 4px rgba(0, 0, 0, 0.1);
            padding: 20px;
            border-radius: 8px;
        }

        .dashboard-header h4 {
            font-size: 24px;
            color: #333;
            margin: 0;
        }

    </style>
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>

     <div class="main-content app-content">
        <div class="container-fluid" style="padding: 30px 20px;">
            <!-- Welcome Header -->
            <div class="row">
                <div class="col-xl-12">
                    <div class="dashboard-header d-flex align-items-center justify-content-between flex-wrap">
                        <div class="d-flex align-items-center dz-head-title">
                            <h4 class="m-0">Welcome <?php echo e(Auth::user()->name); ?>!</h4>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>

<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
    <script>
        function redirectopermanage(link) {
            var url = "<?php echo e(admin_url('')); ?>" + link;
            window.location.href = url;
        }
    </script>
<?php $__env->stopPush(); ?>


<?php echo $__env->make('admin.layouts.layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp8.2\htdocs\NeoEHS_Laravel_Complete_Pack\resources\views\admin\userdashboard.blade.php ENDPATH**/ ?>