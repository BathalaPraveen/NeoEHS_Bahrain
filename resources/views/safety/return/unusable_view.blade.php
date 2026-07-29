@extends('admin.layouts.layout')
@section('title', __('safety_ppe.view_unusable_equipment'))
@section('pageurl', admin_url('safety/usable/list'))
@push('style')
    <style>
        .table td {
            border: 1px solid #ccc;
            padding: 8px;
            text-align: center;
        }

        #obs_assigner_target_date:disabled,
        #fk_obs_so_datetime:disabled {
            background-color: #e9ecef !important;
            color: #495057;
            opacity: 1;
        }

        span#useeafterfix\[\]-error {
            padding: 86px;
        }

        .btn-info,
        .btn-success,
        .btn-danger {
            border-radius: 7px;
            color: white;
        }

        .btn-success {
            background-color: rgb(40, 167, 69);
        }

        .btn-success:hover,
        .btn-success:focus {
            background-color: rgb(40, 167, 69);
        }

        .btn-danger {
            background-color: rgb(220, 53, 69);
        }

        .btn-danger:hover,
        .btn-danger:focus {
            background-color: rgb(220, 53, 69);
        }
    </style>
@endpush
@section('content')
    <div class="main-content app-content">
        <div class="container-fluid">
            <div class="card page-breadcrumb d-none d-sm-flex p-2 mb-3">
                <div class="">
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb mb-0 p-0">
                            <li class="breadcrumb-item">
                                <a href="{{ admin_url('home') }}"><i class="bx bx-home-alt"></i></a>
                            </li>
                            <li class="breadcrumb-item" aria-current="page">{{ __('safety_ppe.safety_ppe_root') }}</li>
                            <li class="breadcrumb-item active"><a href="{{ admin_url('safety/usable/list') }}">{{ __('safety_ppe.unusable_list_title') }}</a></li>
                            <li class="breadcrumb-item" aria-current="page">{{ __('safety_ppe.view_unusable_equipment') }}</li>
                        </ol>
                    </nav>
                </div>
            </div>
            <!-- row -->
            <div class="row">
                <div class="col">
                    <div class="card mainCard">
                        <div class="card border-top border-0 border-4 border-primary">
                            <div class="card-body ">
                                <div class="card-header">
                                    <div class="d-lg-flex align-items-center gap-3">
                                        <div class="position-relative">
                                            <h5 class="card-title">{{ __('safety_ppe.view_unusable_equipment') }}</h5>
                                        </div>
                                        <div class="ms-auto">
                                            <x-button-back href="{{ admin_url('safety/usable/list') }}"></x-button-back>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-12">
                                        <div class="card p-3">
                                            <div class="container-bg p-9">
                                                <h5>{{ __('common.basic_detail') }}</h5>
                                            </div>
                                            <div class="card-body p-0">
                                                <div class="table-responsive table-bordered">
                                                    <table class="table " style="width: 100%; margin-bottom: 0;">
                                                        <tbody>
                                                            <tr>
                                                                <td style="width: 20%; text-align: left;">
                                                                    <b>{{ __('common.company_name') }}</b>
                                                                </td>
                                                                <td style="width: 5%; text-align: center;">:</td>
                                                                <td style="width: 25%; text-align: left;">
                                                                    {{ getCompanyname($listunusabledata[0]->fk_company_id) }}
                                                                </td>
                                                                <td style="width: 20%; text-align: left;">
                                                                    <b>{{ __('common.loc_name') }}</b>
                                                                </td>
                                                                <td style="width: 5%; text-align: center;">:</td>
                                                                <td style="width: 25%; text-align: left;">
                                                                    {{ getLocationname($listunusabledata[0]->fk_location_id) }}
                                                                </td>
                                                            </tr>
                                                            <tr>
                                                                <td style="width: 20%; text-align: left;">
                                                                    <b>{{ __('common.unit_name') }}</b></td>
                                                                <td style="width: 5%; text-align: center;">:</td>
                                                                <td style="width: 25%; text-align: left;">
                                                                    {{ getUnitname($listunusabledata[0]->fk_plant_id) }}
                                                                </td>
                                                                <td style="width: 20%; text-align: left;">
                                                                    <b>{{ __('common.dept_name') }}</b>
                                                                </td>
                                                                <td style="width: 5%; text-align: center;">:</td>
                                                                <td style="width: 25%; text-align: left;">
                                                                    {{ getDepartment($listunusabledata[0]->fk_department_id) }}
                                                                </td>
                                                            </tr>
                                                            <tr>
                                                                <td style="width: 20%; text-align: left;"><b>{{ __('common.emp_name') }}</b></td>
                                                                <td style="width: 5%; text-align: center;">:</td>
                                                                <td style="width: 25%; text-align: left;">
                                                                    {{ getUsername($listunusabledata[0]->emp_id) }}
                                                                </td>
                                                                <td style="width: 20%; text-align: left;"><b>{{ __('safety_ppe.category_name_label') }}</b></td>
                                                                <td style="width: 5%; text-align: center;">:</td>
                                                                <td style="width: 25%; text-align: left;">
                                                                    {{ !empty($category_name) ? $category_name : '-' }}
                                                                </td>
                                                            </tr>
                                                            <tr>
                                                                <td style="width: 20%; text-align: left;"><b>{{ __('safety_ppe.subcategory_name_label') }}</b></td>
                                                                <td style="width: 5%; text-align: center;">:</td>
                                                                <td colspan="4" style="width: 25%; text-align: left;"
                                                                    colspan="4">
                                                                    {{ !empty($subcategory_name) ? $subcategory_name : '-' }}
                                                                </td>
                                                            </tr>
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="card p-3">
                                            <div class="container-bg p-9">
                                                <h5>{{ __('safety_ppe.equipment_details') }}</h5>
                                            </div>
                                            <div class="card-body p-0">
                                                @if (!empty($viewequipdata) && count($viewequipdata) > 0)
                                                    <div class="table-responsive table-bordered">
                                                        <table class="table text-center"
                                                            style="width: 100%; margin-bottom: 0;">
                                                            <thead class="thead-light">
                                                                <tr>
                                                                    <th
                                                                        style="width: 25%; text-align: center;border: 1px solid #ccc;">
                                                                        {{ __('safety_ppe.equipment_name_label') }}</th>
                                                                    <th
                                                                        style="width: 20%; text-align: center;border: 1px solid #ccc;">
                                                                        {{ __('safety_ppe.equipment_image_label') }}</th>
                                                                    <th
                                                                        style="width: 20%; text-align: center;border: 1px solid #ccc;">
                                                                        {{ __('safety_ppe.quantity_returned_label') }}</th>
                                                                    <th
                                                                        style="width: 25%; text-align: center;border: 1px solid #ccc;">
                                                                        {{ __('safety_ppe.returned_date_label') }}</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody>
                                                                @foreach ($viewequipdata as $data)
                                                                    <tr>
                                                                        <td>
                                                                            {{ !empty($data->equipment) ? $data->equipment : '-' }}
                                                                        </td>
                                                                        <td>
                                                                            @if (!empty($data->equipment_filepath))
                                                                                <img src="{{ asset('/' . $data->equipment_filepath) }}"
                                                                                    alt="" width="50">
                                                                            @else
                                                                                -
                                                                            @endif
                                                                        </td>
                                                                        <td>
                                                                            @php
                                                                                $returned_quantity =
                                                                                    $data->return_quantity;
                                                                            @endphp
                                                                            {{ $returned_quantity > 0 ? $returned_quantity : '-' }}
                                                                        </td>

                                                                        <td>
                                                                            {{ !empty($data->created_at) ? Displaydateformat($data->created_at) : '-' }}
                                                                        </td>
                                                                    </tr>
                                                                @endforeach
                                                            </tbody>
                                                        </table>
                                                    </div>
                                                @else
                                                    <p class="text-center m-2">{{ __('common.nodata') }}</p>
                                                @endif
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
    </div>
@stop
