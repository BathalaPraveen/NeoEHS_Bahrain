<html>
<head>
    <style>
        body { font-family: Arial, sans-serif; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #ccc; padding: 8px; text-align: left; }
    </style>
</head>
<body>
    <table role="presentation" border="0" cellpadding="0" cellspacing="0" style="border-collapse: separate; width: 100%;" width="100%">
        <tr>
            <td style="font-family: sans-serif; font-size: 14px; vertical-align: top;" valign="top">
                <table role="presentation" border="1" cellpadding="5" cellspacing="0" style="border-collapse: separate; width: 100%;" width="100%">
                    <tbody>
                        <tr>
                            <td colspan="4" align="center" style="font-family: sans-serif; font-size: 14px; vertical-align: top;" valign="top">
                                <b>{{ __('incident.atar_waiting_approver_approval') }}</b>
                            </td>
                        </tr>
                        <tr>
                            <td style="font-family: sans-serif; font-size: 14px;"><b>{{ __('incident.task_id') }}</b></td>
                            <td colspan="3" style="font-family: sans-serif; font-size: 14px;">{{ $details['atar_id'] ?? 'N/A' }}</td>
                        </tr>
                        <tr>
                            <td style="font-family: sans-serif; font-size: 14px;"><b>{{ __('incident.reporter_name') }}</b></td>
                            <td colspan="3" style="font-family: sans-serif; font-size: 14px;">{{ getUsername($details['atar_reporter_id'] ?? null) }}</td>
                        </tr>
                        <tr>
                            <td style="font-family: sans-serif; font-size: 14px;"><b>{{ __('incident.verified_by') }}</b></td>
                            <td colspan="3" style="font-family: sans-serif; font-size: 14px;">{{ getUsername($details['verified_by'] ?? ($details['fk_uh_login_id'] ?? null)) }}</td>
                        </tr>
                        <tr>
                            <td style="font-family: sans-serif; font-size: 14px;"><b>{{ __('common.remarks') }}</b></td>
                            <td colspan="3" style="font-family: sans-serif; font-size: 14px;">{{ $details['atar_verifier_remarks'] ?? '-' }}</td>
                        </tr>
                        <tr>
                            <td style="font-family: sans-serif; font-size: 14px;"><b>{{ __('common.company_name') }}</b></td>
                            <td colspan="3" style="font-family: sans-serif; font-size: 14px;">{{ getCompanyname($details['atar_com_id'] ?? null) }}</td>
                        </tr>
                        <tr>
                            <td style="font-family: sans-serif; font-size: 14px;"><b>{{ __('common.unit_name') }}</b></td>
                            <td colspan="3" style="font-family: sans-serif; font-size: 14px;">{{ getUnitname($details['atar_loc_id'] ?? null) }}</td>
                        </tr>
                        <tr>
                            <td style="font-family: sans-serif; font-size: 14px;"><b>{{ __('common.loc_name') }}</b></td>
                            <td colspan="3" style="font-family: sans-serif; font-size: 14px;">{{ getLocationname($details['atar_spec_loc_id'] ?? null) }}</td>
                        </tr>
                        <tr>
                            <td style="font-family: sans-serif; font-size: 14px;"><b>{{ __('common.dept_name') }}</b></td>
                            <td colspan="3" style="font-family: sans-serif; font-size: 14px;">{{ getDepartment($details['atar_dept_id'] ?? null) }}</td>
                        </tr>
                    </tbody>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
