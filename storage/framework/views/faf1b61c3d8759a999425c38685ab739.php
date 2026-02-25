<?php $__env->startSection('title', 'Waste Management REport'); ?>
<?php $__env->startSection('pageurl', admin_url('waste_management/reportlist')); ?>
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
                            <li class="breadcrumb-item active" aria-current="page">Waste Management Report</li>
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
                                        <h5 class="card-title">Waste Management </h5>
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
                                                    <th>Vendor Name</th>
                                                    <th>Disposed Date</th>
                                                    <th>Created Date</th>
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
    </div>
<?php $__env->stopSection(); ?>
<?php $__env->startPush('script'); ?>
    <script type="text/javascript">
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
                    url: "<?php echo e(admin_url('waste_management/report')); ?>",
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
                        d.cont_cat = $('#category').val();
                        d.cont_subcat = $('#subcategory').val();
                        d.cont_type = $('#waste_type').val();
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
                        data: 'disposal_report_id',
                        name: 'disposal_report_id',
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
                        data: 'disposal_report_quantity',
                        name: 'disposal_report_quantity',
                    },
                    {
                        data: 'vendor_name',
                        name: 'vendor_name',
                    },
                    {
                        data: 'disposal_report_disposed_date',
                        name: 'disposal_report_disposed_date',
                    },
                    {
                        data: 'created_at',
                        name: 'created_at',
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
                                    cont_location = $('#cont_location').val();
                                    cont_unit = $('#cont_unit').val();
                                    cont_dept = $('#cont_dept').val();
                                    cont_cat = $('#category').val();
                                    cont_subcat = $('#subcategory').val();
                                    cont_type = $('#waste_type').val();
                                    start_date = $('#start_date').val();
                                    end_date = $('#end_date').val();
                                    atar_app_status = $('#atar_app_status').val();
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
                                        "<?php echo e(admin_url('waste_management/report/export/pdf')); ?>" +
                                        '?search=' + searchValue +
                                        '&cont_company=' + cont_company +
                                        '&cont_location=' + cont_location +
                                        '&cont_unit=' + cont_unit +
                                        '&cont_dept=' + cont_dept +
                                        '&cont_cat=' + cont_cat +
                                        '&cont_subcat=' + cont_subcat +
                                        '&cont_type=' + cont_type +
                                        '&start_date=' + start_date +
                                        '&end_date=' + end_date +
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
                                    cont_location = $('#cont_location').val();
                                    cont_unit = $('#cont_unit').val();
                                    cont_dept = $('#cont_dept').val();
                                    cont_cat = $('#category').val();
                                    cont_subcat = $('#subcategory').val();
                                    cont_type = $('#waste_type').val();
                                    start_date = $('#start_date').val();
                                    end_date = $('#end_date').val();
                                    atar_app_status = $('#atar_app_status').val();
                                    dashboard_comp = $('#dashboard_comp').val();
                                    dashboard_unit = $('#dashboard_unit').val();
                                    dashboard_loc = $('#dashboard_loc').val();
                                    dashboard_department = $('#dashboard_department').val();
                                    dashboard_start_date = $('#dashboard_start_date').val();
                                    dashboard_end_date = $('#dashboard_end_date').val();
                                    dashboard_month = $('#dashboard_month').val();
                                    $('body').click();
                                    window.location.href =
                                        "<?php echo e(admin_url('waste_management/report/export/excel')); ?>" +
                                        '?search=' + searchValue +
                                        '&cont_company=' + cont_company +
                                        '&cont_location=' + cont_location +
                                        '&cont_unit=' + cont_unit +
                                        '&cont_dept=' + cont_dept +
                                        '&cont_cat=' + cont_cat +
                                        '&cont_subcat=' + cont_subcat +
                                        '&cont_type=' + cont_type +
                                        '&start_date=' + start_date +
                                        '&end_date=' + end_date+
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

        });
    </script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('admin.layouts.layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp8.2\htdocs\NeoEHS_Laravel_Complete_Pack\resources\views\waste_management\waste_management\reportlist.blade.php ENDPATH**/ ?>