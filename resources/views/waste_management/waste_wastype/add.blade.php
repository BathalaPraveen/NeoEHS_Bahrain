@extends('admin.layouts.layout')
@section('title', __('waste_management.add_waste_type_category'))
@section('pageurl', admin_url('waste_was_type/list'))
@section('content')
    <div class="main-content app-content">
        <div class="container-fluid main-content">
            <!--breadcrumb-->
            <div class="card page-breadcrumb d-none d-sm-flex p-2 mb-3">
                <div class="">
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb mb-0 p-0">
                            <li class="breadcrumb-item">
                                <a href="{{ admin_url('home') }}"><i class="bx bx-home-alt"></i></a>
                            </li>
                            <li class="breadcrumb-item" aria-current="page">{{ __('waste_management.waste_management_title') }}</li>
                            <li class="breadcrumb-item" aria-current="page">{{ __('waste_management.waste_type_title') }}</li>
                            <li class="breadcrumb-item active" aria-current="page">{{ __('waste_management.waste_type_add') }}</li>
                        </ol>
                    </nav>
                </div>
            </div>
            <!--end breadcrumb-->
            <!-- row -->
            <div class="row">
                <div class="col">
                    <div class="card mainCard">
                        <div class="card border-top border-0 border-4 border-primary">
                            <div class="card-body">
                                <div class="card-header">
                                    <div class="d-lg-flex align-items-center gap-3">
                                        <div class="position-relative">
                                            <h5 class="card-title">{{ __('waste_management.add_waste_type_modal') }}</h5>
                                        </div>
                                        <div class="ms-auto">
                                            <x-button-back href="{{ admin_url('waste_was_type/list') }}"></x-button-back>
                                        </div>
                                    </div>
                                </div>
                                <hr />
                                <form action="{{ admin_url('waste_was_type/add/submit') }}" method="POST"
                                    id="waste_was_type">
                                    @csrf
                                    <div class="row border rounded m-2 p-3 mb-4">
                                        <div class="col-md-4">
                                            <div class="form-group form-input">
                                                <label class="form-label require">{{ __('waste_management.select_main_category') }}</label>
                                                <select name="main_category_id" id="main_category_id"
                                                    class="form-control select2" style="width: 100%">
                                                    <option value="">{{ __('waste_management.select_main_category') }}</option>
                                                    @foreach ($mainCategories as $category)
                                                        <option value="{{ encryptId($category->was_main_cat_id) }}">
                                                            {{ $category->was_main_cat_name }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="form-group form-input">
                                                <label class="form-label require">{{ __('waste_management.select_sub_category') }}</label>
                                                <select name="sub_category_id" id="sub_category_id"
                                                    class="form-control select2" style="width: 100%" disabled>
                                                    <option value="">{{ __('waste_management.select_sub_category') }}</option>
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row g-3 border rounded m-2 p-2 pb-4">
                                        <div class="d-flex justify-content-between bg-primary align-items-center mb-3"
                                            style=" color:white;">
                                            <label class="fw-bold p-2 m-0">{{ __('waste_management.waste_type_data') }}</label>
                                            <button type="button" class="btn btn-warning btn-sm me-2"
                                                id="addMoreWasteType">
                                                <i class="fas fa-plus"></i> {{ __('waste_management.add_waste_type_btn') }}
                                            </button>
                                        </div>
                                        <div id="wasteTypeContainer">
                                            <div class="col-md-12 sub-category-row">
                                                <div class="form-group form-input">
                                                    <div class="input-group">
                                                        <input type="text" name="waste_type[0][name]"
                                                            class="form-control" placeholder="{{ __('waste_management.enter_waste_type') }}">
                                                        <button type="button" class="btn btn-danger remove-row" disabled>
                                                            <i class="fas fa-trash"></i>
                                                        </button>
                                                    </div>
                                                    @error('waste_type.0.name')
                                                        <span class="text-danger">{{ $message }}</span>
                                                    @enderror
                                                </div>
                                            </div>
                                        </div>
                                        <div id="additionalwastetype"></div><br>
                                    </div>
                                    <div class="submit-button" style="text-align: center;">
                                        <x-button-submit class="submit"></x-button-submit>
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
            // Main category change handler
            $('#main_category_id').change(function() {
                const mainCatId = $(this).val();
                const subCategoryDropdown = $('#sub_category_id');
                if (mainCatId) {
                    $.ajax({
                        url: "{{ admin_url('waste_was_type/waste_sub_dropdown') }}",
                        type: 'get',
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        },
                        data: {
                            id: mainCatId,
                        },
                        dataType: 'json',
                        beforeSend: function() {
                            subCategoryDropdown.html('<option value="">{{ __('waste_management.loading') }}</option>');
                        },
                        success: function(response) {
                            if (response.length > 0) {
                                let options = '<option value="">{{ __('waste_management.select_sub_category') }}</option>';
                                $.each(response, function(key, value) {
                                    options += '<option value="' + value
                                        .was_sub_cat_id + '">' + value
                                        .was_sub_cat_name + '</option>';
                                });
                                subCategoryDropdown.html(options).prop('disabled', false);
                            } else {
                                subCategoryDropdown.html(
                                        '<option value="">{{ __('waste_management.no_subcategories_found') }}</option>')
                                    .prop('disabled', false);
                            }
                        },
                        error: function() {
                            subCategoryDropdown.html(
                                    '<option value="">{{ __('waste_management.error_loading_subcategories') }}</option>')
                                .prop('disabled', false);
                        }
                    });
                } else {
                    subCategoryDropdown.html('<option value="">{{ __('waste_management.select_sub_category') }}</option>').prop(
                        'disabled', true);
                }
            });
            // Initialize form validation
            $('#waste_was_type').validate({
                rules: {
                    main_category_id: {
                        required: true
                    },
                    sub_category_id: {
                        required: true
                    }
                },
                messages: {
                    main_category_id: {
                        required: "{{ __('waste_management.category_required') }}"
                    },
                    sub_category_id: {
                        required: "{{ __('waste_management.sub_category_required') }}"
                    }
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
                }
            });
            // Add validation to waste type fields
            function addwastetypeValidation(field) {
                $(field).rules('add', {
                    required: true,
                    normalizer: function(value) {
                        return $.trim(value);
                    },
                    messages: {
                        required: "{{ __('waste_management.waste_type_required') }}"
                    }
                });
            }
            // Initialize validation for existing waste type fields
            $('input[name^="waste_type["][name$="][name]"]').each(function() {
                addwastetypeValidation(this);
            });
            // Add more waste type handler
            let rowCount = 1; // Start from 1 since we already have index 0
            $('#addMoreWasteType').click(function() {
                const newRow = $(`
            <div class="col-md-12 sub-category-row mt-3">
                <div class="form-group form-input">
                    <div class="input-group">
                        <input type="text" name="waste_type[${rowCount}][name]" class="form-control" placeholder="{{ __('waste_management.enter_waste_type') }}">
                        <button type="button" class="btn btn-danger remove-row">
                            <i class="fas fa-trash"></i>
                        </button>
                    </div>
                </div>
            </div>
        `);
                $('#additionalwastetype').append(newRow);
                addwastetypeValidation(newRow.find('input'));
                // Enable remove button if there are multiple rows
                if ($('.sub-category-row').length > 1) {
                    $('.remove-row').prop('disabled', false);
                }
                rowCount++;
            });
            // Remove row handler
            $(document).on('click', '.remove-row', function() {
                $(this).closest('.sub-category-row').remove();
                reindexWasteTypeFields();
                // Disable remove button if only one row remains
                if ($('.sub-category-row').length <= 1) {
                    $('.remove-row').prop('disabled', true);
                }
            });
            // Function to reindex all waste type fields
            function reindexWasteTypeFields() {
                $('.sub-category-row').each(function(index) {
                    $(this).find('input').attr('name', `waste_type[${index}][name]`);
                });
                rowCount = $('.sub-category-row').length;
            }
        });
    </script>
@endpush
