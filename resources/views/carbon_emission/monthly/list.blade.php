@extends('admin.layouts.layout')
@section('title', 'Scope 1 Monthly Report')
@section('pageurl', admin_url('carbon/monthly/scope1/list'))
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
                        <li class="breadcrumb-item" aria-current="page">Carbon Emisssion</li>
                        <li class="breadcrumb-item active" aria-current="page">Scope 1 Monthly Report</li>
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
                                <h5 class="card-title">Scope 1 Monthly Report</h5>
                            </div>

                        </div>
                    </div>
                    <div class="card-body">
                        <form action="" id="formsearch">
                            <div class="card-body">
                                <div class="col-md-12">
                                    <div class="row">

                                        <div class="col-md-3 form-input">
                                            <label class="form-label">Select Country</label>
                                            <select name="country" id="country" class=" form-control select2"
                                                style="width: 100%">
                                                <option value="">Select Country</option>
                                                @foreach ($countryList as $country)
                                                <option value="{{ ($country->id) }}">
                                                    {{ $country->country }}
                                                </option>
                                                @endforeach
                                            </select>
                                        </div>


                                        <div class="col-md-3 form-input">
                                            <label class="form-label">{{ __('common.loc_name') }}</label>
                                            <select name="location" id="location" class=" form-control select2"
                                                style="width: 100%">
                                                <option value="">{{ __('common.select_loc') }}</option>
                                                <option value=''>Overall TRL KROSAKI</option>


                                            </select>
                                        </div>
                                        <div class="col-md-3 form-input">
                                            <label class="form-label">Select Year</label>
                                            <select name="start_date" id="start_date" class=" form-control select2"
                                                style="width: 100%">
                                                <option value="1">Select Year</option>

                                            </select>
                                        </div>




                                        <div class="col-md-3 mt-3 mb-3 d-flex align-items-end gap-2">
                                            <button type="submit" class="btn search-btn" id="searchBtn">
                                                Search
                                            </button> <x-button-reset class=""></x-button-reset>
                                        </div>

                                    </div>
                                </div>
                            </div>
                        </form>
                        <hr>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-md-12 d-none" id="note">
                <div style="text-align: center;"><b>Note <span class="error"> *</span> : Annual Report </b></div>
            </div>
            <div class="col-md-12 d-none" id="scope1">
            </div>
        </div>
    </div>
</div>
</div>


@stop

@push('script')
<script src='https://cdnjs.cloudflare.com/ajax/libs/bootbox.js/5.5.2/bootbox.min.js'></script>

<link rel="stylesheet" href=http://localhost/TRL/public/assets/plugins/bootstrap-datetimepicker/css/bootstrap-datetimepicker.css />
<script src="http://localhost/TRL/public/assets/plugins/bootstrap-datetimepicker/js/bootstrap-datetimepicker.js"></script>

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
<script src="https://cdn.jsdelivr.net/npm/flatpickr/dist/plugins/monthSelect/index.js"></script>

<script>
    $(document).ready(function() {

        const startYear = 2024;
        const currentYear = new Date().getFullYear();
        const dropdown = document.getElementById('start_date');

        for (let year = startYear; year <= currentYear; year++) {
            const option = document.createElement('option');
            option.value = year;
            option.textContent = `FY ${year} - ${year + 1}`;
            dropdown.appendChild(option);
        }
        getstateDetailss(1);
    });


    $(document).on('change', '#country', function() {
        var country_id = $(this).val();
        getstateDetailss(country_id);
    });

    $('#formsearch').submit(function(e) {
        e.preventDefault();
        filterDashboard();
    });

    function filterDashboard() {

        let country = $("#country").val();
        let location = $("#location").val();
        let start_date = $('#start_date').val();

        if (start_date != '1' && location != '') {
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


    function getstateDetailss(country_id) {
        var country = country_id;
        if (country) {
            $.ajax({
                url: "{{ admin_url('carbon/monthly/getstatelocation') }}/" + country,
                type: 'GET',
                dataType: 'json',
                success: function(data) {
                    console.log(data);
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
    };

    function loadhsebreakdown(country = '', location = '', start_date = '') {


        var data = {
            country: country,
            location: location,
            start_date: start_date,

        };
        $('#scope1').html('')
        $.ajax({
            type: 'get',
            url: "{{ admin_url('carbon/monthly/getscope1data') }}",
            data: data,
            cache: false,
            success: function(dataAjx) {
                $('#scope1').html(dataAjx);
                // calculatecontotal();
            }
        });
    }
</script>
@endpush