@extends('admin.layouts.layout')
@section('title', 'Legal Register View')
@section('pageurl', admin_url('legal-register/legal-register-form/view'))

@section('content')
    @push('style')
        <style>
            .::after {
                content: ' *';
                color: red;
            }
        </style>
    @endpush
    <div class="main-content app-content">
        <div class="container-fluid">
            <div class="card page-breadcrumb d-none d-sm-flex p-2 mb-3">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb mb-0 p-0">
                        <li class="breadcrumb-item">
                            <a href="{{ admin_url('home') }}"><i class="bx bx-home-alt"></i></a>
                        </li>
                        <li class="breadcrumb-item">Legal Register Form</li>
                        <li class="breadcrumb-item"><a
                                href="{{ admin_url('legal-register/legal-register-form/list') }}">Legal Register Form
                                List</a></li>
                        <li class="breadcrumb-item active">Legal Register Form View</li>
                    </ol>
                </nav>
            </div>

            <div class="row">
                <div class="col-12">
                    <div class="card mainCard">
                        <div class="card-header d-lg-flex align-items-center gap-3">
                            <h5 class="card-title">Legal Register Form View</h5>
                            <div class="ms-auto">
                                <x-button-back
                                    href="{{ admin_url('legal-register/legal-register-form/list/' . encryptId($legalregister->legal_register_act_id)) }}"></x-button-back>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="p-4 border rounded">
                                <div class="row g-3">

                                    <div class="col-md-4">
                                        <div class="form-group form-input">
                                            <label for="act_form_auto_id" class="form-label">Legal Act Auto Id</label>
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

                                    <div class="mb-3 col-md-4 form-input">
                                        <label class="form-label view_label">{{ __('common.created_by') }}</label>
                                        <div class="view_data">
                                            <p> {{ getusername($legalregister->created_by) }}</p>
                                        </div>
                                    </div>

                                    <div class="mb-3 col-md-4 form-input">
                                        <label class="form-label view_label">{{ __('common.created_date') }}</label>
                                        <div class="view_data">
                                            <p>{{ displayDateformat($legalregister->created_at) }}</p>
                                        </div>
                                    </div>
                                    @if ($legalregister->updated_by != null && $legalregister->updated_by != '')
                                        <div class="mb-3 col-md-4 form-input">
                                            <label class="form-label view_label">Updated By</label>
                                            <div class="view_data">
                                                <p>{{ getusername($legalregister->updated_by) }}</p>
                                            </div>
                                        </div>

                                        <div class="mb-3 col-md-4 form-input">
                                            <label class="form-label view_label">Updated At</label>
                                            <div class="view_data">
                                                <p>{{ displayDateformat($legalregister->updated_at) }}</p>
                                            </div>
                                        </div>
                                    @endif

                                    @if ($legalregister->compliances == 2)

                                        <div class="p-4 border rounded" style="margin-bottom:15px;">
                                            <div class="row g-3">
                                                <div class="container-bg">

                                                    <h5>Compliance Details</h5>
                                                </div>

                                                <div class="">
                                                    <div class="row">

                                                        <div class="col-md-4 mb-3 form-input">
                                                            <label for="bu" class="form-label">Business
                                                                Unit</label>
                                                            <p>{{ getBusinessname($legalregister->bu) }}</p>
                                                        </div>

                                                        @if ($legalregister->bu == 1 || $legalregister->bu == 'Rapid Rail')
                                                            <div class="col-md-4 mb-3 form-input">
                                                                <label for="line" class="form-label">Line</label>
                                                                <p>{{ getLineNamebyId($legalregister->line_id) }}</p>
                                                            </div>

                                                            <div class="col-md-4 mb-3 form-input">
                                                                <label for="type" class="form-label">Type</label>
                                                                <p>{{ getTypeNamebyId($legalregister->type_id) }}</p>
                                                            </div>

                                                            <div class="col-md-4 mb-3 form-input">
                                                                <label for="sub_location" class="form-label">Sub
                                                                    Location</label>
                                                                <p>{{ getSubLocationName($legalregister->sub_location_id) }}
                                                                </p>
                                                            </div>
                                                        @else
                                                            <div class="col-md-4 mb-3 form-input">
                                                                <label for="location" class="form-label">Location</label>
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
                                                                <label class="form-label">Non Conformance</label>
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
                                                            <p>{{ getusername($legalregister->issued_by_id) }}</p>
                                                        </div>

                                                        <div class="col-md-4 form-input">
                                                            <label for="issue_date" class="form-label">Issue
                                                                Date</label>
                                                            <p>{{ displaydateformat($legalregister->issue_date) }}</p>
                                                        </div>

                                                        <div class="col-md-4 form-input">
                                                            <label for="targeted_date" class="form-label">Targeted
                                                                Date</label>
                                                            <p>{{ displaydateformat($legalregister->targeted_date) }}
                                                            </p>
                                                        </div>
                                                    </div>
                                                </div>

                                            </div>
                                        </div>
                                    @endif

                                    <div class="p-4 border rounded" style="margin-bottom:15px;">
                                        <div class="row g-3">
                                            <div class="container-bg">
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
                                            </div>

                                            <div class="col-md-12">
                                                <div class="form-group form-input">
                                                    <label for="remarks" class="form-label">Remarks</label>
                                                    <p>{{ $legalregister->remarks }}</p>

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
        </div>
    </div>
@stop
