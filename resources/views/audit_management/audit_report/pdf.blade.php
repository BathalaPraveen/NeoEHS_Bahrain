@extends('admin.layouts.pdf-layout')
@section('title', __('audit.audit_report_pdf'))
@section('pdf')
    <div style="width:100%;">
        <table class="table" style="width:100%;border: 0.5px solid;">
            <thead>
                <tr style="background-color: #f2f2f2;">
                    @foreach ($header as $key => $value)
                        <td style='padding: 7px;border: 0.5px solid;font-weight:bold;text-align:center;'>
                            {{ $value }}
                        </td>
                    @endforeach
                </tr>
            </thead>
            <tbody>
                @php
                    $i = 1;
                @endphp
                @foreach ($content as $key => $value)
                  <tr>
                <td style='padding: 7px;border: 0.5px solid;text-align:center'>
                    {{ $i }}
                </td>
                <td style='padding: 7px;border: 0.5px solid'>
                    {{ $value->audit_plan_id }}
                </td>
                <td style='padding: 7px;border: 0.5px solid'>
                    {{ 'AUDIT-REF-' . str_pad($value->audit_plan_auto_id, 5, '0', STR_PAD_LEFT)}}
                </td>
               <td style='padding: 7px;border: 0.5px solid'>
                    {{ $value->company_name }}
                </td>
                <td style='padding: 7px;border: 0.5px solid'>
                    {{ $value->location_name }}
                </td>
                <td style='padding: 7px;border: 0.5px solid'>
                    {{ $value->unit_name }}
                </td>
                <td style='padding: 7px;border: 0.5px solid'>
                    {{ $value->department_name }}
                </td>
                <td style='padding: 7px;border: 0.5px solid'>
                    {{ Displaydateformat($value->start_date) }}
                </td>
                <td style='padding: 7px;border: 0.5px solid'>
                    {{ Displaydateformat($value->end_date) }}
                </td>
                @foreach (['reviewed_by', 'review_datetime', 'verified_by', 'verifier_datetime', 'approved_by', 'approve_datetime'] as $stageCol)
                    <td style='padding: 7px;border: 0.5px solid'>{{ $value->{$stageCol} }}</td>
                @endforeach
                <td style='padding: 7px;border: 0.5px solid'>
                    {{strip_tags( $value->status_text) }}
                </td>
            </tr>
                    @php
                        $i++;
                    @endphp
                @endforeach
            </tbody>
        </table>
        <br>
    </div>
@stop
