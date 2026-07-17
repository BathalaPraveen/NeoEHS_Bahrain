@extends('admin.layouts.pdf-layout')
@section('title', __('waste_management.waste_management_report_pdf'))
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
                            {{ $value->disposal_report_id }}
                        </td>
                        <td style='padding: 7px;border: 0.5px solid'>
                            {{ ($value->cat_name) }}
                        </td>
                        <td style='padding: 7px;border: 0.5px solid'>
                            {{ ($value->subcat_name)}}
                        </td>
                        <td style='padding: 7px;border: 0.5px solid'>
                            {{($value->waste_type_name) }}
                        </td>
                        <td style='padding: 7px;border: 0.5px solid'>
                            {{($value->disposal_report_quantity) }}
                        </td>
                        <td style='padding: 7px;border: 0.5px solid'>
                            {{($value->vendor_name) }}
                        </td>

                        <td style='padding: 7px;border: 0.5px solid'>
                            {{ Displaydateformat($value->disposal_report_disposed_date); }}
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
