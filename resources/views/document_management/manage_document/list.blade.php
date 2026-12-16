@extends('admin.layouts.layout')
@section('title', __('document.manage_document'))
@section('pageurl', admin_url('manage_document/list'))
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
                            <li class="breadcrumb-item" aria-current="page">{{ __('document.document_management') }}</li>
                            <li class="breadcrumb-item active" aria-current="page">{{ __('document.manage_document') }}</li>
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
                                            <h5 class="card-title">{{ __('document.manage_document_list') }}</h5>
                                        </div>
                                        <div class="ms-auto">
                                            <x-button-filter dataId="" class="search" href=""
                                                style="margin-right: 2px;"></x-button-filter>
                                            @if (CheckUserPermission('add'))
                                                <x-button-add dataId="" class="add btn btn-primary"
                                                    href="{{ admin_url('manage_document/add') }}"
                                                    style="margin-left: 2px;">{{ __('common.add') }}
                                                </x-button-add>
                                            @endif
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
                                <input type="hidden" class="" name="dashboard_status" id="dashboard_status"
                                        value="{{ $opertional_status }}">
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
                                                            <label class="form-label ">{{ __('document.document_type') }}</label>
                                                            <select name="document_doc_type" id="document_doc_type"
                                                                class=" form-control select2" style="width: 100%">
                                                                <option value="">{{ __('document.select_document_type') }}</option>
                                                                @foreach ($document_type as $doc_type)
                                                                    <option
                                                                        value="{{ encryptId($doc_type->doc_document_id) }}">
                                                                        {{ $doc_type->doc_document_type }}</option>
                                                                @endforeach
                                                            </select>
                                                        </div>
                                                        <div class="col-md-3 mb-3 form-input">
                                                            <div class="form-group form-input">
                                                                <label
                                                                    class="form-label">{{ __('common.start_date') }}</label>
                                                                <input type="text" name="start_date" id="start_date"
                                                                    class="form-control start_date dates">
                                                            </div>
                                                        </div>
                                                        <div class="col-md-3 mb-3 form-input">
                                                            <div class="form-group form-input">
                                                                <label
                                                                    class="form-label">{{ __('common.end_date') }}</label>
                                                                <input type="text" name="end_date" id="end_date"
                                                                    class="form-control end_date dates">
                                                            </div>
                                                        </div>
                                                        <div class="col-md-3 mb-3 form-input">
                                                            <div class="form-group form-input">
                                                                <label class="form-label">{{ __('document.document_status') }}</label>
                                                                <select name="document_appr_status"
                                                                    id="document_appr_status" class="form-control select2"
                                                                    style="width: 100%">
                                                                    <option value="">{{ __('common.select_status') }}</option>
                                                                    @foreach ($DocumentStatus as $status)
                                                                        <option
                                                                            value="{{ encryptId($status->status_id) }}">
                                                                            {{ $status->status_text }}</option>
                                                                    @endforeach
                                                                </select>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-3 mb-3 form-input">
                                                            <label class="form-label">{{ __('common.reviewer') }}</label>
                                                            <select name="reviewer_id" id="reviewer_id" class="form-control select2" style="width: 100%">
                                                                <option value="">{{ __('common.select_reviewer') }}</option>
                                                                @foreach ($reviewerEmployees ?? [] as $emp)
                                                                    <option value="{{ encryptId($emp->user_id) }}">{{ $emp->emp_name }}</option>
                                                                @endforeach
                                                            </select>
                                                        </div>
                                                        <div class="col-md-3 mb-3 form-input">
                                                            <label class="form-label">{{ __('common.verifier') }}</label>
                                                            <select name="verifier_id" id="verifier_id" class="form-control select2" style="width: 100%">
                                                                <option value="">{{ __('common.select_verifier') }}</option>
                                                                @foreach ($verifierEmployees ?? [] as $emp)
                                                                    <option value="{{ encryptId($emp->user_id) }}">{{ $emp->emp_name }}</option>
                                                                @endforeach
                                                            </select>
                                                        </div>
                                                        <div class="col-md-3 mb-3 form-input">
                                                            <label class="form-label">{{ __('common.approver') }}</label>
                                                            <select name="approver_id" id="approver_id" class="form-control select2" style="width: 100%">
                                                                <option value="">{{ __('common.select_approver') }}</option>
                                                                @foreach ($approverEmployees ?? [] as $emp)
                                                                    <option value="{{ encryptId($emp->user_id) }}">{{ $emp->emp_name }}</option>
                                                                @endforeach
                                                            </select>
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
                                                        <th>{{ __('document.document_id') }}</th>
                                                        <th>{{ __('document.document_type') }}</th>
                                                        <th>{{ __('document.document_name') }}</th>
                                                        <th>{{ __('common.reporter_name') }}</th>
                                                        <th>{{ __('common.reported_date_time') }}</th>
                                                        <th>{{ __('common.reviewer') }}</th>
                                                        <th>{{ __('document.reviewed_date_time') }}</th>
                                                        <th>{{ __('common.verifier') }}</th>
                                                        <th>{{ __('document.verified_date_time') }}</th>
                                                        <th>{{ __('common.approver') }}</th>
                                                        <th>{{ __('document.approved_date_time') }}</th>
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
        $(function() {
            /* Datatable */
            var table = $('.datatable-list').DataTable({
                autoWidth: false,
                responsive: true,
                processing: true,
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
                    url: "{{ admin_url('manage_document/list') }}",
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
                        d.document_doc_type = $('#document_doc_type').val();
                        d.document_appr_status = $('#document_appr_status').val();
                        d.reviewer_id = $('#reviewer_id').val();
                        d.verifier_id = $('#verifier_id').val();
                        d.approver_id = $('#approver_id').val();
                        d.start_date = $('#start_date').val();
                        d.end_date = $('#end_date').val();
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
                        data: 'document_id',
                        name: 'document_id',
                    },
                    {
                        data: 'doc_document_type',
                        name: 'doc_document_type',
                    },
                    {
                        data: 'document_doc_name',
                        name: 'document_doc_name',
                    },
                    {
                        data: 'emp_name',
                        name: 'emp_name',
                    },
                    {
                        data: 'document_report_datetime',
                        name: 'document_report_datetime',
                    },
                    {
                        data: 'reviewed_by',
                        name: 'reviewed_by',
                        orderable: false,
                    },
                    {
                        data: 'review_datetime',
                        name: 'review_datetime',
                        orderable: false,
                    },
                    {
                        data: 'verified_by',
                        name: 'verified_by',
                        orderable: false,
                    },
                    {
                        data: 'verifier_datetime',
                        name: 'verifier_datetime',
                        orderable: false,
                    },
                    {
                        data: 'approved_by',
                        name: 'approved_by',
                        orderable: false,
                    },
                    {
                        data: 'approve_datetime',
                        name: 'approve_datetime',
                        orderable: false,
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
                                    start_date = $('#start_date').val();
                                    end_date = $('#end_date').val();
                                    document_doc_type = $('#document_doc_type').val();
                                    document_appr_status = $('#document_appr_status').val();
                                    reviewer_id = $('#reviewer_id').val();
                                    verifier_id = $('#verifier_id').val();
                                    approver_id = $('#approver_id').val();
                                    dashboard_comp = $('#dashboard_comp').val();
                                    dashboard_unit = $('#dashboard_unit').val();
                                    dashboard_loc = $('#dashboard_loc').val();
                                    dashboard_department = $('#dashboard_department').val();
                                    dashboard_status = $('#dashboard_status').val();
                                    dashboard_start_date = $('#dashboard_start_date').val();
                                    dashboard_end_date = $('#dashboard_end_date').val();
                                    dashboard_month = $('#dashboard_month').val();
                                    $(".dt-button").removeClass('processing');
                                    $('body').click();
                                    window.location.href =
                                        "{{ admin_url('manage_document/export/pdf') }}" +
                                        '?search=' + searchValue +
                                        '&cont_company=' + cont_company +
                                        '&cont_location=' + cont_location +
                                        '&cont_unit=' + cont_unit +
                                        '&cont_dept=' + cont_dept +
                                        '&start_date=' + start_date +
                                        '&end_date=' + end_date +
                                        '&document_doc_type=' + document_doc_type +
                                        '&document_appr_status=' + document_appr_status +
                                        '&reviewer_id=' + reviewer_id +
                                        '&verifier_id=' + verifier_id +
                                        '&approver_id=' + approver_id +
                                        '&dashboard_comp=' + dashboard_comp +
                                        '&dashboard_unit=' + dashboard_unit +
                                        '&dashboard_loc=' + dashboard_loc +
                                        '&dashboard_status=' + dashboard_status +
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
                                    cont_location = $('#cont_location').val();
                                    cont_unit = $('#cont_unit').val();
                                    cont_dept = $('#cont_dept').val();
                                    start_date = $('#start_date').val();
                                    end_date = $('#end_date').val();
                                    document_doc_type = $('#document_doc_type').val();
                                    document_appr_status = $('#document_appr_status').val();
                                    reviewer_id = $('#reviewer_id').val();
                                    verifier_id = $('#verifier_id').val();
                                    approver_id = $('#approver_id').val();
                                    dashboard_comp = $('#dashboard_comp').val();
                                    dashboard_unit = $('#dashboard_unit').val();
                                    dashboard_loc = $('#dashboard_loc').val();
                                    dashboard_department = $('#dashboard_department').val();
                                    dashboard_status = $('#dashboard_status').val();
                                    dashboard_start_date = $('#dashboard_start_date').val();
                                    dashboard_end_date = $('#dashboard_end_date').val();
                                    dashboard_month = $('#dashboard_month').val();
                                    $(".dt-button").removeClass('processing');
                                    $('body').click();
                                    window.location.href =
                                        "{{ admin_url('manage_document/export/excel') }}" +
                                        '?search=' + searchValue +
                                        '&cont_company=' + cont_company +
                                        '&cont_location=' + cont_location +
                                        '&cont_unit=' + cont_unit +
                                        '&cont_dept=' + cont_dept +
                                        '&start_date=' + start_date +
                                        '&end_date=' + end_date +
                                        '&document_doc_type=' + document_doc_type +
                                        '&document_appr_status=' + document_appr_status +
                                        '&reviewer_id=' + reviewer_id +
                                        '&verifier_id=' + verifier_id +
                                        '&approver_id=' + approver_id +
                                        '&dashboard_comp=' + dashboard_comp +
                                        '&dashboard_unit=' + dashboard_unit +
                                        '&dashboard_loc=' + dashboard_loc +
                                        '&dashboard_status=' + dashboard_status +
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
                $('#formsearch .dates').val('');
                $('#formsearch .dates').trigger('change');
                $('#dashboard_comp, #dashboard_unit, #dashboard_loc, #dashboard_department, #dashboard_month, #dashboard_start_date, #dashboard_end_date, #dashboard_status').val('');

                setTimeout(function() {
                    table.draw();
                }, 150);
            });

        });
    </script>
@endpush