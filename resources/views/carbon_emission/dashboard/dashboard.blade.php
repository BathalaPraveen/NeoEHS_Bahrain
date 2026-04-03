@extends('admin.layouts.layout')
@section('title', 'Carbon Emission Dasboard')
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
                            <li class="breadcrumb-item " aria-current="page">Carbon Emission Management</li>
                            <li class="breadcrumb-item active" aria-current="page">Carbon Emission Dashboard</li>
                        </ol>
                    </nav>
                </div>
            </div>
            <div class="card mainCard border-top border-0 border-4 border-primary">
                <div class="card-header">
                    <div class="card-header d-flex justify-content-between align-items-center p-0 border-0">
                        <h5 class="card-title mb-0">Carbon Emission Dashboard</h5>
                        <x-button-filter dataId="" class="search me-1" href=""></x-button-filter>
                    </div>
                </div>
                <div id="search" class="collapse">
                    <form action="" id="formsearch">
                        <div class="card-body">
                            <div class="col-md-12">
                                <div class="row location-group-data">
                                    {{-- <div class="col-md-3 mb-3 form-input">
                                        <label for="company_id" class="form-label ">Company Name</label>
                                        <select name="company_id" id="company_id" class=" form-control select2"
                                            style="width: 100%">
                                            <option value="">Select Company Name</option>
                                            @foreach ($companyList as $company)
                                                <option value="{{ encryptId($company->id) }}">
                                                    {{ $company->company_name }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-md-3 mb-3 form-input">
                                        <label for="location_id" class="form-label ">Location Name </label>
                                        <select name="location_id" id="location_id" class=" form-control select2"
                                            style="width: 100%">
                                            <option value="">Select Location Name</option>
                                        </select>
                                    </div>
                                    <div class="col-md-3 mb-3 form-input">
                                        <label for="unit_id" class="form-label ">Unit Name </label>
                                        <select name="unit_id" id="unit_id" class=" form-control select2"
                                            style="width: 100%">
                                            <option value="">Select Unit Name</option>
                                        </select>
                                    </div>
                                    <div class="col-md-3 mb-3 form-input">
                                        <label for="department_id" class="form-label ">Department Name </label>
                                        <select name="department_id" id="department_id" class=" form-control select2"
                                            style="width: 100%">
                                            <option value="">Select Department Name</option>
                                        </select>
                                    </div> --}}
                                   <div class="col-md-4 mb-2">
                                        <div class="form-group form-input">
                                            <label class="form-label require">Select Year</label>
                                            <select class="form-control select2" id="year" name="year">
                                                <option value="" selected>Select Year</option>
                                            </select>
                                            <span id="year_error" class="error-message"></span>
                                        </div>
                                    </div>
                                    <div class="col-md-3 mb-3 d-flex align-items-end gap-2">
                                        <button type="submit" class="btn search-btn" id="searchBtn">
                                            Search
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
                            <h5 class="card-title">Total Production - Based on Year</h5>
                        </div>
                        <div class="card-body" id="totalproductionbar"></div>
                    </div>
                </div>

            </div>
             {{-- <div class="col-md-4 mb-3">
                    <div class="card radius-10 card-8-gradient">
                        <div class="card-header">
                            <h5 class="card-title">Policy - Based on Status</h5>
                        </div>
                        <div class="card-body" id="policypiechart"></div>
                    </div>
                </div> --}}
            <div class="row align-items-stretch">
                <div class="col-lg-8 mb-3">
                    <div class="card radius-10 card-8-gradient">
                        <div class="card-header">
                            <h5 class="card-title">Total Emission - Based on Year</h5>
                        </div>
                        <div class="card-body" id="totalemissionbar">
                        </div>
                    </div>
                </div>
                <div class="col-md-4 mb-3">
                    <div class="card radius-10 card-8-gradient">
                        <div class="card-header">
                            <h5 class="card-title">Total Emission - Based on  Category</h5>
                        </div>
                        <div class="card-body" id="categorychart"></div>
                    </div>
                </div>
            </div>

             <div class="col-md-12 mb-3">
                <div class="card radius-10 card-8-gradient">
                    <div class="card-header">
                        <h5 class="card-title">Total GHG Emission (Category vs Location)</h5>
                    </div>
                    <div class="card-body" id="ghgtable"></div>
                </div>
            </div>

              <div class="col-md-12 mb-3">
                <div class="card radius-10 card-8-gradient">
                    <div class="card-header">
                        <h5 class="card-title">Emission Intensities (tCO2e/MT)</h5>
                    </div>
                    <div class="card-body" id="intensityTable"></div>
                </div>
            </div>
             <div class="col-md-12 mb-3">
                <div class="card radius-10 card-8-gradient">
                    <div class="card-header">
                        <h5 class="card-title">Breakdown of GHG Emission Results (Scope Wise)</h5>
                    </div>
                    <div class="card-body" id="scopeTable"></div>
                </div>
            </div>

        </div>
        </div>
    </div>
@stop
@push('script')
    <script type="text/javascript">
        // $('#start_date').datepicker({
        //     autoclose: true,
        //     format: 'dd-mm-yyyy',
        //     todayHighlight: true
        // });
        // $('#end_date').datepicker({
        //     autoclose: true,
        //     format: 'dd-mm-yyyy',
        //     todayHighlight: true
        // });
        // $(document).ready(function() {
        //     $('.start_date').datepicker({
        //         format: 'dd-mm-yyyy',
        //         autoclose: true,
        //         todayHighlight: true
        //     }).on('changeDate', function(e) {
        //         $('.end_date').datepicker('setStartDate', e.date);
        //     });
        //     $('.end_date').datepicker({
        //         format: 'dd-mm-yyyy',
        //         autoclose: true,
        //         todayHighlight: true
        //     }).on('changeDate', function(e) {
        //         $('.start_date').datepicker('setEndDate', e.date);
        //     });
        // });
         var selectedyear = "{{ $production->year ?? '' }}";

        const startYear = 2017;
        const currentYear = new Date().getFullYear();
        const dropdown = document.getElementById('year');

        // Clear existing options except first
        dropdown.innerHTML = '<option value="" selected>Select Year</option>';

        for (let year = startYear; year <= currentYear; year++) {
            const option = document.createElement('option');
            option.value = year;
            option.textContent = `FY ${year} - ${year + 1}`;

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
            DisplayGHGTable();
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
                                No Data Found
                            </div>
                        `);
                        return;
                    }

                    let maxValue = Math.max(...formattedData.series[0].data);

                    ProductionYearChart = new ApexCharts(
                        document.querySelector("#totalproductionbar"), {
                            chart: {
                                type: 'bar',
                                height: 320,
                                toolbar: {
                                    show: true,
                                    tools: {
                                        download: true
                                    },
                                    export: {
                                        csv: {
                                            filename: "TotalProduction_Yearwise",
                                            headerCategory: "Year",
                                            headerValue: "Production"
                                        },
                                        svg: {
                                            filename: "TotalProduction_Yearwise"
                                        },
                                        png: {
                                            filename: "TotalProduction_Yearwise"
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

                            series: formattedData.series,

                            xaxis: {
                                categories: formattedData.categories, // 2017-2018 etc
                                title: {
                                    text: "Financial Year"
                                },
                                labels: {
                                    rotate: -45
                                }
                            },

                            yaxis: {
                                min: 0,
                                tickAmount: maxValue <= 5 ? maxValue : 6,
                                title: {
                                    text: "Total Production"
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
                                    formatter: val => val.toLocaleString('en-IN') + " Production"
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
                        "<div class='text-danger fw-bold text-center'>Failed to load data</div>"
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
                                No Data Found
                            </div>
                        `);
                        return;
                    }

                    let maxValue = Math.max(...formattedData.series[0].data);

                    EmissionYearChart = new ApexCharts(
                        document.querySelector("#totalemissionbar"), {

                            chart: {
                                type: 'bar',
                                height: 320,

                                // ✅ Toolbar MUST be inside chart
                                toolbar: {
                                    show: true,
                                    tools: {
                                        download: true
                                    },
                                    export: {
                                        csv: {
                                            filename: "TotalEmission_Yearwise",
                                            headerCategory: "Year",
                                            headerValue: "Emission"
                                        },
                                        svg: { filename: "TotalEmission_Yearwise" },
                                        png: { filename: "TotalEmission_Yearwise" }
                                    }
                                },

                                // ✅ Event handler (KEEPED & FIXED)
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

                            series: formattedData.series,

                            xaxis: {
                                categories: formattedData.categories,
                                title: { text: "Financial Year" }
                            },

                            yaxis: {
                                min: 0,
                                tickAmount: maxValue <= 5 ? maxValue : 6,
                                title: { text: "Total Emission (tCO₂e)" },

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
                        "<div class='text-danger fw-bold text-center'>Failed to load data</div>"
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
                                No Data Found
                            </div>
                        `);
                        return;
                    }

                    CategoryChart = new ApexCharts(
                        document.querySelector("#categorychart"), {

                            chart: {
                                type: 'donut',
                                height: 320,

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
                                position: 'bottom'
                            }
                        }
                    );

                    CategoryChart.render();
                },

                error: function(xhr) {
                    console.error("AJAX error:", xhr.responseText);
                    $('#categorychart').html(
                        "<div class='text-danger fw-bold text-center'>Failed to load data</div>"
                    );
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
                        $('#ghgtable').html("<div class='text-danger text-center fw-bold'>No Data Found</div>");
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
                    <table class="table heatmap-table text-center align-middle">
                        <thead>
                            <tr>
                                <th class="text-start">Category</th>`;

                    res.locations.forEach(loc => {
                        locationTotals[loc] = 0;
                        html += `<th>${loc}</th>`;
                    });

                    html += `<th>Total</th></tr></thead><tbody>`;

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
                        <td class="text-start fw-bold">Total</td>`;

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



        function DisplayScopeBreakdown(year = "") {

    var url = "{{ admin_url('carbon/dashboard/ScopeBreakdownTable') }}";

    $('#scopeTable').html('');

    $.ajax({
        type: 'GET',
        url: url,
        data: { year: year },

        success: function(data) {

            if (!data || data.length === 0) {
                $('#scopeTable').html("<div class='text-danger text-center fw-bold'>No Data Found</div>");
                return;
            }

            let html = `
            <div class="table-responsive">
            <table class="table scope-table align-middle">
                <thead>
                    <tr>
                        <th>Scope</th>
                        <th>Emission Source</th>
                        <th>Unit</th>
                        <th>Total Emission</th>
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
                        <td colspan="3" class="text-end fw-bold">Total (${currentScope})</td>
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
                <td colspan="3" class="text-end fw-bold">Total (${currentScope})</td>
                <td class="fw-bold text-primary">
                    ${scopeTotal.toLocaleString('en-IN')}
                </td>
            </tr>`;

            // 👉 Grand total
            html += `
            <tr class="grand-total">
                <td colspan="3" class="text-end fw-bold">Grand Total</td>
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
                $('#intensityTable').html("<div class='text-danger text-center'>No Data</div>");
                return;
            }

            let totalScope12 = 0, totalScope3 = 0, totalOverall = 0;

            let html = `
            <div class="table-responsive">
            <table class="premium-table">
                <thead>
                    <tr>
                        <th class="text-start">Location</th>
                        <th>Scope 1 & 2</th>
                        <th>Scope 3</th>
                        <th>Overall</th>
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
                <td>Total</td>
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
            DisplayGHGTable(year);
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
