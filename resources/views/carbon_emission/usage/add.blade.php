@extends('admin.layouts.layout')
@section('title', 'Add Usage')
@section('pageurl', admin_url('carbon/usage/list'))
@section('content')
    <style>
        .invalid-input {
            border: 1px solid red;
        }

        span#useeafterfix\[\]-error {
            padding: 86px;
        }

        .btn-info {
            border-radius: 7px;
            color: white;
            background-color: rgb(10, 108, 255);
        }

        .btn-info:hover {
            color: white;
            background-color: rgb(10, 108, 255);
        }

        .btn-info:focus {
            color: white;
            background-color: rgb(10, 108, 255);
        }
    </style>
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
                            <li class="breadcrumb-item" aria-current="page">Carbon Emission</li>
                            <li class="breadcrumb-item active" aria-current="page"><a href="{{ admin_url('carbon/usage/list') }}">Usage List</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Add Usage</li>
                        </ol>
                    </nav>
                </div>

            </div>
            <div class="row">
                <div class="col">
                    <div class="card mainCard">
                        <div class="card border-top border-0 border-4 border-primary">

                            <div class="card-body">
                                <div class="card-header">
                                    <div class="d-lg-flex align-items-center gap-3">
                                        <div class="position-relative">
                                            <h5 class="card-title">Add Usage</h5>
                                        </div>
                                        <div class="ms-auto">
                                            <x-button-back href="{{ admin_url('carbon/usage/list') }}"></x-button-back>
                                        </div>
                                    </div>
                                </div>
                                <hr />
                                <form id="usageadd" novalidate method="POST"
                                    action="{{ admin_url('carbon/usage/add/submit') }}" autocomplete="off"
                                    enctype="multipart/form-data" novalidate>
                                    @csrf
                                      <div>
                                        <div class="row g-3 border rounded m-2 p-2 pb-4">
                                            <label for="" class="fw-bold p-2 bg-primary"
                                                style="color:white; font-size:18px;" id="card-header-box">Basic
                                                Details</label>

                                            <div class="col-md-4">
                                                <div class="form-group form-input">
                                                    <label class="form-label">Reported By</label>
                                                    <input type="text" readonly name="DES_NAME" id='DES_NAME'
                                                        class="form-control" value="{{ $username }}">
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-group form-input">
                                                    <label class="form-label">Reported Date & Time</label>
                                                    <input type="text" readonly name="reported_date" id='reported_date'
                                                        class="form-control"
                                                        value="{{ Displaydatetimeformat($currentDateTime) }}">
                                                </div>
                                                <input type="hidden"name='reported_id'value='{{ $user_id }}'>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-group form-input">
                                                    <label class="form-label">Month</label>
                                                   <input type="text" id="monthPicker" class="form-control" placeholder="Select Month" readonly>
                                                </div>
                                            </div>

                                        </div>
                                    </div>





                                    <div>
                                        <div class="row g-3 border rounded m-2 p-2 pb-4">
                                            <label for="" class="fw-bold p-2 bg-primary"
                                                style="color:white; font-size:18px;" id="card-header-box">Usage
                                                Details</label>

                                     <div class="col-md-4 mb-3">
                                        <div class="form-group form-input">
                                            <label
                                                class="form-label require">Category</label>
                                            <select name="category" id="category"
                                                class=" form-control select2" style="width: 100%">
                                                <option value="">Select Category
                                                </option>
                                                @foreach ($categoryList as $category)
                                                <option value="{{($category->id) }}">
                                                    {{ $category->category }}
                                                </option>
                                                @endforeach
                                            </select>
                                            <span class="text-danger category_error"
                                                style="font-size: 12px;"></span>
                                        </div>
                                    </div>
                                    <div class="col-md-4 mb-3">
                                        <div class="form-group form-input">
                                            <label
                                                class="form-label require">Sub Category</label>
                                            <select name="subcategory" id="subcategory"
                                                class=" form-control select2" style="width: 100%">
                                                <option value="">Select Sub Category
                                                </option>

                                            </select>
                                            <span class="text-danger subcategory_error"
                                                style="font-size: 12px;"></span>
                                        </div>
                                    </div>
                                    <div class="col-md-4 mb-3">
                                        <div class="form-group form-input">
                                            <label
                                                class="form-label require">Sub Category Data</label>
                                            <select name="subcategorydata" id="subcategorydata"
                                                class=" form-control select2" style="width: 100%">
                                                <option value="">Select Sub Category
                                                </option>

                                            </select>
                                            <span class="text-danger subcategorydata_error" style="font-size: 12px;"></span>

                                        </div>
                                    </div>
                                    <div class="col-md-4 mb-2">
                                        <div class="form-group form-input">
                                            <label class="form-label require">Country</label>
                                            <select name="country" id="country" class=" form-control select2"
                                                style="width: 100%">
                                                <option value="">Select Country</option>
                                                @foreach ($country as $cou)
                                                    <option value="{{ encryptId($cou->id) }}">
                                                        {{ $cou->country }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-4 mb-2">
                                        <div class="form-group form-input">
                                            <label class="form-label require">{{ __('common.loc_name') }}</label>
                                            <select name="carbon_location" id="carbon_location"
                                                class=" form-control select2" style="width: 100%">
                                                <option value="">Select Location</option>
                                            </select>
                                        </div>
                                    </div>



                                    </div>
                                    <div class="row card-bottom d-flex">
                                            <div class="col-12 mt-2 mb-3 text-center">
                                                <hr>
                                                <input type="hidden" name="action_type" id="action_type" value="1">
                                                <x-button-submit></x-button-submit>
                                                <x-button-reset class=""></x-button-reset>
                                            </div>
                                        </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    </div>
@stop
@push('script')
    <script type="text/javascript" nonce="projectcab">
        $(document).ready(function() {
            $('#resetform').on('click', function(e) {
                e.preventDefault();
                production.reload();
            });
        });
        $(document).ready(function () {
            const today = new Date();
            $('#monthPicker').datepicker({
                format: "MM yyyy",
                viewMode: "months",
                minViewMode: "months",
                endDate: today, // 🔥 This disables future months
                autoclose: true
            });
        });

    $(document).on('change', '#category', function() {
        var categoryId = $(this).val();
        if (categoryId) {
            $.ajax({
                url: "{{ admin_url('carbon/ajax-list') }}/" + categoryId,
                type: 'GET',
                dataType: 'json',
                success: function(data) {
                    $('#subcategory').empty().append(
                        '<option value="">Select Sub Category</option>');
                    $.each(data.subcategoryList, function(key, value) {
                        $('#subcategory').append('<option value="' + value.id + '">' + value
                            .subcategory + '</option>');
                    });
                    $('#subcategory').trigger('change');
                },
                error: function(xhr) {
                    alert('Error fetching subcategories. Please try again.');
                }
            });
        } else {
            $('#subcategory').empty().append('<option value="">Select Sub Category</option>');
            $('#subcategory').trigger('change');
        }
    });

    $(document).on('change', '#subcategory', function() {
        var subcategoryId = $(this).val();
        if (subcategoryId) {
            $.ajax({
                url: "{{ admin_url('carbon/getsubcatdata') }}/" + subcategoryId,
                type: 'GET',
                dataType: 'json',
                success: function(data) {
                    $('#subcategorydata').empty().append(
                        '<option value="">Select Sub Category Data</option>');
                    $.each(data.subcategorydataList, function(key, value) {
                        $('#subcategorydata').append('<option value="' + value.id + '">' + value
                            .subcategorydata + '</option>');
                    });
                    $('#subcategorydata').trigger('change');
                },
                error: function(xhr) {
                    alert('Error fetching subcategories. Please try again.');
                }
            });
        } else {
            $('#subcategorydata').empty().append('<option value="">Select Sub Category Data</option>');
            $('#subcategorydata').trigger('change');
        }
    });
        $(document).on('change', '#country', function() {
            var country_id = $(this).val();
            if (country_id) {
                $.ajax({
                    url: "{{ admin_url('carbon/location/ajax-list') }}/" + country_id + "/0",
                    type: 'GET',
                    dataType: 'json',
                    success: function(data) {
                        $('#carbon_location').empty().append('<option value="">Select Location</option>');
                        $.each(data, function(key, value) {
                            $('#carbon_location').append('<option value="' + value.id + '">' +value
                                .name + '</option>');
                        });
                        $('#carbon_location').trigger('change.');
                    },
                    error: function(xhr) {
                        alert('Error fetching locations. Please try again.');
                    }
                });
            } else {
                $('#carbon_location').empty().append('<option value="">Select Location</option>');
                $('#carbon_location').trigger('change.');
            }
        });



        $(document).ready(function() {


            $('#usageadd').validate({
                rules: {
                    country: {
                        required: true,
                    },
                    carbon_location: {
                        required: true,
                    },
                    year: {
                        required: true,
                    },
                    production: {
                        required: true,
                    }
                },
                messages: {
                    country: {
                        required: "Country is required",
                    },
                    carbon_location: {
                        required: "Location is required",
                    },
                    year: {
                        required: "Year is required",
                    },
                    production: {
                        required: "Production is required",
                    }
                },
                errorElement: 'span',
                errorPlacement: function (error, element) {
                    error.addClass('invalid-feedback');
                    if (element.hasClass("select2")) {
                        error.insertAfter(element.next('.select2'));
                    }
                    else if (element.closest('.form-input').length) {
                        element.closest('.form-input').append(error);
                    }
                    else {
                        error.insertAfter(element);
                    }
                },
                highlight: function (element) {
                    $(element).addClass('is-invalid');
                    if ($(element).hasClass('select2')) {
                        $(element).next('.select2')
                            .find('.select2-selection')
                            .addClass('is-invalid');
                    }
                },
                unhighlight: function (element) {
                    $(element).removeClass('is-invalid');
                    if ($(element).hasClass('select2')) {
                        $(element).next('.select2')
                            .find('.select2-selection')
                            .removeClass('is-invalid');
                    }
                }
            });

        });
    </script>
@endpush
