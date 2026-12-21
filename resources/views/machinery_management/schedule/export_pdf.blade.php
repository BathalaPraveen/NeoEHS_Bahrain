@extends('admin.layouts.pdf-layout')
@section('title', __('machinery.schedule_report_details'))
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
                            {{ $value->schedule_un_id ?? '-' }}
                        </td>
                        <td style='padding: 7px;border: 0.5px solid'>
                            {{ $value->machine_name ?? '-' }}
                        </td>
                         <td style='padding: 7px;border: 0.5px solid'>
                            {{ getUsername($value->engineer_name )?? '-' }}
                        </td>
                        <td style='padding: 7px;border: 0.5px solid'>
                            {{ $value->maintenance_date ? Displaydateformat($value->maintenance_date) : '-' }}
                        </td>
                        <td style='padding: 7px;border: 0.5px solid'>
                            {{ $value->maintenance_type ?? '-' }}
                        </td>
                        <td style='padding: 7px;border: 0.5px solid'>
                            {{ $value->reviewed_by ?? '-' }}
                        </td>
                        <td style='padding: 7px;border: 0.5px solid'>
                            {{ $value->review_datetime ?? '-' }}
                        </td>
                        <td style='padding: 7px;border: 0.5px solid'>
                            {{ $value->verified_by ?? '-' }}
                        </td>
                        <td style='padding: 7px;border: 0.5px solid'>
                            {{ $value->verifier_datetime ?? '-' }}
                        </td>
                        <td style='padding: 7px;border: 0.5px solid'>
                            {{ $value->approved_by ?? '-' }}
                        </td>
                        <td style='padding: 7px;border: 0.5px solid'>
                            {{ $value->approve_datetime ?? '-' }}
                        </td>
                        <td style='padding: 7px;border: 0.5px solid'>
                            {{ strip_tags(getMachScheStatus($value->opertional_status)) ?? '-' }}
                        </td>
                        <td style='padding: 7px;border: 0.5px solid'>
                            {{ $value->created_at ? Displaydateformat($value->created_at) : '-' }}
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
