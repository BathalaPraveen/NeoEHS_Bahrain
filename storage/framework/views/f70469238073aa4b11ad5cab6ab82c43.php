<?php $__env->startSection('title', 'Edit Sub Category Data'); ?>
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
                            <li class="breadcrumb-item">Inspection Management</li>
                            <li class="breadcrumb-item">Master</li>
                            <li class="breadcrumb-item active">Sub Category List</li>
                            <li class="breadcrumb-item active" aria-current="page">Edit Sub Category Data</li>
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
                                            <h5 class="card-title">Edit Sub Category Data</h5>
                                        </div>
                                        <div class="ms-auto">
                                            <?php if (isset($component)) { $__componentOriginalac7f69088198ba705a69e62a8d0c30a0 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalac7f69088198ba705a69e62a8d0c30a0 = $attributes; } ?>
<?php $component = App\View\Components\ButtonBack::resolve(['href' => ''.e(admin_url('inspection_subcategorydata/list')).''] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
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
                                <form id="subcategorydataadd" novalidate method="POST"
                                    action="<?php echo e(admin_url('inspection_subcategorydata/update')); ?>" autocomplete="off"
                                    enctype="multipart/form-data" novalidate>
                                    <?php echo csrf_field(); ?>
                                    <div class="row g-3 border rounded m-2 p-2 pb-4">
                                        <div class="col-md-4 mb-3">
                                                <div class="form-group form-input">
                                                    <label
                                                        class="form-label require">Category</label>
                                                    <select name="category" id="category"
                                                        class=" form-control select2" style="width: 100%">
                                                        <option value="">Select Category
                                                        </option>
                                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $categoryList; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                                                            <option value="<?php echo e(encryptId($category->id)); ?>"
                                                                <?php echo e(encryptId($category->id) == encryptId($subcategorydatas[0]->fk_category_id) ? 'selected' : ''); ?>>
                                                                <?php echo e($category->category); ?></option>
                                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                                    </select>
                                                    <span class="text-danger category_error"
                                                        style="font-size: 12px;"></span>
                                                </div>
                                            </div>
                                            <div class="col-md-4 mb-3">
                                                <div class="form-group form-input">
                                                    <label
                                                        class="form-label require">Sub Category</label>
                                                    <select name="subcategory" id="subcategory"
                                                        class=" form-control select2" style="width: 100%">
                                                        <option value="">Select Sub Category
                                                        </option>

                                                    </select>
                                                    <span class="text-danger subcategory_error"
                                                        style="font-size: 12px;"></span>
                                                </div>
                                            </div>
                                            <div class="container-bg p-9 d-flex justify-content-between align-items-center p-2 mb-2"
                                                id="card-header-box">

                                                <h5>
                                                    Sub Category</h5>
                                                <span class="btn btn-xs btn-success float-end addMorcerti" id="">
                                                    <i class="fa fa-plus-square"></i> Add More
                                                </span>
                                            </div>
                                            <div class="subcategorydatas">
                                                <?php $count = 1; ?>
                                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $subcategorydatas; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $subcategorydata): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                                                    <div
                                                        class="col-md-12 subcategorydata_row d-flex align-items-center mb-2">
                                                        <div class="form-group form-input flex-grow-1 me-2">
                                                            <input type="hidden"
                                                                name="subcategorydata_id[<?php echo e($count); ?>]"
                                                                value="<?php echo e($subcategorydata->id); ?>">
                                                            <input type="text"
                                                                name="subcategorydata[<?php echo e($count); ?>]"
                                                                class="form-control subcategorydata"
                                                                placeholder="Enter Sub Category Data Name"
                                                                value="<?php echo e($subcategorydata->subcategorydata); ?>">
                                                            <span class="text-danger subcategorydata_error"
                                                                style="font-size: 12px;"></span>
                                                        </div>
                                                        <button type="button" class="btn btn-danger delete-subcat"
                                                            style="height: 100%;">
                                                            <i class="fa fa-trash"></i>
                                                        </button>
                                                    </div>
                                                    <?php $count++; ?>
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
        $('#resetform').on('click', function(e) {
        e.preventDefault();
        location.reload();
        });
        });
        jQuery.validator.addMethod("firstcharletter", function(value, element) {

            return this.optional(element) || /^[A-Za-z]/.test(value);

        }, "First character must be a letter");

        $(document).ready(function() {
            $('#subcategorydataadd').validate({
                rules: {
                    category: {
                        required: true,
                    },
                    subcategory: {
                        required: true,
                    },
                },
                messages: {
                    category: {
                        required: "Category is required",
                    },
                    subcategory: {
                        required: "SubCategory is required",
                    },
                },
                errorElement: 'span',
                errorPlacement: function(error, element) {
                    error.addClass('invalid-feedback');
                    if (element.closest('.form-input').length) {
                        element.closest('.form-input').append(error);
                    } else {
                        error.insertAfter(element);
                    }
                },
                highlight: function(element) {
                    $(element).addClass('is-invalid');
                },
                unhighlight: function(element) {
                    $(element).removeClass('is-invalid');
                },
                submitHandler: function(form) {
                    form.submit();
                }
            });

            $('input[name^="subcategorydata["]').each(function() {
                $(this).rules("add", {
                    required: true,
                    firstcharletter: true,
                    messages: {
                        required: "Subcategory is required",
                        firstcharletter: "First character must be a letter"
                    }
                });
            });

            var id = $('input[name^="subcategorydata["]').length;
            $('.addMorcerti').click(function() {
                id++;
                let inputGroup = `
                    <div class="col-md-12 mt-3 subcat-box">
                        <div class="d-flex position-relative gap-2">
                            <div class="flex-grow-1 form-input">
                                <input type="text" name="subcategorydata[${id}]" class="form-control subcat-field"
                                    placeholder="Enter Subcategory Data">
                                <input type="hidden" name="subcategorydata_id[${id}]">
                                <span class="text-danger subcategory_error" style="font-size: 12px;"></span>
                            </div>
                            <button type="button" class="btn btn-danger delete-subcat" style="height: 100%;">
                                <i class="fa fa-trash"></i>
                            </button>
                        </div>
                    </div>
                    `;

                $('.subcategorydatas').append(inputGroup);

                $(`input[name="subcategorydata[${id}]"]`).rules("add", {
                    required: true,
                    firstcharletter: true,
                    messages: {
                        required: "Subcategory is required",
                        firstcharletter: "First character must be a letter",
                    }
                });
            });
            $(document).on('click', '.delete-subcat', function(e) {
                e.preventDefault();

                var row = $(this).closest('.subcategorydata_row, .subcat-box');
                var subcategoryId = row.find('input[name^="subcategorydata_id"]').val();
                var totalRows = $('.subcategorydata_row, .subcat-box').length;

                if (totalRows > 1) {
                    if (subcategoryId) {
                        // Record exists in DB → confirm delete
                        Swal.fire({
                            title: "Are you sure?",
                            text: "You want to delete this subcategory Data",
                            icon: "warning",
                            showCancelButton: true,
                            confirmButtonClass: "btn-success",
                            cancelButtonClass: "d33",
                            confirmButtonText: "Yes",
                            cancelButtonText: "No",
                        }).then((result) => {
                            if (result.isConfirmed) {
                                $.ajax({
                                    url: "<?php echo e(admin_url('inspection_subcategorydata/delete_subcategorydata')); ?>",
                                    type: 'post',
                                    headers: {
                                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr(
                                            'content')
                                    },
                                    data: {
                                        id: subcategoryId
                                    },
                                    success: function(response) {
                                        row.remove();
                                        Swal.fire({
                                            icon: 'success',
                                            title: response.msg,
                                            toast: true,
                                            position: 'top-end',
                                            timer: 3000,
                                            showConfirmButton: false
                                        });
                                    }
                                });
                            }
                        });
                    } else {
                        row.remove();
                    }
                } else {
                    Swal.fire({
                        title: "Warning",
                        text: "At least one record must be present",
                        icon: "warning",
                        confirmButtonClass: "btn-primary",
                        confirmButtonText: "OK"
                    });
                }
            });
        });

        $(document).on('change', '#category', function() {
            var categoryId = $(this).val();
            getsubcategories(categoryId);
        });

        var category_id = "<?php echo e(encryptId($subcategorydatas[0]->fk_category_id)); ?>";
        if (category_id) {
            getsubcategories(category_id);
        }

        function getsubcategories(categoryId) {
            if (categoryId) {
                $.ajax({
                    url: "<?php echo e(admin_url('inspection_subcategory/ajax-list')); ?>/" + categoryId,
                    type: 'GET',
                    dataType: 'json',
                    success: function(data) {
                        $('#subcategory').empty().append('<option value="">Select Sub Category</option>');
                        $.each(data.subcategoryList, function(key, value) {
                            var subcategory_id = "<?php echo e($subcategorydatas[0]->fk_subcategory_id); ?>";
                            var selected = (value.id == subcategory_id) ? 'selected' : '';

                            $('#subcategory').append('<option value="' + value.id + '"' + selected +
                                '>' + value
                                .subcategory + '</option>');
                        });
                        $('#subcategory').trigger('change');
                    },
                    error: function(xhr) {
                        alert('Error fetching subcategories. Please try again.');
                    }
                });
            } else {
                $('#subcategory').empty().append('<option value="">Select Sub Category</option>');
                $('#subcategory').trigger('change');
            }
        }

    </script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('admin.layouts.layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp8.2\htdocs\NeoEHS_Laravel_Complete_Pack\resources\views\inspection_subcategorydata\edit.blade.php ENDPATH**/ ?>