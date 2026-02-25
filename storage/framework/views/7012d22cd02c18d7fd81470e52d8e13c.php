<?php $__env->startSection('title', 'Edit Equipment'); ?>
<?php $__env->startSection('pageurl', admin_url('safety/ppe/equipment')); ?>
<?php $__env->startSection('content'); ?>
    <style>
        .invalid-input {
            border: 1px solid red;
        }

        span#useeafterfix\[\]-error {
            padding: 86px;
        }

        .btn-info {
            border-radius: 7px;
            color: white;
            background-color: rgb(10, 108, 255);
        }

        .btn-info:hover {
            color: white;
            background-color: rgb(10, 108, 255);
        }

        .btn-info:focus {
            color: white;
            background-color: rgb(10, 108, 255);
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
                            <li class="breadcrumb-item" aria-current="page">Safety /PPE Equipments</li>
                            <li class="breadcrumb-item" aria-current="page">Master</li>
                            <li class="breadcrumb-item" aria-current="page">Equipment List</li>
                            <li class="breadcrumb-item active" aria-current="page">Edit Equipment</li>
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
                                            <h5 class="card-title">Edit Equipment</h5>
                                        </div>
                                        <div class="ms-auto">
                                            <?php if (isset($component)) { $__componentOriginalac7f69088198ba705a69e62a8d0c30a0 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalac7f69088198ba705a69e62a8d0c30a0 = $attributes; } ?>
<?php $component = App\View\Components\ButtonBack::resolve(['href' => ''.e(admin_url('safety/ppe/equipment')).''] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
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
                                <form method="POST" id="equipment_data" enctype="multipart/form-data"
                                        action="<?php echo e(admin_url('safety/ppe/equipment/update')); ?>">
                                    <?php echo csrf_field(); ?>
                                    <div class="row m-2">
                                        <div class="col-md-4 m-1">
                                            <div class="form-group form-input">
                                                <label class="form-label require">Category</label>
                                                <select name="cat_id" id="cat_id" class=" form-control select2"
                                                    style="width: 100%">
                                                    <option value="">Select Category</option>
                                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $category; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                                                    <option value="<?php echo e(encryptId($cat->id)); ?>" <?php echo e(encryptId($cat->id) ==
                                                        encryptId($selecetedcat) ? 'selected' : ''); ?>>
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
                                                    <option value="">Select SubCategory</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="row g-3 border rounded m-2 p-2 pb-4" id="equip_section">
                                            <div class="container-bg p-9 d-flex justify-content-between align-items-center p-2 mb-2"
                                                id="card-header-box">

                                                <h5>Equipments</h5>
                                                <span class="btn btn-xs btn-success float-end addMorcerti" id="">
                                                    <i class="fa fa-plus-square"></i> Add More
                                                </span>
                                            </div>
                                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $equipments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $equipment): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                                            <div class="col-md-12 mt-3 border rounded p-3 equip-box"
                                                data-id="<?php echo e($equipment->id); ?>">
                                                <div class="d-flex position-relative gap-2">
                                                    <div class="flex-grow-1">
                                                        <input type="text" name="equipment[<?php echo e($index); ?>]"
                                                            class="form-control equipment-filed"
                                                            value="<?php echo e($equipment->equipment); ?>"
                                                            placeholder="Enter Equipment">
                                                    </div>
                                                    <button type="button" class="btn btn-danger delete-equipment"
                                                        style="height: 100%;">
                                                        <i class="fa fa-trash"></i>
                                                    </button>
                                                    <input type="hidden" name="equip_id[<?php echo e($index); ?>]"
                                                        value="<?php echo e($equipment->id); ?>">
                                                </div>
                                                <div class="col-md-4 mt-2">
                                                    <label class="mb-2">Equipment Image</label>
                                                    <div class="form-group form-input">
                                                        <div class="fileinput fileinput-new" data-provides="fileinput">
                                                            <div class="fileinput-preview img-thumbnail"
                                                                data-trigger="fileinput"
                                                                style="width: 200px; height: 150px;">
                                                                <img src="<?php echo e($equipment->equipment_filepath ? asset('/' . $equipment->equipment_filepath) : asset('assets/images/photo.png')); ?>"
                                                                    alt="Equipment Image" />
                                                            </div>
                                                            <div style="margin-right: 5px;">
                                                                <span class="btn-file d-block">
                                                                    <span
                                                                        class="btn btn-sm btn-primary fileinput-new">Upload attachment</span>
                                                                    <span
                                                                        class="btn btn-sm btn-warning fileinput-exists">Change</span>
                                                                    <input type="file" name="useeafterfix[<?php echo e($index); ?>]"
                                                                        class="form-control useeafterfix"
                                                                        accept="image/jpeg, image/png, image/jpg, image/gif">
                                                                    <span class="text-danger useeafterfix_error"
                                                                        style="font-size: 12px;"></span>
                                                                </span>
                                                            </div>
                                                        </div>
                                                        <span class="error fileuploaderror"></span>
                                                    </div>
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
            $('#resetform').on('click', function(e) {
                e.preventDefault();
                location.reload();
            });
        });
        $(document).ready(function() {
            $(document).on('submit', '#equipment_data', function(e) {
                e.preventDefault();
            });
            $('#equipment_data').validate({
                rules: {
                    cat_id: {
                        required: true,
                    },
                    subcat_id: {
                        required: true,
                    },
                    'equipment[0]': {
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
                    'equipment[0]': {
                        required: "Equipment is required",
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
            $(document).ready(function() {
                $('input[name^="equipment["]').each(function() {
                    $(this).rules("add", {
                        required: true,
                        minlength: 3,
                        maxlength: 20,
                        normalizer: function(value) {
                            return $.trim(value);
                        },
                        messages: {
                            required: "Equipment is required",
                            minlength: "Please enter at least 3 characters",
                            maxlength: "Maximum 20 characters"
                        }
                    });
                });
            });
            $(document).ready(function() {
                $('.useeafterfix').each(function() {
                    $(this).on('change', function() {
                        validateFileInput(this);
                    });
                    if ($(this).val()) {
                        validateFileInput(this);
                    }
                });
                $(document).on('change', '.useeafterfix', function() {
                    validateFileInput(this);
                });
            });
            function validateFileInput(input) {
                const file = input.files[0];
                const container = $(input).closest('.form-group');
                const errorSpan = container.find('.fileuploaderror');
                const allowedTypes = ['image/jpeg', 'image/png', 'image/jpg', 'image/gif', ];
                errorSpan.text('').removeClass('text-danger').hide();
                if (file) {
                    if (!allowedTypes.includes(file.type)) {
                        errorSpan.text('Only JPG, PNG, GIF images or PDF files are allowed')
                            .css({
                                'display': 'block',
                                'margin-top': '5px',
                                'color': '#dc3545',
                                'font-size': '12px'
                            })
                            .addClass('text-danger');

                        $(input).val('');
                        const previewContainer = $(input).closest('.fileinput');
                        previewContainer.find('.fileinput-preview img')
                            .attr('src', "<?php echo e(asset('public/assets/images/photo.png')); ?>");
                        previewContainer.addClass('fileinput-new').removeClass('fileinput-exists');
                    }
                }
            }

            let id = parseInt($('#lastEquipIndex').val()) || 0;
            $('.addMorcerti').click(function() {
                id++;
                let inputGroup = `
                <div class="col-md-12 mt-3 equip-box">
                    <div class="d-flex position-relative gap-2">
                         <div class="flex-grow-1">
                        <input type="text" name="equipment[${id}]" class="form-control equipment-field" placeholder="Enter Equipment">
                      <input type="hidden" name="equip_id[${id}]">
                        </div>
                           <button type="button" class="btn btn-danger delete-equipment" style="height: 100%;">
                                <i class="fa fa-trash"></i>
                            </button>
                        </div>
                        <div class="col-md-4 mt-2">
                            <label class="mb-2">Equipment Image</label>
                            <div class="form-group form-input">
                                <div class="fileinput fileinput-new" data-provides="fileinput">
                                    <div class="fileinput-preview img-thumbnail" data-trigger="fileinput" style="width: 200px; height: 150px;">
                                        <img src="<?php echo e(asset('assets/images/photo.png')); ?>" />
                                    </div>
                                    <div style="margin-right: 5px;">
                                        <span class="btn-file" style="display: inline-block;">
                                            <span class="btn btn-sm btn-primary fileinput-new">Upload attachment</span>
                                            <span class="btn btn-sm btn-warning fileinput-exists">Change</span>
                                            <input type="file" name="useeafterfix[${id}]" class="form-control useeafterfix" accept="image/*,"><br>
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
                $(`input[name="equipment[${id}]"]`).rules("add", {
                    required: true,
                    minlength: 3,
                    maxlength: 20,
                    messages: {
                        required: "Equipment is required",
                        minlength: "Please enter at least 3 characters",
                        maxlength: "Maximum 20 characters"
                    }
                });
                $('#equip_section').find('.useeafterfix').last().on('change', function() {
                    validateFileInput(this);
                });
            });
            $(document).on('click', '.delete-equipment', function() {
                let equipBoxes = $('.equip-box');
                if (equipBoxes.length > 1) {
                    let box = $(this).closest('.equip-box');
                    let equipId = box.data('id');
                    Swal.fire({
                        title: 'Are you sure?',
                        text: "Do you really want to delete this equipment?",
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonColor: '#3085d6',
                        cancelButtonColor: '#d33',
                        confirmButtonText: 'Yes'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            if (equipId) {
                                $.ajax({
                                    url: "<?php echo e(admin_url('safety/equipment/delete')); ?>",
                                    type: 'POST',
                                    headers: {
                                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr(
                                            'content')
                                    },
                                    data: {
                                        id: equipId
                                    },
                                    success: function(response) {
                                        if (response.status === 'success') {
                                            box.remove();
                                        } else {
                                            Swal.fire('Error',
                                                'Unable to delete equipment.',
                                                'error');
                                        }
                                    },
                                    error: function() {
                                        Swal.fire('Error', 'Server error occurred.',
                                            'error');
                                    }
                                });
                            } else {
                                box.remove();
                                renumberInputs();
                            }
                        }
                    });
                } else {
                    Swal.fire({
                        icon: 'warning',
                        title: 'Warning',
                        text: 'At least one Equipment is required.',
                        confirmButtonColor: '#d33'
                    });
                }
            });
        });
        $(document).ready(function() {
            $(document).on('change', '#cat_id', function() {
                var catId = $(this).val();
                getsubdata(catId)
            });
            var catId = '<?php echo e(encryptId($selecetedcat)); ?>';
            if (catId != "") {
                getsubdata(catId);
            }
        });
        function getsubdata(catId) {
            $.ajax({
                type: 'GET',
                url: "<?php echo e(admin_url('safety/ppe/equipment/getsub')); ?>",
                data: {
                    catId: catId
                },
                success: function(data) {
                    var subcatId = '<?php echo e($selecetedsubcat); ?>';
                    $('#subcat_id').empty();
                    $('#subcat_id').append('<option value="">Select Subcategory</option>');
                    $.each(data, function(index, item) {
                        var selected = (item.id == subcatId) ? 'selected' : '';
                        $('#subcat_id').append(
                            '<option value="' + item.id + '" ' + selected + '>' + item
                            .subcategory +
                            '</option>'
                        );
                    });
                }
            });
        }
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('admin.layouts.layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp8.2\htdocs\NeoEHS_Laravel_Complete_Pack\resources\views\safety\equipment\edit.blade.php ENDPATH**/ ?>