@extends('admin.layouts.pdf-layout')
@section('title', 'ATAR PDF')
@section('pdf')
<div style="width:100%;" dir="{{ app()->getLocale() == 'ar' ? 'rtl' : 'ltr' }}">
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
                            {{ $value->inc_uni_id }}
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
                            {{getEmployeename($value->atar_assign_hod_id) }}
                        </td>
                         <td style='padding: 7px;border: 0.5px solid'>
                            {{ Displaydateformat($value->atar_final_tar_date_time) }}
                        </td>
                         <td style='padding: 7px;border: 0.5px solid'>
                            {{ Displaydatetimeformat($value->atar_report_datetime) }}
                        </td>
                        <td style='padding: 7px;border: 0.5px solid'>
                            {{ !empty($value->reviewed_by) ? $value->reviewed_by : '-' }}
                        </td>
                        <td style='padding: 7px;border: 0.5px solid'>
                            {{ !empty($value->review_datetime) ? Displaydatetimeformat($value->review_datetime) : '-' }}
                        </td>
                        <td style='padding: 7px;border: 0.5px solid'>
                            {{ !empty($value->verified_by) ? $value->verified_by : '-' }}
                        </td>
                        <td style='padding: 7px;border: 0.5px solid'>
                            {{ !empty($value->verifier_datetime) ? Displaydatetimeformat($value->verifier_datetime) : '-' }}
                        </td>
                        <td style='padding: 7px;border: 0.5px solid'>
                            {{ !empty($value->approved_by) ? $value->approved_by : '-' }}
                        </td>
                        <td style='padding: 7px;border: 0.5px solid'>
                            {{ !empty($value->approve_datetime) ? Displaydatetimeformat($value->approve_datetime) : '-' }}
                        </td>
                        <td style='padding: 7px;border: 0.5px solid'>
                            {{ strip_tags(getAtarIncStatus($value->atar_app_status)) }}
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
