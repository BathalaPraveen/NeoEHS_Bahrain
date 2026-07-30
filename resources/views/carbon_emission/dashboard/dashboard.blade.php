@extends('admin.layouts.layout')
@section('title', __('carbon.carbon_emission_dashboard'))
@section('pageurl', admin_url('carbon/dashboard'))
@section('content')
    <style>
        .custom-add-btn {
            background-color: #4b65fb;
            color: #ffffff;
        }
        .custom-add-btn:hover {
            background-color: #9ea3ea !important;
            color: #ffffff;
        }
        .card-dashbaord {
            box-shadow: 0 2px 6px 0 #6c757d, 0 2px 6px 0 #6c757d !important;
        }
        .countclass {
            font-size: 30px;
            /* color: black; */
        }
        .dashboard_metric_name {
            font-weight: bold;
            /* color: #fff; */
            text-transform: uppercase;
        }
        .maindash-widgets-icons {
            width: 60px;
            height: 60px;
            display: flex;
            align-items: center;
            justify-content: center;
            background-color: #ededed;
            font-size: 26px;
            border-radius: 10px;
            font-size: 40px;
        }
        .maindash-widgets-icons {
            background-image: linear-gradient(to bottom right, red, yellow);
            color: white;
        }
        /* .heatmap-table {
    border-collapse: separate;
    border-spacing: 0;
    font-size: 14px;
}

.heatmap-table th {
    background: #f1f5f9;
    color: #334155;
    font-weight: 600;
    border-bottom: 2px solid #e2e8f0;
}

.heatmap-table td {
    transition: all 0.2s ease;
    font-weight: 500;
}

.heatmap-table tbody tr:hover {
    background: #f8fafc;
} */

.total-cell {
    background: #e0f2fe;
    color: #0369a1;
}

.total-row {
    /* background: #f8fafc; */
    border-top: 2px solid #e2e8f0;
}

.grand-total {
    /* background: #dcfce7; */
    color: #166534;
}

.premium-table {
    width: 100%;
    border-collapse: collapse;
    font-size: 14px;
    font-family: "Segoe UI", sans-serif;
    background: #ffffff;
    border-radius: 10px;
    overflow: hidden;
}

.premium-table thead th {
    background: #f1f5f9;
    color: #334155;
    font-weight: 600;
    padding: 12px;
    text-align: center;
    border-bottom: 2px solid #e2e8f0;
}

.premium-table tbody td {
    padding: 12px;
    text-align: center;
    border-bottom: 1px solid #f1f5f9;
}
/*
.premium-table tbody tr:hover {
    background: #f8fafc;
} */

/* .premium-table tbody tr:nth-child(even) {
    background: #fafafa;
} */

/* .location {
    text-align: left;
    font-weight: 500;
    color: #1e293b;
}

.overall {
    font-weight: 600;
    color: #2563eb;
} */

