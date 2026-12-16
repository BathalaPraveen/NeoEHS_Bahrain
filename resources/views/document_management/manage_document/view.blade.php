@extends('admin.layouts.layout')
@section('title', __('document.view_manage_document'))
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
                            <li class="breadcrumb-item">{{ __('document.document_management') }}</li>
                            <li class="breadcrumb-item"><a href="{{ admin_url('manage_document/list') }}"
                                    class="">{{ __('document.manage_document') }}</a></li>
                            <li class="breadcrumb-item active" aria-current="page">{{ __('document.manage_document_view') }}</li>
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
                                            <h5 class="card-title">{{ __('document.document_management_view') }}</h5>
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
                                            foreach (array_keys(DOC_FLOW) as $stageKey) {
                                                if (!empty($stageAccess[$stageKey])) {
                                                    $url = 'manage_document/' . $stageKey . '_approve';
                                                    break;
                                                }
                                            }
                                            $rLogs = $reviewerLogs ?? collect();
                                            $vLogs = $verifierLogs ?? collect();
                                            $aLogs = $approverLogs ?? collect();
                                            $user_id = Auth::id();
                                            $authUser = Auth::user();
                                        @endphp
                                        <form method="POST" id="observationView" action="{{ admin_url($url) }}"
                                            enctype="multipart/form-data">
                                            @csrf
                                            <div class="row">
                                                <!-- Personal Details Card -->
                                                <div class="col-12">
                                                    <div class="card p-3">
                                                        <div class="container-bg p-9">
                                                            <b>{{ __('common.basic_detail') }}</b>
                                                        </div>
                                                        <div class="card-body p-0">
                                                            <div class="table-responsive table-bordered">
                                                                <table class="table"
                                                                    style="width: 100%; margin-bottom: 0;">
                                                                    <tbody>
                                                                        <tr>
                                                                            <td style="width: 20%; text-align: left;">
                                                                                <b>{{ __('document.document_id') }}</b></td>
                                                                            <td style="width: 5%; text-align: center;">:
                                                                            </td>
                                                                            <td style="width: 25%; text-align: left;">
                                                                                {{ $documentData->document_id }}
                                                                            </td>
                                                                            <td style="width: 20%; text-align: left;">
                                                                                <b>{{ __('common.reporter_name') }}</b></td>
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
                                                                                <b>{{ __('document.reporters_designation') }}</b></td>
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
                                                                                <b>{{ __('common.reported_date_time') }}</b></td>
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
                                                                                <b>{{ __('document.document_name') }}</b></td>
                                                                            <td style="width: 5%; text-align: center;">:
                                                                            </td>
                                                                            <td style="width: 25%; text-align: left;">
                                                                                {{ strip_tags($documentData->document_doc_name) }}
                                                                            </td>
                                                                            <td style="width: 20%; text-align: left;">
                                                                                <b>{{ __('document.document_type') }}</b></td>
                                                                            <td style="width: 5%; text-align: center;">:
                                                                            </td>
                                                                            <td style="width: 25%; text-align: left;">
                                                                                {{ $document_type->doc_document_type ?? '' }}
                                                                            </td>
                                                                        </tr>
                                                                        <tr>
                                                                            <td style="width: 20%; text-align: left;">
                                                                                <b>{{ __('document.create_new_description') }}</b></td>
                                                                            <td style="width: 5%; text-align: center;">:
                                                                            </td>
                                                                            <td style="width: 25%; text-align: left;"
                                                                                colspan="4">
                                                                               {{ trim(html_entity_decode(strip_tags($documentData->document_desc))) }}
                                                                            </td>
                                                                        </tr>
                                                                        <tr>
                                                                            <td style="width: 20%; text-align: left;">
                                                                                <b>{{ __('document.document_description') }}</b></td>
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
                                                                <label class="mt-2 mb-2 ml-2">&nbsp;&nbsp;&nbsp;{{ __('document.uploads') }}</label>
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
                                                                                            {{ $filename ?? __('common.view_doc') }}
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
                                                    @foreach ([
                                                        [
                                                            'logs' => $rLogs,
                                                            'heading' => __('document.reviewer_log_details'),
                                                            'approved_type' => DOC_LOG_TYPE['REVIEWER_APPROVED'],
                                                            'approved_label' => __('document.reviewed'),
                                                            'dt_label' => __('document.rev_rej_dt'),
                                                            'by_label' => __('document.rev_rej_by'),
                                                            'reason_label' => __('document.rev_res'),
                                                            'prev_label' => null,
                                                            'prev_name' => null,
                                                        ],
                                                        [
                                                            'logs' => $vLogs,
                                                            'heading' => __('document.verifier_log_details'),
                                                            'approved_type' => DOC_LOG_TYPE['VERIFIER_APPROVED'],
                                                            'approved_label' => __('document.verified'),
                                                            'dt_label' => __('document.ver_rej_dt'),
                                                            'by_label' => __('document.ver_rej_by'),
                                                            'reason_label' => __('document.ver_res'),
                                                            'prev_label' => __('document.reviewed_by'),
                                                            'prev_name' => optional($rLogs->where('approval_type_id', DOC_LOG_TYPE['REVIEWER_APPROVED'])->last())->approver_log_id
                                                                ? getUsername($rLogs->where('approval_type_id', DOC_LOG_TYPE['REVIEWER_APPROVED'])->last()->approver_log_id)
                                                                : '-',
                                                        ],
                                                        [
                                                            'logs' => $aLogs,
                                                            'heading' => __('document.approver_log_details'),
                                                            'approved_type' => DOC_LOG_TYPE['APPROVER_APPROVED'],
                                                            'approved_label' => __('common.approved'),
                                                            'dt_label' => __('document.app_rej_dt'),
                                                            'by_label' => __('document.app_rej_by'),
                                                            'reason_label' => __('document.app_res'),
                                                            'prev_label' => __('document.verified_by'),
                                                            'prev_name' => optional($vLogs->where('approval_type_id', DOC_LOG_TYPE['VERIFIER_APPROVED'])->last())->approver_log_id
                                                                ? getUsername($vLogs->where('approval_type_id', DOC_LOG_TYPE['VERIFIER_APPROVED'])->last()->approver_log_id)
                                                                : '-',
                                                        ],
                                                    ] as $logGroup)
                                                        @if ($logGroup['logs']->isNotEmpty())
                                                            <div class="card p-3 mt-2">
                                                                <label class="fw-bold p-2 btn-primary" style="font-size:18px;" id="card-header-box">{{ $logGroup['heading'] }}</label>
                                                                <div class="card-body p-0">
                                                                    @foreach ($logGroup['logs'] as $logItem)
                                                                        @php
                                                                            $isStageAppr = ((int) $logItem->approval_type_id === $logGroup['approved_type']);
                                                                        @endphp
                                                                        <div class="table-responsive table-bordered mt-2">
                                                                            <table class="table" style="width: 100%; margin-bottom: 0;">
                                                                                <tbody>
                                                                                    <tr>
                                                                                        <td style="width: 20%; text-align: left;"><b>{{ __('common.status') }}</b></td>
                                                                                        <td style="width: 5%; text-align: center;">:</td>
                                                                                        <td style="width: 25%; text-align: left;">
                                                                                            @if ($isStageAppr)
                                                                                                <span class="badge bg-success">{{ $logGroup['approved_label'] }}</span>
                                                                                            @else
                                                                                                <span class="badge bg-danger">{{ __('common.rejected') }}</span>
                                                                                            @endif
                                                                                        </td>
                                                                                        <td style="width: 20%; text-align: left;"><b>{{ $logGroup['dt_label'] }}</b></td>
                                                                                        <td style="width: 5%; text-align: center;">:</td>
                                                                                        <td style="width: 25%; text-align: left;">{{ Displaydatetimeformat($logItem->created_at) }}</td>
                                                                                    </tr>
                                                                                    <tr>
                                                                                        <td style="width: 20%; text-align: left;"><b>{{ $logGroup['by_label'] }}</b></td>
                                                                                        <td style="width: 5%; text-align: center;">:</td>
                                                                                        <td style="width: 25%; text-align: left;" @if(!$logGroup['prev_label']) colspan="4" @endif>
                                                                                            {{ getUsername($logItem->approver_log_id) }} ({{ getUserRoleName($logItem->approver_log_id) }})
                                                                                        </td>
                                                                                        @if ($logGroup['prev_label'])
                                                                                            <td style="width: 20%; text-align: left;"><b>{{ $logGroup['prev_label'] }}</b></td>
                                                                                            <td style="width: 5%; text-align: center;">:</td>
                                                                                            <td style="width: 25%; text-align: left;">{{ $logGroup['prev_name'] }}</td>
                                                                                        @endif
                                                                                    </tr>
                                                                                    @if (!empty($logItem->doc_appr_desc))
                                                                                        <tr>
                                                                                            <td style="width: 20%; text-align: left;"><b>{{ $isStageAppr ? $logGroup['reason_label'] : __('common.rej_for_res') }}</b></td>
                                                                                            <td style="width: 5%; text-align: center;">:</td>
                                                                                            <td style="width: 75%; text-align: left;" colspan="4">{{ $logItem->doc_appr_desc }}</td>
                                                                                        </tr>
                                                                                    @endif
                                                                                </tbody>
                                                                            </table>
                                                                        </div>
                                                                    @endforeach
                                                                </div>
                                                            </div>
                                                        @endif
                                                    @endforeach

                                                    <input type="hidden" id="document_auto_id" name="document_auto_id" value="{{ $documentData->document_auto_id }}">
                                                    <input type="hidden" id="document_reporter_id" name="document_reporter_id" value="{{ $documentData->document_reporter_id }}">

                                                    @foreach ([
                                                        'reviewer' => __('document.reviewer_approval_details'),
                                                        'verifier' => __('document.verifier_approval_details'),
                                                        'approver' => __('document.approver_approval_details'),
                                                    ] as $stageKey => $stageHeading)
                                                        @if (!empty($stageAccess[$stageKey]))
                                                            <div class="card p-3 mt-2">
                                                                <div class="container-bg p-9">
                                                                    <b>{{ $stageHeading }}</b>
                                                                </div>
                                                                <div class="card-body">
                                                                    <div class="row">
                                                                        <div class="col-md-4">
                                                                            <div class="form-group form-input">
                                                                                <label class="form-label">{{ __('common.name') }}</label>
                                                                                <input type="text" readonly class="form-control" value="{{ getUsername($user_id) }}">
                                                                            </div>
                                                                        </div>
                                                                        <div class="col-md-4">
                                                                            <div class="form-group form-input">
                                                                                <label class="form-label">{{ __('common.designation') }}</label>
                                                                                <input type="text" readonly class="form-control" value="{{ getDesignationname($authUser->designation_id ?? null) }}">
                                                                            </div>
                                                                        </div>
                                                                        <div class="col-md-4">
                                                                            <div class="form-group form-input">
                                                                                <label class="form-label">{{ __('common.date_and_time') }}</label>
                                                                                <input type="text" disabled class="form-control" value="{{ Displaydatetimeformat(now()) }}">
                                                                            </div>
                                                                        </div>
                                                                        <div class="col-md-12 mt-2">
                                                                            <div class="form-group form-input">
                                                                                <label class="form-label require">{{ __('common.remarks') }}</label>
                                                                                <textarea id="doc_{{ $stageKey }}_res" class="form-control" name="doc_{{ $stageKey }}_res" rows="4" cols="4"></textarea>
                                                                                <span class="text-danger doc_{{ $stageKey }}_res" style="font-size: 12px;"></span>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <div class="form-group m-t-10 text-center">
                                                                    <div class="d-flex justify-content-center gap-2 submit-button">
                                                                        <button type="submit" class="btn btn-success submit-buttons" name="approve" value="{{ DOC_ACTION['APPROVE'] }}">
                                                                            {{ __('common.approve') }}
                                                                        </button>
                                                                        <button type="submit" class="btn btn-danger submit-buttons" name="approve" value="{{ DOC_ACTION['REJECT'] }}">
                                                                            {{ __('common.reject') }}
                                                                        </button>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        @endif
                                                    @endforeach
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
        </div>
    </div>
