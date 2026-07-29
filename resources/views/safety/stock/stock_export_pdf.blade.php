@extends('admin.layouts.pdf-layout')
@section('title', __('safety_ppe.stock_report_title'))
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
                            {{ $value->supplier_un_id ?: '-' }}
                        </td>
                        <td style='padding: 7px;border: 0.5px solid'>
                            {{ $value->mas_company_name ?: '-' }}
                        </td>
                        <td style='padding: 7px;border: 0.5px solid'>
                            {{ $value->location_name ?: '-' }}
                        </td>
                        <td style='padding: 7px;border: 0.5px solid'>
                            {{ $value->unit_name ?: '-' }}
                        </td>
                        <td style='padding: 7px;border: 0.5px solid'>
                            {{ $value->department_name ?: '-' }}
                        </td>
                        <td style='padding: 7px;border: 0.5px solid'>
                            {{ $value->company_name ?: '-' }}
                        </td>
                        <td style='padding: 7px;border: 0.5px solid'>
                            {{ $value->email_id ?: '-' }}
                        </td>
                        <td style='padding: 7px;border: 0.5px solid'>
                            {{ $value->phone_number ?: '-' }}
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
