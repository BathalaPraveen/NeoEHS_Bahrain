@extends('admin.layouts.layout')
@section('title', __('chemical.edit_supplier'))
@section('pageurl', admin_url('chemical/supplier'))
@section('content')
    <div class="main-content app-content">
        <div class="container-fluid main-content">
            <!--breadcrumb-->
            <div class="card page-breadcrumb d-none d-sm-flex p-2 mb-3">
                <div class="">
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb mb-0 p-0">
                            <li class="breadcrumb-item">
                                <a href="{{ admin_url('home') }}"><i class="bx bx-home-alt"></i></a>
                            </li>
                            <li class="breadcrumb-item" aria-current="page">{{ __('chemical.chem_mang') }}</li>
                            <li class="breadcrumb-item" aria-current="page"><a href="{{ admin_url('chemical/supplier') }}"
                                    class="">{{ __('chemical.supplier_list') }}</a></li>
                            <li class="breadcrumb-item active" aria-current="page">{{ __('chemical.edit_supplier') }}</li>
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
                                            <h5 class="card-title">{{ __('chemical.edit_supplier') }}</h5>
                                        </div>
                                        <div class="ms-auto">
                                            <x-button-back href="{{ admin_url('chemical/supplier') }}"></x-button-back>
                                        </div>
                                    </div>
                                </div>
                                <hr />
                                <div class="card">
                                    <div class="card-body">
                                        <div class="basic-form">
                                            <form method="POST" id="supplier_form"
                                                action="{{ admin_url('chemical/supplier/update') }}">
                                                @csrf
                                                <div class="row">
                                                    <div class="col-md-4">
                                                        <div class="form-group form-input">
                                                            <label
                                                                class="form-label require">{{ __('chemical.supplier_comp_name') }}</label>
                                                            <input type="text" name="company_name" id='company_name'
                                                                class="form-control"
                                                                placeholder="{{ __('chemical.enter_supp_comp_name') }}"
                                                                value="{{ $supplier->company_name }}">
                                                        </div>
                                                    </div>
                                                    <input type="hidden" name="id" id="id"
                                                        value="{{ $supplier->id }}">
                                                    <div class="col-md-4">
                                                        <div class="form-group form-input">
                                                            <label
                                                                class="form-label">{{ __('chemical.cont_person') }}</label>
                                                            <input type="text" name="contact_person" id='contact_person'
                                                                class="form-control"
                                                                placeholder="{{ __('chemical.enter_cont_person') }}"
                                                                value="{{ $supplier->contact_person }}">
                                                        </div>
                                                    </div>
                                                    <div class="col-md-4">
                                                        <div class="form-group form-input">
                                                            <label
                                                                class="form-label">{{ __('chemical.mobile_no') }}</label>
                                                            <input type="text" name="mobile_number" id='mobile_number'
                                                                class="form-control"
                                                                placeholder="{{ __('chemical.enter_mobile_no') }}"
                                                                value="{{ $supplier->mobile_number }}">
                                                        </div>
                                                    </div>
                                                    <div class="col-md-4 mt-2">
                                                        <div class="form-group form-input">
                                                            <label class="form-label">{{ __('chemical.phone_no') }}</label>
                                                            <input type="text" name="phone_number" id='phone_number'
                                                                class="form-control"
                                                                placeholder="{{ __('chemical.enter_phone_no') }}"
                                                                value="{{ $supplier->phone_number }}">
                                                        </div>
                                                    </div>
                                                    <div class="col-md-4 mt-2">
                                                        <div class="form-group form-input">
                                                            <label class="form-label">{{ __('chemical.email_id') }}</label>
                                                            <input type="text" name="email" id='email'
                                                                class="form-control"
                                                                placeholder="{{ __('chemical.enter_email_id') }}"
                                                                value="{{ $supplier->email_id }}">
                                                        </div>
                                                    </div>
                                                    <div class="col-md-4 mt-2">
                                                        <div class="form-group form-input">
                                                            <label class="form-label">{{ __('chemical.address1') }}</label>
                                                            <input type="text" name="address1" id='address1'
                                                                class="form-control"
                                                                placeholder="{{ __('chemical.enter_address1') }}"
                                                                value="{{ $supplier->address_1 }}">
                                                        </div>
                                                    </div>
                                                    <div class="col-md-4 mt-2">
                                                        <div class="form-group form-input">
                                                            <label class="form-label">{{ __('chemical.address2') }}</label>
                                                            <input type="text" name="address2" id='address2'
                                                                class="form-control"
                                                                placeholder="{{ __('chemical.enter_address2') }}"
                                                                value="{{ $supplier->address_2 }}">
                                                        </div>
                                                    </div>
                                                    <div class="col-md-4 mt-2">
                                                        <div class="form-group form-input">
                                                            <label class="form-label">{{ __('chemical.city') }}</label>
                                                            <input type="text" name="city" id='city'
                                                                class="form-control"
                                                                placeholder="{{ __('chemical.enter_city') }}"
                                                                value="{{ $supplier->city }}">
                                                        </div>
                                                    </div>
                                                    <div class="col-md-4 mt-2">
                                                        <div class="form-group form-input">
                                                            <label class="form-label">{{ __('chemical.state') }}</label>
                                                            <input type="text" name="state" id='state'
                                                                class="form-control"
                                                                placeholder="{{ __('chemical.enter_state') }}"
                                                                value="{{ $supplier->state }}">
                                                        </div>
                                                    </div>
                                                    <div class="col-md-4 mt-2">
                                                        <div class="form-group form-input">
                                                            <label class="form-label">{{ __('chemical.country') }}</label>
                                                            <input type="text" name="country" id='country'
                                                                class="form-control"
                                                                placeholder="{{ __('chemical.enter_country') }}"
                                                                value="{{ $supplier->country }}">
                                                        </div>
                                                    </div>
                                                    <div class="col-md-4 mt-2">
                                                        <div class="form-group form-input">
                                                            <label
                                                                class="form-label">{{ __('chemical.zip_code') }}</label>
                                                            <input type="text" name="zip_code" id='zip_code'
                                                                class="form-control"
                                                                placeholder="{{ __('chemical.enter_zip_code') }}"
                                                                value="{{ $supplier->zip_code }}">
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
        $(document).ready(function() {
            $(document).on('submit', '#supplier_form', function(e) {
                e.preventDefault();
            });
            $('#supplier_form').validate({
                rules: {
                    company_name: {
                        required: true,
                        minlength: 3,
                        normalizer: function(value) {
                            return $.trim(value);
                        },
                        remote: {
                            url: "{{ admin_url('chemical/supplier/unique') }}",
                            type: "post",
                            data: {
                                _token: "{{ csrf_token() }}",
                                company_name: function() {
                                    return $('#company_name').val();
                                },
                                id: function() {
                                    return $('#id').val();
                                }
                            }

                        },
                    },
                },
                messages: {
                    company_name: {
                        required: "{{ __('chemical.supp_comp_name_req') }}",
                        minlength: "{{ __('common.minchar') }}",
                        remote: "{{ __(__('chemical.supp_comp_name_exists')) }}"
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
                    if ($(form).valid()) {
                        form
                            .submit();
                    }
                    return false;
                }
            });
        });
    </script>
@endpush
