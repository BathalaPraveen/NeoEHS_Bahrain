<?php $__env->startSection('title', 'Add Chemical'); ?>
<?php $__env->startSection('pageurl', admin_url('chemical/chemical')); ?>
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
                            <li class="breadcrumb-item" aria-current="page">Chemical Management</li>
                            <li class="breadcrumb-item" aria-current="page"><a href="<?php echo e(admin_url('chemical/chemical')); ?>"
                                    class="">Chemical</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Chemical Add</li>
                        </ol>
                    </nav>
                </div>
            </div>
            <!--end breadcrumb-->
            <div class="row">
                <div class="col">
                    <div class="card mainCard">
                        <div class="card border-top border-0 border-4 border-primary">
                            <div class="card-body">
                                <div class="card-header">
                                    <div class="d-lg-flex align-items-center gap-3">
                                        <div class="position-relative">
                                            <h5 class="card-title">Add Chemical</h5>
                                        </div>
                                        <div class="ms-auto">
                                            <?php if (isset($component)) { $__componentOriginalac7f69088198ba705a69e62a8d0c30a0 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalac7f69088198ba705a69e62a8d0c30a0 = $attributes; } ?>
<?php $component = App\View\Components\ButtonBack::resolve(['href' => ''.e(admin_url('chemical/chemical')).''] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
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

                                <div class="card">
                                    <div class="card-body">
                                        <div class="basic-form">
                                            <form method="POST" id="chemical_data" enctype="multipart/form-data"
                                                action="<?php echo e(admin_url('chemical/add_chemical/submit')); ?>">
                                                <?php echo csrf_field(); ?>
                                                <div class="row">

                                                    <div class="col-md-4 m-1">
                                                        <div class="form-group form-input">
                                                            <label class="form-label require">Category</label>
                                                            <select name="cat_id" id="cat_id"
                                                                class=" form-control select2" style="width: 100%">
                                                                <option value="">Select Category</option>
                                                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $category; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                                                                    <option value="<?php echo e(encryptId($cat->id)); ?>">
                                                                        <?php echo e($cat->category); ?></option>
                                                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                                            </select>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-4 m-1">
                                                        <div class="form-group form-input">
                                                            <label class="form-label require">Sub Category</label>
                                                            <select name="subcat_id" id="subcat_id"
                                                                class=" form-control select2" style="width: 100%">
                                                                <option value="">Select Subcategory</option>
                                                                
                                                            </select>
                                                        </div>
                                                    </div>
                                                    <div class="row g-3 border rounded m-1 mt-4 my-1 p-2 pb-4"
                                                        id="equip_section">
                                                        <label for="" class="fw-bold p-2 bg-primary"
                                                            style=" color:white; font-size:18px;"
                                                            id="card-header-box">
                                                            Chemicals
                                                            <span class="btn btn-xs btn-success float-end addMorcerti"
                                                                id="">
                                                                <i class="fa fa-plus-square"> Add More</i>
                                                            </span>
                                                        </label>
                                                        <div class="col-md-12 mt-3 equip_box">
                                                            <div class="d-flex position-relative gap-2">
                                                                <div class="flex-grow-1">
                                                                    <input type="text" name="chemical[0]"
                                                                        class="form-control subcat-field"
                                                                        placeholder="Enter Chemical">
                                                                </div>
                                                                <button type="button"
                                                                    class="btn btn-danger  delete-chemical"
                                                                    style="height: 100%;">
                                                                    <i class="fa fa-trash"></i>
                                                                </button>
                                                            </div>


                                                            <div class="col-md-4 mt-2">
                                                                <label class="mb-2"> Chemical Image</label>
                                                                <div class="form-group form-input">
                                                                    <div class="fileinput fileinput-new"
                                                                        data-provides="fileinput">
                                                                        <div class="fileinput-preview img-thumbnail"
                                                                            data-trigger="fileinput"
                                                                            style="width: 200px; height: 150px;">
                                                                            <img
                                                                                src="<?php echo e(asset('assets/images/photo.png')); ?>" />
                                                                        </div>
                                                                        <div style="margin-right: 5px;">
                                                                            <span class="btn-file"
                                                                                style="display: inline-block;">
                                                                                <span
                                                                                    class="btn btn-sm btn-primary fileinput-new">Upload
                                                                                    attachment</span>
                                                                                <span
                                                                                    class="btn btn-sm btn-warning fileinput-exists">Change</span>
                                                                                <input type="file" name="useeafterfix[0]"
                                                                                    class="form-control useeafterfix"
                                                                                    accept="image/*"><br>
                                                                                <span class="text-danger useeafterfix_error"
                                                                                    style="font-size: 12px;"></span>
                                                                        </div>
                                                                    </div>
                                                                    <span class="error fileuploaderror"></span>
                                                                </div><br>
                                                            </div>


                                                        </div>
                                                    </div>

                                                </div>
                                                <hr>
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
                                            </form>
                                        </div>
                                    </div>
                                </div>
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
    <script type="text/javascript" nonce="projectcab">
        $(document).ready(function() {
            $('#resetform').on('click', function(e) {
                e.preventDefault();
                location.reload();
            });
        });

        $(document).ready(function() {
            $(document).on('submit', '#chemical_data', function(e) {
                e.preventDefault();
            });


            $('#chemical_data').validate({
                rules: {
                    cat_id: {
                        required: true,
                    },
                    subcat_id: {
                        required: true,
                    },
                    'chemical[0]': {
                        required: true,
                        minlength: 3,
                        maxlength: 20,
                        normalizer: function(value) {
                            return $.trim(value);
                        },
                    }
                },
                messages: {
                    cat_id: {
                        required: "Category is required",
                    },
                    subcat_id: {
                        required: "SubCategory is required",
                    },
                    'chemical[0]': {
                        required: "Chemical is required",
                        minlength: "Minimum 3 characters",
                        maxlength: "Maximum 20 characters"
                    }
                },
                errorElement: 'span',
                errorPlacement: function(error, element) {
                    error.addClass('invalid-feedback');

                    if (element.closest('.form-input').length) {
                        element.closest('.form-input').append(error);
                    } else if (element.parent('.flex-grow-1').length) {
                        element.parent('.flex-grow-1').append(error);
                    } else {
                        element.after(error);
                    }
                },
                highlight: function(element, errorClass, validClass) {
                    $(element).addClass('is-invalid');
                },
                unhighlight: function(element, errorClass, validClass) {
                    $(element).removeClass('is-invalid');
                },
                submitHandler: function(form) {
                    if ($(form).valid()) {
                        form.submit();
                    }
                    return false;
                }
            });
            $('input[name="useeafterfix[]"]').on('change', function() {
                validateImageFile(this);
            });

            // Add More Subcategories
            var id = 0;
            $('.addMorcerti').click(function() {
                id++;
                let inputGroup = `
                <div class="col-md-12 mt-3 equip_box">
                   <div class="d-flex position-relative gap-2">
                     <div class="flex-grow-1">
                        <input type="text" name="chemical[${id}]" class="form-control subcat-field" placeholder="Enter Chemical">
                     </div>
                        <button type="button" class="btn btn-danger  delete-chemical"
                        style="height: 100%;">
                        <i class="fa fa-trash"></i>
                        </button>
                   </div>
                        <div class="col-md-4 mt-2">
                            <label class="mb-2">Chemical Image</label>
                            <div class="form-group form-input">
                                <div class="fileinput fileinput-new" data-provides="fileinput">
                                    <div class="fileinput-preview img-thumbnail" data-trigger="fileinput" style="width: 200px; height: 150px;">
                                        <img src="<?php echo e(asset('assets/images/photo.png')); ?>" />
                                    </div>
                                    <div style="margin-right: 5px;">
                                        <span class="btn-file" style="display: inline-block;">
                                            <span class="btn btn-sm btn-primary fileinput-new">Upload attachment</span>
                                            <span class="btn btn-sm btn-warning fileinput-exists">Change</span>
                                            <input type="file" name="useeafterfix[${id}]" class="form-control useeafterfix" accept="image/*"><br>
                                            <span class="text-danger useeafterfix_error" style="font-size: 12px;"></span>
                                        </span>
                                    </div>
                                </div>
                                <span class="error fileuploaderror"></span>
                            </div><br>
                        </div>

                    </div>
                </div>

                `;
                $('#equip_section').append(inputGroup);


                $(`input[name="chemical[${id}]"]`).rules("add", {
                    required: true,
                    minlength: 3,
                    maxlength: 20,
                    normalizer: function(value) {
                        return $.trim(value);
                    },
                    messages: {
                        required: "Chemical is required",
                        minlength: "Please enter at least 3 characters",
                        maxlength: "Maximum 20 characters"
                    }
                });
                $(`input[name="useeafterfix[]"]`).last().on('change', function() {
                    validateImageFile(this);
                });


            });

            function validateImageFile(fileInput) {
                const file = fileInput.files[0];
                const errorSpan = $(fileInput).closest('.form-group').find('.fileuploaderror');
                const allowedTypes = ['image/jpeg', 'image/png', 'image/jpg', 'image/gif'];

                if (file) {
                    if (!allowedTypes.includes(file.type)) {
                        errorSpan.text('Only image files (JPG, PNG, JPEG) are allowed.').css({
                            'display': 'block',
                            'margin-top': '5px',
                            'color': '#dc3545',
                            'font-size': '12px'
                        });
                        fileInput.value = '';
                    } else {
                        errorSpan.text('').css('display', 'none');
                    }
                } else {
                    errorSpan.text('').css('display', 'none');
                }
            }



            $(document).on('click', '.delete-chemical', function() {
                if ($('.equip_box').length <= 1) {
                    Swal.fire({
                        icon: 'warning',
                        title: 'At least one chemical is required',
                        confirmButtonText: 'OK'
                    });
                } else {
                    $(this).closest('.equip_box').remove();
                }
            });


        });
        $(document).ready(function() {
            $(document).on('change', '#cat_id', function() {
                var catId = ($(this).val());
                $.ajax({
                    type: 'GET',
                    url: "<?php echo e(admin_url('chemical/chemical/getsub')); ?>",
                    data: {
                        catId: catId
                    },
                    success: function(data) {
                        $('#subcat_id').empty();
                        $('#subcat_id').append(
                            '<option value="">Select Subcategory</option>');
                        $.each(data, function(index, item) {
                            $('#subcat_id').append($('<option>', {
                                value: item.id,
                                text: item.subcategory
                            }));
                        });
                    }

                });
            });
        });
    </script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('admin.layouts.layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp8.2\htdocs\NeoEHS_Laravel_Complete_Pack\resources\views\chemical\chemical\add.blade.php ENDPATH**/ ?>