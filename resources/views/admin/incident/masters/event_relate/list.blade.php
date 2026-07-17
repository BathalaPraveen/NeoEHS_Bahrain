@extends('admin.layouts.layout')
@section('title', 'Incident Event Name')
@section('pageurl', admin_url('incident/event_relate/list'))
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

            <!--breadcrumb-->
            <div class="card page-breadcrumb d-none d-sm-flex p-2 mb-3">

                <div class="">
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb mb-0 p-0">
                            <li class="breadcrumb-item">
                                <a href="{{ admin_url('home') }}"><i class="bx bx-home-alt"></i></a>
                            </li>

                            <li class="breadcrumb-item" aria-current="page">{{ __('common.master') }}</li>
                            <li class="breadcrumb-item active" aria-current="page">{{ __('incident.inc_event_name') }}</li>
                        </ol>
                    </nav>
                </div>
            </div>
            <!--end breadcrumb-->

            <div class="row">
                <div class="col-12">
                    <div class="card mainCard">

                        <div class="card mainCard">
                            <div class="card-body">
                                <div class="card-header">

                                    <div class="d-lg-flex align-items-center gap-3">

                                        <div class="position-relative">
                                            <h5 class="card-title">{{ __('incident.inc_event_related_name_list') }}</h5>
                                        </div>
                                        <div class="ms-auto">

                                            <button class=" add popupwindow btn custom-add-btn" data-bs-toggle="modal"
                                                  data-bs-target="#add">{{ __('common.add') }}</button>

                                        </div>
                                    </div>
                                </div>
                                <hr />


                                <div class="table-responsive">
                                    <table id="datatable-list"
                                        class="table primary-table-bordered table-bordered table-striped display responsive nowrap w-100 mt-2 datatable-list">
                                        <thead class="thead-primary">
                                            <tr>
                                                <th>{{ __('common.sno') }}</th>
                                                <th>{{ __('incident.event_name') }}</th>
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

     <div class="modal fade" id="add" tabindex="-1" aria-labelledby="addLabel" aria-hidden="true">
        <div class="modal-dialog bg-transparent">
            <div class="modal-content bg-white">
                <div class="modal-header bg-primary">
                    <h5 class="modal-title" id="addLabel">{{ __('incident.add_inc_event_name') }}</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form action="{{ admin_url('incident/event_relate/add/submit') }}" method="POST"
                        id="event_name">
                        @csrf
                        <div class="mb-3">
                            <div class="form-group form-input mb-2">
                                <label class="form-label require">{{ __('incident.inc_event_name') }}</label>
                                <input type="text" name="event_name" id="event_name" class="form-control"
                                    placeholder="Enter Incident Event Related Name">
                            </div>
                        </div>
                        <div class="submit-button" style="text-align: center;">
                            <x-button-submit class="submit"></x-button-submit>
                            <!-- <x-button-reset class=""></x-button-reset> -->
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <!-- Edit Modal -->
    <div class="modal fade" id="editModal" tabindex="-1" aria-labelledby="editLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content bg-white">
                <div class="modal-header bg-primary">
                    <h5 class="modal-title" id="addLabel">{{ __('incident.edit_inc_event_name') }}</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form action="{{ admin_url('incident/event_relate/update') }}" method="POST"
                        id="edit_event_name">
                        @csrf
                        <input type="hidden" name="incident_event_id" id="edit_id">
                        <div class="mb-2">
                            <label class="form-label require">{{ __('incident.inc_event_name') }}</label>
                            <input type="text" name="event_name" id="event_name_edit" class="form-control" required>
                        </div>
                        <div class="submit-button" style="text-align: center;">
                            <x-button-submit class="submit"></x-button-submit>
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
                    url: "{{ admin_url('incident/event_relate/list') }}",
                    type: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]')
                            .attr('content')
                    },
                    data: function(d) {}
                },
                columns: [{
                        data: 'DT_RowIndex',
                        orderable: false,
                        searchable: true,
                    },
                    {
                        data: 'incident_event_name',
                        name: 'incident_event_name',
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
                                        "{{ admin_url('incident/event_relate/export/pdf') }}" +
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
                                        "{{ admin_url('incident/event_relate/export/excel') }}" +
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


            function validateForms(formId) {
                            $.validator.addMethod(
                    "pattern",
                    function (value, element, regex) {
                        if (this.optional(element)) {
                            return true;
                        }
                        return regex.test(value);
                    },
                    "Invalid format"
                );
                $(formId).validate({
                    rules: {
                        event_name: {
                            required: true,
                            minlength: 3,
                            maxlength: 100,
                            normalizer: function(value) {
                                return $.trim(value);
                            },
                            // pattern: /^[a-zA-Z0-9]{3}[a-zA-Z0-9\s\-_'"()]*$/,
                            remote: {
                                url: "{{ admin_url('incident/event_relate/check_unique') }}",
                                type: "post",
                                data: {
                                    event_name: function() {
                                        return $(formId).find("[name='event_name']").val();
                                    },
                                    edit_id: function() {
                                        if (formId === "#edit_event_name") {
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
                        event_name: {
                            required: "Incident Event Related Name is required",
                            minlength: "Minimum 3 characters required",
                            maxlength: "Maximum 100 characters allowed",
                            // pattern: "The first three characters must be alphanumeric.",
                            remote: "This Event Name already exists.",
                        },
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
            validateForms("#event_name");
            validateForms("#edit_event_name");
        });

        $(document).on("click", ".edit-btn", function() {
            let id = $(this).data("id");
            $.ajax({
                url: "{{ admin_url('incident/event_relate/edit') }}/" + id,
                type: "GET",
                dataType: 'json',
                success: function(response) {
                    if (response.success) {
                        $("#edit_id").val(response.encrypted_id);
                        $("#event_name_edit").val(response.data.incident_event_name);
                        $("#editModal").modal("show");
                    } else {
                        alert("Data not found!");
                    }
                },
                error: function() {
                    alert("Error fetching data.");
                }
            });
        });
    </script>
@endpush
