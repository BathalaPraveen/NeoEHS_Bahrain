@extends('admin.layouts.layout')
@section('title', 'Edit Particulars')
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
                        <li class="breadcrumb-item">Carbon Emission</li>
                        <li class="breadcrumb-item">Master</li>
                        <li class="breadcrumb-item active" aria-current="page">Edit Particulars</li>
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
                                        <h5 class="card-title">Edit Particulars</h5>
                                    </div>
                                    <div class="ms-auto">
                                        <x-button-back
                                            href="{{ admin_url('carbon/particulars/list') }}"></x-button-back>
                                    </div>
                                </div>
                            </div>
                            <hr />
                            <form id="particularsedit" novalidate method="POST"
                                action="{{ admin_url('carbon/particulars/update') }}" autocomplete="off"
                                enctype="multipart/form-data" novalidate>
                                @csrf
                                <input type="hidden" name="id" value="{{ encryptId($particulardatas->id) }}">
                                <div class="row g-3 border rounded m-2 p-2 pb-4">
                                    <div class="col-md-4 mb-3">
                                        <div class="form-group form-input">
                                            <label class="form-label require">Category</label>
                                            <select name="category" id="category"
                                                class="form-control select2" style="width: 100%">
                                                <option value="">Select Category</option>
                                                @foreach ($categoryList as $category)
                                                <option value="{{ $category->id }}"
                                                    {{ $category->id == $particulardatas->category_id ? 'selected' : '' }}>
                                                    {{ $category->category }}
                                                </option>
                                                @endforeach
                                            </select>
                                            <span class="text-danger category_error" style="font-size: 12px;"></span>
                                        </div>
                                    </div>

                                    <div class="col-md-4 mb-3">
                                        <div class="form-group form-input">
                                            <label class="form-label require">Sub Category</label>
                                            <select name="subcategory" id="subcategory"
                                                class="form-control select2" style="width: 100%">
                                                <option value="">Select Sub Category</option>
                                            </select>
                                            <span class="text-danger subcategory_error" style="font-size: 12px;"></span>
                                        </div>
                                    </div>

                                    <div class="col-md-4 mb-3">
                                        <div class="form-group form-input">
                                            <label class="form-label require">Sub Category Data</label>
                                            <select name="subcategorydata" id="subcategorydata"
                                                class="form-control select2" style="width: 100%">
                                                <option value="">Select Sub Category Data</option>
                                            </select>
                                            <span class="text-danger subcategorydata_error" style="font-size: 12px;"></span>
                                        </div>
                                    </div>

                                    <div class="col-md-4 mb-3">
                                        <div class="form-group form-input">
                                            <label class="form-label require">Country</label>
                                            <select name="country" id="country"
                                                class="form-control select2" style="width: 100%">
                                                <option value="">Select Country</option>
                                                @foreach ($countryList as $country)
                                                <option value="{{ $country->id }}"
                                                    {{ $country->id == $particulardatas->country_id ? 'selected' : '' }}>
                                                    {{ $country->country }}
                                                </option>
                                                @endforeach
                                            </select>
                                            <span class="text-danger country_error" style="font-size: 12px;"></span>
                                        </div>
                                    </div>

                                    <div class="col-md-4 mb-3">
                                        <div class="form-group form-input">
                                            <label class="form-label require">Location</label>
                                            <select name="location" id="location"
                                                class="form-control select2" style="width: 100%">
                                                <option value="">Select Location</option>
                                            </select>
                                            <span class="text-danger location_error" style="font-size: 12px;"></span>
                                        </div>
                                    </div>

                                    <div class="col-md-4 mb-3">
                                        <div class="form-group form-input">
                                            <label class="form-label require">Particular Name</label>
                                            <input type="text" name="particular" id="particular"
                                                class="form-control" placeholder="Enter Particular"
                                                value="{{ $particulardatas->particular }}">
                                            <span class="invalid-feedback" id="particular_error"></span>
                                        </div>
                                    </div>

                                    <div class="col-md-4 mb-3">
                                        <div class="form-group form-input">
                                            <label class="form-label require">UOM</label>
                                            <select name="uom" id="uom"
                                                class="form-control select2" style="width: 100%">
                                                <option value="">Select UOM</option>
                                                @foreach ($uomList as $uom)
                                                <option value="{{ $uom->id }}"
                                                    {{ $uom->id == $particulardatas->uom ? 'selected' : '' }}>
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
                                                class="form-control" placeholder="" value="{{ $particulardatas->mt_value }}">
                                            <span class="invalid-feedback" id="mt_value_error"></span>
                                        </div>
                                    </div>
                                    <div class="col-md-4 mb-3 mt-gj-field" style="display:none;">
                                        <div class="form-group form-input">
                                            <label class="form-label require">GJ Conversion Factor</label>
                                            <input type="Number" name="gj_value" id="gj_value"
                                                class="form-control" placeholder="" value="{{ $particulardatas->gj_value }}">
                                            <span class="invalid-feedback" id="gj_value_error"></span>
                                        </div>
                                    </div>
                                    <div class="col-md-4 mb-3 usd-field" style="display:none;">
                                        <div class="form-group form-input">
                                            <label class="form-label require">USD Conversion Factor</label>
                                            <input type="Number" name="usd_value" id="usd_value"
                                                class="form-control" placeholder="" value="{{ $particulardatas->usd_value }}">
                                            <span class="invalid-feedback" id="usd_value_error"></span>
                                        </div>
                                    </div>

                                    <div class="col-md-4 mb-3">
                                        <div class="form-group form-input">
                                            <label class="form-label require">Emission Factor (CO<sub>2</sub>)</label>
                                            <input type="number" name="ef_value" id="ef_value"
                                                class="form-control" placeholder="Enter Emission Factor (CO2)"
                                                value="{{ $particulardatas->ef_value }}" step="0.01">
                                            <span class="invalid-feedback" id="ef_value_error"></span>
                                        </div>
                                    </div>

                                    <div class="col-md-4 mb-3">
                                        <div class="form-group form-input">
                                            <label class="form-label require">Emission Factor (CH<sub>4</sub>)</label>
                                            <input type="number" name="ch_ef_value" id="ch_ef_value"
                                                class="form-control" placeholder="Enter Emission Factor (CH4)"
                                                value="{{ $particulardatas->ch_ef_value }}" step="0.01">
                                            <span class="invalid-feedback" id="ch_ef_value_error"></span>
                                        </div>
                                    </div>

                                    <div class="col-md-4 mb-3">
                                        <div class="form-group form-input">
                                            <label class="form-label require">Emission Factor (N<sub>2</sub>O)</label>
                                            <input type="number" name="n_ef_value" id="n_ef_value"
                                                class="form-control" placeholder="Enter Emission Factor (N2O)"
                                                value="{{ $particulardatas->n_ef_value }}" step="0.01">
                                            <span class="invalid-feedback" id="n_ef_value_error"></span>
                                        </div>
                                    </div>

                                    <div class="col-md-4 mb-3">
                                        <div class="form-group form-input">
                                            <label class="form-label require">Database Details</label>
                                            <input type="text" name="db_value" id="db_value"
                                                class="form-control" placeholder="Enter Database Details"
                                                value="{{ $particulardatas->db_value }}">
                                            <span class="invalid-feedback" id="db_value_error"></span>
                                        </div>
                                    </div>

                                    <div class="col-md-4 mb-3">
                                        <div class="form-group form-input">
                                            <label class="form-label require">Activity Details</label>
                                            <input type="text" name="activity_value" id="activity_value"
                                                class="form-control" placeholder="Enter Activity Details"
                                                value="{{ $particulardatas->activity_value }}">
                                            <span class="invalid-feedback" id="activity_value_error"></span>
                                        </div>
                                    </div>

                                    <div class="col-md-12 mb-3">
                                        <div class="form-group form-input">
                                            <label class="form-label require">Note</label>
                                            <textarea name="description" cols="40" rows="3" id="description"
                                                placeholder="Description" class="form-control" minlength="3">{{ $particulardatas->description }}</textarea>
                                            <span class="invalid-feedback" id="description_error"></span>
                                        </div>
                                    </div>
                                </div>
                                <input type="hidden" name="id" id="id" value="{{encryptId($particulardatas->id)}}">

                                <div class="row card-bottom d-flex">
                                    <div class="col-12 mt-2 mb-3 text-center">
                                        <hr>
                                        <input type="hidden" name="action_type" id="action_type" value="2">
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

    jQuery.validator.addMethod("noInitialSpaces", function(value, element) {
        return this.optional(element) || !/^\s{1,3}/.test(value);
    }, "First 3 characters should not be spaces");

    var selectedCategoryId, selectedSubcategoryId, selectedSubcategoryDataId, selectedCountryId, selectedLocationId;

    $(document).ready(function() {


        function toggleFields() {
            var uomValue = $('#uom').val();

            $('.mt-gj-field').hide();
            $('.usd-field').hide();

            // $('#mt_value').rules('remove', 'required');
            // $('#gj_value').rules('remove', 'required');
            // $('#usd_value').rules('remove', 'required');

            if (uomValue == '9') {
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

            } else if (uomValue == '5') {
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
        selectedCategoryId = "{{ $particulardatas->category_id }}";
        selectedSubcategoryId = "{{ $particulardatas->subcategory_id }}";
        selectedSubcategoryDataId = "{{ $particulardatas->subcategorydata_id }}";
        selectedCountryId = "{{ $particulardatas->country_id }}";
        selectedLocationId = "{{ $particulardatas->state_id }}";

        console.log("Selected Category ID: " + selectedCategoryId);
        console.log("Selected Subcategory ID: " + selectedSubcategoryId);
        console.log("Selected Subcategory Data ID: " + selectedSubcategoryDataId);
        console.log("Selected Country ID: " + selectedCountryId);
        console.log("Selected Location ID: " + selectedLocationId);

        if (selectedCategoryId) {
            loadSubCategories(selectedCategoryId);
        }

        if (selectedCountryId) {
            loadLocations(selectedCountryId);
        }

        $('#resetform').on('click', function(e) {
            e.preventDefault();
            location.reload();
        });

        $('#particularsedit').validate({
            rules: {
                category: {
                    required: true
                },
                subcategory: {
                    required: true
                },
                subcategorydata: {
                    required: true
                },
                country: {
                    required: true
                },
                location: {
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
                            id: function() {
                                return $('#id').val();
                            },


                            _token: "{{ csrf_token() }}"
                        }
                    }
                },
                uom: {
                    required: true
                },
                ef_value: {
                    required: true,
                    number: true,
                    min: 0
                },
                ch_ef_value: {
                    required: true,
                    number: true,
                    min: 0
                },
                n_ef_value: {
                    required: true,
                    number: true,
                    min: 0
                },
                db_value: {
                    required: true,
                    noInitialSpaces: true,
                    minlength: 2
                },
                activity_value: {
                    required: true,
                    noInitialSpaces: true,
                    minlength: 2
                },
                description: {
                    required: true,
                    noInitialSpaces: true,
                    minlength: 3
                }
            },
            messages: {
                category: {
                    required: "Category is required"
                },
                subcategory: {
                    required: "Sub Category is required"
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
                    required: "Emission Factor (CO2) is required",
                    number: "Please enter a valid number",
                    min: "Value cannot be negative"
                },
                ch_ef_value: {
                    required: "Emission Factor (CH4) is required",
                    number: "Please enter a valid number",
                    min: "Value cannot be negative"
                },
                n_ef_value: {
                    required: "Emission Factor (N2O) is required",
                    number: "Please enter a valid number",
                    min: "Value cannot be negative"
                },
                db_value: {
                    required: "Database details is required",
                    minlength: "Minimum 2 characters required"
                },
                activity_value: {
                    required: "Activity details is required",
                    minlength: "Minimum 2 characters required"
                },
                description: {
                    required: "Note is required",
                    minlength: "Minimum 3 characters required"
                }
            },
            errorElement: 'span',
            errorPlacement: function(error, element) {
                error.addClass('invalid-feedback');

                var errorSpanId = element.attr('id') + '_error';
                if ($('#' + errorSpanId).length) {
                    $('#' + errorSpanId).html(error.html()).show();
                } else if (element.closest('.form-input').length) {
                    element.closest('.form-input').append(error);
                } else {
                    error.insertAfter(element);
                }
            },
            highlight: function(element) {
                $(element).addClass('is-invalid');
                if ($(element).hasClass('select2-hidden-accessible')) {
                    $(element).next('.select2-container').find('.select2-selection').addClass('is-invalid');
                }
            },
            unhighlight: function(element) {
                $(element).removeClass('is-invalid');
                if ($(element).hasClass('select2-hidden-accessible')) {
                    $(element).next('.select2-container').find('.select2-selection').removeClass('is-invalid');
                }

                var errorSpanId = $(element).attr('id') + '_error';
                $('#' + errorSpanId).html('');
            },
            submitHandler: function(form) {
                if ($(form).valid()) {
                    form.submit();
                }
                return false;
            }
        });
    });

    function loadSubCategories(categoryId) {
        if (categoryId) {
            $.ajax({
                url: "{{ admin_url('carbon/ajax-list') }}/" + categoryId,
                type: 'GET',
                dataType: 'json',
                success: function(data) {
                    $('#subcategory').empty().append(
                        '<option value="">Select Sub Category</option>');

                    if (data.subcategoryList && data.subcategoryList.length > 0) {
                        $.each(data.subcategoryList, function(key, value) {
                            var selected = (selectedSubcategoryId && value.id == selectedSubcategoryId) ? 'selected' : '';
                            $('#subcategory').append('<option value="' + value.id + '" ' + selected + '>' +
                                value.subcategory + '</option>');
                        });
                    }

                    $('#subcategory').trigger('change');

                    if (selectedSubcategoryId) {
                        loadSubCategoryData(selectedSubcategoryId);
                    }
                },
                error: function(xhr) {
                    console.log('Error:', xhr);
                    alert('Error fetching subcategories. Please try again.');
                }
            });
        }
    }

    function loadSubCategoryData(subcategoryId) {
        if (subcategoryId) {
            $.ajax({
                url: "{{ admin_url('carbon/getsubcatdata') }}/" + subcategoryId,
                type: 'GET',
                dataType: 'json',
                success: function(data) {
                    $('#subcategorydata').empty().append(
                        '<option value="">Select Sub Category Data</option>');

                    if (data.subcategorydataList && data.subcategorydataList.length > 0) {
                        $.each(data.subcategorydataList, function(key, value) {
                            // Use global selectedSubcategoryDataId for comparison
                            var selected = (selectedSubcategoryDataId && value.id == selectedSubcategoryDataId) ? 'selected' : '';
                            $('#subcategorydata').append('<option value="' + value.id + '" ' + selected + '>' +
                                value.subcategorydata + '</option>');
                        });
                    }

                    $('#subcategorydata').trigger('change');
                },
                error: function(xhr) {
                    console.log('Error:', xhr);
                    alert('Error fetching subcategory data. Please try again.');
                }
            });
        } else {
            $('#subcategorydata').empty().append('<option value="">Select Sub Category Data</option>');
        }
    }

    function loadLocations(countryId) {
        if (countryId) {
            $.ajax({
                url: "{{ admin_url('carbon/getstatelocation') }}/" + countryId,
                type: 'GET',
                dataType: 'json',
                success: function(data) {
                    $('#location').empty().append(
                        '<option value="">Select Location</option>');

                    if (data.countryList && data.countryList.length > 0) {
                        $.each(data.countryList, function(key, value) {
                            var selected = (selectedLocationId && value.id == selectedLocationId) ? 'selected' : '';
                            $('#location').append('<option value="' + value.id + '" ' + selected + '>' +
                                value.location + '</option>');
                        });
                    }

                    $('#location').trigger('change');
                },
                error: function(xhr) {
                    console.log('Error:', xhr);
                    alert('Error fetching locations. Please try again.');
                }
            });
        } else {
            $('#location').empty().append('<option value="">Select Location</option>');
        }
    }

    $(document).on('change', '#category', function() {
        var categoryId = $(this).val();
        $('#subcategory').empty().append('<option value="">Select Sub Category</option>');
        $('#subcategorydata').empty().append('<option value="">Select Sub Category Data</option>');
        if (categoryId) {
            loadSubCategories(categoryId);
        }
    });

    $(document).on('change', '#subcategory', function() {
        var subcategoryId = $(this).val();
        if (subcategoryId) {
            loadSubCategoryData(subcategoryId);
        } else {
            $('#subcategorydata').empty().append('<option value="">Select Sub Category Data</option>');
        }
    });

    $(document).on('change', '#country', function() {
        var countryId = $(this).val();
        if (countryId) {
            loadLocations(countryId);
        } else {
            $('#location').empty().append('<option value="">Select Location</option>');
        }
    });
</script>
@endpush