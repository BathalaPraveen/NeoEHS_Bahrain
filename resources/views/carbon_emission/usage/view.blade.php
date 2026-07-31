@extends('admin.layouts.layout')
@section('title', __('carbon.view_usage_details'))
@section('pageurl', admin_url('carbon/usage/list'))
@push('style')
    <style>
        .table td {
            border: 1px solid #ccc;
            padding: 8px;
            text-align: left;
            word-break: break-word;
            overflow-wrap: break-word;
            white-space: normal;
        }

        .long-text {
            word-break: break-word;
            overflow-wrap: break-word;
            white-space: normal;
            max-width: 500px;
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
                            <li class="breadcrumb-item">{{ __('carbon.carbon_emission') }}</li>
                            <li class="breadcrumb-item">
                                <a href="{{ admin_url('carbon/usage/list') }}">{{ __('carbon.usage_list') }}</a>
                            </li>
                            <li class="breadcrumb-item active">{{ __('carbon.view_usage') }}</li>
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
                                    <div class="d-flex justify-content-between align-items-center">
                                        <h5 class="card-title mb-0">{{ __('carbon.view_usage_details') }}</h5>
                                        <x-button-back href="{{ admin_url('carbon/usage/list') }}"></x-button-back>
                                    </div>
                                </div>
                            </div>
                            <div class="card">
                                <div class="card-body ">
                                    <div class="row">
                                        <div class="col-12">
                                            <div class="card p-3">
                                                <div class="container-bg p-9">
                                                    <b>{{ __('carbon.basic_details') }}</b>
                                                </div>
                                                <div class="table-responsive">
                                                    <table class="table">
                                                        <tbody>
                                                            <tr>
                                                                <td width="20%"><b>{{ __('carbon.reported_by') }}</b>
                                                                </td>
                                                                <td width="5%">:</td>
                                                                <td width="25%">
                                                                    {{ getUsername($carbonusagedatas->reported) }}
                                                                </td>
                                                                <td width="20%">
                                                                    <b>{{ __('carbon.reported_date_time') }}</b></td>
                                                                <td width="5%">:</td>
                                                                <td width="25%">
                                                                    {{ Displaydatetimeformat($carbonusagedatas->date) ?: '-' }}
                                                                </td>
                                                            </tr>
                                                            <tr>
                                                                <td><b>{{ __('carbon.month') }}</b></td>
                                                                <td>:</td>
                                                                <td colspan="4">
                                                                    {{ $carbonusagedatas->month ?: '-' }}
                                                                </td>
                                                            </tr>
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div>
                                            <!-- USAGE DETAILS -->
                                            <div class="card p-3">
                                                <div class="container-bg p-9">
                                                    <b>{{ __('carbon.usage_details') }}</b>
                                                </div>
                                                <div class="table-responsive">
                                                    <table class="table">
                                                        <tbody>
                                                            <tr>
                                                                <td><b>{{ __('carbon.category') }}</b></td>
                                                                <td>:</td>
                                                                <td>{{ $carbonusagedatas->category }}</td>
                                                                <td><b>{{ __('carbon.subcategory') }}</b></td>
                                                                <td>:</td>
                                                                <td>{{ $carbonusagedatas->subcategory ?: '-' }}</td>
                                                            </tr>
                                                            <tr>
                                                                <td><b>{{ __('carbon.subcategory_data') }}</b></td>
                                                                <td>:</td>
                                                                <td>{{ $carbonusagedatas->subcategorydata ?: '-' }}</td>
                                                                <td><b>{{ __('carbon.country') }}</b></td>
                                                                <td>:</td>
                                                                <td>{{ $carbonusagedatas->country ?: '-' }}</td>
                                                            </tr>
                                                            <tr>
                                                                <td><b>{{ __('carbon.location_name') }}</b></td>
                                                                <td>:</td>
                                                                <td>{{ $carbonusagedatas->location ?: '-' }}</td>
                                                                <td><b>{{ __('carbon.particular_name') }}</b></td>
                                                                <td>:</td>
                                                                <td>{{ $carbonusagedatas->particular ?: '-' }}</td>
                                                            </tr>
                                                            <tr>
                                                                <td><b>{{ __('carbon.uom') }}</b></td>
                                                                <td>:</td>
                                                                <td>{{ $carbonusagedatas->uom_name ?: '-' }}</td>
                                                                <td><b>{{ __('carbon.emission_factor_co2') }}</b></td>
                                                                <td>:</td>
                                                                <td>{{ $carbonusagedatas->ef_value ?: '-' }}</td>
                                                            </tr>
                                                            @if ($carbonusagedatas->uom_name == 'INR')
                                                                <tr>
                                                                    <td><b>{{ __('carbon.usd_conversion') }}</b></td>
                                                                    <td>:</td>
                                                                    <td colspan="4">
                                                                        {{ $carbonusagedatas->usd_value ?: '-' }}
                                                                    </td>
                                                                </tr>
                                                            @endif
                                                            @if ($carbonusagedatas->uom_name == 'KL')
                                                                <tr>
                                                                    <td><b>{{ __('carbon.mt_conversion') }}</b></td>
                                                                    <td>:</td>
                                                                    <td>{{ $carbonusagedatas->mt_value ?: '-' }}</td>
                                                                    <td><b>{{ __('carbon.gj_conversion') }}</b></td>
                                                                    <td>:</td>
                                                                    <td>{{ $carbonusagedatas->gj_value ?: '-' }}</td>
                                                                </tr>
                                                            @endif
                                                            @if ($carbonusagedatas->uom_name == 'KL')
                                                                <tr>
                                                                    <td><b>{{ __('carbon.emission_factor_ch4') }}</b></td>
                                                                    <td>:</td>
                                                                    <td>{{ $carbonusagedatas->ch_ef_value ?: '-' }}</td>
                                                                    <td><b>{{ __('carbon.emission_factor_n2o') }}</b></td>
                                                                    <td>:</td>
                                                                    <td>{{ $carbonusagedatas->n_ef_value ?: '-' }}</td>
                                                                </tr>
                                                                <tr>
                                                                    <td><b>{{ __('carbon.ch4') }}</b></td>
                                                                    <td>:</td>
                                                                    <td>{{ $carbonusagedatas->ch4_result ?: '-' }}</td>
                                                                    <td><b>{{ __('carbon.n2o') }}</b></td>
                                                                    <td>:</td>
                                                                    <td>{{ $carbonusagedatas->n2o_result ?: '-' }}</td>
                                                                </tr>
                                                            @endif
                                                            <tr>
                                                                <td><b>{{ __('carbon.database_details') }}</b></td>
                                                                <td>:</td>
                                                                <td colspan="4" class="long-text">
                                                                    {{ $carbonusagedatas->db_value ?: '-' }}
                                                                </td>
                                                            </tr>
                                                            <tr>
                                                                <td><b>{{ __('carbon.activity_details') }}</b></td>
                                                                <td>:</td>
                                                                <td colspan="4" class="long-text">
                                                                    {{ $carbonusagedatas->activity_value ?: '-' }}
                                                                </td>
                                                            </tr>
                                                            <tr>
                                                                <td><b>{{ __('common.note') }}</b></td>
                                                                <td>:</td>
                                                                <td colspan="4" class="long-text">
                                                                    {{ $carbonusagedatas->description ?: '-' }}
                                                                </td>
                                                            </tr>
                                                            <tr>
                                                                <td><b>{{ __('carbon.usage_quantity') }}</b></td>
                                                                <td>:</td>
                                                                <td>{{ $carbonusagedatas->usage_number ?: '-' }}</td>
                                                                @php
                                                                    $uom = strtoupper(
                                                                        $carbonusagedatas->uom_name ?? '',
                                                                    );
                                                                    $labelMap = [
                                                                        'KL' => 'tCO₂ / GJ',
                                                                        'INR' => 'tCO₂ / INR',
                                                                        'KWH' => 'tCO₂ / kWh',
                                                                        'KG' => 'tCO₂ / KG',
                                                                        'KM' => 'tCO₂ / KM',
                                                                        'MT' => 'tCO₂ / MT',
                                                                    ];
                                                                @endphp
                                                                <td><b>{{ $labelMap[$uom] ?? 'tCO₂' }}</b></td>
                                                                <td>:</td>
                                                                <td>{{ $carbonusagedatas->co2_result ?: '-' }}</td>
                                                            </tr>
                                                            <tr>
                                                                <td><b>{{ __('carbon.total_emission') }}</b></td>
                                                                <td>:</td>
                                                                <td colspan="4">
                                                                    {{ $carbonusagedatas->overall_result ?: '-' }}
                                                                </td>
                                                            </tr>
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
    </div>
@endsection
