@extends('admin.layouts.layout')
@section('title', __('carbon.particulars_add'))
@section('pageurl', admin_url('carbon/particulars/list'))
@section('content')
<style>
    .invalid-input {
        border: 1px solid red;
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
                        <li class="breadcrumb-item">{{ __('carbon.carbon_emission') }}</li>
                        <li class="breadcrumb-item">{{ __('carbon.master') }}</li>
                        <li class="breadcrumb-item active" aria-current="page">{{ __('carbon.particulars_add') }}</li>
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
                                        <h5 class="card-title">{{ __('carbon.particulars_add') }}</h5>
                                    </div>
                                    <div class="ms-auto">
                                        <x-button-back
                                            href="{{ admin_url('carbon/particulars/list') }}"></x-button-back>
                                    </div>
                                </div>
                            </div>
                            <hr />
                            <form id="particularsadd" novalidate method="POST"
                                action="{{ admin_url('carbon/particulars/add/submit') }}" autocomplete="off"
                                enctype="multipart/form-data" novalidate>
                                @csrf
                                <div class="row g-3 border rounded m-2 p-2 pb-4">
                                    <div class="col-md-4 mb-3">
                                        <div class="form-group form-input">
                                            <label class="form-label require">{{ __('carbon.category') }}</label>
                                            <select name="category" id="category"
                                                class="form-control select2" style="width: 100%">
                                                <option value="">{{ __('carbon.select_category') }}</option>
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
                                            <label class="form-label require">{{ __('carbon.sub_category') }}</label>
                                            <select name="subcategory" id="subcategory"
                                                class="form-control select2" style="width: 100%">
                                                <option value="">{{ __('carbon.select_sub_category') }}</option>

                                            </select>
                                            <span class="text-danger subcategory_error"
                                                style="font-size: 12px;"></span>
                                        </div>
                                    </div>
                                    <div class="col-md-4 mb-3">
                                        <div class="form-group form-input">
                                            <label class="form-label require">{{ __('carbon.sub_category_data') }}</label>
                                            <select name="subcategorydata" id="subcategorydata"
                                                class="form-control select2" style="width: 100%">
                                                <option value="">{{ __('carbon.select_sub_category_data') }}</option>

                                            </select>
                                            <span class="text-danger subcategorydata_error" style="font-size: 12px;"></span>

                                        </div>
                                    </div>

                                    <div class="col-md-4 mb-3">
                                        <div class="form-group form-input">
                                            <label class="form-label require">{{ __('carbon.country') }}</label>
                                            <select name="country" id="country"
                                                class="form-control select2" style="width: 100%">
                                                <option value="">{{ __('carbon.select_country') }}</option>
                                                @foreach ($countryList as $country)
                                                <option value="{{ ($country->id) }}">
                                                    {{ $country->country }}
                                                </option>
                                                @endforeach
                                            </select>
                                            <span class="text-danger country_error"
                                                style="font-size: 12px;"></span>
                                        </div>
                                    </div>

                                    <div class="col-md-4 mb-3">
                                        <div class="form-group form-input">
                                            <label class="form-label require">{{ __('carbon.location_name') }}</label>
                                            <select name="location" id="location"
                                                class="form-control select2" style="width: 100%">
                                                <option value="">{{ __('carbon.select_location') }}</option>

                                            </select>
                                            <span class="text-danger location_error" style="font-size: 12px;"></span>

                                        </div>
                                    </div>
                                    <div class="col-md-4 mb-3">
                                        <div class="form-group form-input">
                                            <label class="form-label require">{{ __('carbon.particular_name') }}</label>
                                            <input type="text" name="particular" id="particular"
                                                class="form-control" placeholder="{{ __('carbon.enter_particular') }}">
                                            <span class="invalid-feedback" id="particular_error"></span>
                                        </div>
                                    </div>
                                    <div class="col-md-4 mb-3">
                                        <div class="form-group form-input">
                                            <label class="form-label require">{{ __('carbon.uom') }}</label>
                                            <select name="uom" id="uom"
                                                class="form-control select2" style="width: 100%">
                                                <option value="">{{ __('carbon.select_uom') }}</option>
                                                @foreach ($uomList as $uom)
                                                <option value="{{ ($uom->id) }}">
                                                    {{ $uom->uom }}
                                                </option>
                                                @endforeach
                                            </select>
                                            <span class="text-danger uom_error" style="font-size: 12px;"></span>

                                        </div>
                                    </div>
                                    <div class="col-md-4 mb-3 mt-gj-field" style="display:none;">
                                        <div class="form-group form-input">
                                            <label class="form-label require">{{ __('carbon.mt_conversion_factor') }}</label>
                                            <input type="Number" name="mt_value" id="mt_value"
                                                class="form-control" placeholder="">
                                            <span class="invalid-feedback" id="mt_value_error"></span>
                                        </div>
                                    </div>
                                    <div class="col-md-4 mb-3 mt-gj-field" style="display:none;">
                                        <div class="form-group form-input">
                                            <label class="form-label require">{{ __('carbon.gj_conversion_factor') }}</label>
                                            <input type="Number" name="gj_value" id="gj_value"
                                                class="form-control" placeholder="">
                                            <span class="invalid-feedback" id="gj_value_error"></span>
                                        </div>
                                    </div>
                                    <div class="col-md-4 mb-3 usd-field" style="display:none;">
                                        <div class="form-group form-input">
                                            <label class="form-label require">{{ __('carbon.usd_conversion_factor') }}</label>
                                            <input type="Number" name="usd_value" id="usd_value"
                                                class="form-control" placeholder="">
                                            <span class="invalid-feedback" id="usd_value_error"></span>
                                        </div>
                                    </div>
                                    <div class="col-md-4 mb-3">
                                        <div class="form-group form-input">
                                            <label class="form-label require">{{ __('carbon.emission_factor_co2') }}<span class="error"></span></label>
                                            <input type="Number" name="ef_value" id="ef_value"
                                                class="form-control" placeholder="">
                                            <span class="invalid-feedback" id="ef_value_error"></span>
                                        </div>
                                    </div>
                                    <div class="col-md-4 mb-3">
                                        <div class="form-group form-input">
                                            <label class="form-label require">{{ __('carbon.emission_factor_ch4') }}</label>
                                            <input type="Number" name="ch_ef_value" id="ch_ef_value"
                                                class="form-control" placeholder="">
                                            <span class="invalid-feedback" id="ch_ef_value_error"></span>
                                        </div>
                                    </div>
                                    <div class="col-md-4 mb-3">
                                        <div class="form-group form-input">
                                            <label class="form-label require">{{ __('carbon.emission_factor_n2o') }}</label>
                                            <input type="Number" name="n_ef_value" id="n_ef_value"
                                                class="form-control" placeholder="">
                                            <span class="invalid-feedback" id="n_ef_value_error"></span>
                                        </div>
                                    </div>
                                    <div class="col-md-4 mb-3">
                                        <div class="form-group form-input">
                                            <label class="form-label require">{{ __('carbon.database_details') }}</label>
                                            <input type="text" name="db_value" id="db_value"
                                                class="form-control" placeholder="{{ __('carbon.enter_database_details') }}">
                                            <span class="invalid-feedback" id="db_value_error"></span>
                                        </div>
                                    </div>
                                    <div class="col-md-4 mb-3">
                                        <div class="form-group form-input">
                                            <label class="form-label require">{{ __('carbon.activity_details') }}</label>
                                            <input type="text" name="activity_value" id="activity_value"
                                                class="form-control" placeholder="{{ __('carbon.enter_activity_details') }}">
                                            <span class="invalid-feedback" id="activity_value_error"></span>
                                        </div>
                                    </div>
                                    <div class="col-md-12 mb-3">
                                        <div class="form-group form-input">
                                            <label class="form-label require">{{ __('carbon.note') }}</label>
                                            <textarea name="description" cols="40" rows="3" id="description" placeholder="{{ __('carbon.enter_note') }}" class="form-control" minlength="3"></textarea>
                                            <span class="invalid-feedback" id="activity_value_error"></span>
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
@stop
@push('script')
<script type="text/javascript" nonce="projectcab">
    jQuery.validator.addMethod("firstcharletter", function(value, element) {
        return this.optional(element) || /^[A-Za-z]/.test(value);
    }, "{{ __('carbon.first_char_letter') }}");
    $(document).ready(function() {
        $('#resetform').on('click', function(e) {
            e.preventDefault();
            location.reload();
        });

        function toggleFields() {
            var uomValue = $('#uom').val();

            $('.mt-gj-field').hide();
            $('.usd-field').hide();

            if (uomValue == '6') {
                $('.mt-gj-field').show();
                $('.usd-field').hide();
            } else if (uomValue == '4') {
                $('.usd-field').show();
                $('.mt-gj-field').hide();
            } else {
                $('.mt-gj-field').hide();
                $('.usd-field').hide();
            }
        }

        toggleFields();

        $('#uom').change(function() {
            toggleFields();
        });
    });
    $(document).ready(function() {
        jQuery.validator.addMethod("noInitialSpaces", function(value, element) {
            return this.optional(element) || !/^\s{1,3}/.test(value);
        }, "{{ __('carbon.no_initial_spaces') }}");
        $('#particularsadd').validate({
            rules: {
                category: {
                    required: true
                },
                subcategory: {
                    required: true
                },
                 particular: {
                    required: true,
                    noInitialSpaces: true,
                    remote: {
                        url: "{{ admin_url('carbon/particular/unique') }}",
                        type: "post",
                        data: {
                            subcategorydata: function() {
                                return $('#subcategorydata').val();
                            },
                            category: function() {
                                return $('#category').val();
                            },
                            subcategory: function() {
                                return $('#subcategory').val();
                            },
                            particular: function() {
                                return $('#particular').val();
                            },
                            _token: "{{ csrf_token() }}"
                        }
                    }
                },
                db_value: {
                    required: true,
                    noInitialSpaces: true
                },
                activity_value: {
                    required: true,
                    noInitialSpaces: true
                },
                description: {
                    required: true,
                    noInitialSpaces: true
                },
                ef_value: {
                    required: true
                },
                ch_ef_value: {
                    required: true
                },
                n_ef_value: {
                    required: true
                },
                uom: {
                    required: true
                },
                country: {
                    required: true
                },
                location: {
                    required: true
                },
                subcategorydata: {
                    required: true
                }
            },
            messages: {
                category: {
                    required: "{{ __('carbon.category_required') }}"
                },
                subcategory: {
                    required: "{{ __('carbon.sub_category_required') }}"
                },
                subcategorydata: {
                    required: "{{ __('carbon.sub_category_data_required') }}"
                },
                country: {
                    required: "{{ __('carbon.country_required') }}"
                },
                location: {
                    required: "{{ __('carbon.location_required') }}"
                },
                 particular: {
                    required: "{{ __('carbon.particular_required') }}",
                    minlength: "{{ __('common.validate_min_length') }}",
                    remote: "{{ __('carbon.particular_already_exists') }}"


                },
                uom: {
                    required: "{{ __('carbon.uom_required') }}"
                },
                ef_value: {
                    required: "{{ __('carbon.emission_factor_co2_required') }}",
                    number: "{{ __('carbon.enter_valid_number') }}"
                },
                ch_ef_value: {
                    required: "{{ __('carbon.emission_factor_ch4_required') }}",
                    number: "{{ __('carbon.enter_valid_number') }}"
                },
                n_ef_value: {
                    required: "{{ __('carbon.emission_factor_n2o_required') }}",
                    number: "{{ __('carbon.enter_valid_number') }}"
                },
                db_value: {
                    required: "{{ __('carbon.database_details_required') }}"
                },
                activity_value: {
                    required: "{{ __('carbon.activity_details_required') }}"
                },
                description: {
                    required: "{{ __('carbon.note_required') }}",
                    minlength: "{{ __('common.validate_min_length') }}"
                }
            },
            errorElement: 'span',
            errorPlacement: function(error, element) {
                error.addClass('invalid-feedback');
                if (element.closest('.form-input').length) {
                    element.closest('.form-input').append(error);
                } else {
                    error.insertAfter(element);
                }
            },
            highlight: function(element) {
                $(element).addClass('is-invalid');
            },
            unhighlight: function(element) {
                $(element).removeClass('is-invalid');
            },
            submitHandler: function(form) {
                if ($(form).valid()) {
                    form.submit();
                }
                return false;
            }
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
                        '<option value="">{{ __('carbon.select_sub_category') }}</option>');
                    $.each(data.subcategoryList, function(key, value) {
                        $('#subcategory').append('<option value="' + value.id + '">' + value
                            .subcategory + '</option>');
                    });
                    $('#subcategory').trigger('change');
                },
                error: function(xhr) {
                    alert('{{ __('carbon.fetch_error_subcategories') }}');
                }
            });
        } else {
            $('#subcategory').empty().append('<option value="">{{ __('carbon.select_sub_category') }}</option>');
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
                        '<option value="">{{ __('carbon.select_sub_category_data') }}</option>');
                    $.each(data.subcategorydataList, function(key, value) {
                        $('#subcategorydata').append('<option value="' + value.id + '">' + value
                            .subcategorydata + '</option>');
                    });
                    $('#subcategorydata').trigger('change');
                },
                error: function(xhr) {
                    alert('{{ __('carbon.fetch_error_subcategories') }}');
                }
            });
        } else {
            $('#subcategorydata').empty().append('<option value="">{{ __('carbon.select_sub_category_data') }}</option>');
            $('#subcategorydata').trigger('change');
        }
    });
    $(document).on('change', '#country', function() {
        var country = $(this).val();
        if (country) {
            $.ajax({
                url: "{{ admin_url('carbon/getstatelocation') }}/" + country,
                type: 'GET',
                dataType: 'json',
                success: function(data) {
                    $('#location').empty().append(
                        '<option value="">{{ __('carbon.select_location') }}</option>');
                    $.each(data.countryList, function(key, value) {
                        $('#location').append('<option value="' + value.id + '">' + value
                            .location + '</option>');
                    });
                    $('#location').trigger('change');
                },
                error: function(xhr) {
                    alert('{{ __('carbon.fetch_error_location') }}');
                }
            });
        } else {
            $('#location').empty().append('<option value="">{{ __('carbon.select_location') }}</option>');
            $('#location').trigger('change');
        }
    });
</script>
@endpush