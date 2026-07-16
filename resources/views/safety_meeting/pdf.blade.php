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
        {{-- Main Header --}}
        <table style="width: 100%; border-collapse: collapse; margin-bottom: 20px;">
            <tr>
                <td class="section-header">
                    {{ __('safety_meeting.safety_meeting') }}
                </td>
            </tr>
        </table>
        {{-- Basic Details Section --}}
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
                <td colspan="5" class="section-header">{{ __('safety_meeting.attendance_details') }}</td>
            </tr>
        </table>
        <table class="info-table acknowledge-table">
            <thead>
                <tr>
                    <th>{{ __('common.sno') }}</th>
                    <th>{{ __('common.emp_id') }}</th>
                    <th>{{ __('common.emp_name') }}</th>
                    <th>{{ __('safety_meeting.attendance_status') }}</th>
                </tr>
            </thead>

            <tbody>
                @if (!empty($attendanceData['data']) && count($attendanceData['data']) > 0)
                    @foreach ($attendanceData['data'] as $index => $data)
                        @php
                            $attStatus = $data->attendance_status;
                            $attText = match ($attStatus) {
                                'Y' => __('safety_meeting.attendance_present'),
                                'P' => __('safety_meeting.attendance_pending'),
                                'N' => __('safety_meeting.attendance_absent'),
                                default => '-',
                            };
                            $attClass = match ($attStatus) {
                                'Y' => 'badge-success',
                                'P' => 'badge-warning',
                                'N' => 'badge-danger',
                                default => '',
                            };
                        @endphp

                        <tr>
                            <td class="text-center">{{ $index + 1 }}</td>
                            <td class="text-center">{{ $data->emp_id }}</td>
                            <td>{{ getUsername($data->login_employee_id) }}</td>

                            <td class="text-center">
                                <span class="badge {{ $attClass }}">
                                    {{ $attText }}
                                </span>
                            </td>
                        </tr>
                    @endforeach
                @else
                    <tr>
                        <td colspan="5" class="text-center text-muted">
                            {{ __('safety_meeting.no_records_found') }}
                        </td>
                    </tr>
                @endif
            </tbody>
        </table>

    </div>
@endsection
