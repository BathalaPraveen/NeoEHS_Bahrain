@extends('emails.layouts.email')
@section('content')
<table role="presentation" border="0" cellpadding="0" cellspacing="0"
    style="border-collapse: separate; mso-table-lspace: 0pt; mso-table-rspace: 0pt; width: 100%;" width="100%">
    <tr>
        <td style="font-family: sans-serif; font-size: 14px; vertical-align: top;" valign="top">
            <p style="font-family: sans-serif; font-size: 14px; font-weight: normal; margin: 0; margin-bottom: 15px;">
            </p>
            <p style="font-family: sans-serif; font-size: 14px; font-weight: normal; margin: 0; margin-bottom: 15px;">
                <br>
            </p>
            <table role="presentation" border="1" cellpadding="0" cellspacing="0"
                style="border-collapse: separate; mso-table-lspace: 0pt; mso-table-rspace: 0pt; width: 100%;"
                width="100%">
                <tbody style="font-family:Nakheel Headline">
                    <tr>
                        <td colspan="4" align="center"
                            style="font-family: sans-serif; font-size: 14px; vertical-align: top;" valign="top">
                            <b>{{ __('safety_inspection_management.inspection_details') }}</b>
                        </td>
                    </tr>
                    <tr>
                        <td><b>{{ __('safety_inspection_management.inspection_id') }}</b></td>
                        <td colspan="3">{{ $details['ins_id'] ?? 'N/A' }}</td>
                    </tr>
                    <tr>
                        <td><b>{{ __('safety_inspection_management.reporter_name') }}</b></td>
                        <td colspan="3">{{ getUsername($details['ins_reporter_id'] ?? null) }}</td>
                    </tr>
                    <tr>
                        <td><b>{{ __('safety_inspection_management.reporters_designation') }}</b></td>
                        <td colspan="3">{{ getUserdesignation($details['ins_reporter_desg_id'] ?? null) }}</td>
                    </tr>
                    <tr>
                        <td><b>{{ __('safety_inspection_management.reported_date_time_col') }}</b></td>
                        <td colspan="3">{{ Displaydatetimeformat($details['ins_report_datetime'] ?? null) }}</td>
                    </tr>
                    <tr>
                        <td><b>{{ __('common.company_name') }}</b></td>
                        <td colspan="3">{{ getCompanyname($details['ins_comp_id'] ?? null) }}</td>
                    </tr>
                    <tr>
                        <td><b>{{ __('common.loc_name') }}</b></td>
                        <td colspan="3">{{ getLocationname($details['ins_area_id'] ?? null) }}</td>
                    </tr>
                    <tr>
                        <td><b>{{ __('common.unit_name') }}</b></td>
                        <td colspan="3">{{ getUnitname($details['ins_building_id'] ?? null) }}</td>
                    </tr>
                    <tr>
                        <td><b>{{ __('common.dept_name') }}</b></td>
                        <td colspan="3">{{ getDepartment($details['ins_dept_id'] ?? null) }}</td>
                    </tr>
                    
                </tbody>
            </table>
        </td>
    </tr>
</table>
@stop
