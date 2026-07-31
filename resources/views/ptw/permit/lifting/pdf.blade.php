@extends('admin.layouts.pdf-layout')
@section('title', __('ptw.lifting_permit_list_pdf'))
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
                            {{ $value->ptw_unique_id }}
                        </td>
                        <td style='padding: 7px;border: 0.5px solid'>
                            {{ $value->project_name }}
                        </td>
                        <td style='padding: 7px;border: 0.5px solid'>
                            {{ $value->applied_by }}
                        </td>
                        <td style='padding: 7px;border: 0.5px solid'>
                            {{ Displaydatetimeformat($value->ptw_report_datetime) }}
                        </td>
                        <td style='padding: 7px;border: 0.5px solid'>
                            {{ $value->reviewed_by }}
                        </td>
                        <td style='padding: 7px;border: 0.5px solid'>
                            {{ $value->ptw_review_datetime }}
                        </td>
                        <td style='padding: 7px;border: 0.5px solid'>
                            {{ $value->approved_by }}
                        </td>
                        <td style='padding: 7px;border: 0.5px solid'>
                            {{ Displaydatetimeformat($value->ptw_approve_datetime) }}
                        </td>
                        <td style='padding: 7px;border: 0.5px solid'>
                            {{ strip_tags($PTW_STATUS[$value->ptw_app_status]) }}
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
