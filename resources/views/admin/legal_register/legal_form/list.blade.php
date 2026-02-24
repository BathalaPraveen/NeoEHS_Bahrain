@extends('admin.layouts.layout')
@section('title', 'Legal Register Form List')
@section('pageurl', admin_url('legal-register/legal-register-form/list'))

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
        width: 60% !important;
    }

    .widmin {
        width: 20% !important;
    }

    .widmin-sno {
        width: 5% !important;
    }

    table.dataTable td.truncate {
        max-width: 200px;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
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
                            <li class="breadcrumb-item " aria-current="page">Legal Register</li>
                            <li class="breadcrumb-item active" aria-current="page">Legal Register List</li>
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
                                    <h5 class="card-title">Legal Register Compliance List</h5>
                                </div>
                                <div class="ms-auto">

                                    <x-button-add href="{{ admin_url('legal-register/legal-register-form/add/' . $id) }}"
                                        dataId="" class=""></x-button-add>

                                    <x-button-filter dataId="" class="search me-1" href=""></x-button-filter>

                                    @if (!$is_dashboard)
                                        <x-button-back
                                            href="{{ admin_url('legal-register/legal-register-act/list/') }}"></x-button-back>
                                    @else
                                        <x-button-back
                                            href="{{ admin_url('legal-register/legal-register-form/dashboard') }}"></x-button-back>
                                    @endif
                                </div>
                            </div>
                        </div>
                        <div class="card-body">
                            <hr />
                            <div id="search" class="collapse">
                                <form action="" id="formsearch">
                                    <div class="card-body">
                                        <div class="col-md-12">
                                            <div class="row location-group-data">

                                                <div class="col-md-3 mb-3 form-input">
                                                    <label for="act_form_auto_id" class="form-label">Legal Act Auto
                                                        ID</label>
                                                    <input type="text" name="act_form_auto_id" id="act_form_auto_id"
                                                        class="form-control input-box" placeholder="Legal Act Auto ID">
                                                </div>

                                                <div class="col-md-3 mb-3 form-input">
                                                    <label for="part" class="form-label">Part</label>
                                                    <input type="text" name="part" id="part"
                                                        class="form-control input-box" placeholder="part">
                                                </div>

                                                <div class="col-md-3 mb-3 form-input">
                                                    <label for="section" class="form-label">Section</label>
                                                    <input type="text" name="section" id="section"
                                                        class="form-control input-box" placeholder="section">
                                                </div>

                                                <div class="col-md-3 mb-3 form-input">
                                                    <label for="compliances" class="form-label">Compliances</label>
                                                    <select name="compliances" id="compliances" style="width: 100%"
                                                        class="form-control select2">
                                                        <option value="">Select Compliances</option>
                                                        <option value="{{ encryptId(1) }}">Yes</option>
                                                        <option value="{{ encryptId(2) }}">No</option>
                                                    </select>
                                                </div>

                                                <div class="col-md-3 mb-3 form-input">
                                                    <label for="bu" class="form-label ">Business
                                                        Unit</label>
                                                    <select name="bu" class="form-control bu select2" id="bu">
                                                        <option value="" selected>Select Business Unit</option>
                                                        @foreach ($business_unit as $bu)
                                                            <option value="{{ $bu->id }}">
                                                                {{ $bu->businees_unit_name }}
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                </div>

                                                <div class="col-md-3 mb-3 form-input non_rapid_rail d-none">
                                                    <label for="location_id" class="form-label ">Location</label>
                                                    <select name="location_id" class="form-control location_id select2"
                                                        id="location_id">
                                                        <option value="" selected>Select Location</option>
                                                    </select>
                                                </div>

                                                <div class="col-md-3 mb-3 form-input rapid_rail d-none">
                                                    <label for="line_id" class="form-label ">Line</label>
                                                    <select name="line_id" class="form-control line_id select2"
                                                        id="line_id">
                                                        <option value="" selected>Select Line</option>
                                                    </select>
                                                </div>

                                                <div class="col-md-3 mb-3 form-input rapid_rail d-none">
                                                    <label for="type_id" class="form-label ">Type</label>
                                                    <select name="type_id" class="form-control type_id select2"
                                                        id="type_id">
                                                        <option value="" selected>Select Type</option>
                                                    </select>
                                                </div>

                                                <div class="col-md-3 mb-3 form-input rapid_rail d-none">
                                                    <label for="sub_location_id" class="form-label ">Sub Location</label>
                                                    <select name="sub_location_id"
                                                        class="form-control sub_location_id select2" id="sub_location_id">
                                                        <option value="" selected>Select Sub Location</option>
                                                    </select>
                                                </div>

                                                <div class="col-md-3 mb-3 form-input">
                                                    <label for="status"
                                                        class="form-label">{{ __('common.status') }}</label>
                                                    <select name="status" id="status" style="width: 100%"
                                                        class="form-control select2">
                                                        <option value="">Select Status</option>
                                                        <option value="{{ encryptId(1) }}">Legal Evaluated Pending
                                                        </option>
                                                        <option value="{{ encryptId(2) }}">Legal Evaluated Approved
                                                        </option>
                                                        <option value="{{ encryptId(3) }}">Legal Evaluated Reject
                                                        </option>
                                                        <option value="{{ encryptId(4) }}">Legal Recommended Approved
                                                        </option>
                                                        <option value="{{ encryptId(5) }}">Legal Recommended Reject
                                                        </option>
                                                        <option value="{{ encryptId(6) }}">Legal Form-closed
                                                        </option>
                                                        <option value="{{ encryptId(7) }}">Legal Approver Reject
                                                        </option>
                                                    </select>
                                                </div>

                                                <input type="hidden" name="legal_overall_status"
                                                    value="{{ $legal_overall_status ?? '' }}">
                                                <input type="hidden" name="month" value="{{ $month ?? '' }}">
                                                <input type="hidden" name="chart_type" value="{{ $chart_type ?? '' }}">
                                                <input type="hidden" name="location_id"
                                                    value="{{ $location_id ?? '' }}">
                                                <input type="hidden" name="main_bu_id" value="{{ $bu_id ?? '' }}">
                                                {{-- not dash_bu_id --}}
                                                <input type="hidden" name="main_line_id" value="{{ $line_id ?? '' }}">
                                                <input type="hidden" name="type_id" value="{{ $type_id ?? '' }}">
                                                <input type="hidden" name="act_id" value="{{ $legal_act_id ?? '' }}">
                                                {{-- not dash_act_id --}}
                                                <input type="hidden" name="datepickersearch"
                                                    value="{{ $datepickersearch ?? '' }}">
                                                <input type="hidden" name="enddatepickersearch"
                                                    value="{{ $enddatepickersearch ?? '' }}">



                                                <div class="col-md-3 mb-3 form-input">
                                                    <label for="datepickersearch" class="form-label">Created at Start
                                                        date</label>
                                                    <div class="input-group">

                                                        <input type="text" class="form-control date-reset"
                                                            id="datepickersearch" name="datepickersearch">
                                                        <span class="input-group-text">
                                                            <i class="fa fa-calendar-alt"></i>
                                                        </span>
                                                    </div>
                                                </div>
                                                <div class="col-md-3 mb-3 form-input">
                                                    <label for="enddatepickersearch" class="form-label">Created at End
                                                        date</label>
                                                    <div class="input-group">
                                                        <input type="text" class="form-control  date-reset"
                                                            id="enddatepickersearch" name="enddatepickersearch">
                                                        <span class="input-group-text">
                                                            <i class="fa fa-calendar-alt"></i>
                                                        </span>

                                                    </div>
                                                </div>

                                                <input type="hidden" name="is_dashboard" value="{{ $is_dashboard }}">
                                                <input type="hidden" name="form_status" value="{{ $form_status }}">
                                                <input type="hidden" name="chart_type" value="{{ $chart_type }}">
                                                <input type="hidden" name="legal_act_id" value="{{ $legal_act_id }}">



                                                <div class="col-md-3 mb-3 d-flex align-items-end gap-2">
                                                    <x-button-search class="me-2"></x-button-search>
                                                    <x-button-reset class="ms-1"></x-button-reset>
                                                </div>
                                                <div class="col-md-3 mb-3 d-flex align-items-end gap-2">
                                                    <label>
                                                        <input type="checkbox" id="saveStateCheckbox"
                                                            name="saveStateCheckbox" class="checkbox-reset"> Enable State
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
                                    class="table primary-table-bordered table-bordered table-striped display responsive nowrap w-100 mt-2 datatable-list">
                                    <thead class="thead-primary">
                                        <tr>
                                            <th>{{ __('common.sno') }}</th>
                                            <th>Legal Auto Id</th>
                                            <th>Act</th>
                                            <th>Business Unit</th>
                                            <th>Part</th>
                                            <th>Section</th>
                                            <th>Compliance</th>
                                            <th>{{ __('common.created_by') }}</th>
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


@stop


@push('script')
    <script type="text/javascript">
        $(document).on("change", "#bu", function() {
            bu_change();
        });


        function bu_change() {
            let bu_id = $("#bu").val();
            $(".location-group-data").each(function() {
                let parentDiv = $(this);

                if (bu_id == 1) {
                    parentDiv.find('.rapid_rail').removeClass('d-none');
                    parentDiv.find('.non_rapid_rail').addClass('d-none');
                } else {
                    parentDiv.find('.non_rapid_rail').removeClass('d-none');
                    parentDiv.find('.rapid_rail').addClass('d-none');
                }

                let departmentDropdown = parentDiv.find(".department_id");

                let locationDropdown = parentDiv.find(".location_id");
                let lineDropdown = parentDiv.find(".line_id");
                let typeDropdown = parentDiv.find(".type_id");
                let sublocationDropdown = parentDiv.find(".sub_location_id");

                let selectedDepartment = departmentDropdown.val();

                let selectedLocation = locationDropdown.val();
                let selectedLine = lineDropdown.val();
                let selectedType = typeDropdown.val();
                let selectedSubLocation = sublocationDropdown.val();

                locationDropdown.empty().append('<option value="" selected>Select Location</option>');
                lineDropdown.empty().append('<option value="" selected>Select Line</option>');
                typeDropdown.empty().append('<option value="" selected>Select Type</option>');
                sublocationDropdown.empty().append('<option value="" selected>Select Sub Location</option>');

                $.ajax({
                    url: '{{ admin_url('audit-management/audit-plan/get_location') }}',
                    type: "GET",
                    data: {
                        bu_id: bu_id
                    },
                    success: function(response) {
                        if (response.locations && response.locations.length > 0) {
                            $.each(response.locations, function(index, location) {
                                locationDropdown.append(
                                    `<option value="${location.id}">${location.location_name}</option>`
                                );
                            });
                            locationDropdown.val(selectedLocation).trigger(
                                "change");
                        }
                    },
                    error: function(xhr) {
                        console.error(xhr.responseText);
                    }
                });

                departmentDropdown.on("change", function() {
                    let dept_id = $(this).val();
                    auditeeDropdown.html('<option value="" selected>Select Auditee</option>');
                    $.ajax({
                        url: '{{ admin_url('audit-management/audit-plan/get_auditee') }}',
                        type: "GET",
                        data: {
                            dept_id: dept_id
                        },
                        success: function(response) {
                            if (response.auditee_id && response.auditee_id.length >
                                0) {
                                let options =
                                    '<option value="" selected>Select Auditee</option>';
                                $.each(response.auditee_id, function(index,
                                    auditee) {
                                    options +=
                                        `<option value="${auditee.id}">${auditee.name}</option>`;
                                });
                                auditeeDropdown.html(options);
                                auditeeDropdown.val(selectedAuditee).trigger(
                                    "change");
                            }
                        },
                        error: function(xhr) {
                            console.error(xhr.responseText);
                        }
                    });
                });
                departmentDropdown.val(selectedDepartment).trigger("change");


                $.ajax({
                    url: '{{ admin_url('audit-management/audit-plan/get_line') }}',
                    type: "GET",
                    data: {
                        bu_id: bu_id
                    },
                    success: function(response) {
                        if (response.lines && response.lines.length > 0) {
                            $.each(response.lines, function(index, line) {
                                lineDropdown.append(
                                    `<option value="${line.id}">${line.line_name}</option>`
                                );
                            });
                            lineDropdown.val(selectedLine).trigger(
                                "change");
                        }
                    },
                    error: function(xhr) {
                        console.error(xhr.responseText);
                    }
                });

                lineDropdown.on("change", function() {
                    let line_id = $(this).val();
                    typeDropdown.html(
                        '<option value="" selected>Select Type</option>');

                    $.ajax({
                        url: '{{ admin_url('audit-management/audit-plan/get_type') }}',
                        type: "GET",
                        data: {
                            bu_id: bu_id,
                            line_id: line_id
                        },
                        success: function(response) {
                            if (response.types && response.types.length > 0) {
                                let options =
                                    '<option value="" selected>Select Type</option>';

                                $.each(response.types, function(index, type) {
                                    options +=
                                        `<option value="${type.id}">${type.type_name}</option>`;
                                });

                                typeDropdown.html(
                                    options);
                                typeDropdown.val(selectedType).trigger(
                                    "change");
                            }
                        },
                        error: function(xhr) {
                            console.error(xhr.responseText);
                        }
                    });
                });

                typeDropdown.on("change", function() {
                    let type_id = $(this).val();
                    let line_id = lineDropdown.val();

                    sublocationDropdown.html('<option value="" selected>Select Sub Location</option>');

                    $.ajax({
                        url: '{{ admin_url('audit-management/audit-plan/get_sub_location') }}',
                        type: "GET",
                        data: {
                            bu_id: bu_id,
                            line_id: line_id,
                            type_id: type_id,
                        },
                        success: function(response) {
                            if (response.sub_locations && response.sub_locations.length > 0) {
                                let options =
                                    '<option value="" selected>Select Sub Location</option>';

                                $.each(response.sub_locations, function(index, sublocation) {
                                    options +=
                                        `<option value="${sublocation.id}">${sublocation.sub_location_name}</option>`;
                                });

                                sublocationDropdown.html(options);
                                sublocationDropdown.val(selectedSubLocation).trigger("change");
                            }
                        },
                        error: function(xhr) {
                            console.error(xhr.responseText);
                        }
                    });
                });

            });
        }

        $(document).ready(function() {
            var firstTh = $('.datatable-list thead th:first');
            firstTh.removeClass('sorting_asc');
        });

        var actmasterId = '{{ decryptId($id) }}'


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
                    url: "{{ admin_url('legal-register/legal-register-form/list/') }}" + actmasterId,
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
                    },
                    {
                        responsivePriority: 2,
                        targets: 1
                    },
                    {
                        responsivePriority: 3,
                        targets: 2
                    },
                    {
                        responsivePriority: 4,
                        targets: 8
                    },
                    {
                        responsivePriority: 5,
                        targets: 9
                    },
                    {
                        targets: 2,
                        createdCell: function(td) {
                            $(td).addClass('truncate');
                            $(td).attr('title', $(td).text());
                        }
                    }
                ],
                columns: [{
                        data: 'DT_RowIndex',
                        orderable: false,
                        searchable: true
                    },
                    {
                        data: 'act_form_auto_id',
                        name: 'Legal Auto Id'
                    },
                    {
                        data: 'legal_register_act_id',
                        name: 'Act'
                    },
                    {
                        data: 'main_bu_id',
                        name: 'businees_unit_name'
                    },
                    {
                        data: 'part',
                        name: 'part'
                    },
                    {
                        data: 'section',
                        name: 'section'
                    },
                    {
                        data: 'compliances',
                        name: 'compliances',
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
                                        "{{ admin_url('legal-register/legal-register-form/export/pdf/') }}" +
                                        actmasterId;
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
                                        "{{ admin_url('legal-register/legal-register-form/export/excel/') }}" +
                                        actmasterId;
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


            /* Delete Record */
            $(document).on('click', '.recordDelete', function() {
                var id = $(this).data('id');
                var login_id = $(this).data('login_id');

                var title = '{{ __('Do You want to Delete Legal Register Form Details') }}';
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
                            url: "{{ admin_url('legal-register/legal-register-form/delete') }}",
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
