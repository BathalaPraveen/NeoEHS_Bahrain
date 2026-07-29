@extends('admin.layouts.layout')
@section('title', __('carbon.usage_add'))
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
                            <li class="breadcrumb-item" aria-current="page">{{ __('carbon.carbon_emission') }}</li>
                            <li class="breadcrumb-item active" aria-current="page"><a
                                    href="{{ admin_url('carbon/usage/list') }}">{{ __('carbon.usage_list') }}</a></li>
                            <li class="breadcrumb-item active" aria-current="page">{{ __('carbon.usage_add') }}</li>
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
                                            <h5 class="card-title">{{ __('carbon.usage_add') }}</h5>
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
                                                style="color:white; font-size:18px;"
                                                id="card-header-box">{{ __('carbon.basic_details') }}</label>
                                            <div class="col-md-4">
                                                <div class="form-group form-input">
                                                    <label class="form-label">{{ __('carbon.reported_by') }}</label>
                                                    <input type="text" readonly name="DES_NAME" id='DES_NAME'
                                                        class="form-control" value="{{ $username }}">
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-group form-input">
                                                    <label class="form-label">{{ __('carbon.reported_date_time') }}</label>
                                                    <input type="text" readonly name="reported_date" id='reported_date'
                                                        class="form-control"
                                                        value="{{ Displaydatetimeformat($currentDateTime) }}">
                                                </div>
                                                <input type="hidden"name='reported_id' value='{{ $user_id }}'>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-group form-input">
                                                    <label class="form-label require">{{ __('carbon.month') }}</label>
                                                    <input type="text" name="monthPicker" id="monthPicker"
                                                        class="form-control" placeholder="{{ __('carbon.select_month') }}"
                                                        readonly>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div>
                                        <div class="row g-3 border rounded m-2 p-2 pb-4">
                                            <label for="" class="fw-bold p-2 bg-primary"
                                                style="color:white; font-size:18px;"
                                                id="card-header-box">{{ __('carbon.usage_details') }}</label>
                                            <div class="col-md-4 mb-3">
                                                <div class="form-group form-input">
                                                    <label class="form-label require">{{ __('carbon.category') }}</label>
                                                    <select name="category" id="category" class="form-control select2"
                                                        style="width: 100%">
                                                        <option value="">{{ __('carbon.select_category') }}
                                                        </option>
                                                        @foreach ($categoryList as $category)
                                                            <option value="{{ $category->id }}">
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
                                                        class="form-label require">{{ __('carbon.subcategory') }}</label>
                                                    <select name="subcategory" id="subcategory" class="form-control select2"
                                                        style="width: 100%">
                                                        <option value="">{{ __('carbon.select_sub_category') }}
                                                        </option>
                                                    </select>
                                                    <span class="text-danger subcategory_error"
                                                        style="font-size: 12px;"></span>
                                                </div>
                                            </div>
                                            <div class="col-md-4 mb-3">
                                                <div class="form-group form-input">
                                                    <label
                                                        class="form-label require">{{ __('carbon.subcategory_data') }}</label>
                                                    <select name="subcategorydata" id="subcategorydata"
                                                        class="form-control select2" style="width: 100%">
                                                        <option value="">{{ __('carbon.select_sub_category_data') }}
                                                        </option>
                                                    </select>
                                                    <span class="text-danger subcategorydata_error"
                                                        style="font-size: 12px;"></span>
                                                </div>
                                            </div>
                                            <div class="col-md-4 mb-2">
                                                <div class="form-group form-input">
                                                    <label class="form-label require">{{ __('carbon.country') }}</label>
                                                    <select name="country" id="country" class="form-control select2"
                                                        style="width: 100%">
                                                        <option value="">{{ __('carbon.select_country') }}</option>
                                                        @foreach ($country as $cou)
                                                            <option value="{{ encryptId($cou->id) }}">
                                                                {{ $cou->country }}</option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-md-4 mb-2">
                                                <div class="form-group form-input">
                                                    <label
                                                        class="form-label require">{{ __('carbon.location_name') }}</label>
                                                    <select name="carbon_location" id="carbon_location"
                                                        class="form-control select2" style="width: 100%">
                                                        <option value="">{{ __('carbon.select_location') }}</option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-md-4 mb-2">
                                                <div class="form-group form-input">
                                                    <label
                                                        class="form-label require">{{ __('carbon.particular_name') }}</label>
                                                    <select name="carbon_particular" id="carbon_particular"
                                                        class="form-control select2" style="width: 100%">
                                                        <option value="">{{ __('carbon.select_particular') }}
                                                        </option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="row g-3" id="dynamicFields" style="display:none;">
                                                <input type="hidden" id="uom" name="uom">
                                                <!-- UOM -->
                                                <div class="col-md-4">
                                                    <label class="form-label">{{ __('carbon.uom') }}</label>
                                                    <input type="text" id="uom_display" name="uom_display"
                                                        class="form-control" readonly>
                                                </div>
                                                <!-- MT -->
                                                <div class="col-md-4" id="mtField" style="display:none;">
                                                    <label class="form-label">{{ __('carbon.mt_conversion') }}</label>
                                                    <input type="text" id="mt_value" name="mt_value"
                                                        class="form-control" readonly>
                                                </div>
                                                <!-- GJ -->
                                                <div class="col-md-4" id="gjField" style="display:none;">
                                                    <label class="form-label">{{ __('carbon.gj_conversion') }}</label>
                                                    <input type="text" id="gj_value"name="gj_value"
                                                        class="form-control" readonly>
                                                </div>
                                                <!-- USD -->
                                                <div class="col-md-4" id="usdField" style="display:none;">
                                                    <label class="form-label">{{ __('carbon.usd_conversion') }}</label>
                                                    <input type="text" id="usd_value"name="usd_value"
                                                        class="form-control" readonly>
                                                </div>
                                                <!-- EF CO2 -->
                                                <div class="col-md-4">
                                                    <label
                                                        class="form-label">{{ __('carbon.emission_factor_co2') }}</label>
                                                    <input type="text" id="ef_value"name="ef_value"
                                                        class="form-control" readonly>
                                                </div>
                                                <!-- EF CH4 -->
                                                <div class="col-md-4">
                                                    <label
                                                        class="form-label">{{ __('carbon.emission_factor_ch4') }}</label>
                                                    <input type="text" id="ch_ef_value"name="ch_ef_value"
                                                        class="form-control" readonly>
                                                </div>
                                                <!-- EF N2O -->
                                                <div class="col-md-4">
                                                    <label
                                                        class="form-label">{{ __('carbon.emission_factor_n2o') }}</label>
                                                    <input type="text" id="n_ef_value"name="n_ef_value"
                                                        class="form-control" readonly>
                                                </div>
                                                <!-- Database -->
                                                <div class="col-md-6">
                                                    <label class="form-label">{{ __('carbon.database_details') }}</label>
                                                    <input type="text" id="db_value"name="db_value"
                                                        class="form-control" readonly>
                                                </div>
                                                <!-- Activity -->
                                                <div class="col-md-6">
                                                    <label class="form-label">{{ __('carbon.activity_details') }}</label>
                                                    <input type="text" id="activity_value"name="activity_value"
                                                        class="form-control" readonly>
                                                </div>
                                                <!-- Note -->
                                                <div class="col-md-12">
                                                    <label class="form-label">{{ __('common.note') }}</label>
                                                    <textarea id="description"name="description" class="form-control" rows="3" readonly></textarea>
                                                </div>
                                                <div class="col-md-4">
                                                    <label
                                                        class="form-label require">{{ __('carbon.usage_quantity') }}</label>
                                                    <input type="number" step="any" id="usage_qty" name="usage_qty"
                                                        class="form-control">
                                                </div>
                                                <div class="col-md-4">
                                                    <label id="co2_label">tCO₂ / GJ</label>
                                                    <input type="text" id="co2_result"name="co2_result"
                                                        class="form-control" readonly>
                                                </div>
                                                <div class="col-md-4" id="ch4_block">
                                                    <label>{{ __('carbon.ch4') }}</label>
                                                    <input type="text" id="ch4_result" name="ch4_result"
                                                        class="form-control" readonly>
                                                </div>
                                                <div class="col-md-4" id="n2o_block">
                                                    <label>{{ __('carbon.n2o') }}</label>
                                                    <input type="text" id="n2o_result" name="n2o_result"
                                                        class="form-control" readonly>
                                                </div>
                                                <div class="col-md-4">
                                                    <label>{{ __('carbon.total_emission') }}</label>
                                                    <input type="text" id="total_emission"name="total_emission"
                                                        class="form-control" readonly>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row card-bottom d-flex">
                                            <div class="col-12 mt-2 mb-3 text-center">
                                                <hr>
                                                <input type="hidden" name="action_type" id="action_type"
                                                    value="1">
                                                <x-button-submit></x-button-submit>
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
            const today = new Date();
            $('#monthPicker').datepicker({
                format: "MM yyyy",
                viewMode: "months",
                minViewMode: "months",
                endDate: today,
                autoclose: true
            });
        });
        $(document).on('input', '#usage_qty', function() {
            let val = $(this).val();
            if (val.includes('-')) {
                $(this).val(val.replace('-', ''));
            }
            if (parseFloat(val) < 0) {
                $(this).val('');
            }
            calculateEmission();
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
                        alert('{{ __('carbon.error_fetching_subcategories') }}');
                    }
                });
            } else {
                $('#subcategory').empty().append(
                    '<option value="">{{ __('carbon.select_sub_category') }}</option>');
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
                            '<option value="">{{ __('carbon.select_sub_category_data') }}</option>'
                            );
                        $.each(data.subcategorydataList, function(key, value) {
                            $('#subcategorydata').append('<option value="' + value.id + '">' +
                                value
                                .subcategorydata + '</option>');
                        });
                        $('#subcategorydata').trigger('change');
                    },
                    error: function(xhr) {
                        alert('{{ __('carbon.error_fetching_subcategories') }}');
                    }
                });
            } else {
                $('#subcategorydata').empty().append(
                    '<option value="">{{ __('carbon.select_sub_category_data') }}</option>');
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
                        $('#carbon_location').empty().append(
                            '<option value="">{{ __('carbon.select_location') }}</option>');
                        $.each(data, function(key, value) {
                            $('#carbon_location').append('<option value="' + value.id + '">' +
                                value
                                .name + '</option>');
                        });
                        $('#carbon_location').trigger('change.');
                    },
                    error: function(xhr) {
                        alert('{{ __('carbon.error_fetching_locations') }}');
                    }
                });
            } else {
                $('#carbon_location').empty().append(
                    '<option value="">{{ __('carbon.select_location') }}</option>');
                $('#carbon_location').trigger('change.');
            }
        });

        function loadParticulars() {
            var carbonlocationId = $('#carbon_location').val();
            var subcategorydataId = $('#subcategorydata').val();
            if (carbonlocationId && subcategorydataId) {
                $.ajax({
                    url: "{{ admin_url('carbon/location/getparticulardata') }}/" +
                        carbonlocationId + "/" + subcategorydataId,
                    type: 'GET',
                    dataType: 'json',
                    success: function(data) {
                        $('#carbon_particular').empty().append(
                            '<option value="">{{ __('carbon.select_particular') }}</option>'
                        );
                        $.each(data.carbon_particularList, function(key, value) {
                            $('#carbon_particular').append(
                                '<option value="' + value.id + '">' + value.particular + '</option>'
                            );
                        });
                    }
                });
            } else {
                // Clear if not both selected
                $('#carbon_particular').empty().append(
                    '<option value="">{{ __('carbon.select_particular') }}</option>'
                );
            }
        }
        $(document).on('change', '#carbon_location', function() {
            loadParticulars();
        });
        $(document).on('change', '#subcategorydata', function() {
            loadParticulars();
        });
        $(document).on('change', '#carbon_particular', function() {
            var particularId = $(this).val();
            if (particularId) {
                $.ajax({
                    url: "{{ admin_url('carbon/getparticulardetails') }}/" + particularId,
                    type: 'GET',
                    success: function(res) {
                        let data = res.data;
                        $('#dynamicFields').show();
                        $('#uom').val(data.uom_id);
                        $('#uom_display').val(data.uom_name);
                        $('#ef_value').val(data.ef_value);
                        $('#ch_ef_value').val(data.ch_ef_value);
                        $('#n_ef_value').val(data.n_ef_value);
                        $('#db_value').val(data.db_value);
                        $('#activity_value').val(data.activity_value);
                        $('#description').val(data.description);
                        $('#usdField, #mtField, #gjField').hide();
                        if (data.uom_name == 'INR') {
                            $('#usdField').show();
                            $('#usd_value').val(data.usd_value);
                        }
                        if (data.uom_name == 'KL') {
                            $('#mtField, #gjField').show();
                            $('#mt_value').val(data.mt_value);
                            $('#gj_value').val(data.gj_value);
                        }
                        // 🔥🔥🔥 MOST IMPORTANT FIX
                        setTimeout(() => {
                            calculateEmission();
                        }, 200);
                    }
                });
            } else {
                $('#dynamicFields').hide();
            }
        });
        $(document).on('change', '#carbon_particular', function() {
            setTimeout(() => {
                calculateEmission(); // updates label also
            }, 300);
        });

        function calculateEmission() {
            let qty = parseFloat($('#usage_qty').val()) || 0;
            let ef_co2 = parseFloat($('#ef_value').val()) || 0;
            let ef_ch4 = parseFloat($('#ch_ef_value').val()) || 0;
            let ef_n2o = parseFloat($('#n_ef_value').val()) || 0;
            let mt = parseFloat($('#mt_value').val()) || 0;
            let gj = parseFloat($('#gj_value').val()) || 0;
            let usd = parseFloat($('#usd_value').val()) || 0;
            // 🔥 IMPORTANT FIX
            let uom = ($('#uom_display').val() || '').toUpperCase().trim();
            console.log("UOM:", uom); // DEBUG
            let co2 = 0,
                ch4 = 0,
                n2o = 0;
            // ================= LABEL FIX =================
            let labelMap = {
                KL: "tCO₂ / GJ",
                INR: "tCO₂ / INR",
                KWH: "tCO₂ / kWh",
                KG: "tCO₂ / KG",
                KM: "tCO₂ / KM",
                MT: "tCO₂ / MT"
            };
            $('#co2_label').text(labelMap[uom] || "tCO₂");
            // ============================================
            // ================= CALCULATION =================
            if (uom === 'KL') {
                co2 = mt * gj * ef_co2 * qty;
                ch4 = mt * gj * ef_ch4 * qty;
                n2o = mt * gj * ef_n2o * qty;
                // 🔥 ALWAYS RESET FIRST
                $('#ch4_block').hide();
                $('#n2o_block').hide();
                if (uom === 'KL') {
                    $('#ch4_block').show();
                    $('#n2o_block').show();
                }
            } else if (uom === 'INR') {
                co2 = usd * ef_co2 * qty;
                ch4 = 0;
                n2o = 0;
                // 🔥 ALWAYS RESET FIRST
                $('#ch4_block').hide();
                $('#n2o_block').hide();
                if (uom === 'KL') {
                    $('#ch4_block').show();
                    $('#n2o_block').show();
                }
            } else if (uom === 'KWH') {
                co2 = (ef_co2 * qty) / 1000;
                ch4 = 0;
                n2o = 0;
                // 🔥 ALWAYS RESET FIRST
                $('#ch4_block').hide();
                $('#n2o_block').hide();
                if (uom === 'KL') {
                    $('#ch4_block').show();
                    $('#n2o_block').show();
                }
            } else {
                co2 = ef_co2 * qty;
                ch4 = 0;
                n2o = 0;
                // KL → show all
                // 🔥 ALWAYS RESET FIRST
                $('#ch4_block').hide();
                $('#n2o_block').hide();
                if (uom === 'KL') {
                    $('#ch4_block').show();
                    $('#n2o_block').show();
                }
            }
            let total = co2 + ch4 + n2o;
            $('#co2_result').val(co2.toFixed(4));
            $('#ch4_result').val(ch4.toFixed(6));
            $('#n2o_result').val(n2o.toFixed(6));
            $('#total_emission').val(total.toFixed(4));
        }
        // When quantity changes
        $(document).on('input', '#usage_qty', function() {
            calculateEmission();
        });
        // When particular changes (recalculate)
        $(document).on('change', '#carbon_particular', function() {
            setTimeout(() => calculateEmission(), 300);
        });
        $(document).ready(function() {
            $('#usageadd').validate({
                rules: {
                    monthPicker: {
                        required: true
                    },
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
                    carbon_location: {
                        required: true
                    },
                    carbon_particular: {
                        required: true
                    },
                    usage_qty: {
                        required: true,
                        number: true,
                        min: 0 // 🔥 prevents negative
                    }
                },
                messages: {
                    monthPicker: {
                        required: "{{ __('carbon.month_required') }}"
                    },
                    category: {
                        required: "{{ __('carbon.category_required') }}"
                    },
                    subcategory: {
                        required: "{{ __('carbon.subcategory_required') }}"
                    },
                    subcategorydata: {
                        required: "{{ __('carbon.subcategory_data_required') }}"
                    },
                    country: {
                        required: "{{ __('carbon.country_required') }}"
                    },
                    carbon_location: {
                        required: "{{ __('carbon.location_required') }}"
                    },
                    carbon_particular: {
                        required: "{{ __('carbon.particular_required') }}"
                    },
                    usage_qty: {
                        required: "{{ __('carbon.usage_quantity_required') }}",
                        number: "{{ __('carbon.enter_valid_number') }}",
                        min: "{{ __('carbon.negative_values_not_allowed') }}"
                    }
                },
                errorElement: 'span',
                errorPlacement: function(error, element) {
                    error.addClass('invalid-feedback');
                    if (element.hasClass("select2")) {
                        error.insertAfter(element.next('.select2'));
                    } else if (element.closest('.form-input').length) {
                        element.closest('.form-input').append(error);
                    } else {
                        error.insertAfter(element);
                    }
                },
                highlight: function(element) {
                    $(element).addClass('is-invalid');
                    if ($(element).hasClass('select2')) {
                        $(element).next('.select2')
                            .find('.select2-selection')
                            .addClass('is-invalid');
                    }
                },
                unhighlight: function(element) {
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
