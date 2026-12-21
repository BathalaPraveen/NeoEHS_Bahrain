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
                                <b>{{ ($details['reviewer_status'] ?? 1) == 1 ? __('incident.critical_incident_approved_by_reviewer') : __('incident.critical_incident_rejected_by_reviewer') }}</b>
                            </td>
                        </tr>
                        <tr>
                            <td style="font-family: sans-serif; font-size: 14px;"><b>{{ __('incident.incident_reporting_id') }}</b></td>
                            <td colspan="3" style="font-family: sans-serif; font-size: 14px;">
                                {{ $details['incident_notify_id'] }}</td>
                        </tr>
                        <tr>
                            <td style="font-family: sans-serif; font-size: 14px;"><b>{{ __('common.status') }}</b></td>
                            <td colspan="3" style="font-family: sans-serif; font-size: 14px;">
                                {{ ($details['reviewer_status'] ?? 1) == 1 ? __('common.approved') : __('common.rejected') }}</td>
                        </tr>
                        <tr>
                            <td style="font-family: sans-serif; font-size: 14px;"><b>{{ __('incident.reviewed_by_reviewer') }}</b></td>
                            <td colspan="3" style="font-family: sans-serif; font-size: 14px;">
                                {{ getUsername($details['reviewer_id']) }}</td>
                        </tr>
                        @if (!empty($details['reviewer_remarks']))
                            <tr>
                                <td style="font-family: sans-serif; font-size: 14px;"><b>{{ __('incident.reviewer_remarks') }}</b></td>
                                <td colspan="3" style="font-family: sans-serif; font-size: 14px;">
                                    {{ $details['reviewer_remarks'] }}</td>
                            </tr>
                        @endif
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
