@extends('admin.layouts.layout')
@section('title', __('policy.policy_type_add'))
@section('pageurl', admin_url('policy/policy_type/add'))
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
                        <li class="breadcrumb-item" aria-current="page">{{ __('common.master') }}</li>
                        <li class="breadcrumb-item" aria-current="page">{{ __('policy.policy_type') }}</li>
                        <li class="breadcrumb-item active" aria-current="page">{{ __('policy.policy_type_add') }}</li>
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
                                        <h5 class="card-title">{{ __('policy.policy_type_add') }}</h5>
                                    </div>
                                    <div class="ms-auto">
                                        <x-button-back href="{{ admin_url('policy/policy_type') }}"></x-button-back>
                                    </div>
                                </div>
                            </div>
                            <hr />
                            <form id="policytypeadd" novalidate method="POST"
                                action="{{ admin_url('policy/policy_type/add/submit') }}" autocomplete="off">
                                <div class="p-4 border rounded">
                                    <div class="row g-3">
                                        @csrf
                                        <div class="row">
                                            <div class="col-md-4 mt-3">
                                                <div class="form-group form-input">
                                                    <label class="form-label require">{{ __('policy.category') }}</label>
                                                    <select name="category" id="category"
                                                        class=" form-control select2" style="width: 100%">
                                                        <option value="">{{ __('policy.select_category') }}</option>
                                                        @foreach ($CategoryList as $cat)
                                                        <option value="{{ encryptId($cat->id) }}">
                                                            {{ $cat->category }}
                                                        </option>
                                                        @endforeach
                                                    </select>
                                                    <span class="invalid-feedback" id="category_error"></span>
                                                </div>
                                            </div>
                                            <div class="col-md-4 mt-3">
                                                <div class="form-group form-input">
                                                    <label class="form-label require">{{ __('policy.policy_type') }}</label>
                                                    <input type="text" name="policy_type" id="policy_type"
                                                        class="form-control" placeholder="{{ __('policy.policy_type') }}">
                                                    <span class="invalid-feedback" id="policy_type_error"></span>
                                                </div>
                                            </div>
                                            <div class="col-md-12 mt-3 d-flex align-items-end justify-content-center">
                                                <x-button-submit></x-button-submit>
                                            </div>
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
        $.validator.addMethod(
            "pattern",
            function(value, element, regex) {
                if (this.optional(element)) {
                    return true;
                }
                return regex.test(value);
            },
            "Invalid format"
        );
        $(document).on('click', '#resetform', function() {
            $('#policytypeadd .select2').val('');
            $('#policytypeadd .select2').trigger('change');
            setTimeout(function() {
                table.draw();
            }, 150);
        });
        $('#policytypeadd').validate({
            rules: {
                category: {
                    required: true,
                },
                policy_type: {
                    required: true,
                    minlength: 3,
                    maxlength: 20,
                    pattern: /^[a-zA-Z0-9]{3}[a-zA-Z0-9\s\-_'"()]*$/,
                    remote: {
                        url: "{{ admin_url('policy/policy_type/unique') }}",
                        type: 'post',
                        data: {
                            _token: "{{ csrf_token() }}",
                            policy_type: function() {
                                return $('#policy_type').val();
                            },
                            category: function() {
                                return $('#category').val();
                            },
                        }
                    }
                },
            },
            messages: {
                category: {
                    required: "{{ __('Category Name is Required') }}",
                },
                policy_type: {
                    required: "{{ __('Policy Type is Required') }}",
                    minlength: "{{ __('common.validate_min_length') }}",
                    maxlength: "{{ __('policy.max_char_20') }}",
                    pattern: "{{ __('policy.first_three_alphanumeric') }}",
                    remote: "{{ __('Policy Type should be unique') }}"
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
