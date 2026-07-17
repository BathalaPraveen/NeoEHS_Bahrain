@extends('admin.layouts.layout')
@section('title', 'View Investigation')
@section('pageurl', admin_url('incident/investigation/list'))
@push('style')
    <style>
        .table td {
            border: 1px solid #ccc;
            padding: 8px;
            text-align: center;
        }

        #atar_final_tar_date_time:disabled,
        #fk_obs_so_datetime:disabled {
            background-color: #e9ecef !important;
            color: #495057;
            opacity: 1;
        }

        span#useeafterfix\[\]-error {
            padding: 86px;
        }

        .btn-info,
        .btn-success,
        .btn-danger {
            border-radius: 7px;
            color: white;
        }

        .btn-success {
            background-color: rgb(40, 167, 69);
        }

        .btn-success:hover,
        .btn-success:focus {
            background-color: rgb(40, 167, 69);
        }

        .btn-danger {
            background-color: rgb(220, 53, 69);
        }

        .btn-danger:hover,
        .btn-danger:focus {
            background-color: rgb(220, 53, 69);
        }

        .btn.btn-success.btn-add-small {
            padding: 2px 6px !important;
            font-size: 11px !important;
            line-height: 2 !important;
            height: auto !important;
            min-height: unset !important;
        }

        .btn.btn-success.btn-add-small i {
            font-size: 11px !important;
            line-height: 1 !important;
        }
    </style>
@endpush

