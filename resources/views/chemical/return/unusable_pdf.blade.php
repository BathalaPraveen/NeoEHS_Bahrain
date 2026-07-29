@extends('admin.layouts.pdf-layout')
@section('title', __('chemical.unusable_pdf'))
<style>
    @page {
        margin-bottom: 80px;
        /* Reserve space for footer */
    }
    .section-header {
        background-color: #203669;
        color: white;
        text-align: center;
        padding: 8px 0;
        font-weight: bold;
        margin-bottom: 15px;
    }
    .sub-header {
        background-color: orange;
        color: white;
        text-align: center;
        padding: 6px 0;
        font-weight: bold;
        margin-bottom: 10px;
    }
    .info-table {
        width: 100%;
        border-collapse: collapse;
        margin-bottom: 20px;
    }
    .info-table td {
        border: 1px solid black;
        padding: 8px;
        vertical-align: top;
        word-wrap: break-word;
        word-break: break-word;
        white-space: pre-wrap;
    }
    .label-cell {
        width: 25%;
        background-color: #f2f2f2;
        font-weight: bold;
        text-align: left;
    }
    .value-cell {
        width: 25%;
        text-align: left;
    }
    .full-value-cell {
        width: 75%;
        text-align: left;
    }
    .image-gallery {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
        margin-top: 5px;
    }
    .image-container {
        width: 150px;
        height: 120px;
        border: 1px solid #ddd;
        overflow: hidden;
        display: flex;
        align-items: center !important;
        justify-content: center !important;
    }
    .status-badge {
        padding: 3px 8px;
        border-radius: 3px;
        font-size: 11px;
        font-weight: bold;
    }
    .status-approved {
        color: green;
        font-weight: bold;
    }
    .status-rejected {
        color: red;
        font-weight: bold;
    }
</style>
@section('pdf')
    <div style="width:100%;">
        {{-- Main Header --}}
        <table style="width: 100%; border-collapse: collapse; margin-bottom: 20px;">
            <tr>
                <td class="section-header">
                    {{ __('chemical.unusable_chem_details') }}
                </td>
            </tr>
        </table>
        <table class="info-table">
            <tr>
                <td colspan="4" class="section-header">
                    {{ __('common.basic_detail') }}
                </td>
            </tr>
            <tr>
                <td class="label-cell">{{ __('common.company_name') }}</td>
                <td class="value-cell"> {{ getCompanyname($listunusabledata[0]->fk_company_id) }}</td>
                <td class="label-cell">{{ __('common.loc_name') }}</td>
                <td class="value-cell"> {{ getLocationname($listunusabledata[0]->fk_location_id) }} </td>
            </tr>
            <tr>
                <td class="label-cell">{{ __('common.unit_name') }}</td>
                <td class="value-cell"> {{ getUnitname($listunusabledata[0]->fk_plant_id) }}</td>
                <td class="label-cell">{{ __('common.dept_name') }}</td>
                <td class="value-cell"> {{ getDepartment($listunusabledata[0]->fk_department_id) }}</td>
            </tr>
            <tr>
                <td class="label-cell">{{ __('common.emp_name') }}</td>
                <td class="full-value-cell" colspan="4"> {{ getUsername($listunusabledata[0]->emp_id) }}</td>
            </tr>
            <tr>
                <td class="label-cell">{{ __('chemical.cat') }}</td>
                <td class="full-value-cell" colspan="4">
                    {{ !empty($category_name->category) ? $category_name->category : '-' }}</td>
            </tr>
            <tr>
                <td class="label-cell">{{ __('chemical.subcat') }}</td>
                <td class="full-value-cell" colspan="4">
                    {{ !empty($subcategory_name->subcategory) ? $subcategory_name->subcategory : '-' }} </td>
            </tr>
        </table>
        <table class="info-table">
            <tr>
                <td colspan="5" class="section-header">
                    {{ __('chemical.chem_details') }}
                </td>
            </tr>
            <thead style="background-color: #f2f2f2; text-align: center;">
                <tr>
                    <th>{{ __('chemical.chemical') }}</th>
                    <th>{{ __('chemical.chem_img') }}</th>
                    <th>{{ __('chemical.return_quantity') }}</th>
                    <th>{{ __('chemical.return_date') }}</th>
                </tr>
            </thead>
            @if (!empty($viewchemdata) && count($viewchemdata))
                @foreach ($viewchemdata as $data)
                    <tr style="text-align: center;">
                        <td class="text-center">{{ $data->chemical ?? '-' }}</td>
                        <td class="text-center">
                            @if (!empty($data->chemical_filepath))
                                <img src="{{ asset('/' . $data->chemical_filepath) }}" width="50" alt="Chemical Image">
                            @else
                                -
                            @endif
                        </td>
                        <td class="text-center">
                            @php
                                $returned_quantity = $data->return_quantity;
                            @endphp
                            {{ $returned_quantity > 0 ? $returned_quantity : '-' }}
                        </td>
                        <td class="text-center">
                            {{ !empty($data->created_at) ? \Carbon\Carbon::parse($data->created_at)->format('d-m-Y') : '-' }}
                        </td>
                    </tr>
                @endforeach
            @else
                <tr>
                    <td colspan="4" style="text-align: center; padding: 10px; border: 1px solid #ddd;">
                        {{ __('common.nodata') }}</td>
                </tr>
            @endif
        </table>
    </div>
@endsection
