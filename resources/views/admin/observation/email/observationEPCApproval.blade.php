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
                    <th colspan="2">EPC E&S Manager Approval Details</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td><strong>Observation ID:</strong></td>
                    <td>{{ $details['obs_id'] }}</td>
                </tr>
                <tr>
                    <td><strong>Reporter Name:</strong></td>
                    <td>{{ getUsername($details['obs_reporter_id']) }}</td>
                </tr>
                <tr>
                    <td><strong>Reporter Designation:</strong></td>
                    <td>{{ getUserdesignation($details['obs_reporter_desg_id']) }}</td>
                </tr>
                <tr>
                    <td><strong>Assigned To:</strong></td>
                    <td>{{ getUsername($details['obs_assigner_id']) }}</td>
                </tr>
                <tr>
                    <td><strong>Reported Date & Time:</strong></td>
                    <td>{{ Displaydatetimeformat($details['obs_report_datetime']) }}</td>
                </tr>
                <tr>
                    <td><strong>EPC</strong></td>
                    <td>{{(($details['obs_epc_id']) ?? '')}}</td>
                </tr>
                <tr>
                    <td><strong>Company:</strong></td>
                    <td>{{ getCompanyname($details['obs_comp_id']) }}</td>
                </tr>
                <tr>
                    <td><strong>Location:</strong></td>
                    <td>{{ getLocationname($details['obs_area_id']) ?? '' }}</td>
                </tr>
                <tr>
                    <td><strong>Unit:</strong></td>
                    <td>{{ getUnitname($details['obs_building_id']) ?? '' }}</td>
                </tr>
                <tr>
                    <td><strong>Department:</strong></td>
                    <td>{{ getDepartment($details['obs_dept_id']) ?? '' }}</td>
                </tr>
                <tr>
                    <td><strong>Project:</strong></td>
                    <td>{{ getProjectname($details['obs_project_id']) ?? '' }}</td>
                </tr>
                <tr>
                    <td><strong>HSE Category:</strong></td>
                    <td>{{ ($details['obs_cat_id']) ?? '' }}</td>
                </tr>
                <tr>
                    <td><strong>Category Type:</strong></td>
                    <td>{{ ($details['obs_type_id']) ?? '' }}</td>
                </tr>
                <tr>
                    <td><strong>Risk Rating:</strong></td>
                    <td>{{ ($details['obs_risk_id']) ?? '' }}</td>
                </tr>
                <tr>
                    <td><strong>Target Date to complete CA:</strong></td>
                    <td>{{ Displaydateformat($details['obs_final_tar_date_time']) }}</td>
                </tr>
                <tr>
                    <td><strong>Description entered by Assigner:</strong></td>
                    <td>{{($details['obs_assigner_desc']) }}</td>
                </tr>
                <tr>
                    <td><strong>Description entered by Approver:</strong></td>
                    <td> {{($details['obs_hsse_es_appr_rej_desc']) }}</td>
                </tr>
                <tr>
                    <td><strong>Description entered by  Final Approver:</strong></td>
                    <td> {{($details['obs_hsse_appr_rej_desc']) }}</td>
                </tr>

            </tbody>
        </table>
    </div>

    <hr style="border: none; border-top: 1px solid #ddd; margin: 20px 0;">

    <footer style="font-size: 14px; color: #666; text-align: center;">
        <a href="{{ admin_url($details['web_link']) }}">
            <button class="success-button">View</button>
        </a>
    </footer>
</body>

</html>