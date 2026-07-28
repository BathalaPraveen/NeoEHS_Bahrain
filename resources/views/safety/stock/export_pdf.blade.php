@extends('admin.layouts.pdf-layout')
@section('title', __('safety_ppe.stock_pdf_title'))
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
                            {{ $value->company_name ?: '-' }}
                        </td>
                        <td style='padding: 7px;border: 0.5px solid'>
                            {{ $value->category ?: '-' }}
                        </td>
                        <td style='padding: 7px;border: 0.5px solid'>
                            {{ $value->subcategory ?: '-' }}
                        </td>
                        <td style='padding: 7px;border: 0.5px solid'>
                            {{ $value->equipment ?: '-' }}
                        </td>
                        <td style='padding: 7px;border: 0.5px solid'>
                            {{ $value->total_quantity ?: '-' }}
                        </td>
                        <td style='padding: 7px;border: 0.5px solid'>
                            {{ $value->purchase_date ? Displaydateformat($value->purchase_date) : '-' }}
                        </td>
                        <td style='padding: 7px;border: 0.5px solid'>
                            {{ $value->expiry_date ? Displaydateformat($value->expiry_date) : '-' }}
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
