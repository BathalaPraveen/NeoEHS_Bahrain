@extends('admin.layouts.layout')
@section('title', 'Visitor Registration')
@section('pageurl', admin_url('learning-management/learning-form/visitors-registration/edit'))

@section('content')
    @push('style')
        <style>
            .require::after {
                content: ' *';
                color: red;
            }
        </style>
    @endpush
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
                            <li class="breadcrumb-item" aria-current="page">Learning Form </li>
                            <li class="breadcrumb-item active" aria-current="page">View
                            </li>
                        </ol>
                    </nav>
                </div>
            </div>
            <!--end breadcrumb-->
            <div class="row">
                <div class="col">
                    <div class="card mainCard">

                        <div class="card border-top border-0 border-4 border-primary">
                            <div class="card-body">
                                <div class="card-header">

                                    <div class="d-lg-flex align-items-center gap-3">

                                        <div class="position-relative">
                                            <h5 class="card-title">Visitor</h5>
                                        </div>
                                        <div class="ms-auto">


                                            <x-button-back
                                                href="{{ admin_url('learning-management/learning-form/visitors-registration/list') }}"></x-button-back>
                                        </div>
                                    </div>
                                </div>
                                <hr />
                                <form id="quiz_emp_details" novalidate method="POST"
                                    action="{{ admin_url('learning-management/learning-form/visitors-registration/edit/submit') }}"
                                    enctype="multipart/form-data" autocomplete="off">

                                    <div class="p-4 border rounded">
                                        <div class="row g-3">
                                            @csrf
                                            <input type="hidden" name="id"
                                                value="{{ encryptId($visitor_details->id) }}">

                                            <div class="col-12"
                                                style="background-color:rgb(82, 101, 211); padding: 12px; color:white; margin:5px;">
                                                <h5 class="mb-0">Registration of Visitor</h5>
                                            </div>

                                            <div class="col-md-4 form-input">
                                                <label for="visitor_auto_id" class="form-label ">Visitor
                                                    Id</label>
                                                <p>{{ $visitor_details->visitor_auto_id }}</p>
                                            </div>


                                            <div class="col-md-4 form-input">
                                                <label for="visitor_company_name" class="form-label ">Company
                                                    Name</label>
                                                <p>{{ $visitor_details->company_name }}</p>

                                            </div>

                                            <div class="col-md-4 form-input">
                                                <label for="visitor_fname" class="form-label ">Visitor First
                                                    Name</label>
                                                <p>{{ $users->first_name }}</p>

                                            </div>

                                            <div class="col-md-4 form-input">
                                                <label for="visitor_lname" class="form-label ">Visitor Last
                                                    Name</label>
                                                <p>{{ $users->last_name }}</p>

                                            </div>

                                            <div class="col-md-4 form-input">
                                                <label for="email_id" class="form-label ">Email ID</label>
                                                <p>{{ $visitor_details->email_id }}</p>
                                            </div>

                                            <div class="col-md-4 form-input">
                                                <label for="phone_number" class="form-label ">Phone Number</label>
                                                <p>{{ $visitor_details->phone_number }}</p>
                                            </div>

                                            <div class="col-md-4 form-input">
                                                <label for="bu_id" class="form-label ">Business Unit</label>
                                                <p>{{ getBusinessname($visitor_details->business_unit) }}</p>
                                                <input type="hidden" id="bu_id"
                                                    value="{{ $visitor_details->business_unit }}">
                                            </div>




                                            <div class="col-md-4 form-input d-none" id="lineContainer">
                                                <label for="safety_brief_line_id" class="form-label ">Line</label>
                                                <p>{{ getLineNamebyId($visitor_details->line_id) }}</p>
                                            </div>

                                            <div class="col-md-4 form-input d-none" id="typeContainer">
                                                <label class="form-label ">Type Name</label>
                                                <p>{{ getTypeNamebyId($visitor_details->type_id) }}</p>
                                            </div>

                                            <div class="col-md-4 form-input d-none" id="subLocationContainer">
                                                <label class="form-label ">Sub Location Name</label>
                                                <p>{{ getSubLocationName($visitor_details->sub_location) }}</p>
                                            </div>

                                            <div class="col-md-4 form-input">
                                                <label for="purpose_of_visit" class="form-label ">Purpose of
                                                    Visit</label>
                                                <p>{{ $visitor_details->purpose_of_visit }}</p>
                                            </div>

                                            <div class="col-md-12 form-input">
                                                <label class="form-label  d-block">ID Type</label>
                                                @if ($visitor_details->ic_number)
                                                <div class="form-check form-check-inline">
                                                    <input class="form-check-input id_type" type="radio"
                                                        value="{{ encryptId(1) }}" id="id_type_ic" name="id_type"
                                                        {{ isset($visitor_details->ic_number) && $visitor_details->ic_number != null ? 'checked' : '' }}
                                                        readonly>
                                                    <label class="form-check-label" for="id_type_ic">IC</label>
                                                </div>
                                                @endif

                                                @if ($visitor_details->passport_number)
                                                <div class="form-check form-check-inline">
                                                    <input class="form-check-input id_type" type="radio"
                                                        value="{{ encryptId(2) }}" id="id_type_passport" name="id_type"
                                                        {{ isset($visitor_details->passport_number) && $visitor_details->passport_number != null ? 'checked' : '' }}
                                                        readonly>
                                                    <label class="form-check-label" for="id_type_passport">Passport</label>
                                                </div>
                                                @endif

                                                @error('id_type')
                                                    <div class="text-danger">{{ $message }}</div>
                                                @enderror
                                            </div>


                                            <div class="col-md-4 d-none form-input" id="ic_num">
                                                <label for="ic_number" class="form-label ">IC Number</label>
                                                <p>{{ $visitor_details->ic_number }}</p>
                                            </div>

                                            <div class="col-md-4 d-none form-input" id="passport_num">
                                                <label for="passport_number" class="form-label ">Passport
                                                    Number</label>
                                                <p>{{ $visitor_details->passport_number }}</p>
                                            </div>

                                            <div class="mb-3 col-md-4 form-input">
                                                <label class="form-label view_label">{{ __('common.created_by') }}</label>
                                                <div class="view_data">
                                                    <p> {{ getusername($visitor_details->created_by) }}</p>
                                                </div>
                                            </div>

                                            <div class=" mb-3 col-md-4 form-input">
                                                <label
                                                    class="form-label view_label">{{ __('common.created_date') }}</label>
                                                <div class="view_data">
                                                    <p>{{ displayDateformat($visitor_details->created_at) }}</p>
                                                </div>
                                            </div>

                                            @if ($visitor_details->updated_by != null && $visitor_details->updated_by != '')
                                                <div class="mb-3 col-md-4 form-input">
                                                    <label class="form-label view_label">Updated By</label>
                                                    <div class="view_data">
                                                        <p>{{ getusername($visitor_details->updated_by) }}</p>
                                                    </div>

                                                </div>
                                                <div class="mb-3 col-md-4 form-input">
                                                    <label class="form-label view_label">Updated At</label>
                                                    <div class="view_data">
                                                        <p>{{ displayDateformat($visitor_details->updated_at) }}</p>
                                                    </div>

                                                </div>
                                            @endif
                                            <div class=" mb-3 col-md-4 form-input">
                                                <label class="form-label view_label">{{ __('common.status') }}</label>
                                                <div class="view_data">
                                                    <p>{!! getActiveStatus($visitor_details->status) !!}</p>
                                                </div>
                                            </div>

                                        </div>
                                    </div>

                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!--end row-->
        </div>
    </div>

