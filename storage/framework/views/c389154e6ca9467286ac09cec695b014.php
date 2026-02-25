<?php $__env->startSection('title', 'Dashboard'); ?>
<?php $__env->startSection('pageurl', admin_url('dashboard')); ?>

<?php $__env->startSection('content'); ?>
<?php $__env->startPush('style'); ?>
<style>
    .page {
        min-height: 0 !important;
    }

    .row {
        --bs-gutter-x: 2rem !important;
    }

    .me-2 {
        margin-right: 1rem !important;
    }

    .card {
        margin-block-end: 0.5rem !important;
    }

    .card-dashboard .card-body {
        padding: 25px;
    }

    .count-value {
        font-size: 15px;
    }

    .mb-0 {
        font-size: 18px;
    }

    .widgets-icons {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 40px;
        height: 40px;
        border-radius: 50%;
    }

    .widgets-icons i {
        font-size: 40px;
    }

    .card-dashboard-1,
    .card-dashboard-2,
    .card-dashboard-3,
    .card-dashboard-4,
    .card-dashboard-5,
    .card-dashboard-6,
    .card-dashboard-7 {
        height: 100px;
        min-height: 120px;
        max-height: 120px;
        overflow: hidden;
        background: white;
    }

    .custom-shadow {
        box-shadow: 0 4px 10px rgba(0, 0, 0, 0.6) !important;
    }

    #LoadOpenCounts,
    #uaucopenclose,
    #statusplan,
    #auditplanstatuswisereport,
    #statusopen,
    #auditreportstatuswise,
    #ncr_ofi_open_close,
    #ncr_ofi_status,
    #auditformopen,
    #auditformstatuswise,
    #inspectionnopenclose,
    #inspectionstatus,
    #inspectionCarOpenClose,
    #inspectioncarstatus,
    {
    height: 500px;
    display: flex;
    flex-direction: column;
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
                        <li class="breadcrumb-item " aria-current="page">Observation</li>
                        <li class="breadcrumb-item active" aria-current="page">Observation Dashboard</li>
                    </ol>
                </nav>
            </div>

        </div>

        <div class="card mainCard border-top border-0 border-4 border-primary">
            <div class="card-header">
                <div class="card-header d-flex justify-content-between align-items-center p-0 border-0">
                    <h5 class="card-title mb-0">Observation Dashboard</h5>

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

            <div class="col-md-12 mb-3 p-2">
                <div class="card radius-10 p-2">
                    <div class="card-body">
                        <div class="row">


                            <!--Inspection-->
                            <div class="col col-md-4 observation_status" style="cursor: pointer;">
                                <div class="card card-dashboard-1 radius-10 p-2 custom-shadow">
                                    <div class="card-body">
                                        <div class="d-flex align-items-center">
                                            <div>
                                                <p class="mb-0 text-primary fw-bold">Observation</p>
                                                <h4 class="my-1 count-value text-black" id="observation_total">Total - 0
                                                </h4>
                                                <p class="my-1 count-value text-black" id="observation_pending_count">
                                                    Pending - 0</p>

                                            </div>
                                            <div class="widgets-icons text-white ms-auto rounded-1 d-flex align-items-center justify-content-center"
                                                style="background: #536bf5; width: 40px; height: 40px;">
                                                <i class="fas fa-magnifying-glass fs-5"></i>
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
                            <h5 class="card-title">Observation Report - Based on Months</h5>
                        </div>
                        <div class="card-body" id="observationMonth"></div>
                    </div>
                </div>

                <div class="col-md-4 mb-3">
                    <div class="card radius-10 card-8-gradient">
                        <div class="card-header">
                            <h5 class="card-title">Observation Based on Status</h5>
                        </div>
                        <div class="card-body" id="ObservationStatusWise"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>



</div>

<?php $__env->startPush('script'); ?>
<script type="text/javascript">
    $(document).ready(function() {
        ObservationDisplayDashboardCount();
        DisplayObservationMonthCount();
        DisplayObservationStatusCount();
    });


    function ObservationDisplayDashboardCount(company_id = "", location_id = "", unit_id = "", department_id = "") {
        var url = "<?php echo e(admin_url('dashboard/ObservationDisplayCardDashboard')); ?>";
        $('#observation_total').html('Total Reported - 0');
        $.ajax({
            type: 'get',
            url: url,
            data: {
                company_id: company_id,
                location_id: location_id,
                unit_id: unit_id,
                department_id: department_id,
            },

            cache: false,
            success: function(response) {
                console.log(response);

                if (response.Observation_status) {
                    var StatusData = response.Observation_status;

                    $('#observation_total').html('Total Reported - ' + (StatusData['Observation_total'] ||
                        0));
                    $('#observation_pending_count').html('Pending - ' + (StatusData['Observation_pending_count'] || 0));
                }
            },
            error: function(xhr, status, error) {
                console.error("Error fetching data: ", error);
            }
        });
    }

    // Declare globally (outside the function)
    // Declare globally (outside the function)
    let observationMonthChart = null;

    function DisplayObservationMonthCount(company_id = "", location_id = "", unit_id = "", department_id = "") {

        var url = "<?php echo e(admin_url('dashboard/ObservationMonthCount')); ?>";

        // Clear container
        $('#observationMonth').html('');

        // Destroy old chart if exists
        if (observationMonthChart) {
            observationMonthChart.destroy();
            observationMonthChart = null;
        }

        $.ajax({
            type: 'GET',
            url: url,
            data: {
                company_id: company_id,
                location_id: location_id,
                unit_id: unit_id,
                department_id: department_id
            },
            dataType: 'json',
            success: function(formattedData) {

                // No data case
                if (
                    !formattedData ||
                    !formattedData.series ||
                    formattedData.series[0].data.every(v => v === 0)
                ) {
                    $('#observationMonth').html(`
                    <div class="d-flex justify-content-center align-items-center h-100 text-danger fw-bold">
                        No Data Found
                    </div>
                `);
                    return; // Stop chart creation
                }

                // Create new chart and save to global variable
                observationMonthChart = new ApexCharts(
                    document.querySelector("#observationMonth"), {
                        chart: {
                            type: 'bar',
                            height: 450,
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
                                        dashboard_month: months[index],
                                        company_id: company_id,
                                        location_id: location_id,
                                        unit_id: unit_id,
                                        department_id: department_id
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
                            position: 'bottom',
                            horizontalAlign: 'center'
                        },
                        colors: ['#e70c0cff', '#7dbb7f', '#53c1be', '#ffd966', '#4a90e2', '#eb2f96', '#b6d7a8', '#f4cccc', '#a2c4c9', '#e06666'],
                        dataLabels: {
                            enabled: false
                        },
                        tooltip: {
                            y: {
                                formatter: val => val + " Observations"
                            }
                        }
                    }
                );

                observationMonthChart.render();
            },
            error: function(xhr, status, error) {
                console.error("AJAX error:", xhr.status, xhr.responseText);
                $('#observationMonth').html("<div class='no-data'>Failed to load data</div>");
            }
        });
    }

    let observationStatusChart = null;

    function DisplayObservationStatusCount(company_id = "", location_id = "", unit_id = "", department_id = "") {

        $('#ObservationStatusWise').html('');

        if (observationStatusChart) {
            observationStatusChart.destroy();
            observationStatusChart = null;
        }

        var url = "<?php echo e(admin_url('dashboard/Observationstatus')); ?>";
        $('#ObservationStatusWise').html('');

        $.ajax({
            type: 'GET',
            url: url,
            data: {
                company_id: company_id,
                location_id: location_id,
                unit_id: unit_id,
                department_id: department_id,
            },
            dataType: 'json',
            success: function(formattedData) {
                if (!formattedData || !formattedData.series || formattedData.series.every(v => v === 0)) {
                    $('#ObservationStatusWise').html(`
                        <div class="d-flex justify-content-center align-items-center h-100 text-danger fw-bold">
                            No Data Found
                        </div>
                    `);
                    return;
                } else {
                    observationStatusChart = new ApexCharts(
                        document.querySelector("#ObservationStatusWise"), {
                            chart: {
                                type: 'pie',
                                height: 450,
                                toolbar: {
                                    show: true
                                },
                                events: {
                                    dataPointSelection: function(event, chartContext, config) {
                                        var index = config.dataPointIndex;
                                        if (index < 0) return;

                                        var statusArray = formattedData.status || [];
                                        var seriesArray = formattedData.series || [];

                                        if (!statusArray[index] || seriesArray[index] === 0) return;

                                        let params = new URLSearchParams({
                                            dashboard_obsstatus: statusArray[index],
                                            company_id: company_id,
                                            location_id: location_id,
                                            unit_id: unit_id,
                                            department_id: department_id
                                        });

                                        window.location.href =
                                            "<?php echo e(admin_url('observation/list')); ?>?" + params.toString();

                                    }
                                }
                            },
                            plotOptions: {
                                pie: {
                                    expandOnClick: false
                                }
                            },
                            states: {
                                active: {
                                    filter: {
                                        type: 'none'
                                    }
                                }
                            },
                            labels: formattedData.labels,
                            series: formattedData.series,
                            colors: [
                                '#e70c0cff', '#15c01aff', '#17cac4ff', '#d3a20dff', '#1269ccff',
                                '#c70670ff', '#386127ff', '#d37373ff', '#066675ff', '#d81515ff'
                            ],
                            legend: {
                                position: 'bottom',
                                horizontalAlign: 'center'
                            },
                            dataLabels: {
                                enabled: true
                            },
                            tooltip: {
                                y: {
                                    formatter: val => val + " Observations"
                                }
                            }
                        }
                    );

                    observationStatusChart.render();

                }
            },
            error: function(xhr, status, error) {
                console.error("AJAX error:", xhr.status, xhr.responseText);
                $('#ObservationStatusWise').html("<div class='no-data'>Failed to load data</div>");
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
        let department_id = $('#department_id').val();
        let unit_id = $('#unit_id').val();

        // Observation
        ObservationDisplayDashboardCount(company_id, location_id, unit_id, department_id);
        DisplayObservationMonthCount(company_id, location_id, unit_id, department_id);
        DisplayObservationStatusCount(company_id, location_id, unit_id, department_id);

    }

    $('#formsearch').submit(function(e) {
        e.preventDefault();
        filterDashboard();
    });

    // $(document).on('click', '#resetform', function() {

    //     $('#formsearch .select2').val(null).trigger('change');

    //     $('#formsearch .date-reset').val('').trigger('change');

    //     $('#formsearch .checkbox-reset').prop('checked', false).trigger('change');

    //     filterDashboard();
    // });

    $(document).on('click', '#resetform', function() {
        $('#formsearch .select2').val('');
        $('#formsearch .select2').trigger('change');
        setTimeout(function() {
            location.reload();
        }, 150);
    });

    function cardRedirectUrl(value) {

        let company_id = $('#company_id').val();
        let unit_id = $('#unit_id').val();
        let department_id = $('#department_id').val();
        let location_id = $('#location_id').val();

        let form = $('<form>', {
            method: 'POST',
            action: value,
        });

        form.append($('<input>', {
            type: 'hidden',
            name: '_token',
            value: "<?php echo e(csrf_token()); ?>"
        }));

        // form.append($('<input>', {
        //     type: 'hidden',
        //     name: chart_type,
        //     value: id
        // }));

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

    // observation
    $('.observation_status').on('click', function() {
        var url = "<?php echo e(admin_url('observation/list')); ?>";
        cardRedirectUrl(url);
    });
</script>
<?php $__env->stopPush(); ?>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('admin.layouts.layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp8.2\htdocs\NeoEHS_Laravel_Complete_Pack\resources\views\admin\observation\dashboard\dashboard.blade.php ENDPATH**/ ?>