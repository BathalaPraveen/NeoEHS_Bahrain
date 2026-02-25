@extends('admin.layouts.layout')
@section('title', 'Safety Briefing Contractor PIC View')
@section('pageurl', admin_url('learning-management/learning-form/safety-briefing-by-contractor-pic/view'))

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
                            <li class="breadcrumb-item active" aria-current="page">Safety Briefing By Contractor PIC View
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
                                            <h5 class="card-title">Safety Briefing By Contractor PIC View</h5>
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
                                            <div
                                                style="background-color:rgb(82, 101, 211); padding: 12px; color:white; margin:5px;">
                                                <h5> General Information</h5>
                                            </div>

                                            <div class="col-md-4 form-input">
                                                <label for="safety_brief_auto_id" class="form-label ">Safety Briefing
                                                    Id</label>
                                                <p>{{ $safetyBriefingByContractor->safety_briefing_auto_id }}</p>
                                            </div>

                                            <div class="col-md-4 form-input">
                                                <label for="contractor_company" class="form-label ">Company</label>
                                                <p>{{ $safetyBriefingByContractor->company_name }}</p>
                                            </div>


                                            <div class="col-md-4 form-input">
                                                <label for="contractor_id" class="form-label ">Contractor ID</label>
                                                <p>{{ $safetyBriefingByContractor->contractor_id }}</p>
                                            </div>

                                            <div class="col-md-4 form-input">
                                                <label for="contractor_pic" class="form-label ">Contractor
                                                    PIC</label>
                                                <p>{{ $safetyBriefingByContractor->contractor_pic }}</p>
                                            </div>

                                            <div class="col-md-4 form-input">
                                                <label for="contractor_email" class="form-label ">Contractor PIC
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
                                                <input type="hidden" id="bu_id"
                                                    value="{{ encryptId($safetyBriefingByContractor->business_unit) }}">
                                            </div>

                                            <div class="col-md-4 form-input d-none" id="lineContainer">
                                                <label for="safety_brief_line_id" class="form-label ">Line</label>
                                                <p>{{ getLineNamebyId($safetyBriefingByContractor->line_id) }}</p>
                                            </div>

                                            <div class="col-md-4 form-input d-none" id="typeContainer">
                                                <label class="form-label ">Type Name</label>
                                                <p>{{ getTypeNamebyId($safetyBriefingByContractor->type_id) }}</p>
                                            </div>

                                            <div class="col-md-4 form-input d-none" id="subLocationContainer">
                                                <label class="form-label ">Sub Location Name</label>
                                                <p>{{ getSubLocationName($safetyBriefingByContractor->sub_location_id) }}
                                                </p>
                                            </div>


                                            <div class="col-md-4 form-input" id="locationContainer">
                                                <label for="location_id" class="form-label ">Location</label>
                                                <p>{{ getLocationName($safetyBriefingByContractor->location) }}</p>
                                            </div>


                                            <div class="col-md-4 form-input">
                                                <label for="title_project_job_award" class="form-label ">Titile/Project of
                                                    Job Awarded</label>
                                                <p>{{ $safetyBriefingByContractor->title_project_job_awarded }}</p>
                                            </div>


                                            <div class="col-md-4 form-input">
                                                <label for="no_of_workers" class="form-label ">No Of Workers
                                                    Participating Safety Briefing</label>
                                                <p>{{ $safetyBriefingByContractor->no_of_workers }}</p>
                                            </div>


                                            <div class="col-md-4 form-input">
                                                <label for="start_date_time" class="form-label ">Start Date</label>
                                                <p>{{ displayDateFormat($safetyBriefingByContractor->start_date) }}</p>
                                            </div>

                                            <div class="col-md-4 form-input">
                                                <label for="end_date_time" class="form-label ">End Date</label>
                                                <p>{{ displayDateFormat($safetyBriefingByContractor->end_date) }}</p>
                                            </div>

                                            <div class="col-md-4 form-input">
                                                <div class="col-md-12 form-input">
                                                    <label class="form-label ">Safety Briefing Type</label>
                                                </div>
                                                <div class="col-md-12">
                                                    <p>{{ getSafetyBriefingType($safetyBriefingByContractor->safety_briefing_type) }}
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
                                                @if (!empty($safetyBriefingByContractorPaymentReceiptUploads->file_path))
                                                    <a href="{{ asset('storage/' . $safetyBriefingByContractorPaymentReceiptUploads->file_path) }}"
                                                        target="_blank">
                                                        {{ $safetyBriefingByContractorPaymentReceiptUploads->file_original_name ?? '-' }}
                                                    </a>
                                                @else
                                                    -
                                                @endif
                                            </div>

                                            <div class="col-md-4 form-input">
                                                <label for="letter_of_award_doc" class="form-label">Letter Of
                                                    Award</label>
                                                <br>
                                                @if (!empty($safetyBriefingByContractorAwardUploads->file_path))
                                                    <a href="{{ asset('storage/' . $safetyBriefingByContractorAwardUploads->file_path) }}"
                                                        target="_blank">
                                                        {{ $safetyBriefingByContractorAwardUploads->file_original_name ?? '-' }}
                                                    </a>
                                                @else
                                                    -
                                                @endif
                                            </div>



                                            @if ($safetyBriefingByContractor->contractor_pic_form_status > 1 && $safetyBriefingByContractor->contractor_pic_form_status < 3)
                                                <div class="mt-5"
                                                    style="background-color:rgb(82, 101, 211); padding: 12px; color:white; margin:5px;">
                                                    <h5> HSE Approval</h5>
                                                </div>

                                                <div class="col-md-4 form-input">
                                                    <div class="col-md-12 form-input">
                                                        <label class="form-label">Validity</label>
                                                    </div>

                                                    @if ($safetyBriefingByContractor->validity == 6)
                                                        <p>{{ $safetyBriefingByContractor->validity }} Months</p>
                                                    @elseif ($safetyBriefingByContractor->validity == 12)
                                                        <p>{{ $safetyBriefingByContractor->validity }} Months</p>
                                                    @endif

                                                    <div id="validity-error-container"></div>

                                                    @error('validity')
                                                        <div class="text-danger">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                            @endif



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
    </script>
@endpush
