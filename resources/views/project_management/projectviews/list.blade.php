@extends('admin.layouts.layout')
@section('title', __('project.project_list'))
@section('pageurl', admin_url('project_management/project/list'))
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
                        <li class="breadcrumb-item">{{ __('project.project_management') }}</li>
                        <li class="breadcrumb-item active">{{ __('project.project_list') }}</li>
                    </ol>
                </nav>
            </div>

            <div class="row">
                <div class="col-12">
                    <div class="card mainCard">

                        {{-- Header --}}
                        <div class="card-header">
                            <div class="d-lg-flex align-items-center gap-3">
                                <h5 class="card-title">{{ __('project.project_list') }}</h5>
                                <div class="ms-auto">
                                    <x-button-filter dataId="" class="search me-1" href=""></x-button-filter>
                                    <x-button-add href="{{ admin_url('project_management/add') }}" dataId=""
                                        class=""></x-button-add>

                                </div>
                            </div>
                        </div>
                        <input type="hidden" class="" name="dashboard_unit" id="dashboard_unit"
                            value="{{ $unit }}">
                        <input type="hidden" class="" name="dashboard_laoc" id="dashboard_loc"
                            value="{{ $location }}">
                        <input type="hidden" class="" name="dashboard_comp" id="dashboard_comp"
                            value="{{ $company }}">
                        <input type="hidden" class="" name="dashboard_dept" id="dashboard_dept"
                            value="{{ $department }}">
                        <input type="hidden" class="" name="dashboard_start_date" id="dashboard_start_date"
                            value="{{ $start_date }}">
                        <input type="hidden" class="" name="dashboard_end_date" id="dashboard_end_date"
                            value="{{ $end_date }}">
                        <input type="hidden" class="" name="project__status" id="project_status"
                            value="{{ $selectedStatus }}">
                        <input type="hidden" class="" name="dashboard_month" id="dashboard_month"
                            value="{{ $month }}">
                        <input type="hidden" class="" name="calendar_date" id="calendar_date"
                            value="{{ $calendar_date }}">

                        <div class="card-body">

                            {{-- Search Filter --}}
                            <div id="search" class="collapse">
                                <form id="formsearch">
                                    <div class="row">

                                        <div class="col-md-3 form-input">
                                            <label class="form-label">{{ __('common.company_name') }}</label>
                                            <select id="cont_company" class="form-control select2">
                                                <option value="">{{ __('common.select_comp') }}</option>
                                                @foreach ($companyList as $company)
                                                    <option value="{{ encryptId($company->id) }}">
                                                        {{ $company->company_name }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>

                                        <div class="col-md-3 form-input">
                                            <label class="form-label">{{ __('common.loc_name') }}</label>
                                            <select id="cont_location" class="form-control select2">
                                                <option value="">{{ __('common.select_loc') }}</option>
                                            </select>
                                        </div>

                                        <div class="col-md-3 form-input">
                                            <label class="form-label">{{ __('common.unit_name') }}</label>
                                            <select id="cont_unit" class="form-control select2">
                                                <option value="">{{ __('common.select_unit') }}</option>
                                            </select>
                                        </div>

                                        <div class="col-md-3 form-input">
                                            <label class="form-label">{{ __('common.dept_name') }}</label>
                                            <select id="cont_dept" class="form-control select2">
                                                <option value="">{{ __('common.select_dept') }}</option>
                                            </select>
                                        </div>
                                        <div class="col-md-3 mt-2 form-input">
                                            <label class="form-label">{{ __('common.start_date') }}</label>
                                            <input type="text" id="start_date" class="form-control start_date">
                                        </div>

                                        <div class="col-md-3 mt-2 form-input">
                                            <label class="form-label">{{ __('common.end_date') }}</label>
                                            <input type="text" id="end_date" class="form-control end_date">
                                        </div>

                                        <div class="col-md-3 mt-2 form-input">
                                            <label class="form-label">{{ __('common.status') }}</label>
                                            <select name="statuslist" id="statuslist"
                                                class="form-control select2 status_id" style="width: 100%">
                                                <option value="">{{ __('project.select_status') }}</option>
                                                @foreach ($ListSatus as $status)
                                                    <option value="{{ $status->status_id }}">
                                                        {{ strip_tags($status->status_text) }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>

                                        <div class="col-md-4 mt-3 d-flex gap-2">
                                            <x-button-search />
                                            <x-button-reset />
                                        </div>

                                    </div>
                                </form>
                                <hr>
                            </div>

                            {{-- Table --}}
                            <div class="table-responsive">
                                <table id="datatable-list"
                                    class="table primary-table-bordered table-bordered table-striped display responsive nowrap w-100 mt-2 datatable-list">
                                    <thead class="thead-primary">
                                        <tr>
                                            <th>{{ __('common.sno') }}</th>
                                            <th>{{ __('project.project_id') }}</th>
                                            <th>{{ __('common.company_name') }}</th>
                                            <th>{{ __('common.loc_name') }}</th>
                                            <th>{{ __('common.unit_name') }}</th>
                                            <th>{{ __('common.dept_name') }}</th>
                                            <th>{{ __('project.project') }}</th>
                                            <th>{{ __('common.start_date') }}</th>
                                            <th>{{ __('common.end_date') }}</th>
                                            <th>{{ __('common.status') }}</th>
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
@stop

@push('script')
    <script>
        $(function() {

            $('#start_date, #end_date').datepicker({
                autoclose: true,
                format: 'dd-mm-yyyy',
                todayHighlight: true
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
                                $('#cont_location').append('<option value="' + value
                                    .id + '">' +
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
                    $('#cont_location').empty().append(
                        '<option value="">{{ __('common.select_loc') }}</option>');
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
                                $('#cont_unit').append('<option value="' + value.id +
                                    '">' + value
                                    .name + '</option>');
                            });
                            $('#cont_unit').trigger('change.');
                        },
                        error: function(xhr) {
                            alert(__('common.er_fet_unit'));
                        }
                    });
                } else {
                    $('#cont_unit').empty().append(
                        '<option value="">{{ __('common.select_unit') }}</option>');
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
                                $('#cont_dept').append('<option value="' + value.id +
                                    '">' +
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
                    $('#cont_dept').empty().append(
                        '<option value="">{{ __('common.select_dept') }}</option>');
                    $('#cont_dept').trigger('change.');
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
                        url: "{{ admin_url('project_management/project/list') }}",
                        type: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]')
                                .attr('content')
                        },
                        data: function(d) {
                            d.cont_location = $('#cont_location').val();
                            d.cont_company = $('#cont_company').val();
                            d.cont_unit = $('#cont_unit').val();
                            d.cont_dept = $('#cont_dept').val();
                            d.start_date = $('#start_date').val();
                            d.end_date = $('#end_date').val();
                            d.statuslist = $('#statuslist').val();
                            d.dashboard_comp = $('#dashboard_comp').val();
                            d.dashboard_unit = $('#dashboard_unit').val();
                            d.dashboard_dept = $('#dashboard_dept').val();
                            d.dashboard_loc = $('#dashboard_loc').val();
                            d.dashboard_start_date = $('#dashboard_start_date').val();
                            d.dashboard_end_date = $('#dashboard_end_date').val();
                            d.project_status = $('#project_status').val();
                            d.dashboard_month = $('#dashboard_month').val();
                            d.calendar_date = $('#calendar_date').val();

                        }
                    },
                    columns: [{
                            data: 'DT_RowIndex',
                            orderable: false,
                            searchable: true,
                        },
                        {
                            data: 'project_unique_id',
                            name: 'project_unique_id',
                        },
                        {
                            data: 'company_name',
                            name: 'company_name',
                        },
                        {
                            data: 'location_name',
                            name: 'location_name',
                        },
                        {
                            data: 'unit_name',
                            name: 'unit_name',
                        }, {
                            data: 'department_name',
                            name: 'department_name',
                        },
                        {
                            data: 'project_name',
                            name: 'project_name',
                        },
                        {
                            data: 'sdate',
                            name: 'sdate',
                        },

                        {
                            data: 'edate',
                            name: 'edate',
                        },
                        {
                            data: 'titileStat1',
                            name: 'titileStat1',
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
                                        var searchValue = $(
                                            '#datatable-list_filter input').val();
                                        var cont_company = $('#cont_company').val();
                                        var cont_unit = $('#cont_unit').val();
                                        var cont_dept = $('#cont_dept').val();
                                        var cont_location = $('#cont_location').val();
                                        var start_date = $('#start_date').val();
                                        var end_date = $('#end_date').val();
                                        var statuslist = $('#statuslist').val();
                                        var dashboard_comp = $('#dashboard_comp').val();
                                        var dashboard_unit = $('#dashboard_unit').val();
                                        var dashboard_dept = $('#dashboard_dept').val();
                                        var dashboard_loc = $('#dashboard_loc').val();
                                        var project_status = $('#project_status').val();
                                        var dashboard_month = $('#dashboard_month')
                                        .val();
                                        var calendar_date = $('#calendar_date').val();
                                        var dashboard_start_date = $(
                                            '#dashboard_start_date').val();
                                        var dashboard_end_date = $(
                                            '#dashboard_end_date').val();


                                        $(".dt-button").removeClass('processing');
                                        $('body').click();
                                        window.location.href =
                                            "{{ admin_url('project_management/export/pdf') }}" +
                                            '?search=' + encodeURIComponent(
                                            searchValue) +
                                            '&cont_company=' + encodeURIComponent(
                                                cont_company) +
                                            '&cont_location=' + encodeURIComponent(
                                                cont_location) +
                                            '&cont_unit=' + encodeURIComponent(
                                                cont_unit) +
                                            '&cont_dept=' + encodeURIComponent(
                                                cont_dept) +
                                            '&start_date=' + encodeURIComponent(
                                                start_date) +
                                            '&end_date=' + encodeURIComponent(
                                            end_date) +
                                            '&dashboard_comp=' + encodeURIComponent(
                                                dashboard_comp) +
                                            '&dashboard_unit=' + encodeURIComponent(
                                                dashboard_unit) +
                                            '&dashboard_dept=' + encodeURIComponent(
                                                dashboard_dept) +
                                            '&dashboard_loc=' + encodeURIComponent(
                                                dashboard_loc) +
                                            '&project_status=' + encodeURIComponent(
                                                project_status) +
                                            '&dashboard_month=' + encodeURIComponent(
                                                dashboard_month) +
                                            '&dashboard_start_date=' +
                                            encodeURIComponent(dashboard_start_date) +
                                            '&dashboard_end_date=' + encodeURIComponent(
                                                dashboard_end_date) +
                                            '&calendar_date=' + encodeURIComponent(
                                                calendar_date) +
                                            '&statuslist=' + encodeURIComponent(
                                                statuslist);
                                    }
                                },
                                {
                                    extend: 'excel',
                                    text: '{{ __('common.excel') }}',
                                    action: function(e, dt, button, config) {
                                        var searchValue = $(
                                            '#datatable-list_filter input').val();
                                        var cont_company = $('#cont_company').val();
                                        var cont_unit = $('#cont_unit').val();
                                        var cont_dept = $('#cont_dept').val();
                                        var cont_location = $('#cont_location').val();
                                        var start_date = $('#start_date').val();
                                        var end_date = $('#end_date').val();
                                        var statuslist = $('#statuslist').val();
                                        var dashboard_comp = $('#dashboard_comp').val();
                                        var dashboard_unit = $('#dashboard_unit').val();
                                        var dashboard_dept = $('#dashboard_dept').val();
                                        var dashboard_loc = $('#dashboard_loc').val();
                                        var project_status = $('#project_status').val();
                                        var dashboard_month = $('#dashboard_month')
                                        .val();
                                        var dashboard_start_date = $(
                                            '#dashboard_start_date').val();
                                        var dashboard_end_date = $(
                                            '#dashboard_end_date').val();

                                        $('body').click();
                                        window.location.href =
                                            "{{ admin_url('project_management/export/excel') }}" +
                                            '?search=' + encodeURIComponent(
                                            searchValue) +
                                            '&cont_company=' + encodeURIComponent(
                                                cont_company) +
                                            '&cont_location=' + encodeURIComponent(
                                                cont_location) +
                                            '&cont_unit=' + encodeURIComponent(
                                                cont_unit) +
                                            '&cont_dept=' + encodeURIComponent(
                                                cont_dept) +
                                            '&start_date=' + encodeURIComponent(
                                                start_date) +
                                            '&end_date=' + encodeURIComponent(
                                            end_date) +
                                            '&dashboard_comp=' + encodeURIComponent(
                                                dashboard_comp) +
                                            '&dashboard_unit=' + encodeURIComponent(
                                                dashboard_unit) +
                                            '&dashboard_dept=' + encodeURIComponent(
                                                dashboard_dept) +
                                            '&dashboard_loc=' + encodeURIComponent(
                                                dashboard_loc) +
                                            '&project_status=' + encodeURIComponent(
                                                project_status) +
                                            '&dashboard_start_date=' +
                                            encodeURIComponent(dashboard_start_date) +
                                            '&dashboard_end_date=' + encodeURIComponent(
                                                dashboard_end_date) +
                                            '&dashboard_month=' + encodeURIComponent(
                                                dashboard_month) +
                                            '&statuslist=' + encodeURIComponent(
                                                statuslist);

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

        });
    </script>
@endpush
