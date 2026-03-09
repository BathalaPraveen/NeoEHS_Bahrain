@extends('admin.layouts.layout')
@section('title', 'Assign Task')
@section('pageurl', admin_url('project_management/project/list'))
@push('style')
    <style>
        .table td {
            border: 1px solid #ccc;
            padding: 8px;
            text-align: center;
        }

        #obs_assigner_target_date:disabled,
        #fk_obs_so_datetime:disabled {
            background-color: #e9ecef !important;
            color: #495057;
            opacity: 1;
        }

        span#useeafterfix\[\]-error {
            padding: 86px;
        }

        .btn-info,
        .btn-success,
        .btn-danger {
            border-radius: 7px;
            color: white;
        }

        .btn-success {
            background-color: rgb(40, 167, 69);
        }

        .btn-success:hover,
        .btn-success:focus {
            background-color: rgb(40, 167, 69);
        }

        .btn-danger {
            background-color: rgb(220, 53, 69);
        }

        .btn-danger:hover,
        .btn-danger:focus {
            background-color: rgb(220, 53, 69);
        }
    </style>
@endpush
@section('content')
    <div class="main-content app-content">
        <div class="container-fluid">
            <!--breadcrumb-->
            <div class="card page-breadcrumb d-none d-sm-flex p-2 mb-3">
                <div class="">
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb mb-0 p-0">
                            <li class="breadcrumb-item">
                                <a href="{{ admin_url('home') }}"><i class="bx bx-home-alt"></i></a>
                            </li>
                            <li class="breadcrumb-item" aria-current="page">Project Management</li>
                            <li class="breadcrumb-item" aria-current="page"><a href="{{ admin_url('project_management/project/list') }}">Project List</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Assign Task</li>
                        </ol>
                    </nav>
                </div>

            </div>
            <div class="row">
                <div class="col">
                    <div class="card mainCard">
                        <div class="card border-top border-0 border-4 border-primary">

                            <div class="card-body">
                                <div class="card-header">
                                    <div class="d-lg-flex align-items-center gap-3">

                                        <div class="position-relative">
                                            <h5 class="card-title">Assign Task</h5>
                                        </div>
                                        <div class="ms-auto">
                                            <x-button-back
                                                href="{{ admin_url('project_management/project/list') }}"></x-button-back>
                                        </div>
                                    </div>
                                </div>
                                <hr />
                                <div class="col-12">
                                    <div class="card p-3">
                                        <div class="container-bg p-9">
                                            <h5>Project - Basic
                                                Details</h5>
                                        </div>
                                        <div class="card-body p-0">
                                            <div class="table-responsive table-bordered">
                                                <div class="table-responsive">
                                                    <table class="table " style="width: 100%; margin-bottom: 0;">
                                                        <tbody>
                                                            <tr>
                                                                <td style="width: 20%; text-align: left;"><b>Project
                                                                        ID</b>
                                                                </td>
                                                                <td style="width: 5%; text-align: center;">:</td>
                                                                <td style="width: 25%; text-align: left;">
                                                                    {{ $ProjectData->project_unique_id }}
                                                                </td>
                                                                <td style="width: 20%; text-align: left;"><b>Reporter
                                                                        Name</b>
                                                                </td>
                                                                <td style="width: 5%; text-align: center;">:</td>
                                                                <td style="width: 25%; text-align: left;">
                                                                    {{ getUsername($ProjectData->reporter_id) }}
                                                                </td>
                                                            </tr>
                                                            <tr>
                                                                <td style="width: 20%; text-align: left;"><b>Reporter's
                                                                        Designation</b>
                                                                </td>
                                                                <td style="width: 5%; text-align: center;">:</td>
                                                                <td style="width: 25%; text-align: left;">
                                                                    {{ getDesignationname($ProjectData->designation) }}
                                                                </td>
                                                                <td style="width: 20%; text-align: left;"><b>Created
                                                                        Date
                                                                        and Time
                                                                    </b></td>
                                                                <td style="width: 5%; text-align: center;">:</td>
                                                                <td style="width: 25%; text-align: left;">
                                                                    {{ Displaydatetimeformat($ProjectData->created_date_time) }}
                                                                </td>
                                                            </tr>
                                                            <tr>
                                                                <td style="width: 20%; text-align: left;">
                                                                    <b>{{ __('common.company_name') }}</b>
                                                                </td>
                                                                <td style="width: 5%; text-align: center;">:</td>
                                                                <td style="width: 25%; text-align: left;">
                                                                    {{ getCompanyname(isset($ProjectData->company_id) ? $ProjectData->company_id : '-') }}
                                                                </td>
                                                                <td style="width: 20%; text-align: left;">
                                                                    <b>{{ __('common.loc_name') }}</b>
                                                                </td>
                                                                <td style="width: 5%; text-align: center;">:</td>
                                                                <td style="width: 25%; text-align: left;">
                                                                    {{ getLocationname(isset($ProjectData->location_id) ? $ProjectData->location_id : '-') }}
                                                                </td>
                                                            </tr>
                                                            <tr>
                                                                <td style="width: 20%; text-align: left;">
                                                                    <b>{{ __('common.unit_name') }}</b>
                                                                </td>
                                                                <td style="width: 5%; text-align: center;">:</td>
                                                                <td style="width: 25%; text-align: left;">
                                                                    {{ getUnitname(isset($ProjectData->plant_id) ? $ProjectData->plant_id : '-') }}
                                                                </td>
                                                                <td style="width: 20%; text-align: left;">
                                                                    <b>{{ __('common.dept_name') }}</b>
                                                                </td>
                                                                <td style="width: 5%; text-align: center;">:</td>
                                                                <td style="width: 25%; text-align: left;">
                                                                    {{ getDepartment(isset($ProjectData->department) ? $ProjectData->department : '-') }}
                                                                </td>
                                                            </tr>
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div>

                                        </div>
                                    </div>
                                    <div class="card p-3">
                                        <div class="container-bg p-9">
                                            <h5>Project
                                                Details</h5>
                                        </div>
                                        <div class="card-body p-0">
                                            <div class="table-responsive table-bordered">
                                                <div class="table-responsive">
                                                    <table class="table " style="width: 100%; margin-bottom: 0;">
                                                        <tbody>
                                                            <tr>
                                                                <td style="width: 20%; text-align: left;"><b>Department
                                                                        List</b>
                                                                </td>
                                                                <td style="width: 5%; text-align: center;">:</td>
                                                                <td style="width: 25%; text-align: left;">
                                                                    {{ implode(', ', array_map(fn($id) => getDepartment($id), explode(',', $ProjectData->department_groups))) }}
                                                                </td>
                                                                <td style="width: 20%; text-align: left;"><b>Employee
                                                                        List</b>
                                                                </td>
                                                                <td style="width: 5%; text-align: center;">:</td>
                                                                <td style="width: 25%; text-align: left;">
                                                                    {{ implode(', ', array_map(fn($id) => getUsername($id), explode(',', $ProjectData->team_members))) }}
                                                                </td>
                                                            </tr>
                                                            <tr>
                                                                <td style="width: 20%; text-align: left;"><b>Start
                                                                        Date</b>
                                                                </td>
                                                                <td style="width: 5%; text-align: center;">:</td>
                                                                <td style="width: 25%; text-align: left;">
                                                                    {{ Displaydateformat($ProjectData->sdate) }}
                                                                </td>
                                                                <td style="width: 20%; text-align: left;"><b>End
                                                                        Date</b>
                                                                </td>
                                                                <td style="width: 5%; text-align: center;">:</td>
                                                                <td style="width: 25%; text-align: left;">
                                                                    {{ Displaydateformat($ProjectData->edate) }}
                                                                </td>
                                                            </tr>
                                                            <tr>
                                                                <td style="width: 20%; text-align: left;"><b>Project
                                                                        Description</b>
                                                                </td>
                                                                <td style="width: 5%; text-align: center;">:</td>
                                                                <td colspan="4" style="width: 25%; text-align: left;">
                                                                    {!! $ProjectData->project_description !!}
                                                                </td>
                                                            </tr>
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="card p-3">
                                        <div class="container-bg p-9">
                                            <h5>Acknowldge Details</h5>
                                        </div>
                                        <div class="card-body">
                                            <div class="row viewpage">
                                                <div class="table-responsive table-bordered">
                                                    <table class="table table-striped  second-table">
                                                        <thead>
                                                            <tr>
                                                                <th
                                                                    style="width: 20%; text-align: center; border: 1px solid #ccc;">
                                                                    S.No</th>
                                                                <th
                                                                    style="width: 20%; text-align: center; border: 1px solid #ccc;">
                                                                    Employee Id</th>
                                                                <th
                                                                    style="width: 20%; text-align: center; border: 1px solid #ccc;">
                                                                    Employee Name</th>
                                                                <th
                                                                    style="width: 20%; text-align: center; border: 1px solid #ccc;">
                                                                    Acknowledge Status</th>

                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            @php
                                                            @endphp
                                                            @if (!empty($attendanceData['data']) &&
                                                            count($attendanceData['data']) > 0)
                                                            @foreach ($attendanceData['data'] as $index => $data)
                                                            <tr>
                                                                <td>{{ intval($index) + 1 }}</td>
                                                                <td>{{ $data->emp_id }}</td>
                                                                <td>{{ $data->emp_name }}</td>
                                                                <td>
                                                                    @php
                                                                    if ($data->acknowledge_status === 'P') {
                                                                    $statusClass = 'bg-warning';
                                                                    $statusText = 'Pending';
                                                                    } elseif (
                                                                    $data->acknowledge_status === 'Y'
                                                                    ) {
                                                                    $statusClass = 'bg-success';
                                                                    $statusText = 'Acknowledged';
                                                                    } else {
                                                                    $statusClass = 'bg-danger';
                                                                    $statusText = 'Rejected';
                                                                    }
                                                                    @endphp
                                                                    <span
                                                                        class="{{ $statusClass }} px-3 py-1 rounded"><b>{{
                                                                            $statusText }}</b></span>
                                                                </td>

                                                            </tr>
                                                            @endforeach
                                                            @else
                                                            <tr>
                                                                <td colspan="5" class="text-center">No records found.
                                                                </td>
                                                            </tr>
                                                            @endif
                                                        </tbody>
                                                    </table>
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
        </div>
    </div>
@stop
