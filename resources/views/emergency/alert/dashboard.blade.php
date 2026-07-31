@extends('admin.layouts.layout')
@section('title', __('common.dashboard'))
@section('pageurl', admin_url('emergency/dashboard'))
@section('content')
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
                                <a href="{{ admin_url('home') }}"><i class="bx bx-home-alt"></i></a>
                            </li>
                            <li class="breadcrumb-item " aria-current="page">{{ __('emergency.emg_manag') }}</li>
                            <li class="breadcrumb-item active" aria-current="page">{{ __('emergency.emg_dashboard') }}</li>
                        </ol>
                    </nav>
                </div>
            </div>
            <div class="card mainCard border-top border-0 border-4 border-primary">
                <div class="card-header">
                    <div class="card-header d-flex justify-content-between align-items-center p-0 border-0">
                        <h5 class="card-title mb-0">{{ __('emergency.emg_dashboard') }}</h5>
                        <x-button-filter dataId="" class="search me-1" href=""></x-button-filter>
                    </div>
                </div>
                <div id="search" class="collapse">
                    <form action="" id="formsearch">
                        <div class="card-body">
                            <div class="col-md-12">
                                <div class="row location-group-data">
                                    <div class="col-md-3 mb-3 form-input">
                                        <label for="company_id" class="form-label ">{{ __('common.company_name') }}</label>
                                        <select name="company_id" id="company_id" class=" form-control select2"
                                            style="width: 100%">
                                            <option value="">{{ __('common.select_comp') }}</option>
                                            @foreach ($companyList as $company)
                                                <option value="{{ encryptId($company->id) }}">
                                                    {{ $company->company_name }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-md-3 mb-3 form-input">
                                        <label for="location_id" class="form-label ">{{ __('common.loc_name') }}</label>
                                        <select name="location_id" id="location_id" class=" form-control select2"
                                            style="width: 100%">
                                            <option value="">{{ __('common.select_loc') }}</option>
                                        </select>
                                    </div>
                                    <div class="col-md-3 mb-3 form-input">
                                        <label for="unit_id" class="form-label ">{{ __('common.unit_name') }}</label>
                                        <select name="unit_id" id="unit_id" class=" form-control select2"
                                            style="width: 100%">
                                            <option value="">{{ __('common.select_unit') }}</option>
                                        </select>
                                    </div>
                                    <div class="col-md-3 mb-3 form-input">
                                        <label for="department_id" class="form-label ">{{ __('common.dept_name') }}</label>
                                        <select name="department_id" id="department_id" class=" form-control select2"
                                            style="width: 100%">
                                            <option value="">{{ __('common.select_dept') }}</option>
                                        </select>
                                    </div>
                                    <div class="col-md-3 mb-3 form-input">
                                        <div class="form-group form-input">
                                            <label class="form-label">{{ __('common.start_date') }}</label>
                                            <input type="text" name="start_date" id="start_date"
                                                class="form-control start_date dates">
                                        </div>
                                    </div>
                                    <div class="col-md-3 mb-3 form-input">
                                        <div class="form-group form-input">
                                            <label class="form-label">{{ __('common.end_date') }}</label>
                                            <input type="text" name="end_date" id="end_date"
                                                class="form-control end_date dates">
                                        </div>
                                    </div>
                                    <div class="col-md-3 mb-3 d-flex align-items-end gap-2">
                                        <button type="submit" class="btn search-btn" id="searchBtn">
                                            {{ __('common.search') }}
                                        </button>
                                        <x-button-reset class="ms-1"></x-button-reset>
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
                                <div class="col col-md-4 emergency_total" style="cursor: pointer;">
                                    <div class="card card-dashbaord " style="border-radius: 10px;">
                                        <div class="card-body">
                                            <div class="d-flex align-items-center">
                                                <div class="flex-grow-1">
                                                    <div class="media-body m-0" style="flex: 1; text-align: left;">
                                                        <p class="dashboard_metric_name mb-0" style="font-weight: bold;">
                                                            {{ __('emergency.emg') }}
                                                        </p>
                                                        <h4 class="font-weight: bold countclass my-0 mb-0 text-black"
                                                            id="emergency_total">
                                                        </h4>
                                                    </div>
                                                </div>
                                                <div class="maindash-widgets-icons text-white"
                                                    style="background-color:#FFEDBF;"><i
                                                        class="dashboardmetriciconfas fas fa-exclamation-triangle mr-1"></i>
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
                            <h5 class="card-title">{{ __('emergency.emg_rep_bas_month') }}</h5>
                        </div>
                        <div class="card-body" id="emergencyMonth"></div>
                    </div>
                </div>
                <div class="col-md-4 mb-3">
                    <div class="card radius-10 card-8-gradient">
                        <div class="card-header">
                            <h5 class="card-title">{{ __('emergency.emg_rep_bas_ty') }}</h5>
                        </div>
                        <div class="card-body" id="emergencyStatus"></div>
                    </div>
                </div>
            </div>
            <div class="row align-items-stretch">
                <div class="col-md-12 mb-3">
                    <div class="card radius-10 card-8-gradient">
                        <div class="card-header">
                            <h5 class="card-title">{{ __('emergency.emg_ty_rep_bas_month') }}</h5>
                        </div>
                        <div class="card-body" id="emergencyMonthReport"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@stop
@push('script')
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
            EmergencyDisplayDashboardCount();
            DisplayEmergencyMonthCount();
            EmergencyDisplayStatusCount();
            EmergencyTypeMonthReport();
        });

        function EmergencyDisplayDashboardCount(company_id = "", location_id = "", unit_id = "", department_id = "",
            start_date = "", end_date = "") {
            var url = "{{ admin_url('emergency/dashboard/EmergencyDisplayCardDashboard') }}";
            // Reset UI
            $('#emergency_pending_count').html(
                '{{ __('common.cls_perc') }} <span class="text-success font-14">0.00</span>%'
            );
            $('#task_pending_count').html(
                '{{ __('common.cls_perc') }} <span class="text-success font-14">0.00</span>%'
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
                    /* ---------------- emergency CARD ---------------- */
                    if (response.EmergencyStatus) {
                        let ps = response.EmergencyStatus;
                        let emergencyTotal = parseInt(ps.emergency_total) || 0;
                        $('#emergency_total').html(emergencyTotal);
                    }
                },
                error: function(xhr, status, error) {
                    console.error("Error fetching data: ", error);
                }
            });
        }
        var emergencyMonthChart = null; // owns #emergencyMonth
        var emergencyTypeMonthChart = null; // owns #emergencyMonthReport
        var emergencyStatusChart = null; // owns #emergencyStatus
        function DisplayEmergencyMonthCount(company_id = "", location_id = "", unit_id = "", department_id = "",
            start_date = "", end_date = "") {
            var url = "{{ admin_url('emergency/dashboard/EmergencyMonthCount') }}";
            $('#emergencyMonth').html('');
            if (emergencyMonthChart) {
                emergencyMonthChart.destroy();
                emergencyMonthChart = null;
            }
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
                    $('#emergencyMonth').html('');
                    if (!formattedData || !formattedData.series || formattedData.series[0].data.every(v => v ===
                            0)) {
                        $('#emergencyMonth').html(
                            "<div class='d-flex justify-content-center align-items-center h-100 text-danger fw-bold'>{{ __('common.no_data_found') }}</div>"
                        );
                        return;
                    }
                    let chartData = prepareMonthChartData(formattedData);
                    emergencyMonthChart = new ApexCharts(document.querySelector("#emergencyMonth"), {
                        chart: {
                            type: 'bar',
                            height: 320,
                            ...getApexLocaleConfig(),
                            toolbar: {
                                show: true,
                                tools: {
                                    download: true
                                },
                                export: {
                                    csv: {
                                        filename: "{{ __('emergency.emergency_month_csv_file') }}",
                                        headerCategory: "{{ __('common.month') }}",
                                        headerValue: "{{ __('common.total') }}"
                                    },
                                    svg: {
                                        filename: "{{ __('emergency.emergency_month_svg_file') }}"
                                    },
                                    png: {
                                        filename: "{{ __('emergency.emergency_month_png_file') }}"
                                    }
                                }
                            },
                            events: {
                                dataPointSelection: function(event, chartContext, config) {
                                    let index = config.dataPointIndex;
                                    if (index < 0) return;
                                    let count = chartData.series[0].data[index];
                                    if (!chartData.months[index] || count === 0) return;
                                    let params = new URLSearchParams({
                                        dashboard_month: chartData.months[index],
                                        company: company_id,
                                        location: location_id,
                                        unit: unit_id,
                                        department: department_id,
                                        start_date,
                                        end_date
                                    });
                                    window.location.href = "{{ admin_url('emergency/alert') }}?" +
                                        params.toString();
                                }
                            }
                        },
                        series: chartData.series,
                        xaxis: {
                            categories: chartData.categories,
                        },
                        yaxis: {
                            opposite: window.isRtl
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
                                formatter: function(val) {
                                    return val + " {{ __('emergency.emergency') }}";
                                }
                            }
                        }
                    });
                    emergencyMonthChart.render();
                },
                error: function(xhr) {
                    $('#emergencyMonth').html(
                        "<div class='text-danger fw-bold text-center'>{{ __('common.failed_load_data') }}</div>"
                    );
                }
            });
        }

        function EmergencyDisplayStatusCount(company_id = "", location_id = "", unit_id = "", department_id = "",
            start_date = "", end_date = "") {
            var url = "{{ admin_url('emergency/dashboard/EmergencyStatusCount') }}";
            $('#emergencyStatus').html('');
            if (emergencyStatusChart) {
                emergencyStatusChart.destroy();
                emergencyStatusChart = null;
            }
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
                cache: false,
                success: function(response) {
                    if (!response || !response.status_data || response.status_data.length === 0) {
                        $('#emergencyStatus').html(
                            "<div class='d-flex justify-content-center align-items-center h-100 text-danger fw-bold'>{{ __('common.no_data_found') }}</div>"
                        );
                        return;
                    }
                    let labels = response.status_data.map(item => item.disaster_type);
                    let values = response.status_data.map(item => Number(item.count));
                    emergencyStatusChart = new ApexCharts(document.querySelector("#emergencyStatus"), {
                        chart: {
                            type: 'pie',
                            height: 300,
                            ...getApexLocaleConfig(),
                            toolbar: {
                                show: true,
                                tools: {
                                    download: true
                                },
                                export: {
                                    csv: {
                                        filename: "{{ __('emergency.emergency_type_csv_file') }}",
                                        headerCategory: "{{ __('common.status') }}",
                                        headerValue: "{{ __('common.total') }}"
                                    },
                                    svg: {
                                        filename: "{{ __('emergency.emergency_type_svg_file') }}"
                                    },
                                    png: {
                                        filename: "{{ __('emergency.emergency_type_png_file') }}"
                                    }
                                }
                            },
                            events: {
                                dataPointSelection: function(event, chartContext, config) {
                                    let disaster_type = response.status_data[config.dataPointIndex]
                                        .disaster_type_id;
                                    let params = new URLSearchParams({
                                        disaster_type,
                                        company: company_id,
                                        location: location_id,
                                        unit: unit_id,
                                        department: department_id,
                                        start_date,
                                        end_date
                                    });
                                    window.location.href = "{{ admin_url('emergency/alert') }}?" +
                                        params.toString();
                                }
                            }
                        },
                        labels,
                        series: values,
                        legend: {
                            position: 'bottom'
                        },
                        colors: ['#3498db', '#f1c40f', '#2ecc71', '#e74c3c'],
                        tooltip: {
                            y: {
                                formatter: function(val) {
                                    return val + " {{ __('emergency.emergency') }}";
                                }
                            }
                        }
                    });
                    emergencyStatusChart.render();
                },
                error: function() {
                    $('#emergencyStatus').html(
                        "<div class='d-flex justify-content-center align-items-center h-100 text-danger'>{{ __('common.failed_load_data') }}</div>"
                    );
                }
            });
        }

        function EmergencyTypeMonthReport(company_id = "", location_id = "", unit_id = "", department_id = "", start_date =
            "", end_date = "") {
            var url = "{{ admin_url('emergency/dashboard/EmergencyTypeMonthReport') }}";
            $('#emergencyMonthReport').html('');
            if (emergencyTypeMonthChart) {
                emergencyTypeMonthChart.destroy();
                emergencyTypeMonthChart = null;
            }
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
                cache: false,
                success: function(response) {
                    if (!response || !response.series || response.series.length === 0) {
                        $('#emergencyMonthReport').html(
                            "<div class='d-flex justify-content-center align-items-center h-100 text-danger fw-bold'>{{ __('common.no_data_found') }}</div>"
                        );
                        return;
                    }
                    let chartData = prepareMonthChartData({
                        categories: response.months,
                        series: response.series,
                        months: response.months
                    });
                    emergencyTypeMonthChart = new ApexCharts(document.querySelector("#emergencyMonthReport"), {
                        chart: {
                            type: 'bar',
                            height: 420,
                            ...getApexLocaleConfig(),
                            stacked: true,
                            toolbar: {
                                show: true,
                                export: {
                                    csv: {
                                        filename: "{{ __('emergency.emergency_type_month_csv_file') }}",
                                        headerCategory: "{{ __('common.month') }}",
                                        headerValue: "{{ __('common.total') }}"
                                    },
                                    svg: {
                                        filename: "{{ __('emergency.emergency_type_month_svg_file') }}"
                                    },
                                    png: {
                                        filename: "{{ __('emergency.emergency_type_month_png_file') }}"
                                    }
                                }
                            },
                            events: {
                                dataPointSelection: function(event, chartContext, config) {
                                    let selectedMonth = chartData.months[config.dataPointIndex];
                                    let disaster_type_id = chartData.series[config.seriesIndex]
                                        .disaster_type_id;
                                    let monthMap = {
                                        January: 1,
                                        February: 2,
                                        March: 3,
                                        April: 4,
                                        May: 5,
                                        June: 6,
                                        July: 7,
                                        August: 8,
                                        September: 9,
                                        October: 10,
                                        November: 11,
                                        December: 12
                                    };
                                    let params = new URLSearchParams({
                                        dashboard_month: monthMap[selectedMonth],
                                        disaster_type: disaster_type_id,
                                        company: company_id,
                                        location: location_id,
                                        unit: unit_id,
                                        department: department_id,
                                        start_date,
                                        end_date
                                    });
                                    window.location.href = "{{ admin_url('emergency/alert') }}?" +
                                        params.toString();
                                }
                            }
                        },
                        series: chartData.series,
                        xaxis: {
                            categories: chartData.categories
                        },
                        yaxis: {
                            opposite: window.isRtl
                        },
                        plotOptions: {
                            bar: {
                                horizontal: false,
                                columnWidth: '45%',
                                borderRadius: 6
                            }
                        },
                        dataLabels: {
                            enabled: true,
                            formatter: val => val > 0 ? val : ''
                        },
                        stroke: {
                            width: 1
                        },
                        legend: {
                            show: true,
                            position: 'bottom'
                        },
                        tooltip: {
                            y: {
                                formatter: function(val) {
                                    return val + " {{ __('emergency.emergencies') }}";
                                }
                            }
                        }
                    });
                    emergencyTypeMonthChart.render();
                },
                error: function() {
                    $('#emergencyMonthReport').html(
                        "<div class='d-flex justify-content-center align-items-center h-100 text-danger fw-bold'>{{ __('common.failed_load_data') }}</div>"
                    );
                }
            });
        }
        $(document).on('change', '#company_id', function() {
            var companyId = $(this).val();
            if (companyId) {
                $.ajax({
                    url: "{{ admin_url('location/ajax-list') }}/" + companyId + "/0",
                    type: 'GET',
                    dataType: 'json',
                    success: function(data) {
                        $('#location_id').empty().append(
                            '<option value="">{{ __('common.select_loc') }}</option>');
                        $.each(data, function(key, value) {
                            $('#location_id').append('<option value="' + value.id + '">' + value
                                .name + '</option>');
                        });
                        $('#location_id').trigger('change.');
                    },
                    error: function(xhr) {
                        alert("{{ __('common.error_fetch_locations') }}");
                    }
                });
            } else {
                $('#location_id').empty().append('<option value="">{{ __('common.select_loc') }}</option>');
                $('#location_id').trigger('change.');
            }
        });
        $(document).on('change', '#location_id', function() {
            var locationId = $(this).val();
            if (locationId) {
                $.ajax({
                    url: "{{ admin_url('unit/ajax-list') }}/" + locationId + "/0",
                    type: 'GET',
                    dataType: 'json',
                    success: function(data) {
                        $('#unit_id').empty().append(
                            '<option value="">{{ __('common.select_unit') }}</option>');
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
                $('#unit_id').empty().append('<option value="">{{ __('common.select_unit') }}</option>');
                $('#unit_id').trigger('change.');
            }
        });
        $(document).on('change', '#unit_id', function() {
            var unitId = $(this).val();
            if (unitId) {
                $.ajax({
                    url: "{{ admin_url('department/ajax-list') }}/" + unitId + "/0",
                    type: 'GET',
                    dataType: 'json',
                    success: function(data) {
                        $('#department_id').empty().append(
                            '<option value="">{{ __('common.select_dept') }}</option>');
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
                        alert("{{ __('common.error_fetch_department') }}");
                    },
                });
            } else {
                $('#department_id').empty().append('<option value="">{{ __('common.select_dept') }}</option>');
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
            // Emergency cards
            EmergencyDisplayDashboardCount(company_id, location_id, unit_id, department_id, start_date, end_date);
            DisplayEmergencyMonthCount(company_id, location_id, unit_id, department_id, start_date, end_date);
            EmergencyDisplayStatusCount(company_id, location_id, unit_id, department_id, start_date, end_date);
            EmergencyTypeMonthReport(company_id, location_id, unit_id, department_id, start_date, end_date);
        }
        $('#formsearch').submit(function(e) {
            e.preventDefault();
            filterDashboard();
            searchApplied = true;
        });
        $(document).on('click', '#resetform', function() {
            $('#formsearch .select2').val(null).trigger('change');
            $('#formsearch .date-reset').val('').trigger('change');
            $('#formsearch .checkbox-reset').prop('checked', false).trigger('change');
            $('#start_date').val('');
            $('#end_date').val('');
            filterDashboard();
            searchApplied = false;
        });
        let searchApplied = false;

        function cardRedirectUrl(url) {
            let form = $('<form>', {
                method: 'POST',
                action: url
            });
            form.append($('<input>', {
                type: 'hidden',
                name: '_token',
                value: "{{ csrf_token() }}"
            }));
            if (searchApplied) {
                let company_id = $('#company_id').val();
                let location_id = $('#location_id').val();
                let unit_id = $('#unit_id').val();
                let department_id = $('#department_id').val();
                let start_date = $('#start_date').val();
                let end_date = $('#end_date').val();
                if (company_id) {
                    form.append('<input type="hidden" name="company" value="' + company_id + '">');
                }
                if (location_id) {
                    form.append('<input type="hidden" name="location" value="' + location_id + '">');
                }
                if (unit_id) {
                    form.append('<input type="hidden" name="unit" value="' + unit_id + '">');
                }
                if (department_id) {
                    form.append('<input type="hidden" name="department" value="' + department_id + '">');
                }
                if (start_date) {
                    form.append('<input type="hidden" name="start_date" value="' + start_date + '">');
                }
                if (end_date) {
                    form.append('<input type="hidden" name="end_date" value="' + end_date + '">');
                }
            }
            $('body').append(form);
            form.submit();
        }
        $('.emergency_total').on('click', function() {
            cardRedirectUrl("{{ admin_url('emergency/alert') }}");
        });
        $(document).ready(function() {
            $('.start_date').datepicker({
                format: 'dd-mm-yyyy',
                autoclose: true,
                todayHighlight: true
            }).on('changeDate', function(e) {
                $('.end_date').datepicker('setStartDate', e.date);
            });
            $('.end_date').datepicker({
                format: 'dd-mm-yyyy',
                autoclose: true,
                todayHighlight: true
            }).on('changeDate', function(e) {
                $('.start_date').datepicker('setEndDate', e.date);
            });
        });
    </script>
@endpush
