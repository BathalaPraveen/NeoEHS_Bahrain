@extends('admin.layouts.layout')
@section('title', 'Legal Register Car Re-Assing')
@section('pageurl', admin_url('legal-register/legal-register-car/approval'))

@section('content')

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
                            <li class="breadcrumb-item" aria-current="page">Legal Register </li>
                            <li class="breadcrumb-item active" aria-current="page">Legal Register Car</li>
                            <li class="breadcrumb-item active" aria-current="page">Legal Register CAR Re-Assing</li>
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
                                            <h5 class="card-title">Legal CAR Re-Assing</h5>
                                        </div>
                                        <div class="ms-auto">


                                            <x-button-back
                                                href="{{ admin_url('legal-register/legal-register-car/list') }}"></x-button-back>
                                        </div>
                                    </div>
                                </div>
                                <hr />

                                <div class="p-4 border rounded" style="margin-bottom:15px;">
                                    <div class="row g-3">

                                        <div class="container-bg">
                                            <h5>Legal CAR Information</h5>
                                        </div>

                                        <div class="row g-3" style="margin-top: 15px">
                                            <div class="col-md-4 form-input">
                                                <label for="" class="form-label">Legal CAR
                                                    ID</label>
                                                <div>{{ $legal_car->auto_id }}</div>
                                            </div>

                                            <div class="col-md-4 form-input">
                                                <label for="" class="form-label">Legal Form Auto
                                                    ID</label>
                                                <div>{{ $legal_car->legal_form_auto_id }}</div>
                                            </div>

                                            <div class="col-md-4 form-input">
                                                <label for="" class="form-label">Act Name
                                                    </label>
                                                <div>{{ getActname($legal_car->legal_act_name_id) }}</div>
                                            </div>

                                            <div class="col-md-4 form-input">
                                                <label for="" class="form-label font-weight-bold">Business
                                                    Unit</label>
                                                <div>{{ getBusinessUnit($legal_car->bu_id) }}
                                                </div>
                                            </div>
                                            @if ($legal_car->bu_id == RAPID_RAIL)
                                                <div class="col-md-4 form-input">
                                                    <label for="" class="form-label font-weight-bold">Line</label>
                                                    <div>{{ getLineNamebyId($legal_car->line_id) }}
                                                    </div>
                                                </div>
                                                <div class="col-md-4 form-input">
                                                    <label for="" class="form-label font-weight-bold">Type</label>
                                                    <div>{{ getTypeNamebyId($legal_car->type_id) }}
                                                    </div>
                                                </div>
                                                <div class="col-md-4 form-input">
                                                    <label for="" class="form-label font-weight-bold">Sub
                                                        Location</label>
                                                    <div>
                                                        {{ getSubLocationName($legal_car->sub_location_id) }}
                                                    </div>
                                                </div>
                                            @else
                                                <div class="col-md-4 form-input">
                                                    <label for=""
                                                        class="form-label font-weight-bold">Location</label>
                                                    <div>{{ getLocationName($legal_car->location_id) }}
                                                    </div>
                                                </div>
                                            @endif
                                            <div class="col-md-4 form-input">
                                                <label for="" class="form-label">Department </label>
                                                <div>{{ getDepartmentname($legal_car->department_id) }}
                                                </div>
                                            </div>
                                            <div class="col-md-4 form-input">
                                                <label for="" class="form-label">Non Conformance
                                                </label>
                                                <div>
                                                    {{ getNonConformanceName($legal_car->legal_nonConformance_id) }}
                                                </div>
                                            </div>
                                            <div class="col-md-12 form-input">
                                                <label for="" class="form-label">Remark</label>
                                                <div>{{ $legal_car->legal_remarks }}</div>
                                            </div>
                                            <div class="col-md-4 form-input">
                                                <label for="" class="form-label">Issued by</label>
                                                <div>{{ getUsername($legal_car->act_issued_by) }}</div>
                                            </div>
                                            <div class="col-md-4 form-input">
                                                <label for="" class="form-label">Issue Date</label>
                                                <div>{{ Displaydateformat($legal_car->act_issue_date) }}
                                                </div>
                                            </div>
                                            <div class="col-md-4 form-input">
                                                <label for="" class="form-label">Targeted Date</label>
                                                <div>
                                                    {{ Displaydateformat($legal_car->legal_targeted_date) }}
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <form action="{{ admin_url('legal-register/legal-register-car/reassign/submit') }}"
                                    method="POST" autocomplete="off" id="reassign_form" enctype="multipart/form-data">
                                    @csrf
                                    <input type="hidden" name="id" id="id"
                                        value="{{ encryptId($legal_car->id) }}">
                                    <div class="p-4 border rounded" style="margin-bottom:15px;">
                                        <div class="row g-3">

                                            <div class="container-bg">
                                                <h5>Assign Person Information</h5>
                                            </div>

                                            <div class="col-md-4 form-input mb-3">
                                                <label for="" class="form-label require">Status</label>
                                                <select name="accept_status" id="accept_status"
                                                    class="form-control select2">
                                                    <option value="">Select Status</option>
                                                    <option
                                                        value="{{ encryptId(1) }}"{{ $legal_car->accept_status == 1 ? 'selected' : '' }}>
                                                        Accept</option>
                                                    <option
                                                        value="{{ encryptId(2) }}"{{ $legal_car->accept_status == 2 ? 'selected' : '' }}>
                                                        Irrelevent</option>
                                                    <option
                                                        value="{{ encryptId(3) }}"{{ $legal_car->accept_status == 3 ? 'selected' : '' }}>
                                                        Duplicate</option>
                                                </select>
                                            </div>

                                            <div class="accept-container row mb-3">
                                                <div class="col-md-4 form-input mb-3">
                                                    <label for="" class="form-label require">Assign
                                                        Person</label>
                                                    <select name="pic" id="pic" class="form-control select2">
                                                        <option value="">Select Person</option>

                                                    </select>
                                                </div>
                                                <div class="col-md-4 form-input mb-3">
                                                    <label for="" class="form-label require">Target
                                                        Date</label>
                                                    <input type="text" name="pic_targeted_date" id="pic_targeted_date"
                                                        class="form-control"
                                                        value="{{ displaydateformat($legal_car->pic_targeted_date) }}">
                                                </div>
                                            </div>

                                            <div class="other-container row mb-3">
                                                <div class="row g-3">
                                                    <div class="container-bg"
                                                        style="display: flex; justify-content: space-between; align-items: center;">
                                                        <h5>Uploads</h5>
                                                    </div>
                                                </div>

                                                <div class="row fileuploadrow-evidence">
                                                    @if ($legal_car_evidance->isEmpty())
                                                        <div class="col-md-3 form-input">
                                                            <div class="fileinput fileinput-new"
                                                                data-provides="fileinput">
                                                                <div class="fileinput-preview img-thumbnail"
                                                                    data-trigger="fileinput"
                                                                    style="width: 200px; height: 150px;">
                                                                </div>
                                                                <div
                                                                    style="display: inline-block;float:left;margin-right:5px;">
                                                                    <span class="btn-file" style="display: inline-block;">
                                                                        <span
                                                                            class=" btn btn-sm btn-primary fileinput-new">Upload
                                                                            attachment</span>
                                                                        <a href="#"
                                                                            class="btn btn-sm btn-warning fileinput-exists"
                                                                            data-dismiss="fileinput">Remove</a>

                                                                        <input type="file" name="evidence_upload[]"
                                                                            class="initialfilerequire image-font-size"
                                                                            accept="image/jpeg, image/jpg, image/png"
                                                                            data-msg-accept="Accepts only JPG, JPEG, PNG files"
                                                                            data-msg-required="Please upload photo"
                                                                            onchange="validateFileType(this)">
                                                                    </span>

                                                                    <span
                                                                        class="btn btn-sm btn-danger deleteFile-evidence">Delete</span>

                                                                </div>
                                                            </div>
                                                            <p class="upload-mini-txt image-font-size">Accepts only
                                                                JPG,
                                                                JPEG files</p>
                                                            @error('evidence_upload[]')
                                                                <div class="text-danger">{{ $message }}</div>
                                                            @enderror
                                                        </div>
                                                    @else
                                                        @foreach ($legal_car_evidance as $upload)
                                                            <div class="col-md-3">
                                                                <input type="hidden" name="upload_id[]"
                                                                    value="{{ $upload->id }}">
                                                                <div class="fileinput fileinput-new"
                                                                    data-provides="fileinput">
                                                                    <div class="fileinput-preview img-thumbnail"
                                                                        data-trigger="fileinput"
                                                                        style="width: 200px; height: 150px; display: flex; justify-content: center; align-items: center; flex-direction: column;">
                                                                        @if (in_array(strtolower($upload->file_extension), ['jpg', 'jpeg']))
                                                                            <img src="{{ asset('storage/uploads/legal_register/legal_car/evidence_upload/' . $upload->file_name) }}"
                                                                                alt="Uploaded Image"
                                                                                style="max-width: 100%; max-height: 100%; object-fit: contain;">
                                                                        @else
                                                                            <a href="{{ asset('storage/uploads/legal_register/legal_car/evidence_upload/' . $upload->file_name) }}"
                                                                                target="_blank"
                                                                                class="file-link">{{ $upload->file_original_name }}</a>
                                                                        @endif
                                                                    </div>

                                                                    <div
                                                                        style="display: inline-block; float:left; margin-right:5px;">
                                                                        @if ($upload->file_path)
                                                                            <span
                                                                                class="btn btn-sm btn-danger deleteFile-evidence">Delete</span>
                                                                        @endif
                                                                        <span class="btn-file"
                                                                            style="display: inline-block;">
                                                                            @if ($upload->file_path)
                                                                                <span
                                                                                    class="btn btn-sm btn-warning">Change</span>
                                                                            @else
                                                                                <span
                                                                                    class="btn btn-sm btn-primary fileinput-new">Upload
                                                                                    attachment</span>
                                                                            @endif
                                                                            <input type="file" name="evidence_upload[]"
                                                                                class="image-font-size" accept="image/*"
                                                                                data-msg-accept="Accepts only JPG, JPEG files"
                                                                                data-msg-required="Please upload a file"
                                                                                onchange="validateFileType(this)">
                                                                        </span>
                                                                    </div>
                                                                </div>
                                                                <p class="upload-mini-txt image-font-size">Accepts only
                                                                    JPG, JPEG files</p>
                                                            </div>
                                                        @endforeach
                                                    @endif

                                                    @error('evidence_upload[]')
                                                        <div class="text-danger">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                            </div>

                                            <div class="col-md-12 form-input mb-3">
                                                <label for="" class="form-label require">Remarks</label>
                                                <textarea name="remarks" id="remarks" rows="3" class="form-control">{{ $legal_car->remarks }}</textarea>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row card-bottom d-flex">
                                        <div class="col-12 mt-2 mb-3 text-end">
                                            <hr>
                                            <x-button-reset class=""></x-button-reset>
                                            <x-button-submit></x-button-submit>
                                        </div>
                                    </div>
                                </form>

                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!--end row-->
