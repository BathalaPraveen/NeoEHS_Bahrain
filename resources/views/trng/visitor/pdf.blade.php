@extends('admin.layouts.pdf-layout')
@section('title', 'Visitor Induction PDF')

<style>
    @page { margin-bottom: 80px; }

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

    .value-cell { width: 25%; }
    .full-value-cell { width: 75%; }
</style>

@section('pdf')
<div style="width:100%;">

{{-- ================= MAIN HEADER ================= --}}
<table style="width:100%;margin-bottom:20px;">
    <tr>
        <td class="section-header">
            VISITOR INDUCTION DETAILS - {{ $visitorData->vst_uni_id ?? '-' }}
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
        <td class="value-cell">{{ getUsername($visitorData->vst_reporter_id) }}</td>

        <td class="label-cell">Designation</td>
        <td class="value-cell">{{ getDesignationname($visitorData->vst_reporter_desg_id) }}</td>
    </tr>

    <tr>
        <td class="label-cell">Reported Date & Time</td>
        <td colspan="3">{{ Displaydatetimeformat($visitorData->vst_report_datetime) }}</td>
    </tr>
</table>

 <tbody>

{{-- ================= OPERATING MANAGEMENT ================= --}}
<table class="info-table">
    <tr>
        <td colspan="4" class="section-header">Operating Management Details</td>
    </tr>

    <tr>
        <td class="label-cell">Company</td>
        <td class="value-cell">{{ getCompanyname($visitorData->vst_comp_id ?? '-') }}</td>

        <td class="label-cell">Location</td>
        <td class="value-cell">{{ getLocationname($visitorData->vst_area_id ?? '-') }}</td>
    </tr>

    <tr>
        <td class="label-cell">Unit</td>
        <td class="value-cell">{{ getUnitname($visitorData->vst_unit_id ?? '-') }}</td>

        <td class="label-cell">Department</td>
        <td class="value-cell">{{ getDepartment($visitorData->vst_dept_id ?? '-') }}</td>
    </tr>
</table>

{{-- ================= INDUCTION DETAILS ================= --}}
<table class="info-table">
    <tr>
        <td colspan="4" class="section-header">Induction Details</td>
    </tr>

    <tr>
        <td class="label-cell">Venue Description</td>
        <td class="full-value-cell" colspan="3">
            {{ $visitorData->vst_venue_desc ?? '-' }}
        </td>
    </tr>

    <tr>
        <td class="label-cell">Induction Description</td>
        <td class="full-value-cell" colspan="3">
            {{ $visitorData->vst_induction_desc ?? '-' }}
        </td>
    </tr>

    <tr>
        <td class="label-cell">Conducted By</td>
        <td class="value-cell">{{ $visitorData->vst_conducted_by ?? '-' }}</td>

        <td class="label-cell">Start Date</td>
        <td class="value-cell">
            {{ $visitorData->vst_start_date ? Displaydateformat($visitorData->vst_start_date) : '-' }}
        </td>
    </tr>

    <tr>
        <td class="label-cell">End Date</td>
        <td class="value-cell">
            {{ $visitorData->vst_end_date ? Displaydateformat($visitorData->vst_end_date) : '-' }}
        </td>

        <td class="label-cell">Start Time</td>
        <td class="value-cell">{{ $visitorData->vst_start_time ?? '-' }}</td>
    </tr>

    <tr>
        <td class="label-cell">End Time</td>
        <td class="value-cell">{{ $visitorData->vst_end_time ?? '-' }}</td>
        <td colspan="2"></td>
    </tr>
</table>

{{-- ================= VISITOR DETAILS ================= --}}
<table class="info-table">
    <tr>
        <td colspan="5" class="section-header">
            Visitor Details ({{ count($visitorDetails) }})
        </td>
    </tr>

    <tr>
        <td class="label-cell">Visitor Name</td>
        <td class="label-cell">Signature</td>
        <td class="label-cell">PPE</td>
        <td class="label-cell">Status</td>
        <td class="label-cell">Remarks</td>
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

        <td>{{ $visitor_allowance[$visitor->is_allowed] ?? '-' }}</td>

        <td>{{ $visitor->remarks ?? '-' }}</td>
    </tr>
    @empty
    <tr>
        <td colspan="5" style="text-align:center;">No Visitors Found</td>
    </tr>
    @endforelse
</table>

</div>
@endsection
