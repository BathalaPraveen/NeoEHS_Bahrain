@extends('admin.layouts.layout')
@section('title', __('waste_management.vendor_edit_title'))
@section('pageurl', admin_url('waste_vendor/list'))
@section('content')
    <style>
        .require::after {
            content: ' *';
            color: red;
        }

        .mb-3 {
            margin-bottom: 1.5rem !important;
        }

        .fa {
            color: #fff !important;
            font-size: 10px;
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
                            <li class="breadcrumb-item" aria-current="page">{{ __('waste_management.waste_management_title') }}</li>
                            <li class="breadcrumb-item" aria-current="page">{{ __('waste_management.sub_category') }}</li>
                            <li class="breadcrumb-item active" aria-current="page">{{ __('waste_management.sub_category_add') }}</li>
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
                                            <h5 class="card-title">{{ __('waste_management.vendor_edit_title') }}</h5>
                                        </div>
                                        <div class="ms-auto">
                                            <x-button-back href="{{ admin_url('waste_vendor/list') }}"></x-button-back>
                                        </div>
                                    </div>
                                </div>
                                <hr />
                                <div class="basic-form">
                                    <form method="POST" id="wasteedit"
                                        action="{{ admin_url('waste_vendor/edit/submit') }}" enctype="multipart/form-data">
                                        @csrf
                                        <div class="row">
                                            <div>
                                                <div class="row g-3 border rounded m-2 p-2 pb-4 ">
                                                    <label for="" class="fw-bold p-2 bg-primary"
                                                        style="color:white; font-size:18px;" id="card-header-box">{{ __('waste_management.reporter_details') }}</label>
                                                    <div class="col-md-4">
                                                        <div class="form-group form-input">
                                                            <label class="form-label">{{ __('common.reporter_name') }}</label>
                                                            <input type="text" readonly name="obs_reporter"
                                                                id='obs_reporter' class="form-control"
                                                                value="{{ $username }}">
                                                        </div>
                                                        <input type="hidden" name="atar_report_id" id="atar_report_id"
                                                            value={{ $user_id }}>
                                                    </div>
                                                    <div class="col-md-4">
                                                        <div class="form-group form-input">
                                                            <label class="form-label">{{ __('common.des_name') }}</label>
                                                            <input type="text" readonly name="DES_NAME" id='DES_NAME'
                                                                class="form-control" value="{{ $Designation }}">
                                                        </div>
                                                    </div>
                                                    <input type="hidden" name="atar_desg_id" id="atar_desg_id"
                                                        value={{ $Desig_id }}>
                                                    <div class="col-md-4">
                                                        <div class="form-group form-input">
                                                            <label class="form-label">{{ __('common.reported_date_time') }}</label>
                                                            <input type="text" readonly name="atar_report_datetime"
                                                                id='obs_reporter' class="form-control"
                                                                value="{{ DisplayDatetimeformat($currentDateTime) }}">
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div>
                                                <div class="row g-3 border rounded m-2 p-2 pb-4 ">
                                                    <label for="" class="fw-bold p-2 bg-primary"
                                                        style=" color:white; font-size:18px;" id="card-header-box">{{ __('common.operating_management_details') }}</label>
                                                    <div class="col-md-4">
                                                        <div class="form-group form-input">
                                                            <label
                                                                class="form-label require">{{ __('common.company_name') }}</label>
                                                            <select name="cont_company" id="cont_company"
                                                                class=" form-control select2" style="width: 100%">
                                                                <option value="">{{ __('common.select_comp') }}
                                                                </option>
                                                                @foreach ($companyList as $list)
                                                                    <option value="{{ encryptId($list->id) }}"
                                                                        @if ($vendorData->vendor_comp_id == $list->id) selected @endif>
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
                                                                <option value="">{{ __('common.select_loc') }}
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
                                                                <option value="">{{ __('common.select_unit') }}
                                                                </option>
                                                            </select>
                                                            <span class="text-danger cont_unit_error"
                                                                style="font-size: 12px;"></span>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-4">
                                                        <div class="form-group form-input">
                                                            <label
                                                                class="form-label require">{{ __('common.dept_name') }}</label>
                                                            <select name="cont_dept" id="cont_dept"
                                                                class=" form-control select2" style="width: 100%">
                                                                <option value="">{{ __('common.select_dept') }}
                                                                </option>
                                                            </select>
                                                            <span class="text-danger cont_dept_error"
                                                                style="font-size: 12px;"></span>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div>
                                                <div class="row g-3 border rounded m-2 p-2 pb-4 ">
                                                    <label for="" class="fw-bold p-2 bg-primary"
                                                        style="color:white; font-size:18px;" id="card-header-box">
                                                        {{ __('waste_management.vendor_details') }}
                                                    </label>
                                                    <div class="col-md-4">
                                                        <div class="form-group form-input">
                                                            <label class="form-label require">{{ __('waste_management.vendor_name_label') }}</label>
                                                            <input type="text" class="form-control" id="vendorName"
                                                                value="{{ $vendorData->vendor_name ?? ' ' }}"
                                                                name="vendor_name" required>
                                                        </div>
                                                    </div>
                                                    <input type="hidden" name="vendor_auto_id" id="vendor_auto_id"
                                                        value={{ encryptId($vendorData->vendor_auto_id) ?? ' ' }}>
                                                    <div class="col-md-4">
                                                        <div class="form-group form-input">
                                                            <label class="form-label require">{{ __('waste_management.vendor_category') }}</label>
                                                            <select name="main_category_id" id="mainCategory"
                                                                class="form-control select2" style="width: 100%">
                                                                <option value="">{{ __('waste_management.choose_category') }}</option>
                                                                @foreach ($mainCategories as $category)
                                                                    <option value="{{ $category->was_main_cat_id }}"
                                                                        @if (!empty($vendorData) && encryptId($category->was_main_cat_id) == encryptId($vendorData->vendor_category_id)) selected @endif>
                                                                        {{ $category->was_main_cat_name }}
                                                                    </option>
                                                                @endforeach
                                                            </select>
                                                            <span class="text-danger cont_company_error"
                                                                style="font-size: 12px;"></span>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-4">
                                                        <label for="contactPerson" class="form-label">{{ __('waste_management.contact_person') }}</label>
                                                        <input type="text" class="form-control" id="contactPerson"
                                                            name="contact_person"
                                                            value="{{ $vendorData->vendor_contact_person ?? ' ' }}">
                                                    </div>
                                                    <div class="col-md-4">
                                                        <label for="telephone" class="form-label">{{ __('waste_management.telephone_number') }}</label>
                                                        <input type="tel" class="form-control" id="telephone"
                                                            name="telephone"
                                                            value="{{ $vendorData->vendor_tel_num ?? ' ' }}">
                                                    </div>
                                                    <div class="col-md-4">
                                                        <label for="address1" class="form-label">{{ __('waste_management.address_1') }}</label>
                                                        <input type="text" class="form-control" id="address1"
                                                            name="address_1"
                                                            value="{{ $vendorData->vendor_addr1 ?? ' ' }}">
                                                    </div>
                                                    <div class="col-md-4">
                                                        <label for="address2" class="form-label">{{ __('waste_management.address_2') }}</label>
                                                        <input type="text" class="form-control" id="address2"
                                                            name="address_2"
                                                            value="{{ $vendorData->vendor_addr2 ?? ' ' }}">
                                                    </div>
                                                    <div class="col-md-4">
                                                        <label for="city" class="form-label">{{ __('waste_management.city') }}</label>
                                                        <input type="text" class="form-control" id="city"
                                                            name="city" value="{{ $vendorData->vendor_city ?? ' ' }}">
                                                    </div>
                                                    <div class="col-md-4">
                                                        <label for="state" class="form-label">{{ __('waste_management.state') }}</label>
                                                        <input type="text" class="form-control" id="state"
                                                            name="state"
                                                            value="{{ $vendorData->vendor_state ?? ' ' }}">
                                                    </div>
                                                    <div class="col-md-4">
                                                        <label for="country" class="form-label">{{ __('waste_management.country') }}</label>
                                                        <input type="text" class="form-control" id="country"
                                                            name="country"
                                                            value="{{ $vendorData->vendor_country ?? ' ' }}">
                                                    </div>
                                                    <div class="col-md-4">
                                                        <label for="zipcode" class="form-label">{{ __('waste_management.zipcode') }}</label>
                                                        <input type="text" class="form-control" id="zipcode"
                                                            name="zipcode"
                                                            value="{{ $vendorData->vendor_zipcode ?? ' ' }}">
                                                    </div>
                                                </div>
                                            </div>
                                            <hr>
                                            <div class="submit-button" style="text-align: center;">
                                                <input type="hidden" name="action_type" id="action_type"
                                                    value="1">
                                                <x-button-submit class="submit" attr_sub="1"></x-button-submit>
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
            var initialCompanyId = $('#cont_company').val();
            var preselectedLocationId = "{{ encryptId($vendorData->vendor_spec_loc_id) ?? '0' }}";
            var preselectedUnitId = "{{ encryptId($vendorData->vendor_loc_id) ?? '0' }}";
            var preselectedDepartmentId = "{{ encryptId($vendorData->vendor_dept_id) ?? '0' }}";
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
                            console.log("Fetched Locations:", data);
                            console.log("Preselected Location ID:", preselectedLocationId);
                            $('#cont_location').empty().append(
                                '<option value="">{{ __('common.select_loc') }}</option>');
                            $.each(data, function(key, value) {
                                console.log("Comparing:", value.id, "with",
                                    preselectedLocationId);
                                var selected = (String(value.id).trim() === String(
                                    preselectedLocationId).trim()) ? 'selected' : '';
                                console.log("Result:", selected);
                                $('#cont_location').append('<option value="' + value.id + '" ' +
                                    selected + '>' + value.name + '</option>');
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
                        url: "{{ admin_url('unit/ajax-list/') }}" + cont_location + '/' +
                            preselectedUnitId,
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
      $.validator.setDefaults({
    ignore: []
});

$(document).ready(function() {

    var validator = $('#wasteedit').validate({
        ignore: [],
        rules: {
            cont_company: { required: true },
            cont_location: { required: true },
            cont_unit: { required: true },
            cont_dept: { required: true },
            vendor_name: { required: true,
                normalizer: function(value) {
                    return $.trim(value);
                }
             },
            main_category_id: { required: true }
        },
        messages: {
            cont_company: { required: "{{ __('waste_management.company_name_required') }}" },
            cont_location: { required: "{{ __('waste_management.location_name_required') }}" },
            cont_unit: { required: "{{ __('waste_management.unit_name_required') }}" },
            cont_dept: { required: "{{ __('waste_management.department_name_required') }}" },
            vendor_name: { required: "{{ __('waste_management.vendor_name_required') }}" },
            main_category_id: { required: "{{ __('waste_management.vendor_category_required') }}" }
        },
        errorElement: 'span',
        errorClass: 'invalid-feedback',
        highlight: function(element) {
            $(element).addClass('is-invalid');
        },
        unhighlight: function(element) {
            $(element).removeClass('is-invalid');
        },
        errorPlacement: function(error, element) {

            if (element.hasClass('select2-hidden-accessible')) {
                error.insertAfter(element.next('.select2'));
            } else {
                error.insertAfter(element);
            }
        },
        submitHandler: function(form) {
            form.submit();
        }
    });

    // 🔥 IMPORTANT: Fix select2 validation refresh
    $('.select2').on('change', function () {
        $(this).valid();
    });

});


    </script>
@endpush
