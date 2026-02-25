<?php $__env->startSection('title', 'Edit Waste Type Category'); ?>
<?php $__env->startSection('pageurl', admin_url('waste_was_type/list')); ?>
<?php $__env->startSection('content'); ?>
    <div class="main-content app-content">
        <div class="container-fluid main-content">
            <!--breadcrumb-->
            <div class="card page-breadcrumb d-none d-sm-flex p-2 mb-3">
                <div class="">
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb mb-0 p-0">
                            <li class="breadcrumb-item">
                                <a href="<?php echo e(admin_url('home')); ?>"><i class="bx bx-home-alt"></i></a>
                            </li>
                            <li class="breadcrumb-item" aria-current="page">Waste Management</li>
                            <li class="breadcrumb-item" aria-current="page">Waste Type</li>
                            <li class="breadcrumb-item active" aria-current="page">Waste Type Add</li>
                        </ol>
                    </nav>
                </div>
            </div>
            <!--end breadcrumb-->
            <!-- row -->
            <div class="row">
                <div class="col">
                    <div class="card mainCard">
                        <div class="card border-top border-0 border-4 border-primary">
                            <div class="card-body">
                                <div class="card-header">
                                    <div class="d-lg-flex align-items-center gap-3">
                                        <div class="position-relative">
                                            <h5 class="card-title">Edit Waste Type</h5>
                                        </div>
                                        <div class="ms-auto">
                                            <?php if (isset($component)) { $__componentOriginalac7f69088198ba705a69e62a8d0c30a0 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalac7f69088198ba705a69e62a8d0c30a0 = $attributes; } ?>
