@extends('admin.layouts.pdf')
@section('title', 'Audit PDF')
@section('content')
    @push('style')
    @endpush
@section('content')
    <div class="clearfix"></div>
    <div class="content-body  default-height">
        <div class="container-fluid main-content">
            <!-- row -->
            <div class="row">
                <div class="col-12">
                    <div class="col-12">
                        <div class="card mb-2 p-2">
                        </div>
                        <div class="card">
                            <div class="card-body ">
                                <div class="row">
                                    <!-- Personal Details Card -->
                                    <table style="width: 100%;">
                                        <tr>
                                            <td style="text-align: right;">
                                                <h4 class="text-black" style="margin-bottom: 0;">
                                                    {{ $AuditReportData->audit_plan_id }}
                                                </h4>
                                            </td>
                                        </tr>
                                    </table>
                                    <div class="col-12">
                                        <div class="card-header m-0"
                                            style="background: #203669  !important;padding:10px;color:#ffffff;margin-top:10px;">
                                            <b>Reporter Details</b>
                                        </div>
                                        <div class="row" style="margin: 0;">
                                            <div class="col-12 table-responsive" style="margin-top: 0;">
                                                <table class="table"
                                                    style="width: 100%; border-collapse: collapse; border: 1px solid #ddd; margin-top: 0;">
                                                    <tbody>
                                                        <tr>
                                                            <td
                                                                style="width: 20%; text-align: left; padding: 8px; border: 1px solid #ddd;">
                                                                <b>ReporterName</b>
                                                            </td>
                                                            <td
                                                                style="width: 5%; text-align: center; padding: 8px; border: 1px solid #ddd;">
                                                                :</td>
                                                            <td
                                                                style="width: 25%; text-align: left; padding: 8px; border: 1px solid #ddd;">
                                                                {{ getUsername($AuditPlanData->audit_reporter_id) }}
                                                            </td>
                                                            <td
                                                                style="width: 20%; text-align: left; padding: 8px; border: 1px solid #ddd;">
                                                                <b>Reporter's Designation</b>
                                                            </td>
                                                            <td
                                                                style="width: 5%; text-align: center; padding: 8px; border: 1px solid #ddd;">
                                                                :</td>
                                                            <td
                                                                style="width: 25%; text-align: left; padding: 8px; border: 1px solid #ddd;">
                                                                {{ getDesignationname($AuditPlanData->audit_reporter_desg_id) }}
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td
                                                                style="width: 20%; text-align: left; padding: 8px; border: 1px solid #ddd;">
                                                                <b>Reported Date andTime</b>
                                                            </td>
                                                            <td
                                                                style="width: 5%; text-align: center; padding: 8px; border: 1px solid #ddd;">
                                                                :</td>
                                                            <td style="width: 75%; text-align: left; padding: 8px; border: 1px solid #ddd;"
                                                                colspan="4">
                                                                {{ Displaydatetimeformat($AuditPlanData->audit_report_datetime) }}
                                                            </td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-12">
                                        <div class="card-header m-0"
                                            style="background: #203669  !important;padding:10px;color:#ffffff;margin-top:10px;">
                                            <b>Operating Management Details</b>
                                        </div>
                                        <div class="row" style="margin: 0;">
                                            <div class="col-12 table-responsive" style="margin-top: 0;">
                                                <table class="table"
                                                    style="width: 100%; border-collapse: collapse; border: 1px solid #ddd; margin-top: 0;">
                                                    <tbody>
                                                      <tr>
                                                            <td style="width: 20%; text-align: left; padding: 8px; border: 1px solid #ddd;">
                                                                <b>{{ __('common.company_name') }}</b>
                                                            </td>
                                                            <td style="width: 5%; text-align: center; padding: 8px; border: 1px solid #ddd;">
                                                                :</td>
                                                            <td style="width: 25%; text-align: left; padding: 8px; border: 1px solid #ddd;">
                                                                {{ getCompanyname(isset($AuditPlanData->audit_com_id) ?
                                                                $AuditPlanData->audit_com_id : '-') }}
                                                            </td>
                                                            <td style="width: 20%; text-align: left; padding: 8px; border: 1px solid #ddd;">
                                                                <b>{{ __('common.loc_name') }}</b>
                                                            </td>
                                                            <td style="width: 5%; text-align: center; padding: 8px; border: 1px solid #ddd;">
                                                                :</td>
                                                            <td style="width: 25%; text-align: left; padding: 8px; border: 1px solid #ddd;">
                                                                {{ getLocationname(isset($AuditPlanData->audit_spec_loc_id)
                                                                ? $AuditPlanData->audit_spec_loc_id : '-') }}
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td style="width: 20%; text-align: left; padding: 8px; border: 1px solid #ddd;">
                                                                <b>{{ __('common.unit_name') }}</b>
                                                            </td>
                                                            <td style="width: 5%; text-align: center; padding: 8px; border: 1px solid #ddd;">
                                                                :</td>
                                                            <td style="width: 25%; text-align: left; padding: 8px; border: 1px solid #ddd;">
                                                                {{ getUnitname(isset($AuditPlanData->audit_loc_id)
                                                                ? $AuditPlanData->audit_loc_id : '-') }}
                                                            </td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="card p-3 mb-3">
                                        <div class="card-header m-0"
                                            style="background: #203669  !important;padding:10px;color:#ffffff;margin-top:10px;">
                                            <b>Audit Details</b>
                                        </div>

                                        <div class="row" style="margin: 0;">
                                            <div class="col-12 table-responsive" style="margin-top: 0;">
                                                <table class="table table-bordered" style="width: 100%; margin-bottom: 0;">
                                                    <tbody>
                                                        <tr>
                                                            <td
                                                                style="width: 20%; text-align: left; padding: 8px; border: 1px solid #ddd;">
                                                                <b>Audit ID</b>
                                                            </td>
                                                            <td
                                                                style="width: 5%; text-align: center; padding: 8px; border: 1px solid #ddd;">
                                                                :</td>
                                                            <td
                                                                style="width: 25%; text-align: left; padding: 8px; border: 1px solid #ddd;">
                                                                {{ $AuditPlanData->audit_id ? $AuditPlanData->audit_id : '-' }}
                                                            </td>
                                                            <td
                                                                style="width: 20%; text-align: left; padding: 8px; border: 1px solid #ddd;">
                                                                <b>Audit Type</b>
                                                            </td>
                                                            <td
                                                                style="width: 5%; text-align: center; padding: 8px; border: 1px solid #ddd;">
                                                                :</td>
                                                            <td
                                                                style="width: 25%; text-align: left; padding: 8px; border: 1px solid #ddd;">
                                                                {{ getAuditTypename(isset($AuditPlanData->audit_type) ? $AuditPlanData->audit_type : '-') }}
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td
                                                                style="width: 20%; text-align: left; padding: 8px; border: 1px solid #ddd;">
                                                                <b>Standards</b>
                                                            </td>
                                                            <td
                                                                style="width: 5%; text-align: center; padding: 8px; border: 1px solid #ddd;">
                                                                :</td>
                                                            <td style="width: 75%; text-align: left; padding: 8px; border: 1px solid #ddd;"
                                                                colspan="4">
                                                                {{ $AuditPlanData->standards ? $AuditPlanData->standards : '-' }}
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td
                                                                style="width: 20%; text-align: left; padding: 8px; border: 1px solid #ddd;">
                                                                <b>Scope</b>
                                                            </td>
                                                            <td
                                                                style="width: 5%; text-align: center; padding: 8px; border: 1px solid #ddd;">
                                                                :</td>
                                                            <td style="width: 75%; text-align: left; padding: 8px; border: 1px solid #ddd;"
                                                                colspan="4">
                                                                {!! $AuditPlanData->scope !!}
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td
                                                                style="width: 20%; text-align: left; padding: 8px; border: 1px solid #ddd;">
                                                                <b>Criteria</b>
                                                            </td>
                                                            <td
                                                                style="width: 5%; text-align: center; padding: 8px; border: 1px solid #ddd;">
                                                                :</td>
                                                            <td style="width: 75%; text-align: left; padding: 8px; border: 1px solid #ddd;"
                                                                colspan="4">
                                                                {!!$AuditPlanData->criteria !!}
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td
                                                                style="width: 20%; text-align: left; padding: 8px; border: 1px solid #ddd;">
                                                                <b>Objective</b>
                                                            </td>
                                                            <td
                                                                style="width: 5%; text-align: center; padding: 8px; border: 1px solid #ddd;">
                                                                :</td>
                                                            <td style="width: 75%; text-align: left; padding: 8px; border: 1px solid #ddd;"
                                                                colspan="4">
                                                                {!! $AuditPlanData->objective !!}
                                                            </td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                        <div class="col-12">
                                            <div class="card-header m-0"
                                                style="background: #203669  !important;padding:10px;color:#ffffff;margin-top:10px;">
                                                <b>Audit Operational Details</b>
                                            </div>
                                            <div class="row" style="margin: 0;">
                                                <div class="col-12 table-responsive" style="margin-top: 0;">
                                                    <table class="table"
                                                        style="width: 100%; border-collapse: collapse; border: 1px solid #ddd; margin-top: 0;">
                                                        <tbody>
                                                            <tr>
                                                                <td
                                                                    style="width: 20%; text-align: left; padding: 8px; border: 1px solid #ddd;">
                                                                    <b>Department</b>
                                                                </td>
                                                                <td
                                                                    style="width: 5%; text-align: center; padding: 8px; border: 1px solid #ddd;">
                                                                    :</td>
                                                                <td
                                                                    style="width: 25%; text-align: left; padding: 8px; border: 1px solid #ddd;">
                                                                    {{ getDepartment($AuditReportData->audit_dept_id) ?? '-' }}
                                                                </td>
                                                                <td
                                                                    style="width: 20%; text-align: left; padding: 8px; border: 1px solid #ddd;">
                                                                    <b>Start Date</b>
                                                                </td>
                                                                <td
                                                                    style="width: 5%; text-align: center; padding: 8px; border: 1px solid #ddd;">
                                                                    :</td>
                                                                <td
                                                                    style="width: 25%; text-align: left; padding: 8px; border: 1px solid #ddd;">
                                                                    {{ Displaydateformat($AuditReportData->start_date) ?? '-' }}
                                                                </td>
                                                            </tr>
                                                            <tr>
                                                                <td
                                                                    style="width: 20%; text-align: left; padding: 8px; border: 1px solid #ddd;">
                                                                    <b>End Date</b>
                                                                </td>
                                                                <td
                                                                    style="width: 5%; text-align: center; padding: 8px; border: 1px solid #ddd;">
                                                                    :</td>
                                                                <td
                                                                    style="width: 25%; text-align: left; padding: 8px; border: 1px solid #ddd;">
                                                                    {{ Displaydateformat($AuditReportData->end_date) ?? '-' }}
                                                                </td>
                                                                <td
                                                                    style="width: 20%; text-align: left; padding: 8px; border: 1px solid #ddd;">
                                                                    <b>Time</b>
                                                                </td>
                                                                <td
                                                                    style="width: 5%; text-align: center; padding: 8px; border: 1px solid #ddd;">
                                                                    :</td>
                                                                <td
                                                                    style="width: 25%; text-align: left; padding: 8px; border: 1px solid #ddd;">
                                                                    {{ Displaytimeformat($AuditReportData->time) ?? '-' }}
                                                                </td>
                                                            </tr>
                                                            <tr>
                                                                <td
                                                                    style="width: 20%; text-align: left; padding: 8px; border: 1px solid #ddd;">
                                                                    <b>Auditor</b>
                                                                </td>
                                                                <td
                                                                    style="width: 5%; text-align: center; padding: 8px; border: 1px solid #ddd;">
                                                                    :</td>
                                                                <td
                                                                    style="width: 25%; text-align: left; padding: 8px; border: 1px solid #ddd;">
                                                                    {{ implode(', ', array_map(fn($id) => getUsername($id), explode(',', $AuditReportData->auditor))) }}
                                                                </td>
                                                                <td
                                                                    style="width: 20%; text-align: left; padding: 8px; border: 1px solid #ddd;">
                                                                    <b>Lead Auditor</b>
                                                                </td>
                                                                <td
                                                                    style="width: 5%; text-align: center; padding: 8px; border: 1px solid #ddd;">
                                                                    :</td>
                                                                <td
                                                                    style="width: 25%; text-align: left; padding: 8px; border: 1px solid #ddd;">
                                                                    {{ $AuditReportData->lead_auditor ? getUsername($AuditReportData->lead_auditor) : '-' }}
                                                                </td>
                                                            </tr>
                                                            <tr>
                                                                <td
                                                                    style="width: 20%; text-align: left; padding: 8px; border: 1px solid #ddd;">
                                                                    <b>Auditee</b>
                                                                </td>
                                                                <td
                                                                    style="width: 5%; text-align: center; padding: 8px; border: 1px solid #ddd;">
                                                                    :</td>
                                                                <td
                                                                    style="width: 25%; text-align: left; padding: 8px; border: 1px solid #ddd;">
                                                                    {{ implode(', ', array_map(fn($id) => getUsername($id), explode(',', $AuditReportData->auditee))) }}
                                                                </td>
                                                                <td
                                                                    style="width: 20%; text-align: left; padding: 8px; border: 1px solid #ddd;">
                                                                    <b>Lead Auditee</b>
                                                                </td>
                                                                <td
                                                                    style="width: 5%; text-align: center; padding: 8px; border: 1px solid #ddd;">
                                                                    :</td>
                                                                <td
                                                                    style="width: 25%; text-align: left; padding: 8px; border: 1px solid #ddd;">
                                                                    {{ $AuditReportData->lead_auditee ? getUsername($AuditReportData->lead_auditee) : '-' }}
                                                                </td>
                                                            </tr>
                                                            <tr>
                                                                <td
                                                                    style="width: 20%; text-align: left; padding: 8px; border: 1px solid #ddd;">
                                                                    <b>Comment</b>
                                                                </td>
                                                                <td
                                                                    style="width: 5%; text-align: center; padding: 8px; border: 1px solid #ddd;">
                                                                    :</td>
                                                                <td style="width: 25%; text-align: left; padding: 8px; border: 1px solid #ddd;"
                                                                    colspan="4">
                                                                    {{ $AuditReportData->comments ? $AuditReportData->comments : '-' }}
                                                                </td>
                                                            </tr>
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div>
                                        </div>
                                        @if ($AuditReportData->audit_plan_app_status >= 7)
                                            <div class="col-12">
                                                <div class="card-header m-0 "
                                                    style="background: #17a2b8  !important;padding:10px;color:#ffffff;margin-top:10px;">
                                                    <b>Audit Report Form</b>
                                                </div>
                                                @if ($audit_ca->count() > 0 && $AuditReportData->req_ca == 1)
                                                    <div class="col-12">
                                                        <div class="card-header m-0"
                                                            style="background: #203669 !important; padding:10px; color:#ffffff; margin-top:10px;">
                                                            <b>Required Corrective Action</b>
                                                        </div>
                                                        <table
                                                            style="width: 100%; border-collapse: collapse; border: 1px solid #ddd; margin-top: 10px;">
                                                            <thead>
                                                                <tr>
                                                                    <th
                                                                        style="border: 1px solid #ddd; padding: 8px; text-align: center;">
                                                                        S.No</th>
                                                                    <th
                                                                        style="border: 1px solid #ddd; padding: 8px; text-align: center;">
                                                                        Non Conformity</th>
                                                                    <th
                                                                        style="border: 1px solid #ddd; padding: 8px; text-align: center;">
                                                                        Description</th>
                                                                    <th
                                                                        style="border: 1px solid #ddd; padding: 8px; text-align: center;">
                                                                        Image</th>
                                                                    <th
                                                                        style="border: 1px solid #ddd; padding: 8px; text-align: center;">
                                                                        Send Atar</th>
                                                                    <th
                                                                        style="border: 1px solid #ddd; padding: 8px; text-align: center;">
                                                                        Action By</th>
                                                                    <th
                                                                        style="border: 1px solid #ddd; padding: 8px; text-align: center;">
                                                                        Target Date</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody>
                                                                @foreach ($audit_ca as $index => $capa)
                                                                    @php
                                                                        $row = $index + 1;
                                                                        $nc_types = ['Critical', 'Major', 'Minor'];
                                                                    @endphp
                                                                    <tr>
                                                                        <td
                                                                            style="border: 1px solid #ddd; padding: 8px; text-align: center;">
                                                                            {{ $row }}</td>
                                                                        <td
                                                                            style="border: 1px solid #ddd; padding: 8px; text-align: center;">
                                                                            {{ $nc_types[$capa->nc_type] ?? '-' }}</td>
                                                                        <td style="border: 1px solid #ddd; padding: 8px;">
                                                                            {{ $capa->nc_description ?? '-' }}</td>
                                                                        <td
                                                                            style="border: 1px solid #ddd; padding: 8px; text-align: center;">
                                                                            @if ($capa->nc_image)
                                                                                <img src="{{ asset('/' . $capa->nc_image) }}"
                                                                                    style="max-width: 100px; max-height: 100px;" />
                                                                            @else
                                                                                -
                                                                            @endif
                                                                        </td>
                                                                        <td
                                                                            style="border: 1px solid #ddd; padding: 8px; text-align: center;">
                                                                            {{ $capa->send_atar == 1 ? 'Yes' : 'No' }}
                                                                        </td>
                                                                        <td style="border: 1px solid #ddd; padding: 8px;">
                                                                            {{ getUsername($capa->action_by) ?? '-' }}</td>
                                                                        <td
                                                                            style="border: 1px solid #ddd; padding: 8px; text-align: center;">
                                                                            {{ Displaydateformat($capa->target_date) ?? '-' }}
                                                                        </td>
                                                                    </tr>
                                                                @endforeach
                                                            </tbody>
                                                        </table>
                                                    </div>
                                                @endif
                                                @if ($audit_other_recom_rep->count() > 0)
                                                    <div class="col-12" style="margin-top: 10px;">
                                                        <div class="card-header m-0"
                                                            style="background: #203669 !important; padding:10px; color:#ffffff;">
                                                            <b>Recommendation For Continual Improvement</b>
                                                        </div>
                                                        <table
                                                            style="width: 100%; border-collapse: collapse; border: 1px solid #ddd; margin-top:10px;">
                                                            <thead>
                                                                <tr>
                                                                    <th
                                                                        style="width: 5%; border: 1px solid #ddd; padding: 8px; text-align: center;">
                                                                        S.No</th>
                                                                    <th
                                                                        style="width: 60%; border: 1px solid #ddd; padding: 8px; text-align: left;">
                                                                        Description</th>
                                                                    <th
                                                                        style="width: 20%; border: 1px solid #ddd; padding: 8px; text-align: left;">
                                                                        Action By</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody>
                                                                @foreach ($audit_other_recom_rep as $index => $item)
                                                                    @php
                                                                        $row = $index + 1;
                                                                    @endphp
                                                                    <tr>
                                                                        <td
                                                                            style="border: 1px solid #ddd; padding: 8px; text-align: center;">
                                                                            {{ $row }}</td>
                                                                        <td
                                                                            style="border: 1px solid #ddd; padding: 8px; text-align: left;">
                                                                            {{ $item->nc_details_desc ?? '-' }}</td>
                                                                        <td
                                                                            style="border: 1px solid #ddd; padding: 8px; text-align: left;">
                                                                            {{ getUsername($item->action_by) ?? '-' }}</td>
                                                                    </tr>
                                                                @endforeach
                                                            </tbody>
                                                        </table>
                                                    </div>
                                                @endif
                                                @if ($audit_other_folow_rep->count() > 0)
                                                    <div class="col-12" style="margin-top: 10px;">
                                                        <div class="card-header m-0"
                                                            style="background: #203669 !important; padding:10px; color:#ffffff;">
                                                            <b>Follow Up Action</b>
                                                        </div>
                                                        <table
                                                            style="width: 100%; border-collapse: collapse; border: 1px solid #ddd; margin-top: 10px;">
                                                            <thead>
                                                                <tr>
                                                                    <th
                                                                        style="width: 5%; border: 1px solid #ddd; padding: 8px; text-align: center;">
                                                                        S.No</th>
                                                                    <th
                                                                        style="width: 60%; border: 1px solid #ddd; padding: 8px; text-align: left;">
                                                                        Description</th>
                                                                    <th
                                                                        style="width: 20%; border: 1px solid #ddd; padding: 8px; text-align: left;">
                                                                        Action By</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody>
                                                                @foreach ($audit_other_folow_rep as $index => $item)
                                                                    <tr>
                                                                        <td
                                                                            style="border: 1px solid #ddd; padding: 8px; text-align: center;">
                                                                            {{ $index + 1 }}</td>
                                                                        <td style="border: 1px solid #ddd; padding: 8px;">
                                                                            {{ $item->nc_details_desc ?? '-' }}</td>
                                                                        <td style="border: 1px solid #ddd; padding: 8px;">
                                                                            {{ getUsername($item->action_by) ?? '-' }}</td>
                                                                    </tr>
                                                                @endforeach
                                                            </tbody>
                                                        </table>
                                                    </div>
                                                @endif
                                                @if (!empty($AuditReportData->nc_overall_cmd))
                                                    <div class="col-12" style="margin-top: 10px;">
                                                        <div class="card-header m-0"
                                                            style="background: #203669 !important; padding:10px; color:#ffffff;">
                                                            <b>Overall Remark</b>
                                                        </div>
                                                        <table
                                                            style="width: 100%; border-collapse: collapse; border: 1px solid #ddd; margin-top: 10px;">
                                                            <thead>
                                                                <tr>
                                                                    <th
                                                                        style="width: 10%; border: 1px solid #ddd; padding: 8px; text-align: center;">
                                                                        S.No</th>
                                                                    <th
                                                                        style="width: 60%; border: 1px solid #ddd; padding: 8px;">
                                                                        Description</th>
                                                                    <th
                                                                        style="width: 30%; border: 1px solid #ddd; padding: 8px;">
                                                                        Attachments</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody>
                                                                <tr>
                                                                    <td
                                                                        style="border: 1px solid #ddd; padding: 8px; text-align: center;">
                                                                        1</td>
                                                                    <td style="border: 1px solid #ddd; padding: 8px;">
                                                                        {{ $AuditReportData->nc_overall_cmd ?? '-' }}</td>
                                                                    <td style="border: 1px solid #ddd; padding: 8px;">
                                                                        @if (!empty($AuditReportData->nc_overall_image_upload))
                                                                            @php $imgpathex = explode(',', $AuditReportData->nc_overall_image_upload); @endphp
                                                                            @foreach ($imgpathex as $imgpath)
                                                                                @php $multiExt = pathinfo($imgpath, PATHINFO_EXTENSION); @endphp
                                                                                @if (in_array(strtolower($multiExt), ['jpg', 'jpeg', 'png']))
                                                                                    <div style="margin-bottom: 5px;">
                                                                                        <img src="{{ asset('/' . $imgpath) }}"
                                                                                            style="width: 100px; height: 80px; object-fit: cover; border: 1px solid #ccc;">
                                                                                    </div>
                                                                                @else
                                                                                    <div
                                                                                        style="margin-bottom: 5px; border: 1px solid #ccc; padding: 5px; font-size: 12px;">
                                                                                        <strong>{{ strtoupper($multiExt) }}
                                                                                            File</strong><br>
                                                                                        <a href="{{ asset('/' . $imgpath) }}"
                                                                                            target="_blank">Download</a>
                                                                                    </div>
                                                                                @endif
                                                                            @endforeach
                                                                        @else
                                                                            <span style="color: #777;">No attachments
                                                                                available</span>
                                                                        @endif
                                                                    </td>
                                                                </tr>
                                                            </tbody>
                                                        </table>
                                                    </div>
                                                @endif
                                            </div>
                                        @endif
                                        @if (!empty($DeptapprovalDetails) && count($DeptapprovalDetails) > 0)
                                            <div class="col-12">
                                                <div class="card-header m-0"
                                                    style="background: #203669  !important;padding:10px;color:#ffffff;margin-top:10px;">
                                                    <b>HOD Approve Details</b>
                                                </div>
                                                <div class="row" style="margin: 0;">
                                                    <div class="col-12 table-responsive" style="margin-top: 0;">
                                                        @foreach ($DeptapprovalDetails as $Deptdata)
                                                            <table class="table"
                                                                style="width: 100%; border-collapse: collapse; border: 1px solid #ddd; margin-top: 10px;">
                                                                <tbody>
                                                                    <tr>
                                                                        <td
                                                                            style="width: 20%; text-align: left; padding: 8px; border: 1px solid #ddd;">
                                                                            <b>Status</b>
                                                                        </td>
                                                                        <td
                                                                            style="width: 5%; text-align: center; padding: 8px; border: 1px solid #ddd;">
                                                                            :</td>
                                                                        <td
                                                                            style="width: 25%; text-align: left; padding: 8px; border: 1px solid #ddd;">
                                                                            @if ($Deptdata->approval_type_id == 1)
                                                                                <span class="badge bg-success"
                                                                                    style="color: green">Approved</span>
                                                                            @else
                                                                                <span class="badge bg-danger"
                                                                                    style="color: red">Rejected</span>
                                                                            @endif
                                                                        </td>
                                                                        <td
                                                                            style="width: 20%; text-align: left; padding: 8px; border: 1px solid #ddd;">
                                                                            <b>Approved/Rejected Date & Time</b>
                                                                        </td>
                                                                        <td
                                                                            style="width: 5%; text-align: center; padding: 8px; border: 1px solid #ddd;">
                                                                            :</td>
                                                                        <td
                                                                            style="width: 25%; text-align: left; padding: 8px; border: 1px solid #ddd;">
                                                                            {{ Displaydatetimeformat($Deptdata->approver_report_dt) ?? '-' }}
                                                                        </td>
                                                                    </tr>
                                                                    <tr>
                                                                        <td
                                                                            style="width: 20%; text-align: left; padding: 8px; border: 1px solid #ddd;">
                                                                            <b>Approved/Rejected By</b>
                                                                        </td>
                                                                        <td
                                                                            style="width: 5%; text-align: center; padding: 8px; border: 1px solid #ddd;">
                                                                            :</td>
                                                                        <td
                                                                            style="width: 25%; text-align: left; padding: 8px; border: 1px solid #ddd;">
                                                                            {{ getUsername($Deptdata->approver_login_id) ?? '-' }}
                                                                        </td>
                                                                        <td
                                                                            style="width: 20%; text-align: left; padding: 8px; border: 1px solid #ddd;">
                                                                            <b>Audit Report Completed By</b>
                                                                        </td>
                                                                        <td
                                                                            style="width: 5%; text-align: center; padding: 8px; border: 1px solid #ddd;">
                                                                            :</td>
                                                                        <td
                                                                            style="width: 25%; text-align: left; padding: 8px; border: 1px solid #ddd;">
                                                                            {{ getUsername($Deptdata->fk_assigner_login_id) ?? '-' }}
                                                                        </td>
                                                                    </tr>
                                                                    @if ($Deptdata->approval_type_id == 2)
                                                                        <tr>
                                                                            <td
                                                                                style="width: 20%; text-align: left; padding: 8px; border: 1px solid #ddd;">
                                                                                <b>Rejected for Reason</b>
                                                                            </td>
                                                                            <td
                                                                                style="width: 5%; text-align: center; padding: 8px; border: 1px solid #ddd;">
                                                                                :</td>
                                                                            <td style="width: 75%; text-align: left; padding: 8px; border: 1px solid #ddd;"
                                                                                colspan="4">
                                                                                {{ $Deptdata->fk_approver_rej_desc }}
                                                                            </td>
                                                                        </tr>
                                                                    @endif
                                                                    @if ($Deptdata->approval_type_id == 1)
                                                                        <tr>
                                                                            <td
                                                                                style="width: 20%; text-align: left; padding: 8px; border: 1px solid #ddd;">
                                                                                <b>Approved Reason</b>
                                                                            </td>
                                                                            <td
                                                                                style="width: 5%; text-align: center; padding: 8px; border: 1px solid #ddd;">
                                                                                :</td>
                                                                            <td style="width: 25%; text-align: left; padding: 8px; border: 1px solid #ddd;"
                                                                                colspan="4">
                                                                                {{ $Deptdata->fk_approver_app_desc }}
                                                                            </td>
                                                                        </tr>
                                                                    @endif

                                                                </tbody>
                                                            </table>
                                                        @endforeach
                                                    </div>
                                                </div>
                                            </div>
                                        @endif
                                        @if (!empty($PlantapprovalDetails) && count($PlantapprovalDetails) > 0)
                                            <div class="col-12">
                                                <div class="card-header m-0"
                                                    style="background: #203669  !important;padding:10px;color:#ffffff;margin-top:10px;">
                                                    <b>Plant Head Approve Details</b>
                                                </div>
                                                <div class="row" style="margin: 0;">
                                                    <div class="col-12 table-responsive" style="margin-top: 0;">
                                                        @foreach ($PlantapprovalDetails as $Plantdata)
                                                            <table class="table"
                                                                style="width: 100%; border-collapse: collapse; border: 1px solid #ddd; margin-top: 10px;">
                                                                <tbody>
                                                                    <tr>
                                                                        <td
                                                                            style="width: 20%; text-align: left; padding: 8px; border: 1px solid #ddd;">
                                                                            <b>Status</b>
                                                                        </td>
                                                                        <td
                                                                            style="width: 5%; text-align: center; padding: 8px; border: 1px solid #ddd;">
                                                                            :</td>
                                                                        <td
                                                                            style="width: 25%; text-align: left; padding: 8px; border: 1px solid #ddd;">
                                                                            @if ($Plantdata->approval_type_id == 3)
                                                                                <span class="badge bg-success"
                                                                                    style="color: green">Approved</span>
                                                                            @else
                                                                                <span class="badge bg-danger"
                                                                                    style="color: red">Rejected</span>
                                                                            @endif
                                                                        </td>
                                                                        <td
                                                                            style="width: 20%; text-align: left; padding: 8px; border: 1px solid #ddd;">
                                                                            <b>Approved/Rejected Date & Time</b>
                                                                        </td>
                                                                        <td
                                                                            style="width: 5%; text-align: center; padding: 8px; border: 1px solid #ddd;">
                                                                            :</td>
                                                                        <td
                                                                            style="width: 25%; text-align: left; padding: 8px; border: 1px solid #ddd;">
                                                                            {{ Displaydatetimeformat($Plantdata->approver_report_dt) ?? '-' }}
                                                                        </td>
                                                                    </tr>
                                                                    <tr>
                                                                        <td
                                                                            style="width: 20%; text-align: left; padding: 8px; border: 1px solid #ddd;">
                                                                            <b>Approved/Rejected By</b>
                                                                        </td>
                                                                        <td
                                                                            style="width: 5%; text-align: center; padding: 8px; border: 1px solid #ddd;">
                                                                            :</td>
                                                                        <td
                                                                            style="width: 25%; text-align: left; padding: 8px; border: 1px solid #ddd;">
                                                                            {{ getUsername($Plantdata->approver_login_id) ?? '-' }}
                                                                        </td>
                                                                        <td
                                                                            style="width: 20%; text-align: left; padding: 8px; border: 1px solid #ddd;">
                                                                            <b>Audit Report Completed By</b>
                                                                        </td>
                                                                        <td
                                                                            style="width: 5%; text-align: center; padding: 8px; border: 1px solid #ddd;">
                                                                            :</td>
                                                                        <td
                                                                            style="width: 25%; text-align: left; padding: 8px; border: 1px solid #ddd;">
                                                                            {{ getUsername($Plantdata->fk_assigner_login_id) ?? '-' }}
                                                                        </td>
                                                                    </tr>
                                                                    @if ($Plantdata->approval_type_id == 4)
                                                                        <tr>
                                                                            <td
                                                                                style="width: 20%; text-align: left; padding: 8px; border: 1px solid #ddd;">
                                                                                <b>Rejected for Reason</b>
                                                                            </td>
                                                                            <td
                                                                                style="width: 5%; text-align: center; padding: 8px; border: 1px solid #ddd;">
                                                                                :</td>
                                                                            <td style="width: 75%; text-align: left; padding: 8px; border: 1px solid #ddd;"
                                                                                colspan="4">
                                                                                {{ $Plantdata->fk_approver_rej_desc }}
                                                                            </td>
                                                                        </tr>
                                                                    @endif
                                                                    @if ($Plantdata->approval_type_id == 3)
                                                                        <tr>
                                                                            <td
                                                                                style="width: 20%; text-align: left; padding: 8px; border: 1px solid #ddd;">
                                                                                <b>Approved Reason</b>
                                                                            </td>
                                                                            <td
                                                                                style="width: 5%; text-align: center; padding: 8px; border: 1px solid #ddd;">
                                                                                :</td>
                                                                            <td style="width: 25%; text-align: left; padding: 8px; border: 1px solid #ddd;"
                                                                                colspan="4">
                                                                                {{ $Plantdata->fk_approver_app_desc }}
                                                                            </td>
                                                                        </tr>
                                                                    @endif
                                                                </tbody>
                                                            </table>
                                                        @endforeach
                                                    </div>
                                                </div>
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @stop
