@extends('admin.layouts.pdf-layout')
@section('title', __('safety_inspection_management.inspection_report_pdf'))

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

    .evidence-img {
        width: 100px;
        height: 80px;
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
    <div  style="width:100%;" dir="{{ app()->getLocale() == 'ar' ? 'rtl' : 'ltr' }}">

        <table style="width: 100%; border-collapse: collapse; margin-bottom: 20px;">
            <tr>
                <td class="section-header">
                    {{ $inspectionData->ins_id ?? '' }}
                </td>
            </tr>
        </table>

        {{-- Basic Details --}}
        <table class="info-table">
            <tr>
                <td colspan="4" class="section-header">{{ __('safety_inspection_management.basic_details') }}</td>
            </tr>

            <tr>
                <td class="label-cell">{{ __('safety_inspection_management.inspection_id') }}</td>
                <td class="value-cell">
                    {{ $inspectionData->ins_id }}
                </td>

                <td class="label-cell">{{ __('safety_inspection_management.reporter_name') }}</td>
                <td class="value-cell">
                    {{ getUsername($inspectionData->ins_reporter_id) }}
                </td>
            </tr>

            <tr>
                <td class="label-cell">{{ __('safety_inspection_management.reporters_designation') }}</td>
                <td class="value-cell">
                    {{ getDesignationname($inspectionData->ins_reporter_desg_id) }}
                </td>

                <td class="label-cell">{{ __('safety_inspection_management.reported_date_time') }}</td>
                <td class="value-cell">
                    {{ Displaydatetimeformat($inspectionData->ins_report_datetime) }}
                </td>
            </tr>

            <tr>
                <td class="label-cell">{{ __('safety_inspection_management.select_company') }}</td>
                <td class="value-cell">
                    {{ getCompanyname($inspectionData->ins_comp_id ?? '-') }}
                </td>

                <td class="label-cell">{{ __('safety_inspection_management.select_location') }}</td>
                <td class="value-cell">
                    {{ getLocationname($inspectionData->ins_area_id ?? '-') }}
                </td>
            </tr>

            <tr>
                <td class="label-cell">{{ __('safety_inspection_management.select_unit') }}</td>
                <td class="value-cell">
                    {{ getUnitname($inspectionData->ins_building_id ?? '-') }}
                </td>

                <td class="label-cell">{{ __('safety_inspection_management.select_department') }}</td>
                <td class="value-cell">
                    {{ getDepartment($inspectionData->ins_dept_id ?? '-') }}
                </td>
            </tr>

            <tr>
                <td class="label-cell">{{ __('safety_inspection_management.project') }}</td>
                <td class="value-cell">
                    {{ getProjectname($inspectionData->ins_project_id ?? '-') }}
                </td>

                <td class="label-cell">{{ __('safety_inspection_management.category') }}</td>
                <td class="value-cell">
                    {{ $inspcat ?? '-' }}
                </td>
            </tr>

            <tr>
                <td class="label-cell">{{ __('safety_inspection_management.date_of_inspection') }}</td>
                <td class="value-cell" colspan="3">
                    {{ Displaydateformat($inspectionData->ins_date) }}
                </td>
            </tr>

        </table>

        {{-- Inspection Checklist --}}
        <table class="info-table">
            <tr>
                <td colspan="4" class="section-header">{{ __('safety_inspection_management.inspection_checklist') }}</td>
            </tr>

            <tr class="table-head">
                <th>{{ __('safety_inspection_management.s_no') }}</th>
                <th>{{ __('safety_inspection_management.items_to_be_checked') }}</th>
                <th>{{ __('safety_inspection_management.outcome') }}</th>
                <th>{{ __('safety_inspection_management.description') }}</th>
            </tr>

            <?php if (!empty($subcategorydata)): ?>

                <?php
                    $groupedItems = [];
                    $slno = 1;
                    $description = [];

                    foreach ($subcategorydata as $item) {
                        $groupedItems[$item->subcategory][] = $item;
                    }
                    foreach ($groupedItems as $subcategory => $items):
                ?>

                <tr>
                    <td colspan="4" class="subcategory-row">
                        <?= htmlspecialchars($subcategory); ?>
                    </td>
                </tr>

                <?php foreach ($items as $key => $item):
                    $desc = '-';
                    $outcome = '0';
                ?>

                    <?php if (!empty($itemData)) {
                        foreach ($itemData as $key => $itemvalue):
                            if ($itemvalue->fk_item_subcatdata_id == $item->id) {
                                $desc = $itemvalue->insp_desc;
                                $outcome = $itemvalue->insp_item_condition;
                            }
                        endforeach;
                    } ?>

                    <?php
                        $currentSlno = $slno++;
                        $description[$item->id] = $desc;
                        $serialNumbers[$item->id] = $currentSlno;
                    ?>

                    <tr>
                        <td class="center"><?= $currentSlno ?></td>
                        <td><?= $item->subcategorydata; ?></td>
                        <td class="center"><?= $monthly_status[$outcome]; ?></td>
                        <td><?= $desc; ?></td>
                    </tr>

                <?php endforeach; ?>
                <?php endforeach; ?>

            <?php else: ?>
                <tr>
                    <td colspan="4" class="center">{{ __('safety_inspection_management.no_data_available') }}</td>
                </tr>
            <?php endif; ?>
        </table>

        {{-- Evidence Details --}}
        <table class="info-table">
            <tr>
                <td colspan="3" class="section-header">{{ __('safety_inspection_management.evidence_attachments') }}</td>
            </tr>

            <tr class="table-head">
                <th>{{ __('safety_inspection_management.sl_no') }}</th>
                <th>{{ __('safety_inspection_management.evidence_images') }}</th>
                <th>{{ __('safety_inspection_management.description') }}</th>
            </tr>

            <?php if (!empty($evidenceData)): ?>

                <?php
                    $groupedEvidence = [];
                    foreach ($evidenceData as $image) {
                        $groupedEvidence[$image->fk_img_subcatdata_id][] = $image;
                    }

                    foreach ($groupedEvidence as $fk_subcatdata_id => $images):
                        $sno = isset($serialNumbers[$fk_subcatdata_id]) ? $serialNumbers[$fk_subcatdata_id] : '-';
                        $descriptions = isset($description[$fk_subcatdata_id]) ? $description[$fk_subcatdata_id] : '-';
                ?>

                <tr>
                    <td class="center">
                        <?php echo $sno; ?>
                    </td>

                    <td style="padding:10px;">
                        <table width="100%" style="border-collapse: collapse;">
                            <tr>
                                <?php
                                    $imgCount = 0;
                                    foreach ($images as $image):
                                        $imgCount++;
                                ?>
                                    <td style="width:33%; padding:5px; text-align:center;">
                                        <img
                                            src="<?php echo public_path($image->insp_file_path); ?>"
                                            style="width:100px; height:80px; object-fit:cover; border:1px solid #ccc;">
                                    </td>

                                    <?php if ($imgCount % 3 == 0): ?>
                                        </tr><tr>
                                    <?php endif; ?>

                                <?php endforeach; ?>
                            </tr>
                        </table>
                    </td>

                    <td>
                        <?php echo $descriptions; ?>
                    </td>
                </tr>

                <?php endforeach; ?>

            <?php else: ?>
                <tr>
                    <td colspan="3" class="center">{{ __('safety_inspection_management.no_data_available') }}</td>
                </tr>
            <?php endif; ?>
        </table>

        {{-- Reviewer Approval Log --}}
        @if (isset($reviewerLogs) && $reviewerLogs->count() > 0)
            <table class="info-table">
                <tr>
                    <td colspan="4" class="section-header">{{ __('safety_inspection_management.reviewer_log_details') }}</td>
                </tr>
                @foreach ($reviewerLogs as $rLog)
                    @php
                        $isRevAppr = ((int) $rLog->approval_type_id === INSP_LOG_TYPE['REVIEWER_APPROVED']);
                    @endphp
                    <tr>
                        <td class="label-cell">{{ __('common.status') }}</td>
                        <td class="value-cell">
                            {{ $isRevAppr ? __('safety_inspection_management.reviewed') : __('common.rejected') }}
                        </td>
                        <td class="label-cell">{{ __('safety_inspection_management.rev_rej_DT') }}</td>
                        <td class="value-cell">
                            {{ Displaydatetimeformat($rLog->action_datetime ?? $rLog->created_at) }}
                        </td>
                    </tr>
                    <tr>
                        <td class="label-cell">{{ __('safety_inspection_management.rev_rej_by') }}</td>
                        <td class="value-cell">
                            {{ getUsername($rLog->approver_login_id) ?? '-' }}
                        </td>
                        <td class="label-cell">{{ __('safety_inspection_management.reporter_name') }}</td>
                        <td class="value-cell">
                            {{ getUsername($inspectionData->ins_reporter_id) ?? '-' }}
                        </td>
                    </tr>
                    @if (!$isRevAppr)
                        <tr>
                            <td class="label-cell">{{ __('common.rej_for_res') }}</td>
                            <td class="value-cell" colspan="3">{{ $rLog->remarks ?? '-' }}</td>
                        </tr>
                    @else
                        @if (!empty($rLog->remarks))
                            <tr>
                                <td class="label-cell">{{ __('safety_inspection_management.rev_res') }}</td>
                                <td class="value-cell" colspan="3">{{ $rLog->remarks }}</td>
                            </tr>
                        @endif
                    @endif
                @endforeach
            </table>
        @endif

        {{-- Verifier Approval Log --}}
        @if (isset($verifierLogs) && $verifierLogs->count() > 0)
            <table class="info-table">
                <tr>
                    <td colspan="4" class="section-header">{{ __('safety_inspection_management.verifier_log_details') }}</td>
                </tr>
                @foreach ($verifierLogs as $vLog)
                    @php
                        $isVerAppr = ((int) $vLog->approval_type_id === INSP_LOG_TYPE['VERIFIER_APPROVED']);
                        $revApprovedLog = isset($reviewerLogs) ? $reviewerLogs->where('approval_type_id', INSP_LOG_TYPE['REVIEWER_APPROVED'])->last() : null;
                        $revByName = $revApprovedLog ? getUsername($revApprovedLog->approver_login_id) : '-';
                    @endphp
                    <tr>
                        <td class="label-cell">{{ __('common.status') }}</td>
                        <td class="value-cell">
                            {{ $isVerAppr ? __('safety_inspection_management.verified') : __('common.rejected') }}
                        </td>
                        <td class="label-cell">{{ __('safety_inspection_management.ver_rej_DT') }}</td>
                        <td class="value-cell">
                            {{ Displaydatetimeformat($vLog->action_datetime ?? $vLog->created_at) }}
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
                            <td class="value-cell" colspan="3">{{ $vLog->remarks ?? '-' }}</td>
                        </tr>
                    @else
                        @if (!empty($vLog->remarks))
                            <tr>
                                <td class="label-cell">{{ __('safety_inspection_management.ver_res') }}</td>
                                <td class="value-cell" colspan="3">{{ $vLog->remarks }}</td>
                            </tr>
                        @endif
                    @endif
                @endforeach
            </table>
        @endif

        {{-- Approver Approval Log --}}
        @if (isset($approverLogs) && $approverLogs->count() > 0)
            <table class="info-table">
                <tr>
                    <td colspan="4" class="section-header">{{ __('safety_inspection_management.approver_log_details') }}</td>
                </tr>
                @foreach ($approverLogs as $aLog)
                    @php
                        $isApproverAppr = ((int) $aLog->approval_type_id === INSP_LOG_TYPE['APPROVER_APPROVED']);
                        $verApprovedLog = isset($verifierLogs) ? $verifierLogs->where('approval_type_id', INSP_LOG_TYPE['VERIFIER_APPROVED'])->last() : null;
                        $verByName = $verApprovedLog ? getUsername($verApprovedLog->approver_login_id) : '-';
                    @endphp
                    <tr>
                        <td class="label-cell">{{ __('common.status') }}</td>
                        <td class="value-cell">
                            {{ $isApproverAppr ? __('common.approved') : __('common.rejected') }}
                        </td>
                        <td class="label-cell">{{ __('common.app_rej_DT') }}</td>
                        <td class="value-cell">
                            {{ Displaydatetimeformat($aLog->action_datetime ?? $aLog->created_at) }}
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
                            <td class="value-cell" colspan="3">{{ $aLog->remarks ?? '-' }}</td>
                        </tr>
                    @else
                        @if (!empty($aLog->remarks))
                            <tr>
                                <td class="label-cell">{{ __('common.app_res') }}</td>
                                <td class="value-cell" colspan="3">{{ $aLog->remarks }}</td>
                            </tr>
                        @endif
                    @endif
                @endforeach
            </table>
        @endif

    </div>
@endsection