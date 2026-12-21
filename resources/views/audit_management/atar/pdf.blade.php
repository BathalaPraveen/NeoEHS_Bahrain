@extends('admin.layouts.pdf-layout')
@section('title', __('audit.atar_pdf'))
@section('pdf')
    <div style="width:100%;">
        <table class="table" style="width:100%;border: 0.5px solid;">
            <thead>
                <tr style="background-color: #f2f2f2;">
                    @foreach ($header as $key => $value)
                        <td style='padding: 7px;border: 0.5px solid;font-weight:bold;text-align:center;'>
                            {{ $value }}
                        </td>
                    @endforeach
                </tr>
            </thead>
            <tbody>
                @php
            $i = 1;
            @endphp
            @foreach ($content as $key => $value)
                @php
                    if ($value->nc_type == 0) {
                        $text = "<span data-id='" . encryptId($value->nc_id) . "' data-type='1'>" . __('audit.critical') . "</span>";
                    } elseif ($value->nc_type == 1) {
                        $text = "<span data-id='" . encryptId($value->nc_id) . "' data-type='0'>" . __('audit.major') . "</span>";
                    } elseif ($value->nc_type == 2) {
                        $text = "<span data-id='" . encryptId($value->nc_id) . "' data-type='0'>" . __('audit.minor') . "</span>";
                    } else {
                        $text = '';
                    }
                @endphp
            <tr>
                <td style='padding: 7px;border: 0.5px solid;text-align:center'>
                    {{ $i }}
                </td>
                <td style='padding: 7px;border: 0.5px solid'>
                    {{ $value->ca_reference_no }}
                </td>
                <td style='padding: 7px;border: 0.5px solid'>
                    {{ $value->audit_id }}
                </td>
                <td style='padding: 7px;border: 0.5px solid'>
                    {{ getUsername($value->action_by) }}
                </td>
                <td style='padding: 7px;border: 0.5px solid'>
                    {{ $value->company_name }}
                </td>
                <td style='padding: 7px;border: 0.5px solid'>
                    {{ $value->location_name }}
                </td>
                <td style='padding: 7px;border: 0.5px solid'>
                    {{ $value->unit_name }}
                </td>
                <td style='padding: 7px;border: 0.5px solid'>
                    {{ strip_tags($text) }}
                </td>
                <td style='padding: 7px;border: 0.5px solid'>
                    {{ Displaydateformat($value->target_date) }}
                </td>
                <td style='padding: 7px;border: 0.5px solid'>
                    {{ Displaydatetimeformat($value->created_at) }}
                </td>
                @foreach (['reviewed_by', 'review_datetime', 'verified_by', 'verifier_datetime', 'approved_by', 'approve_datetime'] as $stageCol)
                    <td style='padding: 7px;border: 0.5px solid'>{{ $value->{$stageCol} }}</td>
                @endforeach
                <td style='padding: 7px;border: 0.5px solid'>
                    {{ strip_tags(getAuditAtarStatus($value->audit_app_status)) }}
                </td>
            </tr>
            @php
            $i++;
            @endphp
            @endforeach
            </tbody>
        </table>
        <br>
    </div>
@stop
