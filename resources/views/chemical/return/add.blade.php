@extends('admin.layouts.layout')
@section('title', __('chemical.add_return_chem'))
@section('pageurl', admin_url('chemical/return/list'))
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
                            <li class="breadcrumb-item" aria-current="page"><a
                                    href="{{ admin_url('chemical/return/list') }}" class="">{{ __('chemical.chem_return_list') }}</a>
                            </li>
                            <li class="breadcrumb-item active" aria-current="page">{{ __('chemical.add_return_chem') }}</li>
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
                                            <h5 class="card-title">{{ __('chemical.add_return_chem') }}</h5>
                                        </div>
                                        <div class="ms-auto">
                                            <x-button-back href="{{ admin_url('chemical/return/list') }}"></x-button-back>
                                        </div>
                                    </div>
                                </div>
                                <hr />
                                <div class="card">
                                    <div class="card-body">
                                        <div class="basic-form">
                                            <form method="POST" id="safetppeadd"
                                                action="{{ admin_url('chemical/return/submit') }}"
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
                                                                    <label class="form-label">{{ __('chemical.return_date') }}</label>
                                                                    <input type="text" readonly name="reported_date"
                                                                        id='reported_date' class="form-control"
                                                                        value="{{ Displaydatetimeformat($currentDateTime) }}">
                                                                </div>
                                                            </div>
                                                            <div class="col-md-4">
                                                                <div class="form-group form-input">
                                                                    <label class="form-label">{{ __('chemical.return_by') }}</label>
                                                                    <input type="text" readonly name="DES_NAME"
                                                                        id='DES_NAME' class="form-control"
                                                                        value="{{ $username }}">
                                                                    <input type="hidden" name="return_reporter_id"
                                                                        id="return_report_id" value="{{ $user_id }}">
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
                                                            <div class="col-md-3">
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
                                                            <div class="col-md-3">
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
                                                            <div class="col-md-3">
                                                                <div class="form-group form-input">
                                                                    <label
                                                                        class="form-label require">{{ __('common.dept_name') }}</label>
                                                                    <select name="cont_dept" id="cont_dept"
                                                                        class=" form-control select2" style="width: 100%">
                                                                        <option value="">
                                                                            {{ __('common.select_dept') }}
                                                                        </option>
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
                                                                style="color:white; font-size:18px;"
                                                                id="card-header-box">{{ __('chemical.chem_item_list') }}
                                                            </label>
                                                            <div class="col-md-4">
                                                                <div class="form-group form-input">
                                                                    <label class="form-label require">{{ __('common.emp_name') }}</label>
                                                                    <select name="employee" id="employee"
                                                                        class="form-control select2" style="width: 100%">
                                                                        <option value="">{{ __('common.select_emp') }}
                                                                        </option>
                                                                    </select>
                                                                    <span class="text-danger cont_company_error"
                                                                        style="font-size: 12px;"></span>
                                                                </div>
                                                            </div>
                                                            <div class="col-md-4">
                                                                <div class="form-group form-input">
                                                                    <label class="form-label require">{{ __('chemical.cat') }}</label>
                                                                    <select name="category" id="category"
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
                                                                    <label class="form-label require "> {{ __('chemical.subcat') }}</label>
                                                                    <select name="subcategory" id="subcategory"
                                                                        class="form-control select2 subcat"
                                                                        style="width: 100%">
                                                                        <option value="">{{ __('chemical.select_subcat') }}</option>
                                                                    </select>
                                                                    <span class="text-danger cont_company_error"
                                                                        style="font-size: 12px;"></span>
                                                                </div>
                                                            </div>
                                                            <div class="row mt-4">
                                                                <div class="col-md-12">
                                                                    <table id="chemicalTable" class="table table-bordered"
                                                                        id="chemicalTable">
                                                                        <thead>
                                                                            <tr>
                                                                                <th>{{ __('chemical.supplier_comp_name') }}</th>
                                                                                <th>{{ __('chemical.chemical') }}</th>
                                                                                <th>{{ __('chemical.chem_img') }}</th>
                                                                                <th>{{ __('chemical.quantity_issed') }}</th>
                                                                                <th>{{ __('chemical.quantity_return') }}</th>
                                                                                <th>{{ __('chemical.chem_status') }}</th>
                                                                            </tr>
                                                                        </thead>
                                                                        <tbody>
                                                                            <tr>
                                                                                <td colspan="6" class="text-center">
                                                                                   {{__('chemical.select_subcat_loaddata')}}</td>
                                                                            </tr>
                                                                        </tbody>
                                                                    </table>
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
                $('#subcategory').empty()
                    .append($('<option>', {
                        value: '',
                        text:__('chemical.select_subcat')
                    }));
                if (catId) {
                    getSubcategoryData(catId);
                }
            });
            function getSubcategoryData(catId) {
                $.ajax({
                    type: 'GET',
                    url: "{{ admin_url('chemical/stock/getsub') }}",
                    data: {
                        catId: catId
                    },
                    dataType: 'json',
                    success: function(data) {
                        $.each(data, function(i, item) {
                            $('#subcategory').append(
                                $('<option>', {
                                    value: item.id,
                                    text: item.subcategory
                                })
                            );
                        });
                    },
                    error: function(xhr, status, error) {
                        console.error(__('chemical.err_fet_subcat'), status, error);
                    }
                });
            }
            $(document).on('change', '.subcat', function() {
                var subcat_id = $('.subcat').val();
                var employee_id = $('#employee').val();
                if (subcat_id != '' && employee_id != '') {
                    getChemicalData(subcat_id, employee_id);
                }
            });
            function getChemicalData(subcatId, employee_id) {
                $.ajax({
                    type: 'GET',
                    url: "{{ admin_url('chemical/return/getReturnData') }}",
                    data: {
                        subcatId: subcatId,
                        employee_id: employee_id
                    },
                    success: function(response) {
                        console.log(response);
                        var tableBody = $('#chemicalTable tbody');
                        tableBody.empty();
                        if (response.length > 0) {
                            console.log(response);
                            $.each(response, function(index, item) {
                                var row = `<tr><input type="hidden" name="stock[${index}][issue_id]"  value="${item.id}">
                            <td>${item.company_name}</td>
                            <td>${item.chemical}</td>
                            <td><img src="{{ asset('') }}/${item.chemical_filepath}" width="50" height="50"></td>
                            <td class="quantity_issued" data-issued="${item.quantity_issued_balance}">${item.quantity_issued_balance}</td>
                            <td>
                                <input type="number" name="stock[${index}][return_quantity]"
                                    class="form-control chem_quantity"
                                    data-issued="${item.quantity_issued_balance}"
                                    value="0" min="0" autocomplete="off"
                                    style="width: 100px; height: 45px; border-radius: 8px; border: 1px solid #ccc; padding: 5px;">
                                <input type="hidden" name="stock[${index}][fk_chem_id]" value="${item.chem_id}">
                                <input type="hidden" name="stock[${index}][fk_supplier_id]" value="${item.fk_supplier_id}">
                            </td>
                            <td>
                                <div class="damage_options" margin-top: 5px;">
                                    <label style="margin-right: 10px;">
                                        <input type="radio" name="stock[${index}][damage_status]" value="1"> Usable
                                    </label>
                                    <label>
                                        <input type="radio" name="stock[${index}][damage_status]" value="0"> Unusable
                                    </label>
                                </div>
                            </td>
                        </tr>`;
                                tableBody.append(row);
                            });
                        } else {
                            tableBody.append(
                                '<tr><td colspan="6" class="text-center">{{ __('common.no_data_found') }}</td></tr>'
                            );
                        }
                    },
                    error: function(xhr, status, error) {
                        console.error("Error occurred: ", status, error);
                    }
                });
            }
            $(document).on('input', '.chem_quantity', function() {
                var issuedQty = parseInt($(this).data('issued')) || 0;
                var enteredQty = parseInt($(this).val()) || 0;
                if (enteredQty < 0) {
                    $(this).val(0);
                    Swal.fire({
                        icon: 'warning',
                        title: 'Warning!',
                        text:  __('chemical.please_enter_zero_balance_quan'),
                        confirmButtonColor: '#3085d6',
                        confirmButtonText: 'OK'
                    });
                }
                if (enteredQty > issuedQty) {
                    $(this).val(issuedQty);
                    Swal.fire({
                        icon: 'warning',
                        title: 'Warning!',
                        text: __('chemical.please_enter_lessthan_qua_issue'),
                        confirmButtonColor: '#3085d6',
                        confirmButtonText: 'OK'
                    });
                }
            });
            $(document).on('change', '.damage_checkbox', function() {
                var damageOptions = $(this).closest('td').find('.damage_options');
                if ($(this).is(':checked')) {
                    damageOptions.show();
                } else {
                    damageOptions.hide();
                    damageOptions.find('input[type="radio"]').prop('checked', false);
                }
            });
            $('#safetppeadd').validate({
                rules: {
                    'category': {
                        required: true,
                    },
                    'subcategory': {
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
                    employee: {
                        required: true
                    }
                },
                messages: {
                    'category': {
                        required: "{{ __('chemical.cat_req') }}",
                    },
                    'subcategory': {
                        required: "{{ __('chemical.subcatreq') }}",
                    },
                    cont_company: {
                        required: "{{ __('common.select_comp') }}"
                    },
                    cont_unit: {
                        required: "{{ __('common.select_unit') }}"
                    },
                    employee: {
                        required: "{{ __('common.emp_name_req') }}"
                    },
                    cont_location: {
                        required: "{{ __('common.select_loc') }}"
                    },
                    cont_dept: {
                        required:  "{{ __('common.select_dept') }}"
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
        });
        $(document).on('change', '#employee', function() {
            $('.cat_id').val('').trigger('change');
            $('#subcategory').empty().append('<option value="">{{ __('chemical.select_subcat') }}</option>');
            $('#chemicalTable tbody').empty();
        });
        $(document).ready(function() {
            $(document).on('click', '.delete-chemical', function() {
                if ($('.chem_box').length <= 1) {
                    Swal.fire({
                        icon: 'warning',
                        title:  __('chemical.atleast_one_chem'),
                        confirmButtonText: 'OK'
                    });
                } else {
                    $(this).closest('.chem_box').remove();
                }
            });
        });
        function getEmployee(departmentId) {
            var url = "{{ admin_url('chemical/return/getEmployee') }}";
            var data = {
                departmentId: departmentId,
                _token: '{{ csrf_token() }}'
            };
            $.ajax({
                type: 'GET',
                url: url,
                data: data,
                cache: false,
                success: function(response) {
                    var $employeeSelect = $('#employee');
                    $employeeSelect.empty().append('<option value="">{{ __('common.select_emp') }}</option>');
                    $.each(response, function(index, employee) {
                        $employeeSelect.append(
                            $('<option>', {
                                value: employee.user_id,
                                text: employee.emp_name
                            })
                        );
                    });
                    var specificEmployee = '';
                    if (specificEmployee !== '') {
                        $employeeSelect.val(specificEmployee).prop('disabled', true);
                    }
                },
                error: function(xhr) {
                    console.log(__('common.er_fet_emp'), xhr);
                }
            });
        }
        $(document).on('change', '#cont_company', function() {
            var companyId = $(this).val();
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
                        $('#cont_unit').empty().append('<option value="">{{ __('common.select_unit') }}</option>');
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
        $(document).on('change', '#cont_dept', function() {
            var departmentId = $(this).val();
            getEmployee(departmentId)
        });
    </script>
@endpush
