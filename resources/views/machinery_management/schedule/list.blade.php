@extends('admin.layouts.layout')
@section('title', __('machinery.schedule_list'))
@section('pageurl', admin_url('machinary/schedule'))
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
                            <li class="breadcrumb-item" aria-current="page">{{ __('machinery.machinery_management') }}</li>
                            <li class="breadcrumb-item active" aria-current="page">{{ __('machinery.schedule_list') }} </li>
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
                                        <h5 class="card-title">{{ __('machinery.schedule_list') }}</h5>
                                    </div>
                                    <div class="ms-auto">
                                        <x-button-filter dataId="" class="search me-1"
                                            href=""></x-button-filter>
                                        @if (CheckUserPermission('add'))
                                            <x-button-add dataId="" class="add btn btn-primary"
                                                href="{{ admin_url('machinary/schedule/add') }}">{{ __('machinery.add_schedule') }}</x-button-add>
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
                                <div class="card-body">
                                    <div id="search" class="collapse">
                                        <form action="" id="formsearch">
                                            <div class="card-body">
                                                <div class="col-md-12">
                                                    <div class="row">
                                                        <div class="col-md-3">
                                                            <div class="form-group form-input ">
                                                                <label class="form-label">{{ __('machinery.machine_name') }}</label>
                                                                <select name="machine_name" id="machine_name"
                                                                    class=" form-control select2" style="width: 100%">
                                                                    <option value="">
                                                                        {{ __('machinery.select_machine_name') }}</option>
                                                                    @foreach ($MachineList as $machine)
                                                                        <option value="{{ encryptId($machine->id) }}">
                                                                            {{ $machine->machine_name }}</option>
                                                                    @endforeach
                                                                </select>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-3">
                                                            <div class="form-group form-input ">
                                                                <label class="form-label">{{ __('machinery.engineer_name') }}</label>
                                                                <select name="engineer_name" id="engineer_name"
                                                                    class=" form-control select2" style="width: 100%">
                                                                    <option value="">
                                                                        {{ __('common.select_emp') }}</option>
                                                                    @foreach ($EmployeeList as $emp)
                                                                        <option value="{{ encryptId($emp->user_id) }}">
                                                                            {{ $emp->emp_name }}</option>
                                                                    @endforeach
                                                                </select>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-3">
                                                            <div class="form-group form-input ">
                                                                <label class="form-label">{{ __('machinery.maintenance_type') }}</label>
                                                                <select name="maintenance_type" id="maintenance_type"
                                                                    class=" form-control select2" style="width: 100%">
                                                                    <option value="">
                                                                        {{ __('machinery.select_maintenance_type') }}</option>
                                                                    @foreach ($MantenacetypeList as $type)
                                                                        <option value="{{ encryptId($type->id) }}">
                                                                            {{ $type->maintenance_type }}</option>
                                                                    @endforeach
                                                                </select>
                                                            </div>
                                                        </div>
                                                         <div class="col-md-3 form-input">
                                                                <label
                                                                    class="form-label">{{ __('machinery.maintenance_date') }}</label>
                                                                <input type="text" name="maintanace_date" id="maintanace_date"
                                                                    class="form-control maintanace_date dates">
                                                            </div>

                                                            <div class="col-md-3 mt-3 form-input">
                                                                <label
                                                                    class="form-label">{{ __('common.start_date') }}</label>
                                                                <input type="text" name="start_date" id="start_date"
                                                                    class="form-control start_date dates">
                                                            </div>


                                                            <div class="col-md-3 mt-3 form-input">
                                                                <label
                                                                    class="form-label">{{ __('common.end_date') }}</label>
                                                                <input type="text" name="end_date" id="end_date"
                                                                    class="form-control end_date dates">
                                                            </div>

                                                            <div class="col-md-3 mt-3 form-input">
                                                                <label class="form-label">{{ __('common.status') }}</label>
                                                                <select name="status" id="status"
                                                                    class="form-control select2" style="width: 100%">
                                                                    <option value="">{{ __('common.select_status') }}</option>
                                                                    @foreach ($schedule_status as $stus)
                                                                        <option value="{{ encryptId($stus->status_id) }}">
                                                                            {{ $stus->status_text }}
                                                                        </option>
                                                                    @endforeach
                                                                </select>
                                                            </div>

                                                            @foreach ([
                                                                'reviewer' => $reviewerEmployees ?? collect(),
                                                                'verifier' => $verifierEmployees ?? collect(),
                                                                'approver' => $approverEmployees ?? collect(),
                                                            ] as $filterStage => $filterEmployees)
                                                                <div class="col-md-3 mt-3 form-input">
                                                                    <label class="form-label">{{ __('common.' . $filterStage) }}</label>
                                                                    <select name="{{ $filterStage }}_id" id="{{ $filterStage }}_id"
                                                                        class="form-control select2" style="width: 100%">
                                                                        <option value="">{{ __('common.select_' . $filterStage) }}</option>
                                                                        @foreach ($filterEmployees as $emp)
                                                                            <option value="{{ encryptId($emp->user_id) }}">{{ $emp->emp_name }}</option>
                                                                        @endforeach
                                                                    </select>
                                                                </div>
                                                            @endforeach

                                                            <div class="col-md-3 mt-3 mb-3 d-flex align-items-end gap-2">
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
                                                    <th>{{ __('machinery.schedule_id') }}</th>
                                                    <th>{{ __('machinery.machine_name') }}</th>
                                                    <th>{{ __('machinery.engineer_name') }}</th>
                                                    <th>{{ __('machinery.maintenance_date') }}</th>
                                                    <th>{{ __('machinery.maintenance_type') }}</th>
                                                    <th>{{ __('common.reviewer') }}</th>
                                                    <th>{{ __('machinery.reviewed_date_time') }}</th>
                                                    <th>{{ __('common.verifier') }}</th>
                                                    <th>{{ __('machinery.verified_date_time') }}</th>
                                                    <th>{{ __('common.approver') }}</th>
                                                    <th>{{ __('machinery.approved_date_time') }}</th>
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
            </div>
        </div>
    </div>
