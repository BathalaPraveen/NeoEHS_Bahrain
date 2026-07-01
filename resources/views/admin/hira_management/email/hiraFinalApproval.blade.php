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
                    <th colspan="2">{{ __("hira.hira_details") }}</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td><strong>{{ __('hira.label_hira_id') }}:</strong></td>
                    <td>{{ $details['hirarc_unique_id'] }}</td>
                </tr>
                    <tr>
                        <td><strong>{{ __('common.reporter_name') }}:</strong></td>
                        <td>{{ getUsername($details['reporter_id']) }}</td>
                    </tr>
                    <tr>
                        <td><strong>{{ __('common.reporter_dis') }}:</strong></td>
                        <td>{{ getUserdesignation($details['reporter_designation_id']) }}</td>
                    </tr>
                    <tr>
                        <td><strong>{{ __('common.date_time') }}:</strong></td>
                        <td>{{ Displaydatetimeformat($details['reported_datetime']) }}</td>
                    </tr>
                    <tr>
                        <td><strong>{{ __('common.company_name') }}:</strong></td>
                        <td>{{ getCompanyname($details['fk_company_id']) }}</td>
                    </tr>
                <tr>
                    <td><strong>{{ __('common.loc') }}:</strong></td>
                    <td>{{ getLocationname($details['fk_location_id']) ?? '' }}</td>
                </tr>
                <tr>
                    <td><strong>{{ __('common.unit_name') }}:</strong></td>
                    <td>{{ getUnitname($details['fk_unit_id']) ?? '' }}</td>
                </tr>
                <tr>
                    <td><strong>{{ __('common.dept_name') }}:</strong></td>
                    <td>{{ getDepartment($details['fk_department_id']) ?? '' }}</td>
                </tr>
                <tr>
                    <td><strong>{{ __('common.project_name') }}:</strong></td>
                    <td>{{ getProjectname($details['fk_project_id']) ?? '' }}</td>
                </tr>
                <tr>
                    <td><strong>{{ __('hira.label_verified_by') }}:</strong></td>
                    <td>{{ getUsername(($details['reported_hsse_id'])) ?? '' }}</td>
                </tr>
                <tr>
                    <td><strong>{{ __('hira.label_description_verifier') }}:</strong></td>
                    <td>{{($details['hsse_reason']) }}</td>
                </tr>

            </tbody>
        </table>
    </div>

    <hr style="border: none; border-top: 1px solid #ddd; margin: 20px 0;">

    <footer style="font-size: 14px; color: #666; text-align: center;">
        <a href="{{ admin_url($details['web_link']) }}">
            <button class="success-button">{{ __('common.view') }}</button>
        </a>
    </footer>
</body>

</html>
