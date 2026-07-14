@extends('admin.layouts.layout')
@section('title', __('machinery.maintenance_report'))
@section('pageurl', admin_url('machinary/report'))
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
                            <li class="breadcrumb-item active" aria-current="page">{{ __('machinery.maintenance_report') }}</li>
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
                                        <h5 class="card-title">{{ __('machinery.maintenance_report_list') }}</h5>
                                    </div>
                                   
                                </div>
                            </div>
                            <hr />
                            <div class="card">
                                <div class="card-body">
                                  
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
                                                    <th>{{ __('machinery.spare_parts') }}</th>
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
                    url: "{{ admin_url('machinary/report') }}",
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
                        data: 'spare_parts',
                        name: 'spare_parts'
                    },
                    {
                        data: 'created_date',
                        name: 'created_date'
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
                                    machine_name = $('#machine_name').val();
                                    engineer_name = $('#engineer_name').val();
                                    maintenance_type = $('#maintenance_type').val();
                                    maintanace_date = $('#maintanace_date').val();
                                    start_date = $('#start_date').val();
                                    end_date = $('#end_date').val();
                                    status = $('#status').val();
                                    $(".dt-button").removeClass('processing');
                                    $('body').click();
                                    window.location.href =

                                        "{{ admin_url('machinary/report/export/pdf') }}" +
                                        '?search=' + searchValue +
                                        '&machine_name=' + machine_name +
                                        '&engineer_name=' + engineer_name +
                                        '&maintenance_type=' + maintenance_type +
                                        '&maintanace_date=' + maintanace_date +
                                        '&start_date=' + start_date +
                                        '&end_date=' + end_date +
                                        '&status=' + status;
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
                                    $(".dt-button").removeClass('processing');
                                    $('body').click();

                                    window.location.href =
                                        "{{ admin_url('machinary/report/export/excel') }}" +

                                        '?search=' + searchValue +
                                        '&machine_name=' + machine_name +
                                        '&engineer_name=' + engineer_name +
                                        '&maintenance_type=' + maintenance_type +
                                        '&maintanace_date=' + maintanace_date +
                                        '&start_date=' + start_date +
                                        '&end_date=' + end_date +
                                        '&status=' + status;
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

                setTimeout(function() {
                    table.draw();
                }, 150);
            });
            /* Delete Record */


            $(document).on('click', '.recordDelete3', function() {
                var id = $(this).data('id');
                var login_id = $(this).data('login_id');
                // First confirmation
                Swal.fire({
                    title: "{{ __('common.are_you_sure') }}",
                    text: "{{ __('machinery.want_to_delete_confirm_js') }}",
                    icon: "warning",
                    showCancelButton: true,
                    confirmButtonText: "{{ __('common.yes') }}",
                    cancelButtonText: "{{ __('common.no') }}"
                }).then((result) => {
                    if (result.isConfirmed) {
                        Swal.fire({
                            title: "{{ __('common.success') }}",
                            text: "{{ __('machinery.schedule_deleted_success') }}",
                            icon: "success",
                            confirmButtonText: "{{ __('common.ok') }}",
                            allowOutsideClick: false,
                            allowEscapeKey: false
                        }).then((secondResult) => {
                            if (secondResult.isConfirmed) {
                                $.ajax({
                                    url: "{{ admin_url('machinary/schedule/delete') }}",
                                    type: 'POST',
                                    headers: {
                                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]')
                                            .attr('content')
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
                                                toast
                                                    .addEventListener(
                                                        'mouseenter',
                                                        Swal
                                                        .stopTimer)
                                                toast
                                                    .addEventListener(
                                                        'mouseleave',
                                                        Swal
                                                        .resumeTimer
                                                    )
                                            }
                                        });
                                        Toast.fire({
                                            icon: 'success',
                                            title: response.msg
                                        });
                                        table.draw();
                                    },
                                    error: function(xhr, status, error) {
                                        Swal.fire({
                                            title: "{{ __('common.error') }}",
                                            text: "{{ __('common.went_wrong') }}",
                                            icon: "error",
                                            confirmButtonText: "{{ __('common.ok') }}"
                                        });
                                    }
                                });
                            }
                        });
                    }
                });
            });
        });
    </script>
@endpush