@extends('admin.layouts.pdf-layout')
@section('title', 'Manage Incident Reporting PDF')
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
                    {{ __('incident.incident_reporting_prefix') }} {{ $NotificationDetails->incident_id ?? '' }}
                </td>
            </tr>
        </table>
        {{-- Basic Details Section --}}
        <table class="info-table">
    <tr>
        <td colspan="4" class="section-header">{{ __('incident.basic_details') }}</td>
    </tr>

    <tr>
        <td class="label-cell">{{ __('incident.event_date') }}</td>
        <td class="value-cell">{{ Displaydateformat($NotificationDetails->event_date ?? '-') }}</td>
        <td class="label-cell">{{ __('incident.event_time') }}</td>
        <td class="value-cell">{{ Displaytimeformat($NotificationDetails->event_time ?? '-') }}</td>
    </tr>

    <tr>
        <td class="label-cell">{{ __('common.company_name') }}</td>
        <td class="value-cell">{{ getCompanyname($NotificationDetails->company_id) }}</td>
        <td class="label-cell">{{ __('common.unit_name') }}</td>
        <td class="value-cell">{{ getLocationname($NotificationDetails->specific_location_id) }}</td>
    </tr>

    <tr>
        <td class="label-cell">{{ __('common.loc_name') }}</td>
        <td class="value-cell">{{ getUnitname($NotificationDetails->location_id) }}</td>
        <td class="label-cell">{{ __('common.dept_name') }}</td>
        <td class="value-cell">{{ getDepartment($NotificationDetails->dept_id) }}</td>
    </tr>

    <tr>
        <td class="label-cell">{{ __('incident.exc_loc') }}</td>
        <td class="value-cell" colspan="3">
            {{ $NotificationDetails->exact_location ?? '-' }}
        </td>
    </tr>

    <tr>
        <td class="label-cell">{{ __('incident.event_related_to') }}</td>
        <td class="value-cell" colspan="3">
            {{ implode(', ', getEventRelate($NotificationDetails->event_related_to_ids)) }}
        </td>
    </tr>

    <tr>
        <td class="label-cell">{{ __('incident.event_type') }}</td>
        <td class="value-cell" colspan="3">
            {{ implode(', ', getEventType($NotificationDetails->event_type_ids)) }}
        </td>
    </tr>

    <tr>
        <td class="label-cell">{{ __('incident.event_desc') }}</td>
        <td class="value-cell" colspan="3">
            {{ $NotificationDetails->event_desc ?? '-' }}
        </td>
    </tr>

    <tr>
        <td class="label-cell">{{ __('incident.im_action_taken') }}</td>
        <td class="value-cell" colspan="3">
            {{ $NotificationDetails->immediate_action_taken ?? '-' }}
        </td>
    </tr>

    <!-- ✅ FIXED UPLOADS ROW -->
    <tr>
        <td class="label-cell" style="vertical-align: top;">
            {{ __('common.uploads') }}
        </td>
        <td class="value-cell" colspan="3" style="vertical-align: top;">
            @if ($Attachments->count() > 0)
                <div style="display: flex; flex-wrap: wrap; gap: 15px;">
                    @foreach ($Attachments as $file)
                        @php
                            $ext = strtolower($file->file_ext);
                            $isImage = in_array($ext, ['jpg','jpeg','png','gif','bmp','webp']);
                            $isPdf = $ext === 'pdf';
                            $isVideo = in_array($ext, ['mp4','mov','avi','mkv']);
                            $isAudio = in_array($ext, ['mp3','wav','ogg']);
                            $fileUrl = asset('/'.$file->file_path);
                            $filename = $file->file_org_filename ?: 'Document';
                            $fileSize = round($file->file_size / 1024) > 0
                                ? round($file->file_size / 1024).'KB'
                                : '1KB';
                        @endphp

                        <div style="width: 120px;">
                            @if ($isImage)
                                <a href="{{ $fileUrl }}" target="_blank" style="text-decoration: none;">
                                    <div style="border:1px solid #eee; padding:5px; text-align:center;">
                                        <img src="{{ $fileUrl }}" style="width:100px;height:100px;object-fit:contain;">
                                        <div style="font-size:12px;">
                                            {{ Str::limit($filename,15) }}
                                        </div>
                                        <small>{{ strtoupper($ext) }} ({{ $fileSize }})</small>
                                    </div>
                                </a>
                            @else
                                <a href="{{ $fileUrl }}" target="_blank" style="text-decoration:none;color:#333;">
                                    <div style="border:1px solid #eee; padding:10px; text-align:center;">
                                        <div style="font-size:12px;font-weight:bold;">
                                            @if ($isPdf) {{ __('incident.file_type_pdf') }}
                                            @elseif ($isVideo) {{ __('incident.file_type_video') }}
                                            @elseif ($isAudio) {{ __('incident.file_type_audio') }}
                                            @else {{ __('incident.file_type_file') }}
                                            @endif
                                        </div>
                                        <div style="font-size:12px;">
                                            {{ Str::limit($filename,15) }}
                                        </div>
                                        <small>{{ strtoupper($ext) }} ({{ $fileSize }})</small>
                                    </div>
                                </a>
                            @endif
                        </div>
                    @endforeach
                </div>
            @else
                <span style="color:#999;font-style:italic;">{{ __('incident.no_attachments_found') }}</span>
            @endif
        </td>
    </tr>
