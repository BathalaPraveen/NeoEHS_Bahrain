@extends('admin.layouts.pdf-layout')
@section('title', __('legal.legal_compliance_pdf_title'))
<style>
    @page { margin-bottom: 80px; }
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
        white-space: pre-wrap;
    }
    .label-cell {
        width: 25%;
        background-color: #f2f2f2;
        font-weight: bold;
    }
    .value-cell { width: 25%; }
    .full-value-cell { width: 75%; }
</style>
@section('pdf')
<div style="width:100%;" dir="{{ app()->getLocale() == 'ar' ? 'rtl' : 'ltr' }}">
    <table class="info-table">
    <tr>
        <td colspan="4" class="section-header">
            {{ __('legal.legal_compliance_details_header') }} - {{ $LegalComplianceData->atar_id }}
        </td>
    </tr>
</table>
<table class="info-table">
    <tr><td colspan="4" class="section-header">{{ __('common.basic_detail') }}</td></tr>
    <tr>
        <td class="label-cell">{{ __('legal.legal_compliance_id') }}</td>
        <td class="value-cell">{{ $LegalComplianceData->atar_id }}</td>
        <td class="label-cell">{{ __('common.reporter_name') }}</td>
        <td class="value-cell">{{ getUsername($LegalComplianceData->atar_reporter_id) }}</td>
    </tr>
    <tr>
        <td class="label-cell">{{ __('common.reporter_dis') }}</td>
        <td class="value-cell">{{ getDesignationname($LegalComplianceData->atar_reporter_desg_id) }}</td>
        <td class="label-cell">{{ __('common.reported_date_time') }}</td>
        <td class="value-cell">{{ Displaydatetimeformat($LegalComplianceData->atar_report_datetime) }}</td>
    </tr>
    <tr>
        <td class="label-cell">{{ __('common.company_name') }}</td>
        <td class="value-cell">{{ getCompanyname($LegalComplianceData->atar_comp_id ?? '-') }}</td>
        <td class="label-cell">{{ __('common.loc_name') }}</td>
        <td class="value-cell">{{ getLocationname($LegalComplianceData->atar_spec_loc_id ?? '-') }}</td>
    </tr>
    <tr>
        <td class="label-cell">{{ __('common.unit_name') }}</td>
        <td class="value-cell">{{ getUnitname(isset($LegalComplianceData->atar_loc_id) ? $LegalComplianceData->atar_loc_id : '-') }}</td>
        <td class="label-cell">{{ __('common.dept_name') }}</td>
        <td class="value-cell">{{ getDepartment($LegalComplianceData->atar_dept_id ?? '-') }}</td>
    </tr>
 <tr>
        <td class="label-cell">{{ __('legal.date_of_legal_compliance') }}</td>
        <td class="value-cell" colspan="3">{{ Displaydateformat($LegalComplianceData->atar_report_datetime) }}
        </td>

    </tr>
    <tr>
        <td class="label-cell">{{ __('legal.legal_compliance_description') }}</td>
        <td class="full-value-cell" colspan="3">
            {{ trim(html_entity_decode(strip_tags($LegalComplianceData->atar_imp_desc))) }}</td>
    </tr>
    <tr>
        <td class="label-cell">{{ __('legal.uploads') }}</td>
        <td class="full-value-cell" colspan="3">
            @if ($image->isNotEmpty())
                @foreach ($image as $images)
                    @if (!empty($images->atar_file_path))
                        @php
                            $fileFullpath = asset('' . $images->atar_file_path);
                        @endphp
                        <img src="{{ $fileFullpath }}" style="width:20%;height:20%;" />
                    @else
                        <img src="{{ asset('assets/images/photo.png') }}" style="width:20%;height:20%;" />
                    @endif
                @endforeach
            @else
                <p>{{ __('legal.no_images_uploaded') }}</p>
            @endif
        </td>
    </tr>
