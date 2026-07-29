@extends('admin.layouts.layout')
@section('title', __('dashboard.admin_dashboard_title'))
@section('pageurl', admin_url('dashboard'))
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
                        <li class="breadcrumb-item " aria-current="page">{{ __('dashboard.admin_breadcrumb') }}</li>
                        <li class="breadcrumb-item active" aria-current="page">{{ __('dashboard.admin_dashboard_heading') }}</li>
                    </ol>
                </nav>
            </div>
        </div>
        <div class="card mainCard border-top border-0 border-4 border-primary">
            <div class="card-header">
                <div class="card-header d-flex justify-content-between align-items-center p-0 border-0">
                    <h5 class="card-title mb-0">{{ __('dashboard.admin_dashboard_heading') }}</h5>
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
                            <div class="col col-md-4 companycard" style="cursor: pointer;">
                                <div class="card card-dashbaord " style="border-radius: 10px;">
                                    <div class="card-body">
                                        <div class="d-flex align-items-center">
                                            <div class="flex-grow-1">
                                                <div class="media-body m-0" style="flex: 1; text-align: left;">
                                                    <p class="dashboard_metric_name mb-0" style="font-weight: bold;">
                                                        {{ isset($masterLink[0]['name']) ? $masterLink[0]['name'] : '' }}
                                                    </p>
                                                    <h4 class="font-weight: bold my-0 mb-0 text-black countclass"
                                                        id="company_total">
                                                        {{ isset($masterLink[0]['count']) ? $masterLink[0]['count'] : 0 }}
                                                    </h4>
                                                </div>

                                            </div>
                                            <div class="maindash-widgets-icons text-white"
                                                style="background-color:#FFEDBF;"><i
                                                    class="dashboardmetriciconfas fas fa-check-square mr-1"></i>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col col-md-4 locationcard" style="cursor: pointer;">
                                <div class="card card-dashbaord " style="border-radius: 10px;">
                                    <div class="card-body">
                                        <div class="d-flex align-items-center">
                                            <div class="flex-grow-1">
                                                <div class="media-body m-0" style="flex: 1; text-align: left;">
                                                    <p class="dashboard_metric_name mb-0" style="font-weight: bold;">
                                                        {{ isset($masterLink[1]['name']) ? $masterLink[1]['name'] : '' }}
                                                    </p>
                                                    <h4 class="font-weight: bold my-0 mb-0 text-black countclass"
                                                        id="location_total">
                                                        {{ isset($masterLink[1]['count']) ? $masterLink[1]['count'] : 0 }}
                                                    </h4>
                                                </div>
                                            </div>
                                            <div class="maindash-widgets-icons text-white"
                                                style="background-color:#FFEDBF;"><i
                                                    class="dashboardmetriciconfas fas fa-rss mr-1"></i>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col col-md-4 unitcard" style="cursor: pointer;">
                                <div class="card card-dashbaord " style="border-radius: 10px;">
                                    <div class="card-body">
                                        <div class="d-flex align-items-center">
                                            <div class="flex-grow-1">
                                                <div class="media-body m-0" style="flex: 1; text-align: left;">
                                                    <p class="dashboard_metric_name mb-0" style="font-weight: bold;">
                                                        {{ isset($masterLink[2]['name']) ? $masterLink[2]['name'] : '' }}
                                                    </p>
                                                    <h4 class="font-weight: bold my-0 mb-0 text-black countclass"
                                                        id="unit_total">
                                                        {{ isset($masterLink[2]['count']) ? $masterLink[2]['count'] : 0 }}
                                                    </h4>
                                                </div>
                                            </div>
                                            <div class="maindash-widgets-icons text-white"
                                                style="background-color:#FFEDBF;"><i
                                                    class="dashboardmetriciconfas fa fa fa-sitemap mr-1"></i>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col col-md-4 departmentcard" style="cursor: pointer;">
                                <div class="card card-dashbaord " style="border-radius: 10px;">
                                    <div class="card-body">
                                        <div class="d-flex align-items-center">
                                            <div class="flex-grow-1">
                                                <div class="media-body m-0" style="flex: 1; text-align: left;">
                                                    <p class="dashboard_metric_name mb-0" style="font-weight: bold;">
                                                        {{ isset($masterLink[3]['name']) ? $masterLink[3]['name'] : '' }}
                                                    </p>
                                                    <h4 class="font-weight: bold my-0 mb-0 text-black countclass"
                                                        id="department_total">
                                                        {{ isset($masterLink[3]['count']) ? $masterLink[3]['count'] : 0 }}
                                                    </h4>
                                                </div>
                                            </div>
                                            <div class="maindash-widgets-icons text-white"
                                                style="background-color:#FFEDBF;"><i
                                                    class="dashboardmetriciconfas fa fa fa-balance-scale mr-1"></i>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="col col-md-4 employeecard" style="cursor: pointer;">
                                <div class="card card-dashbaord " style="border-radius: 10px;">
                                    <div class="card-body">
                                        <div class="d-flex align-items-center">
                                            <div class="flex-grow-1">
                                                <div class="media-body m-0" style="flex: 1; text-align: left;">
                                                    <p class="dashboard_metric_name mb-0" style="font-weight: bold;">
                                                        {{ isset($masterLink[4]['name']) ? $masterLink[4]['name'] : '' }}
                                                    </p>
                                                    <h4 class="font-weight: bold my-0 mb-0 text-black countclass"
                                                        id="employee_total">
                                                        {{ isset($masterLink[4]['count']) ? $masterLink[4]['count'] : 0 }}
                                                    </h4>
                                                </div>
                                            </div>
                                            <div class="maindash-widgets-icons text-white"
                                                style="background-color:#FFEDBF;"><i
                                                    class="dashboardmetriciconfas fa fa-user mr-1"></i>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col col-md-4 contractorcard" style="cursor: pointer;">
                                <div class="card card-dashbaord " style="border-radius: 10px;">
                                    <div class="card-body">
                                        <div class="d-flex align-items-center">
                                            <div class="flex-grow-1">
                                                <div class="media-body m-0" style="flex: 1; text-align: left;">
                                                    <p class="dashboard_metric_name mb-0" style="font-weight: bold;">
                                                        {{ isset($masterLink[5]['name']) ? $masterLink[5]['name'] : '' }}
                                                    </p>
                                                    <h4 class="font-weight: bold my-0 mb-0 text-black countclass"
                                                        id="contractor_total">
                                                        {{ isset($masterLink[5]['count']) ? $masterLink[5]['count'] : 0 }}
                                                    </h4>
                                                </div>

                                            </div>
                                            <div class="maindash-widgets-icons text-white"
                                                style="background-color:#FFEDBF;"><i
                                                    class="dashboardmetriciconfas fas fa-hard-hat mr-1"></i>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col col-md-4 project_total" style="cursor: pointer;">
                                <div class="card card-dashbaord " style="border-radius: 10px;">
                                    <div class="card-body">
                                        <div class="d-flex align-items-center">
                                            <div class="flex-grow-1">
                                                <div class="media-body m-0" style="flex: 1; text-align: left;">
                                                    <p class="dashboard_metric_name mb-0" style="font-weight: bold;">{{ __('dashboard.project_card_label') }}
                                                    </p>
                                                    <h4 class="font-weight: bold countclass my-0 mb-0 text-black" id="project_total">
                                                    </h4>
                                                </div>
                                                <p class="text-success mt-1 mb-0 font-13" id="project_pending_count">{{ __('common.cls_perc') }} <span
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

                            <div class="col col-md-4 hiracard" style="cursor: pointer;">
                                <div class="card card-dashbaord " style="border-radius: 10px;">
                                    <div class="card-body">
                                        <div class="d-flex align-items-center">
                                            <div class="flex-grow-1">
                                                <div class="media-body m-0" style="flex: 1; text-align: left;">
                                                    <p class="dashboard_metric_name mb-0" style="font-weight: bold;">{{ __('dashboard.hira_card_label') }}
                                                    </p>
                                                    <h4 class="font-weight: bold my-0 mb-0 text-black countclass"
                                                        id="report_total">
                                                    </h4>
                                                </div>
                                                <p class="text-success mt-1 mb-0 font-13">Closure
                                                    Percentage <span class="text-success font-14"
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

                            <div class="col col-md-4 observation_total" style="cursor: pointer;">
                                <div class="card card-dashbaord " style="border-radius: 10px;">
                                    <div class="card-body">
                                        <div class="d-flex align-items-center">
                                            <div class="flex-grow-1">
                                                <div class="media-body m-0" style="flex: 1; text-align: left;">
                                                    <p class="dashboard_metric_name mb-0" style="font-weight: bold;">
                                                        {{ isset($masterLink[6]['name']) ? $masterLink[6]['name'] : '' }}
                                                    </p>
                                                    <h4 class="font-weight: bold countclass my-0 mb-0 text-black" id="observation_total">
                                                        {{ isset($masterLink[6]['count']) ? $masterLink[6]['count'] : 0 }}
                                                    </h4>
                                                </div>
                                                <p class="text-success mt-1 mb-0 font-13">{{ __('common.cls_perc') }} <span
                                                        class="text-success font-14" id="observation_closer">0.00</span>%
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

                            <div class="col col-md-4 incident_status" style="cursor: pointer;">
                                <div class="card card-dashbaord " style="border-radius: 10px;">
                                    <div class="card-body">
                                        <div class="d-flex align-items-center">
                                            <div class="flex-grow-1">
                                                <div class="media-body m-0" style="flex: 1; text-align: left;">
                                                    <p class="dashboard_metric_name mb-0" style="font-weight: bold;">
                                                        {{ __('dashboard.incident_card_label') }}
                                                    </p>
                                                    <h4 class="font-weight: bold countclass my-0 mb-0 text-black"
                                                        id="incident_total">
                                                    </h4>
                                                </div>
                                                <p class="text-success mt-1 mb-0 font-13">{{ __('common.cls_perc') }} <span
                                                        class="text-success font-14"
                                                        id="incident_pending_count">0.00</span>%
                                                </p>
                                            </div>
                                            <div class="maindash-widgets-icons text-white"
                                                style="background-color:#FFEDBF;"><i
                                                    class="dashboardmetriciconfas fas fa-exclamation-triangle mr-1"></i>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                             <div class="col col-md-4 safetymeetingcard" style="cursor: pointer;">
                                <div class="card card-dashbaord " style="border-radius: 10px;">
                                    <div class="card-body">
                                        <div class="d-flex align-items-center">
                                            <div class="flex-grow-1">
                                                <div class="media-body m-0" style="flex: 1; text-align: left;">
                                                    <p class="dashboard_metric_name mb-0" style="font-weight: bold;">
                                                        {{ isset($masterLink[7]['name']) ? $masterLink[7]['name'] : '' }}
                                                    </p>
                                                    <h4 class="font-weight: bold countclass my-0 mb-0 text-black" id="meeting_total">
                                                        {{ isset($masterLink[7]['count']) ? $masterLink[7]['count'] : 0 }}
                                                    </h4>
                                                </div>
                                                <p class="text-success mt-1 mb-0 font-13">{{ __('common.cls_perc') }} <span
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
                            <div class="col col-md-4 induction_total" style="cursor: pointer;">
                                <div class="card card-dashbaord " style="border-radius: 10px;">
                                    <div class="card-body">
                                        <div class="d-flex align-items-center">
                                            <div class="flex-grow-1">
                                                <div class="media-body m-0" style="flex: 1; text-align: left;">
                                                    <p class="dashboard_metric_name mb-0" style="font-weight: bold;">
                                                        {{ __('dashboard.hse_induction_card_label') }}
                                                    </p>
                                                    <h4 class="font-weight: bold countclass my-0 mb-0 text-black" id="induction_total">
                                                    </h4>
                                                </div>
                                                <p class="text-success mt-1 mb-0 font-13">{{ __('common.cls_perc') }} <span
                                                        class="text-success font-14" id="induc_closure">0.00</span>%
                                                </p>
                                            </div>
                                            <div class="maindash-widgets-icons text-white"
                                                style="background-color:#FFEDBF;"><i
                                                    class="dashboardmetriciconfas fa fa-chalkboard-teacher mr-1"></i>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col col-md-4 vst_total" style="cursor: pointer;">
                                <div class="card card-dashbaord " style="border-radius: 10px;">
                                    <div class="card-body">
                                        <div class="d-flex align-items-center">
                                            <div class="flex-grow-1">
                                                <div class="media-body m-0" style="flex: 1; text-align: left;">
                                                    <p class="dashboard_metric_name mb-0" style="font-weight: bold;">
                                                        {{ __('dashboard.visitor_induction_card_label') }}
                                                    </p>
                                                    <h4 class="font-weight: bold countclass my-0 mb-0 text-black" id="vst_total">
                                                    </h4>
                                                </div>
                                                <p class="text-success mt-1 mb-0 font-13">{{ __('common.cls_perc') }} <span
                                                        class="text-success font-14" id="vst_closer">0.00</span>%
                                                </p>
                                            </div>
                                            <div class="maindash-widgets-icons text-white"
                                                style="background-color:#FFEDBF;"><i
                                                    class="dashboardmetriciconfas fa fa-user-check mr-1"></i>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col col-md-4 trng_total" style="cursor: pointer;">
                                <div class="card card-dashbaord " style="border-radius: 10px;">
                                    <div class="card-body">
                                        <div class="d-flex align-items-center">
                                            <div class="flex-grow-1">
                                                <div class="media-body m-0" style="flex: 1; text-align: left;">
                                                    <p class="dashboard_metric_name mb-0" style="font-weight: bold;">
                                                        {{ __('dashboard.hse_training_card_label') }}
                                                    </p>
                                                    <h4 class="font-weight: bold countclass my-0 mb-0 text-black" id="trng_total">
                                                    </h4>
                                                </div>
                                                <p class="text-success mt-1 mb-0 font-13">{{ __('common.cls_perc') }} <span
                                                        class="text-success font-14" id="trng_closer">0.00</span>%
                                                </p>
                                            </div>
                                            <div class="maindash-widgets-icons text-white"
                                                style="background-color:#FFEDBF;"><i
                                                    class="dashboardmetriciconfas fa fa-users mr-1"></i>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col col-md-4 tool_total" style="cursor: pointer;">
                                <div class="card card-dashbaord " style="border-radius: 10px;">
                                    <div class="card-body">
                                        <div class="d-flex align-items-center">
                                            <div class="flex-grow-1">
                                                <div class="media-body m-0" style="flex: 1; text-align: left;">
                                                    <p class="dashboard_metric_name mb-0" style="font-weight: bold;">
                                                        {{ __('dashboard.toolbox_talk_card_label') }}
                                                    </p>
                                                    <h4 class="font-weight: bold countclass my-0 mb-0 text-black" id="tool_total">
                                                    </h4>
                                                </div>
                                                <p class="text-success mt-1 mb-0 font-13">{{ __('common.cls_perc') }} <span
                                                        class="text-success font-14" id="tool_closer">0.00</span>%
                                                </p>
                                            </div>
                                            <div class="maindash-widgets-icons text-white"
                                                style="background-color:#FFEDBF;"><i
                                                    class="dashboardmetriciconfas fa fa-bullhorn mr-1"></i>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col col-md-4 auditplancard1" style="cursor: pointer;">
                                <div class="card card-dashbaord " style="border-radius: 10px;">
                                    <div class="card-body">
                                        <div class="d-flex align-items-center">
                                            <div class="flex-grow-1">
                                                <div class="media-body m-0" style="flex: 1; text-align: left;">
                                                    <p class="dashboard_metric_name mb-0" style="font-weight: bold;">
                                                        {{ isset($masterLink[8]['name']) ? $masterLink[8]['name'] : '' }}
                                                    </p>
                                                    <h4 class="font-weight: bold my-0 mb-0 text-black countclass"
                                                        id="auditplan_total">
                                                        {{ isset($masterLink[8]['count']) ? $masterLink[8]['count'] : 0 }}
                                                    </h4>
                                                </div>
                                                <p class="text-success mt-1 mb-0 font-13" id="auditplancard">Closure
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
                            <div class="col col-md-4 inspectioncard" style="cursor: pointer;">
                                <div class="card card-dashbaord " style="border-radius: 10px;">
                                    <div class="card-body">
                                        <div class="d-flex align-items-center">
                                            <div class="flex-grow-1">
                                                <div class="media-body m-0" style="flex: 1; text-align: left;">
                                                    <p class="dashboard_metric_name mb-0" style="font-weight: bold;">
                                                        {{ isset($masterLink[9]['name']) ? $masterLink[9]['name'] : '' }}
                                                    </p>
                                                    <h4 class="font-weight: bold countclass my-0 mb-0 text-black" id="inspection_total">
                                                        {{ isset($masterLink[9]['count']) ? $masterLink[9]['count'] : 0 }}
                                                    </h4>
                                                </div>
                                                <p class="text-success mt-1 mb-0 font-13">{{ __('common.cls_perc') }} <span
                                                        class="text-success font-14" id="inspection_closer">0.00</span>%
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
                            <div class="col col-md-4 generalptwcard" style="cursor: pointer;">
                                <div class="card card-dashbaord " style="border-radius: 10px;">
                                    <div class="card-body">
                                        <div class="d-flex align-items-center">
                                            <div class="flex-grow-1">
                                                <div class="media-body m-0" style="flex: 1; text-align: left;">
                                                    <p class="dashboard_metric_name mb-0" style="font-weight: bold;">
                                                        {{ isset($masterLink[10]['name']) ? $masterLink[10]['name'] : '' }}
                                                    </p>
                                                    <h4 class="font-weight: bold countclass my-0 mb-0 text-black" id="general_total">
                                                        {{ isset($masterLink[10]['count']) ? $masterLink[10]['count'] : 0 }}
                                                    </h4>
                                                </div>
                                                <p class="text-success mt-1 mb-0 font-13">{{ __('common.cls_perc') }} <span
                                                        class="text-success font-14" id="general_closer">0.00</span>%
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
                            <div class="col col-md-4 policycard" style="cursor: pointer;">
                                <div class="card card-dashbaord " style="border-radius: 10px;">
                                    <div class="card-body">
                                        <div class="d-flex align-items-center">
                                            <div class="flex-grow-1">
                                                <div class="media-body m-0" style="flex: 1; text-align: left;">
                                                    <p class="dashboard_metric_name mb-0" style="font-weight: bold;">
                                                        {{ isset($masterLink[11]['name']) ? $masterLink[11]['name'] : '' }}
                                                    </p>
                                                    <h4 class="font-weight: bold my-0 mb-0 text-black countclass"
                                                        id="policy_total">
                                                        {{ isset($masterLink[11]['count']) ? $masterLink[11]['count'] : 0 }}
                                                    </h4>
                                                </div>
                                                <p class="text-success mt-1 mb-0 font-13" id="machinecard">Closure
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
                            <div class="col col-md-4 stockcard" style="cursor: pointer;">
                                <div class="card card-dashbaord " style="border-radius: 10px;">
                                    <div class="card-body">
                                        <div class="d-flex align-items-center">
                                            <div class="flex-grow-1">
                                                <div class="media-body m-0" style="flex: 1; text-align: left;">
                                                    <p class="dashboard_metric_name mb-0" style="font-weight: bold;">
                                                        {{ isset($masterLink[12]['name']) ? $masterLink[12]['name'] : '' }}
                                                    </p>
                                                    <h4 class="font-weight: bold countclass my-0 mb-0 text-black" id="stock_total">
                                                        {{ isset($masterLink[12]['count']) ? $masterLink[12]['count'] : 0 }}
                                                    </h4>
                                                </div>
                                            </div>
                                            <div class="maindash-widgets-icons text-white"
                                                style="background-color:#FFEDBF;"><i
                                                    class="dashboardmetriciconfas fas fa-boxes mr-1"></i>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="col col-md-4 chemicalcard" style="cursor: pointer;">
                                <div class="card card-dashbaord " style="border-radius: 10px;">
                                    <div class="card-body">
                                        <div class="d-flex align-items-center">
                                            <div class="flex-grow-1">
                                                <div class="media-body m-0" style="flex: 1; text-align: left;">
                                                    <p class="dashboard_metric_name mb-0" style="font-weight: bold;">
                                                        {{ isset($masterLink[13]['name']) ? $masterLink[13]['name'] : '' }}
                                                    </p>
                                                    <h4 class="font-weight: bold countclass my-0 mb-0 text-black" id="chem_stock_total">
                                                        {{ isset($masterLink[13]['count']) ? $masterLink[13]['count'] : 0 }}
                                                    </h4>
                                                </div>
                                            </div>
                                            <div class="maindash-widgets-icons text-white"
                                                style="background-color:#FFEDBF;"><i
                                                    class="dashboardmetriciconfas fas fa-boxes mr-1"></i>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="col col-md-4 wastecard" style="cursor: pointer;">
                                <div class="card card-dashbaord " style="border-radius: 10px;">
                                    <div class="card-body">
                                        <div class="d-flex align-items-center">
                                            <div class="flex-grow-1">
                                                <div class="media-body m-0" style="flex: 1; text-align: left;">
                                                    <p class="dashboard_metric_name mb-0" style="font-weight: bold;">
                                                        {{ isset($masterLink[14]['name']) ? $masterLink[14]['name'] : '' }}
                                                    </p>
                                                    <h4 class="font-weight: bold my-0 mb-0 text-black countclass"
                                                        id="waste_total">
                                                        {{ isset($masterLink[14]['count']) ? $masterLink[14]['count'] : 0 }}
                                                    </h4>
                                                </div>
                                                <p class="text-success mt-1 mb-0 font-13" id="machinecard">Closure
                                                    Percentage <span class="text-success font-14"
                                                        id="waste_closure">0.00</span>%
                                                </p>
                                            </div>
                                            <div class="maindash-widgets-icons text-white"
                                                style="background-color:#FFEDBF;"><i
                                                    class="dashboardmetriciconfas fas fa-trash-alt mr-1"></i>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="col col-md-4 machinerycard" style="cursor: pointer;">
                                <div class="card card-dashbaord " style="border-radius: 10px;">
                                    <div class="card-body">
                                        <div class="d-flex align-items-center">
                                            <div class="flex-grow-1">
                                                <div class="media-body m-0" style="flex: 1; text-align: left;">
                                                    <p class="dashboard_metric_name mb-0" style="font-weight: bold;">
                                                        {{ isset($masterLink[15]['name']) ? $masterLink[15]['name'] : '' }}
                                                    </p>
                                                    <h4 class="font-weight: bold my-0 mb-0 text-black countclass"
                                                        id="machsche_total">
                                                        {{ isset($masterLink[15]['count']) ? $masterLink[15]['count'] : 0 }}
                                                    </h4>
                                                </div>
                                                <p class="text-success mt-1 mb-0 font-13" id="machinecard">Closure
                                                    Percentage <span class="text-success font-14"
                                                        id="machsche_closure">0.00</span>%
                                                </p>
                                            </div>
                                            <div class="maindash-widgets-icons text-white"
                                                style="background-color:#FFEDBF;"><i
                                                    class="dashboardmetriciconfas fas fa-industry mr-1"></i>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col col-md-4 legalcard" style="cursor: pointer;">
                                <div class="card card-dashbaord " style="border-radius: 10px;">
                                    <div class="card-body">
                                        <div class="d-flex align-items-center">
                                            <div class="flex-grow-1">
                                                <div class="media-body m-0" style="flex: 1; text-align: left;">
                                                    <p class="dashboard_metric_name mb-0" style="font-weight: bold;">
                                                        {{ isset($masterLink[16]['name']) ? $masterLink[16]['name'] : '' }}
                                                    </p>
                                                    <h4 class="font-weight: bold my-0 mb-0 text-black countclass"
                                                        id="legal_total">
                                                        {{ isset($masterLink[16]['count']) ? $masterLink[16]['count'] : 0 }}
                                                    </h4>
                                                </div>
                                                <p class="text-success mt-1 mb-0 font-13">Closure
                                                    Percentage <span class="text-success font-14"
                                                        id="legal_closure">0.00</span>%
                                                </p>
                                            </div>
                                            <div class="maindash-widgets-icons text-white"
                                                style="background-color:#FFEDBF;"><i
                                                    class="dashboardmetriciconfas fas fa-balance-scale mr-1"></i>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col col-md-4 managedoc" style="cursor: pointer;">
                                <div class="card card-dashbaord " style="border-radius: 10px;">
                                    <div class="card-body">
                                        <div class="d-flex align-items-center">
                                            <div class="flex-grow-1">
                                                <div class="media-body m-0" style="flex: 1; text-align: left;">
                                                    <p class="dashboard_metric_name mb-0" style="font-weight: bold;">
                                                        {{ isset($masterLink[17]['name']) ? $masterLink[17]['name'] : '' }}
                                                    </p>
                                                    <h4 class="font-weight: bold my-0 mb-0 text-black countclass"
                                                        id="managedoc_total">
                                                        {{ isset($masterLink[17]['count']) ? $masterLink[17]['count'] : 0 }}
                                                    </h4>
                                                </div>
                                                <p class="text-success mt-1 mb-0 font-13" id="machinecard">Closure
                                                    Percentage <span class="text-success font-14"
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
                            <div class="col col-md-4 emergency_total" style="cursor: pointer;">
                                <div class="card card-dashbaord " style="border-radius: 10px;">
                                    <div class="card-body">
                                        <div class="d-flex align-items-center">
                                            <div class="flex-grow-1">
                                                <div class="media-body m-0" style="flex: 1; text-align: left;">
                                                    <p class="dashboard_metric_name mb-0" style="font-weight: bold;">
                                                        {{ __('dashboard.emergency_card_label') }}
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
            <div class="col-md-12 mb-3">
                <div class="card radius-10 card-8-gradient">
                    <div class="card-header">
                        <h5 class="card-title">{{ __('dashboard.project_report_month_title') }}</h5>
                    </div>
                    <div class="card-body" id="projectMonth"></div>
                </div>
            </div>
        </div>
        <div class="row align-items-stretch">
            <div class="col-md-12 mb-3">
                <div class="card radius-10 card-8-gradient">
                    <div class="card-header">
                        <h5 class="card-title">{{ __('dashboard.hira_report_month_title') }}</h5>
                    </div>
                    <div class="card-body" id="hiraMonthwise"></div>
                </div>
            </div>
        </div>
        <div class="row align-items-stretch">
            <div class="col-md-12 mb-3">
                <div class="card radius-10 card-8-gradient">
                    <div class="card-header">
                        <h5 class="card-title">{{ __('dashboard.observation_report_month_title') }}</h5>
                    </div>
                    <div class="card-body" id="observation_month"></div>
                </div>
            </div>
        </div>
        <div class="row align-items-stretch">
            <div class="col-md-12 mb-3">
                <div class="card radius-10 card-8-gradient">
                    <div class="card-header">
                        <h5 class="card-title">{{ __('dashboard.incident_report_month_title') }}</h5>
                    </div>
                    <div class="card-body" id="incidentChart"></div>
                </div>
            </div>
        </div>
        <div class="row align-items-stretch">
            <div class="col-md-12 mb-3">
                <div class="card radius-10 card-8-gradient">
                    <div class="card-header">
                        <h5 class="card-title">{{ __('dashboard.training_calendar_title') }}</h5>
                    </div>
                    <div class="card-body" id="trainingCalender"></div>
                </div>
            </div>
        </div>
        <div class="row align-items-stretch">
            <div class="col-md-12 mb-3">
                <div class="card radius-10 card-8-gradient">
                    <div class="card-header">
                        <h5 class="card-title">{{ __('dashboard.audit_plan_report_month_title') }}</h5>
                    </div>
                    <div class="card-body" id="auditplanmonth"></div>
                </div>
            </div>
        </div>
        <div class="row align-items-stretch">
            <div class="col-md-12 mb-3">
                <div class="card radius-10 card-8-gradient">
                    <div class="card-header">
                        <h5 class="card-title">{{ __('dashboard.inspection_report_month_title') }}</h5>
                    </div>
                    <div class="card-body" id="insection_month_chart"></div>
                </div>
            </div>
        </div>
        <div class="row align-items-stretch">
            <div class="col-md-12 mb-3">
                <div class="card radius-10 card-8-gradient">
                    <div class="card-header">
                        <h5 class="card-title">{{ __('dashboard.general_permit_report_month_title') }}</h5>
                    </div>
                    <div class="card-body" id="general_permit_month"></div>
                </div>
            </div>
        </div>
        <div class="row align-items-stretch">
            <div class="col-md-12 mb-3">
                <div class="card radius-10 card-8-gradient">
                    <div class="card-header">
                        <h5 class="card-title">{{ __('dashboard.policy_report_month_title') }}</h5>
                    </div>
                    <div class="card-body" id="policybarchat"></div>
                </div>
            </div>
        </div>
        <div class="row align-items-stretch">
            <div class="col-md-12 mb-3">
                <div class="card radius-10 card-8-gradient">
                    <div class="card-header">
                        <h5 class="card-title">{{ __('dashboard.ppe_stock_report_month_title') }}</h5>
                    </div>
                    <div class="card-body" id="stock_month"></div>
                </div>
            </div>
        </div>
        <div class="row align-items-stretch">
            <div class="col-md-12 mb-3">
                <div class="card radius-10 card-8-gradient">
                    <div class="card-header">
                        <h5 class="card-title">{{ __('dashboard.chemical_stock_report_month_title') }}</h5>
                    </div>
                    <div class="card-body" id="chemical_stock_month_chart"></div>
                </div>
            </div>
        </div>
        <div class="row align-items-stretch">
            <div class="col-md-12 mb-3">
                <div class="card radius-10 card-8-gradient">
                    <div class="card-header">
                        <h5 class="card-title">{{ __('dashboard.waste_stoke_report_month_title') }}</h5>
                    </div>
                    <div class="card-body" id="wastestoke"></div>
                </div>
            </div>
        </div>
        <div class="row align-items-stretch">
            <div class="col-md-12 mb-3">
                <div class="card radius-10 card-8-gradient">
                    <div class="card-header">
                        <h5 class="card-title">{{ __('dashboard.safety_meeting_report_month_title') }}</h5>
                    </div>
                    <div class="card-body" id="meeting_month"></div>
                </div>
            </div>
        </div>
        <div class="row align-items-stretch">
            <div class="col-md-12 mb-3">
                <div class="card radius-10 card-8-gradient">
                    <div class="card-header">
                        <h5 class="card-title">{{ __('dashboard.machinery_report_month_title') }}</h5>
                    </div>
                    <div class="card-body" id="machinebarchat"></div>
                </div>
            </div>
        </div>
        <div class="row align-items-stretch">
            <div class="col-md-12 mb-3">
                <div class="card radius-10 card-8-gradient">
                    <div class="card-header">
                        <h5 class="card-title">{{ __('dashboard.legal_compliance_report_month_title') }}</h5>
                    </div>
                    <div class="card-body" id="legalbarchat"></div>
                </div>
            </div>
            <div class="col-md-12 mb-3">
                <div class="card radius-10 card-8-gradient">
                    <div class="card-header">
                        <h5 class="card-title">{{ __('dashboard.document_report_month_title') }}</h5>
                    </div>
                    <div class="card-body" id="docbarchat"></div>
                </div>
            </div>
        </div>
        <div class="row align-items-stretch">
            <div class="col-md-12 mb-3">
                <div class="card radius-10 card-8-gradient">
                    <div class="card-header">
                        <h5 class="card-title">{{ __('dashboard.emergency_report_month_title') }}</h5>
                    </div>
                    <div class="card-body" id="emergencyMonth"></div>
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
        AdminDisplayDashboardCards();
        DisplayProjectMonthCount();
        DisplayhiraMonthwiseCount();
        DisplayAuditPlanMonthCount();
        DisplayInspectionMonthCount();
        DisplayGeneralPermitMonthCount();
        DisplayPolicyMonthCount();
        DisplayStockMonthCount();
        loadChemicalStockMonthChart();
        DisplayWasteStokeMonthCount();
        DisplayMeetingMonthCount();
        DisplayMachineMonthCount();
        DisplayLegalMonthCount();
        DisplayDocMonthCount();
        ProjectDisplayDashboardCount();
        DisplayObservationMonthCount();
        DisplayIncidentMonthCount();
        DisplayTrainingCalendar();
        DisplayEmergencyMonthCount();
    });

    function AdminDisplayDashboardCards(company_id = "", location_id = "", unit_id = "", department_id = "",
        start_date = "", end_date = "") {
        var url = "{{ admin_url('dashboard/AdminDisplayCardDashboard') }}";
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
                if (response.CompanyCard) {
                    let rs = response.CompanyCard;
                    let company_total = parseInt(rs.company_total) || 0;
                    $('#company_total').html(company_total);
                }
                if (response.LocationCard) {
                    let rs = response.LocationCard;
                    let location_total = parseInt(rs.location_total) || 0;
                    $('#location_total').html(location_total);
                }
                if (response.UnitCard) {
                    let rs = response.UnitCard;
                    let unit_total = parseInt(rs.unit_total) || 0;
                    $('#unit_total').html(unit_total);
                }
                if (response.DepartmentCard) {
                    let rs = response.DepartmentCard;
                    let department_total = parseInt(rs.department_total) || 0;
                    $('#department_total').html(department_total);
                }
                if (response.EmployeeCard) {
                    let rs = response.EmployeeCard;
                    let employee_total = parseInt(rs.employee_total) || 0;
                    $('#employee_total').html(employee_total);
                }
                if (response.ContractorCard) {
                    let rs = response.ContractorCard;
                    let contractor_total = parseInt(rs.contractor_total) || 0;
                    $('#contractor_total').html(contractor_total);
                }
                if (response.HiraCard) {
                    let rs = response.HiraCard;
                    let hira_total = parseInt(rs.hira_total) || 0;
                    let closingPercentage = parseFloat(rs.hira_closing_percentage) || 0;
                    $('#report_total').html(hira_total);
                    $('#report_closure').html(closingPercentage.toFixed(2));
                }
                if (response.AuditPlanStatus) {
                    let ps = response.AuditPlanStatus;
                    let audit_total = parseInt(ps.audit_total) || 0;
                    let closingPercentage = parseFloat(ps.audit_closing_percentage) || 0;
                    $('#auditplan_total').html(audit_total);
                    $('#auditplan_closure').html(closingPercentage.toFixed(2));

                }
                if (response.InspectionStatus) {
                    let ps = response.InspectionStatus;
                    let inspection_total = parseInt(ps.inspection_total) || 0;
                    let closingPercentage = parseFloat(ps.inspection_closing_percentage) || 0;
                    $('#inspection_total').html(inspection_total);
                    $('#inspection_closer').html(closingPercentage.toFixed(2));
                }
                if (response.GeneralStatus) {

                    let ps = response.GeneralStatus;

                    let general_total = parseInt(ps.general_total) || 0;
                    let closingPercentage = parseFloat(ps.general_closing_percentage) || 0;

                    $('#general_total').html(general_total);
                    $('#general_closer').html(closingPercentage.toFixed(2));
                }
                if (response.PolicyCard) {
                    let rs = response.PolicyCard;

                    let policy_total = parseInt(rs.policy_total) || 0;
                    let policy_closure = parseFloat(rs.policy_closing_percentage) || 0;

                    $('#policy_total').html(policy_total);
                    $('#policy_closure').html(policy_closure.toFixed(2));
                }
                if (response.StockStatus) {
                    let ps = response.StockStatus;
                    let stock_total = parseInt(ps.stock_total) || 0;
                    $('#stock_total').html(stock_total);
                }
                if (response.ChemStockStatus) {
                    let ps = response.ChemStockStatus;
                    let chem_stock_total = parseInt(ps.stock_total) || 0;
                    $('#chem_stock_total').html(chem_stock_total);
                }

                if (response.WasteCard) {
                    let rs = response.WasteCard;

                    let waste_total = parseInt(rs.waste_total) || 0;
                    let waste_closure = parseFloat(rs.waste_closing_percentage) || 0;

                    $('#waste_total').html(waste_total);
                    $('#waste_closure').html(waste_closure.toFixed(2));
                }
                if (response.MeetingStatus) {

                    let ps = response.MeetingStatus;

                    let meeting_total = parseInt(ps.meeting_total) || 0;
                    let closingPercentage = parseFloat(ps.meeting_closing_percentage) || 0;

                    $('#meeting_total').html(meeting_total);
                    $('#meeting_closer').html(closingPercentage.toFixed(2));
                }
                if (response.MachineCard) {
                    let ms = response.MachineCard;
                    let machine_total = parseInt(ms.machine_total) || 0;
                    $('#machsche_total').html(machine_total);
                    $('#machsche_closure').html('0.00');
                }
                if (response.LegalCard) {
                    let rs = response.LegalCard;

                    let legal_total = parseInt(rs.legal_total) || 0;
                    let legal_closure = parseFloat(rs.legal_closing_percentage) || 0;

                    $('#legal_total').html(legal_total);
                    $('#legal_closure').html(legal_closure.toFixed(2));
                }
                if (response.MangeDocCard) {
                    let rs = response.MangeDocCard;
                    let managedoc_total = parseInt(rs.managedoc_total) || 0;
                    let managedoc_closure = parseFloat(rs.managedoc_closing_percentage) || 0;
                    $('#managedoc_total').html(managedoc_total);
                    $('#managedoc_closure').html(managedoc_closure.toFixed(2));
                }
                if (response.ObservationStatus) {

                    let ps = response.ObservationStatus;

                    let observation_total = parseInt(ps.observation_total) || 0;
                    let closingPercentage = parseFloat(ps.observation_closing_percentage) || 0;

                    $('#observation_total').html(observation_total);
                    $('#observation_closer').html(closingPercentage.toFixed(2));
                }
                if (response.Incident_status) {
                    var StatusData = response.Incident_status;
                    var closingPercentage = parseFloat(StatusData.Incident_closing_percentage) || 0;
                    console.log(response);

                    $('#incident_total').html((StatusData['Incident_total'] ||
                        0));
                    $('#incident_pending_count').html(closingPercentage.toFixed(2));

                }
                if (response.inductionCount) {

                    var StatusData = response.inductionCount;

                    var total = parseInt(StatusData['induction_total']) || 0;
                    var percentage = parseFloat(StatusData['induction_percentage']) || 0;

                    $('#induction_total').html(total);
                    $('#induc_closure').html(percentage.toFixed(2));
                }
                if (response.visitorCount) {

                    var StatusData = response.visitorCount;

                    var total = parseInt(StatusData['vst_total']) || 0;
                    var percentage = parseFloat(StatusData['vst_percentage']) || 0;

                    $('#vst_total').html(total);
                    $('#vst_closer').html(percentage.toFixed(2));
                }
                if (response.trainingCount) {

                    var StatusData = response.trainingCount;

                    var total = parseInt(StatusData['tr_total']) || 0;
                    var percentage = parseFloat(StatusData['tr_percentage']) || 0;

                    $('#trng_total').html(total);
                    $('#trng_closer').html(percentage.toFixed(2));
                }
                if (response.toolCount) {
                    console.log(response);

                    var StatusData = response.toolCount;

                    var total = parseInt(StatusData['tr_total']) || 0;
                    var percentage = parseFloat(StatusData['tr_percentage']) || 0;

                    $('#tool_total').html(total);
                    $('#tool_closer').html(percentage.toFixed(2));
                }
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

    function ProjectDisplayDashboardCount(company_id = "", location_id = "", unit_id = "", department_id = "", start_date = "", end_date = "") {

        var url = "{{ admin_url('project_management/dashboard/ProjectDisplayCardDashboard') }}";

        // Reset UI

        $('#project_pending_count').html(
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
                        '{{ __('common.cls_perc') }} <span class="text-success font-14">' +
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
                        '{{ __('common.cls_perc') }} <span class="text-success font-14">' +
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

    //Project bar chat
    var projectMonthChart = null;

    function DisplayProjectMonthCount(company_id = "", location_id = "", unit_id = "", department_id = "",
        start_date = "", end_date = "") {

        var url = "{{ admin_url('project_management/dashboard/ProjectMonthCount') }}";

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
                            {{ __('common.no_data_found') }}
                        </div>
                    `);
                    return;
                }

                let chartData = prepareMonthChartData(formattedData);

                projectMonthChart = new ApexCharts(
                    document.querySelector("#projectMonth"), {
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
                                        filename: "{{ __('dashboard.project_monthwise_filename') }}",
                                        headerCategory: "{{ __('dashboard.month') }}",
                                        headerValue: "{{ __('common.count') }}"
                                    },
                                    svg: {
                                        filename: "{{ __('dashboard.project_monthwise_filename') }}"
                                    },
                                    png: {
                                        filename: "{{ __('dashboard.project_monthwise_filename') }}"
                                    }
                                }
                            },
                            events: {
                                dataPointSelection: function(event, chartContext, config) {
                                    let index = config.dataPointIndex;
                                    if (index < 0) return;

                                    let months = chartData.months || [];
                                    let count = chartData.series[0].data[index];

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
                                        "{{ admin_url('project_management/project/list') }}?" +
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
                                borderRadius: 4,
                                horizontal: false
                            }
                        },
                        legend: {
                            position: 'bottom'
                        },
                        colors: ['#ec4899'],
                        dataLabels: {
                            enabled: false
                        },
                        tooltip: {
                            y: {
                                formatter: val => val + "{{ __('dashboard.projects_suffix') }}"
                            }
                        }
                    }
                );

                projectMonthChart.render();
            },
            error: function(xhr) {
                console.error("AJAX error:", xhr.responseText);
                $('#projectMonth').html(
                    "<div class='text-danger fw-bold text-center'>{{ __('common.failed_load_data') }}</div>"
                );
            }
        });
    }


    var ObservationMonthchart = null;

    function DisplayObservationMonthCount(company_id = "", location_id = "", unit_id = "", department_id = "", start_date = "", end_date = "") {
        var url = "{{ admin_url('observation/dashboard/ObservationMonthCount') }}";
        $('observation_month').html('');
        if (ObservationMonthchart) {
            ObservationMonthchart.destroy();
            ObservationMonthchart = null;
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
                $('#observation_month').html('');
                if (
                    !formattedData ||
                    !formattedData.series ||
                    formattedData.series[0].data.every(v => v === 0)
                ) {
                    $('#observation_month').html(`
                            <div class="d-flex justify-content-center align-items-center h-100 text-danger fw-bold">
                                {{ __('common.no_data_found') }}
                            </div>
                        `);
                    return;
                }
                let chartData = prepareMonthChartData(formattedData);

                ObservationMonthchart = new ApexCharts(
                    document.querySelector("#observation_month"), {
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
                                        filename: "{{ __('dashboard.observation_monthwise_filename') }}",
                                        headerCategory: "{{ __('dashboard.month') }}",
                                        headerValue: "{{ __('dashboard.observation_count_label') }}"
                                    },
                                    svg: {
                                        filename: "{{ __('dashboard.observation_monthwise_filename') }}"
                                    },
                                    png: {
                                        filename: "{{ __('dashboard.observation_monthwise_filename') }}"
                                    }
                                }
                            },
                            events: {
                                dataPointSelection: function(event, chartContext, config) {
                                    let index = config.dataPointIndex;
                                    if (index < 0) return;
                                    let months = chartData.months || [];
                                    let count = chartData.series[0].data[index];
                                    if (!months[index] || count === 0) return;
                                    let params = new URLSearchParams({
                                        dashboard_month: months[index],
                                        company: company_id,
                                        location: location_id,
                                        unit: unit_id,
                                        department: department_id,
                                        start_date: start_date,
                                        end_date: end_date,
                                    });
                                    window.location.href =
                                        "{{ admin_url('observation/list') }}?" +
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
                            tickAmount: maxValue <= 5 ? maxValue : 6,
                            forceNiceScale: true,
                            opposite: window.isRtl,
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
                                formatter: val => val + "{{ __('dashboard.observation_suffix') }}"
                            }
                        }
                    }
                );

                ObservationMonthchart.render();
            },
            error: function(xhr) {
                console.error("AJAX error:", xhr.responseText);
                $('#observation_month').html(
                    "<div class='text-danger fw-bold text-center'>{{ __('common.failed_load_data') }}</div>"
                );
            }
        });
    }

    let incidentMonthChart = null;

    function DisplayIncidentMonthCount(company_id = "", location_id = "", unit_id = "", department_id = "", start_date = "", end_date = "") {

        var url = "{{ admin_url('incident/incidentMonthCount') }}";

        // Clear container
        $('#incidentChart').html('');

        // Destroy old chart if exists
        if (incidentMonthChart) {
            incidentMonthChart.destroy();
            incidentMonthChart = null;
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
                    $('#incidentChart').html(`
                    <div class="d-flex justify-content-center align-items-center h-100 text-danger fw-bold">
                        {{ __('common.no_data_found') }}
                    </div>
                `);
                    return; // Stop chart creation
                }

                // Create new chart and save to global variable
                let chartData = prepareMonthChartData(formattedData);

                incidentMonthChart = new ApexCharts(
                    document.querySelector("#incidentChart"), {
                        chart: {
                            type: 'bar',
                            height: 350,
                            stacked: true,
                            ...getApexLocaleConfig(),
                            toolbar: {
                                show: true
                            },
                            events: {
                                dataPointSelection: function(event, chartContext, config) {
                                    var index = config.dataPointIndex;
                                    if (index < 0) return;

                                    var months = chartData.months || [];
                                    var counts = chartData.series[0].data || [];

                                    if (!months[index] || counts[index] === 0) return;

                                    let params = new URLSearchParams({
                                        dashboard_month: months[index],
                                        company: company_id,
                                        location: location_id,
                                        unit: unit_id,
                                        department: department_id,
                                        start_date: start_date,
                                        end_date: end_date,
                                    });

                                    window.location.href =
                                        "{{ admin_url('incident/reporting/list') }}?" + params
                                        .toString();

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
                                borderRadius: 4,
                                horizontal: false
                            }
                        },
                        legend: {
                            position: 'bottom',
                            horizontalAlign: 'center'
                        },
                        colors: ['hsl(273, 88%, 38%)', '#7dbb7f', '#53c1be', '#ffd966', '#4a90e2',
                            '#eb2f96', '#b6d7a8', '#f4cccc', '#a2c4c9', '#e06666'
                        ],
                        dataLabels: {
                            enabled: false
                        },
                        tooltip: {
                            y: {
                                formatter: val => val + "{{ __('dashboard.incident_suffix') }}"
                            }
                        }
                    }
                );

                incidentMonthChart.render();
            },
            error: function(xhr, status, error) {
                console.error("AJAX error:", xhr.status, xhr.responseText);
                $('#incidentChart').html("<div class='no-data'>{{ __('common.failed_load_data') }}</div>");
            }
        });
    }

    //Audit plan  barchat
    var auditPlanMonthchart = null;

    function DisplayAuditPlanMonthCount(company_id = "", location_id = "", unit_id = "", start_date = "", end_date =
        "") {
        var url = "{{ admin_url('audit/dashboard/AuditPlanMonth') }}";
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
                                {{ __('common.no_data_found') }}
                            </div>
                        `);
                    return;
                }
                let chartData = prepareMonthChartData(formattedData);

                auditPlanMonthchart = new ApexCharts(
                    document.querySelector("#auditplanmonth"), {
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
                                        filename: "{{ __('dashboard.audit_plan_monthwise_filename') }}",
                                        headerCategory: "{{ __('dashboard.month') }}",
                                        headerValue: "{{ __('dashboard.audit_count_label') }}"
                                    },
                                    svg: {
                                        filename: "{{ __('dashboard.audit_plan_monthwise_filename') }}"
                                    },
                                    png: {
                                        filename: "{{ __('dashboard.audit_plan_monthwise_filename') }}"
                                    }
                                }
                            },
                            events: {
                                dataPointSelection: function(event, chartContext, config) {
                                    let index = config.dataPointIndex;
                                    if (index < 0) return;
                                    let months = chartData.months || [];
                                    let count = chartData.series[0].data[index];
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
                                        "{{ admin_url('audit/audit_plan/list') }}?" +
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
                            tickAmount: maxValue <= 5 ? maxValue : 6,
                            forceNiceScale: true,
                            opposite: window.isRtl,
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
                        colors: ['#8b5cf6'],
                        dataLabels: {
                            enabled: false
                        },
                        tooltip: {
                            y: {
                                formatter: val => val + "{{ __('dashboard.audit_plan_suffix') }}"
                            }
                        }
                    }
                );

                auditPlanMonthchart.render();
            },
            error: function(xhr) {
                console.error("AJAX error:", xhr.responseText);
                $('#projectMonth').html(
                    "<div class='text-danger fw-bold text-center'>{{ __('common.failed_load_data') }}</div>"
                );
            }
        });
    }

    //Inspection Report - Based on Months

    var inspectionMonthchart = null;

    function DisplayInspectionMonthCount(company_id = "", location_id = "", unit_id = "", department_id = "", start_date = "", end_date = "") {

        var url = "{{ admin_url('inspection/dashboard/InspectionMonth') }}";

        $('#insection_month_chart').html('');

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

                    $('#insection_month_chart').html(`
                    <div class="d-flex justify-content-center align-items-center h-100 text-danger fw-bold">
                        {{ __('common.no_data_found') }}
                    </div>
                `);
                    return;
                }

                let maxValue = Math.max(...formattedData.series[0].data);
                let chartData = prepareMonthChartData(formattedData);

                inspectionMonthchart = new ApexCharts(
                    document.querySelector("#insection_month_chart"), {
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
                                        filename: "{{ __('dashboard.inspection_monthwise_filename') }}",
                                        headerCategory: "{{ __('dashboard.month') }}",
                                        headerValue: "{{ __('dashboard.inspection_count_label') }}"
                                    },
                                    svg: {
                                        filename: "{{ __('dashboard.inspection_monthwise_filename') }}"
                                    },
                                    png: {
                                        filename: "{{ __('dashboard.inspection_monthwise_filename') }}"
                                    }
                                }
                            },
                            events: {
                                dataPointSelection: function(event, chartContext, config) {

                                    let index = config.dataPointIndex;
                                    if (index < 0) return;

                                    let months = chartData.months || [];
                                    let count = chartData.series[0].data[index];

                                    if (!months[index] || count === 0) return;

                                    let params = new URLSearchParams({
                                        month: months[index],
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
                            tickAmount: maxValue <= 5 ? maxValue : 6,
                            forceNiceScale: true,
                            opposite: window.isRtl,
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

                        colors: ['#14b8a6'],

                        dataLabels: {
                            enabled: false
                        },

                        tooltip: {
                            y: {
                                formatter: function(val) {
                                    return val + "{{ __('dashboard.inspection_suffix') }}";
                                }
                            }
                        }
                    }
                );

                inspectionMonthchart.render();
            },

            error: function(xhr) {
                console.error("AJAX error:", xhr.responseText);
                $('#insection_month_chart').html(
                    "<div class='text-danger fw-bold text-center'>{{ __('common.failed_load_data') }}</div>"
                );
            }
        });
    }

    //ptw general bar chat
    var generalMonthchart = null;

    function DisplayGeneralPermitMonthCount(company_id = "", location_id = "", unit_id = "", department_id = "", start_date = "", end_date = "") {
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
                                {{ __('common.no_data_found') }}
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
                                        filename: "{{ __('dashboard.general_permit_monthwise_filename') }}",
                                        headerCategory: "{{ __('dashboard.month') }}",
                                        headerValue: "{{ __('dashboard.general_permit_count_label') }}"
                                    },
                                    svg: {
                                        filename: "{{ __('dashboard.general_permit_monthwise_filename') }}"
                                    },
                                    png: {
                                        filename: "{{ __('dashboard.general_permit_monthwise_filename') }}"
                                    }
                                }
                            },
                            events: {
                                dataPointSelection: function(event, chartContext, config) {
                                    let index = config.dataPointIndex;
                                    if (index < 0) return;
                                    let months = chartData.months || [];
                                    let count = chartData.series[0].data[index];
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
                            tickAmount: maxValue <= 5 ? maxValue : 6,
                            forceNiceScale: true,
                            opposite: window.isRtl,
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
                        colors: ['#f43f5e'],
                        dataLabels: {
                            enabled: false
                        },
                        tooltip: {
                            y: {
                                formatter: val => val + "{{ __('dashboard.general_permit_suffix') }}"
                            }
                        }
                    }
                );

                generalMonthchart.render();
            },
            error: function(xhr) {
                console.error("AJAX error:", xhr.responseText);
                $('#general_permit_month').html(
                    "<div class='text-danger fw-bold text-center'>{{ __('common.failed_load_data') }}</div>"
                );
            }
        });
    }

    //Policy  barchat
    var PolicyMonthChart = null;

    function DisplayPolicyMonthCount(company_id = "", location_id = "", unit_id = "", department_id = "", start_date =
        "", end_date = "") {
        var url = "{{ admin_url('policy/dashboard/PolicyMonthBarchat') }}";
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
                                {{ __('common.no_data_found') }}
                            </div>
                        `);
                    return;
                }
                let chartData = prepareMonthChartData(formattedData);

                PolicyMonthChart = new ApexCharts(
                    document.querySelector("#policybarchat"), {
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
                                        filename: "{{ __('dashboard.policy_monthwise_filename') }}",
                                        headerCategory: "{{ __('dashboard.month') }}",
                                        headerValue: "{{ __('dashboard.policy_count_label') }}"
                                    },
                                    svg: {
                                        filename: "{{ __('dashboard.policy_monthwise_filename') }}"
                                    },
                                    png: {
                                        filename: "{{ __('dashboard.policy_monthwise_filename') }}"
                                    }
                                }
                            },
                            events: {
                                dataPointSelection: function(event, chartContext, config) {
                                    let index = config.dataPointIndex;
                                    if (index < 0) return;
                                    let months = chartData.months || [];
                                    let count = chartData.series[0].data[index];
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
                                        "{{ admin_url('policy/policylist') }}?" +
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
                            tickAmount: maxValue <= 5 ? maxValue : 6,
                            forceNiceScale: true,
                            opposite: window.isRtl,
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
                        colors: ['#dc3545'],
                        dataLabels: {
                            enabled: false
                        },
                        tooltip: {
                            y: {
                                formatter: val => val + "{{ __('dashboard.policy_suffix') }}"
                            }
                        }
                    }
                );
                PolicyMonthChart.render();
            },
            error: function(xhr) {
                console.error("AJAX error:", xhr.responseText);
                $('#policybarchat').html(
                    "<div class='text-danger fw-bold text-center'>{{ __('common.failed_load_data') }}</div>"
                );
            }
        });
    }
    //Safety PPE
    var stockMonthchart = null

    function DisplayStockMonthCount(company_id = "", location_id = "", unit_id = "", department_id = "", start_date = "", end_date = "") {
        var url = "{{ admin_url('safety/dashboard/StockMonthCount') }}";
        $('#stock_month').html('');
        if (stockMonthchart) {
            stockMonthchart.destroy();
            stockMonthchart = null;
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
                    $('#stock_month').html(`
                            <div class="d-flex justify-content-center align-items-center h-100 text-danger fw-bold">
                                {{ __('common.no_data_found') }}
                            </div>
                        `);
                    return;
                }
                let chartData = prepareMonthChartData(formattedData);

                stockMonthchart = new ApexCharts(
                    document.querySelector("#stock_month"), {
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
                                        filename: "{{ __('dashboard.equipment_stock_filename') }}",
                                        headerCategory: "{{ __('dashboard.month') }}",
                                        headerValue: "{{ __('dashboard.equipment_stock_label') }}"
                                    },
                                    svg: {
                                        filename: "{{ __('dashboard.equipment_stock_filename') }}"
                                    },
                                    png: {
                                        filename: "{{ __('dashboard.equipment_stock_filename') }}"
                                    }
                                }
                            },
                            events: {
                                dataPointSelection: function(event, chartContext, config) {
                                    let index = config.dataPointIndex;
                                    if (index < 0) return;
                                    let months = chartData.months || [];
                                    let count = chartData.series[0].data[index];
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
                                        "{{ admin_url('safety/ppe/stock') }}?" +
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
                            tickAmount: maxValue <= 5 ? maxValue : 6,
                            forceNiceScale: true,
                            opposite: window.isRtl,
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
                        colors: ['#22c55e'],
                        dataLabels: {
                            enabled: false
                        },
                        tooltip: {
                            y: {
                                formatter: val => val + "{{ __('dashboard.equipment_stock_suffix') }}"
                            }
                        }
                    }
                );
                stockMonthchart.render();
            },
            error: function(xhr) {
                console.error("AJAX error:", xhr.responseText);
                $('#stock_month').html(
                    "<div class='text-danger fw-bold text-center'>{{ __('common.failed_load_data') }}</div>"
                );
            }
        });
    }

    // Chemical Management
    var chemicalStockMonthChart = null;

    function loadChemicalStockMonthChart(company_id = "", location_id = "", unit_id = "", department_id = "", start_date = "", end_date = "") {
        var url = "{{ admin_url('chemical/dashboard/StockMonthCount') }}";
        $('#chemical_stock_month_chart').html('');
        if (chemicalStockMonthChart) {
            chemicalStockMonthChart.destroy();
            chemicalStockMonthChart = null;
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
                    $('#chemical_stock_month_chart').html(`
                            <div class="d-flex justify-content-center align-items-center h-100 text-danger fw-bold">
                                {{ __('common.no_data_found') }}
                            </div>
                        `);
                    return;
                }

                let chartData = prepareMonthChartData(formattedData);

                chemicalStockMonthChart = new ApexCharts(
                    document.querySelector("#chemical_stock_month_chart"), {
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
                                        filename: "{{ __('dashboard.chemical_stock_filename') }}",
                                        headerCategory: "{{ __('dashboard.month') }}",
                                        headerValue: "{{ __('dashboard.chemical_stock_label') }}"
                                    },
                                    svg: {
                                        filename: "{{ __('dashboard.chemical_stock_filename') }}"
                                    },
                                    png: {
                                        filename: "{{ __('dashboard.chemical_stock_filename') }}"
                                    }
                                }
                            },
                            events: {
                                dataPointSelection: function(event, chartContext, config) {
                                    let index = config.dataPointIndex;
                                    if (index < 0) return;

                                    let months = chartData.months || [];
                                    let count = chartData.series[0].data[index];

                                    if (!months[index] || count === 0) return;

                                    let params = new URLSearchParams({
                                        month: months[index],
                                        company_id: company_id,
                                        location_id: location_id,
                                        unit_id: unit_id,
                                        department_id: department_id,
                                        start_date: start_date,
                                        end_date: end_date,
                                    });

                                    window.location.href =
                                        "{{ admin_url('chemical/stock') }}?" +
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
                            tickAmount: maxValue <= 5 ? maxValue : 6,
                            forceNiceScale: true,
                            opposite: window.isRtl,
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
                                formatter: val => val + "{{ __('dashboard.chemical_stock_suffix') }}"
                            }
                        }
                    }
                );

                chemicalStockMonthChart.render();
            },
            error: function(xhr) {
                console.error("AJAX error:", xhr.responseText);
                $('#chemical_stock_month_chart').html(
                    "<div class='text-danger fw-bold text-center'>{{ __('common.failed_load_data') }}</div>"
                );
            }
        });
    }

    // Waste Stoke  barchat
    var WasteStokeMonthChart = null;

    function DisplayWasteStokeMonthCount(company_id = "", location_id = "", unit_id = "", department_id = "",
        start_date =
        "", end_date = "") {
        var url = "{{ admin_url('waste/dashboard/WasteStokeMonthBarchat') }}";
        $('#wastestoke').html('');
        if (WasteStokeMonthChart) {
            WasteStokeMonthChart.destroy();
            WasteStokeMonthChart = null;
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
                    $('#wastestoke').html(`
                            <div class="d-flex justify-content-center align-items-center h-100 text-danger fw-bold">
                                {{ __('common.no_data_found') }}
                            </div>
                        `);
                    return;
                }
                let chartData = prepareMonthChartData(formattedData);

                WasteStokeMonthChart = new ApexCharts(
                    document.querySelector("#wastestoke"), {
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
                                        filename: "{{ __('dashboard.waste_stoke_monthwise_filename') }}",
                                        headerCategory: "{{ __('dashboard.month') }}",
                                        headerValue: "{{ __('dashboard.waste_label') }}"
                                    },
                                    svg: {
                                        filename: "{{ __('dashboard.waste_stoke_monthwise_filename') }}"
                                    },
                                    png: {
                                        filename: "{{ __('dashboard.waste_stoke_monthwise_filename') }}"
                                    }
                                }
                            },
                            events: {
                                dataPointSelection: function(event, chartContext, config) {
                                    let index = config.dataPointIndex;
                                    if (index < 0) return;
                                    let months = chartData.months || [];
                                    let count = chartData.series[0].data[index];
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
                                        "{{ admin_url('waste_management/disposal') }}?" +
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
                            tickAmount: maxValue <= 5 ? maxValue : 6,
                            forceNiceScale: true,
                            opposite: window.isRtl,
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
                        colors: ['#ffc107'],
                        dataLabels: {
                            enabled: false
                        },
                        tooltip: {
                            y: {
                                formatter: val => val + "{{ __('dashboard.waste_stoke_suffix') }}"
                            }
                        }
                    }
                );
                WasteStokeMonthChart.render();
            },
            error: function(xhr) {
                console.error("AJAX error:", xhr.responseText);
                $('#wastestoke').html(
                    "<div class='text-danger fw-bold text-center'>{{ __('common.failed_load_data') }}</div>"
                );
            }
        });
    }
    //safety meeting barchat
    var meetingMonthchart = null;

    function DisplayMeetingMonthCount(company_id = "", location_id = "", unit_id = "", department_id = "", start_date = "", end_date = "") {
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
                                {{ __('common.no_data_found') }}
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
                                        filename: "{{ __('dashboard.meeting_monthwise_filename') }}",
                                        headerCategory: "{{ __('dashboard.month') }}",
                                        headerValue: "{{ __('dashboard.meeting_count_label') }}"
                                    },
                                    svg: {
                                        filename: "{{ __('dashboard.meeting_monthwise_filename') }}"
                                    },
                                    png: {
                                        filename: "{{ __('dashboard.meeting_monthwise_filename') }}"
                                    }
                                }
                            },
                            events: {
                                dataPointSelection: function(event, chartContext, config) {
                                    let index = config.dataPointIndex;
                                    if (index < 0) return;
                                    let months = chartData.months || [];
                                    let count = chartData.series[0].data[index];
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
                            tickAmount: maxValue <= 5 ? maxValue : 6,
                            forceNiceScale: true,
                            opposite: window.isRtl,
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
                        colors: ['#22c55e'],
                        dataLabels: {
                            enabled: false
                        },
                        tooltip: {
                            y: {
                                formatter: val => val + "{{ __('dashboard.meeting_suffix') }}"
                            }
                        }
                    }
                );

                meetingMonthchart.render();
            },
            error: function(xhr) {
                console.error("AJAX error:", xhr.responseText);
                $('#meeting_month').html(
                    "<div class='text-danger fw-bold text-center'>{{ __('common.failed_load_data') }}</div>"
                );
            }
        });
    }
    //Machine  barchat
    var MachineMonthchart = null;

    function DisplayMachineMonthCount(company_id = "", location_id = "", unit_id = "", department_id = "", start_date =
        "", end_date =
        "") {
        var url = "{{ admin_url('machinary/dashboard/MachineMonthBarchat') }}";
        $('#auditplanmonth').html('');
        if (MachineMonthchart) {
            MachineMonthchart.destroy();
            MachineMonthchart = null;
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
                    $('#machinebarchat').html(`
                            <div class="d-flex justify-content-center align-items-center h-100 text-danger fw-bold">
                                {{ __('common.no_data_found') }}
                            </div>
                        `);
                    return;
                }
                let chartData = prepareMonthChartData(formattedData);

                MachineMonthchart = new ApexCharts(
                    document.querySelector("#machinebarchat"), {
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
                                        filename: "{{ __('dashboard.machine_monthwise_filename') }}",
                                        headerCategory: "{{ __('dashboard.month') }}",
                                        headerValue: "{{ __('dashboard.machine_label') }}"
                                    },
                                    svg: {
                                        filename: "{{ __('dashboard.machine_monthwise_filename') }}"
                                    },
                                    png: {
                                        filename: "{{ __('dashboard.machine_monthwise_filename') }}"
                                    }
                                }
                            },
                            events: {
                                dataPointSelection: function(event, chartContext, config) {
                                    let index = config.dataPointIndex;
                                    if (index < 0) return;
                                    let months = chartData.months || [];
                                    let count = chartData.series[0].data[index];
                                    if (!months[index] || count === 0) return;
                                    let params = new URLSearchParams({
                                        month: months[index],
                                        company: company_id,
                                        location: location_id,
                                        unit: unit_id,
                                        department_id: department_id,
                                        start_date: start_date,
                                        end_date: end_date
                                    });
                                    window.location.href =
                                        "{{ admin_url('machinary/machine') }}?" +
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
                            tickAmount: maxValue <= 5 ? maxValue : 6,
                            forceNiceScale: true,
                            opposite: window.isRtl,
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
                        colors: ['#28a745'],
                        dataLabels: {
                            enabled: false
                        },
                        tooltip: {
                            y: {
                                formatter: val => val + "{{ __('dashboard.machine_suffix') }}"
                            }
                        }
                    }
                );
                MachineMonthchart.render();
            },
            error: function(xhr) {
                console.error("AJAX error:", xhr.responseText);
                $('#machinebarchat').html(
                    "<div class='text-danger fw-bold text-center'>{{ __('common.failed_load_data') }}</div>"
                );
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
                                        filename: "{{ __('dashboard.hira_monthwise_filename') }}",
                                        headerCategory: "{{ __('dashboard.month') }}",
                                        headerValue: "{{ __('dashboard.hira_count_label') }}"
                                    },
                                    svg: {
                                        filename: "{{ __('dashboard.hira_monthwise_filename') }}"
                                    },
                                    png: {
                                        filename: "{{ __('dashboard.hira_monthwise_filename') }}"
                                    }
                                }
                            },
                            events: {
                                dataPointSelection: function(event, chartContext, config) {
                                    let index = config.dataPointIndex;
                                    if (index < 0) return;
                                    let months = chartData.months || [];
                                    let count = chartData.series[0].data[index];
                                    if (!months[index] || count === 0) return;
                                    let params = new URLSearchParams({
                                        month: months[index],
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
                            tickAmount: maxValue <= 5 ? maxValue : 6,
                            forceNiceScale: true,
                            opposite: window.isRtl,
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


    //Legal  barchat
    var LegalMonthChart = null;

    function DisplayLegalMonthCount(company_id = "", location_id = "", unit_id = "", department_id = "", start_date =
        "", end_date = "") {
        var url = "{{ admin_url('legal/dashboard/LegalMonthBarchat') }}";
        $('#legalbarchat').html('');
        if (LegalMonthChart) {
            LegalMonthChart.destroy();
            LegalMonthChart = null;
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
                    $('#legalbarchat').html(`
                            <div class="d-flex justify-content-center align-items-center h-100 text-danger fw-bold">
                                {{ __('common.no_data_found') }}
                            </div>
                        `);
                    return;
                }
                let chartData = prepareMonthChartData(formattedData);

                LegalMonthChart = new ApexCharts(
                    document.querySelector("#legalbarchat"), {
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
                                        filename: "{{ __('dashboard.legal_monthwise_filename') }}",
                                        headerCategory: "{{ __('dashboard.month') }}",
                                        headerValue: "{{ __('dashboard.legal_label') }}"
                                    },
                                    svg: {
                                        filename: "{{ __('dashboard.legal_monthwise_filename') }}"
                                    },
                                    png: {
                                        filename: "{{ __('dashboard.legal_monthwise_filename') }}"
                                    }
                                }
                            },
                            events: {
                                dataPointSelection: function(event, chartContext, config) {
                                    let index = config.dataPointIndex;
                                    if (index < 0) return;
                                    let months = chartData.months || [];
                                    let count = chartData.series[0].data[index];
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
                                        "{{ admin_url('legal_compliance/list') }}?" +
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
                            tickAmount: maxValue <= 5 ? maxValue : 6,
                            forceNiceScale: true,
                            opposite: window.isRtl,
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
                        colors: ['#17a2b8'],
                        dataLabels: {
                            enabled: false
                        },
                        tooltip: {
                            y: {
                                formatter: val => val + "{{ __('dashboard.legal_suffix') }}"
                            }
                        }
                    }
                );
                LegalMonthChart.render();
            },
            error: function(xhr) {
                console.error("AJAX error:", xhr.responseText);
                $('#legalbarchat').html(
                    "<div class='text-danger fw-bold text-center'>{{ __('common.failed_load_data') }}</div>"
                );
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
                            <div class="d-flex justify-content-center align-items-center h-100 text-danger fw-bold">
                                {{ __('common.no_data_found') }}
                            </div>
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
                                        filename: "{{ __('dashboard.document_monthwise_filename') }}",
                                        headerCategory: "{{ __('dashboard.month') }}",
                                        headerValue: "{{ __('dashboard.document_label') }}"
                                    },
                                    svg: {
                                        filename: "{{ __('dashboard.document_monthwise_filename') }}"
                                    },
                                    png: {
                                        filename: "{{ __('dashboard.document_monthwise_filename') }}"
                                    }
                                }
                            },
                            events: {
                                dataPointSelection: function(event, chartContext, config) {
                                    let index = config.dataPointIndex;
                                    if (index < 0) return;
                                    let months = chartData.months || [];
                                    let count = chartData.series[0].data[index];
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
                            min: 0,
                            tickAmount: maxValue <= 5 ? maxValue : 6,
                            forceNiceScale: true,
                            opposite: window.isRtl,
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
                                formatter: val => val + "{{ __('dashboard.document_suffix') }}"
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


    var trainingCalender = null;

    function DisplayTrainingCalendar(company_id = "", location_id = "", unit_id = "", department_id = "",
        start_date = "", end_date = "") {

        var url = "{{ admin_url('trng/dashboard/TrainingCalendar') }}";

        $('#trainingCalender').html('');

        if (trainingCalender) {
            trainingCalender.destroy();
            trainingCalender = null;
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
                    $('#trainingCalender').html(`
                    <div class="d-flex justify-content-center align-items-center h-100 text-danger fw-bold">
                        {{ __('common.no_data_found') }}
                    </div>
                `);
                    return;
                }

                trainingCalender = new FullCalendar.Calendar(
                    document.getElementById('trainingCalender'), {
                        initialView: 'dayGridMonth',
                        height: 'auto', // 👈 KEY
                        expandRows: true, // fill available space
                        contentHeight: 'auto', // no internal scroll
                        aspectRatio: 1.8, // optional: controls height/width ratio
                        direction: getCalendarDirection(),
                        locale: getCalendarLocale(),
                        headerToolbar: window.isRtl ? {
                            right: 'prev,next today',
                            center: 'title',
                            left: ''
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

                            window.location.href = info.event.url;

                        }
                    }
                );

                trainingCalender.render();
            },
            error: function(xhr) {
                console.error("Calendar error:", xhr.responseText);
                $('#trainingCalender').html(
                    "<div class='text-danger fw-bold text-center'>{{ __('common.failed_load_data') }}</div>"
                );
            }
        });
    }

    var emergencyMonthChart = null;
    function DisplayEmergencyMonthCount(company_id = "", location_id = "", unit_id = "", department_id = "",
        start_date = "", end_date = "") {

        var url = "{{ admin_url('emergency/dashboard/EmergencyMonthCount') }}";

        // Clear container
        $('#emergencyMonth').html('');

        // Destroy old chart if exists
        if (emergencyMonthChart) {
            emergencyMonthChart.destroy();
            emergencyMonthChart = null;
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
                    $('#emergencyMonth').html(`
                    <div class="d-flex justify-content-center align-items-center h-100 text-danger fw-bold">
                        {{ __('common.no_data_found') }}
                    </div>
                `);
                    return;
                }

                let chartData = prepareMonthChartData(formattedData);

                emergencyMonthChart = new ApexCharts(
                    document.querySelector("#emergencyMonth"), {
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
                                        filename: "{{ __('dashboard.emergency_report_filename') }}",
                                        headerCategory: "{{ __('common.status') }}",
                                        headerValue: "{{ __('common.count') }}"
                                    },
                                    svg: {
                                        filename: "{{ __('dashboard.emergency_report_filename') }}"
                                    },
                                    png: {
                                        filename: "{{ __('dashboard.emergency_report_filename') }}"
                                    }
                                },
                            },
                            events: {
                                dataPointSelection: function(event, chartContext, config) {
                                    let index = config.dataPointIndex;
                                    if (index < 0) return;

                                    let months = chartData.months || [];
                                    let count = chartData.series[0].data[index];

                                    if (!months[index] || count === 0) return;

                                    let params = new URLSearchParams({
                                        dashboard_month: months[index],
                                        company: company_id,
                                        location: location_id,
                                        unit: unit_id,
                                        department: department_id,
                                        start_date: start_date,
                                        end_date: end_date,
                                    });

                                    window.location.href =
                                        "{{ admin_url('emergency/alert') }}?" +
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
                                formatter: val => val + "{{ __('dashboard.emergency_suffix') }}"
                            }
                        }
                    }
                );

                emergencyMonthChart.render();
            },
            error: function(xhr) {
                console.error("AJAX error:", xhr.responseText);
                $('#emergencyMonth').html(
                    "<div class='text-danger fw-bold text-center'>{{ __('common.failed_load_data') }}</div>"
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
                    $('#location_id').empty().append('<option value="">{{ __('dashboard.select_location_short') }}</option>');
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
            $('#location_id').empty().append('<option value="">{{ __('dashboard.select_location_short') }}</option>');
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
                    $('#unit_id').empty().append('<option value="">{{ __('dashboard.select_unit_short') }}</option>');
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
            $('#unit_id').empty().append('<option value="">{{ __('dashboard.select_unit_short') }}</option>');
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
                        '<option value="">{{ __('dashboard.select_department_short') }}</option>');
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
            $('#department_id').empty().append('<option value="">{{ __('dashboard.select_department_short') }}</option>');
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
        // All cards
        AdminDisplayDashboardCards(company_id, location_id, unit_id, department_id, start_date, end_date);
        ProjectDisplayDashboardCount(company_id, location_id, unit_id, department_id, start_date, end_date);
        DisplayProjectMonthCount(company_id, location_id, unit_id, department_id, start_date, end_date);
        DisplayhiraMonthwiseCount(company_id, location_id, unit_id, department_id, start_date, end_date);
        DisplayAuditPlanMonthCount(company_id, location_id, unit_id, start_date, end_date);
        DisplayInspectionMonthCount(company_id, location_id, unit_id, department_id, start_date, end_date);
        DisplayGeneralPermitMonthCount(company_id, location_id, unit_id, department_id, start_date, end_date);
        DisplayPolicyMonthCount(company_id, location_id, unit_id, department_id, start_date, end_date);
        DisplayStockMonthCount(company_id, location_id, unit_id, department_id, start_date, end_date);
        loadChemicalStockMonthChart(company_id, location_id, unit_id, department_id, start_date, end_date);
        DisplayWasteStokeMonthCount(company_id, location_id, unit_id, department_id, start_date, end_date);
        DisplayMeetingMonthCount(company_id, location_id, unit_id, department_id, start_date, end_date);
        DisplayMachineMonthCount(company_id, location_id, unit_id, start_date, end_date);
        DisplayLegalMonthCount(company_id, location_id, unit_id, department_id, start_date, end_date);
        DisplayDocMonthCount(company_id, location_id, unit_id, department_id, start_date, end_date);
        DisplayObservationMonthCount(company_id, location_id, unit_id, department_id, start_date, end_date);
        DisplayIncidentMonthCount(company_id, location_id, unit_id, department_id, start_date, end_date);
        DisplayTrainingCalendar(company_id, location_id, unit_id, department_id, start_date, end_date);
        DisplayEmergencyMonthCount(company_id, location_id, unit_id, department_id, start_date, end_date);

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
        let draft = 1;
        let form = $('<form>', {
            method: 'POST',
            action: url
        });
        form.append($('<input>', {
            type: 'hidden',
            name: '_token',
            value: "{{ csrf_token() }}"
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
        if (draft) {
            form.append($('<input>', {
                type: 'hidden',
                name: 'draft',
                value: draft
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
    $('.companycard').on('click', function() {
        cardRedirectUrl("{{ admin_url('company/list') }}");
    });
    $('.locationcard').on('click', function() {
        cardRedirectUrl("{{ admin_url('location/list') }}");
    });
    $('.unitcard').on('click', function() {
        cardRedirectUrl("{{ admin_url('unit/list') }}");
    });
    $('.departmentcard').on('click', function() {
        cardRedirectUrl("{{ admin_url('department/list') }}");
    });
    $('.employeecard').on('click', function() {
        cardRedirectUrl("{{ admin_url('employee/list') }}");
    });
    $('.contractorcard').on('click', function() {
        cardRedirectUrl("{{ admin_url('contractor/list') }}");
    });
    $('.auditplancard1').on('click', function() {
        cardRedirectUrl("{{ admin_url('audit/audit_plan/list') }}");
    });
    $('.inspectioncard').on('click', function() {
        cardRedirectUrl("{{ admin_url('monthly_inspection/list') }}");
    });
    $('.policycard').on('click', function() {
        cardRedirectUrl("{{ admin_url('policy/policylist') }}");
    });
    $('.stockcard').on('click', function() {
        cardRedirectUrl("{{ admin_url('safety/ppe/stock') }}");
    });
    $('.chemicalcard').on('click', function() {
        cardRedirectUrl("{{ admin_url('chemical/stock') }}");
    });
    $('.wastecard').on('click', function() {
        cardRedirectUrl("{{ admin_url('waste_management/disposal') }}");
    });
    $('.safetymeetingcard').on('click', function() {
        cardRedirectUrl("{{ admin_url('meeting/list') }}");
    });
    $('.machinerycard').on('click', function() {
        cardRedirectUrl("{{ admin_url('machinary/machine') }}");
    });
    $('.legalcard').on('click', function() {
        cardRedirectUrl("{{ admin_url('legal_compliance/list') }}");
    });
    $('.legalcard').on('click', function() {
        cardRedirectUrl("{{ admin_url('legal_compliance/list') }}");
    });
    $('.hiracard').on('click', function() {
        cardRedirectUrl("{{ admin_url('hira/list') }}");
    });
    $('.generalptwcard').on('click', function() {
        cardRedirectUrl("{{ admin_url('ptw/general_work_permit_list') }}");
    });
    $('.observation_total').on('click', function() {
        cardRedirectUrl("{{ admin_url('observation/list') }}");
    });
    $('.incident_status').on('click', function() {
        var url = "{{ admin_url('incident/reporting/list') }}";
        cardRedirectUrl(url);
    });
    $('.project_total').on('click', function() {
        cardRedirectUrl("{{ admin_url('project_management/project/list') }}");
    });

    $('.induction_total').on('click', function() {
        var url = "{{ admin_url('trng/hse/list') }}";
        cardRedirectUrl(url);
    });

    $('.vst_total').on('click', function() {
        var url = "{{ admin_url('trng/visitor/list') }}";
        cardRedirectUrl(url);
    });

    $('.trng_total').on('click', function() {
        var url = "{{ admin_url('trng/training/list') }}";
        cardRedirectUrl(url);
    });

    $('.tool_total').on('click', function() {
        var url = "{{ admin_url('trng/tool/list') }}";
        cardRedirectUrl(url);
    });
    $('.managedoc').on('click', function() {
        var url = "{{ admin_url('manage_document/list') }}";
        cardRedirectUrl(url);
    });
</script>
@endpush