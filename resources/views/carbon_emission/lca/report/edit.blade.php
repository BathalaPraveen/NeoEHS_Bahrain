@extends('admin.layouts.layout')
@section('title', __('carbon.lca_report_edit'))
@section('pageurl', admin_url('carbon/lca/report/list'))
@section('content')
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
                            <li class="breadcrumb-item" aria-current="page">{{ __('carbon.lca') }}</li>
                            <li class="breadcrumb-item" aria-current="page">{{ __('carbon.lca_report') }}</li>
                            <li class="breadcrumb-item active" aria-current="page">{{ __('carbon.lca_report_edit') }}</li>
                        </ol>
                    </nav>
                </div>
            </div>
            <!--end breadcrumb-->
            <div class="row">
                <div class="col">
                    <div class="card mainCard">
                        <div class="card border-top border-0 border-4 border-primary">
                            <div class="card-body">
                                <div class="card-header">

                                    <div class="d-lg-flex align-items-center gap-3">
                                        <div class="position-relative">
                                            <h5 class="card-title">{{ __('carbon.lca_report_edit') }}</h5>
                                        </div>
                                        <div class="ms-auto">
                                            <x-button-back href="{{ admin_url('carbon/lca/report/list') }}"></x-button-back>

                                        </div>
                                    </div>
                                </div>
                                <hr />

                                <form id="lcareportedit" novalidate method="POST"
                                    action="{{ admin_url('carbon/lca/report/edit/submit') }}" autocomplete="off">
                                    <div class="p-4 border rounded">
                                        <div class="row g-3">
                                            @csrf
                                        <input type="hidden" name="id" id="id" value="{{ encryptId($reportdata->id) }}">
                                         <div>
                                        <div class="row g-3 border rounded m-2 p-2 pb-4">
                                            <label for="" class="fw-bold p-2 bg-primary"
                                                style="color:white; font-size:18px;" id="card-header-box">{{ __('common.basic_detail') }}</label>

                                            <div class="col-md-4">
                                                <div class="form-group form-input">
                                                    <label class="form-label">{{ __('carbon.reported_by') }}</label>
                                                    <input type="text" readonly name="DES_NAME" id='DES_NAME'
                                                        class="form-control" value="{{ $username }}">
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-group form-input">
                                                    <label class="form-label">{{ __('common.reported_date_time') }}</label>
                                                    <input type="text" readonly name="reported_date" id='reported_date'
                                                        class="form-control"
                                                        value="{{ Displaydatetimeformat($reportdata->date) }}">
                                                </div>
                                                <input type="hidden"  name="reported_date" id='reported_date'
                                                    class="form-control"
                                                    value="{{ Displaydatetimeformat($currentDateTime) }}">
                                                <input type="hidden"name='reported_id'value='{{ $user_id }}'>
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
                                        </div>
                                    </div>

                                       <div>
                                        <div class="row g-3 border rounded m-2 p-2 pb-4">
                                            <label for="" class="fw-bold p-2 bg-primary"
                                                style="color:white; font-size:18px;" id="card-header-box">{{ __('carbon.lca_details') }}</label>

                                            <div class="col-md-4">
                                                <div class="form-group form-input">
                                                    <label class="form-label require">{{ __('carbon.uom_name') }}</label>
                                                    <select name="uom" id="uom" class="form-control select2"
                                                        style="width: 100%">
                                                        <option value="">
                                                            {{ __('carbon.select_uom') }}</option>

                                                         @foreach ($uomList as $uom)
                                                            <option value="{{ encryptId($uom->id) }}"
                                                                @if ($reportdata->uom == $uom->id) selected @endif>
                                                                {{ $uom->uom }}
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                    <span class="text-danger uom_error" style="font-size: 12px;"></span>
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-group form-input">
                                                    <label class="form-label require">{{ __('carbon.product_name') }}</label>
                                                    <select name="product" id="product" class="form-control select2"
                                                        style="width: 100%">
                                                        <option value="">
                                                            {{ __('carbon.select_product_name') }}</option>
                                                    </select>
                                                    <span class="text-danger product_error" style="font-size: 12px;"></span>
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-group form-input">
                                                    <label class="form-label require">{{ __('carbon.revision') }}</label>
                                                    <input type="text" name="revision" id="revision"
                                                        class="form-control" placeholder="{{ __('carbon.enter_revision') }}" value="{{ $reportdata->revision}}">
                                                    <span class="invalid-feedback" id="revision_error"></span>
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-group form-input">
                                                    <label class="form-label require">{{ __('carbon.footprint') }}</label>
                                                    <input type="text" name="footprint" id="footprint"
                                                        class="form-control" placeholder="{{ __('carbon.enter_footprint') }}" value="{{ $reportdata->footprint}}">
                                                    <span class="invalid-feedback" id="footprint_error"></span>
                                                </div>
                                            </div>
                                        </div>
                                    <div>
                                        <div class="row card-bottom d-flex">
                                            <div class="col-12 mb-3 text-center">
                                                <hr>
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
        <!--end row-->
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
        $(function() {
             $.validator.addMethod("pattern", function(value, element, param) {
            if (this.optional(element)) return true;
            if (typeof param === "string") param = new RegExp(param);
            return param.test(value);
        }, "Invalid format.");

            $(document).on('click', '#resetform', function() {
                $('#lcareportedit .select2').val('');
                $('#lcareportedit .select2').trigger('change');
                setTimeout(function() {
                    table.draw();
                }, 150);
            });

            $(document).on('change', '#uom', function() {
                var uomId = $(this).val();
                if (uomId) {
                    $.ajax({
                        url: "{{ admin_url('carbon/lca/product/ajax-list') }}/" + uomId + "/0",
                        type: 'GET',
                        dataType: 'json',
                        success: function(data) {
                            $('#product').empty().append(
                                '<option value="">{{ __('carbon.select_product_name') }}</option>');
                            $.each(data, function(key, value) {
                                $('#product').append('<option value="' + value.id +
                                    '">' +
                                    value
                                    .name + '</option>');
                            });
                            $('#product').trigger('change.');
                        },
                        error: function(xhr) {
                            alert('{{ __('carbon.error_fetching_product_name') }}');
                        }
                    });
                } else {
                    $('#product').empty().append('<option value="">{{ __('carbon.select_product_name') }}</option>');
                    $('#product').trigger('change.');
                }
            });
            $(document).ready(function() {
            var initialUomId = $('#uom').val();
            var preselectedUomId = "{{ encryptId($reportdata->product) }}";
            if (initialUomId) {
                fetchPolicyType(initialUomId, preselectedUomId, function() {
                    var cont_location = preselectedUomId;
                });
            }
            $('#uom').on('change', function() {
                var uom = $(this).val();
                fetchPolicyType(uom, preselectedUomId, function() {
                    $('#product').trigger('change');
                });
            });
            function fetchPolicyType(uom, preselectedUomId, callback) {
                if (uom) {
                    $.ajax({
                        url: "{{ admin_url('carbon/lca/product/ajax-list/') }}" + uom + '/' +
                            preselectedUomId,
                        type: 'GET',
                        dataType: 'json',
                        success: function(data) {
                            $('#product').empty().append(
                                '<option value="">{{ __('carbon.select_product_name') }}</option>');
                            $.each(data, function(key, value) {
                                var selected = (value.id == preselectedUomId) ?
                                    'selected' : '';
                                $('#product').append('<option value="' + value.id + '" ' +
                                    selected + '>' + value.name + '</option>');
                            });
                            if (callback) callback();
                        }
                    });
                } else {
                    $('#product').empty().append('<option value="">{{ __('carbon.select_product_name') }}</option>');
                }
            }
        });

             var selectedyear = "{{ $reportdata->year ?? '' }}";

            const startYear = 2020;
            const currentYear = new Date().getFullYear();
            const dropdown = document.getElementById('year');

            dropdown.innerHTML = '<option value="">{{ __('carbon.select_year') }}</option>';

            for (let year = startYear; year <= currentYear; year++) {
                const option = document.createElement('option');
                option.value = year;
                option.textContent = `{{ __('carbon.fy') }} ${year} - ${year + 1}`;

                if (selectedyear == year) option.selected = true;

                dropdown.appendChild(option);
            }
            $('#year').trigger('change');
            $('#lcareportedit').validate({
                rules: {
                    year: {
                        required: true,
                        digits: true,
                        normalizer: function(value) {
                            return $.trim(value);
                        }
                    },
                    uom: {
                        required: true,
                    },
                    product: {
                        required: true,
                    },
                    revision: {
                        required: true,
                        digits: true,
                        normalizer: function(value) {
                            return $.trim(value);
                        }
                    },
                    footprint: {
                        required: true,
                        number: true,
                        normalizer: function(value) {
                            return $.trim(value);
                        }
                    }
                },

                messages: {
                    year: {
                        required: "{{ __('carbon.year_required') }}",
                        digits: "{{ __('carbon.invalid_year') }}"
                    },
                    uom: {
                        required: "{{ __('carbon.uom_required') }}",
                    },
                    product: {
                        required: "{{ __('carbon.product_required') }}",
                    },
                    revision: {
                        required: "{{ __('carbon.revision_required') }}",
                        digits: "{{ __('carbon.only_numbers_allowed') }}"
                    },
                    footprint: {
                        required: "{{ __('carbon.footprint_required') }}",
                        number: "{{ __('carbon.only_numeric_allowed') }}"
                    }
                },
                errorElement: 'span',
                errorPlacement: function(error, element) {
                    error.addClass('invalid-feedback');
                    element.closest('.form-input').append(error);
                },
                highlight: function(element, errorClass, validClass) {
                    $(element).addClass('is-invalid');
                },
                unhighlight: function(element, errorClass, validClass) {
                    $(element).removeClass('is-invalid');
                },
                submitHandler: function(form) {
                    form.submit();

                },
                invalidHandler: function(event, validator) {
                    var errors = validator.numberOfInvalids();
                    validator.errorList.forEach(function(error) {
                    });
                }
            });
        });
</script>
@endpush