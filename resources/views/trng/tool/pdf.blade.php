@extends('admin.layouts.pdf-layout')
@section('title','Toolbox Talk Meeting PDF')

<style>
    @page {
        margin-bottom: 80px;
    }

    .section-header {
        background-color: #203669;
        color: white;
        text-align: center;
        padding: 8px 0;
        font-weight: bold;
        margin-bottom: 15px;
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
        word-break: break-word;
        white-space: pre-wrap;
    }

    .label-cell {
        width: 25%;
        background-color: #f2f2f2;
        font-weight: bold;
    }

    .value-cell {
        width: 25%;
    }

    .full-value-cell {
        width: 75%;
    }
</style>

@section('pdf')
<div style="width:100%;">

    {{-- ================= MAIN HEADER ================= --}}
    <table style="width:100%;margin-bottom:20px;">
        <tr>
            <td class="section-header">
                Toolbox Talk Meeting DETAILS - {{ $hseData->tr_uni_id ?? '-' }}
            </td>
        </tr>
    </table>

    {{-- ================= REPORTER DETAILS ================= --}}
    <table class="info-table">
        <tr>
            <td colspan="4" class="section-header">Reporter Details</td>
        </tr>

        <tr>
            <td class="label-cell">Reporter</td>
            <td class="value-cell">{{ getUsername($hseData->tr_reporter_id) }}</td>

            <td class="label-cell">Designation</td>
            <td class="value-cell">{{getDesignationname( $hseData->tr_reporter_desg_id) }}</td>
        </tr>

        <tr>
            <td class="label-cell">Reported Date & Time</td>
            <td colspan="3">{{ Displaydatetimeformat($hseData->tr_report_datetime) }}</td>
        </tr>
    </table>
 
    {{-- ================= OPERATING MANAGEMENT DETAILS ================= --}}
    <table class="info-table">
        <tr>
            <td colspan="4" class="section-header">Operating Management Details</td>
        </tr>

        <tr>
            <td class="label-cell">Company</td>
            <td class="value-cell">{{ getCompanyname($hseData->tr_comp_id ?? '-') }}</td>

            <td class="label-cell">Location</td>
            <td class="value-cell">{{ getLocationname($hseData->tr_area_id ?? '-') }}</td>
        </tr>

        <tr>
            <td class="label-cell">Unit</td>
            <td class="value-cell">{{ getUnitname($hseData->tr_unit_id ?? '-') }}</td>

            <td class="label-cell">Department</td>
            <td class="value-cell">{{ getDepartment($hseData->tr_dept_id ?? '-') }}</td>
        </tr>
    </table>

    {{-- ================= INDUCTION DETAILS ================= --}}
    <table class="info-table">
        <tr>
            <td colspan="4" class="section-header">Meeting Details</td>
        </tr>

        <tr>
            <td class="label-cell">Meeting Title</td>
            <td class="value-cell">{{ $hseData->tr_title ?? '-' }}</td>

            <td class="label-cell">Faculty Name</td>
            <td class="value-cell">{{ $hseData->tr_conducted_by ?? '-' }}</td>
        </tr>

        <tr>
            <td class="label-cell">Start Date</td>
            <td class="value-cell">
                {{ $hseData->tr_start_date ? Displaydateformat($hseData->tr_start_date) : '-' }}
            </td>

            <td class="label-cell">End Date</td>
            <td class="value-cell">
                {{ $hseData->tr_end_date ? Displaydateformat($hseData->tr_end_date) : '-' }}
            </td>
        </tr>

        <tr>
            <td class="label-cell">Start Time</td>
            <td class="value-cell">{{ $hseData->tr_start_time ?? '-' }}</td>

            <td class="label-cell">End Time</td>
            <td class="value-cell">{{ $hseData->tr_end_time ?? '-' }}</td>
        </tr>
    </table>
    {{-- ================= EMPLOYEE DETAILS ================= --}}
    <table class="info-table">
        <tr>
            <td colspan="4" class="section-header">Employee Details</td>
        </tr>

        <tr>
            <td class="label-cell">Employee Name</td>
            <td class="label-cell">Employee ID</td>
            <td class="label-cell">Designation</td>
            <td class="label-cell">Signature</td>
        </tr>

        @if(isset($internalEmployees) && count($internalEmployees) > 0)

        @foreach($internalEmployees as $emp)

        @php
        $empData = getEmployeedata($emp->fk_employee_id);
        @endphp

        <tr>
            <td class="value-cell">
                {{ $empData->emp_name ?? '-' }}
            </td>

            <td class="value-cell">
                {{ $empData->emp_id ?? '-' }}
            </td>

            <td class="value-cell">
                {{ $empData->designation_name ?? '-' }}
            </td>

            <td class="value-cell" style="text-align:center;">
                @if($emp->signature_uploaded)
                <img src="{{ public_path('storage/'.$emp->signature_uploaded) }}"
                    style="width:100px;height:60px;">
                @else
                -
                @endif
            </td>
        </tr>

        @endforeach

        @else
        <tr>
            <td colspan="4" style="text-align:center;">No Employee Records Found</td>
        </tr>
        @endif
    </table>


    {{-- ================= OTHER EMPLOYEE DETAILS ================= --}}
    <table class="info-table">
        <tr>
            <td colspan="3" class="section-header">Other Employee Details</td>
        </tr>

        <tr>
            <td class="label-cell">Name</td>
            <td class="label-cell">Phone Number</td>
            <td class="label-cell">Remarks</td>
        </tr>

        @if(isset($otherEmployees) && count($otherEmployees) > 0)

        @foreach($otherEmployees as $other)
        <tr>
            <td class="value-cell">
                {{ $other->other_employee_name ?? '-' }}
            </td>

            <td class="value-cell">
                {{ $other->other_phone_number ?? '-' }}
            </td>

            <td class="value-cell">
                {{ $other->other_remarks ?? '-' }}
            </td>
        </tr>
        @endforeach

        @else
        <tr>
            <td colspan="3" style="text-align:center;">No Other Employee Records Found</td>
        </tr>
        @endif
    </table>

</div>
@endsection