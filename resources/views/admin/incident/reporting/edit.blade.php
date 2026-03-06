@extends('admin.layouts.layout')
@section('title', 'Incident Reporting Edit')
@section('pageurl', admin_url('incident/reporting/list'))
@section('content')
    <style>
        .invalid-input {
            border: 1px solid red;
        }

        span#useeafterfix\[\]-error {
            padding: 86px;
        }

        .btn-info {
            border-radius: 7px;
            color: white;
            background-color: rgb(10, 108, 255);
        }

        .btn-info:hover {
            color: white;
            background-color: rgb(10, 108, 255);
        }

        .btn-info:focus {
            color: white;
            background-color: rgb(10, 108, 255);
        }
    </style>
    <style>
        .newhr {
            margin-top: 15px;
            margin-bottom: 15px;
            border-color: white;
        }

        /*.card-header{
                                            color: #fff;
                                            background-color: ##203669;
                                        }*/
        .card-header {
            background-color: #203669 !important;
        }

        .card-link {
            color: #fff;
        }

        .card-header a:hover {
            color: #fff;
        }

        .red {
            color: red;
        }

        .rootUps {
            width: 220%;
            height: 100%;
        }

        .sizeChnRq {
            font-size: 15.5px;
        }

        .sizeChnRqq {
            font-size: 15px;
        }

        .select2-container {
            width: 100% !important;
        }
    </style>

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
                            <li class="breadcrumb-item" aria-current="page">Incident</li>
                            <li class="breadcrumb-item" aria-current="page"><a href="{{ admin_url('incident/reporting/list') }}">Incident Reporting</li></a>
                            <li class="breadcrumb-item active" aria-current="page">Incident Reporting Edit</li>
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
                                            <h5 class="card-title">Incident Reporting Edit</h5>
                                        </div>
                                        <div class="ms-auto">
                                            <x-button-back
                                                href="{{ admin_url('incident/reporting/list') }}"></x-button-back>
                                        </div>
                                    </div>
                                </div>
                                <hr />
                                <form id="incident_report_edit" novalidate method="POST"
                                    action="{{ admin_url('incident/reporting/edit/submit') }}" autocomplete="off"
                                    enctype="multipart/form-data" novalidate>
                                    @csrf
                                    <div class="row g-3 border rounded m-2 p-2 pb-4">
                                        <div class="container-bg p-9">
                                            <h5>Basic Details</h5>
                                        </div>
                                        <div class="col-md-3">
                                            <div class="form-group form-input">
                                                <label class="form-label require">Event Date</label>
                                                <input type="date" id="eventDate" name="eventDate" class="form-control"
                                                    value="{{ $inc_nodif_data->event_date }}">
                                                <span class="text-danger cert_start_date_error"
                                                    style="font-size: 12px;"></span>
                                            </div>
                                        </div>
                                        <input type="hidden" name="incident_id" value="<?php echo $incident_id; ?>">
                                        <div class="col-md-3">
                                            <div class="form-group clockpicker" data-autoclose="true">
                                                <label class="form-label require">Event Time</label>
                                                <input type="text" class="form-control" name="eventTime"
                                                    value="{{ $inc_nodif_data->event_time }}">
                                                <span class="text-danger cert_end_date_error"
                                                    style="font-size: 12px;"></span>
                                            </div>
                                        </div>
                                        <div class="col-md-3">
                                            <div class="form-group form-input">
                                                <label class="form-label require">{{ __('common.company_name') }}</label>
                                                <select name="cont_company" id="cont_company" class="form-control select2"
                                                    style="width: 100%">
                                                    <option value="">{{ __('common.select_comp') }}</option>

                                                    @foreach ($companyList as $list)
                                                        <option value="{{ encryptId($list->id) }}"
                                                            @if ($inc_nodif_data->company_id == $list->id) selected @endif>
                                                            {{ $list->company_name }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                                <span class="text-danger cont_company_error"
                                                    style="font-size: 12px;"></span>
                                            </div>
                                        </div>
                                        <div class="col-md-3">
                                            <div class="form-group form-input">
                                                <label class="form-label require">{{ __('common.loc_name') }}</label>
                                                <select name="cont_location" id="cont_location"
                                                    class=" form-control select2" style="width: 100%">
                                                    <option value="">{{ __('common.select_loc') }}</option>

                                                </select>
                                                <span class="text-danger cont_location_error"
                                                    style="font-size: 12px;"></span>
                                            </div>
                                        </div>
                                        <div class="col-md-3">
                                            <div class="form-group form-input">
                                                <label class="form-label require">{{ __('common.unit_name') }}</label>
                                                <select name="cont_unit" id="cont_unit" class=" form-control select2"
                                                    style="width: 100%">
                                                    <option value="">{{ __('common.select_unit') }}</option>
                                                </select>
                                                <span class="text-danger cont_unit_error" style="font-size: 12px;"></span>
                                            </div>
                                        </div>
                                        <div class="col-md-3">
                                            <div class="form-group form-input">
                                                <label class="form-label require">{{ __('common.dept_name') }}</label>
                                                <select name="cont_dept" id="cont_dept" class=" form-control select2"
                                                    style="width: 100%">
                                                    <option value="">{{ __('common.select_dept') }}</option>
                                                </select>
                                                <span class="text-danger cont_dept_error" style="font-size: 12px;"></span>
                                            </div>
                                        </div>
                                        <div class="col-md-3">
                                            <div class="form-group form-input">
                                                <label class="form-label">Exact Location</label>
                                                <input type="text" name="exactlocation" id='exactlocation'
                                                    class="form-control" placeholder="Enter Exact Location"
                                                    value="{{ $inc_nodif_data->exact_location }}">
                                                <span class="text-danger exactlocation_error"
                                                    style="font-size: 12px;"></span>
                                            </div>
                                        </div>
                                        <div class="col-md-12">
                                            <label class="form-label require">Event Related to</label>
                                            <span class="add popupwindow btn custom-btn p-0" data-bs-toggle="modal"
                                                data-bs-target="#eventrelatedmodal"><i
                                                    class="fa fa-arrow-down text-primary"></i></span><br>
                                            @foreach ($event_related as $key => $value)
                                                @php
                                                    $eventRelatedList = !empty($inc_nodif_data->event_related_to_ids)
                                                        ? explode(',', $inc_nodif_data->event_related_to_ids)
                                                        : [];
                                                    $listID = $value->incident_event_id ?? '';
                                                    $listName = $value->incident_event_name ?? '';
                                                    $checked = in_array($listID, $eventRelatedList) ? 'checked' : '';
                                                @endphp

                                                <div class="form-check-inline mt-1">
                                                    <input class="form-check-input" type="checkbox"
                                                        value="{{ $listID }}" name="eventRelatedTo[]"
                                                        id="eventRelatedCheck{{ $listID }}" {{ $checked }}>
                                                    <label class="form-check-label"
                                                        for="eventRelatedCheck{{ $listID }}">
                                                        {{ $listName }}
                                                    </label>
                                                </div>
                                            @endforeach
                                            <span class="error eventrelateError"></span>
                                        </div>
                                        <div class="row mt-2">
                                            <div class="col-md-12">
                                                <label class="form-label require">Event Type</label><br>

                                                @foreach ($event_type as $event)
                                                    @php
                                                        $eventTypeList = !empty($inc_nodif_data->event_type_ids)
                                                            ? explode(',', $inc_nodif_data->event_type_ids)
                                                            : [];
                                                        $id = $event->event_type_id;
                                                        $name = $event->event_type_name;
                                                        $checked = in_array($id, $eventTypeList) ? 'checked' : '';
                                                    @endphp

                                                    <div class="form-check-inline mt-1">
                                                        <input class="form-check-input" type="checkbox"
                                                            value="{{ $id }}" name="eventType[]"
                                                            id="eventTypeCheck{{ $id }}" {{ $checked }}>
                                                        <label class="form-check-label"
                                                            for="eventTypeCheck{{ $id }}">
                                                            {{ $name }}
                                                        </label>
                                                    </div>
                                                @endforeach

                                                <span class="error eventtypeError"></span>
                                            </div>
                                        </div>
                                        <div class="col-md-12 m-b-5">
                                            <label class="form-label require">Event Description</label>
                                            <textarea cols="5" rows="2" class="form-control comment" name="description" id="description">{{ $inc_nodif_data->event_desc }}</textarea>
                                        </div>
                                        <div class="col-md-12 competency-details">
                                            <div class="d-flex justify-content-between align-items-center mb-2">
                                                <label class="mb-0 require">Uploads</label>
                                                <span class="btn btn-xs btn-success addMorcerti ml-2">
                                                    <i class="fa fa-plus-square"></i> Add More
                                                </span>
                                            </div>

                                            <div class="row">
                                                @foreach ($IncidentPhotos as $photo)
                                                    <div class="col-md-4 mt-2"> {{-- Each item in its own column --}}
                                                        <div class="form-group form-input">
                                                            <div class="fileinput fileinput-new mb-0"
                                                                data-provides="fileinput">
                                                                <div class="fileinput-preview img-thumbnail"
                                                                    data-trigger="fileinput"
                                                                    style="width: 200px; height: 150px;">
                                                                    @if (Str::endsWith($photo->file_ext, ['jpg', 'jpeg', 'png']))
                                                                        <img src="{{ asset('/' .$photo->file_path) }}"
                                                                            alt="Attachment">
                                                                    @else
                                                                        <img src="{{ asset('public/assets/images/file_icon.png') }}"
                                                                            alt="File">
                                                                    @endif
                                                                </div>

                                                                <div style="margin-right: 5px;">
                                                                    <span class="btn-file" style="display: inline-block;">
                                                                        <span
                                                                            class="btn btn-sm btn-primary fileinput-new">Upload
                                                                            attachment</span>
                                                                        <span
                                                                            class="btn btn-sm btn-warning fileinput-exists">Change</span>
                                                                        <input type="file" name="photos[]"
                                                                            class="form-control other_competency_certi"
                                                                            accept="image/*,application/pdf">
                                                                        <p class="mini-txt">Accepts only PDF,
                                                                            DOC, DOCX, XLS, XLSX, JPG, JPEG, PNG
                                                                            files</p>
                                                                    </span>
                                                                    <input type="hidden" name="inc_notify_attach_id[]"
                                                                        value="<?php echo $photo->inc_notify_attach_id; ?>">
                                                                    <input type="hidden" name="other_photo_img[]"
                                                                        value="<?php echo $photo->file_path; ?>">
                                                                </div>
                                                            </div>

                                                            <span class="error fileuploaderror"></span>
                                                        </div>
                                                    </div>
                                                @endforeach
                                            </div>
                                        </div>
                                        <div class="col-md-12 m-b-5 mt-0">
                                            <label class="form-label require">Immediate Action Taken</label>
                                            <textarea cols="5" rows="2" class="form-control comment" name="immediateAction" id="immediateAction">{{ $inc_nodif_data->immediate_action_taken }}</textarea>
                                        </div>
                                    </div>
                                    <div class="row g-3 border rounded m-2 p-2 pb-4">
                                        <div class="container-bg p-9 d-flex justify-content-between align-items-center p-2 mb-2"
                                            id="card-header-box">
                                            <h5>Person(s) Involved - Employee</h5>
                                            <button type="button"
                                                class="btn btn-warning btn-sm editPersonInter text-black">
                                                Add
                                            </button>
                                        </div>
                                        <div class="row personInfo table-responsive">
                                            <table class="table table-bordered personInterTable">
                                                <thead>
                                                    <tr>
                                                        <th>Employee Name</th>
                                                        <th>Employee ID</th>
                                                        <th>Designation</th>
                                                        <th>Phone Number</th>
                                                        <th>Actions</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @php $i = 0; @endphp
                                                    @foreach ($Incidentemployee as $index => $emp)
                                                        <tr id="RowInterView{{ $i }}">
                                                            <td>
                                                                <select class="form-control invesPersonName select2"
                                                                    name="personDatas[{{ $i }}][perEmployeeName]"
                                                                    id="empSelect{{ $i }}"
                                                                    data-index="{{ $i }}">
                                                                    <option value="">Select - Emp
                                                                    </option>
                                                                    @foreach ($employee as $em)
                                                                        <option value="{{ $em->user_id }}"
                                                                            data-empid="{{ $em->emp_id }}"
                                                                            data-role="{{ $em->designation_name }}"
                                                                            data-roleid="{{ $em->designation_id }}"
                                                                            data-phone="{{ $em->mobile_no }}"
                                                                            {{ $em->user_id == $emp->emp_name ? 'selected' : '' }}>
                                                                            {{ $em->emp_name }}
                                                                        </option>
                                                                    @endforeach
                                                                </select>
                                                            </td>
                                                            <td>
                                                                <input type="hidden"
                                                                    name="personDatas[{{ $i }}][incident_notify_person_id]"
                                                                    value="<?php echo $emp->incident_notify_person_id; ?>">
                                                                <input type="text"
                                                                    name="personDatas[{{ $i }}][perEmployeeId]"
                                                                    class="form-control personEmpIds"
                                                                    id="personEmpIds{{ $i }}"
                                                                    value="{{ $emp->emp_id }}" readonly>
                                                            </td>
                                                            <td>
                                                                <input type="text"
                                                                    name="personDatas[{{ $i }}][personJobTitle]"
                                                                    class="form-control perJobTitle"
                                                                    id="perJobTitle{{ $i }}"
                                                                    value="{{ getUserdesignation($emp->job_title) }}"
                                                                    readonly>
                                                                <input type="hidden"
                                                                    name="personDatas[{{ $i }}][personJobTitleId]"
                                                                    id="personJobTitleId{{ $i }}"
                                                                    value="">
                                                            </td>
                                                            <td>
                                                                <input type="text"
                                                                    name="personDatas[{{ $i }}][personMobile]"
                                                                    class="form-control perMobile"
                                                                    id="perMobile{{ $i }}"
                                                                    value="{{ $emp->phone }}" readonly>
                                                            </td>
                                                            <td>
                                                                {{-- <button type="button" class="btn btn-danger btn-sm delete" data-row="{{ $i }}" title="Remove Row">
                                                                <i class="fa fa-trash"></i>
                                                            </button>
                                                            <input type="hidden" name="personDatas[{{ $i }}][INCIDENT_NOTIFY_ID]" id="INCIDENT_NOTIFY_ID{{ $i }}" value="{{ $emp->incident_notify_id }}"> --}}
                                                            </td>
                                                        </tr>
                                                        @php $i++; @endphp
                                                    @endforeach
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                    <div class="row g-3 border rounded m-2 p-2 pb-4">
                                        <div class="container-bg p-9 d-flex justify-content-between align-items-center p-2 mb-2"
                                            id="card-header-box">

                                            <h5>Person(s) Involved - Contractor</h5>

                                            <button type="button"
                                                class="btn btn-warning btn-sm addPersonconInter text-black">
                                                Add
                                            </button>
                                        </div>
                                        <div class="row personInfo">
                                            <div class="col-md-12">
                                                <div class="table-responsive">
                                                    <table class="table table-bordered personconInterTable"
                                                        id="contractorTable">
                                                        <thead>
                                                            <tr>
                                                                <th>Contractor Name</th>
                                                                <th>Designation</th>
                                                                <th>Phone Number</th>
                                                                <th>Remarks</th>
                                                                <th>Actions</th>
                                                            </tr>
                                                        </thead>
                                                        @if (!empty($Incidentcontractor))
                                                            <tbody>
                                                                @php $i = 0; @endphp
                                                                @foreach ($Incidentcontractor as $contractor)
                                                                    <tr id="RowInterView{{ $i }}">
                                                                        <td>
                                                                            <input type="hidden"
                                                                                name="personconDatas[{{ $i }}][incident_notify_person_id]"
                                                                                value="<?php echo $contractor->incident_notify_person_id; ?>">
                                                                            <input type="text"
                                                                                name="personconDatas[{{ $i }}][con_name]"
                                                                                class="form-control con_name"
                                                                                id="con_name{{ $i }}"
                                                                                data-index="{{ $i }}"
                                                                                value="{{ $contractor->con_name }}">
                                                                        </td>
                                                                        <td>
                                                                            <input type="text"
                                                                                name="personconDatas[{{ $i }}][DESIGNATION_NAME]"
                                                                                class="form-control DESIGNATION_NAME"
                                                                                id="DESIGNATION_NAME{{ $i }}"
                                                                                value="{{ $contractor->job_title }}">
                                                                        </td>
                                                                        <td>
                                                                            <div class="input-group">
                                                                                <input type="text" maxlength="16"
                                                                                    minlength="10"
                                                                                    name="personconDatas[{{ $i }}][personMobile]"
                                                                                    class="form-control perMobile"
                                                                                    id="perMobile{{ $i }}"
                                                                                    value="{{ $contractor->phone }}">
                                                                            </div>
                                                                        </td>
                                                                        <td>
                                                                            <input type="text"
                                                                                name="personconDatas[{{ $i }}][remarks]"
                                                                                class="form-control remarks"
                                                                                id="remarks{{ $i }}"
                                                                                data-index="{{ $i }}"
                                                                                value="{{ $contractor->remark }}">
                                                                        </td>
                                                                        <td>
                                                                            {{-- <button type="button" class="btn btn-danger btn-sm deleteContractor"
                                                                                    data-index="{{ $i }}" title="Remove Row">
                                                                                <i class="fa fa-trash"></i>
                                                                            </button> --}}
                                                                        </td>
                                                                    </tr>
                                                                    @php $i++; @endphp
                                                                @endforeach
                                                            </tbody>
                                                        @else
                                                            <tbody>
                                                                <tr id="RowInterView0">
                                                                    <td>
                                                                        <input type="text"
                                                                            name="personconDatas[0][con_name]"
                                                                            class="form-control con_name" id="con_name0"
                                                                            data-index="0">
                                                                    </td>
                                                                    <td>
                                                                        <input type="text"
                                                                            name="personconDatas[0][DESIGNATION_NAME]"
                                                                            class="form-control DESIGNATION_NAME"
                                                                            id="DESIGNATION_NAME0">
                                                                    </td>
                                                                    <td>
                                                                        <input type="text" maxlength="16"
                                                                            minlength="10"
                                                                            name="personconDatas[0][personMobile]"
                                                                            class="form-control perMobile"
                                                                            id="perMobile0">
                                                                    </td>
                                                                    <td>
                                                                        <input type="text"
                                                                            name="personconDatas[0][remarks]"
                                                                            class="form-control remarks" id="remarks0"
                                                                            data-index="0">
                                                                    </td>
                                                                    <td></td>
                                                                </tr>
                                                            </tbody>
                                                        @endif
                                                    </table>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row g-3 border rounded m-2 p-2 pb-4">
                                        <div class="container-bg d-flex justify-content-between align-items-center p-2 mb-2"
                                            id="card-header-box">
                                            <h5>Equipment(s) Involved</h5>
                                        </div>
                                        <div id="section_3" class="collapse multi-collapse show"
                                            data-parent="#accordion">
                                            <div class="card-body p-0">
                                                <div class="row">
                                                    <div class="col-md-12">
                                                        <textarea name="equipmentInvolved" id="equipmentInvolved" class="form-control" rows="3">{{ $inc_nodif_data->equipment_involved }}</textarea>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row g-3 border rounded m-2 p-2 pb-4">
                                        <div class="container-bg d-flex justify-content-between align-items-center p-2 mb-2"
                                            id="card-header-box">
                                            <h5>External Agencies</h5>
                                        </div>
                                        <div class="row mt-2">
                                            <div class="col-md-3">
                                                <label>Title</label>
                                            </div>
                                            <div class="col-md-3">
                                                <label>Check</label>
                                            </div>
                                            <div class="col-md-3">
                                                <label>Case No.</label>
                                            </div>
                                            <div class="col-md-3">
                                                <label>Other Info</label>
                                            </div>
                                        </div>
                                        <div class="row mt-2">
                                            <div class="col-md-3">
                                                <label>Police</label>
                                            </div>
                                            <div class="col-md-3">
                                                <div class="form-check-inline">
                                                    <input class="form-check-input" type="radio" value="Y"
                                                        id="policecheckY" name="police_check"
                                                        {{ $inc_nodif_data->police == 'Y' ? 'checked' : '' }}>
                                                    <label class="form-check-label" for="policecheckY">Yes</label>
                                                </div>
                                                <div class="form-check-inline">
                                                    <input class="form-check-input" type="radio" value="N"
                                                        id="policecheckN" name="police_check"
                                                        {{ $inc_nodif_data->police == 'N' ? 'checked' : '' }}>
                                                    <label class="form-check-label" for="policecheckN">No</label>
                                                </div>
                                                <span class="error idPolicecheck text-danger"></span>
                                            </div>
                                            <div
                                                class="col-md-3 policedivs {{ $inc_nodif_data->police == 'Y' ? '' : 'd-none' }}">
                                                <input type="text" name="police_caseno" id="police_caseno"
                                                    class="form-control" value="{{ $inc_nodif_data->police_case_no }}">
                                            </div>
                                            <div
                                                class="col-md-3 policedivs {{ $inc_nodif_data->police == 'Y' ? '' : 'd-none' }}">
                                                <textarea name="police_otherinifo" id="police_otherinifo" class="form-control" rows="3">{{ $inc_nodif_data->police_other_info }}</textarea>
                                            </div>
                                        </div>
                                        <div class="row mt-2">
                                            <div class="col-md-3">
                                                <label>Hospital</label>
                                            </div>
                                            <div class="col-md-3">
                                                <div class="form-check-inline">
                                                    <input class="form-check-input" type="radio" value="Y"
                                                        name="hospital_check"
                                                        {{ $inc_nodif_data->hospital == 'Y' ? 'checked' : '' }}>
                                                    <label class="form-check-label" for="hospitalcheckY">Yes</label>
                                                </div>
                                                <div class="form-check-inline">
                                                    <input class="form-check-input" type="radio" value="N"
                                                        name="hospital_check"
                                                        {{ $inc_nodif_data->hospital == 'N' ? 'checked' : '' }}>
                                                    <label class="form-check-label" for="hospitalcheckN">No</label>
                                                </div>
                                                <span class="error idHospitalcheck text-danger"></span>
                                            </div>
                                            <div
                                                class="col-md-3 hospitaldivs {{ $inc_nodif_data->hospital == 'Y' ? '' : 'd-none' }}">
                                                <input type="text" name="hospital_caseno" id="hospital_caseno"
                                                    class="form-control" value="{{ $inc_nodif_data->hospital_case_no }}">
                                            </div>
                                            <div
                                                class="col-md-3 hospitaldivs {{ $inc_nodif_data->hospital == 'Y' ? '' : 'd-none' }}">
                                                <textarea name="hospital_otherinifo" id="hospital_otherinifo" class="form-control" rows="3">{{ $inc_nodif_data->hospital_other_info }}</textarea>
                                            </div>
                                        </div>
                                        <div class="row mt-2">
                                            <div class="col-md-3">
                                                <label>Other</label>
                                            </div>
                                            <div class="col-md-3">
                                                <div class="form-check-inline">
                                                    <input class="form-check-input" type="radio" value="Y"
                                                        name="other_check"
                                                        {{ $inc_nodif_data->other == 'Y' ? 'checked' : '' }}>
                                                    <label class="form-check-label" for="othercheckY">Yes</label>
                                                </div>
                                                <div class="form-check-inline">
                                                    <input class="form-check-input" type="radio" value="N"
                                                        name="other_check"
                                                        {{ $inc_nodif_data->other == 'N' ? 'checked' : '' }}>
                                                    <label class="form-check-label" for="othercheckN">No</label>
                                                </div>
                                                <span class="error idOthercheck text-danger"></span>
                                            </div>
                                            <div
                                                class="col-md-3 otherdivs d-none {{ $inc_nodif_data->other == 'Y' ? '' : 'd-none' }}">
                                                <input type="text" name="other_caseno" id="other_caseno"
                                                    class="form-control" value="{{ $inc_nodif_data->other_case_no }}">
                                            </div>
                                            <div
                                                class="col-md-3 otherdivs d-none {{ $inc_nodif_data->other == 'Y' ? '' : 'd-none' }}">
                                                <textarea name="other_otherinifo" id="other_otherinifo" class="form-control" rows="3">{{ $inc_nodif_data->other_other_info }}</textarea>
                                            </div>
                                        </div>

                                    </div>
                                    <div class="row g-3 border rounded m-2 p-2 pb-4">
                                        <div class="container-bg d-flex justify-content-between align-items-center p-2 mb-2"
                                            id="card-header-box">
                                            <h5>Event Reported by</h5>
                                        </div>
                                        <div class="col-md-3">
                                            <div class="form-group form-input">
                                                <label class="form-label">Reporter Name</label>
                                                <input type="text" readonly name="obs_reporter" id='obs_reporter'
                                                    class="form-control" value="{{ $username }}">
                                            </div>
                                        </div>
                                        <div class="col-md-3" style="display:none;">
                                            <div class="form-group form-input">
                                                <label class="form-label">Reporter ID </label>
                                                <input type="text" readonly name="obs_reporter_id"
                                                    id='obs_reporter_id' class="form-control"
                                                    value="{{ $user_id }}">
                                            </div>
                                        </div>
                                        <div class="col-md-3">
                                            <div class="form-group form-input">
                                                <label class="form-label">Employee ID</label>
                                                <input type="text" readonly name="reported_icpassno"
                                                    id='reported_icpassno' class="form-control"
                                                    value="{{ $user->emp_id }}">
                                            </div>
                                        </div>
                                        <div class="col-md-3" style="display:none;">
                                            <div class="form-group form-input">
                                                <label class="form-label">Role ID </label>
                                                <input type="text" readonly name="obs_reporter_role_id"
                                                    id='obs_reporter_id' class="form-control"
                                                    value="{{ $user->role }}">
                                            </div>
                                        </div>
                                        <div class="col-md-3">
                                            <div class="form-group form-input">
                                                <label class="form-label">{{ __('common.des_name') }}</label>
                                                <input type="text" readonly name="DES_NAME" id='DES_NAME'
                                                    class="form-control" value="{{ $Designation }}">
                                            </div>
                                        </div>
                                        <div class="col-md-3" style="display:none;">
                                            <div class="form-group form-input">
                                                <label class="form-label">Position ID </label>
                                                <input type="text" readonly name="user_desgination_id"
                                                    id='user_desgination_id' class="form-control"
                                                    value="{{ $user->designation_id }}">
                                            </div>
                                        </div>
                                        <div class="col-md-3">
                                            <div class="form-group form-input">
                                                <label class="form-label">Phone Number</label>
                                                <input type="text" readonly name="reported_phoneno" id='obs_reporter'
                                                    class="form-control" value="{{ $user->mobile }}">
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="form-group form-input" style="display:none;">
                                                <label class="form-label">Reported Date and Time</label>
                                                <input type="text" readonly name="obs_report_datetime"
                                                    id='obs_reporter' class="form-control"
                                                    value="{{ $currentDateTime }}">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row card-bottom d-flex">
                                        <div class="col-12 mt-2 mb-3 text-center">
                                            <hr>
                                            <input type="hidden" name="action_type" id="action_type" value="1">
                                            <x-button-submit></x-button-submit>
                                        </div>
                                    </div>

                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!--end row-->
        </div>
    @stop
    @push('script')
        <script type="text/javascript" nonce="projectcab">
            $('.clockpicker').clockpicker({
                autoclose: true
            });
            $(".select2").select2();
            $(document).ready(function() {
                var initialCompanyId = $('#cont_company').val();
                var preselectedLocationId = "{{ encryptId($inc_nodif_data->specific_location_id) ?? '0' }}";
                var preselectedUnitId = "{{ encryptId($inc_nodif_data->location_id) ?? '0' }}";
                var preselectedDepartmentId = "{{ encryptId($inc_nodif_data->dept_id) ?? '0' }}";
                if (initialCompanyId) {
                    fetchLocations(initialCompanyId, preselectedLocationId, function() {
                        var cont_location = preselectedLocationId;
                        fetchUnits(cont_location, preselectedUnitId, function() {
                            var cont_unit = preselectedUnitId;
                            fetchDepartments(cont_unit, preselectedDepartmentId);
                        });
                    });
                }
                $('#cont_company').on('change', function() {
                    var cont_company = $(this).val();
                    fetchLocations(cont_company, preselectedLocationId, function() {
                        $('#cont_location').trigger('change');
                    });
                });
                $('#cont_location').on('change', function() {
                    var cont_location = $(this).val();
                    fetchUnits(cont_location, preselectedUnitId, function() {
                        $('#cont_unit').trigger('change');
                    });
                });
                $('#cont_unit').on('change', function() {
                    var cont_unit = $(this).val();
                    fetchDepartments(cont_unit, preselectedDepartmentId, function() {
                        $('#cont_dept').trigger('change');
                    });
                });

                function fetchLocations(cont_company, preselectedLocationId, callback) {
                    if (cont_company) {
                        $.ajax({
                            url: "{{ admin_url('location/ajax-list/') }}" + cont_company + '/' +
                                preselectedLocationId,
                            type: 'GET',
                            dataType: 'json',
                            success: function(data) {
                                $('#cont_location').empty().append(
                                    '<option value="">Select Location</option>');
                                $.each(data, function(key, value) {
                                    var selected = (value.id == preselectedLocationId) ?
                                        'selected' : '';
                                    $('#cont_location').append('<option value="' + value.id + '" ' +
                                        selected + '>' + value.name + '</option>');
                                });
                                if (callback) callback();
                            }
                        });
                    } else {
                        $('#cont_location').empty().append('<option value="">Select Location</option>');
                    }
                }

                function fetchUnits(cont_location, preselectedUnitId, callback) {
                    if (cont_location) {
                        $.ajax({
                            url: "{{ admin_url('unit/ajax-list/') }}" + cont_location + '/' +
                                preselectedUnitId,
                            type: 'GET',
                            dataType: 'json',
                            success: function(data) {
                                $('#cont_unit').empty().append('<option value="">Select Unit</option>');
                                $.each(data, function(key, value) {
                                    var selected = (value.id == preselectedUnitId) ? 'selected' :
                                        '';
                                    $('#cont_unit').append('<option value="' + value.id + '" ' +
                                        selected + '>' + value.name + '</option>');
                                });
                                if (callback) callback();
                            }
                        });
                    } else {
                        $('#cont_unit').empty().append('<option value="">Select Unit</option>');
                    }
                }

                function fetchDepartments(cont_unit, preselectedDepartmentId, callback) {
                    if (cont_unit) {
                        $.ajax({
                            url: "{{ admin_url('department/ajax-list/') }}" + cont_unit + '/' +
                                preselectedDepartmentId,
                            type: 'GET',
                            dataType: 'json',
                            success: function(data) {
                                $('#cont_dept').empty().append(
                                    '<option value="">Select Department</option>');
                                $.each(data, function(key, value) {
                                    var selected = (value.id == preselectedDepartmentId) ?
                                        'selected' : '';
                                    $('#cont_dept').append('<option value="' + value.id + '" ' +
                                        selected + '>' + value.name + '</option>');
                                });
                                if (callback) callback();
                            }
                        });
                    } else {
                        $('#cont_dept').empty().append('<option value="">Select Department</option>');
                    }
                }
            });
            $(document).on('click', '.addMorcerti', function(e) {
                e.preventDefault();
                let newFields = `
            <div class="col-sm-4 mt-0">
                <span class="float-right removeCertinew"><i class="fa-solid fa-trash"></i></span>
                <div class="form-group form-input">
                    <div class="fileinput fileinput-new" data-provides="fileinput">
                        <div class="fileinput-preview img-thumbnail" data-trigger="fileinput" style="width: 200px; height: 150px;">
                            <img src="{{ asset('public/assets/images/photo.png') }}" />
                        </div>
                        <div style="margin-right: 5px;">
                            <span class="btn-file" style="display: inline-block;">
                                <span class="btn btn-sm btn-primary fileinput-new">Upload attachment</span>
                                <span class="btn btn-sm btn-warning fileinput-exists">Change</span>
                                <input type="file" name="photos[]" class="form-control other_competency_certi" accept="image/*,application/pdf"><br>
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
            $(document).on('change', '.invesPersonName', function() {
                let index = $(this).data('index');
                let selected = $(this).find('option:selected');

                let empId = selected.data('empid') || '';
                let role = selected.data('role') || '';
                let roleId = selected.data('roleid') || '';
                let phone = selected.data('phone') || '';

                $('#personEmpIds' + index).val(empId);
                $('#perJobTitle' + index).val(role);
                $('#personJobTitleId' + index).val(role);
                $('#perMobile' + index).val(phone);
            });


            $(function() {
                var scntDiv = $('.personInterTable tbody');
                var i = {{ count($Incidentemployee) }}; // Start counter from existing rows count

                // Add row
                $(document).on('click', '.editPersonInter', function() {
                    if (i < 10) {
                        let html = `
                    <tr id="RowInterView${i}">
                        <td>
                            <div>
                                <select class="form-control invesPersonName select2" name="personDatas[${i}][perEmployeeName]" id="empSelect${i}" data-index="${i}">
                                    <option value="">Select - Emp</option>
                                    @foreach ($employee as $em)
                                        <option value="{{ $em->user_id }}"
                                            data-empid="{{ $em->emp_id }}"
                                            data-role="{{ $em->designation_name }}"
                                            data-roleid="{{ $em->designation_id }}"
                                            data-phone="{{ $em->mobile_no }}">
                                            {{ $em->emp_name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </td>
                        <td>
                            <input type="text" name="personDatas[${i}][perEmployeeId]" class="form-control personEmpIds" id="personEmpIds${i}" readonly>
                        </td>
                        <td>
                            <input type="text" name="personDatas[${i}][personJobTitle]" class="form-control perJobTitle" id="perJobTitle${i}" readonly>
                            <input type="hidden" name="personDatas[${i}][personJobTitleId]" id="personJobTitleId${i}">
                        </td>
                        <td>
                            <input type="text" name="personDatas[${i}][personMobile]" class="form-control perMobile" id="perMobile${i}" readonly>
                        </td>
                        <td>
                            <button type="button" class="btn btn-danger btn-sm delete" data-row="${i}" title="Remove Row">
                                <i class="fa fa-trash"></i>
                            </button>
                            <input type="hidden" name="personDatas[${i}][INCIDENT_NOTIFY_ID]" id="INCIDENT_NOTIFY_ID${i}" value="">
                        </td>
                    </tr>`;

                        scntDiv.append(html);
                        $('#empSelect' + i).select2(); // init Select2
                        i++;
                    } else {
                        alert('Maximum 10 rows allowed');
                    }
                });

                // Delete row
                $(document).on('click', '.delete', function() {
                    let rowId = $(this).data('row');
                    $('#RowInterView' + rowId).remove();
                });

                // Auto-fill details
                $(document).on('change', '.invesPersonName', function() {
                    let index = $(this).data('index');
                    let selected = $(this).find('option:selected');
                    $('#personEmpIds' + index).val(selected.data('empid') || '');
                    $('#perJobTitle' + index).val(selected.data('role') || '');
                    $('#personJobTitleId' + index).val(selected.data('roleid') || '');
                    $('#perMobile' + index).val(selected.data('phone') || '');
                });
            });

            $(document).ready(function() {
                let i = {{ count($Incidentcontractor) }}; // Start from existing count
                const maxRows = 10;
                const tbody = $('#contractorTable tbody');

                $('.addPersonconInter').on('click', function() {
                    if (i < maxRows) {
                        const newRow = `
                <tr id="RowInterView${i}">
                    <td>
                        <input type="text" name="personconDatas[${i}][con_name]"
                            class="form-control con_name"
                            id="con_name${i}" data-index="${i}">
                    </td>
                    <td>
                        <input type="text" name="personconDatas[${i}][DESIGNATION_NAME]"
                            class="form-control DESIGNATION_NAME"
                            id="DESIGNATION_NAME${i}">
                    </td>
                    <td>
                        <div class="input-group">
                            <input type="text" maxlength="16" minlength="10"
                                name="personconDatas[${i}][personMobile]"
                                class="form-control perMobile"
                                id="perMobile${i}">
                        </div>
                    </td>
                    <td>
                        <input type="text" name="personconDatas[${i}][remarks]"
                            class="form-control remarks"
                            id="remarks${i}" data-index="${i}">
                    </td>
                    <td>
                        <button type="button" class="btn btn-danger btn-sm deleteContractor"
                                data-index="${i}" title="Remove Row">
                            <i class="fa fa-trash"></i>
                        </button>
                    </td>
                </tr>`;

                        tbody.append(newRow);
                        i++;
                    } else {
                        alert(`Maximum ${maxRows} contractors allowed`);
                    }
                });

                // Delete row
                $(document).on('click', '.deleteContractor', function() {
                    const rowIndex = $(this).data('index');
                    $(`#RowInterView${rowIndex}`).remove();
                });
            });

            $(document).ready(function() {
                $('[name="police_check"]:checked').trigger('change');
                $('[name="hospital_check"]:checked').trigger('change');
                $('[name="other_check"]:checked').trigger('change');
            });


            $('[name="police_check"]').change(function() {
                var vals = $(this).val();
                if (vals === 'Y') {
                    $('.policedivs').removeClass('d-none');
                } else {
                    $('.policedivs').addClass('d-none');
                }
            });
            $('[name="hospital_check"]').change(function() {
                var vals = $(this).val();
                if (vals === 'Y') {
                    $('.hospitaldivs').removeClass('d-none');
                } else {
                    $('.hospitaldivs').addClass('d-none');
                }
            });
            $('[name="other_check"]').change(function() {
                var vals = $(this).val();
                if (vals === 'Y') {
                    $('.otherdivs').removeClass('d-none');
                } else {
                    $('.otherdivs').addClass('d-none');
                }
            });

            $(function() {
                $('#incident_report_edit').validate({
                    rules: {
                        eventDate: {
                            required: true
                        },
                        eventTime: {
                            required: true
                        },
                        cont_unit: {
                            required: true
                        },
                        cont_location: {
                            required: true
                        },
                        cont_dept: {
                            required: true
                        },
                        'eventType[]': {
                            required: true
                        },
                        'eventRelatedTo[]': {
                            required: true
                        },
                        description: {
                            required: true
                        },
                        'other_photo_img[]': {
                            required: true
                        },
                        'personDatas[0][perEmployeeName]': {
                            required: true
                        }
                    },
                    messages: {
                        eventDate: {
                            required: "Event Date is Required"
                        },
                        eventTime: {
                            required: "Event Time is Required"
                        },
                        cont_unit: {
                            required: "Unit is Required"
                        },
                        cont_location: {
                            required: "Location is Required"
                        },
                        cont_dept: {
                            required: "Department is Required"
                        },
                        'eventType[]': {
                            required: "Please select at least one Event Type"
                        },
                        'eventRelatedTo[]': {
                            required: "Please select at least one Event Related To option"
                        },
                        description: {
                            required: "Description is Required"
                        },
                        'other_photo_img[]': {
                            required: "Please upload at least one file"
                        },
                        'personDatas[0][perEmployeeName]': {
                            required: 'Employee is Required'
                        }
                    },
                    errorElement: 'span',
                    errorPlacement: function(error, element) {
                        error.addClass('invalid-feedback text-danger');

                        if (element.attr('name') === 'eventTime') {
                            error.insertAfter(element.closest('.form-group'));
                            return;
                        }

                        if (element.attr('name') === 'eventType[]') {
                            error.insertAfter(element.closest('.form-group'));
                            return;
                        }

                        if (element.attr('name') === 'eventRelatedTo[]') {
                            error.insertAfter(element.closest('.form-group'));
                            return;
                        }

                        if (element.attr('name') === 'other_photo_img[]') {
                            error.appendTo(element.closest('.btn-file'));
                            return;
                        }
                        if (element.closest('.form-input').length) {
                            element.closest('.form-input').append(error);
                        } else {
                            error.insertAfter(element);
                        }
                    },
                    highlight: function(element, errorClass, validClass) {
                        $(element).addClass('is-invalid');
                    },
                    unhighlight: function(element, errorClass, validClass) {
                        $(element).removeClass('is-invalid');
                    },
                    submitHandler: function(form) {
                        form.submit();
                    }
                });

                $('input, select, textarea').on('change blur', function() {
                    $('#incident_report_edit').validate().element(this);
                });

                $('[name="other_photo_img[]"]').on('change', function() {
                    $('#incident_report_edit').validate().element(this);
                });
            });
        </script>
    @endpush
