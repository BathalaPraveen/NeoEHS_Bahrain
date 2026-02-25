<?php $__env->startSection('title', 'Dashboard'); ?>
<?php $__env->startSection('pageurl', admin_url('trng/dashboard')); ?>

<?php $__env->startSection('content'); ?>
<?php $__env->startPush('style'); ?>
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
<?php $__env->stopPush(); ?>
<div class="main-content app-content">
    <div class="container-fluid">

        <div class="card page-breadcrumb d-none d-sm-flex p-2 mb-3">
            <div class="">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb mb-0 p-0">
                        <li class="breadcrumb-item">
                            <a href="<?php echo e(admin_url('home')); ?>"><i class="bx bx-home-alt"></i></a>
                        </li>
                        <li class="breadcrumb-item " aria-current="page">Training Management</li>
                        <li class="breadcrumb-item active" aria-current="page">Training Management Dashboard</li>
                    </ol>
                </nav>
            </div>

        </div>

        <div class="card mainCard border-top border-0 border-4 border-primary">
            <div class="card-header">
                <div class="card-header d-flex justify-content-between align-items-center p-0 border-0">
                    <h5 class="card-title mb-0">Training Management Dashboard</h5>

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
                                    <label for="company_id" class="form-label "> Name</label>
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
        </div>
        <div class="col-md-12 p-2">
            <div class="card radius-10 p-2">
                <div class="card-body">
                    <div class="row">
                        <div class="col col-md-4 induction_total" style="cursor: pointer;">
                            <div class="card card-dashbaord " style="border-radius: 10px;">
                                <div class="card-body">
                                    <div class="d-flex align-items-center">
                                        <div class="flex-grow-1">
                                            <div class="media-body m-0" style="flex: 1; text-align: left;">
                                                <p class="dashboard_metric_name mb-0" style="font-weight: bold;">
                                                    Total HSE Induction Total
                                                </p>
                                                <h4 class="font-weight: bold countclass my-0 mb-0 text-black" id="induction_total">
                                                </h4>
                                            </div>
                                            <p class="text-success mt-1 mb-0 font-13">Closure Percentage <span
                                                    class="text-success font-14" id="induc_closure">0.00</span>%
                                            </p>
                                        </div>
                                        <div class="maindash-widgets-icons text-white"
                                            style="background-color:#FFEDBF;"><i
                                                class="dashboardmetriciconfas fa fa-chalkboard-teacher mr-1"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col col-md-4 vst_total" style="cursor: pointer;">
                            <div class="card card-dashbaord " style="border-radius: 10px;">
                                <div class="card-body">
                                    <div class="d-flex align-items-center">
                                        <div class="flex-grow-1">
                                            <div class="media-body m-0" style="flex: 1; text-align: left;">
                                                <p class="dashboard_metric_name mb-0" style="font-weight: bold;">
                                                    Total Visitor Induction
                                                </p>
                                                <h4 class="font-weight: bold countclass my-0 mb-0 text-black" id="vst_total">
                                                </h4>
                                            </div>
                                            <p class="text-success mt-1 mb-0 font-13">Closure Percentage <span
                                                    class="text-success font-14" id="vst_closer">0.00</span>%
                                            </p>
                                        </div>
                                        <div class="maindash-widgets-icons text-white"
                                            style="background-color:#FFEDBF;"><i
                                                class="dashboardmetriciconfas fa fa-user-check mr-1"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col col-md-4 trng_total" style="cursor: pointer;">
                            <div class="card card-dashbaord " style="border-radius: 10px;">
                                <div class="card-body">
                                    <div class="d-flex align-items-center">
                                        <div class="flex-grow-1">
                                            <div class="media-body m-0" style="flex: 1; text-align: left;">
                                                <p class="dashboard_metric_name mb-0" style="font-weight: bold;">
                                                    Total HSE Training
                                                </p>
                                                <h4 class="font-weight: bold countclass my-0 mb-0 text-black" id="trng_total">
                                                </h4>
                                            </div>
                                            <p class="text-success mt-1 mb-0 font-13">Closure Percentage <span
                                                    class="text-success font-14" id="trng_closer">0.00</span>%
                                            </p>
                                        </div>
                                        <div class="maindash-widgets-icons text-white"
                                            style="background-color:#FFEDBF;"><i
                                                class="dashboardmetriciconfas fa fa-users mr-1"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col col-md-4 tool_total" style="cursor: pointer;">
                            <div class="card card-dashbaord " style="border-radius: 10px;">
                                <div class="card-body">
                                    <div class="d-flex align-items-center">
                                        <div class="flex-grow-1">
                                            <div class="media-body m-0" style="flex: 1; text-align: left;">
                                                <p class="dashboard_metric_name mb-0" style="font-weight: bold;">
                                                    Total Toolbox Talk Meeting
                                                </p>
                                                <h4 class="font-weight: bold countclass my-0 mb-0 text-black" id="tool_total">
                                                </h4>
                                            </div>
                                            <p class="text-success mt-1 mb-0 font-13">Closure Percentage <span
                                                    class="text-success font-14" id="tool_closer">0.00</span>%
                                            </p>
                                        </div>
                                        <div class="maindash-widgets-icons text-white"
                                            style="background-color:#FFEDBF;"><i
                                                class="dashboardmetriciconfas fa fa-bullhorn mr-1"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col col-md-4 hse_assignee_total" style="cursor: pointer;">
                            <div class="card card-dashbaord " style="border-radius: 10px;">
                                <div class="card-body">
                                    <div class="d-flex align-items-center">
                                        <div class="flex-grow-1">
                                            <div class="media-body m-0" style="flex: 1; text-align: left;">
                                                <p class="dashboard_metric_name mb-0" style="font-weight: bold;">
                                                    Total HSE Induction Assignee
                                                </p>
                                                <h4 class="font-weight: bold countclass my-0 mb-0 text-black" id="hse_assignee_total">
                                                </h4>
                                            </div>
                                            <p class="text-success mt-1 mb-0 font-13">Closure Percentage <span
                                                    class="text-success font-14" id="hse_assignee_closer">0.00</span>%
                                            </p>
                                        </div>
                                        <div class="maindash-widgets-icons text-white"
                                            style="background-color:#FFEDBF;"><i
                                                class="dashboardmetriciconfas fas fa-shield-alt mr-1"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col col-md-4 vst_assignee_total" style="cursor: pointer;">
                            <div class="card card-dashbaord " style="border-radius: 10px;">
                                <div class="card-body">
                                    <div class="d-flex align-items-center">
                                        <div class="flex-grow-1">
                                            <div class="media-body m-0" style="flex: 1; text-align: left;">
                                                <p class="dashboard_metric_name mb-0" style="font-weight: bold;">
                                                    Total Visitor Assignee
                                                </p>
                                                <h4 class="font-weight: bold countclass my-0 mb-0 text-black" id="vst_assignee_total">
                                                </h4>
                                            </div>
                                            <p class="text-success mt-1 mb-0 font-13">Closure Percentage <span
                                                    class="text-success font-14" id="vst_assignee_closer">0.00</span>%
                                            </p>
                                        </div>
                                        <div class="maindash-widgets-icons text-white"
                                            style="background-color:#FFEDBF;"><i
                                                class="dashboardmetriciconfas fas fa-user-tie mr-1"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col col-md-4 trng_assignee_total" style="cursor: pointer;">
                            <div class="card card-dashbaord " style="border-radius: 10px;">
                                <div class="card-body">
                                    <div class="d-flex align-items-center">
                                        <div class="flex-grow-1">
                                            <div class="media-body m-0" style="flex: 1; text-align: left;">
                                                <p class="dashboard_metric_name mb-0" style="font-weight: bold;">
                                                    Total HSE Training Assignee
                                                </p>
                                                <h4 class="font-weight: bold countclass my-0 mb-0 text-black" id="trng_assignee_total">
                                                </h4>
                                            </div>
                                            <p class="text-success mt-1 mb-0 font-13">Closure Percentage <span
                                                    class="text-success font-14" id="trng_assignee_closer">0.00</span>%
                                            </p>
                                        </div>
                                        <div class="maindash-widgets-icons text-white"
                                            style="background-color:#FFEDBF;"><i
                                                class="dashboardmetriciconfas fas fa-id-badge mr-1"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col col-md-4 tool_assignee_total" style="cursor: pointer;">
                            <div class="card card-dashbaord " style="border-radius: 10px;">
                                <div class="card-body">
                                    <div class="d-flex align-items-center">
                                        <div class="flex-grow-1">
                                            <div class="media-body m-0" style="flex: 1; text-align: left;">
                                                <p class="dashboard_metric_name mb-0" style="font-weight: bold;">
                                                    Total Toolbox Talk Assignee
                                                </p>
                                                <h4 class="font-weight: bold countclass my-0 mb-0 text-black" id="tool_assignee_total">
                                                </h4>
                                            </div>
                                            <p class="text-success mt-1 mb-0 font-13">Closure Percentage <span
                                                    class="text-success font-14" id="tool_assignee_closer">0.00</span>%
                                            </p>
                                        </div>
                                        <div class="maindash-widgets-icons text-white"
                                            style="background-color:#FFEDBF;"><i
                                                class="dashboardmetriciconfas  fas fa-award mr-1"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>


                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-md-8 mb-3">
                <div class="card radius-10 card-8-gradient">
                    <div class="card-header">
                        <h5 class="card-title">HSE Induction Report - Based on Months</h5>
                    </div>
                    <div class="card-body" id="inductionChart"></div>
                </div>
            </div>

            <div class="col-md-4 mb-3">
                <div class="card radius-10 card-8-gradient">
                    <div class="card-header">
                        <h5 class="card-title">HSE Induction - Based on Status</h5>
                    </div>
                    <div class="card-body" id="hseStatus"></div>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-md-8 mb-3">
                <div class="card radius-10 card-8-gradient">
                    <div class="card-header">
                        <h5 class="card-title">Visitor Induction Report - Based on Months</h5>
                    </div>
                    <div class="card-body" id="Visitorchart"></div>
                </div>
            </div>

            <div class="col-md-4 mb-3">
                <div class="card radius-10 card-8-gradient">
                    <div class="card-header">
                        <h5 class="card-title">Visitor Induction - Based on Status</h5>
                    </div>
                    <div class="card-body" id="visitorStatus"></div>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-md-8 mb-3">
                <div class="card radius-10 card-8-gradient">
                    <div class="card-header">
                        <h5 class="card-title">HSE Training Report - Based on Months</h5>
                    </div>
                    <div class="card-body" id="trainingchart"></div>
                </div>
            </div>

            <div class="col-md-4 mb-3">
                <div class="card radius-10 card-8-gradient">
                    <div class="card-header">
                        <h5 class="card-title">HSE Training - Based on Status</h5>
                    </div>
                    <div class="card-body" id="trainingstatus"></div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-md-8 mb-3">
                <div class="card radius-10 card-8-gradient">
                    <div class="card-header">
                        <h5 class="card-title">Toolbox Talk Meeting Report - Based on Months</h5>
                    </div>
                    <div class="card-body" id="toolchart"></div>
                </div>
            </div>

            <div class="col-md-4 mb-3">
                <div class="card radius-10 card-8-gradient">
                    <div class="card-header">
                        <h5 class="card-title">Toolbox Talk Meeting - Based on Status</h5>
                    </div>
                    <div class="card-body" id="toolstatus"></div>
                </div>
            </div>
        </div>

        <div class="row align-items-stretch">
            <div class="col-md-12 mb-3">
                <div class="card radius-10 card-8-gradient">
                    <div class="card-header">
                        <h5 class="card-title">Training Calendar</h5>
                    </div>
                    <div class="card-body" id="trainingCalender"></div>
                </div>
            </div>
        </div>

    </div>



