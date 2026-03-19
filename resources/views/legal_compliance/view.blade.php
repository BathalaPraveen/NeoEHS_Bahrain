@extends('admin.layouts.layout')
@section('title', 'View Legal Compliance')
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
                            <li class="breadcrumb-item">Legal Compliance Management</li>
                            <li class="breadcrumb-item"><a href="{{ admin_url('legal_compliance/list') }}"
                                    class="">Legal Compliance List</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Legal Compliance view</li>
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
                                            <h5 class="card-title">Legal Compliance View</h5>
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
                                                    $LegalComplianceData->atar_app_status == 8
                                                ) {
                                                    $url = 'legal_compliance/add/saveStatus';
                                                } elseif (
                                                    $LegalComplianceData->atar_app_status == 4 ||
                                                    $LegalComplianceData->atar_app_status == 7
                                                ) {
                                                    $url = 'legal_compliance/add/action';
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
                                                            <b>Basic Details</b>
                                                        </div>
                                                        <div class="card-body p-0">
                                                            <div class="table-responsive table-bordered">
                                                                <table class="table"
                                                                    style="width: 100%; margin-bottom: 0;">
                                                                    <tbody>
                                                                        <tr>
                                                                            <td style="width: 20%; text-align: left;">
                                                                                <b>Legal
                                                                                    Compliance ID</b>
                                                                            </td>
                                                                            <td style="width: 5%; text-align: center;">:
                                                                            </td>
                                                                            <td style="width: 25%; text-align: left;">
                                                                                {{ $LegalComplianceData->atar_id }}
                                                                            </td>
                                                                            <td style="width: 20%; text-align: left;">
                                                                                <b>Reporter
                                                                                    Name</b>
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
                                                                                <b>Reporter's
                                                                                    Designation</b>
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
                                                                                <b>Reported
                                                                                    Date and Time</b>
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
                                                                                {{ getLocationname(isset($LegalComplianceData->atar_loc_id) ? $LegalComplianceData->atar_loc_id : '-') }}
                                                                            </td>
                                                                        </tr>
                                                                        <tr>
                                                                            <td style="width: 20%; text-align: left;">
                                                                                <b>{{ __('common.unit_name') }}</b>
                                                                            </td>
                                                                            <td style="width: 5%; text-align: center;">:
                                                                            </td>
                                                                            <td style="width: 25%; text-align: left;">
                                                                                {{ getUnitname(isset($LegalComplianceData->atar_spec_loc_id) ? $LegalComplianceData->atar_spec_loc_id : '-') }}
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
                                                                                <b>Date of
                                                                                    Legal Compliance</b>
                                                                            </td>
                                                                            <td style="width: 5%; text-align: center;">:
                                                                            </td>
                                                                            <td style="width: 25%; text-align: left;">
                                                                                {{ Displaydateformat($LegalComplianceData->atar_report_datetime) }}
                                                                            </td>
                                                                            <td style="width: 20%; text-align: left;">
                                                                                <b>Legal
                                                                                    Description</b>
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
                                                                <label class="mt-2 mb-2 ml-2">&nbsp;&nbsp;&nbsp;Uploads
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
                                                                                                alt="Legal Compliance Image"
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
                                                                                                target="_blank">View
                                                                                                File</a>
                                                                                        </div>
                                                                                    @endif
                                                                                @else
                                                                                    {{-- DEFAULT IMAGE --}}
                                                                                    <img src="{{ asset('assets/images/photo.png') }}"
                                                                                        alt="No file selected"
                                                                                        style="max-width: 100%; max-height: 100%; border-radius: 5px;" />
                                                                                @endif
                                                                            </div>
                                                                        </div>
                                                                    @endforeach
                                                                </div>
                                                            @endif
                                                        </div>
                                                    </div>
                                                    @if (
                                                        $LegalComplianceData->atar_app_status > 2 &&
                                                            $LegalComplianceData->atar_app_status != 9 &&
                                                            $LegalComplianceData->atar_app_status != 2)
                                                        <div class="card p-3">
                                                            <div class="container-bg p-9">
                                                                <b>Assign / Re-Assign Log Details</b>
                                                            </div>
                                                            <div class="card-header m-0 mt-2 "
                                                                style="background: #e45454 !important;padding:10px;color:#ffffff;">
                                                                <b>
                                                                    Assign Details</b>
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
                                                                                        <b>Assigned
                                                                                            Person's Role</b>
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
                                                                                        <b>Assigned
                                                                                            Person's Designation</b>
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
                                                                                        <b>Assigned
                                                                                            Date & Time</b>
                                                                                    </td>
                                                                                    <td
                                                                                        style="width: 5%; text-align: center;">
                                                                                        :</td>
                                                                                    <td
                                                                                        style="width: 25%; text-align: left;">
                                                                                        {{ Displaydatetimeformat($lgesc->created_at) }}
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
                                                                                        <b>Target Date for CA</b>
                                                                                    </td>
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
                                                                                        <b>Reason for
                                                                                            Assign</b>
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
                                                    @if (
                                                        ($LegalComplianceData->atar_app_status >= 5 || $LegalComplianceData->atar_app_status == 3) &&
                                                            $LegalComplianceData->atar_app_status != 9 &&
                                                            $LegalComplianceData->atar_app_status != 10 &&
                                                            $atarcastatus->count() > 0)
                                                        <div class="card p-3 mb-3">
                                                            <div class="container-bg p-9">
                                                                <b>Action Taken Log Details</b>
                                                            </div>
                                                            @foreach ($atarcastatus as $status)
                                                                <div
                                                                    class="card-body p-0 {{ $loop->first ? '' : 'mt-2' }}">
                                                                    <div class="table-responsive table-bordered">
                                                                        <table class="table "
                                                                            style="width: 100%; margin-bottom: 0;">
                                                                            <tbody>
                                                                                <tr>
                                                                                    <td
                                                                                        style="width: 20%; text-align: left;">
                                                                                        <b>Assignee
                                                                                            Name</b>
                                                                                    </td>
                                                                                    <td
                                                                                        style="width: 5%; text-align: center;">
                                                                                        :</td>
                                                                                    <td
                                                                                        style="width: 25%; text-align: left;">
                                                                                        {{ getUsername($status->fk_atar_assigner_login_id) }}
                                                                                    </td>
                                                                                    <td
                                                                                        style="width: 20%; text-align: left;">
                                                                                        <b>Assignee
                                                                                            Role</b>
                                                                                    </td>
                                                                                    <td
                                                                                        style="width: 5%; text-align: center;">
                                                                                        :</td>
                                                                                    <td
                                                                                        style="width: 25%; text-align: left;">
                                                                                        {{ getUsername($status->fk_atar_assigner_role_id) }}
                                                                                    </td>
                                                                                </tr>
                                                                                <tr>
                                                                                    <td
                                                                                        style="width: 20%; text-align: left;">
                                                                                        <b>Assignee
                                                                                            Designation</b>
                                                                                    </td>
                                                                                    <td
                                                                                        style="width: 5%; text-align: center;">
                                                                                        :</td>
                                                                                    <td
                                                                                        style="width: 25%; text-align: left;">
                                                                                        {{ getDesignationname($status->fk_atar_assigner_des_id) }}
                                                                                    </td>
                                                                                    <td
                                                                                        style="width: 20%; text-align: left;">
                                                                                        <b>Submitted
                                                                                            Date</b>
                                                                                    </td>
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
                                                                                        <b>Description
                                                                                            entered by Assignee</b>
                                                                                    </td>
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
                                                                                        <b>Uploaded
                                                                                            Images</b>
                                                                                    </td>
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
                                                                                                        $filePath =
                                                                                                            $actimg->atar_file_path;
                                                                                                        $fileFullpath = !empty(
                                                                                                            $filePath
                                                                                                        )
                                                                                                            ? asset(
                                                                                                                $filePath,
                                                                                                            )
                                                                                                            : asset(
                                                                                                                'assets/images/photo.png',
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

                                                                                                    <div class="fileinput-preview img-thumbnail"
                                                                                                        style="width: 200px; height: 150px; text-align: center; overflow: hidden; display:flex; align-items:center; justify-content:center;">

                                                                                                        @if (in_array($extension, $imageExtensions))
                                                                                                            {{-- IMAGE --}}
                                                                                                            <a data-fancybox="gallery"
                                                                                                                href="{{ $fileFullpath }}">
                                                                                                                <img src="{{ $fileFullpath }}"
                                                                                                                    style="max-width: 100%; max-height: 100%; border-radius: 5px;" />
                                                                                                            </a>
                                                                                                        @else
                                                                                                            {{-- FILE --}}
                                                                                                            <div
                                                                                                                class="text-center">
                                                                                                                @if ($extension == 'pdf')
                                                                                                                    <i
                                                                                                                        class="fa fa-file-pdf-o text-danger fa-2x"></i>
                                                                                                                @elseif(in_array($extension, ['doc', 'docx']))
                                                                                                                    <i
                                                                                                                        class="fa fa-file-word-o text-primary fa-2x"></i>
                                                                                                                @elseif(in_array($extension, ['xls', 'xlsx']))
                                                                                                                    <i
                                                                                                                        class="fa fa-file-excel-o text-success fa-2x"></i>
                                                                                                                @else
                                                                                                                    <i
                                                                                                                        class="fa fa-file-o fa-2x"></i>
                                                                                                                @endif

                                                                                                                <br>

                                                                                                                <a href="{{ $fileFullpath }}"
                                                                                                                    target="_blank">
                                                                                                                    Click to
                                                                                                                    open
                                                                                                                </a>
                                                                                                            </div>
                                                                                                        @endif

                                                                                                    </div>
                                                                                                @endforeach
                                                                                            @else
                                                                                                <p>No images uploaded.</p>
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
                                                    @if ($getLegalfinalApproval->isNotEmpty())
                                                        <div class="card p-3">
                                                            <div class="container-bg p-9">
                                                                <b>Approval Log Details</b>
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
                                                                                        <b>Status</b>
                                                                                    </td>
                                                                                    <td
                                                                                        style="width: 5%; text-align: center;">
                                                                                        :</td>
                                                                                    <td
                                                                                        style="width: 25%; text-align: left;">
                                                                                        @if ($finalapproval->approval_type_id == 1)
                                                                                            <span
                                                                                                class="badge bg-success">Approved</span>
                                                                                        @else
                                                                                            <span
                                                                                                class="badge bg-danger">Rejected</span>
                                                                                        @endif
                                                                                    </td>
                                                                                    <td
                                                                                        style="width: 20%; text-align: left;">
                                                                                        <b>Approved/Rejected Date & Time</b>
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
                                                                                        <b>Approved/Rejected By</b>
                                                                                    </td>
                                                                                    <td
                                                                                        style="width: 5%; text-align: center;">
                                                                                        :</td>
                                                                                    <td
                                                                                        style="width: 25%; text-align: left;">
                                                                                        {{ getUsername($finalapproval->exec_login_id) }}
                                                                                        <input type="hidden"
                                                                                            id="fk_atar_supervisor_des_id"
                                                                                            name="fk_atar_supervisor_des_id"
                                                                                            value="{{ $LegalComplianceData->atar_reporter_desg_id }}">
                                                                                    </td>
                                                                                    <td
                                                                                        style="width: 20%; text-align: left;">
                                                                                        <b>CA
                                                                                            Completed By</b>
                                                                                    </td>
                                                                                    <td
                                                                                        style="width: 5%; text-align: center;">
                                                                                        :</td>
                                                                                    <td
                                                                                        style="width: 25%; text-align: left;">
                                                                                        {{ getUsername($finalapproval->fk_uh_login_id) }}
                                                                                    </td>
                                                                                </tr>
                                                                                @if ($finalapproval->approval_type_id == 1)
                                                                                    <tr>
                                                                                        <td
                                                                                            style="width: 20%; text-align: left;">
                                                                                            <b> Approved Reason</b></td>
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
                                                                                            <b>Rejected
                                                                                                 Reason</b>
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
                                                        ($LegalComplianceData->atar_app_status == 1 || $LegalComplianceData->atar_app_status == 8) &&
                                                            ($user_id == 1 || array_intersect($userRoleId, $Permission['view_ad'])))
                                                        <div class="card p-3">
                                                            <div class="container-bg p-9">
                                                                <b>Status Details</b>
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
                                                                    @php
                                                                        $disabled = '';
                                                                        $atar_app_status_data = '';
                                                                        if (
                                                                            $LegalComplianceData->atar_app_status != 1
                                                                        ) {
                                                                            if (
                                                                                $LegalComplianceData->atar_app_status ==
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
                                                                        <label
                                                                            class="form-label require">{{ __('common.status') }}</label>
                                                                        <select class="form-control select2"
                                                                            checkSelect="select2" name="atar_app_statusS"
                                                                            id="atar_app_statusS" {{ $disabled }}
                                                                            style="width: 100%">
                                                                            <option value="">Select Status</option>
                                                                            <option value="4"
                                                                                {{ $atar_app_status_data == '4' ? 'selected' : '' }}>
                                                                                Accept</option>
                                                                            <option value="9"
                                                                                {{ $atar_app_status_data == '9' ? 'selected' : '' }}>
                                                                                Close</option>
                                                                            <option value="2"
                                                                                {{ $atar_app_status_data == '2' ? 'selected' : '' }}>
                                                                                Irrelevant</option>
                                                                        </select>
                                                                    </div>
                                                                    @if ($LegalComplianceData->atar_app_status == 8)
                                                                        <input type="hidden" name="atar_app_statusS"
                                                                            value="{{ $atar_app_status_data }}">
                                                                    @endif
                                                                    <div class="col-md-4  status_post">
                                                                        <div class="form-group form-input">
                                                                            <label class="form-label require">Department
                                                                                Head</label>
                                                                            <select class="form-control specificdh select2"
                                                                                checkSelect="select2"
                                                                                name="atar_assign_unit_id"
                                                                                id="atar_assign_unit_id"
                                                                                style="width: 100%">
                                                                                <option value="">Select Department
                                                                                    Head</option>
                                                                            </select>
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-md-4 status_post">
                                                                        <div class="form-group form-input">
                                                                            <label class="form-label require">Target
                                                                                Date</label>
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
                                                                        <label class="form-label require">Remarks</label>
                                                                        <textarea id="assigner_desc" class="form-control" name='assigner_desc' rows="4" cols="4"></textarea>
                                                                        <span
                                                                            class="text-danger other_cert_start_date_error"
                                                                            style="font-size: 12px;"></span>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="submit-button" style="text-align: right;">
                                                                <x-button-submit class="submit"></x-button-submit>
                                                            </div>
                                                        </div>
                                                    @endif
                                                    @if (
                                                        ($LegalComplianceData->atar_app_status == 4 || $LegalComplianceData->atar_app_status == 7) &&
                                                            (array_intersect($userRoleId, $Permission['view_supadmin']) ||
                                                                $user_id == $LegalComplianceData->atar_assign_hod_id))
                                                        <div class="card p-3">
                                                            <div class="container-bg p-9">
                                                                <b>Action Taken</b>
                                                            </div>
                                                            <div class="card-body">
                                                                <div class="row">
                                                                    <div class="col-md-12">
                                                                        <input type="hidden" id="atar_auto_id"
                                                                            name="atar_auto_id"
                                                                            value="{{ $LegalComplianceData->atar_auto_id }}">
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
                                                                                class="form-label require">Description</label>
                                                                            <textarea id="atar_assigner_desc" class="form-control" placeholder="Enter Description" name='atar_assigner_desc'
                                                                                rows="4" cols="4"></textarea>
                                                                            <span
                                                                                class="text-danger other_cert_start_date_error"
                                                                                style="font-size: 12px;"></span>
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-md-12 mt-2 float-end">
                                                                        <span
                                                                            class="btn btn-xs btn-success float-end addMorcerti"><i
                                                                                class="fa fa-plus-square"></i> Add
                                                                            More</span>
                                                                    </div>
                                                                    <div class="col-md-12 competency-details">
                                                                        <div class="row">
                                                                            <div class="col-md-4 mt-2">
                                                                                <label class="mb-2">Upload</label>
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
                                                                                                    class="btn btn-sm btn-primary fileinput-new">Upload
                                                                                                    attachment</span>
                                                                                                <span
                                                                                                    class="btn btn-sm btn-warning fileinput-exists">Change</span>
                                                                                                <input type="file"
                                                                                                    name="useeafterfix[]"
                                                                                                    class="form-control other_competency_certi"
                                                                                                    accept="image/*,application/pdf"><br>
                                                                                        </div>
                                                                                    </div>
                                                                                    <p class="mini-txt">Accepts only PDF,
                                                                                        DOC,
                                                                                        DOCX, XLS, XLSX, JPG, JPEG, PNG
                                                                                        files
                                                                                    </p>
                                                                                    <span
                                                                                        class="error fileuploaderror"></span>
                                                                                </div><br>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="submit-button" style="text-align: right;">
                                                                <x-button-submit class="submit"></x-button-submit>
                                                            </div>
                                                        </div>
                                                    @endif
                                                    @if (
                                                        ($LegalComplianceData->atar_app_status == 5 && array_intersect($userRoleId, $Permission['plant_head'])) ||
                                                            ($LegalComplianceData->atar_app_status == 5 && $user_id == 1))
                                                        <div class="card p-3">
                                                            <div class="container-bg p-9">
                                                                <b>Approve Details</b>
                                                            </div>
                                                            <div class="card-body">
                                                                <div class="row">
                                                                    <div class="col-md-4">
                                                                        <div class="form-group form-input">
                                                                            <label class="form-label">Name</label>
                                                                            <input type="text" readonly name="so_name"
                                                                                id='so_name' class="form-control"
                                                                                value="{{ getUsername($LegalComplianceData->atar_reporter_id) }}">
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-md-4">
                                                                        <div class="form-group form-input">
                                                                            <label class="form-label">Designation</label>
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
                                                                            <label class="form-label">Date and Time</label>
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
                                                                                class="form-label require">Reason</label>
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
                                                                    <input type="submit" class="btn btn-success "
                                                                        name="approve" value="Approve" />
                                                                    <input type="submit" class="btn btn-danger "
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
    </div>
@stop
@push('script')
    <script type="text/javascript">
        var eventDept = '{{ $LegalComplianceData->atar_dept_id }}';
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
                            '<option value="">Select Department Head</option>');
                        $.each(data, function(key, value) {
                            // console.log(JSON.stringify(value.id));
                            $('#atar_assign_unit_id').append('<option value="' + value.user_id + '">' +
                                value
                                .emp_name + '</option>');
                        });
                        $('#atar_assign_unit_id').trigger('change.');
                    },
                    error: function(xhr) {
                        alert('Error fetching Department Head. Please try again.');
                    }
                });
            } else {
                $('#atar_assign_unit_id').empty().append('<option value="">Select Department Head</option>');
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
                                <span class="btn btn-sm btn-primary fileinput-new">Upload attachment</span>
                                <span class="btn btn-sm btn-warning fileinput-exists">Change</span>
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
                        required: function() {
                            return !$('#atar_app_statusS').is(':disabled');
                        }
                    },
                    assigner_description: {
                        required: true
                    },
                    atar_assign_hsse_desc: {
                        required: true,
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
                        required: "{{ __('Select Assignee') }}"
                    },
                    assigner_desc: {
                        required: "{{ __('Select Remarks') }}",
                        minlength: "{{ __('Remarks must be at least 3 characters') }}",
                        maxlength: "{{ __('Remarks must not exceed 255 characters') }}"
                    },
                    atar_assign_unit_id: {
                        required: "{{ __('Select Department Head') }}"
                    },
                    atar_assigner_target_date: {
                        required: "{{ __('Select Target Date') }}"
                    },
                    atar_app_statusS: {
                        required: "{{ __('Please select status') }}"
                    },
                    atar_assigner_desc: {
                        required: "{{ __('Description required') }}",
                        minlength: "{{ __('Remarks must be at least 3 characters') }}",
                        maxlength: "{{ __('Remarks must not exceed 255 characters') }}"
                    },
                    assigner_description: {
                        required: "{{ __('Description required') }}"
                    },
                    atar_assign_hsse_desc: {
                        required: "{{ __('Reason required') }}",
                        minlength: "{{ __('Remarks must be at least 3 characters') }}",
                        maxlength: "{{ __('Remarks must not exceed 255 characters') }}"
                    },
                    'useeafterfix[]': {
                        required: "{{ __('upload is required') }}",
                        extension: "Accepts only PDF, DOC, DOCX, XLS, XLSX, JPG, JPEG, PNG files",
                    },
                    atar_hsse_es_type_id: {
                        required: "{{ __('Reason required') }}"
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