@stop

@push('script')
    <script>
        $(document).ready(function() {
            function toggleAcceptContainer(value) {
                if (value === '{{ encryptId(1) }}') {
                    $('.accept-container').slideDown();
                    $('.other-container').slideUp();
                } else {
                    $('.accept-container').slideUp();
                    $('.other-container').slideDown();
                }
            }

            $('#accept_status').on('change', function() {
                toggleAcceptContainer($(this).val());
            });

            toggleAcceptContainer($('#accept_status').val());

            $(document).ready(function() {

                $('#pic').select2({
                    ajax: {
                        url: "{{ admin_url('legal-register/legal-register-car/employee-list') }}",
                        dataType: 'json',
                        delay: 250,
                        type: 'GET',
                        data: function(params) {
                            return {
                                search: params.term
                            };
                        },
                        processResults: function(data) {
                            return {
                                results: $.map(data, function(item) {
                                    return {
                                        id: item.id,
                                        text: item.text
                                    };
                                })
                            };
                        }
                    },
                    placeholder: 'Select Reported by',
                    minimumInputLength: 3
                });

            });

            $('#reassign_form').validate({
                rules: {
                    accept_status: {
                        required: true
                    },
                    pic: {
                        required: true
                    },
                    pic_targeted_date: {
                        required: true
                    },
                    'evidence_upload[]': {
                        required: true
                    },
                    remarks: {
                        required: true
                    },
                },
                messages: {
                    accept_status: "Please select the Status.",
                    pic: "Please Select Responsible Person.",
                    pic_targeted_date: "Please Select Targeted Date.",
                    'evidence_upload[]': "Please Upload Attachment.",
                    remarks: "Please Enter Remarks.",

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
                    form.submit();
                }
            });
        });
    </script>
@endpush
