<?php $__env->startSection('title', 'Edit Check Points'); ?>
<?php $__env->startSection('pageurl', admin_url('inspection_subcategorydata/list')); ?>
<?php $__env->startSection('content'); ?>
    <style>
        .invalid-input {
            border: 1px solid red;
        }
    </style>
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
                            <li class="breadcrumb-item">PTW</li>
                            <li class="breadcrumb-item">Master</li>
                            <li class="breadcrumb-item">Excavation Work Permit</li>
                            <li class="breadcrumb-item active">Check Points List</li>
                            <li class="breadcrumb-item active" aria-current="page">Edit Check Points</li>
                        </ol>
                    </nav>
                </div>

            </div>
            <div class="row">
                <div class="col">
                    <div class="card mainCard">
                        <div class="card border-top border-0 border-4 border-primary">

                            <div class="card-body">
                                <div class="card-header">
                                    <div class="d-lg-flex align-items-center gap-3">

                                        <div class="position-relative">
                                            <h5 class="card-title">Add Check Points</h5>
                                        </div>
                                        <div class="ms-auto">
                                            <?php if (isset($component)) { $__componentOriginalac7f69088198ba705a69e62a8d0c30a0 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalac7f69088198ba705a69e62a8d0c30a0 = $attributes; } ?>
<?php $component = App\View\Components\ButtonBack::resolve(['href' => ''.e(admin_url('ptw/exc_checkpoints_list')).''] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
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
                                <hr />
                                <form id="check_point_edit" method="POST"
                                    action="<?php echo e(admin_url('ptw/check_point/edit/submit')); ?>" autocomplete="off">
                                    <?php echo csrf_field(); ?>
                                    <div class="row g-3 border rounded m-2 p-3">

                                        
                                        <div class="col-md-4">
                                            <div class="form-group form-input">
                                                <label class="form-label require">Category</label>
                                                <select name="category" id="category" class="form-control select2">
                                                    <option value="">Select Category</option>
                                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $categoryList; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                                                        <option value="<?php echo e(encryptId($category->id)); ?>"
                                                            <?php echo e($category->id == $category_id ? 'selected' : ''); ?>>
                                                            <?php echo e($category->category); ?>

                                                        </option>
                                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                                </select>
                                            </div>
                                        </div>

                                        <div class="col-md-8"></div>

                                        
                                        <div class="col-12">
                                            <div
                                                class="container-bg d-flex justify-content-between align-items-center p-2 rounded">
                                                <h5 class="mb-0">Check Points</h5>
                                                <button type="button" class="btn btn-success btn-sm addMore">
                                                    <i class="fa fa-plus-square"></i> Add More
                                                </button>
                                            </div>
                                        </div>

                                        
                                        <div class="col-12" id="subcat-section">

                                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $subcategorydatas; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $row): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                                                <div class="row subcat-box mt-2 align-items-center g-2">

                                                    
                                                    <input type="hidden" name="subcategorydata[<?php echo e($i); ?>][id]"
                                                        value="<?php echo e(encryptId($row->id)); ?>">

                                                    <div class="col-md-6">
                                                        <div class="form-input">
                                                            <input type="text"
                                                                name="subcategorydata[<?php echo e($i); ?>][text]"
                                                                class="form-control" value="<?php echo e($row->subcategorydata); ?>"
                                                                placeholder="Enter Check Point">
                                                        </div>
                                                    </div>

                                                    <div class="col-md-4">
                                                        <div class="form-input">
                                                            <select name="subcategorydata[<?php echo e($i); ?>][required]"
                                                                class="form-control select2">
                                                                <option value="1"
                                                                    <?php echo e($row->required_status == '1' ? 'selected' : ''); ?>>
                                                                    Yes</option>
                                                                <option value="2"
                                                                    <?php echo e($row->required_status == '2' ? 'selected' : ''); ?>>No
                                                                </option>
                                                            </select>
                                                        </div>
                                                    </div>

                                                    <div class="col-md-1 ps-1 d-flex align-items-center">
                                                        <button type="button" class="btn btn-danger delete-subcat">
                                                            <i class="fa fa-trash"></i>
                                                        </button>
                                                    </div>
                                                </div>
                                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>

                                        </div>
                                    </div>


                                    <div class="row card-bottom d-flex">
                                        <div class="col-12 mt-2 mb-3 text-center">
                                            <hr>
                                            <input type="hidden" name="action_type" id="action_type" value="1">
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
                                            <?php if (isset($component)) { $__componentOriginalb720666b224a65d75384b6acce3e14b7 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalb720666b224a65d75384b6acce3e14b7 = $attributes; } ?>
<?php $component = App\View\Components\ButtonReset::resolve(['class' => ''] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('button-reset'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\ButtonReset::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>
 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalb720666b224a65d75384b6acce3e14b7)): ?>
