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
                        <td><b>{{ __('safety_inspection_management.inspection_atar_id') }}</b></td>
                        <td colspan="3">{{ $details['insp_atar_uni_id'] ?? 'N/A' }}</td>
                    </tr>
                    <tr>
                        <td><b>{{ __('safety_inspection_management.reporter_name') }}</b></td>
                        <td colspan="3">{{ getUsername($details['insp_reporter_id'] ?? null) }}</td>
                    </tr>
                    <tr>
                        <td><b>{{ __('safety_inspection_management.reporters_designation') }}</b></td>
                        <td colspan="3">{{ getUserdesignation($details['insp_reporter_desg_id'] ?? null) }}</td>
                    </tr>
                    <tr>
                        <td><b>{{ __('safety_inspection_management.reported_date_time_col') }}</b></td>
                        <td colspan="3">{{ Displaydatetimeformat($details['insp_report_datetime'] ?? null) }}</td>
                    </tr>
                    <tr>
                        <td><b>{{ __('common.company_name') }}</b></td>
                        <td colspan="3">{{ getCompanyname($details['insp_comp_id'] ?? null) }}</td>
                    </tr>
                    <tr>
                        <td><b>{{ __('common.loc_name') }}</b></td>
                        <td colspan="3">{{ getLocationname($details['insp_area_id'] ?? null) }}</td>
                    </tr>
                    <tr>
                        <td><b>{{ __('common.unit_name') }}</b></td>
                        <td colspan="3">{{ getUnitname($details['insp_building_id'] ?? null) }}</td>
                    </tr>
                    <tr>
                        <td><b>{{ __('common.dept_name') }}</b></td>
                        <td colspan="3">{{ getDepartment($details['insp_dept_id'] ?? null) }}</td>
                    </tr>
                    <tr>
                        <td><b>{{ __('safety_inspection_management.category') }}</b></td>
                        <td colspan="3">{{ $details['fk_item_cat_id'] ?? 'N/A' }}</td>
                    </tr>
                </tbody>
            </table>
        </td>
    </tr>
</table>
@stop
