@extends('admin.layouts.pdf-layout')
@section('title', __('hira.hira_management_pdf'))
@section('pdf')
@php
   $hira_status =  Hira_atar_status;
@endphp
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
                    {{ $value->atar_id }}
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
                    {{  $value->responsibe_person_name }}
                </td>
                <td style='padding: 7px;border: 0.5px solid'>
                    {{ Displaydateformat($value->atar_assign_hod_date)?? '-'  }}
                </td>
                <td style='padding: 7px;border: 0.5px solid'>
                    {{ Displaydatetimeformat($value->atar_report_datetime)?? '-'  }}
                </td>
                <td style='padding: 7px;border: 0.5px solid'>
                    {{ $value->reviewed_by }}
                </td>
                <td style='padding: 7px;border: 0.5px solid'>
                    {{ $value->review_datetime }}
                </td>
                <td style='padding: 7px;border: 0.5px solid'>
                    {{ $value->verified_by }}
                </td>
                <td style='padding: 7px;border: 0.5px solid'>
                    {{ $value->verifier_datetime }}
                </td>
                <td style='padding: 7px;border: 0.5px solid'>
                    {{ $value->approved_by }}
                </td>
                <td style='padding: 7px;border: 0.5px solid'>
                    {{ $value->approve_datetime }}
                </td>
                <td style='padding: 7px;border: 0.5px solid'>
                    {{ strip_tags($hira_status[$value->atar_app_status] ?? '') ?: '-' }}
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
