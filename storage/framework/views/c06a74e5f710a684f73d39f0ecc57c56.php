<?php $__env->startSection('content'); ?>
    <form class="theme-form" action="<?php echo e(admin_url('twofactor/submit')); ?>" method="POST" autocomplete="off">
        <?php echo csrf_field(); ?>
        <h2 class="text-center"><?php echo e(__('Verify Your Two-Factor Authentication Code')); ?></h2>
        <?php
            $user = Auth::user();
        ?>
        <p class="text-center">
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($user->two_factor_type == TOTP): ?>
                <?php echo e(__('Enter the 2FA code from your authenticator app after scanning the QR code below.')); ?>

            <?php else: ?>
                <?php echo e(__('Enter the 2FA code sent to your email')); ?>

            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </p>

        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($user->two_factor_type == TOTP): ?>
            <div class="form-group text-center">
                <p><?php echo e(__('Scan the QR code with your authenticator app')); ?></p>
                <?php echo $QR_Image; ?>

            </div>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

        <div class="form-group">
            <label class="col-form-label"><?php echo e(__('Two-Factor Authentication Code')); ?></label>
            <input class="form-control" type="text" name="two_factor_code" required=""
                placeholder="Enter your 2FA code">
        </div>

        <div class="form-group mb-0">
            <div class="text-end mt-3">
                <button class="btn btn-primary btn-block w-100" type="submit"><?php echo e(__('Verify Code')); ?></button>
            </div>
        </div>

        <div class="form-group mt-3">
            <p>If you did not receive the code, please <a
                    href="<?php echo e(admin_url('twofactor/resend')); ?>"><?php echo e(__('click here to request a new code')); ?></a>.</p>
        </div>
    </form>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.login', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp8.2\htdocs\NeoEHS_Laravel_Complete_Pack\resources\views\auth\verify_two_fa_page.blade.php ENDPATH**/ ?>