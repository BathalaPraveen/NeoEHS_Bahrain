@extends('admin.layouts.layout')
@section('title', 'View Manage Document')
@section('pageurl', admin_url('manage_document/list'))
@push('style')
    <style>
        .table td {
            border: 1px solid #ccc;
            padding: 8px;
            text-align: center;
        }
        #obs_assigner_target_date:disabled,
        #fk_obs_so_datetime:disabled {
            background-color: #e9ecef !important;
            color: #495057;
            opacity: 1;
        }
        span#useeafterfix\[\]-error {
            padding: 86px;
        }
        .btn-info,
        .btn-success,
        .btn-danger {
            border-radius: 7px;
            color: white;
        }
        .btn-success {
            background-color: rgb(40, 167, 69);
        }
        .btn-success:hover,
        .btn-success:focus {
            background-color: rgb(40, 167, 69);
        }
        .btn-danger {
            background-color: rgb(220, 53, 69);
        }
        .btn-danger:hover,
        .btn-danger:focus {
            background-color: rgb(220, 53, 69);
        }
    </style>
@endpush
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
                            <li class="breadcrumb-item">Document Management</li>
                            <li class="breadcrumb-item"><a href="{{ admin_url('manage_document/list') }}"
                                    class="">Manage Document</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Manage Document view</li>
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
                                            <h5 class="card-title">Document Management View</h5>
                                        </div>
                                        <div class="ms-auto">
                                            <x-button-back href="{{ admin_url('manage_document/list') }}"></x-button-back>
                                        </div>
                                    </div>
                                </div>
                                <hr />
                                <div class="card">
                                    <div class="card-body ">
                                        @php
                                            $url = 'manage_document/add/saveApproveStatus';
                                        @endphp
                                        <form method="POST" id="observationView" action="{{ admin_url($url) }}"
                                            enctype="multipart/form-data">
                                            @csrf
                                            <div class="row">
                                                <!-- Personal Details Card -->
                                                <div class="col-12">
                                                    <div class="card p-3">
                                                        <div class="container-bg p-9">
                                                            <b>Basic Details</b>
                                                        </div>
                                                        <div class="card-body p-0">
                                                            <div class="table-responsive table-bordered">
                                                                <table class="table"
                                                                    style="width: 100%; margin-bottom: 0;">
                                                                    <tbody>
                                                                        <tr>
                                                                            <td style="width: 20%; text-align: left;">
                                                                                <b>Document
                                                                                    ID</b></td>
                                                                            <td style="width: 5%; text-align: center;">:
                                                                            </td>
                                                                            <td style="width: 25%; text-align: left;">
                                                                                {{ $documentData->document_id }}
                                                                            </td>
                                                                            <td style="width: 20%; text-align: left;">
                                                                                <b>Reporter
                                                                                    Name</b></td>
                                                                            <td style="width: 5%; text-align: center;">:
                                                                            </td>
                                                                            <td style="width: 25%; text-align: left;">
                                                                                {{ getUsername($documentData->document_reporter_id) }}
                                                                                <input type="hidden"
                                                                                    id="supperviser_reporter_id"
                                                                                    name="supperviser_reporter_id"
                                                                                    value="{{ $documentData->obs_reporter_id }}">
                                                                            </td>
                                                                        </tr>
                                                                        <tr>
                                                                            <td style="width: 20%; text-align: left;">
                                                                                <b>Reporter's
                                                                                    Designation</b></td>
                                                                            <td style="width: 5%; text-align: center;">:
                                                                            </td>
                                                                            <td style="width: 25%; text-align: left;">
                                                                                {{ getDesignationname($documentData->document_reporter_desg_id) }}
                                                                                <input type="hidden"
                                                                                    id="fk_obs_supervisor_des_id"
                                                                                    name="fk_obs_supervisor_des_id"
                                                                                    value="{{ $documentData->obs_reporter_desg_id }}">
                                                                            </td>
                                                                            <td style="width: 20%; text-align: left;">
                                                                                <b>Reported
                                                                                    Date and Time</b></td>
                                                                            <td style="width: 5%; text-align: center;">:
                                                                            </td>
                                                                            <td style="width: 25%; text-align: left;">
                                                                                {{ Displaydatetimeformat($documentData->document_report_datetime) }}
                                                                            </td>
                                                                        </tr>
                                                                        <tr>
                                                                            <td style="width: 20%; text-align: left;">
                                                                                <b>{{ __('common.company_name') }}</b>
                                                                            </td>
                                                                            <td style="width: 5%; text-align: center;">:
                                                                            </td>
                                                                            <td style="width: 25%; text-align: left;">
                                                                                {{ getCompanyname(isset($documentData->document_comp_id) ? $documentData->document_comp_id : '-') }}
                                                                            </td>
                                                                            <td style="width: 20%; text-align: left;">
                                                                                <b>{{ __('common.loc_name') }}</b>
                                                                            </td>
                                                                            <td style="width: 5%; text-align: center;">:
                                                                            </td>
                                                                            <td style="width: 25%; text-align: left;">
                                                                                {{ getLocationname(isset($documentData->document_spec_loc_id) ? $documentData->document_spec_loc_id : '-') }}
                                                                            </td>
                                                                        </tr>
                                                                        <tr>
                                                                            <td style="width: 20%; text-align: left;">
                                                                                <b>{{ __('common.unit_name') }}</b>
                                                                            </td>
                                                                            <td style="width: 5%; text-align: center;">:
                                                                            </td>
                                                                            <td style="width: 25%; text-align: left;">
                                                                                {{ getUnitname(isset($documentData->document_plant_id) ? $documentData->document_plant_id : '-') }}
                                                                            </td>
                                                                            <td style="width: 20%; text-align: left;">
                                                                                <b>{{ __('common.dept_name') }}</b>
                                                                            </td>
                                                                            <td style="width: 5%; text-align: center;">:
                                                                            </td>
                                                                            <td style="width: 25%; text-align: left;">
                                                                                {{ getDepartment(isset($documentData->document_dept_id) ? $documentData->document_dept_id : '-') }}
                                                                            </td>
                                                                        </tr>
                                                                        <tr>
                                                                            <td style="width: 20%; text-align: left;">
                                                                                <b>Document
                                                                                    Name
                                                                                </b></td>
                                                                            <td style="width: 5%; text-align: center;">:
                                                                            </td>
                                                                            <td style="width: 25%; text-align: left;">
                                                                                {{ strip_tags($documentData->document_doc_name) }}
                                                                            </td>
                                                                            <td style="width: 20%; text-align: left;">
                                                                                <b>Document
                                                                                    Type</b></td>
                                                                            <td style="width: 5%; text-align: center;">:
                                                                            </td>
                                                                            <td style="width: 25%; text-align: left;">
                                                                                {{ $document_type->doc_document_type ?? '' }}
                                                                            </td>
                                                                        </tr>
                                                                        <tr>
                                                                            <td style="width: 20%; text-align: left;">
                                                                                <b>Create New
                                                                                    Description</b></td>
                                                                            <td style="width: 5%; text-align: center;">:
                                                                            </td>
                                                                            <td style="width: 25%; text-align: left;"
                                                                                colspan="4">
                                                                              {{ trim(html_entity_decode(strip_tags($documentData->document_desc))) }}
                                                                            </td>
                                                                        </tr>
                                                                        <tr>
                                                                            <td style="width: 20%; text-align: left;">
                                                                                <b>Document
                                                                                    Description</b></td>
                                                                            <td style="width: 5%; text-align: center;">:
                                                                            </td>
                                                                            <td style="width: 25%; text-align: left;"
                                                                                colspan="4">
                                                                              {{ trim(html_entity_decode(strip_tags($documentData->document_new_doc))) }}
                                                                            </td>
                                                                        </tr>
                                                                    </tbody>
                                                                </table>
                                                            </div>
                                                            @if ($image && $image->isNotEmpty())
                                                                <label class="mt-2 mb-2 ml-2">&nbsp;&nbsp;&nbsp;Uploads
                                                                    </label>
                                                                <div class="row col-md-12">
                                                                    @foreach ($image as $akey => $attachmnt)
                                                                        @php
                                                                            $filepath =
                                                                                $attachmnt['document_file_path'] ?? '';
                                                                            $filename =
                                                                                $attachmnt['document_filename'] ?? '';
                                                                            $fileext = strtolower(
                                                                                pathinfo($filepath, PATHINFO_EXTENSION),
                                                                            );
                                                                            $fullpath = asset($filepath);
                                                                            $isImage = in_array($fileext, [
                                                                                'jpg',
                                                                                'jpeg',
                                                                                'png',
                                                                                'gif',
                                                                                'bmp',
                                                                            ]);
                                                                        @endphp
                                                                        <div class="col-md-3 imagepopcombine"
                                                                            id="imagepopcombine_{{ $akey }}">
                                                                            <div class="fileinput fileinput-new"
                                                                                data-provides="fileinput">
                                                                                <div class="fileinput-preview img-thumbnail"
                                                                                    style="width: 200px; height: 150px; overflow: hidden;">
                                                                                    @if ($isImage)
                                                                                        <img src="{{ $fullpath }}"
                                                                                            alt="{{ $filename }}"
                                                                                            style="width: 100%; height: auto;" />
                                                                                        <div class="popupgal mt-1">
                                                                                            <a data-fancybox="gallery"
                                                                                                href="{{ $fullpath }}">
                                                                                            </a>
                                                                                        </div>
                                                                                    @else
                                                                                        <a href="{{ $fullpath }}"
                                                                                            target="_blank">
                                                                                            {{ $filename ?? 'View Document' }}
                                                                                        </a>
                                                                                    @endif
                                                                                </div>
                                                                            </div>
                                                                            {{-- </div> --}}
                                                                        </div>
                                                                    @endforeach
                                                                </div>
                                                            @endif
                                                        </div>
                                                    </div>
                                                    @if (!empty($approvels) && $approvels->count())
                                                        <div class="card p-3 mt-2">
                                                            <div class="container-bg p-9">
                                                                <b>Approval Details</b>
                                                            </div>
                                                            <div class="table-responsive table-bordered ">
                                                                @foreach ($approvels as $c)
                                                                    <table width="100%"
                                                                        style="border: 1px solid #bcbcc1;"
                                                                        class="table table-striped mt-2">
                                                                        <tr>
                                                                            <td style="width:23%"><b>Approver Name</b></td>
                                                                            <td style="width:2%">:</td>
                                                                            <td style="width:25%">
                                                                                {{ getUsername($c->approver_log_id) }}</td>
                                                                            <td style="width:23%"><b>Approval Status</b>
                                                                            </td>
                                                                            <td style="width:2%">:</td>
                                                                            <td style="width:25%">
                                                                                {{ $c->approval_type_id != '3' ? 'Approved' : 'Rejected' }}
                                                                            </td>
                                                                        </tr>
                                                                        <tr>
                                                                            <td><b>Remarks</b></td>
                                                                            <td>:</td>
                                                                            <td colspan="4"
                                                                                style="text-align: left; padding-left: 90px;">
                                                                                {{ $c->doc_appr_desc }}
                                                                            </td>
                                                                        </tr>
                                                                    </table>
                                                                @endforeach
                                                            </div>
                                                        </div>
                                                    @endif
                                                    @php
                                                        $user_id = Auth::id();
                                                        $userRoleId = getUserRoleId($user_id);
                                                    @endphp
                                                    {{-- @if ($documentData->document_appr_status != 0 && $documentData->document_appr_status != 2) --}}
                                                    @if (
                                                        ((in_array($userRoleId, DOCPERM['view_supadmin']) ||
                                                            in_array($userRoleId, DOCPERM['view_ad']) ||
                                                            in_array($userRoleId, DOCPERM['plant_head'])) &&
                                                            ($documentData->document_appr_status = 1)) ||
                                                            ($documentData->document_appr_status != 0 && $documentData->document_appr_status != 2))
                                                        <!-- Status Details -->
                                                        <div class="card p-3">
                                                            <div class="container-bg p-9">
                                                                <b>Approval</b>
                                                            </div>
                                                            <div class="card-body">
                                                                <div class="row">
                                                                    <input type="hidden" id="document_auto_id"
                                                                        name="document_auto_id"
                                                                        value="{{ $documentData->document_auto_id }}">
                                                                    <input type="hidden" id="document_reporter_id"
                                                                        name="document_reporter_id"
                                                                        value="{{ $documentData->document_reporter_id }}">
                                                                    <div class="col-md-12 mt-2">
                                                                        <div class="form-group form-input">
                                                                            <label
                                                                                class="form-label require">Remarks</label>
                                                                            <textarea id="doc_appr_desc" class="form-control" name="doc_appr_desc" rows="4" cols="4"></textarea>
                                                                            <span
                                                                                class="text-danger other_cert_start_date_error"
                                                                                style="font-size: 12px;"></span>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <input type="hidden" name="document_appr_status"
                                                                    value="{{ $documentData->document_appr_status }}" />
                                                            </div>
                                                            @if (
                                                                $documentData->document_appr_status == 1 ||
                                                                    $documentData->document_appr_status == 3 ||
                                                                    $documentData->document_appr_status == 1)
                                                                <div class="form-group m-t-10"
                                                                    style="text-align: center;">
                                                                    <div class="col-sm-offset-2 col-sm-12 submit-button">
                                                                        <input type="submit" class="btn btn-success"
                                                                            name="approve" value="Approve" />
                                                                        <input type="submit" class="btn btn-danger"
                                                                            name="reject" value="Reject" />
                                                                    </div>
                                                                </div>
                                                            @endif
                                                        </div>
                                                    @endif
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
            @push('script')
                <script type="text/javascript">
                    $(document).ready(function() {
                        $('#observationView').validate({
                            ignore: [],
                            rules: {
                                doc_appr_desc: {
                                    required: true,
                                    minlength:5,
                                    maxlength:255,
                                     normalizer: function(value) {
                                        return $.trim(value); // 🔥 removes spaces
                                    }
                                },
                            },
                            messages: {
                                doc_appr_desc: {
                                    required: "{{ __('Remarks is required') }}",
                                    minlength: "{{ __('Minimum 5 characters required') }}",
                                    maxlength: "{{ __('Maximum 255 characters allowed') }}"
                                },
                            },
                            errorElement: 'span',
                            errorPlacement: function(error, element) {
                                error.addClass('invalid-feedback');
                                element.closest('.form-input').append(error);
                            },
                            highlight: function(element, errorClass, validClass) {
                                if (element.id !== "obs_date") {
                                    $(element).addClass('is-invalid');
                                }
                            },
                            unhighlight: function(element, errorClass, validClass) {
                                if (element.id !== "obs_date") {
                                    $(element).removeClass('is-invalid');
                                }
                            },
                            submitHandler: function(form) {
                                for (instance in CKEDITOR.instances) {
                                    CKEDITOR.instances[instance].updateElement();
                                }
                                form.submit();
                            },
                        });
                    });
                </script>
            @endpush
