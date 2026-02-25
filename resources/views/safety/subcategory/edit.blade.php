@extends('admin.layouts.layout')
@section('title', 'Edit Subcategory')
@section('pageurl', admin_url('safety/ppe/subcat'))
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
                            <li class="breadcrumb-item" aria-current="page">Sub Category List</li>
                            <li class="breadcrumb-item active" aria-current="page">Edit Subcategory</li>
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
                                            <h5 class="card-title">Edit Subcategory</h5>
                                        </div>
                                        <div class="ms-auto">
                                            <x-button-back href="{{ admin_url('safety/ppe/subcat') }}"></x-button-back>
                                        </div>
                                    </div>
                                </div>
                                <hr />
                                <form id="subcatdata" novalidate method="POST"
                                    action="{{ admin_url('safety/ppe/subcat/update') }}" autocomplete="off"
                                    enctype="multipart/form-data" novalidate>
                                    @csrf
                                    <div class="row m-2">
                                        <div class="col-md-4">
                                                <div class="form-group form-input">
                                                    <label class="form-label require">Category</label>
                                                    <select name="cat_id" id="cat_id"
                                                        class=" form-control select2" style="width: 100%">
                                                        <option value="">Select Category</option>
                                                        @foreach ($category as $cat)
                                                            <option
                                                                value="{{ encryptId($cat->id) }}"{{ encryptId($cat->id) == encryptId($selected_cat_id) ? 'selected' : '' }}>
                                                                {{ $cat->category }}</option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                            </div>
                                        <div class="row g-3 border rounded m-2 p-2 pb-4" id="subcat-section">
                                            <div class="container-bg p-9 d-flex justify-content-between align-items-center p-2 mb-2"
                                                id="card-header-box">

                                                <h5>
                                                    Sub Category</h5>
                                                <span class="btn btn-xs btn-success float-end addMorcerti" id="">
                                                    <i class="fa fa-plus-square"></i> Add More
                                                </span>
                                            </div>
                                            @php $count = 1; @endphp
                                                @foreach ($subcategory as $sub)
                                                    <div class="col-md-12 mt-3 subcat-box" data-id="{{ $sub->id }}">
                                                        <div class="d-flex gap-2">
                                                            <div class="flex-grow-1">
                                                                <input type="text" name="sub_cat[{{ $count }}]"
                                                                    class="form-control subcat-field"
                                                                    value="{{ $sub->subcategory }}"
                                                                    placeholder="Enter SubCategory">
                                                                <input type="hidden" name="sub_cat_id[{{ $count }}]"
                                                                    value="{{ $sub->id }}">
                                                            </div>
                                                            <button type="button" class="btn btn-danger delete-subcat"
                                                                style="height: 100%;">
                                                                <i class="fa fa-trash"></i>
                                                            </button>
                                                        </div>
                                                    </div>

                                                    @php $count++; @endphp
                                                @endforeach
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
            $(document).on('submit', '#subcatdata', function(e) {
                e.preventDefault();
            });
            $('#subcatdata').validate({
                rules: {
                    cat_id: {
                        required: true,
                    },
                },
                messages: {
                    cat_id: {
                        required: "Category is required",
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
                    form.submit();
                }

            });
            $(document).ready(function() {
                $('input[name^="sub_cat["]').each(function() {
                    $(this).rules("add", {
                        required: true,
                        minlength: 3,
                        maxlength: 20,
                        normalizer: function(value) {
                            return $.trim(value);
                        },
                        messages: {
                            required: "Subcategory is required",
                            minlength: "Please enter at least 3 characters",
                            maxlength: "Maximum 20 characters"
                        }
                    });
                });
            });

            // Add More Subcategories
            var id = $('.subcat-box').length;
            $('.addMorcerti').click(function() {
                id++;
                let inputGroup = `
                        <div class="col-md-12 mt-3 subcat-box">
                        <div class="d-flex position-relative gap-2">
                            <div class="flex-grow-1">
                                <input type="text" name="sub_cat[${id}]" class="form-control subcat-field" placeholder="Enter Subcategory">
                                <input type="hidden" name="sub_cat_id[${id}]">
                            </div>
                            <button type="button" class="btn btn-danger delete-subcat" style="height: 100%;">
                                <i class="fa fa-trash"></i>
                            </button>
                        </div>
                        </div>
                        `;

                $('#subcat-section').append(inputGroup);
                $(`input[name="sub_cat[${id}]"]`).rules("add", {
                    required: true,
                    minlength: 3,
                    maxlength: 20,
                    normalizer: function(value) {
                        return $.trim(value);
                    },
                    messages: {
                        required: "Subcategory is required",
                        minlength: "Please enter at least 3 characters",
                        maxlength: "Maximum 20 characters"
                    }
                });
            });
            $(document).on('click', '.delete-subcat', function() {
                let subcatBoxes = $('.subcat-box');
                if (subcatBoxes.length > 1) {
                    let box = $(this).closest('.subcat-box');
                    let subcatId = box.data('id');
                    Swal.fire({
                        title: 'Are you sure?',
                        text: "Do you really want to delete this subcategory?",
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonColor: '#3085d6',
                        cancelButtonColor: '#d33',
                        confirmButtonText: 'Yes'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            if (subcatId) {
                                $.ajax({
                                    url: "{{ admin_url('safety/subcat/delete') }}",
                                    type: 'POST',
                                    headers: {
                                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr(
                                            'content')
                                    },
                                    data: {
                                        id: subcatId
                                    },
                                    success: function(response) {
                                        if (response.status === 'success') {
                                            box.remove();
                                            renumberInputs();
                                        } else {
                                            Swal.fire('Error',
                                                'Unable to delete subcategory.',
                                                'error');
                                        }
                                    },
                                    error: function() {
                                        Swal.fire('Error', 'Server error occurred.',
                                            'error');
                                    }
                                });
                            } else {
                                box.remove();
                                renumberInputs();
                            }
                        }
                    });
                } else {
                    Swal.fire({
                        icon: 'warning',
                        title: 'Warning',
                        text: 'At least one subcategory is required.',
                        confirmButtonColor: '#d33'
                    });
                }
            });
        });
    </script>
@endpush
