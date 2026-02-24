@extends('admin.layouts.pdf-layout')

@section('pdf')

@section('content')
    <div class="main-content app-content">
        <div class="container-fluid">
            <div class="row">
                <div class="col">
                    <div class="card mainCard">
                        <div class="card border-top border-0 border-4 border-primary">
                            <div class="card-body">
                                <div class="card-header">
                                    <div class="d-lg-flex align-items-center gap-3">
                                        <div class="position-relative">
                                            <h5 class="card-title">Contractor Registration Company Pdf</h5>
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
                                                <label for="ssm_number" class="form-label require">SSM Number</label>
                                                <p>{{ $contractorRegistration->ssm_number }}</p>
                                            </div>

                                            <div class="col-md-4 form-input">
                                                <label for="company_name" class="form-label require">Company Name</label>
                                                <p>{{ $contractorRegistration->company_name }}</p>
                                            </div>

                                            <div class="col-md-4 form-input">
                                                <label for="pic_name" class="form-label require">PIC First Name</label>
                                                <p>{{ $contractorRegistration->pic_first_name }}</p>
                                            </div>

                                            <div class="col-md-4 form-input">
                                                <label for="pic_name" class="form-label require">PIC Last Name</label>
                                                <p>{{ $contractorRegistration->pic_last_name }}</p>
                                            </div>

                                            <div class="col-md-4 form-input">
                                                <label for="email_id" class="form-label require">Email ID</label>
                                                <p>{{ $contractorRegistration->email_id }}</p>
                                            </div>

                                            <div class="col-md-4 form-input">
                                                <label for="phone_number" class="form-label require">Phone Number</label>
                                                <p>{{ $contractorRegistration->phone_number }}</p>
                                            </div>

                                            <div class="col-md-12 form-input">
                                                <label for="pdf_document" class="form-label d-block">Attachment</label>
                                                @if (!empty($contractorRegistrationDocumentUploads->file_path))
                                                    <p>
                                                        <a href="{{ asset('storage/' . $contractorRegistrationDocumentUploads->file_path) }}"
                                                            target="_blank" id="existing-file">
                                                            {{ $contractorRegistrationDocumentUploads->file_original_name }}
                                                        </a>
                                                    </p>

                                                    <div class="mt-2">
                                                        <iframe
                                                            src="{{ asset('storage/' . $contractorRegistrationDocumentUploads->file_path) }}"
                                                            width="100%" height="600px"
                                                            style="border:1px solid #ccc;"></iframe>
                                                    </div>
                                                @else
                                                    <p>No document uploaded.</p>
                                                @endif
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

@endsection
