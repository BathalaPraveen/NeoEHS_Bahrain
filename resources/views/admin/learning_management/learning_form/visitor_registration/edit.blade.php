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
                            <li class="breadcrumb-item active" aria-current="page">Edit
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
                                            <h5 class="card-title">Quiz</h5>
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
                                            <input type="hidden" name="id" id="id"
                                                value="{{ encryptId($visitor_details->id) }}">

                                            <div class="col-12"
                                                style="background-color:rgb(82, 101, 211); padding: 12px; color:white; margin:5px;">
                                                <h5 class="mb-0">Registration of Visitor</h5>
                                            </div>

                                            <div class="col-md-4 form-input">
                                                <label for="visitor_auto_id" class="form-label require">Visitor
                                                    Id</label>
                                                <input type="text" name="visitor_auto_id" class="form-control"
                                                    id="visitor_auto_id" value="{{ $visitor_details->visitor_auto_id }}"
                                                    readonly required>
                                            </div>


                                            <div class="col-md-4 form-input">
                                                <label for="visitor_company_name" class="form-label require">Company
                                                    Name</label>
                                                <input type="text" name="visitor_company_name" class="form-control"
                                                    id="visitor_company_name" value="{{ $visitor_details->company_name }}">
                                            </div>

                                            <div class="col-md-4 form-input">
                                                <label for="visitor_fname" class="form-label require">Visitor First
                                                    Name</label>
                                                <input type="text" name="visitor_fname" class="form-control"
                                                    id="visitor_fname" value="{{ $users->first_name }}">
                                            </div>

                                            <div class="col-md-4 form-input">
                                                <label for="visitor_lname" class="form-label require">Visitor Last
                                                    Name</label>
                                                <input type="text" name="visitor_lname" class="form-control"
                                                    id="visitor_lname" value="{{ $users->last_name }}">
                                            </div>

                                            <div class="col-md-4 form-input">
                                                <label for="email_id" class="form-label require">Email ID</label>
                                                <input type="text" name="email_id" class="form-control" id="email_id"
                                                    value="{{ $visitor_details->email_id }}">
                                            </div>

                                            <div class="col-md-4 form-input">
                                                <label for="phone_number" class="form-label require">Phone Number</label>
                                                <input type="text" name="phone_number" class="form-control"
                                                    id="phone_number" value="{{ $visitor_details->phone_number }}">
                                            </div>

                                            <div class="col-md-4 form-input">
                                                <label for="bu_id" class="form-label require">Business Unit</label>
                                                <select name="bu_id" class="form-control select2" id="bu_id" required>
                                                    <option value="" disabled>Select Business Unit</option>
                                                    <option value="{{ encryptId(1) }}"
                                                        {{ 1 == old('business_unit', $visitor_details->business_unit ?? '') ? 'selected' : '' }}>
                                                        Rapid Rail
                                                    </option>
                                                    <option value="{{ encryptId(2) }}"
                                                        {{ 2 == old('business_unit', $visitor_details->business_unit ?? '') ? 'selected' : '' }}>
                                                        Rapid Bus
                                                    </option>
                                                    <option value="{{ encryptId(3) }}"
                                                        {{ 3 == old('business_unit', $visitor_details->business_unit ?? '') ? 'selected' : '' }}>
                                                        Prasarana Malaysia Berhad
                                                    </option>
                                                </select>
                                                @error('bu_id')
                                                    <div class="text-danger">{{ $message }}</div>
                                                @enderror
                                            </div>



                                            <div class="col-md-4 form-input d-none" id="lineContainer">
                                                <label for="safety_brief_line_id" class="form-label require">Line</label>
                                                <select name="safety_brief_line_id" class="form-control select2"
                                                    id="safety_brief_line_id" required>
                                                    <option value="" selected>Select Line</option>
                                                    @foreach ($lines as $line)
                                                        <option value="{{ encryptId($line->id) }}"
                                                            @if ($line->id == $visitor_details->line_id) selected @endif>
                                                            {{ getLineNamebyId($line->id) }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                            </div>

                                            <div class="col-md-4 form-input d-none" id="typeContainer">
                                                <label class="form-label require">Type Name</label>
                                                <select name="type_id" id="type_id" class="form-control select2">
                                                    <option value="">Select Type Name</option>
                                                </select>
                                            </div>

                                            <div class="col-md-4 form-input d-none" id="subLocationContainer">
                                                <label class="form-label require">Sub Location Name</label>
                                                <select name="sub_location_name" id="sub_location_name"
                                                    class="form-control select2">
                                                    <option value="">Select Sub Location Name</option>
                                                </select>
                                            </div>

                                            <div class="col-md-4 form-input">
                                                <label for="purpose_of_visit" class="form-label require">Purpose of
                                                    Visit</label>
                                                <input type="text" name="purpose_of_visit" class="form-control"
                                                    id="purpose_of_visit"
                                                    value="{{ $visitor_details->purpose_of_visit }}">
                                            </div>

                                            <div class="col-md-12 form-input">
                                                <label class="form-label require d-block">ID Type</label>

                                                <div class="form-check form-check-inline">
                                                    <input class="form-check-input id_type" type="radio"
                                                        value="{{ encryptId(1) }}" id="id_type_ic" name="id_type"
                                                        {{ isset($visitor_details->ic_number) && $visitor_details->ic_number != null ? 'checked' : '' }}>
                                                    <label class="form-check-label" for="id_type_ic">IC</label>
                                                </div>

                                                <div class="form-check form-check-inline">
                                                    <input class="form-check-input id_type" type="radio"
                                                        value="{{ encryptId(2) }}" id="id_type_passport" name="id_type"
                                                        {{ isset($visitor_details->passport_number) && $visitor_details->passport_number != null ? 'checked' : '' }}>
                                                    <label class="form-check-label"
                                                        for="id_type_passport">Passport</label>
                                                </div>

                                                @error('id_type')
                                                    <div class="text-danger">{{ $message }}</div>
                                                @enderror
                                            </div>


                                            <div class="col-md-4 d-none form-input" id="ic_num">
                                                <label for="ic_number" class="form-label require">IC Number</label>
                                                <input type="text" name="ic_number" class="form-control"
                                                    id="ic_number" value="{{ $visitor_details->ic_number }}">
                                            </div>

                                            <div class="col-md-4 d-none form-input" id="passport_num">
                                                <label for="passport_number" class="form-label require">Passport
                                                    Number</label>
                                                <input type="text" name="passport_number" class="form-control"
                                                    id="passport_number" value="{{ $visitor_details->passport_number }}">
                                            </div>

                                        </div>
                                    </div>


                                    <div class="row card-bottom d-flex">
                                        <div class="col-12 mt-2 mb-3 text-end">
                                            <hr>
                                            <x-button-submit>Register</x-button-submit>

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
            // Custom method for Malaysian IC format
            $.validator.addMethod("malaysianIC", function(value, element) {
                return this.optional(element) || /^[0-9]{6}-[0-9]{2}-[0-9]{4}$/.test(value);
            }, "Enter valid Malaysian IC (e.g., 900101-01-1234)");

            // Custom method for passport format
            $.validator.addMethod("passportFormat", function(value, element) {
                return this.optional(element) || /^[A-Za-z0-9]{6,20}$/.test(value);
            }, "Enter valid passport number (6-20 alphanumeric characters)");

            $('#quiz_emp_details').validate({
                rules: {
                    visitor_company_name: {
                        required: true,
                        minlength: 3,
                        maxlength: 100,
                    },
                    visitor_fname: {
                        required: true,
                        minlength: 3,
                        maxlength: 100,
                    },
                    visitor_lname: {
                        required: true,
                        minlength: 1,
                        maxlength: 100,
                    },
                    purpose_of_visit: {
                        required: true,
                        minlength: 3,
                        maxlength: 100,
                    },
                    email_id: {
                        required: true,
                        email: true,
                        remote: {
                            url: '{{ admin_url('learning-management/learning-form/visitors-registration/uniquecheckemailid') }}',
                            type: 'post',
                            data: {
                                _token: "{{ csrf_token() }}",
                                email_id: function() {
                                    return $('#email_id').val();
                                },
                                id: function() {
                                    return $('#id').val();
                                }
                            }
                        }
                    },
                    phone_number: {
                        required: true,
                        digits: true,
                        minlength: 10,
                        maxlength: 15,
                        remote: {
                            url: '{{ admin_url('learning-management/learning-form/visitors-registration/uniquecheckphnno') }}',
                            type: 'post',
                            data: {
                                _token: "{{ csrf_token() }}",
                                phone_number: function() {
                                    return $('#phone_number').val();
                                },
                                id: function() {
                                    return $('#id').val();
                                }
                            }
                        }
                    },
                    id_type: {
                        required: true
                    },
                    ic_number: {
                        required: function() {
                            return $("input[name='id_type']:checked").val() === "{{ encryptId(1) }}";
                        },
                        malaysianIC: true
                    },
                    passport_number: {
                        required: function() {
                            return $("input[name='id_type']:checked").val() === "{{ encryptId(2) }}";
                        },
                        passportFormat: true
                    }
                },
                messages: {
                    visitor_company_name: {
                        required: "Company Name is required.",
                        minlength: "Company Name must be at least 3 characters.",
                        maxlength: "Company Name cannot exceed 100 characters."
                    },
                    visitor_fname: {
                        required: "Visitors First Name is required.",
                        minlength: "Visitors First Name must be at least 3 characters.",
                        maxlength: "Visitors First Name cannot exceed 100 characters."
                    },
                    visitor_lname: {
                        required: "Visitors Last Name is required.",
                        minlength: "Visitors Last Name must be at least 1 characters.",
                        maxlength: "Visitors Last Name cannot exceed 100 characters."
                    },
                    email_id: {
                        required: "Email ID is required.",
                        email: "Enter a valid email address.",
                        remote: "Email is alredy exist"
                    },
                    phone_number: {
                        required: "Phone Number is required.",
                        digits: "Enter a valid phone number.",
                        minlength: "Phone Number must be at least 10 digits.",
                        maxlength: "Phone Number cannot exceed 15 digits.",
                        remote: "Phone number is alredy Exist"
                    },
                    id_type: {
                        required: "Please select ID type"
                    },
                    ic_number: {
                        required: "Please enter IC number"
                    },
                    passport_number: {
                        required: "Please enter Passport number"
                    }
                },
                errorElement: 'span',
                errorPlacement: function(error, element) {
                    error.addClass('invalid-feedback');
                    element.closest('.form-input').append(error);
                },
                highlight: function(element, errorClass, validClass) {
                    $(element).addClass('is-invalid');
                },
                unhighlight: function(element, errorClass, validClass) {
                    $(element).removeClass('is-invalid');
                },
                submitHandler: function(form) {
                    form.submit();
                },
                invalidHandler: function(event, validator) {
                    var errors = validator.numberOfInvalids();
                    if (errors) {
                        validator.errorList.forEach(function(error) {});
                    }
                }
            });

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
                    if (selectedValue === "{{ encryptId(1) }}") {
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
