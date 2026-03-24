@extends('admin.layouts.layout')
@section('title', 'View Night Permit')
@section('pageurl', admin_url('ptw/night_work_permit_list'))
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
                            <li class="breadcrumb-item">PTW</li>
                            <li class="breadcrumb-item active"><a href="{{ admin_url('ptw/night_work_permit_list') }}">Night Permit List</a></li>
                            <li class="breadcrumb-item" aria-current="page">View Night Permit</li>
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
                                            <h5 class="card-title">View Night Permit</h5>
                                        </div>
                                        <div class="ms-auto">
                                            <x-button-back
                                                href="{{ admin_url('ptw/night_work_permit_list') }}"></x-button-back>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-12">
                                        <div class="card p-3">
                                            <div class="container-bg p-9">
                                                <h5>Basic Details</h5>
                                            </div>
                                            <div class="card-body p-0">
                                                <div class="table-responsive table-bordered">
                                                    <table class="table " style="width: 100%; margin-bottom: 0;">
                                                        <tbody>
                                                            <tr>
                                                                <td style="width: 20%; text-align: left;"><b>PTW ID</b>
                                                                </td>
                                                                <td style="width: 5%; text-align: center;">:</td>
                                                                <td style="width: 25%; text-align: left;">
                                                                    {{ $ptw_night_main->ptw_unique_id }}
                                                                </td>
                                                                <td style="width: 20%; text-align: left;"><b>Reporter
                                                                        Name</b>
                                                                </td>
                                                                <td style="width: 5%; text-align: center;">:</td>
                                                                <td style="width: 25%; text-align: left;">
                                                                    {{ getUsername($ptw_night_main->ptw_reporter_id) }}
                                                                </td>
                                                            </tr>
                                                            <tr>
                                                                <td style="width: 20%; text-align: left;"><b>Reporter's
                                                                        Designation</b>
                                                                </td>
                                                                <td style="width: 5%; text-align: center;">:</td>
                                                                <td style="width: 25%; text-align: left;">
                                                                    {{ getDesignationname($ptw_night_main->ptw_reporter_id) }}
                                                                </td>
                                                                <td style="width: 20%; text-align: left;"><b>Reported Date
                                                                        and Time</b></td>
                                                                <td style="width: 5%; text-align: center;">:</td>
                                                                <td style="width: 25%; text-align: left;">
                                                                    {{ Displaydatetimeformat($ptw_night_main->ptw_report_datetime) }}
                                                                </td>
                                                            </tr>
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="card p-3">
                                            <div class="container-bg p-9">
                                                <h5>Operating Management Details</h5>
                                            </div>
                                            <div class="card-body p-0">
                                                <div class="table-responsive table-bordered">
                                                    <table class="table " style="width: 100%; margin-bottom: 0;">
                                                        <tbody>
                                                            <tr>
                                                                <td style="width: 20%; text-align: left;">
                                                                    <b>{{ __('common.company_name') }}</b>
                                                                </td>
                                                                <td style="width: 5%; text-align: center;">:</td>
                                                                <td style="width: 25%; text-align: left;">
                                                                    {{ getCompanyname($ptw_night_main->ptw_comp_id) }}
                                                                </td>
                                                                <td style="width: 20%; text-align: left;">
                                                                    <b>{{ __('common.loc_name') }}</b>
                                                                </td>
                                                                <td style="width: 5%; text-align: center;">:</td>
                                                                <td style="width: 25%; text-align: left;">
                                                                    {{ getLocationname($ptw_night_main->ptw_loc_id) }}
                                                                </td>
                                                            </tr>
                                                            <tr>
                                                                <td style="width: 20%; text-align: left;">
                                                                    <b>{{ __('common.unit_name') }}
                                                                    </b>
                                                                </td>
                                                                <td style="width: 5%; text-align: center;">:</td>
                                                                <td style="width: 25%; text-align: left;">
                                                                    {{ getUnitname($ptw_night_main->ptw_unit_id) }}
                                                                </td>
                                                                <td style="width: 20%; text-align: left;">
                                                                    <b>{{ __('common.dept_name') }}</b>
                                                                </td>
                                                                <td style="width: 5%; text-align: center;">:</td>
                                                                <td style="width: 25%; text-align: left;">
                                                                    {{ getDepartment($ptw_night_main->ptw_dept_id) }}
                                                                </td>
                                                            </tr>
                                                            <tr>
                                                                <td style="width: 20%; text-align: left;">
                                                                    <b>Project
                                                                    </b>
                                                                </td>
                                                                <td style="width: 5%; text-align: center;">:</td>
                                                                <td style="width: 25%; text-align: left;">
                                                                    {{ getProjectname($ptw_night_main->ptw_project_id) }}
                                                                </td>
                                                                <td style="width: 20%; text-align: left;">
                                                                    <b>Specific Area</b>
                                                                </td>
                                                                <td style="width: 5%; text-align: center;">:</td>
                                                                <td style="width: 25%; text-align: left;">
                                                                    {{ $ptw_night_main->ptw_exact_location }}
                                                                </td>
                                                            </tr>
                                                            <tr>
                                                                <td style="width: 20%; text-align: left;">
                                                                    <b>Approver
                                                                    </b>
                                                                </td>
                                                                <td style="width: 5%; text-align: center;">:</td>
                                                                <td style="width: 25%; text-align: left;">
                                                                    {{ implode(', ', array_map(fn($id) => getUsername($id), explode(',', $ptw_night_main->ptw_approved_by))) }}
                                                                </td>
                                                                <td style="width: 20%; text-align: left;">
                                                                    <b>Date of Permit</b>
                                                                </td>
                                                                <td style="width: 5%; text-align: center;">:</td>
                                                                <td style="width: 25%; text-align: left;">
                                                                    {{ Displaydateformat($ptw_night_main->ptw_date) }}
                                                                </td>
                                                            </tr>
                                                            <tr>
                                                                <td style="width: 20%; text-align: left;">
                                                                    <b>Valid From
                                                                    </b>
                                                                </td>
                                                                <td style="width: 5%; text-align: center;">:</td>
                                                                <td style="width: 25%; text-align: left;">
                                                                    {{ Displaytimeformat($ptw_night_main->ptw_valid_from) }}
                                                                </td>
                                                                <td style="width: 20%; text-align: left;">
                                                                    <b>Valid To</b>
                                                                </td>
                                                                <td style="width: 5%; text-align: center;">:</td>
                                                                <td style="width: 25%; text-align: left;">
                                                                    {{ Displaytimeformat($ptw_night_main->ptw_valid_to) }}
                                                                </td>
                                                            </tr>
                                                            <tr>
                                                                <td style="width: 20%; text-align: left;"><b>Reason for conducting these activities at night</b>
                                                                </td>
                                                                <td style="width: 5%; text-align: center;">:</td>
                                                                <td colspan="4" style="width: 25%; text-align: left;">
                                                                    {!! $ptw_night_main->ptw_desc !!}
                                                                </td>
                                                            </tr>
                                                            <tr>
                                                                <td style="width: 20%; text-align: left;">
                                                                    <b>Name of Safety Supervisor
                                                                    </b>
                                                                </td>
                                                                <td style="width: 5%; text-align: center;">:</td>
                                                                <td style="width: 25%; text-align: left;">
                                                                    {{ getUsername( $ptw_night_main->ptw_safety_sup_id) }}
                                                                </td>
                                                                <td style="width: 20%; text-align: left;">
                                                                    <b>Name of Electrician</b>
                                                                </td>
                                                                <td style="width: 5%; text-align: center;">:</td>
                                                                <td style="width: 25%; text-align: left;">
                                                                    {{ getUsername( $ptw_night_main->ptw_electrician_id) }}
                                                                </td>
                                                            </tr>
                                                            <tr>
                                                                <td style="width: 20%; text-align: left;">
                                                                    <b>Name of Project Engineer
                                                                    </b>
                                                                </td>
                                                                <td style="width: 5%; text-align: center;">:</td>
                                                                <td style="width: 25%; text-align: left;">
                                                                    {{ getUsername( $ptw_night_main->project_eng_id) }}
                                                                </td>
                                                                <td style="width: 20%; text-align: left;">
                                                                    <b>Sufficient lighting provided</b>
                                                                </td>
                                                                <td style="width: 5%; text-align: center;">:</td>
                                                                <td style="width: 25%; text-align: left;">
                                                                    {{ $ptw_night_main->ptw_sufficient_lighting ? 'YES' : 'NO' }}
                                                                </td>

                                                            </tr>
                                                            <tr>
                                                                <td style="width: 20%; text-align: left;">
                                                                    <b>Area to be cleaned after work</b>
                                                                </td>
                                                                <td style="width: 5%; text-align: center;">:</td>
                                                                <td style="width: 25%; text-align: left;">
                                                                    {{ $ptw_night_main->ptw_area_cleaned ? 'YES' : 'NO' }}
                                                                </td>
                                                                <td style="width: 20%; text-align: left;">
                                                                    <b>Emergency vehicle available</b>
                                                                </td>
                                                                <td style="width: 5%; text-align: center;">:</td>
                                                                <td style="width: 25%; text-align: left;">
                                                                    {{ $ptw_night_main->ptw_emergency_vehicle ? 'YES' : 'NO' }}
                                                                </td>
                                                            </tr>
                                                            <tr>
                                                                <td style="width: 20%; text-align: left;">
                                                                    <b>Vehicle No</b>
                                                                </td>
                                                                <td style="width: 5%; text-align: center;">:</td>
                                                                <td style="width: 25%; text-align: left;">
                                                                    {{ $ptw_night_main->ptw_vehicle_number }}
                                                                </td>
                                                                <td style="width: 20%; text-align: left;">
                                                                    <b>Emergency vehicle driver Contact number</b>
                                                                </td>
                                                                <td style="width: 5%; text-align: center;">:</td>
                                                                <td style="width: 25%; text-align: left;">
                                                                    {{ $ptw_night_main->ptw_driver_contact }}
                                                                </td>
                                                            </tr>
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="card p-3">
                                            <table class="table table-striped table-bordered">
                                                <thead class="container-bg"
                                                    style="font-weight:bold;color:#fff;text-align:center;">
                                                    <tr>
                                                        <th style="width:5%">S.NO.</th>
                                                        <th style="width:35%">Work / Activity</th>
                                                        <th style="width:15%">Skilled Workers</th>
                                                        <th style="width:15%">Unskilled Workers</th>
                                                        <th style="width:30%">Foreman / Contractor Name</th>
                                                    </tr>
                                                </thead>

                                                <tbody style="border:1px solid lightgray;">

                                                    @if($items->count())
                                                        @php $slno = 1; @endphp

                                                        @foreach($items as $item)
                                                            <tr style="border:1px solid lightgray;">

                                                                {{-- S.NO --}}
                                                                <td class="text-center align-middle">
                                                                    {{ $slno++ }}
                                                                </td>

                                                                {{-- WORK ACTIVITY --}}
                                                                <td class="align-middle">
                                                                    {{ $item->ptw_work_activity ?? '-' }}
                                                                </td>

                                                                {{-- SKILLED --}}
                                                                <td class="text-center align-middle">
                                                                    {{ $item->ptw_skilled_workers ?? 0 }}
                                                                </td>

                                                                {{-- UNSKILLED --}}
                                                                <td class="text-center align-middle">
                                                                    {{ $item->ptw_unskilled_workers ?? 0 }}
                                                                </td>

                                                                {{-- FOREMAN --}}
                                                                <td class="align-middle">
                                                                    {{ $item->ptw_foreman_name ?? '-' }}
                                                                </td>

                                                            </tr>
                                                        @endforeach

                                                    @else
                                                        <tr>
                                                            <td colspan="5" class="text-center">
                                                                No data available
                                                            </td>
                                                        </tr>
                                                    @endif

                                                </tbody>
                                            </table>
                                        </div>

                                        <div class="card p-3">
                                            <div class="container-bg p-9">
                                                <h5>HIRA</h5>
                                            </div>
                                            <table class="table table-striped table-bordered">
                                                <thead>
                                                    <tr>
                                                        <th style="width:20%">HIRA Number</th>
                                                        <th style="width:50%">Description</th>
                                                        <th style="width:30%">Image / Document</th>
                                                    </tr>
                                                </thead>

                                                <tbody>

                                                    @php
                                                        $hasData = false;
                                                    @endphp

                                                    @foreach ($ptw_hira as $hira)

                                                        @if ($selectedHiraIds->contains($hira->id))
                                                            @php
                                                                $hasData = true;
                                                                $filePath = $hira->hira_image ?? null; // adjust column name
                                                                $ext = $filePath
                                                                    ? strtolower(
                                                                        pathinfo($filePath, PATHINFO_EXTENSION),
                                                                    )
                                                                    : null;
                                                            @endphp

                                                            <tr>
                                                                {{-- HIRA NUMBER --}}
                                                                <td>
                                                                    {{ $hira->hira }}
                                                                </td>

                                                                {{-- DESCRIPTION --}}
                                                                <td>
                                                                    {{ strip_tags($hira->desc) ?? '-' }}
                                                                </td>

                                                                {{-- IMAGE / DOCUMENT --}}
                                                                <td>
                                                                    @if ($filePath)
                                                                        @if (in_array($ext, ['jpg', 'jpeg', 'png', 'gif']))
                                                                            <img src="{{ asset($filePath) }}"
                                                                                style="max-width:100px;max-height:100px;border:1px solid #ccc;">
                                                                        @else
                                                                            <a href="{{ asset($filePath) }}"
                                                                                target="_blank">
                                                                                {{ basename($filePath) }}
                                                                            </a>
                                                                        @endif
                                                                    @else
                                                                        <span>-</span>
                                                                    @endif
                                                                </td>
                                                            </tr>
                                                        @endif
                                                    @endforeach

                                                    @if (!$hasData)
                                                        <tr>
                                                            <td colspan="3" class="text-center">
                                                                No HIRA data available
                                                            </td>
                                                        </tr>
                                                    @endif

                                                </tbody>
                                            </table>

                                        </div>
                                        <div class="card p-3">
                                            <div class="container-bg p-9">
                                                <h5>Work Location Document</h5>
                                            </div>
                                            <table class="table table-striped table-bordered">

                                                <tbody>
                                                    <tr>
                                                        <td colspan="6">

                                                            @if (!empty($ptw_night_img_work))

                                                                @php
                                                                    $docPath =
                                                                        $ptw_night_img_work->ptw_pre_file_path ?? '';
                                                                    $docName =
                                                                        $ptw_night_img_work->ptw_pre_filename ??
                                                                        ($ptw_night_img_work->ptw_pre_file_name ?? '');
                                                                    $docExt = strtolower(
                                                                        pathinfo($docName, PATHINFO_EXTENSION),
                                                                    );
                                                                    $fullPath = $docPath ? asset($docPath) : '';
                                                                @endphp

                                                                <div class="row">

                                                                    <div class="col-md-3">
                                                                        <div class="fileinput fileinput-new">
                                                                            <div class="fileinput-preview img-thumbnail"
                                                                                style="width:200px;height:150px;display:flex;align-items:center;justify-content:center;">

                                                                                @if ($fullPath)

                                                                                    {{-- IMAGE --}}
                                                                                    @if (in_array($docExt, ['jpg', 'jpeg', 'png', 'gif']))
                                                                                        <img src="{{ $fullPath }}"
                                                                                            alt="{{ $docName }}"
                                                                                            style="width:200px;height:150px;object-fit:contain;">

                                                                                        {{-- PDF --}}
                                                                                    @elseif($docExt === 'pdf')
                                                                                        <a href="{{ $fullPath }}"
                                                                                            target="_blank">
                                                                                            {{ $docName }}
                                                                                        </a>

                                                                                        {{-- OTHER FILES --}}
                                                                                    @else
                                                                                        <a href="{{ $fullPath }}"
                                                                                            target="_blank">
                                                                                            {{ $docName }}
                                                                                        </a>
                                                                                    @endif
                                                                                @else
                                                                                    <span>N/A</span>
                                                                                @endif

                                                                            </div>
                                                                        </div>
                                                                    </div>

                                                                </div>
                                                            @else
                                                                <div class="text-center">N/A</div>
                                                            @endif

                                                        </td>
                                                    </tr>
                                                </tbody>

                                            </table>

                                        </div>
                                        @if ($ptw_night_img_oth && $ptw_night_img_oth->count())
                                            <div class="card p-3">
                                                <div class="container-bg p-9">
                                                    <h5>Other Document Upload</h5>
                                                </div>
                                                <table class="table table-striped table-bordered">
                                                    <tbody>
                                                        <tr>
                                                            <td colspan="6">

                                                                <div class="row mt-1">

                                                                    @foreach ($ptw_night_img_oth as $key => $doc)
                                                                        @php
                                                                            $filePath = $doc->ptw_pre_file_path ?? '';
                                                                            $fileName = $doc->ptw_pre_filename ?? '';
                                                                            $ext = strtolower(
                                                                                pathinfo($fileName, PATHINFO_EXTENSION),
                                                                            );
                                                                            $fullPath = $filePath
                                                                                ? asset($filePath)
                                                                                : '';
                                                                        @endphp

                                                                        <div class="col-md-3 imagepopcombine"
                                                                            id="imagepopcombine_{{ $key }}">
                                                                            <div class="fileinput fileinput-new">
                                                                                <div class="fileinput-preview img-thumbnail"
                                                                                    style="width:200px;height:150px;display:flex;align-items:center;justify-content:center;">

                                                                                    {{-- IMAGE --}}
                                                                                    @if (in_array($ext, ['jpg', 'jpeg', 'png', 'gif']))
                                                                                        <img src="{{ $fullPath }}"
                                                                                            alt="{{ $fileName }}"
                                                                                            class="img-thumbnail"
                                                                                            style="width:200px;height:150px;object-fit:contain;">

                                                                                        {{-- PDF --}}
                                                                                    @elseif($ext === 'pdf')
                                                                                        <a href="{{ $fullPath }}"
                                                                                            target="_blank">
                                                                                            {{ $fileName }}
                                                                                        </a>

                                                                                        {{-- OTHER FILE --}}
                                                                                    @else
                                                                                        <a href="{{ $fullPath }}"
                                                                                            target="_blank">
                                                                                            {{ $fileName }}
                                                                                        </a>
                                                                                    @endif

                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    @endforeach

                                                                </div>

                                                            </td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                            </div>
                                        @else
                                            <div class="card p-3">
                                                <div class="container-bg p-9">
                                                    <h5>Other Document Upload</h5>
                                                </div>
                                                <div class="text-center mt-2">No documents available</div>
                                            </div>
                                        @endif
                                        @if (isset($reviewer_log) && $reviewer_log->count())


                                            <div class="card p-3">
                                                <div class="container-bg p-9">
                                                    <h5>Permit Reviewer Approval Log Details</h5>
                                                </div>
                                                <div class="card-body p-0">

                                                    @foreach ($reviewer_log as $approval)
                                                        <div class="table-responsive mb-3">
                                                            <table class="table table-bordered approval-log-table">

                                                                <tbody>
                                                                    {{-- STATUS + DATE --}}
                                                                    <tr>
                                                                        <td style="width:20%; text-align: left;">
                                                                            <b>Status</b></td>
                                                                        <td style="width:5%" class="text-center">:</td>
                                                                        <td style="width:25%; text-align: left;">
                                                                            @if ($approval->approval_type_id == 1)
                                                                                <span
                                                                                    class="badge bg-success">Approved</span>
                                                                            @elseif ($approval->approval_type_id == 2)
                                                                                <span
                                                                                    class="badge bg-danger">Rejected</span>
                                                                            @elseif ($approval->approval_type_id == 7)
                                                                                <span
                                                                                    class="badge bg-warning">Reopened</span>
                                                                            @endif
                                                                        </td>

                                                                        <td style="width:20%; text-align: left;"><b>Date &
                                                                                Time</b></td>
                                                                        <td style="width:5%" class="text-center">:</td>
                                                                        <td style="width:25%; text-align: left;">
                                                                            {{ $approval->approver_report_dt ? Displaydatetimeformat($approval->approver_report_dt) : '-' }}
                                                                        </td>
                                                                    </tr>

                                                                    {{-- ACTION BY --}}
                                                                    <tr>
                                                                        <td style="width:20%; text-align: left;"><b>Action
                                                                                By</b></td>
                                                                        <td class="text-center">:</td>
                                                                        <td style="width:5%; text-align: left;">
                                                                            {{ getUsername($approval->approver_login_id) ?? '-' }}
                                                                        </td>
                                                                        <td style="width:20%; text-align: left;">
                                                                            <b>
                                                                                @if ($approval->approval_type_id == 2)
                                                                                    Rejected Reason
                                                                                @elseif ($approval->approval_type_id == 1)
                                                                                    Approved Reason
                                                                                @elseif ($approval->approval_type_id == 7)
                                                                                    Reopen Reason
                                                                                @endif
                                                                            </b>
                                                                        </td>
                                                                        <td class="text-center">:</td>
                                                                        <td style="width:5%; text-align: left;">
                                                                            {{ $approval->fk_approver_app_desc }}
                                                                        </td>
                                                                    </tr>

                                                                    {{-- UPLOADED IMAGES --}}
                                                                    @php
                                                                        $images = $getreviewImage->where(
                                                                            'fk_ca_log_id',
                                                                            $approval->ptw_app_auto_id,
                                                                        );
                                                                    @endphp

                                                                    @if ($images->count())
                                                                        <tr>
                                                                            <td style="width:5%; text-align: left;">
                                                                                <b>Uploaded Images</b></td>
                                                                            <td class="text-center">:</td>
                                                                            <td colspan="4">
                                                                                <div class="row">
                                                                                    @foreach ($images as $img)
                                                                                        @php
                                                                                            $filePath = asset(
                                                                                                $img->ptw_pre_file_path,
                                                                                            );
                                                                                            $ext = strtolower(
                                                                                                pathinfo(
                                                                                                    $img->ptw_pre_filename,
                                                                                                    PATHINFO_EXTENSION,
                                                                                                ),
                                                                                            );
                                                                                        @endphp

                                                                                        <div class="col-md-3 mb-2">
                                                                                            @if (in_array($ext, ['jpg', 'jpeg', 'png', 'gif', 'bmp', 'webp']))
                                                                                                <img src="{{ $filePath }}"
                                                                                                    class="img-thumbnail"
                                                                                                    style="width:100%;max-width:200px;">
                                                                                            @else
                                                                                                <a href="{{ $filePath }}"
                                                                                                    target="_blank">
                                                                                                    {{ $img->ptw_pre_filename }}
                                                                                                </a>
                                                                                            @endif
                                                                                        </div>
                                                                                    @endforeach
                                                                                </div>
                                                                            </td>
                                                                        </tr>
                                                                    @endif

                                                                </tbody>
                                                            </table>
                                                        </div>
                                                    @endforeach

                                                </div>


                                            </div>
                                        @endif
                                        @if (isset($approver_log) && $approver_log->count())
                                            <div class="card p-3">
                                                <div class="container-bg p-9">
                                                    <h5>Permit Approver Approval Log Details</h5>
                                                </div>
                                                <div class="card-body p-0">
                                                    @foreach ($approver_log as $approval)
                                                        <div class="table-responsive mb-3">
                                                            <table class="table table-bordered approval-log-table">
                                                                <tbody>
                                                                    {{-- STATUS + DATE --}}
                                                                    <tr>
                                                                        <td style="width:20%; text-align: left;">
                                                                            <b>Status</b></td>
                                                                        <td style="width:5%" class="text-center">:</td>
                                                                        <td style="width:25%; text-align: left;">
                                                                            @if ($approval->approval_type_id == 3)
                                                                                <span
                                                                                    class="badge bg-success">Approved</span>
                                                                            @elseif ($approval->approval_type_id == 4)
                                                                                <span
                                                                                    class="badge bg-danger">Rejected</span>
                                                                            @elseif ($approval->approval_type_id == 7)
                                                                                <span
                                                                                    class="badge bg-warning">Reopened</span>
                                                                            @endif
                                                                        </td>

                                                                        <td style="width:20%; text-align: left;"><b>Date &
                                                                                Time</b></td>
                                                                        <td style="width:5%" class="text-center">:</td>
                                                                        <td style="width:25%; text-align: left;">
                                                                            {{ $approval->approver_report_dt ? Displaydatetimeformat($approval->approver_report_dt) : '-' }}
                                                                        </td>
                                                                    </tr>

                                                                    {{-- ACTION BY --}}
                                                                    <tr>
                                                                        <td style="width:20%; text-align: left;"><b>Action
                                                                                By</b></td>
                                                                        <td class="text-center">:</td>
                                                                        <td style="width:5%; text-align: left;">
                                                                            {{ getUsername($approval->approver_login_id) ?? '-' }}
                                                                        </td>
                                                                        <td style="width:20%; text-align: left;">
                                                                            <b>
                                                                                @if ($approval->approval_type_id == 3)
                                                                                    Approved Reason
                                                                                @elseif ($approval->approval_type_id == 4)
                                                                                    Rejected Reason
                                                                                @elseif ($approval->approval_type_id == 7)
                                                                                    Reopen Reason
                                                                                @endif
                                                                            </b>
                                                                        </td>
                                                                        <td class="text-center">:</td>
                                                                        <td style="width:5%; text-align: left;">
                                                                            {{ $approval->fk_approver_app_desc }}
                                                                        </td>
                                                                    </tr>

                                                                    {{-- UPLOADED IMAGES --}}
                                                                    @php
                                                                        $images = $getapproverImage->where(
                                                                            'fk_ca_log_id',
                                                                            $approval->ptw_app_auto_id,
                                                                        );
                                                                    @endphp

                                                                    @if ($images->count())
                                                                        <tr>
                                                                            <td style="width:5%; text-align: left;">
                                                                                <b>Uploaded Images</b></td>
                                                                            <td class="text-center">:</td>
                                                                            <td colspan="4">
                                                                                <div class="row">
                                                                                    @foreach ($images as $img)
                                                                                        @php
                                                                                            $filePath = asset(
                                                                                                $img->ptw_pre_file_path,
                                                                                            );
                                                                                            $ext = strtolower(
                                                                                                pathinfo(
                                                                                                    $img->ptw_pre_filename,
                                                                                                    PATHINFO_EXTENSION,
                                                                                                ),
                                                                                            );
                                                                                        @endphp

                                                                                        <div class="col-md-3 mb-2">
                                                                                            @if (in_array($ext, ['jpg', 'jpeg', 'png', 'gif', 'bmp', 'webp']))
                                                                                                <img src="{{ $filePath }}"
                                                                                                    class="img-thumbnail"
                                                                                                    style="width:100%;max-width:200px;">
                                                                                            @else
                                                                                                <a href="{{ $filePath }}"
                                                                                                    target="_blank">
                                                                                                    {{ $img->ptw_pre_filename }}
                                                                                                </a>
                                                                                            @endif
                                                                                        </div>
                                                                                    @endforeach
                                                                                </div>
                                                                            </td>
                                                                        </tr>
                                                                    @endif

                                                                </tbody>
                                                            </table>
                                                        </div>
                                                    @endforeach

                                                </div>


                                            </div>
                                        @endif
                                        @if (isset($final_log) && $final_log->count())
                                            <div class="card p-3">
                                                <div class="container-bg p-9">
                                                    <h5>Permit Closure Log Details</h5>
                                                </div>
                                                <div class="card-body p-0">
                                                    @foreach ($final_log as $approval)
                                                        <div class="table-responsive mb-3">
                                                            <table class="table table-bordered approval-log-table">
                                                                <tbody>
                                                                    {{-- STATUS + DATE --}}
                                                                    <tr>
                                                                        <td style="width:20%; text-align: left;">
                                                                            <b>Status</b></td>
                                                                        <td style="width:5%" class="text-center">:</td>
                                                                        <td style="width:25%; text-align: left;">
                                                                            @if ($approval->approval_type_id == 5)
                                                                                <span
                                                                                    class="badge bg-success">Close Permit</span>
                                                                            @elseif ($approval->approval_type_id == 6)
                                                                                <span
                                                                                    class="badge bg-danger">Stop Permit</span>
                                                                            @elseif ($approval->approval_type_id == 7)
                                                                                <span
                                                                                    class="badge bg-warning">Reopened</span>
                                                                            @endif
                                                                        </td>

                                                                        <td style="width:20%; text-align: left;"><b>Date &
                                                                                Time</b></td>
                                                                        <td style="width:5%" class="text-center">:</td>
                                                                        <td style="width:25%; text-align: left;">
                                                                            {{ $approval->approver_report_dt ? Displaydatetimeformat($approval->approver_report_dt) : '-' }}
                                                                        </td>
                                                                    </tr>

                                                                    {{-- ACTION BY --}}
                                                                    <tr>
                                                                        <td style="width:20%; text-align: left;"><b>Action
                                                                                By</b></td>
                                                                        <td class="text-center">:</td>
                                                                        <td style="width:5%; text-align: left;">
                                                                            {{ getUsername($approval->approver_login_id) ?? '-' }}
                                                                        </td>
                                                                        <td style="width:20%; text-align: left;">
                                                                            <b>
                                                                                @if ($approval->approval_type_id == 5)
                                                                                    Closed Reason
                                                                                @elseif ($approval->approval_type_id == 6)
                                                                                    Stopped Reason
                                                                                @elseif ($approval->approval_type_id == 7)
                                                                                    Reopen Reason
                                                                                @endif
                                                                            </b>
                                                                        </td>
                                                                        <td class="text-center">:</td>
                                                                        <td style="width:5%; text-align: left;">
                                                                            {{ $approval->fk_approver_app_desc  }}
                                                                        </td>
                                                                    </tr>

                                                                    {{-- UPLOADED IMAGES --}}
                                                                    @php
                                                                        $images = $getfinalImage->where(
                                                                            'fk_ca_log_id',
                                                                            $approval->ptw_app_auto_id,
                                                                        );
                                                                    @endphp

                                                                    @if ($images->count())
                                                                        <tr>
                                                                            <td style="width:5%; text-align: left;">
                                                                                <b>Uploaded Images</b></td>
                                                                            <td class="text-center">:</td>
                                                                            <td colspan="4">
                                                                                <div class="row">
                                                                                    @foreach ($images as $img)
                                                                                        @php
                                                                                            $filePath = asset(
                                                                                                $img->ptw_pre_file_path,
                                                                                            );
                                                                                            $ext = strtolower(
                                                                                                pathinfo(
                                                                                                    $img->ptw_pre_filename,
                                                                                                    PATHINFO_EXTENSION,
                                                                                                ),
                                                                                            );
                                                                                        @endphp

                                                                                        <div class="col-md-3 mb-2">
                                                                                            @if (in_array($ext, ['jpg', 'jpeg', 'png', 'gif', 'bmp', 'webp']))
                                                                                                <img src="{{ $filePath }}"
                                                                                                    class="img-thumbnail"
                                                                                                    style="width:100%;max-width:200px;">
                                                                                            @else
                                                                                                <a href="{{ $filePath }}"
                                                                                                    target="_blank">
                                                                                                    {{ $img->ptw_pre_filename }}
                                                                                                </a>
                                                                                            @endif
                                                                                        </div>
                                                                                    @endforeach
                                                                                </div>
                                                                            </td>
                                                                        </tr>
                                                                    @endif

                                                                </tbody>
                                                            </table>
                                                        </div>
                                                    @endforeach

                                                </div>


                                            </div>
                                        @endif

                                        @php
                                            if ($ptw_night_main->ptw_app_status == 1) {
                                                $url = 'ptw/night/permit_review_approval';
                                            } elseif ($ptw_night_main->ptw_app_status == 4) {
                                                $url = 'ptw/night/permit_approver_approval';
                                            } else {
                                                $url = 'ptw/night/permit_final_approval';
                                            }
                                            $user_id = Auth::id();
                                            $user_type = $user->designation_id;
                                        @endphp
                                        <form method="POST" id="actiom_form" action="{{ admin_url($url) }}"
                                            enctype="multipart/form-data">
                                            @csrf
                                            <input type="hidden" name="ptw_id" id="ptw_id"
                                                value="{{ $ptw_night_main->id }}">
                                            @php
                                                $user_id = Auth::id();
                                                $approvedBy = explode(',', $ptw_night_main->ptw_approved_by);
                                                // dd($approvedBy);
                                                $userRoleId = getUserRoleId($user_id);
                                            @endphp
                                              @if (
                                                    (array_intersect($userRoleId, $Permit_Permission['reviewer']) ||
                                                    array_intersect($userRoleId, $Permit_Permission['view_supadmin']))
                                                    && $ptw_night_main->ptw_app_status == 1
                                                )
                                                <div class="row g-3 border rounded m-2 p-2 pb-4">
                                                    <div class="container-bg p-9">
                                                        <h5>Permit Reviewer Approval</h5>
                                                    </div>
                                                    <div class="col-md-4">
                                                        <div class="form-group form-input">
                                                            <label class="form-label">Reporter Name</label>
                                                            <input type="text" readonly name="reporter_id"
                                                                id='reporter_id' class="form-control"
                                                                value="{{ $username }}">
                                                        </div>
                                                        <input type="hidden" id="user_id" name="user_id"
                                                            value="{{ $user_id }}">

                                                    </div>
                                                    <div class="col-md-4">
                                                        <div class="form-group form-input">
                                                            <label class="form-label">Designation</label>
                                                            <input type="text" readonly name="DES_NAME" id='DES_NAME'
                                                                class="form-control" value="{{ $Designation }}">
                                                            <input type="hidden" id="designation_id"
                                                                name="designation_id"
                                                                value="{{ $user->designation_id }}">
                                                        </div>
                                                    </div>
                                                    <div class="col-md-4">
                                                        <div class="form-group form-input">
                                                            <label class="form-label">Created Date and Time</label>
                                                            <input type="text" readonly name="reported_date"
                                                                id='reported_date' class="form-control"
                                                                value="{{ Displaydatetimeformat($currentDateTime) }}">
                                                        </div>
                                                    </div>
                                                    <div class="col-md-12">
                                                        <div class="form-group form-input">
                                                            <label class="form-label require">Reason</label>
                                                            <textarea id="reviewer_reason" class="form-control" placeholder="Enter Reason" name='reviewer_reason'
                                                                rows="4" cols="4"></textarea>
                                                            <span class="text-danger assigner_desc_error"
                                                                style="font-size: 12px;"></span>
                                                        </div>
                                                    </div>
                                                    <div class="form-group form-input">
                                                        <div class="fileinput fileinput-new mb-0"
                                                            data-provides="fileinput">
                                                            <div class="fileinput-preview img-thumbnail"
                                                                data-trigger="fileinput"
                                                                style="width: 200px; height: 150px;">
                                                                <img src="{{ asset('assets/images/photo.png') }}" />
                                                            </div>
                                                            <div style="margin-right: 5px;">
                                                                <span class="btn-file" style="display: inline-block;">
                                                                    <span
                                                                        class="btn btn-sm btn-primary fileinput-new">Upload
                                                                        attachment</span>
                                                                    <span
                                                                        class="btn btn-sm btn-warning fileinput-exists">Change</span>
                                                                    <input type="file" name="perm_reviewer_doc[]"
                                                                        id="perm_reviewer_doc"
                                                                        class="form-control other_competency_certi required-file"
                                                                        accept="image/*,application/pdf"><br><br>
                                                                    <p class="mini-txt">Accepts only PDF, DOC,
                                                                        DOCX, XLS, XLSX, JPG, JPEG, PNG files
                                                                    </p>
                                                                    <span class="error fileuploaderror"
                                                                        style="display: none;"></span>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="form-group m-t-10" style="text-align: center;">
                                                        <div class="col-sm-offset-2 col-sm-12 submit-button">
                                                            <input type="submit" class="btn btn-success " name="approve"
                                                                value="Approve" />
                                                            <input type="submit" class="btn btn-danger " name="reject"
                                                                value="Reject" />
                                                        </div>
                                                    </div>
                                                </div>
                                            @endif
                                            @if (
                                                (array_intersect($userRoleId, $Permit_Permission['view_supadmin']) || in_array($user_id, $approvedBy)) &&
                                                    $ptw_night_main->ptw_app_status == 4)
                                                <div class="row g-3 border rounded m-2 p-2 pb-4">
                                                    <div class="container-bg p-9">
                                                        <h5>Permit Approver Approval</h5>
                                                    </div>
                                                    <div class="col-md-4">
                                                        <div class="form-group form-input">
                                                            <label class="form-label">Reporter Name</label>
                                                            <input type="text" readonly name="reporter_id"
                                                                id='reporter_id' class="form-control"
                                                                value="{{ $username }}">
                                                        </div>
                                                        <input type="hidden" id="user_id" name="user_id"
                                                            value="{{ $user_id }}">

                                                    </div>
                                                    <div class="col-md-4">
                                                        <div class="form-group form-input">
                                                            <label class="form-label">Designation</label>
                                                            <input type="text" readonly name="DES_NAME" id='DES_NAME'
                                                                class="form-control" value="{{ $Designation }}">
                                                            <input type="hidden" id="designation_id"
                                                                name="designation_id"
                                                                value="{{ $user->designation_id }}">
                                                        </div>
                                                    </div>
                                                    <div class="col-md-4">
                                                        <div class="form-group form-input">
                                                            <label class="form-label">Created Date and Time</label>
                                                            <input type="text" readonly name="reported_date"
                                                                id='reported_date' class="form-control"
                                                                value="{{ Displaydatetimeformat($currentDateTime) }}">
                                                        </div>
                                                    </div>
                                                    <div class="col-md-12">
                                                        <div class="form-group form-input">
                                                            <label class="form-label require">Reason</label>
                                                            <textarea id="approver_reason" class="form-control" placeholder="Enter Reason" name='approver_reason'
                                                                rows="4" cols="4"></textarea>
                                                            <span class="text-danger assigner_desc_error"
                                                                style="font-size: 12px;"></span>
                                                        </div>
                                                    </div>
                                                    <div class="form-group form-input">
                                                        <div class="fileinput fileinput-new mb-0"
                                                            data-provides="fileinput">
                                                            <div class="fileinput-preview img-thumbnail"
                                                                data-trigger="fileinput"
                                                                style="width: 200px; height: 150px;">
                                                                <img src="{{ asset('assets/images/photo.png') }}" />
                                                            </div>
                                                            <div style="margin-right: 5px;">
                                                                <span class="btn-file" style="display: inline-block;">
                                                                    <span
                                                                        class="btn btn-sm btn-primary fileinput-new">Upload
                                                                        attachment</span>
                                                                    <span
                                                                        class="btn btn-sm btn-warning fileinput-exists">Change</span>
                                                                    <input type="file" name="perm_approver_doc[]"
                                                                        id="perm_approver_doc"
                                                                        class="form-control other_competency_certi required-file"
                                                                        accept="image/*,application/pdf"><br><br>
                                                                    <p class="mini-txt">Accepts only PDF, DOC,
                                                                        DOCX, XLS, XLSX, JPG, JPEG, PNG files
                                                                    </p>
                                                                    <span class="error fileuploaderror"
                                                                        style="display: none;"></span>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="form-group m-t-10" style="text-align: center;">
                                                        <div class="col-sm-offset-2 col-sm-12 submit-button">
                                                            <input type="submit" class="btn btn-success " name="approve"
                                                                value="Approve" />
                                                            <input type="submit" class="btn btn-danger " name="reject"
                                                                value="Reject" />
                                                        </div>
                                                    </div>
                                                </div>
                                            @endif
                                            @if (
                                                (array_intersect($userRoleId, $Permit_Permission['view_supadmin']) ||
                                                    in_array($user_id, $approvedBy) ||
                                                    $user_id == $ptw_night_main->ptw_reporter_id) &&
                                                    $ptw_night_main->ptw_app_status == 6)
                                                <div class="row g-3 border rounded m-2 p-2 pb-4">
                                                    <div class="container-bg p-9">
                                                        <h5>Permit Closure</h5>
                                                    </div>
                                                    <div class="col-md-4">
                                                        <div class="form-group form-input">
                                                            <label class="form-label">Reporter Name</label>
                                                            <input type="text" readonly name="reporter_id"
                                                                id='reporter_id' class="form-control"
                                                                value="{{ $username }}">
                                                        </div>
                                                        <input type="hidden" id="user_id" name="user_id"
                                                            value="{{ $user_id }}">

                                                    </div>
                                                    <div class="col-md-4">
                                                        <div class="form-group form-input">
                                                            <label class="form-label">Designation</label>
                                                            <input type="text" readonly name="DES_NAME" id='DES_NAME'
                                                                class="form-control" value="{{ $Designation }}">
                                                            <input type="hidden" id="designation_id"
                                                                name="designation_id"
                                                                value="{{ $user->designation_id }}">
                                                        </div>
                                                    </div>
                                                    <div class="col-md-4">
                                                        <div class="form-group form-input">
                                                            <label class="form-label">Created Date and Time</label>
                                                            <input type="text" readonly name="reported_date"
                                                                id='reported_date' class="form-control"
                                                                value="{{ Displaydatetimeformat($currentDateTime) }}">
                                                        </div>
                                                    </div>
                                                    <div class="col-md-12">
                                                        <div class="form-group form-input">
                                                            <label class="form-label require">Reason</label>
                                                            <textarea id="closer_reason" class="form-control" placeholder="Enter Reason" name='approver_reason' rows="4"
                                                                cols="4"></textarea>
                                                            <span class="text-danger assigner_desc_error"
                                                                style="font-size: 12px;"></span>
                                                        </div>
                                                    </div>
                                                    <div class="form-group form-input">
                                                        <div class="fileinput fileinput-new mb-0"
                                                            data-provides="fileinput">
                                                            <div class="fileinput-preview img-thumbnail"
                                                                data-trigger="fileinput"
                                                                style="width: 200px; height: 150px;">
                                                                <img src="{{ asset('assets/images/photo.png') }}" />
                                                            </div>
                                                            <div style="margin-right: 5px;">
                                                                <span class="btn-file" style="display: inline-block;">
                                                                    <span
                                                                        class="btn btn-sm btn-primary fileinput-new">Upload
                                                                        attachment</span>
                                                                    <span
                                                                        class="btn btn-sm btn-warning fileinput-exists">Change</span>
                                                                    <input type="file" name="perm_closer_doc[]"
                                                                        id="perm_closer_doc"
                                                                        class="form-control other_competency_certi required-file"
                                                                        accept="image/*,application/pdf"><br><br>
                                                                    <p class="mini-txt">Accepts only PDF, DOC,
                                                                        DOCX, XLS, XLSX, JPG, JPEG, PNG files
                                                                    </p>
                                                                    <span class="error fileuploaderror"
                                                                        style="display: none;"></span>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="form-group m-t-10" style="text-align: center;">
                                                        <div class="col-sm-offset-2 col-sm-12 submit-button">
                                                            <input type="submit" class="btn btn-success " name="approve"
                                                                value="Close Permit" />
                                                            <input type="submit" class="btn btn-danger " name="reject"
                                                                value="Stop Permit" />
                                                        </div>
                                                    </div>
                                                </div>
                                            @endif
                                        </form>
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
    <script>
