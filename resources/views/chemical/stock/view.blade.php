@extends('admin.layouts.layout')
@section('title', __('chemical.view_chem_stock'))
@section('pageurl', admin_url('chemical/stock'))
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
            <!--breadcrumb-->
            <div class="card page-breadcrumb d-none d-sm-flex p-2 mb-3">
                <div class="">
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb mb-0 p-0">
                            <li class="breadcrumb-item">
                                <a href="{{ admin_url('home') }}"><i class="bx bx-home-alt"></i></a>
                            </li>
                            <li class="breadcrumb-item">{{ __('chemical.chem_mang') }}</li>
                            <li class="breadcrumb-item"><a href="{{ admin_url('chemical/stock') }}"
                                    class="">{{ __('chemical.chem_mang_list') }}</a></li>
                            <li class="breadcrumb-item active" aria-current="page">{{ __('chemical.view_chem_stock') }}</li>
                        </ol>
                    </nav>
                </div>
            </div>
            <!--end breadcrumb-->
            <div class="row">
                <div class="col">
                    <div class="card mainCard">
                        <div class="card border-top border-0 border-4 border-primary">
                            <div class="card-body">
                                <div class="card-header">
                                    <div class="d-lg-flex align-items-center gap-3">
                                        <div class="position-relative">
                                            <h5 class="card-title">{{ __('chemical.view_chem_stock') }}</h5>
                                        </div>
                                        <div class="ms-auto">
                                            <x-button-back href="{{ admin_url('chemical/stock') }}"></x-button-back>
                                        </div>
                                    </div>
                                </div>
                                <hr />
                                <div class="card">
                                    <div class="card-body ">
                                        <div class="row">
                                            <!-- Personal Details Card -->
                                            <div class="col-12">
                                                <div class="card p-3">
                                                    <div class="container-bg p-9"><b>{{ __('common.basic_detail') }}</b>
                                                    </div>
                                                    <div class="card-body p-0">
                                                        <div class="table-responsive table-bordered">
                                                            <table class="table " style="width: 100%; margin-bottom: 0;">
                                                                <tbody>
                                                                    <tr>
                                                                        <td style="width: 20%; text-align: left;">
                                                                            <b>{{ __('chemical.stock_id') }}</b>
                                                                        </td>
                                                                        <td style="width: 5%; text-align: center;">:</td>
                                                                        <td style="width: 25%; text-align: left;">
                                                                            {{ $stockData->unique_id }} </td>
                                                                        <td style="width: 20%; text-align: left;">
                                                                            <b>{{ __('common.reporter_name') }}</b>
                                                                        </td>
                                                                        <td style="width: 5%; text-align: center;">:</td>
                                                                        <td style="width: 25%; text-align: left;">
                                                                            {{ isset($username) ? $username : '-' }}
                                                                        </td>
                                                                    </tr>
                                                                    <tr>
                                                                        <td style="width: 20%; text-align: left;">
                                                                            <b>{{ __('common.reported_date_time') }}</b>
                                                                        </td>
                                                                        <td style="width: 5%; text-align: center;">:</td>
                                                                        <td style="width: 25%; text-align: left;">
                                                                            {{ isset($currentDateTime) ? $currentDateTime : '-' }}
                                                                        </td>
                                                                        <td style="width: 20%; text-align: left;">
                                                                            <b>{{ __('common.company_name') }}</b>
                                                                        </td>
                                                                        <td style="width: 5%; text-align: center;">:</td>
                                                                        <td style="width: 25%; text-align: left;">
                                                                            {{ getCompanyname(isset($selectedcompany) ? $selectedcompany : '-') }}
                                                                        </td>
                                                                    </tr>
                                                                    <tr>
                                                                        <td style="width: 20%; text-align: left;">
                                                                            <b>{{ __('common.loc_name') }}</b>
                                                                        </td>
                                                                        <td style="width: 5%; text-align: center;">:</td>
                                                                        <td style="width: 25%; text-align: left;">
                                                                            {{ getLocationname(isset($selectedlocation) ? $selectedlocation : '-') }}
                                                                        </td>
                                                                        <td style="width: 20%; text-align: left;">
                                                                            <b>{{ __('common.unit_name') }}</b>
                                                                        </td>
                                                                        <td style="width: 5%; text-align: center;">:</td>
                                                                        <td style="width: 25%; text-align: left;">
                                                                            {{ getUnitname(isset($selectedplant) ? $selectedplant : '-') }}
                                                                        </td>
                                                                    </tr>
                                                                    <tr>
                                                                        <td style="width: 20%; text-align: left;">
                                                                            <b>{{ __('common.dept_name') }}</b>
                                                                        </td>
                                                                        <td style="width: 5%; text-align: center;">:</td>
                                                                        <td style="width: 25%; text-align: left;"
                                                                            colspan="4">
                                                                            {{ getDepartment(isset($selecteddepartment) ? $selecteddepartment : '-') }}
                                                                        </td>
                                                                    </tr>
                                                                </tbody>
                                                            </table>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <!-- Location Details Card -->
                                            <div class="col-12">
                                                <div class="card p-3">
                                                    <div class="container-bg p-9">
                                                        <b>{{ __('chemical.supplier_details') }}</b>
                                                    </div>
                                                    <div class="card-body p-0">
                                                        <div class="table-responsive table-bordered">
                                                            <table class="table " style="width: 100%; margin-bottom: 0;">
                                                                <tbody>
                                                                    <tr>
                                                                        <td style="width: 3.6%; text-align: left;">
                                                                            <b>{{ __('chemical.supplier_comp_name') }}</b>
                                                                        </td>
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
                                            </div>
                                            {{-- chemical Stock lIST --}}
                                            <div class="col-12">
                                                <div class="card p-3">
                                                    <div class="container-bg p-9">
                                                        <b>{{ __('chemical.chem_item_list') }}</b>
                                                    </div>
                                                    <div class="card-body p-0">
                                                        <div class="table-responsive table-bordered">
                                                            <table class="table " style="width: 100%; margin-bottom: 0;">
                                                                <thead>
                                                                    <tr>
                                                                        <th
                                                                            style="text-align: center;border:solid 1px #ccc">
                                                                            {{ __('chemical.cat_name') }}</th>
                                                                        <th
                                                                            style="text-align: center;border:solid 1px #ccc">
                                                                            {{ __('chemical.subcat_name') }}</th>
                                                                        <th
                                                                            style="text-align: center;border:solid 1px #ccc">
                                                                            {{ __('chemical.chem_name') }}</th>
                                                                        <th
                                                                            style="text-align: center;border:solid 1px #ccc">
                                                                            {{ __('chemical.total_quantity') }}</th>
                                                                        <th
                                                                            style="text-align: center;border:solid 1px #ccc">
                                                                            {{ __('chemical.purchase_date') }}</th>
                                                                        <th
                                                                            style="text-align: center;border:solid 1px #ccc">
                                                                            {{ __('chemical.expiry_date') }}</th>
                                                                    </tr>
                                                                </thead>
                                                                <tbody>
                                                                    @foreach ($chemDetails as $item)
                                                                        <tr>
                                                                            <td>
                                                                                @php
                                                                                    $cat = $category->firstWhere(
                                                                                        'id',
                                                                                        $item->fk_cat_id,
                                                                                    );
                                                                                @endphp
                                                                                {{ $cat ? $cat->category : '-' }}
                                                                            </td>
                                                                            <td>
                                                                                @php
                                                                                    $subcat = $subcategory->firstWhere(
                                                                                        'id',
                                                                                        $item->fk_subcat_id,
                                                                                    );
                                                                                @endphp
                                                                                {{ $subcat ? $subcat->subcategory : '-' }}
                                                                            </td>
                                                                            <td>
                                                                                @php
                                                                                    $chem = $chemical->firstWhere(
                                                                                        'id',
                                                                                        $item->fk_chem_id,
                                                                                    );
                                                                                @endphp
                                                                                {{ $chem ? $chem->chemical : '-' }}
                                                                            </td>
                                                                            <td>{{ $item->total_quantity }}</td>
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
    </div>
@stop
