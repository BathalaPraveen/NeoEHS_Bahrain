<html>

<head>
    <style>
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
            margin-bottom: 20px;
        }

        th,
        td {
            border: 1px solid #ccc;
            padding: 8px;
            text-align: left;
            vertical-align: top;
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
    </style>
</head>

<body>
    <div class="container">
        <p><strong>{{ $details['title'] }}</strong></p>
        <p><strong>Hi User,</strong></p>
        <p><strong>{{ $details['message'] }}</strong></p>

        <table>
            <thead>
                <tr>
                    <th colspan="2">Legal Register Compliances</th>
                </tr>
            </thead>
            <tbody>

                <tr>
                    <td><strong>Part:</strong></td>
                    <td>{{ $details['part'] }}</td>
                </tr>
                <tr>
                    <td><strong>Section:</strong></td>
                    <td>{{ $details['section'] }}</td>
                </tr>
                <tr>
                    <td><strong>Summary item:</strong></td>
                    <td>{{ $details['summery'] }}</td>
                </tr>
                <tr>
                    <td><strong>Application:</strong></td>
                    <td>{{ $details['department'] }}</td>
                </tr>
                <tr>
                    <td><strong>Compliance:</strong></td>
                    <td>{{ $details['compliances'] }}</td>
                </tr>

                @if ($details['compliances'] == 'No')
                    <tr>
                        <td><strong>Business Unit :</strong></td>
                        <td>{{ $details['bu'] }}</td>
                    </tr>
                    @if ($details['bu'] == 'Rapid Rail')
                        <tr>
                            <td><strong>Line:</strong></td>
                            <td>{{ $details['line_id'] ?? '-' }}</td>
                        </tr>
                        <tr>
                            <td><strong>Type:</strong></td>
                            <td>{{ $details['type_id'] ?? '-' }}</td>
                        </tr>
                        <tr>
                            <td><strong>Sub Location:</strong></td>
                            <td>{{ $details['sub_location_id'] ?? '-' }}</td>
                        </tr>
                    @else
                        @if (!empty($details['location_id']))
                            <tr>
                                <td><strong>Location:</strong></td>
                                <td>{{ $details['location_id'] }}</td>
                            </tr>
                        @endif
                    @endif


                    <tr>
                        <td><strong>Department:</strong></td>
                        <td>{{ $details['send_department'] }}</td>
                    </tr>
                    <tr>
                        <td><strong>Non Conformance:</strong></td>
                        <td>{{ $details['conformance'] }}</td>
                    </tr>
                    <tr>
                        <td><strong>Remark:</strong></td>
                        <td>{{ $details['remark'] }}</td>
                    </tr>
                    <tr>
                        <td><strong>Issued By:</strong></td>
                        <td>{{ $details['issued_by'] }}</td>
                    </tr>
                    <tr>
                        <td><strong>Issue Date:</strong></td>
                        <td>{{ $details['issue_date'] }}</td>
                    </tr>
                    <tr>
                        <td><strong>Targeted Date:</strong></td>
                        <td>{{ $details['trageted_date'] }}</td>
                    </tr>
                    <tr>
                        <td><strong>Form Status:</strong></td>
                        <td>{{ $details['form_status'] }}</td>
                    </tr>
                @endif
            </tbody>
        </table>

        <table style="width: 100%">
            <thead>
                <tr>
                    <th colspan="2">Evidence Upload</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td><strong>Evidence Files</strong></td>
                    <td>

                        @if (!empty($details['legalregisterUploads']) && count($details['legalregisterUploads']) > 0)
                            @foreach ($details['legalregisterUploads'] as $upload)
                                <a href="{{ asset('storage/uploads/legal_register/' . $upload->file_name) }}"
                                    target="_blank"
                                    class="file-link btn btn-primary">{{ $upload->file_original_name }}</a>
                            @endforeach
                        @else
                            No photos available.
                        @endif
                    </td>

                </tr>

                <tr>
                    <td><strong>Remarks:</strong></td>
                    <td>{{ $details['remarks'] }}</td>
                </tr>

            </tbody>
        </table>

        @isset($details['evaluated_remarks'])
            <table>
                <tbody>
                    <tr>
                        <th colspan="2">Evaluated Remarks</th>
                    </tr>
                    <tr>
                        <td style="width:30%"><strong>Evaluated Remarks(s):</strong></td>
                        <td style="width:70%">{{ $details['evaluated_remarks'] }}</td>
                    </tr>
                </tbody>
            </table>
        @endisset

        @isset($details['recommended_remarks'])
            <table>
                <tbody>
                    <tr>
                        <th colspan="2">Recommended Remarks</th>
                    </tr>
                    <tr>
                        <td style="width:30%"><strong>Recommended Remarks(s):</strong></td>
                        <td style="width:70%">{{ $details['recommended_remarks'] }}</td>
                    </tr>
                </tbody>
            </table>
        @endisset

        @isset($details['approval_remarks'])
            <table>
                <tbody>
                    <tr>
                        <th colspan="2">Approval Remarks</th>
                    </tr>
                    <tr>
                        <td style="width:30%"><strong>Approval Remarks(s):</strong></td>
                        <td style="width:70%">{{ $details['approval_remarks'] }}</td>
                    </tr>
                </tbody>
            </table>
        @endisset

    </div>
</body>

</html>