$(document).ready(function () {

    $("#actiom_form").validate({
        ignore: ":hidden:not(:file)", // IMPORTANT: validate only visible fields

        rules: {
            reviewer_reason: {
                required: true,
                minlength: 3,
                maxlength: 255,
                normalizer: function(value) {
                    return $.trim(value);
                }
            },
            approver_reason: {
                required: true,
                minlength: 3,
                maxlength: 255,
                normalizer: function(value) {
                    return $.trim(value);
                }
            },
            closer_reason: {
                required: true,
                minlength: 3,
                maxlength: 255,
                normalizer: function(value) {
                    return $.trim(value);
                }
            },
        },

        messages: {
            reviewer_reason: {
                required: "Reason is required",
                minlength: "Minimum 3 characters required",
                maxlength: "Maximum 255 characters allowed"
            },
            approver_reason: {
                required: "Reason is required",
                minlength: "Minimum 3 characters required",
                maxlength: "Maximum 255 characters allowed"
            },
            closer_reason: {
                required: "Reason is required",
                minlength: "Minimum 3 characters required",
                maxlength: "Maximum 255 characters allowed"
            }
        },

        errorElement: "span",
        errorClass: "text-danger",

        errorPlacement: function (error, element) {
            if (element.attr("type") === "file") {
                error.insertAfter(element.closest(".form-input"));
            } else {
                error.insertAfter(element);
            }
        },

        highlight: function (element) {
            $(element).addClass("is-invalid");
        },

        unhighlight: function (element) {
            $(element).removeClass("is-invalid");
        }
    });

});
</script>

@endpush
