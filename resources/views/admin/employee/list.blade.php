@extends('admin.layouts.layout')
@section('title', 'Employee List')
@section('pageurl', admin_url('employee/list'))
@section('content')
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
                        <li class="breadcrumb-item" aria-current="page">{{ __('administration.administration') }}</li>
                        <li class="breadcrumb-item" aria-current="page">{{ __('administration.emp_manag') }}</li>
                        <li class="breadcrumb-item" aria-current="page">{{ __('administration.employee_list') }} </li>
                    </ol>
                </nav>
            </div>
        </div>
            <input type="hidden" class="" name="dashboard_comp" id="dashboard_comp" value="{{ $company }}">
            <input type="hidden" class="" name="dashboard_unit" id="dashboard_unit" value="{{ $unit }}">
            <input type="hidden" class="" name="dashboard_loc" id="dashboard_loc" value="{{ $location }}">
            <input type="hidden" class="" name="dashboard_department" id="dashboard_department"
                value="{{ $department }}">
            <input type="hidden" class="" name="dashboard_start_date" id="dashboard_start_date"
                value="{{ $start_date }}">
            <input type="hidden" class="" name="dashboard_end_date" id="dashboard_end_date"
                value="{{ $end_date }}">
        <!--end breadcrumb-->
        <div class="row">
            <div class="col-12">
                <div class="card mainCard">
                    <div class="card-body">
                        <div class="card-header">
                            <div class="d-lg-flex align-items-center gap-3">
                                <div class="position-relative">
                                    <h5 class="card-title">{{ __('administration.employee_list') }}</h5>
                                </div>
                                <div class="ms-auto">
                                     <x-button-filter dataId="" class="search me-1"
                                        href=""></x-button-filter>
                                     <x-button-add href="{{ admin_url('employee/add') }}" dataId=""
                                        class=""></x-button-add>
                                    <!-- <x-button-import href="{{ admin_url('employee/import') }}"></x-button-import> -->
                                </div>
                            </div>
                        </div>
                          <div id="search" class="collapse">
                    <form action="" id="formsearch">
                        <div class="card-body">
                            <div class="col-md-12">
                                <div class="row">
                                    {{-- <div class="col-md-3 mb-3 form-input">
                                        <label for="emp_id" class="form-label ">Employee ID</label>
                                        <input type="text" name="emp_id" id="emp_id" class="form-control"
                                            placeholder="Employee ID">
                                    </div>
                                    <div class="col-md-3 mb-3 form-input">
                                        <label for="emp_name" class="form-label ">Employee Name</label>
                                        <input type="text" name="emp_name" id="emp_name" class="form-control"
                                            placeholder="Employee Name">
                                    </div> --}}
                                    <div class="col-md-3 mb-3 form-input">
                                        <label for="company_id" class="form-label ">{{ __('common.company_name') }}</label>
                                        <select name="company_id" id="company_id" class=" form-control select2"
                                            style="width: 100%">
                                            <option value="">{{ __('common.select_comp') }}</option>
                                            @foreach ($companyList as $companydata)
                                            <option value="{{ encryptId($companydata->id) }}">
                                                {{ $companydata->company_name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-md-3 mb-3 form-input">
                                        <label for="location_id" class="form-label ">{{ __('common.loc_name') }}</label>
                                        <select name="location_id" id="location_id" class=" form-control select2"
                                            style="width: 100%">
                                            <option value="">{{ __('common.select_loc') }}</option>
                                        </select>
                                    </div>
                                    <div class="col-md-3 mb-3 form-input">
                                        <label for="unit_id" class="form-label ">{{ __('common.unit_name') }}</label>
                                        <select name="unit_id" id="unit_id" class=" form-control select2"
                                            style="width: 100%">
                                            <option value="">{{ __('common.select_unit') }}</option>
                                        </select>
                                    </div>
                                    <div class="col-md-3 mb-3 form-input">
                                        <label for="department_id" class="form-label ">{{ __('common.dept_name') }}</label>
                                        <select name="department_id" id="department_id"
                                            class=" form-control select2" style="width: 100%">
                                            <option value="">{{ __('common.select_dept') }}</option>
                                        </select>
                                    </div>
                                    <div class="col-md-3 mb-3 form-input">
                                                <label for="project_id" class="form-label ">{{ __('common.project_name') }}</label>
                                                <select name="project_id" id="project_id" class=" form-control select2"
                                                    style="width: 100%">
                                                    <option value="">{{ __('common.select_proj') }}</option>
                                                    @foreach ($projectList as $project)
                                                    <option value="{{ encryptId($project->id) }}">
                                                        {{ $project->project_name }}
                                                    </option>
                                                    @endforeach
                                                </select>
                                            </div>
                                    <div class="col-md-3 mb-3 form-input">
                                            <label class="form-label">{{ __('common.user_role') }}</label>
                                            <select name="role" id="role"
                                                class=" form-control select2" style="width: 100%">
                                                <option value="">{{ __('common.select_role') }}</option>
                                                @foreach ($roleList as $role)
                                                <option value="{{ encryptId($role->id) }}">
                                                    {{ $role->role_name }}</option>
                                                @endforeach
                                            </select>
                                    </div>
                                    <div class="col-md-3 mb-3 form-input">
                                        <label class="form-label">{{ __('common.des_name') }} </label>
                                        <select name="designation" id="designation"
                                            class=" form-control select2" style="width: 100%">
                                            <option value="">{{ __('common.select_des') }}</option>
                                            @foreach ($designationList as $Designation)
                                            <option value="{{ encryptId($Designation->id) }}">
                                                {{ $Designation->designation_name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-md-3 mb-3 form-input">
                                        <div class="form-group form-input">
                                            <label class="form-label">{{ __('common.start_date') }}</label>
                                            <input type="date" name="start_date" id="start_date"  class="form-control start_date dates">
                                        </div>
                                    </div>
                                    <div class="col-md-3 mb-3 form-input">
                                        <div class="form-group form-input">
                                            <label class="form-label">{{ __('common.end_date') }}</label>
                                            <input type="date" name="end_date" id="end_date" class="form-control end_date dates">
                                        </div>
                                    </div>
                                    {{-- <div class="col-md-3 mb-3 form-input">
                                        <label class="form-label require">{{ __('common.des_name') }} </label>
                                        <select name="designation" id="designation"
                                            class=" form-control select2" style="width: 100%">
                                            <option value="">Select Designation </option>
                                            @foreach ($designationList as $Designation)
                                            <option value="{{ encryptId($Designation->id) }}">
                                                {{ $Designation->designation_name }}</option>
                                            @endforeach
                                        </select>
                                </div> --}}
                                    {{-- value="{{ getsequence('company') }} --}}
                                    <div class="col-md-3 mb-3 form-input">
                                        <label for="status" class="form-label ">{{ __('common.status') }}</label>
                                        <select name="status" id="status" style="width: 100%"
                                            class="form-control select2">
                                            <option value="">{{ __('common.select_status') }}</option>
                                            <option value="{{ encryptId(1) }}">{{ __('common.pending') }}</option>
                                            <option value="{{ encryptId(2) }}">{{ __('common.active') }}</option>
                                            <option value="{{ encryptId(3) }}">{{ __('common.deactive') }}</option>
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
                        <hr />
                        <div class="table-responsive">
                            <table id="datatable-list"
                                class="table primary-table-bordered table-bordered table-striped display responsive nowrap w-100 mt-2 datatable-list">
                                <thead class="thead-primary">
                                    <tr>
                                        <th>{{ __('common.sno') }}</th>
                                        <th>{{ __('common.emp_id') }}</th>
                                        <th>{{ __('common.emp_name') }}</th>
                                        <th>{{ __('common.company_name') }}</th>
                                        <th>{{ __('common.loc_name') }}</th>
                                        <th>{{ __('common.unit_name') }}</th>
                                        <th>{{ __('common.dept_name') }}</th>
                                        <th>{{ __('common.proj_name') }}</th>
                                        <th>{{ __('common.user_role') }}</th>
                                        <th>{{ __('common.des_name') }}</th>
                                        <th>{{ __('common.status') }}</th>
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
    <div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content bg-light modal-lg-custom">
                <div class="modal-header btn-primary">
                    <h5 class="modal-title" id="exampleModalLabel">{{ __('administration.activedeactive_emp') }}</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="regForm" action="{{ admin_url('employee/password') }}" method="POST">
                        @csrf
                        <input type="hidden" name="id" id="model_emp_id_hidden" value="">
                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <div class="form-group">
                                    <label class="form-label" for="emp_id">{{ __('common.emp_id') }}</label>
                                    <input type="text" name="emp_id" id="model_emp_id" class="form-control" value=""
                                        readonly>
                                </div>
                            </div>
                            <div class="col-md-4 mb-3">
                                <div class="form-group">
                                    <label class="form-label" for="emp_name">{{ __('common.emp_name') }}</label>
                                    <input type="text" name="emp_name" id="model_emp_name" class="form-control"
                                        readonly>
                                </div>
                            </div>
                            <div class="col-md-4 mb-3">
                                <div class="form-group">
                                    <label class="form-label" for="emp_type">{{ __('administration.emp_type') }}</label>
                                    <input type="text" name="emp_type" id="model_emp_type" class="form-control"
                                        readonly>
                                </div>
                            </div>
                            <div class="col-md-4 mb-3">
                                <div class="form-group">
                                    <label class="form-label" for="designation">{{ __('common.des_name') }}</label>
                                    <input type="text" name="designation" id="model_designation" class="form-control"
                                        readonly>
                                </div>
                            </div>
                            <div class="col-md-4 mb-3">
                                <div class="form-group">
                                    <label class="form-label" for="status">{{ __('common.status') }}</label>
                                    <button type="button" id="model_status_button" class="btn form-control"
                                        style=" border-radius: 7px;"> {{ __('common.status') }}</button>
                                </div>
                            </div>
                        </div>
                        <div id="passwordFields" class="row d-none">
                            <div class="col-md-6 mb-3">
                                <div class="form-group">
                                    <label for="password">{{ __('administration.new_password') }}</label>
                                    <input type="password" name="password" id="password" class="form-control" required>
                                </div>
                            </div>
                            <div class="col-md-6 mb-3">
                                <div class="form-group">
                                    <label for="confirm_password">{{ __('administration.confirm_new_password') }}</label>
                                    <input type="password" name="confirm_password" id="confirm_password"
                                        class="form-control" required>
                                </div>
                            </div>
                            <div class="col-md-4 d-flex justify-content-left">
                                <button type="submit"
                                    style="border-radius: 7px;" name="action"
                                    value="change_password" class="btn btn-primary">{{ __('common.submit') }}</button>
                            </div>
                        </div>
                        <div class="d-flex justify-content-left col-md-4 gap-2 mx-auto">
                            <button type="submit" style="border-radius: 7px; font-size: 14px;" name="action" value="activate"
                                id="activate" class="btn btn-success custom-button">
                              {{__('administration.activate_emp')}}
                            </button>
                            <button type="submit" style="border-radius: 7px; padding: 3px 6px; font-size: 14px;" name="action" value="deactivate"
                                id="deactivate" class="btn btn-danger custom-button">
                               {{__('administration.deactivate_emp')}}
                            </button>
                            <button type="submit" style="border-radius: 7px; padding: 3px 6px; font-size: 14px;" name="action" value="password"
                                id="changePasswordButton" class="btn btn-warning custom-button">
                               {{__('common.change_passw')}}
                            </button>
                        </div>
                        @if ($errors->any())
                        <div class="alert alert-danger mt-3">
                            <ul>
                                @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                        @endif
                    </form>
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
       $(document).on('change', '#company_id', function() {
            var companyId = $(this).val();
            if (companyId) {
                $.ajax({
                    url: "{{ admin_url('location/ajax-list') }}/" + companyId + "/0",
                    type: 'GET',
                    dataType: 'json',
                    success: function(data) {
                        $('#location_id').empty().append('<option value="">{{ __('common.select_loc') }}</option>');
                        $.each(data, function(key, value) {
                            $('#location_id').append('<option value="' + value.id + '">' + value
                                .name + '</option>');
                        });
                        $('#location_id').trigger('change.');
                    },
                    error: function(xhr) {
                        alert(__('common.er_fet_loc'));
                    }
                });
            } else {
                $('#location_id').empty().append('<option value="">{{ __('common.select_loc') }}</option>');
                $('#location_id').trigger('change.');
            }
        });
        $(document).on('change', '#location_id', function() {
            var locationId = $(this).val();
            if (locationId) {
                $.ajax({
                    url: "{{ admin_url('unit/ajax-list') }}/" + locationId + "/0",
                    type: 'GET',
                    dataType: 'json',
                    success: function(data) {
                        $('#unit_id').empty().append('<option value="">{{ __('common.select_unit') }}</option>');
                        $.each(data, function(key, value) {
                            $('#unit_id').append('<option value="' + value.id + '">' + value
                                .name + '</option>');
                        });
                        $('#unit_id').trigger('change.');
                    },
                    error: function(xhr) {
                        alert(__('common.er_fet_unit'));
                    }
                });
            } else {
                $('#unit_id').empty().append('<option value="">{{ __('common.select_unit') }}</option>');
                $('#unit_id').trigger('change.');
            }
        });
        $(document).on('change', '#unit_id', function () {
            var unitId = $(this).val();
            if (unitId) {
                $.ajax({
                    url: "{{ admin_url('department/ajax-list') }}/" + unitId + "/0",
                    type: 'GET',
                    dataType: 'json',
                    success: function (data) {
                        $('#department_id').empty().append('<option value="">{{ __('common.select_dept') }}</option>');
                        $.each(data, function (index, department) {
                            $('#department_id').append(
                                '<option value="' + department.id + '">' + department.name + '</option>'
                            );
                        });
                        $('#department_id').trigger('change');
                    },
                    error: function (xhr, status, error) {
                        console.error(__('common.er_fet_dep'), status, error);
                        alert(__('common.er_fet_dep'));
                    },
                });
            } else {
                $('#department_id').empty().append('<option value="">{{ __('common.select_dept') }}</option>');
                $('#department_id').trigger('change');
            }
        });
    function initializeDataTable(stateSave) {
        var tableID = '#datatable-list';
        if ($.fn.DataTable.isDataTable(tableID)) {
            $(tableID).DataTable().destroy();
        }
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
                    url: "{{ admin_url('employee/list') }}",
                    type: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]')
                            .attr('content')
                    },
                    data: function(d) {
                        // d.emp_id = $('#emp_id').val();
                        // d.emp_name = $('#emp_name').val();
                        d.company = $('#company_id').val();
                        d.project = $('#project_id').val();
                        d.location = $('#location_id').val();
                        d.unit = $('#unit_id').val();
                        d.department= $('#department_id').val();
                        d.status = $('#status').val();
                        d.role = $('#role').val();
                        d.designation = $('#designation').val();
                        d.start_date = $('#start_date').val();
                        d.end_date = $('#end_date').val();
                        d.dashboard_comp = $('#dashboard_comp').val();
                        d.dashboard_unit = $('#dashboard_unit').val();
                        d.dashboard_loc = $('#dashboard_loc').val();
                        d.dashboard_department = $('#dashboard_department').val();
                        d.dashboard_start_date = $('#dashboard_start_date').val();
                        d.dashboard_end_date = $('#dashboard_end_date').val();
                    }
                },
                columns: [{
                        data: 'DT_RowIndex',
                        orderable: false,
                        searchable: false
                    },
                    {
                        data: 'emp_id',
                        name: 'emp_id'
                    },
                    {
                        data: 'emp_name',
                        name: 'emp_name'
                    },
                    {
                        data: 'company_name',
                        name: 'company_name'
                    },
                    {
                        data: 'location_name',
                        name: 'location_name'
                    },
                    {
                        data: 'unit_name',
                        name: 'unit_name'
                    },
                    {
                        data: 'department_name',
                        name: 'department_name'
                    },
                    {
                        data: 'project_name',
                        name: 'project_name'
                    },
                    {
                        data: 'role_name',
                        name: 'role_name'
                    },
                    {
                        data: 'designation_name',
                        name: 'designation_name'
                    },
                    {
                        data: 'status',
                        name: 'status'
                    },
                    {
                        data: 'created_at',
                        name: 'created_at'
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
                                    // emp_id = $('#emp_id').val();
                                    // emp_name = $('#emp_name').val();
                                    company_id = $('#company_id').val();
                                    project_id = $('#project_id').val();
                                    location_id = $('#location_id').val();
                                    unit_id = $('#unit_id').val();
                                    department = $('#department_id').val();
                                    status = $('#status').val();
                                    role = $('#role').val();
                                    designation = $('#designation').val();
                                    start_date = $('#start_date').val();
                                    end_date = $('#end_date').val();
                                     dashboard_comp = $('#dashboard_comp').val();
                                    dashboard_unit = $('#dashboard_unit').val();
                                    dashboard_loc = $('#dashboard_loc').val();
                                    dashboard_department = $('#dashboard_department').val();
                                    dashboard_start_date = $('#dashboard_start_date').val();
                                    dashboard_end_date = $('#dashboard_end_date').val();
                                    $(".dt-button").removeClass('processing');
                                    $('body').click();
                                    window.location.href =
                                        "{{ admin_url('employee/export/pdf') }}" +
                                        '?search=' + searchValue +
                                        // '&emp_id=' + emp_id +
                                        // '&emp_name=' + emp_name +
                                        '&company=' + company_id +
                                        '&project=' + project_id +
                                        '&location=' + location_id +
                                        '&unit=' + unit_id +
                                        '&department=' + department+
                                        '&role=' + role+
                                        '&designation=' + designation+
                                        '&start_date=' + start_date +
                                        '&end_date=' + end_date +
                                        '&status=' + status+
                                        '&dashboard_comp=' + dashboard_comp +
                                        '&dashboard_unit=' + dashboard_unit +
                                        '&dashboard_loc=' + dashboard_loc +
                                        '&dashboard_department=' + dashboard_department +
                                        '&dashboard_start_date=' + dashboard_start_date +
                                        '&dashboard_end_date=' + dashboard_end_date;
                                }
                            },
                            {
                                extend: 'excel',
                                text: '{{ __('common.excel') }}',
                                action: function(e, dt, button, config) {
                                    var searchValue = $('#datatable-list_filter input').val();
                                    // emp_id = $('#emp_id').val();
                                    // emp_name = $('#emp_name').val();
                                    company_id = $('#company_id').val();
                                    project_id = $('#project_id').val();
                                    location_id = $('#location_id').val();
                                    unit_id = $('#unit_id').val();
                                    department = $('#department_id').val();
                                    status = $('#status').val();
                                    role = $('#role').val();
                                    designation = $('#designation').val();
                                    start_date = $('#start_date').val();
                                    end_date = $('#end_date').val();
                                     dashboard_comp = $('#dashboard_comp').val();
                                    dashboard_unit = $('#dashboard_unit').val();
                                    dashboard_loc = $('#dashboard_loc').val();
                                    dashboard_department = $('#dashboard_department').val();
                                    dashboard_start_date = $('#dashboard_start_date').val();
                                    dashboard_end_date = $('#dashboard_end_date').val();
                                    $(".dt-button").removeClass('processing');
                                    $('body').click();
                                    window.location.href =
                                        "{{ admin_url('employee/export/excel') }}" +
                                        '?search=' + searchValue +
                                        // '&emp_id=' + emp_id +
                                        // '&emp_name=' + emp_name +
                                        '&company=' + company_id +
                                        '&project=' + project_id +
                                        '&location=' + location_id +
                                        '&unit=' + unit_id +
                                        '&department=' + department+
                                        '&role=' + role+
                                        '&designation=' + designation+
                                        '&start_date=' + start_date +
                                        '&end_date=' + end_date +
                                        '&status=' + status+
                                        '&dashboard_comp=' + dashboard_comp +
                                        '&dashboard_unit=' + dashboard_unit +
                                        '&dashboard_loc=' + dashboard_loc +
                                        '&dashboard_department=' + dashboard_department +
                                        '&dashboard_start_date=' + dashboard_start_date +
                                        '&dashboard_end_date=' + dashboard_end_date;
                                }
                            }
                        ]
                    },
                    {
                        "extend": 'pageLength',
                        "text": '{{ __('common.show') }} 10 {{ __('common.records') }}'
                    }
                ]
            });
            table.on('length.dt', function(e, settings, len) {
                var text = '{{ __('common.show') }} ' + len + ' {{ __('common.records') }}';
                $('.buttons-page-length').find('span').text(text);
            });
            $(document).on('click', '#searchform', function() {
                console.log('test');
                table.draw();
            });
         $(document).on('click', '#resetform', function() {
            $('#formsearch .select2').val('');
            $('#formsearch .select2').trigger('change');
            $('#formsearch .dates').val('');
            $('#formsearch .dates').trigger('change');
            setTimeout(function() {
                table.draw();
            }, 150);
        });
        $(document).on('click', '.emplStatus', function(e) {
            e.preventDefault();
            var url = $(this).attr('href');
            var employeeId = url.split('/').pop();
            $.ajax({
                url: '{{admin_url('employee/getEmployee')}}',
                method: 'post',
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                data: {
                    id: employeeId,
                },
                success: function(response) {
                    $('#model_emp_id').val(response.emp_id);
                    $('#model_emp_name').val(response.emp_name);
                    $('#model_emp_type').val(response.employee_type);
                    $('#model_designation').val(response.designation);
                    $('#model_emp_id_hidden').val(response.emp_id);
                    var statusButton = $('#model_status_button');
                    if (response.status == 1) {
                        statusButton.text("{{ __('common.pending') }}").removeClass('btn-success btn-danger').addClass('btn-warning');
                        $('#regForm button[name="action"][value="activate"]').removeClass('d-none');
                        $('#regForm button[name="action"][value="deactivate"]').addClass('d-none');
                        $('#changePasswordButton').addClass('d-none');
                    } else if (response.status == 2) {
                        statusButton.text("{{ __('administration.activated') }}").removeClass('btn-warning btn-danger').addClass('btn-success');
                        $('#regForm button[name="action"][value="activate"]').addClass('d-none');
                        $('#regForm button[name="action"][value="deactivate"]').removeClass('d-none');
                        $('#changePasswordButton').removeClass('d-none');
                    } else if (response.status == 3) {
                        statusButton.text("{{ __('administration.deactivated') }}").removeClass('btn-warning btn-success').addClass('btn-danger');
                        $('#regForm button[name="action"][value="activate"]').removeClass('d-none');
                        $('#regForm button[name="action"][value="deactivate"]').addClass('d-none');
                        $('#changePasswordButton').addClass('d-none');
                    }
                    $('#exampleModal').modal('show');
                },
                error: function() {
                    alert('Error loading data.');
                }
            });
        });
         $(function() {
                $('#changePasswordButton').on('click', function(event) {
                    event.preventDefault();
                    $('#passwordFields').toggleClass('d-none');
                    if ($('#passwordFields').hasClass('d-none')) {
                        $(this).text('Change Password');
                    } else {
                        $(this).text('Hide Password Fields');
                    }
                });
                $('#regForm').validate({
                    rules: {
                        password: {
                            required: function() {
                                return $('#passwordFields').is(':visible');
                            },
                            minlength: 6,
                        },
                        confirm_password: {
                            required: function() {
                                return $('#passwordFields').is(':visible');
                            },
                            equalTo: "#password"
                        }
                    },
                    messages: {
                        password: {
                            required: "{{ __('administration.password_req') }}",
                            minlength: "{{ __('administration.password_must_6char') }}"
                        },
                        confirm_password: {
                            required: "{{ __('administration.conf_password_req') }}",
                            equalTo: "{{ __('administration.password_not_match') }}"
                        }
                    },
                    errorElement: 'span',
                    errorPlacement: function(error, element) {
                        error.addClass('invalid-feedback');
                        element.closest('.form-group').append(error);
                    },
                    highlight: function(element, errorClass) {
                        $(element).addClass('is-invalid');
                    },
                    unhighlight: function(element, errorClass) {
                        $(element).removeClass('is-invalid');
                    },
                    onkeyup: false,
                    onfocusout: function(element) {
                        $(element).valid();
                    },
                    submitHandler: function(form, event) {
                        let action = $(document.activeElement).attr('value');
                        if (action === 'change_password') {
                            if (!$('#passwordFields').is(':visible')) {
                                event.preventDefault();
                                return;
                            }
                        }
                        form.submit();
                    }
                });
            });
        $(document).on('click', '#activate', function(e) {
            e.preventDefault();
            var title = '{{ __('administration.do_you_want_active_emp') }}';
            var text = '{{ __('common.yes') }}';
            var btncolor = '#dc3545';
            Swal.fire({
                title: title,
                icon: 'warning',
                showDenyButton: false,
                showCancelButton: true,
                confirmButtonText: text,
                confirmButtonColor: btncolor,
                denyButtonColor: '#28a745',
                customClass: {
                    confirmButton: 'btn-skew',
                    cancelButton: 'btn-skew'
                },
            }).then((result) => {
                if (result.value) {
                    var id = $('#model_emp_id').val();
                    var login_id = $('#model_emp_name').val();
                    $.ajax({
                        url: "{{ url('employee/activate') }}",
                        type: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        },
                        data: {
                            id: id,
                            login_id: login_id
                        },
                        success: function(response) {
                            console.log(response);
                            const Toast = Swal.mixin({
                                toast: true,
                                position: 'top-right',
                                showConfirmButton: false,
                                timer: 3000,
                                timerProgressBar: true,
                                didOpen: (toast) => {
                                    toast.addEventListener('mouseenter', Swal.stopTimer);
                                    toast.addEventListener('mouseleave', Swal.resumeTimer);
                                }
                            });
                            Toast.fire({
                                icon: 'success',
                                title: response.msg
                            });
                            location.reload();
                            table.draw();
                        },
                        error: function(data) {
                            let msg = "{{ __('common.something_went_wrong') }}";
                            if (data.responseJSON && data.responseJSON.msg) {
                                msg = data.responseJSON.msg;
                            }
                            Swal.fire({
                                    icon: "error",
                                    title: "Error",
                                    text: msg
                                });
                        }
                    });
                } else if (result.isDenied) {
                    Swal.fire(__('common.something_went_wrong'), '', 'info');
                }
            });
        });
        $(document).on('click', '#deactivate', function(e) {
            e.preventDefault();
            var title = '{{ __('administration.do_you_want_deactive_emp') }}';
            var text = '{{ __('common.yes') }}';
            var btncolor = '#dc3545';
            Swal.fire({
                title: title,
                icon: 'warning',
                showDenyButton: false,
                showCancelButton: true,
                confirmButtonText: text,
                confirmButtonColor: btncolor,
                denyButtonColor: '#28a745',
                customClass: {
                    confirmButton: 'btn-skew',
                    cancelButton: 'btn-skew'
                },
            }).then((result) => {
                if (result.value) {
                    var id = $('#model_emp_id').val();
                    var login_id = $('#model_emp_name').val();
                    $.ajax({
                        url: "{{ url('employee/Deactivate') }}",
                        type: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        },
                        data: {
                            id: id,
                            login_id: login_id
                        },
                        success: function(response) {
                            const Toast = Swal.mixin({
                                toast: true,
                                position: 'top-right',
                                showConfirmButton: false,
                                timer: 3000,
                                timerProgressBar: true,
                                didOpen: (toast) => {
                                    toast.addEventListener('mouseenter', Swal.stopTimer);
                                    toast.addEventListener('mouseleave', Swal.resumeTimer);
                                }
                            });
                            Toast.fire({
                                icon: 'success',
                                title: response.msg
                            });
                            location.reload();
                            table.draw();
                        },
                        error: function(data) {
                            if (data.status === 406 && data.responseJSON.msg === 'module_exits') {
                                Swal.fire({
                                    icon: 'error',
                                    title: 'Error',
                                    text: '{{ __('administration.emp_activation_fail') }}',
                                });
                            } else {
                                $.notify(data.responseJSON.msg, "error");
                            }
                        }
                    });
                } else if (result.isDenied) {
                    Swal.fire(__('common.something_went_wrong'), '', 'info');
                }
            });
        });
    }
    $(document).ready(function() {
        var savedState = localStorage.getItem('saveStateCheckbox') === 'true';
        $('#saveStateCheckbox').prop('checked', savedState);
        initializeDataTable(savedState);
        $('#saveStateCheckbox').on('change', function() {
            var isChecked = $(this).is(':checked');
            localStorage.setItem('saveStateCheckbox', isChecked);
            if (!isChecked) {
                localStorage.removeItem('DataTables_');
            }
            initializeDataTable(isChecked);
        });
    });
</script>
@endpush
