@extends('admin.layouts.layout')
@section('title', __('common.dashboard'))
@section('pageurl', admin_url('inspection/dashboard'))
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
                        <li class="breadcrumb-item">{{ __('safety_inspection_management.inspection') }}</li>
                        <li class="breadcrumb-item active">{{ __('safety_inspection_management.inspection_dashboard') }}</li>
                    </ol>
                </nav>
            </div>
        </div>
        <div class="card mainCard border-top border-0 border-4 border-primary">
            <div class="card-header">
                <div class="card-header d-flex justify-content-between align-items-center p-0 border-0">
                   <h5 class="card-title mb-0">{{ __('safety_inspection_management.inspection_dashboard') }}</h5>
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
                                       <option value="">{{ __('safety_inspection_management.select_company') }}</option>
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
                                        <option value="">{{ __('safety_inspection_management.select_location') }}</option>
                                    </select>
                                </div>
                                <div class="col-md-3 mb-3 form-input">
                                    <label for="unit_id" class="form-label ">{{ __('common.unit_name') }} </label>
                                    <select name="unit_id" id="unit_id" class=" form-control select2"
                                        style="width: 100%">
                                        <option value="">{{ __('safety_inspection_management.select_unit') }}</option>
                                    </select>
                                </div>
                                <div class="col-md-3 mb-3 form-input">
                                    <label for="department_id" class="form-label ">{{ __('common.dept_name') }}</label>
                                    <select name="department_id" id="department_id" class=" form-control select2"
                                        style="width: 100%">
                                        <option value="">{{ __('safety_inspection_management.select_department') }}</option>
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
                            <div class="col col-md-4 general_total" style="cursor: pointer;">
                                <div class="card card-dashbaord " style="border-radius: 10px;">
                                    <div class="card-body">
                                        <div class="d-flex align-items-center">
                                            <div class="flex-grow-1">
                                                <div class="media-body m-0" style="flex: 1; text-align: left;">
                                                    <p class="dashboard_metric_name mb-0" style="font-weight: bold;">
                                                        {{ isset($masterLink[0]['name']) ? $masterLink[0]['name'] : '' }}
                                                    </p>
                                                    <h4 class="font-weight: bold countclass my-0 mb-0 text-black" id="general_total">
                                                        {{ isset($masterLink[0]['count']) ? $masterLink[0]['count'] : 0 }}
                                                    </h4>
                                                </div>
                                                <p class="text-success mt-1 mb-0 font-13">{{ __('safety_inspection_management.closure_percentage') }} <span
                                                        class="text-success font-14" id="general_closer">0.00</span>%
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
                        <h5 class="card-title">{{ __('safety_inspection_management.chart_month') }}</h5>
                    </div>
                    <div class="card-body" id="general_permit_month"></div>
                </div>
            </div>
            <div class="col-md-4 mb-3">
                <div class="card radius-10 card-8-gradient">
                    <div class="card-header">
                       <h5 class="card-title">{{ __('safety_inspection_management.chart_status') }}</h5>
                    </div>
                    <div class="card-body" id="general_permit_status"></div>
                </div>
            </div>
        </div>
        <div class="row align-items-stretch">
            <div class="col-md-8 mb-3">
                <div class="card radius-10 card-8-gradient">
                    <div class="card-header">
                       <h5 class="card-title">{{ __('safety_inspection_management.chart_atar_open_closed') }}</h5>
                    </div>
                    <div class="card-body" id="Inspection_atar_report_open_closed"></div>
                </div>
            </div>
            <div class="col-md-4 mb-3">
                <div class="card radius-10 card-8-gradient">
                    <div class="card-header">
                       <h5 class="card-title">{{ __('safety_inspection_management.chart_atar_risk_rating') }}</h5>
                    </div>
                    <div class="card-body" id="Inspection_atar_report_risk_rating"></div>
                </div>
            </div>
        </div>
        <div class="row align-items-stretch">
            <div class="col-md-8 mb-3">
                <div class="card radius-10 card-8-gradient">
                    <div class="card-header">
                       <h5 class="card-title">{{ __('safety_inspection_management.chart_atar_status') }}</h5>
                    </div>
                    <div class="card-body" id="Inspection_atar_report_status"></div>
                </div>
            </div>

        </div>
    </div>
