@extends('admin.layouts.layout')

@section('title', __('ptw.add_hwp'))
@section('pageurl', admin_url('ptw/hwp_list'))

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
                        <li class="breadcrumb-item active"> <a
                                href="{{ admin_url('ptw/hwp_list') }}">{{ __('ptw.hwp_risk_control_measures') }}</a></li>
                        <li class="breadcrumb-item active">{{ __('ptw.add_hwp') }}</li>
                    </ol>
                </nav>
            </div>

            <div class="card mainCard border-top border-0 border-4 border-primary">
                <div class="card-body">

                    <!-- Header -->
                    <div class="card-header bg-white">
                        <div class="d-flex align-items-center">
                            <h5 class="card-title mb-0">{{ __('ptw.add_hwp') }}</h5>
                            <div class="ms-auto">
                                <x-button-back href="{{ admin_url('ptw/hwp_list') }}"></x-button-back>
                            </div>
                        </div>
                    </div>

                    <hr>

                    <!-- Form -->
                    <form method="POST" action="{{ admin_url('ptw/hwp_submit') }}" id="HWPAddForm">
                        @csrf

                        <div class="row g-3 border rounded p-3">

                            <div class="col-md-12">
                                <label class="form-label fw-bold">
                                    {{ __('ptw.label_risk_control_measures') }}<span class="text-danger">*</span>
                                </label>
                                <textarea name="precaution" id="precaution" class="form-control"
                                    placeholder="{{ __('ptw.placeholder_risk_measures') }}"></textarea>
                            </div>

                            <div class="col-md-4">
                                <label class="form-label fw-bold">
                                    {{ __('ptw.label_required_status') }} <span class="text-danger">*</span>
                                </label>
                                <select name="required_status" class="form-control select2">
                                    <option value="">{{ __('ptw.select_mandatory') }}</option>
                                    <option value="1">{{ __('ptw.option_yes') }}</option>
                                    <option value="0">{{ __('ptw.option_no') }}</option>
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
            $('#HWPAddForm').validate({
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
                        minlength: "{{ __('ptw.min_5_char') }}"
                    },
                    required_status: {
                        required: "{{ __('ptw.val_required_status') }}"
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
