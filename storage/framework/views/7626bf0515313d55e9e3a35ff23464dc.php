<?php $__env->startSection('title', 'Edit Waste Sub Category'); ?>
<?php $__env->startSection('pageurl', admin_url('waste_subcategory/list')); ?>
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
                        <li class="breadcrumb-item" aria-current="page">Sub Catergory</li>
                        <li class="breadcrumb-item active" aria-current="page">Sub Catergory Add</li>
                    </ol>
                </nav>
            </div>

        </div>


        <!-- row -->
        <div class="row">
             <div class="col">
                <div class="card mainCard">

                    <div class="card border-top border-0 border-4 border-primary">
                        <div class="card-body">
                            <div class="card-header">

                                <div class="d-lg-flex align-items-center gap-3">

                                    <div class="position-relative">
                                        <h5 class="card-title">Edit Subcategory</h5>
                                    </div>
                                    <div class="ms-auto">
                                        <?php if (isset($component)) { $__componentOriginalac7f69088198ba705a69e62a8d0c30a0 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalac7f69088198ba705a69e62a8d0c30a0 = $attributes; } ?>
<?php $component = App\View\Components\ButtonBack::resolve(['href' => ''.e(admin_url('waste_subcategory/list')).''] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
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
                            <form action="<?php echo e(admin_url('waste_subcategory/edit/submit')); ?>" method="POST" id="waste_subcategory">
                                <?php echo csrf_field(); ?>


                                <div class="row border rounded m-2 p-3 mb-4">
                                    <div class="col-md-4">
                                        <div class="form-group form-input">
                                            <label class="form-label require">Select Main Category</label>
                                            <select name="main_category_id" id="main_category_id" class="form-control select2" style="width: 100%">
                                                <option value="">Select Main Category</option>
                                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $mainCategories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                                                <option value="<?php echo e(encryptId($category->was_main_cat_id)); ?>"
                                                <?php echo e($was_cat_id == $category->was_main_cat_id ? 'selected' : ''); ?>>
                                                    <?php echo e($category->was_main_cat_name); ?>

                                                </option>
                                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                            </select>
                                        </div>
                                    </div>
                                </div>

                                 <div class="row g-3 border rounded m-2 p-2 pb-4">
                                    <div class="d-flex justify-content-between bg-primary align-items-center mb-3" style=" color:white;">


                                        <label class="fw-bold p-2 m-0">Sub Category Data</label>
                                        <button type="button" class="btn btn-warning btn-sm me-2" id="addMoreSubCategory">
                                            <i class="fas fa-plus"></i> Add Sub Category
                                        </button>
                                    </div>

                                    <div class="col-md-12 sub-category-container">
                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $waste_subcategory; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $subcategory): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                                        <div class="sub-category-item mb-3" data-id="<?php echo e($subcategory->was_sub_cat_id); ?>">
                                            <div class="input-group">

                                                <input type="text"
                                                    name="sub_categories[<?php echo e($index); ?>][name]"
                                                    class="form-control"
                                                    placeholder="Enter Sub Category"
                                                    value="<?php echo e(old('sub_categories.'.$index.'.name', $subcategory->was_sub_cat_name)); ?>">
                                                <button class="btn btn-danger delete-subcategory" type="button">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </div>
                                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['sub_categories.'.$index.'.name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                            <div class="text-danger small mt-1"><?php echo e($message); ?></div>
                                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                            <input type="hidden" name="sub_categories[<?php echo e($index); ?>][id]" value="<?php echo e($subcategory->was_sub_cat_id); ?>">
                                        </div>
                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                    </div>

                                    <div id="additionalSubCategories"></div>
                                </div>

                                <div class="submit-button mt-4" style="text-align: right;">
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
                                    <?php if (isset($component)) { $__componentOriginalb720666b224a65d75384b6acce3e14b7 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalb720666b224a65d75384b6acce3e14b7 = $attributes; } ?>
<?php $component = App\View\Components\ButtonReset::resolve(['class' => 'submit'] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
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
    // Reset form handler
    $('#resetform').on('click', function(e) {
        e.preventDefault();
        location.reload();
    });

    // Initialize form validation
    $('#waste_subcategory').validate({
        rules: {
            main_category_id: {
                required: true
            }
        },
        messages: {
            main_category_id: {
                required: "<?php echo e(__('Category is Required')); ?>"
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

    // Function to add validation rules to a subcategory field
    function addSubCategoryValidation(field) {
        $(field).rules('add', {
            required: true,
            // minlength: 3,
            // maxlength: 10,
            // pattern: /^[a-zA-Z0-9]{3}[a-zA-Z0-9\s\-_'"]*$/,
            messages: {
                required: "<?php echo e(__('Sub Category is Required')); ?>",

            }
        });
    }

    // Add validation to initial subcategory fields (if any)
    $('input[name^="sub_categories["][name$="][name]"]').each(function() {
        addSubCategoryValidation(this);
    });

    // Add more subcategory handler
    let rowCount = $('input[name^="sub_categories["][name$="][name]"]').length; // Start count from existing fields

    $('#addMoreSubCategory').click(function() {
        const newRow = $(`
                <div class="sub-category-item mb-3">
                    <div class="input-group">

                        <input type="text"
                            name="sub_categories[${rowCount}][name]"
                            class="form-control"
                            placeholder="Enter Sub Category">
                        <button class="btn btn-danger delete-subcategory" type="button">
                            <i class="fas fa-trash"></i>
                        </button>
                    </div>
                </div>
            `);

            $('.sub-category-container').append(newRow);

        // Add validation to the new field
        addSubCategoryValidation(newRow.find('input'));

        rowCount++;

        // Remove row handler
        newRow.find('.remove-row').click(function() {
            const input = newRow.find('input');
            if ($('#waste_subcategory').validate()) {
                input.rules('remove'); // Clean up validation rules
            }
            newRow.remove();
        });
    });
});

$(document).on('click', '.delete-subcategory', function() {
    const $item = $(this).closest('.sub-category-item');
    const subcategoryId = $item.data('id');
    // alert(subcategoryId);
    const isSavedItem = !!subcategoryId;

    Swal.fire({
        title: isSavedItem ? 'Are you sure want to delete?' : 'Remove Subcategory?',
        // text: isSavedItem
        //     ? "This will delete the subcategory permanently."
        //     : "Deleting this will remove it from all records.",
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
                    url: "<?php echo e(admin_url('waste_subcategory/delete_sub')); ?>",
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
                        // alert(JSON.stringify(response));
                        Swal.hideLoading();
                        if (response.status === "success") {
                            $item.remove();
                            showSweetAlert('success', 'Deleted!', 'Subcategory has been deleted.');
                        } else {
                            showSweetAlert('error', 'Error!', response.message || 'Failed to delete');
                        }
                    },
                    error: function(xhr) {
                        Swal.hideLoading();
                        showSweetAlert('error', 'Error!', xhr.responseJSON?.message || 'Error deleting');
                    }
                });
            } else {
                $item.remove();
                showSweetAlert('success', 'Removed!', 'Subcategory has been removed.');
            }
        }
    });
});

// Helper function for consistent alerts
function showSweetAlert(icon, title, text) {
    Swal.fire({
        icon: icon,
        title: title,
        text: text,
        timer: 2000,
        showConfirmButton: false
    });
}
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('admin.layouts.layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp8.2\htdocs\NeoEHS_Laravel_Complete_Pack\resources\views\waste_management\waste_subcategory\edit.blade.php ENDPATH**/ ?>