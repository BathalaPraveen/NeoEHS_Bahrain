@extends('admin.layouts.layout')
@section('title', 'Add Company')
@section('pageurl', admin_url('masters/company/add'))
@section('content')
@push('style')
<style>
    .require::after {
        content: ' *';
        color: red;
    }
</style>
@endpush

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
                        <li class="breadcrumb-item" aria-current="page">Company Details</li>
                        <li class="breadcrumb-item active" aria-current="page">Company Details Add</li>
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
                                        <h5 class="card-title">Company Add</h5>
                                    </div>
                                    <div class="ms-auto">

                                        <x-button-back
                                            href="{{ admin_url('company/list') }}"></x-button-back>
                                    </div>
                                </div>
                            </div>
                            <hr />
                            <form id="companyedit" novalidate method="POST"
                                action="{{ admin_url('company/edit/submit') }}" autocomplete="off">
                                @csrf
                                <input type="hidden" name="id" id="id"
                                    value="{{ encryptId($company->id) }}">

                                <div class="p-4 border rounded">
                                    <div class="row g-3">

                                        @csrf


                                        <div class="col-md-4 form-input">
                                            <label class="form-label require">{{ __('common.company_id') }}</label>
                                            <input type="text" name="company_id" class="form-control"
                                                placeholder="Company ID" value="{{ $company->company_id }}" readonly>
                                        </div>


                                        <div class="col-md-4 form-input">
                                            <label class="form-label require">{{ __('common.company_name') }}</label>
                                            <input type="text" name="company_name" id="company_name"
                                                class="form-control" placeholder="Company Name" value="{{ $company->company_name }}">
                                        </div>


                                        <div class="col-md-4 form-input">
                                            <label class="form-label require">{{ __('common.short_name') }}</label>
                                            <input type="text" name="short_name" class="form-control"
                                                placeholder="Short Name" value="{{ $company->short_name }}">
                                        </div>
                                    </div>
                                </div>
                                <div class="row card-bottom d-flex">
                                    <div class="col-12 mt-2 mb-3 text-center">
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

        $('#companyedit').validate({
            rules: {
                company_name: {
                    required: true,
                    minlength: 3,
                    maxlength: 100,
                    pattern: /^[a-zA-Z0-9]{3}[a-zA-Z0-9\s\-_'"()]*$/, // Enforces first 3 characters to be alphanumeric
                    remote: {
                        url: "{{ admin_url('company/unique') }}",
                        type: 'post',
                        data: {
                            _token: "{{ csrf_token() }}",
                            company_name: function() {
                                return $('#company_name').val();
                            },
                            id: function() {
                                return $('#id').val();
                            }
                        }
                    }
                },
                short_name: {
                    required: true,
                    minlength: 3,
                    maxlength: 10,
                    pattern: /^[a-zA-Z0-9]{3}[a-zA-Z0-9\s\-_'"()]*$/,
                },
            },
            messages: {
                company_name: {
                    required: "{{ __('Company Name is Required') }}",
                    minlength: "{{ __('common.validate_min_length') }}",
                    maxlength: "Maximum Characters should not exceed 100",
                    pattern: "The first three characters must be alphanumeric.",
                    remote: "{{ __('Company Name should be unique') }}"
                },
                short_name: {
                    required: "{{ __('Short Name is Required') }}",
                    minlength: "{{ __('common.validate_min_length') }}",
                    maxlength: "Maximum Characters should not exceed 10",
                    pattern: "The first three characters must be alphanumeric."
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
                validator.errorList.forEach(function(error) {});
            }
        });
    });
</script>
@endpush