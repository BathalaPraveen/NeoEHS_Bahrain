<?php $__env->startSection('title', 'Policy Dasboard'); ?>
<?php $__env->startSection('pageurl', admin_url('policy/dashboard')); ?>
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
                            <li class="breadcrumb-item " aria-current="page">Policy Management</li>
                            <li class="breadcrumb-item active" aria-current="page">Policy Dashboard</li>
                        </ol>
                    </nav>
                </div>
            </div>
            <div class="card mainCard border-top border-0 border-4 border-primary">
                <div class="card-header">
                    <div class="card-header d-flex justify-content-between align-items-center p-0 border-0">
                        <h5 class="card-title mb-0">Policy Dashboard</h5>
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
                                <div class="col col-md-4 policycard" style="cursor: pointer;">
                                    <div class="card card-dashbaord " style="border-radius: 10px;">
                                        <div class="card-body">
                                            <div class="d-flex align-items-center">
                                                <div class="flex-grow-1">
                                                    <div class="media-body m-0" style="flex: 1; text-align: left;">
                                                        <p class="dashboard_metric_name mb-0" style="font-weight: bold;">
                                                            <?php echo e(isset($masterLink[0]['name']) ? $masterLink[0]['name'] : ''); ?>

                                                        </p>
                                                        <h4 class="font-weight: bold my-0 mb-0 text-black countclass"
                                                            id="policy_total">
                                                            <?php echo e(isset($masterLink[0]['count']) ? $masterLink[0]['count'] : 0); ?>

                                                        </h4>
                                                    </div>
                                                    <p class="text-success mt-1 mb-0 font-13"id="machinecard">Closure
                                                        Percentage <span class="text-success font-14"
                                                            id="policy_closure">0.00</span>%
                                                    </p>
                                                </div>
                                                <div class="maindash-widgets-icons text-white"
                                                    style="background-color:#FFEDBF;"><i
                                                        class="dashboardmetriciconfas fas fa-file-contract mr-1"></i>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col col-md-4 assigncard" style="cursor: pointer;">
                                    <div class="card card-dashbaord " style="border-radius: 10px;">
                                        <div class="card-body">
                                            <div class="d-flex align-items-center">
                                                <div class="flex-grow-1">
                                                    <div class="media-body m-0" style="flex: 1; text-align: left;">
                                                        <p class="dashboard_metric_name mb-0" style="font-weight: bold;">
                                                            <?php echo e(isset($masterLink[1]['name']) ? $masterLink[1]['name'] : ''); ?>

                                                        </p>
                                                        <h4 class="font-weight: bold my-0 mb-0 text-black countclass"
                                                            id="assign_total">
                                                            <?php echo e(isset($masterLink[1]['count']) ? $masterLink[1]['count'] : 0); ?>

                                                        </h4>
                                                    </div>
                                                    <p class="text-success mt-1 mb-0 font-13"id="auditplancard">Closure
                                                        Percentage <span class="text-success font-14"
                                                            id="assign_closure">0.00</span>%
                                                    </p>
                                                </div>
                                                <div class="maindash-widgets-icons text-white"
                                                    style="background-color:#FFEDBF;"><i
                                                        class="dashboardmetriciconfas fas fa-clipboard-check mr-1"></i>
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
                            <h5 class="card-title">Policy - Based on Months</h5>
                        </div>
                        <div class="card-body" id="policybarchat"></div>
                    </div>
                </div>
                <div class="col-md-4 mb-3">
                    <div class="card radius-10 card-8-gradient">
                        <div class="card-header">
                            <h5 class="card-title">Policy - Based on Status</h5>
                        </div>
                        <div class="card-body" id="policypiechart"></div>
                    </div>
                </div>
            </div>
            <div class="row align-items-stretch">
                <div class="col-lg-8 mb-3">
                    <div class="card radius-10 card-8-gradient">
                        <div class="card-header">
                            <h5 class="card-title">Assign Policy - Based on Months</h5>
                        </div>
                        <div class="card-body" id="assignMonthChart">
                        </div>
                    </div>
                </div>
                <div class="col-md-4 mb-3">
                    <div class="card radius-10 card-8-gradient">
                        <div class="card-header">
                            <h5 class="card-title">Assign Policy - Based on Status</h5>
                        </div>
                        <div class="card-body" id="assignpiechart"></div>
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
            PolicyDisplayDashboardCards();
            DisplayPolicyMonthCount();
            DisplayAssignPolicyMonthCount();
            DisplayPolicyStatusCount();
            DisplayAssignPolicyStatusCount();
        });

        function PolicyDisplayDashboardCards(company_id = "", location_id = "", unit_id = "", department_id = "",
            start_date = "", end_date = "") {
            var url = "<?php echo e(admin_url('policy/dashboard/PolicyDisplayCardDashboard')); ?>";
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

                    if (response.PolicyCard) {
                        let rs = response.PolicyCard;

                        let policy_total = parseInt(rs.policy_total) || 0;
                        let policy_closure = parseFloat(rs.policy_closing_percentage) || 0;

                        $('#policy_total').html(policy_total);
                        $('#policy_closure').html(policy_closure.toFixed(2));
                    }
                    if (response.AssignPolicyCard) {
                        let rs = response.AssignPolicyCard;

                        let assign_total = parseInt(rs.assign_total) || 0;
                        let assign_closure = parseFloat(rs.assign_closing_percentage) || 0;

                        $('#assign_total').html(assign_total);
                        $('#assign_closure').html(assign_closure.toFixed(2));
                    }

                },
                error: function(xhr, status, error) {
                    console.error("Error fetching data: ", error);
                }
            });
        }
        //Policy  barchat
        var PolicyMonthChart = null;

        function DisplayPolicyMonthCount(company_id = "", location_id = "", unit_id = "", department_id = "", start_date =
            "", end_date = "") {
            var url = "<?php echo e(admin_url('policy/dashboard/PolicyMonthBarchat')); ?>";
            $('#policybarchat').html('');
            if (PolicyMonthChart) {
                PolicyMonthChart.destroy();
                PolicyMonthChart = null;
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
                    if (
                        !formattedData ||
                        !formattedData.series ||
                        formattedData.series[0].data.every(v => v === 0)
                    ) {
                        $('#policybarchat').html(`
                            <div class="d-flex justify-content-center align-items-center h-100 text-danger fw-bold">
                                No Data Found
                            </div>
                        `);
                        return;
                    }
                    PolicyMonthChart = new ApexCharts(
                        document.querySelector("#policybarchat"), {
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
                                            filename: "Policy_Monthwise",
                                            headerCategory: "Month",
                                            headerValue: "Policy"
                                        },
                                        svg: {
                                            filename: "Policy_Monthwise"
                                        },
                                        png: {
                                            filename: "Policy_Monthwise"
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
                                            "<?php echo e(admin_url('policy/policylist')); ?>?" +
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
                                    formatter: val => val + "Policy"
                                }
                            }
                        }
                    );
                    PolicyMonthChart.render();
                },
                error: function(xhr) {
                    console.error("AJAX error:", xhr.responseText);
                    $('#policybarchat').html(
                        "<div class='text-danger fw-bold text-center'>Failed to load data</div>"
                    );
                }
            });
        }
        //policy pie chart
        var policypiechart = null;

        function DisplayPolicyStatusCount(company_id = "", location_id = "", unit_id = "", department_id = "",
            start_date = "", end_date = "") {
            let url = "<?php echo e(admin_url('policy/dashboard/policypiechart')); ?>";
            $('#policypiechart').html("");
            if (policypiechart) {
                policypiechart.destroy();
                policypiechart = null;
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
                        $('#policypiechart').html(
                            "<div class='d-flex justify-content-center align-items-center h-100 text-danger fw-bold'>No Data Found</div>"
                        );
                        return;
                    }

                    let labels = data.map(v => v.status);
                    let values = data.map(v => Number(v.count));

                    // ✅ Check if all values are 0
                    let total = values.reduce((a, b) => a + b, 0);

                    if (total === 0) {
                        $('#policypiechart').html(
                            "<div class='d-flex justify-content-center align-items-center h-100 text-danger fw-bold'>No Data Found</div>"
                        );
                        return;
                    }

                    let statusMap = {
                        'Waiting For Approval': 1,
                        'Approved': 2,
                        'Rejected': 3,
                        'Expired': 4
                    };

                    policypiechart = new ApexCharts(
                        document.querySelector("#policypiechart"), {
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
                                            filename: "Policy_Status",
                                            headerCategory: "Status",
                                            headerValue: "Count"
                                        },
                                        svg: {
                                            filename: "Policy_Status"
                                        },
                                        png: {
                                            filename: "Policy_Status"
                                        }
                                    }
                                },
                                events: {
                                    dataPointSelection: function(event, chartContext, config) {
                                        let selectedStatus =
                                            chartContext.w.globals.labels[config.dataPointIndex];

                                        let opertional_status = statusMap[selectedStatus] ?? '';
                                        if (!opertional_status) return;

                                        let params = new URLSearchParams({
                                            opertional_status: opertional_status,
                                            company: company_id,
                                            location: location_id,
                                            unit: unit_id,
                                            department: department_id,
                                            start_date: start_date,
                                            end_date: end_date
                                        });

                                        window.location.href =
                                            "<?php echo e(admin_url('policy/policylist')); ?>?" +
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
                                '#2ecc71',
                                '#e74c3c',
                                '#8e44ad'
                            ],
                            tooltip: {
                                y: {
                                    formatter: val => val + " Policy"
                                }
                            }
                        }
                    );

                    policypiechart.render();
                },

                error: function(xhr) {
                    console.error("Policy status error:", xhr.responseText);
                    $('#policypiechart').html(
                        "<div class='d-flex justify-content-center align-items-center h-100 text-danger'>Failed to load data</div>"
                    );
                }
            });
        }
        //Assign  barchat
        var AssgnMonthChart = null;

        function DisplayAssignPolicyMonthCount(company_id = "", location_id = "", unit_id = "", department_id = "",
            start_date = "", end_date = "") {
            var url = "<?php echo e(admin_url('policy/dashboard/AssignMonthCount')); ?>";
            // Clear container
            $('#assignMonthChart').html('');
            // Destroy old chart if exists
            if (AssgnMonthChart) {
                AssgnMonthChart.destroy();
                AssgnMonthChart = null;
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
                        $('#assignMonthChart').html(`
                    <div class="d-flex justify-content-center align-items-center h-100 text-danger fw-bold">
                        No Data Found
                    </div>
                `);
                        return;
                    }
                    AssgnMonthChart = new ApexCharts(
                        document.querySelector("#assignMonthChart"), {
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
                                            filename: "AssignPolicy_MonthWise",
                                            headerCategory: "Month",
                                            headerValue: "Count"
                                        },
                                        svg: {
                                            filename: "AssignPolicy_MonthWise"
                                        },
                                        png: {
                                            filename: "AssignPolicy_MonthWise"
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
                                            "<?php echo e(admin_url('policy/assignpolicy')); ?>?" +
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
                                    formatter: val => val + "Assign"
                                }
                            }
                        }
                    );
                    AssgnMonthChart.render();
                },
                error: function(xhr) {
                    console.error("AJAX error:", xhr.responseText);
                    $('#assignMonthChart').html(
                        "<div class='text-danger fw-bold text-center'>Failed to load data</div>"
                    );
                }
            });
        }
        // Assign Policy pie chart
        var assignpiechart = null;

        function DisplayAssignPolicyStatusCount(company_id = "", location_id = "", unit_id = "", department_id = "",
            start_date = "", end_date = "") {
            let url = "<?php echo e(admin_url('policy/dashboard/assignpiechart')); ?>";
            $('#assignpiechart').html("");
            if (assignpiechart) {
                assignpiechart.destroy();
                assignpiechart = null;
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
                        $('#assignpiechart').html(
                            "<div class='d-flex justify-content-center align-items-center h-100 text-danger fw-bold'>No Data Found</div>"
                        );
                        return;
                    }

                    let labels = data.map(v => v.status);
                    let values = data.map(v => Number(v.count));

                    // ✅ IMPORTANT: Check total count
                    let total = values.reduce((a, b) => a + b, 0);

                    if (total === 0) {
                        $('#assignpiechart').html(
                            "<div class='d-flex justify-content-center align-items-center h-100 text-danger fw-bold'>No Data Found</div>"
                        );
                        return;
                    }

                    let statusMap = {
                        'Submitted': 1,
                        'Expired': 2
                    };

                    assignpiechart = new ApexCharts(
                        document.querySelector("#assignpiechart"), {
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
                                            filename: "AssignPolicy_Status",
                                            headerCategory: "Status",
                                            headerValue: "Count"
                                        },
                                        svg: {
                                            filename: "AssignPolicy_Status"
                                        },
                                        png: {
                                            filename: "AssignPolicy_Status"
                                        }
                                    }
                                },
                                events: {
                                    dataPointSelection: function(event, chartContext, config) {
                                        let selectedStatus =
                                            chartContext.w.globals.labels[config.dataPointIndex];

                                        let opertional_status = statusMap[selectedStatus] ?? '';
                                        if (!opertional_status) return;

                                        let params = new URLSearchParams({
                                            opertional_status: opertional_status,
                                            company_id: company_id,
                                            location_id: location_id,
                                            unit_id: unit_id,
                                            department_id: department_id,
                                            start_date: start_date,
                                            end_date: end_date
                                        });

                                        window.location.href =
                                            "<?php echo e(admin_url('policy/assignpolicy')); ?>?" +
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
                                '#3498db', // Submitted
                                '#e74c3c' // Expired
                            ],
                            tooltip: {
                                y: {
                                    formatter: val => val + " Assign Policy"
                                }
                            }
                        }
                    );

                    assignpiechart.render();
                },

                error: function(xhr) {
                    console.error("Assign Policy status error:", xhr.responseText);
                    $('#assignpiechart').html(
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
            // Policy cards
            PolicyDisplayDashboardCards(company_id, location_id, unit_id, department_id, start_date, end_date);
            DisplayAssignPolicyMonthCount(company_id, location_id, unit_id, department_id, start_date, end_date);
            DisplayPolicyMonthCount(company_id, location_id, unit_id, department_id, start_date, end_date);
            DisplayPolicyStatusCount(company_id, location_id, unit_id, department_id, start_date, end_date);
            DisplayAssignPolicyStatusCount(company_id, location_id, unit_id, department_id, start_date, end_date);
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
        $('.policycard').on('click', function() {
            cardRedirectUrl("<?php echo e(admin_url('policy/policylist')); ?>");
        });
        $('.assigncard').on('click', function() {
            cardRedirectUrl("<?php echo e(admin_url('policy/assignpolicy')); ?>");
        });
    </script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('admin.layouts.layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp8.2\htdocs\NeoEHS_Laravel_Complete_Pack\resources\views\policy_management\dashboard\dashboard.blade.php ENDPATH**/ ?>