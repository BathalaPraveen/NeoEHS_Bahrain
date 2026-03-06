@extends('admin.layouts.layout')
@section('title', 'View Safety Equipment Stock')
@section('pageurl', admin_url('safety/ppe/stock'))
@push('style')
    <style>
        .table td {
            border: 1px solid #ccc;
            padding: 8px;
            text-align: center;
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
                            <li class="breadcrumb-item" aria-current="page"><a href="{{ admin_url('safety/ppe/stock') }}">Safety Equipment Stock List</a></li>
                            <li class="breadcrumb-item" aria-current="page">View Safety Equipment Stock</li>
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
                                            <h5 class="card-title">View Safety Equipment Stock</h5>
                                        </div>
                                        <div class="ms-auto">
                                            <x-button-back href="{{ admin_url('meeting/task_list') }}"></x-button-back>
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
                                                                <td style="width: 20%; text-align: left;"><b>Stock ID</b>
                                                                </td>
                                                                <td style="width: 5%; text-align: center;">:</td>
                                                                <td style="width: 25%; text-align: left;">
                                                                    {{ $stockData->unique_id }} </td>
                                                                <td style="width: 20%; text-align: left;"><b>Reporter
                                                                        Name</b></td>
                                                                <td style="width: 5%; text-align: center;">:</td>
                                                                <td style="width: 25%; text-align: left;">
                                                                    {{ isset($stockData->reported_by) ? getUsername($stockData->reported_by) : '-' }}
                                                                </td>
                                                            </tr>
                                                            <tr>
                                                                <td style="width: 20%; text-align: left;"><b>Reported
                                                                        Date</b></td>
                                                                <td style="width: 5%; text-align: center;">:</td>
                                                                <td style="width: 25%; text-align: left;">
                                                                    {{ isset($stockData->reported_at) ? Displaydateformat($stockData->reported_at) : '-' }}
                                                                </td>
                                                                <td style="width: 20%; text-align: left;">
                                                                    <b>{{ __('common.company_name') }}</b>
                                                                </td>
                                                                <td style="width: 5%; text-align: center;">:</td>
                                                                <td style="width: 25%; text-align: left;">
                                                                    {{ getCompanyname($selectedcompany) }}
                                                                </td>
                                                            </tr>
                                                            <tr>
                                                                <td style="width: 20%; text-align: left;">
                                                                    <b>{{ __('common.loc_name') }}</b>
                                                                </td>
                                                                <td style="width: 5%; text-align: center;">:</td>
                                                                <td style="width: 25%; text-align: left;">
                                                                    {{ getLocationname($selectedlocation) }}
                                                                </td>
                                                                <td style="width: 20%; text-align: left;">
                                                                    <b>{{ __('common.unit_name') }}</b>
                                                                </td>
                                                                <td style="width: 5%; text-align: center;">:</td>
                                                                <td style="width: 25%; text-align: left;">
                                                                    {{ getUnitname($selectedplant) }}
                                                                </td>
                                                            </tr>
                                                            <tr>
                                                                <td style="width: 20%; text-align: left;">
                                                                    <b>{{ __('common.dept_name') }}</b>
                                                                </td>
                                                                <td style="width: 5%; text-align: center;">:</td>
                                                                <td style="width: 25%; text-align: left;" colspan="4">
                                                                    {{ getDepartment($selecteddepartment) }}
                                                                </td>
                                                            </tr>
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="card p-3">
                                            <div class="container-bg p-9">
                                                <h5>Equipment Supplier Details</h5>
                                            </div>
                                            <div class="card-body p-0">
                                                <div class="table-responsive table-bordered">
                                                    <table class="table " style="width: 100%; margin-bottom: 0;">
                                                        <tbody>
                                                            <tr>
                                                                <td style="width: 3.6%; text-align: left;"><b>Supplier
                                                                        Name</b></td>
                                                                <td style="width: 1%; text-align: center;">:</td>
                                                                <td style="width: 15%; text-align: left;">
                                                                    @foreach ($supplier as $sup)
                                                                        @if ($selectedSupplier == $sup->id)
                                                                            {{ $sup->company_name }}
                                                                        @endif
                                                                    @endforeach
                                                                </td>
                                                            </tr>
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div>
                                        </div>
                                        @if ($equipDetails->count() > 0)
                                            <div class="card p-3">
                                                <div class="container-bg p-9">
                                                    <h5>Equipment Item List</h5>
                                                </div>
                                                <div class="card-body p-0">
                                                    <div class="table-responsive table-bordered">
                                                        <table class="table" style="width: 100%; margin-bottom: 0;">
                                                            <thead>
                                                                <tr>
                                                                    <th style="text-align: center;border:1px solid #ccc">
                                                                        Category Name</th>
                                                                    <th style="text-align: center;border:1px solid #ccc">
                                                                        Subcategory Name</th>
                                                                    <th style="text-align: center;border:1px solid #ccc">
                                                                        Equipment Name</th>
                                                                    <th style="text-align: center;border:1px solid #ccc">
                                                                        Total Quantity</th>
                                                                    <th style="text-align: center;border:1px solid #ccc">
                                                                        Purchase Date</th>
                                                                    <th style="text-align: center;border:1px solid #ccc">
                                                                        Expiry Date</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody>
                                                                @foreach ($equipDetails as $item)
                                                                    @php
                                                                        $cat = $category->firstWhere(
                                                                            'id',
                                                                            $item->fk_cat_id,
                                                                        );
                                                                        $subcat = $subcategory->firstWhere(
                                                                            'id',
                                                                            $item->fk_subcat_id,
                                                                        );
                                                                        $equip = $equipment->firstWhere(
                                                                            'id',
                                                                            $item->fk_equipment_id,
                                                                        );
                                                                    @endphp
                                                                    <tr>
                                                                        <td>{{ $cat ? $cat->category : '-' }}</td>
                                                                        <td>{{ $subcat ? $subcat->subcategory : '-' }}</td>
                                                                        <td>{{ $equip ? $equip->equipment : '-' }}</td>
                                                                        <td>
                                                                            @if ($cat || $subcat || $equip)
                                                                                {{ $item->total_quantity }}
                                                                            @else
                                                                                -
                                                                            @endif
                                                                        </td>
                                                                        <td>{{ $item->purchase_date ? Displaydateformat($item->purchase_date) : '-' }}
                                                                        </td>
                                                                        <td>{{ $item->expiry_date ? Displaydateformat($item->expiry_date) : '-' }}
                                                                        </td>
                                                                    </tr>
                                                                @endforeach
                                                            </tbody>
                                                        </table>
                                                    </div>
                                                </div>
                                            </div>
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
    @stop
