@extends('admin.layouts.pdf-layout')
@section('title', __('document.assign_document_pdf'))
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
                            {{ $value->doc_assign_id }}
                        </td>
                        <td style='padding: 7px;border: 0.5px solid'>
                            {{ getCompanyname($value->doc_assign_comp_id) }}
                        </td>
                        <td style='padding: 7px;border: 0.5px solid'>
                            {{ getUnitname($value->doc_assign_plant_id) }}
                        </td>
                        <td style='padding: 7px;border: 0.5px solid'>
                            {{ getLocationname($value->doc_assign_spec_loc_id)}}
                        </td>
                        <td style='padding: 7px;border: 0.5px solid'>
                            {{getDepartment($value->doc_assign_dept_id) }}
                        </td>
                        <td style='padding: 7px;border: 0.5px solid'>
                            {{ $value->emp_name }}
                        </td>
                        <td style='padding: 7px;border: 0.5px solid'>
                            {{ Displaydatetimeformat($value->doc_assign_report_datetime) }}
                        </td>
                        <td style='padding: 7px;border: 0.5px solid'>
                           @php
                                $today = date('Y-m-d');
                            @endphp

                            @if (!empty($value->doc_assign_end_date) && strtotime($value->doc_assign_end_date) < strtotime($today) && $value->doc_assign_app_status == '1')
                                <label class="btn btn-xs btn-danger">{{ __('document.expired') }}</label>
                            @else
                                {{ strip_tags(getAssStatus($value->doc_assign_app_status)) }}
                            @endif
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