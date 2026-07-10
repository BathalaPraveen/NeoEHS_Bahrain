@extends('admin.layouts.layout')
@section('title', __('administration.upload_log_view'))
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
                            <li class="breadcrumb-item " aria-current="page">
                                <a href="{{ admin_url('administration/uploadlog/list') }}">{{ __('administration.upload_log') }}</i></a>
                            </li>
                            <li class="breadcrumb-item active" aria-current="page">{{ __('administration.upload_log_view') }}</li>
                        </ol>
                    </nav>
                </div>
            </div>
            <!--end breadcrumb-->
            <div class="row">
                <div class="col">
                    <div class="card mainCard">
                        <div class="card border-top border-0 border-4 border-primary">
                            <div class="card-body">
                                <div class="card-header">
                                    <div class="d-lg-flex align-items-center gap-3">
                                        <div class="position-relative">
                                            <h5 class="card-title">{{ __('administration.upload_log_view') }}</h5>
                                        </div>
                                        <div class="ms-auto">
                                            <a href="{{ admin_url('administration/uploadlog/download/' . request()->logid) }}"
                                                data-bs-toggle="tooltip" title="{{ __('common.download') }}" class="btn btn-primary">
                                                {{ __('common.download') }}
                                            </a>
                                            <a href="{{ admin_url('administration/uploadlog/list') }}"
                                                data-bs-toggle="tooltip" title="{{ __('common.back') }}" class="btn btn-primary">
                                                {{ __('common.back') }}
                                            </a>
                                        </div>
                                    </div>
                                </div>
                                <hr/>
                                <div class="table-responsive">
                                    <table id="example2" class="table table-striped table-bordered datatable-list">
                                        <thead>
                                            <tr>
                                                <th>{{ __('common.sno') }}</th>
                                                <th>{{ __('common.line_no') }}</th>
                                                <th>{{ __('common.error') }}</th>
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
                buttons: [{
                        extend: 'collection',
                        text: '{{ __('common.export') }}',
                        buttons: [{
                            extend: 'excel',
                            text: '{{ __('common.excel') }}',
                            action: function(e, dt, button, config) {
                                var searchValue = $('.dataTables_filter input').val();
                                window.location.href =
                                    "{{ admin_url('administration/uploadlog/export/excel/' . request()->logid) }}" +
                                    '?search=' +
                                    searchValue;
                            }
                        }, ]
                    },
                    'pageLength'
                ],
                processing: true,
                serverSide: true,
                searching: false,
                "ordering": false,
                ajax: {
                    url: "{{ admin_url('administration/uploadlog/list/' . request()->logid) }}",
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
                        data: 'line_no',
                        name: 'line_no'
                    },
                    {
                        data: 'error',
                        name: 'error'
                    },
                ]
            });
        });
    </script>
@endpush