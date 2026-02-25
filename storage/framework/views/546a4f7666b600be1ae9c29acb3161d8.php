<?php $__env->startSection('content'); ?>
    <form class="theme-form" action="<?php echo e(admin_url('password/forgot/submit')); ?>" method="POST">
        <?php echo csrf_field(); ?>
        <h2 class="text-center"><?php echo e(__('Reset Password')); ?></h2>
        <p class="text-center"><?php echo e(__('Enter your email id to reset the password')); ?></p>
        <div class="form-group">
            <label class="col-form-label"><?php echo e(__('Email Address')); ?></label>
            <input class="form-control" name="email" id="email" type="email" placeholder="<?php echo e(__('Test@gmail.com')); ?>">
        </div>

        <div class="form-group mb-0 checkbox-checked">
            <div class="form-check checkbox-solid-info">

            <div class="text-end mt-3">
                <div>
                <button class="btn btn-primary btn-block  mb-2" type="submit"><?php echo e(__('Submit')); ?></button>

                </div>
                <a href="<?php echo e(admin_url('')); ?>" class=" text-primary btn-block w-100">Remember your password? Sign in</a>
            </div>

        </div>

    </form>

<?php $__env->stopSection(); ?>

<?php $__env->startPush('script'); ?>
<script>
    $(document).ready(function() {

        $('.theme-form').validate({
            rules: {
                email: {
                    required: true,
                    email: true
                }
            },
            messages: {
                email: {
                    required: "Please enter your email address",
                    email: "Please enter a valid email address"
                }
            },
            submitHandler: function(form) {
                form.submit();
            }
        });
    });
    </script>

<?php $__env->stopPush(); ?>


<?php echo $__env->make('layouts.login', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp8.2\htdocs\NeoEHS_Laravel_Complete_Pack\resources\views\auth\passwords\email.blade.php ENDPATH**/ ?>