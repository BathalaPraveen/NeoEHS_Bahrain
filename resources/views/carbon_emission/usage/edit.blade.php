@extends('admin.layouts.layout')
@section('title', __('carbon.usage_edit'))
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
                            <li class="breadcrumb-item active" aria-current="page">{{ __('carbon.usage_edit') }}</li>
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
                                            <h5 class="card-title">{{ __('carbon.usage_edit') }}</h5>
                                        </div>
                                        <div class="ms-auto">
                                            <x-button-back href="{{ admin_url('carbon/usage/list') }}"></x-button-back>
                                        </div>
                                    </div>
                                </div>
                                <hr />
                                <form id="usageadd" novalidate method="POST"
                                    action="{{ admin_url('carbon/usage/update') }}" autocomplete="off"
                                    enctype="multipart/form-data" novalidate>
                                    @csrf
                                    <div>
                                        <div class="row g-3 border rounded m-2 p-2 pb-4">
                                            <label for="" class="fw-bold p-2 bg-primary"
                                                style="color:white; font-size:18px;"
                                                id="card-header-box">{{ __('carbon.basic_details') }}</label>
                                            <input type="hidden"name='id' value='{{ $carbonusagedatas->id }}'>
                                            <div class="col-md-4">
                                                <div class="form-group form-input">
                                                    <label class="form-label">{{ __('carbon.reported_by') }}</label>
                                                    <input type="text" readonly name="reported_byname"
                                                        id='reported_byname' class="form-control"
                                                        value="{{ getUsername($carbonusagedatas->reported) }}">
                                                </div>
                                            </div>
                                            <input type="hidden" name="reported_by" id='reported_by' class="form-control"
                                                value="{{ $username }}">
                                            <input type="hidden" name="reported_datetime" id='reported_datetime'
                                                class="form-control" value="{{ Displaydatetimeformat($currentDateTime) }}">
                                            <div class="col-md-4">
                                                <div class="form-group form-input">
                                                    <label class="form-label">{{ __('carbon.reported_date_time') }}</label>
                                                    <input type="text" readonly name="reported_date" id='reported_date'
                                                        class="form-control"
                                                        value="{{ Displaydatetimeformat($carbonusagedatas->date) }}">
                                                </div>
                                                <input type="hidden"name='reported_id' value='{{ $user_id }}'>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-group form-input">
                                                    <label class="form-label require">{{ __('carbon.month') }}</label>
                                                    <input type="text" name="monthPicker" id="monthPicker"
                                                        class="form-control" value="{{ $carbonusagedatas->month }}"
                                                        placeholder="{{ __('carbon.select_month') }}">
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
                                                            <option value="{{ encryptId($category->id) }}"
                                                                {{ encryptId($category->id) == encryptId($carbonusagedatas->category_id) ? 'selected' : '' }}>
                                                                {{ $category->category }}</option>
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
                                                            <option value="{{ encryptId($cou->id) }}"
                                                                {{ encryptId($cou->id) == encryptId($carbonusagedatas->country_id) ? 'selected' : '' }}>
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
                                                        class="form-control"
                                                        value="{{ $carbonusagedatas->usage_number }}">
                                                </div>
                                                <div class="col-md-4">
                                                    <label id="co2_label">tCO₂ / GJ</label>
                                                    <input type="text" id="co2_result"name="co2_result"
                                                        class="form-control" readonly
                                                        value="{{ $carbonusagedatas->co2_result }}">
                                                </div>
                                                <div class="col-md-4" id="ch4_block">
                                                    <label>{{ __('carbon.ch4') }}</label>
                                                    <input type="text" id="ch4_result"name="ch4_result"
                                                        class="form-control" readonly
                                                        value="{{ $carbonusagedatas->ch4_result }}">
                                                </div>
                                                <div class="col-md-4" id="n2o_block">
                                                    <label>{{ __('carbon.n2o') }}</label>
                                                    <input type="text" id="n2o_result"name="n2o_result"
                                                        class="form-control" readonly
                                                        value="{{ $carbonusagedatas->n2o_result }}">
                                                </div>
                                                <div class="col-md-4">
                                                    <label>{{ __('carbon.total_emission') }}</label>
                                                    <input type="text" id="total_emission"name="total_emission"
                                                        class="form-control" readonly
                                                        value="{{ $carbonusagedatas->overall_result }}">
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
    <script type="text/javascript">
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
            // remove minus symbol
            if (val.includes('-')) {
                $(this).val(val.replace('-', ''));
            }
            // prevent negative numbers
            if (parseFloat(val) < 0) {
                $(this).val('');
            }
            calculateEmission();
        });
        $(document).ready(function() {
            // ================= INIT =================
            let categoryId = $('#category').val();
            let subCategoryId = "{{ $carbonusagedatas->subcategory_id }}";
            let subCategoryDataId = "{{ $carbonusagedatas->subcategorydata_id }}";
            let countryId = "{{ $carbonusagedatas->country_id }}";
            let locationId = "{{ $carbonusagedatas->state_id }}";
            let particularId = "{{ $carbonusagedatas->particular }}";
            // ================= FUNCTIONS =================
            function loadSubCategory(categoryId, selectedId = '', callback = null) {
                $.get("{{ admin_url('carbon/ajax-list') }}/" + categoryId, function(res) {
                    $('#subcategory').html(
                        '<option value="">{{ __('carbon.select_sub_category') }}</option>');
                    $.each(res.subcategoryList, function(k, v) {
                        let sel = (v.id == selectedId) ? 'selected' : '';
                        $('#subcategory').append(
                            `<option value="${v.id}" ${sel}>${v.subcategory}</option>`);
                    });
                    if (callback) callback();
                });
            }
            function loadSubCategoryData(id, selectedId = '', callback = null) {
                $.get("{{ admin_url('carbon/getsubcatdata') }}/" + id, function(res) {
                    $('#subcategorydata').html(
                        '<option value="">{{ __('carbon.select_sub_category_data') }}</option>');
                    $.each(res.subcategorydataList, function(k, v) {
                        let sel = (v.id == selectedId) ? 'selected' : '';
                        $('#subcategorydata').append(
                            `<option value="${v.id}" ${sel}>${v.subcategorydata}</option>`);
                    });
                    if (callback) callback();
                });
            }
            function loadLocation(countryId, selectedId = '', callback = null) {
                $.get("{{ admin_url('carbon/location/ajax-list') }}/" + countryId + "/0", function(res) {
                    $('#carbon_location').html(
                        '<option value="">{{ __('carbon.select_location') }}</option>');
                    $.each(res, function(k, v) {
                        let sel = (v.id == selectedId) ? 'selected' : '';
                        $('#carbon_location').append(
                            `<option value="${v.id}" ${sel}>${v.name}</option>`);
                    });
                    if (callback) callback();
                });
            }
            function loadParticulars(selectedId = '') {
                let loc = $('#carbon_location').val();
                let subdata = $('#subcategorydata').val();
                if (loc && subdata) {
                    $.get("{{ admin_url('carbon/location/getparticulardata') }}/" + loc + "/" + subdata, function(
                        res) {
                        $('#carbon_particular').html(
                            '<option value="">{{ __('carbon.select_particular') }}</option>');
                        $.each(res.carbon_particularList, function(k, v) {
                            let sel = (v.id == selectedId) ? 'selected' : '';
                            $('#carbon_particular').append(
                                `<option value="${v.id}" ${sel}>${v.particular}</option>`);
                        });
                        $('#carbon_particular').trigger('change');
                    });
                }
            }
            // ================= EDIT AUTO LOAD =================
            if (categoryId) {
                loadSubCategory(categoryId, subCategoryId, function() {
                    loadSubCategoryData(subCategoryId, subCategoryDataId, function() {
                        loadLocation(countryId, locationId, function() {
                            setTimeout(function() {
                                loadParticulars(particularId);
                                setTimeout(function() {
                                    $('#dynamicFields').show();
                                    $('#usage_qty').val(
                                        "{{ $carbonusagedatas->usage_number }}"
                                    );
                                    $('#ef_value').val(
                                        "{{ $carbonusagedatas->ef_value }}"
                                    );
                                    $('#ch_ef_value').val(
                                        "{{ $carbonusagedatas->ch_ef_value }}"
                                    );
                                    $('#n_ef_value').val(
                                        "{{ $carbonusagedatas->n_ef_value }}"
                                    );
                                    $('#mt_value').val(
                                        "{{ $carbonusagedatas->mt_value }}"
                                    );
                                    $('#gj_value').val(
                                        "{{ $carbonusagedatas->gj_value }}"
                                    );
                                    $('#usd_value').val(
                                        "{{ $carbonusagedatas->usd_value }}"
                                    );
                                    $('#db_value').val(
                                        `{{ $carbonusagedatas->db_value }}`
                                    );
                                    $('#activity_value').val(
                                        `{{ $carbonusagedatas->activity_value }}`
                                    );
                                    $('#description').val(
                                        `{{ $carbonusagedatas->description }}`
                                    );
                                    $('#co2_result').val(
                                        "{{ $carbonusagedatas->co2_result }}"
                                    );
                                    $('#ch4_result').val(
                                        "{{ $carbonusagedatas->ch4_result }}"
                                    );
                                    $('#n2o_result').val(
                                        "{{ $carbonusagedatas->n2o_result }}"
                                    );
                                    $('#total_emission').val(
                                        "{{ $carbonusagedatas->overall_result }}"
                                    );
                                    calculateEmission();
                                }, 400);
                            }, 300);
                        });
                    });
                });
            }
            function resetAllFields() {
                // ONLY CATEGORY RELATED
                $('#subcategory').html('<option value="">{{ __('carbon.select_sub_category') }}</option>');
                $('#subcategorydata').html(
                '<option value="">{{ __('carbon.select_sub_category_data') }}</option>');
                $('#carbon_particular').html('<option value="">{{ __('carbon.select_particular') }}</option>');
                // ❌ DO NOT RESET LOCATION HERE
                // ❌ DO NOT RESET COUNTRY
                $('#dynamicFields').hide();
                // Clear calculation fields
                $('#usage_qty').val('');
                $('#uom_display').val('');
                $('#ef_value').val('');
                $('#ch_ef_value').val('');
                $('#n_ef_value').val('');
                $('#mt_value').val('');
                $('#gj_value').val('');
                $('#usd_value').val('');
                $('#db_value').val('');
                $('#activity_value').val('');
                $('#description').val('');
                $('#co2_result').val('');
                $('#ch4_result').val('');
                $('#n2o_result').val('');
                $('#total_emission').val('');
            }
            // ================= EVENTS =================
            $('#category').change(function() {
                let categoryId = $(this).val();
                if (!categoryId) {
                    // 🔥 If cleared → reset everything
                    resetAllFields();
                    return;
                }
                // 🔥 Else load normally
                loadSubCategory(categoryId);
            });
            $('#subcategory').change(function() {
                let subId = $(this).val();
                // Always reset dependent fields
                $('#subcategorydata').html(
                    '<option value="">{{ __('carbon.select_sub_category_data') }}</option>');
                $('#carbon_particular').html(
                    '<option value="">{{ __('carbon.select_particular') }}</option>');
                $('#dynamicFields').hide();
                if (!subId) {
                    // ❌ If subcategory cleared → stop here
                    return;
                }
                // ✅ Load new subcategory data
                loadSubCategoryData(subId);
            });
            $('#subcategorydata').change(function() {
                let subDataId = $(this).val();
                $('#carbon_particular').html(
                    '<option value="">{{ __('carbon.select_particular') }}</option>');
                $('#dynamicFields').hide();
                if (!subDataId) {
                    return;
                }
                loadParticulars();
            });
            $('#country').change(function() {
                let countryId = $(this).val();
                // Always reset location + particular
                $('#carbon_location').html('<option value="">{{ __('carbon.select_location') }}</option>');
                $('#carbon_particular').html(
                    '<option value="">{{ __('carbon.select_particular') }}</option>');
                $('#dynamicFields').hide();
                if (!countryId) {
                    // ❌ If country removed → keep location empty
                    return;
                }
                // ✅ Load new location
                loadLocation(countryId);
            });
            $('#carbon_location').change(function() {
                $('#carbon_particular').html(
                    '<option value="">{{ __('carbon.select_particular') }}</option>');
                $('#dynamicFields').hide();
                loadParticulars();
            });
            $('#carbon_particular').change(function() {
                let id = $(this).val();
                if (id) {
                    $.get("{{ admin_url('carbon/getparticulardetails') }}/" + id, function(res) {
                        let d = res.data;
                        $('#dynamicFields').show();
                        $('#uom').val(d.uom_id);
                        $('#uom_display').val(d.uom_name);
                        $('#ef_value').val(d.ef_value);
                        $('#ch_ef_value').val(d.ch_ef_value);
                        $('#n_ef_value').val(d.n_ef_value);
                        $('#db_value').val(d.db_value);
                        $('#activity_value').val(d.activity_value);
                        $('#description').val(d.description);
                        $('#usdField, #mtField, #gjField').hide();
                        if (d.uom_name == 'INR') {
                            $('#usdField').show();
                            $('#usd_value').val(d.usd_value);
                        }
                        if (d.uom_name == 'KL') {
                            $('#mtField, #gjField').show();
                            $('#mt_value').val(d.mt_value);
                            $('#gj_value').val(d.gj_value);
                        }
                        calculateEmission();
                    });
                }
            });
        });
        // ================= CALCULATION =================
        function calculateEmission() {
            let qty = parseFloat($('#usage_qty').val()) || 0;
            let ef_co2 = parseFloat($('#ef_value').val()) || 0;
            let ef_ch4 = parseFloat($('#ch_ef_value').val()) || 0;
            let ef_n2o = parseFloat($('#n_ef_value').val()) || 0;
            let mt = parseFloat($('#mt_value').val()) || 0;
            let gj = parseFloat($('#gj_value').val()) || 0;
            let usd = parseFloat($('#usd_value').val()) || 0;
            // 🔥 normalize
            let uom = ($('#uom_display').val() || '').toUpperCase().trim();
            let co2 = 0,
                ch4 = 0,
                n2o = 0;
            // ================= CORRECT LOGIC =================
            if (uom === 'KL') {
                co2 = mt * gj * ef_co2 * qty;
                ch4 = mt * gj * ef_ch4 * qty;
                n2o = mt * gj * ef_n2o * qty;
            } else if (uom === 'INR') {
                co2 = usd * ef_co2 * qty;
                ch4 = 0;
                n2o = 0;
            } else if (uom === 'KWH') {
                co2 = (ef_co2 * qty) / 1000;
                ch4 = 0;
                n2o = 0;
            } else {
                co2 = ef_co2 * qty;
                ch4 = 0;
                n2o = 0;
            }
            // ================= SHOW / HIDE =================
            if (uom === 'KL') {
                $('#ch4_result').closest('.col-md-4').show();
                $('#n2o_result').closest('.col-md-4').show();
            } else {
                $('#ch4_result').closest('.col-md-4').hide();
                $('#n2o_result').closest('.col-md-4').hide();
            }
            // ================= LABEL =================
            let labelMap = {
                KL: "tCO₂ / GJ",
                INR: "tCO₂ / INR",
                KWH: "tCO₂ / kWh",
                KG: "tCO₂ / KG",
                KM: "tCO₂ / KM",
                MT: "tCO₂ / MT"
            };
            $('#co2_label').text(labelMap[uom] || "tCO₂");
            let total = co2 + ch4 + n2o;
            $('#co2_result').val(co2.toFixed(4));
            $('#ch4_result').val(ch4.toFixed(6));
            $('#n2o_result').val(n2o.toFixed(6));
            $('#total_emission').val(total.toFixed(4));
        }
        // ✅ Recalculate when user types quantity
        $(document).on('input keyup change', '#usage_qty', function() {
            calculateEmission();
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
                        min: 0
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
                },
                submitHandler: function(form) {
                    form.submit(); // allow proper submit
                }
            });
        });
    </script>
@endpush
