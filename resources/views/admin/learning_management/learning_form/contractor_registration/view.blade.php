@extends('admin.layouts.layout')
@section('title', 'Safety Briefing Material View')
@section('pageurl', admin_url('learning-management/learning-form/contractor-registration-company/view'))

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
                            <li class="breadcrumb-item active" aria-current="page">Contractor Registration Company View</li>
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
                                            <h5 class="card-title">Contractor Registration Company View</h5>
                                        </div>
                                        <div class="ms-auto">


                                            <x-button-back href="{{ admin_url('learning-management/learning-form/contractor-registration-company/list') }}"></x-button-back>

                                        </div>
                                    </div>
                                </div>
                                <hr />
                                <form id="safety_brief_material_edit" novalidate method="POST"
                                    action="{{ admin_url('learning-management/learning-form/contractor-registration-company/edit/submit') }}"
                                    enctype="multipart/form-data">
                                    @csrf
                                    <input type="hidden" name="id"
                                        value="{{ encryptId($contractorRegistration->id) }}">
                                    <div class="p-4 border rounded">
                                        <div class="row g-3">

                                            <div class="col-md-4 form-input">
                                                <label for="ssm_number" class="form-label ">SSM Number</label>
                                                <p>{{ $contractorRegistration->ssm_number }}</p>
                                            </div>

                                            <div class="col-md-4 form-input">
                                                <label for="company_name" class="form-label ">Company Name</label>
                                                <p>{{ $contractorRegistration->company_name }}</p>
                                            </div>

                                            <div class="col-md-4 form-input">
                                                <label for="pic_name" class="form-label ">PIC First Name</label>
                                                <p>{{ $contractorRegistration->pic_first_name }}</p>
                                            </div>

                                            <div class="col-md-4 form-input">
                                                <label for="pic_name" class="form-label ">PIC Last Name</label>
                                                <p>{{ $contractorRegistration->pic_last_name }}</p>
                                            </div>


                                            <div class="col-md-4 form-input">
                                                <label for="email_id" class="form-label ">Email ID</label>
                                                <p>{{ $contractorRegistration->email_id }}</p>
                                            </div>

                                            <div class="col-md-4 form-input">
                                                <label for="phone_number" class="form-label ">Phone Number</label>
                                                <p>{{ $contractorRegistration->phone_number }}</p>
                                            </div>

                                            <div class="col-md-4 form-input">
                                                <label for="pdf_document" class="form-label d-block">Attachment</label>
                                                @if (!empty($contractorRegistrationDocumentUploads->file_path))
                                                    <a href="{{ asset('storage/' . $contractorRegistrationDocumentUploads->file_path) }}"
                                                        target="_blank" id="existing-file">
                                                        {{ $contractorRegistrationDocumentUploads->file_original_name }}
                                                    </a>
                                                @endif
                                            </div>

                                            <div class="mb-3 col-md-4 form-input">
                                                <label class="form-label view_label">{{ __('common.created_by') }}</label>
                                                <div class="view_data">
                                                    <p> {{ getusername($contractorRegistration->created_by) }}</p>
                                                </div>
                                            </div>
                                            <div class=" mb-3 col-md-4 form-input">
                                                <label
                                                    class="form-label view_label">{{ __('common.created_date') }}</label>
                                                <div class="view_data">
                                                    <p>{{ displayDateformat($contractorRegistration->created_at) }}</p>
                                                </div>
                                            </div>
                                            @if ($contractorRegistration->updated_by != null && $contractorRegistration->updated_by != '')
                                                <div class="mb-3 col-md-4 form-input">
                                                    <label class="form-label view_label">Updated By</label>
                                                    <div class="view_data">

                                                        <p>{{ getusername($contractorRegistration->updated_by) }}</p>
                                                    </div>

                                                </div>
                                                <div class="mb-3 col-md-4 form-input">
                                                    <label class="form-label view_label">Updated At</label>
                                                    <div class="view_data">

                                                        <p>{{ displayDateformat($contractorRegistration->updated_at) }}</p>
                                                    </div>

                                                </div>
                                            @endif
                                            <div class=" mb-3 col-md-4 form-input">
                                                <label class="form-label view_label">{{ __('common.status') }}</label>
                                                <div class="view_data">
                                                    <p>{!! getActiveStatus($contractorRegistration->status) !!}</p>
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
