@extends('admin.layouts.pdf-layout')
@section('title', 'Carbon Production PDF')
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
                            {{ $value->category }}
                        </td>
                        <td style='padding: 7px;border: 0.5px solid'>
                            {{ $value->subcategory }}
                        </td>
                        <td style='padding: 7px;border: 0.5px solid'>
                            {{ $value->subcategorydata }}
                        </td>
                        <td style='padding: 7px;border: 0.5px solid'>
                            {{ $value->country }}
                        </td>
                        <td style='padding: 7px;border: 0.5px solid'>
                            {{ $value->location }}
                        </td>
                        <td style='padding: 7px;border: 0.5px solid'>
                            {{ $value->particular }}
                        </td>
                        <td style='padding: 7px;border: 0.5px solid'>
                            {{ $value->usage_number }}
                        </td>
                        <td style='padding: 7px;border: 0.5px solid'>
                            {{ $value->ef_value }}
                        </td>
                        <td style='padding: 7px;border: 0.5px solid'>
                            {{ $value->overall_result }}
                        </td>
                        <td style='padding: 7px;border: 0.5px solid'>
                            {{ $value->month }}
                        </td>
                        <td style='padding: 7px;border: 0.5px solid'>
                            {{getUsername ($value->reported )}}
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
