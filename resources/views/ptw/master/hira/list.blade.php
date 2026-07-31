@extends('admin.layouts.layout')

@section('title', __('ptw.hira_title'))
@section('pageurl', admin_url('ptw/hira_list'))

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
    </style>

    <div class="main-content app-content">
        <div class="container-fluid">

            <!-- Breadcrumb -->
            <div class="card page-breadcrumb d-none d-sm-flex p-2 mb-3">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb mb-0 p-0">
                        <li class="breadcrumb-item">
                            <a href="{{ admin_url('home') }}">
                                <i class="bx bx-home-alt"></i>
                            </a>
                        </li>
                        <li class="breadcrumb-item">{{ __('ptw.ptw') }}</li>
                        <li class="breadcrumb-item">{{ __('ptw.master') }}</li>
                        <li class="breadcrumb-item active">{{ __('ptw.hira') }}</li>
                    </ol>
                </nav>
            </div>

            <div class="card mainCard">
                <div class="card-body">

                    <!-- Header -->
                    <div class="card-header d-flex align-items-center">
                        <h5 class="card-title">{{ __('ptw.hira_list') }}</h5>
                        @php
                            $userType = Auth::user()->role ?? null;
                        @endphp
                        @if (isAdmin() || in_array($userType, PTWMASTPERMIS['reviewer']))
                            <div class="ms-auto">
                                <x-button-add dataId="" class="btn custom-add-btn"
                                    href="{{ admin_url('ptw/hira_add') }}">
                                    {{ __('ptw.add_hira') }}
                                </x-button-add>
                            </div>
                        @endif
                    </div>
                    <hr>

                    <!-- Table -->
                    <div class="table-responsive">
                        <table id="datatable-list"
                            class="table primary-table-bordered table-bordered table-striped display responsive nowrap w-100 mt-2 datatable-list">
                            <thead class="thead-primary">
                                <tr>
                                    <th>{{ __('common.sno') }}</th>
                                    <th>{{ __('ptw.col_permit_type') }}</th>
                                    <th>{{ __('ptw.label_hira_number') }}</th>
                                    <th>{{ __('ptw.col_approval_status') }}</th>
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
@stop

@push('script')
    <script type="text/javascript">
        $(document).ready(function() {

            var table = $('.datatable-list').DataTable({
                autoWidth: false,
                responsive: true,
                processing: true,
                serverSide: true,
                searching: true,
                ordering: true,
                stateSave: true,
                dom: 'Bfrtip',

                ajax: {
                    url: "{{ admin_url('ptw/hira_list') }}",
                    type: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    }
                },

                columns: [{
                        data: 'DT_RowIndex',
                        orderable: false,
                        searchable: false
                    },
                    {
                        data: 'permit',
                        name: 'permit'
                    },
                    {
                        data: 'hira',
                        name: 'hira'
                    },
                    {
                        data: 'approve_status',
                        name: 'approve_status'
                    },
                    {
                        data: 'created_at',
                        name: 'created_at'
                    },
                    {
                        data: 'action',
                        name: 'action',
                        orderable: false,
                        searchable: false
                    }
                ],

                language: {
                    paginate: {
                        first: '<i class="fa fa-angle-double-left"></i>',
                        last: '<i class="fa fa-angle-double-right"></i>',
                        next: '<i class="fa fa-angle-right"></i>',
                        previous: '<i class="fa fa-angle-left"></i>',
                    },
                    info: "{{ __('common.dt_info') }}",
                    infoEmpty: "{{ __('common.dt_infoEmpty') }}",
                    infoFiltered: "{{ __('common.dt_infoFiltered') }}",
                },

                aLengthMenu: [
                    [10, 25, 50, 100],
                    [10, 25, 50, 100]
                ],

                buttons: [{
                        extend: 'collection',
                        text: '{{ __('common.export') }}',
                        buttons: [{
                                text: '{{ __('common.pdf') }}',
                                action: function() {
                                    var searchValue = $('#datatable-list_filter input').val();
                                    window.location.href =
                                        "{{ admin_url('ptw/export/hira_pdf') }}?search=" +
                                        searchValue;
                                }
                            },
                            {
                                text: '{{ __('common.excel') }}',
                                action: function() {
                                    var searchValue = $('#datatable-list_filter input').val();
                                    window.location.href =
                                        "{{ admin_url('ptw/export/hira_excel') }}?search=" +
                                        searchValue;
                                }
                            }
                        ]
                    },
                    {
                        extend: 'pageLength',
                        text: '{{ __('common.show') }} 10 {{ __('common.records') }}'
                    }
                ]
            });
        });
    </script>
@endpush
