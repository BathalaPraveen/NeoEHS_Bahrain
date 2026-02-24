@extends('admin.layouts.layout')
@section('title', 'Learning Management Dashboard')
@section('pageurl', admin_url('learning-management/learning-form/dashboard'))

@section('content')
    @push('style')
    @endpush

    <div class="main-content app-content">
        <div class="container-fluid">
            <!-- Breadcrumb Section -->
            <div class="card page-breadcrumb d-none d-sm-flex p-2 mb-3">
                <div class="card-body">
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb mb-0 p-0">
                            <li class="breadcrumb-item">
                                <a href="{{ admin_url('home') }}"><i class="bx bx-home-alt"></i></a>
                            </li>
                            <li class="breadcrumb-item" aria-current="page">Learning Management</li>
                            <li class="breadcrumb-item active" aria-current="page">Learning Management Dashboard</li>
                        </ol>
                    </nav>
                </div>
            </div>

            <!-- Filter Section -->
            <div class="card">
                <div class="card mainCard">
                    <div class="card-header d-flex justify-content-between">
                        <h5 class="card-title">Learning Management Dashboard</h5>
                        <div class="ms-auto">
                            <x-button-filter dataId="" class="search me-1" href=""></x-button-filter>
                        </div>
                    </div>
                    <div class="card-body">
                        <div id="search" class="collapse">
                            <form action="" id="formsearch" autocomplete="off">
                                <div class="card-body">
                                    <div class="col-md-12">
                                        <div class="row location-group-data">

                                            <div class="col-md-3 mb-3 form-input">
                                                <label for="bu_id" class="form-label ">Business
                                                    Unit</label>
                                                <select name="bu_id" class="form-control bu_id select2" id="bu_id">
                                                    <option value="" selected>Select Business Unit</option>
                                                    @foreach ($business_units as $bu)
                                                        <option value="{{ $bu->id }}">{{ $bu->businees_unit_name }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                                @error('bu_id')
                                                    <div class="text-danger">{{ $message }}</div>
                                                @enderror
                                            </div>

                                            <div class="col-md-3 mb-3 form-input non_rapid_rail d-none">
                                                <label for="location_id" class="form-label ">Location</label>
                                                <select name="location_id" class="form-control location_id select2"
                                                    id="location_id">
                                                    <option value="" selected>Select Location</option>
                                                </select>
                                                @error('location_id')
                                                    <div class="text-danger">{{ $message }}</div>
                                                @enderror
                                            </div>

                                            <div class="col-md-3 mb-3 form-input rapid_rail d-none">
                                                <label for="line_id" class="form-label ">Line</label>
                                                <select name="line_id" class="form-control line_id select2" id="line_id">
                                                    <option value="" selected>Select Line</option>
                                                </select>
                                                @error('line_id')
                                                    <div class="text-danger">{{ $message }}</div>
                                                @enderror
                                            </div>

                                            <div class="col-md-3 mb-3 form-input rapid_rail d-none">
                                                <label for="type_id" class="form-label ">Type</label>
                                                <select name="type_id" class="form-control type_id select2" id="type_id">
                                                    <option value="" selected>Select Type</option>
                                                </select>
                                                @error('type_id')
                                                    <div class="text-danger">{{ $message }}</div>
                                                @enderror
                                            </div>

                                            <div class="col-md-3 mb-3 form-input">
                                                <label for="datepickersearch" class="form-label">Created at Start
                                                    date</label>
                                                <div class="input-group">
                                                    <input type="text" class="form-control date-reset"
                                                        id="datepickersearch" name="datepickersearch" autocomplete="off">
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
                                                        id="enddatepickersearch" name="enddatepickersearch"
                                                        autocomplete="off">
                                                    <span class="input-group-text">
                                                        <i class="fa fa-calendar-alt"></i>
                                                    </span>

                                                </div>
                                            </div>

                                            {{-- <div class="col-md-3 mb-3 form-input">
                                            <label for="monthpickersearch" class="form-label">Created at Start
                                                Month</label>
                                            <div class="input-group">

                                                <input type="text" class="form-control date-reset date-month"
                                                    id="monthpickersearch" name="monthpickersearch" autocomplete="off">
                                                <span class="input-group-text">
                                                    <i class="fa fa-calendar-alt"></i>
                                                </span>
                                            </div>
                                        </div>

                                        <div class="col-md-3 mb-3 form-input">
                                            <label for="yearpickersearch" class="form-label">Created at Start
                                                Year</label>
                                            <div class="input-group">

                                                <input type="text" class="form-control date-reset date-year"
                                                    id="yearpickersearch" name="yearpickersearch" autocomplete="off">
                                                <span class="input-group-text">
                                                    <i class="fa fa-calendar-alt"></i>
                                                </span>
                                            </div>
                                        </div> --}}

                                            <div class="col-md-3 mb-3 d-flex align-items-end gap-2">
                                                <button type="submit" class="btn search-btn" id="searchBtn">
                                                    Search
                                                </button>
                                                <x-button-reset class="ms-1"></x-button-reset>
                                            </div>

                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

                {{-- Learning Management --}}
                <div class="col-md-12 mb-3 p-1">
                    <div class="card radius-10 p-2">
                        <div class="">
                            <div class="card mainCard">
                                <div class="card-header d-flex justify-content-between">
                                    <h5 class="card-title">Contractor PIC Request</h5>
                                </div>
                            </div>
                            <div class="row">

                                <!-- HSE Approve Pending -->
                                <div class="col col-md-4 hse_approval_pending" style="cursor: pointer;">
                                    <div class="card card-dashboard-1 radius-10 p-2 custom-shadow">
                                        <div class="card-body">
                                            <div class="d-flex align-items-center">
                                                <div>
                                                    <p class="mb-0 text-primary fw-bold">HSE Approve Pending</p>
                                                    <h4 class="my-1 count-value text-black" id="hse_approval_pending">
                                                        0
                                                    </h4>
                                                </div>
                                                <div class="widgets-icons text-white ms-auto rounded-1 d-flex align-items-center justify-content-center"
                                                    style="background: #536bf5; width: 40px; height: 40px;">
                                                    <i class="fa-regular fa-hourglass-half fs-5"></i>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>


                                <!-- HSE Approved -->
                                <div class="col col-md-4 mb-4 hse_approved" style="cursor: pointer;">
                                    <div class="card card-dashboard-2 radius-10 p-2 custom-shadow">
                                        <div class="card-body">
                                            <div class="d-flex align-items-center">
                                                <div>
                                                    <p class="mb-0 text-primary fw-bold">HSE Approved</p>
                                                    <h4 class="my-1 count-value text-black" id="hse_approved">0</h4>
                                                </div>
                                                <div class="widgets-icons text-white ms-auto rounded-1 d-flex align-items-center justify-content-center"
                                                    style="background: #536bf5; width: 40px; height: 40px;">
                                                    <i class="fas fa-check-circle fs-5"></i>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="col col-md-4 mb-4 hse_rejected" style="cursor: pointer;">
                                    <div class="card card-dashboard-2 radius-10 p-2 custom-shadow">
                                        <div class="card-body">
                                            <div class="d-flex align-items-center">
                                                <div>
                                                    <p class="mb-0 text-primary fw-bold">HSE Rejected</p>
                                                    <h4 class="my-1 count-value text-black" id="hse_rejected">0</h4>
                                                </div>
                                                <div class="widgets-icons text-white ms-auto rounded-1 d-flex align-items-center justify-content-center"
                                                    style="background: #536bf5; width: 40px; height: 40px;">
                                                    <i class="fa-solid fa-ban fs-5"></i>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>


            {{-- chart --}}
            <div class="row">
                {{-- <div class="col-md-6 mb-3">
                    <div class="card radius-10 border-top border-0 border-4 border-primary">
                        <div class="card-header">
                            <h5 class="card-title"> Learning Month Wise Report</h5>
                        </div>
                        <div class="card-body" id="learningmonthreport"></div>
                    </div>
                </div>

                <div class="col-md-6 mb-3">
                    <div class="card radius-10 border-top border-0 border-4 border-primary">
                        <div class="card-header">
                            <h5 class="card-title">Learning Status Wise Report</h5>
                        </div>
                        <div class="card-body" id="learningstatusreport"></div>
                    </div>
                </div> --}}


            </div>
            <div class="row">
                <div class="col-md-6 mb-3">
                    <div class="card radius-10 border-top border-0 border-4 border-primary">
                        <div class="card-header">
                            <h5 class="card-title"> Business Units - Counts</h5>
                        </div>
                        <div class="card-body" id="learningbubasedcounts"></div>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="card radius-10 card-8-gradient">
                        <div class="card-header">
                            <h5 class="card-title">Quiz Status
                            </h5>
                        </div>
                        <div class="card-body d-flex justify-content-end align-items-end" id="quizstatuswise"
                            style="min-height: 400px;"></div>

                    </div>
                </div>




            </div>
            <div class="row">
                <div class="col-md-12">
                    <div class="card radius-10 card-8-gradient">
                        <div class="card-header">
                            <h5 class="card-title">Month Wise Safety Briefing Contractor PIC
                            </h5>
                        </div>
                        <div class="card-body d-flex justify-content-end align-items-end" id="monthwiseContractorPic"
                            style="min-height: 400px;"></div>

                    </div>
                </div>
            </div>
        </div>
    </div>

    @push('script')
        <script type="text/javascript">
            $(document).on("change", "#bu_id", function() {
                bu_change();
            });

            function bu_change() {
                let bu_id = $("#bu_id").val();
                $(".location-group-data").each(function() {
                    let parentDiv = $(this);

                    if (bu_id == 1) {
                        parentDiv.find('.rapid_rail').removeClass('d-none');
                        parentDiv.find('.non_rapid_rail').addClass('d-none');
                    } else {
                        parentDiv.find('.non_rapid_rail').removeClass('d-none');
                        parentDiv.find('.rapid_rail').addClass('d-none');
                    }

                    let locationDropdown = parentDiv.find(".location_id");
                    let lineDropdown = parentDiv.find(".line_id");
                    let typeDropdown = parentDiv.find(".type_id");
                    let sub_locationDropdown = parentDiv.find(".sub_location_id");

                    let selectedLocation = locationDropdown.val();
                    let selectedLine = lineDropdown.val();
                    let selectedType = typeDropdown.val();
                    let selectedSubLocation = sub_locationDropdown.val();

                    locationDropdown.empty().append('<option value="" selected>Select Location</option>');
                    lineDropdown.empty().append('<option value="" selected>Select Line</option>');
                    typeDropdown.empty().append('<option value="" selected>Select Type</option>');
                    sub_locationDropdown.empty().append('<option value="" selected>Select Sub Location</option>');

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
                        sub_locationDropdown.html(
                            '<option value="" selected>Select Sub Location</option>');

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
                        sub_locationDropdown.html(
                            '<option value="" selected>Select Sub Location</option>');

                        $.ajax({
                            url: '{{ admin_url('audit-management/audit-plan/get_sub_location') }}',
                            type: "GET",
                            data: {
                                bu_id: bu_id,
                                line_id: line_id,
                                type_id: type_id
                            },
                            success: function(response) {
                                if (response.sub_locations && response.sub_locations
                                    .length > 0) {
                                    let options =
                                        '<option value="" selected>Select Sub Location</option>';

                                    $.each(response.sub_locations, function(index,
                                        sub_location) {
                                        options +=
                                            `<option value="${sub_location.id}">${sub_location.sub_location_name}</option>`;
                                    });

                                    sub_locationDropdown.html(
                                        options);
                                    sub_locationDropdown.val(selectedSubLocation)
                                        .trigger(
                                            "change");
                                }
                            },
                            error: function(xhr) {
                                console.error(xhr.responseText);
                            }
                        });
                    });
                });
            }

            function quizRedirectUrl() {
                let Fromdate = $('#datepickersearch').val();
                let Todate = $('#enddatepickersearch').val();
                let bu_unit = $('#bu_id').val();
                let line_id = $('#line_id').val();
                let type_id = $('#type_id').val();
                let location_id = $('#location_id').val();

                let form = $('<form>', {
                    method: 'POST',
                    action: "{{ admin_url('learning-management/learning-form/quiz/list') }}"
                });

                form.append($('<input>', {
                    type: 'hidden',
                    name: '_token',
                    value: "{{ csrf_token() }}"
                }));



                form.append($('<input>', {
                    type: 'hidden',
                    name: 'datepickersearch',
                    value: Fromdate
                }));

                form.append($('<input>', {
                    type: 'hidden',
                    name: 'enddatepickersearch',
                    value: Todate
                }));
                form.append($('<input>', {
                    type: 'hidden',
                    name: 'bu_id',
                    value: bu_unit
                }));
                form.append($('<input>', {
                    type: 'hidden',
                    name: 'line_id',
                    value: line_id
                }));

                form.append($('<input>', {
                    type: 'hidden',
                    name: 'type_id',
                    value: type_id
                }));

                form.append($('<input>', {
                    type: 'hidden',
                    name: 'location_id',
                    value: location_id
                }));

                $('body').append(form);
                form.submit();
            }

            function redirectchartUrl(chart_type, id, url) {
                let Fromdate = $('#datepickersearch').val();
                let Todate = $('#enddatepickersearch').val();
                let bu_unit = $('#bu_id').val();
                let line_id = $('#line_id').val();
                let type_id = $('#type_id').val();
                let location_id = $('#location_id').val();

                let form = $('<form>', {
                    method: 'POST',
                    action: url
                });


                form.append($('<input>', {
                    type: 'hidden',
                    name: '_token',
                    value: "{{ csrf_token() }}"
                }));

                form.append($('<input>', {
                    type: 'hidden',
                    name: chart_type,
                    value: id
                }));

                form.append($('<input>', {
                    type: 'hidden',
                    name: 'datepickersearch',
                    value: Fromdate
                }));
                form.append($('<input>', {
                    type: 'hidden',
                    name: 'enddatepickersearch',
                    value: Todate
                }));
                form.append($('<input>', {
                    type: 'hidden',
                    name: 'bu_id',
                    value: bu_unit
                }));
                form.append($('<input>', {
                    type: 'hidden',
                    name: 'line_id',
                    value: line_id
                }));
                form.append($('<input>', {
                    type: 'hidden',
                    name: 'type_id',
                    value: type_id
                }));
                form.append($('<input>', {
                    type: 'hidden',
                    name: 'location_id',
                    value: location_id
                }));

                $('body').append(form);
                form.submit();
            }

            var hse_approved = '{{ encryptId(SAFETY_BRIEFING_HSE_BU_APPROVED) }}';
            var hse_approval_pending = '{{ encryptId(WAITING_FOR_HSE_BU_APPROVAL) }}';
            var hse_rejected = '{{ encryptId(SAFETY_BRIEFING_HSE_BU_REJECTED) }}';

            var incident_notification_url =
                "{{ admin_url('learning-management/learning-form/safety-briefing-by-contractor-pic/list') }}";
            $('.hse_approval_pending').on('click', function() {
                var url = incident_notification_url;
                redirecttoLearningCard(hse_approval_pending);
            });
            $('.hse_approved').on('click', function() {
                var url = incident_notification_url;
                redirecttoLearningCard(hse_approved);
            });
            $('.hse_rejected').on('click', function() {
                var url = incident_notification_url;
                redirecttoLearningCard(hse_rejected);
            });


            function redirecttoLearningCard(id) {
                let Fromdate = $('#datepickersearch').val();
                let Todate = $('#enddatepickersearch').val();
                let bu_unit = $('#bu_id').val();
                let line_id = $('#line_id').val();
                let type_id = $('#type_id').val();
                let location_id = $('#location_id').val();

                let form = $('<form>', {
                    method: 'POST',
                    action: "{{ admin_url('learning-management/learning-form/safety-briefing-by-contractor-pic/list') }}"
                });


                form.append($('<input>', {
                    type: 'hidden',
                    name: '_token',
                    value: "{{ csrf_token() }}"
                }));

                form.append($('<input>', {
                    type: 'hidden',
                    name: 'card_status',
                    value: id
                }));

                form.append($('<input>', {
                    type: 'hidden',
                    name: 'datepickersearch',
                    value: Fromdate
                }));
                form.append($('<input>', {
                    type: 'hidden',
                    name: 'enddatepickersearch',
                    value: Todate
                }));
                form.append($('<input>', {
                    type: 'hidden',
                    name: 'bu_id',
                    value: bu_unit
                }));
                form.append($('<input>', {
                    type: 'hidden',
                    name: 'line_id',
                    value: line_id
                }));
                form.append($('<input>', {
                    type: 'hidden',
                    name: 'type_id',
                    value: type_id
                }));
                form.append($('<input>', {
                    type: 'hidden',
                    name: 'location_id',
                    value: location_id
                }));

                $('body').append(form);
                form.submit();
            }

            $(document).ready(function() {
                // DisplayLearningStatusWiseReport();
                // DisplayLearningMonthWiseReport();
                LoadLearningbubasedcounts();
                DisplayLearningCardStatus();
                QuizStatusWise();
                getMonthwiseContractorPic();




                function QuizStatusWise(Fromdate = "", Todate = "", bu_unit = "", line_id = "", type_id = "",
                    location_id = "") {
                    var url =
                        '{{ admin_url('learning-management/learning-form/dashboard/display-quizStatus') }}';
                    $('#quizstatuswise').html('');
                    $.ajax({
                        type: 'get',
                        url: url,
                        data: {
                            Fromdate: Fromdate,
                            Todate: Todate,
                            bu_unit: bu_unit,
                            line_id: line_id,
                            type_id: type_id,
                            location_id: location_id,
                        },
                        cache: false,
                        success: function(dataAjx) {
                            $('#quizstatuswise').html(dataAjx);


                        },
                    });
                }

                function getMonthwiseContractorPic(Fromdate = "", Todate = "", bu_unit = "", line_id = "", type_id = "",
                    location_id = "") {
                    var url =
                        '{{ admin_url('learning-management/learning-form/dashboard/display-monthwiseContractorPic') }}';
                    $('#monthwiseContractorPic').html('');
                    $.ajax({
                        type: 'get',
                        url: url,
                        data: {
                            Fromdate: Fromdate,
                            Todate: Todate,
                            bu_unit: bu_unit,
                            line_id: line_id,
                            type_id: type_id,
                            location_id: location_id,
                        },
                        cache: false,
                        success: function(dataAjx) {
                            $('#monthwiseContractorPic').html(dataAjx);


                        },
                    });
                }


                function LoadLearningbubasedcounts(Fromdate = "", Todate = "", bu_unit = "", line_id = "", type_id = "",
                    location_id = "") {
                    var url = '{{ admin_url('learning-management/learning-form/dashboard/Learningbubasedcounts') }}';
                    $('#learningbubasedcounts').html('');
                    $.ajax({
                        type: 'get',
                        url: url,
                        data: {
                            Fromdate: Fromdate,
                            Todate: Todate,
                            bu_unit: bu_unit,
                            line_id: line_id,
                            type_id: type_id,
                            location_id: location_id,
                        },
                        cache: false,
                        success: function(dataAjx) {
                            $('#learningbubasedcounts').html(dataAjx);
                        }
                    });
                }



                function DisplayLearningCardStatus(Fromdate = "", Todate = "", bu_unit = "", line_id = "",
                    type_id = "", location_id = "", ) {
                    var url =
                        '{{ admin_url('learning-management/learning-form/dashboard/DisplayLearningCardStatus') }}';


                    $('#hse_approved').html('');
                    $('#hse_approval_pending').html('');
                    $('#hse_rejected').html('');

                    $.ajax({
                        type: 'get',
                        url: url,
                        data: {
                            Fromdate: Fromdate,
                            Todate: Todate,
                            bu_unit: bu_unit,
                            line_id: line_id,
                            type_id: type_id,
                            location_id: location_id,
                        },
                        cache: false,
                        success: function(response) {
                            var buStatusData = response.learning_form_status;
                            $('#hse_approved').text(buStatusData[
                                'hse_approved' ||
                                '0']);
                            $('#hse_approval_pending').text(buStatusData[
                                'hse_approval_pending' ||
                                '0']);
                            $('#hse_rejected').text(buStatusData['hse_rejected' ||
                                '0']);
                        },
                        error: function(xhr, status, error) {
                            console.error("Error fetching data: ", error);
                        }
                    });
                }

                //dashboard
                // function DisplayLearningMonthWiseReport(Fromdate = "", Todate = "", Month = "", Year = "") {
                //     var url =
                //         '{{ admin_url('learning-management/learning-form/dashboard/DisplayLearningMonthWise') }}';
                //     $('#learningmonthreport').html('');
                //     $.ajax({
                //         type: 'get',
                //         url: url,
                //         data: {
                //             Fromdate: Fromdate,
                //             Todate: Todate,
                //             Month: Month,
                //             Year: Year,
                //         },
                //         cache: false,
                //         success: function(dataAjx) {
                //             $('#learningmonthreport').html(dataAjx);

                //         },
                //     });
                // }


                // function DisplayLearningStatusWiseReport(Fromdate = "", Todate = "", Month = "", Year = "") {
                //     var url =
                //         '{{ admin_url('learning-management/learning-form/dashboard/DisplayLearningStatusWise') }}';
                //     $('#learningstatusreport').html('');
                //     $.ajax({
                //         type: 'get',
                //         url: url,
                //         data: {
                //             Fromdate: Fromdate,
                //             Todate: Todate,
                //             Month: Month,
                //             Year: Year,
                //         },
                //         cache: false,
                //         success: function(dataAjx) {
                //             $('#learningstatusreport').html(dataAjx);

                //         },
                //     });
                // }

                function filterDashboard() {
                    let Fromdate = $('#datepickersearch').val();
                    let Todate = $('#enddatepickersearch').val();
                    let Month = $('#monthpickersearch').val();
                    let Year = $('#yearpickersearch').val();
                    let bu_unit = $('#bu_id').val();
                    let line_id = $('#line_id').val();
                    let type_id = $('#type_id').val();
                    let location_id = $('#location_id').val();

                    // DisplayLearningMonthWiseReport(Fromdate, Todate, Month, Year);
                    // DisplayLearningStatusWiseReport(Fromdate, Todate, Month, Year);
                    LoadLearningbubasedcounts(Fromdate, Todate, bu_unit, line_id, type_id, location_id);
                    QuizStatusWise(Fromdate, Todate, bu_unit, line_id, type_id, location_id);
                    getMonthwiseContractorPic(Fromdate, Todate, bu_unit, line_id, type_id, location_id);
                    DisplayLearningCardStatus(Fromdate, Todate, bu_unit, line_id, type_id, location_id);

                }

                $('#formsearch').submit(function(e) {
                    e.preventDefault();
                    filterDashboard();
                });

                $(document).on('click', '#resetform', function() {
                    $('#formsearch .select2').val('').trigger('change');
                    $('#formsearch .date-reset').val('');
                    $('#formsearch .date-reset').trigger('change');
                    $('#formsearch .checkbox-reset').prop('checked', false).trigger('change');
                    setTimeout(function() {
                        table.draw();
                    }, 150);
                    filterDashboard();
                });
            });
        </script>
    @endpush


@endsection
