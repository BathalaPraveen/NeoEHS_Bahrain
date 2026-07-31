@if (!empty($reportData))
    @php
        $totalEmission = $reportData['net_emission'] ?? 0;
        $totalProduction = $reportData['total_production'] ?? 0;
        $intensity = $reportData['intensity'] ?? 0;
        $year = request('start_date');
    @endphp
    <div class="row g-3">
        <!-- Net Emission -->
        <div class="col-md-4">
            <div class="card report-card shadow-sm">
                <div class="card-body text-center">
                    <div class="icon-box bg-primary">
                        <i class="fa fa-cloud"></i>
                    </div>
                    <h6 class="mt-2">{{ __('carbon.net_emission') }}</h6>
                    <h3 class="fw-bold text-primary">
                        {{ number_format($totalEmission, 0) }}
                    </h3>
                    <small>t CO₂e</small>
                </div>
            </div>
        </div>
        <!-- Production -->
        <div class="col-md-4">
            <div class="card report-card shadow-sm">
                <div class="card-body text-center">
                    <div class="icon-box bg-success">
                        <i class="fa fa-industry"></i>
                    </div>
                    <h6 class="mt-2">{{ __('carbon.total_production') }}</h6>
                    <h3 class="fw-bold text-success">
                        {{ number_format($totalProduction, 0) }}
                    </h3>
                    <small>{{ __('carbon.units') }}</small>
                </div>
            </div>
        </div>
        <!-- Intensity -->
        <div class="col-md-4">
            <div class="card report-card shadow-sm">
                <div class="card-body text-center">
                    <div class="icon-box bg-danger">
                        <i class="fa fa-chart-line"></i>
                    </div>
                    <h6 class="mt-2">{{ __('carbon.emission_intensity') }}</h6>
                    <h3 class="fw-bold text-danger">
                        {{ number_format($intensity, 2) }}
                    </h3>
                    <small>t CO₂e / unit</small>
                </div>
            </div>
        </div>
    </div>
    <!-- Classic Table (Below Cards) -->
    <div class="table-responsive mt-4">
        <table class="table table-bordered modern-table">
            <thead>
                <tr>
                    <th>{{ __('common.data') }}</th>
                    <th>{{ __('carbon.fy') }} {{ $year }} - {{ $year + 1 }}</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>{{ __('carbon.net_emission') }}</td>
                    <td>{{ number_format($totalEmission, 0) }}</td>
                </tr>
                <tr>
                    <td>{{ __('carbon.total_production') }}</td>
                    <td>{{ number_format($totalProduction, 0) }}</td>
                </tr>
                <tr>
                    <td>{{ __('carbon.emission_intensity') }}</td>
                    <td>{{ number_format($intensity, 2) }}</td>
                </tr>
            </tbody>
        </table>
    </div>
@else
    <div class="text-center text-danger">{{ __('common.no_data_found') }}</div>
@endif
<style>
    .report-card {
        border-radius: 15px;
        border: none;
        transition: 0.3s;
        background: #ffffff;
        color: #212529 !important;
    }
    /* Fix only text */
    .report-card h6,
    .report-card small {
        color: #212529 !important;
    }
    /* Optional better gray */
    .report-card small {
        color: #6c757d !important;
    }
    .report-card:hover {
        transform: translateY(-5px);
    }
    .icon-box {
        width: 50px;
        height: 50px;
        margin: auto;
        border-radius: 50%;
        color: white;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 20px;
    }
    .bg-primary {
        background: #4e73df;
    }
    .bg-success {
        background: #1cc88a;
    }
    .bg-danger {
        background: #e74a3b;
    }
    .modern-table {
        border-radius: 10px;
        overflow: hidden;
    }
    .modern-table th {
        background: #4e73df;
        color: #fff;
        text-align: center;
    }
    .modern-table td {
        text-align: center;
        font-weight: 500;
    }
</style>
