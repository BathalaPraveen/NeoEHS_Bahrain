<?php $__env->startSection('title', 'Dashboard'); ?>
<?php $__env->startSection('pageurl', admin_url('project_management/dashboard')); ?>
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
                            <li class="breadcrumb-item " aria-current="page">Project Management</li>
                            <li class="breadcrumb-item active" aria-current="page">Project Dashboard</li>
                        </ol>
                    </nav>
                </div>
            </div>
            <div class="card mainCard border-top border-0 border-4 border-primary">
                <div class="card-header">
                    <div class="card-header d-flex justify-content-between align-items-center p-0 border-0">
                        <h5 class="card-title mb-0">Project Dashboard</h5>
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
                                <div class="col col-md-4 project_total" style="cursor: pointer;">
                                    <div class="card card-dashbaord " style="border-radius: 10px;">
                                        <div class="card-body">
                                            <div class="d-flex align-items-center">
                                                <div class="flex-grow-1">
                                                    <div class="media-body m-0" style="flex: 1; text-align: left;">
                                                        <p class="dashboard_metric_name mb-0" style="font-weight: bold;">Project
                                                        </p>
                                                        <h4 class="font-weight: bold countclass my-0 mb-0 text-black" id="project_total">
                                                        </h4>
                                                    </div>
                                                    <p class="text-success mt-1 mb-0 font-13" id="project_pending_count">Closure Percentage <span
                                                            class="text-success font-14" id="insp_closure">0.00</span>%
                                                    </p>
                                                </div>
                                                <div class="maindash-widgets-icons text-white"
                                                    style="background-color:#FFEDBF;"><i
                                                        class="dashboardmetriciconfas fas fa-project-diagram mr-1"></i>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col col-md-4 task_total" style="cursor: pointer;">
                                    <div class="card card-dashbaord " style="border-radius: 10px;">
                                        <div class="card-body">
                                            <div class="d-flex align-items-center">
                                                <div class="flex-grow-1">
                                                    <div class="media-body m-0" style="flex: 1; text-align: left;">
                                                        <p class="dashboard_metric_name mb-0" style="font-weight: bold;">Project Task
                                                        </p>
                                                        <h4 class="font-weight: bold countclass my-0 mb-0 text-black" id="task_total">
                                                        </h4>
                                                    </div>
                                                    <p class="text-success mt-1 mb-0 font-13" id="task_pending_count">Closure Percentage <span
                                                            class="text-success font-14" id="insp_closure">0.00</span>%
                                                    </p>
                                                </div>
                                                <div class="maindash-widgets-icons text-white"
                                                    style="background-color:#FFEDBF;"><i
                                                        class="dashboardmetriciconfas fas fa-list-check mr-1"></i>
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
                <div class="col-md-12 mb-3">
                    <div class="card radius-10 card-8-gradient">
                        <div class="card-header">
                            <h5 class="card-title">Project Calendar</h5>
                        </div>
                        <div class="card-body" id="projectCalendar"></div>
                    </div>
                </div>
            </div>
            <div class="row align-items-stretch">
                 <div class="col-md-8 mb-3">
                    <div class="card radius-10 card-8-gradient">
                        <div class="card-header">
                            <h5 class="card-title">Project Report - Based on Months</h5>
                        </div>
                        <div class="card-body" id="projectMonth"></div>
                    </div>
                </div>
                <div class="col-md-4 mb-3">
                    <div class="card radius-10 card-8-gradient">
                        <div class="card-header">
                            <h5 class="card-title">Project Report - Based on Staus</h5>
                        </div>
                        <div class="card-body" id="projectStatus"></div>
                    </div>
                </div>
            </div>
            <div class="row align-items-stretch">
                <div class="col-lg-8 mb-3">
                    <div class="card radius-10 card-8-gradient">
                        <div class="card-header">
                            <h5 class="card-title">Task Report - Based on Months</h5>
                        </div>
                        <div class="card-body" id="taskMonthChart">
                        </div>
                    </div>
                </div>
                <div class="col-md-4 mb-3">
                    <div class="card radius-10 card-8-gradient">
                        <div class="card-header">
                            <h5 class="card-title">Task Report - Based on Status</h5>
                        </div>
                        <div class="card-body" id="taskStatus"></div>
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
                ProjectDisplayDashboardCount();
                DisplayProjectCalendar();
                DisplayProjectMonthCount();
                ProjectDisplayStatusCount();
                DisplayTaskMonthCount();
                DisplayTaskStatusCount();
            });

            function ProjectDisplayDashboardCount(company_id = "", location_id = "", unit_id = "", department_id = "",start_date = "", end_date = "") {

                var url = "<?php echo e(admin_url('project_management/dashboard/ProjectDisplayCardDashboard')); ?>";

                // Reset UI

                $('#project_pending_count').html(
                    'Closure Percentage <span class="text-success font-14">0.00</span>%'
                );
                $('#task_pending_count').html(
                    'Closure Percentage <span class="text-success font-14">0.00</span>%'
                );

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
                        console.log(response);

                        /* ---------------- PROJECT CARD ---------------- */
                        if (response.ProjectStatus) {
                            let ps = response.ProjectStatus;

                            let projectTotal = parseInt(ps.project_total) || 0;
                            let projectCompleted = parseInt(ps.project_pending_count) || 0;

                            let projectClosure = projectTotal > 0 ?
                                ((projectCompleted / projectTotal) * 100).toFixed(2) :
                                '0.00';

                            $('#project_total').html(projectTotal);
                            $('#project_pending_count').html(
                                'Closure Percentage <span class="text-success font-14">' +
                                projectClosure +
                                '</span>%'
                            );
                        }

                        /* ---------------- TASK CARD ---------------- */
                        if (response.TaskStatus) {
                            let ts = response.TaskStatus;

                            let taskTotal = parseInt(ts.task_total) || 0;
                            let taskCompleted = parseInt(ts.task_pending_count) || 0;

                            let taskClosure = taskTotal > 0 ?
                                ((taskCompleted / taskTotal) * 100).toFixed(2) :
                                '0.00';

                            $('#task_total').html(taskTotal);
                            $('#task_pending_count').html(
                                'Closure Percentage <span class="text-success font-14">' +
                                taskClosure +
                                '</span>%'
                            );
                        }
                    },
                    error: function(xhr, status, error) {
                        console.error("Error fetching data: ", error);
                    }
                });
            }

            var projectCalendar = null;

            function DisplayProjectCalendar(company_id = "", location_id = "", unit_id = "", department_id = "",
            start_date = "", end_date = "") {

                var url = "<?php echo e(admin_url('project_management/dashboard/ProjectCalendar')); ?>";

                $('#projectCalendar').html('');

                if (projectCalendar) {
                    projectCalendar.destroy();
                    projectCalendar = null;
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
                            $('#projectCalendar').html(`
                    <div class="d-flex justify-content-center align-items-center h-100 text-danger fw-bold">
                        No Data Found
                    </div>
                `);
                            return;
                        }

                        projectCalendar = new FullCalendar.Calendar(
                            document.getElementById('projectCalendar'), {
                                initialView: 'dayGridMonth',
                                height: 'auto',          // 👈 KEY
                                expandRows: true,        // fill available space
                                contentHeight: 'auto',   // no internal scroll
                                aspectRatio: 1.8,        // optional: controls height/width ratio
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
                                    });

                                    window.location.href =
                                        "<?php echo e(admin_url('project_management/project/list')); ?>" +
                                        info.event.id + '?' + params.toString();
                                }
                            }
                        );

                        projectCalendar.render();
                    },
                    error: function(xhr) {
                        console.error("Calendar error:", xhr.responseText);
                        $('#projectCalendar').html(
                            "<div class='text-danger fw-bold text-center'>Failed to load data</div>"
                        );
                    }
                });
            }

            var projectMonthChart = null;

            function DisplayProjectMonthCount(company_id = "", location_id = "", unit_id = "", department_id = "",
            start_date = "", end_date = "") {

                var url = "<?php echo e(admin_url('project_management/dashboard/ProjectMonthCount')); ?>";

                // Clear container
                $('#projectMonth').html('');

                // Destroy old chart if exists
                if (projectMonthChart) {
                    projectMonthChart.destroy();
                    projectMonthChart = null;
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

                        // No data case
                        if (
                            !formattedData ||
                            !formattedData.series ||
                            formattedData.series[0].data.every(v => v === 0)
                        ) {
                            $('#projectMonth').html(`
                            <div class="d-flex justify-content-center align-items-center h-100 text-danger fw-bold">
                                No Data Found
                            </div>
                        `);
                            return;
                        }

                        projectMonthChart = new ApexCharts(
                            document.querySelector("#projectMonth"), {
                                chart: {
                                    type: 'bar',
                                    height: 320,
                                    toolbar: {
                                        show: true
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
                                                "<?php echo e(admin_url('project_management/project/list')); ?>?" +
                                                params.toString();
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
                                    position: 'bottom'
                                },
                                colors: ['#536bf5'],
                                dataLabels: {
                                    enabled: false
                                },
                                tooltip: {
                                    y: {
                                        formatter: val => val + " Projects"
                                    }
                                }
                            }
                        );

                        projectMonthChart.render();
                    },
                    error: function(xhr) {
                        console.error("AJAX error:", xhr.responseText);
                        $('#projectMonth').html(
                            "<div class='text-danger fw-bold text-center'>Failed to load data</div>"
                        );
                    }
                });
            }

            var projectStatusChart = null;

            function ProjectDisplayStatusCount(company_id = "", location_id = "", unit_id = "", department_id = "",
            start_date = "", end_date = "") {

                var url = "<?php echo e(admin_url('project_management/dashboard/ProjectStatusCount')); ?>";

                // Reset UI
                $('#projectStatus').html(
                    ""
                );

                // Destroy old chart
                if (projectStatusChart) {
                    projectStatusChart.destroy();
                    projectStatusChart = null;
                }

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
                        console.log(response);

                        if (!response || !response.status_data || response.status_data.length === 0) {
                            $('#projectStatus').html(
                                "<div class='d-flex justify-content-center align-items-center h-100 text-danger fw-bold'>No Data Found</div>"
                            );
                            return;
                        }

                        let labels = response.status_data.map(item => item.status);
                        let values = response.status_data.map(item => Number(item.count));

                        let statusMap = {
                            'Scheduled': 1,
                            'In Progress': 2,
                            'Completed': 3,
                            'Overdue': 4
                        };

                        projectStatusChart = new ApexCharts(
                            document.querySelector("#projectStatus"), {
                                chart: {
                                    type: 'pie',
                                    height: 300,
                                    events: {
                                        dataPointSelection: function(event, chartContext, config) {

                                            let selectedStatus =
                                                chartContext.w.globals.labels[config.dataPointIndex];

                                            let project_status = statusMap[selectedStatus] ?? '';

                                            let params = new URLSearchParams({
                                                project_status: project_status,
                                                company: company_id,
                                                location: location_id,
                                                unit: unit_id,
                                                department: department_id,
                                                start_date: start_date,
                                                end_date: end_date,
                                            });

                                            window.location.href =
                                                "<?php echo e(admin_url('project_management/project/list')); ?>?" +
                                                params.toString();
                                        }
                                    }
                                },
                                labels: labels,
                                series: values,
                                legend: {
                                    position: 'bottom'
                                },
                                colors: ['#3498db', '#f1c40f', '#2ecc71', '#e74c3c'],
                                tooltip: {
                                    y: {
                                        formatter: val => val + " Projects"
                                    }
                                }
                            }
                        );

                        projectStatusChart.render();
                    },
                    error: function(xhr, status, error) {
                        console.error("Error fetching status chart:", error);
                        $('#projectStatus').html(
                            "<div class='d-flex justify-content-center align-items-center h-100 text-danger'>Failed to load data</div>"
                        );
                    }
                });
            }

            var taskMonthChart = null;

            function DisplayTaskMonthCount(company_id = "", location_id = "", unit_id = "", department_id = "",
            start_date = "", end_date = "") {

                var url = "<?php echo e(admin_url('project_management/dashboard/TaskMonthCount')); ?>";

                // Clear container
                $('#taskMonthChart').html('');

                // Destroy old chart if exists
                if (taskMonthChart) {
                    taskMonthChart.destroy();
                    taskMonthChart = null;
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

                        // No data case (SAME AS PROJECT)
                        if (
                            !formattedData ||
                            !formattedData.series ||
                            formattedData.series[0].data.every(v => v === 0)
                        ) {
                            $('#taskMonthChart').html(`
                    <div class="d-flex justify-content-center align-items-center h-100 text-danger fw-bold">
                        No Data Found
                    </div>
                `);
                            return;
                        }

                        taskMonthChart = new ApexCharts(
                            document.querySelector("#taskMonthChart"), {
                                chart: {
                                    type: 'bar',
                                    height: 320,
                                    toolbar: {
                                        show: true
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
                                                "<?php echo e(admin_url('project_management/task/list')); ?>?" +
                                                params.toString();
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
                                    position: 'bottom'
                                },
                                colors: ['#536bf5'],
                                dataLabels: {
                                    enabled: false
                                },
                                tooltip: {
                                    y: {
                                        formatter: val => val + " Tasks"
                                    }
                                }
                            }
                        );

                        taskMonthChart.render();
                    },
                    error: function(xhr) {
                        console.error("AJAX error:", xhr.responseText);
                        $('#taskMonthChart').html(
                            "<div class='text-danger fw-bold text-center'>Failed to load data</div>"
                        );
                    }
                });
            }

            var taskStatusChart = null;

            function DisplayTaskStatusCount(company_id = "", location_id = "", unit_id = "", department_id = "",
            start_date = "", end_date = "") {

                let url = "<?php echo e(admin_url('project_management/dashboard/TaskStatusCount')); ?>";

                // Loading UI
                $('#taskStatus').html(
                    ""
                );

                // Destroy old chart
                if (taskStatusChart) {
                    taskStatusChart.destroy();
                    taskStatusChart = null;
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

                        if (!response || !response.status_data || response.status_data.length === 0) {
                            $('#taskStatus').html(
                                "<div class='d-flex justify-content-center align-items-center h-100 text-danger fw-bold'>No Data Found</div>"
                            );
                            return;
                        }

                        let labels = response.status_data.map(v => v.status);
                        let values = response.status_data.map(v => Number(v.count));

                        // Task status mapping (based on your system)
                        let statusMap = {
                            'Pending': 1,
                            'Irrelevant': 2,
                            'Approved & Closed': 3,
                            'CA Pending': 4,
                            'Waiting for Approval': 5,
                            'Rejected': 7,
                            'Overdue': 8,
                            'Closed': 9
                        };

                        taskStatusChart = new ApexCharts(
                            document.querySelector("#taskStatus"), {
                                chart: {
                                    type: 'pie',
                                    height: '300',
                                    events: {
                                        dataPointSelection: function(event, chartContext, config) {

                                            let selectedStatus =
                                                chartContext.w.globals.labels[config.dataPointIndex];

                                            let task_status = statusMap[selectedStatus] ?? '';

                                            let params = new URLSearchParams({
                                                task_status: task_status,
                                                company: company_id,
                                                location: location_id,
                                                unit: unit_id,
                                                department: department_id,
                                                start_date: start_date,
                                                end_date: end_date,
                                            });

                                            window.location.href =
                                                "<?php echo e(admin_url('project_management/task/list')); ?>?" +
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
                                    '#f39c12', // Pending
                                    '#9b59b6', // Irrelevant
                                    '#2ecc71', // Approved & Closed
                                    '#e67e22', // CA Pending
                                    '#3498db', // Waiting
                                    '#e74c3c', // Rejected
                                    '#c0392b', // Overdue
                                    '#27ae60' // Closed
                                ],
                                tooltip: {
                                    y: {
                                        formatter: val => val + " Tasks"
                                    }
                                }
                            }
                        );

                        taskStatusChart.render();
                    },
                    error: function(xhr) {
                        console.error("Task status error:", xhr.responseText);
                        $('#taskStatus').html(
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

                // Project cards
                ProjectDisplayDashboardCount(company_id, location_id, unit_id, department_id, start_date, end_date);
                DisplayProjectCalendar(company_id, location_id, unit_id, department_id, start_date, end_date);

                // Project month chart
                DisplayProjectMonthCount(company_id, location_id, unit_id, department_id, start_date, end_date);

                ProjectDisplayStatusCount(company_id, location_id, unit_id, department_id, start_date, end_date);


                DisplayTaskMonthCount(company_id, location_id, unit_id, department_id, start_date, end_date);

                DisplayTaskStatusCount(company_id, location_id, unit_id, department_id, start_date, end_date);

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

            $('.project_total').on('click', function() {
                cardRedirectUrl("<?php echo e(admin_url('project_management/project/list')); ?>");
            });

            $('.task_total').on('click', function() {
                cardRedirectUrl("<?php echo e(admin_url('project_management/task/list')); ?>");
            });
        </script>
    <?php $__env->stopPush(); ?>

<?php echo $__env->make('admin.layouts.layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp8.2\htdocs\NeoEHS_Laravel_Complete_Pack\resources\views/project_management/dashboard/dashboard.blade.php ENDPATH**/ ?>