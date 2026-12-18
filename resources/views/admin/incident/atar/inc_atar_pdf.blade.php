@extends('admin.layouts.pdf-layout')
@section('title', 'ATAR PDF')
<style>
    @page {
        margin-bottom: 80px;
        /* Reserve space for footer */
    }

    .section-header {
        background-color: #203669;
        color: white;
        text-align: center;
        padding: 8px 0;
        font-weight: bold;
        margin-bottom: 15px;
    }

    .sub-header {
        background-color: orange;
        color: white;
        text-align: center;
        padding: 6px 0;
        font-weight: bold;
        margin-bottom: 10px;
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
        white-space: pre-wrap;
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

    .full-value-cell {
        width: 75%;
        text-align: left;
    }

    .image-gallery {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
        margin-top: 5px;
    }

    .image-container {
        width: 150px;
        height: 120px;
        border: 1px solid #ddd;
        overflow: hidden;
        display: flex;
        align-items: center !important;
        justify-content: center !important;
    }

    .status-badge {
        padding: 3px 8px;
        border-radius: 3px;
        font-size: 11px;
        font-weight: bold;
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
        {{-- Main Header --}}
        <table style="width: 100%; border-collapse: collapse; margin-bottom: 20px;">
            <tr>
                <td class="section-header">
                    {{ $AtarIncdata->atar_id ?? '' }}
                </td>
            </tr>
        </table>
        <table class="info-table">
            <tr>
                <td colspan="4" class="section-header">
                    {{ __('incident.basic_details_header') }}
                </td>
            </tr>

            <tr>
                <td class="label-cell">{{ __('incident.atar_id') }}</td>
                <td class="value-cell">{{ $AtarIncdata->atar_id }}</td>
                <td class="label-cell">{{ __('incident.reporter_name') }}</td>
                <td class="value-cell">
                    {{ getUsername($AtarIncdata->atar_reporter_id) }}
                </td>
            </tr>

            <tr>
                <td class="label-cell">{{ __('incident.reporter_designation') }}</td>
                <td class="value-cell">
                    {{ getDesignationname($AtarIncdata->atar_reporter_desig_id ?? '-') }}
                </td>
                <td class="label-cell">{{ __('incident.reported_date_time') }}</td>
                <td class="value-cell">
                    {{ Displaydatetimeformat($AtarIncdata->atar_report_datetime) }}
                </td>
            </tr>

            <tr>
                <td class="label-cell">{{ __('common.company_name') }}</td>
                <td class="value-cell">{{ getCompanyname($AtarIncdata->atar_com_id) }}</td>
                <td class="label-cell">{{ __('common.loc_name') }}</td>
                <td class="value-cell">{{ getLocationname($AtarIncdata->atar_spec_loc_id) }}</td>
            </tr>

            <tr>
                <td class="label-cell">{{ __('common.unit_name') }}</td>
                <td class="value-cell">{{ getUnitname($AtarIncdata->atar_loc_id) }}</td>
                <td class="label-cell">{{ __('common.dept_name') }}</td>
                <td class="value-cell">{{ getDepartment($AtarIncdata->atar_dept_id) }}</td>
            </tr>

            <tr>
                <td class="label-cell">{{ __('incident.item_check') }}</td>
                <td class="value-cell" colspan="3">
                    {{ strip_tags($AtarIncdata->atar_inc_desc_finding) }}
                </td>
            </tr>

            <tr>
                <td class="label-cell">{{ __('incident.finding_observation') }}</td>
                <td class="value-cell" colspan="3">
                    {{ strip_tags($AtarIncdata->atar_usee_what_reccom) }}
                </td>
            </tr>
        </table>

        @if ($esc_log_data->count() > 0)
            <table class="info-table">
                <tr>
                    <td colspan="4" class="section-header">{{ __('incident.assign_log_details') }}</td>
                </tr>

                @foreach ($esc_log_data as $item)
                    <tr>
                        <td class="label-cell">{{ __('incident.assigned_by') }}</td>
                        <td class="value-cell">
                            {{ getUsername($item->fk_atar_hsse_assigner_login_id) }}
                        </td>
                        <td class="label-cell">{{ __('common.status') }}</td>
                        <td class="value-cell">
                            @php
                                $statusLabels = [
                                    3 => __('incident.accept'),
                                    4 => __('incident.accept'),
                                    5 => __('incident.accept'),
                                    6 => __('incident.accept'),
                                    7 => __('incident.accept'),
                                    10 => __('incident.accept'),
                                    11 => __('incident.accept'),
                                    12 => __('incident.accept'),
                                    9 => __('incident.close'),
                                    2 => __('incident.irrelevant'),
                                ];
                            @endphp
                            {{ $statusLabels[$AtarIncdata->atar_app_status] ?? __('incident.na') }}
                        </td>
                    </tr>

                    @if ($AtarIncdata->atar_app_status != 2 && $AtarIncdata->atar_app_status != 9)
                        <tr>
                            <td class="label-cell">{{ __('incident.dept_head') }}</td>
                            <td class="value-cell">
                                {{ getUsername($item->fk_new_assign_hod_id) }}
                            </td>
                            <td class="label-cell">{{ __('incident.target_date') }}</td>
                            <td class="value-cell">
                                {{ Displaydateformat($item->fk_atar_new_target_date) }}
                            </td>
                        </tr>
                    @endif
                @endforeach
            </table>
        @endif

        @if ($actiontaken_log_data->count() > 0)
            <table class="info-table">
    <tr>
        <td colspan="4" class="section-header">
            {{ __('incident.action_log_details') }}
        </td>
    </tr>

    @foreach ($actiontaken_log_data as $index => $log)
        @php
            $matchingFiles = $image->where('fk_atar_main_id', $log->ca_log_id);
        @endphp

        <tr>
            <td class="label-cell">{{ __('common.sno') }}</td>
            <td class="value-cell">{{ $index + 1 }}</td>

            <td class="label-cell">{{ __('incident.date_time_slash') }}</td>
            <td class="value-cell">
                {{ Displaydateformat($log->fk_atar_ca_datetime) }}
            </td>
        </tr>

        <tr>
            <td class="label-cell">{{ __('incident.action_description') }}</td>
            <td class="value-cell" colspan="3">
                {{ $log->fk_atar_ca_desc }}
            </td>
        </tr>

        <tr>
            <td class="label-cell">{{ __('incident.attachments') }}</td>
            <td class="value-cell" colspan="3">
                @if ($matchingFiles->count() > 0)
                    @foreach ($matchingFiles as $file)
                        @php
                            $ext = strtolower(pathinfo($file->atar_file_path, PATHINFO_EXTENSION));
                        @endphp

                        @if (in_array($ext, ['jpg','jpeg','png','gif','bmp','webp']))
                            <img src="{{ asset('/'.$file->atar_file_path) }}"
                                 style="max-width:100px;max-height:100px;border:1px solid #ccc;padding:2px;margin-right:5px;margin-bottom:5px;">
                        @else
                            <a href="{{ asset('/'.$file->atar_file_path) }}" target="_blank">
                                {{ __('incident.view_document') }}
                            </a><br>
                        @endif
                    @endforeach
                @else
                    -
                @endif
            </td>
        </tr>

    @endforeach
</table>

        @endif

        @php
            $caCompletedUser = (isset($actiontaken_log_data) && $actiontaken_log_data->isNotEmpty())
                ? (getUsername($actiontaken_log_data->last()->fk_emp_id ?? $actiontaken_log_data->last()->created_by ?? null) ?: '-')
                : '-';
        @endphp

        @if (isset($reviewer_log_data) && $reviewer_log_data->isNotEmpty())
            <table class="info-table">
                <tr>
                    <td colspan="4" class="section-header">{{ __('incident.reviewer_approval') }}</td>
                </tr>
                @foreach ($reviewer_log_data as $revLog)
                    <tr>
                        <td class="label-cell">{{ __('common.status') }}</td>
                        <td class="value-cell">{{ $revLog->approval_type_id == 6 ? __('incident.approved') : __('incident.rejected') }}</td>
                        <td class="label-cell">{{ __('incident.date_time_amp') }}</td>
                        <td class="value-cell">{{ Displaydatetimeformat($revLog->fk_uh_datetime) }}</td>
                    </tr>
                    <tr>
                        <td class="label-cell">{{ __('incident.approved_rejected_by') }}</td>
                        <td class="value-cell">{{ getUsername($revLog->fk_uh_login_id) ?: '-' }}</td>
                        <td class="label-cell">{{ __('incident.ca_completed_by') }}</td>
                        <td class="value-cell">{{ $caCompletedUser }}</td>
                    </tr>
                    <tr>
                        <td class="label-cell">{{ __('common.remarks') }}</td>
                        <td class="value-cell" colspan="3">{{ $revLog->approval_type_id == 6 ? ($revLog->fk_uh_app_desc ?? '-') : ($revLog->fk_uh_rej_desc ?? $revLog->fk_uh_app_desc ?? '-') }}</td>
                    </tr>
                @endforeach
            </table>
        @endif

        @if (isset($verifier_log_data) && $verifier_log_data->isNotEmpty())
            <table class="info-table">
                <tr>
                    <td colspan="4" class="section-header">{{ __('incident.verifier_approval') }}</td>
                </tr>
                @foreach ($verifier_log_data as $verLog)
                    <tr>
                        <td class="label-cell">{{ __('common.status') }}</td>
                        <td class="value-cell">{{ $verLog->approval_type_id == 11 ? __('incident.approved') : __('incident.rejected') }}</td>
                        <td class="label-cell">{{ __('incident.date_time_amp') }}</td>
                        <td class="value-cell">{{ Displaydatetimeformat($verLog->fk_uh_datetime) }}</td>
                    </tr>
                    <tr>
                        <td class="label-cell">{{ __('incident.approved_rejected_by') }}</td>
                        <td class="value-cell">{{ getUsername($verLog->fk_uh_login_id) ?: '-' }}</td>
                        <td class="label-cell">{{ __('common.remarks') }}</td>
                        <td class="value-cell">{{ $verLog->approval_type_id == 11 ? ($verLog->fk_uh_app_desc ?? '-') : ($verLog->fk_uh_rej_desc ?? $verLog->fk_uh_app_desc ?? '-') }}</td>
                    </tr>
                @endforeach
            </table>
        @endif

        @if (isset($approver_log_data) && $approver_log_data->isNotEmpty())
            <table class="info-table">
                <tr>
                    <td colspan="4" class="section-header">{{ __('incident.approver_approval') }}</td>
                </tr>
                @foreach ($approver_log_data as $appLog)
                    <tr>
                        <td class="label-cell">{{ __('common.status') }}</td>
                        <td class="value-cell">{{ $appLog->approval_type_id == 3 ? __('incident.approved') : __('incident.rejected') }}</td>
                        <td class="label-cell">{{ __('incident.date_time_amp') }}</td>
                        <td class="value-cell">{{ Displaydatetimeformat($appLog->fk_uh_datetime) }}</td>
                    </tr>
                    <tr>
                        <td class="label-cell">{{ __('incident.approved_rejected_by') }}</td>
                        <td class="value-cell">{{ getUsername($appLog->fk_uh_login_id) ?: '-' }}</td>
                        <td class="label-cell">{{ __('common.remarks') }}</td>
                        <td class="value-cell">{{ $appLog->approval_type_id == 3 ? ($appLog->fk_uh_app_desc ?? '-') : ($appLog->fk_uh_rej_desc ?? $appLog->fk_uh_app_desc ?? '-') }}</td>
                    </tr>
                @endforeach
            </table>
        @endif

    </div>
@endsection
