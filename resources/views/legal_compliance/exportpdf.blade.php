@extends('admin.layouts.pdf-layout')
@section('title', 'Legal Compliance PDF')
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
                            {{ $value->atar_id }}
                        </td>
                        <td style='padding: 7px;border: 0.5px solid'>
                            {{ ($value->company_name)}}
                        </td>
                        <td style='padding: 7px;border: 0.5px solid'>
                            {{ ($value->location_name)}}
                        </td>
                        <td style='padding: 7px;border: 0.5px solid'>
                            {{ ($value->unit_name) }}
                        </td>
                        <td style='padding: 7px;border: 0.5px solid'>
                            {{($value->department_name) }}
                        </td>
                        <td style='padding: 7px;border: 0.5px solid'>
                            {{($value->legal_compliance_typename) }}
                        </td>
                        <td style='padding: 7px;border: 0.5px solid'>
                            {{ $value->atar_proj_name }}
                        </td>
                        <td style='padding: 7px;border: 0.5px solid'>
                            {{ $value->reported_person_name}}
                        </td>
                        <td style='padding: 7px;border: 0.5px solid'>
                            {{ Displaydateformat($value->atar_hsse_date) }}
                        </td>
                         <td style='padding: 7px;border: 0.5px solid'>
                            {{ Displaydatetimeformat($value->atar_report_datetime)}}
                        </td>
                        <td style='padding: 7px;border: 0.5px solid'>

                            {{ strip_tags($value->status_text) }}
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




