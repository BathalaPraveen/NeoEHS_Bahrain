<?php $__env->startSection('title', 'Chemical Return List'); ?>
<?php $__env->startSection('pageurl', admin_url('chemical/return/list')); ?>
<?php $__env->startSection('content'); ?>
    <style>
        @media (max-width: 768px) {
            .filter-button {
                display: block;
                width: 100%;
                font-size: 14px;
                margin-bottom: 10px;
                padding: 8px 0;
                text-align: center;
            }
        }

        .custom-btn {
            border-radius: 7px;
            background-color: #262b66;
            color: white;
        }

        .custom-btn:hover {
            background-color: #262b66;
            color: white;
        }

        .custom-btn:focus {
            background-color: #262b66;
            color: white;
        }

        .modal-header {
            background-color: #262b66;
            color: white;
            border-bottom: none;
        }

        .modal-header .modal-title {
            color: white;
            font-size: 20px;
        }

        .modal-header .btn-close {
            filter: invert(1);
        }

        .modal {
            z-index: 1060 !important;
            /* Bootstrap modals use 1050 by default */
        }

        .modal-backdrop {
            z-index: 1040 !important;
        }

        #disposeForm label {
            font-weight: bold;
        }

        label.error {
            color: red;
            font-size: 0.875rem;
            margin-top: 0.25rem;
            display: block;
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
                            <li class="breadcrumb-item" aria-current="page">Chemical Management</li>
                            <li class="breadcrumb-item active" aria-current="page">Return List</li>
                        </ol>
                    </nav>
                </div>
            </div>
            <!--end breadcrumb-->

            <input type="hidden" class="" name="dashboard_unit" id="dashboard_unit" value="<?php echo e($unit); ?>">
            <input type="hidden" class="" name="dashboard_loc" id="dashboard_loc" value="<?php echo e($location); ?>">
            <input type="hidden" class="" name="dashboard_dept" id="dashboard_dept" value="<?php echo e($department); ?>">
            <input type="hidden" class="" name="dashboard_month" id="dashboard_month"
                value="<?php echo e($month); ?>">
            <input type="hidden" class="" name="dashboard_comp" id="dashboard_comp" value="<?php echo e($company); ?>">
            <input type="hidden" class="" name="dashboard_start_date" id="dashboard_start_date" value="<?php echo e($start_date); ?>">
            <input type="hidden" class="" name="dashboard_end_date" id="dashboard_end_date" value="<?php echo e($end_date); ?>">


            <div class="row">
                <div class="col-12">
                    <div class="card mainCard">
                        <div class="card-body">
                            <div class="card-header">
                                <div class="d-lg-flex align-items-center gap-3">
                                    <div class="position-relative">
                                        <h5 class="card-title">Chemical Return List</h5>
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
                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(CheckUserPermission('add')): ?>
                                            <?php if (isset($component)) { $__componentOriginal2381953300fb070ce42418916ede54ba = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal2381953300fb070ce42418916ede54ba = $attributes; } ?>
<?php $component = App\View\Components\ButtonAdd::resolve(['dataId' => '','class' => 'add btn btn-primary','href' => ''.e(admin_url('chemical/return/add')).''] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('button-add'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\ButtonAdd::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['style' => 'margin-left: 2px;']); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>
Return Chemical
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
                                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                    </div>
                                </div>
                            </div>
                            <hr />

                            <div class="card">
                                <div id="search" class="collapse">
                                    <form action="" id="formsearch" class="filter_form">
                                        <div class="card-body">
                                            <div class="col-md-12">
                                                <div class="row">
                                                    <div class="col-md-3 mb-3 form-input">
                                                        <label for="cont_company"
                                                            class="form-label "><?php echo e(__('common.company_name')); ?></label>
                                                        <select name="cont_company" id="cont_company"
                                                            class=" form-control select2" style="width: 100%">
                                                            <option value=""><?php echo e(__('common.select_comp')); ?></option>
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
                                                            <option value=""><?php echo e(__('common.select_loc')); ?></option>
                                                        </select>
                                                    </div>
                                                    <div class="col-md-3 mb-3 form-input">
                                                        <label for="cont_unit"
                                                            class="form-label "><?php echo e(__('common.unit_name')); ?></label>
                                                        <select name="cont_unit" id="cont_unit"
                                                            class=" form-control select2" style="width: 100%">
                                                            <option value=""><?php echo e(__('common.select_unit')); ?></option>
                                                        </select>
                                                    </div>
                                                    <div class="col-md-3 mb-3 form-input">
                                                        <label for="cont_dept"
                                                            class="form-label "><?php echo e(__('common.dept_name')); ?></label>
                                                        <select name="cont_dept" id="cont_dept"
                                                            class=" form-control select2" style="width: 100%">
                                                            <option value=""><?php echo e(__('common.select_dept')); ?></option>
                                                        </select>
                                                    </div>
                                                    <div class="col-md-3 mb-3 form-input">
                                                        <div class="form-group form-input">
                                                            <label class="form-label">Category</label>
                                                            <select name="category" id="category"
                                                                class="form-control select2 cat_id"
                                                                style="width: 100%">
                                                                <option value="">Select Category</option>
                                                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                                                                    <option value="<?php echo e($category->id); ?>">
                                                                        <?php echo e($category->category); ?>

                                                                    </option>
                                                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                                            </select>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-3">
                                                        <div class="form-group form-input">
                                                            <label class="form-label"> SubCategory</label>
                                                            <select name="subcategory" id="subcategory"
                                                                class="form-control select2 subcat"
                                                                style="width: 100%">
                                                                <option value="">Select SubCategory</option>
                                                            </select>
                                                            <span class="text-danger cont_company_error"
                                                                style="font-size: 12px;"></span>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-3">
                                                        <div class="form-group form-input">
                                                            <label class="form-label"> Chemical </label>
                                                            <select name="chemical" id="chemical"
                                                                class="form-control select2 chem" style="width: 100%">
                                                                <option value="">Select Chemical </option>
                                                            </select>
                                                            <span class="text-danger cont_company_error"
                                                                style="font-size: 12px;"></span>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-3">
                                                        <div class="form-group form-input">
                                                            <label class="form-label">Employee Name</label>
                                                            <select name="employee" id="employee"
                                                                class="form-control select2" style="width: 100%">
                                                                <option value="">Select Employee Name</option>
                                                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $employeeList; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $value): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                                                                    <option value="<?php echo e($value->id); ?>">
                                                                        <?php echo e($value->emp_name); ?></option>
                                                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                                            </select>
                                                            <span class="text-danger cont_company_error"
                                                                style="font-size: 12px;"></span>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-3 ">
                                                        <div class="form-group form-input">
                                                            <label class="form-label">From Date
                                                            </label>
                                                            <input type="text" name="start_date" id="start_date"
                                                                class="form-control dates">
                                                        </div>
                                                    </div>
                                                    <div class="col-md-3">
                                                        <div class="form-group form-input">
                                                            <label class="form-label">To Date</label>
                                                            <input type="text" id='end_date' name="end_date"
                                                                class="form-control dates">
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
                                                    <th>Employee Name</th>
                                                    <th><?php echo e(__('common.company_name')); ?></th>
                                                    <th><?php echo e(__('common.loc_name')); ?></th>
                                                    <th><?php echo e(__('common.unit_name')); ?></th>
                                                    <th><?php echo e(__('common.dept_name')); ?></th>
                                                    <th>Category</th>
                                                    <th>Sub Category</th>
                                                    <th>Chemical Name</th>
                                                    <th><?php echo e(__('common.created_at')); ?></th>
                                                    <th><?php echo e(__('common.action')); ?></th>
                                                </tr>
                                            </thead>
                                            <tbody></tbody>
                                        </table>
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
            var firstTh = $('.datatable-list thead th:first');
            firstTh.removeClass('sorting_asc');
        });
        $('#start_date').datepicker({
            autoclose: true,
            format: 'dd-mm-yyyy',
            todayHighlight: true
        });

        $('#end_date').datepicker({
            autoclose: true,
            format: 'dd-mm-yyyy',
            todayHighlight: true
        });

        function getEmployee(departmentId) {
            var url = "<?php echo e(admin_url('chemical/return/getEmployee')); ?>";
            var data = {
                departmentId: departmentId,
                _token: '<?php echo e(csrf_token()); ?>'
            };
            $.ajax({
                type: 'GET',
                url: url,
                data: data,
                cache: false,
                success: function(response) {
                    var $employeeSelect = $('#employee');
                    $employeeSelect.empty().append('<option value="">Select Employee Name</option>');

                    $.each(response, function(index, employee) {
                        $employeeSelect.append(
                            $('<option>', {
                                value: employee.user_id,
                                text: employee.emp_name
                            })
                        );
                    });
                    var specificEmployee = '';
                    if (specificEmployee !== '') {
                        $employeeSelect.val(specificEmployee).prop('disabled', true);
                    }
                },
                error: function(xhr) {
                    console.log("Error fetching employee list", xhr);
                }
            });
        }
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
                            $('#cont_unit').append('<option value="' + value.id + '">' +
                                value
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
        $(document).on('change', '#cont_dept', function() {
            var departmentId = $(this).val();
            getEmployee(departmentId)
        });

        $(document).ready(function() {
            $(document).on('change', '.cat_id', function() {
                var catId = $(this).val();
                // alert(catId);
                var row = $(this).closest('.filter_form');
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
                var row = $(this).closest('.filter_form');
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
                        } else {
                            $('#department').val('');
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
                    url: "<?php echo e(admin_url('chemical/return/list')); ?>",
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
                        d.chemical = $('#chemical').val();
                        d.employee = $('#employee').val();
                        d.start_date = $('#start_date').val();
                        d.end_date = $('#end_date').val();
                        d.dashboard_comp = $('#dashboard_comp').val();
                        d.dashboard_unit = $('#dashboard_unit').val();
                        d.dashboard_loc = $('#dashboard_loc').val();
                        d.dashboard_dept = $('#dashboard_dept').val();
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
                        data: 'employee_name',
                        name: 'employee_name',
                    },
                    {
                        data: 'company_name',
                        name: 'company_name',
                    },
                    {
                        data: 'location_name',
                        name: 'location_name',
                    },
                    {
                        data: 'unit_name',
                        name: 'unit_name',
                    },
                    {
                        data: 'department_name',
                        name: 'department_name',
                    },
                    {
                        data: 'categories',
                        name: 'categories',
                    },
                    {
                        data: 'subcategories',
                        name: 'subcategories',
                    },
                    {
                        data: 'chemicals',
                        name: 'chemicals',
                    },
                    {
                        data: 'latest_created',
                        name: 'latest_created',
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
                                    var cont_company = $('#cont_company').val();
                                    var cont_unit = $('#cont_unit').val();
                                    var cont_dept = $('#cont_dept').val();
                                    var cont_location = $('#cont_location').val();
                                    var category = $('#category').val();
                                    var subcategory = $('#subcategory').val();
                                    var chemical = $('#chemical').val();
                                    var employee = $('#employee').val();
                                    var start_date = $('#start_date').val();
                                    var end_date = $('#end_date').val();
                                    var dashboard_comp = $('#dashboard_comp').val();
                                    var dashboard_unit = $('#dashboard_unit').val();
                                    var dashboard_loc = $('#dashboard_loc').val();
                                    var dashboard_dept = $('#dashboard_dept').val();
                                    var dashboard_month = $('#dashboard_month').val();
                                    var dashboard_start_date = $('#dashboard_start_date').val();
                                    var dashboard_end_date = $('#dashboard_end_date').val();

                                    $(".dt-button").removeClass('processing');
                                    $('body').click();
                                    window.location.href =
                                        "<?php echo e(admin_url('chemical/return/export/pdf')); ?>" +
                                        '?search=' + searchValue +
                                        '&cont_company=' + encodeURIComponent(
                                            cont_company) +
                                        '&cont_location=' + encodeURIComponent(
                                            cont_location) +
                                        '&cont_unit=' + encodeURIComponent(cont_unit) +
                                        '&cont_dept=' + encodeURIComponent(cont_dept) +
                                        '&category=' + encodeURIComponent(category) +
                                        '&subcategory=' + encodeURIComponent(subcategory) +
                                        '&chemical=' + encodeURIComponent(chemical) +
                                        '&employee=' + encodeURIComponent(employee) +
                                        '&start_date=' + encodeURIComponent(start_date) +
                                        '&dashboard_comp=' + encodeURIComponent(
                                        dashboard_comp) +
                                        '&dashboard_unit=' + encodeURIComponent(
                                        dashboard_unit) +
                                        '&dashboard_loc=' + encodeURIComponent(dashboard_loc) +
                                        '&dashboard_dept=' + encodeURIComponent(
                                        dashboard_dept) +
                                        '&dashboard_month=' + encodeURIComponent(
                                            dashboard_month) +
                                        '&dashboard_start_date=' + encodeURIComponent(
                                            dashboard_start_date) +
                                        '&dashboard_end_date=' + encodeURIComponent(
                                            dashboard_end_date) +
                                        '&end_date=' + encodeURIComponent(end_date);

                                }
                            },
                            {
                                extend: 'excel',
                                text: '<?php echo e(__('common.excel')); ?>',
                                action: function(e, dt, button, config) {
                                    var searchValue = $('#datatable-list_filter input')
                                        .val();
                                    var cont_company = $('#cont_company').val();
                                    var cont_unit = $('#cont_unit').val();
                                    var cont_dept = $('#cont_dept').val();
                                    var cont_location = $('#cont_location').val();
                                    var category = $('#category').val();
                                    var subcategory = $('#subcategory').val();
                                    var chemical = $('#chemical').val();
                                    var employee = $('#employee').val();
                                    var start_date = $('#start_date').val();
                                    var end_date = $('#end_date').val();
                                    var dashboard_comp = $('#dashboard_comp').val();
                                    var dashboard_unit = $('#dashboard_unit').val();
                                    var dashboard_loc = $('#dashboard_loc').val();
                                    var dashboard_dept = $('#dashboard_dept').val();
                                    var dashboard_month = $('#dashboard_month').val();
                                    var dashboard_start_date = $('#dashboard_start_date').val();
                                    var dashboard_end_date = $('#dashboard_end_date').val();
                                    $('body').click();
                                    window.location.href =
                                        "<?php echo e(admin_url('chemical/return/export/excel')); ?>" +
                                        '?search=' + searchValue +
                                        '&cont_company=' + encodeURIComponent(
                                            cont_company) +
                                        '&cont_location=' + encodeURIComponent(
                                            cont_location) +
                                        '&cont_unit=' + encodeURIComponent(cont_unit) +
                                        '&cont_dept=' + encodeURIComponent(cont_dept) +
                                        '&category=' + encodeURIComponent(category) +
                                        '&subcategory=' + encodeURIComponent(subcategory) +
                                        '&chemical=' + encodeURIComponent(chemical) +
                                        '&employee=' + encodeURIComponent(employee) +
                                        '&start_date=' + encodeURIComponent(start_date) +
                                        '&dashboard_comp=' + encodeURIComponent(
                                        dashboard_comp) +
                                        '&dashboard_unit=' + encodeURIComponent(
                                        dashboard_unit) +
                                        '&dashboard_loc=' + encodeURIComponent(dashboard_loc) +
                                        '&dashboard_dept=' + encodeURIComponent(
                                        dashboard_dept) +
                                        '&dashboard_month=' + encodeURIComponent(
                                         dashboard_month) +
                                        '&dashboard_start_date=' + encodeURIComponent(
                                        dashboard_start_date) +
                                        '&dashboard_end_date=' + encodeURIComponent(
                                        dashboard_end_date) +
                                        '&end_date=' + encodeURIComponent(end_date);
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
                $('#formsearch .dates').val('');
                $('#formsearch .dates').trigger('change');

                setTimeout(function() {
                    table.draw();
                }, 150);
            });
        });
    </script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('admin.layouts.layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp8.2\htdocs\NeoEHS_Laravel_Complete_Pack\resources\views\chemical\return\list.blade.php ENDPATH**/ ?>