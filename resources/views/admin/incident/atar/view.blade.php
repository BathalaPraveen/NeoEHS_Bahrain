@extends('admin.layouts.layout')
@section('title', 'View ATAR')
@section('pageurl', admin_url('incident/atar/list'))
@push('style')
    <style>
        .table td {
            border: 1px solid #ccc;
            padding: 8px;
            text-align: center;
        }

        #atar_final_tar_date_time:disabled,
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

        .btn.btn-success.btn-add-small {
            padding: 2px 6px !important;
            font-size: 11px !important;
            line-height: 2 !important;
            height: auto !important;
            min-height: unset !important;
        }

        .btn.btn-success.btn-add-small i {
            font-size: 11px !important;
            line-height: 1 !important;
        }
    </style>
@endpush

@section('content')
    <div class="main-content app-content">
        <div class="container-fluid">
            <div class="card page-breadcrumb d-none d-sm-flex p-2 mb-3">
                <div class="">
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb mb-0 p-0">
                            <li class="breadcrumb-item">
                                <a href="{{ admin_url('home') }}"><i class="bx bx-home-alt"></i></a>
                            </li>
                            <li class="breadcrumb-item" aria-current="page">{{ __('incident.incident') }}</li>
                            <li class="breadcrumb-item active" aria-current="page"><a href="{{ admin_url('incident/atar/list') }}">{{ __('incident.atar_list') }}</a></li>
                            <li class="breadcrumb-item" aria-current="page">{{ __('incident.atar_view') }}</li>
                        </ol>
                    </nav>
                </div>
            </div>
            <!-- row -->
            <div class="row">
                <div class="col">
                    <div class="card mainCard">
                        <div class="card border-top border-0 border-4 border-primary">
                            <div class="card-body ">
                                <div class="card-header">
                                    <div class="d-lg-flex align-items-center gap-3">

                                        <div class="position-relative">
                                            <h5 class="card-title">{{ __('incident.atar_view') }}</h5>
                                        </div>
                                        <div class="ms-auto">
                                            <x-button-back
                                                href="{{ admin_url('incident/atar/list') }}"></x-button-back>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    @php
                                        $atarPermission = INCPERM;
                                        $userRoles = $userRoles ?? getUserRoleId($user_id);
                                        $isSupAdmin = !empty(array_intersect($userRoles, $atarPermission['view_supadmin'] ?? []));
                                        $canAtarReviewer = isset($AtarIncdata) && in_array((int)$AtarIncdata->atar_app_status, [5, 10], true) && ($isSupAdmin || !empty(array_intersect($userRoles, $atarPermission['reviewer'] ?? [])));
                                        $canAtarVerifier = isset($AtarIncdata) && in_array((int)$AtarIncdata->atar_app_status, [6, 12], true) && ($isSupAdmin || !empty(array_intersect($userRoles, $atarPermission['verifier'] ?? [])));
                                        $canAtarApprover = isset($AtarIncdata) && ((int)$AtarIncdata->atar_app_status === 11) && ($isSupAdmin || !empty(array_intersect($userRoles, $atarPermission['approve'] ?? [])));

                                        $url = '';
                                        if (isset($AtarIncdata)) {
                                            if (
                                                $AtarIncdata->atar_app_status == 1 ||
                                                $AtarIncdata->atar_app_status == 8
                                            ) {
                                                $url = 'incident/atar/saveStatus';
                                            } elseif (
                                                $AtarIncdata->atar_app_status == 4 ||
                                                $AtarIncdata->atar_app_status == 7
                                            ) {
                                                $url = 'incident/atar/saveCADetails';
                                            } elseif ($canAtarReviewer) {
                                                $url = 'incident/atar/reviewer_approve';
                                            } elseif ($canAtarVerifier) {
                                                $url = 'incident/atar/verifier_approve';
                                            } elseif ($canAtarApprover) {
                                                $url = 'incident/atar/approver_approve';
                                            }
                                        }
                                    @endphp
                                    <form method="POST" id="incidentAtarView" action="{{ admin_url($url) }}"
                                        enctype="multipart/form-data">
                                        @csrf
                                        <div class="col-12">
                                            <div class="card p-3">
                                                <div class="container-bg p-9">
                                                    <h5>{{ __('incident.basic_details_header') }}</h5>
                                                </div>
                                                <div class="card-body p-0">
                                                    <div class="table-responsive table-bordered">
                                                        <table class="table " style="width: 100%; margin-bottom: 0;">
                                                            <tbody>
                                                                <tr>
                                                                    <td style="width: 20%; text-align: left;"><b>{{ __('incident.atar_id') }}</b></td>
                                                                    <td style="width: 5%; text-align: center;">:</td>
                                                                    <td style="width: 25%; text-align: left;">
                                                                        {{ $AtarIncdata->atar_id }}
                                                                    </td>
                                                                    <td style="width: 20%; text-align: left;"><b>{{ __('incident.reporter_name') }}</b></td>
                                                                    <td style="width: 5%; text-align: center;">:</td>
                                                                    <td style="width: 25%; text-align: left;">
                                                                        {{ getUsername($AtarIncdata->atar_reporter_id) }}
                                                                        <input type="hidden" id="supperviser_reporter_id"
                                                                            name="supperviser_reporter_id"
                                                                            value="{{ $AtarIncdata->atar_reporter_id }}">
                                                                    </td>
                                                                </tr>
                                                                <tr>
                                                                    <td style="width: 20%; text-align: left;"><b>{{ __('incident.reporter_designation') }}</b></td>
                                                                    <td style="width: 5%; text-align: center;">:</td>
                                                                    <td style="width: 25%; text-align: left;">
                                                                        {{ getDesignationname($AtarIncdata->atar_reporter_desig_id) }}
                                                                        <input type="hidden"
                                                                            id="fk_atar_hsse_assigner_des_id"
                                                                            name="fk_atar_hsse_assigner_des_id"
                                                                            value="{{ $AtarIncdata->atar_reporter_desig_id }}">
                                                                    </td>
                                                                    <td style="width: 20%; text-align: left;"><b>{{ __('incident.reported_date_time') }}</b></td>
                                                                    <td style="width: 5%; text-align: center;">:</td>
                                                                    <td style="width: 25%; text-align: left;">
                                                                        {{ Displaydatetimeformat($AtarIncdata->atar_report_datetime) }}
                                                                    </td>
                                                                </tr>
                                                                <tr>
                                                                    <td style="width: 20%; text-align: left;">
                                                                        <b>{{ __('common.company_name') }}</b>
                                                                    </td>
                                                                    <td style="width: 5%; text-align: center;">:</td>
                                                                    <td style="width: 25%; text-align: left;">
                                                                        {{ getCompanyname(isset($AtarIncdata->atar_com_id) ? $AtarIncdata->atar_com_id : '-') }}
                                                                    </td>
                                                                    <td style="width: 20%; text-align: left;">
                                                                        <b>{{ __('common.loc_name') }}</b>
                                                                    </td>
                                                                    <td style="width: 5%; text-align: center;">:</td>
                                                                    <td style="width: 25%; text-align: left;">
                                                                        {{ getLocationname(isset($AtarIncdata->atar_spec_loc_id) ? $AtarIncdata->atar_spec_loc_id : '-') }}
                                                                    </td>
                                                                </tr>
                                                                <tr>
                                                                    <td style="width: 20%; text-align: left;">
                                                                        <b>{{ __('common.unit_name') }}</b>
                                                                    </td>
                                                                    <td style="width: 5%; text-align: center;">:</td>
                                                                    <td style="width: 25%; text-align: left;">
                                                                        {{ getUnitname(isset($AtarIncdata->atar_loc_id) ? $AtarIncdata->atar_loc_id : '-') }}
                                                                    </td>
                                                                    <td style="width: 20%; text-align: left;">
                                                                        <b>{{ __('common.dept_name') }}</b>
                                                                    </td>
                                                                    <td style="width: 5%; text-align: center;">:</td>
                                                                    <td style="width: 25%; text-align: left;">
                                                                        {{ getDepartment(isset($AtarIncdata->atar_dept_id) ? $AtarIncdata->atar_dept_id : '-') }}
                                                                    </td>
                                                                </tr>
                                                                <tr>
                                                                    <td style="width: 20%; text-align: left;"><b>{{ __('incident.event_description') }}</b></td>
                                                                    <td style="width: 5%; text-align: center;">:</td>
                                                                    <td colspan="4"
                                                                        style="width: 25%; text-align: left;">
                                                                        {{ strip_tags($AtarIncdata->atar_inc_desc_finding) }}
                                                                    </td>
                                                                </tr>
                                                                <tr>
                                                                    <td style="width: 20%; text-align: left;"><b>{{ __('incident.corrective_preventive') }}</b></td>
                                                                    <td style="width: 5%; text-align: center;">:</td>
                                                                    <td colspan="4"
                                                                        style="width: 25%; text-align: left;">
                                                                        {{ strip_tags($AtarIncdata->atar_usee_what_reccom) }}
                                                                    </td>
                                                                </tr>
                                                            </tbody>
                                                        </table>
                                                    </div>
                                                </div>
                                            </div>
                                            @if (count($details['activePlanAllDetails'] ?? []) > 0)
                                                <div class="card p-3">
                                                    <div class="container-bg p-9">
                                                        <h5>{{ __('incident.atar_details') }}</h5>
                                                    </div>
                                                    <div class="card-body p-0">
                                                        <table class="table " style="width: 100%; margin-bottom: 0;">
                                                            <thead>
                                                                <tr>
                                                                    <th class="align-middle text-center"
                                                                        style="border: solid 1px #ccc">{{ __('incident.corrective_preventive') }}</th>
                                                                    <th
                                                                        class="align-middle text-center"style="border: solid 1px #ccc">{{ __('incident.responsible_person') }}</th>
                                                                    <th
                                                                        class="align-middle text-center"style="border: solid 1px #ccc">{{ __('incident.date_by_when') }}</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody>
                                                                @php $AtarInterviewdList = $details['activePlanAllDetails'] ?? []; @endphp

                                                                @forelse ($AtarInterviewdList as $i => $atarDetail)
                                                                    <tr class="align-middle">
                                                                        <td style="text-align:left">
                                                                            {{ $atarDetail->ca_pa_desc ?? '-' }}</td>
                                                                        <td style="text-align:left">
                                                                            {{ getUserName($atarDetail->resposibility_id) ?? '-' }}
                                                                        </td>
                                                                        <td style="text-align:left">
                                                                            {{ Displaydateformat($atarDetail->date_by_when) ?? '-' }}
                                                                        </td>
                                                                    </tr>
                                                                @empty
                                                                    <tr>
                                                                        <td colspan="4" class="text-center">No
                                                                            interviewed persons available.</td>
                                                                    </tr>
                                                                @endforelse
                                                            </tbody>
                                                        </table>
                                                    </div>
                                                </div>
                                            @endif
                                            @if ($esc_log_data->count() > 0)
                                                <div class="card p-3">
                                                    <div class="container-bg p-9">
                                                        <h5>{{ __('incident.assign_log_details') }}</h5>
                                                    </div>
                                                    <div class="card-body p-0">
                                                        <div class="table-responsive table-bordered">
                                                            <table class="table " style="width: 100%; margin-bottom: 0;">
                                                                <tbody>
                                                                    @foreach ($esc_log_data as $item)
                                                                        <tr>
                                                                            <td style="width: 20%; text-align: left;">
                                                                                <b>{{ __('Assign By') }}</b>
                                                                            </td>
                                                                            <td style="width: 5%; text-align: center;">
                                                                                :</td>
                                                                            <td style="width: 25%; text-align: left;">
                                                                                {{ getUsername($item->fk_atar_hsse_assigner_login_id) }}
                                                                            </td>
                                                                            <td style="width: 20%; text-align: left;">
                                                                                <b>{{ __('common.status') }}</b>
                                                                            </td>
                                                                            <td style="width: 5%; text-align: center;">:
                                                                            </td>
                                                                            <td style="width: 25%; text-align: left;">
                                                                                @php
                                                                                    $statusLabels = [
                                                                                        3 => __('incident.accept'),
                                                                                        4 => __('incident.accept'),
                                                                                        5 => __('incident.accept'),
                                                                                        6 => __('incident.accept'),
                                                                                        7 => __('incident.accept'),
                                                                                        10 => __('incident.accept'),
                                                                                        11 => __('incident.accept'),
                                                                                        12 => __('incident.accept'),
                                                                                        9 => __('incident.close'),
                                                                                        2 => __('incident.irrelevant'),
                                                                                    ];
                                                                                @endphp
                                                                                {{ $statusLabels[$AtarIncdata->atar_app_status] ?? __('incident.na') }}
                                                                            </td>

                                                                        </tr>
                                                                        @if ($AtarIncdata->atar_app_status != 2 && $AtarIncdata->atar_app_status != 9)
                                                                            <tr>
                                                                                <td style="width: 20%; text-align: left;">
                                                                                    <b>{{ __('incident.dept_head') }}</b>
                                                                                </td>
                                                                                <td style="width: 5%; text-align: center;">
                                                                                    :</td>
                                                                                <td style="width: 25%; text-align: left;">
                                                                                    {{ getUsername($item->fk_new_assign_hod_id) }}
                                                                                </td>
                                                                                <td style="width: 20%; text-align: left;">
                                                                                    <b>{{ __('incident.targeted_date_complete_ca') }}</b>
                                                                                </td>
                                                                                <td style="width: 5%; text-align: center;">
                                                                                    :</td>
                                                                                <td style="width: 25%; text-align: left;">
                                                                                    {{ Displaydateformat($item->fk_atar_new_target_date) }}
                                                                                </td>
                                                                            </tr>
                                                                        @endif
                                                                    @endforeach


                                                                </tbody>
                                                            </table>
                                                        </div>
                                                    </div>
                                                </div>
                                            @endif
                                            @if ($actiontaken_log_data->count() > 0)
                                                <div class="card p-3">
                                                    <div class="container-bg p-9">
                                                        <h5>{{ __('incident.action_log_details') }}</h5>
                                                    </div>
                                                    <div class="card-body p-0">
                                                        <div class="table-responsive table-bordered">
                                                            <table class="table ">
                                                                <thead>
                                                                    <tr>
                                                                        <th class="align-middle text-center"
                                                                            style=" border: solid 1px #ccc; ">{{ __('common.sno') }}</th>
                                                                        <th
                                                                            class="align-middle text-center"style=" border: solid 1px #ccc; ">{{ __('incident.action_description') }}</th>
                                                                        <th
                                                                            class="align-middle text-center"style=" border: solid 1px #ccc; ">{{ __('incident.date_time_slash') }}</th>
                                                                        <th
                                                                            class="align-middle text-center"style=" border: solid 1px #ccc; ">{{ __('incident.attachments') }}</th>
                                                                    </tr>
                                                                </thead>
                                                                <tbody>
                                                                    @foreach ($actiontaken_log_data as $index => $log)
                                                                        @php
                                                                            $matchingFiles = $image->where(
                                                                                'fk_atar_main_id',
                                                                                $log->ca_log_id,
                                                                            );
                                                                            $rowSpan = max(1, $matchingFiles->count());
                                                                        @endphp
                                                                        <tr>
                                                                            <td rowspan="{{ $rowSpan }}">
                                                                                {{ $index + 1 }}
                                                                            </td>
                                                                            <td class="text-start"
                                                                                rowspan="{{ $rowSpan }}">
                                                                                {{ $log->fk_atar_ca_desc }}</td>
                                                                            <td rowspan="{{ $rowSpan }}">
                                                                                {{ Displaydateformat($log->fk_atar_ca_datetime) }}
                                                                            </td>

                                                                            @if ($matchingFiles->count() > 0)
                                                                                @php
                                                                                    $firstFile = $matchingFiles->first();
                                                                                    $ext = strtolower(
                                                                                        pathinfo(
                                                                                            $firstFile->atar_file_path,
                                                                                            PATHINFO_EXTENSION,
                                                                                        ),
                                                                                    );
                                                                                @endphp
                                                                                <td>
                                                                                    @if (in_array($ext, ['jpg', 'jpeg', 'png', 'gif', 'bmp']))
                                                                                        <img src="{{ asset($firstFile->atar_file_path) }}"
                                                                                            class="img-thumbnail"
                                                                                            style="max-width: 100px; max-height: 100px;">
                                                                                    @else
                                                                                        <a href="{{ asset('/' . $firstFile->atar_file_path) }}"
                                                                                            target="_blank">
                                                                                            📄 {{ __('incident.view_document') }}
                                                                                        </a>
                                                                                    @endif
                                                                                </td>
                                                                            @else
                                                                                <td>{{ __('incident.no_attachments') }}</td>
                                                                            @endif
                                                                        </tr>

                                                                        @foreach ($matchingFiles->slice(1) as $file)
                                                                            @php
                                                                                $ext = strtolower(
                                                                                    pathinfo(
                                                                                        $file->atar_file_path,
                                                                                        PATHINFO_EXTENSION,
                                                                                    ),
                                                                                );
                                                                            @endphp
                                                                            <tr>
                                                                                <td>
                                                                                    @if (in_array($ext, ['jpg', 'jpeg', 'png', 'gif', 'bmp']))
                                                                                        <img src="{{ asset('/' . $file->atar_file_path) }}"
                                                                                            class="img-thumbnail"
                                                                                            style="max-width: 100px; max-height: 100px;">
                                                                                    @else
                                                                                        <a href="{{ asset('/' . $file->atar_file_path) }}"
                                                                                            target="_blank">
                                                                                            📄 {{ __('incident.view_document') }}
                                                                                        </a>
                                                                                    @endif
                                                                                </td>
                                                                            </tr>
                                                                        @endforeach
                                                                    @endforeach
                                                                </tbody>
                                                            </table>
                                                        </div>
                                                    </div>
                                                </div>
                                            @endif
                                            @php
                                                $caCompletedUser = (isset($actiontaken_log_data) && $actiontaken_log_data->isNotEmpty())
                                                    ? (getUsername($actiontaken_log_data->last()->fk_emp_id ?? $actiontaken_log_data->last()->created_by ?? null) ?: '-')
                                                    : '-';
                                            @endphp

                                            @if (isset($reviewer_log_data) && $reviewer_log_data->isNotEmpty())
                                                <div class="card p-3">
                                                    <div class="container-bg p-9">
                                                        <h5>{{ __('incident.reviewer_approval') }}</h5>
                                                    </div>
                                                    <div class="card-body p-0">
                                                        @foreach ($reviewer_log_data as $revLog)
                                                            <div class="card-body p-0 {{ $loop->first ? '' : 'mt-2' }}">
                                                                <div class="table-responsive table-bordered">
                                                                    <table class="table" style="width: 100%; margin-bottom: 0;">
                                                                        <tbody>
                                                                            <tr>
                                                                                <td style="width: 20%; text-align: left;"><b>{{ __('common.status') }}</b></td>
                                                                                <td style="width: 5%; text-align: center;">:</td>
                                                                                <td style="width: 25%; text-align: left;">
                                                                                    @if ($revLog->approval_type_id == 6)
                                                                                        <span class="badge bg-success">{{ __('incident.approved') }}</span>
                                                                                    @else
                                                                                        <span class="badge bg-danger">{{ __('incident.rejected') }}</span>
                                                                                    @endif
                                                                                </td>
                                                                                <td style="width: 20%; text-align: left;"><b>{{ __('incident.approved_rejected_date_time') }}</b></td>
                                                                                <td style="width: 5%; text-align: center;">:</td>
                                                                                <td style="width: 25%; text-align: left;">{{ Displaydatetimeformat($revLog->fk_uh_datetime) }}</td>
                                                                            </tr>
                                                                            <tr>
                                                                                <td style="width: 20%; text-align: left;"><b>{{ __('incident.approved_rejected_by') }}</b></td>
                                                                                <td style="width: 5%; text-align: center;">:</td>
                                                                                <td style="width: 25%; text-align: left;">{{ getUsername($revLog->fk_uh_login_id) ?: '-' }}</td>
                                                                                <td style="width: 20%; text-align: left;"><b>{{ __('incident.ca_completed_by') }}</b></td>
                                                                                <td style="width: 5%; text-align: center;">:</td>
                                                                                <td style="width: 25%; text-align: left;">{{ $caCompletedUser }}</td>
                                                                            </tr>
                                                                            <tr>
                                                                                <td style="width: 20%; text-align: left;">
                                                                                    <b>{{ $revLog->approval_type_id == 6 ? __('incident.approved_reason') : __('incident.rejected_for_reason') }}</b>
                                                                                </td>
                                                                                <td style="width: 5%; text-align: center;">:</td>
                                                                                <td style="width: 75%; text-align: left;" colspan="4">
                                                                                    {{ $revLog->approval_type_id == 6 ? ($revLog->fk_uh_app_desc ?? '-') : ($revLog->fk_uh_rej_desc ?? $revLog->fk_uh_app_desc ?? '-') }}
                                                                                </td>
                                                                            </tr>
                                                                        </tbody>
                                                                    </table>
                                                                </div>
                                                            </div>
                                                        @endforeach
                                                    </div>
                                                </div>
                                            @endif

                                            @if (isset($verifier_log_data) && $verifier_log_data->isNotEmpty())
                                                <div class="card p-3">
                                                    <div class="container-bg p-9">
                                                        <h5>{{ __('incident.verifier_approval') }}</h5>
                                                    </div>
                                                    <div class="card-body p-0">
                                                        @foreach ($verifier_log_data as $verLog)
                                                            <div class="card-body p-0 {{ $loop->first ? '' : 'mt-2' }}">
                                                                <div class="table-responsive table-bordered">
                                                                    <table class="table" style="width: 100%; margin-bottom: 0;">
                                                                        <tbody>
                                                                            <tr>
                                                                                <td style="width: 20%; text-align: left;"><b>{{ __('common.status') }}</b></td>
                                                                                <td style="width: 5%; text-align: center;">:</td>
                                                                                <td style="width: 25%; text-align: left;">
                                                                                    @if ($verLog->approval_type_id == 11)
                                                                                        <span class="badge bg-success">{{ __('incident.approved') }}</span>
                                                                                    @else
                                                                                        <span class="badge bg-danger">{{ __('incident.rejected') }}</span>
                                                                                    @endif
                                                                                </td>
                                                                                <td style="width: 20%; text-align: left;"><b>{{ __('incident.approved_rejected_date_time') }}</b></td>
                                                                                <td style="width: 5%; text-align: center;">:</td>
                                                                                <td style="width: 25%; text-align: left;">{{ Displaydatetimeformat($verLog->fk_uh_datetime) }}</td>
                                                                            </tr>
                                                                            <tr>
                                                                                <td style="width: 20%; text-align: left;"><b>{{ __('incident.approved_rejected_by') }}</b></td>
                                                                                <td style="width: 5%; text-align: center;">:</td>
                                                                                <td style="width: 25%; text-align: left;">{{ getUsername($verLog->fk_uh_login_id) ?: '-' }}</td>
                                                                                <td style="width: 20%; text-align: left;">
                                                                                    <b>{{ $verLog->approval_type_id == 11 ? __('incident.approved_reason') : __('incident.rejected_for_reason') }}</b>
                                                                                </td>
                                                                                <td style="width: 5%; text-align: center;">:</td>
                                                                                <td style="width: 25%; text-align: left;">
                                                                                    {{ $verLog->approval_type_id == 11 ? ($verLog->fk_uh_app_desc ?? '-') : ($verLog->fk_uh_rej_desc ?? $verLog->fk_uh_app_desc ?? '-') }}
                                                                                </td>
                                                                            </tr>
                                                                        </tbody>
                                                                    </table>
                                                                </div>
                                                            </div>
                                                        @endforeach
                                                    </div>
                                                </div>
                                            @endif

                                            @if (isset($approver_log_data) && $approver_log_data->isNotEmpty())
                                                <div class="card p-3">
                                                    <div class="container-bg p-9">
                                                        <h5>{{ __('incident.approver_approval') }}</h5>
                                                    </div>
                                                    <div class="card-body p-0">
                                                        @foreach ($approver_log_data as $appLog)
                                                            <div class="card-body p-0 {{ $loop->first ? '' : 'mt-2' }}">
                                                                <div class="table-responsive table-bordered">
                                                                    <table class="table" style="width: 100%; margin-bottom: 0;">
                                                                        <tbody>
                                                                            <tr>
                                                                                <td style="width: 20%; text-align: left;"><b>{{ __('common.status') }}</b></td>
                                                                                <td style="width: 5%; text-align: center;">:</td>
                                                                                <td style="width: 25%; text-align: left;">
                                                                                    @if ($appLog->approval_type_id == 3)
                                                                                        <span class="badge bg-success">{{ __('incident.approved') }}</span>
                                                                                    @else
                                                                                        <span class="badge bg-danger">{{ __('incident.rejected') }}</span>
                                                                                    @endif
                                                                                </td>
                                                                                <td style="width: 20%; text-align: left;"><b>{{ __('incident.approved_rejected_date_time') }}</b></td>
                                                                                <td style="width: 5%; text-align: center;">:</td>
                                                                                <td style="width: 25%; text-align: left;">{{ Displaydatetimeformat($appLog->fk_uh_datetime) }}</td>
                                                                            </tr>
                                                                            <tr>
                                                                                <td style="width: 20%; text-align: left;"><b>{{ __('incident.approved_rejected_by') }}</b></td>
                                                                                <td style="width: 5%; text-align: center;">:</td>
                                                                                <td style="width: 25%; text-align: left;">{{ getUsername($appLog->fk_uh_login_id) ?: '-' }}</td>
                                                                                <td style="width: 20%; text-align: left;">
                                                                                    <b>{{ $appLog->approval_type_id == 3 ? __('incident.approved_reason') : __('incident.rejected_for_reason') }}</b>
                                                                                </td>
                                                                                <td style="width: 5%; text-align: center;">:</td>
                                                                                <td style="width: 25%; text-align: left;">
                                                                                    {{ $appLog->approval_type_id == 3 ? ($appLog->fk_uh_app_desc ?? '-') : ($appLog->fk_uh_rej_desc ?? $appLog->fk_uh_app_desc ?? '-') }}
                                                                                </td>
                                                                            </tr>
                                                                        </tbody>
                                                                    </table>
                                                                </div>
                                                            </div>
                                                        @endforeach
                                                    </div>
                                                </div>
                                            @endif

                                           @if (
                                                ($AtarIncdata->atar_app_status == 1 || $AtarIncdata->atar_app_status == 8) &&
                                                (
                                                    in_array((int) $user_type, $atarPermission['view_ad']) ||
                                                    in_array((int) $user_type, $atarPermission['view_supadmin']) ||
                                                    $user_id == $AtarIncdata->atar_reporter_id
                                                )
                                            )
                                                @php
                                                    $disabled = '';
                                                    $atar_app_status_data = $AtarIncdata->atar_app_status;

                                                    if ($AtarIncdata->atar_app_status != 1) {
                                                        if ($AtarIncdata->atar_app_status == 8) {
                                                            $atar_app_status_data = 4;
                                                        }
                                                        $disabled = $atar_app_status_data != 1 ? 'disabled' : '';
                                                    }
                                                @endphp

                                                <div class="card p-3">
                                                    <div class="container-bg p-9">
                                                        <h5>{{ __('incident.status_details') }}</h5>
                                                    </div>

                                                    <div class="card-body">
                                                        <div class="row viewpage">
                                                            <input type="hidden" id="atar_auto_id" name="atar_auto_id"
                                                                value="{{ $AtarIncdata->atar_auto_id }}">
                                                            <input type="hidden" id="atar_reporter_id"
                                                                name="atar_reporter_id"
                                                                value="{{ $AtarIncdata->atar_reporter_id }}">
                                                            <input type="hidden" id="atar_loc_id" name="atar_loc_id"
                                                                value="{{ $AtarIncdata->main_id }}">
                                                            <div class="col-md-4 mb-3">
                                                                <label class="form-label require">{{ __('common.status') }}</label>

                                                                <select id="atar_app_statusS" name="atar_app_statusS"
                                                                    class="form-control select2"
                                                                    {{ $AtarIncdata->atar_app_status == 8 ? 'disabled' : '' }}>
                                                                    <option value="">{{ __('common.select_status') }}</option>
                                                                    <option value="4"
                                                                        {{ $atar_app_status_data == 4 ? 'selected' : '' }}>{{ __('incident.accept') }}</option>
                                                                    <option value="9"
                                                                        {{ $atar_app_status_data == 9 ? 'selected' : '' }}>{{ __('incident.close') }}</option>
                                                                    <option value="2"
                                                                        {{ $atar_app_status_data == 2 ? 'selected' : '' }}>{{ __('incident.irrelevant') }}</option>
                                                                </select>
                                                                @if ($AtarIncdata->atar_app_status == 8)
                                                                    <input type="hidden" name="atar_app_statusS"
                                                                        value="{{ $atar_app_status_data }}">
                                                                @endif

                                                                <input type="hidden" id="atar_sts_id" name="atar_sts_id"
                                                                    value="{{ $AtarIncdata->atar_auto_id }}">
                                                                <input type="hidden" id="main_id" name="main_id"
                                                                    value="{{ $AtarIncdata->atar_auto_id }}">

                                                                @error('atar_app_statusS')
                                                                    <span class="text-danger">{{ $message }}</span>
                                                                @enderror
                                                            </div>
                                                            <div class="col-md-4 mb-3 status_post">
                                                                <div class="form-group form-input">
                                                                    <label class="form-label require">{{ __('incident.dept_head') }}</label>
                                                                    <select name="atar_assign_unit_id"
                                                                        id="atar_assign_unit_id"
                                                                        class="form-control select2" style="width: 100%">
                                                                        <option value="">{{ __('incident.select_dept_head') }}</option>
                                                                        @foreach ($Empdepthead as $employee)
                                                                            <option value="{{ encryptId($employee->user_id) }}"
                                                                                @if ($employee->emp_name == $employee->user_id) selected @endif>
                                                                                {{ $employee->emp_name }}
                                                                            </option>
                                                                        @endforeach
                                                                    </select>
                                                                    <span class="text-danger"></span>
                                                                </div>
                                                                <input type="hidden" id="atar_hsse_type_id"
                                                                    name="atar_hsse_type_id"
                                                                    value="{{  $user_type}}">
                                                            </div>
                                                            <div class="col-md-4 mb-3 status_post">
                                                                <label class="form-label require">{{ __('incident.target_date') }}</label>
                                                                <input type="text" name="atar_hsse_date"
                                                                    id="atar_hsse_date" class="form-control datepicker"
                                                                    autocomplete="off" value="">
                                                                @error('atar_hsse_date')
                                                                    <span class="text-danger">{{ $message }}</span>
                                                                @enderror
                                                            </div>

                                                            <div class="col-md-12 mb-3">
                                                                <label class="form-label require">{{ __('common.remarks') }}</label>
                                                                <textarea name="atar_hsse_descr" id="atar_hsse_descr" class="form-control" rows="4" cols="4"
                                                                    placeholder="Enter Remarks" autocomplete="off">{{ old('atar_hsse_descr') }}</textarea>
                                                                @error('atar_hsse_descr')
                                                                    <span class="text-danger">{{ $message }}</span>
                                                                @enderror
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="submit-button" style="text-align: right;">
                                                    <x-button-submit class="submit"></x-button-submit>
                                                </div>
                                            @endif
                                            {{-- @dd( $AtarIncdata); --}}
                                            @if (
                                                (in_array((int) $user_type, $atarPermission['view_ad']) ||
                                                    in_array((int) $user_type, $atarPermission['view_supadmin']) ||
                                                    (int) $user_id === (int) $AtarIncdata->atar_assign_hod_id) &&
                                                    in_array((int) $AtarIncdata->atar_app_status, [4, 7], true))
                                                <div class="card p-3">
                                                    <div class="container-bg p-9">
                                                        <h5>{{ __('incident.action_taken') }}</h5>
                                                    </div>
                                                    <div class="card-body">
                                                        <div class="row">
                                                            <input type="hidden" id="atar_auto_id" name="atar_auto_id"
                                                                value="{{ $AtarIncdata->atar_auto_id }}">
                                                            <input type="hidden" id="atar_reporter_id"
                                                                name="atar_reporter_id"
                                                                value="{{ $AtarIncdata->atar_reporter_id }}">
                                                            <input type="hidden" id="user_id" name="user_id"
                                                                value="{{ $user_id }}">
                                                            <input type="hidden" id="role_id" name="role_id"
                                                                value="{{ $user->role }}">
                                                            <input type="hidden" id="atar_auto_id" name="atar_auto_id"
                                                                value="{{ $AtarIncdata->atar_auto_id }}">
                                                            <input type="hidden" id="designation_id"
                                                                name="designation_id"
                                                                value="{{ $user->designation_id }}">

                                                            <input type="hidden" name="datetime"
                                                                value="{{ Displaydatetimeformat(date: now()) }}" />
                                                            <div class="col-md-12">
                                                                <div class="form-group form-input">
                                                                    <label class="form-label require">{{ __('incident.description') }}</label>
                                                                    <textarea id="assigner_desc" class="form-control" placeholder="Enter Description" name='assigner_desc'
                                                                        rows="4" cols="4"></textarea>
                                                                    <span class="text-danger assigner_desc_error"
                                                                        style="font-size: 12px;"></span>
                                                                </div>
                                                            </div>
                                                            <div class="col-md-12 mt-2 float-end">
                                                                <span
                                                                    class="btn btn-success float-end addMorcerti btn-add-small"><i
                                                                        class="fa fa-plus-square"> Add
                                                                        More</i></span>
                                                            </div>
                                                            <div class="col-md-12 competency-details">
                                                                <div class="row">
                                                                    <div class="col-md-4 mt-2">
                                                                        <label class="mb-2">{{ __('common.uploads') }}</label>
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
                                                                                            class="btn btn-sm btn-warning fileinput-exists">{{ __('common.change') }}</span>
                                                                                        <input type="file"
                                                                                            name="useeafterfix[]"
                                                                                            class="form-control other_competency_certi"
                                                                                            accept="image/*,application/pdf"><br>
                                                                                </div>
                                                                            </div>
                                                                            <span class="error fileuploaderror"></span>
                                                                        </div><br>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="submit-button" style="text-align: right;">
                                                    <x-button-submit class="submit"></x-button-submit>
                                                </div>
                                            @endif

                                            @if ($canAtarReviewer || $canAtarVerifier || $canAtarApprover)
                                                <div class="card p-3">
                                                    <div class="container-bg p-9">
                                                        <h5>
                                                            @if ($canAtarReviewer)
                                                                {{ __('incident.reviewer_details') }}
                                                            @elseif ($canAtarVerifier)
                                                                {{ __('incident.verifier_details') }}
                                                            @else
                                                                {{ __('incident.approver_details') }}
                                                            @endif
                                                        </h5>
                                                    </div>
                                                    <div class="card-body">
                                                        <input type="hidden" id="user_id" name="user_id" value="{{ $user_id }}">
                                                        <input type="hidden" id="role_id" name="role_id" value="{{ $user->role }}">
                                                        <input type="hidden" id="atar_auto_id" name="atar_auto_id" value="{{ $AtarIncdata->atar_auto_id }}">
                                                        <input type="hidden" id="designation_id" name="designation_id" value="{{ $user->designation_id }}">
                                                        <input type="hidden" name="datetime" value="{{ Displaydatetimeformat(now()) }}" />
                                                        <input type="hidden" id="fk_assigner_login_id" name="fk_assigner_login_id" value="{{ $AtarIncdata->atar_assign_hod_id }}">
                                                        <input type="hidden" id="atar_assign_hod_id" name="atar_assign_hod_id" value="{{ $AtarIncdata->atar_assign_hod_id }}">
                                                        <div class="row">
                                                            <div class="col-md-4">
                                                                <div class="form-group form-input">
                                                                    <label class="form-label">{{ __('incident.name') }}</label>
                                                                    <input type="text" readonly name="so_name" id="so_name" class="form-control" value="{{ getUsername($user_id) }}">
                                                                </div>
                                                            </div>
                                                            <div class="col-md-4">
                                                                <div class="form-group form-input">
                                                                    <label class="form-label">{{ __('common.des') }}</label>
                                                                    <input type="text" readonly name="desg_name" id="desg_name" class="form-control" value="{{ getDesignationname($user->designation_id) }}">
                                                                </div>
                                                            </div>
                                                            <div class="col-md-4">
                                                                <div class="form-group form-input">
                                                                    <label class="form-label">{{ __('incident.date_and_time') }}</label>
                                                                    <input type="text" id="planthd_so_datetime" name="planthd_so_datetime" value="{{ Displaydatetimeformat(now()) }}" disabled class="form-control">
                                                                </div>
                                                            </div>
                                                            @php
                                                                $reasonField = $canAtarReviewer ? 'atar_reviewer_res' : ($canAtarVerifier ? 'atar_verifier_res' : 'atar_approver_res');
                                                            @endphp
                                                            <div class="col-md-12 mt-2">
                                                                <div class="form-group form-input">
                                                                    <label class="form-label require">{{ __('incident.reason') }}</label>
                                                                    <textarea id="{{ $reasonField }}" class="form-control" name="{{ $reasonField }}" rows="4" cols="4"></textarea>
                                                                    <span class="text-danger {{ $reasonField }}" style="font-size: 12px;"></span>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="form-group m-t-10" style="text-align: center;">
                                                        <div class="col-sm-offset-2 col-sm-12 submit-button">
                                                            <button type="submit" class="btn btn-success submit-buttons" name="approve" value="Approve">{{ __('incident.approve') }}</button>
                                                            <button type="submit" class="btn btn-danger submit-buttons" name="approve" value="Reject">{{ __('incident.reject') }}</button>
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
        $(".select2").select2();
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
                                <span class="btn btn-sm btn-primary fileinput-new">{{ __('common.upload_attach') }}</span>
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
       $(function() {
    $('#incidentAtarView').validate({
        ignore: ':hidden:not(.select2-hidden-accessible), [disabled]',
        rules: {
            atar_app_statusS: {
                required: true,
                normalizer: function(value) { return $.trim(value); }
            },
            atar_hsse_descr: {
                required: true,
                normalizer: function(value) { return $.trim(value); },
                minlength: 3,
                maxlength: 255
            },
            assigner_desc: {
                required: true,
                normalizer: function(value) { return $.trim(value); },
                minlength: 3,
                maxlength: 255
            },
            atar_reviewer_res: {
                required: function() { return $('#atar_reviewer_res').length > 0; },
                normalizer: function(value) { return $.trim(value); },
                minlength: 3,
                maxlength: 255
            },
            atar_verifier_res: {
                required: function() { return $('#atar_verifier_res').length > 0; },
                normalizer: function(value) { return $.trim(value); },
                minlength: 3,
                maxlength: 255
            },
            atar_approver_res: {
                required: function() { return $('#atar_approver_res').length > 0; },
                normalizer: function(value) { return $.trim(value); },
                minlength: 3,
                maxlength: 255
            },
        },
        messages: {
            atar_app_statusS: {
                required: "{{ __('Status is required') }}"
            },
            atar_hsse_descr: {
                required: "{{ __('Remarks is required') }}",
                minlength: "{{ __('Remarks must be at least 3 characters') }}",
                maxlength: "{{ __('Remarks cannot exceed 255 characters') }}"
            },
            assigner_desc: {
                required: "{{ __('Description is required') }}",
                minlength: "{{ __('Description must be at least 3 characters') }}",
                maxlength: "{{ __('Description cannot exceed 255 characters') }}"
            },
            atar_reviewer_res: {
                required: "{{ __('common.reason_req') }}",
                minlength: "{{ __('incident.reason_minlength') }}",
                maxlength: "{{ __('incident.reason_maxlength') }}"
            },
            atar_verifier_res: {
                required: "{{ __('common.reason_req') }}",
                minlength: "{{ __('incident.reason_minlength') }}",
                maxlength: "{{ __('incident.reason_maxlength') }}"
            },
            atar_approver_res: {
                required: "{{ __('common.reason_req') }}",
                minlength: "{{ __('incident.reason_minlength') }}",
                maxlength: "{{ __('incident.reason_maxlength') }}"
            },
        },
        errorElement: 'span',
        errorPlacement: function(error, element) {
            error.addClass('invalid-feedback');
            element.closest('.form-input, .mb-3').append(error);
        },
        highlight: function(element, errorClass, validClass) {
            $(element).addClass('is-invalid');
        },
        unhighlight: function(element, errorClass, validClass) {
            $(element).removeClass('is-invalid');
        },
        submitHandler: function(form) {
            for (instance in CKEDITOR.instances) {
                CKEDITOR.instances[instance].updateElement();
            }
            form.submit();
        }
        });
    });
    </script>
    <script type="text/javascript">
        $(document).ready(function() {
            $('#atar_hsse_date').datepicker({
                autoclose: true,
                startDate: new Date(),
                format: 'dd-mm-yyyy'
            });

            $('.status_post').hide();

            function toggleStatusFields(statusVal) {
                if (statusVal === '4') {
                    $('.status_post').slideDown();

                    if ($.validator && $('#atar_assign_unit_id').length) {
                        $('#atar_assign_unit_id').rules('add', {
                            required: true,
                            messages: {
                                required: "Department Head is required"
                            }
                        });
                        $('#atar_hsse_date').rules('add', {
                            required: true,
                            messages: {
                                required: "Target Date is required"
                            }
                        });
                    }

                } else {
                    $('.status_post').slideUp();
                    if ($.validator && $('#atar_assign_unit_id').length) {
                        $('#atar_assign_unit_id').rules('remove');
                        $('#atar_hsse_date').rules('remove');
                    }
                }
            }
            toggleStatusFields($('#atar_app_statusS').val());
            $('#atar_app_statusS').on('change', function() {
                toggleStatusFields($(this).val());
            });
        });
    </script>
@endpush
