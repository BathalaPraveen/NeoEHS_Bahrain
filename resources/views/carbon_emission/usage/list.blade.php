@extends('admin.layouts.layout')
@section('title', 'Usage List')
@section('pageurl', admin_url('carbon/usage/list'))
@section('content')

<div class="main-content app-content">
    <div class="container-fluid">

        {{-- Breadcrumb --}}
        <div class="card page-breadcrumb d-none d-sm-flex p-2 mb-3">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0 p-0">
                    <li class="breadcrumb-item">
                        <a href="{{ admin_url('home') }}"><i class="bx bx-home-alt"></i></a>
                    </li>
                    <li class="breadcrumb-item" aria-current="page">Carbon Emission</li>
                    <li class="breadcrumb-item active" aria-current="page">Usage</li>
                </ol>
            </nav>
        </div>

        <div class="row">
            <div class="col-12">
                <div class="card mainCard">

                    {{-- Header --}}
                    <div class="card-header">
                        <div class="d-lg-flex align-items-center gap-3">
                            <h5 class="card-title">Usage List</h5>
                            <div class="ms-auto">
                                <x-button-filter dataId="" class="search" href=""
                                            style="margin-right: 2px;"></x-button-filter>
                                <x-button-add href="{{ admin_url('carbon/usage/add') }}" dataId=""
                                    class=""></x-button-add>
                            </div>
                        </div>
                    </div>
                     <input type="hidden" class="" name="dashboard_year" id="dashboard_year"
                                value="{{ $dashboardyear }}">
                    <input type="hidden" class="" name="dashboard_category" id="dashboard_category"
                                value="{{ $dashboardcategory }}">
                    <input type="hidden" class="" name="dashboard_location" id="dashboard_location"
                                value="{{ $dashboardlocation }}">
                    <div class="card">
                        <div id="search" class="collapse">
                            <form action="" id="formsearch" class="filter_form">
                                <div class="card-body">
                                    <div class="col-md-12">
                                        <div class="row">
                                            <div class="col-md-4 mb-3">
                                                <div class="form-group form-input">
                                                    <label class="form-label ">Category</label>
                                                    <select name="category" id="category" class=" form-control select2"
                                                        style="width: 100%">
                                                        <option value="">Select Category
                                                        </option>
                                                        @foreach ($categoryList as $category)
                                                            <option value="{{ $category->id }}">
                                                                {{ $category->category }}
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                    <span class="text-danger category_error"
                                                        style="font-size: 12px;"></span>
                                                </div>
                                            </div>
                                            <div class="col-md-4 mb-3">
                                                <div class="form-group form-input">
                                                    <label class="form-label ">Sub Category</label>
                                                    <select name="subcategory" id="subcategory"
                                                        class=" form-control select2" style="width: 100%">
                                                        <option value="">Select Sub Category
                                                        </option>

                                                    </select>
                                                    <span class="text-danger subcategory_error"
                                                        style="font-size: 12px;"></span>
                                                </div>
                                            </div>
                                            <div class="col-md-4 mb-3">
                                                <div class="form-group form-input">
                                                    <label class="form-label ">Sub Category Data</label>
                                                    <select name="subcategorydata" id="subcategorydata"
                                                        class=" form-control select2" style="width: 100%">
                                                        <option value="">Select Sub Category
                                                        </option>

                                                    </select>
                                                    <span class="text-danger subcategorydata_error"
                                                        style="font-size: 12px;"></span>

                                                </div>
                                            </div>
                                            <div class="col-md-4 mb-2">
                                                <div class="form-group form-input">
                                                    <label class="form-label ">Country</label>
                                                    <select name="country" id="country" class=" form-control select2"
                                                        style="width: 100%">
                                                        <option value="">Select Country</option>
                                                        @foreach ($country as $cou)
                                                            <option value="{{ encryptId($cou->id) }}">
                                                                {{ $cou->country }}</option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-md-4 mb-2">
                                                <div class="form-group form-input">
                                                    <label class="form-label">{{ __('common.loc_name') }}</label>
                                                    <select name="carbon_location" id="carbon_location"
                                                        class=" form-control select2" style="width: 100%">
                                                        <option value="">Select Location</option>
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
                            {{-- Table --}}
                            <div class="table-responsive">
                                <table id="datatable-list"
                                    class="table primary-table-bordered table-bordered table-striped display responsive nowrap w-100 mt-2 datatable-list">
                                    <thead class="thead-primary">
                                        <tr>
                                            <th>{{ __('common.sno') }}</th>
                                            <th>Category</th>
                                            <th>Sub Category</th>
                                            <th>Sub Category Data</th>
                                            <th>Country</th>
                                            <th>Location</th>
                                            <th>Particular</th>
                                            <th>Usage Quantity</th>
                                            <th>Emission  Factor</th>
                                            <th>Overall Result</th>
                                            <th>Year</th>
                                            <th>Reported By</th>
                                            <th>{{ __('common.created_date') }}</th>
                                            <th>{{ __('common.action') }}</th>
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
@stop
@push('script')
    <script type="text/javascript">
        $(document).ready(function() {
            var firstTh = $('.datatable-list thead th:first');
            firstTh.removeClass('sorting_asc');
        });
        $(document).on('change', '#category', function() {
            var categoryId = $(this).val();
            if (categoryId) {
                $.ajax({
                    url: "{{ admin_url('carbon/ajax-list') }}/" + categoryId,
                    type: 'GET',
                    dataType: 'json',
                    success: function(data) {
                        $('#subcategory').empty().append(
                            '<option value="">Select Sub Category</option>');
                        $.each(data.subcategoryList, function(key, value) {
                            $('#subcategory').append('<option value="' + value.id + '">' + value
                                .subcategory + '</option>');
                        });
                        $('#subcategory').trigger('change');
                    },
                    error: function(xhr) {
                        alert('Error fetching subcategories. Please try again.');
                    }
                });
            } else {
                $('#subcategory').empty().append('<option value="">Select Sub Category</option>');
                $('#subcategory').trigger('change');
            }
        });

        $(document).on('change', '#subcategory', function() {
            var subcategoryId = $(this).val();
            if (subcategoryId) {
                $.ajax({
                    url: "{{ admin_url('carbon/getsubcatdata') }}/" + subcategoryId,
                    type: 'GET',
                    dataType: 'json',
                    success: function(data) {
                        $('#subcategorydata').empty().append(
                            '<option value="">Select Sub Category Data</option>');
                        $.each(data.subcategorydataList, function(key, value) {
                            $('#subcategorydata').append('<option value="' + value.id + '">' +
                                value
                                .subcategorydata + '</option>');
                        });
                        $('#subcategorydata').trigger('change');
                    },
                    error: function(xhr) {
                        alert('Error fetching subcategories. Please try again.');
                    }
                });
            } else {
                $('#subcategorydata').empty().append('<option value="">Select Sub Category Data</option>');
                $('#subcategorydata').trigger('change');
            }
        });
        $(document).on('change', '#country', function() {
            var country_id = $(this).val();
            if (country_id) {
                $.ajax({
                    url: "{{ admin_url('carbon/location/ajax-list') }}/" + country_id + "/0",
                    type: 'GET',
                    dataType: 'json',
                    success: function(data) {
                        $('#carbon_location').empty().append(
                            '<option value="">Select Location</option>');
                        $.each(data, function(key, value) {
                            $('#carbon_location').append('<option value="' + value.id + '">' +
                                value
                                .name + '</option>');
                        });
                        $('#carbon_location').trigger('change.');
                    },
                    error: function(xhr) {
                        alert('Error fetching locations. Please try again.');
                    }
                });
            } else {
                $('#carbon_location').empty().append('<option value="">Select Location</option>');
                $('#carbon_location').trigger('change.');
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
                    url: "{{ admin_url('carbon/usage/list') }}",
                    type: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]')
                            .attr('content')
                    },
                    data: function(d) {
                        d.category = $('#category').val();
                        d.subcategory = $('#subcategory').val();
                        d.subcategorydata = $('#subcategorydata').val();
                        d.country = $('#country').val();
                        d.carbon_location = $('#carbon_location').val();
                        d.dashboard_year = $('#dashboard_year').val();
                        d.dashboard_category = $('#dashboard_category').val();
                        d.dashboard_location = $('#dashboard_location').val();
                    }
                },
                columns: [{
                        data: 'DT_RowIndex',
                        orderable: false,
                        searchable: true,
                    },
                    {
                        data: 'category',
                        name: 'category',
                    },
                    {
                        data: 'subcategory',
                        name: 'subcategory',
                    },
                    {
                        data: 'subcategorydata',
                        name: 'subcategorydata',
                    },
                    {
                        data: 'country',
                        name: 'country',
                    },
                    {
                        data: 'location',
                        name: 'location',
                    },
                    {
                        data: 'particular',
                        name: 'particular',
                    },

                    {
                        data: 'usage_number',
                        name: 'usage_number',
                    },
                    {
                        data: 'ef_value',
                        name: 'ef_value',
                    },
                    {
                        data: 'overall_result',
                        name: 'overall_result',
                    },
                     {
                        data: 'month',
                        name: 'month',
                    },
                     {
                        data: 'reported_by',
                        name: 'reported_by',
                    },
                    {
                        data: 'created_date',
                        name: 'created_date',
                    },
                    {
                        data: 'action',
                        name: 'action',
                        orderable: false,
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
                                    var country = $('#country').val();
                                    var carbon_location = $('#carbon_location').val();
                                    var category = $('#category').val();
                                    var subcategory = $('#subcategory').val();
                                    var subcategorydata = $('#subcategorydata').val();
                                    var dashboard_year = $('#dashboard_year').val();
                                    var dashboard_category = $('#dashboard_category').val();
                                    var dashboard_location = $('#dashboard_location').val();


                                    $(".dt-button").removeClass('processing');
                                    $('body').click();
                                    window.location.href =
                                        "{{ admin_url('carbon/usage/export/pdf') }}" +
                                        '?search=' + encodeURIComponent(searchValue) +
                                        '&country=' + encodeURIComponent(country) +
                                        '&carbon_location=' + encodeURIComponent(carbon_location) +
                                        '&category=' + encodeURIComponent(category) +
                                        '&subcategory=' + encodeURIComponent(subcategory) +
                                        '&dashboard_year=' + encodeURIComponent(dashboard_year) +
                                        '&dashboard_category=' + encodeURIComponent(dashboard_category) +
                                        '&dashboard_location=' + encodeURIComponent(dashboard_location) +
                                        '&subcategorydata=' + encodeURIComponent(subcategorydata);
                                }
                            },
                            {
                                extend: 'excel',
                                text: '{{ __('common.excel') }}',
                                action: function(e, dt, button, config) {
                                    var searchValue = $('#datatable-list_filter input').val();
                                    var country = $('#country').val();
                                    var carbon_location = $('#carbon_location').val();
                                    var category = $('#category').val();
                                    var subcategory = $('#subcategory').val();
                                    var subcategorydata = $('#subcategorydata').val();
                                    var dashboard_year = $('#dashboard_year').val();
                                    var dashboard_category = $('#dashboard_category').val();
                                    var dashboard_location = $('#dashboard_location').val();
                                    $('body').click();
                                    window.location.href =
                                        "{{ admin_url('carbon/usage/export/excel') }}" +
                                        '?search=' + encodeURIComponent(searchValue) +
                                        '&country=' + encodeURIComponent(country) +
                                        '&carbon_location=' + encodeURIComponent(carbon_location) +
                                        '&category=' + encodeURIComponent(category) +
                                        '&subcategory=' + encodeURIComponent(subcategory) +
                                        '&dashboard_year=' + encodeURIComponent(dashboard_year) +
                                        '&dashboard_category=' + encodeURIComponent(dashboard_category) +
                                        '&dashboard_location=' + encodeURIComponent(dashboard_location) +
                                        '&subcategorydata=' + encodeURIComponent(subcategorydata);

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
                $('.datatable-list').DataTable().draw();
            });
            $(document).on('click', '#resetform', function() {
                 $('#formsearch .select2').val('');
                $('#start_date').val('');
                $('#end_date').val('');
                $('#formsearch .select2').trigger('change');
                setTimeout(function() {
                    table.draw();
                }, 150);
            });
        });
    </script>
@endpush
