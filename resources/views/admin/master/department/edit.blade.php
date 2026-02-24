@extends('admin.layouts.layout')
@section('title', 'Edit Department')
@section('pageurl', admin_url('department/list'))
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

                        <li class="breadcrumb-item" aria-current="page">Master</li>
                        <li class="breadcrumb-item" aria-current="page">Department</li>
                        <li class="breadcrumb-item active" aria-current="page">Department Add</li>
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
                                        <h5 class="card-title">Department Add</h5>
                                    </div>
                                    <div class="ms-auto">
                                        <x-button-back href="{{ admin_url('department/list') }}"></x-button-back>

                                    </div>
                                </div>
                            </div>
                            <hr />
                            <form id="departmentedit" novalidate method="POST"
                                action="{{ admin_url('department/edit/submit') }}" autocomplete="off">

                                <div class="p-4 border rounded">
                                    <div class="row g-3">
                                        @csrf
                                        <input type="hidden" name="id" id="id" value="{{ encryptId($department->id) }}">
                                        <div class="row">
                                            <div class="col-md-4 mb-3">
                                                <div class="form-group form-input">
                                                    <label class="form-label require">Unit ID</label>
                                                    <input type="text" name="department_id" class="form-control"
                                                        placeholder="Department ID" value="{{ $department->department_id }}"
                                                        readonly>
                                                    <span class="invalid-feedback" id="deparment_id_error"></span>
                                                </div>
                                            </div>
                                            <div class="col-md-4 mb-3">
                                                <div class="form-group form-input">
                                                    <label class="form-label require">{{ __('common.company_name') }}</label>
                                                    <select name="company_id" id="company_id"
                                                        class=" form-control select2" style="width: 100%">
                                                        <option value="">{{ __('common.select_comp') }}</option>
                                                        @foreach ($companyList as $company)
                                                        <option @if ($department->company_id == $company->id) selected
                                                            @endif value="{{ encryptId($company->id) }}">
                                                            {{ $company->company_name }}
                                                        </option>
                                                        @endforeach
                                                    </select>
                                                    <span class="invalid-feedback" id="company_id_error"></span>
                                                </div>
                                            </div>
                                            <div class="col-md-4 mb-3">
                                                <div class="form-group form-input">
                                                    <label class="form-label require">{{ __('common.loc_name') }}</label>
                                                    <select name="location_id" id="location_id"
                                                        class=" form-control select2" style="width: 100%">
                                                        <option value="">{{ __('common.select_loc') }}</option>
                                                    </select>
                                                    <span class="invalid-feedback" id="location_id_error"></span>
                                                </div>
                                            </div>
                                            <div class="col-md-4 mb-3">
                                                <div class="form-group form-input">
                                                    <label class="form-label require">{{ __('common.unit_name') }}</label>
                                                    <select name="unit_id" id="unit_id"
                                                        class=" form-control select2" style="width: 100%">
                                                        <option value="">{{ __('common.select_unit') }}</option>
                                                    </select>
                                                    <span class="invalid-feedback" id="unit_id_error"></span>
                                                </div>
                                            </div>


                                            <div class="col-md-4 mb-3">
                                                <div class="form-group form-input">
                                                    <label class="form-label require">{{ __('common.dept_name') }}</label>
                                                    <input type="text" name="department_name" id="department_name"
                                                        class="form-control" placeholder="Department Name" value="{{ $department->department_name }}">
                                                    <span class="invalid-feedback" id="unit_name_error"></span>
                                                </div>
                                            </div>


                                        </div>
                                    </div>
                                    <div class="row card-bottom d-flex">
                                        <div class="col-12 mb-3 text-end">
                                            <hr>
                                            <x-button-reset class=""></x-button-reset>
                                            <x-button-submit></x-button-submit>
                                        </div>
                                    </div>


                            </form>
                        </div>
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
    });
    $(document).ready(function() {
        var initialCompanyId = $('#company_id').val();
        var preselectedLocationId = "{{ encryptId($department->location_id) ?? '0' }}";
        var preselectedUnitId = "{{ encryptId($department->unit_id) ?? '0' }}";
        if (initialCompanyId) {
            fetchLocations(initialCompanyId, preselectedLocationId, function() {
                var location_id = preselectedLocationId;
                fetchUnits(location_id, preselectedUnitId);

            });
        }
        $('#company_id').on('change', function() {
            var company_id = $(this).val();
            fetchLocations(company_id, preselectedLocationId, function() {
                $('#location_id').trigger('change');
            });
        });
        $('#location_id').on('change', function() {
            var location_id = $(this).val();
            fetchUnits(location_id, preselectedUnitId, function() {
                $('#unit_id').trigger('change');
            });
        });

        function fetchLocations(company_id, preselectedLocationId, callback) {
            if (company_id) {
                $.ajax({
                    url: "{{ admin_url('location/ajax-list/') }}" + company_id + '/' +
                        preselectedLocationId,
                    type: 'GET',
                    dataType: 'json',
                    success: function(data) {
                        $('#location_id').empty().append(
                            '<option value="">Select Location</option>');
                        $.each(data, function(key, value) {
                            var selected = (value.id == preselectedLocationId) ?
                                'selected' : '';
                            $('#location_id').append('<option value="' + value.id + '" ' +
                                selected + '>' + value.name + '</option>');
                        });
                        if (callback) callback();
                    }
                });
            } else {
                $('#location_id').empty().append('<option value="">Select Location</option>');
            }
        }

        function fetchUnits(location_id, preselectedUnitId, callback) {
            if (location_id) {
                $.ajax({
                    url: "{{ admin_url('unit/ajax-list/') }}" + location_id + '/' + preselectedUnitId,
                    type: 'GET',
                    dataType: 'json',
                    success: function(data) {
                        $('#unit_id').empty().append('<option value="">Select Unit</option>');
                        $.each(data, function(key, value) {
                            var selected = (value.id == preselectedUnitId) ? 'selected' :
                                '';
                            $('#unit_id').append('<option value="' + value.id + '" ' +
                                selected + '>' + value.name + '</option>');
                        });
                        if (callback) callback();
                    }
                });
            } else {
                $('#unit_id').empty().append('<option value="">Select Unit</option>');
            }
        }
    });
    $(function() {
        $.validator.addMethod("pattern", function(value, element, param) {
            if (this.optional(element)) return true;
            if (typeof param === "string") param = new RegExp(param);
            return param.test(value);
        }, "Invalid format.");
        $('#departmentedit').validate({
            rules: {
                company_id: {
                    required: true,
                },
                location_id: {
                    required: true,
                },
                unit_id: {
                    required: true,
                },
                department_name: {
                    required: true,
                    minlength: 3,
                    maxlength: 70,
                    pattern: /^[a-zA-Z0-9]{3}[a-zA-Z0-9\s\-_'"()]*$/,
                    remote: {
                        url: "{{ admin_url('department/unique') }}",
                        type: 'post',
                        data: {
                            _token: "{{ csrf_token() }}",
                            company_id: function() {
                                return $('#company_id').val();
                            },
                            location_id: function() {
                                return $('#location_id').val();
                            },
                            unit_id: function() {
                                return $('#unit_id').val();
                            },
                            department_name: function() {
                                return $('#department_name').val();
                            },
                            id: function() {
                                return $('#id').val();
                            }
                        }
                    }
                },

            },
            messages: {
                company_id: {
                    required: "{{ __('Company Name is Required') }}",
                },
                location_id: {
                    required: "{{ __('Location Name is Required') }}",
                },
                unit_id: {
                    required: "{{ __('Unit Name is Required') }}",
                    minlength: "{{ __('common.validate_min_length') }}",
                },
                department_name: {
                    required: "{{ __('Department  Name is Required') }}",
                    minlength: "{{ __('common.validate_min_length') }}",
                    maxlength: "Maximum Characters should not exceed 70",
                    pattern: "The first three characters must be alphanumeric.",
                    remote: "{{ __('Department Name should be unique') }}"
                },

            },
            errorElement: 'span',
            errorPlacement: function(error, element) {
                error.addClass('invalid-feedback');
                element.closest('.form-input').append(error);
            },
            highlight: function(element, errorClass, validClass) {
                $(element).addClass('is-invalid');
            },
            unhighlight: function(element, errorClass, validClass) {
                $(element).removeClass('is-invalid');
            },
            submitHandler: function(form) {
                form.submit();
            },
            invalidHandler: function(event, validator) {
                var errors = validator.numberOfInvalids();
                validator.errorList.forEach(function(error) {});
            }
        });
    });
</script>
@endpush