@stop
@push('script')
    <script type="text/javascript">
        $(document).ready(function() {
            var submitAction = '';
            $('.submit-buttons').on('click', function() {
                submitAction = $(this).val();
            });

            $('#observationView').validate({
                ignore: [],
                rules: {
                    doc_reviewer_res: {
                        required: function() {
                            return $('#doc_reviewer_res').length > 0;
                        },
                        minlength: 3,
                        maxlength: 255,
                        normalizer: function(value) {
                            return $.trim(value);
                        }
                    },
                    doc_verifier_res: {
                        required: function() {
                            return $('#doc_verifier_res').length > 0;
                        },
                        minlength: 3,
                        maxlength: 255,
                        normalizer: function(value) {
                            return $.trim(value);
                        }
                    },
                    doc_approver_res: {
                        required: function() {
                            return $('#doc_approver_res').length > 0;
                        },
                        minlength: 3,
                        maxlength: 255,
                        normalizer: function(value) {
                            return $.trim(value);
                        }
                    },
                },
                messages: {
                    doc_reviewer_res: {
                        required: "{{ __('document.remarks_required') }}",
                        minlength: "{{ __('document.reason_min_length_js') }}",
                        maxlength: "{{ __('document.max_255_char') }}"
                    },
                    doc_verifier_res: {
                        required: "{{ __('document.remarks_required') }}",
                        minlength: "{{ __('document.reason_min_length_js') }}",
                        maxlength: "{{ __('document.max_255_char') }}"
                    },
                    doc_approver_res: {
                        required: "{{ __('document.remarks_required') }}",
                        minlength: "{{ __('document.reason_min_length_js') }}",
                        maxlength: "{{ __('document.max_255_char') }}"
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
                    if (submitAction && !$(form).find('input[type="hidden"][name="approve"]').length) {
                        $('<input>').attr({
                            type: 'hidden',
                            name: 'approve',
                            value: submitAction
                        }).appendTo(form);
                    }
                    if (typeof CKEDITOR !== 'undefined') {
                        for (var instance in CKEDITOR.instances) {
                            CKEDITOR.instances[instance].updateElement();
                        }
                    }
                    form.submit();
                },
            });
        });
    </script>
@endpush