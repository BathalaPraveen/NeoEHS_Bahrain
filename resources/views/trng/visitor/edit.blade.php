@extends('admin.layouts.layout')
@section('title', __('training.visitor_induction_edit_title'))
@section('pageurl', admin_url('trng/visitor/list'))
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
                        <li class="breadcrumb-item" aria-current="page">{{ __('training.training_management') }}</li>
                        <li class="breadcrumb-item" aria-current="page">{{ __('training.visitor_induction') }}</li>
                        <li class="breadcrumb-item active" aria-current="page">{{ __('training.visitor_induction_edit_bc') }}</li>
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
                                        <h5 class="card-title">{{ __('training.visitor_induction_edit') }}</h5>
                                    </div>
                                    <div class="ms-auto">
                                        <x-button-back href="{{ admin_url('trng/visitor/list') }}"></x-button-back>
                                    </div>
                                </div>
                            </div>
                            <hr />
                            <form id="visitoredit" novalidate method="POST" action="{{ admin_url('trng/visitor/edit/submit') }}" autocomplete="off" enctype="multipart/form-data" novalidate>
                                <input type="hidden" name="id" id="id" value="{{ $visitorData->vst_auto_id}}">
                                <div class="p-4 border rounded">
                                    @csrf
                                    <div class="row g-3">


                                        <div class="container-bg">
                                            <h5>{{ __('training.reporter_details') }}</h5>
                                        </div>



                                        <div class="col-md-4 form-input">
                                            <label class="form-label">{{ __('training.reporter') }}</label>
                                            <input type="text" readonly name="vst_reporter" id='vst_reporter'
                                                class="form-control" value="{{ $username }}">
                                        </div>


                                        <div class="col-md-4 form-input" style="display:none;">
                                            <label class="form-label">{{ __('training.reporter_id') }}</label>
                                            <input type="text" readonly name="vst_reporter_id" id='vst_reporter_id'
                                                class="form-control" value="{{ $user_id }}">
                                        </div>


                                        <div class="col-md-4 form-input" style="display:none;">
                                            <label class="form-label">{{ __('training.role_id') }}</label>
                                            <input type="text" readonly name="vst_reporter_role_id"
                                                id='obs_reporter_id' class="form-control" value="{{ $user->role }}">
                                        </div>


                                        <div class="col-md-4 form-input">
                                            <label class="form-label">{{ __('common.des_name') }}</label>
                                            <input type="text" readonly name="DES_NAME" id='DES_NAME'
                                                class="form-control" value="{{ $Designation }}">
                                        </div>
                                        <div class="col-md-4 form-input" style="display:none;">
                                            <label class="form-label">{{ __('training.position_id') }}</label>
                                            <input type="text" readonly name="user_desgination_id"
                                                id='user_desgination_id' class="form-control"
                                                value="{{ $user->designation_id }}">
                                        </div>


                                        <div class="col-md-4 form-input">
                                            <label class="form-label">{{ __('training.reported_date_time') }}</label>
                                            <input type="text" readonly name="vst_report_datetime" id='vst_report_datetime'
                                                class="form-control"
                                                value="{{ Displaydatetimeformat($currentDateTime) }}">
                                        </div>

                                    </div>

                                    <div class="row g-3" style="padding-top: 50px;">
                                        <div class="container-bg">
                                            <h5>{{ __('training.operating_mgmt_details') }}</h5>
                                        </div>

                                        <div class="col-md-4 form-input">
                                            <label class="form-label require">{{ __('common.company_name') }}</label>
                                            <select name="cont_company" id="cont_company" class="form-control select2">
                                                <option value="">{{ __('common.select_comp') }}</option>
                                                @foreach ($companyList as $company)
                                                <option value="{{ encryptId($company->id) }}"
                                                    {{ $visitorData->vst_comp_id == $company->id ? 'selected' : '' }}>
                                                    {{ $company->company_name }}
                                                </option>
                                                @endforeach
                                            </select>

                                            <span class="text-danger cont_company_error"
                                                style="font-size: 12px;"></span>
                                        </div>


                                        <div class="col-md-4 form-input">
                                            <label class="form-label require">{{ __('common.loc_name') }}</label>
                                            <select name="cont_location" id="cont_location"
                                                class=" form-control select2" style="width: 100%">
                                                <option value="">{{ __('common.select_loc') }}
                                                </option>
                                            </select>
                                            <span class="text-danger cont_location_error"
                                                style="font-size: 12px;"></span>
                                        </div>


                                        <div class="col-md-4 form-input">
                                            <label class="form-label require">{{ __('common.unit_name') }}</label>
                                            <select name="cont_unit" id="cont_unit" class=" form-control select2"
                                                style="width: 100%">
                                                <option value="">{{ __('common.select_unit') }}
                                                </option>
                                            </select>
                                            <span class="text-danger cont_unit_error" style="font-size: 12px;"></span>
                                        </div>


                                        <div class="col-md-4 form-input">
                                            <label class="form-label require">{{ __('common.dept_name') }}</label>
                                            <select name="cont_dept" id="cont_dept" class=" form-control select2"
                                                style="width: 100%">
                                                <option value="">{{ __('common.select_dept') }}
                                                </option>
                                            </select>
                                            <span class="text-danger cont_dept_error" style="font-size: 12px;"></span>
                                        </div>
                                    </div>

                                    <div class="row g-3" style="padding-top: 50px;">
                                        <div class="container-bg">
                                            <h5>{{ __('training.induction_details') }}</h5>
                                        </div>

                                        <div class="col-md-12">
                                            <div class="form-group form-input">
                                                <label class="form-label require">{{ __('training.venue_description') }}</label>
                                                <textarea name="vst_venue_desc" id="vst_venue_desc"
                                                    class="form-control" rows="3">{{ $visitorData->vst_venue_desc }}</textarea>
                                            </div>
                                        </div>

                                        <div class="col-md-12">
                                            <div class="form-group form-input">
                                                <label class="form-label require">{{ __('training.induction_description') }}</label>
                                                <textarea name="vst_induction_desc" id="vst_induction_desc"
                                                    class="form-control" rows="3">{{ $visitorData->vst_induction_desc }}</textarea>
                                            </div>
                                        </div>
                                        <div class="col-md-4 form-input">
                                            <label class="form-label require">{{ __('training.induction_conducted_by') }}</label>
                                            <input type="text" name="vst_conducted_by"
                                                value="{{ $visitorData->vst_conducted_by }}"
                                                class="form-control">
                                        </div>

                                        <div class="col-md-4 mt-2">
                                            <div class="form-group form-input">
                                                <label class="form-label require">{{ __('training.start_date') }}</label>
                                                <input type="date" name="start_date" value="{{ $visitorData->vst_start_date ?? '' }}"

                                                    id="start_date"
                                                    class="form-control start_date">
                                            </div>
                                        </div>

                                        <div class="col-md-4 mt-2">
                                            <div class="form-group form-input">
                                                <label class="form-label require">{{ __('training.end_date') }}</label>
                                                <input type="date" name="end_date" id="end_date" value="{{ $visitorData->vst_end_date ?? '' }}"
                                                    class="form-control end_date">
                                            </div>
                                        </div>
                                        <div class="col-md-4 mt-2">
                                            <div class="form-group form-input clockpicker"
                                                data-autoclose="true">
                                                <label class="form-label require">{{ __('training.start_time') }}</label>
                                                <input type="text" name="start_time" id="start_time"
                                                    value="{{ $visitorData->vst_start_time }}"
                                                    class="form-control">
                                            </div>
                                        </div>
                                        <div class="col-md-4 mt-2">
                                            <div class="form-group form-input clockpicker"
                                                data-autoclose="true">
                                                <label class="form-label require">{{ __('training.end_time') }}</label>
                                                <input type="text" name="end_time" id="end_time"
                                                    value="{{ $visitorData->vst_end_time }}"
                                                    class="form-control">
                                            </div>
                                        </div>
                                    </div>

                                    <div class="row g-3" style="padding-top: 50px;">
                                        <div class="container-bg p-2 mb-2 d-flex justify-content-between align-items-center">
                                            <h5 class="mb-0">{{ __('training.visitor_details') }}</h5>
                                            <button type="button" class="btn btn-warning btn-sm addPersonInter text-black">
                                                {{ __('training.add') }}
                                            </button>
                                        </div>
                                        <div class="container mt-4">

                                            <!-- Header -->


                                            <!-- Table -->
                                            <table class="table table-bordered align-middle">
                                                <thead class="table-light">
                                                    <tr>
                                                        <th style="width:20%">{{ __('training.visitor_name') }}</th>
                                                        <th style="width:25%">{{ __('training.signature_upload') }}</th>
                                                        <th style="width:20%">{{ __('training.ppe') }}</th>
                                                        <th style="width:20%">{{ __('training.allowed_not_allowed') }}</th>
                                                        <th style="width:5%">{{ __('common.action') }}</th>
                                                    </tr>
                                                </thead>

                                                <tbody class="visitor-wrapper">

                                                    @foreach($visitorDetails as $index => $visitor)
                                                    @php
                                                    $ppeSelected = explode(',', $visitor->extra_ppe);
                                                    @endphp

                                                    <tr>
                                                        <td>
                                                            <input type="hidden"
                                                                name="visitor_detail_id[{{ $index }}]"
                                                                value="{{ $visitor->id }}">

                                                            <input type="text"
                                                                name="vst_name[{{ $index }}]"
                                                                class="form-control"
                                                                value="{{ $visitor->name }}">
                                                        </td>

                                                        <td>
                                                            <div class="fileinput fileinput-new" data-provides="fileinput">
                                                                <div class="fileinput-preview img-thumbnail"
                                                                    style="width:200px;height:150px;">
                                                                    <img src="{{ asset('storage/'.$visitor->signature_uploaded) }}">
                                                                </div>

                                                                <div class="mt-1">
                                                                    <span class="btn-file">
                                                                        <span class="btn btn-sm btn-warning">{{ __('training.change') }}</span>
                                                                        <input type="file"
                                                                            name="signatureUploaded[{{ $index }}]"
                                                                            accept="image/png,image/jpeg,image/jpg">
                                                                    </span>
                                                                </div>
                                                            </div>
                                                        </td>

                                                        <td>
                                                            <select name="ppe[{{ $index }}][]"
                                                                class="form-control select2" multiple>
                                                                @foreach ($ppe as $key => $value)
                                                                <option value="{{ $key }}"
                                                                    {{ in_array($key, $ppeSelected) ? 'selected' : '' }}>
                                                                    {{ $value }}
                                                                </option>
                                                                @endforeach
                                                            </select>
                                                        </td>

                                                        <td>
                                                            <select name="is_allowed[{{ $index }}]"
                                                                class="form-control is_allowed">
                                                                @foreach ($visitor_allowance as $key => $value)
                                                                <option value="{{ $key }}"
                                                                    {{ $visitor->is_allowed == $key ? 'selected' : '' }}>
                                                                    {{ $value }}
                                                                </option>
                                                                @endforeach
                                                            </select>

                                                            <div class="remarks mt-2 {{ $visitor->is_allowed == 2 ? '' : 'd-none' }}">
                                                                <textarea name="remarks[{{ $index }}]"
                                                                    class="form-control">{{ $visitor->remarks }}</textarea>
                                                            </div>
                                                        </td>

                                                        <td class="text-center">
                                                            <button type="button" class="btn btn-danger btn-sm removeRow">
                                                                <i class="fa fa-trash"></i>
                                                            </button>
                                                        </td>
                                                    </tr>
                                                    @endforeach

                                                </tbody>


                                            </table>
                                        </div>
                                    </div>




                                </div>

                        </div>
                        <div class="row card-bottom d-flex">
                            <div class="col-12 mt-2 mb-3 text-center">
                                <hr>
                                <input type="hidden" name="action_type" id="action_type" value="1">
                                <x-button-submit></x-button-submit>
                                @if(isset($visitorData) && $visitorData->vst_app_status == 0)
                                <button type="button" id="drafted" attr_drft="0" class="btn btn-info">
                                    {{ __('common.draft') }}
                                </button>
                                @endif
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
    $(document).ready(function() {
        $('#resetform').on('click', function(e) {
            e.preventDefault();
            location.reload();
        });
        $('.is_allowed').trigger('change');

        $('.clockpicker').clockpicker({
            autoclose: true,
            donetext: 'Done',
            afterDone: function() {
                $('#meetingAdd').validate().element('#start_time');
                $('#meetingAdd').validate().element('#end_time');
            }
        });

        var today = new Date().toISOString().split('T')[0];

        $('.start_date, .end_date').attr('min', today);

        $(document).on('change', '.start_date', function() {
            var startDate = $(this).val();

            var endDateInput = $(this).closest('.row').find('.end_date');
            endDateInput.attr('min', startDate);
            endDateInput.val(startDate);
        });

        $.validator.addMethod("greaterThanStartTime", function(value, element) {
            var startDate = $('.start_date').val();
            var endDate = $('.end_date').val();
            var startTime = $('#start_time').val();
            var endTime = $('#end_time').val();

            if (!startDate || !endDate || !startTime || !endTime) {
                return true;
            }

            function convertTo24Hour(timeStr) {
                var match = timeStr.match(/(\d+):(\d+)\s*(AM|PM)/i);
                if (!match) return timeStr;
                var hours = parseInt(match[1], 10);
                var minutes = parseInt(match[2], 10);
                var meridian = match[3].toUpperCase();
                if (meridian === "PM" && hours < 12) hours += 12;
                if (meridian === "AM" && hours === 12) hours = 0;
                return (hours < 10 ? "0" +
                    hours : hours) + ":" + (minutes < 10 ? "0" + minutes : minutes);
            }
            var startTime24 = convertTo24Hour(startTime);
            var
                endTime24 = convertTo24Hour(endTime);
            var start = new Date(startDate + "T" + startTime24 + ":00");
            var end = new
            Date(endDate + "T" + endTime24 + ":00");
            return end.getTime() > start.getTime();
        }, "{{ __('training.val_end_time_greater') }}");



    });
    $(document).on('change', '.is_allowed', function() {
        let val = $(this).val();
        let remarksDiv = $(this).closest('td').find('.remarks');

        if (val == 2) {
            remarksDiv.removeClass('d-none');
        } else {
            remarksDiv.addClass('d-none');
        }
    });



    $(document).ready(function() {
        var initialCompanyId = $('#cont_company').val();
        var preselectedLocationId = "{{ encryptId($visitorData->vst_area_id) ?? '0' }}";
        var preselectedUnitId = "{{ encryptId($visitorData->vst_unit_id) ?? '0' }}";
        var preselectedDepartmentId = "{{ encryptId($visitorData->vst_dept_id) ?? '0' }}";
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
                    url: "{{ admin_url('location/ajax-list/') }}" + cont_company + '/' + preselectedLocationId,
                    type: 'GET',
                    dataType: 'json',
                    success: function(data) {
                        console.log("Fetched Locations:", data);
                        console.log("Preselected Location ID:", preselectedLocationId);

                        $('#cont_location').empty().append('<option value="">{{ __('common.select_loc') }}</option>');
                        $.each(data, function(key, value) {
                            console.log("Comparing:", value.id, "with", preselectedLocationId);
                            var selected = (String(value.id).trim() === String(preselectedLocationId).trim()) ? 'selected' : '';
                            console.log("Result:", selected);
                            $('#cont_location').append('<option value="' + value.id + '" ' + selected + '>' + value.name + '</option>');
                        });
                        $('#cont_location').val(preselectedLocationId).trigger('change');
                        if (callback) callback();
                    }
                });
            } else {
                $('#cont_location').empty().append('<option value="">{{ __('common.select_loc') }}</option>');
            }
        }

        function fetchUnits(cont_location, preselectedUnitId, callback) {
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
                        if (callback) callback();
                    }
                });
            } else {
                $('#cont_unit').empty().append('<option value="">{{ __('common.select_unit') }}</option>');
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
                            '<option value="">{{ __('common.select_dept') }}</option>');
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
                $('#cont_dept').empty().append('<option value="">{{ __('common.select_dept') }}</option>');
            }
        }
    });

    $.validator.addMethod("imageExtension", function(value, element) {
        if (!element.files || element.files.length === 0) return true;
        return ["image/jpeg", "image/png", "image/jpg"].includes(element.files[0].type);
    }, "Only JPG, JPEG, and PNG files are allowed.");

    $.validator.setDefaults({
        ignore: []
    });
    $(document).ready(function() {

        function initializeValidation(isDraft) {

            if ($('#visitoredit').data('validator')) {
                $('#visitoredit').validate().destroy();
            }


            var validator = $('#visitoredit').validate({
                ignore: [],
                errorElement: 'span',
                errorClass: 'invalid-feedback',
                errorPlacement: function(error, element) {
                    element.closest('.form-input, td').append(error);
                },
                highlight: function(element) {
                    $(element).addClass('is-invalid');
                },
                unhighlight: function(element) {
                    $(element).removeClass('is-invalid');
                }
            });

            let rules = {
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
                }
            };

            let messages = {
                cont_company: {
                    required: "{{ __('training.val_select_company') }}"
                },
                cont_location: {
                    required: "{{ __('training.val_select_location') }}"
                },
                cont_unit: {
                    required: "{{ __('training.val_select_unit') }}"
                },
                cont_dept: {
                    required: "{{ __('training.val_select_dept') }}"
                }
            };

            if (!isDraft) {
                Object.assign(rules, {
                    vst_conducted_by: {
                        required: true,
                        minlength: 3,
                        normalizer: function(value) {
                            return $.trim(value);
                        },
                    },
                    start_date: {
                        required: true
                    },
                    end_date: {
                        required: true
                    },
                    start_time: {
                        required: true
                    },
                    end_time: {
                        required: true,
                        greaterThanStartTime: true

                    },
                    vst_venue_desc: {
                        required: true,
                        minlength: 3,
                        normalizer: function(value) {
                            return $.trim(value);
                        },

                    },
                    vst_induction_desc: {
                        required: true,
                        minlength: 3,
                        normalizer: function(value) {
                            return $.trim(value);
                        },
                    }
                });

                Object.assign(messages, {
                    vst_conducted_by: {
                        required: "{{ __('training.val_enter_conducted_by') }}",
                        minlength: "{{ __('training.val_min_3_chars') }}"

                    },
                    start_date: {
                        required: "{{ __('training.val_select_start_date') }}"
                    },
                    end_date: {
                        required: "{{ __('training.val_select_end_date') }}"
                    },
                    start_time: {
                        required: "{{ __('training.val_select_start_time') }}"
                    },
                    end_time: {
                        required: "{{ __('training.val_select_end_time') }}"
                    },
                    vst_venue_desc: {
                        required: "{{ __('training.val_enter_venue_desc') }}",
                        minlength: "{{ __('training.val_min_3_chars') }}"


                    },
                    vst_induction_desc: {
                        required: "{{ __('training.val_enter_induction_desc') }}",
                        minlength: "{{ __('training.val_min_3_chars') }}"


                    }
                });
            }
            validator.settings.rules = rules;
            validator.settings.messages = messages;

            if (!isDraft) {

                $('input[name^="vst_name"]').each(function() {
                    $(this).rules("add", {
                        required: true,
                        minlength: 3,
                        normalizer: function(value) {
                            return $.trim(value);
                        },
                        messages: {
                            required: "{{ __('training.val_visitor_name_req') }}",
                            minlength: "{{ __('training.val_min_3_chars') }}"
                        }
                    });
                });

                $('input[name^="signatureUploaded"]').each(function() {
                    $(this).rules("remove");

                    let $img = $(this).closest('td').find('img');
                    let existingImg = $img.attr('src');
                    let isPlaceholder = existingImg && existingImg.includes('photo.png'); // default placeholder

                    $(this).rules("add", {
                        required: !isDraft && (!existingImg || isPlaceholder), // required if no real image
                        imageExtension: true,
                        messages: {
                            required: "{{ __('training.val_signature_req') }}"
                        }
                    });
                });



                $('select[name^="ppe"]').each(function() {
                    $(this).rules("add", {
                        required: true,
                        messages: {
                            required: "{{ __('training.val_select_ppe') }}"
                        }
                    });
                });

                $('select[name^="is_allowed"]').each(function() {
                    $(this).rules("add", {
                        required: true
                    });
                });

                $('textarea[name^="remarks"]').each(function() {
                    let allowVal = $(this).closest('tr')
                        .find('select[name^="is_allowed"]').val();

                    $(this).rules("remove");

                    if (allowVal == 2) {
                        $(this).rules("add", {
                            required: true,
                            minlength: 3,
                            normalizer: function(value) {
                                return $.trim(value);
                            },
                            messages: {
                                required: "{{ __('training.val_enter_remarks') }}"
                            }
                        });
                    }
                });
            }
        }

        $("#drafted").on("click", function(e) {
            e.preventDefault();
            initializeValidation(true);

            if ($("#visitoredit").valid()) {
                $("#action_type").val(0);
                showSwal(this, document.getElementById('visitoredit'));
            }
        });

        $(".submit-buttons").on("click", function(e) {
            e.preventDefault();
            initializeValidation(false);

            if ($("#visitoredit").valid()) {
                $("#action_type").val(1);
                showSwal(this, document.getElementById('visitoredit'));
            }
        });
        let rowCount = {{count($visitorDetails)}};
        $(document).on('click', '.addPersonInter', function() {
            rowCount++;

            let html = `
            <tr>
          
                <td>
                    <input type="text" name="vst_name[${rowCount}]"
                        class="form-control" placeholder="{{ __('training.enter_visitor_name') }}">
                </td>

                <td>
                    <div class="form-group">
                        <div class="fileinput fileinput-new" data-provides="fileinput">
                            <div class="fileinput-preview img-thumbnail"
                                style="width: 200px; height: 150px;">
                                <img src="{{ asset('assets/images/photo.png') }}">
                            </div>

                            <div class="mt-1">
                                <span class="btn-file">
                                    <span class="btn btn-sm btn-primary fileinput-new">
                                        {{ __('training.upload_signature') }}
                                    </span>
                                    <span class="btn btn-sm btn-warning fileinput-exists">
                                        {{ __('training.change') }}
                                    </span>
                                    <input type="file"
                                        name="signatureUploaded[${rowCount}]"
                                        accept="image/png,image/jpeg,image/jpg">
                                </span>
                            </div>
                        </div>
                    </div>
                </td>

                <td>
                    <select name="ppe[${rowCount}][]" class="form-control select2" multiple>
                        @foreach ($ppe as $key => $value)
                            <option value="{{ $key }}">{{ $value }}</option>
                        @endforeach
                    </select>
                </td>

                <td>
                    <select name="is_allowed[${rowCount}]" class="form-control is_allowed">
                        @foreach ($visitor_allowance as $key => $value)
                            <option value="{{ $key }}">{{ $value }}</option>
                        @endforeach
                    </select>

                    <div class="remarks d-none mt-2">
                        <textarea name="remarks[${rowCount}]"
                            class="form-control"
                            placeholder="{{ __('training.enter_remarks') }}"></textarea>
                    </div>
                </td>

                <td class="text-center">
                    <button type="button" class="btn btn-danger btn-sm removeRow">
                        <i class="fa fa-trash"></i>
                    </button>
                </td>
            </tr>
            `;

            $('.visitor-wrapper').append(html);
            initializeValidation(false); // false because not draft


            $('.select2').select2();
        });

        $(document).on('click', '.removeRow', function() {

            let row = $(this).closest('tr');
            let rowCount = $('.visitor-wrapper tr').length;

            if (rowCount <= 1) {
                Swal.fire({
                    icon: 'warning',
                    title: "{{ __('training.swal_warning') }}",
                    text: "{{ __('training.swal_atleast_one_visitor') }}",
                });
                return;
            }

            Swal.fire({
                title: "{{ __('training.swal_are_you_sure') }}",
                text: "{{ __('training.swal_delete_visitor_text') }}",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: "{{ __('training.swal_yes_delete') }}"
            }).then((result) => {

                if (result.isConfirmed) {

                    let visitorId = row.find('input[name^="visitor_detail_id"]').val();

                    if (visitorId) {
                        $('<input>', {
                            type: 'hidden',
                            name: 'deletedId[]',
                            value: visitorId
                        }).appendTo('#visitoredit');
                    }

                    row.remove();

                    Swal.fire({
                        icon: 'success',
                        title: "{{ __('training.swal_deleted_title') }}",
                        text: "{{ __('training.swal_visitor_removed') }}",
                        timer: 1200,
                        showConfirmButton: false
                    });
                }
            });
        });





    });
</script>
@endpush