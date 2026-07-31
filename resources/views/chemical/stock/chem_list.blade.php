@extends('admin.layouts.layout')
@section('title', __('chemical.chem_mang'))
@section('pageurl', admin_url('chemical/stock'))
@section('content')
    <style>
        @media (max-width: 768px) {
            .filter-button {
                display: block;
                width: 100%;
                font-size: 14px;
                margin-bottom: 10px;
                padding: 8px 0;
                text-align: center;
            }
        }
        .custom-btn {
            border-radius: 7px;
            background-color: #262b66;
            color: white;
        }
        .custom-btn:hover {
            background-color: #262b66;
            color: white;
        }
        .custom-btn:focus {
            background-color: #262b66;
            color: white;
        }
        .modal-header {
            background-color: #262b66;
            color: white;
            border-bottom: none;
        }
        .modal-header .modal-title {
            color: white;
            font-size: 20px;
        }
        .modal-header .btn-close {
            filter: invert(1);
        }
        .modal {
            z-index: 1060 !important;
            /* Bootstrap modals use 1050 by default */
        }
        .modal-backdrop {
            z-index: 1040 !important;
        }
        #disposeForm label {
            font-weight: bold;
        }
        label.error {
            color: red;
            font-size: 0.875rem;
            margin-top: 0.25rem;
            display: block;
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
                            <li class="breadcrumb-item" aria-current="page">{{ __('chemical.chem_mang') }}</li>
                            <li class="breadcrumb-item active" aria-current="page">{{ __('chemical.chem_stock') }}</li>
                        </ol>
                    </nav>
                </div>
            </div>
            <!--end breadcrumb-->
            <input type="hidden" class="" name="dashboard_unit" id="dashboard_unit" value="{{ $unit }}">
            <input type="hidden" class="" name="dashboard_loc" id="dashboard_loc" value="{{ $location }}">
            <input type="hidden" class="" name="dashboard_dept" id="dashboard_dept" value="{{ $department }}">
            <input type="hidden" class="" name="dashboard_month" id="dashboard_month" value="{{ $month }}">
            <input type="hidden" class="" name="dashboard_comp" id="dashboard_comp" value="{{ $company }}">
            <input type="hidden" class="" name="dashboard_start_date" id="dashboard_start_date"
                value="{{ $start_date }}">
            <input type="hidden" class="" name="dashboard_end_date" id="dashboard_end_date"
                value="{{ $end_date }}">
            <input type="hidden" class="" name="dashboard_category" id="dashboard_category"
                value="{{ $category }}">
            <input type="hidden" class="" name="dashboard_sub_category" id="dashboard_sub_category"
                value="{{ $sub_category }}">
            <div class="row">
                <div class="col-12">
                    <div class="card mainCard">
                        <div class="card-body">
                            <div class="card-header">
                                <div class="d-lg-flex align-items-center gap-3">
                                    <div class="position-relative">
                                        <h5 class="card-title">{{ __('chemical.view_chem_stock') }}</h5>
                                    </div>
                                    <div class="ms-auto">
                                        <x-button-filter dataId="" class="search" href=""></x-button-filter>
                                        <x-button-back dataId="" class="search"
                                            href="{{ admin_url('chemical/stock') }}"></x-button-back>
                                    </div>
                                </div>
                            </div>
                            <hr />
                            <div class="card">
                                <div id="search" class="collapse">
                                    <form action="" id="formsearch" class="filter_form">
                                        <div class="card-body">
                                            <div class="col-md-12">
                                                <div class="row">
                                                    <div class="col-md-3 mb-3 form-input">
                                                        <label for="cont_company"
                                                            class="form-label ">{{ __('common.company_name') }}</label>
                                                        <select name="cont_company" id="cont_company"
                                                            class=" form-control select2" style="width: 100%">
                                                            <option value="">{{ __('common.select_comp') }}</option>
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
                                                            <option value="">{{ __('common.select_loc') }}</option>
                                                        </select>
                                                    </div>
                                                    <div class="col-md-3 mb-3 form-input">
                                                        <label for="cont_unit"
                                                            class="form-label ">{{ __('common.unit_name') }}</label>
                                                        <select name="cont_unit" id="cont_unit"
                                                            class=" form-control select2" style="width: 100%">
                                                            <option value="">{{ __('common.select_unit') }}</option>
                                                        </select>
                                                    </div>
                                                    <div class="col-md-3 mb-3 form-input">
                                                        <label for="cont_dept"
                                                            class="form-label ">{{ __('common.dept_name') }}</label>
                                                        <select name="cont_dept" id="cont_dept"
                                                            class=" form-control select2" style="width: 100%">
                                                            <option value="">{{ __('common.select_dept') }}</option>
                                                        </select>
                                                    </div>
                                                    <div class="col-md-3 mb-3 form-input">
                                                        <div class="form-group form-input">
                                                            <label
                                                                class="form-label">{{ __('chemical.supplier') }}</label>
                                                            <select name="supplier_data" id="supplier_data"
                                                                class="form-control select2" style="width: 100%">
                                                                <option value="">
                                                                    {{ __('chemical.select_supplier_com_name') }}</option>
                                                                @foreach ($supplier as $sup)
                                                                    <option value="{{ $sup->id }}">
                                                                        {{ $sup->company_name }}
                                                                    </option>
                                                                @endforeach
                                                            </select>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-3 mb-3 form-input">
                                                        <div class="form-group form-input">
                                                            <label class="form-label">{{ __('chemical.cat') }}</label>
                                                            <select name="category" id="category"
                                                                class="form-control select2 cat_id" style="width: 100%">
                                                                <option value="">{{ __('chemical.select_cat') }}
                                                                </option>
                                                                @foreach ($categories as $cat)
                                                                    <option value="{{ $cat->id }}">
                                                                        {{ $cat->category }}
                                                                    </option>
                                                                @endforeach
                                                            </select>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-3">
                                                        <div class="form-group form-input">
                                                            <label class="form-label ">{{ __('chemical.subcat') }}</label>
                                                            <select name="subcategory" id="subcategory"
                                                                class="form-control select2 subcat" style="width: 100%">
                                                                <option value="">{{ __('chemical.select_subcat') }}
                                                                </option>
                                                            </select>
                                                            <span class="text-danger cont_company_error"
                                                                style="font-size: 12px;"></span>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-3">
                                                        <div class="form-group form-input">
                                                            <label
                                                                class="form-label">{{ __('chemical.chemical') }}</label>
                                                            <select name="chemical" id="chemical"
                                                                class="form-control select2 chem" style="width: 100%">
                                                                <option value="">{{ __('chemical.select_chem') }}
                                                                </option>
                                                            </select>
                                                            <span class="text-danger cont_company_error"
                                                                style="font-size: 12px;"></span>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-3">
                                                        <div class="form-group form-input">
                                                            <label class="form-label">{{ __('chemical.purchase_date') }}
                                                            </label>
                                                            <input type="text" name ="start_date" id="start_date"
                                                                class="form-control start_date dates">
                                                        </div>
                                                    </div>
                                                    <div class="col-md-3 ">
                                                        <div class="form-group form-input">
                                                            <label
                                                                class="form-label">{{ __('chemical.expiry_date') }}</label>
                                                            <input type="text" id='end_date' name="end_date"
                                                                class="form-control end_date dates">
                                                        </div>
                                                    </div>
                                                    <div class="col-md-3 mt-3">
                                                        <x-button-search></x-button-search>
                                                        <x-button-reset></x-button-reset>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <hr>
                                    </form>
                                </div>
                                <div class="card-body">
                                    <div class="table-responsive">
                                        <table id="datatable-list"
                                            class="table primary-table-bordered table-bordered table-striped display responsive nowrap w-100 mt-2 datatable-list">
                                            <thead class="thead-primary">
                                                <tr>
                                                    <th>{{ __('common.sno') }}</th>
                                                    <th>{{ __('chemical.supplier_comp_name') }}</th>
                                                    <th>{{ __('chemical.cat') }}</th>
                                                    <th>{{ __('chemical.subcat') }}</th>
                                                    <th>{{ __('chemical.chemical') }}</th>
                                                    <th>{{ __('chemical.total_quantity') }}</th>
                                                    <th>{{ __('chemical.purchase_date') }}</th>
                                                    <th>{{ __('chemical.expiry_date') }}</th>
                                                </tr>
                                            </thead>
                                        </table>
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
            var firstTh = $('.datatable-list thead th:first');
            firstTh.removeClass('sorting_asc');
        });
        $('#start_date').datepicker({
            autoclose: true,
            format: 'dd-mm-yyyy',
            todayHighlight: true
        });
        $('#end_date').datepicker({
            autoclose: true,
            format: 'dd-mm-yyyy',
            todayHighlight: true
        });
        $(document).ready(function() {
            $('.start_date').datepicker({
                format: 'dd-mm-yyyy',
                autoclose: true,
                todayHighlight: true
            }).on('changeDate', function(e) {
                $('.end_date').datepicker('setStartDate', e.date);
            });
            $('.end_date').datepicker({
                format: 'dd-mm-yyyy',
                autoclose: true,
                todayHighlight: true
            }).on('changeDate', function(e) {
                $('.start_date').datepicker('setEndDate', e.date);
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
                        alert("{{ __('common.er_fet_loc') }}");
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
                        alert("{{ __('common.er_fet_unit') }}");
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
                        alert("{{ __('common.er_fet_dep') }}");
                    }
                });
            } else {
                $('#cont_dept').empty().append('<option value="">{{ __('common.select_dept') }}</option>');
                $('#cont_dept').trigger('change.');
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
                        } else {
                            $('#department').val('');
                        }
                    },
                    error: function(xhr) {
                        alert("{{ __('common.er_fet_dep') }}");
                    }
                });
            } else {
                $('#department').val('');
            }
        }
        $(document).ready(function() {
            $(document).on('change', '.cat_id', function() {
                var catId = $(this).val();
                // alert(catId);
                var row = $(this).closest('.filter_form');
                var subcategoryDropdown = row.find('.subcat');
                var chemicalDropdown = row.find('.chem');
                subcategoryDropdown.empty().append(
                    '<option value="">{{ __('chemical.select_subcat') }}</option>');
                chemicalDropdown.empty().append(
                    '<option value="">{{ __('chemical.select_chem') }}</option>');
                if (catId) {
                    getSubcategoryData(catId, subcategoryDropdown);
                }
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
                var row = $(this).closest('.filter_form');
                var chemicalDropdown = row.find('.chem');
                chemicalDropdown.empty().append(
                    '<option value="">{{ __('chemical.select_chem') }}</option>');
                if (subcatId) {
                    getChemicalData(subcatId, chemicalDropdown);
                }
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
        });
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
                    url: "{{ admin_url('chemical/chem_list') }}",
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
                        d.chemical = $('#chemical').val();
                        d.supplier_data = $('#supplier_data').val();
                        d.start_date = $('#start_date').val();
                        d.end_date = $('#end_date').val();
                        d.dashboard_comp = $('#dashboard_comp').val();
                        d.dashboard_unit = $('#dashboard_unit').val();
                        d.dashboard_loc = $('#dashboard_loc').val();
                        d.dashboard_dept = $('#dashboard_dept').val();
                        d.dashboard_start_date = $('#dashboard_start_date').val();
                        d.dashboard_end_date = $('#dashboard_end_date').val();
                        d.dashboard_month = $('#dashboard_month').val();
                        d.dashboard_category = $('#dashboard_category').val();
                        d.dashboard_sub_category = $('#dashboard_sub_category').val();
                    }
                },
                columns: [{
                        data: 'DT_RowIndex',
                        orderable: false,
                        searchable: true,
                    },
                    {
                        data: 'company_name',
                        name: 'company_name',
                    },
                    {
                        data: 'category',
                        name: 'category',
                    },
                    {
                        data: 'subcategory',
                        name: 'subcategory',
                    }, {
                        data: 'chemical',
                        name: 'chemical',
                    },
                    {
                        data: 'total_quantity',
                        name: 'total_quantity',
                    },
                    {
                        data: 'purchase_date',
                        name: 'purchase_date',
                    },
                    {
                        data: 'expiry_date',
                        name: 'expiry_date',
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
                                    chemical = $('#chemical').val();
                                    supplier_data = $('#supplier_data').val();
                                    start_date = $('#start_date').val();
                                    end_date = $('#end_date').val();
                                    var dashboard_comp = $('#dashboard_comp').val();
                                    var dashboard_unit = $('#dashboard_unit').val();
                                    var dashboard_loc = $('#dashboard_loc').val();
                                    var dashboard_dept = $('#dashboard_dept').val();
                                    var dashboard_month = $('#dashboard_month').val();
                                    var dashboard_start_date = $('#dashboard_start_date').val();
                                    var dashboard_end_date = $('#dashboard_end_date').val();
                                    var dashboard_category = $('#dashboard_category').val();
                                    var dashboard_sub_category = $('#dashboard_sub_category')
                                        .val();
                                    $(".dt-button").removeClass('processing');
                                    $('body').click();
                                    window.location.href =
                                        "{{ admin_url('chemical/chem/export/pdf') }}" +
                                        '?search=' + searchValue +
                                        '&cont_company=' + cont_company +
                                        '&cont_location=' + cont_location +
                                        '&cont_unit=' + cont_unit +
                                        '&cont_dept=' + cont_dept +
                                        '&category=' + category +
                                        '&subcategory=' + subcategory +
                                        '&chemical=' + chemical +
                                        '&supplier_data=' + supplier_data +
                                        '&start_date=' + start_date +
                                        '&dashboard_comp=' + encodeURIComponent(
                                            dashboard_comp) +
                                        '&dashboard_unit=' + encodeURIComponent(
                                            dashboard_unit) +
                                        '&dashboard_loc=' + encodeURIComponent(dashboard_loc) +
                                        '&dashboard_dept=' + encodeURIComponent(
                                            dashboard_dept) +
                                        '&dashboard_month=' + encodeURIComponent(
                                            dashboard_month) +
                                        '&dashboard_start_date=' + encodeURIComponent(
                                            dashboard_start_date) +
                                        '&dashboard_end_date=' + encodeURIComponent(
                                            dashboard_end_date) +
                                        '&dashboard_category=' + encodeURIComponent(
                                            dashboard_category) +
                                        '&dashboard_sub_category=' + encodeURIComponent(
                                            dashboard_sub_category) +
                                        '&end_date=' + encodeURIComponent(end_date);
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
                                    chemical = $('#chemical').val();
                                    supplier_data = $('#supplier_data').val();
                                    start_date = $('#start_date').val();
                                    end_date = $('#end_date').val();
                                    var dashboard_comp = $('#dashboard_comp').val();
                                    var dashboard_unit = $('#dashboard_unit').val();
                                    var dashboard_loc = $('#dashboard_loc').val();
                                    var dashboard_dept = $('#dashboard_dept').val();
                                    var dashboard_month = $('#dashboard_month').val();
                                    var dashboard_start_date = $('#dashboard_start_date').val();
                                    var dashboard_end_date = $('#dashboard_end_date').val();
                                    var dashboard_category = $('#dashboard_category').val();
                                    var dashboard_sub_category = $('#dashboard_sub_category')
                                        .val();
                                    $('body').click();
                                    window.location.href =
                                        "{{ admin_url('chemical/chem/export/excel') }}" +
                                        '?search=' + searchValue +
                                        '&cont_company=' + cont_company +
                                        '&cont_location=' + cont_location +
                                        '&cont_unit=' + cont_unit +
                                        '&cont_dept=' + cont_dept +
                                        '&category=' + category +
                                        '&subcategory=' + subcategory +
                                        '&chemical=' + chemical +
                                        '&supplier_data=' + supplier_data +
                                        '&start_date=' + start_date +
                                        '&dashboard_comp=' + encodeURIComponent(
                                            dashboard_comp) +
                                        '&dashboard_unit=' + encodeURIComponent(
                                            dashboard_unit) +
                                        '&dashboard_loc=' + encodeURIComponent(dashboard_loc) +
                                        '&dashboard_dept=' + encodeURIComponent(
                                            dashboard_dept) +
                                        '&dashboard_month=' + encodeURIComponent(
                                            dashboard_month) +
                                        '&dashboard_start_date=' + encodeURIComponent(
                                            dashboard_start_date) +
                                        '&dashboard_end_date=' + encodeURIComponent(
                                            dashboard_end_date) +
                                        '&dashboard_category=' + encodeURIComponent(
                                            dashboard_category) +
                                        '&dashboard_sub_category=' + encodeURIComponent(
                                            dashboard_sub_category) +
                                        '&end_date=' + encodeURIComponent(end_date);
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
                $('#formsearch .dates').val('');
                $('#formsearch .dates').trigger('change');
                setTimeout(function() {
                    table.draw();
                }, 150);
            });
        });
    </script>
@endpush
