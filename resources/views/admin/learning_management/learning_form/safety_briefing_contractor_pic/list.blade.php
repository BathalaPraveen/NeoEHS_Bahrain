@extends('admin.layouts.layout')
@section('title', 'Safety Briefing By Contractor PIC')
@section('pageurl', admin_url('learning-management/learning-form/safety-briefing-by-contractor-pic/list'))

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
                            <li class="breadcrumb-item" aria-current="page">Learning Management</li>
                            <li class="breadcrumb-item" aria-current="page">Learning Form</li>
                            <li class="breadcrumb-item active" aria-current="page">Safety Briefing Contractor PIC</li>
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
                                        <h5 class="card-title">Safety Briefing Contractor PIC</h5>
                                    </div>
                                    <div class="ms-auto">


                                        <x-button-add
                                            href="{{ admin_url('learning-management/learning-form/safety-briefing-by-contractor-pic/add') }}"
                                            dataId="" class=""></x-button-add>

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
                                                    <label for="safety_brief_auto_id" class="form-label">Safety Briefing
                                                        Id</label>
                                                    <select name="safety_brief_auto_id" id="safety_brief_auto_id"
                                                        class=" form-control select2" style="width: 100%">
                                                        <option value="">Select Safety Briefing Id</option>
                                                        @foreach ($safetyBriefAudtoId as $sbid)
                                                            <option value="{{ encryptId($sbid->safety_briefing_auto_id) }}">
                                                                {{ $sbid->safety_briefing_auto_id }}
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                </div>

                                                <div class="col-md-3 mb-3 form-input">
                                                    <label for="contractor_company_name" class="form-label ">Company
                                                        Name</label>
                                                    <select name="contractor_company_name" id="contractor_company_name"
                                                        class=" form-control select2" style="width: 100%">
                                                        <option value="">Select Company Name</option>
                                                        @foreach ($getContractorCompany as $companyName)
                                                            <option value="{{ $companyName->company_name }}">
                                                                {{ $companyName->company_name }}
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                </div>

                                                <input type="hidden" name="status" value="{{ $status }}">

                                                <div class="col-md-3 mb-3 form-input">
                                                    <label for="title_project_job_award" class="form-label">Title/Project of
                                                        Job Awarded</label>
                                                    <select name="title_project_job_award" id="title_project_job_award"
                                                        class=" form-control select2" style="width: 100%">
                                                        <option value="">Select Title/Project of Job Awarded</option>
                                                        @foreach ($getTitleProjectAward as $tpa)
                                                            <option value="{{ $tpa->title_project_job_awarded }}">
                                                                {{ $tpa->title_project_job_awarded }}
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                </div>

                                                {{-- <div class="col-md-3 mb-3 form-input">
                                                    <label for="location" class="form-label ">Location</label>
                                                    <select name="location" id="location" class=" form-control select2"
                                                        style="width: 100%">
                                                        <option value="">Select Location</option>
                                                        @foreach ($getLocation as $loc)
                                                            <option value="{{ $loc->location }}">
                                                                {{ getLocationName($loc->location) }}
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                </div> --}}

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


                                                {{-- <div class="col-md-3 mb-3 form-input">
                                                    <label for="safety_brief_type" class="form-label">Safety briefing
                                                        type</label>
                                                    <select name="safety_brief_type" id="safety_brief_type"
                                                        style="width: 100%" class="form-control select2">
                                                        <option value="">Select Safety briefing type</option>
                                                        <option value="{{ encryptId(1) }}">Online</option>
                                                        <option value="{{ encryptId(2) }}">Physical</option>
                                                    </select>
                                                </div> --}}

                                                <input type="hidden" name="bu_status"
                                                    value="{{ $bu_id ? encryptId($bu_id) : '' }}">
                                                <input type="hidden" name="month" value="{{ $month }}">
                                                <input type="hidden" name="chart_type" value="{{ $chart_type }}">
                                                <input type="hidden" name="location_id" value="{{ $location_id }}">
                                                <input type="hidden" name="card_status" value="{{ $card_status }}">
                                                <input type="hidden" name="bussiness_unit" value="{{ $bu_status }}">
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
                                            <th>{{ __('learning_management.safety_briefing_id') }}</th>
                                            <th>{{ __('learning_management.company_name') }}</th>
                                            <th>{{ __('learning_management.title_project_job_awarded') }}</th>
                                            <th>{{ __('common.date') }}</th>
                                            <th>{{ __('common.status') }}</th>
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
                    url: "{{ admin_url('learning-management/learning-form/safety-briefing-by-contractor-pic/list') }}",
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
                columns: [{
                        data: 'DT_RowIndex',
                        orderable: false,
                        searchable: true
                    },
                    {
                        data: 'safety_briefing_auto_id',
                        name: 'safety_briefing_auto_id'
                    },
                    {
                        data: 'company_name',
                        name: 'company_name'
                    },
                    {
                        data: 'title_project_job_awarded',
                        name: 'title_project_job_awarded'
                    },
                    {
                        data: 'start_date',
                        name: 'start_date'
                    },
                    {
                        data: 'contractor_pic_form_status',
                        name: 'contractor_pic_form_status'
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
                        className: 'mb-3',
                        text: '{{ __('common.export') }}',
                        buttons: [{
                                extend: 'pdf',
                                text: '{{ __('common.pdf') }}',
                                action: function(e, dt, button, config) {
                                    var searchValue = $('#datatable-list_filter input').val();
                                    var formData = $('#formsearch').serialize();
                                    var exportUrl =
                                        "{{ admin_url('learning-management/learning-form/safety-briefing-by-contractor-pic/export/pdf') }}";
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
                                        "{{ admin_url('learning-management/learning-form/safety-briefing-by-contractor-pic/export/excel') }}";
                                    window.location.href = exportUrl + '?search=' + searchValue + '&' +
                                        formData;
                                }
                            }
                        ]
                    },
                    {
                        className: 'mb-3',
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
                    var title = '{{ 'Do You want to In-Activate Safety Briefing Material Details' }}';
                    var text = '{{ __('common.inactive') }}';
                    var btncolor = '#dc3545'

                } else {
                    var title = '{{ 'Do You want to Activate Safety Briefing Material Details' }}';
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
                            url: "{{ admin_url('learning-management/learning-form/safety-briefing-by-contractor-pic/status') }}",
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



        /* Delete Record */

        $(document).on('click', '.recordDelete', function() {

            var id = $(this).data('id');
            var login_id = $(this).data('login_id');

            var title = '{{ 'Do You want to Delete Checklist Subtype Details' }}';
            var text = '{{ __('common.delete') }}';
            var btncolor = '#dc3545';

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
                        url: "{{ admin_url('learning-management/learning-form/safety-briefing-by-contractor-pic/delete') }}",
                        type: 'post',
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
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
                                    toast.addEventListener('mouseenter', Swal
                                        .stopTimer);
                                    toast.addEventListener('mouseleave', Swal
                                        .resumeTimer);
                                }
                            });

                            Toast.fire({
                                icon: 'success',
                                title: response.msg
                            });

                            var table = $('#datatable-list')
                                .DataTable();
                            table.draw();
                        },
                        error: function(data) {
                            if (data.status === 406 && data.responseJSON.msg ===
                                'module_exits') {
                                Swal.fire({
                                    icon: 'error',
                                    title: 'Error',
                                    text: 'Checklist Sub Type Deletion Failed: Module Dependencies Exist.',
                                });
                            } else {
                                $.notify(data.responseJSON.msg, "error");
                            }
                        }
                    });
                } else if (result.isDenied) {
                    Swal.fire('Something went wrong', '', 'info');
                }
            });

        });
    </script>
@endpush
