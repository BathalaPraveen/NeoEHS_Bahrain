@extends('admin.layouts.layout')
@section('title', 'View Machine Details')
@section('pageurl', admin_url('machinary/machine'))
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
            <!--breadcrumb-->
            <div class="card page-breadcrumb d-none d-sm-flex p-2 mb-3">
                <div class="">
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb mb-0 p-0">
                            <li class="breadcrumb-item">
                                <a href="{{ admin_url('home') }}"><i class="bx bx-home-alt"></i></a>
                            </li>
                            <li class="breadcrumb-item">Machinery Management</li>
                            <li class="breadcrumb-item"><a href="{{ admin_url('machinary/machine') }}"
                                    class="">Machine</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Machine View</li>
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
                                            <h5 class="card-title">View Machine Details</h5>
                                        </div>
                                        <div class="ms-auto">
                                            <x-button-back href="{{ admin_url('machinary/machine') }}"></x-button-back>
                                        </div>
                                    </div>
                                </div>
                                <hr />
                                <div class="card">
                                    <div class="card-body ">
                                        <div class="row">
                                            <div class="col-12">
                                                <div class="card p-3">
                                                    <div class="container-bg p-9">
                                                        <b>Operating Management Details</b>
                                                    </div>
                                                    <div class="card-body p-0">
                                                        <div class="table-responsive table-bordered">
                                                            <table class="table" style="width: 100%; margin-bottom: 0;">
                                                                <tbody>
                                                                    <tr>
                                                                        <td style="width: 20%; text-align: left;">
                                                                            <b>Company Name</b>
                                                                        </td>
                                                                        <td style="width: 5%; text-align: center;">:</td>
                                                                        <td style="width: 25%; text-align: left;">
                                                                            {{ getCompanyname(isset($listMachinedata->company_id) ? $listMachinedata->company_id : '-') }}
                                                                            {{ $listMachinedata->supplier ?: '-' }}
                                                                        </td>
                                                                        <td style="width: 20%; text-align: left;">
                                                                            <b>Location Name</b>
                                                                        </td>
                                                                        <td style="width: 5%; text-align: center;">:</td>
                                                                        <td style="width: 25%; text-align: left;">
                                                                            {{ getLocationname(isset($listMachinedata->location_id) ? $listMachinedata->location_id : '-') }}
                                                                        </td>
                                                                    </tr>
                                                                    <tr>
                                                                        <td style="width: 20%; text-align: left;"><b>Unit
                                                                                Name</b></td>
                                                                        <td style="width: 5%; text-align: center;">:</td>
                                                                        <td style="width: 25%; text-align: left;">
                                                                            {{ getUnitname(isset($listMachinedata->unit_id) ? $listMachinedata->unit_id : '-') }}
                                                                        <td style="width: 20%; text-align: left;">
                                                                            <b>Department Name</b></td>
                                                                        <td style="width: 5%; text-align: center;">:</td>
                                                                        <td style="width: 25%; text-align: left;">
                                                                            {{ getDepartment(isset($listMachinedata->department_id) ? $listMachinedata->department_id : '-') }}
                                                                    </tr>
                                                                </tbody>
                                                            </table>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-12">
                                                <div class="card p-3">
                                                    <div class="container-bg p-9">
                                                        <b>Machine Details</b>
                                                    </div>
                                                    <div class="card-body p-0">
                                                        <div class="table-responsive table-bordered">
                                                            <table class="table" style="width: 100%; margin-bottom: 0;">
                                                                <tbody>
                                                                    <tr>
                                                                        <td style="width: 20%; text-align: left;">
                                                                            <b>Machine ID</b>
                                                                        </td>
                                                                        <td style="width: 5%; text-align: center;">:</td>
                                                                        <td style="width: 25%; text-align: left;">
                                                                            {{ $listMachinedata->mach_unique_id }}
                                                                        </td>
                                                                        <td style="width: 20%; text-align: left;">
                                                                            <b>Machine Name</b>
                                                                        </td>
                                                                        <td style="width: 5%; text-align: center;">:</td>
                                                                        <td style="width: 25%; text-align: left;">
                                                                            {{ $listMachinedata->machine_name ?: '-' }}
                                                                        </td>
                                                                    </tr>
                                                                    <tr>
                                                                        <td style="width: 20%; text-align: left;">
                                                                            <b>Supplier
                                                                                Name</b>
                                                                        </td>
                                                                        <td style="width: 5%; text-align: center;">:</td>
                                                                        <td style="width: 25%; text-align: left;">
                                                                            {{ getMachinerysuppliername($listMachinedata->supplier) ?: '-' }}
                                                                        </td>
                                                                        <td style="width: 20%; text-align: left;"> <b>Model
                                                                                Name</b></td>
                                                                        <td style="width: 5%; text-align: center;">:</td>
                                                                        <td style="width: 25%; text-align: left;">
                                                                            {{ $listMachinedata->model_name ?: '-' }}
                                                                    </tr>
                                                                    <tr>
                                                                        <td style="width: 20%; text-align: left;">
                                                                            <b>Machine No</b></td>
                                                                        <td style="width: 5%; text-align: center;">:</td>
                                                                        <td style="width: 25%; text-align: left;">
                                                                            {{ $listMachinedata->machine_no ?: '-' }}
                                                                        <td style="width: 20%; text-align: left;">
                                                                            <b>Manufacturer Name</b></td>
                                                                        <td style="width: 5%; text-align: center;">:</td>
                                                                        <td style="width: 25%; text-align: left;">
                                                                            {{ $listMachinedata->manufacturer_name ?: '-' }}
                                                                    </tr>
                                                                    <tr>
                                                                        <td style="width: 20%; text-align: left;">
                                                                            <b>Manufacturing Date</b></td>
                                                                        <td style="width: 5%; text-align: center;">:</td>
                                                                        <td style="width: 25%; text-align: left;">
                                                                            {{ Displaydateformat($listMachinedata->machine_date) ?: '-' }}
                                                                        <td style="width: 20%; text-align: left;">
                                                                            <b>Insurance Date</b></td>
                                                                        <td style="width: 5%; text-align: center;">:</td>
                                                                        <td style="width: 25%; text-align: left;">
                                                                            {{ Displaydateformat($listMachinedata->insurance_date) ?: '-' }}
                                                                    </tr>
                                                                    <tr>
                                                                        <td style="width: 20%; text-align: left;">
                                                                            <b>Warrenty Period</b></td>
                                                                        <td style="width: 5%; text-align: center;">:</td>
                                                                        <td style="width: 25%; text-align: left;">
                                                                            {{ $listMachinedata->warrenty_period ?: '-' }}
                                                                        <td style="width: 20%; text-align: left;">
                                                                            <b>Warrenty Type</b></td>
                                                                        <td style="width: 5%; text-align: center;">:</td>
                                                                        <td style="width: 25%; text-align: left;">
                                                                            {{ $warrantyTypes[$listMachinedata->warrenty_type] ?? '-' }}
                                                                        </td>
                                                                    </tr>
                                                                    <tr>
                                                                        <td style="width: 20%; text-align: left;">
                                                                            <b>Description</b></td>
                                                                        <td style="width: 5%; text-align: center;">:</td>
                                                                        <td style="width: 25%; text-align: left;"
                                                                            colspan="4">
                                                                           {{ removeSpace(strip_tags($listMachinedata->machine_desc)) ?: '-' }}
                                                                    </tr>
                                                                </tbody>
                                                            </table>
                                                        </div>
                                                    </div>
                                                    @if ($image->isNotEmpty())
                                                        <div class="mt-4">
                                                            <label class="form-label">Uploaded Images</label>
                                                            <div class="row g-3">
                                                                @foreach ($image as $images)
                                                                    @php
                                                                        $fileFullpath = !empty($images->mac_file_path)
                                                                            ? asset($images->mac_file_path)
                                                                            : null;
                                                                        $extension = strtolower(
                                                                            $images->mac_file_ext ?? '',
                                                                        );
                                                                    @endphp
                                                                    <div class="col-12 col-sm-6 col-md-4 col-lg-3">
                                                                        <div
                                                                            class="border rounded p-2 text-center h-100 bg-light d-flex align-items-center justify-content-center">
                                                                            @if ($fileFullpath && in_array($extension, ['jpg', 'jpeg', 'png', 'gif', 'webp', 'jfif','svg']))
                                                                                <a data-fancybox="gallery"
                                                                                    href="{{ $fileFullpath }}">
                                                                                    <img src="{{ $fileFullpath }}"
                                                                                        class="img-fluid"
                                                                                        style="max-height:150px; object-fit:contain;"
                                                                                        alt="Machine Image">
                                                                                </a>
                                                                            @else
                                                                                <img src="{{ asset('assets/images/photo.png') }}"
                                                                                    class="img-fluid"
                                                                                    style="max-height:150px;"
                                                                                    alt="No Image">
                                                                            @endif
                                                                        </div>
                                                                    </div>
                                                                @endforeach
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
            </div>
        </div>
    </div>
@stop
