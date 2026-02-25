<!doctype html>
<html lang="<?php echo e(str_replace('_', '-', app()->getLocale())); ?>">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <!-- CSRF Token -->
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <title><?php echo $__env->yieldContent('title'); ?> | Neo EHS</title>

    <link rel="shortcut icon" href="<?php echo e(url('public/assets/images/logo-dark.png')); ?>">

    <!-- App css -->
    <link href="<?php echo e(url('public/assets/css/roboto-fontface.css')); ?>" rel="stylesheet" type="text/css" />
    <link href="<?php echo e(url('public/assets/css/karla.css')); ?>" rel="stylesheet" type="text/css" />
    <link href="<?php echo e(url('public/assets/css/app.min.css')); ?>" rel="stylesheet" type="text/css" id="app-style" />
    <!-- icons -->
    <link href="<?php echo e(url('public/assets/css/icons.min.css')); ?>" rel="stylesheet" type="text/css" />

    <?php echo $__env->yieldPushContent('styless'); ?>

    <?php echo $__env->yieldPushContent('style'); ?>

</head>

<body class="loading authentication-bg authentication-bg-pattern">

    <div class="account-pages my-3">
        <div class="container">

            <div class="row justify-content-center">
                <div class="col-md-8 col-lg-6 col-xl-4">
                    <div class="text-center">
                        <a href="<?php echo e(url('/')); ?>">
                            <img src="<?php echo e(url('public/assets/images/logo-dark.png')); ?>" alt="logo" class="mx-auto">
                        </a>
                        <p class="text-muted mt-2 mb-4"></p>
                    </div>

                    <?php echo $__env->yieldContent('content'); ?>

                </div>
            </div>
        </div>
    </div>


    <!-- Vendor -->
    <script src="<?php echo e(url('public/assets/plugins/jquery/jquery.min.js')); ?>"></script>
    <script src="<?php echo e(url('public/assets/plugins/bootstrap/js/bootstrap.bundle.min.js')); ?>"></script>
    <script src="<?php echo e(url('public/assets/plugins/simplebar/simplebar.min.js')); ?>"></script>
    <script src="<?php echo e(url('public/assets/plugins/node-waves/waves.min.js')); ?>"></script>
    <script src="<?php echo e(url('public/assets/plugins/waypoints/lib/jquery.waypoints.min.js')); ?>"></script>
    <script src="<?php echo e(url('public/assets/plugins/jquery.counterup/jquery.counterup.min.js')); ?>"></script>
    <script src="<?php echo e(url('public/assets/plugins/feather-icons/feather.min.js')); ?>"></script>

    <!-- App js -->

    <script src="<?php echo e(url('public/assets/js/app.min.js')); ?>"></script>

    <script src="<?php echo e(public_plugins('sweetalert/SweetAlertFull.js')); ?>"></script>
    <script src="<?php echo e(public_plugins('jqueryvalidation/jquery.validate.min.js')); ?>"></script>
    <script src="<?php echo e(public_plugins('jqueryvalidation/additional-methods.min.js')); ?>"></script>

    <?php echo $__env->yieldPushContent('scripts'); ?>

    <script type="text/javascript" nonce="projectcab">
        var toastMixin = Swal.mixin({
            toast: true,
            showCloseButton: true,
            icon: 'success',
            title: 'General Title',
            animation: true,
            position: 'top-right',
            showConfirmButton: false,
            timer: 3000,
            timerProgressBar: true,
            didOpen: (toast) => {
                toast.addEventListener('mouseenter', Swal.stopTimer)
                toast.addEventListener('mouseleave', Swal.resumeTimer)
            }
        });


        <?php if($message = Session::get('success')): ?>
            toastMixin.fire({
                icon: 'success',
                animation: true,
                title: '<?php echo e($message); ?>',
                showCloseButton: true,
            });
        <?php endif; ?>

        <?php if($message = Session::get('error')): ?>
            toastMixin.fire({
                icon: 'error',
                animation: true,
                title: '<?php echo e($message); ?>',
                showCloseButton: true,
            });
        <?php endif; ?>
        
    </script>

    <?php echo $__env->yieldPushContent('script'); ?>

</body>

</html>
<?php /**PATH C:\xampp8.2\htdocs\NeoEHS_Laravel_Complete_Pack\resources\views\layouts\app.blade.php ENDPATH**/ ?>