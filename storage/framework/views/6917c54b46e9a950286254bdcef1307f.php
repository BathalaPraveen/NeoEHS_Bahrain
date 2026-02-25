<?php $__env->startSection('title', 'Dashboard'); ?>
<?php $__env->startSection('pageurl', admin_url('ptw/dashboard')); ?>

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
                            <li class="breadcrumb-item " aria-current="page">PTW</li>
                            <li class="breadcrumb-item active" aria-current="page">PTW Dashboard</li>
                        </ol>
                    </nav>
                </div>
            </div>
            <div class="card mainCard border-top border-0 border-4 border-primary">
                <div class="card-header">
                    <div class="card-header d-flex justify-content-between align-items-center p-0 border-0">
                        <h5 class="card-title mb-0">PTW Dashboard</h5>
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
                                <div class="col col-md-4 general_total" style="cursor: pointer;">
                                    <div class="card card-dashbaord " style="border-radius: 10px;">
                                        <div class="card-body">
                                            <div class="d-flex align-items-center">
                                                <div class="flex-grow-1">
                                                    <div class="media-body m-0" style="flex: 1; text-align: left;">
                                                        <p class="dashboard_metric_name mb-0" style="font-weight: bold;">
                                                            <?php echo e(isset($masterLink[0]['name']) ? $masterLink[0]['name'] : ''); ?>

                                                        </p>
                                                        <h4 class="font-weight: bold countclass my-0 mb-0 text-black" id="general_total">
                                                            <?php echo e(isset($masterLink[0]['count']) ? $masterLink[0]['count'] : 0); ?>

                                                        </h4>
                                                    </div>
                                                    <p class="text-success mt-1 mb-0 font-13">Closure Percentage <span
                                                            class="text-success font-14" id="general_closer">0.00</span>%
                                                    </p>
                                                </div>
                                                <div class="maindash-widgets-icons text-white"
                                                    style="background-color:#FFEDBF;"><i
                                                        class="dashboardmetriciconfas fas fa-file-signature mr-1"></i>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col col-md-4 hot_total" style="cursor: pointer;">
                                    <div class="card card-dashbaord " style="border-radius: 10px;">
                                        <div class="card-body">
                                            <div class="d-flex align-items-center">
                                                <div class="flex-grow-1">
                                                    <div class="media-body m-0" style="flex: 1; text-align: left;">
                                                        <p class="dashboard_metric_name mb-0" style="font-weight: bold;">
                                                            <?php echo e(isset($masterLink[1]['name']) ? $masterLink[1]['name'] : ''); ?>

                                                        </p>
                                                        <h4 class="font-weight: bold countclass my-0 mb-0 text-black" id="hot_total">
                                                            <?php echo e(isset($masterLink[1]['count']) ? $masterLink[1]['count'] : 0); ?>

                                                        </h4>
                                                    </div>
                                                    <p class="text-success mt-1 mb-0 font-13">Closure Percentage <span
                                                            class="text-success font-14" id="hot_closer">0.00</span>%
                                                    </p>
                                                </div>
                                                <div class="maindash-widgets-icons text-white"
                                                    style="background-color:#FFEDBF;"><i
                                                        class="dashboardmetriciconfas fas fa-fire mr-1"></i>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col col-md-4 height_total" style="cursor: pointer;">
                                    <div class="card card-dashbaord " style="border-radius: 10px;">
                                        <div class="card-body">
                                            <div class="d-flex align-items-center">
                                                <div class="flex-grow-1">
                                                    <div class="media-body m-0" style="flex: 1; text-align: left;">
                                                        <p class="dashboard_metric_name mb-0" style="font-weight: bold;">
                                                            <?php echo e(isset($masterLink[2]['name']) ? $masterLink[2]['name'] : ''); ?>

                                                        </p>
                                                        <h4 class="font-weight: bold countclass my-0 mb-0 text-black" id="height_total">
                                                            <?php echo e(isset($masterLink[2]['count']) ? $masterLink[2]['count'] : 0); ?>

                                                        </h4>
                                                    </div>
                                                    <p class="text-success mt-1 mb-0 font-13">Closure Percentage <span
                                                            class="text-success font-14" id="height_closer">0.00</span>%
                                                    </p>
                                                </div>
                                                <div class="maindash-widgets-icons text-white"
                                                    style="background-color:#FFEDBF;"><i
                                                        class="dashboardmetriciconfas fas fa-hard-hat mr-1"></i>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col col-md-4 lifting_total" style="cursor: pointer;">
                                    <div class="card card-dashbaord " style="border-radius: 10px;">
                                        <div class="card-body">
                                            <div class="d-flex align-items-center">
                                                <div class="flex-grow-1">
                                                    <div class="media-body m-0" style="flex: 1; text-align: left;">
                                                        <p class="dashboard_metric_name mb-0" style="font-weight: bold;">
                                                            <?php echo e(isset($masterLink[3]['name']) ? $masterLink[3]['name'] : ''); ?>

                                                        </p>
                                                        <h4 class="font-weight: bold countclass my-0 mb-0 text-black" id="lifting_total">
                                                            <?php echo e(isset($masterLink[3]['count']) ? $masterLink[3]['count'] : 0); ?>

                                                        </h4>
                                                    </div>
                                                    <p class="text-success mt-1 mb-0 font-13">Closure Percentage <span
                                                            class="text-success font-14" id="lifting_closer">0.00</span>%
                                                    </p>
                                                </div>
                                                <div class="maindash-widgets-icons text-white"
                                                    style="background-color:#FFEDBF;"><i
                                                        class="dashboardmetriciconfas fas fa-dolly mr-1"></i>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col col-md-4 night_total" style="cursor: pointer;">
                                    <div class="card card-dashbaord " style="border-radius: 10px;">
                                        <div class="card-body">
                                            <div class="d-flex align-items-center">
                                                <div class="flex-grow-1">
                                                    <div class="media-body m-0" style="flex: 1; text-align: left;">
                                                        <p class="dashboard_metric_name mb-0" style="font-weight: bold;">
                                                            <?php echo e(isset($masterLink[4]['name']) ? $masterLink[4]['name'] : ''); ?>

                                                        </p>
                                                        <h4 class="font-weight: bold countclass my-0 mb-0 text-black" id="night_total">
                                                            <?php echo e(isset($masterLink[4]['count']) ? $masterLink[4]['count'] : 0); ?>

                                                        </h4>
                                                    </div>
                                                    <p class="text-success mt-1 mb-0 font-13">Closure Percentage <span
                                                            class="text-success font-14" id="night_closer">0.00</span>%
                                                    </p>
                                                </div>
                                                <div class="maindash-widgets-icons text-white"
                                                    style="background-color:#FFEDBF;"><i
                                                        class="dashboardmetriciconfas fas fa-moon mr-1"></i>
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
                <div class="col-md-8 mb-3">
                    <div class="card radius-10 card-8-gradient">
                        <div class="card-header">
                            <h5 class="card-title">General Permit - Based on Months</h5>
                        </div>
                        <div class="card-body" id="general_permit_month"></div>
                    </div>
                </div>
                <div class="col-md-4 mb-3">
                    <div class="card radius-10 card-8-gradient">
                        <div class="card-header">
                            <h5 class="card-title">General Permit - Based on Status</h5>
                        </div>
                        <div class="card-body" id="general_permit_status"></div>
                    </div>
                </div>
            </div>
            <div class="row align-items-stretch">
                <div class="col-md-8 mb-3">
                    <div class="card radius-10 card-8-gradient">
                        <div class="card-header">
                            <h5 class="card-title">Hot Permit - Based on Months</h5>
                        </div>
                        <div class="card-body" id="hot_permit_month"></div>
                    </div>
                </div>
                <div class="col-md-4 mb-3">
                    <div class="card radius-10 card-8-gradient">
                        <div class="card-header">
                            <h5 class="card-title">Hot Permit - Based on Status</h5>
                        </div>
                        <div class="card-body" id="hot_permit_status"></div>
                    </div>
                </div>
            </div>
            <div class="row align-items-stretch">
                <div class="col-md-8 mb-3">
                    <div class="card radius-10 card-8-gradient">
                        <div class="card-header">
                            <h5 class="card-title">Height Permit - Based on Months</h5>
                        </div>
                        <div class="card-body" id="height_permit_month"></div>
                    </div>
                </div>
                <div class="col-md-4 mb-3">
                    <div class="card radius-10 card-8-gradient">
                        <div class="card-header">
                            <h5 class="card-title">Height Permit - Based on Status</h5>
                        </div>
                        <div class="card-body" id="height_permit_status"></div>
                    </div>
                </div>
            </div>
            <div class="row align-items-stretch">
                <div class="col-md-8 mb-3">
                    <div class="card radius-10 card-8-gradient">
                        <div class="card-header">
                            <h5 class="card-title">Lifting Permit - Based on Months</h5>
                        </div>
                        <div class="card-body" id="lifting_permit_month"></div>
                    </div>
                </div>
                <div class="col-md-4 mb-3">
                    <div class="card radius-10 card-8-gradient">
                        <div class="card-header">
                            <h5 class="card-title">Lifting Permit - Based on Status</h5>
                        </div>
                        <div class="card-body" id="lifting_permit_status"></div>
                    </div>
                </div>
            </div>
            <div class="row align-items-stretch">
                <div class="col-md-8 mb-3">
                    <div class="card radius-10 card-8-gradient">
                        <div class="card-header">
                            <h5 class="card-title">Night Permit - Based on Months</h5>
                        </div>
                        <div class="card-body" id="night_permit_month"></div>
                    </div>
                </div>
                <div class="col-md-4 mb-3">
                    <div class="card radius-10 card-8-gradient">
                        <div class="card-header">
                            <h5 class="card-title">Night Permit - Based on Status</h5>
                        </div>
                        <div class="card-body" id="night_permit_status"></div>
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
            GeneralDisplayDashboardCount();
            HotDisplayDashboardCount();
            HeightDisplayDashboardCount();
            LiftingDisplayDashboardCount();
            NightDisplayDashboardCount();
            DisplayGeneralPermitMonthCount();
            GeneralStatusCount();
            DisplayHotPermitMonthCount();
            HotStatusCount();
            DisplayHeightPermitMonthCount();
            HeightStatusCount();
            DisplayLiftingPermitMonthCount();
            LiftingStatusCount();
            DisplayNightPermitMonthCount();
            NightStatusCount();
        });

        function GeneralDisplayDashboardCount(company_id = "", location_id = "", unit_id = "", department_id = "",
            start_date = "", end_date = "") {

            var url = "<?php echo e(admin_url('ptw/dashboard/GeneralDisplayCardDashboard')); ?>";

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

                    if (response.GeneralStatus) {

                        let ps = response.GeneralStatus;

                        let general_total = parseInt(ps.general_total) || 0;
                        let closingPercentage = parseFloat(ps.general_closing_percentage) || 0;

                        $('#general_total').html(general_total);
                        $('#general_closer').html(closingPercentage.toFixed(2));
                    }
                },

                error: function(xhr, status, error) {
                    console.error("Error fetching data: ", error);
                }
            });
        }
        function HotDisplayDashboardCount(company_id = "", location_id = "", unit_id = "", department_id = "",
            start_date = "", end_date = "") {
            var url = "<?php echo e(admin_url('ptw/dashboard/HotDisplayCardDashboard')); ?>";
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

                    if (response.HotStatus) {

                        let ps = response.HotStatus;

                        let hot_total = parseInt(ps.hot_total) || 0;
                        let closingPercentage = parseFloat(ps.hot_closing_percentage) || 0;

                        $('#hot_total').html(hot_total);
                        $('#hot_closer').html(closingPercentage.toFixed(2));
                    }
                },

                error: function(xhr, status, error) {
                    console.error("Error fetching data: ", error);
                }
            });
        }
        function HeightDisplayDashboardCount(company_id = "", location_id = "", unit_id = "", department_id = "",
            start_date = "", end_date = "") {
            var url = "<?php echo e(admin_url('ptw/dashboard/HeightDisplayCardDashboard')); ?>";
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

                    if (response.HeightStatus) {

                        let ps = response.HeightStatus;

                        let height_total = parseInt(ps.height_total) || 0;
                        let closingPercentage = parseFloat(ps.height_closing_percentage) || 0;

                        $('#height_total').html(height_total);
                        $('#height_closer').html(closingPercentage.toFixed(2));
                    }
                },

                error: function(xhr, status, error) {
                    console.error("Error fetching data: ", error);
                }
            });
        }
        function LiftingDisplayDashboardCount(company_id = "", location_id = "", unit_id = "", department_id = "",
            start_date = "", end_date = "") {
            var url = "<?php echo e(admin_url('ptw/dashboard/LiftingDisplayCardDashboard')); ?>";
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

                    if (response.LiftingStatus) {

                        let ps = response.LiftingStatus;

                        let lifting_total = parseInt(ps.lifting_total) || 0;
                        let closingPercentage = parseFloat(ps.lifting_closing_percentage) || 0;

                        $('#lifting_total').html(lifting_total);
                        $('#lifting_closer').html(closingPercentage.toFixed(2));
                    }
                },

                error: function(xhr, status, error) {
                    console.error("Error fetching data: ", error);
                }
            });
        }
        function NightDisplayDashboardCount(company_id = "", location_id = "", unit_id = "", department_id = "",
            start_date = "", end_date = "") {
            var url = "<?php echo e(admin_url('ptw/dashboard/NightDisplayCardDashboard')); ?>";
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

                    if (response.NightStatus) {

                        let ps = response.NightStatus;

                        let night_total = parseInt(ps.night_total) || 0;
                        let closingPercentage = parseFloat(ps.night_closing_percentage) || 0;

                        $('#night_total').html(night_total);
                        $('#night_closer').html(closingPercentage.toFixed(2));
                    }
                },

                error: function(xhr, status, error) {
                    console.error("Error fetching data: ", error);
                }
            });
        }

        var generalMonthchart = null;
        function DisplayGeneralPermitMonthCount(company_id = "", location_id = "", unit_id = "", department_id = "", start_date = "", end_date ="") {
            var url = "<?php echo e(admin_url('ptw/dashboard/GeneralPermitMonth')); ?>";
            $('#general_permit_month').html('');
            if (generalMonthchart) {
                generalMonthchart.destroy();
                generalMonthchart = null;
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
                        $('#general_permit_month').html(`
                            <div class="d-flex justify-content-center align-items-center h-100 text-danger fw-bold">
                                No Data Found
                            </div>
                        `);
                        return;
                    }
                    generalMonthchart = new ApexCharts(
                        document.querySelector("#general_permit_month"), {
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
                                            filename: "General_Permit_Monthwise",
                                            headerCategory: "Month",
                                            headerValue: "General Permit Count"
                                        },
                                        svg: {
                                            filename: "General_Permit_Monthwise"
                                        },
                                        png: {
                                            filename: "General_Permit_Monthwise"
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
                                            company: company_id,
                                            location: location_id,
                                            unit: unit_id,
                                            department: department_id,
                                            start_date: start_date,
                                            end_date: end_date,
                                        });
                                        window.location.href =
                                            "<?php echo e(admin_url('ptw/general_work_permit_list')); ?>?" +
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
                                    formatter: val => val + "General Permit"
                                }
                            }
                        }
                    );

                    generalMonthchart.render();
                },
                error: function(xhr) {
                    console.error("AJAX error:", xhr.responseText);
                    $('#general_permit_month').html(
                        "<div class='text-danger fw-bold text-center'>Failed to load data</div>"
                    );
                }
            });
        }

        var generalstatuschart = null;
        function GeneralStatusCount(company_id = "", location_id = "", unit_id = "", department_id = "", start_date = "", end_date = "") {

            var url = "<?php echo e(admin_url('ptw/dashboard/GeneralStatusCount')); ?>";

            $('#general_permit_status').html("");

            if (generalstatuschart) {
                generalstatuschart.destroy();
                generalstatuschart = null;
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
                        $('#general_permit_status').html(
                            "<div class='d-flex justify-content-center align-items-center h-100 text-danger fw-bold'>No Data Found</div>"
                        );
                        return;
                    }

                    let labels = data.map(item => item.status);
                    
                    let values = data.map(item => Number(item.count));

                    let container = document.querySelector("#general_permit_status");

                    if (!container) {
                        console.error("Chart container not found");
                        return;
                    }

                    generalstatuschart = new ApexCharts(container, {
                        chart: {
                            type: 'pie',
                            height: 340,
                            toolbar: {
                                show: true,
                                tools: {
                                    download: true
                                },
                                export: {
                                    csv: {
                                        filename: "General_Permit_Status",
                                        headerCategory: "Status",
                                        headerValue: "Count"
                                    },
                                    svg: {
                                        filename: "General_Permit_Status"
                                    },
                                    png: {
                                        filename: "General_Permit_Status"
                                    }
                                }
                            },
                            events: {
                                dataPointSelection: function(event, chartContext, config) {

                                    let selectedStatus =
                                        chartContext.w.globals.labels[config.dataPointIndex];

                                    let statusMap = {
                                        'Drafted': 0,
                                        'Reviewer Pending': 1,
                                        'Permit Reopen/Stopped': 2,
                                        'Permit Closed': 3,
                                        'Approver - Approval Pending': 4,
                                        'Permit Rejected By Reviewer': 5,
                                        'Permit Approved By Approver': 6,
                                        'Permit Rejected By Approver': 7,
                                        'Reopen - Reviewer Not Reviewed': 8,
                                        'Reopen - Approver Not Approved': 9
                                    }

                                    let general_status = statusMap[selectedStatus];

                                    if (general_status === undefined) return;

                                    let params = new URLSearchParams({
                                        app_status: general_status,
                                        company: company_id,
                                        location: location_id,
                                        unit: unit_id,
                                        department: department_id,
                                        start_date: start_date,
                                        end_date: end_date,
                                    });

                                    window.location.href =
                                        "<?php echo e(admin_url('ptw/general_work_permit_list')); ?>?" +
                                        params.toString();
                                }
                            }

                        },
                        labels: labels,
                        series: values,
                        legend: {
                            position: 'bottom'
                        },
                        colors: [
                            '#95a5a6', // Drafted (grey)
                            '#3498db', // Reviewer Pending (blue)
                            '#9b59b6', // Permit Reopen/Stopped (purple)
                            '#2ecc71', // Permit Closed (dark grey)
                            '#f39c12', // Approver - Approval Pending (orange)
                            '#e74c3c', // Permit Rejected By Reviewer (red)
                            '#2c3e50', // Permit Approved By Approver (green)
                            '#c0392b', // Permit Rejected By Approver (dark red)
                            '#8e44ad', // Reopen - Reviewer Not Reviewed (dark purple)
                            '#d35400'  // Reopen - Approver Not Approved (dark orange)
                        ]
                    });



                    generalstatuschart.render();
                },

                error: function(xhr) {
                    console.error("Error fetching status chart:", xhr.responseText);
                    $('#general_permit_status').html(
                        "<div class='d-flex justify-content-center align-items-center h-100 text-danger'>Failed to load data</div>"
                    );
                }
            });
        }

        var hotMonthchart = null;
        function DisplayHotPermitMonthCount(company_id = "", location_id = "", unit_id = "", department_id = "", start_date = "", end_date ="") {
            var url = "<?php echo e(admin_url('ptw/dashboard/HotPermitMonth')); ?>";
            $('#hot_permit_month').html('');
            if (hotMonthchart) {
                hotMonthchart.destroy();
                hotMonthchart = null;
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
                        $('#hot_permit_month').html(`
                            <div class="d-flex justify-content-center align-items-center h-100 text-danger fw-bold">
                                No Data Found
                            </div>
                        `);
                        return;
                    }
                    hotMonthchart = new ApexCharts(
                        document.querySelector("#hot_permit_month"), {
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
                                            filename: "Hot_Permit_Monthwise",
                                            headerCategory: "Month",
                                            headerValue: "Hot Permit Count"
                                        },
                                        svg: {
                                            filename: "Hot_Permit_Monthwise"
                                        },
                                        png: {
                                            filename: "Hot_Permit_Monthwise"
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
                                            company: company_id,
                                            location: location_id,
                                            unit: unit_id,
                                            department: department_id,
                                            start_date: start_date,
                                            end_date: end_date,
                                        });
                                        window.location.href =
                                            "<?php echo e(admin_url('ptw/hot_work_permit_list')); ?>?" +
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
                                    formatter: val => val + "Hot Permit"
                                }
                            }
                        }
                    );

                    hotMonthchart.render();
                },
                error: function(xhr) {
                    console.error("AJAX error:", xhr.responseText);
                    $('#hot_permit_month').html(
                        "<div class='text-danger fw-bold text-center'>Failed to load data</div>"
                    );
                }
            });
        }

        var hotstatuschart = null;
        function HotStatusCount(company_id = "", location_id = "", unit_id = "", department_id = "", start_date = "", end_date = "") {

            var url = "<?php echo e(admin_url('ptw/dashboard/HotStatusCount')); ?>";

            $('#hot_permit_status').html("");

            if (hotstatuschart) {
                hotstatuschart.destroy();
                hotstatuschart = null;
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
                        $('#hot_permit_status').html(
                            "<div class='d-flex justify-content-center align-items-center h-100 text-danger fw-bold'>No Data Found</div>"
                        );
                        return;
                    }

                    let labels = data.map(item => item.status);
                    let values = data.map(item => Number(item.count));

                    let container = document.querySelector("#hot_permit_status");

                    if (!container) {
                        console.error("Chart container not found");
                        return;
                    }

                    hotstatuschart = new ApexCharts(container, {
                        chart: {
                            type: 'pie',
                            height: 340,
                            toolbar: {
                                show: true,
                                tools: {
                                    download: true
                                },
                                export: {
                                    csv: {
                                        filename: "Hot_Permit_Status",
                                        headerCategory: "Status",
                                        headerValue: "Count"
                                    },
                                    svg: {
                                        filename: "Hot_Permit_Status"
                                    },
                                    png: {
                                        filename: "Hot_Permit_Status"
                                    }
                                }
                            },
                            events: {
                                dataPointSelection: function(event, chartContext, config) {

                                    let selectedStatus =
                                        chartContext.w.globals.labels[config.dataPointIndex];

                                    let statusMap = {
                                        'Drafted': 0,
                                        'Reviewer Pending': 1,
                                        'Permit Reopen/Stopped': 2,
                                        'Permit Closed': 3,
                                        'Approver - Approval Pending': 4,
                                        'Permit Rejected By Reviewer': 5,
                                        'Permit Approved By Approver': 6,
                                        'Permit Rejected By Approver': 7,
                                        'Reopen - Reviewer Not Reviewed': 8,
                                        'Reopen - Approver Not Approved': 9
                                    };
                                    let hot_status = statusMap[selectedStatus];
                                    if (hot_status === undefined) return;
                                    let params = new URLSearchParams({
                                        app_status: hot_status,
                                        company: company_id,
                                        location: location_id,
                                        unit: unit_id,
                                        department: department_id,
                                        start_date: start_date,
                                        end_date: end_date,
                                    });

                                    window.location.href =
                                        "<?php echo e(admin_url('ptw/hot_work_permit_list')); ?>?" +
                                        params.toString();
                                }
                            }

                        },
                        labels: labels,
                        series: values,
                        legend: {
                            position: 'bottom'
                        },
                        colors: [
                            '#95a5a6', // Drafted (grey)
                            '#3498db', // Reviewer Pending (blue)
                            '#9b59b6', // Permit Reopen/Stopped (purple)
                            '#2ecc71', // Permit Closed (dark grey)
                            '#f39c12', // Approver - Approval Pending (orange)
                            '#e74c3c', // Permit Rejected By Reviewer (red)
                            '#2c3e50', // Permit Approved By Approver (green)
                            '#c0392b', // Permit Rejected By Approver (dark red)
                            '#8e44ad', // Reopen - Reviewer Not Reviewed (dark purple)
                            '#d35400'  // Reopen - Approver Not Approved (dark orange)
                        ]
                    });



                    hotstatuschart.render();
                },

                error: function(xhr) {
                    console.error("Error fetching status chart:", xhr.responseText);
                    $('#hot_permit_status').html(
                        "<div class='d-flex justify-content-center align-items-center h-100 text-danger'>Failed to load data</div>"
                    );
                }
            });
        }

        var heightMonthchart = null;
        function DisplayHeightPermitMonthCount(company_id = "", location_id = "", unit_id = "", department_id = "", start_date = "", end_date ="") {
            var url = "<?php echo e(admin_url('ptw/dashboard/HeightPermitMonth')); ?>";
            $('#height_permit_month').html('');
            if (heightMonthchart) {
                heightMonthchart.destroy();
                heightMonthchart = null;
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
                        $('#height_permit_month').html(`
                            <div class="d-flex justify-content-center align-items-center h-100 text-danger fw-bold">
                                No Data Found
                            </div>
                        `);
                        return;
                    }
                    heightMonthchart = new ApexCharts(
                        document.querySelector("#height_permit_month"), {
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
                                            filename: "Height_Permit_Monthwise",
                                            headerCategory: "Month",
                                            headerValue: "Height Permit Count"
                                        },
                                        svg: {
                                            filename: "Height_Permit_Monthwise"
                                        },
                                        png: {
                                            filename: "Height_Permit_Monthwise"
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
                                            company: company_id,
                                            location: location_id,
                                            unit: unit_id,
                                            department: department_id,
                                            start_date: start_date,
                                            end_date: end_date,
                                        });
                                        window.location.href =
                                            "<?php echo e(admin_url('ptw/height_work_permit_list')); ?>?" +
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
                                    formatter: val => val + "Height Permit"
                                }
                            }
                        }
                    );

                    heightMonthchart.render();
                },
                error: function(xhr) {
                    console.error("AJAX error:", xhr.responseText);
                    $('#height_permit_month').html(
                        "<div class='text-danger fw-bold text-center'>Failed to load data</div>"
                    );
                }
            });
        }

        var heightstatuschart = null;
        function HeightStatusCount(company_id = "", location_id = "", unit_id = "", department_id = "", start_date = "", end_date = "") {

            var url = "<?php echo e(admin_url('ptw/dashboard/HeightStatusCount')); ?>";

            $('#height_permit_status').html("");

            if (heightstatuschart) {
                heightstatuschart.destroy();
                heightstatuschart = null;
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
                        $('#height_permit_status').html(
                            "<div class='d-flex justify-content-center align-items-center h-100 text-danger fw-bold'>No Data Found</div>"
                        );
                        return;
                    }

                    let labels = data.map(item => item.status);
                    let values = data.map(item => Number(item.count));

                    let container = document.querySelector("#height_permit_status");

                    if (!container) {
                        console.error("Chart container not found");
                        return;
                    }

                    heightstatuschart = new ApexCharts(container, {
                        chart: {
                            type: 'pie',
                            height: 340,
                            toolbar: {
                                show: true,
                                tools: {
                                    download: true
                                },
                                export: {
                                    csv: {
                                        filename: "Height_Permit_Status",
                                        headerCategory: "Status",
                                        headerValue: "Count"
                                    },
                                    svg: {
                                        filename: "Height_Permit_Status"
                                    },
                                    png: {
                                        filename: "Height_Permit_Status"
                                    }
                                }
                            },
                            events: {
                                dataPointSelection: function(event, chartContext, config) {

                                    let selectedStatus =
                                        chartContext.w.globals.labels[config.dataPointIndex];

                                    let statusMap = {
                                        'Drafted': 0,
                                        'Reviewer Pending': 1,
                                        'Permit Reopen/Stopped': 2,
                                        'Permit Closed': 3,
                                        'Approver - Approval Pending': 4,
                                        'Permit Rejected By Reviewer': 5,
                                        'Permit Approved By Approver': 6,
                                        'Permit Rejected By Approver': 7,
                                        'Reopen - Reviewer Not Reviewed': 8,
                                        'Reopen - Approver Not Approved': 9
                                    };
                                    let status = statusMap[selectedStatus];
                                    if (status === undefined) return;
                                    let params = new URLSearchParams({
                                        app_status: status,
                                        company: company_id,
                                        location: location_id,
                                        unit: unit_id,
                                        department: department_id,
                                        start_date: start_date,
                                        end_date: end_date,
                                    });

                                    window.location.href =
                                        "<?php echo e(admin_url('ptw/height_work_permit_list')); ?>?" +
                                        params.toString();
                                }
                            }

                        },
                        labels: labels,
                        series: values,
                        legend: {
                            position: 'bottom'
                        },
                        colors: [
                            '#95a5a6', // Drafted (grey)
                            '#3498db', // Reviewer Pending (blue)
                            '#9b59b6', // Permit Reopen/Stopped (purple)
                            '#2ecc71', // Permit Closed (dark grey)
                            '#f39c12', // Approver - Approval Pending (orange)
                            '#e74c3c', // Permit Rejected By Reviewer (red)
                            '#2c3e50', // Permit Approved By Approver (green)
                            '#c0392b', // Permit Rejected By Approver (dark red)
                            '#8e44ad', // Reopen - Reviewer Not Reviewed (dark purple)
                            '#d35400'  // Reopen - Approver Not Approved (dark orange)
                        ]
                    });



                    heightstatuschart.render();
                },

                error: function(xhr) {
                    console.error("Error fetching status chart:", xhr.responseText);
                    $('#height_permit_status').html(
                        "<div class='d-flex justify-content-center align-items-center h-100 text-danger'>Failed to load data</div>"
                    );
                }
            });
        }

        var liftingMonthchart = null;
        function DisplayLiftingPermitMonthCount(company_id = "", location_id = "", unit_id = "", department_id = "", start_date = "", end_date ="") {
            var url = "<?php echo e(admin_url('ptw/dashboard/LiftingPermitMonth')); ?>";
            $('#lifting_permit_month').html('');
            if (liftingMonthchart) {
                liftingMonthchart.destroy();
                liftingMonthchart = null;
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
                        $('#lifting_permit_month').html(`
                            <div class="d-flex justify-content-center align-items-center h-100 text-danger fw-bold">
                                No Data Found
                            </div>
                        `);
                        return;
                    }
                    liftingMonthchart = new ApexCharts(
                        document.querySelector("#lifting_permit_month"), {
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
                                            filename: "Lifting_Permit_Monthwise",
                                            headerCategory: "Month",
                                            headerValue: "Lifting Permit Count"
                                        },
                                        svg: {
                                            filename: "Lifting_Permit_Monthwise"
                                        },
                                        png: {
                                            filename: "Lifting_Permit_Monthwise"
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
                                            company: company_id,
                                            location: location_id,
                                            unit: unit_id,
                                            department: department_id,
                                            start_date: start_date,
                                            end_date: end_date,
                                        });
                                        window.location.href =
                                            "<?php echo e(admin_url('ptw/lifting_work_permit_list')); ?>?" +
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
                                    formatter: val => val + "Lifting Permit"
                                }
                            }
                        }
                    );

                    liftingMonthchart.render();
                },
                error: function(xhr) {
                    console.error("AJAX error:", xhr.responseText);
                    $('#lifting_permit_month').html(
                        "<div class='text-danger fw-bold text-center'>Failed to load data</div>"
                    );
                }
            });
        }

        var liftingstatuschart = null;
        function LiftingStatusCount(company_id = "", location_id = "", unit_id = "", department_id = "", start_date = "", end_date = "") {

            var url = "<?php echo e(admin_url('ptw/dashboard/LiftingStatusCount')); ?>";

            $('#lifting_permit_status').html("");

            if (liftingstatuschart) {
                liftingstatuschart.destroy();
                liftingstatuschart = null;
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
                        $('#lifting_permit_status').html(
                            "<div class='d-flex justify-content-center align-items-center h-100 text-danger fw-bold'>No Data Found</div>"
                        );
                        return;
                    }

                    let labels = data.map(item => item.status);
                    let values = data.map(item => Number(item.count));

                    let container = document.querySelector("#lifting_permit_status");

                    if (!container) {
                        console.error("Chart container not found");
                        return;
                    }

                    liftingstatuschart = new ApexCharts(container, {
                        chart: {
                            type: 'pie',
                            height: 340,
                            toolbar: {
                                show: true,
                                tools: {
                                    download: true
                                },
                                export: {
                                    csv: {
                                        filename: "Lifting_Permit_Status",
                                        headerCategory: "Status",
                                        headerValue: "Count"
                                    },
                                    svg: {
                                        filename: "Lifting_Permit_Status"
                                    },
                                    png: {
                                        filename: "Lifting_Permit_Status"
                                    }
                                }
                            },
                            events: {
                                dataPointSelection: function(event, chartContext, config) {

                                    let selectedStatus =
                                        chartContext.w.globals.labels[config.dataPointIndex];

                                    let statusMap = {
                                        'Drafted': 0,
                                        'Reviewer Pending': 1,
                                        'Permit Reopen/Stopped': 2,
                                        'Permit Closed': 3,
                                        'Approver - Approval Pending': 4,
                                        'Permit Rejected By Reviewer': 5,
                                        'Permit Approved By Approver': 6,
                                        'Permit Rejected By Approver': 7,
                                        'Reopen - Reviewer Not Reviewed': 8,
                                        'Reopen - Approver Not Approved': 9
                                    };
                                    let status = statusMap[selectedStatus];
                                    if (status === undefined) return;
                                    let params = new URLSearchParams({
                                        app_status: status,
                                        company: company_id,
                                        location: location_id,
                                        unit: unit_id,
                                        department: department_id,
                                        start_date: start_date,
                                        end_date: end_date,
                                    });

                                    window.location.href =
                                        "<?php echo e(admin_url('ptw/lifting_work_permit_list')); ?>?" +
                                        params.toString();
                                }
                            }

                        },
                        labels: labels,
                        series: values,
                        legend: {
                            position: 'bottom'
                        },
                        colors: [
                            '#95a5a6', // Drafted (grey)
                            '#3498db', // Reviewer Pending (blue)
                            '#9b59b6', // Permit Reopen/Stopped (purple)
                            '#2ecc71', // Permit Closed (dark grey)
                            '#f39c12', // Approver - Approval Pending (orange)
                            '#e74c3c', // Permit Rejected By Reviewer (red)
                            '#2c3e50', // Permit Approved By Approver (green)
                            '#c0392b', // Permit Rejected By Approver (dark red)
                            '#8e44ad', // Reopen - Reviewer Not Reviewed (dark purple)
                            '#d35400'  // Reopen - Approver Not Approved (dark orange)
                        ]
                    });



                    liftingstatuschart.render();
                },

                error: function(xhr) {
                    console.error("Error fetching status chart:", xhr.responseText);
                    $('#lifting_permit_status').html(
                        "<div class='d-flex justify-content-center align-items-center h-100 text-danger'>Failed to load data</div>"
                    );
                }
            });
        }

        var nightMonthchart = null;
        function DisplayNightPermitMonthCount(company_id = "", location_id = "", unit_id = "", department_id = "", start_date = "", end_date ="") {
            var url = "<?php echo e(admin_url('ptw/dashboard/NightPermitMonth')); ?>";
            $('#night_permit_month').html('');
            if (nightMonthchart) {
                nightMonthchart.destroy();
                nightMonthchart = null;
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
                        $('#night_permit_month').html(`
                            <div class="d-flex justify-content-center align-items-center h-100 text-danger fw-bold">
                                No Data Found
                            </div>
                        `);
                        return;
                    }
                    nightMonthchart = new ApexCharts(
                        document.querySelector("#night_permit_month"), {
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
                                            filename: "Night_Permit_Monthwise",
                                            headerCategory: "Month",
                                            headerValue: "Night Permit Count"
                                        },
                                        svg: {
                                            filename: "Night_Permit_Monthwise"
                                        },
                                        png: {
                                            filename: "Night_Permit_Monthwise"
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
                                            company: company_id,
                                            location: location_id,
                                            unit: unit_id,
                                            department: department_id,
                                            start_date: start_date,
                                            end_date: end_date,
                                        });
                                        window.location.href =
                                            "<?php echo e(admin_url('ptw/night_work_permit_list')); ?>?" +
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
                                    formatter: val => val + "Night Permit"
                                }
                            }
                        }
                    );

                    nightMonthchart.render();
                },
                error: function(xhr) {
                    console.error("AJAX error:", xhr.responseText);
                    $('#night_permit_month').html(
                        "<div class='text-danger fw-bold text-center'>Failed to load data</div>"
                    );
                }
            });
        }

        var nightstatuschart = null;
        function NightStatusCount(company_id = "", location_id = "", unit_id = "", department_id = "", start_date = "", end_date = "") {

            var url = "<?php echo e(admin_url('ptw/dashboard/NightStatusCount')); ?>";

            $('#night_permit_status').html("");

            if (nightstatuschart) {
                nightstatuschart.destroy();
                nightstatuschart = null;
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
                        $('#night_permit_status').html(
                            "<div class='d-flex justify-content-center align-items-center h-100 text-danger fw-bold'>No Data Found</div>"
                        );
                        return;
                    }

                    let labels = data.map(item => item.status);
                    let values = data.map(item => Number(item.count));

                    let container = document.querySelector("#night_permit_status");

                    if (!container) {
                        console.error("Chart container not found");
                        return;
                    }

                    nightstatuschart = new ApexCharts(container, {
                        chart: {
                            type: 'pie',
                            height: 340,
                            toolbar: {
                                show: true,
                                tools: {
                                    download: true
                                },
                                export: {
                                    csv: {
                                        filename: "Night_Permit_Status",
                                        headerCategory: "Status",
                                        headerValue: "Count"
                                    },
                                    svg: {
                                        filename: "Night_Permit_Status"
                                    },
                                    png: {
                                        filename: "Night_Permit_Status"
                                    }
                                }
                            },
                            events: {
                                dataPointSelection: function(event, chartContext, config) {

                                    let selectedStatus =
                                        chartContext.w.globals.labels[config.dataPointIndex];

                                    let statusMap = {
                                        'Drafted': 0,
                                        'Reviewer Pending': 1,
                                        'Permit Reopen/Stopped': 2,
                                        'Permit Closed': 3,
                                        'Approver - Approval Pending': 4,
                                        'Permit Rejected By Reviewer': 5,
                                        'Permit Approved By Approver': 6,
                                        'Permit Rejected By Approver': 7,
                                        'Reopen - Reviewer Not Reviewed': 8,
                                        'Reopen - Approver Not Approved': 9
                                    };
                                    let status = statusMap[selectedStatus];
                                    if (status === undefined) return;
                                    let params = new URLSearchParams({
                                        app_status: status,
                                        company: company_id,
                                        location: location_id,
                                        unit: unit_id,
                                        department: department_id,
                                        start_date: start_date,
                                        end_date: end_date,
                                    });

                                    window.location.href =
                                        "<?php echo e(admin_url('ptw/night_work_permit_list')); ?>?" +
                                        params.toString();
                                }
                            }

                        },
                        labels: labels,
                        series: values,
                        legend: {
                            position: 'bottom'
                        },
                        colors: [
                            '#95a5a6', // Drafted (grey)
                            '#3498db', // Reviewer Pending (blue)
                            '#9b59b6', // Permit Reopen/Stopped (purple)
                            '#2ecc71', // Permit Closed (dark grey)
                            '#f39c12', // Approver - Approval Pending (orange)
                            '#e74c3c', // Permit Rejected By Reviewer (red)
                            '#2c3e50', // Permit Approved By Approver (green)
                            '#c0392b', // Permit Rejected By Approver (dark red)
                            '#8e44ad', // Reopen - Reviewer Not Reviewed (dark purple)
                            '#d35400'  // Reopen - Approver Not Approved (dark orange)
                        ]
                    });



                    nightstatuschart.render();
                },

                error: function(xhr) {
                    console.error("Error fetching status chart:", xhr.responseText);
                    $('#night_permit_status').html(
                        "<div class='d-flex justify-content-center align-items-center h-100 text-danger'>Failed to load data</div>"
                    );
                }
            });
        }

