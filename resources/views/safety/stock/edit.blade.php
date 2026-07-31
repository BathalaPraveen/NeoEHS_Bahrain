@extends('admin.layouts.layout')
@section('title', __('safety_ppe.stock_edit_title'))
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
                            <li class="breadcrumb-item" aria-current="page">{{ __('safety_ppe.edit_safety_equipment_breadcrumb') }}</li>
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
                                            <h5 class="card-title">{{ __('safety_ppe.edit_safety_equipment_breadcrumb') }}</h5>
                                        </div>
                                        <div class="ms-auto">
                                            <x-button-back href="{{ admin_url('safety/ppe/stock') }}"></x-button-back>
                                        </div>
                                    </div>
                                </div>
                                <hr />
                                <form method="POST" id="safetppeadd" action="{{ admin_url('safety/ppe/stock/update') }}"
                                    enctype="multipart/form-data">
                                    @csrf
                                    <div class="row g-3 border rounded m-2 p-2 pb-4">
                                        <div class="container-bg p-9">
                                            <h5>{{ __('common.basic_detail') }}</h5>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="form-group form-input">
                                                <label class="form-label">{{ __('safety_ppe.stock_id_label') }}</label>
                                                <input type="text" readonly name="stock_id" id='stock_id'
                                                    class="form-control" value="{{ $stockData->unique_id }}" disabled>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="form-group form-input">
                                                <label class="form-label">{{ __('safety_ppe.stock_reported_by') }}</label>
                                                <input type="text" name="DES_NAME" id='DES_NAME' class="form-control"
                                                    value="{{ $username }}"disabled>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="form-group form-input">
                                                <label class="form-label">{{ __('safety_ppe.stock_reported_date') }}</label>
                                                <input type="text" readonly name="reported_date" id='reported_date'
                                                    class="form-control"
                                                    value="{{ DisplayDatetimeformat($currentDateTime) }}"disabled>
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
                                                <select name="cont_company" id="cont_company"
                                                    class=" form-control single-select" style="width: 100%" disabled>
                                                    <option value="">{{ __('common.select_comp') }}
                                                    </option>
                                                    @foreach ($companyList as $key => $value)
                                                        <option value="{{ encryptId($value->id) }}"
                                                            {{ $selectedcompany == $value->id ? 'selected' : '' }}>
                                                            {{ $value->company_name }}
                                                        </option>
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
                                                    class=" form-control single-select" style="width: 100%" disabled>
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
                                                <select name="cont_unit" id="cont_unit" class=" form-control single-select"
                                                    style="width: 100%" disabled>
                                                    <option value="">{{ __('common.select_unit') }}
                                                    </option>
                                                </select>
                                                <span class="text-danger cont_unit_error" style="font-size: 12px;"></span>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="form-group form-input">
                                                <label class="form-label require">{{ __('common.dept_name') }}</label>
                                                <select name="cont_dept" id="cont_dept" class=" form-control single-select"
                                                    style="width: 100%" disabled>
                                                    <option value="">{{ __('common.select_dept') }}
                                                    </option>
                                                </select>
                                                <span class="text-danger cont_dept_error" style="font-size: 12px;"></span>
                                            </div>
                                        </div>
                                        <input type="hidden" name=stock_id value="{{ $stockautoid }}">
                                        <input type="hidden" name=supplier_id value="{{ $selectedSupplier }}">

                                    </div>
                                    <div class="row g-3 border rounded m-2 p-2 pb-4">
                                        <div class="container-bg p-9">
                                            <h5>{{ __('safety_ppe.safety_equipment_stock_header') }}</h5>
                                        </div>
                                        <div class="d-flex justify-content-center">
                                            <div class="col-md-4">
                                                <div class="form-group form-input">
                                                    <label class="form-label require">{{ __('safety_ppe.supplier_name_label') }}</label>
                                                    <select name="supplier" id="supplier"
                                                        class="form-control single-select" style="width: 100%" disabled>
                                                        <option value="">{{ __('safety_ppe.select_supplier_name_opt') }}</option>
                                                        @foreach ($supplier as $key => $value)
                                                            <option value="{{ $value->id }}"
                                                                {{ $value->id == $selectedSupplier ? 'selected' : '' }}>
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
                                        @foreach ($equipDetails as $index => $item)
                                            <div class="position-relative border p-3 mb-3 rounded addmoreform stock-box"
                                                data-id="{{ $item->id }}">
                                                <button type="button"
                                                    class="btn btn-sm btn-danger position-absolute delete-stock"
                                                    style="top: 10px; right: 10px;">
                                                    <i class="fa fa-trash"></i>
                                                </button>

                                                <div class="row ">
                                                    <div class="col-md-4">
                                                        <div class="form-group form-input">
                                                            <label class="form-label require">{{ __('safety_ppe.category') }}</label>
                                                            <select name="category[{{ $index + 1 }}]"
                                                                class="form-control single-select cat_id"
                                                                style="width: 100%">
                                                                <option value="">{{ __('safety_ppe.select_category_opt') }}</option>
                                                                @foreach ($category as $cat)
                                                                    <option value="{{ $cat->id }}"
                                                                        {{ $cat->id == $item->fk_cat_id ? 'selected' : '' }}>
                                                                        {{ $cat->category }}
                                                                    </option>
                                                                @endforeach
                                                            </select>
                                                            <span class="text-danger cont_company_error"
                                                                style="font-size: 12px;"></span>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-4">
                                                        <div class="form-group form-input">
                                                            <label class="form-label require">{{ __('safety_ppe.sub_category') }}</label>
                                                            <select name="subcategory[{{ $index + 1 }}]"
                                                                class="form-control single-select subcat"
                                                                style="width: 100%"
                                                                data-selected="{{ $item->fk_subcat_id }}">
                                                                <option value="">{{ __('safety_ppe.select_subcategory_opt') }}
                                                                </option>
                                                            </select>
                                                        </div>
                                                    </div>

                                                    <div class="col-md-4">
                                                        <div class="form-group form-input">
                                                            <label class="form-label require">{{ __('safety_ppe.equipments_title') }}</label>
                                                            <select name="equipment[{{ $index + 1 }}]"
                                                                class="form-control single-select equip"
                                                                style="width: 100%"
                                                                data-selected="{{ $item->fk_equipment_id }}">
                                                                <option value="">{{ __('safety_ppe.select_equipment_opt') }}
                                                                </option>
                                                            </select>
                                                        </div>
                                                    </div>

                                                    <div class="col-md-4 mt-2">
                                                        <div class="form-group form-input">
                                                            <label class="form-label require">{{ __('safety_ppe.quantity_label') }}</label>
                                                            <input type="number" name="quantity[{{ $index + 1 }}]"
                                                                class="form-control" placeholder="{{ __('safety_ppe.enter_quantity') }}"
                                                                min="1" step="1"
                                                                oninput="this.value = this.value.replace(/[^0-9]/g, '').replace(/^0+/, '');"
                                                                onkeydown="return event.key !== 'e' && event.key !== '-' && event.key !== '.'"
                                                                value="{{ $item->total_quantity }}">
                                                        </div>
                                                    </div>
                                                    <div class="col-md-4 mt-2">
                                                        <div class="form-group form-input">
                                                            <label class="form-label require">{{ __('safety_ppe.purchase_date_label') }}</label>
                                                            <input type="date"
                                                                name="purchase_date[{{ $index + 1 }}]"
                                                                class="form-control purchase-date"
                                                                value="{{ $item->purchase_date }}">
                                                        </div>
                                                    </div>
                                                    <div class="col-md-4 mt-2">
                                                        <div class="form-group form-input">
                                                            <label class="form-label require">{{ __('safety_ppe.expiry_date_label') }}</label>
                                                            <input type="date" name="expiry_date[{{ $index + 1 }}]"
                                                                class="form-control expiry-date"
                                                                value="{{ $item->expiry_date }}">
                                                        </div>
                                                    </div>

                                                    <!-- Hidden field for equipment detail ID -->
                                                    <input type="hidden" name="eq_detail_id[{{ $index + 1 }}]"
                                                        value="{{ $item->id }}">
                                                </div>
                                            </div>
                                        @endforeach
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
            $('.single-select').select2();
            $('.addmoreform').each(function() {
                var row = $(this);
                var catId = row.find('.cat_id').val();
                var subcatId = row.find('.subcat').data('selected');
                var equipId = row.find('.equip').data('selected');

                if (catId) {
                    getSubcategoryData(catId, row.find('.subcat'), function() {
                        if (subcatId) {
                            row.find('.subcat').val(subcatId).trigger('change');
                            getEquipmentData(subcatId, row.find('.equip'), function() {
                                if (equipId) {
                                    row.find('.equip').val(equipId).trigger('change');
                                }
                            });
                        }
                    });
                }
            });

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
                        subcategoryDropdown.empty().append(
                            '<option value="">{{ __('safety_ppe.select_subcategory_opt') }}</option>');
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
                        equipmentDropdown.empty().append('<option value="">{{ __('safety_ppe.select_equipment_opt') }}</option>');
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
                        required: "{{ __('safety_ppe.purchase_required_short') }}",

                    },
                    'expiry_date[1]': {
                        required: "{{ __('safety_ppe.expiry_required_short') }}",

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
             <div class="position-relative border p-3 mb-3 rounded addmoreform stock-box" data-id="">
            <button type="button"
                class="btn btn-sm btn-danger position-absolute delete-stock"
                style="top: 10px; right: 10px;">
                <i class="fa fa-trash "></i>
            </button>
            <div class="row ">
                <div class="col-md-4">
                    <div class="form-group form-input">
                        <label class="form-label require">{{ __('safety_ppe.category') }}</label>
                        <select name="category[${rowCount}]"
                            class="form-control single-select cat_id"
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
                 <input type="hidden"
                name="eq_detail_id[${rowCount}]" >

                <div class="col-md-4">
                    <div class="form-group form-input">
                        <label class="form-label require"> {{ __('safety_ppe.sub_category') }}</label>
                        <select name="subcategory[${rowCount}]"
                            class="form-control single-select subcat"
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
                            class="form-control single-select equip"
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
                        <input type="number" name="quantity[${rowCount}]" class="form-control" placeholder=" {{ __('safety_ppe.enter_quantity') }}" min="1"
                            step="1" oninput="this.value = this.value.replace(/[^0-9]/g, '').replace(/^0+/, '');"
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
                $('.single-select').select2();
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


            $(document).on('click', '.delete-stock', function() {
                let equipBoxes = $('.stock-box:visible');

                if (equipBoxes.length > 1) {
                    let box = $(this).closest('.stock-box');
                    let equipId = box.data('id');

                    // Show confirmation before deleting (same as subcategory)
                    Swal.fire({
                        title: '{{ __('common.are_you_sure') }}',
                        text: "{{ __('safety_ppe.confirm_delete_equipment') }}",
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonColor: '#3085d6',
                        cancelButtonColor: '#d33',
                        confirmButtonText: '{{ __('common.yes_delete') }}'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            if (equipId) {
                                $.ajax({
                                    url: "{{ admin_url('safety/stock/delete') }}",
                                    type: 'POST',
                                    headers: {
                                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr(
                                            'content')
                                    },
                                    data: {
                                        id: equipId
                                    },
                                    success: function(response) {
                                        if (response.status === 'success') {
                                            box.remove();
                                            renumberInputs();
                                        } else {
                                            Swal.fire('{{ __('common.error') }}',
                                                '{{ __('safety_ppe.unable_to_delete_equipment') }}',
                                                'error');
                                        }
                                    },
                                    error: function() {
                                        Swal.fire('{{ __('common.error') }}', '{{ __('safety_ppe.server_error_short') }}',
                                            'error');
                                    }
                                });
                            } else {
                                box.remove();
                                renumberInputs();
                            }
                        }
                    });
                } else {
                    Swal.fire({
                        icon: 'warning',
                        title: '{{ __('safety_ppe.warning_title') }}',
                        text: '{{ __('safety_ppe.at_least_one_equipment_required_dot') }}',
                        confirmButtonColor: '#d33'
                    });
                }
            });


            // Add this new function
            function renumberInputs() {
                $('.equip-box').each(function(index) {
                    let newNumber = index + 1; // Start numbering from 1

                    // Update text input name
                    $(this).find('.equipment-field').attr('name', 'equipment[' + newNumber + ']');

                    // Update hidden input name
                    $(this).find('input[type="hidden"]').attr('name', 'equip_id[' + newNumber + ']');
                });
            }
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




            $(document).ready(function() {
                $(document).on('change', '#cont_company', function() {
                    var companyId = $(this).val();
                    getLocation(companyId)

                });
                var companyId = "{{ encryptId($selectedcompany) }}";
                if (companyId != "") {
                    getLocation(companyId)
                }
                $(document).on('change', '#cont_location', function() {
                    var unitId = $(this).val();
                    getunit(unitId)
                });
                var unitId = "{{ encryptId($selectedlocation) }}";
                if (unitId != "") {
                    getunit(unitId)
                }
                $(document).on('change', '#cont_unit', function() {
                    var departmentId = $(this).val();
                    getdepartment(departmentId)
                });
                var departmentId = "{{ encryptId($selectedplant) }}";
                if (departmentId != "") {
                    getdepartment(departmentId)
                }

                function getLocation(companyId) {
                    if (companyId) {
                        $.ajax({
                            url: "{{ admin_url('location/ajax-list') }}/" + companyId + "/0",
                            type: 'GET',
                            dataType: 'json',
                            success: function(data) {
                                var locId = '{{ encryptId($selectedlocation) }}';
                                $('#cont_location').empty().append(
                                    '<option value="">{{ __('safety_ppe.select_location_opt') }}</option>');
                                $.each(data, function(key, value) {
                                    var selected = (value.id == locId) ? 'selected' :
                                        '';
                                    $('#cont_location').append(
                                        '<option value="' + value.id + '" ' +
                                        selected + '>' +
                                        value.name +
                                        '</option>'
                                    );
                                });
                                $('#cont_location').trigger('change');
                            },
                            error: function(xhr) {
                                alert('{{ __('common.er_fet_loc') }}');
                            }
                        });
                    } else {
                        $('#cont_location').empty().append('<option value="">{{ __('safety_ppe.select_location_opt') }}</option>');
                        $('#cont_location').trigger('change');
                    }
                }

                function getLocation(companyId) {
                    if (companyId) {
                        $.ajax({
                            url: "{{ admin_url('location/ajax-list') }}/" + companyId + "/0",
                            type: 'GET',
                            dataType: 'json',
                            success: function(data) {
                                var locId = '{{ encryptId($selectedlocation) }}';
                                $('#cont_location').empty().append(
                                    '<option value="">{{ __('safety_ppe.select_location_opt') }}</option>');
                                $.each(data, function(key, value) {
                                    var selected = (value.id == locId) ? 'selected' :
                                        '';
                                    $('#cont_location').append(
                                        '<option value="' + value.id + '" ' +
                                        selected + '>' +
                                        value.name +
                                        '</option>'
                                    );
                                });
                                $('#cont_location').trigger('change');
                            },
                            error: function(xhr) {
                                alert('{{ __('common.er_fet_loc') }}');
                            }
                        });
                    } else {
                        $('#cont_location').empty().append('<option value="">{{ __('safety_ppe.select_location_opt') }}</option>');
                        $('#cont_location').trigger('change');
                    }
                }

                function getunit(unitId) {
                    if (unitId) {
                        $.ajax({
                            url: "{{ admin_url('unit/ajax-list') }}/" + unitId + "/0",
                            type: 'GET',
                            dataType: 'json',
                            success: function(data) {
                                var depId = '{{ encryptId($selectedplant) }}';
                                $('#cont_unit').empty().append(
                                    '<option value="">{{ __('safety_ppe.select_unit_opt') }}</option>');
                                $.each(data, function(key, value) {
                                    var selected = (value.id == depId) ? 'selected' :
                                        '';

                                    $('#cont_unit').append(
                                        '<option value="' + value.id + '" ' +
                                        selected + '>' +
                                        value.name + '</option>'
                                    );
                                });
                                $('#cont_unit').trigger('change');
                            },
                            error: function(xhr) {
                                alert('{{ __('common.er_fet_unit') }}');
                            }
                        });
                    } else {
                        $('#cont_unit').empty().append('<option value="">{{ __('safety_ppe.select_unit_opt') }}</option>');
                        $('#cont_unit').trigger('change');
                    }
                }

                function getdepartment(departmentId) {
                    if (departmentId) {
                        $.ajax({
                            url: "{{ admin_url('department/ajax-list') }}/" + departmentId + "/0",
                            type: 'GET',
                            dataType: 'json',
                            success: function(data) {
                                var depId = '{{ encryptId($selecteddepartment) }}';
                                $('#cont_dept').empty().append(
                                    '<option value="">{{ __('safety_ppe.select_department_opt') }}</option>');
                                $.each(data, function(key, value) {
                                    var selected = (value.id == depId) ? 'selected' :
                                        '';

                                    $('#cont_dept').append(
                                        '<option value="' + value.id + '" ' +
                                        selected + '>' +
                                        value.name + '</option>'
                                    );
                                });
                                $('#cont_dept').trigger('change');
                            },
                            error: function(xhr) {
                                alert('{{ __('common.er_fet_dep') }}');
                            }
                        });
                    } else {
                        $('#cont_dept').empty().append('<option value="">{{ __('safety_ppe.select_department_opt') }}</option>');
                        $('#cont_dept').trigger('change');
                    }
                }

            });
        });
    </script>
@endpush
