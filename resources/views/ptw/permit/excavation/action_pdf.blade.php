@extends('admin.layouts.pdf-layout')
@section('title', __('ptw.excavation_permit_pdf'))
<style>
    /* ================= PAGE ================= */
    @page {
        margin-bottom: 80px;
    }

    /* ================= COMMON ================= */
    .center {
        text-align: center;
    }

    .no-break {
        page-break-inside: avoid;
    }

    /* ================= SECTION HEADERS ================= */
    .section-header {
        background-color: #1f3b6d;
        color: #ffffff;
        font-weight: bold;
        text-align: center;
        padding: 8px;
        border: 1px solid #000;
        font-size: 14px;
    }

    .sub-header {
        background-color: orange;
        color: #ffffff;
        font-weight: bold;
        text-align: center;
        padding: 6px;
    }

    /* ================= INFO TABLE ================= */
    .info-table {
        width: 100%;
        border-collapse: collapse;
        margin-bottom: 20px;
    }

    .info-table td {
        border: 1px solid #000;
        padding: 8px;
        font-size: 11px;
        vertical-align: top;
        word-break: break-word;
    }

    .label {
        width: 20%;
        font-weight: bold;
    }

    .colon {
        width: 5%;
        text-align: center;
    }

    .value {
        width: 25%;
    }

    /* ================= MAIN DATA TABLE ================= */
    .pdf-table {
        width: 100%;
        border-collapse: collapse;
        table-layout: fixed;
        font-size: 11px;
        margin-bottom: 15px;
    }

    .pdf-table th,
    .pdf-table td {
        border: 1px solid #000;
        padding: 6px;
        vertical-align: middle;
        word-break: break-word;
    }

    .pdf-table th {
        background-color: #000000;
        color: #ffffff;
        font-weight: bold;
        text-align: center;
    }

    /* ================= IMAGE HANDLING ================= */
    .pdf-image-cell {
        text-align: center;
        vertical-align: middle;
    }

    /* Small images inside tables */
    .pdf-image {
        width: 90px;
        height: 70px;
        object-fit: contain;
        border: 1px solid #000;
    }

    /* Large document images */
    .pdf-image-large {
        width: 200px;
        max-width: 100%;
        height: auto;
        border: 1px solid #000;
        display: block;
        margin: 0 auto;
    }

    /* ================= IMAGE GRID (SAFE FOR PDF) ================= */
    .pdf-image-table {
        width: 100%;
        border-collapse: collapse;
    }

    .pdf-image-table td {
        width: 25%;
        padding: 5px;
        text-align: center;
        vertical-align: top;
    }

    /* ================= DOCUMENT NAME ================= */
    .pdf-doc-name {
        font-size: 11px;
        font-weight: bold;
        text-align: center;
        word-break: break-word;
        padding: 6px;
    }

    /* ================= SECTION TITLE BAR ================= */
    .pdf-section-title {
        width: 100%;
        border-collapse: collapse;
        margin-top: 20px;
        margin-bottom: 10px;
    }

    .pdf-section-title td {
        background-color: #000000;
        color: #ffffff;
        font-weight: bold;
        text-align: center;
        padding: 8px;
        border: 1px solid #000;
        font-size: 13px;
    }

    /* ================= LOG TABLE ================= */
    .pdf-log-table {
        width: 100%;
        border-collapse: collapse;
        margin-bottom: 15px;
    }

    .pdf-log-table td {
        border: 1px solid #000;
        padding: 6px;
        font-size: 11px;
        vertical-align: top;
    }

    /* ================= SPACER ================= */
    .pdf-spacer {
        height: 20px;
        width: 100%;
    }
</style>

