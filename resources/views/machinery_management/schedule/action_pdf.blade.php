@extends('admin.layouts.pdf-layout')
@section('title', __('machinery.schedule_details'))
<style>
    @page {
        margin-bottom: 80px;
    }
    .section-header {
        background-color: #203669;
        color: white;
        text-align: center;
        padding: 8px 0;
        font-weight: bold;
        margin-bottom: 15px;
    }
    .info-table {
        width: 100%;
        border-collapse: collapse;
        margin-bottom: 20px;
    }
    .info-table td {
        border: 1px solid black;
        padding: 8px;
        vertical-align: top;
        word-wrap: break-word;
        word-break: break-word;
    }
    .label-cell {
        width: 25%;
        background-color: #f2f2f2;
        font-weight: bold;
        text-align: left;
    }
    .value-cell {
        width: 25%;
        text-align: left;
    }
    .status-approved {
        color: green;
        font-weight: bold;
    }
    .status-rejected {
        color: red;
        font-weight: bold;
    }
</style>

@section('pdf')
    <div style="width:100%;" dir="{{ app()->getLocale() == 'ar' ? 'rtl' : 'ltr' }}">
        {{-- Header --}}
        <table style="width: 100%; border-collapse: collapse; margin-bottom: 20px;">
            <tr>
                <td class="section-header">
                    {{ __('machinery.schedule_details') }} - {{ $listScheduledata->schedule_un_id ?? '-' }}
                </td>
            </tr>
        </table>

        {{-- Schedule Details --}}
        <table class="info-table">
            <tr>
                <td colspan="4" class="section-header">{{ __('machinery.schedule_details') }}</td>
            </tr>
            <tr>
                <td class="label-cell">{{ __('machinery.schedule_id') }}</td>
                <td class="value-cell">{{ $listScheduledata->schedule_un_id ?? '-' }}</td>
                <td class="label-cell">{{ __('machinery.machine_name') }}</td>
                <td class="value-cell">{{ getMachinename($listScheduledata->machine_name) ?: '-' }}</td>
            </tr>
            <tr>
                <td class="label-cell">{{ __('machinery.maintenance_type') }}</td>
                <td class="value-cell">{{ getMachinetype($listScheduledata->maintenance_type) ?: '-' }}</td>
                <td class="label-cell">{{ __('machinery.maintenance_date') }}</td>
                <td class="value-cell">{{ $listScheduledata->maintenance_date ? Displaydateformat($listScheduledata->maintenance_date) : '-' }}</td>
            </tr>
            <tr>
                <td class="label-cell">{{ __('machinery.engineer_name') }}</td>
                <td class="value-cell">{{ getUsername($listScheduledata->engineer_name) ?: '-' }}</td>
                <td class="label-cell">{{ __('machinery.scheduled_by') }}</td>
                <td class="value-cell">{{ getUsername($listScheduledata->reported_by) ?: '-' }}</td>
            </tr>
            <tr>
                <td class="label-cell">{{ __('machinery.alert_before') }}</td>
                <td class="value-cell">{{ $listScheduledata->alert_before ?: '-' }}</td>
                <td class="label-cell">{{ __('machinery.alert_before_type') }}</td>
                <td class="value-cell">{{ $warrantyTypes[$listScheduledata->alert_before_type] ?? '-' }}</td>
            </tr>
            <tr>
                <td class="label-cell">{{ __('machinery.alert_interval') }}</td>
                <td class="value-cell">{{ $listScheduledata->alert_interval ?: '-' }}</td>
                <td class="label-cell">{{ __('machinery.alert_interval_type') }}</td>
                <td class="value-cell">{{ $warrantyTypes[$listScheduledata->alert_interval_type] ?? '-' }}</td>
            </tr>
            <tr>
                <td class="label-cell">{{ __('machinery.alert_format') }}</td>
                <td class="value-cell">{{ $AlertFormate[$listScheduledata->alert_format] ?? '-' }}</td>
                <td class="label-cell">{{ __('common.status') }}</td>
                <td class="value-cell">{{ strip_tags(getMachScheStatus($listScheduledata->opertional_status)) ?: '-' }}</td>
            </tr>
            <tr>
                <td class="label-cell">{{ __('common.description') }}</td>
                <td class="value-cell" colspan="3">{{ trim(preg_replace('/\s+/', ' ', html_entity_decode(strip_tags($listScheduledata->schedule_desc ?? '')))) ?: '-' }}</td>
            </tr>
        </table>

        {{-- Spare Parts Details --}}
        @if (!empty($ScheduleReportdata) && (int) $listScheduledata->opertional_status >= MACH_SCHE_STATUS['WAITING_REVIEWER'])
            <table class="info-table">
                <tr>
                    <td colspan="4" class="section-header">{{ __('machinery.spare_parts_details') }}</td>
                </tr>
                <tr>
                    <td class="label-cell">{{ __('machinery.spare_part') }}</td>
                    <td class="value-cell">{{ getSparePart($ScheduleReportdata->spare_part) ?: '-' }}</td>
                    <td class="label-cell">{{ __('common.status') }}</td>
                    <td class="value-cell">{{ strip_tags(getMachScheStatus($listScheduledata->opertional_status)) ?: '-' }}</td>
                </tr>
                <tr>
                    <td class="label-cell">{{ __('machinery.engineer_name') }}</td>
                    <td class="value-cell" colspan="3">{{ getUsername($ScheduleReportdata->reported_by) ?: '-' }}</td>
                </tr>
                <tr>
                    <td class="label-cell">{{ __('common.description') }}</td>
                    <td class="value-cell" colspan="3">{{ trim(preg_replace('/\s+/', ' ', html_entity_decode(strip_tags($ScheduleReportdata->description ?? '')))) ?: '-' }}</td>
                </tr>
            </table>
        @endif

        @php
            $rLogs = $reviewerLogs ?? collect();
            $vLogs = $verifierLogs ?? collect();
            $aLogs = $approverLogs ?? collect();
        @endphp

        {{-- Level 1: Reviewer Approval Log --}}
        @if ($rLogs->isNotEmpty())
            <table class="info-table">
                <tr>
                    <td colspan="4" class="section-header">{{ __('machinery.reviewer_log_details') }}</td>
                </tr>
                @foreach ($rLogs as $rLog)
                    @php
                        $isRevAppr = ((int) $rLog->approval_type_id === MACH_SCHE_LOG_TYPE['REVIEWER_APPROVED']);
                        $reason = $rLog->fk_uh_app_desc ?: ($rLog->fk_uh_rej_desc ?? '');
                    @endphp
                    <tr>
                        <td class="label-cell">{{ __('common.status') }}</td>
                        <td class="value-cell">
                            <span class="{{ $isRevAppr ? 'status-approved' : 'status-rejected' }}">
                                {{ $isRevAppr ? __('machinery.reviewed') : __('common.rejected') }}
                            </span>
                        </td>
                        <td class="label-cell">{{ __('machinery.rev_rej_DT') }}</td>
                        <td class="value-cell">{{ Displaydatetimeformat($rLog->fk_uh_datetime ?? $rLog->created_at) }}</td>
                    </tr>
                    <tr>
                        <td class="label-cell">{{ __('machinery.rev_rej_by') }}</td>
                        <td class="value-cell">{{ getUsername($rLog->fk_uh_login_id) ?? '-' }} ({{ getUserRoleName($rLog->fk_uh_login_id) }})</td>
                        <td class="label-cell">{{ __('machinery.reviewer_designation') }}</td>
                        <td class="value-cell">{{ getDesignationname($rLog->fk_uh_des_id) ?: '-' }}</td>
                    </tr>
                    @if (!$isRevAppr)
                        <tr>
                            <td class="label-cell">{{ __('common.rej_for_res') }}</td>
                            <td class="value-cell" colspan="3">{{ $reason ?: '-' }}</td>
                        </tr>
                    @elseif (!empty($reason))
                        <tr>
                            <td class="label-cell">{{ __('machinery.rev_res') }}</td>
                            <td class="value-cell" colspan="3">{{ $reason }}</td>
                        </tr>
                    @endif
                @endforeach
            </table>
        @endif

        {{-- Level 2: Verifier Approval Log --}}
        @if ($vLogs->isNotEmpty())
            <table class="info-table">
                <tr>
                    <td colspan="4" class="section-header">{{ __('machinery.verifier_log_details') }}</td>
                </tr>
                @foreach ($vLogs as $vLog)
                    @php
                        $isVerAppr = ((int) $vLog->approval_type_id === MACH_SCHE_LOG_TYPE['VERIFIER_APPROVED']);
                        $revApprovedLog = $rLogs->where('approval_type_id', MACH_SCHE_LOG_TYPE['REVIEWER_APPROVED'])->last();
                        $revByName = $revApprovedLog ? getUsername($revApprovedLog->fk_uh_login_id) : '-';
                        $reason = $vLog->fk_uh_app_desc ?: ($vLog->fk_uh_rej_desc ?? '');
                    @endphp
                    <tr>
                        <td class="label-cell">{{ __('common.status') }}</td>
                        <td class="value-cell">
                            <span class="{{ $isVerAppr ? 'status-approved' : 'status-rejected' }}">
                                {{ $isVerAppr ? __('machinery.verified') : __('common.rejected') }}
                            </span>
                        </td>
                        <td class="label-cell">{{ __('machinery.ver_rej_DT') }}</td>
                        <td class="value-cell">{{ Displaydatetimeformat($vLog->fk_uh_datetime ?? $vLog->created_at) }}</td>
                    </tr>
                    <tr>
                        <td class="label-cell">{{ __('machinery.ver_rej_by') }}</td>
                        <td class="value-cell">{{ getUsername($vLog->fk_uh_login_id) ?? '-' }} ({{ getUserRoleName($vLog->fk_uh_login_id) }})</td>
                        <td class="label-cell">{{ __('machinery.reviewed_by') }}</td>
                        <td class="value-cell">{{ $revByName }}</td>
                    </tr>
                    @if (!$isVerAppr)
                        <tr>
                            <td class="label-cell">{{ __('common.rej_for_res') }}</td>
                            <td class="value-cell" colspan="3">{{ $reason ?: '-' }}</td>
                        </tr>
                    @elseif (!empty($reason))
                        <tr>
                            <td class="label-cell">{{ __('machinery.ver_res') }}</td>
                            <td class="value-cell" colspan="3">{{ $reason }}</td>
                        </tr>
                    @endif
                @endforeach
            </table>
        @endif

        {{-- Level 3: Approver Approval Log --}}
        @if ($aLogs->isNotEmpty())
            <table class="info-table">
                <tr>
                    <td colspan="4" class="section-header">{{ __('machinery.approver_log_details') }}</td>
                </tr>
                @foreach ($aLogs as $aLog)
                    @php
                        $isApproverAppr = ((int) $aLog->approval_type_id === MACH_SCHE_LOG_TYPE['APPROVER_APPROVED']);
                        $verApprovedLog = $vLogs->where('approval_type_id', MACH_SCHE_LOG_TYPE['VERIFIER_APPROVED'])->last();
                        $verByName = $verApprovedLog ? getUsername($verApprovedLog->fk_uh_login_id) : '-';
                        $reason = $aLog->fk_uh_app_desc ?: ($aLog->fk_uh_rej_desc ?? '');
                    @endphp
                    <tr>
                        <td class="label-cell">{{ __('common.status') }}</td>
                        <td class="value-cell">
                            <span class="{{ $isApproverAppr ? 'status-approved' : 'status-rejected' }}">
                                {{ $isApproverAppr ? __('common.approved') : __('common.rejected') }}
                            </span>
                        </td>
                        <td class="label-cell">{{ __('common.app_rej_DT') }}</td>
                        <td class="value-cell">{{ Displaydatetimeformat($aLog->fk_uh_datetime ?? $aLog->created_at) }}</td>
                    </tr>
                    <tr>
                        <td class="label-cell">{{ __('common.app_rej_by') }}</td>
                        <td class="value-cell">{{ getUsername($aLog->fk_uh_login_id) ?? '-' }} ({{ getUserRoleName($aLog->fk_uh_login_id) }})</td>
                        <td class="label-cell">{{ __('machinery.verified_by') }}</td>
                        <td class="value-cell">{{ $verByName }}</td>
                    </tr>
                    @if (!$isApproverAppr)
                        <tr>
                            <td class="label-cell">{{ __('common.rej_for_res') }}</td>
                            <td class="value-cell" colspan="3">{{ $reason ?: '-' }}</td>
                        </tr>
                    @elseif (!empty($reason))
                        <tr>
                            <td class="label-cell">{{ __('common.app_res') }}</td>
                            <td class="value-cell" colspan="3">{{ $reason }}</td>
                        </tr>
                    @endif
                @endforeach
            </table>
        @endif
    </div>
@endsection