@stop
@push('script')
    <script type="text/javascript">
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
         $('#maintanace_date').datepicker({
            autoclose: true,
            format: 'dd-mm-yyyy',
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
                    url: "{{ admin_url('machinary/schedule') }}",
                    type: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    data: function(d) {
                        d.searchextra = $('#search_form').serializeArray();
                        d.machine_name = $('#machine_name').val();
                        d.engineer_name = $('#engineer_name').val();
                        d.maintenance_type = $('#maintenance_type').val();
                        d.maintanace_date = $('#maintanace_date').val();
                        d.start_date = $('#start_date').val();
                        d.end_date = $('#end_date').val();
                        d.status = $('#status').val();
                        d.reviewer_id = $('#reviewer_id').val();
                        d.verifier_id = $('#verifier_id').val();
                        d.approver_id = $('#approver_id').val();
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
                        searchable: true
                    },
                    {
                        data: 'schedule_un_id',
                        name: 'schedule_un_id'
                    },
                    {
                        data: 'machine_name',
                        name: 'machine_name'
                    }, {
                        data: 'engineer_name',
                        name: 'engineer_name'
                    },
                    {
                        data: 'maintenance_date',
                        name: 'maintenance_date'
                    },
                    {
                        data: 'maintenance_type',
                        name: 'maintenance_type'
                    },
                    {
                        data: 'reviewed_by',
                        name: 'reviewed_by'
                    },
                    {
                        data: 'review_datetime',
                        name: 'review_datetime'
                    },
                    {
                        data: 'verified_by',
                        name: 'verified_by'
                    },
                    {
                        data: 'verifier_datetime',
                        name: 'verifier_datetime'
                    },
                    {
                        data: 'approved_by',
                        name: 'approved_by'
                    },
                    {
                        data: 'approve_datetime',
                        name: 'approve_datetime'
                    },
                    {
                        data: 'status_text',
                        name: 'status_text'
                    },
                    {
                        data: 'created_date',
                        name: 'created_date'
                    },
                    {
                        data: 'action',
                        name: 'action',
                        orderable: false
                    }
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
                                    machine_name = $('#machine_name').val();
                                    engineer_name = $('#engineer_name').val();
                                    maintenance_type = $('#maintenance_type').val();
                                    maintanace_date = $('#maintanace_date').val();
                                    start_date = $('#start_date').val();
                                    end_date = $('#end_date').val();
                                    status = $('#status').val();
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

                                        "{{ admin_url('machinary/schedule/export/pdf') }}" +
                                        '?search=' + searchValue +
                                        '&machine_name=' + machine_name +
                                        '&engineer_name=' + engineer_name +
                                        '&maintenance_type=' + maintenance_type +
                                        '&maintanace_date=' + maintanace_date +
                                        '&start_date=' + start_date +
                                        '&end_date=' + end_date +
                                        '&status=' + status +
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
                                    machine_name = $('#machine_name').val();
                                    engineer_name = $('#engineer_name').val();
                                    maintenance_type = $('#maintenance_type').val();
                                    maintanace_date = $('#maintanace_date').val();
                                    start_date = $('#start_date').val();
                                    end_date = $('#end_date').val();
                                    status = $('#status').val();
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
                                        "{{ admin_url('machinary/schedule/export/excel') }}" +

                                        '?search=' + searchValue +
                                        '&machine_name=' + machine_name +
                                        '&engineer_name=' + engineer_name +
                                        '&maintenance_type=' + maintenance_type +
                                        '&maintanace_date=' + maintanace_date +
                                        '&start_date=' + start_date +
                                        '&end_date=' + end_date +
                                        '&status=' + status +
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