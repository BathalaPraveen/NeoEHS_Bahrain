<?php $__env->startSection('title', 'Waste Management'); ?>
<?php $__env->startSection('pageurl', admin_url('waste_management/disposal')); ?>
<?php $__env->startSection('content'); ?>
    <style>
        .custom-add-btn {
            background-color: #4b65fb;
            color: #ffffff;
        }

        .custom-add-btn:hover {
            background-color: #9ea3ea !important;
            color: #ffffff;
        }

        label.error {
            color: red !important;
            font-size: 12px;
            margin-top: 4px;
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
                            <li class="breadcrumb-item" aria-current="page">Waste Management</li>
                            <li class="breadcrumb-item active" aria-current="page">Disposal</li>
                        </ol>
                    </nav>
                </div>
            </div>
            <!--end breadcrumb-->
            <div class="row">
                <div class="col-12">
                    <div class="card mainCard">
                            <div class="card-body">
                                <div class="card-header">
                                    <div class="d-lg-flex align-items-center gap-3">
                                        <div class="position-relative">
                                            <h5 class="card-title"> Waste Management </h5>
                                        </div>
                                        <div class="ms-auto">
                                            <?php if (isset($component)) { $__componentOriginal5a54bbd74bc33de364555fd11507ba2d = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal5a54bbd74bc33de364555fd11507ba2d = $attributes; } ?>
<?php $component = App\View\Components\ButtonFilter::resolve(['dataId' => '','class' => 'search','href' => ''] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('button-filter'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\ButtonFilter::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['style' => 'margin-right: 2px;']); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>
 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal5a54bbd74bc33de364555fd11507ba2d)): ?>
<?php $attributes = $__attributesOriginal5a54bbd74bc33de364555fd11507ba2d; ?>
<?php unset($__attributesOriginal5a54bbd74bc33de364555fd11507ba2d); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal5a54bbd74bc33de364555fd11507ba2d)): ?>
<?php $component = $__componentOriginal5a54bbd74bc33de364555fd11507ba2d; ?>
<?php unset($__componentOriginal5a54bbd74bc33de364555fd11507ba2d); ?>
<?php endif; ?>
                                            <?php if (isset($component)) { $__componentOriginal2381953300fb070ce42418916ede54ba = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal2381953300fb070ce42418916ede54ba = $attributes; } ?>
<?php $component = App\View\Components\ButtonAdd::resolve(['dataId' => '','class' => 'add btn btn-primary','href' => ''.e(admin_url('waste_management/add_disposal')).''] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('button-add'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\ButtonAdd::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['style' => 'margin-left: 2px;']); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>
Add
                                             <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal2381953300fb070ce42418916ede54ba)): ?>
