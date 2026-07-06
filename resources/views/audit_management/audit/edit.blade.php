@extends('admin.layouts.layout')
@section('title', __('audit.audit_plan_edit'))
@section('pageurl', admin_url('audit/audit_plan/list'))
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
    <div class="main-content app-content">
        <div class="container-fluid main-content">
            <!--breadcrumb-->
            <div class="card page-breadcrumb d-none d-sm-flex p-2 mb-3">
                <div class="">
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb mb-0 p-0">
                            <li class="breadcrumb-item">
                                <a href="{{ admin_url('home') }}"><i class="bx bx-home-alt"></i></a>
                            </li>
                            <li class="breadcrumb-item" aria-current="page">{{ __('audit.audit_management') }}</li>
                            <li class="breadcrumb-item" aria-current="page"><a
                                    href="{{ admin_url('audit/audit_plan/list') }}" class="">{{ __('audit.audit_plant') }}</a></li>
                            <li class="breadcrumb-item active" aria-current="page">{{ __('audit.audit_plan_edit') }}</li>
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
                                            <h5 class="card-title">{{ __('audit.edit_audit_plan') }}</h5>
                                        </div>
                                        <div class="ms-auto">
                                            <x-button-back href="{{ admin_url('audit/audit_plan/list') }}"></x-button-back>
                                        </div>
                                    </div>
                                </div>
                                <hr />
                                <div class="card">
                                    <div class="card-body">
                                        <div class="basic-form">
                                            <form method="POST" id="auditadd"
                                                action="{{ admin_url('audit/edit/submit') }}" enctype="multipart/form-data">
                                                @csrf
                                                <div class="row">
                                                    <div>
                                                        <div class="row g-3 border rounded m-2 p-2 pb-4">
                                                            <input type="hidden" name="audit_auto_id"
                                                                value="{{ $audit_plan_data->audit_auto_id }}">
                                                            <label for="" class="fw-bold p-2 bg-primary"
                                                                style="color:white; font-size:18px;"
                                                                id="card-header-box">{{ __('audit.reporter_details') }}</label>
                                                            <div class="col-md-4">
                                                                <div class="form-group form-input">
                                                                    <label class="form-label">{{ __('common.reporter_name') }}</label>
                                                                    <input type="text" readonly name="obs_reporter"
                                                                        id='obs_reporter' class="form-control"
                                                                        value="{{ $username }}">
                                                                </div>
                                                            </div>
                                                            <div class="col-md-4" style="display:none;">
                                                                <div class="form-group form-input">
                                                                    <label class="form-label">{{ __('audit.reporter_id') }}</label>
                                                                    <input type="text" readonly name="obs_reporter_id"
                                                                        id='obs_reporter_id' class="form-control"
                                                                        value="{{ $user_id }}">
                                                                </div>
                                                            </div>
                                                            <div class="col-md-4" style="display:none;">
                                                                <div class="form-group form-input">
                                                                    <label class="form-label">{{ __('audit.role_id') }}</label>
                                                                    <input type="text" readonly
                                                                        name="obs_reporter_role_id" id='obs_reporter_id'
                                                                        class="form-control" value="{{ $user->role }}">
                                                                </div>
                                                            </div>
                                                            <div class="col-md-4">
                                                                <div class="form-group form-input">
                                                                    <label
                                                                        class="form-label">{{ __('common.des_name') }}</label>
                                                                    <input type="text" readonly name="DES_NAME"
                                                                        id='DES_NAME' class="form-control"
                                                                        value="{{ $Designation }}">
                                                                </div>
                                                            </div>
                                                            <div class="col-md-4" style="display:none;">
                                                                <div class="form-group form-input">
                                                                    <label class="form-label">{{ __('audit.position_id') }}</label>
                                                                    <input type="text" readonly
                                                                        name="user_desgination_id" id='user_desgination_id'
                                                                        class="form-control"
                                                                        value="{{ $user->designation_id }}">
                                                                </div>
                                                            </div>
                                                            <div class="col-md-4">
                                                                <div class="form-group form-input">
                                                                    <label class="form-label">{{ __('audit.reported_date_time') }}</label>
                                                                    <input type="text" readonly
                                                                        name="obs_report_datetime" id='obs_reporter'
                                                                        class="form-control"
                                                                        value="{{ $currentDateTime }}">
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div>
                                                        <div class="row g-3 border rounded m-2 my-1 p-2 pb-4">
                                                            <label for="" class="fw-bold p-2 bg-primary"
                                                                style="color:white; font-size:18px;"
                                                                id="card-header-box">{{ __('common.operating_management_details') }}</label>
                                                            <div class="col-md-4">
                                                                <div class="form-group form-input">
                                                                    <label
                                                                        class="form-label require">{{ __('common.company_name') }}</label>
                                                                    <select name="cont_company" id="cont_company"
                                                                        class=" form-control select2" style="width: 100%">
                                                                        <option value="">
                                                                            {{ __('common.select_comp') }}
                                                                        </option>
                                                                        @foreach ($companyList as $list)
                                                                            <option value="{{ encryptId($list->id) }}"
                                                                                @if ($audit_plan_data->audit_com_id == $list->id) selected @endif>
                                                                                {{ $list->company_name }}
                                                                            </option>
                                                                        @endforeach
                                                                    </select>
                                                                    <span class="text-danger cont_company_error"
                                                                        style="font-size: 12px;"></span>
                                                                </div>
                                                            </div>
                                                            <div class="col-md-4">
                                                                <div class="form-group form-input">
                                                                    <label
                                                                        class="form-label require">{{ __('common.loc_name') }}</label>
                                                                    <select name="cont_location" id="cont_location"
                                                                        class=" form-control select2" style="width: 100%">
                                                                        <option value="">
                                                                            {{ __('common.select_loc') }}
                                                                        </option>
                                                                    </select>
                                                                    <span class="text-danger cont_location_error"
                                                                        style="font-size: 12px;"></span>
                                                                </div>
                                                            </div>
                                                            <div class="col-md-4">
                                                                <div class="form-group form-input">
                                                                    <label
                                                                        class="form-label require">{{ __('common.unit_name') }}</label>
                                                                    <select name="cont_unit" id="cont_unit"
                                                                        class=" form-control select2" style="width: 100%">
                                                                        <option value="">
                                                                            {{ __('common.select_unit') }}
                                                                        </option>
                                                                    </select>
                                                                    <span class="text-danger cont_unit_error"
                                                                        style="font-size: 12px;"></span>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div>
                                                        <div class="row g-3 border rounded m-2 my-1 p-2 pb-4">
                                                            <label for="" class="fw-bold p-2 bg-primary"
                                                                style="color:white; font-size:18px;"
                                                                id="card-header-box">{{ __('audit.audit_details') }}</label>
                                                            <div class="col-md-4">
                                                                <div class="form-group form-input">
                                                                    <label class="form-label require">{{ __('audit.audit_type') }}</label>
                                                                    <select name="audit_type" id="audit_type"
                                                                        class=" form-control select2" style="width: 100%">
                                                                        <option value="">{{ __('audit.select_audit_type') }}</option>
                                                                        @foreach ($audit_types as $type)
                                                                            <option
                                                                                value="{{ encryptId($type->audit_id) }}"
                                                                                @if ($audit_plan_data->audit_type == $type->audit_id) selected @endif>
                                                                                {{ $type->audit_type }}</option>
                                                                        @endforeach
                                                                    </select>
                                                                    <span class="text-danger audit_type_error"
                                                                        style="font-size: 12px;"></span>
                                                                </div>
                                                            </div>
                                                            <div class="col-md-4">
                                                                <div class="form-group form-input">
                                                                    <label class="form-label">{{ __('audit.standards') }}</label>
                                                                    <input type="text" name="standards" id='standards'
                                                                        class="form-control" placeholder="{{ __('audit.enter_standards') }}"
                                                                        value={{ $audit_plan_data->standards }}>
                                                                    <span class="text-danger standards_error"
                                                                        style="font-size: 12px;"></span>
                                                                </div>
                                                            </div>
                                                            <div class="col-md-12">
                                                                <div class="form-group form-input">
                                                                    <label class="form-label require">{{ __('audit.scope') }}</label>
                                                                    <textarea name="scope" id="scope" ckedit="ckeditor">{{ $audit_plan_data->scope }}</textarea>
                                                                </div>
                                                            </div>
                                                            <div class="col-md-12">
                                                                <div class="form-group form-input">
                                                                    <label class="form-label">{{ __('audit.objective') }}</label>
                                                                    <textarea name="objective" id="objective" ckedit="ckeditor">{{ $audit_plan_data->criteria }}</textarea>
                                                                </div>
                                                            </div>
                                                            <div class="col-md-12">
                                                                <div class="form-group form-input">
                                                                    <label class="form-label">{{ __('audit.criteria') }}</label>
                                                                    <textarea name="criteria" id="criteria" ckedit="ckeditor">{{ $audit_plan_data->criteria }}</textarea>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="row g-3 border rounded m-2 my-1 p-2 pb-4"
                                                            id="audit-operation-container">
                                                            <label for="" class="fw-bold p-2 bg-primary"
                                                                style="color:white; font-size:18px;" id="card-header-box">
                                                                {{ __('audit.audit_operation_details') }}
                                                                <span class="btn btn-xs btn-success float-end addMorcerti"
                                                                    id="">
                                                                    <i class="fa fa-plus-square"></i> {{ __('common.add_more') }}
                                                                </span>
                                                            </label>
                                                            @foreach ($audit_report_data as $index => $report)
                                                                <div class="row audit-row" data-index={{ $index }}>
                                                                    <input type="hidden"
                                                                        name="auditplans[{{ $index }}][audit_plan_auto_id]"
                                                                        value="{{ $report->audit_plan_auto_id }}">
                                                                    <div>
                                                                        <a href="javascript:void(0);"
                                                                            data-id="{{ $report->audit_plan_auto_id }}"
                                                                            class="recordDelete btn-outline-danger float-end mr-2 shadow-sm d-flex align-items-center justify-content-center"
                                                                            style="border-radius: 2px; padding: 5px 10px; cursor: pointer;">
                                                                            <i class="fa fa-minus"></i>
                                                                        </a>
                                                                        <span
                                                                            class="btn-outline-primary float-end mr-2 addMorcerti shadow-sm d-flex align-items-center justify-content-center"
                                                                            style="border-radius: 2px; padding: 5px 10px; cursor: pointer;"
                                                                            data-count="${count}">
                                                                            <i class="fa fa-plus"></i>
                                                                        </span>
                                                                    </div>
                                                                    {{-- Department --}}
                                                                    <div class="col-md-4 add-more-count">
                                                                        <div class="form-group form-input">
                                                                            <label
                                                                                class="form-label require">{{ __('common.dept_name') }}</label>
                                                                            <select
                                                                                name="auditplans[{{ $index }}][department]"
                                                                                id="cont_dept_{{ $index }}"
                                                                                class="form-control select2 department-select"
                                                                                style="width: 100%"
                                                                                data-selected="{{ $report->audit_dept_id }}">
                                                                                <option value="">
                                                                                    {{ __('common.select_dept') }}</option>
                                                                                @foreach ($departments as $dept)
                                                                                    <option value="{{ $dept->id }}"
                                                                                        {{ $report->audit_dept_id == $dept->id ? 'selected' : '' }}>
                                                                                        {{ $dept->name }}
                                                                                    </option>
                                                                                @endforeach
                                                                            </select>
                                                                            <span class="text-danger cont_dept_error"
                                                                                style="font-size: 12px;"></span>
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-md-4">
                                                                        <div class="form-group form-input">
                                                                            <label
                                                                                class="form-label require">{{ __('common.start_date') }}</label>
                                                                            <input type="date"
                                                                                name="auditplans[{{ $index }}][start_date]"
                                                                                class="form-control cert_start_date"
                                                                                value="{{ $report->start_date }}">
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-md-4">
                                                                        <div class="form-group form-input">
                                                                            <label
                                                                                class="form-label require">{{ __('common.end_date') }}</label>
                                                                            <input type="date"
                                                                                name="auditplans[{{ $index }}][end_date]"
                                                                                class="form-control cert_end_date"
                                                                                value="{{ $report->end_date }}">
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-md-4">
                                                                        <div class="form-group clockpicker"
                                                                            data-autoclose="true">
                                                                            <label class="form-label">{{ __('audit.time') }}</label>
                                                                            <input type="text" class="form-control"
                                                                                name="auditplans[{{ $index }}][time]"
                                                                                value="{{ $report->time }}">
                                                                        </div>
                                                                    </div>
                                                                    {{-- Auditor --}}
                                                                    <div class="col-md-4">
                                                                        <div class="form-group form-input">
                                                                            <label
                                                                                class="form-label require">{{ __('audit.auditor') }}</label>
                                                                            <select
                                                                                name="auditplans[{{ $index }}][auditor][]"
                                                                                id="auditor_{{ $index }}"
                                                                                class="form-control select2 auditor-select"
                                                                                multiple style="width: 100%"
                                                                                data-selected="{{ $report->auditor }}">
                                                                            </select>
                                                                            <span class="text-danger auditor_error"
                                                                                style="font-size: 12px;"></span>
                                                                        </div>
                                                                    </div>
                                                                    {{-- Lead Auditor --}}
                                                                    <div class="col-md-4">
                                                                        <div class="form-group form-input">
                                                                            <label class="form-label require">{{ __('audit.lead_auditor') }}</label>
                                                                            <select
                                                                                name="auditplans[{{ $index }}][lead_auditor]"
                                                                                id="lead_auditor_{{ $index }}"
                                                                                class="form-control select2"
                                                                                style="width: 100%"
                                                                                data-selected="{{ $report->lead_auditor }}">
                                                                            </select>
                                                                            <span class="text-danger lead_auditor_error"
                                                                                style="font-size: 12px;"></span>
                                                                        </div>
                                                                    </div>
                                                                    {{-- Auditee --}}
                                                                    <div class="col-md-4">
                                                                        <div class="form-group form-input">
                                                                            <label
                                                                                class="form-label require">{{ __('audit.auditee') }}</label>
                                                                            <select
                                                                                name="auditplans[{{ $index }}][auditee][]"
                                                                                id="auditee_{{ $index }}"
                                                                                class="form-control select2 auditee-select"
                                                                                multiple style="width: 100%"
                                                                                data-selected="{{ $report->auditee }}">
                                                                            </select>
                                                                            <span class="text-danger auditee_error"
                                                                                style="font-size: 12px;"></span>
                                                                        </div>
                                                                    </div>
                                                                    {{-- Lead Auditee --}}
                                                                    <div class="col-md-4">
                                                                        <div class="form-group form-input">
                                                                            <label class="form-label require">{{ __('audit.lead_auditee') }}</label>
                                                                            <select
                                                                                name="auditplans[{{ $index }}][lead_auditee]"
                                                                                id="lead_auditee_{{ $index }}"
                                                                                class="form-control select2"
                                                                                style="width: 100%"
                                                                                data-selected="{{ $report->lead_auditee }}">
                                                                            </select>
                                                                            <span class="text-danger lead_auditee_error"
                                                                                style="font-size: 12px;"></span>
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-md-12 m-b-5">
                                                                        <label>{{ __('audit.comment') }}</label>
                                                                        <textarea cols="5" rows="2" class="form-control comment"
                                                                            name="auditplans[{{ $index }}][comment]">{{ $report->comments }}</textarea>
                                                                    </div>
                                                                    <hr class="mt-2">
                                                                </div>
                                                            @endforeach
                                                        </div>
                                                        <hr>
                                                        <div class="submit-button text-center">
                                                            <input type="hidden" name="action_type" id="action_type"
                                                                value="1">
                                                           <x-button-submit class="submit submit-buttons" value="1"></x-button-submit>
                                                            @if ($audit_plan_data->audit_app_status == 0)
                                                                <button type="button" id="drafted" value="0" class="btn btn-info submit-buttons">{{ __('common.draft') }}</button>
                                                            @endif
                                                        </div>
                                                    </div>
                                                </div>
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
    </div>
    </div>
