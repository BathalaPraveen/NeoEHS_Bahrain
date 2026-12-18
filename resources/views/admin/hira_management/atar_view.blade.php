@extends('admin.layouts.layout')
@section('title', __('hira.view_hira_atar'))
@section('pageurl', admin_url('hira_atar/list'))
@push('style')
    <style>
        .table td {
            border: 1px solid #ccc;
            padding: 8px;
            text-align: center;
        }
        #atar_assigner_target_date:disabled,
        #fk_atar_so_datetime:disabled {
            background-color: #e9ecef !important;
            color: #495057;
            opacity: 1;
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
                            <li class="breadcrumb-item">{{ __('hira.atar_management') }}</li>
                            <li class="breadcrumb-item"><a href="{{ admin_url('hira_atar/list') }}"
                                    class="">{{ __('hira.atar_hira_management_list') }}</a></li>
                            <li class="breadcrumb-item active" aria-current="page">{{ __('common.view') }}</li>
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
                                            <h5 class="card-title">{{ __('hira.atar_hira_management_view') }}</h5>
                                        </div>
                                        <div class="ms-auto">
                                            <x-button-back href="{{ admin_url('hira_atar/list') }}"></x-button-back>
                                        </div>
                                    </div>
                                </div>
                                <div class="card">
                                    <div class="card-body ">
                                        @php
                                            $Permission = PERMIS;
                                            $hiraPerm = $hira_permission ?? HIRA_PER;
                                            $user_id = Auth::id();
                                            $userRoleId = $userRoleId ?? getUserRoleId($user_id);
                                            $isSupAdmin = !empty(array_intersect($userRoleId, (array)($hiraPerm['view_supadmin'] ?? [])));
                                            $canAtarReviewer = isset($atarData) && in_array((int)$atarData->atar_app_status, [2, 5, 10], true) && ($isSupAdmin || !empty(array_intersect($userRoleId, (array)($hiraPerm['review'] ?? []))));
                                            $canAtarVerifier = isset($atarData) && in_array((int)$atarData->atar_app_status, [6, 12], true) && ($isSupAdmin || !empty(array_intersect($userRoleId, (array)($hiraPerm['verify'] ?? []))));
                                            $canAtarApprover = isset($atarData) && ((int)$atarData->atar_app_status === 11) && ($isSupAdmin || !empty(array_intersect($userRoleId, (array)($hiraPerm['approve'] ?? []))));

                                            $url = '';
                                            if (isset($atarData)) {
                                                if (
                                                    $atarData->atar_app_status == 1 ||
                                                    $atarData->atar_app_status == 8
                                                ) {
                                                    $url = 'hira_atar/add/saveStatus';
                                                } elseif (
                                                    $atarData->atar_app_status == 4 ||
                                                    $atarData->atar_app_status == 7
                                                ) {
                                                    $url = 'hira_atar/add/action';
                                                } elseif ($canAtarReviewer) {
                                                    $url = 'hira_atar/atar/reviewer_approve';
                                                } elseif ($canAtarVerifier) {
                                                    $url = 'hira_atar/atar/verifier_approve';
                                                } elseif ($canAtarApprover) {
                                                    $url = 'hira_atar/atar/approver_approve';
                                                }
                                            }
                                        @endphp
                                        <form method="POST" id="atarView" action="{{ admin_url($url) }}"
                                            enctype="multipart/form-data">
                                            @csrf
                                            <div class="row">
                                                <!-- Personal Details Card -->
                                                <div class="col-12">
                                                    <div class="card p-3">
                                                         <label for=""
                                                            class="fw-bold p-2 btn-primary" style="font-size:18px;"
                                                            id="card-header-box">{{ __('hira.basic_details') }}</label>
                                                        {{-- @dd($atarData); --}}
                                                        <div class="card-body p-0">
                                                            <div class="table-responsive table-bordered">
                                                                <table class="table"
                                                                    style="width: 100%; margin-bottom: 0;">
                                                                    <tbody>
                                                                        <tr>
                                                                            <td style="width: 20%; text-align: left;">
                                                                                <b>{{ __('hira.atar_id') }}</b></td>
                                                                            <td style="width: 5%; text-align: center;">:
                                                                            </td>
                                                                            <td style="width: 25%; text-align: left;">
                                                                                {{ $atarData->atar_id }}
                                                                            </td>
                                                                            <td style="width: 20%; text-align: left;">
                                                                                <b>{{ __('common.reporter_name') }}</b></td>
                                                                            <td style="width: 5%; text-align: center;">:
                                                                            </td>
                                                                            <td style="width: 25%; text-align: left;">
                                                                                {{ getUsername($atarData->atar_reporter_id) }}
                                                                                <input type="hidden"
                                                                                    id="supperviser_reporter_id"
                                                                                    name="supperviser_reporter_id"
                                                                                    value="{{ $atarData->atar_reporter_id }}">
                                                                            </td>
                                                                        </tr>
                                                                        <tr>
                                                                            <td style="width: 20%; text-align: left;">
                                                                                <b>{{ __('common.reporter_dis') }}</b></td>
                                                                            <td style="width: 5%; text-align: center;">:
                                                                            </td>
                                                                            <td style="width: 25%; text-align: left;">
                                                                                {{ getUserdesignation($atarData->atar_reporter_desig_id) }}
                                                                                <input type="hidden"
                                                                                    id="fk_atar_supervisor_des_id"
                                                                                    name="fk_atar_supervisor_des_id"
                                                                                    value="{{ $atarData->atar_reporter_desg_id }}">
                                                                            </td>
                                                                            <td style="width: 20%; text-align: left;">
                                                                                <b>{{ __('common.date_time') }}</b></td>
                                                                            <td style="width: 5%; text-align: center;">:
                                                                            </td>
                                                                            <td style="width: 25%; text-align: left;">
                                                                                {{ Displaydatetimeformat($atarData->atar_report_datetime) }}
                                                                            </td>
                                                                        </tr>
                                                                        <tr>
                                                                            <td style="width: 20%; text-align: left;">
                                                                                <b>{{ __('common.company_name') }}</b></td>
                                                                            <td style="width: 5%; text-align: center;">:
                                                                            </td>
                                                                            <td style="width: 25%; text-align: left;">
                                                                                {{ getCompanyname(isset($atarData->atar_company_id) ? $atarData->atar_company_id : '-') }}
                                                                            </td>
                                                                            <td style="width: 20%; text-align: left;">
                                                                                <b>{{ __('common.loc_name') }}</b></td>
                                                                            <td style="width: 5%; text-align: center;">:
                                                                            </td>
                                                                            <td style="width: 25%; text-align: left;">
                                                                                {{ getLocationname(isset($atarData->atar_location_id) ? $atarData->atar_location_id : '-') }}
                                                                            </td>
                                                                        </tr>
                                                                        <tr>
                                                                            <td style="width: 20%; text-align: left;">
                                                                                <b>{{ __('common.unit_name') }}</b></td>
                                                                            <td style="width: 5%; text-align: center;">:
                                                                            </td>
                                                                            <td style="width: 25%; text-align: left;">
                                                                                {{ getUnitname(isset($atarData->atar_unit_id) ? $atarData->atar_unit_id : '-') }}
                                                                            </td>
                                                                            <td style="width: 20%; text-align: left;">
                                                                                <b>{{ __('common.dept_name') }}</b></td>
                                                                            <td style="width: 5%; text-align: center;">:
                                                                            </td>
                                                                            <td style="width: 25%; text-align: left;">
                                                                                {{ getDepartment(isset($atarData->atar_department_id) ? $atarData->atar_department_id : '-') }}
                                                                            </td>
                                                                        </tr>
                                                                        <tr>
                                                                            <td style="width: 20%; text-align: left;">
                                                                                <b>{{ __('common.created_date_time') }}</b></td>
                                                                            <td style="width: 5%; text-align: center;">:
                                                                            </td>
                                                                            <td style="width: 25%; text-align: left;">
                                                                                {{ Displaydateformat($atarData->atar_report_datetime) }}
                                                                            </td>
                                                                            <td style="width: 20%; text-align: left;">
                                                                                <b>{{ __('hira.label_recommendations') }}</b></td>
                                                                            <td style="width: 5%; text-align: center;">:
                                                                            </td>
                                                                            <td style="width: 25%; text-align: left;">
                                                                                {{ strip_tags($atarData->atar_recommended) }}
                                                                            </td>
                                                                        </tr>
                                                                         <tr>
                                                                            <td style="width: 20%; text-align: left;">
                                                                                <b>{{ __('common.status') }}</b></td>
                                                                            <td style="width: 5%; text-align: center;">:
                                                                            </td>
                                                                             <td style="width: 75%; text-align: left;" colspan="4" >
                                                                             {{ strip_tags(Hira_atar_status[$atarData->atar_app_status] ?? __('hira.unknown')) }}
                                                                            </td>
                                                                        </tr>
                                                                    </tbody>
                                                                </table>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    @if (
                                                        $atarData->atar_app_status > 2 &&
                                                            $atarData->atar_app_status != 9 &&
                                                            $atarData->atar_app_status != 2)
                                                        <div class="card p-3">
                                                        <label for=""
                                                            class="fw-bold p-2 btn-primary" style="font-size:18px;"
                                                            id="card-header-box">{{ __('hira.assign_reassign_log_details') }}</label>
                                                            <div class="card-header m-0 mt-2 "
                                                                style="background: #e45454 !important;padding:10px;color:#ffffff;">
                                                                <b>
                                                                    {{ __('hira.assign_details') }}</b></div>
                                                            <div class="card-body p-0">
                                                                <div class="table-responsive table-bordered">
                                                                    @foreach ($atarlogstatus as $lgesc)
                                                                        <table class="table mt-2"
                                                                            style="width: 100%; margin-bottom: 0;">
                                                                            <tbody>
                                                                                <tr>
                                                                                    <td
                                                                                        style="width: 20%; text-align: left;">
                                                                                        <b>{{ __('common.assign_by') }}</b>
                                                                                    </td>
                                                                                    <td
                                                                                        style="width: 5%; text-align: center;">
                                                                                        :</td>
                                                                                    <td
                                                                                        style="width: 25%; text-align: left;">
                                                                                        {{ getUsername($lgesc->fk_atar_hsse_assigner_login_id) }}
                                                                                    </td>
                                                                                    <td
                                                                                        style="width: 20%; text-align: left;">
                                                                                        <b>{{ __('hira.assigned_person_role') }}</b></td>
                                                                                    <td
                                                                                        style="width: 5%; text-align: center;">
                                                                                        :</td>
                                                                                    <td
                                                                                        style="width: 25%; text-align: left;">
                                                                                        {{ getUserrole($lgesc->fk_atar_hsse_assigner_role_id) }}
                                                                                    </td>
                                                                                </tr>
                                                                                <tr>
                                                                                    <td
                                                                                        style="width: 20%; text-align: left;">
                                                                                        <b>{{ __('hira.assigned_person_designation') }}</b></td>
                                                                                    <td
                                                                                        style="width: 5%; text-align: center;">
                                                                                        :</td>
                                                                                    <td
                                                                                        style="width: 25%; text-align: left;">
                                                                                        {{ getDesignationname($lgesc->fk_atar_hsse_assigner_des_id) }}
                                                                                    </td>
                                                                                    <td
                                                                                        style="width: 20%; text-align: left;">
                                                                                        <b>{{ __('hira.assigned_date_time') }}</b></td>
                                                                                    <td
                                                                                        style="width: 5%; text-align: center;">
                                                                                        :</td>
                                                                                    <td
                                                                                        style="width: 25%; text-align: left;">
                                                                                        {{ Displaydatetimeformat($lgesc->log_created_date) }}
                                                                                    </td>
                                                                                </tr>
                                                                                <tr>
                                                                                    <td
                                                                                        style="width: 20%; text-align: left;">
                                                                                        <b>{{ __('common.assign_to') }}</b>
                                                                                    </td>
                                                                                    <td
                                                                                        style="width: 5%; text-align: center;">
                                                                                        :</td>
                                                                                    <td
                                                                                        style="width: 25%; text-align: left;">
                                                                                        {{ getUsername($lgesc->fk_new_assign_hod_id) }}
                                                                                    </td>
                                                                                    <td
                                                                                        style="width: 20%; text-align: left;">
                                                                                        <b>{{ __('hira.label_target_date_for_ca') }}</b></td>
                                                                                    <td
                                                                                        style="width: 5%; text-align: center;">
                                                                                        :</td>
                                                                                    <td
                                                                                        style="width: 25%; text-align: left;">
                                                                                        {{ Displaydateformat($lgesc->fk_atar_new_target_date) }}
                                                                                    </td>
                                                                                </tr>
                                                                                <tr>
                                                                                    <td
                                                                                        style="width: 20%; text-align: left;">
                                                                                        <b>{{ __('hira.reason_for_assign') }}</b></td>
                                                                                    <td
                                                                                        style="width: 5%; text-align: center;">
                                                                                        :</td>
                                                                                    <td style="width: 25%; text-align: left;"
                                                                                        colspan="4">
                                                                                        {{ strip_tags($lgesc->fk_atar_hsse_assigner_desc) }}
                                                                                    </td>
                                                                                </tr>
                                                                            </tbody>
                                                                        </table>
                                                                    @endforeach
                                                                </div>
                                                            </div>
                                                        </div>
                                                    @endif
                                                    @if (
                                                        ($atarData->atar_app_status >= 5 || $atarData->atar_app_status == 3) &&
                                                            $atarData->atar_app_status != 9 &&
                                                            $atarData->atar_app_status != 10 &&
                                                            $hiracastatus->count() > 0)
                                                        <div class="card p-3 mb-3">
                                                            <label for=""
                                                            class="fw-bold p-2 btn-primary" style="font-size:18px;"
                                                            id="card-header-box">{{ __('hira.action_taken_log_details') }}</label>
                                                            @foreach ($hiracastatus as $status)
                                                                <div
                                                                    class="card-body p-0 {{ $loop->first ? '' : 'mt-2' }}">
                                                                    <div class="table-responsive table-bordered">
                                                                        <table class="table "
                                                                            style="width: 100%; margin-bottom: 0;">
                                                                            <tbody>
                                                                                <tr>
                                                                                    <td
                                                                                        style="width: 20%; text-align: left;">
                                                                                        <b>{{ __('hira.assignee_name') }}</b></td>
                                                                                    <td
                                                                                        style="width: 5%; text-align: center;">
                                                                                        :</td>
                                                                                    <td
                                                                                        style="width: 25%; text-align: left;">
                                                                                        {{ getUsername($status->fk_atar_assigner_login_id) }}
                                                                                    </td>
                                                                                    <td
                                                                                        style="width: 20%; text-align: left;">
                                                                                        <b>{{ __('hira.assignee_role') }}</b></td>
                                                                                    <td
                                                                                        style="width: 5%; text-align: center;">
                                                                                        :</td>
                                                                                    <td
                                                                                        style="width: 25%; text-align: left;">
                                                                                        {{ !empty($status->fk_atar_assigner_role_id) ? getUserrole($status->fk_atar_assigner_role_id) : (!empty($status->fk_atar_assigner_login_id) ? getUserRoleName($status->fk_atar_assigner_login_id) : '-') }}
                                                                                    </td>
                                                                                </tr>
                                                                                <tr>
                                                                                    <td
                                                                                        style="width: 20%; text-align: left;">
                                                                                        <b>{{ __('hira.assignee_designation') }}</b></td>
                                                                                    <td
                                                                                        style="width: 5%; text-align: center;">
                                                                                        :</td>
                                                                                    <td
                                                                                        style="width: 25%; text-align: left;">
                                                                                        {{ getDesignationname($status->fk_atar_assigner_des_id) }}
                                                                                    </td>
                                                                                    <td
                                                                                        style="width: 20%; text-align: left;">
                                                                                        <b>{{ __('hira.submitted_date') }}</b></td>
                                                                                    <td
                                                                                        style="width: 5%; text-align: center;">
                                                                                        :</td>
                                                                                    <td
                                                                                        style="width: 25%; text-align: left;">
                                                                                        {{ Displaydateformat($status->fk_atar_ca_datetime) }}
                                                                                    </td>
                                                                                </tr>
                                                                                <tr>
                                                                                    <td
                                                                                        style="width: 20%; text-align: left;">
                                                                                        <b>{{ __('hira.description_entered_by_assignee') }}</b></td>
                                                                                    <td
                                                                                        style="width: 5%; text-align: center;">
                                                                                        :</td>
                                                                                    <td style="width: 75%; text-align: left;"
                                                                                        colspan="4">
                                                                                        {{ $status->fk_atar_ca_desc }}
                                                                                    </td>
                                                                                </tr>
                                                                                <tr>
                                                                                    <td
                                                                                        style="width: 20%; text-align: left;">
                                                                                        <b>{{ __('hira.uploaded_images') }}</b></td>
                                                                                    <td
                                                                                        style="width: 5%; text-align: center;">
                                                                                        :</td>
                                                                                    <td style="width: 75%; text-align: left;"
                                                                                        colspan="4">
                                                                                        <div
                                                                                            style="display: flex; flex-wrap: wrap; gap: 10px;">
                                                                                            @php
                                                                                                $filteredImages = $actionimage->where(
                                                                                                    'fk_ca_log_id',
                                                                                                    $status->ca_log_id,
                                                                                                );
                                                                                            @endphp
                                                                                            @if ($filteredImages->isNotEmpty())
                                                                                                @foreach ($filteredImages as $actimg)
                                                                                                    @php
                                                                                                        $fileFullpath = !empty(
                                                                                                            $actimg->atar_file_path
                                                                                                        )
                                                                                                            ? asset(
                                                                                                                '' .
                                                                                                                    $actimg->atar_file_path,
                                                                                                            )
                                                                                                            : asset(
                                                                                                                'assets/images/photo.png',
                                                                                                            );
                                                                                                    @endphp
                                                                                                    <div class="fileinput-preview img-thumbnail"
                                                                                                        style="width: 200px; height: 150px; text-align: center; overflow: hidden;">
                                                                                                        <a data-fancybox="gallery"
                                                                                                            href="{{ $fileFullpath }}">
                                                                                                            <img src="{{ $fileFullpath }}"
                                                                                                                alt="Legal Compliance Image"
                                                                                                                style="max-width: 100%; max-height: 100%; border-radius: 5px;" />
                                                                                                        </a>
                                                                                                    </div>
                                                                                                @endforeach
                                                                                            @else
                                                                                                <p>{{ __('hira.no_images_uploaded') }}</p>
                                                                                            @endif
                                                                                        </div>
                                                                                    </td>
                                                                                </tr>
                                                                            </tbody>
                                                                        </table>
                                                                    </div>
                                                                </div>
                                                            @endforeach
                                                        </div>
                                                    @endif
                                                    @if ($gethirafinalApproval->isNotEmpty())
                                                        <div class="card p-3">
                                                        <label for=""
                                                            class="fw-bold p-2 btn-primary" style="font-size:18px;"
                                                            id="card-header-box">{{ __('hira.approval_log_details') }}</label>
                                                            @foreach ($gethirafinalApproval as $finalapproval)
                                                                <div
                                                                    class="card-body p-0 {{ $loop->first ? '' : 'mt-2' }}">
                                                                    <div class="table-responsive table-bordered">
                                                                        <table class="table"
                                                                            style="width: 100%; margin-bottom: 0;">
                                                                            <tbody>
                                                                                <tr>
                                                                                    <td
                                                                                        style="width: 20%; text-align: left;">
                                                                                        <b>{{ __('common.status') }}</b>
                                                                                    </td>
                                                                                    <td
                                                                                        style="width: 5%; text-align: center;">
                                                                                        :</td>
                                                                                    <td
                                                                                        style="width: 25%; text-align: left;">
                                                                                        @if ($finalapproval->approval_type_id == 1)
                                                                                            <span class="badge bg-success">{{ __('common.approved') }}</span>
                                                                                        @else
                                                                                            <span class="badge bg-danger">{{ __('common.rejected') }}</span>
                                                                                        @endif
                                                                                    </td>
                                                                                    <td
                                                                                        style="width: 20%; text-align: left;">
                                                                                        <b>{{ __('hira.label_approved_rejected_date_time') }}</b>
                                                                                    </td>
                                                                                    <td
                                                                                        style="width: 5%; text-align: center;">
                                                                                        :</td>
                                                                                    <td
                                                                                        style="width: 25%; text-align: left;">
                                                                                        {{ Displaydatetimeformat($finalapproval->exec_report_dt) }}
                                                                                        <input type="hidden"
                                                                                            id="supperviser_reporter_id"
                                                                                            name="supperviser_reporter_id"
                                                                                            value="{{ $atarData->atar_reporter_id }}">
                                                                                    </td>
                                                                                </tr>
                                                                                <tr>
                                                                                    <td
                                                                                        style="width: 20%; text-align: left;">
                                                                                        <b>{{ __('hira.label_approved_rejected_by') }}</b>
                                                                                    </td>
                                                                                    <td
                                                                                        style="width: 5%; text-align: center;">
                                                                                        :</td>
                                                                                    <td
                                                                                        style="width: 25%; text-align: left;">
                                                                                        {{ getUsername($finalapproval->fk_uh_login_id) }}
                                                                                        <input type="hidden"
                                                                                            id="fk_atar_supervisor_des_id"
                                                                                            name="fk_atar_supervisor_des_id"
                                                                                            value="{{ $atarData->atar_reporter_desg_id }}">
                                                                                    </td>
                                                                                     @if ($finalapproval->approval_type_id == 1)
                                                                                        <td
                                                                                            style="width: 20%; text-align: left;">
                                                                                            <b>{{ __('common.app_res') }}</b></td>
                                                                                        <td
                                                                                            style="width: 5%; text-align: center;">
                                                                                            :</td>
                                                                                        <td style="width: 75%; text-align: left;"
                                                                                            colspan="5">
                                                                                            {{ $finalapproval->fk_uh_app_desc }}
                                                                                        </td>
                                                                                @endif
                                                                                @if ($finalapproval->approval_type_id == 2)
                                                                                        <td
                                                                                            style="width: 20%; text-align: left;">
                                                                                            <b>{{ __('common.rej_for_res') }}</b></td>
                                                                                        <td
                                                                                            style="width: 5%; text-align: center;">
                                                                                            :</td>
                                                                                        <td style="width: 75%; text-align: left;"
                                                                                            colspan="5">
                                                                                            {{ $finalapproval->fk_uh_rej_desc }}
                                                                                        </td>
                                                                                @endif
                                                                                </tr>
                                                                            </tbody>
                                                                        </table>
                                                                    </div>
                                                                </div>
                                                            @endforeach
                                                        </div>
                                                    @endif
                                                    @if (isset($reviewerLog) && $reviewerLog->isNotEmpty())
                                                        <div class="card p-3">
                                                        <label for=""
                                                            class="fw-bold p-2 btn-primary" style="font-size:18px;"
                                                            id="card-header-box">{{ __('hira.reviewer_log_details') }}</label>
                                                            @php
                                                                $caCompletedUser = (isset($hiracastatus) && $hiracastatus->isNotEmpty() ? $hiracastatus->last()->exec_login_id : null) ?? ($atarData->atar_assign_hod_id ?? $atarData->atar_assign_unit_id);
                                                            @endphp
                                                            @foreach ($reviewerLog as $rlog)
                                                                <div class="card-body p-0 {{ $loop->first ? '' : 'mt-2' }}">
                                                                    <div class="table-responsive table-bordered">
                                                                        <table class="table" style="width: 100%; margin-bottom: 0;">
                                                                            <tbody>
                                                                                <tr>
                                                                                    <td style="width: 20%; text-align: left;"><b>{{ __('common.status') }}</b></td>
                                                                                    <td style="width: 5%; text-align: center;">:</td>
                                                                                    <td style="width: 25%; text-align: left;">
                                                                                        @if ($rlog->approval_type_id == 6)
                                                                                            <span class="badge bg-success">{{ __('hira.reviewed') }}</span>
                                                                                        @else
                                                                                            <span class="badge bg-danger">{{ __('common.rejected') }}</span>
                                                                                        @endif
                                                                                    </td>
                                                                                    <td style="width: 20%; text-align: left;"><b>{{ __('hira.rev_rej_DT') }}</b></td>
                                                                                    <td style="width: 5%; text-align: center;">:</td>
                                                                                    <td style="width: 25%; text-align: left;">{{ Displaydatetimeformat($rlog->approver_report_dt ?? $rlog->fk_uh_datetime ?? $rlog->exec_report_dt) }}</td>
                                                                                </tr>
                                                                                <tr>
                                                                                    <td style="width: 20%; text-align: left;"><b>{{ __('hira.rev_rej_by') }}</b></td>
                                                                                    <td style="width: 5%; text-align: center;">:</td>
                                                                                    <td style="width: 25%; text-align: left;">{{ getUsername($rlog->approver_login_id ?? $rlog->fk_uh_login_id) }} ({{ getUserRoleName($rlog->approver_login_id ?? $rlog->fk_uh_login_id) }})</td>
                                                                                    <td style="width: 20%; text-align: left;"><b>{{ __('common.ca_com_by') }}</b></td>
                                                                                    <td style="width: 5%; text-align: center;">:</td>
                                                                                    <td style="width: 25%; text-align: left;">{{ getUsername($caCompletedUser) ?? '-' }}</td>
                                                                                </tr>
                                                                                <tr>
                                                                                    <td style="width: 20%; text-align: left;"><b>{{ $rlog->approval_type_id == 7 ? __('common.rej_for_res') : __('hira.rev_res') }}</b></td>
                                                                                    <td style="width: 5%; text-align: center;">:</td>
                                                                                    <td colspan="4" style="text-align: left;">{{ $rlog->approval_type_id == 6 ? ($rlog->fk_approver_app_desc ?? $rlog->fk_uh_app_desc) : ($rlog->fk_approver_rej_desc ?? $rlog->fk_uh_rej_desc) }}</td>
                                                                                </tr>
                                                                            </tbody>
                                                                        </table>
                                                                    </div>
                                                                </div>
                                                            @endforeach
                                                        </div>
                                                    @endif
                                                    @if (isset($verifierLog) && $verifierLog->isNotEmpty())
                                                        <div class="card p-3">
                                                        <label for=""
                                                            class="fw-bold p-2 btn-primary" style="font-size:18px;"
                                                            id="card-header-box">{{ __('hira.verifier_log_details') }}</label>
                                                            @php
                                                                $lastReviewer = isset($reviewerLog) ? ($reviewerLog->where('approval_type_id', 6)->last() ?? $reviewerLog->last()) : null;
                                                            @endphp
                                                            @foreach ($verifierLog as $vlog)
                                                                <div class="card-body p-0 {{ $loop->first ? '' : 'mt-2' }}">
                                                                    <div class="table-responsive table-bordered">
                                                                        <table class="table" style="width: 100%; margin-bottom: 0;">
                                                                            <tbody>
                                                                                <tr>
                                                                                    <td style="width: 20%; text-align: left;"><b>{{ __('common.status') }}</b></td>
                                                                                    <td style="width: 5%; text-align: center;">:</td>
                                                                                    <td style="width: 25%; text-align: left;">
                                                                                        @if ($vlog->approval_type_id == 11)
                                                                                            <span class="badge bg-success">{{ __('hira.verified') }}</span>
                                                                                        @else
                                                                                            <span class="badge bg-danger">{{ __('common.rejected') }}</span>
                                                                                        @endif
                                                                                    </td>
                                                                                    <td style="width: 20%; text-align: left;"><b>{{ __('hira.ver_rej_DT') }}</b></td>
                                                                                    <td style="width: 5%; text-align: center;">:</td>
                                                                                    <td style="width: 25%; text-align: left;">{{ Displaydatetimeformat($vlog->approver_report_dt ?? $vlog->fk_uh_datetime ?? $vlog->exec_report_dt) }}</td>
                                                                                </tr>
                                                                                <tr>
                                                                                    <td style="width: 20%; text-align: left;"><b>{{ __('hira.ver_rej_by') }}</b></td>
                                                                                    <td style="width: 5%; text-align: center;">:</td>
                                                                                    <td style="width: 25%; text-align: left;">{{ getUsername($vlog->approver_login_id ?? $vlog->fk_uh_login_id) }} ({{ getUserRoleName($vlog->approver_login_id ?? $vlog->fk_uh_login_id) }})</td>
                                                                                    <td style="width: 20%; text-align: left;"><b>{{ __('hira.reviewed_by') }}</b></td>
                                                                                    <td style="width: 5%; text-align: center;">:</td>
                                                                                    <td style="width: 25%; text-align: left;">{{ $lastReviewer ? getUsername($lastReviewer->approver_login_id ?? $lastReviewer->fk_uh_login_id) : '-' }}</td>
                                                                                </tr>
                                                                                <tr>
                                                                                    <td style="width: 20%; text-align: left;"><b>{{ $vlog->approval_type_id == 10 ? __('common.rej_for_res') : __('hira.ver_res') }}</b></td>
                                                                                    <td style="width: 5%; text-align: center;">:</td>
                                                                                    <td colspan="4" style="text-align: left;">{{ $vlog->approval_type_id == 11 ? ($vlog->fk_approver_app_desc ?? $vlog->fk_uh_app_desc) : ($vlog->fk_approver_rej_desc ?? $vlog->fk_uh_rej_desc) }}</td>
                                                                                </tr>
                                                                            </tbody>
                                                                        </table>
                                                                    </div>
                                                                </div>
                                                            @endforeach
                                                        </div>
                                                    @endif
                                                    @if (isset($approverLog) && $approverLog->isNotEmpty())
                                                        <div class="card p-3">
                                                        <label for=""
                                                            class="fw-bold p-2 btn-primary" style="font-size:18px;"
                                                            id="card-header-box">{{ __('hira.approver_log_details') }}</label>
                                                            @php
                                                                $lastVerifier = isset($verifierLog) ? ($verifierLog->where('approval_type_id', 11)->last() ?? $verifierLog->last()) : null;
                                                            @endphp
                                                            @foreach ($approverLog as $alog)
                                                                <div class="card-body p-0 {{ $loop->first ? '' : 'mt-2' }}">
                                                                    <div class="table-responsive table-bordered">
                                                                        <table class="table" style="width: 100%; margin-bottom: 0;">
                                                                            <tbody>
                                                                                <tr>
                                                                                    <td style="width: 20%; text-align: left;"><b>{{ __('common.status') }}</b></td>
                                                                                    <td style="width: 5%; text-align: center;">:</td>
                                                                                    <td style="width: 25%; text-align: left;">
                                                                                        @if ($alog->approval_type_id == 3)
                                                                                            <span class="badge bg-success">{{ __('common.approved') }}</span>
                                                                                        @else
                                                                                            <span class="badge bg-danger">{{ __('common.rejected') }}</span>
                                                                                        @endif
                                                                                    </td>
                                                                                    <td style="width: 20%; text-align: left;"><b>{{ __('common.app_rej_DT') }}</b></td>
                                                                                    <td style="width: 5%; text-align: center;">:</td>
                                                                                    <td style="width: 25%; text-align: left;">{{ Displaydatetimeformat($alog->approver_report_dt ?? $alog->fk_uh_datetime ?? $alog->exec_report_dt) }}</td>
                                                                                </tr>
                                                                                <tr>
                                                                                    <td style="width: 20%; text-align: left;"><b>{{ __('common.app_rej_by') }}</b></td>
                                                                                    <td style="width: 5%; text-align: center;">:</td>
                                                                                    <td style="width: 25%; text-align: left;">{{ getUsername($alog->approver_login_id ?? $alog->fk_uh_login_id) }} ({{ getUserRoleName($alog->approver_login_id ?? $alog->fk_uh_login_id) }})</td>
                                                                                    <td style="width: 20%; text-align: left;"><b>{{ __('hira.verified_by') }}</b></td>
                                                                                    <td style="width: 5%; text-align: center;">:</td>
                                                                                    <td style="width: 25%; text-align: left;">{{ $lastVerifier ? getUsername($lastVerifier->approver_login_id ?? $lastVerifier->fk_uh_login_id) : '-' }}</td>
                                                                                </tr>
                                                                                <tr>
                                                                                    <td style="width: 20%; text-align: left;"><b>{{ $alog->approval_type_id == 12 ? __('common.rej_for_res') : __('common.app_res') }}</b></td>
                                                                                    <td style="width: 5%; text-align: center;">:</td>
                                                                                    <td colspan="4" style="text-align: left;">{{ $alog->approval_type_id == 3 ? ($alog->fk_approver_app_desc ?? $alog->fk_uh_app_desc) : ($alog->fk_approver_rej_desc ?? $alog->fk_uh_rej_desc) }}</td>
                                                                                </tr>
                                                                            </tbody>
                                                                        </table>
                                                                    </div>
                                                                </div>
                                                            @endforeach
                                                        </div>
                                                    @endif
                                                    @php
                                                        $user_id = Auth::id();
                                                        $userRoleId = getUserRoleId($user_id);
                                                    @endphp
                                                    @if (
                                                        ($atarData->atar_app_status == 1 || $atarData->atar_app_status == 8) &&
                                                            ($user_id == 1 || array_intersect($userRoleId, $Permission['view_ad']) || array_intersect($userRoleId, $Permission['reviewer'])))
                                                        <div class="card p-3">
                                                             <label for=""
                                                            class="fw-bold p-2 btn-primary" style="font-size:18px;"
                                                            id="card-header-box">{{ __('hira.status_details') }}</label>
                                                            <div class="card-body">
                                                                <div class="row">
                                                                    <input type="hidden" id="atar_auto_id"
                                                                        name="atar_auto_id"
                                                                        value="{{ $atarData->atar_auto_id }}">
                                                                    <input type="hidden" id="atar_reporter_id"
                                                                        name="atar_reporter_id"
                                                                        value="{{ $atarData->atar_reporter_id }}">
                                                                    <input type="hidden" id="reporter_role_id"
                                                                        name="reporter_role_id"
                                                                        value="{{ $user_type }}">
                                                                    @php
                                                                        $disabled = '';
                                                                        $atar_app_status_data = '';
                                                                        if (
                                                                            $atarData->atar_app_status != 1
                                                                        ) {
                                                                            if (
                                                                                $atarData->atar_app_status ==
                                                                                8
                                                                            ) {
                                                                                $atar_app_status_data = 4;
                                                                            }
                                                                            $disabled =
                                                                                $atar_app_status_data != 1
                                                                                    ? 'disabled'
                                                                                    : '';
                                                                        }
                                                                    @endphp
                                                                    <div class="col-md-4">
                                                                        <label class="form-label require">{{ __('common.status') }}</label>
                                                                        <select class="form-control select2"
                                                                            checkSelect="select2" name="atar_app_statusS"
                                                                            id="atar_app_statusS" {{ $disabled }}
                                                                            style="width: 100%">
                                                                            <option value="">{{ __("common.select_status") }}</option>
                                                                            <option value="4"
                                                                                {{ $atar_app_status_data == '4' ? 'selected' : '' }}>
                                                                                Accept</option>
                                                                            <option value="9"
                                                                                {{ $atar_app_status_data == '9' ? 'selected' : '' }}>
                                                                                {{ __('common.close') }}</option>
                                                                            <option value="2"
                                                                                {{ $atar_app_status_data == '2' ? 'selected' : '' }}>
                                                                                {{ __('hira.irrelevant') }}</option>
                                                                        </select>
                                                                    </div>
                                                                    @if ($atarData->atar_app_status == 8)
                                                                        <input type="hidden" name="atar_app_statusS"
                                                                            value="{{ $atar_app_status_data }}">
                                                                    @endif
                                                                    <div class="col-md-4  status_post">
                                                                        <div class="form-group form-input">
                                                                           <label class="form-label require">{{ __("hira.department_head") }}</label>
                                                                            <select class="form-control specificdh select2"
                                                                                checkSelect="select2"
                                                                                name="atar_assign_unit_id"
                                                                                id="atar_assign_unit_id"
                                                                                style="width: 100%">
                                                                                <option value="">{{ __("hira.select_department_head") }}</option>
                                                                            </select>
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-md-4 status_post">
                                                                        <div class="form-group form-input">
                                                                            <label class="form-label require">{{ __("common.target_date") }}</label>
                                                                            <input type="text"
                                                                                name="atar_assigner_target_date"
                                                                                id="atar_assigner_target_date"
                                                                                class="form-control datepicker">
                                                                            <input type="hidden" name="atar_hsse_date"
                                                                                id="atar_assigner_target_date_hidden">
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <div class="col-md-12 mt-2">
                                                                    <div class="form-group form-input">
                                                                        <label class="form-label require">{{ __("common.remarks") }}</label>
                                                                        <textarea id="assigner_desc" class="form-control" name='assigner_desc' rows="4" cols="4"></textarea>
                                                                        <span
                                                                            class="text-danger other_cert_start_date_error"
                                                                            style="font-size: 12px;"></span>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="submit-button text-center" style="text-align: right;">
                                                                <x-button-submit class="submit"></x-button-submit>
                                                            </div>
                                                        </div>
                                                    @endif
                                                    @if (
                                                        ($atarData->atar_app_status == 4 || $atarData->atar_app_status == 7) &&
                                                            (array_intersect($userRoleId, $Permission['view_supadmin']) ||
                                                                $user_id == $atarData->atar_assign_hod_id))
                                                        <div class="card p-3">
                                                            <label for=""
                                                            class="fw-bold p-2 btn-primary" style="font-size:18px;"
                                                            id="card-header-box">{{ __('common.action_taken') }}</label>
                                                            <div class="card-body">
                                                                <div class="row">
                                                                    <div class="col-md-12">
                                                                        <input type="hidden" id="atar_auto_id"
                                                                            name="atar_auto_id"
                                                                            value="{{ $atarData->atar_auto_id }}">
                                                                        <input type="hidden" id="atar_reporter_id"
                                                                            name="atar_reporter_id"
                                                                            value="{{ $user_id }}">
                                                                        <input type="hidden" id="atar_reporter_role_id"
                                                                            name="atar_reporter_role_id"
                                                                            value="{{ $user->role }}">
                                                                        <input type="hidden" id="atar_reporter_des_id"
                                                                            name="atar_reporter_des_id"
                                                                            value="{{ $user->designation_id }}">
                                                                        <div class="form-group form-input">
                                                                            <label
                                                                                class="form-label require">{{ __("common.description") }}</label>
                                                                            <textarea id="atar_assigner_desc" class="form-control" placeholder="{{ __("common.description") }}" name='atar_assigner_desc'
                                                                                rows="4" cols="4"></textarea>
                                                                            <span
                                                                                class="text-danger other_cert_start_date_error"
                                                                                style="font-size: 12px;"></span>
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-md-12 mt-2 float-end">
                                                                        <span
                                                                            class="btn btn-xs btn-success float-end addMorcerti"><i
                                                                                class="fa fa-plus-square"></i> {{ __('common.add_more') }}</span>
                                                                    </div>
                                                                    <div class="col-md-12 competency-details">
                                                                        <div class="row">
                                                                            <div class="col-md-4 mt-2">
                                                                                <label class="mb-2 require">{{ __("common.upload") }}</label>
                                                                                <div class="form-group form-input">
                                                                                    <div class="fileinput fileinput-new"
                                                                                        data-provides="fileinput">
                                                                                        <div class="fileinput-preview img-thumbnail"
                                                                                            data-trigger="fileinput"
                                                                                            style="width: 200px; height: 150px;">
                                                                                            <img
                                                                                                src="{{ asset('assets/images/photo.png') }}" />
                                                                                        </div>
                                                                                        <div style="margin-right: 5px;">
                                                                                            <span class="btn-file"
                                                                                                style="display: inline-block;">
                                                                                                <span
                                                                                                    class="btn btn-sm btn-primary fileinput-new">{{ __('common.upload_attachment') }}</span>
                                                                                                <span
                                                                                                    class="btn btn-sm btn-warning fileinput-exists">{{ __('common.change_img') }}</span>
                                                                                                <input type="file"
                                                                                                    name="useeafterfix[]"
                                                                                                    class="form-control other_competency_certi"
                                                                                                    accept="image/*,application/pdf"><br>
                                                                                            </span>
                                                                                        </div>
                                                                                    </div>
                                                                                    <span
                                                                                        class="error fileuploaderror"></span>
                                                                                </div><br>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="submit-button" style="text-align: center;">
                                                                <x-button-submit class="submit"></x-button-submit>
                                                            </div>
                                                        </div>
                                                    @endif
                                                    @if ($canAtarReviewer || $canAtarVerifier || $canAtarApprover)
                                                        <div class="card p-3">
                                                            <div class="container-bg p-9">
                                                                <h5>{{ $canAtarReviewer ? __('hira.reviewer_approval') : ($canAtarVerifier ? __('hira.verifier_approval') : __('hira.approver_approval')) }}</h5>
                                                            </div>
                                                            <div class="card-body">
                                                                <div class="row">
                                                                    <div class="col-md-4">
                                                                        <div class="form-group form-input">
                                                                            <label class="form-label">{{ __("common.name") }}</label>
                                                                            <input type="text" readonly name="so_name"
                                                                                id='so_name' class="form-control"
                                                                                value="{{ getUsername(Auth::user()->id) }}">
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-md-4">
                                                                        <div class="form-group form-input">
                                                                            <label class="form-label">{{ __("common.des_name") }}</label>
                                                                            <input type="text" readonly
                                                                                name="so_desg_name" id='atar_by_des'
                                                                                class="form-control"
                                                                                value="{{ getUserdesignation(Auth::user()->designation_id) }}">
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-md-4">
                                                                        <div class="form-group form-input">
                                                                            <label class="form-label">{{ __("common.date_time") }}</label>
                                                                            <input type="text" id="fk_atar_so_datetime"
                                                                                name="fk_atar_so_datetime"
                                                                                value="{{ Displaydatetimeformat(now()) }}"
                                                                                disabled class="form-control datepicker">
                                                                        </div>
                                                                    </div>
                                                                    <input type="hidden" id="fk_atar_so_login_id"
                                                                        name="fk_atar_so_login_id"
                                                                        value="{{ $atarData->atar_reporter_id }}">
                                                                    <div class="col-md-12 mt-2">
                                                                        <div class="form-group form-input">
                                                                            <label class="form-label require">{{ __("common.reason") }}</label>
                                                                            @php
                                                                                $atarResName = $canAtarReviewer ? 'atar_reviewer_res' : ($canAtarVerifier ? 'atar_verifier_res' : 'atar_approver_res');
                                                                            @endphp
                                                                            <textarea id="{{ $atarResName }}" class="form-control" name='{{ $atarResName }}' rows="4"
                                                                                cols="4"></textarea>
                                                                            <span
                                                                                class="text-danger {{ $atarResName }}_error"
                                                                                style="font-size: 12px;"></span>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <input type="hidden" name="fk_hira_so_login_id" value="{{ Auth::user()->id }}">
                                                                <input type="hidden" name="fk_hira_so_des_id"   value="{{ Auth::user()->designation_id }}">
                                                                <input type="hidden" name="fk_hira_so_role_id" value="{{ getroleuserid($user_id) }}">
                                                                <input type="hidden" name="aisi_login_id" value="{{ $atarData->atar_assign_hod_id }}" />
                                                                <input type="hidden" name="aisi_role_id"   value="{{ $atarData->atar_assign_hod_type_id }}" />
                                                                <input type="hidden" name="aisi_report_dt"  value="{{ now() }}" />
                                                                <input type="hidden" name="aisi_desc" value="{{ $atarData->atar_assign_hod_desc }}" />
                                                                <input type="hidden" name="aisi_target_date"   value="{{ $atarData->atar_final_tar_date_time }}" />
                                                                <input type="hidden" name="atar_auto_id"  id="atar_auto_id"  value="{{ $atarData->atar_auto_id }}">
                                                            </div>
                                                            <div class="form-group m-t-10" style="text-align: center;">
                                                                <div class="col-sm-offset-2 col-sm-12 submit-button">
                                                                    <input type="submit" class="btn btn-success submit-buttons"
                                                                        name="approve" value="Approve" />
                                                                    <input type="submit" class="btn btn-danger submit-buttons"
                                                                        name="reject" value="Reject" />
                                                                </div>
                                                            </div>
                                                        </div>
                                                    @endif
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
@push('script')
    <script type="text/javascript">
        var eventDept = '{{ $atarData->atar_department_id }}';
        if (eventDept != '') {
            getdhDetails(eventDept);
        }
        function getdhDetails(eventDept) {
            if (eventDept) {
                $.ajax({
                    url: "{{ admin_url('employee/getDeptHead') }}/" + eventDept,
                    type: 'GET',
                    dataType: 'json',
                    success: function(data) {
                        $('#atar_assign_unit_id').empty().append(
                            '<option value="">{{ __("hira.select_department_head") }}</option>');
                        $.each(data, function(key, value) {
                            // console.log(JSON.stringify(value.id));
                            $('#atar_assign_unit_id').append('<option value="' + value.user_id + '">' + value
                                .emp_name + '</option>');
                        });
                        $('#atar_assign_unit_id').trigger('change.');
                    },
                    error: function(xhr) {
                        alert('{{ __('common.er_fet_dep') }}');
                    }
                });
            } else {
                $('#atar_assign_unit_id').empty().append('<option value="">{{ __("hira.select_department_head") }}</option>');
                $('#atar_assign_unit_id').trigger('change.');
            }
        }
        function dateData() {
            $(".datepicker").datepicker({
                autoclose: true,
                startDate: new Date(),
                format: 'dd-mm-yyyy'
            }).on('changeDate', function(selected) {
                var minDate = new Date(selected.date.valueOf());
            });
        }
        $(document).on('click', '.addMorcerti', function(e) {
            e.preventDefault();
            let newFields = `
            <div class="col-sm-4 mt-3">
                <span class="float-right removeCertinew "><i class="fa fa-trash text-danger" style="color:red!important;cursor:pointer;"></i></span>
                <div class="form-group form-input">
                    <div class="fileinput fileinput-new" data-provides="fileinput">
                        <div class="fileinput-preview img-thumbnail" data-trigger="fileinput" style="width: 200px; height: 150px;">
                            <img src="{{ asset('assets/images/photo.png') }}" />
                        </div>
                        <div style="margin-right: 5px;">
                            <span class="btn-file" style="display: inline-block;">
                                <span class="btn btn-sm btn-primary fileinput-new">{{ __("common.upload_attachment") }}</span>
                                <span class="btn btn-sm btn-warning fileinput-exists">{{ __('common.change_img') }}</span>
                                <input type="file" name="useeafterfix[]" class="form-control other_competency_certi" accept="image/*,application/pdf"><br>
                                <span class="text-danger other_competency_certi_error" style="font-size: 12px;"></span>
                            </span>
                        </div>
                    </div>
                    <span class="error fileuploaderror"></span>
                </div>
            </div>
        `;
            $('.competency-details .row').append(newFields);
        });
        $(document).on('click', '.removeCertinew', function() {
            $(this).closest('.col-sm-4').remove();
        });
        $(document).ready(function() {
            $(".status_post").hide();
            $('#atar_app_statusS').on('change', function() {
                //  alert(this.value);
                if (this.value == 4) {
                    $(".status_post").show();
                    dateData();
                } else {
                    $(".status_post").hide();
                }
            }).trigger("change");
        });
        $('#atarView').on('submit', function() {
            $('#atar_assigner_target_date_hidden').val($('#atar_assigner_target_date').val());
        });
        $(document).ready(function() {
            $('#atarView').validate({
                ignore: [],
                rules: {
                    atar_assigner_id: {
                        required: true
                    },
                    assigner_desc: {
                        required: true,
                        minlength: 3,
                        maxlength: 255,
                        normalizer: function(value) {
                            return $.trim(value);
                        },
                    },
                    atar_risk_id: {
                        required: true
                    },
                    atar_assigner_desc: {
                        required: true,
                        minlength: 3,
                        maxlength: 255,
                        normalizer: function(value) {
                            return $.trim(value);
                        },
                    },
                    atar_assign_unit_id: {
                        required: function() {
                            return $("#atar_app_statusS").val() != 9 && $("#atar_app_statusS").val() !=
                                2;
                        }
                    },
                    atar_assigner_target_date: {
                        required: function() {
                            return $("#atar_app_statusS").val() != 9 && $("#atar_app_statusS").val() !=
                                2;
                        }
                    },
                    atar_app_statusS: {
                        required: true
                    },
                    assigner_description: {
                        required: true,
                        minlength: 3,
                        maxlength: 255,
                        normalizer: function(value) {
                            return $.trim(value);
                        },
                    },
                    atar_reviewer_res: {
                        required: true,
                        minlength: 3,
                        maxlength: 255,
                        normalizer: function(value) {
                            return $.trim(value);
                        },
                    },
                    atar_verifier_res: {
                        required: true,
                        minlength: 3,
                        maxlength: 255,
                        normalizer: function(value) {
                            return $.trim(value);
                        },
                    },
                    atar_approver_res: {
                        required: true,
                        minlength: 3,
                        maxlength: 255,
                        normalizer: function(value) {
                            return $.trim(value);
                        },
                    },
                    'useeafterfix[]': {
                        required: function() {
                            return $('input[name="useeafterfix[]"]').filter(function() {
                                return this.value !== "";
                            }).length === 0;
                        },
                        extension: "jpg|jpeg|png|gif|bmp",
                    },
                    atar_hsse_es_type_id: {
                        required: true
                    },
                },
                messages: {
                    atar_assigner_id: {
                        required: "{{ __('hira.select_assignee') }}"
                    },
                    assigner_desc: {
                        required: "{{ __('common.res_req') }}",
                        minlength: "{{ __('common.minchar') }}",
                        maxlength: "{{ __('hira.val_max_255_chars') }}",
                    },
                    atar_assign_unit_id: {
                        required: "{{ __('hira.select_department_head') }}"
                    },
                    atar_assigner_target_date: {
                        required: "{{ __('common.target_date') }}"
                    },
                    atar_app_statusS: {
                        required: "{{ __('common.select_status') }}"
                    },
                    atar_assigner_desc: {
                        required: "{{ __('common.des_req') }}",
                        minlength: "{{ __('common.minchar') }}",
                        maxlength: "{{ __('hira.val_max_255_chars') }}"
                    },
                    assigner_description: {
                        required: "{{ __('common.des_req') }}",
                        minlength: "{{ __('common.minchar') }}",
                        maxlength: "{{ __('hira.val_max_255_chars') }}"
                    },
                    atar_reviewer_res: {
                        required: "{{ __('common.res_req') }}",
                        minlength: "{{ __('common.minchar') }}",
                        maxlength: "{{ __('hira.val_max_255_chars') }}"
                    },
                    atar_verifier_res: {
                        required: "{{ __('common.res_req') }}",
                        minlength: "{{ __('common.minchar') }}",
                        maxlength: "{{ __('hira.val_max_255_chars') }}"
                    },
                    atar_approver_res: {
                        required: "{{ __('common.res_req') }}",
                        minlength: "{{ __('common.minchar') }}",
                        maxlength: "{{ __('hira.val_max_255_chars') }}"
                    },
                    'useeafterfix[]': {
                        required: "{{ __('common.image_upload_required') }}",
                        extension: "{{ __('common.valid_image_only') }}",
                    },
                    atar_hsse_es_type_id: {
                        required: "{{ __('common.res_req') }}"
                    },
                },
                errorElement: 'span',
                errorPlacement: function(error, element) {
                    error.addClass('invalid-feedback');
                    if (element.hasClass('select2')) {
                        error.insertAfter(element.next('.select2')); // ✅ FIX
                    } else {
                        element.closest('.form-input').append(error);
                    }
                },
                highlight: function(element) {
                    if ($(element).hasClass('select2')) {
                        $(element).next('.select2').find('.select2-selection').addClass('is-invalid');
                    } else {
                        $(element).addClass('is-invalid');
                    }
                },
                unhighlight: function(element) {
                    if ($(element).hasClass('select2')) {
                        $(element).next('.select2').find('.select2-selection').removeClass(
                            'is-invalid');
                    } else {
                        $(element).removeClass('is-invalid');
                    }
                },
                submitHandler: function(form) {
                    for (instance in CKEDITOR.instances) {
                        CKEDITOR.instances[instance].updateElement();
                    }
                    form.submit();
                },
            });
        });
    </script>
@endpush
