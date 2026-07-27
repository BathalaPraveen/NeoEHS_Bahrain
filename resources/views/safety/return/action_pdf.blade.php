@extends('admin.layouts.pdf-layout')
@section('title', __('safety_ppe.return_title'))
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
                    {{ __('safety_ppe.return_title') }}
                </td>
            </tr>
        </table>
        <table class="info-table">
            <tr>
                <td colspan="4" class="section-header">{{ __('common.basic_detail') }}</td>
            </tr>

            <tr>
                <td class="label-cell">{{ __('common.company_name') }}</td>
                <td class="value-cell">
                    {{ getCompanyname($listreturndata[0]->fk_company_id) }}
                </td>

                <td class="label-cell">{{ __('common.loc_name') }}</td>
                <td class="value-cell">
                    {{ getLocationname($listreturndata[0]->fk_location_id) }}
                </td>
            </tr>

            <tr>
                <td class="label-cell">{{ __('common.unit_name') }}</td>
                <td class="value-cell">
                    {{ getUnitname($listreturndata[0]->fk_plant_id) }}
                </td>

                <td class="label-cell">{{ __('common.dept_name') }}</td>
                <td class="value-cell">
                    {{ getDepartment($listreturndata[0]->fk_department_id) }}
                </td>
            </tr>

            <tr>
                <td class="label-cell">{{ __('common.emp_name') }}</td>
                <td class="value-cell">
                    {{ getUsername($listreturndata[0]->emp_id) }}
                </td>

                <td class="label-cell">{{ __('safety_ppe.category') }}</td>
                <td class="value-cell">
                    {{ $category_name ?? '-' }}
                </td>
            </tr>

            <tr>
                <td class="label-cell">{{ __('safety_ppe.sub_category') }}</td>
                <td class="value-cell" colspan="3">
                    {{ $subcategory_name ?? '-' }}
                </td>
            </tr>
        </table>

        <table class="info-table" style="margin-top: 15px;">
            <tr>
                <td colspan="5" class="section-header">{{ __('safety_ppe.equipment_item_list') }}</td>
            </tr>

            <tr class="table-head">
                <td>{{ __('safety_ppe.equipment_name_label') }}</td>
                <td>{{ __('safety_ppe.equipment_image_label') }}</td>
                <td>{{ __('safety_ppe.returned_quantity_label') }}</td>
                <td>{{ __('safety_ppe.is_usable_label') }}</td>
                <td>{{ __('safety_ppe.returned_date_label') }}</td>
            </tr>

            @if (!empty($viewequipdata) && count($viewequipdata))
                @foreach ($viewequipdata as $data)
                    <tr>
                        <td class="value-cell text-center">
                            {{ $data->equipment ?? '-' }}
                        </td>

                        <td class="value-cell text-center">
                            @if (!empty($data->equipment_filepath))
                                <img src="{{ asset('/' . $data->equipment_filepath) }}"
                                    style="width:50px;height:50px;object-fit:contain;">
                            @else
                                -
                            @endif
                        </td>

                        <td class="value-cell text-center">
                            {{ ($data->return_quantity ?? 0) > 0 ? $data->return_quantity : '-' }}
                        </td>

                        <td class="value-cell text-center">
                            {{ $data->isusable == 1 ? __('common.yes') : __('common.no') }}
                        </td>

                        <td class="value-cell text-center">
                            {{ !empty($data->created_at) ? Displaydateformat($data->created_at) : '-' }}
                        </td>
                    </tr>
                @endforeach
            @else
                <tr>
                    <td colspan="5" class="value-cell text-center">
                        {{ __('common.nodata') }}
                    </td>
                </tr>
            @endif
        </table>

    </div>
@endsection
