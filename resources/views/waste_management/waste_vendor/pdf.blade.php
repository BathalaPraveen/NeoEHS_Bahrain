@extends('admin.layouts.pdf-layout')
@section('title', __('waste_management.waste_subcategory_pdf_title'))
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
                            {{ $value->vendor_un_id }}
                        </td>
                       <td style='padding: 7px;border: 0.5px solid'>
                        {{ ($value->company_name) }}
                        </td>
                        <td style='padding: 7px;border: 0.5px solid'>
                            {{ ($value->location_name)}}
                        </td>
                        <td style='padding: 7px;border: 0.5px solid'>
                            {{ ($value->unit_name) }}
                        <td style='padding: 7px;border: 0.5px solid'>
                            {{($value->department_name) }}
                        </td>
                        <td style='padding: 7px;border: 0.5px solid'>
                            {{$value->vendor_name }}
                        </td>
                         <td style='padding: 7px;border: 0.5px solid'>
                            {{$value->category_name }}
                        </td>
                        <td style='padding: 7px;border: 0.5px solid'>
                            {{ $value->vendor_contact_person }}
                        </td>
                        <td style='padding: 7px;border: 0.5px solid'>
                            {{ $value->vendor_tel_num; }}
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
