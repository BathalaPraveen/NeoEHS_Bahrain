@if(!empty($scope1data))
    <div class="table-responsive">
        <table class="table table-bordered report-table" id="reportTable">
            <thead>
                <tr style="background-color: #f2f2f2;">
                    <th style="width: 250px;">{{ __('carbon.particulars_tco2e') }}</th>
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
                @php
                    $monthlyTotals = array_fill(1, 12, 0);
                @endphp
                
                @foreach($scope1data as $category => $subcategories)
                    <!-- Category Row (if you want to show category) -->
                    @if(!empty($category))
                        <tr style="background-color: #BDD7EE;">
                            <td colspan="13" style="text-align: left; font-weight: bold;">
                                {{ $category }}
                            </td>
                        </tr>
                    @endif
                    
                    @foreach($subcategories as $subcategory => $subcategorydatas)
                        <!-- Subcategory Row -->
                        @if(!empty($subcategory))
                            <tr style="background-color: #ED7D31;">
                                <td colspan="13" style="text-align: left; font-weight: bold;">
                                    {{ $subcategory }}
                                </td>
                            </tr>
                        @endif
                        
                        @foreach($subcategorydatas as $subcategorydata => $particulars)
                            <!-- Subcategory Data Row -->
                            @if(!empty($subcategorydata))
                                <tr style="background-color: #d2d8cf;">
                                    <td colspan="13" style="padding-left: 20px; font-weight: 500;">
                                        {{ $subcategorydata }}
                                    </td>
                                </tr>
                            @endif
                            
                            <!-- Particulars Rows -->
                            @foreach($particulars as $particular => $months)
                                <tr>
                                    <td style="padding-left: 40px;">{{ $particular }}</td>
                                    @php
                                        $value4 = round($months[4] ?? 0, 2);
                                        $value5 = round($months[5] ?? 0, 2);
                                        $value6 = round($months[6] ?? 0, 2);
                                        $value7 = round($months[7] ?? 0, 2);
                                        $value8 = round($months[8] ?? 0, 2);
                                        $value9 = round($months[9] ?? 0, 2);
                                        $value10 = round($months[10] ?? 0, 2);
                                        $value11 = round($months[11] ?? 0, 2);
                                        $value12 = round($months[12] ?? 0, 2);
                                        $value1 = round($months[1] ?? 0, 2);
                                        $value2 = round($months[2] ?? 0, 2);
                                        $value3 = round($months[3] ?? 0, 2);
                                        
                                        $monthlyTotals[4] += $value4;
                                        $monthlyTotals[5] += $value5;
                                        $monthlyTotals[6] += $value6;
                                        $monthlyTotals[7] += $value7;
                                        $monthlyTotals[8] += $value8;
                                        $monthlyTotals[9] += $value9;
                                        $monthlyTotals[10] += $value10;
                                        $monthlyTotals[11] += $value11;
                                        $monthlyTotals[12] += $value12;
                                        $monthlyTotals[1] += $value1;
                                        $monthlyTotals[2] += $value2;
                                        $monthlyTotals[3] += $value3;
                                    @endphp
                                    <td style="text-align: right;">{{ number_format($value4, 2) }}</td>
                                    <td style="text-align: right;">{{ number_format($value5, 2) }}</td>
                                    <td style="text-align: right;">{{ number_format($value6, 2) }}</td>
                                    <td style="text-align: right;">{{ number_format($value7, 2) }}</td>
                                    <td style="text-align: right;">{{ number_format($value8, 2) }}</td>
                                    <td style="text-align: right;">{{ number_format($value9, 2) }}</td>
                                    <td style="text-align: right;">{{ number_format($value10, 2) }}</td>
                                    <td style="text-align: right;">{{ number_format($value11, 2) }}</td>
                                    <td style="text-align: right;">{{ number_format($value12, 2) }}</td>
                                    <td style="text-align: right;">{{ number_format($value1, 2) }}</td>
                                    <td style="text-align: right;">{{ number_format($value2, 2) }}</td>
                                    <td style="text-align: right;">{{ number_format($value3, 2) }}</td>
                                </tr>
                            @endforeach
                        @endforeach
                    @endforeach
                @endforeach
            </tbody>
            <tfoot>
                <tr style="font-weight: bold; background-color: #f2f2f2;">
                    <td style="text-align: right;">{{ __('common.total') }}</td>
                    <td style="text-align: right;">{{ number_format($monthlyTotals[4], 2) }}</td>
                    <td style="text-align: right;">{{ number_format($monthlyTotals[5], 2) }}</td>
                    <td style="text-align: right;">{{ number_format($monthlyTotals[6], 2) }}</td>
                    <td style="text-align: right;">{{ number_format($monthlyTotals[7], 2) }}</td>
                    <td style="text-align: right;">{{ number_format($monthlyTotals[8], 2) }}</td>
                    <td style="text-align: right;">{{ number_format($monthlyTotals[9], 2) }}</td>
                    <td style="text-align: right;">{{ number_format($monthlyTotals[10], 2) }}</td>
                    <td style="text-align: right;">{{ number_format($monthlyTotals[11], 2) }}</td>
                    <td style="text-align: right;">{{ number_format($monthlyTotals[12], 2) }}</td>
                    <td style="text-align: right;">{{ number_format($monthlyTotals[1], 2) }}</td>
                    <td style="text-align: right;">{{ number_format($monthlyTotals[2], 2) }}</td>
                    <td style="text-align: right;">{{ number_format($monthlyTotals[3], 2) }}</td>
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

    .table-bordered th {
        background-color: #f2f2f2;
        text-align: center;
    }
    
    .table-bordered td {
        vertical-align: middle;
    }
</style>