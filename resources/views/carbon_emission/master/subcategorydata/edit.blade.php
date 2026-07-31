@extends('admin.layouts.layout')
@section('title', __('carbon.subcategory_data_edit'))
@section('pageurl', admin_url('carbon/subcatdata/list'))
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
                            <li class="breadcrumb-item">{{ __('carbon.carbon_emission') }}</li>
                            <li class="breadcrumb-item">{{ __('carbon.master') }}</li>
                            <li class="breadcrumb-item active"><a
                                    href="{{ admin_url('carbon/subcatdata/list') }}">{{ __('carbon.subcategory_list') }}</a>
                            </li>
                            <li class="breadcrumb-item active" aria-current="page">{{ __('carbon.subcategory_data_edit') }}
                            </li>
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
                                            <h5 class="card-title">{{ __('carbon.subcategory_data_edit') }}</h5>
                                        </div>
                                        <div class="ms-auto">
                                            <x-button-back href="{{ admin_url('carbon/subcatdata/list') }}"></x-button-back>
                                        </div>
                                    </div>
                                </div>
                                <hr />
                                <form id="subcategorydataadd" novalidate method="POST"
                                    action="{{ admin_url('carbon/subcatdata/update') }}" autocomplete="off"
                                    enctype="multipart/form-data" novalidate>
                                    @csrf
                                    <div class="row g-3 border rounded m-2 p-2 pb-4">
                                        <div class="col-md-4 mb-3">
                                            <div class="form-group form-input">
                                                <label class="form-label require">{{ __('carbon.category') }}</label>
                                                <select name="category" id="category" class="form-control select2"
                                                    style="width: 100%">
                                                    <option value="">{{ __('carbon.select_category') }}</option>
                                                    @foreach ($categoryList as $category)
                                                        <option value="{{ encryptId($category->id) }}"
                                                            {{ encryptId($category->id) == encryptId($subcategorydatas[0]->fk_category_id) ? 'selected' : '' }}>
                                                            {{ $category->category }}</option>
                                                    @endforeach
                                                </select>
                                                <span class="text-danger category_error" style="font-size: 12px;"></span>
                                            </div>
                                        </div>
                                        <div class="col-md-4 mb-3">
                                            <div class="form-group form-input">
                                                <label class="form-label require">{{ __('carbon.subcategory') }}</label>
                                                <select name="subcategory" id="subcategory" class="form-control select2"
                                                    style="width: 100%">
                                                    <option value="">{{ __('carbon.select_sub_category') }}</option>
                                                </select>
                                                <span class="text-danger subcategory_error" style="font-size: 12px;"></span>
                                            </div>
                                        </div>
                                        <div class="container-bg p-9 d-flex justify-content-between align-items-center p-2 mb-2"
                                            id="card-header-box">
                                            <h5>
                                                {{ __('carbon.subcategory_data_name') }}</h5>
                                            <span class="btn btn-xs btn-success float-end addMorcerti" id="">
                                                <i class="fa fa-plus-square"></i> {{ __('common.add_more') }}
                                            </span>
                                        </div>
                                        <div class="subcategorydatas">
                                            @php $count = 1; @endphp
                                            @foreach ($subcategorydatas as $subcategorydata)
                                                <div class="col-md-12 subcategorydata_row d-flex align-items-center mb-2">
                                                    <div class="form-group form-input flex-grow-1 me-2">
                                                        <input type="hidden"
                                                            name="subcategorydata_id[{{ $count }}]"
                                                            value="{{ $subcategorydata->id }}">
                                                        <input type="text" name="subcategorydata[{{ $count }}]"
                                                            class="form-control subcategorydata"
                                                            placeholder="{{ __('carbon.enter_subcategory_data') }}"
                                                            value="{{ $subcategorydata->subcategorydata }}">
                                                        <span class="text-danger subcategorydata_error"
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
            jQuery.validator.addMethod("firstcharletter", function(value, element) {
                return this.optional(element) || /^[A-Za-z]/.test(value);
            }, "{{ __('carbon.first_char_letter') }}");
            // Initialize validation
            var validator = $('#subcategorydataadd').validate({
                rules: {
                    category: {
                        required: true,
                    },
                    subcategory: {
                        required: true,
                    }
                },
                messages: {
                    category: {
                        required: "{{ __('carbon.category_required') }}",
                    },
                    subcategory: {
                        required: "{{ __('carbon.subcategory_required') }}",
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
            // Apply rules to all existing subcategorydata fields
            function applyRulesToSubcategoryFields() {
                $('input[name^="subcategorydata["]').each(function() {
                    var $this = $(this);
                    var name = $this.attr('name');
                    // Remove existing rules first to avoid duplication
                    $this.rules('remove');
                    // Add new rules
                    $this.rules('add', {
                        required: true,
                        firstcharletter: true,
                        remote: {
                            url: "{{ admin_url('carbon/subcatdata/unique') }}",
                            type: "post",
                            data: {
                                subcategorydata: function() {
                                    return $this.val();
                                },
                                category: function() {
                                    return $('#category').val();
                                },
                                subcategory: function() {
                                    return $('#subcategory').val();
                                },
                                id: function() {
                                    // Get the corresponding ID field
                                    var index = name.match(/\[(\d+)\]/)[1];
                                    return $('input[name="subcategorydata_id[' + index + ']"]')
                                        .val() || '';
                                },
                                _token: "{{ csrf_token() }}"
                            }
                        },
                        messages: {
                            required: "{{ __('carbon.subcategory_data_required') }}",
                            firstcharletter: "{{ __('carbon.first_char_letter') }}",
                            remote: "{{ __('carbon.subcategory_data_already_exists') }}"
                        }
                    });
                });
            }
            // Apply rules to existing fields
            applyRulesToSubcategoryFields();
            var id = $('input[name^="subcategorydata["]').length;
            $('.addMorcerti').click(function() {
                id++;
                let inputGroup = `
                <div class="col-md-12 mt-3 subcat-box">
                    <div class="d-flex position-relative gap-2">
                        <div class="flex-grow-1 form-input">
                            <input type="text" name="subcategorydata[${id}]" class="form-control subcat-field"
                                placeholder="{{ __('carbon.enter_subcategory_data') }}">
                            <input type="hidden" name="subcategorydata_id[${id}]">
                            <span class="text-danger subcategory_error" style="font-size: 12px;"></span>
                        </div>
                        <button type="button" class="btn btn-danger delete-subcat" style="height: 100%;">
                            <i class="fa fa-trash"></i>
                        </button>
                    </div>
                </div>
            `;
                $('.subcategorydatas').append(inputGroup);
                // Apply rules to the new field
                var $newField = $(`input[name="subcategorydata[${id}]"]`);
                $newField.rules('add', {
                    required: true,
                    firstcharletter: true,
                    remote: {
                        url: "{{ admin_url('carbon/subcatdata/unique') }}",
                        type: "post",
                        data: {
                            subcategorydata: function() {
                                return $newField.val();
                            },
                            category: function() {
                                return $('#category').val();
                            },
                            subcategory: function() {
                                return $('#subcategory').val();
                            },
                            id: function() {
                                return $('input[name="subcategorydata_id[' + id + ']"]')
                                .val() || '';
                            },
                            _token: "{{ csrf_token() }}"
                        }
                    },
                    messages: {
                        required: "{{ __('carbon.subcategory_data_required') }}",
                        firstcharletter: "{{ __('carbon.first_char_letter') }}",
                        remote: "{{ __('carbon.subcategory_data_already_exists') }}"
                    }
                });
            });
            // Re-apply rules when category or subcategory changes
            $('#category, #subcategory').on('change', function() {
                applyRulesToSubcategoryFields();
            });
            $(document).on('click', '.delete-subcat', function(e) {
                e.preventDefault();
                var row = $(this).closest('.subcategorydata_row, .subcat-box');
                var subcategoryId = row.find('input[name^="subcategorydata_id"]').val();
                var totalRows = $('.subcategorydata_row, .subcat-box').length;
                if (totalRows > 1) {
                    if (subcategoryId) {
                        Swal.fire({
                            title: "{{ __('common.are_you_sure') }}",
                            text: "{{ __('carbon.delete_subcategory_data_confirm') }}",
                            icon: "warning",
                            showCancelButton: true,
                            confirmButtonClass: "btn-success",
                            cancelButtonClass: "d33",
                            confirmButtonText: "{{ __('common.yes') }}",
                            cancelButtonText: "{{ __('common.no') }}",
                        }).then((result) => {
                            if (result.isConfirmed) {
                                $.ajax({
                                    url: "{{ admin_url('carbon/delete_subcategorydata') }}",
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
                        text: "{{ __('carbon.at_least_one_subcategory_data') }}",
                        icon: "warning",
                        confirmButtonClass: "btn-primary",
                        confirmButtonText: "OK"
                    });
                }
            });
            $(document).on('change', '#category', function() {
                var categoryId = $(this).val();
                getsubcategories(categoryId);
            });
            var category_id = "{{ encryptId($subcategorydatas[0]->fk_category_id) }}";
            if (category_id) {
                getsubcategories(category_id);
            }
            function getsubcategories(categoryId) {
                if (categoryId) {
                    $.ajax({
                        url: "{{ admin_url('carbon/ajax-list') }}/" + categoryId,
                        type: 'GET',
                        dataType: 'json',
                        success: function(data) {
                            $('#subcategory').empty().append(
                                '<option value="">{{ __('carbon.select_sub_category') }}</option>');
                            $.each(data.subcategoryList, function(key, value) {
                                var subcategory_id =
                                    "{{ $subcategorydatas[0]->fk_subcategory_id }}";
                                var selected = (value.id == subcategory_id) ? 'selected' : '';
                                $('#subcategory').append('<option value="' + value.id + '"' +
                                    selected +
                                    '>' + value.subcategory + '</option>');
                            });
                            $('#subcategory').trigger('change');
                            // Re-apply validation rules after subcategory loads
                            applyRulesToSubcategoryFields();
                        },
                        error: function(xhr) {
                            alert('{{ __('carbon.fetch_error_subcategories') }}');
                        }
                    });
                } else {
                    $('#subcategory').empty().append(
                        '<option value="">{{ __('carbon.select_sub_category') }}</option>');
                    $('#subcategory').trigger('change');
                }
            }
        });
    </script>
@endpush
