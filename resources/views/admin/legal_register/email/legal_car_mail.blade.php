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
            margin-top: 20px;
        }

        th, td {
            border: 1px solid #ccc;
            padding: 8px;
            text-align: left;
        }

        th {
            background-color: #0056A7;
            color: white;
        }

        img {
            max-width: 100px;
            max-height: 100px;
            object-fit: contain;
            margin-right: 10px;
        }
    </style>
</head>

<body>
    <div class="container">
        @if (isset($details['title']))
            <p><strong>{{ $details['title'] }}</strong></p>
        @endif

        <p><strong>Hi User,</strong></p>

        @if (isset($details['message']))
            <p><strong>{{ $details['message'] }}</strong></p>
        @endif

        <table>
            <thead>
                <tr><th colspan="2">Legal CAR Information</th></tr>
            </thead>
            <tbody>
                @if (isset($details['auto_id']))
                    <tr><td style="width: 40%"><strong>Legal CAR ID:</strong></td>
                        <td style="width: 60%">{{ $details['auto_id'] }}</td></tr>
                @endif
                @if (isset($details['bu_id']))
                    <tr><td style="width: 40%"><strong>Business Unit:</strong></td>
                        <td style="width: 60%">{{ $details['bu_id'] }}</td></tr>
                @endif
                @if (!empty($details['is_rapid_rail']))
                    @if (isset($details['line_id']))
                        <tr><td style="width: 40%"><strong>Line:</strong></td>
                            <td style="width: 60%">{{ $details['line_id'] }}</td></tr>
                    @endif
                    @if (isset($details['type_id']))
                        <tr><td style="width: 40%"><strong>Type:</strong></td>
                            <td style="width: 60%">{{ $details['type_id'] }}</td></tr>
                    @endif
                    @if (isset($details['sub_location_id']))
                        <tr><td style="width: 40%"><strong>Sub Location:</strong></td>
                            <td style="width: 60%">{{ $details['sub_location_id'] }}</td></tr>
                    @endif
                @elseif(isset($details['location_id']))
                    <tr><td style="width: 40%"><strong>Location:</strong></td>
                        <td style="width: 60%">{{ $details['location_id'] }}</td></tr>
                @endif
                @if (isset($details['department_id']))
                    <tr><td style="width: 40%"><strong>Department:</strong></td>
                        <td style="width: 60%">{{ $details['department_id'] }}</td></tr>
                @endif
                @if (isset($details['legal_nonConformance_id']))
                    <tr><td style="width: 40%"><strong>Non Conformance:</strong></td>
                        <td style="width: 60%">{{ $details['legal_nonConformance_id'] }}</td></tr>
                @endif
                @if (isset($details['legal_remarks']))
                    <tr><td style="width: 40%"><strong>Legal Remark:</strong></td>
                        <td style="width: 60%">{{ $details['legal_remarks'] }}</td></tr>
                @endif
                @if (isset($details['act_issued_by']))
                    <tr><td style="width: 40%"><strong>Issued by:</strong></td>
                        <td style="width: 60%">{{ $details['act_issued_by'] }}</td></tr>
                @endif
                @if (isset($details['act_issue_date']))
                    <tr><td style="width: 40%"><strong>Issue Date:</strong></td>
                        <td style="width: 60%">{{ $details['act_issue_date'] }}</td></tr>
                @endif
                @if (isset($details['legal_targeted_date']))
                    <tr><td style="width: 40%"><strong>Targeted Date:</strong></td>
                        <td style="width: 60%">{{ $details['legal_targeted_date'] }}</td></tr>
                @endif
                @if (isset($details['legal_car_status']))
                    <tr><td style="width: 40%"><strong>Form Status:</strong></td>
                        <td style="width: 60%">{{ $details['legal_car_status'] }}</td></tr>
                @endif
            </tbody>
        </table>

        <table>
            <thead>
                <tr><th colspan="2">Assign Person Information</th></tr>
            </thead>
            <tbody>
                @if (isset($details['accept_status']))
                    <tr><td style="width: 40%"><strong>Status:</strong></td>
                        <td style="width: 60%">{{ $details['accept_status'] }}</td></tr>
                @endif
                @if (!empty($details['pic']))
                    <tr><td style="width: 40%"><strong>Assign Person:</strong>
                    </td><td style="width: 60%">{{ $details['pic'] }}</td></tr>
                @endif
                @if (isset($details['pic_targeted_date']))
                    <tr><td style="width: 40%"><strong>Target Date:</strong></td>
                        <td style="width: 60%">{{ $details['pic_targeted_date'] }}</td></tr>
                @endif
                @if (isset($details['remarks']))
                    <tr><td style="width: 40%"><strong>Remarks:</strong></td>
                        <td style="width: 60%">{{ $details['remarks'] }}</td></tr>
                @endif
                @if (!empty($details['legal_car_evidance']))
                    <tr>
                        <td style="width: 40%"><strong>Uploads:</strong></td>
                        <td style="width: 60%">
                            @foreach ($details['legal_car_evidance'] as $upload)
                                <img src="{{ asset('storage/uploads/legal_register/legal_car/evidence_upload/' . $upload->file_name) }}">
                            @endforeach
                        </td>
                    </tr>
                @endif
            </tbody>
        </table>

        @isset($details['res_action'])
            <table>
                <thead>
                    <tr><th colspan="2">Responsible Person Action</th></tr>
                </thead>
                <tbody>
                    <tr><td style="width: 40%"><strong>Res Action:</strong></td>
                        <td style="width: 60%">{{ $details['res_action'] == 1 ? 'Accepted' : 'Rejected' }}</td></tr>
                    @if (isset($details['res_action_remarks']))
                        <tr><td style="width: 40%"><strong>Res Action Remarks:</strong></td>
                            <td style="width: 60%">{{ $details['res_action_remarks'] }}</td></tr>
                    @endif
                </tbody>
            </table>
        @endisset

        @if (!empty($details['legal_car_resAction']))
            <table>
                <thead>
                    <tr><th colspan="2">Responsible Person Uploaded Files</th></tr>
                </thead>
                <tbody>
                    <tr>
                           <td><strong style="width: 40%">Uploaded Files:</strong></td>
                        <td style="width: 60%">
                            @foreach ($details['legal_car_resAction'] as $upload)
                                <img src="{{ asset('storage/uploads/legal_register/legal_car/responsible_person_upload/' . $upload->file_name) }}">
                            @endforeach
                        </td>
                    </tr>
                </tbody>
            </table>
        @endif

        @if (isset($details['res_feedback_remarks']))
            <table>
                <thead><tr><th colspan="2">Feedback Remarks</th></tr></thead>
                <tbody>
                    <tr><td style="width: 40%"><strong>Res Feedback Remarks:</strong></td>
                        <td style="width: 60%">{{ $details['res_feedback_remarks'] }}</td></tr>
                </tbody>
            </table>
        @endif

        @if (isset($details['final_remarks']))
            <table>
                <thead><tr><th colspan="2">Final Remarks</th></tr></thead>
                <tbody>
                    <tr><td style="width: 40%"><strong>Final Remarks:</strong></td>
                        <td style="width: 60%">{{ $details['final_remarks'] }}</td></tr>
                </tbody>
            </table>
        @endif
    </div>
</body>
</html>
