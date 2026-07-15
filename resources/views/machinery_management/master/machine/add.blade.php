@extends('admin.layouts.layout')
@section('title', __('machinery.add_machine'))
@section('pageurl', admin_url('machinary/machine'))
@section('content')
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
                            <li class="breadcrumb-item" aria-current="page">{{ __('machinery.machinery_management') }}</li>
                            <li class="breadcrumb-item" aria-current="page"><a href="{{ admin_url('machinary/machine') }}"
                                    class="">{{ __('machinery.machine_list') }}</a></li>
                            <li class="breadcrumb-item active" aria-current="page">{{ __('machinery.machine_add') }}</li>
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
                                            <h5 class="card-title">{{ __('machinery.add_machine') }}</h5>
                                        </div>
                                        <div class="ms-auto">
                                            <x-button-back href="{{ admin_url('machinary/machine') }}"></x-button-back>
                                        </div>
                                    </div>
                                </div>
                                <hr />

                                <div class="card">
                                    <div class="card-body">
                                        <div class="basic-form">
                                            <form method="POST" id="machinery_form"
                                                action="{{ admin_url('machinary/machine/add/submit') }}"enctype="multipart/form-data">
                                                @csrf
                                                <div>
                                                    <div class="row g-3 border rounded m-2 p-2 pb-4">
                                                        <label for="" class="fw-bold p-2 bg-primary"
                                                            style="color:white; font-size:18px;" id="card-header-box">{{ __('common.basic_detail') }}</label>
                                                        <div class="col-md-4">
                                                            <div class="form-group form-input">
                                                                <label class="form-label">{{ __('machinery.stock_id') }}</label>
                                                                <input type="text" readonly name="stock_id"
                                                                    id='stock_id' class="form-control"
                                                                    value="{{ $machineuniq }}">
                                                            </div>
                                                            <input type="hidden" name="reported_by" id="reported_by"
                                                                value="{{ $user_id }}">
                                                            <input type="hidden" name="unique_id" id="unique_id"
                                                            value="{{ $machineuniq }}">
                                                        </div>
                                                        <div class="col-md-4">
                                                            <div class="form-group form-input">
                                                                <label class="form-label">{{ __('machinery.reported_by') }}</label>
                                                                <input type="text" readonly name="DES_NAME"
                                                                    id='DES_NAME' class="form-control"
                                                                    value="{{ $username }}">
                                                            </div>
                                                        </div>
                                                        <div class="col-md-4">
                                                            <div class="form-group form-input">
                                                                <label class="form-label">{{ __('common.reported_date_time') }}</label>
                                                                <input type="text" readonly name="reported_date"
                                                                    id='reported_date' class="form-control"
                                                                    value="{{ Displaydatetimeformat($currentDateTime) }}">
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div>
                                                    <div class="row g-3 border rounded m-2 my-1 p-2 pb-4">
                                                        <label for="" class="fw-bold p-2 bg-primary"
                                                            style="color:white; font-size:18px;"
                                                            id="card-header-box">{{ __('common.operating_management_details') }}</label>
                                                        <div class="col-md-3">
                                                            <div class="form-group form-input">
                                                                <label
                                                                    class="form-label require">{{ __('common.company_name') }}</label>
                                                                <select name="cont_company" id="cont_company"
                                                                    class=" form-control select2" style="width: 100%">
                                                                    <option value="">
                                                                        {{ __('common.select_comp') }}</option>
                                                                    @foreach ($companyList as $company)
                                                                        <option value="{{ encryptId($company->id) }}">
                                                                            {{ $company->company_name }}</option>
                                                                    @endforeach
                                                                </select>
                                                                <span class="text-danger cont_company_error"
                                                                    style="font-size: 12px;"></span>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-3">
                                                            <div class="form-group form-input">
                                                                <label
                                                                    class="form-label require">{{ __('common.loc_name') }}</label>
                                                                <select name="cont_location" id="cont_location"
                                                                    class=" form-control select2" style="width: 100%">
                                                                    <option value="">
                                                                        {{ __('common.select_loc') }}</option>
                                                                </select>
                                                                <span class="text-danger cont_location_error"
                                                                    style="font-size: 12px;"></span>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-3">
                                                            <div class="form-group form-input">
                                                                <label
                                                                    class="form-label require">{{ __('common.unit_name') }}</label>
                                                                <select name="cont_unit" id="cont_unit"
                                                                    class=" form-control select2" style="width: 100%">
                                                                    <option value="">
                                                                        {{ __('common.select_unit') }}</option>
                                                                </select>
                                                                <span class="text-danger cont_unit_error"
                                                                    style="font-size: 12px;"></span>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-3">
                                                            <div class="form-group form-input">
                                                                <label
                                                                    class="form-label require">{{ __('common.dept_name') }}</label>
                                                                <select name="cont_dept" id="cont_dept"
                                                                    class=" form-control select2" style="width: 100%">
                                                                    <option value="">
                                                                        {{ __('common.select_dept') }}</option>
                                                                </select>
                                                                <span class="text-danger cont_dept_error"
                                                                    style="font-size: 12px;"></span>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div>
                                                    <div class="row g-3 border rounded m-2 my-2 p-2 pb-4">
                                                        <label for="" class="fw-bold p-2 bg-primary"
                                                            style="color:white; font-size:18px;"
                                                            id="card-header-box">{{ __('machinery.machine_list_detail') }}</label>

                                                        <div class="col-md-4">
                                                            <div class="form-group form-input ">
                                                                <label class="form-label require">{{ __('machinery.machine_name') }}</label>
                                                                <input type="text" name="machine_name"
                                                                    id='machine_name' class="form-control"
                                                                    placeholder="{{ __('machinery.enter_machine_name') }}">
                                                            </div>
                                                        </div>
                                                        <div class="col-md-4">
                                                            <div class="form-group form-input ">
                                                                <label class="form-label">{{ __('machinery.model_name') }}</label>
                                                                <input type="text" name="model_name" id='model_name'
                                                                    class="form-control" placeholder="{{ __('machinery.enter_model_name') }}">
                                                            </div>
                                                        </div>
                                                        <div class="col-md-4">
                                                            <div class="form-group form-input ">
                                                                <label class="form-label">{{ __('machinery.machine_no') }}</label>
                                                                <input type="text" name="machine_no" id='machine_no'
                                                                    class="form-control"
                                                                    placeholder="{{ __('machinery.enter_machine_number') }}">
                                                            </div>
                                                        </div>
                                                        <div class="col-md-4">
                                                            <div class="form-group form-input">
                                                                <label class="form-label require">{{ __('machinery.supplier_name') }}</label>
                                                                <select name="supplier" id="supplier"
                                                                    class=" form-control select2" style="width: 100%">
                                                                    <option value="">
                                                                        {{ __('machinery.select_supplier_name') }}</option>
                                                                    @foreach ($supplierList as $supplier)
                                                                        <option value="{{ encryptId($supplier->id) }}">
                                                                            {{ $supplier->company_name }}</option>
                                                                    @endforeach
                                                                </select>
                                                                <span class="text-danger supplier_error"
                                                                    style="font-size: 12px;"></span>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-4">
                                                            <div class="form-group form-input ">
                                                                <label class="form-label">{{ __('machinery.manufacturer_name') }}</label>
                                                                <input type="text" name="manufacturer_name"
                                                                    id='manufacturer_name' class="form-control"
                                                                    placeholder="{{ __('machinery.enter_manufacturer_name') }}">
                                                            </div>
                                                        </div>
                                                        <div class="col-md-4 form-input">
                                                            <label class="form-label">{{ __('machinery.manufacturing_date') }}</label>
                                                            <input type="text" name="machine_date" id="machine_date"
                                                                class="form-control">
                                                            <span class="text-danger other_cert_start_date_error"
                                                                style="font-size: 12px;"></span>
                                                        </div>
                                                        <div class="col-md-4 form-input">
                                                            <label class="form-label">{{ __('machinery.insurance_date') }}</label>
                                                            <input type="text" name="insurance_date"
                                                                id="insurance_date" class="form-control">
                                                            <span class="text-danger other_cert_start_date_error"
                                                                style="font-size: 12px;"></span>
                                                        </div>

                                                        <div class="col-md-4">
                                                            <div class="form-group form-input ">
                                                                <label class="form-label ">{{ __('machinery.warrenty_period') }}</label>
                                                                <input type="text" name="warrenty_period"
                                                                    id='warrenty_period' class="form-control"
                                                                    placeholder="{{ __('machinery.enter_warrenty_period') }}">
                                                            </div>
                                                        </div>

                                                        <div class="col-md-4">
                                                            <div class="form-group form-input">
                                                                <label class="form-label ">{{ __('machinery.warrenty_type') }}</label>
                                                                <select name="warrenty_type" id="warrenty_type"
                                                                    class=" form-control select2" style="width: 100%">
                                                                    <option value=""> {{ __('machinery.select_warrenty_type') }}</option>
                                                                    <option value="1">{{ __('machinery.days') }}</option>
                                                                    <option value="2">{{ __('machinery.week') }}</option>
                                                                    <option value="3">{{ __('machinery.month') }}</option>
                                                                    <option value="4">{{ __('machinery.year') }}</option>

                                                                </select>
                                                                <span class="text-danger warrenty_type_error"
                                                                    style="font-size: 12px;"></span>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-12 form-input">
                                                            <label class="form-label">{{ __('common.description') }}</label>
                                                            <textarea name="machine_desc" id="machine_desc" ckedit="ckeditor"></textarea>
                                                        </div>
                                                    </div>

                                                </div>

                                                <div>
                                                    <div class="row g-3 border rounded m-2 my-1 p-2 pb-4">

                                                        <label for="" class="fw-bold p-2 bg-primary"
                                                            style="color:white; font-size:18px;" id="card-header-box">
                                                            {{ __('machinery.photo_details') }}
                                                            <span class="btn btn-xs btn-success float-end addMorcerti"
                                                                id="">
                                                                <i class="fa fa-plus-square"> </i>{{ __('common.add_more') }}
                                                            </span>
                                                        </label>
                                                        <div class="competency-details">
                                                            <div class="row">
                                                                <div class="col-md-4 mt-2">
                                                                    <label class="mb-2">{{ __('common.image_upload') }}</label>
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
                                                                                        class="btn btn-sm btn-primary fileinput-new">{{ __('common.upload_attachment') }}</span>
                                                                                    <span
                                                                                        class="btn btn-sm btn-warning fileinput-exists">{{ __('administration.change') }}</span>
                                                                                    <input type="file"
                                                                                        name="useeafterfix[]"
                                                                                        class="form-control useeafterfix"
                                                                                        accept="image/*"><br>
                                                                                    <span
                                                                                        class="text-danger useeafterfix_error"
                                                                                        style="font-size: 12px;"></span>
                                                                            </div>
                                                                        </div>
                                                                          <div style="font-size: 12px; color: #6c757d;">
                                                                            {{ __('machinery.accepted_formats_jpg_png_gif') }}
                                                                        </div>
                                                                        <span class="error fileuploaderror"></span>
                                                                    </div><br>
                                                                </div>
                                                            </div>
                                                        </div>

                                                    </div>
                                                </div>

                                                <hr>
                                                <div class="submit-button" style="text-align: center;">
                                                    <x-button-submit class="submit"></x-button-submit>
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
        CKEDITOR.replace('machine_desc', {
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
                                        <span class="btn btn-sm btn-primary fileinput-new">{{ __('common.upload_attachment') }}</span>
                                        <span class="btn btn-sm btn-warning fileinput-exists">{{ __('administration.change') }}</span>
                                        <input type="file" name="useeafterfix[]" class="form-control useeafterfix" accept="image/*"><br>
                                        <span class="text-danger useeafterfix_error" style="font-size: 12px;"></span>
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
        $(document).ready(function() {
            $("#machine_date").val('');
            let today = new Date();
            let pastTwoDays = new Date();
            pastTwoDays.setDate(today.getDate() - 2);
            $("#machine_date").datepicker({
                autoclose: true,
                format: 'dd-mm-yyyy',
                todayHighlight: true,
                // startDate: pastTwoDays,
                // endDate: today
            });
            $("#machine_date").on('focus', function() {
                $(this).val('');
            });
        });
        $(document).ready(function() {
            $("#insurance_date").val('');
            let today = new Date();
            let pastTwoDays = new Date();
            pastTwoDays.setDate(today.getDate() - 2);
            $("#insurance_date").datepicker({
                autoclose: true,
                format: 'dd-mm-yyyy',
                todayHighlight: true,
                // startDate: pastTwoDays,
                // endDate: today
            });
            $("#insurance_date").on('focus', function() {
                $(this).val('');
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
                        $('#cont_location').empty().append('<option value="">{{ __('machinery.select_location') }}</option>');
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
                $('#cont_location').empty().append('<option value="">{{ __('machinery.select_location') }}</option>');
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
                        $('#cont_unit').empty().append('<option value="">{{ __('machinery.select_unit_plain') }}</option>');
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
                $('#cont_unit').empty().append('<option value="">{{ __('machinery.select_unit_plain') }}</option>');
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
                            '<option value="">{{ __('machinery.select_department_plain') }}</option>');
                        $.each(data, function(key, value) {
                            $('#cont_dept').append('<option value="' + value.id + '">' +
                                value
                                .name + '</option>');
                        });
                        $('#cont_dept').trigger('change.');
                    },
                    error: function(xhr) {
                        alert('{{ __('common.er_fet_dep') }}');
                    }
                });
            } else {
                $('#cont_dept').empty().append('<option value="">{{ __('machinery.select_department_plain') }}</option>');
                $('#cont_dept').trigger('change.');
            }
        });
         $(document).ready(function() {
            $(document).on('submit', '#machinery_form', function(e) {
                e.preventDefault();
            });
            $('#machinery_form').validate({
                rules: {
                    cont_company: {
                        required: true,
                    },
                    cont_location: {
                        required: true,
                    },
                    cont_unit: {
                        required: true,
                    },
                    cont_dept: {
                        required: true,
                    },
                    supplier: {
                        required: true,
                    },
                    machine_name: {
                        required: true,
                        minlength: 3,
                        normalizer: function(value) {
                            return $.trim(value);
                        },

                    },
                },
                messages: {
                    cont_company: {
                        required: "{{ __('administration.compname_req') }}",
                    },
                    cont_location: {
                        required: "{{ __('administration.location_name_req') }}",
                    },
                    cont_unit: {
                        required: "{{ __('administration.unitname_req') }}",
                    },
                    cont_dept: {
                        required: "{{ __('administration.location_name_req') }}",
                    },
                    supplier: {
                        required: "{{ __('machinery.supplier_name_required_js') }}",
                    },

                     machine_name: {
                        required: "{{ __('machinery.machine_name_required_js') }}",
                        minlength: "{{ __('common.validate_min_length') }}"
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
                    if ($(form).valid()) {
                        form
                            .submit();
                    }
                    return false;
                }
            });
        });
    </script>
@endpush