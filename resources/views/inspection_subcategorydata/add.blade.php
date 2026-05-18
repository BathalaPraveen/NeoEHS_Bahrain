@extends('admin.layouts.layout')
@section('title', 'Add Sub Category Data')
@section('pageurl', admin_url('inspection_subcategorydata/list'))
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
                            <li class="breadcrumb-item">Inspection Management</li>
                            <li class="breadcrumb-item">Master</li>
                            <li class="breadcrumb-item active"><a href="{{ admin_url('inspection_subcategorydata/list') }}">Sub Category List</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Add Sub Category Data</li>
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
                                            <h5 class="card-title">Add Sub Category Data</h5>
                                        </div>
                                        <div class="ms-auto">
                                            <x-button-back
                                                href="{{ admin_url('inspection_subcategorydata/list') }}"></x-button-back>
                                        </div>
                                    </div>
                                </div>
                                <hr />
                                <form id="subcategorydataadd" novalidate method="POST"
                                    action="{{ admin_url('inspection_subcategorydata/add/submit') }}" autocomplete="off"
                                    enctype="multipart/form-data" novalidate>
                                    @csrf
                                    <div class="row g-3 border rounded m-2 p-2 pb-4">
                                        <div class="col-md-4 mb-3">
                                                <div class="form-group form-input">
                                                    <label
                                                        class="form-label require">Category</label>
                                                    <select name="category" id="category"
                                                        class=" form-control select2" style="width: 100%">
                                                        <option value="">Select Category
                                                        </option>
                                                        @foreach ($categoryList as $category)
                                                            <option value="{{ encryptId($category->id) }}">
                                                                {{ $category->category }}</option>
                                                        @endforeach
                                                    </select>
                                                    <span class="text-danger category_error"
                                                        style="font-size: 12px;"></span>
                                                </div>
                                            </div>
                                            <div class="col-md-4 mb-3">
                                                <div class="form-group form-input">
                                                    <label
                                                        class="form-label require">Sub Category</label>
                                                    <select name="subcategory" id="subcategory"
                                                        class=" form-control select2" style="width: 100%">
                                                        <option value="">Select Sub Category
                                                        </option>

                                                    </select>
                                                    <span class="text-danger subcategory_error"
                                                        style="font-size: 12px;"></span>
                                                </div>
                                            </div>
                                            <div class="container-bg p-9 d-flex justify-content-between align-items-center p-2 mb-2"
                                                id="card-header-box">

                                                <h5>
                                                    Sub Category Data</h5>
                                                <span class="btn btn-xs btn-success float-end addMorcerti" id="">
                                                    <i class="fa fa-plus-square"></i> Add More
                                                </span>
                                            </div>
                                            <div id="subcat-section">
                                                <div class="col-md-12 mt-3 subcat-box">
                                                    <div class="d-flex position-relative gap-2">
                                                        <div class="flex-grow-1 form-input">
                                                            <input type="text" name="subcategorydata[1]"
                                                                class="form-control subcat-field"
                                                                placeholder="Enter SubCategory data">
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
        jQuery.validator.addMethod("firstcharletter", function(value, element) {
            return this.optional(element) || /^[A-Za-z]/.test(value);
        }, "First character must be a letter");
      $(document).ready(function() {
            $('#resetform').on('click', function(e) {
                e.preventDefault();
                location.reload();
            });
        });
        $.validator.addMethod("uniqueSubCatDataInForm", function(value, element) {

            let currentVal = value.trim().toLowerCase();
            let isDuplicate = false;

            $('input[name^="subcategorydata["]').not(element).each(function() {
                if ($(this).val().trim().toLowerCase() === currentVal) {
                    isDuplicate = true;
                    return false;
                }
            });

            return !isDuplicate;

        }, "Duplicate Sub Category Data in the form");
        $(document).ready(function() {
            $('#subcategorydataadd').validate({
                rules: {
                    category: {
                        required: true
                    },
                    subcategory: {
                        required: true
                    },
                    'subcategorydata[1]': {
                        required: true,
                        minlength: 3,
                        maxlength: 20,
                        uniqueSubCatDataInForm: true,
                        normalizer: function (value) {
                            return $.trim(value);
                        },
                        remote: {
                            url: "{{ admin_url('inspection_subcategorydata/subcat_data_unique') }}",
                            type: "post",
                            data: {
                                _token: "{{ csrf_token() }}",
                                subcategorydata: function () {
                                    return $('input[name="subcategorydata[1]"]').val();
                                },
                                category: function () {
                                    return $('#category').val();
                                },
                                subcategory: function () {
                                    return $('#subcategory').val();
                                }
                            }
                        }
                    }
                },
                messages: {
                    category: {
                        required: "Category is required"
                    },
                    subcategory: {
                        required: "SubCategory is required"
                    },
                    'subcategorydata[1]': {
                        required: "Sub Category Data is required",
                        minlength: "Minimum 3 characters",
                        maxlength: "Maximum 20 characters",
                        remote: "Sub Category Data already exists for selected Category and Subcategory"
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
                    if ($(form).valid()) {
                        form.submit();
                    }
                    return false;
                }
            });

            // Add More Subcategory data
            var id = 1;
            $('.addMorcerti').click(function() {
                id++;
                let inputGroup = `
                <div class="col-md-12 mt-3 subcat-box">
                    <div class="d-flex position-relative gap-2">
                        <div class="flex-grow-1 form-input">
                            <input type="text" name="subcategorydata[${id}]" class="form-control subcat-field"
                                placeholder="Enter Subcategory data">
                        </div>
                        <button type="button" class="btn btn-danger delete-subcat" style="height: 100%;">
                            <i class="fa fa-trash"></i>
                        </button>
                    </div>
                </div>
                `;
                $('#subcat-section').append(inputGroup);

                $(`input[name="subcategorydata[${id}]"]`).rules("add", {
                    required: true,
                    minlength: 3,
                    maxlength: 20,
                    uniqueSubCatDataInForm: true,
                    normalizer: function (value) {
                        return $.trim(value);
                    },
                    remote: {
                        url: "{{ admin_url('inspection_subcategorydata/subcat_data_unique') }}",
                        type: "post",
                        data: {
                            _token: "{{ csrf_token() }}",
                            subcategorydata: function () {
                                return $(`input[name="subcategorydata[${id}]"]`).val();
                            },
                            category: function () {
                                return $('#category').val();
                            },
                            subcategory: function () {
                                return $('#subcategory').val();
                            }
                        }
                    },
                    messages: {
                        required: "Sub Category Data is required",
                        minlength: "Minimum 3 characters",
                        maxlength: "Maximum 20 characters",
                        remote: "Sub Category Data already exists for selected category and subcategory"
                    }
                });
            });

            // Delete subcategory
            $(document).on('click', '.delete-subcat', function() {
                if ($('.subcat-box').length > 1) {
                    $(this).closest('.subcat-box').remove();
                } else {
                    Swal.fire({
                        icon: 'warning',
                        title: 'At least one subcategory is required!',
                        confirmButtonText: 'OK'
                    });
                }
            });
        });

        $(document).on('change', '#category', function() {
            var categoryId = $(this).val();
            if (categoryId) {
                $.ajax({
                    url: "{{ admin_url('inspection_subcategory/ajax-list') }}/" + categoryId,
                    type: 'GET',
                    dataType: 'json',
                    success: function(data) {
                        $('#subcategory').empty().append(
                            '<option value="">Select Sub Category</option>');
                        $.each(data.subcategoryList, function(key, value) {
                            $('#subcategory').append('<option value="' + value.id + '">' + value
                                .subcategory + '</option>');
                        });
                        $('#subcategory').trigger('change');
                    },
                    error: function(xhr) {
                        alert('Error fetching subcategories. Please try again.');
                    }
                });
            } else {
                $('#subcategory').empty().append('<option value="">Select Sub Category</option>');
                $('#subcategory').trigger('change');
            }
        });


        $(document).on('click', '.remove-btn', function(e) {
            e.preventDefault();
            $(this).closest('.subcategorydata_row').remove();
        });
    </script>
@endpush