<?php $component = App\View\Components\ButtonBack::resolve(['href' => ''.e(admin_url('waste_was_type/list')).''] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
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
                                <form action="<?php echo e(admin_url('waste_was_type/edit/submit')); ?>" method="POST"
                                    id="waste_was_type">
                                    <?php echo csrf_field(); ?>
                                    <input type="hidden" name="id"
                                        value="<?php echo e(encryptId($wasteTypeData->was_waste_type_id ?? '')); ?>">
                                    <div class="row border rounded m-2 p-3 mb-4">
                                        <div class="col-md-4">
                                            <div class="form-group form-input">
                                                <label class="form-label require">Select Main Category</label>
                                                <select name="main_category_id" id="main_category_id"
                                                    class="form-control select2" style="width: 100%">
                                                    <option value="">Select Main Category</option>
                                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $mainCategories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                                                        <option value="<?php echo e(encryptId($category->was_main_cat_id)); ?>"
                                                            <?php echo e(($was_cat_id ?? '') == $category->was_main_cat_id ? 'selected' : ''); ?>>
                                                            <?php echo e($category->was_main_cat_name); ?>

                                                        </option>
                                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="form-group form-input">
                                                <label class="form-label require">Select Sub Category</label>
                                                <select name="sub_category_id" id="sub_category_id"
                                                    class="form-control select2" style="width: 100%">
                                                    <option value="">Select Sub Category</option>
                                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(isset($subCategories) && count($subCategories) > 0): ?>
                                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $subCategories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $subCategory): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                                                            <option value="<?php echo e($subCategory->was_sub_cat_id); ?>"
                                                                <?php echo e((int) $waste_subcategory === (int) $subCategory->was_sub_cat_id ? 'selected' : ''); ?>>
                                                                <?php echo e($subCategory->was_sub_cat_name); ?>

                                                            </option>
                                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row g-3 border rounded m-2 p-2 pb-4">
                                        <div class="d-flex justify-content-between bg-primary align-items-center mb-3"
                                            style=" color:white;">
                                            <label class="fw-bold p-2 m-0">Waste Type Data</label>
                                            <button type="button" class="btn btn-warning btn-sm me-2"
                                                id="addMoreWasteType">
                                                <i class="fas fa-plus"></i> Add Waste Type
                                            </button>
                                        </div>
                                        <div id="wasteTypeContainer">
                                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $waste_subcategorys; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $wasteType): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                                                <div class="col-md-12 sub-category-row mt-3"
                                                    data-id="<?php echo e($wasteType['was_waste_type_id']); ?>">
                                                    <div class="form-group form-input">
                                                        <div class="input-group">
                                                            <input type="text"
                                                                name="waste_type[<?php echo e($index); ?>][name]"
                                                                class="form-control" placeholder="Enter Waste Type"
                                                                value="<?php echo e($wasteType['was_waste_type_name']); ?>">
                                                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(isset($wasteType['was_waste_type_id'])): ?>
                                                                <input type="hidden"
                                                                    name="waste_type[<?php echo e($index); ?>][id]"
                                                                    value="<?php echo e(encryptId($wasteType['was_waste_type_id'])); ?>">
                                                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                                            <button type="button" class="btn btn-danger delete-waste_type"
                                                                <?php echo e($index === 0 ? 'disabled' : ''); ?>>
                                                                <i class="fas fa-trash"></i>
                                                            </button>
                                                        </div>
                                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['waste_type.' . $index . '.name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                                            <span class="text-danger"><?php echo e($message); ?></span>
                                                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                                    </div>
                                                </div>
                                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                        </div>
                                        <div id="additionalwastetype"></div>
                                    </div>
                                    <div class="submit-button" style="text-align: right;">
                                        <?php if (isset($component)) { $__componentOriginalb2263bb965631cc0b581535af1f1cd26 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalb2263bb965631cc0b581535af1f1cd26 = $attributes; } ?>
<?php $component = App\View\Components\ButtonSubmit::resolve(['class' => 'submit'] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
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
            </div>
        </div>
    </div>
<?php $__env->stopSection(); ?>
<?php $__env->startPush('script'); ?>
    <script type="text/javascript" nonce="projectcab">
        $(document).ready(function() {
            // Initialize elements
            const mainCategoryDropdown = $('#main_category_id');
            const subCategoryDropdown = $('#sub_category_id');
            // Function to load subcategories
            function loadSubCategories(mainCatId) {
                if (mainCatId) {
                    $.ajax({
                        url: "<?php echo e(admin_url('waste_was_type/waste_sub_dropdown')); ?>",
                        type: 'get',
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        },
                        data: {
                            id: mainCatId,
                        },
                        dataType: 'json',
                        beforeSend: function() {
                            subCategoryDropdown.html('<option value="">Loading...</option>');
                        },
                        success: function(response) {
                            if (response.length > 0) {
                                let options = '<option value="">Select Sub Category</option>';
                                $.each(response, function(key, value) {
                                    const selected = (value.was_sub_cat_id ==
                                            "<?php echo e($waste_subcategory ?? ''); ?>") ?
                                        'selected' : '';
                                    options += '<option value="' + value.was_sub_cat_id + '" ' +
                                        selected + '>' + value.was_sub_cat_name + '</option>';
                                });
                                subCategoryDropdown.html(options).prop('disabled', false);
                            } else {
                                subCategoryDropdown.html(
                                    '<option value="">No subcategories found</option>').prop(
                                    'disabled', false);
                            }
                        },
                        error: function() {
                            subCategoryDropdown.html(
                                '<option value="">Error loading subcategories</option>').prop(
                                'disabled', false);
                        }
                    });
                } else {
                    subCategoryDropdown.html('<option value="">Select Sub Category</option>').prop('disabled',
                        true);
                }
            }
            // Load subcategories if main category is already selected (for edit mode)
            const initialMainCatId = mainCategoryDropdown.val();
            if (initialMainCatId) {
                loadSubCategories(initialMainCatId);
            }
            // Attach change event handler
            mainCategoryDropdown.change(function() {
                const selectedMainCatId = $(this).val();
                loadSubCategories(selectedMainCatId);
            });
            // Reset form handler
            $('button[type="reset"]').on('click', function(e) {
                e.preventDefault();
                location.reload();
            });
            // Initialize form validation
            $('#waste_was_type').validate({
                rules: {
                    main_category_id: {
                        required: true
                    },
                    sub_category_id: {
                        required: true
                    }
                },
                messages: {
                    main_category_id: {
                        required: "<?php echo e(__('Category is Required')); ?>"
                    },
                    sub_category_id: {
                        required: "<?php echo e(__('Sub Category is Required')); ?>"
                    }
                },
                errorElement: 'span',
                errorPlacement: function(error, element) {
                    error.addClass('invalid-feedback');
                    element.closest('.form-input').append(error);
                },
                highlight: function(element, errorClass, validClass) {
                    $(element).addClass('is-invalid');
                },
                unhighlight: function(element, errorClass, validClass) {
                    $(element).removeClass('is-invalid');
                },
                submitHandler: function(form) {
                    form.submit();
                }
            });
            // Add validation to waste type fields
            function addwastetypeValidation(field) {
                $(field).rules('add', {
                    required: true,
                    messages: {
                        required: "<?php echo e(__('Waste Type is Required')); ?>"
                    }
                });
            }
            // Initialize validation for existing waste type fields
            $('input[name^="waste_type["][name$="][name]"]').each(function() {
                addwastetypeValidation(this);
            });
            // Add more waste type handler
            let rowCount = <?php echo e(count($waste_subcategorys)); ?>;
            $('#addMoreWasteType').click(function() {
                const newRow = $(`
            <div class="col-md-12 sub-category-row mt-3">
                <div class="form-group form-input">
                    <div class="input-group">
                        <input type="text" name="waste_type[${rowCount}][name]" class="form-control" placeholder="Enter Waste Type">
                        <button type="button" class="btn btn-danger remove-row">
                            <i class="fas fa-trash"></i>
                        </button>
                    </div>
                </div>
            </div>
        `);
                $('#additionalwastetype').append(newRow);
                addwastetypeValidation(newRow.find('input'));
                // Enable remove button if there are multiple rows
                if ($('.sub-category-row').length > 1) {
                    $('.remove-row').prop('disabled', false);
                }
                rowCount++;
            });
            // Remove row handler
            $(document).on('click', '.remove-row', function() {
                $(this).closest('.sub-category-row').remove();
                reindexWasteTypeFields();
                // Disable remove button if only one row remains
                if ($('.sub-category-row').length <= 1) {
                    $('.remove-row:first').prop('disabled', true);
                }
            });
            // Function to reindex all waste type fields
            function reindexWasteTypeFields() {
                $('.sub-category-row').each(function(index) {
                    $(this).find('input[name^="waste_type["]').each(function() {
                        const name = $(this).attr('name');
                        const newName = name.replace(/waste_type\[\d+\]/, `waste_type[${index}]`);
                        $(this).attr('name', newName);
                    });
                });
                rowCount = $('.sub-category-row').length;
            }
        });
        $(document).on('click', '.delete-waste_type', function() {
            const $item = $(this).closest('.sub-category-row');
            const subcategoryId = $item.data('id');
            const isSavedItem = !!subcategoryId;
            Swal.fire({
                title: isSavedItem ? 'Are you sure want to delete?' : 'Remove Waste Type?',
                icon: isSavedItem ? 'warning' : 'question',
                showCancelButton: true,
                confirmButtonText: isSavedItem ? 'Delete' : 'Remove',
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                reverseButtons: true,
                customClass: {
                    confirmButton: 'swal-confirm-btn',
                    cancelButton: 'swal-cancel-btn'
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    if (isSavedItem) {
                        $.ajax({
                            url: "<?php echo e(admin_url('waste_was_type/delete_wastetyp')); ?>",
                            type: 'post',
                            headers: {
                                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                            },
                            data: {
                                id: subcategoryId,
                            },
                            beforeSend: function() {
                                Swal.showLoading();
                            },
                            success: function(response) {
                                Swal.hideLoading();
                                if (response.status === "success") {
                                    $item.remove();
                                    showSweetAlert('success', 'Deleted!',
                                        'Waste Type has been deleted.');
                                } else {
                                    showSweetAlert('error', 'Error!', response.message ||
                                        'Failed to delete');
                                }
                            },
                            error: function(xhr) {
                                Swal.hideLoading();
                                showSweetAlert('error', 'Error!', xhr.responseJSON?.message ||
                                    'Error deleting');
                            }
                        });
                    } else {
                        $item.remove();
                        showSweetAlert('success', 'Removed!', 'Waste Type has been removed.');
                    }
                }
            });
        });
    </script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('admin.layouts.layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp8.2\htdocs\NeoEHS_Laravel_Complete_Pack\resources\views\waste_management\waste_wastype\edit.blade.php ENDPATH**/ ?>