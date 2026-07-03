@extends('admin.layouts.pdf-layout')
@section('title', __('training.pdf_visitor_induction'))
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
                {{ __('training.pdf_visitor_details_header') }} - {{ $visitorData->vst_uni_id ?? '-' }}
            </td>
        </tr>
    </table>

    {{-- ================= REPORTER DETAILS ================= --}}
    <table class="info-table">
        <tr>
            <td colspan="4" class="section-header">
                {{ __('training.reporter_details') }}
            </td>
        </tr>

        <tr>
            <td class="label-cell">{{ __('training.reporter') }}</td>
            <td class="value-cell">{{ getUsername($visitorData->vst_reporter_id) }}</td>

            <td class="label-cell">{{ __('training.designation') }}</td>
            <td class="value-cell">{{ getDesignationname($visitorData->vst_reporter_desg_id) }}</td>
        </tr>

        <tr>
            <td class="label-cell">{{ __('training.reported_date_time_short') }}</td>
            <td colspan="3">{{ Displaydatetimeformat($visitorData->vst_report_datetime) }}</td>
        </tr>
    </table>

    {{-- ================= OPERATING MANAGEMENT ================= --}}
    <table class="info-table">
        <tr>
            <td colspan="4" class="section-header">
                {{ __('training.operating_mgmt_details') }}
            </td>
        </tr>

        <tr>
            <td class="label-cell">{{ __('administration.comp') }}</td>
            <td class="value-cell">{{ getCompanyname($visitorData->vst_comp_id ?? '-') }}</td>

            <td class="label-cell">{{ __('common.loc') }}</td>
            <td class="value-cell">{{ getLocationname($visitorData->vst_area_id ?? '-') }}</td>
        </tr>

        <tr>
            <td class="label-cell">{{ __('common.unit') }}</td>
            <td class="value-cell">{{ getUnitname($visitorData->vst_unit_id ?? '-') }}</td>

            <td class="label-cell">{{ __('common.dept') }}</td>
            <td class="value-cell">{{ getDepartment($visitorData->vst_dept_id ?? '-') }}</td>
        </tr>
    </table>

    {{-- ================= INDUCTION DETAILS ================= --}}
    <table class="info-table">
        <tr>
            <td colspan="4" class="section-header">
                {{ __('training.induction_details') }}
            </td>
        </tr>

        <tr>
            <td class="label-cell">{{ __('training.venue_description') }}</td>
            <td class="full-value-cell" colspan="3">
                {{ $visitorData->vst_venue_desc ?? '-' }}
            </td>
        </tr>

        <tr>
            <td class="label-cell">{{ __('training.induction_description') }}</td>
            <td class="full-value-cell" colspan="3">
                {{ $visitorData->vst_induction_desc ?? '-' }}
            </td>
        </tr>

        <tr>
            <td class="label-cell">{{ __('training.conducted_by') }}</td>
            <td class="value-cell">{{ $visitorData->vst_conducted_by ?? '-' }}</td>

            <td class="label-cell">{{ __('common.start_date') }}</td>
            <td class="value-cell">
                {{ $visitorData->vst_start_date ? Displaydateformat($visitorData->vst_start_date) : '-' }}
            </td>
        </tr>

        <tr>
            <td class="label-cell">{{ __('common.end_date') }}</td>
            <td class="value-cell">
                {{ $visitorData->vst_end_date ? Displaydateformat($visitorData->vst_end_date) : '-' }}
            </td>

            <td class="label-cell">{{ __('training.start_time') }}</td>
            <td class="value-cell">{{ $visitorData->vst_start_time ?? '-' }}</td>
        </tr>

        <tr>
            <td class="label-cell">{{ __('training.end_time') }}</td>
            <td class="value-cell">{{ $visitorData->vst_end_time ?? '-' }}</td>
            <td colspan="2"></td>
        </tr>
    </table>

    {{-- ================= VISITOR DETAILS ================= --}}
    <table class="info-table">
        <tr>
            <td colspan="5" class="section-header">
                {{ __('training.pdf_visitor_details') }} ({{ count($visitorDetails) }})
            </td>
        </tr>

        <tr>
            <td class="label-cell">{{ __('training.visitor_name') }}</td>
            <td class="label-cell">{{ __('training.signature') }}</td>
            <td class="label-cell">{{ __('training.ppe') }}</td>
            <td class="label-cell">{{ __('common.status') }}</td>
            <td class="label-cell">{{ __('common.remarks') }}</td>
        </tr>

        @forelse($visitorDetails as $visitor)
        <tr>
            <td>{{ $visitor->name }}</td>

            <td>
                @if($visitor->signature_uploaded)
                <img src="{{ public_path('storage/'.$visitor->signature_uploaded) }}" width="100">
                @else
                -
                @endif
            </td>

            <td>{{ getPpe($visitor->extra_ppe) }}</td>

            <td style='padding: 7px;border: 0.5px solid;text-align:center'>
         {{ $visitor_allowance[$visitor->is_allowed] ?? '-' }}
            </td>
            <td>{{ $visitor->remarks ?? '-' }}</td>
        </tr>
        @empty
        <tr>
            <td colspan="5" style="text-align:center;">{{ __('training.pdf_no_visitors') }}</td>
        </tr>
        @endforelse
    </table>



</div>
@endsection