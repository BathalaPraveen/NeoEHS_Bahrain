@extends('admin.layouts.pdf-layout')
@section('title', __('policy.policy_pdf'))
@section('pdf')
    <div style="width:100%;"  dir="{{ app()->getLocale() == 'ar' ? 'rtl' : 'ltr' }}">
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
                            {{ $value->unique_id ?? '-' }}
                        </td>
                        <td style='padding: 7px;border: 0.5px solid'>
                            {{ $value->policy_name ?? '-' }}
                        </td>
                         <td style='padding: 7px;border: 0.5px solid'>
                            {{ $value->policy_type ?? '-' }}
                        </td>
                        <td style='padding: 7px;border: 0.5px solid'>
                            {{ $value->company_name ?? '-' }}
                        </td>
                        <td style='padding: 7px;border: 0.5px solid'>
                            {{ $value->location_name ?? '-' }}
                        </td>
                        <td style='padding: 7px;border: 0.5px solid'>
                            {{ $value->unit_name ?? '-' }}
                        </td>
                        <td style='padding: 7px;border: 0.5px solid'>
                            {{ $value->department_name ?? '-' }}
                        </td>
                         <td style='padding: 7px;border: 0.5px solid'>
                            {{ strip_tags($value->status_text) ?? '-' }}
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
