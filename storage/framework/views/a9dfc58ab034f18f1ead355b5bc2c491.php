<?php $__env->startSection('title', 'Dashboard'); ?>
<?php $__env->startSection('pageurl', admin_url('chemical/dashboard')); ?>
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

        .card-dashbaord {
            box-shadow: 0 2px 6px 0 #6c757d, 0 2px 6px 0 #6c757d !important;

        }

        .countclass {
            font-size: 30px;
            /* color: black; */
        }

        .dashboard_metric_name {
            font-weight: bold;
            /* color: #fff; */
            text-transform: uppercase;
        }

        .maindash-widgets-icons {
            width: 60px;
            height: 60px;
            display: flex;
            align-items: center;
            justify-content: center;
            background-color: #ededed;
            font-size: 26px;
            border-radius: 10px;
            font-size: 40px;
        }

        .maindash-widgets-icons {
            background-image: linear-gradient(to bottom right, red, yellow);
            color: white;
        }
    </style>
    <div class="main-content app-content">
        <div class="container-fluid">
            <div class="card page-breadcrumb d-none d-sm-flex p-2 mb-3">
                <div class="">
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb mb-0 p-0">
                            <li class="breadcrumb-item">
                                <a href="<?php echo e(admin_url('home')); ?>"><i class="bx bx-home-alt"></i></a>
                            </li>
                            <li class="breadcrumb-item " aria-current="page">Chemical</li>
                            <li class="breadcrumb-item active" aria-current="page">Chemical Dashboard</li>
                        </ol>
                    </nav>
                </div>
            </div>
            <div class="card mainCard border-top border-0 border-4 border-primary">
                <div class="card-header">
                    <div class="card-header d-flex justify-content-between align-items-center p-0 border-0">
                        <h5 class="card-title mb-0">Chemical Dashboard</h5>
                        <?php if (isset($component)) { $__componentOriginal5a54bbd74bc33de364555fd11507ba2d = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal5a54bbd74bc33de364555fd11507ba2d = $attributes; } ?>
