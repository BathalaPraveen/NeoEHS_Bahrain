@extends('admin.layouts.layout')
@section('title', __('carbon.summary'))
@section('pageurl', admin_url('carbon/summary/list'))
@section('content')

<div class="main-content app-content">
    <div class="container-fluid">

        {{-- Breadcrumb --}}
        <div class="card page-breadcrumb d-none d-sm-flex p-2 mb-3">
            <div>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb mb-0 p-0">
                        <li class="breadcrumb-item">
                            <a href="{{ admin_url('home') }}"><i class="bx bx-home-alt"></i></a>
                        </li>
                        <li class="breadcrumb-item" aria-current="page">{{ __('carbon.carbon_emission') }}</li>
                        <li class="breadcrumb-item active" aria-current="page">{{ __('carbon.summary') }}</li>
                    </ol>
                </nav>
            </div>
        </div>

        {{-- Main Report Card --}}
        <div class="row">
            <div class="col-12">
                <div class="card mainCard">
                    <div class="card-header">
                        <div class="d-lg-flex align-items-center gap-3">
                            <div class="position-relative">
                                <h5 class="card-title mb-0">{{ __('carbon.scope1') }}</h5>
                            </div>
                        </div>
                    </div>

                    <div class="card-body">
                        <div class="table-responsive">

                            @php
                            $years = is_array($years) ? $years : [];
                            $scope1 = is_array($scope1) ? $scope1 : [];
                            $scope1_location_wise = is_array($scope1_location_wise) ? $scope1_location_wise : [];

                            $yearlyTotals = array_fill_keys($years, 0);
                            $serialNumber = 1;
                            @endphp

                            <table class="table table-bordered report-table" id="reportTable" style="font-size: 12px;">
                                <thead>
                                    <tr>
                                        <th style="text-align: left; width: 5%; padding-left:5px;">{{ __('common.sno') }}</th>
                                        <th style="text-align: left; width: 15%; padding-left:5px;">{{ __('carbon.particulars') }}</th>
                                        <th style="text-align: left; padding-left:5px;">{{ __('carbon.units') }}</th>

                                        @if(!empty($years))
                                        @foreach($years as $year)
                                        <th style='text-align: left; padding-left:5px;'>{{ __('carbon.fy') }} {{ $year }}</th>
                                        @endforeach
                                        @else
                                        <th style='text-align: left; padding-left:5px;'>{{ __('common.no_data_found') }}</th>
                                        @endif
                                    </tr>
                                </thead>

                                <tbody>
                                    @if(empty($scope1))
                                    <tr>
                                        <td colspan="{{ count($years) + 3 }}" style="text-align: center; font-weight: bold;">
                                            {{ __('common.no_data_found') }}
                                        </td>
                                    </tr>
                                    @else
                                    @foreach($scope1 as $subcategory => $subcategoryData)
                                    @if(is_array($subcategoryData))
                                    @foreach($subcategoryData as $subcategorydata => $particulars)
                                    @if(is_array($particulars))
                                    @foreach($particulars as $particular => $yearsData)
                                    <tr>
                                        <td style="text-align: right; padding-right:5px;">{{ $serialNumber++ }}</td>
                                        <td style="text-align: left; padding-left:5px;">{{ $particular }}</td>
                                        <td style="text-align: left; padding-left:5px;">tCO<sub>2</sub>e</td>

                                        @if(!empty($years))
                                        @foreach($years as $year)
                                        @php
                                        $value = round(is_array($yearsData) ? ($yearsData[$year] ?? 0) : 0, 2);
                                        $yearlyTotals[$year] = ($yearlyTotals[$year] ?? 0) + $value;
                                        @endphp
                                        <td style='text-align: right; padding-right:5px;'>{{ $value }}</td>
                                        @endforeach
                                        @else
                                        <td style='text-align: right; padding-right:5px;'>0</td>
                                        @endif
                                    </tr>
                                    @endforeach
                                    @endif
                                    @endforeach
                                    @endif
                                    @endforeach
                                    @endif
                                </tbody>

                                <tfoot>
                                    <tr>
                                        <th style="text-align: center; font-weight: bold; background-color:#b8cce4;"></th>
                                        <th style="text-align: left; font-weight: bold; background-color:#b8cce4; padding-left:5px;">{{ __('carbon.total_scope1_emission') }}</th>
                                        <th style="text-align: left; font-weight: bold; background-color:#b8cce4; padding-left:5px;">tCO<sub>2</sub>e</th>

                                        @if(!empty($years))
                                        @foreach($years as $year)
                                        <th style='text-align: right; font-weight: bold; background-color:#b8cce4; padding-right:5px;'>
                                            {{ round($yearlyTotals[$year] ?? 0, 2) }}
                                        </th>
                                        @endforeach
                                        @else
                                        <th style='text-align: right; font-weight: bold; background-color:#b8cce4; padding-right:5px;'>0</th>
                                        @endif
                                    </tr>
                                </tfoot>
                            </table>

                            @php
                            $headerColors = [
                            'Belpahar' => '#da9694',
                            'Mines' => '#fabf8f',
                            'Salem' => '#92cddc',
                            ];
                            $fallbackColor = '#787E87';

                            if (!empty($scope1_location_wise)) {
                            ksort($scope1_location_wise);
                            }

                            $locationYears = $years;
                            @endphp

                            @if(!empty($scope1_location_wise))
                            @foreach($scope1_location_wise as $location => $yearData)
                            @php
                            $headerColor = $headerColors[$location] ?? $fallbackColor;
                            @endphp

                            <table class="table table-bordered report-table" style="font-size: 13px !important; font-weight: bold !important;">
                                <thead>
                                    <tr>
                                        <th style="text-align: left; padding-left:5px; width: 5%; background-color:{{ $headerColor }};"></th>
                                        <th style="text-align: left; padding-left:5px; width: 15%; background-color:{{ $headerColor }};">{{ strtoupper($location) }}</th>
                                        <th style="text-align: left; padding-left:5px; background-color:{{ $headerColor }};">{{ __('carbon.units') }}</th>

                                        @foreach($locationYears as $year)
                                        <th style="text-align: left; padding-left:5px; background-color:{{ $headerColor }};">{{ __('carbon.fy') }} {{ $year }}</th>
                                        @endforeach
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td style="text-align: left; padding-left:5px; font-weight: bold;"></td>
                                        <td style="text-align: left; padding-left:5px; font-weight: bold;">{{ __('carbon.total_scope1_emission') }}</td>
                                        <td style="text-align: left; padding-left:5px;">tCO<sub>2</sub>e</td>

                                        @foreach($locationYears as $year)
                                        <td style="text-align: right; padding-right:5px; font-weight: bold;">
                                            {{ isset($yearData[$year]) ? round($yearData[$year], 2) : '-' }}
                                        </td>
                                        @endforeach
                                    </tr>
                                </tbody>
                            </table>
                            @endforeach
                            @endif

                            <table class="table table-bordered report-table" style="font-size: 14px !important; font-weight: bold !important;">
                                <thead>
                                    <tr style="color: white !important;">
                                        <th style="text-align: left; padding-left:5px; width: 5%; background-color: #1f497d;"></th>
                                        <th style="text-align: left; padding-left:5px; width: 15%; background-color: #1f497d;">{{ __('carbon.total_emissions') }}</th>
                                        <th style="text-align: left; padding-left:5px; background-color: #1f497d;">{{ __('carbon.units') }}</th>

                                        @foreach($years as $year)
                                        <th style="text-align: left; padding-left:5px; background-color: #1f497d;">{{ __('carbon.fy') }} {{ $year }}</th>
                                        @endforeach
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td style="text-align: left; padding-left:5px; font-weight: bold;"></td>
                                        <td style="text-align: left; padding-left:5px; font-weight: bold;">{{ __('carbon.total_scope1_emission') }}</td>
                                        <td style="text-align: left; padding-left:5px; font-weight: bold;">tCO<sub>2</sub>e</td>

                                        @if(!empty($years))
                                        @foreach($years as $year)
                                        <td style='text-align: right; font-weight: bold; padding-right:5px;'>
                                            {{ round($yearlyTotals[$year] ?? 0, 2) }}
                                        </td>
                                        @endforeach
                                        @else
                                        <td style='text-align: right; font-weight: bold; padding-right:5px;'>0</td>
                                        @endif
                                    </tr>
                                </tbody>
                            </table>

                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="card mt-4 mainCard">
            <div class="card-header">
                <div class="d-lg-flex align-items-center gap-3">
                    <div class="position-relative">
                        <h5 class="card-title mb-0">{{ __('carbon.scope2') }}</h5>
                    </div>
                </div>
            </div>

            <div class="card-body">
                <div class="table-responsive">
                    @php
                    $scope2 = is_array($scope2) ? $scope2 : [];
                    $scope2_location_wise = is_array($scope2_location_wise) ? $scope2_location_wise : [];

                    $yearlyTotals2 = array_fill_keys($years, 0);
                    $serialNumber2 = 1;
                    @endphp

                    <table class="table table-bordered report-table" style="font-size: 12px;">
                        <thead>
                            <tr>
                                <th style="text-align: left; width: 5%; padding-left:5px;">{{ __('common.sno') }}</th>
                                <th style="text-align: left; width: 15%; padding-left:5px;">{{ __('carbon.particulars') }}</th>
                                <th style="text-align: left; padding-left:5px;">{{ __('carbon.units') }}</th>

                                @if(!empty($years))
                                @foreach($years as $year)
                                <th style='text-align: left; padding-left:5px;'>{{ __('carbon.fy') }} {{ $year }}</th>
                                @endforeach
                                @else
                                <th style='text-align: left; padding-left:5px;'>{{ __('common.no_data_found') }}</th>
                                @endif
                            </tr>
                        </thead>

                        <tbody>
                            @if(empty($scope2))
                            <tr>
                                <td colspan="{{ count($years) + 3 }}" style="text-align: center; font-weight: bold;">
                                    {{ __('common.no_data_found') }}
                                </td>
                            </tr>
                            @else
                            @foreach($scope2 as $subcategory => $subcategoryData)
                            @if(is_array($subcategoryData))
                            @foreach($subcategoryData as $subcategorydata => $particulars)
                            @if(is_array($particulars))
                            @foreach($particulars as $particular => $yearsData)
                            <tr>
                                <td style="text-align: right; padding-right:5px;">{{ $serialNumber2++ }}</td>
                                <td style="text-align: left; padding-left:5px;">{{ $particular }}</td>
                                <td style="text-align: left; padding-left:5px;">tCO<sub>2</sub>e</td>

                                @if(!empty($years))
                                @foreach($years as $year)
                                @php
                                $value2 = round(is_array($yearsData) ? ($yearsData[$year] ?? 0) : 0, 2);
                                $yearlyTotals2[$year] = ($yearlyTotals2[$year] ?? 0) + $value2;
                                @endphp
                                <td style='text-align: right; padding-right:5px;'>{{ $value2 }}</td>
                                @endforeach
                                @else
                                <td style='text-align: right; padding-right:5px;'>0</td>
                                @endif
                            </tr>
                            @endforeach
                            @endif
                            @endforeach
                            @endif
                            @endforeach
                            @endif
                        </tbody>

                        <tfoot>
                            <tr>
                                <th style="text-align: center; font-weight: bold; background-color:#b8cce4;"></th>
                                <th style="text-align: left; font-weight: bold; background-color:#b8cce4; padding-left:5px;">{{ __('carbon.total_scope2_emission') }}</th>
                                <th style="text-align: left; font-weight: bold; background-color:#b8cce4; padding-left:5px;">tCO<sub>2</sub>e</th>

                                @if(!empty($years))
                                @foreach($years as $year)
                                <th style='text-align: right; font-weight: bold; background-color:#b8cce4; padding-right:5px;'>
                                    {{ round($yearlyTotals2[$year] ?? 0, 2) }}
                                </th>
                                @endforeach
                                @else
                                <th style='text-align: right; font-weight: bold; background-color:#b8cce4; padding-right:5px;'>0</th>
                                @endif
                            </tr>
                        </tfoot>
                    </table>

                    @php
                    $headerColors2 = [
                    'Belpahar' => '#da9694',
                    'Mines' => '#fabf8f',
                    'Salem' => '#92cddc',
                    ];
                    $fallbackColor2 = '#787E87';

                    if (!empty($scope2_location_wise)) {
                    ksort($scope2_location_wise);
                    }

                    $locationYears2 = $years;
                    @endphp

                    @if(!empty($scope2_location_wise))
                    @foreach($scope2_location_wise as $location => $yearData)
                    @php
                    $headerColor2 = $headerColors2[$location] ?? $fallbackColor2;
                    @endphp

                    <table class="table table-bordered report-table" style="font-size: 13px !important; font-weight: bold !important;">
                        <thead>
                            <tr>
                                <th style="text-align: left; padding-left:5px; width: 5%; background-color:{{ $headerColor2 }};"></th>
                                <th style="text-align: left; padding-left:5px; width: 15%; background-color:{{ $headerColor2 }};">{{ strtoupper($location) }}</th>
                                <th style="text-align: left; padding-left:5px; background-color:{{ $headerColor2 }};">{{ __('carbon.units') }}</th>

                                @foreach($locationYears2 as $year)
                                <th style="text-align: left; padding-left:5px; background-color:{{ $headerColor2 }};">{{ __('carbon.fy') }} {{ $year }}</th>
                                @endforeach
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td style="text-align: left; padding-left:5px; font-weight: bold;"></td>
                                <td style="text-align: left; padding-left:5px; font-weight: bold;">{{ __('carbon.total_scope2_emission') }}</td>
                                <td style="text-align: left; padding-left:5px;">tCO<sub>2</sub>e</td>

                                @foreach($locationYears2 as $year)
                                <td style="text-align: right; padding-right:5px; font-weight: bold;">
                                    {{ isset($yearData[$year]) ? round($yearData[$year], 2) : '-' }}
                                </td>
                                @endforeach
                            </tr>
                        </tbody>
                    </table>
                    @endforeach
                    @endif

                    <table class="table table-bordered report-table" style="font-size: 14px !important; font-weight: bold !important;">
                        <thead>
                            <tr style="color: white !important;">
                                <th style="text-align: left; padding-left:5px; width: 5%; background-color: #1f497d;"></th>
                                <th style="text-align: left; padding-left:5px; width: 15%; background-color: #1f497d;">{{ __('carbon.total_emissions') }}</th>
                                <th style="text-align: left; padding-left:5px; background-color: #1f497d;">{{ __('carbon.units') }}</th>

                                @foreach($years as $year)
                                <th style="text-align: left; padding-left:5px; background-color: #1f497d;">{{ __('carbon.fy') }} {{ $year }}</th>
                                @endforeach
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td style="text-align: left; padding-left:5px; font-weight: bold;"></td>
                                <td style="text-align: left; padding-left:5px; font-weight: bold;">{{ __('carbon.total_scope2_emission') }}</td>
                                <td style="text-align: left; padding-left:5px; font-weight: bold;">tCO<sub>2</sub>e</td>

                                @if(!empty($years))
                                @foreach($years as $year)
                                <td style='text-align: right; font-weight: bold; padding-right:5px;'>
                                    {{ round($yearlyTotals2[$year] ?? 0, 2) }}
                                </td>
                                @endforeach
                                @else
                                <td style='text-align: right; font-weight: bold; padding-right:5px;'>0</td>
                                @endif
                            </tr>
                        </tbody>
                    </table>

                </div>
            </div>
        </div>
        {{-- ===================== SCOPE 2 END ===================== --}}

        <div class="card mt-4 mainCard">
            <div class="card-header">
                <div class="d-lg-flex align-items-center gap-3">
                    <div class="position-relative">
                        <h5 class="card-title mb-0">{{ __('carbon.scope3') }}</h5>
                    </div>
                </div>
            </div>

            <div class="card-body">
                <div class="row">

                    {{-- LEFT TABLE --}}
                    <div class="col-md-6">
                        <div class="card">
                            <div class="card-body">
                                <div class="table-responsive">

                                    @php
                                    $scope3 = is_array($scope3) ? $scope3 : [];
                                    $years3 = is_array($years3) ? $years3 : [];

                                    $yearlyTotals3 = array_fill_keys($years3, 0);
                                    $serialNumber3 = 1;
                                    @endphp

                                    <table class="table table-bordered report-table" style="font-size: 11px;">
                                        <thead>
                                            <tr>
                                                <th style="text-align: left; width: 7%; padding-left:5px;">{{ __('common.sno') }}</th>
                                                <th style="text-align: left; width: 65%; padding-left:5px;">{{ __('carbon.particulars') }}</th>
                                                <th style="text-align: left; padding-left:5px;">{{ __('carbon.units') }}</th>

                                                @if(!empty($years3))
                                                @foreach($years3 as $year)
                                                <th style="text-align: left; padding-left:5px;">{{ __('carbon.fy') }} {{ $year }}</th>
                                                @endforeach
                                                @else
                                                <th style="text-align: left; padding-left:5px;">{{ __('common.no_data_found') }}</th>
                                                @endif
                                            </tr>
                                        </thead>

                                        <tbody>
                                            @if(empty($scope3))
                                            <tr>
                                                <td colspan="{{ count($years3) + 3 }}" style="text-align: center; font-weight: bold;">
                                                    {{ __('common.no_data_found') }}
                                                </td>
                                            </tr>
                                            @else
                                            @foreach($scope3 as $subcategory => $yearsData)
                                            <tr>
                                                <td style="text-align: right; padding-right:5px;">{{ $serialNumber3++ }}</td>
                                                <td style="text-align: left; padding-left:5px;">{{ $subcategory }}</td>
                                                <td style="text-align: left; padding-left:5px;">tCO<sub>2</sub>e</td>

                                                @if(!empty($years3))
                                                @foreach($years3 as $year)
                                                @php
                                                $value = round($yearsData[$year] ?? 0, 2);
                                                $yearlyTotals3[$year] = ($yearlyTotals3[$year] ?? 0) + $value;
                                                @endphp
                                                <td style="text-align: right; padding-right:5px;">{{ $value }}</td>
                                                @endforeach
                                                @else
                                                <td style="text-align: right; padding-right:5px;">0</td>
                                                @endif
                                            </tr>
                                            @endforeach
                                            @endif
                                        </tbody>

                                        <tfoot>
                                            <tr>
                                                <th style="text-align: center; font-weight: bold; background-color:#b8cce4;"></th>
                                                <th style="text-align: left; font-weight: bold; background-color:#b8cce4; padding-left:5px;">{{ __('carbon.total_scope3_emission') }}</th>
                                                <th style="text-align: left; font-weight: bold; background-color:#b8cce4; padding-left:5px;">tCO<sub>2</sub>e</th>

                                                @if(!empty($years3))
                                                @foreach($years3 as $year)
                                                <th style="text-align: right; font-weight: bold; background-color:#b8cce4; padding-right:5px;">
                                                    {{ round($yearlyTotals3[$year] ?? 0, 2) }}
                                                </th>
                                                @endforeach
                                                @else
                                                <th style="text-align: right; font-weight: bold; background-color:#b8cce4; padding-right:5px;">0</th>
                                                @endif
                                            </tr>
                                        </tfoot>
                                    </table>

                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- RIGHT TABLE --}}
                    <div class="col-md-6">
                        <div class="card">
                            <div class="card-body">
                                <div class="table-responsive">

                                    @php
                                    $headerColors = [
                                    'Belpahar' => '#da9694',
                                    'Mines' => '#fabf8f',
                                    'Salem' => '#92cddc',
                                    'Associate Operations' => '#ffff99',
                                    ];

                                    $fallbackColor = '#787E87';

                                    $scope3_location_wise = is_array($scope3_location_wise) ? $scope3_location_wise : [];

                                    if (!empty($scope3_location_wise)) {
                                    ksort($scope3_location_wise);
                                    }
                                    @endphp

                                    @if(!empty($scope3_location_wise))
                                    @foreach($scope3_location_wise as $location => $yearData)
                                    @php
                                    $headerColor = $headerColors[$location] ?? $fallbackColor;
                                    @endphp

                                    <table class="table table-bordered report-table" style="font-size: 13px !important; font-weight: bold !important;">
                                        <thead>
                                            <tr>
                                                <th style="text-align: left; padding-left:5px; width: 7%; background-color:{{ $headerColor }};"></th>
                                                <th style="text-align: left; padding-left:5px; width: 55%; background-color:{{ $headerColor }};">{{ strtoupper($location) }}</th>
                                                <th style="text-align: left; padding-left:5px; background-color:{{ $headerColor }};">{{ __('carbon.units') }}</th>

                                                @foreach($years3 as $year)
                                                <th style="text-align: left; padding-left:5px; background-color:{{ $headerColor }};">{{ __('carbon.fy') }} {{ $year }}</th>
                                                @endforeach
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr>
                                                <td style="text-align: left; padding-left:5px; font-weight: bold;"></td>
                                                <td style="text-align: left; padding-left:5px; font-weight: bold;">{{ __('carbon.total_scope3_emission') }}</td>
                                                <td style="text-align: left; padding-left:5px;">tCO<sub>2</sub>e</td>

                                                @foreach($years3 as $year)
                                                <td style="text-align: right; padding-right:5px; font-weight: bold;">
                                                    {{ isset($yearData[$year]) ? round($yearData[$year], 2) : '-' }}
                                                </td>
                                                @endforeach
                                            </tr>
                                        </tbody>
                                    </table>
                                    @endforeach
                                    @endif

                                    {{-- TOTAL TABLE --}}
                                    <table class="table table-bordered report-table" style="font-size: 14px !important; font-weight: bold !important;">
                                        <thead>
                                            <tr style="color: white !important;">
                                                <th style="text-align: left; padding-left:5px; width: 5%; background-color: #1f497d;"></th>
                                                <th style="text-align: left; padding-left:5px; width: 15%; background-color: #1f497d;">{{ __('carbon.total_emissions') }}</th>
                                                <th style="text-align: left; padding-left:5px; background-color: #1f497d;">{{ __('carbon.units') }}</th>

                                                @foreach($years3 as $year)
                                                <th style="text-align: left; padding-left:5px; background-color: #1f497d;">{{ __('carbon.fy') }} {{ $year }}</th>
                                                @endforeach
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr>
                                                <td style="text-align: left; padding-left:5px; font-weight: bold;"></td>
                                                <td style="text-align: left; padding-left:5px; font-weight: bold;">{{ __('carbon.total_scope3_emission') }}</td>
                                                <td style="text-align: left; padding-left:5px; font-weight: bold;">tCO<sub>2</sub>e</td>

                                                @if(!empty($years3))
                                                @foreach($years3 as $year)
                                                <td style="text-align: right; font-weight: bold; padding-right:5px;">
                                                    {{ round($yearlyTotals3[$year] ?? 0, 2) }}
                                                </td>
                                                @endforeach
                                                @else
                                                <td style="text-align: right; font-weight: bold; padding-right:5px;">0</td>
                                                @endif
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

        <div class="card mt-4 mainCard">
            <div class="card-header">
                <div class="d-lg-flex align-items-center gap-3">
                    <div class="position-relative">
                        <h5 class="card-title mb-0">{{ __('carbon.total_emission') }}</h5>
                    </div>
                </div>
            </div>

            <div class="card-body">
                <div class="table-responsive">

                    @php
                    $overall_location_wise = is_array($overall_location_wise ?? null) ? $overall_location_wise : [];
                    $total_emission = is_array($total_emission ?? null) ? $total_emission : [];
                    $years = is_array($years ?? null) ? $years : [];

                    $headerColorsOverall = [
                    'Belpahar' => '#da9694',
                    'Mines' => '#fabf8f',
                    'Salem' => '#92cddc',
                    ];

                    $fallbackColorOverall = '#787E87';

                    if (!empty($overall_location_wise)) {
                    ksort($overall_location_wise);
                    }
                    @endphp

                    {{-- LOCATION WISE OVERALL TABLES --}}
                    @if(!empty($overall_location_wise))
                    @foreach($overall_location_wise as $location => $yearData)
                    @php
                    $headerColorOverall = $headerColorsOverall[$location] ?? $fallbackColorOverall;
                    @endphp

                    <table class="table table-bordered report-table" style="font-size: 13px !important; font-weight: bold !important;">
                        <thead>
                            <tr>
                                <th style="text-align: left; padding-left:5px; width: 5%; background-color:{{ $headerColorOverall }};"></th>
                                <th style="text-align: left; padding-left:5px; width: 15%; background-color:{{ $headerColorOverall }};">{{ strtoupper($location) }}</th>
                                <th style="text-align: left; padding-left:5px; background-color:{{ $headerColorOverall }};">{{ __('carbon.units') }}</th>

                                @if(!empty($overallYears))
                                @foreach($overallYears as $year)
                                <th style="text-align: left; padding-left:5px; background-color:{{ $headerColorOverall }};">{{ __('carbon.fy') }} {{ $year }}</th>
                                @endforeach
                                @else
                                <th style="text-align: left; padding-left:5px; background-color:{{ $headerColorOverall }};">{{ __('common.no_data_found') }}</th>
                                @endif
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td style="text-align: left; padding-left:5px; width: 5%;"></td>
                                <td style="text-align: left; padding-left:5px; width: 15%; font-weight: bold;">{{ __('carbon.total_emission') }}</td>
                                <td style="text-align: left; padding-left:5px;">tCO<sub>2</sub>e</td>

                                @if(!empty($overallYears))
                                @foreach($overallYears as $year)
                                <td style="text-align: right; padding-right:5px;">
                                    {{ isset($yearData[$year]) ? round($yearData[$year], 2) : 0 }}
                                </td>
                                @endforeach
                                @else
                                <td style="text-align: right; padding-right:5px;">0</td>
                                @endif
                            </tr>
                        </tbody>
                    </table>
                    @endforeach
                    @endif

                    {{-- FINAL TOTAL EMISSION TABLE --}}
                    <table class="table table-bordered report-table" style="font-size: 14px !important; font-weight: bold !important;">
                        <thead>
                            <tr style="color: white !important;">
                                <th style="text-align: left; padding-left:5px; width: 5%; background-color: #1f497d;"></th>
                                <th style="text-align: left; padding-left:5px; width: 15%; background-color: #1f497d;">{{ __('carbon.total_emission') }}</th>
                                <th style="text-align: left; padding-left:5px; background-color: #1f497d;">{{ __('carbon.units') }}</th>

                                @if(!empty($years))
                                @foreach($years as $year)
                                <th style="text-align: left; padding-left:5px; background-color: #1f497d;">{{ __('carbon.fy') }} {{ $year }}</th>
                                @endforeach
                                @else
                                <th style="text-align: left; padding-left:5px; background-color: #1f497d;">{{ __('common.no_data_found') }}</th>
                                @endif
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td style="text-align: left; padding-left:5px; width: 5%; font-weight: bold;"></td>
                                <td style="text-align: left; padding-left:5px; width: 15%; font-weight: bold;">{{ __('carbon.total_emission') }}</td>
                                <td style="text-align: left; padding-left:5px; font-weight: bold;">tCO<sub>2</sub>e</td>

                                @if(!empty($years))
                                @foreach($years as $year)
                                <td style="text-align: right; font-weight: bold; padding-right:5px;">
                                    {{ round($total_emission[$year] ?? 0, 2) }}
                                </td>
                                @endforeach
                                @else
                                <td style="text-align: right; font-weight: bold; padding-right:5px;">0</td>
                                @endif
                            </tr>
                        </tbody>
                    </table>

                </div>
            </div>
        </div>

        <div class="card mt-4 mainCard">
            <div class="card-header">
                <div class="d-lg-flex align-items-center gap-3">
                    <div class="position-relative">
                        <h5 class="card-title mb-0">{{ __('carbon.production') }}</h5>
                    </div>
                </div>
            </div>

            <div class="card-body">
                <div class="table-responsive">

                    @php
                    $headerColorsProduction = [
                    'Belpahar' => '#da9694',
                    'Mines' => '#fabf8f',
                    'Salem' => '#92cddc',
                    ];

                    $fallbackColorProduction = '#787E87';

                    $location_wise_production = is_array($location_wise_production) ? $location_wise_production : [];
                    $production_years = is_array($production_years) ? $production_years : [];

                    if (!empty($location_wise_production)) {
                    ksort($location_wise_production);
                    }

                    $yearlyTotalProduction = array_fill_keys($production_years, 0);
                    @endphp

                    {{-- LOCATION WISE PRODUCTION --}}
                    @if(!empty($location_wise_production))
                    @foreach($location_wise_production as $location => $yearData)
                    @php
                    $headerColorProduction = $headerColorsProduction[$location] ?? $fallbackColorProduction;
                    @endphp

                    <table class="table table-bordered report-table" style="font-size: 13px !important; font-weight: bold !important;">
                        <thead>
                            <tr>
                                <th style="text-align: left; padding-left:5px; width: 5%; background-color:{{ $headerColorProduction }};"></th>
                                <th style="text-align: left; padding-left:5px; width: 15%; background-color:{{ $headerColorProduction }};">
                                    {{ strtoupper($location) }}
                                </th>
                                <th style="text-align: left; padding-left:5px; background-color:{{ $headerColorProduction }};">
                                    {{ __('carbon.units') }}
                                </th>

                                @foreach($production_years as $year)
                                <th style="text-align: left; padding-left:5px; background-color:{{ $headerColorProduction }};">
                                    {{ __('carbon.fy') }} {{ $year }}
                                </th>
                                @endforeach
                            </tr>
                        </thead>

                        <tbody>
                            <tr>
                                <td style="text-align: left; padding-left:5px; width: 5%;"></td>
                                <td style="text-align: left; padding-left:5px; width: 15%; font-weight: bold;">
                                    {{ __('carbon.total_production') }}
                                </td>
                                <td style="text-align: left; padding-left:5px;">MT</td>

                                @foreach($production_years as $year)
                                @php
                                $productionValue = round($yearData[$year] ?? 0, 2);
                                $yearlyTotalProduction[$year] += $productionValue;
                                @endphp
                                <td style="text-align: right; padding-right:5px;">
                                    {{ $productionValue }}
                                </td>
                                @endforeach
                            </tr>
                        </tbody>
                    </table>
                    @endforeach
                    @else
                    <table class="table table-bordered report-table">
                        <tbody>
                            <tr>
                                <td colspan="{{ count($production_years) + 3 }}" style="text-align:center; font-weight:bold;">
                                    {{ __('common.no_data_found') }}
                                </td>
                            </tr>
                        </tbody>
                    </table>
                    @endif

                    {{-- OVERALL TOTAL PRODUCTION --}}
                    <table class="table table-bordered report-table" style="font-size: 14px !important; font-weight: bold !important;">
                        <thead>
                            <tr style="color: white !important;">
                                <th style="text-align: left; padding-left:5px; width: 5%; background-color: #1f497d;"></th>
                                <th style="text-align: left; padding-left:5px; width: 15%; background-color: #1f497d;">
                                    {{ __('carbon.overall_total_production') }}
                                </th>
                                <th style="text-align: left; padding-left:5px; background-color: #1f497d;">
                                    {{ __('carbon.units') }}
                                </th>

                                @foreach($production_years as $year)
                                <th style="text-align: left; padding-left:5px; background-color: #1f497d;">
                                    {{ __('carbon.fy') }} {{ $year }}
                                </th>
                                @endforeach
                            </tr>
                        </thead>

                        <tbody>
                            <tr>
                                <td style="text-align: left; padding-left:5px; width: 5%; font-weight: bold;"></td>
                                <td style="text-align: left; padding-left:5px; width: 15%; font-weight: bold;">
                                    {{ __('carbon.overall_total_production') }}
                                </td>
                                <td style="text-align: left; padding-left:5px; font-weight: bold;">MT</td>

                                @if(!empty($production_years))
                                @foreach($production_years as $year)
                                <td style="text-align: right; font-weight: bold; padding-right:5px;">
                                    {{ round($yearlyTotalProduction[$year] ?? 0, 2) }}
                                </td>
                                @endforeach
                                @else
                                <td style="text-align: right; font-weight: bold; padding-right:5px;">0</td>
                                @endif
                            </tr>
                        </tbody>
                    </table>

                </div>
            </div>
        </div>
        <div class="card mt-4 mainCard">
            <div class="card-header">
                <div class="d-lg-flex align-items-center gap-3">
                    <div class="position-relative">
                        <h5 class="card-title mb-0">{{ __('carbon.emission_intensity') }}</h5>
                    </div>
                </div>
            </div>

            <div class="card-body">
                <div class="table-responsive">

                    @if(!empty($emission_intensity_ratio))
                    <table class="table table-bordered report-table" style="font-size: 13px !important; font-weight: bold !important;">
                        <thead>
                            <tr>
                                <th style="text-align: left; padding-left:5px; background-color: #e8f5e9;">{{ __('carbon.emission_intensity_ratio') }}</th>
                                <th style="text-align: left; padding-left:5px; background-color: #e8f5e9;">{{ __('carbon.units') }}</th>

                                @if(!empty($overallYears))
                                @foreach($overallYears as $year)
                                <th style="text-align: left; padding-left:5px; background-color: #e8f5e9;">
                                    {{ __('carbon.fy') }} {{ $year }}
                                </th>
                                @endforeach
                                @else
                                <th style="text-align: left; padding-left:5px; background-color: #e8f5e9;">
                                    {{ __('common.no_data_found') }}
                                </th>
                                @endif
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td style="text-align: left; padding-left:5px;">{{ __('carbon.scope1_plus_scope2') }}</td>
                                <td style="text-align: left; padding-left:5px;">tCO<sub>2</sub>e / MT</td>

                                @foreach($overallYears as $year)
                                <td style="text-align: right; padding-right:5px;">
                                    {{ number_format($emission_intensity_ratio['S1S2'][$year] ?? 0, 2) }}
                                </td>
                                @endforeach
                            </tr>

                            <tr>
                                <td style="text-align: left; padding-left:5px;">{{ __('carbon.scope3') }}</td>
                                <td style="text-align: left; padding-left:5px;">tCO<sub>2</sub>e / MT</td>

                                @foreach($overallYears as $year)
                                <td style="text-align: right; padding-right:5px;">
                                    {{ number_format($emission_intensity_ratio['S3'][$year] ?? 0, 2) }}
                                </td>
                                @endforeach
                            </tr>

                            <tr>
                                <td style="text-align: left; padding-left:5px;">{{ __('carbon.scope1_plus_scope2_plus_scope3') }}</td>
                                <td style="text-align: left; padding-left:5px;">tCO<sub>2</sub>e / MT</td>

                                @foreach($overallYears as $year)
                                <td style="text-align: right; padding-right:5px;">
                                    {{ number_format($emission_intensity_ratio['S1S2S3'][$year] ?? 0, 2) }}
                                </td>
                                @endforeach
                            </tr>
                        </tbody>
                    </table>
                    @endif

                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-md-12 d-none" id="note">
                <div style="text-align: center;">
                    <b>{{ __('common.note') }} <span class="text-danger">*</span> : {{ __('carbon.annual_report') }}</b>
                </div>
            </div>
        </div>

    </div>
