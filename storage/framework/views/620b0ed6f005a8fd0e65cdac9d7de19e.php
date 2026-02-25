<?php $__env->startSection('title', 'Settings'); ?>
<?php $__env->startSection('pageurl', url('settings')); ?>

<?php $__env->startPush('style'); ?>
    <style>
        .require::after {
            content: ' *';
            color: red;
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
                        <li class="breadcrumb-item">Settings</li>
                        <li class="breadcrumb-item active" aria-current="page">Admin Settings</li>
                    </ol>
                </nav>
            </div>

            <!-- Main Card -->
            <div class="row">
                <div class="col-xl-12 mx-auto">
                    <div class="card custom-card">
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <h5 class="card-title mb-0">Slider Images Setting</h5>
                            <a href="<?php echo e(admin_url('home')); ?>" class="btn btn-primary" data-bs-toggle="tooltip"
                                title="Back">Back</a>
                        </div>

                        <div class="card-body">
                            <ul class="nav nav-pills nav-fill mb-3" role="tablist">
                                <li class="nav-item">
                                    <a class="nav-link active" data-bs-toggle="tab" href="#homepage-image"
                                        role="tab">HomePage Images</a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" data-bs-toggle="tab" href="#loginpage-image"
                                        role="tab">LoginPage Images</a>
                                </li>

                            </ul>

                            <div class="tab-content">
                                <!-- HomePage Images -->
                                <div class="tab-pane fade show active" id="homepage-image" role="tabpanel">
                                    <form action="<?php echo e(admin_url('admin/home_slider/edit/submit')); ?>" method="post"
                                        enctype="multipart/form-data">
                                        <?php echo csrf_field(); ?>
                                        <input type="hidden" name="id" value="1">

                                        <div class="d-flex justify-content-between mb-3">
                                            <label class="form-label">Home Page Images</label>
                                            <button type="button" class="btn btn-sm btn-primary addImage">Add
                                                More</button>
                                        </div>

                                        <div class="row g-3 fileuploadrow">
                                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $home_slider_image; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $upload): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                                                <div class="col-md-3">
                                                    <input type="hidden" name="upload_id[]" value="<?php echo e($upload->id); ?>">
                                                    <div class="fileinput fileinput-new" data-provides="fileinput">
                                                        <div class="fileinput-preview img-thumbnail d-flex justify-content-center align-items-center"
                                                            style="width: 200px; height: 150px;">
                                                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(in_array(strtolower($upload->file_extension), ['jpg', 'jpeg', 'png', 'gif'])): ?>
                                                                <img src="<?php echo e(admin_url('/' . $upload->file_path)); ?>"
                                                                    alt="Uploaded Image"
                                                                    style="max-width: 100%; max-height: 100%; object-fit: contain;">
                                                            <?php else: ?>
                                                                <a href="<?php echo e(admin_url('/' . $upload->file_path)); ?>"
                                                                    target="_blank"><?php echo e($upload->file_original_name); ?></a>
                                                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                                        </div>
                                                        <div class="d-flex mt-2">
                                                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($upload->file_path): ?>
                                                                <button type="button"
                                                                    class="btn btn-sm btn-danger me-2 deleteFilecheck">Remove</button>
                                                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                                            <div class="btn-file">
                                                                <button type="button"
                                                                    class="btn btn-sm btn-warning">Change</button>
                                                                <input type="file" name="photos[]"
                                                                    class="initialfilerequire" accept="image/*">
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <p class="small text-muted">Accepts only JPG, JPEG, PNG files</p>
                                                </div>
                                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                        </div>

                                        <div class="mt-4">
                                            <hr>
                                            <div class="d-flex justify-content-end gap-2">
                                                <button type="reset" class="btn btn-danger">Reset</button>
                                                <button type="submit" class="btn btn-primary">Submit</button>
                                            </div>
                                        </div>
                                    </form>
                                </div>

                                <!-- LoginPage Images -->
                                <div class="tab-pane fade" id="loginpage-image" role="tabpanel">
                                    <form action="<?php echo e(admin_url('admin/login_slider/edit/submit')); ?>" method="post"
                                        enctype="multipart/form-data">
                                        <?php echo csrf_field(); ?>
                                        <input type="hidden" name="id" value="1">

                                        <div class="d-flex justify-content-between mb-3">
                                            <label class="form-label">Login Page Images</label>
                                            <button type="button" class="btn btn-sm btn-primary addImage">Add More</button>
                                        </div>

                                        <div class="row g-3 fileuploadrow">
                                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $login_slider_image; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $upload): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                                                <div class="col-md-3">
                                                    <input type="hidden" name="upload_id[]" value="<?php echo e($upload->id); ?>">
                                                    <div class="fileinput fileinput-new" data-provides="fileinput">
                                                        <div class="fileinput-preview img-thumbnail d-flex justify-content-center align-items-center"
                                                            style="width: 200px; height: 150px;">
                                                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(in_array(strtolower($upload->file_extension), ['jpg', 'jpeg', 'png', 'gif'])): ?>
                                                                <img src="<?php echo e(admin_url('/' . $upload->file_path)); ?>"
                                                                    alt="Uploaded Image"
                                                                    style="max-width: 100%; max-height: 100%; object-fit: contain;">
                                                            <?php else: ?>
                                                                <a href="<?php echo e(admin_url('/' . $upload->file_path)); ?>"
                                                                    target="_blank"><?php echo e($upload->file_original_name); ?></a>
                                                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                                        </div>
                                                        <div class="d-flex mt-2">
                                                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($upload->file_path): ?>
                                                                <button type="button"
                                                                    class="btn btn-sm btn-danger me-2 deleteFilecheck">Remove</button>
                                                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                                            <div class="btn-file">
                                                                <button type="button"
                                                                    class="btn btn-sm btn-warning">Change</button>
                                                                <input type="file" name="photos[]"
                                                                    class="initialfilerequire" accept="image/*">
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <p class="small text-muted">Accepts only JPG, JPEG, PNG files</p>
                                                </div>
                                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                        </div>

                                        <div class="mt-4">
                                            <hr>
                                            <div class="d-flex justify-content-end gap-2">
                                                <button type="reset" class="btn btn-danger">Reset</button>
                                                <button type="submit" class="btn btn-primary">Submit</button>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('script'); ?>
    <script>
        const maxImages = 5;
        const uploadHtml = `
        <div class="col-md-3">
            <div class="fileinput fileinput-new" data-provides="fileinput">
                <div class="fileinput-preview img-thumbnail" style="width: 200px; height: 150px;"></div>
                <div class="d-flex mt-2">
                    <div class="btn-file me-2">
                        <button type="button" class="btn btn-sm btn-primary fileinput-new">Select Image</button>
                        <input type="file" name="photos[]" accept="image/*">
                    </div>
                    <button type="button" class="btn btn-sm btn-danger deleteFile">Delete</button>
                </div>
                <p class="upload-mini-txt small text-muted">Accepts only JPG, JPEG, PNG files</p>
            </div>
        </div>`;

        $(document).on('click', '.addImage', function() {
            const count = $(this).closest('.tab-pane').find('.fileuploadrow .col-md-3').length;
            if (count >= maxImages) {
                Swal.fire({
                    icon: 'error',
                    title: 'Limit Reached',
                    text: 'You can upload a maximum of 5 images.'
                });
            } else {
                $(this).closest('.tab-pane').find('.fileuploadrow').append(uploadHtml);
            }
        });

        $(document).on('click', '.deleteFile', function() {
            $(this).closest('.col-md-3').remove();
        });

        $(document).on('click', '.deleteFilecheck', function() {
            const row = $(this).closest('.col-md-3');
            const parent = row.closest('.fileuploadrow');
            if (parent.find('.col-md-3').length > 1) {
                Swal.fire({
                    title: 'Are you sure?',
                    text: 'Do you really want to delete this image?',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#d33',
                    cancelButtonColor: '#3085d6',
                    confirmButtonText: 'Yes, delete it!',
                }).then((result) => {
                    if (result.isConfirmed) {
                        row.remove();
                        Swal.fire('Deleted!', 'The image has been removed.', 'success');
                    }
                });
            } else {
                Swal.fire('Error', 'At least one image is required.', 'info');
            }
        });

        $(document).on('change', 'input[type="file"]', function(event) {
            const input = event.target;
            const reader = new FileReader();
            const preview = $(input).closest('.fileinput').find('.fileinput-preview');

            if (input.files && input.files[0]) {
                reader.onload = function(e) {
                    preview.html(
                        `<img src="${e.target.result}" style="max-width: 100%; max-height: 100%; object-fit: contain;">`
                    );
                };
                reader.readAsDataURL(input.files[0]);
            }
        });
    </script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('admin.layouts.layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp8.2\htdocs\NeoEHS_Laravel_Complete_Pack\resources\views\admin\settings\setting.blade.php ENDPATH**/ ?>