</div>

<?php $__env->stopSection(); ?>

<?php $__env->startPush('script'); ?>
<script type="text/javascript">
    $(document).ready(function() {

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

        InductionDisplayDashboardCount();
        VisitorDisplayDashboardCount();
        TrainingDisplayDashboardCount();
        ToolDisplayDashboardCount();
        HseAssigneeDashboardCount();
        VisitorAssigneeDashboardCount();
        TrainingAssigneeDashboardCount();
        ToolAssigneeDashboardCount();
        DisplayInductionMonthCount();
        DisplayInductionStatusCount();
        DisplayVisitorMonthCount();
        DisplayVisitorStatusCount();
        DisplayTrainingMonthCount();
        DisplayTrainingStatusCount();
        DisplayToolonthCount();
        DisplayToolBoxStatusCount();
        DisplayTrainingCalendar();

    });


    function filterDashboard() {

        let company_id = $("#company_id").val();
        let location_id = $("#location_id").val();
        let department_id = $('#department_id').val();
        let unit_id = $('#unit_id').val();
        let start_date = $('#start_date').val();
        let end_date = $('#end_date').val();

        // Observation
        InductionDisplayDashboardCount(company_id, location_id, unit_id, department_id, start_date, end_date);
        VisitorDisplayDashboardCount(company_id, location_id, unit_id, department_id, start_date, end_date);
        TrainingDisplayDashboardCount(company_id, location_id, unit_id, department_id, start_date, end_date);
        ToolDisplayDashboardCount(company_id, location_id, unit_id, department_id, start_date, end_date);
        HseAssigneeDashboardCount(company_id, location_id, unit_id, department_id, start_date, end_date);
        VisitorAssigneeDashboardCount(company_id, location_id, unit_id, department_id, start_date, end_date);
        TrainingAssigneeDashboardCount(company_id, location_id, unit_id, department_id, start_date, end_date);
        ToolAssigneeDashboardCount(company_id, location_id, unit_id, department_id, start_date, end_date);
        DisplayInductionMonthCount(company_id, location_id, unit_id, department_id, start_date, end_date);
        DisplayInductionStatusCount(company_id, location_id, unit_id, department_id, start_date, end_date);
        DisplayVisitorMonthCount(company_id, location_id, unit_id, department_id, start_date, end_date);
        DisplayVisitorStatusCount(company_id, location_id, unit_id, department_id, start_date, end_date);
        DisplayTrainingMonthCount(company_id, location_id, unit_id, department_id, start_date, end_date);
        DisplayTrainingStatusCount(company_id, location_id, unit_id, department_id, start_date, end_date);
        DisplayToolonthCount(company_id, location_id, unit_id, department_id, start_date, end_date);
        DisplayToolBoxStatusCount(company_id, location_id, unit_id, department_id, start_date, end_date);
        DisplayTrainingCalendar(company_id, location_id, unit_id, department_id, start_date, end_date);

    }


    function InductionDisplayDashboardCount(company_id = "", location_id = "", unit_id = "", department_id = "", start_date = "", end_date = "") {

        var url = "<?php echo e(admin_url('trng/hse/inductionCount')); ?>";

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

                if (response.inductionCount) {

                    var StatusData = response.inductionCount;

                    var total = parseInt(StatusData['induction_total']) || 0;
                    var percentage = parseFloat(StatusData['induction_percentage']) || 0;

                    $('#induction_total').html(total);
                    $('#induc_closure').html(percentage.toFixed(2));
                }
            },
            error: function(xhr, status, error) {
                console.error("Error fetching data: ", error);
            }
        });
    }

    function VisitorDisplayDashboardCount(company_id = "", location_id = "", unit_id = "", department_id = "", start_date = "", end_date = "") {

        var url = "<?php echo e(admin_url('trng/visitor/visitorCount')); ?>";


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


                if (response.visitorCount) {

                    var StatusData = response.visitorCount;

                    var total = parseInt(StatusData['vst_total']) || 0;
                    var percentage = parseFloat(StatusData['vst_percentage']) || 0;

                    $('#vst_total').html(total);
                    $('#vst_closer').html(percentage.toFixed(2));
                }
            },
            error: function(xhr, status, error) {
                console.error("Error fetching data: ", error);
            }
        });
    }

    function TrainingDisplayDashboardCount(company_id = "", location_id = "", unit_id = "", department_id = "", start_date = "", end_date = "") {

        var url = "<?php echo e(admin_url('trng/training/trainingCount')); ?>";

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


                if (response.trainingCount) {

                    var StatusData = response.trainingCount;

                    var total = parseInt(StatusData['tr_total']) || 0;
                    var percentage = parseFloat(StatusData['tr_percentage']) || 0;

                    $('#trng_total').html(total);
                    $('#trng_closer').html(percentage.toFixed(2));
                }
            },
            error: function(xhr, status, error) {
                console.error("Error fetching data: ", error);
            }
        });
    }

    function ToolDisplayDashboardCount(company_id = "", location_id = "", unit_id = "", department_id = "", start_date = "", end_date = "") {

        var url = "<?php echo e(admin_url('trng/tool/toolCount')); ?>";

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


                if (response.toolCount) {
                    console.log(response);

                    var StatusData = response.toolCount;

                    var total = parseInt(StatusData['tr_total']) || 0;
                    var percentage = parseFloat(StatusData['tr_percentage']) || 0;

                    $('#tool_total').html(total);
                    $('#tool_closer').html(percentage.toFixed(2));
                }
            },
            error: function(xhr, status, error) {
                console.error("Error fetching data: ", error);
            }
        });
    }

    function HseAssigneeDashboardCount(company_id = "", location_id = "", unit_id = "", department_id = "", start_date = "", end_date = "") {

        var url = "<?php echo e(admin_url('trng/hse/assigneeCount')); ?>";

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


                if (response.AssigneeCount) {
                    console.log(response);

                    var StatusData = response.AssigneeCount;

                    var total = parseInt(StatusData['induction_assignee_total']) || 0;
                    var percentage = parseFloat(StatusData['induction_assignee_percentage']) || 0;

                    $('#hse_assignee_total').html(total);
                    $('#hse_assignee_closer').html(percentage.toFixed(2));
                }
            },
            error: function(xhr, status, error) {
                console.error("Error fetching data: ", error);
            }
        });
    }

    function VisitorAssigneeDashboardCount(company_id = "", location_id = "", unit_id = "", department_id = "", start_date = "", end_date = "") {

        var url = "<?php echo e(admin_url('trng/visitor/assigneeCount')); ?>";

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


                if (response.visitorAssigneeCount) {

                    var StatusData = response.visitorAssigneeCount;

                    var total = parseInt(StatusData['visitor_assignee_total']) || 0;
                    var percentage = parseFloat(StatusData['visitor_assignee_percentage']) || 0;

                    $('#vst_assignee_total').html(total);
                    $('#vst_assignee_closer').html(percentage.toFixed(2));
                }
            },
            error: function(xhr, status, error) {
                console.log("Status:", status);
                console.log("Error:", error);
                console.log("Response Text:", xhr.responseText);
            }

        });
    }

    function TrainingAssigneeDashboardCount(company_id = "", location_id = "", unit_id = "", department_id = "", start_date = "", end_date = "") {

        var url = "<?php echo e(admin_url('trng/training/assigneeCount')); ?>";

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


                if (response.trngAssigneeCount) {

                    var StatusData = response.trngAssigneeCount;

                    var total = parseInt(StatusData['trng_assignee_total']) || 0;
                    var percentage = parseFloat(StatusData['trng_assignee_percentage']) || 0;

                    $('#trng_assignee_total').html(total);
                    $('#trng_assignee_closer').html(percentage.toFixed(2));
                }
            },
            error: function(xhr, status, error) {
                console.log("Status:", status);
                console.log("Error:", error);
                console.log("Response Text:", xhr.responseText);
            }

        });
    }

    function ToolAssigneeDashboardCount(company_id = "", location_id = "", unit_id = "", department_id = "", start_date = "", end_date = "") {

        var url = "<?php echo e(admin_url('trng/tool/assigneeCount')); ?>";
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


                if (response.toolAssigneeCount) {

                    var StatusData = response.toolAssigneeCount;

                    var total = parseInt(StatusData['tool_assignee_total']) || 0;
                    var percentage = parseFloat(StatusData['tool_assignee_percentage']) || 0;

                    $('#tool_assignee_total').html(total);
                    $('#tool_assignee_closer').html(percentage.toFixed(2));
                }
            },
            error: function(xhr, status, error) {
                console.log("Status:", status);
                console.log("Error:", error);
                console.log("Response Text:", xhr.responseText);
            }

        });
    }


    let inductionMonthChart = null;

    function DisplayInductionMonthCount(company_id = "", location_id = "", unit_id = "", department_id = "", start_date = "", end_date = "") {

        var url = "<?php echo e(admin_url('trng/hse/inductionMonthCount')); ?>";
        $('#inductionChart').html('');

        if (inductionMonthChart) {
            inductionMonthChart.destroy();
            inductionMonthChart = null;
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
                end_date: end_date
            },
            dataType: 'json',
            success: function(formattedData) {
                if (
                    !formattedData ||
                    !formattedData.series ||
                    formattedData.series[0].data.every(v => v === 0)
                ) {
                    $('#inductionChart').html(`
                    <div class="d-flex justify-content-center align-items-center h-100 text-danger fw-bold">
                        No Data Found
                    </div>
                `);
                    return;
                }

                inductionMonthChart = new ApexCharts(
                    document.querySelector("#inductionChart"), {
                        chart: {
                            type: 'bar',
                            height: 350,
                            stacked: true,
                            toolbar: {
                                show: true
                            },
                            events: {
                                dataPointSelection: function(event, chartContext, config) {
                                    var index = config.dataPointIndex;
                                    if (index < 0) return;

                                    var months = formattedData.months || [];
                                    var counts = formattedData.series[0].data || [];

                                    if (!months[index] || counts[index] === 0) return;

                                    let params = new URLSearchParams({
                                        month: months[index],
                                        company_id: company_id,
                                        location_id: location_id,
                                        unit_id: unit_id,
                                        department_id: department_id,
                                        dashboard_start_date: start_date,
                                        dashboard_end_date: end_date,
                                        draft: 1,

                                    });

                                    window.location.href =
                                        "<?php echo e(admin_url('trng/hse/list')); ?>?" + params.toString();

                                }
                            }
                        },
                        series: formattedData.series,
                        xaxis: {
                            categories: formattedData.categories
                        },
                        plotOptions: {
                            bar: {
                                borderRadius: 4,
                                horizontal: false
                            }
                        },
                        legend: {
                            position: 'bottom',
                            horizontalAlign: 'center'
                        },
                        colors: ['hsl(273, 88%, 38%)', '#7dbb7f', '#53c1be', '#ffd966', '#4a90e2', '#eb2f96', '#b6d7a8', '#f4cccc', '#a2c4c9', '#e06666'],
                        dataLabels: {
                            enabled: false
                        },
                        tooltip: {
                            y: {
                                formatter: val => val + "HSE Induction"
                            }
                        }
                    }
                );

                inductionMonthChart.render();
            },
            error: function(xhr, status, error) {
                console.error("AJAX error:", xhr.status, xhr.responseText);
                $('#inductionChart').html("<div class='no-data'>Failed to load data</div>");
            }
        });
    }

    let InductionStatusChart = null;

    function DisplayInductionStatusCount(
        company_id = "",
        location_id = "",
        unit_id = "",
        department_id = "",
        start_date = "",
        end_date = ""
    ) {

        $('#hseStatus').html('');

        if (InductionStatusChart) {
            InductionStatusChart.destroy();
            InductionStatusChart = null;
        }

        var url = "<?php echo e(admin_url('trng/hse/inductionstatus')); ?>";

        $.ajax({
            type: 'GET',
            url: url,
            data: {
                company_id,
                location_id,
                unit_id,
                department_id,
                start_date,
                end_date
            },
            dataType: 'json',
            success: function(formattedData) {

                if (!formattedData ||
                    !formattedData.series ||
                    formattedData.series.length === 0 ||
                    formattedData.series.every(v => v === 0)) {

                    $('#hseStatus').html(`
                    <div class="d-flex justify-content-center align-items-center h-100 text-danger fw-bold">
                        No Data Found
                    </div>
                `);
                    return;
                }

                InductionStatusChart = new ApexCharts(
                    document.querySelector("#hseStatus"), {
                        chart: {
                            type: 'pie',
                            height: 350,
                            toolbar: {
                                show: true
                            },
                            events: {
                                dataPointSelection: function(event, chartContext, config) {

                                    var index = config.dataPointIndex;
                                    if (index < 0) return;

                                    var statusArray = formattedData.statusKeys || [];
                                    var seriesArray = formattedData.series || [];

                                    if (!statusArray[index] || seriesArray[index] === 0) return;

                                    let params = new URLSearchParams({
                                        dashboard_status: statusArray[index], // numeric value
                                        company_id,
                                        location_id,
                                        unit_id,
                                        department_id,
                                        dashboard_start_date: start_date,
                                        dashboard_end_date: end_date,
                                        draft: 1,

                                    });

                                    window.location.href =
                                        "<?php echo e(admin_url('trng/hse/list')); ?>?" + params.toString();
                                }
                            }

                        },
                        labels: formattedData.labels,
                        series: formattedData.series,
                        plotOptions: {
                            pie: {
                                expandOnClick: false
                            }
                        },
                        legend: {
                            position: 'bottom',
                            horizontalAlign: 'center',
                            fontSize: '12px'
                        },
                        dataLabels: {
                            enabled: true
                        },
                        tooltip: {
                            y: {
                                formatter: val => val + "Hse Induction(s)"
                            }
                        }
                    }
                );

                InductionStatusChart.render();
            },
            error: function(xhr) {
                console.error("AJAX error:", xhr.status, xhr.responseText);
                $('#hseStatus').html("<div class='no-data'>Failed to load data</div>");
            }
        });
    }

    let visitorMonthChart = null;

    function DisplayVisitorMonthCount(company_id = "", location_id = "", unit_id = "", department_id = "", start_date = "", end_date = "") {

        var url = "<?php echo e(admin_url('trng/visitor/visitorMonthCount')); ?>";
        $('#Visitorchart').html('');

        if (visitorMonthChart) {
            visitorMonthChart.destroy();
            visitorMonthChart = null;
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
                end_date: end_date
            },
            dataType: 'json',
            success: function(formattedData) {
                if (
                    !formattedData ||
                    !formattedData.series ||
                    formattedData.series[0].data.every(v => v === 0)
                ) {
                    $('#Visitorchart').html(`
                    <div class="d-flex justify-content-center align-items-center h-100 text-danger fw-bold">
                        No Data Found
                    </div>
                `);
                    return;
                }

                visitorMonthChart = new ApexCharts(
                    document.querySelector("#Visitorchart"), {
                        chart: {
                            type: 'bar',
                            height: 350,
                            stacked: true,
                            toolbar: {
                                show: true
                            },
                            events: {
                                dataPointSelection: function(event, chartContext, config) {
                                    var index = config.dataPointIndex;
                                    if (index < 0) return;

                                    var months = formattedData.months || [];
                                    var counts = formattedData.series[0].data || [];

                                    if (!months[index] || counts[index] === 0) return;

                                    let params = new URLSearchParams({
                                        month: months[index],
                                        company_id: company_id,
                                        location_id: location_id,
                                        unit_id: unit_id,
                                        department_id: department_id,
                                        dashboard_start_date: start_date,
                                        dashboard_end_date: end_date,
                                        draft: 1,
                                    });

                                    window.location.href =
                                        "<?php echo e(admin_url('trng/visitor/list')); ?>?" + params.toString();

                                }
                            }
                        },
                        series: formattedData.series,
                        xaxis: {
                            categories: formattedData.categories
                        },
                        plotOptions: {
                            bar: {
                                borderRadius: 4,
                                horizontal: false
                            }
                        },
                        legend: {
                            position: 'bottom',
                            horizontalAlign: 'center'
                        },
                        colors: ['hsl(0, 90%, 48%)', '#7dbb7f', '#53c1be', '#ffd966', '#4a90e2', '#eb2f96', '#b6d7a8', '#f4cccc', '#a2c4c9', '#e06666'],
                        dataLabels: {
                            enabled: false
                        },
                        tooltip: {
                            y: {
                                formatter: val => val + "Visitor Induction"
                            }
                        }
                    }
                );

                visitorMonthChart.render();
            },
            error: function(xhr, status, error) {
                console.error("AJAX error:", xhr.status, xhr.responseText);
                $('#Visitorchart').html("<div class='no-data'>Failed to load data</div>");
            }
        });
    }

    let VisitorStatusChart = null;

    function DisplayVisitorStatusCount(
        company_id = "",
        location_id = "",
        unit_id = "",
        department_id = "",
        start_date = "",
        end_date = ""
    ) {

        $('#visitorStatus').html('');

        if (VisitorStatusChart) {
            VisitorStatusChart.destroy();
            VisitorStatusChart = null;
        }

        var url = "<?php echo e(admin_url('trng/visitor/visitorstatus')); ?>";

        $.ajax({
            type: 'GET',
            url: url,
            data: {
                company_id,
                location_id,
                unit_id,
                department_id,
                start_date,
                end_date
            },
            dataType: 'json',
            success: function(formattedData) {

                if (!formattedData ||
                    !formattedData.series ||
                    formattedData.series.length === 0 ||
                    formattedData.series.every(v => v === 0)) {

                    $('#visitorStatus').html(`
                    <div class="d-flex justify-content-center align-items-center h-100 text-danger fw-bold">
                        No Data Found
                    </div>
                `);
                    return;
                }

                VisitorStatusChart = new ApexCharts(
                    document.querySelector("#visitorStatus"), {
                        chart: {
                            type: 'pie',
                            height: 350,
                            toolbar: {
                                show: true
                            },
                            events: {
                                dataPointSelection: function(event, chartContext, config) {

                                    var index = config.dataPointIndex;
                                    if (index < 0) return;

                                    var statusArray = formattedData.statusKeys || [];
                                    var seriesArray = formattedData.series || [];

                                    if (!statusArray[index] || seriesArray[index] === 0) return;

                                    let params = new URLSearchParams({
                                        dashboard_status: statusArray[index],
                                        company_id,
                                        location_id,
                                        unit_id,
                                        department_id,
                                        dashboard_start_date: start_date,
                                        dashboard_end_date: end_date,
                                        draft: 1,

                                    });

                                    window.location.href =
                                        "<?php echo e(admin_url('trng/visitor/list')); ?>?" + params.toString();
                                }
                            }

                        },
                        labels: formattedData.labels,
                        series: formattedData.series,
                        colors: [
                            '#ffc107',
                            '#e90c3c',
                            '#78ca1b',
                            '#28a745',
                            '#fd7e14',
                            '#dc3545'
                        ],
                        plotOptions: {
                            pie: {
                                expandOnClick: false
                            }
                        },
                        legend: {
                            position: 'bottom',
                            horizontalAlign: 'center',
                            fontSize: '12px'
                        },
                        dataLabels: {
                            enabled: true
                        },
                        tooltip: {
                            y: {
                                formatter: val => val + "Visitor Induction(s)"
                            }
                        }
                    }
                );

                VisitorStatusChart.render();
            },
            error: function(xhr) {
                console.error("AJAX error:", xhr.status, xhr.responseText);
                $('#hseStatus').html("<div class='no-data'>Failed to load data</div>");
            }
        });
    }

    let TrainingMonthChart = null;

    function DisplayTrainingMonthCount(company_id = "", location_id = "", unit_id = "", department_id = "", start_date = "", end_date = "") {

        var url = "<?php echo e(admin_url('trng/training/trainingMonthCount')); ?>";

        $('#trainingchart').html('');

        if (TrainingMonthChart) {
            TrainingMonthChart.destroy();
            TrainingMonthChart = null;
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
                end_date: end_date
            },
            dataType: 'json',
            success: function(formattedData) {
                if (
                    !formattedData ||
                    !formattedData.series ||
                    formattedData.series[0].data.every(v => v === 0)
                ) {
                    $('#trainingchart').html(`
                    <div class="d-flex justify-content-center align-items-center h-100 text-danger fw-bold">
                        No Data Found
                    </div>
                `);
                    return;
                }

                TrainingMonthChart = new ApexCharts(
                    document.querySelector("#trainingchart"), {
                        chart: {
                            type: 'bar',
                            height: 350,
                            stacked: true,
                            toolbar: {
                                show: true
                            },
                            events: {
                                dataPointSelection: function(event, chartContext, config) {
                                    var index = config.dataPointIndex;
                                    if (index < 0) return;

                                    var months = formattedData.months || [];
                                    var counts = formattedData.series[0].data || [];

                                    if (!months[index] || counts[index] === 0) return;

                                    let params = new URLSearchParams({
                                        month: months[index],
                                        company_id: company_id,
                                        location_id: location_id,
                                        unit_id: unit_id,
                                        department_id: department_id,
                                        dashboard_start_date: start_date,
                                        dashboard_end_date: end_date,
                                        draft: 1,

                                    });

                                    window.location.href =
                                        "<?php echo e(admin_url('trng/training/list')); ?>?" + params.toString();

                                }
                            }
                        },
                        series: formattedData.series,
                        xaxis: {
                            categories: formattedData.categories
                        },
                        plotOptions: {
                            bar: {
                                borderRadius: 4,
                                horizontal: false
                            }
                        },
                        legend: {
                            position: 'bottom',
                            horizontalAlign: 'center'
                        },
                        colors: ['hsl(345, 88%, 38%)', '#7dbb7f', '#53c1be', '#ffd966', '#4a90e2', '#eb2f96', '#b6d7a8', '#f4cccc', '#a2c4c9', '#e06666'],
                        dataLabels: {
                            enabled: false
                        },
                        tooltip: {
                            y: {
                                formatter: val => val + "HSE Training"
                            }
                        }
                    }
                );

                TrainingMonthChart.render();
            },
            error: function(xhr, status, error) {
                console.error("AJAX error:", xhr.status, xhr.responseText);
                $('#trainingchart').html("<div class='no-data'>Failed to load data</div>");
            }
        });
    }
    let ToolMonthChart = null;

    function DisplayToolonthCount(company_id = "", location_id = "", unit_id = "", department_id = "", start_date = "", end_date = "") {

        var url = "<?php echo e(admin_url('trng/tool/toolMonthCount')); ?>";

        $('#toolchart').html('');

        if (ToolMonthChart) {
            ToolMonthChart.destroy();
            ToolMonthChart = null;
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
                end_date: end_date
            },
            dataType: 'json',
            success: function(formattedData) {
                if (
                    !formattedData ||
                    !formattedData.series ||
                    formattedData.series[0].data.every(v => v === 0)
                ) {
                    $('#toolchart').html(`
                    <div class="d-flex justify-content-center align-items-center h-100 text-danger fw-bold">
                        No Data Found
                    </div>
                `);
                    return;
                }

                ToolMonthChart = new ApexCharts(
                    document.querySelector("#toolchart"), {
                        chart: {
                            type: 'bar',
                            height: 375,
                            stacked: true,
                            toolbar: {
                                show: true
                            },
                            events: {
                                dataPointSelection: function(event, chartContext, config) {
                                    var index = config.dataPointIndex;
                                    if (index < 0) return;

                                    var months = formattedData.months || [];
                                    var counts = formattedData.series[0].data || [];

                                    if (!months[index] || counts[index] === 0) return;

                                    let params = new URLSearchParams({
                                        month: months[index],
                                        company_id: company_id,
                                        location_id: location_id,
                                        unit_id: unit_id,
                                        department_id: department_id,
                                        dashboard_start_date: start_date,
                                        dashboard_end_date: end_date,
                                        draft: 1,

                                    });

                                    window.location.href =
                                        "<?php echo e(admin_url('trng/tool/list')); ?>?" + params.toString();

                                }
                            }
                        },
                        series: formattedData.series,
                        xaxis: {
                            categories: formattedData.categories
                        },
                        plotOptions: {
                            bar: {
                                borderRadius: 4,
                                horizontal: false
                            }
                        },
                        legend: {
                            position: 'bottom',
                            horizontalAlign: 'center'
                        },
                        colors: ['hsl(345, 12%, 26%)', '#7dbb7f', '#53c1be', '#ffd966', '#4a90e2', '#eb2f96', '#b6d7a8', '#f4cccc', '#a2c4c9', '#e06666'],
                        dataLabels: {
                            enabled: false
                        },
                        tooltip: {
                            y: {
                                formatter: val => val + "Toolbox Talk Meeting"
                            }
                        }
                    }
                );

                ToolMonthChart.render();
            },
            error: function(xhr, status, error) {
                console.error("AJAX error:", xhr.status, xhr.responseText);
                $('#toolchart').html("<div class='no-data'>Failed to load data</div>");
            }
        });
    }

    let TrainingStatusChart = null;

    function DisplayTrainingStatusCount(
        company_id = "",
        location_id = "",
        unit_id = "",
        department_id = "",
        start_date = "",
        end_date = ""
    ) {

        $('#trainingstatus').html('');

        if (TrainingStatusChart) {
            TrainingStatusChart.destroy();
            TrainingStatusChart = null;
        }

        var url = "<?php echo e(admin_url('trng/training/trainingstatus')); ?>";

        $.ajax({
            type: 'GET',
            url: url,
            data: {
                company_id,
                location_id,
                unit_id,
                department_id,
                start_date,
                end_date
            },
            dataType: 'json',
            success: function(formattedData) {

                if (!formattedData ||
                    !formattedData.series ||
                    formattedData.series.length === 0 ||
                    formattedData.series.every(v => v === 0)) {

                    $('#trainingstatus').html(`
                    <div class="d-flex justify-content-center align-items-center h-100 text-danger fw-bold">
                        No Data Found
                    </div>
                `);
                    return;
                }

                TrainingStatusChart = new ApexCharts(
                    document.querySelector("#trainingstatus"), {
                        chart: {
                            type: 'pie',
                            height: 350,
                            toolbar: {
                                show: true
                            },
                            events: {
                                dataPointSelection: function(event, chartContext, config) {

                                    var index = config.dataPointIndex;
                                    if (index < 0) return;

                                    var statusArray = formattedData.statusKeys || [];
                                    var seriesArray = formattedData.series || [];

                                    if (!statusArray[index] || seriesArray[index] === 0) return;

                                    let params = new URLSearchParams({
                                        dashboard_status: statusArray[index], // numeric value
                                        company_id,
                                        location_id,
                                        unit_id,
                                        department_id,
                                        dashboard_start_date: start_date,
                                        dashboard_end_date: end_date,
                                        draft: 1,

                                    });

                                    window.location.href =
                                        "<?php echo e(admin_url('trng/training/list')); ?>?" + params.toString();
                                }
                            }

                        },
                        labels: formattedData.labels,
                        series: formattedData.series,
                        colors: [
                            '#fd0b0b',
                            '#da8295',
                            '#1bcaca',
                            '#305538',
                            '#fd2414',
                            '#b65660'
                        ],
                        plotOptions: {
                            pie: {
                                expandOnClick: false
                            }
                        },
                        legend: {
                            position: 'bottom',
                            horizontalAlign: 'center',
                            fontSize: '12px'
                        },
                        dataLabels: {
                            enabled: true
                        },
                        tooltip: {
                            y: {
                                formatter: val => val + "Hse Training(s)"
                            }
                        }
                    }
                );

                TrainingStatusChart.render();
            },
            error: function(xhr) {
                console.error("AJAX error:", xhr.status, xhr.responseText);
                $('#trainingstatus').html("<div class='no-data'>Failed to load data</div>");
            }
        });
    }
    let ToolStatusChart = null;

    function DisplayToolBoxStatusCount(
        company_id = "",
        location_id = "",
        unit_id = "",
        department_id = "",
        start_date = "",
        end_date = ""
    ) {

        $('#toolstatus').html('');

        if (ToolStatusChart) {
            ToolStatusChart.destroy();
            ToolStatusChart = null;
        }

        var url = "<?php echo e(admin_url('trng/tool/toolstatus')); ?>";

        $.ajax({
            type: 'GET',
            url: url,
            data: {
                company_id,
                location_id,
                unit_id,
                department_id,
                start_date,
                end_date
            },
            dataType: 'json',
            success: function(formattedData) {
                console.log(formattedData)

                if (!formattedData ||
                    !formattedData.series ||
                    formattedData.series.length === 0 ||
                    formattedData.series.every(v => v === 0)) {

                    $('#toolstatus').html(`
                    <div class="d-flex justify-content-center align-items-center h-100 text-danger fw-bold">
                        No Data Found
                    </div>
                `);
                    return;
                }

                ToolStatusChart = new ApexCharts(
                    document.querySelector("#toolstatus"), {
                        chart: {
                            type: 'pie',
                            height: 350,
                            toolbar: {
                                show: true
                            },
                            events: {
                                dataPointSelection: function(event, chartContext, config) {

                                    var index = config.dataPointIndex;
                                    if (index < 0) return;

                                    var statusArray = formattedData.statusKeys || [];
                                    var seriesArray = formattedData.series || [];

                                    if (!statusArray[index] || seriesArray[index] === 0) return;

                                    let params = new URLSearchParams({
                                        dashboard_status: statusArray[index], // numeric value
                                        company_id,
                                        location_id,
                                        unit_id,
                                        department_id,
                                        dashboard_start_date: start_date,
                                        dashboard_end_date: end_date,
                                        draft: 1,

                                    });

                                    window.location.href =
                                        "<?php echo e(admin_url('trng/tool/list')); ?>?" + params.toString();
                                }
                            }

                        },
                        labels: formattedData.labels,
                        series: formattedData.series,
                        colors: [
                            '#fd0b0b62',
                            '#da8295',
                            '#7e9e9e',
                            '#01f135',
                            '#d31204',
                            '#560061'
                        ],
                        plotOptions: {
                            pie: {
                                expandOnClick: false
                            }
                        },
                        legend: {
                            position: 'bottom',
                            horizontalAlign: 'center',
                            fontSize: '12px'
                        },
                        dataLabels: {
                            enabled: true
                        },
                        tooltip: {
                            y: {
                                formatter: val => val + "Toolbox Talk Meetings(s)"
                            }
                        }
                    }
                );

                ToolStatusChart.render();
            },
            error: function(xhr) {
                console.error("AJAX error:", xhr.status, xhr.responseText);
                $('#toolstatus').html("<div class='no-data'>Failed to load data</div>");
            }
        });
    }

    var trainingCalender = null;

    function DisplayTrainingCalendar(company_id = "", location_id = "", unit_id = "", department_id = "",
        start_date = "", end_date = "") {

        var url = "<?php echo e(admin_url('trng/dashboard/TrainingCalendar')); ?>";

        $('#trainingCalender').html('');

        if (trainingCalender) {
            trainingCalender.destroy();
            trainingCalender = null;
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
            success: function(events) {

                if (!events || events.length === 0) {
                    $('#trainingCalender').html(`
                    <div class="d-flex justify-content-center align-items-center h-100 text-danger fw-bold">
                        No Data Found
                    </div>
                `);
                    return;
                }

                trainingCalender = new FullCalendar.Calendar(
                    document.getElementById('trainingCalender'), {
                        initialView: 'dayGridMonth',
                        height: 'auto', // 👈 KEY
                        expandRows: true, // fill available space
                        contentHeight: 'auto', // no internal scroll
                        aspectRatio: 1.8, // optional: controls height/width ratio
                        headerToolbar: {
                            left: 'prev,next today',
                            center: 'title',
                            right: ''
                        },
                        events: events,
                        eventClick: function(info) {
                            info.jsEvent.preventDefault();
                            let clickedDate = info.event.startStr;

                            let params = new URLSearchParams({
                                calendar_date: clickedDate,
                                company: company_id,
                                location: location_id,
                                unit: unit_id,
                                department: department_id,
                                start_date: start_date,
                                end_date: end_date,
                                draft: 1,

                            });

                            window.location.href = info.event.url;

                        }
                    }
                );

                trainingCalender.render();
            },
            error: function(xhr) {
                console.error("Calendar error:", xhr.responseText);
                $('#trainingCalender').html(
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



    $('#formsearch').submit(function(e) {
        e.preventDefault();
        filterDashboard();
    });


    $(document).on('click', '#resetform', function() {

        $('#formsearch')[0].reset();

        $('.select2').val(null).trigger('change');

        $('#start_date').datepicker('update', '');
        $('#end_date').datepicker('update', '');

        table.draw();
    });



    function cardRedirectUrl(url) {

        let company_id = $('#company_id').val();
        let unit_id = $('#unit_id').val();
        let department_id = $('#department_id').val();
        let location_id = $('#location_id').val();
        let start_date = $('#start_date').val();
        let end_date = $('#end_date').val();
        let draft = 1;
        let token = $('meta[name="csrf-token"]').attr('content');

        let form = $('<form>', {
            method: 'POST',
            action: url
        });

        form.append('<input type="hidden" name="_token" value="' + token + '">');
        form.append('<input type="hidden" name="company_id" value="' + company_id + '">');
        form.append('<input type="hidden" name="location_id" value="' + location_id + '">');
        form.append('<input type="hidden" name="department_id" value="' + department_id + '">');
        form.append('<input type="hidden" name="unit_id" value="' + unit_id + '">');
        form.append('<input type="hidden" name="dashboard_start_date" value="' + start_date + '">');
        form.append('<input type="hidden" name="dashboard_end_date" value="' + end_date + '">');
        form.append('<input type="hidden" name="draft" value="' + draft + '">');

        $('body').append(form);
        form.submit();
    }


    function redirectchartUrl(chart_type, id, url, inspection_type = null) {
        let company_id = $('#company_id').val();
        let unit_id = $('#unit_id').val();
        let department_id = $('#department_id').val();
        let location_id = $('#location_id').val();
        let form = $('<form>', {
            method: 'POST',
            action: url,
        });

        form.append($('<input>', {
            type: 'hidden',
            name: '_token',
            value: "<?php echo e(csrf_token()); ?>"
        }));

        form.append($('<input>', {
            type: 'hidden',
            name: chart_type,
            value: id
        }));

        form.append($('<input>', {
            type: 'hidden',
            name: 'company_id',
            value: company_id
        }));
        form.append($('<input>', {
            type: 'hidden',
            name: 'location_id',
            value: location_id
        }));
        form.append($('<input>', {
            type: 'hidden',
            name: 'department_id',
            value: department_id
        }));
        form.append($('<input>', {
            type: 'hidden',
            name: 'unit_id',
            value: unit_id
        }));
        form.append($('<input>', {
            type: 'hidden',
            name: 'type_id',
            value: type_id
        }));


        $('body').append(form);
        form.submit();
    }


    $('.induction_total').on('click', function() {
        var url = "<?php echo e(admin_url('trng/hse/list')); ?>";
        cardRedirectUrl(url);
    });

    $('.vst_total').on('click', function() {
        var url = "<?php echo e(admin_url('trng/visitor/list')); ?>";
        cardRedirectUrl(url);
    });

    $('.trng_total').on('click', function() {
        var url = "<?php echo e(admin_url('trng/training/list')); ?>";
        cardRedirectUrl(url);
    });

    $('.tool_total').on('click', function() {
        var url = "<?php echo e(admin_url('trng/tool/list')); ?>";
        cardRedirectUrl(url);
    });
    $('.hse_assignee_total').on('click', function() {
        var url = "<?php echo e(admin_url('trng/hse/assignlist')); ?>";
        cardRedirectUrl(url);
    });
    $('.vst_assignee_total').on('click', function() {
        var url = "<?php echo e(admin_url('trng/visitor/assignee/list')); ?>";
        cardRedirectUrl(url);
    });
    $('.trng_assignee_total').on('click', function() {
        var url = "<?php echo e(admin_url('trng/training/assigneelist')); ?>";
        cardRedirectUrl(url);
    });
    $('.tool_assignee_total').on('click', function() {
        var url = "<?php echo e(admin_url('trng/tool/assigneelist')); ?>";
        cardRedirectUrl(url);
    });
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('admin.layouts.layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp8.2\htdocs\NeoEHS_Laravel_Complete_Pack\resources\views\trng\dashboard\dashboard.blade.php ENDPATH**/ ?>