<?php $attributes = $__attributesOriginalb720666b224a65d75384b6acce3e14b7; ?>
<?php unset($__attributesOriginalb720666b224a65d75384b6acce3e14b7); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalb720666b224a65d75384b6acce3e14b7)): ?>
<?php $component = $__componentOriginalb720666b224a65d75384b6acce3e14b7; ?>
<?php unset($__componentOriginalb720666b224a65d75384b6acce3e14b7); ?>
<?php endif; ?>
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
<?php $__env->stopSection(); ?>
<?php $__env->startPush('script'); ?>
    <script type="text/javascript" nonce="projectcab">
        $(document).ready(function() {

            let index = <?php echo e(count($subcategorydatas) - 1); ?>;

            $('.select2').select2();

            // INIT VALIDATOR FIRST
            var validator = $('#check_point_edit').validate({
                ignore: [],
                errorElement: 'span',
                errorClass: 'text-danger mt-1 d-block',

                rules: {
                    category: {
                        required: true
                    }
                },

                messages: {
                    category: {
                        required: "Category is required"
                    }
                },

                errorPlacement: function(error, element) {
                    if (element.hasClass('select2')) {
                        error.insertAfter(element.next('.select2'));
                    } else {
                        error.appendTo(element.closest('.form-input'));
                    }
                },

                highlight: function(element) {
                    $(element).addClass('is-invalid');
                    if ($(element).hasClass('select2')) {
                        $(element).next('.select2')
                            .find('.select2-selection')
                            .addClass('is-invalid');
                    }
                },

                unhighlight: function(element) {
                    $(element).removeClass('is-invalid');
                    if ($(element).hasClass('select2')) {
                        $(element).next('.select2')
                            .find('.select2-selection')
                            .removeClass('is-invalid');
                    }
                }
            });

            // ADD VALIDATION FOR EXISTING ROWS (AFTER VALIDATOR INIT)
            <?php $__currentLoopData = $subcategorydatas; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $row): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                addValidation(<?php echo e($i); ?>);
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

            // ADD MORE
            $('.addMore').on('click', function() {
                index++;

                let html = `
        <div class="row subcat-box mt-3 align-items-center g-2">
            <div class="col-md-6">
                <div class="form-input">
                    <input type="text"
                        name="subcategorydata[${index}][text]"
                        class="form-control"
                        placeholder="Enter Check Point">
                </div>
            </div>

            <div class="col-md-4">
                <div class="form-input">
                    <select name="subcategorydata[${index}][required]"
                        class="form-control select2">
                        <option value="">Select Mandatory</option>
                        <option value="1">Yes</option>
                        <option value="2">No</option>
                    </select>
                </div>
            </div>

            <div class="col-md-1 ps-1 d-flex align-items-center">
                <button type="button" class="btn btn-danger delete-subcat">
                    <i class="fa fa-trash"></i>
                </button>
            </div>
        </div>
        `;

                $('#subcat-section').append(html);
                $('.select2').select2();

                addValidation(index);
            });

            // DELETE
            $(document).on('click', '.delete-subcat', function() {
                if ($('.subcat-box').length > 1) {
                    $(this).closest('.subcat-box').remove();
                } else {
                    Swal.fire({
                        icon: 'warning',
                        title: 'At least one Check Point is required!'
                    });
                }
            });

            // VALIDATION RULES
            function addValidation(i) {

                let textField = $(`input[name="subcategorydata[${i}][text]"]`);
                let reqField = $(`select[name="subcategorydata[${i}][required]"]`);

                if (textField.length) {
                    textField.rules("add", {
                        required: true,
                        messages: {
                            required: "Check Point is required"
                        }
                    });
                }

                if (reqField.length) {
                    reqField.rules("add", {
                        required: true,
                        messages: {
                            required: "Required status is required"
                        }
                    });
                }
            }

        });
        $(document).ready(function() {
            $('#resetform').on('click', function(e) {
                e.preventDefault();
                location.reload();
            });
        });

        $(document).on('click', '.delete-subcat', function (e) {
    e.preventDefault();

    let row = $(this).closest('.subcat-box');
    let hiddenInput = row.find('input[name$="[id]"]');
    let subcategoryId = hiddenInput.length ? hiddenInput.val() : null;
    let totalRows = $('.subcat-box').length;

    if (totalRows <= 1) {
        Swal.fire({
            title: "Warning",
            text: "At least one record must be present",
            icon: "warning",
            confirmButtonText: "OK"
        });
        return;
    }

    // If record exists in DB → confirm & ajax delete
    if (subcategoryId) {
        Swal.fire({
            title: "Are you sure?",
            text: "You want to delete this Check Point",
            icon: "warning",
            showCancelButton: true,
            confirmButtonText: "Yes",
            cancelButtonText: "No"
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: "<?php echo e(admin_url('ptw/check_point/delete_one')); ?>",
                    type: "POST",
                    headers: {
                        "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content")
                    },
                    data: {
                        id: subcategoryId
                    },
                    success: function (response) {
                        row.remove();

                        Swal.fire({
                            icon: "success",
                            title: response.msg,
                            toast: true,
                            position: "top-end",
                            timer: 3000,
                            showConfirmButton: false
                        });
                    }
                });
            }
        });
    }
    // New row (not saved yet)
    else {
        row.remove();
    }
});

    </script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('admin.layouts.layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp8.2\htdocs\NeoEHS_Laravel_Complete_Pack\resources\views\ptw\master\check_points\edit.blade.php ENDPATH**/ ?>