@extends('emails.layouts.email')

@section('content')
<table role="presentation" border="0" cellpadding="0" cellspacing="0"
    style="border-collapse: separate; width: 100%;" width="100%">
    <tr>
        <td style="font-family: sans-serif; font-size: 14px;">

            <table role="presentation" border="1" cellpadding="0" cellspacing="0"
                style="border-collapse: separate; width: 100%;" width="100%">
                <tbody style="font-family:Nakheel Headline">

                    <!-- HEADER -->
                    <tr>
                        <td colspan="4" align="center">
                            <b>HIRA Details</b>
                        </td>
                    </tr>

                    <tr>
                        <td><b>HIRA ID</b></td>
                        <td colspan="3">{{ $details['id'] }}</td>
                    </tr>

                    <tr>
                        <td><b>Permit Type</b></td>
                        <td colspan="3">
                            {{ ALL_PERMIT_DROP[$details['permit']] ?? '-' }}
                        </td>
                    </tr>

                    <tr>
                        <td><b>HIRA Number</b></td>
                        <td colspan="3">{{ $details['hira'] }}</td>
                    </tr>

                    <tr>
                        <td><b>Reporter Name</b></td>
                        <td colspan="3">
                            {{ getUsername($details['ptw_reporter_id']) }}
                        </td>
                    </tr>

                    <tr>
                        <td><b>Reporter Designation</b></td>
                        <td colspan="3">
                            {{ getUserdesignation($details['ptw_reporter_desg_id']) }}
                        </td>
                    </tr>

                    <tr>
                        <td><b>Reported Date & Time</b></td>
                        <td colspan="3">
                            {{ Displaydatetimeformat($details['ptw_report_datetime']) }}
                        </td>
                    </tr>

                    <tr>
                        <td><b>Project</b></td>
                        <td colspan="3">
                            {{ getProjectname($details['ptw_reporter_proj_id']) }}
                        </td>
                    </tr>

                    <tr>
                        <td><b>Description</b></td>
                        <td colspan="3">
                            {{ $details['desc'] ?? '-' }}
                        </td>
                    </tr>

                    <tr>
                        <td><b>Status</b></td>
                        <td colspan="3">
                            @if($details['approve_status'] == 1)
                                Approved
                            @elseif($details['approve_status'] == 2)
                                Rejected
                            @else
                                Pending
                            @endif
                        </td>
                    </tr>

                    @if($details['approve_status'] == 1)
                    <tr>
                        <td><b>Approved Reason</b></td>
                        <td colspan="3">
                            {{ $details['approve_desc'] ?? '-' }}
                        </td>
                    </tr>
                    @endif

                    @if($details['approve_status'] == 2)
                    <tr>
                        <td><b>Rejected Reason</b></td>
                        <td colspan="3">
                            {{ $details['approve_desc'] ?? '-' }}
                        </td>
                    </tr>
                    @endif

                    @if(!empty($details['approve_date']))
                    <tr>
                        <td><b>Approval Date</b></td>
                        <td colspan="3">
                            {{ Displaydatetimeformat($details['approve_date']) }}
                        </td>
                    </tr>
                    @endif

                </tbody>
            </table>

        </td>
    </tr>
</table>
@stop
