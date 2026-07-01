<!DOCTYPE html>
<html>

<head>
    <style>
        .buttons {
            text-align: center;
            margin-top: 20px;
        }

        .success-button {
            padding: 10px 20px;
            font-size: 16px;
            font-weight: bold;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            transition: background-color 0.3s ease, box-shadow 0.3s ease;
            background-color: #28a745;
            color: white;
            margin-right: 5px;
        }

        .success-button:hover {
            background-color: #218838;
            box-shadow: 0px 4px 6px rgba(0, 0, 0, 0.1);
        }

        body {
            font-family: Arial, sans-serif;
        }

        .container {
            width: 80%;
            margin: auto;
            border: 1px solid #ccc;
            padding: 20px;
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

        th {
            background-color: #0056A7;
            color: white;
        }
    </style>
</head>

<body>
    <div class="container">
        <table>
            <thead>
                <tr>
                    <th colspan="2">{{ __('observation.email_epc_approval') }}</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td><strong>{{ __('observation.obs_id') }}:</strong></td>
                    <td>{{ $details['obs_id'] }}</td>
                </tr>
                <tr>
                    <td><strong>{{ __('common.reporter_name') }}:</strong></td>
                    <td>{{ getUsername($details['obs_reporter_id']) }}</td>
                </tr>
                <tr>
                    <td><strong>{{ __('common.reporter_dis') }}:</strong></td>
                    <td>{{ getUserdesignation($details['obs_reporter_desg_id']) }}</td>
                </tr>
                <tr>
                    <td><strong>{{ __('common.assign_to') }}:</strong></td>
                    <td>{{ getUsername($details['obs_assigner_id']) }}</td>
                </tr>
                <tr>
                    <td><strong>{{ __('observation.reported_datetime') }}:</strong></td>
                    <td>{{ Displaydatetimeformat($details['obs_report_datetime']) }}</td>
                </tr>
                <tr>
                    <td><strong>{{ __('observation.epc') }}</strong></td>
                    <td>{{(($details['obs_epc_id']) ?? '')}}</td>
                </tr>
                <tr>
                    <td><strong>{{ __('common.company_name') }}:</strong></td>
                    <td>{{ getCompanyname($details['obs_comp_id']) }}</td>
                </tr>
                <tr>
                    <td><strong>{{ __('common.loc_name') }}:</strong></td>
                    <td>{{ getLocationname($details['obs_area_id']) ?? '' }}</td>
                </tr>
                <tr>
                    <td><strong>{{ __('common.unit_name') }}:</strong></td>
                    <td>{{ getUnitname($details['obs_building_id']) ?? '' }}</td>
                </tr>
                <tr>
                    <td><strong>{{ __('common.dept_name') }}:</strong></td>
                    <td>{{ getDepartment($details['obs_dept_id']) ?? '' }}</td>
                </tr>
                <tr>
                    <td><strong>{{ __('common.project_name') }}:</strong></td>
                    <td>{{ getProjectname($details['obs_project_id']) ?? '' }}</td>
                </tr>
                <tr>
                    <td><strong>{{ __('observation.hse_cat') }}:</strong></td>
                    <td>{{ ($details['obs_cat_id']) ?? '' }}</td>
                </tr>
                <tr>
                    <td><strong>{{ __('observation.category_type') }}:</strong></td>
                    <td>{{ ($details['obs_type_id']) ?? '' }}</td>
                </tr>
                <tr>
                    <td><strong>{{ __('observation.risk_rating') }}:</strong></td>
                    <td>{{ ($details['obs_risk_id']) ?? '' }}</td>
                </tr>
                <tr>
                    <td><strong>{{ __('observation.target_date_ca_complete') }}:</strong></td>
                    <td>{{ Displaydateformat($details['obs_final_tar_date_time']) }}</td>
                </tr>
                <tr>
                    <td><strong>{{ __('observation.desc_by_assigner') }}:</strong></td>
                    <td>{{($details['obs_assigner_desc']) }}</td>
                </tr>
                <tr>
                    <td><strong>{{ __('observation.desc_by_approver') }}:</strong></td>
                    <td> {{($details['obs_hsse_es_appr_rej_desc']) }}</td>
                </tr>
                <tr>
                    <td><strong>{{ __('observation.desc_by_final_approver') }}:</strong></td>
                    <td> {{($details['obs_hsse_appr_rej_desc']) }}</td>
                </tr>

            </tbody>
        </table>
    </div>

    <hr style="border: none; border-top: 1px solid #ddd; margin: 20px 0;">

    <footer style="font-size: 14px; color: #666; text-align: center;">
        <a href="{{ admin_url($details['web_link']) }}">
            <button class="success-button">{{ __('observation.view_btn') }}</button>
        </a>
    </footer>
</body>

</html>