@section('content')
    <div class="main-content app-content">
        <div class="container-fluid">
            <div class="card page-breadcrumb d-none d-sm-flex p-2 mb-3">
                <div class="">
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb mb-0 p-0">
                            <li class="breadcrumb-item">
                                <a href="{{ admin_url('home') }}"><i class="bx bx-home-alt"></i></a>
                            </li>
                            <li class="breadcrumb-item" aria-current="page">{{ __('incident.incident') }}</li>
                            <li class="breadcrumb-item active" aria-current="page"><a href="{{ admin_url('incident/reporting/list') }}">{{ __('incident.investigation_list') }}</a></li>
                            <li class="breadcrumb-item" aria-current="page">{{ __('incident.investigation_view') }}</li>
                        </ol>
                    </nav>
                </div>
            </div>
            <!-- row -->
            <div class="row">
                <div class="col">
                    <div class="card mainCard">
                        <div class="card border-top border-0 border-4 border-primary">
                            <div class="card-body ">
                                <div class="card-header">
                                    <div class="d-lg-flex align-items-center gap-3">

                                        <div class="position-relative">
                                            <h5 class="card-title">{{ __('incident.investigation_view') }}</h5>
                                        </div>
                                        <div class="ms-auto">
                                            <x-button-back
                                                href="{{ admin_url('incident/investigation/list') }}"></x-button-back>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    @csrf
                                    <div class="col-12">
                                        <div class="card p-3">
                                            <div class="container-bg p-9">
                                                <h5>{{ __('incident.inv_sec_1') }}</h5>
                                            </div>
                                            <div class="card-body p-0">
                                                <div class="table-responsive table-bordered">
                                                    <table class="table" style="width: 100%; margin-bottom: 0;">
                                                        <tbody>
                                                            <tr>
                                                                <td style="width: 20%; text-align: left;">
                                                                    <b>{{ __('incident.event_date') }}</b>
                                                                </td>
                                                                <td style="width: 5%; text-align: center">:</td>
                                                                <td style="width: 25%; text-align: left;">
                                                                    {{ Displaydateformat($inc_nodif_data->event_date) }}
                                                                </td>
                                                                <td style="width: 20%; text-align: left;"><b>{{ __('incident.event_time') }}</b>
                                                                </td>
                                                                <td style="width: 5%; text-align: center">:</td>
                                                                <td style="width: 25%; text-align: left;">
                                                                    {{ $inc_nodif_data->event_time }}

                                                                </td>
                                                            </tr>
                                                            <tr>
                                                                <td style="width: 20%; text-align: left;">
                                                                    <b>{{ __('common.company_name') }}</b>
                                                                </td>
                                                                <td style="width: 5%; text-align: center;">:</td>
                                                                <td style="width: 25%; text-align: left;">
                                                                    {{ getCompanyname(isset($inc_nodif_data->company_id) ? $inc_nodif_data->company_id : '-') }}
                                                                </td>
                                                                <td style="width: 20%; text-align: left;">
                                                                    <b>{{ __('common.loc_name') }}</b>
                                                                </td>
                                                                <td style="width: 5%; text-align: center;">:</td>
                                                                <td style="width: 25%; text-align: left;">
                                                                    {{ getLocationname(isset($inc_nodif_data->specific_location_id) ? $inc_nodif_data->specific_location_id : '-') }}
                                                                </td>
                                                            </tr>
                                                            <tr>
                                                                <td style="width: 20%; text-align: left;">
                                                                    <b>{{ __('common.unit_name') }}</b>
                                                                </td>
                                                                <td style="width: 5%; text-align: center;">:</td>
                                                                <td style="width: 25%; text-align: left;">
                                                                    {{ getUnitname(isset($inc_nodif_data->location_id) ? $inc_nodif_data->location_id : '-') }}
                                                                </td>
                                                                <td style="width: 20%; text-align: left;">
                                                                    <b>{{ __('common.dept_name') }}</b>
                                                                </td>
                                                                <td style="width: 5%; text-align: center;">:</td>
                                                                <td style="width: 25%; text-align: left;">
                                                                    {{ getDepartment(isset($inc_nodif_data->dept_id) ? $inc_nodif_data->dept_id : '-') }}
                                                                </td>
                                                            </tr>
                                                            <tr>
                                                                <td style="width: 20%; text-align: left;">
                                                                    <b>{{ __('incident.activity') }}</b>
                                                                </td>
                                                                <td>:</td>
                                                                <td style="text-align: left;" colspan="4">
                                                                    {{ $details['IncidentInvestigationData']['activity'] ?? '' }}
                                                                </td>
                                                            </tr>
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div>
                                        </div>
                                        @if (!empty($selectedClass))
                                            <div class="card p-3">
                                                <div class="container-bg p-9">
                                                    <h5>{{ __('incident.inv_sec_2') }}</h5>
                                                </div>
                                                <div class="card-body p-0">
                                                    <div class="table-responsive table-bordered">
                                                        <table class="table " style="width: 100%; margin-bottom: 0;">
                                                            <tbody>
                                                                <tr>
                                                                    <td style="width:23%" class="tthead"><b>{{ __('incident.incident_classification') }}</b></td>
                                                                    <td style="width:2%">:</td>
                                                                    <td style="width:25%" colspan="4">
                                                                        @php
                                                                            $selectedClass = collect(
                                                                                $inc_class,
                                                                            )->whereIn(
                                                                                'classfication_mst_id',
                                                                                $checkClassify ?? [],
                                                                            );
                                                                            $i = 0;
                                                                        @endphp

                                                                        @if ($selectedClass->isNotEmpty())
                                                                            <table>
                                                                                <tr>
                                                                                    @foreach ($selectedClass as $ic)
                                                                                        <td>
                                                                                            &#10003;
                                                                                            &nbsp;{{ $ic['classfication_name'] }}
                                                                                        </td>
                                                                                        @php $i++; @endphp
                                                                                        @if ($i % 3 == 0)
                                                                                </tr>
                                                                        @endif
                                        @endforeach
                                        </tr>
                                        </tbody>

                                        </table>
                                    </div>
                                @else
                                    No data available!
                                    @endif
                                    </td>
                                    </tr>
                                    </table>
                                </div>
                            </div>
                            @endif
                            @if (count($details['superiorAllDetails'] ?? []) > 0)
                                <div class="card p-3">
                                    <div class="container-bg p-9">
                                        <h5>{{ __('incident.inv_sec_3') }}</h5>
                                    </div>
                                    <div class="card-body p-0">
                                        <div class="table-responsive table-bordered">
                                            <table class="table " style="width: 100%; margin-bottom: 0;">
                                                <thead>
                                                    <tr>
                                                        <th class="align-middle text-center"style="border: 1px solid #ccc;">
                                                            {{ __('common.emp_name') }}</th>
                                                        <th class="align-middle text-center"style="border: 1px solid #ccc;">
                                                           {{ __('common.emp_id') }}</th>
                                                        <th class="align-middle text-center"style="border: 1px solid #ccc;">
                                                            {{ __('common.phone') }}</th>
                                                        <th class="align-middle text-center"style="border: 1px solid #ccc;">
                                                            {{ __('common.present') }}</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @php
                                                        $n = isset($details['superiorAllDetails'])
                                                            ? count($details['superiorAllDetails'])
                                                            : 0;
                                                    @endphp

                                                    @if ($n > 0)
                                                        @for ($i = 0; $i < $n; $i++)
                                                            <tr>
                                                                <td style="width: 25%;text-align:left">
                                                                    {{ getUsername($details['superiorAllDetails'][$i]['name'] ?? '-') }}
                                                                </td>
                                                                <td style="width: 25%;text-align:left">
                                                                    {{ $details['superiorAllDetails'][$i]['emp_id'] ?? '-' }}
                                                                </td>
                                                                <td style="width: 25%;text-align:left">
                                                                    {{ $details['superiorAllDetails'][$i]['phone'] ?? '-' }}
                                                                </td>
                                                                <td style="width: 25%;text-align:left">
                                                                    @php
                                                                        $present =
                                                                            $details['superiorAllDetails'][$i][
                                                                                'present'
                                                                            ] ?? '';
                                                                    @endphp
                                                                    {{ $present == 'Y' ? __('common.yes') : ($present == 'N' ? __('common.no') : '-') }}
                                                                </td>
                                                            </tr>
                                                        @endfor
                                                    @else
                                                        <tr>
                                                            <td colspan="4" class="text-center">No data
                                                                available</td>
                                                        </tr>
                                                    @endif
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            @endif
                            @if (!empty($investigation_emp) && count($investigation_emp) > 0)
                                <div class="card p-3">
                                    <div class="container-bg p-9">
                                        <h5>{{ __('incident.inv_sec_3a') }}</h5>
                                    </div>
                                    <div class="card-body p-0">
                                        <div class="table-responsive table-bordered">
                                            <table class="table " style="width: 100%; margin-bottom: 0;">
                                                <thead>
                                                    <tr>
                                                        <th class="text-center"style="border: 1px solid #ccc;">
                                                           {{ __('common.emp_name') }}</th>
                                                        <th class="text-center"style="border: 1px solid #ccc;">
                                                            {{ __('common.emp_id') }}</th>
                                                        <th class="text-center"style="border: 1px solid #ccc;">
                                                            {{ __('common.des') }}</th>
                                                        <th class="text-center"style="border: 1px solid #ccc;">
                                                           {{ __('common.ph_num') }}</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @foreach ($investigation_emp as $i => $emp)
                                                        <tr>
                                                            <td style="width: 25%;text-align:left">
                                                                {{ getUserName($emp->emp_name) ?? '-' }}</td>
                                                            <td style="width: 25%;text-align:left">
                                                                {{ $emp->emp_id ?? '-' }}</td>
                                                            <td style="width: 25%;text-align:left">
                                                                {{ getUserdesignation($emp->designation_id) ?? '-' }}
                                                            </td>
                                                            <td style="width: 25%;text-align:left">
                                                                {{ $emp->phone_no ?? '-' }}</td>
                                                        </tr>
                                                    @endforeach
                                                </tbody>
                                            </table>
                                        </div>
                                        <div class="col-md-12 mt-2 border">
                                            <div class="container-bg p-10">
                                                <h6>{{ __('incident.investigation_summary') }}</h6>
                                            </div>
                                            @if (!empty($details['incidentTeamSummary']) && $details['incidentTeamSummary']->isNotEmpty())
                                                @php
                                                    $summary = $details['incidentTeamSummary']->first();
                                                @endphp
                                                <div class="mt-2 mx-2" style="width: 25%;text-align:left">
                                                    {!! strip_tags($summary->investigation_team_summary) !!}
                                                </div>
                                            @endif
                                        </div>
                                    </div>
                                </div>

                            @endif
                            @if (!empty($inc_nodif_data))
                                <div class="card p-3">
                                    <div class="container-bg p-9">
                                        <h5>{{ __('incident.inv_sec_4') }}</h5>
                                    </div>
                                    <div class="card-body p-0">
                                        <div class="table-responsive table-bordered">
                                            <table class="table " style="width: 100%; margin-bottom: 0;">
                                                <thead>
                                                    <tr>
                                                        <th
                                                            class="align-middle text-center"style="border: 1px solid #ccc;">
                                                           {{ __('common.emp_id') }}</th>
                                                        <th
                                                            class="align-middle text-center"style="border: 1px solid #ccc;">
                                                            {{ __('common.name') }}</th>
                                                        <th
                                                            class="align-middle text-center"style="border: 1px solid #ccc;">
                                                            {{ __('common.des') }}</th>
                                                        <th
                                                            class="align-middle text-center"style="border: 1px solid #ccc;">
                                                            {{ __('incident.phone_no') }}</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <tr>
                                                        <td style="width: 25%;text-align:left">
                                                            {{ $inc_nodif_data->ic_passport_no ?? '-' }}</td>
                                                        <td style="width: 25%;text-align:left">
                                                            {{ $inc_nodif_data->event_report_name ?? '-' }}
                                                        </td>
                                                        <td style="width: 25%;text-align:left">
                                                            {{ getUserdesignation($inc_nodif_data->event_report_designation) ?? '-' }}
                                                        </td>
                                                        <td style="width: 25%;text-align:left">
                                                            {{ $inc_nodif_data->phone_no ?? '-' }}</td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            @endif
                            @if (!empty($details['IncidentInvestigationData']['inc_authority_involved']))
                                <div class="card p-3">
                                    <div class="container-bg p-9">
                                        <h5>{{ __('incident.inv_sec_5') }}</h5>
                                    </div>
                                    <div class="card-body p-0">
                                        <div class="table-responsive table-bordered">
                                            <table class="table " style="width: 100%; margin-bottom: 0;">
                                                <tbody>
                                                    @php
                                                        $involved =
                                                            $details['IncidentInvestigationData'][
                                                                'inc_authority_involved'
                                                            ] ?? null;
                                                    @endphp
                                                    @if ($involved === 'Y' || $involved === 'N')
                                                        <tr>
                                                            <td style="width: 20%;" class="tthead">
                                                                <b>{{ __('incident.authority_involved') }}</b>
                                                            </td>
                                                            <td style="width: 5%;">:</td>
                                                            <td style="width: 25%; text-align: left;">
                                                                {{ $involved === 'Y' ? __('common.yes') : __('common.no') }}
                                                            </td>
                                                            <td style="width: 20%;">
                                                                <b>{{ __('incident.description') }}</b>
                                                            </td>
                                                            <td style="width: 5%;">:</td>
                                                            <td style="width: 25%; text-align: left;">
                                                                @if ($involved === 'Y')
                                                                    {{ strip_tags($details['IncidentInvestigationData']['authority_involved_detail'] ?? '-') }}
                                                                @else
                                                                    -
                                                                @endif
                                                            </td>
                                                        </tr>
                                                    @else
                                                        <tr>
                                                            <td colspan="4" class="text-center"
                                                                style="padding: 8px; border: 1px solid #ddd;">
                                                                No data selected
                                                            </td>
                                                        </tr>
                                                    @endif
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            @endif
                            @if (count($details['personemptoiInterdetailviewd'] ?? []) > 0)
                                <div class="card p-3">
                                    <div class="container-bg p-9">
                                        <h5>{{ __('incident.inv_sec_6a') }}</h5>
                                    </div>

                                    <div class="card-body p-0">
                                        <div class="table-responsive table-bordered">
                                            <table class="table " style="width: 100%; margin-bottom: 0;">
                                                <thead>
                                                    <tr>
                                                        <th
                                                            class="align-middle text-center"style="border: 1px solid #ccc;">
                                                            {{ __('common.emp_name') }}
                                                        </th>
                                                        <th
                                                            class="align-middle text-center"style="border: 1px solid #ccc;">
                                                           {{ __('common.emp_id') }}</th>
                                                        <th
                                                            class="align-middle text-center"style="border: 1px solid #ccc;">
                                                            {{ __('common.des') }}</th>
                                                        <th
                                                            class="align-middle text-center"style="border: 1px solid #ccc;">
                                                            {{ __('common.dept') }}</th>
                                                        <th
                                                            class="align-middle text-center"style="border: 1px solid #ccc;">
                                                            {{ __('common.dept_head') }}</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @php $emptoiInterviedetailswdList = $details['personemptoiInterdetailviewd'] ?? []; @endphp

                                                    @forelse ($emptoiInterviedetailswdList as $i => $emptoidt)
                                                        <tr class="align-middle">
                                                            <td style="width: 25%;text-align:left">
                                                                {{ getUsername($emptoidt->emp_name) ?? '-' }}</td>
                                                            <td style="width: 25%;text-align:left">
                                                                {{ $emptoidt->emp_id ?? '-' }}</td>
                                                            <td style="width: 25%;text-align:left">
                                                                {{ getUserdesignation($emptoidt->designation) ?? '-' }}
                                                            </td>
                                                            <td style="width: 25%;text-align:left">
                                                                {{ getDepartment($emptoidt->department) ?? '-' }}</td>
                                                            <td style="width: 25%;text-align:left">
                                                                {{ getUsername($emptoidt->dept_head) ?? '-' }}</td>
                                                        </tr>
                                                    @empty
                                                        <tr>
                                                            <td colspan="4" class="text-center">No
                                                                interviewed persons available.</td>
                                                        </tr>
                                                    @endforelse
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            @endif
                            @if (count($details['personconInterdetailviewd'] ?? []) > 0)
                                <div class="card p-3">
                                    <div class="container-bg p-9">
                                        <h5>{{ __('incident.inv_sec_6b') }}</h5>
                                    </div>

                                    <div class="card-body p-0">
                                        <div class="table-responsive table-bordered">
                                            <table class="table " style="width: 100%; margin-bottom: 0;">
                                                <thead>
                                                    <tr>
                                                        <th
                                                            class="align-middle text-center"style="border: 1px solid #ccc;">
                                                            {{ __('common.contract_name') }}
                                                        </th>
                                                        <th
                                                            class="align-middle text-center"style="border: 1px solid #ccc;">
                                                            {{ __('common.des') }}</th>
                                                        <th
                                                            class="align-middle text-center"style="border: 1px solid #ccc;">
                                                            {{ __('common.ph_num') }}</th>
                                                        <th
                                                            class="align-middle text-center"style="border: 1px solid #ccc;">
                                                            {{ __('common.remarks') }}</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @php $ContractorInterviedetailswdList = $details['personconInterdetailviewd'] ?? []; @endphp

                                                    @forelse ($ContractorInterviedetailswdList as $i => $contractordt)
                                                        <tr class="align-middle">
                                                            <td style="width: 25%;text-align:left">
                                                                {{ $contractordt->con_name ?? '-' }}</td>
                                                            <td style="width: 25%;text-align:left">
                                                                {{ $contractordt->contract_designation ?? '-' }}</td>
                                                            <td style="width: 25%;text-align:left">
                                                                {{ $contractordt->phone_number ?? '-' }}</td>
                                                            <td style="width: 25%;text-align:left">
                                                                {{ $contractordt->remarks ?? '-' }}</td>
                                                        </tr>
                                                    @empty
                                                        <tr>
                                                            <td colspan="4" class="text-center">No
                                                                interviewed persons available.</td>
                                                        </tr>
                                                    @endforelse
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            @endif
                            @if (!empty($details['IncidentInvestigationData']['competency_records']))
                                <div class="card p-3">
                                    <div class="container-bg p-9">
                                        <h5>{{ __('incident.inv_sec_7') }}</h5>
                                    </div>
                                    <div class="card-body p-0">
                                        <div class="table-responsive table-bordered">
                                            <table class="table " style="width: 100%; margin-bottom: 0;">
                                                <tbody>
                                                    <tr>
                                                        <td style="width: 20%;" class="tthead">
                                                            <b>{{ __('incident.competency_record') }}</b>
                                                        </td>
                                                        <td style="width: 5%;">:</td>
                                                        <td style="width: 75%;text-align:left" colspan="4">
                                                            {{ strip_tags($details['IncidentInvestigationData']['competency_records'] ?? '-') }}
                                                        </td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            @endif
                            @if (count($details['AssetAllDetails'] ?? []) > 0)

                                <div class="card p-3">
                                    <div class="container-bg p-9">
                                        <h5>{{ __('incident.inv_sec_8') }}</h5>
                                    </div>

                                    @php
                                        $assetDetailsVisible =
                                            isset($details['IncidentInvestigationData']['asset_details']) &&
                                            $details['IncidentInvestigationData']['asset_details'] == 'Y';
                                        $assetList = $details['AssetAllDetails'] ?? [];
                                    @endphp

                                    @if (isset($details['IncidentInvestigationData']['asset_details']) &&
                                            $details['IncidentInvestigationData']['asset_details'] === 'Y')
                                        <div class="card-body p-0">
                                            <div class="table-responsive table-bordered">
                                                <table class="table " style="width: 100%; margin-bottom: 0;">
                                                    <thead>
                                                        <tr>
                                                            <th style="border: 1px solid #ccc;">{{ __('incident.est_cost_damage') }}
                                                            </th>
                                                            <th style="border: 1px solid #ccc;">{{ __('incident.name_of_operator_driver_master') }}</th>
                                                            <th style="border: 1px solid #ccc;">{{ __('incident.phone_no') }}</th>
                                                            <th style="border: 1px solid #ccc;">{{ __('incident.owner_company_name') }}</th>
                                                            <th style="border: 1px solid #ccc;">{{ __('incident.plate_no') }}</th>
                                                            <th style="border: 1px solid #ccc;">{{ __('incident.plate_no') }}</th>
                                                            <th style="border: 1px solid #ccc;">{{ __('incident.description') }}</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        @forelse ($assetList as $i => $asset)
                                                            <tr>
                                                                <td style="width: 13%;text-align:left">
                                                                    {{ $asset['est_cost_of_damage'] ?? '-' }}
                                                                </td>
                                                                <td style="width: 13%;text-align:left">
                                                                    {{ $asset['name_of_operator_driver_master'] ?? '-' }}
                                                                </td>
                                                                <td style="width: 13%;text-align:left">
                                                                    {{ $asset['phone_no'] ?? '-' }}</td>
                                                                <td style="width: 13%;text-align:left">
                                                                    {{ $asset['owner_comp_name'] ?? '-' }}</td>
                                                                <td style="width: 13%;text-align:left">
                                                                    {{ $asset['plate_no'] ?? '-' }}</td>
                                                                <td style="width: 13%;text-align:left">
                                                                    {{ $asset['description'] ?? '-' }}</td>
                                                            </tr>
                                                        @empty
                                                            <tr>
                                                                <td colspan="4" class="text-center">No
                                                                    asset data available</td>
                                                            </tr>
                                                        @endforelse
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    @else
                                        <div class="card-body border">
                                            <p> {{ __('incident.no_data_available') }}</p>
                                        </div>
                                    @endif
                                </div>
                            @endif
                            @if (count($details['personInterviewd'] ?? []) > 0)
                                <div class="card p-3">
                                    <div class="container-bg p-9">
                                        <h5>{{ __('incident.inv_sec_9a') }}</h5>
                                    </div>

                                    <div class="card-body p-0">
                                        <div class="table-responsive table-bordered">
                                            <table class="table" style="width: 100%; margin-bottom: 0;">
                                                <thead>
                                                    <tr>
                                                        <th
                                                            class="align-middle text-center"style="border: 1px solid #ccc;">
                                                            {{ __('common.emp_name') }}</th>
                                                        <th
                                                            class="align-middle text-center"style="border: 1px solid #ccc;">
                                                           {{ __('common.emp_id') }}</th>
                                                        <th
                                                            class="align-middle text-center"style="border: 1px solid #ccc;">
                                                            {{ __('common.des') }}</th>
                                                        <th
                                                            class="align-middle text-center"style="border: 1px solid #ccc;">
                                                            {{ __('common.ph_num') }}</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @php $personInterviewdList = $details['personInterviewd'] ?? []; @endphp

                                                    @forelse ($personInterviewdList as $i => $emp)
                                                        <tr class="align-middle">
                                                            <td style="width: 25%;text-align:left">
                                                                {{ getUserName($emp->emp_name) ?? '-' }}</td>
                                                            <td style="width: 25%;text-align:left">
                                                                {{ $emp->emp_id ?? '-' }}
                                                            </td>
                                                            <td style="width: 25%;text-align:left">
                                                                {{ getUserdesignation($emp->job_title) ?? '-' }}
                                                            </td>
                                                            <td style="width: 25%;text-align:left">
                                                                {{ $emp->phone ?? '-' }}
                                                            </td>
                                                        </tr>
                                                    @empty
                                                        <tr>
                                                            <td colspan="4" class="text-center">No
                                                                interviewed persons available.</td>
                                                        </tr>
                                                    @endforelse
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            @endif
                            @if (count($details['personconInterviewd'] ?? []) > 0)
                                <div class="card p-3">
                                    <div class="container-bg p-9">
                                        <h5>{{ __('incident.inv_sec_9b') }}</h5>
                                    </div>

                                    <div class="card-body p-0">
                                        <div class="table-responsive table-bordered">
                                            <table class="table " style="width: 100%; margin-bottom: 0;">
                                                <thead>
                                                    <tr>
                                                        <th
                                                            class="align-middle text-center"style="border: 1px solid #ccc;">
                                                            {{ __('common.contract_name') }}
                                                        </th>
                                                        <th
                                                            class="align-middle text-center"style="border: 1px solid #ccc;">
                                                            {{ __('common.des') }}</th>
                                                        <th
                                                            class="align-middle text-center"style="border: 1px solid #ccc;">
                                                            {{ __('common.ph_num') }}</th>
                                                        <th
                                                            class="align-middle text-center"style="border: 1px solid #ccc;">
                                                            {{ __('common.remarks') }}</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @php $ContractorInterviewdList = $details['personconInterviewd'] ?? []; @endphp

                                                    @forelse ($ContractorInterviewdList as $i => $contractor)
                                                        <tr class="align-middle">
                                                            <td style="width: 25%;text-align:left">
                                                                {{ $contractor->con_name ?? '-' }}</td>
                                                            <td style="width: 25%;text-align:left">
                                                                {{ $contractor->job_title ?? '-' }}</td>
                                                            <td style="width: 25%;text-align:left">
                                                                {{ $contractor->phone ?? '-' }}</td>
                                                            <td style="width: 25%;text-align:left">
                                                                {{ $contractor->remark ?? '-' }}</td>
                                                        </tr>
                                                    @empty
                                                        <tr>
                                                            <td colspan="4" class="text-center">No
                                                                interviewed persons available.</td>
                                                        </tr>
                                                    @endforelse
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            @endif
                            @if (count($details['circumstanceDetails'] ?? []) > 0)
                                <div class="card p-3">
                                    <div class="container-bg p-9">
                                        <h5>{{ __('incident.view_sec_10') }}</h5>
                                    </div>

                                    <div class="card-body p-0">
                                        <div class="table-responsive table-bordered">
                                            <table class="table " style="width: 100%; margin-bottom: 0;">
                                                <thead>
                                                    <tr>
                                                        <th
                                                            class="align-middle text-center"style="border: 1px solid #ccc;">
                                                            {{ __('incident.step') }} 1</th>
                                                        <th></th>
                                                        <th
                                                            class="align-middle text-center"style="border: 1px solid #ccc;">
                                                            {{ __('incident.step') }} 2</th>
                                                        <th></th>
                                                        <th
                                                            class="align-middle text-center"style="border: 1px solid #ccc;">
                                                            {{ __('incident.step') }} 3</th>
                                                        <th></th>
                                                        <th
                                                            class="align-middle text-center"style="border: 1px solid #ccc;">
                                                            {{ __('incident.step') }} 4</th>
                                                        <th></th>
                                                        <th
                                                            class="align-middle text-center"style="border: 1px solid #ccc;">
                                                            {{ __('incident.step') }} 5</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @php
                                                        $circumstanceList = $details['circumstanceDetails'] ?? [];
                                                        $n = count($circumstanceList);
                                                    @endphp

                                                    @for ($i = 0; $i < $n; $i++)
                                                        <tr class="align-middle">
                                                            <td style="width: 20%;text-align:left">
                                                                {{ $circumstanceList[$i]['circumstance_desc'] ?? '-' }}
                                                            </td>
                                                            <td class="text-center"><i class="fas fa-arrow-right"
                                                                    style="font-size: 1.5em;"></i></td>
                                                            <td style="width: 20%;text-align:left">
                                                                {{ $circumstanceList[$i]['circumstance_desc_two'] ?? '-' }}
                                                            </td>
                                                            <td class="text-center"><i class="fas fa-arrow-right"
                                                                    style="font-size: 1.5em;"></i></td>
                                                            <td style="width: 20%;text-align:left">
                                                                {{ $circumstanceList[$i]['circumstance_desc_three'] ?? '-' }}
                                                            </td>
                                                            <td class="text-center"><i class="fas fa-arrow-right"
                                                                    style="font-size: 1.5em;"></i></td>
                                                            <td style="width: 20%;text-align:left">
                                                                {{ $circumstanceList[$i]['circumstance_desc_four'] ?? '-' }}
                                                            </td>
                                                            <td class="text-center"><i class="fas fa-arrow-right"
                                                                    style="font-size: 1.5em;"></i></td>
                                                            <td style="width: 20%;text-align:left">
                                                                {{ $circumstanceList[$i]['circumstance_desc_five'] ?? '-' }}
                                                            </td>
                                                        </tr>
                                                    @endfor
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            @endif
                            @if (!empty($details['IncidentInvestigationData']['immediate_causes']))
                                <div class="card p-3">
                                    <div class="container-bg p-9">
                                        <h5>{{ __('incident.inv_sec_11') }}</h5>
                                    </div>
                                    <div class="card-body p-0">
                                        <div class="table-responsive table-bordered">
                                            <table class="table " style="width: 100%; margin-bottom: 0;">
                                                <tbody>
                                                    <tr>
                                                        <td style="text-align:left;width: 20%;" class="tthead">
                                                            <b>{{ __('incident.description') }}</b>
                                                        </td>
                                                        <td style="width: 5%;">:</td>
                                                        <td colspan="4" style="width: 75%;text-align:left">
                                                            {{ strip_tags($details['IncidentInvestigationData']['immediate_causes'] ?? '') }}
                                                        </td>
                                                    </tr>

                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            @endif
                            @if (!empty($details['IncidentInvestigationData']['possible_root_causes']))
                                <div class="card p-3">
                                    <div class="container-bg p-9">
                                        <h5>{{ __('incident.inv_sec_12') }}</h5>
                                    </div>
                                    <div class="card-body p-0">
                                        <div class="table-responsive table-bordered">
                                            <table class="table " style="width: 100%; margin-bottom: 0;">
                                                <tbody>
                                                    <tr>
                                                        <td style="text-align:left;width: 20%;" class="tthead">
                                                            <b>{{ __('incident.description') }}</b>
                                                        </td>
                                                        <td style="width: 5%;">:</td>
                                                        <td colspan="4" style="width: 75%;text-align:left">
                                                            {{ strip_tags($details['IncidentInvestigationData']['possible_root_causes'] ?? '') }}
                                                        </td>
                                                    </tr>

                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            @endif
                            @if (!empty($details['IncidentInvestigationData']['contribute_causal_factor']))
                                <div class="card p-3">
                                    <div class="container-bg p-9">
                                        <h5>{{ __('incident.inv_sec_13') }}</h5>
                                    </div>
                                    <div class="card-body p-0">
                                        <div class="table-responsive table-bordered">
                                            <table class="table " style="width: 100%; margin-bottom: 0;">
                                                <tbody>
                                                    <tr>
                                                        <td style="width: 20%; text-align:left;">
                                                            <b>{{ __('incident.description') }}</b>
                                                        </td>
                                                        <td style="width: 5%;">:</td>
                                                        <td colspan="4" style="width: 75%;text-align:left">
                                                            {{ strip_tags($details['IncidentInvestigationData']['contribute_causal_factor'] ?? '') }}
                                                        </td>
                                                    </tr>

                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            @endif
                            @if (!empty($details['rootUpload']->description))
                                <div class="card p-3">
                                    <div class="container-bg p-9">
                                        <h5>{{ __('incident.inv_sec_14') }}</h5>
                                    </div>
                                    <div class="card-body p-0">
                                        <div class="table-responsive table-bordered">
                                            <table class="table " style="width: 100%; margin-bottom: 0;">
                                                <tbody>
                                                    <tr>
                                                        <td style="text-align:left;width: 20%;" class="tthead">
                                                            <b>{{ __('incident.description') }}</b>
                                                        </td>
                                                        <td style="width: 5%;">:</td>
                                                        <td colspan="4" style="width: 75%;text-align:left">
                                                            {{ strip_tags($details['rootUpload']->description ?? '') }}
                                                        </td>
                                                    </tr>

                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            @endif
                            @if (!empty($details['IncidentInvestigationData']['hazard_risk_identify']))
                                <div class="card p-3">
                                    <div class="container-bg p-9">
                                        <h5>
                                            <h5>{{ __('incident.inv_sec_15') }}</h5>
                                    </div>
                                    <div class="card-body p-0">
                                        <div class="table-responsive table-bordered">
                                            <table class="table " style="width: 100%; margin-bottom: 0;">
                                                <tbody>
                                                    @php
                                                        $involvedAuthority =
                                                            $details['IncidentInvestigationData'][
                                                                'hazard_risk_identify'
                                                            ] ?? null;
                                                    @endphp
                                                    @if ($involvedAuthority === 'Y' || $involvedAuthority === 'N')
                                                        <tr>
                                                            <td style="width: 20%; text-align:left;">
                                                                <b>{{ __('incident.authority_involved') }}</b>
                                                            </td>
                                                            <td style="width: 5%;">:</td>
                                                            <td colspan="4" style="width: 75%;text-align:left">
                                                                {{ $involvedAuthority === 'Y' ? __('common.yes') : __('common.no') }}
                                                            </td>
                                                        </tr>
                                                    @else
                                                        <tr>
                                                            <td colspan="4" class="text-center"
                                                                style="padding: 8px; border: 1px solid #ddd;">
                                                                No data selected
                                                            </td>
                                                        </tr>
                                                    @endif
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            @endif
                            @if (count($details['activePlanAllDetails'] ?? []) > 0)
                                <div class="card p-3">
                                    <div class="container-bg p-9">
                                        <h5>{{ __('incident.inv_sec_16') }}</h5>
                                    </div>

                                    <div class="card-body p-0">
                                        <div class="table-responsive table-bordered">
                                            <table class="table " style="width: 100%; margin-bottom: 0;">
                                                <thead>
                                                    <tr>
                                                        <th class="align-middle text-center"
                                                            style="border: 1px solid #ccc;">{{ __('incident.corrective_preventive') }}</th>
                                                        <th
                                                            class="align-middle text-center"style="border: 1px solid #ccc;">
                                                            {{ __('incident.responsible_by') }}</th>
                                                        <th
                                                            class="align-middle text-center"style="border: 1px solid #ccc;">
                                                            {{ __('common.date') }}</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @php $AtarInterviewdList = $details['activePlanAllDetails'] ?? []; @endphp

                                                    @forelse ($AtarInterviewdList as $i => $atarDetail)
                                                        <tr class="align-middle">
                                                            <td style="text-align:left">
                                                                {{ $atarDetail->ca_pa_desc ?? '-' }}</td>
                                                            <td style="text-align:left">
                                                                {{ getUserName($atarDetail->resposibility_id) ?? '-' }}
                                                            </td>
                                                            <td style="text-align:left">
                                                                {{ Displaydateformat($atarDetail->date_by_when ?? '-') }}
                                                            </td>
                                                        </tr>
                                                    @empty
                                                        <tr>
                                                            <td colspan="4" class="text-center">No
                                                                interviewed persons available.</td>
                                                        </tr>
                                                    @endforelse
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            @endif
                            @if (count($details['attachAllDetail'] ?? []) > 0)
                                <div class="card p-3">
                                    <div class="container-bg p-9">
                                        <h5>{{ __('incident.inv_sec_17') }}</h5>
                                    </div>

                                    <div class="card-body p-0">
                                        <div class="table-responsive table-bordered">
                                            <table class="table " style="width: 100%; margin-bottom: 0;">
                                                <thead class="table-light text-center">
                                                    <tr>
                                                        <th class="text-left"style="border: 1px solid #ccc;">{{ __('incident.uploaded_file') }}
                                                        </th>
                                                        <th class="text-left"style="border: 1px solid #ccc;">{{ __('incident.description') }}
                                                        </th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @php $AtarInterviewdList = $details['attachAllDetail'] ?? []; @endphp

                                                    @forelse ($AtarInterviewdList as $i => $atarDetail)
                                                        <tr>
                                                            <td style="text-align: left;">
                                                                @php
                                                                    $filePath =
                                                                        '/' .
                                                                        ($atarDetail['file_path'] ?? '') .
                                                                        '/' .
                                                                        ($atarDetail['file_name'] ?? '');
                                                                    $ext = strtolower($atarDetail['file_ext'] ?? '');
                                                                @endphp

                                                                @if (in_array($ext, ['jpg', 'jpeg', 'png', 'gif']))
                                                                    <img src="{{ asset($filePath) }}"
                                                                        alt="Uploaded Image" class="img-thumbnail"
                                                                        style="max-width: 200px; max-height: 150px;">
                                                                @elseif ($ext === 'pdf')
                                                                    <a href="{{ asset($filePath) }}" target="_blank">
                                                                        📄 View Document
                                                                    </a>
                                                                @else
                                                                    <span class="text-muted">Unsupported
                                                                        file</span>
                                                                @endif
                                                            </td>
                                                            <td style="text-align: left;">
                                                                {{ $atarDetail['description'] ?? '-' }}</td>
                                                        </tr>
                                                    @empty
                                                        <tr>
                                                            <td colspan="2" class="text-left">No uploaded
                                                                files available.</td>
                                                        </tr>
                                                    @endforelse
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            @endif
                            @if (!empty($details['IncidentInvestigationData']['accitent_avoidable']))
                                <div class="card p-3">
                                    <div class="container-bg p-9">
                                        <h5>{{ __('incident.inv_sec_18') }}</h5>
                                    </div>
                                    <div class="card-body p-0">
                                        <div class="table-responsive table-bordered">
                                            <table class="table " style="width: 100%; margin-bottom: 0;">
                                                <tbody>
                                                    @php
                                                        $involvedAccident =
                                                            $details['IncidentInvestigationData'][
                                                                'accitent_avoidable'
                                                            ] ?? null;
                                                    @endphp
                                                    @if ($involvedAccident === 'Y' || $involvedAccident === 'N')
                                                        <tr>
                                                            <td style="width: 20%;text-align:left;">
                                                                <b>{{ __('incident.accident_avoidable') }}</b>
                                                            </td>
                                                            <td style="width: 5%;">:</td>
                                                            <td style="width: 25%; text-align: left;">
                                                                {{ $involvedAccident === 'Y' ? __('common.yes') : __('common.no') }}
                                                            </td>
                                                            <td style="width: 20%; text-align:left;">
                                                                <b>{{ __('incident.description') }}</b>
                                                            </td>
                                                            <td style="width: 5%;">:</td>
                                                            <td style="width: 25%; text-align: left;">
                                                                @if ($involvedAccident === 'Y')
                                                                    {{ strip_tags($details['IncidentInvestigationData']['accitent_avoidable_des'] ?? '-') }}
                                                                @else
                                                                    -
                                                                @endif
                                                            </td>
                                                        </tr>
                                                    @else
                                                        <tr>
                                                            <td colspan="4" class="text-center"
                                                                style="padding: 8px; border: 1px solid #ddd;">
                                                                No data selected
                                                            </td>
                                                        </tr>
                                                    @endif
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            @endif
                            @if (!empty($details['IncidentInvestigationData']['invest_proposed_action']))
                                <div class="card p-3">
                                    <div class="container-bg p-9">
                                        <h5>{{ __('incident.inv_sec_19') }}</h5>
                                    </div>
                                    <div class="card-body p-0">
                                        <div class="table-responsive table-bordered">
                                            <table class="table " style="width: 100%; margin-bottom: 0;">
                                                <tbody>
                                                    <tr>
                                                        <td style="text-align:left; width: 20%;" class="tthead">
                                                            <b>{{ __('incident.description') }}</b>
                                                        </td>
                                                        <td style="width: 5%;">:</td>
                                                        <td colspan="4" style="width: 75%; text-align:left">
                                                            {{ strip_tags($details['IncidentInvestigationData']['invest_proposed_action'] ?? '') }}
                                                        </td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            @endif
                            @if (!empty($review_data) && count($review_data) > 0)
                                <div class="card p-3">
                                    <div class="container-bg p-9">
                                        <h5>{{ __('incident.inv_sec_reviewed_log') }}</h5>
                                    </div>
                                    <div class="card-body p-0">
                                        @foreach ($review_data as $data)
                                            <div class="table-responsive table-bordered">
                                                <table class="table  mb-2">
                                                    <tbody>
                                                        <tr>
                                                            <td style="width: 20%; text-align: left;">
                                                                <b>{{ __('incident.name') }}</b>
                                                            </td>
                                                            <td style="width: 5%; text-align: center;">:</td>
                                                            <td style="width: 25%; text-align: left;">
                                                                {{ getUserName($data->approver_log_id) ?? 'N/A' }}
                                                            </td>
                                                            <td style="width: 20%; text-align: left;">
                                                                <b>{{ __('incident.reviewed_date_time') }}</b>
                                                            </td>
                                                            <td style="width: 5%; text-align: center;">:</td>
                                                            <td style="width: 25%; text-align: left;">
                                                                {{ Displaydatetimeformat($data->approval_date_time) }}
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td style="width: 20%; text-align: left;">
                                                                <b>{{ __('incident.remark') }}</b>
                                                            </td>
                                                            <td style="width: 5%; text-align: center;">:</td>
                                                            <td style="width: 25%; text-align: left;">
                                                                {{ $data->app_description }}
                                                            </td>
                                                            <td style="width: 20%; text-align: left;"><b>{{ __('incident.review_status') }}</b></td>
                                                            <td style="width: 5%; text-align: center;">:</td>
                                                            <td style="width: 25%; text-align: left;">
                                                                {{ $data->approval_type_id == 1 ? __('incident.approval') : ($data->approval_type_id == 2 ? __('incident.reject') : __('incident.pending')) }}
                                                            </td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            @endif
                            @if (!empty($verified_data) && count($verified_data) > 0)
                                <div class="card p-3">
                                    <div class="container-bg p-9">
                                        <h5>{{ __('incident.inv_sec_verified_log') }}</h5>
                                    </div>
                                    <div class="card-body p-0">
                                        @foreach ($verified_data as $data)
                                            <div class="table-responsive table-bordered">
                                                <table class="table mb-2">
                                                    <tbody>
                                                        <tr>
                                                            <td style="width: 20%; text-align: left;">
                                                                <b>{{ __('incident.name') }}</b>
                                                            </td>
                                                            <td style="width: 5%; text-align: center;">:</td>
                                                            <td style="width: 25%; text-align: left;">
                                                                {{ getUserName($data->approver_log_id) ?? 'N/A' }}
                                                            </td>
                                                            <td style="width: 20%; text-align: left;">
                                                                <b>{{ __('incident.verified_date_time') }}</b>
                                                            </td>
                                                            <td style="width: 5%; text-align: center;">:</td>
                                                            <td style="width: 25%; text-align: left;">
                                                                {{ Displaydatetimeformat($data->approval_date_time) }}
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td style="width: 20%; text-align: left;">
                                                                <b>{{ __('incident.remark') }}</b>
                                                            </td>
                                                            <td style="width: 5%; text-align: center;">:</td>
                                                            <td style="width: 25%; text-align: left;">
                                                                {{ $data->app_description }}
                                                            </td>
                                                            <td style="width: 20%; text-align: left;"><b>{{ __('incident.verify_status') }}</b></td>
                                                            <td style="width: 5%; text-align: center;">:</td>
                                                            <td style="width: 25%; text-align: left;">
                                                                {{ $data->approval_type_id == 3 ? __('incident.approval') : ($data->approval_type_id == 4 ? __('incident.reject') : __('incident.pending')) }}
                                                            </td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            @endif
                            @if (!empty($approved_data) && count($approved_data) > 0)
                                <div class="card p-3">
                                    <div class="container-bg p-9">
                                        <h5>{{ __('incident.inv_sec_approved_log') }}</h5>
                                    </div>
                                    <div class="card-body p-0">
                                        @foreach ($approved_data as $data)
                                            <div class="table-responsive table-bordered">
                                                <table class="table  mb-2">
                                                    <tbody>
                                                        <tr>
                                                            <td style="width: 20%; text-align: left;">
                                                                <b>{{ __('incident.name') }}</b>
                                                            </td>
                                                            <td style="width: 5%; text-align: center;">:</td>
                                                            <td style="width: 25%; text-align: left;">
                                                                {{ getUserName($data->approver_log_id) ?? 'N/A' }}
                                                            </td>
                                                            <td style="width: 20%; text-align: left;">
                                                                <b>{{ __('incident.approved_date_time') }}</b>
                                                            </td>
                                                            <td style="width: 5%; text-align: center;">:</td>
                                                            <td style="width: 25%; text-align: left;">
                                                                {{ Displaydatetimeformat($data->approval_date_time) }}
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td style="width: 20%; text-align: left;">
                                                                <b>{{ __('incident.remark') }}</b>
                                                            </td>
                                                            <td style="width: 5%; text-align: center;">:</td>
                                                            <td style="width: 25%; text-align: left;">
                                                                {{ $data->app_description }}
                                                            </td>
                                                            <td style="width: 20%; text-align: left;">
                                                                <b>{{ __('incident.approve_status') }}</b>
                                                            </td>
                                                            <td style="width: 5%; text-align: center;">:</td>
                                                            <td style="width: 25%; text-align: left;">
                                                                {{ $data->approval_type_id == 5 ? __('incident.approval') : ($data->approval_type_id == 6 ? __('incident.reject') : __('incident.pending')) }}
                                                            </td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                            </div>
                                        @endforeach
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
    </div>
@stop
