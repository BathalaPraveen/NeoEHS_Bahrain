@extends('admin.layouts.layout')
@section('title', __('training.emp_add'))
@section('pageurl', admin_url('trng/emp/list'))
@section('content')

<style>
    .input-group {
        display: flex;
        flex-wrap: nowrap;
        align-items: stretch;
        width: 100%;
    }

    .input-group .input-group-text {
        display: flex;
        align-items: center;
        padding: 0.375rem 0.75rem;
        font-size: 1rem;
        line-height: 1.5;
        white-space: nowrap;
    }

    .input-group .form-check-input {
        margin-top: 0 !important;
        margin-right: 0 !important;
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
                        <li class="breadcrumb-item" aria-current="page">{{ __('training.training_management') }}</li>
                        <li class="breadcrumb-item" aria-current="page">{{ __('common.master') }}</li>
                        <li class="breadcrumb-item" aria-current="page">{{ __('training.hse_induction') }}</li>
                        <li class="breadcrumb-item active" aria-current="page">{{ __('training.emp_add') }}</li>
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
                                        <h5 class="card-title">{{ __('training.emp_add') }}</h5>
                                    </div>
                                    <div class="ms-auto">
                                        <x-button-back href="{{ admin_url('trng/emp/list') }}"></x-button-back>

                                    </div>
                                </div>
                            </div>
                            <hr />
                            <form id="emloyeeadd" novalidate method="POST"
                                action="{{ admin_url('trng/emp/add/submit') }}" autocomplete="off" enctype="multipart/form-data">

                                <div class="p-4 border rounded">
                                    <div class="row g-3">

                                        @csrf

                                        <div class="row mt-3 ms-3">



                                            <div class="col-md-4 mb-3">
                                                <div class="form-group form-input">
                                                    <label class="form-label require">{{ __('common.emp_name') }}</label>
                                                    <input type="text" name="employee_name" id="employee_name"
                                                        class="form-control" placeholder="{{ __('common.enter_emp_name') }}">
                                                    <span class="invalid-feedback" id="employee_name_error"></span>
                                                </div>
                                            </div>

                                            <div class="col-md-4 mb-3">
                                                <div class="form-group form-input">
                                                    <label class="form-label require">{{ __('common.unit_name') }}</label>
                                                    <select name="unit_id" id="unit_id"
                                                        class=" form-control select2" style="width: 100%">
                                                        <option value="">{{ __('common.select_unit') }}</option>
                                                        @foreach ($unitList as $unit)
                                                        <option value="{{ encryptId($unit->id) }}">
                                                            {{ $unit->unit_name}}
                                                        </option>
                                                        @endforeach
                                                    </select>
                                                    <span class="invalid-feedback" id="unit_id_error"></span>
                                                </div>
                                            </div>
                                            <div class="col-md-4 mb-3">
                                                <div class="form-group form-input">
                                                    <label class="form-label require">{{ __('common.des_name') }}</label>
                                                    <select name="desid_id" id="desid_id"
                                                        class=" form-control select2" style="width: 100%">
                                                        <option value="">{{ __('common.select_des') }}</option>
                                                        @foreach ($desigList as $des)
                                                        <option value="{{ encryptId($des->id) }}">
                                                            {{ $des->designation}}
                                                        </option>
                                                        @endforeach
                                                    </select>
                                                    <span class="invalid-feedback" id="des_id_error"></span>
                                                </div>
                                            </div>
                                            <div class="col-md-4 form-input d-none">
                                                <label class="form-label require">{{ __('training.passport_residency_number') }}</label>
                                                <input
                                                    type="text"
                                                    name="passport_number"
                                                    id="passport_number"
                                                    class="form-control"
                                                    placeholder="{{ __('training.enter_passport_number') }}">
                                            </div>
                                            <div class="col-md-4 form-input d-none">
                                                <label class="form-label require">{{ __('training.passport_expiry_date_label') }}</label>
                                                <input
                                                    type="date"
                                                    name="passport_expiry_date"
                                                    id="passport_expiry_date"
                                                    class="form-control"
                                                    placeholder="{{ __('training.enter_passport_expiry') }}">
                                            </div>

                                            <div class="col-md-4 mt-2">
                                                <label class=" form-label mb-2 require">{{ __('training.upload_signature') }}</label>
                                                <div class="form-group form-input">
                                                    <div class="fileinput fileinput-new"
                                                        data-provides="fileinput">
                                                        <div class="fileinput-preview img-thumbnail"
                                                            data-trigger="fileinput"
                                                            style="width: 200px; height: 150px;">
                                                            <img
                                                                src="{{ asset('assets/images/photo.png') }}" />
                                                        </div>
                                                        <div style="margin-right: 5px;">
                                                            <span class="btn-file" style="display: inline-block;">
                                                                <span
                                                                    class="btn btn-sm btn-primary fileinput-new">{{ __('common.upload_attachment') }}</span>
                                                                <span
                                                                    class="btn btn-sm btn-warning fileinput-exists">{{ __('training.change') }}</span>
                                                                <input type="file" name="useeafterfix"
                                                                    class="form-control useeafterfix"
                                                                    accept="image/*"><br>
                                                                <span class="text-danger useeafterfix_error"
                                                                    style="font-size: 12px;"></span>
                                                        </div>
                                                    </div>
                                                    <span class="error fileuploaderror"></span>
                                                </div><br>
                                            </div>

                                        </div>

                                    </div>
                                </div>
                                <div class="row card-bottom d-flex">
                                    <div class="col-12 mb-3 text-center">
                                        <hr>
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

        $("input[name='useeafterfix']").on('change', function(event) {
            let file = event.target.files[0];
            if (!file) return;

            let reader = new FileReader();
            reader.onload = function(e) {
                $(".fileinput-preview img")
                    .attr("src", e.target.result)
                    .show();
            };
            reader.readAsDataURL(file);
        });

    });
    $(function() {


        $.validator.addMethod("imageOnly", function(value, element) {
            if (this.optional(element)) return true;

            if (!element.files || !element.files.length) return false;

            let file = element.files[0];
            let allowedTypes = ['image/png', 'image/jpeg', 'image/jpg'];

            return allowedTypes.includes(file.type);
        }, "{{ __('training.val_image_valid_file') }}");



        $('#emloyeeadd').validate({
            rules: {
                employee_name: {
                    required: true,
                    minlength: 3,
                    remote: {
                        url: "{{ admin_url('trng/emp/unique') }}",
                        type: "post",
                        data: {
                            employee_name: function() {
                                return $('#employee_name').val();
                            },
                            unit_id: function() {
                                return $('#unit_id').val();
                            },
                            desid_id: function() {
                                return $('#desid_id').val();
                            },
                            id: function() {
                                return $('#id').val();
                            },
                            _token: "{{ csrf_token() }}"
                        }
                    }
                },
                unit_id: {
                    required: true
                },
                desid_id: {
                    required: true
                },
                passport_number: {
                    required: true,
                    number: true
                },
                passport_expiry_date: {
                    required: true
                },
                useeafterfix: {
                    required: true,
                    imageOnly: true
                }
            },
            messages: {
                employee_name: {
                    required: "{{ __('training.val_emp_name_required') }}",
                    minlength: "{{ __('training.val_min_3_chars_required') }}",
                    remote: "{{ __('training.val_emp_already_exists') }}"

                },
                unit_id: {
                    required: "{{ __('training.val_select_unit') }}"
                },
                desid_id: {
                    required: "{{ __('training.val_select_designation') }}"
                },
                passport_number: {
                    required: "{{ __('training.val_passport_required') }}"
                },
                passport_expiry_date: {
                    required: "{{ __('training.val_passport_expiry_required') }}"
                },
                useeafterfix: {
                    required: "{{ __('training.upload_signature') }}"
                }
            },
            highlight: function(element) {
                $(element).addClass('is-invalid');
            },
            unhighlight: function(element) {
                $(element).removeClass('is-invalid');
            },
            errorPlacement: function(error, element) {
                if (element.hasClass('select2')) {
                    error.insertAfter(element.next('.select2-container'));
                } else {
                    error.insertAfter(element);
                }
                error.addClass('invalid-feedback');
            },
            submitHandler: function(form) {
                form.submit();
            }
        });


    });
</script>
@endpush