</div>
@stop
@push('script')
<script>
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
        filterDashboard();
    });

    //Inspection Report - Based on Months

    var inspectionMonthchart = null;

    function DisplayGeneralPermitMonthCount(company_id = "", location_id = "", unit_id = "", department_id = "", start_date = "", end_date = "") {

        var url = "{{ admin_url('inspection/dashboard/InspectionMonth') }}";

        $('#general_permit_month').html('');

        if (inspectionMonthchart) {
            inspectionMonthchart.destroy();
            inspectionMonthchart = null;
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

                if (!formattedData ||
                    !formattedData.series ||
                    formattedData.series[0].data.every(v => v === 0)) {

                    $('#general_permit_month').html(`
                    <div class="d-flex justify-content-center align-items-center h-100 text-danger fw-bold">
                        {{ __('safety_inspection_management.no_data_found') }}
                    </div>
                `);
                    return;
                }

                let maxValue = Math.max(...formattedData.series[0].data);
                let chartData = prepareMonthChartData(formattedData);
                inspectionMonthchart = new ApexCharts(
                    document.querySelector("#general_permit_month"), {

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
                                        filename: "{{ __('safety_inspection_management.filename_inspection_monthwise') }}",
                                        headerCategory: "{{ __('common.month') }}",
                                        headerValue: "{{ __('safety_inspection_management.inspection_count') }}"
                                    },
                                    svg: {
                                        filename: "{{ __('safety_inspection_management.filename_inspection_monthwise') }}"
                                    },
                                    png: {
                                        filename: "{{ __('safety_inspection_management.filename_inspection_monthwise') }}"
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
                                        month: chartData.months[index],
                                        company: company_id,
                                        location: location_id,
                                        unit: unit_id,
                                        department: department_id,
                                        start_date,
                                        end_date
                                    });

                                    window.location.href =
                                        "{{ admin_url('monthly_inspection/list') }}?" +
                                        params.toString();
                                }
                            }
                        },

                        series: chartData.series,

                        xaxis: {
                            categories: chartData.categories,
                            labels: {
                                rotate: -45,
                                hideOverlappingLabels: false
                            }
                        },

                        yaxis: {
                            min: 0,
                            opposite: window.isRtl,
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
                                formatter: function(val) {
                                    return val + " {{ __('safety_inspection_management.inspection') }}";
                                }
                            }
                        }
                    }
                );

                inspectionMonthchart.render();
            },

            error: function(xhr) {
                console.error("AJAX error:", xhr.responseText);
                $('#general_permit_month').html(
                    "<div class='text-danger fw-bold text-center'>{{ __('safety_inspection_management.failed_to_load') }}</div>"
                );
            }
        });
    }


    //Inspection Report - Based on Status

    var inspectionStatuschart = null;

    function InspectionStatusCount(company_id = "", location_id = "", unit_id = "", department_id = "", start_date = "", end_date = "") {

        var url = "{{ admin_url('inspection/dashboard/InspectionStatusCount') }}";

        $('#general_permit_status').html("");

        if (inspectionStatuschart) {
            inspectionStatuschart.destroy();
            inspectionStatuschart = null;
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
                        "<div class='d-flex justify-content-center align-items-center h-100 text-danger fw-bold'>{{ __('safety_inspection_management.no_data_found') }}</div>"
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


                 let total = values.reduce((a, b) => a + b, 0);

                    if (total === 0) {
                        $('#general_permit_status').html(
                            "<div class='d-flex justify-content-center align-items-center h-100 text-danger fw-bold'>{{ __('safety_inspection_management.no_data_found') }}</div>"
                        );
                        return;
                    }

                inspectionStatuschart = new ApexCharts(container, {
                    chart: {
                        type: 'pie',
                        height: 340,
                        ...getApexLocaleConfig(),
                        toolbar: {
                            show: true,
                            tools: {
                                download: true
                            },
                            export: {
                                csv: {
                                    filename: "{{ __('safety_inspection_management.filename_inspection_status') }}",
                                    headerCategory: "{{ __('common.status') }}",
                                    headerValue: "{{ __('common.count') }}"
                                },
                                svg: {
                                    filename: "{{ __('safety_inspection_management.filename_inspection_status') }}"
                                },
                                png: {
                                    filename: "{{ __('safety_inspection_management.filename_inspection_status') }}"
                                }
                            }
                        },
                        events: {
                            dataPointSelection: function(event, chartContext, config) {

                                let selectedStatus =
                                    chartContext.w.globals.labels[config.dataPointIndex];

                                let statusMap = {
                                    'Open': 0,
                                    'Closed': 1
                                };

                                let is_closed = statusMap[selectedStatus];

                                if (is_closed === undefined) return;

                                let params = new URLSearchParams({
                                    is_closed: is_closed,
                                    company: company_id,
                                    location: location_id,
                                    unit: unit_id,
                                    department: department_id,
                                    start_date: start_date,
                                    end_date: end_date,
                                });

                                window.location.href =
                                    "{{ admin_url('monthly_inspection/list') }}?" +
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
                        '#f39c12', // Open (orange)
                        '#2ecc71' // Closed (green)
                    ],
                    dataLabels: {
                        enabled: true,
                        formatter: function(val) {
                            return val.toFixed(1) + "%";
                        }
                    }
                });
                inspectionStatuschart.render();
            },

            error: function(xhr) {
                console.error("Error fetching inspection status chart:", xhr.responseText);
                $('#general_permit_status').html(
                    "<div class='d-flex justify-content-center align-items-center h-100 text-danger'>{{ __('safety_inspection_management.failed_to_load') }}</div>"
                );
            }
        });
    }


    //Inspection Atar Report - Open vs Closed

    var inspectionATARopenclosedStatuschart = null;

    function InspectionataropenclosedStatusCount(company_id = "", location_id = "", unit_id = "", department_id = "", start_date = "", end_date = "") {

        var url = "{{ admin_url('inspection/dashboard/InspectionATAROpenClosedStatusCount') }}";

        $('#Inspection_atar_report_open_closed').html("");

        if (inspectionATARopenclosedStatuschart) {
            inspectionATARopenclosedStatuschart.destroy();
            inspectionATARopenclosedStatuschart = null;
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
                    $('#Inspection_atar_report_open_closed').html(
                        "<div class='d-flex justify-content-center align-items-center h-100 text-danger fw-bold'>{{ __('safety_inspection_management.no_data_found') }}</div>"
                    );
                    return;
                }

                let labels = data.map(item => item.status);
                // alert(labels);
                let values = data.map(item => Number(item.count));

                let container = document.querySelector("#Inspection_atar_report_open_closed");

                if (!container) {
                    console.error("Chart container not found");
                    return;
                }

                let total = values.reduce((a, b) => a + b, 0);

                if (total === 0) {
                    $('#Inspection_atar_report_open_closed').html(
                        "<div class='d-flex justify-content-center align-items-center h-100 text-danger fw-bold'>{{ __('safety_inspection_management.no_data_found') }}</div>"
                    );
                    return;
                }

                inspectionATARopenclosedStatuschart = new ApexCharts(container, {
                    chart: {
                        type: 'pie',
                        height: 340,
                        ...getApexLocaleConfig(),
                        toolbar: {
                            show: true,
                            tools: {
                                download: true
                            },
                            export: {
                                csv: {
                                    filename: "{{ __('safety_inspection_management.filename_inspection_atar_status_open_closed') }}",
                                    headerCategory: "{{ __('common.status') }}",
                                    headerValue: "{{ __('common.count') }}"
                                },
                                svg: {
                                    filename: "{{ __('safety_inspection_management.filename_inspection_atar_status_open_closed') }}"
                                },
                                png: {
                                    filename: "{{ __('safety_inspection_management.filename_inspection_atar_status_open_closed') }}"
                                }
                            }
                        },
                        events: {
                            dataPointSelection: function(event, chartContext, config) {

                                let selectedStatus =
                                    chartContext.w.globals.labels[config.dataPointIndex];

                                let statusMap = {
                                    'Open': 0,
                                    'Closed': 1
                                };

                                let is_closed = statusMap[selectedStatus];

                                if (is_closed === undefined) return;

                                let params = new URLSearchParams({
                                    is_closed: is_closed,
                                    company: company_id,
                                    location: location_id,
                                    unit: unit_id,
                                    department: department_id,
                                    start_date: start_date,
                                    end_date: end_date,
                                });

                                window.location.href =
                                    "{{ admin_url('monthly_inspection/atar') }}?" +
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
                        '#3498db', // Open (Blue)
                        '#e74c3c' // Closed (Red)
                    ],
                    dataLabels: {
                        enabled: true,
                        formatter: function(val) {
                            return val.toFixed(1) + "%";
                        }
                    }
                });
                inspectionATARopenclosedStatuschart.render();
            },

            error: function(xhr) {
                console.error("Error fetching inspection status chart:", xhr.responseText);
                $('#Inspection_atar_report_open_closed').html(
                    "<div class='d-flex justify-content-center align-items-center h-100 text-danger'>{{ __('safety_inspection_management.failed_to_load') }}</div>"
                );
            }
        });
    }


    //Inspection ATAR Report - Based on Risk Rating
    var inspectionATARriskratingStatuschart = null;

    function InspectionriskratingStatusCount(
        company_id = "",
        location_id = "",
        unit_id = "",
        department_id = "",
        start_date = "",
        end_date = ""
    ) {

        var url = "{{ admin_url('inspection/dashboard/InspectionriskratingStatusCount') }}";

        $('#Inspection_atar_report_risk_rating').html("");

        if (inspectionATARriskratingStatuschart) {
            inspectionATARriskratingStatuschart.destroy();
            inspectionATARriskratingStatuschart = null;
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
                end_date,
            },
            success: function(response) {

                let data = response.status_data || [];

                if (!Array.isArray(data) || data.length === 0) {
                    $('#Inspection_atar_report_risk_rating').html(
                        "<div class='d-flex justify-content-center align-items-center h-100 text-danger fw-bold'>{{ __('safety_inspection_management.no_data_found') }}</div>"
                    );
                    return;
                }

                let labels = data.map(item => item.status);
                let values = data.map(item => Number(item.count));

                let container = document.querySelector("#Inspection_atar_report_risk_rating");

                if (!container) {
                    console.error("Chart container not found");
                    return;
                }
                let total = values.reduce((a, b) => a + b, 0);

                if (total === 0) {
                    $('#Inspection_atar_report_risk_rating').html(
                        "<div class='d-flex justify-content-center align-items-center h-100 text-danger fw-bold'>{{ __('safety_inspection_management.no_data_found') }}</div>"
                    );
                    return;
                }

                inspectionATARriskratingStatuschart = new ApexCharts(container, {
                    chart: {
                        type: 'pie',
                        height: 340,
                        ...getApexLocaleConfig(),
                        toolbar: {
                            show: true,
                            export: {
                                csv: {
                                    filename: "{{ __('safety_inspection_management.filename_inspection_atar_report_risk_rating') }}",
                                    headerCategory: "{{ __('common.status') }}",
                                    headerValue: "{{ __('common.count') }}"
                                },
                                svg: {
                                    filename: "{{ __('safety_inspection_management.filename_inspection_atar_report_risk_rating') }}"
                                },
                                png: {
                                    filename: "{{ __('safety_inspection_management.filename_inspection_atar_report_risk_rating') }}"
                                }
                            }
                        },
                        events: {
                            dataPointSelection: function(event, chartContext, config) {

                                let selectedStatus =
                                    chartContext.w.globals.labels[config.dataPointIndex];

                                // 🔥 Risk Mapping
                                let riskMap = {
                                    'Low': 1,
                                    'Medium': 2,
                                    'High': 3
                                };

                                let risk_id = riskMap[selectedStatus];

                                if (risk_id === undefined) return;

                                let params = new URLSearchParams({
                                    dashboard_insp_supervisor_risk_id: risk_id,
                                    company: company_id,
                                    location: location_id,
                                    unit: unit_id,
                                    department: department_id,
                                    start_date,
                                    end_date,
                                });

                                window.location.href =
                                    "{{ admin_url('monthly_inspection/atar') }}?" +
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
                        '#facc15',
                        '#22c55e',
                        '#ef4444'
                    ],
                    dataLabels: {
                        enabled: true,
                        formatter: function(val) {
                            return val.toFixed(1) + "%";
                        }
                    }
                });

                inspectionATARriskratingStatuschart.render();
            },

            error: function(xhr) {
                console.error("Error fetching inspection risk chart:", xhr.responseText);
                $('#Inspection_atar_report_risk_rating').html(
                    "<div class='d-flex justify-content-center align-items-center h-100 text-danger'>{{ __('safety_inspection_management.failed_to_load') }}</div>"
                );
            }
        });
    }


    //Inspection ATAR Report - Based on Status


    var inspectionATARStatuschart = null;

    function InspectionATARStatusCount(
        company_id = "",
        location_id = "",
        unit_id = "",
        department_id = "",
        start_date = "",
        end_date = ""
    ) {

        var url = "{{ admin_url('inspection/dashboard/InspectionATARStatusCount') }}";

        $('#Inspection_atar_report_status').html("");

        if (inspectionATARStatuschart) {
            inspectionATARStatuschart.destroy();
            inspectionATARStatuschart = null;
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
                end_date,
            },
            success: function(response) {

                let data = response.status_data || [];

                if (!Array.isArray(data) || data.length === 0) {
                    $('#Inspection_atar_report_status').html(
                        "<div class='d-flex justify-content-center align-items-center h-100 text-danger fw-bold'>{{ __('safety_inspection_management.no_data_found') }}</div>"
                    );
                    return;
                }

                let labels = data.map(item => item.status);
                let values = data.map(item => Number(item.count));

                let container = document.querySelector("#Inspection_atar_report_status");

                if (!container) {
                    console.error("Chart container not found");
                    return;
                }

                  let total = values.reduce((a, b) => a + b, 0);

                if (total === 0) {
                    $('#Inspection_atar_report_status').html(
                        "<div class='d-flex justify-content-center align-items-center h-100 text-danger fw-bold'>{{ __('safety_inspection_management.no_data_found') }}</div>"
                    );
                    return;
                }
                inspectionATARStatuschart = new ApexCharts(container, {
                    chart: {
                        type: 'pie',
                        height: 340,
                        ...getApexLocaleConfig(),
                        toolbar: {
                            show: true,
                             export: {
                                csv: {
                                    filename: "{{ __('safety_inspection_management.filename_inspection_atar_report') }}",
                                    headerCategory: "{{ __('common.status') }}",
                                    headerValue: "{{ __('common.count') }}"
                                },
                                svg: {
                                    filename: "{{ __('safety_inspection_management.filename_inspection_atar_report') }}"
                                },
                                png: {
                                    filename: "{{ __('safety_inspection_management.filename_inspection_atar_report') }}"
                                }
                            }
                        },
                        events: {
                            dataPointSelection: function(event, chartContext, config) {

                                let selectedStatus =
                                    chartContext.w.globals.labels[config.dataPointIndex];

                                // 🔥 Status Mapping
                                let statusMap = {
                                    'Waiting for CA Assign': 1,
                                    'Inspection Closed': 3,
                                    'CA Pending': 4,
                                    'Waiting for Approval': 5,
                                    'CA Rejected': 7,
                                    'Overdue': 8
                                };

                                let insp_app_status = statusMap[selectedStatus];

                                if (insp_app_status === undefined) return;

                                let params = new URLSearchParams({
                                    insp_app_status,
                                    company: company_id,
                                    location: location_id,
                                    unit: unit_id,
                                    department: department_id,
                                    start_date,
                                    end_date,
                                });

                                window.location.href =
                                    "{{ admin_url('monthly_inspection/atar') }}?" +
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
                        '#f39c12', // Waiting for CA Assign
                        '#2ecc71', // Inspection Closed
                        '#3498db', // CA Pending
                        '#9b59b6', // Waiting for Approval
                        '#e74c3c', // CA Rejected
                        '#d35400' // Overdue
                    ],
                    dataLabels: {
                        enabled: true,
                        formatter: function(val) {
                            return val.toFixed(1) + "%";
                        }
                    }
                });

                inspectionATARStatuschart.render();
            },

            error: function(xhr) {
                console.error("Error fetching inspection ATAR status chart:", xhr.responseText);
                $('#Inspection_atar_report_status').html(
                    "<div class='d-flex justify-content-center align-items-center h-100 text-danger'>{{ __('safety_inspection_management.failed_to_load') }}</div>"
                );
            }
        });
    }



    // FILTER
    function filterDashboard() {

        let company_id = $("#company_id").val();
        let location_id = $("#location_id").val();
        let unit_id = $('#unit_id').val();
        let department_id = $('#department_id').val();
        let start_date = $('#start_date').val();
        let end_date = $('#end_date').val();
        InspectionDisplayDashboardCount(company_id, location_id, unit_id, department_id, start_date, end_date);
        DisplayGeneralPermitMonthCount(company_id, location_id, unit_id, department_id, start_date, end_date);
        InspectionStatusCount(company_id, location_id, unit_id, department_id, start_date, end_date);
        InspectionataropenclosedStatusCount(company_id, location_id, unit_id, department_id, start_date, end_date);
        InspectionriskratingStatusCount(company_id, location_id, unit_id, department_id, start_date, end_date);
        InspectionATARStatusCount(company_id, location_id, unit_id, department_id, start_date, end_date);
    }


    $(document).on('change', '#company_id', function() {
        var companyId = $(this).val();
        if (companyId) {
            $.ajax({
                url: "{{ admin_url('location/ajax-list') }}/" + companyId + "/0",
                type: 'GET',
                dataType: 'json',
                success: function(data) {
                    $('#location_id').empty().append('<option value="">{{ __('safety_inspection_management.select_location_msg') }}</option>');
                    $.each(data, function(key, value) {
                        $('#location_id').append('<option value="' + value.id + '">' + value
                            .name + '</option>');
                    });
                    $('#location_id').trigger('change.');
                },
                error: function(xhr) {
                    alert('{{ __('safety_inspection_management.failed_to_load') }}');
                }
            });
        } else {
            $('#location_id').empty().append('<option value="">{{ __('safety_inspection_management.select_location_msg') }}</option>');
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
                    $('#unit_id').empty().append('<option value="">{{ __('safety_inspection_management.select_unit_msg') }}</option>');
                    $.each(data, function(key, value) {
                        $('#unit_id').append('<option value="' + value.id + '">' + value
                            .name + '</option>');
                    });
                    $('#unit_id').trigger('change.');
                },
                error: function(xhr) {
                    alert('{{ __('safety_inspection_management.failed_to_load') }}');
                }
            });
        } else {
            $('#unit_id').empty().append('<option value="">{{ __('safety_inspection_management.select_unit_msg') }}</option>');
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
                        '<option value="">{{ __('safety_inspection_management.select_department_msg') }}</option>');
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
                    alert('{{ __('safety_inspection_management.failed_to_load') }}');
                },
            });
        } else {
            $('#department_id').empty().append('<option value="">{{ __('safety_inspection_management.select_department_msg') }}</option>');
            $('#department_id').trigger('change');
        }
    });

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

    function InspectionDisplayDashboardCount(company_id = "", location_id = "", unit_id = "", department_id = "",
        start_date = "", end_date = "") {

        var url = "{{ admin_url('inspection/dashboard/InspectionDisplayCardDashboard') }}";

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
                if (response.InspectionStatus) {

                    let ps = response.InspectionStatus;

                    let general_total = parseInt(ps.inspection_total) || 0;
                    let closingPercentage = parseFloat(ps.inspection_closing_percentage) || 0;

                    $('#general_total').html(general_total);
                    $('#general_closer').html(closingPercentage.toFixed(2));
                }
            },

            error: function(xhr, status, error) {
                console.error("Error fetching data: ", error);
            }
        });
    }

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
        $('.general_total').on('click', function() {
            cardRedirectUrl("{{ admin_url('monthly_inspection/list') }}");
        });
</script>
@endpush