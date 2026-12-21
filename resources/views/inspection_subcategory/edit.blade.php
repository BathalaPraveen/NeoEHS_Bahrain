@extends('admin.layouts.layout')
@section('title', __('safety_inspection_management.edit_sub_category'))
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
                            <li class="breadcrumb-item active" aria-current="page">{{ __('safety_inspection_management.edit_sub_category') }}</li>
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
                                            <h5 class="card-title">{{ __('safety_inspection_management.edit_sub_category') }}</h5>
                                        </div>
                                        <div class="ms-auto">
                                            <x-button-back
                                                href="{{ admin_url('inspection_subcategory/list') }}"></x-button-back>
                                        </div>
                                    </div>
                                </div>
                                <hr />
                                <form id="subcategoryadd" novalidate method="POST"
                                    action="{{ admin_url('inspection_subcategory/update') }}" autocomplete="off"
                                    enctype="multipart/form-data" novalidate>
                                    @csrf
                                    <div class="row m-2">
                                        <div class="col-md-4 mb-2">
                                            <div class="form-group form-input">
                                                <label class="form-label require">{{ __('safety_inspection_management.category') }}</label>
                                                <select name="category" id="category" class=" form-control select2"
                                                    style="width: 100%">
                                                    <option value="">{{ __('safety_inspection_management.select_insp_category') }}</option>
                                                    @foreach ($categoryList as $category)
                                                        <option value="{{ encryptId($category->id) }}"
                                                            {{ encryptId($category->id) == encryptId($subcategories[0]->fk_category_id) ? 'selected' : '' }}>
                                                            {{ $category->category }}</option>
                                                    @endforeach
                                                </select>
                                                <span class="text-danger category_error" style="font-size: 12px;"></span>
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
                                            <div class="subcategories">
                                                @php $count = 1; @endphp
                                                @foreach ($subcategories as $subcategory)
                                                    <div class="col-md-12 subcategory_row d-flex align-items-center mb-2">
                                                        <div class="form-group form-input flex-grow-1 me-2">
                                                            <input type="hidden" name="subcategory_id[{{ $count }}]"
                                                                value="{{ $subcategory->id }}">
                                                            <input type="text" name="subcategory[{{ $count }}]"
                                                                value="{{ $subcategory->subcategory }}"
                                                                class="form-control subcategory"
                                                                placeholder="{{ __('safety_inspection_management.enter_subcategory_name') }}">
                                                            <span class="text-danger subcategory_error"
                                                                style="font-size: 12px;"></span>
                                                        </div>
                                                        <button type="button" class="btn btn-danger delete-subcat"
                                                            style="height: 100%;">
                                                            <i class="fa fa-trash"></i>
                                                        </button>
                                                    </div>
                                                    @php $count++; @endphp
                                                @endforeach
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
            $('#subcategoryadd').validate({
                rules: {
                    category: {
                        required: true
                    }
                },
                messages: {
                    category: {
                        required: "{{ __('safety_inspection_management.category_required') }}"
                    }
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
                highlight: function(element) {
                    $(element).addClass('is-invalid');
                },
                unhighlight: function(element) {
                    $(element).removeClass('is-invalid');
                },
                submitHandler: function(form) {
                    form.submit();
                }
            });
            $('input[name^="subcategory["]').each(function() {
                $(this).rules("add", {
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
                                return $(this).val();
                            }.bind(this),
                            category: function () {
                                return $('#category').val();
                            },
                            id: function () {
                                return $(this).closest('.form-input')
                                    .find('input[name^="subcategory_id"]').val();
                            }.bind(this)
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
            // Add More Subcategories
            var id = $('input[name^="subcategory["]').length; // count existing ones
            $('.addMorcerti').click(function() {
                id++;
                let inputGroup = `
                    <div class="col-md-12 mt-3 subcat-box">
                        <div class="d-flex position-relative gap-2">
                            <div class="flex-grow-1 form-input">
                                <input type="text" name="subcategory[${id}]" class="form-control subcat-field" placeholder="{{ __('safety_inspection_management.enter_subcategory') }}">
                                <input type="hidden" name="subcategory_id[${id}]">
                                <span class="text-danger subcategory_error" style="font-size: 12px;"></span>
                            </div>
                            <button type="button" class="btn btn-danger delete-subcat" style="height: 100%;">
                                <i class="fa fa-trash"></i>
                            </button>
                        </div>
                    </div>
                `;
                $('.subcategories').append(inputGroup);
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
                            subcategory: function () {
                                return $(this).val();
                            }.bind(this),
                            category: function () {
                                return $('#category').val();
                            },
                            id: function () {
                                return $(this).closest('.form-input')
                                    .find('input[name^="subcategory_id"]').val();
                            }.bind(this)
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
            $(document).on('click', '.delete-subcat', function(e) {
                e.preventDefault();
                var row = $(this).closest('.subcategory_row, .subcat-box');
                var subcategoryId = row.find('input[name^="subcategory_id"]').val();
                var totalRows = $('.subcategory_row, .subcat-box').length;
                if (totalRows > 1) {
                    if (subcategoryId) {
                        // Record exists in DB → confirm delete
                        Swal.fire({
                            title: "{{ __('common.are_you_sure') }}",
                            text: "{{ __('safety_inspection_management.delete_subcategory_confirm') }}",
                            icon: "warning",
                            showCancelButton: true,
                            confirmButtonClass: "btn-success",
                            cancelButtonColor: '#d33',
                            confirmButtonText: "{{ __('common.yes') }}",
                            cancelButtonText: "{{ __('common.no') }}",
                        }).then((result) => {
                            if (result.isConfirmed) {
                                $.ajax({
                                    url: "{{ admin_url('inspection_subcategory/delete_subcategory') }}",
                                    type: 'post',
                                    headers: {
                                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr(
                                            'content')
                                    },
                                    data: {
                                        id: subcategoryId
                                    },
                                    success: function(response) {
                                        row.remove();
                                        Swal.fire({
                                            icon: 'success',
                                            title: response.msg,
                                            toast: true,
                                            position: 'top-end',
                                            timer: 3000,
                                            showConfirmButton: false
                                        });
                                    }
                                });
                            }
                        });
                    } else {
                        row.remove();
                    }
                } else {
                    Swal.fire({
                        title: "{{ __('common.warning') }}",
                        text: "{{ __('safety_inspection_management.at_least_one_record') }}",
                        icon: "warning",
                        confirmButtonClass: "btn-primary",
                        confirmButtonText: "{{ __('common.ok') }}"
                    });
                }
            });
        });
    </script>
@endpush