<?php $attributes = $__attributesOriginal2381953300fb070ce42418916ede54ba; ?>
<?php unset($__attributesOriginal2381953300fb070ce42418916ede54ba); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal2381953300fb070ce42418916ede54ba)): ?>
<?php $component = $__componentOriginal2381953300fb070ce42418916ede54ba; ?>
<?php unset($__componentOriginal2381953300fb070ce42418916ede54ba); ?>
<?php endif; ?>
                                        </div>
                                    </div>
                                </div>
                                <hr />
                                <input type="hidden" class="" name="dashboard_comp" id="dashboard_comp"
                                    value="<?php echo e($company); ?>">
                                <input type="hidden" class="" name="dashboard_unit" id="dashboard_unit"
                                    value="<?php echo e($unit); ?>">
                                <input type="hidden" class="" name="dashboard_loc" id="dashboard_loc"
                                    value="<?php echo e($location); ?>">
                                <input type="hidden" class="" name="dashboard_department" id="dashboard_department"
                                    value="<?php echo e($department); ?>">
                                <input type="hidden" class="" name="dashboard_month" id="dashboard_month"
                                    value="<?php echo e($month); ?>">
                                <input type="hidden" class="" name="dashboard_start_date" id="dashboard_start_date"
                                        value="<?php echo e($start_date); ?>">
                                <input type="hidden" class="" name="dashboard_end_date" id="dashboard_end_date"
                                    value="<?php echo e($end_date); ?>">
                                <div class="card">
                                    <div id="search" class="collapse">
                                        <form action="" id="formsearch">
                                            <div class="card-body">
                                                <div class="col-md-12">
                                                    <div class="row">
                                                        <div class="col-md-3 mb-3 form-input">
                                                            <label for="cont_company"
                                                                class="form-label "><?php echo e(__('common.company_name')); ?></label>
                                                            <select name="cont_company" id="cont_company"
                                                                class=" form-control select2" style="width: 100%">
                                                                <option value=""><?php echo e(__('common.select_comp')); ?>

                                                                </option>
                                                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $companyList; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $company): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                                                                    <option value="<?php echo e(encryptId($company->id)); ?>">
                                                                        <?php echo e($company->company_name); ?></option>
                                                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                                            </select>
                                                        </div>
                                                        <div class="col-md-3 mb-3 form-input">
                                                            <label for="cont_location"
                                                                class="form-label "><?php echo e(__('common.loc_name')); ?></label>
                                                            <select name="cont_location" id="cont_location"
                                                                class=" form-control select2" style="width: 100%">
                                                                <option value=""><?php echo e(__('common.select_loc')); ?>

                                                                </option>
                                                            </select>
                                                        </div>
                                                        <div class="col-md-3 mb-3 form-input">
                                                            <label for="cont_unit"
                                                                class="form-label "><?php echo e(__('common.unit_name')); ?></label>
                                                            <select name="cont_unit" id="cont_unit"
                                                                class=" form-control select2" style="width: 100%">
                                                                <option value=""><?php echo e(__('common.select_unit')); ?>

                                                                </option>
                                                            </select>
                                                        </div>
                                                        <div class="col-md-3 mb-3 form-input">
                                                            <label for="cont_dept"
                                                                class="form-label "><?php echo e(__('common.dept_name')); ?></label>
                                                            <select name="cont_dept" id="cont_dept"
                                                                class=" form-control select2" style="width: 100%">
                                                                <option value=""><?php echo e(__('common.select_dept')); ?>

                                                                </option>
                                                            </select>
                                                        </div>
                                                        <div class="col-md-3 mb-3 form-input">
                                                            <div class="form-group form-input">
                                                                <label class="form-label">Category</label>
                                                                <select name="category" id="category"
                                                                    class="form-control select2" style="width: 100%">
                                                                    <option value="">Select Category</option>
                                                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                                                                        <option value="<?php echo e($category->was_main_cat_id); ?>">
                                                                            <?php echo e($category->was_main_cat_name); ?>

                                                                        </option>
                                                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                                                </select>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-3 mb-3 form-input">
                                                            <div class="form-group form-input">
                                                                <label class="form-label">Sub Category</label>
                                                                <select name="subcategory" id="subcategory"
                                                                    class="form-control select2" style="width: 100%">
                                                                    <option value="">Select subcategory</option>
                                                                </select>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-3 mb-3 form-input">
                                                            <div class="form-group form-input">
                                                                <label class="form-label ">Type</label>
                                                                <select name="waste_type" id="waste_type"
                                                                    class="form-control select2" style="width: 100%">
                                                                    <option value="">Select type</option>
                                                                </select>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-3 mt-3">
                                                            <?php if (isset($component)) { $__componentOriginal1b2f996b78493ff47c09ad9b5b813180 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal1b2f996b78493ff47c09ad9b5b813180 = $attributes; } ?>
<?php $component = App\View\Components\ButtonSearch::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('button-search'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\ButtonSearch::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>
 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal1b2f996b78493ff47c09ad9b5b813180)): ?>
<?php $attributes = $__attributesOriginal1b2f996b78493ff47c09ad9b5b813180; ?>
<?php unset($__attributesOriginal1b2f996b78493ff47c09ad9b5b813180); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal1b2f996b78493ff47c09ad9b5b813180)): ?>
<?php $component = $__componentOriginal1b2f996b78493ff47c09ad9b5b813180; ?>
<?php unset($__componentOriginal1b2f996b78493ff47c09ad9b5b813180); ?>
<?php endif; ?>
                                                            <?php if (isset($component)) { $__componentOriginalb720666b224a65d75384b6acce3e14b7 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalb720666b224a65d75384b6acce3e14b7 = $attributes; } ?>
