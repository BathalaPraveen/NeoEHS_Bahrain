@extends('admin.layouts.layout')
@section('title', __('policy.policy_type_edit'))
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
                        <li class="breadcrumb-item" aria-current="page">{{ __('commmon.master') }}</li>
                        <li class="breadcrumb-item" aria-current="page">{{ __('policy.policy_type') }}</li>
                        <li class="breadcrumb-item active" aria-current="page">{{ __('policy.policy_type_edit') }}</li>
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
                                        <h5 class="card-title">{{ __('policy.policy_type_edit') }}</h5>
                                    </div>
                                    <div class="ms-auto">
                                        <x-button-back href="{{ admin_url('policy/policy_type') }}"></x-button-back>
                                    </div>
                                </div>
                            </div>
                            <hr />
                            <form id="policytypeedit" novalidate method="POST"
                                action="{{ admin_url('policy/policy_type/update') }}" autocomplete="off">
                                <div class="p-4 border rounded">
                                    <div class="row g-3">
                                        @csrf
                                    <input type="hidden" name="id" id="id" value="{{ encryptId($poli_type->id) }}">
                                        <div class="row">
                                            <div class="col-md-4 mt-3">
                                                <div class="form-group form-input">
                                                    <label class="form-label require">{{ __('policy.category') }}</label>
                                                        <select name="edit_category" id="edit_category"
                                                            class=" form-control select2" style="width: 100%">
                                                            <option value="">{{ __('policy.select_category') }}</option>
                                                            @foreach ($CategoryList as $cat)
                                                            <option @if ($poli_type->category == $cat->id) selected @endif value="{{ encryptId($cat->id) }}">
                                                                {{ $cat->category }}</option>
                                                            @endforeach
                                                        </select>
                                                    <span class="invalid-feedback" id="category_error"></span>
                                                </div>
                                            </div>
                                            <div class="col-md-4 mt-3">
                                                <div class="form-group form-input">
                                                    <label class="form-label require">{{ __('policy.policy_type') }}</label>
                                                    <input type="text" name="edit_policy_type" id="edit_policy_type"
                                                        class="form-control" placeholder="Policy Type" value="{{ $poli_type->policy_type }}">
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
             $.validator.addMethod("pattern", function(value, element, param) {
            if (this.optional(element)) return true;
            if (typeof param === "string") param = new RegExp(param);
            return param.test(value);
        }, "Invalid format.");
            $(document).on('click', '#resetform', function() {
                $('#policytypeedit .select2').val('');
                $('#policytypeedit .select2').trigger('change');
                setTimeout(function() {
                    table.draw();
                }, 150);
            });
            $('#policytypeedit').validate({
                rules: {
                    edit_category: {
                        required: true,
                    },
                    edit_policy_type: {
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
                                    return $('#edit_policy_type').val();
                                },
                                category: function() {
                                    return $('#edit_category').val();
                                },
                                id: function() {
                                    return $('#id').val();
                                },
                            }
                        }
                    },
                },
                messages: {
                    edit_category: {
                        required: "{{ __('Category is Required') }}",
                    },
                    edit_policy_type: {
                        required: "{{ __('Policy Type is Required') }}",
                        minlength: "{{ __('common.validate_min_length') }}",
                        maxlength: "Maximum Characters should not exceed 20",
                        pattern: "The first three characters must be alphanumeric.",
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
                    validator.errorList.forEach(function(error) {
                    });
                }
            });
        });
</script>
@endpush
