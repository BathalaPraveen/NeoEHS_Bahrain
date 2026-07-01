@extends('admin.layouts.pdf-layout')
@section('title', __('observation.bbs_pdf'))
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
                    {{ $value->obs_id }}
                </td>
                <td style='padding: 7px;border: 0.5px solid'>
                    {{ getCompanyname($value->obs_comp_id) }}
                </td>
                <td style='padding: 7px;border: 0.5px solid'>
                    {{ getLocationname($value->obs_area_id)}}
                </td>
                <td style='padding: 7px;border: 0.5px solid'>
                    {{ getUnitname($value->obs_building_id) }}
                </td>
                <td style='padding: 7px;border: 0.5px solid'>
                    {{getDepartment($value->obs_dept_id) }}
                </td>
                <td style='padding: 7px;border: 0.5px solid'>
                    {{getProjectname($value->obs_project_id)}}
                </td>
                <td style='padding: 7px;border: 0.5px solid'>
                    {{$value->hse_cat ?? '-' }}
                </td>
                <td style='padding: 7px;border: 0.5px solid'>
                    {{ $value->hse_type ?? '-' }}
                </td>
                <td style='padding: 7px;border: 0.5px solid'>
                    @php
                    $status = $value->obs_risk_id == 1 ? 'Low' : ($value->obs_risk_id == 2 ? 'Medium' :
                    ($value->obs_risk_id == 3 ? '' : '-'));
                    @endphp
                    {{ $status }}
                </td>
                <td style='padding: 7px;border: 0.5px solid'>
                    {{ Displaydatetimeformat($value->obs_report_datetime) }}
                </td>
                <td style='padding: 7px;border: 0.5px solid'>
                    {{ Displaydateformat($value->created_at) }}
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