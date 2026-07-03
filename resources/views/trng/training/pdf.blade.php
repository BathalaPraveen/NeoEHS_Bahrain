@extends('admin.layouts.pdf-layout')
@section('title', __('training.pdf_hse_training'))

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
                {{ __('training.pdf_training_details_header') }} - {{ $trData->tr_uni_id ?? '-' }}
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
            <td class="value-cell">{{ getUsername($trData->tr_reporter_id) }}</td>

            <td class="label-cell">{{ __('training.designation') }}</td>
            <td class="value-cell">{{getDesignationname( $trData->tr_reporter_desg_id) }}</td>
        </tr>

        <tr>
            <td class="label-cell">{{ __('training.reported_date_time_short') }}</td>
            <td colspan="3">{{ Displaydatetimeformat($trData->tr_report_datetime) }}</td>
        </tr>
    </table>

    {{-- ================= OPERATING MANAGEMENT DETAILS ================= --}}
    <table class="info-table">
        <tr>
            <td colspan="4" class="section-header">{{ __('training.operating_mgmt_details') }}</td>
        </tr>

        <tr>
            <td class="label-cell">{{ __('training.company') }}</td>
            <td class="value-cell">{{ getCompanyname($trData->tr_comp_id ?? '-') }}</td>

            <td class="label-cell">{{ __('training.location') }}</td>
            <td class="value-cell">{{ getLocationname($trData->tr_area_id ?? '-') }}</td>
        </tr>

        <tr>
            <td class="label-cell">{{ __('training.unit') }}</td>
            <td class="value-cell">{{ getUnitname($trData->tr_unit_id ?? '-') }}</td>

            <td class="label-cell">{{ __('training.department') }}</td>
            <td class="value-cell">{{ getDepartment($trData->tr_dept_id ?? '-') }}</td>
        </tr>
    </table>

    {{-- ================= INDUCTION DETAILS ================= --}}
    <table class="info-table">
        <tr>
            <td colspan="4" class="section-header">{{ __('training.training_details') }}</td>
        </tr>

        <tr>
            <td class="label-cell">{{ __('training.training_title') }}</td>
            <td class="value-cell">{{ $trData->tr_title ?? '-' }}</td>

            <td class="label-cell">{{ __('training.faculty_name') }}</td>
            <td class="value-cell">{{ $trData->tr_conducted_by ?? '-' }}</td>
        </tr>

        <tr>
            <td class="label-cell">{{ __('training.start_date') }}</td>
            <td class="value-cell">
                {{ $trData->tr_start_date ? Displaydateformat($trData->tr_start_date) : '-' }}
            </td>

            <td class="label-cell">{{ __('training.end_date') }}</td>
            <td class="value-cell">
                {{ $trData->tr_end_date ? Displaydateformat($trData->tr_end_date) : '-' }}
            </td>
        </tr>

        <tr>
            <td class="label-cell">{{ __('training.start_time') }}</td>
            <td class="value-cell">{{ $trData->tr_start_time ?? '-' }}</td>

            <td class="label-cell">{{ __('training.end_time') }}</td>
            <td class="value-cell">{{ $trData->tr_end_time ?? '-' }}</td>
        </tr>
    </table>

    {{-- ================= EMPLOYEE DETAILS ================= --}}
    <table class="info-table">
        <tr>
            <td colspan="3" class="section-header">
                {{ __('training.employee_details') }}
            </td>
        </tr>

        <tr>
            <td class="label-cell">{{ __('training.unit') }}</td>
            <td colspan="2">
                {{ !empty($viewUnits) ? implode(', ', $viewUnits) : '-' }}
            </td>
        </tr>

        <tr>
            <td class="label-cell">{{ __('training.designation') }}</td>
            <td colspan="2">
                {{ !empty($viewDesignations) ? implode(', ', $viewDesignations) : '-' }}
            </td>
        </tr>

        <tr>
            <td class="label-cell">{{ __('training.employees') }}</td>
            <td colspan="2">
                {{ !empty($viewEmployees) ? implode(', ', $viewEmployees) : '-' }}
            </td>
        </tr>
    </table>

    {{-- ================= OTHER EMPLOYEE DETAILS ================= --}}
    <table class="info-table">
        <tr>
            <td colspan="3" class="section-header">
                {{ __('training.other_employee_details') }}
            </td>
        </tr>

        <tr>
            <td class="label-cell">{{ __('common.name') }}</td>
            <td colspan="2">
                @if(isset($otherList) && $otherList->count())
                {{ $otherList->pluck('other_employee_name')->filter()->implode(', ') }}
                @else
                -
                @endif
            </td>
        </tr>

        <tr>
            <td class="label-cell">{{ __('training.phone_number') }}</td>
            <td colspan="2">
                @if(isset($otherList) && $otherList->count())
                {{ $otherList->pluck('other_phone_number')->filter()->implode(', ') }}
                @else
                -
                @endif
            </td>
        </tr>

        <tr>
            <td class="label-cell">{{ __('common.remarks') }}</td>
            <td colspan="2">
                @if(isset($otherList) && $otherList->count())
                {{ $otherList->pluck('other_remarks')->filter()->implode(', ') }}
                @else
                -
                @endif
            </td>
        </tr>
    </table>


</div>
@endsection