<<<<<<< Updated upstream
        var excavationMonthchart = null;
        function DisplayExcavationPermitMonthCount(company_id = "", location_id = "", unit_id = "", department_id = "", start_date = "", end_date ="") {
            var url = "<?php echo e(admin_url('ptw/dashboard/ExcavationPermitMonth')); ?>";
            $('#excavation_permit_month').html('');
            if (excavationMonthchart) {
                excavationMonthchart.destroy();
                excavationMonthchart = null;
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
                        $('#excavation_permit_month').html(`
                            <div class="d-flex justify-content-center align-items-center h-100 text-danger fw-bold">
                                No Data Found
                            </div>
                        `);
                        return;
                    }
                    excavationMonthchart = new ApexCharts(
                        document.querySelector("#excavation_permit_month"), {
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
                                            filename: "Excavation_Permit_Monthwise",
                                            headerCategory: "Month",
                                            headerValue: "Excavation Permit Count"
                                        },
                                        svg: {
                                            filename: "Excavation_Permit_Monthwise"
                                        },
                                        png: {
                                            filename: "Excavation_Permit_Monthwise"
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
                                            company: company_id,
                                            location: location_id,
                                            unit: unit_id,
                                            department: department_id,
                                            start_date: start_date,
                                            end_date: end_date,
                                        });
                                        window.location.href =
                                            "<?php echo e(admin_url('ptw/Excavation_work_permit_list')); ?>?" +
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
                            colors: ['#3498db'],
                            dataLabels: {
                                enabled: false
                            },
                            tooltip: {
                                y: {
                                    formatter: val => val + "Excavation Permit"
                                }
                            }
                        }
                    );

                    excavationMonthchart.render();
                },
                error: function(xhr) {
                    console.error("AJAX error:", xhr.responseText);
                    $('#excavation_permit_month').html(
                        "<div class='text-danger fw-bold text-center'>Failed to load data</div>"
                    );
                }
            });
        }

        var Excavationstatuschart = null;
        function ExcavationStatusCount(company_id = "", location_id = "", unit_id = "", department_id = "", start_date = "", end_date = "") {

            var url = "<?php echo e(admin_url('ptw/dashboard/ExcavationStatusCount')); ?>";

            $('#excavation_permit_status').html("");

            if (Excavationstatuschart) {
                Excavationstatuschart.destroy();
                Excavationstatuschart = null;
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
                        $('#excavation_permit_status').html(
                            "<div class='d-flex justify-content-center align-items-center h-100 text-danger fw-bold'>No Data Found</div>"
                        );
                        return;
                    }

                    let labels = data.map(item => item.status);
                    let values = data.map(item => Number(item.count));
                    let total = values.reduce((a, b) => a + b, 0);

                    if (total === 0) {
                        $('#excavation_permit_status').html(
                            "<div class='d-flex justify-content-center align-items-center h-100 text-danger fw-bold'>No Data Found</div>"
                        );
                        return;
                    }

                    let container = document.querySelector("#excavation_permit_status");

                    if (!container) {
                        console.error("Chart container not found");
                        return;
                    }

                    Excavationstatuschart = new ApexCharts(container, {
                        chart: {
                            type: 'pie',
                            height: 340,
                            toolbar: {
                                show: true,
                                tools: {
                                    download: true
                                },
                                export: {
                                    csv: {
                                        filename: "Excavation_Permit_Status",
                                        headerCategory: "Status",
                                        headerValue: "Count"
                                    },
                                    svg: {
                                        filename: "Excavation_Permit_Status"
                                    },
                                    png: {
                                        filename: "Excavation_Permit_Status"
                                    }
                                }
                            },
                            events: {
                                dataPointSelection: function(event, chartContext, config) {

                                    let selectedStatus =
                                        chartContext.w.globals.labels[config.dataPointIndex];

                                    let statusMap = {
                                        'Drafted': 0,
                                        'Reviewer Pending': 1,
                                        'Permit Reopen/Stopped': 2,
                                        'Permit Closed': 3,
                                        'Approver - Approval Pending': 4,
                                        'Permit Rejected By Reviewer': 5,
                                        'Permit Approved By Approver': 6,
                                        'Permit Rejected By Approver': 7,
                                        'Reopen - Reviewer Not Reviewed': 8,
                                        'Reopen - Approver Not Approved': 9
                                    };
                                    let status = statusMap[selectedStatus];
                                    if (status === undefined) return;
                                    let params = new URLSearchParams({
                                        app_status: status,
                                        company: company_id,
                                        location: location_id,
                                        unit: unit_id,
                                        department: department_id,
                                        start_date: start_date,
                                        end_date: end_date,
                                    });

                                    window.location.href =
                                        "<?php echo e(admin_url('ptw/excavation_work_permit_list')); ?>?" +
                                        params.toString();
                                }
                            }

                        },
                        labels: labels,
                        series: values,
                        legend: {
                            position: 'bottom'
                        },
                        colors: [
                            '#95a5a6', // Drafted (grey)
                            '#3498db', // Reviewer Pending (blue)
                            '#9b59b6', // Permit Reopen/Stopped (purple)
                            '#2ecc71', // Permit Closed (dark grey)
                            '#f39c12', // Approver - Approval Pending (orange)
                            '#e74c3c', // Permit Rejected By Reviewer (red)
                            '#2c3e50', // Permit Approved By Approver (green)
                            '#c0392b', // Permit Rejected By Approver (dark red)
                            '#8e44ad', // Reopen - Reviewer Not Reviewed (dark purple)
                            '#d35400'  // Reopen - Approver Not Approved (dark orange)
                        ]
                    });



                    Excavationstatuschart.render();
                },

                error: function(xhr) {
                    console.error("Error fetching status chart:", xhr.responseText);
                    $('#excavation_permit_status').html(
                        "<div class='d-flex justify-content-center align-items-center h-100 text-danger'>Failed to load data</div>"
                    );
                }
            });
        }

