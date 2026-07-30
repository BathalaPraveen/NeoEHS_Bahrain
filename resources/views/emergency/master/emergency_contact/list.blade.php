@extends('admin.layouts.layout')
@section('title', __('emergency.emg_contact_list'))
@section('pageurl', admin_url('emergency/emergency_contact'))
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

        .select2-container {
            z-index: 999999 !important;
        }

        .select2-dropdown {
            z-index: 999999 !important;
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
                            <li class="breadcrumb-item" aria-current="page">{{ __('emergency.emg_manag') }}</li>
                            <li class="breadcrumb-item" aria-current="page">{{ __('common.master') }}</li>
                            <li class="breadcrumb-item active" aria-current="page">{{ __('emergency.emg_contact_list') }}
                            </li>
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
                                        <h5 class="card-title">{{ __('emergency.emg_contact_list') }}</h5>
                                    </div>
                                    <div class="ms-auto">
                                        @if (CheckUserPermission('add'))
                                            <button class=" add popupwindow btn btn custom-add-btn" data-bs-toggle="modal"
                                                data-bs-target="#add">{{ __('common.add') }}</button>
                                        @endif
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
                                            <th>{{ __('common.emp_name') }}</th>
                                            <th>{{ __('common.contact_no') }}</th>
                                            <th>{{ __('emergency.disater_typ') }}</th>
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
    <div class="modal fade" id="add" tabindex="-1" aria-labelledby="addLabel" aria-hidden="true">
        <div class="modal-dialog bg-transparent">
            <div class="modal-content bg-white">
                <div class="modal-header bg-primary">
                    <h5 class="modal-title" id="addLabel">{{ __('emergency.add_emg_contact') }}</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form action="{{ admin_url('emergency/emergency_contact/add/submit') }}" method="POST"
                        id="emergency_contact_form">
                        @csrf

                        <div class="mb-3">
                            <div class="form-group form-input mb-2">
                                <label class="form-label require">{{ __('common.emp_name') }}</label>
                                <input type="text" name="emp_name" id="emp_name" class="form-control"
                                    placeholder="{{ __('common.enter_emp_name') }}">
                            </div>
                            <div class="form-group form-input mb-2">
                                <label class="form-label require">{{ __('common.contact_no') }}</label>
                                <input type="text" name="contact_no" id="contact_no" class="form-control"
                                    placeholder="{{ __('common.enter_contact_no') }}">
                            </div>
                            <div class="form-group form-input">
                                <label class="form-label require">{{ __('emergency.disater_typ') }}</label>

                                <select name="disaster_type" id="disaster_type" class="form-control select2"
                                    style="width:100%">

                                    <option value="">{{ __('emergency.select_disast_typ') }}</option>

                                    @foreach ($typ_disaster as $dis)
                                        <option value="{{ encryptId($dis->id) }}">
                                            {{ $dis->typeof_disasters }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="submit-button text-end">
                            <x-button-submit class="submit"></x-button-submit>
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
                    <h5 class="modal-title" id="addLabel">{{ __('emergency.edit_emg_contact') }}</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form action="{{ admin_url('emergency/emergency_contact/update') }}" method="POST"
                        id="edit_emergency_contact_form">
                        @csrf
                        <input type="hidden" name="edit_id" id="edit_id">
                        <div class="mb-2">
                            <label class="form-label require">{{ __('common.emp_name') }}</label>
                            <input type="text" name="edit_emp_name" id="edit_emp_name" class="form-control">
                        </div>
                        <div class="mb-2">
                            <label class="form-label require">{{ __('common.contact_no') }}</label>
                            <input type="text" name="edit_contact_no" id="edit_contact_no" class="form-control">
                        </div>
                        <div class="mb-3">
                            <label class="form-label require">{{ __('emergency.disater_typ') }}</label>

                            <select name="edit_disaster_type" id="edit_disaster_type" class="form-control select2"
                                style="width:100%">

                                <option value="">{{ __('emergency.select_disast_typ') }}</option>

                                @foreach ($typ_disaster as $dis)
                                    <option value="{{ encryptId($dis->id) }}">
                                        {{ $dis->typeof_disasters }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="submit-button" style="text-align: right;">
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
                    url: "{{ admin_url('emergency/emergency_contact') }}",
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
                        data: 'emp_name',
                        name: 'emp_name',
                    },
                    {
                        data: 'contact_no',
                        name: 'contact_no',
                    },
                    {
                        data: 'typeof_disasters',
                        name: 'typeof_disasters',
                    },
                    {
                        data: 'created_date',
                        name: 'created_date',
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
                                    console.log(searchValue);
                                    $(".dt-button").removeClass('processing');
                                    $('body').click();
                                    window.location.href =
                                        "{{ admin_url('emergency/emergency_contact/export/pdf') }}" +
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
                                        "{{ admin_url('emergency/emergency_contact/export/excel') }}" +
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

            $("#emergency_contact_form").validate({

                rules: {

                    emp_name: {
                        required: true,
                        normalizer: function(value) {
                            return $.trim(value);
                        },
                    },

                    contact_no: {
                        required: true,
                        remote: {
                            url: "{{ admin_url('emergency/emergency_contact/uniquecheck') }}",
                            type: "POST",
                            headers: {
                                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                            },
                            data: {
                                contact_no: function() {
                                    return $("#contact_no").val();
                                }
                            }
                        },
                        digits: true,
                        minlength: 10,
                        maxlength: 10,
                    },

                    disaster_type: {
                        required: true
                    }
                },

                messages: {

                    emp_name: {
                        required: "{{ __('common.emp_name_req') }}"
                    },

                    contact_no: {
                        required: "{{ __('emergency.emg_contact_req') }}",
                        remote: "{{ __('emergency.emg_contact_exist') }}",
                        digits: "{{ __('common.only_no_allow') }}",
                        minlength: "{{ __('common.cont_must_digit') }}",
                        maxlength: "{{ __('common.cont_must_digit') }}"
                    },

                    disaster_type: {
                        required: "{{ __('emergency.dis_typ_req') }}"
                    }
                },

                errorElement: 'span',

                errorPlacement: function(error, element) {

                    error.addClass('invalid-feedback');

                    if ($(element).hasClass('select2')) {
                        error.insertAfter($(element).next('.select2'));
                    } else {
                        error.insertAfter(element);
                    }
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
            $("#edit_emergency_contact_form").validate({

                rules: {
                    edit_emp_name: {
                        required: true,
                        normalizer: function(value) {
                            return $.trim(value);
                        },
                    },
                    edit_contact_no: {
                        required: true,
                        remote: {
                            url: "{{ admin_url('emergency/emergency_contact/uniquecheck') }}",
                            type: "POST",
                            headers: {
                                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                            },
                            data: {
                                contact_no: function() {
                                    return $("#edit_contact_no").val();
                                },
                                id: function() {
                                    return $("#edit_id").val();
                                }
                            }
                        },
                        digits: true,
                        minlength: 10,
                        maxlength: 10,
                    },

                    edit_disaster_type: {
                        required: true
                    }
                },

                messages: {

                    edit_emp_name: {
                        required: "{{ __('common.emp_name_req') }}"
                    },

                    edit_contact_no: {
                        required: "{{ __('emergency.emg_contact_req') }}",
                        remote: "{{ __('emergency.emg_contact_exist') }}",
                        digits: "{{ __('common.only_no_allow') }}",
                        minlength: "{{ __('common.cont_must_digit') }}",
                        maxlength: "{{ __('common.cont_must_digit') }}"
                    },

                    edit_disaster_type: {
                        required: "{{ __('emergency.dis_typ_req') }}"
                    }
                },

                errorElement: 'span',

                errorPlacement: function(error, element) {

                    error.addClass('invalid-feedback');

                    if ($(element).hasClass('select2')) {
                        error.insertAfter($(element).next('.select2'));
                    } else {
                        error.insertAfter(element);
                    }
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

        });
        $(document).on("click", ".edit-btn", function() {
            let id = $(this).data("id");
            $.ajax({
                url: "{{ admin_url('emergency/emergency_contact/edit') }}/" + id,
                type: "GET",
                dataType: 'json',
                success: function(response) {
                    if (response.success) {
                        console.log(response);
                        $("#edit_id").val(response.encrypted_id);
                        $("#edit_disaster_type")
                            .val(response.edit_disaster_type)
                            .trigger('change');
                        $("#edit_emp_name")
                            .val(response.emp_name)
                            .trigger('change');
                        $("#edit_contact_no")
                            .val(response.contact_no)
                            .trigger('change');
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
        $(document).ready(function() {

            $('#add').on('shown.bs.modal', function() {

                $('#disaster_type').select2({
                    dropdownParent: $('#add'),
                    width: '100%'
                });

            });

            $('#editModal').on('shown.bs.modal', function() {

                $('#edit_disaster_type').select2({
                    dropdownParent: $('#editModal'),
                    width: '100%'
                });

            });

        });
    </script>
@endpush
