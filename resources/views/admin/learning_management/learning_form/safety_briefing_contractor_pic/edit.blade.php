@extends('admin.layouts.layout')
@section('title', 'Safety Briefing Contractor PIC Edit')
@section('pageurl', admin_url('learning-management/learning-form/safety-briefing-by-contractor-pic/edit'))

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
                            <li class="breadcrumb-item active" aria-current="page">Safety Briefing By Contractor PIC Edit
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
                                            <h5 class="card-title">Safety Briefing By Contractor PIC Add</h5>
                                        </div>
                                        <div class="ms-auto">

                                            <x-button-back
                                                href="{{ admin_url('learning-management/learning-form/safety-briefing-by-contractor-pic/list') }}"></x-button-back>
                                        </div>
                                    </div>
                                </div>
                                <hr />
                                <form id="safety_brief_contractor_pic" novalidate method="POST"
                                    action="{{ admin_url('learning-management/learning-form/safety-briefing-by-contractor-pic/edit/submit') }}"
                                    enctype="multipart/form-data" autocomplete="off">

                                    <div class="p-4 border rounded">
                                        <div class="row g-3">
                                            @csrf
                                            <input type="hidden" name="id"
                                                value="{{ encryptId($safetyBriefingByContractor->id) }}">
                                            <input type="hidden" name="pic_current_status"
                                                value="{{ $pic_currect_status->contractor_pic_form_status }}">

                                            <div
                                                style="background-color:rgb(82, 101, 211); padding: 12px; color:white; margin:5px;">
                                                <h5> General Information</h5>
                                            </div>

                                            <div class="col-md-4 form-input">
                                                <label for="safety_brief_auto_id" class="form-label require">Safety Briefing
                                                    Id</label>
                                                <input type="text" name="safety_brief_auto_id" class="form-control"
                                                    id="safety_brief_auto_id"
                                                    value="{{ $safetyBriefingByContractor->safety_briefing_auto_id }}"
                                                    readonly required>
                                            </div>

                                            <div class="col-md-4 form-input">
                                                <label for="contractor_company" class="form-label require">Company</label>
                                                <input type="text" name="contractor_company" class="form-control"
                                                    id="contractor_company"
                                                    value="{{ $safetyBriefingByContractor->company_name }}" readonly
                                                    required>
                                            </div>


                                            <div class="col-md-4 form-input">
                                                <label for="contractor_id" class="form-label require">Contractor ID</label>
                                                <input type="text" name="contractor_id" class="form-control"
                                                    id="contractor_id"
                                                    value="{{ $safetyBriefingByContractor->contractor_id }}" readonly
                                                    required>
                                            </div>

                                            <div class="col-md-4 form-input">
                                                <label for="contractor_pic" class="form-label require">Contractor
                                                    PIC</label>
                                                <input type="text" name="contractor_pic" class="form-control"
                                                    id="contractor_pic"
                                                    value="{{ $safetyBriefingByContractor->contractor_pic }}" readonly
                                                    required>
                                            </div>

                                            <div class="col-md-4 form-input">
                                                <label for="contractor_email" class="form-label require">Contractor PIC
                                                    Email ID</label>
                                                <input type="text" name="contractor_email" class="form-control"
                                                    id="contractor_email"
                                                    value="{{ $safetyBriefingByContractor->contractor_pic_email }}" readonly
                                                    required>
                                            </div>

                                            <div class="mt-5"
                                                style="background-color:rgb(82, 101, 211); padding: 12px; color:white; margin:5px;">
                                                <h5> Safety Briefing By Contractor PIC</h5>
                                            </div>

                                            <div class="col-md-4 mb-3 form-input">
                                                <label for="bu_id" class="form-label ">Business
                                                    Unit</label>
                                                <select name="bu_id" id="bu_id" class=" form-control select2"
                                                    style="width: 100%">
                                                    <option value="">Select Business Unit</option>
                                                    @foreach ($business_units as $business_unit)
                                                        <option value="{{ encryptId($business_unit->id) }}"
                                                            @if ($business_unit->id == $safetyBriefingByContractor->business_unit) selected @endif>
                                                            {{ getBusinessUnit($business_unit->id) }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                            </div>

                                            <div class="col-md-4 form-input d-none" id="lineContainer">
                                                <label for="safety_brief_line_id" class="form-label require">Line</label>
                                                <select name="safety_brief_line_id" class="form-control select2"
                                                    id="safety_brief_line_id" required>
                                                    <option value="" selected>Select Line</option>
                                                    @foreach ($lines as $line)
                                                        <option value="{{ encryptId($line->id) }}"
                                                            @if ($line->id == $safetyBriefingByContractor->line_id) selected @endif>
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


                                            <div class="col-md-4 form-input" id="locationContainer">
                                                <label for="location_id" class="form-label require">Location</label>
                                                <select name="location_id" class="form-control select2" id="location_id">
                                                    <option value="" selected>Select Location</option>
                                                </select>
                                                @error('location_id')
                                                    <div class="text-danger">{{ $message }}</div>
                                                @enderror
                                            </div>


                                            <div class="col-md-4 form-input">
                                                <label for="title_project_job_award"
                                                    class="form-label require">Titile/Project of Job Awarded</label>
                                                <input type="text" name="title_project_job_award" class="form-control"
                                                    id="title_project_job_award"
                                                    value="{{ $safetyBriefingByContractor->title_project_job_awarded }}">
                                            </div>


                                            <div class="col-md-4 form-input">
                                                <label for="no_of_workers" class="form-label require">No Of Workers
                                                    Participating Safety Briefing</label>
                                                <select name="no_of_workers" class="form-control select2"
                                                    id="no_of_workers">
                                                    <option value="">Select Type</option>
                                                    @for ($i = 1; $i <= 100; $i++)
                                                        <option value="{{ encryptId($i) }}"
                                                            {{ $safetyBriefingByContractor->no_of_workers == $i ? 'selected' : '' }}>
                                                            {{ $i }}
                                                        </option>
                                                    @endfor
                                                </select>
                                            </div>


                                            <div class="col-md-4 form-input">
                                                <label for="start_date_time" class="form-label require">Start Date</label>
                                                <div class="input-group">
                                                    <input type="text" name="start_date_time" class="form-control"
                                                        id="start_date_time"
                                                        value="{{ $safetyBriefingByContractor->start_date }}" required>
                                                    <span class="input-group-text">
                                                        <i class="fa fa-calendar-alt"></i>
                                                    </span>
                                                </div>
                                                @error('start_date_time')
                                                    <div class="text-danger">{{ $message }}</div>
                                                @enderror
                                            </div>

                                            <div class="col-md-4 form-input">
                                                <label for="end_date_time" class="form-label require">End Date</label>
                                                <div class="input-group">
                                                    <input type="text" name="end_date_time" class="form-control"
                                                        id="end_date_time"
                                                        value="{{ $safetyBriefingByContractor->end_date }}" required>
                                                    <span class="input-group-text">
                                                        <i class="fa fa-calendar-alt"></i>
                                                    </span>
                                                </div>
                                                @error('end_date_time')
                                                    <div class="text-danger">{{ $message }}</div>
                                                @enderror
                                            </div>

                                            <div class="col-md-4 form-input">
                                                <div class="col-md-12 form-input">
                                                    <label class="form-label require">Safety Briefing Type</label>
                                                </div>
                                                <div class="col-md-12">
                                                    <div class="form-check-inline">
                                                        <input class="safety_brief_type" type="radio"
                                                            value="{{ encryptId(1) }}" id="online"
                                                            name="safety_brief_type"
                                                            {{ $safetyBriefingByContractor->safety_briefing_type == 1 ? 'checked' : '' }}>
                                                        <label for="online">Online</label>
                                                    </div>
                                                    {{-- <div class="form-check-inline">
                                                        <input class="safety_brief_type" type="radio"
                                                            value="{{ encryptId(2) }}" id="physical"
                                                            name="safety_brief_type"
                                                            {{ $safetyBriefingByContractor->safety_briefing_type == 2 ? 'checked' : '' }}>
                                                        <label for="physical">Physical</label>
                                                    </div> --}}
                                                </div>
                                                @error('safety_brief_type')
                                                    <div class="text-danger">{{ $message }}</div>
                                                @enderror
                                            </div>


                                            <div class="mt-5"
                                                style="background-color:rgb(82, 101, 211); padding: 12px; color:white; margin:5px;">
                                                <h5> Attachments</h5>
                                            </div>

                                            <div class="col-md-4 form-input">
                                                <label for="payment_receipt" class="form-label">Payment Receipt (Max: 5MB
                                                    only)</label>
                                                <br>
                                                @if (!empty($safetyBriefingByContractorPaymentReceiptUploads->file_path))
                                                    <a href="{{ asset($safetyBriefingByContractorPaymentReceiptUploads->file_path) }}"
                                                        target="_blank" id="existing-file-payment">
                                                        {{ $safetyBriefingByContractorPaymentReceiptUploads->file_original_name }}
                                                    </a>
                                                @endif
                                                <input type="file" name="payment_receipt" id="payment_receipt"
                                                    class="form-control" accept=".pdf,.doc,.docx,.xls,.xlsx"
                                                    data-msg-accept="Accepts PDF, Word, or Excel files only"
                                                    data-rule-required="true"
                                                    data-msg-required="Please upload a valid file"
                                                    onchange="validateFileType(this)">
                                            </div>

                                            <div class="col-md-4 form-input">
                                                <label for="letter_of_award_doc" class="form-label">Letter Of Award (Max:
                                                    5MB only)</label>
                                                <br>
                                                @if (!empty($safetyBriefingByContractorAwardUploads->file_path))
                                                    <a href="{{ asset($safetyBriefingByContractorAwardUploads->file_path) }}"
                                                        target="_blank" id="existing-file-award">
                                                        {{ $safetyBriefingByContractorAwardUploads->file_original_name }}
                                                    </a>
                                                @endif
                                                <input type="file" name="letter_of_award_doc" id="letter_of_award_doc"
                                                    class="form-control" accept=".pdf,.doc,.docx,.xls,.xlsx"
                                                    data-msg-accept="Accepts PDF, Word, or Excel files only"
                                                    data-rule-required="true"
                                                    data-msg-required="Please upload a valid file"
                                                    onchange="validateFileType(this)">
                                            </div>


                                        </div>
                                    </div>
                                    @if ($pic_currect_status->contractor_pic_form_status == HSE_REJECT)
                                        <div class="row card-bottom d-flex">
                                            <div class="col-12 mt-2 mb-3 text-end">
                                                <input type="hidden" name="action" value="approve">
                                                <hr>
                                                <x-button-reset class=""></x-button-reset>
                                                <x-button-resubmit></x-button-resubmit>
                                            </div>
                                        </div>
                                    @else
                                        <div class="row card-bottom d-flex">
                                            <div class="col-12 mt-2 mb-3 text-end">
                                                <hr>
                                                <x-button-reset class=""></x-button-reset>
                                                <x-button-submit></x-button-submit>
                                            </div>
                                        </div>
                                    @endif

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
        function validateFileType(input) {
            const maxSize = 20 * 1024 * 1024; // 20 MB
            const parentDiv = input.closest(".fileinput");
            const errorMsg = parentDiv ? parentDiv.querySelector(".fileError") : null;
            const file = input.files[0];

            if (file) {
                const allowedTypes = [
                    'application/pdf',
                    'application/msword',
                    'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
                    'application/vnd.ms-excel',
                    'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet'
                ];

                const allowedExtensions = ['.pdf', '.doc', '.docx', '.xls', '.xlsx'];

                const isAllowedType = allowedTypes.includes(file.type);
                const hasAllowedExtension = allowedExtensions.some(ext => file.name.toLowerCase().endsWith(ext));
                const isTooLarge = file.size > maxSize;

                if (!(isAllowedType || hasAllowedExtension)) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Invalid File Type',
                        text: 'Please upload a PDF, Word, or Excel file!',
                        confirmButtonText: 'Okay'
                    });
                    input.value = "";
                    if (errorMsg) errorMsg.classList.remove("d-none");
                } else if (isTooLarge) {
                    Swal.fire({
                        icon: 'error',
                        title: 'File Too Large',
                        text: 'File must be less than 20 MB.',
                        confirmButtonText: 'Okay'
                    });
                    input.value = "";
                    if (errorMsg) errorMsg.classList.remove("d-none");
                } else {
                    if (errorMsg) errorMsg.classList.add("d-none");
                }
            }
        }


        $(document).ready(function() {
            $('#resetform').on('click', function(e) {
                e.preventDefault();
                location.reload();
            });

            flatpickr("#start_date_time", {
                enableTime: true,
                dateFormat: "d-m-Y",
                time_24hr: true,
                onChange: function(selectedDates, dateStr, instance) {
                    instance.close();
                }
            });
            flatpickr("#end_date_time", {
                enableTime: true,
                dateFormat: "d-m-Y",
                time_24hr: true,
                onChange: function(selectedDates, dateStr, instance) {
                    instance.close();
                }
            });


            $('#payment_receipt').on('change', function() {
                if (this.files.length > 0) {
                    $('#existing-file-payment').hide()
                }
            });

            $('#letter_of_award_doc').on('change', function() {
                if (this.files.length > 0) {
                    $('#existing-file-award').hide()
                }
            });

            $.validator.addMethod("customAlphaNum", function(value, element) {
                return this.optional(element) || /^[a-zA-Z0-9\-_'"() ]{3,100}$/.test(value);
            }, "Must be alphanumeric and accept ( -, _, ‘, “, () ). Min 3, Max 100 characters.");

            $('#safety_brief_contractor_pic').validate({
                rules: {
                    title_project_job_award: {
                        required: true,
                        minlength: 3,
                        maxlength: 100,
                        customAlphaNum: true
                    },
                    pic_first_name: {
                        required: true,
                        minlength: 3,
                        maxlength: 100,
                        customAlphaNum: true
                    },
                    pic_last_name: {
                        required: true,
                        minlength: 1,
                        maxlength: 100,
                        customAlphaNum: true
                    },
                    letter_of_award_doc: {
                        required: function() {
                            return $('#existing-file-award').length === 0;
                        }
                    },
                    payment_receipt: {
                        required: function() {
                            return $('#existing-file-payment').length === 0;
                        }
                    }
                },
                messages: {
                    title_project_job_award: {
                        required: "Title/Project of job awarded is required.",
                        minlength: "Title/Project of job awarded must be at least 3 characters.",
                        maxlength: "Title/Project of job awarded cannot exceed 100 characters."
                    },
                    pic_first_name: {
                        required: "PIC Name is required.",
                        minlength: "PIC Name must be at least 3 characters.",
                        maxlength: "PIC Name cannot exceed 100 characters."
                    },
                    pic_last_name: {
                        required: "PIC Name is required.",
                        minlength: "PIC Name must be at least 1 characters.",
                        maxlength: "PIC Name cannot exceed 100 characters."
                    },
                    letter_of_award_doc: {
                        required: "Letter Of Award Attachment is required."
                    },
                    payment_receipt: {
                        required: "Payment Receipt Attachment is required."
                    },
                },
                errorElement: 'span',
                errorPlacement: function(error, element) {
                    error.addClass('invalid-feedback');
                    element.closest('.form-input').append(error);
                },
                highlight: function(element) {
                    $(element).addClass('is-invalid');
                },
                unhighlight: function(element) {
                    $(element).removeClass('is-invalid');
                },
                submitHandler: function(form) {
                    console.log('Form is valid, submitting...');
                    form.submit();
                },
                invalidHandler: function(event, validator) {
                    console.log("Validation failed", validator.errorList);
                }
            });
        });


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
    </script>

    <script>
        $(document).ready(function() {
            let sub_loca_id = '{{ encryptId($safetyBriefingByContractor->sub_location_id) }}';
            let type_id = "{{ encryptId($safetyBriefingByContractor->type_id) }}";

            function loadTypeData() {
                let safety_brief_line_id = $("#safety_brief_line_id").val();
                let type_id = '{{ encryptId($safetyBriefingByContractor->type_id) }}';
                let type_dropdown_id = $("#type_id");

                if (safety_brief_line_id) {
                    $.ajax({
                        url: '{{ url('learning-management/safety-briefing-material/type-list') }}/' +
                            safety_brief_line_id,
                        type: 'GET',
                        dataType: 'json',
                        success: function(response) {
                            type_dropdown_id.empty().append(
                                '<option value="" selected>Select Type Name</option>');
                            if (response && response.length > 0) {
                                $.each(response, function(index, type) {
                                    let selected = type.id == type_id ? "selected" : "";
                                    type_dropdown_id.append(
                                        `<option value="${type.id}" ${selected}>${type.name}</option>`
                                    );
                                });
                            }
                            $("#typeContainer").removeClass('d-none');
                            $("#sub_location_name").empty().append(
                                '<option value="" selected>Select Sub Location Name</option>'
                            );
                        },
                        error: function(xhr) {
                            console.error("Error loading types:", xhr.responseText);
                        }
                    });
                }
            }


            function loadSubLocationData(type_id) {
                let sub_location_id = @json($safetyBriefingByContractor->sub_location_id);

                if (type_id) {
                    $.ajax({
                        url: '{{ url('learning-management/safety-briefing-material/sub-location') }}/' +
                            type_id,
                        type: 'GET',
                        dataType: 'json',
                        success: function(response) {
                            let $subLocationDropdown = $("#sub_location_name");
                            $subLocationDropdown.empty().append(
                                '<option value=""  selected>Select Sub Location Name</option>'
                            );

                            if (response && response.length > 0) {
                                $.each(response, function(index, subLocation) {
                                    let selected = subLocation.id == sub_location_id ?
                                        "selected" : "";
                                    $subLocationDropdown.append(
                                        `<option value="${subLocation.id}" ${selected}>${subLocation.sub_location_name}</option>`
                                    );
                                });
                            }
                        },
                        error: function(xhr) {
                            console.error("Error loading sub locations:", xhr.responseText);
                        }
                    });
                }
            }



            $(document).ready(function() {
                let bu_id = $("#bu_id").val();
                let locationId = '{{ $safetyBriefingByContractor->location_id }}';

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
                                        let selected = location.id ==
                                            selectedLocationId ? 'selected' : '';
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

                // On change trigger
                $("#bu_id").on("change", function() {
                    let bu_id = $(this).val();
                    fetchLocations(bu_id);
                });

                // Trigger on page load if bu_id exists (edit mode)
                if (bu_id) {
                    fetchLocations(bu_id, locationId);
                }
            });



            $("#safety_brief_line_id").on("change", function() {
                loadTypeData();
                loadSubLocationData(type_id);
            });

            $("#type_id").on("change", function() {
                let type_id = $(this).val();
                if (type_id) {
                    loadSubLocationData(type_id);
                }
            });



            if ($('#safety_brief_line_id').val()) {
                $('#safety_brief_line_id').trigger('change');
            }

            if ($('#type_id').val()) {
                $('#type_id').trigger('change');
            }
        });
    </script>
@endpush