</table>

        @foreach ($EmployeeDetails as $empdata)
            <table class="info-table">
                <tr>
                    <td colspan="4" class="section-header">
                        {{ __('incident.Person_involved_employee') }}
                    </td>
                </tr>

                <tr>
                    <td class="label-cell">{{ __('common.emp_name') }}</td>
                    <td class="value-cell">{{ getUsername($empdata->emp_name ?? '-') }}</td>
                    <td class="label-cell">{{ __('common.emp_id') }}</td>
                    <td class="value-cell">{{ $empdata->emp_id ?? '-' }}</td>
                </tr>

                <tr>
                    <td class="label-cell">{{ __('common.des') }}</td>
                    <td class="value-cell">{{ getUserdesignation($empdata->job_title ?? '-') }}</td>
                    <td class="label-cell">{{ __('common.ph_num') }}</td>
                    <td class="value-cell">{{ $empdata->phone ?? '-' }}</td>
                </tr>
            </table>
        @endforeach
        @foreach ($ContractorDetails as $condata)
            <table class="info-table">
                <tr>
                    <td colspan="4" class="section-header">
                        {{ __('incident.Person_involved_con') }}
                    </td>
                </tr>

                <tr>
                    <td class="label-cell">{{ __('investigate.contractor_name') }}</td>
                    <td class="value-cell">{{ $condata->con_name ?? '-' }}</td>
                    <td class="label-cell">{{ __('common.des') }}</td>
                    <td class="value-cell">{{ $condata->job_title ?? '-' }}</td>
                </tr>

                <tr>
                    <td class="label-cell">{{ __('common.ph_num') }}</td>
                    <td class="value-cell">{{ $condata->phone ?? '-' }}</td>
                    <td class="label-cell">{{ __('common.remarks') }}</td>
                    <td class="value-cell">{{ $condata->remark ?? '-' }}</td>
                </tr>
            </table>
        @endforeach
        <table class="info-table">
            <tr>
                <td colspan="4" class="section-header">
                    {{ __('incident.equipment_involved_details') }}
                </td>
            </tr>

            <tr>
                <td class="label-cell">{{ __('incident.description') }}</td>
                <td class="value-cell" colspan="3">
                    {{ $NotificationDetails->equipment_involved ?? '-' }}
                </td>
            </tr>
        </table>
        <table class="info-table">
            <tr>
                <td colspan="4" class="section-header">{{ __('incident.external_agencies_details') }}</td>
            </tr>

            <tr>
                <td class="label-cell">{{ __('incident.police') }}</td>
                <td class="value-cell">
                    {{ isset($NotificationDetails->police) ? ($NotificationDetails->police == 'Y' ? __('common.yes') : __('common.no')) : '-' }}
                </td>
                <td class="label-cell">{{ __('incident.case_no') }}</td>
                <td class="value-cell">{{ $NotificationDetails->police_case_no ?? '-' }}</td>
            </tr>

            <tr>
                <td class="label-cell">{{ __('incident.hospital') }}</td>
                <td class="value-cell">
                    {{ isset($NotificationDetails->hospital) ? ($NotificationDetails->hospital == 'Y' ? __('common.yes') : __('common.no')) : '-' }}
                </td>
                <td class="label-cell">{{ __('incident.case_no') }}</td>
                <td class="value-cell">{{ $NotificationDetails->hospital_case_no ?? '-' }}</td>
            </tr>

            <tr>
                <td class="label-cell">{{ __('incident.other') }}</td>
                <td class="value-cell">
                    {{ isset($NotificationDetails->other) ? ($NotificationDetails->other == 'Y' ? __('common.yes') : __('common.no')) : '-' }}
                </td>
                <td class="label-cell">{{ __('incident.case_no') }}</td>
                <td class="value-cell">{{ $NotificationDetails->other_case_no ?? '-' }}</td>
            </tr>
        </table>
        <table class="info-table">
            <tr>
                <td colspan="4" class="section-header">{{ __('incident.event_report_by') }}</td>
            </tr>

            <tr>
                <td class="label-cell">{{ __('incident.reporter_name') }}</td>
                <td class="value-cell">{{ $NotificationDetails->event_report_name ?? '-' }}</td>
                <td class="label-cell">{{ __('common.emp_id') }}</td>
                <td class="value-cell">{{ $NotificationDetails->ic_passport_no ?? '-' }}</td>
            </tr>

            <tr>
                <td class="label-cell">{{ __('common.des') }}</td>
                <td class="value-cell">
                    {{ getDesignationname($NotificationDetails->event_report_designation ?? '-') }}
                </td>
                <td class="label-cell">{{ __('common.ph_num') }}</td>
                <td class="value-cell">{{ $NotificationDetails->phone_no ?? '-' }}</td>
            </tr>
        </table>

        @if (!empty($NotificationDetails->incident_type))
            <table class="info-table">
                <tr>
                    <td colspan="4" class="section-header">{{ __('incident.identify_incident_type') }}</td>
                </tr>
                <tr>
                    <td class="label-cell">{{ __('incident.identify_incident_type') }}</td>
                    <td class="value-cell">
                        {{ $NotificationDetails->incident_type === 'critical' ? __('incident.critical') : __('incident.non_critical') }}
                    </td>
                    <td class="label-cell">{{ __('common.status') }}</td>
                    <td class="value-cell">
                        {{ strip_tags(getIncRepStatus($NotificationDetails->ins_app_status)) }}
                    </td>
                </tr>
            </table>
        @endif

        @if (isset($ReviewerLogs) && $ReviewerLogs->count() > 0)
            <table class="info-table">
                <tr>
                    <td colspan="5" class="section-header">{{ __('incident.reviewer_action_log') }}</td>
                </tr>
                <tr>
                    <th class="label-cell">{{ __('common.sno') }}</th>
                    <th class="label-cell">{{ __('incident.reviewed_by_reviewer') }}</th>
                    <th class="label-cell">{{ __('incident.review_status') }}</th>
                    <th class="label-cell">{{ __('incident.reviewer_remarks') }}</th>
                    <th class="label-cell">{{ __('incident.date_and_time') }}</th>
                </tr>
                @foreach ($ReviewerLogs as $logIndex => $log)
                    <tr>
                        <td class="value-cell">{{ $logIndex + 1 }}</td>
                        <td class="value-cell">{{ getUsername($log->reviewer_id) ?: '-' }}</td>
                        <td class="value-cell">
                            {{ (int) $log->reviewer_status === 1 ? __('incident.approve') : __('incident.reject') }}
                        </td>
                        <td class="value-cell">{{ $log->reviewer_remarks }}</td>
                        <td class="value-cell">{{ $log->reviewed_at ? Displaydatetimeformat($log->reviewed_at) : '-' }}</td>
                    </tr>
                @endforeach
            </table>
        @endif

    </div>
@endsection