<?php $component = App\View\Components\ButtonReset::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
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
                                                </div>
                                            </div>
                                        </form>
                                        <hr>
                                    </div>
                                    <div class="card-body">
                                        <div class="table-responsive">
                                            <table id="datatable-list"
                                                class="table primary-table-bordered table-bordered table-striped display responsive nowrap w-100 mt-2 datatable-list">
                                                <thead class="thead-primary">
                                                    <tr>
                                                        <th><?php echo e(__('common.sno')); ?></th>
                                                        <th>Disposal Entry Id</th>
                                                        <th>Category Name</th>
                                                        <th>Sub Category Name</th>
                                                        <th>Waste Type Name</th>
                                                        <th>Quantity</th>
                                                        <th>Disposed Date</th>
                                                        <th><?php echo e(__('common.action')); ?></th>
                                                    </tr>
                                                </thead>
                                                <tbody></tbody>
                                            </table>
                                        </div>
                                    </div>
                                    <div class="modal fade" id="dispose" tabindex="-1" aria-hidden="true">
                                        <div class="modal-dialog">
                                            <div class="modal-content">
                                                <div class="modal-header bg-primary">
                                                    <h5 class="modal-title">Dispose Waste</h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                        aria-label="Close"></button>
                                                </div>
                                                <div class="modal-body">
                                                    <!-- Your form content here -->
                                                    <form method="POST" id="disposeForm"
                                                        action="<?php echo e(admin_url('waste_management/dispose/submit')); ?>"
                                                        enctype="multipart/form-data">
                                                        <?php echo csrf_field(); ?>
                                                        <input type="hidden" name="waste[atar_report_id]"
                                                            id="atar_report_id" value=<?php echo e($user_id); ?>>
                                                        <input type="hidden" name="waste[disposal_id]" id="disposal_id"
                                                            value=<?php echo e($id); ?>>
                                                        <input type="hidden" readonly name="waste[atar_report_datetime]"
                                                            id='obs_reporter' class="form-control"
                                                            value="<?php echo e($currentDateTime); ?>">
                                                        <input type="hidden" name="waste[disposal_id]"
                                                            id="modal_disposal_id">
                                                        <!-- Location Name -->
                                                        <div class="row mb-3">
                                                            <label for="company_name"
                                                                class="col-sm-3 col-form-label">Company
                                                                Name:</label>
                                                            <div class="col-sm-9">
                                                                <input type="text" name="waste[company_name]"
                                                                    id="company_name" class="form-control"
                                                                    placeholder="Company Name" readonly>
                                                            </div>
                                                            <input type="hidden" name="waste[company_id]"
                                                                id="company_id">
                                                        </div>
                                                        <!-- Location -->
                                                        <div class="row mb-3">
                                                            <label for="location_name"
                                                                class="col-sm-3 col-form-label">Location
                                                                Name:</label>
                                                            <div class="col-sm-9">
                                                                <input type="text" name="waste[location_name]"
                                                                    id="location_name" class="form-control"
                                                                    placeholder="Location Name" readonly>
                                                            </div>
                                                            <input type="hidden" name="waste[location_id]"
                                                                id="location_id">
                                                        </div>
                                                        <!-- Unit -->
                                                        <div class="row mb-3">
                                                            <label for="unit_name" class="col-sm-3 col-form-label">Unit
                                                                Name:</label>
                                                            <div class="col-sm-9">
                                                                <input type="text" name="waste[unit_name]"
                                                                    id="unit_name" class="form-control"
                                                                    placeholder="Unit Name" readonly>
                                                            </div>
                                                            <input type="hidden" name="waste[unit_id]" id="unit_id">
                                                        </div>
                                                        <!-- Department -->
                                                        <div class="row mb-3">
                                                            <label for="department"
                                                                class="col-sm-3 col-form-label">Department:</label>
                                                            <div class="col-sm-9">
                                                                <input type="text" name="waste[department]"
                                                                    id="department" class="form-control"
                                                                    placeholder="Department" readonly>
                                                            </div>
                                                            <input type="hidden" name="waste[department_id]"
                                                                id="department_id">
                                                        </div>
                                                        
                                                        <div class="row mb-3">
                                                            <label for="category"
                                                                class="col-sm-3 col-form-label">Category:</label>
                                                            <div class="col-sm-9">
                                                                <input type="text" name="waste[category]"
                                                                    id="category_modal" class="form-control"
                                                                    placeholder="Category" readonly>
                                                            </div>
                                                            <input type="hidden" name="waste[category_id]"
                                                                id="category_id">
                                                        </div>
                                                        <!-- Subcategory -->
                                                        <div class="row mb-3">
                                                            <label for="subcategory"
                                                                class="col-sm-3 col-form-label">Subcategory:</label>
                                                            <div class="col-sm-9">
                                                                <input type="text" name="waste[subcategory]"
                                                                    id="subcategory_modal" class="form-control"
                                                                    placeholder="Subcategory" readonly>
                                                            </div>
                                                            <input type="hidden" name="waste[subcategory_id]"
                                                                id="subcategory_id">
                                                        </div>
                                                        <!-- Waste Type -->
                                                        <div class="row mb-3">
                                                            <label for="waste_type" class="col-sm-3 col-form-label">Waste
                                                                Type:</label>
                                                            <div class="col-sm-9">
                                                                <input type="text" name="waste[waste_type]"
                                                                    id="waste_type_modal" class="form-control"
                                                                    placeholder="Waste Type" readonly>
                                                            </div>
                                                            <input type="hidden" name="waste[waste_type_id]"
                                                                id="waste_type_id">
                                                        </div>
                                                        <div class="form-group row mb-3">
                                                            <label for="total_quatity"
                                                                class="col-sm-3 col-form-label">Total
                                                                Quantity:</label>
                                                            <div class="col-sm-3">
                                                                <input type="text" name="waste[total_quatity]"
                                                                    id="total_quatity" class="form-control"
                                                                    value="50" readonly>
                                                            </div>
                                                            <div class="col-sm-3">
                                                                <input type="text" name="waste[was_uom_name]"
                                                                    id="was_uom_name" class="form-control" value=""
                                                                    readonly>
                                                            </div>
                                                            <input type="hidden" name="waste[was_uom_id]"
                                                                id="was_uom_id">
                                                        </div>
                                                        <div class="form-group row mb-3">
                                                            <label for="quantity_to_dispose"
                                                                class="col-sm-3 col-form-label">Quantity To
                                                                Dispose :</label>
                                                            <div class="col-sm-3">
                                                                <input type="number" name="waste[quantity_to_dispose]"
                                                                    id="quantity_to_dispose" class="form-control"min="1"
                                                                    value="50">
                                                            </div>
                                                            <div class="col-sm-3">
                                                                <input type="text" name="waste[was_uom_name]"
                                                                    id="uom_name" class="form-control" value=""
                                                                    readonly>
                                                            </div>
                                                        </div>
                                                        <div class="row mb-3">
                                                            <label for="vendor_name"
                                                                class="col-sm-3 col-form-label">Vendor Name:</label>
                                                            <div class="col-sm-9">
                                                                <select name="waste[vendor_name]" id="waste[vendor_name]"
                                                                    class="form-control" style="width: 100%">
                                                                    <option value="">Select Vendor</option>
                                                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $vendor_name; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $vendor_name): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                                                                        <option
                                                                            value="<?php echo e($vendor_name->vendor_auto_id); ?>">
                                                                            <?php echo e($vendor_name->vendor_name); ?>

                                                                        </option>
                                                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                                                </select>
                                                            </div>
                                                        </div>
                                                        <input type="hidden" id ="update_id">
                                                        <div class="modal-footer justify-content-center">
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
        </div>

    <?php $__env->stopSection(); ?>
