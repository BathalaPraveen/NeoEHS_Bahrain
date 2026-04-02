@extends('admin.layouts.pdf-layout')

@section('title', 'Scope 1 Monthly Report')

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
@endsection

@section('pdf')

    <div class="container-bg">Scope 1 Monthly Report</div>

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

    <table class="report-table">
        <thead>
            <tr>
                <th>PARTICULARS (tCO₂e)</th>
                <th>APR</th>
                <th>MAY</th>
                <th>JUN</th>
                <th>JUL</th>
                <th>AUG</th>
                <th>SEP</th>
                <th>OCT</th>
                <th>NOV</th>
                <th>DEC</th>
                <th>JAN</th>
                <th>FEB</th>
                <th>MAR</th>
            </tr>
        </thead>
        <tbody>
            @if(!empty($scope1data))
                @foreach($scope1data as $category => $subcategoryGroup)
                    <tr class="category-row">
                        <td colspan="13">{{ $category }}</td>
                    </tr>

                    @foreach($subcategoryGroup as $subcategory => $subcategoryDataGroup)
                        <tr class="subcategory-row">
                            <td colspan="13">{{ $subcategory }}</td>
                        </tr>

                        @foreach($subcategoryDataGroup as $subcategorydata => $particulars)
                            <tr class="subcategorydata-row">
                                <td colspan="13">{{ $subcategorydata }}</td>
                            </tr>

                            @foreach($particulars as $particular => $monthsData)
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
                    <td>Total</td>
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
                    <td colspan="13">No Data Found</td>
                </tr>
            @endif
        </tbody>
    </table>

@endsection