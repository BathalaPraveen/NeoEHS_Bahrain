@extends('admin.layouts.layout')
@section('title', __('carbon.location_edit'))
@section('pageurl', admin_url('carbon/location/list'))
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
                            <li class="breadcrumb-item" aria-current="page">{{ __('carbon.master') }}</li>
                            <li class="breadcrumb-item active" aria-current="page"><a href="{{ admin_url('carbon/location/list') }}">{{ __('carbon.location_list') }}</a></li>
                            <li class="breadcrumb-item active" aria-current="page">{{ __('carbon.location_edit') }}</li>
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
                                            <h5 class="card-title">{{ __('carbon.location_edit') }}</h5>
                                        </div>
                                        <div class="ms-auto">
                                            <x-button-back href="{{ admin_url('carbon/location/list') }}"></x-button-back>
                                        </div>
                                    </div>
                                </div>
                                <hr />
                                <form id="locationdata" novalidate method="POST"
                                    action="{{ admin_url('carbon/location/update') }}" autocomplete="off"
                                    enctype="multipart/form-data" novalidate>
                                    @csrf
                                    <div class="row m-2">
                                        <div class="col-md-4 m-1 mt-0 mb-2">
                                            <div class="form-group form-input">
                                                <label class="form-label require">{{ __('carbon.country') }}</label>
                                                <select name="country" id="country"
                                                    class=" form-control select2" style="width: 100%">
                                                    <option value="">{{ __('carbon.select_country') }}</option>
                                                    @foreach ($country as $cou)
                                                        <option
                                                            value="{{ encryptId($cou->id) }}"{{ encryptId($cou->id) == encryptId($location_data->fk_country_id) ? 'selected' : '' }}>
                                                            {{ $cou->country }}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>
                                        <input type="hidden" name="location_id" id="location_id" value={{$location_data->id}}>
                                        <div class="col-md-4 m-1 mt-0 mb-2">
                                            <div class="form-group form-input">
                                                <label class="form-label require">{{ __('carbon.location_name') }}</label>
                                                <div class="flex-grow-1">
                                                    <input type="text" name="location"
                                                        class="form-control location-field" value="{{$location_data->location}}">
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


            $('#locationdata').validate({
                rules: {
                    country: {
                        required: true,
                    },
                    location: {
                        required: true,
                        minlength: 3,
                        maxlength: 20,
                        normalizer: function(value) {
                            return $.trim(value);
                        },
                        remote: {
                            url: "{{ admin_url('carbon/location/unique') }}",
                            type: "post",
                            data: {
                                _token: "{{ csrf_token() }}",
                                location: function() {
                                    return $('input[name="location"]').val();
                                },
                                country: function() {
                                    return $('#country').val();
                                },
                                id: function () {
                                    return $('#location_id').val();
                                }
                            }
                        }
                    }
                },
                messages: {
                    country: {
                        required: "{{ __('carbon.country_required') }}",
                    },
                    location: {
                        required: "{{ __('carbon.location_required') }}",
                        minlength: "{{ __('common.validate_min_length') }}",
                        maxlength: "{{ __('common.validate_max_length') }}",
                        remote: "{{ __('carbon.location_already_exists') }}"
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