=======
>>>>>>> Stashed changes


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
            // General cards
            GeneralDisplayDashboardCount(company_id, location_id, unit_id, department_id, start_date, end_date);
            HotDisplayDashboardCount(company_id, location_id, unit_id, department_id, start_date, end_date);
            HeightDisplayDashboardCount(company_id, location_id, unit_id, department_id, start_date, end_date);
            LiftingDisplayDashboardCount(company_id, location_id, unit_id, department_id, start_date, end_date);
            NightDisplayDashboardCount(company_id, location_id, unit_id, department_id, start_date, end_date);
            DisplayGeneralPermitMonthCount(company_id, location_id, unit_id, department_id, start_date, end_date);
            GeneralStatusCount(company_id, location_id, unit_id, department_id, start_date, end_date);
            DisplayHotPermitMonthCount(company_id, location_id, unit_id, department_id, start_date, end_date);
            HotStatusCount(company_id, location_id, unit_id, department_id, start_date, end_date);
            DisplayHeightPermitMonthCount(company_id, location_id, unit_id, department_id, start_date, end_date);
            HeightStatusCount(company_id, location_id, unit_id, department_id, start_date, end_date);
            LiftingStatusCount(company_id, location_id, unit_id, department_id, start_date, end_date);
            NightStatusCount(company_id, location_id, unit_id, department_id, start_date, end_date);
            NightStatusCount(company_id, location_id, unit_id, department_id, start_date, end_date);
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

        $('.general_total').on('click', function() {
            cardRedirectUrl("<?php echo e(admin_url('ptw/general_work_permit_list')); ?>");
        });
        $('.hot_total').on('click', function() {
            cardRedirectUrl("<?php echo e(admin_url('ptw/hot_work_permit_list')); ?>");
        });
        $('.height_total').on('click', function() {
            cardRedirectUrl("<?php echo e(admin_url('ptw/height_work_permit_list')); ?>");
        });
        $('.night_total').on('click', function() {
            cardRedirectUrl("<?php echo e(admin_url('ptw/night_work_permit_list')); ?>");
        });
    </script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('admin.layouts.layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp8.2\htdocs\NeoEHS_Laravel_Complete_Pack\resources\views\ptw\dashboard\dashboard.blade.php ENDPATH**/ ?>