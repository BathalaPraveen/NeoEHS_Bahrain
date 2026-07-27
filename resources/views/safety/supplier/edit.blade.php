@extends('admin.layouts.layout')
@section('title', __('safety_ppe.edit_supplier'))
@section('pageurl', admin_url('safety/ppe/supplier'))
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
                            <li class="breadcrumb-item" aria-current="page">{{ __('safety_ppe.safety_ppe_root') }}</li>
                            <li class="breadcrumb-item" aria-current="page">{{ __('common.master') }}</li>
                            <li class="breadcrumb-item" aria-current="page"><a href="{{ admin_url('safety/ppe/supplier') }}">{{ __('safety_ppe.supplier_list') }}</a></li>
                            <li class="breadcrumb-item active" aria-current="page">{{ __('safety_ppe.edit_supplier') }}</li>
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
                                            <h5 class="card-title">{{ __('safety_ppe.edit_supplier') }}</h5>
                                        </div>
                                        <div class="ms-auto">
                                            <x-button-back
                                                href="{{ admin_url('safety/ppe/supplier') }}"></x-button-back>
                                        </div>
                                    </div>
                                </div>
                                <hr />
                                <form id="supplier_form" novalidate method="POST"
                                    action="{{ admin_url('safety/ppe/supplier/update') }}" autocomplete="off"
                                    enctype="multipart/form-data" novalidate>
                                    @csrf
                                    <div class="row m-1">
                                        <div class="col-md-4">
                                            <div class="form-group form-input">
                                                <label class="form-label">{{ __('safety_ppe.supplier_company_name') }}</label>
                                                <input type="text" name="company_name" id='company_name'
                                                    class="form-control" placeholder="{{ __('safety_ppe.enter_supplier_company_name') }}"
                                                    value="{{ $supplier->company_name }}">
                                            </div>
                                        </div>
                                        <input type="hidden" name="id" id="id" value="{{ encryptId($supplier->id) }}">
                                        <div class="col-md-4">
                                            <div class="form-group form-input">
                                                <label class="form-label">{{ __('safety_ppe.contact_person') }}</label>
                                                <input type="text" name="contact_person" id='contact_person'
                                                    class="form-control" placeholder="{{ __('safety_ppe.enter_contact_person') }}"
                                                    value="{{ $supplier->contact_person }}">
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="form-group form-input">
                                                <label class="form-label">{{ __('safety_ppe.mobile_number_label') }}</label>
                                                <input type="text" name="mobile_number" id='mobile_number'
                                                    class="form-control" placeholder="{{ __('safety_ppe.enter_mobile_number') }}"
                                                    value="{{ $supplier->mobile_number }}">
                                            </div>
                                        </div>
                                        <div class="col-md-4 mt-2">
                                            <div class="form-group form-input">
                                                <label class="form-label">{{ __('common.ph_num') }}</label>
                                                <input type="text" name="phone_number" id='phone_number'
                                                    class="form-control" placeholder="{{ __('safety_ppe.enter_phone_number') }}"
                                                    value="{{ $supplier->phone_number }}">
                                            </div>
                                        </div>
                                        <div class="col-md-4 mt-2">
                                            <div class="form-group form-input">
                                                <label class="form-label">{{ __('safety_ppe.email_id_label') }}</label>
                                                <input type="text" name="email" id='email' class="form-control"
                                                    placeholder="{{ __('safety_ppe.enter_email_id') }}" value="{{ $supplier->email_id }}">
                                            </div>
                                        </div>
                                        <div class="col-md-4 mt-2">
                                            <div class="form-group form-input">
                                                <label class="form-label">{{ __('safety_ppe.address_1_label') }}</label>
                                                <input type="text" name="address1" id='address1' class="form-control"
                                                    placeholder="{{ __('safety_ppe.enter_address_1') }}" value="{{ $supplier->address_1 }}">
                                            </div>
                                        </div>
                                        <div class="col-md-4 mt-2">
                                            <div class="form-group form-input">
                                                <label class="form-label">{{ __('safety_ppe.address_2_label') }}</label>
                                                <input type="text" name="address2" id='address2' class="form-control"
                                                    placeholder="{{ __('safety_ppe.enter_address_2') }}" value="{{ $supplier->address_2 }}">
                                            </div>
                                        </div>
                                        <div class="col-md-4 mt-2">
                                            <div class="form-group form-input">
                                                <label class="form-label">{{ __('safety_ppe.city_label') }}</label>
                                                <input type="text" name="city" id='city' class="form-control"
                                                    placeholder="{{ __('safety_ppe.enter_city') }}" value="{{ $supplier->city }}">
                                            </div>
                                        </div>
                                        <div class="col-md-4 mt-2">
                                            <div class="form-group form-input">
                                                <label class="form-label">{{ __('safety_ppe.state_label') }}</label>
                                                <input type="text" name="state" id='state' class="form-control"
                                                    placeholder="{{ __('safety_ppe.enter_state') }}" value="{{ $supplier->state }}">
                                            </div>
                                        </div>
                                        <div class="col-md-4 mt-2">
                                            <div class="form-group form-input">
                                                <label class="form-label">{{ __('safety_ppe.country_label') }}</label>
                                                <input type="text" name="country" id='country' class="form-control"
                                                    placeholder="{{ __('safety_ppe.enter_country') }}" value="{{ $supplier->country }}">
                                            </div>
                                        </div>
                                        <div class="col-md-4 mt-2">
                                            <div class="form-group form-input">
                                                <label class="form-label">{{ __('safety_ppe.zip_code_label') }}</label>
                                                <input type="text" name="zip_code" id='zip_code'
                                                    class="form-control" placeholder="{{ __('safety_ppe.enter_zipcode') }}"
                                                    value="{{ $supplier->zip_code }}">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row card-bottom d-flex">
                                        <div class="col-12 mt-2 mb-3 text-center">
                                            <hr>
                                            <input type="hidden" name="action_type" id="action_type" value="1">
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
$(document).ready(function () {

    $('#resetform').on('click', function (e) {
        e.preventDefault();
        location.reload();
    });

    $('#supplier_form').validate({

        rules: {
            company_name: {
                required: true,
                normalizer: function(value) {
                    return $.trim(value);
                },
                remote: {
                    url: "{{ admin_url('safety/ppe/supplier/unique') }}",
                    type: "post",
                    data: {
                        _token: "{{ csrf_token() }}",
                        company_name: function () {
                            return $('#company_name').val();
                        },
                        id: function () {
                            return $('#id').val(); 
                        }
                    }
                }
            }
        },

        messages: {
            company_name: {
                required: "{{ __('safety_ppe.company_name_required_generic') }}",
                remote: "{{ __('safety_ppe.company_name_already_exists') }}"
            }
        },

        errorElement: 'span',

        errorPlacement: function (error, element) {
            error.addClass('invalid-feedback');
            element.closest('.form-input').append(error);
        },

        highlight: function (element) {
            $(element).addClass('is-invalid');
        },

        unhighlight: function (element) {
            $(element).removeClass('is-invalid');
        },

        submitHandler: function (form) {
            form.submit();
        }

    });

});
</script>
@endpush
