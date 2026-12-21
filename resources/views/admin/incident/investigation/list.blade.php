@extends('admin.layouts.layout')
@section('title', 'Investigation List')
@section('pageurl', admin_url('incident/investigation/list'))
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
                            <li class="breadcrumb-item" aria-current="page">{{ __('incident.incident') }}</li>
                            <li class="breadcrumb-item active" aria-current="page">{{ __('incident.investigation_list') }}</li>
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
                                    <h5 class="card-title">{{ __('incident.investigation_list') }}</h5>
                                </div>
                                <div class="ms-auto">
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
                                                    <label class="form-label">{{ __('incident.inc_type') }}</label>
                                                    <select id="inc_type" class="form-control select2">
                                                        <option value="">{{ __('incident.selc_inc_type') }}</option>
                                                        @foreach ($incidenttype as $type)
                                                            <option value="{{ encryptId($type->event_type_id) }}">
                                                                {{ $type->event_type_name }}
                                                            </option>
                                                        @endforeach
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
                                                    <select id="inc_app_status" class="form-control select2">
                                                        <option value="">{{ __('common.select_status') }}</option>
                                                        @foreach ($incidentStatus as $status)
                                                            <option value="{{ encryptId($status->inc_notify_status_id) }}">
                                                                {{ $status->inc_form_status_name }}
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                </div>

                                                <div class="col-md-3 mt-2 form-input">
                                                    <label class="form-label">{{ __('common.reviewer') }}</label>
                                                    <select id="reviewer_id" class="form-control select2" style="width: 100%">
                                                        <option value="">{{ __('common.select_reviewer') }}</option>
                                                        @if(isset($reviewerEmployees))
                                                            @foreach ($reviewerEmployees as $emp)
                                                                <option value="{{ encryptId($emp->user_id) }}">{{ $emp->emp_name }}</option>
                                                            @endforeach
                                                        @endif
                                                    </select>
                                                </div>

                                                <div class="col-md-3 mt-2 form-input">
                                                    <label class="form-label">{{ __('common.verifier') }}</label>
                                                    <select id="verifier_id" class="form-control select2" style="width: 100%">
                                                        <option value="">{{ __('common.select_verifier') }}</option>
                                                        @if(isset($verifierEmployees))
                                                            @foreach ($verifierEmployees as $emp)
                                                                <option value="{{ encryptId($emp->user_id) }}">{{ $emp->emp_name }}</option>
                                                            @endforeach
                                                        @endif
                                                    </select>
                                                </div>

                                                <div class="col-md-3 mt-2 form-input">
                                                    <label class="form-label">{{ __('common.approver') }}</label>
                                                    <select id="approver_id" class="form-control select2" style="width: 100%">
                                                        <option value="">{{ __('common.select_approver') }}</option>
                                                        @if(isset($approverEmployees))
                                                            @foreach ($approverEmployees as $emp)
                                                                <option value="{{ encryptId($emp->user_id) }}">{{ $emp->emp_name }}</option>
                                                            @endforeach
                                                        @endif
                                                    </select>
                                                </div>

                                                <div class="col-md-3 mt-2">
                                                    <label class="form-label d-none d-md-block">&nbsp;</label>
                                                    <div class="d-flex gap-2">
                                                        <x-button-search />
                                                        <x-button-reset />
                                                    </div>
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
                                            <th>{{ __('incident.incident_id') }}</th>
                                            <th>{{ __('common.company_name') }}</th>
                                            <th>{{ __('common.loc_name') }}</th>
                                            <th>{{ __('common.unit_name') }}</th>
                                            <th>{{ __('common.dept_name') }}</th>
                                            <th>{{ __('incident.inc_type') }}</th>
                                            <th>{{ __('incident.inc_date_time') }}</th>
                                            <th>{{ __('incident.reported_by') }}</th>
                                            <th>{{ __('incident.reviewed_by') }}</th>
                                            <th>{{ __('incident.reviewed_date_time') }}</th>
                                            <th>{{ __('incident.verified_by') }}</th>
                                            <th>{{ __('incident.verified_date_time') }}</th>
                                            <th>{{ __('incident.approved_by') }}</th>
                                            <th>{{ __('incident.approved_date_time') }}</th>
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
    $(document).on('change', '#cont_company', function() {
        var companyId = $(this).val();
        if (companyId) {
            $.ajax({
                url: "{{ admin_url('location/ajax-list') }}/" + companyId + "/0",
                type: 'GET',
                dataType: 'json',
                success: function(data) {
                    $('#cont_location').empty().append('<option value="">{{ __("common.select_loc") }}</option>');
                    $.each(data, function(key, value) {
                        $('#cont_location').append('<option value="' + value.id + '">' +
                            value
                            .name + '</option>');
                    });
                    $('#cont_location').trigger('change.');
                },
                error: function(xhr) {
                    alert('{{ __("incident.fetch_location_error") }}');
                }
            });
        } else {
            $('#cont_location').empty().append('<option value="">{{ __("common.select_loc") }}</option>');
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
                    $('#cont_unit').empty().append('<option value="">{{ __("common.select_unit") }}</option>');
                    $.each(data, function(key, value) {
                        $('#cont_unit').append('<option value="' + value.id + '">' + value
                            .name + '</option>');
                    });
                    $('#cont_unit').trigger('change.');
                },
                error: function(xhr) {
                    alert('{{ __("incident.fetch_unit_error") }}');
                }
            });
        } else {
            $('#cont_unit').empty().append('<option value="">{{ __("common.select_unit") }}</option>');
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
                        '<option value="">{{ __("common.select_dept") }}</option>');
                    $.each(data, function(key, value) {
                        $('#cont_dept').append('<option value="' + value.id + '">' +
                            value
                            .name + '</option>');
                    });
                    $('#cont_dept').trigger('change.');
                },
                error: function(xhr) {
                    alert('{{ __("incident.fetch_dept_error") }}');
                }
            });
        } else {
            $('#cont_dept').empty().append('<option value="">{{ __("common.select_dept") }}</option>');
            $('#cont_dept').trigger('change.');
        }
    });
        $('#start_date').datepicker({
            autoclose: true,
            format: 'dd-mm-yyyy', // d-m-Y in PHP
            todayHighlight: true
        });

        $('#end_date').datepicker({
            autoclose: true,
            format: 'dd-mm-yyyy',
            todayHighlight: true
        });
        $(document).ready(function() {
            var firstTh = $('.datatable-list thead th:first');
            firstTh.removeClass('sorting_asc');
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
                    url: "{{ admin_url('incident/investigation/list') }}",
                    type: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]')
                            .attr('content')
                    },
                    data: function(d) {
                        d.cont_company = $('#cont_company').val();
                        d.cont_unit = $('#cont_unit').val();
                        d.cont_location = $('#cont_location').val();
                        d.cont_dept = $('#cont_dept').val();
                        d.inc_type = $('#inc_type').val();
                        d.start_date = $('#start_date').val();
                        d.end_date = $('#end_date').val();
                        d.inc_app_status = $('#inc_app_status').val();
                        d.reviewer_id = $('#reviewer_id').val();
                        d.verifier_id = $('#verifier_id').val();
                        d.approver_id = $('#approver_id').val();
                    }
                },
                columns: [{
                        data: 'DT_RowIndex',
                        orderable: false,
                        searchable: true,
                    },
                    {
                        data: 'incident_notify_id',
                        name: 'incident_notify_id',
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
                        data: 'event_type_names',
                        name: 'event_type_names',
                    },
                    {
                        data: 'event_datetime',
                        name: 'event_datetime',
                    },
                    {
                        data: 'event_report_name',
                        name: 'event_report_name',
                    },
                    {
                        data: 'reviewed_by',
                        name: 'reviewed_by',
                    },
                    {
                        data: 'reviewed_date',
                        name: 'reviewed_date',
                    },
                    {
                        data: 'verified_by',
                        name: 'verified_by',
                    },
                    {
                        data: 'verified_date',
                        name: 'verified_date',
                    },
                    {
                        data: 'approved_by',
                        name: 'approved_by',
                    },
                    {
                        data: 'approved_date',
                        name: 'approved_date',
                    },
                    {
                        data: 'status_text',
                        name: 'status_text',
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
                                    cont_company = $('#cont_company').val();
                                    cont_unit = $('#cont_unit').val();
                                    cont_location = $('#cont_location').val();
                                    cont_dept = $('#cont_dept').val();
                                    inc_type = $('#inc_type').val();
                                    start_date = $('#start_date').val();
                                    end_date = $('#end_date').val();
                                    inc_app_status = $('#inc_app_status').val();
                                    reviewer_id = $('#reviewer_id').val();
                                    verifier_id = $('#verifier_id').val();
                                    approver_id = $('#approver_id').val();

                                    $(".dt-button").removeClass('processing');
                                    $('body').click();
                                    window.location.href =
                                        "{{ admin_url('incident/investigation/export/pdf') }}" +
                                        '?search=' + searchValue +
                                        '&cont_company=' + cont_company +
                                        '&cont_unit=' + cont_unit +
                                        '&cont_location=' + cont_location +
                                        '&cont_dept=' + cont_dept +
                                        '&inc_type=' + inc_type +
                                        '&start_date=' + start_date +
                                        '&end_date=' + end_date +
                                        '&inc_app_status=' + inc_app_status +
                                        '&reviewer_id=' + reviewer_id +
                                        '&verifier_id=' + verifier_id +
                                        '&approver_id=' + approver_id;
                                }
                            },
                            {
                                extend: 'excel',
                                text: '{{ __('common.excel') }}',
                                action: function(e, dt, button, config) {
                                    var searchValue = $('#datatable-list_filter input').val();
                                    cont_company = $('#cont_company').val();
                                    cont_unit = $('#cont_unit').val();
                                    cont_location = $('#cont_location').val();
                                    cont_dept = $('#cont_dept').val();
                                    inc_type = $('#inc_type').val();
                                    start_date = $('#start_date').val();
                                    end_date = $('#end_date').val();
                                    inc_app_status = $('#inc_app_status').val();
                                    reviewer_id = $('#reviewer_id').val();
                                    verifier_id = $('#verifier_id').val();
                                    approver_id = $('#approver_id').val();

                                    $(".dt-button").removeClass('processing');
                                    $('body').click();
                                    window.location.href =
                                        "{{ admin_url('incident/investigation/export/excel') }}" +
                                        '?search=' + searchValue +
                                        '&cont_company=' + cont_company +
                                        '&cont_unit=' + cont_unit +
                                        '&cont_location=' + cont_location +
                                        '&cont_dept=' + cont_dept +
                                        '&inc_type=' + inc_type +
                                        '&start_date=' + start_date +
                                        '&end_date=' + end_date +
                                        '&inc_app_status=' + inc_app_status +
                                        '&reviewer_id=' + reviewer_id +
                                        '&verifier_id=' + verifier_id +
                                        '&approver_id=' + approver_id;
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
                var text = '{{ __('common.show') }}' + len + ' {{ __('common.records') }}';
                $('.buttons-page-length').find('span').text(text);
            });
            $(document).on('click', '#searchform', function() {
               $('.datatable-list').DataTable().draw();
            });
            $(document).on('click', '#resetform', function () {
                $('#formsearch .select2').val('').trigger('change');
                $('.datatable-list').DataTable().draw();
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
