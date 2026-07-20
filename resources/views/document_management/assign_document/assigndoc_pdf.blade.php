@extends('admin.layouts.pdf-layout')
@section('title', __('document.manage_document_pdf'))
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
                    {{ strtoupper(__('document.assign_document_details')) }} - {{ $asigndocdata->doc_assign_id }}
                </td>
            </tr>
        </table>
        <table class="info-table">
            <tr>
                <td colspan="4" class="section-header">
                    {{ __('common.basic_detail') }}
                </td>
            </tr>
            <tr>
                <td class="label-cell">{{ __('document.assign_document_id') }}</td>
                <td class="value-cell">{{ $asigndocdata->doc_assign_id }}</td>
                <td class="label-cell">{{ __('common.reporter_name') }}</td>
                <td class="value-cell"> {{ getUsername($asigndocdata->doc_assign_reporter_id) }}</td>
            </tr>
            <tr>
                <td class="label-cell">{{ __('document.reporters_designation') }}</td>
                <td class="value-cell"> {{ getDesignationname($asigndocdata->doc_assign_reporter_desg_id) }}</td>
                <td class="label-cell">{{ __('common.reported_date_time') }}</td>
                <td class="value-cell"> {{ Displaydatetimeformat($asigndocdata->doc_assign_report_datetime) }}</td>
            </tr>
            <tr>
                <td class="label-cell">{{ __('common.company_name') }}</td>
                <td class="value-cell">
                    {{ getCompanyname(isset($asigndocdata->doc_assign_comp_id) ? $asigndocdata->doc_assign_comp_id : '') }}
                </td>
                <td class="label-cell">{{ __('common.loc_name') }}</td>
                <td class="value-cell">
                    {{ getLocationname(isset($asigndocdata->doc_assign_plant_id) ? $asigndocdata->doc_assign_plant_id : '') }}
                </td>
            </tr>
            <tr>
                <td class="label-cell">{{ __('common.unit_name') }}</td>
                <td class="value-cell">
                    {{ getUnitname(isset($asigndocdata->doc_assign_spec_loc_id) ? $asigndocdata->doc_assign_spec_loc_id : '') }}
                </td>
                <td class="label-cell">{{ __('common.dept_name') }}</td>
                <td class="value-cell">
                    {{ getDepartment(isset($asigndocdata->doc_assign_dept_id) ? $asigndocdata->doc_assign_dept_id : '') }}
                </td>
            </tr>
            <tr>
                <td class="label-cell">{{ __('document.document_name') }}</td>
                <td class="value-cell"> {{ $document_name }}</td>
                <td class="label-cell">{{ __('document.document_type') }}</td>
                <td class="value-cell">{{ $document_type }}</td>
            </tr>
            <tr>
                <td class="label-cell">{{ __('document.document_effective_start_date') }}</td>
                <td class="value-cell">
                    {{ $asigndocdata->doc_assign_start_date ? Displaydateformat($asigndocdata->doc_assign_start_date) : '' }}
                </td>
                <td class="label-cell">{{ __('document.document_effective_end_date') }}</td>
                <td class="value-cell">
                    {{ $asigndocdata->doc_assign_end_date ? Displaydateformat($asigndocdata->doc_assign_end_date) : '' }}
                </td>
            </tr>
            <tr>
                <td class="label-cell">{{ __('document.assign_employee') }}</td>
                <td class="value-full" colspan="4"> {{ $employees->pluck('emp_name')->implode(', ') }}</td>
            </tr>
        </table>
    </div>
@endsection