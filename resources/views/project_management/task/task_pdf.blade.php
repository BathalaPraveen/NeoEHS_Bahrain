@extends('admin.layouts.pdf-layout')
@section('title', __('project.task_pdf_act_title'))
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
        <table style="width: 100%; border-collapse: collapse; margin-bottom: 20px;">
            <tr>
                <td class="section-header">
                    {{ $Task_data->task_unique_id ?? '' }}
                </td>
            </tr>
        </table>
        <table class="info-table">
            <tr>
                <td colspan="4" class="section-header">{{ __('project.project_basic_det') }}</td>
            </tr>
            <tr>
                <td class="label-cell">{{ __('project.project_id') }}</td>
                <td class="value-cell">{{ $Project_data->project_unique_id }}</td>
                <td class="label-cell">{{ __('common.reporter_name') }}</td>
                <td class="value-cell">{{ getUsername($Project_data->reporter_id) }}</td>
            </tr>
            <tr>
                <td class="label-cell">{{ __('common.des_name') }}</td>
                <td class="value-cell">{{ getDesignationname($Project_data->designation) }}</td>
                <td class="label-cell">{{ __('common.created_date_time') }}</td>
                <td class="value-cell">
                    {{ Displaydatetimeformat($Project_data->created_date_time) }}
                </td>
            </tr>
            <tr>
                <td class="label-cell">{{ __('common.company_name') }}</td>
                <td class="value-cell">{{ getCompanyname($Project_data->company_id) }}</td>
                <td class="label-cell">{{ __('common.loc_name') }}</td>
                <td class="value-cell">{{ getLocationname($Project_data->location_id) }}</td>
            </tr>
            <tr>
                <td class="label-cell">{{ __('common.unit_name') }}</td>
                <td class="value-cell">{{ getUnitname($Project_data->plant_id) }}</td>
                <td class="label-cell">{{ __('common.dept_name') }}</td>
                <td class="value-cell">{{ getDepartment($Project_data->department) }}</td>
            </tr>
        </table>
        <table class="info-table">
            <tr>
                <td colspan="4" class="section-header">{{ __('project.project_details') }}</td>
            </tr>
            <tr>
                <td class="label-cell">{{ __('common.dept_name') }}</td>
                <td class="value-cell">
                    {{ implode(', ', array_map(fn($id) => getDepartment($id), explode(',', $Project_data->department_groups))) }}
                </td>
                <td class="label-cell">{{ __('administration.employee_list') }}</td>
                <td class="value-cell">
                    {{ implode(', ', array_map(fn($id) => getUsername($id), explode(',', $Project_data->team_members))) }}
                </td>
            </tr>
            <tr>
                <td class="label-cell">{{ __('common.start_date') }}</td>
                <td class="value-cell">{{ Displaydateformat($Project_data->sdate) }}</td>
                <td class="label-cell">{{ __('common.end_date') }}</td>
                <td class="value-cell">{{ Displaydateformat($Project_data->edate) }}</td>
            </tr>
            <tr>
                <td class="label-cell">{{ __('project.project_description') }}</td>
                <td class="value-cell" colspan="3">
                    {!! $Project_data->project_description !!}
                </td>
            </tr>
        </table>
        <table class="info-table">
            <tr>
                <td colspan="4" class="section-header">{{ __('project.task_det') }}</td>
            </tr>
            <tr>
                <td class="label-cell">{{ __('common.assign_by') }}</td>
                <td class="value-cell">
                    {{ getUsername($Task_data->task_reporter_id) }}
                </td>
                <td class="label-cell">{{ __('common.assign_to') }}</td>
                <td class="value-cell">
                    {{ getUsername($Task_data->assigned_to) }}
                </td>
            </tr>
            <tr>
                <td class="label-cell">{{ __('project.targetdate') }}</td>
                <td class="value-cell">
                    {{ Displaydateformat($Task_data->target_date) }}
                </td>
                <td class="label-cell">{{ __('project.title') }}</td>
                <td class="value-cell">
                    {{ $Task_data->task_title }}
                </td>
            </tr>
            <tr>
                <td class="label-cell">{{ __('project.title_des') }}</td>
                <td class="value-cell" colspan="3">
                    {{ $Task_data->task_description }}
                </td>
            </tr>
        </table>
        @if ($Task_data->task_status > 1 && $log_data->count() > 0)
            <table class="info-table">
                <tr>
                    <td colspan="4" class="section-header">{{ __('common.act_log_det') }}</td>
                </tr>
            </table>
            <table class="info-table acknowledge-table">
                <thead>
                    <tr>
                        <th>{{ __('common.sno') }}</th>
                        <th>{{ __('common.act_dec') }}</th>
                        <th>{{ __('common.date_time') }}</th>
                        <th>{{ __('common.attachments') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($log_data as $index => $log)
                        @php
                            $matchingFiles = $image->where('fk_task_log_id', $log->task_log_id);
                            $rowSpan = max(1, $matchingFiles->count());
                        @endphp
                        <tr>
                            <td rowspan="{{ $rowSpan }}" class="text-center">
                                {{ $index + 1 }}
                            </td>
                            <td rowspan="{{ $rowSpan }}">
                                {{ $log->task_ca_desc }}
                            </td>
                            <td rowspan="{{ $rowSpan }}" class="text-center">
                                {{ Displaydateformat($log->task_ca_datetime) }}
                            </td>
                            @if ($matchingFiles->count() > 0)
                                @php
                                    $firstFile = $matchingFiles->first();
                                    $ext = strtolower(pathinfo($firstFile->task_file_path, PATHINFO_EXTENSION));
                                @endphp
                                <td class="text-center">
                                    @if (in_array($ext, ['jpg', 'jpeg', 'png', 'gif', 'bmp', 'webp']))
                                        <img src="{{ asset('/' . $firstFile->task_file_path) }}"
                                            style="max-width:100px;max-height:100px;">
                                    @else
                                        <a href="{{ asset('/' . $firstFile->task_file_path) }}" target="_blank">
                                            {{ __('common.view_doc') }}
                                        </a>
                                    @endif
                                </td>
                            @else
                                <td class="text-center text-muted">
                                    {{ __('common.no_att') }}
                                </td>
                            @endif
                        </tr>
                        @foreach ($matchingFiles->slice(1) as $file)
                            @php
                                $ext = strtolower(pathinfo($file->task_file_path, PATHINFO_EXTENSION));
                            @endphp
                            <tr>
                                <td class="text-center">
                                    @if (in_array($ext, ['jpg', 'jpeg', 'png', 'gif', 'bmp', 'webp']))
                                        <img src="{{ asset('/' . $file->task_file_path) }}"
                                            style="max-width:100px;max-height:100px;">
                                    @else
                                        <a href="{{ asset('/' . $file->task_file_path) }}" target="_blank">
                                            {{ __('common.view_doc') }}
                                        </a>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    @endforeach
                </tbody>
            </table>
        @endif
        @if ($final_log->count() > 0)
            <table class="info-table">
                <tr>
                    <td colspan="4" class="section-header">{{ __('common.app_loc_det') }}</td>
                </tr>
                @foreach ($final_log as $Plantdata)
                    <tr>
                        <td class="label-cell">{{ __('common.status') }}</td>
                        <td class="value-cell" colspan="3">
                            {{ $Plantdata->approval_type_id == 3 ? __('common.approved') : __('common.rejected') }}
                        </td>
                    </tr>
                    <tr>
                        <td class="label-cell">{{ __('common.app_rej_DT') }}</td>
                        <td class="value-cell">{{ Displaydatetimeformat($Plantdata->task_ca_datetime) ?? '-' }}</td>
                        <td class="label-cell">{{ __('common.app_rej_by') }}</td>
                        <td class="value-cell">{{ getUsername($Plantdata->fk_task_assigner_login_id) ?? '-' }}</td>
                    </tr>
                    <tr>
                        <td class="label-cell">{{ __('common.ca_com_by') }}</td>
                        @php
                            $caLogEntry = $log_data[$loop->index] ?? $log_data->last();
                        @endphp
                        <td class="value-cell">{{ $caLogEntry ? getUsername($caLogEntry->fk_task_assigner_login_id) : (getUsername($Task_data->assigned_to) ?? '-') }}</td>
                        <td class="label-cell">{{ $Plantdata->approval_type_id == 4 ? __('common.rej_for_res') : __('common.app_res') }}</td>
                        <td class="value-cell">{{ $Plantdata->task_ca_desc }}</td>
                    </tr>
                @endforeach
            </table>
        @endif
        @if (isset($verifier_log) && $verifier_log->count() > 0)
            <table class="info-table">
                <tr>
                    <td colspan="4" class="section-header">{{ __('project.verifier_approval') }}</td>
                </tr>
                @foreach ($verifier_log as $VLog)
                    <tr>
                        <td class="label-cell">{{ __('common.status') }}</td>
                        <td class="value-cell" colspan="3">
                            {{ $VLog->approval_type_id == 6 ? __('common.approved') : __('common.rejected') }}
                        </td>
                    </tr>
                    <tr>
                        <td class="label-cell">{{ __('common.app_rej_DT') }}</td>
                        <td class="value-cell">{{ Displaydatetimeformat($VLog->task_ca_datetime) ?? '-' }}</td>
                        <td class="label-cell">{{ __('common.app_rej_by') }}</td>
                        <td class="value-cell">{{ getUsername($VLog->fk_task_assigner_login_id) ?? '-' }}</td>
                    </tr>
                    <tr>
                        <td class="label-cell">{{ __('project.col_reviewed_by') }}</td>
                        @php
                            $revLogEntry = isset($final_log) ? ($final_log->where('approval_type_id', 3)->last() ?? $final_log->last()) : null;
                        @endphp
                        <td class="value-cell">{{ $revLogEntry ? getUsername($revLogEntry->fk_task_assigner_login_id) : '-' }}</td>
                        <td class="label-cell">{{ $VLog->approval_type_id == 5 ? __('common.rej_for_res') : __('common.app_res') }}</td>
                        <td class="value-cell">{{ $VLog->task_ca_desc }}</td>
                    </tr>
                @endforeach
            </table>
        @endif
        @if (isset($approver_log) && $approver_log->count() > 0)
            <table class="info-table">
                <tr>
                    <td colspan="4" class="section-header">{{ __('project.approver_approval') }}</td>
                </tr>
                @foreach ($approver_log as $ALog)
                    <tr>
                        <td class="label-cell">{{ __('common.status') }}</td>
                        <td class="value-cell" colspan="3">
                            {{ $ALog->approval_type_id == 8 ? __('common.approved') : __('common.rejected') }}
                        </td>
                    </tr>
                    <tr>
                        <td class="label-cell">{{ __('common.app_rej_DT') }}</td>
                        <td class="value-cell">{{ Displaydatetimeformat($ALog->task_ca_datetime) ?? '-' }}</td>
                        <td class="label-cell">{{ __('common.app_rej_by') }}</td>
                        <td class="value-cell">{{ getUsername($ALog->fk_task_assigner_login_id) ?? '-' }}</td>
                    </tr>
                    <tr>
                        <td class="label-cell">{{ __('project.col_verifier_by') }}</td>
                        @php
                            $verLogEntry = isset($verifier_log) ? ($verifier_log->where('approval_type_id', 6)->last() ?? $verifier_log->last()) : null;
                        @endphp
                        <td class="value-cell">{{ $verLogEntry ? getUsername($verLogEntry->fk_task_assigner_login_id) : '-' }}</td>
                        <td class="label-cell">{{ $ALog->approval_type_id == 7 ? __('common.rej_for_res') : __('common.app_res') }}</td>
                        <td class="value-cell">{{ $ALog->task_ca_desc }}</td>
                    </tr>
                @endforeach
            </table>
        @endif
    </div>
@endsection
