@extends('admin.layouts.layout')
@section('title', __('policy.edit_policy'))
@section('pageurl', admin_url('policy/policylist'))
<style>
    .version-row .btn {
        height: 38px;
    }
    .version-row .form-label {
        min-height: 18px;
        margin-bottom: 6px;
    }
    .file-box {
        border: 1px dashed #cfd4da;
        border-radius: 6px;
        padding: 10px 12px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        background: #fafafa;
    }
    .file-name {
        font-size: 13px;
        color: #495057;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
        max-width: 220px;
    }
    .file-actions button {
        margin-left: 4px;
    }
</style>
@section('content')
    <div class="main-content app-content">
        <div class="container-fluid main-content">
            <!--breadcrumb-->
            <div class="card page-breadcrumb d-none d-sm-flex p-2 mb-3">
                <div class="">
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb mb-0 p-0">
                            <li class="breadcrumb-item">
                                <a href="{{ admin_url('home') }}"><i class="bx bx-home-alt"></i></a>
                            </li>
                            <li class="breadcrumb-item" aria-current="page">Policy Management</li>
                            <li class="breadcrumb-item" aria-current="page"><a href="{{ admin_url('policy/policylist') }}"
                                    class="">Policy List</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Policy Edit</li>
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
                                            <h5 class="card-title">Edit Policy</h5>
                                        </div>
                                        <div class="ms-auto">
                                            <x-button-back href="{{ admin_url('policy/policylist') }}"></x-button-back>
                                        </div>
                                    </div>
                                </div>
                                <hr />
                                <div class="card">
                                    <div class="card-body">
                                        <div class="basic-form">
                                            <form method="POST" id="policy_form"
                                                action="{{ admin_url('policy/policylist/update') }}"enctype="multipart/form-data">
                                                @csrf
                                                <div>
                                                    <div class="row g-3 border rounded m-2 p-2 pb-4">
                                                        <label for="" class="fw-bold p-2 bg-primary"
                                                            style="color:white; font-size:18px;" id="card-header-box">Basic
                                                            Details</label>
                                                        <div class="col-md-4">
                                                            <div class="form-group form-input">
                                                                <label class="form-label">Policy ID</label>
                                                                <input type="text" readonly name="stock_id"
                                                                    id='stock_id' class="form-control"
                                                                    value="{{ $PolicyData->unique_id }}">
                                                            </div>
                                                            <input type="hidden" name="reported_by" id="reported_by"
                                                                value="{{ $user_id }}">
                                                            <input type="hidden" name="unique_id" id="unique_id"
                                                                value="{{ $PolicyData->unique_id }}">
                                                                 <input type="hidden" name="policymainid" id="policymainid"
                                                                value="{{ $PolicyData->id }}">
                                                        </div>
                                                        <div class="col-md-4">
                                                            <div class="form-group form-input">
                                                                <label class="form-label">Reported By</label>
                                                                <input type="text" readonly name="DES_NAME"
                                                                    id='DES_NAME' class="form-control"
                                                                    value="{{ $username }}">
                                                            </div>
                                                        </div>
                                                        <div class="col-md-4">
                                                            <div class="form-group form-input">
                                                                <label class="form-label">Reported Date & Time</label>
                                                                <input type="text" readonly name="reported_date"
                                                                    id='reported_date' class="form-control"
                                                                    value="{{ Displaydatetimeformat($currentDateTime) }}">
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div>
                                                    <div class="row g-3 border rounded m-2 my-1 p-2 pb-4">
                                                        <label for="" class="fw-bold p-2 bg-primary"
                                                            style="color:white; font-size:18px;"
                                                            id="card-header-box">Operating Management Details</label>
                                                        <div class="col-md-3">
                                                            <div class="form-group form-input">
                                                                <label
                                                                    class="form-label require">{{ __('common.company_name') }}</label>
                                                                <select name="cont_company" id="cont_company"
                                                                    class=" form-control select2" style="width: 100%">
                                                                    <option value="">
                                                                        {{ __('common.select_comp') }}</option>
                                                                    @foreach ($companyList as $list)
                                                                        <option value="{{ encryptId($list->id) }}"
                                                                            @if ($PolicyData->company_id == $list->id) selected @endif>
                                                                            {{ $list->company_name }}
                                                                        </option>
                                                                    @endforeach
                                                                </select>
                                                                <span class="text-danger cont_company_error"
                                                                    style="font-size: 12px;"></span>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-3">
                                                            <div class="form-group form-input">
                                                                <label
                                                                    class="form-label require">{{ __('common.loc_name') }}</label>
                                                                <select name="cont_location" id="cont_location"
                                                                    class=" form-control select2" style="width: 100%">
                                                                    <option value="">
                                                                        {{ __('common.select_loc') }}</option>
                                                                </select>
                                                                <span class="text-danger cont_location_error"
                                                                    style="font-size: 12px;"></span>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-3">
                                                            <div class="form-group form-input">
                                                                <label
                                                                    class="form-label require">{{ __('common.unit_name') }}</label>
                                                                <select name="cont_unit" id="cont_unit"
                                                                    class=" form-control select2" style="width: 100%">
                                                                    <option value="">
                                                                        {{ __('common.select_unit') }}</option>
                                                                </select>
                                                                <span class="text-danger cont_unit_error"
                                                                    style="font-size: 12px;"></span>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-3">
                                                            <div class="form-group form-input">
                                                                <label
                                                                    class="form-label require">{{ __('common.dept_name') }}</label>
                                                                <select name="cont_dept" id="cont_dept"
                                                                    class=" form-control select2" style="width: 100%">
                                                                    <option value="">
                                                                        {{ __('common.select_dept') }}</option>
                                                                </select>
                                                                <span class="text-danger cont_dept_error"
                                                                    style="font-size: 12px;"></span>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div>
                                                    <div class="row g-3 border rounded m-2 my-2 p-2 pb-4">
                                                        <label for="" class="fw-bold p-2 bg-primary"
                                                            style="color:white; font-size:18px;"
                                                            id="card-header-box">Policy List Detail</label>
                                                        <div class="col-md-4">
                                                            <div class="form-group form-input ">
                                                                <label class="form-label require">Policy Name</label>
                                                                <input type="text" name="policy_name" id='policy_name'
                                                                    class="form-control" placeholder="Enter Machine Name"
                                                                    value="{{ $PolicyData->policy_name }}">
                                                            </div>
                                                        </div>
                                                        <div class="col-md-4">
                                                            <div class="form-group form-input">
                                                                <label class="form-label require">Policy Category</label>
                                                                <select name="category" id="category"
                                                                    class=" form-control select2" style="width: 100%">
                                                                    <option value="">
                                                                        Select Category</option>
                                                                    @foreach ($PolicyCat as $cat)
                                                                        <option value="{{ encryptId($cat->id) }}"
                                                                            @if ($PolicyData->category == $cat->id) selected @endif>
                                                                            {{ $cat->category }}
                                                                        </option>
                                                                    @endforeach
                                                                </select>
                                                                <span class="text-danger category_error"
                                                                    style="font-size: 12px;"></span>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-4">
                                                            <div class="form-group form-input">
                                                                <label class="form-label require">Policy Type</label>
                                                                <select name="policy_type" id="policy_type"
                                                                    class=" form-control select2" style="width: 100%">
                                                                    <option value="">
                                                                        Select Policy Type</option>
                                                                </select>
                                                                <span class="text-danger policy_type_error"
                                                                    style="font-size: 12px;"></span>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-4 form-input">
                                                            <label class="form-label require">Date of Policy
                                                                Creation</label>
                                                            <input type="text" name="policy_date" id="policy_date"
                                                                class="form-control"
                                                                value="{{ Displaydateformat($PolicyData->policy_date) }}">
                                                            <span class="text-danger other_cert_start_date_error"
                                                                style="font-size: 12px;"></span>
                                                        </div>
                                                        <div class="col-md-12 form-input">
                                                            <label class="form-label">Policy Description</label>
                                                            <textarea name="policy_des" id="policy_des" ckedit="ckeditor">  {!! $PolicyData->policy_des !!}</textarea>
                                                        </div>
                                                        <div class="col-md-12 form-input">
                                                            <label class="form-label">Create New Policy</label>
                                                            <textarea name="newpolicy" id="newpolicy" ckedit="ckeditor">  {!! $PolicyData->newpolicy !!}</textarea>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div>
                                                    <div class="row g-3 border rounded m-2 my-1 p-2 pb-4">
                                                        <label class="fw-bold p-2 bg-primary"
                                                            style="color:white; font-size:18px;">
                                                            Upload Preview Version
                                                            <span class="btn btn-xs btn-success float-end addMoreVersion">
                                                                <i class="fa fa-plus-square"></i> Add More
                                                            </span>
                                                        </label>
                                                        <div class="version-details">
                                                            {{-- EXISTING VERSION FILES --}}
                                                            @if (isset($VersionData) && count($VersionData))
                                                                @foreach ($VersionData as $v)
                                                                    <div class="row version-row mt-3 align-items-start">
                                                                        <input type="hidden" name="version_ref_id[]"
                                                                            value="{{ encryptId($v->policy_versi_att_id) }}">
                                                                        <input type="hidden"
                                                                            name="policy_versi_file_paths[]"
                                                                            value="{{ $v->policy_versi_file_path }}">
                                                                        <div class="col-md-4">
                                                                            <label class="form-label">Uploaded File</label>
                                                                            <div class="file-box">
                                                                                <div class="file-name">
                                                                                    <i
                                                                                        class="fa fa-file-text-o me-1 text-secondary"></i>
                                                                                    {{ $v->policy_versi_filename }}
                                                                                </div>
                                                                                <div class="file-actions">
                                                                                    <a href="{{ asset('storage/policy/version/' . $v->policy_versi_filename) }}"
                                                                                        target="_blank"
                                                                                        class="btn btn-xs btn-primary">
                                                                                        <i class="fa fa-eye"></i>
                                                                                    </a>
                                                                                    <label
                                                                                        class="btn btn-xs btn-secondary mb-0">
                                                                                        <i class="fa fa-upload"></i>
                                                                                        <input type="file"
                                                                                            name="version_file[]" hidden>
                                                                                    </label>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                        <div class="col-md-3">
                                                                            <label class="form-label">Version</label>
                                                                            <select name="version_id[]"
                                                                                class="form-control select2">
                                                                                <option value="">Select Version
                                                                                </option>
                                                                                @foreach ($Version as $ver)
                                                                                    <option value="{{ $ver->id }}"
                                                                                        {{ (int) $v->version === (int) $ver->id ? 'selected' : '' }}>
                                                                                        {{ $ver->version }}
                                                                                    </option>
                                                                                @endforeach
                                                                            </select>
                                                                        </div>
                                                                        <div class="col-md-4">
                                                                            <label class="form-label">Description</label>
                                                                            <textarea name="version_desc[]" class="form-control" rows="2">
                                                                                {{ $v->version_desc }}
                                                                                </textarea>
                                                                        </div>
                                                                        <div class="col-md-1 mt-4">
                                                                            <button type="button"
                                                                                class="btn btn-sm btn-danger removeVersion">
                                                                                <i class="fa fa-trash"></i>
                                                                            </button>
                                                                        </div>
                                                                    </div>
                                                                @endforeach
                                                            @endif
                                                        </div>
                                                    </div>
                                                </div>
                                                <div>
                                                    <div class="row g-3 border rounded m-2 my-1 p-2 pb-4">
                                                        <label for="" class="fw-bold p-2 bg-primary"
                                                            style="color:white; font-size:18px;" id="card-header-box">
                                                            REFERENCE
                                                            <span class="btn btn-xs btn-success float-end addMorcerti"
                                                                id="">
                                                                <i class="fa fa-plus-square"> Add More</i>
                                                            </span>
                                                        </label>
                                                        <div class="competency-details">
                                                            <div class="row">
                                                                @if (!empty($referenceimage[0]))
                                                                    @foreach ($referenceimage as $image)
                                                                        <input type="hidden" name="policy_ref_att_id[]"
                                                                            value="{{ encryptId($image->policy_ref_att_id) }}">
                                                                        <input type="hidden"
                                                                            name="policy_ref_file_paths[]"
                                                                            value="{{ $image->policy_ref_file_path }}">
                                                                        @php
                                                                            $refFileName = basename(
                                                                                $image->policy_ref_file_path,
                                                                            );
                                                                            $fileUrl = asset(
                                                                                'storage/policy/reference/' .
                                                                                    $refFileName,
                                                                            );
                                                                            $extension = strtolower(
                                                                                pathinfo(
                                                                                    $refFileName,
                                                                                    PATHINFO_EXTENSION,
                                                                                ),
                                                                            );
                                                                            $isImage = in_array($extension, [
                                                                                'jpg',
                                                                                'jpeg',
                                                                                'png',
                                                                                'gif',
                                                                                'bmp',
                                                                                'webp',
                                                                                'jfif',
                                                                            ]);
                                                                            $isPDF = $extension === 'pdf';
                                                                        @endphp
                                                                        <div class="col-md-4 mt-2">
                                                                            <label class="mb-2">Upload</label>
                                                                            <div class="form-group form-input">
                                                                                <div class="fileinput fileinput-new"
                                                                                    data-provides="fileinput">
                                                                                    <div class="fileinput-preview img-thumbnail"
                                                                                        data-trigger="fileinput"
                                                                                        style="width: 200px; height: 150px;">
                                                                                        {{-- IMAGE PREVIEW --}}
                                                                                        @if ($isImage)
                                                                                            <img src="{{ $fileUrl }}"
                                                                                                style="max-width:100%; max-height:100%;">
                                                                                        @endif
                                                                                        {{-- PDF PREVIEW --}}
                                                                                        @if ($isPDF)
                                                                                            <p>PDF File</p>
                                                                                            <a href="{{ $fileUrl }}"
                                                                                                target="_blank"
                                                                                                class="btn btn-sm btn-info">
                                                                                                View PDF
                                                                                            </a>
                                                                                        @endif
                                                                                    </div>
                                                                                    <div style="margin-right: 5px;">
                                                                                        <span class="btn-file"
                                                                                            style="display:inline-block;">
                                                                                            <span
                                                                                                class="btn btn-sm btn-primary fileinput-new">
                                                                                                Upload attachment
                                                                                            </span>
                                                                                            <span
                                                                                                class="btn btn-sm btn-warning fileinput-exists">
                                                                                                Change
                                                                                            </span>
                                                                                            <input type="file"
                                                                                                name="useeafterfix[]"
                                                                                                class="form-control other_competency_certi"
                                                                                                accept="image/*,application/pdf"><br>
                                                                                        </span>
                                                                                    </div>
                                                                                </div>
                                                                                <span class="error fileuploaderror"></span>
                                                                            </div>
                                                                        </div>
                                                                    @endforeach
                                                                @else
                                                                    {{-- NO FILE CASE (unchanged) --}}
                                                                    <div class="col-md-4 mt-2">
                                                                        <label class="mb-2">Image Upload</label>
                                                                        <div class="form-group form-input">
                                                                            <div class="fileinput fileinput-new"
                                                                                data-provides="fileinput">
                                                                                <div class="fileinput-preview img-thumbnail"
                                                                                    data-trigger="fileinput"
                                                                                    style="width: 200px; height: 150px;">
                                                                                    <img
                                                                                        src="{{ asset('assets/images/photo.png') }}">
                                                                                </div>
                                                                                <div style="margin-right: 5px;">
                                                                                    <span class="btn-file"
                                                                                        style="display:inline-block;">
                                                                                        <span
                                                                                            class="btn btn-sm btn-primary fileinput-new">
                                                                                            Upload attachment
                                                                                        </span>
                                                                                        <span
                                                                                            class="btn btn-sm btn-warning fileinput-exists">
                                                                                            Change
                                                                                        </span>
                                                                                        <input type="file"
                                                                                            name="useeafterfix[]"
                                                                                            class="form-control useeafterfix"
                                                                                            accept="application/pdf,
                                                                                        application/msword,
                                                                                        application/vnd.openxmlformats-officedocument.wordprocessingml.document,
                                                                                        application/vnd.ms-excel,
                                                                                        application/vnd.openxmlformats-officedocument.spreadsheetml.sheet,
                                                                                        image/jpeg,
                                                                                        image/jpg,
                                                                                        image/png"><br>
                                                                                    </span>
                                                                                     <p class="mini-txt">Accepts only PDF, DOC,
                                                                                    DOCX, XLS, XLSX, JPG, JPEG, PNG files
                                                                                </p>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                @endif
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <hr>
                                                <div class="submit-button" style="text-align: center;">
                                                    <x-button-submit class="submit"></x-button-submit>
                                                </div>
                                            </form>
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
@push('script')
    <script type="text/javascript" nonce="projectcab">
        CKEDITOR.replace('policy_des', {
            toolbar: [{
                    name: 'basicstyles',
                    items: ['Bold', 'Italic', 'Underline', 'Strike', 'RemoveFormat', 'Subscript', 'Superscript']
                },
                {
                    name: 'paragraph',
                    items: ['NumberedList', 'BulletedList']
                },
                {
                    name: 'colors',
                    items: ['TextColor', ]
                }
            ]
        });
        CKEDITOR.replace('newpolicy', {
            toolbar: [{
                    name: 'basicstyles',
                    items: ['Bold', 'Italic', 'Underline', 'Strike', 'RemoveFormat', 'Subscript', 'Superscript']
                },
                {
                    name: 'paragraph',
                    items: ['NumberedList', 'BulletedList']
                },
                {
                    name: 'colors',
                    items: ['TextColor', ]
                }
            ]
        });
        $(document).on('click', '.addMorcerti', function(e) {
            e.preventDefault();
            let newFields = `
                    <div class="col-sm-4 mt-3">
                        <span class="float-right removeCertinew "><i class="fa fa-trash text-danger" style="color:red!important;cursor:pointer;"></i></span>
                        <div class="form-group form-input">
                            <div class="fileinput fileinput-new" data-provides="fileinput">
                                <div class="fileinput-preview img-thumbnail" data-trigger="fileinput" style="width: 200px; height: 150px;">
                                    <img src="{{ asset('assets/images/photo.png') }}" />
                                </div>
                                <div style="margin-right: 5px;">
                                    <span class="btn-file" style="display: inline-block;">
                                        <span class="btn btn-sm btn-primary fileinput-new">Upload attachment</span>
                                        <span class="btn btn-sm btn-warning fileinput-exists">Change</span>
                                        <input type="file" name="useeafterfix[]" class="form-control useeafterfix" accept="application/pdf,
                                                                                        application/msword,
                                                                                        application/vnd.openxmlformats-officedocument.wordprocessingml.document,
                                                                                        application/vnd.ms-excel,
                                                                                        application/vnd.openxmlformats-officedocument.spreadsheetml.sheet,
                                                                                        image/jpeg,
                                                                                        image/jpg,
                                                                                        image/png"><br>
                                        <span class="text-danger useeafterfix_error" style="font-size: 12px;"></span>
                                    </span>
                                </div>
                            </div>
                            <span class="error fileuploaderror"></span>
                        </div>
                    </div>
                `;
            $('.competency-details .row').append(newFields);
        });
        $(document).on('click', '.removeCertinew', function() {
            $(this).closest('.col-sm-4').remove();
        });
        $(document).on('click', '.addMoreVersion', function(e) {
            e.preventDefault();
            let versionOptions = `@foreach ($Version as $ver)
        <option value="{{ $ver['id'] }}">{{ $ver['version'] }}</option>
    @endforeach`;
            let newRow = `
        <div class="row version-row mt-3 align-items-start">
            <div class="col-md-4">
                <input type="file" name="version_file[]" class="form-control">
            </div>
            <div class="col-md-3">
                <select name="version_id[]" class="form-control select2">
                    <option value="">Select Version</option>
                    ${versionOptions}
                </select>
            </div>
            <div class="col-md-4">
                <textarea name="version_desc[]" class="form-control" rows="2"
                    placeholder="Enter description"></textarea>
            </div>
            <div class="col-md-1 d-flex gap-1">
                <button type="button" class="btn btn-sm btn-primary addMoreVersion">
                    <i class="fa fa-plus"></i>
                </button>
                <button type="button" class="btn btn-sm btn-danger removeVersion">
                    <i class="fa fa-minus"></i>
                </button>
            </div>
        </div>
    `;
            $('.version-details').append(newRow);
            $('.select2').select2();
        });
        $(document).on('click', '.removeVersion', function() {
            if ($('.version-row').length > 1) {
                $(this).closest('.version-row').remove();
            }
        });
        $(document).ready(function() {
            $("#policy_date").datepicker({
                autoclose: true,
                format: 'dd-mm-yyyy',
                todayHighlight: true
            });
        });
        $(document).ready(function() {
            var initialCompanyId = $('#cont_company').val();
            var preselectedLocationId = "{{ encryptId($PolicyData->location_id) }}";
            var preselectedUnitId = "{{ encryptId($PolicyData->unit_id) }}";
            var preselectedDepartmentId = "{{ encryptId($PolicyData->department_id) }}";
            if (initialCompanyId) {
                fetchLocations(initialCompanyId, preselectedLocationId, function() {
                    var cont_location = preselectedLocationId;
                    fetchUnits(cont_location, preselectedUnitId, function() {
                        var cont_unit = preselectedUnitId;
                        fetchDepartments(cont_unit, preselectedDepartmentId);
                    });
                });
            }
            $('#cont_company').on('change', function() {
                var cont_company = $(this).val();
                fetchLocations(cont_company, preselectedLocationId, function() {
                    $('#cont_location').trigger('change');
                });
            });
            $('#cont_location').on('change', function() {
                var cont_location = $(this).val();
                fetchUnits(cont_location, preselectedUnitId, function() {
                    $('#cont_unit').trigger('change');
                });
            });
            $('#cont_unit').on('change', function() {
                var cont_unit = $(this).val();
                fetchDepartments(cont_unit, preselectedDepartmentId, function() {
                    $('#cont_dept').trigger('change');
                });
            });
            function fetchLocations(cont_company, preselectedLocationId, callback) {
                if (cont_company) {
                    $.ajax({
                        url: "{{ admin_url('location/ajax-list/') }}" + cont_company + '/' +
                            preselectedLocationId,
                        type: 'GET',
                        dataType: 'json',
                        success: function(data) {
                            $('#cont_location').empty().append(
                                '<option value="">Select Location</option>');
                            $.each(data, function(key, value) {
                                var selected = (value.id == preselectedLocationId) ?
                                    'selected' : '';
                                $('#cont_location').append('<option value="' + value.id + '" ' +
                                    selected + '>' + value.name + '</option>');
                            });
                            if (callback) callback();
                        }
                    });
                } else {
                    $('#cont_location').empty().append('<option value="">Select Location</option>');
                }
            }
            function fetchUnits(cont_location, preselectedUnitId, callback) {
                if (cont_location) {
                    $.ajax({
                        url: "{{ admin_url('unit/ajax-list/') }}" + cont_location + '/' +
                            preselectedUnitId,
                        type: 'GET',
                        dataType: 'json',
                        success: function(data) {
                            $('#cont_unit').empty().append('<option value="">Select Unit</option>');
                            $.each(data, function(key, value) {
                                var selected = (value.id == preselectedUnitId) ? 'selected' :
                                    '';
                                $('#cont_unit').append('<option value="' + value.id + '" ' +
                                    selected + '>' + value.name + '</option>');
                            });
                            if (callback) callback();
                        }
                    });
                } else {
                    $('#cont_unit').empty().append('<option value="">Select Unit</option>');
                }
            }
            function fetchDepartments(cont_unit, preselectedDepartmentId, callback) {
                if (cont_unit) {
                    $.ajax({
                        url: "{{ admin_url('department/ajax-list/') }}" + cont_unit + '/' +
                            preselectedDepartmentId,
                        type: 'GET',
                        dataType: 'json',
                        success: function(data) {
                            $('#cont_dept').empty().append(
                                '<option value="">Select Department</option>');
                            $.each(data, function(key, value) {
                                var selected = (value.id == preselectedDepartmentId) ?
                                    'selected' : '';
                                $('#cont_dept').append('<option value="' + value.id + '" ' +
                                    selected + '>' + value.name + '</option>');
                            });
                            if (callback) callback();
                        }
                    });
                } else {
                    $('#cont_dept').empty().append('<option value="">Select Department</option>');
                }
            }
        });
        $(document).on('change', '#category', function() {
            var categoryId = $(this).val();
            if (categoryId) {
                $.ajax({
                    url: "{{ admin_url('policy/policylist/ajax-list') }}/" + categoryId + "/0",
                    type: 'GET',
                    dataType: 'json',
                    success: function(data) {
                        $('#policy_type').empty().append(
                            '<option value="">Select Policy Type</option>');
                        $.each(data, function(key, value) {
                            $('#policy_type').append('<option value="' + value.id + '">' +
                                value
                                .name + '</option>');
                        });
                        $('#policy_type').trigger('change.');
                    },
                    error: function(xhr) {
                        alert('Error fetching Policy Type. Please try again.');
                    }
                });
            } else {
                $('#policy_type').empty().append('<option value="">Select Policy Type</option>');
                $('#policy_type').trigger('change.');
            }
        });
        $(document).ready(function() {
            var initialCategoryId = $('#category').val();
            var preselectedCategoryId = "{{ encryptId($PolicyData->policy_type) }}";
            if (initialCategoryId) {
                fetchPolicyType(initialCategoryId, preselectedCategoryId, function() {
                    var cont_location = preselectedCategoryId;
                });
            }
            $('#category').on('change', function() {
                var category = $(this).val();
                fetchPolicyType(category, preselectedCategoryId, function() {
                    $('#policy_type').trigger('change');
                });
            });
            function fetchPolicyType(category, preselectedCategoryId, callback) {
                if (category) {
                    $.ajax({
                        url: "{{ admin_url('policy/policylist/ajax-list/') }}" + category + '/' +
                            preselectedCategoryId,
                        type: 'GET',
                        dataType: 'json',
                        success: function(data) {
                            $('#policy_type').empty().append(
                                '<option value="">Select Policy Type</option>');
                            $.each(data, function(key, value) {
                                var selected = (value.id == preselectedCategoryId) ?
                                    'selected' : '';
                                $('#policy_type').append('<option value="' + value.id + '" ' +
                                    selected + '>' + value.name + '</option>');
                            });
                            if (callback) callback();
                        }
                    });
                } else {
                    $('#policy_type').empty().append('<option value="">Select Policy Type</option>');
                }
            }
        });
        $(document).ready(function() {
            $(document).on('submit', '#policy_form', function(e) {
                e.preventDefault();
            });
            $('#policy_form').validate({
                rules: {
                    cont_company: {
                        required: true,
                    },
                    cont_location: {
                        required: true,
                    },
                    cont_unit: {
                        required: true,
                    },
                    cont_dept: {
                        required: true,
                    },
                    category: {
                        required: true,
                    },
                    policy_type: {
                        required: true,
                    },
                    policy_date: {
                        required: true,
                    },
                    policy_name: {
                        required: true,
                        minlength: 3,
                        normalizer: function(value) {
                            return $.trim(value);
                        },
                    }
                },
                messages: {
                    cont_company: {
                        required: "Company Name is required",
                    },
                    cont_location: {
                        required: "Location Name is required",
                    },
                    cont_unit: {
                        required: "Unit Name is required",
                    },
                    cont_dept: {
                        required: "Location Name is required",
                    },
                    category: {
                        required: "Policy Category is required",
                    },
                    policy_type: {
                        required: "Policy Type is required",
                    },
                    policy_date: {
                        required: "Policy Date is required",
                    },
                    policy_name: {
                        required: "Policy Name is required",
                        minlength: "Minimum 3 characters required"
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
                    if ($(form).valid()) {
                        form
                            .submit();
                    }
                    return false;
                }
            });
        });
    </script>
@endpush
