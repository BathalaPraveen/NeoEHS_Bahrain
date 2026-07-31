@extends('admin.layouts.layout')

@section('title', __('ptw.add_hiwp'))
@section('pageurl', admin_url('ptw/hiwt_list'))

@section('content')

    <div class="main-content app-content">
        <div class="container-fluid">

            <!-- Breadcrumb -->
            <div class="card page-breadcrumb d-none d-sm-flex p-2 mb-3">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb mb-0 p-0">
                        <li class="breadcrumb-item">
                            <a href="{{ admin_url('home') }}"><i class="bx bx-home-alt"></i></a>
                        </li>
                        <li class="breadcrumb-item">{{ __('ptw.ptw') }}</li>
                        <li class="breadcrumb-item">{{ __('ptw.master') }}</li>
                        <li class="breadcrumb-item"><a
                                href="{{ admin_url('ptw/hiwt_list') }}">{{ __('ptw.hiwp_risk_control') }}</a></li>
                        <li class="breadcrumb-item active">{{ __('ptw.add_hiwp') }}</li>
                    </ol>
                </nav>
            </div>

            <div class="card mainCard border-top border-0 border-4 border-primary">
                <div class="card-body">

                    <!-- Header -->
                    <div class="card-header bg-white">
                        <div class="d-flex align-items-center">
                            <h5 class="card-title mb-0">{{ __('ptw.add_hiwp_risk_control') }}</h5>
                            <div class="ms-auto">
                                <x-button-back href="{{ admin_url('ptw/hiwt_list') }}"></x-button-back>
                            </div>
                        </div>
                    </div>

                    <hr>

                    <!-- Form -->
                    <form method="POST" action="{{ admin_url('ptw/hiwt_submit') }}" id="HIWTAddForm">
                        @csrf

                        <div class="row g-3 border rounded p-3">

                            <div class="col-md-12">
                                <label class="form-label fw-bold">
                                    {{ __('ptw.col_risk_control_measures') }} <span class="text-danger">*</span>
                                </label>
                                <textarea name="precaution" id="precaution" class="form-control"
                                    placeholder="{{ __('ptw.placeholder_risk_measures') }}"></textarea>
                            </div>

                            <div class="col-md-4">
                                <label class="form-label fw-bold">
                                    {{ __('ptw.required_status') }} <span class="text-danger">*</span>
                                </label>
                                <select name="required_status" class="form-control select2">
                                    <option value="">{{ __('ptw.select_mandatory') }}</option>
                                    <option value="1">{{ __('common.yes') }}</option>
                                    <option value="0">{{ __('common.no') }}</option>
                                </select>
                            </div>

                        </div>

                        <div class="text-center mt-4">
                            <x-button-submit />
                        </div>

                    </form>

                </div>
            </div>

        </div>
    </div>

@stop
@push('script')
    <script type="text/javascript" nonce="projectcab">
        /* =========================
           CKEDITOR (same pattern as example)
        ========================= */
        CKEDITOR.replace('precaution', {
            toolbar: [{
                    name: 'basicstyles',
                    items: ['Bold', 'Italic', 'Underline', 'Strike', 'RemoveFormat', 'Subscript', 'Superscript']
                },
                {
                    name: 'paragraph',
                    items: ['NumberedList', 'BulletedList']
                },
                {
                    name: 'colors',
                    items: ['TextColor']
                }
            ],
            height: 180
        });

        $.validator.setDefaults({
            ignore: []
        });

        $(document).ready(function() {

            /* =========================
               FORM VALIDATION
            ========================= */
            $('#HIWTAddForm').validate({
                ignore: [],
                rules: {
                    precaution: {
                        required: function() {
                            return CKEDITOR.instances['precaution'].getData().trim() === '';
                        },
                        minlength: 5
                    },
                    required_status: {
                        required: true
                    }
                },
                messages: {
                    precaution: {
                        required: "{{ __('ptw.val_risk_control_required') }}",
                        minlength: "{{ __('ptw.val_min_five_chars') }}"
                    },
                    required_status: {
                        required: "{{ __('ptw.val_select_required_status') }}"
                    }
                },
                errorElement: 'span',
                errorPlacement: function(error, element) {
                    error.addClass('invalid-feedback');
                    element.closest('.col-md-12, .col-md-4').append(error);
                },
                highlight: function(element) {
                    $(element).addClass('is-invalid');
                },
                unhighlight: function(element) {
                    $(element).removeClass('is-invalid');
                },
                submitHandler: function(form) {
                    CKEDITOR.instances['precaution'].updateElement();
                    form.submit();
                }
            });

            /* =========================
               CKEDITOR CHANGE VALIDATION
            ========================= */
            CKEDITOR.instances['precaution'].on('change', function() {
                $('#precaution').valid();
            });

        });
    </script>
@endpush
