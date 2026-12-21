@extends('admin.layouts.layout')
@section('title', __('safety_inspection_management.atar_inspection_view'))
@section('pageurl', admin_url('monthly_inspection/atar'))
@push('style')
    <style>
        .table td {
            border: 1px solid #ccc;
            padding: 8px;
            text-align: center;
        }

        #insp_assigner_target_date:disabled,
        #fk_insp_so_datetime:disabled {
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
                            <li class="breadcrumb-item">{{ __('safety_inspection_management.inspection_management') }}</li>
                            <li class="breadcrumb-item active"><a href="{{ admin_url('monthly_inspection/atar') }}">{{ __('safety_inspection_management.atar_inspection') }}</a></li>
                            <li class="breadcrumb-item active" aria-current="page">{{ __('safety_inspection_management.atar_inspection_view') }}</li>
                        </ol>
                    </nav>
                </div>

            </div>
            <div class="row">
                <div class="col">
                    @php
                        $Permission = PERMIS;
                        $url = '';
                        if (isset($insAtarData)) {
                            $atarStatus = (int) $insAtarData->insp_app_status;
                            if (in_array($atarStatus, [INSP_STATUS['WAITING_CA_ASSIGN'], INSP_STATUS['OVERDUE']], true)) {
                                $url = 'monthly_inspection/add/saveStatus';
                            } elseif (in_array($atarStatus, [INSP_STATUS['CA_PENDING'], INSP_STATUS['REVIEWER_REJECTED']], true)) {
                                $url = 'monthly_inspection/add/action';
                            } elseif (in_array($atarStatus, INSP_STAGE_STATUS['reviewer'], true)) {
                                $url = 'monthly_inspection/atar/reviewer_approve';
                            } elseif (in_array($atarStatus, INSP_STAGE_STATUS['verifier'], true)) {
                                $url = 'monthly_inspection/atar/verifier_approve';
                            } elseif (in_array($atarStatus, INSP_STAGE_STATUS['approver'], true)) {
                                $url = 'monthly_inspection/atar/approver_approve';
                            } elseif ($atarStatus === INSP_STATUS['APPROVED_CLOSED']) {
                                $url = 'monthly_inspection/add/action';
                            }
                        }
                    @endphp
                  
                        <div class="card mainCard">
                            <div class="card border-top border-0 border-4 border-primary">

                                <div class="card-body">
                                    <div class="card-header">
                                        <div class="d-lg-flex align-items-center gap-3">

                                            <div class="position-relative">
                                                <h5 class="card-title">{{ __('safety_inspection_management.atar_inspection_view') }}</h5>
                                            </div>
                                            <div class="ms-auto">
                                                <x-button-back
                                                    href="{{ admin_url('monthly_inspection/atar') }}"></x-button-back>
                                            </div>
                                        </div>
                                    </div>
                                    <hr />

                                      <form method="POST" id="observationView" action="{{ admin_url($url) }}" enctype="multipart/form-data">
                                    @csrf
                                    <div class="col-12">
                                        <div class="card p-3">
                                            <div class="container-bg p-9">
                                                <h5>{{ __('safety_inspection_management.basic_details') }}</h5>
                                            </div>
                                            <div class="card-body p-0">
                                                <div class="table-responsive table-bordered">
                                                <table class="table" style="width: 100%; margin-bottom: 0;">
                                                    <tbody>
                                                        <tr>
                                                            <td style="width: 20%; text-align: left;"><b>{{ __('safety_inspection_management.atar_id') }}</b></td>
                                                            <td style="width: 5%; text-align: center;">:</td>
                                                            <td style="width: 25%; text-align: left;">
                                                                {{ $insAtarData->insp_atar_uni_id }}
                                                            </td>
                                                            <td style="width: 20%; text-align: left;"><b>{{ __('safety_inspection_management.reporter_name') }}</b>
                                                            </td>
                                                            <td style="width: 5%; text-align: center;">:</td>
                                                            <td style="width: 25%; text-align: left;">
                                                                {{ getUsername($insAtarData->insp_reporter_id) }}
                                                                <input type="hidden" id="supperviser_reporter_id"
                                                                    name="supperviser_reporter_id"
                                                                    value="{{ $insAtarData->insp_reporter_id }}">
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td style="width: 20%; text-align: left;"><b>{{ __('safety_inspection_management.reporters_designation_label') }}</b></td>
                                                            <td style="width: 5%; text-align: center;">:</td>
                                                            <td style="width: 25%; text-align: left;">
                                                                {{ getDesignationname($insAtarData->insp_reporter_desg_id) }}
                                                                <input type="hidden" id="fk_insp_supervisor_des_id"
                                                                    name="fk_insp_supervisor_des_id"
                                                                    value="{{ $insAtarData->insp_reporter_desg_id }}">
                                                            </td>
                                                            <td style="width: 20%; text-align: left;"><b>{{ __('safety_inspection_management.reported_date_time_label') }}</b></td>
                                                            <td style="width: 5%; text-align: center;">:</td>
                                                            <td style="width: 25%; text-align: left;">
                                                                {{ Displaydatetimeformat($insAtarData->insp_report_datetime) }}
                                                            </td>
                                                        </tr>

                                                        <tr>
                                                            <td style="width: 20%; text-align: left;">
                                                                <b>{{ __('common.company_name') }}</b>
                                                            </td>
                                                            <td style="width: 5%; text-align: center;">:</td>
                                                            <td style="width: 25%; text-align: left;">
                                                                {{ getCompanyname(isset($insAtarData->insp_comp_id) ? $insAtarData->insp_comp_id : '-') }}
                                                            </td>
                                                            <td style="width: 20%; text-align: left;">
                                                                <b>{{ __('common.loc_name') }}</b>
                                                            </td>
                                                            <td style="width: 5%; text-align: center;">:</td>
                                                            <td style="width: 25%; text-align: left;">
                                                                {{ getLocationname(isset($insAtarData->insp_area_id) ? $insAtarData->insp_area_id : '-') }}
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td style="width: 20%; text-align: left;">
                                                                <b>{{ __('common.unit_name') }}</b>
                                                            </td>
                                                            <td style="width: 5%; text-align: center;">:</td>
                                                            <td style="width: 25%; text-align: left;">
                                                                {{ getUnitname(isset($insAtarData->insp_building_id) ? $insAtarData->insp_building_id : '-') }}
                                                            </td>
                                                            <td style="width: 20%; text-align: left;">
                                                                <b>{{ __('common.dept_name') }}</b>
                                                            </td>
                                                            <td style="width: 5%; text-align: center;">:</td>
                                                            <td style="width: 25%; text-align: left;">
                                                                {{ getDepartment(isset($insAtarData->insp_dept_id) ? $insAtarData->insp_dept_id : '-') }}
                                                            </td>
                                                        </tr>
                                                        <tr>

                                                            <td style="width: 20%; text-align: left;"><b>{{ __('safety_inspection_management.project') }}</b></td>
                                                            <td style="width: 5%; text-align: center;">:</td>
                                                            <td style="width: 25%; text-align: left;">
                                                                {{-- {{ $insAtarData->insp_project_id }} --}}
                                                                  {{ isset($insAtarData->insp_project_id) ? getProject($insAtarData->insp_project_id) : '-' }}
                                                            </td>
                                                            <td style="width: 20%; text-align: left;"><b>{{ __('safety_inspection_management.category') }}</b></td>
                                                            <td style="width: 5%; text-align: center;">:</td>
                                                            <td style="width: 25%; text-align: left;">
                                                                {{ $inspectioncat }}
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td style="width: 20%; text-align: left;"><b>{{ __('safety_inspection_management.date_of_inspection_label') }}</b>
                                                            </td>
                                                            <td style="width: 5%; text-align: center;">:</td>
                                                            <td style="width: 25%; text-align: left;" colspan="4">
                                                                {{ Displaydateformat($insAtarData->insp_date) }}
                                                            </td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                <div class="card p-3">
                                    <div class="container-bg p-9">
                                        <h5>{{ __('safety_inspection_management.inspection_details') }}</h5>
                                    </div>
                                    <div class="card-body p-0">
                                        <div class="table-responsive table-bordered">
                                            <table class="table" style="width: 100%; margin-bottom: 0;">
                                                <tbody>
                                                    <tr>
                                                        <td style="width: 20%; text-align: left;"><b>{{ __('safety_inspection_management.items_to_be_checked') }}</b>
                                                        </td>
                                                        <td style="width: 5%; text-align: center;">:</td>
                                                        <td style="width: 25%; text-align: left;">
                                                            {{ $sub_category_data_name }}
                                                        </td>
                                                        <td style="width: 20%; text-align: left;"><b>{{ __('safety_inspection_management.outcome_label') }}</b></td>
                                                        <td style="width: 5%; text-align: center;">:</td>
                                                        <td style="width: 25%; text-align: left;">
                                                            {{ $insAtarData->insp_item_condition != '' ? $item_condition[$insAtarData->insp_item_condition] ?? '-' : '-' }}
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td style="width: 20%; text-align: left;"><b>{{ __('safety_inspection_management.description_label') }}</b></td>
                                                        <td style="width: 5%; text-align: center;">:</td>
                                                        <td style="width: 25%; text-align: left;" colspan="4">
                                                            {{ $insAtarData->insp_desc ?? '-' }}
                                                        </td>

                                                    </tr>
                                                    @if (!empty($evidenceimg))
                                                        <tr>
                                                            <td style="width: 20%; text-align: left;"><b>{{ __('safety_inspection_management.evidence_images') }}</b>
                                                            </td>
                                                            <td style="width: 5%; text-align: center;">:</td>
                                                            <td colspan="4">
                                                                <div class="row">
                                                                    @foreach ($evidenceimg as $attachmnt)
                                                                        @php
                                                                            $filepath =
                                                                                $attachmnt->insp_file_path ?? '';
                                                                            $filename = $attachmnt->insp_filename ?? '';
                                                                            $fileFullpath = url($filepath);
                                                                        @endphp
                                                                        <div class="col-md-3" style="margin-bottom: 15px;">
                                                                            <img src="{{ $fileFullpath }}"
                                                                                alt="Uploaded Image"
                                                                                style="width: 100%; max-width: 100%; height: 200px; object-fit: cover; border: 1px solid #ccc;">
                                                                        </div>
                                                                    @endforeach
                                                                </div>
                                                            </td>
                                                        </tr>
                                                    @endif
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                                @if ($insAtarData->insp_app_status >= 2)
                                    <div class="card p-3">
                                        <div class="container-bg p-9">
                                            <h5>{{ __('safety_inspection_management.assign_reassign_log') }}</h5>

                                        </div>
                                        <div class="card-header m-0 mt-2 "
                                                style="background: orange !important;padding:10px;color:#ffffff;"><b>{{ __('safety_inspection_management.assign_details') }}</b></div>
                                        <div class="card-body p-0">
                                            <div class="table-responsive table-bordered">
                                                @foreach ($obslogstatus as $esclog)
                                                    <table class="table mt-2" style="width: 100%; margin-bottom: 0;">
                                                        <tbody>
                                                            <tr>
                                                                <td style="width: 20%; text-align: left;">
                                                                    <b>{{ __('safety_inspection_management.assign_by') }}</b>
                                                                </td>
                                                                <td style="width: 5%; text-align: center;">:</td>
                                                                <td style="width: 25%; text-align: left;">
                                                                    {{ getUsername($esclog->fk_insp_supervisor_login_id) }}
                                                                </td>
                                                                <td style="width: 20%; text-align: left;"><b>{{ __('safety_inspection_management.assigned_persons_role') }}</b></td>
                                                                <td style="width: 5%; text-align: center;">:</td>
                                                                <td style="width: 25%; text-align: left;">
                                                                    {{ getUsername($esclog->fk_insp_supervisor_login_id) }}
                                                                    <input type="hidden" id="supperviser_reporter_id"
                                                                        name="supperviser_reporter_id"
                                                                        value="{{ $insAtarData->insp_reporter_id }}">
                                                                </td>
                                                            </tr>
                                                            <tr>
                                                                <td style="width: 20%; text-align: left;"><b>{{ __('safety_inspection_management.assigned_persons_designation') }}</b></td>
                                                                <td style="width: 5%; text-align: center;">:</td>
                                                                <td style="width: 25%; text-align: left;">
                                                                    {{ getDesignationname($esclog->fk_insp_supervisor_des_id) }}
                                                                    <input type="hidden" id="fk_insp_supervisor_des_id"
                                                                        name="fk_insp_supervisor_des_id"
                                                                        value="{{ $insAtarData->insp_reporter_desg_id }}">
                                                                </td>
                                                                <td style="width: 20%; text-align: left;"><b>{{ __('safety_inspection_management.assigned_date_time') }}</b></td>
                                                                <td style="width: 5%; text-align: center;">:</td>
                                                                <td style="width: 25%; text-align: left;">
                                                                    {{ Displaydatetimeformat($esclog->created_at) }}
                                                                </td>
                                                            </tr>
                                                            <tr>
                                                                <td style="width: 20%; text-align: left;">
                                                                    <b>{{ __('safety_inspection_management.assign_to') }}</b>
                                                                </td>
                                                                <td style="width: 5%; text-align: center;">:</td>
                                                                <td style="width: 25%; text-align: left;">
                                                                    {{-- @dd($esclog->fk_new_assigner_id) --}}
                                                                    {{ getEmployeename($esclog->fk_new_assigner_id) }}
                                                                </td>
                                                                <td style="width: 20%; text-align: left;"><b>{{ __('safety_inspection_management.target_date_for_ca') }}</b></td>
                                                                <td style="width: 5%; text-align: center;">:</td>
                                                                <td style="width: 25%; text-align: left;">
                                                                    {{ Displaydateformat($esclog->fk_insp_new_target_date) }}
                                                                </td>
                                                            </tr>
                                                            <tr>
                                                                <td style="width: 20%; text-align: left;"><b>{{ __('safety_inspection_management.reason_for_assign') }}</b></td>
                                                                <td style="width: 5%; text-align: center;">:</td>
                                                                <td style="width: 25%; text-align: left;">
                                                                    {{ strip_tags($esclog->fk_insp_supervisor_desc) }}
                                                                </td>
                                                                  <td style="width: 20%; text-align: left;"><b>{{ __('safety_inspection_management.risk_rating') }}</b></td>
                                                                <td style="width: 5%; text-align: center;">:</td>
                                                                <td style="width: 25%; text-align: left;">
                                                                   {{ $risk_ratingdropdown[$esclog->insp_supervisor_risk_id] ?? '' }}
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
                                    ($insAtarData->insp_app_status == 1 || $insAtarData->insp_app_status == 8) &&
                                    !empty(array_intersect(getUserRoleId(Auth::id()), array_merge($Permission['view_ad'] ?? [], $Permission['view_supadmin'] ?? [])))
                                )
                                    <div class="card p-3">
                                        <div class="container-bg p-9">
                                            <h5>{{ __('safety_inspection_management.status_details') }}</h5>
                                        </div>
                                        <div class="card-body">
                                            <div class="row">
                                                <input type="hidden" id="insp_item_auto_id" name="insp_item_auto_id"
                                                    value="{{ $insAtarData->insp_item_auto_id }}">
                                                <input type="hidden" id="insp_reporter_id" name="insp_reporter_id"
                                                    value="{{ $insAtarData->insp_reporter_id }}">
                                                <!-- Risk Rating -->
                                                <div class="col-md-3">
                                                    <div class="form-group form-input">
                                                        <label class="form-label require">{{ __('safety_inspection_management.risk_rating') }}</label>
                                                        <select name="insp_risk_id" id="insp_risk_id"
                                                            class="form-control select2" style="width: 100%">
                                                            <option value="">{{ __('safety_inspection_management.select_risk') }}</option>
                                                            @foreach ($risk_ratingdropdown as $id => $risk_level)
                                                                <option value="{{ $id }}"
                                                                    @if ($insAtarData->insp_risk_id == $id) selected @endif>
                                                                    {{ $risk_level }}
                                                                </option>
                                                            @endforeach
                                                        </select>
                                                        <span class="text-danger cont_company_error"
                                                            style="font-size: 12px;"></span>
                                                    </div>
                                                </div>
                                                <!-- Assignee -->
                                                <div class="col-md-3">
                                                    <div class="form-group form-input">
                                                        <label class="form-label require">{{ __('safety_inspection_management.assignee') }}</label>
                                                        <select name="insp_assigner_id" id="insp_assigner_id"
                                                            class="form-control select2" style="width: 100%">
                                                            <option value="">{{ __('safety_inspection_management.select_assignee') }}</option>
                                                            @foreach ($employeeList as $employee)
                                                                <option value="{{ encryptId($employee->user_id) }}"
                                                                    @if ($employee->emp_name == $employee->user_id) selected @endif>
                                                                    {{ $employee->emp_name }}
                                                                </option>
                                                            @endforeach
                                                        </select>
                                                        <span class="text-danger cont_company_error"
                                                            style="font-size: 12px;"></span>
                                                    </div>
                                                    <input type="hidden" id="assigner_type_id" name="assigner_type_id"
                                                        value="{{ $employee->user_role ?? '' }}">
                                                <span class="text-danger cont_company_error"
                                                            style="font-size: 12px;"></span>
                                                </div>
                                                <!-- Target Date -->
                                                <div class="col-md-3">
                                                    <div class="form-group form-input">
                                                        <label class="form-label">{{ __('safety_inspection_management.target_date') }}</label>
                                                        <input type="text" id="insp_assigner_target_date"
                                                            name="insp_assigner_target_date" disabled
                                                            class="form-control datepicker">
                                                        <input type="hidden" name="insp_assigner_target_date"
                                                            id="insp_assigner_target_date_hidden">
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-md-12 mt-2">
                                                <div class="form-group form-input">
                                                    <label class="form-label require">{{ __('safety_inspection_management.remarks') }}</label>
                                                    <textarea id="assigner_desc" class="form-control" name='assigner_desc' rows="4" cols="4"></textarea>
                                                    <span class="text-danger other_cert_start_date_error"
                                                        style="font-size: 12px;"></span>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="submit-button" style="text-align:center;">
                                            <x-button-submit class="submit"></x-button-submit>
                                        </div>
                                    </div>
                                @endif
                                @if ($insAtarData->insp_app_status >= 5 || $insAtarData->insp_app_status == 3)
                                    @if ($obscastatus->isNotEmpty())
                                        <div class="card p-3">
                                            <div class="container-bg p-9">
                                                <h5>{{ __('safety_inspection_management.action_taken_log') }}</h5>
                                            </div>
                                            @foreach ($obscastatus as $status)
                                                <div class="card-body p-0 {{ $loop->first ? '' : 'mt-2' }}">
                                                    <div class="table-responsive table-bordered">
                                                        <table class="table" style="width: 100%; margin-bottom: 0;">
                                                            <tbody>
                                                                <tr>
                                                                    <td style="width: 20%; text-align: left;"><b>{{ __('safety_inspection_management.assignee_name') }}</b></td>
                                                                    <td style="width: 5%; text-align: center;">:</td>
                                                                    <td style="width: 25%; text-align: left;">
                                                                        {{ getUsername($status->fk_insp_assigner_login_id) }}
                                                                    </td>
                                                                    <td style="width: 20%; text-align: left;"><b>{{ __('safety_inspection_management.assignee_role') }}</b></td>
                                                                    <td style="width: 5%; text-align: center;">:</td>
                                                                    <td style="width: 25%; text-align: left;">
                                                                        {{ getUserRoleName($status->fk_insp_assigner_login_id) }}
                                                                    </td>
                                                                </tr>
                                                                <tr>
                                                                    <td style="width: 20%; text-align: left;"><b>{{ __('safety_inspection_management.assignee_designation') }}</b></td>
                                                                    <td style="width: 5%; text-align: center;">:</td>
                                                                    <td style="width: 25%; text-align: left;">
                                                                        {{ getDesignationname($status->fk_insp_assigner_des_id) }}
                                                                    </td>
                                                                    <td style="width: 20%; text-align: left;"><b>{{ __('safety_inspection_management.submitted_date') }}</b></td>
                                                                    <td style="width: 5%; text-align: center;">:</td>
                                                                    <td style="width: 25%; text-align: left;">
                                                                        {{ Displaydateformat($status->fk_insp_ca_datetime) }}
                                                                    </td>
                                                                </tr>
                                                                <tr>
                                                                    <td style="width: 20%; text-align: left;">
                                                                        <b>{{ __('safety_inspection_management.description_by_assignee') }}</b></td>
                                                                    <td style="width: 5%; text-align: center;">:</td>
                                                                    <td style="width: 75%; text-align: left;"
                                                                        colspan="4">
                                                                        {{ $status->fk_insp_ca_desc }}
                                                                    </td>
                                                                </tr>
                                                                <tr>
                                                                    <td style="width: 20%; text-align: left;">
                                                                        <b>{{ __('safety_inspection_management.uploaded_images') }}</b>
                                                                    </td>
                                                                    <td style="width: 5%; text-align: center;">:</td>
                                                                    <td style="width: 75%; text-align: left;" colspan="4">
                                                                        <div style="display: flex; flex-wrap: wrap; gap: 10px;">

                                                                            @php
                                                                                $filteredImages = $actionimage->where(
                                                                                    'fk_ca_log_id',
                                                                                    $status->ca_log_id
                                                                                );
                                                                            @endphp

                                                                            @if ($filteredImages->isNotEmpty())
                                                                                @foreach ($filteredImages as $actimg)

                                                                                    @php
                                                                                        $filePath = $actimg->insp_file_path
                                                                                            ? asset('storage/' . $actimg->insp_file_path)
                                                                                            : asset('assets/images/photo.png');

                                                                                        $extension = strtolower(
                                                                                            pathinfo($actimg->insp_file_path, PATHINFO_EXTENSION)
                                                                                        );

                                                                                        $imageExtensions = ['jpg', 'jpeg', 'png', 'gif', 'bmp', 'webp'];
                                                                                    @endphp

                                                                                    @if (in_array($extension, $imageExtensions))
                                                                                        {{-- IMAGE FILE --}}
                                                                                        <div class="fileinput-preview img-thumbnail"
                                                                                            style="width: 200px; height: 150px; text-align: center; overflow: hidden;">
                                                                                            <a data-fancybox="gallery" href="{{ $filePath }}">
                                                                                                <img src="{{ $filePath }}"
                                                                                                    alt="Uploaded Image"
                                                                                                    style="max-width: 100%; max-height: 100%; border-radius: 5px;">
                                                                                            </a>
                                                                                        </div>
                                                                                    @else
                                                                                        {{-- DOCUMENT FILE --}}
                                                                                        <div class="img-thumbnail"
                                                                                            style="width: 200px; height: 150px; display: flex; align-items: center; justify-content: center;">
                                                                                            <a href="{{ $filePath }}" target="_blank">
                                                                                                📄 View Document
                                                                                            </a>
                                                                                        </div>
                                                                                    @endif

                                                                                @endforeach
                                                                            @else
                                                                                <p>{{ __('safety_inspection_management.no_images_uploaded') }}</p>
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
                                @endif
                                @php
                                    $allApprLogs = (isset($atarApprovalLogs) && $atarApprovalLogs->isNotEmpty()) ? $atarApprovalLogs : ((isset($getObsApproval) && is_object($getObsApproval)) ? $getObsApproval : collect());
                                    $rLogs = $reviewerLogs ?? collect();
                                    $vLogs = $verifierLogs ?? collect();
                                    $aLogs = $approverLogs ?? collect();
                                    $legacyLogs = $allApprLogs->filter(fn ($l) => in_array((int) $l->approval_type_id, [INSP_LOG_TYPE['LEGACY_APPROVED'], INSP_LOG_TYPE['LEGACY_REJECTED']], true));
                                @endphp

                                {{-- 1. Reviewer Approval Log --}}
                                @if ($rLogs->isNotEmpty())
                                    <div class="card p-3">
                                        <label for="" class="fw-bold p-2 btn-primary" style="font-size:18px;" id="card-header-box">{{ __('safety_inspection_management.reviewer_log_details') }}</label>
                                        <div class="card-body p-0">
                                            @foreach ($rLogs as $rLog)
                                                @php
                                                    $isRevAppr = ((int) $rLog->approval_type_id === INSP_LOG_TYPE['REVIEWER_APPROVED']);
                                                    $reason = $rLog->fk_approver_app_desc ?: ($rLog->fk_approver_rej_desc ?: ($rLog->remarks ?? ''));
                                                @endphp
                                                <div class="table-responsive table-bordered mt-2">
                                                    <table class="table" style="width: 100%; margin-bottom: 0;">
                                                        <tbody>
                                                            <tr>
                                                                <td style="width: 20%; text-align: left;"><b>{{ __('common.status') }}</b></td>
                                                                <td style="width: 5%; text-align: center;">:</td>
                                                                <td style="width: 25%; text-align: left;">
                                                                    @if ($isRevAppr)
                                                                        <span class="badge bg-success">{{ __('safety_inspection_management.reviewed') }}</span>
                                                                    @else
                                                                        <span class="badge bg-danger">{{ __('common.rejected') }}</span>
                                                                    @endif
                                                                </td>
                                                                <td style="width: 20%; text-align: left;"><b>{{ __('safety_inspection_management.rev_rej_DT') }}</b></td>
                                                                <td style="width: 5%; text-align: center;">:</td>
                                                                <td style="width: 25%; text-align: left;">
                                                                    {{ Displaydatetimeformat($rLog->approver_report_dt ?? $rLog->action_datetime ?? $rLog->created_at) }}
                                                                </td>
                            </tr>
                                                            <tr>
                                                                <td style="width: 20%; text-align: left;"><b>{{ __('safety_inspection_management.rev_rej_by') }}</b></td>
                                                                <td style="width: 5%; text-align: center;">:</td>
                                                                <td style="width: 25%; text-align: left;">
                                                                    {{ getUsername($rLog->approver_login_id) }} ({{ getUserRoleName($rLog->approver_login_id) }})
                                                                </td>
                                                                <td style="width: 20%; text-align: left;"><b>{{ __('safety_inspection_management.ca_completed_by') }}</b></td>
                                                                <td style="width: 5%; text-align: center;">:</td>
                                                                <td style="width: 25%; text-align: left;">
                                                                    {{ getUsername($rLog->fk_assigner_login_id ?? $insAtarData->insp_assigner_id) }}
                                                                </td>
                                                            </tr>
                                                            @if (!$isRevAppr)
                                                                <tr>
                                                                    <td style="width: 20%; text-align: left;"><b>{{ __('common.rej_for_res') }}</b></td>
                                                                    <td style="width: 5%; text-align: center;">:</td>
                                                                    <td style="width: 75%; text-align: left;" colspan="4">{{ $reason }}</td>
                                                                </tr>
                                                            @else
                                                                @if (!empty($reason))
                                                                    <tr>
                                                                        <td style="width: 20%; text-align: left;"><b>{{ __('safety_inspection_management.rev_res') }}</b></td>
                                                                        <td style="width: 5%; text-align: center;">:</td>
                                                                        <td style="width: 75%; text-align: left;" colspan="4">{{ $reason }}</td>
                                                                    </tr>
                                                                @endif
                                                            @endif
                                                        </tbody>
                                                    </table>
                                                </div>
                                            @endforeach
                                        </div>
                                    </div>
                                @endif

                                {{-- 2. Verifier Approval Log --}}
                                @if ($vLogs->isNotEmpty())
                                    <div class="card p-3">
                                        <label for="" class="fw-bold p-2 btn-primary" style="font-size:18px;" id="card-header-box">{{ __('safety_inspection_management.verifier_log_details') }}</label>
                                        <div class="card-body p-0">
                                            @foreach ($vLogs as $vLog)
                                                @php
                                                    $isVerAppr = ((int) $vLog->approval_type_id === INSP_LOG_TYPE['VERIFIER_APPROVED']);
                                                    $revApprovedLog = $rLogs->where('approval_type_id', INSP_LOG_TYPE['REVIEWER_APPROVED'])->last();
                                                    $revByName = $revApprovedLog ? getUsername($revApprovedLog->approver_login_id) : '-';
                                                    $reason = $vLog->fk_approver_app_desc ?: ($vLog->fk_approver_rej_desc ?: ($vLog->remarks ?? ''));
                                                @endphp
                                                <div class="table-responsive table-bordered mt-2">
                                                    <table class="table" style="width: 100%; margin-bottom: 0;">
                                                        <tbody>
                                                            <tr>
                                                                <td style="width: 20%; text-align: left;"><b>{{ __('common.status') }}</b></td>
                                                                <td style="width: 5%; text-align: center;">:</td>
                                                                <td style="width: 25%; text-align: left;">
                                                                    @if ($isVerAppr)
                                                                        <span class="badge bg-success">{{ __('safety_inspection_management.verified') }}</span>
                                                                    @else
                                                                        <span class="badge bg-danger">{{ __('common.rejected') }}</span>
                                                                    @endif
                                                                </td>
                                                                <td style="width: 20%; text-align: left;"><b>{{ __('safety_inspection_management.ver_rej_DT') }}</b></td>
                                                                <td style="width: 5%; text-align: center;">:</td>
                                                                <td style="width: 25%; text-align: left;">
                                                                    {{ Displaydatetimeformat($vLog->approver_report_dt ?? $vLog->action_datetime ?? $vLog->created_at) }}
                                                                </td>
                                                            </tr>
                                                            <tr>
                                                                <td style="width: 20%; text-align: left;"><b>{{ __('safety_inspection_management.ver_rej_by') }}</b></td>
                                                                <td style="width: 5%; text-align: center;">:</td>
                                                                <td style="width: 25%; text-align: left;">
                                                                    {{ getUsername($vLog->approver_login_id) }} ({{ getUserRoleName($vLog->approver_login_id) }})
                                                                </td>
                                                                <td style="width: 20%; text-align: left;"><b>{{ __('safety_inspection_management.reviewed_by') }}</b></td>
                                                                <td style="width: 5%; text-align: center;">:</td>
                                                                <td style="width: 25%; text-align: left;">
                                                                    {{ $revByName }}
                                                                </td>
                                                            </tr>
                                                            @if (!$isVerAppr)
                                                                <tr>
                                                                    <td style="width: 20%; text-align: left;"><b>{{ __('common.rej_for_res') }}</b></td>
                                                                    <td style="width: 5%; text-align: center;">:</td>
                                                                    <td style="width: 75%; text-align: left;" colspan="4">{{ $reason }}</td>
                                                                </tr>
                                                            @else
                                                                @if (!empty($reason))
                                                                    <tr>
                                                                        <td style="width: 20%; text-align: left;"><b>{{ __('safety_inspection_management.ver_res') }}</b></td>
                                                                        <td style="width: 5%; text-align: center;">:</td>
                                                                        <td style="width: 75%; text-align: left;" colspan="4">{{ $reason }}</td>
                                                                    </tr>
                                                                @endif
                                                            @endif
                                                        </tbody>
                                                    </table>
                                                </div>
                                            @endforeach
                                        </div>
                                    </div>
                                @endif

                                {{-- 3. Approver Approval Log --}}
                                @if ($aLogs->isNotEmpty())
                                    <div class="card p-3">
                                        <label for="" class="fw-bold p-2 btn-primary" style="font-size:18px;" id="card-header-box">{{ __('safety_inspection_management.approver_log_details') }}</label>
                                        <div class="card-body p-0">
                                            @foreach ($aLogs as $aLog)
                                                @php
                                                    $isApproverAppr = ((int) $aLog->approval_type_id === INSP_LOG_TYPE['APPROVER_APPROVED']);
                                                    $verApprovedLog = $vLogs->where('approval_type_id', INSP_LOG_TYPE['VERIFIER_APPROVED'])->last();
                                                    $verByName = $verApprovedLog ? getUsername($verApprovedLog->approver_login_id) : '-';
                                                    $reason = $aLog->fk_approver_app_desc ?: ($aLog->fk_approver_rej_desc ?: ($aLog->remarks ?? ''));
                                                @endphp
                                                <div class="table-responsive table-bordered mt-2">
                                                    <table class="table" style="width: 100%; margin-bottom: 0;">
                                                        <tbody>
                                                            <tr>
                                                                <td style="width: 20%; text-align: left;"><b>{{ __('common.status') }}</b></td>
                                                                <td style="width: 5%; text-align: center;">:</td>
                                                                <td style="width: 25%; text-align: left;">
                                                                    @if ($isApproverAppr)
                                                                        <span class="badge bg-success">{{ __('common.approved') }}</span>
                                                                    @else
                                                                        <span class="badge bg-danger">{{ __('common.rejected') }}</span>
                                                                    @endif
                                                                </td>
                                                                <td style="width: 20%; text-align: left;"><b>{{ __('common.app_rej_DT') }}</b></td>
                                                                <td style="width: 5%; text-align: center;">:</td>
                                                                <td style="width: 25%; text-align: left;">
                                                                    {{ Displaydatetimeformat($aLog->approver_report_dt ?? $aLog->action_datetime ?? $aLog->created_at) }}
                                                                </td>
                                                            </tr>
                                                            <tr>
                                                                <td style="width: 20%; text-align: left;"><b>{{ __('common.app_rej_by') }}</b></td>
                                                                <td style="width: 5%; text-align: center;">:</td>
                                                                <td style="width: 25%; text-align: left;">
                                                                    {{ getUsername($aLog->approver_login_id) }} ({{ getUserRoleName($aLog->approver_login_id) }})
                                                                </td>
                                                                <td style="width: 20%; text-align: left;"><b>{{ __('safety_inspection_management.verified_by') }}</b></td>
                                                                <td style="width: 5%; text-align: center;">:</td>
                                                                <td style="width: 25%; text-align: left;">
                                                                    {{ $verByName }}
                                                                </td>
                                                            </tr>
                                                            @if (!$isApproverAppr)
                                                                <tr>
                                                                    <td style="width: 20%; text-align: left;"><b>{{ __('common.rej_for_res') }}</b></td>
                                                                    <td style="width: 5%; text-align: center;">:</td>
                                                                    <td style="width: 75%; text-align: left;" colspan="4">{{ $reason }}</td>
                                                                </tr>
                                                            @else
                                                                @if (!empty($reason))
                                                                    <tr>
                                                                        <td style="width: 20%; text-align: left;"><b>{{ __('common.app_res') }}</b></td>
                                                                        <td style="width: 5%; text-align: center;">:</td>
                                                                        <td style="width: 75%; text-align: left;" colspan="4">{{ $reason }}</td>
                                                                    </tr>
                                                                @endif
                                                            @endif
                                                        </tbody>
                                                    </table>
                                                </div>
                                            @endforeach
                                        </div>
                                    </div>
                                @endif

                                {{-- Legacy logs if present --}}
                                @if ($legacyLogs->isNotEmpty())
                                    <div class="card p-3">
                                        <div class="container-bg p-9">
                                            <h5>{{ __('safety_inspection_management.approval_log') }}</h5>
                                        </div>
                                        <div class="card-body p-0">
                                            @foreach ($legacyLogs as $lLog)
                                                @php
                                                    $isLegacyAppr = ((int) $lLog->approval_type_id === INSP_LOG_TYPE['LEGACY_APPROVED']);
                                                    $reason = $lLog->fk_approver_app_desc ?: ($lLog->fk_approver_rej_desc ?: ($lLog->remarks ?? ''));
                                                @endphp
                                                <div class="table-responsive table-bordered mt-2">
                                                    <table class="table" style="width: 100%; margin-bottom: 0;">
                                                        <tbody>
                                                            <tr>
                                                                <td style="width: 20%; text-align: left;"><b>{{ __('common.status') }}</b></td>
                                                                <td style="width: 5%; text-align: center;">:</td>
                                                                <td style="width: 25%; text-align: left;">
                                                                    <span class="badge {{ $isLegacyAppr ? 'bg-success' : 'bg-danger' }}">
                                                                        {{ $isLegacyAppr ? __('safety_inspection_management.approved_badge') : __('safety_inspection_management.rejected_badge') }}
                                                                    </span>
                                                                </td>
                                                                <td style="width: 20%; text-align: left;"><b>{{ __('safety_inspection_management.approved_rejected_date_time') }}</b></td>
                                                                <td style="width: 5%; text-align: center;">:</td>
                                                                <td style="width: 25%; text-align: left;">
                                                                    {{ Displaydatetimeformat($lLog->approver_report_dt ?? $lLog->action_datetime ?? $lLog->created_at) }}
                                                                </td>
                                                            </tr>
                                                            <tr>
                                                                <td style="width: 20%; text-align: left;"><b>{{ __('safety_inspection_management.approved_rejected_by') }}</b></td>
                                                                <td style="width: 5%; text-align: center;">:</td>
                                                                <td style="width: 25%; text-align: left;">
                                                                    {{ getUsername($lLog->approver_login_id) }}
                                                                </td>
                                                                <td style="width: 20%; text-align: left;"><b>{{ __('safety_inspection_management.ca_completed_by') }}</b></td>
                                                                <td style="width: 5%; text-align: center;">:</td>
                                                                <td style="width: 25%; text-align: left;">
                                                                    {{ getUsername($lLog->fk_assigner_login_id ?? $insAtarData->insp_assigner_id) }}
                                                                </td>
                                                            </tr>
                                                            @if (!empty($reason))
                                                                <tr>
                                                                    <td style="width: 20%; text-align: left;"><b>{{ __('common.reason') }}</b></td>
                                                                    <td style="width: 5%; text-align: center;">:</td>
                                                                    <td style="width: 75%; text-align: left;" colspan="4">{{ $reason }}</td>
                                                                </tr>
                                                            @endif
                                                        </tbody>
                                                    </table>
                                                </div>
                                            @endforeach
                                        </div>
                                    </div>
                                @endif
                                @if (
                                        in_array($insAtarData->insp_app_status, [4, 7]) &&
                                        (
                                            in_array((int) $user_type, ($Permission['view_ad'] ?? [])) ||
                                            in_array((int) $user_type, ($Permission['view_supadmin'] ?? [])) ||
                                            in_array((int) $user_id, $obslogstatus->pluck('fk_new_assigner_id')->toArray())
                                        )
                                    )
                                    <div class="card p-3">
                                        <div class="container-bg p-9">
                                            <h5>{{ __('safety_inspection_management.action_taken') }}</h5>
                                        </div>
                                        <div class="card-body">
                                            <div class="row">
                                                <div class="col-md-12">
                                                    <input type="hidden" id="insp_item_auto_id" name="insp_item_auto_id"
                                                        value="{{ $insAtarData->insp_item_auto_id }}">
                                                    <input type="hidden" id="insp_reporter_id" name="insp_reporter_id"
                                                        value="{{ $insAtarData->insp_reporter_id }}">
                                                    <input type="hidden" id="user_id" name="user_id"
                                                        value="{{ $user_id }}">
                                                    <input type="hidden" id="user_type" name="user_type"
                                                        value="{{ $user_type }}">
                                                    <input type="hidden" id="user_des" name="user_des"
                                                        value="{{ $user_des }}">
                                                    <div class="form-group form-input">
                                                        <label class="form-label require">{{ __('safety_inspection_management.description') }}</label>
                                                        <textarea id="insp_assigner_desc" class="form-control" placeholder="{{ __('safety_inspection_management.enter_description') }}" name='insp_assigner_desc'
                                                            rows="4" cols="4"></textarea>
                                                        <span class="text-danger other_cert_start_date_error"
                                                            style="font-size: 12px;"></span>
                                                    </div>
                                                </div>
                                                <div class="col-md-12 mt-2 float-end">
                                                    <span class="btn btn-xs btn-success float-end addMorcerti"><i
                                                            class="fa fa-plus-square"></i> {{ __('safety_inspection_management.add_more') }}</span>
                                                </div>
                                                <div class="col-md-12 competency-details">
                                                    <div class="row">
                                                        <div class="col-md-4 mt-2">
                                                            <label class="mb-2">{{ __('safety_inspection_management.uploads') }}</label>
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
                                                                                class="btn btn-sm btn-primary fileinput-new">{{ __('safety_inspection_management.upload_attachment') }}</span>
                                                                            <span
                                                                                class="btn btn-sm btn-warning fileinput-exists">{{ __('common.change') }}</span>
                                                                            <input type="file" name="useeafterfix[]"
                                                                                class="form-control other_competency_certi"
                                                                                accept="image/*,application/pdf"><br>
                                                                        </span>
                                                                    </div>
                                                                </div>
                                                                <span class="error fileuploaderror"></span>
                                                            </div><br>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="submit-button" style="text-align:center;">
                                            <x-button-submit class="submit"></x-button-submit>
                                        </div>
                                    </div>
                                @endif
           

                                {{-- Level 1: Reviewer Approval Card --}}
                                @if (!empty($stageAccess['reviewer']))
                                    <div class="card p-3">
                                        <div class="container-bg p-9">
                                            <h5>{{ __('safety_inspection_management.reviewer_details') }}</h5>
                                        </div>
                                        <div class="card-body">
                                            <div class="row">
                                                <div class="col-md-4">
                                                    <div class="form-group form-input">
                                                        <label class="form-label">{{ __('safety_inspection_management.name') }}</label>
                                                        <input type="text" readonly class="form-control" value="{{ getUsername($user_id) }}">
                                                    </div>
                                                </div>
                                                <div class="col-md-4">
                                                    <div class="form-group form-input">
                                                        <label class="form-label">{{ __('safety_inspection_management.designation') }}</label>
                                                        <input type="text" readonly class="form-control" value="{{ getDesignationname($user->designation_id) }}">
                                                    </div>
                                                </div>
                                                <div class="col-md-4">
                                                    <div class="form-group form-input">
                                                        <label class="form-label">{{ __('safety_inspection_management.date_and_time') }}</label>
                                                        <input type="text" disabled class="form-control" value="{{ Displaydatetimeformat(now()) }}">
                                                    </div>
                                                </div>
                                                <div class="col-md-12 mt-2">
                                                    <div class="form-group form-input">
                                                        <label class="form-label require">{{ __('safety_inspection_management.reason') }}</label>
                                                        <textarea id="atar_reviewer_res" class="form-control" name='atar_reviewer_res' rows="4" cols="4"></textarea>
                                                        <span class="text-danger atar_reviewer_res" style="font-size: 12px;"></span>
                                                    </div>
                                                </div>
                                            </div>
                                            <input type="hidden" name="insp_item_auto_id" value="{{ $insAtarData->insp_item_auto_id }}">
                                            <input type="hidden" name="aisi_login_id" value="{{ $insAtarData->insp_assigner_id }}" />
                                            <input type="hidden" name="aisi_role_id" value="{{ $insAtarData->insp_assigner_type_id }}" />
                                            <input type="hidden" name="aisi_desc" value="{{ $insAtarData->insp_assigner_desc }}" />
                                            <input type="hidden" name="fk_insp_main_auto_id" value="{{ $insAtarData->fk_insp_main_auto_id }}" />
                                            <input type="hidden" name="aisi_target_date" value="{{ $insAtarData->insp_final_tar_date_time }}" />
                                        </div>
                                        <div class="form-group m-t-10" style="text-align: center;">
                                            <div class="col-sm-offset-2 col-sm-12 submit-button">
                                                <button type="submit" class="btn btn-success submit-buttons" name="approve" value="{{ INSP_ACTION['APPROVE'] }}">{{ __('safety_inspection_management.approve') }}</button>
                                                <button type="submit" class="btn btn-danger submit-buttons" name="approve" value="{{ INSP_ACTION['REJECT'] }}">{{ __('safety_inspection_management.reject') }}</button>
                                            </div>
                                        </div>
                                    </div>
                                @endif

                                {{-- Level 2: Verifier Approval Card --}}
                                @if (!empty($stageAccess['verifier']))
                                    <div class="card p-3">
                                        <div class="container-bg p-9">
                                            <h5>{{ __('safety_inspection_management.verifier_details') }}</h5>
                                        </div>
                                        <div class="card-body">
                                            <div class="row">
                                                <div class="col-md-4">
                                                    <div class="form-group form-input">
                                                        <label class="form-label">{{ __('safety_inspection_management.name') }}</label>
                                                        <input type="text" readonly class="form-control" value="{{ getUsername($user_id) }}">
                                                    </div>
                                                </div>
                                                <div class="col-md-4">
                                                    <div class="form-group form-input">
                                                        <label class="form-label">{{ __('safety_inspection_management.designation') }}</label>
                                                        <input type="text" readonly class="form-control" value="{{ getDesignationname($user->designation_id) }}">
                                                    </div>
                                                </div>
                                                <div class="col-md-4">
                                                    <div class="form-group form-input">
                                                        <label class="form-label">{{ __('safety_inspection_management.date_and_time') }}</label>
                                                        <input type="text" disabled class="form-control" value="{{ Displaydatetimeformat(now()) }}">
                                                    </div>
                                                </div>
                                                <div class="col-md-12 mt-2">
                                                    <div class="form-group form-input">
                                                        <label class="form-label require">{{ __('safety_inspection_management.reason') }}</label>
                                                        <textarea id="atar_verifier_res" class="form-control" name='atar_verifier_res' rows="4" cols="4"></textarea>
                                                        <span class="text-danger atar_verifier_res" style="font-size: 12px;"></span>
                                                    </div>
                                                </div>
                                            </div>
                                            <input type="hidden" name="insp_item_auto_id" value="{{ $insAtarData->insp_item_auto_id }}">
                                            <input type="hidden" name="aisi_login_id" value="{{ $insAtarData->insp_assigner_id }}" />
                                            <input type="hidden" name="aisi_role_id" value="{{ $insAtarData->insp_assigner_type_id }}" />
                                            <input type="hidden" name="aisi_desc" value="{{ $insAtarData->insp_assigner_desc }}" />
                                            <input type="hidden" name="fk_insp_main_auto_id" value="{{ $insAtarData->fk_insp_main_auto_id }}" />
                                            <input type="hidden" name="aisi_target_date" value="{{ $insAtarData->insp_final_tar_date_time }}" />
                                        </div>
                                        <div class="form-group m-t-10" style="text-align: center;">
                                            <div class="col-sm-offset-2 col-sm-12 submit-button">
                                                <button type="submit" class="btn btn-success submit-buttons" name="approve" value="{{ INSP_ACTION['APPROVE'] }}">{{ __('safety_inspection_management.approve') }}</button>
                                                <button type="submit" class="btn btn-danger submit-buttons" name="approve" value="{{ INSP_ACTION['REJECT'] }}">{{ __('safety_inspection_management.reject') }}</button>
                                            </div>
                                        </div>
                                    </div>
                                @endif

                                {{-- Level 3: Approver Approval Card --}}
                                @if (!empty($stageAccess['approver']))
                                    <div class="card p-3">
                                        <div class="container-bg p-9">
                                            <h5>{{ __('safety_inspection_management.approver_details') }}</h5>
                                        </div>
                                        <div class="card-body">
                                            <div class="row">
                                                <div class="col-md-4">
                                                    <div class="form-group form-input">
                                                        <label class="form-label">{{ __('safety_inspection_management.name') }}</label>
                                                        <input type="text" readonly class="form-control" value="{{ getUsername($user_id) }}">
                                                    </div>
                                                </div>
                                                <div class="col-md-4">
                                                    <div class="form-group form-input">
                                                        <label class="form-label">{{ __('safety_inspection_management.designation') }}</label>
                                                        <input type="text" readonly class="form-control" value="{{ getDesignationname($user->designation_id) }}">
                                                    </div>
                                                </div>
                                                <div class="col-md-4">
                                                    <div class="form-group form-input">
                                                        <label class="form-label">{{ __('safety_inspection_management.date_and_time') }}</label>
                                                        <input type="text" disabled class="form-control" value="{{ Displaydatetimeformat(now()) }}">
                                                    </div>
                                                </div>
                                                <div class="col-md-12 mt-2">
                                                    <div class="form-group form-input">
                                                        <label class="form-label require">{{ __('safety_inspection_management.reason') }}</label>
                                                        <textarea id="atar_approver_res" class="form-control" name='atar_approver_res' rows="4" cols="4"></textarea>
                                                        <span class="text-danger atar_approver_res" style="font-size: 12px;"></span>
                                                    </div>
                                                </div>
                                            </div>
                                            <input type="hidden" name="insp_item_auto_id" value="{{ $insAtarData->insp_item_auto_id }}">
                                            <input type="hidden" name="aisi_login_id" value="{{ $insAtarData->insp_assigner_id }}" />
                                            <input type="hidden" name="aisi_role_id" value="{{ $insAtarData->insp_assigner_type_id }}" />
                                            <input type="hidden" name="aisi_desc" value="{{ $insAtarData->insp_assigner_desc }}" />
                                            <input type="hidden" name="fk_insp_main_auto_id" value="{{ $insAtarData->fk_insp_main_auto_id }}" />
                                            <input type="hidden" name="aisi_target_date" value="{{ $insAtarData->insp_final_tar_date_time }}" />
                                        </div>
                                        <div class="form-group m-t-10" style="text-align: center;">
                                            <div class="col-sm-offset-2 col-sm-12 submit-button">
                                                <button type="submit" class="btn btn-success submit-buttons" name="approve" value="{{ INSP_ACTION['APPROVE'] }}">{{ __('safety_inspection_management.approve') }}</button>
                                                <button type="submit" class="btn btn-danger submit-buttons" name="approve" value="{{ INSP_ACTION['REJECT'] }}">{{ __('safety_inspection_management.reject') }}</button>
                                            </div>
                                        </div>
                                    </div>
                                @endif
                        </div>
                </form>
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
                                <span class="btn btn-sm btn-primary fileinput-new">{{ __('safety_inspection_management.upload_attachment') }}</span>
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

        $(document).ready(function() {
            dateData();
            setTargetDate();

            function setTargetDate() {
                var riskRating = $('#insp_risk_id').val();
                console.log('Risk Rating:', riskRating);
                if (!riskRating) {
                    $('#insp_assigner_target_date').val('');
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
                    $('#insp_assigner_target_date').val('');
                    return;
                }
                var formattedDate = ('0' + targetDate.getDate()).slice(-2) + '-' +
                    ('0' + (targetDate.getMonth() + 1)).slice(-2) + '-' +
                    targetDate.getFullYear();

                $('#insp_assigner_target_date').val(formattedDate);
                $('#insp_assigner_target_date').datepicker('update', formattedDate);
                $('#insp_assigner_target_date_hidden').val(formattedDate)
            }
            $('#insp_risk_id').on('change', function() {
                setTargetDate();
            });
        });


        $(document).ready(function() {
            var submitAction = '';
            $('.submit-buttons').on('click', function() {
                submitAction = $(this).val();
            });

            $('#observationView').validate({
                ignore: ':hidden:not(.select2-hidden-accessible), [disabled]',
                rules: {
                    atar_reviewer_res: {
                        required: function() {
                            return $('#atar_reviewer_res').length > 0;
                        },
                        minlength: 3,
                        maxlength: 255,
                        normalizer: function(value) {
                            return $.trim(value);
                        }
                    },
                    atar_verifier_res: {
                        required: function() {
                            return $('#atar_verifier_res').length > 0;
                        },
                        minlength: 3,
                        maxlength: 255,
                        normalizer: function(value) {
                            return $.trim(value);
                        }
                    },
                    atar_approver_res: {
                        required: function() {
                            return $('#atar_approver_res').length > 0;
                        },
                        minlength: 3,
                        maxlength: 255,
                        normalizer: function(value) {
                            return $.trim(value);
                        }
                    },
                    insp_assigner_id: {
                        required: true
                    },
                    assigner_desc: {
                        required: true,
                        minlength: 3,
                        maxlength: 255,
                        normalizer: function(value) {
                            return $.trim(value);
                        }
                    },
                    insp_risk_id: {
                        required: true
                    },
                    insp_assigner_desc: {
                        required: true,
                        minlength: 3,
                        maxlength: 255,
                        normalizer: function(value) {
                            return $.trim(value);
                        }
                    },
                    assigner_description: {
                        required: true,
                        minlength: 3,
                        maxlength: 255,
                        normalizer: function(value) {
                            return $.trim(value);
                        }
                    },
                    insp_hsse_type_id: {
                        required: true
                    },
                    // 'useeafterfix[]': {
                    //     required: function() {
                    //         return $('input[name="useeafterfix[]"]').filter(function() {
                    //             return this.value !== "";
                    //         }).length === 0;
                    //     },
                    //     extension: "jpg|jpeg|png|gif|bmp",
                    // },
                    insp_hsse_es_type_id: {
                        required: true,
                         minlength: 3,
                        maxlength: 255,
                        normalizer: function(value) {
                            return $.trim(value);
                        }
                    },
                },
                messages: {
                    atar_reviewer_res: {
                        required: "{{ __('common.reason_req') }}",
                        minlength: "{{ __('safety_inspection_management.reason_min_chars') }}",
                        maxlength: "{{ __('safety_inspection_management.max_255') }}"
                    },
                    atar_verifier_res: {
                        required: "{{ __('common.reason_req') }}",
                        minlength: "{{ __('safety_inspection_management.reason_min_chars') }}",
                        maxlength: "{{ __('safety_inspection_management.max_255') }}"
                    },
                    atar_approver_res: {
                        required: "{{ __('common.reason_req') }}",
                        minlength: "{{ __('safety_inspection_management.reason_min_chars') }}",
                        maxlength: "{{ __('safety_inspection_management.max_255') }}"
                    },
                    insp_assigner_id: {
                        required: "{{ __('safety_inspection_management.select_assignee') }}"
                    },
                    assigner_desc: {
                        required: "{{ __('safety_inspection_management.remarks_required') }}",
                        minlength: "{{ __('safety_inspection_management.remarks_min') }}",
                        maxlength: "{{ __('safety_inspection_management.max_255') }}"
                    },
                    insp_risk_id: {
                        required: "{{ __('safety_inspection_management.select_risk_rating_msg') }}"
                    },
                    insp_assigner_desc: {
                        required: "{{ __('safety_inspection_management.description_required') }}",
                        minlength: "{{ __('safety_inspection_management.description_min_chars') }}",
                        maxlength: "{{ __('safety_inspection_management.max_255') }}"
                    },
                    assigner_description: {
                        required: "{{ __('safety_inspection_management.description_required') }}",
                        minlength: "{{ __('safety_inspection_management.description_min_chars') }}",
                        maxlength: "{{ __('safety_inspection_management.max_255') }}"
                    },
                    insp_hsse_type_id: {
                        required: "{{ __('safety_inspection_management.reason_required') }}"
                    },
                    // 'useeafterfix[]': {
                    //     required: "{{ __('Image upload is required') }}",
                    //     extension: "Please upload a valid image (jpg, jpeg, png, gif, bmp).",
                    // },
                    insp_hsse_es_type_id: {
                        required: "{{ __('safety_inspection_management.reason_required') }}",
                        minlength: "{{ __('safety_inspection_management.reason_min_chars') }}",
                        maxlength: "{{ __('safety_inspection_management.max_255') }}"
                    },
                },
                errorElement: 'span',
                errorPlacement: function(error, element) {
                    error.addClass('invalid-feedback');
                    element.closest('.form-input').append(error);
                },
                highlight: function(element, errorClass, validClass) {
                    if (element.id !== "insp_date") {
                        $(element).addClass('is-invalid');
                    }
                },
                unhighlight: function(element, errorClass, validClass) {
                    if (element.id !== "insp_date") {
                        $(element).removeClass('is-invalid');
                    }
                },
                submitHandler: function(form) {
                    if (submitAction && !$(form).find('input[type="hidden"][name="approve"]').length) {
                        $('<input>').attr({
                            type: 'hidden',
                            name: 'approve',
                            value: submitAction
                        }).appendTo(form);
                    }
                    for (instance in CKEDITOR.instances) {
                        CKEDITOR.instances[instance].updateElement();
                    }
                    form.submit();
                },
            });
        });
    </script>
@endpush
