@extends('admin.layouts.pdf-layout')

@section('title', 'Scope 1 and 2 and 3 Emission Intensity Report')

@section('styles')
    <style>
        body {
            font-family: sans-serif;
            font-size: 11px;
        }

        .report-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
            font-size: 12px;
        }

        /* Header  */
        .report-table th {
            background-color: #4e73df;
            color: #fff;
            padding: 10px;
            border: 1px solid #d1d3e2;
            text-align: center;
            font-weight: bold;
        }

        /* Rows */
        .report-table td {
            border: 1px solid #d1d3e2;
            padding: 10px;
            text-align: center;
            /* ✅ CENTER ALL */
            font-weight: 500;
            background-color: #f8f9fc;
        }

        /* Zebra effect */
        .report-table tbody tr:nth-child(even) td {
            background-color: #ffffff;
        }
    </style>
@endsection

@section('pdf')

    <div class="container-bg">Scope 1 and 2 and 3 Emission Intensity Report</div>

    @if ($filters['is_exist'])
        <div class="filters">
            <strong>Filter By:</strong>

            @if (!empty($filters['country']))
                <p>Country : {{ $filters['country'] }}</p>
            @endif

            @if (!empty($filters['location']))
                <p>Location : {{ $filters['location'] }}</p>
            @endif

            @if (!empty($filters['fromdate']))
                <p>Start Date : {{ $filters['fromdate'] }}</p>
            @endif

            @if (!empty($filters['enddate']))
                <p>End Date : {{ $filters['enddate'] }}</p>
            @endif
        </div>
    @endif


    @php
        $totalEmission = $reportData['net_emission'] ?? 0;
        $totalProduction = $reportData['total_production'] ?? 0;
        $intensity = $reportData['intensity'] ?? 0;
    @endphp

    <table class="report-table">

        <thead>
            <tr>
                <th style="width: 70%;">Data</th>
                <th>FY {{ $year }} - {{ $year + 1 }}</th>
            </tr>
        </thead>

        <tbody>
            <tr>
                <td>Net Emission (t CO₂e)</td>
                <td>{{ number_format($totalEmission, 0) }}</td>
            </tr>

            <tr>
                <td>Total Production (Units)</td>
                <td>{{ number_format($totalProduction, 0) }}</td>
            </tr>

            <tr>
                <td>Emission Intensity (t CO₂e / unit)</td>
                <td>{{ number_format($intensity, 2) }}</td>
            </tr>
        </tbody>

    </table>

@endsection
