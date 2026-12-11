@extends('admin.layouts.layout')
@section('title', 'ATAR')
@section('pageurl', admin_url('incident/atar/list'))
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
                    <li class="breadcrumb-item">{{ __('incident.incident') }}</li>
                    <li class="breadcrumb-item active">{{ __('incident.atar_list') }}</li>
                </ol>
            </nav>
        </div>
        <div class="row">
            <div class="col-12">
                <div class="card mainCard">
                    {{-- Header --}}
                    <div class="card-header">
                        <div class="d-lg-flex align-items-center gap-3">
                            <h5 class="card-title">{{ __('incident.atar_incident') }}</h5>
                            <div class="ms-auto">
                                <x-button-filter dataId="" class="search me-1" href=""></x-button-filter>
                            </div>
                        </div>
                    </div>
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
                                        <label class="form-label ">{{ __('incident.responsible_person') }}</label>
                                        <select name="atar_assign_unit_id" id="atar_assign_unit_id"
                                            class="form-control select2" style="width: 100%">
                                            <option value="">{{ __('incident.select_responsible_person') }}</option>
                                            @foreach ($employeeList as $employee)
                                                <option value="{{ encryptId($employee->id) }}"
                                                    @if ($employee->emp_name == $employee->id) selected @endif>
                                                    {{ $employee->emp_name }}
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
                                        <select name="atar_app_status" id="atar_app_status"
                                            class="form-control select2" style="width: 100%">
                                            <option value="">{{ __('common.select_status') }}</option>
                                            @foreach ($AtarStatus as $status)
                                                <option value="{{ encryptId($status->status_id) }}">
                                                    {{ $status->status_text }}</option>
                                            @endforeach
                                        </select>
                                    </div>

                                    <div class="col-md-3 mt-2 form-input">
                                        <label class="form-label">{{ __('common.reviewer') }}</label>
                                        <select id="reviewer_id" name="reviewer_id" class="form-control select2" style="width: 100%">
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
                                        <select id="verifier_id" name="verifier_id" class="form-control select2" style="width: 100%">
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
                                        <select id="approver_id" name="approver_id" class="form-control select2" style="width: 100%">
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
                            </form>
                            <hr>
                        </div>

                        <div class="table-responsive">
                            <table id="datatable-list"
                                class="table primary-table-bordered table-bordered table-striped display responsive nowrap w-100 mt-2 datatable-list">
                                <thead class="thead-primary">
                                    <tr>
                                        <th>{{ __('common.sno') }}</th>
                                        <th>{{ __('incident.atar_id_incident') }}</th>
                                        <th>{{ __('incident.incident_id') }}</th>
                                        <th>{{ __('common.company_name') }}</th>
                                        <th>{{ __('common.loc_name') }}</th>
                                        <th>{{ __('common.unit_name') }}</th>
                                        <th>{{ __('common.dept_name') }}</th>
                                        <th>{{ __('incident.responsible_person_name') }}</th>
                                        <th>{{ __('incident.target_date') }}</th>
                                        <th>{{ __('incident.reported_date_time') }}</th>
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
                                <tbody></tbody>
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
        $(".select2").select2();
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
            format: 'dd-mm-yyyy',
            todayHighlight: true
        });

        $('#end_date').datepicker({
            autoclose: true,
            format: 'dd-mm-yyyy',
            startDate: new Date(),
            todayHighlight: true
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
                    url: "{{ admin_url('incident/atar/list') }}",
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
                        d.atar_assign_unit_id = $('#atar_assign_unit_id').val();
                        d.start_date = $('#start_date').val();
                        d.end_date = $('#end_date').val();
                        d.atar_app_status = $('#atar_app_status').val();
                        d.reviewer_id = $('#reviewer_id').val();
                        d.verifier_id = $('#verifier_id').val();
                        d.approver_id = $('#approver_id').val();
                        d.atar_status = "{{ request('dashboard_atarstatus') }}";
                        d.dashboard_comp = "{{ request('company_id') }}";
                        d.dashboard_loc = "{{ request('location_id') }}";
                        d.dashboard_unit = "{{ request('unit_id') }}";
                        d.dashboard_dept = "{{ request('department_id') }}";
                        d.dashboard_start_date = "{{ request('start_date') }}";
                        d.dashboard_end_date = "{{ request('end_date') }}";
                    }
                },
                columns: [{
                        data: 'DT_RowIndex',
                        orderable: false,
                        searchable: true,
                    },
                    {
                        data: 'atar_id',
                        name: 'atar_id',
                    },
                    {
                        data: 'inc_uni_id',
                        name: 'inc_uni_id',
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
                        data: 'emp_name',
                        name: 'emp_name',
                    },
                    {
                        data: 'atar_hsse_date',
                        name: 'atar_hsse_date',
                    },
                    {
                        data: 'atar_report_datetime',
                        name: 'atar_report_datetime',
                    },
                    {
                        data: 'reviewed_by',
                        name: 'reviewed_by',
                    },
                    {
                        data: 'review_datetime',
                        name: 'review_datetime',
                    },
                    {
                        data: 'verified_by',
                        name: 'verified_by',
                    },
                    {
                        data: 'verifier_datetime',
                        name: 'verifier_datetime',
                    },
                    {
                        data: 'approved_by',
                        name: 'approved_by',
                    },
                    {
                        data: 'approve_datetime',
                        name: 'approve_datetime',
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
                                    cont_location = $('#cont_location').val();
                                    cont_unit = $('#cont_unit').val();
                                    cont_dept = $('#cont_dept').val();
                                    atar_assign_unit_id = $('#atar_assign_unit_id').val();
                                    start_date = $('#start_date').val();
                                    end_date = $('#end_date').val();
                                    atar_app_status = $('#atar_app_status').val();
                                    reviewer_id = $('#reviewer_id').val();
                                    verifier_id = $('#verifier_id').val();
                                    approver_id = $('#approver_id').val();

                                    atar_status = "{{ request('dashboard_atarstatus') }}";
                                    dashboard_comp = "{{ request('company_id') }}";
                                    dashboard_loc = "{{ request('location_id') }}";
                                    dashboard_unit = "{{ request('unit_id') }}";
                                    dashboard_dept = "{{ request('department_id') }}";
                                    dashboard_start_date = "{{ request('start_date') }}";
                                    dashboard_end_date = "{{ request('end_date') }}";
                                    $(".dt-button").removeClass('processing');
                                    $('body').click();
                                    window.location.href =
                                        "{{ admin_url('incident/atar/export/pdf') }}" +
                                        '?search=' + searchValue +
                                        '&cont_company=' + cont_company +
                                        '&cont_location=' + cont_location +
                                        '&cont_unit=' + cont_unit +
                                        '&cont_dept=' + cont_dept +
                                        '&atar_assign_unit_id=' + atar_assign_unit_id +
                                        '&start_date=' + start_date +
                                        '&end_date=' + end_date +
                                        '&atar_app_status=' + atar_app_status +
                                        '&reviewer_id=' + reviewer_id +
                                        '&verifier_id=' + verifier_id +
                                        '&approver_id=' + approver_id +
                                        '&dashboard_comp=' + dashboard_comp +
                                        '&dashboard_loc=' + dashboard_loc +
                                        '&dashboard_unit=' + dashboard_dept +
                                        '&dashboard_dept=' + dashboard_dept +
                                        '&dashboard_start_date=' + dashboard_start_date +
                                        '&dashboard_end_date=' + dashboard_end_date +
                                        '&atar_status=' + atar_status;

                                }
                            },
                            {
                                extend: 'excel',
                                text: '{{ __('common.excel') }}',
                                action: function(e, dt, button, config) {
                                    var searchValue = $('#datatable-list_filter input').val();
                                    cont_company = $('#cont_company').val();
                                    cont_location = $('#cont_location').val();
                                    cont_unit = $('#cont_unit').val();
                                    cont_dept = $('#cont_dept').val();
                                    atar_assign_unit_id = $('#atar_assign_unit_id').val();
                                    start_date = $('#start_date').val();
                                    end_date = $('#end_date').val();
                                    atar_app_status = $('#atar_app_status').val();
                                    reviewer_id = $('#reviewer_id').val();
                                    verifier_id = $('#verifier_id').val();
                                    approver_id = $('#approver_id').val();
                                    atar_status = "{{ request('dashboard_atarstatus') }}";
                                    dashboard_comp = "{{ request('company_id') }}";
                                    dashboard_loc = "{{ request('location_id') }}";
                                    dashboard_unit = "{{ request('unit_id') }}";
                                    dashboard_dept = "{{ request('department_id') }}";
                                    dashboard_start_date = "{{ request('start_date') }}";
                                    dashboard_end_date = "{{ request('end_date') }}";
                                    $(".dt-button").removeClass('processing');
                                    $('body').click();
                                    window.location.href =
                                        "{{ admin_url('incident/atar/export/excel') }}" +
                                        '?search=' + searchValue +
                                        '&cont_company=' + cont_company +
                                        '&cont_location=' + cont_location +
                                        '&cont_unit=' + cont_unit +
                                        '&cont_dept=' + cont_dept +
                                        '&atar_assign_unit_id=' + atar_assign_unit_id +
                                        '&start_date=' + start_date +
                                        '&end_date=' + end_date +
                                        '&atar_app_status=' + atar_app_status +
                                        '&reviewer_id=' + reviewer_id +
                                        '&verifier_id=' + verifier_id +
                                        '&approver_id=' + approver_id +
                                        '&dashboard_comp=' + dashboard_comp +
                                        '&dashboard_loc=' + dashboard_loc +
                                        '&dashboard_unit=' + dashboard_dept +
                                        '&dashboard_dept=' + dashboard_dept +
                                        '&dashboard_start_date=' + dashboard_start_date +
                                        '&dashboard_end_date=' + dashboard_end_date +
                                        '&atar_status=' + atar_status;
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