</table>
@if($atarlogstatus->isNotEmpty())
   
    <table class="info-table">
        <tr><td colspan="4" class="section-header">{{ __('legal.approval_details') }}</td></tr>
        @foreach ($atarlogstatus as $lgesc)
        <tr>
            <td class="label-cell">{{ __('common.assign_by') }}</td>
            <td class="value-cell"> {{ getUsername($lgesc->fk_atar_hsse_assigner_login_id) }}</td>
            <td class="label-cell">{{ __('legal.assigned_person_role') }}</td>
            <td class="value-cell">  {{ getUserrole($lgesc->fk_atar_hsse_assigner_role_id) }}</td>
        </tr>
        <tr>
            <td class="label-cell">{{ __('legal.assigned_person_designation') }}</td>
            <td class="value-cell"> {{ getDesignationname($lgesc->fk_atar_hsse_assigner_des_id) }}</td>
            <td class="label-cell">{{ __('legal.assigned_date_time') }}</td>
            <td class="value-cell"> {{ Displaydatetimeformat($lgesc->created_at) }}</td>
        </tr>
        @if($lgesc->atar_assigned_type_id == 1)
            <tr>
                <td class="label-cell">{{ __('common.dept_list') }}</td>
                <td class="value-cell">{{ implode(', ', array_map(fn($id) => getDepartment($id), explode(',', $lgesc->mul_dep))) }}</td>
                <td class="label-cell">{{ __('legal.assigned_employees') }}</td>
                <td class="value-cell">{{ implode(', ', array_map(fn($id) => getUsername($id), explode(',', $lgesc->mul_emp))) }}</td>
            </tr>
        @endif
        @if($lgesc->atar_assigned_type_id == 1)
            <tr>
                <td class="label-cell">{{ __('legal.renewal_date') }}</td>
                <td class="value-cell"> {{ Displaydateformat($lgesc->fk_atar_new_target_date) }}</td>
                <td class="label-cell">{{ __('legal.approval_status') }}</td>
                <td class="value-cell"> 
                    @if ($lgesc->atar_assigned_type_id == 1)
                        <span style="color:green;">{{ __('common.approved') }}</span>
                    @elseif($lgesc->atar_assigned_type_id == 2)
                        <span style="color:red;">{{ __('common.rejected') }}</span>
                    @else
                        <span style="color:red;">{{ __('legal.overdue') }}</span>
                    @endif
                </td>
            </tr>
        @else
        <tr>
            <td class="label-cell">{{ __('legal.approval_status') }}</td>
            <td class="value-cell" colspan="4"> 
                @if ($lgesc->atar_assigned_type_id == 1)
                    <span style="color:green;">{{ __('common.approved') }}</span>
                @elseif($lgesc->atar_assigned_type_id == 2)
                    <span style="color:red;">{{ __('common.rejected') }}</span>
                @else
                    <span style="color:red;">{{ __('legal.overdue') }}</span>
                @endif
            </td>
        </tr>
        @endif
        <tr>
            <td class="label-cell">{{ __('legal.reason_for_assign') }}</td>
            <td class="full-value-cell" colspan="3"> {{ strip_tags($lgesc->fk_atar_hsse_assigner_desc) }}</td>
        </tr>
         @endforeach
    </table>
@endif
@if($getLegalfinalApproval->isNotEmpty())
<table class="info-table">
    <tr><td colspan="4" class="section-header">{{ __('legal.approval_approver_details') }}</td></tr>
   @foreach ($getLegalfinalApproval as $approval)
    <tr>
        <td class="label-cell">{{ __('common.status') }}</td>
        <td class="value-cell">
            @if ($approval->approval_type_id == 1)
                <span style="color:green;">{{ __('common.approved') }}</span>
            @else
                <span style="color:red;">{{ __('common.rejected') }}</span>
            @endif
        </td>
        <td class="label-cell">{{ __('common.appr_rej_date') }}</td>
        <td class="value-cell">{{ Displaydatetimeformat($approval->exec_report_dt) }}</td>
    </tr>
    <tr>
        <td class="label-cell">{{ __('common.app_rej_by') }}</td>
        <td class="value-cell">{{ getUsername($approval->exec_login_id) }}</td>
        <td class="label-cell">{{ __('legal.approver_rejecter_designation') }}</td>
        <td class="value-cell">{{ getDesignationname($approval->fk_uh_des_id) }}</td>
    </tr>
    @if ($approval->approval_type_id == 2)
    <tr>
        <td class="label-cell">{{ __('legal.rejected_reason') }}</td>
        <td class="full-value-cell" colspan="3">{{ $approval->fk_uh_rej_desc }}</td>
    </tr>
    @endif
    @if ($approval->approval_type_id == 1)
    <tr>
        <td class="label-cell">{{ __('common.app_res') }}</td>
        <td class="full-value-cell" colspan="3">{{ $approval->fk_uh_app_desc }}</td>
    </tr>
    @endif
    @endforeach
</table>
@endif
</div>
@stop