@if(!empty($reportData) && !empty($reportData['usage']))

@php
    $totalEmission = collect($reportData['usage'])->sum('total_result');
    $totalProduction = $reportData['production']->total_production ?? 0;

    $intensity = ($totalProduction > 0)
        ? round($totalEmission / $totalProduction, 2)
        : 0;

    $year = request('year');
@endphp

<div class="table-responsive">
    <table class="table table-bordered report-table">

        <thead>
            <tr style="background-color: #f2f2f2;">
                <th style="width: 300px;">Data</th>
                <th>FY {{ $year }} - {{ $year + 1 }}</th>
            </tr>
        </thead>

        <tbody>
            <tr>
                <td>
                    Net Emission 
                    <i class="fa fa-info-circle"></i>
                </td>
                <td style="text-align: right;">
                    {{ number_format($totalEmission, 0) }}
                </td>
            </tr>

            <tr>
                <td>
                    Total Production 
                    <i class="fa fa-info-circle"></i>
                </td>
                <td style="text-align: right;">
                    {{ number_format($totalProduction, 0) }}
                </td>
            </tr>

            <tr>
                <td>
                    Emission Intensity 
                    <i class="fa fa-info-circle"></i>
                </td>
                <td style="text-align: right;">
                    {{ number_format($intensity, 2) }}
                </td>
            </tr>
        </tbody>

    </table>
</div>

@else
    <div class="text-center text-danger">No data found</div>
@endif


<style>
.table-bordered {
    border: 2px solid black;
    border-collapse: collapse;
    width: 100%;
}

.table-bordered th,
.table-bordered td {
    border: 1px solid black;
    padding: 10px;
}

.table-bordered th {
    background-color: #f2f2f2;
    text-align: center;
}

.table-bordered td {
    vertical-align: middle;
}
</style>