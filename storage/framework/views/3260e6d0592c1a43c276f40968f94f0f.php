<?php $__env->startSection('title', 'Audit Dasboard'); ?>
<?php $__env->startSection('pageurl', admin_url('audit/dashboard')); ?>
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
                            <li class="breadcrumb-item " aria-current="page">Audit Management</li>
                            <li class="breadcrumb-item active" aria-current="page">Audit Dashboard</li>
                        </ol>
                    </nav>
                </div>
            </div>
            <div class="card mainCard border-top border-0 border-4 border-primary">
                <div class="card-header">
                    <div class="card-header d-flex justify-content-between align-items-center p-0 border-0">
                        <h5 class="card-title mb-0">Audit Dashboard</h5>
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
                                <div class="col col-md-4 auditplancard1" style="cursor: pointer;">
                                    <div class="card card-dashbaord " style="border-radius: 10px;">
                                        <div class="card-body">
                                            <div class="d-flex align-items-center">
                                                <div class="flex-grow-1">
                                                    <div class="media-body m-0" style="flex: 1; text-align: left;">
                                                        <p class="dashboard_metric_name mb-0" style="font-weight: bold;">
                                                            <?php echo e(isset($masterLink[0]['name']) ? $masterLink[0]['name'] : ''); ?>

                                                        </p>
                                                        <h4 class="font-weight: bold my-0 mb-0 text-black countclass"
                                                            id="auditplan_total">
                                                            <?php echo e(isset($masterLink[0]['count']) ? $masterLink[0]['count'] : 0); ?>

                                                        </h4>
                                                    </div>
                                                    <p class="text-success mt-1 mb-0 font-13"id="auditplancard">Closure
                                                        Percentage <span class="text-success font-14"
                                                            id="auditplan_closure">0.00</span>%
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
                                <div class="col col-md-4 auditreportcard" style="cursor: pointer;">
                                    <div class="card card-dashbaord " style="border-radius: 10px;">
                                        <div class="card-body">
                                            <div class="d-flex align-items-center">
                                                <div class="flex-grow-1">
                                                    <div class="media-body m-0" style="flex: 1; text-align: left;">
                                                        <p class="dashboard_metric_name mb-0" style="font-weight: bold;">
                                                            <?php echo e(isset($masterLink[1]['name']) ? $masterLink[1]['name'] : ''); ?>

                                                        </p>
                                                        <h4
                                                            class="font-weight: bold countclass my-0 mb-0 text-black"id="auditreport_total">
                                                            <?php echo e(isset($masterLink[1]['count']) ? $masterLink[1]['count'] : 0); ?>

                                                        </h4>
                                                    </div>
                                                    <p class="text-success mt-1 mb-0 font-13">Closure Percentage <span
                                                            class="text-success font-14"
                                                            id="auditreport_closure">0.00</span>%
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
                                <div class="col col-md-4 atarcard" style="cursor: pointer;">
                                    <div class="card card-dashbaord " style="border-radius: 10px;">
                                        <div class="card-body">
                                            <div class="d-flex align-items-center">
                                                <div class="flex-grow-1">
                                                    <div class="media-body m-0" style="flex: 1; text-align: left;">
                                                        <p class="dashboard_metric_name mb-0" style="font-weight: bold;">
                                                            <?php echo e(isset($masterLink[2]['name']) ? $masterLink[2]['name'] : ''); ?>

                                                        </p>
                                                        <h4
                                                            class="font-weight: bold countclass my-0 mb-0 text-black"id="auditatar_total">
                                                            <?php echo e(isset($masterLink[2]['count']) ? $masterLink[2]['count'] : 0); ?>

                                                        </h4>
                                                    </div>
                                                    <p class="text-success mt-1 mb-0 font-13">Closure Percentage <span
                                                            class="text-success font-14"
                                                            id="auditatar_closure">0.00</span>%
                                                    </p>
                                                </div>
                                                <div class="maindash-widgets-icons text-white"
                                                    style="background-color:#FFEDBF;"><i
                                                        class="dashboardmetriciconfas fas fa-check-circle mr-1"></i>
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
                            <h5 class="card-title">Audit Plan - Based on Months</h5>
                        </div>
                        <div class="card-body" id="auditplanmonth"></div>
                    </div>
                </div>
                <div class="col-md-4 mb-3">
                    <div class="card radius-10 card-8-gradient">
                        <div class="card-header">
                            <h5 class="card-title">Overall Audit - Based on Staus</h5>
                        </div>
                        <div class="card-body" id="auditplanStatus"></div>
                    </div>
                </div>
            </div>
            <div class="row align-items-stretch">
                <div class="col-lg-8 mb-3">
                    <div class="card radius-10 card-8-gradient">
                        <div class="card-header">
                            <h5 class="card-title">Audit Report - Based on Months</h5>
                        </div>
                        <div class="card-body" id="auditReportMonthChart">
                        </div>
                    </div>
                </div>
                <div class="col-md-4 mb-3">
                    <div class="card radius-10 card-8-gradient">
                        <div class="card-header">
                            <h5 class="card-title">Audit Report - Based on Status</h5>
                        </div>
                        <div class="card-body" id="auditreportstatus"></div>
                    </div>
                </div>
                <div class="col-md-8 mb-3">
                    <div class="card radius-10 card-8-gradient">
                        <div class="card-header">
                            <h5 class="card-title">ATAR - Based on Months</h5>
                        </div>
                        <div class="card-body" id="atarmonthbar"></div>
                    </div>
                </div>
                <div class="col-md-4 mb-3">
                    <div class="card radius-10 card-8-gradient">
                        <div class="card-header">
                            <h5 class="card-title">ATAR - Based on Staus</h5>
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
            AuditDisplayDashboardCards();
            DisplayAuditPlanMonthCount();
            AuditPlanStatusCount();
            DisplayAuditReportMonthCount();
            DisplayAuditReportStatusCount();
            DisplayAtarMonthCount();
            AtarStatusCount();
        });

        function AuditDisplayDashboardCards(company_id = "", location_id = "", unit_id = "", department_id = "",
            start_date = "", end_date = "") {

            var url = "<?php echo e(admin_url('audit/dashboard/AuditDisplayCardDashboard')); ?>";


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
                    if (response.AuditPlanStatus) {
                        let ps = response.AuditPlanStatus;
                        let audit_total = parseInt(ps.audit_total) || 0;
                        let closingPercentage = parseFloat(ps.audit_closing_percentage) || 0;
                        $('#auditplan_total').html(audit_total);
                        $('#auditplan_closure').html(closingPercentage.toFixed(2));

                    }
                    if (response.AuditReportCard) {
                        let rs = response.AuditReportCard;
                        let report_total = parseInt(rs.auditreport_total) || 0;
                        let report_closure = parseFloat(rs.auditreport_closing_percentage) || 0;
                        $('#auditreport_total').html(report_total);
                        $('#auditreport_closure').html(report_closure.toFixed(2));
                    }
                    if (response.AuditAtarCard) {
                        let at = response.AuditAtarCard;
                        let atar_total = parseInt(at.auditatar_total) || 0;
                        let atar_closure = parseFloat(at.auditatar_closing_percentage) || 0;
                        $('#auditatar_total').html(atar_total);
                        $('#auditatar_closure').html(atar_closure.toFixed(2));
                    }
                },

                error: function(xhr, status, error) {
                    console.error("Error fetching data: ", error);
                }
            });
        }


        //plan  barchat
        var auditPlanMonthchart = null;

        function DisplayAuditPlanMonthCount(company_id = "", location_id = "", unit_id = "", start_date = "", end_date =
            "") {
            var url = "<?php echo e(admin_url('audit/dashboard/AuditPlanMonth')); ?>";
            $('#auditplanmonth').html('');
            if (auditPlanMonthchart) {
                auditPlanMonthchart.destroy();
                auditPlanMonthchart = null;
            }
            $.ajax({
                type: 'GET',
                url: url,
                data: {
                    company_id: company_id,
                    location_id: location_id,
                    unit_id: unit_id,
                    start_date: start_date,
                    end_date: end_date
                },
                dataType: 'json',
                success: function(formattedData) {
                    let maxValue = Math.max(...formattedData.series[0].data);
                    if (
                        !formattedData ||
                        !formattedData.series ||
                        formattedData.series[0].data.every(v => v === 0)
                    ) {
                        $('#auditplanmonth').html(`
                            <div class="d-flex justify-content-center align-items-center h-100 text-danger fw-bold">
                                No Data Found
                            </div>
                        `);
                        return;
                    }
                    auditPlanMonthchart = new ApexCharts(
                        document.querySelector("#auditplanmonth"), {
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
                                            filename: "Audit_Plan_Monthwise",
                                            headerCategory: "Month",
                                            headerValue: "Audit Count"
                                        },
                                        svg: {
                                            filename: "Audit_Plan_Monthwise"
                                        },
                                        png: {
                                            filename: "Audit_Plan_Monthwise"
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
                                            start_date: start_date,
                                            end_date: end_date
                                        });
                                        window.location.href =
                                            "<?php echo e(admin_url('audit/audit_plan/list')); ?>?" +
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
                                    formatter: val => val + "Audit Plan"
                                }
                            }
                        }
                    );

                    auditPlanMonthchart.render();
                },
                error: function(xhr) {
                    console.error("AJAX error:", xhr.responseText);
                    $('#projectMonth').html(
                        "<div class='text-danger fw-bold text-center'>Failed to load data</div>"
                    );
                }
            });
        }

        //plan  piechat
        var auditplanstatuschart = null;

        function AuditPlanStatusCount(company_id = "", location_id = "", unit_id = "", start_date = "", end_date = "") {

            var url = "<?php echo e(admin_url('audit/dashboard/AuditPlanStatusCount')); ?>";

            $('#auditplanStatus').html("");

            if (auditplanstatuschart) {
                auditplanstatuschart.destroy();
                auditplanstatuschart = null;
            }

            $.ajax({
                type: 'GET',
                url: url,

                data: {
                    company_id: company_id,
                    location_id: location_id,
                    unit_id: unit_id,
                    start_date: start_date,
                    end_date: end_date
                },
                success: function(response) {

                    let data = response.status_data || [];

                    if (!Array.isArray(data) || data.length === 0) {
                        $('#auditplanStatus').html(
                            "<div class='d-flex justify-content-center align-items-center h-100 text-danger fw-bold'>No Data Found</div>"
                        );
                        return;
                    }

                    let labels = data.map(item => item.status);
                    let values = data.map(item => Number(item.count));

                    // ✅ IMPORTANT: Check total count
                    let total = values.reduce((a, b) => a + b, 0);

                    if (total === 0) {
                        $('#auditplanStatus').html(
                            "<div class='d-flex justify-content-center align-items-center h-100 text-danger fw-bold'>No Data Found</div>"
                        );
                        return;
                    }

                    let container = document.querySelector("#auditplanStatus");

                    if (!container) {
                        console.error("Chart container not found");
                        return;
                    }

                    auditplanstatuschart = new ApexCharts(container, {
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
                                            filename: "Overall_Status",
                                            headerCategory: "Status",
                                            headerValue: "Count"
                                        },
                                        svg: {
                                            filename: "Overall_Status"
                                        },
                                        png: {
                                            filename: "Overall_Status"
                                        }
                                    }
                                },
                            events: {
                                dataPointSelection: function(event, chartContext, config) {

                                    let selectedStatus =
                                        chartContext.w.globals.labels[config.dataPointIndex];

                                    let statusMap = {
                                        'Drafted': 0,
                                        'Waiting for Approval': 1,
                                        'Approved': 2,
                                        'Rejected': 3
                                    };

                                    let audit_status = statusMap[selectedStatus];

                                    if (audit_status === undefined) return;

                                    let params = new URLSearchParams({
                                        audit_plan_app_status: audit_status,
                                        company: company_id,
                                        location: location_id,
                                        unit: unit_id,
                                        start_date: start_date,
                                        end_date: end_date
                                    });

                                    window.location.href =
                                        "<?php echo e(admin_url('audit/audit_plan/list')); ?>?" +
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
                            '#e74c3c'
                        ]
                    });

                    auditplanstatuschart.render();
                },


                error: function(xhr) {
                    console.error("Error fetching status chart:", xhr.responseText);
                    $('#auditplanStatus').html(
                        "<div class='d-flex justify-content-center align-items-center h-100 text-danger'>Failed to load data</div>"
                    );
                }
            });
        }

        //report  barchat
        var auditReportMonthChart = null;

        function DisplayAuditReportMonthCount(company_id = "", location_id = "", unit_id = "", department_id = "",
            start_date = "", end_date = "") {

            var url = "<?php echo e(admin_url('audit/dashboard/AuditReportMonthCount')); ?>";

            // Clear container
            $('#auditReportMonthChart').html('');

            // Destroy old chart if exists
            if (auditReportMonthChart) {
                auditReportMonthChart.destroy();
                auditReportMonthChart = null;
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
                    let maxValue = Math.max(...formattedData.series[0].data);
                    // No data case (SAME AS PROJECT)
                    if (
                        !formattedData ||
                        !formattedData.series ||
                        formattedData.series[0].data.every(v => v === 0)
                    ) {
                        $('#auditReportMonthChart').html(`
                    <div class="d-flex justify-content-center align-items-center h-100 text-danger fw-bold">
                        No Data Found
                    </div>
                `);
                        return;
                    }

                    auditReportMonthChart = new ApexCharts(
                        document.querySelector("#auditReportMonthChart"), {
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
                                            filename: "Audit_Report_Status",
                                            headerCategory: "Status",
                                            headerValue: "Count"
                                        },
                                        svg: {
                                            filename: "Audit_Report_Status"
                                        },
                                        png: {
                                            filename: "Audit_Report_Status"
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
                                            end_date: end_date
                                        });

                                        window.location.href =
                                            "<?php echo e(admin_url('audit/audit_report/list')); ?>?" +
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
                            colors: ['#2ecc71'],
                            dataLabels: {
                                enabled: false
                            },
                            tooltip: {
                                y: {
                                    formatter: val => val + " Audit Report"
                                }
                            }
                        }
                    );

                    auditReportMonthChart.render();
                },
                error: function(xhr) {
                    console.error("AJAX error:", xhr.responseText);
                    $('#auditReportMonthChart').html(
                        "<div class='text-danger fw-bold text-center'>Failed to load data</div>"
                    );
                }
            });
        }
        //report  piechat
        var auditreportstatuschart = null;

        function DisplayAuditReportStatusCount(company_id = "", location_id = "", unit_id = "", department_id = "",
            start_date = "", end_date = "") {

            let url = "<?php echo e(admin_url('audit/dashboard/AuditReportStatus')); ?>";

            $('#auditreportstatus').html("");

            if (auditreportstatuschart) {
                auditreportstatuschart.destroy();
                auditreportstatuschart = null;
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
                success: function(response) {

                    let data = response.status_data || [];

                    if (!Array.isArray(data) || data.length === 0) {
                        $('#auditreportstatus').html(
                            "<div class='d-flex justify-content-center align-items-center h-100 text-danger fw-bold'>No Data Found</div>"
                        );
                        return;
                    }

                    let labels = data.map(v => v.status);
                    let values = data.map(v => Number(v.count));

                    // ✅ IMPORTANT: Check total count
                    let total = values.reduce((a, b) => a + b, 0);

                    if (total === 0) {
                        $('#auditreportstatus').html(
                            "<div class='d-flex justify-content-center align-items-center h-100 text-danger fw-bold'>No Data Found</div>"
                        );
                        return;
                    }

                    let statusMap = {
                        'Waiting For Audit Plan Approval': 1,
                        'Audit Plan Rejected': 2,
                        'Auditor Approval/Request Reschedule': 3,
                        'Waiting For Reschedule': 4,
                        'Waiting For Reschedule Approval': 5,
                        'Waiting For Audit Report': 6,
                        'Audit Report Drafted': 7,
                        'Waiting For Department Head Approval': 8,
                        'Waiting For Plant Head Approval': 9,
                        'Department Head Approval Rejected': 10,
                        'Audit Report Completed': 11,
                        'Plant Head Approval Rejected': 12
                    };

                    auditreportstatuschart = new ApexCharts(
                        document.querySelector("#auditreportstatus"), {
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
                                            filename: "Audit_Report_Status",
                                            headerCategory: "Status",
                                            headerValue: "Count"
                                        },
                                        svg: {
                                            filename: "Audit_Report_Status"
                                        },
                                        png: {
                                            filename: "Audit_Report_Status"
                                        }
                                    }
                                },
                                events: {
                                    dataPointSelection: function(event, chartContext, config) {

                                        let selectedStatus =
                                            chartContext.w.globals.labels[config.dataPointIndex];

                                        let audit_status = statusMap[selectedStatus] ?? '';
                                        if (!audit_status) return;

                                        let params = new URLSearchParams({
                                            audit_plan_app_status: audit_status,
                                            company: company_id,
                                            location: location_id,
                                            unit: unit_id,
                                            department: department_id,
                                            start_date: start_date,
                                            end_date: end_date
                                        });

                                        window.location.href =
                                            "<?php echo e(admin_url('audit/audit_report/list')); ?>?" +
                                            params.toString();
                                    }
                                }
                            },
                            labels: labels,
                            series: values,
                            legend: {
                                position: 'bottom',
                                fontSize: '13px'
                            },
                            colors: [
                                '#f39c12',
                                '#e74c3c',
                                '#f1c40f',
                                '#3498db',
                                '#9b59b6',
                                '#e67e22',
                                '#16a085',
                                '#2ecc71',
                                '#1abc9c',
                                '#c0392b',
                                '#27ae60',
                                '#8e44ad'
                            ],
                            tooltip: {
                                y: {
                                    formatter: val => val + " Audit Reports"
                                }
                            }
                        }
                    );

                    auditreportstatuschart.render();
                },

                error: function(xhr) {
                    console.error("Audit report status error:", xhr.responseText);
                    $('#auditreportstatus').html(
                        "<div class='d-flex justify-content-center align-items-center h-100 text-danger'>Failed to load data</div>"
                    );
                }
            });
        }

        //atar barchart
        var atarMonthChart = null;

        function DisplayAtarMonthCount(company_id = "", location_id = "", unit_id = "", start_date = "", end_date = "") {
            var url = "<?php echo e(admin_url('audit/dashboard/AtarMonthchart')); ?>";
            $('#atarmonthbar').html('');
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
                    start_date: start_date,
                    end_date: end_date
                },
                dataType: 'json',
                success: function(formattedData) {
                    let maxValue = Math.max(...formattedData.series[0].data);
                    if (
                        !formattedData ||
                        !formattedData.series ||
                        formattedData.series[0].data.every(v => v === 0)
                    ) {
                        $('#atarmonthbar').html(`
                            <div class="d-flex justify-content-center align-items-center h-100 text-danger fw-bold">
                                No Data Found
                            </div>
                        `);
                        return;
                    }
                    atarMonthChart = new ApexCharts(
                        document.querySelector("#atarmonthbar"), {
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
                                            filename: "Audit_ATAR_Monthwise",
                                            headerCategory: "Month",
                                            headerValue: "ATAR Count"
                                        },
                                        svg: {
                                            filename: "Audit_ATAR_Monthwise"
                                        },
                                        png: {
                                            filename: "Audit_ATAR_Monthwise"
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
                                            start_date: start_date,
                                            end_date: end_date
                                        });
                                        window.location.href =
                                            "<?php echo e(admin_url('audit/atar/list')); ?>?" +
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
                                    formatter: val => val + "Audit ATAR"
                                }
                            }
                        }
                    );

                    atarMonthChart.render();
                },
                error: function(xhr) {
                    console.error("AJAX error:", xhr.responseText);
                    $('#atarmonthbar').html(
                        "<div class='text-danger fw-bold text-center'>Failed to load data</div>"
                    );
                }
            });
        }


        // ATAR Pie Chart
        var atarstatuschart = null;

        function AtarStatusCount(company_id = "", location_id = "", unit_id = "", start_date = "", end_date = "") {

            var url = "<?php echo e(admin_url('audit/dashboard/AtarStatusCount')); ?>";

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

                    // ✅ IMPORTANT: Check total count
                    let total = values.reduce((a, b) => a + b, 0);

                    if (total === 0) {
                        $('#atarStatus').html(
                            "<div class='d-flex justify-content-center align-items-center h-100 text-danger fw-bold'>No Data Found</div>"
                        );
                        return;
                    }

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

                                    let statusMap = {
                                        'CA Pending': 1,
                                        'Waiting For Approval': 2,
                                        'CA Closed': 3,
                                        'CA Rejected': 4,
                                        'Overdue': 5
                                    };

                                    let atar_status = statusMap[selectedStatus];

                                    // ✅ Important: allow 0 if ever used
                                    if (atar_status === undefined) return;

                                    let params = new URLSearchParams({
                                        audit_app_status: atar_status,
                                        company: company_id,
                                        location: location_id,
                                        unit: unit_id,
                                        start_date: start_date,
                                        end_date: end_date
                                    });

                                    window.location.href =
                                        "<?php echo e(admin_url('audit/atar/list')); ?>?" +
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
                            '#f39c12', // CA Pending
                            '#3498db', // Waiting
                            '#2ecc71', // Closed
                            '#e74c3c', // Rejected
                            '#c0392b' // Overdue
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
            let start_date = $('#start_date').val();
            let end_date = $('#end_date').val();

            // Audit cards
            AuditDisplayDashboardCards(company_id, location_id, unit_id, department_id, start_date, end_date);

            // Audit month chart
            DisplayAuditPlanMonthCount(company_id, location_id, unit_id, start_date, end_date);
            DisplayAtarMonthCount(company_id, location_id, unit_id, start_date, end_date);
            AtarStatusCount(company_id, location_id, unit_id, start_date, end_date);

            AuditPlanStatusCount(company_id, location_id, unit_id, start_date, end_date);


            DisplayAuditReportMonthCount(company_id, location_id, unit_id, department_id, start_date, end_date);

            DisplayAuditReportStatusCount(company_id, location_id, unit_id, department_id, start_date, end_date);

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


        $('.auditplancard1').on('click', function() {
            cardRedirectUrl("<?php echo e(admin_url('audit/audit_plan/list')); ?>");
        });
        $('.auditreportcard').on('click', function() {
            cardRedirectUrl("<?php echo e(admin_url('audit/audit_report/list')); ?>");
        });
        $('.atarcard').on('click', function() {
            cardRedirectUrl("<?php echo e(admin_url('audit/atar/list')); ?>");
        });
    </script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('admin.layouts.layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp8.2\htdocs\NeoEHS_Laravel_Complete_Pack\resources\views\audit_management\dashboard\dashboard.blade.php ENDPATH**/ ?>