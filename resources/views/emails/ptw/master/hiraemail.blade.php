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
                            <b>{{ __('ptw.hira_details') }}</b>
                        </td>
                    </tr>

                    <tr>
                        <td><b>{{ __('ptw.label_hira_no') }}</b></td>
                        <td colspan="3">{{ $details['id'] }}</td>
                    </tr>

                    <tr>
                        <td><b>{{ __('ptw.label_permit_type') }}</b></td>
                        <td colspan="3">
                            {{ ALL_PERMIT_DROP[$details['permit']] ?? '-' }}
                        </td>
                    </tr>

                    <tr>
                        <td><b>{{ __('ptw.label_hira_number') }}</b></td>
                        <td colspan="3">{{ $details['hira'] }}</td>
                    </tr>

                    <tr>
                        <td><b>{{ __('ptw.label_reporter_name') }}</b></td>
                        <td colspan="3">
                            {{ getUsername($details['ptw_reporter_id']) }}
                        </td>
                    </tr>

                    <tr>
                        <td><b>{{ __('ptw.label_reporter_designation') }}</b></td>
                        <td colspan="3">
                            {{ getUserdesignation($details['ptw_reporter_desg_id']) }}
                        </td>
                    </tr>

                    <tr>
                        <td><b>{{ __('ptw.label_reported_date_time') }}</b></td>
                        <td colspan="3">
                            {{ Displaydatetimeformat($details['ptw_report_datetime']) }}
                        </td>
                    </tr>

                    <tr>
                        <td><b>{{ __('ptw.project') }}</b></td>
                        <td colspan="3">
                            {{ getProjectname($details['ptw_reporter_proj_id']) }}
                        </td>
                    </tr>

                    <tr>
                        <td><b>{{ __('common.description') }}</b></td>
                        <td colspan="3">
                            {{ $details['desc'] ?? '-' }}
                        </td>
                    </tr>

                    <tr>
                        <td><b>{{ __('common.status') }}</b></td>
                        <td colspan="3">
                            @if($details['approve_status'] == 1)
                                {{ __("ptw.badge_approved") }}
                            @elseif($details['approve_status'] == 2)
                                {{ __("ptw.badge_rejected") }}
                            @else
                                {{ __("ptw.approval_pending") }}
                            @endif
                        </td>
                    </tr>

                    @if($details['approve_status'] == 1)
                    <tr>
                        <td><b>{{ __('ptw.label_approved_reason') }}</b></td>
                        <td colspan="3">
                            {{ $details['approve_desc'] ?? '-' }}
                        </td>
                    </tr>
                    @endif

                    @if($details['approve_status'] == 2)
                    <tr>
                        <td><b>{{ __('ptw.label_rejected_reason') }}</b></td>
                        <td colspan="3">
                            {{ $details['approve_desc'] ?? '-' }}
                        </td>
                    </tr>
                    @endif

                    @if(!empty($details['approve_date']))
                    <tr>
                        <td><b>{{ __('common.date') }}</b></td>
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
