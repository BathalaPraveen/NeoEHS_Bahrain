<?php $__env->startSection('title', ' Chemical Add'); ?>
<?php $__env->startSection('pageurl', admin_url('chemical/stock')); ?>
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
                            <li class="breadcrumb-item" aria-current="page"><a href="<?php echo e(admin_url('chemical/stock')); ?>"
                                    class="">Chemical List</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Chemical Stock Add</li>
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
                                            <h5 class="card-title">Add Chemical Stock</h5>
                                        </div>
                                        <div class="ms-auto">
                                            <?php if (isset($component)) { $__componentOriginalac7f69088198ba705a69e62a8d0c30a0 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalac7f69088198ba705a69e62a8d0c30a0 = $attributes; } ?>
<?php $component = App\View\Components\ButtonBack::resolve(['href' => ''.e(admin_url('chemical/stock')).''] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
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
                                            <form method="POST" id="safetppeadd"
                                                action="<?php echo e(admin_url('chemical/add_stock/submit')); ?>"
                                                enctype="multipart/form-data">
                                                <?php echo csrf_field(); ?>
                                                <div class="row">
                                                    <div>
                                                        <div class="row g-3 border rounded m-2 p-2 pb-4">
                                                            <label for="" class="fw-bold p-2 bg-primary"
                                                                style="color:white; font-size:18px;"
                                                                id="card-header-box">Basic Details</label>
                                                            <div class="col-md-4">
                                                                <div class="form-group form-input">
                                                                    <label class="form-label">Stock ID</label>
                                                                    <input type="text" readonly name="stock_id"
                                                                        id='stock_id' class="form-control"
                                                                        value="<?php echo e($stockuniq); ?>">
                                                                </div>
                                                                <input type="hidden" name="reported_by" id="reported_by"
                                                                    value="<?php echo e($user_id); ?>">
                                                            </div>
                                                            <div class="col-md-4">
                                                                <div class="form-group form-input">
                                                                    <label class="form-label">Stock Reported By</label>
                                                                    <input type="text" readonly name="DES_NAME"
                                                                        id='DES_NAME' class="form-control"
                                                                        value="<?php echo e($username); ?>">
                                                                </div>
                                                            </div>
                                                            <div class="col-md-4">
                                                                <div class="form-group form-input">
                                                                    <label class="form-label">Stock Reported Date</label>
                                                                    <input type="text" readonly name="reported_date"
                                                                        id='reported_date' class="form-control"
                                                                        value="<?php echo e(Displaydatetimeformat($currentDateTime)); ?>">
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div>
                                                        <div class="row g-3 border rounded m-2 my-1 p-2 pb-4">
                                                            <label for="" class="fw-bold p-2 bg-primary"
                                                                style="color:white; font-size:18px;"
                                                                id="card-header-box">Operating Management Details</label>
                                                            <div class="col-md-3">
                                                                <div class="form-group form-input">
                                                                    <label
                                                                        class="form-label require"><?php echo e(__('common.company_name')); ?></label>
                                                                    <select name="cont_company" id="cont_company"
                                                                        class=" form-control select2"
                                                                        style="width: 100%">
                                                                        <option value="">
                                                                            <?php echo e(__('common.select_comp')); ?></option>
                                                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $companyList; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $company): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                                                                            <option value="<?php echo e(encryptId($company->id)); ?>">
                                                                                <?php echo e($company->company_name); ?></option>
                                                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                                                    </select>
                                                                    <span class="text-danger cont_company_error"
                                                                        style="font-size: 12px;"></span>
                                                                </div>
                                                            </div>
                                                            <div class="col-md-3">
                                                                <div class="form-group form-input">
                                                                    <label
                                                                        class="form-label require"><?php echo e(__('common.loc_name')); ?></label>
                                                                    <select name="cont_location" id="cont_location"
                                                                        class=" form-control select2"
                                                                        style="width: 100%">
                                                                        <option value="">
                                                                            <?php echo e(__('common.select_loc')); ?></option>
                                                                    </select>
                                                                    <span class="text-danger cont_location_error"
                                                                        style="font-size: 12px;"></span>
                                                                </div>
                                                            </div>
                                                            <div class="col-md-3">
                                                                <div class="form-group form-input">
                                                                    <label
                                                                        class="form-label require"><?php echo e(__('common.unit_name')); ?></label>
                                                                    <select name="cont_unit" id="cont_unit"
                                                                        class=" form-control select2"
                                                                        style="width: 100%">
                                                                        <option value="">
                                                                            <?php echo e(__('common.select_unit')); ?></option>
                                                                    </select>
                                                                    <span class="text-danger cont_unit_error"
                                                                        style="font-size: 12px;"></span>
                                                                </div>
                                                            </div>
                                                            <div class="col-md-3">
                                                                <div class="form-group form-input">
                                                                    <label
                                                                        class="form-label require"><?php echo e(__('common.dept_name')); ?></label>
                                                                    <select name="cont_dept" id="cont_dept"
                                                                        class=" form-control select2"
                                                                        style="width: 100%">
                                                                        <option value="">
                                                                            <?php echo e(__('common.select_dept')); ?></option>
                                                                    </select>
                                                                    <span class="text-danger cont_dept_error"
                                                                        style="font-size: 12px;"></span>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div>
                                                        <div class="row g-3 border rounded m-2 my-1 p-2 pb-4">
                                                            <label for="" class="fw-bold p-2 bg-primary"
                                                                style=" color:white; font-size:18px;"
                                                                id="card-header-box">Supplier Details
                                                            </label>
                                                            <div class="d-flex justify-content-center">
                                                                <div class="col-md-4">
                                                                    <div class="form-group form-input">
                                                                        <label class="form-label require">Supplier
                                                                            Name</label>
                                                                        <select name="supplier" id="supplier"
                                                                            class="form-control select2"
                                                                            style="width: 100%">
                                                                            <option value="">Select Supplier Name
                                                                            </option>
                                                                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $supplier; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $value): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                                                                                <option value="<?php echo e($value->id); ?>">
                                                                                    <?php echo e($value->company_name); ?></option>
                                                                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                                                        </select>
                                                                        <span class="text-danger cont_company_error"
                                                                            style="font-size: 12px;"></span>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="row g-3 border rounded m-2 my-1 p-2 pb-4 "
                                                            id="stock-section">
                                                            <label for="" class="fw-bold p-2 bg-primary"
                                                                style="color:white; font-size:18px;"
                                                                id="card-header-box">Chemical Item List
                                                                <span class="btn btn-xs btn-success float-end addMorcerti"
                                                                    id="">
                                                                    <i class="fa fa-plus-square"> Add More</i>
                                                                </span>
                                                            </label>
                                                            <div
                                                                class="position-relative border p-3 mb-3 rounded addmoreform">
                                                                <div class="row ">
                                                                    <div class="col-md-4">
                                                                        <div class="form-group form-input">
                                                                            <label
                                                                                class="form-label require">Category</label>
                                                                            <select name="category[1]" id="category"
                                                                                class="form-control select2 cat_id"
                                                                                style="width: 100%">
                                                                                <option value="">Select Category
                                                                                </option>
                                                                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $category; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $value): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                                                                                    <option value="<?php echo e($value->id); ?>">
                                                                                        <?php echo e($value->category); ?></option>
                                                                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                                                            </select>
                                                                            <span class="text-danger cont_company_error"
                                                                                style="font-size: 12px;"></span>
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-md-4">
                                                                        <div class="form-group form-input">
                                                                            <label class="form-label require ">
                                                                                SubCategory</label>
                                                                            <select name="subcategory[1]" id="subcategory"
                                                                                class="form-control select2 subcat"
                                                                                style="width: 100%">
                                                                                <option value="">Select SubCategory
                                                                                </option>
                                                                            </select>
                                                                            <span class="text-danger cont_company_error"
                                                                                style="font-size: 12px;"></span>
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-md-4">
                                                                        <div class="form-group form-input">
                                                                            <label class="form-label require"> Chemical
                                                                            </label>
                                                                            <select name="chemical[1]" id="chemical"
                                                                                class="form-control select2 chem"
                                                                                style="width: 100%">
                                                                                <option value="">Select Chemical
                                                                                </option>
                                                                            </select>
                                                                            <span class="text-danger cont_company_error"
                                                                                style="font-size: 12px;"></span>
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-md-4 mt-2">
                                                                        <div class="form-group form-input">
                                                                            <label
                                                                                class="form-label require">Quantity(Liters)</label>
                                                                            <input type="number" name="quantity[1]"
                                                                                id='quantity' class="form-control"
                                                                                placeholder=" Enter Quantity"
                                                                                min="1" step="1"
                                                                                oninput="this.value = this.value.replace(/[^0-9]/g, '').replace(/^0+/, '');"
                                                                                onkeydown="return event.key !== 'e' && event.key !== '-' && event.key !== '.'">
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-md-4 mt-2">
                                                                        <div class="form-group form-input">
                                                                            <label class="form-label require">Purchase
                                                                                Date</label>
                                                                            <input type="date" name="purchase_date[1]"
                                                                                class="form-control purchase-date">
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-md-4 mt-2">
                                                                        <div class="form-group form-input">
                                                                            <label class="form-label require">Expiry
                                                                                Date</label>
                                                                            <input type="date" name="expiry_date[1]"
                                                                                class="form-control expiry-date">
                                                                        </div>
                                                                    </div>
                                                                    
                                                                </div>

                                                            </div>
                                                        </div>
                                                        <div class="submit-button" style="text-align:center;">
                                                            <?php if (isset($component)) { $__componentOriginalb2263bb965631cc0b581535af1f1cd26 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalb2263bb965631cc0b581535af1f1cd26 = $attributes; } ?>
