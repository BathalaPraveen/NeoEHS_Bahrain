@extends('admin.layouts.layout')
@section('title', 'Assignee List')
@section('pageurl', admin_url('trng/visitor/assignview'))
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
                        <li class="breadcrumb-item" aria-current="page">Training Management</li>
                        <li class="breadcrumb-item" aria-current="page">Visitor Induction</li>
                        <li class="breadcrumb-item active" aria-current="page">Assignee List</li>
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
                                <h5 class="card-title">Assignee List</h5>
                            </div>
                            <div class="ms-auto">
                                <x-button-back href="{{ admin_url('trng/visitor/list') }}"></x-button-back>
                            </div>
                        </div>
                    </div>
                    <input type="hidden" name="visitor_id" id="visitor_id" value="{{$visitor_id}}">

                    <div class="card-body">


                        <div class="table-responsive">
                            <table id="datatable-list"
                                class="table primary-table-bordered table-bordered table-striped display responsive nowrap w-100 mt-2 datatable-list">
                                <thead class="thead-primary">
                                    <tr>
                                        <th>{{ __('common.sno') }}</th>
                                        <th>Induction ID</th>
                                        <th>Visitor Name</th>
                                        <th>Signature Uploaded</th>
                                        <th>PPE</th>
                                        <th>Allowed / Not Allowed</th>
                                        <th>Remarks</th>
                                        <th>{{ __('common.created_date') }}</th>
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
                ajax: "{{ admin_url('trng/visitor/assignview/' . $visitor_id) }}",
                type: 'POST',
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]')
                        .attr('content')
                },
                data: function(d) {
                    
                    d.dashboard_comp = $('#dashboard_comp').val();
                    d.dashboard_unit = $('#dashboard_unit').val();
                    d.dashboard_loc = $('#dashboard_loc').val();
                    d.dashboard_dept = $('#dashboard_dept').val();
                    d.dashboard_month = $('#dashboard_month').val();
                    d.visitor_id = $('#visitor_id').val();
                 

                    // dashboard filters
                    d.dashboard_obsstatus = "{{ request('dashboard_obsstatus') }}";
                    d.dashboard_month = "{{ request('dashboard_month') }}";
                    d.company_id = "{{ request('company_id') }}";
                    d.location_id = "{{ request('location_id') }}";
                    d.unit_id = "{{ request('unit_id') }}";
                    d.department_id = "{{ request('department_id') }}";

                }
            },
            columns: [{
                    data: 'DT_RowIndex',
                    orderable: false,
                    searchable: true,
                },
                {
                    data: 'vst_uni_id',
                    name: 'vst_uni_id',
                },
                {
                    data: 'name',
                    name: 'name',
                },
                {
                    data: 'vst_image',
                    name: 'vst_image',
                },
                {
                    data: 'ppe',
                    name: 'ppe',
                },
                {
                    data: 'is_allowed',
                    name: 'is_allowed',
                },

                {
                    data: 'remarks',
                    name: 'remarks',
                },
                {
                    data: 'created_at',
                    name: 'created_at',
                }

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
                               
                                dashboard_comp = $('#dashboard_comp').val();
                                dashboard_unit = $('#dashboard_unit').val();
                                dashboard_loc = $('#dashboard_loc').val();
                                dashboard_dept = $('#dashboard_dept').val();
                                dashboard_month = $('#dashboard_month').val();
                                dashboard_risktype = $('#dashboard_risktype').val();
                                dashboard_obsstatus = $('#dashboard_obsstatus').val();
                                visitor_id = $('#visitor_id').val();





                                $(".dt-button").removeClass('processing');
                                $('body').click();
                                window.location.href =
                                    "{{ admin_url('trng/visitor/uniqueassignee/export/pdf') }}" +
                                    '?search=' + searchValue +
                                   
                                    '&visitor_id=' + visitor_id +
                                    '&dashboard_unit=' + dashboard_unit +
                                    '&dashboard_loc=' + dashboard_loc +
                                    '&dashboard_dept=' + dashboard_dept +
                                    '&dashboard_risktype=' + dashboard_risktype +
                                    '&dashboard_obsstatus=' + dashboard_obsstatus +
                                    '&dashboard_month=' + dashboard_month +
                                    '&dashboard_obsstatus=' + dashboard_obsstatus;

                            }
                        },
                        {
                            extend: 'excel',
                            text: "{{ __('common.excel') }}",
                            action: function(e, dt, button, config) {
                                var searchValue = $('#datatable-list_filter input').val();
                               

                                visitor_id = $('#visitor_id').val();
                                dashboard_unit = $('#dashboard_unit').val();
                                dashboard_loc = $('#dashboard_loc').val();
                                dashboard_dept = $('#dashboard_dept').val();
                                dashboard_month = $('#dashboard_month').val();
                                dashboard_risktype = $('#dashboard_risktype').val();
                                dashboard_obsstatus = "{{ request('dashboard_obsstatus') }}";
                                dashboard_month = "{{ request('dashboard_month') }}";



                                $(".dt-button").removeClass('processing');
                                $('body').click();
                                window.location.href =
                                    "{{ admin_url('trng/visitor/uniqueassignee/export/excel') }}" +
                                    '?search=' + searchValue +
                                    '&visitor_id=' + visitor_id +
                                    '&dashboard_unit=' + dashboard_unit +
                                    '&dashboard_loc=' + dashboard_loc +
                                    '&dashboard_dept=' + dashboard_dept +
                                    '&dashboard_month=' + dashboard_month +
                                    '&dashboard_risktype=' + dashboard_risktype +
                                    '&dashboard_month=' + dashboard_month +

                                    '&dashboard_obsstatus=' + dashboard_obsstatus;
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
            $('#formsearch .select2').trigger('change');
            setTimeout(function() {
                table.draw();
            }, 150);
        });

    });
</script>
@endpush