</div>

@stop

@push('style')
<style>
    .mainCard {
        border-radius: 8px;
        overflow: hidden;
        margin-bottom: 14px !important;
    }

    .card-header {
        padding: 10px 14px !important;
    }

    .card-body {
        padding: 12px !important;
    }

    .card-title {
        font-weight: 600;
        font-size: 15px !important;
        margin-bottom: 0;
    }
    .report-table {
        width: 100%;
        border-collapse: collapse !important;
        table-layout: auto;
        margin-bottom: 12px !important;
        border: 1.5px solid #000 !important;
    }

    .report-table th,
    .report-table td {
        border: 1px solid #000 !important;
        vertical-align: middle !important;
        padding: 4px 6px !important;   
        font-size: 11px !important;   
        line-height: 1.2 !important;   
        white-space: nowrap;
    }

    .report-table thead th {
        background-color: #f2f2f2;
        font-weight: 600;
        font-size: 11px !important;
        padding: 5px 6px !important;
    }

    .report-table tfoot th,
    .report-table tfoot td {
        font-weight: bold;
        font-size: 11px !important;
        padding: 5px 6px !important;
    }

    /* =========================
       TABLE RESPONSIVE
    ========================== */
    .table-responsive {
        overflow-x: auto;
        margin-bottom: 8px !important;
    }

    .table-bordered {
        border: 1.5px solid black !important;
        border-collapse: collapse;
        width: 100%;
    }

    .table-bordered th,
    .table-bordered td {
        border: 1px solid black !important;
        text-align: center;
        padding: 4px 6px !important;   /* smaller row height */
        margin: 0 !important;
    }

    .table-bordered th {
        background-color: #f2f2f2;
    }

    /* =========================
       SMALL TABLE LOOK
    ========================== */
    .small-table th,
    .small-table td {
        padding: 3px 5px !important;
        font-size: 10.5px !important;
        line-height: 1.15 !important;
    }

    .small-table thead th {
        font-size: 10.5px !important;
        padding: 4px 5px !important;
    }

    /* =========================
       SCOPE 3 SIDE TABLES
    ========================== */
    .compact-card .card-body {
        padding: 8px !important;
    }

    /* =========================
       BREADCRUMB SMALL
    ========================== */
    .page-breadcrumb {
        padding: 8px 12px !important;
        margin-bottom: 12px !important;
    }

    .breadcrumb {
        font-size: 13px !important;
    }

    /* =========================
       NOTE TEXT
    ========================== */
    #note {
        margin-top: 8px;
        font-size: 12px;
    }

    /* =========================
       SUBSCRIPT SMALL FIX
    ========================== */
    sub {
        font-size: 9px !important;
    }

    /* =========================
       MOBILE / SMALL SCREEN
    ========================== */
    @media (max-width: 768px) {
        .report-table th,
        .report-table td {
            font-size: 10px !important;
            padding: 3px 5px !important;
        }

        .card-title {
            font-size: 14px !important;
        }

        .card-header {
            padding: 8px 10px !important;
        }

        .card-body {
            padding: 8px !important;
        }
    }
</style>
@endpush

@push('script')
@endpush