<?php $component = App\View\Components\ButtonSubmit::resolve(['class' => 'submit'] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('button-submit'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\ButtonSubmit::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['attr_sub' => '1']); ?>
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
            $(document).on('change', '.cat_id', function() {
                var catId = $(this).val();
                var row = $(this).closest('.addmoreform');
                var subcategoryDropdown = row.find('.subcat');
                var chemicalDropdown = row.find('.chem');

                subcategoryDropdown.empty().append('<option value="">Select Subcategory</option>');
                chemicalDropdown.empty().append('<option value="">Select Chemical</option>');
                if (catId) {
                    getSubcategoryData(catId, subcategoryDropdown);
                }
            });

            function getSubcategoryData(catId, subcategoryDropdown, callback) {
                $.ajax({
                    type: 'GET',
                    url: "<?php echo e(admin_url('chemical/stock/getsub')); ?>",
                    data: {
                        catId: catId
                    },
                    success: function(data) {
                        $.each(data, function(index, item) {
                            subcategoryDropdown.append($('<option>', {
                                value: item.id,
                                text: item.subcategory
                            }));
                        });
                        if (typeof callback === 'function') {
                            callback();
                        }
                    },
                    error: function(xhr, status, error) {
                        console.error("Error occurred: ", status, error);
                    }
                });
            }

            $(document).on('change', '.subcat', function() {
                var subcatId = $(this).val();
                var row = $(this).closest('.addmoreform');
                var chemicalDropdown = row.find('.chem');

                chemicalDropdown.empty().append('<option value="">Select Chemical</option>');

                if (subcatId) {
                    getChemicalData(subcatId, chemicalDropdown);
                }
            });

            function getChemicalData(subcatId, chemicalDropdown, callback) {
                $.ajax({
                    type: 'GET',
                    url: "<?php echo e(admin_url('chemical/stock/getchem')); ?>",
                    data: {
                        subcatId: subcatId
                    },
                    success: function(data) {
                        $.each(data, function(index, item) {
                            chemicalDropdown.append($('<option>', {
                                value: item.id,
                                text: item.chemical
                            }));
                        });
                        if (typeof callback === 'function') {
                            callback();
                        }
                    },
                    error: function(xhr, status, error) {
                        console.error("Error occurred: ", status, error);
                    }
                });
            }

            $(document).on('submit', '#safetppeadd', function(e) {
                e.preventDefault();
            });

            $('#safetppeadd').validate({
                rules: {
                    'category[1]': {
                        required: true,
                    },
                    'subcategory[1]': {
                        required: true,
                    },
                    'chemical[1]': {
                        required: true,
                    },
                    'quantity[1]': {
                        required: true,
                    },
                    'purchase_date[1]': {
                        required: true,
                    },
                    'expiry_date[1]': {
                        required: true,
                    },
                    cont_company: {
                        required: true
                    },
                    cont_unit: {
                        required: true,
                    },
                    cont_location: {
                        required: true
                    },
                    cont_dept: {
                        required: true

                    },
                    supplier: {
                        required: true

                    }

                },
                messages: {

                    'category[1]': {
                        required: "Category is required",

                    },
                    'subcategory[1]': {
                        required: "SubCategory is required",

                    },
                    'quantity[1]': {
                        required: "Quantity is required",

                    },
                    'chemical[1]': {
                        required: "Chemical is required",

                    },
                    'purchase_date[1]': {
                        required: "Purchase date is required",

                    },
                    'expiry_date[1]': {
                        required: "Expiry date is required",

                    },
                    cont_company: {
                        required: "Company is Required"
                    },
                    cont_unit: {
                        required: "Unit is required"
                    },
                    supplier: {
                        required: "Supplier is required"
                    },
                    cont_location: {
                        required: "Location is required"
                    },
                    cont_dept: {
                        required: "Departmnet is required"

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
                    if ($(form).valid()) {
                        form.submit();
                    }
                    return false;
                }
            });

            var rowCount = $('.addmoreform').length;

            $('.addMorcerti').click(function() {
                rowCount++;
                let inputGroup = `
             <div class="position-relative border p-3 mb-3 rounded addmoreform">
            <button type="button"
                class="btn btn-sm btn-danger position-absolute"
                style="top: 10px; right: 10px;">
                <i class="fa fa-trash "></i>
            </button>
            <div class="row">
                <div class="col-md-4">
                    <div class="form-group form-input">
                        <label class="form-label require">Category</label>
                        <select name="category[${rowCount}]"
                            class="form-control select2 cat_id"
                            style="width: 100%">
                            <option value="">Select Category</option>
                            <?php $__currentLoopData = $category; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $value): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($value->id); ?>">
                                    <?php echo e($value->category); ?></option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                        <span class="text-danger cont_company_error"
                            style="font-size: 12px;"></span>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-group form-input">
                        <label class="form-label require"> SubCategory</label>
                        <select name="subcategory[${rowCount}]"
                            class="form-control select2 subcat"
                            style="width: 100%">
                            <option value="">Select SubCategory</option>

                        </select>
                        <span class="text-danger cont_company_error"
                            style="font-size: 12px;"></span>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-group form-input">
                        <label class="form-label require ">Chemical</label>
                        <select name="chemical[${rowCount}]"
                            class="form-control select2 chem"
                            style="width: 100%">
                            <option value="">Select Chemical </option>

                        </select>
                        <span class="text-danger cont_company_error"
                            style="font-size: 12px;"></span>
                    </div>
                </div>
                <div class="col-md-4 mt-2">
                    <div class="form-group form-input">
                        <label class="form-label require">Quantity(Liters)</label>
                        <input type="number" name="quantity[${rowCount}]"
                            class="form-control"
                            placeholder=" Enter Quantity" min="1" step="1"
                        oninput="this.value = this.value.replace(/[^0-9]/g, '').replace(/^0+/, '');"
                        onkeydown="return event.key !== 'e' && event.key !== '-' && event.key !== '.'">
                    </div>
                </div>
                <div class="col-md-4 mt-2">
                    <div class="form-group form-input">
                        <label class="form-label require">Purchase Date
                        </label>
                        <input type="date" name ="purchase_date[${rowCount}]"
                             class="form-control purchase-date">
                    </div>
                </div>
                <div class="col-md-4 mt-2">
                    <div class="form-group form-input">
                        <label class="form-label require">Expiry Date</label>
                        <input type="date"
                            name="expiry_date[${rowCount}]" class="form-control expiry-date">
                    </div>
                </div>
            </div>
        </div>
            `;
                $('#stock-section').append(inputGroup);
                $('.select2').select2();
                $(`[name="category[${rowCount}]"]`).rules("add", {
                    required: true,
                    messages: {
                        required: "Category is required"
                    }
                });
                $(`[name="subcategory[${rowCount}]"]`).rules("add", {
                    required: true,
                    messages: {
                        required: "Subcategory is required"
                    }
                });
                $(`[name="chemical[${rowCount}]"]`).rules("add", {
                    required: true,
                    messages: {
                        required: "Chemical is required"
                    }
                });
                $(`[name="quantity[${rowCount}]"]`).rules("add", {
                    required: true,
                    messages: {
                        required: "Quantity is required"
                    }
                });
                $(`[name="purchase_date[${rowCount}]"]`).rules("add", {
                    required: true,
                    messages: {
                        required: "Purchase date is required"
                    }
                });
                $(`[name="expiry_date[${rowCount}]"]`).rules("add", {
                    required: true,
                    messages: {
                        required: "Expiry date is required"
                    }
                });
            });
            $(document).on('click', '.btn-danger', function() {
                $(this).closest('.addmoreform').remove();
            });
        });
        $(document).ready(function() {
            $(document).on('change', '.purchase-date', function() {
                var purchaseDate = $(this).val();
                var expiryInput = $(this).closest('.form-group').parent().next().find('.expiry-date');
                expiryInput.attr('min', purchaseDate);
            });
        });


        $(document).on('change', '#cont_company', function() {
            var companyId = $(this).val();
            if (companyId) {
                $.ajax({
                    url: "<?php echo e(admin_url('location/ajax-list')); ?>/" + companyId + "/0",
                    type: 'GET',
                    dataType: 'json',
                    success: function(data) {
                        $('#cont_location').empty().append('<option value="">Select Location</option>');
                        $.each(data, function(key, value) {
                            $('#cont_location').append('<option value="' + value.id + '">' +
                                value
                                .name + '</option>');
                        });
                        $('#cont_location').trigger('change.');
                    },
                    error: function(xhr) {
                        alert('Error fetching locations. Please try again.');
                    }
                });
            } else {
                $('#cont_location').empty().append('<option value="">Select Location</option>');
                $('#cont_location').trigger('change.');
            }
        });
        $(document).on('change', '#cont_location', function() {
            var locationId = $(this).val();
            if (locationId) {
                $.ajax({
                    url: "<?php echo e(admin_url('unit/ajax-list')); ?>/" + locationId + "/0",
                    type: 'GET',
                    dataType: 'json',
                    success: function(data) {
                        $('#cont_unit').empty().append('<option value="">Select Unit</option>');
                        $.each(data, function(key, value) {
                            $('#cont_unit').append('<option value="' + value.id + '">' + value
                                .name + '</option>');
                        });
                        $('#cont_unit').trigger('change.');
                    },
                    error: function(xhr) {
                        alert('Error fetching unit. Please try again.');
                    }
                });
            } else {
                $('#cont_unit').empty().append('<option value="">Select Unit</option>');
                $('#cont_unit').trigger('change.');
            }
        });
        $(document).on('change', '#cont_unit', function() {
            var departmentId = $(this).val();
            if (departmentId) {
                $.ajax({
                    url: "<?php echo e(admin_url('department/ajax-list')); ?>/" + departmentId + "/0",
                    type: 'GET',
                    dataType: 'json',
                    success: function(data) {
                        $('#cont_dept').empty().append(
                            '<option value="">Select Department</option>');
                        $.each(data, function(key, value) {
                            $('#cont_dept').append('<option value="' + value.id + '">' +
                                value
                                .name + '</option>');
                        });
                        $('#cont_dept').trigger('change.');
                    },
                    error: function(xhr) {
                        alert('Error fetching Department. Please try again.');
                    }
                });
            } else {
                $('#cont_dept').empty().append('<option value="">Select Department</option>');
                $('#cont_dept').trigger('change.');
            }
        });
    </script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('admin.layouts.layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp8.2\htdocs\NeoEHS_Laravel_Complete_Pack\resources\views\chemical\stock\add.blade.php ENDPATH**/ ?>