<?php $component = App\View\Components\ButtonFilter::resolve(['dataId' => '','class' => 'search me-1','href' => ''] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('button-filter'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\ButtonFilter::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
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
                <div id="search" class="collapse">
                    <form action="" id="formsearch">
                        <div class="card-body">
                            <div class="col-md-12">
                                <div class="row location-group-data">
                                    <div class="col-md-3 mb-3 form-input">
                                        <label for="company_id" class="form-label ">Company Name</label>
                                        <select name="company_id" id="company_id" class=" form-control select2"
                                            style="width: 100%">
                                            <option value="">Select Company Name</option>
                                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $companyList; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $company): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                                                <option value="<?php echo e(encryptId($company->id)); ?>">
                                                    <?php echo e($company->company_name); ?>

                                                </option>
                                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                        </select>
                                    </div>
                                    <div class="col-md-3 mb-3 form-input">
                                        <label for="location_id" class="form-label ">Location Name </label>
                                        <select name="location_id" id="location_id" class=" form-control select2"
                                            style="width: 100%">
                                            <option value="">Select Location Name</option>
                                        </select>
                                    </div>
                                    <div class="col-md-3 mb-3 form-input">
                                        <label for="unit_id" class="form-label ">Unit Name </label>
                                        <select name="unit_id" id="unit_id" class=" form-control select2"
                                            style="width: 100%">
                                            <option value="">Select Unit Name</option>
                                        </select>
                                    </div>
                                    <div class="col-md-3 mb-3 form-input">
                                        <label for="department_id" class="form-label ">Department Name </label>
                                        <select name="department_id" id="department_id" class=" form-control select2"
                                            style="width: 100%">
                                            <option value="">Select Department Name</option>
                                        </select>
                                    </div>
                                    <div class="col-md-3 mb-3 form-input">
                                        <div class="form-group form-input">
                                            <label class="form-label"><?php echo e(__('common.start_date')); ?></label>
                                            <input type="text" name="start_date" id="start_date"
                                                class="form-control start_date dates">
                                        </div>
                                    </div>
                                    <div class="col-md-3 mb-3 form-input">
                                        <div class="form-group form-input">
                                            <label class="form-label"><?php echo e(__('common.end_date')); ?></label>
                                            <input type="text" name="end_date" id="end_date"
                                                class="form-control end_date dates">
                                        </div>
                                    </div>

                                    <div class="col-md-3 mb-3 d-flex align-items-end gap-2">
                                        <button type="submit" class="btn search-btn" id="searchBtn">
                                            Search
                                        </button>
                                        <?php if (isset($component)) { $__componentOriginalb720666b224a65d75384b6acce3e14b7 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalb720666b224a65d75384b6acce3e14b7 = $attributes; } ?>
<?php $component = App\View\Components\ButtonReset::resolve(['class' => 'ms-1'] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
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
                <div class="col-md-12 p-2">
                    <div class="card radius-10 p-2">
                        <div class="card-body">
                            <div class="row">
                                <div class="col col-md-4 stock_total" style="cursor: pointer;">
                                    <div class="card card-dashbaord " style="border-radius: 10px;">
                                        <div class="card-body">
                                            <div class="d-flex align-items-center">
                                                <div class="flex-grow-1">
                                                    <div class="media-body m-0" style="flex: 1; text-align: left;">
                                                        <p class="dashboard_metric_name mb-0" style="font-weight: bold;">
                                                            <?php echo e(isset($masterLink[0]['name']) ? $masterLink[0]['name'] : ''); ?>

                                                        </p>
                                                        <h4 class="font-weight: bold countclass my-0 mb-0 text-black" id="stock_total">
                                                            <?php echo e(isset($masterLink[0]['count']) ? $masterLink[0]['count'] : 0); ?>

                                                        </h4>
                                                    </div>
                                                </div>
                                                <div class="maindash-widgets-icons text-white"
                                                    style="background-color:#FFEDBF;"><i
                                                        class="dashboardmetriciconfas fas fa-boxes mr-1"></i>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col col-md-4 issue_total" style="cursor: pointer;">
                                    <div class="card card-dashbaord " style="border-radius: 10px;">
                                        <div class="card-body">
                                            <div class="d-flex align-items-center">
                                                <div class="flex-grow-1">
                                                    <div class="media-body m-0" style="flex: 1; text-align: left;">
                                                        <p class="dashboard_metric_name mb-0" style="font-weight: bold;">
                                                            <?php echo e(isset($masterLink[1]['name']) ? $masterLink[1]['name'] : ''); ?>

                                                        </p>
                                                        <h4 class="font-weight: bold countclass my-0 mb-0 text-black" id="issue_total">
                                                            <?php echo e(isset($masterLink[1]['count']) ? $masterLink[1]['count'] : 0); ?>

                                                        </h4>
                                                    </div>
                                                </div>
                                                <div class="maindash-widgets-icons text-white"
                                                    style="background-color:#FFEDBF;"><i
                                                        class="dashboardmetriciconfas fas fa-arrow-up-right-from-square mr-1"></i>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col col-md-4 return_total" style="cursor: pointer;">
                                    <div class="card card-dashbaord " style="border-radius: 10px;">
                                        <div class="card-body">
                                            <div class="d-flex align-items-center">
                                                <div class="flex-grow-1">
                                                    <div class="media-body m-0" style="flex: 1; text-align: left;">
                                                        <p class="dashboard_metric_name mb-0" style="font-weight: bold;">
                                                            <?php echo e(isset($masterLink[2]['name']) ? $masterLink[2]['name'] : ''); ?>

                                                        </p>
                                                        <h4 class="font-weight: bold countclass my-0 mb-0 text-black" id="return_total">
                                                            <?php echo e(isset($masterLink[2]['count']) ? $masterLink[2]['count'] : 0); ?>

                                                        </h4>
                                                    </div>
                                                </div>
                                                <div class="maindash-widgets-icons text-white"
                                                    style="background-color:#FFEDBF;"><i
                                                        class="dashboardmetriciconfas fas fa-undo mr-1"></i>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col col-md-4 unusable_total" style="cursor: pointer;">
                                    <div class="card card-dashbaord " style="border-radius: 10px;">
                                        <div class="card-body">
                                            <div class="d-flex align-items-center">
                                                <div class="flex-grow-1">
                                                    <div class="media-body m-0" style="flex: 1; text-align: left;">
                                                        <p class="dashboard_metric_name mb-0" style="font-weight: bold;">
                                                            <?php echo e(isset($masterLink[3]['name']) ? $masterLink[3]['name'] : ''); ?>

                                                        </p>
                                                        <h4 class="font-weight: bold countclass my-0 mb-0 text-black" id="unusable_total">
                                                            <?php echo e(isset($masterLink[3]['count']) ? $masterLink[3]['count'] : 0); ?>

                                                        </h4>
                                                    </div>
                                                </div>
                                                <div class="maindash-widgets-icons text-white"
                                                    style="background-color:#FFEDBF;"><i
                                                        class="dashboardmetriciconfas fas fa-ban mr-1"></i>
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
            <div class="row align-items-stretch">
                <div class="col-md-6 mb-3">
                    <div class="card radius-10 card-8-gradient">
                        <div class="card-header">
                            <h5 class="card-title">Chemical Stock Report - Based on Category</h5>
                        </div>
                        <div class="card-body" id="category_status"></div>
                    </div>
                </div>
                <div class="col-md-6 mb-3">
                    <div class="card radius-10 card-8-gradient">
                        <div class="card-header">
                            <h5 class="card-title">Chemical Stock Report - Based on Sub Category</h5>
                        </div>
                        <div class="card-body" id="subcategory_status"></div>
                    </div>
                </div>
            </div>
            <div class="row align-items-stretch">
                <div class="col-md-12 mb-3">
                    <div class="card radius-10 card-8-gradient">
                        <div class="card-header">
                            <h5 class="card-title">Chemical Stock Report - Based on Month</h5>
                        </div>
                        <div class="card-body" id="stock_month"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
<?php $__env->stopSection(); ?>
<?php $__env->startPush('script'); ?>
    <script type="text/javascript">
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
        $(document).ready(function() {
            StockDisplayDashboardCount();
            IssueDisplayDashboardCount();
            ReturnDisplayDashboardCount();
            UnusableDisplayDashboardCount();
            CategoryStatusCount();
            SubcategoryStatusCount();
            DisplayStockMonthCount();

        });

        function StockDisplayDashboardCount(company_id = "", location_id = "", unit_id = "", department_id = "",
            start_date = "", end_date = "") {

            var url = "<?php echo e(admin_url('chemical/dashboard/StockDisplayCardDashboard')); ?>";

            // Reset UI
            $.ajax({
                type: 'get',
                url: url,
                data: {
                    company_id: company_id,
                    location_id: location_id,
                    unit_id: unit_id,
                    department_id: department_id,
                    start_date: start_date,
                    end_date: end_date,
                },
                cache: false,
                success: function(response) {

                    if (response.StockStatus) {

                        let ps = response.StockStatus;

                        let stock_total = parseInt(ps.stock_total) || 0;

                        $('#stock_total').html(stock_total);
                    }
                },

                error: function(xhr, status, error) {
                    console.error("Error fetching data: ", error);
                }
            });
        }
        function IssueDisplayDashboardCount(company_id = "", location_id = "", unit_id = "", department_id = "",
            start_date = "", end_date = "") {

            var url = "<?php echo e(admin_url('chemical/dashboard/IssueDisplayCardDashboard')); ?>";

            // Reset UI
            $.ajax({
                type: 'get',
                url: url,
                data: {
                    company_id: company_id,
                    location_id: location_id,
                    unit_id: unit_id,
                    department_id: department_id,
                    start_date: start_date,
                    end_date: end_date,
                },
                cache: false,
                success: function(response) {
                    if (response.IssueStatus) {

                        let ps = response.IssueStatus;

                        let issue_total = parseInt(ps.issue_total) || 0;

                        $('#issue_total').html(issue_total);
                    }
                },

                error: function(xhr, status, error) {
                    console.error("Error fetching data: ", error);
                }
            });
        }
        function ReturnDisplayDashboardCount(company_id = "", location_id = "", unit_id = "", department_id = "",
            start_date = "", end_date = "") {

            var url = "<?php echo e(admin_url('chemical/dashboard/ReturnDisplayDashboardCount')); ?>";

            // Reset UI
            $.ajax({
                type: 'get',
                url: url,
                data: {
                    company_id: company_id,
                    location_id: location_id,
                    unit_id: unit_id,
                    department_id: department_id,
                    start_date: start_date,
                    end_date: end_date,
                },
                cache: false,
                success: function(response) {

                    if (response.ReturnStatus) {

                        let ps = response.ReturnStatus;

                        let return_total = parseInt(ps.return_total) || 0;

                        $('#return_total').html(return_total);
                    }
                },

                error: function(xhr, status, error) {
                    console.error("Error fetching data: ", error);
                }
            });
        }
        function UnusableDisplayDashboardCount(company_id = "", location_id = "", unit_id = "", department_id = "",
            start_date = "", end_date = "") {

            var url = "<?php echo e(admin_url('chemical/dashboard/UnusableDisplayDashboardCount')); ?>";

            // Reset UI
            $.ajax({
                type: 'get',
                url: url,
                data: {
                    company_id: company_id,
                    location_id: location_id,
                    unit_id: unit_id,
                    department_id: department_id,
                    start_date: start_date,
                    end_date: end_date,
                },
                cache: false,
                success: function(response) {

                    if (response.UnusableStatus) {

                        let ps = response.UnusableStatus;

                        let unusable_total = parseInt(ps.unusable_total) || 0;

                        $('#unusable_total').html(unusable_total);
                    }
                },

                error: function(xhr, status, error) {
                    console.error("Error fetching data: ", error);
                }
            });
        }

        var Categorystatuschart = null;
        function CategoryStatusCount(company_id = "", location_id = "", unit_id = "", department_id = "", start_date = "", end_date = "") {
            var url = "<?php echo e(admin_url('chemical/dashboard/CategoryStatusCount')); ?>";
            $('#category_status').html("");

            if (Categorystatuschart) {
                Categorystatuschart.destroy();
                Categorystatuschart = null;
            }

            $.ajax({
                type: 'GET',
                url: url,
                data: {
                    company_id: company_id,
                    location_id: location_id,
                    unit_id: unit_id,
                    department_id: department_id,
                    start_date: start_date,
                    end_date: end_date,
                },
                success: function(response) {

                    let data = response.status_data || [];

                    if (!Array.isArray(data) || data.length === 0) {
                        $('#category_status').html(
                            "<div class='d-flex justify-content-center align-items-center h-100 text-danger fw-bold'>No Data Found</div>"
                        );
                        return;
                    }

                    let labels = data.map(item => item.category);
                    let values = data.map(item => Number(item.total));
                    let total = values.reduce((a, b) => a + b, 0);
                    let categoryIds = data.map(item => item.category_id);

                    if (total === 0) {
                        $('#category_status').html(
                            "<div class='d-flex justify-content-center align-items-center h-100 text-danger fw-bold'>No Data Found</div>"
                        );
                        return;
                    }

                    let container = document.querySelector("#category_status");

                    if (!container) {
                        console.error("Chart container not found");
                        return;
                    }

                    // 🎨 Auto generate colors (better for dynamic categories)
                    let dynamicColors = [
                        '#3498db',
                        '#2ecc71',
                        '#f39c12',
                        '#e74c3c',
                        '#9b59b6',
                        '#1abc9c',
                        '#34495e',
                        '#d35400',
                        '#16a085'
                    ];

                    Categorystatuschart = new ApexCharts(container, {
                        chart: {
                            type: 'pie',
                            height: 340,
                            toolbar: {
                                show: true
                            },
                            events: {
                                dataPointSelection: function(event, chartContext, config) {

                                    let selectedCategory =
                                        chartContext.w.globals.labels[config.dataPointIndex];
                                    let selectedCategoryId = categoryIds[config.dataPointIndex];

                                    let params = new URLSearchParams({
                                        category: selectedCategoryId,  //category
                                        company_id: company_id,
                                        location_id: location_id,
                                        unit_id: unit_id,
                                        department_id: department_id,
                                        start_date: start_date,
                                        end_date: end_date,
                                    });

                                    window.location.href =
                                        "<?php echo e(admin_url('chemical/chem_list')); ?>?" +
                                        params.toString();
                                }
                            }
                        },
                        labels: labels,
                        series: values,
                        legend: {
                            position: 'bottom'
                        },
                        colors: dynamicColors.slice(0, labels.length) // match count
                    });

                    Categorystatuschart.render();
                },

                error: function(xhr) {
                    console.error("Error fetching status chart:", xhr.responseText);
                    $('#category_status').html(
                        "<div class='d-flex justify-content-center align-items-center h-100 text-danger'>Failed to load data</div>"
                    );
                }
            });
        }

        var Subcategorystatuschart = null;
        function SubcategoryStatusCount(company_id = "", location_id = "", unit_id = "", department_id = "", start_date = "", end_date = "") {
            var url = "<?php echo e(admin_url('chemical/dashboard/SubcategoryStatusCount')); ?>";
            $('#subcategory_status').html("");

            if (Subcategorystatuschart) {
                Subcategorystatuschart.destroy();
                Subcategorystatuschart = null;
            }

            $.ajax({
                type: 'GET',
                url: url,
                data: {
                    company_id: company_id,
                    location_id: location_id,
                    unit_id: unit_id,
                    department_id: department_id,
                    start_date: start_date,
                    end_date: end_date,
                },
                success: function(response) {

                    let data = response.status_data || [];

                    if (!Array.isArray(data) || data.length === 0) {
                        $('#subcategory_status').html(
                            "<div class='d-flex justify-content-center align-items-center h-100 text-danger fw-bold'>No Data Found</div>"
                        );
                        return;
                    }

                    let labels = data.map(item => item.subcategory);
                    let values = data.map(item => Number(item.total));
                    let total = values.reduce((a, b) => a + b, 0);
                    let subcategoryIds = data.map(item => item.subcategory_id);

                    if (total === 0) {
                        $('#subcategory_status').html(
                            "<div class='d-flex justify-content-center align-items-center h-100 text-danger fw-bold'>No Data Found</div>"
                        );
                        return;
                    }

                    let container = document.querySelector("#subcategory_status");

                    if (!container) {
                        console.error("Chart container not found");
                        return;
                    }

                    // 🎨 Auto generate colors (better for dynamic categories)
                    let dynamicColors = [
                        '#3498db',
                        '#2ecc71',
                        '#f39c12',
                        '#e74c3c',
                        '#9b59b6',
                        '#1abc9c',
                        '#34495e',
                        '#d35400',
                        '#16a085'
                    ];

                    Subcategorystatuschart = new ApexCharts(container, {
                        chart: {
                            type: 'donut',
                            height: 340,
                            toolbar: {
                                show: true
                            },
                            events: {
                                dataPointSelection: function(event, chartContext, config) {

                                    let selectedSubcategory =
                                        chartContext.w.globals.labels[config.dataPointIndex];
                                    let selectedSubCategoryId = subcategoryIds[config.dataPointIndex];

                                    let params = new URLSearchParams({
                                        Subcategory_id: selectedSubCategoryId,  //category
                                        company_id: company_id,
                                        location_id: location_id,
                                        unit_id: unit_id,
                                        department_id: department_id,
                                        start_date: start_date,
                                        end_date: end_date,
                                    });

                                    window.location.href =
                                        "<?php echo e(admin_url('chemical/chem_list')); ?>?" +
                                        params.toString();
                                }
                            }
                        },
                        labels: labels,
                        series: values,
                        legend: {
                            position: 'bottom'
                        },
                        colors: dynamicColors.slice(0, labels.length) // match count
                    });

                    Subcategorystatuschart.render();
                },

                error: function(xhr) {
                    console.error("Error fetching status chart:", xhr.responseText);
                    $('#subcategory_status').html(
                        "<div class='d-flex justify-content-center align-items-center h-100 text-danger'>Failed to load data</div>"
                    );
                }
            });
        }

        var stockMonthchart = null;
        function DisplayStockMonthCount(company_id = "", location_id = "", unit_id = "", department_id = "", start_date = "", end_date ="") {
            var url = "<?php echo e(admin_url('chemical/dashboard/StockMonthCount')); ?>";
            $('#stock_month').html('');
            if (stockMonthchart) {
                stockMonthchart.destroy();
                stockMonthchart = null;
            }
            $.ajax({
                type: 'GET',
                url: url,
                data: {
                    company_id: company_id,
                    location_id: location_id,
                    unit_id: unit_id,
                    department_id: department_id,
                    start_date: start_date,
                    end_date: end_date,
                },
                dataType: 'json',
                success: function(formattedData) {
                    let maxValue = Math.max(...formattedData.series[0].data);
                    if (
                        !formattedData ||
                        !formattedData.series ||
                        formattedData.series[0].data.every(v => v === 0)
                    ) {
                        $('#stock_month').html(`
                            <div class="d-flex justify-content-center align-items-center h-100 text-danger fw-bold">
                                No Data Found
                            </div>
                        `);
                        return;
                    }
                    stockMonthchart = new ApexCharts(
                        document.querySelector("#stock_month"), {
                            chart: {
                                type: 'bar',
                                height: 320,
                                toolbar: {
                                    show: true,
                                    tools: {
                                        download: true
                                    },
                                    export: {
                                        csv: {
                                            filename: "Chemical_Stock",
                                            headerCategory: "Month",
                                            headerValue: "Chemical Stock"
                                        },
                                        svg: {
                                            filename: "Chemical_Stock"
                                        },
                                        png: {
                                            filename: "Chemical_Stock"
                                        }
                                    }
                                },
                                events: {
                                    dataPointSelection: function(event, chartContext, config) {
                                        let index = config.dataPointIndex;
                                        if (index < 0) return;
                                        let months = formattedData.months || [];
                                        let count = formattedData.series[0].data[index];
                                        if (!months[index] || count === 0) return;
                                        let params = new URLSearchParams({
                                            month: months[index],
                                            company_id: company_id,
                                            location_id: location_id,
                                            unit_id: unit_id,
                                            department_id: department_id,
                                            start_date: start_date,
                                            end_date: end_date,
                                        });
                                        window.location.href =
                                            "<?php echo e(admin_url('chemical/stock')); ?>?" +
                                            params.toString();
                                    }
                                }
                            },
                            series: formattedData.series,
                            xaxis: {
                                categories: formattedData.categories,
                                labels: {
                                    rotate: -45,
                                    hideOverlappingLabels: false
                                }
                            },
                            yaxis: {
                                min: 0,
                                tickAmount: maxValue <= 5 ? maxValue : 6,
                                forceNiceScale: true,
                                labels: {
                                    formatter: function (val) {
                                        return Number.isInteger(val) ? val : '';
                                    }
                                }
                            },
                            plotOptions: {
                                bar: {
                                    borderRadius: 4,
                                    horizontal: false
                                }
                            },
                            legend: {
                                position: 'bottom'
                            },
                            colors: ['#536bf5'],
                            dataLabels: {
                                enabled: false
                            },
                            tooltip: {
                                y: {
                                    formatter: val => val + "Chemical Stock"
                                }
                            }
                        }
                    );

                    stockMonthchart.render();
                },
                error: function(xhr) {
                    console.error("AJAX error:", xhr.responseText);
                    $('#stock_month').html(
                        "<div class='text-danger fw-bold text-center'>Failed to load data</div>"
                    );
                }
            });
        }



        $(document).on('change', '#company_id', function() {
            var companyId = $(this).val();
            if (companyId) {
                $.ajax({
                    url: "<?php echo e(admin_url('location/ajax-list')); ?>/" + companyId + "/0",
                    type: 'GET',
                    dataType: 'json',
                    success: function(data) {
                        $('#location_id').empty().append('<option value="">Select Location</option>');
                        $.each(data, function(key, value) {
                            $('#location_id').append('<option value="' + value.id + '">' + value
                                .name + '</option>');
                        });
                        $('#location_id').trigger('change.');
                    },
                    error: function(xhr) {
                        alert('Error fetching locations. Please try again.');
                    }
                });
            } else {
                $('#location_id').empty().append('<option value="">Select Location</option>');
                $('#location_id').trigger('change.');
            }
        });
        $(document).on('change', '#location_id', function() {
            var locationId = $(this).val();
            if (locationId) {
                $.ajax({
                    url: "<?php echo e(admin_url('unit/ajax-list')); ?>/" + locationId + "/0",
                    type: 'GET',
                    dataType: 'json',
                    success: function(data) {
                        $('#unit_id').empty().append('<option value="">Select Unit</option>');
                        $.each(data, function(key, value) {
                            $('#unit_id').append('<option value="' + value.id + '">' + value
                                .name + '</option>');
                        });
                        $('#unit_id').trigger('change.');
                    },
                    error: function(xhr) {
                        alert('Error fetching unit. Please try again.');
                    }
                });
            } else {
                $('#unit_id').empty().append('<option value="">Select Unit</option>');
                $('#unit_id').trigger('change.');
            }
        });
        $(document).on('change', '#unit_id', function() {
            var unitId = $(this).val();
            if (unitId) {
                $.ajax({
                    url: "<?php echo e(admin_url('department/ajax-list')); ?>/" + unitId + "/0",
                    type: 'GET',
                    dataType: 'json',
                    success: function(data) {
                        $('#department_id').empty().append(
                            '<option value="">Select Department</option>');
                        $.each(data, function(index, department) {
                            $('#department_id').append(
                                '<option value="' + department.id + '">' + department.name +
                                '</option>'
                            );
                        });
                        $('#department_id').trigger('change');
                    },
                    error: function(xhr, status, error) {
                        console.error("Error fetching departments:", status, error);
                        alert('Error fetching Department. Please try again.');
                    },
                });
            } else {
                $('#department_id').empty().append('<option value="">Select Department</option>');
                $('#department_id').trigger('change');
            }
        });

        // filter dashboard
        function filterDashboard() {

            let company_id = $("#company_id").val();
            let location_id = $("#location_id").val();
            let unit_id = $('#unit_id').val();
            let department_id = $('#department_id').val();
            let start_date = $('#start_date').val();
            let end_date = $('#end_date').val();

            StockDisplayDashboardCount(company_id, location_id, unit_id, department_id, start_date, end_date);
            IssueDisplayDashboardCount(company_id, location_id, unit_id, department_id, start_date, end_date);
            ReturnDisplayDashboardCount(company_id, location_id, unit_id, department_id, start_date, end_date);
            UnusableDisplayDashboardCount(company_id, location_id, unit_id, department_id, start_date, end_date);
            CategoryStatusCount(company_id, location_id, unit_id, department_id, start_date, end_date);
            SubcategoryStatusCount(company_id, location_id, unit_id, department_id, start_date, end_date);
            DisplayStockMonthCount(company_id, location_id, unit_id, department_id, start_date, end_date);
        }


        $('#formsearch').submit(function(e) {
            e.preventDefault();
            filterDashboard();
        });

        $(document).on('click', '#resetform', function() {
            $('#formsearch .select2').val(null).trigger('change');
            $('#formsearch .date-reset').val('').trigger('change');
            $('#formsearch .checkbox-reset').prop('checked', false).trigger('change');
            $('#start_date').val('');
            $('#end_date').val('');
            filterDashboard();
        });

        function cardRedirectUrl(url) {

            let company_id = $('#company_id').val();
            let location_id = $('#location_id').val();
            let unit_id = $('#unit_id').val();
            let department_id = $('#department_id').val();
            let start_date = $('#start_date').val();
        
            let end_date = $('#end_date').val();

            let form = $('<form>', {
                method: 'POST',
                action: url
            });

            form.append($('<input>', {
                type: 'hidden',
                name: '_token',
                value: "<?php echo e(csrf_token()); ?>"
            }));

            if (company_id) {
                form.append($('<input>', {
                    type: 'hidden',
                    name: 'company',
                    value: company_id
                }));
            }

            if (location_id) {
                form.append($('<input>', {
                    type: 'hidden',
                    name: 'location',
                    value: location_id
                }));
            }

            if (unit_id) {
                form.append($('<input>', {
                    type: 'hidden',
                    name: 'unit',
                    value: unit_id
                }));
            }

            if (department_id) {
                form.append($('<input>', {
                    type: 'hidden',
                    name: 'department',
                    value: department_id
                }));
            }
            if (start_date) {
                form.append($('<input>', {
                    type: 'hidden',
                    name: 'start_date',
                    value: start_date
                }));
            }
            if (end_date) {
                form.append($('<input>', {
                    type: 'hidden',
                    name: 'end_date',
                    value: end_date
                }));
            }

            $('body').append(form);
            form.submit();
        }

        $('.stock_total').on('click', function() {
            cardRedirectUrl("<?php echo e(admin_url('chemical/stock')); ?>");
        });
        $('.issue_total').on('click', function() {
            cardRedirectUrl("<?php echo e(admin_url('chemical/issue/list')); ?>");
        });
        $('.return_total').on('click', function() {
            cardRedirectUrl("<?php echo e(admin_url('chemical/return/list')); ?>");
        });
        $('.unusable_total').on('click', function() {
            cardRedirectUrl("<?php echo e(admin_url('chemical/usable/list')); ?>");
        });
    </script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('admin.layouts.layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp8.2\htdocs\NeoEHS_Laravel_Complete_Pack\resources\views\chemical\dashboard\dashboard.blade.php ENDPATH**/ ?>