@stop
@push('script')
    <script type="text/javascript" nonce="projectcab">
        CKEDITOR.replace('scope', {
            toolbar: [{
                    name: 'basicstyles',
                    items: ['Bold', 'Italic', 'Underline', 'Strike', 'RemoveFormat', 'Subscript', 'Superscript']
                },
                {
                    name: 'paragraph',
                    items: ['NumberedList', 'BulletedList']
                },
                {
                    name: 'colors',
                    items: ['TextColor', ]
                }
            ]
        });
        CKEDITOR.replace('objective', {
            toolbar: [{
                    name: 'basicstyles',
                    items: ['Bold', 'Italic', 'Underline', 'Strike', 'RemoveFormat', 'Subscript', 'Superscript']
                },
                {
                    name: 'paragraph',
                    items: ['NumberedList', 'BulletedList']
                },
                {
                    name: 'colors',
                    items: ['TextColor', ]
                }
            ]
        });
        CKEDITOR.replace('criteria', {
            toolbar: [{
                    name: 'basicstyles',
                    items: ['Bold', 'Italic', 'Underline', 'Strike', 'RemoveFormat', 'Subscript', 'Superscript']
                },
                {
                    name: 'paragraph',
                    items: ['NumberedList', 'BulletedList']
                },
                {
                    name: 'colors',
                    items: ['TextColor', ]
                }
            ]
        });
        let isInitialLoad = true;
        $(document).ready(function() {
            var initialCompanyId = $('#cont_company').val();
            var preselectedLocationId = "{{ encryptId($audit_plan_data->audit_spec_loc_id) ?? '0' }}";
            var preselectedUnitId = "{{ encryptId($audit_plan_data->audit_loc_id) ?? '0' }}";
            if (initialCompanyId) {
                fetchLocations(initialCompanyId, preselectedLocationId)
                fetchUnits(preselectedLocationId, preselectedUnitId)
                @foreach ($audit_report_data as $index => $report)
                    fetchDepartments(
                        '{{ encryptId($audit_plan_data->audit_loc_id) }}',
                        '{{ encryptId($report->audit_dept_id) }}',
                        {{ $index }}
                    );
                @endforeach
            }
           $('#cont_unit').on('change', function () {

    var unitId = $(this).val();

    clearEmployees();

    $('.audit-row').each(function () {

        let $row = $(this);
        let $dept = $row.find('.department-select');

        if(!unitId){
            $dept.empty().append('<option value="">{{ __('common.select_dept') }}</option>');
            return;
        }

        $.ajax({
            url: "{{ admin_url('department/ajax-list') }}/" + unitId + "/0",
            type: "GET",
            success: function(data){

                $dept.empty().append('<option value="">{{ __('common.select_dept') }}</option>');

                $.each(data,function(i,row){

                    $dept.append(
                        `<option value="${row.id}">${row.name}</option>`
                    );

                });

                $dept.trigger('change');

            }
        });

    });

});
            function clearEmployees() {

                $('.auditor-select').each(function() {
                    $(this).empty().trigger('change');
                });

                $('.auditee-select').each(function() {
                    $(this).empty().trigger('change');
                });

                $('select[id^="lead_auditor_"]').each(function() {
                    $(this).empty().append('<option value="">{{ __('audit.select_lead_auditor') }}</option>');
                });

                $('select[id^="lead_auditee_"]').each(function() {
                    $(this).empty().append('<option value="">{{ __('audit.select_lead_auditee') }}</option>');
                });

            }
            function clearDepartments() {
                $('.department-select').each(function () {
                    $(this).empty().append('<option value="">{{ __('common.select_dept') }}</option>');
                });
            }


            $('#cont_company').on('change', function() {
                var cont_company = $(this).val();

                $('#cont_location').empty().append('<option value="">{{ __('common.select_loc') }}</option>');
                $('#cont_unit').empty().append('<option value="">{{ __('common.select_unit') }}</option>');

                clearDepartments();
                clearEmployees();

                fetchLocations(cont_company);

            });
            $('#cont_location').on('change', function() {
                var cont_location = $(this).val();

                $('#cont_unit').empty().append('<option value="">{{ __('common.select_unit') }}</option>');

                clearDepartments();
                clearEmployees();

                fetchUnits(cont_location, preselectedUnitId);

            });

            function fetchDepartments(unitId, preselectedDepartmentId, index) {
                if (unitId) {
                    $.ajax({
                        url: "{{ admin_url('department/ajax-list/') }}" + unitId + '/' +
                            preselectedDepartmentId,
                        type: 'GET',
                        dataType: 'json',
                        success: function(data) {
                            var deptSelect = $('#cont_dept_' + index);
                            deptSelect.empty().append('<option value="">{{ __('common.select_dept') }}</option>');
                            $.each(data, function(key, value) {
                                var selected = (String(value.id) === String(
                                    preselectedDepartmentId)) ? 'selected' : '';
                                deptSelect.append('<option value="' + value.id + '" ' +
                                    selected + '>' + value.name + '</option>');
                            });
                            // deptSelect.val(preselectedDepartmentId).trigger('change');
                            // BEFORE (line 562):
                            deptSelect.val(preselectedDepartmentId).trigger('change');

                            // AFTER:
                            if (preselectedDepartmentId && preselectedDepartmentId != 0) {
                                deptSelect.val(preselectedDepartmentId).trigger('change');
                            }
                        },
                        error: function(xhr) {
                            console.error("{{ __('common.er_fet_dep') }}", xhr.responseText);
                        }
                    });
                } else {
                    $('#cont_dept_' + index).empty().append('<option value="">{{ __('common.select_dept') }}</option>');
                }
            }

            function fetchLocations(cont_company, preselectedLocationId) {
                if (cont_company) {
                    $.ajax({
                        url: "{{ admin_url('location/ajax-list/') }}" + cont_company + '/' +
                            preselectedLocationId,
                        type: 'GET',
                        dataType: 'json',
                        success: function(data) {
                            console.log("Fetched Locations:", data);
                            console.log("Preselected Location ID:", preselectedLocationId);
                            $.each(data, function(key, value) {
                                console.log("Comparing:", value.id, "with",
                                    preselectedLocationId);
                                var selected = (String(value.id).trim() === String(
                                    preselectedLocationId).trim()) ? 'selected' : '';
                                console.log("Result:", selected);
                                $('#cont_location').append('<option value="' + value.id + '" ' +
                                    selected + '>' + value.name + '</option>');
                            });
                            if(preselectedLocationId){
                                $('#cont_location').val(preselectedLocationId).trigger('change');
                            }
                        }
                    });
                } else {
                    $('#cont_location').empty().append('<option value="">{{ __('common.select_loc') }}</option>');
                }
            }

            function fetchUnits(cont_location, preselectedUnitId) {
                if (cont_location) {
                    $.ajax({
                        url: "{{ admin_url('unit/ajax-list/') }}" + cont_location + '/' + preselectedUnitId,
                        type: 'GET',
                        dataType: 'json',
                        success: function(data) {
                            $('#cont_unit').empty().append('<option value="">{{ __('common.select_unit') }}</option>');
                            $.each(data, function(key, value) {
                                var selected = (value.id == preselectedUnitId) ? 'selected' :
                                    '';
                                $('#cont_unit').append('<option value="' + value.id + '" ' +
                                    selected + '>' + value.name + '</option>');
                            });
                        }
                    });
                } else {
                    $('#cont_unit').empty().append('<option value="">{{ __('common.select_unit') }}</option>');
                }
            }
        });

        function getEmployee(deptId, index) {
            var url = "{{ route('project_management.getmultemp') }}";
            $.ajax({
                type: 'GET',
                url: url,
                data: {
                    empIds: deptId,
                    _token: '{{ csrf_token() }}'
                },
                success: function(response) {
                    // Auditor
                    var $auditor = $('#auditor_' + index);
                    var $auditee = $('#auditee_' + index);

                    $auditor.empty();
                    $auditee.empty();

                    var auditorSelected = ($auditor.data('selected') || '').toString().split(',');
                    $.each(response.result, function(i, emp) {
                        var selected = auditorSelected.includes(emp.user_id.toString()) ? 'selected' :
                            '';
                        $auditor.append(
                            `<option value="${emp.user_id}" data-name="${emp.emp_name}" ${selected}>${emp.emp_name}</option>`
                        );
                    });
                    // Lead Auditor
                    var $leadAuditor = $('#lead_auditor_' + index);
                    var leadAuditorSelected = $leadAuditor.data('selected');
                    $leadAuditor.empty().append('<option value="">{{ __('audit.select_lead_auditor') }}</option>');
                    $auditor.find('option:selected').each(function() {
                        let val = $(this).val();
                        let text = $(this).text();
                        if (val) {
                            let selected = (val == leadAuditorSelected) ? 'selected' : '';
                            $leadAuditor.append(`<option value="${val}" ${selected}>${text}</option>`);
                        }
                    });
                    // Auditee
                    var $auditee = $('#auditee_' + index);
                    var auditeeSelected = ($auditee.data('selected') || '').toString().split(',');
                    $.each(response.result, function(i, emp) {
                        var selected = auditeeSelected.includes(emp.user_id.toString()) ? 'selected' :
                            '';
                        $auditee.append(
                            `<option value="${emp.user_id}" data-name="${emp.emp_name}" ${selected}>${emp.emp_name}</option>`
                        );
                    });
                    // Lead Auditee
                    var $leadAuditee = $('#lead_auditee_' + index);
                    var leadAuditeeSelected = $leadAuditee.data('selected');
                    $leadAuditee.empty().append('<option value="">{{ __('audit.select_lead_auditee') }}</option>');
                    $auditee.find('option:selected').each(function() {
                        let val = $(this).val();
                        let text = $(this).text();
                        if (val) {
                            let selected = (val == leadAuditeeSelected) ? 'selected' : '';
                            $leadAuditee.append(`<option value="${val}" ${selected}>${text}</option>`);
                        }
                    });
                    // Trigger select2 if used
                    $auditor.trigger('change.select2');
                    $leadAuditor.trigger('change.select2');
                    $auditee.trigger('change.select2');
                    $leadAuditee.trigger('change.select2');
                },
                error: function() {
                    console.log('{{ __('common.er_fet_emp') }}');
                }
            });
        }
        $(document).ready(function() {
            // Initialize all rows
            $('.department-select').each(function() {
                var index = $(this).closest('.audit-row').data('index');
                var deptId = $(this).val();
                if (deptId) getEmployee(deptId, index);
            });
            // Department change
            $(document).on('change', '.department-select', function() {

    let deptId = $(this).val();
    let $row = $(this).closest('.audit-row');

    let auditorId = $row.find('.auditor-select').attr('id');
    let index = auditorId.split('_')[1];

    if(deptId){
        getEmployee(deptId, index);
    }

});
            // Auditor -> Lead Auditor
            $(document).on('change', '.auditor-select', function() {
                let index = $(this).closest('.audit-row').data('index');
                let $leadAuditor = $('#lead_auditor_' + index);
                $leadAuditor.empty().append('<option value="">{{ __('audit.select_lead_auditor') }}</option>');
                $(this).find('option:selected').each(function() {
                    let val = $(this).val();
                    let text = $(this).text();
                    if (val) {
                        $leadAuditor.append(`<option value="${val}">${text}</option>`);
                    }
                });
            });
            // Auditee -> Lead Auditee
            $(document).on('change', '.auditee-select', function() {
                let index = $(this).closest('.audit-row').data('index');
                let $leadAuditee = $('#lead_auditee_' + index);
                $leadAuditee.empty().append('<option value="">{{ __('audit.select_lead_auditee') }}</option>');
                $(this).find('option:selected').each(function() {
                    let val = $(this).val();
                    let text = $(this).text();
                    if (val) {
                        $leadAuditee.append(`<option value="${val}">${text}</option>`);
                    }
                });
            });
        });
        document.addEventListener('DOMContentLoaded', function() {
            document.querySelectorAll('[name^="auditplans["][name$="[start_date]"]').forEach(function(
                startDateInput) {
                startDateInput.addEventListener('change', function() {
                    const nameMatch = this.name.match(/\d+/);
                    if (!nameMatch) return;
                    const index = nameMatch[0];
                    const endDateInput = document.querySelector(
                        `[name="auditplans[${index}][end_date]"]`);
                    if (!endDateInput) return;
                    const startDate = new Date(this.value);
                    if (!isNaN(startDate)) {
                        startDate.setDate(startDate.getDate() + 1);
                        const minEndDate = startDate.toISOString().split('T')[0];
                        endDateInput.setAttribute('min', minEndDate);
                        if (new Date(endDateInput.value) < new Date(minEndDate)) {
                            endDateInput.value = '';
                        }
                    }
                });
            });
        });
        $('.clockpicker').clockpicker({
            autoclose: true
        });
        $(document).ready(function() {
            $.validator.addMethod("greaterThanStart", function(value, element, param) {
                let startDate = $(param).val();
                if (!value || !startDate) return true;
                return new Date(value) > new Date(startDate);
            }, "{{ __('audit.end_date_after_start') }}");
            const baseConfig = {
                ignore: [],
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
                    form.submit();
                }
            };

            function initializeValidation(isDraft) {
                if ($('#auditadd').data('validator')) {
                    $('#auditadd').validate().destroy();
                    $('#auditadd').off('.validate');
                }
                const rules = {
                    cont_company: {
                        required: true
                    },
                    cont_unit: {
                        required: true
                    },
                    cont_location: {
                        required: true
                    }
                };
                const messages = {
                    cont_company: "{{ __('audit.select_company_required') }}",
                    cont_unit: "{{ __('audit.select_unit_required') }}",
                    cont_location: "{{ __('audit.select_location_required') }}"
                };
                if (!isDraft) {
                    rules["audit_type"] = {
                        required: true
                    };
                    rules["standards"] = {
                        required: true
                    };
                    messages["audit_type"] = "{{ __('audit.select_audit_type_required') }}";
                    messages["standards"] = "{{ __('audit.enter_standards_required') }}";
                    $('[name^="auditplans"]').each(function() {
                        const name = $(this).attr('name');
                        if (name.includes('[department]')) {
                            rules[name] = {
                                required: true
                            };
                            messages[name] = "{{ __('audit.select_department_required') }}";
                        } else if (name.includes('[start_date]')) {
                            rules[name] = {
                                required: true
                            };
                            messages[name] = "{{ __('audit.enter_start_date_required') }}";
                        } else if (name.includes('[end_date]')) {
                            rules[name] = {
                                required: true
                            };
                            messages[name] = "{{ __('audit.enter_end_date_required') }}";
                        } else if (name.includes('[auditor]')) {
                            rules[name] = {
                                required: true
                            };
                            messages[name] = "{{ __('audit.select_auditor_required') }}";
                        } else if (name.includes('[lead_auditor]')) {
                            rules[name] = {
                                required: true
                            };
                            messages[name] = "{{ __('audit.select_lead_auditor_required') }}";
                        } else if (name.includes('[auditee]')) {
                            rules[name] = {
                                required: true
                            };
                            messages[name] = "{{ __('audit.select_auditee_required') }}";
                        } else if (name.includes('[lead_auditee]')) {
                            rules[name] = {
                                required: true
                            };
                            messages[name] = "{{ __('audit.select_lead_auditee_required') }}";
                        }
                    });
                }
                $('#auditadd').validate({
                    ...baseConfig,
                    ignore: [],
                    rules: rules,
                    messages: messages,
                    errorElement: 'div',
                    errorClass: 'invalid-feedback',
                    highlight: function(element) {
                        $(element).addClass('is-invalid');
                    },
                    unhighlight: function(element) {
                        $(element).removeClass('is-invalid');
                    },
                    errorPlacement: function(error, element) {
                        if (element.hasClass('select2-hidden-accessible')) {
                            error.insertAfter(element.next('span.select2'));
                        } else {
                            error.insertAfter(element);
                        }
                    }
                });
            }
            initializeValidation(false);

            $(document).off("click", ".submit-buttons");

            $(document).on("click", ".submit-buttons", function(e) {

                e.preventDefault();

                let btn = $(this);

                clearValidationErrors();

                let isDraft = btn.val() == "0";

                if (isDraft) {
                    initializeValidation(true);
                     let action_value = $("#action_type").val(0);
                } else {
                    initializeValidation(false);
                    let action_value = $("#action_type").val(1);
                }

                if (!$("#auditadd").valid()) {
                    return;
                }

                Swal.fire({
                    title: "{{ __('common.are_you_sure') }}",
                    text: isDraft ? "{{ __('audit.save_as_draft') }}" : "{{ __('audit.submit_confirm') }}",
                    icon: "question",
                    showCancelButton: true,
                    confirmButtonColor: '#0cac1a',
                    cancelButtonColor: '#d33',
                    confirmButtonText: '{{ __('common.yes') }}',
                    cancelButtonText: '{{ __('common.no') }}'
                }).then((result) => {

                    if (result.isConfirmed) {

                        $("#action_type").val(action_value);

                        $("#auditadd")[0].submit();
                    }
                });
            });

            function clearValidationErrors() {
                $('.invalid-feedback').remove();
                $('.is-invalid').removeClass('is-invalid');
            }
        });
        $('.select2').select2();
        $(document).ready(function() {
            $('.clockpicker').clockpicker({
                autoclose: true
            });
            $('.select2').select2();
            let rowIndex = {{ count($audit_report_data) }};
            $(document).on('click', '.addMorcerti', function(e) {
                e.preventDefault();

                let unitId = $('#cont_unit').val();

                if (!unitId) {
                    alert('{{ __('audit.please_select_unit_first') }}');
                    return;
                }

                $.get("{{ admin_url('department/ajax-list') }}/" + unitId + "/0", function(data) {

                    let deptOptions = '<option value="">{{ __('common.select_dept') }}</option>';

                    $.each(data, function(i, row) {
                        deptOptions += `<option value="${row.id}">${row.name}</option>`;
                    });

                    let newRow = `
            <div class="row audit-row audit-operation-group" data-index="${rowIndex}">
                <hr>

                <div>
                    <a href="javascript:void(0);"
                        class="remove-addmore btn-outline-danger float-end mr-2 shadow-sm d-flex align-items-center justify-content-center"
                        style="border-radius: 2px; padding: 5px 10px; cursor: pointer;">
                        <i class="fa fa-minus"></i>
                    </a>

                    <span
                        class="btn-outline-primary float-end mr-2 addMorcerti shadow-sm d-flex align-items-center justify-content-center"
                        style="border-radius: 2px; padding: 5px 10px; cursor: pointer;">
                        <i class="fa fa-plus"></i>
                    </span>
                </div>
                <div class="col-md-4 mb-2 add-more-count">
                    <div class="form-group form-input">
                        <label class="form-label require">{{ __('common.dept_name') }}</label>
                        <select name="auditplans[${rowIndex}][department]"
                                class="form-control select2 department-select">
                            ${deptOptions}
                        </select>
                    </div>
                </div>

                <div class="col-md-4 mb-2">
                    <label class="form-label require">{{ __('common.start_date') }}</label>
                    <input type="date" class="form-control cert_start_date"
                        name="auditplans[${rowIndex}][start_date]">
                </div>

                <div class="col-md-4 mb-2">
                    <label class="form-label require">{{ __('common.end_date') }}</label>
                    <input type="date" class="form-control cert_end_date"
                        name="auditplans[${rowIndex}][end_date]">
                </div>

                <div class="col-md-4 mb-2">
                    <div class="form-group clockpicker" data-autoclose="true">
                        <label class="form-label">{{ __('audit.time') }}</label>
                        <input type="text" class="form-control"
                        name="auditplans[${rowIndex}][time]">
                    </div>
                </div>

                <div class="col-md-4 mb-2">
                    <label class="form-label require">{{ __('audit.auditor') }}</label>
                    <select name="auditplans[${rowIndex}][auditor][]"
        id="auditor_${rowIndex}"
        class="form-control select2 auditor-select"
        multiple></select>
                </div>

                <div class="col-md-4 mb-2">
                    <label class="form-label require">{{ __('audit.lead_auditor') }}</label>
                    <select name="auditplans[${rowIndex}][lead_auditor]"
        id="lead_auditor_${rowIndex}"
        class="form-control select2 lead-auditor-select">
                        <option value="">{{ __('audit.select_lead_auditor') }}</option>
                    </select>
                </div>

                <div class="col-md-4 mb-2">
                    <label class="form-label require">{{ __('audit.auditee') }}</label>
                    <select name="auditplans[${rowIndex}][auditee][]"
        id="auditee_${rowIndex}"
        class="form-control select2 auditee-select"
        multiple></select>
                </div>

                <div class="col-md-4 mb-2">
                    <label class="form-label require">{{ __('audit.lead_auditee') }}</label>
                    <select name="auditplans[${rowIndex}][lead_auditee]"
        id="lead_auditee_${rowIndex}"
        class="form-control select2 lead-auditee-select">
                        <option value="">{{ __('audit.select_lead_auditee') }}</option>
                    </select>
                </div>

                <div class="col-md-12">
                    <label>{{ __('audit.comment') }}</label>
                    <textarea class="form-control"
                        name="auditplans[${rowIndex}][comment]"></textarea>
                </div>

            </div>`;

                    $('#audit-operation-container').append(newRow);

                    $('.select2').select2();
                    $('.clockpicker').clockpicker('remove');
                    $('.clockpicker').clockpicker({
                        autoclose: true
                    });

                    rowIndex++;

                });
            });
            $(document).on('change', '.department-select', function() {
                var deptId = $(this).val();
                var $group = $(this).closest('.audit-operation-group');
                var $auditor = $group.find('.auditor-select');
                var $auditee = $group.find('.auditee-select');
                var $leadAuditor = $group.find('.lead-auditor-select');
                var $leadAuditee = $group.find('.lead-auditee-select');
                $leadAuditor.empty().append('<option value="">{{ __('audit.select_lead_auditor') }}</option>');
                $leadAuditee.empty().append('<option value="">{{ __('audit.select_lead_auditee') }}</option>');
                if (!deptId) return;
                $.ajax({
                    type: 'GET',
                    url: "{{ route('project_management.getmultemp') }}",
                    data: {
                        empIds: deptId,
                        _token: '{{ csrf_token() }}'
                    },
                    success: function(response) {

                        $auditor.empty();
                        $auditee.empty();
                        $leadAuditor.empty().append(
                            '<option value="">{{ __('audit.select_lead_auditor') }}</option>');
                        $leadAuditee.empty().append(
                            '<option value="">{{ __('audit.select_lead_auditee') }}</option>');

                        $.each(response.result, function(i, emp) {
                            $auditor.append(
                                `<option value="${emp.user_id}">${emp.emp_name}</option>`
                            );
                            $auditee.append(
                                `<option value="${emp.user_id}">${emp.emp_name}</option>`
                            );
                        });

                    }
                });
            });
            $(document).on('change', '.auditor-select', function() {
                var $group = $(this).closest('.audit-operation-group');
                var $leadAuditor = $group.find('.lead-auditor-select');
                $leadAuditor.empty().append('<option value="">{{ __('audit.select_lead_auditor') }}</option>');
                $(this).find('option:selected').each(function() {
                    $leadAuditor.append(
                        `<option value="${$(this).val()}">${$(this).text()}</option>`);
                });
            });
            $(document).on('change', '.auditee-select', function() {
                var $group = $(this).closest('.audit-operation-group');
                var $leadAuditee = $group.find('.lead-auditee-select');
                $leadAuditee.empty().append('<option value="">{{ __('audit.select_lead_auditee') }}</option>');
                $(this).find('option:selected').each(function() {
                    $leadAuditee.append(
                        `<option value="${$(this).val()}">${$(this).text()}</option>`);
                });
            });
            $(document).on('click', '.remove-addmore', function(e) {
                e.preventDefault();
                $(this).closest('.audit-row').remove();;
            });
        });
        $(document).on('click', '.recordDelete', function() {
            var deleteBtn = $(this);
            var id = deleteBtn.data('id');
            var isEmptyRowPresent = false;
            $(".audit-row").each(function() {
                var skillInput = $(this).find(".skill-input");
                if (skillInput.length && skillInput.val().trim() === "") {
                    isEmptyRowPresent = true;
                    return false;
                }
            });
            if (isEmptyRowPresent) {
                Swal.fire({
                    icon: "warning",
                    title: "{{ __('audit.warning_title') }}",
                    text: "{{ __('audit.delete_row_warning') }}",
                    confirmButtonText: "{{ __('common.ok') }}",
                    confirmButtonColor: "#007bff"
                });
                return;
            }
            if ($('.audit-row').length <= 1) {
                Swal.fire({
                    icon: "warning",
                    title: "{{ __('audit.warning_title') }}",
                    text: "{{ __('audit.at_least_one_record') }}",
                    confirmButtonText: "{{ __('common.ok') }}",
                    confirmButtonColor: "#007bff"
                });
                return;
            }
            Swal.fire({
                title: "{{ __('common.are_you_sure') }}",
                text: "{{ __('audit.you_want_to_delete') }}",
                icon: "warning",
                showCancelButton: true,
                confirmButtonText: "{{ __('common.yes') }}",
                cancelButtonText: "{{ __('common.no') }}",
                confirmButtonColor: "#28a745",
                cancelButtonColor: "#dc3545"
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        url: "{{ admin_url('audit/deleteone') }}",
                        type: "POST",
                        headers: {
                            "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content")
                        },
                        data: {
                            id: id
                        },
                        success: function(response) {
                            Swal.fire({
                                title: "{{ __('audit.success_title') }}",
                                text: "{{ __('audit.audit_deleted_success') }}",
                                icon: "success",
                                confirmButtonText: "{{ __('common.ok') }}",
                                confirmButtonColor: "#007bff"
                            }).then(() => {
                                deleteBtn.closest('.audit-row').remove();
                            });
                        },
                        error: function(data) {
                            Swal.fire({
                                icon: "error",
                                title: "{{ __('common.error') }}",
                                text: "{{ __('common.message_error') }}",
                                confirmButtonText: "{{ __('common.ok') }}"
                            });
                        }
                    });
                }
            });
        });

        function applyDateMin($row) {
            let $startDateInput = $row.find('.cert_start_date');
            let $endDateInput = $row.find('.cert_end_date');
            let startDate = new Date($startDateInput.val());
            if (!isNaN(startDate)) {
                startDate.setDate(startDate.getDate() + 1);
                let nextDay = startDate.toISOString().split('T')[0];
                $endDateInput.attr('min', nextDay);
                if ($endDateInput.val() && $endDateInput.val() < nextDay) {
                    $endDateInput.val('');
                }
            }
        }
        $(document).ready(function() {
            $('.audit-row').each(function() {
                applyDateMin($(this));
            });
            $(document).on('change', '.cert_start_date', function() {
                applyDateMin($(this).closest('.audit-row'));
            });
        });

        function bindDateValidationForRow($row) {
            let $startDateInput = $row.find('.cert_start_date');
            let $endDateInput = $row.find('.cert_end_date');
            $startDateInput.on('change', function() {
                let startDate = new Date($startDateInput.val());
                if (!isNaN(startDate)) {
                    startDate.setDate(startDate.getDate() + 1);
                    let nextDay = startDate.toISOString().split('T')[0];
                    $endDateInput.attr('min', nextDay);
                    if ($endDateInput.val() && $endDateInput.val() < nextDay) {
                        $endDateInput.val('');
                    }
                }
            });
        }
        $(document).ready(function() {
            $(document).on('click', '.addMorcerti', function() {
                setTimeout(function() {
                    let $newRow = $('.audit-operation-group').last();
                    bindDateValidationForRow($newRow);
                }, 200);
            });
        });
    </script>
@endpush
