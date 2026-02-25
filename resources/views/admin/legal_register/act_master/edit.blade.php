@extends('admin.layouts.layout')
@section('title', 'Act Master Edit')
@section('pageurl', admin_url('legal-register/masters/act-master/edit'))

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
                            <li class="breadcrumb-item" aria-current="page">Legal Register</li>
                            <li class="breadcrumb-item" aria-current="page">Act Master</li>
                            <li class="breadcrumb-item active" aria-current="page">Act Master Edit</li>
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
                                            <h5 class="card-title">Act Master Edit</h5>
                                        </div>
                                        <div class="ms-auto">

                                            <x-button-back
                                                href="{{ admin_url('legal-register/masters/act-master/list') }}"></x-button-back>
                                        </div>
                                    </div>
                                </div>
                                <hr />
                                <form id="legal-register-act-master_edit" novalidate method="POST"
                                    action="{{ admin_url('legal-register/masters/act-master/edit/submit') }}"
                                    autocomplete="off">

                                    <div class="p-4 border rounded">
                                        <div class="row g-3">

                                            @csrf
                                            <div class="row g-3"> <input type="hidden" name="id" id="id"
                                                    value="{{ encryptId($actmaster->id) }}">

                                                <div class="col-md-4 mb-3 form-input">
                                                    <label for="act_id" class="form-label require">
                                                        Act ID</label>
                                                    <input type="text" name="act_id" class="form-control" id="act_id"
                                                        value="{{ $actmaster->act_id }}" readonly required>
                                                </div>

                                                <div class="col-md-4 mb-3 form-input">
                                                    <label for="act_name" class="form-label require">Act Name</label>
                                                    <input type="text" name="act_name" class="form-control"
                                                        id="act_name" value="{{ $actmaster->act_name }}">
                                                </div>

                                                <div class="col-md-12 mb-3 form-input">
                                                    <label for="description" class="form-label ">Description</label>
                                                    <textarea name="description" class="form-control" id="description" rows="3">{{ $actmaster->description }}</textarea>
                                                </div>

                                            </div>
                                        </div>
                                    </div>
                                    <div class="row card-bottom d-flex">
                                        <div class="col-12 mt-2 mb-3 text-end">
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

            $.validator.addMethod("validChars", function(value, element) {
                return this.optional(element) || /^[A-Za-z0-9\-_'"() ]+$/.test(value);
            }, "This field must be alphanumeric and may include -, _, ', \", (), and space");

            $('#legal-register-act-master_edit').validate({
                rules: {
                    act_name: {
                        required: true,
                        minlength: 3,
                        maxlength: 100,
                        validChars: true,
                        remote: {
                            url: '{{ admin_url('legal-register/masters/act-master/unique') }}',
                            type: 'post',
                            data: {
                                _token: "{{ csrf_token() }}",
                                act_name: function() {
                                    return $('#act_name').val();
                                },
                                id: function() {
                                    return $('#id').val();
                                }
                            }
                        }
                    },
                    description: {
                        minlength: 3,
                        maxlength: 5000,
                        validChars: true
                    }
                },
                messages: {
                    act_name: {
                        required: "Act Name is required",
                        minlength: "Act Name must be at least 3 characters long",
                        maxlength: "Act Name must be at least 100 characters long",
                        remote: "Act Name already exists",
                        validChars: "Act Name must be alphanumeric and may include -, _, ', \", (), and space"
                    },
                    description: {
                        minlength: "Description must be at least 3 characters long",
                        maxlength: "Description must be at least 5000 characters long",
                        validChars: "Description must be alphanumeric and may include -, _, ', \", (), and space"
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
                }
            });
        });
    </script>
@endpush