<?php $__env->startPush('script'); ?>
    <script type="text/javascript">
        $(document).ready(function() {
            $(document).on('click', '.dispose-btn', function(e) {
                var disposalId = $(this).data('id');
                // alert(disposalId);
                $('#dispose').modal('show');
                e.preventDefault();
                $.ajax({
                    url: "<?php echo e(admin_url('waste_management/get-disposal-details')); ?>/" + disposalId,
                    type: 'get',
                    data: {
                        id: disposalId
                    },
                    success: function(response) {
                        // alert(response);
                        if (response.status && response.data) {
                            let data = response.data;
                            $('#modal_disposal_id').val(disposalId);
                            // alert(data.category_name?.was_main_cat_name);
                            $('#category_modal').val(data.category_name?.was_main_cat_name ??
                                '-');
                            $('#category_id').val(data.category_name?.was_main_cat_id ?? '-');
                            $('#subcategory_modal').val(data.subcategory_name
                                ?.was_sub_cat_name ?? '-');
                            $('#subcategory_id').val(data.subcategory_name?.was_sub_cat_id ??
                                '-');
                            $('#waste_type_modal').val(data.type_name?.was_waste_type_name ??
                                '-');
                            $('#waste_type_id').val(data.type_name?.was_waste_type_id ?? '-');
                            $('#total_quatity').val(data.quantity ?? '-');
                            $('#was_uom_name').val(data.Uom_name?.was_uom_name ?? '-');
                            $('#was_uom_id').val(data.Uom_name?.was_uom_id ?? '-');
                            $('#company_name').val(data.companys[0]?.company_name ?? '-');
                            $('#company_id').val(data.companys[0]?.id ?? '-');
                            $('#location_name').val(data.location?.location_name ?? '-');
                            $('#location_id').val(data.location?.id ?? '-');
                            $('#unit_name').val(data.unit?.unit_name ?? '-');
                            $('#unit_id').val(data.unit?.id ?? '-');
                            $('#department').val(data.dept?.department_name ?? '-');
                            $('#department_id').val(data.dept?.id ?? '-');
                            $('#uom_name').val(data.Uom_name?.was_uom_name ?? '-');
                            $('#quantity_to_dispose').val(data.quantity_to_dispose ?? '');
                        } else {
                            console.error("Invalid response format:", response);
                        }
                    }
                });
            });
            var validator = $("#disposeForm").validate({
                rules: {
                    "waste[quantity_to_dispose]": {
                        required: true,
                        number: true,
                        min: 1,
                        max: function() {
                            return parseFloat($("#total_quatity").val()) || 0;
                        }
                    },
                    "waste[vendor_name]": {
                        required: true,
                    },
                },
                messages: {
                    "waste[quantity_to_dispose]": {
                        required: "Quantity to dispose is required",
                        number: "Please enter a valid number",
                        min: "Quantity must be at least 1",
                        max: "Quantity to dispose cannot be greater than total quantity"
                    },
                    "waste[vendor_name]": {
                        required: "Vendor Name is required"
                    },
                },
                errorPlacement: function(error, element) {
                    if (element.attr('checkSelect') == 'select2') {
                        error.insertAfter(element.next('.select2-container'));
                    } else {
                        error.insertAfter(element);
                    }
                },
                submitHandler: function(form) {
                    form.submit();
                },
            });
        });
        $(document).ready(function() {
            var firstTh = $('.datatable-list thead th:first');
            firstTh.removeClass('sorting_asc');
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
        $(document).on('change', '#category', function() {
            var category = $(this).val();
            // alert(category);
            var url = "<?php echo e(admin_url('waste_management/getsubcat')); ?>/" + category;
            // alert(url);
            if (category) {
                $.ajax({
                    url: url,
                    type: 'GET',
                    dataType: 'json',
                    success: function(data) {
                        $('#subcategory').empty().append('<option value="">Select</option>');
                        $.each(data, function(key, value) {
                            $('#subcategory').append('<option value="' + value.id + '">' +
                                value
                                .name + '</option>');
                        });
                        $('#subcategory').trigger('subcategory.');
                    },
                    error: function(xhr) {
                        alert('Error fetching subcategory. Please try again.');
                    }
                });
            } else {
                $('#subcategory').empty().append('<option value="">Select Category</option>');
                $('#subcategory').trigger('change.');
            }
        });
        $(document).on('change', '#subcategory', function() {
            var category = $('#category').val();
            var subcategory = $(this).val();
            var url = "<?php echo e(admin_url('waste_management/getwastetype')); ?>/" + category + '/' + subcategory;
            // alert(url);
            if (subcategory) {
                $.ajax({
                    url: url,
                    type: 'GET',
                    dataType: 'json',
                    success: function(data) {
                        $('#waste_type').empty().append('<option value="">Select</option>');
                        $.each(data, function(key, value) {
                            $('#waste_type').append('<option value="' + value.id + '">' +
                                value
                                .name + '</option>');
                        });
                        $('#waste_type').trigger('waste_type.');
                    },
                    error: function(xhr) {
                        alert('Error fetching waste_type. Please try again.');
                    }
                });
            } else {
                $('#waste_type').empty().append('<option value="">Select Category</option>');
                $('#waste_type').trigger('change.');
            }
        });

        function getDepartmentName(locationId) {
            if (locationId) {
                $.ajax({
                    url: "<?php echo e(admin_url('location/ajax-list')); ?>/" + locationId + "/0",
                    type: 'GET',
                    dataType: 'json',
                    success: function(data) {
                        // console.log(data);
                        if (data.length > 0) {
                            $('#department').val(data[0].name);
                            $('#department_id').val(data[0].id);
                        } else {
                            $('#department').val('');
                            $('#department_id').val('');
                        }
                    },
                    error: function(xhr) {
                        alert('Error fetching department name.');
                    }
                });
            } else {
                $('#department').val('');
            }
        }
        $(function() {
            /* Datatable */
            var table = $('.datatable-list').DataTable({
                autoWidth: false,
                responsive: true,
                processing: false,
                serverSide: true,
                searching: true,
                ordering: true,
                stateSave: true,
                dom: 'Bfrtip',
                layout: {
                    top2Start: 'buttons',
                    top2End: {
                        search: {
                            placeholder: ''
                        }
                    },
                    topStart: '',
                    topEnd: '',
                    bottomStart: '',
                    bottomEnd: '',
                    bottom2Start: 'info',
                    bottom2End: 'paging'
                },
                ajax: {
                    url: "<?php echo e(admin_url('waste_management/disposal')); ?>",
                    type: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]')
                            .attr('content')
                    },
                    data: function(d) {
                        d.cont_company = $('#cont_company').val();
                        d.cont_location = $('#cont_location').val();
                        d.cont_unit = $('#cont_unit').val();
                        d.cont_dept = $('#cont_dept').val();
                        d.category = $('#category').val();
                        d.subcategory = $('#subcategory').val();
                        d.waste_type = $('#waste_type').val();
                        d.start_date = $('#start_date').val();
                        d.end_date = $('#end_date').val();
                        d.atar_app_status = $('#atar_app_status').val();
                        d.dashboard_comp = $('#dashboard_comp').val();
                        d.dashboard_unit = $('#dashboard_unit').val();
                        d.dashboard_loc = $('#dashboard_loc').val();
                        d.dashboard_department = $('#dashboard_department').val();
                        d.dashboard_status = $('#dashboard_status').val();
                        d.dashboard_start_date = $('#dashboard_start_date').val();
                        d.dashboard_end_date = $('#dashboard_end_date').val();
                        d.dashboard_month = $('#dashboard_month').val();
                    }
                },
                columns: [{
                        data: 'DT_RowIndex',
                        orderable: false,
                        searchable: true,
                    },
                    {
                        data: 'disposal_id',
                        name: 'disposal_id',
                    },
                    {
                        data: 'cat_name',
                        name: 'cat_name',
                    },
                    {
                        data: 'subcat_name',
                        name: 'subcat_name',
                    },
                    {
                        data: 'waste_type_name',
                        name: 'waste_type_name',
                    }, {
                        data: 'disposal_quantity',
                        name: 'disposal_quantity',
                    },
                    {
                        data: 'disposed_date',
                        name: 'disposed_date',
                    },
                    {
                        data: 'action',
                        name: 'action',
                    },
                ],
                language: {
                    paginate: {
                        first: '<i title="<?php echo e(__('common.first')); ?>" class="fa fa-angle-double-left" aria-hidden="true"></i>',
                        last: '<i title="<?php echo e(__('common.last')); ?>" title="Next" class="fa fa-angle-double-right" aria-hidden="true"></i>',
                        next: '<i title="<?php echo e(__('common.next')); ?>" class="fa fa-angle-right" aria-hidden="true"></i>',
                        previous: '<i title="<?php echo e(__('common.previous')); ?>" class="fa fa-angle-left" aria-hidden="true"></i>',
                    },
                    "info": "<?php echo e(__('common.dt_info')); ?>",
                    "infoEmpty": "<?php echo e(__('common.dt_infoEmpty')); ?>",
                    "infoFiltered": "<?php echo e(__('common.dt_infoFiltered')); ?>",
                },
                aLengthMenu: [
                    [10, 25, 50, 100],
                    [10, 25, 50, 100]
                ],
                buttons: [{
                        extend: 'collection',
                        text: '<?php echo e(__('common.export')); ?>',
                        buttons: [{
                                extend: 'pdf',
                                text: '<?php echo e(__('common.pdf')); ?>',
                                action: function(e, dt, button, config) {
                                    var searchValue = $('#datatable-list_filter input').val();
                                    cont_company = $('#cont_company').val();
                                    cont_unit = $('#cont_unit').val();
                                    cont_dept = $('#cont_dept').val();
                                    cont_location = $('#cont_location').val();
                                    category = $('#category').val();
                                    subcategory = $('#subcategory').val();
                                    waste_type = $('#waste_type').val();
                                    cont_resp = $('#obs_assigner_id').val();
                                    start_date = $('#start_date').val();
                                    end_date = $('#end_date').val();
                                    main_status = $('#main_status').val();
                                    dashboard_comp = $('#dashboard_comp').val();
                                    dashboard_unit = $('#dashboard_unit').val();
                                    dashboard_loc = $('#dashboard_loc').val();
                                    dashboard_department = $('#dashboard_department').val();
                                    dashboard_start_date = $('#dashboard_start_date').val();
                                    dashboard_end_date = $('#dashboard_end_date').val();
                                    dashboard_month = $('#dashboard_month').val();
                                    $(".dt-button").removeClass('processing');
                                    $('body').click();
                                    window.location.href =
                                        "<?php echo e(admin_url('waste_management/export/pdf')); ?>" +
                                        '?search=' + searchValue +
                                        '&cont_company=' + cont_company +
                                        '&cont_location=' + cont_location +
                                        '&cont_unit=' + cont_unit +
                                        '&cont_dept=' + cont_dept +
                                        '&cont_resp=' + cont_resp +
                                        '&category=' + category +
                                        '&subcategory=' + subcategory +
                                        '&waste_type=' + waste_type+
                                        '&dashboard_comp=' + dashboard_comp +
                                        '&dashboard_unit=' + dashboard_unit +
                                        '&dashboard_loc=' + dashboard_loc +
                                        '&dashboard_start_date=' + dashboard_start_date +
                                        '&dashboard_end_date=' + dashboard_end_date +
                                        '&dashboard_month=' + dashboard_month +
                                        '&dashboard_department=' + dashboard_department;
                                }
                            },
                            {
                                extend: 'excel',
                                text: '<?php echo e(__('common.excel')); ?>',
                                action: function(e, dt, button, config) {
                                    var searchValue = $('#datatable-list_filter input').val();
                                    cont_company = $('#cont_company').val();
                                    cont_unit = $('#cont_unit').val();
                                    cont_dept = $('#cont_dept').val();
                                    cont_location = $('#cont_location').val();
                                    category = $('#category').val();
                                    subcategory = $('#subcategory').val();
                                    waste_type = $('#waste_type').val();
                                    start_date = $('#start_date').val();
                                    end_date = $('#end_date').val();
                                    dashboard_comp = $('#dashboard_comp').val();
                                    dashboard_unit = $('#dashboard_unit').val();
                                    dashboard_loc = $('#dashboard_loc').val();
                                    dashboard_department = $('#dashboard_department').val();
                                    dashboard_start_date = $('#dashboard_start_date').val();
                                    dashboard_end_date = $('#dashboard_end_date').val();
                                    dashboard_month = $('#dashboard_month').val();
                                    $('body').click();
                                    window.location.href =
                                        "<?php echo e(admin_url('waste_management/export/excel')); ?>" +
                                        '?search=' + searchValue +
                                        '&cont_company=' + cont_company +
                                        '&cont_location=' + cont_location +
                                        '&cont_unit=' + cont_unit +
                                        '&cont_dept=' + cont_dept +
                                        '&cont_resp=' + cont_resp +
                                        '&category=' + category +
                                        '&subcategory=' + subcategory +
                                        '&waste_type=' + waste_type +
                                        '&dashboard_comp=' + dashboard_comp +
                                        '&dashboard_unit=' + dashboard_unit +
                                        '&dashboard_loc=' + dashboard_loc +
                                        '&dashboard_start_date=' + dashboard_start_date +
                                        '&dashboard_end_date=' + dashboard_end_date +
                                        '&dashboard_month=' + dashboard_month +
                                        '&dashboard_department=' + dashboard_department;
                                }
                            },
                        ]
                    },
                    {
                        "extend": 'pageLength',
                        "text": '<?php echo e(__('common.show')); ?> 10 <?php echo e(__('common.records')); ?>'
                    }
                ],
            });
            table.on('length.dt', function(e, settings, len) {
                var text = '<?php echo e(__('common.show')); ?> ' + len + ' <?php echo e(__('common.records')); ?>';
                $('.buttons-page-length').find('span').text(text);
            });
            $(document).on('click', '#searchform', function() {
                table.draw();
            });
            $(document).on('click', '#resetform', function() {
                $('#formsearch .select2').val('');
                $('#formsearch .select2').trigger('change');
                setTimeout(function() {
                    table.draw();
                }, 150);
            });
            /* Delete Record */
            $(document).on('click', '.recordDelete', function() {
                var id = $(this).data('id');
                var login_id = $(this).data('login_id');
                Swal.fire({
                    title: "Are you sure",
                    text: "You want to delete",
                    icon: "warning",
                    showCancelButton: true,
                    confirmButtonClass: "btn-success",
                    cancelButtonClass: "btn-danger",
                    confirmButtonText: "Yes",
                    cancelButtonText: "No",
                    closeOnConfirm: false,
                    closeOnCancel: true,
                }).then((result) => {
                    if (result.isConfirmed) {
                        Swal.fire({
                            title: "Success",
                            text: "Legal Compliance has been deleted successfully",
                            icon: "success",
                            confirmButtonClass: "btn-primary",
                            confirmButtonText: "OK",
                            closeOnConfirm: false,
                        }).then(() => {
                            $.ajax({
                                url: "<?php echo e(admin_url('legal_compliance/delete')); ?>",
                                type: 'post',
                                headers: {
                                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]')
                                        .attr('content')
                                },
                                data: {
                                    id: id,
                                    login_id: login_id
                                },
                                success: function(response) {
                                    const Toast = Swal.mixin({
                                        toast: true,
                                        position: 'top-right',
                                        showConfirmButton: false,
                                        timer: 3000,
                                        timerProgressBar: true,
                                        didOpen: (toast) => {
                                            toast.addEventListener(
                                                'mouseenter',
                                                Swal.stopTimer)
                                            toast.addEventListener(
                                                'mouseleave',
                                                Swal.resumeTimer
                                            )
                                        }
                                    });
                                    Toast.fire({
                                        icon: 'success',
                                        title: response.msg
                                    });
                                    table.draw();
                                },
                            });
                        });
                    } else if (result.isDismissed) {
                        location.reload();
                    }
                });
            });
        });
    </script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('admin.layouts.layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp8.2\htdocs\NeoEHS_Laravel_Complete_Pack\resources\views\waste_management\waste_management\list.blade.php ENDPATH**/ ?>