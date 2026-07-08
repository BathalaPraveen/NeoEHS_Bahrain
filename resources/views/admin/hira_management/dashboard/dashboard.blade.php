@extends('admin.layouts.layout')
@section('title', __('hira.hira_dashboard'))
@section('pageurl', admin_url('hira/dashboard'))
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
                            <li class="breadcrumb-item " aria-current="page">{{ __('hira.hira_management') }}</li>
                            <li class="breadcrumb-item active" aria-current="page">{{ __('hira.hira_dashboard') }}</li>
                        </ol>
                    </nav>
                </div>
            </div>
            <div class="card mainCard border-top border-0 border-4 border-primary">
                <div class="card-header">
                    <div class="card-header d-flex justify-content-between align-items-center p-0 border-0">
                        <h5 class="card-title mb-0">{{ __('hira.hira_dashboard') }}</h5>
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
                                            <option value="">{{ __('hira.label_select_company') }}</option>
                                            @foreach ($companyList as $company)
                                                <option value="{{ encryptId($company->id) }}">
                                                    {{ $company->company_name }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-md-3 mb-3 form-input">
                                        <label for="location_id" class="form-label ">{{ __('common.loc_name') }} </label>
                                        <select name="location_id" id="location_id" class=" form-control select2"
                                            style="width: 100%">
                                            <option value="">{{ __('common.select_loc') }}</option>
                                        </select>
                                    </div>
                                    <div class="col-md-3 mb-3 form-input">
                                        <label for="unit_id" class="form-label ">{{ __('common.unit_name') }} </label>
                                        <select name="unit_id" id="unit_id" class=" form-control select2"
                                            style="width: 100%">
                                            <option value="">{{ __('common.select_unit') }}</option>
                                        </select>
                                    </div>
                                    <div class="col-md-3 mb-3 form-input">
                                        <label for="department_id" class="form-label ">{{ __('common.dept_name') }} </label>
                                        <select name="department_id" id="department_id" class=" form-control select2"
                                            style="width: 100%">
                                            <option value="">{{ __('common.select_dept') }}</option>
                                        </select>
                                    </div>
                                    <div class="col-md-3 form-input">
                                        <label class="form-label require">{{ __('common.project_name') }}</label>
                                        <select name="fk_project_id" id="fk_project_id" class=" form-control select2"
                                            style="width: 100%">
                                            <option value="">{{ __('common.select_proj') }}</option>
                                            @foreach ($ProjectList as $project)
                                                <option value="{{ encryptId($project->id) }}">
                                                    {{ $project->project_name }}
                                                </option>
                                            @endforeach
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
                                <div class="col col-md-4 hirareportcard" style="cursor: pointer;">
                                    <div class="card card-dashbaord " style="border-radius: 10px;">
                                        <div class="card-body">
                                            <div class="d-flex align-items-center">
                                                <div class="flex-grow-1">
                                                    <div class="media-body m-0" style="flex: 1; text-align: left;">
                                                        <p class="dashboard_metric_name mb-0" style="font-weight: bold;">
                                                            {{ isset($masterLink[0]['name']) ? $masterLink[0]['name'] : '' }}
                                                        </p>
                                                        <h4 class="font-weight: bold my-0 mb-0 text-black countclass"
                                                            id="report_total">
                                                            {{ isset($masterLink[0]['count']) ? $masterLink[0]['count'] : 0 }}
                                                        </h4>
                                                    </div>
                                                    <p class="text-success mt-1 mb-0 font-13">{{ __('common.cls_perc') }}<span class="text-success font-14"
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
                                                            {{ isset($masterLink[1]['name']) ? $masterLink[1]['name'] : '' }}
                                                        </p>
                                                        <h4
                                                            class="font-weight: bold countclass my-0 mb-0 text-black"id="atar_total">
                                                            {{ isset($masterLink[1]['count']) ? $masterLink[1]['count'] : 0 }}
                                                        </h4>
                                                    </div>
                                                    <p class="text-success mt-1 mb-0 font-13">{{ __('common.cls_perc') }} <span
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
                            <h5 class="card-title">{{ __('hira.hira_based_months') }}</h5>
                        </div>
                        <div class="card-body" id="hiraMonthwise"></div>
                    </div>
                </div>
                <div class="col-md-4 mb-3">
                    <div class="card radius-10 card-8-gradient">
                        <div class="card-header">
                            <h5 class="card-title">{{ __('hira.hira_based_status') }}</h5>
                        </div>
                        <div class="card-body" id="hiraStatus"></div>
                    </div>
                </div>
            </div>
            <div class="row align-items-stretch">
                <div class="col-lg-6 mb-3">
                    <div class="card radius-10 card-8-gradient">
                        <div class="card-header">
                            <h5 class="card-title">{{ __('hira.hira_report_likelihood') }}</h5>
                        </div>
                        <div class="card-body" id="hiraReportLikelihood">
                        </div>
                    </div>
                </div>
                <div class="col-md-6 mb-3">
                    <div class="card radius-10 card-8-gradient">
                        <div class="card-header">
                            <h5 class="card-title">{{ __('hira.hira_report_severity') }}</h5>
                        </div>
                        <div class="card-body" id="hiraReportSeverity"></div>
                    </div>
                </div>
                <div class="col-md-12 mb-3">
                    <div class="card radius-10 card-8-gradient">
                        <div class="card-header">
                            <h5 class="card-title">{{ __('hira.risk_assessment_report') }}</h5>
                        </div>
                        <div class="card-body" id="riskAssessmentChart"></div>
                    </div>
                </div>
                <div class="col-md-8 mb-3">
                    <div class="card radius-10 card-8-gradient">
                        <div class="card-header">
                            <h5 class="card-title">{{ __('hira.hira_atar_based_month') }}</h5>
                        </div>
                        <div class="card-body" id="atarmonthwise"></div>
                    </div>
                </div>
                <div class="col-md-4 mb-3">
                    <div class="card radius-10 card-8-gradient">
                        <div class="card-header">
                            <h5 class="card-title">{{ __('hira.hira_atar_based_status') }}</h5>
                        </div>
                        <div class="card-body" id="atarStatus"></div>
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
            var url = "{{ admin_url('hira/dashboard/HiraDisplayCardDashboard') }}";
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
            var url = "{{ admin_url('hira/dashboard/hiraMonthwise') }}";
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
                    let maxValue = Math.max(...formattedData.series[0].data);
                    if (
                        !formattedData ||
                        !formattedData.series ||
                        formattedData.series[0].data.every(v => v === 0)
                    ) {
                        $('#hiraMonthwise').html(`
                            <div class="d-flex justify-content-center align-items-center h-100 text-danger fw-bold">
                                {{ __('common.no_data_found') }}
                            </div>
                        `);
                        return;
                    }
                    let chartData = prepareMonthChartData(formattedData);
                    hiraMonthwisechart = new ApexCharts(
                        document.querySelector("#hiraMonthwise"), {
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
                                            filename: "{{ __('hira.hira_monthwise_file') }}",
                                            headerCategory: "{{ __('hira.month') }}",
                                            headerValue: "{{ __('hira.hira_count') }}"
                                        },
                                        svg: {
                                            filename: "{{ __('hira.hira_monthwise_file') }}"
                                        },
                                        png: {
                                            filename: "{{ __('hira.hira_monthwise_file') }}"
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
                                            fk_project_id: fk_project_id,
                                            start_date: start_date,
                                            end_date: end_date
                                        });
                                        window.location.href =
                                            "{{ admin_url('hira/list') }}?" +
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
                        "<div class='text-danger fw-bold text-center'>{{ __('common.failed_load_data') }}</div>"
                    );
                }
            });
        }
        //HIRA STATUS
        var hiraStatuschart = null;
        function HiraStatusCount(company_id = "", location_id = "", unit_id = "", department_id = "", fk_project_id = "",
            start_date = "", end_date = "") {
            var url = "{{ admin_url('hira/dashboard/HiraStatusCount') }}";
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
                            "<div class='d-flex justify-content-center align-items-center h-100 text-danger fw-bold'>{{ __('common.no_data_found') }}</div>"
                        );
                        return;
                    }
                    let hiraStatusLabels = {
                        'Waiting to perform HIRA': "{{ __('hira.waiting_to_perform_hira') }}",
                        'Waiting for Reviewer Approval': "{{ __('hira.waiting_for_reviewer_approval') }}",
                        'Reviewer Approved': "{{ __('hira.reviewer_approved') }}",
                        'HIRA Completed': "{{ __('hira.hira_completed') }}",
                        'Reviewer Rejected': "{{ __('hira.reviewer_rejected') }}",
                        'HIRA Rejected': "{{ __('hira.hira_rejected') }}"
                    };
                    let labels = data.map(item => hiraStatusLabels[item.status] || item.status);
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
                            ...getApexLocaleConfig(),
                            toolbar: {
                                show: true,
                                tools: {
                                    download: true
                                },
                                export: {
                                    csv: {
                                        filename: "{{ __('hira.hira_status_file') }}",
                                        headerCategory: "{{ __('hira.status') }}",
                                        headerValue: "{{ __('hira.count') }}"
                                    },
                                    svg: {
                                        filename: "{{ __('hira.hira_status_file') }}"
                                    },
                                    png: {
                                        filename: "{{ __('hira.hira_status_file') }}"
                                    }
                                }
                            },
                            events: {
                                dataPointSelection: function(event, chartContext, config) {
                                    let selectedStatus =
                                        chartContext.w.globals.labels[config.dataPointIndex];
                                    let statusMap = {
                                        "{{ __('hira.waiting_to_perform_hira') }}": 1,
                                        "{{ __('hira.waiting_for_reviewer_approval') }}": 2,
                                        "{{ __('hira.reviewer_approved') }}": 3,
                                        "{{ __('hira.hira_completed') }}": 4,
                                        "{{ __('hira.reviewer_rejected') }}": -3,
                                        "{{ __('hira.hira_rejected') }}": -4,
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
                                        "{{ admin_url('hira/list') }}?" +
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
                        "<div class='d-flex justify-content-center align-items-center h-100 text-danger'>{{ __('common.failed_load_data') }}</div>"
                    );
                }
            });
        }
        //HIRA LIKELIHOOD
        var hiraReportLikelihood = null;
        function HiraLikelihood(company_id = "", location_id = "", unit_id = "", department_id = "", fk_project_id = "",
            start_date = "", end_date = "") {
            var url = "{{ admin_url('hira/dashboard/hiraReportLikelihood') }}";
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
                            "<div class='d-flex justify-content-center align-items-center h-100 text-danger fw-bold'>{{ __('common.no_data_found') }}</div>"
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
                            ...getApexLocaleConfig(),
                            toolbar: {
                                show: true,
                                tools: {
                                    download: true
                                },
                                export: {
                                    csv: {
                                        filename: "{{ __('hira.hira_likelihood_file') }}",
                                        headerCategory: "{{ __('hira.likelihood') }}",
                                        headerValue: "{{ __('hira.count') }}"
                                    },
                                    svg: {
                                        filename: "{{ __('hira.hira_likelihood_file') }}"
                                    },
                                    png: {
                                        filename: "{{ __('hira.hira_likelihood_file') }}"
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
                                        "{{ admin_url('hira/list') }}?" +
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
                        "<div class='d-flex justify-content-center align-items-center h-100 text-danger'>{{ __('common.failed_load_data') }}</div>"
                    );
                }
            });
        }
        //HIRA SEVERITY
        var hiraReportSeverity = null;
        function HiraSeverity(company_id = "", location_id = "", unit_id = "", department_id = "", fk_project_id = "",
            start_date = "", end_date = "") {
            var url = "{{ admin_url('hira/dashboard/hiraReportSeverity') }}";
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
                            "<div class='d-flex justify-content-center align-items-center h-100 text-danger fw-bold'>{{ __('common.no_data_found') }}</div>"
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
                            ...getApexLocaleConfig(),
                            toolbar: {
                                show: true,
                                tools: {
                                    download: true
                                },
                                export: {
                                    csv: {
                                        filename: "{{ __('hira.hira_severity_file') }}",
                                        headerCategory: "{{ __('hira.severity') }}",
                                        headerValue: "{{ __('hira.count') }}"
                                    },
                                    svg: {
                                        filename: "{{ __('hira.hira_severity_file') }}"
                                    },
                                    png: {
                                        filename: "{{ __('hira.hira_severity_file') }}"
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
                                        "{{ admin_url('hira/list') }}?" +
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
                        "<div class='d-flex justify-content-center align-items-center h-100 text-danger'>{{ __('common.failed_load_data') }}</div>"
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
            var url = "{{ admin_url('hira/dashboard/HiraRiskMatrixChart') }}";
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
                    let riskLabels = {
                        'Low': "{{ __('hira.low') }}",
                        'Moderate': "{{ __('hira.moderate') }}",
                        'High': "{{ __('hira.high') }}"
                    };
                    let xaxis = (response.xaxis || []).map(label => riskLabels[label] || label);
                    let series = response.series || [];
                    // ✅ No data check
                    let hasAny = series.some(s => (s.data || []).some(v => Number(v) > 0));
                    if (!xaxis.length || !series.length || !hasAny) {
                        $('#riskAssessmentChart').html(
                            "<div class='d-flex justify-content-center align-items-center h-100 text-danger fw-bold'>{{ __('common.no_data_found') }}</div>"
                        );
                        return;
                    }
                    let container = document.querySelector("#riskAssessmentChart");
                    if (!container) {
                        console.error("Chart container not found");
                        return;
                    }
                    let adjusted = rtlAdjust(xaxis, series);
                    riskMatrixChart = new ApexCharts(container, {
                        chart: {
                            type: 'heatmap',
                            height: 420,
                            ...getApexLocaleConfig(),
                            // ✅ events MUST be here
                            events: {
                                dataPointSelection: function(event, chartContext, config) {
                                    if (config.seriesIndex == null || config.dataPointIndex == null)
                                        return;
                                    const likelihoodLabel =
                                        (config.w && config.w.globals && config.w.globals
                                            .seriesNames && config.w.globals.seriesNames[config
                                                .seriesIndex]) ||
                                        (adjusted.series && adjusted.series[config.seriesIndex] && adjusted.series[config
                                            .seriesIndex].name) || "";
                                    const riskType =
                                        (config.w && config.w.globals && config.w.globals
                                            .categoryLabels && config.w.globals.categoryLabels[
                                                config.dataPointIndex]) ||
                                        (config.w && config.w.globals && config.w.globals.labels &&
                                            config.w.globals.labels[config.dataPointIndex]) ||
                                        (adjusted.categories && adjusted.categories[config.dataPointIndex]) || "";
                                    if (!riskType|| !likelihoodLabel) return;
                                    const riskMap = {
                                        "{{ __('hira.low') }}": 1,
                                        "{{ __('hira.moderate') }}": 2,
                                        "{{ __('hira.high') }}": 3
                                    };
                                    const risktypeValue = riskMap[riskType] || "";
                                    let params = new URLSearchParams({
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
                                    window.location.href = "{{ admin_url('hira/list') }}?" + params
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
                                        filename: "{{ __('hira.risk_assessment_matrix_file') }}"
                                    },
                                    svg: {
                                        filename: "{{ __('hira.risk_assessment_matrix_file') }}"
                                    },
                                    png: {
                                        filename: "{{ __('hira.risk_assessment_matrix_file') }}"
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
                            categories: adjusted.categories,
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
                        series: adjusted.series,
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
                        "<div class='d-flex justify-content-center align-items-center h-100 text-danger'>{{ __('common.failed_load_data') }}</div>"
                    );
                }
            });
        }
        //atar barchart
        var atarMonthChart = null;
        function HiraAtarMonthCount(company_id = "", location_id = "", unit_id = "", department_id = "", fk_project_id = "",
            start_date = "", end_date = "") {
            var url = "{{ admin_url('hira/dashboard/HiraAtarMonthchart') }}";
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
                            let maxValue = Math.max(...formattedData.series[0].data);
                    if (
                        !formattedData ||
                        !formattedData.series ||
                        formattedData.series[0].data.every(v => v === 0)
                    ) {
                        $('#atarmonthwise').html(`
                            <div class="d-flex justify-content-center align-items-center h-100 text-danger fw-bold">
                                {{ __('common.no_data_found') }}
                            </div>
                        `);
                        return;
                    }
                    let chartData = prepareMonthChartData(formattedData);
                    atarMonthChart = new ApexCharts(
                        document.querySelector("#atarmonthwise"), {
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
                                            filename: "{{ __('hira.hira_atar_monthwise_file') }}",
                                            headerCategory: "{{ __('hira.month') }}",
                                            headerValue: "{{ __('hira.atar_count') }}"
                                        },
                                        svg: {
                                            filename: "{{ __('hira.hira_atar_monthwise_file') }}"
                                        },
                                        png: {
                                            filename: "{{ __('hira.hira_atar_monthwise_file') }}"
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
                                            location_id: location_id,
                                            unit_id: unit_id,
                                            department: department_id,
                                            // fk_project_id: fk_project_id,
                                            start_date: start_date,
                                            end_date: end_date
                                        });
                                        window.location.href =
                                            "{{ admin_url('hira_atar/list') }}?" +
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
                        "<div class='text-danger fw-bold text-center'>{{ __('common.failed_load_data') }}</div>"
                    );
                }
            });
        }
        // ATAR Pie Chart
        var atarstatuschart = null;
        function AtarStatusCount(company_id = "", location_id = "", unit_id = "", department_id = "", fk_project_id = "",
            start_date = "", end_date = "") {
            var url = "{{ admin_url('hira/dashboard/AtarStatusCount') }}";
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
                            "<div class='d-flex justify-content-center align-items-center h-100 text-danger fw-bold'>{{ __('common.no_data_found') }}</div>"
                        );
                        return;
                    }
                    let atarStatusLabels = {
                        'Pending': "{{ __('hira.pending') }}",
                        'Irrelevant': "{{ __('hira.irrelevant') }}",
                        'Approved & Closed': "{{ __('hira.approved_closed') }}",
                        'CA Pending': "{{ __('hira.ca_pending') }}",
                        'Waiting For Approval': "{{ __('hira.waiting_for_approval') }}",
                        'Rejected': "{{ __('hira.rejected') }}",
                        'Overdue': "{{ __('hira.overdue') }}",
                        'Closed': "{{ __('hira.closed') }}"
                    };
                    let labels = data.map(item => atarStatusLabels[item.status] || item.status);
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
                            ...getApexLocaleConfig(),
                            toolbar: {
                                show: true,
                                tools: {
                                    download: true
                                },
                                export: {
                                    csv: {
                                        filename: "{{ __('hira.atar_status_file') }}",
                                        headerCategory: "{{ __('hira.status') }}",
                                        headerValue: "{{ __('hira.count') }}"
                                    },
                                    svg: {
                                        filename: "{{ __('hira.atar_status_file') }}"
                                    },
                                    png: {
                                        filename: "{{ __('hira.atar_status_file') }}"
                                    }
                                }
                            },
                            events: {
                                dataPointSelection: function(event, chartContext, config) {
                                    let selectedStatus =
                                        chartContext.w.globals.labels[config.dataPointIndex];
                                    // ✅ Correct ATAR status mapping
                                    let statusMap = {
                                        "{{ __('hira.pending') }}": 1,
                                        "{{ __('hira.irrelevant') }}": 2,
                                        "{{ __('hira.approved_closed') }}": 3,
                                        "{{ __('hira.ca_pending') }}": 4,
                                        "{{ __('hira.waiting_for_approval') }}": 5,
                                        "{{ __('hira.rejected') }}": 7,
                                        "{{ __('hira.overdue') }}": 8,
                                        "{{ __('hira.closed') }}": 9,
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
                                        "{{ admin_url('hira_atar/list') }}?" +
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
                        "<div class='d-flex justify-content-center align-items-center h-100 text-danger'>{{ __('common.failed_load_data') }}</div>"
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
                        $('#location_id').empty().append('<option value="">{{ __('common.select_loc') }}</option>');
                        $.each(data, function(key, value) {
                            $('#location_id').append('<option value="' + value.id + '">' + value
                                .name + '</option>');
                        });
                        $('#location_id').trigger('change');
                    },
                    error: function(xhr) {
                        alert('{{ __('common.er_fet_loc') }}');
                    }
                });
            } else {
                $('#location_id').empty().append('<option value="">{{ __('common.select_loc') }}</option>');
                $('#location_id').trigger('change');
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
                        $('#unit_id').empty().append('<option value="">{{ __('common.select_unit') }}</option>');
                        $.each(data, function(key, value) {
                            $('#unit_id').append('<option value="' + value.id + '">' + value
                                .name + '</option>');
                        });
                        $('#unit_id').trigger('change.');
                    },
                    error: function(xhr) {
                        alert('{{ __('common.er_fet_unit') }}');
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
                        alert('{{ __('common.er_fet_dep') }}');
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
            searchApplied = true;
            filterDashboard();
        });
        $(document).on('click', '#resetform', function() {
            $('#formsearch .select2').val(null).trigger('change');
            $('#formsearch .date-reset').val('').trigger('change');
            $('#formsearch .checkbox-reset').prop('checked', false).trigger('change');
            $('#formsearch .dates').val('');
            $('#formsearch .dates').trigger('change');
            searchApplied = false;
            filterDashboard();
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
        $('.hirareportcard').on('click', function() {
            cardRedirectUrl("{{ admin_url('hira/list') }}");
        });
        $('.atarcard').on('click', function() {
            cardRedirectUrl("{{ admin_url('hira_atar/list') }}");
        });
        $(document).ready(function () {
            $('.start_date').datepicker({
                format: 'dd-mm-yyyy',
                autoclose: true,
                todayHighlight: true
            }).on('changeDate', function (e) {
                $('.end_date').datepicker('setStartDate', e.date);
            });
            $('.end_date').datepicker({
                format: 'dd-mm-yyyy',
                autoclose: true,
                todayHighlight: true
            }).on('changeDate', function (e) {
                $('.start_date').datepicker('setEndDate', e.date);
            });
        });
    </script>
@endpush
