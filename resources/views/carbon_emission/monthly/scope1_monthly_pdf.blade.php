@extends('admin.layouts.pdf-layout')
@section('title', __('carbon.scope1_monthly_report'))
@section('pdf')
    <style>
        body {
            font-family: sans-serif;
            font-size: 11px;
        }

        .filters {
            margin-bottom: 15px;
        }

        .filters p {
            margin: 2px 0;
        }

        .report-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }

        .report-table th,
        .report-table td {
            border: 1px solid #000;
            padding: 5px;
            text-align: center;
        }

        .report-table th {
            background-color: #BDD7EE;
            font-weight: bold;
        }

        .category-row td {
            background-color: #BDD7EE;
            font-weight: bold;
            text-align: left;
        }

        .subcategory-row td {
            background-color: #ED7D31;
            font-weight: bold;
            text-align: left;
            color: #fff;
        }

        .subcategorydata-row td {
            background-color: #FCE4D6;
            font-weight: bold;
            text-align: left;
        }

        .left {
            text-align: left;
        }

        .total-row td {
            background-color: #BDD7EE;
            font-weight: bold;
        }
    </style>
    <div class="container-bg">{{ __('carbon.scope1_monthly_report') }}</div>
    @if ($filters['is_exist'])
        <div class="filters">
            <strong>{{ __('common.filter_by') }}:</strong>
            @if (!empty($filters['country']))
                <p>{{ __('carbon.country') }} : {{ $filters['country'] }}</p>
            @endif
            @if (!empty($filters['location']))
                <p>{{ __('carbon.location') }} : {{ $filters['location'] }}</p>
            @endif
            @if (!empty($filters['fromdate']))
                <p>{{ __('common.start_date') }} : {{ $filters['fromdate'] }}</p>
            @endif
            @if (!empty($filters['enddate']))
                <p>{{ __('common.end_date') }} : {{ $filters['enddate'] }}</p>
            @endif
        </div>
    @endif
    <table class="report-table">
        <thead>
            <tr>
                <th>{{ __('carbon.particulars_tco2e') }}</th>
                <th>{{ __('carbon.apr') }}</th>
                <th>{{ __('carbon.may') }}</th>
                <th>{{ __('carbon.jun') }}</th>
                <th>{{ __('carbon.jul') }}</th>
                <th>{{ __('carbon.aug') }}</th>
                <th>{{ __('carbon.sep') }}</th>
                <th>{{ __('carbon.oct') }}</th>
                <th>{{ __('carbon.nov') }}</th>
                <th>{{ __('carbon.dec') }}</th>
                <th>{{ __('carbon.jan') }}</th>
                <th>{{ __('carbon.feb') }}</th>
                <th>{{ __('carbon.mar') }}</th>
            </tr>
        </thead>
        <tbody>
            @if (!empty($scope1data))
                @foreach ($scope1data as $category => $subcategoryGroup)
                    <tr class="category-row">
                        <td colspan="13">{{ $category }}</td>
                    </tr>
                    @foreach ($subcategoryGroup as $subcategory => $subcategoryDataGroup)
                        <tr class="subcategory-row">
                            <td colspan="13">{{ $subcategory }}</td>
                        </tr>
                        @foreach ($subcategoryDataGroup as $subcategorydata => $particulars)
                            <tr class="subcategorydata-row">
                                <td colspan="13">{{ $subcategorydata }}</td>
                            </tr>
                            @foreach ($particulars as $particular => $monthsData)
                                <tr>
                                    <td class="left">{{ $particular }}</td>
                                    <td>{{ round($monthsData[4] ?? 0, 2) }}</td>
                                    <td>{{ round($monthsData[5] ?? 0, 2) }}</td>
                                    <td>{{ round($monthsData[6] ?? 0, 2) }}</td>
                                    <td>{{ round($monthsData[7] ?? 0, 2) }}</td>
                                    <td>{{ round($monthsData[8] ?? 0, 2) }}</td>
                                    <td>{{ round($monthsData[9] ?? 0, 2) }}</td>
                                    <td>{{ round($monthsData[10] ?? 0, 2) }}</td>
                                    <td>{{ round($monthsData[11] ?? 0, 2) }}</td>
                                    <td>{{ round($monthsData[12] ?? 0, 2) }}</td>
                                    <td>{{ round($monthsData[1] ?? 0, 2) }}</td>
                                    <td>{{ round($monthsData[2] ?? 0, 2) }}</td>
                                    <td>{{ round($monthsData[3] ?? 0, 2) }}</td>
                                </tr>
                            @endforeach
                        @endforeach
                    @endforeach
                @endforeach
                <tr class="total-row">
                    <td>{{ __('common.total') }}</td>
                    <td>{{ round($monthlyTotals[4] ?? 0, 2) }}</td>
                    <td>{{ round($monthlyTotals[5] ?? 0, 2) }}</td>
                    <td>{{ round($monthlyTotals[6] ?? 0, 2) }}</td>
                    <td>{{ round($monthlyTotals[7] ?? 0, 2) }}</td>
                    <td>{{ round($monthlyTotals[8] ?? 0, 2) }}</td>
                    <td>{{ round($monthlyTotals[9] ?? 0, 2) }}</td>
                    <td>{{ round($monthlyTotals[10] ?? 0, 2) }}</td>
                    <td>{{ round($monthlyTotals[11] ?? 0, 2) }}</td>
                    <td>{{ round($monthlyTotals[12] ?? 0, 2) }}</td>
                    <td>{{ round($monthlyTotals[1] ?? 0, 2) }}</td>
                    <td>{{ round($monthlyTotals[2] ?? 0, 2) }}</td>
                    <td>{{ round($monthlyTotals[3] ?? 0, 2) }}</td>
                </tr>
            @else
                <tr>
                    <td colspan="13">{{ __('common.no_data_found') }}</td>
                </tr>
            @endif
        </tbody>
    </table>
@endsection
