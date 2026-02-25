@extends('admin.layouts.layout')
@section('title', 'View HIRA')
@section('content')

@php
$user_id = Auth::id();
$userRoleId = getUserRoleId($user_id);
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
                    <li class="breadcrumb-item">PTW Management</li>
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
                                    <b>HIRA DETAILS</b>
                                </div>

                                <div class="card-body p-0">
                                    <div class="table-responsive table-bordered">
                                        <table class="table" style="width:100%; margin-bottom:0;">
                                            <tbody>
                                                <tr>
                                                    <td width="20%"><b>Permit Type</b></td>
                                                    <td width="5%" class="text-center">:</td>
                                                    <td width="25%">
                                                        {{ ALL_PERMIT_DROP[$hira->permit] ?? '-' }}
                                                    </td>

                                                    <td width="20%"><b>HIRA No</b></td>
                                                    <td width="5%" class="text-center">:</td>
                                                    <td width="25%">
                                                        {{ $hira->hira ?? '-' }}
                                                    </td>
                                                </tr>

                                                <tr>
                                                    <td><b>Description</b></td>
                                                    <td class="text-center">:</td>
                                                    <td colspan="4">
                                                        {{ strip_tags($hira->desc) }}
                                                    </td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>

                            <!-- IMAGE / DOCUMENT -->
                            @if(!empty($hira->hira_image))
                            <div class="card p-3 mt-3">
                                <div class="container-bg p-9">
                                    <b>HIRA Image / Document</b>
                                </div>

                                <div class="row mt-2">
                                    <div class="col-md-3">
                                        @php
                                        $filePath = asset($hira->hira_image);
                                        $ext = pathinfo($hira->hira_image, PATHINFO_EXTENSION);
                                        @endphp

                                        @if(in_array(strtolower($ext), ['jpg','jpeg','png','gif','webp']))
                                        <a data-fancybox="gallery" href="{{ $filePath }}">
                                            <img src="{{ $filePath }}"
                                                class="img-thumbnail"
                                                style="width:200px;height:150px;object-fit:cover;">
                                        </a>
                                        @else
                                        <a href="{{ $filePath }}" target="_blank">
                                            <i class="fa fa-file-pdf text-danger"></i> View Document
                                        </a>
                                        @endif
                                    </div>
                                </div>
                            </div>
                            @endif


                            <!-- HIRA APPROVAL LOG DETAILS -->
                            @if ($gethirafinalApproval->isNotEmpty())
                            <div class="card p-3">
                                <div class="container-bg p-9">
                                    <b>HIRA Approval Log Details</b>
                                </div>

                                @foreach ($gethirafinalApproval as $finalapproval)
                                <div class="card-body p-0 {{ $loop->first ? '' : 'mt-2' }}">
                                    <div class="table-responsive table-bordered">
                                        <table class="table mb-0" style="width:100%;">
                                            <tbody>

                                                <!-- STATUS -->
                                                <tr>
                                                    <td width="20%"><b>Status</b></td>
                                                    <td width="5%" class="text-center">:</td>
                                                    <td width="25%">
                                                        @if ($finalapproval->approval_type_id == 1)
                                                        <span class="badge bg-success">Approved</span>
                                                        @else
                                                        <span class="badge bg-danger">Rejected</span>
                                                        @endif
                                                    </td>

                                                    <td width="20%"><b>Approved / Rejected Date & Time</b></td>
                                                    <td width="5%" class="text-center">:</td>
                                                    <td width="25%">
                                                        {{ Displaydatetimeformat($finalapproval->approver_report_dt) }}
                                                    </td>
                                                </tr>

                                                <!-- APPROVER -->
                                                <tr>
                                                    <td><b>Approved / Rejected By</b></td>
                                                    <td class="text-center">:</td>
                                                    <td>
                                                        {{ getUsername($finalapproval->approver_login_id) }}
                                                    </td>

                                                    <td><b>Approver Role</b></td>
                                                    <td class="text-center">:</td>
                                                    <td>
                                                        {{ getRoleName($finalapproval->approver_role_id) ?? '-' }}
                                                    </td>
                                                </tr>

                                                <!-- APPROVE REASON -->
                                                @if ($finalapproval->approval_type_id == 1)
                                                <tr>
                                                    <td><b>Approved Reason</b></td>
                                                    <td class="text-center">:</td>
                                                    <td colspan="4">
                                                        {{ $finalapproval->fk_approver_app_desc }}
                                                    </td>
                                                </tr>
                                                @endif

                                                <!-- REJECT REASON -->
                                                @if ($finalapproval->approval_type_id == 2)
                                                <tr>
                                                    <td><b>Rejected Reason</b></td>
                                                    <td class="text-center">:</td>
                                                    <td colspan="4">
                                                        {{ $finalapproval->fk_approver_rej_desc }}
                                                    </td>
                                                </tr>
                                                @endif

                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                                @endforeach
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
                                                <input type="text"
                                                    class="form-control"
                                                    value="{{ getUsername($user_id) }}"
                                                    readonly>
                                            </div>

                                            <div class="col-md-4">
                                                <label>Designation</label>
                                                <input type="text"
                                                    class="form-control"
                                                    value="{{ getDesignationname(getEmployeedesignationid($user_id)) }}"
                                                    readonly>
                                            </div>

                                            <div class="col-md-4">
                                                <label>Date and Time</label>
                                                <input type="text"
                                                    class="form-control"
                                                    value="{{ Displaydatetimeformat(now()) }}"
                                                    readonly>
                                            </div>

                                            <div class="col-md-12 mt-3">
                                                <label>Reason <span class="text-danger">*</span></label>
                                                <textarea name="ptw_hsse_es_type_id"
                                                    class="form-control"
                                                    rows="4"
                                                    required
                                                    placeholder="Enter approval / rejection reason"></textarea>
                                            </div>
                                        </div>

                                        <!-- Hidden -->
                                        <input type="hidden" name="hira_id" value="{{ $hira->id }}">
                                        <input type="hidden" name="approver_login_id" value="{{ $user_id }}">
                                        <input type="hidden" name="approver_role_id" value="{{ $role }}">
                                        <input type="hidden" name="approver_des_id" value="{{ $designation_id }}">

                                        <input type="hidden" name="aisi_login_id" value="{{ $hira->ptw_reporter_id }}" />
                                        <input type="hidden" name="aisi_role_id" value="{{ $hira->ptw_reporter_type_id }}" />
                                        <input type="hidden" name="aisi_des_id" value="{{ $hira->ptw_reporter_desg_id }}" />
                                        <input type="hidden" name="aisi_report_dt" value="<?php echo date('Y-m-d H:i:s'); ?>" />


                                        <div class="text-center mt-4">
                                            <button type="submit" name="approve" value="Approve" class="btn btn-success me-2">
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