<?php $__env->startSection('title', 'Profile'); ?>
<?php $__env->startSection('pageurl', url('profile')); ?>

<?php $__env->startPush('style'); ?>
<style>
    .profile-card {
        border-radius: 16px;
        background: #fff;
        padding: 1.5rem;
        transition: box-shadow 0.3s ease;
    }

    .profile-card:hover {
        box-shadow: 0 10px 20px rgba(0, 0, 0, 0.08);
    }

    .profile-header {
        font-size: 1.25rem;
        font-weight: 600;
        color: #0d6efd;
        border-bottom: 1px solid #eee;
        padding-bottom: 0.75rem;
        margin-bottom: 1.5rem;
    }

    .profile-section {
        display: flex;
        align-items: center;
        margin-bottom: 1rem;
    }

    .profile-icon {
        font-size: 1.2rem;
        color: #6c757d;
        margin-right: 0.5rem;
    }

    .profile-label {
        width: 150px;
        font-weight: 500;
        display: flex;
        align-items: center;
    }

    .profile-value {
        font-weight: 500;
        color: #212529;
        flex: 1;
    }

    @media (max-width: 576px) {
        .profile-section {
            flex-direction: column;
            align-items: flex-start;
        }

        .profile-label {
            width: 100%;
            margin-bottom: 0.25rem;
        }
    }

    .avatar {
        width: 160px;
        height: 160px;
        object-fit: cover;
        border: 4px solid #fff;
        box-shadow: 0 0 15px rgba(0, 0, 0, 0.1);
        transition: transform 0.3s ease;
    }

    .lightbox .lb-image {
        max-width: 600px !important;
        max-height: 80vh !important;
        width: auto !important;
        height: auto !important;
        border-radius: 8px;
        box-shadow: 0 0 20px rgba(0, 0, 0, 0.5);
        object-fit: cover;
        margin: auto;
    }

    .lightbox .lb-close {
        display: none !important;
    }

    .lightbox .lb-caption {
        font-size: 1rem;
        color: #ffffffb9;
        text-align: center;
        padding-top: 10px;
        padding-left: 45%;
        font-weight: 500;
    }
</style>
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>
<div class="main-content app-content">
    <div class="container-fluid">

        <!-- Breadcrumb -->
        <div class="card page-breadcrumb d-none d-sm-flex p-2 mb-3">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0 p-0">
                    <li class="breadcrumb-item"><a href="<?php echo e(admin_url('home')); ?>"><i class="bx bx-home-alt"></i></a></li>
                    <li class="breadcrumb-item">Profile</li>
                    <li class="breadcrumb-item active" aria-current="page">Profile Settings</li>
                </ol>
            </nav>
        </div>

        <div class="row">
            <!-- Left Column: Profile Card -->
            <div class="col-xl-4">
                <div class="card custom-card profile-card shadow-sm">
                    <div class="card-body text-center">
                        <div class="avatar avatar-rounded mb-3 profile-avatar">
                            <a href="<?php echo e(profileImage(Auth::user()->id)); ?>" data-lightbox="profile"
                                data-title="<?php echo e(getUsername(Auth::user()->id)); ?>">
                                <img src="<?php echo e(profileImage(Auth::user()->id)); ?>" alt="Profile Image" style="height: 150px">
                            </a>
                        </div>
                        <h5 class="mb-2 text-dark fw-bold"><?php echo e(getUsername(Auth::user()->id)); ?></h5>
                        <p><?php echo e(getUserRoleName(Auth::user()->id)); ?></p>
                    </div>
                    <div class="text-center mb-3">
                        <button type="button" class="btn btn-secondary" data-bs-toggle="modal" data-bs-target="#changeImageModal">
                            Change Image
                        </button>
                        <button type="button" class="btn btn-danger ms-2" data-bs-toggle="modal"
                            data-bs-target="#changePasswordModal">
                            Change Password
                        </button>
                    </div>
                </div>
            </div>

            <!-- Right Column: Profile Info -->
            <div class="col-xl-8">
                <div class="card custom-card profile-card shadow-sm">
                    <div class="card-body">
                        <p class="profile-header">👤 User Profile</p>

                        <div class="profile-section">
                            <p class="profile-label">
                                <i class="bx bx-user profile-icon"></i>User Name:
                            </p>
                            <p><?php echo e(getUsername(Auth::user()->id)); ?></p>
                        </div>

                        <div class="profile-section">
                            <p class="profile-label">
                                <i class="bx bx-id-card profile-icon"></i>Employee ID:
                            </p>
                            <p><?php echo e(Auth::user()->emp_id); ?></p>
                        </div>

                        <div class="profile-section">
                            <p class="profile-label">
                                <i class="bx bx-envelope profile-icon"></i>Email:
                            </p>
                            <p><?php echo e(getUseremail(Auth::user()->id)); ?></p>
                        </div>

                        <div class="profile-section">
                            <p class="profile-label">
                                <i class="bx bx-phone profile-icon"></i>Phone:
                            </p>
                            <p><?php echo e(Auth::user()->mobile); ?></p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>

