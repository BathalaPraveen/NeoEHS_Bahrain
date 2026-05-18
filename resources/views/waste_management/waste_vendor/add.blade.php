@extends('admin.layouts.layout')
@section('title', 'Vendor Add')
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
                            <li class="breadcrumb-item" aria-current="page">Waste Management</li>
                            <li class="breadcrumb-item" aria-current="page">Sub Catergory</li>
                            <li class="breadcrumb-item active" aria-current="page">Sub Catergory Add</li>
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
                                            <h5 class="card-title">Add Vendor</h5>
                                        </div>
                                        <div class="ms-auto">
                                            <x-button-back href="{{ admin_url('waste_vendor/list') }}"></x-button-back>
                                        </div>
                                    </div>
                                </div>
                                <hr />
                                <div class="basic-form">
                                    <form method="POST" id="wasteadd"
                                        action="{{ admin_url('waste_vendor/add/submit') }}" enctype="multipart/form-data">
                                        @csrf
                                        <div class="row">
                                            <div>
                                                <div class="row g-3 border rounded m-2 p-2 pb-4 ">
                                                    <label for="" class="fw-bold p-2 bg-primary"
                                                        style="color:white; font-size:18px;" id="card-header-box">Reporter
                                                        Details</label>
                                                    <div class="col-md-4">
                                                        <div class="form-group form-input">
                                                            <label class="form-label">Reporter Name</label>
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
                                                            <label class="form-label">Reported Date and Time</label>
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
                                                        style=" color:white; font-size:18px;" id="card-header-box">Operating
                                                        Management Details</label>
                                                    <div class="col-md-4">
                                                        <div class="form-group form-input">
                                                            <label
                                                                class="form-label require">{{ __('common.company_name') }}</label>
                                                            <select name="cont_company" id="cont_company"
                                                                class=" form-control select2" style="width: 100%">
                                                                <option value="">{{ __('common.select_comp') }}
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
                                                    <label for="" class="fw-bold p-2  bg-primary"
                                                        style="color:white; font-size:18px;" id="card-header-box">
                                                        Vendor Details
                                                    </label>
                                                    <div class="col-md-4">
                                                        <div class="form-group form-input">
                                                            <label class="form-label require">Vendor Name</label>
                                                            <input type="text" class="form-control" id="vendorName"
                                                                name="vendor_name" placeholder="Enter Vendor Name"
                                                                required>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-4">
                                                        <div class="form-group form-input">
                                                            <label class="form-label require">Vendor Category</label>
                                                            <select name="main_category_id" id="mainCategory"
                                                                class="form-control select2" style="width: 100%">
                                                                <option value="">Choose Category</option>
                                                                @foreach ($mainCategories as $category)
                                                                    <option value="{{ $category->was_main_cat_id }}">
                                                                        {{ $category->was_main_cat_name }}</option>
                                                                @endforeach
                                                            </select>
                                                            <span class="text-danger cont_company_error"
                                                                style="font-size: 12px;"></span>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-4">
                                                        <label for="contactPerson" class="form-label">Contact
                                                            Person</label>
                                                        <input type="text" class="form-control" id="contactPerson"
                                                            name="contact_person" placeholder="Enter Contact Person">
                                                    </div>
                                                    <div class="col-md-4">
                                                        <label for="telephone" class="form-label">Telephone Number</label>
                                                        <input type="tel" pattern="\d{10}" maxlength="10"
                                                            class="form-control" id="telephone" name="telephone"
                                                            placeholder="Enter 10-digit phone number">
                                                    </div>
                                                    <div class="col-md-4">
                                                        <label for="address1" class="form-label">Address 1</label>
                                                        <input type="text" class="form-control" id="address1"
                                                            name="address_1" placeholder="Enter Address 1">
                                                    </div>
                                                    <div class="col-md-4">
                                                        <label for="address2" class="form-label">Address 2</label>
                                                        <input type="text" class="form-control" id="address2"
                                                            name="address_2" placeholder="Enter Address 2">
                                                    </div>
                                                    <div class="col-md-4">
                                                        <label for="city" class="form-label">City</label>
                                                        <input type="text" class="form-control" id="city"
                                                            name="city" placeholder="Enter City">
                                                    </div>
                                                    <div class="col-md-4">
                                                        <label for="state" class="form-label">State</label>
                                                        <input type="text" class="form-control" id="state"
                                                            name="state" placeholder="Enter State">
                                                    </div>
                                                    <div class="col-md-4">
                                                        <label for="country" class="form-label">Country</label>
                                                        <input type="text" class="form-control" id="country"
                                                            name="country" placeholder="Enter Country">
                                                    </div>
                                                    <div class="col-md-4">
                                                        <label for="zipcode" class="form-label">Zipcode</label>
                                                        <input type="text" class="form-control" id="zipcode"
                                                            name="zipcode" placeholder="Enter ZipCode">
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
        $(document).on('change', '#cont_company', function() {
            var companyId = $(this).val();
            if (companyId) {
                $.ajax({
                    url: "{{ admin_url('location/ajax-list') }}/" + companyId + "/0",
                    type: 'GET',
                    dataType: 'json',
                    success: function(data) {
                        $('#cont_location').empty().append('<option value="">Select Location</option>');
                        $.each(data, function(key, value) {
                            $('#cont_location').append('<option value="' + value.id + '">' +
                                value
                                .name + '</option>');
                        });
                        $('#cont_location').trigger('change.');
                    },
                    error: function(xhr) {
                        alert('Error fetching locations. Please try again.');
                    }
                });
            } else {
                $('#cont_location').empty().append('<option value="">Select Location</option>');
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
                        $('#cont_unit').empty().append('<option value="">Select Unit</option>');
                        $.each(data, function(key, value) {
                            $('#cont_unit').append('<option value="' + value.id + '">' + value
                                .name + '</option>');
                        });
                        $('#cont_unit').trigger('change.');
                    },
                    error: function(xhr) {
                        alert('Error fetching unit. Please try again.');
                    }
                });
            } else {
                $('#cont_unit').empty().append('<option value="">Select Unit</option>');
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
                            '<option value="">Select Department</option>');
                        $.each(data, function(key, value) {
                            $('#cont_dept').append('<option value="' + value.id + '">' +
                                value
                                .name + '</option>');
                        });
                        $('#cont_dept').trigger('change.');
                    },
                    error: function(xhr) {
                        alert('Error fetching Department. Please try again.');
                    }
                });
            } else {
                $('#cont_dept').empty().append('<option value="">Select Department</option>');
                $('#cont_dept').trigger('change.');
            }
        });
        $.validator.setDefaults({
            ignore: []
        });
      $(document).ready(function() {

    $('#wasteadd').validate({
        ignore: [],
        rules: {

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
            vendor_name: {
                required: true,
                minlength:3,
                maxlength:25,
                normalizer: function(value) {
                    return value.replace(/<[^>]*>/g, '').trim();
                }
            },
            main_category_id: {
                required: true
            }

        },
        messages: {
            cont_company: {
                required: "Company Name is Required"
            },
            cont_location: {
                required: "Location Name is Required"
            },
            cont_unit: {
                required: "Unit Name is Required"
            },
            cont_dept: {
                required: "Department Name is Required"
            },
            vendor_name: {
                required: "Vendor Name is Required",
                minlength: "Vendor Name must be at least 3 characters",
                maxlength: "Vendor Name must not exceed 25 characters"
            },
            main_category_id: {  
                required: "Vendor Category is Required"
            }
        },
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
    });

});
    </script>
@endpush
