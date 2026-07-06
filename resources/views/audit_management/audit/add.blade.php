@extends('admin.layouts.layout')
@section('title', __('audit.audit_plan_add'))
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
                            <li class="breadcrumb-item active" aria-current="page">{{ __('audit.audit_plan_add') }}</li>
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
                                            <h5 class="card-title">{{ __('audit.add_audit_plan') }}</h5>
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
                                            <form method="POST" id="auditadd" action="{{ admin_url('audit/add/submit') }}"
                                                enctype="multipart/form-data">
                                                @csrf
                                                <div class="row">
                                                    <div>
                                                        <div class="row g-3 border rounded m-2 p-2 pb-4">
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
                                                                        @foreach ($companyList as $company)
                                                                            <option value="{{ encryptId($company->id) }}">
                                                                                {{ $company->company_name }}</option>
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
                                                                        <option value="{{ encryptId($type->audit_id) }}">
                                                                            {{ $type->audit_type }}</option>
                                                                    @endforeach
                                                                </select>
                                                                <span class="text-danger audit_type_error"
                                                                    style="font-size: 12px;"></span>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-4">
                                                            <div class="form-group form-input">
                                                                <label class="form-label require">{{ __('audit.standards') }}</label>
                                                                <input type="text" name="standards" id='standards'
                                                                    class="form-control" placeholder="{{ __('audit.enter_standards') }}">
                                                                <span class="text-danger standards_error"
                                                                    style="font-size: 12px;"></span>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-12">
                                                            <div class="form-group form-input">
                                                                <label class="form-label">{{ __('audit.scope') }}</label>
                                                                <textarea name="scope" id="scope" ckedit="ckeditor"></textarea>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-12">
                                                            <div class="form-group form-input">
                                                                <label class="form-label">{{ __('audit.objective') }}</label>
                                                                <textarea name="objective" id="objective" ckedit="ckeditor"></textarea>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-12">
                                                            <div class="form-group form-input">
                                                                <label class="form-label">{{ __('audit.criteria') }}</label>
                                                                <textarea name="criteria" id="criteria" ckedit="ckeditor"></textarea>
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
                                                        <div class="col-md-4 add-more-count">
                                                            <div class="form-group form-input">
                                                                <label
                                                                    class="form-label require">{{ __('common.dept_name') }}</label>
                                                                <select name="auditplans[0][department]" id="cont_dept"
                                                                    class=" form-control select2" style="width: 100%">
                                                                    <option value="">{{ __('common.select_dept') }}
                                                                    </option>
                                                                </select>
                                                                <span class="text-danger cont_dept_error"
                                                                    style="font-size: 12px;"></span>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-4">
                                                            <div class="form-group form-input">
                                                                <label
                                                                    class="form-label require">{{ __('common.start_date') }}</label>
                                                                <input type="date" id="cert_start_date"
                                                                    name="auditplans[0][start_date]" class="form-control">
                                                                <span class="text-danger cert_start_date_error"
                                                                    style="font-size: 12px;"></span>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-4">
                                                            <div class="form-group form-input">
                                                                <label
                                                                    class="form-label require">{{ __('common.end_date') }}</label>
                                                                <input type="date" id="cert_end_date"
                                                                    name="auditplans[0][end_date]" class="form-control">
                                                                <span class="text-danger cert_end_date_error"
                                                                    style="font-size: 12px;"></span>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-4">
                                                            <div class="form-group clockpicker" data-autoclose="true">
                                                                <label class="form-label">{{ __('audit.time') }}</label>
                                                                <input type="text" class="form-control"
                                                                    name="auditplans[0][time]">
                                                                <span class="text-danger cert_end_date_error"
                                                                    style="font-size: 12px;"></span>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-4">
                                                            <div class="form-group form-input">
                                                                <label class="form-label require">{{ __('audit.auditor') }}</label>
                                                                <select name="auditplans[0][auditor][]" id="auditor"
                                                                    class="form-control select2" multiple
                                                                    style="width: 100%">
                                                                </select>
                                                                <span class="text-danger auditor_error"
                                                                    style="font-size: 12px;"></span>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-4">
                                                            <div class="form-group form-input">
                                                                <label class="form-label require">{{ __('audit.lead_auditor') }}</label>
                                                                <select name="auditplans[0][lead_auditor]"
                                                                    id="lead_auditor" class=" form-control select2"
                                                                    style="width: 100%">
                                                                    <option value="">{{ __('audit.select_lead_auditor') }}</option>
                                                                </select>
                                                                <span class="text-danger lead_auditor_error"
                                                                    style="font-size: 12px;"></span>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-4">
                                                            <div class="form-group form-input">
                                                                <label class="form-label require">{{ __('audit.auditee') }}</label>
                                                                <select name="auditplans[0][auditee][]" id="auditee"
                                                                    class="form-control select2" multiple
                                                                    style="width: 100%">
                                                                </select>
                                                                <span class="text-danger auditee_error"
                                                                    style="font-size: 12px;"></span>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-4">
                                                            <div class="form-group form-input">
                                                                <label class="form-label require">{{ __('audit.lead_auditee') }}</label>
                                                                <select name="auditplans[0][lead_auditee]"
                                                                    id="lead_auditee" class=" form-control select2"
                                                                    style="width: 100%">
                                                                    <option value="">{{ __('audit.select_lead_auditee') }}</option>
                                                                </select>
                                                                <span class="text-danger lead_auditee_error"
                                                                    style="font-size: 12px;"></span>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-12 m-b-5">
                                                            <label>{{ __('audit.comment') }}</label>
                                                            <textarea cols="5" rows="2" class="form-control comment" name="auditplans[0][comment]" id="comment"></textarea>
                                                        </div>
                                                    </div>
                                                </div>
                                                <hr>
                                                <div class="submit-button text-center">
                                                    <input type="hidden" name="action_type" id="action_type"
                                                        value="1">
                                                   <x-button-submit class="submit submit-buttons" value="1"></x-button-submit>
                                                    <button type="button" id="drafted" value="0" class="btn btn-info submit-buttons">{{ __('common.draft') }}</button>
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
        $(document).on('change', '#cont_company', function() {
            var companyId = $(this).val();
            clearDepartments();
            clearEmployees();
            if (companyId) {
                $.ajax({
                    url: "{{ admin_url('location/ajax-list') }}/" + companyId + "/0",
                    type: 'GET',
                    dataType: 'json',
                    success: function(data) {
                        $('#cont_location').empty().append('<option value="">{{ __('common.select_loc') }}</option>');
                        $.each(data, function(key, value) {
                            $('#cont_location').append('<option value="' + value.id + '">' +
                                value
                                .name + '</option>');
                        });
                        $('#cont_location').trigger('change.');
                    },
                    error: function(xhr) {
                        alert('{{ __('common.er_fet_loc') }}');
                    }
                });
            } else {
                $('#cont_location').empty().append('<option value="">{{ __('common.select_loc') }}</option>');
                $('#cont_location').trigger('change.');
            }
        });
        $(document).on('change', '#cont_location', function() {
            var locationId = $(this).val();
            clearDepartments();
            clearEmployees()
            if (locationId) {
                $.ajax({
                    url: "{{ admin_url('unit/ajax-list') }}/" + locationId + "/0",
                    type: 'GET',
                    dataType: 'json',
                    success: function(data) {
                        $('#cont_unit').empty().append('<option value="">{{ __('common.select_unit') }}</option>');
                        $.each(data, function(key, value) {
                            $('#cont_unit').append('<option value="' + value.id + '">' + value
                                .name + '</option>');
                        });
                        $('#cont_unit').trigger('change.');
                    },
                    error: function(xhr) {
                        alert('{{ __('common.er_fet_unit') }}');
                    }
                });
            } else {
                $('#cont_unit').empty().append('<option value="">{{ __('common.select_unit') }}</option>');
                $('#cont_unit').trigger('change.');
            }
        });
        $(document).on('change', '#cont_unit', function() {

            var unitId = $(this).val();

            clearDepartments();
            clearEmployees();

            if (!unitId) return;

            $.ajax({
                url: "{{ admin_url('department/ajax-list') }}/" + unitId + "/0",
                type: 'GET',
                dataType: 'json',

                success: function(data) {

                    let options = '<option value="">{{ __('common.select_dept') }}</option>';

                    $.each(data, function(key, value) {
                        options += `<option value="${value.id}">${value.name}</option>`;
                    });

                    // ✅ FIRST ROW
                    $('#cont_dept').html(options).trigger('change');

                    // ✅ ALL ADD-MORE ROWS
                    $('.cont-dept').each(function () {
                        $(this).html(options).trigger('change');
                    });

                },

                error: function() {
                    alert('{{ __('common.er_fet_dep') }}');
                }
            });

        });
        $('#cont_dept').on('change', function() {
            var selected = $(this).val();
            getEmployee(selected);
        });

        function getEmployee(deptIds) {
            var url = "{{ route('project_management.getmultemp') }}";

            $.ajax({
                type: 'GET',
                url: url,
                data: {
                    empIds: deptIds,
                    _token: '{{ csrf_token() }}'
                },
                traditional: true,
                success: function(response) {

                    var $auditorSelect = $('#auditor');
                    var $auditeeSelect = $('#auditee');

                    $auditorSelect.empty();

                    $.each(response.result, function(index, employee) {
                        $auditorSelect.append($('<option>', {
                            value: employee.user_id,
                            text: employee.emp_name
                        }));
                    });

                    var $auditeeSelect = $('#auditee');

                    $.each(response.result, function(index, employee) {
                        $auditeeSelect.append($('<option>', {
                            value: employee.user_id,
                            text: employee.emp_name
                        }));
                    });

                    $auditorSelect.trigger('change');
                    $auditeeSelect.trigger('change');
                },
                error: function() {
                    console.log("{{ __('common.er_fet_emp') }}");
                }
            });
        }

        document.addEventListener('DOMContentLoaded', function() {
            const startDateInput = document.getElementById('cert_start_date');
            const endDateInput = document.getElementById('cert_end_date');
            startDateInput.addEventListener('change', function() {
                const startDate = new Date(startDateInput.value);
                if (!isNaN(startDate)) {
                    startDate.setDate(startDate.getDate() + 1);
                    const nextDay = startDate.toISOString().split('T')[0];
                    endDateInput.setAttribute('min', nextDay);
                }
            });
        });
        $('.clockpicker').clockpicker({
            autoclose: true
        });
        $(document).ready(function() {
            $('#auditor').on('change', function() {
                let selectedOptions = $(this).find('option:selected');
                let $leadAuditor = $('#lead_auditor');
                $leadAuditor.empty().append('<option value="">{{ __('audit.select_lead_auditor') }}</option>');
                selectedOptions.each(function() {
                    let val = $(this).val();
                    let text = $(this).data('name') || $(this).text();
                    if (val) {
                        $leadAuditor.append(`<option value="${val}">${text}</option>`);
                    }
                });
            });
            $('#auditee').on('change', function() {
                let selectedOptions = $(this).find('option:selected');
                let $leadAuditee = $('#lead_auditee');
                $leadAuditee.empty().append('<option value="">{{ __('audit.select_lead_auditee') }}</option>');
                selectedOptions.each(function() {
                    let val = $(this).val();
                    let text = $(this).data('name') || $(this).text();
                    if (val) {
                        $leadAuditee.append(`<option value="${val}">${text}</option>`);
                    }
                });
            });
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
                        required: true,
                        minlength: 3,
                        maxlength: 50,
                        normalizer: function(value) {
                            return $.trim(value);
                        }

                    };
                    messages["audit_type"] = "{{ __('audit.select_audit_type_required') }}";
                    messages["standards"] = {
                        required: "{{ __('audit.enter_standards_required') }}",
                        minlength: "{{ __('audit.standards_min_length') }}",
                        maxlength: "{{ __('audit.standards_max_length') }}"
                    };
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

        function clearEmployees() {

            // FIRST ROW
            $('#auditor').empty().trigger('change');
            $('#auditee').empty().trigger('change');

            $('#lead_auditor').empty().append('<option value="">{{ __('audit.select_lead_auditor') }}</option>');
            $('#lead_auditee').empty().append('<option value="">{{ __('audit.select_lead_auditee') }}</option>');

            // ADD MORE ROWS
            $('.auditor-select').each(function () {
                $(this).empty().trigger('change');
            });

            $('.auditee-select').each(function () {
                $(this).empty().trigger('change');
            });

            $('.lead-auditor-select').each(function () {
                $(this).empty().append('<option value="">{{ __('audit.select_lead_auditor') }}</option>');
            });

            $('.lead-auditee-select').each(function () {
                $(this).empty().append('<option value="">{{ __('audit.select_lead_auditee') }}</option>');
            });

        }
        function clearDepartments() {

            // for add-more rows
            $('.cont-dept').each(function () {
                $(this).empty().append('<option value="">{{ __('common.select_dept') }}</option>');
            });

            // for first row
            $('#cont_dept').empty().append('<option value="">{{ __('common.select_dept') }}</option>');
        }
        $(document).ready(function() {
            $('.clockpicker').clockpicker({
                autoclose: true
            });
            $('.select2').select2();
            $(document).on('click', '.addMorcerti', function(e) {

                e.preventDefault();

                let unitId = $('#cont_unit').val();

                if (!unitId) {
                    Swal.fire({
                        icon: 'warning',
                        title: '{{ __('audit.unit_required') }}',
                        text: '{{ __('audit.please_select_unit_first') }}',
                        confirmButtonText: '{{ __('common.ok') }}'
                    });
                    return;
                }

                let i = $('#audit-operation-container .audit-operation-group').length + 1;

                $.ajax({
                    url: "{{ admin_url('department/ajax-list') }}/" + unitId + "/0",
                    type: 'GET',
                    dataType: 'json',

                    success: function(data) {

                        let departmentOptions = '<option value="">{{ __('common.select_dept') }}</option>';

                        $.each(data, function(key, value) {
                            departmentOptions += '<option value="' + value.id + '">' +
                                value.name + '</option>';
                        });

                        let newFields = `
            <div class="audit-operation-group">
            <div class="row mt-2 competency-row">

            <hr>

            <div>
                <a href="javascript:void(0);"
                class="remove-addmore btn-outline-danger float-end mr-2 shadow-sm"
                style="padding:5px 10px;">
                <i class="fa fa-minus"></i>
                </a>

                <span class="btn-outline-primary float-end mr-2 addMorcerti shadow-sm"
                style="padding:5px 10px;">
                <i class="fa fa-plus"></i>
                </span>
            </div>

            <div class="col-md-4 mb-2 add-more-count">
            <div class="form-group form-input">
            <label class="form-label require">{{ __('common.dept_name') }}</label>
            <select name="auditplans[${i}][department]"
            class="form-control select2 cont-dept"
            style="width:100%">

            ${departmentOptions}

            </select>

            </div>
            </div>

            <div class="col-md-4 mb-2">
            <div class="form-group form-input">
            <label class="form-label require">{{ __('common.start_date') }}</label>

            <input type="date"
            class="form-control cert_start_date"
            name="auditplans[${i}][start_date]">
            </div>
            </div>

            <div class="col-md-4 mb-2">
            <div class="form-group form-input">
            <label class="form-label require">{{ __('common.end_date') }}</label>

            <input type="date"
            class="form-control cert_end_date"
            name="auditplans[${i}][end_date]">
            </div>
            </div>

            <div class="col-md-4 mb-2">
            <div class="form-group clockpicker">

            <label class="form-label">{{ __('audit.time') }}</label>

            <input type="text"
            class="form-control"
            name="auditplans[${i}][time]">

            </div>
            </div>

            <div class="col-md-4 mb-2">
            <div class="form-group form-input">

            <label class="form-label require">{{ __('audit.auditor') }}</label>

            <select name="auditplans[${i}][auditor][]"
            class="form-control select2 auditor-select"
            multiple style="width:100%"></select>

            </div>
            </div>

            <div class="col-md-4 mb-2">
            <div class="form-group form-input">

            <label class="form-label require">{{ __('audit.lead_auditor') }}</label>

            <select name="auditplans[${i}][lead_auditor]"
            class="form-control select2 lead-auditor-select"
            style="width:100%">

            <option value="">{{ __('audit.select_lead_auditor') }}</option>

            </select>

            </div>
            </div>

            <div class="col-md-4 mb-2">
            <div class="form-group form-input">

            <label class="form-label require">{{ __('audit.auditee') }}</label>

            <select name="auditplans[${i}][auditee][]"
            class="form-control select2 auditee-select"
            multiple style="width:100%">

            </select>

            </div>
            </div>

            <div class="col-md-4 mb-2">
            <div class="form-group form-input">

            <label class="form-label require">{{ __('audit.lead_auditee') }}</label>

            <select name="auditplans[${i}][lead_auditee]"
            class="form-control select2 lead-auditee-select"
            style="width:100%">

            <option value="">{{ __('audit.select_lead_auditee') }}</option>

            </select>

            </div>
            </div>

            <div class="col-md-12">
            <label>{{ __('audit.comment') }}</label>

            <textarea
            class="form-control"
            name="auditplans[${i}][comment]"></textarea>

            </div>

            </div>
            </div>
            `;

                        $('#audit-operation-container').append(newFields);

                        $('.select2').select2();

                        $('.clockpicker').clockpicker({
                            autoclose: true
                        });

                    }

                });

            });

            $(document).on('change', '.cont-dept', function() {
                var deptId = $(this).val();
                var $group = $(this).closest('.audit-operation-group');

                var $auditorSelect = $group.find('.auditor-select');
                var $auditeeSelect = $group.find('.auditee-select');
                var $leadAuditorSelect = $group.find('.lead-auditor-select');
                var $leadAuditeeSelect = $group.find('.lead-auditee-select');

                // Clear all first
                $leadAuditorSelect.empty().append('<option value="">{{ __('audit.select_lead_auditor') }}</option>').trigger(
                    'change');
                $leadAuditeeSelect.empty().append('<option value="">{{ __('audit.select_lead_auditee') }}</option>').trigger(
                    'change');

                if (!deptId) return;

                // Fetch employees for selected department
                $.ajax({
                    type: 'GET',
                    url: "{{ route('project_management.getmultemp') }}",
                    data: {
                        empIds: deptId,
                        _token: '{{ csrf_token() }}'
                    },
                    success: function(response) {

                        // CLEAR OLD EMPLOYEES
                        $auditorSelect.empty().trigger('change');
                        $auditeeSelect.empty().trigger('change');

                        // ADD DEFAULT OPTION (optional)
                        $auditeeSelect.append('<option value="">{{ __('audit.select_auditee') }}</option>');

                        // Populate Auditor
                        $.each(response.result, function(index, employee) {
                            $auditorSelect.append($('<option>', {
                                value: employee.user_id,
                                text: employee.emp_name
                            }));
                        });

                        // Populate Auditee
                        $.each(response.result, function(index, employee) {
                            $auditeeSelect.append($('<option>', {
                                value: employee.user_id,
                                text: employee.emp_name
                            }));
                        });

                        $auditorSelect.trigger('change');
                        $auditeeSelect.trigger('change');
                    },
                    error: function() {
                        console.log("{{ __('common.er_fet_emp') }}");
                    }
                });
            });

            $(document).on('change', '.auditor-select', function() {
                var $group = $(this).closest('.audit-operation-group');
                var $leadAuditorSelect = $group.find('.lead-auditor-select');

                // Reset Lead Auditor
                $leadAuditorSelect.empty().append('<option value="">{{ __('audit.select_lead_auditor') }}</option>');

                // Populate only from selected Auditor(s)
                var selectedAuditors = $(this).val() || [];
                if (selectedAuditors.length === 0) return;

                $(this).find('option:selected').each(function() {
                    $leadAuditorSelect.append($('<option>', {
                        value: $(this).val(),
                        text: $(this).text()
                    }));
                });
            });

            $(document).on('change', '.auditee-select', function() {
                var $group = $(this).closest('.audit-operation-group');
                var $leadAuditeeSelect = $group.find('.lead-auditee-select');

                // Reset Lead Auditee
                $leadAuditeeSelect.empty().append('<option value="">{{ __('audit.select_lead_auditee') }}</option>');

                // Populate only from selected Auditee(s)
                var selectedAuditees = $(this).val() || [];
                if (selectedAuditees.length === 0) return;

                $(this).find('option:selected').each(function() {
                    $leadAuditeeSelect.append($('<option>', {
                        value: $(this).val(),
                        text: $(this).text()
                    }));
                });
            });

            $(document).on('click', '.remove-addmore', function(e) {
                e.preventDefault();
                $(this).closest('.competency-row').remove();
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
