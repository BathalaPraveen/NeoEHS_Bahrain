<html>
<head>
    <style>
        body { font-family: Arial, sans-serif; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #ccc; padding: 8px; text-align: left; }
        .section-header { background-color: #0056A7; color: white; text-align: center; }
        .reject-header { background-color: #dc3545; color: white; text-align: center; }
        .approve-header { background-color: #28a745; color: white; text-align: center; }
        .status-badge { padding: 4px 8px; border-radius: 4px; color: #fff; font-weight: bold; }
        .status-success { background-color: #28a745; }
        .status-danger { background-color: #dc3545; }
    </style>
</head>
<body>
    <table role="presentation" border="1" cellpadding="5" cellspacing="0" width="100%">
        <tbody>
            <tr>
                <td colspan="4" class="{{ $details['status'] == 11 ? 'approve-header' : 'reject-header' }}">
                    <b>{{ $details['status'] == 11 ? __('project.project_task_verifier_mail_app') : __('project.project_task_verifier_mail_rej') }}</b>
                </td>
            </tr>
            <tr>
                <td colspan="4" class="section-header"><b>{{ __('project.task_det') }}</b></td>
            </tr>
            <tr>
                <td style="width: 25%;"><b>{{ __('project.task_id') }}</b></td>
                <td colspan="3">{{ $details['task_unique_id'] }}</td>
            </tr>
            <tr>
                <td><b>{{ __('project.task_title') }}</b></td>
                <td colspan="3">{{ $details['task_title'] }}</td>
            </tr>
            <tr>
                <td><b>{{ __('project.ass_per') }}</b></td>
                <td style="width: 25%;">{{ getUsername($details['assigned_to']) }}</td>
                <td style="width: 25%;"><b>{{ __('common.target_date') }}</b></td>
                <td style="width: 25%;">{{ Displaydateformat($details['target_date']) }}</td>
            </tr>
            <tr>
                <td><b>{{ __('common.company_name') }}</b></td>
                <td>{{ getCompanyname($details['company_id']) }}</td>
                <td><b>{{ __('common.unit_name') }}</b></td>
                <td>{{ getUnitname($details['plant_id']) }}</td>
            </tr>
            <tr>
                <td><b>{{ __('common.loc_name') }}</b></td>
                <td>{{ getLocationname($details['location_id']) }}</td>
                <td><b>{{ __('common.dept_name') }}</b></td>
                <td>{{ getDepartment($details['department']) }}</td>
            </tr>
            <tr>
                <td><b>{{ __('common.description') }}</b></td>
                <td colspan="3">{{ $details['task_description'] }}</td>
            </tr>
            <tr>
                <td colspan="4" class="section-header" style="background-color: #2c3e50;">
                    <b>{{ __('project.verifier_approval') }}</b>
                </td>
            </tr>
            <tr>
                <td><b>{{ __('common.status') }}</b></td>
                <td>
                    @if ($details['status'] == 11)
                        <span class="status-badge status-success">{{ __('common.approved') }}</span>
                    @else
                        <span class="status-badge status-danger">{{ __('common.rejected') }}</span>
                    @endif
                </td>
                <td><b>{{ __('common.app_rej_DT') }}</b></td>
                <td>{{ Displaydatetimeformat($details['action_datetime'] ?? now()) }}</td>
            </tr>
            <tr>
                <td><b>{{ __('common.app_rej_by') }}</b></td>
                <td colspan="3">{{ getUsername($details['action_by_id'] ?? $details['task_reporter_id']) }}</td>
            </tr>
            <tr>
                <td><b>{{ $details['status'] == 11 ? __('common.app_res') : __('common.rej_for_res') }}</b></td>
                <td colspan="3">{{ $details['remarks'] ?? '-' }}</td>
            </tr>
        </tbody>
    </table>
</body>
</html>
