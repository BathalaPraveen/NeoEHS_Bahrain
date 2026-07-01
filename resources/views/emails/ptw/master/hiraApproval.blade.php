@extends('emails.layouts.email')

@section('content')

@php
    $id = $details["ptw_reporter_id"];
    $empCollection = getemployeesuserid(is_array($id) ? $id : [$id]);
    $emp = $empCollection->first();   

@endphp

<table role="presentation" width="100%" cellspacing="0" cellpadding="0">
    <tr>
        <td style="font-family:sans-serif;font-size:14px;">

            <table border="1" width="100%" cellspacing="0" cellpadding="5">
                <tbody>
                    <tr>
                        <td colspan="4" align="center"><b>{{ __('ptw.section_approver_approval') }}</b></td>
                    </tr>

                    <tr>
                        <td><b>{{ __('ptw.label_hira_no') }}</b></td>
                        <td colspan="3">{{ $details["id"] }}</td>
                    </tr>

                    <tr>
                        <td><b>{{ __('ptw.label_reporter_name') }}</b></td>
                        <td colspan="3">
                            {{ getUsername($details["ptw_reporter_id"]) }}
                        </td>
                    </tr>

                    <tr>
                        <td><b>{{ __('ptw.label_reporter_designation') }}</b></td>
                        <td colspan="3">
                            {{ getUserdesignation($details["ptw_reporter_desg_id"]) }}
                        </td>
                    </tr>

                    <tr>
                        <td><b>{{ __('ptw.label_reported_date_time') }}</b></td>
                        <td colspan="3">
                            {{ Displaydatetimeformat($details["ptw_report_datetime"]) }}
                        </td>
                    </tr>

                    <tr>
                        <td><b>{{ __('common.loc') }}</b></td>
                        <td colspan="3">
                            {{ $emp ? getLocationName($emp->location) : '-' }}
                        </td>
                    </tr>

                    <tr>
                        <td><b>{{ __('ptw.project') }}</b></td>
                        <td colspan="3">
                            {{ $emp ? getProjectname($emp->project) : '-' }}
                        </td>
                    </tr>

                </tbody>
            </table>

        </td>
    </tr>
</table>

@stop
