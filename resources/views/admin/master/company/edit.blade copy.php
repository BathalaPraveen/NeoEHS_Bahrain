@extends('admin.layouts.admin')
@section('title', 'Edit Company')
@section('pageurl', admin_url('company/list'))
@section('content')
    <div class="clearfix"></div>
    <div class="page-titles">
    </div>
    <div class="content-body  default-height">
        <div class="container-fluid main-content">
            <!-- row -->
            <div class="row">
                <div class="col-12">
                    <div class="col-12">
                        <div class="card mb-2 p-2">
                            <div class="d-flex justify-content-between align-items-center">
                                <h4>Company Details</h4>
                                <x-button-back href="{{ admin_url('company/list') }}"></x-button-back>
                            </div>
                        </div>
                        <div class="card">
                            <div class="card-body">
                                <div class="basic-form">
                                    <form method="POST" id="companyedit" action="{{ admin_url('company/edit/submit') }}">
                                        @csrf
                                        <input type="hidden" name="id" id="id"
                                           value="{{ encryptId($company->id) }}">
                                        <div class="row">
                                            <div class="col-md-4">
                                                <div class="form-group form-input">
                                                    <label class="form-label require">{{ __('common.company_id') }}</label>
                                                    <input type="text" name ="company_id" id="company_name"
                                                        class="form-control" placeholder="Company ID"
                                                        value="{{ $company->company_id }}" readonly>
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-group form-input">
                                                    <label class="form-label require">{{ __('common.company_name') }}</label>
                                                    <input type="text" name="company_name" class="form-control"
                                                        placeholder="Company Name" value="{{ $company->company_name }}">
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-group form-input">
                                                    <label class="form-label require">{{ __('common.short_name') }}</label>
                                                    <input type="text" name="short_name" class="form-control"
                                                        placeholder="Short Name" value="{{ $company->short_name }}">
                                                </div>
                                            </div>
                                        </div>
                                        <hr>
                                        <div class="submit-button" style="text-align: right;">
                                            <x-button-submit class="submit"></x-button-submit>
                                            <x-button-reset class=""></x-button-reset>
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
                location.reload();
            });
        });
        $(function() {
            $('#companyedit').validate({
                rules: {
                    company_name: {
                        required: true,
                        minlength: 3,
                        maxlength: 100,
                        pattern: /^[a-zA-Z0-9]{3}[a-zA-Z0-9\s\-_'"()]*$/,
                        remote: {
                            url: '{{ admin_url('company/unique') }}',
                            type: 'post',
                            data: {
                                location_type_name: function() {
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
                        pattern: "The first three characters must be alphanumeric.",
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
