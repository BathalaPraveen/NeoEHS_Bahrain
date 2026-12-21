@extends('emails.layouts.email')
@section('content')
@if (!empty($details['schedule_un_id']))
    @include('emails.machinary_management._stage_table', [
        'introText' => __('machinery.schedule_approved_closed_email_subject'),
        'headingText' => __('machinery.schedule_approval_details'),
    ])
@else
<table role="presentation" border="0" cellpadding="0" cellspacing="0"
    style="border-collapse: separate; mso-table-lspace: 0pt; mso-table-rspace: 0pt; width: 100%;" width="100%">
    <tr>
        <td style="font-family: sans-serif; font-size: 14px; vertical-align: top;" valign="top">
            <p style="font-family: sans-serif; font-size: 14px; font-weight: normal; margin: 0; margin-bottom: 15px;">
            </p>
            <p style="font-family: sans-serif; font-size: 14px; font-weight: normal; margin: 0; margin-bottom: 15px;">
                <br>
            </p>
            <table role="presentation" border="1" cellpadding="0" cellspacing="0"
                style="border-collapse: separate; mso-table-lspace: 0pt; mso-table-rspace: 0pt; width: 100%;"
                width="100%">
                <tbody style="font-family:Nakheel Headline">
                    <tr>
                        <td colspan="4" align="center"
                            style="font-family: sans-serif; font-size: 14px; vertical-align: top;" valign="top">
                            <b>{{ __('machinery.schedule_approval_details') }}</b>
                        </td>
                    </tr>
                    <tr>
                        <td style="font-family: sans-serif; font-size: 14px; vertical-align: top;" valign="top">
                            <b>{{ __('machinery.approved_by') }}</b>
                        </td>
                        <td colspan="3" style="font-family: sans-serif; font-size: 14px; vertical-align: top;"
                            valign="top"> {{ $details['so_name'] ?? '' }}</td>
                    </tr>
                    <tr>
                        <td style="font-family: sans-serif; font-size: 14px; vertical-align: top;" valign="top">
                            <b>{{ __('machinery.approved_date_time') }}</b>
                        </td>
                        <td colspan="3" style="font-family: sans-serif; font-size: 14px; vertical-align: top;" valign="top"> {{
                            Displaydatetimeformat($details['datetime'] ?? null) }}</td>
                    </tr>
                    <tr>
                        <td style="font-family: sans-serif; font-size: 14px; vertical-align: top;" valign="top">
                            <b>{{ __('common.remarks') }}</b>
                        </td>
                        <td colspan="3" style="font-family: sans-serif; font-size: 14px; vertical-align: top;" valign="top"> {{
                            $details['approve_des'] ?? '' }}</td>
                    </tr>
                    <tr>
                        <td style="font-family: sans-serif; font-size: 14px; vertical-align: top;" valign="top">
                            <b>{{ __('machinery.scheduled_by') }}</b>
                        </td>
                        <td colspan="3" style="font-family: sans-serif; font-size: 14px; vertical-align: top;" valign="top"> {{
                            getUsername($details['scheduled_by'] ?? null) }}</td>
                    </tr>
                </tbody>
            </table>
        </td>
    </tr>
</table>
@endif
@stop