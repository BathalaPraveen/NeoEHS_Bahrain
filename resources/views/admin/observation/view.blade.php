@extends('admin.layouts.layout')
@section('title', 'View Observation')
@section('pageurl', admin_url('observation/view'))

@section('content')

@push('style')
<style>
    .container-bg {
        background-color: #c8dcf0;
        padding: 12px 15px;
        border-radius: 5px;
        margin-bottom: 20px;
        border-left: 4px solid #203669;
    }

    .container-bg h5 {
        margin: 0;
        color: #203669;
        font-weight: 600;
    }

    .view-data-card {
        border: 1px solid #dee2e6;
        border-radius: 8px;
        margin-bottom: 20px;
        overflow: hidden;
    }

    .view-data-header {
        background: #203669;
        color: white;
        padding: 12px 20px;
        font-weight: 600;
    }

    .view-data-body {
        padding: 20px;
    }

    .form-input {
        margin-bottom: 15px;
    }

    .form-input label {
        font-weight: 500;
        color: #495057;
        margin-bottom: 5px;
        display: block;
    }

    .form-input .view-data {
        padding: 8px 12px;
        background-color: #f8f9fa;
        border-radius: 4px;
        border: 1px solid #e9ecef;
        min-height: 38px;
        display: flex;
        align-items: center;
    }

    .image-gallery {
        display: flex;
        flex-wrap: wrap;
        gap: 15px;
        margin-top: 10px;
    }

    .image-thumbnail {
        width: 200px;
        height: 150px;
        border: 1px solid #dee2e6;
        border-radius: 5px;
        overflow: hidden;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .image-thumbnail img {
        max-width: 100%;
        max-height: 100%;
        object-fit: cover;
    }

    .badge {
        padding: 5px 10px;
        border-radius: 4px;
        font-size: 12px;
        font-weight: 500;
    }

    .table-responsive {
        margin-top: 10px;
    }

    .table-bordered {
        border: 1px solid #dee2e6;
    }

    .table-bordered th,
    .table-bordered td {
        border: 1px solid #dee2e6;
        padding: 10px;
        vertical-align: middle;
    }

    .btn-submit-section {
        background: #f8f9fa;
        padding: 20px;
        border-top: 1px solid #dee2e6;
        text-align: right;
        margin-top: 20px;
    }

    .log-section {
        background-color: #f8f9fa;
        padding: 15px;
        border-radius: 5px;
        margin-bottom: 15px;
    }

    .log-section:not(:first-child) {
        margin-top: 20px;
    }
</style>
@endpush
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
                        <li class="breadcrumb-item" aria-current="page">Observation Management</li>
                        <li class="breadcrumb-item active" aria-current="page">View Observation </li>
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
                                        <h5 class="card-title">View Observation </h5>
                                    </div>
                                    <div class="ms-auto">
                                        <x-button-back href="{{ admin_url('observation/list') }}"></x-button-back>
                                    </div>
                                </div>
                            </div>
                            <hr />

                            @php
                            $obsPermission=PERMIS;
                            $url = '';
                            if (isset($observationData)) {
                            if ($observationData->obs_app_status == 1 ||
                            $observationData->obs_app_status == 8 ) {
                            $url = 'observation/add/saveStatus';
                            } elseif (
                            $observationData->obs_app_status == 4 ||
                            $observationData->obs_app_status == 7
                            ) {
                            $url = 'observation/add/action';
                            } elseif ($observationData->obs_app_status == 3) {
                            $url = 'observation/add/action';
                            } elseif (
                            $observationData->obs_app_status == 5 ||
                            $observationData->obs_app_status == 10
                            ) {
                            $url = 'observation/add/saveApproveDetails';
                            } elseif ($observationData->obs_app_status == 9) {
                            $url = 'observation/add/saveFinalApproveDetails';
                            }
                            }
                            @endphp
                            <form method="POST" id="observationView" action="{{ admin_url($url) }}" enctype="multipart/form-data">
                                @csrf
                                <input type="hidden" id="obs_auto_id" name="obs_auto_id" value="{{ $observationData->obs_auto_id }}">
                                <input type="hidden" id="obs_reporter_id" name="obs_reporter_id" value="{{ $observationData->obs_reporter_id }}">

                                <!-- Basic Details Section -->
                                <div class="p-4 border rounded" style="margin-bottom:20px;">
                                    <div class="container-bg" style="background:#203669;padding:10px;">
                                        <h5 style="color:#fff;">Basic Details</h5>
                                    </div>
                                    <div class="row g-3">
                                        <div class="col-md-4 form-input">
                                            <label class="form-label">Observation ID</label>
                                            <div class="view-data">{{ $observationData->obs_id }}</div>
                                        </div>
                                        <div class="col-md-4 form-input">
                                            <label class="form-label">Reporter Name</label>
                                            <div class="view-data">{{ getUsername($observationData->obs_reporter_id) }}</div>
                                            <input type="hidden" id="supperviser_reporter_id" name="supperviser_reporter_id" value="{{  Auth::user()->id }}">
                                            <input type="hidden" id="supperviser_role_id" name="supperviser_role_id" value="{{  Auth::user()->role }}">
                                            <input type="hidden" id="supperviser_desig_id" name="supperviser_desig_id" value="{{  Auth::user()->designation_id }}">
                                        </div>
                                        <div class="col-md-4 form-input">
                                            <label class="form-label">Reporter's Designation</label>
                                            <div class="view-data">{{ getUserdesignation($observationData->obs_reporter_desg_id) }}</div>
                                        </div>
                                        <div class="col-md-4 form-input">
                                            <label class="form-label">Reported Date and Time</label>
                                            <div class="view-data">{{ Displaydatetimeformat($observationData->obs_report_datetime) }}</div>
                                        </div>
                                        <div class="col-md-4 form-input">
                                            <label class="form-label">Company Name</label>
                                            <div class="view-data">{{ getCompanyname(isset($observationData->obs_comp_id) ? $observationData->obs_comp_id : '-') }}</div>
                                        </div>
                                        <div class="col-md-4 form-input">
                                            <label class="form-label">Location</label>
                                            <div class="view-data">{{ getLocationname(isset($observationData->obs_area_id) ? $observationData->obs_area_id : '-') }}</div>
                                        </div>
                                        <div class="col-md-4 form-input">
                                            <label class="form-label">Unit Name</label>
                                            <div class="view-data">{{ getUnitname(isset($observationData->obs_building_id) ? $observationData->obs_building_id : '-') }}</div>
                                        </div>
                                        <div class="col-md-4 form-input">
                                            <label class="form-label">Department</label>
                                            <div class="view-data">{{ getDepartment(isset($observationData->obs_dept_id) ? $observationData->obs_dept_id : '-') }}</div>
                                        </div>
                                        <div class="col-md-4 form-input">
                                            <label class="form-label">Project</label>
                                            <div class="view-data">{{ getProjectname(isset($observationData->obs_project_id) ? $observationData->obs_project_id : '-') }}</div>
                                        </div>
                                        <div class="col-md-4 form-input">
                                            <label class="form-label">Observation Type</label>
                                            <div class="view-data">{{ $observationtype }}</div>
                                        </div>
                                        <div class="col-md-4 form-input">
                                            <label class="form-label">Date of Observation</label>
                                            <div class="view-data">{{ $observationData->obs_date ? Displaydateformat($observationData->obs_date) : '' }}</div>
                                        </div>
                                        <div class="col-md-4 form-input">
                                            <label class="form-label">Risk Rating</label>
                                            <div class="view-data">{{ $risk_rating }}</div>
                                        </div>
                                        <div class="col-md-12 form-input">
                                            <label class="form-label">Observation Description</label>
                                            <div class="view-data" style="min-height: 100px;">{!! $observationData->obs_desc !!}</div>
                                        </div>
                                    </div>

                                    @if ($image->isNotEmpty())
                                    <div class="mt-4">
                                        <label class="form-label">Upload</label>
                                        <div class="image-gallery">
                                            @foreach ($image as $images)
                                            <div class="image-thumbnail">
                                                @if (!empty($images->obs_file_path))
                                                @php
                                                $fileFullpath = asset('/' . $images->obs_file_path);
                                                $extension = strtolower($images->obs_file_ext);
                                                @endphp
                                                @if (in_array($extension, ['jpg','jpeg','png','gif','webp']))
                                                <a data-fancybox="gallery" href="{{ $fileFullpath }}">
                                                    <img src="{{ $fileFullpath }}" alt="Observation Image" />
                                                </a>
                                                {{-- PDF --}}
                                                @elseif ($extension === 'pdf')
                                                <a href="{{ $fileFullpath }}" target="_blank">
                                                    <p class="mt-2 mb-0">View PDF</p>
                                                </a>

                                                {{-- WORD / EXCEL --}}
                                                @elseif (in_array($extension, ['doc','docx','xls','xlsx','csv']))
                                                <a href="{{ $fileFullpath }}" target="_blank">
                                                    <p class="mt-2 mb-0">Download File</p>
                                                </a>

                                                {{-- FALLBACK --}}
                                                @else
                                                <img src="{{ asset('assets/images/file-icon.jpg') }}"
                                                    width="80">
                                                <p class="mt-2 mb-0">Unknown File</p>
                                                @endif
                                                @else
                                                <img src="{{ asset('assets/images/photo.png') }}" alt="No file selected" />
                                                @endif
                                            </div>
                                            @endforeach
                                        </div>
                                    </div>
                                    @endif
                                </div>
                                <!-- Assign/Re-Assign Log Details Section -->
                                @if ($observationData->obs_app_status >= 2)
                                @if ($obslogstatus->isNotEmpty())

                                <div class="p-4 border rounded" style="margin-bottom:20px;">
                                    <div class="container-bg" style="background:#203669;padding:10px;">
                                        <h5 style="color:#fff;">Assign / Re-Assign Log Details</h5>
                                    </div>
                                    <div class="log-section">
                                        <div class="container-bg" style="background-color: #ffc107; border-left-color: #ff9800;">
                                            <h5>Assign Details</h5>
                                        </div>
                                        @foreach ($obslogstatus as $obslog)

                                        <div class="row g-3">
                                            <div class="col-md-4 form-input">
                                                <label class="form-label">Assigned By</label>
                                                <div class="view-data">{{ getUsername($obslog->fk_obs_supervisor_login_id) }}</div>
                                            </div>
                                            <div class="col-md-4 form-input">
                                                <label class="form-label">Assigned Person's Role</label>
                                                <div class="view-data">{{ getRoleName($obslog->fk_obs_supervisor_role_id) }}</div>
                                            </div>
                                            <div class="col-md-4 form-input">
                                                <label class="form-label">Assigned Person's Designation</label>
                                                <div class="view-data">{{ getUserdesignation($obslog->fk_obs_supervisor_des_id) }}</div>
                                            </div>
                                            <div class="col-md-4 form-input">
                                                <label class="form-label">Assigned Date & Time</label>
                                                <div class="view-data">{{ Displaydatetimeformat($obslog->created_at) }}</div>
                                            </div>
                                            <div class="col-md-4 form-input">
                                                <label class="form-label">Assign To</label>
                                                <div class="view-data">{{ getEmployeename($obslog->fk_new_assigner_id) }}</div>
                                            </div>
                                            <div class="col-md-4 form-input">
                                                <label class="form-label">Target Date for CA</label>
                                                <div class="view-data">{{ Displaydateformat($obslog->fk_obs_new_target_date) }}</div>
                                            </div>
                                            <div class="col-md-12 form-input">
                                                <label class="form-label">Reason for Assign</label>
                                                <div class="view-data">{!! $obslog->fk_obs_supervisor_desc !!}</div>
                                            </div>
                                        </div>
                                        @endforeach
                                    </div>
                                </div>
                                @endif
                                @endif

                                <!-- Action Taken Log Details Section -->
                                @if ($obscastatus->isNotEmpty() && ($observationData->obs_app_status >= 5 || $observationData->obs_app_status == 3 || $observationData->obs_app_status == 8))
                                <div class="p-4 border rounded" style="margin-bottom:20px;">
                                    <div class="container-bg" style="background:#203669;padding:10px;">
                                        <h5 style="color:#fff;">Action Taken Log Details</h5>
                                    </div>
                                    @foreach ($obscastatus as $status)
                                    <div class="log-section">
                                        <div class="row g-3">
                                            <div class="col-md-4 form-input">
                                                <label class="form-label">Assigned To</label>
                                                <div class="view-data">{{ getUsername($status->fk_obs_assigner_login_id) }}</div>
                                            </div>
                                            <div class="col-md-4 form-input">
                                                <label class="form-label">Assignee Role</label>
                                                <div class="view-data">{{ getRoleName($status->fk_obs_assigner_role_id) }}</div>
                                            </div>
                                            <div class="col-md-4 form-input">
                                                <label class="form-label">Assignee Designation</label>
                                                <div class="view-data">{{ getUserdesignation($status->fk_obs_assigner_des_id) }}</div>
                                            </div>
                                            <div class="col-md-4 form-input">
                                                <label class="form-label">Submitted Date</label>
                                                <div class="view-data">{{ Displaydateformat($status->fk_obs_ca_datetime) }}</div>
                                            </div>
                                            <div class="col-md-12 form-input">
                                                <label class="form-label">Description entered by Assignee</label>
                                                <div class="view-data">{{ $status->fk_obs_ca_desc }}</div>
                                            </div>
                                            <div class="col-md-12 form-input">
                                                <label class="form-label">Uploads</label>
                                                @php
                                                $filteredImages = $actionimage->where('fk_ca_log_id', $status->ca_log_id);
                                                @endphp
                                                @if ($filteredImages->isNotEmpty())
                                                <div class="image-gallery">
                                                    @foreach ($filteredImages as $actimg)
                                                    @php
                                                    $fileFullpath = !empty($actimg->obs_file_path)
                                                    ? asset($actimg->obs_file_path)
                                                    : asset('assets/images/photo.png');
                                                    $extension = strtolower($actimg->obs_file_ext);
                                                    @endphp
                                                    <div class="image-thumbnail">
                                                        @if (in_array($extension, ['jpg','jpeg','png','gif','webp']))
                                                        <a data-fancybox="gallery" href="{{ $fileFullpath }}">
                                                            <img src="{{ $fileFullpath }}" alt="Action Image" />
                                                        </a>
                                                        {{-- PDF --}}
                                                        @elseif ($extension === 'pdf')
                                                        <a href="{{ $fileFullpath }}" target="_blank">

                                                            <p class="mt-2 mb-0">View PDF</p>
                                                        </a>

                                                        {{-- WORD / EXCEL --}}
                                                        @elseif (in_array($extension, ['doc','docx','xls','xlsx','csv']))
                                                        <a href="{{ $fileFullpath }}" target="_blank">
                                                            <img src="{{ asset('assets/images/doc-icon.png') }}"
                                                                width="80">
                                                            <p class="mt-2 mb-0">Download File</p>
                                                        </a>

                                                        {{-- FALLBACK --}}
                                                        @else
                                                        <img src="{{ asset('assets/images/file-icon.png') }}"
                                                            width="80">
                                                        <p class="mt-2 mb-0">Unknown File</p>
                                                        @endif
                                                    </div>
                                                    @endforeach
                                                </div>
                                                @else
                                                <div class="view-data">No images uploaded.</div>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                    @endforeach
                                </div>
                                @endif

                               
                                <!-- EPC E&S Manager Approval Log Details -->
                                @if ($getObsApproval->isNotEmpty())
                                <div class="p-4 border rounded" style="margin-bottom:20px;">
                                    <div class="container-bg" style="background:#203669;padding:10px;">
                                        <h5 style="color:#fff;">Verifier Approval Log Details</h5>
                                    </div>
                                    @foreach ($getObsApproval as $approval)
                                    <div class="log-section">
                                        <div class="row g-3">
                                            <div class="col-md-4 form-input">
                                                <label class="form-label">Status</label>
                                                <div class="view-data">
                                                    @if ($approval->approval_type_id == 1)
                                                    <span class="badge bg-success">Approved</span>
                                                    @else
                                                    <span class="badge bg-danger">Rejected</span>
                                                    @endif
                                                </div>
                                            </div>
                                            <div class="col-md-4 form-input">
                                                <label class="form-label">Approved/Rejected Date & Time</label>
                                                <div class="view-data">{{ Displaydatetimeformat($approval->approver_report_dt) }}</div>
                                            </div>
                                            <div class="col-md-4 form-input">
                                                <label class="form-label">Approved/Rejected By</label>
                                                <div class="view-data">{{ getUsername($approval->approver_login_id) }}</div>
                                            </div>
                                            <div class="col-md-4 form-input">
                                                <label class="form-label">CA Completed By</label>
                                                <div class="view-data">{{ getUsername($approval->fk_assigner_login_id) }}</div>
                                            </div>
                                            @if ($approval->approval_type_id == 2)
                                            <div class="col-md-12 form-input">
                                                <label class="form-label">Rejected for Reason</label>
                                                <div class="view-data">{{ $approval->fk_approver_rej_desc }}</div>
                                            </div>
                                            @endif
                                            @if ($approval->approval_type_id == 1)
                                            <div class="col-md-12 form-input">
                                                <label class="form-label">Approved Reason</label>
                                                <div class="view-data">{{ $approval->fk_approver_app_desc }}</div>
                                            </div>
                                            @endif
                                        </div>
                                    </div>
                                    @endforeach
                                </div>
                                @endif

                                 <!-- Status Details Section (For Assigners/Super Admins) -->
                                @if (
                                (in_array((int) $user_type, $obsPermission['supervisor']) ||
                                in_array((int) $user_type, $obsPermission['view_supadmin'])) &&
                                ($observationData->obs_app_status == 1 || $observationData->obs_app_status == 8))
                                <div class="p-4 border rounded" style="margin-bottom:20px;">
                                    <div class="container-bg" style="background:#203669;padding:10px;">
                                        <h5 style="color:#fff;">Status Details
                                        </h5>
                                    </div>
                                    <div class="row g-3">
                                        <!-- Hidden status field -->
                                        <div class="col-md-4" style="display:none;">
                                            <label class="form-label">Status <span class="error">*</span></label>
                                            @php
                                            $disabled = '';
                                            $obs_app_status_data = '';
                                            if ($observationData->obs_app_status != 1) {
                                            if ($observationData->obs_app_status == 8) {
                                            $obs_app_status_data = 4;
                                            } else {
                                            $obs_app_status_data = $obs_app_status_data;
                                            }
                                            $disabled = $obs_app_status_data != 1 ? 'disabled' : '';
                                            }
                                            if ($observationData->obs_type_id == 3) {
                                            $obs_app_status_data = 3;
                                            } else {
                                            $obs_app_status_data = 4;
                                            }
                                            @endphp
                                            <select name="obs_app_statusS" id="obs_app_statusS" class="form-control" {{ $disabled }}>
                                                <option value="">Select Status</option>
                                                <option value="4" {{ $obs_app_status_data=='4' ? 'selected' : '' }}>Accept</option>
                                                <option value="3" {{ $obs_app_status_data=='3' ? 'selected' : '' }}>Close</option>
                                                <option value="2" {{ $obs_app_status_data=='2' ? 'selected' : '' }}>Irrelevant</option>
                                            </select>
                                            <input type="hidden" name="obs_app_status" value="{{ $observationData->obs_app_status }}">
                                            <input type="hidden" id="obs_app_statusS" name="obs_app_statusS" value="{{ $obs_app_status_data }}">
                                        </div>

                                        <div class="col-md-4 form-input">
                                            <label class="form-label require">Risk Rating</label>
                                            <select name="obs_risk_id" id="obs_risk_id" class="form-control select2" style="width: 100%">
                                                <option value="">Select Risk</option>
                                                @foreach ($risk_ratingdropdown as $id => $risk_level)
                                                <option value="{{ $id }}" @if ($observationData->obs_risk_id == $id) selected @endif>{{ $risk_level }}</option>
                                                @endforeach
                                            </select>
                                            <span class="text-danger cont_company_error" style="font-size: 12px;"></span>
                                        </div>
                                        <div class="col-md-4 form-input">
                                            <label class="form-label require">Assignee</label>
                                            <select name="obs_assigner_id" id="obs_assigner_id" class="form-control select2" style="width: 100%">
                                                <option value="">Select Assignee</option>
                                                @foreach ($employeeList as $employee)
                                                <option value="{{ encryptId($employee->user_id)}}" @if ($observationData->obs_assigner_id == $employee->user_id) selected @endif>{{ $employee->emp_name }}</option>
                                                @endforeach
                                            </select>
                                            <input type="hidden" id="assigner_type_id" name="assigner_type_id" value="{{ $employee->user_role }}">
                                            <span class="text-danger cont_company_error" style="font-size: 12px;"></span>
                                        </div>
                                        <div class="col-md-4 form-input">
                                            <label class="form-label">Target Date</label>
                                            <input type="text" id="obs_assigner_target_date" name="obs_assigner_target_date" disabled class="form-control datepicker">
                                            <input type="hidden" name="obs_assigner_target_date" id="obs_assigner_target_date_hidden">
                                        </div>
                                        <div class="col-md-12 form-input">
                                            <label class="form-label require">Remarks</label>
                                            <textarea id="assigner_desc" class="form-control" name='assigner_desc' rows="4" cols="4"></textarea>
                                            <span class="text-danger other_cert_start_date_error" style="font-size: 12px;"></span>
                                        </div>
                                    </div>
                                </div>
                                @endif

                                <!-- Action Taken Section (For Assignees) -->
                                @if (
                                (in_array((int) $user_type, $obsPermission['view_ad']) ||
                                in_array((int) $user_type, $obsPermission['view_supadmin']) || ($observationData->obs_assigner_id == $user_id)) &&
                                ($observationData->obs_app_status == 4 || $observationData->obs_app_status == 7))
                                <div class="p-4 border rounded" style="margin-bottom:20px;">
                                    <div class="container-bg" style="background:#203669;padding:10px;">
                                        <h5 style="color:#fff;">Action Taken</h5>
                                    </div>
                                    <div class="row g-3">
                                        <div class="col-md-12 form-input">
                                            <label class="form-label require">Description</label>
                                            <textarea id="obs_assigner_desc" class="form-control" placeholder="Enter Description" name='obs_assigner_desc' rows="4" cols="4"></textarea>
                                            <span class="text-danger other_cert_start_date_error" style="font-size: 12px;"></span>
                                        </div>
                                        <div class="col-md-12 mt-2">
                                            <span class="btn btn-xs btn-success float-end addMorcerti"><i class="fa fa-plus-square"></i> Add More Images</span>
                                        </div>
                                        <div class="col-md-12 competency-details">
                                            <div class="row">
                                                <div class="col-md-4 mt-2">
                                                    <label class="mb-2 require">Image Upload</label>
                                                    <div class="form-group form-input">
                                                        <div class="fileinput fileinput-new" data-provides="fileinput">
                                                            <div class="fileinput-preview img-thumbnail" data-trigger="fileinput" style="width: 200px; height: 150px;">
                                                                <img src="{{ asset('assets/images/photo.png') }}" />
                                                            </div>
                                                            <div style="margin-right: 5px;">
                                                                <span class="btn-file" style="display: inline-block;">
                                                                    <span class="btn btn-sm btn-primary fileinput-new">Upload attachment</span>
                                                                    <span class="btn btn-sm btn-warning fileinput-exists">Change</span>
                                                                    <input type="file" name="useeafterfix[]" class="form-control other_competency_certi" accept="image/*,application/pdf">
                                                                </span>
                                                            </div>
                                                        </div>
                                                        <p class="mini-txt">
                                                            Accepts only PDF, JPG, JPEG, PNG files
                                                        </p>
                                                        <span class="error fileuploaderror"></span>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                @endif

                                @if (in_array($observationData->obs_app_status, [3, 9, 10]) && $getObsfinalApproval->isNotEmpty())
                                <div class="p-4 border rounded" style="margin-bottom:20px;">
                                    <div class="container-bg" style="background:#203669;padding:10px;">
                                        <h5 style="color:#fff;">Approver - Approval Log Details</h5>
                                    </div>
                                    @foreach ($getObsfinalApproval as $finalapproval)
                                    <div class="log-section">
                                        <div class="row g-3">
                                            <div class="col-md-4 form-input">
                                                <label class="form-label">Status</label>
                                                <div class="view-data">
                                                    @if ($finalapproval->approval_type_id == 3)
                                                    <span class="badge bg-success">Approved</span>
                                                    @else
                                                    <span class="badge bg-danger">Rejected</span>
                                                    @endif
                                                </div>
                                            </div>
                                            <div class="col-md-4 form-input">
                                                <label class="form-label">Approved/Rejected Date & Time</label>
                                                <div class="view-data">{{ Displaydatetimeformat($finalapproval->approver_report_dt) }}</div>
                                            </div>
                                            <div class="col-md-4 form-input">
                                                <label class="form-label">Approved/Rejected By</label>
                                                <div class="view-data">{{ getUsername($finalapproval->approver_login_id) }}</div>
                                            </div>
                                            <div class="col-md-4 form-input">
                                                <label class="form-label">CA Completed By</label>
                                                <div class="view-data">{{ getUsername($finalapproval->fk_assigner_login_id) }}</div>
                                            </div>
                                            @if ($finalapproval->approval_type_id == 4)
                                            <div class="col-md-12 form-input">
                                                <label class="form-label">Rejected for Reason</label>
                                                <div class="view-data">{{ $finalapproval->fk_approver_rej_desc }}</div>
                                            </div>
                                            @endif
                                            @if ($finalapproval->approval_type_id == 3)
                                            <div class="col-md-12 form-input">
                                                <label class="form-label">Approved Reason</label>
                                                <div class="view-data">{{ $finalapproval->fk_approver_app_desc }}</div>
                                            </div>
                                            @endif
                                        </div>
                                    </div>
                                    @endforeach
                                </div>
                                @endif

                                @if ( (in_array((int) $user_type, $obsPermission['view_supadmin']) ||
                                in_array((int) $user_type, $obsPermission['view_ad']) ||
                                in_array((int) $user_type, $obsPermission['approve']))
                                && ($observationData->obs_app_status == 9))
                                <div class="p-4 border rounded" style="margin-bottom:20px;">
                                    <div class="container-bg" style="background:#203669;padding:10px;">
                                        <h5 style="color:#fff;">Approver - Approve Details</h5>
                                    </div>

                                    <div class="row g-3">
                                        <div class="col-md-4 form-input">
                                            <label class="form-label">Name</label>
                                            <input type="text" readonly name="so_name" id='so_name' class="form-control" value="{{ getUsername(Auth::user()->id) }}">
                                            <input type="hidden" id="fk_obs_so_login_id" name="fk_obs_so_login_id" value="{{ Auth::user()->id; }}">
                                        </div>
                                        <div class="col-md-4 form-input">
                                            <label class="form-label">Designation</label>
                                            <input type="text" readonly name="so_desg_name" id='obs_by_des' class="form-control" value="{{ getUserdesignation(Auth::user()->designation_id) }}">
                                        </div>
                                        <div class="col-md-4 form-input">
                                            <label class="form-label">Date and Time</label>
                                            <input type="text" id="fk_obs_so_datetime" name="fk_obs_so_datetime" value="{{ Displaydatetimeformat(now()) }}" disabled class="form-control datepicker">
                                            <input type="hidden" name="fk_obs_so_datetime" value="{{ Displaydatetimeformat(now()) }}" />
                                            <input type="hidden" id="fk_obs_so_role_id" name="fk_obs_so_role_id" value="{{ Auth::user()->role }}">
                                        </div>
                                        <div class="col-md-12 form-input">
                                            <label class="form-label require">Reason</label>
                                            <textarea id="obs_hsse_type_id" class="form-control" name='obs_hsse_type_id' rows="4" cols="4"></textarea>
                                            <span class="text-danger other_cert_start_date_error" style="font-size: 12px;"></span>
                                        </div>
                                    </div>

                                    <input type="hidden" name="aisi_login_id" value="{{ $observationData->obs_assigner_id }}">
                                    <input type="hidden" name="aisi_role_id" value="{{ $observationData->obs_assigner_type_id }}">
                                    <input type="hidden" name="aisi_report_dt" value="{{ now() }}">
                                    <input type="hidden" name="aisi_desc" value="{{ $observationData->obs_assigner_desc }}">
                                    <input type="hidden" name="aisi_target_date" value="{{ \Carbon\Carbon::parse($observationData->obs_final_tar_date_time)->format('Y-m-d') }}">

                                    <div class="btn-submit-section text-center">
                                        <input type="hidden" name="editobtype" value="{{ $observationData->obs_type_id}}" />
                                        <input type="submit" class="btn btn-success submit-buttons" name="approve" value="Approve" />
                                        <input type="submit" class="btn btn-danger submit-buttons" name="reject" value="Reject" />
                                    </div>
                                </div>
                                @endif

                                <!-- EPC E&S Manager Approve Details -->
                                @if (
                                (in_array((int) $user_type, $obsPermission['verifier']) || in_array((int) $user_type, $obsPermission['view_ad']) ||
                                in_array((int) $user_type, $obsPermission['view_supadmin'])) &&
                                ($observationData->obs_app_status == 5 || $observationData->obs_app_status == 10))
                                <div class="p-4 border rounded" style="margin-bottom:20px;">
                                    <div class="container-bg" style="background:#203669;padding:10px;">
                                        <h5 style="color:#fff;">Verifier Approve Details</h5>
                                    </div>
                                    <div class="row g-3">
                                        <div class="col-md-4 form-input">
                                            <label class="form-label">Name</label>
                                            <input type="text" readonly name="so_name" id='so_name' class="form-control" value="{{ getUsername(Auth::user()->id) }}">
                                            <input type="hidden" id="fk_obs_so_login_id" name="fk_obs_so_login_id" value="{{ Auth::user()->id; }}">
                                        </div>
                                        <div class="col-md-4 form-input">
                                            <label class="form-label">Designation</label>
                                            <input type="text" readonly name="so_desg_name" id='obs_by_des' class="form-control" value="{{ getUserdesignation(Auth::user()->designation_id) }}">
                                        </div>
                                        <div class="col-md-4 form-input">
                                            <label class="form-label">Date and Time</label>
                                            <input type="text" id="fk_obs_so_datetime" name="fk_obs_so_datetime" value="{{ Displaydatetimeformat(now()) }}" disabled class="form-control datepicker">
                                            <input type="hidden" name="fk_obs_so_datetime" value="{{ Displaydatetimeformat(now()) }}" />
                                            <input type="hidden" id="fk_obs_so_role_id" name="fk_obs_so_role_id" value="{{ Auth::user()->role }}">
                                        </div>
                                        <div class="col-md-12 form-input">
                                            <label class="form-label require">Reason</label>
                                            <textarea id="obs_hsse_es_type_id" class="form-control" name='obs_hsse_es_type_id' rows="4" cols="4"></textarea>
                                            <span class="text-danger other_cert_start_date_error" style="font-size: 12px;"></span>
                                        </div>
                                    </div>

                                    <input type="hidden" name="aisi_login_id" value="{{ $observationData->obs_assigner_id }}">
                                    <input type="hidden" name="aisi_role_id" value="{{ $observationData->obs_assigner_type_id }}">
                                    <input type="hidden" name="aisi_report_dt" value="{{ now() }}">
                                    <input type="hidden" name="aisi_desc" value="{{ $observationData->obs_assigner_desc }}">
                                    <input type="hidden" name="aisi_target_date" value="{{ \Carbon\Carbon::parse($observationData->obs_final_tar_date_time)->format('Y-m-d') }}">

                                    <div class="btn-submit-section text-center">
                                        <input type="hidden" name="editobtype" value="{{ $observationData->obs_type_id}}" />
                                        <input type="submit" class="btn btn-success submit-buttons" name="approve" value="Approve" />
                                        <input type="submit" class="btn btn-danger submit-buttons" name="reject" value="Reject" />
                                    </div>
                                </div>
                                @endif

                                @if(

                                !in_array($observationData->obs_app_status,[5,9,10,3]) &&

                                (

                                in_array((int)$user_type,$obsPermission['view_supadmin'])

                                ||

                                (
                                in_array((int)$user_type,$obsPermission['view_assigner']) &&
                                in_array($observationData->obs_app_status,[1,8])
                                )

                                ||

                                (
                                ($observationData->obs_assigner_id == Auth::user()->id ||
                                in_array((int)$user_type,$obsPermission['view_ad']))
                                && in_array($observationData->obs_app_status,[4,7])
                                )

                                ||

                                (
                                in_array((int)$user_type,$obsPermission['approve']) &&
                                $observationData->obs_app_status == 5
                                )

                                ||

                                (
                                in_array((int)$user_type,$obsPermission['view_ad']) &&
                                $observationData->obs_app_status == 9
                                )

                                )

                                )
                                <div class="btn-submit-section text-center">
                                    <x-button-submit class="submit"></x-button-submit>
                                </div>
                                @endif
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!--end row-->
    </div>
</div>
@stop
@push('script')
<script type="text/javascript">
    $(document).ready(function() {
        $.validator.addMethod("noLeadingSpaces", function(value, element) {
            return value.trim().length >= 3;
        }, "Please enter at least 3 characters");
    });

    function dateData() {
        $(".datepicker").datepicker({
            autoclose: true,
            startDate: new Date(),
            format: 'dd-mm-yyyy'
        }).on('changeDate', function(selected) {
            var minDate = new Date(selected.date.valueOf());
        });
    }

    function validateFileInputs() {
        let isValid = true;

        $('input[name="useeafterfix[]"]').each(function() {
            let field = $(this);
            let errorSpan = field.closest('.form-input').find('.fileuploaderror');

            errorSpan.text('');
            field.removeClass('is-invalid');

            if (!field.val()) {
                errorSpan.text('Image upload is required').addClass('text-danger');
                field.addClass('is-invalid');
                isValid = false;
            }
        });

        return isValid;
    }

    function initializeFileInputHandlers() {
        $("input[name='useeafterfix[]']").off('change').on('change', function(event) {
            let file = event.target.files[0];
            let field = $(this);
            let previewImg = field.closest('.fileinput').find('.fileinput-preview img');
            let errorSpan = field.closest('.form-input').find('.fileuploaderror');

            errorSpan.text('');
            field.removeClass('is-invalid');

            if (file) {
                if (file.type.match('image.*')) {

                    let reader = new FileReader();
                    reader.onload = function(e) {
                        previewImg.attr("src", e.target.result);
                    };
                    reader.readAsDataURL(file);
                } else if (file.type === 'application/pdf') {
                    previewImg.attr("src", "{{ asset('assets/images/pdf-icon.jpg') }}");
                } else {
                    $(this).val('');
                    previewImg.attr("src", "{{ asset('assets/images/photo.png') }}");

                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: 'Please upload PNG / JPG / JPEG image or PDF file',
                        confirmButtonColor: '#3085d6'
                    });
                }
            }
        });
    }

    $(document).on('click', '.addMorcerti', function(e) {
        e.preventDefault();
        let newFields = `
        <div class="col-sm-4 mt-3">
            <span class="float-right removeCertinew" style="cursor: pointer;">
                <i class="fa fa-trash" style="color:red!important;"></i>
            </span>
            <div class="form-group form-input">
                <div class="fileinput fileinput-new" data-provides="fileinput">
                    <div class="fileinput-preview img-thumbnail" data-trigger="fileinput" style="width: 200px; height: 150px;">
                        <img src="{{ asset('assets/images/photo.png') }}" />
                    </div>
                    <div style="margin-right: 5px;">
                        <span class="btn-file" style="display: inline-block;">
                            <span class="btn btn-sm btn-primary fileinput-new">Upload attachment</span>
                            <span class="btn btn-sm btn-warning fileinput-exists">Change</span>
                            <input type="file" name="useeafterfix[]" class="form-control useeafterfix" accept="image/*,application/pdf">
                        </span>
                    </div>
                 
                </div>
                <span class="error fileuploaderror text-danger" style="font-size: 12px;"></span>
            </div>
        </div>
    `;
        $('.competency-details .row').append(newFields);

        initializeFileInputHandlers();
    });

    $(document).on('click', '.removeCertinew', function() {
        $(this).closest('.col-sm-4').remove();
    });

    $(document).ready(function() {
        initializeFileInputHandlers();

        dateData();
        setTargetDate();

        function setTargetDate() {
            var riskRating = $('#obs_risk_id').val();
            console.log('Risk Rating:', riskRating);
            if (!riskRating) {
                $('#obs_assigner_target_date').val('');
                return;
            }
            var targetDate = new Date();
            if (riskRating == 1) {
                targetDate.setDate(targetDate.getDate() + 10);
            } else if (riskRating == 2) {
                targetDate.setDate(targetDate.getDate() + 5);
            } else if (riskRating == 3) {
                targetDate.setHours(targetDate.getHours() + 48);
            } else {
                $('#obs_assigner_target_date').val('');
                return;
            }
            var formattedDate = ('0' + targetDate.getDate()).slice(-2) + '-' +
                ('0' + (targetDate.getMonth() + 1)).slice(-2) + '-' +
                targetDate.getFullYear();

            $('#obs_assigner_target_date').val(formattedDate);
            $('#obs_assigner_target_date').datepicker('update', formattedDate);
            $('#obs_assigner_target_date_hidden').val(formattedDate)
        }

        $('#obs_risk_id').on('change', function() {
            setTargetDate();
        });

        $('#observationView').validate({
            ignore: [],
            rules: {
                obs_assigner_id: {
                    required: true
                },
                assigner_desc: {
                    required: true,
                    noLeadingSpaces: true

                },
                obs_risk_id: {
                    required: true
                },
                obs_assigner_desc: {
                    required: true,
                    noLeadingSpaces: true

                },
                assigner_description: {
                    required: true,
                    noLeadingSpaces: true

                },
                obs_hsse_type_id: {
                    required: true,
                    noLeadingSpaces: true

                },
                obs_hsse_es_type_id: {
                    required: true,
                    noLeadingSpaces: true

                },
                'useeafterfix[]': {
                    required: true
                },
            },
            messages: {
                obs_assigner_id: {
                    required: "{{ __('Select Assignee') }}"
                },
                assigner_desc: {
                    required: "{{ __('Remarks required') }}",
                    noLeadingSpaces: "Please enter at least 3 characters"

                },
                obs_risk_id: {
                    required: "{{ __('Select Risk Rating') }}"
                },
                obs_assigner_desc: {
                    required: "{{ __('Description required') }}",
                    noLeadingSpaces: "Please enter at least 3 characters"

                },
                assigner_description: {
                    required: "{{ __('Description required') }}",
                    noLeadingSpaces: "Please enter at least 3 characters"

                },
                obs_hsse_type_id: {
                    required: "{{ __('Reason required') }}",
                    noLeadingSpaces: "Please enter at least 3 characters"

                },
                obs_hsse_es_type_id: {
                    required: "{{ __('Reason required') }}",
                    noLeadingSpaces: "Please enter at least 3 characters"

                },
                'useeafterfix[]': {
                    required: "{{'image is required'}}"
                }
            },
            errorElement: 'span',
            errorPlacement: function(error, element) {
                error.addClass('invalid-feedback');
                element.closest('.form-input').append(error);
            },
            highlight: function(element) {
                $(element).addClass('is-invalid');
            },
            unhighlight: function(element) {
                $(element).removeClass('is-invalid');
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