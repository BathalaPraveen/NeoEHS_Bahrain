@extends('admin.layouts.layout')
@section('title', 'Act Master List')
@section('pageurl', admin_url('legal-register/masters/act-master/list'))

<style type="text/css">
    .fixed-width-table {
        table-layout: fixed;
        width: 100%;
    }

    .fixed-width-table td {
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    .widmax {
        width: 80% !important;
    }

    .widmin {
        width: 20% !important;
    }

    .widmin-sno {
        width: 5% !important;
    }
</style>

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

                            <li class="breadcrumb-item" aria-current="page">Legal Register</li>
                            <li class="breadcrumb-item active" aria-current="page">Act Master</li>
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
                                            <h5 class="card-title">Act master</h5>
                                        </div>
                                        <div class="ms-auto">


                                            <x-button-add href="{{ admin_url('legal-register/masters/act-master/add') }}"
                                                dataId="" class=""></x-button-add>

                                            <x-button-filter dataId="" class="search me-1"
                                                href=""></x-button-filter>

                                            <x-button-import
                                                href="{{ admin_url('legal-register/masters/act-master/import') }}"></x-button-import>

                                        </div>
                                    </div>
                                </div>
                                <hr />
                                <div id="search" class="collapse">
                                    <form action="" id="formsearch">
                                        <div class="card-body">
                                            <div class="col-md-12">
                                                <div class="row">

                                                    <div class="col-md-3 mb-3 form-input">
                                                        <label for="act_id" class="form-label">Act ID</label>
                                                        <input type="text" name="act_id" id="act_id"
                                                            class="form-control input-box" placeholder="ACT ID">
                                                    </div>
                                                    <div class="col-md-3 mb-3 form-input">
                                                        <label for="act_name" class="form-label">Act Name</label>
                                                        <input type="text" name="act_name" id="act_name"
                                                            class="form-control input-box" placeholder="Act Name">
                                                    </div>

                                                    <div class="col-md-3 mb-3 form-input">
                                                        <label for="status"
                                                            class="form-label">{{ __('common.status') }}</label>
                                                        <select name="status" id="status" style="width: 100%"
                                                            class="form-control select2">
                                                            <option value="">Select Status</option>
                                                            <option value="{{ encryptId(1) }}">Active</option>
                                                            <option value="{{ encryptId(0) }}">In-Active</option>
                                                        </select>
                                                    </div>

                                                    <div class="col-md-3 mb-3 form-input">
                                                        <label for="datepickersearch" class="form-label">From Date (Created
                                                            Date)</label>
                                                        <div class="input-group">

                                                            <input type="text" class="form-control date-reset"
                                                                id="datepickersearch" name="datepickersearch">
                                                            <span class="input-group-text">
                                                                <i class="fa fa-calendar-alt"></i>
                                                            </span>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-3 mb-3 form-input">
                                                        <label for="enddatepickersearch" class="form-label">To Date (Created
                                                            Date)</label>
                                                        <div class="input-group">
                                                            <input type="text" class="form-control  date-reset"
                                                                id="enddatepickersearch" name="enddatepickersearch">
                                                            <span class="input-group-text">
                                                                <i class="fa fa-calendar-alt"></i>
                                                            </span>

                                                        </div>
                                                    </div>

                                                    <div class="col-md-3 mb-3 d-flex align-items-end gap-2">
                                                        <x-button-search class="me-2"></x-button-search>
                                                        <x-button-reset class="ms-1"></x-button-reset>
                                                    </div>
                                                    <div class="col-md-3 mb-3 d-flex align-items-end gap-2">
                                                        <label>
                                                            <input type="checkbox" id="saveStateCheckbox"
                                                                name="saveStateCheckbox" class="checkbox-reset"> Enable
                                                            State
                                                            Save
                                                        </label>
                                                    </div>
                                                </div>

                                            </div>
                                        </div>
                                    </form>
                                    <hr>
                                </div>
                                <div class="table-responsive">
                                    <table id="datatable-list"
                                        class="table primary-table-bordered table-bordered fixed-width-table table-striped display responsive nowrap w-100 mt-2 datatable-list">
                                        <thead class="thead-primary">
                                            <tr>
                                                <th class="widmin-sno">{{ __('common.sno') }}</th>
                                                <th class="widmin">Act ID</th>
                                                <th class="widmax">Act Name</th>
                                                <th class="widmin">{{ __('common.status') }}</th>
                                                <th class="widmin">{{ __('common.created_by') }}</th>
                                                <th class="widmin">{{ __('common.created_date') }}</th>
                                                <th class="widmin">{{ __('common.action') }}</th>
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


@stop

@push('script')
    <script type="text/javascript">
        $(document).ready(function() {
            var firstTh = $('.datatable-list thead th:first');
            firstTh.removeClass('sorting_asc');
        });

        function initializeDataTable(stateSave) {
            var tableID = '#datatable-list';
            if ($.fn.DataTable.isDataTable(tableID)) {
                $(tableID).DataTable().destroy();
            }

            var table = $(tableID).DataTable({
                autoWidth: false,
                responsive: true,
                processing: false,
                serverSide: true,
                searching: false,
                ordering: true,
                stateSave: true,
                stateSaveCallback: function(settings, data) {
                    if ($('#saveStateCheckbox').is(':checked')) {
                        $('input, select').each(function() {
                            let fieldName = $(this).attr('id');
                            if (fieldName) {
                                if ($(this).is(':checkbox')) {
                                    data[fieldName] = $(this).is(':checked');
                                } else {
                                    data[fieldName] = $(this).val();
                                }
                            }
                        });
                        data.saveStateCheckbox = true;
                        localStorage.setItem('DataTables_', JSON.stringify(data));
                    } else {
                        localStorage.removeItem('DataTables_');
                    }
                },
                stateLoadCallback: function(settings) {
                    let state = JSON.parse(localStorage.getItem('DataTables_'));
                    if (state && state.saveStateCheckbox) {
                        $.each(state, function(key, value) {
                            let element = $('#' + key);
                            if (element.length) {
                                if (element.is(':checkbox')) {
                                    element.prop('checked', value);
                                } else if (element.is('select')) {
                                    element.val(value).trigger('change');
                                } else {
                                    element.val(value);
                                }
                            }
                        });
                        return state;
                    }
                    return null;
                },
                dom: 'Bfrtip',
                ajax: {
                    url: "{{ admin_url('legal-register/masters/act-master/list') }}",
                    type: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    data: function(d) {
                        let formData = $('#formsearch').serialize();
                        let params = new URLSearchParams(formData);
                        params.forEach((value, key) => d[key] = value);
                    }
                },
                columnDefs: [{
                        responsivePriority: 1,
                        targets: 0
                    }, {
                        responsivePriority: 2,
                        targets: 1
                    }, {
                        responsivePriority: 3,
                        targets: 6
                    },
                    {
                        responsivePriority: 4,
                        targets: 3
                    },
                ],
                columns: [{
                        data: 'DT_RowIndex',
                        orderable: false,
                        searchable: true
                    },
                    {
                        data: 'act_id',
                        name: 'act_id'
                    },
                    {
                        data: 'act_name',
                        name: 'act_name'
                    },
                    {
                        data: 'status',
                        name: 'status'
                    },
                    {
                        data: 'created_by',
                        name: 'created_by'
                    },
                    {
                        data: 'created_at',
                        name: 'created_at'
                    },
                    {
                        data: 'action',
                        name: 'action',
                        orderable: false
                    }
                ],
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
                                    var formData = $('#formsearch').serialize();
                                    var exportUrl =
                                        "{{ admin_url('legal-register/masters/act-master/export/pdf') }}";
                                    window.location.href = exportUrl + '?search=' + searchValue + '&' +
                                        formData;
                                }
                            },
                            {
                                extend: 'excel',
                                text: '{{ __('common.excel') }}',
                                action: function(e, dt, button, config) {
                                    var searchValue = $('#datatable-list_filter input').val();
                                    var formData = $('#formsearch').serialize();
                                    var exportUrl =
                                        "{{ admin_url('legal-register/masters/act-master/export/excel') }}";
                                    window.location.href = exportUrl + '?search=' + searchValue + '&' +
                                        formData;
                                }
                            }
                        ]
                    },
                    {
                        "extend": 'pageLength',
                        "text": '{{ __('common.show') }} 10 {{ __('common.records') }}'
                    }
                ]
            });

            table.on('length.dt', function(e, settings, len) {
                var text = '{{ __('common.show') }} ' + len + ' {{ __('common.records') }}';
                $('.buttons-page-length').find('span').text(text);
            });

            $(document).on('click', '#searchform', function() {
                table.draw();
            });

            $(document).on('click', '#resetform', function() {
                $('#formsearch .select2').val('').trigger('change');
                $('#formsearch .input-box').val('').trigger('change');
                $('#formsearch .date-reset').val('').trigger('change');
                $('#formsearch .checkbox-reset').prop('checked', false).trigger('change');
                setTimeout(function() {
                    table.draw();
                }, 150);
            });

            /* Status Change */
            $(document).on('click', '.statusChange', function() {
                var id = $(this).data('id');
                var types = $(this).data('type');
                if (types == 1) {
                    var title = '{{ 'Do You want to In-Activate Act master Details' }}';
                    var text = '{{ __('common.inactive') }}';
                    var btncolor = '#dc3545'

                } else {
                    var title = '{{ 'Do You want to Activate Act master Details' }}';
                    var text = '{{ __('common.active') }}';
                    var btncolor = '#7ddc35'
                }

                Swal.fire({
                    title: title,
                    icon: 'warning',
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
                            url: "{{ admin_url('legal-register/masters/act-master/status') }}",
                            type: 'post',

                            data: {
                                _token: "{{ csrf_token() }}",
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
                        Swal.fire('Something went wrong', '', 'info');
                    }
                })

            });

            $(document).on('click', '.recordDelete', function() {
                var id = $(this).data('id');
                var login_id = $(this).data('login_id');

                var title = '{{ __('Do You want to Delete Act Form Details') }}';
                var text = '{{ __('common.delete') }}';
                var btncolor = '#dc3545'

                Swal.fire({
                    title: title,
                    icon: 'warning',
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
                            url: "{{ admin_url('legal-register/masters/act-master/delete') }}",
                            type: 'post',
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
                                if (data.status === 406 && data.responseJSON.msg ===
                                    'module_exits') {
                                    Swal.fire({
                                        icon: 'error',
                                        title: 'Error',
                                        text: 'Leagal Register Form: Module Dependencies Exist.',
                                    });
                                } else {
                                    $.notify(data.responseJSON.msg, "error");
                                }
                            }
                        });
                    } else if (result.isDenied) {
                        Swal.fire('Something went wrong', '', 'info');
                    }
                })


            });
        }

        $(document).ready(function() {
            var savedState = localStorage.getItem('saveStateCheckbox') === 'true';
            $('#saveStateCheckbox').prop('checked', savedState);
            initializeDataTable(savedState);
            $('#saveStateCheckbox').on('change', function() {
                var isChecked = $(this).is(':checked');
                localStorage.setItem('saveStateCheckbox', isChecked);
                if (!isChecked) {
                    localStorage.removeItem('DataTables_');
                }
                initializeDataTable(isChecked);
            });
        });
    </script>
@endpush
