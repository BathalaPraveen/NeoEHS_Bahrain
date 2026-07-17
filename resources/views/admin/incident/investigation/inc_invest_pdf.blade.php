@extends('admin.layouts.pdf-layout')
@section('title', 'Investigation PDF')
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
                    {{ __('incident.investigation_prefix') }} {{ $inc_nodif_data->incident_notify_id ?? '' }}
                </td>
            </tr>
        </table>
        <table class="info-table">
            <tr>
                <td colspan="4" class="section-header">{{ __('incident.inv_sec_1') }}</td>
            </tr>

            <tr>
                <td class="label-cell">{{ __('incident.event_date') }}</td>
                <td class="value-cell">
                    {{ Displaydateformat($inc_nodif_data->event_date) }}
                </td>
                <td class="label-cell">{{ __('incident.event_time') }}</td>
                <td class="value-cell">
                    {{ $inc_nodif_data->event_time ?? '-' }}
                </td>
            </tr>

            <tr>
                <td class="label-cell">{{ __('common.company_name') }}</td>
                <td class="value-cell">
                    {{ getCompanyname($inc_nodif_data->company_id) }}
                </td>
                <td class="label-cell">{{ __('common.loc_name') }}</td>
                <td class="value-cell">
                    {{ getLocationname($inc_nodif_data->specific_location_id) }}
                </td>
            </tr>

            <tr>
                <td class="label-cell">{{ __('common.unit_name') }}</td>
                <td class="value-cell">
                    {{ getUnitname($inc_nodif_data->location_id) }}
                </td>
                <td class="label-cell">{{ __('common.dept_name') }}</td>
                <td class="value-cell">
                    {{ getDepartment($inc_nodif_data->dept_id) }}
                </td>
            </tr>

            <tr>
                <td class="label-cell">{{ __('incident.work_related') }}</td>
                <td class="value-cell">
                    {{ $details['IncidentInvestigationData']['incident_work_related'] == 'Y' ? __('common.yes') : __('common.no') }}
                </td>
                <td class="label-cell">{{ __('incident.activity') }}</td>
                <td class="value-cell">
                    {{ $details['IncidentInvestigationData']['activity'] ?? '-' }}
                </td>
            </tr>
        </table>
        @if (!empty($selectedClass))
            <table class="info-table">
                <tr>
                    <td colspan="4" class="section-header">{{ __('incident.inv_sec_2') }}</td>
                </tr>

                <tr>
                    <td class="label-cell">{{ __('incident.incident_classification') }}</td>
                    <td class="value-cell" colspan="3">
                        @php
                            $selectedClass = collect($inc_class)->whereIn('classfication_mst_id', $checkClassify ?? []);
                            $i = 0;
                        @endphp

                        @if ($selectedClass->isNotEmpty())
                            <table width="100%" style="border-collapse:collapse;">
                                <tr>
                                    @foreach ($selectedClass as $ic)
                                        <td style="padding:4px 8px;">
                                            &#10003;&nbsp;{{ $ic['classfication_name'] }}
                                        </td>
                                        @php $i++; @endphp
                                        @if ($i % 3 == 0)
                                </tr>
                                <tr>
                        @endif
        @endforeach
        </tr>
        </table>
    @else
        <span style="color:#999;">{{ __('incident.no_data_available') }}</span>
        @endif
        </td>
        </tr>
        </table>
        @endif

        @if (count($details['superiorAllDetails'] ?? []) > 0)
            <table class="info-table">
                <tr>
                    <td colspan="4" class="section-header">{{ __('incident.inv_sec_3') }}</td>
                </tr>

                <tr>
                    <td class="label-cell"><b>{{ __('common.emp_name') }}</b></td>
                    <td class="label-cell"><b>{{ __('common.emp_id') }}</b></td>
                    <td class="label-cell"><b>{{ __('common.phone') }}</b></td>
                    <td class="label-cell"><b>{{ __('incident.present') }}</b></td>
                </tr>

                @php
                    $superiorDetails = $details['superiorAllDetails'] ?? [];
                @endphp

                @forelse ($superiorDetails as $superior)
                    <tr>
                        <td class="value-cell">
                            {{ getUsername($superior['name'] ?? '-') }}
                        </td>
                        <td class="value-cell">
                            {{ $superior['emp_id'] ?? '-' }}
                        </td>
                        <td class="value-cell">
                            {{ $superior['phone'] ?? '-' }}
                        </td>
                        <td class="value-cell">
                            @php $present = $superior['present'] ?? ''; @endphp
                            {{ $present === 'Y' ? __('common.yes') : ($present === 'N' ? __('common.no') : '-') }}
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="value-cell" style="text-align:center;">
                            {{ __('incident.no_data_available') }}
                        </td>
                    </tr>
                @endforelse
            </table>
        @endif
        @if (count($investigation_emp) > 0)
            <table class="info-table">
                <tr>
                    <td colspan="4" class="section-header">{{ __('incident.inv_sec_3a') }}</td>
                </tr>

                <tr>
                    <td class="label-cell"><b>{{ __('common.emp_name') }}</b></td>
                    <td class="label-cell"><b>{{ __('common.emp_id') }}</b></td>
                    <td class="label-cell"><b>{{ __('common.des') }}</b></td>
                    <td class="label-cell"><b>{{ __('common.ph_num') }}</b></td>
                </tr>

                @if (!empty($investigation_emp) && count($investigation_emp) > 0)
                    @foreach ($investigation_emp as $i => $emp)
                        <tr>
                            <td class="value-cell">
                                {{ getUserName($emp->emp_name) ?? '-' }}
                            </td>
                            <td class="value-cell">
                                {{ $emp->emp_id ?? '-' }}
                            </td>
                            <td class="value-cell">
                                {{ getUserdesignation($emp->designation_id) ?? '-' }}
                            </td>
                            <td class="value-cell">
                                {{ $emp->phone_no ?? '-' }}
                            </td>
                        </tr>
                    @endforeach
                @else
                    <tr>
                        <td colspan="4" class="value-cell" style="text-align:center;">
                            {{ __('incident.no_data_available') }}
                        </td>
                    </tr>
                @endif
            </table>
        @endif
        @if (!empty($inc_nodif_data))
            <table class="info-table">
                <tr>
                    <td colspan="4" class="section-header">{{ __('incident.inv_sec_4') }}</td>
                </tr>

                <tr>
                    <td class="label-cell">{{ __('common.emp_id') }}</td>
                    <td class="value-cell">
                        {{ $inc_nodif_data->ic_passport_no ?? '-' }}
                    </td>
                    <td class="label-cell">{{ __('incident.name') }}</td>
                    <td class="value-cell">
                        {{ $inc_nodif_data->event_report_name ?? '-' }}
                    </td>
                </tr>

                <tr>
                    <td class="label-cell">{{ __('common.des') }}</td>
                    <td class="value-cell">
                        {{ getUserdesignation($inc_nodif_data->event_report_designation) ?? '-' }}
                    </td>
                    <td class="label-cell">{{ __('common.ph_num') }}</td>
                    <td class="value-cell">
                        {{ $inc_nodif_data->phone_no ?? '-' }}
                    </td>
                </tr>
            </table>
        @endif
        @if (!empty($details['IncidentInvestigationData']['inc_authority_involved']))
            <table class="info-table">
                <tr>
                    <td colspan="4" class="section-header">{{ __('incident.inv_sec_5') }}</td>
                </tr>

                @php
                    $involved = $details['IncidentInvestigationData']['inc_authority_involved'] ?? null;
                @endphp

                @if ($involved === 'Y' || $involved === 'N')
                    <tr>
                        <td class="label-cell">{{ __('incident.authority_involved') }}</td>
                        <td class="value-cell">
                            {{ $involved === 'Y' ? __('common.yes') : __('common.no') }}
                        </td>
                        <td class="label-cell">{{ __('incident.description') }}</td>
                        <td class="value-cell">
                            @if ($involved === 'Y')
                                {{ strip_tags($details['IncidentInvestigationData']['authority_involved_detail'] ?? '-') }}
                            @else
                                -
                            @endif
                        </td>
                    </tr>
                @else
                    <tr>
                        <td colspan="4" class="value-cell" style="text-align:center;">
                            {{ __('incident.no_data_selected') }}
                        </td>
                    </tr>
                @endif
            </table>
        @endif
        @if (count($details['personemptoiInterdetailviewd'] ?? []) > 0)
            <table class="info-table">
                <tr>
                    <td colspan="5" class="section-header">
                        {{ __('incident.inv_sec_6a') }}
                    </td>
                </tr>

                <tr>
                    <td class="label-cell"><b>{{ __('common.emp_name') }}</b></td>
                    <td class="label-cell"><b>{{ __('common.emp_id') }}</b></td>
                    <td class="label-cell"><b>{{ __('common.des') }}</b></td>
                    <td class="label-cell"><b>{{ __('common.dept_name') }}</b></td>
                    <td class="label-cell"><b>{{ __('incident.dept_head') }}</b></td>
                </tr>

                @php
                    $emptoiInterviedetailswdList = $details['personemptoiInterdetailviewd'] ?? [];
                @endphp

                @forelse ($emptoiInterviedetailswdList as $i => $emptoidt)
                    <tr>
                        <td class="value-cell">
                            {{ getUsername($emptoidt['emp_name']) ?? '-' }}
                        </td>
                        <td class="value-cell">
                            {{ $emptoidt['emp_id'] ?? '-' }}
                        </td>
                        <td class="value-cell">
                            {{ getUserdesignation($emptoidt['designation']) ?? '-' }}
                        </td>
                        <td class="value-cell">
                            {{ getDepartment($emptoidt['department']) ?? '-' }}
                        </td>
                        <td class="value-cell">
                            {{ getUsername($emptoidt['dept_head']) ?? '-' }}
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="value-cell" style="text-align:center;">
                            {{ __('incident.no_data_available') }}
                        </td>
                    </tr>
                @endforelse
            </table>
        @endif
        @if (count($details['personconInterdetailviewd'] ?? []) > 0)
            <table class="info-table">
                <tr>
                    <td colspan="4" class="section-header">
                        {{ __('incident.inv_sec_6b') }}
                    </td>
                </tr>

                <tr>
                    <td class="label-cell"><b>{{ __('incident.contractor_name') }}</b></td>
                    <td class="label-cell"><b>{{ __('common.des') }}</b></td>
                    <td class="label-cell"><b>{{ __('common.ph_num') }}</b></td>
                    <td class="label-cell"><b>{{ __('common.remarks') }}</b></td>
                </tr>

                @php
                    $ContractorInterviedetailswdList = $details['personconInterdetailviewd'] ?? [];
                @endphp

                @forelse ($ContractorInterviedetailswdList as $i => $contractordt)
                    <tr>
                        <td class="value-cell">
                            {{ $contractordt['con_name'] ?? '-' }}
                        </td>
                        <td class="value-cell">
                            {{ $contractordt['contract_designation'] ?? '-' }}
                        </td>
                        <td class="value-cell">
                            {{ $contractordt['phone_number'] ?? '-' }}
                        </td>
                        <td class="value-cell">
                            {{ $contractordt['remarks'] ?? '-' }}
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="value-cell" style="text-align:center;">
                            {{ __('incident.no_data_available') }}
                        </td>
                    </tr>
                @endforelse
            </table>
        @endif
        @if (!empty($details['IncidentInvestigationData']['competency_records']))
            <table class="info-table">
                <tr>
                    <td colspan="4" class="section-header">{{ __('incident.inv_sec_7') }}</td>
                </tr>

                <tr>
                    <td class="label-cell">{{ __('incident.competency_record') }}</td>
                    <td class="value-cell" colspan="3">
                        {{ strip_tags($details['IncidentInvestigationData']['competency_records'] ?? '') }}
                    </td>
                </tr>
            </table>
        @endif
        @if (count($details['AssetAllDetails'] ?? []) > 0)
            <table class="info-table">
                <tr>
                    <td colspan="6" class="section-header">
                        {{ __('incident.inv_sec_8') }}
                    </td>
                </tr>

                @php
                    $assetDetailsVisible =
                        isset($details['IncidentInvestigationData']['asset_details']) &&
                        $details['IncidentInvestigationData']['asset_details'] == 'Y';

                    $assetList = $details['AssetAllDetails'] ?? [];
                @endphp

                @if (isset($details['IncidentInvestigationData']['asset_details']) &&
                        $details['IncidentInvestigationData']['asset_details'] === 'Y')

                    <tr>
                        <td class="label-cell"><b>{{ __('incident.est_cost_damage') }}</b></td>
                        <td class="label-cell"><b>{{ __('incident.operator_driver_master') }}</b></td>
                        <td class="label-cell"><b>{{ __('incident.phone_no') }}</b></td>
                        <td class="label-cell"><b>{{ __('incident.owner_company_name') }}</b></td>
                        <td class="label-cell"><b>{{ __('incident.plate_no') }}</b></td>
                        <td class="label-cell"><b>{{ __('incident.description') }}</b></td>
                    </tr>

                    @forelse ($assetList as $asset)
                        <tr>
                            <td class="value-cell">{{ $asset['est_cost_of_damage'] ?? '-' }}</td>
                            <td class="value-cell">{{ $asset['name_of_operator_driver_master'] ?? '-' }}</td>
                            <td class="value-cell">{{ $asset['phone_no'] ?? '-' }}</td>
                            <td class="value-cell">{{ $asset['owner_comp_name'] ?? '-' }}</td>
                            <td class="value-cell">{{ $asset['plate_no'] ?? '-' }}</td>
                            <td class="value-cell">{{ $asset['description'] ?? '-' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="value-cell" style="text-align:center;">
                                {{ __('incident.no_asset_details') }}
                            </td>
                        </tr>
                    @endforelse
                @else
                    <tr>
                        <td colspan="6" class="value-cell">{{ __('common.no') }}</td>
                    </tr>
                @endif
            </table>
        @endif
        @if (count($details['personInterviewd'] ?? []) > 0)
            <table class="info-table">
                <tr>
                    <td colspan="4" class="section-header">
                        {{ __('incident.inv_sec_9a') }}
                    </td>
                </tr>

                <tr>
                    <td class="label-cell"><b>{{ __('common.emp_name') }}</b></td>
                    <td class="label-cell"><b>{{ __('common.emp_id') }}</b></td>
                    <td class="label-cell"><b>{{ __('common.des') }}</b></td>
                    <td class="label-cell"><b>{{ __('common.ph_num') }}</b></td>
                </tr>

                @php
                    $personInterviewdList = $details['personInterviewd'] ?? [];
                @endphp

                @forelse ($personInterviewdList as $i => $emp)
                    <tr>
                        <td class="value-cell">
                            {{ getUsername($emp['emp_name'] ?? '-') }}
                        </td>
                        <td class="value-cell">
                            {{ $emp['emp_id'] ?? '-' }}
                        </td>
                        <td class="value-cell">
                            {{ getUserdesignation($emp['job_title'] ?? '-') }}
                        </td>
                        <td class="value-cell">
                            {{ $emp['phone'] ?? '-' }}
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="value-cell" style="text-align:center;">
                            {{ __('incident.no_data_available') }}
                        </td>
                    </tr>
                @endforelse
            </table>
        @endif
        @if (count($details['personconInterviewd'] ?? []) > 0)
            <table class="info-table">
                <tr>
                    <td colspan="4" class="section-header">
                        {{ __('incident.inv_sec_9b') }}
                    </td>
                </tr>

                <tr>
                    <td class="label-cell"><b>{{ __('incident.contractor_name') }}</b></td>
                    <td class="label-cell"><b>{{ __('common.des') }}</b></td>
                    <td class="label-cell"><b>{{ __('common.ph_num') }}</b></td>
                    <td class="label-cell"><b>{{ __('common.remarks') }}</b></td>
                </tr>

                @php
                    $ContractorInterviewdList = $details['personconInterviewd'] ?? [];
                @endphp

                @forelse ($ContractorInterviewdList as $i => $contractor)
                    <tr>
                        <td class="value-cell">
                            {{ $contractor['con_name'] ?? '-' }}
                        </td>
                        <td class="value-cell">
                            {{ $contractor['job_title'] ?? '-' }}
                        </td>
                        <td class="value-cell">
                            {{ $contractor['phone'] ?? '-' }}
                        </td>
                        <td class="value-cell">
                            {{ $contractor['remark'] ?? '-' }}
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="value-cell" style="text-align:center;">
                            {{ __('incident.no_data_available') }}
                        </td>
                    </tr>
                @endforelse
            </table>
        @endif
        @if (count($details['circumstanceDetails'] ?? []) > 0)
            <table class="info-table">
                <tr>
                    <td colspan="5" class="section-header">
                        {{ __('incident.inv_sec_10') }}
                    </td>
                </tr>

                <tr>
                    <td class="label-cell"><b>{{ __('incident.step_1') }}</b></td>
                    <td class="label-cell"><b>{{ __('incident.step_2') }}</b></td>
                    <td class="label-cell"><b>{{ __('incident.step_3') }}</b></td>
                    <td class="label-cell"><b>{{ __('incident.step_4') }}</b></td>
                    <td class="label-cell"><b>{{ __('incident.step_5') }}</b></td>
                </tr>

                @php
                    $circumstanceList = $details['circumstanceDetails'] ?? [];
                @endphp

                @forelse ($circumstanceList as $circumstance)
                    <tr>
                        <td class="value-cell">
                            {{ $circumstance['circumstance_desc'] ?? '-' }}
                        </td>
                        <td class="value-cell">
                            {{ $circumstance['circumstance_desc_two'] ?? '-' }}
                        </td>
                        <td class="value-cell">
                            {{ $circumstance['circumstance_desc_three'] ?? '-' }}
                        </td>
                        <td class="value-cell">
                            {{ $circumstance['circumstance_desc_four'] ?? '-' }}
                        </td>
                        <td class="value-cell">
                            {{ $circumstance['circumstance_desc_five'] ?? '-' }}
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="value-cell" style="text-align:center;">
                            {{ __('incident.no_data_available') }}
                        </td>
                    </tr>
                @endforelse
            </table>
        @endif
        @if (!empty($details['IncidentInvestigationData']['immediate_causes']))
            <table class="info-table">
                <tr>
                    <td colspan="4" class="section-header">{{ __('incident.inv_sec_11') }}</td>
                </tr>

                <tr>
                    <td class="label-cell">{{ __('incident.description') }}</td>
                    <td class="value-cell" colspan="3">
                        {{ strip_tags($details['IncidentInvestigationData']['immediate_causes'] ?? '') }}
                    </td>
                </tr>
            </table>
        @endif
        @if (!empty($details['IncidentInvestigationData']['possible_root_causes']))
            <table class="info-table">
                <tr>
                    <td colspan="4" class="section-header">{{ __('incident.inv_sec_12') }}</td>
                </tr>

                <tr>
                    <td class="label-cell">{{ __('incident.description') }}</td>
                    <td class="value-cell" colspan="3">
                        {{ strip_tags($details['IncidentInvestigationData']['possible_root_causes'] ?? '') }}
                    </td>
                </tr>
            </table>
        @endif
        @if (!empty($details['IncidentInvestigationData']['contribute_causal_factor']))
            <table class="info-table">
                <tr>
                    <td colspan="4" class="section-header">{{ __('incident.inv_sec_13') }}</td>
                </tr>

                <tr>
                    <td class="label-cell">{{ __('incident.description') }}</td>
                    <td class="value-cell" colspan="3">
                        {{ strip_tags($details['IncidentInvestigationData']['contribute_causal_factor'] ?? '') }}
                    </td>
                </tr>
            </table>
        @endif
        @if (!empty($details['rootUpload']->description))
            <table class="info-table">
                <tr>
                    <td colspan="4" class="section-header">{{ __('incident.inv_sec_14') }}</td>
                </tr>

                <tr>
                    <td class="label-cell">{{ __('incident.description') }}</td>
                    <td class="value-cell" colspan="3">
                        {{ strip_tags($details['rootUpload']->description ?? '') }}
                    </td>
                </tr>
            </table>
        @endif
        @if (!empty($details['IncidentInvestigationData']['hazard_risk_identify']))
            <table class="info-table">
                <tr>
                    <td colspan="4" class="section-header">{{ __('incident.inv_sec_15') }}</td>
                </tr>

                <tr>
                    <td class="label-cell">{{ __('incident.hazard_risk_identified') }}</td>
                    <td class="value-cell" colspan="3">
                        {{ $details['IncidentInvestigationData']['hazard_risk_identify'] == 'Y' ? __('common.yes') : __('common.no') }}
                    </td>
                </tr>
            </table>
        @endif
        @if (count($details['activePlanAllDetails'] ?? []) > 0)
            <table class="info-table">
                <tr>
                    <td colspan="3" class="section-header">
                        {{ __('incident.inv_sec_16') }}
                    </td>
                </tr>

                <tr>
                    <td class="label-cell"><b>{{ __('incident.corrective_preventive') }}</b></td>
                    <td class="label-cell"><b>{{ __('incident.responsibility_by_whom') }}</b></td>
                    <td class="label-cell"><b>{{ __('incident.date_by_when') }}</b></td>
                </tr>

                @php
                    $AtarInterviewdList = $details['activePlanAllDetails'] ?? [];
                @endphp

                @forelse ($AtarInterviewdList as $i => $atarDetail)
                    <tr>
                        <td class="value-cell">
                            {{ $atarDetail['ca_pa_desc'] ?? '-' }}
                        </td>
                        <td class="value-cell">
                            {{ getUserName($atarDetail['resposibility_id'] ?? '-') }}
                        </td>
                        <td class="value-cell">
                            {{ $atarDetail['date_by_when'] ?? '-' }}
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="3" class="value-cell" style="text-align:center;">
                            {{ __('incident.no_data_available') }}
                        </td>
                    </tr>
                @endforelse
            </table>
        @endif
        @if (count($details['attachAllDetail'] ?? []) > 0)
            <table class="info-table">
                <tr>
                    <td colspan="2" class="section-header">
                        {{ __('incident.inv_sec_17') }}
                    </td>
                </tr>

                <tr>
                    <td class="label-cell"><b>{{ __('incident.uploaded_file') }}</b></td>
                    <td class="label-cell"><b>{{ __('incident.description') }}</b></td>
                </tr>

                @php
                    $AtarInterviewdList = $details['attachAllDetail'] ?? [];
                @endphp

                @forelse ($AtarInterviewdList as $i => $atarDetail)
                    <tr>
                        <td class="value-cell" style="text-align:center;">
                            @php
                                $filePath =
                                    '/' . ($atarDetail['file_path'] ?? '') . '/' . ($atarDetail['file_name'] ?? '');
                                $ext = strtolower($atarDetail['file_ext'] ?? '');
                            @endphp

                            @if (in_array($ext, ['jpg', 'jpeg', 'png', 'gif']))
                                <img src="{{ asset($filePath) }}" alt="{{ __('incident.uploaded_image') }}"
                                    style="max-width:150px; max-height:100px;">
                            @elseif ($ext === 'pdf')
                                <a href="{{ asset($filePath) }}" target="_blank">{{ __('incident.view_document') }}</a>
                            @else
                                <span style="color:#999;">{{ __('incident.unsupported_file') }}</span>
                            @endif
                        </td>
                        <td class="value-cell">
                            {{ $atarDetail['description'] ?? '-' }}
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="2" class="value-cell" style="text-align:center;">
                            {{ __('incident.no_uploaded_files') }}
                        </td>
                    </tr>
                @endforelse
            </table>
        @endif
        @if (!empty($details['IncidentInvestigationData']['accitent_avoidable']))
            <table class="info-table">
                <tr>
                    <td colspan="4" class="section-header">
                        {{ __('incident.inv_sec_18') }}
                    </td>
                </tr>

                @php
                    $involvedAccident = $details['IncidentInvestigationData']['accitent_avoidable'] ?? null;
                @endphp

                @if ($involvedAccident === 'Y' || $involvedAccident === 'N')
                    <tr>
                        <td class="label-cell">{{ __('incident.accident_avoidable') }}</td>
                        <td class="value-cell">
                            {{ $involvedAccident === 'Y' ? __('common.yes') : __('common.no') }}
                        </td>
                        <td class="label-cell">{{ __('incident.description') }}</td>
                        <td class="value-cell">
                            @if ($involvedAccident === 'Y')
                                {{ strip_tags($details['IncidentInvestigationData']['accitent_avoidable_des'] ?? '-') }}
                            @else
                                -
                            @endif
                        </td>
                    </tr>
                @else
                    <tr>
                        <td colspan="4" class="value-cell" style="text-align:center;">
                            {{ __('incident.no_data_selected') }}
                        </td>
                    </tr>
                @endif
            </table>
        @endif
        @if (!empty($details['IncidentInvestigationData']['invest_proposed_action']))
            <table class="info-table">
                <tr>
                    <td colspan="4" class="section-header">
                        {{ __('incident.inv_sec_19') }}
                    </td>
                </tr>

                <tr>
                    <td class="label-cell">{{ __('incident.proposed_action') }}</td>
                    <td class="value-cell" colspan="3">
                        {{ strip_tags($details['IncidentInvestigationData']['invest_proposed_action'] ?? '') }}
                    </td>
                </tr>
            </table>
        @endif
        @if (!empty($review_data) && count($review_data) > 0)
            <table class="info-table">
                <tr>
                    <td colspan="4" class="section-header">{{ __('incident.inv_sec_reviewed_log') }}</td>
                </tr>

                @foreach ($review_data as $data)
                    <tr>
                        <td class="label-cell">{{ __('incident.name') }}</td>
                        <td class="value-cell">
                            {{ getUserName($data->approver_log_id) ?? 'N/A' }}
                        </td>
                        <td class="label-cell">{{ __('incident.reviewed_date_time') }}</td>
                        <td class="value-cell">
                            {{ Displaydatetimeformat($data->approval_date_time) }}
                        </td>
                    </tr>
                    <tr>
                        <td class="label-cell">{{ __('incident.remark') }}</td>
                        <td class="value-cell">
                            {{ $data->app_description }}
                        </td>
                        <td class="label-cell">{{ __('incident.review_status') }}</td>
                        <td class="value-cell">
                            {{ $data->approval_type_id == 1 ? __('incident.approval') : ($data->approval_type_id == 2 ? __('incident.reject') : __('incident.pending')) }}
                        </td>
                    </tr>
                @endforeach
            </table>
        @endif
        @if (!empty($verified_data) && count($verified_data) > 0)
            <table class="info-table">
                <tr>
                    <td colspan="4" class="section-header">{{ __('incident.inv_sec_verified_log') }}</td>
                </tr>

                @foreach ($verified_data as $data)
                    <tr>
                        <td class="label-cell">{{ __('incident.name') }}</td>
                        <td class="value-cell">
                            {{ getUserName($data->approver_log_id) ?? 'N/A' }}
                        </td>
                        <td class="label-cell">{{ __('incident.verified_date_time') }}</td>
                        <td class="value-cell">
                            {{ Displaydatetimeformat($data->approval_date_time) }}
                        </td>
                    </tr>
                    <tr>
                        <td class="label-cell">{{ __('incident.remark') }}</td>
                        <td class="value-cell">
                            {{ $data->app_description }}
                        </td>
                        <td class="label-cell">{{ __('incident.verify_status') }}</td>
                        <td class="value-cell">
                            {{ $data->approval_type_id == 3 ? __('incident.approval') : ($data->approval_type_id == 4 ? __('incident.reject') : __('incident.pending')) }}
                        </td>
                    </tr>
                @endforeach
            </table>
        @endif
        @if (!empty($approved_data) && count($approved_data) > 0)
            <table class="info-table">
                <tr>
                    <td colspan="4" class="section-header">{{ __('incident.inv_sec_approved_log') }}</td>
                </tr>

                @foreach ($approved_data as $data)
                    <tr>
                        <td class="label-cell">{{ __('incident.name') }}</td>
                        <td class="value-cell">
                            {{ getUserName($data->approver_log_id) ?? 'N/A' }}
                        </td>
                        <td class="label-cell">{{ __('incident.approved_date_time') }}</td>
                        <td class="value-cell">
                            {{ Displaydatetimeformat($data->approval_date_time) }}
                        </td>
                    </tr>
                    <tr>
                        <td class="label-cell">{{ __('incident.remark') }}</td>
                        <td class="value-cell">
                            {{ $data->app_description }}
                        </td>
                        <td class="label-cell">{{ __('incident.approve_status') }}</td>
                        <td class="value-cell">
                            {{ $data->approval_type_id == 5 ? __('incident.approval') : ($data->approval_type_id == 6 ? __('incident.reject') : __('incident.pending')) }}
                        </td>
                    </tr>
                @endforeach
            </table>
        @endif




    </div>
@endsection
