@extends('admin.layouts.layout')
@section('title', __('administration.upload_log_list'))
@section('pageurl', admin_url('administration/uploadlog/list'))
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
                            <li class="breadcrumb-item" aria-current="page">{{ __('administration.oper_mang') }}</li>
                            <li class="breadcrumb-item" aria-current="page">{{ __('administration.access_control') }}</li>
                            <li class="breadcrumb-item active" aria-current="page">{{ __('administration.upload_log_list') }}</li>
                        </ol>
                    </nav>
                </div>
            </div>
            <!--end breadcrumb-->
            <div class="row">
                <div class="col-12">
                    <div class="card mainCard">
                        <div class="card-header">
                            <div class="d-lg-flex align-items-center gap-3">
                                <div class="position-relative">
                                    <h5 class="card-title">{{ __('administration.upload_log_list') }}</h5>
                                </div>
                                <div class="ms-auto">
                                </div>
                            </div>
                        </div>
                        <div class="card-body">
                            <hr />
                            <div class="table-responsive">
                                <table id="example2" class="table table-striped table-bordered datatable-list">
                                    <thead>
                                        <tr>
                                            <th>{{ __('common.sno') }}</th>
                                            <th>{{ __('administration.module_name') }}</th>
                                            <th>{{ __('common.file_name') }}</th>
                                            <th>{{ __('common.date_time') }}</th>
                                            <th>{{ __('administration.upload_by') }}</th>
                                            <th>{{ __('common.status') }}</th>
                                            <th>{{ __('common.action') }}</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                    </tbody>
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
        $(function() {
            /* Datatable */
            var table = $('.datatable-list').DataTable({
                "autoWidth": false,
                "responsive": true,
                dom: 'Bfrtip',
                aLengthMenu: [
                    [10, 25, 50, 100, -1],
                    [10, 25, 50, 100, "All"]
                ],
                buttons: [
                    'pageLength'
                ],
                processing: true,
                serverSide: true,
                searching: false,
                "ordering": false,
                ajax: {
                    url: "{{ admin_url('administration/uploadlog/list') }}",
                    type: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]')
                            .attr('content')
                    },
                    data: function(d) {}
                },
                columns: [
                    {
                        data: 'DT_RowIndex',
                        orderable: false,
                        searchable: false
                    },
                    {
                        data: 'type_name',
                        name: 'type_name'
                    },
                    {
                        data: 'file_orgname',
                        name: 'file_orgname'
                    },
                    {
                        data: 'datetime',
                        name: 'datetime'
                    },
                    {
                        data: 'name',
                        name: 'name'
                    },
                    {
                        data: 'uploadstatus',
                        name: 'uploadstatus'
                    },
                    {
                        data: 'action',
                        name: 'action'
                    },
                ]
            });
            /* Status Change */
            $(document).on('click', '.StatusChange', function() {
                var id = $(this).data('id');
                var types = $(this).data('type');
                if (types == 1) {
                    var title = '{{ __('administration.inactivate_language_confirm') }}';
                    var text = '{{ __('administration.inactivate_btn') }}';
                    var btncolor = '#dc3545'
                } else {
                    var title = '{{ __('administration.activate_language_confirm') }}';
                    var text = '{{ __('administration.activate_btn') }}';
                    var btncolor = '#7ddc35'
                }
                Swal.fire({
                    title: title,
                    showCancelButton: true,
                    confirmButtonText: text,
                    confirmButtonColor: btncolor,
                    customClass: {
                        confirmButton: 'btn-skew',
                        cancelButton: 'btn-skew'
                    },
                }).then((result) => {
                    if (result.value) {
                        $.ajax({
                            url: "{{ admin_url('company/status') }}",
                            type: 'post',
                            headers: {
                                'X-CSRF-TOKEN': $('meta[name="csrf-token"]')
                                    .attr('content')
                            },
                            data: {
                                id: id,
                                types: types
                            },
                            success: function(response) {
                                const Toast = Swal.mixin({
                                    toast: true,
                                    position: 'top-right',
                                    showConfirmButton: false,
                                    timer: 3000,
                                    timerProgressBar: true,
                                    didOpen: (toast) => {
                                        toast.addEventListener(
                                            'mouseenter',
                                            Swal.stopTimer)
                                        toast.addEventListener(
                                            'mouseleave',
                                            Swal.resumeTimer
                                        )
                                    }
                                });
                                Toast.fire({
                                    icon: 'success',
                                    title: response.msg
                                });
                                table.draw();
                            },
                            error: function(data) {
                                $.notify(data.responseJSON.msg, "error");
                            }
                        });
                    } else if (result.isDenied) {
                        Swal.fire('{{ __('common.something_went_wrong_short') }}', '', 'info');
                    }
                })
            });
            /* Delete Record */
            $(document).on('click', '.recordDelete', function() {
                var id = $(this).data('id');
                var title = '{{ __('administration.delete_location_confirm') }}';
                var text = '{{ __('common.delete') }}';
                var btncolor = '#dc3545'
                Swal.fire({
                    title: title,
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
                        $.ajax({
                            url: "{{ admin_url('company/delete') }}",
                            type: 'post',
                            headers: {
                                'X-CSRF-TOKEN': $('meta[name="csrf-token"]')
                                    .attr('content')
                            },
                            data: {
                                id: id,
                            },
                            success: function(response) {
                                const Toast = Swal.mixin({
                                    toast: true,
                                    position: 'top-right',
                                    showConfirmButton: false,
                                    timer: 3000,
                                    timerProgressBar: true,
                                    didOpen: (toast) => {
                                        toast.addEventListener(
                                            'mouseenter',
                                            Swal.stopTimer)
                                        toast.addEventListener(
                                            'mouseleave',
                                            Swal.resumeTimer
                                        )
                                    }
                                });
                                Toast.fire({
                                    icon: 'success',
                                    title: response.msg
                                });
                                table.draw();
                            },
                            error: function(data) {
                                $.notify(data.responseJSON.msg, "error");
                            }
                        });
                    } else if (result.isDenied) {
                        Swal.fire('{{ __('common.something_went_wrong_short') }}', '', 'info');
                    }
                })
            });
        });
    </script>
@endpush