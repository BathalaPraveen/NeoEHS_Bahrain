@extends('admin.layouts.layout')
@section('title', __('ptw.gwp'))
@section('pageurl', admin_url('ptw/gwt_list'))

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
                            <a href="{{ admin_url('home') }}"><i class="bx bx-home-alt"></i></a>
                        </li>
                        <li class="breadcrumb-item">{{ __('ptw.master') }}</li>
                        <li class="breadcrumb-item active">{{ __('ptw.gwp_list') }}</li>
                    </ol>
                </nav>
            </div>

            <div class="card mainCard">
                <div class="card-body">
                    <div class="card-header d-flex align-items-center">
                        <h5 class="card-title">{{ __('ptw.gwp_list') }}</h5>
                        <div class="ms-auto">

                            <!-- <button class="btn custom-add-btn" data-bs-toggle="modal" data-bs-target="#add">
                                        Add
                                    </button> -->

                            <x-button-add dataId="" class="btn custom-add-btn" href="{{ admin_url('ptw/gwt_add') }}"
                                style="margin-left: 2px;">{{ __('common.add') }}
                            </x-button-add>

                        </div>
                    </div>

                    <hr>

                    <div class="table-responsive">
                        <table id="datatable-list" class="table table-bordered table-striped datatable-list w-100">
                            <thead>
                                <tr>
                                    <th>{{ __('common.sno') }}</th>
                                    <th>{{ __('ptw.col_risk_control_measures') }}</th>
                                    <th>{{ __('common.created_date') }}</th>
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
@stop

@push('script')
    <script type="text/javascript">
        $(document).ready(function() {
            var firstTh = $('.datatable-list thead th:first');
            firstTh.removeClass('sorting_asc');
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
                    url: "{{ admin_url('ptw/gwt_list') }}",
                    type: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    }
                },
                columns: [{
                        data: 'DT_RowIndex',
                        orderable: false,
                        searchable: true,
                    },
                    {
                        data: 'precaution',
                        name: 'precaution',
                        render: function(data) {
                            return data ? $('<div>').html(data).text() : '';
                        }
                    },
                    {
                        data: 'created_at',
                        name: 'created_at',
                    },
                    {
                        data: 'action',
                        name: 'action',
                        orderable: false,
                    },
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
                                extend: 'pdf',
                                text: '{{ __('common.pdf') }}',
                                action: function() {
                                    var searchValue = $('#datatable-list_filter input').val();
                                    window.location.href =
                                        "{{ admin_url('ptw/export/gwt_pdf') }}?search=" +
                                        searchValue;
                                }
                            },
                            {
                                extend: 'excel',
                                text: '{{ __('common.excel') }}',
                                action: function() {
                                    var searchValue = $('#datatable-list_filter input').val();
                                    window.location.href =
                                        "{{ admin_url('ptw/export/gwt_excel') }}?search=" +
                                        searchValue;
                                }
                            }
                        ]
                    },
                    {
                        extend: 'pageLength',
                        text: '{{ __('common.show') }} 10 {{ __('common.records') }}'
                    }
                ],
            });
        });

        /* Form Validation */
        $(document).ready(function() {

            function validateForms(formId) {
                $(formId).validate({
                    rules: {
                        precaution: {
                            required: true,
                            minlength: 3,
                            maxlength: 100
                        }
                    },
                    messages: {
                        precaution: {
                            required: "{{ __('ptw.val_precaution_required') }}",
                            minlength: "{{ __('common.minchar') }}",
                            maxlength: "{{ __('common.maxchar') }}",
                        }
                    },
                    errorElement: 'span',
                    errorPlacement: function(error, element) {
                        error.addClass('invalid-feedback');
                        element.closest('.mb-2').append(error);
                    },
                    highlight: function(element) {
                        $(element).addClass('is-invalid');
                    },
                    unhighlight: function(element) {
                        $(element).removeClass('is-invalid');
                    },
                    submitHandler: function(form) {
                        form.submit();
                    }
                });
            }

            validateForms("#addForm");
            validateForms("#editForm");
        });

        /* Edit Record */
        $(document).on("click", ".edit-btn", function() {
            let id = $(this).data("id");

            $.ajax({
                url: "{{ admin_url('ptw/gtw/edit') }}/" + id,
                type: "GET",
                dataType: 'json',
                success: function(response) {
                    if (response.success) {
                        $("#edit_id").val(response.encrypted_id);
                        $("#edit_precaution").val(response.data.precaution);
                        $("#editModal").modal("show");
                    }
                }
            });
        });
    </script>
@endpush
