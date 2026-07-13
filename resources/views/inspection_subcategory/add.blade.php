@extends('admin.layouts.layout')
@section('title', __('safety_inspection_management.add_sub_category'))
@section('pageurl', admin_url('inspection_subcategory/list'))
@section('content')
    <style>
        .invalid-input {
            border: 1px solid red;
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
                            <li class="breadcrumb-item">{{ __('safety_inspection_management.inspection_management') }}</li>
                            <li class="breadcrumb-item">{{ __('safety_inspection_management.master') }}</li>
                            <li class="breadcrumb-item active"><a href="{{ admin_url('inspection_subcategory/list') }}">{{ __('safety_inspection_management.sub_category_list') }}</a></li>
                            <li class="breadcrumb-item active" aria-current="page">{{ __('safety_inspection_management.add_sub_category') }}</li>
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
                                            <h5 class="card-title">{{ __('safety_inspection_management.add_sub_category') }}</h5>
                                        </div>
                                        <div class="ms-auto">
                                            <x-button-back
                                                href="{{ admin_url('inspection_subcategory/list') }}"></x-button-back>
                                        </div>
                                    </div>
                                </div>
                                <hr />
                                <form id="subcategoryadd" novalidate method="POST"
                                    action="{{ admin_url('inspection_subcategory/add/submit') }}" autocomplete="off"
                                    enctype="multipart/form-data" novalidate>
                                    @csrf
                                    <div class="row m-2">
                                        <div class="col-md-4 m-3">
                                            <div class="form-group form-input">
                                                <label class="form-label require">{{ __('safety_inspection_management.category') }}</label>
                                                <select name="category" id="category" class=" form-control select2"
                                                    style="width: 100%">
                                                    <option value="">{{ __('safety_inspection_management.select_category_msg') }}</option>
                                                    @foreach ($categoryList as $category)
                                                        <option value="{{ encryptId($category->id) }}">
                                                            {{ $category->category }}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>
                                        <div class="row g-3 border rounded m-2 p-2 pb-4" id="subcat-section">
                                            <div class="container-bg p-9 d-flex justify-content-between align-items-center p-2 mb-2"
                                                id="card-header-box">

                                                <h5>
                                                    {{ __('safety_inspection_management.sub_category') }}</h5>
                                                <span class="btn btn-xs btn-success float-end addMorcerti" id="">
                                                    <i class="fa fa-plus-square"></i> {{ __('safety_inspection_management.add_more') }}
                                                </span>
                                            </div>
                                            <div class="col-md-12 mt-3 subcat-box">
                                                <div class="d-flex position-relative gap-2">
                                                    <div class="flex-grow-1">
                                                        <input type="text" name="subcategory[1]"
                                                            class="form-control subcat-field"
                                                            placeholder="{{ __('safety_inspection_management.enter_subcategory') }}">

                                                    </div>
                                                    <button type="button" class="btn btn-danger delete-subcat"
                                                        style="height: 100%;">
                                                        <i class="fa fa-trash"></i>
                                                    </button>
                                                </div>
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
        jQuery.validator.addMethod("firstcharletter", function(value, element) {

            return this.optional(element) || /^[A-Za-z]/.test(value);

        }, "{{ __('safety_inspection_management.first_char_letter') }}");

        $.validator.addMethod("uniqueSubCatInForm", function(value, element) {

            let currentVal = value.trim().toLowerCase();
            let isDuplicate = false;

            $('input[name^="subcategory["]').not(element).each(function() {
                if ($(this).val().trim().toLowerCase() === currentVal) {
                    isDuplicate = true;
                    return false;
                }
            });

            return !isDuplicate;

        }, "{{ __('safety_inspection_management.subcategory_duplicate') }}");

        $(document).ready(function() {
            $(document).on('submit', '#subcategoryadd', function(e) {
                e.preventDefault();
            });
            $('#subcategoryadd').validate({
                rules: {
                    category: {
                        required: true,
                    },
                    'subcategory[1]': {
                        required: true,
                        minlength: 3,
                        maxlength: 20,
                        uniqueSubCatInForm: true,
                        normalizer: function (value) {
                            return $.trim(value);
                        },
                        remote: {
                            url: "{{ admin_url('inspection_subcategory/unique') }}",
                            type: "post",
                            data: {
                                _token: "{{ csrf_token() }}",
                                subcategory: function () {
                                    return $('input[name="subcategory[1]"]').val();
                                },
                                category: function () {
                                    return $('#category').val();
                                }
                            }
                        }
                    },
                },
                messages: {
                    category: {
                        required: "{{ __('safety_inspection_management.category_required') }}",
                    },
                    'subcategory[1]': {
                        required: "{{ __('safety_inspection_management.subcategory_required') }}",
                        minlength: "{{ __('safety_inspection_management.subcategory_min') }}",
                        maxlength: "{{ __('safety_inspection_management.subcategory_max') }}",
                        remote: "{{ __('safety_inspection_management.subcategory_exists') }}"
                    },
                },
                errorElement: 'span',
                errorPlacement: function(error, element) {
                    error.addClass('invalid-feedback');
                    if (element.closest('.form-input').length) {
                        element.closest('.form-input').append(error);
                    } else {
                        error.insertAfter(element);
                    }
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

            // Add More Subcategories
            var id = 1;
            $('.addMorcerti').click(function() {
                id++;
                let inputGroup = `
                    <div class="col-md-12 mt-3 subcat-box">
                        <div class="d-flex position-relative gap-2">
                            <div class="flex-grow-1">
                                <input type="text" name="subcategory[${id}]" class="form-control subcat-field" placeholder="{{ __('safety_inspection_management.enter_subcategory') }}">
                                <input type="hidden" name="sub_cat_id[${id}]">
                            </div>
                            <button type="button" class="btn btn-danger delete-subcat" style="height: 100%;">
                                <i class="fa fa-trash"></i>
                            </button>
                        </div>
                    </div>
                `;
                $('#subcat-section').append(inputGroup);
                $(`input[name="subcategory[${id}]"]`).rules("add", {
                    required: true,
                    minlength: 3,
                    maxlength: 20,
                    uniqueSubCatInForm: true,
                    normalizer: function (value) {
                        return $.trim(value);
                    },
                    remote: {
                        url: "{{ admin_url('inspection_subcategory/unique') }}",
                        type: "post",
                        data: {
                            _token: "{{ csrf_token() }}",
                            sub_cat: function () {
                                return $(`input[name="subcategory[${id}]"]`).val();
                            },
                            category: function () {
                                return $('#category').val();
                            }
                        }
                    },
                    messages: {
                        required: "{{ __('safety_inspection_management.subcategory_required') }}",
                        minlength: "{{ __('safety_inspection_management.subcategory_min') }}",
                        maxlength: "{{ __('safety_inspection_management.subcategory_max') }}",
                        remote: "{{ __('safety_inspection_management.subcategory_exists') }}"
                    }
                });
            });

            $(document).on('click', '.delete-subcat', function() {
                if ($('.subcat-box').length > 1) {
                    $(this).closest('.subcat-box').remove();
                } else {
                    Swal.fire({
                        icon: 'warning',
                        title: "{{ __('safety_inspection_management.at_least_one_subcategory') }}",
                        cancelButtonColor: '#d33',
                        confirmButtonText: "{{ __('common.ok') }}"

                    });
                }
            });
        });
    </script>
@endpush
