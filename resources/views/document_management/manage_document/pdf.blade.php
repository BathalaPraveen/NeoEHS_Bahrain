@extends('admin.layouts.pdf-layout')
@section('title', __('document.manage_document_report_pdf'))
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
                            {{ $value->document_id }}
                        </td>
                        <td style='padding: 7px;border: 0.5px solid'>
                            {{ $value->doc_document_type }}
                        </td>
                        <td style='padding: 7px;border: 0.5px solid'>
                            {{ $value->document_doc_name}}
                        </td>
                        <td style='padding: 7px;border: 0.5px solid'>
                            {{ $value->emp_name }}
                        </td>
                        <td style='padding: 7px;border: 0.5px solid'>
                            {{ Displaydatetimeformat($value->document_report_datetime) }}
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
                            {{ strip_tags(getDocStatus($value->document_appr_status)) }}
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