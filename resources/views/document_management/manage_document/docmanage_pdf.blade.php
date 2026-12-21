@extends('admin.layouts.pdf-layout')
@section('title', __('document.manage_document_pdf'))
<style>
    @page {
        margin-bottom: 80px;
        /* Reserve space for footer */
    }
    .section-header {
        background-color: #203669;
        color: white;
        text-align: center;
        padding: 8px 0;
        font-weight: bold;
        margin-bottom: 15px;
    }
    .sub-header {
        background-color: orange;
        color: white;
        text-align: center;
        padding: 6px 0;
        font-weight: bold;
        margin-bottom: 10px;
    }
    .info-table {
        width: 100%;
        border-collapse: collapse;
        margin-bottom: 20px;
    }
    .info-table td {
        border: 1px solid black;
        padding: 8px;
        vertical-align: top;
        word-wrap: break-word;
        word-break: break-word;
        white-space: pre-wrap;
    }
    .label-cell {
        width: 25%;
        background-color: #f2f2f2;
        font-weight: bold;
        text-align: left;
    }
    .value-cell {
        width: 25%;
        text-align: left;
    }
    .full-value-cell {
        width: 75%;
        text-align: left;
    }
    .image-gallery {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
        margin-top: 5px;
    }
    .image-container {
        width: 150px;
        height: 120px;
        border: 1px solid #ddd;
        overflow: hidden;
        display: flex;
        align-items: center !important;
        justify-content: center !important;
    }
    .status-badge {
        padding: 3px 8px;
        border-radius: 3px;
        font-size: 11px;
        font-weight: bold;
    }
    .status-approved {
        color: green;
        font-weight: bold;
    }
    .status-rejected {
        color: red;
        font-weight: bold;
    }
