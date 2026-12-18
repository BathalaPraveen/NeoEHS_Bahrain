@extends('admin.layouts.layout')
@section('title', __('hira.hira_list'))
@section('pageurl', admin_url('hira/list'))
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
                        <li class="breadcrumb-item" aria-current="page">{{ __('hira.hira_breadcrumb') }}</li>
                        <li class="breadcrumb-item active" aria-current="page">{{ __('hira.hira_list') }}</li>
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
                                <h5 class="card-title">{{ __('hira.hira_list') }}</h5>
                            </div>
                            <div class="ms-auto">
                                <x-button-filter dataId="" class="search me-1" href=""></x-button-filter>
                                <x-button-add href="{{ admin_url('hira/add') }}" dataId="" class=""></x-button-add>
                            </div>
                        </div>
                    </div>
                    <input type="hidden" name="dashboard_comp" id="dashboard_comp" value="{{ $company }}">
                    <input type="hidden" name="dashboard_unit" id="dashboard_unit" value="{{ $unit }}">
                    <input type="hidden" name="dashboard_loc" id="dashboard_loc" value="{{ $location }}">
                    <input type="hidden" name="dashboard_department" id="dashboard_department" value="{{ $department }}">
                    <input type="hidden" name="dashboard_project" id="dashboard_project" value="{{ $fk_project_id }}">
                    <input type="hidden" name="dashboard_month" id="dashboard_month" value="{{ $month }}">
                    <input type="hidden" name="dashboard_start_date" id="dashboard_start_date" value="{{ $start_date }}">
                    <input type="hidden" name="end_date" id="dashboard_end_date" value="{{ $end_date }}">
                    <input type="hidden" name="dashboard_status" id="dashboard_status" value="{{ $hira_status }}">
                    <input type="hidden" name="dashboard_likelihood" id="dashboard_likelihood" value="{{ $dashboard_likelihood }}">
                    <input type="hidden" name="dashboard_severity" id="dashboard_severity" value="{{ $dashboard_severity }}">
                    <input type="hidden" name="dashboard_risk" id="dashboard_risk" value="{{ $dashboard_risk }}">
                    <div class="card-body">
                        <div id="search" class="collapse">
                            <form action="" id="formsearch">
                                <div class="card-body">
                                    <div class="col-md-12">
                                        <div class="row">
                                            <div class="col-md-3 form-input">
                                                <label class="form-label">{{ __('hira.label_select_company') }}</label>
                                                <select name="cont_company" id="cont_company" class="form-control select2">
                                                    <option value="">{{ __('common.select_comp') }}</option>
                                                    @foreach ($companyList as $company)
                                                        <option value="{{ encryptId($company->id) }}">{{ $company->company_name }}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                            <div class="col-md-3 form-input">
                                                <label class="form-label">{{ __('common.loc_name') }}</label>
                                                <select name="cont_location" id="cont_location" class="form-control select2">
                                                    <option value="">{{ __('common.select_loc') }}</option>
                                                </select>
                                            </div>
                                            <div class="col-md-3 form-input">
                                                <label class="form-label">{{ __('common.unit_name') }}</label>
                                                <select name="cont_unit" id="cont_unit" class="form-control select2">
                                                    <option value="">{{ __('common.select_unit') }}</option>
                                                </select>
                                            </div>
                                            <div class="col-md-3 form-input">
                                                <label class="form-label">{{ __('common.dept_name') }}</label>
                                                <select name="cont_dept" id="cont_dept" class="form-control select2">
                                                    <option value="">{{ __('common.select_dept') }}</option>
                                                </select>
                                            </div>
                                            <div class="col-md-3 form-input mt-2">
                                                <label class="form-label">{{ __('common.project_name') }}</label>
                                                <select name="fk_project_id" id="fk_project_id" class="form-control select2">
                                                    <option value="">{{ __('common.select_proj') }}</option>
                                                    @foreach ($ProjectList as $project)
                                                        <option value="{{ encryptId($project->id) }}">{{ $project->project_name }}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                            <div class="col-md-3 form-input mt-2">
                                                <label class="form-label">{{ __('common.start_date') }}</label>
                                                <input type="text" name="start_date" id="start_date" class="form-control start_date" value="{{ $start_date ?? '' }}">
                                            </div>
                                            <div class="col-md-3 form-input mt-2">
                                                <label class="form-label">{{ __('common.end_date') }}</label>
                                                <input type="text" name="end_date" id="end_date" class="form-control end_date" value="{{ $end_date ?? '' }}">
                                            </div>
                                            <div class="col-md-3 form-input mt-2">
                                                <label class="form-label">{{ __('common.status') }}</label>
                                                <select name="hirarc_flow_status" id="hirarc_flow_status" class="form-control select2">
                                                    <option value="">{{ __('common.select_status') }}</option>
                                                    @foreach ($Hira_status as $key => $value)
                                                        <option value="{{ encryptId($key) }}" {{ (isset($hira_status) && $hira_status !== null && $hira_status !== '' && ($hira_status == $key || $hira_status == encryptId($key))) ? 'selected' : '' }}>{!! strip_tags($value) !!}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                            <div class="col-md-3 form-input mt-2">
                                                <label class="form-label">{{ __('hira.reviewer') }}</label>
                                                <select name="reviewer_id" id="reviewer_id" class="form-control select2" style="width: 100%">
                                                    <option value="">{{ __('hira.select_reviewer') }}</option>
                                                    @if(isset($reviewerEmployees))
                                                        @foreach ($reviewerEmployees as $emp)
                                                            <option value="{{ $emp->user_id }}">{{ $emp->emp_name }}</option>
                                                        @endforeach
                                                    @endif
                                                </select>
                                            </div>
                                            <div class="col-md-3 form-input mt-2">
                                                <label class="form-label">{{ __('hira.verifier') }}</label>
                                                <select name="verifier_id" id="verifier_id" class="form-control select2" style="width: 100%">
                                                    <option value="">{{ __('hira.select_verifier') }}</option>
                                                    @if(isset($verifierEmployees))
                                                        @foreach ($verifierEmployees as $emp)
                                                            <option value="{{ $emp->user_id }}">{{ $emp->emp_name }}</option>
                                                        @endforeach
                                                    @endif
                                                </select>
                                            </div>
                                            <div class="col-md-3 form-input mt-2">
                                                <label class="form-label">{{ __('hira.approver') }}</label>
                                                <select name="approver_id" id="approver_id" class="form-control select2" style="width: 100%">
                                                    <option value="">{{ __('hira.select_approver') }}</option>
                                                    @if(isset($approverEmployees))
                                                        @foreach ($approverEmployees as $emp)
                                                            <option value="{{ $emp->user_id }}">{{ $emp->emp_name }}</option>
                                                        @endforeach
                                                    @endif
                                                </select>
                                            </div>
                                            <div class="col-md-3 form-input mt-2">
                                                <label class="form-label d-none d-md-block">&nbsp;</label>
                                                <div class="d-flex gap-2">
                                                    <x-button-search class="me-2"></x-button-search>
                                                    <x-button-reset></x-button-reset>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </form>
                            <hr>
                        </div>
                        <div class="table-responsive">
                            <table id="datatable-list" class="table primary-table-bordered table-bordered table-striped display responsive nowrap w-100 mt-2 datatable-list">
                                <thead class="thead-primary">
                                    <tr>
                                        <th>{{ __('common.sno') }}</th>
                                        <th>{{ __('hira.label_hira_id') }}</th>
                                        <th>{{ __('common.company_name') }}</th>
                                        <th>{{ __('common.loc_name') }}</th>
                                        <th>{{ __('common.unit_name') }}</th>
                                        <th>{{ __('common.dept_name') }}</th>
                                        <th>{{ __('common.project_name') }}</th>
                                        <th>{{ __('hira.label_doc_no') }}</th>
                                        <th>{{ __('hira.label_activity_details') }}</th>
                                        <th>{{ __('common.created_date_time') }}</th>
                                        <th>{{ __('hira.col_reviewed_by') }}</th>
                                        <th>{{ __('hira.col_reviewed_date_time') }}</th>
                                        <th>{{ __('hira.col_verifier_by') }}</th>
                                        <th>{{ __('hira.col_verified_date_time') }}</th>
                                        <th>{{ __('hira.col_approved_by') }}</th>
                                        <th>{{ __('hira.col_approved_date_time') }}</th>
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
                    $('#cont_location').empty().append('<option value="">{{ __("common.select_loc") }}</option>');
                    $.each(data, function(key, value) {
                        $('#cont_location').append('<option value="' + value.id + '">' +
                            value
                            .name + '</option>');
                    });
                    $('#cont_location').trigger('change.');
                },
                error: function(xhr) {
                    alert('{{ __("common.er_fet_loc") }}');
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
                    alert('{{ __("common.er_fet_unit") }}');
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
                    alert('{{ __("common.er_fet_dep") }}');
                }
            });
        } else {
            $('#cont_dept').empty().append('<option value="">{{ __("common.select_dept") }}</option>');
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
                url: "{{ admin_url('hira/list') }}",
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
                    d.fk_project_id = $('#fk_project_id').val();
                    d.reviewer_id = $('#reviewer_id').val();
                    d.verifier_id = $('#verifier_id').val();
                    d.approver_id = $('#approver_id').val();
                    d.start_date = $('#start_date').val();
                    d.end_date = $('#end_date').val();
                    d.hirarc_flow_status = $('#hirarc_flow_status').val();
                    d.dashboard_comp = $('#dashboard_comp').val();
                    d.dashboard_unit = $('#dashboard_unit').val();
                    d.dashboard_loc = $('#dashboard_loc').val();
                    d.dashboard_department = $('#dashboard_department').val();
                    d.dashboard_project = $('#dashboard_project').val();
                    d.dashboard_month = $('#dashboard_month').val();
                    d.dashboard_status = $('#dashboard_status').val();
                    d.dashboard_start_date = $('#dashboard_start_date').val();
                    d.dashboard_end_date = $('#dashboard_end_date').val();
                    d.dashboard_likelihood = $('#dashboard_likelihood').val();
                    d.dashboard_severity = $('#dashboard_severity').val();
                    d.dashboard_risk = $('#dashboard_risk').val();
                           }
            },
            columns: [{
                    data: 'DT_RowIndex',
                    orderable: false,
                    searchable: true,
                },
                {
                    data: 'hirarc_unique_id',
                    name: 'hirarc_unique_id',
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
                    data: 'project_name',
                    name: 'project_name',
                }, {
                    data: 'hira_no',
                    name: 'hira_no',
                }, {
                    data: 'activity_details',
                    name: 'activity_details',
                },
                {
                    data: 'reported_datetime',
                    name: 'reported_datetime',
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
                                fk_project_id = $('#fk_project_id').val();
                                reviewer_id = $('#reviewer_id').val();
                                verifier_id = $('#verifier_id').val();
                                approver_id = $('#approver_id').val();
                                start_date = $('#start_date').val();
                                end_date = $('#end_date').val();
                                hirarc_flow_status = $('#hirarc_flow_status').val();
                                dashboard_comp = $('#dashboard_comp').val();
                                dashboard_unit = $('#dashboard_unit').val();
                                dashboard_loc = $('#dashboard_loc').val();
                                dashboard_department = $('#dashboard_department').val();
                                dashboard_project = $('#dashboard_project').val();
                                dashboard_month = $('#dashboard_month').val();
                                dashboard_status = $('#dashboard_status').val();
                                dashboard_start_date = $('#dashboard_start_date').val();
                                dashboard_end_date = $('#dashboard_end_date').val();
                                dashboard_likelihood = $('#dashboard_likelihood').val();
                                dashboard_severity = $('#dashboard_severity').val();
                                dashboard_risk = $('#dashboard_risk').val();
                                $(".dt-button").removeClass('processing');
                                $('body').click();
                                window.location.href =
                                    "{{ admin_url('hira/export/pdf') }}" +
                                    '?search=' + searchValue +
                                    '&cont_company=' + cont_company +
                                    '&cont_location=' + cont_location +
                                    '&cont_unit=' + cont_unit +
                                    '&cont_dept=' + cont_dept +
                                    '&fk_project_id=' + fk_project_id +
                                    '&reviewer_id=' + reviewer_id +
                                    '&verifier_id=' + verifier_id +
                                    '&approver_id=' + approver_id +
                                    '&start_date=' + start_date +
                                    '&end_date=' + end_date +
                                    '&hirarc_flow_status=' + hirarc_flow_status +
                                    '&dashboard_comp=' + dashboard_comp +
                                    '&dashboard_unit=' + dashboard_unit +
                                    '&dashboard_loc=' + dashboard_loc +
                                    '&dashboard_department=' + dashboard_department +
                                    '&dashboard_project=' + dashboard_project +
                                    '&dashboard_status=' + dashboard_status +
                                    '&dashboard_start_date=' + dashboard_start_date +
                                    '&dashboard_end_date=' + dashboard_end_date +
                                    '&dashboard_month=' + dashboard_month +
                                    '&dashboard_likelihood=' + dashboard_likelihood +
                                    '&dashboard_risk=' + dashboard_risk +
                                    '&dashboard_severity=' + dashboard_severity;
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
                                fk_project_id = $('#fk_project_id').val();
                                reviewer_id = $('#reviewer_id').val();
                                verifier_id = $('#verifier_id').val();
                                approver_id = $('#approver_id').val();
                                start_date = $('#start_date').val();
                                end_date = $('#end_date').val();
                                hirarc_flow_status = $('#hirarc_flow_status').val();
                                dashboard_comp = $('#dashboard_comp').val();
                                dashboard_unit = $('#dashboard_unit').val();
                                dashboard_loc = $('#dashboard_loc').val();
                                dashboard_department = $('#dashboard_department').val();
                                dashboard_project = $('#dashboard_project').val();
                                dashboard_month = $('#dashboard_month').val();
                                dashboard_status = $('#dashboard_status').val();
                                dashboard_start_date = $('#dashboard_start_date').val();
                                dashboard_end_date = $('#dashboard_end_date').val();
                                dashboard_likelihood = $('#dashboard_likelihood').val();
                                dashboard_severity = $('#dashboard_severity').val();
                                dashboard_risk = $('#dashboard_risk').val();
                                $(".dt-button").removeClass('processing');
                                $('body').click();
                                window.location.href =
                                    "{{ admin_url('hira/export/excel') }}" +
                                    '?search=' + searchValue +
                                    '&cont_company=' + cont_company +
                                    '&cont_location=' + cont_location +
                                    '&cont_unit=' + cont_unit +
                                    '&cont_dept=' + cont_dept +
                                    '&fk_project_id=' + fk_project_id +
                                    '&reviewer_id=' + reviewer_id +
                                    '&verifier_id=' + verifier_id +
                                    '&approver_id=' + approver_id +
                                    '&start_date=' + start_date +
                                    '&end_date=' + end_date +
                                    '&hirarc_flow_status=' + hirarc_flow_status +
                                    '&dashboard_comp=' + dashboard_comp +
                                    '&dashboard_unit=' + dashboard_unit +
                                    '&dashboard_loc=' + dashboard_loc +
                                    '&dashboard_department=' + dashboard_department +
                                    '&dashboard_project=' + dashboard_project +
                                    '&dashboard_status=' + dashboard_status +
                                    '&dashboard_start_date=' + dashboard_start_date +
                                    '&dashboard_end_date=' + dashboard_end_date +
                                     '&dashboard_month=' + dashboard_month +
                                    '&dashboard_likelihood=' + dashboard_likelihood +
                                    '&dashboard_risk=' + dashboard_risk +
                                    '&dashboard_severity=' + dashboard_severity;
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
            $('#formsearch .select2').val('');
            $('#formsearch .start_date').val('');
            $('#formsearch .end_date').val('');
            $('#dashboard_comp, #dashboard_unit, #dashboard_loc, #dashboard_department, #dashboard_project, #dashboard_status, #dashboard_month, #dashboard_start_date, #dashboard_end_date, #dashboard_likelihood, #dashboard_severity, #dashboard_risk').val('');
            $('#formsearch .select2').trigger('change');
            setTimeout(function() {
                table.draw();
            }, 150);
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
