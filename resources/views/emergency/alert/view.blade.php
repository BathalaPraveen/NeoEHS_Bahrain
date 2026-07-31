@extends('admin.layouts.layout')
@section('title', __('emergency.emg_alert_view'))
@section('pageurl', admin_url('emergency/alert'))
@push('style')
    <style>
        .table td {
            border: 1px solid #ccc;
            padding: 8px;
            text-align: center;
        }

        #obs_assigner_target_date:disabled,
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

        #equipment_usage_data ul,
        #procedure_data ul {
            margin-bottom: 0;
            padding-left: 30px;
        }

        #equipment_usage_data ul li,
        #procedure_data ul li {
            list-style-type: disc;
            margin-bottom: 6px;
            color: #4a4a4a;
        }

        #contact_data td,
        #contact_data th {
            vertical-align: middle;
        }

        .table-bordered thead th {
            background-color: #f1f1f1 !important;
            color: #000 !important;
            font-weight: 600;
        }

        #equipment_usage_data ul li,
        #procedure_data ul li {
            margin-left: 12px;
            padding-left: 6px;
        }

        #equipment_usage_data ul,
        #procedure_data ul {
            padding-left: 28px;
            margin-top: 10px;
        }

        #equipment_usage_data h4 {
            margin-bottom: 8px !important;
        }
    </style>
