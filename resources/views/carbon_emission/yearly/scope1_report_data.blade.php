@if (!empty($scope1data))
    <div class="table-responsive">
        @php
            $uniqueYears = [];
            foreach ($scope1data as $category => $subcategories) {
                foreach ($subcategories as $subcategory => $subcategorydatas) {
                    foreach ($subcategorydatas as $subcategorydata => $particulars) {
                        foreach ($particulars as $particular => $yearsData) {
                            foreach ($yearsData as $year => $value) {
                                if (
                                    !empty($year) &&
                                    $year !== 'Unknown Financial Year' &&
                                    !in_array($year, $uniqueYears)
                                ) {
                                    $uniqueYears[] = $year;
                                }
                            }
                        }
                    }
                }
            }
            rsort($uniqueYears);
            $yearlyTotals = array_fill_keys($uniqueYears, 0);
            // total columns = particulars + year columns
            $totalColumns = max(count($uniqueYears), 1) + 1;
        @endphp
        <table class="table table-bordered report-table" id="reportTable">
            <thead>
                <tr>
                    <th style="width: 250px; text-align: center; background-color: #f2f2f2 !important;">
                        {{ __('carbon.particulars_tco2e') }}
                    </th>
                    @if (!empty($uniqueYears))
                        @foreach ($uniqueYears as $year)
                            <th style="text-align: center; background-color: #f2f2f2 !important;">
                                {{ __('carbon.fy') }} {{ $financialYearLabel }}
                            </th>
                        @endforeach
                    @else
                        <th style="text-align: center; background-color: #f2f2f2 !important;">
                            {{ __('common.no_data_found') }}
                        </th>
                    @endif
                </tr>
            </thead>
            <tbody>
                @foreach ($scope1data as $category => $subcategories)
                    {{-- Category Row --}}
                    <tr style="background-color: #BDD7EE;">
                        <td colspan="{{ $totalColumns }}"
                            style="text-align: left; font-weight: bold; background-color: #BDD7EE !important;">
                            {{ $category }}
                        </td>
                    </tr>
                    @foreach ($subcategories as $subcategory => $subcategorydatas)
                        {{-- Subcategory Row --}}
                        <tr style="background-color: #ED7D31;">
                            <td colspan="{{ $totalColumns }}"
                                style="text-align: left; font-weight: bold; background-color: #ED7D31 !important;">
                                {{ $subcategory }}
                            </td>
                        </tr>
                        @foreach ($subcategorydatas as $subcategorydata => $particulars)
                            {{-- Subcategorydata Row --}}
                            <tr style="background-color: #d2d8cf;">
                                <td colspan="{{ $totalColumns }}"
                                    style="padding-left: 20px; font-weight: 500; background-color: #d2d8cf !important;">
                                    {{ $subcategorydata }}
                                </td>
                            </tr>
                            {{-- Particular Rows --}}
                            @foreach ($particulars as $particular => $yearsData)
                                <tr>
                                    <td style="padding-left: 40px; text-align: left;">
                                        {{ $particular }}
                                    </td>
                                    @if (!empty($uniqueYears))
                                        @foreach ($uniqueYears as $year)
                                            @php
                                                $value = round($yearsData[$year] ?? 0, 2);
                                                $yearlyTotals[$year] += $value;
                                            @endphp
                                            <td style="text-align: center;">
                                                {{ number_format($value, 2) }}
                                            </td>
                                        @endforeach
                                    @else
                                        <td style="text-align: center;">0.00</td>
                                    @endif
                                </tr>
                            @endforeach
                        @endforeach
                    @endforeach
                @endforeach
            </tbody>
            <tfoot>
                <tr style="font-weight: bold; background-color: #f2f2f2;">
                    <td style="text-align: right; background-color: #f2f2f2 !important;">{{ __('common.total') }}</td>
                    @if (!empty($uniqueYears))
                        @foreach ($uniqueYears as $year)
                            <td style="text-align:center; background-color: #f2f2f2 !important;">
                                {{ number_format($yearlyTotals[$year], 2) }}
                            </td>
                        @endforeach
                    @else
                        <td style="text-align: center; background-color: #f2f2f2 !important;">0.00</td>
                    @endif
                </tr>
            </tfoot>
        </table>
    </div>
@else
    <div class="text-center text-danger">{{ __('common.no_data_found') }}</div>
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
        padding: 8px;
    }

    .table-bordered thead th {
        background-color: #f2f2f2 !important;
        text-align: center;
    }

    .table-bordered td {
        vertical-align: middle;
    }
</style>
