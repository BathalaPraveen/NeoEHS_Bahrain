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
                    <th colspan="2">Reviewer Approval Details</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td><strong>Hira ID:</strong></td>
                    <td><?php echo e($details['hirarc_unique_id']); ?></td>
                </tr>
                    <tr>
                        <td><strong>Reporter Name:</strong></td>
                        <td><?php echo e(getUsername($details['reporter_id'])); ?></td>
                    </tr>
                    <tr>
                        <td><strong>Reporter Designation:</strong></td>
                        <td><?php echo e(getUserdesignation($details['reporter_designation_id'])); ?></td>
                    </tr>
                    <tr>
                        <td><strong>Reported Date & Time:</strong></td>
                        <td><?php echo e(Displaydatetimeformat($details['reported_datetime'])); ?></td>
                    </tr>
                    <tr>
                        <td><strong>Company:</strong></td>
                        <td><?php echo e(getCompanyname($details['fk_company_id'])); ?></td>
                    </tr>
                <tr>
                    <td><strong>Location:</strong></td>
                    <td><?php echo e(getLocationname($details['fk_location_id']) ?? ''); ?></td>
                </tr>
                <tr>
                    <td><strong>Unit:</strong></td>
                    <td><?php echo e(getUnitname($details['fk_unit_id']) ?? ''); ?></td>
                </tr>
                <tr>
                    <td><strong>Department:</strong></td>
                    <td><?php echo e(getDepartment($details['fk_department_id']) ?? ''); ?></td>
                </tr>
                <tr>
                    <td><strong>Project:</strong></td>
                    <td><?php echo e(getProjectname($details['fk_project_id']) ?? ''); ?></td>
                </tr>
                <tr>
                    <td><strong>Verified By:</strong></td>
                    <td><?php echo e(getUsername(($details['reported_hsse_id'])) ?? ''); ?></td>
                </tr>
                <tr>
                    <td><strong>Description entered by Verifier:</strong></td>
                    <td><?php echo e(($details['hsse_reason'])); ?></td>
                </tr>

            </tbody>
        </table>
    </div>

    <hr style="border: none; border-top: 1px solid #ddd; margin: 20px 0;">

    <footer style="font-size: 14px; color: #666; text-align: center;">
        <a href="<?php echo e(admin_url($details['web_link'])); ?>">
            <button class="success-button">View</button>
        </a>
    </footer>
</body>

</html>
<?php /**PATH C:\xampp8.2\htdocs\NeoEHS_Laravel_Complete_Pack\resources\views\admin\hira_management\email\hiraFinalApproval.blade.php ENDPATH**/ ?>