/* .total-row {
    background: #f1f5f9;
    font-weight: 600;
    border-top: 2px solid #e2e8f0;
} */
    </style>
    <div class="main-content app-content">
        <div class="container-fluid">
            <div class="card page-breadcrumb d-none d-sm-flex p-2 mb-3">
                <div class="">
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb mb-0 p-0">
                            <li class="breadcrumb-item">
                                <a href="{{ admin_url('home') }}"><i class="bx bx-home-alt"></i></a>
                            </li>
                            <li class="breadcrumb-item " aria-current="page">{{ __('carbon.carbon_emission_management') }}</li>
                            <li class="breadcrumb-item active" aria-current="page">{{ __('carbon.carbon_emission_dashboard') }}</li>
                        </ol>
                    </nav>
                </div>
            </div>
            <div class="card mainCard border-top border-0 border-4 border-primary">
                <div class="card-header">
                    <div class="card-header d-flex justify-content-between align-items-center p-0 border-0">
                        <h5 class="card-title mb-0">{{ __('carbon.carbon_emission_dashboard') }}</h5>
                        <x-button-filter dataId="" class="search me-1" href=""></x-button-filter>
                    </div>
                </div>
                <div id="search" class="collapse">
                    <form action="" id="formsearch">
                        <div class="card-body">
                            <div class="col-md-12">
                                <div class="row location-group-data">
                                   <div class="col-md-4 mb-2">
                                        <div class="form-group form-input">
                                            <label class="form-label require">{{ __('carbon.select_year') }}</label>
                                            <select class="form-control select2" id="year" name="year">
                                                <option value="" selected>{{ __('carbon.select_year') }}</option>
                                            </select>
                                            <span id="year_error" class="error-message"></span>
                                        </div>
                                    </div>
                                    <div class="col-md-3 mb-3 d-flex align-items-end gap-2">
                                        <button type="submit" class="btn search-btn" id="searchBtn">
                                            {{ __('common.search') }}
                                        </button>
                                        <x-button-reset class="ms-1"></x-button-reset>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </form>
                    <hr>
                </div>
                <div class="col-md-12 p-2">
                    <div class="card radius-10 p-2">
                        <div class="card-body">
                            <div class="row">
                                <div class="col col-md-4 productcard" style="cursor: pointer;">
                                    <div class="card card-dashbaord " style="border-radius: 10px;">
                                        <div class="card-body">
                                            <div class="d-flex align-items-center">
                                                <div class="flex-grow-1">
                                                    <div class="media-body m-0" style="flex: 1; text-align: left;">
                                                        <p class="dashboard_metric_name mb-0" style="font-weight: bold;">
                                                            {{ isset($masterLink[0]['name']) ? $masterLink[0]['name'] : '' }}
                                                        </p>
                                                        <h4 class="font-weight: bold my-0 mb-0 text-black countclass"
                                                            id="product_total">
                                                            {{ isset($masterLink[0]['count']) ? $masterLink[0]['count'] : 0 }}
                                                        </h4>
                                                    </div>

                                                </div>
                                                <div class="maindash-widgets-icons text-white"
                                                    style="background-color:#FFEDBF;"><i
                                                        class="dashboardmetriciconfas fas fa-industry mr-1"></i>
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
            <div class="row align-items-stretch">
                <div class="col-md-12 mb-3">
                    <div class="card radius-10 card-8-gradient">
                        <div class="card-header">
                            <h5 class="card-title">{{ __('carbon.total_production_based_on_year') }}</h5>
                        </div>
                        <div class="card-body" id="totalproductionbar"></div>
                    </div>
                </div>
            </div>
            <div class="row align-items-stretch">
                <div class="col-lg-8 mb-3">
                    <div class="card radius-10 card-8-gradient">
                        <div class="card-header">
                            <h5 class="card-title">{{ __('carbon.total_emission_based_on_year') }}</h5>
                        </div>
                        <div class="card-body" id="totalemissionbar">
                        </div>
                    </div>
                </div>
                <div class="col-md-4 mb-3">
                    <div class="card radius-10 card-8-gradient">
                        <div class="card-header">
                            <h5 class="card-title">{{ __('carbon.total_emission_based_on_category') }}</h5>
                        </div>
                        <div class="card-body" id="categorychart"></div>
                    </div>
                </div>
            </div>
            <div class="col-md-12 mb-3">
                <div class="card radius-10 card-8-gradient">
                    <div class="card-header">
                        <h5 class="card-title">{{ __('carbon.absolute_co2_emissions_vs_production') }}</h5>
                    </div>
                    <div class="card-body" id="emissionVsProductionChart"></div>
                </div>
            </div>
            <div class="col-md-12 mb-3">
                <div class="card radius-10 card-8-gradient">
                    <div class="card-header">
                        <h5 class="card-title">{{ __('carbon.co2_emission_projection') }}</h5>
                    </div>
                    <div class="card-body" id="emissionIntensityChart"></div>
                </div>
            </div>
             <div class="col-md-12 mb-3">
                <div class="card radius-10 card-8-gradient">
                    <div class="card-header">
                        <h5 class="card-title">{{ __('carbon.total_ghg_emission_category_vs_location') }}</h5>
                    </div>
                    <div class="card-body" id="ghgtable"></div>
                </div>
            </div>
            <div class="col-md-12 mb-3">
                <div class="card radius-10 card-8-gradient">
                    <div class="card-header">

                        <h5 class="card-title">{{ __('carbon.location_wise_emissions_breakdown') }}</h5>
                    </div>
                    <div class="card-body" id="locationCategoryChart"></div>
                </div>
            </div>
            <div class="col-md-12 mb-3">
                <div class="card radius-10 card-8-gradient">
                    <div class="card-header">
                        <h5 class="card-title">{{ __('carbon.emission_intensities') }}</h5>
                    </div>
                    <div class="card-body" id="intensityTable"></div>
                </div>
            </div>
            <div class="col-md-12 mb-3">
                <div class="card radius-10 card-8-gradient">
                    <div class="card-header">
                        <h5 class="card-title">{{ __('carbon.breakdown_of_ghg_emission_results') }}</h5>
                    </div>
                    <div class="card-body" id="scopeTable"></div>
                </div>
            </div>
        </div>
    </div>
