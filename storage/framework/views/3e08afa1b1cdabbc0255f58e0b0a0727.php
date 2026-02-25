<?php $__env->startSection('title', 'Add HIWP – Risk Control Measures'); ?>
<?php $__env->startSection('pageurl', admin_url('ptw/hiwt/list')); ?>

<?php $__env->startSection('content'); ?>

<div class="main-content app-content">
    <div class="container-fluid">

        <!-- Breadcrumb -->
        <div class="card page-breadcrumb d-none d-sm-flex p-2 mb-3">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0 p-0">
                    <li class="breadcrumb-item">
                        <a href="<?php echo e(admin_url('home')); ?>"><i class="bx bx-home-alt"></i></a>
                    </li>
                    <li class="breadcrumb-item">PTW</li>
                    <li class="breadcrumb-item active">Add HIWP</li>
                </ol>
            </nav>
        </div>

        <div class="card mainCard border-top border-0 border-4 border-primary">
            <div class="card-body">

                <!-- Header -->
                <div class="card-header bg-white">
                    <div class="d-flex align-items-center">
                        <h5 class="card-title mb-0">ADD HIWP – RISK CONTROL MEASURES</h5>
                        <div class="ms-auto">
                            <?php if (isset($component)) { $__componentOriginalac7f69088198ba705a69e62a8d0c30a0 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalac7f69088198ba705a69e62a8d0c30a0 = $attributes; } ?>
<?php $component = App\View\Components\ButtonBack::resolve(['href' => ''.e(admin_url('ptw/hiwt_list')).''] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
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
                <form method="POST" action="<?php echo e(admin_url('ptw/hiwt_submit')); ?>" id="HIWTAddForm">
                    <?php echo csrf_field(); ?>

                    <div class="row g-3 border rounded p-3">

                        <div class="col-md-12">
                            <label class="form-label fw-bold">
                                Risk control measures <span class="text-danger">*</span>
                            </label>
                            <textarea name="precaution"
                                      id="precaution"
                                      class="form-control"
                                      placeholder="Enter Risk control measures"></textarea>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label fw-bold">
                                Required Status <span class="text-danger">*</span>
                            </label>
                            <select name="required_status" class="form-control select2">
                                <option value="">Select Mandatory</option>
                                <option value="1">Yes</option>
                                <option value="0">No</option>
                            </select>
                        </div>

                    </div>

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
<script type="text/javascript" nonce="projectcab">

    /* =========================
       CKEDITOR (same pattern as example)
    ========================= */
    CKEDITOR.replace('precaution', {
        toolbar: [
            {
                name: 'basicstyles',
                items: ['Bold', 'Italic', 'Underline', 'Strike', 'RemoveFormat', 'Subscript', 'Superscript']
            },
            {
                name: 'paragraph',
                items: ['NumberedList', 'BulletedList']
            },
            {
                name: 'colors',
                items: ['TextColor']
            }
        ],
        height: 180
    });

    $.validator.setDefaults({
        ignore: []
    });

    $(document).ready(function () {

        /* =========================
           FORM VALIDATION
        ========================= */
        $('#HIWTAddForm').validate({
            ignore: [],
            rules: {
                precaution: {
                    required: function () {
                        return CKEDITOR.instances['precaution'].getData().trim() === '';
                    },
                    minlength: 5
                },
                required_status: {
                    required: true
                }
            },
            messages: {
                precaution: {
                    required: "Risk control measures is required",
                    minlength: "Minimum 5 characters required"
                },
                required_status: {
                    required: "Select Required Status"
                }
            },
            errorElement: 'span',
            errorPlacement: function (error, element) {
                error.addClass('invalid-feedback');
                element.closest('.col-md-12, .col-md-4').append(error);
            },
            highlight: function (element) {
                $(element).addClass('is-invalid');
            },
            unhighlight: function (element) {
                $(element).removeClass('is-invalid');
            },
            submitHandler: function (form) {
                CKEDITOR.instances['precaution'].updateElement();
                form.submit();
            }
        });

        /* =========================
           CKEDITOR CHANGE VALIDATION
        ========================= */
        CKEDITOR.instances['precaution'].on('change', function () {
            $('#precaution').valid();
        });

    });

</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('admin.layouts.layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp8.2\htdocs\NeoEHS_Laravel_Complete_Pack\resources\views\ptw\master\hiwt\add.blade.php ENDPATH**/ ?>