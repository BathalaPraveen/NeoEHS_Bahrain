@extends('admin.layouts.layout')
@section('title', __('carbon.production_edit'))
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
                            <li class="breadcrumb-item" aria-current="page">{{ __('carbon.carbon_emission') }}</li>
                            <li class="breadcrumb-item active" aria-current="page"><a href="{{ admin_url('carbon/production/list') }}">{{ __('carbon.production_list') }}</a></li>
                            <li class="breadcrumb-item active" aria-current="page">{{ __('carbon.production_edit') }}</li>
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
                                            <h5 class="card-title">{{ __('carbon.production_edit') }}</h5>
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
                                                <label class="form-label require">{{ __('carbon.country') }}</label>
                                                <select name="country" id="country" class="form-control select2"
                                                    style="width: 100%">
                                                    <option value="">{{ __('carbon.select_country') }}</option>
                                                    @foreach ($country as $cou)
                                                        <option value="{{ encryptId($cou->id) }}" @if ($production_data->country_id == $cou->id) selected @endif>
                                                            {{ $cou->country }}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-md-4 mb-2">
                                            <div class="form-group form-input">
                                                <label class="form-label require">{{ __('carbon.location_name') }}</label>
                                                <select name="carbon_location" id="carbon_location"
                                                    class="form-control select2" style="width: 100%">
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-md-4 mb-2">
                                            <div class="form-group form-input">
                                               <label class="form-label require">{{ __('carbon.select_year') }}</label>
                                                <select class="form-control select2" id="year" name="year">
                                                    <option value="" selected>{{ __('carbon.select_year') }}</option>
                                                </select>
                                                <span id="year_error" class="error-message"></span>
                                            </div>
                                        </div>
                                        <div class="col-md-4 mt-2">
                                            <div class="form-group form-input">
                                                <label class="form-label require">{{ __('carbon.total_production') }}</label>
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
                location.reload();
            });
        });
        $(document).ready(function() {
            var initialCountryId = $('#country').val();
            var preselectedLocationId = "{{ $production_data->location_id ?? '0' }}";

            if (initialCountryId) {
                $('#carbon_location').empty()
                    .append('<option value="">{{ __('carbon.select_location') }}</option>')
                    .trigger('change')
                    .prop('disabled', true);

                fetchLocations(initialCountryId, preselectedLocationId);
            }

            $('#country').on('change', function() {
                var country = $(this).val();

                $('#carbon_location').empty()
                    .append('<option value="">{{ __('carbon.select_location') }}</option>')
                    .trigger('change');

                if (country) {
                    $('#carbon_location').empty()
                        .append('<option value="">{{ __('carbon.select_location') }}</option>')
                        .trigger('change')
                        .prop('disabled', true);

                    fetchLocations(country, '0');
                }
            });

            function fetchLocations(country, selectedId) {
                if (!country) return;

                $.ajax({
                    url: "{{ admin_url('carbon/location/ajax-list/') }}" + country + '/' + selectedId,
                    type: 'GET',
                    dataType: 'json',
                    success: function(data) {
                        $('#carbon_location').empty()
                            .append('<option value="">{{ __('carbon.select_location') }}</option>');

                        $.each(data, function(key, value) {
                            var isSelected = (selectedId && selectedId != '0' && value.id == selectedId) ? 'selected' : '';
                            $('#carbon_location').append(
                                '<option value="' + value.id + '" ' + isSelected + '>' + value.name + '</option>'
                            );
                        });

                        if (selectedId && selectedId != '0') {
                            $('#carbon_location').val(selectedId);
                        } else {
                            $('#carbon_location').val('');
                        }

                        $('#carbon_location').prop('disabled', false).trigger('change');
                    },
                    error: function() {
                        $('#carbon_location').empty()
                            .append('<option value="">{{ __('carbon.select_location') }}</option>')
                            .prop('disabled', false)
                            .trigger('change');
                    }
                });
            }
        });

        var selectedyear = "{{ $production_data->year ?? '' }}";

        const startYear = 2017;
        const currentYear = new Date().getFullYear();
        const dropdown = document.getElementById('year');

        dropdown.innerHTML = '<option value="">{{ __('carbon.select_year') }}</option>';

        for (let year = startYear; year <= currentYear; year++) {
            const option = document.createElement('option');
            option.value = year;
            option.textContent = '{{ __('carbon.fy') }} ' + year + ' - ' + (year + 1);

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
                        remote: {
                            url: "{{ admin_url('carbon/production/check-unique') }}",
                            type: "post",
                            data: {
                                country: function() {
                                    return $('#country').val();
                                },
                                carbon_location: function() {
                                    return $('#carbon_location').val();
                                },
                                year: function() {
                                    return $('#year').val();
                                },
                                id: function() {
                                    return $('#production_id').val(); // hidden input for edit
                                },
                                _token: "{{ csrf_token() }}"
                            }
                        }
                    },
                    production: {
                        required: true,
                    }
                },
                messages: {
                    country: {
                        required: "{{ __('carbon.country_required') }}",
                    },
                    carbon_location: {
                        required: "{{ __('carbon.location_required') }}",
                    },
                    year: {
                        required: "{{ __('carbon.year_required') }}",
                        remote: "{{ __('carbon.record_already_exists') }}"
                    },
                    production: {
                        required: "{{ __('carbon.production_required') }}",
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
            $('#country, #carbon_location, #year').on('change', function () {
                $('#year').valid();
            });
        });
    </script>
@endpush