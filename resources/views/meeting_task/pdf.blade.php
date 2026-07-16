@extends('admin.layouts.pdf-layout')
@section('title', __('safety_meeting.meeting_pdf'))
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
    <div style="width:100%;">
        <table style="width: 100%; border-collapse: collapse; margin-bottom: 20px;">
            <tr>
                <td class="section-header">
                    {{ $Task_data->task_unique_id ?? '' }}
                </td>
            </tr>
        </table>
        <table class="info-table">
            <tr>
                <td colspan="4" class="section-header">{{ __('common.basic_detail') }}</td>
            </tr>

            <tr>
                <td class="label-cell">{{ __('safety_meeting.meeting_id') }}</td>
                <td class="value-cell">
                    {{ $MeetingData->meeting_unique_id }}
                </td>

                <td class="label-cell">{{ __('safety_meeting.reporter_name') }}</td>
                <td class="value-cell">
                    {{ getUsername($MeetingData->reporter_id) }}
                </td>
            </tr>

            <tr>
                <td class="label-cell">{{ __('safety_meeting.reporter_designation') }}</td>
                <td class="value-cell">
                    {{ getDesignationname($MeetingData->designation) }}
                </td>

                <td class="label-cell">{{ __('safety_meeting.created_date_time') }}</td>
                <td class="value-cell">
                    {{ Displaydatetimeformat($MeetingData->created_date_time) }}
                </td>
            </tr>

            <tr>
                <td class="label-cell">{{ __('common.company_name') }}</td>
                <td class="value-cell">
                    {{ getCompanyname($MeetingData->company_id) }}
                </td>

                <td class="label-cell">{{ __('common.loc_name') }}</td>
                <td class="value-cell">
                    {{ getLocationname($MeetingData->location_id) }}
                </td>
            </tr>

            <tr>
                <td class="label-cell">{{ __('common.unit_name') }}</td>
                <td class="value-cell">
                    {{ getUnitname($MeetingData->plant_id) }}
                </td>

                <td class="label-cell">{{ __('common.dept_name') }}</td>
                <td class="value-cell">
                    {{ getDepartment($MeetingData->department) }}
                </td>
            </tr>
        </table>

        <table class="info-table">
            <tr>
                <td colspan="4" class="section-header">{{ __('safety_meeting.meeting_details') }}</td>
            </tr>

            <tr>
                <td class="label-cell">{{ __('common.dept_name') }}</td>
                <td class="value-cell">
                    {{ implode(', ', array_map(fn($id) => getDepartment($id), explode(',', $MeetingData->department_group))) }}
                </td>

                <td class="label-cell">{{ __('safety_meeting.employee_list') }}</td>
                <td class="value-cell">
                    {{ implode(', ', array_map(fn($id) => getUsername($id), explode(',', $MeetingData->emplist))) }}
                </td>
            </tr>

            <tr>
                <td class="label-cell">{{ __('common.start_date') }}</td>
                <td class="value-cell">
                    {{ Displaydateformat($MeetingData->sdate) }}
                </td>

                <td class="label-cell">{{ __('common.end_date') }}</td>
                <td class="value-cell">
                    {{ Displaydateformat($MeetingData->edate) }}
                </td>
            </tr>

            <tr>
                <td class="label-cell">{{ __('safety_meeting.start_time') }}</td>
                <td class="value-cell">
                    {{ Displaytimeformat($MeetingData->meetingstarttime) }}
                </td>

                <td class="label-cell">{{ __('safety_meeting.end_time') }}</td>
                <td class="value-cell">
                    {{ Displaytimeformat($MeetingData->meetingendtime) }}
                </td>
            </tr>

            <tr>
                <td class="label-cell">{{ __('safety_meeting.meeting_agenda') }}</td>
                <td class="value-cell" colspan="3">
                    {!! $MeetingData->meeting_agenda !!}
                </td>
            </tr>
        </table>

        <table class="info-table">
            <tr>
                <td colspan="4" class="section-header">{{ __('safety_meeting.task_details_section') }}</td>
            </tr>

            <tr>
                <td class="label-cell">{{ __('safety_meeting.assigned_by') }}</td>
                <td class="value-cell">
                    {{ getUsername($taskData->task_reporter_id) }}
                </td>

                <td class="label-cell">{{ __('safety_meeting.assign_to_label') }}</td>
                <td class="value-cell">
                    {{ getUsername($taskData->assigned_to) }}
                </td>
            </tr>

            <tr>
                <td class="label-cell">{{ __('safety_meeting.target_date') }}</td>
                <td class="value-cell">
                    {{ Displaydateformat($taskData->target_date) }}
                </td>

                <td class="label-cell">{{ __('safety_meeting.title') }}</td>
                <td class="value-cell">
                    {{ $taskData->task_title }}
                </td>
            </tr>

            <tr>
                <td class="label-cell">{{ __('safety_meeting.task_label') }}</td>
                <td class="value-cell" colspan="3">
                    {{ $taskData->task_description }}
                </td>
            </tr>
        </table>

        @if ($actiontaken_log_data->count() > 0)
            <table class="info-table">
                <tr>
                    <td colspan="4" class="section-header">{{ __('safety_meeting.action_log_details') }}</td>
                </tr>
            </table>
            <table class="info-table">
                <thead>
                    <tr>
                        <th class="text-center" style="width:10%;">{{ __('common.sno') }}</th>
                        <th style="width:40%;">{{ __('safety_meeting.action_description') }}</th>
                        <th style="width:20%;">{{ __('safety_meeting.date_time_slash') }}</th>
                        <th style="width:30%;">{{ __('safety_meeting.attachments') }}</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach ($actiontaken_log_data as $index => $log)
                        @php
                            $matchingFiles = $image->where('fk_task_main_id', $log->ca_log_id);
                            $rowSpan = max(1, $matchingFiles->count());
                        @endphp

                        <tr>
                            <td rowspan="{{ $rowSpan }}" class="text-center">
                                {{ $index + 1 }}
                            </td>

                            <td rowspan="{{ $rowSpan }}">
                                {{ $log->fk_task_ca_desc }}
                            </td>

                            <td rowspan="{{ $rowSpan }}">
                                {{ Displaydateformat($log->fk_task_ca_datetime) }}
                            </td>

                            {{-- First attachment --}}
                            @if ($matchingFiles->count() > 0)
                                @php
                                    $firstFile = $matchingFiles->first();
                                    $ext = strtolower(pathinfo($firstFile->task_file_path, PATHINFO_EXTENSION));
                                @endphp
                                <td class="text-center">
                                    @if (in_array($ext, ['jpg', 'jpeg', 'png', 'gif', 'bmp']))
                                        <img src="{{ asset('/' . $firstFile->task_file_path) }}"
                                            style="max-width:100px; max-height:100px;">
                                    @else
                                        <a href="{{ asset('/' . $firstFile->task_file_path) }}" target="_blank">
                                            {{ __('safety_meeting.view_document') }}
                                        </a>
                                    @endif
                                </td>
                            @else
                                <td class="text-center text-muted">
                                    {{ __('safety_meeting.no_attachments') }}
                                </td>
                            @endif
                        </tr>

                        {{-- Remaining attachments --}}
                        @foreach ($matchingFiles->slice(1) as $file)
                            @php
                                $ext = strtolower(pathinfo($file->task_file_path, PATHINFO_EXTENSION));
                            @endphp
                            <tr>
                                <td class="text-center">
                                    @if (in_array($ext, ['jpg', 'jpeg', 'png', 'gif', 'bmp']))
                                        <img src="{{ asset('/' . $file->task_file_path) }}"
                                            style="max-width:100px; max-height:100px;">
                                    @else
                                        <a href="{{ asset('/' . $file->task_file_path) }}" target="_blank">
                                            {{ __('safety_meeting.view_document') }}
                                        </a>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    @endforeach
                </tbody>
            </table>
        @endif
        <table class="info-table">
            <tr>
                <td colspan="4" class="section-header">{{ __('safety_meeting.approval_log_details') }}</td>
            </tr>
        </table>

        @foreach ($approval_log_data as $approval)
            <table class="info-table approval-block">
                <tbody>
                    <tr>
                        <td class="label-cell">{{ __('common.status') }}</td>
                        <td class="value-cell nowrap">
                            @if ($approval->approval_type_id == 1)
                                <span style="color:#16a34a;font-weight:bold;">{{ __('safety_meeting.approved') }}</span>
                            @else
                                <span style="color:#dc2626;font-weight:bold;">{{ __('safety_meeting.rejected') }}</span>
                            @endif
                        </td>

                        <td class="label-cell">{{ __('safety_meeting.approved_rejected_date_time') }}</td>
                        <td class="value-cell nowrap">
                            {{ Displaydatetimeformat($approval->fk_uh_datetime) ?? '-' }}
                        </td>
                    </tr>

                    <tr>
                        <td class="label-cell">{{ __('safety_meeting.approved_rejected_by') }}</td>
                        <td class="value-cell nowrap">
                            {{ getUsername($approval->fk_uh_login_id) ?? '-' }}
                        </td>

                        <td class="label-cell">{{ __('safety_meeting.ca_completed_by') }}</td>
                        <td class="value-cell nowrap">
                            {{ getUsername($approval->fk_uh_login_id) ?? '-' }}
                        </td>
                    </tr>

                    @if ($approval->approval_type_id == 2)
                        <tr>
                            <td class="label-cell">{{ __('safety_meeting.rejected_for_reason') }}</td>
                            <td class="value-cell" colspan="3">
                                {{ $approval->fk_uh_app_desc }}
                            </td>
                        </tr>
                    @endif

                    @if ($approval->approval_type_id == 1)
                        <tr>
                            <td class="label-cell">{{ __('safety_meeting.approved_reason') }}</td>
                            <td class="value-cell" colspan="3">
                                {{ $approval->fk_uh_app_desc }}
                            </td>
                        </tr>
                    @endif
                </tbody>
            </table>
        @endforeach


    </div>
@endsection