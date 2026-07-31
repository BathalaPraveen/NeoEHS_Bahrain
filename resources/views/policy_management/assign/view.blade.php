@extends('admin.layouts.layout')
@section('title', __('policy.view_assign_policy_details'))
@section('pageurl', admin_url('policy/assignpolicy/view'))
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
                            <li class="breadcrumb-item">Policy Management</li>
                            <li class="breadcrumb-item"><a href="{{ admin_url('policy/assignpolicy') }}"
                                    class="">Assign Policy</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Assign Policy View</li>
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
                                            <h5 class="card-title">View Assign Policy Details</h5>
                                        </div>
                                        <div class="ms-auto">
                                            <x-button-back href="{{ admin_url('policy/assignpolicy') }}"></x-button-back>
                                        </div>
                                    </div>
                                </div>
                                <hr />
                                <div class="card">
                                    <div class="card-body ">
                                        <div class="row">
                                            <div class="col-12">
                                                <div class="card p-3">
                                                    <div class="container-bg p-9">
                                                        <b>Operating Management Details</b>
                                                    </div>
                                                    <div class="card-body p-0">
                                                        <div class="table-responsive table-bordered">
                                                            <table class="table" style="width: 100%; margin-bottom: 0;">
                                                                <tbody>
                                                                    <tr>
                                                                        <td style="width: 20%; text-align: left;">
                                                                            <b>Company Name</b>
                                                                        </td>
                                                                        <td style="width: 5%; text-align: center;">:</td>
                                                                        <td style="width: 25%; text-align: left;">
                                                                            {{ getCompanyname(isset($AssignPolicyData->company_id) ? $AssignPolicyData->company_id : '-') }}
                                                                        </td>
                                                                        <td style="width: 20%; text-align: left;">
                                                                            <b>Location Name</b>
                                                                        </td>
                                                                        <td style="width: 5%; text-align: center;">:</td>
                                                                        <td style="width: 25%; text-align: left;">
                                                                            {{ getLocationname(isset($AssignPolicyData->location_id) ? $AssignPolicyData->location_id : '-') }}
                                                                        </td>
                                                                    </tr>
                                                                    <tr>
                                                                        <td style="width: 20%; text-align: left;"><b>Unit
                                                                                Name</b></td>
                                                                        <td style="width: 5%; text-align: center;">:</td>
                                                                        <td style="width: 25%; text-align: left;">
                                                                            {{ getUnitname(isset($AssignPolicyData->unit_id) ? $AssignPolicyData->unit_id : '-') }}
                                                                        <td style="width: 20%; text-align: left;">
                                                                            <b>Department Name</b>
                                                                        </td>
                                                                        <td style="width: 5%; text-align: center;">:</td>
                                                                        <td style="width: 25%; text-align: left;">
                                                                            {{ getDepartment(isset($AssignPolicyData->department_id) ? $AssignPolicyData->department_id : '-') }}
                                                                    </tr>
                                                                </tbody>
                                                            </table>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-12">
                                                <div class="card p-3">
                                                    <div class="container-bg p-9">
                                                        <b>Assign Policy Details</b>
                                                    </div>
                                                    <input type="hidden" name="mainid" id="mainid" value="{{ $AssignPolicyData->id }}">
                                                    <div class="card-body p-0">
                                                        <div class="table-responsive table-bordered">
                                                            <table class="table" style="width: 100%; margin-bottom: 0;">
                                                                <tbody>
                                                                    <tr>
                                                                        <td style="width: 20%; text-align: left;">
                                                                            <b>Policy Name</b>
                                                                        </td>
                                                                        <td style="width: 5%; text-align: center;">:</td>
                                                                        <td style="width: 25%; text-align: left;">
                                                                            {{ getpolname($AssignPolicyData->policy_name) }}
                                                                        </td>
                                                                        <td style="width: 20%; text-align: left;">
                                                                            <b>Policy Category</b>
                                                                        </td>
                                                                        <td style="width: 5%; text-align: center;">:</td>
                                                                        <td style="width: 25%; text-align: left;">
                                                                            {{ getpolcat($AssignPolicyData->policy_cat )?: '-' }}
                                                                        </td>
                                                                    </tr>
                                                                    <tr>
                                                                        <td style="width: 20%; text-align: left;">
                                                                            <b>Policy Type</b>
                                                                        </td>
                                                                        <td style="width: 5%; text-align: center;">:</td>
                                                                        <td style="width: 25%; text-align: left;">
                                                                            {{ getpolicytype($AssignPolicyData->policy_type) ?: '-' }}
                                                                        </td>
                                                                        <td style="width: 20%; text-align: left;"> <b>Start Dtae
                                                                                </b></td>
                                                                        <td style="width: 5%; text-align: center;">:</td>
                                                                        <td style="width: 25%; text-align: left;">
                                                                            {{ Displaydateformat($AssignPolicyData->start_date) ?: '-' }}
                                                                    </tr>
                                                                    <tr>
                                                                        <td style="width: 20%; text-align: left;">
                                                                            <b>End Date</b>
                                                                        </td>
                                                                        <td style="width: 5%; text-align: center;">:</td>
                                                                        <td style="width: 25%; text-align: left;"
                                                                            colspan="4">
                                                                            {{ Displaydateformat($AssignPolicyData->end_date) ?: '-' }}
                                                                    </tr>
                                                                    <tr>
                                                                        <td style="width: 20%; text-align: left;">
                                                                            <b>Department List</b>
                                                                        </td>
                                                                        <td style="width: 5%; text-align: center;">:</td>
                                                                        <td style="width: 25%; text-align: left;"
                                                                            colspan="4">
                                                                             {{ implode(', ', array_map(fn($id) => getDepartment($id), explode(',', $AssignPolicyData->departments))) }}
                                                                    </tr>
                                                                    <tr>
                                                                        <td style="width: 20%; text-align: left;">
                                                                            <b>Employee List</b>
                                                                        </td>
                                                                        <td style="width: 5%; text-align: center;">:</td>
                                                                        <td style="width: 25%; text-align: left;"
                                                                            colspan="4">
                                                                        {{ implode(', ', array_map(fn($id) => getUsername($id), explode(',', $AssignPolicyData->employees))) }}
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
        </div>
    </div>
@stop
