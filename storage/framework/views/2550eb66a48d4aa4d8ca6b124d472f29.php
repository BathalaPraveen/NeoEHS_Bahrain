<?php $__env->startSection('title', ' Saftey Equipment Edit'); ?>
<?php $__env->startSection('pageurl', admin_url('safety/ppe/stock')); ?>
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
                            <li class="breadcrumb-item" aria-current="page">Safety Equipment Stock List</li>
                            <li class="breadcrumb-item" aria-current="page">Edit Safety Equipment</li>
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
                                            <h5 class="card-title">Edit Safety Equipment</h5>
                                        </div>
                                        <div class="ms-auto">
                                            <?php if (isset($component)) { $__componentOriginalac7f69088198ba705a69e62a8d0c30a0 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalac7f69088198ba705a69e62a8d0c30a0 = $attributes; } ?>
<?php $component = App\View\Components\ButtonBack::resolve(['href' => ''.e(admin_url('safety/ppe/stock')).''] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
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
                                <form method="POST" id="safetppeadd" action="<?php echo e(admin_url('safety/ppe/stock/update')); ?>"
                                    enctype="multipart/form-data">
                                    <?php echo csrf_field(); ?>
                                    <div class="row g-3 border rounded m-2 p-2 pb-4">
                                        <div class="container-bg p-9">
                                            <h5>Basic Details</h5>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="form-group form-input">
                                                <label class="form-label">Stock ID</label>
                                                <input type="text" readonly name="stock_id" id='stock_id'
                                                    class="form-control" value="<?php echo e($stockData->unique_id); ?>" disabled>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="form-group form-input">
                                                <label class="form-label">Stock Reported By</label>
                                                <input type="text" name="DES_NAME" id='DES_NAME' class="form-control"
                                                    value="<?php echo e($username); ?>"disabled>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="form-group form-input">
                                                <label class="form-label">Stock Reported Date</label>
                                                <input type="text" readonly name="reported_date" id='reported_date'
                                                    class="form-control"
                                                    value="<?php echo e(DisplayDatetimeformat($currentDateTime)); ?>"disabled>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row g-3 border rounded m-2 p-2 pb-4">
                                        <div class="container-bg p-9">
                                            <h5>Operating Management Details</h5>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="form-group form-input">
                                                <label class="form-label require"><?php echo e(__('common.company_name')); ?></label>
                                                <select name="cont_company" id="cont_company"
                                                    class=" form-control single-select" style="width: 100%" disabled>
                                                    <option value=""><?php echo e(__('common.select_comp')); ?>

                                                    </option>
                                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $companyList; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $value): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                                                        <option value="<?php echo e(encryptId($value->id)); ?>"
                                                            <?php echo e($selectedcompany == $value->id ? 'selected' : ''); ?>>
                                                            <?php echo e($value->company_name); ?>

                                                        </option>
                                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                                </select>
                                                <span class="text-danger cont_company_error"
                                                    style="font-size: 12px;"></span>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="form-group form-input">
                                                <label class="form-label require"><?php echo e(__('common.loc_name')); ?></label>
                                                <select name="cont_location" id="cont_location"
                                                    class=" form-control single-select" style="width: 100%" disabled>
                                                    <option value=""><?php echo e(__('common.select_loc')); ?>

                                                    </option>
                                                </select>
                                                <span class="text-danger cont_location_error"
                                                    style="font-size: 12px;"></span>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="form-group form-input">
                                                <label class="form-label require"><?php echo e(__('common.unit_name')); ?></label>
                                                <select name="cont_unit" id="cont_unit" class=" form-control single-select"
                                                    style="width: 100%" disabled>
                                                    <option value=""><?php echo e(__('common.select_unit')); ?>

                                                    </option>
                                                </select>
                                                <span class="text-danger cont_unit_error" style="font-size: 12px;"></span>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="form-group form-input">
                                                <label class="form-label require"><?php echo e(__('common.dept_name')); ?></label>
                                                <select name="cont_dept" id="cont_dept" class=" form-control single-select"
                                                    style="width: 100%" disabled>
                                                    <option value=""><?php echo e(__('common.select_dept')); ?>

                                                    </option>
                                                </select>
                                                <span class="text-danger cont_dept_error" style="font-size: 12px;"></span>
                                            </div>
                                        </div>
                                        <input type="hidden" name=stock_id value="<?php echo e($stockautoid); ?>">
                                        <input type="hidden" name=supplier_id value="<?php echo e($selectedSupplier); ?>">

                                    </div>
                                    <div class="row g-3 border rounded m-2 p-2 pb-4">
                                        <div class="container-bg p-9">
                                            <h5>Safety Equipment Stock</h5>
                                        </div>
                                        <div class="d-flex justify-content-center">
                                            <div class="col-md-4">
                                                <div class="form-group form-input">
                                                    <label class="form-label require">Supplier Name</label>
                                                    <select name="supplier" id="supplier"
                                                        class="form-control single-select" style="width: 100%" disabled>
                                                        <option value="">Select Supplier Name</option>
                                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $supplier; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $value): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                                                            <option value="<?php echo e($value->id); ?>"
                                                                <?php echo e($value->id == $selectedSupplier ? 'selected' : ''); ?>>
                                                                <?php echo e($value->company_name); ?></option>
                                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                                    </select>
                                                    <span class="text-danger cont_company_error"
                                                        style="font-size: 12px;"></span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row g-3 border rounded m-2 p-2 pb-4" id="stock-section">
                                        <div class="container-bg p-9 d-flex justify-content-between align-items-center p-2 mb-2"
                                            id="card-header-box">
                                            <h5>Equipment Item List</h5>
                                            <span class="btn btn-xs btn-success float-end addMorcerti" id="">
                                                <i class="fa fa-plus-square"></i> Add More
                                            </span>
                                        </div>
                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $equipDetails; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                                            <div class="position-relative border p-3 mb-3 rounded addmoreform stock-box"
                                                data-id="<?php echo e($item->id); ?>">
                                                <button type="button"
                                                    class="btn btn-sm btn-danger position-absolute delete-stock"
                                                    style="top: 10px; right: 10px;">
                                                    <i class="fa fa-trash"></i>
                                                </button>

                                                <div class="row ">
                                                    <div class="col-md-4">
                                                        <div class="form-group form-input">
                                                            <label class="form-label require">Category</label>
                                                            <select name="category[<?php echo e($index + 1); ?>]"
                                                                class="form-control single-select cat_id"
                                                                style="width: 100%">
                                                                <option value="">Select Category</option>
                                                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $category; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                                                                    <option value="<?php echo e($cat->id); ?>"
                                                                        <?php echo e($cat->id == $item->fk_cat_id ? 'selected' : ''); ?>>
                                                                        <?php echo e($cat->category); ?>

                                                                    </option>
                                                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                                            </select>
                                                            <span class="text-danger cont_company_error"
                                                                style="font-size: 12px;"></span>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-4">
                                                        <div class="form-group form-input">
                                                            <label class="form-label require">SubCategory</label>
                                                            <select name="subcategory[<?php echo e($index + 1); ?>]"
                                                                class="form-control single-select subcat"
                                                                style="width: 100%"
                                                                data-selected="<?php echo e($item->fk_subcat_id); ?>">
                                                                <option value="">Select SubCategory
                                                                </option>
                                                            </select>
                                                        </div>
                                                    </div>

                                                    <div class="col-md-4">
                                                        <div class="form-group form-input">
                                                            <label class="form-label require">Equipment</label>
                                                            <select name="equipment[<?php echo e($index + 1); ?>]"
                                                                class="form-control single-select equip"
                                                                style="width: 100%"
                                                                data-selected="<?php echo e($item->fk_equipment_id); ?>">
                                                                <option value="">Select Equipment
                                                                </option>
                                                            </select>
                                                        </div>
                                                    </div>

                                                    <div class="col-md-4 mt-2">
                                                        <div class="form-group form-input">
                                                            <label class="form-label require">Quantity</label>
                                                            <input type="number" name="quantity[<?php echo e($index + 1); ?>]"
                                                                class="form-control" placeholder="Enter Quantity"
                                                                min="1" step="1"
                                                                oninput="this.value = this.value.replace(/[^0-9]/g, '').replace(/^0+/, '');"
                                                                onkeydown="return event.key !== 'e' && event.key !== '-' && event.key !== '.'"
                                                                value="<?php echo e($item->total_quantity); ?>">
                                                        </div>
                                                    </div>
                                                    <div class="col-md-4 mt-2">
                                                        <div class="form-group form-input">
                                                            <label class="form-label require">Purchase
                                                                Date</label>
                                                            <input type="date"
                                                                name="purchase_date[<?php echo e($index + 1); ?>]"
                                                                class="form-control purchase-date"
                                                                value="<?php echo e($item->purchase_date); ?>">
                                                        </div>
                                                    </div>
                                                    <div class="col-md-4 mt-2">
                                                        <div class="form-group form-input">
                                                            <label class="form-label require">Expiry
                                                                Date</label>
                                                            <input type="date" name="expiry_date[<?php echo e($index + 1); ?>]"
                                                                class="form-control expiry-date"
                                                                value="<?php echo e($item->expiry_date); ?>">
                                                        </div>
                                                    </div>

                                                    <!-- Hidden field for equipment detail ID -->
                                                    <input type="hidden" name="eq_detail_id[<?php echo e($index + 1); ?>]"
                                                        value="<?php echo e($item->id); ?>">
                                                </div>
                                            </div>
                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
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
            $('.single-select').select2();
            $('.addmoreform').each(function() {
                var row = $(this);
                var catId = row.find('.cat_id').val();
                var subcatId = row.find('.subcat').data('selected');
                var equipId = row.find('.equip').data('selected');

                if (catId) {
                    getSubcategoryData(catId, row.find('.subcat'), function() {
                        if (subcatId) {
                            row.find('.subcat').val(subcatId).trigger('change');
                            getEquipmentData(subcatId, row.find('.equip'), function() {
                                if (equipId) {
                                    row.find('.equip').val(equipId).trigger('change');
                                }
                            });
                        }
                    });
                }
            });

            $(document).on('change', '.cat_id', function() {
                var catId = $(this).val();
                var row = $(this).closest('.addmoreform');
                var subcategoryDropdown = row.find('.subcat');
                var equipmentDropdown = row.find('.equip');

                subcategoryDropdown.empty().append('<option value="">Select Subcategory</option>');
                equipmentDropdown.empty().append('<option value="">Select Equipment</option>');

                if (catId) {
                    getSubcategoryData(catId, subcategoryDropdown);
                }
            });

            function getSubcategoryData(catId, subcategoryDropdown, callback) {
                $.ajax({
                    type: 'GET',
                    url: "<?php echo e(admin_url('safety/ppe/stock/getsub')); ?>",
                    data: {
                        catId: catId
                    },
                    success: function(data) {
                        subcategoryDropdown.empty().append(
                            '<option value="">Select Subcategory</option>');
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
                var equipmentDropdown = row.find('.equip');

                equipmentDropdown.empty().append('<option value="">Select Equipment</option>');

                if (subcatId) {
                    getEquipmentData(subcatId, equipmentDropdown);
                }
            });

            function getEquipmentData(subcatId, equipmentDropdown, callback) {
                $.ajax({
                    type: 'GET',
                    url: "<?php echo e(admin_url('safety/ppe/stock/getequip')); ?>",
                    data: {
                        subcatId: subcatId
                    },
                    success: function(data) {
                        equipmentDropdown.empty().append('<option value="">Select Equipment</option>');
                        $.each(data, function(index, item) {
                            equipmentDropdown.append($('<option>', {
                                value: item.id,
                                text: item.equipment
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
                    'equipment[1]': {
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
                    'equipment[1]': {
                        required: "Equipment is required",

                    },
                    'purchase_date[1]': {
                        required: "Purchase is required",

                    },
                    'expiry_date[1]': {
                        required: "Expiry is required",

                    },
                    cont_company: {
                        required: "Company is required"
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
             <div class="position-relative border p-3 mb-3 rounded addmoreform stock-box" data-id="">
            <button type="button"
                class="btn btn-sm btn-danger position-absolute delete-stock"
                style="top: 10px; right: 10px;">
                <i class="fa fa-trash "></i>
            </button>
            <div class="row ">
                <div class="col-md-4">
                    <div class="form-group form-input">
                        <label class="form-label require">Category</label>
                        <select name="category[${rowCount}]"
                            class="form-control single-select cat_id"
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
                 <input type="hidden"
                name="eq_detail_id[${rowCount}]" >

                <div class="col-md-4">
                    <div class="form-group form-input">
                        <label class="form-label require"> SubCategory</label>
                        <select name="subcategory[${rowCount}]"
                            class="form-control single-select subcat"
                            style="width: 100%">
                            <option value="">Select SubCategory</option>

                        </select>
                        <span class="text-danger cont_company_error"
                            style="font-size: 12px;"></span>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="form-group form-input">
                        <label class="form-label require "> Equipment </label>
                        <select name="equipment[${rowCount}]"
                            class="form-control single-select equip"
                            style="width: 100%">
                            <option value="">Select Equipment </option>

                        </select>
                        <span class="text-danger cont_company_error"
                            style="font-size: 12px;"></span>
                    </div>
                </div>
                <div class="col-md-4 mt-2">
                    <div class="form-group form-input">
                        <label class="form-label require">Quantity</label>
                        <input type="number" name="quantity[${rowCount}]" class="form-control" placeholder=" Enter Quantity" min="1"
                            step="1" oninput="this.value = this.value.replace(/[^0-9]/g, '').replace(/^0+/, '');"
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
                $('.single-select').select2();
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
                $(`[name="equipment[${rowCount}]"]`).rules("add", {
                    required: true,
                    messages: {
                        required: "Equipment is required"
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


            $(document).on('click', '.delete-stock', function() {
                let equipBoxes = $('.stock-box:visible');

                if (equipBoxes.length > 1) {
                    let box = $(this).closest('.stock-box');
                    let equipId = box.data('id');

                    // Show confirmation before deleting (same as subcategory)
                    Swal.fire({
                        title: 'Are you sure?',
                        text: "Do you really want to delete this equipment?",
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonColor: '#3085d6',
                        cancelButtonColor: '#d33',
                        confirmButtonText: 'Yes, delete it!'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            if (equipId) {
                                $.ajax({
                                    url: "<?php echo e(admin_url('safety/stock/delete')); ?>",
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
                                            renumberInputs();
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


            // Add this new function
            function renumberInputs() {
                $('.equip-box').each(function(index) {
                    let newNumber = index + 1; // Start numbering from 1

                    // Update text input name
                    $(this).find('.equipment-field').attr('name', 'equipment[' + newNumber + ']');

                    // Update hidden input name
                    $(this).find('input[type="hidden"]').attr('name', 'equip_id[' + newNumber + ']');
                });
            }
        });
        $(document).ready(function() {
            $(document).on('change', '.purchase-date', function() {
                var purchaseDate = $(this).val();
                var expiryInput = $(this).closest('.form-group').parent().next().find('.expiry-date');
                expiryInput.attr('min', purchaseDate);
            });
        });

        $(document).ready(function() {
            $(document).on('click', '.delete-equipment', function() {
                if ($('.equip_box').length <= 1) {
                    Swal.fire({
                        icon: 'warning',
                        title: 'At least one equipment is required',
                        confirmButtonText: 'OK'
                    });
                } else {
                    $(this).closest('.equip_box').remove();
                }
            });




            $(document).ready(function() {
                $(document).on('change', '#cont_company', function() {
                    var companyId = $(this).val();
                    getLocation(companyId)

                });
                var companyId = "<?php echo e(encryptId($selectedcompany)); ?>";
                if (companyId != "") {
                    getLocation(companyId)
                }
                $(document).on('change', '#cont_location', function() {
                    var unitId = $(this).val();
                    getunit(unitId)
                });
                var unitId = "<?php echo e(encryptId($selectedlocation)); ?>";
                if (unitId != "") {
                    getunit(unitId)
                }
                $(document).on('change', '#cont_unit', function() {
                    var departmentId = $(this).val();
                    getdepartment(departmentId)
                });
                var departmentId = "<?php echo e(encryptId($selectedplant)); ?>";
                if (departmentId != "") {
                    getdepartment(departmentId)
                }

                function getLocation(companyId) {
                    if (companyId) {
                        $.ajax({
                            url: "<?php echo e(admin_url('location/ajax-list')); ?>/" + companyId + "/0",
                            type: 'GET',
                            dataType: 'json',
                            success: function(data) {
                                var locId = '<?php echo e(encryptId($selectedlocation)); ?>';
                                $('#cont_location').empty().append(
                                    '<option value="">Select Location</option>');
                                $.each(data, function(key, value) {
                                    var selected = (value.id == locId) ? 'selected' :
                                        '';
                                    $('#cont_location').append(
                                        '<option value="' + value.id + '" ' +
                                        selected + '>' +
                                        value.name +
                                        '</option>'
                                    );
                                });
                                $('#cont_location').trigger('change');
                            },
                            error: function(xhr) {
                                alert('Error fetching locations. Please try again.');
                            }
                        });
                    } else {
                        $('#cont_location').empty().append('<option value="">Select Location</option>');
                        $('#cont_location').trigger('change');
                    }
                }

                function getLocation(companyId) {
                    if (companyId) {
                        $.ajax({
                            url: "<?php echo e(admin_url('location/ajax-list')); ?>/" + companyId + "/0",
                            type: 'GET',
                            dataType: 'json',
                            success: function(data) {
                                var locId = '<?php echo e(encryptId($selectedlocation)); ?>';
                                $('#cont_location').empty().append(
                                    '<option value="">Select Location</option>');
                                $.each(data, function(key, value) {
                                    var selected = (value.id == locId) ? 'selected' :
                                        '';
                                    $('#cont_location').append(
                                        '<option value="' + value.id + '" ' +
                                        selected + '>' +
                                        value.name +
                                        '</option>'
                                    );
                                });
                                $('#cont_location').trigger('change');
                            },
                            error: function(xhr) {
                                alert('Error fetching locations. Please try again.');
                            }
                        });
                    } else {
                        $('#cont_location').empty().append('<option value="">Select Location</option>');
                        $('#cont_location').trigger('change');
                    }
                }

                function getunit(unitId) {
                    if (unitId) {
                        $.ajax({
                            url: "<?php echo e(admin_url('unit/ajax-list')); ?>/" + unitId + "/0",
                            type: 'GET',
                            dataType: 'json',
                            success: function(data) {
                                var depId = '<?php echo e(encryptId($selectedplant)); ?>';
                                $('#cont_unit').empty().append(
                                    '<option value="">Select Unit</option>');
                                $.each(data, function(key, value) {
                                    var selected = (value.id == depId) ? 'selected' :
                                        '';

                                    $('#cont_unit').append(
                                        '<option value="' + value.id + '" ' +
                                        selected + '>' +
                                        value.name + '</option>'
                                    );
                                });
                                $('#cont_unit').trigger('change');
                            },
                            error: function(xhr) {
                                alert('Error fetching Unit. Please try again.');
                            }
                        });
                    } else {
                        $('#cont_unit').empty().append('<option value="">Select Unit</option>');
                        $('#cont_unit').trigger('change');
                    }
                }

                function getdepartment(departmentId) {
                    if (departmentId) {
                        $.ajax({
                            url: "<?php echo e(admin_url('department/ajax-list')); ?>/" + departmentId + "/0",
                            type: 'GET',
                            dataType: 'json',
                            success: function(data) {
                                var depId = '<?php echo e(encryptId($selecteddepartment)); ?>';
                                $('#cont_dept').empty().append(
                                    '<option value="">Select Department</option>');
                                $.each(data, function(key, value) {
                                    var selected = (value.id == depId) ? 'selected' :
                                        '';

                                    $('#cont_dept').append(
                                        '<option value="' + value.id + '" ' +
                                        selected + '>' +
                                        value.name + '</option>'
                                    );
                                });
                                $('#cont_dept').trigger('change');
                            },
                            error: function(xhr) {
                                alert('Error fetching Department. Please try again.');
                            }
                        });
                    } else {
                        $('#cont_dept').empty().append('<option value="">Select Department</option>');
                        $('#cont_dept').trigger('change');
                    }
                }

            });
        });
    </script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('admin.layouts.layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp8.2\htdocs\NeoEHS_Laravel_Complete_Pack\resources\views\safety\stock\edit.blade.php ENDPATH**/ ?>