@extends('admin.layouts.layout')
@section('title', 'View HIRA')
@section('pageurl', admin_url('ptw/hira_list'))
@section('content')

@php
$user_id = Auth::id();
$userRoleId = getUserRoleId($user_id);
$user_type=Auth::user()->role;
$role=Auth::user()->role;
$designation_id=Auth::user()->designation_id;

@endphp

<div class="main-content app-content">
    <div class="container-fluid">

        <!-- Breadcrumb -->
        <div class="card page-breadcrumb d-none d-sm-flex p-2 mb-3">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0 p-0">
                    <li class="breadcrumb-item">
                        <a href="{{ admin_url('home') }}"><i class="bx bx-home-alt"></i></a>
                    </li>
                    <li class="breadcrumb-item">PTW</li>
                    <li class="breadcrumb-item">Master</li>
                    <li class="breadcrumb-item"><a href="{{ admin_url('ptw/hira_list') }}">Hira</a></li>
                    <li class="breadcrumb-item active">HIRA View</li>
                </ol>
            </nav>
        </div>



        <div class="row">
            <div class="col">
                <div class="card mainCard">
                    <div class="card border-top border-0 border-4 border-primary">
                        <div class="card-body">

                            <!-- Header -->
                            <div class="card-header">
                                <div class="d-flex align-items-center">
                                    <h5 class="card-title mb-0">HIRA View</h5>
                                    <div class="ms-auto">
                                        <x-button-back href="{{ admin_url('ptw/hira_list') }}" />
                                    </div>
                                </div>
                            </div>

                            <!-- HIRA DETAILS -->
                            <div class="card p-3 mt-3">

                                <div class="container-bg p-9">
                                    <h5>HIRA Details</h5>
                                </div>

                                <div class="card-body p-0">
                                    <div class="table-responsive table-bordered">

                                        <table class="table" style="width:100%; margin-bottom:0;">
                                            <tbody>

                                                <tr>

                                                    <td style="width:20%; text-align:left;">
                                                        <b>Permit Type</b>
                                                    </td>

                                                    <td style="width:5%; text-align:center;">:</td>

                                                    <td style="width:25%; text-align:left;">
                                                        {{ ALL_PERMIT_DROP[$hira->permit] ?? '-' }}
                                                    </td>


                                                    <td style="width:20%; text-align:left;">
                                                        <b>HIRA No</b>
                                                    </td>

                                                    <td style="width:5%; text-align:center;">:</td>

                                                    <td style="width:25%; text-align:left;">
                                                        {{ $hira->hira ?? '-' }}
                                                    </td>

                                                </tr>


                                                <tr>

                                                    <td style="width:20%; text-align:left;">
                                                        <b>Description</b>
                                                    </td>

                                                    <td style="width:5%; text-align:center;">:</td>

                                                    <td colspan="4" style="text-align:left;">
                                                        {{ strip_tags($hira->desc) ?? '-' }}
                                                    </td>

                                                </tr>

                                            </tbody>
                                        </table>

                                    </div>
                                </div>

                            </div>

                            <!-- HIRA IMAGE / DOCUMENT -->
                            @if(!empty($hira->hira_image))
                            <div class="card p-3 mt-3">
                                <div class="container-bg p-9">
                                    <h5>HIRA Image / Document</h5>
                                </div>
                                <div class="card-body p-0">
                                    <div class="table-responsive table-bordered">
                                        <table class="table" style="width:100%; margin-bottom:0;">
                                            <tbody>
                                                <tr>
                                                    <td style="width:20%; text-align:left;">
                                                        <b>Attachment</b>
                                                    </td>
                                                    <td style="width:5%; text-align:center;">:</td>
                                                    <td style="width:75%; text-align:left;">
                                                        @php
                                                        $filePath = asset($hira->hira_image);
                                                        $ext = strtolower(pathinfo($hira->hira_image,
                                                        PATHINFO_EXTENSION));
                                                        @endphp
                                                        @if(in_array($ext, ['jpg','jpeg','png','gif','webp']))
                                                        <a data-fancybox="gallery" href="{{ $filePath }}">
                                                            <img src="{{ $filePath }}" class="img-thumbnail"
                                                                style="width:200px;height:150px;object-fit:cover;">
                                                        </a>
                                                        @elseif($ext == 'pdf')

                                                        <a href="{{ $filePath }}" target="_blank">
                                                            <i class="fa fa-file-pdf text-danger"
                                                                style="font-size:22px;"></i>
                                                            View PDF Document
                                                        </a>

                                                        @elseif(in_array($ext, ['xls','xlsx']))

                                                        <a href="{{ $filePath }}" target="_blank">
                                                            <i class="fa fa-file-excel text-success"
                                                                style="font-size:22px;"></i>
                                                            View Excel File
                                                        </a>

                                                        @elseif(in_array($ext, ['doc','docx']))

                                                        <a href="{{ $filePath }}" target="_blank">
                                                            <i class="fa fa-file-word text-primary"
                                                                style="font-size:22px;"></i>
                                                            View Word Document
                                                        </a>

                                                        @else

                                                        <a href="{{ $filePath }}" target="_blank">
                                                            <i class="fa fa-file"></i> View File
                                                        </a>

                                                        @endif

                                                    </td>

                                                </tr>

                                            </tbody>
                                        </table>

                                    </div>
                                </div>

                            </div>

                            @endif


                            <!-- HIRA APPROVAL LOG DETAILS -->
                            @if ($gethirafinalApproval->isNotEmpty())
                            <div class="card p-3">
                                <div class="container-bg p-9">
                                    <h5>HIRA Approval Log Details</h5>
                                </div>
                                <div class="card-body p-0">
                                    @foreach ($gethirafinalApproval as $finalapproval)

                                    <div class="table-responsive mb-3">

                                        <table class="table table-bordered approval-log-table">
                                            <tbody>

                                                {{-- STATUS + DATE --}}
                                                <tr>
                                                    <td style="width:20%; text-align:left;">
                                                        <b>Status</b>
                                                    </td>

                                                    <td style="width:5%" class="text-center">:</td>

                                                    <td style="width:25%; text-align:left;">
                                                        @if ($finalapproval->approval_type_id == 1)
                                                        <span class="badge bg-success">Approved</span>
                                                        @elseif ($finalapproval->approval_type_id == 2)
                                                        <span class="badge bg-danger">Rejected</span>
                                                        @endif
                                                    </td>

                                                    <td style="width:20%; text-align:left;">
                                                        <b>Date & Time</b>
                                                    </td>

                                                    <td style="width:5%" class="text-center">:</td>

                                                    <td style="width:25%; text-align:left;">
                                                        {{ $finalapproval->approver_report_dt ?
                                                        Displaydatetimeformat($finalapproval->approver_report_dt) : '-'
                                                        }}
                                                    </td>
                                                </tr>


                                                {{-- ACTION BY --}}
                                                <tr>

                                                    <td style="width:20%; text-align:left;">
                                                        <b>Action By</b>
                                                    </td>

                                                    <td class="text-center">:</td>

                                                    <td style="width:25%; text-align:left;">
                                                        {{ getUsername($finalapproval->approver_login_id) ?? '-' }}
                                                    </td>

                                                    <td style="width:20%; text-align:left;">
                                                        <b>Approver Role</b>
                                                    </td>

                                                    <td class="text-center">:</td>

                                                    <td style="width:25%; text-align:left;">
                                                        {{ getRoleName($finalapproval->approver_role_id) ?? '-' }}
                                                    </td>

                                                </tr>


                                                {{-- APPROVE / REJECT REASON --}}
                                                <tr>

                                                    <td style="width:20%; text-align:left;">
                                                        <b>
                                                            @if ($finalapproval->approval_type_id == 1)
                                                            Approved Reason
                                                            @elseif ($finalapproval->approval_type_id == 2)
                                                            Rejected Reason
                                                            @endif
                                                        </b>
                                                    </td>

                                                    <td class="text-center">:</td>

                                                    <td colspan="4" style="text-align:left;">
                                                        @if ($finalapproval->approval_type_id == 1)
                                                        {{ $finalapproval->fk_approver_app_desc ?? '-' }}
                                                        @elseif ($finalapproval->approval_type_id == 2)
                                                        {{ $finalapproval->fk_approver_rej_desc ?? '-' }}
                                                        @endif
                                                    </td>

                                                </tr>

                                            </tbody>
                                        </table>

                                    </div>

                                    @endforeach

                                </div>

                            </div>

                            @endif


                            <form method="POST" action="{{ admin_url('ptw/hira/approve') }}">
                                @csrf

                                <!-- HIRA APPROVAL -->
                                @if (
                                (isAdmin()
                                || in_array($user_type, PTWMASTPERMIS['view_ad'])
                                || in_array($user_type, PTWMASTPERMIS['approve']))
                                && $hira->approve_status == 0
                                )
                                <div class="card p-3 mt-3">
                                    <div class="container-bg p-9">
                                        <b>HIRA APPROVAL</b>
                                    </div>

                                    <div class="card-body">
                                        <div class="row">

                                            <div class="col-md-4">
                                                <label>Name</label>
                                                <input type="text" class="form-control"
                                                    value="{{ getUsername($user_id) }}" readonly>
                                            </div>

                                            <div class="col-md-4">
                                                <label>Designation</label>
                                                <input type="text" class="form-control"
                                                    value="{{ getDesignationname(getEmployeedesignationid($user_id)) }}"
                                                    readonly>
                                            </div>

                                            <div class="col-md-4">
                                                <label>Date and Time</label>
                                                <input type="text" class="form-control"
                                                    value="{{ Displaydatetimeformat(now()) }}" readonly>
                                            </div>

                                            <div class="col-md-12 mt-3">
                                                <label>Reason <span class="text-danger">*</span></label>
                                                <textarea name="ptw_hsse_es_type_id" class="form-control" rows="4"
                                                    required placeholder="Enter approval / rejection reason"></textarea>
                                            </div>
                                        </div>

                                        <!-- Hidden -->
                                        <input type="hidden" name="hira_id" value="{{ $hira->id }}">
                                        <input type="hidden" name="approver_login_id" value="{{ $user_id }}">
                                        <input type="hidden" name="approver_role_id" value="{{ $role }}">
                                        <input type="hidden" name="approver_des_id" value="{{ $designation_id }}">

                                        <input type="hidden" name="aisi_login_id"
                                            value="{{ $hira->ptw_reporter_id }}" />
                                        <input type="hidden" name="aisi_role_id"
                                            value="{{ $hira->ptw_reporter_type_id }}" />
                                        <input type="hidden" name="aisi_des_id"
                                            value="{{ $hira->ptw_reporter_desg_id }}" />
                                        <input type="hidden" name="aisi_report_dt"
                                            value="<?php echo date('Y-m-d H:i:s'); ?>" />


                                        <div class="text-center mt-4">
                                            <button type="submit" name="approve" value="Approve"
                                                class="btn btn-success me-2">
                                                Approve
                                            </button>
                                            <button type="submit" name="reject" value="Reject" class="btn btn-danger">
                                                Reject
                                            </button>
                                        </div>
                                    </div>
                                </div>
                                @endif



                        </div>
                    </div>
                </div>
            </div>
        </div>
        </form>

    </div>
</div>
@endsection