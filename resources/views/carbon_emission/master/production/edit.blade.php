@extends('admin.layouts.layout')
@section('title', 'Edit Production')
@section('pageurl', admin_url('carbon/production/list'))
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
                            <li class="breadcrumb-item active" aria-current="page"><a href="{{ admin_url('carbon/production/list') }}">Production List</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Edit Production</li>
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
                                            <h5 class="card-title">Edit Production</h5>
                                        </div>
                                        <div class="ms-auto">
                                            <x-button-back href="{{ admin_url('carbon/production/list') }}"></x-button-back>
                                        </div>
                                    </div>
                                </div>
                                <hr />
                                <form id="productiondata" novalidate method="POST"
                                    action="{{ admin_url('carbon/production/update') }}" autocomplete="off"
                                    enctype="multipart/form-data" novalidate>
                                    @csrf
                                    <input type="hidden" name="production_id" id="production_id" value="{{$production_data->id}}">
                                    <div class="row m-2">
                                        <div class="col-md-4 mb-2">
                                            <div class="form-group form-input">
                                                <label class="form-label require">Country</label>
                                                <select name="country" id="country" class=" form-control select2"
                                                    style="width: 100%">
                                                    <option value="">Select Country</option>
                                                    @foreach ($country as $cou)
                                                        <option value="{{ encryptId($cou->id) }}" @if ($production_data->country_id == $cou->id) selected @endif>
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
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-md-4 mb-2">
                                            <div class="form-group form-input">
                                               <label class="form-label require">Select Year</label>
                                                <select class="form-control select2" id="year" name="year">
                                                    <option value="" selected>Select Year</option>
                                                </select>
                                                <span id="year_error" class="error-message"></span>
                                            </div>
                                        </div>
                                        <div class="col-md-4 mt-2">
                                            <div class="form-group form-input">
                                                <label class="form-label require">Total Production</label>
                                                <input type="number" class="form-control" id="production"
                                                    name="production" required min="0" value="{{$production_data->total_production}}">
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
        $(document).ready(function() {
                var initialCountryId = $('#country').val();
                var preselectedLocationId = "{{ encryptId($production_data->location_id) ?? '0' }}";
                if (initialCountryId) {
                    fetchLocations(initialCountryId, preselectedLocationId, function() {
                        var carbon_location = preselectedLocationId;
                    });
                }
                $('#country').on('change', function() {
                    var country = $(this).val();
                    if (country) {
                        fetchLocations(country, preselectedLocationId, function() {
                            $('#carbon_location').trigger('change');
                        });
                    }
                });
                function fetchLocations(country, preselectedLocationId, callback) {
                    if (country) {
                        $.ajax({
                            url: "{{ admin_url('carbon/location/ajax-list/') }}" + country + '/' +
                                preselectedLocationId,
                            type: 'GET',
                            dataType: 'json',
                            success: function(data) {
                                $('#carbon_location').empty().append(
                                    '<option value="">Select Location</option>');
                                $.each(data, function(key, value) {
                                    var selected = (value.id == preselectedLocationId) ?
                                        'selected' : '';
                                    $('#carbon_location').append('<option value="' + value
                                        .id + '" ' + selected + '>' + value.name +
                                        '</option>');
                                });
                                $('#carbon_location').val(preselectedLocationId).trigger(
                                'change');
                            }
                        });
                    } else {
                        $('#carbon_location').empty().append('<option value="">Select Location</option>');
                    }
                }
            });

        var selectedyear = "{{ $production_data->year ?? '' }}";

        const startYear = 2017;
        const currentYear = new Date().getFullYear();
        const dropdown = document.getElementById('year');

        dropdown.innerHTML = '<option value="">Select Year</option>';

        for (let year = startYear; year <= currentYear; year++) {
            const option = document.createElement('option');
            option.value = year;
            option.textContent = `FY ${year} - ${year + 1}`;

            if (selectedyear == year) option.selected = true;

            dropdown.appendChild(option);
        }

        $('#year').trigger('change');

        $(document).ready(function() {


            $('#productiondata').validate({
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
