@extends('admin.layouts.layout')
@section('title', 'Protective Equipment')
@section('pageurl', admin_url('emergency/protective_equipment'))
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
                            <li class="breadcrumb-item" aria-current="page">Emergency Management</li>
                            <li class="breadcrumb-item" aria-current="page">Master</li>
                            <li class="breadcrumb-item active" aria-current="page">Protective Equipment</li>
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
                                        <h5 class="card-title">Protective Equipment List</h5>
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
                                            <th>Disaster Type</th>
                                            <th>Equipment</th>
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
                    <h5 class="modal-title" id="addLabel">Add Protective Equipment</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form action="{{ admin_url('emergency/protective_equipment/add/submit') }}" method="POST"
                        id="protective_equipment_form">
                        @csrf

                        <div class="mb-3">
                            <div class="form-group form-input">
                                <label class="form-label require">Disaster Type</label>

                                <select name="typ_disaster_id" id="typ_disaster_id" class="form-control select2"
                                    style="width:100%">

                                    <option value="">Select Disaster Type</option>

                                    @foreach ($typ_disaster as $dis)
                                        <option value="{{ encryptId($dis->id) }}">
                                            {{ $dis->typeof_disasters }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="mb-3">
                            <div class="form-group form-input">
                                <label class="form-label require">Equipment Type</label>

                                <select name="equipment_type_id" id="equipment_type_id" class="form-control select2"
                                    style="width:100%">

                                    <option value="">Select Equipment Type</option>

                                    @foreach ($equipment_type as $equ)
                                        <option value="{{ encryptId($equ->id) }}">
                                            {{ $equ->equipment_type }}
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
                    <h5 class="modal-title" id="addLabel">Edit Protective Equipmente</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form action="{{ admin_url('emergency/protective_equipment/update') }}" method="POST"
                        id="edit_protective_equipment_form">
                        @csrf
                        <input type="hidden" name="edit_id" id="edit_id">
                        <div class="mb-3">
                            <label class="form-label require">Disaster Type</label>

                            <select name="edit_typ_disaster_id" id="edit_typ_disaster_id" class="form-control select2"
                                style="width:100%">

                                <option value="">Select Disaster Type</option>

                                @foreach ($typ_disaster as $dis)
                                    <option value="{{ encryptId($dis->id) }}">
                                        {{ $dis->typeof_disasters }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label require">Equipment Type</label>

                            <select name="edit_equipment_type_id" id="edit_equipment_type_id"
                                class="form-control select2" style="width:100%">

                                <option value="">Select Equipment Type</option>

                                @foreach ($equipment_type as $equ)
                                    <option value="{{ encryptId($equ->id) }}">
                                        {{ $equ->equipment_type }}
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
                    url: "{{ admin_url('emergency/protective_equipment') }}",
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
                        data: 'typeof_disasters',
                        name: 'typeof_disasters',
                    },
                    {
                        data: 'equipment_type',
                        name: 'equipment_type',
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
                                        "{{ admin_url('emergency/protective_equipment/export/pdf') }}" +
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
                                        "{{ admin_url('emergency/protective_equipment/export/excel') }}" +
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

            $("#protective_equipment_form").validate({
                rules: {
                    typ_disaster_id: {
                        required: true
                    },
                    equipment_type_id: {
                        required: true,
                        remote: {
                            url: "{{ admin_url('emergency/protective_equipment/unique') }}",
                            type: "POST",
                            data: {
                                typ_disaster_id: function() {
                                    return $("#typ_disaster_id").val();
                                },

                                equipment_type_id: function() {
                                    return $("#equipment_type_id").val();
                                },

                                _token: "{{ csrf_token() }}"
                            }
                        }
                    }
                },

                messages: {
                    typ_disaster_id: {
                        required: "Disaster Type is required"
                    },
                    equipment_type_id: {
                        required: "Equipment Type is required",
                        remote: "This combination already exists"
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

            $("#edit_protective_equipment_form").validate({
                rules: {

                    edit_typ_disaster_id: {
                        required: true
                    },

                    edit_equipment_type_id: {
                        required: true,

                        remote: {
                            url: "{{ admin_url('emergency/protective_equipment/unique') }}",
                            type: "POST",

                            data: {

                                typ_disaster_id: function() {
                                    return $("#edit_typ_disaster_id").val();
                                },

                                equipment_type_id: function() {
                                    return $("#edit_equipment_type_id").val();
                                },

                                id: function() {
                                    return $("#edit_id").val();
                                },

                                _token: "{{ csrf_token() }}"
                            }
                        }
                    }
                },

                messages: {

                    edit_typ_disaster_id: {
                        required: "Disaster Type is required"
                    },

                    edit_equipment_type_id: {
                        required: "Equipment Type is required",
                        remote: "This combination already exists"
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
                url: "{{ admin_url('emergency/protective_equipment/edit') }}/" + id,
                type: "GET",
                dataType: 'json',
                success: function(response) {
                    if (response.success) {
                        console.log(response);
                        $("#edit_id").val(response.encrypted_id);
                        $("#edit_typ_disaster_id")
                            .val(response.encrypted_typeof_disasters_id)
                            .trigger('change');
                        $("#edit_equipment_type_id")
                            .val(response.encrypted_equipment_type_id)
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

                $('#typ_disaster_id').select2({
                    dropdownParent: $('#add'),
                    width: '100%'
                });

                $('#equipment_type_id').select2({
                    dropdownParent: $('#add'),
                    width: '100%'
                });

            });

            $('#editModal').on('shown.bs.modal', function() {

                $('#edit_typ_disaster_id').select2({
                    dropdownParent: $('#editModal'),
                    width: '100%'
                });

                $('#edit_equipment_type_id').select2({
                    dropdownParent: $('#editModal'),
                    width: '100%'
                });

            });

        });
    </script>
@endpush
