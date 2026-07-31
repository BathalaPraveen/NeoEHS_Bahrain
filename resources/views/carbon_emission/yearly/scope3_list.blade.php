@extends('admin.layouts.layout')
@section('title', __('carbon.scope3_yearly_report'))
@section('pageurl', admin_url('carbon/yearly/report/scope3/list'))
@section('content')
    <div class="main-content app-content">
        <div class="container-fluid">
            <div class="card page-breadcrumb d-none d-sm-flex p-2 mb-3">
                <div class="">
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb mb-0 p-0">
                            <li class="breadcrumb-item">
                                <a href="{{ admin_url('home') }}"><i class="bx bx-home-alt"></i></a>
                            </li>
                            <li class="breadcrumb-item" aria-current="page">{{ __('carbon.carbon_emission') }}</li>
                            <li class="breadcrumb-item active" aria-current="page">{{ __('carbon.scope3_yearly_report') }}
                            </li>
                        </ol>
                    </nav>
                </div>
            </div>
            <div class="row">
                <div class="col-12">
                    <div class="card mainCard">
                        <div class="card-header">
                            <div class="d-lg-flex align-items-center gap-3">
                                <div class="position-relative">
                                    <h5 class="card-title">{{ __('carbon.scope3_yearly_report') }}</h5>
                                </div>
                            </div>
                        </div>
                        <div class="form-check col-md-5 d-flex" id="export-buttons">
                            <div class="filter_button_top" style="margin-top:38px;">
                                <button type="button" class="btn btn-success saveBtn d-none" style="margin-left: 10px"
                                    id="btnExport">
                                    {{ __('common.excel') }}
                                </button>
                            </div>
                            <div class="filter_button_top" style="margin-top:38px;">
                                <button type="button" class="btn btn-danger savepdgBtn d-none" style="margin-left: 10px"
                                    id="pdfExport">
                                    {{ __('common.pdf') }}
                                </button>
                            </div>
                        </div>
                        <div class="card-body">
                            <form action="" id="formsearch">
                                <div class="card-body">
                                    <div class="col-md-12">
                                        <div class="row">
                                            <div class="col-md-3 form-input">
                                                <label class="form-label">{{ __('carbon.select_country') }}</label>
                                                <select name="country" id="country" class=" form-control select2"
                                                    style="width: 100%">
                                                    <option value="">{{ __('carbon.select_country') }}</option>
                                                    @foreach ($countryList as $country)
                                                        <option value="{{ $country->id }}">
                                                            {{ $country->country }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                            </div>
                                            <div class="col-md-3 form-input">
                                                <label class="form-label">{{ __('carbon.location_name') }}</label>
                                                <select name="location" id="location" class=" form-control select2"
                                                    style="width: 100%">
                                                    <option value="none">{{ __('carbon.select_location') }}</option>
                                                    <option value=''>{{ __('carbon.overall_location') }}</option>
                                                </select>
                                            </div>
                                            <div class="col-md-3 form-input">
                                                <label class="form-label">{{ __('carbon.select_year') }}</label>
                                                <select name="start_date" id="start_date" class=" form-control select2"
                                                    style="width: 100%">
                                                    <option value="1">{{ __('carbon.select_year') }}</option>
                                                </select>
                                            </div>
                                            <div class="col-md-12 mt-3 mb-3 d-flex align-items-end gap-2">
                                                <button type="submit" class="btn search-btn" id="searchBtn">
                                                    {{ __('common.search') }}
                                                </button> <x-button-reset class=""></x-button-reset>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </form>
                            <hr>
                            <div class="col-md-12 d-none" id="scope1">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-md-12 d-none" id="note">
                    <div style="text-align: center;"><b>{{ __('common.note') }} <span class="error"> *</span> :
                            {{ __('carbon.annual_report') }} </b></div>
                </div>
            </div>
        </div>
    </div>
    </div>
@stop
@push('script')
    <script>
        $(document).ready(function() {
            const startYear = 2017;
            const currentYear = new Date().getFullYear();
            const dropdown = document.getElementById('start_date');
            // Clear existing options
            dropdown.innerHTML = '<option value="1">{{ __('carbon.select_year') }}</option>';
            for (let year = startYear; year <= currentYear; year++) {
                const option = document.createElement('option');
                option.value = year;
                option.textContent = `{{ __('carbon.fy') }} ${year} - ${year + 1}`;
                dropdown.appendChild(option);
            }
        });
        $(document).on('change', '#country', function() {
            var country_id = $(this).val();
            getstateDetailss(country_id);
        });
        $('#formsearch').submit(function(e) {
            e.preventDefault();
            filterDashboard();
        });
        $(document).on('click', '#resetform', function() {
            $('#country').val('').trigger('change');
            $('#location').val('none').trigger('change');
            $('#start_date').val('1').trigger('change');
            filterDashboard();
        });
        function filterDashboard() {
            let country = $("#country").val();
            let location = $("#location").val();
            let start_date = $('#start_date').val();
            if (start_date != '1' && location != 'none') {
                $('#scope1').removeClass('d-none');
                $('#btnExport').removeClass('d-none');
                $('#pdfExport').removeClass('d-none');
            } else {
                $('#scope1').addClass('d-none');
                $('#btnExport').addClass('d-none');
                $('#pdfExport').addClass('d-none');
            }
            if ((start_date < 2024) && (start_date != '') && (start_date != '1')) {
                $('#note').removeClass('d-none');
            } else {
                $('#note').addClass('d-none');
            }
            loadhsebreakdown(country, location, start_date);
        }
        function downloadExcel() {
            var country = $('#country').val();
            var location = $('#location').val();
            var start_date = $('#start_date').val();
            $('#btnExport').prop('disabled', true).text('{{ __('carbon.generating') }}...');
            var form = $('<form>', {
                action: "{{ admin_url('carbon/yearly/scope3_generate_report') }}",
                method: 'POST',
                target: '_blank'
            });
            form.append($('<input>', {
                name: '_token',
                value: '{{ csrf_token() }}',
                type: 'hidden'
            }));
            form.append($('<input>', {
                name: 'country',
                value: country,
                type: 'hidden'
            }));
            form.append($('<input>', {
                name: 'location',
                value: location,
                type: 'hidden'
            }));
            form.append($('<input>', {
                name: 'start_date',
                value: start_date,
                type: 'hidden'
            }));
            $('body').append(form);
            form.submit();
            setTimeout(function() {
                form.remove();
                $('#btnExport').prop('disabled', false).text('{{ __('common.excel') }}');
            }, 2000);
        }
        function getstateDetailss(country_id) {
            var country = country_id;
            if (country) {
                $.ajax({
                    url: "{{ admin_url('carbon/location/ajax-list') }}/" + country + "/0",
                    type: 'GET',
                    dataType: 'json',
                    success: function(data) {
                        console.log(data);
                        $('#location').empty().append(
                            '<option value="none">{{ __('carbon.select_location') }}</option>' +
                            '<option value="">{{ __('carbon.overall_location') }}</option>'
                        );
                        $.each(data, function(key, value) {
                            $('#location').append(
                                '<option value="' + value.id + '">' + value.name + '</option>'
                            );
                        });
                        $('#location').trigger('change');
                    },
                    error: function(xhr) {
                        alert('{{ __('carbon.fetch_error_location') }}');
                    }
                });
            } else {
                $('#location').empty().append(
                    '<option value="none">{{ __('carbon.select_location') }}</option>' +
                    '<option value="">{{ __('carbon.overall_location') }}</option>'
                );
                $('#location').trigger('change');
            }
        }
        function loadhsebreakdown(country = '', location = '', start_date = '') {
            var data = {
                country: country,
                location: location,
                start_date: start_date
            };
            $('#scope1').html('');
            $.ajax({
                type: 'get',
                url: "{{ admin_url('carbon/yearly/getscope3data') }}",
                data: data,
                cache: false,
                success: function(dataAjx) {
                    $('#scope1').html(dataAjx);
                }
            });
        }
        $(document).on('click', '#btnExport', function(e) {
            e.preventDefault();
            downloadExcel();
        });
        $('#pdfExport').click(function(e) {
            e.preventDefault();
            downloadPDF();
        });
        function downloadPDF() {
            var country = $('#country').val();
            var location = $('#location').val();
            var start_date = $('#start_date').val();
            $('#pdfExport').prop('disabled', true).text('{{ __('carbon.generating') }}...');
            var form = $('<form>', {
                action: "{{ admin_url('carbon/yearly/scope3printPdf') }}",
                method: 'POST',
                target: '_blank'
            });
            form.append($('<input>', {
                name: '_token',
                value: '{{ csrf_token() }}',
                type: 'hidden'
            }));
            form.append($('<input>', {
                name: 'country',
                value: country,
                type: 'hidden'
            }));
            form.append($('<input>', {
                name: 'location',
                value: location,
                type: 'hidden'
            }));
            form.append($('<input>', {
                name: 'start_date',
                value: start_date,
                type: 'hidden'
            }));
            $('body').append(form);
            form.submit();
            setTimeout(function() {
                form.remove();
                $('#pdfExport').prop('disabled', false).text('{{ __('common.pdf') }}');
            }, 2000);
        }
    </script>
@endpush