</style>
@section('pdf')
<div style="width:100%;" dir="{{ app()->getLocale() == 'ar' ? 'rtl' : 'ltr' }}">
        {{-- Main Header --}}
        <table style="width: 100%; border-collapse: collapse; margin-bottom: 20px;">
            <tr>
                <td class="section-header">
                    {{ __('document.document_management_details') }} - {{ $documentData->document_id }}
                </td>
            </tr>
        </table>
        <table class="info-table">
            <tr>
                <td colspan="4" class="section-header">
                    {{ __('common.basic_detail') }}
                </td>
            </tr>
            <tr>
                <td class="label-cell">{{ __('document.document_management_id') }}</td>
                <td class="value-cell"> {{ $documentData->document_id }}</td>
                <td class="label-cell">{{ __('common.reporter_name') }}</td>
                <td class="value-cell">{{ getUsername($documentData->document_reporter_id) }}</td>
            </tr>
            <tr>
                <td class="label-cell">{{ __('document.reporters_designation') }}</td>
                <td class="value-cell">{{ getDesignationname($documentData->document_reporter_desg_id) }}</td>
                <td class="label-cell">{{ __('common.reported_date_time') }}</td>
                <td class="value-cell"> {{ Displaydatetimeformat($documentData->document_report_datetime) }}</td>
            </tr>
            <tr>
                <td class="label-cell">{{ __('common.company_name') }}</td>
                <td class="value-cell">
                    {{ getCompanyname(isset($documentData->document_comp_id) ? $documentData->document_comp_id : '-') }}
                </td>
                <td class="label-cell">{{ __('common.loc_name') }}</td>
                <td class="value-cell">
                    {{ getLocationname(isset($documentData->document_spec_loc_id) ? $documentData->document_spec_loc_id : '-') }}
                </td>
            </tr>
            <tr>
                <td class="label-cell">{{ __('common.unit_name') }}</td>
                <td class="value-cell">
                    {{ getUnitname(isset($documentData->document_plant_id) ? $documentData->document_plant_id : '-') }}</td>
                <td class="label-cell">{{ __('common.dept_name') }}</td>
                <td class="value-cell">
                    {{ getDepartment(isset($documentData->document_dept_id) ? $documentData->document_dept_id : '-') }}</td>
            </tr>
            <tr>
                <td class="label-cell">{{ __('document.document_type_name') }}</td>
                <td class="value-cell"> {{ $document_type->doc_document_type ?? '' }}</td>
                <td class="label-cell">{{ __('document.document_name') }}</td>
                <td class="value-cell"> {{ $documentData->document_doc_name }}</td>
            </tr>
            <tr>
                <td class="label-cell">{{ __('document.document_description') }}</td>
                <td class="full-value-cell" colspan="3"> {{ trim(html_entity_decode(strip_tags($documentData->document_desc))) }}</td>
            </tr>
            <tr>
                <td class="label-cell">{{ __('document.create_new_document') }}</td>
                <td class="full-value-cell" colspan="3">{{ trim(html_entity_decode(strip_tags($documentData->document_new_doc))) }}</td>
            </tr>
            @if ($image && $image->isNotEmpty())
            <tr>
                <td class="label-cell">{{ __('document.uploads') }}</td>
                <td class="full-value-cell" colspan="3">
                    <div style="display: flex; flex-wrap: wrap; gap: 10px; justify-content: flex-start; max-width: 100%;">
                        @php
                            $image = $image->where('fk_document_main_id', $documentData->document_auto_id);
                        @endphp
                        @if ($image->isNotEmpty())
                            @foreach ($image as $actimg)
                                @php
                                    $filePath = $actimg->document_file_path;
                                    $fileFullpath = !empty($filePath)
                                        ? asset('/' . $filePath)
                                        : asset('assets/images/photo.png');
                                    $extension = strtolower(pathinfo($filePath, PATHINFO_EXTENSION));
                                    $imageExtensions = ['jpg', 'jpeg', 'png', 'gif', 'webp', 'bmp'];
                                @endphp
                                @if (in_array($extension, $imageExtensions))
                                    <a data-fancybox="gallery" href="{{ $fileFullpath }}"
                                        style="display: block; width: 20%; height: 20%;">
                                        <img src="{{ $fileFullpath }}" alt="Document Image"
                                            style="width: 20%; height: 20%; object-fit: cover; border-radius: 5px;" />
                                    </a>
                                @else
                                    <div style="display: block; width: 20%; height: 20%;">
                                        <a href="{{ $fileFullpath }}" target="_blank">{{ basename($filePath) }}</a>
                                    </div>
                                @endif
                            @endforeach
                        @else
                            <p>{{ __('document.no_uploads') }}</p>
                        @endif
                    </div>
                </td>
            </tr>
            @endif
        </table>
        @php
            $rLogs = $reviewerLogs ?? collect();
            $vLogs = $verifierLogs ?? collect();
            $aLogs = $approverLogs ?? collect();
            $pdfLogGroups = [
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
            ];
        @endphp
        @foreach ($pdfLogGroups as $logGroup)
            @if ($logGroup['logs']->isNotEmpty())
                <table class="info-table">
                    <tr>
                        <td colspan="4" class="section-header">
                            {{ $logGroup['heading'] }}
                        </td>
                    </tr>
                    @foreach ($logGroup['logs'] as $logItem)
                        @php
                            $isStageAppr = ((int) $logItem->approval_type_id === $logGroup['approved_type']);
                        @endphp
                        @if (!$loop->first)
                            <tr>
                                <td colspan="4" style="border: none; height: 10px;"></td>
                            </tr>
                        @endif
                        <tr>
                            <td class="label-cell">{{ __('common.status') }}</td>
                            <td class="value-cell">{{ $isStageAppr ? $logGroup['approved_label'] : __('common.rejected') }}</td>
                            <td class="label-cell">{{ $logGroup['dt_label'] }}</td>
                            <td class="value-cell">{{ Displaydatetimeformat($logItem->created_at) }}</td>
                        </tr>
                        <tr>
                            <td class="label-cell">{{ $logGroup['by_label'] }}</td>
                            <td class="value-cell" @if (!$logGroup['prev_label']) colspan="3" @endif>
                                {{ getUsername($logItem->approver_log_id) }} ({{ getUserRoleName($logItem->approver_log_id) }})
                            </td>
                            @if ($logGroup['prev_label'])
                                <td class="label-cell">{{ $logGroup['prev_label'] }}</td>
                                <td class="value-cell">{{ $logGroup['prev_name'] }}</td>
                            @endif
                        </tr>
                        @if (!empty($logItem->doc_appr_desc))
                            <tr>
                                <td class="label-cell">{{ $isStageAppr ? $logGroup['reason_label'] : __('common.rej_for_res') }}</td>
                                <td class="full-value-cell" colspan="3">{{ $logItem->doc_appr_desc }}</td>
                            </tr>
                        @endif
                    @endforeach
                </table>
            @endif
        @endforeach
    </div>
@endsection