<?php $__env->startSection('title', 'Dashboard'); ?>
<?php $__env->startSection('pageurl', admin_url('observation/dashboard')); ?>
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
                            <li class="breadcrumb-item " aria-current="page">Observation Management</li>
                            <li class="breadcrumb-item active" aria-current="page">Observation Management Dashboard</li>
                        </ol>
                    </nav>
                </div>
            </div>
            <div class="card mainCard border-top border-0 border-4 border-primary">
                <div class="card-header">
                    <div class="card-header d-flex justify-content-between align-items-center p-0 border-0">
                        <h5 class="card-title mb-0">Observation Management Dashboard</h5>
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
                                <div class="col col-md-4 observation_total" style="cursor: pointer;">
                                    <div class="card card-dashbaord " style="border-radius: 10px;">
                                        <div class="card-body">
                                            <div class="d-flex align-items-center">
                                                <div class="flex-grow-1">
                                                    <div class="media-body m-0" style="flex: 1; text-align: left;">
                                                        <p class="dashboard_metric_name mb-0" style="font-weight: bold;">
                                                            <?php echo e(isset($masterLink[0]['name']) ? $masterLink[0]['name'] : ''); ?>

                                                        </p>
                                                        <h4 class="font-weight: bold countclass my-0 mb-0 text-black" id="observation_total">
                                                            <?php echo e(isset($masterLink[0]['count']) ? $masterLink[0]['count'] : 0); ?>

                                                        </h4>
                                                    </div>
                                                    <p class="text-success mt-1 mb-0 font-13">Closure Percentage <span
                                                            class="text-success font-14" id="observation_closer">0.00</span>%
                                                    </p>
                                                </div>
                                                <div class="maindash-widgets-icons text-white"
                                                    style="background-color:#FFEDBF;"><i
                                                        class="dashboardmetriciconfas fas fa-users mr-1"></i>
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
                            <h5 class="card-title">Observation Report - Based on Months</h5>
                        </div>
                        <div class="card-body" id="observation_month"></div>
                    </div>
                </div>
                <div class="col-md-4 mb-3">
                    <div class="card radius-10 card-8-gradient">
                        <div class="card-header">
                            <h5 class="card-title">Observation Report - Based on Status</h5>
                        </div>
                        <div class="card-body" id="observation_status"></div>
                    </div>
                </div>
            </div>
            <div class="row align-items-stretch">
                <div class="col-md-12 mb-3">
                    <div class="card radius-10 card-8-gradient">
                        <div class="card-header">
                            <h5 class="card-title">Observation Category Report - Based on Months</h5>
                        </div>
                        <div class="card-body" id="observation_category"></div>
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
            ObservationDisplayDashboardCount();
            DisplayObservationMonthCount();
            ObservationStatusCount();
            ObservationCategoryMonthChart();
        });

        function ObservationDisplayDashboardCount(company_id = "", location_id = "", unit_id = "", department_id = "",
            start_date = "", end_date = "") {

            var url = "<?php echo e(admin_url('observation/dashboard/ObservationDisplayCardDashboard')); ?>";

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

                    if (response.ObservationStatus) {

                        let ps = response.ObservationStatus;

                        let observation_total = parseInt(ps.observation_total) || 0;
                        let closingPercentage = parseFloat(ps.observation_closing_percentage) || 0;

                        $('#observation_total').html(observation_total);
                        $('#observation_closer').html(closingPercentage.toFixed(2));
                    }
                },

                error: function(xhr, status, error) {
                    console.error("Error fetching data: ", error);
                }
            });
        }

        var ObservationMonthchart = null;
        function DisplayObservationMonthCount(company_id = "", location_id = "", unit_id = "", department_id = "", start_date = "", end_date ="") {
            var url = "<?php echo e(admin_url('observation/dashboard/ObservationMonthCount')); ?>";
            $('observation_month').html('');
            if (ObservationMonthchart) {
                ObservationMonthchart.destroy();
                ObservationMonthchart = null;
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
                    $('#observation_month').html('');
                    if (
                        !formattedData ||
                        !formattedData.series ||
                        formattedData.series[0].data.every(v => v === 0)
                    ) {
                        $('#observation_month').html(`
                            <div class="d-flex justify-content-center align-items-center h-100 text-danger fw-bold">
                                No Data Found
                            </div>
                        `);
                        return;
                    }
                    ObservationMonthchart = new ApexCharts(
                        document.querySelector("#observation_month"), {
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
                                            filename: "Observation_Monthwise",
                                            headerCategory: "Month",
                                            headerValue: "Observation Count"
                                        },
                                        svg: {
                                            filename: "Observation_Monthwise"
                                        },
                                        png: {
                                            filename: "Observation_Monthwise"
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
                                            "<?php echo e(admin_url('observation/list')); ?>?" +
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
                                    formatter: val => val + "Observation"
                                }
                            }
                        }
                    );

                    ObservationMonthchart.render();
                },
                error: function(xhr) {
                    console.error("AJAX error:", xhr.responseText);
                    $('#observation_month').html(
                        "<div class='text-danger fw-bold text-center'>Failed to load data</div>"
                    );
                }
            });
        }

        var Observationstatuschart = null;
        function ObservationStatusCount(company_id = "", location_id = "", unit_id = "", department_id = "", start_date = "", end_date = "") {

            var url = "<?php echo e(admin_url('observation/dashboard/ObservationStatusCount')); ?>";

            $('#observation_status').html("");

            if (Observationstatuschart) {
                Observationstatuschart.destroy();
                Observationstatuschart = null;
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

                    let labels = data.map(item => item.status);
                    let values = data.map(item => Number(item.count));
                    let total = values.reduce((a, b) => a + b, 0);

                    if (total === 0) {
                        $('#observation_status').html(
                            "<div class='d-flex justify-content-center align-items-center h-100 text-danger fw-bold'>No Data Found</div>"
                        );
                        return;
                    }


                    let container = document.querySelector("#observation_status");

                    if (!container) {
                        console.error("Chart container not found");
                        return;
                    }

                    Observationstatuschart = new ApexCharts(container, {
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
                                        filename: "Observation_Status",
                                        headerCategory: "Status",
                                        headerValue: "Count"
                                    },
                                    svg: {
                                        filename: "Observation_Status"
                                    },
                                    png: {
                                        filename: "Observation_Status"
                                    }
                                }
                            },
                            events: {
                                dataPointSelection: function(event, chartContext, config) {

                                    let selectedStatus =
                                        chartContext.w.globals.labels[config.dataPointIndex];

                                    let statusMap = {
                                        'Scheduled': 1,
                                        'In Progress': 2,
                                        'Over Due': 3,
                                        'Completed': 4,

                                    }

                                    let task_status = statusMap[selectedStatus];

                                    if (task_status === undefined) return;

                                    let params = new URLSearchParams({
                                        app_status: task_status,
                                        company: company_id,
                                        location: location_id,
                                        unit: unit_id,
                                        department: department_id,
                                        start_date: start_date,
                                        end_date: end_date,
                                    });

                                    window.location.href =
                                        "<?php echo e(admin_url('observation/list')); ?>?" +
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
                            '#95a5a6', // Drafted (Grey)
                            '#3498db', // Waiting for Supervisor Action (Blue)
                            '#2ecc71', // Observation Closed (Green)
                            '#f39c12', // Pending (Orange)
                            '#9b59b6', // EPC E&S Manager Approval (Purple)
                            '#e74c3c', // EPC E&S Manager Rejected (Red)
                            '#c0392b', // Overdue (Dark Red)
                            '#1abc9c', // PC/OE - HSSE Manager Approval (Teal)
                            '#e67e22'  // PC/OE - HSSE Manager Rejected (Dark Orange)
                        ]

                    });



                    Observationstatuschart.render();
                },

                error: function(xhr) {
                    console.error("Error fetching status chart:", xhr.responseText);
                    $('#observation_status').html(
                        "<div class='d-flex justify-content-center align-items-center h-100 text-danger'>Failed to load data</div>"
                    );
                }
            });
        }

        let observation_categoryMonthChart = null;

        function ObservationCategoryMonthChart(company_id = "", location_id = "", unit_id = "", department_id = "", start_date = "", end_date = "") {

            var url = "<?php echo e(admin_url('observation/dashboard/ObservationCategoryMonthChart')); ?>";

            // Clear container
            $('#observation_category').html('');

            // Destroy old chart if exists
            if (observation_categoryMonthChart) {
                observation_categoryMonthChart.destroy();
                observation_categoryMonthChart = null;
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
                success: function(response) {
                    let formattedData = response.status_data;

                    console.log(formattedData);

                    let hasData = formattedData.series.some(s => s.data.some(v => v > 0));

                    if (!hasData) {
                        $('#observation_category').html(`
                            <div class="d-flex justify-content-center align-items-center h-100 text-danger fw-bold">
                                No Data Found
                            </div>
                        `);
                        return;
                    }


                    // Create new chart and save to global variable
                    observation_categoryMonthChart = new ApexCharts(
                        document.querySelector("#observation_category"), {
                            chart: {
                                type: 'bar',
                                height: 350,
                                stacked: true,
                                toolbar: {
                                    show: true
                                },
                                events: {
                                    dataPointSelection: function(event, chartContext, config) {

                                        const monthIndex  = config.dataPointIndex;
                                        const seriesIndex = config.seriesIndex;

                                        if (monthIndex < 0 || seriesIndex < 0) return;

                                        const selectedSeries = formattedData.series[seriesIndex];
                                        const categoryId = selectedSeries.category_id;
                                        const value = selectedSeries.data[monthIndex];

                                        // Convert month index to month number (Jan=1, Feb=2...)
                                        const monthNumber = monthIndex + 1;

                                        if (!categoryId || value === 0) return;

                                        let params = new URLSearchParams({
                                            dashboard_month: monthNumber,         // ✅ INTEGER month
                                            dashboard_category: categoryId,       // ✅ REAL category ID
                                            company_id: company_id || '',
                                            location_id: location_id || '',
                                            unit_id: unit_id || '',
                                            department_id: department_id || '',
                                            start_date: start_date || '',
                                            end_date: end_date || ''
                                        });

                                        window.location.href =
                                            "<?php echo e(admin_url('observation/list')); ?>?" + params.toString();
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
                                show: true,
                                position: 'bottom',
                                horizontalAlign: 'center',
                                showForSingleSeries: true
                            },
                            colors: ['hsl(273, 88%, 38%)', '#7dbb7f', '#53c1be', '#ffd966', '#4a90e2',
                                '#eb2f96', '#b6d7a8', '#f4cccc', '#a2c4c9', '#e06666'
                            ],
                            dataLabels: {
                                enabled: true,
                                formatter: function (val, opts) {

                                    const seriesIndex = opts.seriesIndex;
                                    const dataPointIndex = opts.dataPointIndex;
                                    const total = opts.w.globals.stackedSeriesTotals[dataPointIndex];

                                    // Show only on top stack
                                    if (seriesIndex === opts.w.globals.series.length - 1) {
                                        return total > 0 ? total : '';
                                    }

                                    return '';
                                }
                            },

                            tooltip: {
                                y: {
                                    formatter: val => val + " Observation"
                                }
                            }
                        }
                    );

                    observation_categoryMonthChart.render();
                },
                error: function(xhr, status, error) {
                    console.error("AJAX error:", xhr.status, xhr.responseText);
                    $('#observation_category').html("<div class='no-data'>Failed to load data</div>");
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

            ObservationDisplayDashboardCount(company_id, location_id, unit_id, department_id, start_date, end_date);
            DisplayObservationMonthCount(company_id, location_id, unit_id, department_id, start_date, end_date);
            ObservationStatusCount(company_id, location_id, unit_id, department_id, start_date, end_date);
            ObservationCategoryMonthChart(company_id, location_id, unit_id, department_id, start_date, end_date);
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

        $('.observation_total').on('click', function() {
            cardRedirectUrl("<?php echo e(admin_url('observation/list')); ?>");
        });
    </script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('admin.layouts.layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp8.2\htdocs\NeoEHS_Laravel_Complete_Pack\resources\views\admin\observation\dashboard.blade.php ENDPATH**/ ?>