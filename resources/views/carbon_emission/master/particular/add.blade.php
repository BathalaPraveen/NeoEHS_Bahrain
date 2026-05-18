@extends('admin.layouts.layout')
@section('title', 'Add Particulars')
@section('pageurl', admin_url('carbon/particulars/list'))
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
                        <li class="breadcrumb-item">Carbon Emission</li>
                        <li class="breadcrumb-item">Master</li>
                        <li class="breadcrumb-item active" aria-current="page">Add Particulars</li>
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
                                        <h5 class="card-title">Add Particulars</h5>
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

                                    <div class="col-md-4 mb-3">
                                        <div class="form-group form-input">
                                            <label
                                                class="form-label require">Country</label>
                                            <select name="country" id="country"
                                                class=" form-control select2" style="width: 100%">
                                                <option value="">Select Country
                                                </option>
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
                                            <label
                                                class="form-label require">Location</label>
                                            <select name="location" id="location"
                                                class=" form-control select2" style="width: 100%">
                                                <option value="">Select Sub Category
                                                </option>

                                            </select>
                                            <span class="text-danger location_error" style="font-size: 12px;"></span>

                                        </div>
                                    </div>
                                    <div class="col-md-4 mb-3">
                                        <div class="form-group form-input">
                                            <label class="form-label require">Particular Name</label>
                                            <input type="text" name="particular" id="particular"
                                                class="form-control" placeholder="Enter Particular">
                                            <span class="invalid-feedback" id="particular_error"></span>
                                        </div>
                                    </div>
                                    <div class="col-md-4 mb-3">
                                        <div class="form-group form-input">
                                            <label
                                                class="form-label require">UOM</label>
                                            <select name="uom" id="uom"
                                                class=" form-control select2" style="width: 100%">
                                                <option value="">Select UOM
                                                </option>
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
                                            <label class="form-label require">MT Conversion Factor</label>
                                            <input type="Number" name="mt_value" id="mt_value"
                                                class="form-control" placeholder="">
                                            <span class="invalid-feedback" id="mt_value_error"></span>
                                        </div>
                                    </div>
                                    <div class="col-md-4 mb-3 mt-gj-field" style="display:none;">
                                        <div class="form-group form-input">
                                            <label class="form-label require">GJ Conversion Factor</label>
                                            <input type="Number" name="gj_value" id="gj_value"
                                                class="form-control" placeholder="">
                                            <span class="invalid-feedback" id="gj_value_error"></span>
                                        </div>
                                    </div>
                                    <div class="col-md-4 mb-3 usd-field" style="display:none;">
                                        <div class="form-group form-input">
                                            <label class="form-label require">USD Conversion Factor</label>
                                            <input type="Number" name="usd_value" id="usd_value"
                                                class="form-control" placeholder="">
                                            <span class="invalid-feedback" id="usd_value_error"></span>
                                        </div>
                                    </div>
                                    <div class="col-md-4 mb-3">
                                        <div class="form-group form-input">
                                            <label class="form-label require">Emission Factor (CO<sub>2</sub>)<span class="error"></span></label>
                                            <input type="Number" name="ef_value" id="ef_value"
                                                class="form-control" placeholder="">
                                            <span class="invalid-feedback" id="ef_value_error"></span>
                                        </div>
                                    </div>
                                    <div class="col-md-4 mb-3">
                                        <div class="form-group form-input">
                                            <label class="form-label require">Emission Factor (CH<sub>4</sub>)</label>
                                            <input type="Number" name="ch_ef_value" id="ch_ef_value"
                                                class="form-control" placeholder="">
                                            <span class="invalid-feedback" id="ch_ef_value_error"></span>
                                        </div>
                                    </div>
                                    <div class="col-md-4 mb-3">
                                        <div class="form-group form-input">
                                            <label class="form-label require">Emission Factor (N20)</label>
                                            <input type="Number" name="n_ef_value" id="n_ef_value"
                                                class="form-control" placeholder="">
                                            <span class="invalid-feedback" id="n_ef_value_error"></span>
                                        </div>
                                    </div>
                                    <div class="col-md-4 mb-3">
                                        <div class="form-group form-input">
                                            <label class="form-label require">Database Details</label>
                                            <input type="text" name="db_value" id="db_value"
                                                class="form-control" placeholder="Enter Database Details">
                                            <span class="invalid-feedback" id="db_value_error"></span>
                                        </div>
                                    </div>
                                    <div class="col-md-4 mb-3">
                                        <div class="form-group form-input">
                                            <label class="form-label require">Activity Details</label>
                                            <input type="text" name="activity_value" id="activity_value"
                                                class="form-control" placeholder="Enter Activity Details">
                                            <span class="invalid-feedback" id="activity_value_error"></span>
                                        </div>
                                    </div>
                                    <div class="col-md-12 mb-3">
                                        <div class="form-group form-input">
                                            <label class="form-label require">Note</label>
                                            <textarea name="description" cols="40" rows="3" id="description" placeholder="Description" class="form-control" minlength="3"></textarea>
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
    }, "First character must be a letter");
    $(document).ready(function() {
        $('#resetform').on('click', function(e) {
            e.preventDefault();
            location.reload();
        });

        function toggleFields() {
            var uomValue = $('#uom').val();

            $('.mt-gj-field').hide();
            $('.usd-field').hide();

            // $('#mt_value').rules('remove', 'required');
            // $('#gj_value').rules('remove', 'required');
            // $('#usd_value').rules('remove', 'required');

            if (uomValue == '6') {
                $('.mt-gj-field').show();
                $('.usd-field').hide();

                // $('#mt_value').rules('add', {
                // 	required: true,
                // 	messages: {
                // 		required: 'MT Conversion Factor is required',
                // 	},
                // });

                // $('#gj_value').rules('add', {
                // 	required: true,
                // 	messages: {
                // 		required: 'GJ Conversion Factor is required',
                // 	},
                // });

            } else if (uomValue == '4') {
                $('.usd-field').show();
                $('.mt-gj-field').hide();

                // $('#usd_value').rules('add', {
                // 	required: true,
                // 	messages: {
                // 		required: 'USD Conversion Factor is required',
                // 	},
                // });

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
        }, "First 3 characters should not be spaces");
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
                                return $('#subcategorydata').val(); // FIXED: Use specific selector instead of $(this)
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
                    required: "Category is required"
                },
                subcategory: {
                    required: "SubCategory is required"
                },
                subcategorydata: {
                    required: "Sub Category Data is required"
                },
                country: {
                    required: "Country is required"
                },
                location: {
                    required: "Location is required"
                },
                particular: {
                    required: "Particular name is required",
                    minlength: "Minimum 3 characters required",
                    remote: "Particular already exists"


                },
                uom: {
                    required: "UOM is required"
                },
                ef_value: {
                    required: "Emission Factor (CO2) required",
                    number: "Enter valid number"
                },
                ch_ef_value: {
                    required: "Emission Factor (CH4) required",
                    number: "Enter valid number"
                },
                n_ef_value: {
                    required: "Emission Factor (N20) required",
                    number: "Enter valid number"
                },
                db_value: {
                    required: "Database details required"
                },
                activity_value: {
                    required: "Activity details required"
                },
                description: {
                    required: "Note is required",
                    minlength: "Minimum 3 characters required"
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
        var country = $(this).val();
        if (country) {
            $.ajax({
                url: "{{ admin_url('carbon/getstatelocation') }}/" + country,
                type: 'GET',
                dataType: 'json',
                success: function(data) {
                    $('#location').empty().append(
                        '<option value="">Select Location</option>');
                    $.each(data.countryList, function(key, value) {
                        $('#location').append('<option value="' + value.id + '">' + value
                            .location + '</option>');
                    });
                    $('#location').trigger('change');
                },
                error: function(xhr) {
                    alert('Error fetching Location. Please try again.');
                }
            });
        } else {
            $('#location').empty().append('<option value="">Select Location</option>');
            $('#location').trigger('change');
        }
    });
</script>
@endpush