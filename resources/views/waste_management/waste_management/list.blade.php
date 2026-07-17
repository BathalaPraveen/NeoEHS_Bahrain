@extends('admin.layouts.layout')
@section('title', __('waste_management.waste_management_title'))
@section('pageurl', admin_url('waste_management/disposal'))
@section('content')
    <style>
        .custom-add-btn {
            background-color: #4b65fb;
            color: #ffffff;
        }

        .custom-add-btn:hover {
            background-color: #9ea3ea !important;
            color: #ffffff;
        }

        label.error {
            color: red !important;
            font-size: 12px;
            margin-top: 4px;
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
                            <li class="breadcrumb-item" aria-current="page">{{ __('waste_management.waste_management_title') }}</li>
                            <li class="breadcrumb-item active" aria-current="page">{{ __('waste_management.disposal') }}</li>
                        </ol>
                    </nav>
                </div>
            </div>
            <!--end breadcrumb-->
            <div class="row">
                <div class="col-12">
                    <div class="card mainCard">
                            <div class="card-body">
                                <div class="card-header">
                                    <div class="d-lg-flex align-items-center gap-3">
                                        <div class="position-relative">
                                            <h5 class="card-title"> {{ __('waste_management.waste_management_title') }} </h5>
                                        </div>
                                        <div class="ms-auto">
                                            <x-button-filter dataId="" class="search" href=""
                                                style="margin-right: 2px;"></x-button-filter>
                                            <x-button-add dataId="" class="add btn btn-primary"
                                                href="{{ admin_url('waste_management/add_disposal') }}"
                                                style="margin-left: 2px;">{{ __('common.add') }}
                                            </x-button-add>
                                        </div>
                                    </div>
                                </div>
                                <hr />
                                <input type="hidden" class="" name="dashboard_comp" id="dashboard_comp"
                                    value="{{ $company }}">
                                <input type="hidden" class="" name="dashboard_unit" id="dashboard_unit"
                                    value="{{ $unit }}">
                                <input type="hidden" class="" name="dashboard_loc" id="dashboard_loc"
                                    value="{{ $location }}">
                                <input type="hidden" class="" name="dashboard_department" id="dashboard_department"
                                    value="{{ $department }}">
                                <input type="hidden" class="" name="dashboard_month" id="dashboard_month"
                                    value="{{ $month }}">
                                <input type="hidden" class="" name="dashboard_start_date" id="dashboard_start_date"
                                        value="{{ $start_date }}">
                                <input type="hidden" class="" name="dashboard_end_date" id="dashboard_end_date"
                                    value="{{ $end_date }}">
                                <div class="card">
                                    <div id="search" class="collapse">
                                        <form action="" id="formsearch">
                                            <div class="card-body">
                                                <div class="col-md-12">
                                                    <div class="row">
                                                        <div class="col-md-3 mb-3 form-input">
                                                            <label for="cont_company"
                                                                class="form-label ">{{ __('common.company_name') }}</label>
                                                            <select name="cont_company" id="cont_company"
                                                                class=" form-control select2" style="width: 100%">
                                                                <option value="">{{ __('common.select_comp') }}
                                                                </option>
                                                                @foreach ($companyList as $company)
                                                                    <option value="{{ encryptId($company->id) }}">
                                                                        {{ $company->company_name }}</option>
                                                                @endforeach
                                                            </select>
                                                        </div>
                                                        <div class="col-md-3 mb-3 form-input">
                                                            <label for="cont_location"
                                                                class="form-label ">{{ __('common.loc_name') }}</label>
                                                            <select name="cont_location" id="cont_location"
                                                                class=" form-control select2" style="width: 100%">
                                                                <option value="">{{ __('common.select_loc') }}
                                                                </option>
                                                            </select>
                                                        </div>
                                                        <div class="col-md-3 mb-3 form-input">
                                                            <label for="cont_unit"
                                                                class="form-label ">{{ __('common.unit_name') }}</label>
                                                            <select name="cont_unit" id="cont_unit"
                                                                class=" form-control select2" style="width: 100%">
                                                                <option value="">{{ __('common.select_unit') }}
                                                                </option>
                                                            </select>
                                                        </div>
                                                        <div class="col-md-3 mb-3 form-input">
                                                            <label for="cont_dept"
                                                                class="form-label ">{{ __('common.dept_name') }}</label>
                                                            <select name="cont_dept" id="cont_dept"
                                                                class=" form-control select2" style="width: 100%">
                                                                <option value="">{{ __('common.select_dept') }}
                                                                </option>
                                                            </select>
                                                        </div>
                                                        <div class="col-md-3 mb-3 form-input">
                                                            <div class="form-group form-input">
                                                                <label class="form-label">{{ __('waste_management.category_col') }}</label>
                                                                <select name="category" id="category"
                                                                    class="form-control select2" style="width: 100%">
                                                                    <option value="">{{ __('waste_management.select_category_opt') }}</option>
                                                                    @foreach ($categories as $category)
                                                                        <option value="{{ $category->was_main_cat_id }}">
                                                                            {{ $category->was_main_cat_name }}
                                                                        </option>
                                                                    @endforeach
                                                                </select>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-3 mb-3 form-input">
                                                            <div class="form-group form-input">
                                                                <label class="form-label">{{ __('waste_management.waste_subcategory_col') }}</label>
                                                                <select name="subcategory" id="subcategory"
                                                                    class="form-control select2" style="width: 100%">
                                                                    <option value="">{{ __('waste_management.select_subcategory_opt') }}</option>
                                                                </select>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-3 mb-3 form-input">
                                                            <div class="form-group form-input">
                                                                <label class="form-label ">{{ __('waste_management.waste_type_title') }}</label>
                                                                <select name="waste_type" id="waste_type"
                                                                    class="form-control select2" style="width: 100%">
                                                                    <option value="">{{ __('waste_management.select_type_opt') }}</option>
                                                                </select>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-3 mt-3">
                                                            <x-button-search></x-button-search>
                                                            <x-button-reset></x-button-reset>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </form>
                                        <hr>
                                    </div>
                                    <div class="card-body">
                                        <div class="table-responsive">
                                            <table id="datatable-list"
                                                class="table primary-table-bordered table-bordered table-striped display responsive nowrap w-100 mt-2 datatable-list">
                                                <thead class="thead-primary">
                                                    <tr>
                                                        <th>{{ __('common.sno') }}</th>
                                                        <th>{{ __('waste_management.disposal_entry_id_col') }}</th>
                                                        <th>{{ __('waste_management.category_name_col') }}</th>
                                                        <th>{{ __('waste_management.sub_category_name_col') }}</th>
                                                        <th>{{ __('waste_management.waste_type_name_col') }}</th>
                                                        <th>{{ __('waste_management.quantity') }}</th>
                                                        <th>{{ __('waste_management.disposed_date_col') }}</th>
                                                        <th>{{ __('common.action') }}</th>
                                                    </tr>
                                                </thead>
                                                <tbody></tbody>
                                            </table>
                                        </div>
                                    </div>
                                    <div class="modal fade" id="dispose" tabindex="-1" aria-hidden="true">
                                        <div class="modal-dialog">
                                            <div class="modal-content">
                                                <div class="modal-header bg-primary">
                                                    <h5 class="modal-title">{{ __('waste_management.dispose_waste_modal') }}</h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                        aria-label="Close"></button>
                                                </div>
                                                <div class="modal-body">
                                                    <!-- Your form content here -->
                                                    <form method="POST" id="disposeForm"
                                                        action="{{ admin_url('waste_management/dispose/submit') }}"
                                                        enctype="multipart/form-data">
                                                        @csrf
                                                        <input type="hidden" name="waste[atar_report_id]"
                                                            id="atar_report_id" value={{ $user_id }}>
                                                        <input type="hidden" name="waste[disposal_id]" id="disposal_id"
                                                            value={{ $id }}>
                                                        <input type="hidden" readonly name="waste[atar_report_datetime]"
                                                            id='obs_reporter' class="form-control"
                                                            value="{{ $currentDateTime }}">
                                                        <input type="hidden" name="waste[disposal_id]"
                                                            id="modal_disposal_id">
                                                        <!-- Location Name -->
                                                        <div class="row mb-3">
                                                            <label for="company_name"
                                                                class="col-sm-3 col-form-label">{{ __('common.company_name') }}:</label>
                                                            <div class="col-sm-9">
                                                                <input type="text" name="waste[company_name]"
                                                                    id="company_name" class="form-control"
                                                                    placeholder="{{ __('waste_management.company_name_ph') }}" readonly>
                                                            </div>
                                                            <input type="hidden" name="waste[company_id]"
                                                                id="company_id">
                                                        </div>
                                                        <!-- Location -->
                                                        <div class="row mb-3">
                                                            <label for="location_name"
                                                                class="col-sm-3 col-form-label">{{ __('common.loc_name') }}:</label>
                                                            <div class="col-sm-9">
                                                                <input type="text" name="waste[location_name]"
                                                                    id="location_name" class="form-control"
                                                                    placeholder="{{ __('waste_management.location_name_ph') }}" readonly>
                                                            </div>
                                                            <input type="hidden" name="waste[location_id]"
                                                                id="location_id">
                                                        </div>
                                                        <!-- Unit -->
                                                        <div class="row mb-3">
                                                            <label for="unit_name" class="col-sm-3 col-form-label">{{ __('common.unit_name') }}:</label>
                                                            <div class="col-sm-9">
                                                                <input type="text" name="waste[unit_name]"
                                                                    id="unit_name" class="form-control"
                                                                    placeholder="{{ __('waste_management.unit_name_ph') }}" readonly>
                                                            </div>
                                                            <input type="hidden" name="waste[unit_id]" id="unit_id">
                                                        </div>
                                                        <!-- Department -->
                                                        <div class="row mb-3">
                                                            <label for="department"
                                                                class="col-sm-3 col-form-label">{{ __('common.dept') }}:</label>
                                                            <div class="col-sm-9">
                                                                <input type="text" name="waste[department]"
                                                                    id="department" class="form-control"
                                                                    placeholder="{{ __('common.dept') }}" readonly>
                                                            </div>
                                                            <input type="hidden" name="waste[department_id]"
                                                                id="department_id">
                                                        </div>
                                                        {{-- category --}}
                                                        <div class="row mb-3">
                                                            <label for="category"
                                                                class="col-sm-3 col-form-label">{{ __('waste_management.category_col') }}:</label>
                                                            <div class="col-sm-9">
                                                                <input type="text" name="waste[category]"
                                                                    id="category_modal" class="form-control"
                                                                    placeholder="{{ __('waste_management.category_ph') }}" readonly>
                                                            </div>
                                                            <input type="hidden" name="waste[category_id]"
                                                                id="category_id">
                                                        </div>
                                                        <!-- Subcategory -->
                                                        <div class="row mb-3">
                                                            <label for="subcategory"
                                                                class="col-sm-3 col-form-label">{{ __('waste_management.waste_subcategory_col') }}:</label>
                                                            <div class="col-sm-9">
                                                                <input type="text" name="waste[subcategory]"
                                                                    id="subcategory_modal" class="form-control"
                                                                    placeholder="{{ __('waste_management.subcategory_ph') }}" readonly>
                                                            </div>
                                                            <input type="hidden" name="waste[subcategory_id]"
                                                                id="subcategory_id">
                                                        </div>
                                                        <!-- Waste Type -->
                                                        <div class="row mb-3">
                                                            <label for="waste_type" class="col-sm-3 col-form-label">{{ __('waste_management.waste_type_title') }}:</label>
                                                            <div class="col-sm-9">
                                                                <input type="text" name="waste[waste_type]"
                                                                    id="waste_type_modal" class="form-control"
                                                                    placeholder="{{ __('waste_management.waste_type_ph') }}" readonly>
                                                            </div>
                                                            <input type="hidden" name="waste[waste_type_id]"
                                                                id="waste_type_id">
                                                        </div>
                                                        <div class="form-group row mb-3">
                                                            <label for="total_quatity"
                                                                class="col-sm-3 col-form-label">{{ __('waste_management.total_quantity_label') }}</label>
                                                            <div class="col-sm-3">
                                                                <input type="text" name="waste[total_quatity]"
                                                                    id="total_quatity" class="form-control"
                                                                    value="50" readonly>
                                                            </div>
                                                            <div class="col-sm-3">
                                                                <input type="text" name="waste[was_uom_name]"
                                                                    id="was_uom_name" class="form-control" value=""
                                                                    readonly>
                                                            </div>
                                                            <input type="hidden" name="waste[was_uom_id]"
                                                                id="was_uom_id">
                                                        </div>
                                                        <div class="form-group row mb-3">
                                                            <label for="quantity_to_dispose"
                                                                class="col-sm-3 col-form-label">{{ __('waste_management.quantity_to_dispose_label') }}</label>
                                                            <div class="col-sm-3">
                                                                <input type="number" name="waste[quantity_to_dispose]"
                                                                    id="quantity_to_dispose" class="form-control"min="1"
                                                                    value="50">
                                                            </div>
                                                            <div class="col-sm-3">
                                                                <input type="text" name="waste[was_uom_name]"
                                                                    id="uom_name" class="form-control" value=""
                                                                    readonly>
                                                            </div>
                                                        </div>
                                                        <div class="row mb-3">
                                                            <label for="vendor_name"
                                                                class="col-sm-3 col-form-label">{{ __('waste_management.vendor_name_colon') }}</label>
                                                            <div class="col-sm-9">
                                                                <select name="waste[vendor_name]" id="waste[vendor_name]"
                                                                    class="form-control" style="width: 100%">
                                                                    <option value="">{{ __('waste_management.select_vendor') }}</option>
                                                                    @foreach ($vendor_name as $vendor_name)
                                                                        <option
                                                                            value="{{ $vendor_name->vendor_auto_id }}">
                                                                            {{ $vendor_name->vendor_name }}
                                                                        </option>
                                                                    @endforeach
                                                                </select>
                                                            </div>
                                                        </div>
                                                        <input type="hidden" id ="update_id">
                                                        <div class="modal-footer justify-content-center">
                                                            <x-button-submit class="submit"
                                                                attr_sub="1"></x-button-submit>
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
        </div>

    @stop
@push('script')
    <script type="text/javascript">
        $(document).ready(function() {
            $(document).on('click', '.dispose-btn', function(e) {
                var disposalId = $(this).data('id');
                // alert(disposalId);
                $('#dispose').modal('show');
                e.preventDefault();
                $.ajax({
                    url: "{{ admin_url('waste_management/get-disposal-details') }}/" + disposalId,
                    type: 'get',
                    data: {
                        id: disposalId
                    },
                    success: function(response) {
                        // alert(response);
                        if (response.status && response.data) {
                            let data = response.data;
                            $('#modal_disposal_id').val(disposalId);
                            // alert(data.category_name?.was_main_cat_name);
                            $('#category_modal').val(data.category_name?.was_main_cat_name ??
                                '-');
                            $('#category_id').val(data.category_name?.was_main_cat_id ?? '-');
                            $('#subcategory_modal').val(data.subcategory_name
                                ?.was_sub_cat_name ?? '-');
                            $('#subcategory_id').val(data.subcategory_name?.was_sub_cat_id ??
                                '-');
                            $('#waste_type_modal').val(data.type_name?.was_waste_type_name ??
                                '-');
                            $('#waste_type_id').val(data.type_name?.was_waste_type_id ?? '-');
                            $('#total_quatity').val(data.quantity ?? '-');
                            $('#was_uom_name').val(data.Uom_name?.was_uom_name ?? '-');
                            $('#was_uom_id').val(data.Uom_name?.was_uom_id ?? '-');
                            $('#company_name').val(data.companys[0]?.company_name ?? '-');
                            $('#company_id').val(data.companys[0]?.id ?? '-');
                            $('#location_name').val(data.location?.location_name ?? '-');
                            $('#location_id').val(data.location?.id ?? '-');
                            $('#unit_name').val(data.unit?.unit_name ?? '-');
                            $('#unit_id').val(data.unit?.id ?? '-');
                            $('#department').val(data.dept?.department_name ?? '-');
                            $('#department_id').val(data.dept?.id ?? '-');
                            $('#uom_name').val(data.Uom_name?.was_uom_name ?? '-');
                            $('#quantity_to_dispose').val(data.quantity_to_dispose ?? '');
                        } else {
                            console.error("Invalid response format:", response);
                        }
                    }
                });
            });
            var validator = $("#disposeForm").validate({
                rules: {
                    "waste[quantity_to_dispose]": {
                        required: true,
                        number: true,
                        min: 1,
                        max: function() {
                            return parseFloat($("#total_quatity").val()) || 0;
                        }
                    },
                    "waste[vendor_name]": {
                        required: true,
                    },
                },
                messages: {
                    "waste[quantity_to_dispose]": {
                        required: "{{ __('waste_management.quantity_to_dispose_required') }}",
                        number: "{{ __('waste_management.valid_number_required') }}",
                        min: "{{ __('waste_management.quantity_min_1') }}",
                        max: "{{ __('waste_management.quantity_max_total') }}"
                    },
                    "waste[vendor_name]": {
                        required: "{{ __('waste_management.vendor_name_required_msg') }}"
                    },
                },
                errorPlacement: function(error, element) {
                    if (element.attr('checkSelect') == 'select2') {
                        error.insertAfter(element.next('.select2-container'));
                    } else {
                        error.insertAfter(element);
                    }
                },
                submitHandler: function(form) {
                    form.submit();
                },
            });
        });
        $(document).ready(function() {
            var firstTh = $('.datatable-list thead th:first');
            firstTh.removeClass('sorting_asc');
        });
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
                        alert('{{ __('common.er_fet_loc') }}');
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
                        alert('{{ __('common.er_fet_unit') }}');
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
                        alert('{{ __('common.er_fet_dep') }}');
                    }
                });
            } else {
                $('#cont_dept').empty().append('<option value="">{{ __('common.select_dept') }}</option>');
                $('#cont_dept').trigger('change.');
            }
        });
        $(document).on('change', '#category', function() {
            var category = $(this).val();
            // alert(category);
            var url = "{{ admin_url('waste_management/getsubcat') }}/" + category;
            // alert(url);
            if (category) {
                $.ajax({
                    url: url,
                    type: 'GET',
                    dataType: 'json',
                    success: function(data) {
                        $('#subcategory').empty().append('<option value="">{{ __('common.select') }}</option>');
                        $.each(data, function(key, value) {
                            $('#subcategory').append('<option value="' + value.id + '">' +
                                value
                                .name + '</option>');
                        });
                        $('#subcategory').trigger('subcategory.');
                    },
                    error: function(xhr) {
                        alert('{{ __('waste_management.er_fet_subcategory') }}');
                    }
                });
            } else {
                $('#subcategory').empty().append('<option value="">{{ __('waste_management.select_category_opt') }}</option>');
                $('#subcategory').trigger('change.');
            }
        });
        $(document).on('change', '#subcategory', function() {
            var category = $('#category').val();
            var subcategory = $(this).val();
            var url = "{{ admin_url('waste_management/getwastetype') }}/" + category + '/' + subcategory;
            // alert(url);
            if (subcategory) {
                $.ajax({
                    url: url,
                    type: 'GET',
                    dataType: 'json',
                    success: function(data) {
                        $('#waste_type').empty().append('<option value="">{{ __('common.select') }}</option>');
                        $.each(data, function(key, value) {
                            $('#waste_type').append('<option value="' + value.id + '">' +
                                value
                                .name + '</option>');
                        });
                        $('#waste_type').trigger('waste_type.');
                    },
                    error: function(xhr) {
                        alert('{{ __('waste_management.er_fet_wastetype') }}');
                    }
                });
            } else {
                $('#waste_type').empty().append('<option value="">{{ __('waste_management.select_category_opt') }}</option>');
                $('#waste_type').trigger('change.');
            }
        });

        function getDepartmentName(locationId) {
            if (locationId) {
                $.ajax({
                    url: "{{ admin_url('location/ajax-list') }}/" + locationId + "/0",
                    type: 'GET',
                    dataType: 'json',
                    success: function(data) {
                        // console.log(data);
                        if (data.length > 0) {
                            $('#department').val(data[0].name);
                            $('#department_id').val(data[0].id);
                        } else {
                            $('#department').val('');
                            $('#department_id').val('');
                        }
                    },
                    error: function(xhr) {
                        alert('{{ __('waste_management.er_fet_dept_name') }}');
                    }
                });
            } else {
                $('#department').val('');
            }
        }
        $(function() {
            /* Datatable */
            var table = $('.datatable-list').DataTable({
                autoWidth: false,
                responsive: true,
                processing: false,
                serverSide: true,
                searching: true,
                ordering: true,
                stateSave: true,
                dom: 'Bfrtip',
                layout: {
                    top2Start: 'buttons',
                    top2End: {
                        search: {
                            placeholder: ''
                        }
                    },
                    topStart: '',
                    topEnd: '',
                    bottomStart: '',
                    bottomEnd: '',
                    bottom2Start: 'info',
                    bottom2End: 'paging'
                },
                ajax: {
                    url: "{{ admin_url('waste_management/disposal') }}",
                    type: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]')
                            .attr('content')
                    },
                    data: function(d) {
                        d.cont_company = $('#cont_company').val();
                        d.cont_location = $('#cont_location').val();
                        d.cont_unit = $('#cont_unit').val();
                        d.cont_dept = $('#cont_dept').val();
                        d.category = $('#category').val();
                        d.subcategory = $('#subcategory').val();
                        d.waste_type = $('#waste_type').val();
                        d.start_date = $('#start_date').val();
                        d.end_date = $('#end_date').val();
                        d.atar_app_status = $('#atar_app_status').val();
                        d.dashboard_comp = $('#dashboard_comp').val();
                        d.dashboard_unit = $('#dashboard_unit').val();
                        d.dashboard_loc = $('#dashboard_loc').val();
                        d.dashboard_department = $('#dashboard_department').val();
                        d.dashboard_status = $('#dashboard_status').val();
                        d.dashboard_start_date = $('#dashboard_start_date').val();
                        d.dashboard_end_date = $('#dashboard_end_date').val();
                        d.dashboard_month = $('#dashboard_month').val();
                    }
                },
                columns: [{
                        data: 'DT_RowIndex',
                        orderable: false,
                        searchable: true,
                    },
                    {
                        data: 'disposal_id',
                        name: 'disposal_id',
                    },
                    {
                        data: 'cat_name',
                        name: 'cat_name',
                    },
                    {
                        data: 'subcat_name',
                        name: 'subcat_name',
                    },
                    {
                        data: 'waste_type_name',
                        name: 'waste_type_name',
                    }, {
                        data: 'disposal_quantity',
                        name: 'disposal_quantity',
                    },
                    {
                        data: 'disposed_date',
                        name: 'disposed_date',
                    },
                    {
                        data: 'action',
                        name: 'action',
                    },
                ],
                language: {
                    paginate: {
                        first: '<i title="{{ __('common.first') }}" class="fa fa-angle-double-left" aria-hidden="true"></i>',
                        last: '<i title="{{ __('common.last') }}" title="Next" class="fa fa-angle-double-right" aria-hidden="true"></i>',
                        next: '<i title="{{ __('common.next') }}" class="fa fa-angle-right" aria-hidden="true"></i>',
                        previous: '<i title="{{ __('common.previous') }}" class="fa fa-angle-left" aria-hidden="true"></i>',
                    },
                    "info": "{{ __('common.dt_info') }}",
                    "infoEmpty": "{{ __('common.dt_infoEmpty') }}",
                    "infoFiltered": "{{ __('common.dt_infoFiltered') }}",
                },
                aLengthMenu: [
                    [10, 25, 50, 100],
                    [10, 25, 50, 100]
                ],
                buttons: [{
                        extend: 'collection',
                        text: '{{ __('common.export') }}',
                        buttons: [{
                                extend: 'pdf',
                                text: '{{ __('common.pdf') }}',
                                action: function(e, dt, button, config) {
                                    var searchValue = $('#datatable-list_filter input').val();
                                    cont_company = $('#cont_company').val();
                                    cont_unit = $('#cont_unit').val();
                                    cont_dept = $('#cont_dept').val();
                                    cont_location = $('#cont_location').val();
                                    category = $('#category').val();
                                    subcategory = $('#subcategory').val();
                                    waste_type = $('#waste_type').val();
                                    cont_resp = $('#obs_assigner_id').val();
                                    start_date = $('#start_date').val();
                                    end_date = $('#end_date').val();
                                    main_status = $('#main_status').val();
                                    dashboard_comp = $('#dashboard_comp').val();
                                    dashboard_unit = $('#dashboard_unit').val();
                                    dashboard_loc = $('#dashboard_loc').val();
                                    dashboard_department = $('#dashboard_department').val();
                                    dashboard_start_date = $('#dashboard_start_date').val();
                                    dashboard_end_date = $('#dashboard_end_date').val();
                                    dashboard_month = $('#dashboard_month').val();
                                    $(".dt-button").removeClass('processing');
                                    $('body').click();
                                    window.location.href =
                                        "{{ admin_url('waste_management/export/pdf') }}" +
                                        '?search=' + searchValue +
                                        '&cont_company=' + cont_company +
                                        '&cont_location=' + cont_location +
                                        '&cont_unit=' + cont_unit +
                                        '&cont_dept=' + cont_dept +
                                        '&cont_resp=' + cont_resp +
                                        '&category=' + category +
                                        '&subcategory=' + subcategory +
                                        '&waste_type=' + waste_type+
                                        '&dashboard_comp=' + dashboard_comp +
                                        '&dashboard_unit=' + dashboard_unit +
                                        '&dashboard_loc=' + dashboard_loc +
                                        '&dashboard_start_date=' + dashboard_start_date +
                                        '&dashboard_end_date=' + dashboard_end_date +
                                        '&dashboard_month=' + dashboard_month +
                                        '&dashboard_department=' + dashboard_department;
                                }
                            },
                            {
                                extend: 'excel',
                                text: '{{ __('common.excel') }}',
                                action: function(e, dt, button, config) {
                                    var searchValue = $('#datatable-list_filter input').val();
                                    cont_company = $('#cont_company').val();
                                    cont_unit = $('#cont_unit').val();
                                    cont_dept = $('#cont_dept').val();
                                    cont_location = $('#cont_location').val();
                                    category = $('#category').val();
                                    subcategory = $('#subcategory').val();
                                    waste_type = $('#waste_type').val();
                                    start_date = $('#start_date').val();
                                    end_date = $('#end_date').val();
                                    dashboard_comp = $('#dashboard_comp').val();
                                    dashboard_unit = $('#dashboard_unit').val();
                                    dashboard_loc = $('#dashboard_loc').val();
                                    dashboard_department = $('#dashboard_department').val();
                                    dashboard_start_date = $('#dashboard_start_date').val();
                                    dashboard_end_date = $('#dashboard_end_date').val();
                                    dashboard_month = $('#dashboard_month').val();
                                    $('body').click();
                                    window.location.href =
                                        "{{ admin_url('waste_management/export/excel') }}" +
                                        '?search=' + searchValue +
                                        '&cont_company=' + cont_company +
                                        '&cont_location=' + cont_location +
                                        '&cont_unit=' + cont_unit +
                                        '&cont_dept=' + cont_dept +
                                        '&cont_resp=' + cont_resp +
                                        '&category=' + category +
                                        '&subcategory=' + subcategory +
                                        '&waste_type=' + waste_type +
                                        '&dashboard_comp=' + dashboard_comp +
                                        '&dashboard_unit=' + dashboard_unit +
                                        '&dashboard_loc=' + dashboard_loc +
                                        '&dashboard_start_date=' + dashboard_start_date +
                                        '&dashboard_end_date=' + dashboard_end_date +
                                        '&dashboard_month=' + dashboard_month +
                                        '&dashboard_department=' + dashboard_department;
                                }
                            },
                        ]
                    },
                    {
                        "extend": 'pageLength',
                        "text": '{{ __('common.show') }} 10 {{ __('common.records') }}'
                    }
                ],
            });
            table.on('length.dt', function(e, settings, len) {
                var text = '{{ __('common.show') }} ' + len + ' {{ __('common.records') }}';
                $('.buttons-page-length').find('span').text(text);
            });
            $(document).on('click', '#searchform', function() {
                table.draw();
            });
            $(document).on('click', '#resetform', function() {
                $('#formsearch .select2').val('');
                $('#formsearch .select2').trigger('change');
                setTimeout(function() {
                    table.draw();
                }, 150);
            });
            /* Delete Record */
            $(document).on('click', '.recordDelete', function() {
                var id = $(this).data('id');
                var login_id = $(this).data('login_id');
                Swal.fire({
                    title: "{{ __('common.are_you_sure') }}",
                    text: "{{ __('waste_management.you_want_to_delete') }}",
                    icon: "warning",
                    showCancelButton: true,
                    confirmButtonClass: "btn-success",
                    cancelButtonClass: "btn-danger",
                    confirmButtonText: "{{ __('common.yes') }}",
                    cancelButtonText: "{{ __('common.no') }}",
                    closeOnConfirm: false,
                    closeOnCancel: true,
                }).then((result) => {
                    if (result.isConfirmed) {
                        Swal.fire({
                            title: "{{ __('common.success') }}",
                            text: "{{ __('waste_management.legal_compliance_deleted') }}",
                            icon: "success",
                            confirmButtonClass: "btn-primary",
                            confirmButtonText: "{{ __('common.ok') }}",
                            closeOnConfirm: false,
                        }).then(() => {
                            $.ajax({
                                url: "{{ admin_url('legal_compliance/delete') }}",
                                type: 'post',
                                headers: {
                                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]')
                                        .attr('content')
                                },
                                data: {
                                    id: id,
                                    login_id: login_id
                                },
                                success: function(response) {
                                    const Toast = Swal.mixin({
                                        toast: true,
                                        position: 'top-right',
                                        showConfirmButton: false,
                                        timer: 3000,
                                        timerProgressBar: true,
                                        didOpen: (toast) => {
                                            toast.addEventListener(
                                                'mouseenter',
                                                Swal.stopTimer)
                                            toast.addEventListener(
                                                'mouseleave',
                                                Swal.resumeTimer
                                            )
                                        }
                                    });
                                    Toast.fire({
                                        icon: 'success',
                                        title: response.msg
                                    });
                                    table.draw();
                                },
                            });
                        });
                    } else if (result.isDismissed) {
                        location.reload();
                    }
                });
            });
        });
    </script>
@endpush
