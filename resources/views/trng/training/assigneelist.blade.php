@extends('admin.layouts.layout')
@section('title', __('training.assignee_list'))
@section('pageurl', admin_url('trng/training/assigneelist'))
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
                        <li class="breadcrumb-item" aria-current="page">{{ __('training.hse_training_management') }}</li>
                        <li class="breadcrumb-item active" aria-current="page">{{ __('training.assignee_list') }}</li>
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
                                <h5 class="card-title">{{ __('training.assignee_list') }}</h5>
                            </div>
                            <div class="ms-auto">
                                <x-button-back href="{{ admin_url('trng/training/list') }}"></x-button-back>
                            </div>
                        </div>
                    </div>
                    <div class="card-body">


                        <div class="table-responsive">
                            <table id="datatable-list"
                                class="table primary-table-bordered table-bordered table-striped display responsive nowrap w-100 mt-2 datatable-list">
                                <thead class="thead-primary">
                                    <tr>
                                        <th>{{ __('common.sno') }}</th>
                                        <th>{{ __('training.training_id') }}</th>
                                        <th>{{ __('training.employee_id') }}</th>
                                        <th>{{ __('training.employee_name') }}</th>
                                        <th>{{ __('training.unit') }}</th>
                                        <th>{{ __('training.designation') }}</th>
                                        <th>{{ __('training.attendance') }}</th>
                                        <th>{{ __('common.created_at') }}</th>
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

<div class="modal fade" id="assessmentModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered modal-md">
        <div class="modal-content" id="assessmentModalContent"></div>
    </div>
</div>


<div class="modal fade" id="feedbackModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered modal-md">
        <div class="modal-content" id="feedbackModalContent"></div>
    </div>
</div>




@stop
@push('script')
<script type="text/javascript">
    $(document).ready(function() {
        var firstTh = $('.datatable-list thead th:first');
        firstTh.removeClass('sorting_asc');
    });

   

    $(function() {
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
                ajax: "{{ admin_url('trng/training/assigneelist') }}",
                type: 'POST',
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]')
                        .attr('content')
                },
                data: function(d) {
                     d.dashboard_comp = "{{ request('company_id') }}";
                    d.dashboard_loc = "{{ request('location_id') }}";
                    d.dashboard_unit = "{{ request('unit_id') }}";
                    d.dashboard_dept = "{{ request('department_id') }}";
                    d.dashboard_start_date = "{{ request('dashboard_start_date') }}";
                    d.dashboard_end_date = "{{ request('dashboard_end_date') }}"; 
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
                    data: 'emp_id',
                    name: 'emp_id',
                },
                {
                    data: 'emp_name',
                    name: 'emp_name',
                },
                {
                    data: 'unit_name',
                    name: 'unit_name',
                },
                {
                    data: 'design_name',
                    name: 'design_name',
                },
                {
                    data: 'attendence_status',
                    name: 'attendence_status',
                },

                {
                    data: 'created_at',
                    name: 'created_at',
                }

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
                                dashboard_comp = "{{ request('company_id') }}";
                                dashboard_loc = "{{ request('location_id') }}";
                                dashboard_unit = "{{ request('unit_id') }}";
                                dashboard_dept = "{{ request('department_id') }}";
                                dashboard_start_date = "{{ request('dashboard_start_date') }}";
                                dashboard_end_date = "{{ request('dashboard_end_date') }}";
                                                                draft = "{{ request('draft') }}";

                                                           

                                $(".dt-button").removeClass('processing');
                                $('body').click();
                                window.location.href =
                                    "{{ admin_url('trng/training/assignee/export/pdf') }}" +
                                    '?search=' + searchValue +
                                    '&dashboard_comp=' + dashboard_comp +
                                    '&dashboard_loc=' + dashboard_loc +
                                    '&dashboard_unit=' + dashboard_unit +
                                    '&dashboard_dept=' + dashboard_dept +
                                    '&dashboard_start_date=' + dashboard_start_date +
                                                                       '&draft=' + draft +

                                    '&dashboard_end_date=' + dashboard_end_date;
                                  
                                  

                            }
                        },
                        {
                            extend: 'excel',
                            text: "{{ __('common.excel') }}",
                            action: function(e, dt, button, config) {
                                var searchValue = $('#datatable-list_filter input').val();
                                 dashboard_comp = "{{ request('company_id') }}";
                                dashboard_loc = "{{ request('location_id') }}";
                                dashboard_unit = "{{ request('unit_id') }}";
                                dashboard_dept = "{{ request('department_id') }}";
                                dashboard_start_date = "{{ request('dashboard_start_date') }}";
                                dashboard_end_date = "{{ request('dashboard_end_date') }}";
                                                                draft = "{{ request('draft') }}";

                              
                              
                           
                                $(".dt-button").removeClass('processing');
                                $('body').click();
                                window.location.href =
                                    "{{ admin_url('trng/training/assignee/export/excel') }}" +
                                    '?search=' + searchValue +
                                       '&dashboard_comp=' + dashboard_comp +
                                    '&dashboard_loc=' + dashboard_loc +
                                    '&dashboard_unit=' + dashboard_unit +
                                    '&dashboard_dept=' + dashboard_dept +
                                                                       '&draft=' + draft +

                                    '&dashboard_start_date=' + dashboard_start_date +
                                    '&dashboard_end_date=' + dashboard_end_date;
                                   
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
</script>
@endpush