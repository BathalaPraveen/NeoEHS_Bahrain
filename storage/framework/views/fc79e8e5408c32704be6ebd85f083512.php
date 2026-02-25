<?php $__env->startSection('title', 'Add HIRA'); ?>
<?php $__env->startSection('pageurl', admin_url('ptw/hira_list')); ?>

<?php $__env->startSection('content'); ?>

<div class="main-content app-content">
    <div class="container-fluid">
        <!-- Breadcrumb -->
        <div class="card page-breadcrumb d-none d-sm-flex p-2 mb-3">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0 p-0">
                    <li class="breadcrumb-item">
                        <a href="<?php echo e(admin_url('home')); ?>">
                            <i class="bx bx-home-alt"></i>
                        </a>
                    </li>
                    <li class="breadcrumb-item">PTW</li>
                    <li class="breadcrumb-item active">Add HIRA</li>
                </ol>
            </nav>
        </div>
        <!-- Main Card -->
        <div class="card mainCard border-top border-0 border-4 border-primary">
            <div class="card-body">

                <!-- Header -->
                <div class="card-header bg-white">
                    <div class="d-flex align-items-center">
                        <h5 class="card-title mb-0">ADD HIRA</h5>
                        <div class="ms-auto">
                            <?php if (isset($component)) { $__componentOriginalac7f69088198ba705a69e62a8d0c30a0 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalac7f69088198ba705a69e62a8d0c30a0 = $attributes; } ?>
<?php $component = App\View\Components\ButtonBack::resolve(['href' => ''.e(admin_url('ptw/hira_list')).''] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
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

                <hr>

                <!-- Form -->
                <form method="POST"
                    action="<?php echo e(admin_url('ptw/hira_submit')); ?>"
                    id="HIRAAddForm"
                    enctype="multipart/form-data">
                    <?php echo csrf_field(); ?>

                    <div class="row g-3 border rounded p-3">

                        <!-- Permit Type -->
                        <div class="col-md-6">
                            <label class="form-label fw-bold">
                                Permit Type <span class="text-danger">*</span>
                            </label>
                            <select name="permit" class="form-control select2">
                                <option value="">Select Permit Type</option>
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = ALL_PERMIT_DROP; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $value): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                                <option value="<?php echo e($key); ?>"><?php echo e($value); ?></option>
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                            </select>
                        </div>

                        <!-- HIRA Number -->
                        <div class="col-md-6">
                            <label class="form-label fw-bold">
                                HIRA Number <span class="text-danger">*</span>
                            </label>
                            <input type="text"
                                name="hira"
                                class="form-control"
                                placeholder="Enter HIRA Number">
                        </div>

                        <!-- Description -->
                        <div class="col-md-12">
                            <label class="form-label fw-bold">
                                Description <span class="text-danger">*</span>
                            </label>
                            <textarea name="desc"
                                id="desc"
                                class="form-control"
                                placeholder="Enter Description"></textarea>
                        </div>

                        <!-- Image / Document Upload -->
                        <div class="col-md-6 mt-2">
                            <label class="form-label fw-bold">
                                Image / Document Upload <span class="text-danger">*</span>
                            </label>

                            <div class="form-group form-input">
                                <div class="fileinput fileinput-new" data-provides="fileinput">

                                    <!-- Preview -->
                                    <div class="fileinput-preview img-thumbnail"
                                        data-trigger="fileinput"
                                        style="width: 200px; height: 150px;">
                                        <img src="<?php echo e(asset('assets/images/photo.png')); ?>"
                                            alt="preview"
                                            style="width:100%;height:100%;object-fit:contain;">
                                    </div>

                                    <!-- Buttons -->
                                    <div style="margin-top:5px;">
                                        <span class="btn-file">
                                            <span class="btn btn-sm btn-primary fileinput-new">
                                                Upload attachment
                                            </span>
                                            <span class="btn btn-sm btn-warning fileinput-exists">
                                                Change
                                            </span>

                                            <input type="file"
                                                name="hira_image"
                                                class="form-control hira-image"
                                                accept="image/*,application/pdf,.xlsx,.doc">
                                        </span>
                                    </div>

                                    <!-- Error -->
                                    <span class="text-danger hira-image-error"
                                        style="font-size:12px;"></span>

                                </div>
                                <span class="error fileuploaderror"></span>
                            </div>

                            <small class="text-muted">
                                Allowed: png, jpg, jpeg, pdf, xlsx, doc
                            </small>
                        </div>


                    </div>

                    <!-- Submit -->
                    <div class="text-center mt-4">
                        <?php if (isset($component)) { $__componentOriginalb2263bb965631cc0b581535af1f1cd26 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalb2263bb965631cc0b581535af1f1cd26 = $attributes; } ?>
<?php $component = App\View\Components\ButtonSubmit::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('button-submit'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\ButtonSubmit::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalb2263bb965631cc0b581535af1f1cd26)): ?>
<?php $attributes = $__attributesOriginalb2263bb965631cc0b581535af1f1cd26; ?>
<?php unset($__attributesOriginalb2263bb965631cc0b581535af1f1cd26); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalb2263bb965631cc0b581535af1f1cd26)): ?>
<?php $component = $__componentOriginalb2263bb965631cc0b581535af1f1cd26; ?>
<?php unset($__componentOriginalb2263bb965631cc0b581535af1f1cd26); ?>
<?php endif; ?>
                    </div>

                </form>

            </div>
        </div>

    </div>
</div>

<?php $__env->stopSection(); ?>

<?php $__env->startPush('script'); ?>
<script nonce="projectcab">
    /* =========================
   CKEDITOR
========================= */
    CKEDITOR.replace('desc', {
        toolbar: [{
                name: 'basicstyles',
                items: ['Bold', 'Italic', 'Underline', 'Strike', 'RemoveFormat']
            },
            {
                name: 'paragraph',
                items: ['NumberedList', 'BulletedList']
            }
        ],
        height: 180
    });

    $.validator.setDefaults({
        ignore: []
    });

    $(document).ready(function() {

        /* =========================
           FORM VALIDATION
        ========================= */
        $('#HIRAAddForm').validate({
            ignore: [],
            rules: {
                permit: {
                    required: true
                },
                hira: {
                    required: true,
                    minlength: 2
                },
                desc: {
                    required: function() {
                        return CKEDITOR.instances['desc'].getData().trim() === '';
                    },
                    minlength: 5
                },
                hira_image: {
                    required: true
                }
            },
            messages: {
                permit: "Select Permit Type",
                hira: "Enter HIRA Number",
                desc: {
                    required: "Description is required",
                    minlength: "Minimum 5 characters required"
                },
                hira_image: "Upload Image / Document"
            },
            errorElement: 'span',
            errorPlacement: function(error, element) {
                error.addClass('invalid-feedback');
                element.closest('.col-md-6, .col-md-12').append(error);
            },
            highlight: function(element) {
                $(element).addClass('is-invalid');
            },
            unhighlight: function(element) {
                $(element).removeClass('is-invalid');
            },
            submitHandler: function(form) {
                CKEDITOR.instances['desc'].updateElement();
                form.submit();
            }
        });

        CKEDITOR.instances['desc'].on('change', function() {
            $('#desc').valid();
        });

    });
</script>
<?php $__env->stopPush(); ?>
<?php echo $__env->make('admin.layouts.layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp8.2\htdocs\NeoEHS_Laravel_Complete_Pack\resources\views\ptw\master\hira\add.blade.php ENDPATH**/ ?>