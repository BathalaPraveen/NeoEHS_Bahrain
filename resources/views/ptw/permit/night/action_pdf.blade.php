@extends('admin.layouts.pdf-layout')
@section('title', __('ptw.night_permit_pdf'))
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
                    {{ __('ptw.view_night_permit') }}
                </td>
            </tr>
        </table>

        <table class="info-table">
            <tr>
                <td colspan="6" class="section-header">{{ __('common.basic_detail') }}</td>
            </tr>

            <tr>
                <td class="label">{{ __('ptw.label_ptw_id') }}</td>
                <td class="colon">:</td>
                <td class="value">
                    {{ $ptw_night_main->ptw_unique_id }}
                </td>

                <td class="label">{{ __('common.reporter_name') }}</td>
                <td class="colon">:</td>
                <td class="value">
                    {{ getUsername($ptw_night_main->ptw_reporter_id) }}
                </td>
            </tr>

            <tr>
                <td class="label">{{ __('ptw.label_reporter_designation') }}</td>
                <td class="colon">:</td>
                <td class="value">
                    {{ getDesignationname($ptw_night_main->ptw_reporter_id) }}
                </td>

                <td class="label">{{ __('ptw.label_reported_date_time') }}</td>
                <td class="colon">:</td>
                <td class="value">
                    {{ Displaydatetimeformat($ptw_night_main->ptw_report_datetime) }}
                </td>
            </tr>
        </table>

        <table class="info-table">
            <tr>
                <td colspan="6" class="section-header">{{ __('common.operating_management_details') }}</td>
            </tr>

            <tr>
                <td class="label">{{ __('common.company_name') }}</td>
                <td class="colon">:</td>
                <td class="value">
                    {{ getCompanyname($ptw_night_main->ptw_comp_id) }}
                </td>

                <td class="label">{{ __('common.loc_name') }}</td>
                <td class="colon">:</td>
                <td class="value">
                    {{ getLocationname($ptw_night_main->ptw_loc_id) }}
                </td>
            </tr>

            <tr>
                <td class="label">{{ __('common.unit_name') }}</td>
                <td class="colon">:</td>
                <td class="value">
                    {{ getUnitname($ptw_night_main->ptw_unit_id) }}
                </td>

                <td class="label">{{ __('common.dept_name') }}</td>
                <td class="colon">:</td>
                <td class="value">
                    {{ getDepartment($ptw_night_main->ptw_dept_id) }}
                </td>
            </tr>

            <tr>
                <td class="label">{{ __('ptw.label_project') }}</td>
                <td class="colon">:</td>
                <td class="value">
                    {{ getProjectname($ptw_night_main->ptw_project_id) }}
                </td>

                <td class="label">{{ __('ptw.label_specific_area') }}</td>
                <td class="colon">:</td>
                <td class="value">
                    {{ $ptw_night_main->ptw_exact_location }}
                </td>
            </tr>

            <tr>
                <td class="label">{{ __('ptw.label_approver') }}</td>
                <td class="colon">:</td>
                <td class="value">
                    {{ implode(', ', array_map(fn($id) => getUsername($id), explode(',', $ptw_night_main->ptw_approved_by))) }}
                </td>

                <td class="label">{{ __('ptw.label_date_of_permit') }}</td>
                <td class="colon">:</td>
                <td class="value">
                    {{ Displaydateformat($ptw_night_main->ptw_date) }}
                </td>
            </tr>

            <tr>
                <td class="label">{{ __('ptw.label_valid_from') }}</td>
                <td class="colon">:</td>
                <td class="value">
                    {{ Displaytimeformat($ptw_night_main->ptw_valid_from) }}
                </td>

                <td class="label">{{ __('ptw.label_valid_to') }}</td>
                <td class="colon">:</td>
                <td class="value">
                    {{ Displaytimeformat($ptw_night_main->ptw_valid_to) }}
                </td>
            </tr>

            <tr>
                <td class="label">{{ __('ptw.label_permit_work_description') }}</td>
                <td class="colon">:</td>
                <td class="value" colspan="4">
                    {!! $ptw_night_main->ptw_desc !!}
                </td>
            </tr>
            <tr>
                <td class="label">{{ __('ptw.label_name_of_safety_sup') }}</td>
                <td class="colon">:</td>
                <td class="value">
                    {{ getUsername($ptw_night_main->ptw_safety_sup_id) }}
                </td>

                <td class="label">{{ __('ptw.label_electrician') }}</td>
                <td class="colon">:</td>
                <td class="value">
                    {{ getUsername($ptw_night_main->ptw_electrician_id) }}
                </td>
            </tr>
            <tr>
                <td class="label">{{ __('ptw.label_name_of_project_eng') }}</td>
                <td class="colon">:</td>
                <td class="value">
                    {{ getUsername($ptw_night_main->ptw_project_eng_id) }}
                </td>

                <td class="label">{{ __('ptw.label_sufficient_lighting') }}</td>
                <td class="colon">:</td>
                <td class="value">
                    {{ $ptw_night_main->ptw_sufficient_lighting ? __('common.yes') : __('common.no') }}
                </td>
            </tr>
            <tr>
                <td class="label">{{ __('ptw.label_area_cleaned') }}</td>
                <td class="colon">:</td>
                <td class="value">
                    {{ $ptw_night_main->ptw_area_cleaned ? __('common.yes') : __('common.no') }}
                </td>

                <td class="label">{{ __('ptw.label_emergency_vehicle') }}</td>
                <td class="colon">:</td>
                <td class="value">
                    {{ $ptw_night_main->ptw_emergency_vehicle ? __('common.yes') : __('common.no') }}
                </td>
            </tr>
            <tr>
                <td class="label">{{ __('ptw.label_vehicle_no') }}</td>
                <td class="colon">:</td>
                <td class="value">
                    {{ $ptw_night_main->ptw_vehicle_number }}
                </td>

                <td class="label">{{ __('ptw.label_emergency_driver_contact') }}</td>
                <td class="colon">:</td>
                <td class="value">
                    {{ $ptw_night_main->ptw_driver_contact }}
                </td>
            </tr>
        </table>

        <table class="pdf-table">
            <thead>
                <tr>
                    <th style="width:5%">{{ __('common.sno') }}</th>
                    <th style="width:35%">{{ __('ptw.col_work_activity') }}</th>
                    <th style="width:15%">{{ __('ptw.label_skilled_workers') }}</th>
                    <th style="width:15%">{{ __('ptw.label_unskilled_workers') }}</th>
                    <th style="width:30%">{{ __('ptw.label_foreman_contractor') }}</th>
                </tr>
            </thead>

            <tbody>

                @if ($items->count())
                    @php $slno = 1; @endphp

                    @foreach ($items as $item)
                        <tr>

                            {{-- S.NO --}}
                            <td class="center">
                                {{ $slno++ }}
                            </td>

                            {{-- WORK ACTIVITY --}}
                            <td>
                                {{ $item->ptw_work_activity ?? '-' }}
                            </td>

                            {{-- SKILLED --}}
                            <td class="center">
                                {{ $item->ptw_skilled_workers ?? 0 }}
                            </td>

                            {{-- UNSKILLED --}}
                            <td class="center">
                                {{ $item->ptw_unskilled_workers ?? 0 }}
                            </td>

                            {{-- FOREMAN --}}
                            <td>
                                {{ $item->ptw_foreman_name ?? '-' }}
                            </td>

                        </tr>
                    @endforeach
                @else
                    <tr>
                        <td colspan="5" class="center">
                            {{ __('common.nodata') }}
                        </td>
                    </tr>
                @endif

            </tbody>
        </table>


        <div class="pdf-spacer"></div>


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

        <table class="pdf-section-title">
            <tr>
                <td>{{ __('ptw.work_location_document_upload') }}</td>
            </tr>
        </table>

        <table class="pdf-table no-break">
            <tbody>
                <tr>
                    <td class="pdf-image-holder">

                        @if (!empty($ptw_night_img_work))

                            @php
                                $docPath = $ptw_night_img_work->ptw_pre_file_path ?? '';
                                $docName =
                                    $ptw_night_img_work->ptw_pre_filename ??
                                    ($ptw_night_img_work->ptw_pre_file_name ?? '');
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

        @if ($ptw_night_img_oth && $ptw_night_img_oth->count())

            <table class="pdf-section-title">
                <tr>
                    <td>{{ __('ptw.other_document_upload') }}</td>
                </tr>
            </table>

            <table class="pdf-table no-break">
                <tbody>
                    <tr>
                        <td>

                            <table class="pdf-doc-table">
                                <tr>
                                    @foreach ($ptw_night_img_oth as $key => $doc)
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

                            <td class="label">{{ __('common.date_time') }}</td>
                            <td class="colon">:</td>
                            <td class="value">
                                {{ $approval->approver_report_dt ? Displaydatetimeformat($approval->approver_report_dt) : '-' }}
                            </td>
                        </tr>

                        <tr>
                            <td class="label">{{ __('common.action_by') }}</td>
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

        @if (isset($approver_log) && $approver_log->count())

            <table class="pdf-section-title">
                <tr>
                    <td>{{ __('ptw.section_approver_log') }}</td>
                </tr>
            </table>

            @foreach ($approver_log as $approval)
                <table class="pdf-log-table">
                    <tbody>

                        {{-- STATUS + DATE --}}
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

                            <td class="label">{{ __('common.date_time') }}</td>
                            <td class="colon">:</td>
                            <td class="value">
                                {{ $approval->approver_report_dt ? Displaydatetimeformat($approval->approver_report_dt) : '-' }}
                            </td>
                        </tr>

                        {{-- ACTION BY + REASON --}}
                        <tr>
                            <td class="label">{{ __('common.action_by') }}</td>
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

                        {{-- UPLOADED IMAGES --}}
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

        @if (isset($final_log) && $final_log->count())

            <table class="pdf-section-title">
                <tr>
                    <td>{{ __('ptw.section_closure_log') }}</td>
                </tr>
            </table>

            @foreach ($final_log as $approval)
                <table class="pdf-log-table">
                    <tbody>

                        {{-- STATUS + DATE --}}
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

                            <td class="label">{{ __('common.date_time') }}</td>
                            <td class="colon">:</td>
                            <td class="value">
                                {{ $approval->approver_report_dt ? Displaydatetimeformat($approval->approver_report_dt) : '-' }}
                            </td>
                        </tr>

                        {{-- ACTION BY + REASON --}}
                        <tr>
                            <td class="label">{{ __('common.action_by') }}</td>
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

                        {{-- UPLOADED IMAGES --}}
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
