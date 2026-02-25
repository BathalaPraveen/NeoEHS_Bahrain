<?php $__env->startSection('title', 'HIRA Dashboard'); ?>
<?php $__env->startSection('pageurl', admin_url('hira/dashboard')); ?>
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
                            <li class="breadcrumb-item " aria-current="page">HIRA Management</li>
                            <li class="breadcrumb-item active" aria-current="page">HIRA Dashboard</li>
                        </ol>
                    </nav>
                </div>
            </div>
            <div class="card mainCard border-top border-0 border-4 border-primary">
                <div class="card-header">
                    <div class="card-header d-flex justify-content-between align-items-center p-0 border-0">
                        <h5 class="card-title mb-0">HIRA Dashboard</h5>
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

                                    <div class="col-md-3 form-input">
                                        <label class="form-label require">Project</label>
                                        <select name="fk_project_id" id="fk_project_id" class=" form-control select2"
                                            style="width: 100%">
                                            <option value="">Select Project </option>
                                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $ProjectList; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $project): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                                                <option value="<?php echo e(encryptId($project->id)); ?>">
                                                    <?php echo e($project->project_name); ?>

                                                </option>
                                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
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
                                <div class="col col-md-4 hirareportcard" style="cursor: pointer;">
                                    <div class="card card-dashbaord " style="border-radius: 10px;">
                                        <div class="card-body">
                                            <div class="d-flex align-items-center">
                                                <div class="flex-grow-1">
                                                    <div class="media-body m-0" style="flex: 1; text-align: left;">
                                                        <p class="dashboard_metric_name mb-0" style="font-weight: bold;">
                                                            <?php echo e(isset($masterLink[0]['name']) ? $masterLink[0]['name'] : ''); ?>

                                                        </p>
                                                        <h4 class="font-weight: bold my-0 mb-0 text-black countclass"
                                                            id="report_total">
                                                            <?php echo e(isset($masterLink[0]['count']) ? $masterLink[0]['count'] : 0); ?>

                                                        </h4>
                                                    </div>
                                                    <p class="text-success mt-1 mb-0 font-13">Closure
                                                        Percentage <span class="text-success font-14"
                                                            id="report_closure">0.00</span>%
                                                    </p>
                                                </div>
                                                <div class="maindash-widgets-icons text-white"
                                                    style="background-color:#FFEDBF;"><i
                                                        class="dashboardmetriciconfas fas fa-clipboard-list mr-1"></i>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col col-md-4 atarcard" style="cursor: pointer;">
                                    <div class="card card-dashbaord " style="border-radius: 10px;">
                                        <div class="card-body">
                                            <div class="d-flex align-items-center">
                                                <div class="flex-grow-1">
                                                    <div class="media-body m-0" style="flex: 1; text-align: left;">
                                                        <p class="dashboard_metric_name mb-0" style="font-weight: bold;">
                                                            <?php echo e(isset($masterLink[1]['name']) ? $masterLink[1]['name'] : ''); ?>

                                                        </p>
                                                        <h4
                                                            class="font-weight: bold countclass my-0 mb-0 text-black"id="atar_total">
                                                            <?php echo e(isset($masterLink[1]['count']) ? $masterLink[1]['count'] : 0); ?>

                                                        </h4>
                                                    </div>
                                                    <p class="text-success mt-1 mb-0 font-13">Closure Percentage <span
                                                            class="text-success font-14" id="atar_closure">0.00</span>%
                                                    </p>
                                                </div>
                                                <div class="maindash-widgets-icons text-white"
                                                    style="background-color:#FFEDBF;"><i
                                                        class="dashboardmetriciconfas fas fa-file-alt mr-1"></i>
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
                            <h5 class="card-title">HIRA - Based on Months</h5>
                        </div>
                        <div class="card-body" id="hiraMonthwise"></div>
                    </div>
                </div>
                <div class="col-md-4 mb-3">
                    <div class="card radius-10 card-8-gradient">
                        <div class="card-header">
                            <h5 class="card-title">HIRA - Based on Staus</h5>
                        </div>
                        <div class="card-body" id="hiraStatus"></div>
                    </div>
                </div>
            </div>
            <div class="row align-items-stretch">
                <div class="col-lg-6 mb-3">
                    <div class="card radius-10 card-8-gradient">
                        <div class="card-header">
                            <h5 class="card-title">HIRA Report - Based on Likelihood</h5>
                        </div>
                        <div class="card-body" id="hiraReportLikelihood">
                        </div>
                    </div>
                </div>
                <div class="col-md-6 mb-3">
                    <div class="card radius-10 card-8-gradient">
                        <div class="card-header">
                            <h5 class="card-title">HIRA Report - Based on Severity</h5>
                        </div>
                        <div class="card-body" id="hiraReportSeverity"></div>
                    </div>
                </div>
                <div class="col-md-12 mb-3">
                    <div class="card radius-10 card-8-gradient">
                        <div class="card-header">
                            <h5 class="card-title">Risk Assessment Report</h5>
                        </div>
                        <div class="card-body" id="riskAssessmentChart"></div>
                    </div>
                </div>
                <div class="col-md-8 mb-3">
                    <div class="card radius-10 card-8-gradient">
                        <div class="card-header">
                            <h5 class="card-title">HIRA ATAR - Based on Month</h5>
                        </div>
                        <div class="card-body" id="atarmonthwise"></div>
                    </div>
                </div>
                <div class="col-md-4 mb-3">
                    <div class="card radius-10 card-8-gradient">
                        <div class="card-header">
                            <h5 class="card-title">HIRA ATAR - Based on Staus</h5>
                        </div>
                        <div class="card-body" id="atarStatus"></div>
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
            HiraDisplayDashboardCards();
            DisplayhiraMonthwiseCount();
            HiraStatusCount();
            HiraLikelihood();
            HiraSeverity();
            HiraRiskMatrixChart();
            HiraAtarMonthCount();
            AtarStatusCount();


        });

        function HiraDisplayDashboardCards(company_id = "", location_id = "", unit_id = "", department_id = "",
            fk_project_id = "", start_date = "", end_date = "") {

            var url = "<?php echo e(admin_url('hira/dashboard/HiraDisplayCardDashboard')); ?>";


            $.ajax({
                type: 'get',
                url: url,
                data: {
                    company_id: company_id,
                    location_id: location_id,
                    unit_id: unit_id,
                    department_id: department_id,
                    fk_project_id: fk_project_id,
                    start_date: start_date,
                    end_date: end_date,
                },
                cache: false,
                success: function(response) {

                    if (response.HiraCard) {
                        let rs = response.HiraCard;
                        let report_total = parseInt(rs.hira_total) || 0;
                        let report_closure = parseFloat(rs.hira_closing_percentage) || 0;
                        $('#report_total').html(report_total);
                        $('#report_closure').html(report_closure.toFixed(2));
                    }
                    if (response.HiraAtarCard) {
                        let at = response.HiraAtarCard;
                        let atar_total = parseInt(at.hira_atar_total) || 0;
                        let atar_closure = parseFloat(at.hira_closing_percentage) || 0;
                        $('#atar_total').html(atar_total);
                        $('#atar_closure').html(atar_closure.toFixed(2));
                    }
                },

                error: function(xhr, status, error) {
                    console.error("Error fetching data: ", error);
                }
            });
        }


        //plan  Monthwise HIRA
        var hiraMonthwisechart = null;

        function DisplayhiraMonthwiseCount(company_id = "", location_id = "", unit_id = "", department_id = "",
            fk_project_id = "", start_date = "", end_date =
            "") {
            var url = "<?php echo e(admin_url('hira/dashboard/hiraMonthwise')); ?>";
            $('#hiraMonthwise').html('');
            if (hiraMonthwisechart) {
                hiraMonthwisechart.destroy();
                hiraMonthwisechart = null;
            }
            $.ajax({
                type: 'GET',
                url: url,
                data: {
                    company_id: company_id,
                    location_id: location_id,
                    unit_id: unit_id,
                    department_id: department_id,
                    fk_project_id: fk_project_id,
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
                        $('#hiraMonthwise').html(`
                            <div class="d-flex justify-content-center align-items-center h-100 text-danger fw-bold">
                                No Data Found
                            </div>
                        `);
                        return;
                    }
                    hiraMonthwisechart = new ApexCharts(
                        document.querySelector("#hiraMonthwise"), {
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
                                            filename: "Hira_Monthwise",
                                            headerCategory: "Month",
                                            headerValue: "Hira Count"
                                        },
                                        svg: {
                                            filename: "Hira_Monthwise"
                                        },
                                        png: {
                                            filename: "Hira_Monthwise"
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
                                            fk_project_id: fk_project_id,
                                            start_date: start_date,
                                            end_date: end_date
                                        });
                                        window.location.href =
                                            "<?php echo e(admin_url('hira/list')); ?>?" +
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
                                max: Math.max(...formattedData.series[0].data),
                                tickAmount: Math.max(...formattedData.series[0].data),
                                forceNiceScale: false,
                                labels: {
                                    formatter: function(val) {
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
                                    formatter: val => val
                                }
                            }
                        }
                    );

                    hiraMonthwisechart.render();
                },
                error: function(xhr) {
                    console.error("AJAX error:", xhr.responseText);
                    $('#hiraMonthwise').html(
                        "<div class='text-danger fw-bold text-center'>Failed to load data</div>"
                    );
                }
            });
        }

        //HIRA STATUS
        var hiraStatuschart = null;

        function HiraStatusCount(company_id = "", location_id = "", unit_id = "", department_id = "", fk_project_id = "",
            start_date = "", end_date = "") {

            var url = "<?php echo e(admin_url('hira/dashboard/HiraStatusCount')); ?>";

            $('#hiraStatus').html("");

            if (hiraStatuschart) {
                hiraStatuschart.destroy();
                hiraStatuschart = null;
            }

            $.ajax({
                type: 'GET',
                url: url,

                data: {
                    company_id: company_id,
                    location_id: location_id,
                    unit_id: unit_id,
                    department_id: department_id,
                    fk_project_id: fk_project_id,
                    start_date: start_date,
                    end_date: end_date
                },
                success: function(response) {

                    let data = response.status_data || [];

                    if (!Array.isArray(data) || data.length === 0 || data.every(item => item.count == 0)) {
                        $('#hiraStatus').html(
                            "<div class='d-flex justify-content-center align-items-center h-100 text-danger fw-bold'>No Data Found</div>"
                        );
                        return;
                    }

                    let labels = data.map(item => item.status);
                    let values = data.map(item => Number(item.count));

                    let container = document.querySelector("#hiraStatus");

                    if (!container) {
                        console.error("Chart container not found");
                        return;
                    }

                    hiraStatuschart = new ApexCharts(container, {
                        chart: {
                            type: 'pie',
                            height: 300,
                            toolbar: {
                                show: true,
                                tools: {
                                    download: true
                                },
                                export: {
                                    csv: {
                                        filename: "Hira_Status",
                                        headerCategory: "Status",
                                        headerValue: "Count"
                                    },
                                    svg: {
                                        filename: "Hira_Status"
                                    },
                                    png: {
                                        filename: "Hira_Status"
                                    }
                                }
                            },
                            events: {
                                dataPointSelection: function(event, chartContext, config) {

                                    let selectedStatus =
                                        chartContext.w.globals.labels[config.dataPointIndex];

                                    let statusMap = {
                                        'Waiting to perform HIRA': 1,
                                        'Waiting for Reviewer Approval': 2,
                                        'Reviewer Approved': 3,
                                        'HIRA Completed': 4,
                                        'Reviewer Rejected': -3,
                                        'HIRA Rejected': -4,
                                    };

                                    let hira_status = statusMap[selectedStatus];

                                    if (hira_status === undefined) return;

                                    let params = new URLSearchParams({
                                        hira_status: hira_status,
                                        company: company_id,
                                        location: location_id,
                                        unit: unit_id,
                                        department: department_id,
                                        fk_project_id: fk_project_id,
                                        start_date: start_date,
                                        end_date: end_date
                                    });

                                    window.location.href =
                                        "<?php echo e(admin_url('hira/list')); ?>?" +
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
                            '#f39c12', // Drafted (Orange)
                            '#3498db', // Waiting to perform HIRA (Blue)
                            '#2ecc71', // Waiting for Reviewer Approval (Green)
                            '#e74c3c', // Reviewer Approved (Red)
                            '#8e44ad', // HIRA Completed (Purple)
                            '#c0392b', // Reviewer Rejected (Dark Red)
                            '#2c3e50' // HIRA Rejected (Dark Gray/Black)
                        ]

                    });



                    hiraStatuschart.render();
                },

                error: function(xhr) {
                    console.error("Error fetching status chart:", xhr.responseText);
                    $('#hiraStatus').html(
                        "<div class='d-flex justify-content-center align-items-center h-100 text-danger'>Failed to load data</div>"
                    );
                }
            });
        }


        //HIRA LIKELIHOOD
        var hiraReportLikelihood = null;

        function HiraLikelihood(company_id = "", location_id = "", unit_id = "", department_id = "", fk_project_id = "",
            start_date = "", end_date = "") {

            var url = "<?php echo e(admin_url('hira/dashboard/hiraReportLikelihood')); ?>";

            $('#hiraReportLikelihood').html("");

            if (hiraReportLikelihood) {
                hiraReportLikelihood.destroy();
                hiraReportLikelihood = null;
            }

            $.ajax({
                type: 'GET',
                url: url,

                data: {
                    company_id: company_id,
                    location_id: location_id,
                    unit_id: unit_id,
                    department_id: department_id,
                    fk_project_id: fk_project_id,
                    start_date: start_date,
                    end_date: end_date
                },
                success: function(response) {

                    let data = response.status_data || [];
                    console.log(data);

                    if (!Array.isArray(data) || data.length === 0 || data.every(item => item.count == 0)) {
                        $('#hiraReportLikelihood').html(
                            "<div class='d-flex justify-content-center align-items-center h-100 text-danger fw-bold'>No Data Found</div>"
                        );
                        return;
                    }

                    let labels = data.map(item => item.status);
                    let values = data.map(item => Number(item.count));

                    let container = document.querySelector("#hiraReportLikelihood");

                    if (!container) {
                        console.error("Chart container not found");
                        return;
                    }

                    hiraReportLikelihood = new ApexCharts(container, {
                        chart: {
                            type: 'pie',
                            height: 300,
                            toolbar: {
                                show: true,
                                tools: {
                                    download: true
                                },
                                export: {
                                    csv: {
                                        filename: "Hira_Likelihood",
                                        headerCategory: "Likelihood",
                                        headerValue: "Count"
                                    },
                                    svg: {
                                        filename: "Likelihood"
                                    },
                                    png: {
                                        filename: "Likelihood"
                                    }
                                }
                            },
                            events: {
                                dataPointSelection: function(event, chartContext, config) {

                                    let selectedStatus =
                                        chartContext.w.globals.labels[config.dataPointIndex];

                                    let statusMap = {
                                        '1': 1,
                                        '2': 2,
                                        '3': 3,
                                        '4': 4,
                                        '5': 5
                                    };

                                    let likelihood = statusMap[selectedStatus];

                                    if (likelihood === undefined) return;

                                    let params = new URLSearchParams({
                                        likelihood: likelihood,
                                        company: company_id,
                                        location: location_id,
                                        unit: unit_id,
                                        department: department_id,
                                        fk_project_id: fk_project_id,
                                        start_date: start_date,
                                        end_date: end_date
                                    });

                                    window.location.href =
                                        "<?php echo e(admin_url('hira/list')); ?>?" +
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
                            '#f39c12',
                            '#3498db',
                            '#2ecc71',
                            '#e74c3c',
                            '#8e44ad',
                            '#c0392b',
                            '#2c3e50'
                        ]

                    });



                    hiraReportLikelihood.render();
                },

                error: function(xhr) {
                    console.error("Error fetching status chart:", xhr.responseText);
                    $('#hiraReportLikelihood').html(
                        "<div class='d-flex justify-content-center align-items-center h-100 text-danger'>Failed to load data</div>"
                    );
                }
            });
        }

        //HIRA SEVERITY
        var hiraReportSeverity = null;

        function HiraSeverity(company_id = "", location_id = "", unit_id = "", department_id = "", fk_project_id = "",
            start_date = "", end_date = "") {

            var url = "<?php echo e(admin_url('hira/dashboard/hiraReportSeverity')); ?>";

            $('#hiraReportSeverity').html("");

            if (hiraReportSeverity) {
                hiraReportSeverity.destroy();
                hiraReportSeverity = null;
            }

            $.ajax({
                type: 'GET',
                url: url,

                data: {
                    company_id: company_id,
                    location_id: location_id,
                    unit_id: unit_id,
                    department_id: department_id,
                    fk_project_id: fk_project_id,
                    start_date: start_date,
                    end_date: end_date
                },
                success: function(response) {

                    let data = response.status_data || [];


                    if (!Array.isArray(data) || data.length === 0 || data.every(item => item.count == 0)) {
                        $('#hiraReportSeverity').html(
                            "<div class='d-flex justify-content-center align-items-center h-100 text-danger fw-bold'>No Data Found</div>"
                        );
                        return;
                    }

                    let labels = data.map(item => item.status);
                    let values = data.map(item => Number(item.count));

                    let container = document.querySelector("#hiraReportSeverity");

                    if (!container) {
                        console.error("Chart container not found");
                        return;
                    }

                    hiraReportSeverity = new ApexCharts(container, {
                        chart: {
                            type: 'pie',
                            height: 300,
                            toolbar: {
                                show: true,
                                tools: {
                                    download: true
                                },
                                export: {
                                    csv: {
                                        filename: "Hira_Severity",
                                        headerCategory: "Hira_Severity",
                                        headerValue: "Count"
                                    },
                                    svg: {
                                        filename: "Hira_Severity"
                                    },
                                    png: {
                                        filename: "Hira_Severity"
                                    }
                                }
                            },
                            events: {
                                dataPointSelection: function(event, chartContext, config) {

                                    let selectedStatus =
                                        chartContext.w.globals.labels[config.dataPointIndex];

                                    let statusMap = {
                                        '1': 1,
                                        '2': 2,
                                        '3': 3,
                                        '4': 4,
                                        '5': 5
                                    };

                                    let hiraReportSeverity = statusMap[selectedStatus];

                                    if (hiraReportSeverity === undefined) return;

                                    let params = new URLSearchParams({
                                        severity: hiraReportSeverity,
                                        company: company_id,
                                        location: location_id,
                                        unit: unit_id,
                                        department: department_id,
                                        fk_project_id: fk_project_id,
                                        start_date: start_date,
                                        end_date: end_date
                                    });

                                    window.location.href =
                                        "<?php echo e(admin_url('hira/list')); ?>?" +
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
                            '#f39c12',
                            '#3498db',
                            '#2ecc71',
                            '#e74c3c',
                            '#8e44ad',
                            '#c0392b',
                            '#2c3e50'
                        ]

                    });



                    hiraReportSeverity.render();
                },

                error: function(xhr) {
                    console.error("Error fetching status chart:", xhr.responseText);
                    $('#hiraReportSeverity').html(
                        "<div class='d-flex justify-content-center align-items-center h-100 text-danger'>Failed to load data</div>"
                    );
                }
            });
        }


        var riskMatrixChart = null;


        function HiraRiskMatrixChart(
            company_id = "",
            location_id = "",
            unit_id = "",
            department_id = "",
            fk_project_id = "",
            start_date = "",
            end_date = ""
        ) {

            var url = "<?php echo e(admin_url('hira/dashboard/HiraRiskMatrixChart')); ?>";

            $('#riskAssessmentChart').html("");

            if (riskMatrixChart) {
                riskMatrixChart.destroy();
                riskMatrixChart = null;
            }

            $.ajax({
                type: 'GET',
                url: url,
                data: {
                    company_id,
                    location_id,
                    unit_id,
                    department_id,
                    fk_project_id,
                    start_date,
                    end_date
                },
                success: function(response) {

                    let xaxis = response.xaxis || [];
                    let series = response.series || [];

                    // ✅ No data check
                    let hasAny = series.some(s => (s.data || []).some(v => Number(v) > 0));
                    if (!xaxis.length || !series.length || !hasAny) {
                        $('#riskAssessmentChart').html(
                            "<div class='d-flex justify-content-center align-items-center h-100 text-danger fw-bold'>No Data Found</div>"
                        );
                        return;
                    }

                    let container = document.querySelector("#riskAssessmentChart");
                    if (!container) {
                        console.error("Chart container not found");
                        return;
                    }

                    riskMatrixChart = new ApexCharts(container, {
                        chart: {
                            type: 'heatmap',
                            height: 420,

                            // ✅ events MUST be here
                            events: {
                                dataPointSelection: function(event, chartContext, config) {

                                    if (config.seriesIndex == null || config.dataPointIndex == null)
                                        return;

                                    const likelihoodLabel =
                                        (config.w && config.w.globals && config.w.globals
                                            .seriesNames && config.w.globals.seriesNames[config
                                                .seriesIndex]) ||
                                        (series && series[config.seriesIndex] && series[config
                                            .seriesIndex].name) || "";

                                    const riskType =
                                        (config.w && config.w.globals && config.w.globals
                                            .categoryLabels && config.w.globals.categoryLabels[
                                                config.dataPointIndex]) ||
                                        (config.w && config.w.globals && config.w.globals.labels &&
                                            config.w.globals.labels[config.dataPointIndex]) ||
                                        (xaxis && xaxis[config.dataPointIndex]) || "";



                                    if (!riskType|| !likelihoodLabel) return;

                                    const riskMap = {
                                        "Low": 1,
                                        "Moderate": 2,
                                        "High": 3
                                        };

                                    const risktypeValue = riskMap[riskType] || "";

                                    const params = new URLSearchParams({
                                        risk_status: risktypeValue,
                                        likelihood: likelihoodLabel,
                                        company: company_id,
                                        location: location_id,
                                        unit: unit_id,
                                        department: department_id,
                                        fk_project_id: fk_project_id,
                                        start_date: start_date,
                                        end_date: end_date
                                    });

                                    window.location.href = "<?php echo e(admin_url('hira/list')); ?>?" + params
                                        .toString();
                                }
                            },

                            toolbar: {
                                show: true,
                                tools: {
                                    download: true
                                },
                                export: {
                                    csv: {
                                        filename: "Risk_Assessment_Matrix"
                                    },
                                    svg: {
                                        filename: "Risk_Assessment_Matrix"
                                    },
                                    png: {
                                        filename: "Risk_Assessment_Matrix"
                                    }
                                }
                            }
                        },

                        title: {
                            align: 'left',
                            style: {
                                fontSize: '18px',
                                fontWeight: 'bold',
                                color: 'black'
                            }
                        },

                        dataLabels: {
                            enabled: true,
                            style: {
                                colors: ['#000']
                            }
                        },

                        xaxis: {
                            categories: xaxis,
                            position: 'top',
                            labels: {
                                show: true,
                                style: {
                                    fontSize: '15px',
                                    fontWeight: 'bold',
                                    colors: ['#000']
                                }
                            }
                        },

                        series: series,

                        plotOptions: {
                            heatmap: {
                                shadeIntensity: 0.5,
                                colorScale: {
                                    ranges: [{
                                            from: 0,
                                            to: 1,
                                            color: '#00A651'
                                        },
                                        {
                                            from: 2,
                                            to: 5,
                                            color: '#8BC34A'
                                        },
                                        {
                                            from: 6,
                                            to: 20,
                                            color: '#FFEB3B'
                                        },
                                        {
                                            from: 21,
                                            to: 50,
                                            color: '#FBC02D'
                                        },
                                        {
                                            from: 51,
                                            to: 999999,
                                            color: '#FF0000'
                                        }
                                    ]
                                }
                            }
                        },

                        legend: {
                            show: false
                        }
                    });

                    riskMatrixChart.render();
                },

                error: function(xhr) {
                    console.error("Error fetching risk matrix chart:", xhr.responseText);
                    $('#riskAssessmentChart').html(
                        "<div class='d-flex justify-content-center align-items-center h-100 text-danger'>Failed to load data</div>"
                    );
                }
            });
        }

        //atar barchart
        var atarMonthChart = null;

        function HiraAtarMonthCount(company_id = "", location_id = "", unit_id = "", department_id = "", fk_project_id = "",
            start_date = "", end_date = "") {
            var url = "<?php echo e(admin_url('hira/dashboard/HiraAtarMonthchart')); ?>";
            $('#atarmonthwise').html('');
            if (atarMonthChart) {
                atarMonthChart.destroy();
                atarMonthChart = null;
            }
            $.ajax({
                type: 'GET',
                url: url,
                data: {
                    company_id: company_id,
                    location_id: location_id,
                    unit_id: unit_id,
                    department_id: department_id,
                    // fk_project_id: fk_project_id,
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
                        $('#atarmonthwise').html(`
                            <div class="d-flex justify-content-center align-items-center h-100 text-danger fw-bold">
                                No Data Found
                            </div>
                        `);
                        return;
                    }
                    atarMonthChart = new ApexCharts(
                        document.querySelector("#atarmonthwise"), {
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
                                            filename: "HIRA_ATAR_Monthwise",
                                            headerCategory: "Month",
                                            headerValue: "ATAR Count"
                                        },
                                        svg: {
                                            filename: "HIRA_ATAR_Monthwise"
                                        },
                                        png: {
                                            filename: "HIRA_ATAR_Monthwise"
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
                                            location_id: location_id,
                                            unit_id: unit_id,
                                            department: department_id,
                                            // fk_project_id: fk_project_id,
                                            start_date: start_date,
                                            end_date: end_date
                                        });
                                        window.location.href =
                                            "<?php echo e(admin_url('hira_atar/list')); ?>?" +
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
                                max: Math.max(...formattedData.series[0].data),
                                tickAmount: Math.max(...formattedData.series[0].data),
                                forceNiceScale: false,
                                labels: {
                                    formatter: function(val) {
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
                            colors: ['#c0392b'],
                            dataLabels: {
                                enabled: false
                            },
                            tooltip: {
                                y: {
                                    formatter: val => val
                                }
                            }
                        }
                    );

                    atarMonthChart.render();
                },
                error: function(xhr) {
                    console.error("AJAX error:", xhr.responseText);
                    $('#atarmonthwise').html(
                        "<div class='text-danger fw-bold text-center'>Failed to load data</div>"
                    );
                }
            });
        }


        // ATAR Pie Chart
        var atarstatuschart = null;

        function AtarStatusCount(company_id = "", location_id = "", unit_id = "", department_id = "", fk_project_id = "",
            start_date = "", end_date = "") {

            var url = "<?php echo e(admin_url('hira/dashboard/AtarStatusCount')); ?>";

            $('#atarStatus').html("");

            if (atarstatuschart) {
                atarstatuschart.destroy();
                atarstatuschart = null;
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
                success: function(response) {

                    let data = response.status_data || [];

                    if (!Array.isArray(data) || data.length === 0) {
                        $('#atarStatus').html(
                            "<div class='d-flex justify-content-center align-items-center h-100 text-danger fw-bold'>No Data Found</div>"
                        );
                        return;
                    }

                    let labels = data.map(item => item.status);
                    let values = data.map(item => Number(item.count));

                    let container = document.querySelector("#atarStatus");

                    if (!container) {
                        console.error("Chart container not found");
                        return;
                    }

                    atarstatuschart = new ApexCharts(container, {
                        chart: {
                            type: 'pie',
                            height: 300,
                            toolbar: {
                                show: true,
                                tools: {
                                    download: true
                                },
                                export: {
                                    csv: {
                                        filename: "ATAR_Status",
                                        headerCategory: "Status",
                                        headerValue: "Count"
                                    },
                                    svg: {
                                        filename: "ATAR_Status"
                                    },
                                    png: {
                                        filename: "ATAR_Status"
                                    }
                                }
                            },
                            events: {
                                dataPointSelection: function(event, chartContext, config) {

                                    let selectedStatus =
                                        chartContext.w.globals.labels[config.dataPointIndex];

                                    // ✅ Correct ATAR status mapping
                                    let statusMap = {
                                        'Pending': 1,
                                        'Irrelevant': 2,
                                        'Approved & Closed': 3,
                                        'CA Pending': 4,
                                        'Waiting For Approval': 5,
                                        'Rejected': 7,
                                        'Overdue': 8,
                                        'Closed': 9,
                                    };

                                    let atar_status = statusMap[selectedStatus];

                                    if (!atar_status) return;

                                    let params = new URLSearchParams({
                                        atar_status: atar_status,
                                        company: company_id,
                                        location: location_id,
                                        unit: unit_id,
                                        department: department_id,
                                        start_date: start_date,
                                        end_date: end_date
                                    });

                                    // ✅ Redirect to ATAR list (change if your route is different)
                                    window.location.href =
                                        "<?php echo e(admin_url('hira_atar/list')); ?>?" +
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
                            '#f39c12',
                            '#3498db',
                            '#2ecc71',
                            '#e74c3c',
                            '#c0392b',
                            '#ff9800',
                            '#2980b9',
                            '#27ae60'
                        ]
                    });

                    atarstatuschart.render();
                },

                error: function(xhr) {
                    console.error("Error fetching ATAR status chart:", xhr.responseText);
                    $('#atarStatus').html(
                        "<div class='d-flex justify-content-center align-items-center h-100 text-danger'>Failed to load data</div>"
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
            let fk_project_id = $('#fk_project_id').val();
            let start_date = $('#start_date').val();
            let end_date = $('#end_date').val();

            // Audit cards
            HiraDisplayDashboardCards(company_id, location_id, unit_id, department_id, fk_project_id, start_date, end_date);

            // Audit month chart
            DisplayhiraMonthwiseCount(company_id, location_id, unit_id, department_id, fk_project_id, start_date, end_date);
            HiraLikelihood(company_id, location_id, unit_id, department_id, fk_project_id, start_date, end_date);
            HiraSeverity(company_id, location_id, unit_id, department_id, fk_project_id, start_date, end_date);
            HiraRiskMatrixChart(company_id, location_id, unit_id, department_id, fk_project_id, start_date, end_date);

            HiraAtarMonthCount(company_id, location_id, unit_id, department_id, fk_project_id, start_date, end_date);
            AtarStatusCount(company_id, location_id, unit_id, department_id, fk_project_id, start_date, end_date);

            HiraStatusCount(company_id, location_id, unit_id, department_id, fk_project_id, start_date, end_date);


        }


        $('#formsearch').submit(function(e) {
            e.preventDefault();
            filterDashboard();
        });

        $(document).on('click', '#resetform', function() {
            $('#formsearch .select2').val(null).trigger('change');
            $('#formsearch .date-reset').val('').trigger('change');
            $('#formsearch .checkbox-reset').prop('checked', false).trigger('change');
            $('#formsearch .dates').val('');
            $('#formsearch .dates').trigger('change');
            filterDashboard();
        });


        function cardRedirectUrl(url) {

            let company_id = $('#company_id').val();
            let location_id = $('#location_id').val();
            let unit_id = $('#unit_id').val();
            let department_id = $('#department_id').val();
            let fk_project_id = $('#fk_project_id').val();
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
            if (fk_project_id) {
                form.append($('<input>', {
                    type: 'hidden',
                    name: 'fk_project_id',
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


        $('.hirareportcard').on('click', function() {
            cardRedirectUrl("<?php echo e(admin_url('hira/list')); ?>");
        });
        $('.atarcard').on('click', function() {
            cardRedirectUrl("<?php echo e(admin_url('hira_atar/list')); ?>");
        });
    </script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('admin.layouts.layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp8.2\htdocs\NeoEHS_Laravel_Complete_Pack\resources\views\admin\hira_management\dashboard\dashboard.blade.php ENDPATH**/ ?>