@extends('admin.layouts.layout')
@section('title', __('legal.view_legal_compliance'))
@section('pageurl', admin_url('legal_compliance/list'))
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
                            <li class="breadcrumb-item">{{ __('legal.legal_compliance_management') }}</li>
                            <li class="breadcrumb-item"><a href="{{ admin_url('legal_compliance/list') }}"
                                    class="">{{ __('legal.legal_compliance_list') }}</a></li>
                            <li class="breadcrumb-item active" aria-current="page">{{ __('legal.legal_compliance_view') }}</li>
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
                                            <h5 class="card-title">{{ __('legal.legal_compliance_view') }}</h5>
                                        </div>
                                        <div class="ms-auto">
                                            <x-button-back href="{{ admin_url('legal_compliance/list') }}"></x-button-back>
                                        </div>
                                    </div>
                                </div>
                                <div class="card">
                                    <div class="card-body ">
                                        @php
                                            $Permission = PERMIS;
                                            $url = '';
                                            if (isset($LegalComplianceData)) {
                                                if (
                                                    $LegalComplianceData->atar_app_status == 1 ||
                                                    $LegalComplianceData->atar_app_status == 8 ||
                                                    $LegalComplianceData->atar_app_status == 7
                                                ) {
                                                    $url = 'legal_compliance/add/saveStatus';
                                                } elseif (
                                                    $LegalComplianceData->atar_app_status == 5 ||
                                                    $LegalComplianceData->atar_app_status == 10
                                                ) {
                                                    $url = 'legal_compliance/add/saveFinalApproveDetails';
                                                }
                                            }
                                        @endphp
                                        <form method="POST" id="legalView" action="{{ admin_url($url) }}"
                                            enctype="multipart/form-data">
                                            @csrf
                                            <div class="row">
                                                <!-- Personal Details Card -->
                                                <div class="col-12">
                                                    <div class="card p-3">
                                                        <div class="container-bg p-9">
                                                            <b>{{ __('common.basic_detail') }}</b>
                                                        </div>
                                                        <div class="card-body p-0">
                                                            <div class="table-responsive table-bordered">
                                                                <table class="table"
                                                                    style="width: 100%; margin-bottom: 0;">
                                                                    <tbody>
                                                                        <tr>
                                                                            <td style="width: 20%; text-align: left;">
                                                                                <b>{{ __('legal.legal_compliance_id') }}</b>
                                                                            </td>
                                                                            <td style="width: 5%; text-align: center;">:
                                                                            </td>
                                                                            <td style="width: 25%; text-align: left;">
                                                                                {{ $LegalComplianceData->atar_id }}
                                                                            </td>
                                                                            <td style="width: 20%; text-align: left;">
                                                                                <b>{{ __('common.reporter_name') }}</b>
                                                                            </td>
                                                                            <td style="width: 5%; text-align: center;">:
                                                                            </td>
                                                                            <td style="width: 25%; text-align: left;">
                                                                                {{ getUsername($LegalComplianceData->atar_reporter_id) }}
                                                                                <input type="hidden"
                                                                                    id="supperviser_reporter_id"
                                                                                    name="supperviser_reporter_id"
                                                                                    value="{{ $LegalComplianceData->atar_reporter_id }}">
                                                                            </td>
                                                                        </tr>
                                                                        <tr>
                                                                            <td style="width: 20%; text-align: left;">
                                                                                <b>{{ __('common.reporter_dis') }}</b>
                                                                            </td>
                                                                            <td style="width: 5%; text-align: center;">:
                                                                            </td>
                                                                            <td style="width: 25%; text-align: left;">
                                                                                {{ getDesignationname($LegalComplianceData->atar_reporter_desg_id) }}
                                                                                <input type="hidden"
                                                                                    id="fk_atar_supervisor_des_id"
                                                                                    name="fk_atar_supervisor_des_id"
                                                                                    value="{{ $LegalComplianceData->atar_reporter_desg_id }}">
                                                                            </td>
                                                                            <td style="width: 20%; text-align: left;">
                                                                                <b>{{ __('common.reported_date_time') }}</b>
                                                                            </td>
                                                                            <td style="width: 5%; text-align: center;">:
                                                                            </td>
                                                                            <td style="width: 25%; text-align: left;">
                                                                                {{ Displaydatetimeformat($LegalComplianceData->atar_report_datetime) }}
                                                                            </td>
                                                                        </tr>
                                                                        <tr>
                                                                            <td style="width: 20%; text-align: left;">
                                                                                <b>{{ __('common.company_name') }}</b>
                                                                            </td>
                                                                            <td style="width: 5%; text-align: center;">:
                                                                            </td>
                                                                            <td style="width: 25%; text-align: left;">
                                                                                {{ getCompanyname(isset($LegalComplianceData->atar_comp_id) ? $LegalComplianceData->atar_comp_id : '-') }}
                                                                            </td>
                                                                            <td style="width: 20%; text-align: left;">
                                                                                <b>{{ __('common.loc_name') }}</b>
                                                                            </td>
                                                                            <td style="width: 5%; text-align: center;">:
                                                                            </td>
                                                                            <td style="width: 25%; text-align: left;">
                                                                                {{ getLocationname(isset($LegalComplianceData->atar_spec_loc_id) ? $LegalComplianceData->atar_spec_loc_id : '-') }}
                                                                            </td>
                                                                        </tr>
                                                                        <tr>
                                                                            <td style="width: 20%; text-align: left;">
                                                                                <b>{{ __('common.unit_name') }}</b>
                                                                            </td>
                                                                            <td style="width: 5%; text-align: center;">:
                                                                            </td>
                                                                            <td style="width: 25%; text-align: left;">
                                                                                {{ getUnitname(isset($LegalComplianceData->atar_loc_id) ? $LegalComplianceData->atar_loc_id : '-') }}
                                                                            </td>
                                                                            <td style="width: 20%; text-align: left;">
                                                                                <b>{{ __('common.dept_name') }}</b>
                                                                            </td>
                                                                            <td style="width: 5%; text-align: center;">:
                                                                            </td>
                                                                            <td style="width: 25%; text-align: left;">
                                                                                {{ getDepartment(isset($LegalComplianceData->atar_dept_id) ? $LegalComplianceData->atar_dept_id : '-') }}
                                                                            </td>
                                                                        </tr>
                                                                        <tr>
                                                                            <td style="width: 20%; text-align: left;">
                                                                                <b>{{ __('legal.date_of_legal_compliance') }}</b>
                                                                            </td>
                                                                            <td style="width: 5%; text-align: center;">:
                                                                            </td>
                                                                            <td style="width: 25%; text-align: left;">
                                                                                {{ Displaydateformat($LegalComplianceData->atar_report_datetime) }}
                                                                            </td>
                                                                            <td style="width: 20%; text-align: left;">
                                                                                <b>{{ __('legal.legal_compliance_description') }}</b>
                                                                            </td>
                                                                            <td style="width: 5%; text-align: center;">:
                                                                            </td>
                                                                            <td style="width: 25%; text-align: left;">
                                                                                {{ trim(html_entity_decode(strip_tags($LegalComplianceData->atar_imp_desc))) }}
                                                                            </td>
                                                                        </tr>
                                                                    </tbody>
                                                                </table>
                                                            </div>
                                                            @if ($image->isNotEmpty())
                                                                <label class="mt-2 mb-2 ml-2">&nbsp;&nbsp;&nbsp;{{ __('legal.uploads') }}
                                                                </label>
                                                                <div class="row col-md-12 ms-2">
                                                                    @foreach ($image as $images)
                                                                        <div class="col-md-3 mb-2">
                                                                            <div class="fileinput-preview img-thumbnail"
                                                                                style="width: 200px; height: 150px; text-align: center;">
                                                                                @if (!empty($images->atar_file_path))
                                                                                    @php
                                                                                        $filePath =
                                                                                            $images->atar_file_path;
                                                                                        $fileFullpath = asset(
                                                                                            $filePath,
                                                                                        );
                                                                                        $extension = strtolower(
                                                                                            pathinfo(
                                                                                                $filePath,
                                                                                                PATHINFO_EXTENSION,
                                                                                            ),
                                                                                        );
                                                                                        $imageExtensions = [
                                                                                            'jpg',
                                                                                            'jpeg',
                                                                                            'png',
                                                                                        ];
                                                                                    @endphp
                                                                                    @if (in_array($extension, $imageExtensions))
                                                                                        {{-- IMAGE PREVIEW --}}
                                                                                        <a data-fancybox="gallery"
                                                                                            href="{{ $fileFullpath }}">
                                                                                            <img src="{{ $fileFullpath }}"
                                                                                                alt="{{ __('legal.legal_compliance_image') }}"
                                                                                                style="max-width: 100%; max-height: 100%; border-radius: 5px;" />
                                                                                        </a>
                                                                                    @else
                                                                                        {{-- DOCUMENT VIEW --}}
                                                                                        <div class="text-center">
                                                                                            @if ($extension == 'pdf')
                                                                                                <i
                                                                                                    class="fa fa-file-pdf-o text-danger fa-3x"></i>
                                                                                            @elseif(in_array($extension, ['doc', 'docx']))
                                                                                                <i
                                                                                                    class="fa fa-file-word-o text-primary fa-3x"></i>
                                                                                            @elseif(in_array($extension, ['xls', 'xlsx']))
                                                                                                <i
                                                                                                    class="fa fa-file-excel-o text-success fa-3x"></i>
                                                                                            @else
                                                                                                <i
                                                                                                    class="fa fa-file-o fa-3x"></i>
                                                                                            @endif
                                                                                            <br>
                                                                                            <a href="{{ $fileFullpath }}"
                                                                                                target="_blank">{{ __('legal.view_file') }}</a>
                                                                                        </div>
                                                                                    @endif
                                                                                @else
                                                                                    {{-- DEFAULT IMAGE --}}
                                                                                    <img src="{{ asset('assets/images/photo.png') }}"
                                                                                        alt="{{ __('legal.no_file_selected') }}"
                                                                                        style="max-width: 100%; max-height: 100%; border-radius: 5px;" />
                                                                                @endif
                                                                            </div>
                                                                        </div>
                                                                    @endforeach
                                                                </div>
                                                            @endif
                                                        </div>
                                                    </div>
                                                    @if($atarlogstatus->isNotEmpty())
                                                        <div class="card p-3">
                                                            <div class="container-bg p-9">
                                                                <b>{{ __('legal.approval_details') }}</b>
                                                            </div>
                                                            <div class="card-body p-0">
                                                                <div class="table-responsive table-bordered">
                                                                    @foreach ($atarlogstatus as $lgesc)
                                                                        <table class="table mt-2"
                                                                            style="width: 100%; margin-bottom: 0;">
                                                                            <tbody>
                                                                                <tr>
                                                                                    <td
                                                                                        style="width: 20%; text-align: left;">
                                                                                        <b>{{ __('legal.approved_by') }}</b>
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
                                                                                        <b>{{ __('legal.approved_person_role') }}</b>
                                                                                    </td>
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
                                                                                        <b>{{ __('legal.approved_person_designation') }}</b>
                                                                                    </td>
                                                                                    <td
                                                                                        style="width: 5%; text-align: center;">
                                                                                        :</td>
                                                                                    <td
                                                                                        style="width: 25%; text-align: left;">
                                                                                        {{ getDesignationname($lgesc->fk_atar_hsse_assigner_des_id) }}
                                                                                    </td>
                                                                                    <td
                                                                                        style="width: 20%; text-align: left;">
                                                                                        <b>{{ __('legal.approved_date_time') }}</b>
                                                                                    </td>
                                                                                    <td
                                                                                        style="width: 5%; text-align: center;">
                                                                                        :</td>
                                                                                    <td
                                                                                        style="width: 25%; text-align: left;">
                                                                                        {{ Displaydatetimeformat($lgesc->created_at) }}
                                                                                    </td>
                                                                                </tr>
                                                                                @if($lgesc->atar_assigned_type_id == 1)
                                                                                    <tr>
                                                                                        <td style="width: 20%; text-align: left;"><b>{{ __('common.dept_list') }}</b>
                                                                                        </td>
                                                                                        <td style="width: 5%; text-align: center;">:</td>
                                                                                        <td style="width: 25%; text-align: left;">
                                                                                            {{ implode(', ', array_map(fn($id) => getDepartment($id), explode(',', $lgesc->mul_dep))) }}
                                                                                        </td>
                                                                                        <td
                                                                                            style="width: 20%; text-align: left;">
                                                                                            <b>{{ __('legal.assigned_employees') }}</b>
                                                                                        </td>
                                                                                        <td
                                                                                            style="width: 5%; text-align: center;">
                                                                                            :</td>
                                                                                        <td
                                                                                            style="width: 25%; text-align: left;">
                                                                                            {{ implode(', ', array_map(fn($id) => getUsername($id), explode(',', $lgesc->mul_emp))) }}
                                                                                        </td>
                                                                                    </tr>
                                                                                @endif
                                                                                @if($lgesc->atar_assigned_type_id == 1)
                                                                                    <tr>
                                                                                        <td
                                                                                            style="width: 20%; text-align: left;">
                                                                                            <b>{{ __('legal.renewal_date') }}</b>
                                                                                        </td>
                                                                                        <td
                                                                                            style="width: 5%; text-align: center;">
                                                                                            :</td>
                                                                                        <td
                                                                                            style="width: 25%; text-align: left;">
                                                                                            {{ Displaydateformat($lgesc->fk_atar_new_target_date) }}
                                                                                        </td>
                                                                                        <td
                                                                                            style="width: 20%; text-align: left;">
                                                                                            <b>{{ __('legal.approval_status') }}</b>
                                                                                        </td>
                                                                                        <td
                                                                                            style="width: 5%; text-align: center;">
                                                                                            :</td>
                                                                                        <td
                                                                                            style="width: 25%; text-align: left;">
                                                                                            @if ($lgesc->atar_assigned_type_id == 1)
                                                                                                <span
                                                                                                    class="badge bg-success">{{ __('common.approved') }}</span>
                                                                                            @elseif($lgesc->atar_assigned_type_id == 2)
                                                                                                <span
                                                                                                    class="badge bg-danger">{{ __('common.rejected') }}</span>
                                                                                            @else
                                                                                                    <span
                                                                                                    class="badge bg-danger">{{ __('legal.overdue') }}</span>
                                                                                            @endif
                                                                                        </td>
                                                                                    </tr>
                                                                                @else
                                                                                    <tr>
                                                                                        <td
                                                                                            style="width: 20%; text-align: left;">
                                                                                            <b>{{ __('legal.approval_status') }}</b>
                                                                                        </td>
                                                                                        <td
                                                                                            style="width: 5%; text-align: center;">
                                                                                            :</td>
                                                                                        <td
                                                                                            style="width: 25%; text-align: left; " colspan="4">
                                                                                            @if ($lgesc->atar_assigned_type_id == 1)
                                                                                                <span
                                                                                                    class="badge bg-success">{{ __('common.approved') }}</span>
                                                                                            @elseif($lgesc->atar_assigned_type_id == 2)
                                                                                                <span
                                                                                                    class="badge bg-danger">{{ __('common.rejected') }}</span>
                                                                                            @else
                                                                                                    <span
                                                                                                    class="badge bg-danger">{{ __('legal.overdue') }}</span>
                                                                                            @endif
                                                                                        </td>
                                                                                    </tr>
                                                                                @endif
                                                                                <tr>
                                                                                    <td
                                                                                        style="width: 20%; text-align: left;">
                                                                                        <b>{{ __('common.reason') }}</b>
                                                                                    </td>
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
                                                    @if ($getLegalfinalApproval->isNotEmpty())
                                                        <div class="card p-3">
                                                            <div class="container-bg p-9">
                                                                <b>{{ __('legal.approval_approver_details') }}</b>
                                                            </div>
                                                            @foreach ($getLegalfinalApproval as $finalapproval)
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
                                                                                            <span
                                                                                                class="badge bg-success">{{ __('common.approved') }}</span>
                                                                                        @else
                                                                                            <span
                                                                                                class="badge bg-danger">{{ __('common.rejected') }}</span>
                                                                                        @endif
                                                                                    </td>
                                                                                    <td
                                                                                        style="width: 20%; text-align: left;">
                                                                                        <b>{{ __('legal.approved_rejected_date_time') }}</b>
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
                                                                                            value="{{ $LegalComplianceData->atar_reporter_id }}">
                                                                                    </td>
                                                                                </tr>
                                                                                <tr>
                                                                                    <td
                                                                                        style="width: 20%; text-align: left;">
                                                                                        <b>{{ __('common.app_rej_by') }}</b>
                                                                                    </td>
                                                                                    <td
                                                                                        style="width: 5%; text-align: center;">
                                                                                        :</td>
                                                                                    <td
                                                                                        style="width: 25%; text-align: left;">
                                                                                        {{ getUsername($finalapproval->exec_login_id) }}
                                                                                    </td>
                                                                                    <td
                                                                                        style="width: 20%; text-align: left;">
                                                                                        <b>{{ __('legal.approver_rejecter_designation') }}</b>
                                                                                    </td>
                                                                                    <td
                                                                                        style="width: 5%; text-align: center;">
                                                                                        :</td>
                                                                                    <td
                                                                                        style="width: 25%; text-align: left;">
                                                                                        {{ getDesignationname($finalapproval->fk_uh_des_id) }}
                                                                                    </td>
                                                                                </tr>
                                                                                @if ($finalapproval->approval_type_id == 1)
                                                                                    <tr>
                                                                                        <td
                                                                                            style="width: 20%; text-align: left;">
                                                                                            <b> {{ __('common.app_res') }}</b></td>
                                                                                        <td
                                                                                            style="width: 5%; text-align: center;">
                                                                                            :</td>
                                                                                        <td style="width: 75%; text-align: left;"
                                                                                            colspan="5">
                                                                                            {{ $finalapproval->fk_uh_app_desc }}
                                                                                        </td>
                                                                                    </tr>
                                                                                @endif
                                                                                @if ($finalapproval->approval_type_id == 2)
                                                                                    <tr>
                                                                                        <td
                                                                                            style="width: 20%; text-align: left;">
                                                                                            <b>{{ __('legal.rejected_reason') }}</b>
                                                                                        </td>
                                                                                        <td
                                                                                            style="width: 5%; text-align: center;">
                                                                                            :</td>
                                                                                        <td style="width: 75%; text-align: left;"
                                                                                            colspan="5">
                                                                                            {{ $finalapproval->fk_uh_rej_desc }}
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
                                                    @php
                                                        $user_id = Auth::id();
                                                        $userRoleId = getUserRoleId($user_id);
                                                    @endphp
                                                    @if (
                                                        ($LegalComplianceData->atar_app_status == 8 || $LegalComplianceData->atar_app_status == 7) &&
                                                            ($user_id == 1 || array_intersect($userRoleId, $Permission['view_ad'])))
                                                        <div class="card p-3">
                                                            <div class="container-bg p-9">
                                                                <b>{{ __('legal.status_details') }}</b>
                                                            </div>
                                                            <div class="card-body">
                                                                <div class="row">
                                                                    <input type="hidden" id="atar_auto_id"
                                                                        name="atar_auto_id"
                                                                        value="{{ $LegalComplianceData->atar_auto_id }}">
                                                                    <input type="hidden" id="atar_reporter_id"
                                                                        name="atar_reporter_id"
                                                                        value="{{ $LegalComplianceData->atar_reporter_id }}">
                                                                    <input type="hidden" id="reporter_role_id"
                                                                        name="reporter_role_id"
                                                                        value="{{ $userrole }}">
                                                                    <div class="col-md-4">
                                                                        <label
                                                                            class="form-label require">{{ __('common.status') }}</label>
                                                                        <select class="form-control select2"
                                                                            checkSelect="select2" name="atar_app_statusS"
                                                                            id="atar_app_statusS"
                                                                            style="width: 100%">
                                                                            <option value="">{{ __('common.select_status') }}</option>
                                                                            <option value="5"
                                                                                {{ $LegalComplianceData->approval_status == '5' ? 'selected' : '' }}>
                                                                                {{ __('legal.accept') }}</option>
                                                                            <option value="9"
                                                                                {{ $LegalComplianceData->approval_status == '9' ? 'selected' : '' }}>
                                                                                {{ __('common.reject') }}</option>
                                                                        </select>
                                                                    </div>
                                                                    @if ($LegalComplianceData->atar_app_status == 8 || $LegalComplianceData->atar_app_status == 7)
                                                                        <input type="hidden" name="atar_app_status_data"
                                                                            value="{{ $LegalComplianceData->atar_app_status_data }}">
                                                                    @endif
                                                                    <div class="row status_post">
                                                                        <div class="col-md-4 mt-3">
                                                                            <div class="form-group form-input">
                                                                                <label class="form-label require">{{ __('common.dept_name') }}</label>
                                                                                <select name="department[]" id="department"
                                                                                    class="form-control select2" multiple style="width: 100%">
                                                                                    <option value="">{{ __('common.select_dept') }}
                                                                                    </option>
                                                                                </select>
                                                                                <span class="text-danger department_error"
                                                                                    style="font-size: 12px;"></span>
                                                                            </div>
                                                                        </div>
                                                                        <div class="col-md-4 mt-3">
                                                                            <div class="form-group form-input">
                                                                                <label class="form-label require">{{ __('common.employee') }}</label>
                                                                                <select name="employee[]" id="employee"
                                                                                    class="form-control select2" multiple style="width: 100%">
                                                                                </select>
                                                                                <span class="text-danger employee_error" style="font-size: 12px;"></span>
                                                                            </div>
                                                                        </div>
                                                                        <div class="col-md-4 mt-3">
                                                                            <div class="form-group form-input">
                                                                                <label class="form-label require">{{ __('legal.renewal_date') }}</label>
                                                                                <input type="text" name="atar_assigner_target_date"
                                                                                    class="form-control datepicker">
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <div class="col-md-12 mt-2">
                                                                    <div class="form-group form-input">
                                                                        <label class="form-label require">{{ __('common.remarks') }}</label>
                                                                       <textarea id="assigner_desc"
                                                                            class="form-control"
                                                                            name="assigner_desc"
                                                                            rows="4" cols="4">{{ $LegalComplianceData->atar_hsse_descr ?? '' }}</textarea>
                                                                        <span
                                                                            class="text-danger other_cert_start_date_error"
                                                                            style="font-size: 12px;"></span>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="submit-button text-center">
                                                                <x-button-submit class="submit"></x-button-submit>
                                                            </div>
                                                        </div>
                                                    @elseif($LegalComplianceData->atar_app_status == 1 && ($user_id == 1 || array_intersect($userRoleId, $Permission['view_ad'])))
                                                        <div class="card p-3">
                                                            <div class="container-bg p-9">
                                                                <b>{{ __('legal.status_details') }}</b>
                                                            </div>
                                                            <div class="card-body">
                                                                <div class="row">
                                                                    <input type="hidden" id="atar_auto_id"
                                                                        name="atar_auto_id"
                                                                        value="{{ $LegalComplianceData->atar_auto_id }}">
                                                                    <input type="hidden" id="atar_reporter_id"
                                                                        name="atar_reporter_id"
                                                                        value="{{ $LegalComplianceData->atar_reporter_id }}">
                                                                    <input type="hidden" id="reporter_role_id"
                                                                        name="reporter_role_id"
                                                                        value="{{ $userrole }}">
                                                                    <div class="col-md-4">
                                                                        <label
                                                                            class="form-label require">{{ __('common.status') }}</label>
                                                                        <select class="form-control select2"
                                                                            checkSelect="select2" name="atar_app_statusS"
                                                                            id="atar_app_statusS"
                                                                            style="width: 100%">
                                                                            <option value="">{{ __('common.select_status') }}</option>
                                                                            <option value="5">
                                                                                {{ __('legal.accept') }}</option>
                                                                            <option value="9">
                                                                                {{ __('common.reject') }}</option>
                                                                        </select>
                                                                    </div>
                                                                    @if ($LegalComplianceData->atar_app_status == 8 || $LegalComplianceData->atar_app_status == 7)
                                                                        <input type="hidden" name="atar_app_status_data"
                                                                            value="{{ $LegalComplianceData->atar_app_status_data }}">
                                                                    @endif
                                                                    <div class="row status_post">
                                                                        <div class="col-md-4 mt-3">
                                                                            <div class="form-group form-input">
                                                                                <label class="form-label require">{{ __('common.dept_name') }}</label>
                                                                                <select name="department[]" id="department"
                                                                                    class="form-control select2" multiple style="width: 100%">
                                                                                    <option value="">{{ __('common.select_dept') }}
                                                                                    </option>
                                                                                </select>
                                                                                <span class="text-danger department_error"
                                                                                    style="font-size: 12px;"></span>
                                                                            </div>
                                                                        </div>
                                                                        <div class="col-md-4 mt-3">
                                                                            <div class="form-group form-input">
                                                                                <label class="form-label require">{{ __('common.employee') }}</label>
                                                                                <select name="employee[]" id="employee"
                                                                                    class="form-control select2" multiple style="width: 100%">
                                                                                </select>
                                                                                <span class="text-danger employee_error" style="font-size: 12px;"></span>
                                                                            </div>
                                                                        </div>
                                                                        <div class="col-md-4 mt-3">
                                                                            <div class="form-group form-input">
                                                                                <label class="form-label require">{{ __('legal.renewal_date') }}</label>
                                                                                <input type="text" name="atar_assigner_target_date"
                                                                                    class="form-control datepicker">
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <div class="col-md-12 mt-2">
                                                                    <div class="form-group form-input">
                                                                        <label class="form-label require">{{ __('common.remarks') }}</label>
                                                                       <textarea id="assigner_desc"
                                                                            class="form-control"
                                                                            name="assigner_desc"
                                                                            rows="4" cols="4"></textarea>
                                                                        <span
                                                                            class="text-danger other_cert_start_date_error"
                                                                            style="font-size: 12px;"></span>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="submit-button text-center">
                                                                <x-button-submit class="submit"></x-button-submit>
                                                            </div>
                                                        </div>
                                                    @endif
                                                    @if (
                                                        ($LegalComplianceData->atar_app_status == 5 && array_intersect($userRoleId, $Permission['approve'])) ||
                                                            ($LegalComplianceData->atar_app_status == 5 && $user_id == 1))
                                                        <div class="card p-3">
                                                            <div class="container-bg p-9">
                                                                <b>{{ __('common.app_doc') }}</b>
                                                            </div>
                                                            <div class="card-body">
                                                                <div class="row">
                                                                    <div class="col-md-4">
                                                                        <div class="form-group form-input">
                                                                            <label class="form-label">{{ __('common.name') }}</label>
                                                                            <input type="text" readonly name="so_name"
                                                                                id='so_name' class="form-control"
                                                                                value="{{ getUsername($user_id) }}">
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-md-4">
                                                                        <div class="form-group form-input">
                                                                            <label class="form-label">{{ __('common.designation') }}</label>
                                                                            <input type="text" readonly
                                                                                name="so_desg_name" id='atar_by_des'
                                                                                class="form-control"
                                                                                value="{{ $Designation }}">
                                                                        </div>
                                                                    </div>
                                                                    <input type="hidden" id="fk_atar_so_role_id"
                                                                        name="fk_atar_so_role_id"
                                                                        value="{{ $LegalComplianceData->atar_reporter_type_id }}">
                                                                    <div class="col-md-4">
                                                                        <div class="form-group form-input">
                                                                            <label class="form-label">{{ __('common.date_and_time') }}</label>
                                                                            <input type="text" id="fk_atar_so_datetime"
                                                                                name="fk_atar_so_datetime"
                                                                                value="{{ Displaydatetimeformat(now()) }}"
                                                                                disabled class="form-control datepicker">
                                                                        </div>
                                                                    </div>
                                                                    <input type="hidden" id="fk_atar_so_login_id"
                                                                        name="fk_atar_so_login_id"
                                                                        value="{{ $LegalComplianceData->atar_reporter_id }}">
                                                                    <div class="col-md-12 mt-2">
                                                                        <div class="form-group form-input">
                                                                            <label
                                                                                class="form-label require">{{ __('common.reason') }}</label>
                                                                            <textarea id="atar_assign_hsse_desc" class="form-control" name='atar_assign_hsse_desc' rows="4"
                                                                                cols="4"></textarea>
                                                                            <span
                                                                                class="text-danger other_cert_start_date_error"
                                                                                style="font-size: 12px;"></span>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <input type="hidden" name="fk_obs_so_login_id"
                                                                    value="{{ $user_id }}">
                                                                <input type="hidden" name="fk_obs_so_des_id"
                                                                    value="{{ getEmployeedesignationid($user_id) }}">
                                                                <input type="hidden" name="fk_obs_so_role_id"
                                                                    value="{{ getroleuserid($user_id) }}">
                                                                <input type="hidden" name="aisi_login_id"
                                                                    value="{{ $LegalComplianceData->atar_assign_hod_id }}" />
                                                                <input type="hidden" name="aisi_role_id"
                                                                    value="{{ $LegalComplianceData->atar_assign_hod_type_id }}" />
                                                                <input type="hidden" name="aisi_report_dt"
                                                                    value="{{ now() }}" />
                                                                <input type="hidden" name="aisi_desc"
                                                                    value="{{ $LegalComplianceData->atar_assign_hod_desc }}" />
                                                                <input type="hidden" name="aisi_target_date"
                                                                    value="{{ $LegalComplianceData->atar_final_tar_date_time }}" />
                                                                <input type="hidden" name="atar_auto_id"
                                                                    id="atar_auto_id"
                                                                    value="{{ $LegalComplianceData->atar_auto_id }}">
                                                            </div>
                                                            <div class="form-group m-t-10" style="text-align: center;">
                                                                <div class="col-sm-offset-2 col-sm-12 submit-button">
                                                                    <button type="submit" class="btn btn-success submit-buttons" name="approve" value="Approve">
                                                                        {{ __('common.approve') }}
                                                                    </button>
                                                                    <button type="submit" class="btn btn-danger submit-buttons" name="reject" value="Reject">
                                                                        {{ __('common.reject') }}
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
        getmultidept("{{encryptId($LegalComplianceData->atar_loc_id)}}");
        let status = "{{ $LegalComplianceData->atar_app_status }}";
        let editEmpIds = (status != 1 && "{{ $LegalComplianceData->mul_emp }}")
            ? "{{ $LegalComplianceData->mul_emp }}".split(',')
            : [];
        let editDate = (status != 1)
            ? "{{ $LegalComplianceData->atar_final_tar_date_time }}"
            : "";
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
                                <span class="btn btn-sm btn-primary fileinput-new">{{ __('common.upload_attachment') }}</span>
                                <span class="btn btn-sm btn-warning fileinput-exists">{{ __('common.change') }}</span>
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
                if (this.value == 5) {
                    $(".status_post").show();
                    dateData();
                } else {
                    $(".status_post").hide();
                }
            }).trigger("change");
        });
        $('#legalView').on('submit', function() {
            $('#atar_assigner_target_date_hidden').val($('#atar_assigner_target_date').val());
        });
        $(document).ready(function() {
            $('#legalView').validate({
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
                            return $.trim(value); // 🔥 removes spaces before validation
                        }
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
                        }
                    },
                    'department[]': {
                        required: function() {
                            return $("#atar_app_statusS").val() != 9 && $("#atar_app_statusS").val() !=
                                2;
                        }
                    },
                    'employee[]': {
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
                        required: function() {
                            return !$('#atar_app_statusS').is(':disabled');
                        }
                    },
                    assigner_description: {
                        required: true
                    },
                    atar_assign_hsse_desc: {
                        required: true,
                        minlength: 3,
                        maxlength: 255,
                        normalizer: function(value) {
                            return $.trim(value);
                        }
                    },
                    'useeafterfix[]': {
                        required: function() {
                            return $('input[name="useeafterfix[]"]').filter(function() {
                                return this.value !== "";
                            }).length === 0;
                        },
                        extension: "pdf|doc|docx|xls|xlsx|jpg|jpeg|png",
                    },
                    atar_hsse_es_type_id: {
                        required: true
                    },
                },
                messages: {
                    atar_assigner_id: {
                        required: "{{ __('legal.select_assignee') }}"
                    },
                    assigner_desc: {
                        required: "{{ __('legal.select_remarks') }}",
                        minlength: "{{ __('legal.remarks_min_length') }}",
                        maxlength: "{{ __('legal.remarks_max_length') }}"
                    },
                    'department[]': {
                        required: "{{ __('common.select_dept') }}"
                    },
                    'employee[]': {
                        required: "{{ __('common.select_emp') }}"
                    },
                    atar_assigner_target_date: {
                        required: "{{ __('legal.select_target_date') }}"
                    },
                    atar_app_statusS: {
                        required: "{{ __('legal.please_select_status') }}"
                    },
                    atar_assigner_desc: {
                        required: "{{ __('common.des_req') }}",
                        minlength: "{{ __('legal.remarks_min_length') }}",
                        maxlength: "{{ __('legal.remarks_max_length') }}"
                    },
                    assigner_description: {
                        required: "{{ __('common.des_req') }}"
                    },
                    atar_assign_hsse_desc: {
                        required: "{{ __('common.res_req') }}",
                        minlength: "{{ __('legal.remarks_min_length') }}",
                        maxlength: "{{ __('legal.remarks_max_length') }}"
                    },
                    'useeafterfix[]': {
                        required: "{{ __('legal.upload_is_required') }}",
                        extension: "{{ __('common.doc_limit') }}",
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
        $(document).on("click", ".submit-buttons", function(e) {
            e.preventDefault();
            let btn = $(this);
            let btnName = btn.attr("name");
            let btnValue = btn.val();
            if (!$("#legalView").valid()) {
                return;
            }
            Swal.fire({
                title: "{{ __('common.are_you_sure') }}",
                text: "{{ __('legal.do_you_want_to_submit') }}",
                icon: "question",
                showCancelButton: true,
                confirmButtonColor: '#0cac1a',
                cancelButtonColor: '#d33',
                confirmButtonText: '{{ __('common.yes') }}',
                cancelButtonText: '{{ __('common.no') }}'
            }).then((result) => {
                if (result.isConfirmed) {
                    $("<input>")
                        .attr("type", "hidden")
                        .attr("name", btnName)
                        .val(btnValue)
                        .appendTo("#legalView");
                    $("#legalView")[0].submit();
                }
            });
        });
        $('#department').on('change', function() {
            var selected = $(this).val();
            if (selected && selected.includes('all')) {
                var allValues = [];
                $('#department option').each(function() {
                    if ($(this).val() !== 'all') {
                        allValues.push($(this).val());
                    }
                });
                $('#department').val(allValues).trigger('change');
            }
            var filtered = selected ? selected.filter(v => v !== 'all') : [];
            getEmployee(filtered);
        });
        function getmultidept(cont_unit) {
            if (cont_unit) {
                $.ajax({
                    url: "{{ admin_url('department/ajax-list') }}/" + cont_unit + "/0",
                    type: 'GET',
                    dataType: 'json',
                    success: function(data) {
                        var selectedDepartments = (status != 1) ? @json($selectedDepartment) : [];
                        console.log('Preselected Departments:', selectedDepartments);
                        var $department = $('#department').empty();
                        $.each(data, function(index, dept) {
                            var isSelected = selectedDepartments.includes(dept
                                .id.toString());
                            $department.append($('<option>', {
                                value: dept.id,
                                text: dept.name,
                                selected: isSelected
                            }));
                        });
                        $department.append($('<option>', {
                            value: 'all',
                            text: '{{ __('legal.select_all') }}'
                        }));
                        $department.trigger('change');
                    },
                    error: function() {
                        alert('{{ __('common.er_fet_dep') }}');
                    }
                });
            } else {
                $('#department').empty().append('<option value="">{{ __('common.select_dept') }}</option>')
                    .trigger('change');
            }
        }
        function getEmployee(deptIds) {
            $.ajax({
                type: 'GET',
                url: "{{ route('project_management.getmultemp') }}",
                data: {
                    'empIds[]': deptIds,
                    _token: '{{ csrf_token() }}'
                },
                success: function(response) {
                    var selectedEmployees = (status != 1) ? editEmpIds : [];
                    var $employeeSelect = $('#employee');
                    $employeeSelect.empty();
                    $.each(response.result, function(index, employee) {
                        var isSelected = selectedEmployees.includes(employee.user_id.toString());
                        $employeeSelect.append($('<option>', {
                            value: employee.user_id,
                            text: employee.emp_name,
                            selected: isSelected
                        }));
                    });
                    $employeeSelect.append($('<option>', {
                        value: 'all',
                        text: '{{ __('legal.select_all') }}'
                    }));
                    $employeeSelect.trigger('change.select2'); // 🔥 important
                }
            });
        }
        $(document).ready(function() {
            if (editDate) {
                let d = new Date(editDate);
                let formatted =
                    ("0" + d.getDate()).slice(-2) + "-" +
                    ("0" + (d.getMonth() + 1)).slice(-2) + "-" +
                    d.getFullYear();
                $('.datepicker').val(formatted);
            } else {
                $('.datepicker').val('');
            }
        });
        $('#employee').on('change', function() {
            var selected = $(this).val();
            if (selected && selected.includes('all')) {
                var allValues = [];
                $('#employee option').each(function() {
                    if ($(this).val() !== 'all') {
                        allValues.push($(this).val());
                    }
                });
                $('#employee').val(allValues).trigger('change.select2');
            }
        });
    </script>
@endpush
