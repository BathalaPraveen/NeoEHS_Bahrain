@extends('admin.layouts.layout')
@section('title', __('carbon.production_list'))
@section('pageurl', admin_url('carbon/production/list'))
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
                    <li class="breadcrumb-item" aria-current="page">{{ __('carbon.carbon_emission') }}</li>
                    <li class="breadcrumb-item active" aria-current="page">{{ __('carbon.production') }}</li>
                </ol>
            </nav>
        </div>

        <div class="row">
            <div class="col-12">
                <div class="card mainCard">

                    {{-- Header --}}
                    <div class="card-header">
                        <div class="d-lg-flex align-items-center gap-3">
                            <h5 class="card-title">{{ __('carbon.production_list') }}</h5>
                            <div class="ms-auto">
                                <x-button-filter dataId="" class="search" href=""
                                            style="margin-right: 2px;"></x-button-filter>
                                <x-button-add href="{{ admin_url('carbon/production/add') }}" dataId=""
                                    class=""></x-button-add>
                            </div>
                        </div>
                    </div>
                      <input type="hidden" class="" name="dashboard_year" id="dashboard_year"
                                value="{{ $dashboardyear }}">
                    <div class="card">
                        <div id="search" class="collapse">
                            <form action="" id="formsearch" class="filter_form">
                                <div class="card-body">
                                    <div class="col-md-12">
                                        <div class="row">
                                            <div class="col-md-4 mb-3 form-input">
                                                <label for="country"
                                                    class="form-label ">{{ __('carbon.country') }}</label>
                                                <select name="country" id="country"
                                                    class="form-control select2" style="width: 100%">
                                                    <option value="">{{ __('carbon.select_country') }}</option>
                                                    @foreach ($countries as $country)
                                                        <option value="{{ encryptId($country->id) }}">
                                                            {{ $country->country }}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                            <div class="col-md-4 mb-3 form-input">
                                                <label for="carbon_location"
                                                    class="form-label ">{{ __('carbon.location_name') }}</label>
                                                <select name="carbon_location" id="carbon_location"
                                                    class="form-control select2" style="width: 100%">
                                                    <option value="">{{ __('carbon.select_location') }}</option>
                                                </select>
                                            </div>
                                            <div class="col-md-4 mb-2">
                                                <div class="form-group form-input">
                                                <label class="form-label">{{ __('carbon.select_year') }}</label>
                                                    <select class="form-control select2" id="year" name="year">
                                                        <option value="" selected>{{ __('carbon.select_year') }}</option>
                                                    </select>
                                                    <span id="year_error" class="error-message"></span>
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
                                            <th>{{ __('carbon.country') }}</th>
                                            <th>{{ __('carbon.location') }}</th>
                                            <th>{{ __('carbon.year') }}</th>
                                            <th>{{ __('carbon.total_production') }}</th>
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
        $(document).on('change', '#country', function() {
            var country_id = $(this).val();
            if (country_id) {
                $.ajax({
                    url: "{{ admin_url('carbon/location/ajax-list') }}/" + country_id + "/0",
                    type: 'GET',
                    dataType: 'json',
                    success: function(data) {
                        $('#carbon_location').empty().append('<option value="">{{ __('carbon.select_location') }}</option>');
                        $.each(data, function(key, value) {
                            $('#carbon_location').append('<option value="' + value.id + '">' +
                                value.name + '</option>');
                        });
                        $('#carbon_location').trigger('change.');
                    },
                    error: function(xhr) {
                        alert('{{ __('carbon.fetch_error_locations') }}');
                    }
                });
            } else {
                $('#carbon_location').empty().append('<option value="">{{ __('carbon.select_location') }}</option>');
                $('#carbon_location').trigger('change.');
            }
        });
        var selectedyear = "{{ $production->year ?? '' }}";

        const startYear = 2017;
        const currentYear = new Date().getFullYear();
        const dropdown = document.getElementById('year');

        // Clear existing options except first
        dropdown.innerHTML = '<option value="" selected>{{ __('carbon.select_year') }}</option>';

        for (let year = startYear; year <= currentYear; year++) {
            const option = document.createElement('option');
            option.value = year;
            option.textContent = '{{ __('carbon.fy') }} ' + year + ' - ' + (year + 1);

            if (selectedyear && selectedyear == year) {
                option.selected = true;
            }

            dropdown.appendChild(option);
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
                    url: "{{ admin_url('carbon/production/list') }}",
                    type: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]')
                            .attr('content')
                    },
                    data: function(d) {
                        d.country = $('#country').val();
                        d.carbon_location = $('#carbon_location').val();
                        d.year = $('#year').val();
                        d.dashboard_year = $('#dashboard_year').val();
                    }
                },
                columns: [{
                        data: 'DT_RowIndex',
                        orderable: false,
                        searchable: true,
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
                        data: 'year',
                        name: 'year',
                    },
                    {
                        data: 'production',
                        name: 'production',
                    },
                    {
                        data: 'created_date',
                        name: 'created_date',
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
                                    var country = $('#country').val();
                                    var carbon_location = $('#carbon_location').val();
                                    var year = $('#year').val();
                                    var dashboard_year = $('#dashboard_year').val();

                                    $(".dt-button").removeClass('processing');
                                    $('body').click();
                                    window.location.href =
                                        "{{ admin_url('carbon/production/export/pdf') }}" +
                                        '?search=' + encodeURIComponent(searchValue) +
                                        '&country=' + encodeURIComponent(country) +
                                        '&carbon_location=' + encodeURIComponent(carbon_location) +
                                        '&dashboard_year=' + encodeURIComponent(dashboard_year) +
                                        '&year=' + encodeURIComponent(year);
                                }
                            },
                            {
                                extend: 'excel',
                                text: '{{ __('common.excel') }}',
                                action: function(e, dt, button, config) {
                                    var searchValue = $('#datatable-list_filter input').val();
                                    var country = $('#country').val();
                                    var carbon_location = $('#carbon_location').val();
                                    var year = $('#year').val();
                                    var dashboard_year = $('#dashboard_year').val();
                                    $('body').click();
                                    window.location.href =
                                        "{{ admin_url('carbon/production/export/excel') }}" +
                                        '?search=' + encodeURIComponent(searchValue) +
                                        '&country=' + encodeURIComponent(country) +
                                        '&carbon_location=' + encodeURIComponent(carbon_location) +
                                        '&dashboard_year=' + encodeURIComponent(dashboard_year) +
                                        '&year=' + encodeURIComponent(year);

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