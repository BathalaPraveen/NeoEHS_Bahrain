@extends('admin.layouts.layout')
@section('title', __('document.document_dashboard'))
@section('pageurl', admin_url('document/dashboard'))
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
                            <li class="breadcrumb-item " aria-current="page">{{ __('document.document_management') }}</li>
                            <li class="breadcrumb-item active" aria-current="page">{{ __('document.document_dashboard') }}</li>
                        </ol>
                    </nav>
                </div>
            </div>
            <div class="card mainCard border-top border-0 border-4 border-primary">
                <div class="card-header">
                    <div class="card-header d-flex justify-content-between align-items-center p-0 border-0">
                        <h5 class="card-title mb-0">{{ __('document.document_dashboard') }}</h5>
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
                                <div class="col col-md-4 managedoc" style="cursor: pointer;">
                                    <div class="card card-dashbaord " style="border-radius: 10px;">
                                        <div class="card-body">
                                            <div class="d-flex align-items-center">
                                                <div class="flex-grow-1">
                                                    <div class="media-body m-0" style="flex: 1; text-align: left;">
                                                        <p class="dashboard_metric_name mb-0" style="font-weight: bold;">
                                                            {{ isset($masterLink[0]['name']) ? $masterLink[0]['name'] : '' }}
                                                        </p>
                                                        <h4 class="font-weight: bold my-0 mb-0 text-black countclass"
                                                            id="managedoc_total">
                                                            {{ isset($masterLink[0]['count']) ? $masterLink[0]['count'] : 0 }}
                                                        </h4>
                                                    </div>
                                                    <p class="text-success mt-1 mb-0 font-13"id="machinecard">{{ __('common.cls_perc') }} <span class="text-success font-14"
                                                            id="managedoc_closure">0.00</span>%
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
                                <div class="col col-md-4 assigncard" style="cursor: pointer;">
                                    <div class="card card-dashbaord " style="border-radius: 10px;">
                                        <div class="card-body">
                                            <div class="d-flex align-items-center">
                                                <div class="flex-grow-1">
                                                    <div class="media-body m-0" style="flex: 1; text-align: left;">
                                                        <p class="dashboard_metric_name mb-0" style="font-weight: bold;">
                                                            {{ isset($masterLink[1]['name']) ? $masterLink[1]['name'] : '' }}
                                                        </p>
                                                        <h4 class="font-weight: bold my-0 mb-0 text-black countclass"
                                                            id="assign_total">
                                                            {{ isset($masterLink[1]['count']) ? $masterLink[1]['count'] : 0 }}
                                                        </h4>
                                                    </div>
                                                    <p class="text-success mt-1 mb-0 font-13"id="auditplancard">{{ __('common.cls_perc') }} <span class="text-success font-14"
                                                            id="assign_closure">0.00</span>%
                                                    </p>
                                                </div>
                                                <div class="maindash-widgets-icons text-white"
                                                    style="background-color:#FFEDBF;"><i
                                                        class="dashboardmetriciconfas fas fa-user-check mr-1"></i>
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
                            <h5 class="card-title">{{ __('document.document_based_on_months') }}</h5>
                        </div>
                        <div class="card-body" id="docbarchat"></div>
                    </div>
                </div>
                <div class="col-md-4 mb-3">
                    <div class="card radius-10 card-8-gradient">
                        <div class="card-header">
                            <h5 class="card-title">{{ __('document.document_based_on_status') }}</h5>
                        </div>
                        <div class="card-body" id="documentpiechart"></div>
                    </div>
                </div>
            </div>
            <div class="row align-items-stretch">
                <div class="col-lg-8 mb-3">
                    <div class="card radius-10 card-8-gradient">
                        <div class="card-header">
                            <h5 class="card-title">{{ __('document.assign_document_based_on_months') }}</h5>
                        </div>
                        <div class="card-body" id="assignMonthChart">
                        </div>
                    </div>
                </div>
                <div class="col-md-4 mb-3">
                    <div class="card radius-10 card-8-gradient">
                        <div class="card-header">
                            <h5 class="card-title">{{ __('document.assign_document_based_on_status') }}</h5>
                        </div>
                        <div class="card-body" id="assignpiechart"></div>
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
        $(document).ready(function() {
            DocDisplayDashboardCards();
            DisplayDocMonthCount();
            DisplayDocStatusCount();
            DisplayAssignPolicyMonthCount();
            DisplayAssignPolicyStatusCount();
        });

        function DocDisplayDashboardCards(company_id = "", location_id = "", unit_id = "", department_id = "",
            start_date = "", end_date = "") {
            var url = "{{ admin_url('document/dashboard/DocumentDisplayCardDashboard') }}";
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
                    if (response.MangeDocCard) {
                        let rs = response.MangeDocCard;
                        let managedoc_total = parseInt(rs.managedoc_total) || 0;
                        let managedoc_closure = parseFloat(rs.managedoc_closing_percentage) || 0;
                        $('#managedoc_total').html(managedoc_total);
                        $('#managedoc_closure').html(managedoc_closure.toFixed(2));
                    }
                    if (response.AssignDocCard) {
                        let rs = response.AssignDocCard;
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
        //Document  barchat
        var DocumentMonthChart = null;

        function DisplayDocMonthCount(company_id = "", location_id = "", unit_id = "", department_id = "", start_date =
            "", end_date = "") {
            var url = "{{ admin_url('document/dashboard/DocumentMonthBarchat') }}";
            $('#docbarchat').html('');
            if (DocumentMonthChart) {
                DocumentMonthChart.destroy();
                DocumentMonthChart = null;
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
                        $('#docbarchat').html(`
                            <div class="d-flex justify-content-center align-items-center h-100 text-danger fw-bold">{{ __('common.no_data_found') }}</div>
                        `);
                        return;
                    }
                    let chartData = prepareMonthChartData(formattedData);
                    DocumentMonthChart = new ApexCharts(
                        document.querySelector("#docbarchat"), {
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
                                            filename: "{{ __('document.filename_document_monthwise') }}",
                                            headerCategory: "{{ __('document.month') }}",
                                            headerValue: "{{ __('document.document') }}"
                                        },
                                        svg: {
                                            filename: "{{ __('document.filename_document_monthwise') }}"
                                        },
                                        png: {
                                            filename: "{{ __('document.filename_document_monthwise') }}"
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
                                            start_date: start_date,
                                            end_date: end_date
                                        });
                                        window.location.href =
                                            "{{ admin_url('manage_document/list') }}?" +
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
                                    formatter: val => val + " {{ __('document.document') }}"
                                }
                            }
                        }
                    );
                    DocumentMonthChart.render();
                },
                error: function(xhr) {
                    console.error("AJAX error:", xhr.responseText);
                    $('#docbarchat').html(
                        "<div class='text-danger fw-bold text-center'>{{ __('common.failed_load_data') }}</div>"
                    );
                }
            });
        }
        //document pie chart
        var documentpiechart = null;

       function DisplayDocStatusCount(company_id = "", location_id = "", unit_id = "", department_id = "",
            start_date = "", end_date = "") {
            let url = "{{ admin_url('document/dashboard/documentpiechart') }}";
            $('#documentpiechart').html("");
            if (documentpiechart) {
                documentpiechart.destroy();
                documentpiechart = null;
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
                        $('#documentpiechart').html(
                            "<div class='d-flex justify-content-center align-items-center h-100 text-danger fw-bold'>{{ __('common.no_data_found') }}</div>"
                        );
                        return;
                    }
                    let labels = data.map(v => v.status);
                    let values = data.map(v => Number(v.count));
                    let total = values.reduce((a, b) => a + b, 0);
                    if (total === 0) {
                        $('#documentpiechart').html(
                            "<div class='d-flex justify-content-center align-items-center h-100 text-danger fw-bold'>{{ __('common.no_data_found') }}</div>"
                        );
                        return;
                    }
                    documentpiechart = new ApexCharts(
                        document.querySelector("#documentpiechart"), {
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
                                            filename: "{{ __('document.filename_document_status') }}",
                                            headerCategory: "{{ __('common.status') }}",
                                            headerValue: "{{ __('common.count') }}"
                                        },
                                        svg: {
                                            filename: "{{ __('document.filename_document_status') }}"
                                        },
                                        png: {
                                            filename: "{{ __('document.filename_document_status') }}"
                                        }
                                    }
                                },
                                events: {
                                    dataPointSelection: function(event, chartContext, config) {
                                        let opertional_status = data[config.dataPointIndex]?.status_code ?? '';
                                        if (opertional_status === '') return;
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
                                            "{{ admin_url('manage_document/list') }}?" +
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
                                '#6c757d', // Drafted (0)
                                '#f39c12', // Waiting For Reviewer Approval (1)
                                '#3498db', // Waiting For Verifier Approval (4)
                                '#9b59b6', // Waiting For Approver Approval (6)
                                '#2ecc71', // Document Approved (2)
                                '#e74c3c', // Reviewer Rejected (3)
                                '#c0392b', // Verifier Rejected (5)
                                '#a93226'  // Approver Rejected (7)
                            ],
                            tooltip: {
                                y: {
                                    formatter: val => val + " {{ __('document.document') }}"
                                }
                            }
                        }
                    );
                    documentpiechart.render();
                },
                error: function(xhr) {
                    console.error("Document status error:", xhr.responseText);
                    $('#documentpiechart').html(
                        "<div class='d-flex justify-content-center align-items-center h-100 text-danger'>{{ __('common.failed_load_data') }}</div>"
                    );
                }
            });
       }
        //Assign Document barchat
        var AssgnMonthChart = null;

        function DisplayAssignPolicyMonthCount(company_id = "", location_id = "", unit_id = "", department_id = "",
            start_date = "", end_date = "") {
            var url = "{{ admin_url('document/dashboard/AssignMonthCount') }}";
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
                    <div class="d-flex justify-content-center align-items-center h-100 text-danger fw-bold">{{ __('common.no_data_found') }}</div>
                `);
                        return;
                    }
                    let chartData = prepareMonthChartData(formattedData);
                    AssgnMonthChart = new ApexCharts(
                        document.querySelector("#assignMonthChart"), {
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
                                            filename: "{{ __('document.filename_assign_document_monthwise') }}",
                                            headerCategory: "{{ __('document.month') }}",
                                            headerValue: "{{ __('common.count') }}"
                                        },
                                        svg: {
                                            filename: "{{ __('document.filename_assign_document_monthwise') }}"
                                        },
                                        png: {
                                            filename: "{{ __('document.filename_assign_document_monthwise') }}"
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
                                            start_date: start_date,
                                            end_date: end_date
                                        });
                                        window.location.href =
                                            "{{ admin_url('assign_document/list') }}?" +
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
                            colors: ['#2ecc71'],
                            dataLabels: {
                                enabled: false
                            },
                            tooltip: {
                                y: {
                                    formatter: val => val + " {{ __('document.assign_document') }}"
                                }
                            }
                        }
                    );
                    AssgnMonthChart.render();
                },
                error: function(xhr) {
                    console.error("AJAX error:", xhr.responseText);
                    $('#assignMonthChart').html(
                        "<div class='text-danger fw-bold text-center'>{{ __('common.failed_load_data') }}</div>"
                    );
                }
            });
        }
        // Assign Document pie chart
        var assignpiechart = null;

        function DisplayAssignPolicyStatusCount(company_id = "", location_id = "", unit_id = "", department_id = "",
            start_date = "", end_date = "") {
            let url = "{{ admin_url('document/dashboard/assignpiechart') }}";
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
                            "<div class='d-flex justify-content-center align-items-center h-100 text-danger fw-bold'>{{ __('common.no_data_found') }}</div>"
                        );
                        return;
                    }

                    // Translated display labels only — backend keeps sending raw English
                    let statusLabelMap = {
                        'Drafted': "{{ __('document.status_drafted') }}",
                        'Submitted': "{{ __('document.status_submitted') }}",
                        'Expired': "{{ __('document.expired') }}"
                    };

                    let labels = data.map(v => statusLabelMap[v.status] || v.status);
                    let values = data.map(v => Number(v.count));
                    let total = values.reduce((a, b) => a + b, 0);
                    if (total === 0) {
                        $('#assignpiechart').html(
                            "<div class='d-flex justify-content-center align-items-center h-100 text-danger fw-bold'>{{ __('common.no_data_found') }}</div>"
                        );
                        return;
                    }

                    // Lookup stays keyed on the untranslated English values the backend actually sends
                    let statusMap = {
                        'Drafted': 0,
                        'Submitted': 1,
                        'Expired': 2
                    };

                    assignpiechart = new ApexCharts(
                        document.querySelector("#assignpiechart"), {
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
                                            filename: "{{ __('document.filename_assign_document_status') }}",
                                            headerCategory: "{{ __('common.status') }}",
                                            headerValue: "{{ __('common.count') }}"
                                        },
                                        svg: {
                                            filename: "{{ __('document.filename_assign_document_status') }}"
                                        },
                                        png: {
                                            filename: "{{ __('document.filename_assign_document_status') }}"
                                        }
                                    }
                                },
                                events: {
                                    dataPointSelection: function(event, chartContext, config) {
                                        let row = data[config.dataPointIndex];
                                        let opertional_status = row && row.status_code !== undefined ? row.status_code : statusMap[row ? row.status : ''];
                                        if (opertional_status === undefined) return;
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
                                            "{{ admin_url('assign_document/list') }}?" +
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
                                '#f39c12', // Drafted
                                '#3498db', // Submitted
                                '#e74c3c' // Expired
                            ],
                            tooltip: {
                                y: {
                                    formatter: val => val + " {{ __('document.assign_document') }}"
                                }
                            }
                        }
                    );
                    assignpiechart.render();
                },
                error: function(xhr) {
                    console.error("Assign Document status error:", xhr.responseText);
                    $('#assignpiechart').html(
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
                        $('#location_id').trigger('change.');
                    },
                    error: function(xhr) {
                        alert('{{ __('common.er_fet_loc') }}');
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
            let start_date = $('#start_date').val();
            let end_date = $('#end_date').val();
            // Document cards
            DocDisplayDashboardCards(company_id, location_id, unit_id, department_id, start_date, end_date)
            DisplayDocMonthCount(company_id, location_id, unit_id, department_id, start_date, end_date);
            DisplayDocStatusCount(company_id, location_id, unit_id, department_id, start_date, end_date);
            DisplayAssignPolicyMonthCount(company_id, location_id, unit_id, department_id, start_date, end_date);
            DisplayAssignPolicyStatusCount(company_id, location_id, unit_id, department_id, start_date, end_date);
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
        $('.managedoc').on('click', function() {
            cardRedirectUrl("{{ admin_url('manage_document/list') }}");
        });
        $('.assigncard').on('click', function() {
            cardRedirectUrl("{{ admin_url('assign_document/list') }}");
        });
    </script>
@endpush