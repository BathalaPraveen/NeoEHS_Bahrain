@extends('admin.layouts.pdf-layout')
@section('title', 'Emergency Alert PDF')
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
                    Emergency Alert 
                </td>
            </tr>
        </table>
        {{-- Basic Details Section --}}
        <table class="info-table">
            <tr>
                <td colspan="4" class="section-header">Emergency Alert - Basic Details</td>
            </tr>

            <tr>
                <td class="label-cell">Emergency Alert ID</td>
                <td class="value-cell">{{ $EmergencyData->alert_unique_id }}</td>
                <td class="label-cell">Reporter Name</td>
                <td class="value-cell">{{ getUsername($EmergencyData->reporter_id) }}</td>
            </tr>

            <tr>
                <td class="label-cell">Reporter's Designation</td>
                <td class="value-cell">{{ getDesignationname($EmergencyData->reporter_designation_id) }}</td>
                <td class="label-cell">Created Date and Time</td>
                <td class="value-cell">
                    {{ Displaydatetimeformat($EmergencyData->created_date_time) }}
                </td>
            </tr>

            <tr>
                <td class="label-cell">{{ __('common.company_name') }}</td>
                <td class="value-cell">{{ getCompanyname($EmergencyData->company_id) }}</td>
                <td class="label-cell">{{ __('common.loc_name') }}</td>
                <td class="value-cell">{{ getLocationname($EmergencyData->location_id) }}</td>
            </tr>

            <tr>
                <td class="label-cell">{{ __('common.unit_name') }}</td>
                <td class="value-cell">{{ getUnitname($EmergencyData->unit_id) }}</td>
                <td class="label-cell">{{ __('common.dept_name') }}</td>
                <td class="value-cell">{{ getDepartment($EmergencyData->department_id) }}</td>
            </tr>
        </table>

        <table class="info-table">
            <tr>
                <td colspan="4" class="section-header">Emergency Alert Details</td>
            </tr>

            <tr>
                <td class="label-cell">Department Name</td>
                <td class="value-cell">
                    {{ implode(', ', array_map(fn($id) => getDepartment($id), explode(',', $EmergencyData->department_groups))) }}
                </td>

                <td class="label-cell">Employee List</td>
                <td class="value-cell">
                    {{ implode(', ', array_map(fn($id) => getUsername($id), explode(',', $EmergencyData->employess))) }}
                </td>
            </tr>
            <tr>
                <td class="label-cell">Disaster Type</td>
                <td class="value-cell">{{ getEmgcyDisastername($EmergencyData->disaster_type_id) }}</td>
                <td class="label-cell">Description</td>
                <td class="value-cell" colspan="3">
                    {!! $EmergencyData->description !!}
                </td>
            </tr>
        </table>
        <table class="info-table">
            <tr>
                <td colspan="4" class="section-header">
                    Equipment and its usage
                </td>
            </tr>
            <tr>
                <td class="label-cell" style="width:40%;">
                    Equipment Type
                </td>
                <td class="label-cell"
                    style="width:5%; text-align:center;">
                    :
                </td>
                <td class="label-cell" style="width:55%;">
                    Usage Steps
                </td>
            </tr>
            @if(count($equipmentUsage) > 0)
                @foreach($equipmentUsage as $equipmentGroup)
                    @php
                        $rowspan = 0;
                        foreach($equipmentGroup as $item) {
                            $rowspan += count(explode(',', $item->equipment_steps));
                        }
                        $firstRow = true;
                    @endphp
                    @foreach($equipmentGroup as $item)
                        @php
                            $steps = explode(',', $item->equipment_steps);
                        @endphp
                        @foreach($steps as $step)
                            <tr>
                                @if($firstRow)
                                    <td rowspan="{{ $rowspan }}"
                                        style="vertical-align:middle; font-weight:bold;">
                                        {{ $equipmentGroup[0]->equipment_type }}
                                    </td>
                                    <td rowspan="{{ $rowspan }}"
                                        style="vertical-align:middle; text-align:center;">
                                        :
                                    </td>
                                    @php
                                        $firstRow = false;
                                    @endphp
                                @endif
                                <td>
                                    {{ trim($step) }}
                                </td>
                            </tr>
                        @endforeach
                    @endforeach
                @endforeach
            @else
                <tr>
                    <td colspan="3" style="text-align:center;">
                        No equipment or usage steps found.
                    </td>
                </tr>
            @endif
        </table>
        <table class="info-table">
            <tr>
                <td class="section-header">
                    Procedure Steps
                </td>
            </tr>
            @if(count($procedures) > 0)
                @foreach($procedures as $procedure)
                    <tr>
                        <td>
                            {{ $procedure->procedures }}
                        </td>
                    </tr>
                @endforeach
            @else
                <tr>
                    <td style="text-align:center;">
                        No procedure steps found.
                    </td>

                </tr>
            @endif
        </table>
        <table class="info-table">
            <tr>
                <td colspan="3" class="section-header">
                    Contact Details
                </td>
            </tr>
            <tr>
                <td class="label-cell" style="width:40%;">
                    Contact Name
                </td>
                <td class="label-cell"
                    style="width:5%; text-align:center;">
                    :
                </td>
                <td class="label-cell" style="width:55%;">
                    Contact Number
                </td>
            </tr>
            @if(count($contacts) > 0)
                @foreach($contacts as $contact)
                    <tr>
                        <td>
                            {{ $contact->emp_name }}
                        </td>
                        <td style="text-align:center;">
                            :
                        </td>
                        <td>
                            {{ $contact->contact_no }}
                        </td>
                    </tr>
                @endforeach
            @else
                <tr>
                    <td colspan="3" style="text-align:center;">
                        No emergency contact details found.
                    </td>
                </tr>
            @endif
        </table>
    </div>
@endsection
