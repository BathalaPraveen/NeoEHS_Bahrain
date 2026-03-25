@extends('admin.layouts.layout')
@section('title', 'Scope 1 Monthly Report')
@section('pageurl', admin_url('carbon/monthly/scope1/list'))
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
                        <li class="breadcrumb-item" aria-current="page">Carbon Emisssion</li>
                        <li class="breadcrumb-item active" aria-current="page">Scope 1 Monthly Report</li>
                    </ol>
                </nav>
            </div>
        </div>

        <div class="row">
            <div class="col-12">
                <div class="card mainCard">
                    <div class="card-header">
                        <div class="d-lg-flex align-items-center gap-3">
                            <div class="position-relative">
                                <h5 class="card-title">Scope 1 Monthly Report</h5>
                            </div>
                          
                        </div>
                    </div>
                    <div class="card-body">
                            <form action="" id="formsearch">
                                <div class="card-body">
                                    <div class="col-md-12">
                                        <div class="row">

                                            <div class="col-md-3 form-input">
                                                <label class="form-label">Select Country</label>
                                                <select name="country" id="country" class=" form-control select2"
                                                    style="width: 100%">
                                                    <option value="">Select Country</option>
                                                    @foreach ($countryList as $country)
                                                    <option value="{{ encryptId($country->id) }}">
                                                        {{ $country->country }}
                                                    </option>
                                                    @endforeach
                                                </select>
                                            </div>


                                            <div class="col-md-3 form-input">
                                                <label class="form-label">{{ __('common.loc_name') }}</label>
                                                <select name="cont_location" id="cont_location" class=" form-control select2"
                                                    style="width: 100%">
                                                    <option value="">{{ __('common.select_loc') }}</option>

                                                </select>
                                            </div>



                                            <div class="col-md-3 form-input">
                                                <label class="form-label">{{ __('common.unit_name') }}</label>
                                                <select name="cont_unit" id="cont_unit" class=" form-control select2"
                                                    style="width: 100%">
                                                    <option value="">{{ __('common.select_unit') }}</option>

                                                </select>
                                            </div>



                                            <div class="col-md-3 form-input">
                                                <label class="form-label">{{ __('common.dept_name') }}</label>
                                                <select name="cont_dept" id="cont_dept" class=" form-control select2"
                                                    style="width: 100%">
                                                    <option value="">{{ __('common.select_dept') }}</option>

                                                </select>
                                            </div>

                                            <div class="col-md-3 form-input mt-2">
                                                <label class="form-label">{{ __('common.start_date') }}</label>
                                                <input type="text" name="start_date" id="start_date"
                                                    class="form-control start_date">
                                            </div>


                                            <div class="col-md-3 form-input mt-2">
                                                <label class="form-label">{{ __('common.end_date') }}</label>
                                                <input type="text" name="end_date" id="end_date"
                                                    class="form-control end_date">
                                            </div>

                                            <div class="col-md-3 form-input mt-2">
                                                <label class="form-label">{{ __('common.status') }}</label>
                                                <select name="tr_app_status" id="tr_app_status"
                                                    class="form-control select2" style="width: 100%">

                                                    <option value="">Select Status</option>

                                                    @php
                                                    $trng_status_label = config('trng_status_label');
                                                    @endphp

                                                    @foreach ($trng_status_label as $key => $value)
                                                    @if(!in_array($key, [2, 8]))
                                                    <option value="{{ $key }}">
                                                        {{ strip_tags($value) }}
                                                    </option>
                                                    @endif
                                                    @endforeach

                                                </select>
                                            </div>







                                            <div class="col-md-3 mt-3 mb-3 d-flex align-items-end gap-2">
                                                <x-button-search class="me-2"></x-button-search>
                                                <x-button-reset class=""></x-button-reset>
                                            </div>

                                        </div>
                                    </div>
                                </div>
                            </form>
                            <hr>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>


@stop
