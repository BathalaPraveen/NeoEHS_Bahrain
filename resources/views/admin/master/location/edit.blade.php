@extends('admin.layouts.layout')
@section('title', 'Add Location')
@section('pageurl', admin_url('location/list'))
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

                            <li class="breadcrumb-item" aria-current="page">Master</li>
                            <li class="breadcrumb-item" aria-current="page">Location</li>
                            <li class="breadcrumb-item active" aria-current="page">Location Add</li>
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
                                            <h5 class="card-title">Edit Location</h5>
                                        </div>
                                        <div class="ms-auto">
                                            <x-button-back href="{{ admin_url('location/list') }}"></x-button-back>

                                        </div>
                                    </div>
                                </div>
                                <hr />
                                <form id="locationedit" novalidate method="POST"
                                    action="{{ admin_url('location/edit/submit') }}" autocomplete="off">

                                    <div class="p-4 border rounded">
                                        <div class="row g-3">

                                            @csrf
                                    <input type="hidden" name="id" id="id" value="{{ encryptId($location->id) }}">

                                            <div class="row">
                                                <div class="col-md-4 mb-3">
                                                    <div class="form-group form-input">
                                                        <label class="form-label require">Location ID</label>
                                                        <input type="text" name="location_id" class="form-control"
                                                            placeholder="Location ID" value="{{ getsequence('location') }}"
                                                            readonly>
                                                        <span class="invalid-feedback" id="location_id_error"></span>
                                                    </div>
                                                </div>

                                                <div class="col-md-4 mb-3">
                                                    <div class="form-group form-input">
                                                             <label class="form-label require">{{ __('common.company_name') }}</label>
                                                        <select name="company_id" id="company_id"
                                                            class=" form-control select2" style="width: 100%">
                                                            <option value="">{{ __('common.select_comp') }}</option>
                                                            @foreach ($companyList as $company)
                                                            <option @if ($location->company_id == $company->id) selected @endif value="{{ encryptId($company->id) }}">
                                                                {{ $company->company_name }}</option>
                                                            @endforeach
                                                        </select>
                                                        <span class="invalid-feedback" id="company_id_error"></span>
                                                    </div>
                                                </div>

                                                <div class="col-md-4 mb-3">
                                                    <div class="form-group form-input">
                                                        <label class="form-label require">Location Name</label>
                                                        <input type="text" name="location_name" id="location_name"
                                                            class="form-control" placeholder="Location Name"  value="{{ $location->location_name }}">
                                                        <span class="invalid-feedback" id="location_name_error"></span>
                                                    </div>
                                                </div>


                                            </div>
                                        </div>
                                        <div class="row card-bottom d-flex">
                                            <div class="col-12 mb-3 text-end">
                                                <hr>
                                                <x-button-reset class=""></x-button-reset>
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
                $('#locationedit .select2').val('');
                $('#locationedit .select2').trigger('change');
                setTimeout(function() {
                    table.draw();
                }, 150);
            });
            $('#locationedit').validate({
                rules: {
                    company_id: {
                        required: true,
                    },
                    location_name: {
                        required: true,
                        minlength: 3,
                        maxlength: 20,
                        pattern: /^[a-zA-Z0-9]{3}[a-zA-Z0-9\s\-_'"()]*$/,
                        remote: {
                            url: "{{ admin_url('location/unique') }}",
                            type: 'post',
                            data: {
                                _token: "{{ csrf_token() }}",
                                location_name: function() {
                                    return $('#location_name').val();
                                },
                                company_id: function() {
                                    return $('#company_id').val();
                                },
                                id: function() {
                                    return $('#id').val();
                                },
                            }
                        }
                    },

                },
                messages: {
                    company_id: {
                        required: "{{ __('Company Name is Required') }}",
                    },
                    location_name: {
                        required: "{{ __('Location Name is Required') }}",
                        minlength: "{{ __('common.validate_min_length') }}",
                        maxlength: "Maximum Characters should not exceed 20",
                        pattern: "The first three characters must be alphanumeric.",
                        remote: "{{ __('Location Name should be unique') }}"
                    },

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