@section('pdf')
    <div style="width:100%;">
        {{-- Main Header --}}
        <table style="width: 100%; border-collapse: collapse; margin-bottom: 20px;">
            <tr>
                <td class="section-header">
                    {{ __('ptw.excavation_work_permit') }}
                </td>
            </tr>
        </table>

        <table class="info-table">
            <tr>
                <td colspan="6" class="section-header">{{ __('ptw.section_basic_details') }}</td>
            </tr>

            <tr>
                <td class="label">{{ __('ptw.label_ptw_id') }}</td>
                <td class="colon">:</td>
                <td class="value">
                    {{ $ptw_excavation_main->ptw_unique_id }}
                </td>

                <td class="label">{{ __('ptw.label_reporter_name') }}</td>
                <td class="colon">:</td>
                <td class="value">
                    {{ getUsername($ptw_excavation_main->ptw_reporter_id) }}
                </td>
            </tr>

            <tr>
                <td class="label">{{ __('ptw.label_reporter_designation') }}</td>
                <td class="colon">:</td>
                <td class="value">
                    {{ getDesignationname($ptw_excavation_main->ptw_reporter_id) }}
                </td>

                <td class="label">{{ __('ptw.label_reported_date_time') }}</td>
                <td class="colon">:</td>
                <td class="value">
                    {{ Displaydatetimeformat($ptw_excavation_main->ptw_report_datetime) }}
                </td>
            </tr>
        </table>

        <table class="info-table">
            <tr>
                <td colspan="6" class="section-header">{{ __('ptw.section_operating_mgmt') }}</td>
            </tr>

            <tr>
                <td class="label">{{ __('common.company_name') }}</td>
                <td class="colon">:</td>
                <td class="value">
                    {{ getCompanyname($ptw_excavation_main->ptw_comp_id) }}
                </td>

                <td class="label">{{ __('common.loc_name') }}</td>
                <td class="colon">:</td>
                <td class="value">
                    {{ getLocationname($ptw_excavation_main->ptw_loc_id) }}
                </td>
            </tr>

            <tr>
                <td class="label">{{ __('common.unit_name') }}</td>
                <td class="colon">:</td>
                <td class="value">
                    {{ getUnitname($ptw_excavation_main->ptw_unit_id) }}
                </td>

                <td class="label">{{ __('common.dept_name') }}</td>
                <td class="colon">:</td>
                <td class="value">
                    {{ getDepartment($ptw_excavation_main->ptw_dept_id) }}
                </td>
            </tr>

            <tr>
                <td class="label">{{ __('ptw.label_project') }}</td>
                <td class="colon">:</td>
                <td class="value">
                    {{ getProjectname($ptw_excavation_main->ptw_project_id) }}
                </td>

                <td class="label">{{ __('ptw.label_specific_area') }}</td>
                <td class="colon">:</td>
                <td class="value">
                    {{ $ptw_excavation_main->ptw_exact_location }}
                </td>
            </tr>

            <tr>
                <td class="label">{{ __('ptw.label_approver') }}</td>
                <td class="colon">:</td>
                <td class="value">
                    {{ implode(', ', array_map(fn($id) => getUsername($id), explode(',', $ptw_excavation_main->ptw_approved_by))) }}
                </td>

                <td class="label">{{ __('ptw.label_date_of_permit') }}</td>
                <td class="colon">:</td>
                <td class="value">
                    {{ Displaydateformat($ptw_excavation_main->ptw_date) }}
                </td>
            </tr>

            <tr>
                <td class="label">{{ __('ptw.label_valid_from') }}</td>
                <td class="colon">:</td>
                <td class="value">
                    {{ Displaytimeformat($ptw_excavation_main->ptw_valid_from) }}
                </td>

                <td class="label">{{ __('ptw.label_valid_to') }}</td>
                <td class="colon">:</td>
                <td class="value">
                    {{ Displaytimeformat($ptw_excavation_main->ptw_valid_to) }}
                </td>
            </tr>

            <tr>
                <td class="label" style="width:20%; text-align:left;">
                    <b>{{ __('ptw.label_equipment') }}</b>
                </td>
                <td class="colon" style="width:5%; text-align:center;">:</td>
                <td class="value" style="width:25%; text-align:left;">
                    @php
                        $equipList = [];
                        foreach (EXC_EQUIP_TYPE as $key => $value) {
                            if (in_array($key, $selectedEquipment ?? [])) {
                                $equipList[] = $value;
                            }
                        }
                    @endphp
                    {{ !empty($equipList) ? implode(', ', $equipList) : '-' }}
                </td>

                <td class="label" style="width:20%; text-align:left;">
                    <b>{{ __('ptw.label_probable_hazards') }}</b>
                </td>
                <td class="colon" style="width:5%; text-align:center;">:</td>
                <td class="value" style="width:25%; text-align:left;">
                    @php
                        $hazList = [];
                        foreach (EXC_PRO_HAZ as $key => $value) {
                            if (in_array($key, $selectedHazards ?? [])) {
                                $hazList[] = $value;
                            }
                        }
                    @endphp
                    {{ !empty($hazList) ? implode(', ', $hazList) : '-' }}
                </td>
            </tr>

            <tr>
                <td class="label">{{ __('ptw.label_permit_work_desc') }}</td>
                <td class="colon">:</td>
                <td class="value" colspan="4">
                    {!! $ptw_excavation_main->ptw_desc !!}
                </td>
            </tr>
        </table>

        <div class="pdf-spacer"></div>

        {{-- Check Points Table --}}
        <table class="pdf-table">
            <thead>
                <tr>
                    <th style="width:5%" class="section-header">{{ __('ptw.col_sl_no') }}</th>
                    <th style="width:40%" class="section-header">{{ __('ptw.col_check_points') }}</th>
                    <th style="width:15%" class="section-header">{{ __('ptw.label_status') }}</th>
                    <th style="width:20%" class="section-header">{{ __('ptw.label_evidence') }}</th>
                    <th style="width:20%" class="section-header">{{ __('ptw.label_remarks') }}</th>
                </tr>
            </thead>

            <tbody>

                @php $i = 0; @endphp

                @foreach ($ptw_ewp_cat_mas as $cat)
                    @php
                        $subItems = $ptw_ewp_check_mas->where('fk_cat_id', $cat->id);
                    @endphp

                    @if ($subItems->count() > 0)
                        <!-- CATEGORY HEADER -->
                        <tr>
                            <td colspan="5" style="background-color:#f2f2f2;">
                                <strong>{{ $cat->category }}</strong>
                            </td>
                        </tr>

                        @foreach ($subItems as $row)
                            @php
                                $i++;
                                $savedItem = $itemsByPrecaution[$row->id] ?? null;
                                $existingImages = $imagesByPrecaution[$row->id] ?? null;
                            @endphp

                            <tr>

                                <!-- SL NO -->
                                <td class="center">{{ $i }}</td>

                                <!-- CHECK POINT -->
                                <td>
                                    {!! strip_tags($row->subcategorydata) !!}
                                </td>

                                <!-- STATUS -->
                                <td class="center">
                                    @if ($savedItem)
                                        @if ($savedItem->ptw_pre_status == 1)
                                            {{ __('ptw.option_yes') }}
                                        @elseif($savedItem->ptw_pre_status == 2)
                                            {{ __('ptw.option_no') }}
                                        @else
                                            NA
                                        @endif
                                    @else
                                        -
                                    @endif
                                </td>

                                <!-- EVIDENCE -->
                                <td class="center">

                                    @if ($existingImages && $existingImages->count() > 0)
                                        @foreach ($existingImages as $img)
                                            @php
                                                $filePath = $img->ptw_pre_file_path;
                                                $ext = strtolower(pathinfo($filePath, PATHINFO_EXTENSION));
                                            @endphp

                                            @if (in_array($ext, ['jpg', 'jpeg', 'png', 'gif']))
                                                <img src="{{ public_path($filePath) }}"
                                                    style="width:60px; height:60px; margin:2px;">
                                            @else
                                                {{ basename($filePath) }}<br>
                                            @endif
                                        @endforeach
                                    @else
                                        -
                                    @endif

                                </td>

                                <!-- REMARKS -->
                                <td>
                                    {{ $savedItem->ptw_pre_remarks ?? '-' }}
                                </td>

                            </tr>
                        @endforeach
                    @endif
                @endforeach

            </tbody>
        </table>

        {{-- HIRA Table --}}
        <table class="pdf-table">
            <thead>
                <tr>
                    <th style="width:20%" class="section-header">{{ __('ptw.label_hira_number') }}</th>
                    <th style="width:50%" class="section-header">{{ __('ptw.label_description') }}</th>
                    <th style="width:30%" class="section-header">{{ __('ptw.col_image_document') }}</th>
                </tr>
            </thead>

            <tbody>
                @php $hasData = false; @endphp

                @foreach ($ptw_hira as $hira)
                    @if ($selectedHiraIds->contains($hira->id))
                        @php
                            $hasData = true;
                            $filePath = $hira->hira_image ?? null;
                            $ext = $filePath ? strtolower(pathinfo($filePath, PATHINFO_EXTENSION)) : null;
                        @endphp

                        <tr>
                            <td class="center">{{ $hira->hira }}</td>

                            <td>{{ strip_tags($hira->desc) ?? '-' }}</td>

                            <td class="center">
                                @if ($filePath)
                                    @if (in_array($ext, ['jpg', 'jpeg', 'png', 'gif']))
                                        <img src="{{ public_path($filePath) }}" class="pdf-image">
                                    @else
                                        {{ basename($filePath) }}
                                    @endif
                                @else
                                    -
                                @endif
                            </td>
                        </tr>
                    @endif
                @endforeach

                @if (!$hasData)
                    <tr>
                        <td colspan="3" class="center">{{ __('ptw.no_hira_data') }}</td>
                    </tr>
                @endif
            </tbody>
        </table>

        {{-- Work Location Document --}}
        <table class="pdf-section-title">
            <tr>
                <td>{{ __('ptw.section_work_location_doc') }}</td>
            </tr>
        </table>

        <table class="pdf-table no-break">
            <tbody>
                <tr>
                    <td class="pdf-image-holder">

                        @if (!empty($ptw_excavation_img_work))

                            @php
                                $docPath = $ptw_excavation_img_work->ptw_pre_file_path ?? '';
                                $docName =
                                    $ptw_excavation_img_work->ptw_pre_filename ??
                                    ($ptw_excavation_img_work->ptw_pre_file_name ?? '');
                                $docExt = strtolower(pathinfo($docName, PATHINFO_EXTENSION));
                                $fullPath = $docPath ? public_path($docPath) : '';
                            @endphp

                            @if ($fullPath)

                                {{-- IMAGE --}}
                                @if (in_array($docExt, ['jpg', 'jpeg', 'png', 'gif']))
                                    <img src="{{ $fullPath }}" class="pdf-image-large">

                                    {{-- PDF --}}
                                @elseif ($docExt === 'pdf')
                                    <div class="pdf-doc-name">
                                        📄 {{ $docName }}
                                    </div>

                                    {{-- OTHER FILE --}}
                                @else
                                    <div class="pdf-doc-name">
                                        {{ $docName }}
                                    </div>
                                @endif
                            @else
                                <div class="pdf-doc-name">N/A</div>
                            @endif
                        @else
                            <div class="pdf-doc-name">N/A</div>
                        @endif

                    </td>
                </tr>
            </tbody>
        </table>

        {{-- Other Document Upload --}}
        @if ($ptw_excavation_img_oth && $ptw_excavation_img_oth->count())

            <table class="pdf-section-title">
                <tr>
                    <td>{{ __('ptw.section_other_doc_upload') }}</td>
                </tr>
            </table>

            <table class="pdf-table no-break">
                <tbody>
                    <tr>
                        <td>

                            <table class="pdf-doc-table">
                                <tr>
                                    @foreach ($ptw_excavation_img_oth as $key => $doc)
                                        @php
                                            $filePath = $doc->ptw_pre_file_path ?? '';
                                            $fileName = $doc->ptw_pre_filename ?? '';
                                            $ext = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
                                            $fullPath = $filePath ? public_path($filePath) : '';
                                        @endphp

                                        <td class="pdf-doc-cell">
                                            <div class="pdf-doc-box">

                                                {{-- IMAGE --}}
                                                @if (in_array($ext, ['jpg', 'jpeg', 'png', 'gif']))
                                                    <img src="{{ $fullPath }}" class="pdf-image-large">

                                                    {{-- PDF --}}
                                                @elseif ($ext === 'pdf')
                                                    <div class="pdf-doc-name">📄 {{ $fileName }}</div>

                                                    {{-- OTHER FILE --}}
                                                @else
                                                    <div class="pdf-doc-name">{{ $fileName }}</div>
                                                @endif

                                            </div>
                                        </td>

                                        {{-- NEW ROW AFTER EVERY 3 ITEMS --}}
                                        @if (($key + 1) % 3 == 0)
                                </tr>
                                <tr>
        @endif
        @endforeach
        </tr>
        </table>

        </td>
        </tr>
        </tbody>
        </table>
    @else
        <table class="pdf-table">
            <tr>
                <td class="center">{{ __('ptw.no_documents_available') }}</td>
            </tr>
        </table>
        @endif

        {{-- Permit Reviewer Approval Log --}}
        @if (isset($reviewer_log) && $reviewer_log->count())

            <table class="pdf-section-title">
                <tr>
                    <td>{{ __('ptw.section_reviewer_log') }}</td>
                </tr>
            </table>

            @foreach ($reviewer_log as $approval)
                <table class="pdf-log-table">
                    <tbody>

                        <tr>
                            <td class="label">{{ __('ptw.label_status') }}</td>
                            <td class="colon">:</td>
                            <td class="value">
                                @if ($approval->approval_type_id == 1)
                                    {{ __('ptw.badge_approved') }}
                                @elseif ($approval->approval_type_id == 2)
                                    {{ __('ptw.badge_rejected') }}
                                @elseif ($approval->approval_type_id == 7)
                                    {{ __('ptw.badge_reopened') }}
                                @endif
                            </td>

                            <td class="label">{{ __('ptw.label_date_and_time') }}</td>
                            <td class="colon">:</td>
                            <td class="value">
                                {{ $approval->approver_report_dt ? Displaydatetimeformat($approval->approver_report_dt) : '-' }}
                            </td>
                        </tr>

                        <tr>
                            <td class="label">{{ __('ptw.label_action_by') }}</td>
                            <td class="colon">:</td>
                            <td class="value">
                                {{ getUsername($approval->approver_login_id) ?? '-' }}
                            </td>

                            <td class="label">
                                @if ($approval->approval_type_id == 2)
                                    {{ __('ptw.label_rejected_reason') }}
                                @elseif ($approval->approval_type_id == 1)
                                    {{ __('ptw.label_approved_reason') }}
                                @elseif ($approval->approval_type_id == 7)
                                    {{ __('ptw.label_reopen_reason') }}
                                @endif
                            </td>
                            <td class="colon">:</td>
                            <td class="value">{{ $approval->fk_approver_app_desc }}</td>
                        </tr>

                        @php
                            $images = $getreviewImage->where('fk_ca_log_id', $approval->ptw_app_auto_id);
                        @endphp

                        @if ($images->count())
                            <tr>
                                <td class="label">{{ __('ptw.label_uploaded_images') }}</td>
                                <td class="colon">:</td>
                                <td colspan="4">
                                    <table class="pdf-image-table">
                                        <tr>
                                            @foreach ($images as $key => $img)
                                                @php
                                                    $path = public_path($img->ptw_pre_file_path);
                                                    $ext = strtolower(
                                                        pathinfo($img->ptw_pre_filename, PATHINFO_EXTENSION),
                                                    );
                                                @endphp

                                                <td class="pdf-image-cell">
                                                    @if (in_array($ext, ['jpg', 'jpeg', 'png', 'gif', 'bmp', 'webp']))
                                                        <img src="{{ $path }}" class="pdf-image">
                                                    @else
                                                        <div class="pdf-doc-name">{{ $img->ptw_pre_filename }}</div>
                                                    @endif
                                                </td>

                                                @if (($key + 1) % 4 == 0)
                                        </tr>
                                        <tr>
                        @endif
            @endforeach
            </tr>
            </table>
            </td>
            </tr>
        @endif

        </tbody>
        </table>
        @endforeach
        @endif

        {{-- Permit Approver Approval Log --}}
        @if (isset($approver_log) && $approver_log->count())

            <table class="pdf-section-title">
                <tr>
                    <td>{{ __('ptw.section_approver_log') }}</td>
                </tr>
            </table>

            @foreach ($approver_log as $approval)
                <table class="pdf-log-table">
                    <tbody>

                        <tr>
                            <td class="label">{{ __('ptw.label_status') }}</td>
                            <td class="colon">:</td>
                            <td class="value">
                                @if ($approval->approval_type_id == 3)
                                    {{ __('ptw.badge_approved') }}
                                @elseif ($approval->approval_type_id == 4)
                                    {{ __('ptw.badge_rejected') }}
                                @elseif ($approval->approval_type_id == 7)
                                    {{ __('ptw.badge_reopened') }}
                                @endif
                            </td>

                            <td class="label">{{ __('ptw.label_date_and_time') }}</td>
                            <td class="colon">:</td>
                            <td class="value">
                                {{ $approval->approver_report_dt ? Displaydatetimeformat($approval->approver_report_dt) : '-' }}
                            </td>
                        </tr>

                        <tr>
                            <td class="label">{{ __('ptw.label_action_by') }}</td>
                            <td class="colon">:</td>
                            <td class="value">
                                {{ getUsername($approval->approver_login_id) ?? '-' }}
                            </td>

                            <td class="label">
                                @if ($approval->approval_type_id == 4)
                                    {{ __('ptw.label_rejected_reason') }}
                                @elseif ($approval->approval_type_id == 3)
                                    {{ __('ptw.label_approved_reason') }}
                                @elseif ($approval->approval_type_id == 7)
                                    {{ __('ptw.label_reopen_reason') }}
                                @endif
                            </td>
                            <td class="colon">:</td>
                            <td class="value">
                                {{ $approval->fk_approver_app_desc }}
                            </td>
                        </tr>

                        @php
                            $images = $getapproverImage->where('fk_ca_log_id', $approval->ptw_app_auto_id);
                        @endphp

                        @if ($images->count())
                            <tr>
                                <td class="label">{{ __('ptw.label_uploaded_images') }}</td>
                                <td class="colon">:</td>
                                <td colspan="4">
                                    <table class="pdf-image-table">
                                        <tr>
                                            @foreach ($images as $key => $img)
                                                @php
                                                    $filePath = public_path($img->ptw_pre_file_path);
                                                    $ext = strtolower(
                                                        pathinfo($img->ptw_pre_filename, PATHINFO_EXTENSION),
                                                    );
                                                @endphp

                                                <td class="pdf-image-cell">
                                                    @if (in_array($ext, ['jpg', 'jpeg', 'png', 'gif', 'bmp', 'webp']))
                                                        <img src="{{ $filePath }}" class="pdf-image">
                                                    @else
                                                        <div class="pdf-doc-name">
                                                            {{ $img->ptw_pre_filename }}
                                                        </div>
                                                    @endif
                                                </td>

                                                @if (($key + 1) % 4 == 0)
                                        </tr>
                                        <tr>
                        @endif
            @endforeach
            </tr>
            </table>
            </td>
            </tr>
        @endif

        </tbody>
        </table>
        @endforeach
        @endif

        {{-- Permit Closure Log --}}
        @if (isset($final_log) && $final_log->count())

            <table class="pdf-section-title">
                <tr>
                    <td>{{ __('ptw.section_closure_log') }}</td>
                </tr>
            </table>

            @foreach ($final_log as $approval)
                <table class="pdf-log-table">
                    <tbody>

                        <tr>
                            <td class="label">{{ __('ptw.label_status') }}</td>
                            <td class="colon">:</td>
                            <td class="value">
                                @if ($approval->approval_type_id == 5)
                                    {{ __('ptw.badge_close_permit') }}
                                @elseif ($approval->approval_type_id == 6)
                                    {{ __('ptw.badge_stop_permit') }}
                                @elseif ($approval->approval_type_id == 7)
                                    {{ __('ptw.badge_reopened') }}
                                @endif
                            </td>

                            <td class="label">{{ __('ptw.label_date_and_time') }}</td>
                            <td class="colon">:</td>
                            <td class="value">
                                {{ $approval->approver_report_dt ? Displaydatetimeformat($approval->approver_report_dt) : '-' }}
                            </td>
                        </tr>

                        <tr>
                            <td class="label">{{ __('ptw.label_action_by') }}</td>
                            <td class="colon">:</td>
                            <td class="value">
                                {{ getUsername($approval->approver_login_id) ?? '-' }}
                            </td>

                            <td class="label">
                                @if ($approval->approval_type_id == 6)
                                    {{ __('ptw.label_stopped_reason') }}
                                @elseif ($approval->approval_type_id == 5)
                                    {{ __('ptw.label_closed_reason') }}
                                @elseif ($approval->approval_type_id == 7)
                                    {{ __('ptw.label_reopen_reason') }}
                                @endif
                            </td>
                            <td class="colon">:</td>
                            <td class="value">
                                {{ $approval->fk_approver_app_desc }}
                            </td>
                        </tr>

                        @php
                            $images = $getfinalImage->where('fk_ca_log_id', $approval->ptw_app_auto_id);
                        @endphp

                        @if ($images->count())
                            <tr>
                                <td class="label">{{ __('ptw.label_uploaded_images') }}</td>
                                <td class="colon">:</td>
                                <td colspan="4">
                                    <table class="pdf-image-table">
                                        <tr>
                                            @foreach ($images as $key => $img)
                                                @php
                                                    $filePath = public_path($img->ptw_pre_file_path);
                                                    $ext = strtolower(
                                                        pathinfo($img->ptw_pre_filename, PATHINFO_EXTENSION),
                                                    );
                                                @endphp

                                                <td class="pdf-image-cell">
                                                    @if (in_array($ext, ['jpg', 'jpeg', 'png', 'gif', 'bmp', 'webp']))
                                                        <img src="{{ $filePath }}" class="pdf-image">
                                                    @else
                                                        <div class="pdf-doc-name">
                                                            {{ $img->ptw_pre_filename }}
                                                        </div>
                                                    @endif
                                                </td>

                                                @if (($key + 1) % 4 == 0)
                                        </tr>
                                        <tr>
                        @endif
            @endforeach
            </tr>
            </table>
            </td>
            </tr>
        @endif

        </tbody>
        </table>
        @endforeach
        @endif

    </div>
@endsection
