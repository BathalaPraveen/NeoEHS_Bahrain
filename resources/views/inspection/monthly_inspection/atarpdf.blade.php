@extends('admin.layouts.pdf-layout')
@section('title', __('safety_inspection_management.inspection_atar_pdf'))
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
                            {{ $value->insp_atar_uni_id }}
                        </td>
                        <td style='padding: 7px;border: 0.5px solid'>
                            {{ getCompanyname($value->insp_comp_id) }}
                        </td>
                        <td style='padding: 7px;border: 0.5px solid'>
                            {{ getLocationname($value->insp_area_id)}}
                        </td>
                        <td style='padding: 7px;border: 0.5px solid'>
                            {{ getUnitname($value->insp_building_id) }}
                        </td>
                        <td style='padding: 7px;border: 0.5px solid'>
                            {{ getDepartment($value->insp_dept_id) }}
                        </td>
                        <td style='padding: 7px;border: 0.5px solid'>
                            {{ getProject($value->insp_project_id) }}
                        </td>
                        <td style='padding: 7px;border: 0.5px solid'>
                            {{ $value->category }}
                        </td>
                        <td style='padding: 7px;border: 0.5px solid'>
                       {{ strip_tags(getInsRiskLevel(($value->insp_supervisor_risk_id))) ?? '-' }}

                        </td>
                        <td style='padding: 7px;border: 0.5px solid'>
                            {{ Displaydatetimeformat($value->insp_report_datetime) }}
                        </td>
                        <td style='padding: 7px;border: 0.5px solid'>
                            {{ $value->reviewed_by }}
                        </td>
                        <td style='padding: 7px;border: 0.5px solid'>
                            {{ $value->review_datetime }}
                        </td>
                        <td style='padding: 7px;border: 0.5px solid'>
                            {{ $value->verified_by }}
                        </td>
                        <td style='padding: 7px;border: 0.5px solid'>
                            {{ $value->verifier_datetime }}
                        </td>
                        <td style='padding: 7px;border: 0.5px solid'>
                            {{ $value->approved_by }}
                        </td>
                        <td style='padding: 7px;border: 0.5px solid'>
                            {{ $value->approve_datetime }}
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
