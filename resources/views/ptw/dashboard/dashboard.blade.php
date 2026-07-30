@extends('admin.layouts.layout')
@section('title', __('common.dashboard'))
@section('pageurl', admin_url('ptw/dashboard'))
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
                            <li class="breadcrumb-item " aria-current="page">{{ __('ptw.ptw') }}</li>
                            <li class="breadcrumb-item active" aria-current="page">{{ __('ptw.dashboard') }}</li>
                        </ol>
                    </nav>
                </div>
            </div>
            <div class="card mainCard border-top border-0 border-4 border-primary">
                <div class="card-header">
                    <div class="card-header d-flex justify-content-between align-items-center p-0 border-0">
                        <h5 class="card-title mb-0">{{ __('ptw.dashboard') }}</h5>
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
                                <div class="col col-md-4 general_total" style="cursor: pointer;">
                                    <div class="card card-dashbaord " style="border-radius: 10px;">
                                        <div class="card-body">
                                            <div class="d-flex align-items-center">
                                                <div class="flex-grow-1">
                                                    <div class="media-body m-0" style="flex: 1; text-align: left;">
                                                        <p class="dashboard_metric_name mb-0" style="font-weight: bold;">
                                                            {{ isset($masterLink[0]['name']) ? $masterLink[0]['name'] : '' }}
                                                        </p>
                                                        <h4 class="font-weight: bold countclass my-0 mb-0 text-black"
                                                            id="general_total">
                                                            {{ isset($masterLink[0]['count']) ? $masterLink[0]['count'] : 0 }}
                                                        </h4>
                                                    </div>
                                                    <p class="text-success mt-1 mb-0 font-13">{{ __('common.cls_perc') }}
                                                        <span class="text-success font-14" id="general_closer">0.00</span>%
                                                    </p>
                                                </div>
                                                <div class="maindash-widgets-icons text-white"
                                                    style="background-color:#FFEDBF;"><i
                                                        class="dashboardmetriciconfas fas fa-file-signature mr-1"></i>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col col-md-4 hot_total" style="cursor: pointer;">
                                    <div class="card card-dashbaord " style="border-radius: 10px;">
                                        <div class="card-body">
                                            <div class="d-flex align-items-center">
                                                <div class="flex-grow-1">
                                                    <div class="media-body m-0" style="flex: 1; text-align: left;">
                                                        <p class="dashboard_metric_name mb-0" style="font-weight: bold;">
                                                            {{ isset($masterLink[1]['name']) ? $masterLink[1]['name'] : '' }}
                                                        </p>
                                                        <h4 class="font-weight: bold countclass my-0 mb-0 text-black"
                                                            id="hot_total">
                                                            {{ isset($masterLink[1]['count']) ? $masterLink[1]['count'] : 0 }}
                                                        </h4>
                                                    </div>
                                                    <p class="text-success mt-1 mb-0 font-13">
                                                        {{ __('common.cls_perc') }}<span class="text-success font-14"
                                                            id="hot_closer">0.00</span>%
                                                    </p>
                                                </div>
                                                <div class="maindash-widgets-icons text-white"
                                                    style="background-color:#FFEDBF;"><i
                                                        class="dashboardmetriciconfas fas fa-fire mr-1"></i>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col col-md-4 height_total" style="cursor: pointer;">
                                    <div class="card card-dashbaord " style="border-radius: 10px;">
                                        <div class="card-body">
                                            <div class="d-flex align-items-center">
                                                <div class="flex-grow-1">
                                                    <div class="media-body m-0" style="flex: 1; text-align: left;">
                                                        <p class="dashboard_metric_name mb-0" style="font-weight: bold;">
                                                            {{ isset($masterLink[2]['name']) ? $masterLink[2]['name'] : '' }}
                                                        </p>
                                                        <h4 class="font-weight: bold countclass my-0 mb-0 text-black"
                                                            id="height_total">
                                                            {{ isset($masterLink[2]['count']) ? $masterLink[2]['count'] : 0 }}
                                                        </h4>
                                                    </div>
                                                    <p class="text-success mt-1 mb-0 font-13">{{ __('common.cls_perc') }}
                                                        <span class="text-success font-14" id="height_closer">0.00</span>%
                                                    </p>
                                                </div>
                                                <div class="maindash-widgets-icons text-white"
                                                    style="background-color:#FFEDBF;"><i
                                                        class="dashboardmetriciconfas fas fa-hard-hat mr-1"></i>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col col-md-4 lifting_total" style="cursor: pointer;">
                                    <div class="card card-dashbaord " style="border-radius: 10px;">
                                        <div class="card-body">
                                            <div class="d-flex align-items-center">
                                                <div class="flex-grow-1">
                                                    <div class="media-body m-0" style="flex: 1; text-align: left;">
                                                        <p class="dashboard_metric_name mb-0" style="font-weight: bold;">
                                                            {{ isset($masterLink[3]['name']) ? $masterLink[3]['name'] : '' }}
                                                        </p>
                                                        <h4 class="font-weight: bold countclass my-0 mb-0 text-black"
                                                            id="lifting_total">
                                                            {{ isset($masterLink[3]['count']) ? $masterLink[3]['count'] : 0 }}
                                                        </h4>
                                                    </div>
                                                    <p class="text-success mt-1 mb-0 font-13">{{ __('common.cls_perc') }}
                                                        <span class="text-success font-14"
                                                            id="lifting_closer">0.00</span>%
                                                    </p>
                                                </div>
                                                <div class="maindash-widgets-icons text-white"
                                                    style="background-color:#FFEDBF;"><i
                                                        class="dashboardmetriciconfas fas fa-dolly mr-1"></i>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col col-md-4 night_total" style="cursor: pointer;">
                                    <div class="card card-dashbaord " style="border-radius: 10px;">
                                        <div class="card-body">
                                            <div class="d-flex align-items-center">
                                                <div class="flex-grow-1">
                                                    <div class="media-body m-0" style="flex: 1; text-align: left;">
                                                        <p class="dashboard_metric_name mb-0" style="font-weight: bold;">
                                                            {{ isset($masterLink[4]['name']) ? $masterLink[4]['name'] : '' }}
                                                        </p>
                                                        <h4 class="font-weight: bold countclass my-0 mb-0 text-black"
                                                            id="night_total">
                                                            {{ isset($masterLink[4]['count']) ? $masterLink[4]['count'] : 0 }}
                                                        </h4>
                                                    </div>
                                                    <p class="text-success mt-1 mb-0 font-13">
                                                        {{ __('common.cls_perc') }}<span class="text-success font-14"
                                                            id="night_closer">0.00</span>%
                                                    </p>
                                                </div>
                                                <div class="maindash-widgets-icons text-white"
                                                    style="background-color:#FFEDBF;"><i
                                                        class="dashboardmetriciconfas fas fa-moon mr-1"></i>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col col-md-4 excavation_total" style="cursor: pointer;">
                                    <div class="card card-dashbaord " style="border-radius: 10px;">
                                        <div class="card-body">
                                            <div class="d-flex align-items-center">
                                                <div class="flex-grow-1">
                                                    <div class="media-body m-0" style="flex: 1; text-align: left;">
                                                        <p class="dashboard_metric_name mb-0" style="font-weight: bold;">
                                                            {{ isset($masterLink[5]['name']) ? $masterLink[5]['name'] : '' }}
                                                        </p>
                                                        <h4 class="font-weight: bold countclass my-0 mb-0 text-black"
                                                            id="excavation_total">
                                                            {{ isset($masterLink[5]['count']) ? $masterLink[5]['count'] : 0 }}
                                                        </h4>
                                                    </div>
                                                    <p class="text-success mt-1 mb-0 font-13">
                                                        {{ __('common.cls_perc') }}<span class="text-success font-14"
                                                            id="excavation_total">0.00</span>%
                                                    </p>
                                                </div>
                                                <div class="maindash-widgets-icons text-white"
                                                    style="background-color:#FFEDBF;"><i
                                                        class="dashboardmetriciconfas fas fa-moon mr-1"></i>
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
                            <h5 class="card-title">{{ __('ptw.general_permit_months') }}</h5>
                        </div>
                        <div class="card-body" id="general_permit_month"></div>
                    </div>
                </div>
                <div class="col-md-4 mb-3">
                    <div class="card radius-10 card-8-gradient">
                        <div class="card-header">
                            <h5 class="card-title">{{ __('ptw.general_permit_status') }}</h5>
                        </div>
                        <div class="card-body" id="general_permit_status"></div>
                    </div>
                </div>
            </div>
            <div class="row align-items-stretch">
                <div class="col-md-8 mb-3">
                    <div class="card radius-10 card-8-gradient">
                        <div class="card-header">
                            <h5 class="card-title">{{ __('ptw.hot_permit_months') }}</h5>
                        </div>
                        <div class="card-body" id="hot_permit_month"></div>
                    </div>
                </div>
                <div class="col-md-4 mb-3">
                    <div class="card radius-10 card-8-gradient">
                        <div class="card-header">
                            <h5 class="card-title">{{ __('ptw.hot_permit_status') }}</h5>
                        </div>
                        <div class="card-body" id="hot_permit_status"></div>
                    </div>
                </div>
            </div>
            <div class="row align-items-stretch">
                <div class="col-md-8 mb-3">
                    <div class="card radius-10 card-8-gradient">
                        <div class="card-header">
                            <h5 class="card-title">{{ __('ptw.height_permit_months') }}</h5>
                        </div>
                        <div class="card-body" id="height_permit_month"></div>
                    </div>
                </div>
                <div class="col-md-4 mb-3">
                    <div class="card radius-10 card-8-gradient">
                        <div class="card-header">
                            <h5 class="card-title">{{ __('ptw.height_permit_status') }}</h5>
                        </div>
                        <div class="card-body" id="height_permit_status"></div>
                    </div>
                </div>
            </div>
            <div class="row align-items-stretch">
                <div class="col-md-8 mb-3">
                    <div class="card radius-10 card-8-gradient">
                        <div class="card-header">
                            <h5 class="card-title">{{ __('ptw.lifting_permit_months') }}</h5>
                        </div>
                        <div class="card-body" id="lifting_permit_month"></div>
                    </div>
                </div>
                <div class="col-md-4 mb-3">
                    <div class="card radius-10 card-8-gradient">
                        <div class="card-header">
                            <h5 class="card-title">{{ __('ptw.lifting_permit_status') }}</h5>
                        </div>
                        <div class="card-body" id="lifting_permit_status"></div>
                    </div>
                </div>
            </div>
            <div class="row align-items-stretch">
                <div class="col-md-8 mb-3">
                    <div class="card radius-10 card-8-gradient">
                        <div class="card-header">
                            <h5 class="card-title">{{ __('ptw.night_permit_months') }}</h5>
                        </div>
                        <div class="card-body" id="night_permit_month"></div>
                    </div>
                </div>
                <div class="col-md-4 mb-3">
                    <div class="card radius-10 card-8-gradient">
                        <div class="card-header">
                            <h5 class="card-title">{{ __('ptw.night_permit_status') }}</h5>
                        </div>
                        <div class="card-body" id="night_permit_status"></div>
                    </div>
                </div>
            </div>
            <div class="row align-items-stretch">
                <div class="col-md-8 mb-3">
                    <div class="card radius-10 card-8-gradient">
                        <div class="card-header">
                            <h5 class="card-title">{{ __('ptw.excavation_permit_months') }}</h5>
                        </div>
                        <div class="card-body" id="excavation_permit_month"></div>
                    </div>
                </div>
                <div class="col-md-4 mb-3">
                    <div class="card radius-10 card-8-gradient">
                        <div class="card-header">
                            <h5 class="card-title">{{ __('ptw.excavation_permit_status') }}</h5>
                        </div>
                        <div class="card-body" id="excavation_permit_status"></div>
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
            GeneralDisplayDashboardCount();
            HotDisplayDashboardCount();
            HeightDisplayDashboardCount();
            LiftingDisplayDashboardCount();
            NightDisplayDashboardCount();
            ExcavationDisplayDashboardCount();
            DisplayGeneralPermitMonthCount();
            GeneralStatusCount();
            DisplayHotPermitMonthCount();
            HotStatusCount();
            DisplayHeightPermitMonthCount();
            HeightStatusCount();
            DisplayLiftingPermitMonthCount();
            LiftingStatusCount();
            DisplayNightPermitMonthCount();
            DisplayExcavationPermitMonthCount();
            ExcavationStatusCount();
            NightStatusCount();
        });

        function GeneralDisplayDashboardCount(company_id = "", location_id = "", unit_id = "", department_id = "",
            start_date = "", end_date = "") {
            var url = "{{ admin_url('ptw/dashboard/GeneralDisplayCardDashboard') }}";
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
                    if (response.GeneralStatus) {
                        let ps = response.GeneralStatus;
                        let general_total = parseInt(ps.general_total) || 0;
                        let closingPercentage = parseFloat(ps.general_closing_percentage) || 0;
                        $('#general_total').html(general_total);
                        $('#general_closer').html(closingPercentage.toFixed(2));
                    }
                },
                error: function(xhr, status, error) {
                    console.error("Error fetching data: ", error);
                }
            });
        }

        function HotDisplayDashboardCount(company_id = "", location_id = "", unit_id = "", department_id = "",
            start_date = "", end_date = "") {
            var url = "{{ admin_url('ptw/dashboard/HotDisplayCardDashboard') }}";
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
                    if (response.HotStatus) {
                        let ps = response.HotStatus;
                        let hot_total = parseInt(ps.hot_total) || 0;
                        let closingPercentage = parseFloat(ps.hot_closing_percentage) || 0;
                        $('#hot_total').html(hot_total);
                        $('#hot_closer').html(closingPercentage.toFixed(2));
                    }
                },
                error: function(xhr, status, error) {
                    console.error("Error fetching data: ", error);
                }
            });
        }

        function HeightDisplayDashboardCount(company_id = "", location_id = "", unit_id = "", department_id = "",
            start_date = "", end_date = "") {
            var url = "{{ admin_url('ptw/dashboard/HeightDisplayCardDashboard') }}";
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
                    if (response.HeightStatus) {
                        let ps = response.HeightStatus;
                        let height_total = parseInt(ps.height_total) || 0;
                        let closingPercentage = parseFloat(ps.height_closing_percentage) || 0;
                        $('#height_total').html(height_total);
                        $('#height_closer').html(closingPercentage.toFixed(2));
                    }
                },
                error: function(xhr, status, error) {
                    console.error("Error fetching data: ", error);
                }
            });
        }

        function LiftingDisplayDashboardCount(company_id = "", location_id = "", unit_id = "", department_id = "",
            start_date = "", end_date = "") {
            var url = "{{ admin_url('ptw/dashboard/LiftingDisplayCardDashboard') }}";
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
                    if (response.LiftingStatus) {
                        let ps = response.LiftingStatus;
                        let lifting_total = parseInt(ps.lifting_total) || 0;
                        let closingPercentage = parseFloat(ps.lifting_closing_percentage) || 0;
                        $('#lifting_total').html(lifting_total);
                        $('#lifting_closer').html(closingPercentage.toFixed(2));
                    }
                },
                error: function(xhr, status, error) {
                    console.error("Error fetching data: ", error);
                }
            });
        }

        function NightDisplayDashboardCount(company_id = "", location_id = "", unit_id = "", department_id = "",
            start_date = "", end_date = "") {
            var url = "{{ admin_url('ptw/dashboard/NightDisplayCardDashboard') }}";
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
                    if (response.NightStatus) {
                        let ps = response.NightStatus;
                        let night_total = parseInt(ps.night_total) || 0;
                        let closingPercentage = parseFloat(ps.night_closing_percentage) || 0;
                        $('#night_total').html(night_total);
                        $('#night_closer').html(closingPercentage.toFixed(2));
                    }
                },
                error: function(xhr, status, error) {
                    console.error("Error fetching data: ", error);
                }
            });
        }

        function ExcavationDisplayDashboardCount(company_id = "", location_id = "", unit_id = "", department_id = "",
            start_date = "", end_date = "") {
            var url = "{{ admin_url('ptw/dashboard/ExcavationDisplayCardDashboard') }}";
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
                    if (response.ExcavationStatus) {
                        let ps = response.ExcavationStatus;
                        let excavation_total = parseInt(ps.excavation_total) || 0;
                        let closingPercentage = parseFloat(ps.excavation_closing_percentage) || 0;
                        $('#excavation_total').html(excavation_total);
                        $('#excavation_closer').html(closingPercentage.toFixed(2));
                    }
                },
                error: function(xhr, status, error) {
                    console.error("Error fetching data: ", error);
                }
            });
        }
        var generalMonthchart = null;

        function DisplayGeneralPermitMonthCount(company_id = "", location_id = "", unit_id = "", department_id = "",
            start_date = "", end_date = "") {
            var url = "{{ admin_url('ptw/dashboard/GeneralPermitMonth') }}";
            $('#general_permit_month').html('');
            if (generalMonthchart) {
                generalMonthchart.destroy();
                generalMonthchart = null;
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
                        $('#general_permit_month').html(`
                            <div class="d-flex justify-content-center align-items-center h-100 text-danger fw-bold">
                                {{ __('ptw.no_data_found') }}
                            </div>
                        `);
                        return;
                    }
                    let chartData = prepareMonthChartData(formattedData);
                    generalMonthchart = new ApexCharts(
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
                                            filename: "{{ __('ptw.general_permit_month_csv_file') }}",
                                            headerCategory: "{{ __('common.month') }}",
                                            headerValue: "{{ __('ptw.general_permit_count') }}"
                                        },
                                        svg: {
                                            filename: "{{ __('ptw.general_permit_month_svg_file') }}"
                                        },
                                        png: {
                                            filename: "{{ __('ptw.general_permit_month_png_file') }}"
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
                                            "{{ admin_url('ptw/general_work_permit_list') }}?" +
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
                                    formatter: val => `${val} {{ __('ptw.general_permit') }}`
                                }
                            }
                        }
                    );
                    generalMonthchart.render();
                },
                error: function(xhr) {
                    console.error("AJAX error:", xhr.responseText);
                    $('#general_permit_month').html(
                        "<div class='text-danger fw-bold text-center'>{{ __('ptw.failed_to_load_data') }}</div>"
                    );
                }
            });
        }
        var generalstatuschart = null;

        function GeneralStatusCount(company_id = "", location_id = "", unit_id = "", department_id = "", start_date = "",
            end_date = "") {
            var url = "{{ admin_url('ptw/dashboard/GeneralStatusCount') }}";
            $('#general_permit_status').html("");
            if (generalstatuschart) {
                generalstatuschart.destroy();
                generalstatuschart = null;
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
                    var data = response.status_data;
                    if (!Array.isArray(data) || data.length === 0 || data.every(item => item.count === 0)) {
                        $('#general_permit_status').html(
                            "<div class='d-flex justify-content-center align-items-center h-100 text-danger fw-bold'>{{ __('ptw.no_data_found') }}</div>"
                        );
                        return;
                    }
                    let labels = data.map(item => {
                        switch (item.status) {
                            case 'Drafted':
                                return "{{ __('ptw.drafted') }}";
                            case 'Reviewer Pending':
                                return "{{ __('ptw.reviewer_pending') }}";
                            case 'Permit Reopen/Stopped':
                                return "{{ __('ptw.permit_reopen_stopped') }}";
                            case 'Permit Closed':
                                return "{{ __('ptw.permit_closed') }}";
                            case 'Approver - Approval Pending':
                                return "{{ __('ptw.approver_approval_pending') }}";
                            case 'Permit Rejected By Reviewer':
                                return "{{ __('ptw.permit_rejected_by_reviewer') }}";
                            case 'Permit Approved By Approver':
                                return "{{ __('ptw.permit_approved_by_approver') }}";
                            case 'Permit Rejected By Approver':
                                return "{{ __('ptw.permit_rejected_by_approver') }}";
                            case 'Reopen - Reviewer Not Reviewed':
                                return "{{ __('ptw.reopen_reviewer_not_reviewed') }}";
                            case 'Reopen - Approver Not Approved':
                                return "{{ __('ptw.reopen_approver_not_approved') }}";
                            default:
                                return item.status;
                        }
                    });
                    let values = data.map(item => Number(item.count));
                    let container = document.querySelector("#general_permit_status");
                    if (!container) {
                        console.error("Chart container not found");
                        return;
                    }
                    generalstatuschart = new ApexCharts(container, {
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
                                        filename: "{{ __('ptw.general_permit_status_csv_file') }}",
                                        headerCategory: "{{ __('common.status') }}",
                                        headerValue: "{{ __('common.count') }}"
                                    },
                                    svg: {
                                        filename: "{{ __('ptw.general_permit_status_svg_file') }}"
                                    },
                                    png: {
                                        filename: "{{ __('ptw.general_permit_status_png_file') }}"
                                    }
                                }
                            },
                            events: {
                                dataPointSelection: function(event, chartContext, config) {
                                    let selectedStatus =
                                        chartContext.w.globals.labels[config.dataPointIndex];
                                    let statusMap = {
                                        "{{ __('ptw.drafted') }}": 0,
                                        "{{ __('ptw.reviewer_pending') }}": 1,
                                        "{{ __('ptw.permit_reopen_stopped') }}": 2,
                                        "{{ __('ptw.permit_closed') }}": 3,
                                        "{{ __('ptw.approver_approval_pending') }}": 4,
                                        "{{ __('ptw.permit_rejected_by_reviewer') }}": 5,
                                        "{{ __('ptw.permit_approved_by_approver') }}": 6,
                                        "{{ __('ptw.permit_rejected_by_approver') }}": 7,
                                        "{{ __('ptw.reopen_reviewer_not_reviewed') }}": 8,
                                        "{{ __('ptw.reopen_approver_not_approved') }}": 9
                                    };
                                    let general_status = statusMap[selectedStatus];
                                    if (general_status === undefined) return;
                                    let params = new URLSearchParams({
                                        app_status: general_status,
                                        company: company_id,
                                        location: location_id,
                                        unit: unit_id,
                                        department: department_id,
                                        start_date: start_date,
                                        end_date: end_date,
                                    });
                                    window.location.href =
                                        "{{ admin_url('ptw/general_work_permit_list') }}?" +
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
                    generalstatuschart.render();
                },
                error: function(xhr) {
                    console.error("Error fetching status chart:", xhr.responseText);
                    $('#general_permit_status').html(
                        "<div class='d-flex justify-content-center align-items-center h-100 text-danger'>{{ __('ptw.failed_to_load_data') }}</div>"
                    );
                }
            });
        }
        var hotMonthchart = null;

        function DisplayHotPermitMonthCount(company_id = "", location_id = "", unit_id = "", department_id = "",
            start_date = "", end_date = "") {
            var url = "{{ admin_url('ptw/dashboard/HotPermitMonth') }}";
            $('#hot_permit_month').html('');
            if (hotMonthchart) {
                hotMonthchart.destroy();
                hotMonthchart = null;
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
                        $('#hot_permit_month').html(`
                            <div class="d-flex justify-content-center align-items-center h-100 text-danger fw-bold">
                                {{ __('ptw.no_data_found') }}
                            </div>
                        `);
                        return;
                    }
                    let chartData = prepareMonthChartData(formattedData);
                    hotMonthchart = new ApexCharts(
                        document.querySelector("#hot_permit_month"), {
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
                                            filename: "{{ __('ptw.hot_permit_month_csv_file') }}",
                                            headerCategory: "{{ __('common.month') }}",
                                            headerValue: "{{ __('ptw.hot_permit_count') }}"
                                        },
                                        svg: {
                                            filename: "{{ __('ptw.hot_permit_month_svg_file') }}"
                                        },
                                        png: {
                                            filename: "{{ __('ptw.hot_permit_month_png_file') }}"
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
                                            "{{ admin_url('ptw/hot_work_permit_list') }}?" +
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
                                    formatter: val => `${val} {{ __('ptw.hot_permit') }}`
                                }
                            }
                        }
                    );
                    hotMonthchart.render();
                },
                error: function(xhr) {
                    console.error("AJAX error:", xhr.responseText);
                    $('#hot_permit_month').html(
                        "<div class='text-danger fw-bold text-center'>{{ __('ptw.failed_to_load_data') }}</div>"
                    );
                }
            });
        }
        var hotstatuschart = null;

        function HotStatusCount(company_id = "", location_id = "", unit_id = "", department_id = "", start_date = "",
            end_date = "") {
            var url = "{{ admin_url('ptw/dashboard/HotStatusCount') }}";
            $('#hot_permit_status').html("");
            if (hotstatuschart) {
                hotstatuschart.destroy();
                hotstatuschart = null;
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
                    var data = response.status_data;
                    if (!Array.isArray(data) || data.length === 0 || data.every(item => item.count === 0)) {
                        $('#hot_permit_status').html(
                            "<div class='d-flex justify-content-center align-items-center h-100 text-danger fw-bold'>{{ __('ptw.no_data_found') }}</div>"
                        );
                        return;
                    }
                    let labels = data.map(item => {
                        switch (item.status) {
                            case 'Drafted':
                                return "{{ __('ptw.drafted') }}";
                            case 'Reviewer Pending':
                                return "{{ __('ptw.reviewer_pending') }}";
                            case 'Permit Reopen/Stopped':
                                return "{{ __('ptw.permit_reopen_stopped') }}";
                            case 'Permit Closed':
                                return "{{ __('ptw.permit_closed') }}";
                            case 'Approver - Approval Pending':
                                return "{{ __('ptw.approver_approval_pending') }}";
                            case 'Permit Rejected By Reviewer':
                                return "{{ __('ptw.permit_rejected_by_reviewer') }}";
                            case 'Permit Approved By Approver':
                                return "{{ __('ptw.permit_approved_by_approver') }}";
                            case 'Permit Rejected By Approver':
                                return "{{ __('ptw.permit_rejected_by_approver') }}";
                            case 'Reopen - Reviewer Not Reviewed':
                                return "{{ __('ptw.reopen_reviewer_not_reviewed') }}";
                            case 'Reopen - Approver Not Approved':
                                return "{{ __('ptw.reopen_approver_not_approved') }}";
                            default:
                                return item.status;
                        }
                    });
                    let values = data.map(item => Number(item.count));
                    let container = document.querySelector("#hot_permit_status");
                    if (!container) {
                        console.error("Chart container not found");
                        return;
                    }
                    hotstatuschart = new ApexCharts(container, {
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
                                        filename: "{{ __('ptw.hot_permit_status_csv_file') }}",
                                        headerCategory: "{{ __('common.status') }}",
                                        headerValue: "{{ __('common.count') }}"
                                    },
                                    svg: {
                                        filename: "{{ __('ptw.hot_permit_status_svg_file') }}"
                                    },
                                    png: {
                                        filename: "{{ __('ptw.hot_permit_status_png_file') }}"
                                    }
                                }
                            },
                            events: {
                                dataPointSelection: function(event, chartContext, config) {
                                    let selectedStatus =
                                        chartContext.w.globals.labels[config.dataPointIndex];
                                    let statusMap = {
                                        "{{ __('ptw.drafted') }}": 0,
                                        "{{ __('ptw.reviewer_pending') }}": 1,
                                        "{{ __('ptw.permit_reopen_stopped') }}": 2,
                                        "{{ __('ptw.permit_closed') }}": 3,
                                        "{{ __('ptw.approver_approval_pending') }}": 4,
                                        "{{ __('ptw.permit_rejected_by_reviewer') }}": 5,
                                        "{{ __('ptw.permit_approved_by_approver') }}": 6,
                                        "{{ __('ptw.permit_rejected_by_approver') }}": 7,
                                        "{{ __('ptw.reopen_reviewer_not_reviewed') }}": 8,
                                        "{{ __('ptw.reopen_approver_not_approved') }}": 9
                                    };
                                    let hot_status = statusMap[selectedStatus];
                                    if (hot_status === undefined) return;
                                    let params = new URLSearchParams({
                                        app_status: hot_status,
                                        company: company_id,
                                        location: location_id,
                                        unit: unit_id,
                                        department: department_id,
                                        start_date: start_date,
                                        end_date: end_date,
                                    });
                                    window.location.href =
                                        "{{ admin_url('ptw/hot_work_permit_list') }}?" +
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
                    hotstatuschart.render();
                },
                error: function(xhr) {
                    console.error("Error fetching status chart:", xhr.responseText);
                    $('#hot_permit_status').html(
                        "<div class='d-flex justify-content-center align-items-center h-100 text-danger'>{{ __('ptw.failed_to_load_data') }}</div>"
                    );
                }
            });
        }
        var heightMonthchart = null;

        function DisplayHeightPermitMonthCount(company_id = "", location_id = "", unit_id = "", department_id = "",
            start_date = "", end_date = "") {
            var url = "{{ admin_url('ptw/dashboard/HeightPermitMonth') }}";
            $('#height_permit_month').html('');
            if (heightMonthchart) {
                heightMonthchart.destroy();
                heightMonthchart = null;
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
                        $('#height_permit_month').html(`
                            <div class="d-flex justify-content-center align-items-center h-100 text-danger fw-bold">
                                {{ __('ptw.no_data_found') }}
                            </div>
                        `);
                        return;
                    }
                    let chartData = prepareMonthChartData(formattedData);
                    heightMonthchart = new ApexCharts(
                        document.querySelector("#height_permit_month"), {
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
                                            filename: "{{ __('ptw.height_permit_month_csv_file') }}",
                                            headerCategory: "{{ __('common.month') }}",
                                            headerValue: "{{ __('ptw.height_permit_count') }}"
                                        },
                                        svg: {
                                            filename: "{{ __('ptw.height_permit_month_svg_file') }}"
                                        },
                                        png: {
                                            filename: "{{ __('ptw.height_permit_month_png_file') }}"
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
                                            "{{ admin_url('ptw/height_work_permit_list') }}?" +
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
                                    formatter: val => `${val} {{ __('ptw.height_permit') }}`
                                }
                            }
                        }
                    );
                    heightMonthchart.render();
                },
                error: function(xhr) {
                    console.error("AJAX error:", xhr.responseText);
                    $('#height_permit_month').html(
                        "<div class='text-danger fw-bold text-center'>{{ __('ptw.failed_to_load_data') }}</div>"
                    );
                }
            });
        }
        var heightstatuschart = null;

        function HeightStatusCount(company_id = "", location_id = "", unit_id = "", department_id = "", start_date = "",
            end_date = "") {
            var url = "{{ admin_url('ptw/dashboard/HeightStatusCount') }}";
            $('#height_permit_status').html("");
            if (heightstatuschart) {
                heightstatuschart.destroy();
                heightstatuschart = null;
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
                    var data = response.status_data;
                    if (!Array.isArray(data) || data.length === 0 || data.every(item => item.count === 0)) {
                        $('#height_permit_status').html(
                            "<div class='d-flex justify-content-center align-items-center h-100 text-danger fw-bold'>{{ __('ptw.no_data_found') }}</div>"
                        );
                        return;
                    }
                    let labels = data.map(item => {
                        switch (item.status) {
                            case 'Drafted':
                                return "{{ __('ptw.drafted') }}";
                            case 'Reviewer Pending':
                                return "{{ __('ptw.reviewer_pending') }}";
                            case 'Permit Reopen/Stopped':
                                return "{{ __('ptw.permit_reopen_stopped') }}";
                            case 'Permit Closed':
                                return "{{ __('ptw.permit_closed') }}";
                            case 'Approver - Approval Pending':
                                return "{{ __('ptw.approver_approval_pending') }}";
                            case 'Permit Rejected By Reviewer':
                                return "{{ __('ptw.permit_rejected_by_reviewer') }}";
                            case 'Permit Approved By Approver':
                                return "{{ __('ptw.permit_approved_by_approver') }}";
                            case 'Permit Rejected By Approver':
                                return "{{ __('ptw.permit_rejected_by_approver') }}";
                            case 'Reopen - Reviewer Not Reviewed':
                                return "{{ __('ptw.reopen_reviewer_not_reviewed') }}";
                            case 'Reopen - Approver Not Approved':
                                return "{{ __('ptw.reopen_approver_not_approved') }}";
                            default:
                                return item.status;
                        }
                    });
                    let values = data.map(item => Number(item.count));
                    let container = document.querySelector("#height_permit_status");
                    if (!container) {
                        console.error("Chart container not found");
                        return;
                    }
                    heightstatuschart = new ApexCharts(container, {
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
                                        filename: "{{ __('ptw.height_permit_status_csv_file') }}",
                                        headerCategory: "{{ __('common.status') }}",
                                        headerValue: "{{ __('common.count') }}"
                                    },
                                    svg: {
                                        filename: "{{ __('ptw.height_permit_status_svg_file') }}"
                                    },
                                    png: {
                                        filename: "{{ __('ptw.height_permit_status_png_file') }}"
                                    }
                                }
                            },
                            events: {
                                dataPointSelection: function(event, chartContext, config) {
                                    let selectedStatus =
                                        chartContext.w.globals.labels[config.dataPointIndex];
                                    let statusMap = {
                                        "{{ __('ptw.drafted') }}": 0,
                                        "{{ __('ptw.reviewer_pending') }}": 1,
                                        "{{ __('ptw.permit_reopen_stopped') }}": 2,
                                        "{{ __('ptw.permit_closed') }}": 3,
                                        "{{ __('ptw.approver_approval_pending') }}": 4,
                                        "{{ __('ptw.permit_rejected_by_reviewer') }}": 5,
                                        "{{ __('ptw.permit_approved_by_approver') }}": 6,
                                        "{{ __('ptw.permit_rejected_by_approver') }}": 7,
                                        "{{ __('ptw.reopen_reviewer_not_reviewed') }}": 8,
                                        "{{ __('ptw.reopen_approver_not_approved') }}": 9
                                    };
                                    let status = statusMap[selectedStatus];
                                    if (status === undefined) return;
                                    let params = new URLSearchParams({
                                        app_status: status,
                                        company: company_id,
                                        location: location_id,
                                        unit: unit_id,
                                        department: department_id,
                                        start_date: start_date,
                                        end_date: end_date,
                                    });
                                    window.location.href =
                                        "{{ admin_url('ptw/height_work_permit_list') }}?" +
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
                    heightstatuschart.render();
                },
                error: function(xhr) {
                    console.error("Error fetching status chart:", xhr.responseText);
                    $('#height_permit_status').html(
                        "<div class='d-flex justify-content-center align-items-center h-100 text-danger'>{{ __('ptw.failed_to_load_data') }}</div>"
                    );
                }
            });
        }
        var liftingMonthchart = null;

        function DisplayLiftingPermitMonthCount(company_id = "", location_id = "", unit_id = "", department_id = "",
            start_date = "", end_date = "") {
            var url = "{{ admin_url('ptw/dashboard/LiftingPermitMonth') }}";
            $('#lifting_permit_month').html('');
            if (liftingMonthchart) {
                liftingMonthchart.destroy();
                liftingMonthchart = null;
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
                        $('#lifting_permit_month').html(`
                            <div class="d-flex justify-content-center align-items-center h-100 text-danger fw-bold">
                                {{ __('ptw.no_data_found') }}
                            </div>
                        `);
                        return;
                    }
                    let chartData = prepareMonthChartData(formattedData);
                    liftingMonthchart = new ApexCharts(
                        document.querySelector("#lifting_permit_month"), {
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
                                            filename: "{{ __('ptw.lifting_permit_month_csv_file') }}",
                                            headerCategory: "{{ __('common.month') }}",
                                            headerValue: "{{ __('ptw.lifting_permit_count') }}"
                                        },
                                        svg: {
                                            filename: "{{ __('ptw.lifting_permit_month_svg_file') }}"
                                        },
                                        png: {
                                            filename: "{{ __('ptw.lifting_permit_month_png_file') }}"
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
                                            "{{ admin_url('ptw/lifting_work_permit_list') }}?" +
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
                                    formatter: val => `${val} {{ __('ptw.lifting_permit') }}`
                                }
                            }
                        }
                    );
                    liftingMonthchart.render();
                },
                error: function(xhr) {
                    console.error("AJAX error:", xhr.responseText);
                    $('#lifting_permit_month').html(
                        "<div class='text-danger fw-bold text-center'>{{ __('ptw.failed_to_load_data') }}</div>"
                    );
                }
            });
        }
        var liftingstatuschart = null;

        function LiftingStatusCount(company_id = "", location_id = "", unit_id = "", department_id = "", start_date = "",
            end_date = "") {
            var url = "{{ admin_url('ptw/dashboard/LiftingStatusCount') }}";
            $('#lifting_permit_status').html("");
            if (liftingstatuschart) {
                liftingstatuschart.destroy();
                liftingstatuschart = null;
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
                    var data = response.status_data;
                    if (!Array.isArray(data) || data.length === 0 || data.every(item => item.count === 0)) {
                        $('#lifting_permit_status').html(
                            "<div class='d-flex justify-content-center align-items-center h-100 text-danger fw-bold'>{{ __('ptw.no_data_found') }}</div>"
                        );
                        return;
                    }
                    let labels = data.map(item => {
                        switch (item.status) {
                            case 'Drafted':
                                return "{{ __('ptw.drafted') }}";
                            case 'Reviewer Pending':
                                return "{{ __('ptw.reviewer_pending') }}";
                            case 'Permit Reopen/Stopped':
                                return "{{ __('ptw.permit_reopen_stopped') }}";
                            case 'Permit Closed':
                                return "{{ __('ptw.permit_closed') }}";
                            case 'Approver - Approval Pending':
                                return "{{ __('ptw.approver_approval_pending') }}";
                            case 'Permit Rejected By Reviewer':
                                return "{{ __('ptw.permit_rejected_by_reviewer') }}";
                            case 'Permit Approved By Approver':
                                return "{{ __('ptw.permit_approved_by_approver') }}";
                            case 'Permit Rejected By Approver':
                                return "{{ __('ptw.permit_rejected_by_approver') }}";
                            case 'Reopen - Reviewer Not Reviewed':
                                return "{{ __('ptw.reopen_reviewer_not_reviewed') }}";
                            case 'Reopen - Approver Not Approved':
                                return "{{ __('ptw.reopen_approver_not_approved') }}";
                            default:
                                return item.status;
                        }
                    });
                    let values = data.map(item => Number(item.count));
                    let container = document.querySelector("#lifting_permit_status");
                    if (!container) {
                        console.error("Chart container not found");
                        return;
                    }
                    liftingstatuschart = new ApexCharts(container, {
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
                                        filename: "{{ __('ptw.lifting_permit_status_csv_file') }}",
                                        headerCategory: "{{ __('common.status') }}",
                                        headerValue: "{{ __('common.count') }}"
                                    },
                                    svg: {
                                        filename: "{{ __('ptw.lifting_permit_status_svg_file') }}"
                                    },
                                    png: {
                                        filename: "{{ __('ptw.lifting_permit_status_png_file') }}"
                                    }
                                }
                            },
                            events: {
                                dataPointSelection: function(event, chartContext, config) {
                                    let selectedStatus =
                                        chartContext.w.globals.labels[config.dataPointIndex];
                                    let statusMap = {
                                        "{{ __('ptw.drafted') }}": 0,
                                        "{{ __('ptw.reviewer_pending') }}": 1,
                                        "{{ __('ptw.permit_reopen_stopped') }}": 2,
                                        "{{ __('ptw.permit_closed') }}": 3,
                                        "{{ __('ptw.approver_approval_pending') }}": 4,
                                        "{{ __('ptw.permit_rejected_by_reviewer') }}": 5,
                                        "{{ __('ptw.permit_approved_by_approver') }}": 6,
                                        "{{ __('ptw.permit_rejected_by_approver') }}": 7,
                                        "{{ __('ptw.reopen_reviewer_not_reviewed') }}": 8,
                                        "{{ __('ptw.reopen_approver_not_approved') }}": 9
                                    };
                                    let status = statusMap[selectedStatus];
                                    if (status === undefined) return;
                                    let params = new URLSearchParams({
                                        app_status: status,
                                        company: company_id,
                                        location: location_id,
                                        unit: unit_id,
                                        department: department_id,
                                        start_date: start_date,
                                        end_date: end_date,
                                    });
                                    window.location.href =
                                        "{{ admin_url('ptw/lifting_work_permit_list') }}?" +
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
                    liftingstatuschart.render();
                },
                error: function(xhr) {
                    console.error("Error fetching status chart:", xhr.responseText);
                    $('#lifting_permit_status').html(
                        "<div class='d-flex justify-content-center align-items-center h-100 text-danger'>{{ __('ptw.failed_to_load_data') }}</div>"
                    );
                }
            });
        }
        var nightMonthchart = null;

        function DisplayNightPermitMonthCount(company_id = "", location_id = "", unit_id = "", department_id = "",
            start_date = "", end_date = "") {
            var url = "{{ admin_url('ptw/dashboard/NightPermitMonth') }}";
            $('#night_permit_month').html('');
            if (nightMonthchart) {
                nightMonthchart.destroy();
                nightMonthchart = null;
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
                        $('#night_permit_month').html(`
                            <div class="d-flex justify-content-center align-items-center h-100 text-danger fw-bold">
                                {{ __('ptw.no_data_found') }}
                            </div>
                        `);
                        return;
                    }
                    let chartData = prepareMonthChartData(formattedData);
                    nightMonthchart = new ApexCharts(
                        document.querySelector("#night_permit_month"), {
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
                                            filename: "{{ __('ptw.night_permit_month_csv_file') }}",
                                            headerCategory: "{{ __('common.month') }}",
                                            headerValue: "{{ __('ptw.night_permit_count') }}"
                                        },
                                        svg: {
                                            filename: "{{ __('ptw.night_permit_month_svg_file') }}"
                                        },
                                        png: {
                                            filename: "{{ __('ptw.night_permit_month_png_file') }}"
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
                                            "{{ admin_url('ptw/night_work_permit_list') }}?" +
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
                                    formatter: val => `${val} {{ __('ptw.night_permit') }}`
                                }
                            }
                        }
                    );
                    nightMonthchart.render();
                },
                error: function(xhr) {
                    console.error("AJAX error:", xhr.responseText);
                    $('#night_permit_month').html(
                        "<div class='text-danger fw-bold text-center'>{{ __('ptw.failed_to_load_data') }}</div>"
                    );
                }
            });
        }
        var nightstatuschart = null;

        function NightStatusCount(company_id = "", location_id = "", unit_id = "", department_id = "", start_date = "",
            end_date = "") {
            var url = "{{ admin_url('ptw/dashboard/NightStatusCount') }}";
            $('#night_permit_status').html("");
            if (nightstatuschart) {
                nightstatuschart.destroy();
                nightstatuschart = null;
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
                    var data = response.status_data;
                    if (!Array.isArray(data) || data.length === 0 || data.every(item => item.count === 0)) {
                        $('#night_permit_status').html(
                            "<div class='d-flex justify-content-center align-items-center h-100 text-danger fw-bold'>{{ __('ptw.no_data_found') }}</div>"
                        );
                        return;
                    }
                    let labels = data.map(item => {
                        switch (item.status) {
                            case 'Drafted':
                                return "{{ __('ptw.drafted') }}";
                            case 'Reviewer Pending':
                                return "{{ __('ptw.reviewer_pending') }}";
                            case 'Permit Reopen/Stopped':
                                return "{{ __('ptw.permit_reopen_stopped') }}";
                            case 'Permit Closed':
                                return "{{ __('ptw.permit_closed') }}";
                            case 'Approver - Approval Pending':
                                return "{{ __('ptw.approver_approval_pending') }}";
                            case 'Permit Rejected By Reviewer':
                                return "{{ __('ptw.permit_rejected_by_reviewer') }}";
                            case 'Permit Approved By Approver':
                                return "{{ __('ptw.permit_approved_by_approver') }}";
                            case 'Permit Rejected By Approver':
                                return "{{ __('ptw.permit_rejected_by_approver') }}";
                            case 'Reopen - Reviewer Not Reviewed':
                                return "{{ __('ptw.reopen_reviewer_not_reviewed') }}";
                            case 'Reopen - Approver Not Approved':
                                return "{{ __('ptw.reopen_approver_not_approved') }}";
                            default:
                                return item.status;
                        }
                    });
                    let values = data.map(item => Number(item.count));
                    let container = document.querySelector("#night_permit_status");
                    if (!container) {
                        console.error("Chart container not found");
                        return;
                    }
                    nightstatuschart = new ApexCharts(container, {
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
                                        filename: "{{ __('ptw.night_permit_status_csv_file') }}",
                                        headerCategory: "{{ __('common.status') }}",
                                        headerValue: "{{ __('common.count') }}"
                                    },
                                    svg: {
                                        filename: "{{ __('ptw.night_permit_status_svg_file') }}"
                                    },
                                    png: {
                                        filename: "{{ __('ptw.night_permit_status_png_file') }}"
                                    }
                                }
                            },
                            events: {
                                dataPointSelection: function(event, chartContext, config) {
                                    let selectedStatus =
                                        chartContext.w.globals.labels[config.dataPointIndex];
                                    let statusMap = {
                                        "{{ __('ptw.drafted') }}": 0,
                                        "{{ __('ptw.reviewer_pending') }}": 1,
                                        "{{ __('ptw.permit_reopen_stopped') }}": 2,
                                        "{{ __('ptw.permit_closed') }}": 3,
                                        "{{ __('ptw.approver_approval_pending') }}": 4,
                                        "{{ __('ptw.permit_rejected_by_reviewer') }}": 5,
                                        "{{ __('ptw.permit_approved_by_approver') }}": 6,
                                        "{{ __('ptw.permit_rejected_by_approver') }}": 7,
                                        "{{ __('ptw.reopen_reviewer_not_reviewed') }}": 8,
                                        "{{ __('ptw.reopen_approver_not_approved') }}": 9
                                    };
                                    let status = statusMap[selectedStatus];
                                    if (status === undefined) return;
                                    let params = new URLSearchParams({
                                        app_status: status,
                                        company: company_id,
                                        location: location_id,
                                        unit: unit_id,
                                        department: department_id,
                                        start_date: start_date,
                                        end_date: end_date,
                                    });
                                    window.location.href =
                                        "{{ admin_url('ptw/night_work_permit_list') }}?" +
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
                    nightstatuschart.render();
                },
                error: function(xhr) {
                    console.error("Error fetching status chart:", xhr.responseText);
                    $('#night_permit_status').html(
                        "<div class='d-flex justify-content-center align-items-center h-100 text-danger'>{{ __('ptw.failed_to_load_data') }}</div>"
                    );
                }
            });
        }
        var excavationMonthchart = null;

        function DisplayExcavationPermitMonthCount(company_id = "", location_id = "", unit_id = "", department_id = "",
            start_date = "", end_date = "") {
            var url = "{{ admin_url('ptw/dashboard/ExcavationPermitMonth') }}";
            $('#excavation_permit_month').html('');
            if (excavationMonthchart) {
                excavationMonthchart.destroy();
                excavationMonthchart = null;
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
                        $('#excavation_permit_month').html(`
                            <div class="d-flex justify-content-center align-items-center h-100 text-danger fw-bold">
                                {{ __('ptw.no_data_found') }}
                            </div>
                        `);
                        return;
                    }
                    let chartData = prepareMonthChartData(formattedData);
                    excavationMonthchart = new ApexCharts(
                        document.querySelector("#excavation_permit_month"), {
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
                                            filename: "{{ __('ptw.excavation_permit_month_csv_file') }}",
                                            headerCategory: "{{ __('common.month') }}",
                                            headerValue: "{{ __('ptw.excavation_permit_count') }}"
                                        },
                                        svg: {
                                            filename: "{{ __('ptw.excavation_permit_month_svg_file') }}"
                                        },
                                        png: {
                                            filename: "{{ __('ptw.excavation_permit_month_png_file') }}"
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
                                            "{{ admin_url('ptw/excavation_work_permit_list') }}?" +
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
                            colors: ['#3498db'],
                            dataLabels: {
                                enabled: false
                            },
                            tooltip: {
                                y: {
                                    formatter: val => `${val} {{ __('ptw.excavation_permit') }}`
                                }
                            }
                        }
                    );
                    excavationMonthchart.render();
                },
                error: function(xhr) {
                    console.error("AJAX error:", xhr.responseText);
                    $('#excavation_permit_month').html(
                        "<div class='text-danger fw-bold text-center'>{{ __('ptw.failed_to_load_data') }}</div>"
                    );
                }
            });
        }
        var Excavationstatuschart = null;

        function ExcavationStatusCount(company_id = "", location_id = "", unit_id = "", department_id = "", start_date = "",
            end_date = "") {
            var url = "{{ admin_url('ptw/dashboard/ExcavationStatusCount') }}";
            $('#excavation_permit_status').html("");
            if (Excavationstatuschart) {
                Excavationstatuschart.destroy();
                Excavationstatuschart = null;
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
                    var data = response.status_data;
                    if (!Array.isArray(data) || data.length === 0 || data.every(item => item.count === 0)) {
                        $('#excavation_permit_status').html(
                            "<div class='d-flex justify-content-center align-items-center h-100 text-danger fw-bold'>{{ __('ptw.no_data_found') }}</div>"
                        );
                        return;
                    }
                    let labels = data.map(item => {
                        switch (item.status) {
                            case 'Drafted':
                                return "{{ __('ptw.drafted') }}";
                            case 'Reviewer Pending':
                                return "{{ __('ptw.reviewer_pending') }}";
                            case 'Permit Reopen/Stopped':
                                return "{{ __('ptw.permit_reopen_stopped') }}";
                            case 'Permit Closed':
                                return "{{ __('ptw.permit_closed') }}";
                            case 'Approver - Approval Pending':
                                return "{{ __('ptw.approver_approval_pending') }}";
                            case 'Permit Rejected By Reviewer':
                                return "{{ __('ptw.permit_rejected_by_reviewer') }}";
                            case 'Permit Approved By Approver':
                                return "{{ __('ptw.permit_approved_by_approver') }}";
                            case 'Permit Rejected By Approver':
                                return "{{ __('ptw.permit_rejected_by_approver') }}";
                            case 'Reopen - Reviewer Not Reviewed':
                                return "{{ __('ptw.reopen_reviewer_not_reviewed') }}";
                            case 'Reopen - Approver Not Approved':
                                return "{{ __('ptw.reopen_approver_not_approved') }}";
                            default:
                                return item.status;
                        }
                    });
                    let values = data.map(item => Number(item.count));
                    let total = values.reduce((a, b) => a + b, 0);
                    if (total === 0) {
                        $('#excavation_permit_status').html(
                            "<div class='d-flex justify-content-center align-items-center h-100 text-danger fw-bold'>{{ __('ptw.no_data_found') }}</div>"
                        );
                        return;
                    }
                    let container = document.querySelector("#excavation_permit_status");
                    if (!container) {
                        console.error("Chart container not found");
                        return;
                    }
                    Excavationstatuschart = new ApexCharts(container, {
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
                                        filename: "{{ __('ptw.excavation_permit_status_csv_file') }}",
                                        headerCategory: "{{ __('common.status') }}",
                                        headerValue: "{{ __('common.count') }}"
                                    },
                                    svg: {
                                        filename: "{{ __('ptw.excavation_permit_status_svg_file') }}"
                                    },
                                    png: {
                                        filename: "{{ __('ptw.excavation_permit_status_png_file') }}"
                                    }
                                }
                            },
                            events: {
                                dataPointSelection: function(event, chartContext, config) {
                                    let selectedStatus =
                                        chartContext.w.globals.labels[config.dataPointIndex];
                                    let statusMap = {
                                        "{{ __('ptw.drafted') }}": 0,
                                        "{{ __('ptw.reviewer_pending') }}": 1,
                                        "{{ __('ptw.permit_reopen_stopped') }}": 2,
                                        "{{ __('ptw.permit_closed') }}": 3,
                                        "{{ __('ptw.approver_approval_pending') }}": 4,
                                        "{{ __('ptw.permit_rejected_by_reviewer') }}": 5,
                                        "{{ __('ptw.permit_approved_by_approver') }}": 6,
                                        "{{ __('ptw.permit_rejected_by_approver') }}": 7,
                                        "{{ __('ptw.reopen_reviewer_not_reviewed') }}": 8,
                                        "{{ __('ptw.reopen_approver_not_approved') }}": 9
                                    };
                                    let status = statusMap[selectedStatus];
                                    if (status === undefined) return;
                                    let params = new URLSearchParams({
                                        app_status: status,
                                        company: company_id,
                                        location: location_id,
                                        unit: unit_id,
                                        department: department_id,
                                        start_date: start_date,
                                        end_date: end_date,
                                    });
                                    window.location.href =
                                        "{{ admin_url('ptw/excavation_work_permit_list') }}?" +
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
                    Excavationstatuschart.render();
                },
                error: function(xhr) {
                    console.error("Error fetching status chart:", xhr.responseText);
                    $('#excavation_permit_status').html(
                        "<div class='d-flex justify-content-center align-items-center h-100 text-danger'>{{ __('ptw.failed_to_load_data') }}</div>"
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
                            '<option value="">{{ __('ptw.select_location') }}</option>');
                        $.each(data, function(key, value) {
                            $('#location_id').append('<option value="' + value.id + '">' + value
                                .name + '</option>');
                        });
                        $('#location_id').trigger('change.');
                    },
                    error: function(xhr) {
                        alert(__('ptw.swal_error_fetch_location'));
                    }
                });
            } else {
                $('#location_id').empty().append('<option value="">{{ __('ptw.select_location') }}</option>');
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
                            '<option value="">{{ __('ptw.select_unit') }}</option>');
                        $.each(data, function(key, value) {
                            $('#unit_id').append('<option value="' + value.id + '">' + value
                                .name + '</option>');
                        });
                        $('#unit_id').trigger('change.');
                    },
                    error: function(xhr) {
                        alert(__('ptw.swal_error_fetch_unit'));
                    }
                });
            } else {
                $('#unit_id').empty().append('<option value="">{{ __('ptw.select_unit') }}</option>');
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
                            '<option value="">{{ __('ptw.select_department') }}</option>');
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
                        alert(__('ptw.swal_error_fetch_dept'));
                    },
                });
            } else {
                $('#department_id').empty().append('<option value="">{{ __('ptw.select_department') }}</option>');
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
            GeneralDisplayDashboardCount(company_id, location_id, unit_id, department_id, start_date, end_date);
            HotDisplayDashboardCount(company_id, location_id, unit_id, department_id, start_date, end_date);
            HeightDisplayDashboardCount(company_id, location_id, unit_id, department_id, start_date, end_date);
            LiftingDisplayDashboardCount(company_id, location_id, unit_id, department_id, start_date, end_date);
            NightDisplayDashboardCount(company_id, location_id, unit_id, department_id, start_date, end_date);
            ExcavationDisplayDashboardCount(company_id, location_id, unit_id, department_id, start_date, end_date);
            DisplayGeneralPermitMonthCount(company_id, location_id, unit_id, department_id, start_date, end_date);
            GeneralStatusCount(company_id, location_id, unit_id, department_id, start_date, end_date);
            DisplayHotPermitMonthCount(company_id, location_id, unit_id, department_id, start_date, end_date);
            HotStatusCount(company_id, location_id, unit_id, department_id, start_date, end_date);
            DisplayHeightPermitMonthCount(company_id, location_id, unit_id, department_id, start_date, end_date);
            HeightStatusCount(company_id, location_id, unit_id, department_id, start_date, end_date);
            DisplayLiftingPermitMonthCount(company_id, location_id, unit_id, department_id, start_date, end_date);
            LiftingStatusCount(company_id, location_id, unit_id, department_id, start_date, end_date);
            DisplayNightPermitMonthCount(company_id, location_id, unit_id, department_id, start_date, end_date);
            DisplayExcavationPermitMonthCount(company_id, location_id, unit_id, department_id, start_date, end_date);
            ExcavationStatusCount(company_id, location_id, unit_id, department_id, start_date, end_date);
            NightStatusCount(company_id, location_id, unit_id, department_id, start_date, end_date);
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
        $('.general_total').on('click', function() {
            cardRedirectUrl("{{ admin_url('ptw/general_work_permit_list') }}");
        });
        $('.hot_total').on('click', function() {
            cardRedirectUrl("{{ admin_url('ptw/hot_work_permit_list') }}");
        });
        $('.height_total').on('click', function() {
            cardRedirectUrl("{{ admin_url('ptw/height_work_permit_list') }}");
        });
        $('.lifting_total').on('click', function() {
            cardRedirectUrl("{{ admin_url('ptw/lifting_work_permit_list') }}");
        });
        $('.night_total').on('click', function() {
            cardRedirectUrl("{{ admin_url('ptw/night_work_permit_list') }}");
        });
        $('.excavation_total').on('click', function() {
            cardRedirectUrl("{{ admin_url('ptw/excavation_work_permit_list') }}");
        });
    </script>
@endpush
