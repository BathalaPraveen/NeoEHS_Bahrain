@extends('admin.layouts.layout')
@section('title', __('training.toolbox_talk_meeting_list'))
@section('pageurl', admin_url('trng/tool/list'))
@section('content')

<div class="main-content app-content">
    <div class="container-fluid">

        <div class="card page-breadcrumb d-none d-sm-flex p-2 mb-3">
            <div class="">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb mb-0 p-0">
                        <li class="breadcrumb-item">
                            <a href="{{ admin_url('home') }}"><i class="bx bx-home-alt"></i></a>
                        </li>
                        <li class="breadcrumb-item" aria-current="page">{{ __('training.training_management') }}</li>
                        <li class="breadcrumb-item active" aria-current="page">{{ __('training.toolbox_talk_meeting_list') }}</li>
                    </ol>
                </nav>
            </div>
        </div>

        <div class="row">
            <div class="col-12">
                <div class="card mainCard">
                    <div class="card-header">
                        <div class="d-lg-flex align-items-center gap-3">
                            <div class="position-relative">
                                <h5 class="card-title">{{ __('training.toolbox_talk_meeting_list') }}</h5>
                            </div>
                            <div class="ms-auto">
                                <x-button-add href="{{ admin_url('trng/tool/add') }}" dataId=""
                                    class=""></x-button-add>
                                <x-button-filter dataId="" class="search me-1" href=""></x-button-filter>
                            </div>
                        </div>
                    </div>
                    <div class="card-body">
                        <div id="search" class="collapse">
                            <form action="" id="formsearch">
                                <div class="card-body">
                                    <div class="col-md-12">
                                        <div class="row">

                                            <div class="col-md-3 form-input">
                                                <label class="form-label">{{ __('training.select_company') }}</label>
                                                <select name="cont_company" id="cont_company" class=" form-control select2"
                                                    style="width: 100%">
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
                                                <select name="cont_location" id="cont_location" class=" form-control select2"
                                                    style="width: 100%">
                                                    <option value="">{{ __('common.select_loc') }}</option>

                                                </select>
                                            </div>



                                            <div class="col-md-3 form-input">
                                                <label class="form-label">{{ __('common.unit_name') }}</label>
                                                <select name="cont_unit" id="cont_unit" class=" form-control select2"
                                                    style="width: 100%">
                                                    <option value="">{{ __('common.select_unit') }}</option>

                                                </select>
                                            </div>



                                            <div class="col-md-3 form-input">
                                                <label class="form-label">{{ __('common.dept_name') }}</label>
                                                <select name="cont_dept" id="cont_dept" class=" form-control select2"
                                                    style="width: 100%">
                                                    <option value="">{{ __('common.select_dept') }}</option>

                                                </select>
                                            </div>

                                            <div class="col-md-3 form-input mt-2">
                                                <label class="form-label">{{ __('common.start_date') }}</label>
                                                <input type="text" name="start_date" id="start_date"
                                                    class="form-control start_date">
                                            </div>


                                            <div class="col-md-3 form-input mt-2">
                                                <label class="form-label">{{ __('common.end_date') }}</label>
                                                <input type="text" name="end_date" id="end_date"
                                                    class="form-control end_date">
                                            </div>
                                            <div class="col-md-3 form-input mt-2">
                                                <label class="form-label">{{ __('common.status') }}</label>
                                                <select name="tr_app_status" id="tr_app_status"
                                                    class="form-control select2" style="width: 100%">

                                                    <option value="">{{ __('training.select_status') }}</option>

                                                    @php
                                                    $trng_status_label = config('trng_status_label');
                                                    @endphp

                                                    @foreach ($trng_status_label as $key => $value)
                                                    @if(!in_array($key, [8,2]))
                                                    <option value="{{ $key }}">
                                                        {{ strip_tags($value) }}
                                                    </option>
                                                    @endif
                                                    @endforeach

                                                </select>
                                            </div>

                                            <div class="col-md-12 mt-2">
                                                <x-button-search class="me-2"></x-button-search>
                                                <x-button-reset class=""></x-button-reset>
                                            </div>

                                        </div>
                                    </div>
                                </div>
                            </form>
                            <hr>
                        </div>

                        <div class="table-responsive">
                            <table id="datatable-list"
                                class="table primary-table-bordered table-bordered table-striped display responsive nowrap w-100 mt-2 datatable-list">
                                <thead class="thead-primary">
                                    <tr>
                                        <th>{{ __('common.sno') }}</th>
                                        <th>{{ __('training.induction_id') }}</th>
                                        <th>{{ __('common.company_name') }}</th>
                                        <th>{{ __('common.loc_name') }}</th>
                                        <th>{{ __('common.unit_name') }}</th>
                                        <th>{{ __('common.dept_name') }}</th>
                                        <th>{{ __('common.start_date') }}</th>
                                        <th>{{ __('common.end_date') }}</th>
                                        <th>{{ __('training.reported_date_time_short') }}</th>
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
    $(document).on('change', '#cont_company', function() {
        var companyId = $(this).val();
        if (companyId) {
            $.ajax({
                url: "{{ admin_url('location/ajax-list') }}/" + companyId + "/0",
                type: 'GET',
                dataType: 'json',
                success: function(data) {
                    $('#cont_location').empty().append('<option value="">{{ __('training.val_select_location') }}</option>');
                    $.each(data, function(key, value) {
                        $('#cont_location').append('<option value="' + value.id + '">' +
                            value
                            .name + '</option>');
                    });
                    $('#cont_location').trigger('change.');
                },
                error: function(xhr) {
                    alert("{{ __('training.err_fetch_locations') }}");
                }
            });
        } else {
            $('#cont_location').empty().append('<option value="">{{ __('training.val_select_location') }}</option>');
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
                    $('#cont_unit').empty().append('<option value="">{{ __('training.val_select_unit') }}</option>');
                    $.each(data, function(key, value) {
                        $('#cont_unit').append('<option value="' + value.id + '">' + value
                            .name + '</option>');
                    });
                    $('#cont_unit').trigger('change.');
                },
                error: function(xhr) {
                    alert("{{ __('training.err_fetch_unit') }}");
                }
            });
        } else {
            $('#cont_unit').empty().append('<option value="">{{ __('training.val_select_unit') }}</option>');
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
                        '<option value="">{{ __('training.val_select_dept') }}</option>');
                    $.each(data, function(key, value) {
                        $('#cont_dept').append('<option value="' + value.id + '">' +
                            value
                            .name + '</option>');
                    });
                    $('#cont_dept').trigger('change.');
                },
                error: function(xhr) {
                    alert("{{ __('training.err_fetch_department') }}");
                }
            });
        } else {
            $('#cont_dept').empty().append('<option value="">{{ __('training.val_select_dept') }}</option>');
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
                url: "{{ admin_url('trng/tool/list') }}",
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
                    d.start_date = $('#start_date').val();
                    d.end_date = $('#end_date').val();
                    d.tr_app_status = $('#tr_app_status').val();
                    d.dashboard_month = "{{ request('dashboard_month') }}";
                    d.dashboard_comp = "{{ request('company') }}";
                    d.dashboard_loc = "{{ request('location') }}";
                    d.dashboard_unit = "{{ request('unit') }}";
                    d.dashboard_dept = "{{ request('department') }}";
                    d.dashboard_start_date = "{{ request('start_date') }}";
                    d.dashboard_end_date = "{{ request('end_date') }}";
                    d.dashboard_status = "{{ request('dashboard_status') }}";
                    d.dashboard_month = "{{ request('month') }}";
                     d.draft = "{{ request('draft') }}";





                }
            },
            columns: [{
                    data: 'DT_RowIndex',
                    orderable: false,
                    searchable: true,
                },
                {
                    data: 'tr_uni_id',
                    name: 'tr_uni_id',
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
                },
                {
                    data: 'department_name',
                    name: 'department_name',
                },

                {
                    data: 'tr_start_date',
                    name: 'tr_start_date',
                },
                {
                    data: 'tr_end_date',
                    name: 'tr_end_date',
                },
                {
                    data: 'tr_report_datetime',
                    name: 'tr_report_datetime',
                },
                {
                    data: 'status',
                    name: 'status',
                },
                {
                    data: 'action',
                    name: 'action',
                    orderable: false,
                },
            ],
            language: {
                paginate: {
                    first: '<i title="{{ __('common.first ') }}" class="fa fa-angle-double-left" aria-hidden="true"></i>',
                    last: '<i title="{{ __('common.last ') }}" class="fa fa-angle-double-right" aria-hidden="true"></i>',
                    next: '<i title="{{ __('common.next ') }}" class="fa fa-angle-right" aria-hidden="true"></i>',
                    previous: '<i title="{{ __('common.previous ') }}" class="fa fa-angle-left" aria-hidden="true"></i>',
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
                    text: "{{ __('common.export')}}",
                    buttons: [{
                            extend: 'pdf',
                            text: "{{ __('common.pdf') }}",
                            action: function(e, dt, button, config) {
                                var searchValue = $('#datatable-list_filter input').val();
                                cont_company = $('#cont_company').val();
                                cont_location = $('#cont_location').val();
                                cont_unit = $('#cont_unit').val();
                                cont_dept = $('#cont_dept').val();
                                start_date = $('#start_date').val();
                                end_date = $('#end_date').val();
                                tr_app_status = $('#tr_app_status').val();
                                dashboard_comp = "{{ request('company') }}";
                                dashboard_loc = "{{ request('location') }}";
                                dashboard_unit = "{{ request('unit') }}";
                                dashboard_dept = "{{ request('department') }}";
                                dashboard_start_date = "{{ request('start_date') }}";
                                dashboard_end_date = "{{ request('end_date') }}";
                                dashboard_status = "{{ request('dashboard_status') }}";
                                dashboard_month = "{{ request('month') }}";
                                draft = "{{ request('draft') }}";





                                $(".dt-button").removeClass('processing');
                                $('body').click();
                                window.location.href =
                                    "{{ admin_url('trng/tool/export/pdf') }}" +
                                    '?search=' + searchValue +
                                    '&cont_company=' + cont_company +
                                    '&cont_location=' + cont_location +
                                    '&cont_unit=' + cont_unit +
                                    '&cont_dept=' + cont_dept +
                                    '&start_date=' + start_date +
                                    '&end_date=' + end_date +
                                    '&tr_app_status=' + tr_app_status +
                                    '&dashboard_comp=' + dashboard_comp +
                                    '&dashboard_loc=' + dashboard_loc +
                                    '&dashboard_unit=' + dashboard_unit +
                                    '&dashboard_dept=' + dashboard_dept +
                                    '&dashboard_start_date=' + dashboard_start_date +
                                    '&dashboard_end_date=' + dashboard_end_date +
                                    '&dashboard_month=' + dashboard_month +
                                   '&draft=' + draft +

                                    '&dashboard_status=' + dashboard_status;




                            }
                        },
                        {
                            extend: 'excel',
                            text: "{{ __('common.excel') }}",
                            action: function(e, dt, button, config) {
                                var searchValue = $('#datatable-list_filter input').val();
                                cont_company = $('#cont_company').val();
                                cont_location = $('#cont_location').val();
                                cont_unit = $('#cont_unit').val();
                                cont_dept = $('#cont_dept').val();
                                start_date = $('#start_date').val();
                                end_date = $('#end_date').val();
                                tr_app_status = $('#tr_app_status').val();
                                dashboard_comp = "{{ request('company') }}";
                                dashboard_loc = "{{ request('location') }}";
                                dashboard_unit = "{{ request('unit') }}";
                                dashboard_dept = "{{ request('department') }}";
                                dashboard_start_date = "{{ request('start_date') }}";
                                dashboard_end_date = "{{ request('end_date') }}";
                                dashboard_status = "{{ request('dashboard_status') }}";
                                dashboard_month = "{{ request('month') }}";
                                draft = "{{ request('draft') }}";







                                $(".dt-button").removeClass('processing');
                                $('body').click();
                                window.location.href =
                                    "{{ admin_url('trng/tool/export/excel') }}" +
                                    '?search=' + searchValue +
                                    '&cont_company=' + cont_company +
                                    '&cont_location=' + cont_location +
                                    '&cont_unit=' + cont_unit +
                                    '&cont_dept=' + cont_dept +
                                    '&start_date=' + start_date +
                                    '&end_date=' + end_date +
                                    '&tr_app_status=' + tr_app_status +
                                    '&dashboard_comp=' + dashboard_comp +
                                    '&dashboard_loc=' + dashboard_loc +
                                    '&dashboard_unit=' + dashboard_unit +
                                    '&dashboard_dept=' + dashboard_dept +
                                    '&dashboard_start_date=' + dashboard_start_date +
                                    '&dashboard_end_date=' + dashboard_end_date +
                                    '&dashboard_month=' + dashboard_month +
                                      '&draft=' + draft +

                                    '&dashboard_status=' + dashboard_status;



                            }
                        },
                    ]
                },
                {
                    "extend": 'pageLength',
                    "text": "{{ __('common.show') }} 10 {{ __('common.records') }}"
                }
            ],

        });

        table.on('length.dt', function(e, settings, len) {
            var text = "{{ __('common.show') }} " + len + " {{ __('common.records') }}";
            $('.buttons-page-length').find('span').text(text);
        });
        $(document).on('click', '#searchform', function() {
            table.draw();
        });
        $(document).on('click', '#resetform', function() {

            $('#formsearch')[0].reset();

            $('.select2').val(null).trigger('change');

            $('#start_date').datepicker('update', '');
            $('#end_date').datepicker('update', '');

            table.draw();
        });
    });
      $(document).ready(function () {
        $('.start_date').datepicker({
            format: 'dd-mm-yyyy',
            autoclose: true,
            todayHighlight: true
        }).on('changeDate', function (e) {

            $('.end_date').datepicker('setStartDate', e.date);
        });

        $('.end_date').datepicker({
            format: 'dd-mm-yyyy',
            autoclose: true,
            todayHighlight: true
        }).on('changeDate', function (e) {

            $('.start_date').datepicker('setEndDate', e.date);
        });

    });
</script>
@endpush