@extends('admin.layouts.layout')
@section('title', __('ptw.category'))
@section('pageurl', admin_url('ptw/exc_category_list'))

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

        .invalid-feedback {
            display: block;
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
                        <li class="breadcrumb-item">{{ __('ptw.ptw') }}</li>
                        <li class="breadcrumb-item">{{ __('ptw.master') }}</li>
                        <li class="breadcrumb-item">{{ __('ptw.excavation_work_permit') }}</li>
                        <li class="breadcrumb-item active">{{ __('ptw.category_list') }}</li>
                    </ol>
                </nav>
            </div>
            <!-- /Breadcrumb -->

            <div class="row">
                <div class="col-12">
                    <div class="card mainCard">
                        <div class="card-body">

                            <!-- Header -->
                            <div class="card-header">
                                <div class="d-lg-flex align-items-center gap-3">
                                    <h5 class="card-title mb-0">{{ __('ptw.category_list') }}</h5>
                                    <div class="ms-auto">
                                        <button class="btn custom-add-btn" data-bs-toggle="modal" data-bs-target="#add">
                                            {{ __('common.add') }}
                                        </button>
                                    </div>
                                </div>
                            </div>
                            <hr />

                            <!-- Table -->
                            <div class="table-responsive">
                                <table id="datatable-list"
                                    class="table primary-table-bordered table-bordered table-striped display responsive nowrap w-100 mt-2 datatable-list">
                                    <thead class="thead-primary">
                                        <tr>
                                            <th>{{ __('common.sno') }}</th>
                                            <th>{{ __('ptw.label_category') }}</th>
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
        </div>
    </div>

    <!-- ADD MODAL -->
    <div class="modal fade" id="add" tabindex="-1">
        <div class="modal-dialog bg-transparent">
            <div class="modal-content bg-white">
                <div class="modal-header bg-primary">
                    <h5 class="modal-title">{{ __('ptw.add_category') }}</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">
                    <form action="{{ admin_url('ptw/category_add/submit') }}" method="POST" id="ptw_category"
                        enctype="multipart/form-data">
                        @csrf

                        <div class="mb-3">
                            <label class="form-label require">{{ __('ptw.label_category') }}</label>
                            <input type="text" name="ptw_cat" id="ptw_cat" class="form-control"
                                placeholder="{{ __('ptw.placeholder_category_name') }}">
                        </div>

                        <div class="text-end">
                            <x-button-submit />
                            <!-- <x-button-reset /> -->
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- EDIT MODAL -->
    <div class="modal fade" id="editModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content bg-white">
                <div class="modal-header bg-primary">
                    <h5 class="modal-title">{{ __('ptw.edit_category') }}</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">
                    <form action="{{ admin_url('ptw/category/update') }}" method="POST" id="edit_ptw_category"
                        enctype="multipart/form-data">
                        @csrf

                        <input type="hidden" name="category_id" id="edit_id">

                        <div class="mb-3">
                            <label class="form-label require">{{ __('ptw.label_category') }}</label>
                            <input type="text" name="ptw_cat" id="edit_ptw_cat" class="form-control">
                        </div>

                        <div class="text-end">
                            <x-button-submit />
                        </div>
                    </form>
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
                    url: "{{ admin_url('ptw/exc_category_list') }}",
                    type: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]')
                            .attr('content')
                    },
                    data: function(d) {
                        d.user_role = $('#user_role').val();
                        d.start_date = $('#start_date').val();
                        d.end_date = $('#end_date').val();
                    }
                },
                columns: [{
                        data: 'DT_RowIndex',
                        orderable: false,
                        searchable: true,
                    },
                    {
                        data: 'category',
                        name: 'category',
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
                                    $(".dt-button").removeClass('processing');
                                    $('body').click();
                                    window.location.href =
                                        "{{ admin_url('ptw/category/export/pdf') }}" +
                                        '?search=' + searchValue;
                                }
                            },
                            {
                                extend: 'excel',
                                text: '{{ __('common.excel') }}',
                                action: function(e, dt, button, config) {
                                    var searchValue = $('#datatable-list_filter input').val();
                                    $(".dt-button").removeClass('processing');
                                    $('body').click();
                                    window.location.href =
                                        "{{ admin_url('ptw/category/export/excel') }}" +
                                        '?search=' + searchValue;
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
                $('#formsearch .single-select').val('');
                $('#formsearch .single-select').trigger('change');
                setTimeout(function() {
                    table.draw();
                }, 150);
            });
        });

        $(document).ready(function() {

            jQuery.validator.addMethod("firstcharletter", function(value, element) {
                return this.optional(element) || /^[A-Za-z]/.test(value);
            }, "First character must be a letter");

            function validateForms(formId) {
                $(formId).validate({
                    rules: {
                        ptw_cat: {
                            required: true,
                            minlength: 3,
                            maxlength: 100,
                            firstcharletter: true,
                            remote: {
                                url: "{{ admin_url('ptw/category/check_unique') }}",
                                type: "post",
                                data: {
                                    ptw_cat: function() {
                                        return $(formId).find("[name='ptw_cat']").val();
                                    },
                                    category_id: function() {
                                        if (formId === "#edit_ptw_category") {
                                            return $("#edit_id").val();
                                        }
                                        return '';
                                    },
                                    _token: $('meta[name="csrf-token"]').attr('content')
                                }
                            }
                        },
                    },
                    messages: {
                        ptw_cat: {
                            required: "{{ __('ptw.ptw_category_req') }}",
                            minlength: "{{ __('common.minchar') }}",
                            maxlength: "{{ __('common.maxchar') }}",
                            firstcharletter: "{{ __('ptw.ptw_category_fir_req') }}",
                            remote: "{{ __('ptw.ptw_category_uniq_req') }}",
                        }
                    },
                    errorElement: 'span',
                    errorPlacement: function(error, element) {
                        error.addClass('invalid-feedback');
                        element.closest('.mb-3').append(error);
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
            validateForms("#ptw_category");
            validateForms("#edit_ptw_category");
        });

        $(document).on("click", ".edit-btn", function() {
            let id = $(this).data("id");
            $.ajax({
                url: "{{ admin_url('ptw/category/edit') }}/" + id,
                type: "GET",
                dataType: 'json',
                success: function(response) {
                    if (response.success) {
                        $("#edit_id").val(response.encrypted_id);
                        $("#edit_ptw_cat").val(response.data.category);

                        $("#editModal").modal("show");
                    } else {
                        alert("{{ __('ptw.swal_data_not_found') }}");
                    }
                },
                error: function() {
                    alert("{{ __('ptw.swal_error_fetch_data') }}");
                }
            });
        });
    </script>
@endpush