@stop

@push('script')
    <script type="text/javascript" nonce="projectcab">
        $(document).ready(function() {

            const encryptedIC = "{{ encryptId(1) }}";
            const encryptedPassport = "{{ encryptId(2) }}";

            $("input[name='id_type']").on('change', function() {
                let selectedValue = $(this).val();
                $("#ic_num, #passport_num").addClass("d-none");

                if (selectedValue === encryptedIC) {
                    $("#ic_num").removeClass("d-none");
                } else if (selectedValue === encryptedPassport) {
                    $("#passport_num").removeClass("d-none");
                }
            });

            // Optional: trigger change on page load if one is selected
            $("input[name='id_type']:checked").trigger('change');

            $(document).ready(function() {
                $("#bu_id").on("change", function() {
                    let selectedValue = $(this).val();
                    if (selectedValue === "1") {
                        $("#locationContainer").addClass("d-none");
                        $("#location_id").removeAttr("required")
                        $("#lineContainer, #typeContainer, #subLocationContainer")
                            .removeClass("d-none");
                    } else {
                        $("#locationContainer").removeClass("d-none");
                        $("#lineContainer, #typeContainer, #subLocationContainer")
                            .addClass("d-none");
                    }
                }).trigger("change");
            });

        });
    </script>

    <script>
        $(document).ready(function() {
            let type_id = '{{ encryptId($visitor_details->type_id) }}';
            let sub_location_id = @json($visitor_details->sub_location);
            let bu_id = $("#bu_id").val();
            let locationId = @json($visitor_details->location_id);

            function loadTypeData() {
                let line_id = $("#safety_brief_line_id").val();
                let $type_dropdown = $("#type_id");

                if (line_id) {
                    $.ajax({
                        url: '{{ url('learning-management/learning-form/safety-briefing-by-contractor-pic/type-list') }}/' +
                            line_id,
                        type: 'GET',
                        dataType: 'json',
                        success: function(response) {
                            $type_dropdown.empty().append(
                                '<option value="" selected>Select Type Name</option>');

                            if (response && response.length > 0) {

                                $.each(response, function(index, type) {
                                    let selected = type.id == type_id ? "selected" : "";
                                    $type_dropdown.append(
                                        `<option value="${type.id}" ${selected}>${type.name}</option>`
                                    );
                                });
                            }

                            $("#typeContainer").removeClass('d-none');
                            $("#sub_location_name").empty().append(
                                '<option value="" selected>Select Sub Location Name</option>');
                        },
                        error: function(xhr) {
                            console.error("Error loading types:", xhr.responseText);
                        }
                    });
                }
            }

            function loadSubLocationData(type_id_param) {
                if (type_id_param) {
                    $.ajax({
                        url: '{{ url('learning-management/safety-briefing-material/sub-location') }}/' +
                            type_id_param,
                        type: 'GET',
                        dataType: 'json',
                        success: function(response) {
                            let $subLocationDropdown = $("#sub_location_name");
                            $subLocationDropdown.empty().append(
                                '<option value="" selected>Select Sub Location Name</option>');

                            if (response && response.length > 0) {
                                $.each(response, function(index, subLocation) {
                                    let selected = subLocation.id == sub_location_id ?
                                        "selected" : "";
                                    $subLocationDropdown.append(
                                        `<option value="${subLocation.id}" ${selected}>${subLocation.sub_location_name}</option>`
                                    );
                                });
                            }

                            $("#subLocationContainer").removeClass('d-none');
                        },
                        error: function(xhr) {
                            console.error("Error loading sub locations:", xhr.responseText);
                        }
                    });
                }
            }

            function fetchLocations(selectedBuId, selectedLocationId = '') {
                if (selectedBuId) {
                    $.ajax({
                        url: '{{ admin_url('learning-management/learning-form/safety-briefing-by-contractor-pic/get-location') }}',
                        type: "GET",
                        data: {
                            bu_id: selectedBuId
                        },
                        success: function(response) {
                            $("#location_id").empty().append(
                                '<option value="" selected>Select Location</option>');

                            if (response.locations && response.locations.length > 0) {
                                $.each(response.locations, function(index, location) {
                                    let selected = location.id == selectedLocationId ?
                                        'selected' : '';
                                    $("#location_id").append(
                                        `<option value="${location.id}" ${selected}>${location.location_name}</option>`
                                    );
                                });
                            }
                        },
                        error: function(xhr) {
                            console.error(xhr.responseText);
                        }
                    });
                }
            }

            // Fetch locations if bu_id exists (edit mode)
            if (bu_id) {
                fetchLocations(bu_id, locationId);
            }

            // Triggers
            $("#bu_id").on("change", function() {
                let bu_id = $(this).val();
                fetchLocations(bu_id);
            });

            $("#safety_brief_line_id").on("change", function() {
                loadTypeData();
                loadSubLocationData(type_id);
            });

            $("#type_id").on("change", function() {
                let selectedTypeId = $(this).val();
                if (selectedTypeId) {
                    loadSubLocationData(selectedTypeId);
                }
            });

            // Trigger on load (edit mode)
            if ($('#safety_brief_line_id').val()) {
                $('#safety_brief_line_id').trigger('change');
            }

            if ($('#type_id').val()) {
                $('#type_id').trigger('change');
            }
        });
    </script>
@endpush
