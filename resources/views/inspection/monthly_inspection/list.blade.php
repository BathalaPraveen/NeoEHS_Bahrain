@extends('admin.layouts.layout')
@section('title', __('safety_inspection_management.inspection'))
@section('pageurl', admin_url('monthly_inspection/list'))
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

        {{-- Breadcrumb --}}
        <div class="card page-breadcrumb d-none d-sm-flex p-2 mb-3">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0 p-0">
                    <li class="breadcrumb-item">
                        <a href="{{ admin_url('home') }}"><i class="bx bx-home-alt"></i></a>
                    </li>
                    <li class="breadcrumb-item">{{ __('safety_inspection_management.inspection_management') }}</li>
                    <li class="breadcrumb-item active">{{ __('safety_inspection_management.inspection_list') }}</li>
                </ol>
            </nav>
        </div>

        <div class="row">
            <div class="col-12">
                <div class="card mainCard">

                    {{-- Header --}}
                    <div class="card-header">
                        <div class="d-lg-flex align-items-center gap-3">
                            <h5 class="card-title">{{ __('safety_inspection_management.inspection_list') }}</h5>
                            <div class="ms-auto">
                                 <x-button-filter dataId="" class="search me-1" href=""></x-button-filter>
                                <x-button-add href="{{ admin_url('monthly_inspection/add') }}" dataId=""
                                    class=""></x-button-add>

                            </div>
                        </div>
                    </div>

                    <input type="hidden" class="" name="dashboard_unit" id="dashboard_unit" value="{{ $unit }}">
                    <input type="hidden" class="" name="dashboard_loc" id="dashboard_loc" value="{{ $location }}">
                    <input type="hidden" class="" name="dashboard_comp" id="dashboard_comp" value="{{ $company }}">
                    <input type="hidden" class="" name="dashboard_dept" id="dashboard_dept" value="{{ $department }}">
                    <input type="hidden" class="" name="dashboard_start_date" id="dashboard_start_date" value="{{ $start_date }}">
                    <input type="hidden" class="" name="dashboard_end_date" id="dashboard_end_date" value="{{ $end_date }}">
                    <input type="hidden" class="" name="dashboard_month" id="dashboard_month" value="{{ $month }}">
                    <input type="hidden" class="" name="dashboard_app_status" id="dashboard_app_status" value="{{ ($app_status !== null && $app_status !== '') ? $app_status : ($insp_app_status ?? '') }}">
                    <input type="hidden" class="" name="dashboard_is_closed" id="dashboard_is_closed" value="{{ $is_closed }}">

                    <div class="card-body">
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
                                                        {{ $company->company_name }}
                                                    </option>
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
                                            <label for="cont_unit" class="form-label ">{{ __('common.unit_name') }}</label>
                                            <select name="cont_unit" id="cont_unit" class=" form-control select2"
                                                style="width: 100%">
                                                <option value="">{{ __('common.select_unit') }}</option>
                                            </select>
                                        </div>
                                        <div class="col-md-3 mb-3 form-input">
                                            <label for="cont_dept" class="form-label ">{{ __('common.dept_name') }}</label>
                                            <select name="cont_dept" id="cont_dept" class=" form-control select2"
                                                style="width: 100%">
                                                <option value="">{{ __('common.select_dept') }}</option>
                                            </select>
                                        </div>
                                        <div class="col-md-3 mb-3 form-input">
                                            <label class="form-label">{{ __('safety_inspection_management.project') }}</label>
                                            <select name="insp_project_id" id="insp_project_id"
                                                class=" form-control select2" style="width: 100%">
                                                <option value="">{{ __('safety_inspection_management.select_project') }}</option> 
                                                @foreach ($projectList as $project)
                                                <option value="{{ encryptId($project->id) }}">
                                                    {{ $project->project_name }}
                                                </option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="col-md-3 mb-3 form-input">
                                            <label class="form-label ">{{ __('safety_inspection_management.category') }}</label>
                                            <select name="insp_cat_id" id="insp_cat_id"
                                                class=" form-control select2" style="width: 100%">
                                                <option value="">{{ __('safety_inspection_management.select_category_msg') }}</option>
                                                @foreach ($inspection_category as $category)
                                                    <option value="{{ encryptId($category->id) }}">
                                                        {{ $category->category }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>

                                        <div class="col-md-3 mb-3 form-input">
                                            <div class="form-group form-input">
                                                <label class="form-label">{{ __('common.start_date') }}</label>
                                                <input type="text" name="start_date" id="start_date"
                                                    class="form-control start_date">
                                            </div>
                                        </div>
                                        <div class="col-md-3 mb-3 form-input">
                                            <div class="form-group form-input">
                                                <label class="form-label">{{ __('common.end_date') }}</label>
                                                <input type="text" name="end_date" id="end_date"
                                                    class="form-control end_date">
                                            </div>
                                        </div>
                                        <div class="col-md-3 mb-3 form-input">
                                            <div class="form-group form-input">
                                                <label class="form-label">{{ __('common.status') }}</label>
                                                <select name="insp_app_status" id="insp_app_status"
                                                    class="form-control select2" style="width: 100%">
                                                    @foreach ($insp_status_drop as $id => $status)
                                                        <option value="{{ $id }}">
                                                            {{ strip_tags($status) }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-md-3 mb-3 form-input">
                                            <div class="form-group form-input">
                                                <label class="form-label">{{ __('safety_inspection_management.atar_status') }}</label>
                                                <select name="main_status" id="main_status"
                                                    class="form-control select2" style="width: 100%">
                                                    @foreach ($main_status_drop as $aid => $astatus)
                                                        <option value="{{ $aid }}">
                                                            {{ $astatus }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-md-3 mb-3 form-input">
                                            <div class="form-group form-input">
                                                <label class="form-label">{{ __('safety_inspection_management.reviewer') }}</label>
                                                <select name="reviewer_id" id="reviewer_id" class="form-control select2" style="width: 100%">
                                                    <option value="">{{ __('safety_inspection_management.select_reviewer') }}</option>
                                                    @if(isset($reviewerEmployees))
                                                        @foreach ($reviewerEmployees as $emp)
                                                            <option value="{{ $emp->user_id }}">{{ $emp->emp_name }}</option>
                                                        @endforeach
                                                    @endif
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-md-3 mb-3 form-input">
                                            <div class="form-group form-input">
                                                <label class="form-label">{{ __('safety_inspection_management.verifier') }}</label>
                                                <select name="verifier_id" id="verifier_id" class="form-control select2" style="width: 100%">
                                                    <option value="">{{ __('safety_inspection_management.select_verifier') }}</option>
                                                    @if(isset($verifierEmployees))
                                                        @foreach ($verifierEmployees as $emp)
                                                            <option value="{{ $emp->user_id }}">{{ $emp->emp_name }}</option>
                                                        @endforeach
                                                    @endif
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-md-3 mb-3 form-input">
                                            <div class="form-group form-input">
                                                <label class="form-label">{{ __('safety_inspection_management.approver') }}</label>
                                                <select name="approver_id" id="approver_id" class="form-control select2" style="width: 100%">
                                                    <option value="">{{ __('safety_inspection_management.select_approver') }}</option>
                                                    @if(isset($approverEmployees))
                                                        @foreach ($approverEmployees as $emp)
                                                            <option value="{{ $emp->user_id }}">{{ $emp->emp_name }}</option>
                                                        @endforeach
                                                    @endif
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-md-3 mb-3 form-input">
                                            <div class="form-group form-input">
                                                <label class="form-label d-none d-md-block">&nbsp;</label>
                                                <div class="d-flex gap-2">
                                                    <x-button-search></x-button-search>
                                                    <x-button-reset></x-button-reset>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </form>
                        </div>
                        {{-- Table --}}
                        <div class="table-responsive">
                            <table id="datatable-list"
                                class="table primary-table-bordered table-bordered table-striped display responsive nowrap w-100 mt-2 datatable-list">
                                <thead class="thead-primary">
                                    <tr>
                                        <th>{{ __('common.sno') }}</th>
                                        <th>{{ __('safety_inspection_management.inspection_id') }}</th>
                                        <th>{{ __('common.company_name') }}</th>
                                        <th>{{ __('common.loc_name') }}</th>
                                        <th>{{ __('common.unit_name') }}</th>
                                        <th>{{ __('common.dept_name') }}</th>
                                        <th>{{ __('safety_inspection_management.project') }}</th>
                                        <th>{{ __('safety_inspection_management.category') }}</th>
                                        <th>{{ __('safety_inspection_management.reported_date_time_col') }} </th>
                                        <th>{{ __('safety_inspection_management.col_reviewed_by') }}</th>
                                        <th>{{ __('safety_inspection_management.col_reviewed_date_time') }}</th>
                                        <th>{{ __('safety_inspection_management.col_verifier_by') }}</th>
                                        <th>{{ __('safety_inspection_management.col_verified_date_time') }}</th>
                                        <th>{{ __('safety_inspection_management.col_approved_by') }}</th>
                                        <th>{{ __('safety_inspection_management.col_approved_date_time') }}</th>
                                        <th>{{ __('common.status') }}</th>
                                        <th>{{ __('safety_inspection_management.atar_status') }}</th>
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
    <script></script>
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
 

        function nullcheck(value) {
            return value = value == null ? '' : value;
        }
        $(document).on('change', '#cont_company', function() {
            var companyId = $(this).val();
            if (companyId) {
                $.ajax({
                    url: "{{ admin_url('location/ajax-list') }}/" + companyId + "/0",
                    type: 'GET',
                    dataType: 'json',
                    success: function(data) {
                        $('#cont_location').empty().append('<option value="">{{ __('safety_inspection_management.select_location_msg') }}</option>');
                        $.each(data, function(key, value) {
                            $('#cont_location').append('<option value="' + value.id + '">' +
                                value
                                .name + '</option>');
                        });
                        $('#cont_location').trigger('change.');
                    },
                    error: function(xhr) {
                        alert('{{ __('safety_inspection_management.failed_to_load') }}');
                    }
                });
            } else {
                $('#cont_location').empty().append('<option value="">{{ __('safety_inspection_management.select_location_msg') }}</option>');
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
                        $('#cont_unit').empty().append('<option value="">{{ __('safety_inspection_management.select_unit_msg') }}</option>');
                        $.each(data, function(key, value) {
                            $('#cont_unit').append('<option value="' + value.id + '">' + value
                                .name + '</option>');
                        });
                        $('#cont_unit').trigger('change.');
                    },
                    error: function(xhr) {
                        alert('{{ __('safety_inspection_management.failed_to_load') }}');
                    }
                });
            } else {
                $('#cont_unit').empty().append('<option value="">{{ __('safety_inspection_management.select_unit_msg') }}</option>');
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
                            '<option value="">{{ __('safety_inspection_management.select_department_msg') }}</option>');
                        $.each(data, function(key, value) {
                            $('#cont_dept').append('<option value="' + value.id + '">' +
                                value
                                .name + '</option>');
                        });
                        $('#cont_dept').trigger('change.');
                    },
                    error: function(xhr) {
                        alert('{{ __('safety_inspection_management.failed_to_load') }}');
                    }
                });
            } else {
                $('#cont_dept').empty().append('<option value="">{{ __('safety_inspection_management.select_department_msg') }}</option>');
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
                    url: "{{ admin_url('monthly_inspection/list') }}",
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
                        d.insp_project_id = $('#insp_project_id').val();
                        d.insp_cat_id = $('#insp_cat_id').val();
                        d.reviewer_id = $('#reviewer_id').val();
                        d.verifier_id = $('#verifier_id').val();
                        d.approver_id = $('#approver_id').val();
                        d.start_date = $('#start_date').val();
                        d.end_date = $('#end_date').val();
                        d.dashboard_start_date = $('#dashboard_start_date').val();
                        d.dashboard_end_date = $('#dashboard_end_date').val();
                        d.insp_app_status = $('#insp_app_status').val() || $('#dashboard_app_status').val();
                        d.main_status = $('#main_status').val();
                        d.dashboard_unit = $('#dashboard_unit').val();
                        d.dashboard_comp = $('#dashboard_comp').val();
                        d.dashboard_loc = $('#dashboard_loc').val();
                        d.dashboard_dept = $('#dashboard_dept').val();
                        d.dashboard_month = $('#dashboard_month').val();
                        d.dashboard_risktype = $('#dashboard_risktype').val();
                        d.dashboard_insstatus = $('#dashboard_insstatus').val();
                        d.dashboardriskrating = $('#dashboardriskrating').val();
                        d.dashboard_status = $('#dashboard_status').val();
                        d.dashboard_is_closed = $('#dashboard_is_closed').val();

                    }
                },
                columns: [{
                        data: 'DT_RowIndex',
                        orderable: false,
                        searchable: true,
                    },
                    {
                        data: 'ins_id',
                        name: 'ins_id',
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
                    }, {
                        data: 'project_name',
                        name: 'project_name',
                    }, {
                        data: 'category',
                        name: 'category',
                    },
                    {
                        data: 'ins_report_datetime',
                        name: 'ins_report_datetime',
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
                        data: 'atar_status_text',
                        name: 'atar_status_text',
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
                        last: '<i title="{{ __('common.last ') }}" title="Next" class="fa fa-angle-double-right" aria-hidden="true"></i>',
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
                        text: '{{ __('common.export') }}',
                        buttons: [{
                                extend: 'pdf',
                                text: '{{ __('common.pdf') }}',
                                action: function(e, dt, button, config) {
                                    const urlParams = new URLSearchParams(window.location
                                        .search);

                                    const Month = nullcheck(urlParams.get('Month'));
                                    var cont_company = nullcheck($('#cont_company').val());
                                    var cont_location = nullcheck($('#cont_location').val());
                                    var cont_unit = nullcheck($('#cont_unit').val());
                                    var cont_dept = nullcheck($('#cont_dept').val());
                                    var project_id = nullcheck($('#insp_project_id').val());
                                    var cat_id = nullcheck($('#insp_cat_id').val());
                                    var reviewer_id = nullcheck($('#reviewer_id').val());
                                    var verifier_id = nullcheck($('#verifier_id').val());
                                    var approver_id = nullcheck($('#approver_id').val());
                                    var start_date = nullcheck($('#start_date').val());
                                    var end_date = nullcheck($('#end_date').val());
                                    var main_status = nullcheck($('#main_status').val());
                                    var notifystatus = nullcheck($('#insp_app_status').val() || $('#dashboard_app_status').val());
                                    var searchvalue = $('.dataTables_filter input').val();


                                    //Dashboard
                                    var dashboard_unit = $('#dashboard_unit').val();
                                    var dashboard_comp = $('#dashboard_comp').val();
                                    var dashboard_loc = $('#dashboard_loc').val();
                                    var dashboard_dept = $('#dashboard_dept').val();
                                    var dashboard_month = $('#dashboard_month').val();
                                    var dashboard_risktype = $('#dashboard_risktype').val();
                                    var dashboard_insstatus = $('#dashboard_insstatus').val();
                                    var dashboardriskrating = $('#dashboardriskrating').val();
                                    var dashboard_is_closed = $('#dashboard_is_closed').val();
                                    var dashboard_start_date = $('#dashboard_start_date').val();
                                    var dashboard_end_date = $('#dashboard_end_date').val();



                                    $(".dt-button").removeClass('processing');
                                    $('body').click();
                                    window.location.href =
                                        "{{ admin_url('monthly_inspection/export/pdf') }}" +
                                        '?insp_cat_id=' + cat_id +
                                        '&cont_company=' + cont_company +
                                        '&cont_location=' + cont_location +
                                        '&cont_unit=' + cont_unit +
                                        '&cont_dept=' + cont_dept +
                                        '&insp_project_id=' + project_id +
                                        '&reviewer_id=' + reviewer_id +
                                        '&verifier_id=' + verifier_id +
                                        '&approver_id=' + approver_id +
                                        '&start_date=' + start_date +
                                        '&end_date=' + end_date +

                                        // Dashboard
                                        '&dashboard_unit=' + dashboard_unit +
                                        '&dashboard_comp=' + dashboard_comp +
                                        '&dashboard_loc=' + dashboard_loc +
                                        '&dashboard_dept=' + dashboard_dept +
                                        '&dashboard_start_date=' + dashboard_start_date +
                                        '&dashboard_end_date=' + dashboard_end_date +
                                        '&dashboard_is_closed=' + dashboard_is_closed +
                                        '&Month=' + Month +
                                        '&insp_app_status=' + notifystatus +
                                        '&main_status=' + main_status +
                                        '&search=' + searchvalue ;

                                }
                            },
                            {
                                extend: 'excel',
                                text: '{{ __('common.excel') }}',
                                action: function(e, dt, button, config) {
                                    const urlParams = new URLSearchParams(window.location
                                        .search);
                                    const Month = nullcheck(urlParams.get('Month'));
                                    var cont_company = nullcheck($('#cont_company').val());
                                    var cont_location = nullcheck($('#cont_location').val());
                                    var cont_unit = nullcheck($('#cont_unit').val());
                                    var cont_dept = nullcheck($('#cont_dept').val());
                                    var project_id = nullcheck($('#insp_project_id').val());
                                    var cat_id = nullcheck($('#insp_cat_id').val());
                                    var reviewer_id = nullcheck($('#reviewer_id').val());
                                    var verifier_id = nullcheck($('#verifier_id').val());
                                    var approver_id = nullcheck($('#approver_id').val());
                                    var start_date = nullcheck($('#start_date').val());
                                    var end_date = nullcheck($('#end_date').val());
                                    var main_status = nullcheck($('#main_status').val());
                                    var notifystatus = nullcheck($('#insp_app_status').val() || $('#dashboard_app_status').val());
                                    var searchvalue = $('.dataTables_filter input').val();

                                    //Dashboard
                                    var dashboard_unit = $('#dashboard_unit').val();
                                    var dashboard_comp = $('#dashboard_comp').val();
                                    var dashboard_loc = $('#dashboard_loc').val();
                                    var dashboard_dept = $('#dashboard_dept').val();
                                    var dashboard_month = $('#dashboard_month').val();
                                    var dashboard_risktype = $('#dashboard_risktype').val();
                                    var dashboard_insstatus = $('#dashboard_insstatus').val();
                                    var dashboardriskrating = $('#dashboardriskrating').val();
                                    var dashboard_is_closed = $('#dashboard_is_closed').val();
                                    var dashboard_start_date = $('#dashboard_start_date').val();
                                    var dashboard_end_date = $('#dashboard_end_date').val();


                                    $(".dt-button").removeClass('processing');
                                    $('body').click();
                                    window.location.href =
                                        "{{ admin_url('monthly_inspection/export/excel') }}" +
                                        '?insp_cat_id=' + cat_id +
                                        '&cont_company=' + cont_company +
                                        '&cont_location=' + cont_location +
                                        '&cont_unit=' + cont_unit +
                                        '&cont_dept=' + cont_dept +
                                        '&insp_project_id=' + project_id +
                                        '&reviewer_id=' + reviewer_id +
                                        '&verifier_id=' + verifier_id +
                                        '&approver_id=' + approver_id +
                                        '&start_date=' + start_date +
                                        '&end_date=' + end_date +

                                        // Dashboard
                                        '&dashboard_unit=' + dashboard_unit +
                                        '&dashboard_comp=' + dashboard_comp +
                                        '&dashboard_loc=' + dashboard_loc +
                                        '&dashboard_dept=' + dashboard_dept +
                                        '&dashboard_start_date=' + dashboard_start_date +
                                        '&dashboard_end_date=' + dashboard_end_date +
                                        '&dashboard_is_closed=' + dashboard_is_closed +
                                        '&Month=' + Month +
                                        '&insp_app_status=' + notifystatus +
                                        '&main_status=' + main_status +
                                        '&search=' + searchvalue ;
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
                $('#start_date').val('');
                $('#end_date').val('');
                $('#dashboard_status').val('');
                $('#dashboard_app_status').val('');
                $('#dashboard_is_closed').val('');
                $('#dashboard_month').val('');
                $('#dashboard_insstatus').val('');
                setTimeout(function() {
                    table.draw();
                }, 150);
            });
        });
    </script>
@endpush
