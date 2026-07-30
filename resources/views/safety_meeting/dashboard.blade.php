@extends('admin.layouts.layout')
@section('title', __('safety_meeting.meeting_dashboard'))
@section('pageurl', admin_url('meeting/dashboard'))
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
                            <li class="breadcrumb-item " aria-current="page">{{ __('safety_meeting.safety_meeting') }}</li>
                            <li class="breadcrumb-item active" aria-current="page">
                                {{ __('safety_meeting.meeting_dashboard') }}</li>
                        </ol>
                    </nav>
                </div>
            </div>
            <div class="card mainCard border-top border-0 border-4 border-primary">
                <div class="card-header">
                    <div class="card-header d-flex justify-content-between align-items-center p-0 border-0">
                        <h5 class="card-title mb-0">{{ __('safety_meeting.meeting_dashboard') }}</h5>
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
                                <div class="col col-md-4 meeting_total" style="cursor: pointer;">
                                    <div class="card card-dashbaord " style="border-radius: 10px;">
                                        <div class="card-body">
                                            <div class="d-flex align-items-center">
                                                <div class="flex-grow-1">
                                                    <div class="media-body m-0" style="flex: 1; text-align: left;">
                                                        <p class="dashboard_metric_name mb-0" style="font-weight: bold;">
                                                            {{ isset($masterLink[0]['name']) ? $masterLink[0]['name'] : '' }}
                                                        </p>
                                                        <h4 class="font-weight: bold countclass my-0 mb-0 text-black"
                                                            id="meeting_total">
                                                            {{ isset($masterLink[0]['count']) ? $masterLink[0]['count'] : 0 }}
                                                        </h4>
                                                    </div>
                                                    <p class="text-success mt-1 mb-0 font-13">
                                                        {{ __('safety_meeting.closure_percentage') }} <span
                                                            class="text-success font-14" id="meeting_closer">0.00</span>%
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
                                <div class="col col-md-4 task_total" style="cursor: pointer;">
                                    <div class="card card-dashbaord " style="border-radius: 10px;">
                                        <div class="card-body">
                                            <div class="d-flex align-items-center">
                                                <div class="flex-grow-1">
                                                    <div class="media-body m-0" style="flex: 1; text-align: left;">
                                                        <p class="dashboard_metric_name mb-0" style="font-weight: bold;">
                                                            {{ isset($masterLink[1]['name']) ? $masterLink[1]['name'] : '' }}
                                                        </p>
                                                        <h4 class="font-weight: bold countclass my-0 mb-0 text-black"
                                                            id="task_total">
                                                            {{ isset($masterLink[1]['count']) ? $masterLink[1]['count'] : 0 }}
                                                        </h4>
                                                    </div>
                                                    <p class="text-success mt-1 mb-0 font-13">
                                                        {{ __('safety_meeting.closure_percentage') }} <span
                                                            class="text-success font-14" id="task_closer">0.00</span>%
                                                    </p>
                                                </div>
                                                <div class="maindash-widgets-icons text-white"
                                                    style="background-color:#FFEDBF;"><i
                                                        class="dashboardmetriciconfas fas fa-tasks mr-1"></i>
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
                            <h5 class="card-title">{{ __('safety_meeting.meeting_calendar') }}</h5>
                        </div>
                        <div class="card-body" id="meetingCalendar"></div>
                    </div>
                </div>
            </div>
            <div class="row align-items-stretch">
                <div class="col-md-8 mb-3">
                    <div class="card radius-10 card-8-gradient">
                        <div class="card-header">
                            <h5 class="card-title">{{ __('safety_meeting.meeting_based_on_months') }}</h5>
                        </div>
                        <div class="card-body" id="meeting_month"></div>
                    </div>
                </div>
                <div class="col-md-4 mb-3">
                    <div class="card radius-10 card-8-gradient">
                        <div class="card-header">
                            <h5 class="card-title">{{ __('safety_meeting.meeting_based_on_status') }}</h5>
                        </div>
                        <div class="card-body" id="meeting_status"></div>
                    </div>
                </div>
            </div>
            <div class="row align-items-stretch">
                <div class="col-md-8 mb-3">
                    <div class="card radius-10 card-8-gradient">
                        <div class="card-header">
                            <h5 class="card-title">{{ __('safety_meeting.task_based_on_months') }}</h5>
                        </div>
                        <div class="card-body" id="task_month"></div>
                    </div>
                </div>
                <div class="col-md-4 mb-3">
                    <div class="card radius-10 card-8-gradient">
                        <div class="card-header">
                            <h5 class="card-title">{{ __('safety_meeting.task_based_on_status') }}</h5>
                        </div>
                        <div class="card-body" id="task_status"></div>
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
            MeetingDisplayDashboardCount();
            TaskDisplayDashboardCount();
            DisplayMeetingCalendar();
            DisplayMeetingMonthCount();
            MeetingStatusCount();
            DisplayTaskMonthCount();
            TaskStatusCount();
        });

        function MeetingDisplayDashboardCount(company_id = "", location_id = "", unit_id = "", department_id = "",
            start_date = "", end_date = "") {

            var url = "{{ admin_url('meeting/dashboard/MeetingDisplayCardDashboard') }}";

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

                    if (response.MeetingStatus) {

                        let ps = response.MeetingStatus;

                        let meeting_total = parseInt(ps.meeting_total) || 0;
                        let closingPercentage = parseFloat(ps.meeting_closing_percentage) || 0;

                        $('#meeting_total').html(meeting_total);
                        $('#meeting_closer').html(closingPercentage.toFixed(2));
                    }
                },

                error: function(xhr, status, error) {
                    console.error("Error fetching data: ", error);
                }
            });
        }

        function TaskDisplayDashboardCount(company_id = "", location_id = "", unit_id = "", department_id = "",
            start_date = "", end_date = "") {

            var url = "{{ admin_url('meeting/dashboard/TaskDisplayCardDashboard') }}";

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

                    if (response.TaskStatus) {

                        let ps = response.TaskStatus;

                        let task_total = parseInt(ps.task_total) || 0;
                        let closingPercentage = parseFloat(ps.task_closing_percentage) || 0;

                        $('#task_total').html(task_total);
                        $('#task_closer').html(closingPercentage.toFixed(2));
                    }
                },

                error: function(xhr, status, error) {
                    console.error("Error fetching data: ", error);
                }
            });
        }

        var meetingCalendar = null;

        function DisplayMeetingCalendar(company_id = "", location_id = "", unit_id = "", department_id = "", start_date =
            "", end_date = "") {

            var url = "{{ admin_url('meeting/dashboard/MeetingCalendar') }}";

            // Clear container
            $('#meetingCalendar').html('');

            // Destroy old calendar if exists
            if (meetingCalendar) {
                meetingCalendar.destroy();
                meetingCalendar = null;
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
                        $('#meetingCalendar').html(`
                <div class="d-flex justify-content-center align-items-center h-100 text-danger fw-bold">
                    {{ __('safety_meeting.no_data_found') }}
                </div>
            `);
                        return;
                    }

                    meetingCalendar = new FullCalendar.Calendar(
                        document.getElementById('meetingCalendar'), {
                            initialView: 'dayGridMonth',
                            direction: getCalendarDirection(),
                            locale: getCalendarLocale(),
                            height: 'auto', // 👈 KEY
                            expandRows: true, // fill available space
                            contentHeight: 'auto', // no internal scroll
                            aspectRatio: 1.8,
                            headerToolbar: window.isRtl ? {
                                left: '',
                                center: 'title',
                                right: 'prev,next today'
                            } : {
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
                                    "{{ admin_url('meeting/list') }}" +
                                    info.event.id + '?' + params.toString();
                            }
                        }
                    );

                    meetingCalendar.render();
                },
                error: function(xhr) {
                    console.error("Calendar error:", xhr.responseText);
                    $('#meetingCalendar').html(
                        "<div class='text-danger fw-bold text-center'>{{ __('safety_meeting.failed_to_load_data') }}</div>"
                    );
                }
            });
        }

        var meetingMonthchart = null;

        function DisplayMeetingMonthCount(company_id = "", location_id = "", unit_id = "", department_id = "", start_date =
            "", end_date = "") {
            var url = "{{ admin_url('meeting/dashboard/MeetingMonthCount') }}";
            $('#meeting_month').html('');
            if (meetingMonthchart) {
                meetingMonthchart.destroy();
                meetingMonthchart = null;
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
                    if (
                        !formattedData ||
                        !formattedData.series ||
                        formattedData.series[0].data.every(v => v === 0)
                    ) {
                        $('#meeting_month').html(`
                            <div class="d-flex justify-content-center align-items-center h-100 text-danger fw-bold">
                                {{ __('safety_meeting.no_data_found') }}
                            </div>
                        `);
                        return;
                    }
                    let chartData = prepareMonthChartData(formattedData);
                    meetingMonthchart = new ApexCharts(
                        document.querySelector("#meeting_month"), {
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
                                            filename: "{{ __('safety_meeting.meeting_monthwise') }}",
                                            headerCategory: "{{ __('common.month') }}",
                                            headerValue: "{{ __('safety_meeting.meeting_count') }}"
                                        },
                                        svg: {
                                            filename: "{{ __('safety_meeting.meeting_monthwise') }}"
                                        },
                                        png: {
                                            filename: "{{ __('safety_meeting.meeting_monthwise') }}"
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
                                            end_date: end_date,
                                        });
                                        window.location.href =
                                            "{{ admin_url('meeting/list') }}?" +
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
                                    formatter: val => val + "{{ __('safety_meeting.meeting_word') }}"
                                }
                            }
                        }
                    );

                    meetingMonthchart.render();
                },
                error: function(xhr) {
                    console.error("AJAX error:", xhr.responseText);
                    $('#meeting_month').html(
                        "<div class='text-danger fw-bold text-center'>{{ __('safety_meeting.failed_to_load_data') }}</div>"
                    );
                }
            });
        }

        var meetingstatuschart = null;

        function MeetingStatusCount(company_id = "", location_id = "", unit_id = "", department_id = "", start_date = "",
            end_date = "") {

            var url = "{{ admin_url('meeting/dashboard/MeetingStatusCount') }}";

            $('#meeting_status').html("");

            if (meetingstatuschart) {
                meetingstatuschart.destroy();
                meetingstatuschart = null;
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
                        $('#meeting_status').html(
                            "<div class='d-flex justify-content-center align-items-center h-100 text-danger fw-bold'>{{ __('safety_meeting.no_data_found') }}</div>"
                        );
                        return;
                    }

                    let labels = data.map(item => item.status);
                    let values = data.map(item => Number(item.count));
                    let total = values.reduce((a, b) => a + b, 0);

                    if (total === 0) {
                        $('#meeting_status').html(
                            "<div class='d-flex justify-content-center align-items-center h-100 text-danger fw-bold'>{{ __('safety_meeting.no_data_found') }}</div>"
                        );
                        return;
                    }


                    let container = document.querySelector("#meeting_status");

                    if (!container) {
                        console.error("Chart container not found");
                        return;
                    }

                    meetingstatuschart = new ApexCharts(container, {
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
                                        filename: "{{ __('safety_meeting.meeting_status_export') }}",
                                        headerCategory: "{{ __('common.status') }}",
                                        headerValue: "{{ __('common.count') }}"
                                    },
                                    svg: {
                                        filename: "{{ __('safety_meeting.meeting_status_export') }}"
                                    },
                                    png: {
                                        filename: "{{ __('safety_meeting.meeting_status_export') }}"
                                    }
                                }
                            },
                            events: {
                                dataPointSelection: function(event, chartContext, config) {

                                    let selectedStatus =
                                        chartContext.w.globals.labels[config.dataPointIndex];

                                    let statusMap = {
                                        "{{ __('safety_meeting.status_scheduled') }}": 1,
                                        "{{ __('safety_meeting.status_in_progress') }}": 2,
                                        "{{ __('safety_meeting.status_overdue') }}": 3,
                                        "{{ __('safety_meeting.status_completed') }}": 4,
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
                                        "{{ admin_url('meeting/list') }}?" +
                                        params.toString();
                                }
                            }

                        },
                        labels: labels,
                        series: values,
                        legend: {
                            position: 'bottom',
                            inverseOrder: window.isRtl
                        },
                        colors: [
                            '#f39c12', // Scheduled  (Orange)
                            '#3498db', // In Progress (Blue)
                            '#e74c3c', // Over Due    (Red)
                            '#2ecc71' // Completed   (Green)
                        ]
                    });



                    meetingstatuschart.render();
                },

                error: function(xhr) {
                    console.error("Error fetching status chart:", xhr.responseText);
                    $('#meeting_status').html(
                        "<div class='d-flex justify-content-center align-items-center h-100 text-danger'>{{ __('safety_meeting.failed_to_load_data') }}</div>"
                    );
                }
            });
        }

        var taskMonthchart = null;

        function DisplayTaskMonthCount(company_id = "", location_id = "", unit_id = "", department_id = "", start_date = "",
            end_date = "") {
            var url = "{{ admin_url('meeting/dashboard/TaskMonthCount') }}";
            $('#task_month').html('');
            if (taskMonthchart) {
                taskMonthchart.destroy();
                taskMonthchart = null;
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
                    if (
                        !formattedData ||
                        !formattedData.series ||
                        formattedData.series[0].data.every(v => v === 0)
                    ) {
                        $('#task_month').html(`
                            <div class="d-flex justify-content-center align-items-center h-100 text-danger fw-bold">
                                {{ __('safety_meeting.no_data_found') }}
                            </div>
                        `);
                        return;
                    }
                    let chartData = prepareMonthChartData(formattedData);
                    taskMonthchart = new ApexCharts(
                        document.querySelector("#task_month"), {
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
                                            filename: "{{ __('safety_meeting.task_monthwise') }}",
                                            headerCategory: "{{ __('safety_meeting.month') }}",
                                            headerValue: "{{ __('safety_meeting.task_count') }}"
                                        },
                                        svg: {
                                            filename: "{{ __('safety_meeting.task_monthwise') }}"
                                        },
                                        png: {
                                            filename: "{{ __('safety_meeting.task_monthwise') }}"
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
                                            end_date: end_date,
                                        });
                                        window.location.href =
                                            "{{ admin_url('meeting/task_list') }}?" +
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
                                opposite: window.isRtl,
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
                                    formatter: val => val + "{{ __('safety_meeting.task_label') }}"
                                }
                            }
                        }
                    );

                    taskMonthchart.render();
                },
                error: function(xhr) {
                    console.error("AJAX error:", xhr.responseText);
                    $('#task_month').html(
                        "<div class='text-danger fw-bold text-center'>{{ __('safety_meeting.failed_to_load_data') }}</div>"
                    );
                }
            });
        }

        var taskstatuschart = null;

        function TaskStatusCount(company_id = "", location_id = "", unit_id = "", department_id = "", start_date = "",
            end_date = "") {

            var url = "{{ admin_url('meeting/dashboard/TaskStatusCount') }}";

            $('#task_status').html("");

            if (taskstatuschart) {
                taskstatuschart.destroy();
                taskstatuschart = null;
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
                        $('#task_status').html(
                            "<div class='d-flex justify-content-center align-items-center h-100 text-danger fw-bold'>{{ __('safety_meeting.no_data_found') }}</div>"
                        );
                        return;
                    }

                    let labels = data.map(item => item.status);
                    let values = data.map(item => Number(item.count));
                    let total = values.reduce((a, b) => a + b, 0);

                    if (total === 0) {
                        $('#task_status').html(
                            "<div class='d-flex justify-content-center align-items-center h-100 text-danger fw-bold'>{{ __('safety_meeting.no_data_found') }}</div>"
                        );
                        return;
                    }


                    let container = document.querySelector("#task_status");

                    if (!container) {
                        console.error("Chart container not found");
                        return;
                    }

                    taskstatuschart = new ApexCharts(container, {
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
                                        filename: "{{ __('safety_meeting.task_status_export') }}",
                                        headerCategory: "{{ __('common.status') }}",
                                        headerValue: "{{ __('common.count') }}"
                                    },
                                    svg: {
                                        filename: "{{ __('safety_meeting.task_status_export') }}"
                                    },
                                    png: {
                                        filename: "{{ __('safety_meeting.task_status_export') }}"
                                    }
                                }
                            },
                            events: {
                                dataPointSelection: function(event, chartContext, config) {

                                    let selectedStatus =
                                        chartContext.w.globals.labels[config.dataPointIndex];

                                    let statusMap = {
                                        "{{ __('common.pending') }}": 1,
                                        "{{ __('common.irrelevant') }}": 2,
                                        "{{ __('safety_meeting.approved_closed') }}": 3,
                                        "{{ __('safety_meeting.ca_pending') }}": 4,
                                        "{{ __('common.waiting_for_approval') }}": 5,
                                        "{{ __('common.approved') }}": 6,
                                        "{{ __('common.rejected') }}": 7,
                                        "{{ __('safety_meeting.overdue') }}": 8,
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
                                        "{{ admin_url('meeting/task_list') }}?" +
                                        params.toString();
                                }
                            }

                        },
                        labels: labels,
                        series: values,
                        legend: {
                            position: 'bottom',
                            inverseOrder: window.isRtl
                        },
                        colors: [
                            '#95a5a6', // Drafted (grey)
                            '#3498db', // Reviewer Pending (blue)
                            '#9b59b6', // Permit Reopen/Stopped (purple)
                            '#2ecc71', // Permit Closed (dark grey)
                            '#f39c12', // Approver - Approval Pending (orange)
                            '#e74c3c', // Permit Rejected By Reviewer (red)
                            '#2c3e50', // Permit Approved By Approver (green)
                            '#c0392b', // Permit Rejected By Approver (dark red)
                            '#8e44ad', // Reopen - Reviewer Not Reviewed (dark purple)
                            '#d35400' // Reopen - Approver Not Approved (dark orange)
                        ]
                    });



                    taskstatuschart.render();
                },

                error: function(xhr) {
                    console.error("Error fetching status chart:", xhr.responseText);
                    $('#task_status').html(
                        "<div class='d-flex justify-content-center align-items-center h-100 text-danger'>{{ __('safety_meeting.failed_to_load_data') }}</div>"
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
                        $('#location_id').trigger('change');
                    },
                    error: function(xhr) {
                        alert('{{ __('safety_meeting.er_fet_loc') }}');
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
                        $('#unit_id').empty().append(
                            '<option value="">{{ __('common.select_unit') }}</option>');
                        $.each(data, function(key, value) {
                            $('#unit_id').append('<option value="' + value.id + '">' + value
                                .name + '</option>');
                        });
                        $('#unit_id').trigger('change');
                    },
                    error: function(xhr) {
                        alert('{{ __('safety_meeting.er_fet_unit') }}');
                    }
                });
            } else {
                $('#unit_id').empty().append('<option value="">{{ __('common.select_unit') }}</option>');
                $('#unit_id').trigger('change');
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
                        alert('{{ __('safety_meeting.er_fet_dep') }}');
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

            MeetingDisplayDashboardCount(company_id, location_id, unit_id, department_id, start_date, end_date);
            TaskDisplayDashboardCount(company_id, location_id, unit_id, department_id, start_date, end_date);
            DisplayMeetingCalendar(company_id, location_id, unit_id, department_id, start_date, end_date);
            DisplayMeetingMonthCount(company_id, location_id, unit_id, department_id, start_date, end_date);
            MeetingStatusCount(company_id, location_id, unit_id, department_id, start_date, end_date);
            DisplayTaskMonthCount(company_id, location_id, unit_id, department_id, start_date, end_date);
            TaskStatusCount(company_id, location_id, unit_id, department_id, start_date, end_date);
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

        $('.meeting_total').on('click', function() {
            cardRedirectUrl("{{ admin_url('meeting/list') }}");
        });
        $('.task_total').on('click', function() {
            cardRedirectUrl("{{ admin_url('meeting/task_list') }}");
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
