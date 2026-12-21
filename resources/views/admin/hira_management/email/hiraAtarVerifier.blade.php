@extends('emails.layouts.email')
@section('content')
<table role="presentation" border="0" cellpadding="0" cellspacing="0"
    style="border-collapse: separate; mso-table-lspace: 0pt; mso-table-rspace: 0pt; width: 100%;" width="100%">
    <tr>
        <td style="font-family: sans-serif; font-size: 14px; vertical-align: top;" valign="top">
            <p style="font-family: sans-serif; font-size: 14px; font-weight: bold; margin: 0; margin-bottom: 15px;">
                {{ $details['atar_app_status'] == 11 ? __('hira.atar_verifier_mail_app') : __('hira.atar_verifier_mail_rej') }}
            </p>
            <table role="presentation" border="1" cellpadding="0" cellspacing="0"
                style="border-collapse: separate; mso-table-lspace: 0pt; mso-table-rspace: 0pt; width: 100%;"
                width="100%">
                <tbody style="font-family:Nakheel Headline">
                    <tr>
                        <td colspan="4" align="center" style="font-family: sans-serif; font-size: 14px; vertical-align: top;" valign="top">
                            <b>{{ __('hira.hira_atar_ca_details') }}</b>
                        </td>
                    </tr>
                    <tr>
                        <td style="font-family: sans-serif; font-size: 14px;"><b>{{ __('hira.hira_atar_id') }}</b></td>
                        <td colspan="3" style="font-family: sans-serif; font-size: 14px;">{{ $details['atar_id'] }}</td>
                    </tr>
                    <tr>
                        <td style="font-family: sans-serif; font-size: 14px;"><b>{{ __('common.reporter_name') }}</b></td>
                        <td colspan="3" style="font-family: sans-serif; font-size: 14px;">{{ getUsername($details['atar_reporter_id']) }}</td>
                    </tr>
                    <tr>
                        <td style="font-family: sans-serif; font-size: 14px;"><b>{{ __('common.assign_to') }}</b></td>
                        <td colspan="3" style="font-family: sans-serif; font-size: 14px;">{{ getUsername($details['atar_assign_unit_id']) }}</td>
                    </tr>
                    <tr>
                        <td style="font-family: sans-serif; font-size: 14px;"><b>{{ __('common.company_name') }}</b></td>
                        <td colspan="3" style="font-family: sans-serif; font-size: 14px;">{{ getCompanyname($details['atar_company_id']) }}</td>
                    </tr>
                    <tr>
                        <td style="font-family: sans-serif; font-size: 14px;"><b>{{ __('common.loc') }}</b></td>
                        <td colspan="3" style="font-family: sans-serif; font-size: 14px;">{{ getLocationname($details['atar_location_id']) }}</td>
                    </tr>
                    <tr>
                        <td style="font-family: sans-serif; font-size: 14px;"><b>{{ __('common.unit_name') }}</b></td>
                        <td colspan="3" style="font-family: sans-serif; font-size: 14px;">{{ getUnitname($details['atar_unit_id']) }}</td>
                    </tr>
                    <tr>
                        <td style="font-family: sans-serif; font-size: 14px;"><b>{{ __('common.dept_name') }}</b></td>
                        <td colspan="3" style="font-family: sans-serif; font-size: 14px;">{{ getDepartment($details['atar_department_id']) }}</td>
                    </tr>
                    <tr>
                        <td style="font-family: sans-serif; font-size: 14px;"><b>{{ $details['atar_app_status'] == 11 ? __('common.app_res') : __('common.rej_for_res') }}</b></td>
                        <td colspan="3" style="font-family: sans-serif; font-size: 14px;">{{ $details['atar_verifier_remarks'] ?? '' }}</td>
                    </tr>
                </tbody>
            </table>
        </td>
    </tr>
</table>
@stop
