<html>

<head>
    <style>
        body {
            font-family: Arial, sans-serif;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th,
        td {
            border: 1px solid #ccc;
            padding: 8px;
            text-align: left;
        }
    </style>
</head>

<body>
    <table role="presentation" border="0" cellpadding="0" cellspacing="0"
        style="border-collapse: separate; width: 100%;" width="100%">
        <tr>
            <td style="font-family: sans-serif; font-size: 14px; vertical-align: top;" valign="top">
                <table role="presentation" border="1" cellpadding="5" cellspacing="0"
                    style="border-collapse: separate; width: 100%;" width="100%">
                    <tbody>
                        <tr>
                            <td colspan="4" align="center"
                                style="font-family: sans-serif; font-size: 14px; vertical-align: top;" valign="top">
                                <b>{{ __('incident.critical_incident_pending_review') }}</b>
                            </td>
                        </tr>
                        <tr>
                            <td style="font-family: sans-serif; font-size: 14px;"><b>{{ __('incident.incident_reporting_id') }}</b></td>
                            <td colspan="3" style="font-family: sans-serif; font-size: 14px;">
                                {{ $details['incident_notify_id'] }}</td>
                        </tr>
                        <tr>
                            <td style="font-family: sans-serif; font-size: 14px;"><b>{{ __('incident.incident_type') }}</b></td>
                            <td colspan="3" style="font-family: sans-serif; font-size: 14px;">{{ __('incident.critical') }}</td>
                        </tr>
                        <tr>
                            <td style="font-family: sans-serif; font-size: 14px;"><b>{{ __('incident.selected_by') }}</b></td>
                            <td colspan="3" style="font-family: sans-serif; font-size: 14px;">
                                {{ getUsername($details['selected_by']) }}</td>
                        </tr>
                        <tr>
                            <td style="font-family: sans-serif; font-size: 14px;"><b>{{ __('incident.event_reporter_name') }}</b></td>
                            <td colspan="3" style="font-family: sans-serif; font-size: 14px;">
                                {{ getUsername($details['event_reported_by']) }}</td>
                        </tr>
                        <tr>
                            <td style="font-family: sans-serif; font-size: 14px;"><b>{{ __('common.unit_name') }}</b></td>
                            <td colspan="3" style="font-family: sans-serif; font-size: 14px;">
                                {{ getUnitname($details['location_id']) }}</td>
                        </tr>
                        <tr>
                            <td style="font-family: sans-serif; font-size: 14px;"><b>{{ __('common.loc_name') }}</b></td>
                            <td colspan="3" style="font-family: sans-serif; font-size: 14px;">
                                {{ getLocationname($details['specific_location_id']) }}</td>
                        </tr>
                        <tr>
                            <td style="font-family: sans-serif; font-size: 14px;"><b>{{ __('common.dept_name') }}</b></td>
                            <td colspan="3" style="font-family: sans-serif; font-size: 14px;">
                                {{ getDepartment($details['dept_id']) }}</td>
                        </tr>
                    </tbody>
                </table>
            </td>
        </tr>
    </table>
    <br>
    <hr style="border: none; border-top: 1px solid #ddd; margin: 20px 0;">
</body>

</html>