@stop
@push('script')
    <script type="text/javascript">

        var selectedyear = "{{ $production->year ?? '' }}";

        const startYear = 2017;
        const currentYear = new Date().getFullYear();
        const dropdown = document.getElementById('year');

        // Clear existing options except first
        dropdown.innerHTML = '<option value="" selected>{{ __('carbon.select_year') }}</option>';

        for (let year = startYear; year <= currentYear; year++) {
            const option = document.createElement('option');
            option.value = year;
            option.textContent = `{{ __('carbon.fy') }} ${year} - ${year + 1}`;

            if (selectedyear && selectedyear == year) {
                option.selected = true;
            }

            dropdown.appendChild(option);
        }
        $(document).ready(function() {
            ProductDisplayDashboardCards();
            DisplayProductionYearlyCount();
            DisplayEmissionYearlyCount();
            DisplayEmissionCategory();
            DisplayEmissionVsProductionChart();
            DisplayEmissionIntensityChart();
            DisplayGHGTable();
            DisplayLocationCategoryChart();
            DisplayScopeBreakdown();
            DisplayEmissionIntensity();
        });
        function ProductDisplayDashboardCards(year = "") {
            var url = "{{ admin_url('carbon/dashboard/CarbonDisplayCardDashboard') }}";
            $.ajax({
                type: 'get',
                url: url,
                data: {
                    year: year,
                },
                cache: false,
                success: function(response) {
                    if (response.ProductCard) {
                        let rs = response.ProductCard;
                        let product_total = parseInt(rs.product_total) || 0;
                        $('#product_total').html(product_total.toLocaleString('en-IN', {
                            minimumFractionDigits: 2,
                            maximumFractionDigits: 2
                        }));

                    }
                    if (response.AssignPolicyCard) {
                        let rs = response.AssignPolicyCard;
                        let assign_total = parseInt(rs.assign_total) || 0;
                        let assign_closure = parseFloat(rs.assign_closing_percentage) || 0;
                        $('#assign_total').html(assign_total);
                        $('#assign_closure').html(assign_closure.toFixed(2));
                    }
                },
                error: function(xhr, status, error) {
                    console.error("Error fetching data: ", error);
                }
            });
        }
        var ProductionYearChart = null;

        function DisplayProductionYearlyCount(year = "") {
            var url = "{{ admin_url('carbon/dashboard/ProductYearBarchat') }}";

            $('#totalproductionbar').html('');

            if (ProductionYearChart) {
                ProductionYearChart.destroy();
                ProductionYearChart = null;
            }

            $.ajax({
                type: 'GET',
                url: url,
                data: {
                    year: year,
                },
                dataType: 'json',
                success: function(formattedData) {

                    if (
                        !formattedData ||
                        !formattedData.series ||
                        formattedData.series[0].data.every(v => v === 0)
                    ) {
                        $('#totalproductionbar').html(`
                            <div class="d-flex justify-content-center align-items-center h-100 text-danger fw-bold">
                                {{ __('common.no_data_found') }}
                            </div>
                        `);
                        return;
                    }

                    let maxValue = Math.max(...formattedData.series[0].data);
                    let chartData = prepareMonthChartData(formattedData);

                    ProductionYearChart = new ApexCharts(
                        document.querySelector("#totalproductionbar"), {
                            chart: {
                                type: 'bar',
                                height: 320,
                                ...getApexLocaleConfig(),
                                toolbar: {
                                    show: true,
                                    tools: {
                                        download: true
                                    },
                                    export: {
                                        csv: {
                                            filename: "{{ __('carbon.total_production_yearwise_filename') }}",
                                            headerCategory: "{{ __('carbon.year') }}",
                                            headerValue: "{{ __('carbon.production') }}"
                                        },
                                        svg: {
                                            filename: "{{ __('carbon.total_production_yearwise_filename') }}"
                                        },
                                        png: {
                                            filename: "{{ __('carbon.total_production_yearwise_filename') }}"
                                        }
                                    }
                                },
                               events: {
                                    dataPointSelection: function(event, chartContext, config) {

                                        let index = config.dataPointIndex;
                                        if (index < 0) return;

                                        // Get label like "2017-2018"
                                        let selectedYearLabel = chartContext.w.globals.labels[index];

                                        if (!selectedYearLabel) return;

                                        // Extract start year (2017)
                                        let year = selectedYearLabel.split('-')[0];

                                        let params = new URLSearchParams({
                                            year: year
                                        });

                                        window.location.href =
                                            "{{ admin_url('carbon/production/list') }}?" +
                                            params.toString();
                                    }
                                }
                            },

                            series: chartData.series,

                            xaxis: {
                                categories: chartData.categories, // 2017-2018 etc
                                title: {
                                    text: "{{ __('carbon.financial_year') }}"
                                },
                                labels: {
                                    rotate: -45
                                }
                            },

                            yaxis: {
                                min: 0,
                                tickAmount: maxValue <= 5 ? maxValue : 6,
                                opposite: window.isRtl,
                                title: {
                                    text: "{{ __('carbon.total_production') }}"
                                }
                            },

                            plotOptions: {
                                bar: {
                                    borderRadius: 4,
                                    horizontal: false
                                }
                            },

                            colors: ['#536bf5'],

                            dataLabels: {
                                enabled: true,
                                formatter: function (val) {
                                    return val.toLocaleString('en-IN'); // shows 1,85,673
                                },
                                style: {
                                    fontSize: '12px',
                                    fontWeight: 'bold'
                                }
                            },

                            tooltip: {
                                y: {
                                    formatter: val => val.toLocaleString('en-IN') + " {{ __('carbon.production') }}"
                                }
                            },

                            legend: {
                                position: 'bottom'
                            }
                        }
                    );

                    ProductionYearChart.render();
                },

                error: function(xhr) {
                    console.error("AJAX error:", xhr.responseText);
                    $('#totalproductionbar').html(
                        "<div class='text-danger fw-bold text-center'>{{ __('common.failed_load_data') }}</div>"
                    );
                }
            });
        }

        //total emission bar
        var EmissionYearChart = null;
        function DisplayEmissionYearlyCount(year = "") {

            var url = "{{ admin_url('carbon/dashboard/EmissionYearBarchat') }}";

            $('#totalemissionbar').html('');

            if (EmissionYearChart) {
                EmissionYearChart.destroy();
                EmissionYearChart = null;
            }

            $.ajax({
                type: 'GET',
                url: url,
                data: { year: year },
                dataType: 'json',

                success: function(formattedData) {

                    if (
                        !formattedData ||
                        !formattedData.series ||
                        formattedData.series[0].data.every(v => v === 0)
                    ) {
                        $('#totalemissionbar').html(`
                            <div class="d-flex justify-content-center align-items-center h-100 text-danger fw-bold">
                                {{ __('common.no_data_found') }}
                            </div>
                        `);
                        return;
                    }

                    let maxValue = Math.max(...formattedData.series[0].data);
                    let chartData = prepareMonthChartData(formattedData);

                    EmissionYearChart = new ApexCharts(
                        document.querySelector("#totalemissionbar"), {

                            chart: {
                                type: 'bar',
                                height: 320,
                                ...getApexLocaleConfig(),
                                toolbar: {
                                    show: true,
                                    tools: {
                                        download: true
                                    },
                                    export: {
                                        csv: {
                                            filename: "{{ __('carbon.total_emission_yearwise_filename') }}",
                                            headerCategory: "{{ __('carbon.year') }}",
                                            headerValue: "{{ __('carbon.emission') }}"
                                        },
                                        svg: { filename: "{{ __('carbon.total_emission_yearwise_filename') }}" },
                                        png: { filename: "{{ __('carbon.total_emission_yearwise_filename') }}" }
                                    }
                                },

                                events: {
                                    dataPointSelection: function(event, chartContext, config) {

                                        let index = config.dataPointIndex;
                                        if (index < 0) return;

                                        let selectedYearLabel = chartContext.w.globals.labels[index];
                                        if (!selectedYearLabel) return;

                                        // Extract start year (2017 from 2017-2018)
                                        let year = selectedYearLabel.split('-')[0];

                                        let params = new URLSearchParams({
                                            year: year
                                        });

                                        window.location.href =
                                            "{{ admin_url('carbon/usage/list') }}?" +
                                            params.toString();
                                    }
                                }
                            },

                            series: chartData.series,

                            xaxis: {
                                categories: chartData.categories,
                                title: { text: "{{ __('carbon.financial_year') }}" }
                            },

                            yaxis: {
                                min: 0,
                                tickAmount: maxValue <= 5 ? maxValue : 6,
                                opposite: window.isRtl,
                                title: { text: "{{ __('carbon.total_emission') }} (tCO₂e)" },

                                labels: {
                                    formatter: function(val) {
                                        return Math.round(val); // ✅ removes decimals
                                    }
                                }
                            },
                            plotOptions: {
                                bar: {
                                    borderRadius: 4,
                                    horizontal: false
                                }
                            },
                            colors: ['#ff6b6b'],
                            dataLabels: {
                                enabled: true,
                                formatter: function(val) {
                                    return val.toLocaleString('en-IN');
                                },
                                offsetY: -10,
                                style: {
                                    fontSize: '12px',
                                    fontWeight: 'bold',
                                    colors: ['#000']
                                }
                            },
                            tooltip: {
                                y: {
                                    formatter: function(val) {
                                        return val.toLocaleString('en-IN') + " tCO₂e";
                                    }
                                }
                            },

                            legend: {
                                position: 'bottom'
                            }
                        }
                    );

                    EmissionYearChart.render();
                },

                error: function(xhr) {
                    console.error("AJAX error:", xhr.responseText);
                    $('#totalemissionbar').html(
                        "<div class='text-danger fw-bold text-center'>{{ __('common.failed_load_data') }}</div>"
                    );
                }
            });
        }

        //donut based on category

        var CategoryChart = null;

        function DisplayEmissionCategory(year = "") {

            var url = "{{ admin_url('carbon/dashboard/EmissionCategoryChart') }}";

            $('#categorychart').html('');

            if (CategoryChart) {
                CategoryChart.destroy();
                CategoryChart = null;
            }

            $.ajax({
                type: 'GET',
                url: url,
                data: { year: year },
                dataType: 'json',

                success: function(data) {

                    if (!data || !data.series || data.series.length === 0) {
                        $('#categorychart').html(`
                            <div class="d-flex justify-content-center align-items-center h-100 text-danger fw-bold">
                                {{ __('common.no_data_found') }}
                            </div>
                        `);
                        return;
                    }

                    CategoryChart = new ApexCharts(
                        document.querySelector("#categorychart"), {

                            chart: {
                                type: 'donut',
                                height: 320,
                                ...getApexLocaleConfig(),

                                toolbar: {
                                    show: true
                                },

                                events: {
                                    dataPointSelection: function(event, chartContext, config) {

                                        let index = config.dataPointIndex;
                                        if (index < 0) return;

                                        let category_id = data.ids[index];
                                        if (!category_id) return;

                                        let params = new URLSearchParams({
                                            category_id: category_id,
                                            year: year
                                        });

                                        window.location.href =
                                            "{{ admin_url('carbon/usage/list') }}?" +
                                            params.toString();
                                    }
                                }
                            },

                            labels: data.labels, // category names
                            series: data.series, // totals

                            colors: ['#008FFB', '#00E396', '#FEB019', '#FF4560', '#775DD0'],

                            dataLabels: {
                                enabled: true,
                                formatter: function(val) {
                                    return val.toFixed(1) + "%"; // percentage
                                }
                            },

                            tooltip: {
                                y: {
                                    formatter: function(val) {
                                        return val.toLocaleString('en-IN') + " tCO₂e";
                                    }
                                }
                            },

                            legend: {
                                position: 'bottom',
                                rtl: window.isRtl
                            }
                        }
                    );

                    CategoryChart.render();
                },

                error: function(xhr) {
                    console.error("AJAX error:", xhr.responseText);
                    $('#categorychart').html(
                        "<div class='text-danger fw-bold text-center'>{{ __('common.failed_load_data') }}</div>"
                    );
                }
            });
        }


        //category vs production bar

    var EmissionVsProductionChart = null;

    function DisplayEmissionVsProductionChart(year = "") {

        var url = "{{ admin_url('carbon/dashboard/EmissionVsProductionChart') }}";

        $('#emissionVsProductionChart').html('');

        if (EmissionVsProductionChart) {
            EmissionVsProductionChart.destroy();
            EmissionVsProductionChart = null;
        }

        $.ajax({
            type: 'GET',
            url: url,
            data: { year: year },

            success: function(data) {

                // ✅ NO DATA CHECK
                if (
                    !data ||
                    !data.series ||
                    data.series.length === 0 ||
                    data.series.every(s => s.data.every(v => v === 0))
                ) {
                    $('#emissionVsProductionChart').html(`
                        <div class="d-flex justify-content-center align-items-center h-100 text-danger fw-bold">
                            {{ __('common.no_data_found') }}
                        </div>
                    `);
                    return;
                }

                let chartData = prepareMonthChartData(data);

                EmissionVsProductionChart = new ApexCharts(
                    document.querySelector("#emissionVsProductionChart"), {

                        chart: {
                            type: 'bar',
                            height: 350,
                            ...getApexLocaleConfig(),

                            // ✅ KEEP DOWNLOAD OPTIONS
                            toolbar: {
                                show: true,
                                tools: {
                                    download: true
                                },
                                export: {
                                    csv: {
                                        filename: "{{ __('carbon.emission_vs_production_filename') }}",
                                        headerCategory: "{{ __('carbon.year') }}",
                                        headerValue: "{{ __('carbon.value') }}"
                                    },
                                    svg: {
                                        filename: "{{ __('carbon.emission_vs_production_filename') }}"
                                    },
                                    png: {
                                        filename: "{{ __('carbon.emission_vs_production_filename') }}"
                                    }
                                }
                            },
                            events: {
                                dataPointSelection: function(event, chartContext, config) {
                                    let index = config.dataPointIndex;
                                    let seriesIndex = config.seriesIndex;
                                    if (index < 0) return;
                                    let yearLabel = chartContext.w.globals.labels[index];
                                    if (!yearLabel) return;
                                    let year = yearLabel.split('-')[0];
                                    let seriesName = chartContext.w.globals.seriesNames[seriesIndex];
                                    let url = "";
                                    if (seriesName.includes("Production")) {
                                        url = "{{ admin_url('carbon/production/list') }}";
                                    } else {
                                        url = "{{ admin_url('carbon/usage/list') }}";
                                    }
                                    let params = new URLSearchParams({
                                        year: year
                                    });
                                    window.location.href = url + "?" + params.toString();
                                }
                            }
                        },

                        series: chartData.series,

                        xaxis: {
                            categories: chartData.categories,
                            title: { text: "{{ __('carbon.financial_year') }}" }
                        },

                        yaxis: {
                            opposite: window.isRtl,
                            title: { text: "{{ __('carbon.value') }}" },
                            labels: {
                                formatter: val => Math.round(val)
                            }
                        },

                        plotOptions: {
                            bar: {
                                columnWidth: '40%',
                                borderRadius: 4
                            }
                        },

                        colors: ['#3b82f6', '#f97316'], // emission, production

                        dataLabels: {
                            enabled: true,
                            formatter: val => Math.round(val).toLocaleString('en-IN'),
                            offsetY: -10
                        },

                        tooltip: {
                            y: {
                                formatter: val => val.toLocaleString('en-IN')
                            }
                        },

                        legend: {
                            position: 'bottom'
                        }
                    }
                );

                EmissionVsProductionChart.render();
            },

            error: function() {
                $('#emissionVsProductionChart').html(`
                    <div class="text-danger fw-bold text-center">
                        {{ __('common.failed_load_data') }}
                    </div>
                `);
            }
        });
    }

    //CO2 Emission Projection
    var EmissionIntensityChart = null;

    function DisplayEmissionIntensityChart(year = "") {

        var url = "{{ admin_url('carbon/dashboard/EmissionIntensityChart') }}";

        $('#emissionIntensityChart').html('');

        if (EmissionIntensityChart) {
            EmissionIntensityChart.destroy();
            EmissionIntensityChart = null;
        }

        $.ajax({
            type: 'GET',
            url: url,
            data: { year: year },

            success: function(data) {

                if (
                    !data ||
                    !data.series ||
                    data.series[0].data.every(v => v === 0)
                ) {
                    $('#emissionIntensityChart').html(`
                        <div class="text-danger text-center fw-bold">
                            {{ __('common.no_data_found') }}
                        </div>
                    `);
                    return;
                }

                let chartData = prepareMonthChartData(data);

                EmissionIntensityChart = new ApexCharts(
                    document.querySelector("#emissionIntensityChart"), {

                        chart: {
                            height: 350,
                            type: 'line',
                            ...getApexLocaleConfig(),
                            toolbar: {
                                show: true,
                                tools: {
                                    download: true,
                                    selection: false,
                                    zoom: false,
                                    zoomin: false,
                                    zoomout: false,
                                    pan: false,
                                    reset: false
                                },
                                export: {
                                    csv: {
                                        filename: "{{ __('carbon.co2_emission_projection_filename') }}",
                                        headerCategory: "{{ __('carbon.financial_year') }}",
                                        headerValue: "{{ __('carbon.tco2e_per_ton_csv_label') }}"
                                    },
                                    svg: {
                                        filename: "{{ __('carbon.co2_emission_projection_filename') }}"
                                    },
                                    png: {
                                        filename: "{{ __('carbon.co2_emission_projection_filename') }}"
                                    }
                                }
                            }
                        },

                        series: [
                            {
                                name: "{{ __('carbon.bar_co2_emission_label') }}",
                                type: 'column',
                                data: chartData.series[0].data
                            },
                            {
                                name: "{{ __('carbon.line_co2_emission_label') }}",
                                type: 'line',
                                data: chartData.series[0].data
                            }
                        ],

                        xaxis: {
                            categories: chartData.categories,
                            title: { text: "{{ __('carbon.financial_year') }}" }
                        },

                        yaxis: {
                            opposite: window.isRtl,
                            title: { text: "{{ __('carbon.tco2e_per_ton_label') }}" },
                            labels: {
                                formatter: val => val.toFixed(2)
                            }
                        },

                        colors: ['#f97316', '#16a34a'],

                        stroke: {
                            width: [0, 3],
                            curve: 'smooth'
                        },

                        dataLabels: {
                            enabled: true,
                            formatter: val => val.toFixed(2)
                        },

                        markers: {
                            size: 5
                        },

                        legend: {
                            position: 'bottom'
                        }
                    }
                );

                EmissionIntensityChart.render();
            },

            error: function() {
                $('#emissionIntensityChart').html(`
                    <div class="text-danger text-center fw-bold">
                        {{ __('common.failed_load_data') }}
                    </div>
                `);
            }
        });
    }




    function DisplayGHGTable(year = "") {
        var url = "{{ admin_url('carbon/dashboard/GHGTable') }}";
        $('#ghgtable').html('');
        $.ajax({
            type: 'GET',
            url: url,
            data: { year: year },
            success: function(res) {

                if (!res || res.categories.length === 0) {
                    $('#ghgtable').html("<div class='text-danger text-center fw-bold'>{{ __('common.no_data_found') }}</div>");
                    return;
                }

                let locationTotals = {};
                let grandTotal = 0;
                let maxVal = 0;
                res.categories.forEach(cat => {
                    res.locations.forEach(loc => {
                        let val = res.data[cat]?.[loc] || 0;
                        if (val > maxVal) maxVal = val;
                    });
                });

                let html = `
                <div class="table-responsive">
                <table class="table heatmap-table text-center align-middle" ${window.isRtl ? 'dir="rtl"' : ''}>
                    <thead>
                        <tr>
                            <th class="text-start">{{ __('carbon.category') }}</th>`;

                res.locations.forEach(loc => {
                    locationTotals[loc] = 0;
                    html += `<th>${loc}</th>`;
                });

                html += `<th>{{ __('carbon.total') }}</th></tr></thead><tbody>`;

                res.categories.forEach(cat => {

                    let rowTotal = 0;

                    html += `<tr>
                        <td class="text-start fw-semibold">${cat}</td>`;

                    res.locations.forEach(loc => {

                        let val = res.data[cat]?.[loc] || 0;
                        rowTotal += val;
                        locationTotals[loc] += val;

                        // 🔥 Heatmap color logic
                        let intensity = maxVal > 0 ? val / maxVal : 0;
                        let bgColor = `rgba(239, 68, 68, ${intensity})`; // red scale

                        html += `<td style="background:${bgColor}; color:${intensity > 0.5 ? '#fff' : '#000'}">
                            ${val.toLocaleString('en-IN')}
                        </td>`;
                    });

                    grandTotal += rowTotal;

                    html += `<td class="fw-bold total-cell">
                        ${rowTotal.toLocaleString('en-IN')}
                    </td></tr>`;
                });

                // 👉 TOTAL ROW
                html += `<tr class="total-row">
                    <td class="text-start fw-bold">{{ __('carbon.total') }}</td>`;

                res.locations.forEach(loc => {
                    html += `<td class="fw-bold">
                        ${locationTotals[loc].toLocaleString('en-IN')}
                    </td>`;
                });

                html += `<td class="fw-bold grand-total">
                    ${grandTotal.toLocaleString('en-IN')}
                </td></tr>`;

                html += `</tbody></table></div>`;

                $('#ghgtable').html(html);
            }
        });
    }
    //Location Wise Emissions Breakdown(tCo2e)
    var LocationCategoryChart = null;

    function DisplayLocationCategoryChart(year = "") {

        var url = "{{ admin_url('carbon/dashboard/LocationCategoryChart') }}";

        $('#locationCategoryChart').html('');

        if (LocationCategoryChart) {
            LocationCategoryChart.destroy();
            LocationCategoryChart = null;
        }

        $.ajax({
            type: 'GET',
            url: url,
            data: { year: year },

            success: function(data) {

                if (!data || data.series.length === 0) {
                    $('#locationCategoryChart').html("<div class='text-danger text-center'>{{ __('common.no_data_found') }}</div>");
                    return;
                }

                let chartData = prepareMonthChartData(data);
                let stateIds = window.isRtl ? [...data.state_ids].reverse() : data.state_ids;

                LocationCategoryChart = new ApexCharts(
                    document.querySelector("#locationCategoryChart"), {

                        chart: {
                            type: 'bar',
                            height: 350,
                            stacked: true,
                            ...getApexLocaleConfig(),
                            toolbar: {
                                show: true,
                                tools: {
                                    download: true
                                },
                                export: {
                                    csv: {
                                        filename: "{{ __('carbon.location_wise_emissions_breakdown_filename') }}",
                                        headerCategory: "{{ __('carbon.year') }}",
                                        headerValue: "{{ __('carbon.emission') }}"
                                    },
                                    svg: { filename: "{{ __('carbon.location_wise_emissions_breakdown_filename') }}" },
                                    png: { filename: "{{ __('carbon.location_wise_emissions_breakdown_filename') }}" }
                                }
                            },
                        events: {
                                dataPointSelection: function(event, chartContext, config) {

                                    let index = config.dataPointIndex;
                                    let seriesIndex = config.seriesIndex;

                                    if (index < 0) return;

                                    // ✅ GET STATE ID FROM BACKEND DATA
                                    let state_id = stateIds[index];

                                    // 👉 Get category (Scope 1/2/3)
                                    let categoryName = chartContext.w.globals.seriesNames[seriesIndex];

                                    let categoryMap = {
                                        "Scope 1": 1,
                                        "Scope 2": 2,
                                        "Scope 3": 3
                                    };

                                    let category_id = categoryMap[categoryName] ?? '';

                                    let params = new URLSearchParams({
                                        year: year,
                                        category_id: category_id,
                                        state_id: state_id // ✅ FIXED
                                    });

                                    window.location.href =
                                        "{{ admin_url('carbon/usage/list') }}?" +
                                        params.toString();
                                }
                            }
                        },

                        series: chartData.series,

                        xaxis: {
                            categories: chartData.categories,
                            title: { text: "{{ __('carbon.location') }}" }
                        },

                        yaxis: {
                            opposite: window.isRtl,
                            title: { text: "{{ __('carbon.emission') }} (tCO₂e)" },
                            labels: {
                                formatter: val => Math.round(val)
                            }
                        },

                        colors: ['#6b7280', '#ef4444', '#fca5a5'],

                        // ✅ SHOW VALUES ON BARS
                        dataLabels: {
                            enabled: true,
                            formatter: function(val) {
                                return Math.round(val).toLocaleString('en-IN');
                            },
                            style: {
                                fontSize: '11px',
                                fontWeight: 'bold',
                                colors: ['#000']
                            }
                        },

                        plotOptions: {
                            bar: {
                                borderRadius: 4,
                                horizontal: false,
                                dataLabels: {
                                    position: 'top' // 👈 top of bar
                                }
                            }
                        },

                        tooltip: {
                            y: {
                                formatter: val => val.toLocaleString('en-IN') + " tCO₂e"
                            }
                        },

                        legend: {
                            position: 'bottom'
                        }
                    }
                );

                LocationCategoryChart.render();
            }
        });
    }

    function DisplayScopeBreakdown(year = "") {

        var url = "{{ admin_url('carbon/dashboard/ScopeBreakdownTable') }}";

        $('#scopeTable').html('');

        $.ajax({
            type: 'GET',
            url: url,
            data: { year: year },

            success: function(data) {

                if (!data || data.length === 0) {
                    $('#scopeTable').html("<div class='text-danger text-center fw-bold'>{{ __('common.no_data_found') }}</div>");
                    return;
                }

                let html = `
                <div class="table-responsive">
                <table class="table scope-table align-middle" ${window.isRtl ? 'dir="rtl"' : ''}>
                    <thead>
                        <tr>
                            <th>{{ __('carbon.scope') }}</th>
                            <th>{{ __('carbon.emission_source') }}</th>
                            <th>{{ __('carbon.unit') }}</th>
                            <th>{{ __('carbon.total_emission') }}</th>
                        </tr>
                    </thead>
                    <tbody>`;

                let currentScope = '';
                let scopeTotal = 0;
                let grandTotal = 0;

                data.forEach((row, index) => {

                    // 👉 When scope changes → print total row
                    if (currentScope !== '' && currentScope !== row.scope) {
                        html += `
                        <tr class="scope-total">
                            <td colspan="3" class="text-end fw-bold">{{ __('carbon.total') }} (${currentScope})</td>
                            <td class="fw-bold text-primary">
                                ${scopeTotal.toLocaleString('en-IN')}
                            </td>
                        </tr>`;
                        scopeTotal = 0;
                    }

                    currentScope = row.scope;

                    let val = parseFloat(row.total || 0);
                    scopeTotal += val;
                    grandTotal += val;

                    html += `
                    <tr>
                        <td class="fw-bold text-danger">${row.scope}</td>
                        <td>${row.emission_source ?? '-'}</td>
                        <td>${row.unit}</td>
                        <td class="fw-bold">
                            ${val.toLocaleString('en-IN')}
                        </td>
                    </tr>`;
                });

                // 👉 Last scope total
                html += `
                <tr class="scope-total">
                    <td colspan="3" class="text-end fw-bold">{{ __('carbon.total') }} (${currentScope})</td>
                    <td class="fw-bold text-primary">
                        ${scopeTotal.toLocaleString('en-IN')}
                    </td>
                </tr>`;

                // 👉 Grand total
                html += `
                <tr class="grand-total">
                    <td colspan="3" class="text-end fw-bold">{{ __('carbon.grand_total') }}</td>
                    <td class="fw-bold text-success">
                        ${grandTotal.toLocaleString('en-IN')}
                    </td>
                </tr>`;

                html += `</tbody></table></div>`;

                $('#scopeTable').html(html);
            }
        });
    }


    //Emission Intensities of Locations

    function DisplayEmissionIntensity(year = "") {

        var url = "{{ admin_url('carbon/dashboard/EmissionIntensityTable') }}";

        $('#intensityTable').html('');

        $.ajax({
            type: 'GET',
            url: url,
            data: { year: year },

            success: function(data) {

                if (!data || data.length === 0) {
                    $('#intensityTable').html("<div class='text-danger text-center'>{{ __('common.no_data_found') }}</div>");
                    return;
                }

                let totalScope12 = 0, totalScope3 = 0, totalOverall = 0;

                let html = `
                <div class="table-responsive">
                <table class="premium-table" ${window.isRtl ? 'dir="rtl"' : ''}>
                    <thead>
                        <tr>
                            <th class="text-start">{{ __('carbon.location') }}</th>
                            <th>{{ __('carbon.scope_1_2') }}</th>
                            <th>{{ __('carbon.scope_3') }}</th>
                            <th>{{ __('carbon.overall') }}</th>
                        </tr>
                    </thead>
                    <tbody>`;

                data.forEach(row => {

                    totalScope12 += row.scope12;
                    totalScope3 += row.scope3;
                    totalOverall += row.overall;

                    html += `
                    <tr>
                        <td class="location">${row.location}</td>
                        <td>${row.scope12.toFixed(2)}</td>
                        <td>${row.scope3.toFixed(2)}</td>
                        <td class="overall">${row.overall.toFixed(2)}</td>
                    </tr>`;
                });

                html += `
                <tr class="total-row">
                    <td>{{ __('carbon.total') }}</td>
                    <td>${totalScope12.toFixed(2)}</td>
                    <td>${totalScope3.toFixed(2)}</td>
                    <td>${totalOverall.toFixed(2)}</td>
                </tr>`;

                html += `</tbody></table></div>`;

                $('#intensityTable').html(html);
            }
        });
    }
    // filter dashboard
    function filterDashboard() {
        let company_id = $("#company_id").val();
        let location_id = $("#location_id").val();
        let unit_id = $('#unit_id').val();
        let department_id = $('#department_id').val();
        let start_date = $('#start_date').val();
        let end_date = $('#end_date').val();
        let year = $('#year').val();
        // Policy cards
        ProductDisplayDashboardCards(year);
        DisplayProductionYearlyCount(year);
        DisplayEmissionYearlyCount(year);
        DisplayEmissionCategory(year);
        DisplayEmissionVsProductionChart(year);
        DisplayEmissionIntensityChart(year);
        DisplayGHGTable(year);
        DisplayLocationCategoryChart(year);
        DisplayScopeBreakdown(year);
        DisplayEmissionIntensity(year);
    }
    $('#formsearch').submit(function(e) {
        e.preventDefault();
        filterDashboard();
        searchApplied = true;
    });
    $(document).on('click', '#resetform', function() {
        $('#formsearch .select2').val(null).trigger('change');
        $('#formsearch .date-reset').val('').trigger('change');
        $('#formsearch .checkbox-reset').prop('checked', false).trigger('change');
        $('#formsearch .dates').val('');
        $('#formsearch .dates').trigger('change');
        searchApplied = false;
        filterDashboard();
    });
    let searchApplied = false;
    function cardRedirectUrl(url) {
        let form = $('<form>', {
            method: 'POST',
            action: url
        });
        form.append($('<input>', {
            type: 'hidden',
            name: '_token',
            value: "{{ csrf_token() }}"
        }));
        if (searchApplied) {
            let year = $('#year').val();

            if (year) {
                form.append('<input type="hidden" name="year" value="' + year + '">');
            }

        }
        $('body').append(form);
        form.submit();
    }
    $('.productcard').on('click', function() {
        cardRedirectUrl("{{ admin_url('carbon/production/list') }}");
    });

    </script>
@endpush