@extends('admin.layouts.pdf-layout')
@section('title', __('observation.observation_pdf'))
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
<div style="width:100%;">

    {{-- Main Header --}}
    <table style="width: 100%; border-collapse: collapse; margin-bottom: 20px;">
        <tr>
            <td class="section-header">
                {{ __('observation.obs_details_title') }} - {{ $observationData->obs_id }}
            </td>
        </tr>
    </table>

    {{-- Basic Details Section --}}
    <table class="info-table">
        <tr>
            <td colspan="4" class="section-header">
                Basic Details
            </td>
        </tr>

        <tr>
            <td class="label-cell">{{ __('observation.obs_id') }}</td>
            <td class="value-cell">{{ $observationData->obs_id }}</td>
            <td class="label-cell">{{ __('common.reporter_name') }}</td>
            <td class="value-cell">{{ getUsername($observationData->obs_reporter_id) }}</td>
        </tr>

        <tr>
            <td class="label-cell">{{ __('common.reporter_dis') }}</td>
            <td class="value-cell">{{ getUserdesignation($observationData->obs_reporter_desg_id) }}</td>
            <td class="label-cell">{{ __('observation.reported_datetime') }}</td>
            <td class="value-cell">{{ Displaydatetimeformat($observationData->obs_report_datetime) }}</td>
        </tr>

        <tr>
            <td class="label-cell">{{ __('common.company_name') }}</td>
            <td class="value-cell">{{ getCompanyname(isset($observationData->obs_comp_id) ? $observationData->obs_comp_id : '-') }}</td>
            <td class="label-cell">{{ __('common.loc_name') }}</td>
            <td class="value-cell">{{ getLocationname(isset($observationData->obs_area_id) ? $observationData->obs_area_id : '-') }}</td>
        </tr>

        <tr>
            <td class="label-cell">{{ __('common.unit_name') }}</td>
            <td class="value-cell">{{ getUnitname(isset($observationData->obs_building_id) ? $observationData->obs_building_id : '-') }}</td>
            <td class="label-cell">{{ __('common.dept_name') }}</td>
            <td class="value-cell">{{ getDepartment(isset($observationData->obs_dept_id) ? $observationData->obs_dept_id : '-') }}</td>
        </tr>

        <tr>
            <td class="label-cell">{{ __('common.project_name') }}</td>
            <td class="value-cell">{{ getProjectname($observationData->obs_project_id) }}</td>
            <td class="label-cell">{{ __('observation.hse_cat') }}</td>
            <td class="value-cell">{{ $observationcat }}</td>
        </tr>

        <tr>
            <td class="label-cell">{{ __('observation.obs_type') }}</td>
            <td class="value-cell">{{ $observationtype }}</td>
            <td class="label-cell">{{ __('observation.date_of_bbs') }}</td>
            <td class="value-cell">{{ $observationData->obs_date ? Displaydateformat($observationData->obs_date) : '' }}</td>
        </tr>

        <tr>
            <td class="label-cell">{{ __('observation.risk_rating') }}</td>
            <td class="value-cell">{{ $risk_rating }}</td>
            <td class="label-cell">{{ __('observation.obs_desc') }}</td>
            <td class="full-value-cell" colspan="3">{!! $observationData->obs_desc !!}</td>
        </tr>

        @if($image->isNotEmpty())
        <tr>
            <td class="label-cell">{{ __('observation.uploaded_files') }}</td>
            <td class="full-value-cell" colspan="3">

                <div style="display:flex;flex-wrap:wrap;gap:15px;margin-top:5px;">

                    @foreach($image as $images)
                    @php
                    $fileFullpath = asset('/' . $images->obs_file_path);
                    $fileExt = strtolower(pathinfo($images->obs_file_path, PATHINFO_EXTENSION));
                    $isImage = in_array($fileExt, ['jpg','jpeg','png','gif','webp']);
                    @endphp

                    {{-- File Preview Box --}}
                    <div style="text-align:center;">

                        {{-- If it's an image, show thumbnail --}}
                        @if($isImage)
                        <div style="width:150px;height:120px;border:1px solid #ddd;overflow:hidden;
                                display:flex;align-items:center;justify-content:center;margin-bottom:5px;">
                            <img src="{{ $fileFullpath }}" style="max-width:140px;max-height:110px;object-fit:contain;">
                        </div>
                        @else
                        {{-- Icon for non-image formats --}}
                        <div style="width:150px;height:120px;border:1px solid #ddd;display:flex;
                                align-items:center;justify-content:center;font-size:14px;font-weight:bold;">
                            <a href="{{ $fileFullpath }}" download style="
                        display:inline-block;
                        padding:6px 10px;
                        background:#007bff;
                        color:#fff;
                        border-radius:5px;
                        text-decoration:none;
                        font-size:12px;">
                                {{ __('observation.document_link') }}
                            </a>
                        </div>
                        @endif

                        {{-- Download Link --}}

                    </div>

                    @endforeach

                </div>
            </td>
        </tr>
        @endif

    </table>

    {{-- Assign / Re-Assign Log Details Section --}}
    @if ($observationData && $observationData->obs_app_status >= 2 && $obslogstatus && $obslogstatus->isNotEmpty())
    <table class="info-table">
        <tr>
            <td colspan="4" class="section-header">
                {{ __('observation.assign_log_details') }}
            </td>
        </tr>

        <tr>
            <td colspan="4" class="sub-header">
                {{ __('observation.assign_details') }}
            </td>
        </tr>

        @foreach($obslogstatus as $log)
        <tr>
            <td class="label-cell">{{ __('observation.assigned_by') }}</td>
            <td class="value-cell">{{ getUsername($log->fk_obs_supervisor_login_id) }}</td>
            <td class="label-cell">{{ __('observation.assigned_persons_role') }}</td>
            <td class="value-cell">{{ getUsername($log->fk_obs_supervisor_login_id) }}</td>
        </tr>

        <tr>
            <td class="label-cell">{{ __('observation.assigned_persons_designation') }}</td>
            <td class="value-cell">{{ getUserdesignation($log->fk_obs_supervisor_des_id) }}</td>
            <td class="label-cell">{{ __('observation.assigned_date_time') }}</td>
            <td class="value-cell">{{ Displaydatetimeformat($log->created_at) }}</td>
        </tr>

        <tr>
            <td class="label-cell">{{ __('common.assign_to') }}</td>
            <td class="value-cell">{{ getEmployeename($log->fk_new_assigner_id) }}</td>
            <td class="label-cell">{{ __('observation.target_date_ca') }}</td>
            <td class="value-cell">{{Displaydateformat($log->fk_obs_new_target_date) }}</td>
        </tr>

        <tr>
            <td class="label-cell">{{ __('observation.reason_for_assign') }}</td>
            <td class="full-value-cell" colspan="3">{!! $log->fk_obs_supervisor_desc !!}</td>
        </tr>
        @endforeach
    </table>
    @endif

    {{-- Action Taken Log Details Section --}}
    @if ($observationData->obs_app_status >= 5 || $observationData->obs_app_status == 3)
    <table class="info-table">
        <tr>
            <td colspan="4" class="section-header">
                {{ __('observation.action_taken_log_details') }}
            </td>
        </tr>

        @foreach($obscastatus as $status)
        @if(!$loop->first)
        <tr>
            <td colspan="4" style="border: none; height: 15px;"></td>
        </tr>
        @endif

        <tr>
            <td class="label-cell">{{ __('observation.assignee_name') }}</td>
            <td class="value-cell">{{ getUsername($status->fk_obs_assigner_login_id) }}</td>
            <td class="label-cell">{{ __('observation.assignee_role') }}</td>
            <td class="value-cell">{{ getUsername($status->fk_obs_assigner_role_id) }}</td>
        </tr>

        <tr>
            <td class="label-cell">{{ __('observation.assignee_designation') }}</td>
            <td class="value-cell">{{ getUserdesignation($status->fk_obs_assigner_des_id) }}</td>
            <td class="label-cell">{{ __('observation.submitted_date') }}</td>
            <td class="value-cell">{{ Displaydateformat($status->fk_obs_ca_datetime) }}</td>
        </tr>

        <tr>
            <td class="label-cell">{{ __('observation.desc_by_assignee') }}</td>
            <td class="full-value-cell" colspan="3">{{ $status->fk_obs_ca_desc }}</td>
        </tr>

        @php
        $filteredImages = $actionimage->where('fk_ca_log_id', $status->ca_log_id);
        @endphp

        @if($filteredImages->isNotEmpty())
        <tr>
            <td class="label-cell">{{ __('observation.uploaded_files') }}</td>
            <td class="full-value-cell" colspan="3">

                <div class="image-gallery" style="display:flex;flex-wrap:wrap;gap:15px;margin-top:5px;">

                    @foreach($filteredImages as $actimg)

                    @php
                    $filePath = $actimg->obs_file_path ?? '';
                    $fileFullpath = !empty($filePath)
                    ? asset('/' . $filePath)
                    : asset('assets/images/photo.png');

                    $ext = strtolower(pathinfo($filePath, PATHINFO_EXTENSION));
                    $isImage = in_array($ext, ['jpg','jpeg','png','gif','webp']);
                    @endphp

                    <div class="text-center">

                        {{-- Preview Area --}}
                        @if(!empty($filePath))
                        @if($isImage)
                        <div style="width:150px;height:120px;border:1px solid #ddd;overflow:hidden;
                                    display:flex;align-items:center;justify-content:center;margin-bottom:5px;">
                            <img src="{{ $fileFullpath }}" alt="Action Image"
                                style="max-width:140px;max-height:110px;object-fit:contain;">
                        </div>
                        @else
                        <div style="width:150px;height:120px;border:1px solid #ddd;display:flex;
                                    align-items:center;justify-content:center;font-size:14px;font-weight:bold;">
                            <a href="{{ $fileFullpath }}" download
                                style="display:inline-block;margin-top:6px;padding:6px 12px;
                              background:#007bff;color:#fff;text-decoration:none;
                              font-size:12px;border-radius:4px;">
                                {{ __('observation.document_link') }}
                            </a>
                        </div>
                        @endif
                        @else
                        {{-- No File Case --}}
                        <div style="width:150px;height:120px;border:1px solid #ddd;display:flex;
                                align-items:center;justify-content:center;">
                            <img src="{{ $fileFullpath }}" alt="No Image"
                                style="max-width:130px; max-height:110px; object-fit:contain;">
                        </div>
                        @endif

                    </div>

                    @endforeach

                </div>
            </td>
        </tr>
        @endif

        @endforeach
    </table>
    @endif

    {{-- EPC E&S Manager Approval Log Details --}}
    @if($observationData->obs_app_status == 9 || $observationData->obs_app_status == 7 || $observationData->obs_app_status == 3)
    <table class="info-table">
        <tr>
            <td colspan="4" class="section-header">
                {{ __('observation.verifier_approval_log') }}
            </td>
        </tr>

        @foreach($getObsApproval as $approval)
        @if(!$loop->first)
        <tr>
            <td colspan="4" style="border: none; height: 15px;"></td>
        </tr>
        @endif

        <tr>
            <td class="label-cell">{{ __('common.status') }}</td>
            <td class="value-cell">
                @if($approval->approval_type_id == 1)
                <span class="status-approved">{{ __('observation.status_approved') }}</span>
                @else
                <span class="status-rejected">{{ __('observation.status_rejected') }}</span>
                @endif
            </td>
            <td class="label-cell">{{ __('observation.appr_rej_date_time') }}</td>
            <td class="value-cell">{{ Displaydatetimeformat($approval->approver_report_dt) }}</td>
        </tr>

        <tr>
            <td class="label-cell">{{ __('observation.approved_rejected_by') }}</td>
            <td class="value-cell">{{ getUsername($approval->approver_login_id) }}</td>
            <td class="label-cell">{{ __('observation.ca_completed_by') }}</td>
            <td class="value-cell">{{ getUsername($approval->fk_assigner_login_id) }}</td>
        </tr>

        @if($approval->approval_type_id == 2)
        <tr>
            <td class="label-cell">{{ __('observation.rejected_for_reason') }}</td>
            <td class="full-value-cell" colspan="3">{{ $approval->fk_approver_rej_desc }}</td>
        </tr>
        @endif

        @if($approval->approval_type_id == 1)
        <tr>
            <td class="label-cell">{{ __('observation.approved_reason') }}</td>
            <td class="full-value-cell" colspan="3">{{ $approval->fk_approver_app_desc }}</td>
        </tr>
        @endif
        @endforeach
    </table>
    @endif

    {{-- PC/OE - HSSE Manager Approval Log Details --}}
    @if($observationData->obs_app_status == 3 || $observationData->obs_app_status == 10)
    <table class="info-table">
        <tr>
            <td colspan="4" class="section-header">
                {{ __('observation.approver_approval_log') }}
            </td>
        </tr>

        @foreach($getObsfinalApproval as $finalapproval)
        @if(!$loop->first)
        <tr>
            <td colspan="4" style="border: none; height: 15px;"></td>
        </tr>
        @endif

        <tr>
            <td class="label-cell">{{ __('common.status') }}</td>
            <td class="value-cell">
                @if($finalapproval->approval_type_id == 3)
                <span class="status-approved">{{ __('observation.status_approved') }}</span>
                @else
                <span class="status-rejected">{{ __('observation.status_rejected') }}</span>
                @endif
            </td>
            <td class="label-cell">{{ __('observation.appr_rej_date_time') }}</td>
            <td class="value-cell">{{ Displaydatetimeformat($finalapproval->approver_report_dt) }}</td>
        </tr>

        <tr>
            <td class="label-cell">{{ __('observation.approved_rejected_by') }}</td>
            <td class="value-cell">{{ getUsername($finalapproval->approver_login_id) }}</td>
            <td class="label-cell">{{ __('observation.ca_completed_by') }}</td>
            <td class="value-cell">{{ getUsername($finalapproval->fk_assigner_login_id) }}</td>
        </tr>

        @if($finalapproval->approval_type_id == 4)
        <tr>
            <td class="label-cell">{{ __('observation.rejected_for_reason') }}</td>
            <td class="full-value-cell" colspan="3">{{ $finalapproval->fk_approver_rej_desc }}</td>
        </tr>
        @endif

        @if($finalapproval->approval_type_id == 3)
        <tr>
            <td class="label-cell">{{ __('observation.approved_reason') }}</td>
            <td class="full-value-cell" colspan="3">{{ $finalapproval->fk_approver_app_desc }}</td>
        </tr>
        @endif
        @endforeach
    </table>
    @endif

</div>
@endsection