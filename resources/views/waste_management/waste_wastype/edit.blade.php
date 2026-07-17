@extends('admin.layouts.layout')
@section('title', __('waste_management.edit_waste_type_category'))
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
                                            <h5 class="card-title">{{ __('waste_management.edit_waste_type_modal') }}</h5>
                                        </div>
                                        <div class="ms-auto">
                                            <x-button-back href="{{ admin_url('waste_was_type/list') }}"></x-button-back>
                                        </div>
                                    </div>
                                </div>
                                <hr />
                                <form action="{{ admin_url('waste_was_type/edit/submit') }}" method="POST"
                                    id="waste_was_type">
                                    @csrf
                                    <input type="hidden" name="id"
                                        value="{{ encryptId($wasteTypeData->was_waste_type_id ?? '') }}">
                                    <div class="row border rounded m-2 p-3 mb-4">
                                        <div class="col-md-4">
                                            <div class="form-group form-input">
                                                <label class="form-label require">{{ __('waste_management.select_main_category') }}</label>
                                                <select name="main_category_id" id="main_category_id"
                                                    class="form-control select2" style="width: 100%">
                                                    <option value="">{{ __('waste_management.select_main_category') }}</option>
                                                    @foreach ($mainCategories as $category)
                                                        <option value="{{ encryptId($category->was_main_cat_id) }}"
                                                            {{ ($was_cat_id ?? '') == $category->was_main_cat_id ? 'selected' : '' }}>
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
                                                    class="form-control select2" style="width: 100%">
                                                    <option value="">{{ __('waste_management.select_sub_category') }}</option>
                                                    @if (isset($subCategories) && count($subCategories) > 0)
                                                        @foreach ($subCategories as $subCategory)
                                                            <option value="{{ $subCategory->was_sub_cat_id }}"
                                                                {{ (int) $waste_subcategory === (int) $subCategory->was_sub_cat_id ? 'selected' : '' }}>
                                                                {{ $subCategory->was_sub_cat_name }}
                                                            </option>
                                                        @endforeach
                                                    @endif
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
                                            @foreach ($waste_subcategorys as $index => $wasteType)
                                                <div class="col-md-12 sub-category-row mt-3"
                                                    data-id="{{ $wasteType['was_waste_type_id'] }}">
                                                    <div class="form-group form-input">
                                                        <div class="input-group">
                                                            <input type="text"
                                                                name="waste_type[{{ $index }}][name]"
                                                                class="form-control" placeholder="{{ __('waste_management.enter_waste_type') }}"
                                                                value="{{ $wasteType['was_waste_type_name'] }}">
                                                            @if (isset($wasteType['was_waste_type_id']))
                                                                <input type="hidden"
                                                                    name="waste_type[{{ $index }}][id]"
                                                                    value="{{ encryptId($wasteType['was_waste_type_id']) }}">
                                                            @endif
                                                            <button type="button" class="btn btn-danger delete-waste_type"
                                                                {{ $index === 0 ? 'disabled' : '' }}>
                                                                <i class="fas fa-trash"></i>
                                                            </button>
                                                        </div>
                                                        @error('waste_type.' . $index . '.name')
                                                            <span class="text-danger">{{ $message }}</span>
                                                        @enderror
                                                    </div>
                                                </div>
                                            @endforeach
                                        </div>
                                        <div id="additionalwastetype"></div>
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
            // Initialize elements
            const mainCategoryDropdown = $('#main_category_id');
            const subCategoryDropdown = $('#sub_category_id');
            // Function to load subcategories
            function loadSubCategories(mainCatId) {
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
                                    const selected = (value.was_sub_cat_id ==
                                            "{{ $waste_subcategory ?? '' }}") ?
                                        'selected' : '';
                                    options += '<option value="' + value.was_sub_cat_id + '" ' +
                                        selected + '>' + value.was_sub_cat_name + '</option>';
                                });
                                subCategoryDropdown.html(options).prop('disabled', false);
                            } else {
                                subCategoryDropdown.html(
                                    '<option value="">{{ __('waste_management.no_subcategories_found') }}</option>').prop(
                                    'disabled', false);
                            }
                        },
                        error: function() {
                            subCategoryDropdown.html(
                                '<option value="">{{ __('waste_management.error_loading_subcategories') }}</option>').prop(
                                'disabled', false);
                        }
                    });
                } else {
                    subCategoryDropdown.html('<option value="">{{ __('waste_management.select_sub_category') }}</option>').prop('disabled',
                        true);
                }
            }
            // Load subcategories if main category is already selected (for edit mode)
            const initialMainCatId = mainCategoryDropdown.val();
            if (initialMainCatId) {
                loadSubCategories(initialMainCatId);
            }
            // Attach change event handler
            mainCategoryDropdown.change(function() {
                const selectedMainCatId = $(this).val();
                loadSubCategories(selectedMainCatId);
            });
            // Reset form handler
            $('button[type="reset"]').on('click', function(e) {
                e.preventDefault();
                location.reload();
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
            let rowCount = {{ count($waste_subcategorys) }};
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
                    $('.remove-row:first').prop('disabled', true);
                }
            });
            // Function to reindex all waste type fields
            function reindexWasteTypeFields() {
                $('.sub-category-row').each(function(index) {
                    $(this).find('input[name^="waste_type["]').each(function() {
                        const name = $(this).attr('name');
                        const newName = name.replace(/waste_type\[\d+\]/, `waste_type[${index}]`);
                        $(this).attr('name', newName);
                    });
                });
                rowCount = $('.sub-category-row').length;
            }
        });
        $(document).on('click', '.delete-waste_type', function() {
            const $item = $(this).closest('.sub-category-row');
            const subcategoryId = $item.data('id');
            const isSavedItem = !!subcategoryId;
            Swal.fire({
                title: isSavedItem ? '{{ __('waste_management.confirm_delete_generic') }}' : '{{ __('waste_management.remove_waste_type_confirm') }}',
                icon: isSavedItem ? 'warning' : 'question',
                showCancelButton: true,
                confirmButtonText: isSavedItem ? '{{ __('common.delete') }}' : '{{ __('common.remove') }}',
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                reverseButtons: true,
                customClass: {
                    confirmButton: 'swal-confirm-btn',
                    cancelButton: 'swal-cancel-btn'
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    if (isSavedItem) {
                        $.ajax({
                            url: "{{ admin_url('waste_was_type/delete_wastetyp') }}",
                            type: 'post',
                            headers: {
                                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                            },
                            data: {
                                id: subcategoryId,
                            },
                            beforeSend: function() {
                                Swal.showLoading();
                            },
                            success: function(response) {
                                Swal.hideLoading();
                                if (response.status === "success") {
                                    $item.remove();
                                    showSweetAlert('success', '{{ __('waste_management.deleted_title') }}',
                                        '{{ __('waste_management.waste_type_deleted') }}');
                                } else {
                                    showSweetAlert('error', '{{ __('waste_management.error_title') }}', response.message ||
                                        '{{ __('waste_management.failed_to_delete') }}');
                                }
                            },
                            error: function(xhr) {
                                Swal.hideLoading();
                                showSweetAlert('error', '{{ __('waste_management.error_title') }}', xhr.responseJSON?.message ||
                                    '{{ __('waste_management.error_deleting') }}');
                            }
                        });
                    } else {
                        $item.remove();
                        showSweetAlert('success', '{{ __('waste_management.removed_title') }}', '{{ __('waste_management.waste_type_removed') }}');
                    }
                }
            });
        });
    </script>
@endpush
