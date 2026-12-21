@extends('admin.layouts.pdf-layout')
@section('title', __('safety_inspection_management.inspection_atar_pdf'))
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

    .image-grid {
        width: 100%;
        border-collapse: collapse;
    }

    .evidence-img {
        width: 160px;
        height: 120px;
        object-fit: contain;
        border: 1px solid #999;
        padding: 3px;
    }

    .image-table {
        width: 100%;
        border-collapse: collapse;
    }

    .image-cell {
        width: 33%;
        padding: 6px;
        text-align: center;
        vertical-align: top;
        page-break-inside: avoid;
    }

    .pdf-image {
        width: 160px;
        height: 120px;
        object-fit: contain;
        border: 1px solid #999;
        padding: 4px;
        background: #fff;
    }
</style>
@section('pdf')
    <div  style="width:100%;" dir="{{ app()->getLocale() == 'ar' ? 'rtl' : 'ltr' }}">
        <table style="width: 100%; border-collapse: collapse; margin-bottom: 20px;">
            <tr>
                <td class="section-header">
                    {{ $insAtarData->insp_atar_uni_id ?? '' }}
                </td>
            </tr>
        </table>

        <table class="info-table">
            <tr>
                <td colspan="6" class="section-header">{{ __('safety_inspection_management.basic_details') }}</td>
            </tr>

            <tr>
                <td class="label">{{ __('safety_inspection_management.atar_id_label') }}</td>
                <td class="colon">:</td>
                <td class="value">{{ $insAtarData->insp_atar_uni_id }}</td>

                <td class="label">{{ __('safety_inspection_management.reporter_name') }}</td>
                <td class="colon">:</td>
                <td class="value">{{ getUsername($insAtarData->insp_reporter_id) }}</td>
            </tr>

            <tr>
                <td class="label">{{ __('safety_inspection_management.reporters_designation') }}</td>
                <td class="colon">:</td>
                <td class="value">{{ getDesignationname($insAtarData->insp_reporter_desg_id) }}</td>

                <td class="label">{{ __('safety_inspection_management.reported_date_time') }}</td>
                <td class="colon">:</td>
                <td class="value">{{ Displaydatetimeformat($insAtarData->insp_report_datetime) }}</td>
            </tr>

            <tr>
                <td class="label">{{ __('safety_inspection_management.select_company') }}</td>
                <td class="colon">:</td>
                <td class="value">
                    {{ isset($insAtarData->insp_comp_id) ? getCompanyname($insAtarData->insp_comp_id) : '-' }}
                </td>

                <td class="label">{{ __('safety_inspection_management.select_location') }}</td>
                <td class="colon">:</td>
                <td class="value">
                    {{ isset($insAtarData->insp_area_id) ? getLocationname($insAtarData->insp_area_id) : '-' }}
                </td>
            </tr>

            <tr>
                <td class="label">{{ __('safety_inspection_management.select_unit') }}</td>
                <td class="colon">:</td>
                <td class="value">
                    {{ isset($insAtarData->insp_building_id) ? getUnitname($insAtarData->insp_building_id) : '-' }}
                </td>

                <td class="label">{{ __('safety_inspection_management.select_department') }}</td>
                <td class="colon">:</td>
                <td class="value">
                    {{ isset($insAtarData->insp_dept_id) ? getDepartment($insAtarData->insp_dept_id) : '-' }}
                </td>
            </tr>

            <tr>
                <td class="label">{{ __('safety_inspection_management.project') }}</td>
                <td class="colon">:</td>
                <td class="value">
                    {{ isset($insAtarData->insp_project_id) ? getProject($insAtarData->insp_project_id) : '-' }}
                </td>

                <td class="label">{{ __('safety_inspection_management.category') }}</td>
                <td class="colon">:</td>
                <td class="value">{{ $inspectioncat }}</td>
            </tr>

            <tr>
                <td class="label">{{ __('safety_inspection_management.date_of_inspection') }}</td>
                <td class="colon">:</td>
                <td class="value">{{ Displaydateformat($insAtarData->insp_date) }}</td>

                <td class="label">{{ __('safety_inspection_management.risk_rating') }}</td>
                <td class="colon">:</td>
                <td class="value">{{ $risk_rating }}</td>
            </tr>
        </table>

        <table class="info-table">
            <tr>
                <td colspan="6" class="section-header">{{ __('safety_inspection_management.inspection_details') }}</td>
            </tr>

            <tr>
                <td class="label">{{ __('safety_inspection_management.items_to_be_checked') }}</td>
                <td class="colon">:</td>
                <td colspan="4" class="value">
                    {{ $sub_category_data_name }}
                </td>
            </tr>

            <tr>
                <td class="label">{{ __('safety_inspection_management.outcome') }}</td>
                <td class="colon">:</td>
                <td colspan="4" class="value">
                    {{ $insAtarData->insp_item_condition != '' ? $item_condition[$insAtarData->insp_item_condition] ?? '-' : '-' }}
                </td>
            </tr>

            <tr>
                <td class="label">{{ __('safety_inspection_management.description') }}</td>
                <td class="colon">:</td>
                <td colspan="4" class="value">
                    {{ $insAtarData->insp_desc ?? '-' }}
                </td>
            </tr>

            @if (!empty($evidenceimg))
                <tr>
                    <td class="label">{{ __('safety_inspection_management.evidence_images') }}</td>
                    <td class="colon">:</td>
                    <td colspan="4" class="value">

                        <table class="image-grid">
                            <tr>
                                @foreach ($evidenceimg as $attachmnt)
                                    @php
                                        $filepath = $attachmnt->insp_file_path ?? '';
                                        $fileFullpath = url($filepath);
                                    @endphp

                                    <td class="image-cell">
                                        <img src="{{ $fileFullpath }}" class="evidence-img">
                                    </td>

                                    @if ($loop->iteration % 3 == 0)
                                        </tr><tr>
                                    @endif
                                @endforeach
                            </tr>
                        </table>

                    </td>
                </tr>
            @endif

        </table>

        @if ($insAtarData->insp_app_status >= 2)

            <table class="info-table">
                <tr>
                    <td colspan="6" class="section-header">
                        {{ __('safety_inspection_management.assign_reassign_log') }}
                    </td>
                </tr>

                <tr>
                    <td colspan="6" class="sub-header">
                        {{ __('safety_inspection_management.assign_details') }}
                    </td>
                </tr>

                @foreach ($obslogstatus as $esclog)
                    <tr>
                        <td class="label">{{ __('safety_inspection_management.assign_by') }}</td>
                        <td class="colon">:</td>
                        <td class="value">
                            {{ getUsername($esclog->fk_insp_supervisor_login_id) }}
                        </td>

                        <td class="label">{{ __('safety_inspection_management.assigned_persons_role') }}</td>
                        <td class="colon">:</td>
                        <td class="value">
                            {{ getUserRoleName($esclog->fk_insp_supervisor_login_id) }}
                        </td>
                    </tr>

                    <tr>
                        <td class="label">{{ __('safety_inspection_management.assigned_persons_designation') }}</td>
                        <td class="colon">:</td>
                        <td class="value">
                            {{ getDesignationname($esclog->fk_insp_supervisor_des_id) }}
                        </td>

                        <td class="label">{{ __('safety_inspection_management.assigned_date_time') }}</td>
                        <td class="colon">:</td>
                        <td class="value">
                            {{ Displaydatetimeformat($esclog->created_at) }}
                        </td>
                    </tr>

                    <tr>
                        <td class="label">{{ __('safety_inspection_management.assign_to') }}</td>
                        <td class="colon">:</td>
                        <td class="value">
                            {{ getEmployeename($esclog->fk_new_assigner_id) }}
                        </td>

                        <td class="label">{{ __('safety_inspection_management.target_date_for_ca') }}</td>
                        <td class="colon">:</td>
                        <td class="value">
                            {{ Displaydateformat($esclog->fk_insp_new_target_date) }}
                        </td>
                    </tr>

                    <tr>
                        <td class="label">{{ __('safety_inspection_management.reason_for_assign') }}</td>
                        <td class="colon">:</td>
                        <td colspan="4" class="value">
                            {{ strip_tags($esclog->fk_insp_supervisor_desc) }}
                        </td>
                    </tr>
                @endforeach
            </table>

        @endif


        @if ($insAtarData->insp_app_status >= 5 || $insAtarData->insp_app_status == 3)
            @if ($obscastatus->isNotEmpty())

                <table class="info-table">
                    <tr>
                        <td colspan="6" class="section-header">
                            {{ __('safety_inspection_management.action_taken_log') }}
                        </td>
                    </tr>
                </table>

                @foreach ($obscastatus as $status)
                    <table class="info-table" style="margin-top: 8px;">
                        <tbody>

                            <tr>
                                <td class="label">{{ __('safety_inspection_management.assignee_name') }}</td>
                                <td class="colon">:</td>
                                <td class="value">
                                    {{ getUsername($status->fk_insp_assigner_login_id) }}
                                </td>

                                <td class="label">{{ __('safety_inspection_management.assignee_role') }}</td>
                                <td class="colon">:</td>
                                <td class="value">
                                    {{ getUserRoleName($status->fk_insp_assigner_login_id) }}
                                </td>
                            </tr>

                            <tr>
                                <td class="label">{{ __('safety_inspection_management.assignee_designation') }}</td>
                                <td class="colon">:</td>
                                <td class="value">
                                    {{ getDesignationname($status->fk_insp_assigner_des_id) }}
                                </td>

                                <td class="label">{{ __('safety_inspection_management.submitted_date') }}</td>
                                <td class="colon">:</td>
                                <td class="value">
                                    {{ Displaydateformat($status->fk_insp_ca_datetime) }}
                                </td>
                            </tr>

                            <tr>
                                <td class="label">{{ __('safety_inspection_management.description_by_assignee') }}</td>
                                <td class="colon">:</td>
                                <td colspan="4" class="value">
                                    {{ $status->fk_insp_ca_desc }}
                                </td>
                            </tr>

                            <tr>
                                <td class="label">{{ __('safety_inspection_management.uploaded_images') }}</td>
                                <td class="colon">:</td>
                                <td colspan="4" class="value">

                                    @php
                                        $filteredActionImages = $actionimage->where('fk_ca_log_id', $status->ca_log_id);
                                    @endphp

                                    @if ($filteredActionImages->isNotEmpty())
                                        <table class="image-table">
                                            <tr>
                                                @foreach ($filteredActionImages as $actimg)
                                                    @php
                                                        $filePath = $actimg->insp_file_path
                                                            ? asset('storage/' . $actimg->insp_file_path)
                                                            : asset('assets/images/photo.png');

                                                        $extension = strtolower(pathinfo($actimg->insp_file_path, PATHINFO_EXTENSION));
                                                        $imageExtensions = ['jpg', 'jpeg', 'png', 'gif', 'bmp', 'webp'];
                                                    @endphp

                                                    <td class="image-cell">
                                                        @if (in_array($extension, $imageExtensions))
                                                            <img src="{{ $filePath }}" class="pdf-image">
                                                        @else
                                                            <a href="{{ $filePath }}" target="_blank">{{ __('safety_inspection_management.view_document') }}</a>
                                                        @endif
                                                    </td>
                                                @endforeach
                                            </tr>
                                        </table>
                                    @else
                                        <span>{{ __('safety_inspection_management.no_images_uploaded') }}</span>
                                    @endif

                                </td>
                            </tr>

                        </tbody>
                    </table>
                @endforeach
            @endif
        @endif

        @php
            $allLogs = (isset($atarApprovalLogs) && $atarApprovalLogs->isNotEmpty()) ? $atarApprovalLogs : ((isset($getObsApproval) && is_object($getObsApproval)) ? $getObsApproval : collect());
            $rLogs = $reviewerLogs ?? collect();
            $vLogs = $verifierLogs ?? collect();
            $aLogs = $approverLogs ?? collect();
            $legacyLogs = $allLogs->filter(fn ($l) => in_array((int) $l->approval_type_id, [INSP_LOG_TYPE['LEGACY_APPROVED'], INSP_LOG_TYPE['LEGACY_REJECTED']], true));
        @endphp

        {{-- Reviewer Approval Log --}}
        @if ($rLogs->isNotEmpty())
            <table class="info-table">
                <tr>
                    <td colspan="4" class="section-header">{{ __('safety_inspection_management.reviewer_log_details') }}</td>
                </tr>
                @foreach ($rLogs as $rLog)
                    @php
                        $isRevAppr = ((int) $rLog->approval_type_id === INSP_LOG_TYPE['REVIEWER_APPROVED']);
                        $reason = $rLog->fk_approver_app_desc ?: ($rLog->fk_approver_rej_desc ?: ($rLog->remarks ?? ''));
                    @endphp
                    <tr>
                        <td class="label-cell">{{ __('common.status') }}</td>
                        <td class="value-cell">
                            {{ $isRevAppr ? __('safety_inspection_management.reviewed') : __('common.rejected') }}
                        </td>
                        <td class="label-cell">{{ __('safety_inspection_management.rev_rej_DT') }}</td>
                        <td class="value-cell">
                            {{ Displaydatetimeformat($rLog->approver_report_dt ?? $rLog->action_datetime ?? $rLog->created_at) }}
                        </td>
                    </tr>
                    <tr>
                        <td class="label-cell">{{ __('safety_inspection_management.rev_rej_by') }}</td>
                        <td class="value-cell">
                            {{ getUsername($rLog->approver_login_id) ?? '-' }}
                        </td>
                        <td class="label-cell">{{ __('safety_inspection_management.ca_completed_by') }}</td>
                        <td class="value-cell">
                            {{ getUsername($rLog->fk_assigner_login_id ?? $insAtarData->insp_assigner_id) ?? '-' }}
                        </td>
                    </tr>
                    @if (!$isRevAppr)
                        <tr>
                            <td class="label-cell">{{ __('common.rej_for_res') }}</td>
                            <td class="value-cell" colspan="3">{{ $reason }}</td>
                        </tr>
                    @else
                        @if (!empty($reason))
                            <tr>
                                <td class="label-cell">{{ __('safety_inspection_management.rev_res') }}</td>
                                <td class="value-cell" colspan="3">{{ $reason }}</td>
                            </tr>
                        @endif
                    @endif
                @endforeach
            </table>
        @endif

        {{-- Verifier Approval Log --}}
        @if ($vLogs->isNotEmpty())
            <table class="info-table">
                <tr>
                    <td colspan="4" class="section-header">{{ __('safety_inspection_management.verifier_log_details') }}</td>
                </tr>
                @foreach ($vLogs as $vLog)
                    @php
                        $isVerAppr = ((int) $vLog->approval_type_id === INSP_LOG_TYPE['VERIFIER_APPROVED']);
                        $revApprovedLog = $rLogs->where('approval_type_id', INSP_LOG_TYPE['REVIEWER_APPROVED'])->last();
                        $revByName = $revApprovedLog ? getUsername($revApprovedLog->approver_login_id) : '-';
                        $reason = $vLog->fk_approver_app_desc ?: ($vLog->fk_approver_rej_desc ?: ($vLog->remarks ?? ''));
                    @endphp
                    <tr>
                        <td class="label-cell">{{ __('common.status') }}</td>
                        <td class="value-cell">
                            {{ $isVerAppr ? __('safety_inspection_management.verified') : __('common.rejected') }}
                        </td>
                        <td class="label-cell">{{ __('safety_inspection_management.ver_rej_DT') }}</td>
                        <td class="value-cell">
                            {{ Displaydatetimeformat($vLog->approver_report_dt ?? $vLog->action_datetime ?? $vLog->created_at) }}
                        </td>
                    </tr>
                    <tr>
                        <td class="label-cell">{{ __('safety_inspection_management.ver_rej_by') }}</td>
                        <td class="value-cell">
                            {{ getUsername($vLog->approver_login_id) ?? '-' }}
                        </td>
                        <td class="label-cell">{{ __('safety_inspection_management.reviewed_by') }}</td>
                        <td class="value-cell">
                            {{ $revByName }}
                        </td>
                    </tr>
                    @if (!$isVerAppr)
                        <tr>
                            <td class="label-cell">{{ __('common.rej_for_res') }}</td>
                            <td class="value-cell" colspan="3">{{ $reason }}</td>
                        </tr>
                    @else
                        @if (!empty($reason))
                            <tr>
                                <td class="label-cell">{{ __('safety_inspection_management.ver_res') }}</td>
                                <td class="value-cell" colspan="3">{{ $reason }}</td>
                            </tr>
                        @endif
                    @endif
                @endforeach
            </table>
        @endif

        {{-- Approver Approval Log --}}
        @if ($aLogs->isNotEmpty())
            <table class="info-table">
                <tr>
                    <td colspan="4" class="section-header">{{ __('safety_inspection_management.approver_log_details') }}</td>
                </tr>
                @foreach ($aLogs as $aLog)
                    @php
                        $isApproverAppr = ((int) $aLog->approval_type_id === INSP_LOG_TYPE['APPROVER_APPROVED']);
                        $verApprovedLog = $vLogs->where('approval_type_id', INSP_LOG_TYPE['VERIFIER_APPROVED'])->last();
                        $verByName = $verApprovedLog ? getUsername($verApprovedLog->approver_login_id) : '-';
                        $reason = $aLog->fk_approver_app_desc ?: ($aLog->fk_approver_rej_desc ?: ($aLog->remarks ?? ''));
                    @endphp
                    <tr>
                        <td class="label-cell">{{ __('common.status') }}</td>
                        <td class="value-cell">
                            {{ $isApproverAppr ? __('common.approved') : __('common.rejected') }}
                        </td>
                        <td class="label-cell">{{ __('common.app_rej_DT') }}</td>
                        <td class="value-cell">
                            {{ Displaydatetimeformat($aLog->approver_report_dt ?? $aLog->action_datetime ?? $aLog->created_at) }}
                        </td>
                    </tr>
                    <tr>
                        <td class="label-cell">{{ __('common.app_rej_by') }}</td>
                        <td class="value-cell">
                            {{ getUsername($aLog->approver_login_id) ?? '-' }}
                        </td>
                        <td class="label-cell">{{ __('safety_inspection_management.verified_by') }}</td>
                        <td class="value-cell">
                            {{ $verByName }}
                        </td>
                    </tr>
                    @if (!$isApproverAppr)
                        <tr>
                            <td class="label-cell">{{ __('common.rej_for_res') }}</td>
                            <td class="value-cell" colspan="3">{{ $reason }}</td>
                        </tr>
                    @else
                        @if (!empty($reason))
                            <tr>
                                <td class="label-cell">{{ __('common.app_res') }}</td>
                                <td class="value-cell" colspan="3">{{ $reason }}</td>
                            </tr>
                        @endif
                    @endif
                @endforeach
            </table>
        @endif

        {{-- Legacy logs if any --}}
        @if ($legacyLogs->isNotEmpty())
            <table class="info-table">
                <tr>
                    <td colspan="4" class="section-header">{{ __('safety_inspection_management.approval_log') }}</td>
                </tr>
                @foreach ($legacyLogs as $lLog)
                    @php
                        $isLegacyAppr = ((int) $lLog->approval_type_id === INSP_LOG_TYPE['LEGACY_APPROVED']);
                        $reason = $lLog->fk_approver_app_desc ?: ($lLog->fk_approver_rej_desc ?: ($lLog->remarks ?? ''));
                    @endphp
                    <tr>
                        <td class="label-cell">{{ __('common.status') }}</td>
                        <td class="value-cell">
                            {{ $isLegacyAppr ? __('safety_inspection_management.approved_badge') : __('safety_inspection_management.rejected_badge') }}
                        </td>
                        <td class="label-cell">{{ __('safety_inspection_management.approved_rejected_date_time') }}</td>
                        <td class="value-cell">
                            {{ Displaydatetimeformat($lLog->approver_report_dt ?? $lLog->action_datetime ?? $lLog->created_at) }}
                        </td>
                    </tr>
                    <tr>
                        <td class="label-cell">{{ __('safety_inspection_management.approved_rejected_by') }}</td>
                        <td class="value-cell">
                            {{ getUsername($lLog->approver_login_id) ?? '-' }}
                        </td>
                        <td class="label-cell">{{ __('safety_inspection_management.ca_completed_by') }}</td>
                        <td class="value-cell">
                            {{ getUsername($lLog->fk_assigner_login_id ?? $insAtarData->insp_assigner_id) ?? '-' }}
                        </td>
                    </tr>
                    @if (!empty($reason))
                        <tr>
                            <td class="label-cell">{{ __('common.reason') }}</td>
                            <td class="value-cell" colspan="3">{{ $reason }}</td>
                        </tr>
                    @endif
                @endforeach
            </table>
        @endif

    </div>
@endsection