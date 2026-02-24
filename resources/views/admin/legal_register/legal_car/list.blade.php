@extends('admin.layouts.layout')
@section('title', 'legal Register CAR List')
@section('pageurl', admin_url('legal-register/legal-register-car/list'))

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
        width: 40% !important;
    }

    .widmin {
        width: 8% !important;
    }

    .widmin-sno {
        width: 2% !important;
    }

    table.dataTable td.truncate {
        max-width: 150px;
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

                            <li class="breadcrumb-item" aria-current="page">Legal Register </li>
                            <li class="breadcrumb-item active" aria-current="page">Legal Register Car</li>
                            <li class="breadcrumb-item active" aria-current="page">Legal Register Car List</li>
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
                                        <h5 class="card-title">Legal Register Car List</h5>
                                    </div>
                                    <div class="ms-auto">

                                        <x-button-filter dataId="" class="search me-1"
                                            href=""></x-button-filter>
                                    </div>
                                </div>
                            </div>
                            <hr />

                            <div id="search" class="collapse">
                                <form action="" id="formsearch">
                                    <div class="card-body">
                                        <div class="col-md-12">
                                            <div class="row location-group-data">

                                                <div class="col-md-3 mb-3 form-input">
                                                    <label for="auto_id" class="form-label">Legal CAR ID</label>
                                                    <input type="text" name="auto_id" id="auto_id"
                                                        class="form-control input-box" placeholder="Legal CAR ID">
                                                </div>

                                                <div class="col-md-3 mb-3 form-input">
                                                    <label for="legal_form_auto_id" class="form-label">Legal Form Auto ID</label>
                                                    <input type="text" name="legal_form_auto_id" id="legal_form_auto_id"
                                                        class="form-control input-box" placeholder="Legal Form Auto ID">
                                                </div>

                                                <div class="col-md-3 mb-3 form-input">
                                                    <label for="legal_act_id" class="form-label ">Act List
                                                    </label>
                                                    <select name="legal_act_id" class="form-control legal_act_id select2"
                                                        id="legal_act_id">
                                                        <option value="" selected>Select Act</option>
                                                        @foreach ($actmaster as $act)
                                                            <option value="{{ $act->id }}">
                                                                {{ $act->act_name }}
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                </div>

                                                <div class="col-md-3 mb-3 form-input">
                                                    <label for="act_issued_by" class="form-label">Issued By</label>
                                                    <select name="act_issued_by" id="act_issued_by" style="width: 100%"
                                                        class="form-control select2">
                                                        <option value="">Select Issued By</option>

                                                    </select>
                                                </div>

                                                <div class="col-md-3 mb-3 form-input">
                                                    <label for="legal_date" class="form-label">Issued Date (From
                                                        date)</label>
                                                    <div class="input-group">
                                                        <input type="text"
                                                            class="form-control date-reset datepickersearch " id="from_date"
                                                            name="act_issue_start_date" placeholder="start Date">
                                                        <span class="input-group-text">
                                                            <i class="fa fa-calendar-alt"></i>
                                                        </span>
                                                    </div>
                                                </div>

                                                <div class="col-md-3 mb-3 form-input">
                                                    <label for="legal_date" class="form-label">Issued Date (To Date)</label>
                                                    <div class="input-group">
                                                        <input type="text"
                                                            class="form-control date-reset enddatepickersearch "
                                                            id="to_date" name="act_issue_end_date" placeholder="end Date">
                                                        <span class="input-group-text">
                                                            <i class="fa fa-calendar-alt"></i>
                                                        </span>
                                                    </div>
                                                </div>


                                                <div class="col-md-3 mb-3 form-input">
                                                    <label for="legal_date" class="form-label"> Targeted Date (From
                                                        Date)</label>
                                                    <div class="input-group">
                                                        <input type="text"
                                                            class="form-control  date-reset datepickersearch" id="from_date"
                                                            name="legal_targeted_start_date" placeholder="start Date">
                                                        <span class="input-group-text">
                                                            <i class="fa fa-calendar-alt"></i>
                                                        </span>
                                                    </div>
                                                </div>

                                                <div class="col-md-3 mb-3 form-input">
                                                    <label for="legal_date" class="form-label"> Targeted Date (To
                                                        Date)</label>
                                                    <div class="input-group">
                                                        <input type="text"
                                                            class="form-control  date-reset enddatepickersearch"
                                                            id="to_date" name="legal_targeted_end_date"
                                                            placeholder="End Date">
                                                        <span class="input-group-text">
                                                            <i class="fa fa-calendar-alt"></i>
                                                        </span>
                                                    </div>
                                                </div>

                                                <div class="col-md-3 mb-3 form-input">
                                                    <label for="bu" class="form-label ">Business
                                                        Unit</label>
                                                    <select name="bu" class="form-control bu select2"
                                                        id="bu">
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

                                                <input type="hidden" name="legal_overall_status" value="{{$legal_overall_status}}">
                                                <input type="hidden" name="chart_type" value="{{$chart_type}}">
                                                <input type="hidden" name="month" value="{{$month}}">
                                                <input type="hidden" name="legal_act_bu_id" value="{{$legal_act_bu_id}}">
                                                <input type="hidden" name="legal_car_status_wise" value="{{$legal_car_status_wise}}">
                                                <input type="hidden" name="legal_form_open_close" value="{{$legal_form_open_close}}">
                                                <input type="hidden" name="legal_car_aging_status" value="{{$legal_car_aging_status}}">
                                                <input type="hidden" name="dash_bu_id" value="{{ $bu_id }}">
                                                <input type="hidden" name="dash_location_id" value="{{ $location_id }}">
                                                <input type="hidden" name="dash_line_id" value="{{ $line_id }}">
                                                <input type="hidden" name="dash_type_id" value="{{ $type_id }}">
                                                <input type="hidden" name="dash_act_id" value="{{ $act_id }}">
                                                <input type="hidden" name="dash_datepickersearch" value="{{ $datepickersearch }}">
                                                <input type="hidden" name="dash_enddatepickersearch" value="{{ $enddatepickersearch }}">

                                                <div class="col-md-3 mb-3 form-input">
                                                    <label for="status"
                                                        class="form-label">{{ __('common.status') }}</label>
                                                    <select name="status" id="status" style="width: 100%"
                                                        class="form-control select2">
                                                        <option value="">Select Status</option>
                                                        <option value="{{ encryptId(1) }}">CAR Pending
                                                        </option>
                                                        <option value="{{ encryptId(2) }}">Responsible Person Action
                                                            Pending
                                                        </option>
                                                        <option value="{{ encryptId(3) }}">Responsible Person Accepted
                                                        </option>
                                                        <option value="{{ encryptId(4) }}">Responsible Person Rejected
                                                        </option>
                                                        <option value="{{ encryptId(5) }}">First Level Approval Pending
                                                        </option>
                                                        <option value="{{ encryptId(6) }}">First Level Approver Approved
                                                            -
                                                            Closed
                                                        </option>
                                                        <option value="{{ encryptId(7) }}">First Level Approver Rejected
                                                        </option>
                                                        <option value="{{ encryptId(8) }}">Irrelevent - Closed
                                                        </option>
                                                        <option value="{{ encryptId(9) }}">Duplicate - Closed
                                                        </option>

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
                                            <th>CAR ID</th>
                                            <th>Legal Form ID</th>
                                            <th>Act Name</th>
                                            <th>Business Unit</th>
                                            <th>Issued By</th>
                                            <th>Issued Date</th>
                                            <th>Targeted Date</th>
                                            <th>{{ __('common.status') }}</th>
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
                    url: "{{ admin_url('legal-register/legal-register-car/list') }}",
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
                        targets:3
                    },
                    {
                        responsivePriority: 5,
                        targets: 11
                    },
                    {
                        responsivePriority: 6,
                        targets: 8
                    },
                    {
                        responsivePriority: 7,
                        targets: 4
                    },
                    {
                        targets: 3,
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
                        data: 'auto_id',
                        name: 'auto_id'
                    },
                    {
                        data: 'act_form_auto_id',
                        name: 'act_form_auto_id'
                    },
                    {
                        data: 'legal_act_name_id',
                        name: 'legal_act_name_id'
                    },
                    {
                        data: 'bu_id',
                        name: 'bu_id'
                    },
                    {
                        data: 'act_issued_by',
                        name: 'act_issued_by'
                    },
                    {
                        data: 'act_issue_date',
                        name: 'act_issue_date'
                    },
                    {
                        data: 'legal_targeted_date',
                        name: 'legal_targeted_date'
                    },

                    {
                        data: 'legal_car_status',
                        name: 'legal_car_status'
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
                    },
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
                                        "{{ admin_url('legal-register/legal-register-car/export/pdf') }}";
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
                                        "{{ admin_url('legal-register/legal-register-car/export/excel') }}";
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
                    var title = '{{ 'Do You want to In-Activate Incidnt CAR' }}';
                    var text = '{{ __('common.inactive') }}';
                    var btncolor = '#dc3545'

                } else {
                    var title = '{{ 'Do You want to Activate Incidnt CAR' }}';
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
                            url: "{{ admin_url('legal-register/legal-register-car/status') }}",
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

            delete
            $(document).on('click', '.recordDelete', function() {
                var id = $(this).data('id');
                var login_id = $(this).data('login_id');

                var title = '{{ 'Are you sure to delete the selected record?' }}';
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
                            url: "{{ admin_url('legal-register/legal-register-car/delete') }}",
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
                                        text: 'Incidnt CAR Deletion Failed: Module Dependencies Exist.',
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

        $(document).ready(function() {

            $('#act_issued_by').select2({
                ajax: {
                    url: "{{ admin_url('legal-register/legal-register-car/employee-list') }}",
                    dataType: 'json',
                    delay: 250,
                    type: 'GET',
                    data: function(params) {
                        return {
                            search: params.term
                        };
                    },
                    processResults: function(data) {
                        return {
                            results: $.map(data, function(item) {
                                return {
                                    id: item.id,
                                    text: item.text
                                };
                            })
                        };
                    }
                },
                placeholder: 'Select Reported by',
                minimumInputLength: 3
            });

        });
    </script>
@endpush
