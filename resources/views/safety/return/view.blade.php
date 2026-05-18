@extends('admin.layouts.layout')
@section('title', 'View Returned Equipment')
@section('pageurl', admin_url('safety/return/list'))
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
                            <li class="breadcrumb-item" aria-current="page">Safety /PPE Equipments</li>
                            <li class="breadcrumb-item active"><a href="{{ admin_url('safety/return/list') }}">Safety Equipment Return List</a></li>
                            <li class="breadcrumb-item" aria-current="page">View Return Equipment</li>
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
                                            <h5 class="card-title">View Return Equipment</h5>
                                        </div>
                                        <div class="ms-auto">
                                            <x-button-back href="{{ admin_url('safety/return/list') }}"></x-button-back>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-12">
                                        <div class="card p-3">
                                            <div class="container-bg p-9">
                                                <h5>Basic
                                                    Details</h5>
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
                                                                    {{ getCompanyname($listreturndata[0]->fk_company_id) }}
                                                                </td>
                                                                <td style="width: 20%; text-align: left;">
                                                                    <b>{{ __('common.loc_name') }}</b>
                                                                </td>
                                                                <td style="width: 5%; text-align: center;">:</td>
                                                                <td style="width: 25%; text-align: left;">
                                                                    {{ getLocationname($listreturndata[0]->fk_location_id) }}
                                                                </td>
                                                            </tr>
                                                            <tr>
                                                                <td style="width: 20%; text-align: left;">
                                                                    <b>{{ __('common.unit_name') }}</b></td>
                                                                <td style="width: 5%; text-align: center;">:</td>
                                                                <td style="width: 25%; text-align: left;">
                                                                    {{ getUnitname($listreturndata[0]->fk_plant_id) }}
                                                                </td>
                                                                <td style="width: 20%; text-align: left;">
                                                                    <b>{{ __('common.dept_name') }}</b>
                                                                </td>
                                                                <td style="width: 5%; text-align: center;">:</td>
                                                                <td style="width: 25%; text-align: left;">
                                                                    {{ getDepartment($listreturndata[0]->fk_department_id) }}
                                                                </td>
                                                            </tr>
                                                            <tr>
                                                                <td style="width: 20%; text-align: left;"><b>Employee
                                                                        Name</b></td>
                                                                <td style="width: 5%; text-align: center;">:</td>
                                                                <td style="width: 25%; text-align: left;">
                                                                    {{ getUsername($listreturndata[0]->emp_id) }}
                                                                </td>
                                                                <td style="width: 20%; text-align: left;"><b>Category
                                                                        Name</b></td>
                                                                <td style="width: 5%; text-align: center;">:</td>
                                                                <td colspan="4" style="width: 25%; text-align: left;">
                                                                    {{ !empty($category_name) ? $category_name : '-' }}
                                                                </td>
                                                            </tr>
                                                            <tr>
                                                                <td style="width: 20%; text-align: left;"><b>Sub Category
                                                                        Name</b></td>
                                                                <td style="width: 5%; text-align: center;">:</td>
                                                                <td colspan="4" style="width: 25%; text-align: left;">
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
                                                <h5>Equipment Details</h5>
                                            </div>
                                            <div class="card-body p-0">
                                                @if (!empty($viewequipdata) && count($viewequipdata) > 0)
                                                    <div class="table-responsive table-bordered">
                                                        <table class="table" style="width: 100%; margin-bottom: 0;">
                                                            <thead class="thead-light">
                                                                <tr>
                                                                    <th
                                                                        style="width: 25%; text-align: center;border: 1px solid #ccc;">
                                                                        Equipment
                                                                        Name</th>
                                                                    <th
                                                                        style="width: 20%; text-align: center;border: 1px solid #ccc;">
                                                                        Equipment
                                                                        Image</th>
                                                                    <th
                                                                        style="width: 20%; text-align: center;border: 1px solid #ccc;">
                                                                       Return Quantity</th>
                                                                    <th
                                                                        style="width: 25%; text-align: center;border: 1px solid #ccc;">
                                                                        Issued Date
                                                                    </th>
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
                                                                                    alt="" width="50" />
                                                                            @else
                                                                                -
                                                                            @endif

                                                                        </td>
                                                                        <td>
                                                                            @php
                                                                                $issued_quantity =
                                                                                    $data->return_quantity;
                                                                            @endphp
                                                                            {{ $issued_quantity > 0 ? $issued_quantity : '-' }}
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
                                                    <p class="text-center m-2">No data found</p>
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
