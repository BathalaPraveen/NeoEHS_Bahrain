@extends('admin.layouts.layout')
@section('title', 'Legal Form Approval')
@section('pageurl', admin_url('legal-register/legal-register-act/list'))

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
                            <li class="breadcrumb-item" aria-current="page">Legal Register</li>
                            <li class="breadcrumb-item" aria-current="page">Legal Register Act</li>
                            <li class="breadcrumb-item active" aria-current="page">Legal Register Approval</li>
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
                                            <h5 class="card-title">Legal Register Form Approval</h5>
                                        </div>
                                        <div class="ms-auto">

                                            <x-button-back
                                                href="{{ admin_url('legal-register/legal-register-act/list') }}"></x-button-back>
                                        </div>
                                    </div>
                                </div>
                                <hr />

                                @foreach ($legalregisterform as $legalregister)
                                    <div class="p-4 border rounded" style="margin-bottom:15px;">
                                        <div class="row g-3">

                                            <div class="container-bg">
                                                <h5>Legal Register Information</h5>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-group form-input">
                                                    <label for="act_form_auto_id" class="form-label">Legal Act Auto
                                                        Id</label>
                                                    <p>{{ $legalregister->act_form_auto_id }}</p>
                                                </div>
                                            </div>

                                            <div class="col-md-4">
                                                <div class="form-group form-input">
                                                    <label for="part" class="form-label">Part</label>
                                                    <p>{{ $legalregister->part }}</p>
                                                </div>
                                            </div>

                                            <div class="col-md-4">
                                                <div class="form-group form-input">
                                                    <label for="section" class="form-label">Section</label>
                                                    <p>{{ $legalregister->section }}</p>
                                                </div>
                                            </div>


                                            <div class="col-md-12">
                                                <div class="form-group form-input">
                                                    <label for="summery_item" class="form-label">Summary Item</label>
                                                    <p>{{ $legalregister->summery_item }}</p>
                                                </div>
                                            </div>

                                            <div class="col-md-4 mb-3 form-input">
                                                <label for="department" class="form-label">Business Unit</label>
                                                <p>{{ getBusinessname($legalregister->main_bu_id) }}</p>
                                            </div>

                                            <div class="col-md-4 mb-3 form-input">
                                                <label for="department" class="form-label">Business Unit</label>
                                                <p>{{ getBusinessname($legalregister->main_bu_id) }}</p>
                                            </div>

                                            @php
                                                $buName = getBusinessname($legalregister->main_bu_id);
                                            @endphp

                                            @if ($buName === 'Rapid Rail')
                                                <div class="col-md-4 mb-3 form-input">
                                                    <label for="department" class="form-label">Line</label>
                                                    <p>{{ getLineNamebyId($legalregister->main_line_id) }}</p>
                                                </div>
                                            @elseif ($buName !== 'PMB')
                                                <div class="col-md-4 mb-3 form-input">
                                                    <label for="department" class="form-label">Location</label>
                                                    <p>{{ getLocationName($legalregister->main_location_id) }}</p>
                                                </div>
                                            @endif

                                            <div class="col-md-4 mb-3 form-input">
                                                <label for="department" class="form-label">Application</label>
                                                <p>{{ getApplicationName($legalregister->department) }}</p>
                                            </div>


                                            <div class="col-md-4">
                                                <div class="form-group form-input">
                                                    <label class="form-label">Compliance</label>
                                                    <p>{{ DisplayCompliance($legalregister->compliances) }}</p>
                                                </div>
                                            </div>

                                            @php
                                                $legalregisterUploads = GetLegalRegisterActUploads($legalregister->id);
                                            @endphp

                                            @forelse ($legalregisterUploads as $upload)
                                                <div class="col-md-3 mb-3 mt-2 d-flex flex-column">
                                                    <a href="{{ asset('storage/uploads/legal_register/' . $upload->file_name) }}"
                                                        target="_blank"
                                                        class="file-link btn btn-primary">{{ $upload->file_original_name }}</a>

                                                </div>
                                            @empty
                                            @endforelse

                                            @if ($legalregister->compliances == 2)
                                                <div class="p-4 border rounded" style="margin-bottom:15px;">
                                                    <div class="row g-3">
                                                        <div class="container-bg">
                                                            <h5>Compliance Details</h5>
                                                        </div>
                                                        <div class="car-container">
                                                            <div class="row">

                                                                <div class="col-md-4 mb-3 form-input">
                                                                    <label for="bu" class="form-label">Business
                                                                        Unit</label>
                                                                    <p>{{ getBusinessname($legalregister->bu) }}
                                                                    </p>
                                                                </div>


                                                                @if ($legalregister->bu == 1)
                                                                    <div class="col-md-4 mb-3 form-input">
                                                                        <label for="line_id"
                                                                            class="form-label">Line</label>
                                                                        <p>{{ getLineNamebyId($legalregister->line_id) }}
                                                                        </p>
                                                                    </div>

                                                                    <div class="col-md-4 mb-3 form-input">
                                                                        <label for="type_id"
                                                                            class="form-label">Type</label>
                                                                        <p>{{ getTypeNamebyId($legalregister->type_id) }}
                                                                        </p>
                                                                    </div>

                                                                    <div class="col-md-4 mb-3 form-input">
                                                                        <label for="sub_location_id" class="form-label">Sub
                                                                            location</label>
                                                                        <p>{{ getSubLocationName($legalregister->sub_location_id) }}
                                                                        </p>
                                                                    </div>
                                                                @else
                                                                    <div class="col-md-4 mb-3 form-input">
                                                                        <label for="location"
                                                                            class="form-label">Location</label>
                                                                        <p>{{ getLocationName($legalregister->location_id) }}
                                                                        </p>
                                                                    </div>
                                                                @endif



                                                                <div class="col-md-4 mb-3 form-input">
                                                                    <label for="send_to_department"
                                                                        class="form-label">Department</label>
                                                                    <p>{{ getDepartmentName($legalregister->send_to_department) }}
                                                                    </p>
                                                                </div>

                                                                <div class="col-md-4">
                                                                    <div class="form-group form-input">
                                                                        <label class="form-label">Non
                                                                            Conformance</label>
                                                                        <p>{{ getNonConformanceName($legalregister->non_conformance) }}
                                                                        </p>
                                                                    </div>
                                                                </div>

                                                                <div class="col-md-4">
                                                                    <div class="form-group form-input">
                                                                        <label class="form-label">Remark</label>
                                                                        <p>{{ $legalregister->remark }}</p>
                                                                    </div>
                                                                </div>

                                                                <div class="col-md-4 form-input">
                                                                    <label for="issued_by_id" class="form-label">Issued
                                                                        By</label>
                                                                    <p>{{ getusername($legalregister->issued_by_id) }}
                                                                    </p>
                                                                </div>

                                                                <div class="col-md-4 form-input">
                                                                    <label for="issue_date" class="form-label">Issue
                                                                        Date</label>
                                                                    <p>{{ Displaydateformat($legalregister->issue_date) }}
                                                                    </p>
                                                                </div>

                                                                <div class="col-md-4 form-input">
                                                                    <label for="targeted_date" class="form-label">Trageted
                                                                        Date</label>
                                                                    <p>{{ Displaydateformat($legalregister->targeted_date) }}
                                                                    </p>
                                                                </div>
                                                                <div
                                                                    style="background-color:rgb(82, 101, 211); padding: 12px; color:white; margin:10px;">
                                                                    <h5>Evidence Upload</h5>
                                                                </div>
                                                                <strong>Evidence Upload</strong>
                                                                <div class="row">
                                                                    @foreach ($legalregisterUploads as $upload)
                                                                        <div class="col-md-3 mb-3 mt-2 d-flex flex-column">

                                                                            <a href="{{ asset('storage/uploads/legal_register/' . $upload->file_name) }}"
                                                                                target="_blank"
                                                                                class="file-link btn btn-primary">{{ $upload->file_original_name }}</a>

                                                                        </div>
                                                                    @endforeach
                                                                    <div class="col-md-12">
                                                                        <div class="form-group form-input">
                                                                            <label for="remarks"
                                                                                class="form-label">Remarks</label>
                                                                            <p>{{ $legalregister->remarks }}</p>

                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            @endif
                                        </div>
                                    </div>
                                @endforeach

                                @php
                                    $evaluator_comments = GetLegalApprovalDetails(
                                        $legalregisteracts->id,
                                        LEGAL_EVALUATED_APPROVED,
                                    );
                                    $recomended_comments = GetLegalApprovalDetails(
                                        $legalregisteracts->id,
                                        LEGAL_RECOMMENDED_APPROVED,
                                    );
                                    $final_approver_comments = GetLegalApprovalDetails(
                                        $legalregisteracts->id,
                                        LEGAL_APPROVER_APPROVED,
                                    );
                                @endphp


                                @if ($evaluator_comments)
                                    <div class="container">
                                        <div class="p-4 border rounded" style="margin-bottom:15px;">
                                            <div class="row g-3">

                                                <div class="container-bg">
                                                    <h5>Evaluated Action</h5>
                                                </div>
                                                <div class="row mb-3">
                                                    <div class="form-group form-input col-md-4">
                                                        <label class="form-label" for="evaluated_remarks">Approver
                                                            Name:</label>
                                                        <p>{{ getUsername($evaluator_comments->action_taken_by) }}</p>
                                                    </div>
                                                    <div class="form-group form-input col-md-4">
                                                        <label class="form-label" for="evaluated_remarks">Date:
                                                        </label>
                                                        <p>{{ Displaydateformat($evaluator_comments->created_at) }}
                                                        </p>
                                                    </div>
                                                    <div class="form-group form-input col-md-12">
                                                        <label class="form-label" for="evaluated_remarks">Evaluated
                                                            Comments:</label>
                                                        <p>{{ $evaluator_comments->remarks }}</p>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @endif

                                @if ($recomended_comments)
                                    <div class="container">
                                        <div class="p-4 border rounded" style="margin-bottom:15px;">
                                            <div class="row g-3">

                                                <div class="container-bg">
                                                    <h5>Legal Recomender Action</h5>
                                                </div>
                                                <div class="row mb-3">
                                                    <div class="form-group form-input col-md-4">
                                                        <label class="form-label" for="evaluated_remarks">Approver
                                                            Name:</label>
                                                        <p>{{ getUsername($recomended_comments->action_taken_by) }}
                                                        </p>
                                                    </div>
                                                    <div class="form-group form-input col-md-4">
                                                        <label class="form-label" for="evaluated_remarks">Date:
                                                        </label>
                                                        <p>{{ Displaydateformat($recomended_comments->created_at) }}
                                                        </p>
                                                    </div>
                                                    <div class="form-group form-input col-md-12">
                                                        <label class="form-label" for="evaluated_remarks">Evaluated
                                                            Comments:</label>
                                                        <p>{{ $recomended_comments->remarks }}</p>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @endif


                                @if ($final_approver_comments)
                                    <div class="container">
                                        <div class="p-4 border rounded" style="margin-bottom:15px;">
                                            <div class="row g-3">

                                                <div class="container-bg">
                                                    <h5>Legal Approver Action</h5>
                                                </div>
                                                <div class="row mb-3">
                                                    <div class="form-group form-input col-md-4">
                                                        <label class="form-label" for="evaluated_remarks">Approver
                                                            Name:</label>
                                                        <p>{{ getUsername($final_approver_comments->action_taken_by) }}
                                                        </p>
                                                    </div>
                                                    <div class="form-group form-input col-md-4">
                                                        <label class="form-label" for="evaluated_remarks">Date:
                                                        </label>
                                                        <p>{{ Displaydateformat($final_approver_comments->created_at) }}
                                                        </p>
                                                    </div>
                                                    <div class="form-group form-input col-md-12">
                                                        <label class="form-label" for="evaluated_remarks">Evaluated
                                                            Comments:</label>
                                                        <p>{{ $final_approver_comments->remarks }}</p>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @endif

                                @if (
                                    ($legalregisteracts->act_status == LEGAL_EVALUATED_PENDING ||
                                        $legalregisteracts->act_status == LEGAL_EVALUATED_REJECTED ||
                                        $legalregisteracts->act_status == LEGAL_RECOMMENDED_REJECTED ||
                                        $legalregisteracts->act_status == LEGAL_APPROVER_REJECTED) &&
                                        $type == 'evaluatedapproval')
                                    <div class="card">
                                        <div class="card-body">
                                            <div class="card-header">
                                                <div class="position-relative">
                                                    <h5 class="card-title">Legal Evaluated Approval</h5>
                                                </div>
                                            </div>
                                            <div class="container">
                                                <form
                                                    action="{{ admin_url('legal-register/legal-register-act/evaluatedSubmit') }}"
                                                    method="POST" id="approval_form">
                                                    @csrf
                                                    <input type="hidden" name="id"
                                                        value="{{ encryptId($legalregisteracts->id) }}">
                                                    <div class="row">
                                                        <div class="col-md-4 form-group m-3">
                                                            <label class="form-label">Approver Name:</label>
                                                            <input type="text" class="form-control"
                                                                value="{{ getUsername(Auth::id()) }}" readonly />
                                                        </div>
                                                        <div class="col-md-4 form-group m-3">
                                                            <label class="form-label">Date:</label>
                                                            <input type="text" class="form-control"
                                                                value="{{ todaydatetime() }}" readonly />
                                                        </div>
                                                        <div class="col-md-12 m-3 form-input">
                                                            <label for="reason"
                                                                class="form-label require">Reason</label>
                                                            <textarea class="form-control" id="reason" style="resize: none" name="reason" rows="3"></textarea>
                                                        </div>
                                                        <div class="row card-bottom d-flex">
                                                            <div class="col-12 mt-2 mb-3 text-end">
                                                                <button type="submit" data-bs-toggle="tooltip"
                                                                    name="action" value="reject" class="btn reject-btn"
                                                                    title="Reject">Reject</button>

                                                                <button type="submit" name="action" value="approve"
                                                                    class="btn approve-btn" data-bs-toggle="tooltip"
                                                                    title="Approve">Approve</button>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                @endif

                                @if ($legalregisteracts->act_status == LEGAL_EVALUATED_APPROVED && $type == 'recomenderapproval')
                                    <div class="card">
                                        <div class="card-body">
                                            <div class="card-header">
                                                <div class="position-relative">
                                                    <h5 class="card-title">Legal Recomender Approval</h5>
                                                </div>
                                            </div>
                                            <div class="container">
                                                <form
                                                    action="{{ admin_url('legal-register/legal-register-act/recomendersubmit') }}"
                                                    method="POST" id="approval_form">
                                                    @csrf
                                                    <input type="hidden" name="id"
                                                        value="{{ encryptId($legalregisteracts->id) }}">
                                                    <div class="row">
                                                        <div class="col-md-4 form-group m-3">
                                                            <label class="form-label">Approver Name:</label>
                                                            <input type="text" class="form-control"
                                                                value="{{ getUsername(Auth::id()) }}" readonly />
                                                        </div>
                                                        <div class="col-md-4 form-group m-3">
                                                            <label class="form-label">Date:</label>
                                                            <input type="text" class="form-control"
                                                                value="{{ todaydatetime() }}" readonly />
                                                        </div>
                                                        <div class="col-md-12 m-3 form-input">
                                                            <label for="reason"
                                                                class="form-label require">Reason</label>
                                                            <textarea class="form-control" id="reason" style="resize: none" name="reason" rows="3"></textarea>
                                                        </div>
                                                        <div class="row card-bottom d-flex">
                                                            <div class="col-12 mt-2 mb-3 text-end">
                                                                <button type="submit" data-bs-toggle="tooltip"
                                                                    name="action" value="reject" class="btn reject-btn"
                                                                    title="Reject">Reject</button>

                                                                <button type="submit" name="action" value="approve"
                                                                    class="btn approve-btn" data-bs-toggle="tooltip"
                                                                    title="Approve">Approve</button>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                @endif

                                @if ($legalregisteracts->act_status == LEGAL_RECOMMENDED_APPROVED && $type == 'approversubmit')
                                    <div class="card">
                                        <div class="card-body">
                                            <div class="card-header">
                                                <div class="position-relative">
                                                    <h5 class="card-title">Legal Approver Approval</h5>
                                                </div>
                                            </div>
                                            <div class="container">
                                                <form
                                                    action="{{ admin_url('legal-register/legal-register-act/approversubmit') }}"
                                                    method="POST" id="approval_form">
                                                    @csrf
                                                    <input type="hidden" name="id"
                                                        value="{{ encryptId($legalregisteracts->id) }}">
                                                    <div class="row">
                                                        <div class="col-md-4 form-group m-3">
                                                            <label class="form-label">Approver Name:</label>
                                                            <input type="text" class="form-control"
                                                                value="{{ getUsername(Auth::id()) }}" readonly />
                                                        </div>
                                                        <div class="col-md-4 form-group m-3">
                                                            <label class="form-label">Date:</label>
                                                            <input type="text" class="form-control"
                                                                value="{{ todaydatetime() }}" readonly />
                                                        </div>
                                                        <div class="col-md-12 m-3 form-input">
                                                            <label for="reason"
                                                                class="form-label require">Reason</label>
                                                            <textarea class="form-control" id="reason" style="resize: none" name="reason" rows="3"></textarea>
                                                        </div>
                                                        <div class="row card-bottom d-flex">
                                                            <div class="col-12 mt-2 mb-3 text-end">
                                                                <button type="submit" data-bs-toggle="tooltip"
                                                                    name="action" value="reject" class="btn reject-btn"
                                                                    title="Reject">Reject</button>

                                                                <button type="submit" name="action" value="approve"
                                                                    class="btn approve-btn" data-bs-toggle="tooltip"
                                                                    title="Approve">Approve</button>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@stop
@push('script')
    <script>
        $(document).ready(function() {

            $("#approval_form").validate({
                rules: {
                    reason: {
                        required: true
                    },
                },
                messages: {
                    reason: "Please enter Reason.",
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
                    validator.errorList.forEach(function(error) {
                        console.log("Field: " + error.element.name + ", Error: " + error
                            .message);
                    });
                }
            });
        });
    </script>
@endpush
