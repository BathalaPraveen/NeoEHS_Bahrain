@extends('admin.layouts.layout')
@section('title', __('waste_management.edit_waste_subcategory_title'))
@section('pageurl', admin_url('waste_subcategory/list'))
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
                            <li class="breadcrumb-item" aria-current="page">{{ __('waste_management.sub_category') }}</li>
                            <li class="breadcrumb-item active" aria-current="page">{{ __('waste_management.sub_category_add') }}</li>
                        </ol>
                    </nav>
                </div>

            </div>


            <!-- row -->
            <div class="row">
                <div class="col">
                    <div class="card mainCard">

                        <div class="card border-top border-0 border-4 border-primary">
                            <div class="card-body">
                                <div class="card-header">

                                    <div class="d-lg-flex align-items-center gap-3">

                                        <div class="position-relative">
                                            <h5 class="card-title">{{ __('waste_management.edit_subcategory_modal') }}</h5>
                                        </div>
                                        <div class="ms-auto">
                                            <x-button-back href="{{ admin_url('waste_subcategory/list') }}"></x-button-back>
                                        </div>
                                    </div>
                                </div>
                                <hr />
                                <form action="{{ admin_url('waste_subcategory/edit/submit') }}" method="POST"
                                    id="waste_subcategory">
                                    @csrf


                                    <div class="row border rounded m-2 p-3 mb-4">
                                        <div class="col-md-4">
                                            <div class="form-group form-input">
                                                <label class="form-label require">{{ __('waste_management.select_main_category') }}</label>
                                                <select name="main_category_id" id="main_category_id"
                                                    class="form-control select2" style="width: 100%">
                                                    <option value="">{{ __('waste_management.select_main_category') }}</option>
                                                    @foreach ($mainCategories as $category)
                                                        <option value="{{ encryptId($category->was_main_cat_id) }}"
                                                            {{ $was_cat_id == $category->was_main_cat_id ? 'selected' : '' }}>
                                                            {{ $category->was_main_cat_name }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="row g-3 border rounded m-2 p-2 pb-4">
                                        <div class="d-flex justify-content-between bg-primary align-items-center mb-3"
                                            style=" color:white;">


                                            <label class="fw-bold p-2 m-0">{{ __('waste_management.sub_category_data') }}</label>
                                            <button type="button" class="btn btn-warning btn-sm me-2"
                                                id="addMoreSubCategory">
                                                <i class="fas fa-plus"></i> {{ __('waste_management.add_sub_category_btn') }}
                                            </button>
                                        </div>

                                        <div class="col-md-12 sub-category-container">
                                            @foreach ($waste_subcategory as $index => $subcategory)
                                                <div class="sub-category-item mb-3"
                                                    data-id="{{ $subcategory->was_sub_cat_id }}">
                                                    <div class="input-group">

                                                        <input type="text"
                                                            name="sub_categories[{{ $index }}][name]"
                                                            class="form-control" placeholder="{{ __('waste_management.enter_sub_category') }}"
                                                            value="{{ old('sub_categories.' . $index . '.name', $subcategory->was_sub_cat_name) }}">
                                                        <button class="btn btn-danger delete-subcategory" type="button">
                                                            <i class="fas fa-trash"></i>
                                                        </button>
                                                    </div>
                                                    @error('sub_categories.' . $index . '.name')
                                                        <div class="text-danger small mt-1">{{ $message }}</div>
                                                    @enderror
                                                    <input type="hidden" name="sub_categories[{{ $index }}][id]"
                                                        value="{{ $subcategory->was_sub_cat_id }}">
                                                </div>
                                            @endforeach
                                        </div>

                                        <div id="additionalSubCategories"></div>
                                    </div>

                                    <div class="submit-button mt-4" style="text-align: center;">
                                        <x-button-submit class="submit"></x-button-submit>
                                        <x-button-reset class="submit"></x-button-reset>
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
            // Reset form handler
            $('#resetform').on('click', function(e) {
                e.preventDefault();
                location.reload();
            });

            $.validator.addMethod("uniqueSubCategoryInForm", function(value, element) {

                let currentVal = $.trim(value).toLowerCase();
                let isDuplicate = false;

                $('input[name^="sub_categories["][name$="[name]"]').not(element).each(function() {
                    if ($.trim($(this).val()).toLowerCase() === currentVal) {
                        isDuplicate = true;
                        return false;
                    }
                });

                return !isDuplicate;

            }, "{{ __('waste_management.duplicate_subcategory_form') }}");
            // Initialize form validation
            $('#waste_subcategory').validate({
                rules: {
                    main_category_id: {
                        required: true
                    }
                },
                messages: {
                    main_category_id: {
                        required: "{{ __('waste_management.category_required') }}"
                    }
                },
                errorElement: 'span',
                errorPlacement: function(error, element) {

                    error.addClass('invalid-feedback');

                    if (element.closest('.form-input').length) {
                        element.closest('.form-input').append(error);
                    } else if (element.closest('.input-group').length) {
                        element.closest('.input-group').after(error);
                    } else {
                        element.after(error);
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

            // Function to add validation rules to a subcategory field
            function addSubCategoryValidation(field) {

                $(field).rules('add', {
                    required: true,
                    minlength: 3,
                    maxlength: 50,
                    uniqueSubCategoryInForm: true,

                    normalizer: function(value) {
                        return $.trim(value);
                    },

                    remote: {
                        url: "{{ admin_url('waste_subcategory/SubCategoryUniqueCheck') }}",
                        type: "POST",
                        cache: false,
                        data: {
                            _token: "{{ csrf_token() }}",

                            name: function() {
                                return $(field).val();
                            },

                            main_category_id: function() {
                                return $('#main_category_id').val();
                            },

                            id: function() {
                                return $(field).closest('.sub-category-item')
                                    .find('input[type="hidden"]').val() || '';
                            }
                        }
                    },

                    messages: {
                        required: "{{ __('waste_management.sub_category_required') }}",
                        minlength: "{{ __('common.validate_min_length') }}",
                        maxlength: "{{ __('common.maxchar') }}",
                        uniqueSubCategoryInForm: "{{ __('waste_management.duplicate_subcategory_form') }}",
                        remote: "{{ __('waste_management.subcategory_exists_for_category') }}"
                    }
                });
            }

            // Add validation to initial subcategory fields (if any)
            $('input[name^="sub_categories["][name$="][name]"]').each(function() {
                addSubCategoryValidation(this);
            });

            // Add more subcategory handler
            let rowCount = $('input[name^="sub_categories["][name$="][name]"]')
            .length; // Start count from existing fields

            $('#addMoreSubCategory').click(function() {
                const newRow = $(`
                <div class="sub-category-item mb-3">
                    <div class="input-group">

                        <input type="text"
                            name="sub_categories[${rowCount}][name]"
                            class="form-control"
                            placeholder="{{ __('waste_management.enter_sub_category') }}">
                        <button class="btn btn-danger delete-subcategory" type="button">
                            <i class="fas fa-trash"></i>
                        </button>
                    </div>
                </div>
            `);

                $('.sub-category-container').append(newRow);

                // Add validation to the new field
                addSubCategoryValidation(newRow.find('input'));

                rowCount++;

                // Remove row handler
                newRow.find('.remove-row').click(function() {
                    const input = newRow.find('input');
                    if ($('#waste_subcategory').validate()) {
                        input.rules('remove'); // Clean up validation rules
                    }
                    newRow.remove();
                });
            });
        });

        $(document).on('click', '.delete-subcategory', function() {
            const $item = $(this).closest('.sub-category-item');
            const subcategoryId = $item.data('id');
            // alert(subcategoryId);
            const isSavedItem = !!subcategoryId;

            Swal.fire({
                title: isSavedItem ? '{{ __('waste_management.confirm_delete_generic') }}' : '{{ __('waste_management.remove_subcategory_confirm') }}',
                // text: isSavedItem
                //     ? "This will delete the subcategory permanently."
                //     : "Deleting this will remove it from all records.",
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
                            url: "{{ admin_url('waste_subcategory/delete_sub') }}",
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
                                // alert(JSON.stringify(response));
                                Swal.hideLoading();
                                if (response.status === "success") {
                                    $item.remove();
                                    showSweetAlert('success', '{{ __('waste_management.deleted_title') }}',
                                        '{{ __('waste_management.subcategory_deleted') }}');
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
                        showSweetAlert('success', '{{ __('waste_management.removed_title') }}', '{{ __('waste_management.subcategory_removed') }}');
                    }
                }
            });
        });

        $('#main_category_id').change(function() {
            $('input[name^="sub_categories["][name$="[name]"]').each(function() {
                $(this).valid();
            });
        });
        // Helper function for consistent alerts
        function showSweetAlert(icon, title, text) {
            Swal.fire({
                icon: icon,
                title: title,
                text: text,
                timer: 2000,
                showConfirmButton: false
            });
        }
    </script>
@endpush