@endpush
@section('content')
    <div class="main-content app-content">
        <div class="container-fluid">
            <!--breadcrumb-->
            <div class="card page-breadcrumb d-none d-sm-flex p-2 mb-3">
                <div class="">
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb mb-0 p-0">
                            <li class="breadcrumb-item">
                                <a href="{{ admin_url('home') }}"><i class="bx bx-home-alt"></i></a>
                            </li>
                            <li class="breadcrumb-item" aria-current="page">{{ __('emergency.emg_manag') }}</li>
                            <li class="breadcrumb-item" aria-current="page"><a
                                    href="{{ admin_url('emergency/alert') }}">{{ __('emergency.emg_alert_list') }}</a></li>
                            <li class="breadcrumb-item active" aria-current="page">{{ __('emergency.emg_alert_view') }}</li>
                        </ol>
                    </nav>
                </div>

            </div>
            <div class="row">
                <div class="col">
                    <div class="card mainCard">
                        <div class="card border-top border-0 border-4 border-primary">

                            <div class="card-body">
                                <div class="card-header">
                                    <div class="d-lg-flex align-items-center gap-3">

                                        <div class="position-relative">
                                            <h5 class="card-title">{{ __('emergency.emg_alert_view') }}</h5>
                                        </div>
                                        <div class="ms-auto">
                                            <x-button-back href="{{ admin_url('emergency/alert') }}"></x-button-back>
                                        </div>
                                    </div>
                                </div>
                                <hr />
                                <div class="col-12">
                                    <div class="card p-3">
                                        <div class="container-bg p-9">
                                            <h5>{{ __('emergency.emg_alert_basic_details') }}</h5>
                                        </div>
                                        <div class="card-body p-0">
                                            <div class="table-responsive table-bordered">
                                                <div class="table-responsive">
                                                    <table class="table " style="width: 100%; margin-bottom: 0;">
                                                        <tbody>
                                                            <tr>
                                                                <td style="width: 20%; text-align: left;">
                                                                    <b>{{ __('emergency.emg_alert_id') }}</b>
                                                                </td>
                                                                <td style="width: 5%; text-align: center;">:</td>
                                                                <td style="width: 25%; text-align: left;">
                                                                    {{ $EmergencyData->alert_unique_id }}
                                                                </td>
                                                                <td style="width: 20%; text-align: left;">
                                                                    <b>{{ __('common.reporter_name') }}</b>
                                                                </td>
                                                                <td style="width: 5%; text-align: center;">:</td>
                                                                <td style="width: 25%; text-align: left;">
                                                                    {{ getUsername($EmergencyData->reporter_id) }}
                                                                </td>
                                                            </tr>
                                                            <tr>
                                                                <td style="width: 20%; text-align: left;">
                                                                    <b>{{ __('common.reporter_dis') }}</b>
                                                                </td>
                                                                <td style="width: 5%; text-align: center;">:</td>
                                                                <td style="width: 25%; text-align: left;">
                                                                    {{ getDesignationname($EmergencyData->reporter_designation_id) }}
                                                                </td>
                                                                <td style="width: 20%; text-align: left;">
                                                                    <b>{{ __('common.created_date_time') }}</b></td>
                                                                <td style="width: 5%; text-align: center;">:</td>
                                                                <td style="width: 25%; text-align: left;">
                                                                    {{ Displaydatetimeformat($EmergencyData->created_date_time) }}
                                                                </td>
                                                            </tr>
                                                            <tr>
                                                                <td style="width: 20%; text-align: left;">
                                                                    <b>{{ __('common.company_name') }}</b>
                                                                </td>
                                                                <td style="width: 5%; text-align: center;">:</td>
                                                                <td style="width: 25%; text-align: left;">
                                                                    {{ getCompanyname(isset($EmergencyData->company_id) ? $EmergencyData->company_id : '-') }}
                                                                </td>
                                                                <td style="width: 20%; text-align: left;">
                                                                    <b>{{ __('common.loc_name') }}</b>
                                                                </td>
                                                                <td style="width: 5%; text-align: center;">:</td>
                                                                <td style="width: 25%; text-align: left;">
                                                                    {{ getLocationname(isset($EmergencyData->location_id) ? $EmergencyData->location_id : '-') }}
                                                                </td>
                                                            </tr>
                                                            <tr>
                                                                <td style="width: 20%; text-align: left;">
                                                                    <b>{{ __('common.unit_name') }}</b>
                                                                </td>
                                                                <td style="width: 5%; text-align: center;">:</td>
                                                                <td style="width: 25%; text-align: left;">
                                                                    {{ getUnitname(isset($EmergencyData->unit_id) ? $EmergencyData->unit_id : '-') }}
                                                                </td>
                                                                <td style="width: 20%; text-align: left;">
                                                                    <b>{{ __('common.dept_name') }}</b>
                                                                </td>
                                                                <td style="width: 5%; text-align: center;">:</td>
                                                                <td style="width: 25%; text-align: left;">
                                                                    {{ getDepartment(isset($EmergencyData->department_id) ? $EmergencyData->department_id : '-') }}
                                                                </td>
                                                            </tr>
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div>

                                        </div>
                                    </div>
                                    <div class="card p-3">
                                        <div class="container-bg p-9">
                                            <h5>{{ __('emergency.emg_alert_details_view') }}</h5>
                                        </div>
                                        <div class="card-body p-0">
                                            <div class="table-responsive table-bordered">
                                                <div class="table-responsive">
                                                    <table class="table " style="width: 100%; margin-bottom: 0;">
                                                        <tbody>
                                                            <tr>
                                                                <td style="width: 20%; text-align: left;">
                                                                    <b>{{ __('common.dept_list') }}</b>
                                                                </td>
                                                                <td style="width: 5%; text-align: center;">:</td>
                                                                <td style="width: 25%; text-align: left;">
                                                                    {{ implode(', ', array_map(fn($id) => getDepartment($id), explode(',', $EmergencyData->department_groups))) }}
                                                                </td>
                                                                <td style="width: 20%; text-align: left;">
                                                                    <b>{{ __('administration.employee_list') }}</b>
                                                                </td>
                                                                <td style="width: 5%; text-align: center;">:</td>
                                                                <td style="width: 25%; text-align: left;">
                                                                    {{ implode(', ', array_map(fn($id) => getUsername($id), explode(',', $EmergencyData->employess))) }}
                                                                </td>
                                                            </tr>
                                                            <tr>
                                                                <td style="width: 20%; text-align: left;">
                                                                    <b>{{ __('emergency.disater_typ') }}</b>
                                                                </td>
                                                                <td style="width: 5%; text-align: center;">:</td>
                                                                <td style="width: 25%; text-align: left;">
                                                                    {{ getEmgcyDisastername(isset($EmergencyData->disaster_type_id) ? $EmergencyData->disaster_type_id : '-') }}
                                                                </td>
                                                                <td style="width: 20%; text-align: left;">
                                                                    <b>{{ __('common.description') }}</b>
                                                                </td>
                                                                <td style="width: 5%; text-align: center;">:</td>
                                                                <td colspan="4" style="width: 25%; text-align: left;">
                                                                    {!! $EmergencyData->description !!}
                                                                </td>
                                                            </tr>
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="card p-3">
                                        <div class="container-bg p-9">
                                            <h5>
                                                {{ __('emergency.emg_equ_usa') }}
                                            </h5>
                                        </div>
                                        <div class="card-body p-0">
                                            <div class="table-responsive table-bordered">
                                                <table class="table mb-0">
                                                    <thead>
                                                        <tr>
                                                            <th width="38%" style="text-align:left;">
                                                                {{ __('emergency.equ_typ') }}
                                                            </th>
                                                            <th width="5%" style="text-align:center;">
                                                                :
                                                            </th>
                                                            <th width="57%" style="text-align:left;">
                                                                {{ __('emergency.usg_steps') }}
                                                            </th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        @if (count($equipmentUsage) > 0)
                                                            @foreach ($equipmentUsage as $equipmentGroup)
                                                                @php
                                                                    $rowspan = 0;
                                                                    foreach ($equipmentGroup as $item) {
                                                                        $rowspan += count(
                                                                            explode(',', $item->equipment_steps),
                                                                        );
                                                                    }
                                                                    $firstRow = true;
                                                                @endphp
                                                                @foreach ($equipmentGroup as $item)
                                                                    @php
                                                                        $steps = explode(',', $item->equipment_steps);
                                                                    @endphp
                                                                    @foreach ($steps as $step)
                                                                        <tr>
                                                                            @if ($firstRow)
                                                                                <td rowspan="{{ $rowspan }}"
                                                                                    style="vertical-align:middle; text-align:left;">
                                                                                    <b>
                                                                                        {{ $equipmentGroup[0]->equipment_type }}
                                                                                    </b>
                                                                                </td>
                                                                                <td rowspan="{{ $rowspan }}"
                                                                                    style="vertical-align:middle; text-align:center;">
                                                                                    :
                                                                                </td>
                                                                                @php
                                                                                    $firstRow = false;
                                                                                @endphp
                                                                            @endif
                                                                            <td style="text-align:left;">
                                                                                {{ trim($step) }}
                                                                            </td>
                                                                        </tr>
                                                                    @endforeach
                                                                @endforeach
                                                            @endforeach
                                                        @else
                                                            <tr>
                                                                <td colspan="3" class="text-center">
                                                                    {{ __('emergency.emg_equ_usa_empty') }}
                                                                </td>
                                                            </tr>
                                                        @endif
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- Procedures -->
                                    <div class="card p-3">
                                        <div class="container-bg p-9">
                                            <h5>
                                                {{ __('emergency.pro_steps') }}
                                            </h5>
                                        </div>
                                        <div class="card-body p-0">
                                            <div class="table-responsive table-bordered">
                                                <table class="table mb-0">
                                                    <tbody>
                                                        @if (count($procedures) > 0)
                                                            @foreach ($procedures as $procedure)
                                                                <tr>
                                                                    <td style="text-align:left;">
                                                                        {{ $procedure->procedures }}
                                                                    </td>
                                                                </tr>
                                                            @endforeach
                                                        @else
                                                            <tr>
                                                                <td class="text-center">
                                                                    {{ __('emergency.emg_pro_empty') }}
                                                                </td>
                                                            </tr>
                                                        @endif
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- Contacts -->
                                    <div class="card p-3">
                                        <div class="container-bg p-9">
                                            <h5>
                                                {{ __('emergency.emg_cont') }}
                                            </h5>
                                        </div>
                                        <div class="card-body p-0">
                                            <div class="table-responsive table-bordered">
                                                <table class="table mb-0">
                                                    <thead>
                                                        <tr>
                                                            <th width="42%" style="text-align:left;">
                                                                {{ __('emergency.emg_cont_name') }}
                                                            </th>
                                                            <th width="5%" style="text-align:center;">
                                                                :
                                                            </th>
                                                            <th width="53%" style="text-align:left;">
                                                                {{ __('emergency.emg_cont_num') }}
                                                            </th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        @if (count($contacts) > 0)
                                                            @foreach ($contacts as $contact)
                                                                <tr>
                                                                    <td style="text-align:left;">
                                                                        {{ $contact->emp_name }}
                                                                    </td>
                                                                    <td style="text-align:center;">
                                                                        :
                                                                    </td>
                                                                    <td style="text-align:left;">
                                                                        {{ $contact->contact_no }}
                                                                    </td>
                                                                </tr>
                                                            @endforeach
                                                        @else
                                                            <tr>
                                                                <td colspan="3" class="text-center">
                                                                    {{ __('emergency.emg_cont_empty') }}
                                                                </td>
                                                            </tr>
                                                        @endif
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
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
