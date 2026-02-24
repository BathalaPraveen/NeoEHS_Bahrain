@extends('admin.layouts.pdf-layout')
@section('title', 'Project PDF')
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
                    Project
                </td>
            </tr>
        </table>
        {{-- Basic Details Section --}}
        <table class="info-table">
            <tr>
                <td colspan="4" class="section-header">Project - Basic Details</td>
            </tr>

            <tr>
                <td class="label-cell">Project ID</td>
                <td class="value-cell">{{ $ProjectData->project_unique_id }}</td>
                <td class="label-cell">Reporter Name</td>
                <td class="value-cell">{{ getUsername($ProjectData->reporter_id) }}</td>
            </tr>

            <tr>
                <td class="label-cell">Reporter's Designation</td>
                <td class="value-cell">{{ getDesignationname($ProjectData->designation) }}</td>
                <td class="label-cell">Created Date and Time</td>
                <td class="value-cell">
                    {{ Displaydatetimeformat($ProjectData->created_date_time) }}
                </td>
            </tr>

            <tr>
                <td class="label-cell">{{ __('common.company_name') }}</td>
                <td class="value-cell">{{ getCompanyname($ProjectData->company_id) }}</td>
                <td class="label-cell">{{ __('common.loc_name') }}</td>
                <td class="value-cell">{{ getUnitname($ProjectData->location_id) }}</td>
            </tr>

            <tr>
                <td class="label-cell">{{ __('common.unit_name') }}</td>
                <td class="value-cell">{{ getLocationname($ProjectData->plant_id) }}</td>
                <td class="label-cell">{{ __('common.dept_name') }}</td>
                <td class="value-cell">{{ getDepartment($ProjectData->department) }}</td>
            </tr>
        </table>

        <table class="info-table">
            <tr>
                <td colspan="4" class="section-header">Project Details</td>
            </tr>

            <tr>
                <td class="label-cell">Department Name</td>
                <td class="value-cell">
                    {{ implode(', ', array_map(fn($id) => getDepartment($id), explode(',', $ProjectData->department_groups))) }}
                </td>

                <td class="label-cell">Employee List</td>
                <td class="value-cell">
                    {{ implode(', ', array_map(fn($id) => getUsername($id), explode(',', $ProjectData->team_members))) }}
                </td>
            </tr>

            <tr>
                <td class="label-cell">{{ __('common.start_date') }}</td>
                <td class="value-cell">{{ Displaydateformat($ProjectData->sdate) }}</td>

                <td class="label-cell">{{ __('common.end_date') }}</td>
                <td class="value-cell">{{ Displaydateformat($ProjectData->edate) }}</td>
            </tr>

            <tr>
                <td class="label-cell">Project Description</td>
                <td class="value-cell" colspan="3">
                    {!! $ProjectData->project_description !!}
                </td>
            </tr>
        </table>
        <table class="info-table">
            <tr>
                <td colspan="4" class="section-header">Acknowledge Details</td>
            </tr>
        </table>

        <table class="info-table acknowledge-table">
            <thead>
                <tr>
                    <th>S.No</th>
                    <th>Employee ID</th>
                    <th>Employee Name</th>
                    <th>Acknowledge Status</th>
                </tr>
            </thead>

            <tbody>
                @if (!empty($attendanceData['data']) && count($attendanceData['data']) > 0)
                    @foreach ($attendanceData['data'] as $index => $data)
                        @php
                            $ackStatus = $data->acknowledge_status;

                            $ackText = match ($ackStatus) {
                                'Y' => 'Acknowledged',
                                'P' => 'Pending',
                                'N' => 'Rejected',
                                default => '-',
                            };

                            $ackClass = match ($ackStatus) {
                                'Y' => 'badge-success',
                                'P' => 'badge-warning',
                                'N' => 'badge-danger',
                                default => '',
                            };
                        @endphp

                        <tr>
                            <td class="text-center">{{ $index + 1 }}</td>
                            <td class="text-center">{{ $data->emp_id }}</td>
                            <td>{{ $data->emp_name }}</td>
                            <td class="text-center">
                                <span class="badge {{ $ackClass }}">
                                    {{ $ackText }}
                                </span>
                            </td>
                        </tr>
                    @endforeach
                @else
                    <tr>
                        <td colspan="4" class="text-center text-muted">
                            No records found.
                        </td>
                    </tr>
                @endif
            </tbody>
        </table>



    </div>
@endsection
