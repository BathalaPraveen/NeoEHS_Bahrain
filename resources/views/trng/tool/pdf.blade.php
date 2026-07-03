@extends('admin.layouts.pdf-layout')
@section('title', __('training.pdf_toolbox_title'))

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
                {{ __('training.pdf_toolbox_details_header') }} - {{ $hseData->tr_uni_id ?? '-' }}
            </td>
        </tr>
    </table>

    {{-- ================= REPORTER DETAILS ================= --}}
    <table class="info-table">
        <tr>
            <td colspan="4" class="section-header">{{ __('training.reporter_details') }}</td>
        </tr>

        <tr>
            <td class="label-cell">{{ __('training.reporter') }}</td>
            <td class="value-cell">{{ getUsername($hseData->tr_reporter_id) }}</td>

            <td class="label-cell">{{ __('training.designation') }}</td>
            <td class="value-cell">{{getDesignationname( $hseData->tr_reporter_desg_id) }}</td>
        </tr>

        <tr>
            <td class="label-cell">{{ __('training.reported_date_time_short') }}</td>
            <td colspan="3">{{ Displaydatetimeformat($hseData->tr_report_datetime) }}</td>
        </tr>
    </table>
 
    {{-- ================= OPERATING MANAGEMENT DETAILS ================= --}}
    <table class="info-table">
        <tr>
            <td colspan="4" class="section-header">{{ __('common.operating_management_details') }}</td>
        </tr>

        <tr>
            <td class="label-cell">{{ __('training.company') }}</td>
            <td class="value-cell">{{ getCompanyname($hseData->tr_comp_id ?? '-') }}</td>

            <td class="label-cell">{{ __('training.location') }}</td>
            <td class="value-cell">{{ getLocationname($hseData->tr_area_id ?? '-') }}</td>
        </tr>

        <tr>
            <td class="label-cell">{{ __('common.unit') }}</td>
            <td class="value-cell">{{ getUnitname($hseData->tr_unit_id ?? '-') }}</td>

            <td class="label-cell">{{ __('training.department') }}</td>
            <td class="value-cell">{{ getDepartment($hseData->tr_dept_id ?? '-') }}</td>
        </tr>
    </table>

    {{-- ================= MEETING DETAILS ================= --}}
    <table class="info-table">
        <tr>
            <td colspan="4" class="section-header">{{ __('training.meeting_details') }}</td>
        </tr>

        <tr>
            <td class="label-cell">{{ __('training.meeting_title') }}</td>
            <td class="value-cell">{{ $hseData->tr_title ?? '-' }}</td>

            <td class="label-cell">{{ __('training.faculty_name') }}</td>
            <td class="value-cell">{{ $hseData->tr_conducted_by ?? '-' }}</td>
        </tr>

        <tr>
            <td class="label-cell">{{ __('common.start_date') }}</td>
            <td class="value-cell">
                {{ $hseData->tr_start_date ? Displaydateformat($hseData->tr_start_date) : '-' }}
            </td>

            <td class="label-cell">{{ __('common.end_date') }}</td>
            <td class="value-cell">
                {{ $hseData->tr_end_date ? Displaydateformat($hseData->tr_end_date) : '-' }}
            </td>
        </tr>

        <tr>
            <td class="label-cell">{{ __('training.start_time') }}</td>
            <td class="value-cell">{{ $hseData->tr_start_time ?? '-' }}</td>

            <td class="label-cell">{{ __('training.end_time') }}</td>
            <td class="value-cell">{{ $hseData->tr_end_time ?? '-' }}</td>
        </tr>
    </table>

    {{-- ================= EMPLOYEE DETAILS ================= --}}
    <table class="info-table">
        <tr>
            <td colspan="4" class="section-header">{{ __('common.employee_details') }}</td>
        </tr>

        <tr>
            <td class="label-cell">{{ __('training.employee_name') }}</td>
            <td class="label-cell">{{ __('training.employee_id') }}</td>
            <td class="label-cell">{{ __('training.designation') }}</td>
            <td class="label-cell">{{ __('training.signature') }}</td>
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
            <td colspan="4" style="text-align:center;">{{ __('training.no_employee_records_found') }}</td>
        </tr>
        @endif
    </table>


    {{-- ================= OTHER EMPLOYEE DETAILS ================= --}}
    <table class="info-table">
        <tr>
            <td colspan="3" class="section-header">{{ __('training.other_employee_details') }}</td>
        </tr>

        <tr>
            <td class="label-cell">{{ __('common.name') }}</td>
            <td class="label-cell">{{ __('training.phone_number') }}</td>
            <td class="label-cell">{{ __('common.remarks') }}</td>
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
            <td colspan="3" style="text-align:center;">{{ __('training.no_other_employees_found') }}</td>
        </tr>
        @endif
    </table>

</div>
@endsection