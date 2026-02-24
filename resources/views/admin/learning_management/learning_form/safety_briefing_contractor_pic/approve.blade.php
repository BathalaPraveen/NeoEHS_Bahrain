@extends('admin.layouts.layout')
@section('title', 'Safety Briefing Contractor PIC Approval')
@section('pageurl', admin_url('learning-management/learning-form/safety-briefing-by-contractor-pic/approval'))

@section('content')
    @push('style')
        <style>
            .require::after {
                content: ' *';
                color: red;
            }

            label.error {
                color: red;
                font-size: 0.875em;
                margin-top: 4px;
                display: block;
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
                            <li class="breadcrumb-item active" aria-current="page">Safety Briefing By Contractor PIC
                                Approval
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
                            <div class="">
                                <div class="card-header">

                                    <div class="d-lg-flex align-items-center gap-3">

                                        <div class="position-relative">
                                            <h5 class="card-title">Safety Briefing By Contractor PIC Approval</h5>
                                        </div>
                                        <div class="ms-auto">

                                            <x-button-back
                                                href="{{ admin_url('learning-management/learning-form/safety-briefing-by-contractor-pic/list') }}"></x-button-back>
                                        </div>
                                    </div>
                                </div>
                                <hr />
                                <form id="safety_brief_contractor_pic" novalidate method="POST"
                                    action="{{ admin_url('learning-management/learning-form/safety-briefing-by-contractor-pic/approval/submit') }}"
                                    enctype="multipart/form-data" autocomplete="off">

                                    <div class="p-4 border rounded">
                                        <div class="row g-3">
                                            @csrf
                                            <input type="hidden" name="id"
                                                value="{{ encryptId($safetyBriefingByContractor->id) }}">
                                            <div
                                                style="background-color:rgb(82, 101, 211); padding: 12px; color:white; margin:5px;">
                                                <h5> General Information</h5>
                                            </div>

                                            <div class="col-md-4 form-input">
                                                <label for="safety_brief_auto_id" class="form-label require">Safety Briefing
                                                    Id</label>
                                                <input type="hidden" name="safety_brief_auto_id"
                                                    value="{{ encryptId($safetyBriefingByContractor->safety_briefing_auto_id) }}">
                                                <p>{{ $safetyBriefingByContractor->safety_briefing_auto_id }}</p>
                                            </div>

                                            <div class="col-md-4 form-input">
                                                <label for="contractor_company" class="form-label require">Company</label>
                                                <p>{{ $safetyBriefingByContractor->company_name }}</p>
                                            </div>


                                            <div class="col-md-4 form-input">
                                                <label for="contractor_id" class="form-label require">Contractor ID</label>
                                                <p>{{ $safetyBriefingByContractor->contractor_id }}</p>
                                            </div>

                                            <div class="col-md-4 form-input">
                                                <label for="contractor_pic" class="form-label require">Contractor
                                                    PIC</label>
                                                <p>{{ $safetyBriefingByContractor->contractor_pic }}</p>
                                            </div>

                                            <div class="col-md-4 form-input">
                                                <label for="contractor_email" class="form-label require">Contractor PIC
                                                    Email ID</label>
                                                <p>{{ $safetyBriefingByContractor->contractor_pic_email }}</p>
                                            </div>

                                            <div class="mt-5"
                                                style="background-color:rgb(82, 101, 211); padding: 12px; color:white; margin:5px;">
                                                <h5> Safety Briefing By Contractor PIC</h5>
                                            </div>

                                            <div class="col-md-4 mb-3 form-input">
                                                <label for="bu_id" class="form-label ">Business
                                                    Unit</label>
                                                <p>{{ getBusinessUnit($safetyBriefingByContractor->business_unit) }}</p>
                                                <input type="hidden" name="bu_id" id="bu_id"
                                                    value="{{ encryptId($safetyBriefingByContractor->business_unit) }}">
                                                </select>
                                            </div>

                                            <div class="col-md-4 form-input d-none" id="lineContainer">
                                                <label for="safety_brief_line_id" class="form-label require">Line</label>
                                                <p>{{ getLineNamebyId($safetyBriefingByContractor->line_id) }}</p>
                                                </select>
                                            </div>

                                            <div class="col-md-4 form-input d-none" id="typeContainer">
                                                <label class="form-label require">Type Name</label>
                                                <p>{{ getLineNamebyId($safetyBriefingByContractor->type_id) }}</p>
                                            </div>

                                            <div class="col-md-4 form-input d-none" id="subLocationContainer">
                                                <label class="form-label require">Sub Location Name</label>
                                                <p>{{ getLineNamebyId($safetyBriefingByContractor->sub_location_id) }}</p>
                                            </div>


                                            <div class="col-md-4 form-input" id="locationContainer">
                                                <label for="location_id" class="form-label require">Location</label>
                                                <p>{{ getLocationName($safetyBriefingByContractor->location) }}</p>
                                            </div>


                                            <div class="col-md-4 form-input">
                                                <label for="title_project_job_award"
                                                    class="form-label require">Titile/Project of Job Awarded</label>
                                                <input type="hidden" name="title_project_job_award"
                                                    id="title_project_job_award"
                                                    value="{{ $safetyBriefingByContractor->title_project_job_awarded }}">
                                                <p>{{ $safetyBriefingByContractor->title_project_job_awarded }}</p>
                                            </div>


                                            <div class="col-md-4 form-input">
                                                <label for="no_of_workers" class="form-label require">No Of Workers
                                                    Participating Safety Briefing</label>
                                                <input type="hidden" name="no_of_workers" id="no_of_workers"
                                                    value="{{ encryptId($safetyBriefingByContractor->no_of_workers) }}">
                                                <p>{{ $safetyBriefingByContractor->no_of_workers }}</p>
                                            </div>


                                            <div class="col-md-4 form-input">
                                                <label for="start_date_time" class="form-label require">Start Date</label>
                                                <input type="hidden" name="start_date_time" id="start_date_time"
                                                    value="{{ $safetyBriefingByContractor->start_date }}">
                                                <p>{{ displayDateFormat($safetyBriefingByContractor->start_date) }}</p>
                                            </div>

                                            <div class="col-md-4 form-input">
                                                <label for="end_date_time" class="form-label require">End Date</label>
                                                <p>{{ displayDateFormat($safetyBriefingByContractor->end_date) }}</p>
                                            </div>

                                            <div class="col-md-4 form-input">
                                                <div class="col-md-12 form-input">
                                                    <label class="form-label require">Safety Briefing Type</label>
                                                </div>
                                                <div class="col-md-12">
                                                    <p>{{ getLearningManagementType($safetyBriefingByContractor->safety_briefing_type) }}
                                                    </p>
                                                </div>
                                            </div>


                                            <div class="mt-5"
                                                style="background-color:rgb(82, 101, 211); padding: 12px; color:white; margin:5px;">
                                                <h5> Attachments</h5>
                                            </div>

                                            <div class="col-md-4 form-input">
                                                <label for="payment_receipt" class="form-label">Payment Receipt
                                                </label>
                                                <br>
                                                <p>{{ $safetyBriefingByContractorPaymentReceiptUploads->file_original_name }}
                                                </p>
                                            </div>

                                            <div class="col-md-4 form-input">
                                                <label for="letter_of_award_doc" class="form-label">Letter Of
                                                    Award</label>
                                                <br>
                                                <p>{{ $safetyBriefingByContractorAwardUploads->file_original_name }}
                                                </p>
                                            </div>


                                            <div id="hse-approval-block">
                                                <div class="mt-5"
                                                    style="background-color:rgb(82, 101, 211); padding: 12px; color:white; margin:5px;">
                                                    <h5> HSE Approval</h5>
                                                </div>

                                                <div class="col-md-4 form-input ms-2">
                                                    <div class="col-md-12 form-input">
                                                        <label class="form-label require">Validity</label>
                                                    </div>
                                                    <div class="col-md-12">
                                                        <div class="form-check-inline">
                                                            <input class="validity" type="radio"
                                                                value="{{ encryptId(6) }}" id="validity1"
                                                                name="validity">
                                                            <label class="" for="validity1">
                                                                6 Months
                                                            </label>
                                                        </div>
                                                        <div class="form-check-inline">
                                                            <input class="validity" type="radio"
                                                                value="{{ encryptId(12) }}" id="validity2"
                                                                name="validity">
                                                            <label class="" for="validity2">
                                                                12 Months
                                                            </label>
                                                        </div>
                                                    </div>
                                                    <div id="validity-error-container"></div>
                                                    @error('validity')
                                                        <div class="text-danger">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                            </div>



                                            <div id="rejection-remarks-block" class="d-none">
                                                <div class="mt-4"
                                                    style="background-color:rgb(82, 101, 211); padding: 12px; color:white; margin:5px;">
                                                    <h5> Rejection Remarks Details</h5>
                                                </div>

                                                <div class="col-md-12 form-input m-2">
                                                    <label for="" class="form-label require">Remarks</label>
                                                    <textarea class="form-control" name="remarks" id="remarks" rows="5"></textarea>
                                                    @error('remarks')
                                                        <div class="text-danger">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                            </div>




                                            <div class="row card-bottom d-flex">
                                                <div class="col-12 mt-2 mb-3 text-end">
                                                    <hr>
                                                    <button type="submit" data-bs-toggle="tooltip" name="action"
                                                        value="reject" class="btn reject-btn"
                                                        title="Reject">Reject</button>

                                                    <button type="submit" name="action" value="approve"
                                                        class="btn approve-btn" data-bs-toggle="tooltip"
                                                        title="Approve">Approve</button>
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
    <script>
        $(document).ready(function() {
            $("#bu_id").on("change", function() {
                let selectedValue = $(this).val();

                // Only show location if bu_id is NOT equal to 1
                if (selectedValue !== "{{ encryptId(1) }}") {
                    $("#locationContainer").removeClass("d-none");
                    $("#location_id").attr("required", true);
                    $("#lineContainer, #typeContainer, #subLocationContainer").addClass("d-none");
                } else {
                    $("#locationContainer").addClass("d-none");
                    $("#location_id").removeAttr("required");
                    $("#lineContainer, #typeContainer, #subLocationContainer").removeClass("d-none");
                }

                // Additional check for payment receipt visibility
                if (
                    selectedValue === "{{ encryptId(1) }}" ||
                    selectedValue === "{{ encryptId(2) }}"
                ) {
                    $("#payment_receipt_wrapper").removeClass("d-none");
                } else {
                    $("#payment_receipt_wrapper").addClass("d-none");
                }
            }).trigger("change");
        });


        let actionClicked = '';
        $('[name="action"]').on('click', function() {
            actionClicked = $(this).val();

            if (actionClicked === 'reject') {
                $('#rejection-remarks-block').removeClass('d-none');
                $('#hse-approval-block').addClass('d-none');
                $('#remarks').attr('required', true);
            } else {
                $('#rejection-remarks-block').addClass('d-none');
            }
        });

        $(document).ready(function() {
            $("#safety_brief_contractor_pic").validate({
                ignore: [],
                rules: {
                    validity: {
                        required: {
                            depends: function() {
                                return actionClicked === 'approve';
                            },
                        }
                    },
                    remarks: {
                        depends: function() {
                            return actionClicked === 'reject';
                        }
                    }
                },
                messages: {
                    validity: {
                        required: "Please select a validity period."
                    },
                    remarks: {
                        required: "Please enter rejection remarks."
                    }
                },
                errorPlacement: function(error, element) {
                    error.css("color", "red");
                    if (element.attr("name") === "validity") {
                        error.appendTo("#validity-error-container");
                    } else {
                        error.insertAfter(element);
                    }
                }

            });
        });
    </script>
@endpush
