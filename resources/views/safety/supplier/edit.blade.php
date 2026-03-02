@extends('admin.layouts.layout')
@section('title', 'Edit Supplier')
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
                            <li class="breadcrumb-item" aria-current="page">Safety /PPE Equipments</li>
                            <li class="breadcrumb-item" aria-current="page">Master</li>
                            <li class="breadcrumb-item" aria-current="page">Supplier List</li>
                            <li class="breadcrumb-item active" aria-current="page">Edit Supplier</li>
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
                                            <h5 class="card-title">Edit Supplier</h5>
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
                                                <label class="form-label">Supplier Company Name</label>
                                                <input type="text" name="company_name" id='company_name'
                                                    class="form-control" placeholder="Enter Supplier Company Name"
                                                    value="{{ $supplier->company_name }}">
                                            </div>
                                        </div>
                                        <input type="hidden" name="id" id="id" value="{{ $supplier->id }}">
                                        <div class="col-md-4">
                                            <div class="form-group form-input">
                                                <label class="form-label">Contact Person</label>
                                                <input type="text" name="contact_person" id='contact_person'
                                                    class="form-control" placeholder="Enter Contact Person"
                                                    value="{{ $supplier->contact_person }}">
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="form-group form-input">
                                                <label class="form-label">Mobile Number</label>
                                                <input type="text" name="mobile_number" id='mobile_number'
                                                    class="form-control" placeholder="Enter Mobile Number"
                                                    value="{{ $supplier->mobile_number }}">
                                            </div>
                                        </div>
                                        <div class="col-md-4 mt-2">
                                            <div class="form-group form-input">
                                                <label class="form-label">Phone Number</label>
                                                <input type="text" name="phone_number" id='phone_number'
                                                    class="form-control" placeholder="Enter Phone Number"
                                                    value="{{ $supplier->phone_number }}">
                                            </div>
                                        </div>
                                        <div class="col-md-4 mt-2">
                                            <div class="form-group form-input">
                                                <label class="form-label">Email ID</label>
                                                <input type="text" name="email" id='email' class="form-control"
                                                    placeholder="Enter email Id" value="{{ $supplier->email_id }}">
                                            </div>
                                        </div>
                                        <div class="col-md-4 mt-2">
                                            <div class="form-group form-input">
                                                <label class="form-label">Address 1</label>
                                                <input type="text" name="address1" id='address1' class="form-control"
                                                    placeholder="Enter Address 1" value="{{ $supplier->address_1 }}">
                                            </div>
                                        </div>
                                        <div class="col-md-4 mt-2">
                                            <div class="form-group form-input">
                                                <label class="form-label">Address 2</label>
                                                <input type="text" name="address2" id='address2' class="form-control"
                                                    placeholder="Enter Address 2" value="{{ $supplier->address_2 }}">
                                            </div>
                                        </div>
                                        <div class="col-md-4 mt-2">
                                            <div class="form-group form-input">
                                                <label class="form-label">City</label>
                                                <input type="text" name="city" id='city' class="form-control"
                                                    placeholder="Enter city" value="{{ $supplier->city }}">
                                            </div>
                                        </div>
                                        <div class="col-md-4 mt-2">
                                            <div class="form-group form-input">
                                                <label class="form-label">State</label>
                                                <input type="text" name="state" id='state' class="form-control"
                                                    placeholder="Enter Sate" value="{{ $supplier->state }}">
                                            </div>
                                        </div>
                                        <div class="col-md-4 mt-2">
                                            <div class="form-group form-input">
                                                <label class="form-label">Country</label>
                                                <input type="text" name="country" id='country' class="form-control"
                                                    placeholder="Enter Country" value="{{ $supplier->country }}">
                                            </div>
                                        </div>
                                        <div class="col-md-4 mt-2">
                                            <div class="form-group form-input">
                                                <label class="form-label">Zip Code</label>
                                                <input type="text" name="zip_code" id='zip_code'
                                                    class="form-control" placeholder="Enter Zipcode"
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
                    },
                },
                messages: {
                    company_name: {
                        required: true,
                        remote: {
                                url: "{{ admin_url('safety/ppe/supplier/unique') }}",
                                type: 'post',
                                data: {
                                    company_name: function() {
                                        return $('#company_name').val();
                                    },
                                    id: function() {
                                        return $('#id').val();
                                    },
                                     _token: "{{ csrf_token() }}",
                                    company_name: function() {
                                        return $('#company_name').val();
                                    }
                                }
                            },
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