<!-- Change Password -->
<div class="modal fade" id="changePasswordModal" tabindex="-1" role="dialog"
    aria-labelledby="changePasswordModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <form action="<?php echo e(admin_url('profile/password/update')); ?>" method="POST">
                <?php echo csrf_field(); ?>
                <div class="modal-header">
                    <h5 class="modal-title" id="changePasswordModalLabel">Change Password</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <div class="modal-body">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(session('success')): ?>
                        <div class="alert alert-success"><?php echo e(session('success')); ?></div>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($errors->any()): ?>
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                                    <li><?php echo e($error); ?></li>
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                            </ul>
                        </div>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                    <div class="mb-3 position-relative">
                        <label for="current_password" class="form-label">Current Password</label>
                        <input type="password" class="form-control" name="current_password" id="current_password" required>
                        <i class="bx bx-show toggle-password" toggle="#current_password"
                            style="position: absolute; top: 38px; right: 15px; cursor: pointer;"></i>
                    </div>

                    <div class="mb-3 position-relative">
                        <label for="new_password" class="form-label">New Password</label>
                        <input type="password" class="form-control" name="new_password" id="new_password" required>
                        <i class="bx bx-show toggle-password" toggle="#new_password"
                            style="position: absolute; top: 38px; right: 15px; cursor: pointer;"></i>
                    </div>

                    <div class="mb-3 position-relative">
                        <label for="new_password_confirmation" class="form-label">Confirm New Password</label>
                        <input type="password" class="form-control" name="new_password_confirmation" id="new_password_confirmation" required>
                        <i class="bx bx-show toggle-password" toggle="#new_password_confirmation"
                            style="position: absolute; top: 38px; right: 15px; cursor: pointer;"></i>
                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary">Update Password</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Change Image  -->
<div class="modal fade" id="changeImageModal" tabindex="-1" aria-labelledby="changeImageModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <form action="<?php echo e(admin_url('profile/image/update')); ?>" method="POST" enctype="multipart/form-data">
            <?php echo csrf_field(); ?>
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="changeImageModalLabel">Change Profile Image</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <div class="modal-body">
                    <div class="mb-3 text-center">
                        <div class="fileinput fileinput-new" data-provides="fileinput">
                            <div class="fileinput-preview img-thumbnail" id="preview-container" style="width: 200px; height: 150px; margin: 0 auto;"></div>

                            <div class="mt-2 d-flex justify-content-center">
                                <span class="btn btn-sm btn-primary btn-file me-2">
                                    <span class="fileinput-new">Select Image</span>
                                    <span class="fileinput-exists">Change</span>
                                    <input type="file" name="profile_image" id="profile_image" accept="image/jpeg,image/png" required>
                                </span>
                                <a href="#" class="btn btn-sm btn-danger fileinput-exists" data-dismiss="fileinput">Remove</a>
                            </div>
                            <p class="upload-mini-txt mt-2 small text-muted">Accepts only JPG, JPEG, PNG files</p>
                        </div>
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Update Image</button>
                </div>
            </div>
        </form>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
    document.querySelectorAll('.toggle-password').forEach(function(el) {
        el.addEventListener('click', function() {
            const input = document.querySelector(this.getAttribute('toggle'));
            const isPassword = input.getAttribute('type') === 'password';
            input.setAttribute('type', isPassword ? 'text' : 'password');
            this.classList.toggle('bx-show');
            this.classList.toggle('bx-hide');
        });
    });

    document.getElementById('profile_image')?.addEventListener('change', function(event) {
        var input = event.target;
        var previewContainer = document.getElementById('preview-container');

        if (input.files && input.files[0]) {
            var reader = new FileReader();
            reader.onload = function(e) {
                previewContainer.innerHTML = '<img src="' + e.target.result +
                    '" style="max-width: 100%; max-height: 100%; object-fit: contain;">';
            };
            reader.readAsDataURL(input.files[0]);
        }
    });
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('admin.layouts.layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp8.2\htdocs\NeoEHS_Laravel_Complete_Pack\resources\views\admin\profile_settings\profile.blade.php ENDPATH**/ ?>