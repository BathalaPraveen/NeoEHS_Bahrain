@extends('admin.layouts.layout')
@section('title', __('safety_ppe.stock_add_title'))
@section('pageurl', admin_url('safety/ppe/stock'))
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
        <div class="container-fluid">
            <!--breadcrumb-->
            <div class="card page-breadcrumb d-none d-sm-flex p-2 mb-3">
                <div class="">
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb mb-0 p-0">
                            <li class="breadcrumb-item">
                                <a href="{{ admin_url('home') }}"><i class="bx bx-home-alt"></i></a>
                            </li>
                            <li class="breadcrumb-item" aria-current="page">{{ __('safety_ppe.safety_ppe_root') }}</li>
                            <li class="breadcrumb-item" aria-current="page"><a href="{{ admin_url('safety/ppe/stock') }}">{{ __('safety_ppe.stock_list_title') }}</a></li>
                            <li class="breadcrumb-item" aria-current="page">{{ __('safety_ppe.add_safety_equipment_breadcrumb') }}</li>
                        </ol>
                    </nav>
                </div>

            </div>
            <div class="row">
                <div class="col">
                    <div class="card mainCard">
                        <div class="card border-top border-0 border-4 border-primary">

                            <div class="card-body">
                                <div class="card-header">
                                    <div class="d-lg-flex align-items-center gap-3">

                                        <div class="position-relative">
                                            <h5 class="card-title">{{ __('safety_ppe.add_safety_equipment_breadcrumb') }}</h5>
                                        </div>
                                        <div class="ms-auto">
                                            <x-button-back href="{{ admin_url('safety/ppe/stock') }}"></x-button-back>
                                        </div>
                                    </div>
                                </div>
                                <hr />
                                <form method="POST" id="safetppeadd"
                                    action="{{ admin_url('safety/ppe/add_stock/submit') }}" enctype="multipart/form-data">
                                    @csrf
                                    <div class="row g-3 border rounded m-2 p-2 pb-4">
                                        <div class="container-bg p-9">
                                            <h5>{{ __('common.basic_detail') }}</h5>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="form-group form-input">
                                                <label class="form-label">{{ __('safety_ppe.stock_id_label') }}</label>
                                                <input type="text" readonly name="stock_id" id='stock_id'
                                                    class="form-control" value="{{ $stockuniq }}">
                                            </div>
                                            <input type="hidden" name="atar_report_id" id="atar_report_id">

                                        </div>
                                        <div class="col-md-4">
                                            <div class="form-group form-input">
                                                <label class="form-label">{{ __('safety_ppe.stock_reported_by') }}</label>
                                                <input type="text" readonly name="DES_NAME" id='DES_NAME'
                                                    class="form-control" value="{{ $username }}">
                                            </div>
                                            <input type="hidden" name="stock_report_id" id="stock_report_id"
                                                value="{{ $user_id }}">
                                        </div>
                                        <div class="col-md-4">
                                            <div class="form-group form-input">
                                                <label class="form-label">{{ __('safety_ppe.stock_reported_date') }}</label>
                                                <input type="text" readonly name="reported_date" id='reported_date'
                                                    class="form-control"
                                                    value="{{ Displaydatetimeformat($currentDateTime) }}">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row g-3 border rounded m-2 p-2 pb-4">
                                        <div class="container-bg p-9">
                                            <h5>{{ __('common.operating_management_details') }}</h5>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="form-group form-input">
                                                <label class="form-label require">{{ __('common.company_name') }}</label>
                                                <select name="cont_company" id="cont_company" class=" form-control select2"
                                                    style="width: 100%">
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
                                                <label class="form-label require">{{ __('common.loc_name') }}</label>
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
                                                <label class="form-label require">{{ __('common.unit_name') }}</label>
                                                <select name="cont_unit" id="cont_unit" class=" form-control select2"
                                                    style="width: 100%">
                                                    <option value="">{{ __('common.select_unit') }}
                                                    </option>
                                                </select>
                                                <span class="text-danger cont_unit_error" style="font-size: 12px;"></span>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="form-group form-input">
                                                <label class="form-label require">{{ __('common.dept_name') }}</label>
                                                <select name="cont_dept" id="cont_dept" class=" form-control select2"
                                                    style="width: 100%">
                                                    <option value="">{{ __('common.select_dept') }}
                                                    </option>
                                                </select>
                                                <span class="text-danger cont_dept_error" style="font-size: 12px;"></span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row g-3 border rounded m-2 p-2 pb-4">
                                        <div class="container-bg p-9">
                                            <h5>{{ __('safety_ppe.safety_equipment_stock_header') }}</h5>
                                        </div>
                                        <div class="d-flex justify-content-center">
                                            <div class="col-md-4">
                                                <div class="form-group form-input">
                                                    <label class="form-label require">{{ __('safety_ppe.supplier_name_label') }}</label>
                                                    <select name="supplier" id="supplier" class="form-control select2"
                                                        style="width: 100%">
                                                        <option value="">{{ __('safety_ppe.select_supplier_name_opt') }}</option>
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
                                    <div class="row g-3 border rounded m-2 p-2 pb-4" id="stock-section">
                                        <div class="container-bg p-9 d-flex justify-content-between align-items-center p-2 mb-2"
                                            id="card-header-box">
                                            <h5>{{ __('safety_ppe.equipment_item_list') }}</h5>
                                            <span class="btn btn-xs btn-success float-end addMorcerti" id="">
                                                <i class="fa fa-plus-square"></i> {{ __('common.add_more') }}
                                            </span>
                                        </div>
                                        <div class="position-relative border p-3 mb-3 rounded addmoreform">
                                            <div class="row ">
                                                <div class="col-md-4">
                                                    <div class="form-group form-input">
                                                        <label class="form-label require">{{ __('safety_ppe.category') }}</label>
                                                        <select name="category[1]" id="category"
                                                            class="form-control select2 cat_id" style="width: 100%">
                                                            <option value="">{{ __('safety_ppe.select_category_opt') }}</option>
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
                                                        <label class="form-label require "> {{ __('safety_ppe.sub_category') }}</label>
                                                        <select name="subcategory[1]" id="subcategory"
                                                            class="form-control select2 subcat" style="width: 100%">
                                                            <option value="">{{ __('safety_ppe.select_subcategory_opt') }}</option>
                                                        </select>
                                                        <span class="text-danger cont_company_error"
                                                            style="font-size: 12px;"></span>
                                                    </div>
                                                </div>
                                                <div class="col-md-4">
                                                    <div class="form-group form-input">
                                                        <label class="form-label require"> {{ __('safety_ppe.equipments_title') }} </label>
                                                        <select name="equipment[1]" id="equipment"
                                                            class="form-control select2 equip" style="width: 100%">
                                                            <option value="">{{ __('safety_ppe.select_equipment_opt') }} </option>
                                                        </select>
                                                        <span class="text-danger cont_company_error"
                                                            style="font-size: 12px;"></span>
                                                    </div>
                                                </div>
                                                <div class="col-md-4 mt-2">
                                                    <div class="form-group form-input">
                                                        <label class="form-label require">{{ __('safety_ppe.quantity_label') }}</label>
                                                        <input type="number" name="quantity[1]" id="quantity"
                                                            class="form-control" placeholder="{{ __('safety_ppe.enter_quantity') }}"
                                                            min="1" step="1"
                                                            oninput="this.value = this.value.replace(/[^0-9]/g, '').replace(/^0+/, '');"
                                                            onkeydown="return event.key !== 'e' && event.key !== '-' && event.key !== '.'">
                                                    </div>
                                                </div>
                                                <div class="col-md-4 mt-2">
                                                    <div class="form-group form-input">
                                                        <label class="form-label require">{{ __('safety_ppe.purchase_date_label') }}</label>
                                                        <input type="date" name="purchase_date[1]"
                                                            class="form-control purchase-date">
                                                    </div>
                                                </div>
                                                <div class="col-md-4 mt-2">
                                                    <div class="form-group form-input">
                                                        <label class="form-label require">{{ __('safety_ppe.expiry_date_label') }}</label>
                                                        <input type="date" name="expiry_date[1]"
                                                            class="form-control expiry-date">
                                                    </div>
                                                </div>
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
                var equipmentDropdown = row.find('.equip');

                subcategoryDropdown.empty().append('<option value="">{{ __('safety_ppe.select_subcategory_opt') }}</option>');
                equipmentDropdown.empty().append('<option value="">{{ __('safety_ppe.select_equipment_opt') }}</option>');

                if (catId) {
                    getSubcategoryData(catId, subcategoryDropdown);
                }
            });

            function getSubcategoryData(catId, subcategoryDropdown, callback) {
                $.ajax({
                    type: 'GET',
                    url: "{{ admin_url('safety/ppe/stock/getsub') }}",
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
                var equipmentDropdown = row.find('.equip');

                equipmentDropdown.empty().append('<option value="">{{ __('safety_ppe.select_equipment_opt') }}</option>');

                if (subcatId) {
                    getEquipmentData(subcatId, equipmentDropdown);
                }
            });

            function getEquipmentData(subcatId, equipmentDropdown, callback) {
                $.ajax({
                    type: 'GET',
                    url: "{{ admin_url('safety/ppe/stock/getequip') }}",
                    data: {
                        subcatId: subcatId
                    },
                    success: function(data) {
                        $.each(data, function(index, item) {
                            equipmentDropdown.append($('<option>', {
                                value: item.id,
                                text: item.equipment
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

            $(document).on('submit', '#safetppeadd', function(e) {
                e.preventDefault();
            });


            $('#safetppeadd').validate({
                rules: {
                    'category[1]': {
                        required: true,
                    },
                    'subcategory[1]': {
                        required: true,
                    },
                    'equipment[1]': {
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
                        required: "{{ __('safety_ppe.category_required') }}",

                    },
                    'subcategory[1]': {
                        required: "{{ __('safety_ppe.subcategory_required') }}",

                    },
                    'quantity[1]': {
                        required: "{{ __('safety_ppe.quantity_required') }}",

                    },
                    'equipment[1]': {
                        required: "{{ __('safety_ppe.equipment_required') }}",

                    },
                    'purchase_date[1]': {
                        required: "{{ __('safety_ppe.purchase_date_required') }}",

                    },
                    'expiry_date[1]': {
                        required: "{{ __('safety_ppe.expiry_date_required') }}",

                    },
                    cont_company: {
                        required: "{{ __('safety_ppe.company_required') }}"
                    },
                    cont_unit: {
                        required: "{{ __('safety_ppe.unit_required') }}"
                    },
                    supplier: {
                        required: "{{ __('safety_ppe.supplier_required') }}"
                    },
                    cont_location: {
                        required: "{{ __('safety_ppe.location_required') }}"
                    },
                    cont_dept: {
                        required: "{{ __('safety_ppe.department_required') }}"

                    }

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
                        form.submit();
                    }
                    return false;
                }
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
                        <label class="form-label require">{{ __('safety_ppe.category') }}</label>
                        <select name="category[${rowCount}]"
                            class="form-control select2 cat_id"
                            style="width: 100%">
                            <option value="">{{ __('safety_ppe.select_category_opt') }}</option>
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
                        <label class="form-label require"> {{ __('safety_ppe.sub_category') }}</label>
                        <select name="subcategory[${rowCount}]"
                            class="form-control select2 subcat"
                            style="width: 100%">
                            <option value="">{{ __('safety_ppe.select_subcategory_opt') }}</option>

                        </select>
                        <span class="text-danger cont_company_error"
                            style="font-size: 12px;"></span>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="form-group form-input">
                        <label class="form-label require "> {{ __('safety_ppe.equipments_title') }} </label>
                        <select name="equipment[${rowCount}]"
                            class="form-control select2 equip"
                            style="width: 100%">
                            <option value="">{{ __('safety_ppe.select_equipment_opt') }} </option>

                        </select>
                        <span class="text-danger cont_company_error"
                            style="font-size: 12px;"></span>
                    </div>
                </div>
               <div class="col-md-4 mt-2">
                    <div class="form-group form-input">
                        <label class="form-label require">{{ __('safety_ppe.quantity_label') }}</label>
                        <input type="number" name="quantity[${rowCount}]" class="form-control quantity-input"
                            placeholder="{{ __('safety_ppe.enter_quantity') }}" min="1" step="1"
                            oninput="this.value = this.value.replace(/[^0-9]/g, '').replace(/^0+/, '');"
                            onkeydown="return event.key !== 'e' && event.key !== '-' && event.key !== '.'">
                    </div>
                </div>
                <div class="col-md-4 mt-2">
                    <div class="form-group form-input">
                        <label class="form-label require">{{ __('safety_ppe.purchase_date_label') }}
                        </label>
                        <input type="date" name ="purchase_date[${rowCount}]"
                             class="form-control purchase-date">
                    </div>
                </div>
                <div class="col-md-4 mt-2">
                    <div class="form-group form-input">
                        <label class="form-label require">{{ __('safety_ppe.expiry_date_label') }}</label>
                        <input type="date"
                            name="expiry_date[${rowCount}]" class="form-control expiry-date">
                    </div>
                </div>
            </div>
        </div>
            `;
                $('#stock-section').append(inputGroup);
                $('.select2').select2();
                $(`[name="category[${rowCount}]"]`).rules("add", {
                    required: true,
                    messages: {
                        required: "{{ __('safety_ppe.category_required') }}"
                    }
                });
                $(`[name="subcategory[${rowCount}]"]`).rules("add", {
                    required: true,
                    messages: {
                        required: "{{ __('safety_ppe.subcategory_required') }}"
                    }
                });
                $(`[name="equipment[${rowCount}]"]`).rules("add", {
                    required: true,
                    messages: {
                        required: "{{ __('safety_ppe.equipment_required') }}"
                    }
                });
                $(`[name="quantity[${rowCount}]"]`).rules("add", {
                    required: true,
                    messages: {
                        required: "{{ __('safety_ppe.quantity_required') }}"
                    }
                });
                $(`[name="purchase_date[${rowCount}]"]`).rules("add", {
                    required: true,
                    messages: {
                        required: "{{ __('safety_ppe.purchase_date_required') }}"
                    }
                });
                $(`[name="expiry_date[${rowCount}]"]`).rules("add", {
                    required: true,
                    messages: {
                        required: "{{ __('safety_ppe.expiry_date_required') }}"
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
        $(document).ready(function() {
            $(document).on('click', '.delete-equipment', function() {
                if ($('.equip_box').length <= 1) {
                    Swal.fire({
                        icon: 'warning',
                        title: '{{ __('safety_ppe.at_least_one_equipment_required') }}',
                        confirmButtonText: '{{ __('common.ok') }}'
                    });
                } else {
                    $(this).closest('.equip_box').remove();
                }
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
                        $('#cont_location').empty().append('<option value="">{{ __('safety_ppe.select_location_opt') }}</option>');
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
                $('#cont_location').empty().append('<option value="">{{ __('safety_ppe.select_location_opt') }}</option>');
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
                        $('#cont_unit').empty().append('<option value="">{{ __('safety_ppe.select_unit_opt') }}</option>');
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
                $('#cont_unit').empty().append('<option value="">{{ __('safety_ppe.select_unit_opt') }}</option>');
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
                            '<option value="">{{ __('safety_ppe.select_department_opt') }}</option>');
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
                $('#cont_dept').empty().append('<option value="">{{ __('safety_ppe.select_department_opt') }}</option>');
                $('#cont_dept').trigger('change.');
            }
        });
    </script>
@endpush
