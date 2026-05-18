@extends('admin.layouts.layout')
@section('title', 'View Assign Document')
@section('pageurl', admin_url('assign_document/list'))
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
                            <li class="breadcrumb-item">Document Management</li>
                            <li class="breadcrumb-item"><a href="{{ admin_url('assign_document/list') }}"
                                    class="">Assign Document</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Assign Document view</li>
                        </ol>
                    </nav>
                </div>
            </div>
            <!--end breadcrumb-->
            <div class="row">
                <div class="col">
                    <div class="card mainCard">
                        <div class="card border-top border-0 border-4 border-primary">
                            <div class="card-body">
                                <div class="card-header">
                                    <div class="d-lg-flex align-items-center gap-3">
                                        <div class="position-relative">
                                            <h5 class="card-title">Assign Document View</h5>
                                        </div>
                                        <div class="ms-auto">
                                            <x-button-back href="{{ admin_url('assign_document/list') }}"></x-button-back>
                                        </div>
                                    </div>
                                </div>
                                <hr />
                                <form method="POST" id="observationView" action="" enctype="multipart/form-data">
                                    @csrf
                                    <div class="row">
                                        <div class="col-12">
                                            <div class="card p-3">
                                                <div class="container-bg p-9">
                                                    <b>Basic Details</b>
                                                </div>
                                                <div class="card-body p-0">
                                                    <div class="table-responsive table-bordered">
                                                        <table class="table " style="width: 100%; margin-bottom: 0;">
                                                            <tbody>
                                                                <tr>
                                                                    <td style="width: 20%; text-align: left;"><b>Document
                                                                            ID</b></td>
                                                                    <td style="width: 5%; text-align: center;">:</td>
                                                                    <td style="width: 25%; text-align: left;">
                                                                        {{ $asigndocdata->doc_assign_id }}
                                                                    </td>
                                                                    <td style="width: 20%; text-align: left;"><b>Reporter
                                                                            Name</b></td>
                                                                    <td style="width: 5%; text-align: center;">:</td>
                                                                    <td style="width: 25%; text-align: left;">
                                                                        {{ getUsername($asigndocdata->doc_assign_reporter_id) }}
                                                                        <input type="hidden" id="supperviser_reporter_id"
                                                                            name="supperviser_reporter_id"
                                                                            value="{{ $asigndocdata->doc_assign_reporter_id }}">
                                                                    </td>
                                                                </tr>
                                                                <tr>
                                                                    <td style="width: 20%; text-align: left;"><b>Reporter's
                                                                            Designation</b></td>
                                                                    <td style="width: 5%; text-align: center;">:</td>
                                                                    <td style="width: 25%; text-align: left;">
                                                                        {{ getDesignationname($asigndocdata->doc_assign_reporter_desg_id) }}
                                                                        <input type="hidden" id="fk_obs_supervisor_des_id"
                                                                            name="fk_obs_supervisor_des_id"
                                                                            value="{{ $asigndocdata->doc_assign_reporter_desg_id }}">
                                                                    </td>
                                                                    <td style="width: 20%; text-align: left;"><b>Reported
                                                                            Date and Time</b></td>
                                                                    <td style="width: 5%; text-align: center;">:</td>
                                                                    <td style="width: 25%; text-align: left;">
                                                                        {{ Displaydatetimeformat($asigndocdata->doc_assign_report_datetime) }}
                                                                    </td>
                                                                </tr>
                                                                <tr>
                                                                    <td style="width: 20%; text-align: left;">
                                                                        <b>{{ __('common.loc_name') }}</b>
                                                                    </td>
                                                                    <td style="width: 5%; text-align: center;">:</td>
                                                                    <td style="width: 25%; text-align: left;">
                                                                        {{ getUnitname(isset($asigndocdata->doc_assign_plant_id) ? $asigndocdata->doc_assign_plant_id : '-') }}
                                                                    </td>
                                                                    <td style="width: 20%; text-align: left;">
                                                                        <b>{{ __('common.unit_name') }}</b>
                                                                    </td>
                                                                    <td style="width: 5%; text-align: center;">:</td>
                                                                    <td style="width: 25%; text-align: left;">
                                                                        {{ getLocationname(isset($asigndocdata->doc_assign_spec_loc_id) ? $asigndocdata->doc_assign_spec_loc_id : '-') }}
                                                                    </td>
                                                                </tr>
                                                                <tr>
                                                                    <td style="width: 20%; text-align: left;">
                                                                        <b>{{ __('common.dept_name') }}</b>
                                                                    </td>
                                                                    <td style="width: 5%; text-align: center;">:</td>
                                                                    <td style="width: 25%; text-align: left;">
                                                                        {{ getDepartment(isset($asigndocdata->doc_assign_dept_id) ? $asigndocdata->doc_assign_dept_id : '-') }}
                                                                    </td>
                                                                    <td style="width: 20%; text-align: left;"><b>Document
                                                                            Name
                                                                        </b></td>
                                                                    <td style="width: 5%; text-align: center;">:</td>
                                                                    <td style="width: 25%; text-align: left;">
                                                                        {{ $document_name ?? '' }}
                                                                    </td>
                                                                </tr>
                                                                {{-- @dd($document_type); --}}
                                                                <tr>
                                                                    <td style="width: 20%; text-align: left;"><b>Document
                                                                            Type</b></td>
                                                                    <td style="width: 5%; text-align: center;">:</td>
                                                                    <td style="width: 25%; text-align: left;">
                                                                        {{ $document_type ?? '' }}
                                                                    </td>
                                                                    <td style="width: 20%; text-align: left;"><b>Document
                                                                            Effective start Date</b></td>
                                                                    <td style="width: 5%; text-align: center;">:</td>
                                                                    <td style="width: 25%; text-align: left;">
                                                                        {{ $asigndocdata->doc_assign_start_date ? Displaydateformat($asigndocdata->doc_assign_start_date) : '' }}
                                                                    </td>
                                                                </tr>
                                                                <tr>
                                                                    <td style="width: 20%; text-align: left;"><b>Document
                                                                            Effective End Date
                                                                        </b></td>
                                                                    <td style="width: 5%; text-align: center;">:</td>
                                                                    <td style="width: 25%; text-align: left;">
                                                                        {{ $asigndocdata->doc_assign_end_date ? Displaydateformat($asigndocdata->doc_assign_end_date) : '' }}
                                                                    <td style="width: 20%; text-align: left;"><b>Assign
                                                                            Employee</b></td>
                                                                    <td style="width: 5%; text-align: center;">:</td>
                                                                    <td style="width: 25%; text-align: left;">
                                                                        {{ $employees->pluck('emp_name')->implode(', ') }}
                                                                    </td>
                                                                </tr>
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
