@extends('admin.layouts.layout')
@section('title', __('hira.hira_form_add'))
@section('pageurl', admin_url('hira/list'))
@section('content')
    <style>
        .invalid-input {
            border: 1px solid red;
        }

        /* span#useeafterfix\[\]-error {
                                                                                    padding: 86px;
                                                                                } */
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

        .fa {
            color: #fff !important;
            font-size: 13px;
        }

        /* 🔑 Prevent whole page horizontal scroll */
        html,
        body {
            max-width: 100%;
            overflow-x: hidden !important;
        }

        .risk-table-wrapper {
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
        }

        .table-nowrap th,
        .table-nowrap td {
            white-space: nowrap;
        }

        #risk_table {
            min-width: 1400px;
            /* adjust if needed */
        }

        #risk_table input,
        #risk_table select {
            min-width: 150px;
        }
    </style>
    @push('style')
        <style>
            .require::after {
                content: ' *';
                color: red;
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
                            <li class="breadcrumb-item" aria-current="page">{{ __('hira.hira_breadcrumb') }}</li>
                            <li class="breadcrumb-item" aria-current="page">{{ __('hira.hira_form') }}</li>
                            <li class="breadcrumb-item active" aria-current="page">{{ __('hira.hira_form_add') }}</li>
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
                                            <h5 class="card-title">{{ __('hira.hira_form_add') }}</h5>
                                        </div>
                                        <div class="ms-auto">
                                            <x-button-back href="{{ admin_url('hira/list') }}"></x-button-back>
                                        </div>
                                    </div>
                                </div>
                                <hr />
                                <form id="hiraadd" novalidate method="POST" action="{{ admin_url('hira/add/submit') }}"
                                    autocomplete="off" enctype="multipart/form-data">
                                    @csrf
                                    <div class="p-4 border rounded">
                                        <div class="row g-3">
                                            <label for="" class="fw-bold p-2 btn-primary" style="font-size:18px;"
                                                id="card-header-box">{{ __('hira.hse_observer_details') }}</label>
                                            <div class="col-md-4 form-input">
                                                <label class="form-label">{{ __('hira.label_hse_observer') }}</label>
                                                <input type="text" readonly name="reporter" id='reporter'
                                                    class="form-control" value="{{ $username }}">
                                            </div>
                                            <div class="col-md-4 form-input" style="display:none;">
                                                <label class="form-label">{{ __('hira.label_reporter_id') }}</label>
                                                <input type="text" readonly name="reporter_id" id='reporter_id'
                                                    class="form-control" value="{{ $user_id }}">
                                            </div>
                                            <div class="col-md-4 form-input" style="display:none;">
                                                <label class="form-label">{{ __('hira.label_role_id') }}</label>
                                                <input type="text" readonly name="reporter_role_id" id='obs_reporter_id'
                                                    class="form-control" value="{{ $user->role }}">
                                            </div>
                                            <div class="col-md-4 form-input">
                                                <label class="form-label">{{ __('common.des_name') }}</label>
                                                <input type="text" readonly name="DES_NAME" id='DES_NAME'
                                                    class="form-control" value="{{ $Designation }}">
                                            </div>
                                            <div class="col-md-4 form-input" style="display:none;">
                                                <label class="form-label">{{ __('hira.label_position_id') }}</label>
                                                <input type="text" readonly name="user_desgination_id"
                                                    id='user_desgination_id' class="form-control"
                                                    value="{{ $user->designation_id }}">
                                            </div>
                                            <div class="col-md-4 form-input">
                                                <label class="form-label">{{ __('common.created_date_time') }}</label>
                                                <input type="text" readonly name="report_datetime" id='report_datetime'
                                                    class="form-control"
                                                    value="{{ Displaydatetimeformat($currentDateTime) }}">
                                            </div>
                                        </div>
                                        <div class="row g-3" style="padding-top: 50px;">
                                            <label for="" class="fw-bold p-2 btn-primary" style="font-size:18px;"
                                                id="card-header-box">{{ __('common.operating_management_details') }}</label>
                                            <div class="col-md-4 form-input">
                                                <label class="form-label require">{{ __('common.company_name') }}</label>
                                                <select name="cont_company" id="cont_company" class="form-control select2"
                                                    style="width: 100%">
                                                    <option value="">{{ __('common.select_comp') }}</option>
                                                    @foreach ($companyList as $company)
                                                        <option value="{{ encryptId($company->id) }}">
                                                            {{ $company->company_name }}</option>
                                                    @endforeach
                                                </select>
                                                <span class="text-danger cont_company_error"
                                                    style="font-size: 12px;"></span>
                                            </div>
                                            <div class="col-md-4 form-input">
                                                <label class="form-label require">{{ __('common.loc_name') }}</label>
                                                <select name="cont_location" id="cont_location"
                                                    class="form-control select2" style="width: 100%">
                                                    <option value="">{{ __('common.select_loc') }}</option>
                                                </select>
                                                <span class="text-danger cont_location_error"
                                                    style="font-size: 12px;"></span>
                                            </div>
                                            <div class="col-md-4 form-input">
                                                <label class="form-label require">{{ __('common.unit_name') }}</label>
                                                <select name="cont_unit" id="cont_unit" class="form-control select2"
                                                    style="width: 100%">
                                                    <option value="">{{ __('common.select_unit') }}</option>
                                                </select>
                                                <span class="text-danger cont_unit_error" style="font-size: 12px;"></span>
                                            </div>
                                            <div class="col-md-4 form-input">
                                                <label class="form-label require">{{ __('common.dept_name') }}</label>
                                                <select name="cont_dept" id="cont_dept" class="form-control select2"
                                                    style="width: 100%">
                                                    <option value="">{{ __('common.select_dept') }}</option>
                                                </select>
                                                <span class="text-danger cont_dept_error" style="font-size: 12px;"></span>
                                            </div>
                                            <div class="col-md-4 form-input">
                                                <label class="form-label require">{{ __('common.project_name') }}</label>
                                                <select name="fk_project_id" id="fk_project_id"
                                                    class="form-control select2" style="width: 100%">
                                                    <option value="">{{ __('common.select_proj') }}</option>
                                                    @foreach ($ProjectList as $project)
                                                        <option value="{{ encryptId($project->id) }}">
                                                            {{ $project->project_name }}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>
                                        <div class="row g-3 pt-4">
                                            <!-- Section Header -->
                                            <label for="" class="fw-bold p-2 btn-primary" style="font-size:18px;"
                                                id="card-header-box">{{ __('hira.hira_breadcrumb') }}</label>
                                            <!-- Doc No -->
                                            <div class="col-md-4 form-input">
                                                <label class="form-label require">{{ __('hira.label_doc_no') }}</label>
                                                <input type="text" name="doc_no" id="doc_no"
                                                    class="form-control">
                                                <span class="text-danger small"></span>
                                            </div>
                                            <!-- Review By -->
                                            <div class="col-md-4 form-input">
                                                <label class="form-label require">{{ __('hira.label_review_by') }}</label>
                                                <select name="review_by" id="review_by" class="form-control select2"
                                                    style="width:100%">
                                                    <option value="">{{ __('common.select_emp') }}</option>
                                                </select>
                                                <span class="text-danger review_by_error small"></span>
                                            </div>
                                            <!-- Empty column for alignment -->
                                            <div class="col-md-4"></div>
                                            <!-- Activity Details (Full Width) -->
                                            <div class="col-md-12 form-input">
                                                <label
                                                    class="form-label require">{{ __('hira.label_activity_details') }}</label>
                                                <textarea name="activity_details" id="activity_details" class="form-control" rows="3"></textarea>
                                                <span class="text-danger small"></span>
                                            </div>
                                            <!-- Issue No -->
                                            <div class="col-md-3 form-input">
                                                <label class="form-label require">{{ __('hira.label_issue_no') }}</label>
                                                <input type="text" name="issue_no" id="issue_no"
                                                    class="form-control">
                                                <span class="text-danger small"></span>
                                            </div>
                                            <!-- Issue Date -->
                                            <div class="col-md-3 form-input">
                                                <label
                                                    class="form-label require">{{ __('hira.label_issue_date') }}</label>
                                                <input type="text" name="issue_date" id="issue_date"
                                                    class="form-control">
                                                <span class="text-danger small"></span>
                                            </div>
                                            <!-- Revision No -->
                                            <div class="col-md-3 form-input">
                                                <label
                                                    class="form-label require">{{ __('hira.label_revision_no') }}</label>
                                                <input type="text" name="revision_no" id="revision_no"
                                                    class="form-control">
                                                <span class="text-danger small"></span>
                                            </div>
                                            <!-- Revision Date -->
                                            <div class="col-md-3 form-input">
                                                <label
                                                    class="form-label require">{{ __('hira.label_revision_date') }}</label>
                                                <input type="text" name="revision_date" id="revision_date"
                                                    class="form-control">
                                                <span class="text-danger small"></span>
                                            </div>
                                            <div class="table-responsive risk-table-wrapper">
                                                <table class="table table-bordered table-nowrap" id="risk_table">
                                                    <thead class="table-light">
                                                        <tr>
                                                            <th>{{ __('hira.label_hira_id') }}</th>
                                                            <th>{{ __('common.dept_name') }}</th>
                                                            <th>{{ __('hira.label_activity_details') }}</th>
                                                            <th>{{ __('hira.label_hazard') }}</th>
                                                            <th>({{ __('hira.abbr_severity') }})</th>
                                                            <th>({{ __('hira.abbr_likelihood') }})</th>
                                                            <th>({{ __('hira.abbr_risk_rate') }})</th>
                                                            <th>{{ __('hira.label_risk_level') }}</th>
                                                            <th>{{ __('hira.label_latest_action') }}</th>
                                                            <th>{{ __('hira.label_required_action') }}</th>
                                                            <th>{{ __('common.status') }}</th>
                                                            <th>{{ __('hira.label_recommendation_atar') }}</th>
                                                            <th>{{ __('hira.label_send_to_atar') }}</th>
                                                            <th>{{ __('common.action') }}</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody id="risk_body">
                                                        <!-- FIRST ROW -->
                                                        <tr id="row_0">
                                                            <td>
                                                                <input type="text" name="risk[0][hira_no]"
                                                                    class="form-control">
                                                            </td>
                                                            <td style="width:170px">
                                                                <input type="hidden" name="risk[0][department_old]"
                                                                    id="dept_old_0" value="">
                                                                <select name="risk[0][department]" id="dept_0"
                                                                    class="form-control select2 specificDepartment_Risk">
                                                                    <option value="">{{ __('common.select_dept') }}
                                                                    </option>
                                                                </select>
                                                            </td>
                                                            <td style="width:300px">
                                                                <input type="text" name="risk[0][activity]"
                                                                    class="form-control">
                                                            </td>
                                                            <td style="width:300px">
                                                                <div id="hazard_block_0">
                                                                    <div class="d-flex">
                                                                        <input type="text" name="risk[0][hazard][]"
                                                                            class="form-control me-1">
                                                                        <button type="button"
                                                                            class="btn btn-success btn-sm"
                                                                            onclick="add_hazard(0)">+</button>
                                                                    </div>
                                                                </div>
                                                            </td>
                                                            <td style="width:90px">
                                                                <select name="risk[0][severity]" id="seve_0"
                                                                    class="form-control select2"
                                                                    onchange="getriskmatrix(0)">
                                                                    @foreach ($severity as $k => $v)
                                                                        <option value="{{ $k }}">
                                                                            {{ $v }}</option>
                                                                    @endforeach
                                                                </select>
                                                            </td>
                                                            <td style="width:90px">
                                                                <select name="risk[0][likelihood]" id="likel_0"
                                                                    class="form-control select2"
                                                                    onchange="getriskmatrix(0)">
                                                                    @foreach ($likelihood as $k => $v)
                                                                        <option value="{{ $k }}">
                                                                            {{ $v }}</option>
                                                                    @endforeach
                                                                </select>
                                                            </td>
                                                            <td style="width:60px">
                                                                <input type="hidden" name="risk[0][risk_rate]"
                                                                    id="risk_val_0">
                                                                <div id="risk_val_show_0"></div>
                                                            </td>
                                                            <td style="width:60px">
                                                                <input type="hidden" name="risk[0][color_code]"
                                                                    id="color_0">
                                                                <div id="risk_clr_0" style="height:20px;"></div>
                                                            </td>
                                                            <td style="width:300px">
                                                                <div id="latest_action_block_0">
                                                                    <div class="d-flex mb-1">
                                                                        <input type="text"
                                                                            name="risk[0][latest_action][]"
                                                                            class="form-control me-1">
                                                                        <button type="button"
                                                                            class="btn btn-success btn-sm"
                                                                            onclick="add_latest_action(0)">+</button>
                                                                    </div>
                                                                </div>
                                                            </td>
                                                            <td style="width:300px">
                                                                <div id="required_action_block_0">
                                                                    <div class="d-flex mb-1">
                                                                        <input type="text"
                                                                            name="risk[0][required_action][]"
                                                                            class="form-control me-1">
                                                                        <button type="button"
                                                                            class="btn btn-success btn-sm"
                                                                            onclick="add_required_action(0)">+</button>
                                                                    </div>
                                                                </div>
                                                            </td>
                                                            <td style="width:100px">
                                                                <select name="risk[0][hazard_status]"
                                                                    class="form-control select2">
                                                                    @foreach ($statusDatas as $k => $v)
                                                                        <option value="{{ $k }}">
                                                                            {{ $v }}</option>
                                                                    @endforeach
                                                                </select>
                                                            </td>
                                                            <td style="width:220px">
                                                                <select name="risk[0][recommendation]"
                                                                    class="form-control select2 recommendation"
                                                                    data-index="0">
                                                                    @foreach ($RecoCntrlDatas as $k => $vr)
                                                                        <option value="{{ $k }}">
                                                                            {{ $vr }}</option>
                                                                    @endforeach
                                                                </select>
                                                                <input type="text" name="risk[0][rec_yes_text]"
                                                                    class="form-control mt-1 rec-yes-text" id="rec_yes_0"
                                                                    placeholder="{{ __('hira.placeholder_recommendation') }}"
                                                                    style="display:none;">
                                                            </td>
                                                            <td style="width:100px">
                                                                <select name="risk[0][status]"
                                                                    class="form-control select2">
                                                                    @foreach ($atarStatus as $k => $v)
                                                                        <option value="{{ $k }}">
                                                                            {{ $v }}</option>
                                                                    @endforeach
                                                                </select>
                                                            </td>
                                                            <td>
                                                                {{-- <button type="button" class="btn btn-danger btn-sm" onclick="remove_row(0)">X</button> --}}
                                                            </td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                            </div>
                                            <div class="text-end mt-3">
                                                <button type="button" class="btn btn-secondary"
                                                    onclick="add_more()">{{ __('hira.btn_add_row') }}</button>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row card-bottom d-flex">
                                        <div class="col-12 mt-2 mb-3 text-center">
                                            <hr>
                                            <input type="hidden" name="action_type" id="action_type" value="1">
                                            <x-button-submit></x-button-submit>
                                            <button type="button" id="drafted" attr_drft="0"
                                                class="btn btn-info submit-buttons">{{ __('common.draft') }}</button>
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
    </div>
@stop
@push('script')
    <script type="text/javascript" nonce="projectcab">
        $(document).on('change', '#cont_company', function() {
            var companyId = $(this).val();
            if (companyId) {
                $.ajax({
                    url: "{{ admin_url('location/ajax-list') }}/" + companyId + "/0",
                    type: 'GET',
                    dataType: 'json',
                    success: function(data) {
                        $('#cont_location').empty().append(
                            '<option value="">{{ __('common.select_loc') }}</option>');
                        $.each(data, function(key, value) {
                            $('#cont_location').append('<option value="' + value.id + '">' +
                                value
                                .name + '</option>');
                        });
                        $('#cont_location').trigger('change.');
                    },
                    error: function(xhr) {
                        alert(__('common.er_fet_loc'));
                    }
                });
            } else {
                $('#cont_location').empty().append('<option value="">{{ __('common.select_loc') }}</option>');
                $('#cont_location').trigger('change.');
            }
        });
        $(document).on('change', '#cont_location', function() {
            var locationId = $(this).val();
            if (locationId) {
                $.ajax({
                    url: "{{ admin_url('unit/ajax-list') }}/" + locationId + "/0",
                    type: 'GET',
                    dataType: 'json',
                    success: function(data) {
                        $('#cont_unit').empty().append(
                            '<option value="">{{ __('common.select_unit') }}</option>');
                        $.each(data, function(key, value) {
                            $('#cont_unit').append('<option value="' + value.id + '">' + value
                                .name + '</option>');
                        });
                        $('#cont_unit').trigger('change.');
                    },
                    error: function(xhr) {
                        alert(__('common.er_fet_unit'));
                    }
                });
            } else {
                $('#cont_unit').empty().append('<option value="">{{ __('common.select_unit') }}</option>');
                $('#cont_unit').trigger('change.');
            }
        });
        $(document).on('change', '#cont_unit', function() {
            var departmentId = $(this).val();
            if (departmentId) {
                $.ajax({
                    url: "{{ admin_url('department/ajax-list') }}/" + departmentId + "/0",
                    type: 'GET',
                    dataType: 'json',
                    success: function(data) {
                        $('#cont_dept').empty().append(
                            '<option value="">{{ __('common.select_dept') }}</option>');
                        $.each(data, function(key, value) {
                            $('#cont_dept').append('<option value="' + value.id + '">' +
                                value
                                .name + '</option>');
                        });
                        $('#cont_dept').trigger('change.');
                    },
                    error: function(xhr) {
                        alert(__('common.er_fet_dep'));
                    }
                });
            } else {
                $('#cont_dept').empty().append('<option value="">{{ __('common.select_dept') }}</option>');
                $('#cont_dept').trigger('change.');
            }
        });
        $(document).on('change', '#cont_company', function() {
            var cmpId = $(this).val();
            if (cmpId) {
                $.ajax({
                    url: "{{ admin_url('employee/getReviewer') }}/" + cmpId,
                    type: 'GET',
                    dataType: 'json',
                    success: function(data) {
                        $('#review_by').empty().append(
                            '<option value="">{{ __('hira.select_reviewer') }}</option>');
                        $.each(data, function(key, value) {
                            $('#review_by').append('<option value="' + value.user_id + '">' +
                                value.emp_name + '</option>');
                        });
                        $('#review_by').trigger('change.');
                    },
                    error: function(xhr) {
                        alert(__('common.er_fet_dep'));
                    }
                });
            } else {
                $('#review_by').empty().append('<option value="">{{ __('hira.select_reviewer') }}</option>');
                $('#review_by').trigger('change.');
            }
        });
        $(document).ready(function() {
            $("#issue_date, #revision_date").datepicker({
                dateFormat: "dd-mm-yy",
                changeMonth: true,
                changeYear: true,
                maxDate: 0 // optional → disable future dates
            });
        });

        function trimValue(value) {
            return $.trim(value);
        }
        $.validator.setDefaults({
            ignore: []
        });
        $(document).ready(function() {
            function validateFieldGroup(selector, errorMessage) {
                let isValid = true;
                $(selector).each(function() {
                    let field = $(this);
                    let errorSpan = field.closest('.form-group').find('.useeafterfix_error');
                    errorSpan.text('');
                    field.removeClass('invalid-input');
                    if (!field.val()) {
                        errorSpan.text(errorMessage);
                        field.addClass('invalid-input');
                        isValid = false;
                    }
                });
                return isValid;
            }

            function initializeValidation(isDraft) {
                if ($('#hiraadd').data('validator')) {
                    $('#hiraadd').validate().destroy();
                }
                const rules = {
                    cont_company: {
                        required: true
                    },
                    cont_location: {
                        required: true
                    },
                    cont_unit: {
                        required: true
                    },
                    cont_dept: {
                        required: true
                    },
                    fk_project_id: {
                        required: true
                    },
                };
                const messages = {
                    cont_company: {
                        required: "{{ __('hira.val_select_company') }}"
                    },
                    cont_location: {
                        required: "{{ __('common.select_loc') }}"
                    },
                    cont_unit: {
                        required: "{{ __('common.select_unit') }}"
                    },
                    cont_dept: {
                        required: "{{ __('common.select_dept') }}"
                    },
                    fk_project_id: {
                        required: "{{ __('common.select_proj') }}"
                    },
                };
                if (!isDraft) {
                    Object.assign(rules, {
                        doc_no: {
                            required: true,
                            minlength: 3,
                            maxlength: 25,
                            normalizer: function(value) {
                                return $.trim(value);
                            }
                        },
                        review_by: {
                            required: true
                        },
                        activity_details: {
                            required: true,
                            minlength: 3,
                            maxlength: 255,
                            normalizer: function(value) {
                                return $.trim(value);
                            }
                        },
                        issue_no: {
                            required: true,
                            minlength: 1,
                            maxlength: 25,
                            normalizer: function(value) {
                                return $.trim(value);
                            }
                        },
                        issue_date: {
                            required: true
                        },
                        revision_no: {
                            required: true,
                            minlength: 1,
                            maxlength: 25,
                            normalizer: function(value) {
                                return $.trim(value);
                            }
                        },
                        revision_date: {
                            required: true
                        }
                    });
                    Object.assign(messages, {
                        doc_no: {
                            required: "{{ __('hira.val_doc_no_required') }}",
                            minlength: "{{ __('hira.val_min_3_chars') }}",
                            maxlength: "{{ __('hira.val_max_25_chars') }}"
                        },
                        review_by: {
                            required: "{{ __('hira.val_review_by_required') }}"
                        },
                        activity_details: {
                            required: "{{ __('hira.val_activity_details_required') }}",
                            minlength: "{{ __('hira.val_min_3_chars') }}",
                            maxlength: "{{ __('hira.val_max_255_chars') }}"
                        },
                        issue_no: {
                            required: "{{ __('hira.val_issue_no_required') }}",
                            minlength: "{{ __('hira.val_min_chars_required') }}",
                            maxlength: "{{ __('hira.val_max_25_chars') }}"
                        },
                        issue_date: {
                            required: "{{ __('hira.val_issue_date_required') }}"
                        },
                        revision_no: {
                            required: "{{ __('hira.val_revision_no_required') }}",
                            minlength: "{{ __('hira.val_min_1_chars') }}",
                            maxlength: "{{ __('hira.val_max_25_chars') }}"
                        },
                        revision_date: {
                            required: "{{ __('hira.val_revision_date_required') }}"
                        }
                    });
                }
                $('#hiraadd').validate({
                    ignore: [],
                    rules: rules,
                    messages: messages,
                    errorElement: 'span',
                    errorPlacement: function(error, element) {
                        error.addClass('invalid-feedback');
                        error.css('display', 'block');
                        // Select2
                        if (element.hasClass('select2-hidden-accessible')) {
                            element.next('.select2-container').after(error);
                            return;
                        }
                        if (element.attr('name')) {
                            let name = element.attr('name');
                            if (
                                name.includes('[hazard]') ||
                                name.includes('[latest_action]') ||
                                name.includes('[required_action]')
                            ) {
                                element.closest('.d-flex').after(error);
                                return;
                            }
                        }
                        // Risk table normal fields
                        if (element.closest('#risk_table').length) {
                            element.after(error);
                            return;
                        }
                        // Default
                        let holder = element.closest('.form-input');
                        if (holder.length) {
                            holder.append(error);
                        } else {
                            element.after(error);
                        }
                    },
                    highlight: function(element) {
                        $(element).addClass('is-invalid');
                    },
                    unhighlight: function(element) {
                        $(element).removeClass('is-invalid');
                    },
                    invalidHandler: function() {
                        if (!isDraft) {
                            validateFieldGroup('.useeafterfix',
                            "{{ __('hira.val_image_required') }}");
                        }
                    },
                    submitHandler: function(form) {
                        if (!isDraft) {
                            const fileValid = validateFieldGroup('.useeafterfix',
                                "{{ __('hira.val_image_required') }}");
                            if (!fileValid) return false;
                        }
                        for (instance in CKEDITOR.instances) {
                            CKEDITOR.instances[instance].updateElement();
                        }
                        form.submit();
                    },
                });
                if (!isDraft) {
                    addRiskRulesForAllRows();
                }
            }
            // $("#drafted").on("click", function(e) {
            //     e.preventDefault();
            //     initializeValidation(true);
            //     if ($("#hiraadd").valid()) {
            //         $("#action_type").val(0);
            //         $("#hiraadd").submit();
            //     }
            // });
            $(document).on("click", "#drafted", function(e) {
                $("#action_type").val(0);
                initializeValidation(true);
                if (!$("#hiraadd").valid()) {
                    e.preventDefault();
                    e.stopImmediatePropagation();
                    return false;
                }
                $("#action_type").val(0);
                // DO NOTHING → global Swal handles
            });
            $(".submit-buttons").on("click", function(e) {
                e.preventDefault();
                initializeValidation(false);
                if ($("#hiraadd").valid()) {
                    $("#action_type").val(1);
                    $(this).off("click");
                    this.click();
                }
            });
        });

        function addRiskRowRules(i) {
            // helpers
            const reqMsg = (msg) => ({
                required: true,
                messages: {
                    required: msg
                }
            });
            // inputs
            $(`[name="risk[${i}][hira_no]"]`).rules("add", {
                required: true,
                minlength: 3,
                maxlength: 25,
                normalizer: trimValue,
                messages: {
                    required: "{{ __('hira.val_hira_no_required') }}"
                }
            });
            $(`[name="risk[${i}][activity]"]`).rules("add", {
                required: true,
                minlength: 3,
                maxlength: 25,
                normalizer: trimValue,
                messages: {
                    required: "{{ __('hira.val_activity_required') }}"
                }
            });
            // hazard[] first input required
            $(`#hazard_block_${i} input[name="risk[${i}][hazard][]"]:last`).rules("add", {
                required: true,
                minlength: 3,
                maxlength: 25,
                normalizer: function(value) {
                    return $.trim(value);
                },
                messages: {
                    required: "{{ __('hira.val_hazard_required') }}",
                    minlength: "{{ __('hira.val_min_3_chars') }}",
                    maxlength: "{{ __('hira.val_max_25_chars') }}"
                }
            });
            // selects
            $(`[name="risk[${i}][department]"]`).rules("add", reqMsg("{{ __('common.select_dept') }}"));
            $(`[name="risk[${i}][severity]"]`).rules("add", reqMsg("{{ __('hira.val_select_severity') }}"));
            $(`[name="risk[${i}][likelihood]"]`).rules("add", reqMsg("{{ __('hira.val_select_likelihood') }}"));
            $(`[name="risk[${i}][status]"]`).rules("add", reqMsg("{{ __('common.select_status') }}"));
            $(`[name="risk[${i}][recommendation]"]`).rules("add", reqMsg("{{ __('hira.val_select_recommendation') }}"));
            $(`[name="risk[${i}][send_to_atar]"]`).rules("add", reqMsg("{{ __('hira.val_select_send_to_atar') }}"));
            // at least one latest_action and required_action
            $(`#latest_action_block_${i} input[name="risk[${i}][latest_action][]"]:last`).rules("add", {
                required: true,
                minlength: 3,
                maxlength: 25,
                normalizer: function(value) {
                    return $.trim(value);
                },
                messages: {
                    required: "{{ __('hira.val_latest_action_required') }}",
                    minlength: "{{ __('hira.val_min_3_chars') }}",
                    maxlength: "{{ __('hira.val_max_25_chars') }}"
                }
            });
            $(`[name="risk[${i}][rec_yes_text]"]`).rules("add", {
                required: function() {
                    return $(`[name="risk[${i}][recommendation]"]`).val() == '2';
                },
                minlength: 3,
                maxlength: 255,
                normalizer: function(value) {
                    return $.trim(value);
                },
                messages: {
                    required: "{{ __('hira.val_recommendation_required') }}",
                    minlength: "{{ __('hira.val_min_3_chars') }}",
                    maxlength: "{{ __('hira.val_max_255_chars') }}"
                }
            });
            $(`#required_action_block_${i} input[name="risk[${i}][required_action][]"]:last`).rules("add", {
                required: true,
                minlength: 3,
                maxlength: 25,
                normalizer: function(value) {
                    return $.trim(value);
                },
                messages: {
                    required: "{{ __('hira.val_required_action_required') }}",
                    minlength: "{{ __('hira.val_min_3_chars') }}",
                    maxlength: "{{ __('hira.val_max_25_chars') }}"
                }
            });
        }

        function addRiskRulesForAllRows() {
            $('#risk_body tr[id^="row_"]').each(function() {
                const id = $(this).attr('id'); // row_0
                const i = parseInt(id.split('_')[1], 10);
                addRiskRowRules(i);
            });
        }
        /* CSRF SETUP */
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });
        $(document).on('change', '#cont_unit', function() {
            let departmentId = $(this).val();
            if (!departmentId) {
                deptOptionsHtml = '<option value="">{{ __('common.select_dept') }}</option>';
                $('.specificDepartment_Risk').each(function() {
                    let select = $(this);
                    if (select.hasClass("select2-hidden-accessible")) {
                        select.select2('destroy');
                    }
                    select.html(deptOptionsHtml);
                    select.select2({
                        width: '100%'
                    });
                });
                return;
            }
            $.ajax({
                url: "{{ admin_url('department/ajax-list') }}/" + departmentId + "/0",
                type: 'GET',
                dataType: 'json',
                success: function(data) {
                    deptOptionsHtml = '<option value="">{{ __('common.select_dept') }}</option>';
                    $.each(data, function(i, v) {
                        deptOptionsHtml += `<option value="${v.id}">${v.name}</option>`;
                    });
                    // UPDATE ALL ROWS
                    $('.specificDepartment_Risk').each(function() {
                        let select = $(this);
                        let id = select.attr('id'); // dept_0
                        let index = id.split('_')[1]; // 0
                        let oldVal = $('#dept_old_' + index)
                    .val(); // old value (plain id recommended)
                        // destroy select2 before changing options
                        if (select.hasClass("select2-hidden-accessible")) {
                            select.select2('destroy');
                        }
                        select.html(deptOptionsHtml);
                        // re-init select2
                        select.select2({
                            width: '100%'
                        });
                        // re-set old value
                        if (oldVal) {
                            select.val(oldVal).trigger('change');
                        }
                    });
                },
                error: function() {
                    alert(__('common.er_fet_dep'));
                }
            });
        });
        let rowCount = 1;

        function add_more() {
            // let i = rowCount;
            let i = $('#risk_body tr').length;
            let row = `
            <tr id="row_${i}">
            <td><input type="text" name="risk[${i}][hira_no]" class="form-control"></td>
            <td>
                <select name="risk[${i}][department]" id="dept_${i}"
                class="form-control select2 specificDepartment_Risk">
                <option value="">{{ __('common.select_dept') }}</option>
                </select>
                <input type="hidden" name="risk[${i}][department_old]" id="dept_old_${i}">
            </td>
            <td><input type="text" name="risk[${i}][activity]" class="form-control"></td>
            <td>
                <div id="hazard_block_${i}">
                <div class="d-flex">
                    <input type="text" name="risk[${i}][hazard][]" class="form-control me-1">
                    <button type="button" class="btn btn-success btn-sm" onclick="add_hazard(${i})">+</button>
                </div>
                </div>
            </td>
            <td>
                <select name="risk[${i}][severity]" id="seve_${i}" class="form-control select2" onchange="getriskmatrix(${i})">
                @foreach ($severity as $k => $v)
                    <option value="{{ $k }}">{{ $v }}</option>
                @endforeach
                </select>
            </td>
            <td>
                <select name="risk[${i}][likelihood]" id="likel_${i}" class="form-control select2" onchange="getriskmatrix(${i})">
                @foreach ($likelihood as $k => $v)
                    <option value="{{ $k }}">{{ $v }}</option>
                @endforeach
                </select>
            </td>
            <td>
                <input type="hidden" name="risk[${i}][risk_rate]" id="risk_val_${i}">
                <div id="risk_val_show_${i}"></div>
            </td>
            <td>
                <input type="hidden" name="risk[${i}][color_code]" id="color_${i}">
                <div id="risk_clr_${i}" style="height:20px;"></div>
            </td>
            <td>
                <div id="latest_action_block_${i}">
                <div class="d-flex mb-1">
                    <input type="text" name="risk[${i}][latest_action][]" class="form-control me-1">
                    <button type="button" class="btn btn-success btn-sm" onclick="add_latest_action(${i})">+</button>
                </div>
                </div>
            </td>
            <td>
                <div id="required_action_block_${i}">
                <div class="d-flex mb-1">
                    <input type="text" name="risk[${i}][required_action][]" class="form-control me-1">
                    <button type="button" class="btn btn-success btn-sm" onclick="add_required_action(${i})">+</button>
                </div>
                </div>
            </td>
            <td>
                <select name="risk[${i}][hazard_status]" class="form-control select2">
                @foreach ($statusDatas as $k => $v)
                    <option value="{{ $k }}">{{ $v }}</option>
                @endforeach
                </select>
            </td>
            <td>
                <select name="risk[${i}][recommendation]" class="form-control select2 recommendation" data-index="${i}">
                @foreach ($RecoCntrlDatas as $k => $vr)
                    <option value="{{ $k }}">{{ $vr }}</option>
                @endforeach
                </select>
                <input type="text" name="risk[${i}][rec_yes_text]" class="form-control mt-1 rec-yes-text"
                id="rec_yes_${i}" placeholder="{{ __('hira.placeholder_recommendation') }}" style="display:none;">
            </td>
            <td style="width:100px">
                <select name="risk[${i}][status]" class="form-control select2">
                    @foreach ($atarStatus as $k => $v)
                        <option value="{{ $k }}">{{ $v }}</option>
                    @endforeach
                </select>
            </td>
            <td>
                <button type="button" class="btn btn-danger btn-sm" onclick="remove_row(${i})">X</button>
            </td>
            </tr>
        `;
            $('#risk_body').append(row);
            $(`#row_${i} .select2`).select2({
                width: '100%'
            });
            if (typeof fillDeptForNewRow === "function") {
                fillDeptForNewRow(i);
            }
            if ($('#hiraadd').data('validator')) {
                addRiskRowRules(i);
            }
            rowCount++;
        }
        /* REMOVE ROW */
        function remove_row(i) {
            $('#row_' + i).remove();
        }

        function fillDeptForNewRow(i) {
            let select = $('#dept_' + i);
            if (select.hasClass("select2-hidden-accessible")) {
                select.select2('destroy');
            }
            select.html(deptOptionsHtml);
            select.select2({
                width: '100%'
            });
        }

        function add_hazard(i) {
            const html = `
                <div class="d-flex mt-1">
                <input type="text" name="risk[${i}][hazard][]" class="form-control me-1">
                <button type="button" class="btn btn-danger btn-sm" onclick="$(this).parent().remove()">-</button>
                </div>
            `;
            $('#hazard_block_' + i).append(html);
            $(`#hazard_block_${i} input[name="risk[${i}][hazard][]"]:last`).rules("add", {
                required: true,
                messages: {
                    required: "{{ __('hira.val_hazard_required') }}"
                }
            });
        }

        function add_latest_action(i) {
            const html = `
                <div class="d-flex mb-1">
                <input type="text" name="risk[${i}][latest_action][]" class="form-control me-1">
                <button type="button" class="btn btn-danger btn-sm" onclick="$(this).parent().remove()">-</button>
                </div>
            `;
            $('#latest_action_block_' + i).append(html);
            $(`#latest_action_block_${i} input[name="risk[${i}][latest_action][]"]:last`).rules("add", {
                required: true,
                messages: {
                    required: "{{ __('hira.val_latest_action_required') }}"
                }
            });
        }

        function add_required_action(i) {
            const html = `
                <div class="d-flex mb-1">
                <input type="text" name="risk[${i}][required_action][]" class="form-control me-1">
                <button type="button" class="btn btn-danger btn-sm" onclick="$(this).parent().remove()">-</button>
                </div>
            `;
            $('#required_action_block_' + i).append(html);
            $(`#required_action_block_${i} input[name="risk[${i}][required_action][]"]:last`).rules("add", {
                required: true,
                messages: {
                    required: "{{ __('hira.val_required_action_required') }}"
                }
            });
        }
        /* RISK MATRIX AJAX */
        function getriskmatrix(i) {
            let sev = $('#seve_' + i).val();
            let lik = $('#likel_' + i).val();
            if (sev && lik) {
                $.post("{{ admin_url('hira/getRiskMatrixColor') }}", {
                    seve_val: sev,
                    likel_val: lik
                }, function(res) {
                    if (res.status) {
                        $('#risk_val_' + i).val(res.risk_rate);
                        $('#color_' + i).val(res.clr_code);
                        $('#risk_val_show_' + i).html(res.risk_rate);
                        $('#risk_clr_' + i).css('background-color', res.clr_code);
                    }
                }, 'json');
            }
        }
        $(document).on('change', '.recommendation', function() {
            let index = $(this).data('index');
            let value = $(this).val();
            if (value == '2') {
                $('#rec_yes_' + index).show().attr('required', true);
            } else {
                $('#rec_yes_' + index)
                    .hide()
                    .val('')
                    .removeAttr('required');
            }
        });
    </script>
@endpush
