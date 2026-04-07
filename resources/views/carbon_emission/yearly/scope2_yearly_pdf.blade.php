@extends('admin.layouts.pdf-layout')

@section('title', 'Scope 2 Yearly Report')

@section('styles')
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
        vertical-align: middle;
    }

    .report-table th {
        background-color: #D9E1F2;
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
        background-color: #d2d8cf;
        font-weight: bold;
        text-align: left;
    }

    .particular {
        text-align:left;
    }

    .total-row td {
        background-color: #BDD7EE;
        font-weight: bold;
    }

    .no-data-row td {
        background-color: #FCE4D6;
        font-weight: bold;
        text-align: center;
    }
</style>
@endsection

@section('pdf')

    <div class="container-bg">Scope 2 Yearly Report</div>

    @if($filters['is_exist'])
        <div class="filters">
            <strong>Filter By:</strong>

            @if(!empty($filters['country']))
                <p>Country : {{ $filters['country'] }}</p>
            @endif

            @if(!empty($filters['location']))
                <p>Location : {{ $filters['location'] }}</p>
            @endif

            @if(!empty($filters['fromdate']))
                <p>Start Date : {{ $filters['fromdate'] }}</p>
            @endif

            @if(!empty($filters['enddate']))
                <p>End Date : {{ $filters['enddate'] }}</p>
            @endif
        </div>
    @endif

    @php
        $displayYears = !empty($uniqueYears) ? $uniqueYears : [
            (!empty($filters['year']) ? $filters['year'] . '-' . ($filters['year'] + 1) : 'No Year')
        ];

        $safeYearlyTotals = [];
        foreach ($displayYears as $year) {
            $safeYearlyTotals[$year] = $yearlyTotals[$year] ?? 0;
        }

        $totalColumns = count($displayYears) + 1;
    @endphp

    <table class="report-table">
        <thead>
            <tr>
                <th>PARTICULARS (tCO₂e)</th>
                @foreach($displayYears as $year)
                    <th>FY {{ $year }}</th>
                @endforeach
            </tr>
        </thead>

        <tbody>
            @if(!empty($scope2data))
                @foreach($scope2data as $category => $subcategoryGroup)

                    <tr class="category-row">
                        <td colspan="{{ $totalColumns }}">{{ $category }}</td>
                    </tr>

                    @foreach($subcategoryGroup as $subcategory => $subcategoryDataGroup)

                        <tr class="subcategory-row">
                            <td colspan="{{ $totalColumns }}">{{ $subcategory }}</td>
                        </tr>

                        @foreach($subcategoryDataGroup as $subcategorydata => $particulars)

                            <tr class="subcategorydata-row">
                                <td colspan="{{ $totalColumns }}">{{ $subcategorydata }}</td>
                            </tr>

                            @foreach($particulars as $particular => $yearsData)
                                <tr>
                                    <td class="particular">{{ $particular }}</td>

                                    @foreach($displayYears as $year)
                                        <td>{{ number_format(round($yearsData[$year] ?? 0, 2), 2) }}</td>
                                    @endforeach
                                </tr>
                            @endforeach

                        @endforeach
                    @endforeach
                @endforeach

                {{-- Total Row --}}
                <tr class="total-row">
                    <td>Total</td>
                    @foreach($displayYears as $year)
                        <td>{{ number_format(round($safeYearlyTotals[$year] ?? 0, 2), 2) }}</td>
                    @endforeach
                </tr>
            @else
                <tr class="no-data-row">
                    <td>No Data Found</td>
                    @foreach($displayYears as $year)
                        <td>0.00</td>
                    @endforeach
                </tr>

                <tr class="total-row">
                    <td>Total</td>
                    @foreach($displayYears as $year)
                        <td>0.00</td>
                    @endforeach
                </tr>
            @endif
        </tbody>
    </table>

@endsection