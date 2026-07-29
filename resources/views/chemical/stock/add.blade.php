@extends('admin.layouts.layout')
@section('title', __('chemical.add_chem_stock'))
@section('pageurl', admin_url('chemical/stock'))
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
                            <li class="breadcrumb-item" aria-current="page">{{ __('chemical.chem_mang') }}</li>
                            <li class="breadcrumb-item" aria-current="page"><a href="{{ admin_url('chemical/stock') }}"
                                    class="">{{ __('chemical.chem_mang_list') }}</a></li>
                            <li class="breadcrumb-item active" aria-current="page">{{ __('chemical.add_chem_stock') }}</li>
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
                                            <h5 class="card-title">{{ __('chemical.add_chem_stock') }}</h5>
                                        </div>
                                        <div class="ms-auto">
                                            <x-button-back href="{{ admin_url('chemical/stock') }}"></x-button-back>
                                        </div>
                                    </div>
                                </div>
                                <hr />
                                <div class="card">
                                    <div class="card-body">
                                        <div class="basic-form">
                                            <form method="POST" id="safetppeadd"
                                                action="{{ admin_url('chemical/add_stock/submit') }}"
                                                enctype="multipart/form-data">
                                                @csrf
                                                <div class="row">
                                                    <div>
                                                        <div class="row g-3 border rounded m-2 p-2 pb-4">
                                                            <label for="" class="fw-bold p-2 bg-primary"
                                                                style="color:white; font-size:18px;"
                                                                id="card-header-box">{{ __('common.basic_detail') }}</label>
                                                            <div class="col-md-4">
                                                                <div class="form-group form-input">
                                                                    <label
                                                                        class="form-label">{{ __('chemical.stock_id') }}</label>
                                                                    <input type="text" readonly name="stock_id"
                                                                        id='stock_id' class="form-control"
                                                                        value="{{ $stockuniq }}">
                                                                </div>
                                                                <input type="hidden" name="reported_by" id="reported_by"
                                                                    value="{{ $user_id }}">
                                                            </div>
                                                            <div class="col-md-4">
                                                                <div class="form-group form-input">
                                                                    <label
                                                                        class="form-label">{{ __('common.reporter_name') }}</label>
                                                                    <input type="text" readonly name="DES_NAME"
                                                                        id='DES_NAME' class="form-control"
                                                                        value="{{ $username }}">
                                                                </div>
                                                            </div>
                                                            <div class="col-md-4">
                                                                <div class="form-group form-input">
                                                                    <label
                                                                        class="form-label">{{ __('common.reported_date_time') }}</label>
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
                                                        <div class="row g-3 border rounded m-2 my-1 p-2 pb-4">
                                                            <label for="" class="fw-bold p-2 bg-primary"
                                                                style=" color:white; font-size:18px;"
                                                                id="card-header-box">{{ __('chemical.supplier_details') }}
                                                            </label>
                                                            <div class="d-flex justify-content-center">
                                                                <div class="col-md-4">
                                                                    <div class="form-group form-input">
                                                                        <label
                                                                            class="form-label require">{{ __('chemical.supplier_comp_name') }}</label>
                                                                        <select name="supplier" id="supplier"
                                                                            class="form-control select2"
                                                                            style="width: 100%">
                                                                            <option value="">
                                                                                {{ __('chemical.select_supplier_com_name') }}
                                                                            </option>
                                                                            @foreach ($supplier as $key => $value)
                                                                                <option value="{{ $value->id }}">
                                                                                    {{ $value->company_name }}</option>
                                                                            @endforeach
                                                                        </select>
                                                                        <span class="text-danger cont_company_error"
                                                                            style="font-size: 12px;"></span>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="row g-3 border rounded m-2 my-1 p-2 pb-4 "
                                                            id="stock-section">
                                                            <label for="" class="fw-bold p-2 bg-primary"
                                                                style="color:white; font-size:18px;"
                                                                id="card-header-box">{{ __('chemical.chem_item_list') }}
                                                                <span class="btn btn-xs btn-success float-end addMorcerti"
                                                                    id="">
                                                                    <i
                                                                        class="fa fa-plus-square">{{ __('common.add_more') }}</i>
                                                                </span>
                                                            </label>
                                                            <div
                                                                class="position-relative border p-3 mb-3 rounded addmoreform">
                                                                <div class="row ">
                                                                    <div class="col-md-4">
                                                                        <div class="form-group form-input">
                                                                            <label
                                                                                class="form-label require">{{ __('chemical.cat') }}</label>
                                                                            <select name="category[1]" id="category"
                                                                                class="form-control select2 cat_id"
                                                                                style="width: 100%">
                                                                                <option value="">
                                                                                    {{ __('chemical.select_cat') }}
                                                                                </option>
                                                                                @foreach ($category as $key => $value)
                                                                                    <option value="{{ $value->id }}">
                                                                                        {{ $value->category }}</option>
                                                                                @endforeach
                                                                            </select>
                                                                            <span class="text-danger cont_company_error"
                                                                                style="font-size: 12px;"></span>
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-md-4">
                                                                        <div class="form-group form-input">
                                                                            <label class="form-label require ">
                                                                                {{ __('chemical.subcat') }}</label>
                                                                            <select name="subcategory[1]" id="subcategory"
                                                                                class="form-control select2 subcat"
                                                                                style="width: 100%">
                                                                                <option value="">
                                                                                    {{ __('chemical.select_subcat') }}
                                                                                </option>
                                                                            </select>
                                                                            <span class="text-danger cont_company_error"
                                                                                style="font-size: 12px;"></span>
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-md-4">
                                                                        <div class="form-group form-input">
                                                                            <label class="form-label require">
                                                                                {{ __('chemical.chemical') }}
                                                                            </label>
                                                                            <select name="chemical[1]" id="chemical"
                                                                                class="form-control select2 chem"
                                                                                style="width: 100%">
                                                                                <option value="">
                                                                                    {{ __('chemical.select_chem') }}
                                                                                </option>
                                                                            </select>
                                                                            <span class="text-danger cont_company_error"
                                                                                style="font-size: 12px;"></span>
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-md-4 mt-2">
                                                                        <div class="form-group form-input">
                                                                            <label
                                                                                class="form-label require">{{ __('chemical.quantity_lit') }}</label>
                                                                            <input type="number" name="quantity[1]"
                                                                                id='quantity' class="form-control"
                                                                                placeholder=" Enter Quantity"
                                                                                min="1" step="1"
                                                                                oninput="this.value = this.value.replace(/[^0-9]/g, '').replace(/^0+/, '');"
                                                                                onkeydown="return event.key !== 'e' && event.key !== '-' && event.key !== '.'">
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-md-4 mt-2">
                                                                        <div class="form-group form-input">
                                                                            <label
                                                                                class="form-label require">{{ __('chemical.purchase_date') }}</label>
                                                                            <input type="date" name="purchase_date[1]"
                                                                                class="form-control purchase-date">
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-md-4 mt-2">
                                                                        <div class="form-group form-input">
                                                                            <label
                                                                                class="form-label require">{{ __('chemical.expiry_date') }}</label>
                                                                            <input type="date" name="expiry_date[1]"
                                                                                class="form-control expiry-date">
                                                                        </div>
                                                                    </div>
                                                                    {{--
                                                        <hr> --}}
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="submit-button" style="text-align:center;">
                                                            <x-button-submit class="submit"
                                                                attr_sub="1"></x-button-submit>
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
        $(document).ready(function() {
            $('#resetform').on('click', function(e) {
                e.preventDefault();
                location.reload();
            });
        });
        $(document).ready(function() {
            $(document).on('change', '.cat_id', function() {
                var catId = $(this).val();
                var row = $(this).closest('.addmoreform');
                var subcategoryDropdown = row.find('.subcat');
                var chemicalDropdown = row.find('.chem');
                subcategoryDropdown.empty().append(
                    '<option value="">{{ __('chemical.select_subcat') }}</option>');
                chemicalDropdown.empty().append(
                    '<option value="">{{ __('chemical.select_chem') }}</option>');
                if (catId) {
                    getSubcategoryData(catId, subcategoryDropdown);
                }
                $(this).valid();
            });
            function getSubcategoryData(catId, subcategoryDropdown, callback) {
                $.ajax({
                    type: 'GET',
                    url: "{{ admin_url('chemical/stock/getsub') }}",
                    data: {
                        catId: catId
                    },
                    success: function(data) {
                        $.each(data, function(index, item) {
                            subcategoryDropdown.append($('<option>', {
                                value: item.id,
                                text: item.subcategory
                            }));
                        });
                        if (typeof callback === 'function') {
                            callback();
                        }
                    },
                    error: function(xhr, status, error) {
                        console.error("Error occurred: ", status, error);
                    }
                });
            }
            $(document).on('change', '.subcat', function() {
                var subcatId = $(this).val();
                var row = $(this).closest('.addmoreform');
                var chemicalDropdown = row.find('.chem');
                chemicalDropdown.empty().append(
                    '<option value="">{{ __('chemical.select_chem') }}</option>');
                if (subcatId) {
                    getChemicalData(subcatId, chemicalDropdown);
                }
                $(this).valid();
            });
            function getChemicalData(subcatId, chemicalDropdown, callback) {
                $.ajax({
                    type: 'GET',
                    url: "{{ admin_url('chemical/stock/getchem') }}",
                    data: {
                        subcatId: subcatId
                    },
                    success: function(data) {
                        $.each(data, function(index, item) {
                            chemicalDropdown.append($('<option>', {
                                value: item.id,
                                text: item.chemical
                            }));
                        });
                        if (typeof callback === 'function') {
                            callback();
                        }
                    },
                    error: function(xhr, status, error) {
                        console.error("Error occurred: ", status, error);
                    }
                });
            }
            $(document).on('change', '.chem', function() {
                $(this).valid();
            });
            $(document).on('submit', '#safetppeadd', function(e) {
                e.preventDefault();
            });
            $('#safetppeadd').validate({
                // FIX: Select2 hides the real <select>; jQuery Validate ignores
                // ":hidden" elements by default, so those fields were skipped.
                ignore: [],
                rules: {
                    'category[1]': {
                        required: true,
                    },
                    'subcategory[1]': {
                        required: true,
                    },
                    'chemical[1]': {
                        required: true,
                    },
                    'quantity[1]': {
                        required: true,
                    },
                    'purchase_date[1]': {
                        required: true,
                    },
                    'expiry_date[1]': {
                        required: true,
                    },
                    cont_company: {
                        required: true
                    },
                    cont_unit: {
                        required: true,
                    },
                    cont_location: {
                        required: true
                    },
                    cont_dept: {
                        required: true
                    },
                    supplier: {
                        required: true
                    }
                },
                messages: {
                    'category[1]': {
                        required: "{{ __('chemical.cat_req') }}",
                    },
                    'subcategory[1]': {
                        required: "{{ __('chemical.subcatreq') }}",
                    },
                    'quantity[1]': {
                        required: "{{ __('chemical.quantity_req') }}",
                    },
                    'chemical[1]': {
                        required: "{{ __('chemical.chem_req') }}",
                    },
                    'purchase_date[1]': {
                        required: "{{ __('chemical.purchase_date_req') }}",
                    },
                    'expiry_date[1]': {
                        required: "{{ __('chemical.expiry_date_req') }}",
                    },
                    cont_company: {
                        required: "{{ __('common.select_comp') }}",
                    },
                    cont_unit: {
                        required: "{{ __('common.select_unit') }}",
                    },
                    supplier: {
                        required: "{{ __('chemical.select_supplier') }}",
                    },
                    cont_location: {
                        required: "{{ __('common.select_loc') }}",
                    },
                    cont_dept: {
                        required: "{{ __('common.select_dept') }}",
                    }
                },
                errorElement: 'span',
                errorPlacement: function(error, element) {
                    error.addClass('invalid-feedback');
                    // FIX: for select2 elements, place the error after the
                    // visible .select2-container instead of after the hidden <select>.
                    if (element.hasClass('select2') || element.hasClass('select2-hidden-accessible')) {
                        error.insertAfter(element.next('.select2-container'));
                    } else {
                        element.closest('.form-input').append(error);
                    }
                },
                highlight: function(element, errorClass, validClass) {
                    $(element).addClass('is-invalid');
                    if ($(element).hasClass('select2')) {
                        $(element).next('.select2-container').find('.select2-selection')
                            .addClass('is-invalid');
                    }
                },
                unhighlight: function(element, errorClass, validClass) {
                    $(element).removeClass('is-invalid');
                    if ($(element).hasClass('select2')) {
                        $(element).next('.select2-container').find('.select2-selection')
                            .removeClass('is-invalid');
                    }
                },
                submitHandler: function(form) {
                    if ($(form).valid()) {
                        form.submit();
                    }
                    return false;
                }
            });
            // FIX: revalidate select2 fields on change (needed since Select2
            // renders its own widget over the hidden native <select>).
            $(document).on('change', '.select2', function() {
                $(this).valid();
            });
            var rowCount = $('.addmoreform').length;
            $('.addMorcerti').click(function() {
                rowCount++;
                let inputGroup = `
             <div class="position-relative border p-3 mb-3 rounded addmoreform">
            <button type="button"
                class="btn btn-sm btn-danger position-absolute"
                style="top: 10px; right: 10px;">
                <i class="fa fa-trash "></i>
            </button>
            <div class="row">
                <div class="col-md-4">
                    <div class="form-group form-input">
                        <label class="form-label require">{{ __('chemical.cat') }}</label>
                        <select name="category[${rowCount}]"
                            class="form-control select2 cat_id"
                            style="width: 100%">
                            <option value="">{{ __('chemical.select_cat') }}</option>
                            @foreach ($category as $key => $value)
                                <option value="{{ $value->id }}">
                                    {{ $value->category }}</option>
                            @endforeach
                        </select>
                        <span class="text-danger cont_company_error"
                            style="font-size: 12px;"></span>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-group form-input">
                        <label class="form-label require">{{ __('chemical.subcat') }}</label>
                        <select name="subcategory[${rowCount}]"
                            class="form-control select2 subcat"
                            style="width: 100%">
                            <option value="">{{ __('chemical.select_subcat') }}</option>
                        </select>
                        <span class="text-danger cont_company_error"
                            style="font-size: 12px;"></span>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-group form-input">
                        <label class="form-label require ">{{ __('chemical.chemical') }}</label>
                        <select name="chemical[${rowCount}]"
                            class="form-control select2 chem"
                            style="width: 100%">
                            <option value="">{{ __('chemical.select_chem') }}</option>
                        </select>
                        <span class="text-danger cont_company_error"
                            style="font-size: 12px;"></span>
                    </div>
                </div>
                <div class="col-md-4 mt-2">
                    <div class="form-group form-input">
                        <label class="form-label require">{{ __('chemical.quantity_lit') }}</label>
                        <input type="number" name="quantity[${rowCount}]"
                            class="form-control"
                            placeholder="{{ __('chemical.quantity_req') }}" min="1" step="1"
                        oninput="this.value = this.value.replace(/[^0-9]/g, '').replace(/^0+/, '');"
                        onkeydown="return event.key !== 'e' && event.key !== '-' && event.key !== '.'">
                    </div>
                </div>
                <div class="col-md-4 mt-2">
                    <div class="form-group form-input">
                        <label class="form-label require">{{ __('chemical.purchase_date') }}
                        </label>
                        <input type="date" name ="purchase_date[${rowCount}]"
                             class="form-control purchase-date">
                    </div>
                </div>
                <div class="col-md-4 mt-2">
                    <div class="form-group form-input">
                        <label class="form-label require">{{ __('chemical.expiry_date') }}</label>
                        <input type="date"
                            name="expiry_date[${rowCount}]" class="form-control expiry-date">
                    </div>
                </div>
            </div>
        </div>
            `;
                $('#stock-section').append(inputGroup);
                $('.select2').select2();
                var catField = $(`select[name="category[${rowCount}]"]`);
                var subcatField = $(`select[name="subcategory[${rowCount}]"]`);
                var chemField = $(`select[name="chemical[${rowCount}]"]`);
                var qtyField = $(`input[name="quantity[${rowCount}]"]`);
                var purchaseField = $(`input[name="purchase_date[${rowCount}]"]`);
                var expiryField = $(`input[name="expiry_date[${rowCount}]"]`);
                catField.rules("add", {
                    required: true,
                    messages: {
                        required: "{{ __('chemical.cat_req') }}"
                    }
                });
                subcatField.rules("add", {
                    required: true,
                    messages: {
                        required: "{{ __('chemical.subcatreq') }}"
                    }
                });
                chemField.rules("add", {
                    required: true,
                    messages: {
                        required: "{{ __('chemical.chem_req') }}"
                    }
                });
                qtyField.rules("add", {
                    required: true,
                    messages: {
                        required: "{{ __('chemical.quantity_req') }}"
                    }
                });
                purchaseField.rules("add", {
                    required: true,
                    messages: {
                        required: "{{ __('chemical.purchase_date_req') }}"
                    }
                });
                expiryField.rules("add", {
                    required: true,
                    messages: {
                        required: "{{ __('chemical.expiry_date_req') }}"
                    }
                });
            });
            $(document).on('click', '.btn-danger', function() {
                $(this).closest('.addmoreform').remove();
            });
        });
        $(document).ready(function() {
            $(document).on('change', '.purchase-date', function() {
                var purchaseDate = $(this).val();
                var expiryInput = $(this).closest('.form-group').parent().next().find('.expiry-date');
                expiryInput.attr('min', purchaseDate);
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
    </script>
@endpush
