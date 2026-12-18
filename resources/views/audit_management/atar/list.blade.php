@extends('admin.layouts.layout')
@section('title', __('audit.audit_report'))
@section('pageurl', admin_url('audit/atar/list'))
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
                            <li class="breadcrumb-item" aria-current="page">{{ __('audit.audit_management') }}</li>
                            <li class="breadcrumb-item active" aria-current="page">{{ __('audit.audit_atar') }}</li>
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
                                        <h5 class="card-title">{{ __('common.ca_list') }}</h5>
                                    </div>
                                    <div class="ms-auto">
                                        <x-button-filter dataId="" class="search" href=""
                                            style="margin-right: 2px;"></x-button-filter>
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
                                <input type="hidden" class="" name="dashboard_month" id="dashboard_month"
                                    value="{{ $month }}">
                                <input type="hidden" class="" name="dashboard_status" id="dashboard_status"
                                    value="{{ $audit_plan_app_status }}">
                                <input type="hidden" class="" name="dashboard_start_date" id="dashboard_start_date"
                                    value="{{ $start_date }}">
                                <input type="hidden" class="" name="end_date" id="dashboard_end_date"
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
                                                    <div class="col-md-3 mb-3 form-input"><label class="form-label">{{ __('common.select_nc_type') }}</label>
                                                        <select name="conformity_type" id="conformity_type"
                                                            class="form-control select2" style="width: 100%">
                                                            <option value="">{{ __('common.select_non_conformity_type') }}</option>
                                                            @foreach ($conformity_type as $key => $value)
                                                                <option value="{{ $key }}">{{ $value }}
                                                                </option>
                                                            @endforeach
                                                        </select>
                                                    </div>
                                                    <div class="col-md-3 mb-3 form-input">
                                                        <div class="form-group form-input">
                                                            <label class="form-label">{{ __('common.start_date') }}</label>
                                                            <input type="text" name="start_date" id="start_date"
                                                                class="form-control start_date dates">
                                                        </div>
                                                    </div>
                                                    <div class="col-md-3 mb-3 form-input">
                                                        <div class="form-group form-input">
                                                            <label class="form-label">{{ __('common.end_date') }}</label>
                                                            <input type="text" name="end_date" id="end_date"
                                                                class="form-control end_date dates">
                                                        </div>
                                                    </div>
                                                    <div class="col-md-3 mb-3 form-input">
                                                        <div class="form-group form-input">
                                                            <label class="form-label">{{ __('common.status') }}</label>
                                                            <select name="atar_status" id="atar_status"
                                                                class=" form-control select2" style="width: 100%">
                                                                <option value="">{{ __('common.select_status') }}</option>
                                                                @foreach ($AuditPlanStatus as $status)
                                                                    <option value="{{ encryptId($status->status_id) }}">
                                                                        {{ $status->status_text }}</option>
                                                                @endforeach
                                                            </select>
                                                        </div>
                                                    </div>
                                                    {{-- Reviewer / Verifier / Approver filters --}}
                                                    @foreach ([
                                                            'reviewer' => $reviewerEmployees,
                                                            'verifier' => $verifierEmployees,
                                                            'approver' => $approverEmployees,
                                                        ] as $filterStage => $filterEmployees)
                                                        <div class="col-md-3 mb-3 form-input">
                                                            <div class="form-group form-input">
                                                                <label class="form-label">{{ __('common.' . $filterStage) }}</label>
                                                                <select name="{{ $filterStage }}_id" id="{{ $filterStage }}_id" class="form-control select2"
                                                                    style="width: 100%">
                                                                    <option value="">{{ __('common.select_' . $filterStage) }}</option>
                                                                    @foreach ($filterEmployees as $emp)
                                                                        <option value="{{ encryptId($emp->user_id) }}">{{ $emp->emp_name }}</option>
                                                                    @endforeach
                                                                </select>
                                                            </div>
                                                        </div>
                                                    @endforeach
                                                    <div class="col-md-12">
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
                                                    <th>{{ __('common.ca_no') }}</th>
                                                    <th>{{ __('common.audit_no') }}</th>
                                                    <th>{{ __('common.action_by') }}</th>
                                                    <th>{{ __('common.company_name') }}</th>
                                                    <th>{{ __('common.loc_name') }}</th>
                                                    <th>{{ __('common.unit_name') }}</th>
                                                    <th>{{ __('common.type') }}</th>
                                                    <th>{{ __('common.target_date') }}</th>
                                                    <th>{{ __('common.reported_date_time') }}</th>
                                                    <th>{{ __('common.reviewer') }}</th>
                                                    <th>{{ __('audit.reviewer_date_time') }}</th>
                                                    <th>{{ __('common.verifier') }}</th>
                                                    <th>{{ __('audit.verifier_date_time') }}</th>
                                                    <th>{{ __('common.approver') }}</th>
                                                    <th>{{ __('audit.approver_date_time') }}</th>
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
                        $('#cont_location').empty().append('<option value="">{{ __('common.select_loc') }}</option>');
                        $.each(data, function(key, value) {
                            $('#cont_location').append('<option value="' + value.id + '">' +
                                value
                                .name + '</option>');
                        });
                        $('#cont_location').trigger('change');
                    },
                    error: function(xhr) {
                        alert("{{ __('common.er_fet_loc') }}");
                    }
                });
            } else {
                $('#cont_location').empty().append('<option value="">{{ __('common.select_loc') }}</option>');
                $('#cont_location').trigger('change');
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
                        $('#cont_unit').trigger('change');
                    },
                    error: function(xhr) {
                        alert("{{ __('common.er_fet_unit') }}");
                    }
                });
            } else {
                $('#cont_unit').empty().append('<option value="">{{ __('common.select_unit') }}</option>');
                $('#cont_unit').trigger('change');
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
                    url: "{{ admin_url('audit/atar/list') }}",
                    type: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]')
                            .attr('content')
                    },
                    data: function(d) {
                        d.cont_company = $('#cont_company').val();
                        d.cont_unit = $('#cont_unit').val();
                        d.cont_location = $('#cont_location').val();
                        d.conformity_type = $('#conformity_type').val();
                        d.start_date = $('#start_date').val();
                        d.end_date = $('#end_date').val();
                        d.atar_status = $('#atar_status').val();
                        d.reviewer_id = $('#reviewer_id').val();
                        d.verifier_id = $('#verifier_id').val();
                        d.approver_id = $('#approver_id').val();
                        d.dashboard_comp = $('#dashboard_comp').val();
                        d.dashboard_unit = $('#dashboard_unit').val();
                        d.dashboard_loc = $('#dashboard_loc').val();
                        d.dashboard_month = $('#dashboard_month').val();
                        d.dashboard_status = $('#dashboard_status').val();
                        d.dashboard_start_date = $('#dashboard_start_date').val();
                        d.dashboard_end_date = $('#dashboard_end_date').val();
                    }
                },
                columns: [{
                        data: 'DT_RowIndex',
                        orderable: false,
                        searchable: true,
                    },
                    {
                        data: 'ca_reference_no',
                        name: 'ca_reference_no',
                    },
                    {
                        data: 'audit_id',
                        name: 'audit_id',
                    },
                    {
                        data: 'action_by',
                        name: 'action_by',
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
                        data: 'nc_type',
                        name: 'nc_type',
                    },
                    {
                        data: 'target_date',
                        name: 'target_date',
                    },
                    {
                        data: 'created_at',
                        name: 'created_at',
                    },
                    { data: 'reviewed_by', name: 'reviewed_by', orderable: false },
                    { data: 'review_datetime', name: 'review_datetime', orderable: false },
                    { data: 'verified_by', name: 'verified_by', orderable: false },
                    { data: 'verifier_datetime', name: 'verifier_datetime', orderable: false },
                    { data: 'approved_by', name: 'approved_by', orderable: false },
                    { data: 'approve_datetime', name: 'approve_datetime', orderable: false },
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
                        last: '<i title="{{ __('common.last') }}" class="fa fa-angle-double-right" aria-hidden="true"></i>',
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
                                    conformity_type = $('#conformity_type').val();
                                    start_date = $('#start_date').val();
                                    end_date = $('#end_date').val();
                                    atar_status = $('#atar_status').val();
                                     dashboard_comp = $('#dashboard_comp').val();
                                    dashboard_unit = $('#dashboard_unit').val();
                                    dashboard_loc = $('#dashboard_loc').val();
                                    dashboard_month = $('#dashboard_month').val();
                                    dashboard_status = $('#dashboard_status').val();
                                    dashboard_start_date = $('#dashboard_start_date').val();
                                    dashboard_end_date = $('#dashboard_end_date').val();
                                    $(".dt-button").removeClass('processing');
                                    $('body').click();
                                    window.location.href =
                                        "{{ admin_url('audit/atar/export/pdf') }}" +
                                        '?search=' + searchValue +
                                        '&cont_company=' + cont_company +
                                        '&cont_unit=' + cont_unit +
                                        '&cont_location=' + cont_location +
                                        '&conformity_type=' + conformity_type +
                                        '&start_date=' + start_date +
                                        '&end_date=' + end_date +
                                        '&atar_status=' + atar_status +
                                        '&dashboard_comp=' + dashboard_comp +
                                        '&dashboard_unit=' + dashboard_unit +
                                        '&dashboard_loc=' + dashboard_loc +
                                        '&dashboard_status=' + dashboard_status +
                                        '&dashboard_start_date=' + dashboard_start_date +
                                        '&dashboard_end_date=' + dashboard_end_date +
                                        '&dashboard_month=' + dashboard_month +
                                        '&reviewer_id=' + ($('#reviewer_id').val() || '') +
                                        '&verifier_id=' + ($('#verifier_id').val() || '') +
                                        '&approver_id=' + ($('#approver_id').val() || '');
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
                                    conformity_type = $('#conformity_type').val();
                                    start_date = $('#start_date').val();
                                    end_date = $('#end_date').val();
                                    atar_status = $('#atar_status').val();
                                    dashboard_comp = $('#dashboard_comp').val();
                                    dashboard_unit = $('#dashboard_unit').val();
                                    dashboard_loc = $('#dashboard_loc').val();
                                    dashboard_month = $('#dashboard_month').val();
                                    dashboard_status = $('#dashboard_status').val();
                                    dashboard_start_date = $('#dashboard_start_date').val();
                                    dashboard_end_date = $('#dashboard_end_date').val();
                                    $(".dt-button").removeClass('processing');
                                    $('body').click();
                                    window.location.href =
                                        "{{ admin_url('audit/atar/export/excel') }}" +
                                        '?search=' + searchValue +
                                        '&cont_company=' + cont_company +
                                        '&cont_unit=' + cont_unit +
                                        '&cont_location=' + cont_location +
                                        '&conformity_type=' + conformity_type +
                                        '&start_date=' + start_date +
                                        '&end_date=' + end_date +
                                        '&atar_status=' + atar_status +
                                        '&dashboard_comp=' + dashboard_comp +
                                        '&dashboard_unit=' + dashboard_unit +
                                        '&dashboard_loc=' + dashboard_loc +
                                        '&dashboard_status=' + dashboard_status +
                                        '&dashboard_start_date=' + dashboard_start_date +
                                        '&dashboard_end_date=' + dashboard_end_date +
                                        '&dashboard_month=' + dashboard_month +
                                        '&reviewer_id=' + ($('#reviewer_id').val() || '') +
                                        '&verifier_id=' + ($('#verifier_id').val() || '') +
                                        '&approver_id=' + ($('#approver_id').val() || '');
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
                $('#dashboard_comp, #dashboard_unit, #dashboard_loc, #dashboard_month, #dashboard_status, #dashboard_start_date, #dashboard_end_date').val('');
                setTimeout(function() {
                    table.draw();
                }, 150);
            });
        });
    </script>
@endpush
