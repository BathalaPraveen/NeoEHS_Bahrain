<?php $__env->startSection('content'); ?>
    <form class="theme-form" action="<?php echo e(admin_url('password/otp/submit')); ?>" method="POST">
        <?php echo csrf_field(); ?>
        <input type="hidden" name="token" value="<?php echo e($data['token']); ?>">
        <h2 class="text-center"><?php echo e(__('OTP Verification')); ?></h2>

        <!-- Email Field (Readonly) -->
        <div class="row mb-3">
            <label for="email" class=" fw-bold col-form-label "><?php echo e(__('Email Address')); ?></label>

            <div class="col-md-12">
                <input id="email" type="email" class="form-control <?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                    name="email" value="<?php echo e($data['email']); ?>" required autocomplete="email" readonly>

                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                    <span class="invalid-feedback" role="alert">
                        <strong><?php echo e($message); ?></strong>
                    </span>
                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>
        </div>

        <!-- OTP Code Input -->
        <div class="row mb-3">
            <label for="otp" class=" fw-bold col-form-label "><?php echo e(__('Enter OTP')); ?></label>

            <div class="col-md-12">
                <input id="otp" name="otp" type="text" class="form-control <?php $__errorArgs = ['otp'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                    required autocomplete="off" maxlength="6" oninput="moveFocus(this, 1)">

                <small id="otp-timer"></small><br>

                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['otp'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                    <span class="invalid-feedback" role="alert">
                        <strong><?php echo e($message); ?></strong>
                    </span>
                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>
        </div>


        <!-- Remaining Time for OTP -->



        

        <!-- Submit Button -->
        <div class="text-end mt-3">
            <button class="btn btn-primary btn-block w-100 mb-2" type="submit"><?php echo e(__('Submit')); ?></button>
        </div>
    </form>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('script'); ?>
    <script>
        let expireTime = <?php echo e($data['expire']); ?> * 60; // seconds
        let timerElement = document.getElementById('otp-timer');

        function updateTimer() {
            if (expireTime > 0) {
                let minutes = Math.floor(expireTime / 60);
                let seconds = Math.floor(expireTime % 60); // FIX: force integer

                timerElement.innerText =
                    "This OTP will expire in " + minutes + ":" + (seconds < 10 ? "0" + seconds : seconds);

                expireTime--;
            } else {
                Swal.fire({
                    icon: 'warning',
                    title: 'OTP Expired',
                    text: 'The OTP has expired. Please try again.',
                    confirmButtonText: 'OK'
                }).then(() => {
                    window.location.href = "<?php echo e(route('login')); ?>";
                });
            }
        }

        updateTimer();
        setInterval(updateTimer, 1000);
    </script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.login', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp8.2\htdocs\NeoEHS_Laravel_Complete_Pack\resources\views\auth\passwords\otp.blade.php ENDPATH**/ ?>